# Phase 60: Meetup site set-up - Research

**Researched:** 2026-11-28
**Domain:** Drupal recipes (core 10.6.21) on an Open Social 13.1.0 distribution; group-creation seeding; install-time defaults; provisioning workflow
**Confidence:** MEDIUM. Every mechanism claim is read from source. Nothing was run (no Docker site, by the research limits). Two findings change locked decisions and need confirmation (see Assumptions A1, A2).

**Source trees.** Core, drush, Open Social and Group are not in this worktree (no `html/core`, no `vendor`). Read from sibling worktree `/home/dev/orca/workspaces/fresh3-orca/stock-check-1128` (`SC/` below). Version proof, read from `SC/vendor/composer/installed.json`: `drupal/core 10.6.21`, `drupal/group 2.3.2`, `drush/drush 13.7.1`, `goalgorilla/open_social 13.1.0`. This worktree's `composer.lock` pins the same four (`composer.lock:3342`, `:5284`, `:9297`, `:9877`). `gsd_run` (research-plan, classify-confidence, research-store) was not used: no outside provider was needed, and the limits allow no file but this one.

<user_constraints>
## User Constraints (from CONTEXT.md)

### Locked Decisions
- **D-01:** Three recipes sit in a top-level `recipes/` folder beside the install profile: `localnodes_base`, `localnodes_meetup` (which requires base) and `localnodes_practice_fund`. Source: owner's go file, "Drupal recipes beside Open Social's install profile: base, meetup, later house, optional practice fund"; stock row 56 shows core 10.6.21 applies recipes on an installed `social` site.
- **D-02:** The entrypoint step that enables modules (`docker/entrypoint.sh` line 367, `$DRUSH en localnodes_platform -y`, in the fresh-install block) applies the meetup recipe in its place. Applying a recipe counts as enabling modules, which is infrastructure. Every setting value lives in the recipe files or in a module's `config/install`/`hook_install`, never as a `drush config:set` line or an update hook. After the recipe step, the install reads back the module list and checks the expected modules are on, because a success line is not proof (repo CLAUDE.md; `patches/issues/drush-enable-reports-dependencies-not-installed.md`). If research finds that a recipe cannot run at this point in the install, the fallback is to apply it from `localnodes_platform_install()` through core's recipe runner. The planner records which way it went. — **Reversibility:** reversible — one install step and one hook
- **D-03:** Recipes are applied once, on a fresh install only (stock row 64). A redeploy (`updatedb` + `cr`) never re-applies them, and nothing migrates an existing site (pre-launch; repo CLAUDE.md). The walk's existing-site leg still runs: a site built from main and moved to the new image must come up and serve its pages. It is not expected to gain the new defaults.
- **D-04:** The base recipe installs `localnodes_platform` and leaves its configuration where it is. Existing install defaults are not moved out of the module into recipe config in this phase. This keeps the profile-email default (`social_profile_show_email: false`, set in `localnodes_platform.install`, with `ProfileEmailPrivacyTest`) and every other tested default, and satisfies the privacy todo by not moving them. A test on a site built from the recipes asserts the email default is still false. Source: todo `2026-11-28-stock-profile-email-stays-off-when-defaults-move-to-recipes.md`.
- **D-05:** The meetup recipe switches on the stock modules our install still leaves off (Sol's read of main, `lead-handoff/journey-v5/reconcile-1128/sol-output.md` §2): `social_event_an_enroll`, `social_event_max_enroll`, `social_event_enrolments_export` and `social_content_report`. `social_event_addtocal` is already a dependency of `localnodes_platform` and `localnodes_events`, and its two settings are set by the platform install. `localnodes_events` already serves `/event/{node}/calendar.ics`. Private messages stay off (A6-1128; `MessagesOffByDefaultTest`). It also sets the site-wide email default to a daily digest instead of "Immediately" for the kinds of notice that stock leaves on Immediately (stock row 53). A member's own choice still wins (row 17). The laptop lead ruled this into Phase 60 on 11-28, after the second outside read of the roadmap. It does not tune behaviour that a later requirement owns: the report's "unpublish immediately" setting is Phase 62's, and places, sign-up without an account, the confirmation mail and export columns are Phase 63's. Search needs the Solr service, which the base already wires; stock has no database fallback (row 33). The phase states this dependency, and the fresh-install check confirms that search answers. Source: todo `2026-11-28-stock-modules-and-defaults-the-meetup-needs-switched-on.md`; stock rows 2, 6, 7, 16, 17, 29, 37, 38, 49, 53.
- **D-06:** Every fresh install gets base plus meetup, sign-up sites and demo sites alike (`DEMO_MODULE` still picks the content). No recipe-choice setting is added now; house and other recipes come later (owner's go file; OLD-PHASES 25.3 "base and meetup in Set-up; broader recipes wait").
- **D-07:** Seeded content, not a feature (owner's addition 3). When any group is created, one stock topic, the welcome discussion, is created inside it. This covers every path: the create form, demo content loading and code. The group's creator is its author, so the organiser can edit or delete it like any of their own topics. Its visibility follows the group's own default for new content, so a members-only group's welcome stays inside the group.
- **D-08:** Exactly one welcome per group. The seed records that it ran, so a re-save, a retry or a demo reload does not add a second one. If the organiser deletes the welcome, it is not recreated.
- **D-09:** The seed point is written as a small list of seeds, so Phase 65 can add the practice sense check at the same place without a second hook. Only the welcome is built now.
- **D-10:** The wording is our own, plain and short. It is an invitation to say hello and say what brought you, with no planning words, product names, chain words or pressure. It follows the "plain words for visitors" rule (memory, 11-20). It is a stock topic shown on stock screens, which is no new pattern, so it ships without the owner's look.
- **D-11:** The practice-fund recipe only switches on what exists today: it installs `localnodes_web3`, which brings the five web3 modules on the Sepolia test network with practice money. It is applied in the existing `WEB3_ENABLED=true` branch of the fresh install (`docker/entrypoint.sh` about line 397, in place of `drush en localnodes_web3`). The redeploy branch (about line 611, "Ensuring localnodes_web3 enabled") keeps its `drush en localnodes_web3` unchanged, because recipes are never applied on a redeploy (D-03). Both branches run when `WEB3_ENABLED=true`, which the provision workflow's `web3: practice` input already sets. The web3 check (`drush localnodes-web3:check`), the ready callback, and the funds-on and funds-off provisioning rules stay exactly as they are. Ruling U14 (new demo sites come up with practice funds on) is not built: the provision workflow still defaults `web3` to off. Phase 60 makes it true for new demo sites. If that needs more than the input's default value (the workflow's key and token steps), that part waits for the read-only money pass.
- **D-12:** Money boundary, which blocks if crossed. The milestone's entry gate (a read-only pass over the money modules) is not on LANDED.md yet. Phase 60 therefore changes no file inside `siwe_login`, `safe_smart_accounts`, `group_treasury`, `safe_governance`, `gas_sponsor` or `localnodes_web3`, and no relayer, key or provisioning-secret code. If the practice-fund plan finds it needs such a change, that plan stops and waits for the gate; the rest of the phase goes ahead. The branch `wip/demo-practice-seed` (7e3fab6f3: untested, unreviewed, adds code inside `localnodes_web3`) is not used in this phase for that reason.
- **D-13:** "A site where it is not turned on offers no funds anywhere" is checked on a funds-off fresh site: `localnodes_web3` and the five modules read back as off, and no fund, wallet or payment link or block shows on the home page, a group page or a profile, signed in as a member and as an organiser.
- **D-14:** A grep of `html/modules/custom` for leaderboard, streak, gamification and userpoints finds nothing. A wider grep that included "badge" and "points" hit only styles, templates and tests (visual badges and the like), and nobody read those hits as features. Whether stock 13.1.0 carries any ranking or streak block is still to be read on a running stock site in research. SETUP-05 is held by a guard: a test on a site built from the recipes that fails if a named list of pressure modules is enabled, or if a stock block that ranks members or counts a run of activity is placed. The research step reads a running stock site for any such stock block or view ("most active", "top members" and the like); each one found is unplaced by the meetup recipe and added to the guard. The guard has to be shown to fire: enable or place one item and watch the test fail (guard-test skill).
- **D-15:** A person checks criterion 4 on a running site by signing in as a member and opening the home page, a group, an event and a profile. None shows a streak, a points count, a ranking of members, a "you're missing out" or "don't break your streak" prompt, or a random reward.

### Claude's Discretion
- Which module holds the welcome seed (`localnodes_group_setup`, which is already a platform dependency, or a small new module required by the meetup recipe), the exact recipe file layout, and the test kinds (kernel versus functional).
- The welcome topic's exact title and body, within D-10.

### Deferred Ideas (OUT OF SCOPE)
- House, market and neighbourhood recipes, and a recipe choice at sign-up: later, after the pilot's first rung (owner's go file; U11).
- Moving `localnodes_platform`'s install defaults into recipe config: not in this phase (D-04). If it is done later, the profile-email default moves with its test.
- The practice demo seed (`wip/demo-practice-seed`): waits for the money entry gate and its own plan and read.
- The Open Social 14.0 upgrade: its own issue (owner's go file).
</user_constraints>

<phase_requirements>
## Phase Requirements

| ID | Description | Research Support |
|----|-------------|------------------|
| SETUP-01 | Fresh meetup site from base and meetup recipes, missing event and reporting modules, daily email defaults | Recipe mechanism (finding F1), module enable order, `social_swiftmail.settings:template_frequencies` (F5), permission classification (F8) |
| SETUP-02 | Welcome discussion in every new group | `hook_group_insert` seed list in a new small module (F6), visibility rule, indexing pitfall |
| SETUP-04 | Optional practice-fund recipe; new demos default to practice, sign-up sites keep their choice | Practice recipe = same two-step helper (F2); U14 workflow change is more than a default (F7) |
| SETUP-05 | Streaks, random rewards, FOMO prompts, leaderboards off | Source read: no such stock block, view or module (F9); guard design |
</phase_requirements>

## Summary

**The decisive finding: a recipe cannot install modules the way `drush en` does.** `RecipeRunner::installModule()` turns the config installer's "syncing" flag on around every module install (`SC/html/core/lib/Drupal/Core/Recipe/RecipeRunner.php:253`, `setSyncing(TRUE)`). Under that flag core creates only simple config named `<module>.*`, skips every config entity in the module's `config/install`, and skips `config/optional` (`SC/.../Config/ConfigInstaller.php:118-130`, `:159`, and the comment "If we are syncing do not create configuration entities" at `:364-371`). Open Social's `config_modify` alterations (permission grants and views edits, e.g. `social_content_report/config/modify/*.yml`) also run only outside syncing (`SC/html/modules/contrib/config_modify/src/ConfigInstaller.php:57`). Order inside a recipe is install, then config, then actions (`RecipeRunner.php:35-37`: `processRecipes`, `processInstall`, `processConfiguration`), so a module's `hook_install` runs before any recipe-imported entity exists. Concretely, `social_content_report_install()` creates report-reason terms in vocabulary `report_reasons`, which would not exist yet (`SC/.../social_content_report.install:27-31`). The same holds for `localnodes_web3`, whose `config/install` ships the Sepolia network entities and whose five dependencies ship their own. Both D-02 (apply the recipe "in place of" `drush en localnodes_platform`) and its named fallback (RecipeRunner from inside `localnodes_platform_install()`) hit this defect. The fallback also nests a second module install inside one.

**Recommendation (amends D-02 and D-11; needs confirmation, A1/A2):** keep `drush en` as the installer. A small entrypoint helper `apply_recipe <name>` (a) reads the recipe's own `install:` list from its `recipe.yml`, (b) enables those modules with the normal `drush en`, (c) reads the module list back, (d) runs `drush recipe /var/www/html/recipes/<name>` for the config actions, and (e) marks a step. The recipes stay the single source of truth for module lists and settings, are applied once on a fresh install, and cost one `drush en` and one `drush recipe` per recipe. When the recipe's modules are already on, core's recipe install is a no-op (`SC/.../Extension/ModuleInstaller.php:143`, "Nothing to do. All modules already installed."). The existing `drush en localnodes_platform -y` (line 367) stays as it is, so `platform_enable_failed` and `install-resume.test.sh` keep working.

**Everything else is plainly buildable:** a top-level `recipes/` folder plus one `COPY` line in the Dockerfile; the daily default is one `simpleConfigUpdate` on `social_swiftmail.settings`; the welcome seed is one `hook_group_insert` in a small new module with a tagged seed list; SETUP-05 has nothing to switch off (stock 13.1.0 has no such block or module), so it is a guard test only. **U14 cannot be done by flipping the `web3` default** (it would turn practice on for sign-up sites that omit the input) and needs a workflow change in the key and token step, so it is its own gated plan.

**Primary recommendation:** plan five units: (1) throwaway-site probe of the two-step recipe path; (2) recipes + Dockerfile + entrypoint helper + test updates; (3) welcome seed module; (4) guards (pressure, daily default, email-privacy, permissions); (5) U14 workflow change as a separate plan behind its own review.

## Architectural Responsibility Map

| Capability | Primary Tier | Secondary Tier | Rationale |
|------------|-------------|----------------|-----------|
| Module enable + site defaults on a fresh install | Docker entrypoint (infrastructure) + recipe files | Module `hook_install` | CLAUDE.md: entrypoint enables modules; values live in recipe/module config |
| Welcome seed on group create | API / Backend (Drupal entity hook, small module) | Database (marker) | Must cover form, demo load and code: only an entity hook sees all three |
| Daily email default | Config (`social_swiftmail.settings`) | Mail queue worker reads it at send time | Worker falls back to this map for members with no saved row |
| Pressure features off | Config + guard test | none | Nothing to switch off; the test pins the absence |
| Practice-fund switch | Entrypoint (`WEB3_ENABLED` branch) | Provision workflow (CI, off-site) | Existing switch; workflow decides the env |
| Demo default of practice (U14) | CI workflow `provision-instance.yml` | none | Only the workflow knows demo run vs sign-up run |

## Standard Stack

### Core
| Library | Version | Purpose | Why Standard |
|---------|---------|---------|--------------|
| Drupal core Recipe API | 10.6.21 | Apply config actions after modules are on | Already in core; `drush recipe` exists in drush 13.7.1 because `ServiceManager` registers core's `RecipeCommand` (`SC/vendor/drush/drush/src/Runtime/ServiceManager.php:359-363`) [VERIFIED: file read]. STOCK-CHECK row 56 applied a test recipe on a stock `social` site [CITED: STOCK-CHECK.md row 56] |
| drush | 13.7.1 | `drush en`, `drush recipe`, `php:eval` | Already the entrypoint tool |
| Group | 2.3.2 | `hook_group_insert`, `addRelationship`, `getRelationshipsByEntity` | `SC/html/modules/contrib/group/src/Entity/Group.php:144,161` |
| PHPUnit (Kernel, Functional, Unit) | core's | Tests | Repo pattern, `scripts/run-phpunit.sh` |

### Supporting
| Library | Version | Purpose | When to Use |
|---------|---------|---------|-------------|
| core `RecipeTestTrait` | 10.6.21 | `applyRecipe()` runs `core/scripts/drupal recipe` in a Functional test | Recipe-site tests (`SC/html/core/tests/Drupal/FunctionalTests/Core/Recipe/RecipeTestTrait.php:49-80`) |
| `GroupAccessKernelTestBase` | repo | Kernel base with `createFlexibleGroup`, `createGroupTopic` | Welcome seed Kernel test (used by `TemplateApplicationTest`, `StartingGroupsTest`) |

### Alternatives Considered
| Instead of | Could Use | Tradeoff |
|------------|-----------|----------|
| Two-step helper (enable, then recipe) | Add the four stock modules to `localnodes_platform.info.yml` dependencies and drop module lists from the recipe | Simplest and robust, and an existing site moved to the new image would turn them on (`turn_on_required_modules`), against D-03's "not expected to gain defaults"; also contradicts "recipes switch on the modules" (criterion 5). Keep as the fallback if the probe fails |
| New small seed module | Put the hook in `localnodes_group_setup` | The seed would also fire in 5 consensus Kernel tests and group_setup's own tests that install group_setup and count group topics (`TemplateApplicationTest` asserts `assertCount(count($definition['starter']), $this->groupTopicIds($group))`); a new module only the meetup recipe enables leaves every existing test untouched |

**Installation:** no new packages. All code is ours or already locked.

## Package Legitimacy Audit

No external packages are installed by this phase. Nothing to audit. **Packages removed due to SLOP:** none. **Flagged SUS:** none.

## Architecture Patterns

### System Architecture Diagram

```
fresh container start
  entrypoint: wait MariaDB/Solr/Qdrant -> drush site:install social
    run_post_install()
      drush en localnodes_platform -y          (unchanged, FAIL_REASON platform_enable_failed)
      apply_recipe localnodes_meetup           (NEW; skipped if step marker recipe_localnodes_meetup set)
         read recipes/localnodes_meetup/recipe.yml `install:`  -> module list (validated ^[a-z0-9_ ]*$)
         drush en <list> -y                    (normal mode: config entities, optional, config_modify all apply)
         read module list back; any missing -> non-zero (stops install, trap sends fixed code)
         drush recipe /var/www/html/recipes/localnodes_meetup
            -> required recipe localnodes_base (install no-op), then meetup's config.actions
               (social_swiftmail.settings template_frequencies -> daily)
         mark_step recipe_localnodes_meetup
      drush cr -> localnodes:topic-types
      [WEB3_ENABLED=true] apply_recipe localnodes_practice_fund   (replaces `drush en localnodes_web3`, line 400)
      demo module + social-demo:add   --group save--> hook_group_insert --> seed list --> welcome topic
      organizer-setup / welcome       --group save--> hook_group_insert --> welcome topic
      index_all -> install marker -> ready callback
redeploy path: updatedb + cr only; recipes never re-applied (D-03); line 611 `drush en localnodes_web3` unchanged
```

### Recommended Project Structure
```
recipes/                              # repo root, beside html/ (NOT under html/)
├── localnodes_base/recipe.yml        # install: [localnodes_platform]
├── localnodes_meetup/recipe.yml      # recipes: [localnodes_base]; install: 4 stock modules + seed module; config.actions
└── localnodes_practice_fund/recipe.yml  # install: [localnodes_web3]; no actions yet
html/modules/custom/localnodes_group_seeds/   # new small module (name is the planner's)
├── localnodes_group_seeds.info.yml   # deps: group:group, group:gnode, drupal:node, social:social_topic, social:social_group_flexible_group
├── localnodes_group_seeds.module     # hook_group_insert
├── localnodes_group_seeds.services.yml  # seeder (service_collector) + welcome seed (tag)
└── src/{GroupSeedInterface.php, GroupSeeder.php, Seed/WelcomeSeed.php}
```
Recipe lookup rules (`SC/.../Recipe/RecipeConfigurator.php`, `getIncludedRecipe`): a name without `/` resolves beside the including recipe (`$include_path/$name/recipe.yml`), so `recipes: [localnodes_base]` finds the sibling folder. `drush recipe` needs a directory path; `RecipeCommand` returns an error if `!is_dir($recipe_path)`, so pass the absolute path.

**Dockerfile.** Runtime stage copies only `html/modules/custom/`, vendor and `html` (`docker/Dockerfile`: `COPY --from=builder ... /var/www/html/html`, `COPY html/modules/custom/ ...`). Nothing copies a top-level `recipes/`. Add `COPY recipes/ /var/www/html/recipes/` to the runtime stage. `.dockerignore` does not exclude `recipes/`. `build-image.yml` has no path filter. The project root in the image is `/var/www/html`, docroot `/var/www/html/html`, so `recipes/` at the repo root becomes `/var/www/html/recipes` (core's own project template also puts recipes at the project root, outside the docroot). The Dockerfile builder stage and `composer.json` need no change (no `drupal-recipe` installer path is needed for local recipes).

### Pattern 1: recipe.yml shapes (all keys validated in `SC/.../Recipe/Recipe.php:parse`)
```yaml
# recipes/localnodes_meetup/recipe.yml  (sketch; values from F4, F5)
name: 'LocalNodes meetup'
description: 'A meetup site: events with sign-up and capacity, reports, daily email by default.'
type: 'LocalNodes'
recipes:
  - localnodes_base
install:
  - social_event_an_enroll
  - social_event_max_enroll
  - social_event_enrolments_export
  - social_content_report
  - localnodes_group_seeds
config:
  actions:
    social_swiftmail.settings:
      simpleConfigUpdate:
        template_frequencies.create_post_profile: daily
        # ... one dotted key per member-visible id in F5 (dotted keys cannot drop siblings)
```
`install:` names must be known modules (`validateExtensionIsAvailable`), and a config action's provider module must be installed or listed in `install` (`validateConfigActions`); `social_swiftmail` is on after `site:install social`.

### Pattern 2: seed list (D-09)
Tagged services collected by a `GroupSeeder` (Drupal `service_collector` tag), each implementing `seed(GroupInterface $group): void` and an id string. `hook_group_insert` (the entity hook `hook_ENTITY_TYPE_insert` for type `group`; Open Social already implements it as `social_group_flexible_group_group_insert(GroupInterface $group)` at `SC/.../social_group_flexible_group.module:347`) calls the seeder once per group.

### Anti-Patterns to Avoid
- **Listing `localnodes_platform`, the four stock modules or `localnodes_web3` in a recipe `install:` and relying on the recipe to install them.** Syncing-mode install silently half-installs them (F1).
- **`config/` directory objects or `config.import` in the meetup recipe.** With default `strict: true`, any recipe-shipped config that already exists in active storage must match exactly or `Recipe::createFromDirectory` throws `RecipePreExistingConfigException` (`SC/.../ConfigConfigurator.php:32-60`), which breaks a resumed install. Use `config.actions` only; if config files are ever added, set `config: strict: false`.
- **Calling `RecipeRunner` from `hook_install`.** Nested module install inside a module install, with the same syncing defect.
- **A seed that lets an exception out of `hook_group_insert`.** Entity save runs inside a transaction; the exception would roll back the group itself. Catch, log a fixed line, and leave the marker unset so a repair can retry.

## Don't Hand-Roll

| Problem | Don't Build | Use Instead | Why |
|---------|-------------|-------------|-----|
| Applying config after install | A `drush config:set` loop or an update hook | `drush recipe` + `simpleConfigUpdate` | CLAUDE.md forbids the first two; the action is core |
| Default visibility of a new topic in a group | A custom visibility chooser | `FlexibleGroupContentVisibilityUpdate::calculateVisibility($current, $options)` (`SC/.../social_group_flexible_group/src/FlexibleGroupContentVisibilityUpdate.php:214`) with `entity_access_by_field.settings:default_visibility` and `social_group_get_allowed_visibility_options_per_group_type()` | Stock's own rule for mapping a wanted visibility onto what a group allows |
| Topic-in-group relationship | Direct relationship entity writes | `$group->addRelationship($node, 'group_node:topic')` after `getRelationshipsByEntity` check, as `OrganizerCommands.php:881-882` does | Same pattern already in the repo |
| Topic type term | A new vocabulary lookup | The `welcomePostTopicType()` rule ("News", else first term) at `OrganizerCommands.php:889-897`; factor it or copy it | `field_topic_type` is `required: true` (`SC/.../social_topic/config/install/field.field.node.topic.field_topic_type.yml:14`) |
| Module list read-back | Parsing `drush pm:list` | The `php:eval` read style of `required_modules_off()` (`entrypoint.sh`) | Same pattern, same stub shape in the tests |

**Key insight:** every "obvious" recipe use here (install our modules) is the unsafe one; use recipes for what they are safe at (config actions) and keep module installation in the normal installer.

## Runtime State Inventory

Not a rename/refactor/migration phase. Not applicable. (Nothing in this phase renames a stored string; recipes apply once to a fresh site and nothing migrates.)

## Common Pitfalls

### Pitfall 1: Syncing-mode module install (F1)
**What goes wrong:** the module's config entities, `config/optional` and `config_modify` alterations do not apply; `hook_install` runs against missing entities (report-reason terms, Sepolia networks). `drush recipe` still prints "applied successfully".
**How to avoid:** the two-step helper; read the module list back; a fresh-site check reads one config entity from each recipe-enabled module (`taxonomy.vocabulary.report_reasons`; the three terms `Abuse`, `Spam`, `Other` that `social_content_report_install()` creates in vocabulary `report_reasons` [VERIFIED: `SC/html/profiles/contrib/social/modules/social_features/social_content_report/social_content_report.install:17-31`, quote: `'Abuse' => 0, 'Spam' => 0, 'Other' => 1,` and `'vid' => 'report_reasons'`]; `safe_smart_accounts.network.ethereum_sepolia`).
**Warning signs:** the `config_modify.applied` config object missing the content-report files (the object is written by `SC/html/modules/contrib/config_modify/src/ConfigInstaller.php:95`, quote: `getEditable("config_modify.applied")`; which file names it lists is [ASSUMED], read it in the probe); no `report_reasons` terms; `localnodes-web3:check` failing on "the Ethereum Sepolia network on".

### Pitfall 2: Resumed install runs every step again
`run_post_install` is called again on the resume path (`entrypoint.sh:363`, "Each one is safe to run again on resume"). `drush en` of enabled modules is idempotent; `simpleConfigUpdate` overwrites the same values; but use `step_done` / `mark_step` (as demo content does) so a resume does not re-run `drush recipe` and its checkpoint.

### Pitfall 3: `drush recipe` failure rolls config back through the config importer
On any throwable `RecipeCommand` runs a `ConfigImporter` back to the checkpoint taken at the start (`SC/.../RecipeCommand.php:128-135`, `rollBackToCheckpoint` at `:159`). On a site with our config that import is heavy and untried. Keep recipes to a few config actions, and treat a non-zero `drush recipe` as a stop (set `-e`).

### Pitfall 4: The seed's topic is indexed into Gemini at the end of the request
`search_api.index.social_posts` ships `index_directly: true` (`localnodes_platform/config/install/search_api.index.social_posts.yml:151`). The entrypoint already turns that off for demo load and `localnodes:seed-community` with `LOCALNODES_DEFER_INDEXING=1` because an embedding quota error ended a command non-zero (`entrypoint.sh:151-156`, `:503`; `html/sites/default/settings.php:93-96`). `localnodes:organizer-setup` and `organizer-welcome` (`entrypoint.sh:473`, `:484`) are not deferred, and the seed now creates a topic inside the organiser's first group during them. Prefix both calls with `LOCALNODES_DEFER_INDEXING=1` and extend `install-resume.test.sh`.

### Pitfall 5: A second "welcome" in the organiser's first group
`OrganizerCommands::applyDraftWelcomePost` already makes an unpublished sticky topic titled `Draft: welcome post` in the sign-up site's first group (`OrganizerCommands.php:110,860-884`). The seeded welcome adds a published one. Pick a different title and decide with the owner whether the draft stays (Open Question 2).

### Pitfall 6: Existing counts and tests
Demo pack fixtures count `topic: 3` and `group: 2` (`localnodes_demo_packs/tests/fixtures/expect/smoke/expect.yml:21-22`); a live demo site now holds one extra topic per group. `PackContentTest` is Functional and does not enable the seed module, so it stays green; any live walk that counts topics needs the welcomes accounted for.

### Pitfall 7: New permissions are "unclassified" for the administrator role
`AdministratorPermissions` says an unclassified permission makes "the platform's tests fail until someone puts it on one list" (`src/Account/AdministratorPermissions.php:15-18`). `flag report_comment/node/post` are already allowed (`localnodes_platform.install:250-252`), but a grep of `localnodes_platform.install` and `AdministratorPermissions.php` finds no entry for `view inappropriate reports`, `close inappropriate reports`, `administer social_content_report settings`, `administer social_user_export`, `manage all enrollments` (the first three from `social_content_report.permissions.yml`, the fourth from `social_user_export.permissions.yml`, the last from `social_event_an_enroll.permissions.yml`), nor the report-term permissions that `social_content_report_install()` grants the site manager. `AdministratorAllowListInstallTest` installs only `localnodes_platform` and `localnodes_web3`, so it will not notice; the existing-site walk's administrator-role read-back will. Classify them (WITHHELD or ALLOWED) and run the test with the meetup modules on.

### Pitfall 8: `social_user_export` comes in as a dependency
`social_event_enrolments_export` requires `social_user_export` (`SC/.../social_event_enrolments_export.info.yml`), which adds a CSV export of members to `/admin/people` (`social_user_export_install()` edits `views.view.user_admin_people`). Phase 63 owns export columns, but the member export is on from Phase 60. Name it in the plan and decide with the owner (Open Question 4).

### Pitfall 9: Reports queue before Phase 62
`social_content_report` gives the site manager `view inappropriate reports` / `close inappropriate reports` (`social_content_report.install`). The roadmap's fixed rule hides members-only records from site managers who are not in the group; Phase 62 closes that. Between Phases 60 and 62 a prototype site has the stock queue. Note it; do not widen.

### Pitfall 10: Closed callback codes
The sign-up app treats the failed-callback reason as a closed list (`entrypoint.sh` header: `install_failed`, `db_not_empty`, `platform_enable_failed`, `organizer_failed`, `web3_enable_failed`, `web3_check_failed`). Do not add a code. Use `platform_enable_failed` around the meetup helper and `web3_enable_failed` around the practice helper.

## Code Examples

### Entrypoint helper (shape; names the planner's)
```bash
# apply_recipe NAME: enable the recipe's own modules the normal way, read them back, apply its config actions.
apply_recipe() {
  local name="$1" dir="/var/www/html/recipes/$1" mods
  if step_done "recipe_$name"; then echo "Recipe $name already applied; skipping."; return 0; fi
  mods="$(RECIPE_DIR="$dir" $DRUSH php:eval 'echo implode(" ", (array) (\Drupal\Component\Serialization\Yaml::decode(file_get_contents(getenv("RECIPE_DIR") . "/recipe.yml"))["install"] ?? []));')" || return 1
  [[ "$mods" =~ ^[a-z0-9_\ ]*$ ]] || { echo "ERROR: unreadable module list for $name"; return 1; }
  [ -z "$mods" ] || $DRUSH en $mods -y            # word-split on purpose, validated above
  # read back: every listed module must be on (php:eval, as required_modules_off does)
  $DRUSH recipe "$dir"
  mark_step "recipe_$name"
}
```
Caller keeps `FAIL_REASON=platform_enable_failed` around the meetup call and `web3_enable_failed` around the practice call (`entrypoint.sh:365-368`, `:397-401` pattern). Test stub: `install-resume.test.sh` stubs drush per subcommand (`php:eval` falls to `*) exit 1`, line ~190), so add a `recipe)` case and the new `php:eval` patterns, and check order with its `order()` helper (line 388).

### Welcome seed (shape)
```php
// Source: pattern of OrganizerCommands.php:865-883 and TemplateApplicationManager.php:459-478.
$node = $storage->create([
  'type' => 'topic', 'title' => $title, 'uid' => $group->getOwnerId(), 'status' => NodeInterface::PUBLISHED,
  'body' => ['value' => $body, 'format' => 'plain_text'],
  'field_content_visibility' => $visibility,   // calculateVisibility(default, group's allowed options)
  'field_topic_type' => $type,                 // "News", else first term
]);
$node->save();
$group->addRelationship($node, 'group_node:topic');
```
Marker: the `keyvalue` store (collection `localnodes_group_seeds`, key `<gid>`, value list of seed ids done: a design choice, the name is new; the repo already holds a keyvalue collection through the factory service `localnodes_platform.notice_departures`, `localnodes_platform.services.yml:98-101`, quote: `factory: ['@keyvalue', get]` / `arguments: ['localnodes_notice_departures']`), written before the node save with the node's pre-generated UUID, as `TemplateApplicationManager` does (it notes the uuid before creating, then finds the page by uuid on retry, `:455-466`). A re-save fires `hook_group_update`, not insert; the marker covers retry and any manual call.

### Daily default (F5)
```yaml
config:
  actions:
    social_swiftmail.settings:
      simpleConfigUpdate:
        template_frequencies.create_post_profile: daily   # one dotted key per id
```
`simpleConfigUpdate` runs `foreach ($value as $key => $value) { $config->set($key, $value); }` and throws `Config %s does not exist so can not be updated` for a new object (`SimpleConfigUpdate.php:45-62`, [VERIFIED]); `Config::set` splits dotted keys (`StorableConfigBase.php:147`, `explode('.', $key)`), so the safest form is dotted keys, one per id (`template_frequencies.create_post_profile: daily`), which cannot drop a sibling entry. **No clobber risk was found:** a grep of the profile's modules, our `html/modules/custom` and `config/` for `template_frequencies` finds writers only in the form's submit (`SettingsForm.php:211`, `$config->set('template_frequencies.' . $template, ...)`) and readers elsewhere; no `config/install` file sets the map, so on a fresh install it is absent and every kind reads as immediate (`?? FREQUENCY_IMMEDIATELY`). STOCK-CHECK row 53 says 19 of 21 kinds stand on Immediately on a fresh install; which two do not, and why, this research does not explain (the map is absent), so the probe reads the real form and the stored object before the recipe's list is final. Our `_localnodes_platform_configure_email()` saves it: `$swiftmail = \Drupal::configFactory()->getEditable('social_swiftmail.settings'); if ($swiftmail->get('remove_open_social_branding') !== TRUE) { $swiftmail->set('remove_open_social_branding', TRUE)->save();` (`localnodes_platform.install:766-771`, [VERIFIED]), and the platform install calls it (`:28`), so the object exists by the time the recipe runs on a fresh install (A10). Its schema omits `template_frequencies`; runtime saves do not check schema, and the platform's own tests set `$strictConfigSchema = FALSE`.

## Findings by question

### F1 (Q1, D-02): recipes at the install step
- `drush recipe` is core's command registered through drush [VERIFIED: `SC/vendor/drush/drush/src/Runtime/ServiceManager.php:359-363`]; it boots its own `DrupalKernel` on `sites/default` (`BootableCommandTrait.php`) and applies `toBatchOperations`. It works on a fresh `social` site with drush 13 [CITED: STOCK-CHECK.md row 56, test recipe with `book` and a slogan].
- Order in a recipe: required recipes, then `install` modules, then recipe config and actions, then content (`RecipeRunner.php:34-39`).
- Module install in a recipe is syncing mode (defect above). Already-enabled modules are a no-op (`ModuleInstaller.php:143`).
- Whether the call can sit at line 367: it can run there only as the second step, after a normal enable. In place of it, it cannot (F1). Run the helper after line 367 and before `drush cr` (line 386).
- Recipe location: repo root `recipes/`, copied by a new Dockerfile line (above).
- `drush recipe` exits non-zero by rethrowing after a rollback attempt (`RecipeCommand.php:128-137`); with `set -e` the install stops and the trap sends the fixed code.
- The test harness can apply a recipe in a Functional test with core's `RecipeTestTrait::applyRecipe()` (spawns `core/scripts/drupal recipe`).
- The existing tests that name entrypoint lines: `install-resume.test.sh` (stub at ~150-195, `order()` at 388, `10c` failure at 739); `StaysOffTest::testEntrypointNeverEnablesThem` scans every drush `en` line for the nine OFF_MODULES (`tests/src/Unit/StaysOffTest.php:~70-95`). A `drush en $mods` line passes the scan but is blind to module names in a variable, so extend that test to scan `recipes/*/recipe.yml` `install:` lists too.

### F2 (D-11): practice-fund recipe
`localnodes_web3` depends on `siwe_login`, `siwe_login_waap`, `safe_smart_accounts`, `safe_governance`, `safe_governance_group`, `gas_sponsor`, `group_treasury`, `social_group_treasury` (`localnodes_web3.info.yml`). Its `config/install` holds `safe_smart_accounts.network.ethereum_sepolia.yml` and `base_sepolia` (config entities, skipped in syncing mode), and `config/optional` holds an `ultimate_cron.job` (skipped). `localnodes_web3_install()` grants a permission and sets four settings that assume the modules' own config exists (`localnodes_web3.install:60-70,162-215`). A syncing-mode install would leave the money stack without its networks, and `drush localnodes-web3:check` requires "the Ethereum Sepolia network on" (`entrypoint.sh` comment, `web3_ready_check`). So the practice recipe uses the same helper: `install: [localnodes_web3]`, no actions for now; the helper does the normal `drush en localnodes_web3 -y` that line 400 does today. The recipe lives in top-level `recipes/`, so no file in any money module changes (D-12 holds). The redeploy branch (line 611) is untouched. [VERIFIED: file reads above]

### F3 (Q3, D-07..D-09): seed hook
- Hook: `hook_group_insert` fires after `Group::postSave` has added the creator as a member (`SC/.../Group.php:359-373`, then `EntityStorageBase::doPostSave` calls `postSave` before `invokeHook('insert')`, `EntityStorageBase.php:563-564`). Fires once per group lifetime; a re-save is `update`.
- Relationship plugin id: `group_node:topic` [VERIFIED: `OrganizerCommands.php:881-882`]; API `addRelationship`, `getRelationshipsByEntity` [VERIFIED: `Group.php:144,161`].
- Demo content: `social-demo:add`'s group plugin calls `$entity->save()` (`SC/.../social_demo/src/DemoGroup.php:73-74`) and adds members afterwards, so the hook fires and the welcome's author is the group's owner. It skips entities whose UUID exists, so a demo reload does not re-fire the hook.
- Organiser's first group: `localnodes:organizer-setup` / `organizer-welcome` create groups after the recipe step (`entrypoint.sh:473,484`), so those get welcomes too.
- Visibility: no single "group default" exists. The stock form uses the site default `entity_access_by_field.settings:default_visibility` (`community`, `SC/.../entity_access_by_field/config/install/entity_access_by_field.settings.yml:2`) and disables options a group does not allow (`social_group.module:1332-1360`). Rule: wanted = site default; options = `social_group_get_allowed_visibility_options_per_group_type('flexible_group', NULL, $node, $group)` filtered to TRUE; call `FlexibleGroupContentVisibilityUpdate::calculateVisibility($current_visibility, array $new_options)` (`public static`, [VERIFIED: `SC/html/profiles/contrib/social/modules/social_features/social_group/modules/social_group_flexible_group/src/FlexibleGroupContentVisibilityUpdate.php:214`]) with `$new_options` shaped as a list of `['value' => <option>]` rows (the body reads `reset($new_options)['value']` and `array_column($new_options, 'value')`, lines 214-262), built from the TRUE entries of the allowed-options array. `social_group_get_allowed_visibility_options_per_group_type($group_type_id, ?AccountInterface $account = NULL, $entity = NULL, $group = NULL)` returns `['public'=>bool,'community'=>bool,'group'=>bool]`, read from the group's `field_group_allowed_visibility` when it has one, then passed through the alter hook `social_group_allowed_visibilities` (`social_group.module:2044-2095`, [VERIFIED]). `calculateVisibility('community', [group only])` returns `group` (case `community`: `$visibility = 'public'; if (in_array('group', $option_values)) { $visibility = 'group'; }`). `field_content_visibility` is the topic field name the repo already sets, with value `community`: [VERIFIED: `OrganizerCommands.php:871`, quote: `'field_content_visibility' => 'community',`]. Body format `plain_text`: [VERIFIED: `OrganizerCommands.php:797`, quote: `'format' => 'plain_text'`; `TemplateApplicationManager.php:74`, quote: `protected const STARTER_FORMAT = 'plain_text';`]. A members-only group allows only `group`, so the welcome stays inside it. Set it explicitly: a programmatic save skips the form's checks, and an unset value would leak.
- Topic body is required (`field.field.node.topic.body.yml:15`), topic type is required (stock terms `Blog` and `News` exist, `social_topic.install:107,119`; `localnodes:topic-types` only adds terms, `OrganizerCommands.php:493-540`).
- Existing-site leg: the seed module is not enabled on a site moved to the new image; its pages still serve. New groups there get no welcome (D-03).

### F4 (D-05): the four modules
Dependencies: `social_event_an_enroll` needs `social_editor`, `social_event_managers`; `social_event_max_enroll` needs `social_event`; `social_event_enrolments_export` needs `social_event`, `social_user_export` (which needs `csv_serialization`, `hux`, `profile`, `views_bulk_operations`); `social_content_report` needs `config_modify`, `flag`, `message`, `activity_logger`, `dynamic_entity_reference` and others (info files under `SC/profiles/contrib/social/modules/social_features/`). All four ship `config/install` entities (fields, flags, views, a vocabulary) and two ship `config/optional`; `social_content_report` also ships `config/modify` (`social_content_report.*_taxonomy_permissions.yml`, a views action). `social_event_addtocal` stays: it is a platform dependency (`localnodes_platform.info.yml`) and `_localnodes_platform_configure_event_calendar()` sets it (`OpenSocialFeaturesTest::testCalendarInstallDefault`). Private messages: nothing in the recipe lists them; `MessagesOffByDefaultTest` is the guard. Platform's `localnodes_platform_modules_installed()` re-runs `NoticeMailTemplates::configure()` (neutral mail text for `content_reported`, `user_was_enrolled_to_event`, ...) and `_localnodes_platform_protect_private_groups()` after any module install (`localnodes_platform.module:899-906`), so modules enabled after the platform still get neutral notices and the site-role protection.

### F5 (Q2, D-05 / criterion 6): email default
- Config: `social_swiftmail.settings`, key `template_frequencies`, a map of message-template id to `immediately|daily|weekly|none` (`SettingsForm.php` `submitForm`: `$config->set('template_frequencies.' . $template, ...)`). Frequency plugin ids are the constants `FREQUENCY_DAILY = 'daily'`, `FREQUENCY_IMMEDIATELY = 'immediately'`, `FREQUENCY_NONE = 'none'`, `FREQUENCY_WEEKLY = 'weekly'` (`activity_send_email.module:22-25`).
- Used at send time: for members with no saved row the worker does `$parameters['frequency'] = $template_frequencies[$message_template_id] ?? FREQUENCY_IMMEDIATELY;` in both `ActivitySendEmailWorker.php` (~line 243) and `ActivitySendEmailJobType.php` (~line 264); the member form's default does the same (`activity_send_email.module:196`). Per-member rows live in `user_activity_send` and are written only when a member saves their own form (`SendActivityDestinationBase::setSendUserSettings`). So the site default governs exactly the members who have not chosen: "member choices remain their own" holds.
- Our site already sends `daily` and `weekly` through `NoticeDeferredFrequency` (`localnodes_platform.module:1002-1013`).
- Template ids the member form lists on a meetup site. The stock twelve are listed by `_activity_send_email_default_template_items()` [VERIFIED: `SC/.../activity_send/modules/activity_send_email/activity_send_email.module:326-345`, quotes]: `create_post_profile`, `create_mention_post`, `create_mention_comment`, `create_comment_reply_mention`, `create_comment_reply`, `create_comment_post_profile`, `create_like_node_or_post`; `create_comment_author_node_post`, `join_to_group`, `request_event_enrollment`; `create_comment_following_node`, `create_content_in_joined_group`. Alter hooks add, each only when its message template exists: `request_to_join_a_group` and `approve_request_join_group` (`social_group_request.module:174-179`), `background_process_finished` (`social_queue_storage.module:27-30`), `content_reported` (`social_content_report.module:160-161`, shown only to people with `view inappropriate reports`), and `activity_on_events_im_organizing` and `user_was_enrolled_to_event` (`social_event.module:1093-1100`) [VERIFIED: all quoted by id from those lines]. That is 12 + 6 = 18 ids; whether the private-message and tag-following ids are present depends on modules that are off here (`social_private_message.module:389` also has an alter hook; not read further).
- Templates that send email but may not be on the member form (members cannot change them): `event_request_approved`, `member_added_by_event_organiser` and `create_like_node_or_post_10302` [ASSUMED: found by an `activity_destinations` read of `message.template.*.yml` earlier in this research, not re-opened for the verbatim rule; A8]. These follow the site default too; see Open Question 3.
- Guard: a test on a recipe-built site lists every email-destination template, asserts each form-listed id is `daily`, and fails on any email-destination id that is in neither "daily" nor an explicit "stays immediate" list, so a later module cannot slip in unclassified.

### F6 (Q5): tests and the fresh-install check
- PHPUnit runs through `scripts/run-phpunit.sh` (DDEV sidecar for Kernel, web container for Functional; `PHPUNIT_MODE=web` auto-picked for `Functional` paths). Groups used: `@group localnodes_platform`, `@group phase22_functional`.
- Functional pattern for "fresh install" assertions: `$profile = 'social'`, install platform with `module_installer->install(['localnodes_platform'])`, `rebuildAll()` (`MessagesOffByDefaultTest`, `ProfileEmailPrivacyTest`, `ExportOffByDefaultTest`). A recipe-site test adds core's `RecipeTestTrait::applyRecipe()` after the same setUp, or calls the same two steps in PHP.
- Bash: `bash scripts/ops/tests/install-resume.test.sh` (entrypoint under stubs, no Docker), `provision-workflow.test.sh`, `install-config.test.sh`, `no-tracked-contrib.test.sh`.
- Fresh-site walk: `tests/walk/local.sh <commit> <cut name>` builds the image and walks it; `tests/walk/existing.sh <cut before> <cut> <cut name>` installs the earlier cut and starts it on the new one, reads the module list back and fails if a module requires one that is off (`tests/walk/README.md`). A cut's `tests/walk/cuts/<cut>.pages` lists the pages; the welcome topic page and the new stock screens (event sign-up, report) belong there.
- Search (criterion 7): the welcome topic is itself searchable once indexed: a `/search/content` query for a word in its title returns it. Platform sets `index_directly` for the Solr indexes (`_localnodes_platform_index_solr_directly`), so it indexes at request end; demo loads defer indexing to the worker.

### F7 (U14, SETUP-04): the demo default
- The `web3` input is `type: choice`, `options: [off, practice]`, `default: 'off'` (`provision-instance.yml:88-95`); its description says "The sign-up app leaves it out until pilots turn it on" (`:89`). A sign-up run that omits it takes the default. So `default: practice` would silently turn practice funds on for every sign-up site that omits the input, against U14 ("Sign-up sites keep their own choice unchanged"). [VERIFIED: file read; what the sign-up app sends today is in another repo: A3 [ASSUMED]]
- A demo-only default needs a third state to tell "omitted" from "off", resolved in the workflow: e.g. option `auto` (default) meaning `practice` when `provision_id` is empty (a manual demo run) and `off` otherwise. Where: the input block (`:88-95`); the two `env: WEB3_INPUT: ${{ inputs.web3 }}` lines at `:126` (Validate inputs) and `:484` (Configure environment variables), whose value every later `WEB3_INPUT` read uses (`:191`, `:908`, `:981`, `:997`, `:1139`, `:1191`); and the Validate step's allowed-value `case` (`:191-197`). That edit changes when the key and token step runs (`turn_on_practice_funds`, `check_secret SPONSOR_RELAYER_*`), which is more than "the input's default value", i.e. inside what D-11/D-12 hold back.
- Tests pin it: `provision-workflow.test.sh:199-200` (input set), `:606` (both steps take the input through env), `:607` (`choice`, `[off, practice]`, default `off`). A change edits these and adds demo-run and sign-up-run cases (a manual demo run writes the key and token; a sign-up run omitting the input still writes `WEB3_ENABLED=false` and `FEE_WALLET_SCALE=0` only).
- **D-12's gate is now on LANDED.md.** `/home/dev/Code/localnodes/lead-handoff/LANDED.md` line 8 reads "2026-11-28 21:58 LANDED: one read-only architecture pass over the four money modules as published (accounts alpha12, fund alpha10, voting alpha5, fee service alpha1) ... Where: .planning/research/MONEY-MODULES-ARCHITECTURE-1128.md, hub main bfea34b7e" [VERIFIED: file read this session]. D-12 said the gate was "not on LANDED.md yet", so its stated reason no longer holds. Whether the boundary lifts is the laptop lead's call, not this research's: the same file's line 10 PARKS the accounts fix after two Codex "Not ready" rounds, and line 8 names a P1 seam (a held vote marked carried out by another vote's send). Until he rules, treat D-12 as still binding.
- The money pass (`bfea34b7e`, `.planning/research/MONEY-MODULES-ARCHITECTURE-1128.md`) read the four published module releases only; it says nothing about the provisioning workflow or its secret steps. So the roadmap's "waits for the read-only money pass" is met in name, but nothing was read about this workflow. Plan it as its own unit and do not fold it into the recipe plan; CLAUDE.md says a diff that moves money or publishes a release stays to what its plan says and does not name a review gate, so who reviews it is the laptop lead's call (memory: the review gate is Codex or Gemini, never a Claude reviewer). Practice funds on a manual demo also run the entrypoint's practice path (`web3_ready_check` runs only for sign-up runs, `entrypoint.sh` header: "Manual runs and demos are not checked").

### F8: permissions and walk
See Pitfall 7. `social_event_an_enroll` also grants `manage all enrollments` to `contentmanager` and `sitemanager` in its install.

### F9 (Q4, D-14): pressure features
Source read of Open Social 13.1.0 and our tree. **This deviates from D-14, which asked for a read of a running stock site** (nothing was started here, by the research limits); it is logged as A9 and the running-site read is part of probe task 1:
- No block plugin, view or module in the profile matches leaderboard, streak, gamif, userpoints, "most active", "top members" or "top contributors" (a grep of `SC/html/profiles/contrib/social` for those terms returned no file). `composer.lock` has no package named badge, points, gamification, leaderboard, streak, reward, rank, achievement or reputation (a grep of package names returned no line except two person names).
- Block plugin ids in the profile (annotation `id =`): `group_statistic_block`, `profile_statistic_block` (totals), `social_event_invite_block`, `event_requests_notification`, `membership_requests_notification`, and the course set (`course_*`, `course_statistics_hero_block`, off with `social_course`). None ranks or runs a streak.
- Placed in `socialblue` by default: `socialblue_views_block__newest_users_block_newest_users` (region `complementary_bottom`, paths `/stream`, `/explore`) and `socialblue_views_block__group_members_block_newest_members` (`/group/*/stream`, `/group/*/about`). Both sort by creation date descending (`views.view.newest_users.yml` sorts: `created ... order: DESC`), a recency list, not a ranking by activity. `socialblue_group_statistic_block` and `socialblue_profile_statistic_block` show totals.
- So the meetup recipe has nothing to unplace; SETUP-05 is a guard. Guard content: (a) module list: fail if any of a named list is enabled. Every name is [ASSUMED] (none found in this codebase or its lock file; contrib names from training, including `social_course_statistics`): `userpoints`, `gamify`, `badges`, `achievements`, `leaderboard`, `social_course_statistics`. Check names are real only if added; the guard's strength is the second check: (b) fail if any placed `block.block.*` or `views.view.*` display uses a sort by an activity or count field, and fail if a block plugin id is outside an allow-list read from the recipe-built site. (c) A text scan of rendered home, group, event and profile pages for the D-15 phrases. Prove it fires by enabling one module or placing one block in a scratch copy and watching the named test fail (skill: guard-test-proves-it-fires).

## State of the Art

| Old Approach | Current Approach | When Changed | Impact |
|--------------|------------------|--------------|--------|
| `drush en` + update hooks | Recipes (core 10.3+) | 2024 | Fine for config actions; module install via recipes is still "experimental" API (`@internal`, `RecipeRunner.php` doc) |

**Deprecated/outdated:** nothing in this stack. Core marks `RecipeRunner` `@internal` and "experimental"; keep our use to the `drush recipe` command, not the class.

## Assumptions Log

| # | Claim | Section | Risk if Wrong |
|---|-------|---------|---------------|
| A1 | D-02 is amended: the recipe is applied after `drush en localnodes_platform`, not in its place, and recipe `install:` lists are enabled by `drush en` first. Based on source reading only; no site was run | Summary, F1 | If a probe shows syncing-mode install works, the extra step is harmless. If it fails and this is wrong, the half-installed site fails silently. **Needs confirmation from the laptop lead; first plan task is a throwaway-site probe** |
| A2 | D-11 is amended the same way (`drush en localnodes_web3` still runs, inside the helper) | F2 | Same as A1; the practice recipe has no actions yet, so its only value is the module list |
| A3 | The sign-up app omits the `web3` input today (so a default flip changes sign-up sites). Source: workflow description line 89 and `23.1-07-PLAN.md:269` ("Sign-up main (3e923d3, 2026-11-12) sends no web3 input"); the app is in another repo | F7 | If it now sends `off` explicitly, a default flip would be safe, but nothing in this repo proves it |
| A4 | Daily default applies to the 18 member-visible ids only; the three ids members cannot change stay as stock (immediate) | F5 | Owner may want every kind daily (confirmation notices delayed), or confirmations immediate |
| A5 | The pressure-module names in the guard (`userpoints`, `gamify`, `badges`, `achievements`, `leaderboard`) are training-memory contrib names, not verified to exist | F9 | The list may name nothing real; the block and sort check carries the guard |
| A6 | `social_queue_storage` is enabled on a stock install (so `background_process_finished` is on the form) | F5 | An extra key in `template_frequencies` is harmless |
| A7 | A new small module for the seed is preferred over `localnodes_group_setup` | F3, Alternatives | Discretion item; either works; the cost of group_setup is existing group-topic counts in its tests |
| A8 | `event_request_approved`, `member_added_by_event_organiser` and `create_like_node_or_post_10302` send email and are not on the member form | F5 | The daily map may miss or over-include an id; the probe's read of the stored form settles it |
| A9 | D-14's running-site read is replaced here by a source grep (no site was started). Absence of a ranking or streak block in source is read from greps by name, which prove only the named terms | F9, D-14 | A stock block with an unexpected name could rank members; probe task 1 must open the stock home, group, event and profile pages signed in and read the block list |
| A10 | `social_swiftmail.settings` exists before the recipe runs (written by `social_swiftmail` install and `_localnodes_platform_configure_email()`) | F5 | If absent, `simpleConfigUpdate` throws and the install stops (safe, visible); the probe confirms |

## Open Questions

1. **Amend D-02 and D-11?** What we know: source shows syncing-mode install skips entities, optional config and `config_modify`. Unclear: nobody has run the recipe path with these modules. Recommendation: confirm A1/A2, then plan task 1 is a throwaway-site probe on a Docker site (not run in this research): apply the meetup recipe both ways (recipe-only, and enable then recipe); read `taxonomy.vocabulary.report_reasons`, its three terms, and `config_modify.applied`; read the stored `social_swiftmail.settings` and the member email form (which two of the 21 kinds are not on Immediately, A8, F5); and open the stock home, group, event and profile pages signed in, listing every placed block, to settle D-14's running-site read (A9).
2. **The organiser's first group gets two welcome-like topics** (sign-up's unpublished `Draft: welcome post` and the seeded one). Recommendation: keep the draft (it is the organiser's own text, off-boundary); give the seed a clearly different title.
3. **Daily for kinds members cannot change** (`event_request_approved`, `member_added_by_event_organiser`, `create_like_node_or_post_10302`) and for the organiser alerts that are on the form (`content_reported`, `request_event_enrollment`, `activity_on_events_im_organizing`, `user_was_enrolled_to_event`). Recommendation: daily only for kinds a member can see and change; confirm with the owner. Note EVENT-03 (Phase 63) edits the confirmation mail.
4. **`social_user_export` on from Phase 60** as a dependency of the enrolment export. Accept or add a permission decision (Phase 63's export column work).
5. **U14 workflow change**: approve a third option (`auto`) and who reviews it; name the review gate.

## Environment Availability

| Dependency | Required By | Available | Version | Fallback |
|------------|------------|-----------|---------|----------|
| docker, ddev | Walks, Functional tests | present (`command -v`), not run here | n/a | Executor runs them; research was read-only |
| php | Unit tests, YAML checks | yes | 8.3.6 | n/a |
| jq, node | `provision-workflow.test.sh` | yes | n/a | n/a |
| ruby | `install-config.test.sh` | not found by `command -v ruby` | n/a | Skip that script or install |
| Solr, MariaDB, Qdrant | Fresh-site check | not probed (no site started) | n/a | Walk compose starts them |

**Missing dependencies with no fallback:** none for planning. Execution needs the Docker/DDEV host.

## Validation Architecture

### Test Framework
| Property | Value |
|----------|-------|
| Framework | PHPUnit (core 10.6.21 bundle), bash scripts under `scripts/ops/tests/` |
| Config file | `html/core/phpunit.xml(.dist)` via `scripts/run-phpunit.sh` |
| Quick run command | `bash scripts/ops/tests/install-resume.test.sh` ; `scripts/run-phpunit.sh --filter <Class> html/modules/custom/<module>` |
| Full suite command | `scripts/run-phpunit.sh --group localnodes_platform html/modules/custom/localnodes_platform` plus the bash tests; `tests/walk/local.sh` and `existing.sh` for the walk |

### Phase Requirements to Test Map
| Req ID | Behavior | Test Type | Automated Command | File Exists? |
|--------|----------|-----------|-------------------|-------------|
| SETUP-01 | Four modules on after the recipe path; config entities, terms, `config_modify` applied | Functional (recipe site) | `scripts/run-phpunit.sh --filter MeetupRecipeSiteTest ...` | Wave 0 |
| SETUP-01 | Entrypoint runs enable, read-back, recipe once, marker; resume skips | bash | `bash scripts/ops/tests/install-resume.test.sh` | exists, extend |
| SETUP-01 | `social_profile_show_email` still FALSE on a recipe site | Functional | extend `ProfileEmailPrivacyTest` setUp with the recipe step | exists, extend |
| SETUP-01 | Every member-visible template is `daily`; unclassified email template fails | Kernel/Functional | new `DailyEmailDefaultTest` | Wave 0 |
| SETUP-01 | New permissions classified with meetup modules on | Functional | extend `AdministratorAllowListInstallTest` | exists, extend |
| SETUP-02 | One welcome per new group (form, code, demo); not recreated after delete; members-only stays in group | Kernel | `scripts/run-phpunit.sh --filter WelcomeSeedTest html/modules/custom/localnodes_group_seeds` | Wave 0 |
| SETUP-04 | Practice helper path calls `drush en localnodes_web3` inside the helper; redeploy line unchanged | bash | `install-resume.test.sh` | exists, extend |
| SETUP-04 | Funds-off site offers no funds (D-13) | walk | `tests/walk/local.sh` | pages file Wave 0 |
| SETUP-04 | Demo run defaults practice; sign-up run unchanged | bash | `bash scripts/ops/tests/provision-workflow.test.sh` | exists, edit lines 199-200, 606-607 |
| SETUP-05 | No pressure module, no ranking block/sort; phrases absent | Unit/Functional | new `PressureOffTest`; extend `StaysOffTest` to scan `recipes/*/recipe.yml` | Wave 0 |
| Criterion 7 | Search answers a welcome-title query | walk | `tests/walk/local.sh` page list | Wave 0 |

### Sampling Rate
- **Per task commit:** the bash test for the touched script plus the touched Kernel test.
- **Per wave merge:** `install-resume.test.sh`, `provision-workflow.test.sh`, the new and extended PHPUnit classes.
- **Phase gate:** full suite, then `tests/walk/local.sh` (fresh) and `tests/walk/existing.sh <before> <cut>` (existing-site leg), per CLAUDE.md.

### Wave 0 Gaps
- [ ] `MeetupRecipeSiteTest` (Functional): setUp as `MessagesOffByDefaultTest` plus recipe step; asserts four modules on, `report_reasons` terms, `config_modify` files applied, daily map, email default FALSE, messages off.
- [ ] `WelcomeSeedTest` (Kernel, `GroupAccessKernelTestBase`): seeds on form-like and code creation, once, not after delete, visibility.
- [ ] `PressureOffTest` and its planted-violation proof (enable one item, show it fails).
- [ ] `DailyEmailDefaultTest`.
- [ ] A `recipe)` stub and new `php:eval` cases in `install-resume.test.sh`.
- [ ] Walk pages file `tests/walk/cuts/<cut>.pages` for the welcome topic, an event, a report form.

## Security Domain

`security_enforcement` is absent from `.planning/workstreams/v5/config.json`, so it is enabled.

### Applicable ASVS Categories

| ASVS Category | Applies | Standard Control |
|---------------|---------|-----------------|
| V2 Authentication | no (no sign-in change) | n/a |
| V3 Session Management | no | n/a |
| V4 Access Control | yes | Welcome visibility from the group's allowed options (members-only stays `group`); new permissions classified in `AdministratorPermissions`; site-manager access to reports |
| V5 Input Validation | yes | Module list from `recipe.yml` validated `^[a-z0-9_ ]*$` before word-splitting into `drush en`; recipe path is a fixed constant under `/var/www/html/recipes` |
| V6 Cryptography | no (no keys touched; U14 touches key steps, handled as its own gated plan) | n/a |
| V8 Data protection | yes | `social_profile_show_email` stays FALSE; `social_user_export` exposure named; notices stay neutral through `NoticeMailTemplates` |

### Known Threat Patterns

| Pattern | STRIDE | Standard Mitigation |
|---------|--------|---------------------|
| A leaked members-only welcome (visibility left at site default) | Information disclosure | Set `field_content_visibility` explicitly from the allowed options; Kernel test with a members-only group |
| Shell injection through a module name | Tampering | Validate the list; names come from a repo file, not input |
| Half-installed money stack reporting success | Tampering/Repudiation | Two-step install; read config entities back; keep `web3_ready_check` |
| Practice funds silently on for sign-up sites (default flip) | Elevation/Financial | Third option resolved by run type; tests at `provision-workflow.test.sh:607` updated |
| Embedding call failure aborting organiser setup | Denial of service | `LOCALNODES_DEFER_INDEXING=1` on `organizer-setup` / `organizer-welcome` |

## Project Constraints (from CLAUDE.md)
- Config comes from `config/install`, `config/optional` and `hook_install`; no `hook_update_N`, no `drush config:set` in the entrypoint, no `config:import`, no `config/sync` export. Recipes are the new place for settings, applied once.
- The entrypoint does infrastructure only: readiness checks, `site:install`, module enablement, demo load, permissions, indexing. A recipe step counts as module enablement.
- "A tool's success line is not proof": read the module list back; an upgrade-only change is proven on an existing site moved to the new image; the walk has that leg.
- Fresh install: `site:install social` then `drush en localnodes_platform` then `drush cr`; redeploy: `updatedb` and `cr` only.
- Web3: `WEB3_ENABLED` default off; practice provisioning rules for key, token, `FEE_WALLET_SCALE`; no secret name is replaced or deleted by a workflow.
- Our code (`html/modules/custom`, `docker/`, `scripts/`) may be fixed when found; a diff that moves money or publishes a release stays to its plan. Other people's code only through `patches/` with a matching `patches/issues/` draft.
- Memory rules that bind this phase: plain words for visitors (welcome text, no chain words); config arrives by fresh deploy with no workarounds; word scan before every tag request; GSD runs through its commands.

## Sources

### Primary (HIGH confidence, source files read this session)
- `SC/html/core/lib/Drupal/Core/Recipe/{RecipeRunner,Recipe,RecipeConfigurator,ConfigConfigurator,RecipeConfigInstaller,RecipeCommand,RecipeOverrideConfigStorage,InstallConfigurator}.php`
- `SC/html/core/lib/Drupal/Core/Config/{ConfigInstaller.php,Action/Plugin/ConfigAction/SimpleConfigUpdate.php}`, `Extension/ModuleInstaller.php`, `Command/BootableCommandTrait.php`, `Entity/EntityStorageBase.php`
- `SC/vendor/drush/drush/src/Runtime/ServiceManager.php`, `Commands/core/SiteInstallCommands.php`
- `SC/html/modules/contrib/{group,config_modify}`; Open Social modules under `SC/html/profiles/contrib/social/modules/` (`social_swiftmail`, `activity_send/*/activity_send_email`, `social_content_report`, `social_event_*`, `social_user_export`, `social_group`, `social_group_flexible_group`, `social_topic`, `social_demo`)
- This worktree: `docker/entrypoint.sh`, `docker/Dockerfile`, `.dockerignore`, `composer.json`, `composer.lock`, `localnodes_platform` (`.install`, `.module`, `info`, tests), `localnodes_group_setup`, `localnodes_web3` (`info`, `.install`, `config/`), `.github/workflows/provision-instance.yml`, `scripts/ops/tests/*.sh`, `tests/walk/README.md`, `CLAUDE.md`, 60-CONTEXT.md, REQUIREMENTS.md, ROADMAP.md, sol-output.md, MONEY-MODULES-ARCHITECTURE-1128.md, STOCK-CHECK.md rows 2, 17, 18, 33, 53, 56, 57, 60, 64

### Secondary (MEDIUM)
- STOCK-CHECK.md (a stock site run on 2026-11-28) for row 56 (recipe applied on a stock site) and row 53 (19 of 21 notices on Immediately).

### Tertiary (LOW)
- Pressure-module names in the guard (A5); what the sign-up app sends (A3).

## Metadata

**Confidence breakdown:**
- Standard stack: HIGH, all in the repo or locked.
- Architecture (recipe mechanism): MEDIUM-HIGH, core source read in full for the path used; not run.
- Pitfalls: MEDIUM-HIGH for those quoted from source; U14 effect on sign-up sites depends on A3.

**Research date:** 2026-11-28
**Valid until:** until core, Open Social or Group is bumped (about 30 days; the 14.0 upgrade is a separate issue)
