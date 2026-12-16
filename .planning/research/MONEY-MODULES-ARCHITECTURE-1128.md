# The four money modules: one read-only architecture pass (28 November)

What was read: the published releases, safe_smart_accounts 1.0.0-alpha12 (2ff1193), group_treasury 1.0.0-alpha10 (3d00ff9), safe_governance 1.0.0-alpha5 (d38f964), gas_sponsor 1.0.0-alpha1 (7667bd0), exported from the module hubs. Sol (Codex, read-only sandbox) did the reading; its full answer with every file and method is `.chief-reviews/money-architecture-sol.md` in worktree p441-setup-leak-run (brief beside it). **Everything here is from reading; nothing was run and no code changed.** The money lead checked one point by search (seam 1, below).

**Verdict:** keep the four-module split. The weakness is not size but ownership: several money rules live in two or three places, and the modules meet at seams no test crosses with the real modules installed.

## Sound: keep as it is
- Amounts as exact values with their unit (`Value/TokenAmount`, `Wei`), no floats.
- Approvals checked on the server against the chain's current owners and the expected message (`SignatureVerifier::verify()`, `verifySafeMessage()`).
- Reading proof apart from applying it (`ReceiptVerifier::execution()` vs `ReceiptStatusUpdater::applyExecution()`).
- One read-only chain client that checks the chain and tells a failed transport from a node's answer (`Rpc/EthRpcClient::call()`); voting already uses it.
- Last good reading kept apart from a fresh read (`SafeSnapshotService`, `ChainSnapshotStore`, `SnapshotResult`): fine for display; sending must read fresh.
- Shared payment building (`group_treasury` `TreasuryPaymentBuilder`, reused by voting's payment proposal form) and one payment page and row (`PaymentView::page()`, `row()`).
- Fund creation as one durable intent under a group lock, saved before the call (`SponsoredFundCreation::start()`, `retry()`, `check()`; gas_sponsor `FundCreation`): **the model the other sends should follow.**
- The pass rule as one pure function with shared vectors (`PassRule::outcome()`), and the host-power check kept separate (`HostPowerCheck::check()`).

## Merge: one owner per rule (the modules stay separate)
1. **Whether a payment may be sent:** `PaymentState::evaluate()` (fresh chain state for a send) becomes the one rule; `SafeTransaction::canExecute()` / `isNextExecutable()` (stored rows only) go, and the send route and voting's runners call one accounts send service. Today the two disagree: a used number the site hasn't seen as sent keeps later payments from sending (todo `2026-11-28-accounts-a-used-number-can-keep-later-payments-from-sending.md`).
2. **Which records are one fund:** `SameFund::ids()` is the one identity (chain and address); `GroupFundSendAccess::fundRecords()` has its own, and the next-number lock is per record (seam 3).
3. **Who sees a payment's details:** one accounts policy (from `GroupFundSendAccess::receivesPaymentDetails()`) answers for group pages, personal pages, entity access, the data routes and `TreasuryReader`; today group_treasury's controller, `PaymentView::receivesDetails()` and the entity access hook each decide, and a caller can pass the answer in.
4. **Spending limits:** `DirectPaymentRule::spent()` stays the one allowance counter, with limits supplied by the group; decide on purpose whether voted payments (stored as voting proposals, not payments) count against it before any "spent" total is shown.
5. **The fee account's status:** gas_sponsor owns one status read with its time and failure state; voting's `SponsorStatusCache` and accounts' `SponsorCoverage::lastStatus()` (no age limit) read it instead of keeping their own copies. An old status must never become a reason to offer a member-paid send.
6. **Payment lists:** one batch read per fund in accounts, paged in storage; group_treasury's `paymentsList()` and `TreasuryReader::payments()` now evaluate the whole history per view.

## Delete (no real site exists, so nothing needs a migration)
- group_treasury `GroupRoleAssignSubscriber` and `GroupRoleRemoveSubscriber` (no subscribed events, empty handlers) and their service entries.
- accounts `SafeConfigurationService` change encoders and `calculateSignerChanges()` / `applyConfigurationChange()` (no callers); keep `detectConfigurationChange()` and `getSafesForSigner()`.
- Settings that control nothing: `ui.show_toolbar_link`, `ui.transactions_per_page`, `security.*`, `small_payment_suggested`, with their schema.
- The update functions `safe_smart_accounts_update_9001`–`9006`, `group_treasury_update_9001`–`9003`, `social_group_treasury_update_9001`–`9003` (move any index still needed into the install schema first; the register's rule that a published module ships a schema-only update for a new table applies after launch), and the six tests that pin only those upgrades.
- Small unreferenced methods: `parseSignerAddresses()`, `formatSignerLabel()`, `getTreasuryRelationship()`, `holdSlowAfter()`, governance `SendHolds::heldFor()`, the list builder's write-only `$hasGroupFundRows`.
- Not to delete: older Safe event layouts in `ReceiptVerifier` (they match contracts on chain, not old sites).

## The three riskiest seams
1. **Votes and direct payments.** The accounts module asks `FundVotingInterface`, `SmallPaymentAllowanceInterface` and `PaymentDecisionCheckInterface`, and ships "no vote" stand-ins. Checked by search on 28 November: no released module and nothing on site main implements them, so a fund that has voting set up still lets its approvers pay directly. That matches the plan (the voted-fund refusal ships off by default; phase 39 on main), so it is a known state, not a new bug, but nothing guards the day it is switched on. **Smallest safe change:** voting supplies the real implementation, and one contract test boots the real modules, makes voting ready, and checks proposing, the signing data, approving, the send precheck and the community's send.
2. **A held vote and the proof it was carried out.** `ExecutionPipeline::settleHeldExecute()` accepts the fund's generic module-success event, so a held vote A can be marked carried out by vote B's send from the same fund while A's payee is unpaid. **Smallest safe change:** proof bound to that vote (its question, hash and event index; for a native payment the transfer), and a wait for finality before real money. From reading, unverified; a wrong payment blocks, so the voting module's next tag waits for a run (todo `2026-11-28-voting-a-held-carried-out-vote-can-be-matched-to-another-votes-send.md`).
3. **One fund, several account records.** The next payment number is locked and counted per record, so two records of one fund can give two payments one number; one then fails or is replaced. **Smallest safe change:** the `SameFund` identity for the lock and the pending numbers; one test with two records (todo `2026-11-28-accounts-two-records-of-one-fund-can-take-the-same-payment-number.md`).

## First five changes, in order
1. Wire voting into the direct-payment rule, with the real-module contract test (before the refusal is switched on).
2. Bind a held vote's release to proof of that vote's own send; add the wrong-vote and finality tests.
3. Make `SameFund` the one fund identity and take the next number across every record of a fund.
4. Replace `canExecute()` / `isNextExecutable()` with the one send rule on fresh state.
5. One payment-details policy for every page, list and data route.
