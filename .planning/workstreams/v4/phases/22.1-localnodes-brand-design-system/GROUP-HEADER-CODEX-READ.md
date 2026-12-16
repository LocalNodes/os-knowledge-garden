Reviewed `main...22.1-group-header` at `462eb18a`, excluding `.planning/` and PNGs. No files changed.

**1. MEDIUM — Route access cache contexts are deliberately discarded**

File: `html/modules/custom/localnodes_platform/src/GroupHeader.php:141`; related test: `tests/src/Kernel/GroupHeaderTest.php:160`.

The builder collects each route’s access metadata, then removes `user` and `session`. Permission hashes cannot represent every user-specific access decision. The test explicitly requires this removal, so it protects the faulty assumption.

Concrete failing scenario: a route access checker allows member A and denies member B, returning the `user` context. Both members have identical site and group permissions. A warms the header cache; B receives A’s button, which leads to a denied page.

This scenario requires a user-specific checker; I could not confirm one in the installed default stack. Drupal documents `user` and permission contexts as distinct cache variations. [Cache contexts](https://www.drupal.org/docs/develop/drupal-apis/cache-api/cache-contexts), checked 2026-11-13.

Proposed patch:

```diff
diff --git a/html/modules/custom/localnodes_platform/src/GroupHeader.php b/html/modules/custom/localnodes_platform/src/GroupHeader.php
--- a/html/modules/custom/localnodes_platform/src/GroupHeader.php
+++ b/html/modules/custom/localnodes_platform/src/GroupHeader.php
@@
-    // The pages' own checks may vary by the person (ginvite's checks the
-    // current user and names no context); the permission contexts above
-    // already cover what they read, so the header is not made per-user.
-    $build['#cache']['contexts'] = array_values(array_diff($build['#cache']['contexts'], ['user', 'session']));
     return $build;
```

Replace the test’s `assertNotContains('user', ...)` and `assertNotContains('session', ...)` assertions with a test that supplies a route access result containing those contexts and verifies they survive.

**2. MEDIUM — Description access checks omit entity access and lose cache metadata**

Files: `html/modules/custom/localnodes_platform/src/GroupHeader.php:69` and `html/modules/custom/localnodes_platform/localnodes_platform.module:508`.

`summary()` checks field access without checking group view access. It also converts field access to a boolean, discarding its contexts, tags and max-age. The caller substitutes `user.permissions` and group tags.

Concrete failing scenario: a description field access handler allows A but denies B using `user` cache variation. A and B have identical group and site permissions. A warms the hero cache; B receives A’s description. Similarly, rendering a secret group’s hero directly can expose its summary despite denied entity access.

An in-memory probe confirmed that the actual `summary()` method returns description text when entity access denies and field access allows. **HTTP reachability on the default installation remains UNVERIFIED.**

Proposed patch:

```diff
diff --git a/html/modules/custom/localnodes_platform/src/GroupHeader.php b/html/modules/custom/localnodes_platform/src/GroupHeader.php
--- a/html/modules/custom/localnodes_platform/src/GroupHeader.php
+++ b/html/modules/custom/localnodes_platform/src/GroupHeader.php
@@
-  public function summary(GroupInterface $group, AccountInterface $account): string {
+  public function summary(GroupInterface $group, AccountInterface $account, ?CacheableMetadata $cache = NULL): string {
+    $cache ??= new CacheableMetadata();
+    $cache->addCacheableDependency($group);
+    $access = $group->access('view', $account, TRUE);
+    $cache->addCacheableDependency($access);
+    if (!$access->isAllowed()) {
+      return '';
+    }
     if (!$group->hasField('field_group_description') || $group->get('field_group_description')->isEmpty()) {
       return '';
     }
-    if (!$group->get('field_group_description')->access('view', $account)) {
+    $access = $group->get('field_group_description')->access('view', $account, TRUE);
+    $cache->addCacheableDependency($access);
+    if (!$access->isAllowed()) {
       return '';
     }
diff --git a/html/modules/custom/localnodes_platform/localnodes_platform.module b/html/modules/custom/localnodes_platform/localnodes_platform.module
--- a/html/modules/custom/localnodes_platform/localnodes_platform.module
+++ b/html/modules/custom/localnodes_platform/localnodes_platform.module
@@
-  $summary = $header->summary($group, \Drupal::currentUser());
-  $build['ln_group_summary'] = [
-    '#cache' => ['contexts' => ['user.permissions'], 'tags' => $group->getCacheTags()],
-  ];
+  $cache = new CacheableMetadata();
+  $summary = $header->summary($group, \Drupal::currentUser(), $cache);
+  $build['ln_group_summary'] = [];
+  $cache->applyTo($build['ln_group_summary']);
```

The description uses `#plain_text`; the template introduces no `|raw` use for the label. Group tags cover description edits, and `config:social_group.settings` is explicitly included for invitation-setting changes.

Checks passed: PHP syntax validation for every changed PHP/module file and `git diff --check`. I could not run Drupal kernel/browser tests or verify live membership invalidation, optional-module combinations, actual course-header rendering, or the locked ginvite access implementation. Those dependencies are absent locally, and upstream retrieval failed.

Open HIGH findings: 0
VERDICT: HOLD