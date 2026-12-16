# Phase 22: Document Importer & Cited Group Answers - Pattern Map

**Mapped:** 2026-11-04
**Files analyzed:** 44 (new + modified, grouped where they share one analog)
**Analogs found:** 38 / 44

Tracked-source rule: every path we EDIT is git-tracked (`html/modules/custom/**`, `docker/entrypoint.sh`, `patches/`, root test config). Paths under `html/profiles/contrib/social/**`, `html/modules/contrib/**` and `html/core/**` are **reference-only**; copy their shape, never edit them (fixes to contrib go in `patches/` + `composer.json extra.patches`).

There are **no existing custom tests** except `localnodes_web3/tests/src/Unit/SmokeTest.php`. No custom module yet has a routing file with group permissions, a content entity, a batch, a form or a theme negotiator. Those take Open Social or core as the reference.

## File Classification

### A. `social_ai_indexing` (modified + new; KNOW-03/04, F-1..F-4)

| File | Role | Data Flow | Closest Analog | Match |
|------|------|-----------|----------------|-------|
| `social_ai_indexing/src/EventSubscriber/SearchQuerySubscriber.php` (MOD: fail closed, required-field check, `abort()`) | event subscriber | request-response (query alter) | itself, lines 91-128 | exact |
| `social_ai_indexing/src/Service/PermissionFilterService.php` (MOD: visibility matrix, server-side membership, comment entity type) | service | request-response | itself, lines 83-148, 166-198 | exact |
| `social_ai_indexing/src/Plugin/search_api/processor/FileContentExtractor.php` (MOD F-4: `extractor_manager`, FileTextStore, MIME list) | processor | transform / file-I/O | itself + `GroupMetadata.php` | exact |
| `social_ai_indexing/src/Plugin/search_api/processor/CitationMetadata.php` (MOD: `citation_source_url/license/attribution`; stop storing absolute URL as link) | processor | transform | itself, lines 32-59, 173-200 | exact |
| NEW comment visibility processor (e.g. `.../processor/ContentVisibilityMetadata.php`, copies parent post's `field_content_visibility` onto comments) | processor | transform | `GroupMetadata.php` (comment→parent hop, lines 66-74) | exact |
| `social_ai_indexing/src/Rag/PermissionAwareRagTool.php` (NEW, class swap for `ai_search:rag_search`) | plugin (function call) | request-response | contrib `ai_search/src/Plugin/AiFunctionCall/RagTool.php:80-145` (reference) + AI-SPEC §4 step 2 | role-match |
| `social_ai_indexing/src/Citation/{RetrievedSource,SourceRegistry,CitedAnswer,CitationRewriter,UncitableAnswerException}.php` (NEW) | utility / value objects | transform | none in custom; AI-SPEC §4 steps 2-5 | no analog |
| `social_ai_indexing/src/EventSubscriber/CitationRewriteSubscriber.php` (NEW) | event subscriber | event-driven | `SearchQuerySubscriber.php` (structure, `getSubscribedEvents`) | role-match |
| `social_ai_indexing/src/EventSubscriber/GeminiRequestConfigSubscriber.php` (NEW) | event subscriber | event-driven | `SearchQuerySubscriber.php` | role-match |
| `social_ai_indexing/src/Service/CitationGuardAgentRunner.php` (NEW, decorates `ai_assistant_api.agent_runner`) | service decorator | request-response | none in custom; AI-SPEC §4 step 5 | no analog |
| `social_ai_indexing/src/Service/FileTextStore.php` (NEW, key_value cache) | service | CRUD (key_value) | `PermissionFilterService.php` (service shape, constructor DI) | role-match |
| `social_ai_indexing/src/Service/AiOverviewService.php` (MOD: tag, SourceRegistry numbering, rewrite, `Xss::filter`) | service | request-response | itself, `buildContext()` :95, `summarize()` :146 | exact |
| `social_ai_indexing/src/Controller/AiOverviewController.php` (MOD: cache tag `search_api_list:social_posts`, sanitise) | controller | request-response | itself, lines 62-105 | exact |
| `social_ai_indexing/social_ai_indexing.services.yml` (MOD) | config | — | itself, lines 1-28 | exact |
| `social_ai_indexing/social_ai_indexing.module` (MOD: `hook_ai_function_call_info_alter`; group_id stays a hint) | module hooks | — | itself, lines 63-100 | exact |
| `social_ai_indexing/config/optional/ai_agents.ai_agent.group_assistant.yml` (MOD: prompt `[R#]`, `max_loops: 5`) | config | — | itself, lines 7-40 | exact |
| `social_ai_indexing/js/deepchat-links.js` (MOD only if Sources-list shape changes) | client JS | event-driven | itself | exact |
| `social_ai_indexing/scripts/verify_cited_answers.php` (NEW live check D-20; persona switching) | script | batch | `scripts/verify_permission_filters.php` lines 1-60 | exact |
| `social_ai_indexing/tests/src/Unit/Citation/CitationRewriterTest.php`, `tests/src/Unit/Rag/*`, `tests/src/Kernel/*` (NEW) | test | — | `localnodes_web3/tests/src/Unit/SmokeTest.php` | role-match (harness only) |
| `social_ai_indexing/tests/fixtures/eval/cases.yml` (NEW) | fixture | — | none | no analog |

### B. `localnodes_platform` (modified config)

| File | Role | Data Flow | Closest Analog | Match |
|------|------|-----------|----------------|-------|
| `localnodes_platform/localnodes_platform.info.yml` (MOD: add `localnodes_import:localnodes_import`) | config | — | itself lines 6-21 | exact |
| `localnodes_platform/config/install/search_api.index.social_comments.yml` (MOD: add `field_content_visibility` + new processor) | config | — | itself lines 14-30, 66-86 (`group_id` + `group_metadata`) | exact |
| `localnodes_platform/config/install/search_api.index.social_posts.yml` + `ai_search.index.social_posts.yml` / `social_comments.yml` (MOD: citation_source_* fields, `indexing_option: attributes`) | config | — | the same files' existing `citation_*` entries | exact |
| `localnodes_platform/config/install/ai_assistant_api.ai_assistant.group_assistant.yml` (MOD: drop temperature/topP/topK lines 42-50, `history_context_length: 5`, sync instructions) | config | — | itself | exact |
| `localnodes_platform/localnodes_platform.install` (MOD only if extra install-time wiring is needed) | install hook | — | itself lines 16-87 | exact |

### C. `localnodes_import` (NEW module, D-10)

| File | Role | Data Flow | Closest Analog | Match |
|------|------|-----------|----------------|-------|
| `localnodes_import/localnodes_import.info.yml` | config | — | `social_ai_indexing.info.yml`, `localnodes_web3.info.yml` | exact |
| `localnodes_import/localnodes_import.install` | install hook | — | `localnodes_platform.install` (`_grant_chatbot_access` lines 78-87) | exact |
| `localnodes_import/localnodes_import.group.permissions.yml` | config | — | ref `social_event/social_event.group.permissions.yml` | exact |
| `localnodes_import/localnodes_import.links.task.yml` | config | — | ref `social_group/social_group.links.task.yml:25-35` | exact |
| `localnodes_import/localnodes_import.routing.yml` | route | request-response | `social_ai_indexing.routing.yml` + ref `social_group_request.routing.yml:14-23` | exact |
| `localnodes_import/localnodes_import.libraries.yml` | config | — | `social_ai_indexing.libraries.yml` | exact |
| `localnodes_import/localnodes_import.services.yml` | config | — | `social_ai_indexing.services.yml` | exact |
| `localnodes_import/localnodes_import.module` (extra field Source box, `hook_node_view`, `hook_node_delete`, `hook_theme`) | module hooks | — | `social_ai_indexing.module` lines 11-27 (`hook_theme`); ref `social_content_block.module` for `hook_entity_extra_field_info` | role-match |
| `src/Controller/UploadController.php` (JSON, one file/request) | controller | request-response / file-I/O | `AiOverviewController.php` (ControllerBase + `create()` + JsonResponse) | role-match |
| `src/Controller/{ImportLandingController,RunReportController,SearchStatusController}.php` | controller | request-response | `AiOverviewController.php` | role-match |
| `src/Form/{UploadFilesForm,ImportWebPagesForm,RefreshFromSourceConfirmForm}.php` | form | request-response | none in custom; core `FormBase` / `ConfirmFormBase` | no custom analog |
| `src/Batch/ImportBatch.php` | batch | batch | ref `social_profile_privacy/src/Service/SocialProfilePrivacyBatchHelper.php:20-121` | exact (role) |
| `src/Entity/{ImportRun,ImportItem}.php` | model (content entity, base fields) | CRUD | ref `social_queue_storage/src/Entity/QueueStorageEntity.php` | role-match |
| `src/Access/ImportLogAccessControlHandler.php` | access handler | request-response | ref `social_queue_storage/.../QueueStorageEntityAccessControlHandler` | role-match |
| `src/Service/{DocumentTextExtractor,DuplicateFinder,SearchStatus,TopicFactory}.php` | service | file-I/O / CRUD | `PermissionFilterService.php` (DI shape) + `GroupMetadata.php:103-141` (group_content query) | role-match |
| `src/Service/{SafeFetcher,MediaWikiClient,WebPageExtractor,HtmlSanitizer}.php` | service | request-response (outbound HTTP) / transform | none in repo | no analog |
| `src/Theme/BatchThemeNegotiator.php` | service (theme_negotiator) | request-response | ref core `system/tests/modules/theme_test/src/Theme/CustomThemeNegotiator.php` | role-match |
| `config/install/field.storage.node.field_source_*.yml`, `field.field.node.topic.field_source_*.yml`, `filter.format.imported_html.yml` | config | — | ref `social_node/config/install/field.storage.node.field_files.yml`, `social_editor/config/install/filter.format.restricted_html.yml` | exact |
| `js/{upload.js,progress-a11y.js}` | client JS | event-driven | `social_ai_indexing/js/ai-overview.js` (Drupal.behaviors + fetch) | role-match |
| `templates/localnodes-import-*.html.twig` | template | — | `social_ai_indexing/templates/social-ai-overview.html.twig` | role-match |
| `tests/src/{Unit,Kernel,Functional}/...` incl. `WebPageFetcherSsrfTest.php`; `tests/fixtures/{import,mediawiki}` | test | — | `SmokeTest.php` | role-match (harness only) |

### D. Infrastructure / root

| File | Role | Data Flow | Closest Analog | Match |
|------|------|-----------|----------------|-------|
| `docker/entrypoint.sh` (MOD: worker loop before `exec apache2-foreground`, line 242) | infra script | batch (recurring) | itself, lines 141-147 (cron) and 236-242 | exact |
| `patches/gemini-provider-reset-content-parts.patch` + `composer.json extra.patches` (NEW) | patch | — | `patches/gemini-provider-chat-with-tools-and-roles.patch`, `composer.json:89-92` | exact |
| `composer.json` / `composer.lock` (add `fivefilters/readability.php`, `symfony/http-client` if needed) | config | — | Phase 18 lock procedure (STATE.md:112-116) | process-only |
| `tests/a11y/{playwright.config.ts,global-setup.ts,import.spec.ts}`, root `package.json` devDeps | test | — | `vitest.config.ts` (root; note `tests/**/*.test.ts` include) | partial |
| `.ddev` private-files fix (Pitfall 5) | infra config | — | none | no analog |

---

## Pattern Assignments

### `SearchQuerySubscriber.php` (event subscriber, query alter) — MODIFY

**Analog:** itself, `html/modules/custom/social_ai_indexing/src/EventSubscriber/SearchQuerySubscriber.php`

Keep the registration and index allow-list (lines 49-52, 77-81):
```php
protected const AI_SEARCH_INDEXES = ['social_posts', 'social_comments'];
public static function getSubscribedEvents(): array {
  return [SearchApiEvents::QUERY_PRE_EXECUTE => ['onQueryPreExecute', 100]];
}
```
**The fail-open block to replace** (lines 111-127): the `catch (\Exception $e)` only logs a warning and lets the query run. Replace it with the AI-SPEC §4 step 3 form: a required-field loop (`$index->getField('group_id' | 'field_content_visibility') === NULL` → `$query->abort(...)`), `catch (\Throwable)` → `$query->abort('Permission filter failed')`. Lines 100-109 (scope from `ai_search_scope_group_id` option, then `aiAssistantRunner->getContext()['group_id']`) stay, but the value is only passed as a *hint*.

---

### `PermissionFilterService.php` (service) — MODIFY

**Analog:** itself. Constructor DI shape (lines 62-72, services.yml line 4: `['@group.membership_loader', '@current_user', '@current_route_match', '@entity_type.manager']`).

Reuse `getAccessibleGroupIds()` as-is (lines 83-107; already fails safe to `[]`).

**Defect F-1 is here** (lines 141-144): a group scope adds only `group_id` and returns, with no membership or visibility check:
```php
if ($scopeGroupId !== NULL) {
  $query->addCondition('group_id', $scopeGroupId);
  return;
}
```
Replace with the AI-SPEC §4 step 3 visibility matrix (`$visible` base list, `$group->access('view')` else `abort`, add `'group'` only if `in_array($scope, getAccessibleGroupIds())`, always add `field_content_visibility IN $visible`).

**`filterResultsByAccess()`** (lines 166-198): line 171 defaults the type to `node`, so comment results load the wrong entity. Parse `entity:(node|comment)/(\d+):` instead (same regex as `PermissionAwareRagTool::loadFromDrupalId()`), and skip on any exception (already does at 188-194).

---

### New comment visibility processor (processor, transform)

**Analog:** `html/modules/custom/social_ai_indexing/src/Plugin/search_api/processor/GroupMetadata.php`

Annotation + property definition (lines 14-47); copy, change id/label/type to `string` and property `field_content_visibility` (or a distinct processor property name that the index maps to `field_content_visibility`):
```php
/**
 * @SearchApiProcessor(
 *   id = "group_metadata",
 *   label = @Translation("Group Metadata"),
 *   ...
 *   stages = { "add_properties" = 0, },
 * )
 */
class GroupMetadata extends ProcessorPluginBase {
  public function getPropertyDefinitions(DatasourceInterface $datasource = NULL): array {
    if (!$datasource) {
      $properties['group_id'] = new ProcessorProperty([... 'type' => 'integer', 'processor_id' => $this->getPluginId()]);
    }
```
Comment→parent hop (lines 66-74), the core of the new processor:
```php
if ($entity_type === 'comment' && $entity instanceof CommentInterface) {
  $parent_type = $entity->getCommentedEntityTypeId();
  $parent_id = $entity->getCommentedEntityId();
```
Value write loop (lines 82-89): `foreach ($item->getFields(FALSE) as $field) { if ($field->getPropertyPath() === '...') $field->addValue(...); }`.

Index wiring copies `search_api.index.social_comments.yml` lines 27-30 (`group_id` field_settings entry) and 79-82 (`group_metadata` processor_settings with `weights.add_properties: 5`, `enabled: true`).

---

### `FileContentExtractor.php` (processor, file-I/O) — MODIFY (F-4)

**Analog:** itself. Keep annotation (14-27), property (56-70), `addFieldValues()` (75-107), `getAttachedFiles()` (115-138).

**Defect F-4** (lines 157-170): wrong service id and dead path:
```php
if (\Drupal::hasService('ai_file_to_text.extractor')) {
  $extractor = \Drupal::service('ai_file_to_text.extractor');
  $content = $extractor->extract($file);
```
Replace with: `FileTextStore` lookup by fid+sha256 → on miss, `\Drupal::service('ai_file_to_text.extractor_manager')->extract($real_path, $ext, 'text')` where `$real_path = file_system->realpath($uri)`; `catch (\Throwable)` (smalot/PhpWord throw `\Error`). See AI-SPEC §4 step 7.

`SUPPORTED_MIME_TYPES` (33-41): remove xls/xlsx/ppt/pptx, add ODT, `text/plain`, `text/markdown` (Discretion). Better: switch to extension check via `extractor_manager->isSupported($ext)`.

---

### `CitationMetadata.php` (processor) — MODIFY

**Analog:** itself. Add three `ProcessorProperty` entries in the same block as lines 36-55 (`citation_source_url`, `citation_license`, `citation_attribution`, type `string`). Add them in the `switch ($property_path)` pattern (lines 142-160).

Absolute URL generation at index time (lines 117 and 180, `toUrl('canonical', ['absolute' => TRUE])`) is the KNOW-04 host-drift cause. Either store root-relative (`['absolute' => FALSE]`) or leave it and never use it as the link: D-19 says links are built at answer time from the entity (`SourceRegistry::register($entity)`). Never emit the external `field_source_url` as the citation link.

---

### `PermissionAwareRagTool.php` (function-call plugin) — NEW

**Analog (reference-only):** `html/modules/contrib/ai/modules/ai_search/src/Plugin/AiFunctionCall/RagTool.php`. `create()` (lines 80-90) builds via `new static(...)` and sets `entityTypeManager`/`entityFieldManager`, so the subclass `create()` calls `parent::create()` and adds `social_ai_indexing.source_registry` + `current_user` (AI-SPEC §4 step 2, verbatim code there). Line 145 `"Search result: #$i"` is the numbering-reset defect that this class replaces with registry `[R#]` labels.

Place under `src/Rag/` with **no** `#[FunctionCall]` attribute; register via `social_ai_indexing_ai_function_call_info_alter()` in `.module` (AI-SPEC §4 step 1).

---

### `CitationRewriteSubscriber.php`, `GeminiRequestConfigSubscriber.php` (event subscribers) — NEW

**Analog:** `SearchQuerySubscriber.php` for file header + interface:
```php
<?php

declare(strict_types=1);

namespace Drupal\social_ai_indexing\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
```
New code may use constructor promotion + `final` as in AI-SPEC §4 steps 4 and the Gemini block (full class bodies are in AI-SPEC lines 372-418 and 620-668). Register in services.yml with `tags: [{ name: event_subscriber }]` (existing lines 6-10).

---

### `CitationGuardAgentRunner.php`, Citation value objects, `FileTextStore.php` — NEW

No custom analog for the decorator or value objects; use AI-SPEC §4 steps 2-5 code directly. Service registration copies `social_ai_indexing.services.yml` lines 1-28 style; decorator entry per AI-SPEC lines 716-736 (`decorates: ai_assistant_api.agent_runner`, plus `logger.channel.social_ai_indexing` with `parent: logger.channel_base`).

`FileTextStore`: constructor-DI service like `PermissionFilterService` (lines 62-72), injecting `@keyvalue` and using collection `social_ai_indexing.file_text`.

Logging convention everywhere in this module: `\Drupal::logger('social_ai_indexing')->warning|error('... @x', ['@x' => ...])` (SearchQuerySubscriber 120-126, GroupMetadata 134-137). New services should inject the new `logger.channel.social_ai_indexing` instead.

---

### `AiOverviewController.php` / `AiOverviewService.php` — MODIFY

**Analog:** themselves. Controller pattern (lines 35-51) is the template for every new controller:
```php
public function __construct(AiOverviewService $ai_overview, CacheBackendInterface $cache) { ... }
public static function create(ContainerInterface $container): static {
  return new static(
    $container->get('social_ai_indexing.ai_overview'),
    $container->get('cache.default'),
  );
}
```
Cache set (lines 85, 94): `$this->cache->set($cid, $data, $expire)` takes a 4th `$tags` argument; add `['search_api_list:social_posts']`. Sanitise `$result['summary']` with `Xss::filter($html, ['p','strong','em','ul','ol','li'])` before line 89-92. Error handling (97-104) returns `['summary' => NULL]`, which is already fail-closed.

---

### `social_ai_indexing.module` — MODIFY

**Analog:** itself. Add `social_ai_indexing_ai_function_call_info_alter()` next to existing hooks, same docblock style (`/** Implements hook_...(). */`). Lines 63-87 (group_id injection into DeepChat `additionalBodyProps.contexts`) stay; the comment block (52-62) about preprocess vs `hook_deepchat_settings` must be kept. Add a note that the value is a scope hint only.

---

### `verify_cited_answers.php` (live check script) — NEW

**Analog:** `html/modules/custom/social_ai_indexing/scripts/verify_permission_filters.php` lines 1-60: class runner with `$results = ['passed','failed','tests']`, `run()` calling test methods, `logTest($name, $passed, $expected, $actual, $details)`. Run via `ddev drush php-script`. Add `\Drupal::service('account_switcher')->switchTo($account)` / `switchBack()` around each persona (AI-SPEC line 803).

---

### `localnodes_import.info.yml` — NEW

**Analog:** `html/modules/custom/social_ai_indexing/social_ai_indexing.info.yml`:
```yaml
name: 'Social AI Indexing'
type: module
description: '...'
core_version_requirement: ^10 || ^11
package: 'Open Social AI'
dependencies:
  - search_api:search_api
  - group:group
```
Use `package: 'LocalNodes'` (as `localnodes_platform.info.yml:5`). Deps per RESEARCH structure: group, gnode, social_group, social_topic, file, link, options, filter, search_api, ai_file_to_text, social_ai_indexing.

---

### `localnodes_import.install` — NEW

**Analog:** `html/modules/custom/localnodes_platform/localnodes_platform.install` lines 16-23 and 78-87 (idempotent permission grant with `hasPermission` guard):
```php
function localnodes_platform_install() {
  _localnodes_platform_configure_ai_defaults();
  _localnodes_platform_grant_chatbot_access();
  _localnodes_platform_configure_mailer();
}

function _localnodes_platform_grant_chatbot_access() {
  foreach (['anonymous', 'authenticated'] as $role_id) {
    $role = \Drupal\user\Entity\Role::load($role_id);
    if ($role && !$role->hasPermission('access deepchat api')) {
      $role->grantPermission('access deepchat api');
      $role->save();
    }
  }
}
```
Apply to `GroupRole::load('flexible_group-group_manager')->grantPermission('import content into group')`, `field_files` extension append (`odt md`), `use text format imported_html` grants, and display wiring via `entity_display.repository` (RESEARCH lines 565-575). Docblock each helper with the "why here, not config/sync" rationale like lines 25-37.

---

### `localnodes_import.group.permissions.yml` / `.links.task.yml` — NEW

**Analogs (reference):** `html/profiles/contrib/social/modules/social_features/social_event/social_event.group.permissions.yml`:
```yaml
enroll to events in groups:
  title: 'Enroll to events posted inside this group'
```
`html/profiles/contrib/social/modules/social_features/social_group/social_group.links.task.yml:25-35`:
```yaml
social_group.topics:
  route_name: view.group_topics.page_group_topics
  base_route: entity.group.canonical
  title: Topics
  weight: 50
social_group.members:
  ... weight: 60
```
Import tab weight 70 (after Members).

---

### `localnodes_import.routing.yml` — NEW

**Analog:** `social_ai_indexing.routing.yml` (lines 1-8, `_controller`, `methods`, `requirements`) + reference `html/profiles/contrib/social/modules/social_features/social_group/modules/social_group_request/social_group_request.routing.yml:14-23`:
```yaml
  defaults:
    _controller: '\Drupal\social_group_request\Controller\GroupRequestController::cancelRequest'
  requirements:
    _group_permission: 'request group membership'
    _group_member: 'FALSE'
    _csrf_token: 'TRUE'
  options:
    parameters:
      group:
        type: 'entity:group'
```
For the JSON upload route use `_csrf_request_header_token: 'TRUE'` + `methods: [POST]` (RESEARCH Pattern 1, lines 288-302).

---

### Controllers (`UploadController` etc.) — NEW

**Analog:** `AiOverviewController.php` (see above): `extends ControllerBase`, constructor + static `create()`, `JsonResponse` returns, `try/catch` with `\Drupal::logger(...)->error` and a safe JSON body. Upload body uses `file.upload_handler->handleFileUpload(new FormUploadedFile(...), $validators, "private://localnodes_import/{$gid}", FileExists::Rename, FALSE)` (RESEARCH line 304). Bind fids in `PrivateTempStore('localnodes_import')`.

---

### `src/Batch/ImportBatch.php` — NEW

**Analog (reference):** `html/profiles/contrib/social/modules/social_features/social_profile/modules/social_profile_privacy/src/Service/SocialProfilePrivacyBatchHelper.php` lines 20-38, 107-118:
```php
$batch_builder = (new BatchBuilder())
  ->setTitle(t('Updating profile names...'))
  ->setFinishCallback([SocialProfilePrivacyBatchHelper::class, 'finishProcess'])
  ->addOperation([SocialProfilePrivacyBatchHelper::class, 'updateProcess'], [$pids]);
batch_set($batch_builder->toArray());

public static function finishProcess($success, array $results, array $operations) { ... }
```
Differences: one `addOperation()` per source item id (not one op over a sandbox), mark the batch with `'localnodes_import' => TRUE` for the theme negotiator, and the op body is RESEARCH Pattern 2 (lines 321-347: `outcome=processing` saved first, `startBatchTracking()` on both indexes, `try/catch(\Throwable)/finally stopBatchTracking()`). Finish callback converts dead `processing` rows to `failed` and posts the D-24 summary activity.

---

### `src/Entity/{ImportRun,ImportItem}.php` — NEW

**Analog (reference):** `html/profiles/contrib/social/modules/custom/social_queue_storage/src/Entity/QueueStorageEntity.php` lines 1-60 (annotation) and 163-200 (`baseFieldDefinitions`):
```php
 * @ContentEntityType(
 *   id = "queue_storage_entity",
 *   handlers = { "access" = "...AccessControlHandler", "views_data" = "Drupal\views\EntityViewsData" },
 *   base_table = "queue_storage_entity",
 *   entity_keys = { "id" = "id", "uuid" = "uuid", "uid" = "user_id", "label" = "name" },
 * )
class QueueStorageEntity extends ContentEntityBase implements ... {
  use EntityChangedTrait;
  public static function baseFieldDefinitions(EntityTypeInterface $entity_type) {
    $fields = parent::baseFieldDefinitions($entity_type);
    $fields['user_id'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Authored by'))->setSetting('target_type', 'user')...
```
Drop: bundles, `bundle_entity_type`, form handlers, `links`, `field_ui_base_route`, `data_table`, display options. Keep base fields only (RESEARCH Pattern 9 field list), plus a storage schema handler for the `(gid, outcome)` and `(run)` indexes.

---

### `src/Theme/BatchThemeNegotiator.php` — NEW

**Analog (reference):** `html/core/modules/system/tests/modules/theme_test/src/Theme/CustomThemeNegotiator.php` (`ThemeNegotiatorInterface::applies(RouteMatchInterface)` + `determineActiveTheme()`). Register with `tags: [{ name: theme_negotiator, priority: <above system.admin negotiator> }]`. Apply only on `system.batch_page.html` when the batch carries `localnodes_import` (RESEARCH Pattern 10).

---

### `config/install` field + format YAML — NEW

**Analogs (reference):** `html/profiles/contrib/social/modules/social_features/social_node/config/install/field.storage.node.field_files.yml` (storage shape), `.../social_topic/config/install/field.field.node.topic.field_files.yml` (field config shape), `.../social_editor/config/install/filter.format.restricted_html.yml` lines 14-22 (`filter_html` allowed list). Do **not** ship `core.entity_view_display.node.topic.*` or form displays (pre-existing config error on `drush en`).

---

### JS / libraries / templates — NEW

**Analogs:** `social_ai_indexing.libraries.yml`:
```yaml
ai-overview:
  version: 1.x
  js:
    js/ai-overview.js: {}
  css:
    theme:
      css/ai-overview.css: {}
  dependencies:
    - core/drupal
    - core/drupalSettings
```
`js/ai-overview.js` for the behavior + fetch shape (note lines 58-109 use `innerHTML`: do NOT copy that for import reports; use `textContent`). `hook_theme()` registration copies `social_ai_indexing.module` lines 11-27 (`'variables' => [...]`).

---

### `docker/entrypoint.sh` — MODIFY

**Analog:** itself. Lines 141-147 are the only cron runs today (install-only, 3x `$DRUSH cron`). `$DRUSH` is defined at line 5. Insert the RESEARCH Pattern 3 worker loop (lines 358-372) between `$DRUSH cr` (line ~239) and `exec apache2-foreground` (line 242), after the `chown` block (lines 235-236). Gate with `WORKER_ENABLED`.

---

### Patches — NEW

**Analog:** `patches/gemini-provider-chat-with-tools-and-roles.patch`, registered at `composer.json:91-92`:
```json
"drupal/gemini_provider": {
    "Add chat_with_tools support, fix role mapping for ai_agents compatibility": "patches/gemini-provider-chat-with-tools-and-roles.patch"
```
Add a second entry for `gemini-provider-reset-content-parts.patch` (`GeminiProvider.php:291-304`). Prefer own module code over extending `ai-search-citation-fields.patch` (CONTEXT Discretion).

---

### Tests — NEW

**Analog:** `html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Unit/SmokeTest.php`:
```php
<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_web3\Unit;

use PHPUnit\Framework\TestCase;

/**
 * @group localnodes_web3
 */
final class SmokeTest extends TestCase {
```
Namespaces: `Drupal\Tests\social_ai_indexing\{Unit,Kernel}\...`, `Drupal\Tests\localnodes_import\...`; `@group` = module name. Pure-logic classes (CitationRewriter, SourceRegistry, SafeFetcher URL/IP rules, HtmlSanitizer) extend `PHPUnit\Framework\TestCase`; access-matrix tests use Drupal `KernelTestBase`/`BrowserTestBase` with `setCurrentUser()`/`drupalLogin()`. Red-then-green commits per D-01.

---

## Shared Patterns

### File header and strictness
**Source:** every custom PHP file (e.g. `SearchQuerySubscriber.php:1-5`)
**Apply to:** all new PHP
```php
<?php

declare(strict_types=1);

namespace Drupal\<module>\<Sub>;
```

### Constructor DI + `create()`
**Source:** `AiOverviewController.php:35-51` (controllers), `social_ai_indexing.services.yml:1-28` (services)
**Apply to:** all controllers, forms, services. Avoid new `\Drupal::` calls outside static batch ops and `.install`/`.module` hooks.

### Fail closed
**Source (anti-pattern to remove):** `SearchQuerySubscriber.php:118-127`, `PermissionFilterService.php:188-194` (skip is fine), `getAccessibleGroupIds()` 101-104 (returns `[]`, fine)
**Apply to:** every security path: on error, `abort()` the query or return no results, never unfiltered.

### Group relationship lookup
**Source:** `GroupMetadata.php:107-131`
```php
$query = $storage->getQuery()
  ->condition('entity_id', $entity_id)
  ->condition('type', '%group_node-%', 'LIKE')
  ->accessCheck(FALSE);
```
**Apply to:** `DuplicateFinder` (topics by `field_source_url` within group G), comment-visibility processor.

### Install-time config, idempotent
**Source:** `localnodes_platform.install:38-87`
**Apply to:** `localnodes_import.install`. No `hook_update_N()`, no entrypoint `config:set`, no shipped display config.

### Logging
**Source:** `\Drupal::logger('social_ai_indexing')->warning('... @message', ['@message' => $e->getMessage()])` (multiple files). Never log excerpt or prompt text (members-only content).

## No Analog Found

| File | Role | Data Flow | Reason |
|------|------|-----------|--------|
| `localnodes_import/src/Service/SafeFetcher.php` (+ MediaWikiClient, WebPageExtractor) | service | outbound HTTP | No outbound-fetch code in repo; use RESEARCH Pattern 5/6 and "Safe fetcher" example (line 579+) |
| `localnodes_import/src/Service/HtmlSanitizer.php` | utility | transform | No sanitiser in custom; RESEARCH Pattern 6 "Sanitising" |
| `social_ai_indexing/src/Citation/*` | value objects / utility | transform | New concept; AI-SPEC §4 steps 2-5 and §4b |
| `social_ai_indexing/src/Service/CitationGuardAgentRunner.php` | decorator | request-response | No service decorators in custom; AI-SPEC §4 step 5 |
| `localnodes_import/src/Form/*` | form | request-response | No custom forms yet; use core `FormBase` / `ConfirmFormBase` |
| `tests/a11y/*` (Playwright + axe) | test | — | No browser tests yet; RESEARCH "Axe check (Playwright)" line 612; name `*.spec.ts` so vitest skips them |
| `.ddev` private path fix | infra | — | RESEARCH Pitfall 5 |

## Metadata

**Analog search scope:** `html/modules/custom/{social_ai_indexing,localnodes_platform}`, `html/profiles/contrib/social/modules` (social_group, social_event, social_group_request, social_profile_privacy, social_queue_storage), `html/modules/contrib/ai/modules/ai_search`, `html/core/modules/system/tests`, `docker/`, `patches/`, `composer.json`
**Files scanned:** ~30
**Pattern extraction date:** 2026-11-04
