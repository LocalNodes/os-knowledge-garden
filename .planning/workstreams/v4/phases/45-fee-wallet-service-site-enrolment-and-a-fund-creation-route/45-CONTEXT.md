# Phase 45: Fee wallet service: site enrolment and a fund-creation route, practice network only, ending with a live practice run - Context

**Gathered:** 2026-11-24 (assumptions mode, `--auto`; the lead answered from the register and the chief's notes)
**Status:** Ready for planning

<domain>
## Phase Boundary

The fee wallet service (the relayer behind `gas_sponsor`, our code, hub `~/hub/gas-sponsor-relayer.git`) gains what phase 41 (F32, Community Safe at set-up) found missing: **a route that creates a fund for an enrolled site** and **site enrolment**, on the practice network only (Ethereum Sepolia; in tests an anvil fork). The site side enrols itself without anyone placing a file or key. The last step is the live practice run, done only as far as it needs nothing the owner must place; the rest is a written owner list.

In: the relayer (lane branch `p45-fee-wallet-routes` in `repos/gas-sponsor-relayer`, cut from hub branch `fund-create` `601e78e`), `gas_sponsor` (lane branch from 1.0.x `eae1283` in `repos/gas_sponsor`), `localnodes_web3` (fresh3 branch `p45-fee-wallet-routes`), `docker/entrypoint.sh` (one non-fatal line), a local rehearsal and the owner list.

Not in: phase 41's set-up step, form, read-back and Add money page (lane p41); `docker-compose.yaml`, provisioning workflows, `CLAUDE.md`, `.env.example`, `docs/SELF-HOST.md` (lane p42); publishing the image, bumping the digest, pushing any branch, drupal.org releases; real-network creation (ARCH-03); handover to Group Safes.
</domain>

<decisions>
## Implementation Decisions

### The route
- **D-01: Adopt `fund-create` as the fund-creation route; do not rebuild it.** `POST /send/safe-create` and `GET /creations/:groupUuid` (19 commits on relayer main `834f82d`, 167 mutants all caught, 396 unit tests pass on the lane clone). The two-reviewer code read covers relayer `main..final` (all 19 commits plus this phase). *Reason:* it was built to the shared contract `fund-creation-contract.json` that gas_sponsor, group_treasury and safe_smart_accounts already test against (blob `b98a3089` in all four), and phase 41 fakes exactly that client surface.
- **D-02: A creation slot is per (site, group, network), not per (site, group).** Chief's note 11-24 (BUILD-GUIDANCE §4 (d), architecture `325fcb9c`): one slot per group blocks practice→real on the same site; "design ... so a group can later have a fund per network". The slot key and the per-site/per-actor quotas carry `chainId`; `GET /creations/:groupUuid` takes an optional `?chainId=`; without it the relayer answers for the one network marked `fundCreation` (today Sepolia) and refuses with 400 `chain_id_required` if more than one is marked. Existing calls (gas_sponsor `fundCreation($groupUuid)`, phase 41's fakes) keep working unchanged. The DB change is a schema step inside the relayer's own `db.js` migration style (no Drupal update hook involved).
- **D-03: A slot's predicted address is fixed at claim and never recomputed** (BUILD-GUIDANCE §4 (b): "Never re-predict the address after money was sent to it"). A repeat of the same intent answers the stored address; any other intent for that slot is 409 `slot_taken`; nothing in this phase resets a slot. A test pins it.
- **D-04: An empty payer must stay retryable.** If the gas estimate fails because the fee wallet holds no test ETH, the answer is 502 `send_failed`/`payer_empty`/`broadcast:false` (retry), never 409 `simulation_failed` (which group_treasury records as HELD, final: `SponsoredFundCreation.php:553-557`). Proven with a zero-balance run on the anvil fork (`anvil_setBalance`) and a unit test of the error mapping. *Reason:* analyzer found `payer_empty` proven only with a stubbed send (`test/unit/safe-create.test.js:526`) while the estimate (`safeCreate.js:253`) runs first; a fresh practice site always starts with an empty fee wallet.

### Site enrolment
- **D-05: Site enrolment is a bearer-authenticated relayer route outside `/send/`** (e.g. `POST /site` and `GET /site`; the planner names it). Body: the site UUID (`strtolower(system.site uuid)`, what `SponsoredFundCreation.php:516` sends). The binding is stored in the relayer's sqlite (on `relayer-data`). **First claim wins and is permanent**: the same UUID again answers 200 (idempotent); any other UUID is 409 `site_mismatch`; no route rebinds, unbinds, enables or changes a limit. *Reason:* the policy file is read once at start in another container and the UUID exists only after install (lead notes); the binding is what gives `perSitePerDay` force (quotas count per site UUID, `creations.js:68-78`); outside `/send/` because `SelfHostedRelayer::failure()` treats a 5xx on `/send/` as an unknown outcome (`SelfHostedRelayer.php:579-605`).
- **D-06: No per-group enrolment.** Every group of the bound site qualifies (every kind of group, not only the everyone-group). The operator file may still list groups as an allow-list for an operator who wants one; with self-binding and no list, all groups of the bound site qualify. `group_not_enrolled` stays for the allow-list case. *Reason:* a bearer holder could enrol any UUID, so a site-driven group list is an audit list, not a bound (analyzer; 1111 plan KTD2 relied on operator curation). The real bounds on a compromised site: the permanent site binding, `perSitePerDay`, the money caps (`cap.js`), one slot per (site, group, network), `fundCreation` only on test networks. README and threat rows say so plainly; they never claim a bound that does not exist.
- **D-07: Creation switched on by what the image ships, not by compose.** The shipped `config/fund-creation.json` becomes `enabled: true` with `siteUuid: ""` meaning "the site binds itself"; an operator-set `siteUuid` still wins (self-binding must then match it). A guard test fails if any `networks.json` entry with `fundCreation: true` is not flagged `testnet: true` (H1, F16). This reverses `creations.js:29`, mutation M153, `creation-policy.test.js:22-26`, README `:463-466` and 1111 plan KTD2/U5; each is updated with the reason. Rollback stays `"enabled": false` plus restart. *Reason:* phase 42 owns `docker-compose.yaml`; the only network that qualifies is a practice one. Recorded as an assumption for the owner: default-on creation for self-hosters on the practice network.
- **D-08: A binding outlives a reinstall that keeps the relayer volume** → `site_mismatch` for ever on that relayer. Accepted and documented: a fresh deploy deletes the volumes (CLAUDE.md "deploy fresh"); the site shows the plain retryable C11 text (`SponsoredFundCreation.php:684-688`), the rest of the site works; the readiness and the drush step say "the fee service is set up for another site". A host-only reset is a todo.

### Drupal side
- **D-09: The client method goes on a new interface, not `GasSponsorInterface`.** gas_sponsor gets `SiteEnrolmentInterface` (planner names it) implemented by `SelfHostedRelayer` (final; private `request()`), its own service alias, and a fixture implementation in `gas_sponsor_fixture`. No existing method of `GasSponsorInterface` changes. *Reason:* a new interface method fatals `FixtureSponsor`, group_treasury's `FakeFundSponsor`, safe_governance's `UnknownOutcomeSponsor`, the anonymous class in safe_smart_accounts' `SponsoredExecuteTest` and phase 41's `StatusFundSponsor`.
- **D-10: `fund-creation-contract.json` stays byte-identical.** Enrolment shapes go in a new fixture shared by the relayer and gas_sponsor only (same "change it in both" rule, a test compares blob hashes or content).
- **D-11: Who enrols: `localnodes_web3`, idempotent and soft.** A service that enrols the site (drush command, planner names it, e.g. `localnodes-web3:enrol`) and a catch-up in `localnodes_web3_cron()` (cron runs every minute) until the relayer answers bound-to-us. The entrypoint calls the drush step non-fatally on every start with web3 on (fresh, resume and redeploy), after the existing `localnodes-web3:check` block, never gating install or ready. An old image (404 with no reason), an unreachable relayer, a missing token, and `site_mismatch` each log one plain line and leave the site working (BUILD-GUIDANCE §5: features "never error"). No token, key or UUID beyond the site's own is printed (GAS-01).
- **D-12: Phase 41's interface is untouched.** Phase 41 depends on `createFund()`, `fundCreation()`, `status()` and on `creation_disabled` / `group_not_enrolled` / `site_mismatch` being 403 before any claim → `SponsorRefusedException` → NOT_SENT, retry TRUE. This phase keeps all of that, so its fakes swap for the real relayer with no change.

### Rehearsal and live run
- **D-13: Local rehearsal on DDEV with the anvil fork** (`scripts/ddev-relayer.sh` builds `repos/gas-sponsor-relayer`, signs only with anvil's public dev account 9; `tests/e2e/fork/fork.sh` local mode). It proves: enrolment binds, a second UUID is refused, a creation goes through to confirmed and `GET /creations` reads it per network, an empty payer is retryable (D-04), the old-image 404 is soft. The driver is a small rehearsal script calling the site's own services (and `require_sponsored_deployment` set in the DDEV site only, never shipped) because nothing on main calls `createFund()` yet (phase 41 unmerged). It is reported as a fork rehearsal, never as the live run. One test site for the lane; load and memory rule before starting it.
- **D-14: The live Sepolia run stops at the first owner item** and becomes the owner list, unless every step needs nothing placed. Expected list: merge the relayer lane branch to its GitHub main so the image workflow publishes; bump the digest in `docker-compose.yaml` (phase 42's file); push gas_sponsor 1.0.x and move `composer.lock` off `eae1283`; provision a practice site; fund its fee wallet with practice ETH (`fund-practice-relayer.yml`, after the todo `2026-11-24-relayer-funding-review-lows.md`); then run the set-up step once phase 41 has merged.

### Threat rows (ids TM-280..TM-289, in the plans' threat tables)
TM-280 self-binding replaces operator-curated groups (EoP; mitigated by binding, quotas, caps, testnet-only); TM-281 rebind resets the site quota (Tampering; no rebind route, test); TM-282 binding outlives reinstall (DoS; accepted, documented, soft); TM-283 shipped enabled meets a future mainnet `fundCreation` entry (EoP; guard test); TM-284 enrol answer read as a send outcome (Tampering; route outside `/send/`); TM-285 old image's 404 blocks install or ready (DoS; non-fatal step, test); TM-286 token or key in drush/log output (Info; output sweep test); TM-287 empty payer becomes HELD (DoS; D-04); TM-288 `actor.uuid` is site-asserted (Spoofing; accepted, per-actor quota bounds an honest site only); TM-289 key or token in rehearsal/live-run evidence (Info; evidence sweep).

### Decisions after research (lead, 2026-11-24; reasons from 45-RESEARCH.md)
- **D-15 (D-04 widened): an empty payer is a three-layer fix.** On local anvil the estimate from a zero-balance sender succeeds and the broadcast is refused with -32003, which `queue.js:93-99` does not treat as a refusal, so the route answers 202 with a hash never sent and an open reservation (a real bug in our money path). Fix all three: a balance read before `cap.reserve` (refuse `payer_empty`, nothing reserved); insufficient-funds in the estimate catch maps to `payer_empty`; `broadcastOutcome` treats -32003 as not sent. The last touches every send kind, so it gets its own tests and mutation ids. Real Sepolia node behaviour stays `[ASSUMED]` until the live run.
- **D-16 (D-03 made true): the slot lookup runs before the prediction check.** Today `safeCreate.js:204` checks the prediction before the slot lookup at `:216`, so a repeat after a networks.json or factory-code change gets 400 instead of the stored address. Reorder; tests count the prediction calls on a repeat (zero).
- **D-17 (D-02 mechanics): the `creations` table is rebuilt with chain in its key, and `creation_attempts.chain_id` is backfilled,** inside the relayer's own start-up schema step; an old DB opens and keeps its rows. Retire M153; affected mutants M124-M163, M3/M4 re-run; new ids from M168.
- **D-18: the frozen contract stays byte-identical.** Its `rules.slot` wording ("one per site and Group") is left as is; the per-network rule lives in the new enrolment fixture and the README, which say they supersede that line.
- **D-19: enrolment never touches the readiness check.** `localnodes-web3:check` (which gates ready on sign-up sites) is unchanged; the drush enrol step prints its own plain line, including the D-08 "set up for another site" case.
- **D-20: an operator `siteUuid` always wins over a stored binding.** If the operator file names a site, that is the binding (a different stored self-binding is ignored and reported); this is also the host-only recovery for D-08 (edit the file, restart). Still no route rebinds.
- **D-21: `groups` semantics.** Empty list = every group of the bound site; a non-empty list = an operator allow-list (`group_not_enrolled` for others). No deployed operator file depends on the old meaning (the route was never merged).
- **D-22: one-off image pulls are allowed for the rehearsal.** Pulling the pinned public foundry image and the relayer's base image by digest is a tool fetch like `npm ci` (no account, nothing of ours sent). A tracked `LN_FORK_IMAGE` override may point fork.sh at a local image instead; `test/helpers/fork.js` gets the one-line relaxation so the safe-create fork test runs keyless against a local, non-forking anvil.
- **D-23: entrypoint helper `web3_enrol`, non-fatal, outside the sign-up-only gates;** the entrypoint test stub gets an explicit arm for the new drush command (the stub exits 0 for unknown commands, which would hide a missing call).
- **D-24 (chief, 11-24, checked by the lead): a fund the relayer created is registered for sponsored sends once its creation is confirmed.** Checked: `POST /send/safe-exec` answers 403 `safe_not_registered` for a Safe not in the relayer's groups (`src/sends/safeExec.js:79`; its unit tests pass), and on the site only `safe_governance` `SetupRunner.php:270` calls `registerGroup`, so a fund without voting (the Community Safe included) has no sponsored send, not even to add a second approver. Fix in the relayer: a Safe whose creation slot for the bound site is confirmed (receipt success, address = the stored predicted address) counts as registered on that chain for `safe-exec` and the allowlist, with no name (space); naming it later still needs the owners' signed registration (`POST /groups`) as today. Reason: the bearer-holding site asked for that Safe with those owners and every send still needs the owners' own signatures in `execTransaction`; spend stays bounded by the caps. Additive edits only in shared tables (phase 40). Proven by unit tests and in the rehearsal by one sponsored send from an approver-only fund.
- **D-25: the final code reads are the lead's step, not a plan task.** After the last plan, the lead runs the read of relayer `main..final`, gas_sponsor `1.0.x..final` and fresh3 `ccde4991..final` (chief 11-24: Codex alone while the Gemini reviewer is out of quota, "Codex only, Gemini pass owed"), one fix round, then the area suites on the same refs. No plan hands off to merge or publication.
- **D-26 (chief, 11-24): the site's "will the fee service cover a send from this fund" answer is `SponsorStatus::coversSafe(chainId, safe)`,** TRUE for a registered group or a confirmed created fund of the bound site; `GET /status` gains an additive `createdFunds` key and `groups` is unchanged; phase 39 swaps PaymentView's `groups()` read for `coversSafe()`; PaymentView's own-wallet branch and text are phase 39's; D-24 is complete only with this. Plan 45-11 builds it (relayer key, gas_sponsor parse and method, a stored-read test in localnodes_web3). A created fund reads as covered from the first status refresh after its creation confirms (cron, every minute, or a Network Fee Account page visit): an accepted lag.

### Listing a fund with the fee account (owner's Rule A and plan C, 11-24; planned as 45-12 to 45-15)
D-27, D-28 and D-31 carry out the owner's goal. D-29 is the planner's decision under the discretion the brief gave for created funds. D-30 is the planner's proposal and awaits the owner, because it leaves goal item (c) unplanned (see D-30).
- **D-27: a fund the fee service did not create gets known one way, by a listing its approvers sign.** The approvers sign `SponsorListing {relayer, chainId, safe, community, site}` once, under the relayer's EIP-712 domain (`gas-sponsor-relayer`, version 1, chainId). The fund wraps it as a SafeMessage, and the relayer checks it with `isValidSignature` on the fund itself, as `POST /groups` does.
  - Route: `POST /funds`, bearer, outside `/send/`. The body is exactly `{chainId, safe, siteUuid, signature}`.
  - Storage: a new table `listed_funds`, keyed by (site, network, fund, fee account, community), holding the whole signed binding: the fee account's address, the community, the digest and the signature the fund accepted, so a stored listing can be checked again. The first listing answers 201 and a repeat 200. No route removes or changes a listing. *(Restated after the Codex plan read, finding 1: the key was (site, network, fund) and kept neither the fee account nor the signature.)*
  - Effect: a listed fund of the bound site counts for `POST /send/safe-exec` (registration check and allow-list) exactly as a created fund does (the D-24 shape), but only while the relayer's address and community are the ones the listing names; after a key or community change the approvers list again. `GET /status` gains a last key `listedFunds: [{chainId, safe}]`, from the same function. `SponsorStatus::coversSafe(int $chain_id, string $safe): bool` keeps its signature, so phase 39's call is unchanged, and also walks `listedFunds`.
  - Withdrawal (lead decision 4: only the operator withdraws; restated after the Codex plan read, finding 2): the operator runs `node src/withdrawListing.js <chainId> <safe>` on the relayer's host. It is a command in the image, never a route, because the site holds the relayer's only token. It writes the fund into a table `withdrawn_funds` (per network and fund) that nothing removes. From then on no listing of the fund counts, and `POST /funds` refuses every listing of it, the old signed one replayed included, with 403 `listing_withdrawn` before any chain read. Approvers cannot withdraw: accepted for the practice network, a todo before launch.
  - A listed fund is never put in `groups`. Naming, the watcher, `/send/ens` and the Network Fee Account page's group list read `groups` by space. No space is needed to be listed.
  - Requirement P45-SC9.
  - *Reason:* owner plan C (11-24). By the lead's reading (`~/Code/localnodes/lead-handoff/FEE-ACCOUNT-LISTING-WHY-1124.md`), none of the fee account's checks needs voting set-up, only the approvers' proof. A primary type of its own means a listing signature cannot be replayed as a named registration, nor a registration as a listing.
- **D-28: bound site and practice network only.** These refusals come before any chain read:
  - 403 `site_not_bound` when the relayer has no bound site;
  - 403 `site_mismatch` when `siteUuid` is not `boundSite(policy, db)`;
  - 403 `unknown_chain` for a network that is not configured;
  - 403 `network_not_supported` for a network not flagged `testnet`, or not sponsored;
  - 403 `listing_withdrawn` for a fund the operator withdrew (D-27).

  Listings are read for the bound site only, so after an operator override (D-20) another site's listings do not count. *Reason:* H1, F16 and D-07's gate. The listing is the site's act, like enrolment.
- **D-29 (planner's decision under the brief's discretion; the owner may reverse it): a fund the fee service created stays covered by its creation.** It is never asked for a listing signature; D-24 and D-26 are unchanged. *Reason, against abuse:*
  - The relayer itself wrote that fund's owners and threshold into it, at the bound site's request, so it knows the approvers without asking the chain.
  - A signature would add no bound against the one actor who could misuse coverage: whoever holds the site's token names the owners, and could sign with them.
  - Every send still needs the approvers' own signatures and stays under the spend caps.
  - Requiring a signature would undo D-24 and D-26, which phases 39 and 41 build on. It would also add a step before a new Community Safe can add its second approver.

  This departs from the literal "every path" of plan C and is an open question for the owner. Reversing it is a later plan: drop the created-fund term in safe-exec and status, and phase 41 adds the sign-once step. A created fund that the stored status does not yet show as covered may still be listed, through the same card step.
- **D-30 (planner's proposal, awaiting the owner): voting set-up is unchanged in phase 45; goal item (c) is not planned.** `POST /groups` and safe_governance's `SetupRunner` stay as they are. The named registration is the same proof, the approvers' signature checked by the fund, plus the voting page name. For a fund not yet listed it still makes the fund covered; for a listed fund it only adds the name. It is no longer the only door, and safe_governance is not changed in phase 45. *Reason:* naming needs the space-signed registration anyway, because `/send/ens` reads `groups`. Making `POST /groups` require a prior listing would not be additive on phase 40's route, and would put a new gate before voting. If the owner wants a literal single door, that is an open question.
  - *Goal item (c), not planned:* the brief asks that voting set-up call the same listing instead of being the only door. That is a site-side change in safe_governance (its set-up collects the listing confirmation too and calls `listFund()` before `registerGroup()`), and needs no relayer change. It is not planned here because this lane's test runner (`45-run-test.sh`) refuses safe_governance's path, so no plan in this lane could prove it. A later plan, in a lane that can run safe_governance's suite, can add it on top of 45-13's client.
- **D-31: the site's step (group_treasury).** On a group fund's card the notice appears only when all of these hold: the fund is active, it is on a network flagged testnet, safe_smart_accounts' sponsored sends are on, and gas_sponsor's stored status says the fund is not covered.
  - **What the card says:** in plain words, that the community cannot cover this fund's payments yet, and that the people who approve payments can make it possible by confirming once, at no cost and with no money moved.
  - **Who sees what:** a current approver who has not confirmed sees a Confirm button. Everyone else sees the count only.
  - **Checking and storing:** each confirmation is checked with safe_smart_accounts' `SignatureVerifier::verifySafeMessage()` before it is stored. It is kept in the key-value store, so there is no schema change and no update hook.
  - **Sending:** when as many current owners as the fund's threshold have confirmed, the site sends the listing with the signatures sorted by owner. It then stores a fresh status read and refreshes the card.
  - **When it fails:** a changed message (relayer address, community name or site) or a listing refused for its signature (`listing_signature_invalid`) clears the stored confirmations, and the approvers confirm again. A refusal about the site or network (`site_not_bound`, `site_mismatch`, `unknown_chain`, `network_not_supported`, or `not_found` from an older fee service) and an unreachable fee service keep them; the site logs the reason for the operator, and cron sends again (Rule A: the site's own act waits and retries). A fund the operator withdrew (`listing_withdrawn`) keeps them as stopped: cron never sends it again, and the card says in plain words that the people who run the site have turned off cover for this fund, with no button. Confirmations are kept only from the fund's current owners, read from the chain when the listing is sent.
  - **Cron (restated after the Codex plan read, findings 7 and 8):** cron looks at every row that is not stopped, waiting or due, at most five per run, least recently checked first. Each row it looks at moves to the back before its chain read, so a fund whose chain cannot be read never holds back the others, and confirmations that a lowered threshold now completes are sent without anyone confirming again.
  - **Scope:** group funds only, however they were set up: own wallet, linked, or created and not shown as covered. Personal accounts are untouched.
  - **Rule A and F7:** no member is offered or told to pay. The payment page (PaymentView, phase 39) keeps F7's organiser choice.

  *Reason:* owner Rule A and plan C. Confirming costs nothing, so the card needs no offer to pay.
- **D-32: plans and ids.**
  - Plans: 45-12 relayer; 45-13 gas_sponsor; 45-14 group_treasury service and routes; 45-15 group_treasury card and the approver's confirmation in the browser. The split keeps each task's file count and each executor's context in budget.
  - Reviews: both reviewers (Codex and Gemini) read all four plans before any code (chief, 11-24). Not a merge condition for phase 39.
  - Order: 45-12 runs after the 45-07 rehearsal (both use the local anvil on 127.0.0.1:18545 and the relayer clone), so the plans are waves 8 to 11. Whether the rehearsal should move after them, to include a listing, is an open question.
  - Ids: TM-280..TM-289 are all taken by this phase's threat rows, so the plans' threat tables continue from T-45-30 and the chief allocates TM ids if wanted. Mutation ids M212-M222 belong to 45-12 (M220-M222 added by the Codex fix round for the fee-account binding and the withdrawal).

### Voting set-up uses the same listing (chief's ruling on D-30, 11-24; planned as 45-16)
- **D-33 (chief, 11-24): goal item (c) is in phase 45.** Voting set-up uses the same approver-signed listing as every other fund (D-27), instead of being the only door. Its naming, the space registration through `POST /groups` that `/send/ens` needs, stays a separate step and is never needed for the fee account to cover the fund. Phase 39's `coversSafe()` call is unchanged.
  - This supersedes only D-30's "safe_governance is not changed in phase 45" and "goal item (c) is not planned". The rest of D-30 stands: `POST /groups`, `registration.js` and the relayer are unchanged (45-12's gates still hold), and a registration still covers a fund as it does today.
  - The lane runner `45-run-test.sh` is widened to take `html/modules/contrib/safe_governance`, so a plan in this lane can prove the change (D-30's reason for not planning it).
- **D-34 (planner's decision under D-33): the approval round reuses group_treasury's fee-cover step (45-14); safe_governance holds no second copy of it.**
  - **What the round offers.** `SetupSignatureController::messages()` (safe_governance_group, which already depends on group_treasury) adds a sibling key `listing` next to `messages`. It is `{payload, url}` only when all of these hold:
    - `group_treasury.fee_listing`'s `needed()` gives a listing for the group's fund;
    - the caller holds `sign group_treasury transactions` in the group;
    - the caller's linked address has not already confirmed that listing;
    - the fund's listing is not stopped by the operator.

    `payload` is that listing's `safeMessage()`, and `url` is route `group_treasury.fee_cover`. Otherwise `listing` is NULL and the answer is exactly today's. `confirmations` counts the listing when it is offered.
  - **How the browser handles it.** `setup-approve.js` asks for the listing confirmation first, then the three voting confirmations, and gets every signature before posting anything.
    - An approver who declines the listing prompt skips only the listing. The three voting prompts follow, and nothing is posted to the listing's URL.
    - Declining a voting prompt still posts nothing, as today.
    - The listing is posted first, to its own URL. Whatever its answer, the three voting approvals are posted after it.
  - **What does not change.** `SetupApprovals` (`KINDS`, `count()`, the record fields), `SetupRunner` and their tests stay as they are. The runner's approving step still calls `registerGroup()`, and that call is now only the naming step.
  - **Why it never blocks voting.** The listing is not a voting approval, and a voting approval does not need the listing. So an unbound site, an older fee service, a refused listing or a caller without the permission leaves voting set-up exactly as today, and the fund's card (45-15) stays the way in.
  - **Shared with the card.** D-29 holds: `needed()` is NULL for a fund that is already covered, whether created, listed or registered. Confirmations from the card and from the approval round go into the one store `group_treasury.fee_cover` and add up. Failures follow D-31 (`later` is sent again by cron; a refused listing is confirmed again).
  - *Reason:*
    - One listing step, not two copies of money-adjacent code.
    - Leaving `KINDS` unchanged keeps the runner, its tests and phase 39's `FundVoting`, which reads `setup_tx.safe_transaction`, untouched.
    - The runner-native way would touch about ten safe_governance files and need somewhere to store a fourth signature.
  - *Open for the chief:* D-30's sketch had the runner call `listFund()` itself, before `registerGroup()`. Here the listing goes out from the approval round, which runs before the runner's queued step for the same approvals. The runner does not call `listFund()`.

### A send the fee account cannot pay (laptop lead, 11-24; planned as 45-17)
- **D-35 (laptop lead, 11-24, binding).** In the lead's words: "An empty fee account on a send is the owner's own example and must come back as a definite 'will not pay', read before anything is reserved, with the 'a little left but not enough' case included; additive; test first. Phase 39's required case rests on the three definite answers and treats everything else as could-not-check (wait and retry, no offer); phase 39 does not merge before 45-17 is in." The two points for the plan:
  - The "enough" test uses the fee service's own estimate for that send, with the margin the create path uses: cost = (estimate × 12 / 10) × maxFeePerGas, the same amount the spend cap reserves. A balance of exactly the cost sends.
  - When the estimate itself cannot be had, the answer is could-not-check, never "empty". That covers an estimate that fails in transport, fees that cannot be read, a balance that cannot be read after a failed estimate, and a second estimate that fails for anything but a revert.
  - The answer carries nothing a member should not see: no balance figure, only that the community's fee account cannot cover this now.

  What it means in the relayer:
  - `POST /send/safe-exec` answers `502 {"error": "send_failed", "reason": "payer_empty", "broadcast": false}`, exactly those three keys. It is the same body as the frozen fund-creation contract's `notSentEmptyPayer`, which is read and never edited (D-10, D-18).
  - It is answered when the fee account's balance is below the send's cost, read before `cap.reserve`, so nothing is reserved or queued. Only a read-only simulation is made first, so a send that would fail is never told this (fix round, D-37).
  - It is also answered when the node refuses the broadcast for lack of funds (code -32003, or -32000 with the node's insufficient-funds refusal). The queue has then already deleted its row, and the route gives the reservation back.
  - A request whose send is already in the queue (the same chain, Safe and Safe nonce) is never told `payer_empty`. It keeps today's answers.
  - It is a new reason value on safe-exec; nothing is renamed. Every other answer keeps its body.
- **D-36 (planner, under D-35: how the site tells it apart).** gas_sponsor adds `SponsorFeeAccountEmptyException`, a `final` subclass of `SponsorUnavailableException`, so every existing catch still holds. `SponsorUnavailableException` loses its `final` keyword to allow this. Nothing else about it changes.
  - **When it is thrown.** `SelfHostedRelayer::failure()` throws it only for path `/send/safe-exec`, status 502, `broadcast` exactly `false` and reason `payer_empty`.
  - **What it carries.** Its constructor takes no argument: a fixed log message and reason `payer_empty`. It has no other property or method, so it cannot carry a figure.
  - **`createFund()` is unchanged.** Its `payer_empty` stays `SponsorUnavailableException`, read through `getReason()`. The frozen contract test pins the exact class (D-10, D-12).
  - **Phase 39's contract.** `SponsorCapReachedException` means the limit is reached. `SponsorNotConfiguredException` with `getReason()` `chain_not_sponsored` means the network is not paid for. `SponsorFeeAccountEmptyException` means the fee account cannot pay. Anything else is could-not-check. A caller catches the new class before `SponsorUnavailableException`.
  - **Test double.** `gas_sponsor_fixture` gains two send scenarios, so phase 39 can test all three definite answers on a send without a relayer:
    - `send_fee_account_empty`: `sponsorSafeExecution()` throws `SponsorFeeAccountEmptyException`.
    - `send_not_sponsored`: it throws `SponsorNotConfiguredException` with reason `chain_not_sponsored`.
    - The existing `cap_day` already gives the cap.
    - Both new scenarios are recorded like every other send. Every other scenario keeps its behaviour.
  - *Reason:* the laptop lead preferred an additive subclass. A reason string alone would leave every caller comparing text.
- **D-37 (planner, under D-35: how the send path decides).** A new relayer module `src/feeAccount.js` holds the send path's verdict.
  - **What it holds.** The cost with its margin, the balance read, the verdict after a failed estimate (the account-less re-estimate, as `safeCreate.js` does), and the broadcast funds-refusal check.
  - **How it classifies errors.** By error type and code, never by words, as todo `2026-11-24-relayer-estimate-error-classification.md` asks:
    - A transport failure is one of viem's transport errors (`HttpRequestError`, `TimeoutError`, `SocketClosedError`, `WebSocketRequestError`), a socket error code anywhere in the cause chain, or an RPC limit or unavailable code.
    - A revert is viem's `ExecutionRevertedError` or `ContractFunctionRevertedError`, or RPC code 3, with no transport failure in the chain.
    - Revert reasons and message text are never read. The one exception is the broadcast refusal: under code -32000 or -32003, the leading text of the node's own refusal is read exactly as `queue.js` already reads it, because geth's -32000 carries several refusals.
  - **So the send path is not born with the todo's defect.** A revert whose reason holds a transport word stays a revert (409). A socket failure wrapped in a revert-typed error is could-not-check (502).
  - **The verdict, in order.** Lead after the restart, 11-25, from the code at relayer 7129a7f. Revised in the one fix round after Codex's plan read: `.chief-reviews/p45-plan17-read-codex.md`, findings 1 to 4.
    - **What may give `payer_empty`.** Exactly three sources, and nothing else:
      - **(a) The send itself would succeed.** A read-only simulation shows it: an `eth_call` of the exact `execTransaction`, from the fee account, with no fee fields, decodes to `true`. A Safe with `safeTxGas` ≠ 0 can return `false` without reverting, so a good estimate alone is not proof. A node does not check the sender's balance for an `eth_call` without fee fields.
      - **(b) The fee account cannot pay the cost.** Its balance is readable and below the cost.
      - **(c) No send of the request is live in the queue.** `db.findDuplicate(chainId, dedupeKey)` is read just before the answer is returned, with no `await` in between.
      - The broadcast refusal (point 3 below) is the third source.
      - A request whose send is already live gets the queue's own answer: `202 {hash, status: "pending", duplicate: true}`, with the live row's hash and nothing reserved.
    - **What may give `409 simulation_failed`.** Only an affirmative execution failure: a typed revert (viem `ExecutionRevertedError` or `ContractFunctionRevertedError`, or RPC code 3, with no transport failure in the chain), or a simulation that decodes `false`. Everything else that cannot be settled is `502 {error: "send_failed", reason: "fee_estimate_failed", broadcast: false}`: could-not-check, wait and retry.
    1. **After a good estimate.**
       - The fees are read once. Cost = (estimate × 12 / 10) × maxFeePerGas: the same figure `cap.reserve` receives, from the same fee read.
       - The balance is read before `cap.reserve`.
       - **Balance readable and below the cost.** Simulate as in (a):
         - `true` with no live duplicate: `payer_empty`. Nothing is reserved or queued.
         - A typed revert or `false`: `409`.
         - Anything else: `502 fee_estimate_failed`.
       - **Balance unreadable.** Go on exactly as today: reserve, simulate, queue. The broadcast refusal (3) is the backstop. The stub's `unreachable` option depends on this.
    2. **After a failed estimate made as the fee account.**
       - **A transport failure anywhere in the chain:** `502 fee_estimate_failed`, with no second estimate.
       - **Anything else:** the estimate again, with no account:
         - A typed revert: `409`. The call fails without the fee account too.
         - Any other failure, an unrecognised error included: `502`.
         - **It answers.** Read the fees and the balance:
           - Either one unreadable: `502`.
           - Balance below (plain × 12 / 10) × maxFeePerGas: simulate as in (a), and decide exactly as in point 1.
           - Balance covers that cost: the first failure is unexplained by money. If the first error is a typed revert, `409`. Otherwise `502`. A funded balance never turns an unknown error into a revert.
    3. **The broadcast.**
       - **Refused for lack of funds** (RpcRequestError code -32003, or -32000, with the node's details starting `insufficient funds for gas * price + value`, anywhere in the chain): `payer_empty`, and the reservation is given back.
       - **The check lives in one place.** `queue.js` exports `fundsRefusal(e)`, and `broadcastOutcome` uses it too, so there is no second copy of the pattern.
       - **Two mutation records move with it.** M184 ("a -32003 insufficient-funds answer stays uncertain") and M185 ("any -32003 answer counts as a refusal") keep their ids and rules, with new `find` strings on the moved code.
    4. **The existing simulation after the reservation** (Codex finding 4).
       - A typed revert or `false` stays `409`.
       - A transport failure or an unrecognised error now releases the reservation and answers `502 {error: "send_failed", reason: "simulation_unavailable", broadcast: false}`.
       - The existing test `safe-exec: a failed simulation answers 409` builds its revert as a plain `Error`. It is changed to viem's `ExecutionRevertedError`: a named test edit, not a weakened one.
  - **Not copied from `safeCreate.js`.**
    - That file has two shortcuts in its failed-estimate branch: a word match (`INSUFFICIENT_ESTIMATE`) and "balance exactly 0 is empty". Neither is used on the send path.
    - A send that reverts on its own while the account is empty would otherwise read as cannot-pay, and phase 39 would then offer the person a fee for a send that fails.
    - An empty account is still found: the account-less estimate answers, 0 is below any cost, and the simulation says the send would succeed.
  - **Answers that change, each named and tested.** Every other answer of the route keeps its status and body.
    - A first estimate that fails in transport moves from `409 simulation_failed` to `502 fee_estimate_failed`.
    - An unrecognised estimate error, and an unexplained first failure with a funded balance, move the same way.
    - A simulation that fails in transport or unrecognisably moves from `409 simulation_failed` to `502 simulation_unavailable`.
    - All of these are could-not-check: wait and retry. The site already reads a broadcast-false 502 as `SponsorUnavailableException`, retryable, with no hold and no offer.
  - **What 45-17 leaves alone.**
    - `safeCreate.js` is unchanged. The chief closed that round with "todos, no code change", and switching it would move the finds of M227 and M228.
    - Adopting `feeAccount.js` in `safeCreate.js` would close the todo for creation too. That is an open question for the chief.
  - **Why the account-less estimate is sound for a send.** In Safe 1.4.1 `execTransaction` reads `msg.sender` only for a pre-approved-hash signature (v = 1, GS025) and in a guard's `checkTransaction`. Refunds are forced to zero.
    - In either case the account-less estimate fails as a revert, and the answer is today's 409.
    - A guard that refuses only the relayer now fails the simulation from the fee account, so the answer is `409`, not `payer_empty`. The residual planned as TM-328 is closed by the fix round. TM-328 now names the remaining race: the balance changes between the read and the answer.
- **D-38 (planner, under D-35: which sponsored sends are in scope).**
  - **In scope.** `POST /send/safe-exec` is the payment page's send: phase 39's `SafeTransactionController` → `sponsorSafeExecution()`.
  - **Excluded, with reasons.**
    - **`sends/pipeline.js`.** It carries the Reality steps (add, answer, execute), the bond reclaim and the watcher. Its estimate failures stay `409 simulation_failed`, and `reclaim.js` reads `claim:simulation_failed`.
    - **`sends/ens.js`.** Its step codes feed `nameJobStarted()`.
    - **`sends/reality.js`, except its execute (D-39).** It answers through the pipeline. Its add and answer sends are run by safe_governance's `ExecutionPipeline` with nobody asked to confirm anything. That makes them the site's own acts, which under Rule A wait and retry with no one to offer anything to.
  - **What those paths already have.** `queue.js` deletes their row on a -32003 refusal (D-15), and the pipeline gives the reservation back. Their answers do not change.
  - **When this would change.** If a person-facing step ever runs through the pipeline, it needs the same verdict. The laptop lead answered this for the execute on 11-25: see D-39.
  - **Threat rows.** TM-320 to TM-329 are in 45-17's threat table.
- **D-39 (laptop lead, 11-25, binding: the voted path's execute exposes it too).** In the lead's words: "the definite cannot-pay answer reaches the voted path's execute call too (45-17 only exposes it), and phase 44's re-cut carries the required case: on the decision page, when the fee account definitely cannot cover carrying out a passed payment, an organiser of the group is offered 'Cover the fee yourself' (the Reality module's execute is open to any caller, so no new permission is needed on chain; ordinary members are not asked, they see that it is waiting and who can carry it out). Could-not-check stays wait and retry with the plain sentence."
  - **What it means in the relayer.**
    - `POST /send/reality/execute` gives the same `502 {"error": "send_failed", "reason": "payer_empty", "broadcast": false}`, under the same three conditions as safe-exec (D-37's "What may give `payer_empty`").
    - The simulation of (a) is an `eth_call` of the module's `executeProposalWithIndex` from the fee account. It "succeeds" when it returns without a revert: the module reverts when the Safe's call fails, so there is no return value to decode.
    - The cost includes the call's `value`, as the pipeline's reservation does. It is 0 for an execute.
  - **How the pipeline carries it.**
    - `pipeline.send()` takes a new option `feeVerdict` (default `false`), and only `reality.execute` passes `true`.
    - With it off, the pipeline is byte for byte today's for add, answer, the bond reclaim and every other caller. `reclaim.js`'s `claim:simulation_failed` and every existing pipeline test are unchanged.
    - With it on, the pipeline follows D-37 points 1 to 3, through the same `feeAccount.js` functions. The duplicate re-read uses the pipeline's own dedupe key (`reality-execute:<chain>:<questionId>:<txIndex>`), and a live row answers `{ ok: true, hash, duplicate: true }` as the queue would.
    - The pipeline has no simulation after the reservation, so D-37 point 4 has nothing to change here.
  - **Answers that change on the execute only, named.** A transport, unrecognised or unexplained estimate failure moves from `409 simulation_failed` to `502 fee_estimate_failed`. The site today treats both alike: `ExecutionPipeline::advance()` stops with `DETAIL_UNKNOWN` for a `SponsorConflictException` and for a `SponsorUnavailableException`, since neither has its own catch. So nothing a person sees changes until phase 44 adds its catch.
  - **What it means on the site.**
    - `SelfHostedRelayer::failure()` throws `SponsorFeeAccountEmptyException` for the paths `/send/safe-exec` and `/send/reality/execute` only.
    - The fixture gains `execute_fee_account_empty`: `execute()` is recorded, then throws it.
    - safe_governance is not touched. The offer is phase 44's: a catch of `SponsorFeeAccountEmptyException` before the `\Throwable` catch of `ExecutionPipeline::advance()`, and the decision page's state "screen 7b" for the organiser who may carry it out.
  - **Adopting `feeAccount.js` in fund creation** stays a todo (laptop lead 11-25): `.planning/todos/pending/2026-11-25-fund-creation-fee-account-check.md`.
  - **Build order (laptop lead 11-25).** 45-17 builds before 45-12, and not before Gemini's plan read.

### Claude's Discretion
Route and interface names; relayer migration mechanics; whether the cron catch-up stops after a bound answer (state flag) or checks on a slow schedule; the rehearsal script's shape.

### Folded Todos
None. (The keyword matcher's hits were unrelated; the "enrolment" todos are about backups.)
</decisions>

<canonical_refs>
## Canonical References

**Downstream agents MUST read these before planning or implementing.**

- `.planning/workstreams/v4/phases/45-fee-wallet-service-site-enrolment-and-a-fund-creation-route/45-LEAD-NOTES.md` — orientation facts, quoted rulings, the chief's architecture note.
- `.planning/RULINGS-REGISTER.md` rows F1, F2, F7, F16, F32, H1, H3, H4, H6, H26, H30, H34, H37.
- `.planning/research/SPONSORED-FUND-CREATION-PLAN-1111.md` — the route's design (KTD2, U3, U5, C11-C23).
- Architecture guidance on hub main: `git -C ~/hub/fresh3.git show main:.planning/workstreams/architecture/BUILD-GUIDANCE-1124.md` §4 (b), (d) and §5.
- Relayer: `repos/gas-sponsor-relayer/` README ("Sponsored fund creation"), `src/server.js`, `src/creations.js`, `src/sends/safeCreate.js`, `src/db.js`, `src/auth.js`, `config/fund-creation.json`, `config/networks.json`, `test/unit/safe-create.test.js`, `test/unit/creation-policy.test.js`, `test/unit/auth.test.js`, `test/MUTATIONS.md`, `scripts/mutate.mjs`, `test/fork/safe-create.fork.test.js`.
- gas_sponsor: `repos/gas_sponsor/src/GasSponsorInterface.php`, `src/SelfHostedRelayer.php`, `src/Value/FundCreation.php`, `gas_sponsor.services.yml`, `tests/modules/gas_sponsor_fixture/`, `tests/fixtures/fund-creation-contract.json`.
- group_treasury 1.0.x `src/Service/SponsoredFundCreation.php` (`:411`, `:516`, `:546-557`, `:684-688`).
- Phase 41 (read-only, lane p41): `/home/dev/orca/workspaces/fresh3-orca/p41-community-safe/.planning/workstreams/v4/phases/41-community-safe-at-set-up-on-a-practice-network-f32/41-CONTEXT.md` D-04, D-07, D-08, D-12; 41-RESEARCH.md.
- Phase 42 (read-only, lane p42): `/home/dev/orca/workspaces/fresh3-orca/p42-fee-wallet/.planning/workstreams/v4/phases/42-fee-wallet-only-where-funds-are-on-t087/42-CONTEXT.md` (files it owns).
- Site: `html/modules/custom/localnodes_platform/modules/localnodes_web3/` (`src/Readiness`, `src/Drush/Commands`, `localnodes_web3.module` cron), `docker/entrypoint.sh` (web3_ready_check ~`:276-320`, `:451`, `:638`), `scripts/ddev-relayer.sh`, `.ddev/relayer/`, `tests/e2e/fork/fork.sh`.
</canonical_refs>

<code_context>
## Existing Code Insights

### Reusable Assets
- The whole fund-create route, its policy parser, slot table, quotas, mutation harness and fork test.
- `SelfHostedRelayer` request/failure handling; `gas_sponsor_fixture` scenarios via State.
- `localnodes_web3` readiness check and drush commands; cron hook already scheduled every minute.
- `scripts/ddev-relayer.sh` + `tests/e2e/fork/fork.sh` for a keyless local rehearsal.

### Established Patterns
- Relayer: frozen policy objects, exact-key JSON validation, every refusal a plain `reason`, mutation records for money-path code, README route table kept in step with `server.js`.
- Drupal: soft failure with plain messages; secrets never printed; tests red first; contract fixtures byte-identical across repos.

### Integration Points
- Relayer route table (`server.js:28-44`) and 401 list (`test/unit/auth.test.js:8`).
- `GET /creations` must read the bound site from the DB, not the policy (`server.js:216-222`).
- gas_sponsor service container (new alias), `localnodes_web3` services/cron/drush, entrypoint non-fatal line.
</code_context>

<specifics>
## Specific Ideas

- The chief's architecture note (slot per group and network; never re-predict) is binding for this phase.
- Plain words in anything a person reads; the site UUID, chain and fee-wallet facts only in logs and operator docs.
</specifics>

<deferred>
## Deferred Ideas

- Host-only reset of a binding or slot (D-08, and phase 41's D-12 reset).
- Real-network creation and who pays (ARCH-03).
- Coolify honouring `COMPOSE_PROFILES` (phase 42, unverified until a practice provision).
- An operator credential separate from the site's bearer (the relayer has one token today, `/ops/recheck` uses it too).

### Reviewed Todos (not folded)
- Keyword matches from `todo.match-phase 45` (anonymous fellowships, assistant actions, Base Sepolia naming, etc.): unrelated to the relayer route or enrolment.
- `2026-11-11-backup-launch-gate.md` ("Enrolment is a config file ... per site"): backup enrolment, not the fee service.
</deferred>
