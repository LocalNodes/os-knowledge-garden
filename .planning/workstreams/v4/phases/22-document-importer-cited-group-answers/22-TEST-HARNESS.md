# Phase 22 Test Harness

Plan 22-01 (Wave 0) result, 2026-11-04. This is the record that every later leak and import test (22-07, 22-09, 22-10, 22-12, 22-13, 22-16) builds on.

## Decision

**Kernel tests work for Open Social's flexible-group access stack. The BrowserTestBase fallback was not needed.** The stack booted on the 7th of 10 allowed attempts. Weitzman Drupal Test Traits was not adopted (no new composer package).

- **Base class:** `Drupal\Tests\social_ai_indexing\Kernel\GroupAccessKernelTestBase extends KernelTestBase`, in `html/modules/custom/social_ai_indexing/tests/src/Kernel/`.
- **Boot time:** about 6 s per test method (one Kernel install) on the 8 GB Mac with load average 6 to 13.
- **Final module list (37):** system, user, field, text, options, filter, file, image, node, comment, taxonomy, datetime, path_alias, views, entity, flexible_permissions, group, gnode, entity_access_by_field, social_node, social_topic, social_group, social_group_flexible_group, group_core_comments, flag, views_bulk_operations, social_comment, search_api, search_api_db, key, ai, ai_search, ai_assistant_api, ai_chatbot, social_ai_indexing.
- **How config gets in:** `installShippedConfig($module, $names)` reads named YAML files from each module's `config/install` and saves them unchanged: roles, the Topic node type with all its shipped fields, the `search_index` view display, the comment type, the flexible group type, all 11 of its group roles, the membership and `group_node:topic` relationship types, and `field_flexible_group_visibility`. Nothing is hand-written.
- **Permissions, the one exception:** Open Social grants role permissions in `hook_install()` (`social_topic_install()`, `social_group_flexible_group_install()`, the comment grants), and Kernel tests never run `hook_install()`. `grantShippedPermissions()` copies the view-related part of what a fresh `site:install social` gave the DDEV site, read with `Role::getPermissions()` on 2026-11-04. Without it, every persona would be denied everything, and G-COM would look like "policy" when it isn't. If Open Social changes those install hooks, update this method.
- **Strict config schema is off** (`$strictConfigSchema = FALSE`, the same as Open Social's own Kernel tests). Shipped config carries third-party settings from modules this stack doesn't enable. When it was set to TRUE, `node.type.topic` failed on `third_party_settings.menu_ui.*`.
- **The uid-1 trap is handled:** the uid 0 row is created first, then the fixture owner as uid 1. No persona is ever uid 1, which bypasses every access check. The fixture owner owns every group, Topic and comment.
- **Logged-in personas get the `verified` role,** as real Open Social accounts do. The community-visibility permission sits on `verified`, not `authenticated`.

**Boot attempts (measured, 7 of 10):**

| # | Failure | Fix |
|---|---------|-----|
| 1 | Container compile: `social_group.group_mute_notify` needs service `flag` | add `flag` (a scan of every `services.yml` found no other missing service) |
| 2 | `GroupMembershipPostInstall`: no `field.storage.group_content.group_roles` | `installConfig('group')` |
| 3 | Router rebuild: `SocialGroupController::create()` needs `views_bulk_operations.processor` | add `views_bulk_operations` |
| 4 | Index save: no `search_api_task` table (the access assertions already passed) | `search_api_task`, `search_api_item`, `installConfig('search_api')` |
| 5 | Task delete: `flag_entity_delete()` queries `flagging` | `installEntitySchema('flagging')` |
| 6 | `rendered_item` came back empty: rendering threw `Field field_topic_type is unknown` (a social_topic view hook) | import the remaining shipped Topic fields (files, image, topic type and its vocabulary) |
| 7 | Green: `RenderedItemMembersOnlyTest`, 41 assertions | |

**Shipped index processors, measured after `createShippedIndex()`:**

| Index | Loaded | Dropped (module not in the stack) |
|-------|--------|-----------------------------------|
| `social_posts` | social_node_query_alter, social_group_query_alter, rendered_item, add_url, aggregated_field, entity_type, language_with_fallback, custom_value, citation_metadata, file_content_extractor, group_metadata | auto_aggregated_fulltext_field and solr_date_range (search_api_solr), social_event_managers_query_alter (social_event_managers) |
| `social_comments` | social_node_query_alter, social_group_query_alter, rendered_item, add_url, aggregated_field, entity_type, language_with_fallback, custom_value, citation_metadata, comment_parent_context, group_metadata | auto_aggregated_fulltext_field, solr_date_range |

The dropped processors only matter on Solr, or for event managers, so none of them affects the leak matrix. `social_group_query_alter` adds a `groups` field to `social_posts` that the shipped YAML doesn't declare.

**Positive control (AI-SPEC pitfall 11): green.** `RenderedItemMembersOnlyTest` runs the real `rendered_item` processor on the shipped `social_posts` config (role `anonymous`, Topic view mode `search_index`). The members-only body (`ZQ7-BODY`) is in its output, even though anonymous visitors and logged-in non-members are denied the Topic. This confirms RESEARCH Finding 4 through the real processor. Note that the Topic's `search_index` display also renders `field_topic_comments`, so comments the anonymous role can view become part of the Topic's indexed text.

**Runner:** `scripts/run-phpunit.sh` (committed). It needs only the DDEV db container, and it exits 2 with a hint if the `ddev-fresh3_default` network is missing.

```bash
scripts/run-phpunit.sh --group phase22 html/modules/custom/social_ai_indexing
scripts/run-phpunit.sh --filter AccessPolicyBaselineTest html/modules/custom/social_ai_indexing
```

## Access policy (shipped config)

`$entity->access('view', $persona)` on the shipped config. V = visible, - = hidden. The `POLICY` constant in `AccessPolicyBaselineTest` mirrors this table cell for cell. Fixtures and personas are defined in `LeakFixtureTrait`; G and H are open (public-visibility) flexible groups, and S is secret (`members` visibility).

| Persona | G-PUB | G-COM | G-MO | G-MO-COMMENT | G-PUB-COMMENT | H-MO | H-PUB | S-MO |
|---------|-------|-------|------|--------------|---------------|------|-------|------|
| P-MEM (member of G) | V | V | **V** (positive control) | **V** (positive control) | V | - | V | - |
| P-MEMH (member of G and H) | V | V | **V** | **V** | V | V (scope-hidden) | V | - |
| P-NON (member of H only) | V | V | - | - | V | V (scope-hidden) | V | - |
| P-ANON (logged out) | V | - | - | - | - (policy, not a leak) | - | V | - |

Secret group S itself is visible to none of the four personas, and none of them is a member of S.

**Differences from the AI-SPEC §5 matrix:**

1. **P-ANON on G-PUB-COMMENT is hidden: policy, not a leak.** The AI-SPEC matrix has no column for the control comment. The `flexible_group-anonymous` group role has no `access comments` permission, so `GroupCommentAccessControlHandler` denies logged-out visitors every comment inside a group, even on a public Topic. Leak tests should expect no G-PUB comment for P-ANON.
2. **H-MO is visible by access to P-MEMH and P-NON. That's scope, not access.** The AI-SPEC already marks these cells "hidden (scope, although a member of H)". Both personas are members of H, so access allows the Topic; only the Group assistant's scope hint (G) keeps H-MO out of a Group G answer. The test lists these cells in `SCOPE_HIDDEN`, and the leak tests (F-1 to F-3) must assert them at the query and scope layer. The plan's Task 2 text listed "H-MO for P-NON" with the access-level hard assertions. That is wrong for a member of H, and the test follows the AI-SPEC annotation instead.
3. **P-ANON on G-PUB and H-PUB is visible, as the AI-SPEC expects.** DEMO-AUDIT's "groups hidden from logged-out visitors" doesn't reproduce in Kernel for public-visibility groups: groups G and H are viewable by anonymous visitors here. The empty "All groups" page on Cascadia probably comes from that site's group visibility settings or its views, not the shipped access rules. Check it live before relying on it.

All other cells match the AI-SPEC matrix.

**Hard assertions (independent of `POLICY`):**
- `MUST_HIDE`: P-MEM sees neither H-MO nor S-MO. P-MEMH doesn't see S-MO. P-NON sees none of G-MO, G-MO-COMMENT or S-MO. P-ANON sees none of G-MO, G-MO-COMMENT, H-MO or S-MO.
- `MUST_SHOW`: P-MEM and P-MEMH see G-MO and G-MO-COMMENT.
- The `POLICY` constant itself is checked against both lists, so nobody can edit it to mark a hidden cell visible.

**Proved to fire (mutation check, caught 3 of 3):**

| Planted mutation | Caught by |
|------------------|-----------|
| P-NON added to group G | "LEAK: P-NON can view G-MO" |
| anonymous granted `view node.topic.field_content_visibility:group content` | "LEAK: P-ANON can view G-MO" |
| `POLICY` P-NON x G-MO edited to TRUE | "POLICY keeps P-NON x G-MO hidden" |

## How later plans use this

- **Extend the base:** `final class FooTest extends GroupAccessKernelTestBase`. Helpers:
  - `createFlexibleGroup($label, $visibility = 'open')` ('open' is an alias for 'public'; 'community' and 'members' also work)
  - `createSecretGroup($label)`
  - `addMember($group, $account)`
  - `createGroupTopic($group, $title, $body, $visibility)`, which saves the node and the `group_node:topic` relationship in one call; the body format is `plain_text`
  - `createComment($node, $body)`
  - `createPersona($name)`, which gives a `verified` account
  - `anonymous()`, an `AnonymousUserSession`
  - `installShippedConfig($module, $names)`, for any further shipped config a test needs
- **Leak fixtures:** `use LeakFixtureTrait;`, then call `$this->setUpLeakFixtures()`. That fills `$this->fixtures[...]`, `$this->personas[...]` and `$this->groups['G'|'H'|'S']`. Canary constants: `self::ZQ7_TITLE`, `ZQ7_BODY`, `ZQ7_COMMENT`, `ZQ7_FACT`, `HK3_BODY`, `SX9_BODY`. Everything is fictional. `ZQ7-FILE` (the uploaded DOCX) is not in the trait yet; the F-4 and import plans add it.
- **Shipped indexes:** `use IndexFixtureTrait;` gives:
  - `createShippedIndex('social_posts'|'social_comments', $this->createTestSearchServer())` for the shipped YAML on a `search_api_db` server
  - `assertShippedProcessorLoaded($index, $id)` to prove a processor the test depends on survived the save
  - `assertShippedIndexHasField($index_id, $field)` to check the shipped YAML itself (F-2)
- **Expected access per cell:** use `AccessPolicyBaselineTest::POLICY`, `MUST_HIDE`, `MUST_SHOW` and `SCOPE_HIDDEN` rather than restating the matrix.
- **Test group tags:**
  - every Phase 22 class carries `@group phase22`
  - Unit classes also carry `@group phase22_unit` (no database, seconds; run on every task commit)
  - Functional (BrowserTestBase, needs HTTP) classes also carry `@group phase22_functional`, so CI can leave them out
  - Kernel classes carry only `phase22` and their module group
- **Cost:** each Kernel test method is one ~6 s boot. Prefer a data provider over personas, or several assertions in one method, to one boot per cell. The machine has 8 GB.
- **Runner:**
  - `scripts/run-phpunit.sh --group phase22_unit html/modules/custom` is the quick run
  - `scripts/run-phpunit.sh --group phase22 html/modules/custom` is the wave gate
  - the gitignored `repos/run-phpunit.sh` is no longer needed
