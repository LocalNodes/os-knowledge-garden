---
created: 2026-11-11
title: GuidePageTest fails wherever PHP assertions are on
area: testing
priority: normal
---

# GuidePageTest fails wherever PHP assertions are on

**Seen:** the one-off proof of the Codex lane's test runner on 2026-11-11 ran the three kernel suites in the lane's key-free test site. `ai-kernel` passed (245 tests, 2563 s) and `import-kernel` passed (177 tests, 2264 s). `platform-kernel` ended with 1 error and 6 failures out of 220 (1116 s), all seven in `GuidePageTest`. Logs: desktop `~/orch/runner-state/baseline-1111-kernel/`.

**Cause:** `GuideController` sets the cache contexts `user.permissions` and `user.group_permissions` (line 72). The test enables only `system`, `user`, `filter`, `field` and `localnodes_platform`, so the Group module's cache context does not exist there. Drupal checks cache contexts with a PHP `assert()`: where assertions are on, the page throws "… are valid cache contexts"; where they are off, the test passes. Test and controller came in the same commit (`dccf6822`), so the authoring lane's site has assertions off and this lane's site has them on. The live site is not affected: Group is always installed there.

**Fix (small, tests only):** enable Group and what it needs in `GuidePageTest::$modules` (or give the test its own stub for that cache context), then run `platform-kernel` once in a site with assertions on and once with them off. Until then, a `platform-kernel` result of "1 error, 6 failures, all in GuidePageTest" in an assertions-on site is the known baseline, not a regression.

**Also worth one look:** which lane test sites run with assertions off. A test site should have them on, or other checks of this kind are silently skipped.
