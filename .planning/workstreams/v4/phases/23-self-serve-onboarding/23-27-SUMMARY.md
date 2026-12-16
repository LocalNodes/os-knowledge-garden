---
phase: 23-self-serve-onboarding
plan: 27
subsystem: onboarding-entrypoint-ai-provider
tags: [entrypoint, openrouter, ai-provider, install-resume, tdd]
status: complete

requires:
  - phase: 23-16
    provides: the localnodes_openrouter submodule and its install hook (AI switch, token ceiling)
  - phase: 23-12
    provides: the entrypoint organizer step, localnodes:topic-types, FAIL_REASON and the EXIT trap
  - phase: 23-06
    provides: the vector-size ruling ("- Vector size: 3072")
provides:
  - "Entrypoint toggle: AI_PROVIDER=openrouter (exact) runs drush en localnodes_openrouter on fresh install, resume and redeploy"
  - "install-resume.test.sh section 5k: 17 AI_PROVIDER checks"
affects: [23-21, 23-22, 23-23]

actuals:
  tokens: 1300
  tasks: 2
  commits: 2
plan_head_before: 73b8764cf2934efd926d85735feee709dbf2c78e
plan_head_after: 290de726e96b556c6109afc9c7452845d6380e2c

tech-stack:
  added: []
  patterns:
    - "A provider submodule is enabled straight after localnodes_platform, before anything is saved or indexed; the redeploy copy sits next to the WEB3_ENABLED one"
    - "Call-order checks read the stub's seq log by line number, not the calls log (which has no module names)"

key-files:
  created: []
  modified:
    - docker/entrypoint.sh
    - scripts/ops/tests/install-resume.test.sh

key-decisions:
  - "The fresh-install toggle goes right after en localnodes_platform and before the cache rebuild and localnodes:topic-types, not next to the fresh WEB3 toggle (which runs after topic types); the plan's ordering truth wins over 'same shape as Web3'"
  - "A failure of the fresh enable reports install_failed; no new reason code (the closed list of four stays)"
  - "Task 2 skipped: 23-06 kept 3072, so docker-compose.yaml, compose-env.test.sh and the Qdrant step are unchanged"
  - "No guard against an operator flipping AI_PROVIDER on a live Gemini site; recorded as a runbook hand-off instead"

duration: ~15min
completed: 2026-11-08
---

# Phase 23 Plan 27: Entrypoint AI_PROVIDER toggle Summary

**When a site is ordered with "your own OpenRouter key", the container now turns on `localnodes_openrouter` right after `localnodes_platform`, before page types, demo content and indexing. It is also ensured on redeploy, and never turned on for any other `AI_PROVIDER` value.**

## What was built

- **`docker/entrypoint.sh`, `run_post_install()` (fresh install and resume):** when `AI_PROVIDER` is exactly `openrouter`, the entrypoint runs `drush en localnodes_openrouter -y`. This runs right after `drush en localnodes_platform` and `FAIL_REASON=install_failed`, before the cache rebuild and `localnodes:topic-types`. The module's install hook (23-16) switches the chat, embeddings, group assistant, support check and search server to OpenRouter, and sets the token ceiling. The entrypoint only enables the module. If the enable fails, `set -e` stops the install with `install_failed` and the container retries.
- **`docker/entrypoint.sh`, redeploy branch:** the same exact match, `drush en localnodes_openrouter -y 2>/dev/null || true`, next to the WEB3_ENABLED redeploy toggle. On a site installed with it, this does nothing, because Drupal does not run an install hook twice.
- **`scripts/ops/tests/install-resume.test.sh` section 5k (17 checks):**
  - **Fresh install with openrouter:** enabled exactly once, after `en localnodes_platform` and before `localnodes:topic-types`. Also before `social-demo:add` and `search-api:index`. The 23-12/23-34 event order (`site:install,en,localnodes:topic-types,cb:creating_user,localnodes:organizer-welcome,localnodes:seed-community,cb:complete`) is unchanged.
  - **Resume after the welcome:** enabled again before page types, with still only one welcome mail. The 23-34 seed and welcome resume cases are untouched and still pass.
  - **Redeploy with openrouter:** enabled once, with no `localnodes:topic-types` and no `search-api:index`.
  - **Never enabled, on fresh install and on redeploy:** `AI_PROVIDER` set to `''`, `gemini`, `OpenRouter`, `' openrouter'` or `openrouter-x`, or not set at all.

## Task 2: Vector size 3072 kept; no EMBEDDING_DIMENSIONS change

`23-06-SUMMARY.md` line 105 reads `- Vector size: 3072`, which matches the plan's own check (`grep -qE '^- Vector size: 3072'`). So the "3072" branch ran:
- `docker-compose.yaml`, `scripts/ops/tests/compose-env.test.sh` and the entrypoint's Qdrant collection step are unchanged.
- `git diff 73b8764..HEAD -- docker-compose.yaml scripts/ops/tests/compose-env.test.sh` is empty.

The 23-16 hand-off ("the Qdrant collection must exist at 3072 before indexing") was already true. The collection step runs at the top of the entrypoint, before any install, resume or redeploy path, and creates `knowledge_garden` at 3072. Both Gemini (`gemini-embedding-2`) and OpenRouter (`text-embedding-3-large`, `set_dimensions` 3072 from the install hook) embed at that size.

## Task Commits

1. `7672892` test(23-27): AI_PROVIDER=openrouter enables localnodes_openrouter once, before page types (RED: 5 FAIL lines, exit 1, 116 passed)
2. `290de72` feat(23-27): the entrypoint turns on localnodes_openrouter when AI_PROVIDER=openrouter (GREEN)

Task 2 made no commit (skip branch, nothing to change).

## Verification

- `bash scripts/ops/tests/install-resume.test.sh`: **passed 121, failed 0** (baseline 104; +17 new).
- `bash scripts/ops/tests/compose-env.test.sh`: **passed 87, failed 1**. The failure was there before this plan's first commit: `SPONSOR_RELAYER_LOW_BALANCE_WEI` is read by settings.php since `d67a8d5` (25-10) and is missing from docker-compose.yaml. It is logged in `deferred-items.md`. 23-27 does not touch either file.
- `bash scripts/ops/tests/provision-workflow.test.sh`: **passed 194, failed 0**.
- Acceptance:
  - `grep -c 'localnodes_openrouter' docker/entrypoint.sh` = 4 (baseline 0; required ≥ 2).
  - The `config:set|config-set|cim|config:import|drush deploy` count outside comments is 0 before and after.
- `bash -n docker/entrypoint.sh`: clean.
- Tracer gate: the test ran again after the GREEN commit and passed (automated verify only; no checkpoint).

## Mutation checks (each on the GREEN entrypoint, then restored; `cmp` confirmed byte-identical)

| Mutation | Result |
|----------|--------|
| Fresh-install toggle deleted | 4 FAIL (fresh once, order, before demo/index, resume) |
| Redeploy toggle deleted | 1 FAIL (redeploy enabled once) |
| Fresh toggle moved below `localnodes:topic-types` | 2 FAIL (order, resume order) |
| Fresh toggle moved above `en localnodes_platform` | 2 FAIL (order, resume order) |
| Match changed to `!= "gemini"` | 9 FAIL (unset, empty, case, space, suffix; fresh and redeploy) |
| Match made case- and space-insensitive | 4 FAIL (`OpenRouter`, `' openrouter'`; fresh and redeploy) |

## Deviations from Plan

**1. [Plan interpretation] Fresh toggle not literally "next to" the fresh WEB3 toggle.** On a fresh install the WEB3 toggle runs after `localnodes:topic-types`. The plan's must-have truth needs openrouter before topic types. So the fresh toggle sits right after `en localnodes_platform`, and the redeploy toggle sits next to the WEB3 one as planned.

Otherwise the plan ran as written. Nothing was added for `AI_BACKUP_PROVIDER` or `AI_BACKUP_MODEL` (23-10 hold, waiting on an orchestrator ruling).

## Deferred Issues

- **compose-env.test.sh red on hub-main** (`SPONSOR_RELAYER_LOW_BALANCE_WEI`, from 25-10 `d67a8d5`). Out of scope. Logged in `deferred-items.md` for Phase 25.
- **Operator flip on a live Gemini site.** If someone sets `AI_PROVIDER=openrouter` on a site that was installed with Gemini and then redeploys:
  - The redeploy toggle enables the module, and its install hook switches the chat and embedding defaults that still hold the shipped Gemini values.
  - Vectors already in Qdrant were made by `gemini-embedding-2`. The new queries use `text-embedding-3-large`. The size is the same (3072), so nothing errors and the collection is not recreated, but retrieval is wrong until a full re-index.
  - Setting `AI_PROVIDER` back to `gemini` does not disable the module (the same as WEB3_ENABLED).
  - The entrypoint never makes this flip. The provisioning workflow writes `AI_PROVIDER` only from a sign-up manifest; a manual demo run writes none. So this is recorded as a runbook item (23-21), not guarded in code.
  - The plan's prohibition on changing vector size on redeploy holds: the Qdrant step is unchanged and 3072 is fixed.

## Hand-offs

- **23-21 (runbook):**
  - The contract: `AI_PROVIDER` must be exactly `openrouter` (lower case, no spaces) to turn the submodule on. Any other value means Gemini.
  - The provisioning workflow writes it to Coolify only from a sign-up manifest (`provision-instance.yml`, `update_env "AI_PROVIDER"` when the manifest set it); a manual demo run writes none. Redeploy is idempotent.
  - Document the flip of a live Gemini site to openrouter as a destructive operation. It needs a full vector re-index, because the embedding model changes and the size does not (for example `drush search-api:clear` then `search-api:index`; the runbook author should check that clearing drops the Qdrant points for this backend).
  - Flipping back does not disable the module.
- **23-22 (happy-path dry run):** default sign-ups (`AI_PROVIDER=gemini`) must show no `Enabling localnodes_openrouter...` line in the container log. The entrypoint change does not alter the sign-up event order or the callbacks.
- **23-23 (live OpenRouter proof):**
  - The container log should show `Enabling localnodes_openrouter...` straight after `Enabling localnodes_platform...` and before `Creating the community's page types...`.
  - `ai.settings` `default_providers.embeddings` should read `openrouter` / `openai/text-embedding-3-large` before the first `search-api:index` pass.
  - A second start (redeploy) should print `Ensuring localnodes_openrouter enabled...` and leave `ai.settings` and the search server config unchanged.
  - The Qdrant collection is `knowledge_garden` at size 3072.

## Threat model

- **T-23-76 (tampering, entrypoint toggle):** mitigated. Exact string match. The contract test proves the module is never enabled for unset, empty, `gemini`, a different case, a leading space or a suffix, and never after topic types. Each property has a mutation that fails the test.
- **T-23-77 (denial of service, vector size on redeploy):** mitigated. The Qdrant step is unchanged at 3072 and recreates only a 1536 collection. The redeploy toggle runs no install or index step (tested).
- **T-23-SC (packages):** no package change.

## Self-Check: PASSED

- Files exist: `docker/entrypoint.sh`, `scripts/ops/tests/install-resume.test.sh`, `.planning/workstreams/v4/phases/23-self-serve-onboarding/deferred-items.md`.
- Commits on HEAD: `7672892`, `290de72`.
