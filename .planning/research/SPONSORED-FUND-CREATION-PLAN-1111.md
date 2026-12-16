---
title: Sponsored Fund Creation - Plan
type: fix
date: 2026-11-11
artifact_contract: ce-unified-plan/v1
product_contract_source: orchestrator-job-41
execution: code
---
# Sponsored Fund Creation - Plan

## Goal Capsule

**Objective:** a housing co-op organizer signed in by email, with no practice balance, can create the house's fund without paying a network fee.
**Means:** the site's existing fee service sends a constrained factory transaction (KTD1–KTD4).
**Authority:** Job 41 in `.planning/gtm/package/PKG-ORCH-INBOX.md`; the existing approver selection, payment threshold and voting authority remain unchanged.
**Handoff:** another build lane implements U1–U5; the orchestrator reviews, collects and records the site run. This document author ran no application, chain, test or kit and made no product changes.
**Stop conditions:** no member-paid fallback; no activation without site/group authorization and durable duplicate handling; no claim of email-wallet approval compatibility before its recorded check.

---
## Product Contract

### Summary

Add sponsored creation to the current group-fund form. The relayer creates and initializes the account in one transaction; the browser follows progress. Creation grants no permission to sponsor later payments: existing owner-signed registration still follows.

### Problem Frame

Today the group form saves a pending account, then JavaScript asks the organizer's browser wallet to deploy it. An email-signed-in organizer with no test ETH cannot finish. Sponsored payment sending does not cover this earlier step.

### Requirements

- R1. **Rule:** only a current organizer member with the group's existing fund-management permission may ask this site's fee service to create that enrolled group's first fund, using one durable creation intent per group, with retries resuming it rather than buying another creation.
- R2. Email and browser-wallet sign-in follow the same creation path, requiring neither a member balance nor a transaction signature from the organizer.
- R3. Preserve the form's validated approvers, creator-as-approver rule and chosen threshold; the fee payer gains no approver or voting role.
- R4. A fee refusal never opens a member-paid path; an uncertain send remains pending/checking until evidence resolves it.
- R5. The relayer independently restricts eligible groups, factory calls and spending; browser fields alone authorize nothing.
- R6. A confirmed fund is attached to the intended group only after address, deployment and stored-approver checks; reloads, retries and two managers cannot create a second fund.

### States and visible results

Each row has its matching C-number in the test list. “Site → relayer” is server-only authenticated traffic; no token goes to the browser. Reads below still enforce current group access.

| Case | State / request | What the person sees | What is sent |
|---|---|---|---|
| C01 | Eligible organizer; email sign-in; zero balance; no fund | “Set up the practice fund. Your community covers the fee.” Then “Setting up the practice fund.” | CSRF-protected form → site; one frozen creation intent → relayer; relayer sends the factory call. No wallet request. |
| C02 | Same, browser-wallet sign-in | Same words and progress as C01. | Same intent and relayer transaction; no browser-wallet send or balance check. |
| C03 | Signed out, ordinary member, outsider, or manager of another group | “Only this group's organizers can set up its fund.” | Refusal at site; no relayer request. |
| C04 | Organizer loses membership/management permission after opening form | “You can no longer set up this group's fund.” | Recheck on submission; no new relayer request. An already accepted transaction cannot be recalled by this refusal. |
| C05 | Wrong group/account ID or missing/invalid form token | “This request could not be accepted. Reload the page.” | Site refuses before creation; no relayer request. |
| C06 | Group already has a fund | “This group already has a fund.” Link to it. | Read existing relation/journal; no creation request. |
| C07 | A creation is already in flight | “The practice fund is being set up. We'll keep checking.” | Read the existing job; no new intent, salt, account or transaction. |
| C08 | Fee account empty; relayer explicitly proves no broadcast | “The community cannot cover this fee right now. Ask whoever looks after the site.” | One attempted intent; a no-broadcast refusal. No member send; retry retains the same intent. |
| C09 | Fee service missing or connection definitely fails before delivery | “The community's fee service is unavailable. Try again later.” | No broadcast; retain intent for an authorized retry. |
| C10 | Timeout, proxy error, unreadable success, or lost answer after possible delivery | “We're checking whether the practice fund was created. Don't start another setup.” | Job/status and chain reads; any recovery POST uses the identical intent. Never infer “not sent” from a timeout or missing hash. |
| C11 | Wrong site token/site ID, group not enrolled, or creation policy refusal | “This site cannot set up this group's fund yet. Ask whoever looks after the site.” | Relayer refuses before estimate/reservation/send; no browser fallback. |
| C12 | Site/organizer creation quota or monetary cap reached | “The community's setup limit is reached.” Add the service's next eligible time when known. | Refusal before broadcast; no extra funded attempt or automatic wallet prompt. |
| C13 | Same organizer repeats exact accepted request, including when cap is now full | Existing progress/result; no second “start” action. | Existing job/hash returned before new quota/spend checks; no second estimate/reservation/send. |
| C14 | Someone else replays the request | Unauthorized person gets C03/C05; another authorized organizer sees the group's existing progress. | Derive identity from session; never accept replayed actor fields. Relayer rejects a different intent for the occupied group slot. |
| C15 | Two organizers submit at once | One setup progresses; the other sees “Setup has already started.” | One site record and relayer slot win; no second transaction or charge. Different proposed approvers never overwrite the winner. |
| C16 | Main network, unsupported deployment version, or Base Sepolia while sponsorship is disabled | “This practice fund cannot be set up on that network.” | Refuse before reservation or wallet call; no automatic network substitution. |
| C17 | Changed frozen approvers/threshold/salt or arbitrary factory/calldata/refund fields | “The setup details could not be accepted. Reload the page.” | Reject malformed/extra fields or a changed frozen intent; no arbitrary transaction reaches the payer. |
| C18 | First delivery is expired; no creation accepted | “The setup request expired. Reload and try again.” | No send; renew only the short-lived request envelope for the same saved intent. An accepted duplicate remains readable after expiry. |
| C19 | Own deployment confirms with expected configuration | “The practice fund is ready.” Link to the group fund. | Chain/receipt reads and one local state update; no automatic owner-registration or vote authorization. |
| C20 | Receipt/state unreadable, wrong factory/address/owners/threshold, or contradictory claim | “We could not confirm this fund's setup. Ask whoever looks after the site.” | Reads only; do not activate, attach another address, or start another creation. |
| C21 | Confirmed transaction reverted / creation definitively failed after broadcast | “The practice fund was not created. Ask whoever looks after the site.” | Keep the paid attempt and result; no automatic second funded attempt or member-paid retry. |
| C22 | Tab closes, site/relayer restarts, or pending wait grows old | Resume “Setting up” / “Checking”; show host contact if held. | Read persistent intent, queue and chain; no age-based new intent or new salt. |
| C23 | Fund is unlinked, group entry removed/recreated, or caller changes local account/network ID | Existing creation stays used; “This group's fund setup needs help from the site host.” | Permanent relayer group slot survives local unlink/delete; a new group UUID requires separate operator enrollment. |
| C24 | Standalone Safe deployment screen or direct legacy route used on LocalNodes | “Set up the fund from your group's page.” | Refuse an unscoped deployment under the required-sponsorship setting; no browser send. |

---
## Planning Contract

### Source baseline and reuse

Read **2026-11-11**, using hub objects only. Names here identify separate repositories; paths in their rows are relative to that repository.

| Repository / source pin | Existing code to reuse; limits |
|---|---|
| `fresh3` `ce0b17e899f499a4a187622d3b42ef4144aecfbb` | `html/modules/custom/localnodes_platform/modules/localnodes_web3/localnodes_web3.install::_localnodes_web3_enable_sponsored_execution` enables payment sponsorship; `.info.yml` enables `gas_sponsor` and WaaP. Creation has no equivalent switch yet. |
| `group_treasury` `f21c63b33ead71a2118cb3b4f66d04d8c1b2e7b1` | `TreasuryCreateForm::{validateForm,submitForm,submitFormAjax}` freezes current selections but starts wallet deployment. `TreasuryAccessControlHandler::accessManage` checks group view/manage permission. `GroupTreasuryService::{hasTreasury,addTreasury}` checks relations without a creation lock; it is not concurrency protection. All are under `src/{Form,Access,Service}/`. |
| `safe_smart_accounts` `0923aaca7aab607fc2d5f0c29675f9d62b587963` | `src/Controller/SafeTransactionController::{executeSponsored,sponsorRefusal}` → sponsor client; `js/transaction-manager.js::sendSponsored` handles progress/refusals. `src/Safe/{CanonicalDeployments,PredictedAddress}.php` supplies deployment identities, initializer and prediction. `ReceiptStatusUpdater::{claimDeployment,applyDeployment,adoptPredicted}` and `ReceiptVerifier::deployment` verify factory receipt, code and stored owners/threshold. |
| `gas_sponsor` `5d5aeedadbdfbe7ed0ff35368d9ce2f00b8e64d8` | `src/GasSponsorInterface.php`; `src/SelfHostedRelayer.php::{sponsorSafeExecution,request,failure,sendStatus}`. Internal bearer, no redirects, typed refusals; `/send/*` ambiguity becomes `SponsorOutcomeUnknownException`, including malformed accepted responses. Retain these semantics. |
| `gas-sponsor-relayer` `834f82dac4cac23232050363f73345432ad79847` | `src/server.js::{createServer,sendSafeExec}` + `auth.js::requireToken`; `registration.js::verifyRegistration` requires an already deployed Safe's owner signature. `sends/safeExec.js::safeExec` checks registration, refunds, allowed target, nonce, simulation and cap before queueing. Creation cannot reuse that authorization gate. |
| Same relayer | `sends/pipeline.js::createPipeline`, `cap.js::createCap`, `queue.js::{createQueue,sendNext,enqueue}`, `db.js::{findDuplicate,atomically,insertPending}`: guarded estimate, maximum-cost reservation, serial nonce allocation, signed hash stored before broadcast, same-key duplicate return, fee-bump/finality/restart reconciliation. `findDuplicate` covers pending/stuck/confirming/mined, not replaced; it alone is not a permanent group-creation limit. |

**Existing caps:** relayer `cap.js` defaults to **0.05 test ETH / rolling 24 hours** and **0.5 / UTC month**, across chains, configurable by the operator. Open reservations stay charged until resolved; replacements/bumps retain the existing queue rules. `config/networks.json` disables Base Sepolia sponsorship because its full fees are not yet accounted for. Keep that refusal; initially offer Ethereum Sepolia, Safe 1.4.1, for sponsored creation.

**Release gap — UNVERIFIED:** this distribution lock names `group_treasury` alpha5 / `safe_smart_accounts` alpha4, whose tags are absent from these module hubs. The pins above are their hub `1.0.x` heads, not claimed copies of those releases. Newer `22.1-plain-words` branch tips also exist (`8869b617`, `430486f0`); do not confuse branch recency with the installed tag. The build lane must compare its actual release baseline before applying this plan; no fetch/install was done here.

### Key technical decisions

- KTD1. **New creation intent, not generic relaying.** Add `POST /send/safe-create` and `GET /creations/{groupUuid}`; keep existing `/groups` registration unchanged. The body carries site UUID, group UUID, stable actor UUID/address from Drupal, intent UUID, ordered approvers, threshold, decimal-string salt and selected supported chain/version. A five-minute issued/expiry envelope limits first acceptance; envelope renewal does not change intent identity. Reject extra transaction fields. Return job state, predicted address and hash when known. These are proposed additions, not existing endpoints.
- KTD2. **Site authority with independent limits.** Reuse the unique per-instance server bearer over the existing private service connection. Add operator-owned `config/fund-creation.json` (empty/disabled by default; deployed read-only at `/app/config/fund-creation.json`), binding the expected Drupal site UUID and an explicit list of pilot group UUIDs; the browser/site API cannot enroll groups or reset used slots. A body site name or `Origin` header proves nothing. The authenticated Drupal site asserts current group role and actor identity; the relayer cannot independently prove those Drupal facts. Even a compromised site remains bounded by enrolled groups and relayer caps; do not claim bearer auth is owner consent.
- KTD3. **Durable group slot and bounded attempts.** The relayer's new creation table is unique on site UUID + group UUID, across chains and request IDs. Bind the first accepted intent/configuration digest and creator; never reset on unlink, timeout, cache clear or a changed salt. Proposed pilot limits: **one occupied creation slot per enrolled group; at most one new funded attempt per actor / rolling 24 hours and three per site / rolling 24 hours**, plus existing money caps. These are relayer policy defaults, not changes to payment approval. Count pending/uncertain attempts immediately; release a quota reservation only on proof that nothing was broadcast. A mined revert consumes its attempt; any operator repair must retain history and cannot clear an unresolved send.
- KTD4. **Construct the factory call on the server.** The relayer selects its own canonical factory/singleton/fallback configuration and rebuilds `Safe.setup` + `createProxyWithNonce`; compare the resulting initializer/predicted address with Drupal's frozen configuration. Require initialization in the deployment transaction, zero outer value, zero setup payment/token/receiver, no arbitrary initialization delegatecall or modules, bounded distinct nonzero owners and a valid threshold. Preserve owner order and the form's existing validated choices; never insert the payer as an owner. Creation neither adds a `/groups` registration nor changes later registration signatures. The Safe factory permits a different caller to deploy these chosen owners: [Safe 1.4.1 factory](https://raw.githubusercontent.com/safe-global/safe-smart-account/v1.4.1/contracts/proxies/SafeProxyFactory.sol), `createProxyWithNonce`; [Safe setup](https://raw.githubusercontent.com/safe-global/safe-smart-account/v1.4.1/contracts/Safe.sol), `setup`, read **2026-11-11**. No new account-abstraction or hosted gas-tank backend is needed.
- KTD5. **Persist before sending; verify before ready.** Drupal records the intent, approvers, threshold, salt and one linked pending account under a group lock/transaction before HTTP. The relayer atomically claims the group slot and quota counters before any await, then uses the existing guarded cap/queue lifecycle. Store the creation-slot link to the queue row/hash durably before raw broadcast, not in later `recordSend` bookkeeping. Recheck duplicates before estimating or reserving. Concurrent requests for other groups must also share the atomic quota check. A status response may resolve a job; elapsed time never authorizes a second one.
- KTD6. **Required sponsorship is a failure-closed mode.** Add `safe_smart_accounts.settings:require_sponsored_deployment` (generic module default false); LocalNodes sets it true on fresh Web3 install. Group creation uses the site service; legacy deployment UI refuses in required mode, including a missing/unreadable sponsorship configuration. Generic legacy mode requires an explicit false setting; missing/invalid mode data refuses rather than becoming false. The setting means “must sponsor,” not “try sponsorship then ask a wallet.” Only a verifiable no-broadcast result permits retry of the saved intent. Existing deployments may be read/adopted through their evidence checks; do not apply the old stale-claim timeout to release a live sponsored intent.

### High-level flow and state

```mermaid
flowchart TB
  A[Organizer submits group form] --> B[Site checks current role and saves one intent]
  B --> C[Relayer authenticates site and enrolled group]
  C --> D[Claim permanent group slot and quotas]
  D --> E[Build fixed factory call and reserve capped fee]
  E --> F[Queue stores signed hash then broadcasts]
  F --> G[Site verifies deployment and configured approvers]
  G --> H[Practice fund ready]
  C --> X[Refused: no member-paid path]
  E --> X
  F --> Y[Uncertain: keep same intent and check]
  Y --> G
```

Persist `prepared → sending → pending/checking → confirmed`, with explicit `not_sent` and `failed_after_send` outcomes. `not_sent` may resume the same intent; `checking` and `failed_after_send` cannot silently become a new creation. Reuse queue finality/replacement handling rather than designing another receipt engine.

### Fallback and remaining wallet-send paths

**When the fee service cannot pay, say so and ask no person to pay.** For uncertain delivery, use C10's checking sentence rather than claiming nothing was sent.

At the module pins above, these paths still ask a person's wallet to send:

- `group_treasury/js/treasury-deployment.js:245–275`: `window.ethereum` → signer → `signer.sendTransaction` at **272**. Replace this creation path with the site request/status flow.
- `safe_smart_accounts/js/safe-deployment.js:193–222`: standalone deployment → `signer.sendTransaction` at **219**. In required mode refuse or use a verified group-scoped creation route; never fall through here.
- `safe_smart_accounts/js/transaction-manager.js:448–481`: non-sponsored payment execution → `protocolKit.executeTransaction` at **481**. This is an existing separate payment path; retain required sponsored-payment configuration and prove creation errors cannot route into it. No payment-policy change in this plan.
- `safe_smart_accounts/js/safe-sdk-manager.js:227–245` assumes `provider.getSigner()` / `window.ethereum` to initialize deployment. It does not itself broadcast, but reusing it would preserve the email sign-in blocker; the new creation flow uses server prediction instead.

---
## Implementation Units

Order is smallest shared changes first, then the guarded relayer and group workflow. Proposed new filenames below are explicit build targets.

### U1. Add the sponsor client's creation contract — `gas_sponsor`

**Goal / requirements:** express KTD1 through the existing backend seam (R2/R4/R5). **Dependencies:** none.
**Files:** `src/{GasSponsorInterface,SelfHostedRelayer}.php`; new `src/Value/FundCreation.php`; `tests/src/Unit/SelfHostedRelayerTest.php`; `tests/modules/gas_sponsor_fixture/src/FixtureSponsor.php`.
**Approach:** add create/read intents and validate the typed response. Keep bearer/server-only routing, existing exception mapping and unknown-outcome semantics; distinguish setup-quota refusals from monetary cap payloads instead of falsely treating every 429 as a cap window. Do not downgrade unknown delivery to retry-safe failure.
**Tests / verification:** C08–C13/C17–C18/C22 client mappings, malformed accepted body, token never returned/logged, exact retry envelope and unchanged existing payment contract; mocked HTTP, no chain.

### U2. Guard legacy deployment and expose verified reuse — `safe_smart_accounts`

**Goal / requirements:** no direct-deploy escape in required mode; reuse prediction/receipt checks (R3/R4/R6). **Dependencies:** U1's agreed response contract.
**Files:** `config/install/safe_smart_accounts.settings.yml`; `config/schema/safe_smart_accounts.schema.yml`; `src/Controller/SafeDeploymentController.php`; `src/Form/SafeAccountManageForm.php`; `js/safe-deployment.js`; existing `src/{Safe/PredictedAddress,Service/ReceiptStatusUpdater}.php` only where a public service seam is needed; new `tests/src/Kernel/SponsoredDeploymentModeTest.php`.
**Approach:** attach the required-mode flag with an explicit unknown/refuse state; block standalone create/retry actions in that mode. Preserve reads and owner/threshold verification; group service supplies the trusted frozen intent, never a browser-supplied account/hash association. Do not release a sponsored job using stale local deployment-claim expiry.
**Tests / verification:** C16/C19–C24, source defaults/schema agreement and unchanged legacy behavior outside required mode; fixture RPC for kernel checks, local-chain proof in U5.

### U3. Add constrained bootstrap creation — `gas-sponsor-relayer`

**Goal / requirements:** enforce KTD1–KTD5 independently of the browser (R1/R3/R5/R6). **Dependencies:** U1 contract and the U2 canonical prediction fixtures.
**Files:** new `src/sends/safeCreate.js`, `src/creations.js`, `config/fund-creation.json`; existing `src/{server,config,db,allowlist,queue}.js`, `config/networks.json`, `README.md`; new `test/unit/{safe-create,creation-policy}.test.js`, `test/fork/safe-create.fork.test.js`.
**Approach:** validate operator enrollment and identity binding; claim journal/quotas atomically; add only the canonical factory+selector to the creation allowlist. Reuse caps, simulation, queue persistence, status/proof and restart handling. Compare exact frozen intent before answering duplicates; an accepted creation record never becomes an owner registration. Add a status route that can recover by group slot when Drupal lost the hash.
**Tests / verification:** C08–C23, including modified same-key payload, wrong site/group, direct raw-call attempt, quota races across groups, cap-full duplicate, one queue row per intent, restart between signing/store/broadcast and after response loss. Fork tests prove factory/initializer/address parity, payer cost and no injected payer authority.

### U4. Replace the group form's browser deployment — `group_treasury`

**Goal / requirements:** R1–R4/R6 and all visible results in the table. **Dependencies:** U1–U3.
**Files:** `src/Form/TreasuryCreateForm.php`; `src/Access/TreasuryAccessControlHandler.php`; new `src/Service/SponsoredFundCreation.php`, `src/Controller/FundCreationStatusController.php`; `group_treasury.{services,routing}.yml`; `group_treasury.install` for new creation-journal schema; `js/treasury-deployment.js`; `tests/src/Kernel/TreasuryCreateFormTest.php`; new `tests/src/Kernel/SponsoredFundCreationTest.php` and `tests/js/sponsored-fund-creation.test.js`.
**Approach:** require current organizer membership plus existing manage permission on GET/submit/retry; validate existing approver selection server-side. Hold a group lock and transaction around one intent/config/account/relation, commit before HTTP, then call the sponsor. Do not hold a database transaction across HTTP. Freeze actor from the session and addresses from saved accounts. Poll a group-scoped status route; plain form submission must resume the same server workflow, replacing the old “needs your wallet” rejection. Use optional sponsor-service lookup like `SafeTransactionController`; an absent backend refuses rather than invoking the old wallet flow. No `window.ethereum`, chain switch, balance check or signer in creation JavaScript.
**Tests / verification:** C01–C07/C10/C13–C15/C17–C24; inspect both HTML and JSON responses, fresh/reloaded forms, actual concurrent submissions, no duplicate account/relation and zero wallet calls. Use existing form/access fixtures; chain-bearing cases finish in U5.

### U5. Enable required creation sponsorship and prove the pilot path — `fresh3`

**Goal / requirements:** wire the assembled feature without enabling real money (R2/R4/R6). **Dependencies:** U1–U4 collected into release candidates.
**Files:** `html/modules/custom/localnodes_platform/modules/localnodes_web3/localnodes_web3.install`; its `tests/src/Kernel/` install coverage, proposed `SponsoredFundCreationDefaultsTest.php`; proposed `tests/e2e/sponsored-fund-creation.spec.js`; `docker-compose.yaml` for the collected relayer image digest; distribution `composer.json`/`composer.lock` only when collecting actual new module releases.
**Approach:** set required deployment sponsorship in the normal fresh-install hook alongside existing sponsored execution, keeping dependency declarations accurate. No update hook, entrypoint config write or migration. The orchestrator mounts the operator policy read-only at the KTD2 container path with the actual site/group UUIDs, and retains the unique server token, before the invited practice run; the site cannot enroll itself. Replace the pinned relayer image digest in `docker-compose.yaml` when collecting its release; this is infrastructure wiring, with no application configuration in the entrypoint. Publish the new relayer/client before exposing its form; a missing endpoint fails closed. Rollback disables creation, never restores self-pay.
**Tests / verification:** C01/C02/C08–C10/C15/C19/C22/C24 on one disposable chosen image. Record the version/configuration inventory and full form → confirmed fund → existing approval/registration handoff; creation itself must make no wallet signing/send request. No pilot-pass claim from unit fixtures alone.

---
## Verification Contract

One test per state row; **local chain** means a disposable local chain/fork with the pinned Safe contracts. “No” means mocked HTTP/RPC or browser tests suffice for that row's assertion; no tests were run for this plan.

1. C01 — zero-balance linked email account, no injected provider: create, confirm and open the expected group fund; no wallet requests. **Local chain: yes**, plus an actual WaaP sign-in browser run.
2. C02 — browser-wallet account at zero balance: same outcome; trap all wallet transaction calls and require zero. **Local chain: yes.**
3. C03 — signed out/member/outsider/other-group manager: refuse with no sponsor call. **Local chain: no.**
4. C04 — remove organizer authority after GET, submit/retry: no new intent/request. **Local chain: no.**
5. C05 — tamper group/account IDs or CSRF: refuse and disclose no other group's setup. **Local chain: no.**
6. C06 — existing relation or confirmed journal: opening/submitting returns existing fund, no send. **Local chain: no.**
7. C07 — pending journal: reload and submit show the same setup, no new account/salt. **Local chain: no.**
8. C08 — empty payer returns verified no-broadcast refusal: neither browser send nor paid attempt; retry remains identical. **Local chain: yes** for actual insufficient-funds refusal.
9. C09 — unconfigured service/DNS/connect-before-delivery failure: no wallet call; same intent remains retryable. **Local chain: no.**
10. C10 — drop the response after accepted broadcast; supply gateway 502/504/malformed 202: keep checking and recover the one job. **Local chain: yes.**
11. C11 — missing/wrong bearer, wrong site UUID or unenrolled group: refusal before reservation/send. **Local chain: no.**
12. C12 — exceed actor/site attempt limits or each money cap; race different groups for the last slot: only permitted reservations survive. **Local chain: no.**
13. C13 — repeat a frozen intent while pending and after mined, with caps full: same job/result, one cost. **Local chain: yes.**
14. C14 — replay actor fields from a different session; authorized second organizer reads progress without taking over or altering it. **Local chain: no.**
15. C15 — concurrent organizers submit different choices: one immutable winner, one account/relation, one broadcast. **Local chain: yes.**
16. C16 — main network, unknown version and Base Sepolia: reject before estimate/reservation/send. **Local chain: no.**
17. C17 — alter frozen owner/threshold/salt/address, append raw calldata/value/setup payment or another factory: reject; compare PHP/JS golden initializer/prediction vectors. **Local chain: no.**
18. C18 — expire first-delivery envelope: no send; renew only envelope; already accepted duplicate remains readable. **Local chain: no.**
19. C19 — canonical deployment: verify event emitter, predicted address, code, owners/threshold; payer is not injected and no `/groups` registration was granted. **Local chain: yes.**
20. C20 — mismatched receipt/factory/configuration or failed reads: no activation and no new creation; later valid reads can settle the same job. **Local chain: no**, using existing verifier RPC fixtures.
21. C21 — force a mined deployment revert: count the fee/attempt, retain job, do not auto-resend. **Local chain: yes.**
22. C22 — restart after queue persistence/before broadcast and after broadcast/lost response; close tab; advance stale-claim time: resolve one creation with held budget intact. **Local chain: yes.**
23. C23 — unlink/delete local association or replace local ID/chain/intent UUID: permanent group slot prevents another send; unenrolled new UUID refuses. **Local chain: no.**
24. C24 — enter standalone deploy/retry routes with required mode true, service absent or configuration unreadable: no member-wallet call and no unscoped sponsor send. **Local chain: no.**

Retain existing sponsor-client, queue/cap/dedupe and deployment-verifier regression suites. Future runs must record requester balance before/after, payer transaction/receipt, group relation, immutable intent, exact release pins and wallet-call count; keep credentials and member text out of evidence. Independent review belongs to the orchestrator's collection process.

---
## UNVERIFIED and acceptance limits

- **Email-wallet signing:** WaaP beta9 `modules/siwe_login_waap/js/siwe-login-waap.js:555–579` requests an address and `personal_sign` for login. Its SDK object is module-local; it does not establish `window.ethereum` for the Safe UI. `safe_smart_accounts/js/transaction-manager.js:178–249` still requires an injected provider for approval signing. A login pass is not proof of Safe transaction, EIP-712 registration or governance approval compatibility. **UNVERIFIED:** actual email wallet signatures and their verification/owner ordering. The creation design needs none of these signatures; full practice-fund use still needs that separate recorded compatibility check, without changing who approves.
- **Actual site:** unique bearer, enrolled site/group UUIDs, funded payer, deployed relayer/client release, canonical factory code and effective required-mode settings are **UNVERIFIED**. U5 must inventory them; never substitute a user's funds to complete the demonstration.
- **Release/source gap:** newer locked module tags are not present in the read hubs; source/line references above name the exact available pins. Builders compare their actual sources before implementing, especially the two browser-send paths and receipt/adoption rules.
- **Pilot boundary:** real-money use, new approver rules, voting authority, Base fee accounting and the public-record/end-of-pilot decisions F06/F08 are outside this plan. Contradictory node history, multiple independent simultaneous failures or mass sign-ups remain dated launch gates, not new subsystems here; uncertain sends simply stay held.

---
## Definition of Done

R1–R6 hold for C01–C24; all five repository changes are reviewed together at exact pins; one chosen-image email-sign-in run creates the intended practice fund with zero organizer balance and zero wallet-send calls; refusals and lost answers never offer self-pay or duplicate creation. Existing approvers/threshold and owner-signed registration remain intact. The orchestrator retains the evidence and assesses F04; this source plan alone does not change its checklist score or approve a pilot invitation.
