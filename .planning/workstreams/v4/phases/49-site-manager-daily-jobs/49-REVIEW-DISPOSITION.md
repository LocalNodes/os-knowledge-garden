---
phase: 49
review: 49-REVIEW.md
titles: json
findings:
  - id: WR-01
    severity: warning
    disposition: open
    title: "Report-notice sweep runs unguarded inside membership and content hooks"
  - id: WR-02
    severity: warning
    disposition: open
    title: "Consensus group-page blocks are patched by a runtime config override, against the project's config rule"
  - id: WR-03
    severity: warning
    disposition: open
    title: "The \"cards\" phone layout in the group Reports page is unreachable code"
  - id: WR-04
    severity: warning
    disposition: open
    title: "`array_diff()` over `#validate` converts callables to strings"
  - id: IN-01
    severity: info
    disposition: open
    title: "Report list drops rows in PHP that the SQL filter kept, and logs a warning on every view"
  - id: IN-02
    severity: info
    disposition: open
    title: "Roster page still titled \"Roster\" while its tab and link say \"The people who decide\""
  - id: IN-03
    severity: info
    disposition: open
    title: "AI egress tracer installs `bpftrace` from apt unpinned and duplicates the self-test address"
  - id: IN-04
    severity: info
    disposition: open
    title: "Dev script interpolates a CLI argument into PHP code"
open: 8
total: 8
recorded: 2026-11-28T20:07:58.883Z
---

# Phase 49: Code Review Disposition

| Finding | Severity | Disposition | Source |
|---------|----------|-------------|--------|
| WR-01 | warning | open | - |
| WR-02 | warning | open | - |
| WR-03 | warning | open | - |
| WR-04 | warning | open | - |
| IN-01 | info | open | - |
| IN-02 | info | open | - |
| IN-03 | info | open | - |
| IN-04 | info | open | - |

Dispositions: `open` (recorded, not yet triaged), `fixed`, `skipped`, `deferred`.
Set `deferred` by hand and put the reason in the Source cell; both are preserved. A `|` in the reason is kept as prose and escaped on the next run.
Re-running the gate keeps every row it can. A row the current review no longer reports is kept and its Source cell flagged, so a finding does not leave this record silently. ONE exception: when a finding id is REUSED by a different finding, the earlier decision cannot keep a row — the id is taken — and it is dropped. A RECORDED decision (anything but `open`) is named on the console when that happens; a row still at `open` is replaced silently, because `open` records no decision to lose.
