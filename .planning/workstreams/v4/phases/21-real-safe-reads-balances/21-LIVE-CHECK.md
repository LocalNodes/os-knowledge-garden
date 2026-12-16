# Phase 21 Live Check: Run 1 (before) and Run 2 (after)

**Purpose:** the human half of the D-01a regression check. Run 1 proves the kept Safe flows (create/deploy, propose, sign, execute) still work on the fresh3 DDEV site **before** any Phase 21 server change. Run 2 repeats it at phase end (21-30). This file also settles D-12 and records the D-08 test Safes.

**Site:** https://fresh3.ddev.site (local DDEV). **Network for Run 1:** Ethereum Sepolia (test network, free test ETH).

Only public addresses and transaction hashes go in this file. Never a seed phrase, private key or session cookie (T-21-03).

## Baseline code identity (recorded 2026-11-05T14:48Z by the 21-02 executor)

| Repo | Branch | HEAD | Notes |
|------|--------|------|-------|
| `repos/safe_smart_accounts` | `21-real-reads` | `dacb3ad8bd04de2e465090ff1c02b1b4cbb5a4f2` | 16 local commits over `1.0.x` = `origin/1.0.x` = `9cb8e8128668c6ace74afc6790ba39c997e25775`. Working tree clean. |
| `repos/group_treasury` | `21-real-reads` | `57f1b62e60cc29a053280a2ab4f163a892e0adef` | Same as `1.0.x` and `origin/1.0.x` (no commits yet). Working tree clean. |
| `repos/siwe_login` | `beta8` | `4c0a6f0729807cac7c8aa98291d4bae5102b0102` | Read only (Phase 19 owns it). 21-01 saw `004eeb9`; the Phase 19 pane has moved it since. Working tree clean. |
| fresh3 | `main` | `6dd20dc3e34fd4384eb7d3f064c5a660f7cee7d8` | At the start of 21-02. |

Commands used: `git -C repos/<module> rev-parse HEAD`, `git -C repos/<module> branch --show-current`, `git -C repos/<module> rev-parse 1.0.x origin/1.0.x`.

**The site runs the branch code, not plain 1.0.x.** `html/modules/contrib/safe_smart_accounts`, `group_treasury` and `siwe_login` are symlinks into `repos/`. So the live site serves `21-real-reads` at `dacb3ad`. What that branch changes compared with `1.0.x`:

- **Modified:** `composer.json` (adds `brick/math`, `kornrunner/keccak`), `config/schema/safe_smart_accounts.schema.yml` (new schema), `safe_smart_accounts.services.yml` (adds `safe_smart_accounts.network_registry` and `safe_smart_accounts.eth_rpc_client`).
- **Added:** new classes under `src/Abi`, `src/Entity/SafeNetwork*`, `src/Network`, `src/Rpc`, `src/Value`, plus tests.
- **Unchanged:** every file the kept flow uses: controllers, forms, `js/`, `libraries/`, routing. Nothing on the kept flow calls the two new services yet.

**Pending entity update (not fixed here):** `\Drupal::entityDefinitionUpdateManager()->needsUpdates()` returns TRUE with `safe_network: The Network entity type needs to be installed.` This comes from 21-05's new config entity type. The executor didn't run `updb` or any entity update, because site changes are off limits. SafeNetwork is a config entity and nothing on the kept flow reads it. So I expect no effect on Run 1, but that's my reading of the code, not something I tested. The status report may show a "Mismatched entity" warning.

### Enabled web3 modules

`ddev drush pml --status=enabled --format=list | grep -E 'siwe|safe|treasury|localnodes_web3'`:

```
group_treasury
social_group_treasury
safe_smart_accounts
siwe_login
localnodes_web3
```

No WaaP module is installed (`pml | grep -i waap` is empty).

### Settings that matter for the run

- `safe_smart_accounts.settings`: `network.sepolia.chain_id: 11155111`, `rpc_url: 'https://eth-sepolia-testnet.api.pocket.network'` (answers `eth_chainId` → `0xaa36a7`, checked 2026-11-05). There is no `api.mock_mode` or `blockchain.mock_mode` key: both read back `NULL`. So **mock mode is ON** through the `?? TRUE` default in `SafeApiService::isMockMode()` and `SafeBlockchainService`.
- The browser flow is hard-wired to Ethereum Sepolia: `group_treasury/js/treasury-deployment.js:53` (`chainId !== 11155111` → "Please switch to Sepolia testnet in your wallet") and `safe_smart_accounts/js/safe-sdk-manager.js:22` (`SEPOLIA_CHAIN_ID = 11155111n`).
- `siwe_login.settings`: `chain_id: 1`, `injected_wallets_enabled: true`, `web3onboard_enabled: false`, `require_email_verification: false`, `require_ens_or_username: true`. The server builds the sign-in message with this chain id (`SiweAuthController.php:172`, `siwe-login.js:94`). The message's "Chain ID: 1" is only text in the message, and signing it costs nothing. The wallet can stay on Sepolia.
- Assets served (HTTP 200): `protocol-kit.bundle.js` (2,214,607 bytes), `js/transaction-manager.js`, `group_treasury/js/treasury-deployment.js`, and ethers 6.16.0 from `cdn.jsdelivr.net`.

### Stored data before the run (read-only queries)

- `safe_account`: one row, `id 3 | user 2 | active | sepolia | 0x7777777777777777777777777777777777777777 | threshold 1`. That's a fake address left over from earlier testing. It's linked to **group 1, "TM-37 check group"** (group_relationship id 2, plugin `group_safe_account:safe_account`).
- `safe_transaction`: 0 rows.
- User 2 = `0xc538...5cb6` (field_ethereum_address `0xc538fee0f1e1e43c4a85ba08b94e60a18b6a5cb6`), roles `authenticated, verified`. They are `flexible_group-group_manager` of group 1, may create flexible groups, and hold every non-admin Safe permission (create/manage/sign/execute).

### Treasury tab probe on unchanged code (D-01 baseline)

I rendered `GroupTreasuryController::treasuryTab()` for group 1 as user 2 (the organizer) with `ddev drush php:eval`. I used `account_switcher` and `renderer->renderInIsolation()`, so it was read only. The visible text, verbatim:

```
Safe Address: 0x7777777777777777777777777777777777777777 Network: Sepolia Balance: 0 ETH Signers Requires 1 of 1 signatures to execute transactions👤 0xc538fee0f1e1e43c4a85ba08b94e60a18b6a5cb6 Transactions Propose Transaction No transactions yet
```

- **Balance line:** `Balance: 0 ETH`. It comes from `'#markup' => ($accessibility['balance'] ?? '0') . ' ETH'` (GroupTreasuryController.php:332). The mock Safe info has no `balance`, so the `?? '0'` fallbacks print zero. This is the fake zero that criterion 1 removes.
- **Mock owner:** `TreasuryAccessibilityChecker::checkAccessibility()` (service `group_treasury.accessibility_checker`) returned, verbatim: `{"accessible":true,"balance":"0","threshold":1,"owners":["0x1234567890123456789012345678901234567890"]}`. That's `SafeApiService::getMockSafeInfo()`.
- **Difference from the plan's expectation:** the mock owner `0x1234…` appears **0 times in the rendered HTML** (`substr_count($html, "0x1234") = 0`). The page doesn't show the checker's owners. `buildTreasuryView()` reads its Signers list from the site's own `SafeConfiguration` (`safe_3`) instead (GroupTreasuryController.php:285-288). So the fake owner only decides whether the Safe counts as "accessible", and every address passes. The owners and threshold on the page are the site's stored copy, never read from the chain. The fake address `0x7777…` shows once, as the Safe Address.

### Anonymous page check

`/user/login` → 200 and shows a "Sign in with Ethereum" button (`#siwe-login-button`, block `block-siwe-login`). `/siwe/login` → 404. `/group/1/treasury` → 302 to `/group/1/about` when signed out (expected).

**Baseline verdict before Tom starts:** nothing I probed shows the kept flow is broken. The site is up, the scripts are served, the Sepolia RPC answers, and user 2 has every permission the flow needs. Only Tom's run can confirm the wallet steps.

## Before every live run: dev-database drift check

Run `ddev drush php:script scripts/ops/check-entity-column-drift.php` (read-only). It must print `OK`.
- Why: on 2026-11-06 (Run 1b step c), every proposal failed with "Unknown column 'description'". safe_transaction's installed `description` field (06de8ae) had no column on this long-lived dev database. Core's status report can't see that kind of drift, and fresh installs don't have it.
- The orchestrator fixed this instance with Schema::addField; the check printed OK afterwards.
- `drush updatedb:status` / entity updates still list "safe_network needs to be installed": that is Phase 21's new entity type. 21-11 installs it, or it's installed on its own once Run 1b is done.

## Run 1

> **BASELINE BROKEN, group deploy (Run 1, 2026-11-06). Fixed. Flag CLEARED for 21-06 by an orchestrator ruling on 2026-11-06: the personal deploy and propose → sign → execute are proven on a group treasury, and the group fix has a regression test. The group Deploy button's wallet check moves to 21-30 Run 2, unless Tom does it sooner.**
> - Run 1 (b) on the unchanged code failed: "Treasury deployment failed: Drupal.safeDeployment.SafeDeployer is not a constructor — Please check your wallet". Even after that failure, step 4 still read "Deployment complete! ✓".
> - Cause: group_treasury `js/treasury-deployment.js:64` called a class that safe_smart_accounts removed in 6e9cbfc (2025-12-12).
> - Fixed before Run 1b: group_treasury 6926ccc and safe_smart_accounts 15626cb. Regression test: fresh3 cb7347a, `tests/web3/safe-deploy-flows.test.ts`.
> - Run 1b (same day) ran on that fixed code. Only those two fixes touch the flows; 21-38 and 21-08 don't.
> - The Safe *is* group 5's treasury. Safe record 4 was created by the failed group deploy ("Treasury configuration saved"), linked to group 5 and left pending. Run 1b's personal "Deploy Safe" button (/user/13/safe-accounts/4) deployed that same record.
> - Propose, sign and execute ran on /group/5/treasury. Only the group tab's own Deploy button still has no wallet check.
> - The personal flow and propose → sign → execute work (D-01 holds for them).
>
> **Dev-DB drift, Run 1b (c), not a code defect.**
> - safe_transaction had an installed `description` field definition (06de8ae) but no column, so the first proposal failed with "An error occurred while creating the transaction proposal" (Unknown column 'description').
> - The orchestrator added the column on the dev site. The check `scripts/ops/check-entity-column-drift.php` now runs before every live run.

**Who:** Tom, with his own browser wallet (for example MetaMask) and free Sepolia test ETH. **When:** before any Phase 21 server change. **Code:** as recorded above.

Fill in the result column with PASS, FAIL or NOTE, and add what you saw.

| Step | What to do | What you should see | Result |
|------|-----------|---------------------|--------|
| (a) | Get free Sepolia test ETH into your wallet (see "Getting test ETH" below). About 0.05 ETH is plenty. | Your wallet shows a Sepolia balance above zero. | PASS: 0.0262 Sepolia ETH. Sign-in PASS once a stale Phase 19 asset cache was cleared (`drush cr`). NOTE: the SIWE message says Chain ID 1 on a Sepolia site; the orchestrator moved this to Phase 25 (allowed chain IDs in siwe_login). NOTE: the statement reads "Sign in to Drush Site-Install" because the dev site has no name (dev config only). |
| (b) | Sign in, create a new test group, then on its **Treasury** tab fill in the form and click **Deploy Treasury**. Approve the deployment in your wallet. | 4 progress steps tick through to "Deployment complete!". Note the new Safe address and its explorer link. | FAIL (Run 1, group tab): SafeDeployer is not a constructor, and "Deployment complete!" still shown; see the banner above. PASS (Run 1b): group 5's treasury record 4, deployed via the personal page /user/13/safe-accounts/4. Safe 0x3E852dEF104033D32EB20f45e0A82B76a37BF142, owner 0x9f082e184259d2f7089df5ced36679bb88bfe123, threshold 1, record 4 active, checked on chain by the orchestrator. NOTE: success was shown with a browser alert(); 21-16/21-18 replace it. Pending: wallet check of the fixed group Deploy button. |
| (c) | Send about 0.001 Sepolia ETH from your wallet to the new Safe address. Then click **Propose Transaction** and propose 0.0001 ETH to your own wallet address. | The proposal appears in the treasury's transaction list. | PASS (Run 1b): funded 0.001 ETH. The proposal worked after the dev-DB `description` column fix (banner). NOTE: on the earlier failed attempt the form lost its values; keeping entered values after a server error is a must for the 21-20 and 21-23 executors. |
| (d) | Click **Sign** on that transaction and sign in your wallet. | The transaction shows 1 signature, meeting the threshold of 1. | PASS (Run 1b) |
| (e) | Click **Execute** and confirm in your wallet (you pay a little test gas). | The transaction shows as executed. Note the transaction hash. | PASS (Run 1b): tx 0x7f8cd2843d2b332feb325e3d9b4699f193e197a6372001956303390d7fd3b04c, status 1, execTransaction (0x6a761202), with an ExecutionSuccess log, checked on chain. safe_transaction 2 is executed, nonce 0, with that hash. Safe balance on chain afterwards: 0.0009 ETH. Tom said it went fairly smoothly. |
| (f) | Reload the **Treasury** tab. | Write down the Balance line and the Signers. The page may still say "0 ETH" although the Safe holds ETH: that's the bug Phase 21 fixes, so write NOTE, not FAIL. | NOTE (Run 1b): /group/5/treasury shows "Balance: 0 ETH" after the execute, while the chain balance is 0.0009 ETH, as predicted (the mock read that Phase 21 replaces). Signers 0x9f08…e123, "Requires 1 of 1" (from the orchestrator's screenshot before funding). |
| (g) | Open the Safe's manage page, open the browser's developer tools on the **Network** tab, click **Save Configuration** without changing anything, and note the request URL. | Message "Safe configuration updated successfully." Report the URL (see step 7 below). | PASS (Run 1b): on /user/13/safe-accounts/4, with the log kept and cleared, the first request was "4", 303 document/Redirect, initiator Other, then "4" 200 document. That is a plain form POST to /user/13/safe-accounts/4; no /configuration/create-transaction request was made. The success message wasn't reported. |
| (h) | Optional (D-08): in Safe{Wallet}, create one Safe on Ethereum Sepolia and one on Base Sepolia. | Two addresses to paste, or "skip". | NOTE: deferred to 21-30. |

Record here after the run:

- New treasury Safe address (group 5, Run 1b): 0x3E852dEF104033D32EB20f45e0A82B76a37BF142 (Ethereum Sepolia)
- Explorer link: https://sepolia.etherscan.io/address/0x3E852dEF104033D32EB20f45e0A82B76a37BF142
- Execute transaction hash: 0x7f8cd2843d2b332feb325e3d9b4699f193e197a6372001956303390d7fd3b04c
- Network URL seen in step (g): /user/13/safe-accounts/4 (form POST, 303 then 200)

### Run 1 script for Tom (plain steps)

**Getting test ETH (step a)**

Any one of these works. They're all free, and all answered when checked on 2026-11-05.
- **Google Cloud Web3 faucet:** https://cloud.google.com/application/web3/faucet/ethereum/sepolia. Sign in with a Google account, paste your wallet address and pick "Ethereum Sepolia". It gives about 0.05 ETH a day.
- **Sepolia PoW faucet:** https://sepolia-faucet.pk910.de/. No account needed. It "mines" in your browser tab for a few minutes, then pays out.
- **Alchemy faucet:** https://www.alchemy.com/faucets/ethereum-sepolia. Needs a free Alchemy account, and it may ask that the same address holds a little real ETH on mainnet.

Switch your wallet to the **Sepolia** network. The site only works on Ethereum Sepolia today, and it says "Please switch to Sepolia testnet in your wallet" otherwise.

**Steps**

1. **Sign in.** Go to https://fresh3.ddev.site/user/login and click **Sign in with Ethereum**. Pick your wallet and sign the message. Signing is free and sends no transaction. The message says "Chain ID: 1"; that's normal on this site, and your wallet can stay on Sepolia. If you use the wallet the site already knows (address ending 5cb6), you land in that account. If your wallet asks you to sign the message twice, or shows a warning, write it down and carry on.
2. **Make a test group** (step b). The existing "TM-37 check group" already has a fake treasury, so it can't get a new one. Go to https://fresh3.ddev.site/group/add/flexible_group (or use **Create group** in the site menu), call it something like "Run 1 test group", and save. You become its organizer.
3. **Set up the group fund** (step b). In your new group, open the **Treasury** tab. If you don't see the tab, go to `https://fresh3.ddev.site/group/<group number>/treasury`; the number is in the group's address bar. Organizers have every treasury permission, checked on the site. You see the "Deploy Treasury for Run 1 test group" form.
   - Network: Sepolia.
   - Threshold: **1**, so you can approve and send on your own.
   - Signers: your own address is filled in as the group admin. Don't add anyone else.
   - Leave **Advanced Options** closed.
   - Click **Deploy Treasury**. Your wallet opens: confirm. You pay a small amount of test ETH.
   - Wait for "Deployment complete!" (usually under a minute).
   - Copy the Safe address. Its public record is at `https://sepolia.etherscan.io/address/<Safe address>`.
4. **Put a little ETH in the fund, then propose a payment** (step c).
   - From your wallet, send **0.001 Sepolia ETH** to the Safe address and wait until your wallet says it's confirmed. Without this, the payment in step 6 fails because the fund is empty.
   - Back on the **Treasury** tab, click **Propose Transaction**.
   - Recipient: your own wallet address. Amount: **0.0001** ETH. Description: "Run 1 test".
   - Click **Propose Transaction**.
   - You should see it in the transaction list.
5. **Approve it** (step d). Click **Sign** on the transaction (on the Treasury tab, or on its details page). Sign in your wallet. This is free, a signature rather than a transaction. The transaction should show 1 signature.
6. **Send it** (step e).
   - Click **Execute** and confirm in your wallet. This one costs a little test gas.
   - Wait for it to finish. The transaction should show as executed.
   - Copy the transaction hash (from the page or your wallet's activity list).
7. **Look at the Treasury tab** (step f). Reload it and write down exactly what the **Balance** line and the **Signers** list say. If it says "0 ETH" although you sent 0.001 ETH in, that's expected today: Phase 21 is what makes it real. Mark this NOTE.
8. **The Save Configuration check** (step g).
   - Open the manage page of the Safe you just made. If you signed in as the 5cb6 account and made no other Safe first, it's https://fresh3.ddev.site/user/2/safe-accounts/4 (the next free id on the site is 4). Otherwise go to https://fresh3.ddev.site/user/2/safe-accounts and click the newest one.
   - Open the browser's developer tools (Cmd+Option+I in Chrome, Brave or Firefox) and pick the **Network** tab.
   - Tick **Preserve log**, because the page reloads after saving and the request would vanish otherwise.
   - Clear the list (the round "no entry" icon at the top left of the Network tab), so the save is the first thing in it.
   - Change nothing on the form and click **Save Configuration**.
   - Report the address of the first new request in the list. It's one of these two:
     - `/user/2/safe-accounts/<number>` (a normal form post to the same page), or
     - `/safe-accounts/<number>/configuration/create-transaction`.
   - The page should then say "Safe configuration updated successfully."
9. **Optional: two test Safes for later checks** (step h). You can skip this; 21-30 asks again.
   - Go to https://app.safe.global, connect the same wallet and choose **Create account**.
   - Pick the network **Sepolia**, keep yourself as the only owner, threshold 1. When it offers to pay now or later, choose **pay now / activate now**, so the account really exists on the chain.
   - Copy the address.
   - Do the same again with the network **Base Sepolia**. You need a little Base Sepolia test ETH for that, for example from the Coinbase faucet at https://portal.cdp.coinbase.com/products/faucet (free Coinbase developer account) or https://www.alchemy.com/faucets/base-sepolia.

**What to send back:** type `run 1 done` and then:
- PASS, FAIL or NOTE for each of steps (a) to (g), with any error text exactly as shown;
- the treasury Safe address and the execute transaction hash;
- the URL from step 8 (g);
- the two Safe addresses from step 9 (h), each with its network, or "skip".

## D-12

DEAD: Save Configuration posts the Drupal form; the JS call has no caller → delete it in 21-24; T7 keeps its server-side save; preview decision 17 fallback not needed

Evidence: Run 1b (g) on 2026-11-06. The first request was a POST to /user/13/safe-accounts/4 (303, then 200), and nothing went to /safe-accounts/4/configuration/create-transaction. That matches the planning-time evidence below.

Planning-time code evidence to confirm or contradict:
- `createConfigurationTransaction()` (`repos/safe_smart_accounts/js/safe-configuration-manager.js:169`) POSTs to `/safe-accounts/${safeAccountId}/configuration/create-transaction` (:183). That path has no route in `safe_smart_accounts.routing.yml`.
- Its only reference is the export on `window.SafeConfigurationManager` (:416-421). A grep of `repos/safe_smart_accounts`, `repos/group_treasury` and `html/modules/custom` (outside `libraries/safe-sdk` and tests) finds no caller. `SafeConfigurationService.php:85/130/189/246` only mention the object in doc comments.
- The "Save Configuration" click handler `handleConfigurationSave()` (:37-40) is an empty placeholder ("For now, let the form submit normally"). So the form posts to `SafeAccountManageForm::submitForm()`, which calls `createConfigurationTransactions()` (SafeAccountManageForm.php:697, :1010).

Expected: a dead call.

## Test Safes

deferred to 21-30 (Tom, Run 1b, 2026-11-06). Resolved at 21-30: see "Run 2 comparison with Run 1", note (h) (link (a) on both chain ids; link (b) is fork mode only). The group tab's Deploy button is proven by R2 and R16. Also moved to 21-30 Run 2 by an orchestrator ruling: the wallet check of the group tab's own Deploy Treasury button (fixed in group_treasury 6926ccc).

## Dev-site data fixes (orchestrator ruling A, 2026-11-06)

Dev site only; nothing committed, and fresh installs aren't affected. The create forms write registry ids from 21-18 / 21-22 on, and 21-11 rejects 'sepolia' in validation.

| When | What | How | Result |
|------|------|-----|--------|
| 2026-11-06, after 21-06 | safe_account 3 (placeholder 0x7777…7777) and 4 (group 5's treasury 0x3E852dEF104033D32EB20f45e0A82B76a37BF142): network 'sepolia' → 'ethereum_sepolia' | entity API (load, set, save) via `ddev drush php:eval` | Both rows now say ethereum_sepolia. `group_treasury.accessibility_checker->checkAccessibility(4)` returns accessible, owners [0x9F082e184259D2F7089DF5CED36679BB88bfe123], threshold 1, read from Ethereum Sepolia |
| 2026-11-06, after 21-13 (D-33) | safe_network ethereum_sepolia and base_sepolia: safe_version '' → '1.4.1' (matching localnodes_web3 config/install a1cb898) | entity API (load, set, save; preSave's canonical-address check passed) via `ddev drush php:eval` | Both entries read 1.4.1, and getChangeSummary() is empty |
| Before 21-30 Run 2 | The same fix for any row still on 'sepolia' (Safes created before 21-18 / 21-22 landed) | same | Not needed: Run 2 ran on fresh3-e2e, a fresh install whose rows use registry ids |

## Kept flows off on the dev site, interim (orchestrator ruling A, 2026-11-06, after 21-16)

21-16 made `Drupal.safeSDK.isCorrectNetwork(provider, networkId)` require a registry network id, so no network is assumed. The kept callers don't pass one yet. Each flow below therefore fails closed: it sends nothing and shows its old "Please switch to Sepolia testnet in your wallet" message.

| Kept flow | Off until | Re-enabled only with |
|-----------|-----------|----------------------|
| Personal deploy (safe-deployment.js) | 21-18 | a test that passes the Safe's network id; deploymentConfig() runs before eth_requestAccounts |
| Group deploy (group_treasury treasury-deployment.js) | 21-22 | the same two checks |
| Sign and execute (transaction-manager.js) | 21-20 | a test that passes the Safe's network id |
| Approval settings (safe-configuration-manager.js) | 21-24 | a test that passes the Safe's network id |

- **Personal deploy: back on after 21-18** (safe_smart_accounts `86efc5e`). getConfiguration's registry network goes to `Drupal.safeSDK.deploymentConfig(config.network)` and `isCorrectNetwork(provider, config.network)` before `eth_requestAccounts`. Proved by `tests/web3/safe-deploy-flows.test.ts` › "Personal deploy: the registry network first (21-18, ruling A)" (a not-ready network is refused with zero wallet calls). Not run with a wallet on the dev site; that is 21-30's Run 2.

- **Sign and execute: back on after 21-20** (safe_smart_accounts `abc5803`). transaction-manager.js fetches the payment's `/data` first, then calls `Drupal.safeSDK.isCorrectNetwork(provider, data.network)` before `eth_requestAccounts` or any protocol-kit call, for both Approve payment and Send payment. Proved by `tests/web3/safe-transaction-flows.test.ts` › "Approve: the Safe's registry network first (ruling A)" and "Send: the Safe's registry network first (ruling A)": with the id, the check gets the Safe's registry network; without it (no `network` in `/data`), the flow is refused with zero wallet calls. Not run with a wallet on the dev site; that is 21-30's Run 2.
- **Group deploy: back on after 21-22** (group_treasury `21cf4e1`). treasury-deployment.js reads getConfiguration's registry network, then calls `Drupal.safeSDK.deploymentConfig(config.network)` and `isCorrectNetwork(provider, config.network)` before `eth_requestAccounts`, and shows each step in the "Setting up the group fund" receipt panel (Done only on receipt_status confirmed, no redirect). Proved by `tests/web3/safe-deploy-flows.test.ts` › "Group deploy: the registry network first (21-22, ruling A)" (a not-ready network is refused with zero wallet calls; mutation: deploymentConfig after the connect fails 2 tests, no network id fails 1). The set-up form always lists the organizer's own linked wallet first, so 21-20's owner rule can confirm the deploy. Not run with a wallet on the dev site; that is 21-30's Run 2, step (d).
- **Approval settings: back on after 21-24** (safe_smart_accounts `0d091b6`; the form and its save in `33cf8fe` and `0a3bb70`). Saving is the Drupal form (D-12 DEAD; the unrouted create-transaction call is deleted), so the save itself sends nothing to a wallet. The protocol-kit helpers in safe-configuration-manager.js take the Safe's registry network id and call `Drupal.safeSDK.isCorrectNetwork(provider, networkId)` before any other wallet call; `executeConfigurationChange()` fetches the change's `/data` first, then calls `isCorrectNetwork(provider, data.network)` before `eth_requestAccounts`. Proved by `tests/web3/safe-configuration-flows.test.ts` (with the id, the check gets the Safe's registry network; without it, every helper and the send are refused with zero wallet calls; mutation: no id fails 9 tests, connecting before `/data` fails 3, skipping the send's check fails 3). The setup-not-finished button on the same page ("Finish setting up the shared account") keeps the personal deploy flow above: safe-deployment.js now finds it by its `safe-deploy-button` class. Not run with a wallet on the dev site; that is 21-30's Run 2.
- **A deploy claim proves control of the Safe (21-20, Task 0).** A confirmed deploy now also needs the claiming account owner's own SIWE-linked wallet (`field_ethereum_address`) among the Safe's on-chain owners. At Run 2, the person who creates the test Safe on the dev site must use a site account whose linked wallet is one of the approvers they choose, or the deploy stays unconfirmed with "The public record shows other approvers…".

At 21-30, the D-01a regression check must show all four flows working again. If any is still off when Run 2 is scheduled, tell the orchestrator before Tom touches the dev site.

## Run 2

Filled by 21-30 at phase end: the same steps on the changed code, with the code identity recorded again so it compares like with like (T-21-04).

### Walkthrough items for Tom (21-29 / 21-30)

- **Group set-up wizard step ("Do this later"): built, unreachable, redirect unchanged.** 21-22 built and tested TreasuryWizardStepForm, but it has no route. `group_treasury_set_treasury_redirect()` still sends a new group to `group_treasury.create`. Tom judges in the walkthrough whether new groups should get the "Do this later" step (orchestrator ruling, 2026-11-06).
- **Deploy account:** whoever deploys must use a site account whose linked wallet is one of the approvers they choose (21-20 rule).
- **A cancelled approver-change nonce needs a filler transaction (21-23 A3, orchestrator 2026-11-06).** When a role change is reversed and its proposal is set to Cancelled because a later payment sits behind it, that nonce still has to be used on chain before the later payment can send. 21-30's walkthrough, or a later plan, must name who sends the filler: a sponsored no-op through the Safe, or an organizer action. Until then a payment can stick behind a cancelled nonce.

### Run 2 recorded (21-30)

Rerun on the final code: 2026-11-07, passed

- **runId:** `20261107T171900Z`, the same for both chain ids. `tests/e2e/run.sh ethereum_sepolia` from 17:19:06Z, then `tests/e2e/run.sh base_sepolia` from 17:26:59Z, with `LN_E2E_RUN_ID=20261107T171900Z`. The two networks ran 5 minutes apart because the suite now signs in more often than SIWE's nonce limit (30 per IP per 5 minutes) allows in one go (see the earlier attempts below).
- **Chain mode:** local (anvil) on both chain ids; no archive RPC key, so no fork mode.
- **Results:** ethereum_sepolia 26 passed, 1 skipped (link (b), fork mode only); base_sepolia 26 passed, 1 skipped. Copies: e2e-evidence/results-ethereum_sepolia-21-30.json and results-base_sepolia-21-30.json.
- **Code identity** (tests/e2e/.state/site-identity-fresh3-e2e.json; reinstalled 2026-11-07T16:57:48Z with `build.sh --reinstall`, then code-only refreshes for test-spec commits):
  - fresh3 `6c3aa40e4bafe01e55d8934fed4d3a5234f1351b` (main, on the reconcile/v3 merge 3f9c2ff);
  - safe_smart_accounts `6711ad21a9dd2ef04b1dfee7a16f73895306d599` (21-real-reads);
  - group_treasury `769688db831863f3ae8553501d6473c86594c5e0` (21-real-reads);
  - siwe_login `e92912217b0a40ba6c9fafdeeedbd5fdb4aac986` (the beta9 line, a `git clone --shared` copy; the lock's beta8 package is replaced by the link);
  - Drupal core 10.6.20, Open Social 13.0.2, drupal/ai 1.4.11.
- **Fixture module off:** `drush config:get core.extension module` has no `safe_smart_accounts_rpc_fixture:` line. Drift check: OK.
- **RPC re-probe** (eth_chainId from the host, 2026-11-07T16:53Z), every registry URL of both entries:
  - `https://eth-sepolia-testnet.api.pocket.network`: `0xaa36a7`
  - `https://ethereum-sepolia-rpc.publicnode.com`: `0xaa36a7`
  - `https://base-sepolia-testnet.api.pocket.network`: `0x14a34`
  - `https://base-sepolia-rpc.publicnode.com`: `0x14a34`
  - `https://sepolia.base.org`: `0x14a34`
- **Earlier attempts on this code** (not counted; each is in INDEX.md):
  - 20261107T165827Z: group-fund.e2e.ts didn't parse (a locator string from the 21-29 copy pass had an unescaped apostrophe). Test-only fix e97eb22. No test ran.
  - 20261107T165954Z: ethereum_sepolia passed; base_sepolia hit SIWE's nonce limit (sign-in "Error message"), so its sign-ins failed. Not a product failure: the limit is 30 nonces per IP per 5 minutes, and the whole suite now needs more than that in one run.
  - 20261107T171100Z (ethereum_sepolia only): the new spec let /execute through during the "Checking…" step, so the page's own second post stored the hash (the product did the right thing; the test raced it). Test-only fix 6c3aa40.

| R | network | flow | trace | video | result |
|---|---|---|---|---|---|
| R1 | ethereum_sepolia | SIWE sign-in | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/siwe.e2e.ts-SIWE-the-organ-55957-sh3-test-with-dev-account-0-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/siwe.e2e.ts-SIWE-the-organ-55957-sh3-test-with-dev-account-0-e2e/video.webm | pass |
| R2 | ethereum_sepolia | set up | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/group-fund.e2e.ts-group-fu-ecf7c-oup-fund-from-the-group-tab-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/group-fund.e2e.ts-group-fu-ecf7c-oup-fund-from-the-group-tab-e2e/video.webm | pass |
| R3 | ethereum_sepolia | fund | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/group-fund.e2e.ts-group-fu-e05e2-l-chain-fund-the-group-fund-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/group-fund.e2e.ts-group-fu-e05e2-l-chain-fund-the-group-fund-e2e/video.webm | pass |
| R4 | ethereum_sepolia | balances | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/group-fund.e2e.ts-group-fu-d77f9-alances-come-from-the-chain-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/group-fund.e2e.ts-group-fu-d77f9-alances-come-from-the-chain-e2e/video.webm | pass |
| R5 | ethereum_sepolia | link (a) | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/link-safe.e2e.ts-link-an-e-3c29d-a-Safe-made-outside-the-app-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/link-safe.e2e.ts-link-an-e-3c29d-a-Safe-made-outside-the-app-e2e/video.webm | pass |
| R6 | ethereum_sepolia | link (b) | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/link-safe.e2e.ts-link-an-e-f76ac--the-real-pre-existing-Safe-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/link-safe.e2e.ts-link-an-e-f76ac--the-real-pre-existing-Safe-e2e/video.webm | skipped (fork mode only) |
| R7 | ethereum_sepolia | propose | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/payments.e2e.ts-a-group-payment-on-the-local-chain-propose-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/payments.e2e.ts-a-group-payment-on-the-local-chain-propose-e2e/video.webm | pass |
| R8 | ethereum_sepolia | approve (organizer) | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/payments.e2e.ts-a-group-pa-4c26a-al-chain-approve-organizer--e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/payments.e2e.ts-a-group-pa-4c26a-al-chain-approve-organizer--e2e/video.webm | pass |
| R9 | ethereum_sepolia | approve (approver) | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/payments.e2e.ts-a-group-pa-9ee10-cal-chain-approve-approver--e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/payments.e2e.ts-a-group-pa-9ee10-cal-chain-approve-approver--e2e/video.webm | pass |
| R10 | ethereum_sepolia | send | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/payments.e2e.ts-a-group-payment-on-the-local-chain-send-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/payments.e2e.ts-a-group-payment-on-the-local-chain-send-e2e/video.webm | pass |
| R11 | ethereum_sepolia | reload while waiting | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/payments.e2e.ts-a-group-pa-b35d3--chain-reload-while-waiting-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/payments.e2e.ts-a-group-pa-b35d3--chain-reload-while-waiting-e2e/video.webm | pass |
| R12 | ethereum_sepolia | set-up adopted after its hash was lost (fix 16) | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/send-recovery.e2e.ts-lost--2f897-ted-after-its-hash-was-lost-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/send-recovery.e2e.ts-lost--2f897-ted-after-its-hash-was-lost-e2e/video.webm | pass |
| R13 | ethereum_sepolia | dropped send can be sent again (fix 15) | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/send-recovery.e2e.ts-lost--2eee4-pped-send-can-be-sent-again-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/send-recovery.e2e.ts-lost--2eee4-pped-send-can-be-sent-again-e2e/video.webm | pass |
| R14 | ethereum_sepolia | lost send hash shows Sent, not Replaced (fix 17) | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/send-recovery.e2e.ts-lost--0dbbb-ash-shows-Sent-not-Replaced-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/ethereum_sepolia/send-recovery.e2e.ts-lost--0dbbb-ash-shows-Sent-not-Replaced-e2e/video.webm | pass |
| R15 | base_sepolia | SIWE sign-in | e2e-evidence/runs/20261107T171900Z/base_sepolia/siwe.e2e.ts-SIWE-the-organ-55957-sh3-test-with-dev-account-0-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/base_sepolia/siwe.e2e.ts-SIWE-the-organ-55957-sh3-test-with-dev-account-0-e2e/video.webm | pass |
| R16 | base_sepolia | set up | e2e-evidence/runs/20261107T171900Z/base_sepolia/group-fund.e2e.ts-group-fu-ecf7c-oup-fund-from-the-group-tab-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/base_sepolia/group-fund.e2e.ts-group-fu-ecf7c-oup-fund-from-the-group-tab-e2e/video.webm | pass |
| R17 | base_sepolia | fund | e2e-evidence/runs/20261107T171900Z/base_sepolia/group-fund.e2e.ts-group-fu-e05e2-l-chain-fund-the-group-fund-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/base_sepolia/group-fund.e2e.ts-group-fu-e05e2-l-chain-fund-the-group-fund-e2e/video.webm | pass |
| R18 | base_sepolia | balances | e2e-evidence/runs/20261107T171900Z/base_sepolia/group-fund.e2e.ts-group-fu-d77f9-alances-come-from-the-chain-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/base_sepolia/group-fund.e2e.ts-group-fu-d77f9-alances-come-from-the-chain-e2e/video.webm | pass |
| R19 | base_sepolia | link (a) | e2e-evidence/runs/20261107T171900Z/base_sepolia/link-safe.e2e.ts-link-an-e-3c29d-a-Safe-made-outside-the-app-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/base_sepolia/link-safe.e2e.ts-link-an-e-3c29d-a-Safe-made-outside-the-app-e2e/video.webm | pass |
| R20 | base_sepolia | link (b) | e2e-evidence/runs/20261107T171900Z/base_sepolia/link-safe.e2e.ts-link-an-e-f76ac--the-real-pre-existing-Safe-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/base_sepolia/link-safe.e2e.ts-link-an-e-f76ac--the-real-pre-existing-Safe-e2e/video.webm | skipped (fork mode only) |
| R21 | base_sepolia | propose | e2e-evidence/runs/20261107T171900Z/base_sepolia/payments.e2e.ts-a-group-payment-on-the-local-chain-propose-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/base_sepolia/payments.e2e.ts-a-group-payment-on-the-local-chain-propose-e2e/video.webm | pass |
| R22 | base_sepolia | approve (organizer) | e2e-evidence/runs/20261107T171900Z/base_sepolia/payments.e2e.ts-a-group-pa-4c26a-al-chain-approve-organizer--e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/base_sepolia/payments.e2e.ts-a-group-pa-4c26a-al-chain-approve-organizer--e2e/video.webm | pass |
| R23 | base_sepolia | approve (approver) | e2e-evidence/runs/20261107T171900Z/base_sepolia/payments.e2e.ts-a-group-pa-9ee10-cal-chain-approve-approver--e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/base_sepolia/payments.e2e.ts-a-group-pa-9ee10-cal-chain-approve-approver--e2e/video.webm | pass |
| R24 | base_sepolia | send | e2e-evidence/runs/20261107T171900Z/base_sepolia/payments.e2e.ts-a-group-payment-on-the-local-chain-send-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/base_sepolia/payments.e2e.ts-a-group-payment-on-the-local-chain-send-e2e/video.webm | pass |
| R25 | base_sepolia | reload while waiting | e2e-evidence/runs/20261107T171900Z/base_sepolia/payments.e2e.ts-a-group-pa-b35d3--chain-reload-while-waiting-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/base_sepolia/payments.e2e.ts-a-group-pa-b35d3--chain-reload-while-waiting-e2e/video.webm | pass |
| R26 | base_sepolia | set-up adopted after its hash was lost (fix 16) | e2e-evidence/runs/20261107T171900Z/base_sepolia/send-recovery.e2e.ts-lost--2f897-ted-after-its-hash-was-lost-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/base_sepolia/send-recovery.e2e.ts-lost--2f897-ted-after-its-hash-was-lost-e2e/video.webm | pass |
| R27 | base_sepolia | dropped send can be sent again (fix 15) | e2e-evidence/runs/20261107T171900Z/base_sepolia/send-recovery.e2e.ts-lost--2eee4-pped-send-can-be-sent-again-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/base_sepolia/send-recovery.e2e.ts-lost--2eee4-pped-send-can-be-sent-again-e2e/video.webm | pass |
| R28 | base_sepolia | lost send hash shows Sent, not Replaced (fix 17) | e2e-evidence/runs/20261107T171900Z/base_sepolia/send-recovery.e2e.ts-lost--0dbbb-ash-shows-Sent-not-Replaced-e2e/trace.zip | e2e-evidence/runs/20261107T171900Z/base_sepolia/send-recovery.e2e.ts-lost--0dbbb-ash-shows-Sent-not-Replaced-e2e/video.webm | pass |

What the fix 15 to 17 rows saw (results files):
- **Set-up adopted (fix 16), R12 and R26:** both update-deployment posts were blocked, and the page said "Your wallet may have sent this, and we couldn't check it yet…". The fund row stayed `pending` with no address and no hash. Reloading the group tab adopted it: `active`, at 0xD9eb1994f2f7b534bC73DD99a6F24Da7562e8D3C (11155111) and 0xd4ECd526d70419143e13B154DbfaDa83e4C8390D (84532), owners dev 0 and dev 1, threshold 2 on chain, no hash stored.
- **Dropped send (fix 15), R13 and R27:** automine off, the wallet sent, the hash reached the site, then `anvil_dropTransaction`. First view: "Waiting for confirmation". N - 1 blocks later: still no "Send payment". N blocks later (50 on 11155111, 300 on 84532, the registry's drop_after_blocks): "Ready to send", the note "The last send of this payment never reached the public record, so nothing was sent. It can be sent again.", the hash cleared and the Safe's nonce unchanged. The second send reached "Sent" (nonce 0 to 1).
- **Lost send hash (fix 17), R14 and R28:** both /execute posts were blocked; the send landed (nonce 1 to 2) and the row kept no hash. After the fund's chain read moved past the nonce, the payment page showed "Sent", stored as `executed` with the transaction that carried the Safe's ExecutionSuccess (0xce7d253d…5add on 11155111, 0x884aa04f…8f9d on 84532), never "Replaced".
- **Not covered in the browser:** the two "nonce moved past without it" branches (fix 15's failed and fix 17's Replaced). They need another Safe transaction at the same nonce from outside the app; the Kernel tests cover them (21-25-FIXES.md).

### Run 2 addendum: fixes 18 and 19 (2026-11-07, after 21-30)

An addendum to the 21-30 rerun above. The rows above stay as they were.

- **Why:** orchestrator rulings 2026-11-07. Fix 18 (the payments list settles rows the Safe moved past) and fix 19 (the search also finds ExecutionFailure) landed test-first (21-25-FIXES.md). SIWE's nonce limit was raised on fresh3-e2e only.
- **Site:** `build.sh` code sync, no reinstall (no schema change). fresh3 `dcc2bd0`, safe_smart_accounts `5cd8261`, group_treasury `3fbb53b`, siwe_login `e929122`; installed 2026-11-07T16:57:48Z. The later SSA `689c397` and GT `271427e` change test files only.
- **Nonce limit:** `drush config:get siwe_login.settings flood --include-overridden` reads `nonce_ip_limit: 600`; the stored value is still 30. The whole suite on both networks used 36 nonces in 246 seconds (the site's `flood` table), more than the module's 30.
- **Run 20261107T194300Z** (counted): `tests/e2e/run.sh all`, both networks back to back, local chain mode.
  - ethereum_sepolia: 26 passed, 1 skipped (link (b), fork mode only).
  - base_sepolia: 26 passed, 1 skipped (the same).
  - Copies of the results: e2e-evidence/runs/20261107T194300Z/<network>/results-<network>.json. INDEX.md has every row with its trace and video.
- **What the affected flows saw** (both networks):
  - payments: propose, both approvals, send ("Sent", nonce 0 to 1) and reload while waiting pass;
  - fix 16: the set-up whose hash was lost is adopted on reload;
  - fix 15: the dropped send comes back after N blocks (50 on 11155111, 300 on 84532), with the note, and the second send is "Sent";
  - fixes 17 and 18: after the lost send hash, the fund tab's **list row says "Sent"** before anyone opens the payment, and the row is already `executed` with the transaction that carried the Safe's ExecutionSuccess (0x40b4c197…d691 on 11155111, 0xd07523d0…56f4 on 84532). The payment page then says "Sent".
- **Run 20261107T193200Z** (not counted): ethereum_sepolia's first step failed on `net::ERR_NETWORK_CHANGED` (the set-up form's AJAX post, in its trace). That is the shared-host flake, not a product failure. The payments and recovery specs passed on both networks in that run too, with the list row "Sent".
- **Fix 19 in the browser: not possible.** This app signs every payment with safeTxGas 0 and gasPrice 0. A Safe then reverts the whole send when the payment's call fails, and emits no ExecutionFailure. Fix 19 is proven by the Kernel tests only (21-25-FIXES.md).
- **Still not covered in the browser:** the "nonce moved past without this payment" branches (fix 15's failed, fix 17's Replaced, fix 18's Replaced in the list). They need another Safe transaction at the same nonce, made outside the app. Kernel tests only. Recorded for 21-VERIFICATION (21-30-SUMMARY).
- Chains stopped after the run; fresh3-e2e left running.

### Walkthrough items resolved (21-30)

- **Wizard step ("Do this later"):** 21-22 built TreasuryWizardStepForm, but it has no route, and new groups still go to the set-up form. Whether new groups should get it was an optional question for Tom. His optional run is now not applicable (ruled 2026-11-07), so it goes to the orchestrator. Nothing is changed here.
- **Cancelled-nonce filler, NAMED (ruling 4, 2026-11-06):** an organizer sends the filler by hand from their own wallet in Safe{Wallet}. It is a 0 ETH self-transfer from the group fund, with the nonce set by hand to the cancelled nonce, approved and sent like any Safe transaction. The organizer pays that gas (D-03). Once Phase 25's relayer exists, the filler becomes a sponsored no-op through the Safe; that is carried into Phase 25's context.
- **Deploy account: proven.** The recorded set-up (R-rows "set up", both chain ids) deploys from e2e-organizer, whose linked wallet (dev 0) is one of the chosen approvers, and 21-20's owner rule confirms it. The adopted set-up (fix 16) passes the same rule.

### Tom's optional run (21-30)

Not applicable: Tom is out of verification loops (ruled 2026-11-07).

### Run 2 comparison with Run 1

Comparison, step by step. Run 1 is the table under "## Run 1" (Run 1b on 2026-11-06 where Run 1 failed). Run 2 is the R-rows above (run 20261107T171900Z) and, where it applies, e2e-evidence/SYNPRESS.md (real MetaMask, run 20261107T095112Z).

| Run 1 step | Run 1 | Run 2 evidence (R-row, and SYNPRESS.md where it applies) | Regression? |
|---|---|---|---|
| (a) Test ETH, sign-in | PASS (Run 1b) | R1, R15 (SIWE sign-in, both chain ids); SYNPRESS.md "SIWE sign-in (dev 0)" | No |
| (b) Set up the group fund | FAIL on the group tab (Run 1, SafeDeployer), PASS through the personal page (Run 1b) | R2, R16 (set up from the group tab, both chain ids); R12, R26 (fix 16: a set-up whose hash was lost is adopted); SYNPRESS.md "set up (MetaMask)" | No: the group tab now passes |
| (c) Fund it, propose | PASS (Run 1b) | R3, R17 (fund); R7, R21 (propose); SYNPRESS.md "propose (MetaMask)" | No |
| (d) Approve | PASS (Run 1b) | R8, R9, R22, R23 (approve, organizer and approver); SYNPRESS.md "approve (organizer, MetaMask)", "approve (approver, MetaMask)" | No |
| (e) Send | PASS (Run 1b) | R10, R24 (send, "Sent" with the record link); R11, R25 (reload while waiting); R13, R27 (fix 15: dropped send sent again); R14, R28 (fix 17: lost hash, Sent); SYNPRESS.md "send (MetaMask)" | No |
| (f) The Treasury tab's balance | NOTE: "0 ETH" (the mock read Phase 21 replaces) | R4, R18 (balances come from the chain: "0.01 ETH", "1,250.5 USDC", "Updated just now") | No: fixed (criterion 2) |
| (g) Save Configuration | PASS (plain form post) | Approval settings save with JavaScript on (fix 14), both chain ids, INDEX rows of run 20261107T171900Z ("approval settings save with JavaScript on", pass) | No |

- (h) note: Run 1 deferred the two test Safes to 21-30. Run 2 covers "a Safe made outside the app" with link (a) (R5, R19: a Safe made through the canonical factory outside the app, linked, with the chain's owners and threshold). Link (b), a real pre-existing Safe on the public networks, runs in fork mode only and is "skipped (fork mode only)" here (R6, R20; D-01a, UI-C 50). No regression.
- No Run 1 PASS is a Run 2 FAIL, so no regression is routed.
- The earlier attempts of this run are recorded under "Run 2 recorded (21-30)" (a broken spec, then SIWE's sign-in limit); neither is a product failure.

- A3: holds on chain id 84532. The same browser JS, with only the registry's contract addresses (the canonical Safe 1.4.1 factory, singleton and fallback handler, the same as on 11155111), set up the group fund, approved and sent with an ExecutionSuccess log on 84532 (R16 to R24, run 20261107T171900Z), and fix 16's CREATE2 prediction, from the same registry slots, matched the browser's deploy on 84532 (R26; PredictedAddressTest's base_sepolia vector). This is the local 84532 chain (21-44's "- A3 on the local chains:" line) plus the real-MetaMask run on 84532 (SYNPRESS.md). No contract-address failure, so no "contractNetworks" follow-up is needed.
- SC7 is partly met, and the rest is carried to Phase 24 (orchestrator ruling, 2026-11-07): the unaided tester and pilot do the VoiceOver listen, the unaided human read and the reaction to the copy; Tom does none of it. Production doesn't run this code until Tom approves the drupal.org push (21-31; 21-RESEARCH Open Question 1).

### Run 2 split: recorded on the local chains (21-44)

What ran: the whole wallet e2e suite (`npm run test:e2e`), run 20261107T111416Z on 2026-11-07, on both chain ids (11155111 and 84532), in local chain mode (anvil, no fork). It ran on fresh3-e2e, reinstalled for it, with fresh3 `b31ce83`, safe_smart_accounts `415150a`, group_treasury `5b62332` and siwe_login `e929122`; see e2e-evidence/README.md for the code identity and every step's page and chain values. That code includes 21-26, 21-27, 21-32 and fixes 12 and 13. It replaces run 20261107T083751Z, which predated them. The safety rule held: anvil's dev accounts worked only on fresh3.test and on the loopback chains the suite started (gates/e2e-wallet-guard-proof.txt, 10 of 10 planted mutants caught).

| Run 2 step | Recorded evidence (spec › test, INDEX row, result) | Synpress MetaMask recording (21-45) |
|---|---|---|
| Run 2 (0) Safes made outside the app | link-safe.e2e.ts › link (a) a Safe made outside the app, on both chain ids (a Safe made through the canonical factory, outside the app): e2e-evidence/INDEX.md, run 20261107T111416Z, flow "link (a)", pass on both. The real pre-existing Safe is link (b): skipped (fork mode only) on both. | Not covered: the recording links no Safe (e2e-evidence/SYNPRESS.md). |
| Run 2 (0b) The approver's account carries his wallet | The seed links dev accounts 0, 1 and 2 to the three site users. siwe.e2e.ts › SIWE: the organizer signs in on fresh3.test with dev account 0 (INDEX flow "SIWE…", pass on both), and payments.e2e.ts › approve (approver) passes 21-34's signer binding (INDEX flow "approve (approver)", pass on both). Results: e2e-evidence/results-*.json, step "approve (approver)". | e2e-evidence/SYNPRESS.md, run 20261107T095112Z: "SIWE sign-in (dev 0)" and "approve (approver, MetaMask)", where the approver signs in with Account 2 and signs in MetaMask. Pass. |
| Run 2 (a) Ethereum Sepolia link | link-safe.e2e.ts › link (a) a Safe made outside the app on 11155111: INDEX block "ethereum_sepolia", flow "link (a)", pass. Owners, threshold and the approver sentence shown from the chain (e2e-evidence/results-ethereum_sepolia.json, step "link (a)"). | Not covered: the recording runs on 84532 only. |
| Run 2 (b) Base Sepolia link | link-safe.e2e.ts › link (a) a Safe made outside the app on 84532: INDEX block "base_sepolia", flow "link (a)", pass (e2e-evidence/results-base_sepolia.json, step "link (a)"). | Not covered: the recording links no Safe. |
| Run 2 (c) Refresh balances | group-fund.e2e.ts › balances come from the chain: INDEX flow "balances", pass on both. After "Refresh balances" the page shows 0.01 ETH and 1,250.5 USDC, the chain's values (results step "balances"). | Not covered. |
| Run 2 (d) Ethereum Sepolia: set up, propose, approve, send, Sent | group-fund.e2e.ts › set up the group fund from the group tab ("The group fund is ready." and "Open the group fund", no self-redirect), › fund the group fund, then payments.e2e.ts › propose, › approve (organizer), › approve (approver), › send ("Sent" with the public record link): INDEX block "ethereum_sepolia", all pass. Results: e2e-evidence/results-ethereum_sepolia.json. | Not covered: the recording runs on 84532 only. |
| Run 2 (e) Base Sepolia: the same | The same tests on 84532: INDEX block "base_sepolia", all pass. Results: e2e-evidence/results-base_sepolia.json. | e2e-evidence/SYNPRESS.md, run 20261107T095112Z: "set up (MetaMask)", "propose (MetaMask)", "approve (organizer, MetaMask)", "approve (approver, MetaMask)" and "send (MetaMask)", ending at "Sent". All pass. |
| Run 2 (f) Reload while waiting | payments.e2e.ts › reload while waiting, automine off: INDEX flow "reload while waiting", pass on both. The hash reached the site before the block; after a reload the page said "Waiting for confirmation" and offered no "Send payment"; after mining it said "Sent" (results step "reload while waiting"). | Not covered. |

- A3 on the local chains: holds. On 84532 the same JS, with no contract addresses passed in, deployed the fund through the canonical v1.4.1 factory (the same factory as on 11155111), and the payment was approved and sent with an ExecutionSuccess log (e2e-evidence/README.md, "Base Sepolia and assumption A3"; also the Synpress run on 84532).

For 21-30's executor: 21-28 and 21-29 can still change module code after this run, so rerun the whole suite on the final code after 21-28 and 21-29, and record your dated rerun line at the top of your own section. Put that section, headed "Run 2 recorded (21-30)", above this subsection, and leave this subsection as it is.
