# Phase 1: Kinds, templates and the group record - Discussion Log (Assumptions Mode)

> **Audit trail only.** Do not use as input to planning, research, or execution agents. Decisions are in `01-CONTEXT.md`.

**Date:** 2026-11-24
**Phase:** 01-kinds-templates-and-the-group-record
**Mode:** assumptions (`discuss-phase-assumptions.md`; the command's `--assumptions` flag routes to the list-only workflow, which writes no file, so the writing workflow was run directly)
**Areas analyzed:** kinds model and set-up record; group vs community templates; labels, shapes and wording; privacy, nesting, change of kind, moving site
**Who answered the gates:** nobody was present; the lane lead decided (H6, and H37 "reduced bike shedding"), each with a reason.

## Assumptions Presented (by a `gsd-assumptions-analyzer`, opus)

| Area | Assumption | Confidence | Evidence |
|---|---|---|---|
| Kinds | One `flexible_group`, kind as data, K3 escape (ARCH-05 working assumption) | Confident | `GuideController.php:171`; `OrganizerCommands.php:293,314,412-444`; core `ContentEntityBase.php:1448-1460` |
| Kinds | Separate revisioned set-up record per group | Likely | C253 D-03; BUILD-GUIDANCE §4; `GuideController.php:177-190` |
| Kinds | Web3 off: "not available", never errors | Confident | A9; CLAUDE.md |
| Templates | Group template entity contents; thin community template; owning-level table | Likely | schema `:17-80`; templates; todo umbrella `:22` |
| Templates | Template changes never reach a live group | Likely | C253 D-03; D3; F24 |
| Templates | Applied in-site on a gentle screen; advanced path edits the record | Likely | U8, U11, C253 D-02, MEETUP-DEFAULTS |
| Wording | Two-axis label mapping reusing COMMUNITY-LABELS-TO-SHAPES-1112 | Likely | G8, E2, FEATURES §4.1 |
| Wording | Per-kind wording in templates; neutral interim | Likely | `GroupTour.php:45-54`; BUILD-GUIDANCE rule 1 |
| Wording | Mockup is wording only, three frames | Likely | H6, H13, KIND-05 |
| Privacy | One privacy service, deny unknown types | Likely | three deciders disagree (module, subscriber, ReportAudience) |
| Privacy | "Private" = visibility + join + item default; secret is opt-in | Likely | `module:193-194`; D-17 |
| Nesting | Parent link as a group relation (ggroup), not a field | Unclear | STACK area 1; SUBGROUP-FIT; ARCHITECTURE §3.4 disagrees |
| Kind change | New record version plus item-by-item preview | Likely | D3, C253 D-03, FS2 |
| Move (X5) | Fund re-linked, record travels, members invited, private items encrypted | Unclear | X5; GROUP-MOVE-PLAN-1112 |

## Corrections Made (by the lane lead)

- **Nesting (Unclear):** chose the group-relation parent link and **no `parent` field** on the set-up record. Reason: one source of truth for the tree; ARCHITECTURE §3.4's field would duplicate a later ggroup relation.
- **Moving a group (Unclear):** chose authorisation by **the leaving group's own decision** under its rule-change rule, with the site organiser notified and unable to block. Reason: X5's intent (a group can leave with its fund); D3 routes a group's biggest decisions through its own rule-change rule.
- **Market noun:** interim "vendor" (code), "Stall" offered in the mockup.

All other assumptions confirmed as presented.

## External Research

Not run: the four flags (second type behaviour, tab hide point, spikes S2 and S3) are needed only if a K3 exception, `group_permissions` or nesting is proposed; they go to phase research (`01-RESEARCH.md`) as open flags. Settled during analysis: a group's type can never change (core bundle read-only).
