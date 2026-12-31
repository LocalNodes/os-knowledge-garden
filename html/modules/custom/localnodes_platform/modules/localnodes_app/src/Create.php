<?php

declare(strict_types=1);

namespace Drupal\localnodes_app;

use Drupal\comment\CommentInterface;
use Drupal\Component\Utility\Html;
use Drupal\Component\Uuid\Uuid;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Database\Connection;
use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Entity\FieldableEntityInterface;
use Drupal\Core\Lock\LockBackendInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\datetime\Plugin\Field\FieldType\DateTimeItemInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\localnodes_platform\SiteGuide;
use Drupal\node\NodeInterface;
use Drupal\social_group\SetGroupsForNodeService;
use Drupal\social_post\Entity\PostInterface;
use Drupal\taxonomy\TermInterface;

/**
 * Starts groups, and adds events, topics, posts and comments, by the rules of the site's forms.
 *
 * Open Social keeps many of those rules in the forms themselves, so what may
 * be added where is worked out here once, in options(), and whatever is sent is
 * held to it. The app picks each item's UUID: sending the same one again
 * answers with what the first try made.
 */
final class Create {

  /**
   * The app's word for who may see something, and Open Social's.
   */
  private const CONTENT_VISIBILITY = ['public' => 'public', 'community' => 'community', 'members' => 'group'];

  private const POST_VISIBILITY = ['public' => '1', 'community' => '2', 'members' => '3'];

  private const GROUP_VISIBILITY = ['public' => 'public', 'community' => 'community', 'members' => 'members'];

  /**
   * What a group's content may be set to, as the site's form fills it in.
   */
  private const CONTENT_OF_GROUP = [
    'public' => ['public', 'community', 'group'],
    'community' => ['community', 'group'],
    'members' => ['group'],
  ];

  private const JOIN = [Membership::OPEN => 'direct', Membership::REQUEST_ONLY => 'request', Membership::CLOSED => 'added'];

  private const LONGEST_TEXT = 100000;

  public function __construct(
    private readonly EntityTypeManagerInterface $entities,
    private readonly AppViews $views,
    private readonly ConfigFactoryInterface $config,
    private readonly Connection $database,
    private readonly LockBackendInterface $lock,
    private readonly SetGroupsForNodeService $placing,
    private readonly Comments $comments,
  ) {}

  /**
   * What the person may add, and where.
   */
  public function options(AccountInterface $account): array {
    $places = [$this->place(NULL, $account)];
    foreach ($this->views->groupsOf($account) as $group) {
      $places[] = $this->place($group, $account);
    }
    return [
      'group' => $this->entities->getAccessControlHandler('group')->createAccess(AppViews::BUNDLE, $account)
        ? [
          'visibilities' => $this->groupValues('field_flexible_group_visibility', self::GROUP_VISIBILITY),
          'joins' => $this->groupValues('field_group_allowed_join_method', self::JOIN),
        ]
        : NULL,
      'places' => array_values(array_filter($places, static fn (array $place): bool => $place['events'] || $place['topics'] || $place['posts'])),
      'topicTypes' => array_map(static fn (TermInterface $type): array => ['id' => $type->uuid(), 'name' => (string) $type->label()], $this->topicTypes($account)),
    ];
  }

  /**
   * @throws \Drupal\localnodes_app\InvalidInput
   * @throws \Drupal\localnodes_app\Conflict
   */
  public function group(array $sent, AccountInterface $account): GroupInterface {
    return $this->once('group', AppViews::BUNDLE, $sent, $account, function () use ($sent, $account): GroupInterface {
      $may = $this->options($account)['group'] ?? throw new Conflict('The person may not start groups.');
      $visibility = $this->choice($sent, 'visibility', $may['visibilities']);
      $content = self::CONTENT_OF_GROUP[$visibility];
      if ($this->publicIsOff($account)) {
        $content = array_values(array_diff($content, ['public']));
      }
      $group = $this->entities->getStorage('group')->create([
        'type' => AppViews::BUNDLE,
        'uuid' => $sent['id'],
        'uid' => $account->id(),
        'label' => $this->line($sent, 'title'),
        'field_group_description' => $this->text($sent, 'about', $account),
        'field_flexible_group_visibility' => $visibility,
        'field_group_allowed_visibility' => $content,
        'field_group_allowed_join_method' => self::JOIN[$this->choice($sent, 'join', $may['joins'])],
      ]);
      $this->check($group, ['label' => 'title', 'field_group_description' => 'about']);
      // Its creator becomes its organizer when it is saved.
      $group->save();
      return $group;
    });
  }

  /**
   * @throws \Drupal\localnodes_app\InvalidInput
   * @throws \Drupal\localnodes_app\Conflict
   */
  public function event(array $sent, AccountInterface $account): NodeInterface {
    $all_day = $this->yes($sent, 'allDay');
    return $this->node('event', $sent, $account, fn (): array => [
      'body' => $this->text($sent, 'description', $account),
      'field_event_date' => $this->time($sent, 'startsAt', $all_day),
      'field_event_date_end' => $this->time($sent, 'endsAt', $all_day),
      'field_event_all_day' => (int) $all_day,
      'field_event_location' => $this->line($sent, 'location', FALSE),
    ], ['body' => 'description', 'field_event_date' => 'startsAt', 'field_event_date_end' => 'endsAt', 'field_event_location' => 'location']);
  }

  /**
   * @throws \Drupal\localnodes_app\InvalidInput
   * @throws \Drupal\localnodes_app\Conflict
   */
  public function topic(array $sent, AccountInterface $account): NodeInterface {
    return $this->node('topic', $sent, $account, function () use ($sent, $account): array {
      $types = $this->topicTypes($account);
      $uuid = $this->choice($sent, 'typeId', array_map(static fn (TermInterface $type): string => $type->uuid(), $types));
      $type = array_filter($types, static fn (TermInterface $type): bool => $type->uuid() === $uuid);
      return ['body' => $this->text($sent, 'body', $account), 'field_topic_type' => reset($type)->id()];
    }, ['body' => 'body', 'field_topic_type' => 'typeId']);
  }

  /**
   * @throws \Drupal\localnodes_app\InvalidInput
   * @throws \Drupal\localnodes_app\Conflict
   */
  public function post(array $sent, AccountInterface $account): PostInterface {
    return $this->once('post', $this->postType(), $sent, $account, function () use ($sent, $account): PostInterface {
      $group = $this->groupFrom($sent, $account);
      $visibilities = $this->place($group, $account)['posts'] ?: throw new Conflict('The person may not post there.');
      $post = $this->entities->getStorage('post')->create([
        'type' => $this->postType(),
        'uuid' => $sent['id'],
        'user_id' => $account->id(),
        'field_post' => $this->words($sent, 'text'),
        'field_visibility' => self::POST_VISIBILITY[$this->choice($sent, 'visibility', $visibilities)],
      ]);
      $this->check($post, ['field_post' => 'text', 'field_visibility' => 'visibility']);
      // The site's form sets it at the same point: its list of groups to pick
      // from is for another screen.
      $post->set('field_recipient_group', $group?->id());
      $post->save();
      return $post;
    });
  }

  /**
   * Adds a comment to an item the person may view.
   *
   * @throws \Drupal\localnodes_app\InvalidInput
   * @throws \Drupal\localnodes_app\Conflict
   */
  public function comment(FieldableEntityInterface $item, array $sent, AccountInterface $account): CommentInterface {
    $field = $this->comments->field($item) ?? throw new Conflict('Nothing can be said there.');
    $bundle = $item->getFieldDefinition($field)->getSetting('comment_type');
    $comment = $this->once('comment', $bundle, $sent, $account, function () use ($item, $field, $bundle, $sent, $account): CommentInterface {
      if (!$this->comments->mayAdd($item, $account)) {
        throw new Conflict('The person may not comment there.');
      }
      $answers = $sent['replyTo'] ?? NULL;
      $answered = is_string($answers) ? $this->comments->answerable($item, $answers, $account) : NULL;
      if ($answers !== NULL && !$answered) {
        throw new InvalidInput('replyTo', "That comment can't be answered.");
      }
      $comment = $this->entities->getStorage('comment')->create([
        'comment_type' => $bundle,
        'uuid' => $sent['id'],
        'uid' => $account->id(),
        'entity_type' => $item->getEntityTypeId(),
        'entity_id' => $item->id(),
        'field_name' => $field,
        'pid' => $answered?->id(),
        // What the site's form saves too.
        'subject' => '(No subject)',
        'field_comment_body' => $this->words($sent, 'text'),
      ]);
      $this->check($comment, ['field_comment_body' => 'text', 'pid' => 'replyTo']);
      $comment->save();
      return $comment;
    });
    return $this->comments->isOn($comment, $item) ? $comment : throw new Conflict('The id is taken.');
  }

  /**
   * Adds an event or a topic, in its group if it has one.
   */
  private function node(string $bundle, array $sent, AccountInterface $account, callable $values, array $names): NodeInterface {
    return $this->once('node', $bundle, $sent, $account, function () use ($bundle, $sent, $account, $values, $names): NodeInterface {
      $group = $this->groupFrom($sent, $account);
      $place = $this->place($group, $account)["{$bundle}s"];
      if (!$place) {
        throw new Conflict("The person may not add a $bundle there.");
      }
      $node = $this->entities->getStorage('node')->create($values() + [
        'type' => $bundle,
        'uuid' => $sent['id'],
        'uid' => $account->id(),
        'title' => $this->line($sent, 'title'),
        'field_content_visibility' => self::CONTENT_VISIBILITY[$this->choice($sent, 'visibility', $place)],
      ]);
      if ($bundle === 'event' && $node->get('field_event_date_end')->value < $node->get('field_event_date')->value) {
        throw new InvalidInput('endsAt', 'The end has to come after the start.');
      }
      $this->check($node, $names + ['title' => 'title', 'field_content_visibility' => 'visibility']);
      $node->save();
      if ($group) {
        // As the site's form does, right after saving.
        $this->placing->setGroupsForNode($node, [], [$group->id() => $group->id()], [], TRUE);
      }
      return $node;
    });
  }

  /**
   * Who could be allowed to see an event, a topic or a post added there.
   */
  private function place(?GroupInterface $group, AccountInterface $account): array {
    $allowed = social_group_get_allowed_visibility_options_per_group_type($group?->bundle(), $account, NULL, $group);
    $visibilities = array_keys(array_filter(self::CONTENT_VISIBILITY, static fn (string $value): bool => !empty($allowed[$value])));
    $may = fn (string $bundle): bool => $this->entities->getStorage('node_type')->load($bundle)
      && $this->entities->getAccessControlHandler('node')->createAccess($bundle, $account)
      && (!$group || $group->hasPermission("create group_node:$bundle entity", $account));
    return [
      'group' => $group ? ['id' => $group->uuid(), 'title' => (string) $group->label()] : NULL,
      'events' => $may('event') ? $visibilities : [],
      'topics' => $may('topic') ? $visibilities : [],
      'posts' => $this->mayPost($group, $account) ? $visibilities : [],
    ];
  }

  /**
   * As Open Social's post form in the stream (PostGroupBlock).
   */
  private function mayPost(?GroupInterface $group, AccountInterface $account): bool {
    if (!$this->views->hasPosts() || !$this->entities->getAccessControlHandler('post')->createAccess($this->postType(), $account)) {
      return FALSE;
    }
    $switch = $group?->hasField('field_group_posts_enabled') ? $group->get('field_group_posts_enabled') : NULL;
    $off = $switch && !$switch->isEmpty() && !$switch->value;
    return !$group || ($group->hasPermission('add post entities in group', $account) && (!$off || $group->hasPermission('edit group', $account)));
  }

  /**
   * The kind of post the site's own form makes: with photos, if it can.
   */
  private function postType(): string {
    return $this->entities->hasDefinition('post_type') && $this->entities->getStorage('post_type')->load('photo') ? 'photo' : 'post';
  }

  /**
   * The kinds of topic the person may pick, in the site's order.
   *
   * @return \Drupal\taxonomy\TermInterface[]
   */
  private function topicTypes(AccountInterface $account): array {
    $terms = $this->entities->getStorage('taxonomy_term')->loadTree('topic_types', 0, NULL, TRUE);
    $guide = SiteGuide::isEditor($account) ? NULL : SiteGuide::termId();
    return array_values(array_filter($terms, static fn (TermInterface $term): bool => (int) $term->id() !== $guide && $term->access('view', $account)));
  }

  /**
   * Those of the app's words that this site's group field offers.
   */
  private function groupValues(string $field, array $words): array {
    $storage = $this->entities->getStorage('field_storage_config')->load("group.$field");
    $offered = $storage ? options_allowed_values($storage) : [];
    return array_keys(array_filter($words, static fn (string $value): bool => isset($offered[$value])));
  }

  private function publicIsOff(AccountInterface $account): bool {
    return $this->config->get('entity_access_by_field.settings')->get('disable_public_visibility') === 1
      && !$account->hasPermission('override disabled public visibility');
  }

  /**
   * Makes the item, or finds the one an earlier try with this id made.
   */
  private function once(string $type, string $bundle, array $sent, AccountInterface $account, callable $make): ContentEntityInterface {
    $id = $sent['id'] ?? NULL;
    if (!is_string($id) || !Uuid::isValid($id) || $id !== strtolower($id)) {
      throw new InvalidInput('id', 'The id has to be a new UUID.');
    }
    $lock = "localnodes_app.create.$id";
    if (!$this->lock->acquire($lock) && ($this->lock->wait($lock, 10) || !$this->lock->acquire($lock))) {
      throw new Conflict('The first try is still running.');
    }
    try {
      $found = $this->entities->getStorage($type)->loadByProperties(['uuid' => $id]);
      if ($made = reset($found)) {
        if ($made->bundle() !== $bundle || (string) $made->getOwnerId() !== (string) $account->id() || !($type === 'comment' || $made->access('view', $account))) {
          throw new Conflict('The id is taken.');
        }
        return $made;
      }
      $transaction = $this->database->startTransaction();
      try {
        return $make();
      }
      catch (\Throwable $problem) {
        $transaction->rollBack();
        throw $problem;
      }
    }
    finally {
      // Commits first, so the next try finds the item.
      unset($transaction);
      $this->lock->release($lock);
    }
  }

  /**
   * Holds the item to the site's own rules for its fields.
   *
   * @param \Drupal\Core\Entity\ContentEntityInterface $entity
   *   The item.
   * @param string[] $names
   *   The app's name for each field.
   */
  private function check(ContentEntityInterface $entity, array $names): void {
    foreach ($entity->validate() as $violation) {
      $field = explode('.', $violation->getPropertyPath())[0];
      throw new InvalidInput($names[$field] ?? '', Html::decodeEntities(strip_tags((string) $violation->getMessage())));
    }
  }

  private function groupFrom(array $sent, AccountInterface $account): ?GroupInterface {
    $id = $sent['groupId'] ?? NULL;
    if ($id === NULL) {
      return NULL;
    }
    foreach ($this->views->groupsOf($account) as $group) {
      if ($group->uuid() === $id) {
        return $group;
      }
    }
    // The same for a group that is hidden from them and one that isn't there.
    throw new InvalidInput('groupId', 'Pick one of your groups.');
  }

  private function choice(array $sent, string $name, array $from): string {
    $value = $sent[$name] ?? NULL;
    return is_string($value) && in_array($value, $from, TRUE) ? $value : throw new InvalidInput($name, 'Pick one of the choices.');
  }

  private function yes(array $sent, string $name): bool {
    $value = $sent[$name] ?? NULL;
    return is_bool($value) ? $value : throw new InvalidInput($name, 'This has to be yes or no.');
  }

  /**
   * One line of plain text.
   */
  private function line(array $sent, string $name, bool $required = TRUE): ?string {
    $value = $sent[$name] ?? NULL;
    if ($value !== NULL && !is_string($value)) {
      throw new InvalidInput($name, 'This has to be text.');
    }
    $value = trim((string) preg_replace('/\s+/u', ' ', (string) $value));
    if ($value === '' && $required) {
      throw new InvalidInput($name, 'This is needed.');
    }
    return $value === '' ? NULL : $value;
  }

  /**
   * Plain text as the site keeps it: escaped, with its paragraphs.
   */
  private function text(array $sent, string $name, AccountInterface $account): array {
    $value = $this->words($sent, $name);
    $format = $this->entities->getStorage('filter_format')->load('basic_html');
    if (!$format?->access('use', $account)) {
      return ['value' => $value, 'format' => 'plain_text'];
    }
    $paragraphs = preg_split('/\n\s*\n/', Html::escape($value));
    return ['value' => '<p>' . implode("</p>\n<p>", array_map(static fn (string $some): string => str_replace("\n", "<br>", $some), $paragraphs)) . '</p>', 'format' => 'basic_html'];
  }

  /**
   * Plain text, however many lines.
   */
  private function words(array $sent, string $name): string {
    $value = $sent[$name] ?? NULL;
    if (!is_string($value) || trim($value) === '') {
      throw new InvalidInput($name, 'This is needed.');
    }
    if (mb_strlen($value) > self::LONGEST_TEXT) {
      throw new InvalidInput($name, 'This is too long.');
    }
    return trim(str_replace(["\r\n", "\r"], "\n", $value));
  }

  /**
   * A moment as Open Social keeps it: in UTC, or for all day just the date.
   *
   * Without an offset it is a time in the person's own zone, as on the site's
   * own form.
   */
  private function time(array $sent, string $name, bool $all_day): string {
    $value = $sent[$name] ?? NULL;
    $time = is_string($value) && preg_match('/^\d{4}-\d\d-\d\dT\d\d:\d\d(:\d\d(\.\d+)?)?(Z|[+-]\d\d:\d\d)?$/', $value) ? date_create_immutable($value) : FALSE;
    if (!$time || $time->format('Y-m-d') !== substr($value, 0, 10)) {
      throw new InvalidInput($name, 'Pick a date and a time.');
    }
    return $all_day
      ? $time->format('Y-m-d') . 'T00:00:00'
      : $time->setTimezone(new \DateTimeZone(DateTimeItemInterface::STORAGE_TIMEZONE))->format(DateTimeItemInterface::DATETIME_STORAGE_FORMAT);
  }

}
