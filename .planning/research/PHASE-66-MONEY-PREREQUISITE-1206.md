# Phase 66 money prerequisite: the earlier payment-rule work compared with the held safe-block base (2026-12-06)

This is read-only evidence. Nothing here changes code, releases or Phase 66 plans. No tests were run for this comparison.

## Why it is recorded here

The native GSD routes were checked first. `gsd-tools.cjs quick-tasks-append` writes STATE.md, which concurrent phases may not edit. A phase research route would write into Phase 66, which is gated. This file follows the precedent set by bfea34b7e (`MONEY-MODULES-ARCHITECTURE-1128.md`).

## Refs (full ids)

| Repo | Role | Id |
|---|---|---|
| safe_smart_accounts | held base (fee-release-accounts) | af76ea369edc4ddcabac9e8e8e6d203d2b3e5362 |
| safe_smart_accounts | earlier work from | 2ff1193c26ace5352672ea7ffadb4b9e50d0202c |
| safe_smart_accounts | earlier work to | d8018c389c1ad75c8a23c3c520a5d3941864ffdc |
| group_treasury | held base (fee-release-fund-on-alpha10) | 0e91dabe98ad8eb87910c3f83d673697ecde09b5 |
| group_treasury | earlier work from | 3d00ff96b054539f3422136641f3fbf6412042aa |
| group_treasury | earlier work to | fcc09912ff63ee5ad7d149faa056b880b376e6e4 |
| safe_governance | held base (fee-release-voting-on-alpha5) | 5a383097e38e86f8bef5a3313226a6cc5f72b2ab |
| safe_governance | earlier work from | d38f964c33141600f41cc31ba39de66328e685d1 |
| safe_governance | earlier work to | 2516674c24c9c328573b06bb3407efd3651784dd |
| fresh3 | earlier work tip | e44a5d96d6d1089f0974786336b7002d013db3bc |
| fresh3 | red stop test | 6c83f49e95e8ef529d3f9aa955d406a3460b5a57 |

In each repo the merge-base of the base and the earlier work is the published release.

## Divergence facts (git)

- Accounts: the earlier work nets to two files: `SafeTransactionService.php` (+34/−4, which reuses a payment number after a payment nobody approved is cancelled) and `NonceAfterCancelledPaymentTest`. It merges cleanly onto the base.
- Fund: 34 files. `git merge-tree` reports one conflict, in `tests/src/Kernel/TreasuryPaymentsTest.php` at the import block. Both sides also touch `GroupPaymentDetailsTest`, `GroupTreasuryKernelTestBase` and `NetworkNameVisibilityTest`.
- Voting: three files (`FundVoting.php`, the services entry and `VotedFundRefusalTest`). It merges cleanly.
- Commits present on only one side (earlier work / base): accounts 62/39, fund 47/8, voting 10/8.

## Verdicts

| Reviewer | Verdict | File |
|---|---|---|
| Codex, first | Not ready (as a foundation for linked actions) | `.chief-reviews/p66-money-prereq/codex-first.md` |
| Codex, second | Not ready (as a foundation for linked actions) | `.chief-reviews/p66-money-prereq/codex-second.md` |
| Gemini | Ready to build on, with the recommendation; the red stop test is a HIGH that must close first | `.chief-reviews/p66-money-prereq/gemini.md` |

All three read every delta against the base and found no new bypass of the safe-block rule, the lost-send rule or the retry/nonce/intent checks. Each brief carried the rating paragraph. Paths are relative to the p441-setup-leak-run checkout on the Linux desktop.

## Findings (from reading, unverified: no run)

1. **Saved stop still lets the original be sent.** fresh3 `localnodes_payment_decision` `LinkedPaymentDecisionCheck::checkStored()`, shown by the red ClearingTest.
   - Codex rated it MEDIUM twice, HIGH with real funds. Gemini rated it HIGH.
   - All three say it blocks linked actions.
   - It does not show two runs at one number. The risk is that later code treats "stop saved" as "original unpaid".
2. **Reusing the number of a cancelled unapproved payment does not check for a send hash, a hold or contradicting evidence.** Accounts `cancelledUnsignedAtOrAbove()`.
   - All three rated it LOW. No ordinary route was found.
   - Fix: require no hash, no hold and no contradiction record.
3. **The new payment-page frame does not reach sites that upgrade.** No new `social_group_treasury` update (Codex twice, Gemini). LOW, presentation only.
4. **Linking is not locked against a final approval** (Codex second). LOW, unlikely.
5. **The link check allows a link while a send is in flight or lost, or after a reverted failure** (Gemini). Rated MEDIUM; it meets the existing two-records seam. Gemini also flags:
   - `FundVoting::sameFund()` duplicates SameFund with a case-sensitive IN. LOW on MariaDB.
   - `GroupSmallPaymentAllowance::onlyGroup()` reads only one record. LOW.
   - Nonce fillers count cancelled unapproved rows. LOW.
6. **Test reconciliation** (Gemini). On the base, `LinkPaymentWaitingTest::testApprovedPaymentPathIsRefusedAtTheLink` needs a queued nonce read, and `GroupPaymentDetailsTest` keeps the delta's signature-clearing step.
7. **fresh3 divergence** (Gemini). `LinkedDirectPaymentRule` overrides `spent()` with the old "not failed" filter and no `@keyvalue`. That would undo the base's allowance fix.

## Known seams after reconciling

- **Voting not wired into the direct-payment rule:** closed by FundVoting when `safe_governance_group` is on (all three reviews).
- **A held vote matched to another vote's send:** open, unchanged.
- **Two records of one fund take one number:** open, unchanged.
- **Also still open, none made worse:**
  - duplicate payment and replacement intent;
  - lost-send recovery;
  - the two settlements from a latest-number read;
  - a used number blocking later payments.

## Recommendation (all three agree)

1. Build on af76ea3 / 0e91dab / 5a38309 and never on the earlier-work tips. Port the deltas onto them in this order: accounts, then fund, then voting.
2. Keep both sides of `TreasuryPaymentsTest`:
   - the base's not-yet-safe test, its block fixtures and its "Couldn't confirm" expectations;
   - the delta's heading assertions.
3. Keep the base's `SafeHeadStandIn` and the governance constraint `^1.0.0-alpha14`.
4. Harden the reuse of cancelled numbers.
5. Before any linked action is built, fix the saved stop and require the red test to pass unchanged.

## Prerequisite statement

The comparison has been reviewed: two Codex reviews and one Gemini review, each covering all three deltas against the exact base. The prerequisite for linked actions is **not met**, for two reasons:

1. The saved-stop refusal is open (red test 6c83f49e).
2. The reconciliation itself (branches, a combined suite run and a gate review of the merged code) has not been done. It stays gated with Phase 66.
