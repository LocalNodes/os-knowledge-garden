---
phase: 20-production-baseline
plan: 07
subsystem: infra
tags: [coolify, ops, audit, staging]

# Dependency graph
requires: [20-06]
provides:
  - "Every instance has a recorded disposition: boulder, cascadia, staging running 0282227; portland and localnodes-dev kept stopped; live and demo2 gone; app.localnodes.xyz left as the proxy fallback"
  - "Staging pxohyvk52ckzqoxlbiloi2qr redeployed on 0282227 (12 drupal/ai updates), smoke 4/4"
  - "OPS-DIAGNOSIS **Short answer:** written; adapted phase audit passes"
affects: [24]

actuals:
  tasks: 3
  commits: "planning, local main: 2f54376, a053e00, 0d3c61b, 74e082a, ed41984, d1575be, 241ba7a, plus the summary commit"

key-files:
  created:
    - .planning/workstreams/v4/phases/20-production-baseline/20-07-SUMMARY.md
  modified:
    - .planning/workstreams/v4/phases/20-production-baseline/OPS-DIAGNOSIS.md

key-decisions:
  - "Dispositions relayed by the orchestrator (2026-11-05): Portland and localnodes-dev keep stopped (Tom stopped them on purpose); live and demo2 retire with volumes (Tom approved going ahead on 2026-11-04, then told the orchestrator to go on 2026-11-05); staging redeploy on 0282227 (orchestrator's technical call); app.localnodes.xyz nothing"
  - "Recorded at the orchestrator's request: the Boulder and Cascadia image updates without a staging pass were ruled by the orchestrator, not Tom"
  - "Phase audit adapted (orchestrator OK), see Deviations"

requirements-completed: [OPS-01, OPS-02, OPS-03]

coverage:
  - id: D1
    description: "Each remaining instance and app.localnodes.xyz has a section 7 disposition and a section 8 row"
    requirement: "OPS-03"
    verification:
      - kind: other
        ref: "Section 7 rows 2026-11-05T12:10Z (six dispositions); section 8 rows: staging redeploy 12:06Z, portland and localnodes-dev kept stopped 12:10Z, app.localnodes.xyz 12:10Z, live and demo2 found already deleted 12:12:10Z"
        status: pass
    human_judgment: false
  - id: D2
    description: "Phase audit passes"
    requirement: "OPS-01"
    verification:
      - kind: other
        ref: "Adapted Task 3 audit: all eight sections, six inventory ids, numeric capacity, Cascadia digest + 40-hex revision, staging PASS on its running revision 0282227e36710d632061b2629e76d6ab05532b47, short answer written, no section 8 row without approval, no secret-shaped values"
        status: pass
    human_judgment: false
  - id: D3
    description: "Plain-language short answer"
    requirement: "OPS-03"
    verification:
      - kind: other
        ref: "OPS-DIAGNOSIS line 5 **Short answer:** covers running instances and image, smoke, Cascadia, stopped instances, app.localnodes.xyz, open items"
        status: pass
    human_judgment: true
---

# Phase 20 Plan 07: Dispositions and phase audit Summary

**Boulder, Cascadia and staging all run `0282227` (PHP 8.3.36) and pass the smoke check 4/4. Portland and localnodes-dev stay stopped. The two old open-social-coolify apps (`live`, `demo2`) were approved for deletion, but they were already gone when this session went to delete them, and nothing of theirs is left on the server. The phase audit passes with three checks adapted, and the short answer is at the top of OPS-DIAGNOSIS.**

## Performance

- **Started:** 2026-11-05T12:05Z (questions sent to the orchestrator)
- **Completed:** 2026-11-05T12:15Z
- **Tasks:** 3

## Accomplishments

- **Dispositions (Task 1)** were relayed by the orchestrator. They are recorded as six section 7 rows, plus a note on who ruled the image path.
- **Staging (Task 2)**, redeployed without a reinstall:
  - The deploy finished at 12:07:27Z.
  - Coolify took the compose file from `e4ea062` (#42, PHP-only, not in this image). The `IMAGE_TAG` pin decided the image.
  - updb ran 12 real drupal/ai 1.3 → 1.4 updates cleanly. `allowed_hosts = ["staging.localnodes.xyz"]`.
  - Smoke 4/4 at 12:08:12Z, after one run that caught the 503 fallback before the container was healthy.
  - The old Gemini key was left unchanged.
- **Portland, localnodes-dev, app.localnodes.xyz:** each has a no-change row.
- **`live` and `demo2`:**
  - **What was found:** `get_application` said "Application not found", and `list_applications` no longer lists them. Over ssh: 0 containers, 0 volumes, and no app directory for either uuid.
  - **Logged as:** "found already deleted". This session deleted nothing, and Tom saw no confirmation prompt from it.
- **Short answer and audit (Task 3)** were done after the dispositions.

## Deviations from Plan

1. **Audit adapted** (the orchestrator said "adapt the three checks"):
   - **Approval check:** now scoped to section 8. Before, it scanned every table, and sections 6 and 7 use other column layouts.
   - **Email check:** no longer flags the addresses the doc records on purpose: the sender `noreply@…`, Tom's test inbox, and the reserved demo domain. The secret patterns are unchanged and still match nothing.
   - **Staging check:** now compares against staging's current running revision, read from the container. The plan compared against the old VERIFIED IMAGE row, which assumed a staging gate the phase stopped using.
2. **`live` and `demo2` were not deleted by this plan.**
   - **Who and when:** the orchestrator session (fresh3-64) deleted both with their volumes at 2026-11-05T01:26:16Z and 01:26:17Z. Tom had approved going ahead and accepted the confirmation prompts.
   - **Why they came back to this plan:** the orchestrator lost track of that and asked for them again. This session found them gone and deleted nothing.
   - **Record:** late rows for both deletes were added to section 8 at 12:16Z, correcting the 12:12:10Z rows.
3. **Rows inserted out of their tables** in commit a053e00. They were moved back in 0d3c61b, with no content changed.

## Issues / Open Items

- **PR #43** (in review): the image ships an empty, www-data-owned `/var/www/html/config/sync`, which clears the `[error]` on every updb. Unsetting `config_sync_directory` was ruled out: at runtime core reports "Not present" as an error too.
- **PR #36** (link-filter hardening): correction, not in review; merged by the orchestrator at 2026-11-05T08:57:24Z as 7cce67c, so it is in the running 0282227 image.
- **Disk:** /var/lib/docker has 11 GB free (77% used). Only 1.6 GB is reclaimable, so no prune was proposed (orchestrator).
- **Pre-existing install-log errors** (sendmail before the SMTP transport; social_demo missing post uuid ×5): filed as backlog note `.planning/todos/pending/2026-11-05-fresh-install-log-errors.md`.

## Self-Check: PASSED

- Every instance in section 1 has a disposition and a section 8 row.
- The adapted audit prints nothing except PASS conditions.
- No secrets in the doc. Only marker lines were quoted from logs.
