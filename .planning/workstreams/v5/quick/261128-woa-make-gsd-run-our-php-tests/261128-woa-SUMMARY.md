---
phase: quick-261128-woa
plan: 01
subsystem: test tooling
tags: [phpunit, junit, ddev, gsd-gate, red-evidence]
status: complete
requires: []
provides:
  - scripts/test/php.sh (PHPUnit runner, DDEV and --direct modes, one merged JUnit report)
  - scripts/test/merge-junit.php
  - scripts/test/tests/php.test.sh (self-test, no DDEV needed)
  - workstream v5 regression gate runs `npm test && bash scripts/test/php.sh` under a measured limit
affects: [GSD regression gate, GSD TDD red-evidence check, CI sharding]
key-files:
  created:
    - scripts/test/php.sh
    - scripts/test/merge-junit.php
    - scripts/test/tests/php.test.sh
  modified:
    - .planning/workstreams/v5/config.json
decisions:
  - "Functional tests run one phpunit call per test method; Unit and Kernel one call per file"
  - "web3 contrib modules stay out of the default selection (one siwe_login Kernel test is red)"
  - "workflow.test_gate_timeout = 10800 seconds (2 x measured 5171 s, rounded up to a multiple of 600)"
commits: 4
plan_head_before: 319c5beb80c27099dc7a726448aaf8b1f6a19500
plan_head_after: 8a190ff55ab5d6ec84f85c8833fd3a42db9ea54a
actuals:
  tokens: 9843    # git diff 319c5beb8..HEAD is 39371 characters, divided by 4
  tasks: 3
  commits: 4
duration: 120min
completed: 2026-11-29
---

# Phase quick-261128-woa Plan 01: Make GSD run our PHP tests Summary

`scripts/test/php.sh` runs every PHPUnit file under html/modules/custom in the worktree's own DDEV web container, writes one merged JUnit report under the git-ignored test-results/php/, prints its path as the last line, and workstream v5's regression gate now runs it after `npm test`.

## Commits

| Commit | What |
| ------ | ---- |
| fdb6bb0a7 | php.sh and merge-junit.php (named files, DDEV and --direct, one merged report) |
| aea34c001 | php.test.sh self-test, committed failing first |
| 23f1ae6c6 | the whole suite: kinds, parallel cap, Functional per method, filters, shards, clean stop, web3 flag |
| 8a190ff55 | v5 config: test_command, test_gate_timeout, agy model |

The commit trailer is `Co-Authored-By: Claude Sonnet 5.5`, the attribution the session's system reminder prescribes. The launch message asked for `Claude Opus 5.5`; the two conflicted and I used the one that names the model that did the work.

## Check (b): red evidence through the merged report

A throwaway `RedProbeTest` (assertSame(42, 41)) and `CommonsNameTest` were run together through php.sh: exit 1, one `<testsuites>` root holding both files, 14 tests, 1 failure. The record is `test-results/php/red-record.json` (exp-1 shape, report text as `output`). Verdicts from `gsd-tools check tdd-red-evidence`:

| targetTest | Verdict |
| ---------- | ------- |
| `Drupal.Tests.localnodes_platform.Unit.RedProbeTest#testTheAnswerIsFortyTwo` (dotted) | RED_EVIDENCE_OK |
| `testTheAnswerIsFortyTwo` (bare method, unique in the report) | RED_EVIDENCE_OK |
| `Drupal\Tests\localnodes_platform\Unit\RedProbeTest#testTheAnswerIsFortyTwo` (backslash) | INVALID_RED (no_target_test_failure) |

The probe is deleted; `git status --porcelain -- html/modules/custom` is empty. `--help` says how to name a target and says never to use the backslash class name.

## Check (a): the gate as GSD runs it

Sequence run detached with the gate's own steps: `config-get workflow.test_command --ws v5`, `normalize-test-command`, `config-get workflow.test_gate_timeout --ws v5`, then `run-with-timeout <T> -- bash -c "$CMD"`.

- Result: rc 1 (a real test is red), wall 5171 s (86 min 11 s), inside the 18000 s starting bound, never 124.
- `npm test` alone: rc 0, 364 s. Vitest line: `Test Files 13 passed | 6 skipped (19)`, `Tests 162 passed | 157 skipped (319)`.
- php.sh parallel counts printed: 6 at a time (293 Unit and Kernel units), 4 at a time (127 Functional methods). Sampled load stayed under 6 while it ran.
- php.sh totals: `420 units, 3427 tests, 103357 assertions, 1 failures, 0 errors, 0 skipped, 84074 deprecation notices, 20082s summed unit time`. Php part of the wall time: about 4807 s.
- Last line of gate.log: `/home/dev/orca/workspaces/fresh3-orca/stock-check-1128/test-results/php/run-20261129T073028Z-863629/report.xml` (exists, git-ignored).
- Red unit: `html/modules/custom/localnodes_platform/tests/src/Kernel/WaapWithWeb3Test.php`, `testConnectorAndPasswordSignIn`: the rendered login form has no `name="pass"` field (the sign-in entry markup replaced it). Deterministic: red again alone, and still red with this container's one WaaP variable (`WAAP_ENVIRONMENT`) unset, so it is not that. It was green (rc 0) in the CI mirror's runs under lead-handoff/site-lead-1128/cut-1128b (suite-65be307, suite-on-49b5e16-stopped). Between 65be307 and HEAD, 69 files under html/modules/custom and composer.lock changed (including localnodes_platform/src), so the cause is not narrowed beyond "the product or the test moved since that run". Not fixed here (out of scope).

## Timeout

Measured wall 5171 s. `workflow.test_gate_timeout` = 2 x 5171 = 10342, rounded up to the next multiple of 600 = **10800** seconds (the first value, 18000, was the pre-measurement guess). The factor 2 is room for the load cap halving the parallel count on a busy machine. Read back with `config-get workflow.test_gate_timeout --ws v5`: 10800. It is seconds, not milliseconds like `review.timeouts`.

Other config reads (all `--ws v5 --raw`): `workflow.test_command` = `npm test && bash scripts/test/php.sh`; `review.models.agy` = `gemini-4-neon-high`. `normalize-test-command "npm test && bash scripts/test/php.sh" --cwd .` returns it unchanged.

**Flagless read:** `config-get workflow.test_command --raw` with no `--ws` returns `Error: Key not found: workflow.test_command`; there is no active-workstream pointer in this checkout. With `GSD_WORKSTREAM=v5` set it returns the new command. So GSD's gate (which calls config-get with no `--ws`) only picks the command up when workstream v5 is active (an active-workstream pointer, or `GSD_WORKSTREAM=v5`). The root `.planning/config.json` was not touched.

## Web3 contrib result

Run once alone (five modules, `--web3-contrib` with their five folders, slot taken): rc 1, wall 424 s, `254 units, 3014 tests, 63738 assertions, 1 failures, 0 errors, 21 skipped, 0 deprecation notices`. 196 Unit/Kernel files at 6 at a time, 58 Functional methods at 4 at a time.

One red: `html/modules/contrib/siwe_login/tests/src/Kernel/EmailClaimLockTest.php`, `testUsernameCreatorRefusesAnEmailAnotherAccountHolds`: "Failed asserting that two arrays are identical" (expected `[1]`, got `[]` at line 239, the email holder ids). Deterministic: red again alone on php.sh's SQLite. The same file run with phpunit directly against the container's MariaDB is green (13 tests, 73 assertions), so it is red on SQLite only (the test stores an upper-case address and looks it up by a constant).

**Default chosen: custom only.** `--web3-contrib` adds the five modules; `--custom-only` is the explicit form. The usage text and a comment in php.sh say why, and say to turn `WEB3_DEFAULT` on once the set is green. The custom-only default selection is 115 Unit + 178 Kernel files and 127 Functional methods in 44 files.

## Behaviour notes

- DDEV mode finds the project from `ddev describe -j` (falling back to `.ddev/config.local.yaml`, `.ddev/config.yaml`, then the folder name), refuses with exit 2 if the container is down or its /var/www/html mount is not this worktree, and always execs as the caller's uid:gid.
- Clean stop: `run-with-timeout 25` on a Kernel folder exited 124 at 25.09 s. Six running units ended rc=143, the report was written from what finished, no phpunit process was left in the container and /dev/shm held no file.
- Config path is absolute (`$ROOT/html/core/phpunit.xml.dist`): with the relative path, Kernel tests that start a child php after the bootstrap changes directory failed with "Could not read html/core/phpunit.xml.dist". Found by smoking a Kernel file before the long runs.
- Smoke runs before the long ones: one Kernel file (79 s, 38 tests, green) and one Functional method (80 s, green).
- Self-test: `bash scripts/test/tests/php.test.sh` runs in about 1 s, 68 ok lines, needs no DDEV.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] Relative phpunit config path broke Kernel tests**
- **Found during:** Task 2 smoke run of one Kernel file
- **Issue:** `-c html/core/phpunit.xml.dist` is lost after the core bootstrap changes directory
- **Fix:** pass `$ROOT/html/core/phpunit.xml.dist`
- **Files modified:** scripts/test/php.sh
- **Commit:** 23f1ae6c6

**2. [Rule 1 - Bug] First error line of a red unit was the test name**
- **Found during:** Task 1 probe run
- **Issue:** PHPUnit's failure text starts with `Class::method`; the report line showed that, not the reason
- **Fix:** merge-junit.php skips a first line of that shape
- **Files modified:** scripts/test/merge-junit.php
- **Commit:** fdb6bb0a7

### Other

- The tokenizer vocab fetch runs only when a Kernel or Functional unit is selected (Unit-only runs need no network). The plan said "once before the pools".
- Each unit also writes `units/<id>.unit` (its name) when it starts, so a unit killed before it wrote its rc line still appears in the merged report as "did not finish".
- Task 2 is two commits (self-test first and failing, then the runner), as the TDD flow asks.
- Functional smoke and the npm test timing run took test slots (a single Functional method and vitest each take over two minutes); each slot was removed afterwards. The first removal (after the Functional smoke) used `slot-$S` with the number in a variable, not a written-out path; the rest used the literal path.
- A `sleep 60` followed by checks in one call was blocked by the tool's own check; I waited with `timeout 540 bash -c 'until [ -f ...rc ]; do sleep 15; done'` polls instead.
- STATE.md and ROADMAP.md were left untouched, as the launch message said.

## Not done / open

- Nothing in the plan was left undone.
- Two red tests found, not fixed: `WaapWithWeb3Test::testConnectorAndPasswordSignIn` (default selection, so the v5 gate is red until fixed) and `siwe_login` `EmailClaimLockTest` (contrib, so out of the default).
- The gate command is only read by GSD when workstream v5 is active (see the flagless read above).
- `gsd-tools` prints a one-line warning that `/home/dev/Code/localnodes/fresh3-orca/.claude/gsd-core/bin/gsd-tools.cjs` "may shadow project-local GSD" when run from this worktree; it appears at the top of gate.log, not at the end.

## Threat Flags

None. php.sh reads no .env file and prints no environment; reports and logs go only to test-results/php/.

## Known Stubs

None.

## Self-Check: PASSED

- scripts/test/php.sh, scripts/test/merge-junit.php, scripts/test/tests/php.test.sh: present.
- Commits fdb6bb0a7, aea34c001, 23f1ae6c6, 8a190ff55: present on php-test-script (`rev-list --count` from the recorded head = 4).
- `git diff --name-only 319c5beb8..HEAD` lists exactly the three scripts and .planning/workstreams/v5/config.json. The overlay folders, tiktoken folder and the research resume file are still untracked.
