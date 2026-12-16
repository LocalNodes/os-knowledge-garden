# 21-25 product fixes (orchestrator rulings, 2026-11-06)

Four fixes after 21-25, each test first. All PHP runs are on desktop-dev, lane fresh3-p21.
RED evidence is in `tdd-red/21-25-{fix1,rpc,fix2,fix3}-red.*`.

## Commits

repos/safe_smart_accounts, branch 21-real-reads (pushed to the desktop hub):

| Fix | RED | GREEN |
|-----|-----|-------|
| 1. Deploying state | `3ee516d` | `6114e98` |
| 2b. RPC override | `37b2699` | `1f055c7` |
| 2. Plain refusal sentence | `e49fe00` | `df2d305` |
| 3. Threshold off-by-one | `aa1d709` | `d2e6c4d` |

fresh3 main: RED evidence `c646f4e`, `c641c70`, `bdd8e05`, `349be68`; settings.php `8f21fb0`.

group_treasury: no change.

## Fix 1: a deploying account can finish setting up

**The bug.** A member's wallet could deploy the Safe on chain (the member pays the fee), and then the site answered 400 "Safe account is already being deployed".

How an account got stuck in `deploying`:
- The no-JS "Finish setting up" post moved `pending` to `deploying` with no transaction hash.
- recheckDeployment() needs a hash and an address, so no re-check and no claim expiry could ever reach that row.
- The button still showed for a `deploying` account, so the JavaScript flow ran, deployed, and got the 400.

**Found while testing.** Since 21-24 the no-JS post failed earlier still. The button limits validation to nothing, so Drupal empties the form values before the submit handler runs. deploySafe() then hit "Undefined array key safe_account_id" and never found the account. So new orphans came only from the pre-21-24 button. Old orphan rows can still exist on dev sites.

**The fix.**
- update-deployment accepts a `deploying` account when the reporter is the account's own owner.
  - The receipt, owner and linked-wallet checks (claimDeployment) are unchanged.
  - Another member still gets 403.
  - A site admin who isn't the owner still gets the 400 on a `deploying` account. Only the owner's wallet can have deployed it again.
- The no-JS deploySafe() never writes `deploying`. It has no transaction hash to record, so it changes nothing.
  - It accepts a `pending` or `deploying` account of the person pressing it. This folds in the "Finish setting up" button bug (option (a), without the status write).
  - It reads the account from the form's build arguments, not the emptied form values.
- A stale `deploying` claim (an earlier hash that never confirmed) takes the owner's new confirmed report.

**Tests** (DeployingStateTest, 8 tests):
- the RED repro: a `deploying` row with no hash, a confirmed deploy, 200 and active;
- Finish without JavaScript leaves no `deploying` row without a hash, and the wallet's report afterwards is recorded;
- Finish on a `deploying` account is accepted and changes nothing;
- another member pressing Finish changes nothing;
- a stale claim takes the owner's confirmed report;
- another member gets 403 on update-deployment, and nothing is read or changed;
- an admin who isn't the owner gets the 400, and nothing is read or changed;
- Fix 2's plain sentence (below).

**Proof the guards fire** (each mutant restored, files byte-identical after):
- update-deployment refuses every `deploying` account again: the RED repro and the stale-claim test fail.
- update-deployment accepts `deploying` from anyone: the admin test fails.
- deploySafe() writes `deploying` on a pending account: the no-orphan test fails.
- deploySafe() accepts only `pending`: the deploying-Finish test fails.
- update-deployment's access check removed: the other-member test fails.

**group_treasury needs no change.** Its src only reads `deploying` (grep: no `setStatus('deploying')`). Its deploy JS (treasury-deployment.js) reports through the same update-deployment endpoint.

## Fix 2b: the RPC override replaces the whole list

**The bug.** settings.php set `$config[...]['rpc_urls'] = [one URL]` from `SAFE_RPC_URL_*`. Drupal merges a config list by position. So the URL replaced only the first stored URL, and the other shipped public URLs (publicnode; sepolia.base.org for Base Sepolia) stayed on as silent fallbacks. That's a correctness and privacy bug. The DDEV `.test` chain routing block (21-40) had the same problem.

**The fix.**
- settings.php sets `$settings['safe_rpc_urls'][<network id>] = [URL]`. The env var names are unchanged. The `.test` routing block uses the same setting.
- SafeNetwork::getRpcUrls() reads the setting through `Drupal\Core\Site\Settings`. When the network has an entry, the stored list is ignored completely.
- A present but empty setting gives no URL, so reads fail closed.
- The admin form shows the stored list (new getStoredRpcUrls()), so saving an entry never copies an override URL, which may carry a provider key, into config.
- The settings.php comments now say what really happens.

**Tests** (NetworkRegistryTest, 4 new):
- the RED: with the setting at one failing URL, only that URL is tried; the 2nd and 3rd stored URLs are never reached;
- a setting for another network leaves the stored list in use;
- an empty setting fails closed;
- the form shows the stored list, not the override.

Mutants: the form showing getRpcUrls(), and an empty setting falling back to the stored list, each fail their test.

**The e2e build.sh workaround.** tests/e2e/site/build.sh trims each stored list to its first URL. After this fix it is no longer needed: `.test` requests get a full replacement. It stays needed only until fresh3-e2e runs SSA 1f055c7 (or later) and settings.php 8f21fb0. I didn't edit build.sh (the e2e executor owns it).

## Fix 2: a plain sentence instead of the exception text

A refused no-JS setup post showed "An error occurred while initiating Safe deployment: <raw exception text>". It now shows one plain sentence. The reason goes to the log only.

Test: another member pressing Finish, and the handler reached for an account that is already active, each show exactly the new sentence.

One change to the RED test in the GREEN commit: its active-account half now calls the handler directly. An active account's page has no Finish button, so a programmed press never reached deploySafe(). In real use it happens only from a page loaded before the account became active.

## Fix 3: the role-change / settings-save threshold off-by-one

**Reproduced** (3 RED tests in SafeAccountManageFormTest, all failing before the fix):
1. A live role change adds Cleo with threshold 2. Saving Cleo with 2 read a nonce and proposed a needless changeThreshold(2).
2. The same live role change. Saving Cleo with 1 proposed nothing, so the Safe would end at 2.
3. Live: add Cleo at 1 (nonce 3), then changeThreshold(2) (nonce 4). Saving Cleo with 1 proposed nothing, so the Safe would end at 2.

**Cause.** planSteps() simulated the chain's threshold. isTwin() skipped an owner step whose live twin set a different threshold, and only matched threshold steps by identical call data. So the plan ignored the thresholds live proposals set.

**The fix** (SafeAccountManageForm):
- liveChanges() also keeps each live call's nonce and the threshold it sets (ownerChange() decodes it; swapOwner keeps it).
- New liveThreshold(): the threshold once the live proposals run, in nonce order.
- The new rows run after them. So the Safe ends at the last new owner step's threshold or, with no new owner step, at liveThreshold(). changeThreshold is added only when that differs from the wanted threshold.
- isTwin() compares owner steps only.

Mutant: using the chain's threshold again fails all 3 tests. The existing twin test still passes.

## Test runs

- DeployingStateTest: OK (8 tests, 195 assertions).
- NetworkRegistryTest: OK (65 tests, 612 assertions).
- SafeAccountManageFormTest: OK (18 tests, 487 assertions).
- HappyPathEndpointsTest, ClaimExpiryTest, JsonErrorBodyTest, SafeNetworkFormTest, TwoNetworkReadTest, RpcFixtureModuleTest: OK.
- Full safe_smart_accounts suite after Fix 1: OK (594 tests, 8681 assertions).
- Full suites at the end (SSA d2e6c4d, GT 5df7a87): safe_smart_accounts OK (602 tests, 8817 assertions); group_treasury OK (163 tests, 6497 assertions). Free disk after: 40 GB.
- phpcs (Drupal, DrupalPractice) on every changed file: clean, except 2 errors and 1 warning at NetworkRegistryTest lines 166 and 183. Those lines are from ff9d252f, before this work.

## New user-facing string (for the 21-29 copy review)

- "We couldn't finish setting up this account. Nothing was changed."

## For 21-27's copy guard

- The legacy deploySafe() status message is still there: "Safe deployment initiated. Please use your wallet to complete the deployment process. This may take a few minutes to complete." Only the no-JS post shows it. It is now also untrue, because the post starts nothing.
- The old error message "An error occurred while initiating Safe deployment: @error" is gone. The guard can ban it.

## Later fixes (orchestrator rulings, 2026-11-06 night)

Three more fixes, each test first. RED evidence is in `tdd-red/21-25-fix{4,5,6}-red.*`.

| Fix | Repo | RED | GREEN |
|-----|------|-----|-------|
| 4. Role-change threshold | group_treasury | `39503b8` | `c88b31b` |
| 4. Nonce order in liveThreshold() (test only) | safe_smart_accounts | `ebe664c` | (no code change) |
| 5. Fresh install: description column | safe_smart_accounts | `8e67ee1` | `3e590e8`, then `e541395` (an older test called the removed hook_schema()) |
| 6. Fresh install: group fund relation | group_treasury | `cd2730a` | `ed980c3` |

fresh3 main: RED evidence `1f8588f`, `9133c01`, `ac01b8b`; the drift script header `8004d9d`.

### Fix 4: role changes use the chain's threshold

**The bug.** Making someone an organizer, or taking the role away, proposes an approver change. That change carried the stored threshold.
- On a removal, the stored threshold could equal the owner count. The Safe refuses that, so the payment would fail on chain and still cost gas.
- On an addition, a stale stored threshold could change the Safe's threshold by accident.

**The fix** (group_treasury.module):
- The owners and threshold come from a current chain read: the snapshot inside its 60 s window, or a read now.
- Last-known values after a failed read don't count, and neither do the stored values. Without a current read, nothing is proposed. The organizer sees the existing "couldn't be read" warning, and the reason is logged.
- The live owner changes ahead of the new one run first, in nonce order (compared as numbers). Each sets the threshold it carries.
- A removal asks for at most the owners left.

**Tests** (MembershipChangeNonceTest, 7 new):
- removing one of two owners at threshold 2 asks for 1;
- a stale stored 1 against the chain's 3 of 3: the removal asks for 2;
- a live removal ahead is counted;
- an addition takes the chain's 2, not the stored 1;
- an addition follows a live changeThreshold(2) ahead;
- no current read: nothing proposed, nothing read;
- rows saved out of nonce order (12 first, then 9) run in nonce order.

The older role-change tests now seed a fresh snapshot, so the only read is still the nonce.

**Mutants** (each restored, file byte-identical after):
- no clamp to the owners left: 3 tests fail;
- live changes ignored: 2 fail;
- last-known values accepted: 1 fails;
- no nonce sort, or a text sort: the nonce-order test fails.

**The SSA test.** testLiveThresholdFollowsNonceOrder in SafeAccountManageFormTest saves two live threshold changes out of nonce order. Without the sort in liveThreshold(), or with a text comparison, the test fails (the form tries to read a nonce that the test didn't queue).

### Fix 5: a fresh install has the description column

**The bug.** hook_schema() made the safe_account and safe_transaction tables. Its safe_transaction had no description column. Core then skipped the entity's own table. So on a fresh install every proposal failed ("Unknown column 'description'").

**The fix** (safe_smart_accounts.install, .info.yml):
- hook_schema() is gone. The entity definitions own both tables. The module installer creates them, and drops them on uninstall.
- The manual installEntityType() and uninstallEntityType() calls are gone too. Core already makes them.
- The module now declares drupal:options. Its entities use list fields, which come from that module.
- The drift script's header no longer says fresh installs are safe.

**Tests** (FreshInstallSchemaTest, new). It installs the module with the module installer, as a site does:
- every installed field has its column (RED listed safe_transaction.description);
- a proposal with a description saves and loads (RED: "Unknown column");
- uninstalling drops both tables.

**Not changed:** the old update hooks (9001 to 9003). They run only on old sites.

### Fix 6: a fresh install can set up and link a group fund

**The bug.** Nothing put the group fund relation plugin (`group_safe_account:safe_account`) on flexible_group. Setting up a fund then failed inside the submit, and the page showed nothing. Linking failed the same way.

**The fix:**
- social_group_treasury's hook_install adds the relation to flexible_group. It skips a group type that has it, and skips during a config sync. group_treasury itself stays generic.
- The set-up page checks the group type first. Without the relation it shows a plain note and no form.
- When the AJAX set-up fails, the replaced form now carries the status messages, so the person sees what went wrong.
- group_treasury's README: on Open Social the plugin step is automatic.

**Tests:**
- SocialGroupTreasuryInstallTest (new): the install adds the relation to flexible_group only, and running it twice is fine. A flexible_group then takes a fund.
- TreasuryCreateFormTest: a group type without the relation gets the note and no form, and a post anyway creates nothing. A failed AJAX submit shows "Something went wrong on our side…".
- Mutants: each of the three changes, removed, fails its test.

The GREEN commit changed the RED test's expectation. The RED expected a form error. The fix shows a note before the form instead, because a form-level error didn't reach the AJAX reply.

### Test runs (fixes 4 to 6)

- Full group_treasury suite on ed980c3: OK (174 tests, 6854 assertions).
- Full safe_smart_accounts suite on 3e590e8: 606 tests, 1 error. SafeNetworkFormTest still called safe_smart_accounts_schema(), which fix 5 removed. e541395 fixes the test; SafeNetworkFormTest is then OK (16 tests). The full suite after 21-36 (SSA 4f1a2d7) is OK (623 tests, 9210 assertions), and group_treasury again OK (174 tests, 6854 assertions).
- phpcs (Drupal, DrupalPractice) on the changed files: no new findings. The ones left are older: the .install files' update hooks and Role::load, the group_treasury.module lines 98 to 164 and 520 to 522, and one long line in MembershipChangeNonceTest.

### New user-facing string (for the 21-29 copy review)

- "Group funds aren't turned on for this kind of group yet, so a group fund can't be set up here. Tell whoever looks after your community's site."

### Reported, not fixed

- The removal's prevOwner still comes from the stored approver list, not the chain's order. The chain-wins sync keeps them equal after each good read, but a live change ahead can still move the list.
- The A2 duplicate check still compares against the stored approvers.
- TreasuryLinkForm has no relation check. On a group type without the relation, linking still fails inside the submit.
- social_group_treasury adds the relation only to group types that exist when it's installed. A flexible_group type created later gets none.

## Open items (reported, not fixed)

- **Personal claims don't expire on view.** Nothing on the personal pages re-checks a `deploying` account (recheckDeployment() is called only by group_treasury's fund page, TreasuryLinkForm and claimDeployment's holder loop). A personal claim with a hash expires only when another account claims its address. Adding a chain read on page view would change every approval-settings test, so it needs a ruling.
- **Old orphan rows** (`deploying`, no hash, from the pre-21-24 button) still never expire on their own. After Fix 1 the owner can finish them with the wallet flow.
- **group_treasury role-change removal** keeps the stored threshold (`_group_treasury_propose_remove_signer`, `max(1, $current_threshold)`), even when that equals the owner count. On chain, such a removeOwner reverts (the threshold can't exceed the owners left). The add also uses the stored threshold, not the chain's. Not in this ruling; not fixed.
- **A save that matches the chain but not the live proposals** still says "Nothing changed, so nothing was proposed." Example: the chain is at 1, a live changeThreshold(2) is waiting, and the person saves 1. The live proposal will still move the Safe to 2. Whether a save should propose a reversal is a product call.

## Fixes 7 to 11 (orchestrator rulings, 2026-11-06 and 2026-11-07)

Five more fixes, each test first (RED commit, then GREEN commit), all pushed to the desktop hub.
RED evidence is in `tdd-red/21-25-fix{7,8,9,10,11}-red.*`.

| Fix | Repo | RED | GREEN |
|-----|------|-----|-------|
| 7. Exact payment amounts | safe_smart_accounts | `2fedb4b` | `8ae271f` |
| 7. Exact payment amounts | group_treasury | `59b3959` | `b1cfbb8` |
| 8. prevOwner from the chain | group_treasury | `e5420d9` | `f0f4f14` |
| 8. Plan only from a current read | safe_smart_accounts | `02d66be` | `9fc9af0` |
| 9. Receipt layout by Safe version | safe_smart_accounts | `6abd6d4` | `2c3094b` |
| 9. Receipt layout by Safe version | group_treasury | `2a38e5f` | `2a25a14` |
| 10. Hash first | safe_smart_accounts | `b1a3131` | `c1cbbab` |
| 10. Hash first (vitest) | fresh3 | `e04892d` | `0eb0678` (one more test) |
| 11. No-JS group fund set-up | group_treasury | `feeddd7` | `b71821a` |
| phpcs on the new code | safe_smart_accounts, group_treasury | | `54d11ec`, `dafd010` (style only) |

fresh3 main, RED evidence: `da690b5` (7), `172a0dc` (8), `0f52eab` (9), `e04892d` (10), `a6daec5` (11).

### Fix 7: a payment's amount is stored exactly

**The bug.** `safe_transaction.value` was a core `decimal(28,0)` field. Its preSave() rounds through a float, so only 14 significant digits survived.
- 1234567890123456789012 wei was saved as 1234567890123500000000.
- 2^256 - 1 couldn't be saved at all (the database refused it).
- The approvers would sign, and the Safe send, a different amount.

**The fix** (safe_smart_accounts):
- The value is a string field: at most 78 ASCII digits.
- It must be canonical whole wei: digits only, no sign, no leading zero except "0", and at most 2^256 - 1 (new `Value\Wei`).
- Every save checks it. preSave() refuses anything else, so no write path can skip it. The field also has a `SafeWei` constraint for validation.
- The propose forms (personal and group), the approval-settings save, the role-change proposals and createTransaction() run the check before saving too.
- An amount above 2^256 - 1 base units gets "Enter a smaller amount." on the form.
- No arithmetic on the value goes through a float or a PHP int. brick/math is used where a number is needed.

**Tests:**
- 1234567890123456789012 and 2^256 - 1 come back byte for byte: through the entity (including later saves), the personal and group propose forms, an approval-settings save and a role change. The two settings paths store "0" exactly and leave existing large payments unchanged.
- The safeTxHash worked out at propose equals the one after save. The helper does the Safe's EIP-712 hash locally; it reproduces Run 1b's real hash `0x805f22f7…6222`. The getTransactionHash call the server sends also carries the proposed value.
- "-1", "01", "1.5", "1e18", 79 digits, "", 2^256, "+1", " 1" and "0x10" are refused on save and reported by the constraint.
- A fresh install (FreshInstallSchemaTest) stores 2^256 - 1 exactly.

**Mutants** (each restored, files byte-identical after):
- The decimal field type put back: 7 of 9 tests fail (14-digit rounding, and "out of range" for 78 digits).
- preSave()'s check removed: every refusal test fails.
- The form's uint256 bound removed: the "Enter a smaller amount." test fails.

**Changed in GREEN:**
- The refusal test catches EntityStorageException (the storage wraps what preSave() throws).
- An empty value is reported on the field, not the item (an empty item has no property to check).
- Two save-failure tests used a 29-digit amount to make the database refuse the row. That amount now saves, so they use the save-failure test module (new `fail_first` flag).
- TreasuryReaderTest now saves the large value through the entity, not straight into the column.

**Stricter than the ruling:** 2^256 itself (78 digits) is refused, not only 79 digits or more.

**The audit** (every money or quantity field and path in both modules):

| Field or path | Hazard? | Action |
|---|---|---|
| safe_transaction.value | Yes: float rounding, 28-digit limit | String field, canonical whole wei, checked on every save |
| SafeTransactionService::validateTransactionData() | Yes: `$value < 0` compared a string to a number ("abc" passed) | Uses the canonical check |
| Propose forms (TokenAmount) | Partly: no uint256 bound | "Enter a smaller amount." above 2^256 - 1 |
| safe_transaction.nonce | No: integer column, a Safe's nonce counts its sent payments | None |
| safe_transaction.gas_estimate | Minor: is_numeric then (int), so "21000.9" becomes 21000 and a huge value is a database error | Not fixed: site admins only, never signed (safeTxGas is 0), not money |
| safeTxGas, baseGas, gasPrice | No: never stored; 0 in SignatureVerifier and in protocol-kit's call | None |
| safe_account.threshold, configuration threshold | No: integers checked against the owner count | None |
| salt_nonce | No: random_int, served as a decimal string | None |
| Snapshot balances | No: raw decimal strings from BigInteger; decimals checked to 0..77 | None |
| Snapshot nonce, chain nonce compares | No: strings, compared with BigInteger | None |
| TokenAmount display and parse | No: BigDecimal and BigInteger only | None |
| /data value, SignatureVerifier::safeTxHash() | No: BigInteger::of() (exact, also for old exponent forms) | Comments note no save stores those forms now |
| PaymentView and TreasuryReader `.0*` trim | No: tolerated old decimal output; now never needed | None |
| AbiEncoder uint | No: digits only, refuses more than 256 bits | None |
| (float) in EthRpcClient and its factory | No: timeouts in seconds | None |
| (int) in SafeSnapshotService, TreasuryViewBuilder | No: settings in seconds | None |
| group_treasury owner-change decoding | No: hexdec on at most 7 hex digits (a threshold) | None |
| transaction-manager.js | No: `String(data.value)` passes the server's string through | None |
| e2e helpers (read only) | No: BigInt for wei; no SQL on safe_transaction.value | fresh3-e2e must be rebuilt: the column type changed |

### Fix 8: prevOwner comes from the chain's owner order

**The bug.** Taking the organizer role away proposed removeOwner(prevOwner, owner, threshold). prevOwner came from the stored approver list. A Safe keeps its owners as a linked list in the chain's order, so a wrong prevOwner reverts on chain, at the approvers' cost. The duplicate check also used the stored approvers.

**The fix** (group_treasury.module):
- The owners come from a current chain read, as in Fix 4: the snapshot inside its 60 s window, or a read now. With no current read nothing is proposed, and the existing warning shows.
- The owner order is the chain's, after the live owner changes ahead: addOwner puts the new owner first, swapOwner keeps the place, removeOwner closes the gap.
- prevOwner is the owner's predecessor there, or the sentinel (0x…01) when the owner is first.
- The duplicate check (A2) compares against the chain's owners.
- An owner already on the chain isn't added again, and an address that isn't a chain owner isn't removed. Both would revert. Each is logged; the organizer sees no message.
- The unused stored-approvers helper is gone.

**safe_smart_accounts (the "maybe SSA").** The approval-settings save already planned in the chain's order, but fell back to last-known owners after a failed read, or to the stored approvers when never read. It now plans only from a current read. Otherwise nothing is proposed and the existing "couldn't read" alert shows by the button.

**Tests:**
- Stored order differs from the chain's: Newcomer, Ana, Ben stored; Ana, Newcomer, Ben on chain. Removing Newcomer needs Ana; the old code gave the sentinel.
- The chain's first owner gets the sentinel (the old code gave the stored predecessor).
- A live addOwner ahead, and a live swapOwner ahead, move the predecessor.
- An owner already on the chain, and an address not on it, give no proposal and no nonce read.
- No current read: nothing is proposed (a guard; Fix 4 already stopped this).
- safe_smart_accounts: no current read (last-known values in another order, or never read) proposes nothing and reads nothing.

**Mutants:**
- prevOwner from the stored approvers again: 4 tests fail.
- swapOwner treated as remove then add: the swap test fails.
- The chain-owner checks removed: both "already/not an owner" tests fail.
- safe_smart_accounts planning from stale values again: both cases fail.
- The A2 check against the chain's owners has no mutant of its own: every case that splits it is also caught by the chain-owner checks.

### Fix 9: the receipt check reads the Safe's own log layout

**The bug.** The execution check read the safeTxHash from the log's data word 0. That is Safe 1.3.0's layout. In 1.4.1 the hash is indexed, in topics[1]. So no payment of a 1.4.1 Safe ever became Sent (21-43 finding 1).

**The fix** (safe_smart_accounts, group_treasury):
- SafeAccount has a new `safe_version` field: the Safe's own VERSION().
  - A Safe created here starts with its registry entry's version (the known version it deploys).
  - A confirmed deployment stores the VERSION() read with its owners.
  - Linking stores the VERSION() the link check read.
  - Every good chain read keeps it (the snapshot service's chain-wins step).
- From 1.4.0 the hash is topics[1], and the log must have exactly two topics. Before 1.4.0 it is data word 0, with one topic. The stored version picks the layout, never the log's shape.
- An unknown version (a Safe linked before this fix) is read once through the snapshot service, and kept. If that read fails, the payment stays unverified and no receipt is read. The registry's version is never assumed: a linked Safe can be 1.3.0 on a network whose default is 1.4.1.

**Fixtures:**
- 1.4.1 ExecutionSuccess: the log from the 21-43 run (tx `0x2a693ee5…`, Safe `0x8d466a08…`). The receipt envelope is written from that record, not captured.
- 1.4.1 ExecutionFailure: built from the 1.4.1 ABI.
- 1.3.0: the captured Run 1b receipt, and its failure built by swapping topic 0.
- The fixtures README has a "Built fixtures" section with this provenance.

**Tests:**
- 1.4.1 ExecutionSuccess marks the payment Sent. 1.4.1 ExecutionFailure marks it failed, never Sent (failed is the existing behaviour).
- An account stored as 1.4.1 ignores a hash in data. One stored as 1.3.0 ignores a hash in topics.
- An unknown version is read and kept; an unreadable one stays unverified.
- The version is kept at creation (personal and group), at link and at a confirmed deployment.
- Run 1b's Safe (1.3.0, on a 1.4.1 entry) still confirms: the "linked 1.3.0 Safe on a 1.4.1 network" case.

**Mutants:**
- Layout from the log's shape: the two "ignores" tests fail.
- The registry's version instead of the Safe's: 8 tests fail.

**Changed in GREEN:** tests that check Run 1b's receipts store its Safe as 1.3.0. The matching-copies snapshot test stores the version the chain answers.

### Fix 10: the hash reaches the server first

**The bug.** transaction-manager.js posted the hash to /execute only after `wait()`, so only after the block was mined. A reload mid-send lost the hash, and the page offered "Send payment" again (21-43 finding 2).

**The fix:**
- The JS posts the hash the moment the wallet returns it, then waits for the block and posts the same hash again (a re-check). If the first answer is already final, it doesn't post again.
- Once the server has the hash, no error brings "Send payment" back. The panel shows the waiting state, and the page checks the record on the next view.
- /execute refuses a second, different hash (409) while a payment's first hash is pending. The same hash again is a re-check.

**Deviation:** the ruling names a `submitted` status. The server already has that state: a `pending` row with a hash (PaymentState `waiting_confirmation`). It shows "Sending the payment" at step 3 with "Waiting for the public record to confirm this…", and no "Send payment". A new status value would touch PaymentState, PaymentView, TreasuryReader, the re-check, the group role-change queries and the e2e read script, so I kept the existing state.

**Tests:**
- vitest: the hash goes to /execute before `wait()`, then again after it. A final first answer posts once. A failed `wait()`, or a failed re-check, never restores the button. A failed first post still does (the server has no hash then).
- Kernel: a second hash is refused with 409, and nothing is read or saved. The same hash is a re-check. After a reload, a row with a hash renders no `safe-transaction-execute` and no "Send payment" (a guard; it already passed).
- The old order test expected `wait()` before /execute. It now expects /execute right after executeTransaction().
- Mutants: the old JS order fails 2 vitest tests (the RED run). Dropping the hash-stored branch of the catch fails the re-check test. Dropping the 409 check fails the server test (the RED run).

**group_treasury:** no change. Its payment page uses the same PaymentView and transaction-manager.js.

**Deviation accepted by the orchestrator 2026-11-07:** pending with a hash stands in for `submitted`; the guards keyed on hash presence are:
- **The Send button's visibility.** PaymentState::evaluate() gives `waiting_confirmation` to a pending row with a hash, and PaymentView then renders no `safe-transaction-execute`, only the receipt panel at "Sending the payment".
  - Tests: PaymentViewTest::testSentPaymentWithoutReceiptShowsStepThree (SSA; now also checks "Sending the payment", 8ec9f6b) and TreasuryPaymentsTest::testPendingWithHashOffersNoSecondSend (GT, new, 28b1ce9; an organizer who may send).
  - Mutant: PaymentState ignoring the hash fails both.
- **The /execute 409.** executeTransaction() refuses a different hash while a stored one is pending.
  - Tests: ReceiptVerifierTest::testSecondHashWhileOneIsPendingIsRefused; the same hash again is a re-check (testSameHashAgainIsRechecked).
- **The receipt poll.** ReceiptStatusUpdater::recheckExecution() checks only a pending row with a hash, and both payment pages call it only then.
  - Test: ReceiptVerifierTest::testRecheckExecution ("A draft without a hash is not checked").

Two tabs (21-26 ruling): when the hash post gets that 409, the JS reads the row from /status and shows its state. "Send payment" never comes back, even when that read fails. vitest: three cases in tests/web3/safe-transaction-flows.test.ts (RED fresh3 52e3e2f, GREEN SSA 5498eb4).

### Fix 11: a no-JS group fund set-up creates nothing

**The bug.** A set-up posted without JavaScript (or a click before Drupal bound the AJAX button) saved a `pending` fund with no address. No wallet step ran, and the page then said "This group already has a group fund." (21-43 finding 3).

**The fix** (TreasuryCreateForm): the submit creates a fund only for a Drupal AJAX post (`?ajax_form=1`). A plain post creates nothing, keeps what was chosen, and shows a warning. The dead "without JavaScript" redirect is gone.

**Test:** the harness posts as the AJAX button does; the new test posts without it. RED: one account was created. Mutant: the check removed is the RED run.

The wizard step (TreasuryWizardStepForm) keeps the same AJAX set-up button, so it works as before. Its "Do this later" button has its own submit handler and isn't affected.

**Personal accounts (not changed):** SafeAccountCreateForm still saves a `pending` account on a plain post. That is Fix 1's design: the account page then offers "Finish setting up" with the wallet.

### Test runs (fixes 7 to 11)

- Full safe_smart_accounts suite on `54d11ec`: OK (667 tests, 9846 assertions).
- Full group_treasury suite on `dafd010`: OK (186 tests, 7251 assertions).
- vitest `tests/web3`: 5 files, 90 tests pass.
- phpcs (Drupal, DrupalPractice) on every file changed since fix 7: no new findings. The ones left are older (for example SafeTransactionController's unused use and missing end-of-file newline, group_treasury.module lines 99 to 165 and 521 to 523, and long lines in older tests).
- Free disk after: 40 GB.

### New user-facing strings (for the 21-29 copy review)

- "Enter a smaller amount." (fix 7, the amount field)
- "Setting up a group fund needs your wallet, so the page has to finish loading first. Nothing was set up. Try again in a moment." (fix 11)
- Developer-facing only: "This payment was already sent. Wait for the public record to confirm it." (fix 10, the 409 body; the JS shows its own copy)

### Open items (reported, not fixed)

- **gas_estimate validation** truncates decimals and saturates huge input (see the audit). Admin-only and never signed.
- **A sent payment whose transaction is dropped** (never mined) keeps its hash. The 409 then blocks a resend from the page. A way to clear a dropped send is a product call.
- **Fix 8's skipped proposals** (already an owner, or not an owner, on the chain) are logged but not shown to the organizer.
- **fresh3-e2e must be rebuilt** on these commits: the value column type changed, and the new safe_version column must exist. The e2e lane's `send` and `reload while waiting` steps should then move.

## Fix 12: no "nothing was sent" once the wallet may have sent (orchestrator ruling, 2026-11-07)

Test first: RED commit, then GREEN commits, all pushed to the desktop hub.
RED evidence is in `tdd-red/21-25-fix12-red-vitest.txt`.

| Repo | RED | GREEN |
|------|-----|-------|
| fresh3 (vitest) | `51654b7` | |
| safe_smart_accounts | | `97b83c9` |
| group_treasury | | `a431cf1` |

### The bug

- On fresh3-e2e, real MetaMask received a group fund deploy, but the page said "Something went wrong on our side, and nothing was sent."
- The cause (21-45-MM-SETUP-RCA.md):
  - MetaMask's eth_sendTransaction answered -32603 "Failed to fetch" (its own service was blocked in the test lane);
  - ethers 6.16 wrapped it as `could not coalesce error (… code=UNKNOWN_ERROR)`;
  - walletErrors.classify() called it `unknown`, and message() fell back to "on our side, and nothing was sent".
- If that send is mined, the member was told a falsehood, and may set up twice.

### The rule

Once the wallet returned a send ID, or may have (the send call started and then threw), no error path may say nothing was sent.

### The fix

**wallet-errors.js:**
- New kind `wallet_rpc`: -32603, the -32000 to -32099 range, and ethers' UNKNOWN_ERROR wrapping one of them. Its copy before any send is "Your wallet ran into a problem. Check your wallet, then try again." It doesn't say "on our side".
- A fee shortfall (-32000 with "insufficient funds") is still `insufficient_funds`, and 4001 is still `rejected`.
- New `mayHaveSent(kind, context)`: true when there is a send ID or `context.sendStarted`, unless the kind is `rejected` or `insufficient_funds` (the wallet finds both before it sends).
- When it's true, message() returns the "may have sent" copy, never "nothing was sent" and never "on our side".
- The old send-ID copy "Something went wrong on our side. Check the public record before trying again." is gone. It invited a second send.

**The flows** mark the send as started just before the wallet call (`signer.sendTransaction` for set-up, `protocolKit.executeTransaction` for sends). When the wallet may have sent, each flow:
1. shows "Your wallet may have sent this. Checking…" on step 2;
2. reconciles from the public record;
3. never brings the button back.

How each reconciles:

| Flow | With a send ID | Without one |
|------|----------------|-------------|
| Personal set-up (safe-deployment.js) | posts it to update-deployment; the site reads the receipt | reads the predicted address's code |
| Group fund set-up (treasury-deployment.js) | the same | the same |
| Send payment (transaction-manager.js) | posts it to /execute again (a 409 reads the row) | reads the Safe's nonce through protocol-kit |
| Approval change (safe-configuration-manager.js) | posts it to /execute (it hadn't been posted when wait() threw) | the same nonce read |

The outcome copy:
- the receipt's answer (Done, didn't go through, or waiting for the public record), as before;
- code at the predicted address: "The account is on the public record, but this site couldn't record it yet. …";
- the nonce moved past: "The public record has moved past this one, so it was sent or replaced. Reload this page to see which.";
- otherwise: "Your wallet may have sent this, and we couldn't check it yet. Look at your wallet's activity before you try again."

Also: a Safe already at the predicted address before the send (the existing pre-send check) now gets the "on the public record" copy, with no button. Before, it got the old send-ID copy and the button back.

**Propose and approve:** no wallet send. Proposing is a form post. Approving is a signature the site stores. Their "nothing was saved" and "your approval wasn't saved" copy is about the site's own save, and stays.

### Server side (PHP)

No PHP message is shown after a wallet send, so there is no server-side test.
- Every PHP "nothing was saved/set up/proposed" message is shown before the wallet is asked, or is a database failure: the propose forms, the create forms, failSave(), the no-JS posts.
- The JSON error bodies of update-deployment and /execute (for example SafeDeploymentController's "…so nothing was saved.") are only logged to the console. The JS shows its own copy.
- Evidence: `grep -rn -i "nothing was sent|nothing was saved|nothing changed|nothing was set up"` over both modules' src, js and templates, and `grep -rn "\.error\b"` over the JS (only console logging reads a body's error).

### Tests (vitest, tests/web3)

- wallet-errors: the wrapped -32603 (as ethers 6.16 wraps it) is `wallet_rpc`; -32000 and -32099 too; a fee shortfall and 4001 keep their kinds.
- For every other kind, once the send started (or with a send ID), the copy is the "may have sent" copy. A refusal still says "Nothing changed".
- Set-up, personal and group:
  - the wrapped -32603 from sendTransaction: "Checking…", then the address read, then the "may have sent" copy, no button, nothing posted;
  - code at the address after the throw: "on the public record";
  - a send ID, then wait() fails: the ID goes to update-deployment, and the page waits;
  - a send ID the site couldn't record: posted again, then the "may have sent" copy;
  - controls: a refusal says "Nothing changed"; a failed configuration read before the wallet still says nothing was sent.
- Send payment:
  - the wrapped -32603 from executeTransaction: "Checking…", a nonce read, no post, no button;
  - the nonce moved past: "moved past this one";
  - a first post that fails is posted again, and its answer shows.
- Approval change: the wrapped -32603, the nonce moved past, wait() failing with a send ID, and /execute failing.

**Flipped on purpose:**
- Fix 10's test "restores the button when the first post fails" is now "never restores the button when the first post fails". The wallet had returned an ID, so the payment may be on its way.
- describe() on a raw -32603 now gives the `wallet_rpc` copy, not "on our side, and nothing was sent".
- message('unknown') with a send ID gives the "may have sent" copy.

**Mutants** (each restored, `git diff` empty after):
- No `sendStarted = true` in treasury-deployment.js: 2 tests fail.
- No `wallet_rpc` in classify(): 2 tests fail.

### Test runs (fix 12)

- vitest tests/web3: 5 files, 118 tests pass (RED: 20 failed, 98 passed). Then 120 with the follow-up below.
- **Follow-up (changed in GREEN without a RED):** the pre-send "account already at the address" path's new copy had no test. Two cases now pin it (personal and group). Mutant: that branch removed in safe-deployment.js fails the personal case.
- Both modules' tests/src/Unit/Guard (copy rules, D-15, literals): OK (6 tests each).
- Full suites after the GREEN commits (SSA 97b83c9, GT a431cf1): safe_smart_accounts OK (681 tests, 10063 assertions); group_treasury OK (202 tests, 7671 assertions).
- Free disk after: 38 GB.

### New user-facing strings (for the 21-29 copy review)

- "Your wallet may have sent this. Checking…"
- "Your wallet may have sent this, and we couldn't check it yet. Look at your wallet's activity before you try again."
- "The public record has moved past this one, so it was sent or replaced. Reload this page to see which."
- "The account is on the public record, but this site couldn't record it yet. Reload this page. If it still isn't set up, tell whoever looks after your community's site."
- "Your wallet ran into a problem. Check your wallet, then try again." (wallet_rpc before any send)
- Retired: "Something went wrong on our side. Check the public record before trying again."

### Open items (reported, not fixed)

- **A set-up whose send landed but whose ID the site never got** can't be adopted. recheckDeployment() needs an ID and an address. Reloading offers Finish setting up again, and that ends at the same "on the public record" copy. Linking such an account is a product call.
- **A payment or change whose send threw without an ID** stays without a hash on the server. The page's nonce check (D-28) shows it as replaced once the Safe moves past it, even when it was this send that moved it. 21-30's dropped-send work may want to look at this.
- **Approval changes still post the ID after wait()** (the 21-27 open item). Fix 12 only makes the failure path honest.

## Fix 13: approval changes post the hash first (orchestrator ruling, 2026-11-07)

Test first: RED commit, then GREEN, all pushed to the desktop hub.
Evidence: `tdd-red/21-25-fix13-red-vitest.txt` and `tdd-red/21-25-fix13-server-guards.txt`.

| Repo | RED | GREEN |
|------|-----|-------|
| fresh3 (vitest) | `43f7da9` | |
| safe_smart_accounts (server guards) | `18c6014` (passes first run, see below) | |
| safe_smart_accounts (JS) | | `beeda6a` |

### The bug

- safe-configuration-manager.js posted an approval change's send hash to /execute only after `wait()`, so only once the block was mined.
- A reload mid-send lost the hash. It is the same gap fix 10 closed for payments in transaction-manager.js.

### The fix (mirrors fix 10)

- The hash goes to /execute the moment the wallet returns it.
- Unless that first answer is already final, the flow waits for the block and posts the same hash again (a re-check).
- A failed `wait()` is swallowed: the server has the hash, and the public record decides.
- Once the server has the hash, no error brings the button back. The panel shows the waiting state.
- A 409 on the first post still reads the change's row from /status (21-27).
- A first post that fails still goes to fix 12's path: the hash is posted again, and the copy says the wallet may have sent it.

### Where the guards are

- **The send control.** A change is a safe_transaction, so its page is PaymentView's. A pending change with a hash is `waiting_confirmation`, which renders no `safe-transaction-execute` and no "Send payment".
  - Test: PaymentViewTest::testApprovalChangeWithHashOffersNoSecondSend (new, an addOwner change).
- **The server's 409.** /execute refuses a second, different hash while one is pending. The rule is generic since fix 10.
  - Tests: ReceiptVerifierTest::testSecondHashForAnApprovalChangeIsRefused (409, nothing read, approvers unchanged) and testSameHashForAnApprovalChangeIsRechecked (both new).
- **Note:** executeConfigurationChange() has no caller in PHP or Twig today. Approval changes are sent from their payment page, through transaction-manager.js, which fix 10 already made hash-first. This fix closes the gap for any future caller of the exported function.

### Tests

- vitest (tests/web3/safe-configuration-flows.test.ts), five new cases:
  - the hash is posted right after executeTransaction(), then again after `wait()`;
  - a final first answer posts once and never waits;
  - `wait()` fails after the hash is stored: the page waits, no button;
  - the re-check post fails after the hash is stored: the page waits, no error, no button;
  - the first post fails: it is posted again, the "may have sent" copy shows, no button.
- The old order test expected `wait()` before /execute. It now expects /execute right after executeTransaction(), and no `wait()` when the first answer is final.
- RED: 6 failed, 119 passed. GREEN: 125 passed.

**The server tests passed on their first run.** They pin generic rules for a change row; they are not faked into a RED. Their firing is proven by mutants instead:
- the 409 check off: 2 ReceiptVerifierTest tests fail (the payment one and the new change one);
- PaymentState ignoring the hash: 4 PaymentViewTest tests fail, the new one included;
- the JS catch without the hash-stored branch: 1 vitest test fails.
Each was restored byte-identical.

### New user-facing strings

None. The panel shows the existing waiting, sent or didn't-go-through text.

## Fix 14: "Save approval settings" saves with JavaScript on (21-28 a11y run, orchestrator ruling 2026-11-07)

Test first: RED commits, then GREEN, all pushed to the desktop hub.

| Repo | RED | GREEN |
|------|-----|-------|
| fresh3 (vitest) | `497c8f3` | |
| fresh3 (browser specs: a11y and e2e) | `80a953b` | |
| safe_smart_accounts (JS) | | `f388d55` |

Evidence in `tdd-red/`:
- vitest: `21-25-fix14-red-vitest.txt`, `21-25-fix14-green-vitest.txt` (with the mutants);
- a11y lane: `21-25-fix14-red-a11y.txt`, `21-25-fix14-green-a11y.txt`;
- e2e lane: `21-25-fix14-red-e2e.txt`, `21-25-fix14-green-e2e.txt`.

### The bug

- safe-configuration-manager.js disabled "Save approval settings" inside the submit event (`flowPanel.inFlight`).
- A browser leaves a disabled button out of the form data it posts. So the post had no `op` for Save.
- Drupal then took the form's first button, the first "Remove ‹name›".
- Result: nothing was saved, no message showed, and the first approver row went from the form.
- It hit every approval settings save with JavaScript on, personal and group.

### Why no test caught it

- **The vitest pinned the bug.** Its stub flow panel only recorded the call, and the test asserted `inFlight` ran synchronously inside the submit event. Nothing modelled what the browser posts.
- **No browser test pressed Save with the in-flight marker in place.**
  - 21-28's a11y spec found the bug, and worked around it (it removed the marker) so it could reach the failed-save state.
  - The e2e suite covers set-up, funding, balances, linking and payments, but never approval settings.
- **PHP Functional tests post without JavaScript.** Without JS the button isn't disabled, so the save works there.

### The fix (mirrors transaction-form.js)

- `inFlight()` runs in a `setTimeout(0)`, after the browser has read the form. The button and its own value are posted.
- A second submit while one is on its way is ignored (`data-safe-submitting`, then `preventDefault()`).
- A page the browser brings back from its cache gets its button back (`pageshow` with `persisted`), so the form never stays locked.
- A row's "Remove" button is untouched: the handler only acts when Save is the submitter.

### Tests

**vitest** (`tests/web3/submit-keeps-submitter.test.ts`, new). A browser model in the spec's order: the submit listeners run, then the browser reads the entries (the submitter only if it isn't disabled, with its value then), then timers. Each handler runs with the real flow-panel.js, so `inFlight()` really disables the button.
- Approval settings: posts `op=Save approval settings`, then shows "Saving…"; a double-click posts once; a "Remove" press leaves Save alone; a page restored from cache gets its button back.
- The sweep pins (below) for the other three submit handlers.
- A source test: every `addEventListener('submit'` in the two modules' js/ must be one of the four covered files.
- The old test in safe-configuration-flows.test.ts expected the synchronous call. It now expects the call only after the timer.
- RED: 4 failed, 129 passed. GREEN: 133 passed.

**Mutants** (each restored byte-identical; vitest tests/web3 after each):

| Mutant | Result |
|--------|--------|
| config manager: `inFlight` back inside the submit event | 4 fail |
| config manager: no double-submit guard | 1 fails |
| config manager: `pageshow` keeps the flag | 1 fails |
| transaction-form.js: `inFlight` inside the submit event | 1 fails |
| treasury-forms.js: `inFlight` inside the submit event | 2 fail |
| treasury-refresh.js: `disabled` inside the submit event | 1 fails |
| source test: a new, unpinned submit listener | 1 fails |

**a11y lane** (fresh3-p21-a11y, `tests/a11y/treasury.spec.ts`):
- New test "T7 approval settings: Save with JavaScript on posts the save (fix 14)". An unchanged save must post `op=Save approval settings`, post no "remove" key, show "Nothing changed, so nothing was proposed." and keep every "Remove" button. Only Save reaches that message, and it writes nothing, so it can run again.
- The T7 failed-save test no longer removes the in-flight marker (21-28's workaround). WINDOWS.md #36 is marked fixed.
- RED, on safe_smart_accounts 7ca27ff (pre-fix): both tests fail. The posted `op` list is empty, and the failed-save alert never shows.
- GREEN, after `site.sh code` and `drush cr` (safe_smart_accounts f388d55): 3 of 3 T7 tests pass. The two T7 axe results still have 0 violations.
- The fixture scenario is `ok` afterwards.

**e2e lane** (fresh3-e2e, `tests/e2e/group-fund.e2e.ts`, injected test wallet, ethereum_sepolia local anvil):
- New last test of the serial block, "approval settings save with JavaScript on", on the run's own 2-of-2 fund:
  - an unchanged save: the post carries `op=Save approval settings`, "Nothing changed, so nothing was proposed." shows, and no approver row goes;
  - then a real change (2 approvals to 1): "Change proposed. …" shows, the list gains one change, the database has it as a pending change of this fund with no send hash, and the chain still has the same owners and threshold 2.
- RED, run 20261107T122722Z-fix14-red, site on safe_smart_accounts 415150a (pre-fix): the new test fails (the posted `op` list is empty); the other four pass.
- GREEN, run 20261107T123329Z-fix14-green, 5 minutes later, after `tests/e2e/site/build.sh` (a refresh, not --reinstall, 19 s) moved the site to f388d55: 5 of 5 pass.
- Each run: one network, the fresh3-e2e run lock held, the chain started for the run and stopped after (no anvil container left running). fresh3-e2e stays up for 21-30.

### Sweep: every handler that disables a button (SSA, GT and siwe_login)

| File:line | What it is | Native form post? | Status |
|-----------|-----------|-------------------|--------|
| safe_smart_accounts/js/safe-configuration-manager.js:101 (before the fix) | Save approval settings, submit event | Yes | **Broken. Fixed here** (f388d55) |
| safe_smart_accounts/js/transaction-form.js:55 | Propose a payment, submit event | Yes | OK (deferred). Pinned by the sweep vitest |
| group_treasury/js/treasury-forms.js:58 | Group propose and link forms, submit event | Yes | OK (deferred). Pinned by the sweep vitest and group-treasury-forms.test.ts |
| group_treasury/js/treasury-refresh.js:47 | Refresh balances, submit event | Yes | OK (deferred). Pinned by the sweep vitest |
| safe_smart_accounts/js/transaction-manager.js:163, :280 | Approve and Send, click with `preventDefault()` | No (fetch) | Not affected |
| safe_smart_accounts/js/safe-deployment.js:137 | Finish setting up, click with `preventDefault()`, or after the create form's AJAX answer | No | Not affected |
| group_treasury/js/treasury-deployment.js:90 | After the set-up form's AJAX answer (`treasuryCreated`) | No (Drupal AJAX already sent the form) | Not affected |
| safe_smart_accounts/js/safe-configuration-manager.js:247 (now :269) | executeConfigurationChange(); no caller | No | Not affected |
| siwe_login/js/siwe-connect.js:41 | "Connect your wallet", click on a `type="button"` outside any form; re-enabled in `finally` | No | Not affected (read only; Phase 19 owns it) |
| siwe_login/js/siwe-web3onboard.js:262 | Sign-in button, click with `preventDefault()`; re-enabled in `finally` | No | Not affected (read only) |
| siwe_login/js/siwe-login.js | Sign-in button click; never disables it | No | Not affected (read only) |

siwe_login has no submit listener. Its two server forms (UsernameCreationForm, EmailVerificationForm) have no JavaScript submit handler.

### New user-facing strings

None.

### Test runs (fix 14)

- vitest tests/web3: 6 files, 133 tests pass (RED: 4 failed, 129 passed).
- Full suites after the GREEN (fresh3-p21): safe_smart_accounts at f388d55 OK (690 tests, 10262 assertions); group_treasury at c1c06ef (unchanged) OK (211 tests, 7754 assertions).
- fresh3-e2e after the runs: `drush status` bootstrap Successful, no anvil container running. It was refreshed, not reinstalled.
- Free disk after: 37 GB.

## Other 21-28 open decisions closed with fix 14 (2026-11-07)

Commits: safe_smart_accounts `3943e9c` (fixture README); fresh3 `9a5a9dc` (run.sh, global-setup.ts, helpers/site.ts, build.sh, gates proofs) and `e5bec0e` (plans, READMEs, UI-SPEC, this write-up).

**The fixture-off check was blind** (21-28 open decision 2).
- `safe_smart_accounts_rpc_fixture` is `hidden: true`, and `drush pml` leaves hidden modules out. So `pml | grep rpc_fixture` printed nothing even while the module was on.
- Two guards had the same blind check, and could never refuse: tests/e2e/run.sh and tests/e2e/global-setup.ts.
- The check now reads `drush config:get core.extension module`. An enabled module is an indented `safe_smart_accounts_rpc_fixture: 0` line.
- `drush config:get core.extension module.safe_smart_accounts_rpc_fixture` prints `0` when on and `null` when off, but exits 0 either way. So scripts use the grep form.
- Changed: the fixture README (safe_smart_accounts), run.sh, global-setup.ts (through `rpcFixtureEnabled()` in helpers/site.ts), and the check text in 21-08, 21-28, 21-29, 21-30, 21-41, 21-43 and 21-44 plans, the e2e-evidence README, 21-44-SUMMARY and the a11y README. Each is marked "(corrected 2026-11-07)".
- Proof, `gates/21-25-fixture-off-check.txt`: on fresh3-p21-a11y (module on) the old check finds nothing and the new one finds it; on fresh3-e2e (module off) neither does. run.sh pointed at fresh3-p21-a11y now refuses with exit 2, before its lock and the chains.

**build.sh attached the e2e chains to any lane site** (21-28 open decision 4).
- `fork.sh connect all` now runs only for fresh3-e2e. fresh3-p21-a11y reads canned fixtures and never joins the chains.
- Proof, `gates/21-25-build-connect-scope.txt`: the block, run with a stub fork.sh, calls `connect all` for fresh3-e2e only. The refusal self-check still exits 2 for other projects. No build was rerun for this.

**big_pipe is off** (21-28 open decision 3, ruling (b)). 21-UI-SPEC T1 now marks the loading skeleton a no-JS/edge state only: the page waits for the chain read on the server. The a11y README's Loading skeleton note says its evidence reflects that server-side wait. Both carry "(ruled 2026-11-07)".

## Fixes 15 to 17: lost and dropped sends (orchestrator rulings, 2026-11-07; gate 21-30)

Three fixes, each test first (RED commit, then GREEN commit), all pushed to the desktop hub.
Evidence is in `tdd-red/21-25-fix{15,16,17}-*.txt` (RED runs and mutants).

| Fix | Repo | RED | GREEN |
|-----|------|-----|-------|
| 15. Dropped send | safe_smart_accounts | `eb83062` | `18acca6` |
| 15. Registry block timing | fresh3 (localnodes_web3 YAMLs, evidence) | | `264c67f` |
| 16. CREATE2 adoption | safe_smart_accounts | `9fb5327` | `12a3cce` |
| 16. CREATE2 adoption (group tab) | group_treasury | `1dbe491` | `137b427` |
| 17. "Replaced" only when it is | safe_smart_accounts | `3b08fa2` | `6711ad2` |
| 17. "Replaced" only when it is (group page) | group_treasury | `a694ae4` | `769688d` |

### Fix 15: a send that never reaches the public record

**The bug.** A payment or change kept a stored send hash whose transaction was never mined (a node or the wallet dropped it). It waited for ever, and the /execute 409 kept "Send payment" away.

**The fix** (ReceiptStatusUpdater::recheckExecution(), on each re-check that finds no receipt):
- The first such check notes the block height (key-value `safe_smart_accounts.send_watch`).
- N blocks later, a send no node knows (`eth_getTransactionByHash` is null) is dropped:
  - the Safe's nonce is still at the payment's (or below): the hash is cleared, the status stays pending, and the safeTxHash, nonce and approvals stay. "Send payment" comes back, with a plain note;
  - the nonce moved past it: the Safe's ExecutionSuccess for this payment's safeTxHash is looked for first, from the first-seen block minus N. A wallet's speed-up sends the same payment under another hash. Found: that transaction's receipt is verified like any send, and the payment is Sent. Not found: the payment failed, and its hash is cleared (no record link to a send that never happened). The page shows the existing "This payment didn't go through. No money moved."
- A node that still knows the send (an underpriced one can wait a long time) changes nothing.
- A failed read changes nothing; the next check tries again.

**N per chain** (in the registry, as the ruling preferred; a code constant tripped the D-07 literal guard):
- New registry fields `drop_after_blocks` and `block_seconds` (schema, entity, admin form under "Send checks").
- Shipped: `ethereum_sepolia` 50 blocks (12 s blocks, about 10 minutes), `base_sepolia` 300 blocks (2 s blocks, about 10 minutes).
- An entry without them uses 300 blocks and 1 s (ChainTiming), so nothing counts as dropped too early.
- The e2e lane's anvil chains use the same entries, so the suite mines 50 or 300 blocks.

**New RPC reads.** `EthRpcClient::ALLOWED_METHODS` gains `eth_blockNumber`, `eth_getTransactionByHash` and `eth_getLogs` (read-only; COVERAGE.md had them as opt-outs, now INTEGRATE). Still no send or sign method.

**Tests** (SendReconcileTest, Kernel):
- under N blocks: nothing changes, and no mempool or nonce read;
- still known after N blocks: nothing changes, no nonce read;
- dropped at the same nonce: hash cleared, safeTxHash, nonce and approvals kept, "Send payment" and the note on the page, a new hash accepted by /execute (no 409);
- dropped and the nonce moved, no ExecutionSuccess: failed, hash cleared, no record link; eth_getLogs filters on topics[1] for Safe 1.4.1;
- dropped but the same payment ran under another hash: Sent with that hash, after its receipt is verified.

**Mutants** (each restored byte-identical; `tdd-red/21-25-fix15-mutants.txt`):
- no N wait: the under-N test fails;
- no mempool check: 4 tests fail;
- no execution search: 2 fail;
- always resend: 2 fail.

**Changed in GREEN:** the RED test's network gained `block_seconds` and `drop_after_blocks` (the registry decision came after the RED), and its nonce is 0 (the kept legacy next-in-line check on /execute).

### Fix 16: a set-up whose deploy landed without its hash

**The bug.** A set-up whose deploy was mined, but whose hash never reached the site (the browser closed, the post failed), stayed `pending` for ever. "Finish setting up" then ended at fix 12's "on the public record" copy, which tells the member to reload.

**The fix:**
- `PredictedAddress`: the CREATE2 address protocol-kit deploys a predicted Safe to (setup() with the stored owners in order, the threshold, the registry's fallback handler; the salt nonce; the factory's `proxyCreationCode()`, read once and kept; the registry's singleton). Checked against two Safes the browser deployed in the 21-44 run (fresh3-e2e funds 1 and 4).
- ReceiptStatusUpdater::recheckDeployment() on a pending or deploying account with no hash adopts it at that address, only when:
  - code is there;
  - the chain's owners and threshold are the stored ones, and the account owner's SIWE-linked wallet is one of the owners (21-19, 21-20, the same ownersMatch());
  - no other account holds the address.
- Otherwise nothing changes. No hash is made up; deployment_tx_hash stays empty. The Safe's own VERSION() is kept (fix 9). Throttled like the re-check.
- Where it runs: the group fund tab (it already re-checked pending funds; a pending tab is now never cached, so a reload checks), and the personal account page for a pending set-up with no hash.

**Tests:**
- PredictedAddressTest (Unit): both browser-deployed vectors; owner order, threshold and salt each change the address; a bad threshold is refused.
- CreateAdoptionTest (Kernel): match adopts; other owners, another threshold, no code, and an owner whose linked wallet isn't an owner each leave it pending; the personal page adopts on view.
- TreasuryStatesTest (GT): a pending fund's tab adopts on view; a pending tab isn't cached.

**Mutants** (`tdd-red/21-25-fix16-mutants.txt`): owners never checked (3 fail), no linked-wallet rule (1), salt ignored (2), the page doesn't adopt (1).

### Fix 17: "Replaced" only when it was replaced

**The bug.** A send that threw before its hash reached the site left the payment pending with no hash. Once the Safe's nonce moved, the page said "Replaced", even when this very send moved it.

**The fix:**
- ReceiptStatusUpdater::settleReplaced(): for a pending payment with no hash whose nonce the Safe moved past (its snapshot), the Safe's ExecutionSuccess for this payment's safeTxHash is looked for, from about the block the payment was proposed in (its creation time, the entry's block time, an hour's margin) to now:
  - found: that transaction's receipt is verified like any send, so the payment is Sent with it;
  - not found: "Replaced" for good (key-value `safe_smart_accounts.replaced_checked`); the next view reads nothing.
- The event layout comes from the Safe's own stored version (fix 9): topics[1] from 1.4.0 (the node filters), data word 0 before (every ExecutionSuccess of the Safe in the range, one per nonce, filtered here). An unknown version is read once and kept.
- A long range is read 5,000 blocks per request, at most 6 per view, and carries on at the next view.
- PaymentState says "Replaced" only after that search. Until then such a payment reads as waiting for the public record ("Waiting for confirmation"), with no button.
- Both payment pages (personal and group) settle it before they render.

**Tests:**
- SendReconcileTest: Safe 1.4.1 (the 21-43 log, as eth_getLogs) and Safe 1.3.0 (Run 1b's real log, captured with eth_getLogs: `getlogs-exec-success-130.json`) both become Sent with the log's transaction; no ExecutionSuccess gives "Replaced" (and "Waiting for confirmation" before the search), then no further reads; a nonce not moved reads nothing; the personal page settles before it renders.
- TreasuryPaymentsTest (GT): the group payment page searches first, then says "Replaced", and the next view reads nothing.

**Mutants** (`tdd-red/21-25-fix17-mutants.txt`): "Replaced" without the search (1 fails), the search skipped (4), the layout not from the Safe's version (1), the page doesn't settle (1).

**Changed in GREEN:** the tests that render "Replaced" (PaymentViewTest twice, TreasuryReaderTest twice, GT's list test) mark the payment as searched first (`markReplacedSearched()`), and PaymentViewTest now also checks it reads as waiting before the search.

### Test runs (fixes 15 to 17)

- Full suites after each fix, on fresh3-p21 (pre-reconcile lock):
  - after fix 15 (SSA 18acca6, GT 955684f): safe_smart_accounts OK (700 tests, 10514 assertions); group_treasury OK (214 tests, 7784 assertions);
  - after fix 16 (SSA 12a3cce, GT 137b427): OK (710 tests, 10652 assertions); OK (216 tests, 7843 assertions);
  - after fix 17 (SSA 6711ad2, GT 769688d): OK (715 tests, 10784 assertions); OK (216 tests, 7848 assertions).
- vitest tests/web3: 6 files, 134 passed after each fix (no JS changed).
- phpcs (Drupal, DrupalPractice) on every changed file: no finding on a changed line. The ones left are older lines (long array lines in older tests, SafeAccountController's whitespace and missing end-of-file newline, a lowercase docblock in GroupTreasuryController).
- The rerun on the merged lock (reconcile/v3) is recorded in 21-30-SUMMARY.

### New user-facing strings (for the copy review)

- "The last send of this payment never reached the public record, so nothing was sent. It can be sent again." (fix 15, payment page)
- Admin form (site admins only): "Send checks"; "Seconds per block"; "The network's usual time between blocks. 0 uses 1 second."; "Blocks before a lost send can be sent again"; "How many blocks a sent payment may go without a trace on the public record before it can be sent again. About ten minutes of blocks. 0 uses 300."
- Fix 16 and 17 add none: the account becomes active, or the payment shows the existing Sent, didn't-go-through, waiting or Replaced copy.

### Open items (reported, not fixed)

- **Fix 17 in lists before a page view.** The payments list and the fund card read PaymentState only. A payment below the nonce that nobody opened yet shows "Waiting for confirmation" in the list until someone opens its page (the search runs on the page). It never shows "Replaced" falsely.
- **ExecutionFailure isn't searched.** The ruling names ExecutionSuccess. A lost send whose payment ran and reverted (ExecutionFailure, the nonce still moves) reads as "Replaced" (fix 17) or failed (fix 15), not "didn't go through" with its record. No money moved either way.
- **A stale snapshot.** Fix 17 uses the fund's snapshot nonce (60 s window). Right after a lost send, the page can still offer "Send payment" until the snapshot is read again (Refresh balances, or a minute). Sending then fails in the wallet (the Safe's nonce moved). This is the existing D-28 behaviour.
- **The personal page now reads the chain** for a pending set-up with no hash (getCode at the predicted address, throttled to one read per 15 s). The 2026-11-06 ruling deferred chain reads on personal page views for `deploying` accounts with a hash; those still aren't re-checked there.

## Fixes 18 and 19: the list, and a send that ran and failed (orchestrator rulings, 2026-11-07, after 21-30)

Two fixes, each test first (RED commit, then GREEN commit), all pushed to the desktop hub.
Evidence is in `tdd-red/21-25-fix{18,19}-*.txt` (RED runs and mutants).

| Fix | Repo | RED | GREEN |
|-----|------|-----|-------|
| 19. ExecutionFailure is searched too | safe_smart_accounts | `b70d8b2` | `95a52a2` |
| 18. The payments list settles its rows | safe_smart_accounts | `d6d5bcd` | `c838c29` |
| 18. The payments list settles its rows (group fund) | group_treasury | `7a511b3` | `3fbb53b` |
| 18. The browser check of the list | fresh3 (tests/e2e/send-recovery.e2e.ts) | | `dcc2bd0` |

Fix 19 went first, because it changes the search's request and answer; fix 18's tests then check the final shape.

### Fix 19: a lost send that ran and failed

**The bug.** The execution search (fixes 15 and 17) looked only for ExecutionSuccess. A lost send whose payment ran and failed (ExecutionFailure: the Safe used the nonce, and the payment's call failed) read as "Replaced" (fix 17) or as a send that never happened (fix 15).

**The fix** (safe_smart_accounts):
- ExecutionFinder reads both events in one eth_getLogs per block chunk: topic 0 is either event.
  - Safe 1.4.0 and later: `[[ExecutionSuccess, ExecutionFailure], safeTxHash]`; the node filters on topics[1].
  - Before 1.4.0: `[[ExecutionSuccess, ExecutionFailure]]`; the hash is data word 0, filtered here.
  - The layout comes from the Safe's own stored safe_version (fix 9). Both events have the same layout in each version.
  - It says which event it found.
- A found transaction is verified like any send (ReceiptVerifier). An ExecutionFailure gives FAILED, so the payment fails with that record (the record link is the transaction that ran it).
- A key-value mark (`safe_smart_accounts.execution_failed`) gives the page its copy. PaymentState carries it as `execution_failed`.
- It is never "Replaced" and never resendable: the status is failed, and the nonce is used.
- Both paths use it: fix 15 (dropped, nonce moved) and fix 17 (no hash, nonce moved).

**Tests** (SendReconcileTest):
- Safe 1.4.1: fix 9's built ExecutionFailure (`receipt-exec-failure-141`), as an eth_getLogs answer and as the receipt: failed, with that hash; the request asks for either event.
- Safe 1.3.0: Run 1b's captured eth_getLogs answer and receipt, with topic 0 swapped for ExecutionFailure (as fix 9's tests build it): failed.
- Fix 15's path: dropped, and the same payment ran and failed under another hash: failed, not resendable.
- Each checks the page: the new copy, no "didn't go through", no "in its place", no "It can be sent again", no Send button.

**Mutants** (`tdd-red/21-25-fix19-mutants.txt`): ExecutionSuccess only (5 fail), a failure log not matched (3), the mark not kept (3), the page ignores the mark (3).

**Changed in GREEN:** the three topic assertions of fixes 15 and 17 now expect either event.

**Finding (reported, not fixed): this app's own payments can't produce an ExecutionFailure.**
- Every payment here is signed with safeTxGas 0 and gasPrice 0 (protocol-kit's defaults; SignatureVerifier::safeTxHash() builds the hash the same way).
- With both at 0, Safe 1.3.0 and 1.4.1 revert the whole transaction when the payment's call fails (GS013). They emit no ExecutionFailure, and the nonce isn't used.
- So fix 19's found-failure branch is proven by Kernel tests, but no browser flow can produce it. It guards payments made with safeTxGas or gasPrice above 0 (none today).

### Fix 18: the payments list settles its rows

**The bug.** The payments list and its badges read PaymentState only. A payment below the Safe's nonce that nobody opened showed "Waiting for confirmation" until someone opened its page (fix 17's open item).

**The fix:**
- `ReceiptStatusUpdater::settleList()` (safe_smart_accounts). For each pending row whose nonce is below the Safe's snapshot nonce:
  - a stored send is re-checked (recheckExecution(), fix 15);
  - one with no hash is searched for on chain (settleReplaced(), fixes 17 and 19).
- A row then reads as on its page: Sent, Replaced, failed or resendable.
- Throttled like fix 16: at most once per `rpc.refresh_min_interval` (15 s) per account or fund (key-value `safe_smart_accounts.list_settle`).
- At most 5 rows per run (`LIST_SETTLE_LIMIT`), lowest nonce first; the rest wait for the next run. Each row can cost a receipt read, or a block number, a safeTxHash and up to 6 eth_getLogs.
- Rows already settled as Replaced, and rows at or above the nonce, start no run.
- Callers: the personal list (SafeAccountManageForm, the approval settings screen) and the group fund's list (GroupTreasuryController::paymentsList()). The checks save the loaded payments, so the rows read the new state.
- The group list is a lazy builder cached for the stamp's window (SafeUi::STAMP_MAX_AGE), invalidated by any payment save or snapshot read. With the throttle, a fund's list searches at most once per 15 s, and only when it is rebuilt.
- The fund card's counts still read PaymentState only.

**Tests:**
- SendReconcileTest (personal list): Sent in the list without a page view; Replaced, then the 15 s throttle (a second row waits, then settles after 15 s), and settled rows start no run; the 5-row limit (lowest first; the sixth after 15 s); a row at the nonce reads nothing and starts no run.
- TreasuryPaymentsTest (GT): a payment the fund moved past reads "Replaced" in the list; within 15 s a new one waits; 15 s later it is searched.

**Mutants** (`tdd-red/21-25-fix18-mutants.txt`): no throttle (SSA 1, GT 1 fail), no row limit (1), highest nonce first (1), the personal list doesn't settle (3), the group list doesn't settle (GT 1), settled rows start a run (2), rows at the nonce checked (1).

**Changed in GREEN:**
- The throttle and limit tests now queue the answers a read would use, and assert they stay unused. With an empty mock queue, a read's error was caught and looked like no read, so the first mutation round let "no throttle" and "no row limit" survive.
- Two tests were added in GREEN: the row limit, and rows at the nonce. The limit is a guard the ruling didn't name; it bounds what one list view can read.

**Browser:** send-recovery.e2e.ts's lost-send-hash flow now reads the fund tab's list row before opening the payment page: "Sent", and the row is `executed`. Since fix 18, the list settles it first, so the page's own search (fix 17) is covered by the Kernel tests only.

### Test runs (fixes 18 and 19)

- After fix 19 (SSA 95a52a2): safe_smart_accounts OK (718 tests, 10897 assertions).
- After fix 18 (SSA c838c29, GT 3fbb53b): group_treasury OK (217 tests, 7897 assertions); safe_smart_accounts had 1 error (SafeAccountManageFormTest::testFailedSaveRollsBackEveryRow: the list's new search used the answers queued for the save). Fixed in the test fixture, SSA 5cd8261.
- Final (SSA 689c397, GT 271427e): safe_smart_accounts OK (722 tests, 11006 assertions); group_treasury OK (217 tests, 7897 assertions).
- vitest tests/web3: 6 files, 134 passed (no JS changed).
- phpcs (Drupal, DrupalPractice) on every changed file: no finding on a changed line (SSA 689c397 and GT 271427e fixed two method names, a doc comment and two long lines in the new tests).
- Browser: run 20261107T194300Z, both networks back to back, 26 passed and 1 skipped each (21-LIVE-CHECK, "Run 2 addendum").

### New user-facing strings (for the copy review)

- "This payment ran but failed, so nothing was sent. Propose it again if it's still needed." (fix 19, payment page; personal and group)
- Fix 18 adds none: the list shows the existing badges.
- No string is retired: the generic "This payment didn't go through. No money moved." is still used for other failures. The new copy has no banned word (CopyRulesTest passes).
