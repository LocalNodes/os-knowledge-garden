---
phase: 20-production-baseline
plan: 06
subsystem: infra
tags: [coolify, cascadia, ops, mail, security]

# Dependency graph
requires: [20-05]
provides:
  - "Cascadia bxwe11liqsuf5eyhsy4a56vt on cascadia.localnodes.xyz, running 0282227 (revision 0282227e36710d632061b2629e76d6ab05532b47, PHP 8.3.36), smoke 4/4, client-IP check passed"
  - "Demo mail no longer reaches reserved addresses (#32) and goes out as noreply@demo.localnodes.xyz (#33)"
  - "Security bump in the running image: core 10.6.20, Open Social 13.0.2, simple_oauth 6.1.4, drupal/ai 1.4.11 (#34)"
affects: [20-07]

actuals:
  tasks: 3
  commits: "planning, local main: fab427f (answer), 868cef3, beaf2bb, 49a95da, aa3cb8f, 564cb63, d7394a5, 09cab58, e8c4022, 7723dee, 247b4a0, f73b02d; repo PRs #32 (eb447c0), #33, #34 (8a8fdc8), #35 (c777546)"

key-files:
  created:
    - .planning/workstreams/v4/phases/20-production-baseline/20-06-SUMMARY.md
  modified:
    - .planning/workstreams/v4/phases/20-production-baseline/OPS-DIAGNOSIS.md

key-decisions:
  - "Option B (delete with volumes, fresh install), no backup: Tom, 2026-11-04 (he said nothing needs to be retained and that instances are ephemeral, like docker containers); the backup task is superseded by the section 5 ephemeral policy"
  - "Cascadia was fresh-installed twice (4cf880a, then c777546 after #34 and #35) and redeployed once without reinstall (0282227), each step on orchestrator instruction"
  - "Reserved-mail bounces (Tom's Resend dashboard, 02:05Z) held Boulder and led to #32; the per-instance demo sender is #33"

requirements-completed: []

coverage:
  - id: D1
    description: "Tom's Cascadia answer recorded before anything changed"
    requirement: "OPS-03"
    verification:
      - kind: other
        ref: "Section 7 row 2026-11-04T19:50:45Z 'Cascadia path' = B (paraphrased) and 21:15:29Z go-ahead; first Cascadia change 2026-11-05T01:18Z"
        status: pass
    human_judgment: false
  - id: D2
    description: "Cascadia runs the current image, byte-identical revision check"
    requirement: "OPS-03"
    verification:
      - kind: other
        ref: "ssh docker inspect --format: .Image sha256:1838b956... = 0282227 config digest, revision 0282227e36710d632061b2629e76d6ab05532b47 (section 2)"
        status: pass
      - kind: other
        ref: "Plan rule 'only the revision staging passed with': NOT met for c777546 or 0282227; staging last passed on 1c99c01 and runs 4cf880a. Orchestrator-directed (section 7 2026-11-05T07:45Z, 08:35Z, 11:45Z)"
        status: fail
    human_judgment: true
  - id: D3
    description: "Cascadia smoke with chatbot after the change"
    requirement: "OPS-03"
    verification:
      - kind: other
        ref: "bash scripts/ops/smoke-instance.sh cascadia.localnodes.xyz at 2026-11-05T11:53:57Z: 4/4 PASS (11:53:20Z run hit Traefik 503 before the container was healthy)"
        status: pass
    human_judgment: false
  - id: D4
    description: "Admin password not the published one"
    requirement: "OPS-03"
    verification:
      - kind: other
        ref: "Option B: created by provision-instance.yml (runs 41947743518, 41996703798) with a random masked admin password"
        status: pass
    human_judgment: false
---

# Phase 20 Plan 06: Cascadia Summary

**Cascadia was deleted and installed fresh, as Tom chose (option B, no backup). It now runs `0282227` with PHP 8.3.36 and passes the smoke check 4/4 with linked chatbot sources. The image did not go through staging first: the orchestrator sent each new image to Boulder first, then Cascadia, checking it on each instance.**

## Performance

- **Started:** 2026-11-04T19:50:45Z (Tom's answer)
- **Completed:** 2026-11-05T11:53:57Z (smoke on 0282227); client-IP check passed afterwards
- **Tasks:** 3 (Task 2, the backup, superseded)

## Accomplishments

- **Delete attempts.** The first two MCP deletes (around 2026-11-04T21:0xZ) timed out on the confirmation and changed nothing. The third, at 01:18Z, removed the March-era app `nc8w0oogcc0ws48g04s00swo`, which had been stopped since 08:56Z for PHP2Shell.
- **Fresh install on `4cf880a` (01:29Z).**
  - **Passed:** PHP 8.3.36, and all pages returned 200.
  - **Mail check:** the reserved-domain bounce read-check (13 reserved users, 10 Resend 550s) led to #32.
- **Fresh install on `c777546` (08:49Z),** after #32, #34 and #35. The previous app `eexnxr5…` was deleted first.
  - dblog on, sender `noreply@demo.localnodes.xyz`, and 'administer consumer access settings' held by administrator only.
  - 138 reserved-recipient drops, 0 bounces, all 6 indexes full.
  - `allowed_hosts = ["cascadia.localnodes.xyz"]`. Smoke 4/4.
- **Redeploy on `0282227` (11:53Z),** with data kept.
  - Database updates: none pending.
  - Smoke 4/4 once the container was healthy.
  - The orchestrator's client-IP check passed over IPv4 and IPv6.

## Deviations from Plan

1. **No backup.** Tom's ephemeral-instances policy supersedes Task 2 (section 5). So there is no `Cascadia backup:` line and no rollback dump.
2. **Revision not taken from staging.** The plan said Cascadia may only get the revision staging passed with. That was not honored for `c777546` or `0282227`.
   - **Why:** the orchestrator sent each image to Boulder first, then to Cascadia, checking each on the instance itself (section 7, 2026-11-05 rows).
   - **Risk:** this is the plan's one-way door, and it went through on per-instance checks instead of the staging gate.
3. **Two fresh installs and one redeploy instead of one change.** Each followed a merged fix: mail guard, security bump, link filter, then trusted proxies.
4. **Admin password rotation** came from the workflow's random password at each creation, not from rotating an existing account.
5. **Approval cells.** Rows from 07:48Z onward were written without one. Correction row 2026-11-05T11:58Z supplies them.

## Issues / Open Items

- **config/sync requirements error** on every redeploy. Fix: PR #43, in review.
- **Pre-existing install-log errors:** sendmail runs before the SMTP transport exists, and `social_demo` logs "Entity post with uuid … doesn't exists" ×5. Filed as backlog note `.planning/todos/pending/2026-11-05-fresh-install-log-errors.md`.
- **Gemini quota.** All instances are on the free tier. Spacing out installs and redeploys helps.

## Self-Check: PASSED with recorded deviations

- Tom's answer (paraphrased) predates every Cascadia change.
- Cascadia's revision is compared as 40-hex (section 2), and smoke PASS is in section 6.
- Gap (D2, second check): there is no staging pass on the revision Cascadia now runs.
