---
phase: 22-document-importer-cited-group-answers
plan: 06
subsystem: infra
tags: [docker, entrypoint, drush, ultimate_cron, search_api, worker, indexing]

# Dependency graph
requires: []
provides:
  - "docker/worker-loop.sh: a background loop that runs drush cron:unlock --all once, then every WORKER_INTERVAL (60 s) drush cron:run search_api_cron --force and drush cron, as www-data"
  - "Entrypoint fork of the loop just before exec apache2-foreground, on by default, off with WORKER_ENABLED=false"
  - "Dockerfile copy of the loop into /usr/local/bin (executable)"
  - "scripts/tests/worker-loop.test.sh: TAP shell test with a stub drush and stub su (no container needed)"
affects: [22-07, 22-13, KNOW-01, D-12, S5-stale-worker-alert, OPS-03, cascadia-rollout]

# Actuals (#2632)
actuals:
  tokens: 3300    # chars/4 over the realized diff: docker/ + scripts/ diff (10.4k chars) + RED evidence JSON (~3k chars)
  tasks: 2
  commits: 3      # measured: git rev-list --count plan_head_before..plan_head_after
plan_head_before: e7ffc965c48322d9b2791d37b40be5243133474d
plan_head_after: f120fb651d19e49514ac45787f46e08bc7234068

# Tech tracking
tech-stack:
  added: []
  patterns:
    - "Recurring background work in the image is a separate script forked by the entrypoint before exec apache2-foreground, with its own env contract and a WORKER_ENABLED kill switch"
    - "Shell scripts get TAP shell tests with stub binaries on PATH (stub drush, stub su), so the gsd RED-evidence classifier can read them"
    - "Worker logs carry only a UTC timestamp, the command and its exit code; drush output goes to /dev/null"

key-files:
  created:
    - docker/worker-loop.sh
    - scripts/tests/worker-loop.test.sh
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-06-red.json
  modified:
    - docker/entrypoint.sh
    - docker/Dockerfile

key-decisions:
  - "The worker is a separate script (docker/worker-loop.sh) rather than an inline subshell in the entrypoint, so it can be tested with a stub drush and has its own set +e"
  - "Drush output from the worker is discarded entirely (stdout and stderr), not just summarised: the bodies can carry members-only content titles (T-22-12)"
  - "The install-time 3x drush cron block is removed: ultimate_cron runs search_api_cron every 15 minutes, so the back-to-back passes indexed little; the worker's first pass does the indexing"
  - "KNOW-01 is NOT marked complete: the worker is one of four parts (upload route, batch, worker, extraction) and the requirement is a single checkbox"
  - "STATE plan pointer is not advanced: plans run out of order and 22-04 is still open"

patterns-established:
  - "Infrastructure loops: entrypoint fork + WORKER_ENABLED-style env switch + stub-drush shell test"

requirements-completed: []  # KNOW-01 is the plan's requirement, but it needs 22-07/22-13 and the upload route too; left open on purpose

coverage:
  - id: D1
    description: "Worker loop keeps running through a failing drush call: one cron:unlock --all, then search_api_cron --force and cron each pass, exit 0 after WORKER_MAX_ITERATIONS"
    requirement: KNOW-01
    verification:
      - kind: unit
        ref: "bash scripts/tests/worker-loop.test.sh (11/11 ok; 6 mutations of worker-loop.sh each caught)"
        status: pass
    human_judgment: false
  - id: D2
    description: "Default run-as goes through su -s /bin/bash www-data -c with HOME=/tmp, and su keeps the container env (A1)"
    requirement: KNOW-01
    verification:
      - kind: unit
        ref: "scripts/tests/worker-loop.test.sh#default run-as goes through su -s /bin/bash www-data -c with HOME=/tmp"
        status: pass
      - kind: integration
        ref: "docker run --rm -e PROBE_VAR=ok --entrypoint \"\" ddev/ddev-webserver:v1.24.6-fresh3-built su -s /bin/bash www-data -c 'printenv PROBE_VAR' -> ok"
        status: pass
    human_judgment: false
  - id: D3
    description: "Entrypoint forks the worker after the final drush cr and before exec apache2-foreground (WORKER_ENABLED defaults true, false disables); Dockerfile ships it; old 3x cron block gone"
    requirement: KNOW-01
    verification:
      - kind: other
        ref: "bash -n docker/entrypoint.sh && grep -q worker-loop.sh docker/entrypoint.sh && grep -q worker-loop.sh docker/Dockerfile && ! grep -q 'Running cron for vector indexing' docker/entrypoint.sh"
        status: pass
    human_judgment: false
  - id: D4
    description: "The worker indexes real imported pages on a deployed instance built from the new image"
    requirement: KNOW-01
    verification: []
    human_judgment: true
    rationale: "No image was built or deployed in this plan (production rule). Proven only on a deployed instance after Tom's OK and the rollout checklist below"

# Metrics
duration: 10min
completed: 2026-11-04
status: complete
---

# Phase 22 Plan 06: Background Worker Loop Summary

**The image now carries a background worker, forked by the entrypoint before Apache starts, that every 60 s runs `drush cron:run search_api_cron --force` and `drush cron` as www-data. It survives drush failures and clears stale cron locks at start. `WORKER_ENABLED=false` turns it off. A stub-drush TAP test covers it, and a probe confirmed that `su` passes the container env through. Nothing was built, pushed or deployed.**

## Performance

- **Duration:** about 10 min
- **Started:** 2026-11-04T18:22Z (ledger recorded 18:25:41Z)
- **Completed:** 2026-11-04T18:31Z
- **Tasks:** 2
- **Files modified:** 4 code files (+ 1 RED evidence record)

## Accomplishments

- `docker/worker-loop.sh`: `set +e`, required `DRUSH` (exit 2 when empty), `WORKER_INTERVAL` (default 60), `WORKER_MAX_ITERATIONS` (default 0 = forever), `WORKER_RUN_AS` (default `www-data`, empty = direct). One `cron:unlock --all`, then the two drush calls each pass.
- The entrypoint forks the loop after the final `$DRUSH cr` and right before `exec apache2-foreground`. It passes `DRUSH` explicitly because the variable isn't exported, and logs one line saying whether the worker started.
- Removed the install-time "Run cron 3x" block and left a one-line comment explaining why.
- The Dockerfile copies the loop to `/usr/local/bin/worker-loop.sh` and runs chmod on it, next to the entrypoint.
- A1 probe passed (output below), and a second in-image smoke run of the real script under real `su` also passed.

## Task Commits

1. **Task 1 RED: failing stub-drush test** - `6c70ea3` (test)
2. **Task 1 GREEN: worker loop script** - `c6f039d` (feat)
3. **Task 2: entrypoint fork, Dockerfile copy, 3x cron block removed** - `f120fb6` (feat)

## TDD Gate Compliance

- **RED (`6c70ea3`):** I wrote `scripts/tests/worker-loop.test.sh`, a TAP 13 test with 11 checks. It ran before `docker/worker-loop.sh` existed: exit 1, with 10 of 11 checks failing on assertions. The record is at `.planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-06-red.json`. `gsd_run check tdd-red-evidence` returned **`RED_EVIDENCE_OK` (target_test_failed)** for the target test "exactly one cron:unlock --all call". **Semantic assessment:** the target ran and failed on its planned assertion (expected 1 unlock call, got 0) for the intended reason, which is that the worker script was missing so the stub drush was never called. Check 7 (no drush output bodies in the log) passes vacuously in RED because nothing runs. The first two classifier runs returned INVALID_RED (invalid_record) for two reasons: unquoted YAML diagnostics made `tap-parser` treat them as non-TAP data, and a `FAIL:` prefix on the test names stopped the target name from matching. I fixed the test's output format only (quoted YAML, plus a `message: 'FAIL'` diagnostic) and reran. No assertion changed.
- **GREEN (`c6f039d`):** 11/11 ok, exit 0.
- **Mutation check (guard-test-proves-it-fires):** I made six mutations to `worker-loop.sh` and the test caught each one:
  - `set -e`: checks 1, 4, 5, 6, 8 and 10 fail
  - unlock removed: 2, 3, 6, 8, 9, 10
  - drush output no longer discarded: 7
  - `--force` dropped: 4, 8
  - `HOME=/tmp` dropped: 9
  - empty-DRUSH exit changed: 11
- **REFACTOR:** none needed.

## A1 Probe (su keeps the container env)

```
$ docker run --rm -e PROBE_VAR=ok --entrypoint "" ddev/ddev-webserver:v1.24.6-fresh3-built su -s /bin/bash www-data -c 'printenv PROBE_VAR'
ok
rc=0   (and the plan's `| grep -qx ok` form passed)

$ docker run --rm -e DB_HOST=mariadb -e GEMINI_API_KEY=<dummy> ... su -s /bin/bash www-data -c '...'
user=www-data home=/tmp DB_HOST=mariadb GEMINI_API_KEY_set=yes
www-data:x:33:33:www-data:/var/www:/usr/sbin/nologin
```

The extra smoke check ran the committed `worker-loop.sh` (mounted read-only) inside the same image with a stub drush, `WORKER_MAX_ITERATIONS=2`, real `su`:

```
[worker] 2026-11-04T18:28:37Z drush cron:unlock --all exit=0
[worker] 2026-11-04T18:28:37Z drush cron:run search_api_cron --force exit=0
[worker] 2026-11-04T18:28:37Z drush cron exit=0
... (second pass) ...
[worker] 2026-11-04T18:28:37Z stopping after 2 iteration(s)      worker_rc=0
stub log: www-data HOME=/tmp GEMINI=set args=-r /var/www/html/html --uri=http://localhost cron:unlock --all  (x5 calls, all as www-data)
```

The stub's `MEMBERS-ONLY-TITLE` output did not appear in the worker log. Load average was 3.45 / 4.88 / 5.96 before the probes. All containers were started with `--rm` and none are left behind. I didn't do a full `docker build` because the plan doesn't call for one and the stub tests cover the script. The production base image (`php:8.3-apache`, Debian) isn't on this machine, so A1 was proven on the DDEV webserver image, as the plan specifies. It uses the same Debian `su` (util-linux) and the same www-data nologin shell.

## Rollout checklist for Tom (before any instance gets an image with the worker)

This plan changed the image only. No image was built or pushed, nothing was deployed and Coolify was not touched. The worker reaches an instance on that instance's next deploy, and it is on by default.

1. **Tom's OK per instance.** No image with this commit goes to Cascadia, staging or any other instance until Tom approves that instance.
2. **Confirm nothing deploys on image push or merge.** Re-check the push route the way 20-01 did. Coolify's API doesn't expose the auto-deploy flag, so check that each target app's source is still `Public GitHub` (no GitHub App) and that `LocalNodes/os-knowledge-garden` still has 0 repo webhooks. Use read-only checks only. That way a merge to main or a GHCR push can't roll the worker out unasked.
3. **Run `drush queue:list` on the target instance** (`docker exec <container> drush queue:list` over SSH, read-only) before it gets the image. The first worker pass runs every overdue ultimate_cron job, including `activity_send_email_cron` through the Resend SMTP transport (RESEARCH Pitfall 6). Decide what to do about any backlog in `activity_send_email_worker` (and the `activity_creator_*` queues) before the worker drains it into real mail.
4. **Optional safe first deploy:** set `WORKER_ENABLED=false` in that app's env, deploy, check the instance, then flip it to `true` (or unset it) and redeploy. Expected log lines: `Worker loop disabled (WORKER_ENABLED=false).` or `Worker loop started (pid N, interval 60s).`, followed by `[worker] <UTC ts> drush ... exit=N` lines every 60 s.
5. **To turn it off later:** set `WORKER_ENABLED=false` and redeploy. `WORKER_INTERVAL` tunes the pace.

## Files Created/Modified

- `docker/worker-loop.sh` (new, 0755): the recurring cron and search indexing loop
- `scripts/tests/worker-loop.test.sh` (new): TAP shell test with stub drush and stub su
- `docker/entrypoint.sh`: worker fork before `exec apache2-foreground`; 3x cron block removed
- `docker/Dockerfile`: COPY and chmod of `worker-loop.sh`
- `.planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-06-red.json`: RED evidence record and classifier verdict

## Decisions Made

See `key-decisions` in the frontmatter. In short: the loop lives in its own script so it can be tested; drush output is discarded completely; the 3x cron block is gone; KNOW-01 stays open; the STATE pointer was not advanced past the open 22-04.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 2 - Missing Critical] The test also covers the `su` path, the log format and the empty-DRUSH exit**
- **Found during:** Task 1 RED
- **Issue:** The plan's behaviour list names the `su`/`HOME=/tmp` default and T-22-12 (no output bodies in logs), but the action only asked for call counts and exit 0.
- **Fix:** Added a stub `su` on PATH (scenario B), a `MEMBERS-ONLY-TITLE` marker that must not reach the log, a UTC-timestamp and exit-code log assertion, and the DRUSH-empty exit 2 check. 11 checks in total.
- **Files modified:** scripts/tests/worker-loop.test.sh
- **Committed in:** 6c70ea3

**2. [Rule 3 - Blocking] TAP output format adjusted so the RED classifier could read it**
- **Found during:** Task 1 RED
- **Issue:** The classifier rejected the first report: unquoted YAML diagnostics showed up as non-TAP data, and the `FAIL:` prefix in test names broke target matching.
- **Fix:** Added the `TAP version 13` header, single-quoted the YAML values, and moved "FAIL" into a `message: 'FAIL'` diagnostic line. No assertion changed. Re-classified as RED_EVIDENCE_OK.
- **Files modified:** scripts/tests/worker-loop.test.sh
- **Committed in:** 6c70ea3

**3. [Rule 2 - Missing Critical] Portable timeout guard in the test**
- **Issue:** A broken loop could hang the test, but `timeout(1)` isn't on stock macOS.
- **Fix:** Added a `run_bounded` helper that uses `timeout 20` when it's available and otherwise runs the command directly.
- **Committed in:** 6c70ea3

**Total deviations:** 3 auto-fixed (2 missing critical, 1 blocking). **Impact:** test-side only; the worker and entrypoint follow the plan as written.

## Issues Encountered

- `requirements.mark-complete KNOW-01` was deliberately not run. KNOW-01 is a single checkbox and still needs the upload route, batch tracking (22-07/22-13) and extraction.
- Root vs www-data file ownership: the entrypoint still runs `drush cr` as root before the fork. This isn't new. Apache already runs as www-data after the same step, and the `chown` steps run before `cr`. If root-owned twig cache files ever block the worker's cron, the fix belongs in the entrypoint order, not in the worker.

## Known Stubs

None. The stub drush and stub su exist only in the test's temp folder.

## User Setup Required

None now. The rollout checklist above applies at deploy time and needs Tom's OK.

## Next Phase Readiness

- 22-07 and 22-13 can rely on tracked items being indexed by the worker on deployed instances. Locally (no standing daemon in DDEV, 8 GB rule), tests run `ddev drush cron:run search_api_cron --force` explicitly.
- The S5 stale-worker alert (1 hour) sits well above the 60 s loop.

---
*Phase: 22-document-importer-cited-group-answers*
*Completed: 2026-11-04*

## Self-Check: PASSED

- Files: docker/worker-loop.sh, scripts/tests/worker-loop.test.sh, docker/entrypoint.sh, docker/Dockerfile, .tdd-evidence/22-06-red.json all present
- Commits 6c70ea3, c6f039d, f120fb6 are ancestors of HEAD; test re-run 11/11 ok
