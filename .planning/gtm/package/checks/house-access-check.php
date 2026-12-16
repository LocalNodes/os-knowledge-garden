<?php
/**
 * Throwaway-site access matrix. Invoke with drush php:script, never by web.
 * Policy values live only in house-access-expected.csv.
 */
declare(strict_types=1);

use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\File\FileExists;
use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\Session\AnonymousUserSession;
use Drupal\Core\Site\Settings;
use Drupal\Core\Url;
use Drupal\views\Views;
use GuzzleHttp\Cookie\CookieJar;

final class HouseAccessSetupError extends RuntimeException {}

final class HouseAccessCheck {
  private array $policy = [];
  private array $actors = [];
  private array $groups = [];
  private array $items = [];
  private array $clients = [];
  private array $totals = ['PASS' => 0, 'FAIL' => 0, 'NOT DECIDED' => 0];
  private string $run;
  private string $origin;
  private int $ownerId = 0;
  private ?string $ownerPassword = NULL;
  private bool $ownerActive = FALSE;
  private bool $ownerTouched = FALSE;
  private string $stage = 'guard';
  private float $deadline;
  private array $optional = [];

  public function __construct() {
    $this->deadline = microtime(TRUE) + 900;
    $this->run = 'h84' . bin2hex(random_bytes(5));
    $base = rtrim((string) getenv('HOUSE_ACCESS_BASE_URL'), '/');
    $parts = parse_url($base);
    $this->need(is_array($parts) && in_array($parts['scheme'] ?? '', ['http', 'https'], TRUE)
      && !empty($parts['host']) && !isset($parts['user']) && !isset($parts['pass'])
      && !isset($parts['query']) && !isset($parts['fragment']) && empty($parts['path']), 'base_url');
    $this->origin = $base;
    $handle = fopen(__DIR__ . '/house-access-expected.csv', 'r');
    $this->need($handle !== FALSE, 'expected_table');
    $columns = fgetcsv($handle);
    while (($values = fgetcsv($handle)) !== FALSE) {
      $this->need(count($values) === count($columns), 'expected_table_columns');
      $row = array_combine($columns, $values);
      $key = $row['persona'];
      $this->need(!isset($this->policy[$key]), 'duplicate_persona');
      foreach ($row as $name => $value) {
        if (!in_array($name, ['persona', 'source'], TRUE)) {
          $this->need(in_array($value, ['ALLOW', 'DENY', 'NOT_DECIDED'], TRUE), 'expected_table_value');
        }
      }
      $this->policy[$key] = $row;
    }
    fclose($handle);
  }

  private function need(bool $ok, string $label): void {
    if (!$ok) throw new HouseAccessSetupError($label);
  }

  private function emit(string $who, string $item, string $channel, string $expect, string $actual, string $detail = ''): void {
    $status = $actual === 'ERROR' ? 'FAIL' : ($expect === 'NOT_DECIDED' ? 'NOT DECIDED' : ($expect === $actual ? 'PASS' : 'FAIL'));
    $this->totals[$status]++;
    // Only fixture labels, booleans, status codes and fixed diagnostics leave this process.
    fwrite(STDOUT, "$status persona=$who item=$item channel=$channel expected=$expect actual=$actual" . ($detail === '' ? '' : " detail=$detail") . "\n");
  }

  private function route(string $name, array $parameters = []): string {
    \Drupal::service('router.route_provider')->getRouteByName($name);
    return Url::fromRoute($name, $parameters)->toString();
  }

  private function guard(): void {
    $this->need(PHP_SAPI === 'cli' && Settings::get('house_access_checks') === TRUE, 'throwaway_settings_flag');
    $this->need(getenv('WORKER_ENABLED') === 'false' && getenv('DEMO_MODULE') === 'none', 'worker_off_demo_none');
    $this->need(getenv('LOCALNODES_DEFER_INDEXING') === '1', 'defer_ai_indexing');
    $this->need(!getenv('GEMINI_API_KEY') && !getenv('OPENROUTER_API_KEY'), 'throwaway_without_ai_keys');
    $this->need(!\Drupal::state()->get('house_access_checks.started'), 'fresh_run_only');
    $template = \Drupal::state()->get('localnodes.community_template', []);
    $this->need(($template['id'] ?? '') === 'housing_coop', 'housing_coop_template');
    foreach (['localnodes_platform', 'social_group_flexible_group', 'social_post', 'social_comment', 'social_event', 'social_search'] as $module) {
      $this->need(\Drupal::moduleHandler()->moduleExists($module), 'required_module_' . $module);
    }
    $entities = \Drupal::entityTypeManager();
    $this->need($entities->hasDefinition('mailer_transport'), 'capture_mail_transport');
    $transport = $entities->getStorage('mailer_transport')->load('smtp');
    $this->need($transport && $transport->getDsn() === 'smtp://mailpit:1025', 'mailpit_transport_only');
    $this->need((int) $entities->getStorage('group')->getQuery()->accessCheck(FALSE)->count()->execute() <= 1, 'fresh_groups');
    $this->need((int) $entities->getStorage('node')->getQuery()->accessCheck(FALSE)->count()->execute() <= 2, 'fresh_content');
    $this->need((int) $entities->getStorage('user')->getQuery()->accessCheck(FALSE)->count()->execute() <= 4, 'fresh_accounts');
    foreach ($entities->getStorage('user')->loadMultiple() as $account) {
      if ((int) $account->id() > 1) $this->need(str_ends_with(strtolower((string) $account->getEmail()), '@example.invalid'), 'fictional_accounts_only');
    }
    foreach (['verified', 'sitemanager', 'contentmanager'] as $role) {
      $this->need((bool) $entities->getStorage('user_role')->load($role), 'shipped_role_' . $role);
    }
    $this->ownerId = (int) \Drupal::state()->get('localnodes.organizer_uid', 0);
    $owner = $entities->getStorage('user')->load($this->ownerId);
    $this->need($this->ownerId > 1 && $owner && $owner->hasRole('sitemanager'), 'recorded_organizer');
    $this->need(str_ends_with(strtolower((string) $owner->getEmail()), '@example.invalid'), 'fictional_recorded_organizer');
    foreach (['user.login', 'user.page', 'social_group.stream', 'view.group_members.page_group_members', 'view.search_all.page', 'social_core.homepage'] as $route) {
      $this->route($route, match ($route) {
        'social_group.stream', 'view.group_members.page_group_members' => ['group' => 1],
        'view.search_all.page' => ['keys' => 'probe'], default => [],
      });
    }
    $this->optional = [
      'poll' => \Drupal::moduleHandler()->moduleExists('localnodes_quick_poll') && $entities->hasDefinition('poll'),
      'messages' => \Drupal::moduleHandler()->moduleExists('private_message') && $entities->hasDefinition('private_message_thread'),
    ];
    $build = (string) getenv('BUILD_COMMIT');
    if (!preg_match('/^[a-f0-9]{40}$/D', $build)) $build = 'UNVERIFIED';
    fwrite(STDOUT, 'SOURCE fixture=' . $this->run . ' build=' . $build . "\n");
    fwrite(STDOUT, 'FEATURE quick_poll=' . ($this->optional['poll'] ? 'on' : 'off')
      . ' messages=' . ($this->optional['messages'] ? 'on' : 'off') . "\n");
    \Drupal::state()->set('house_access_checks.started', $this->run);
  }

  private function saveAs($account, callable $callback): mixed {
    $switch = \Drupal::service('account_switcher');
    $switch->switchTo($account);
    try { return $callback(); }
    finally { $switch->switchBack(); }
  }

  private function accounts(): void {
    $storage = \Drupal::entityTypeManager()->getStorage('user');
    $owner = $storage->load($this->ownerId);
    $this->ownerPassword = (string) $owner->getPassword();
    $this->ownerActive = $owner->isActive();
    foreach (array_keys($this->policy) as $who) {
      if ($who === 'visitor') {
        $this->actors[$who] = ['account' => new AnonymousUserSession(), 'password' => NULL];
        continue;
      }
      $password = bin2hex(random_bytes(24));
      if ($who === 'site_organizer') {
        $account = $owner;
        $this->ownerTouched = TRUE;
        $account->activate();
      }
      else {
        $roles = ['verified'];
        if (in_array($who, ['site_manager', 'content_manager'], TRUE)) $roles[] = str_replace('_', '', $who);
        $account = $storage->create(['name' => $this->run . '_' . $who,
          'mail' => $this->run . '.' . $who . '@example.invalid', 'status' => 1,
          'roles' => $roles, 'preferred_langcode' => 'en']);
      }
      $account->setPassword($password);
      $account->save();
      $this->actors[$who] = ['account' => $account, 'password' => $password];
    }
  }

  private function item(string $id, EntityInterface $entity, string $scope, string $marker, array $extra = []): void {
    $this->items[$id] = ['entity' => $entity, 'scope' => $scope, 'marker' => $marker] + $extra;
  }

  private function topic(string $id, string $scope, string $owner, bool $file = FALSE): EntityInterface {
    return $this->saveAs($this->actors[$owner]['account'], function () use ($id, $scope, $owner, $file) {
      $marker = $this->run . $id;
      $node = \Drupal::entityTypeManager()->getStorage('node')->create([
        'type' => 'topic', 'title' => $marker, 'status' => 1,
        'uid' => $this->actors[$owner]['account']->id(), 'field_content_visibility' => $scope === 'public' ? 'public' : 'group',
        'body' => ['value' => '<p>' . $marker . ' ' . $this->run . $scope . '</p>', 'format' => 'basic_html'],
        'field_topic_comments' => ['status' => 2],
      ]);
      $node->save();
      $this->groups[$scope]->addRelationship($node, 'group_node:topic');
      $this->item($id, $node, $scope, $marker, ['author' => $owner]);
      if ($file) {
        $directory = 'private://house-access-' . $this->run;
        $this->need(\Drupal::service('file_system')->prepareDirectory($directory, FileSystemInterface::CREATE_DIRECTORY), 'fixture_file_directory');
        $content = $marker . 'attachment';
        $attachment = \Drupal::service('file.repository')->writeData($content, $directory . '/' . $scope . '.txt', FileExists::Error);
        $attachment->setOwnerId($this->actors[$owner]['account']->id());
        $attachment->setPermanent();
        $attachment->save();
        $node->set('field_files', [['target_id' => $attachment->id(), 'display' => 1]])->save();
        $this->item($scope . '_file', $attachment, $scope, $content, ['parent' => $id, 'file' => TRUE]);
      }
      return $node;
    });
  }

  private function post(string $id, string $scope, string $owner): EntityInterface {
    return $this->saveAs($this->actors[$owner]['account'], function () use ($id, $scope, $owner) {
      $marker = $this->run . $id;
      $post = \Drupal::entityTypeManager()->getStorage('post')->create([
        'type' => 'post', 'user_id' => $this->actors[$owner]['account']->id(), 'status' => 1,
        'field_post' => ['value' => '<p>' . $marker . '</p>', 'format' => 'basic_html'],
        'field_visibility' => $scope === 'public' ? '1' : '3', 'field_recipient_group' => $this->groups[$scope]->id(),
      ]);
      $post->save();
      $this->item($id, $post, $scope, $marker, ['author' => $owner]);
      return $post;
    });
  }

  private function comment(string $id, string $parent, string $owner, bool $onlyComment = FALSE): EntityInterface {
    return $this->saveAs($this->actors[$owner]['account'], function () use ($id, $parent, $owner, $onlyComment) {
      $target = $this->items[$parent];
      $isPost = $target['entity']->getEntityTypeId() === 'post';
      $marker = $this->run . $id;
      $comment = \Drupal::entityTypeManager()->getStorage('comment')->create([
        'entity_type' => $target['entity']->getEntityTypeId(), 'entity_id' => $target['entity']->id(),
        'field_name' => $isPost ? 'field_post_comments' : 'field_topic_comments',
        'comment_type' => $isPost ? 'post_comment' : 'comment', 'status' => 1,
        'uid' => $this->actors[$owner]['account']->id(), 'subject' => $marker,
        'field_comment_body' => ['value' => '<p>' . $marker . '</p>', 'format' => 'basic_html'],
      ]);
      $comment->save();
      $this->item($id, $comment, $target['scope'], $marker, ['parent' => $parent, 'author' => $owner, 'comment_only' => $onlyComment]);
      return $comment;
    });
  }

  private function fixtures(): void {
    $manager = \Drupal::entityTypeManager();
    foreach (['a' => 'organizer_a', 'b' => 'member_b', 'public' => 'member_a'] as $scope => $owner) {
      $this->groups[$scope] = $this->saveAs($this->actors[$owner]['account'], function () use ($scope, $owner, $manager) {
        $group = $manager->getStorage('group')->create([
          'type' => 'flexible_group', 'uid' => $this->actors[$owner]['account']->id(),
          'label' => $this->run . $scope, 'field_group_description' => ['value' => 'Fictional access-check group.', 'format' => 'basic_html'],
          'field_flexible_group_visibility' => $scope === 'public' ? 'public' : 'members',
          'field_group_allowed_visibility' => [$scope === 'public' ? 'public' : 'group'],
          'field_group_allowed_join_method' => $scope === 'public' ? 'direct' : 'added',
        ]);
        $group->save();
        return $group;
      });
    }
    foreach (['member_a', 'organizer_a', 'left_a', 'removed_a', 'safety_removed_a'] as $who) {
      if (!$this->groups['a']->getMember($this->actors[$who]['account'])) {
        $values = $who === 'organizer_a' ? ['group_roles' => ['flexible_group-group_manager']] : [];
        $this->groups['a']->addMember($this->actors[$who]['account'], $values);
      }
    }
    if (!$this->groups['b']->getMember($this->actors['member_b']['account'])) $this->groups['b']->addMember($this->actors['member_b']['account']);
    foreach (['a' => 'member_a', 'b' => 'member_b', 'public' => 'member_a'] as $scope => $owner) {
      $this->topic($scope . '_page', $scope, $owner, TRUE);
      $this->post($scope . '_post', $scope, $owner);
      $this->comment($scope . '_comment', $scope . '_page', $owner);
      $event = $this->saveAs($this->actors[$owner]['account'], function () use ($scope, $owner, $manager) {
        $event = $manager->getStorage('node')->create([
          'type' => 'event', 'uid' => $this->actors[$owner]['account']->id(), 'status' => 1,
          'title' => $this->run . $scope . 'event', 'body' => ['value' => $this->run . $scope . 'event ' . $this->run . $scope, 'format' => 'plain_text'],
          'field_content_visibility' => $scope === 'public' ? 'public' : 'group',
          'field_event_date' => gmdate('Y-m-d\TH:i:s', time() + 86400),
          'field_event_date_end' => gmdate('Y-m-d\TH:i:s', time() + 90000),
          'field_event_enroll' => 1, 'field_hide_enrollments' => 0, 'field_event_send_confirmation' => 0, 'field_enroll_method' => 1,
        ]);
        $event->save();
        $this->groups[$scope]->addRelationship($event, 'group_node:event');
        return $event;
      });
      $this->item($scope . '_event', $event, $scope, $this->run . $scope . 'event');
      if ($this->optional['poll']) {
        $choiceStorage = $manager->getStorage('poll_choice');
        $choices = [];
        foreach (['Morning', 'Evening'] as $choice) $choices[] = ['entity' => $choiceStorage->create(['choice' => $choice, 'langcode' => 'en'])];
        $poll = $manager->getStorage('poll')->create(['uid' => $this->actors[$owner]['account']->id(),
          'question' => $this->run . $scope . 'poll', 'choice' => $choices, 'status' => 1,
          'runtime' => 0, 'quick_poll_group' => $this->groups[$scope]->id()]);
        $poll->save();
        $this->item($scope . '_poll', $poll, $scope, $this->run . $scope . 'poll', ['poll' => TRUE]);
      }
    }
    foreach (['left_a', 'removed_a', 'safety_removed_a'] as $who) {
      $this->topic($who . '_page', 'a', $who);
      $this->post($who . '_post', 'a', $who);
      $this->comment($who . '_comment_only', 'a_page', $who, TRUE);
    }
    if ($this->optional['messages']) {
      $message = $manager->getStorage('private_message')->create([
        'owner' => $this->actors['member_a']['account']->id(),
        'message' => ['value' => $this->run . 'conversation', 'format' => 'plain_text'], 'created' => time(),
      ]);
      $message->save();
      $thread = $manager->getStorage('private_message_thread')->create([
        'members' => [$this->actors['member_a']['account']->id(), $this->actors['organizer_a']['account']->id()],
        'private_messages' => [$message->id()],
      ]);
      $thread->save();
      $this->item('conversation', $thread, 'dm', $this->run . 'conversation');
      $this->item('message', $message, 'dm', $this->run . 'conversation', ['parent' => 'conversation']);
    }
  }

  private function request(string $who, string $path, string $method = 'GET', array $form = []): array {
    $this->need(microtime(TRUE) < $this->deadline, 'run_deadline');
    $this->need(str_starts_with($path, '/') && !str_starts_with($path, '//'), 'local_request_path');
    $url = $this->origin . $path;
    for ($redirect = 0; $redirect < 6; $redirect++) {
      $options = ['cookies' => $this->clients[$who], 'allow_redirects' => FALSE, 'http_errors' => FALSE,
        'timeout' => 20, 'connect_timeout' => 5, 'headers' => ['Accept' => 'text/html']];
      if ($method === 'POST') $options['form_params'] = $form;
      $response = \Drupal::httpClient()->request($method, $url, $options);
      $code = $response->getStatusCode();
      $body = (string) $response->getBody();
      if (!in_array($code, [301, 302, 303, 307, 308], TRUE)) return [$code, $body, (string) parse_url($url, PHP_URL_PATH)];
      $next = \GuzzleHttp\Psr7\UriResolver::resolve(new \GuzzleHttp\Psr7\Uri($url), new \GuzzleHttp\Psr7\Uri($response->getHeaderLine('Location')));
      $parts = parse_url((string) $next);
      $expected = parse_url($this->origin);
      $this->need(($parts['scheme'] ?? '') === $expected['scheme'] && ($parts['host'] ?? '') === $expected['host']
        && ($parts['port'] ?? NULL) === ($expected['port'] ?? NULL), 'same_origin_redirect');
      $url = (string) $next;
      // Never forward credentials across a redirect, even a same-origin one.
      $method = 'GET';
      $form = [];
    }
    throw new HouseAccessSetupError('redirect_limit');
  }

  private function sessions(): void {
    foreach ($this->actors as $who => $data) {
      $this->clients[$who] = new CookieJar();
      if ($who === 'visitor') continue;
      [$code, $html] = $this->request($who, $this->route('user.login'));
      $this->need($code === 200, 'login_page');
      $dom = new DOMDocument();
      @$dom->loadHTML($html);
      $xpath = new DOMXPath($dom);
      $form = $xpath->query('//form[.//input[@name="name"] and .//input[@name="pass"]]')->item(0);
      $this->need($form instanceof DOMElement, 'password_login_form');
      $values = [];
      foreach ($xpath->query('.//input[@type="hidden"]', $form) as $hidden) $values[$hidden->getAttribute('name')] = $hidden->getAttribute('value');
      $values['name'] = $data['account']->getAccountName();
      $values['pass'] = $data['password'];
      $values['op'] = 'Log in';
      $this->request($who, $this->route('user.login'), 'POST', $values);
      // Core's /user redirects to the current account. Check that server answer,
      // not just a cookie or a public profile that an anonymous visitor can read.
      $response = \Drupal::httpClient()->get($this->origin . $this->route('user.page'), [
        'cookies' => $this->clients[$who], 'allow_redirects' => FALSE, 'http_errors' => FALSE, 'timeout' => 20,
      ]);
      $identity = parse_url($response->getHeaderLine('Location'), PHP_URL_PATH);
      $canonical = parse_url($this->route('entity.user.canonical', ['user' => $data['account']->id()]), PHP_URL_PATH);
      $this->need(in_array($response->getStatusCode(), [302, 303], TRUE) && $identity === $canonical, 'http_identity_' . $who);
      unset($values);
    }
    foreach (['left_a', 'removed_a', 'safety_removed_a'] as $who) {
      [$code, $body] = $this->request($who, $this->path($this->items[$who . '_page']));
      $this->need($code === 200 && str_contains($body, $this->items[$who . '_page']['marker']), 'member_before_departure');
    }
  }

  private function departures(): void {
    $this->saveAs($this->actors['left_a']['account'], fn() => $this->groups['a']->removeMember($this->actors['left_a']['account']));
    foreach (['removed_a', 'safety_removed_a'] as $who) {
      $this->saveAs($this->actors['organizer_a']['account'], fn() => $this->groups['a']->removeMember($this->actors[$who]['account']));
    }
    // The supplied hub exports no implemented safety-close choice/service.
    // Do not invent a state key or report an ordinary removal as safety closure.
    $this->emit('safety_removed_a', 'safety_close_setup', 'fixture', 'ALLOW', 'ERROR', 'no_source_backed_safety_action_in_export');
    foreach (['left_a', 'removed_a', 'safety_removed_a'] as $who) {
      $this->comment($who . '_later_page_reply', $who . '_page', 'organizer_a');
      $this->comment($who . '_later_post_reply', $who . '_post', 'organizer_a');
    }
  }

  private function prepareListings(): void {
    // The same three producer queues used by the mail kit. Never drain a mail,
    // digest, Advanced Queue, import, cron or embedding worker here.
    foreach (['activity_logger_message', 'activity_creator_logger', 'activity_creator_activities'] as $name) {
      $queue = \Drupal::queue($name);
      $worker = \Drupal::service('plugin.manager.queue_worker')->createInstance($name);
      for ($n = 0; $n < 500 && ($entry = $queue->claimItem(120)); $n++) {
        try { $worker->processItem($entry->data); $queue->deleteItem($entry); }
        catch (Throwable $error) { $queue->releaseItem($entry); throw $error; }
      }
      $this->need((int) $queue->numberOfItems() === 0, 'bounded_activity_queue');
    }
    $index = \Drupal::entityTypeManager()->getStorage('search_api_index')->load('social_all');
    $this->need($index && $index->status() && $index->getServerInstance()->getBackendId() === 'search_api_solr', 'ordinary_solr_index');
    $this->need((int) $index->getTrackerInstance()->getRemainingItemsCount() <= 500, 'bounded_search_fixture');
    for ($n = 0; $n < 20 && (int) $index->getTrackerInstance()->getRemainingItemsCount() > 0; $n++) $index->indexItems(50);
    $this->need((int) $index->getTrackerInstance()->getRemainingItemsCount() === 0, 'ordinary_search_index_complete');
    // Search API Solr's SolrCommitTrait uses this same synchronous commit;
    // do not score missing hits while fixture writes await an auto-commit.
    $backend = $index->getServerInstance()->getBackend();
    $connector = $backend->getSolrConnector();
    $update = $connector->getUpdateQuery();
    $update->addCommit(TRUE, TRUE, TRUE);
    $connector->update($update, $backend->getCollectionEndpoint($index));
  }

  private function path(array $item): string {
    if (!empty($item['file'])) {
      $url = \Drupal::service('file_url_generator')->generateAbsoluteString($item['entity']->getFileUri());
      return (string) parse_url($url, PHP_URL_PATH);
    }
    if (isset($item['parent'])) return $this->path($this->items[$item['parent']]);
    return $item['entity']->toUrl()->toString();
  }

  private function author(array $item): ?string {
    return isset($item['parent']) ? $this->author($this->items[$item['parent']]) : ($item['author'] ?? NULL);
  }

  private function expected(string $who, array $item, string $operation = 'view', bool $listing = FALSE): string {
    $row = $this->policy[$who];
    $scope = $item['scope'];
    if ($operation !== 'view') return $row['write_' . $scope];
    if ($scope === 'dm') return $row['dm'];
    if (!empty($item['poll'])) return $row['poll_' . $scope];
    if ($scope === 'a' && in_array($who, ['left_a', 'removed_a', 'safety_removed_a'], TRUE) && $this->author($item) === $who) {
      if ($listing) return $row['retained_listing'];
      if (!empty($item['file'])) return $row['retained_attachment'];
      return $row['own_retained'];
    }
    if (!empty($item['comment_only']) && $item['author'] === $who) return $row['comment_only'];
    return $row[($listing ? 'listing_' : '') . $scope];
  }

  private function context($account): void {
    foreach (['getAvailableNodeIds', 'getAllGroupsForUser'] as $name) drupal_static_reset($name);
    foreach (['node', 'post', 'comment', 'file', 'group', 'poll', 'private_message', 'private_message_thread'] as $type) {
      if (\Drupal::entityTypeManager()->hasDefinition($type)) \Drupal::entityTypeManager()->getAccessControlHandler($type)->resetCache();
    }
  }

  private function httpObservation(string $who, string $path, string $marker): array {
    [$code, $body, $last] = $this->request($who, $path);
    $found = str_contains(html_entity_decode($body, ENT_QUOTES | ENT_HTML5), $marker);
    if ($found) return [$code === 200 ? 'ALLOW' : 'ERROR', (string) $code];
    if (in_array($code, [401, 403, 404], TRUE)) return ['DENY', (string) $code];
    $login = parse_url($this->route('user.login'), PHP_URL_PATH);
    if ($code === 200 && $last === $login) return ['DENY', 'login'];
    return ['ERROR', (string) $code];
  }

  private function linksTo(string $html, string $path): bool {
    $dom = new DOMDocument();
    @$dom->loadHTML($html);
    foreach ($dom->getElementsByTagName('a') as $link) {
      if (parse_url(html_entity_decode($link->getAttribute('href')), PHP_URL_PATH) === parse_url($path, PHP_URL_PATH)) return TRUE;
    }
    return FALSE;
  }

  private function listing(string $who, string $kind, string $scope): void {
    $route = $kind === 'search' ? 'view.search_all.page' : 'social_core.homepage';
    $params = $kind === 'search' ? ['keys' => $this->run . $scope] : [];
    $path = $this->route($route, $params);
    $viewName = $kind === 'search' ? 'search_all' : 'activity_stream';
    $display = $kind === 'search' ? 'page' : 'block_stream_homepage';
    $view = Views::getView($viewName);
    $this->need((bool) $view, 'required_listing_view');
    $view->setDisplay($display);
    if ($kind === 'home') $view->setItemsPerPage(0);
    $render = $view->buildRenderable($display, $kind === 'search' ? [$this->run . $scope] : []);
    $apiHtml = (string) \Drupal::service('renderer')->renderInIsolation($render);
    $view->destroy();
    [$code, $httpHtml] = $this->request($who, $path);
    foreach ($this->items as $id => $item) {
      if ($item['scope'] !== $scope || !in_array($item['entity']->getEntityTypeId(), ['node', 'post', 'comment'], TRUE)) continue;
      if ($kind === 'search' && $item['entity']->getEntityTypeId() !== 'node') continue;
      $expected = $this->expected($who, $item, 'view', TRUE);
      if ($kind === 'home' && $expected === 'ALLOW') $expected = $this->policy[$who]['feed_when_readable'];
      foreach (['views' => $apiHtml, 'http' => $httpHtml] as $channel => $html) {
        $seen = $this->linksTo($html, $this->path($item));
        // A poll or query input can echo the search word. Only a result link
        // to this fixture counts as a search result; feed bodies may add markers.
        if ($kind === 'home') $seen = $seen || str_contains($html, $item['marker']);
        $actual = $channel === 'http' && !in_array($code, [200, 401, 403, 404], TRUE) ? 'ERROR' : ($seen ? 'ALLOW' : 'DENY');
        $this->emit($who, $id, $kind . '_' . $channel, $expected, $actual, $channel === 'http' ? (string) $code : '');
      }
    }
    // Separately catch name/relationship metadata in activity rows whose
    // access-checked body is empty. No query word is echoed on the home feed.
    if ($kind === 'home' && $scope !== 'public') {
      foreach (['views' => $apiHtml, 'http' => $httpHtml] as $channel => $html) {
        $actual = str_contains($html, $this->run . $scope) ? 'ALLOW' : 'DENY';
        $this->emit($who, $scope . '_house_metadata', 'home_' . $channel, ($this->policy[$who]['listing_' . $scope] === 'ALLOW' ? $this->policy[$who]['feed_when_readable'] : $this->policy[$who]['listing_' . $scope]), $actual);
      }
    }
  }

  private function matrix(): void {
    foreach ($this->actors as $who => $data) {
      $this->saveAs($data['account'], function () use ($who, $data) {
        $this->context($data['account']);
        foreach ($this->items as $id => $item) {
          foreach (['view', 'update', 'delete'] as $operation) {
            if (!empty($item['file']) && $operation !== 'view') continue;
            try {
              $op = !empty($item['file']) ? 'download' : $operation;
              $actual = $item['entity']->access($op, $data['account'], TRUE)->isAllowed() ? 'ALLOW' : 'DENY';
              $this->emit($who, $id, 'entity_' . $op, $this->expected($who, $item, $operation), $actual);
            }
            catch (Throwable $error) { $this->emit($who, $id, 'entity_' . $operation, $this->expected($who, $item, $operation), 'ERROR', 'access_check'); }
          }
          try {
            [$actual, $detail] = $this->httpObservation($who, $this->path($item), $item['marker']);
            $this->emit($who, $id, 'http_view', $this->expected($who, $item), $actual, $detail);
          }
          catch (Throwable $error) { $this->emit($who, $id, 'http_view', $this->expected($who, $item), 'ERROR', 'request'); }
        }
        foreach ($this->groups as $scope => $group) {
          $groupExpected = $scope === 'public' ? $this->policy[$who]['open_structure'] : $this->policy[$who]['structure_' . $scope];
          $this->emit($who, $scope . '_group', 'entity_view', $groupExpected, $group->access('view', $data['account'], TRUE)->isAllowed() ? 'ALLOW' : 'DENY');
          foreach (['front' => $group->toUrl()->getRouteName(), 'stream' => 'social_group.stream', 'members' => 'view.group_members.page_group_members'] as $kind => $route) {
            $expected = $scope === 'public' ? $this->policy[$who]['open_structure'] : $this->policy[$who]['structure_' . $scope];
            try {
              $allowed = \Drupal::service('access_manager')->checkNamedRoute($route, ['group' => $group->id()], $data['account'], TRUE)->isAllowed();
              $this->emit($who, $scope . '_' . $kind, 'route', $expected, $allowed ? 'ALLOW' : 'DENY');
              [$actual, $detail] = $this->httpObservation($who, $this->route($route, ['group' => $group->id()]), $this->run . $scope);
              $this->emit($who, $scope . '_' . $kind, 'http', $expected, $actual, $detail);
            }
            catch (Throwable $error) { $this->emit($who, $scope . '_' . $kind, 'route_http', $expected, 'ERROR', 'group_request'); }
          }
          foreach (['search', 'home'] as $kind) {
            try { $this->listing($who, $kind, $scope); }
            catch (Throwable $error) { $this->emit($who, $scope . '_' . $kind, 'views_http', 'ALLOW', 'ERROR', 'listing_setup'); }
          }
        }
      });
    }
  }

  private function finish(): void {
    foreach ($this->actors as $who => &$data) {
      if ($who !== 'visitor') \Drupal::service('session_manager')->delete($data['account']->id());
      $data['password'] = NULL;
    }
    unset($data);
    if ($this->ownerTouched) {
      $storage = \Drupal::entityTypeManager()->getStorage('user');
      $storage->resetCache([$this->ownerId]);
      $owner = $storage->load($this->ownerId);
      $owner->set('pass', $this->ownerPassword);
      $owner->set('status', $this->ownerActive ? 1 : 0)->save();
    }
    $this->ownerPassword = NULL;
    $this->clients = [];
  }

  public function run(): int {
    $exit = 0;
    try {
      foreach (['guard', 'accounts', 'fixtures', 'sessions', 'departures', 'prepareListings', 'matrix'] as $stage) {
        $this->stage = $stage;
        $this->$stage();
      }
    }
    catch (Throwable $error) {
      $detail = $error instanceof HouseAccessSetupError ? $error->getMessage() : 'stage_' . $this->stage;
      $this->emit('setup', 'run', 'fixture', 'ALLOW', 'ERROR', $detail);
      $exit = 2;
    }
    finally {
      try { $this->finish(); }
      catch (Throwable $error) { $this->emit('cleanup', 'sessions_owner', 'fixture', 'ALLOW', 'ERROR', 'cleanup_incomplete'); $exit = 2; }
    }
    fwrite(STDOUT, 'TOTAL PASS=' . $this->totals['PASS'] . ' FAIL=' . $this->totals['FAIL'] . ' NOT_DECIDED=' . $this->totals['NOT DECIDED'] . "\n");
    return $exit ?: ($this->totals['FAIL'] ? 1 : 0);
  }
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
  fwrite(STDERR, "INCOMPLETE: run through drush php:script\n");
  exit(2);
}
set_error_handler(static function (int $severity): bool {
  if (!(error_reporting() & $severity)) return FALSE;
  throw new RuntimeException('suppressed_runtime_diagnostic');
});
ob_start();
try { $kit = new HouseAccessCheck(); $status = $kit->run(); }
catch (Throwable $error) { fwrite(STDOUT, "FAIL persona=setup item=bootstrap channel=fixture expected=ALLOW actual=ERROR\nTOTAL PASS=0 FAIL=1 NOT_DECIDED=0\n"); $status = 2; }
finally { ob_end_clean(); restore_error_handler(); }
exit($status);
