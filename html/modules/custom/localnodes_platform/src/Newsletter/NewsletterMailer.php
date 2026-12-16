<?php

declare(strict_types=1);

namespace Drupal\localnodes_platform\Newsletter;

use Drupal\Component\Render\PlainTextOutput;
use Drupal\Component\Utility\Crypt;
use Drupal\Component\Utility\Html;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Core\PrivateKey;
use Drupal\Core\Render\RendererInterface;
use Drupal\Core\Site\Settings;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\Core\Url;
use Drupal\localnodes_platform\Mail\ReservedRecipientFilter;
use Drupal\social_email_broadcast\SocialEmailBroadcast;
use Drupal\symfony_mailer\EmailFactoryInterface;
use Drupal\user\UserInterface;

/**
 * Sends the organizers' newsletter, one member at a time (22.2-27).
 *
 * The newsletter is an organizer's "Send email" from the people list. Each
 * mail is sent here, not through a type-wide mailer hook, because group and
 * event sends share its mail type (newsletter D7, P1). Each one carries:
 * - the footer line with a Stop newsletters link and a link to the member's
 *   email settings;
 * - List-Unsubscribe: <that link> and List-Unsubscribe-Post:
 *   List-Unsubscribe=One-Click (RFC 8058; Gmail and Yahoo expect them).
 *
 * Who gets it (newsletter D8, D9): an active member with a real address (not
 * a wallet placeholder or a reserved demo address) who has not set
 * "Newsletters from the site organizers" to Never. The rule runs when the
 * queue is built (NewsletterSendEmail) and again here at send time, on a
 * fresh load.
 *
 * The stop link is signed with an HMAC over the account id and the setting's
 * name, keyed with the hash salt and the site's private key (P3). There is no
 * email, password or time in it, so it survives a password reset or a new
 * address and never expires. It is built on the site address in the
 * localnodes_site_url setting, never on the request, and only when that is
 * https (P4). Without it, or without a service it needs, nothing is sent:
 * no newsletter goes out without a working way out (D13, P9).
 */
class NewsletterMailer {

  use StringTranslationTrait;

  /**
   * The member's setting: "Newsletters from the site organizers".
   */
  public const SETTING = 'localnodes_newsletter';

  /**
   * The queue the organizer's send fills and cron drains.
   */
  public const QUEUE = 'localnodes_newsletter';

  /**
   * The stop route.
   */
  public const STOP_ROUTE = 'localnodes_platform.newsletter_stop';

  /**
   * The made-up address a wallet sign-in gives before a real one (P8).
   *
   * The same rule as localnodes_web3's EmailLink::canReceive(), copied so the
   * optional web3 module stays untouched.
   */
  public const PLACEHOLDER_DOMAIN = '@ethereum.local';

  /**
   * The one token filled in: the recipient's name.
   *
   * Open Social's send form offered it for a greeting. Ours says instead
   * that the mail already starts with "Hi" and the member's name, so it no
   * longer offers the token, but an organizer who types it still gets the
   * member's name in its place.
   */
  public const RECIPIENT_TOKEN = '[social_user:recipient]';

  public function __construct(
    protected readonly EntityTypeManagerInterface $entityTypeManager,
    protected readonly ?EmailFactoryInterface $emailFactory,
    protected readonly ?SocialEmailBroadcast $broadcast,
    protected readonly RendererInterface $renderer,
    protected readonly PrivateKey $privateKey,
    protected readonly ConfigFactoryInterface $configFactory,
    protected readonly LoggerChannelFactoryInterface $loggerFactory,
  ) {}

  /**
   * Whether this account may get the newsletter.
   */
  public function mayReceive(UserInterface $account): bool {
    if ($this->broadcast === NULL) {
      return FALSE;
    }
    if ($account->isAnonymous()) {
      return FALSE;
    }
    if (!$account->isActive()) {
      return FALSE;
    }
    $mail = strtolower(trim((string) $account->getEmail()));
    if ($mail === '' || str_ends_with($mail, self::PLACEHOLDER_DOMAIN)) {
      return FALSE;
    }
    // A reserved demo address never enters the queue, so the organizer's
    // left-out count includes it. ReservedRecipientFilter still drops one at
    // send time, for every mail type.
    if (ReservedRecipientFilter::isReserved($mail)) {
      return FALSE;
    }
    if ($this->broadcast->getBulkEmailUserSetting($account, self::SETTING) === SocialEmailBroadcast::FREQUENCY_NONE) {
      return FALSE;
    }
    return TRUE;
  }

  /**
   * The site address the links are built on, or NULL when it is not usable.
   *
   * From the localnodes_site_url setting (settings.php, site-url.php): https
   * with a host and no user, password, query or fragment. http only when a
   * test sets localnodes_newsletter_allow_http.
   */
  public function siteUrl(): ?string {
    $value = Settings::get('localnodes_site_url');
    if (!is_string($value) || trim($value) === '') {
      return NULL;
    }
    $value = rtrim(trim($value), '/');
    $parts = parse_url($value);
    if ($parts === FALSE || empty($parts['host'])) {
      return NULL;
    }
    $scheme = strtolower((string) ($parts['scheme'] ?? ''));
    if ($scheme !== 'https' && !($scheme === 'http' && Settings::get('localnodes_newsletter_allow_http') === TRUE)) {
      return NULL;
    }
    foreach (['user', 'pass', 'query', 'fragment'] as $part) {
      if (isset($parts[$part])) {
        return NULL;
      }
    }
    return $value;
  }

  /**
   * The stop link's signature for one account.
   */
  public function stopHash(int $uid): string {
    $data = 'localnodes_platform.newsletter_stop:' . $uid . ':' . self::SETTING;
    return Crypt::hmacBase64($data, Settings::getHashSalt() . $this->privateKey->get());
  }

  /**
   * Whether a stop link's hash is this account's, compared in constant time.
   */
  public function isStopHash(int $uid, string $hash): bool {
    return hash_equals($this->stopHash($uid), $hash);
  }

  /**
   * The member's absolute stop link, or NULL without a usable site address.
   */
  public function stopUrl(int $uid): ?string {
    $base = $this->siteUrl();
    if ($base === NULL) {
      return NULL;
    }
    return Url::fromRoute(self::STOP_ROUTE, ['uid' => $uid, 'hash' => $this->stopHash($uid)], ['absolute' => TRUE, 'base_url' => $base])->toString();
  }

  /**
   * Sends one newsletter to one member, if they may still get it.
   *
   * @return bool
   *   TRUE when the mail was sent.
   */
  public function send(UserInterface $account, string $subject, string $body, ?string $reply_to): bool {
    if ($this->emailFactory === NULL || $this->broadcast === NULL) {
      return FALSE;
    }
    $base = $this->siteUrl();
    if ($base === NULL) {
      $this->loggerFactory->get('localnodes_platform')->error('No newsletter sent: localnodes_site_url is not an https site address, so the stop link cannot be made.');
      return FALSE;
    }

    $uid = (int) $account->id();
    $storage = $this->entityTypeManager->getStorage('user');
    $storage->resetCache([$uid]);
    $fresh = $storage->load($uid);
    if (!$fresh instanceof UserInterface || !$this->mayReceive($fresh)) {
      return FALSE;
    }

    $langcode = $fresh->getPreferredLangcode();
    // Only the recipient's name is filled in: the one token Open Social's
    // send form offered, from the fresh recipient account (escaped in the
    // body, plain text in the subject). No token replacer runs, so every
    // other token reaches the member as the organizer typed it.
    $name = Html::escape($fresh->getDisplayName());
    $subject = PlainTextOutput::renderFromHtml(str_replace(self::RECIPIENT_TOKEN, $name, $subject));
    $body = str_replace(self::RECIPIENT_TOKEN, $name, $body);
    $stop_url = (string) $this->stopUrl($uid);
    $settings_url = Url::fromRoute('entity.user.edit_form', ['user' => $uid], [
      'absolute' => TRUE,
      'base_url' => $base,
      'language' => \Drupal::languageManager()->getLanguage($langcode),
    ])->toString();

    $notification = [
      '#theme' => 'directmail',
      '#notification' => $body,
      '#notification_settings' => $this->t('You get this newsletter because you are a member of @site. <a href=":stop">Stop newsletters</a> with one click, or choose which emails you get in your <a href=":settings">email settings</a>.', [
        '@site' => (string) $this->configFactory->get('system.site')->get('name'),
        ':stop' => $stop_url,
        ':settings' => $settings_url,
      ], ['langcode' => $langcode]),
    ];
    $params = [
      'subject' => $subject,
      'body' => $this->renderer->renderInIsolation($notification),
      'reply-to' => $reply_to,
    ];

    $email = $this->emailFactory->newTypedEmail('social_email_broadcast', 'social_email_broadcast', $params, $fresh);
    $email->addTextHeader('List-Unsubscribe', '<' . $stop_url . '>');
    $email->addTextHeader('List-Unsubscribe-Post', 'List-Unsubscribe=One-Click');
    return (bool) $email->send();
  }

  /**
   * Turns off the member's newsletters, and nothing else.
   *
   * @throws \LogicException
   *   Without the broadcast service, so no Done page is shown for a stop
   *   that was not saved (P9).
   */
  public function stop(UserInterface $account): void {
    if ($this->broadcast === NULL) {
      throw new \LogicException('The newsletter setting cannot be saved: the social_email_broadcast service is missing.');
    }
    $this->broadcast->setBulkEmailUserSettings($account, [self::SETTING => SocialEmailBroadcast::FREQUENCY_NONE]);
    $this->loggerFactory->get('localnodes_platform')->notice('Newsletters stopped by the link for account @uid.', ['@uid' => $account->id()]);
  }

}
