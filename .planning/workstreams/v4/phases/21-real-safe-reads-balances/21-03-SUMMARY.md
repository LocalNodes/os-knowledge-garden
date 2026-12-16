---
phase: 21-real-safe-reads-balances
plan: 03
subsystem: infra
tags: [composer, composer-lock, brick-math, docker, no-dev, lock-graft]

requires:
  - phase: 18-dependency-hygiene
    provides: "Lock-graft pattern (no re-resolution) and config.platform ext-gmp shim; brick/math ^0.17 first added as require-dev (772339e)"
provides:
  - "fresh3 root composer.json requires brick/math ^0.17 || ^1.0 at runtime (D-11 root half; fresh3 origin is LocalNodes/os-knowledge-garden)"
  - "composer.lock carries brick/math 0.17.2 in packages (was packages-dev), content-hash ae48833964423a69d0ce55e6fd008613 from Composer's Locker"
  - "A --no-dev install (docker/Dockerfile) keeps Brick\\Math, so EthRpcClient can't fatal on a missing class in production"
affects: [21-04, 21-05, 21-31, 22.2]

actuals:
  tokens: 1139       # chars/4 over the realized diff of fbf4956 (composer.json + composer.lock)
  tasks: 2
  commits: 3         # MEASURED: git rev-list --count 3fb1cab..HEAD on shared main. Only fbf4956 is this plan's; 74eb043 and 9307d65 are Phase 20 docs commits that interleaved
plan_head_before: 3fb1cab82ea32345820854e61902ca673d60d227
plan_head_after: 9307d6576ba23470ff9a492586e78b8b7e4ebe89   # HEAD at SUMMARY write (a Phase 20 commit); this plan's own commit is fbf495613edb1812ada6e3ea9891a617fd50c9c7
plan_commit: fbf495613edb1812ada6e3ea9891a617fd50c9c7

tech-stack:
  added: []
  patterns:
    - "Lock graft by JSON splice in node: the lock round-trips byte-identical through JSON.stringify(…, null, 2), so moving one package object between arrays and re-sorting packages by name gives a diff of only that object plus content-hash"
    - "content-hash from \\Composer\\Package\\Locker::getContentHash() via the project's vendor/autoload.php in the DDEV web container, after checking the container's md5 of composer.json matches the host's (Mutagen)"

key-files:
  created: []
  modified:
    - composer.json
    - composer.lock

key-decisions:
  - "brick/math is a runtime dependency of the fresh3 root (= os-knowledge-garden) at ^0.17 || ^1.0; the lock keeps 0.17.2, no version moved (D-11)"
  - "The orphan-package assertion in 21-03 Task 2 is stale: 122274f (19-11) pruned ai_provider_deepseek/ollama/openai and polyfill-php85 on purpose before this plan ran (already gone on origin/main via PR #34). They were not re-added; the graft proof checks their presence is unchanged instead"

patterns-established:
  - "Re-doing this move on a later lock (22.2 / Open Social 13.1): splice brick/math from packages-dev to packages, re-sort, recompute content-hash with Locker, then composer validate + composer show --locked --no-dev brick/math"

requirements-completed: [CHAIN-01]

coverage:
  - id: D1
    description: "composer.json lists brick/math ^0.17 || ^1.0 under require and not under require-dev"
    requirement: CHAIN-01
    verification:
      - kind: other
        ref: "grep -cF '\"brick/math\": \"^0.17 || ^1.0\"' composer.json -> 1 (baseline 0); node: 'brick/math' in require-dev -> false"
        status: pass
    human_judgment: false
  - id: D2
    description: "composer.lock is in sync with composer.json (content-hash from Composer's Locker)"
    requirement: CHAIN-01
    verification:
      - kind: other
        ref: "! ddev composer validate --no-check-publish --no-check-all 2>&1 | grep -qi 'not up to date' (only the pre-existing GPL-2.0+ SPDX warning)"
        status: pass
    human_judgment: false
  - id: D3
    description: "A --no-dev install keeps brick/math 0.17.2"
    requirement: CHAIN-01
    verification:
      - kind: other
        ref: "ddev composer show --locked --no-dev brick/math -> 'versions : * 0.17.2'"
        status: pass
    human_judgment: false
  - id: D4
    description: "The graft changed no package name or version; brick/math object byte-identical, moved packages-dev -> packages; platform-overrides and all other top-level keys unchanged"
    requirement: CHAIN-01
    verification:
      - kind: other
        ref: "adapted Task 2 node check (orphan clause = presence unchanged) -> LOCK GRAFT OK; plan's literal check -> LOCK GRAFT FAILED on the stale orphan clause only (see Deviations)"
        status: pass
    human_judgment: false

duration: 4min
completed: 2026-11-05
status: complete
---

# Phase 21 Plan 03: brick/math as a runtime dependency Summary

**brick/math 0.17.2 grafted from packages-dev to packages in fresh3's lock (require ^0.17 || ^1.0, content-hash from Composer's Locker), so the `--no-dev` production image keeps Brick\Math. No version moved and nothing was re-resolved.**

## Performance

- **Duration:** about 4 min
- **Started:** 2026-11-05T13:22:55Z
- **Completed:** 2026-11-05T13:26:04Z
- **Tasks:** 2 (one code commit; Task 2 is a proof, so it has no commit)
- **Files modified:** 2

## Accomplishments

- `composer.json`: `"brick/math": "^0.17 || ^1.0"` added to `require` after `kornrunner/keccak`. The `"brick/math": "^0.17"` entry left `require-dev`, so `drupal/core-dev` is now the only require-dev entry.
- `composer.lock`: the brick/math object moved unchanged from `packages-dev` (index 2) to `packages`, between `asm89/stack-cors` and `chi-teck/drupal-code-generator`. Counts went from 261/84 to 262/83. `content-hash` changed from `a08fc42a…` to `ae48833964423a69d0ce55e6fd008613`. The diff is 62+/62-: the moved object, a comma shift and the hash.
- The production path is covered: `composer show --locked --no-dev brick/math` reports 0.17.2.

## Task Commits

1. **Task 1: Move brick/math to require and graft the lock**: `fbf4956` (build). The message is the plan's own: "build: brick/math is a runtime dependency (D-11, 21-03)".
2. **Task 2: Prove the graft changed nothing else**: no commit, because it's a proof. Its acceptance check "`git show --stat HEAD` lists exactly composer.json and composer.lock" was run against `fbf4956`. By the time Task 2 ran, Phase 20 had committed `74eb043` and `9307d65` on top of shared `main`, so the literal `HEAD` was a Phase 20 docs commit. The plan's own verify finds its commit with `git log -1 -- composer.lock`, so it still resolves correctly.

**Tracer gate:** Task 1 is `type="tracer"` with no `gate` attribute, `human_verify_mode` is `end-of-phase`, and the verify step is automated only. Both Task 1 verifies were re-run after the commit and passed (VERIFY1_PASS, then `versions : * 0.17.2`). Tracer verified end to end, expanding.

## Files Created/Modified

- `composer.json`: brick/math moved from require-dev to require.
- `composer.lock`: brick/math moved from packages-dev to packages; content-hash recomputed.

## Decisions Made

- I spliced the JSON in node instead of cutting and pasting lines. First I confirmed the lock round-trips byte-identical through `JSON.stringify(…, null, 2) + "\n"`, which means a prior graft wrote it with 2-space indent. Then I spliced the object, pushed it into `packages`, and re-sorted by name. `packages` was already in name order, and the sort is stable.
- The content-hash came from the project's own `vendor/composer/composer` Locker (`ddev exec php -r 'require "vendor/autoload.php"; echo \Composer\Package\Locker::getContentHash(file_get_contents("composer.json"));'`). I computed it only after the container's md5 of composer.json matched the host's (`7f80fa6c…`). The `composer validate` run by CLI 2.11.1 accepts the hash.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1: stale verify assertion] Task 2's orphan-package clause can't hold on the current lock**
- **Found during:** Task 2
- **Issue:** The plan's must-have and Task 2 assert that the four orphan packages 22-03 kept (`drupal/ai_provider_deepseek`, `drupal/ai_provider_ollama`, `drupal/ai_provider_openai`, `symfony/polyfill-php85`) are in the lock. Commit `122274f` (19-11, siwe_login beta5 pin) pruned all of them plus `deepseek-php/deepseek-php-client` before this plan started. That was on purpose: its commit message and 19-11-SUMMARY line 75 say so, and they're already gone on origin/main via PR #34. They're absent from both the pre-change lock (`fbf4956^`) and this plan's lock. The only way to make the literal check pass would be to re-add five packages, which breaks the plan's own "change no package version" rule.
- **Fix:** No lock change. The graft proof now checks that orphan presence is the same before and after (0 before, 0 after). The other three conditions are unchanged, and it also checks that brick/math was in packages-dev before.
  - Plan's literal command: `LOCK GRAFT FAILED`. The only false clause is `orph` (`same: true`, `prod: true`, `po: true`, `version diffs: []`).
  - Adapted command: `{"same":true,"prod":true,"orph":true,"orphansBefore":0,"orphansAfter":0,"po":true}` and then `LOCK GRAFT OK`.
  - Extra checks: the brick/math object is byte-identical between `fbf4956^` packages-dev and `fbf4956` packages, and every top-level lock key other than packages, packages-dev and content-hash is identical.
- **Files modified:** none (verification only). Recorded in `.planning/WINDOWS.md` as a `deviation` entry.
- **For later planners (21-04, 21-31, 22.2):** "the orphan packages 22-03 kept" is out of date. Those packages are gone from the lock on purpose.

**2. [Rule 1: verify command portability] The acceptance grep needs `-F` on macOS**
- **Found during:** Task 1 acceptance criteria
- **Issue:** `grep -c '"brick/math": "^0.17 || ^1.0"' composer.json` prints 0 on macOS, because BSD grep reads the `^` in the middle of the pattern as an anchor.
- **Fix:** I evaluated it with `grep -cF` (result 1, baseline 0) and with an escaped pattern `\^` (result 1). The file content is right: line 26 is `"brick/math": "^0.17 || ^1.0",`.
- **Files modified:** none.

**Total deviations:** 2 auto-handled, both in the plan's verify commands, with no code change. **Impact:** none on the deliverable. The graft is exactly the brick/math move plus the content-hash.

## Issues Encountered

- `main` is a shared working tree. Phase 20 committed twice (`74eb043`, `9307d65`) between this plan's code commit and the SUMMARY, which is why the measured `commits: 3` is more than this plan's single commit.

## Orchestrator-rule notes

- STATE.md was not touched and no `state.*` verbs ran (the orchestrator, fresh3-64, reconciles it).
- No push and no PR. Getting this to origin/main is a 21-31 decision (D-11). If 22.2 (Open Social 13.1) rewrites composer.lock first, redo this move on its lock; see patterns-established.
- No composer install or update, so no Mutagen pause was needed. DDEV was already running and wasn't touched.
- The commit staged only `composer.json` and `composer.lock` by pathspec. Both were clean before the edit.

## Next Phase Readiness

- 21-04 can add the safe_smart_accounts `composer.json` half of D-11 (`brick/math ^0.17 || ^1.0`).
- Code that uses EthRpcClient will have `Brick\Math` in the production image once this lock reaches origin/main.

## Self-Check: PASSED

- FOUND: composer.json, composer.lock (modified, committed in fbf4956)
- FOUND: fbf4956 is an ancestor of HEAD
- PASS: composer validate not stale; `composer show --locked --no-dev brick/math` gives 0.17.2; `grep -cF` gives 1; brick/math not in require-dev; adapted graft check gives LOCK GRAFT OK; `git show --stat fbf4956` lists exactly composer.json and composer.lock
