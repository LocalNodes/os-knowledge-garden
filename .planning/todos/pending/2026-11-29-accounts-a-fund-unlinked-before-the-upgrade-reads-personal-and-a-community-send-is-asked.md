priority: P1 | cluster: accounts

# Accounts: a fund unlinked before the upgrade reads "personal", and a community send is still asked

From reading, 2026-11-29; not run, not rated (rate it once a run shows it or rules it out). Money: the community's fees, the "End sponsorship" rule.

At 48836a8, `SafeTransactionController::executeSponsored()` refuses UNKNOWN and NOT_COVERED (lines 759-779) and then asks the fee account. PERSONAL is not refused on that path; it only gets its own sentence when the fee account is unavailable (lines 733-743). Update 9006 marks as a group fund only the records a group holds when it runs. So:

1. A group fund has voting set up, so voting's `registerGroup()` listed it with the fee service. The pinned service has no route that removes a fund.
2. The group unlinks it while the site still runs accounts alpha9.
3. The site is upgraded. 9006 leaves the record unmarked, so `forFund()` reads PERSONAL.
4. Its owner or an approver posts `{"sponsored": true}` to the send route. The fee account is asked and, since the service still lists the fund, pays.

What decides it: a run of these four steps on the candidate. The likely fix is one line: refuse PERSONAL in `executeSponsored()` the way NOT_COVERED is refused (send from your own wallet), plus a test. Check first whether any personal account is meant to be sponsored on purpose.

Applies to every release path that carries 48836a8 or the alpha12 coverage code.

## Shown and fixed on the candidate branch, 2026-11-29

Run: `GroupFundSendTest::testFundUnlinkedBeforeTheUpgradeGetsNoCommunitySend` on 48836a8 fails with "The fee account was asked nothing. Failed asserting that 1 is identical to 0." (`~/executor-runs/old-record/red-48836a8-personal.txt`). The fee account was asked once. The state the test starts from (unmarked after update 9006) is the one `GroupFundPaymentReadersTest::testUpdateMarksTheFundsGroupsHold` shows.

Fix: accounts branch old-failure-record-not-trusted, a82ed9a. `executeSponsored()` refuses PERSONAL before asking the fee account ("The community's network fee account pays only for a group's fund. Send this payment from your own wallet."), as PaymentView's rule says. Not released. Gate: suites and Codex twice.
