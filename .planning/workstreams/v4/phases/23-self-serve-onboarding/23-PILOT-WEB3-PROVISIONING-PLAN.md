# A new pilot site comes up with Funds and Decisions on (practice money)

Plan only, 2026-11-12. Nothing built or run. No workflow was run, no Coolify setting changed and no secret read. Read on fresh3 hub main `cf4014c2`, onboarding `5d5f6a3`, the governance lane's checkout (`fresh3-p25`, relayer `834f82d`) and hub main's `.planning/gtm/package/PASSWORDLESS-SWEEP-1111.md` and `.planning/research/SPONSORED-FUND-CREATION-PLAN-1111.md`.

**What is true today.** A site made by the sign-up flow already gets its own relayer key and token (`provision-instance.yml:634-653`). It does not get `WEB3_ENABLED`, so the relayer runs keyless and the web3 modules stay off. The sign-up app's dispatch (`localnodes-onboarding/server/utils/github.ts:31-38`) has no web3 input, and the workflow does not declare one.

**Three pieces of work outside this plan decide whether an organizer who signs in by email can use the fund.** This plan builds on them and does not redesign them:
- **P07, the second account: fixed on branch `22.1-email-link`** (`c081118c`, on the hub, not merged; a security read is running). The provisioned organizer's first sign-in through the email panel links to the existing `sitemanager` account instead of making a second one. A blocked account stays refused, and an address bound to another account is refused, not merged. Every member gets a confirmed email, and a placeholder address is asked for a real one at the next sign-in. Each session records how it signed in (`SignInMethod`, for example `email_link`). **Where it is not enough for a pilot:** see the ruling below, and section 3 step 3. What is left of sol1's attach-a-wallet plan (`ATTACH-WALLET-PLAN-1111.md`, not there yet) is the in-place proof step.
- **The proven-session ruling (orchestrator, 2026-11-12).** A route that changes fund or vote state needs a session that a wallet signature has proven: a sign-in by wallet or by the email panel's wallet, or, later, a proof given in place. A password or emailed-link session is shown one plain in-place step to prove it, never a dead end. Today these routes act on the session alone: `api_transaction_execute`, `carry_out_retry`, treasury propose and `transaction_create`, treasury create, link and unlink, `SafeAccountManageForm`, `SafeAccountCreateForm`, `setup_restart`, `ApproveMembersForm`, `WithdrawChangesForm`, `VotingSetupForm`. **This plan carries it as a gate:** B4 (the sign-up app turning web3 on for real sign-ups) does not flip until those routes require a proven session in the image the workflow deploys. The judge checks this (section 6, step 9).
- **Sponsored fund creation** (hub `0c5def1a`, a plan only; the relayer has no creation route): today the organizer's own wallet pays to create the fund (D-03, D-09), and an email wallet holds nothing.

Until all three land, only an organizer with a browser wallet and their own test ETH can set up a fund. Section 3 shows the exact step where each one bites.

## 1. Every value a pilot site needs

The model is what the judge proved: `tests/e2e-live/compose.ci.yaml` and `compose.governance.yaml` in fresh3-p25. That is the only setup with a recorded fund and vote.

| Name | Value for a pilot | Comes from / who makes it | Secret? |
|---|---|---|---|
| `WEB3_ENABLED` (both services) | `true` | the workflow, when the new input `web3` = `practice` | no; read back by value |
| `SIWE_CHAIN_ID` | `11155111` | workflow constant (the judge sets the same, so a sign-in never names chain 1 and no wallet check reaches a mainnet RPC) | no; read back by value |
| `SIWE_CHAIN_RPC_URL` | Sepolia RPC: a public registry URL, or the keyed one (Q3) | workflow | public URL: no. Keyed URL: **yes** (the key sits in the URL) |
| `SAFE_RPC_URL_ETHEREUM_SEPOLIA` | empty (registry public RPCs), or the keyed URL (Q3) | workflow, from a repository secret | keyed: **yes** |
| `SPONSOR_RELAYER_RPC_URL_11155111` | same as above | same | keyed: **yes** |
| `SPONSOR_RELAYER_PRIVATE_KEY` | `0x` + 64 hex, made with `openssl rand` in the env step | **exists today** (`:642`), kept on retry by `pick_secret` | **yes**: masked, never printed |
| `SPONSOR_RELAYER_TOKEN` | 64 hex | **exists today** (`:643`) | **yes**, same handling |
| `SPONSOR_RELAYER_CAP_DAY_WEI` / `_MONTH_WEI` | compose defaults, 0.05 and 0.5 test ETH (D-19) | nothing to set | no |
| `SPONSOR_RELAYER_LOW_BALANCE_WEI` | default 0.02 test ETH | nothing to set | no |
| `WAAP_ENVIRONMENT` | `production` for a practice pilot (Q4, answered 11-12); demos and manual runs keep the module default, `staging` | **B1 writes it** with `web3=practice`; settings.php already maps it onto `siwe_login_waap.settings:environment` | no |
| `WALLETCONNECT_PROJECT_ID` | not needed: the WaaP window keeps email and Google sign-in without it | — | — |
| Relayer address (`0x` + 40 hex) | computed from the key | the site reads it from its relayer's `GET /status` (B3) | no; public, and needed for funding |

**A tension to keep, not to design away now.** The relayer key and token are written without the secret flag (`is_shown_once`), and nothing reads them back. The reason is that `pick_secret` has to read the old value when a retry reuses an app, and a shown-once value can't be read. B1 adds a presence check. Whether the pair should become shown-once (which means a different reuse rule) goes to the launch-gate list, before any real money.

Other secrets follow 23-08: masked as soon as they are made, unset straight after, never echoed and never in a step `env:` block that shows on the public run page.

## 2. The sponsor wallet for each site (practice money)

- **Where its test ETH comes from: one practice wallet (Q1, answered 11-12).** For the first pilots the funder is the wallet behind the existing workflow secret `SPONSOR_RELAYER_PRIVATE_KEY_CI` (name only; never read or printed). B6 sends once per new site, serialized and recorded, after a floor check that fails plainly ("the practice wallet is low") before any send. The founder tops that wallet up from a faucet when needed. A separate funder wallet is a launch-gate note, not pilot work.
- **How much one pilot month needs: not measured.** No judge run has recorded what the relayer spent (25-ORCH-INBOX: "no relayer send happened"). The estimate below is in gas units, rough, and must be replaced by the judge measurement in section 6.
  - One-time set-up through the fund (voting module, roles, group name): about 1.5 to 3 M gas.
  - Sponsored fund creation, if it is built: about 0.3 to 0.5 M.
  - Each payment carried out (start, answer, carry out, plus the transfer): about 0.5 to 0.8 M, plus a small testnet bond that comes back.
  - Each batch of new voters approved: about 0.1 to 0.2 M.
  - A month with set-up, 8 payments and 4 approval batches comes to about 9 M gas. That is roughly 0.02 test ETH at 2 gwei and 0.09 at 10 gwei. On a fee spike the day cap (0.05) stops sends before the wallet empties.
  - **Proposal: put 0.1 test ETH in at provisioning** (staging's figure as well), with the floor left at 0.02.
- **The fund's own practice money is a separate need (Q2, answered 11-12).** The fund receives 1,000 practice tokens when it is created; see the governance lane's practice-token plan (our own token, minted at fund creation, so nobody has to find test coins). Relayer fees stay separate: test ETH in the relayer (Q1).
- **What a member sees when the relayer runs dry:**
  - Votes keep working: they are signed messages and cost nothing.
  - A payment sent from the fund screen fails with "We couldn't reach the community's network fee account, so nothing was sent. Try again in a few minutes." (`SafeTransactionController::sponsorRefusal`, the default branch, for the unavailable case). That sentence is wrong for an empty wallet. **Not traced:** which answer the relayer gives for "balance too low", and so which branch actually runs. A wording todo goes to the Phase 25 lane, not this plan.
  - Set-up steps and carry-outs that run in the background just wait.
  - The organizer (a site manager, who gets "View the network fee account" from `localnodes_web3.install:83-89`) sees "The balance is low. Add funds so payments and setup can continue." only by opening `/admin/community/network-fees`.
  - As read, no alert or mail goes out: the relayer's low-balance event is not one of the kinds `RelayerEventPoller` turns into an alert (it handles challenged, escalation and resolved). That too goes to the Phase 25 lane as a todo.

## 3. The organizer's first hour with web3 on

1. **Pays, and the account is activated.** `OrganizerCommands.php:757-779` makes a `sitemanager` with a random password and **no wallet**. Today the welcome mail's "Set my password" link (a one-time reset) gives a password session. On the email-link branch, with web3 on, the welcome mail and the guide name the Sign in button (`c081118c`), so the organizer can take the email panel instead. Either way the first session is not wallet-proven unless they pick the panel's wallet.
2. **Library work** (pages, groups, chat) needs no wallet.
3. **Opens the group's Fund tab.** The fund forms need a wallet linked to the account and, under the ruling, a wallet-proven session. ← **P07 bites here.**
   - **Today (main):** the Wallet tab links only an injected browser wallet such as MetaMask, and a WaaP email sign-in makes a **second account** that is not the group's organizer. A dead end for an email-only organizer.
   - **With the email-link branch merged:** signing in through the email panel's wallet links to the existing `sitemanager` account, and that session is proven. So the path works, but only as "sign out, then sign in again with the panel".
   - **Still missing (not enough for a pilot):** an organizer already signed in with a password or an emailed link has no in-place proof step yet; until it is built they must be told plainly to sign in again with the panel. Gating the ten routes is also not built. → needs the in-place proof (sol1's remaining piece) and the route gate before B4 flips.
4. **Creates the fund.** Today the organizer's own wallet pays for it (D-03, D-09), and an email wallet holds nothing. ← **Second stop.** → needs sponsored fund creation built. That plan also says no one may claim an email wallet can act as an approver before a recorded check. An approver signing with WaaP is unproven.
5. **Voting set-up.** The approvers sign and the relayer pays. Every co-approver needs a linked wallet and a proven session. A co-approver who already had a password account takes the same email-panel path as the organizer; the branch's description covers the provisioned organizer, so **whether it links any existing member by confirmed email is to be checked against the branch, not assumed.** A brand-new member who signs in with WaaP is fine (one account), but still needs approver status given on the site.
6. **Practice money into the fund.** The fund receives 1,000 practice tokens when it is created (Q2; the governance lane's practice-token plan).
7. **First payment.** The proposal is signed for free. Members vote for free once their "Let them vote" row is approved (sponsored). Carrying it out is the relayer's job. Members who join after a vote opened can't vote on that vote.

**With none of the three built**, an organizer who arrives with MetaMask and their own Sepolia ETH can do steps 3 to 7: that is the judge's path. An organizer who uses email only stops at step 3 today; with the email-link branch merged they get past step 3 by signing in again with the panel, and stop at step 4 until sponsored creation lands.

## 4. What stays a person's decision

**All six are answered** (Q3, Q5, Q6 by the orchestrator, 00:17 on 11-12; Q1, Q2, Q4 by the founder and the orchestrator, 00:33 on 11-12):
- **Q1:** one practice wallet, the one behind `SPONSOR_RELAYER_PRIVATE_KEY_CI`, funds each new relayer through B6 (floor check first). A separate funder wallet is a launch-gate note.
- **Q2:** 1,000 of our own practice token into each fund at creation; the governance lane builds the token and the mint. The judge checks the fund shows them.
- **Q3:** the public keyless RPC is the repo default (B1).
- **Q4:** pilots use WaaP's production service; demos stay on staging. B1 writes `WAAP_ENVIRONMENT=production` for `web3=practice` (settings.php maps it onto the module config). The ruling named "a config override at install, in localnodes_web3's install path"; the env route was taken instead because an install-time write in `localnodes_web3` would also move demos that run with web3 on, unless it read an env value anyway, and settings.php already does exactly that per instance. **UNVERIFIED** until the judge site completes an email sign-in on production.
- **Q5:** leftover test ETH at teardown is accepted as lost.
- **Q6:** the judge site is the orchestrator's own step.

The original questions, kept for the record:

- **Q1.** Who funds each pilot's relayer with test ETH?
  - (a) Tom, from a faucet, for each site.
  - (b) A new "practice treasury" wallet whose key is a repository secret, used only by a separate manual workflow (B6).
  - (c) Something else.
  - Choosing (b) creates a new secret that holds funded keys. The funds are test money only, but it is still a key.
- **Q2.** Who puts practice money into each group's fund, how much, and test ETH or test USDC? It could be the same route as Q1, run after the fund exists. The governance lane's practice-round todo also asks this.
- **Q3.** Keyed Sepolia RPC for pilots, or the registry's public URLs?
  - A key is a third-party account.
  - One key shared by every site puts it in every site's env and shares one rate limit.
  - Public URLs can rate-limit a sign-in or a read.
- **Q4.** WaaP for pilots: keep `WAAP_ENVIRONMENT=staging`, or a WaaP production project? Production may need each pilot subdomain on an allow-list (a third-party account plus an allow-list). Unproven either way: a completed email sign-in on a hosted address (19-WAAP-SPIKE A5 reached the window only).
- **Q5.** Teardown deletes the app, its key and its volumes. Any test ETH left on that relayer is stranded. Sweep it back to the treasury before teardown, or accept the loss?
- **Q6.** Server capacity. Each web3 site runs one more container. The judge in section 6 needs one more site while the disk floor is 10 GB, with 13 GB free on 11-11.
- **No DNS change is expected.** Pilot subdomains are already made by the workflow. That changes only if Q4's answer needs domain verification.

## 5. Build list (smallest first, by repo and file)

**Merge order matters.** GitHub refuses a dispatch that sends an input the workflow does not declare, and every sign-up would then fail. The order is B1 on main, then B5 (the sign-up app accepts the new codes), then B3, then B4.

**B1. fresh3 `.github/workflows/provision-instance.yml`**
- Declare the input `web3`: a choice of `off` or `practice`, default `off`.
- On `practice`, the env step writes `WEB3_ENABLED=true`, `SIWE_CHAIN_ID=11155111` and `SIWE_CHAIN_RPC_URL`, plus the keyed RPC names if Q3 says yes (written with the `secret` flag).
- On `off`, it writes `WEB3_ENABLED=false`. That way a reused app never keeps a stale `true`.
- It reads the plain values back by value. It adds a presence check (`verify_env … secret`) for `SPONSOR_RELAYER_PRIVATE_KEY` and `SPONSOR_RELAYER_TOKEN`, which are never read back today.
- **Tests,** in `scripts/ops/tests/provision-workflow.test.sh`:
  - `practice` writes exactly those names with those values;
  - `off` writes `WEB3_ENABLED=false` and none of the others;
  - any other input value is refused in "Validate inputs";
  - a fake Coolify that drops the relayer key fails the presence check;
  - a sentinel keyed RPC never appears in the run log;
  - no `${{ }}` appears in a `run:` block (the existing guard).

**B2. fresh3 `docker/entrypoint.sh`, around `:288-291`**
- `FAIL_REASON=web3_enable_failed` around the fresh and resume `drush en localnodes_web3`. Today a failure reports the general `install_failed`.
- The redeploy line `:479-482` keeps `|| true` (a redeploy sends no failed callback) and logs a fixed warning instead of discarding stderr. **Correction after Codex:** a redeploy does send "ready" again while `localnodes.organizer_activated` is unset (`entrypoint.sh:544-557`). So a redeploy with a failed enable must not resend ready either; B3's check gates that path too.
- **Test:** `scripts/ops/tests/install-resume.test.sh`, with a failing fake drush, sends exactly one failed callback with the new code.

**B3. fresh3 `localnodes_web3`: drush command `localnodes-web3:check`, run by the entrypoint before every "ready" on web3 sites**
- **Where it runs (both ready paths):**
  - Fresh and resume: **before** `state:set "$INSTALL_MARKER"` (`entrypoint.sh:389`), not after it. A check placed after the marker could fail, the container restart into the redeploy branch, and that branch resend ready for a half-on site.
  - Redeploy: before the not-yet-activated ready resend (`:552-557`). If the check fails there, no ready goes out; the start-up logs a fixed line, sends one failed callback (`web3_check_failed`, or `web3_enable_failed` when the redeploy's enable failed), and the site stays un-handed-over until a later redeploy passes (built 11-12 on the orchestrator's word; the failed is provisional, so a later ready still wins).
- **Checks:**
  - the eight modules are enabled (the list is in `DEMO-FUNDS-DECISIONS-PATH.md` §3);
  - `safe_smart_accounts.network.ethereum_sepolia` status is true;
  - `gas_sponsor` `status()` answers "configured", with an address;
  - the relayer's Sepolia balance is readable (zero allowed). "Configured" alone can pass while Sepolia is unreachable (relayer `server.js:265`, `SponsorStatus.php:83`);
  - pilots are Ethereum Sepolia only: Base Sepolia is offered by the fund forms (`SafeAccountFormTrait.php:41`) but its sponsorship is off (relayer `config/networks.json:39`). On a practice site the Base Sepolia network status is false, and the check fails if it is on.
- **Retries:** for up to about 2 minutes, because the relayer has no `depends_on`.
- **Output:** fixed words plus the relayer's public address. A failure sets `FAIL_REASON=web3_check_failed`, so a half-on site never reports ready.
- **Ready callback:** carries the address in a new optional field `relayer_address`, which must be `0x` + 40 hex.
- **Tests:**
  - a kernel test, using `gas_sponsor_fixture` scenarios: `configured` passes; `not_set_up` and `unreachable` fail with a fixed code; a module that is off fails;
  - the entrypoint test: the check fails and ready is not sent, and the install marker is not written;
  - the restart test: a fresh run whose check fails, then a container restart, sends no ready on any path (fresh, resume or redeploy) until the check passes;
  - the redeploy test: an un-activated site whose check fails sends no ready;
  - an unreachable-Sepolia fixture fails even though the relayer says "configured"; Base Sepolia on fails;
  - a guard test: the key, the token and the RPC URL never appear in the command's output.

**B4. onboarding `server/utils/github.ts:31-38`** (built any time; the deployment setting is flipped only after the route gate from the ruling is in the deployed image)
- Send `web3: 'practice'` when the runtime config `NUXT_PILOT_WEB3=practice`. Otherwise leave the input out.
- Wiring: declare `pilotWeb3` in `nuxt.config.ts` runtime config (`:73`), pass it through the production wrapper (`github.ts:74`), and add the deployment setting on the sign-up app.
- **Tests:** the dispatch inputs carry the value, and an unset config sends no `web3` key (safe against a workflow that does not declare the input yet); a wiring test that the production wrapper passes the runtime value through.

**B5. onboarding callback handling**
- Accept the codes `web3_enable_failed` and `web3_check_failed` in the failed callback's fixed list.
- Accept and store `relayer_address` from ready (validated), and show it in the host report and the runbook row, so whoever funds the relayer has the address.
- **Tests:** an unknown code is still recorded as `unknown`, as today (`provision-handlers.ts:43`), so B5 deploys first and an early image's code is not lost; a bad address is dropped and not stored, and the ready still applies (as built: refusing would lose a ready).

**B6. fresh3 `.github/workflows/fund-practice-relayer.yml`** (Q1 answered 11-12: the funder is the wallet behind `SPONSOR_RELAYER_PRIVATE_KEY_CI`; a floor check on that wallet fails the run with "the practice wallet is low" before any send. Not built in this round: it waits for the orchestrator's go, like B4)
- Manual dispatch, main only, with the subdomain as input. It reads the address from the sign-up app's record (B5) and takes no address input.
- **A balance check alone does not stop double funding** (Codex HIGH): two dispatches at once, or a retry after a lost broadcast reply, both see the old balance. So:
  - **Serialized:** one `concurrency` group for the whole workflow (`fund-practice-relayer`, `cancel-in-progress: false`), so treasury sends never overlap, whatever the subdomain.
  - **Durable record per site:** before broadcasting, the run signs the transaction, then writes `{subdomain, relayer_address, amount, nonce, tx_hash, state: pending}` to the sign-up app's record (a new field next to `relayer_address`, written through an authenticated ops call), and only then broadcasts. The same order as the relayer's own `queue.js:193` (hash persisted before broadcast).
  - **Reconcile first:** every run starts by reading that record. A `pending` hash is looked up on chain: mined, so mark it `sent` and stop; still unknown with its nonce unused, so rebroadcast the **same** signed transaction (same nonce, so it can land at most once); nonce used by another hash, so stop and report. A `sent` record means no send, ever, for that site in this round.
  - Then the old guards: `eth_chainId` is 11155111; the target holds less than the floor; a fixed amount; the treasury key masked and in that one step only.
- **Tests** (bash contract test with a fake RPC and a fake record store): wrong chain, no send; already funded, no send; a `sent` record, no send; two runs started together, exactly one send; a broadcast whose reply is lost, then a retry, exactly one transaction on chain (same hash); a nonce taken by another hash, stop with a fixed code; the key never in the log.

**B7. docs.** The repo `CLAUDE.md` "Optional Web3" paragraph (sign-up sites can be provisioned with web3 on) and runbook rows for the two new codes and the relayer address.

**Not in this plan:**
- attach-a-wallet (sol1);
- sponsored fund creation (another build lane);
- the practice-round tour (Phase 25);
- the launch-gate todo `2026-11-11-relayer-service-only-on-web3-sites.md`. It touches the same workflow lines (keys only on web3 sites, plus a compose profile). B1 should land first; that todo then moves the key generation under the same `practice` condition.

**What a failed or half-finished run leaves, and how a retry cleans it up:**

| Stops after | Left behind | Retry |
|---|---|---|
| env written, deploy failed | app with env, key and token | retry reuses the app (`ln-provision:{id}`). `pick_secret` keeps the key, so the relayer address stays the same, and the web3 values are rewritten unchanged |
| `drush en localnodes_web3` failed | installed site, modules off, `web3_enable_failed` sent | a resume run repeats the enable (idempotent); the check then gates ready |
| site up, check failed (relayer down or keyless) | site without ready | the existing retry and teardown routes; nothing is funded yet |
| B6 broadcast sent, reply lost | a `pending` funding record with a hash | the next B6 run reconciles that hash and rebroadcasts the same signed transaction or marks it sent; it never signs a new one |
| relayer funded (B6), then provisioning abandoned | test ETH on a key that teardown deletes | Q5. A second B6 run is refused by the `sent` record |
| redeploy with a failed enable, organizer not yet activated | site answers, modules off | B3 blocks the ready resend; a warning in the log; one failed `web3_enable_failed` (11-12) |
| redeploy with a failed enable, organizer already activated | site answers, modules off | the warning line is in the log only. This is the existing gap that the staging doc names, and it is unchanged here |

## 6. Judge: how we know it works without a real pilot

**One throwaway site** (Q6), for example `pilot-judge.localnodes.xyz`, made through a **real practice sign-up** with B4 and B5 live, so the workflow runs with `web3=practice` and the callback and sign-up record exist. A bare manual dispatch sends no callback (`entrypoint.sh:393`) and leaves no record for B6 to read, so it does not count as this judge.

**Prerequisite: a hosted seed** (Codex HIGH). The CI accounts, group and permissions the judge proved with come from a CI-only mount (`compose.governance.yaml:26`, `seed-governance-live.php:150`), which a provisioned site does not have. Before the judge: the Phase 25 lane's server-run seed (`drush localnodes-web3:demo-seed`, `DEMO-FUNDS-DECISIONS-PATH.md:43`) is shipped in the image, run once on the throwaway site, and the group ID and approver accounts it made are recorded in the judge's run note. No seed, no judge.

**Pass, in order:**
1. The ready callback arrives with a `relayer_address`, and the sign-up record stores it.
2. The eight modules are on.
3. The relayer's `/status` shows that address as configured on chain 11155111, with a readable balance.
4. The hosted seed has run; group ID and approvers recorded.
5. The relayer is funded by the Q1 route (B6 is refused when run a second time).
6. One fund is set up on Ethereum Sepolia in the seeded group, and it shows 1,000 practice tokens (Q2).
7. Voting set-up is done.
8. One payment is proposed, voted and carried out, and the fund's balance changes on the public record.
9. **The ruling holds:** a password session for the organizer opening a fund-changing route (for example `transaction_create` and `VotingSetupForm`) is shown the proof step (or, until the in-place proof exists, the plain "sign in again with the panel" line), and the fund's state does not change.
10. The relayer's `/status` spend is read before and after each step. **That measurement replaces the estimate in section 2.**
11. Teardown removes the app and its volumes.

**Who signs:** the CI test-operator wallets, which exist only inside a CI job. The governance lane's planned `governance-demo.yml` fixes its site address in the file so that a dispatch can't aim those wallets anywhere else. **Dependency:** a reviewed commit that adds the throwaway site's address there, or a judge variant with its own fixed address.

**Q4 check (UNVERIFIED until run):** one email sign-in through the WaaP panel completes on the judge site's address against WaaP production, before any real sign-up gets `web3=practice`.

**What this judge does not prove:** the email-only organizer (section 3, steps 3 and 4). That needs the email-link branch merged, the in-place proof, sponsored creation, and a WaaP email sign-in on a hosted address. It is a second judge run after those land: the provisioned organizer signs in through the email panel, lands on the same `sitemanager` account (no second account), and sets up and carries out a payment with a session whose `SignInMethod` is wallet-proven.

## Codex plan read (one round, 2026-11-12): HOLD → three HIGHs fixed in this text

Output kept in the lane's scratch notes; one round only, as asked.

**HIGH, fixed above:**
1. A balance check does not stop double funding (concurrent runs, lost broadcast reply). → B6 now serializes sends, writes a durable per-site record with the signed hash before broadcast, and reconciles a pending hash before anything else; tests for concurrency and a lost reply.
2. "A redeploy sends no callback" was wrong: `entrypoint.sh:544-557` resends ready until the organizer is activated, and the install marker (`:389`) comes before the fresh ready. → B3 runs before the marker and gates both ready paths; restart and redeploy tests; B2 text and the half-finished table corrected.
3. The judge had no seed step: the proven accounts and group come from a CI-only mount. → a shipped, run and recorded hosted seed is now a judge prerequisite.

**MEDIUM, taken into the plan without another round:**
- "Configured" can pass with Sepolia unreachable → B3 also requires a readable balance.
- B4 needed runtime config, production wrapper wiring, a deployment setting and a wiring test → added to B4.
- Base Sepolia is offered by the fund forms while its sponsorship is off → pilots are Ethereum Sepolia only, checked in B3.
- A manual judge run has no callback and no sign-up record → the judge now requires a real practice sign-up.

**LOW:** unknown callback codes become `unknown`, not refused (`provision-handlers.ts:43`) → B5's test text corrected; keep that behaviour and deploy B5 before B3.

## Folded in after Codex (orchestrator note, 2026-11-12 00:15)

Two facts from the brand lane's `22.1-email-link` branch, added without a new Codex round: P07's second-account fix (header, section 3 steps 1, 3 and 5) and the proven-session ruling (header, B4's flip gate, judge step 9). Where they are not enough: no in-place proof step yet, the ten routes are not gated yet, and the branch is unmerged with a security read running.
