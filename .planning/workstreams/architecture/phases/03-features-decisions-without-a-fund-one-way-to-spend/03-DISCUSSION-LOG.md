# Phase 3: Features, decisions without a fund, one way to spend - Discussion Log (Assumptions Mode)

> **Audit trail only.** Do not use as input to planning, research, or execution agents. Decisions are in `03-CONTEXT.md`.

**Date:** 2026-11-24 (late)
**Phase:** 03-features-decisions-without-a-fund-one-way-to-spend
**Mode:** assumptions (`discuss-phase-assumptions.md` run directly; see `../../GSD-RUN-LOG.md`)
**Areas analyzed:** feature matrix and switches; decisions with no fund or web3 off; one door, decision link, allowance and enforcement; the paused cards; D19 feed and privacy guards
**Who answered the gates:** nobody was present; the lane lead decided each, with a reason (H6, H37).

## Assumptions Presented (one `gsd-assumptions-analyzer`, opus; pinned contrib read in the `p253-templates` worktree; lane branches read with `git show`)

| Area | Assumption | Confidence |
|---|---|---|
| Features | One feature-access service reading the set-up record, guarding routes, tabs, blocks, workers, search, assistant | Confident |
| Features | A fund holding money is only paused; decisions stay on while a fund is on or paused | Likely |
| Decisions | `localnodes_consensus` is every group's engine; Snapshot is one method behind one "Propose a decision" door | Likely |
| Decisions | O8: a site-side majority method; Snapshot without a fund rejected | Likely |
| Decisions | One read seam extending 25.3 R-02 for every consumer | Likely |
| Spend | The shared check is p39's `DirectPaymentRule`; every direct route listed calls it | Confident |
| Spend | Decision link as a linkage record on the payment side; spent-total rules | Likely |
| Spend | Allowance a per-group record; no site setting can turn it on | Likely |
| Spend | FEAT-05: only the threshold and the Reality module are on chain; the rest is site-only; wording rule | Confident |
| Cards | Both paused cards resume in v4 phase 39; phase 44 takes the decision check; form merge and on-switch unowned | Likely |
| Feed | Proposal item, page and comments follow the proposal's own visibility; none covered by today's guards; two leak paths | Confident (gaps) / Likely (design) |
| Feed | One activity per proposal, group always set, link-only notices, new comment type kept from the assistant | Likely |

## Corrections Made (by the lane lead)

- **Allowance (Likely):** kept the analyzer's design and made the conflict with p39 D-04/D-22 a build-guidance fix the same night (site config may hold only suggested values). The lane's own earlier guidance line "read the default from config, not code" was the likely source and is corrected.
- **Decision link (Likely):** chose P39 D-16's plug-in (a linkage record) over the lane's earlier "phase 39 leaves the columns".
- **Feed item content (Likely):** kept kind, title, proposer, status and amount on the item, with notices link-only (D12 governs notices, not stream items); the analyzer's alternative (a), link-only items, was not taken because D19 asks for transparency.
- **Unowned work (Likely):** the one "Propose a payment" form and the allowance on-switch are proposed as a v4 phase after 44 (V4-NOTES), the chief to decide, instead of being pushed into 44.
- **Meetup fund:** offered, off at start; FEATURES §5.1's "ON small" not taken; the name "Evening costs" waits for his look.
- **F31:** the analyzer found it is a recommendation, not a ruling; the record says so.

All other assumptions confirmed as presented.

## Done the same night because of this analysis

- BUILD-GUIDANCE §2, §3, §6 revised (commit `47dc6d33`), chief told (msg_f02b33fe5836); chief ruled one feed item per decision, owned by p43 (msg_2c762a2c382d).
- `../../FINDINGS-FEED-GUARDS-1124.md` for the chief: no exposure found today; both leak paths HIGH for phase 43 if proposal activities lack their group.

## External Research

Not run at discuss (two-agent cap). Carried to phase research: on-chain guard choice; whether p39's rule is enough as the pre-send hook; fundless majority semantics; exactly-once execution by the Reality module; unread Open Social stream classes; unlisted proposals on the voting service.
