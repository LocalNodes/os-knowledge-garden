# Phase 61: Join and welcome - Pattern Map

**Mapped:** 2026-11-29
**Files analyzed:** 22 new or modified
**Analogs found:** 21 / 22 (join-redirect form handler is a composite)

All analog paths below were checked with `git ls-files` and are tracked source. Paths are relative to the repository root. `M` = `html/modules/custom`.

## File Classification

| New/Modified File | Role | Data Flow | Closest Analog | Match |
|---|---|---|---|---|
| `M/group_agreements/src/Entity/GroupRules.php`, `RulesAcceptance.php` | model (content entity) | CRUD | `M/localnodes_import/src/Entity/ImportRun.php` | exact |
| `M/group_agreements/src/Entity/*StorageSchema.php` (unique keys) | model (schema) | CRUD | `M/localnodes_import/src/Entity/ImportItemStorageSchema.php` | role-match (indexes -> unique keys) |
| `M/group_agreements/src/Access/*AccessControlHandler.php` | access handler | request-response | `M/localnodes_import/src/Access/ImportLogAccessControlHandler.php` | role-match |
| `M/group_agreements/src/Access/GroupRulesScope.php` | utility | request-response | `M/localnodes_platform/src/Access/MembersOnlyScope.php` (call into it) | exact |
| `M/group_agreements/group_agreements.group.permissions.yml` | config | n/a | `M/localnodes_import/localnodes_import.group.permissions.yml` | exact |
| `M/group_agreements/group_agreements.install` (grant + hero paths) | migration/config | batch | `localnodes_import.install:50-62`, `localnodes_events_calendar.install:23-45` | exact |
| `M/group_agreements/group_agreements.links.task.yml` | route/tab | request-response | `M/localnodes_import/localnodes_import.links.task.yml` | exact |
| `M/group_agreements/group_agreements.routing.yml` | route | request-response | `M/localnodes_import/localnodes_import.routing.yml` | exact |
| `M/group_agreements/src/Form/AcceptRulesForm.php` | component (form) | request-response | `M/localnodes_platform/src/Form/TermsConsent.php` | pattern-match |
| `M/group_agreements/src/Form/PublishRulesForm.php` | component (form) | CRUD | `M/localnodes_import/src/Form/ImportWebPagesForm.php` (not read; use same group-route form shape) | role-match |
| `M/group_agreements/src/Plugin/Block/GroupRulesPromptBlock.php` | component (block) | request-response | `M/social_ai_indexing/src/Plugin/Block/RelatedContentBlock.php` | role-match |
| `M/group_agreements/config/install/block.block.socialblue_group_agreements_prompt.yml` | config | n/a | `M/localnodes_platform/config/install/block.block.socialblue_aideepchatchatbot.yml` | exact |
| `M/group_agreements/src/EventSubscriber/HiddenGroupNotFoundSubscriber.php` + services.yml | middleware (subscriber) | event-driven | `M/localnodes_platform/modules/localnodes_web3/src/EventSubscriber/MembersOnlyRefusal.php` | exact |
| `M/group_agreements/group_agreements.module` (join redirect) | hook | request-response | `TermsConsent::afterBuild` (`M/localnodes_platform/src/Form/TermsConsent.php:79-82`) + `localnodes_platform.module:1100-1107` | composite |
| `M/group_agreements/tests/src/Kernel/*Test.php` | test | request-response | `M/localnodes_group_seeds/tests/src/Kernel/WelcomeSeedTest.php`, `M/localnodes_platform/tests/src/Kernel/SiteRolesOutsideMembersOnlyGroupTest.php` | exact |
| `M/group_agreements/tests/src/Functional/*Test.php` | test | request-response | `M/localnodes_platform/tests/src/Functional/MeetupRecipeSiteTest.php` + `tests/src/Traits/RecipeSiteTrait.php` | exact |
| `M/localnodes_group_seeds/src/GroupSeeder.php`, `.module` (retry) | service/hook | event-driven | itself (`seedGroup`, `group_insert`) | exact |
| `M/localnodes_group_seeds/tests/src/Kernel/WelcomeSeedTest.php` (extend) | test | event-driven | itself | exact |
| `recipes/localnodes_meetup/recipe.yml` | config | n/a | itself (`install:` list) | exact |
| `M/localnodes_platform/tests/src/Functional/AdministratorAllowListInstallTest.php`, `MeetupRecipeSiteTest.php` (module lists) | test | n/a | themselves (lines 158-165, 128) | exact |
| `tests/walk/cuts/join-and-welcome.pages` (+ after-module pages) | config (walk) | request-response | `tests/walk/cuts/meetup-set-up.pages`, `1126e-after-module.pages`, `first-decision.pages` | exact |
| `tests/walk/seed-walk.php` seed addition (or a sibling seed file) | utility | batch | `tests/walk/seed-walk.php` | exact |
| `tests/a11y/smoke.spec.ts` (fold) | test | request-response | `tests/a11y/sign-in-entry.spec.ts` (`WEB3_OFF` constant) | role-match |

## Pattern Assignments

### Custom content entity with owner + `gid` (`GroupRules`, `RulesAcceptance`)

**Analog:** `html/modules/custom/localnodes_import/src/Entity/ImportRun.php`

**Imports and class shape** (lines 5-11, 19-39): `ContentEntityBase`, `EntityOwnerInterface`, `EntityOwnerTrait`, `BaseFieldDefinition`; annotation has no bundles, base table, `entity_keys` id/uuid/owner, handlers `access` (and `storage_schema`, see below):
```php
 * @ContentEntityType(
 *   id = "localnodes_import_run",
 *   handlers = {
 *     "access" = "Drupal\localnodes_import\Access\ImportLogAccessControlHandler",
 *   },
 *   base_table = "localnodes_import_run",
 *   entity_keys = { "id" = "id", "uuid" = "uuid", "owner" = "uid", },
 * )
class ImportRun extends ContentEntityBase implements EntityOwnerInterface {
  use EntityOwnerTrait;
```
**Fields** (lines 59-66): `parent::baseFieldDefinitions`, then `ownerBaseFieldDefinitions`, then `gid`:
```php
$fields = parent::baseFieldDefinitions($entity_type);
$fields += static::ownerBaseFieldDefinitions($entity_type);
$fields['gid'] = BaseFieldDefinition::create('entity_reference')
  ->setLabel(t('Group'))->setSetting('target_type', 'group')->setRequired(TRUE);
```
Getter (51-54): `getGroupId(): ?int` reading `$this->get('gid')->target_id`.
**Do not copy:** `admin_permission = "administer group"` (line 29). Research says declare none (no staff path). Add `created` (publish/accept time) and, for `RulesAcceptance`, a `rules` entity_reference to `group_agreements_rules`.

**Storage schema with unique keys.** Analog `localnodes_import/src/Entity/ImportItemStorageSchema.php:19-35` (wired by `"storage_schema" = "...ImportItemStorageSchema"` in `ImportItem.php:28`). Copy the class and swap `indexes` for `unique keys`:
```php
protected function getEntitySchema(ContentEntityTypeInterface $entity_type, $reset = FALSE) {
  $schema = parent::getEntitySchema($entity_type, $reset);
  $base_table = $this->storage->getBaseTable();
  if ($base_table && isset($schema[$base_table])) {
    $schema[$base_table]['indexes'] += [
      'localnodes_import_item__gid_outcome' => ['gid', 'outcome'],
    ];   // -> ['unique keys']['group_agreements_rules__gid_name'] = ['gid','name']
  }
  return $schema;
}
```
Acceptance unique key: `['rules', 'uid']`. Note `indexes +=` assumes the key exists; for `unique keys` guard with `?? []` (core builds the key only when present: `SqlContentEntityStorageSchema.php:1069,1117`).

### Access handler and group permissions

**Analog:** `M/localnodes_import/src/Access/ImportLogAccessControlHandler.php:20-60`. Pattern to copy: `extends EntityAccessControlHandler`, `checkAccess()` loads the group from `getGroupId()`, returns `GroupAccessResult::allowedIfHasGroupPermission($group, $account, '<perm>')->addCacheableDependency($entity)->addCacheableDependency($group)`; `checkCreateAccess()` returns a fixed result because rows are written by code.
**Do not copy** the `administer group` shortcut at line 22 (no staff path, D-06).
**Members-only guard (research Pattern 2; fail-open trap):** `M/localnodes_platform/src/Access/MembersOnlyScope.php:25-49`. `isMembersOnly()` returns FALSE for non-node/post/comment (line 47-49 `else { return FALSE; }`), so call:
```php
// MembersOnlyScope.php:53-56
public static function groupIsMembersOnly(GroupInterface $group): bool {
  return in_array($group->bundle(), ['closed_group', 'secret_group'], TRUE)
    || ($group->hasField('field_flexible_group_visibility') && $group->get('field_flexible_group_visibility')->value === 'members');
}
```
then require `$group->getMember($account)`. Keep this in one helper `GroupRulesScope`.

**Permissions file** (`localnodes_import.group.permissions.yml`, whole file, 3 lines):
```yaml
import content into group:
  title: 'Import files and web pages into the group'
  description: 'Bulk-create pages in this group from uploaded files or public web pages.'
```

### Group permission granted in `hook_install` (`group_agreements.install`)

**Analog:** `M/localnodes_import/localnodes_import.install:50-62`
```php
function _localnodes_import_grant_group_permission(): void {
  $role = GroupRole::load('flexible_group-group_manager');
  if ($role !== NULL && !$role->hasPermission('import content into group')) {
    $role->grantPermission('import content into group')->save();
  }
}
```
Loop over the two new permissions (`publish group rules`, `view group rules acceptances`); idempotent. Docblock note in the analog: the site-manager group roles are `admin: true` so pass without a grant, which is why every Kernel test must run `_localnodes_platform_protect_private_groups()` (see Kernel test below).

### Hero-block path lines in `hook_install` (the group frame on `/group/*/rules`)

**Analog:** `M/localnodes_platform/modules/localnodes_events_calendar/localnodes_events_calendar.install:9-45` (hook calls helper; helper loads blocks, appends path, idempotent)
```php
function localnodes_events_calendar_install(): void { _localnodes_events_calendar_show_group_blocks(); }
...
$storage = \Drupal::entityTypeManager()->getStorage('block');
foreach ($storage->loadMultiple($ids) as $block) {
  $visibility = $block->getVisibility();
  if (!isset($visibility['request_path']['pages'])) { continue; }
  $pages = $visibility['request_path']['pages'];
  $lines = array_map('trim', preg_split('/\R/', $pages));
  if (in_array($path, $lines, TRUE)) { continue; }
  $visibility['request_path']['pages'] = rtrim($pages) . "\n" . $path;
  $block->setVisibilityConfig('request_path', $visibility['request_path']);
  $block->save();
}
```
Ids: `socialblue_groupheroblock`, `socialblue_group_statistic_block`. Paths: `/group/*/rules`, `/group/*/rules/*`. Second precedent: `localnodes_quick_poll.install` (same dir `.../modules/localnodes_quick_poll/`).

### Group local task (tab) and routes

**Analog:** `M/localnodes_import/localnodes_import.links.task.yml` (whole file)
```yaml
localnodes_import.group_import:
  route_name: localnodes_import.landing
  base_route: entity.group.canonical
  title: Import
  weight: 55
```
Use weight about 52 (Topics 50, Import 55, Members 60); the file's comment says 55 stays visible from 900 px.
**Routes analog:** `localnodes_import.routing.yml` lines 1-13 (also `_group_permission` + `group: \d+` + `options.parameters.group.type: entity:group`):
```yaml
localnodes_import.landing:
  path: '/group/{group}/import'
  defaults:
    _controller: '...::view'
    _title: "Bring In Your Group's Documents"
  requirements:
    _group_permission: 'import content into group'
    group: \d+
  options:
    parameters:
      group:
        type: entity:group
```
For `group_agreements.rules` (readable by any group viewer) do not use `_group_permission`; use a custom `_custom_access` / controller access that calls `$group->access('view', ...)` plus `GroupRulesScope`. Use `_form:` defaults for the accept and publish forms (as `localnodes_import.files`, routing lines 15-26). Page titles in Title Case (W13).

### Accept form (`AcceptRulesForm`)

**Analog:** `M/localnodes_platform/src/Form/TermsConsent.php` (pattern, not class: it is hard-wired to `/terms` and the register form). Copy:
- `preRender` (lines 59-74): put a link into the label at render time; give the error an id and set `aria-describedby`. Must be listed in `trustedCallbacks()` (lines 115-117, `return ['preRender'];`, class `implements TrustedCallbackInterface`).
- `afterBuild` (79-82) adds a last validator: `$form['#validate'][] = [self::class, 'validateConsent'];`
- `validateConsent` (87-94): `if (!isset($form_state->getErrors()['terms_consent'])) { $form_state->setErrorByName('terms_consent', new TranslatableMarkup('Agree to the site terms to create your account.')); }`
- `recordAgreement` (102-110): no write without a saved account and a tick; the id comes from the session. For acceptance take `\Drupal::currentUser()->id()`, never a form value; catch the unique-key integrity exception and treat as a no-op.
**Wiring site in the platform** (`localnodes_platform.module:880-891`): `'#weight' => TermsConsent::WEIGHT`, `'#pre_render'` entry `[[TermsConsent::class, 'preRender']]`, `$form['actions']['submit']['#submit'][] = [TermsConsent::class, 'recordAgreement'];`, `$form['#after_build'][] = [TermsConsent::class, 'afterBuild'];`
Do not copy habit of ruling ids in comments (word scan).

### Join redirect: form_alter running last / `#after_build`

**Analog 1 (preferred, order independent):** `TermsConsent::afterBuild` above; `hook_form_alter` of the module only adds `$form['#after_build'][] = [...]` for form ids ending `-group_membership_group-join_form`; the after_build callback appends a `#submit` handler to `$form['actions']['submit']['#submit']` so it runs after Open Social's `_social_group_action_form_submit` (`social_group.module:1154-1161`, sets the redirect to `entity.group.canonical`; `social_group` module weight is 2, `social_group.install:121`).
**Analog 2 (module order):** `M/localnodes_platform/localnodes_platform.module:1100-1107`
```php
function localnodes_platform_module_implements_alter(array &$implementations, $hook): void {
  if (in_array($hook, ['comment_links_alter', 'entity_type_alter', 'form_alter'], TRUE) && isset($implementations['localnodes_platform'])) {
    $implementation = $implementations['localnodes_platform'];
    unset($implementations['localnodes_platform']);
    $implementations['localnodes_platform'] = $implementation;
  }
}
```
Note `localnodes_platform` already moves its own `form_alter` last, so never rely on relative order against it; use `#after_build`. Procedural hooks only (no `Hook` attribute in core 10.6.21).

### Block placed in `config/install` for socialblue + block plugin

**Config analog:** `M/localnodes_platform/config/install/block.block.socialblue_aideepchatchatbot.yml` (lines 1-13 and visibility tail):
```yaml
langcode: en
status: true
dependencies:
  module: [ai_chatbot, social_ai_indexing, system]
  theme: [socialblue]
id: socialblue_aideepchatchatbot
theme: socialblue
region: content
weight: -23
provider: null
plugin: ai_deepchat_block
settings: { id: ..., label: ..., label_display: visible, provider: ai_chatbot, ... }
visibility:
  request_path: { id: request_path, negate: true, pages: "..." }
```
New file `config/install/block.block.socialblue_group_agreements_prompt.yml`: `region: content`, `weight: -16` (stock `socialblue_messages` is region content weight -17, `social_core/config/optional/block.block.socialblue_messages.yml`), `dependencies.module: [group_agreements]`, `label_display: '0'`. Hide on the rules routes by a negated `request_path` as the analog does.
**Plugin analog:** `M/social_ai_indexing/src/Plugin/Block/RelatedContentBlock.php:1-60`: `@Block(id=, admin_label=)` annotation, `extends BlockBase implements ContainerFactoryPluginInterface`, static `create()` pulling services (`current_route_match`, `entity_type.manager`, `current_user`). Resolve the group with the `social_group.current_group_provider` service (`social_group.services.yml:65`). `build()` returns `[]` unless the viewer is a member with an unaccepted current revision; cache contexts `user`, `route`, tags for the group, rules list and acceptance list; render with `#theme => 'status_messages'`.

### EXCEPTION event subscriber (`HiddenGroupNotFoundSubscriber`)

**Analog:** `M/localnodes_platform/modules/localnodes_web3/src/EventSubscriber/MembersOnlyRefusal.php:24-75`
```php
final class MembersOnlyRefusal implements EventSubscriberInterface {
  public static function getSubscribedEvents(): array {
    return [KernelEvents::EXCEPTION => ['onException', 60]];
  }
  public function onException(ExceptionEvent $event): void {
    ... for ($throwable = $event->getThrowable(); $throwable !== NULL; $throwable = $throwable->getPrevious()) {...}
    if ($refused === NULL) { return; }   // leave every other error alone
    ...
    $event->setResponse(...);
  }
}
```
**Service wiring** (`localnodes_web3.services.yml:90-93`):
```yaml
  localnodes_web3.members_only_refusal:
    class: Drupal\localnodes_web3\EventSubscriber\MembersOnlyRefusal
    arguments: ['@localnodes_web3.public_votes_refusal']
    tags:
      - { name: event_subscriber }
```
Differences for ours: priority 100 (above `r4032login` at 0 and below/near Open Social's `RedirectSubscriber` at 100, which returns early), act only on `AccessDeniedHttpException` for routes starting `group_agreements.`, then `$event->setThrowable(new NotFoundHttpException())`. Check `MembersOnlyScope::groupIsMembersOnly()` plus membership (D-20), never `isMembersOnly()`.

### Kernel test (`RulesAccessMatrixTest`, `RulesRevisionTest`, `AcceptanceRecordTest`)

**Base:** `M/social_ai_indexing/tests/src/Kernel/GroupAccessKernelTestBase.php` (namespace `Drupal\Tests\social_ai_indexing\Kernel`). Helpers (lines 281-340): `createPersona($name)` (verified role), `anonymous()`, `createFlexibleGroup($label, $visibility='open')`, `createSecretGroup($label)` (members-only), `addMember($group, $account)`, `createGroupTopic`, `createComment`, `installShippedConfig`, `grantShippedPermissions`; `$strictConfigSchema = FALSE` is already set.
**Test shape analog:** `M/localnodes_platform/tests/src/Kernel/SiteRolesOutsideMembersOnlyGroupTest.php:40-60` (site roles, run the protect step in `setUp()` with the function-exists guard so assertions run before and after):
```php
protected function setUp(): void {
  parent::setUp();
  foreach (['sitemanager', 'contentmanager'] as $role) {
    user_role_grant_permissions($role, ['bypass node access', 'administer nodes', 'manage all groups', 'view members flexible_group group', ...]);
  }
  $this->container->get('module_handler')->loadInclude('localnodes_platform', 'install');
  if (function_exists('_localnodes_platform_protect_private_groups')) {
    _localnodes_platform_protect_private_groups();
  }
  $this->group = $this->createSecretGroup('Closed circle');
```
Data provider for roles: `siteRoles()` at line ~62 returns `['administrator' => ['administrator'], 'site manager' => ['sitemanager'], 'content manager' => ['contentmanager']]`.
**Module list and header analog:** `M/localnodes_group_seeds/tests/src/Kernel/WelcomeSeedTest.php:1-70`: `final class ... extends GroupAccessKernelTestBase`, `@group localnodes_group_seeds`, `protected static $modules = ['localnodes_group_seeds'];` -> ours `['localnodes_platform', 'group_agreements']` (`MembersOnlyScopeTest.php:26` uses `['localnodes_platform']`). Run each case for both a non-member before and after the protect step (Pitfall 2).
For the seed-retry tests extend `WelcomeSeedTest` in place (lines ~212, 242, 350-367, 378 must keep passing; research lists them).

### Functional test with `RecipeSiteTrait`

**Analog:** `M/localnodes_platform/tests/src/Functional/MeetupRecipeSiteTest.php:1-60` and trait `M/localnodes_platform/tests/src/Traits/RecipeSiteTrait.php:25-110`:
```php
final class MeetupRecipeSiteTest extends BrowserTestBase {
  use RecipeSiteTrait;
  protected $profile = 'social';
  protected $defaultTheme = 'socialblue';
  protected $strictConfigSchema = FALSE;
```
Trait calls: `installPlatformAsTheEntrypointDoes()` (wrap the parent `setUp()` in `ob_start()` as its docblock says), `applyRecipeAsTheEntrypointDoes('localnodes_meetup')`, plus `createVerifiedMember`, `createPublicGroup`. Namespace `Drupal\Tests\localnodes_platform\Traits\RecipeSiteTrait`. Functional tests exit 1 on deprecation notices; green = an `OK (...)` line. Cases: join redirect final URL (JoinRedirectTest), four-viewer 404/403 matrix, prompt with warm Dynamic Page Cache, "Create topic" still opens with an outstanding prompt.

### Allow-list / recipe wiring

- `recipes/localnodes_meetup/recipe.yml` `install:` list (lines 6-10): add `group_agreements`. Entry validated by `^[a-z0-9_ ]*$` in `docker/entrypoint.sh:105-140`.
- `AdministratorAllowListInstallTest.php:158-165`: add `'group_agreements'` to the `install([...])` list before `assertEveryPermissionClassified('meetup on')`. `MeetupRecipeSiteTest` module list (names `localnodes_group_seeds` near line 128). Merge-conflict note: old 49 edits both; keep these as small separate commits.
- Define no site permission; `AdministratorPermissions` is untouched.

### Welcome seed retry (`localnodes_group_seeds`)

**Analog:** the module itself: `GroupSeeder::seedGroup()` (done-keys in keyvalue `localnodes_group_seeds`, `done:{gid}:{seed}`), `localnodes_group_seeds_group_insert()`, `WelcomeSeed.php:195-234` (survives half-finished tries via `pending:{gid}:welcome`). Add `failed:{gid}:{seed}` counter marker, `retryGroup()` on `GroupSeeder`, `localnodes_group_seeds_group_update()`; cap three; per-request static set. Keep `seedGroup()` behaviour for direct calls (test at line 378).

### Walk pages file

**Analog:** `tests/walk/cuts/meetup-set-up.pages` (a Phase 60 cut, header lines 1-25 give the line format) and `tests/walk/cuts/first-decision.pages` (canvas/state/word/control/named lines):
```
# A page line: <walkers> <path> [<neighbour path>]. Walkers are member, organizer or both.
member /group/{group}/decisions /group/{group}/treasury
  canvas decisions-every-group-canvas/02-member-desktop.png decisions-every-group-canvas/02-member-phone.png
  state a group anyone can join, no decisions yet, ...
  word No decisions yet
  control Decisions -> /group/{group}/decisions
  named <word or control> -- <reason>
```
For an HTML canvas use `canvas questions/phase-61-group-rules-drawing.html#first` (section ids `first`, `unchecked`, `accepted`, `publish`, `changed`, `list`, `refused`, `hidden`). `named` lines: agreement-note line instead of decision field; welcome title "Say Hello"; first-landing note. Moved-site lines: `expect fresh open` (a moved site has no module). **After-module analog:** `tests/walk/cuts/1126e-after-module.pages` (enabled with `WALK_ENABLE_AFTER=group_agreements`, `WALK_PAGES_AFTER_ENABLE=...`; precedent shown with `expect refused`, `expect open`, `expect no field ...`). Existing leg placeholder `{members_only_group}` needs `tests/walk/existing.spec.ts` (precedent `{approval_group}`, lines ~88-96): its own commit. Pages are GET only (walk README), so states must be seeded.

### Walk seed file

**Analog:** `tests/walk/seed-walk.php` (docblock lines 1-30, idempotent seed by name; prints `WALK_JSON={json}`; uses `walk_user()` helper at lines ~39-47 and `\Drupal::entityTypeManager()`). `tests/walk/local.sh:105,120-121` copies it with `docker cp` and runs `drush php:script`, reading `WALK_JSON=` back. Add a published revision, an accepted member, a member with an earlier acceptance plus newer revision, and a members-only group's own revision, as an addition to this file or a sibling `seed-walk-rules.php` copied the same way. Add the new ids to the printed JSON. `WALK_SEED_AFTER` does not exist on main (old 49 only).

### `tests/a11y/smoke.spec.ts` (D-16)

**Analog:** `tests/a11y/sign-in-entry.spec.ts` (`WEB3_OFF` constant reading `process.env.LN_WEB3_OFF === '1'`). Current line 9 of smoke: `{ level: 1, name: /^(Sign in|Log in)$/ }`. Make it `^Log in$` when off, `^Sign in$` when on.

## Shared Patterns

### Members-only reader check
**Source:** `M/localnodes_platform/src/Access/MembersOnlyScope.php:53-56` (`groupIsMembersOnly`).
**Apply to:** access handlers, routes' access, the exception subscriber, the prompt block, the Kernel matrix. Always pair with `getMember()`; never `isMembersOnly()` on our entities.

### No staff path
**Source:** deviation from `ImportLogAccessControlHandler.php:22` (do not copy `administer group`). Allow only uid 1 and admin user roles as `private_house_access` does (`localnodes_platform.module:294-312`). **Superseded by D-20a: no account-1 or admin-role exception on the rules routes.**

### Idempotent install grants
**Source:** `localnodes_import.install:57-62`, `localnodes_events_calendar.install:23-45`. **Apply to:** `group_agreements.install`. No `hook_update_N`, no `drush config:set`, nothing in `config/sync`.

### Plain labels and word scan
Words from the drawing (D-14): "Accept rules", "I agree to the group rules", "Your acceptance", "Agree to the group rules to save your acceptance.". Added lines carry no names or ruling/phase/plan ids.

## No Analog Found

| File | Role | Data Flow | Reason |
|---|---|---|---|
| Join-redirect handler body (`JoinRedirect::afterBuild/redirect`) | form handler | request-response | Only the technique exists (`TermsConsent::afterBuild`); no existing handler redirects after Open Social's join submit. Use research Pattern 6. |
| `GroupRules` immutability in `preSave()` (throw on changed fields) | model | CRUD | No existing immutable entity in custom code; use research Pattern 1. |
| `welcomeFor(GroupInterface)` lookup on the seed service | service | CRUD | New method; read the keyvalue `pending:{gid}:welcome` pointer (`WelcomeSeed.php:202-228`). |

## Metadata

**Analog search scope:** `html/modules/custom`, `tests/walk`, `tests/a11y`, `recipes`, `html/profiles/contrib/social/modules/social_features/social_group` (via the research's line references).
**Files read this pass:** about 14; line quotes are from this session's reads, others are from RESEARCH.md `[VERIFIED]` entries.
**Pattern extraction date:** 2026-11-29
