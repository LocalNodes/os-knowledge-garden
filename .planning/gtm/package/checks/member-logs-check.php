<?php
/** Disposable-site fixture, log collector and judge. No raw log output. */
declare(strict_types=1);

use Drupal\Core\Site\Settings;
use Drupal\Core\Url;
use Drupal\dblog\Controller\DbLogController;
use GuzzleHttp\Cookie\CookieJar;

final class MemberLogsError extends RuntimeException {}
function ml85_need(bool $ok, string $label): void {
  if (!$ok) throw new MemberLogsError($label);
}
function ml85_manifest(): array {
  $data = json_decode((string) file_get_contents(__DIR__ . '/manifest.json'), TRUE, 32, JSON_THROW_ON_ERROR);
  ml85_need(is_array($data) && isset($data['markers'], $data['actions'], $data['paid']), 'manifest');
  foreach ($data['markers'] as $id => $word) ml85_need((bool) preg_match('/^canary[a-f0-9]{24}[a-z]+$/D', $word), 'marker_shape');
  return $data;
}
function ml85_save(array $manifest): void {
  ml85_need(file_put_contents(__DIR__ . '/manifest.json', json_encode($manifest, JSON_THROW_ON_ERROR)) !== FALSE, 'manifest_write');
  chmod(__DIR__ . '/manifest.json', 0600);
}
function ml85_route(string $name, array $parameters = []): string {
  \Drupal::service('router.route_provider')->getRouteByName($name);
  return Url::fromRoute($name, $parameters)->toString();
}

final class MemberLogsFixture {
  private string $origin;
  private CookieJar $cookies;
  private $account;
  private array $data = [];

  private function guard(): void {
    ml85_need(PHP_SAPI === 'cli' && class_exists('Drupal') && Settings::get('member_logs_checks') === TRUE, 'disposable_settings_flag');
    ml85_need(getenv('WORKER_ENABLED') === 'false' && getenv('DEMO_MODULE') === 'none', 'worker_off_demo_none');
    ml85_need(getenv('LOCALNODES_DEFER_INDEXING') === '1', 'defer_ai_indexing');
    ml85_need(!\Drupal::state()->get('member_logs_checks.started'), 'fresh_run_only');
    $base = rtrim((string) getenv('MEMBER_LOG_ORIGIN'), '/');
    $parts = parse_url($base);
    ml85_need(is_array($parts) && in_array($parts['scheme'] ?? '', ['http','https'], TRUE) && !empty($parts['host'])
      && !isset($parts['user']) && !isset($parts['pass']) && !isset($parts['query']) && !isset($parts['fragment']) && empty($parts['path']), 'origin');
    $this->origin = $base;
    $manager = \Drupal::entityTypeManager();
    foreach (['localnodes_platform','localnodes_import','social_post','social_comment','social_search','dblog'] as $module) {
      ml85_need(\Drupal::moduleHandler()->moduleExists($module), 'module_' . $module);
    }
    ml85_need((int) $manager->getStorage('group')->getQuery()->accessCheck(FALSE)->count()->execute() <= 1, 'fresh_groups');
    ml85_need((int) $manager->getStorage('node')->getQuery()->accessCheck(FALSE)->count()->execute() <= 2, 'fresh_pages');
    ml85_need((int) $manager->getStorage('user')->getQuery()->accessCheck(FALSE)->count()->execute() <= 4, 'fresh_users');
    foreach ($manager->getStorage('user')->loadMultiple() as $account) {
      if ((int) $account->id() > 1) ml85_need(str_ends_with(strtolower((string) $account->getEmail()), '@example.invalid'), 'fictional_accounts');
    }
    ml85_need((bool) $manager->getStorage('user_role')->load('verified'), 'verified_role');
    ml85_need($manager->hasDefinition('mailer_transport'), 'mail_capture');
    $transport = $manager->getStorage('mailer_transport')->load('smtp');
    ml85_need($transport && $transport->getDsn() === 'smtp://mailpit:1025', 'mailpit_only');
    $host = (string) Settings::get('localnodes_host_report_email', '');
    ml85_need($host === '' || str_ends_with(strtolower($host), '@example.invalid'), 'fictional_host_recipient');
    $paid = getenv('MEMBER_LOG_PAID_AI') === '1';
    if ($paid) {
      ml85_need(\Drupal::moduleHandler()->moduleExists('ai_chatbot'), 'chatbot_enabled');
      ml85_need((getenv('GEMINI_API_KEY') && getenv('GEMINI_KEY_TIER') === 'paid') || getenv('OPENROUTER_API_KEY'), 'paid_provider_configured');
    }
    else ml85_need(!getenv('GEMINI_API_KEY') && !getenv('OPENROUTER_API_KEY'), 'default_run_without_ai_keys');
    $index = $manager->getStorage('search_api_index')->load('social_all');
    ml85_need($index && $index->status() && $index->getServerInstance()->getBackendId() === 'search_api_solr', 'ordinary_search');
    $nonce = bin2hex(random_bytes(12));
    $markers = [];
    foreach (['page','post','comment','search','question','report','control'] as $id) $markers[$id] = 'canary' . $nonce . $id;
    $baseline = \Drupal::database()->select('watchdog','w');
    $baseline->addExpression('MAX(wid)');
    $this->data = ['markers'=>$markers, 'paid'=>$paid, 'actions'=>[], 'baseline_wid'=>(int) $baseline->execute()->fetchField()];
    foreach (['page','post','comment','login','search','report','control'] as $action) $this->data['actions'][$action] = FALSE;
    if ($paid) $this->data['actions']['question'] = FALSE;
    \Drupal::state()->set('member_logs_checks.started', $nonce);
    ml85_save($this->data);
  }

  private function http(string $path, string $method = 'GET', array $options = []): array {
    ml85_need(str_starts_with($path, '/') && !str_starts_with($path, '//'), 'local_path');
    $url = $this->origin . $path;
    for ($n = 0; $n < 6; $n++) {
      $response = \Drupal::httpClient()->request($method, $url, $options + ['cookies'=>$this->cookies,
        'allow_redirects'=>FALSE, 'http_errors'=>FALSE, 'timeout'=>120, 'connect_timeout'=>5]);
      $status = $response->getStatusCode();
      if (!in_array($status,[301,302,303,307,308],TRUE)) return [$status,(string) $response->getBody(),(string) parse_url($url,PHP_URL_PATH)];
      $next = \GuzzleHttp\Psr7\UriResolver::resolve(new \GuzzleHttp\Psr7\Uri($url), new \GuzzleHttp\Psr7\Uri($response->getHeaderLine('Location')));
      $origin = parse_url($this->origin); $parts = parse_url((string) $next);
      ml85_need(($parts['host'] ?? '') === $origin['host'] && ($parts['scheme'] ?? '') === $origin['scheme'] && ($parts['port'] ?? NULL) === ($origin['port'] ?? NULL), 'same_origin');
      $url = (string) $next; $method = 'GET'; $options = [];
    }
    throw new MemberLogsError('redirect_limit');
  }

  private function inputs(string $html, string $selector): array {
    $dom = new DOMDocument(); @$dom->loadHTML($html); $xpath = new DOMXPath($dom);
    $form = $xpath->query($selector)->item(0);
    ml85_need($form instanceof DOMElement, 'real_form');
    $values = [];
    foreach ($xpath->query('.//input[@type="hidden"]', $form) as $input) $values[$input->getAttribute('name')] = $input->getAttribute('value');
    return $values;
  }

  private function step(string $id, callable $operation): void {
    try { $operation(); $this->data['actions'][$id] = TRUE; }
    catch (Throwable $error) { $this->data['actions'][$id] = FALSE; }
    ml85_save($this->data);
    fwrite(STDOUT, 'ACTION item=' . $id . ' completed=' . ($this->data['actions'][$id] ? 'yes' : 'no') . "\n");
  }

  public function run(): int {
    $this->guard();
    $manager = \Drupal::entityTypeManager();
    $password = bin2hex(random_bytes(24));
    $name = 'log_member_' . bin2hex(random_bytes(5));
    $this->account = $manager->getStorage('user')->create(['name'=>$name,'mail'=>$name.'@example.invalid', 'status'=>1, 'roles'=>['verified'],'preferred_langcode'=>'en']);
    $this->account->setPassword($password); $this->account->save();
    $this->data['uid'] = (int) $this->account->id(); ml85_save($this->data);
    $this->cookies = new CookieJar();
    $switch = \Drupal::service('account_switcher'); $switch->switchTo($this->account);
    try {
      $group = $manager->getStorage('group')->create(['type'=>'flexible_group','uid'=>$this->account->id(),
        'label'=>'Fictional log practice house','field_flexible_group_visibility'=>'members',
        'field_group_allowed_visibility'=>['group'],'field_group_allowed_join_method'=>'added']);
      $group->save();
      $this->data['gid'] = (int) $group->id();
      $page = NULL; $post = NULL;
      $this->step('page', function () use ($manager, $group, &$page) {
        $page = $manager->getStorage('node')->create(['type'=>'topic','title'=>'Fictional practice notes', 'uid'=>$this->account->id(),'status'=>1,
          'body'=>['value'=>$this->data['markers']['page'],'format'=>'plain_text'],'field_content_visibility'=>'group','field_topic_comments'=>['status'=>2]]);
        $page->save(); $group->addRelationship($page,'group_node:topic');
        ml85_need($page->access('view',$this->account),'author_reads_page');
        $this->data['nid'] = (int) $page->id();
      });
      $this->step('post', function () use ($manager, $group, &$post) {
        $post = $manager->getStorage('post')->create(['type'=>'post','user_id'=>$this->account->id(),'status'=>1,
          'field_post'=>['value'=>$this->data['markers']['post'],'format'=>'plain_text'], 'field_visibility'=>'3','field_recipient_group'=>$group->id()]);
        $post->save(); ml85_need($post->access('view',$this->account),'author_reads_post');
      });
      $this->step('comment', function () use ($manager, &$page) {
        ml85_need($page !== NULL && !$page->isNew(),'comment_parent');
        $comment = $manager->getStorage('comment')->create(['entity_type'=>'node','entity_id'=>$page->id(), 'field_name'=>'field_topic_comments',
          'comment_type'=>'comment','status'=>1,'uid'=>$this->account->id(),'subject'=>'Fictional reply',
          'field_comment_body'=>['value'=>$this->data['markers']['comment'],'format'=>'plain_text']]);
        $comment->save(); ml85_need($comment->access('view',$this->account),'author_reads_comment');
      });
      $this->step('login', function () use ($password, $page, $post) {
        [$status,$html] = $this->http(ml85_route('user.login')); ml85_need($status===200,'login_page');
        $values = $this->inputs($html,'//form[.//input[@name="name"] and .//input[@name="pass"]]');
        $values += ['name'=>$this->account->getAccountName(),'pass'=>$password,'op'=>'Log in'];
        $this->http(ml85_route('user.login'),'POST',['form_params'=>$values]);
        $response = \Drupal::httpClient()->get($this->origin . ml85_route('user.page'), ['cookies'=>$this->cookies,'allow_redirects'=>FALSE,'http_errors'=>FALSE,'timeout'=>20]);
        ml85_need(in_array($response->getStatusCode(),[302,303],TRUE)
          && parse_url($response->getHeaderLine('Location'),PHP_URL_PATH) === parse_url(ml85_route('entity.user.canonical',['user'=>$this->account->id()]),PHP_URL_PATH),'http_identity');
        foreach (['page'=>$page,'post'=>$post] as $id=>$entity) {
          ml85_need($entity !== NULL && !$entity->isNew(),'saved_content');
          [$code,$body] = $this->http($entity->toUrl()->toString());
          ml85_need($code===200 && str_contains($body,$this->data['markers'][$id]),'http_content_receipt');
          if ($id==='page') ml85_need(str_contains($body,$this->data['markers']['comment']),'http_comment_receipt');
        }
      });
      $password = '';
      $this->step('search', function () {
        ml85_need($this->data['actions']['login'],'login_required');
        $path = ml85_route('view.search_all.page',['keys'=>$this->data['markers']['search']]);
        [$code] = $this->http($path); ml85_need($code===200,'real_search_page');
        // A normal query parameter also exercises the image's no-query log format.
        [$code] = $this->http($path . '?keys=' . $this->data['markers']['search']); ml85_need($code===200,'search_query');
      });
      $this->step('report', function () use ($manager, $group, $page) {
        ml85_need($this->data['actions']['login'] && $page !== NULL,'report_prerequisites');
        $run = $manager->getStorage('localnodes_import_run')->create(['gid'=>$group->id(),'uid'=>$this->account->id(),'kind'=>'files',
          'status'=>'finished','visibility'=>'group','rights_confirmed_by'=>$this->account->id(),'rights_confirmed_at'=>time()]);
        $run->save();
        $manager->getStorage('localnodes_import_item')->create(['run'=>$run->id(),'gid'=>$group->id(),'source_name'=>'fictional-notes.txt','outcome'=>'imported','nid'=>$page->id()])->save();
        ml85_need(\Drupal::service('localnodes_import.report_audience')->isImportedPage($page),'import_report_fixture');
        $path = ml85_route('localnodes_import.report_problem',['topic'=>$page->id()]);
        [$code,$html] = $this->http($path); ml85_need($code===200,'report_form');
        $values = $this->inputs($html,'//form[.//textarea[@name="details"]]');
        $values += ['reason'=>'other','details'=>$this->data['markers']['report'],'contact_email'=>'','website'=>'','op'=>'Send report'];
        [$code,,$last] = $this->http($path,'POST',['form_params'=>$values]);
        ml85_need($code===200 && $last===ml85_route('localnodes_import.report_sent',['topic'=>$page->id()]),'report_sent_receipt');
      });
      if ($this->data['paid']) $this->step('question', function () use ($group) {
        ml85_need($this->data['actions']['login'],'login_required');
        // This is DeepChat's actual session token, never a disabled-CSRF shortcut.
        [$code,$token] = $this->http(ml85_route('ai_chatbot.session'),'POST');
        ml85_need($code===200 && (bool) preg_match('/^[A-Za-z0-9_-]+$/D',$token),'chat_session');
        $path = ml85_route('ai_chatbot.api');
        $path = explode('?', $path, 2)[0] . '?token=' . rawurlencode($token);
        [$code,$body] = $this->http($path,'POST',['json'=>[
          'messages'=>[['role'=>'user','text'=>'What do our practice notes say about ' . $this->data['markers']['question'] . '?']],
          'stream'=>0,'chat_processor_plugin'=>'ai_assistant_api_processor','plugin_configuration'=>['assistant_id'=>'group_assistant'],
          'contexts'=>['group_id'=>(string) $group->id(),'current_route'=>'/group/' . $group->id()],
        ]]);
        $answer = json_decode($body,TRUE,32,JSON_THROW_ON_ERROR);
        ml85_need($code===200 && is_array($answer) && !empty($answer['html']) && empty($answer['error']), 'paid_answer_receipt');
      });
      $this->step('control', function () {
        \Drupal::logger('member_logs_check')->notice('Log check positive control @marker',['@marker'=>$this->data['markers']['control']]);
      });
    }
    finally {
      $switch->switchBack();
      \Drupal::service('session_manager')->delete($this->account->id());
      $this->cookies = new CookieJar(); $password = '';
      ml85_save($this->data);
    }
    $build = is_file('/var/www/html/BUILD_COMMIT') ? trim((string) file_get_contents('/var/www/html/BUILD_COMMIT')) : '';
    fwrite(STDOUT,'SOURCE build=' . (preg_match('/^[a-f0-9]{40}$/D',$build) ? $build : 'UNVERIFIED') . "\n");
    return in_array(FALSE,$this->data['actions'],TRUE) ? 1 : 0;
  }
}

function ml85_dblog(): void {
  ml85_need(Settings::get('member_logs_checks') === TRUE,'disposable_settings_flag');
  $manifest = ml85_manifest();
  $query = \Drupal::database()->select('watchdog','w')->fields('w')->condition('wid',$manifest['baseline_wid'],'>')->orderBy('wid');
  $count = (int) (clone $query)->countQuery()->execute()->fetchField();
  ml85_need($count <= 20000,'bounded_application_log');
  $controller = DbLogController::create(\Drupal::getContainer());
  $handle = fopen(__DIR__ . '/raw/application.log','wb'); ml85_need($handle !== FALSE,'application_capture');
  try {
    foreach ($query->execute() as $row) {
      // Same message formatter as /admin/reports/dblog, plus all detail fields.
      // Raw variables/location/referer are checked as well as rendered text.
      $record = (array) $row;
      $record['reports_message'] = (string) $controller->formatMessage($row);
      ml85_need(fwrite($handle,json_encode($record,JSON_INVALID_UTF8_SUBSTITUTE|JSON_THROW_ON_ERROR)."\n") !== FALSE,'application_write');
    }
  }
  finally { fclose($handle); }
  file_put_contents(__DIR__ . '/raw/application.ok','yes');
}

function ml85_web(): void {
  foreach (['web_access'=>['MEMBER_LOG_ACCESS_PATH','/var/log/apache2/access.log'], 'web_error'=>['MEMBER_LOG_ERROR_PATH','/var/log/apache2/error.log']] as $id=>[$env,$default]) {
    $source = (string) (getenv($env) ?: $default);
    ml85_need(str_starts_with($source,'/'),'absolute_web_log');
    $target = is_link($source) ? readlink($source) : '';
    $stream = match ($target) {
      '/dev/stdout','/proc/self/fd/1','/proc/1/fd/1' => 'app.stdout',
      '/dev/stderr','/proc/self/fd/2','/proc/1/fd/2' => 'app.stderr',
      default => NULL,
    };
    if ($stream !== NULL) {
      ml85_need(is_file(__DIR__ . '/raw/app.ok'),'app_log_capture');
      $source = __DIR__ . '/raw/' . $stream;
    }
    // Never cat a pipe or /proc fd: Apache's stock links use Docker's log stream.
    ml85_need(is_file($source) && is_readable($source) && filesize($source) <= 67108864,'readable_web_log_' . $id);
    ml85_need(copy($source,__DIR__ . '/raw/' . $id . '.log'),'web_log_copy');
    file_put_contents(__DIR__ . '/raw/' . $id . '.ok','yes');
  }
}

final class MemberLogsJudge {
  public static function files(string $place): array {
    $root = __DIR__ . '/raw/';
    $files = match ($place) {
      'web_access','web_error','application' => [$root . $place . '.log'],
      'container' => [$root . 'app.stdout',$root . 'app.stderr'],
      'search' => [$root . 'search.stdout',$root . 'search.stderr'],
      'vector' => [$root . 'vector.stdout',$root . 'vector.stderr'],
      default => throw new MemberLogsError('unknown_place'),
    };
    if (in_array($place,['search','vector'],TRUE) && is_dir($root . $place . '-files')) {
      $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . $place . '-files', FilesystemIterator::SKIP_DOTS));
      foreach ($iterator as $file) {
        ml85_need(!$file->isLink(),'log_symlink');
        if ($file->isFile()) $files[] = $file->getPathname();
      }
    }
    return $files;
  }

  public static function scan(array $files, array $markers): array {
    $seen = array_fill_keys(array_keys($markers),FALSE);
    foreach ($files as $file) {
      ml85_need(is_file($file) && is_readable($file) && filesize($file) <= 67108864,'readable_bounded_log');
      $gzip = str_ends_with($file,'.gz');
      ml85_need(!$gzip || file_get_contents($file,FALSE,NULL,0,2) === "\x1f\x8b",'gzip_header');
      $handle = $gzip ? gzopen($file,'rb') : fopen($file,'rb'); ml85_need($handle !== FALSE,'open_log');
      $carry = ''; $bytes = 0;
      try {
        while (!($gzip ? gzeof($handle) : feof($handle))) {
          $chunk = $gzip ? gzread($handle,65536) : fread($handle,65536);
          ml85_need($chunk !== FALSE,'read_log'); $bytes += strlen($chunk);
          ml85_need($bytes <= 134217728,'expanded_log_bound');
          $text = $carry . $chunk;
          foreach ($markers as $id=>$word) if (stripos($text,$word) !== FALSE) $seen[$id] = TRUE;
          $carry = substr($text,-128);
        }
      }
      finally { $gzip ? gzclose($handle) : fclose($handle); }
    }
    return $seen;
  }

  public static function verdict(string $expected, ?bool $seen, bool $skip): string {
    if ($skip) return 'SKIPPED';
    if ($seen === NULL) return 'FAIL';
    return (($expected === 'PRESENT') === $seen) ? 'PASS' : 'FAIL';
  }

  public static function run(): int {
    $manifest = ml85_manifest(); $totals = ['PASS'=>0,'FAIL'=>0,'SKIPPED'=>0];
    foreach ($manifest['actions'] as $id=>$ok) {
      if ($ok !== TRUE) { fwrite(STDOUT,"FAIL marker=$id place=fixture expected=COMPLETED actual=ERROR\n"); $totals['FAIL']++; }
    }
    $observed = [];
    foreach (['web_access','web_error','application','container','search','vector'] as $place) {
      try {
        $flag = $place === 'container' ? 'app' : $place;
        ml85_need(is_file(__DIR__ . '/raw/' . $flag . '.ok'),'capture_receipt');
        $observed[$place] = self::scan(self::files($place),$manifest['markers']);
      }
      catch (Throwable $error) { $observed[$place] = NULL; }
    }
    $handle = fopen(__DIR__ . '/member-logs-expected.csv','r'); ml85_need($handle !== FALSE,'expected_table');
    ml85_need(fgetcsv($handle) === ['marker','place','expected'],'expected_columns');
    $keys = [];
    while (($row = fgetcsv($handle)) !== FALSE) {
      ml85_need(count($row) === 3,'expected_row'); [$id,$place,$expected] = $row;
      ml85_need(isset($manifest['markers'][$id]) && array_key_exists($place,$observed) && in_array($expected,['PRESENT','ABSENT'],TRUE),'expected_value');
      ml85_need(!isset($keys[$id.':'.$place]),'duplicate_cell'); $keys[$id.':'.$place] = TRUE;
      $skip = $id==='question' && !$manifest['paid'];
      $seen = $observed[$place][$id] ?? NULL;
      $status = self::verdict($expected,$seen,$skip); $totals[$status]++;
      fwrite(STDOUT,"$status marker=$id place=$place expected=$expected actual=" . ($skip?'OFF':($seen===NULL?'ERROR':($seen?'PRESENT':'ABSENT'))) . "\n");
    }
    fclose($handle);
    ml85_need(count($keys)===37,'expected_cell_count');
    foreach (['page','post','comment','search','question','report'] as $id) foreach (array_keys($observed) as $place) ml85_need(isset($keys[$id.':'.$place]),'missing_cell');
    ml85_need(isset($keys['control:application']),'positive_control_cell');
    fwrite(STDOUT,'TOTAL PASS='.$totals['PASS'].' FAIL='.$totals['FAIL'].' SKIPPED='.$totals['SKIPPED']."\n");
    return $totals['FAIL'] ? 1 : 0;
  }
}

// No secret-bearing diagnostics or incidental Drupal output leave the process.
set_error_handler(static function (int $severity): bool {
  if (!(error_reporting() & $severity)) return FALSE;
  throw new MemberLogsError('runtime_diagnostic');
});
ob_start();
try {
  $mode = getenv('MEMBER_LOG_ACTION') ?: 'fixture';
  if ($mode === 'fixture') {
    ml85_need(class_exists('Drupal') && \Drupal::hasContainer(),'run_fixture_through_drush');
    $status = (new MemberLogsFixture())->run();
  }
  elseif ($mode === 'dblog') { ml85_dblog(); $status = 0; }
  elseif ($mode === 'web') { ml85_web(); $status = 0; }
  elseif ($mode === 'judge') $status = MemberLogsJudge::run();
  else throw new MemberLogsError('unknown_action');
}
catch (Throwable $error) { fwrite(STDOUT,"FAIL marker=setup place=runner expected=COMPLETED actual=ERROR\nTOTAL PASS=0 FAIL=1 SKIPPED=0\n"); $status = 2; }
finally { ob_end_clean(); restore_error_handler(); }
exit($status);
