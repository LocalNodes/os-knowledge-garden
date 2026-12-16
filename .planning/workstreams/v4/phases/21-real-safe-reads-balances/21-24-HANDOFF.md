# 21-24 cutover handoff (2026-11-06)

The executor stopped for the move to desktop-dev. The plan is NOT finished, and there is no SUMMARY yet.

## State
- **safe_smart_accounts** (21-real-reads): plan base `3bcbda9` (`.git/gsd-plan-head-before-21-24`).
  - `8c7965a` test: Task 1 RED. It adds SafeAccountManageFormTest (11 tests) and the hidden test module `safe_smart_accounts_save_failure_test`, which throws on the 2nd new payment's presave while State `safe_smart_accounts_save_failure_test.fail_second` is TRUE.
  - `14137a3` WIP: `SafeAccountFormTrait::buildSignersFieldset()` gets a `'defaults'` option, and `removeLabels($defaults)`. Backward compatible, but the full suite hasn't run on it yet.
- **group_treasury:** unchanged at `5df7a87`.
- **fresh3:** `f4cce86` holds the Task 1 RED evidence: tdd-red/21-24-task1-red.{json,xml,-console.txt}. 11 tests, 10 failures, 1 error (desktop run).
- **Tasks:** Task 1 has RED done and GREEN not written. Tasks 2 and 3 haven't started.

## Next: Task 1 GREEN, rewrite `repos/safe_smart_accounts/src/Form/SafeAccountManageForm.php` (design settled with the advisor)

1. **Services.**
   - Use `SafeAccountFormTrait` and `ErrorSummaryTrait`.
   - Inject:
     - `safe_smart_accounts.snapshot_service`
     - `safe_smart_accounts.transaction_service`
     - `database` (a Connection; never `\Drupal::database()`)
     - `group_treasury.treasury_service`, optional: `$container->has() ? get : NULL`, called duck-typed through `getGroupsForTreasury($safe)[0]->id()`. The test stubs it for group 7.
   - Delete the form's own `parseSignerAddresses` and `isValidEthereumAddress`; the trait has them.
2. **buildForm, for an active Safe.**
   - `#title` "Approval settings", cache tag `SafeSnapshotService::cacheTag()`, max-age 60.
   - Intro: "Choose who approves payments from this account, and how many must approve."
   - The right-now line comes from `snapshotService->current()`:
     - fresh: "Right now: needs @k of @n people|organizers to approve a payment."
     - failed read with an earlier record: "Last known: needs …"
     - never read: no line. Never show "0 of".
   - `buildSignersFieldset`:
     - `audience`: personal, or group plus `group_id`;
     - `viewer` only when their linked wallet is an on-chain owner, fixed as "‹name› (you)";
     - `defaults` = the other owners, as a username if one matches the address, else the address.
   - `buildThresholdField`: approvers = fixed + rows; default = the posted value or the chain threshold.
   - Note: "Saving proposes the change. It takes effect once enough approvers approve it and it's sent, like a payment."
   - Submit button "Save approval settings", primary, with `data-safe-inflight-text` "Saving…".
   - If storage `safe_save_error` is set, show `SafeUi::inlineAlert('danger', …)` in the actions.
3. **Validate.**
   - Skip `#safe_signer_button` triggers.
   - Call `validateApproverRows($form_state, [the viewer's address if owner])`.
   - Require at least 1 approver, then `validateThreshold(1..total)`.
   - Store `safe_approvers` = fixed + rows.
4. **Submit.**
   - Recompute owners and threshold from `current()`, else the SafeConfiguration signers.
   - Simulate over a lowercase list in chain order:
     - each add is `addOwnerWithThreshold(a, t)` and prepends `a`;
     - each removal of `r` is `removeOwner(prev, r, max(1, min(t, remaining)))`, with `prev` = SENTINEL when `r` is first;
     - finish with `changeThreshold(k)` if the threshold still differs.
   - Encode with `AbiEncoder::callWith(selector, ['address', 'uint256'], …)`, never the deprecated SafeConfigurationService encoders.
   - **No steps:** status "Nothing changed, so nothing was proposed.", then redirect, with no nonce read.
   - **Twins:** 21-23's resulting-set rule, implemented locally.
     - A live change is a pending or draft row to the Safe's own address, with no `blockchain_tx_hash` and a nonce at or above the snapshot nonce, slot-decoded like `_group_treasury_owner_change()`.
     - A threshold step is a twin only when a live row has identical data.
     - Twin steps are still simulated, for prevOwner.
   - **Nonce:** call `getNextNonce()` once, textually ABOVE `startTransaction()`, because the plan's awk check needs that order.
     - On `NonceUnavailableException|RpcException`: store the read-failure copy ("We couldn't read the shared account / the group fund right now. Try saving again in a minute."), `setRebuild()` and return.
   - **Save:** `$txn = $this->database->startTransaction()`, then create each row directly, not through `createTransaction()`:
     - status pending, nonce+i, operation 0, value '0';
     - to = the Safe;
     - `signatures` `json_encode([])`;
     - `created_by` = the current user.
   - **On `\Throwable`:** roll back, log, store "Something went wrong on our side, and nothing was saved. Try saving again.", `setRebuild()` and return.
   - **On success:** status "Change proposed. It shows in the list below until it's approved and sent.", then redirect to `safe_smart_accounts.user_account_manage`.
   - Remove the overview table and the auto-adjust checkbox. The legacy transactions table, advanced fields and deploy button stay until Task 2.
5. **Run and commit.**
   - Run `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 bash <p21-phpunit> repos/safe_smart_accounts/tests/src/Kernel/SafeAccountManageFormTest.php`.
   - Commit "feat: approval settings propose changes with chain nonces (CHAIN-02, U5, U6, 21-24)".

## Task 2 (RED, then GREEN)
- Non-admins don't see the admin-only technical details, which are read-only.
- **Payments list:**
  - PaymentView rows, 50 per page;
  - "No payments yet";
  - a "Propose a payment" link without `btn-primary`.
  
  Reuse the ordering and pager from GroupTreasuryController::paymentsList.
- **Pending or deploying:** the setup-not-finished alert, with "Finish setting up the shared account" or "…the group fund".
- Strip the legacy strings and inline styles.
- **Trap:** `js/safe-deployment.js` attaches by `input[value='Deploy Safe']`. Switch it to a class or data marker.

## Task 3 (JS, ruling A)
- Delete `createConfigurationTransaction`, its export, and the empty `handleConfigurationSave`. Their listener becomes a submit handler that calls `flowPanel.inFlight`.
- The helpers take `networkId` and call `isCorrectNetwork(provider, networkId)` before any wallet call.
- `executeConfigurationChange`:
  - fetch /data;
  - then `isCorrectNetwork(provider, data.network)`;
  - then `eth_requestAccounts`;
  
  all through flowPanel and walletErrors.
- Vitest in fresh3 `tests/web3`, with the vm harness from `safe-transaction-flows.test.ts`, plus a mutation check.
- Update 21-LIVE-CHECK § "Kept flows off".

## Then
- Final full suites: safe_smart_accounts, and group_treasury only if touched.
- vitest.
- SUMMARY.

## Choices to keep or revisit
- The group id comes from the optional group_treasury service, not a new hook. That follows the plan and needs no group_treasury edit.
- Must 6, the person's own wallet: it's refused by construction, because the viewer's row is fixed. The check is `testViewerCannotRemoveTheirOwnWallet`.
