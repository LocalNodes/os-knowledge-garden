<?php

declare(strict_types=1);

namespace Drupal\localnodes_platform\Controller;

use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Url;
use Drupal\localnodes_platform\Newsletter\NewsletterMailer;
use Drupal\user\UserInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * The newsletter's one-click stop link, /newsletters/stop/{uid}/{hash}.
 *
 * A mail client's RFC 8058 POST carries no cookie and must not be redirected,
 * so this is a plain controller, not a Form API form. It sets no status
 * message, which would start a session and send a cookie.
 */
class NewsletterStopController implements ContainerInjectionInterface {

  public function __construct(
    protected readonly NewsletterMailer $mailer,
    protected readonly EntityTypeManagerInterface $entityTypeManager,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): static {
    return new static(
      $container->get('localnodes_platform.newsletter_mailer'),
      $container->get('entity_type.manager'),
    );
  }

  /**
   * Asks, or stops the member's newsletters and says so.
   *
   * The hash is checked first, in constant time, before any account is
   * loaded; a wrong hash, an unknown account and a deleted account all
   * get the same 404. Only a POST carrying List-Unsubscribe=One-Click in
   * its body (urlencoded or multipart; the page's button sends it as a
   * hidden field) acts. A GET, such as a link scanner's, only asks.
   */
  public function page(Request $request, int $uid, string $hash): array {
    if (!$this->mailer->isStopHash($uid, $hash)) {
      throw new NotFoundHttpException();
    }
    $account = $this->entityTypeManager->getStorage('user')->load($uid);
    if (!$account instanceof UserInterface) {
      throw new NotFoundHttpException();
    }
    if ($request->isMethod('POST') && $request->request->get('List-Unsubscribe') === 'One-Click') {
      $this->mailer->stop($account);
      return $this->build(TRUE, '');
    }
    $action = Url::fromRoute(NewsletterMailer::STOP_ROUTE, ['uid' => $uid, 'hash' => $hash])->toString();
    return $this->build(FALSE, $action);
  }

  /**
   * The page: the question, or Done.
   */
  protected function build(bool $done, string $action_url): array {
    return [
      '#theme' => 'localnodes_newsletter_stop',
      '#site_name' => (string) \Drupal::config('system.site')->get('name'),
      '#action_url' => $action_url,
      '#done' => $done,
      '#cache' => ['max-age' => 0],
    ];
  }

}
