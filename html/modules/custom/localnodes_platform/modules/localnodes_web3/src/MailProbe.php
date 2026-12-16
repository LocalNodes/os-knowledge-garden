<?php

declare(strict_types=1);

namespace Drupal\localnodes_web3;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\State\StateInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mailer\Transport\Smtp\SmtpTransport;
use Symfony\Component\Mailer\Transport\Smtp\Stream\SocketStream;
use Symfony\Component\Mailer\Transport\TransportInterface;

/**
 * Whether the site's mail service is taking mail, checked without any mail.
 *
 * The emailed-link page says plainly when sign-in mail cannot go out. That
 * notice must not depend on any link request: a link is only sent to an
 * address that has an account, so a notice set by a failed send would tell
 * the next visitor that some address has one. So this check alone sets it.
 * It opens the site's default mail connection and closes it again: it sends
 * no message and reads no account. It runs from cron, at most once per ten
 * minutes.
 *
 * Only a mail server connection can be checked this way. For any other kind
 * of mail transport the answer is unknown and nothing is stored, so the
 * notice stays as it was. The same for the install's placeholder login
 * (localnodes_platform's mail set-up, until the site's own key is placed):
 * a site without its key is not checked, so a test or development site
 * never dials the mail service.
 */
final class MailProbe {

  /**
   * The State key that is TRUE while the mail service is not answering.
   */
  public const DOWN = 'localnodes_web3.mail_down';

  /**
   * The State key with the time of the last check from cron.
   */
  public const LAST_CHECK = 'localnodes_web3.mail_probe_last';

  /**
   * Seconds between two checks from cron.
   */
  public const INTERVAL = 600;

  /**
   * Seconds the check waits for the mail server.
   */
  private const TIMEOUT = 10.0;

  /**
   * The password in the install's placeholder mail login.
   */
  private const PLACEHOLDER = 'placeholder';

  /**
   * Gives the default transport's DSN, or NULL.
   *
   * @var \Closure(): ?string
   */
  private \Closure $dsn;

  /**
   * Makes a transport from a DSN.
   *
   * @var \Closure(string): \Symfony\Component\Mailer\Transport\TransportInterface
   */
  private \Closure $connect;

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly StateInterface $state,
    private readonly TimeInterface $time,
    private readonly LoggerInterface $logger,
    ?\Closure $dsn = NULL,
    ?\Closure $connect = NULL,
  ) {
    $this->dsn = $dsn ?? fn (): ?string => $this->defaultDsn();
    $this->connect = $connect ?? static fn (string $dsn): TransportInterface => Transport::fromDsn($dsn);
  }

  /**
   * Whether the last check found the mail service not answering.
   */
  public function isDown(): bool {
    return $this->state->get(self::DOWN) === TRUE;
  }

  /**
   * Checks now and stores the answer.
   *
   * @return bool|null
   *   TRUE when the mail service answered, FALSE when it did not, NULL when
   *   it cannot be checked (nothing is stored then).
   */
  public function check(): ?bool {
    try {
      $dsn = ($this->dsn)();
      if (!is_string($dsn) || $dsn === '' || parse_url($dsn, PHP_URL_PASS) === self::PLACEHOLDER) {
        return NULL;
      }
      $transport = ($this->connect)($dsn);
    }
    catch (\Throwable) {
      // A DSN no transport takes cannot send either.
      $transport = NULL;
      $up = FALSE;
    }
    if ($transport instanceof SmtpTransport) {
      $stream = $transport->getStream();
      if ($stream instanceof SocketStream) {
        $stream->setTimeout(self::TIMEOUT);
      }
      try {
        $transport->start();
        $transport->stop();
        $up = TRUE;
      }
      catch (\Throwable) {
        $up = FALSE;
      }
    }
    if (!isset($up)) {
      return NULL;
    }
    if ($up) {
      $this->state->delete(self::DOWN);
    }
    else {
      $this->state->set(self::DOWN, TRUE);
      $this->logger->warning('The mail service did not answer; sign-in emails cannot go out.');
    }
    return $up;
  }

  /**
   * Checks when the last check from cron is at least ten minutes old.
   */
  public function checkFromCron(): void {
    $now = $this->time->getRequestTime();
    $last = (int) $this->state->get(self::LAST_CHECK, 0);
    if ($now - $last < self::INTERVAL) {
      return;
    }
    $this->state->set(self::LAST_CHECK, $now);
    $this->check();
  }

  /**
   * The DSN of the site's default mail transport, if it has one.
   *
   * The transport is a config entity, loaded with the site's overrides, so
   * a DSN set in settings.php is the one read here.
   */
  private function defaultDsn(): ?string {
    if (!$this->entityTypeManager->hasDefinition('mailer_transport')) {
      return NULL;
    }
    $class = $this->entityTypeManager->getDefinition('mailer_transport')->getClass();
    $transport = method_exists($class, 'loadDefault') ? $class::loadDefault() : NULL;
    if ($transport === NULL || !method_exists($transport, 'getDsn')) {
      return NULL;
    }
    $dsn = $transport->getDsn();
    return is_string($dsn) ? $dsn : NULL;
  }

}
