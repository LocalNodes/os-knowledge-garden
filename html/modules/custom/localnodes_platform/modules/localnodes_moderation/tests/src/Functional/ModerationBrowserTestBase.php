<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_moderation\Functional;

use Drupal\comment\CommentInterface;
use Drupal\comment\Entity\Comment;
use Drupal\Core\Entity\EntityInterface;
use Drupal\group\Entity\Group;
use Drupal\group\Entity\GroupInterface;
use Drupal\node\Entity\Node;
use Drupal\node\NodeInterface;
use Drupal\search_api\Entity\Server;
use Drupal\social_post\Entity\Post;
use Drupal\Tests\BrowserTestBase;
use Drupal\user\UserInterface;

/**
 * A real install with the platform on, and people, groups and items.
 *
 * The platform is installed as the start script does after the site install;
 * this module and Open Social's reporting come in as its requirements.
 */
abstract class ModerationBrowserTestBase extends BrowserTestBase {

  protected $profile = 'social';

  protected $defaultTheme = 'socialblue';

  protected $strictConfigSchema = FALSE;

  /** @var \Drupal\user\UserInterface[] */
  protected array $people = [];

  protected function setUp(): void {
    ob_start();
    try {
      parent::setUp();
    }
    finally {
      ob_end_clean();
    }
    $solr = Server::load('social_solr');
    if ($solr !== NULL) {
      $backend_config = $solr->getBackendConfig();
      $backend_config['connector_config']['host'] = 'solr.invalid';
      $solr->setBackendConfig($backend_config)->save();
    }
    $this->container->get('module_installer')->install(['localnodes_platform']);
    $this->rebuildAll();
    $this->container->get('module_handler')->loadAll();
  }

  protected function person(string $name, array $roles = ['verified']): UserInterface {
    return $this->people[$name] ??= $this->createUser([], $name, FALSE, ['roles' => $roles]);
  }

  /** A flexible group: visibility public, community or members. */
  protected function group(string $label, string $visibility, string $owner): GroupInterface {
    $group = Group::create([
      'type' => 'flexible_group',
      'label' => $label,
      'uid' => $this->person($owner)->id(),
      'field_flexible_group_visibility' => $visibility,
      'field_group_allowed_visibility' => $visibility === 'members' ? ['group'] : ['public', 'community', 'group'],
      'field_group_allowed_join_method' => 'added',
    ]);
    $group->save();
    return $group;
  }

  /** A topic, event or page; in a group when one is given. */
  protected function page(string $type, string $title, string $author, ?GroupInterface $group = NULL, ?string $visibility = NULL, array $more = []): NodeInterface {
    $values = [
      'type' => $type, 'title' => $title, 'uid' => $this->person($author)->id(),
      'status' => NodeInterface::PUBLISHED,
      'body' => ['value' => "Words of $title.", 'format' => 'basic_html'],
      'field_content_visibility' => $visibility ?? ($group === NULL ? 'community' : 'group'),
    ] + $more;
    if ($type === 'event') {
      $values += ['field_event_date' => '2027-03-11T01:00:00', 'field_event_date_end' => '2027-03-11T03:00:00'];
    }
    $node = Node::create($values);
    $node->save();
    $group?->addRelationship($node, "group_node:$type");
    return $node;
  }

  /** A post or photo post; in a group when one is given. */
  protected function post(string $words, string $author, ?GroupInterface $group = NULL, string $visibility = '2', string $type = 'post'): EntityInterface {
    $post = Post::create([
      'type' => $type, 'user_id' => $this->person($author)->id(), 'status' => 1,
      'field_post' => ['value' => $words, 'format' => 'plain_text'],
      'field_visibility' => $visibility,
      'field_recipient_group' => $group?->id(),
    ]);
    $post->save();
    return $post;
  }

  /** A reply on a topic, event or post. */
  protected function reply(EntityInterface $parent, string $words, string $author): CommentInterface {
    $on_post = $parent->getEntityTypeId() === 'post';
    $field = $on_post ? 'field_post_comments' : ($parent->bundle() === 'event' ? 'field_event_comments' : 'field_topic_comments');
    $reply = Comment::create([
      'entity_type' => $parent->getEntityTypeId(), 'entity_id' => $parent->id(),
      'field_name' => $field, 'comment_type' => $on_post ? 'post_comment' : 'comment',
      'field_comment_body' => ['value' => $words, 'format' => 'plain_text'],
      'uid' => $this->person($author)->id(), 'status' => CommentInterface::PUBLISHED,
    ]);
    $reply->save();
    return $reply;
  }

  /** Whether an item still exists, read from storage. */
  protected function exists(EntityInterface $item): bool {
    $storage = \Drupal::entityTypeManager()->getStorage($item->getEntityTypeId());
    $storage->resetCache([$item->id()]);
    return $storage->load($item->id()) !== NULL;
  }

  /** Presses the first submit button whose label matches. */
  protected function pressFirstButton(string $pattern): void {
    foreach ($this->getSession()->getPage()->findAll('css', 'input[type="submit"], button[type="submit"]') as $button) {
      if (preg_match($pattern, (string) ($button->getAttribute('value') ?: $button->getText()))) {
        $button->press();
        return;
      }
    }
    $this->fail('No button matching ' . $pattern . ' on ' . $this->getUrl());
  }

  /** The address of an item's delete form. */
  protected function deletePath(EntityInterface $item): string {
    return match ($item->getEntityTypeId()) {
      'node' => '/node/' . $item->id() . '/delete',
      'post' => '/post/' . $item->id() . '/delete',
      default => '/comment/' . $item->id() . '/delete',
    };
  }

  /** A member's report on an item, as the report form saves it. */
  protected function report(EntityInterface $item, string $reporter, string $reason = 'Other', string $words = ''): \Drupal\flag\FlaggingInterface {
    $terms = \Drupal::entityTypeManager()->getStorage('taxonomy_term')->loadByProperties(['vid' => 'report_reasons', 'name' => $reason]);
    $type = $item->getEntityTypeId();
    $report = \Drupal\flag\Entity\Flagging::create([
      'uid' => $this->person($reporter)->id(),
      'flag_id' => 'report_' . $type,
      'entity_type' => $type,
      'entity_id' => $item->id(),
      'global' => 0,
      'field_reason' => reset($terms)->id(),
      'field_other_reason' => $words,
      'field_status' => 1,
    ]);
    $report->save();
    return $report;
  }

  /**
   * The visitor's own token for an address.
   *
   * Made as the site makes it for the signed-in browser: from the seed kept
   * in that visitor's session. A token made in the test's own process belongs
   * to no visitor and is refused whatever the address, so a refusal asked
   * with it would prove nothing about our own rule.
   */
  protected function tokenFor(string $path): string {
    $session = (string) \Drupal::database()->select('sessions', 's')->fields('s', ['session'])
      ->condition('s.uid', $this->loggedInUser->id())->orderBy('s.timestamp', 'DESC')->range(0, 1)->execute()->fetchField();
    $this->assertSame(1, preg_match('/"s";s:\d+:"([^"]+)"/', $session, $found), 'The visitor has a token seed.');
    $key = $found[1] . \Drupal::service('private_key')->get() . \Drupal\Core\Site\Settings::getHashSalt();
    return \Drupal\Component\Utility\Crypt::hmacBase64(ltrim($path, '/'), $key);
  }

  /**
   * Opens an address that needs the visitor's own token, with that token.
   *
   * The token goes in as a query value: written into the path, the test
   * browser would encode the question mark and ask for another address.
   */
  protected function getWithToken(string $path): void {
    $this->drupalGet($path, ['query' => ['token' => $this->tokenFor($path)]]);
  }

  /**
   * The visitor was sent to a group's first page.
   *
   * A member who asks for a page of their group that is not for them is sent
   * to the group's first page, its stream, and sees nothing of the page asked
   * for.
   */
  protected function assertSentToFirstPageOf(int|string $group_id, string $message = ''): void {
    $this->assertSame(200, $this->getSession()->getStatusCode(), $message);
    $this->assertSame("/group/$group_id/stream", (string) parse_url($this->getUrl(), PHP_URL_PATH), $message);
  }

  /** Whether a report is still open, read from storage. */
  protected function isOpen(\Drupal\flag\FlaggingInterface $report): bool {
    $storage = \Drupal::entityTypeManager()->getStorage('flagging');
    $storage->resetCache([$report->id()]);
    $fresh = $storage->load($report->id());
    return $fresh !== NULL && (bool) $fresh->get('field_status')->value;
  }

}
