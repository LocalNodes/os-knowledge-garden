---
phase: 23-self-serve-onboarding
plan: 08
subsystem: infra
tags: [github-actions, coolify, provisioning, docker-compose, settings-php, bash-contract-test, write-once-secrets]

requires:
  - phase: 23-03
    provides: masked manifest, PROVISION_TOKEN in GITHUB_ENV, FAIL_REASON codes, jq/PyYAML test harness
  - phase: 25-09
    provides: per-instance relayer key and token generated in the env step
provides:
  - Coolify env written from the manifest and inputs (PROVISION_ID, PROVISION_ATTEMPT, PROVISION_CALLBACK_TOKEN, SITE_NAME, LOCALNODES_TOPIC_TYPES, AI_PROVIDER, organizer AI key)
  - update_env secret flag (is_shown_once, is_literal) and presence-only verify_env
  - POST /api/provision-manifest/ack after the read-back (provision contract v1: bearer = per-provision token, body {provision_id})
  - docker-compose.yaml opensocial environment lists every Phase 23 name; the shared callback secret is gone from it
  - settings.php mappings localnodes_host_report_email, localnodes_ai_backup (provider, model), ai_provider_openrouter.settings base_url
  - retry reuse of the half-made app (description ln-provision:{provision_id}, REUSE=true, create skipped)
affects: [23-05, 23-10, 23-11, 23-12, 23-16, 23-18, 23-25]

actuals:
  tokens: 14200
  tasks: 2
  commits: 3
plan_head_before: 59b88fbf424121f30dcfad2b18b7d6c494916fd4
plan_head_after: 1a3efb660786d5dec74838c3290483662ba9a2fc

tech-stack:
  added: []
  patterns:
    - "update_env KEY VALUE secret: write-once keys, verified by presence, never echoed"
    - "pick_secret: a reused app keeps the generated secrets it already holds"
    - "settings.php reads env only and sets a key only when the variable is non-empty; contract-tested by running the real file under php"

key-files:
  created: []
  modified:
    - .github/workflows/provision-instance.yml
    - docker-compose.yaml
    - html/sites/default/settings.php
    - scripts/ops/tests/provision-workflow.test.sh
    - scripts/ops/tests/compose-env.test.sh
    - scripts/ops/tests/fake-curl.py

key-decisions:
  - "A reused app keeps its database passwords, hash salt, admin password and relayer key/token (pick_secret); regenerating them on retry would lock the app out of a database volume that was created with the old ones"
  - "Reuse needs attempt 2, a provision id, exactly one holder of the FQDN, and that holder's description equal to ln-provision:{provision_id}; every other case is subdomain_taken. The holder match stays a substring match on the domains text (fail closed), and an application list that is not JSON fails with coolify_unreachable instead of reading as free"
  - "The per-provision callback token is also written is_shown_once and is_literal (it is a bearer credential), and verified by presence"
  - "An OpenRouter site with a platform key source is refused at the top of the env step, before any write (the platform holds no OpenRouter key)"
  - "For an organizer-OpenRouter site the platform Gemini key is not sent to the container"
  - "The ack is sent for every sign-up run, only after every read-back passes, and is non-fatal; a retry whose manifest has no key keeps the key the reused app holds and the presence check must still find it"
  - "The deploy call already forced a rebuild on every run, so the reuse path needed no deploy change, only a test"

patterns-established:
  - "Write-once values: is_shown_once + is_literal on write, presence-only check on read, no value passed to the verify function"

requirements-completed: [ONB-02, ONB-05, ONB-06, ONB-07]

duration: not recorded (about 45 min)
completed: 2026-11-08
status: complete
---

# Phase 23 Plan 08: Workflow env from the manifest, write-once keys, retry reuse Summary

**The provisioning workflow now writes every Phase 23 value into the new site's Coolify env (organizer AI keys write-once and acked away), lists each name in docker-compose.yaml and settings.php, and lets attempt 2 take over its own half-made app without ever deleting anything.**

## Performance

- **Tasks:** 2 (plus one harness-repair commit)
- **Files modified:** 6
- **Contract tests:** `provision-workflow.test.sh` 184 passed, 0 failed; `compose-env.test.sh` 83 passed, 0 failed

## Precondition check

Both preconditions from the plan were checked read-only from the repo root at `59b88fb` and held: `test -f scripts/ops/tests/provision-workflow.test.sh && test -d html/modules/custom/localnodes_import && grep -q 'gemini_key_tier' .github/workflows/provision-instance.yml` exited 0, and `test -f scripts/ops/tests/compose-env.test.sh && grep -q 'Fetch provision manifest' .github/workflows/provision-instance.yml` exited 0.

## Baseline (recorded before the change)

- `provision-workflow.test.sh`: 134 passed, **2 failed** (stale since 25-09 merged: the token-mask ordering case looked for `$TOKEN` but the workflow writes `${TOKEN}`, and the persistent-409 case assumed ORGANIZER_EMAIL is the first missing key, but SPONSOR_RELAYER_PRIVATE_KEY now is).
- `compose-env.test.sh`: failed outright, `ruby: command not found` (desktop-dev has no Ruby). With a Python/PyYAML fallback it then showed 1 more failure (below).
- `install-config.test.sh`: also needs Ruby and fails (1 passed, 3 failed). Not touched by this plan; left as is.

## Task tracer gate

Task 1 carries no `gate` attribute and its `<verify>` is automated-only; `workflow.human_verify_mode` is the default `end-of-phase` and auto mode is off. After the Task 1 commit both contract scripts were re-run end to end (163/0 and 83/0) and passed: "Tracer verified end-to-end - expanding".

## Accomplishments

- `update_env KEY VALUE [secret]`: the third argument adds `is_shown_once: true` and `is_literal: true` to the PATCH/POST body. `verify_env KEY "" secret` checks only that exactly one production variable exists and never receives the value.
- The env step sets PROVISION_ID, PROVISION_ATTEMPT, PROVISION_CALLBACK_TOKEN (the masked per-provision token from 23-03), SITE_NAME, LOCALNODES_TOPIC_TYPES (manifest `topic_types_b64` as is), AI_PROVIDER, GEMINI_KEY_TIER (unchanged), and, when the organizer brought a key, OPENROUTER_API_KEY or GEMINI_API_KEY with the secret flag. Without an organizer key it still writes the platform GEMINI_API_KEY. The shared callback secret is no longer read by the step or written anywhere in a container.
- After every read-back passes, the step POSTs `{provision_id}` to `/api/provision-manifest/ack` with the per-provision token. It is non-fatal, logs only the HTTP status, is the last request of the step, and is not sent when a read-back fails.
- `docker-compose.yaml`: PROVISION_ID, PROVISION_ATTEMPT, PROVISION_CALLBACK_TOKEN, SITE_NAME, LOCALNODES_TOPIC_TYPES, AI_PROVIDER, OPENROUTER_API_KEY, OPENROUTER_BASE_URL, AI_BACKUP_PROVIDER, AI_BACKUP_MODEL, HOST_REPORT_EMAIL added (ORGANIZER_EMAIL and GEMINI_KEY_TIER were already there); PROVISION_CALLBACK_SECRET removed.
- `settings.php`: `$settings['localnodes_host_report_email']` from HOST_REPORT_EMAIL; `$settings['localnodes_ai_backup']['provider'|'model']` from AI_BACKUP_PROVIDER / AI_BACKUP_MODEL (each key only when set); `$config['ai_provider_openrouter.settings']['base_url']` from OPENROUTER_BASE_URL (http/https URLs only). All env-only, each only when non-empty. `compose-env.test.sh` now runs the real file under php and asserts each mapping.
- Retry reuse: the create call sends `description: "ln-provision:{provision_id}"` for sign-up runs. "Check subdomain availability" reuses the single holder of the FQDN on attempt 2 when its description matches (exports APP_UUID and REUSE=true); any other case fails with `subdomain_taken`. "Create Coolify application" has `if: env.REUSE != 'true'`. The deploy call already used `force=true`. No application is ever deleted (the only DELETE calls are env-var rows under `$ENVS_URL`, and a test enforces that).

## Task Commits

0. **Harness repair (Rule 3):** `71b1a1d` (test) - Ruby-or-Python reading of compose, relayer-key check against its own service, two stale cases fixed
1. **Task 1 (tracer): manifest values, write-once keys, ack, compose and settings** - `62ffa39` (feat); 163/0 and 83/0
2. **Task 2: retry reuse** - `1a3efb6` (feat); 184/0 and 83/0

**Plan metadata:** the docs commit that adds this file.

## Red evidence

New cases were written first and seen failing: after the Task 1 tests, 22 FAIL lines in `provision-workflow.test.sh` (secret flag, per-provision token, ack, shared secret, key never printed) and 24 in `compose-env.test.sh` (each Phase 23 name missing from compose, the shared secret still listed, four settings.php mappings absent). After the Task 2 tests, 8 FAIL lines (reuse, description, create `if`, kept secrets, unreadable list). Mutations of the finished code each turn the matching cases red: dropping the secret flag, echoing the key, verifying a write-once key by value, sending the ack before the read-back, writing the shared secret into the container, reusing any holder, reusing on attempt 1, adding an application DELETE, regenerating secrets on reuse, making the create step unconditional, re-adding PROVISION_CALLBACK_SECRET to compose, and renaming each settings.php key.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] Ruby is not installed on desktop-dev; compose-env.test.sh could not run**
- **Found during:** baseline run
- **Fix:** `env_keys` reads the compose file with Ruby or Python+PyYAML, as 23-03 did for the workflow test.
- **Files modified:** `scripts/ops/tests/compose-env.test.sh`
- **Commit:** `71b1a1d`

**2. [Rule 1 - Bug] Three cases failed at baseline after the 25-09 merge**
- **Found during:** baseline run
- **Issue:** `compose-env.test.sh` demanded SPONSOR_RELAYER_PRIVATE_KEY in the opensocial service, but 25-09 puts it only in the relayer service on purpose; two `provision-workflow.test.sh` cases were stale (see Baseline).
- **Fix:** the relayer key is checked against `gas-sponsor-relayer.environment`; the mask-ordering case looks for `${TOKEN}`; the persistent-409 case uses the first key that is really missing.
- **Files modified:** both test scripts
- **Commit:** `71b1a1d`

**3. [Rule 1 - Bug] A reused app would lock itself out of its database**
- **Found during:** Task 2 design
- **Issue:** the plan says to re-apply the env on reuse, but the env step generates fresh DB_PASSWORD, DB_ROOT_PASSWORD, DRUPAL_HASH_SALT, DRUPAL_ADMIN_PASS and relayer key/token every run. MariaDB reads its passwords only when the volume is created, so a retry after a half-finished attempt would hand the app credentials its database does not accept (an `install_timeout`, then a second failure and a refund).
- **Fix:** `pick_secret` keeps the value the reused app already holds unless it is still empty or the compose default; a fresh app always gets new values. Kept values are masked.
- **Files modified:** workflow, test script
- **Commit:** `1a3efb6`

**4. [Rule 2 - Missing critical] Extra guards**
- An OpenRouter site with a platform key source is refused before any write; a sign-up run with no per-provision token fails before any write; an application list that is not JSON now fails with `coolify_unreachable` instead of reading as "free" (it had to be parsed to find the holder's description anyway); the per-provision callback token is stored write-once too.
- **Commit:** `62ffa39`, `1a3efb6`

**5. [Rule 3 - Blocking] fake-curl.py edited (not in the plan's file list)**
- The fake now stores the secret flags, hides a write-once value on read (as Coolify does, so only a presence check can pass), and answers the ack and the reuse/foreign/dup/garbage application lists.
- **Commit:** `62ffa39`, `1a3efb6`

**Total deviations:** 5 (2 blocking, 2 bugs, 1 missing-critical group). **Impact:** deviation 3 changes the env step's behavior on reuse beyond "PATCH is idempotent"; it is needed for the plan's own goal (a retry that can finish a half-made site).

## Issues Encountered

- The platform key is still written with no secret flag when the organizer brought none (today's behavior), as the plan says.
- A reused app keeps existing secrets only if Coolify returns their values to the token; the existing `read:sensitive` requirement already covers that.

## Interim state and hand-offs

- **docker/entrypoint.sh (23-12)** still reads `PROVISION_CALLBACK_SECRET` and `STRIPE_SESSION_ID` (lines 147-150). Neither is in the container any more (23-03 dropped STRIPE_SESSION_ID, this plan drops the secret), so entrypoint callbacks stay silent until 23-12 switches them to PROVISION_ID, PROVISION_ATTEMPT and PROVISION_CALLBACK_TOKEN. `compose-env.test.sh` already expects PROVISION_CALLBACK_TOKEN under "entrypoint variables".
- **23-25** must serve `POST /api/provision-manifest/ack` for the contract used here: `Authorization: Bearer <per-provision token>`, JSON body `{"provision_id": "..."}`, 200 whether or not a sealed key existed.
- **23-16** must confirm on its lane that the OpenRouter provider's config object is really named `ai_provider_openrouter.settings` with a `base_url` key. This executor could not check: the module is not installed here and the plan says offline. The name follows the `<module>.settings` convention already used in `settings.php` (`ai_vdb_provider_qdrant.settings`) and research §Q10's schema (`api_key`, `base_url`). The mapping is inert while the module is absent. Related: a custom `OPENROUTER_BASE_URL` also receives the organizer's key as the bearer, so it is a runbook-only, per-instance value (no sign-up screen sets it).
- **23-05** reads `Settings::get('localnodes_host_report_email')` and **23-10** reads `Settings::get('localnodes_ai_backup')` as `['provider' => ..., 'model' => ...]`; both keys are set only when the variable is non-empty, so a half-configured backup shows only one key (23-10 already requires both).
- Not verified live: Coolify hiding `is_shown_once` values on read (research A13) and `description` being accepted on create (research cites Coolify 4.1.0 `ApplicationsController.php:160`). The presence-only check works whether or not the value is hidden.
- `install-config.test.sh` still needs Ruby and fails here; no CI job runs these scripts.

## Known Stubs

None.

## Threat Flags

None beyond the plan's register. T-23-27 (key write-once, presence-only verify, masked, ack), T-23-28 (container holds only its own token) and T-23-29 (reuse only on a matching description, never delete, foreign app fails closed) are mitigated and covered by contract cases.

## User Setup Required

None.

## Next Phase Readiness

Ready for 23-12 (entrypoint callbacks on the new names), 23-16 (OpenRouter submodule) and 23-25 (manifest and ack endpoints).

## Self-Check: PASSED

- `.github/workflows/provision-instance.yml`, `docker-compose.yaml`, `html/sites/default/settings.php`, `scripts/ops/tests/provision-workflow.test.sh`, `scripts/ops/tests/compose-env.test.sh`, `scripts/ops/tests/fake-curl.py` exist and are committed.
- Commits `71b1a1d`, `62ffa39`, `1a3efb6` are on `main`; `git rev-list --count 59b88fb..HEAD` before this file was 3.
- `bash scripts/ops/tests/provision-workflow.test.sh`: passed 184, failed 0. `bash scripts/ops/tests/compose-env.test.sh`: passed 83, failed 0.
- Acceptance: `grep -c is_shown_once` workflow 3 (>=1); `grep -c PROVISION_CALLBACK_SECRET docker-compose.yaml` 0; `grep -c localnodes_host_report_email settings.php` 1; `grep -c 'ln-provision:'` workflow 3 (>=2). `php -l settings.php` clean.
- STATE.md, ROADMAP.md, REQUIREMENTS.md and `.planning/config.json` untouched; nothing pushed, no workflow dispatched, no Coolify, GitHub or Stripe call made.

---
*Phase: 23-self-serve-onboarding*
*Completed: 2026-11-08*
