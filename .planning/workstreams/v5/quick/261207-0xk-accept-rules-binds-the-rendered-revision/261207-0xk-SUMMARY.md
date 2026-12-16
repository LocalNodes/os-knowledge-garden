---
phase: quick-261207-0xk
plan: 01
subsystem: group_agreements
tags: [consent, csrf-token, form, kernel-tests]
requires: []
provides:
  - "AcceptRulesForm accepts a revision only with a token made for this session, group and revision"
affects: [group_agreements]
tech-stack:
  added: []
  patterns: ["core csrf_token service used as a per-session, per-value binding; token read from raw user input"]
key-files:
  created: []
  modified:
    - html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php
    - html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php
decisions:
  - "The posted token is read from getUserInput(), never from the processed value, because a missing hidden input falls back to the element's default (a valid token for the current revision)"
  - "No cache change: core's form token already keeps the page out of shared caches"
metrics:
  duration: "about 25 minutes"
  completed: 2026-12-07
status: complete
actuals:
  tokens: 9000
  tasks: 2
  commits: 2
plan_head_before: f26f52bc2
plan_head_after: 8f0b56df9921c04a6d50df707383f2677f52c9cf
---

# Phase quick-261207-0xk Plan 01: Accepting the rules binds the revision the member was shown Summary

The rules form now carries a hidden `rules_token` made by core's `csrf_token` service for the member's session, the group and the revision shown. The submit takes a revision only when the posted token validates, so a revision the server did not show this member is never recorded.

## Commits (on top of f26f52bc2, test first)

- `597f7c2a6` test: AcceptReadRevisionTest.php only, six methods, red in exactly one.
- `8f0b56df9` fix: AcceptRulesForm.php only, all six green.

## What changed

- `AcceptRulesForm`: `csrf_token` injected through `create()` (third constructor property). `buildForm()` renders `rules_token` beside `rules_id`. `carriedRules()` reads the posted token from `$form_state->getUserInput()['rules_token'] ?? NULL` on its own line and returns NULL unless `csrfToken->validate()` accepts it for `group_agreements_accept:{group}:{id}`. `validateForm()` gains exactly one line, in the stale branch, setting `$form['rules_token']['#value']` to the current id's token so the honest retry works. `submitForm()` code lines are unchanged (diff of code lines: 0).
- Tests: three kept methods now post the token the built form carries and assert the whole acceptance table. New: `testPostedRevisionTheMemberWasNotShownIsRefused` (with and without the token key), `testOrdinarySubmitThroughTheFormBuilderRecordsTheRevisionShown`, `testRetryAfterTheChangedRulesRefusalRecordsTheNewRules`. `testRevisionOfAnotherGroupIsRefused` gained a third post (foreign id with a token valid for it under this form's group) that only the group check refuses.

## Runs (all through bash scripts/test/php.sh; logs under test-results/quick-261206-vpp/)

| Run | Log | rc | Result | Report |
| --- | --- | -- | ------ | ------ |
| Red, on f26f52bc2's form | round2-red.log | 1 | 6 tests, only testPostedRevisionTheMemberWasNotShownIsRefused fails, as a failure, on "Nothing is recorded for a revision the member was not shown" | test-results/php/run-20261207T080740Z-1250100/report.xml |
| Green | round2-green.log | 0 | 6 tests, 242 assertions, all pass | test-results/php/run-20261207T080820Z-1255085/report.xml |
| M1 binding off (`if (FALSE) {` in place of the token validate) | round2-mutant.log | 1 | as expected: only testPostedRevisionTheMemberWasNotShownIsRefused, message "Nothing is recorded for a revision the member was not shown" | run-20261207T080850Z-1258941 |
| M2 token read from `getValue('rules_token')` | round2-mutant-value.log | 1 | as expected: only testPostedRevisionTheMemberWasNotShownIsRefused, message "Nothing is recorded when the post leaves the token out" | run-20261207T080905Z-1260979 |
| M3 refused form's token line commented out | round2-mutant-retry.log | 1 | as expected: only testRetryAfterTheChangedRulesRefusalRecordsTheNewRules, message "The honest retry records the new rules, and nothing else" | run-20261207T080921Z-1263443 |
| M4 same-group check off (`$read === NULL \|\| FALSE`) | round2-mutant-group.log | 1 | as expected: only testRevisionOfAnotherGroupIsRefused, message "A foreign revision is refused by the group check even with a token for it" | run-20261207T080937Z-1265388 |
| Suite (module Kernel folder plus AcceptRulesFlowTest, AcceptErrorTest, ChangedRulesPromptTest, WelcomeAfterAcceptTest) | round2-suite.log | 0 | php tests: 20 units, 52 tests, 2469 assertions, 0 failures, 0 errors, 0 skipped | test-results/php/run-20261207T080955Z-1267127/report.xml |

Each mutant diff was exactly one changed line; the file was restored from a copy outside the repo and `cmp` against the committed copy succeeded; `git status --porcelain -- html/modules/custom/group_agreements` is empty. The red signature and M1 are the same method and message, as the brief expects.

Gates: validateForm() removed lines 0, added 1 (naming rules_token); submitForm() code-line diff 0; two files in `git diff --name-only f26f52bc2..HEAD`; STATE.md/state.json hits 0; workflow-id/name scan of added lines 0.

## Checks read from source (read, not run)

Shared cache: the rules page that carries `rules_token` cannot be served from a shared cache to another member or session.
- `html/core/lib/Drupal/Core/Form/FormBuilder.php` lines 755-792: for a signed-in, non-programmed build, `form_token` is added with `'#cache' => ['max-age' => 0]`, which bubbles to the page.
- `html/modules/custom/group_agreements/src/Controller/RulesPageController.php` lines 58-66: the build carries the `user` and `timezone` contexts and no cache keys.
- `html/core/modules/dynamic_page_cache/src/EventSubscriber/DynamicPageCacheSubscriber.php` lines 249-271 with `html/core/core.services.yml` lines 33-36 (`max-age: 0`, contexts `['session', 'user']`): responses with max-age at or below 0, or a `session` or `user` context, are not cached.
- `html/core/lib/Drupal/Core/PageCache/RequestPolicy/NoSessionOpen.php`: allows Page Cache only when the request has no session cookie (`SessionConfiguration::hasSession()` is a cookie check), so a signed-in member's request is never served from or stored in Page Cache.
- No renderer.config override: `grep -rn "renderer.config" docker/` prints nothing (0 hits). In `html/sites/default` the only hit is `default.services.yml` (line 127, the stock file); `settings.php` line 58 loads `services.yml`, which does not exist in that folder (listing shows only default.services.yml, default.settings.php, settings*.php and others).

Residual, noted and not fixed: `RulesRepository::accept()` checks `current()` and then saves (lines 215-235). A publish landing between those two steps can leave a historical row for the revision the member was shown and token-bound while a newer one is current. This ordering limit existed before this change. `grep -rn --include='*.php' -e '->accept(' html/modules/custom` outside tests finds only `AcceptRulesForm.php:180`, which takes only `carriedRules()`'s token-bound revision, so no revision the member was not shown can get a row.

## Deviations from Plan

- [Wording only] The plan's third post comment for `testRevisionOfAnotherGroupIsRefused` says the member is not a member of the foreign group. In this test the member does belong to both groups (makeGroup adds them), so the comment instead says that, with the group check off, a row would be saved. All assertions in that block share the one pinned message as planned, and M4 is caught on it.
- The grep for the accept() callers in the plan used `--include` after `--`; rewritten as `grep -rn --include='*.php' -e '->accept('` with the same meaning.

Otherwise none: plan executed as written.

## Known Stubs

None.

## Threat Flags

None. No new endpoint, auth path or schema; `csrf_token` is a core service.

## Self-Check: PASSED

- FOUND: html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php
- FOUND: html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php
- FOUND commits: 597f7c2a6 (test), 8f0b56df9 (fix, child of the test commit); f26f52bc2 is an ancestor of HEAD
- FOUND: seven round2-*.log files under test-results/quick-261206-vpp/, each ending with its rc line
