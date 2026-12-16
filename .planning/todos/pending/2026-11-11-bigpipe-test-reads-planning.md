---
created: 2026-11-11
title: BigPipeDecisionTest reads a .planning file, so it fails in the public repo
area: tests
gate: launch
source: Codex LAUNCH note on land/sync-1111, 2026-11-11, 23-ORCH-INBOX.md
---

## Problem

`html/modules/custom/localnodes_platform/tests/src/Unit/BigPipeDecisionTest.php:29` reads `.planning/workstreams/v4/phases/22.2-open-social-13-1-upgrade/22.2-NOTES.md`. GitHub syncs are code-only, with no `.planning`, so the test fails there when it is run. It is in group `phase222`, not in the image-build gate (`scripts/ci/phase22-evals.sh` runs `phase22`), so it blocks nothing today.

## Solution

Assert the decision without the notes: check `localnodes_platform.info.yml` and the install config directly, or move the needed text into a committed fixture under the module's `tests/`. Then check that the test passes on a tree with no `.planning`.
