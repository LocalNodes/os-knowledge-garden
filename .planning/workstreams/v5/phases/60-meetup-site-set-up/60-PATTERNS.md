# Phase 60: Meetup site set-up - Pattern Map

**Mapped:** 2026-11-28
**Files analyzed:** 12 (new or modified)
**Analogs found:** 9 / 12

Decisions followed: CONTEXT.md D-02a (the `apply_recipe` helper replaces D-02's in-place recipe call) and D-11a (practice helper replaces `drush en localnodes_web3` in the fresh-install branch only). Where RESEARCH.md's F1 recommendation and CONTEXT.md differ, the amended CONTEXT.md wins.

All analog paths below are git-tracked (checked with `git ls-files`).

## File Classification

| New/Modified File | Role | Data Flow | Closest Analog | Match Quality |
|-------------------|------|-----------|----------------|---------------|
| `recipes/localnodes_base/recipe.yml` (new) | config | batch | none in repo (core recipe shape, RESEARCH.md Pattern 1) | no analog |
| `recipes/localnodes_meetup/recipe.yml` (new) | config | batch | none in repo (core recipe shape) | no analog |
| `recipes/localnodes_practice_fund/recipe.yml` (new) | config | batch | none in repo (core recipe shape) | no analog |
| `docker/entrypoint.sh` (modify: `apply_recipe`, meetup call, practice call) | script / installer | batch | `docker/entrypoint.sh` `step_done`/`mark_step`/`$DRUSH en` block (lines 96-102, 363-402) | exact |
| `docker/Dockerfile` (modify: `COPY recipes/`) | config | file-I/O | `docker/Dockerfile` line 129 `COPY html/modules/custom/ ...` | exact |
| `html/modules/custom/localnodes_group_seeds/*.info.yml`, `.services.yml`, `.module` (new) | module wiring | event-driven | `html/modules/custom/localnodes_platform/localnodes_platform.module:1037-1039` (`hook_group_content_insert`) and `localnodes_consensus.module:132-137` (`hook_ENTITY_TYPE_insert`) | role-match |
| `html/modules/custom/localnodes_group_seeds/src/GroupSeeder.php`, `Seed/WelcomeSeed.php` (new) | service | CRUD | `html/modules/custom/localnodes_group_setup/src/Service/TemplateApplicationManager.php` `createStarterItem()` (lines ~455-478) | exact |
| `html/modules/custom/localnodes_group_seeds/tests/...` (new Kernel test) | test | CRUD | `html/modules/custom/localnodes_group_setup/tests/src/Kernel/` (`GroupAccessKernelTestBase` users) | role-match |
| `html/modules/custom/localnodes_platform/src/Drush/Commands/OrganizerCommands.php` (read only; seed reuses its rules, or copy them) | drush command | CRUD | itself: `applyDraftWelcomePost()` lines 858-884, `welcomePostTopicType()` lines 889-897 | exact |
| `html/modules/custom/localnodes_platform/tests/src/Unit/StaysOffTest.php` (modify: scan `recipes/*/recipe.yml` `install:`) | test | batch | itself (`testEntrypointNeverEnablesThem`) | exact |
| `html/modules/custom/localnodes_platform/tests/src/Functional/` (new: recipe-site guard for pressure modules, email default false, daily frequencies) | test | request-response | `MessagesOffByDefaultTest`, `ProfileEmailPrivacyTest`, `ExportOffByDefaultTest` (Functional, `$profile = 'social'`) | role-match |
| `scripts/ops/tests/install-resume.test.sh` (modify: `recipe)` stub case, `php:eval` patterns, order checks, `LOCALNODES_DEFER_INDEXING=1` on organizer calls) | test | batch | itself (drush stub per subcommand, `order()` helper) | exact |
| `.github/workflows/provision-instance.yml` (U14, its own plan; D-19) | CI workflow | batch | itself (`web3` input lines 88-95; `WEB3_INPUT` env reads) | exact |

## Pattern Assignments

### `recipes/localnodes_meetup/recipe.yml`, `recipes/localnodes_base/recipe.yml`, `recipes/localnodes_practice_fund/recipe.yml` (config, batch)

**Analog:** none in this repo. Shape from core's recipe parser (RESEARCH.md Pattern 1, verified against `Recipe.php:parse`).

**Rules the files must obey:**
- `recipes:` lists `localnodes_base` in the meetup recipe. Names without `/` resolve beside the including recipe.
- `install:` lists only modules that the helper will enable with `drush en` first. Do not list `localnodes_platform`, the four stock modules, or `localnodes_web3` as a relied-on install inside the recipe alone; the helper does the real install (D-02a).
- Use `config.actions` only. No `config/` directory and no `config.import`: with default `strict: true`, pre-existing config breaks a resumed install (`RecipePreExistingConfigException`).
- Daily default is one dotted key per id:

```yaml
config:
  actions:
    social_swiftmail.settings:
      simpleConfigUpdate:
        template_frequencies.create_post_profile: daily
        # one dotted key per member-visible id (D-16); the two exceptions stay immediate
```

- `localnodes_meetup` install list (D-05): `social_event_an_enroll`, `social_event_max_enroll`, `social_event_enrolments_export`, `social_content_report`, plus the seed module. `social_event_addtocal` is NOT listed; it comes from `localnodes_platform`.
- `localnodes_practice_fund` install list: `localnodes_web3` only; no actions yet.

---

### `docker/entrypoint.sh` (script, batch)

**Analog:** itself. Lines 96-102 (step markers), 363-402 (fresh-install enable block).

**Step-marker pattern** (lines 96-102):
```bash
step_done() {      # step_done NAME: the step finished on an earlier run
  read_state "localnodes.install_step.$1"
  [ -n "$STATE_VALUE" ]
}
mark_step() {      # mark_step NAME
  $DRUSH state:set "localnodes.install_step.$1" "$(date -u +%Y-%m-%dT%H:%M:%SZ)"
}
```

**Enable block to amend** (lines 363-368 and 397-401):
```bash
  echo "Enabling localnodes_platform..."
  FAIL_REASON=platform_enable_failed
  $DRUSH en localnodes_platform -y
  FAIL_REASON=install_failed
  ...
  if [ "${WEB3_ENABLED:-false}" = "true" ]; then
    echo "Enabling localnodes_web3..."
    FAIL_REASON=web3_enable_failed
    $DRUSH en localnodes_web3 -y
    FAIL_REASON=install_failed
  fi
```
Change: after line 368 (`drush en localnodes_platform` stays), add the meetup `apply_recipe` call under `FAIL_REASON=platform_enable_failed`, before `drush cr` (line ~386). In the web3 branch (line 400), replace `$DRUSH en localnodes_web3 -y` with `apply_recipe localnodes_practice_fund` under `FAIL_REASON=web3_enable_failed`. The redeploy branch (line ~616, `$DRUSH en localnodes_web3 -y`) stays unchanged (D-03, D-11a).

**Helper to add** (D-02a order: read `install:`, `drush en`, read back, `drush recipe`, mark). Names are the planner's to finalize; the pattern is from RESEARCH.md Code Examples, with the read-back added:
```bash
apply_recipe() {
  local name="$1" dir="/var/www/html/recipes/$1" mods
  if step_done "recipe_$name"; then echo "Recipe $name already applied; skipping."; return 0; fi
  mods="$(RECIPE_DIR="$dir" $DRUSH php:eval 'echo implode(" ", (array) (\Drupal\Component\Serialization\Yaml::decode(file_get_contents(getenv("RECIPE_DIR") . "/recipe.yml"))["install"] ?? []));')" || return 1
  [[ "$mods" =~ ^[a-z0-9_\ ]*$ ]] || { echo "ERROR: unreadable module list for $name"; return 1; }
  [ -z "$mods" ] || $DRUSH en $mods -y            # word-split on purpose, validated above
  # read back: every listed module must be on (same php:eval style as required_modules_off)
  $DRUSH recipe "$dir"
  mark_step "recipe_$name"
}
```
Caller must pass the recipe's modules through the read-back check before `mark_step`. Keep the `set -e` behaviour: a non-zero `drush recipe` stops the install and the trap sends the fixed code. Do not add a new `FAIL_REASON` value (closed list: `platform_enable_failed`, `web3_enable_failed`, etc.).

**Organiser calls** (D-17): prefix the `localnodes:organizer-setup` and `organizer-welcome` calls (around lines 467-484) with `LOCALNODES_DEFER_INDEXING=1`, following the existing deferred calls around line 151-156 and 503.

---

### `docker/Dockerfile` (config, file-I/O)

**Analog:** line 129.
```dockerfile
COPY html/modules/custom/ /var/www/html/html/modules/custom/
```
Add in the runtime stage, beside line 129 (the project root in the image is `/var/www/html`):
```dockerfile
COPY recipes/ /var/www/html/recipes/
```
`.dockerignore` does not exclude `recipes/` (verified in RESEARCH.md).

---

### `html/modules/custom/localnodes_group_seeds/` (new module, event-driven seed)

**Analog 1 (hook shape):** `html/modules/custom/localnodes_platform/localnodes_platform.module:1037-1039`
```php
/**
 * Implements hook_group_content_insert().
 */
function localnodes_platform_group_content_insert(\Drupal\group\Entity\GroupRelationshipInterface $relationship): void {
```
and `html/modules/custom/localnodes_consensus/localnodes_consensus.module:132-137` (`hook_ENTITY_TYPE_insert()` style). Use `hook_group_insert(GroupInterface $group)`: it fires once per group lifetime (re-save is `update`). Call the seeder inside a try/catch that logs a fixed line and leaves the marker unset, because an exception from an insert hook rolls back the group save (RESEARCH.md anti-pattern).

**Analog 2 (create-in-group, marker, retry):** `html/modules/custom/localnodes_group_setup/src/Service/TemplateApplicationManager.php` `createStarterItem()`:
```php
  protected function createStarterItem(GroupInterface $group, array $item, string $uuid, AccountInterface $actor): int {
    $storage = $this->entityTypeManager->getStorage('node');
    $found = $storage->loadByProperties(['uuid' => $uuid]);
    $node = $found ? reset($found) : NULL;
    if (!$node instanceof NodeInterface) {
      $node = $storage->create([
        'uuid' => $uuid,
        'type' => $item['type'],
        'title' => $item['title'],
        'body' => ['value' => $item['body'], 'format' => static::STARTER_FORMAT],
        'uid' => $actor->id(),
        'status' => NodeInterface::PUBLISHED,
      ]);
      if ($node->hasField('field_content_visibility')) {
        $node->set('field_content_visibility', static::STARTER_VISIBILITY);
      }
      $node->save();
    }
    $plugin = 'group_node:' . $node->bundle();
    if (!$group->getRelationshipsByEntity($node, $plugin)) {
      $group->addRelationship($node, $plugin);
    }
    return (int) $node->id();
  }
```
Copy: pre-generate the UUID and record the marker before the save; on retry, find the node by UUID. Use `group_node:topic` for the relationship.

**Analog 3 (topic type and visibility, the welcome's fields):** `html/modules/custom/localnodes_platform/src/Drush/Commands/OrganizerCommands.php:858-897`
```php
      $values = [
        'type' => 'topic',
        'title' => self::DRAFT_TITLE,
        'uid' => $organizer->id(),
        'status' => 0,
        'sticky' => 1,
        'field_content_visibility' => 'community',
        'body' => $this->paragraph($text),
      ];
      $type = $this->welcomePostTopicType();
      if ($type !== NULL) {
        $values['field_topic_type'] = $type;
      }
```
and `welcomePostTopicType()` returns the "News" term id, else the first `topic_types` term. Factor it or copy it. The welcome uses `'uid' => $group->getOwnerId()` and the group's visibility rule (RESEARCH.md F3: `FlexibleGroupContentVisibilityUpdate::calculateVisibility()`), not the hard-coded `community`. Body format `plain_text`.

**Seed-list pattern (D-09):** tagged services collected by a `GroupSeeder`, one `seed(GroupInterface $group): void` per seed id; only the welcome is built now. Service wiring pattern from `html/modules/custom/localnodes_group_setup/localnodes_group_setup.services.yml`:
```yaml
  localnodes_group_setup.application_manager:
    class: Drupal\localnodes_group_setup\Service\TemplateApplicationManager
    arguments:
      - '@entity_type.manager'
      - '@config.factory'
```

**Marker (D-08):** a keyvalue collection, following the repo's factory pattern (`localnodes_platform.services.yml:98-101`, `factory: ['@keyvalue', get]`, `arguments: ['localnodes_notice_departures']`). Use collection `localnodes_group_seeds`, key `<gid>`.

**Module info:** deps `group:group`, `group:gnode`, `drupal:node`, `social:social_topic`, `social:social_group_flexible_group` (RESEARCH.md F3). Enable only through the meetup recipe, so `localnodes_group_setup`'s own tests are not affected.

---

### `html/modules/custom/localnodes_platform/tests/src/Unit/StaysOffTest.php` (test, batch)

**Analog:** itself, `testEntrypointNeverEnablesThem`. It scans every drush `en` line in the entrypoint for the nine OFF_MODULES. A `drush en $mods` line passes the scan but hides names in a variable, so extend it to read each `recipes/*/recipe.yml` `install:` list and check it against OFF_MODULES. Keep the existing scan unchanged.

---

### Functional guard tests (new, `localnodes_platform/tests/src/Functional/`)

**Analog:** `MessagesOffByDefaultTest`, `ProfileEmailPrivacyTest`, `ExportOffByDefaultTest`. Pattern: `$profile = 'social'`, install `localnodes_platform` through `module_installer->install(['localnodes_platform'])`, then `rebuildAll()`. For the recipe site, add core's `RecipeTestTrait::applyRecipe()` (RESEARCH.md F6) after the same setUp.

Guards to write (D-04, D-14, D-16):
- email default still false (`social_profile_show_email`)
- pressure module list off; placed blocks and views have no activity-sorted ranking
- `social_swiftmail.settings:template_frequencies` is `daily` on each member-visible id, with the two exceptions immediate
- each guard must be shown to fire (enable or place one item and watch the test fail)

---

### `scripts/ops/tests/install-resume.test.sh` (test, batch)

**Analog:** itself. Its drush stub dispatches per subcommand (`php:eval` falls to `*) exit 1`, around line ~190). Add a `recipe)` case and `php:eval` patterns for the recipe's `install:` read and the read-back. Check call order with the `order()` helper (around line 388). Its `10c` failure case (around line 739) keeps working because the `platform_enable_failed` path is unchanged.

---

### `.github/workflows/provision-instance.yml` (U14, its own plan)

**Analog:** itself, `web3` input lines 88-95 (`type: choice`, `options: [off, practice]`, `default: 'off'`). Do NOT flip the default (CONTEXT.md D-19 rejects it: sign-up runs that omit the input would get funds). Plan step 1 resolves the input once, adding an `auto` option that means practice for a manual demo run (empty `provision_id`) and off otherwise. Later reads use `WEB3_INPUT` (lines 126, 484, 191, 908, 981, 997, 1139, 1191). Tests pin the current behaviour at `scripts/ops/tests/provision-workflow.test.sh:199-200, 606-607`. Funds-on/funds-off CLAUDE.md wording stays unchanged. Gate: tests green plus Codex twice on its ref.

## Shared Patterns

### Step markers (resume safety)
**Source:** `docker/entrypoint.sh` lines 96-102
**Apply to:** `apply_recipe`, and any new install step
```bash
step_done() { read_state "localnodes.install_step.$1"; [ -n "$STATE_VALUE" ]; }
mark_step() { $DRUSH state:set "localnodes.install_step.$1" "$(date -u +%Y-%m-%dT%H:%M:%SZ)"; }
```

### Failure reasons (closed list)
**Source:** `docker/entrypoint.sh` header and `FAIL_REASON=` assignments (lines 364-368, 397-401)
**Apply to:** `apply_recipe` callers. Use `platform_enable_failed` for the meetup call and `web3_enable_failed` for the practice call. Do not add a new code.

### Create-in-group with a retry marker
**Source:** `html/modules/custom/localnodes_group_setup/src/Service/TemplateApplicationManager.php` `createStarterItem()`
**Apply to:** the welcome seed (UUID pre-generated, look-up-by-UUID on retry, `group_node:topic` relationship).

### Config is never set in the entrypoint
**Source:** CLAUDE.md and `docker/entrypoint.sh` (no `config:set`). Values live in `recipes/*/recipe.yml` config actions or module `config/install`/`hook_install`.
**Apply to:** the daily frequency map, every recipe file.

## No Analog Found

| File | Role | Data Flow | Reason |
|------|------|-----------|--------|
| `recipes/*/recipe.yml` | config | batch | No Drupal recipe exists in the repo; use core's recipe format (RESEARCH.md Pattern 1) |
| `localnodes_group_seeds` `GroupSeeder` tagged seed list | service | event-driven | No seed-list service exists yet; closest is the `hook_group_insert` style, built from RESEARCH.md Pattern 2 |

## Metadata

**Analog search scope:** `docker/`, `scripts/ops/tests/`, `html/modules/custom/` (`localnodes_platform`, `localnodes_group_setup`, `localnodes_consensus`), `.github/workflows/provision-instance.yml`
**Files scanned:** about 12 analog files (targeted reads and greps)
**Pattern extraction date:** 2026-11-28
