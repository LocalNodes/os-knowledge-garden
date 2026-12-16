---
phase: 20-production-baseline
plan: 03
subsystem: infra
tags: [vps, ssh, capacity, coolify, ops]

# Dependency graph
requires: [20-01, 20-02]
provides:
  - "VPS access path: ssh -o BatchMode=yes localnodes-coolify (Tom, 2026-11-04T20:21:44Z); the ~/.ssh/config alias vps is NOT used (wrong user and key)"
  - "First measured capacity row (section 4, 2026-11-04T20:22:49Z): 8 CPUs, 15613 MB total, 7231 MB available, /var/lib/docker 11G free"
  - "**Boot:** line: Boulder fits the decision rule (7231 >= 3072; load 0.90 < 8; disk only just above the 10 GB floor)"
affects: [20-04, 20-05, 20-06, 20-07]

actuals:
  tasks: 2
  commits: 3 (planning, local main): fab427f, 628058a, 2cb3a76

key-files:
  created:
    - .planning/workstreams/v4/phases/20-production-baseline/20-03-SUMMARY.md
  modified:
    - .planning/workstreams/v4/phases/20-production-baseline/OPS-DIAGNOSIS.md

key-decisions:
  - "Access: Tom first named the vps alias, which gave 'Permission denied (publickey)' because it points at a user and key removed after the May incident. He then asked whether the orchestrator could just use ssh to localnodes-coolify, and the orchestrator checked that read-only. All later shell work uses that host with BatchMode"
  - "No other SSH host was probed. Only read-only commands ran in this plan"

requirements-completed: []

coverage:
  - id: D1
    description: "Tom's VPS access path recorded (paraphrased) with UTC time"
    requirement: "OPS-01"
    verification:
      - kind: other
        ref: "OPS-DIAGNOSIS section 7 rows 2026-11-04T19:50:45Z 'VPS access path' and 2026-11-04T20:21:44Z 'VPS access path (update)'"
        status: pass
    human_judgment: false
  - id: D2
    description: "Measured capacity row and **Boot:** line"
    requirement: "OPS-01"
    verification:
      - kind: other
        ref: "OPS-DIAGNOSIS section 4 row 2026-11-04T20:22:49Z (nproc 8, load 0.90/0.83/0.98, 15613/7231 MB, / 31G, /var/lib/docker 11G) with a **Boot:** line"
        status: pass
    human_judgment: false
  - id: D3
    description: "Old Cascadia's running image and accounts above uid 13"
    requirement: "OPS-03"
    verification:
      - kind: other
        ref: "Not read: Cascadia nc8w0oogcc0ws48g04s00swo was stopped for PHP2Shell (8.3.31) before shell access existed, then deleted under option B (section 8, 2026-11-05T01:18Z). Section 2 keeps that row as UNVERIFIED"
        status: fail
    human_judgment: true
---

# Phase 20 Plan 03: VPS access and capacity Summary

**Claude reaches the VPS with `ssh -o BatchMode=yes localnodes-coolify`. The first measured capacity said Boulder fits. The old Cascadia's image and extra accounts were never read: Tom chose to delete it and install fresh, so the question no longer applies.**

## Performance

- **Started:** 2026-11-04T19:50:45Z (Tom's first access answer)
- **Completed:** 2026-11-04T20:22:49Z (first capacity row)
- **Tasks:** 2 (Task 1 was Tom's access decision)

## Accomplishments

- **Access path recorded.** The `vps` alias failed, then Tom gave root on the server's IP. Both answers are in section 7.
- **Capacity measured.** This ran with staging running and every other app stopped: 8 CPUs, load 0.90, 7231 MB available, / at 80% used, and /var/lib/docker with 11G free.
- **Boot rule applied.** Boulder fits (needs 3072 MB). Disk is the tight resource: /var/lib/docker is only just above the 10 GB floor.

## Task Commits

1. **Task 1: Tom chooses the access path.** `fab427f` recorded the first answer; `628058a` recorded the working path.
2. **Task 2: Measure and recommend.** `2cb3a76` added the capacity row, logged with the staging create.

## Deviations from Plan

1. **Measured with staging running, not Cascadia.** Cascadia had been stopped since 08:56Z for PHP2Shell, so the "with Cascadia running" baseline never existed. The row says what was running.
2. **Old Cascadia's revision label and uid 14 to 17 were not read.**
   - **Why:** Tom chose option B and gave the ephemeral-instances policy: nothing needs to be retained (section 7, 19:50:45Z).
   - **Result:** that app was deleted with its volumes (section 8, 2026-11-05T01:18Z), so neither question applies any more. Section 2's old Cascadia row stays UNVERIFIED for history.
3. **The capacity row sits after the "Not exposed by Coolify MCP" note,** not under the table header. A second table with 2026-11-05 rows was added during 20-07 prep (`12da9c1`).

## Issues / Open Items

- **Disk:** /var/lib/docker has only 11G free on 2026-11-05 (77% used), just above the 10 GB floor. Re-measure before any boot in 20-07.

## Self-Check: PASSED with one recorded gap

- Section 7 has both access rows with UTC times.
- Section 4 has numeric rows. The **Boot:** line is present.
- Gap: old Cascadia's image and accounts were never read (D3, moot after deletion).
