<?php

declare(strict_types=1);

namespace Drupal\localnodes_platform\Plugin\EmailBuilder;

use Drupal\Core\Url;
use Drupal\symfony_mailer\EmailInterface;
use Drupal\symfony_mailer\Processor\EmailBuilderBase;
use Drupal\user\UserInterface;

/**
 * Tells a site manager that someone asks to join a Request to join site.
 *
 * @EmailBuilder(
 *   id = "localnodes_join",
 *   sub_types = {
 *     "request" = @Translation("Someone asks to join"),
 *   },
 *   common_adjusters = {},
 * )
 */
final class JoinRequestEmailBuilder extends EmailBuilderBase {

  /**
   * Takes the manager who gets the mail and the name of who asks.
   */
  public function createParams(EmailInterface $email, ?UserInterface $manager = NULL, string $name = ''): void {
    $email->setParam('user', $manager)->setParam('name', $name);
  }

  /**
   * {@inheritdoc}
   */
  public function init(EmailInterface $email): void {
    parent::init($email);
    $email->setTo($email->getParam('user'));
  }

  /**
   * {@inheritdoc}
   */
  public function build(EmailInterface $email): void {
    $email->setSubject($this->t('@name asks to join @site', [
      '@name' => $email->getParam('name'),
      '@site' => \Drupal::config('system.site')->get('name'),
    ]));
  }

  /**
   * {@inheritdoc}
   */
  public function preRender(EmailInterface $email): void {
    $email->setBody(['#markup' => $this->t('@name made an account and is waiting for approval. To let them in, open the <a href=":url">People page</a>, tick their name and choose Unblock.', [
      '@name' => $email->getParam('name'),
      ':url' => Url::fromRoute('entity.user.collection', [], ['absolute' => TRUE])->toString(),
    ])]);
  }

}
