# Phase 2: Roles, role tokens and source of truth - Discussion Log (Assumptions Mode)

> **Audit trail only.** Do not use as input to planning, research, or execution agents. Decisions are in `02-CONTEXT.md`.

**Date:** 2026-11-24 (late)
**Phase:** 02-roles-role-tokens-and-source-of-truth
**Mode:** assumptions (`discuss-phase-assumptions.md` run directly, as for phase 1; see `../../GSD-RUN-LOG.md`)
**Areas analyzed:** role relations and source of truth; role catalogue and per-kind trees; lifecycle, reconcile and who pays; web3 off, site roles and private groups
**Who answered the gates:** nobody was present; the lane lead (second lead chat) decided each, with a reason (H6, H37).
**Todo matching:** `todo.match-phase 2` returned 157 keyword matches, almost all off-scope (relayer, export, pilot items); the phase-2 rows of `../../TODO-MAP.md` were used instead.

## Assumptions Presented (one `gsd-assumptions-analyzer`, opus; it read the pinned contrib releases in the `p253-templates` worktree and the lane branches with `git show`)

| # | Assumption | Confidence | Evidence (short) |
|---|---|---|---|
| P2-01 | Six relations; Group roles are the source; tokens mirror site → chain; roster separate | Confident / Likely | `MembershipQueue.php:89-127,336-366`; C253 D-09; p253 R-01 |
| P2-02 | Approvers: intent from the organiser role site → chain, authority on chain; sync off for the Community Safe after handover | Likely | `group_treasury.module:359-441`; `SignerSync.php`; p38 D-06; p41 D-10 |
| P2-03 | Member token mirrors roster ∩ linked wallet (one may-decide list) | Unclear | three lists today; G3; PITFALLS R1 |
| P2-04 | Connected outside groups: chain → site, display only | Unclear | v4 CONN-03; no CONN code; G1 |
| P2-05 | One shared catalogue; labels over capability roles; staff-name modules kept out | Likely | OS-FG group roles; phase 1 D-04; todo staff-role-names |
| P2-06 | O9: tree is template data, default member + proposer, branches only for on-chain authority | Likely | `HatsCodec.php:9-15`; `SetupPlanner.php`; `HatId.php:39` |
| P2-07 | Tokens depend on voting ready on a fund, not on kind | Confident | `readyRecord()`; `VotingSetupForm.php:237-248` |
| P2-08 | Weight stays strategy as data (D15) | Confident | `SafeGovernance.php:159-161` |
| P2-09 | Joining: D14 pre-selected, organisers approve, community pays | Confident | `MembershipQueue.php:27-52`; `MembershipRunner.php:447-457` |
| P2-10 | Leaving vs removal separated; account block never touches tokens | Likely | `MembershipQueue.php:192-210`; C25 D-05; SANC-04 |
| P2-11 | Lost wallet: new-wallet sign-in confirmed by organisers, batch swap | Unclear | `EthereumUserManager.php:210-213`; field locks; `onWallet()` |
| P2-12 | Periodic reconcile read, never auto-correct | Likely | `wears()`; `SignerSync`; p38 D-18 |
| P2-13 | Who pays each change | Confident / Likely | `MembershipRunner.php`; `SetupRunner.php`; `group_treasury.module:890-892` |
| P2-14 | Web3 off: Group roles and roster only | Confident | CLAUDE.md; C253:13; p40 D-20 |
| P2-15 | G1 holds only while nobody holds `administrator` | Likely | `localnodes_platform.module:163-165,714-718`; `.install:117-258`; OS admin roles |
| P2-16 | O10: non-public groups opt in to member tokens with a disclosure | Likely | `SetupApprovals.php:222`; `VotingSetupForm.php:318`; `isWearerOfHat` |

## Corrections Made (by the lane lead)

- **P2-02 → D-02 (Likely, corrected):** chose the analyzer's alternative (b): **approver is its own catalogue role**, not the organiser role; the first organiser becomes the first approver when the fund is created (F8). Reason: "runs the group" and "approves money" differ across kinds, and an organiser grant on the everyone-group after the handover must not propose a Community Safe owner (F32). Tonight unchanged (p38 keeps the organiser sync on practice).
- **P2-03 → D-03 (Unclear):** chose one may-decide list as the **end state**, with D14's pre-selection applied to that one approval, and the analyzer's alternative (a) (two lists shown together) as the **interim**. Reason: G3 and R1; C253 D-09's "no silent role-based roster grants" still holds because the approval is explicit.
- **P2-04 → D-04 (Unclear, corrected):** "display only" would not meet v4 CONN-03's "hats mapped to member, proposer and moderator roles"; chose **suggestions only**: a connected wearer is offered the mapped Group role, granted only on an organiser's approval; never auto-removed. Reason: keeps one source of site permissions (G1) and meets CONN-03.
- **P2-10 → D-10 (Likely, sharpened):** removal against a member's will is a group decision (D3; SANC-04) before the token is removed; leaving pre-selects removal.
- **P2-11 → D-11 (Unclear, corrected):** the analyzer proposed organiser confirmation of a new wallet; chose **a link to the account's verified email plus a new-wallet signature**, with no site role able to swap someone else's wallet. Reason: a site organiser who could swap wallets could take over a member's votes. Recovery that keeps the same address is checked first (unverified).
- **P2-16 → D-16 (Likely, extended):** added two guards: on-chain labels for non-public groups never carry the group's name, and secret groups cannot turn token voting on until that release lands (G11). Not filed with the owner: no public promise changes (H4 only if copy ever promises member privacy for voting groups).

All other assumptions confirmed as presented.

## External Research

Not run at discuss (H37: two subagents at a time; the phase-1 researcher was running). Carried to phase research (`02-RESEARCH.md`): Hats wearer listing and re-mint, sign-in recovery keeping the address, private or unlisted voting pages, relayer cost per mint.
