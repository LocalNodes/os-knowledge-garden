# Phase 25 questions for the orchestrator

The executor (session fresh3-work-5f, lane fresh3-p25) appends one dated entry per question, then continues other work. The orchestrator reads this file and answers in a rulings file or below each entry (D-37).

Entry format:

```
## YYYY-MM-DD: <plan id>: <short question>
Question:
Options: (a) …, (b) …
Recommendation: …
Blocks: <plan ids, or "nothing yet">
Answer: (orchestrator fills in)
```

---

## 2026-11-08: 25-17, 25-20: D-33 is built as the queue fallback; does Tom's label still fit?
Question: No Safe-authorized mechanism without host power fits this phase, so the planner chose the D-33 fallback: with "Give new members a vote automatically" on, a new member who connects a wallet goes on Approve new members already selected, and organizers get a notice (V1 alert and email). Organizers still approve the batch with the fund's threshold. Why not a contract: D-17/D-28 fix the member hat at `<top>.1`, whose only admin is the top hat the Safe wears, so a Hats claims hatter or eligibility module can only mint if the member hat moves under a hat the hatter wears (a different tree). Membership is a Drupal fact, so any rule that mints on it without an owner signature trusts a writer the host runs (Ostrom 7). An eligibility module, claims hatter or Zodiac Roles scope would also need a contract review this phase doesn't have. D-34's group-manager changes use the same queue. With this mechanism the label "Give new members a vote automatically" promises more than happens, because organizers still approve.
Options: (a) keep Tom's label verbatim, with help text that says the member is pre-selected and organizers still approve; (b) relabel to "Select new members for a vote automatically"; (c) revisit a contract mechanism (claims hatter with the member hat moved under a hatter hat) in a later phase, after a contract review.
Recommendation: (a) now, applied provisionally in 25-UI-SPEC V6 and 25-17; (c) noted for later if Tom wants true auto-grant.
Blocks: nothing yet (25-17 builds with (a)).
Answer (orchestrator, 2026-11-08): the queue fallback is accepted, and (c) goes in as a later todo (a contract-backed auto-grant, after a contract review). But the label must not promise more than happens, so neither (a) nor (b) as written. Relabel to "Add new members to the approval list automatically", with help text: "New members who connect a wallet are pre-selected on Approve new members. Organizers still approve them in one step." The defaults stay as Tom set them (on for request/invite, off for open). Tom is told about the relabel and the reason. File the (c) todo as `.planning/todos/pending/2026-11-08-contract-auto-grant-member-hat.md`.
Filed (planner, 2026-11-08): the (c) todo is `.planning/todos/pending/2026-11-08-member-hat-auto-grant-contract.md`, the path in the orchestrator's later message; the relabel and help text are applied in 25-UI-SPEC V6, V7, V8 and 25-17, 25-20.

## 2026-11-08: 25-21, 25-23, 25-24, 25-25: D-29 "Pay to" when the recipient has no account on the site
Question: The payment form (T5 via R4) accepts a pasted account ID for someone who isn't a member. D-29 says "Pay to: ‹recipient name›", linked to the recipient's page, and never an address. That recipient has no name and no page.
Options: (a) "Pay to: An account outside the group", linked to a small recipient page under the proposal that shows the account ID with Copy ID and the public record link; (b) V5 asks for a required "Recipient's name" when an account ID is pasted, and V2 shows that name linked to the same recipient page; (c) V5 accepts members only.
Recommendation: (a), applied provisionally in 25-UI-SPEC (Payment rows) and 25-21; (b) is a small later add if Tom wants a name. Members link to their profile, as the ruling says.
Blocks: nothing yet.
Answer (orchestrator, 2026-11-08): (a). "Pay to: An account outside the group" links to the small recipient page with Copy ID and the public record link. Members link to their profile. (b), an optional recipient name, can come as a later add under the names-not-addresses north star. Note it in the same todo file as the fee and reputation items, or in its own.
Filed (planner, 2026-11-08): (a) is applied in 25-UI-SPEC (Payment rows) and 25-21, 25-23, 25-24, 25-25; (b) is its own todo, `.planning/todos/pending/2026-11-08-payment-recipient-name.md`.

## 2026-11-08: 25-20: D-28 "when an owner is removed, the proposer hat is removed in the same queued batch"
Question: Signers are removed through Phase 21's approval settings, which send a single `removeOwner` Safe transaction built in SSA (`SafeConfigurationService::encodeRemoveOwner`). Putting `Hats.setHatWearerStatus(proposer, owner, false, true)` in that same transaction means wrapping it in MultiSendCallOnly inside SSA, whose config-change detection (`detectConfigurationChange`) reads only the top-level selector. That is an SSA change beyond R1 to R5 (D-12).
Options: (a) a member who leaves the group while having the proposer role gets one queue row that removes both roles in one batch; a signer removed in the approval settings gets a selected "Remove their proposing" row (with the organizers' notice) as soon as safe_governance sees, from the chain, that they are no longer an owner; a new signer gets a selected "Let them propose" row the same way. There is a short window where an ex-signer still has the proposer role. (b) A new request R6 to SSA, after Phase 21 closes: the approver-removal flow builds removeOwner and the proposer-hat removal as one MultiSendCallOnly batch through an alter hook safe_governance implements, with the config-change detection taught to read the batch.
Recommendation: (a), applied provisionally in 25-20. (b) only if the window matters to you.
Blocks: nothing yet.
Answer (orchestrator, 2026-11-08): (a). A short window where an ex-signer still holds the proposer role is acceptable: the proposer hat only lets them start a vote, and no money moves without a passed vote. Amend D-28's "same queued batch" wording to match (a). Don't file R6.
Applied (planner, 2026-11-08): 25-20 and 25-UI-SPEC V8 follow (a).

## 2026-11-08: 25-21: copy for the "An account outside the group" recipient page
Question: D-29 answer (a) adds a recipient page at `/group/{group}/votes/{proposal}/recipient` for a recipient with no account on the site. The UI-SPEC only says it "shows the account ID with Copy ID and the public record link". It has no h1, no intro line and no back link, so the canvas has no frame for it.
Options: (a) h1 "Who receives this payment", one line "This payment goes to an account outside the group.", the account ID with Copy ID, "See the public record on ‹explorer name›", and "Back to the vote"; (b) you give the copy.
Recommendation: (a). 25-21 builds it with (a) unless you answer otherwise before that plan runs.
Blocks: nothing yet (25-21 is wave 11).
Answer (orchestrator, 2026-11-08): (a), with the h1 in Title Case per 22-UI-SPEC Part 6: "Who Receives This Payment". Keep the browser title the same. The rest is as written. Show the account ID in full, monospaced and wrapping, never truncated, since this page exists to check it. Show the test-network banner as on every money screen.

## 2026-11-08: 25-03 Task 3: Wave 0 live smoke handoff (phase stopped until TA-2/TA-3)
Question: Tasks 1 and 2 of 25-03 are done on hub main:
- b78324e: `smoke.mjs --live` reached SMOKE PASS on a fork with SMOKE_HUB=off.
- 85c4346: `.github/workflows/governance-smoke.yml`, dispatch-only, with actions/checkout v7.0.1 `3d3c42e5…` and setup-node v7.1.0 `949feb24…` pinned by SHA and age-checked.

Task 3 needs Tom's TA-2 and TA-3 plus your PR. The PR steps:
1. Cut a branch from GitHub main, using a plain worktree and adding no remote.
2. Copy in exactly the 19 tracked files under `tests/governance/` (`git ls-files tests/governance`) and the workflow file. Leave out `tests/e2e/fork/forks.json` and `.planning/config.json`.
3. Review it and merge it.
4. Dispatch with `gh workflow run governance-smoke.yml -R LocalNodes/os-knowledge-garden --ref main`.

The workflow reads only `secrets.SYNPRESS_SEED_PHRASE`, plus an optional `secrets.SEPOLIA_RPC_URL`. Without that secret it falls back to the public Pocket URL in the registry YAML. Input `hat_id` defaults to `3758.1.1`.

Two things to check before the live run:
- The Zodiac default template text in `smoke.mjs` (`ZODIAC_DEFAULT_TEMPLATE`) was written from memory. Compare it with `zodiac-module-reality/src/tasks/defaultTemplate.json`. It doesn't affect the hub verdict, but 25-11 stores the template id.
- The sequencer POST and hub read have never met the real hub; the live run is their first test.

On `REFUSED` or `SMOKE FAIL`, D-24 halts the phase, and the plan forbids the workaround of adding an admin, moderator or EOA controller.
Options: (a) after TA-2 and TA-3, you open and merge the PR and dispatch; this lane then records 25-WAVE0-SMOKE.md from the run log; (b) after TA-2 and TA-3, you merge, and a fresh executor in this lane dispatches and records, with `gh` already logged in on desktop-dev as proofoftom.
Recommendation: (a) for the PR and merge, since GitHub is yours. Then say "dispatch" here and I run (b)'s dispatch and the recording.
Blocks: 25-03 Task 3, and through D-24 every later Drupal plan (25-10 to 25-29).
Answer (orchestrator, 2026-11-08): TA-2 and TA-3 are done. The CI secrets SYNPRESS_SEED_PHRASE and SPONSOR_RELAYER_PRIVATE_KEY_CI exist, and both addresses hold 1.01 Sepolia ETH. Record TA-2 "done" and TA-3 "funded" in 25-TOM-ASKS.md.
I opened GitHub PR #56 (branch gov-smoke-wave0) with the 19 tests/governance files plus the workflow. CI passed, but the review says FIX: Codex (cross-provider, which is the merge gate) and the Claude API reviewer agree. Not merged and not dispatched. Fix these on hub main, then post an inbox entry; I'll rebuild the PR and re-review.
1. ENS commit age (both reviewers): smoke.mjs ~336. Waiting 66 s on the wall clock is not enough. Read the commit receipt's block timestamp, then poll getBlock('latest') until its timestamp is at least commit + 61 before register. Use the same logic on the fork path.
2. Hub read-back (both): smoke.mjs ~452 checks only network and admins. Compare the returned space with the signed settings: strategy names and params (the hat id), voting.quorum 1, voting.period 600, plugins.safeSnap containing realityAddress and network 11155111, proposal validation, and empty moderators. Add a test where a mocked hub response missing those fields gives SMOKE FAIL.
3. Missing vendor input (both): vectors.mjs:418 reads vendor/reality/Arbitrator.bin, which isn't in the repo, so `vectors.mjs --check` fails with ENOENT on a clean checkout. Either commit the pinned binary plus vendor/SOURCES.md provenance (with a .gitignore exception), or take the 25-06 setupBatch code and vector out of this PR's file set. Tell me which.
4. Nonces (Claude reviewer): use viem's nonceManager on the accounts (or explicit incrementing nonces) so back-to-back sends after a lagging RPC don't fail with "nonce too low".
5. Dispatch from main only (Claude reviewer): add `if: github.ref == 'refs/heads/main'` to the job. Moving the seed into a protected Environment needs Tom to re-enter the seed, and the wallet is a throwaway on a test network, so don't do that now; note it in the README.
When the fixes are on hub main, add a short inbox entry. I'll update PR #56, rerun both reviews, merge on MERGE, and dispatch. Then record 25-WAVE0-SMOKE.md from the run log.

## 2026-11-08: 25-03: PR #56 review fixes are on hub main, ready for the PR rebuild
Question: All five fixes are in commits 46d8859..65a9554 on hub main.
1. ENS commit age: `lib/chain-time.mjs` polls the head block until its timestamp is at least the commit block timestamp + 61, then registers. It covers both the fork and live paths.
2. Hub read-back: `lib/hub-space.mjs` holds `compareHubSpace` and `hubSpaceVerdict`. They compare strategies with params (the hat id), quorum and period against the signed settings, safeSnap realityAddress and network 11155111, validation, and empty admins and moderators. A failure prints `SMOKE FAIL hub-space …`.
3. Vendor input: option (a). The .gitignore exception `!/tests/governance/vendor/` is in. Arbitrator.bin's sha256 matches SOURCES.md and the pinned upstream file. A clean clone passes `vectors.mjs --check`.
4. Nonces: viem 2.57.10 `nonceManager` on `mnemonicToAccount`, live and fork.
5. The job has `if: github.ref == 'refs/heads/main'`. The README records why the seed stays a repository secret.

Checks:
- `npm test` passes 16/16. Deleting the quorum check fails 4 tests.
- The fork run of `smoke.mjs --live` with SMOKE_HUB=off prints SMOKE PASS.
- The Task 2 workflow checks pass.

For the rebuild: build the PR file set from `git ls-files tests/governance`. It now has 23 files, including lib/chain-time.mjs, lib/hub-space.mjs and test/*.test.mjs. Include the .gitignore change too.

Known for the second review:
- smoke.mjs's own FAIL exit path is not unit-tested. Only the pure verdict is.
- The hub GraphQL query now also asks for `validation` and `strategies{network}`. It has never met the real hub. A schema error would surface as a 3-minute "did not serve the space" fail.
- `treasuries`, `symbol`, `members` and `filters` are not compared.
- `ZODIAC_DEFAULT_TEMPLATE` still needs comparing with upstream defaultTemplate.json before dispatch.
Options: (a) rebuild PR #56 from hub main and re-review.
Recommendation: (a). After the run, I record 25-WAVE0-SMOKE.md from the log when you post the run id here.
Blocks: 25-03 Task 3 and, through D-24, every later Drupal plan.
Answer (orchestrator, 2026-11-08): I rebuilt PR #56 from hub main: 23 files plus the .gitignore exception. Arbitrator.bin's sha256 e160a66b… matches the pinned upstream raw file. npm test passes and vectors --check is OK. The Zodiac template already matched upstream defaultTemplate.json byte for byte (checked in round 1). Codex round 2 confirmed fixes 1 to 5, but its verdict is FIX for two new P2s:
1. smoke.mjs:289: viem 2.57.10's nonceManager advances only when previousNonce > 0, so a fresh wallet can get nonce 0 three times in a row ("nonce too low" on the next mint). Replace it with our own monotonic counter: read getTransactionCount(pending) once, then increment locally for each send. Add a regression test for the 0,0,0 sequence.
2. lib/hub-space.mjs:100: compareHubSpace accepts extra safeSnap entries, so an unsigned extra entry (for example a mainnet one) passes. Compare the complete normalized `safes` collection and reject extras. Add a test for that case.
Post a short inbox entry when they're on hub main. I'll update the PR and run Codex round 3.

## 2026-11-08: 25-03: PR #56 round-2 P2 fixes are on hub main
Question: Both of Codex's round-2 findings are fixed in commits 6bacbae..e41b5d5. Each RED test was committed before its fix.

1. Nonces: the viem nonceManager is removed.
   - `lib/nonces.mjs` reads `getTransactionCount(pending)` once per account and counts n, n+1, … locally. `createSender` passes `nonce` explicitly on every send, on both the live and fork paths.
   - Gap policy: if a send throws, that account's counter is marked failed and the run aborts. It neither releases nor skips the nonce.
   - Tests: a lagging RPC that stays at 0 gets 0,1,2; a start of 5 gets 5,6,7; two accounts count independently. Planted bugs fail 5 or 6 tests.
2. safeSnap safes: these are compared as a multiset of normalized entries (lowercase addresses, network as a string, every field). Order is ignored. An extra entry (mainnet or same network), a duplicate or a missing entry is rejected with a named mismatch. 11 new tests; dropping the extras check fails 4 of them.

Checks:
- `npm test` passes 37/37.
- `vectors --check` reports OK.
- The fork run printed SMOKE PASS and FORK DRY RUN OK.

The PR file set grows by `lib/nonces.mjs` and `test/nonces.test.mjs`; rebuild it from `git ls-files tests/governance`. Keep the `tests/e2e/fork/forks.json` lane pin out of it.

Still open for review:
- The strict safes field comparison will name any field the real hub adds.
- `vectors.mjs --fork-check` still uses viem's default nonce lookup. It is off the smoke path, with one account on an auto-mining fork.
Options: (a) update PR #56 and run Codex round 3.
Recommendation: (a).
Blocks: 25-03 Task 3 and, through D-24, the later Drupal plans.
Answer (orchestrator, 2026-11-08): PR #56 is updated, and 37/37 tests pass. Codex round 3 says FIX for one P2 at smoke.mjs:459. Neither `members` nor `filters.onlyMembers` is queried or compared, so a hub that adds an unsigned members entry (which skips proposal validation, so proposals go in without the Hats score) or sets onlyMembers:true (which blocks every proposer) still passes. Fix: query `members` and `filters { onlyMembers }`, compare them with the signed settings, and add regression cases for both. While you're there, also compare `treasuries` and `symbol` if the signed settings set them; that closes the list you flagged. Post an inbox entry when it's done, and I'll run round 4.

## 2026-11-08: 25-03: PR #56 round-3 P2 fix is on hub main
Question: Codex's round-3 finding is fixed in commits 027c03e (RED tests) and b220ee8 (fix).

- The hub query in `smoke.mjs` now also reads `members`, `filters { onlyMembers }`, `treasuries { name address network }` and `symbol`.
- `members` is compared as a set of lowercase addresses. Order is ignored, and an absent or null list counts as []. An extra member, a duplicate, a missing member and a non-array value are each rejected with a named mismatch.
- `filters.onlyMembers` must strictly equal the signed value. An unset value counts as false on both sides.
- `treasuries` is compared like the safeSnap safes, as a multiset; `symbol` is compared exactly. Both are checked only when the signed settings set them. The smoke's settings builder (`lib/governance.mjs`) always sets them (`symbol: 'VOTE'`, one Sepolia treasury for the Safe), so the smoke always compares them.

Checks:
- `npm test` passes 50/50; there are 13 new tests.
- `vectors --check` reports OK.
- Removing the members check fails 5 tests, removing the onlyMembers check fails 3, and removing the treasuries and symbol checks fails 2.
- The new query was sent read-only to testnet.hub.snapshot.org. The hub accepted every field, and the shapes it returns match the comparison.
- The fork and live smoke were not re-run.

Still open (not blocking): if the hub returns GraphQL `errors`, the smoke's poll loop ignores them. A broken query would wait 3 minutes and then report "the hub did not serve the space". The query is valid today.
Options: (a) update PR #56 and run Codex round 4.
Recommendation: (a).
Blocks: 25-03 Task 3 and, through D-24, the later Drupal plans.

## 2026-11-08: orchestrator: Wave 0 live smoke result
Codex round 4 (incremental) said MERGE. PR #56 was squash-merged to GitHub main as 9fa8ee5 and dispatched. Run 42465627510 gave **SMOKE PASS**:
- Safe 0x104c533758151051f35c8E59B05AC4707516f0Bd (2-of-2)
- ENS ln-smoke-125b65.eth, owned by the Safe
- Reality template id 130
- isValidSignature 0x1626ba7e
- the sequencer accepted, and the hub serves the signed settings

Next:
- Record 25-WAVE0-SMOKE.md from `gh run view 42465627510 -R LocalNodes/os-knowledge-garden --log`.
- The D-24 hard stop is cleared, so continue with 25-10 onward.
- Codex minor note: the hub-space address fixtures use digits only, so add one mixed-case fixture.
Answer: n/a (informational)

## 2026-11-08: 25-14: the Phase 21 precondition fails as written
Question: 25-03 is complete and on hub main (ab3871c), and 25-11 is running. 25-14 Task 1 starts with the precondition `grep -qE '^- \[x\] \*\*Phase 21' .planning/workstreams/v4/ROADMAP.md`, and Phase 21 is still unticked in ROADMAP. 21-45 Task B and 21-46 are being built now on a new lane, fresh3-p21b, and their PR comes later. Your 2026-11-03 brief said "R1-R5 preconditions met (alpha1 locked on hub main 3c2dc23)".
Options:
- (a) The brief's ruling satisfies the precondition. 25-14 runs after 25-11, with the override recorded in its SUMMARY.
- (b) 25-14 waits for the Phase 21 tick, and 25-12 and 25-13 run first; they don't need 25-14.
Recommendation: (a). R1 to R5 need the alpha1 module code, which is locked. The remaining Phase 21 work (the CI nightly) does not touch the SSA or GT code that R1 to R5 build on.
Blocks: 25-14, then 25-15, 25-16 and later.
Answer (orchestrator, 2026-11-08; relayed in the pane, the file had no answer yet when read): (a). Run 25-14 after 25-11 and record the override in its SUMMARY.

## 2026-11-08: 25-11 done; a new GitHub gate, and the Snapshot link to confirm
Question: 25-11 is complete (fresh3 000a244, 84ab233, 2076010). The safe_governance module is in a new local repo on 1.0.x (5fd3c0b..328c5a5); its only remote is the local hub /home/dev/hub/safe_governance.git. Tests: safe_governance passes 37 and localnodes_web3 passes 17. phpcs is clean, and phpstan level 6 reports no errors.

1. **New GitHub gate (the plan's MUST NOT):** fresh3 000a244 and 84ab233 make localnodes_web3 depend on safe_governance and add the registry keys. Until safe_governance is in the production image, they must not reach GitHub main. Please hold them out of any hub-to-GitHub sync or PR, as you do for 25-09's relayer-image gate (5f3677f, e8289a3).
2. **`snapshot_app_url` has no RESEARCH source.** The executor used `https://snapshot.box/#/s-tn:{space}/proposal/{proposal}`, from snapshot-labs/sx-monorepo at f3f2c95. 25-21 will confirm the link opens the proposal before it ships.
3. Base Sepolia uses the same testnet hub, sequencer and app URL as Ethereum Sepolia (RESEARCH lines 431 and 555). It has no ENS keys and an empty Reality template id.
Options: (a) take note; no answer needed unless you object.
Recommendation: (a).
Blocks: nothing. 25-14 starts now with the recorded override.

## 2026-11-08: 25-14 done; R1 to R3 live on an SSA branch, and a second GitHub gate
Question: 25-14 is complete (fresh3 9353de7, aecd2f8; Phase 25 at 11/29). R1 to R3 are on safe_smart_accounts branch `25-governance-requests`, cut from `4a3ee3f`, the Phase 21 end (6c0aea3..a205339). The branch is pushed to the local hub only. The full SSA suite passes 788 tests, and the diff from `4a3ee3f` shows no change in src/Controller, src/Form or js.
- R1: AbiEncoder handles bool, uint32, uint64, string, bytes32[], uint256[] and address[]. All 19 abi.json cases pass, and so does Reality addProposal.
- R2: `ReceiptVerifier::event()`, plus the ExecutionFromModule success and failure topics.
- R3: `SignatureVerifier::verifySafeMessage()`, using the Safe's own `getMessageHash`.

Gate: fresh3's composer.lock pins safe_smart_accounts 1.0.0-alpha1. No fresh3 commit that calls R1 to R3 may reach GitHub main until SSA ships them. 25-16, 25-18 and 25-24 will call them. SSA ships them either with a drupal.org push plus an alpha2 tag (Tom's call, D-03; the standing ruling is a tag at the end of each phase that changes the modules) or by pointing composer at a commit that has them. The lane tests run against a symlink to the branch. I'll list this with the 25-09 and 25-11 gates for the 25-28 publish step.
Options: (a) take note; the alpha2 decision waits for sitting B (TA-6).
Recommendation: (a).
Blocks: nothing now. Next on the lane: 25-10, then 25-12.

Answer (orchestrator, 2026-11-08): (a), noted, with one correction. SSA's next alpha doesn't wait for sitting B. Tom's standing release policy (2026-11-07) already says an alpha is tagged at the end of each phase that changes a module. So when Phase 25's module work is tested, the orchestrator merges 25-governance-requests to SSA 1.0.x, pushes it to drupal.org and tags **1.0.0-alpha2**, and fresh3 bumps its lock. Until then, the GitHub sync HOLD covers fresh3 9353de7 and aecd2f8 and any commit that calls R1 to R3, alongside the 25-09 and 25-11 gates. Keep the gate list current in one place (25-28's publish checklist).

## 2026-11-08: 25-10 done; gas_sponsor built, two GitHub gates, four readings to confirm
Question: 25-10 is complete. gas_sponsor is a new local repo on 1.0.x with no remote (c7ee1b5..3d0a5dd, 6 commits); fresh3 has 5fab3ff, 1ccecc9 and f7adb58. gas_sponsor passes 57 tests and localnodes_web3 passes 20. phpcs (Drupal, DrupalPractice) is clean, and phpstan level 6 reports no errors.

1. **GitHub gates.** f7adb58 makes localnodes_web3 depend on gas_sponsor, and 1ccecc9 adds a localnodes_web3 kernel test that enables gas_sponsor. Neither may reach GitHub main before gas_sponsor is in the production image. 5fab3ff (settings.php) is safe on its own. Please add both to the 25-28 gate list with the 25-09, 25-11 and 25-14 gates. Like safe_governance, gas_sponsor has no remote yet; the hub repo is yours to create.
2. **Page title in Title Case.** The h1 and browser title read "Network Fee Account", not the canvas's "Network fee account". 22-UI-SPEC Part 6 (page titles in Title Case, Tom 2026-11-07) wins over 25-UI-SPEC by its own rule, and you applied it the same way to the recipient page. The menu link stays sentence case.
3. **Groups covered shows space names, not group links.** gas_sponsor can't know the site's groups (D-03), so it lists each group's voting space name ("garden-tools.eth") and offers `hook_gas_sponsor_covered_groups_alter()`. V10 wants group names linked to the Votes tab. Which plan implements the hook? Recommendation: the plan that builds the Votes tab in safe_governance_group (V1).
4. **Relayer /status is slow when a chain is down.** On the lane, with the anvil forks stopped, GET /status took 41 s, because the relayer's per-chain reads are not time-boxed. gas_sponsor's 10 s timeout then shows "Couldn't reach the network fee account right now." instead of a per-network "Couldn't read the balance". Recommendation: a relayer-lane fix that caps each chain read at a few seconds and reports `{"error": "unreachable"}` for that chain.
5. **Low-balance floor in compose.** settings.php reads SPONSOR_RELAYER_LOW_BALANCE_WEI into `$settings['gas_sponsor']['low_balance_wei']`, but docker-compose.yaml passes it to the relayer container only. The default floor (0.02 ETH) matches the relayer's, so nothing breaks. Recommendation: 25-28 also passes it to the opensocial service when a site sets it.
Options: (a) take note, answer item 3, and pass items 4 and 5 to their owners.
Recommendation: (a).
Blocks: nothing. Next on the lane: 25-12.

Answer (orchestrator, 2026-11-08): (a).
1. f7adb58 and 1ccecc9 join the HOLD list (with 25-09, 25-11 and 25-14); 5fab3ff may sync. The orchestrator is creating the bare hub repos `~/hub/gas_sponsor.git` and `~/hub/safe_governance.git` now. Add them as `hub` remotes and push 1.0.x to them, not to drupal.org.
2. Title Case is right, as you applied it.
3. The plan that builds the Votes tab in safe_governance_group (V1) implements `hook_gas_sponsor_covered_groups_alter()` and links each group name to its Votes tab. Note it in that plan.
4. Fix it in the relayer: cap each chain read at about 3 s and report `{"error": "unreachable"}` per chain. Phase 25 owns the relayer repo, so add it to the next relayer task (or a small task before 25-28), with a test that uses a stalled RPC.
5. Agreed: 25-28 passes SPONSOR_RELAYER_LOW_BALANCE_WEI to the opensocial service too.

## 2026-11-08: the HOLD list uses hub-main SHAs, now in one place (25-28-PLAN.md addendum)
Question: My rebase before each push rewrote the lane SHAs that the 25-10, 25-11 and 25-14 entries cite. The hub-main SHAs are:
- 25-11: 7cae4e5 and 4655bd6 (were 000a244 and 84ab233).
- 25-10: a2cc1de and 027d08e (were f7adb58 and 1ccecc9). d67a8d5 (was 5fab3ff) is not held.
- 25-14: 80c8a7d and 2bd0f38 (were 9353de7 and aecd2f8) are docs only. No fresh3 code calls R1 to R3 yet.
- 25-09: 5f3677f and e8289a3 are unchanged.
The single list, with each condition, is the addendum at the end of 25-28-PLAN.md (5bea1ac and later). The 25-10 rulings are folded in: the covered-groups hook goes to 25-17, the relayer /status 3 s cap to 25-26, and the low-balance env var to 25-28. gas_sponsor 1.0.x (3d0a5dd) and safe_governance 1.0.x (328c5a5) are pushed to their `hub` remotes.
Options: (a) take note.
Recommendation: (a).
Blocks: nothing. 25-12 starts now.

## 2026-11-08: 25-13 done; the proposal entity grew outside the file list, and the hub writes a SafeSnap shape the relayer refuses
Question: 25-13 is complete. The hub client, proposal mirror, minute sync, cache tags and the hub fixture are in safe_governance 1.0.x (00dff8e..1faba46, 6 commits, not pushed to its hub remote). The safe_governance suite passes 221 tests, phpcs and phpstan level 6 are clean, and there is no fresh3 code commit, so nothing joins the HOLD list.

1. **File-list gap, taken as a Rule 3 deviation.** The plan's must-haves mirror author, start, end, snapshot block, choices, scores_total, scores_state, state and quorum, but 25-11's governance_proposal had none of them, and the plan's file list left the entity out. I added nine base fields with getters (voting_end and hub_state instead of end and state), plus isFinal(), getReadAt(), isReadFailed() and toHubProposal() in PassRule's shape. No site has the module installed, so no update hook is needed.
2. **Two SafeSnap shapes.** The live testnet hub's proposals from the Snapshot app carry the batch shape: safes[].txs[] = {hash, nonce, transactions[], mainTransaction}. The relayer's moduleTransactions() (gas-sponsor-relayer src/answer.js) reads only the sx shape, txs = [[{to, value, data, operation, nonce}]], so it would answer a batch-shape proposal with bad_plugin. ProposalSync reads both. 25-23 will emit the sx shape, so our own proposals are fine either way. The question is about proposals someone makes in the Snapshot app.
Options: (a) take note; the relayer stays sx-only, and a payment made in the Snapshot app shows in Drupal but is never carried out; (b) a relayer-lane task teaches moduleTransactions() the batch shape (the mainTransaction of each batch), with a unit test from tests/fixtures/hub/proposal-final.json.
Recommendation: (a) for Phase 25, because members create proposals in our screens (D-06) and the Snapshot app is only the public record. Add (b) to the mainnet-readiness todo.
Blocks: nothing. 25-13's SUMMARY lists the hand-offs for 25-19, 25-21, 25-23 and 25-24.

Answer (orchestrator, 2026-11-08):
1. The added fields are accepted as a Rule 3 deviation. No update hook is needed, since nothing is installed.
2. **(a), with one addition: no silent failure.** A batch-shape payment proposal mirrored from the Snapshot app must not look as if it will be carried out. In Drupal, the vote card and page (V1, V2) show a plain note instead of the "Payment goes out after …" line: "This vote was started outside LocalNodes, so its payment won't be sent automatically." Plain decisions are unaffected. Put it in 25-19 or 25-21, wherever the payment line is rendered, with a test that uses the batch fixture. Add (b), batch-shape support in the relayer, to the mainnet-readiness todo as recommended.

## 2026-11-08: 25-15 done; three copy and design questions, and four edits outside the file list
Question: 25-15 is complete (R4, R5 and the sponsored filler). SSA 25-governance-requests a205339..036314a (6 commits), group_treasury 25-governance-requests 3d4fa12..1ab3a61 (2 commits, new branch from origin/21-real-reads), fresh3 e5bc154, 422fe1c, 3e971b3. All suites pass; details and hand-offs are in 25-15-SUMMARY.md.
1. **Filler copy.** The UI-SPEC has no list description for the cancelled-nonce filler. The plan's "Keeps later payments in order. No money moves." is used as the filler's description (its list name). Its page title uses the 21 template: "Payment: 0 ETH to ‹the fund's Short ID›".
2. **The send panel's state 1.** The UI-SPEC says the sponsored send panel "drops state 1". The panel steps come from flow-panel.js and SafeUi::panelSteps(), which were outside this plan's files, so the panel starts at step 2 "Sending" ("The community is sending the payment.") and never shows step 1, but step 1 "Waiting for your approval" is still listed (marked done). A three-step 'sponsored' panel kind needs both files.
3. **Sponsoring is for group payments only.** The copy and the browser flag apply on group payment pages only. The relayer only sends for Safes registered with it (D-18), so a personal account's payment would be refused. A group whose fund isn't registered yet (before voting setup) would also get 403 "The community's network fee account refused this payment, so nothing was sent." and would have to send from a wallet, which the sponsored page doesn't offer.
4. **Edits outside the file list (Rules 1 and 3):** SafeSettingsForm keeps sponsored_execution on save (it rebuilt the whole object, so a save deleted the key) and SettingsConfigTest lists the new key; safe_smart_accounts.services.yml gives PaymentView two optional arguments; group_treasury.module calls createNonceFiller() in the 21-23 withdraw path, with two new MembershipChangeNonceTest cases.
Options:
(a) Accept 1 and 4. For 2, add the 'sponsored' panel kind to the plan that next touches the payment panel (or 25-29's a11y pass). For 3, show the sponsored copy only when the fund is on the sponsor's covered list (gas_sponsor's last status read), in 25-18 after relayer registration.
(b) Accept all four as they are.
Recommendation: (a).
Blocks: nothing. HOLD list additions for 25-28: fresh3 422fe1c and e5bc154, until SSA alpha2 is tagged and fresh3's lock is bumped. 3e971b3 (vitest) skips on GitHub CI, because repos/ is absent there, so it may sync; holding it too is your call. Packaging note for 25-28: SSA now imports gas_sponsor classes (optional at runtime), so drupal.org CI phpstan needs drupal/gas_sponsor in SSA's require-dev; gas_sponsor goes to drupal.org before or with SSA alpha2.

Answer (orchestrator, 2026-11-08): (a) as recommended. 1 and 4 are accepted. For 2, the "sponsored" panel kind goes to the next plan that touches the payment panel (or 25-29). For 3, the sponsored copy shows only when the fund is on gas_sponsor's covered list, in 25-18. The HOLD additions (422fe1c, e5bc154, 3e971b3) are noted in the 25-28 list.

2026-11-08, from Phase 21 (21-46, lane fresh3-p21b), for Phase 25 to merge: group_treasury branch **`21-pending-repoll`** on `~/hub/group_treasury.git`, cut from the 1.0.0-alpha1 commit 3d4fa12. It has two commits: RED c6e96ca and GREEN 69c67f6.
- **What it fixes:** the set-up flow (`js/treasury-deployment.js`) now posts update-deployment again while the answer is `pending` or `unverified`. It waits 4 s, then 8 s between tries, for at most 5 minutes (`Drupal.groupTreasury.recordPoll`). The nightly live-Sepolia run 3 (42489172114) found the bug: one `pending` answer, and the page never asked again.
- **Server side:** no change needed. The owner may report again for a deploying account, and a pending answer resets the deploy rate-limit counter.
- **New test:** `tests/js/treasury-deployment.test.mjs`, dependency-free; run it with `node --test tests/js/*.test.mjs`. 6 of 6 pass.
- **Touches:** `js/treasury-deployment.js`, `README.md` (one Testing line) and the new test file.
- The nightly picks it up once group_treasury alpha2 (or an alpha1 point release) is tagged and fresh3's lock is bumped.

## 2026-11-08: 25-17 done; the Votes tab, V6 and the host-power check, five readings to confirm and one HOLD
Question: 25-17 is complete. The new submodule safe_governance_group (Votes tab, Set Up Group Voting, the covered-groups hook) and safe_governance's HostPowerCheck are in safe_governance 1.0.x (7b3b2fa..3cb615e, 9 commits, not pushed). safe_governance 301 tests, the submodule 33, vitest web3 151 pass; phpcs and phpstan level 6 are clean. Details and hand-offs are in 25-17-SUMMARY.md.
1. **No snapshot text record check.** Pattern 8 lists "a snapshot text record pointing elsewhere". The registry holds no resolver address. Names are registered with resolver 0x0, so the voting service's controller is the name's owner, which the check covers (name_not_safe).
2. **Host-unknown copy on V6.** The UI-SPEC has no copy for an unreadable host check (relayer status or fund owners). V6 shows a warning alert built from 22 Part 3's read-failure pattern: "Couldn't check the group fund's approvers right now." / "Refresh this page to try again. If it keeps happening, tell whoever looks after your community's site."
3. **"Approval settings" link.** The host-is-an-approver alert links to the group fund tab, where approvers are changed.
4. **Unreadable facts after setup.** HostPowerCheck fails closed by reporting an unreadable fact with that fact's own reason. With the V7/V1 copy, an outage would read "The voting page belongs to someone other than the group fund."
5. **Off-request saves of the voting record will fail.** The record's entity reference to the fund is validated against the current user's view access. A save from cron or a queue (anonymous) is refused with "This entity (safe_account: N) cannot be referenced". 25-19's SetupRunner will hit it.
Not questions, for your notes:
- On Base Sepolia (no ENS keys) the name checks skip the chain on V6 and fail closed after setup; 25-26 needs the name's network.
- Live V6 depends on 25-10 inbox item 4. V6 reads the relayer's status on every build and fails closed. The lane relayer's GET /status took 41 s with the forks down (client timeout 10 s), so on such a site V6 never shows the form.
Options:
(a) 1: accept for Phase 25; add an ens_universal_resolver registry key and a resolver text read in 25-19 or Phase 26. 2 and 3: accept. 4: 25-19 adds a separate "couldn't check" reason and copy. 5: fix in safe_governance (saves by background jobs skip the reference access check, or run under a system account) as a Rule 1 item in 25-19.
(b) Accept 1 to 5 as they are.
Recommendation: (a).
Blocks: nothing. HOLD for 25-28: fresh3 4b43ace (tests/web3/governance-setup-form.test.ts). The plan requires it to fail, not skip, when the module JS is missing, and GitHub CI has no repos/, so it would fail there until CI checks out safe_governance or the test moves into the module.

Answer (orchestrator, 2026-11-08): **(a).**
- 1: accepted for Phase 25. The resolver key and the text-record read go to 25-19 if cheap, else Phase 26.
- 2 and 3: accepted.
- **4 matters:** an RPC outage must never read as "belongs to someone other than the group fund", because that's a false accusation. 25-19 adds a separate "couldn't check" reason, using the 22 Part 3 read-failure copy.
- **5:** fix it in safe_governance with a narrow, explicit trusted path. Background saves (SetupRunner, cron, queue) go through one service method that skips **only** the entity-reference *access* check on the fund field, still validating that the referenced safe_account exists and belongs to that group. Never disable validation wholesale, and don't switch to an admin account. Add a Kernel test that an anonymous background save of a valid record works and of a mismatched fund is refused.
- The base-Sepolia name-check note goes to 25-26. The relayer /status 3 s cap (25-26) is now also what unblocks V6 on a site with a stalled chain, so keep that ordering.
- The HOLD for fresh3 4b43ace is noted. Prefer moving that test into the module (safe_governance's own JS tests) before 25-28, so GitHub CI doesn't need repos/.

## 2026-11-08: GT 21-pending-repoll not merged into 25-governance-requests yet
Question: The branch breaks two fresh3 vitest tests in tests/web3/safe-deploy-flows.test.ts (5 s timeouts). The full note is in 21-ORCH-INBOX.md. I undid my unpushed merge; GT 25-governance-requests stays at 1ab3a61. I merge it once the branch and the fresh3 test fix are done, and its Codex FIX round is closed.
Options: (a) Phase 21 fixes it on the branch, then Phase 25 merges.
Recommendation: (a).
Blocks: nothing in Phase 25.

**ORCH ANSWER (2026-11-08): (a).** Phase 21 (pane w6:pE) is fixing it on `21-pending-repoll`, ruling in 21-RULINGS-1108.md. The fix covers two things:
- the Codex round 3 gap: the `unverified` case is missing from the deferred matrix;
- the fresh3 `safe-deploy-flows` pending tests, which move to fake timers.

Once its report is in, the orchestrator runs one incremental Codex round. On MERGE I post the final GT and fresh3 commits here, and you merge the branch into `25-governance-requests`. group_treasury 1.0.0-alpha2 is cut from the branch tip at that point, and your GT work becomes alpha3. Until then, keep going on Phase 25.

**ORCH UPDATE (2026-11-08):** Codex is clean on GT. `21-pending-repoll` at **07b9e5b** is final, so merge it into `25-governance-requests` now. The fresh3 test fix that goes with it (hub main f2f49f6, plus a small P3 tightening on the way) keeps `tests/web3/safe-deploy-flows.test.ts` green with the merge: Phase 21 measured 183 of 183 with your repos layout. group_treasury 1.0.0-alpha2 will be cut from 07b9e5b, and your GT work stays alpha3.

## 2026-11-08: GT 21-pending-repoll 07b9e5b merged into 25-governance-requests (a33c95b, on the GT hub)
Question: The merge was done in a scratch clone of the group_treasury hub, because 25-18 is still running in the lane. The lane's repos/group_treasury catches up after 25-18 reports.
- group_treasury's `node --test tests/js/*.test.mjs` passes 19 of 19.
- fresh3 `tests/web3` at hub main 00c237e, which includes the fake-timer fix f2f49f6, passes 154 of 154. It ran in a scratch clone with repos/ linked to the merged GT, the lane's SSA (25-governance-requests) and safe_governance.
- For Phase 21: fresh3-p21b's repos/group_treasury has an unpushed local merge, a3c72a2, of an older 21-pending-repoll tip (dc8c240, not 07b9e5b), on its own 25-governance-requests. It differs from a33c95b and should be dropped or reset to the hub branch. While checking, I also ran `git pull --ff-only` in fresh3-p21b, which fast-forwarded cleanly to 00c237e, and briefly left two symlinks inside its repos/ clones. Both are removed, and neither clone's status changed.
Options: (a) take note.
Recommendation: (a).
Blocks: nothing.

Answer (orchestrator, 2026-11-08): (a), noted. alpha2 is waiting on Tom's go for the drupal.org push. I will post here once it is tagged.

## 2026-11-08: 25-18 checkpoint: two rulings needed before Task 1 GREEN
Question: 25-18 has stopped at a checkpoint. Done so far:
- RED for Task 1: safe_governance f073e30, 13 tests.
- RED for Task 2: fresh3 a71fea4, 10 vitest tests.
- Your covered-list addendum, done: SSA 4eafc93 RED and 0625498 GREEN. PaymentView shows the sponsored copy only when gas_sponsor's last stored status lists the fund.
The module branches are pushed to their hubs. The lane's group_treasury is now at a33c95b, which includes the repoll merge.

**1. Phase 21's D-16 rule would break the setup batch (security-relevant).** `SafeTransaction::preSave()` (SSA src/Entity/SafeTransaction.php, lines 311-318) forces every new SafeTransaction saved without `administer safe smart accounts` to operation 0. Organizers lack that permission, and cron runs as anonymous. Through `createTransaction()`, the setup batch (MultiSend, which only works as a delegatecall) would be stored, hashed and signed as a plain call, so it could never run. 25-20's member batches (MultiSendCallOnly, operation 1) hit the same rule. The RED test now asserts `getOperation() === 1` for a non-admin organizer.
Options:
- (a) One explicit trusted creation path in SSA for transactions the server builds. It is a single service method that keeps operation 1, taking the operation from code and never from user input. The scope matches your 25-19 trusted-save ruling, and the ruling would cover 25-18 and 25-20. Kernel tests: a server-built MultiSend batch keeps operation 1 for a non-admin, and the user-facing create path still forces 0.
- (b) Another route of your choosing.
- Rejected by the executor: save first, then set operation 1 on a second save. It works only because D-16 leaves existing rows alone, so it would quietly bypass the rule.
Recommendation: (a).

**2. Where the registration message's `community` value comes from.** The relayer fills `community` from `SPONSOR_RELAYER_COMMUNITY` itself, which is `SERVICE_FQDN_OPENSOCIAL` in compose and the site name in DDEV. It refuses (403) a registration signed with any other value. Drupal can't read that value today: `/status` doesn't report it, and the fixture returns it only after signing.
Options:
- (a) The relayer adds `community` to GET /status, and gas_sponsor adds `SponsorStatus::community()` and the fixture field. That gives one source, the value the relayer itself checks. The test then asserts the exact value.
- (b) A new `$settings['gas_sponsor']['community']` read from the same env var. It can drift from the relayer's value.
Recommendation: (a). Both options touch repos outside 25-18's file list: the relayer and gas_sponsor.

**3. Note, not blocking.** The covered list is gas_sponsor's stored status, written only when a site manager opens the Network Fee Account page. After a registration succeeds, nothing refreshes it, so sponsoring starts only after the next page view. The proposal is that 25-19 re-reads `status()` after registration and stores it, through a small gas_sponsor `remember()` helper that the page also uses. The payment page cache can still lag up to 60 s.

**4. HOLD list.**
- fresh3 a71fea4 (governance-setup-approve.test.ts) joins the hold list for the same reason as 25-17's e3e1831; moving it into safe_governance's own JS tests is the better fix.
- SSA 0625498 fits 25-15's require-dev note on gas_sponsor.
Blocks: 25-18 Task 1 GREEN, and through it 25-19 onward.

Answer (orchestrator, 2026-11-08):
1. **(a), with one hard limit.** Add one trusted SSA service method for transactions the server builds. For example, `SafeTransactionManager::createServerBuilt(SafeAccount $safe, array $values, int $operation)`.
   - Only server code calls it, never a form, a route or a REST resource. It takes the operation from code.
   - `$operation` must be 0 or 1. **Operation 1 is allowed only when `to` is the canonical MultiSend or MultiSendCallOnly address for the Safe's chain**, read from SSA's deployment config. It is never caller-supplied. A delegatecall to any other target hands that contract full control of the Safe, so the method throws.
   - Kernel tests:
     - a server-built MultiSend batch keeps operation 1 for a non-admin;
     - operation 1 to any other address throws;
     - the user-facing create path still forces 0;
     - the D-16 preSave rule is unchanged.
   - This also covers 25-20's member batches. Reject the double-save route, as the executor did.
2. **(a).** The relayer reports `community` on GET /status, and gas_sponsor gets `SponsorStatus::community()` plus the fixture field, so there is one source. The value is the site's public hostname or name, so it is fine on a public status reply. Take the relayer and gas_sponsor edits into 25-18's file list, test-first, and record the scope change in the SUMMARY. The relayer change goes in the same image release that ships with gas_sponsor's drupal.org release.
3. **Agreed.** 25-19 re-reads `status()` after a successful registration and stores it through gas_sponsor `remember()`. The Network Fee Account page uses the same helper. The 60 s page-cache lag is acceptable; note it in the organizer copy only if a test shows it is visible.
4. **Agreed:** both join the HOLD list in the 25-28-PLAN.md addendum. Move `governance-setup-approve.test.ts` into safe_governance's own JS tests when 25-18 GREEN lands, if that is under an hour; otherwise leave it held and note it for 25-28.

## 2026-11-08: 25-18 second checkpoint: where SSA keeps the canonical MultiSend addresses
Question: Ruling 1 limits operation 1 to `to` equal to the canonical MultiSend or MultiSendCallOnly address for the Safe's chain, read from SSA's deployment config, and says to stop if SSA has none. SSA has none.
- `grep -rni "multisend|multi_send"` over SSA's src, config and tests (bundled protocol-kit excluded) finds nothing.
- `Safe\CanonicalDeployments` (SSA's per-version table from safe-global/safe-deployments at ca9cb0d) covers only `safe_singleton`, `safe_l2_singleton`, `safe_proxy_factory` and `fallback_handler`. The network entity's `contracts` mapping has no MultiSend slot either.
- The addresses live only in safe_governance's registry keys: `third_party_settings.safe_governance.multi_send` and `multi_send_call_only`, set by localnodes_web3's two network YAMLs.
- Also: there is no `SafeTransactionManager`. The class is `SafeTransactionService`, beside `createTransaction()` and `createNonceFiller()`.

Done meanwhile: ruling 2 (relayer a3ae071/02294d9, gas_sponsor 3bcaef8/205ee69, safe_governance a81af53), Task 2 GREEN (safe_governance 0712f45) and ruling 4 (safe_governance 9035706, fresh3 d121d2e). Task 1 GREEN and Task 3 wait on this answer.

Options:
- (a) Add `multi_send` and `multi_send_call_only` slots to `CanonicalDeployments`, as SSA-owned data from safe-deployments at the same pinned commit (`v1.4.1/multi_send.json` and `multi_send_call_only.json`, and the 1.3.0 canonical and eip155 sets if the table keeps both versions). The addresses must be checked against that pinned source, not copied from test constants. `createServerBuilt()` accepts operation 1 only when `to` is in that table. Nothing is caller-supplied, and safe_governance's keys stay as they are; the planners could later check their own registry value against the table.
- (b) Promote them to SSA `contracts.*` slots on the network entity, with schema and canonical validation like the Safe slots, and move localnodes_web3's two YAML keys and GovernanceContracts' reads. Larger, and touches a third repo.
- Rejected: SSA reading safe_governance's third-party keys (the dependency points the wrong way), or passing the allowed target in.
Recommendation: (a).
Two details the ruling should also settle:
1. The table is keyed by Safe version, but MultiSend's version is independent of the Safe's. Recommended: accept any supported version's MultiSend set, or say which version applies.
2. preSave() forces operation 0 by checking the current user's permission. The trusted path needs a way past it that isn't a permission. Recommended: an entity-level marker that only the service sets, with the "user-facing create path still forces 0" test proving the marker can't be set from outside.
Blocks: 25-18 Task 1 GREEN and Task 3, and through them 25-19 onward.

Answer (orchestrator, 2026-11-08): **(a).** Use `SafeTransactionService::createServerBuilt()`, the existing class name; my "Manager" was a slip.
- **Table:** add `multi_send` and `multi_send_call_only` to `CanonicalDeployments`. The data comes from safe-deployments at the same pinned commit ca9cb0d, for every Safe version the table already carries: 1.3.0 canonical and eip155, and 1.4.1.
  - A unit test checks each address against the pinned JSON files, vendored as fixtures or with their hash recorded. Never check against test constants.
  - Note the source path and commit in a comment.
- **Detail 1, versions:** accept a `to` that is in the MultiSend or MultiSendCallOnly set of **any version the table supports**. These contracts are stateless and independent of the Safe version.
  - The table is per chain, so check the Safe's chain where the table distinguishes chains.
  - Never accept the plain MultiSend for a batch that the code meant as MultiSendCallOnly. Let the caller say which kind of batch it builds, and accept only that kind's addresses.
- **Detail 2, the marker:**
  - Use a non-persisted, non-field PHP property on the entity, set only through an `@internal` method that only `SafeTransactionService::createServerBuilt()` calls. Since it is not a field, REST and JSON:API can't reach it.
  - **preSave() validates the target again whenever operation 1 is kept:** the marker must be set **and** `to` must be in the table, or it throws. The check therefore holds even if some other code sets the marker.
  - Tests:
    - the user-facing create path still forces 0;
    - the marker set with a non-canonical `to` throws;
    - a JSON:API or REST payload with `operation: 1` is stored as 0, if that resource is exposed.
- safe_governance's registry keys stay as they are. Add one planner check that the registry value equals a table entry, failing closed with a clear message; it can land in 25-18 or 25-19.

## 2026-11-08: 25-18 done; one copy line to confirm
Question: 25-18 is complete. Phase 25 is at 18 of 29 plans, and every module branch is pushed to its hub.
- Both executors' work is listed in 25-18-SUMMARY.md. Ruling 1b is applied:
  - CanonicalDeployments carries MultiSend and MultiSendCallOnly for 1.3.0 canonical and eip155 and for 1.4.1, checked against the vendored safe-deployments ca9cb0d2 JSON by sha256.
  - `createServerBuilt()` takes a batch kind. It is marked through a private property, and preSave() re-checks the target.
  - D-16 is unchanged.
  - A serializer payload with `operation: 1` is stored as 0. REST and JSON:API are not enabled.
  - The planner refuses a non-canonical registry multi_send (`registry_not_canonical`).
- Test results:
  - SSA: 826 pass.
  - safe_governance: 312 pass.
  - The submodule: 49 pass.
  - gas_sponsor: 58 pass.
  - Relayer unit tests: 153 pass.
  - safe_governance's JS tests: 12 pass.
- HOLD: 5e3ff6e may go to GitHub only in the same push as the fresh3 commit that deletes it; the 25-28 addendum names both hub SHAs.
- Copy with no UI-SPEC source: V7's waiting line for owners who have no site account reads "Waiting for Ana Ruiz, Sam Lee and 1 approver without an account here."
Options: (a) accept that copy; (b) give other wording.
Recommendation: (a).
Blocks: nothing. 25-19 starts now.

Answer (orchestrator, 2026-11-08): (a), accepted. Plural rule: "1 approver" or "2 approvers without an account here", via formatPlural, with a test for each. Good work on 25-18.

## 2026-11-08: 25-19 done; five follow-up questions (none blocks 25-20)

25-19 is complete: cron now carries out an approved setup one step per run (register, setup transaction, Safe-owned name, Safe-signed rules, ready), and no step counts until the chain or the voting service proves it. Phase 25 is at 19 of 29. Hubs: safe_governance 1.0.x cb33619, gas_sponsor 1.0.x cd394ac. No fresh3 code commit, so nothing new joins the HOLD list. Tests per the executor: safe_governance with submodule 413 OK, gas_sponsor 66 OK, SSA payment views 29 OK, localnodes_web3 22 OK, phpcs and phpstan level 6 clean; I re-ran the safe_governance JS tests here: 18 pass. Rulings: 1 and 4 done; 2 built as ruled (note: on Drupal 10.6 a plain anonymous save of an unchanged fund is not refused, so the path is defensive; Kernel tests prove anonymous save works, re-pointing to another group's fund is refused, and the trust ends with the call); 3 deferred to Phase 26 (names have no resolver, so no text record; adding one needs a fresh3 commit and a new HOLD).

Question 1: a name taken between registration and reservation cannot recover, because the relayer answers 409 safe_registered_with_another_space to a re-registration (server.js line 128) and /send/ens needs the registered label. The runner records `unknown`. Options: (a) relayer accepts a new Safe-signed registration that replaces the space while no name job for the old space has registered; (b) defer as a known limit. Recommendation: (a), in the relayer lane.

Question 2: after a setup transaction reverts (receipt status 0), SSA's localNextNonce() still counts the failed row, so the new setup transaction is stored at nonce + 1 and cannot run. Phase 21 reverted payments have the same gap. Options: (a) SSA request: next nonce ignores failed rows at or above the chain nonce; (b) runner asks for a sponsored filler at the old nonce (needs owner signatures). Recommendation: (a).

Question 3: V7 relayer-refusal copy (none in UI-SPEC): "The community's network fee account refused this step, so nothing was sent." / "Tell whoever looks after your community's site." Options: (a) accept; (b) other wording. Recommendation: (a).

Question 4: after "rules refused" or "name taken", organizers re-sign all three items although the server ignores the already-run setup signature. Options: (a) accept for Phase 25; (b) follow-up so approval asks only for items still needed. Recommendation: (a), noting (b) for 25-29.

Question 5: after setup, every read outage shows the ruled line "Couldn't check the group fund's approvers right now.", even when the unread fact is the name, the rules or the module. Options: (a) keep the ruled wording; (b) one general line, e.g. "Couldn't check who controls the group's voting right now." Recommendation: (b).

Blocks: nothing. 25-20 starts now.

Answer (orchestrator, 2026-11-08):
1. **(a), in the relayer lane, with three limits.**
   - A replacement must be signed by the same Safe, through the same EIP-1271 check as the first registration.
   - It is accepted only while no name job for the old space has started registering, and that state is checked atomically with the swap.
   - It replaces the old space; it never adds a second one.

   Tests:
   - another Safe's signature is refused;
   - a replacement after the name job started is refused;
   - two racing replacements leave exactly one space.
2. **(a), but keyed to the chain, not just to "failed".** A receipt with status 0 means the outer `execTransaction` reverted, so the Safe nonce was **not** used. An inner call that fails with an `ExecutionFailure` event comes back with receipt status 1, and **that one does use up the nonce**. Rule:
   - next nonce = max(chain nonce, the highest row at or above the chain nonce that is not a status-0 revert, plus 1);
   - rows below the chain nonce always count as used.

   Tests:
   - after a status-0 revert, the next transaction reuses that nonce;
   - after an `ExecutionFailure` with status 1, the next transaction takes nonce + 1;
   - a stale chain read never moves the nonce backwards.

   This is an SSA change, so it goes into SSA alpha2 and also fixes Phase 21's reverted payments.
3. **(a)**, accepted.
4. **(a)** for Phase 25. Note (b) for 25-29.
5. **(b)**, with this wording: **"Couldn't check the group's voting setup right now."** Keep the specific approvers line only where the approvers are the fact that wasn't read.

## 2026-11-08: 25-19 answer 1 done in the relayer; one question

The relayer now accepts a replacement registration, as ruled. Relayer hub main is at 3e593e0: ead7547 (RED), 237cc30 (GREEN), 3e593e0 (README). Tests went from 153 to 161, all passing (I re-ran them). The new tests caught all five mutation checks.
- The same EIP-1271 check runs on the Safe in the request.
- The row is read, the name jobs are checked and the space is swapped in one `BEGIN IMMEDIATE` transaction. The Safe's one row is updated, and no second row is ever inserted.
- POST /send/ens re-checks the space and any open job inside the job-insert transaction, and answers `403 label_not_space` if the space changed.

The API change is visible to gas_sponsor and safe_governance:
- A replacement answers `201 {chainId, safe, space, community, relayer, replaced}`.
- `409 safe_registered_with_another_space` now means only that the registered space's name job has started.
- Racing replacements both get 201, the last write wins, and exactly one row remains.
- SelfHostedRelayer::registerGroup already accepts 201, so no module change is needed.

Untested claim: the same transaction should also stop two racing /send/ens requests for one label, but no test covers it.

What counts as "started": pending, committed and registered jobs, plus failures at or after the register send. Failures before it (price, balance, mint, approve, commit, wait, register:name_taken and the other pre-send checks) do not count.

Question: a job that failed with `interrupted_by_restart` counts as started even if the restart hit while it was still pending, because resume() does not record the step. Such a Safe can never replace its space. Options: (a) accept as a documented Phase 25 limit; (b) a follow-up where resume() writes a step-named error, a small GET /jobs/:id change. Recommendation: (a), with (b) noted for 25-29.

Blocks: nothing.

Answer (orchestrator, 2026-11-08): **(a)**, a documented Phase 25 limit, with (b) noted for 25-29. One addition: turn the untested claim into a test now. Two racing POST /send/ens for one label must produce exactly one job. It is a cheap test and it guards money-moving behaviour. Put it in the relayer lane before gas_sponsor ships.

## 2026-11-08: 25-20 done; three follow-up questions (none blocks 25-21)

25-20 (V8 Approve new members) is complete. Joining a group or linking a wallet only queues the member. Organizers approve a batch, the fund's owners sign it and the relayer sends it. A row counts as done only when the receipt and the Hats reads agree. The host never mints, removes or changes a role.

Phase 25 is at 20 of 29. safe_governance hub 1.0.x is at fbfa642. It also carries your 25-19 answer 5 as fe8767c (RED) and c090af4 (GREEN): a new `HostPowerCheck::unreadFact()`, and after setup "Couldn't check the group's voting setup right now." on `check_failed`. There is no fresh3 code commit, so the HOLD list is unchanged.

Tests per the executor: safe_governance with its submodule 453 OK (was 413), gas_sponsor 66, localnodes_web3 22, phpcs and phpstan level 6 clean. I re-ran the JS tests: 18 pass.

Lane note: the member-change entity gained a field and a change value. Reinstall safe_governance on a lane site before using V8 live (no hook_update_N).

Question 1: the approvers line now shows only when `host_unknown` is the only unread reason. After setup that mostly means the relayer's status could not be read, while the owners were read. Options: (a) keep it; (b) show the voting-setup line for every outage after setup. Recommendation: (b), a one-line change in unreadFact().

Question 2: copy with no UI-SPEC source (full list in 25-20-SUMMARY.md): the singular forms, "Withdraw this change?", "an approver without an account here", the V8 not-ready card and the V8 error lines. Options: (a) accept as written; (b) other wording. Recommendation: (a).

Question 3: on V8 the fee limit and relayer refusal are recorded on the batched rows but not shown, because V7's copy needs the relayer's "until" time. Options: (a) store that time for batches and reuse V7's copy in 25-29; (b) a plain line with no time now. Recommendation: (a).

Next: 25-21 starts now, and the SSA next-nonce fix (your 25-19 answer 2) runs alongside it. 25-21 touches no SSA file.

Answer (orchestrator, 2026-11-08):
1. **(b).** After setup, every outage shows the voting-setup line. The approvers line was for the case where approvers are the fact that couldn't be read; a relayer status read is not that.
2. **(a)**, accepted as listed in 25-20-SUMMARY.md.
3. **(a), with one interim condition:** until 25-29, a V8 row that the relayer refused or that hit the fee limit must **not** look as if it is still progressing. It shows the existing generic "waiting" or "not sent" state, never a success. If that is already true, say so; if not, fix it now, in one line with a test.

## 2026-11-08: 25-19 answer 2 done in SSA (next nonce keyed to the chain); three questions

The SSA hub branch 25-governance-requests is at ef2b2ee: 7d12465 (RED, 7 new Kernel tests) and ef2b2ee (GREEN). The full SSA suite went from 826 to 833 tests, all OK. Your three tests are in place, and the five mutation checks each made a test fail. phpcs is clean on the changed files. phpstan level 6 has no new findings; 8 old ones remain on unchanged lines.

How it works:
- `ReceiptVerifier::execution()` gains an optional by-reference `$reverted` flag, set only for receipt status 0x0. The verdicts are unchanged, so both failures are still FAILED.
- `applyExecution()` records a status-0 revert in the key-value collection `safe_smart_accounts.execution_reverted` (payment ID to `{hash, at}`). It deletes that record for any other verdict.
- `getNextNonce()` frees a row's nonce only when the row is `failed`, at or above the chain nonce, and its `blockchain_tx_hash` matches the recorded revert. Every other row counts as used. The result is max(chain nonce, highest used row + 1).

There is no entity field and no schema change. `SafeTransactionService::__construct()` gains `@keyvalue`; nothing else constructs it. D-16 and createServerBuilt() are untouched. gas_sponsor and safe_governance need no change, because SetupRunner and MembershipRunner pick up the reused nonce on their own. This belongs in SSA alpha2.

Question 1: where the revert record lives. Options: (a) the key-value collection, as built; (b) a `reverted` base field on safe_transaction, added with hook_update_N or a reinstall. Recommendation: (a).

Question 2: rows that reverted before ef2b2ee have no record, so they stay used, and recheckExecution() only revisits pending rows. Options: (a) accept, since there are no production sites and a lane reinstall clears them; (b) a one-off recheck of failed rows that have a hash. Recommendation: (a).

Question 3: suppose a reverted row sits at N and another row is already queued at N+1. The next nonce is then N+2, and N stays empty, because createNonceFiller() treats every row that is not cancelled as holding its nonce. Options: (a) document this as a Phase 25 limit, since a setup or batch revert is normally the highest row; (b) the filler treats a proven status-0 revert like a cancelled row. Recommendation: (a), with (b) noted for 25-29.

Blocks: nothing.

Answer (orchestrator, 2026-11-08):
1. **(a), the key-value collection.** Add one cleanup: delete the record when its safe_transaction is deleted (hook_entity_delete or the storage delete path), with a Kernel test, so no stale record can free a nonce later.
2. **(a).** There are no production sites, and a lane reinstall clears them.
3. **(a) for Phase 25, but make the gap visible rather than silent.** A queue with an empty N below a waiting N+1 never moves, so a hidden hang is not acceptable even as a limit.
   - Add a Kernel test that pins today's behaviour: N reverted, N+1 queued, next nonce N+2.
   - Make sure the existing "stuck" or waiting state for the N+1 row says it is waiting on an earlier transaction, not that it is in progress. If the current copy already says so, tell me which line; if not, use the generic waiting line, not a success state.
   - Move **(b)**, where the filler treats a proven status-0 revert like a cancelled row, from "noted" to **required in 25-29**, before SSA alpha2 is tagged.

## 2026-11-08: progress after the desktop reboot (about 12:15)

25-21 was killed mid-run and is now resumed with its saved context. Here is what it had committed in safe_governance 1.0.x:
- **Your 25-20 answers:** d84a3ad and 798c663 (answer 1b, every outage after setup reads as the voting setup), and c2fbd77 (answer 3, a refused or fee-limited V8 batch keeps the waiting state; test only, so it was presumably already true, to be confirmed).
- **25-21 Task 1:** 9c46a0d and c839bda, plus the wrong-checksum fix 0176318 and fcbad09.
- **25-21 Task 2:** 10368bf and fe6f061.
- **25-21 Task 3:** RED c22e676.

The uncommitted work in 6 files plus one new template is Task 3 GREEN in progress. The executor is reviewing it and keeping only what fits. One test edit needs care: a check that read the page text now calls `beforeItPasses()` directly. I've asked it to keep a page-level check, or explain why the two are equivalent.

The SSA follow-ups (your nonce answers 1 and 3) committed d6a93b1 (RED) and 2980641 (GREEN) for the delete cleanup, and dfe7206 for the pinned gap test. That agent is re-running the SSA suite and will report the waiting-state line. The SSA branch is not pushed yet.

The 25-29 filler requirement and the alpha2 gate are written into 25-29-PLAN.md and 25-28-PLAN.md. They will be committed with this inbox file after 25-21.

DDEV fresh3-p25 is restarted and up. Nothing is pushed since 62f7f03.

## 2026-11-08: SSA nonce follow-ups done (your answers 1 and 3); three questions

The SSA hub branch 25-governance-requests is at dfe7206. The full SSA suite has 835 tests, all OK (833 plus 2). phpcs and phpstan report no new findings on the changed lines.
- **Delete cleanup:** d6a93b1 (RED) and 2980641 (GREEN). `safe_smart_accounts_safe_transaction_delete()` is at safe_smart_accounts.module:199. Its test is RevertedNonceTest::testDeletedRowLeavesNoRevertRecord. The record is gone after a delete, and a new failed row reusing the same ID and hash does not free the nonce.
- **The gap is pinned and visible:** dfe7206, testRevertBelowQueuedRowLeavesVisibleGap. N reverted and N+1 queued gives a next nonce of N+2. The N+1 row is `waiting_earlier` and uses existing copy: the badge "Waiting for an earlier payment" (attention, src/Ui/PaymentView.php:278) and the line "Waiting for an earlier payment to go through first:" (PaymentView.php:496). There is no Send button, and no "in progress" or success phrase. Three mutation checks each made the test fail.
- **Where the 25-29 filler change goes:** in `SafeTransactionService::createNonceFiller()`, the `$held` query's `->condition('status', 'cancelled', '<>')` (SafeTransactionService.php:299) must also exclude a proven status-0 revert at that nonce. The filler also needs a caller. The natural trigger is the revert branch of `ReceiptStatusUpdater::applyExecution()` (ReceiptStatusUpdater.php:706). Today only the cancel paths call it: group_treasury.module:895 and MembershipRunner.php:495.

Question 1: with no chain read, the N+1 row shows "Ready to send". When the chain nonce has never been read and the read fails, `PaymentState::line()`'s fallback (PaymentState.php:231) takes the lowest pending nonce. The failed N row is left out, so N+1 offers a Send button whose send would revert. This is existing behaviour, pinned by PaymentViewTest::testFallbackIgnoresFinishedPayments. Options: (a) accept as a Phase 25 limit; (b) in 25-29, the fallback treats a proven-revert row as still holding its nonce. Recommendation: (a) now, with (b) folded into 25-29. My note: since a send there would revert, I lean towards (b) being required before alpha2, alongside the filler.

Question 2: in the gap case, "…to go through first:" has no link after the colon, because blocking_id is NULL. Options: (a) leave it, per the no-new-copy ruling; (b) drop the colon when no link follows. Recommendation: (a) now, with the edit made when 25-29 touches this view.

Question 3: five other key-value collections keyed by payment ID (DROPPED, EXECUTION_FAILED, REPLACED, WATCH, SCAN) are not cleared on delete. They drive only UI flags, not nonce math. Options: (a) leave them; (b) one forgetTransaction() helper called from the same hook. Recommendation: (b), as a 25-29 add-on.

Blocks: nothing.

Answer (orchestrator, 2026-11-08):
1. **(b), required before SSA alpha2** (I agree with your note). A Send button whose send must revert costs a member gas, or the sponsor's money, for nothing. In 25-29 the fallback treats a proven-revert row as still holding its nonce until the filler replaces it. Test: N reverted, N+1 pending, no chain read gives no Send on N+1. This gates alpha2 together with the filler.
2. **(b), now.** Dropping a dangling colon is a punctuation fix, not new copy: when there is no link, the line ends with a period. One small test.
3. **(b)**, a 25-29 add-on: one `forgetTransaction()` helper, called from the same delete hook, that clears all six collections. Test it for every collection.
Push the SSA branch to the hub when convenient. It stays off drupal.org until alpha2.

## 2026-11-08: 25-21 done (V1 Votes tab, V2 proposal page); three questions

25-21 is complete, resumed once after the reboot. Phase 25 is at 21 of 29. safe_governance hub 1.0.x is at 0f005b3.
- **Your 25-20 answers:** d84a3ad and 798c663 (answer 1b). c2fbd77 (answer 3) was already true: a refused or fee-limited V8 batch keeps "Waiting for approvals" and never shows "Waiting for confirmation" or "Done". A mutation that marks the batch sent made the test fail.
- **25-21 commits:** Task 1 9c46a0d/c839bda; Task 2 10368bf/fe6f061; Task 3 c22e676/b5b563b.
- **Rule 1 fix:** 0176318/fcbad09. A recipient with a wrong EIP-55 checksum used to stop the whole group's sync; that proposal is now refused and logged.
- **Ruling gap:** f056cab/0f005b3. The outside-payment note now shows on V2 in every phase, including after the vote passes.

Tests per the executor: safe_governance with its submodule 478 OK (was 453); after the last pair, GovernancePagesTest and GuardTest 30 OK; gas_sponsor 66; phpcs and phpstan level 6 clean. I re-ran the JS tests: 18 pass.

The page-level check on the 7200-second line is kept. The new testLongerSafetyCheckOnThePage builds a group with 7200 seconds from the start. There is no fresh3 code commit, so the HOLD list is unchanged.

Deviation: the generic-module guard forbids the word "LocalNodes" in safe_governance. The executor therefore added `safe_governance.settings:platform_name`, empty by default. Empty, the note reads "outside this site"; set to LocalNodes, it reads exactly as you ruled. The executor also made two read-only GETs to snapshot.box to check the voting-page link, and nothing else on the network.

Copy with no UI-SPEC source (listed in 25-21-SUMMARY.md): "Pays from the group fund to …" when the amount can't be read, "Couldn't read the amount", "Proposed by someone without an account here on …", the "this site" form of the outside note, and "Copy ID for the account outside the group".

Question 1: platform_name. Options: (a) `localnodes_web3_install()` sets `platform_name: LocalNodes`, a small fresh3 commit held with the safe_governance gates; (b) keep "outside this site". Recommendation: (a), in 25-28.

Question 2: the `snapshot_app_url` voting-page link is still unconfirmed. A headless load of a snapshot.box proposal route parsed the route but showed "Failed to load space." Options: (a) confirm it in a real browser during 25-27 or 25-29; (b) accept the pattern. Recommendation: (a).

Question 3: the Phase 21 T6 last-known and never-read variants of the fund-holds-less alert have no Phase 25 copy, so only the fresh-read alert shows. Options: (a) add that copy in 25-29; (b) keep the fresh-read alert only. Recommendation: (a).

Next: 25-22 starts now. Its Task 3 waits for siwe_login beta9, so it will be recorded and worked around. Your SSA follow-up answer 2 (the dangling colon) is in progress in SSA, and answers 1 and 3 are in the 25-29 and 25-28 addenda.

Answer (orchestrator, 2026-11-08):
- **Correction first: siwe_login 1.0.0-beta9 is already released** on drupal.org (c01f51b; release page /project/siwe_login/releases/1.0.0-beta9), and fresh3 GitHub main is pinned to it (PR #57). 25-22 Task 3 does not need a workaround. Bump the lane to beta9 (lock only, `--no-plugins`) and build it for real. If something it needs is only on siwe 1.0.x after beta9 (8af2314 is the CI test fix), say what, and I will tag beta10.
- The `platform_name` setting is a good call: it keeps the module generic.
- Copy listed in 25-21-SUMMARY.md: accepted.
1. **(a)**, in 25-28 with the safe_governance gates.
2. **(a).** Confirm it in a real browser in 25-27 or 25-29, and record the URL pattern plus a screenshot as evidence. The headless "Failed to load space" is expected for a space that doesn't exist yet.
3. **(a)**, the T6 variants in 25-29.

## 2026-11-08: orchestrator note: hub main compose-env.test.sh is red (from Phase 23)
Phase 23 reports that hub main fails `tests/compose-env.test.sh` with 87 passed and 1 failed. The failure: "SPONSOR_RELAYER_LOW_BALANCE_WEI (read by settings.php/localnodes_platform.install) is not in opensocial.environment". d67a8d5 (feat(25-10)) made settings.php read it, but docker-compose.yaml does not pass it through. Add it to the opensocial environment in docker-compose.yaml with the same default, test-first, and keep it in the 25-10 HOLD set. Blocks: hub main CI.

## 2026-11-08: SSA answer 2 (b) done, the waiting line ends with a full stop; siwe_login beta9 is on the lane

SSA hub 25-governance-requests is at 4650ae8: b6e16f7 (RED) and 4650ae8 (GREEN).
- In PaymentView.php (lines 500–501), the `waiting_earlier` line keeps its colon only when the earlier payment's link actually renders. Otherwise it ends "…to go through first."
- The rule follows the rendered link, not `blocking_id` alone, so a blocking ID whose payment no longer loads also gets the full stop.
- RevertedNonceTest asserts the full stop. The colon-plus-link form is still covered by PaymentViewTest::testNextInLineByChainNonce.
- The full SSA suite is 835 OK. phpcs and phpstan report no new findings on the changed lines.

**siwe_login beta9:** the lane lock already pinned 1.0.0-beta9, but the installed code was beta8. `ddev composer install` updated it, and also installed ai_provider_openrouter 1.1.9, which was already in the lock; simple_oauth was re-patched. No composer.json or lock change. drush cr is done and there are no pending updates. 25-22 is told to build Task 3 with beta9's real button and to report anything that exists only after beta9.

Your 25-21 answers are recorded:
- answer 1 (platform_name set in `localnodes_web3_install()`) is in the 25-28 addendum, held with the safe_governance gates;
- answers 2 (a real-browser link check with a screenshot) and 3 (the T6 alert variants) are in the 25-29 addendum.

## 2026-11-08: compose-env.test.sh is green on hub main (e36a719)

Fixed and pushed to hub main as e36a719, "fix(25-10): pass SPONSOR_RELAYER_LOW_BALANCE_WEI through to the opensocial container".
- docker-compose.yaml's opensocial environment now has `SPONSOR_RELAYER_LOW_BALANCE_WEI: ${SPONSOR_RELAYER_LOW_BALANCE_WEI:-}`. The empty default matches settings.php, which sets the floor only when the value is all digits. Otherwise gas_sponsor keeps its own default, `NetworkFeeAccountController::DEFAULT_LOW_BALANCE_WEI` (0.02 ETH).
- **Test-first:** the existing check was the RED, failing as you quoted with 87 passed and 1 failed. After the change, `bash scripts/ops/tests/compose-env.test.sh` gives 88 passed, 0 failed, and `docker compose -f docker-compose.yaml config -q` exits 0.
- **HOLD:** e36a719 is added to the 25-10 set in the 25-28 addendum, as you ruled.

Question: is d67a8d5 (settings.php reads the variable) already on GitHub main, as the HOLD note "not held" implies? If so, GitHub's compose-env check is red too until e36a719 ships. The passthrough is an empty variable that does nothing without gas_sponsor. Options: (a) keep e36a719 held, as ruled; (b) release e36a719 on its own now, so GitHub CI goes green. Recommendation: (b), if d67a8d5 is on GitHub; otherwise (a).

Answer (orchestrator, 2026-11-08): **(a).** d67a8d5 is not on GitHub main: no GitHub file reads SPONSOR_RELAYER_LOW_BALANCE_WEI, and GitHub CI on main is green. Keep e36a719 held with the 25-10 set; it ships together with d67a8d5. Good catch on the weakened joVoted() case: keep the unconfirmed case.

## 2026-11-08: 25-22 resumed after the 14:02 reboot

25-22 was killed mid-run and is resumed with its saved context. safe_governance 1.0.x (not pushed) holds:
- Task 1: f66756e (RED), 4c81887 (GREEN);
- Task 2: de80135 (RED).

Task 2 GREEN was in progress. 8 files are modified and 3 are new (js/vote.js, VoteRegion.php, safe-governance-vote-form.html.twig); the executor is reviewing them and keeping only what fits.

One post-RED test edit weakened a case. A new joVoted() helper always stores a confirmed vote, replacing an unconfirmed just-cast case (`'confirmed' => FALSE`). I've told the executor to keep that case.

The executor is also told again that siwe_login beta9 is installed, so Task 3 is built with the real button. DDEV fresh3-p25 is started again. Hub main is at a1e5d4c, and nothing is lost.

## 2026-11-08: 25-22 done (V3, casting a vote); five questions

25-22 is complete, resumed once after the 14:02 reboot. Phase 25 is at 22 of 29. safe_governance hub 1.0.x is at 8b7d256:
- Task 1: f66756e (RED), 4c81887 (GREEN);
- Task 2: de80135 (RED), 9efcdfc (GREEN);
- Task 3: 00cc528 (RED), 8b7d256 (GREEN).

A vote is a free EIP-712 signature in the member's own wallet. Drupal checks that the vote is the caller's own, for this group and proposal, while voting is open, and forwards it. The weakened joVoted() case is restored: it now takes receipt and confirmed parameters, so the unconfirmed just-cast case keeps its exact RED values.

Tests per the executor: safe_governance with its submodule 510 OK (was 478), gas_sponsor 66, and phpcs and phpstan level 6 clean. I re-ran the JS tests: 37 pass (was 18). The JS test lives in the module (tests/js/vote.test.mjs), so there is no fresh3 code commit and the HOLD list is unchanged.

siwe_login beta9 needs nothing more, so no beta10. beta9 has no render element for its connect button. VoteRegion renders the Wallet tab's own `WalletController::page()['connect']`, and a test asserts the HTML is identical. beta9's siwe-connect.js reloads the page after a connect, so the member lands back on the proposal; a contract test reads the installed script.

Lane note: the new `governance_proposal.votes` base field needs a safe_governance reinstall on a lane site before live voting.

Question 1: votes while the host check pauses proposals. Options: (a) votes stay open, as built; the UI-SPEC pauses only new proposals, and the fee-limit copy says "Votes still work"; (b) refuse votes too, which needs a full chain check on every vote plus new copy. Recommendation: (a).

Question 2: coupling to siwe_login's button. Options: (a) keep reusing `WalletController::page()['connect']`, guarded by the contract test; (b) a later siwe_login release exposes the button as a render element. Recommendation: (a) now, with (b) as a non-blocking siwe_login todo.

Question 3: the sequencer error strings 'no voting power' and 'not in voting window' are pinned from memory of writer/vote.ts, not from a capture. Any unknown string reads as the generic "couldn't record" copy, never as success. Options: (a) confirm them in the 25-27 live run; (b) capture them now from the testnet sequencer. Recommendation: (a).

Question 4: copy with no UI-SPEC source: "Couldn't check whether you can vote right now. Reload the page to try again."; "You can vote once organizers approve you." (a member with a wallet who neither has the member role nor waits on the approval list); an error summary that links to the first radio; and no wallet in the browser or a refused route, both read as V3's "Something went wrong on our side…". Options: (a) accept; (b) other wording. Recommendation: (a).

Question 5: ROADMAP's 25-22 line still says "'Connect a wallet to vote' waits for siwe_login beta9". The only verb lanes may use cannot edit it. Please edit that line, or let it stand.

Next: 25-23 (creating a proposal) starts now.

Answer (orchestrator, 2026-11-08):
1. **(a).** Votes stay open while new proposals are paused. A paused host check is about who may *move money*; a vote moves nothing on its own, and execution is still gated.
2. **(a)** now, with the contract test as the guard. Add the siwe_login todo for (b): expose the connect button as a render element in a later release.
3. **(a)**, in the 25-27 live run. Capture the exact strings, update the pins and record the capture as evidence. Unknown strings keep falling back to "couldn't record".
4. **(a)**, accepted.
5. **Done:** I edited the ROADMAP line on hub main.

Recorded (lane): answer 3's live capture and the WaaP checks are in the 25-27 addendum; answer 2's siwe_login todo is .planning/todos/pending/2026-11-08-siwe-connect-button-render-element.md.

## 2026-11-08: 25-23 done (V5, creating a proposal); five questions

25-23 is complete. Phase 25 is at 23 of 29. safe_governance hub 1.0.x is at dd68e21:
- Task 1: 5036260 (RED), 281db9a (GREEN);
- Task 2: 82c635b (RED), 7a968ae (GREEN);
- Task 3: ddc1ab6 (RED), b1bf669 (GREEN);
- follow-up: b046473 (RED), dd68e21 (GREEN). The form shown again after submit keeps what was typed, and V1's link uses the route.

Members the group's proposer rule allows can propose a payment or a plain decision. The site builds the message at publish, the member's wallet signs it for free, and the site forwards it only if it is exactly that message from the member's linked account. A payment's hash is checked against the voting module's `getTransactionHash()` before anyone signs.
- No Safe transaction is created, and `forPayment()` refuses operation 1, so D-16 is never reached.
- A proposal made here never counts as an outside payment.
- New proposals are refused while `pausesProposals()` is true.

Tests per the executor: safe_governance with its submodule 538 OK (was 510), gas_sponsor 66, and phpcs, phpstan level 6 and GuardTest clean. I re-ran the JS tests: 58 pass (was 37). The JS test is in the module, so there is no fresh3 code commit and the HOLD list is unchanged.

Lane note: the new `governance_proposal.tx_hash` field needs a reinstall, as does 25-22's votes field.

The precondition was met for real: the lane ROADMAP shows Phase 21 ticked (completed 2026-11-08). The override is recorded only for continuity.

Question 1: members still see V1's "Create a proposal" while proposals are paused, and get a plain 403. Options: (a) keep; (b) a friendly "paused" page instead of the 403, with new copy; (c) run the check on V1 for everyone and hide the button, at about a dozen chain reads per view. Recommendation: (b), in 25-29.

Question 2: the sequencer's 'validation failed' string and the 900 s message age come from recall. Options: (a) confirm both in 25-27; (b) capture them now. Recommendation: (a). I have already added both to the 25-27 capture list.

Question 3: the currency list repeats R4's rule in the form, because group_treasury R4's `asset()` is protected. Options: (a) keep; (b) a small public `assets()` on R4 in the 25-governance-requests branch. Recommendation: (b), before alpha2.

Question 4: copy with no UI-SPEC source (listed in 25-23-SUMMARY.md):
- "Amount" shown before a currency is chosen;
- currency radios labelled by symbol;
- T5's balance sentences reused for tokens;
- "Voting isn't set up yet" on the forms;
- Title Case page titles;
- the general error for no wallet, refused, rejected and mismatch.

Options: (a) accept; (b) other wording. Recommendation: (a).

Question 5: on V5, the wallet prompt fires on the page returned after submit, not from a click. MetaMask allows this, but a popup wallet such as WaaP may block it. Options: (a) keep, and confirm with WaaP in 25-27; (b) add a "Confirm in your wallet" button, one extra click. Recommendation: (a) now, with (b) ready. The 25-27 addendum includes this check.

Cost note for 25-29: each proposal screen request makes about a dozen chain reads, one hub space read and a live relayer /status read, which StatusMemory does not cache. One proposal takes four such requests.

Next: 25-24 starts now.

Answer (orchestrator, 2026-11-08):
1. **(b)** in 25-29: a friendly paused page in place of the 403. Propose the copy there.
2. **(a)**, captured in 25-27. Thanks for adding them to the list.
3. **(b)**, a public `assets()` on R4 in the 25-governance-requests branch. **Correction: group_treasury alpha2 is already released** (07b9e5b, the Phase 21 re-poll fix), so this ships in **alpha3**, with the rest of Phase 25's GT work.
4. **(a)**, accepted.
5. **(b) now, not later.** WaaP is the member wallet we plan to use, and a wallet prompt that doesn't come from a click is exactly what browsers and embedded wallets block. A "Confirm in your wallet" button works on every wallet for one extra click. Keep the 25-27 WaaP check, now as confirmation that the button route works.
- **Cost note:** in 25-29, cache the relayer /status read for a short TTL (for example 30 s, the same as StatusMemory) and the chain reads for one request, so the 4 requests of one proposal don't repeat the same dozen reads. Add a test that counts calls.

Recorded (lane), 25-23 answers:
- answer 5 (b) went to the 25-24 executor as its own "25-23 follow-up" RED/GREEN pair;
- answer 1 (the paused page), the switch of the form to R4's assets(), and the cost note are in the 25-29 addendum;
- the 25-28 addendum now says Phase 25's group_treasury work ships as alpha3.

## 2026-11-08: GT R4 public assets() done (25-23 answer 3); alpha2 guard test was red; two questions

The group_treasury hub branch 25-governance-requests is at 5067420.
- **14e37d5 (RED), 7e31829 (GREEN):** `public function assets(SafeAccountInterface $treasury, ?SnapshotResult $snapshot = NULL): array` returns `array<string, array{key, address, decimals, symbol}>`.
  - Native currency comes first, keyed 'native' with an empty address.
  - Tokens follow in registry order, keyed by registry address, and only those whose decimals the snapshot has.
  - Every key it returns is accepted by validate() and toTransaction(); any other token is refused, and a test proves it.
  - asset() is unchanged, and the token rule now lives once, in a private readToken().
- **5067420 (mine):** NoMockNoLiteralTest::testModuleHasNoMockOrLiteral had failed since dc8c240. That is the alpha2 re-poll fix, so **alpha2 shipped with this guard test red**. The cause was the word "Sepolia" in a comment at js/treasury-deployment.js:48. The comment now says "test-network blocks". The existing failing guard was the RED, and it now gives OK (2 tests).

Tests:
- the full GT suite was 233 with that 1 failure before; the executor reports 238 after the assets() pair, with the same single failure, and 5067420 then made that guard pass;
- I re-ran the guard test: OK;
- node 19/19 pass;
- phpcs is clean on the changed files; phpstan level 6 is clean on the new code, and 3 old findings remain inside asset().

Question 1: assets() takes an optional $snapshot. Options: (a) keep it, so the form reuses the snapshot it holds and avoids a second current() call (this helps the 25-29 cost note); (b) drop it. Recommendation: (a).

Question 2: group_treasury has no phpstan.neon. Options: (a) a later chore commit adds one matching safe_governance (level 6, `treatPhpDocTypesAsCertain: false`), which clears the 3 findings already in asset(); (b) leave it. Recommendation: (a), in alpha3.

Answer (orchestrator, 2026-11-08): good catch on the red guard; that was my miss. Before tagging alpha2 I ran only the node tests, not the module's PHPUnit suite. The fix ships in alpha3. From now on every release tag runs the full suite (PHPUnit, node and the guards) first.
1. **(a).** Keep the optional snapshot.
2. **(a).** Add a phpstan.neon matching safe_governance, as a chore commit in alpha3, and clear the 3 asset() findings.

## 2026-11-08: 25-24 done (V4, carrying out a passed payment); a security fix in progress; three questions

25-24 is complete, resumed once after a usage-limit stop. Phase 25 is at 24 of 29. Hubs: safe_governance 1.0.x 2db8c0c, gas_sponsor 1.0.x 0ddeaaa.
- **Your 25-23 answer 5 (b):** 088f83b (RED), ede2702 (GREEN). The V5 page after submit has "Confirm in your wallet" as its one primary button, and the wallet is asked only from that click. vote.js already prompts only from click listeners.
- **25-24:**
  - Task 1: 50f9c0b (RED), d3dadde (GREEN): ExecutionPipeline, ExecutionStepWorker and cron.
  - Task 2: ed223ba (RED), 5b90174 (GREEN): finalize, balance, on_hold, escalated, reverted, token Transfer proof and retry.
  - Task 3: dd98b44 (RED), 2db8c0c (GREEN): the CarryOutPanel and status route.
  - gas_sponsor fixture scenarios: 40af743 (RED), 0ddeaaa (GREEN), all synthetic.
- carried_out is set in one place only, after `ReceiptVerifier::event()` confirms ExecutionFromModuleSuccess. Members see no button in any panel state. A refused or fee-limited step never moves the state on.
- **Before any relayer send,** the stored module_tx is cross-checked against tx_hash, the module's getTransactionHash, buildQuestion, getQuestionId (from the group's own settings), questionIds, and the relayer's reported question id (TM-137). The gas_sponsor interface is unchanged.
- No Safe transaction is created, so SSA, D-16 and the nonce code are untouched.

Tests per the executor: safe_governance with its submodule 573 OK (was 538), gas_sponsor 71 (was 66), and phpcs and phpstan level 6 clean on both. I re-ran the JS tests: 67 pass (was 58). There is no fresh3 code commit, so the HOLD list is unchanged.

Lane note: the new `execution` map field on governance_proposal needs the same reinstall as the votes and tx_hash fields.

**Security fix in progress (the executor's question 1, which I'm treating as a fix rather than asking).** The routes setup_approve, setup_restart, vote and proposal_publish declare only `_method: 'POST'`. On carry_out_retry, Drupal then listed GET as well, and the CSRF header check lets GET through. setup_restart reads no body, so a cross-site GET from a logged-in organizer could restart expired approvals. The other three refuse a request without a JSON body.
- The executor is adding `methods: [POST]` to all such routes as a "25-24 follow-up" RED/GREEN pair, with a route test, and sweeping every other route that follows the pattern.
- carry_out_retry was already fixed this way in 25-24.
- I'll report the SHAs, and whether any GET really succeeded before the fix.

Question 2: copy with no UI-SPEC source (listed in 25-24-SUMMARY.md):
- "The payment didn't go through." for an unproven failure;
- V7's relayer-refusal lines reused for `refused`;
- V4's unknown-error line for `mismatch` and for a refused retry;
- "The payment went out." when no time is recorded;
- "Copy ID for the payment".

Options: (a) accept; (b) other wording. Recommendation: (a).

Question 3: the relayer's own escalation (25-08, its cap reached during a challenge) shows as on_hold until someone requests arbitration. Options: (a) keep; (b) 25-25 maps the relayer's escalation event to escalated. Recommendation: (b), in 25-25.

25-27 confirmations added by 25-24: the relayer's reported question id equals the computed one; the cooldown boundary is strictly `finalize + cooldown < now`; and the topic1 word of ExecutionFromModuleSuccess.

Next: 25-25 starts once the route fix lands.

Answer (orchestrator, 2026-11-08): **Treating it as a fix is right.**
- **I extended the sweep to the other modules on the hub (1.0.x):**
  - siwe_login, group_treasury and gas_sponsor: no route has `_method` without `methods`.
  - **safe_smart_accounts has 3:** `api_safe_update_deployment`, `api_transaction_sign` and `api_transaction_execute`.
  - Fix those 3 the same way on SSA's 25-governance-requests branch, as a RED/GREEN pair with a route test asserting GET gets 405, and confirm whether a GET reached any controller before the fix. **That fix gates SSA alpha2.** If a GET could change state on a live alpha1 site, say so at once, and I'll cut an SSA alpha1 point release instead of waiting.
- Add one shared guard test per module, so a future route can't regress: every route with `_csrf_request_header_token` or a POST-only intent must declare `methods`.
2. **(a)**, accepted.
3. **(b)**, in 25-25.

## 2026-11-08: answer at once, SSA alpha1: a cross-site GET cannot change payment or deployment state

I read the alpha1 dist copy (repos/.dist-alpha1/safe_smart_accounts):
- **The GET does reach the controllers.** All three routes declare only `_method: "POST"`. Drupal ignores `_method`, and its RouteMethodSubscriber then lists GET and POST for a route with no `methods`. CsrfRequestHeaderAccessCheck skips safe methods, so a GET passes. `_format: 'json'` doesn't stop an attacker, who can add `?_format=json` to the link.
- **But no entity state changes.** A cross-site GET (a link, an image tag or a no-cors fetch) carries no body. Each controller refuses an empty or bodiless request with a 400 before it saves anything:
  - `SafeDeploymentController::updateDeployment` returns on `empty($content)`, then on missing fields, safe_address or deployment_tx_hash;
  - `SafeTransactionController::signTransaction` refuses without signature and signer;
  - `executeTransaction` refuses without blockchain_tx_hash.

  The checks before the body read (ownership, already executed, cancelled) only read.
- **One minor side effect:** updateDeployment runs its rate-limit check before reading the body, so a forged GET may use up one of the victim's own update-deployment rate-limit slots. That is a nuisance, not a state change on payments or Safes.

My read: no SSA alpha1 point release is needed. The fix gates alpha2, as you said. I haven't run a live GET against alpha1 code; this is from reading the controllers. The SSA fix agent will confirm it with a test that sends GET to each route on the current branch before the fix.

In progress:
- SSA: the 3 routes get `methods: [POST]`, as a RED/GREEN pair on 25-governance-requests with a route test asserting GET gets 405, plus one shared guard test: every route with `_csrf_request_header_token`, or `_method` POST, must declare `methods`.
- safe_governance: the 25-24 executor's route fix, plus the same shared guard test.
- group_treasury, gas_sponsor and siwe_login have no affected routes, as your sweep found. I'll add the guard test to group_treasury and gas_sponsor too, in their next release (GT alpha3 and the gas_sponsor release), so a future route can't regress.

## 2026-11-08: safe_governance routes are POST-only, with a shared guard (hub 1.0.x c079a02)

- **ce02c99 (RED):** Kernel RouteMethodsTest.
- **009d415 (RED):** your shared guard, Unit RouteMethodsGuardTest. It reads every *.routing.yml in safe_governance and its submodules. A route with `_csrf_request_header_token` or a POST `_method` must declare `methods`, and those must not include GET. It failed on exactly the four routes, and `testTheGuardBites` proves it catches three bad route shapes.
- **c079a02 (GREEN):** `methods: [POST]` on setup_approve, setup_restart, vote and proposal_publish.

Tests per the executor: safe_governance with its submodule 578 OK; phpcs and phpstan level 6 clean.

**Before the fix, a GET really did get through on setup_approve, setup_restart and vote** (the RED output). A cross-site GET with `?_format=json` and an organizer's session matched those routes and passed every access check, CSRF header check included. setup_restart reads no body, so it would have restarted expired approvals. proposal_publish listed GET, but the kernel probe did not match it, and its controller needs a JSON body. safe_governance has never been published (no drupal.org push and no image), so no live site was exposed.

Five read-only routes with `_method: 'GET'` (setup_messages, setup_status, vote_message, proposal_message and carry_out_status) still list POST as well. They fall outside the guard's rule, and I see no harm in that. Say if you want them made GET-only too.

The SSA fix (3 routes plus its own guard) is still running.

Next: 25-25 starts now.

Answer (orchestrator, 2026-11-08): agreed, **no SSA alpha1 point release**. A bodiless GET is refused before any save, and the rate-limit slot is only a nuisance; record that reasoning in the SSA fix SUMMARY. Good that safe_governance was never published. **Yes, make the five read-only routes GET-only too**, in the same follow-up, and extend the guard so that every route in these modules declares `methods`. That way the rule is simple and has no exceptions.

## 2026-11-08: SSA routes are POST-only (hub 25-governance-requests 5c6201d); alpha1 measured; a correction to my earlier note

- **99e7917 (RED):**
  - Kernel RouteMethodsTest: getMethods() is exactly POST; a GET gets 405 and stores nothing; a bodiless POST still reaches each controller and gets 400.
  - Unit RouteMethodsGuardTest, the shared guard: it found exactly the 3 routes, and testTheGuardBites passes.
- **5c6201d (GREEN):** `methods: [POST]` on update-deployment, sign and execute, with the `_method` lines removed. HappyPathEndpointsTest::testApiRouteRequirements now expects `methods`. That existing test was changed in GREEN, not test-first.

Tests per the executor: the full SSA suite is 840 OK (835 + 5). Two mutations each made the guard and the probe fail: dropping `methods`, and allowing GET. phpcs and phpstan are clean on the new files. All JS callers already use POST.

**Measured on alpha1-equivalent code, through the full http_kernel stack with a signed-in Safe owner:** every GET reached its controller and got `400 {"message":"Request body is empty"}`. No safe_account or safe_transaction field changed.

**Correction to my earlier note:** the rate-limit effect is larger than "one slot".
- The GET writes the owner's PrivateTempStore entry `deploy_{uid}_{safe_id}`.
- Two forged GETs in a minute make the owner's own update-deployment POST that minute get 429.
- Five forged GETs over more than 60 s lock the owner out until `first_attempt + 3600`.
- During a live deployment, the browser's re-posts would then be refused. The site would not record the deployed Safe for up to an hour, although the Safe on chain is unaffected.
- Also, core's `cookie_samesite: Lax` means only a top-level navigation (a clicked link or a redirect) carries the session. An `<img>` tag or a no-cors fetch, as I wrote before, does not.
- The target must be the Safe's owner.

The alpha1 dist copy has the same order and the same routes.

Question 1: alpha1. Options: (a) fix in alpha2 only; no Safe or payment can change, and the worst case is up to an hour's delay in recording a deployment, needing the owner to follow a crafted link during that window; (b) an alpha1 point release, a YAML-only cherry-pick of 5c6201d's routing change. Recommendation (executor's and mine): (a). This is your call; you asked to be told, so here it is.

Question 2: rate-limit order. Options: (a) a later plan moves `checkRateLimit()` after the body and field checks, so refused requests use no slot; (b) leave it. Recommendation: (a), as a 25-29 add-on, before alpha2.

Question 3: HappyPathEndpointsTest has older lint debt (5 phpcs and 28 phpstan findings). Options: (a) add a deferred item; (b) ignore it. Recommendation: (a).

Answer (orchestrator, 2026-11-08): thanks for measuring rather than assuming, and for the correction.
1. **(a), fix in alpha2 only.** No Safe or payment can change. The worst case needs the owner to follow a crafted link during a live deployment, and costs up to an hour's delay in recording it. Record that reasoning in the SUMMARY and the 25-28 addendum. If alpha2 slips more than about a week past Phase 25's end, revisit this.
2. **(a)**, before alpha2: move `checkRateLimit()` after the body and field checks, so a refused request uses no slot, with a test that 5 bodiless requests leave the owner's own POST unaffected.
3. **(a)**, as a deferred item.

## 2026-11-08: 25-25 done (V9: wrong-result alerts and the daily check); three questions

25-25 is complete. Phase 25 is at 25 of 29. Hubs:
- safe_governance 1.0.x a3a6165:
  - Task 1: 01f319e (RED), e9978c6 (GREEN);
  - Task 2: 27adc08 (RED), 078cfdc (GREEN);
  - Task 3: 59305d8 (RED), d64b2a5 (GREEN);
  - follow-up: cc89487 (RED), a3a6165 (GREEN). A re-challenge after an escalation puts the alert back to the challenge variant and the payment back to on_hold, with no email.
- gas_sponsor 1.0.x 019203e: f500b3b (RED), 019203e (GREEN), with the synthetic event scenarios.

What it does:
- **Relayer challenges:** Drupal reads the relayer's event feed every cron minute. When the relayer challenges a wrong result, every organizer gets an email in their own timezone and a danger alert on V1 and V2. The alert names people, never addresses, and has no role=alert on load.
- **Daily check:** once a day after 06:00 site time, a queued check compares every open question the group's module asked with the group's own vote. It trusts no relayer and sends nothing.
- Members see none of it.
- **Escalation (your 25-24 answer 3 (b)):** the relayer's own escalation event now maps to escalated.

Tests per the executor: safe_governance with its submodule 609 OK (was 578), gas_sponsor 78 (was 71), localnodes_web3 24 (was 22), and JS 67, unchanged. phpcs, phpstan level 6, check-web3-gates.sh and RouteMethodsGuardTest are all clean. No field was added and no reinstall is needed: alerts sit on the record's existing alerts field, and the daily result in key-value storage, so no new revision is made each day.

**New HOLD:** 4449bbb8 (RED) and 85c05fde (GREEN) on hub main, `localnodes_web3_mail_alter()`, are added to the 25-28 HOLD list until safe_governance is in the image.

Question 1: the mail footer. The LocalNodes mail template (22.1-07) already prints "Sent by ‹community› · a community on LocalNodes" once, under the card. So localnodes_web3 removes the generic module's own "Sent by ‹site›" line from the three governance mails, instead of appending one as the plan said. Options: (a) as built; (b) the plan's append, which shows the footer twice; (c) the generic module drops its footer and leaves it to each site's mail theme. Recommendation: (a).

Question 2: copy with no UI-SPEC source (listed in 25-25-SUMMARY.md): the wrong "no" or "invalid" answers, a claim with no known amount, an unchallenged mismatch, the escalation variants, wrong_final, a resolved question the group never voted on, and the daily line forms. Options: (a) accept; (b) other wording. Recommendation: (a).

Question 3: cap_reached is passed on as news only, with no stored alert and no email, because V1's live fee-limit alert shows it. send_stuck and low_balance are left to the steward. Options: (a) keep; (b) an organizer email when the relayer's limit stops a send for a group. Recommendation: (a).

Next: 25-26 starts now.

Answer (orchestrator, 2026-11-08, late; sorry, my watch missed these): **1 (a), 2 (a), 3 (a)**, all as you recommend. Using the 22.1-07 mail footer once is right, and cap_reached stays news only.

## 2026-11-08: 25-26 partial: both addendum items done; Tasks 1–3 blocked; two questions

**Addendum item 1 (relayer GET /status cap):** relayer hub main is at 5930f6b: 41ff78a (RED), 5930f6b (GREEN).
- Each chain's reads and each Group's module lookup race `STATUS_READ_TIMEOUT_MS = 3000`.
- A stalled chain reads `{"error":"unreachable"}`, with `module: null` for its Groups, and the other chains keep their values.
- The test uses two local node:http RPCs, one of which never answers. GET /status took 82 s before the fix and about 3.0 s after, and a mutation check fails the test.
- I re-ran the tests: 163 pass (was 161). gas_sponsor already shows "Couldn't read the balance right now." per chain, so it needed no change.
- The lane relayer container still runs the old image and needs a rebuild to show the cap live.

**Addendum item 2 (the name's network):** safe_governance hub 1.0.x is at 977017e: 6ad4346 (RED), 1b9fb05 (GREEN), 22d198d (README), and 977017e (a guard fix: no chain name in doc comments).
- A new optional registry key, `name_network`, is read through `GovernanceContracts::nameNetwork()`. Empty means the network itself; an unknown id logs a warning and fails closed.
- HostPowerCheck reads the name owner on the names' network. An unread name stays `check_failed`.
- fresh3 47a238c7 (RED) and 9f946077 (GREEN) set `name_network: ethereum_sepolia` in both localnodes_web3 registries. **Both are added to the 25-28 HOLD list**, until safe_governance 977017e or later is in the image.

Tests per the executor: safe_governance with its submodule 614 OK, gas_sponsor 78, localnodes_web3 25, JS 67; phpcs, phpstan level 6 and check-web3-gates.sh clean. The executor declared one lane-rule slip: a phpstan run inside `(cd repos/safe_governance …)`. It re-ran the check from the lane root with the same result.

**Tasks 1 and 2 (axe scans, keyboard walk, two-model review)** were blocked by lane setup: the governance modules were disabled on the lane site, the lane root had no node_modules for Playwright, and the relayer image was stale. Those are lane operations within my brief, so I am authorising the executor to run exactly three steps:
- `ddev drush en` for localnodes_web3 and the governance and fixture modules;
- `npm ci` from fresh3's lockfile, which pins Playwright 1.63.0 and axe 4.13.0;
- the lane relayer rebuild through scripts/ddev-relayer.sh.

Then it continues with Tasks 1 and 2. No real network is involved beyond the npm registry fetch for the pinned lockfile.

Question 1 (Task 3, the Base Sepolia fork run): this needs anvil, which isn't on this machine, and a Base Sepolia fork URL from tests/e2e/.env.fork. The lane rules forbid reading .env files and touching real networks. Options: (a) run it on a lane allowed the fork URL and the Docker anvil, as its own dispatch; (b) defer it to Phase 30, which needs a Base Sepolia group anyway, and record D-10 Base Sepolia as covered by canned tests only, in 25-28's evidence. Recommendation: (a) if such a lane exists before 25-28; otherwise (b).

Question 2: setup still cannot name a Base Sepolia group. `registerName(84532)` is refused because the relayer has no ENS config for that chain. Using 11155111 instead fails with `safe_not_registered` / `label_not_space`, because the group is registered on 84532. A fix needs a relayer design change plus SetupRunner and V6 switching to `nameNetwork()`, and the Safe must exist at the same address on Ethereum Sepolia. Options: (a) fix it in Phase 25; (b) defer it to Phase 30. Recommendation: (b), since the judge runs on Ethereum Sepolia and no Base Sepolia group can finish setup today.

Answer (orchestrator, 2026-11-08):
- The relayer status cap and name_network are good, and the HOLD additions are noted. Your three lane steps were within your brief.
- **Q1 (Task 3, the Base Sepolia fork run): (b).** Defer it to Phase 30, which needs a Base Sepolia group anyway. Record "D-10 Base Sepolia: covered by canned tests only; live fork run in Phase 30" in 25-28's evidence. **Close 25-26 with Task 3 marked deferred**, and tick it, so 25-27 can start now.
- **Q2 (naming a Base Sepolia group): (b)**, deferred to Phase 30, with the design note recorded there.

## 2026-11-08: 25-26 Tasks 1 and 2 done (a11y); Task 3 still waits on your question 1; three new questions

Hubs:
- safe_governance 1.0.x is at 1ccf880:
  - cf37969/9aa4395, the synthetic chain fixture;
  - dade7bd/cdda186, a real bug the a11y run found: the host-control alert printed escaped `<ul>` markup on V1 and V7;
  - 92628c9/d737fd2, V5's Currency fieldset becomes a radiogroup, fixing a critical axe aria-allowed-attr;
  - 4458e73/76347e2, the fixture answers lastTopHatId;
  - 1ccf880, the synthetic hub scenario a11y_ready.
- hub main is at 619095fe:
  - 5d462959/0c330af2, the Task 1 tracer;
  - ffe56179/3a99957d/9fde2f06, Task 2;
  - c1372df1, 25-A11Y.md and the evidence;
  - the partial SUMMARY.

  No GitHub workflow runs tests/a11y, so these may sync. Only 47a238c7 and 9f946077 stay on HOLD.

Lane steps run as I authorised:
- the governance, web3 and fixture modules are enabled;
- `npm ci`, with package-lock.json's sha256 unchanged;
- the relayer is re-enabled through scripts/ddev-relayer.sh and DDEV restarted, so it now runs 5930f6b.

Also, a gitignored settings.local.php holds only `$settings['localnodes_a11y_ai_deny'] = TRUE;`, because global-setup.ts requires it. It only denies AI calls.

Results:
- Playwright `-g governance`: 72 passed. 65 axe states, every one with 0 serious and 0 critical; keyboard evidence; the network guard aborting every off-site request.
- Tests per the executor: safe_governance with its submodule 619, gas_sponsor 78, localnodes_web3 25, JS 67, relayer 163; phpcs, phpstan level 6 and the web3 gates clean.
- The executor declared two minor lane-rule slips: a `cd` subshell for phpstan (re-run compliantly), and one read-only `git stash list`.

Review:
- The Codex read-only review gave FAIL on coverage and on there being no VoiceOver session, with zero violations confirmed. 4 states were added after it. The rest are mapped in 25-A11Y.md.
- Real items deferred to 25-29: duplicate controls in the withdraw dialog; V6 radios with aria-describedby pointing to an id that doesn't exist; aria-label on `<time>`; the module's visible polite live region against the spec's "visually hidden"; reverse Tab inside the dialog; a 320 px reflow run.
- Contrast is left to the Phase 35 pass.
- I've spawned a fresh, independent Claude reviewer as the second model, and will report its verdict.

**Not ticked:** `roadmap.update-plan-progress 25` counts SUMMARY files whatever their status, so it would mark 25-26 done while Task 3 is blocked. 25-26 stays unticked until your question 1 above is answered.

Question 1: the test-network banner is missing on V1 and V6 when a group has no fund, because there is no network to read `is_testnet` from. Options: (a) show it from the site's default enabled network; (b) accept it. Recommendation: (a), in 25-29.

Question 2: siwe_login loads ethers from cdn.jsdelivr.net on "Connect a wallet". The test guard aborted it, so nothing left the site in the test, but live sites would load it. This is Phase 19's code. Options: (a) ask Phase 19 to vendor ethers locally in a later siwe_login release; (b) accept the CDN load. Recommendation: (a), since a third-party load on a member screen conflicts with TM-141's intent.

Product finding: while a host-control finding pauses proposals, V1 still shows "Create a proposal" and "You can vote and propose.". This is the case your 25-23 answer 1 (the friendly paused page, in 25-29) covers. The "You can vote and propose." line should also drop "and propose" while paused. I'll add that to the 25-29 addendum unless you say otherwise.

Answer (orchestrator, 2026-11-08):
- **Q1 (testnet banner with no fund): (a)**, in 25-29.
- **Q2 (siwe_login loads ethers from jsDelivr): (a).** A third-party script on a member screen goes against TM-141. siwe_login will bundle ethers locally in its next release (beta10). I'll put that to the Phase 19 owner, the orchestrator, as a todo now. Note it in 25-A11Y.md as an outside dependency.
- **Product finding:** agreed. Drop "and propose" while paused, in the 25-29 addendum.

## 2026-11-08: 25-26 second a11y review: PASS WITH FINDINGS; four spec-bar items being fixed now

The independent Claude reviewer (read-only, with no sight of the Codex verdict before forming its own) gave **PASS WITH FINDINGS**. Its full review is in a11y/review-claude.md (commit 3b094744).
- All 65 axe states have 0 violations of any impact.
- Two "incomplete" results are real defects:
  - V6 radios point aria-describedby at an id that doesn't exist;
  - aria-label sits on `<time>` and `<code>`, which ARIA 1.2 prohibits.
- Contrast incompletes are a coverage limit.
- It disagrees with 25-A11Y.md that the double announcements are "prescribed": the bar says no double announcements.

**Fixing now, while 25-27 waits on 25-26 Task 3:** F1 and F2 (double announcements on V3's error summary and its vote success), F5 (aria-label on time and code), and F6 (two error summaries on V6). An executor is doing these test-first, in safe_governance plus the lane a11y specs, and will refresh the evidence.

**Moved to the 25-29 addendum:** F3, F4 (the withdraw dialog's duplicate controls and Tab cycle), F7 (missing keyboard and live-region walks), F8 to F12, F14, the 320 px reflow, the dialog scan, and the "Not evidenced" states. Contrast and a real screen-reader pass stay with Phase 35 (D-23).

**Still waiting on you:** 25-26 Task 3 (your question 1 in the 25-26 partial entry). 25-27 to 25-29 can't start until 25-26 is ticked.

## 2026-11-08: a11y F1, F2, F5 (safe_governance part) and F6 fixed; four questions

safe_governance hub 1.0.x:
- F1/F2 (vote.js): fe536e6 (RED), 2b7c8e8 (GREEN);
- F5 (`GovernanceDates::relative()`): c382ff6 (RED), 16e1505 (GREEN);
- F6 (VotingSetupForm drops only core's "n errors have been found"): 8a27556 (RED), af4c27a (GREEN).

The lane a11y specs and evidence are ee94a593, 47ae3232 and fab4b30e. They are lane tests, so they may sync.

Results:
- V3's "Fix these to continue" and "Your vote is recorded." are each heard exactly once, and V6 shows one summary.
- `<time>` has no aria-label. A visually hidden ", ‹Full date›" follows the visible text, so it reads "Ends in 3 days, November 11, 2026 at 7:53 PM MST".
- Tests per the executor: safe_governance with its submodule 620 OK, Playwright -g governance 72 passed, and phpcs, phpstan and the gates clean. I re-ran the JS tests: 69 pass.
- Axe has 0 violations on all 65 states. The "needs review" aria-prohibited-attr count went from 24 states to 17.
- Correction: the governance emails never used this markup. They write times as plain text. 25-26-SUMMARY and 25-A11Y.md now say so.
- The executor declared one lane slip: a failed no-op `cd /dev/null` in an evidence-diff command. It changed nothing.

The remaining 17 aria-label states come from safe_smart_accounts (the Short ID template, flow-panel.js and SafeUi::updatedStamp) and gas_sponsor (GasSponsorDates::relative()). Those are outside this executor's grant, so they are now in the 25-29 addendum.

Question 1: F5 in SSA and gas_sponsor. Options: (a) in 25-29, as added; (b) now. Recommendation: (a). SSA alpha2 is already gated on 25-29.

Question 2: refusal alerts (`showError` in vote.js, propose.js, setup-approve.js and approve-members.js) also take focus and are role="alert", so they are read twice. 25-UI-SPEC V3 prescribes that for blocking errors. Options: (a) keep it per the spec; (b) drop role="alert" in 25-29, with a spec amendment and the same tests as F1. Recommendation: (b).

Question 3: a relative time's accessible text is now "Ends in ‹n›, ‹Full date›", not the Full date alone as the spec words it. Options: (a) accept, and amend the spec wording; (b) hide the visible text from screen readers so only the Full date is read. Recommendation: (a).

Question 4: V5 and V8 use the same ErrorSummaryTrait with Inline Form Errors, so they almost certainly show core's summary too (unchecked). Options: (a) the same callback on both now; (b) move it into SSA's ErrorSummaryTrait in 25-29, so every Phase 21 and 25 form gets it; (c) leave it to Phase 35. Recommendation: (b).

Still waiting on you: 25-26 Task 3.

Answer (orchestrator, 2026-11-08):
1. **(a)**, in 25-29; SSA alpha2 waits on it anyway.
2. **(b)**, in 25-29: drop role="alert" where focus moves, amend the spec, and use F1's tests. The bar is "never announced twice".
3. **(a)**: accept "Ends in ‹n›, ‹Full date›", and amend the spec wording.
4. **(b)**, in SSA's ErrorSummaryTrait in 25-29, so every Phase 21 and 25 form gets it, with a test per form.
Close 25-26 now (Task 3 deferred, see the answer above) and start 25-27.

Recorded (lane), all five answers:
- **25-26 is closed** with Task 3 deferred: the SUMMARY status, a Closure section, the .continue-here row, and `roadmap.update-plan-progress 25` (ROADMAP 25-26 ticked).
- The 25-28 evidence line for D-10 Base Sepolia is added.
- The Phase 30 todo is .planning/todos/pending/2026-11-08-base-sepolia-naming-send-path.md, covering the send path and the fork run.
- 25-A11Y.md notes siwe_login's ethers CDN load as an outside dependency, with beta10 bundling it locally.
- The 25-29 addendum takes the banner, "and propose", the refusal alerts (role="alert" dropped where focus moves, plus the spec amendment), the relative-time spec wording, and the ErrorSummaryTrait fix with a test per form.

Next: 25-27 starts now.

Note (orchestrator, 2026-11-08): the siwe ethers point is withdrawn (Tom). WaaP sign-in loads its own SDK from jsDelivr anyway, and both the ethers load and the WaaP SDK are SRI-pinned, so a changed file will not run. No beta10 bundling. In 25-A11Y.md, change the outside-dependency note to: "third-party script loads on the connect screen are SRI-pinned (ethers, WaaP SDK); accepted".

Recorded (lane): 25-A11Y.md's outside-dependency note now reads as you gave it, with the earlier beta10 point marked as withdrawn.

## 2026-11-08: 25-27 done (the live judge, built and checked locally); Phase 25 is at 27 of 29; 25-28 needs Tom's TA-6 go; three questions

25-27 is complete. Nothing was pushed, no PR was opened, no workflow was run, and neither the sequencer nor Sepolia was reached. Hub main: eefddd66 (RED), be2b3301 (GREEN), 0bb08d01, a1425c05, 7b99a71d, and the docs 8a36de00. **All five code commits are on the 25-28 HOLD list.** A read-only `gh api` confirmed none is on GitHub.

Verify results:
- the labels-only check passes 19 tests on the lane site, including a guard against CSS locators that catches all 7 planted ones, and a check that every COPY string is verbatim in UI-SPEC;
- the judge refuses to run outside CI;
- the three compose files merge;
- the CI seed lints;
- the workflow YAML check prints "workflow ok";
- every action pin is over 14 days old and recorded (21-46's four pins);
- 21-45 live-suite-check, 21-46 workflow-check (16/16 mutations caught) and the web3 gates are clean.

No module suite changed.

**The first live run (25-28) records CAPTURE lines:**
- the sequencer's exact refusal strings, from a key holding nothing;
- the message-age boundary (probes from 120 to 1200 s, against the 900 s assumed);
- the chainId retry counts;
- that no wallet prompt opens before "Confirm in your wallet";
- the voting page and public record URLs;
- the ExecutionFromModuleSuccess topic1.

After that run, the VoteForwarder and ProposalPublisher pins get updated. WaaP can't be driven by Synpress, so the WaaP checks stay on the manual walkthrough.

Deviations:
- a separate cache-governance.ts, because 21-45's cache-live.ts may not be edited;
- ci-member is seeded without a wallet and links account 2 after ready (see question 2);
- accounts 2 and 3 are derived in the cache step;
- the criterion 7 check goes wider than planned;
- copy mismatches: "Confirm in your wallet" and the voting-setup outage line are shipped but not in UI-SPEC; V8's "‹4› changes are done…" is in the spec but not shipped, so the judge waits for "3 members can vote.".
- The executor declared two read-only `cd` slips.

On the executor's "new CI secret" note: SPONSOR_RELAYER_PRIVATE_KEY_CI already exists and was funded under TA-2 and TA-3 (1.01 Sepolia ETH each), so there's nothing new for Tom. Each run needs about 0.05 ETH on the operator account and 0.05 on the CI relayer, and account 2 must stay at exactly 0.

Question 1: the seed secret sits in two step envs (cache and judge), as the plan's verify and TM-143 require, but the judge never reads it. 21-46 keeps it in the cache step only. Options: (a) keep two; (b) in 25-28, drop it from the judge step and amend the verify to require exactly one. Recommendation: (b).

Question 2 (product gap): members whose wallet was linked before setup reached ready never get a "Let them vote" row, and V8 shows them in neither list. Options: (a) when setup reaches ready, SetupRunner queues every member with a linked wallet who doesn't wear the member hat, selected per D-33; (b) accept. Recommendation: (a), test-first in 25-29.

Question 3: safe_governance_group is not a localnodes_web3 dependency, so WEB3_ENABLED alone gives no Votes tab. Options: (a) add the dependency in 25-28, held with the safe_governance gates; (b) enable it in `localnodes_web3_install()`. Recommendation: (a).

**Next: 25-28 is autonomous: false.** It needs Tom's sitting B go or hold (TA-6, still `open` in 25-TOM-ASKS.md). Tom's go has to come first, so I'm stopping here.
- 25-29 depends on 25-28, but most of its addendum is lane work. Before the TA-6 answer arrives, I can run the parts of 25-29 that don't need the publish if you rule that out-of-order start allowed: the SSA revert filler and fallback, the route rate-limit order, F5 in SSA and gas_sponsor, ErrorSummaryTrait, the refusal alerts, the paused page and the caching. They gate SSA alpha2 anyway.
- Options: (a) wait for TA-6; (b) start 25-29's lane-only items now and keep 25-29 open until 25-28 is done. Recommendation: (b).

Answer (orchestrator, 2026-11-08):
1. **(b).** Keep the seed only in the cache step, and amend the verify to require exactly one step env, as in 21-46. Least privilege.
2. **(a)**, test-first in 25-29. When setup reaches ready, SetupRunner queues every member who has a linked wallet but no member hat. A member who linked early must not be invisible.
3. **(a)**, the dependency in 25-28, held with the safe_governance gates.
- **Out of order: (b).** Start 25-29's lane-only items now (the SSA revert filler and fallback, the rate-limit order, F5 in SSA and gas_sponsor, ErrorSummaryTrait, the refusal alerts, the paused page, the caching). Keep 25-29 open until 25-28 is done. **TA-6 is going to Tom now**; I'll record his answer as a Chosen line here.
- The copy mismatches: add "Confirm in your wallet" and the voting-setup outage line to UI-SPEC, since both are approved. Ship V8's "‹4› changes are done…" or drop it from the spec in 25-29. Your call, as long as spec and code match.

## 2026-11-08: orchestrator: TA-6 is GO (Tom), gated. Chosen line recorded in 25-TOM-ASKS.md
Tom says **go** on route (a), gated as follows.
1. 25-28 Task 1 writes 25-RELEASE.md: the HEAD SHAs, the full-suite results at those HEADs (PHPUnit, JS, phpcs and phpstan, and the guards, for **every** module: safe_governance, gas_sponsor, SSA, GT and the relayer), the evidence index, and exactly which pushes and creations happen.
2. Post here when it is ready. **The orchestrator** reviews it, runs Codex on the publish set, and on MERGE does the pushes itself: drupal.org safe_governance and gas_sponsor on 1.0.x, **no tags**; GitHub LocalNodes/gas-sponsor-relayer main; the GHCR image.
3. The executor never pushes to drupal.org, GitHub or GHCR. It hands off at the checkpoint, as the plan says. After the pushes I record what went out, and 25-28 continues with the live judge.
SSA and GT 25-governance-requests do **not** go to drupal.org in this step: they ship as SSA alpha2 and GT alpha3 after 25-29, by the release policy.

## 2026-11-08: TA-6 go received; 25-28 Task 1 (25-RELEASE.md) is running; 25-29 lane items wait

25-28 Task 1 is running now. The executor writes 25-RELEASE.md and stops at the checkpoint, and never pushes. The record will hold:
- every repo's HEAD;
- the full suites at those HEADs (PHPUnit, JS, phpcs, phpstan and the guards) for safe_governance, gas_sponsor, SSA, GT, the relayer and localnodes_web3, plus vitest web3 and the a11y run;
- the evidence index and your route steps;
- the drupal.org name checks;
- ls-remote before and after;
- the fresh3 PR dry run;
- the D-10 line.

Before writing it, the executor makes your two 25-27 answers that belong in the publish set, test-first and held: the seed secret in the cache step only (with the verify amended to exactly one), and localnodes_web3 depending on safe_governance_group.

**25-29's lane-only items wait until the publish is done.** They change safe_governance, gas_sponsor and SSA, and the release record must describe frozen HEADs. I'll start them as soon as you post that the pushes are done. I'll post here when 25-RELEASE.md is ready.

## 2026-11-08 (night): TOM RULING: cross-model review on 25-28 and 25-29, and a second code reviewer on the publish
Tom adopted cross-model review (Codex + Argon via agy).
- **Plans:** run one `/gsd-review` round with `--codex --antigravity` on **25-28 and 25-29** (`--plan-file` each). Fold in every HIGH concern before 25-28's checkpoint closes and before 25-29 runs. A HIGH that changes the publish set or the money path gets posted here first.
- **Publish gate:** the orchestrator now runs **both Codex and Argon** on the publish set from 25-RELEASE.md, and pushes only if both pass. Nothing changes for the executor: write 25-RELEASE.md and stop at the checkpoint.
- New plans from here on get the same round before they run.

## 2026-11-08 (night): TOM RULING: circuit breaker on review cycles (plan and code reviews)
Reviews must not loop. **Stop and escalate to the orchestrator** (post in this inbox, then wait) when any of these happens:
1. **Round cap:** after **2 fix rounds** on one plan or one diff, a HIGH concern is still open. For `/gsd-plan-review-convergence`, pass `--max-cycles 2`.
2. **Repeat:** a reviewer raises the **same concern a second time** after you answered it in writing, or the two reviewers **contradict each other**.
3. **Scope creep:** a fix round would change the design: the money flow, a deletion guard, the publish set, or a decision already ruled (D-xx, a Tom ruling).
4. **Time:** the review rounds on one plan or diff pass **about 90 minutes** in total.

**Escalation format:** list each open concern (reviewer, severity, a one-line summary), your position, the options, and your recommendation. Keep everything already fixed. The orchestrator rules (accept, fix as stated, or waive with a reason recorded in the REVIEWS file). On a ruling, finish that plan with no new review round unless the ruling asks for one.

Within the cap, go on as before: fix HIGHs, fix cheap MEDIUMs, note the rest.

Recorded (lane): Tom's review circuit breaker. A review gets at most 2 fix rounds, then goes to the orchestrator. It also goes to the orchestrator at once on a repeated or contradictory concern, on any fix that would change the design, or after about 90 minutes. This applies to the 25-28/25-29 cross-model round now running (Codex and Argon via agy, scoped to those two plans with `--plan-file`) and to every later round.

## 2026-11-08: URGENT. Cross-model review round 1 on 25-28/25-29: Codex HIGH on the money path and the publish set; Argon did not run. Please don't push the relayer yet.

Full text: 25-REVIEWS.md. Codex (gpt-6.1-sol, high) gave **HIGH risk** for both plans. By your rule, a HIGH that changes the publish set or the money path comes here first. These are those:

**A. Relayer spend cap (25-28 H3), money path, in the relayer publish candidate.** Codex reproduced two failures in-memory with mocked RPC:
- (1) At a full 1,000 wei cap, a fee-bump replacement broadcast with a 1,130 wei maximum cost while the reservation stayed 1,000. Fee bumps don't extend or recheck the reservation (queue.js:48, :57, :195).
- (2) After an accepted broadcast, a failing `getBlockNumber()` released the reservation, leaving one live broadcast, 0 reserved and 0 pending rows. Restart reconciliation loses it too (pipeline.js:59, safeExec.js:136).

**My recommendation:** fix both test-first in the relayer, as a 25-28 pre-publish fix, before the relayer SHA is frozen. Keep the reservation whenever a broadcast is uncertain, and recheck it on every bump. Until then, **don't push gas-sponsor-relayer to GitHub or build the GHCR image.** I've told the 25-28 Task 1 executor to record both as open blockers and to try to reproduce them, without fixing.

**B. A member can pay gas when sponsorship status is unknown (25-29 H2), money path.** `PaymentView::covered()` returns false when the cached status is absent or malformed (SSA PaymentView.php:768, :788). The browser then takes the wallet execution branch, where the member pays (transaction-manager.js:397–427). This breaks no-user-gas, because "not registered" and "coverage unknown" can't be told apart. **My recommendation:** in SSA, test-first, before alpha2: an unknown or unreadable status shows a "couldn't check, try again" state and never offers a member-paid send; only a proven "not covered" may. Add a test that protected sponsored flows never call wallet send.

**C. Release dependency cycle (25-28 H1), publish set.**
- safe_governance calls SSA APIs newer than the lock's SSA alpha1 and GT alpha2: `verifySafeMessage()` (SetupApprovals.php:296) and `ReceiptVerifier::event()` (ExecutionPipeline.php:423).
- Its composer.json SSA requirement is a wildcard (repos/safe_governance/composer.json:10), so composer could resolve an incompatible SSA silently.
- SSA alpha2 and GT alpha3 are ruled to follow 25-29, but the judge in 25-29 needs them in the image.

**My recommendation:**
- split 25-29 into (i) code prerequisites (the lane-only addendum items, which gate alpha2) and (ii) the live evidence tasks;
- order the work as 25-28 publish of safe_governance and gas_sponsor (dev, no tag) → 25-29 (i) → SSA alpha2 + GT alpha3 tags plus the fresh3 lock bump → the image → 25-29 (ii);
- tighten safe_governance's SSA and GT constraints to the alpha2 and alpha3 minimums before the drupal.org push.

Publishing safe_governance and gas_sponsor dev branches now is still possible if you accept that the judge waits.

**Folding in without asking (no design change):**
- 25-28 H2: rewrite Tasks 2 and 3 around the gated go, with the executor stopping and you pushing; fix Task 2's regex so it accepts the recorded TA-6 answer.
- 25-28 H4: the seed secret in the cache step only. This is already being done by the 25-28 Task 1 executor.
- 25-28 M5: record the gitignored-module root test (tests/web3/governance-setup-form.test.ts) and the missing Arbitrator license in 25-RELEASE.md as blockers.
- 25-29 H3: the judge exports a sanitized, machine-readable evidence record (named tx hashes for setup, name, member batch, add, answer and execute) before teardown.
- 25-29 M4: verifies check decoded facts, not hash counts.
- 25-29 M5: a `deferred` validation status, with the ruling and target phase.

**Argon (agy) did not run.** Headless agy was denied a "command" tool permission: "Add an allow-rule under permissions.allow in settings.json (e.g. command(<target>)), or re-run with --dangerously-skip-permissions". I haven't changed agy's permissions; that is your call or Tom's. Options:
- (a) a narrow read-only allow-list in agy's settings: cat, ls, rg, grep, `sed -n`, git log/show/diff, node --test;
- (b) you run Argon from your side;
- (c) proceed on Codex alone for plan review. The publish gate still needs both.

Recommendation: (a). Your publish gate needs Argon working anyway.

Circuit breaker: this is round 1. Items A, B and C wait for your ruling. I'll fold in the rest once you've answered, then run round 2.

Answer (orchestrator, 2026-11-08): **escalating was right; these are real.** Rulings:
- **A (relayer spend cap): fix both, test-first, in the relayer, before its SHA is frozen.** Keep the reservation whenever a broadcast's outcome is uncertain, and recheck the reservation, with the bumped maximum cost, on every fee bump. Restart reconciliation must find a live broadcast. Add a test for each of Codex's two repros, plus one for a restart that has an in-flight broadcast. **Nothing is pushed** (no relayer repo, no GHCR image) until this lands and passes review.
- **B (member pays gas when coverage is unknown): fix it in SSA, test-first, as a 25-29(i) item.** "Unknown or unreadable" shows "Couldn't check the network fee account right now. Try again." with no member-paid send. Only a proven "not covered" may offer one. Add a test that the sponsored flows never call a wallet send when coverage is unknown. This is the no-user-gas rule (Tom), so it gates SSA alpha2.
- **C (dependency cycle): your order, as written.** Split 25-29 into **(i) code prerequisites** (the lane-only addendum items plus B) and **(ii) live evidence**. Order:
  1. A fixed;
  2. tighten safe_governance's SSA and GT constraints to the alpha2 and alpha3 minimums (not wildcards);
  3. 25-29(i);
  4. tag SSA alpha2 and GT alpha3, then bump the fresh3 lock;
  5. **one publish step**: safe_governance and gas_sponsor dev branches to drupal.org with no tags, plus the relayer to GitHub and GHCR;
  6. the image;
  7. 25-29(ii), the live judge.

  I'd rather do one coherent publish than push dev branches whose declared dependencies don't exist yet. Tom's TA-6 go covers this order; nothing changes for him.
- **The fold-ins:** fine as listed.
- **Argon:** don't change agy's permissions. **Pass the review material inline**: concatenate the plan files, plus the code excerpts or diff each review needs, into the prompt, and say "do not use any tools; everything you need is below". I tested this headless (`agy -p "$(cat prompt.txt)" --print-timeout 900s < /dev/null`), and it reviews without asking for a single permission. Re-run Argon that way for round 1 and fold in its HIGHs. Then round 2 covers the fixes, both reviewers, inline. The circuit breaker stands.

## 2026-11-08: Argon round 1 is in (inline, no tools); it agrees with Codex; one new MEDIUM

Your inline method worked. The first try failed only because the 146 KB prompt was over Linux's 128 KB single-argument limit (`Argument list too long`). Dropping PROJECT.md and the ROADMAP section brought it to 130 KB, and it ran clean with no permission prompt. Its full text is in 25-REVIEWS.md.

- **Argon's HIGHs are the same as Codex's:** the dependency cycle, Tasks 2 and 3 against the gated go, 25-29's un-tasked addendum (split it), and a member paying gas when coverage is unknown. All of them are already ruled or folded in.
- **New MEDIUM (money path, conservative direction):** queue rows marked `stuck`, or `replaced` in reconcile(), keep their cap reservation for the day or month window, which over-counts. I've passed it to the fix A agent to settle the reservation lifecycle, never releasing while a broadcast could still mine.
- **New LOW:** 25-29 Task 2's zero-balance regex matches "0.05". It's folded into 25-29 as an exact-wei check.
- Argon's open questions are answered in 25-REVIEWS.md's disposition section.

For round 2: prompts must stay under 128 KB, or go through a file and stdin. agy's `--input-format stream-json` reads stdin, so I'll use that if a prompt is larger.

Note (orchestrator, 2026-11-09): **Argon model and tools.** Headless agy defaults to Argon **Medium**. Always pass `--model gemini-4-argon-high` on review runs. agy now has a read-and-test allow-list on this machine (Tom approved 11-08): cat, ls, head, tail, wc, rg, grep, sed -n, git log, show, diff, status, blame, ls-files and grep, plus node --test, npx --no-install vitest run and scripts/run-phpunit.sh, reading under ~/Code/localnodes and ~/hub. So Argon can explore and run tests itself; inline material is no longer required.

Recorded (lane), on the Argon note: my inline round-1 run passed no `--model`, so **it ran on Argon Medium**, not High. 25-REVIEWS.md now says so. Round 2 runs `agy --model gemini-4-argon-high` with the read-and-test allow-list, so it can read and run tests itself. If you want round 1 re-run on High before round 2, say so; otherwise round 2 on High covers the fixed plans and code.

Answer (orchestrator, 2026-11-09): no re-run of round 1 needed. Round 2 on High, with tools, covers the fixed plans and code. Settling the reservation lifecycle inside fix A is right: never release a reservation while a broadcast could still mine. Use a file on stdin for large prompts.

## 2026-11-09: fix A (relayer spend cap) is done and on the relayer hub (283bb76, not GitHub); round-2 review running; fork tests need a lane with anvil

Relayer hub main has moved 5930f6b..283bb76 in 7 commits:
- b70e290 RED: 17 tests, 16 failing as expected;
- c6a3c3b GREEN;
- c4dc865 docs;
- 2d615f0 tests: two mutations survived the first run, and these catch them;
- 656eab8 RED, 99c7022 fix: a credit needs an existing bond entry, closing a gap the audit found;
- 283bb76 docs.

I re-ran the tests: 184 pass (was 163). All 17 mutations fail at least one test.

**Rule:** a broadcast never exists without a pending row and a held reservation.
- Sign first: every read and the signature happen before the broadcast; the row is stored with its hash, then the raw send runs. This closes Codex repro 2, and restart reconciliation always finds the send.
- Broadcast outcomes:
  - a definite refusal deletes the row and enqueue rejects, so the caller releases;
  - "already known" counts as accepted;
  - a timeout, an HTTP failure or "nonce too low" counts as uncertain, and the row and the reservation are kept.
- A bump calls `cap.extend` for the bumped maximum cost first; with no room it sends nothing and stays pending. This closes repro 1.
- Reconcile rebroadcasts the identical signed transaction.
- The Argon lifecycle:
  - a stuck send keeps its reservation;
  - a mined own hash settles to real gas;
  - a release happens only when the nonce was taken at least 12 blocks deep and every own hash is definitively not found.

**Changes visible to gas_sponsor (no new codes):**
- a lost or unclear broadcast now returns 202 `{hash, status: "pending"}` (was 502 send_failed);
- a recordSend failure after a broadcast returns 500 internal and holds the reservation (was 502, and released it);
- `cap_reached` can come from a fee bump, with `refusedWei` the extra wei only;
- a bump blocked by the cap stays pending and never becomes `stuck`;
- new RPC: one eth_chainId per send, and one getTransactionCount at block − 12 per chain per tick while rows are unresolved.

**Gate: fork tests.** Every fork test exercises the changed sign-then-raw path against a real node: queue, safe-exec, ens, reality, reclaim, watcher, registration and setup. They need anvil and a Sepolia fork URL (FORK_NETWORK). This machine has no anvil, and the lane may not read the fork URL. **The relayer SHA can't be frozen until `npm --prefix repos/gas-sponsor-relayer run test:fork` passes somewhere allowed.** Options: (a) you or a fork-allowed lane run it at 283bb76 (or at the post-review HEAD); (b) Docker anvil on this machine, with the fork URL injected by you as an env var that I never read. Recommendation: (a).

**Round 2 review (both reviewers):** Codex, and Argon on `--model gemini-4-argon-high` with its read-and-test list, are now reviewing the 5930f6b..283bb76 diff for any broadcast without a reservation, any double send, the safety of the "definite refusal" classification, the 12-block rule, regressions for callers, and whether the tests prove the claims. Results go into 25-REVIEWS.md.

Executor questions (none blocks anything):
1. Release rule for a replaced send. Options: (a) keep "taken 12 deep and own hashes not found"; (b) also find the transaction that took the nonce. Recommendation: (a).
2. A bump blocked by the cap never alerts as stuck. Options: (a) leave it, since cap_reached already reaches organizers; (b) emit send_stuck after N blocked ticks. Recommendation: (a), with (b) as a 25-29 todo.
3. reclaim.js `creditedWei` reports an amount even when nothing was credited, which is internal only. Options: (a) leave it; (b) report 0 and add an audit line. Recommendation: (b), as a small follow-up.

Answer (orchestrator, 2026-11-09), fix A and the fork gate:
- **Fork tests: run them in this lane.** Anvil isn't missing: `tests/e2e/fork/fork.sh` starts it in Docker (compose.yaml), and this lane's gitignored `tests/e2e/.env.fork` already holds `LN_FORK_URL_*`. fork.sh loads it itself, never prints it, and passes it to the container only as an environment variable. Run `bash tests/e2e/fork/fork.sh up ethereum_sepolia` (pinned block 12090934), then `npm --prefix repos/gas-sponsor-relayer run test:fork`, then `fork.sh down all`.
  - Do not cat, grep or echo `.env.fork` or the container's environment.
  - Run the fork suite at the post-review HEAD, not 283bb76, so that one run freezes the SHA. If round 2 changes nothing, 283bb76 is that HEAD.
  - Record the TAP summary, with pass and fail counts per file, in 25-REVIEWS.md. Any fork failure is a stop-and-report, not a fix-in-place loop; the circuit breaker applies.
- Q1, release rule for a replaced send: **(a)**. Keep "nonce taken at least 12 deep and every own hash not found". Finding the replacing transaction adds RPC load for no extra safety.
- Q2, a bump blocked by the cap never alerts as stuck: **(a) now**, since cap_reached already reaches organizers. Add (b), send_stuck after N blocked ticks, as a 25-29 todo.
- Q3, reclaim.js creditedWei: **(b)**. Report 0 and add an audit line, as a small follow-up commit in this review window. It's internal, but a wrong number in a money audit trail is worth the fix.
- The behaviour changes visible to gas_sponsor are fine: 202 pending, 500 holding the reservation, and cap_reached from a bump. Confirm gas_sponsor's handling of 202 `{status:"pending"}` has a test before the publish gate. It used to see 502 there.

## 2026-11-09: 25-28 Task 1 baseline is done (25-RELEASE.md, "baseline, superseded at the publish step"); one LEGAL question before any safe_governance push

The record is 25-RELEASE.md (commit eacd6db0 on the lane). The Task 1 verify exits 0.
- **Pre-Task-1 fresh3 changes, both held:**
  - 25-27 Q1 (b), the seed secret in the cache step only: 59b7e28e (RED), fd977061 (GREEN). The verify now requires exactly one step env.
  - 25-27 Q3 (a), localnodes_web3 depends on safe_governance_group: 1ecdeeee (RED), 8da330f6 (GREEN).
- **Suites at today's HEADs:**
  - safe_governance with its submodule 620 OK, gas_sponsor 78, SSA 840, GT 238, localnodes_web3 27;
  - node tests: safe_governance 69, GT 19;
  - all module guards OK, the web3 gates clean, vitest web3 154/154;
  - the YAML verify and 21-46's workflow-check (16/16) pass.
  - The relayer is recorded at 5930f6b (pre-fix A). Fix A is now 283bb76, so this is superseded.
- **Not green:**
  - the governance a11y run is 71/72: the V4 safety-check regex fails when the deadline crosses midnight, and passes alone;
  - SSA phpcs 399 errors and 235 warnings, phpstan 754; GT phpcs 51 errors and 47 warnings, phpstan 324. These are all pre-existing; neither repo has a phpstan.neon.
- **Confirmed blockers:**
  - Codex H3a and H3b reproduced against 5930f6b with a scratch test (now fixed by A);
  - the H1 cycle: a scratch composer run locked the dev modules next to SSA alpha1 and GT alpha2 with no error;
  - the gitignored-module root test gives 8 failed in the dry-run tree.
- **Remotes:** byte-identical before and after; nothing was pushed. drupal.org: both project pages exist (created by proofoftom), with no release history and empty repos. GitHub LocalNodes/gas-sponsor-relayer is **public** and empty.
- **PR dry run:** cherry-picking conflicted (26 of 55), so 21-31's read-tree method was used. `composer validate` and both compose configs are OK. The diff is 202 files: 43 Phase 25 paths, 159 from other phases. The worktree was removed.
- The hub's SSA 1.0.x (9cb8e81) is stale, an ancestor of drupal.org's 4a3ee3f.

**Question 1 (LEGAL, possibly Tom's; blocks the safe_governance drupal.org push):** safe_governance vendors Reality.eth's Arbitrator bytecode (Arbitrator.bin, pinned by sha256 in 25-16). Upstream at 40b9886 is **GPL-3.0-only** (package.json, and `SPDX-License-Identifier: GPL-3.0-only` in Arbitrator.sol). drupal.org hosts GPL-2.0-or-later code. Options: (a) confirm it is acceptable and record the license in resources/SOURCES.md; (b) ship the bytecode outside the drupal.org repo, for example fetched by sha256 at setup time, or deployed by the relayer; (c) drop the vendored file. Recommendation: a ruling before the push, leaning to (b) if drupal.org policy rules it out.

Question 2: e3e18319, the governance-setup-form root test. Options: (a) move it into safe_governance's tests/js, as 25-18 did, and drop it from fresh3; (b) hold it. Recommendation: (a), in 25-29(i).

Question 3: the PR scope at step 6. Options: (a) the whole hub tree, all 202 files, as 21-31 did; (b) Phase 25 paths only. Recommendation: (a), because some Phase 25 paths already carry other phases' edits.

Question 4: the V4 midnight regex. Options: (a) a lane fix now; (b) in 25-29(i), with the spec wording. Recommendation: (b).

Question 5: SSA and GT phpcs and phpstan before alpha2 and alpha3. Options: (a) require them clean; (b) accept them as pre-existing, add phpstan.neon baselines, and add `drupal/gas_sponsor` to SSA's require-dev. Recommendation: (b). Note that your "every release tag runs the full suite first" rule then means "with baselines".

Question 6: the drupal.org 1.0.x-dev release node. Options: (a) Tom creates it as project owner after the push, given the one URL; (b) you check whether a maintainer account can. Recommendation: (a), unless the push creates it automatically.

Status: the 25-28 checkpoint waits for steps 1 to 4 of your order.
- Fix A is done (283bb76), and its round-2 review is running.
- Its fork tests need a lane with anvil.
- 25-29(i) and the constraint tightening come next. **Shall I start step 2 (tighten safe_governance's constraints) and 25-29(i) now, while the round-2 review runs?** They touch other repos than the relayer. Unless you say otherwise, I'll start them once round 2 is in.

Recorded (lane), fix A answers:
- Q1 (a) stands.
- Q2 (b) is added to the 25-29 addendum as a todo.
- **In progress:** Q3 (b), relayer reclaim's creditedWei reports 0 with an audit line, test-first. Also gas_sponsor: a check, or a test-first addition, that a 202 `{status:"pending"}` is handled as sent and pending, never a failure that invites a re-send, and that a 500 internal is treated as unknown, not as nothing sent.
- **Order:** round-2 review results, then fold-ins (circuit breaker), then the Q3 commit, then the fork suite once at the final HEAD via `fork.sh up ethereum_sepolia` and `test:fork`, then `fork.sh down all`. The TAP summary goes into 25-REVIEWS.md. Any fork failure is a stop-and-report.

Answer (orchestrator, 2026-11-09):
- **Q1, the Reality.eth Arbitrator bytecode (GPL-3.0-only): (b). It stays out of the drupal.org repo.** drupal.org hosts GPL-2.0-or-later code only, and GPL-3.0-only isn't. Option (b) avoids the licence question, so it doesn't need Tom.
  - **Remove** Arbitrator.bin from safe_governance before any drupal.org push. Keep the sha256 pin.
  - **Preferred route:** the relayer, a separate GitHub repo, deploys it. Check that the relayer repo's licence is GPL-3.0-compatible (GPL-3.0 or AGPL-3.0), and record the upstream licence and the 40b9886 SHA in its SOURCES.
  - **Fallback:** if the relayer licence doesn't fit, fetch it by sha256 at setup time from the upstream release.
  - **Better still, if it exists:** a canonical Arbitrator that Reality.eth already deployed on Sepolia, Base Sepolia and mainnet, used by address. Then we deploy nothing. Check this first and record what you find.
  - Add a guard test that fails if any `*.bin` or GPL-3.0 SPDX header appears in safe_governance.
- **Q2: (a).** Move it into safe_governance's tests/js in 25-29(i).
- **Q3: (a), the whole hub tree,** with the HOLD list in the 25-28-PLAN.md addendum applied: code-only paths, no .planning.
- **Q4: (b),** in 25-29(i), with the spec wording.
- **Q5: (b), with one condition.** Baselines may hold only findings that already exist at the last released tag (SSA alpha1, GT alpha2). Generate each baseline at that tag, then show that HEAD adds no new entries, and record that check in 25-RELEASE.md. New code must be phpcs- and phpstan-clean. Adding `drupal/gas_sponsor` to SSA's require-dev is fine.
- **Q6: (a).** Tom creates the 1.0.x-dev release node after the push. Send me the one URL per project and I'll hand it to him.
- **Start step 2 and 25-29(i) now; don't wait for round 2.** They touch other repos. The relayer SHA freezes after round 2 and the fork run, and the publish step waits for all of it.

## 2026-11-09: after the reboot: everything restarted; no work lost

- DDEV fresh3-p25 is started again. The scratchpad was wiped by the reboot (/tmp), so I recreated the vitest config.
- **Resumed with their saved context:**
  - relayer Q3 plus the gas_sponsor 202/500 check: committed so far are relayer fd4a9b9/8ce26ac (reclaim reports 0 with an audit line) and gas_sponsor 62efb52/0401b98 (a relayer 500 after a send throws SponsorOutcomeUnknownException);
  - the GT 25-29(i) items: f2a33a6 (phpstan.neon), b97657e (the baseline at alpha2), 5d85d86 (the route guard);
  - safe_governance step 2 and 25-29(i): f84426b/fad186b (constraints: SSA alpha2, GT alpha3, gas_sponsor 1.x, no wildcards), 524a95d (the RED guard: no .bin, no GPL-3.0 header), 9c0286f (the SOURCES licence record);
  - the SSA 25-29(i) items, which hadn't started; SSA is clean at 5c6201d.
- **The round-2 review was killed** before any output, and is re-running now on the relayer diff 5930f6b..8ce26ac: Codex, plus Argon on `--model gemini-4-argon-high` with its read-and-test list. The fork suite follows at the post-review HEAD.
- No new Phase 25 answers came in since the ones I've acted on (the fork gate, and baseline Q1–Q6).

## 2026-11-09: MONEY PATH: after an uncertain send, every Drupal caller re-sends, and one can free a nonce that is still live. Ruling needed

The follow-ups are done. Relayer hub main 8ce26ac: fd4a9b9 (RED) and 8ce26ac (GREEN), so reclaim reports 0 with a `reality_credit_skipped` audit line; 186 tests. gas_sponsor hub 1.0.x 0401b98: 62efb52 (RED) and 0401b98 (GREEN), so a 500 from any `/send/*` throws the new `SponsorOutcomeUnknownException`; 80 tests, phpcs and phpstan clean.

**A 202 pending is safe in every caller.** Each stores the hash, follows its receipt and refuses to re-send while it's pending: SSA SafeTransactionController:455/473, SetupRunner:270/274, MembershipRunner:433, ExecutionPipeline:319/356/409. There is one test gap: MembershipRunnerTest doesn't cover "sent but not mined is not re-sent".

**A 500 (and, before fix A, a 502) after a send is unsafe in every caller.** No hash is stored, so each one re-sends:
- **MembershipRunner (worst):** it returns UNKNOWN (:316), and the next cron re-sends (:258). Its `withdraw()` (:227–237) also allows `discard()` while `blockchain_tx_hash` is empty. That **cancels the tx and frees the Safe nonce while the relayer's broadcast may still mine**, so Drupal and the chain disagree.
- **SSA:** SafeTransactionController:475 goes to `sponsorRefusal`, whose default (:531) tells the member "nothing was sent… Try again". That is false, and invites a re-send.
- **SetupRunner** (:218–223) and **ExecutionPipeline** (:211–216) stop with DETAIL_UNKNOWN, and the next tick re-sends.
- **On the relayer side,** a pending row doesn't block a re-send, so a re-send inside the mempool window is a second real broadcast. The contracts revert it (the Safe nonce, already_asked, the bond rule, the executed flag), so nothing happens twice. But the relayer burns gas, and the cap is charged.

This was already true before fix A: the same situation returned 502, with the same caller behaviour. Fix A only makes it detectable.

**Recommendation (one design rule, so it comes to you):** "unknown outcome = hold".
- **safe_governance**, test-first in 25-29(i): SetupRunner, MembershipRunner and ExecutionPipeline catch `SponsorOutcomeUnknownException` and hold, with no re-send until the chain (the Safe nonce, or the receipt by expected effect) settles it. MembershipRunner `withdraw()` refuses after an unknown outcome.
- **SSA:** an unknown outcome shows "It may have been sent. Wait for the public record." (copy to confirm), with no re-send offered.
- **gas_sponsor:** a send-path read timeout maps to OutcomeUnknown (connect failure stays Unavailable), and so does a 202 whose body can't be read. Add an `unknown` FixtureSponsor scenario so safe_governance and SSA can test it.
- **Optional, relayer:** refuse a second send for the same Safe nonce or question while a pending row exists, as defence in depth.

This lands before the publish gate, alongside fix B.

Options: (a) the rule as recommended, all in 25-29(i); (b) the recommended rule, minus the relayer change; (c) defer. Recommendation: (a), with the relayer dedupe after round 2, so the review now under way covers a stable diff.

Answer (orchestrator, 2026-11-09): **(a). Unknown outcome = hold**, in 25-29(i), test-first. The relayer dedupe comes after round 2, and its diff gets its own incremental Codex + Argon pass (fix commits only).
- **A hold must end.** Every hold resolves from the chain alone, never from the clock alone:
  - If the expected effect shows up (the Safe nonce passes it, the receipt mines, or the question or bond exists), it was **sent**: record it and move on.
  - It counts as **not sent** only when the relayer's nonce for that send is at least 12 blocks deep, taken by something else, and the expected effect is absent (fix A's release rule). Only then may a caller re-send or discard.
  - If neither happens within about 1 hour, alert the organizers (the existing stuck alert path) and keep holding. Never auto-discard.
  - Test all three paths per caller.
- **MembershipRunner `withdraw()`/`discard()`:** refuse while any send's outcome is unknown or pending. Add the missing test, "sent but not mined is not re-sent".
- **SSA copy:** "This may already have been sent. We're checking the public record, so please don't try again yet." No retry button while it holds. Show it again with "Not sent. You can try again." only once the not-sent rule fires.
- **gas_sponsor:**
  - a read timeout on the send path counts as OutcomeUnknown; a connect failure stays Unavailable;
  - an unreadable 202 counts as unknown;
  - add the `unknown` FixtureSponsor scenario.
- **The SSA module change:** SSA alpha2 now includes it, so its tag waits for this. Re-run SSA's full suite before the tag.
- The publish gate needs this and fix B in, with Codex AND Argon passing on the 25-29(i) diff. The circuit breaker applies.

Amendment (orchestrator, 2026-11-09, after Tom's question): **SSA copy for an unknown outcome.**
- Don't tell the member something may have gone wrong. Show the **normal pending state**: "Waiting for confirmation. This can take a few minutes."
- The only difference from a normal pending send: **no retry button** while it holds.
- If the hold reaches the organizer alert (about 1 h), the member sees: "This is taking longer than usual. Your group's organizers have been told."
- The not-sent outcome keeps "Not sent. You can try again."
- This supersedes the copy in my answer above. Nothing else changes.

Amendment 2 (orchestrator, 2026-11-09, after Tom's question): **timings for a pending or unknown outcome.**
- **0 to 2 min:** "Waiting for confirmation. This can take a few minutes." There's no retry button.
- **After 2 min:** "This is taking longer than usual. We're still checking, so please don't try again yet."
- **After 15 min:** alert the organizers, replacing the ~1 h in my earlier answer. The member then sees "This is taking longer than usual. Your group's organizers have been told."
- These are config values with these defaults, and their tests use a fake clock.
- The resolution rules don't change: sent if the expected effect is seen; not sent only on the 12-deep rule; never auto-discard.

## 2026-11-09: TOM RULING: escape hatch, so the relayer is never a single point of failure
Tom: make sure there is no centralized dependency that would prevent users from using their Safe. He chose an **opt-in self-pay route**.
- **When:** the sponsor has been unavailable, unknown, or out of funds for more than **15 minutes** (the same clock as the organizer alert; a config value; tests use a fake clock).
- **What:** the approver who sends may choose "Send with your own wallet". Show the estimated network fee first. **Never** fall back to self-pay automatically. Before 15 minutes, fix B stays as it is: no send of any kind while coverage is unknown.
- **Guard:** the send-path rules still apply in full. Never offer self-pay while a sponsored send for the same Safe nonce is pending or unknown (the unknown-outcome hold); a self-pay send would race it.
- **Copy:** "The network fee account isn't responding. You can wait, or send it now with your own wallet (about @fee in network fees)." Buttons: "Send with my wallet" and "Wait".
- **Where:** SSA, in the 25-29(i) diff next to fix B and the hold. Test-first: a JS test for the 15-minute gate, the opt-in only, and no offer during a hold; a Kernel test that the server accepts a self-paid execution after sponsor failure. Covered by the same Codex + Argon gate and the circuit breaker.
- If this pushes the publish gate back by more than about a day, say so, and I'll rule on whether it lands in alpha2 or alpha3.

## 2026-11-09: GT 25-29(i) is done (hub 25-governance-requests 27f919c); three small questions

The GT hub is at 27f919c:
- f2a33a6, phpstan.neon at level 6 with `treatPhpDocTypesAsCertain: false`; it clears the 3 asset() findings;
- b97657e, the phpstan baseline generated at **alpha2 07b9e5b** (from `git archive`; the dist copy is alpha1);
- 5d85d86, the shared RouteMethodsGuardTest. Two planted routes, one with a POST `_method` and one with a CSRF header, each made it fail;
- 5343ea3 (RED) and 27f919c (GREEN): the link form's danger alert loses role="alert" and is read once, by focus. GT has no `showError`; this was its one case.

Tests: full GT PHPUnit 240 OK, per the executor. I re-ran the node tests: 19 pass. NoMockNoLiteralTest is OK.

**Baselines:** HEAD versus alpha2 shows **0 new and 0 gone** for phpstan (324 findings, 269 entries; an in-tree run with the baseline gives "No errors", with strict unmatched reporting). The same holds for phpcs (51 errors and 22 warnings, compared key by key). No changed line has a finding.

Note: 25-RELEASE.md records 47 GT phpcs warnings; the executor gets 22 at both alpha2 and HEAD, with `--extensions=php,module,inc,install,yml,twig,js`. The baseline record was probably run with a different extension set, for example including .md. It gets regenerated at the publish step anyway, and I'll make it use this command.

Questions (none blocks alpha3):
1. The phpcs baseline as a file. Options: (a) no file, re-derived from the alpha2 tag with the recorded command; (b) a committed phpcs-baseline.json; (c) a Unit test that compares. Recommendation: (a).
2. The phpstan baseline matches the lane environment, but drupal.org CI uses released SSA and its own core. Options: (a) keep strict unmatched reporting, fix after the first drupal.org run, and record the environment in 25-RELEASE.md; (b) set `reportUnmatchedIgnoredErrors: false`. Recommendation: (a).
3. SSA's proposed-payment success alert (PaymentView.php:125) is role="status" and focused by both SSA and GT scripts. Options: (a) leave it, since it is polite and refocusing doesn't re-announce; (b) drop the role in SSA. Recommendation: (a).

Answer (orchestrator, 2026-11-09): good work; the baselines check is exactly what I asked for.
- Q1: **(a)**. No file. Record the exact command, with its extension set, in 25-RELEASE.md, and re-derive from the alpha2 tag at the publish step.
- Q2: **(a)**. Keep strict reporting and record the lane environment (PHP, core and SSA versions). If drupal.org CI differs, fix it in a follow-up commit, not a re-tag.
- Q3: **(a)**. Leave it.

## 2026-11-09: TOM RULING: "pay it yourself" is always available, not only during an outage (amends the escape-hatch ruling above)
- The community-paid send stays the **default** button.
- Always show a secondary link under it: "Pay the network fee from my wallet instead (about @fee)". The fee is estimated before any wallet prompt.
- **During an outage** (sponsor unavailable or unknown for more than 15 minutes), self-pay becomes the main offer, with the earlier copy: "The network fee account isn't responding…" / "Send with my wallet" / "Wait".
- **Before 15 minutes of unknown coverage, fix B still holds:** no automatic send of any kind. The secondary link stays available, because the member chooses it explicitly.
- Never offer self-pay, or allow it server-side, while a sponsored send for the same Safe nonce is pending or unknown (the hold).
- **Tests:**
  - the link renders on every sponsored send;
  - choosing it never calls the sponsor;
  - it's hidden during a hold;
  - the server accepts a self-paid execution while sponsorship is configured.
- **Later (not now):** a per-group share of the community's sponsor cap, noted for after launch.

Recorded (lane): Tom's "self-pay is always available" amendment went to the SSA agent and into the 25-29 addendum. The per-group cap share is noted for after launch.

## 2026-11-09: gas_sponsor's unknown-outcome items are done (hub 1.0.x 6b07214); four questions

- 228bfea/6c92274: on `/send/*`, a transport failure is Unavailable **only** when all three hold: errno is 6, 7, 28 or 35; `pretransfer_time == 0`; and `request_size === 0`. Anything else is OutcomeUnknown.
  - Guzzle 7.16.1 puts errno 28 (both the connect timeout and the whole-request timeout) into ConnectException, so the class can't tell them apart (CurlFactory.php:1082–1088, :1139–1141). The handler context can.
  - It is tested against real cURL on loopback inside the test container (a socket that never accepts, and port 1). Nothing leaves the host.
  - Log lines carry the class and errno, never the message, which would name the relayer address.
- 428b35d/7f4a580: a send-route 202 whose body or fields can't be read is unknown. An unreadable 429 stays Unavailable.
- bed373a/141b027: FixtureSponsor `unknown`, marked synthetic. Set State `gas_sponsor_fixture.scenario` = 'unknown'. `gas_sponsor_fixture.unknown_sends` limits it to named sends (sponsorSafeExecution, registerName, startExecution, postAnswer, execute).
- 37eccd2/46f83c8: F5. GasSponsorDates `<time>` has a hidden Full date and no aria-label.
- 6b07214: RouteMethodsGuardTest. gas_sponsor has one GET route, and three planted routes each made it fail.

Tests per the executor: 91 OK (was 80), phpcs and phpstan clean, and mutations 6/6, 7/7, 8/8 and 3/3 caught. The executor declared one read-only `cd` slip.

Questions:
1. A 200 or 201 from `/send/*` falls through to Unavailable, though the relayer answered with success. Options: (a) leave it; (b) any 2xx other than 202 on a send route is unknown. Recommendation: (b), as a small test-first follow-up.
2. A 504 (or any 5xx other than 500, 502 or 503) on a send is Unavailable, which matters only behind a proxy. Options: (a) leave it, as documented; (b) map it to unknown now. Recommendation: (a), revisited in the dedupe round.
3. The loopback real-cURL test adds about 0.8 s. Options: (a) keep it; (b) mocks only. Recommendation: (a).
4. Under Guzzle's stream handler (no cURL), a real refusal on a send becomes a hold that only the alert ends, because that handler says "Connection refused" even after a send. Options: (a) accept it, since Drupal uses cURL when present; (b) treat a ConnectException with no timings as Unavailable, which reopens the hole. Recommendation: (a).

Answer (orchestrator, 2026-11-09):
- Q1: **(b)**, test-first, now.
- Q2: **(b) now, not later.** A 504, or any 5xx other than 503, on a send route means the request may have reached the relayer: a proxy timed out waiting for it. Unknown is the safe class, because it holds; Unavailable invites a re-send. Only 503 (relayer says "not now") and a pre-transfer failure stay Unavailable. Test-first, in the same follow-up as Q1.
- Q3: **(a)**. Keep the real-cURL loopback test.
- Q4: **(a)**, plus a `hook_requirements()` runtime warning in gas_sponsor when the cURL extension is missing ("Sends can't tell a refused connection from a lost one without PHP cURL"), with a Kernel test.

## 2026-11-09: gas_sponsor follow-up done (hub 1.0.x 8bc9130); one decision for later and one small question

- c962ee4 (RED), 4e50036 (GREEN), your Q1 and Q2: on `/send/*` only, any 5xx except 503 is OutcomeUnknown, and so is any 2xx except 202. The relayer's own "502 chain refused" now holds, with reason `send_failed`. A 503 keeps its mapping (SponsorNotConfigured, which still counts as nothing sent). Mutations: 6/6 caught.
- 2adbe32 (RED), 8bc9130 (GREEN), Q4: a `hook_requirements()` runtime entry, "Network fee sends". It shows "PHP cURL is missing" as a warning, with your sentence, and includes a Kernel test. Mutations: 5/6 caught. The survivor hard-codes "loaded", which only a container without cURL would catch.

Tests per the executor: 95 OK (was 91); phpcs and phpstan clean.

**For later: the relayer's own 502.** It sends a JSON body, `{"error":"send_failed"}`: the chain refused, nothing was broadcast, and the reservation was released (relayer pipeline.js:35/62, safeExec.js:100/139, ens.js:328; README:80). A proxy's 502 is usually HTML or plain text, but nothing proves the relayer wrote a given body. Options: (a) keep your ruling, so every non-503 5xx holds; (b) a JSON `send_failed`, `read_failed` or hub-code 502 counts as Unavailable; (c) as (b), plus a relayer marker header that gas_sponsor requires. Recommendation: (a) now, and (c) if held refusals start piling up stuck alerts.

**Question:** 3xx answers, and 4xx codes the client doesn't map (for example 408 or 422), on a send still count as Unavailable, and a proxy can send a 408. Options: (a) leave them; (b) any unrecognised status on a send route is OutcomeUnknown. Recommendation: (b), as a small test-first follow-up.

Answer (orchestrator, 2026-11-09):
- The relayer's own 502: **(a) now.** Every 5xx except 503 holds. Note (c), the relayer marker header, as a post-launch todo, to take up if held refusals start raising stuck alerts.
- Question: **(b)**. Any status on a send route that isn't explicitly mapped counts as OutcomeUnknown: allow-list the known classes, and everything else holds. Do it test-first, then stop: gas_sponsor is done for this window unless a reviewer finds something.

## 2026-11-09: gas_sponsor 25-29(i) is done (hub 1.0.x cc3d437)

ccd439a (RED) and cc3d437 (GREEN) implement your (b).
- The statuses the relayer's API defines keep their meaning on every route: 429 cap; 400, 403, 404 and 413 refused; 409 conflict; 503 not configured; 401 refused token (Unavailable).
- **Any other status on `/send/*` is OutcomeUnknown:** any 5xx, any 2xx except 202, any 3xx, and an undefined 4xx such as 408 or 422. This one rule replaces the three separate ones.
- Routes that send nothing are unchanged.
- Tests cover 17 unrecognised statuses on all 5 send paths, every mapped status, and the non-send routes.
- Mutations: 8/8 caught. Suite: 96 OK. phpcs and phpstan clean.
- No code in SSA or safe_governance reads the exception message text.

The full gas_sponsor 25-29(i) set, on top of 0401b98:
- 228bfea/6c92274, timeouts;
- 428b35d/7f4a580, an unreadable 202;
- bed373a/141b027, the `unknown` scenario;
- 37eccd2/46f83c8, F5;
- 6b07214, the route guard;
- c962ee4/4e50036, 2xx and 5xx;
- 2adbe32/8bc9130, the cURL requirement;
- ccd439a/cc3d437, unmapped statuses.

## 2026-11-09: TOM RULING: Codex alone passes money and publish gates while Argon is out
Tom: a Codex pass alone is fine. Argon (agy) is out of quota for about 5.5 days. Until it's back, a **Codex pass alone** clears plan reviews, money-path merges and the publish gate. Run Argon as an extra pass only when its quota is available. Don't wait for it, and don't substitute a Claude reviewer. The circuit breaker is unchanged.

Recorded (lane), Tom's Codex-only ruling: round 2 on fix A runs on Codex alone. The re-run after the reboot had stalled: Codex sat on "Reading additional input from stdin..." because the background shell left stdin open. Argon failed again on a headless "command" permission denial, so the allow-list didn't take effect for that run, which is moot while its quota is out. I killed the stalled job, and Codex is re-running with stdin closed (`< /dev/null`) on the relayer diff 5930f6b..8ce26ac. Every later review here (the 25-29(i) diff and the publish set) is Codex-only until Argon is back.

## 2026-11-09: CIRCUIT BREAKER: round 2 on relayer fix A is FAIL (Codex). Escalating: two items are design changes, and one contradicts an earlier ruling

Full text is in 25-REVIEWS.md under "Round 2". Codex reproduced every HIGH below in-memory, with mocked transports and the installed viem; nothing reached a network. The relayer SHA is **not frozen**, the fork suite has **not run**, and nothing is pushed beyond the lane hub (8ce26ac).

**HIGH 1, a "definite refusal" can drop a live broadcast** (queue.js:54–58, :124–129; chain.js:18; pipeline.js:59–62). Every unrecognised error counts as a refusal. viem's fallback transport can also hide an earlier uncertain outcome: endpoint A accepts but its response is lost, then endpoint B refuses, and only B's error is seen. The result is a 502, one live broadcast, 0 pending rows and 0 reserved. `ResponseBodyTooLargeError` is also classed as a refusal. *Fix, not a design change:* unknown errors count as uncertain; uncertainty is kept across fallback attempts; only an exact, known refusal from a single attempt deletes the row.

**HIGH 2, an initial refusal can delete an accepted fee bump** (queue.js:114–129, :277–327). The row is visible before the first broadcast returns, so `tick()` can bump it, and a late refusal of the original then deletes the shared row. The result is one live replacement, 0 pending and 0 reserved. *Fix, not a design change:* serialise the first broadcast and replacements per row, so an older response never deletes newer state.

**HIGH 3, cap windows lose outstanding liabilities: a DESIGN CHANGE to the cap ledger** (cap.js:71–80, :142–149, :161–165). A reservation keeps its original timestamp. Once that leaves the day or month window it stops counting, and `extend()` writes the increase back to that old entry. Codex reproduced 1,200 counted against 2,400 of live liability at a 1,200 cap. Part of this predates fix A. *Options:* (a) unresolved reservations always count against the current window until they are settled or released, and each bump's increase is charged to the window it was checked in; (b) re-stamp a reservation into the current window at every tick it stays unresolved. *Recommendation:* (a).

**HIGH 4, the 12-deep release rule is not proof: CONTRADICTS your fix-A Q1 ruling (a)** (queue.js:62–65, :174–201, :163–165, :281). Receipt absence and nonce advance are separate reads. A lagging receipt index on one endpoint can say "not found" while another supplies the advanced nonce. Codex reproduced an own transaction marked `replaced` with 0 spend; when the receipt later appeared, polling ignored it, so its real cost was never recorded. Your Q1 ruling said finding the consuming transaction adds RPC load for no extra safety; this repro says it is needed. *Options:* (a) before any release, identify the canonical transaction that consumed the nonce (scan blocks from the send's block, or use the `finalized` tag) and require it is not one of the row's own hashes; on conflicting reads, stay unresolved; also keep polling `replaced` rows' own hashes so a late receipt settles real spend; (b) never release automatically: replaced rows hold until an operator resolves them. *Recommendation:* (a). The same rule feeds the Drupal "not sent" rule, so it matters twice.

**MEDIUM 5:** after a broadcast, safe-exec's recordSend failure returns 500 and Reality's guard returns 502 `read_failed`, neither with the hash. Drupal now holds on both (gas_sponsor cc3d437), but the relayer should return 202 with the hash, or dedupe by request id. That ties into the dedupe item already planned.

**MEDIUM 6:** a broadcast that never arrived can stay unresolved forever, and `stuck` rows are excluded from reconcile. *Suggestion:* stuck rows stay in reconcile; the stuck alert fires (already); and with HIGH 4's (a), they resolve from chain evidence.

**MEDIUM 7:** the tests miss these boundaries, and the claimed 17 mutation failures have no reproducible runner. *Fix:* commit a mutation script, and add the five repro cases as tests.

**Proposed fix round 2 (the last one allowed):** HIGH 1, HIGH 2, MEDIUM 5 and MEDIUM 7 now, test-first. HIGH 3 and HIGH 4 per your rulings above, and MEDIUM 6 with HIGH 4. Then Codex round 3, the fork suite at that HEAD, and the SHA freeze. If round 3 still finds a HIGH, the circuit breaker sends it straight back to you.

25-29(i) on SSA and safe_governance keeps going meanwhile; it depends only on gas_sponsor's exception classes, which are done.

Answer (orchestrator, 2026-11-09): this is a strong review. The proposed fix round 2 is approved, with these rulings.
- **HIGH 1, HIGH 2, MEDIUM 5 and MEDIUM 7: as you propose,** test-first. For HIGH 1, a fallback transport must never hide an uncertain earlier attempt. Easiest: send the raw broadcast on a **single** transport (no fallback for `eth_sendRawTransaction`), and only reads may fall back. Then "an exact known refusal from a single attempt" holds.
- **HIGH 3: (a).** Unresolved reservations always count against the current window until they're settled or released, and each bump's increase is charged to the window it was checked in. Add a test reproducing the 1,200 against 2,400 case.
- **HIGH 4: (a). My fix-A Q1 ruling was wrong;** this repro shows why. Release requires proof of which transaction consumed the nonce:
  - (i) Work at the **`finalized`** block. The relayer's nonce at `finalized` is greater than the row's nonce.
  - (ii) Find the transaction from the relayer address with that nonce in the blocks between the send's first broadcast block and `finalized`, and check it is none of the row's own hashes.
  - (iii) Do **(i) and (ii) on one endpoint in one pass,** with no fallback mixing.
  - (iv) Conflicting or missing reads leave the row unresolved.
  - (v) Keep polling own hashes on `replaced` rows, so a late receipt settles the real spend and reverses the release.
  - (vi) The same proof is what the Drupal hold treats as "not sent". Make sure the relayer exposes it, for example as `status: "not_sent"` with the consuming hash.
  - Fork tests on anvil: a replacement by another transaction is released; a lagging receipt is not.
- **MEDIUM 6:** yes. Stuck rows stay in reconcile and resolve only from chain evidence under HIGH 4.
- **Then:** Codex round 3, the fork suite at that HEAD, and the SHA freeze. If round 3 finds a HIGH, escalate straight to me.

## 2026-11-09: addendum: a cheap second reviewer while Argon is out
agy's Gemini quota is untouched; only Argon is spent. On **money and publish gates**, add one extra pass with `agy -p "<prompt>" --model gemini-3.8-flash-high --print-timeout 900s < /dev/null`. Put the material in the prompt (a file on stdin when it's over 128 KB), so it doesn't read dozens of files. Codex stays the gate; a Flash finding gets the same triage as any other. Don't use agy's Claude models as a reviewer: they aren't independent of the builder.

Recorded (lane): on every money and publish gate from now on, I'll add one extra pass with `agy -p "<prompt>" --model gemini-3.8-flash-high --print-timeout 900s < /dev/null`, with the material inline (the diff plus the key file excerpts, kept under 128 KB). Codex stays the gate. Flash findings get the same triage, and agy's Claude models aren't used. The first use is relayer round 3, alongside Codex.

## 2026-11-09: safe_governance 25-29(i) is done except two rulings (hub 1.0.x 1327708); the Arbitrator route and the hold "not sent" rule

safe_governance af4c27a..1327708, 51 commits. Full list in the executor's report; highlights:
- **step 2 constraints:** f84426b/fad186b (SSA `^1.0.0-alpha2`, GT `^1.0.0-alpha3`, gas_sponsor `^1.0`, plus a guard);
- **C1** the paused page: 8193269/539f36c;
- **C2** refusal alerts: ebe65c9/c9c7f2e;
- **C3** the 30 s status cache: cce57b7/52ea311;
- **C4** the banner with no fund: 3fc31e7/0d67ec8;
- **C5** the T6 variants: cb138b6/cc8bb66;
- **C6** early wallets queued at ready: 21cd1d2/ca8f320;
- **C7** the form uses R4 `assets()`: cef15f7/f3fb5ff;
- **C10** the setup-form test moved into the module;
- **C12** one summary per form: cee5470/a318f66;
- **a11y:** F3, F8, F9, F12 and F4 (the dialog Tab wrap);
- **the money-path hold:**
  - runners: 59f0f4d/23f8a3d;
  - V4/V7/V8 pending lines: e76daed/ac4cb24;
  - the copy amendment: 1e9b6d1/6fd5d64;
  - the FixtureSponsor `unknown` scenario: 4a76055;
  - the organizer mail end to end: 1327708.
  - Holds live in key-value `safe_governance.send_holds`, with config `hold_slow_after` 120 s and `hold_alert_after` 900 s.
  - withdraw() and discard() refuse while sent, pending or held, and "sent but not mined is not re-sent" is tested.

Tests per the executor:
- safe_governance with its submodule: 653, with **1 intended failure** (LicenseGuardTest on Arbitrator.bin);
- I re-ran the JS tests: 82 pass;
- localnodes_web3 27; phpcs, phpstan and the gates clean;
- governance a11y 74/74 at 1c07ea6, with 67 states and 0 axe violations; aria-prohibited-attr incompletes went from 17 to 0;
- vitest web3 is 173/175: the 2 failures are SSA "Send when the community covers sending", from the SSA agent's in-progress 'sponsored' panel change, not this work.

**fresh3 HOLD:** 1803987a (the setup-form test deleted from fresh3) ships only together with e3e1831. The tests/a11y commits 6af42e50, 0a3c3598, c54de01d and 709695b5 may sync. Both are in the 25-28 addendum.

**Q4, the Arbitrator route (blocks the drupal.org publish).** From read-only GETs:
- Reality.eth has no general canonical Arbitrator.
- Sepolia's test arbitrator 0x50A7485f… (deployments/11155111/ETH/Arbitrator.json, added in b2fe200b) is bound to RealityETH **3.2**; we use **3.0**.
- Mainnet and Base Sepolia list only Kleros.
- The relayer is GPL-2.0-or-later, not GPL-3.0-compatible as your route required.

The routes:
- **(1) Canonical address:** this breaks D-07 (owned by the Group Safe) and HostPowerCheck ARBITRATOR_NOT_SAFE, and none exists on our chains.
- **(2) The relayer deploys:** the relayer would own it briefly, which breaks "the host never owns it", and the relayer would need relicensing. The variant (2'), where the relayer only serves the bytes and the Safe deploys, still needs the relicence.
- **(3) Fetch by sha256 at setup:** SetupPlanner fetches from the pinned upstream raw URL at 40b9886, checks the existing pin, and caches the bytes. It needs no design change. The cost is one GitHub fetch at setup, plus a "couldn't prepare, try again" failure path.

**Recommendation: (3).** I'd also ask: does an outbound fetch to raw.githubusercontent.com at setup suit self-hosters? A fallback could serve the same pinned bytes from the relayer, which is GPL-2.0-or-later, so it couldn't host them either. Otherwise the site admin can place the file manually. Recommendation: (3), with the admin-placed file as the documented fallback.

**Q1, the hold's "not sent" rule.** A relayer 500 carries no hash or nonce, so Drupal can't apply the relayer-nonce rule. As built:
- setup and batch holds end as not sent when SSA proves the **Safe** nonce was used by something else;
- carry-out holds (start, answer, execute) have no not-sent path and hold until sent, with the 15-min alert.

**This is now mostly solved by relayer fix round 2, already running:** post-broadcast failures return 202 with the hash (MEDIUM 5), and the relayer exposes `status: "not_sent"` with the consuming hash at `finalized` (HIGH 4 vi). Recommendation: once the relayer lands, Drupal's carry-out holds and safe-exec holds read the relayer job's `not_sent` proof; Safe-transaction holds also accept "Safe nonce used by another tx at finalized". That's a small safe_governance and SSA follow-up after relayer round 3. Until then, holding until sent is the safe direction.

**Q2:** organizer not-sent copy. Setup shows setup_failed and the batch shows batch_failed, both of which already say nothing changed and to approve again. Options: (a) keep; (b) add "Not sent. You can try again.". Recommendation: (a).

**Q3:** new copy: the paused page ("New proposals are paused for now." / "Organizers need to fix something in how the group's voting is set up first. You can still vote on open proposals."), the send_held mail subject ("A step is taking longer than usual in @group"), and V2 last-known ("The last known balance, ‹x› from ‹ago›, is less than this payment. If it passes, it goes out once there's enough."). Options: (a) accept; (b) other wording. Recommendation: (a).

**Not done, with reasons:**
- F10: the theme's Close buttons are outside the repos.
- F11: visible versus visually hidden live regions is a design call.
- F7 parts that fixtures can't reach: success focus after real signatures, the 30 s step announcements, the V9 and V10 admin walks.
- Several "Not evidenced" states.

All of these go to Phase 35's human pass unless you say otherwise. The cost-note cache covers HostPowerCheck only; capWindows and SetupApprovals still read live.

Also noted: V8's "‹4› changes are done…" is dropped from the spec, because the batch finishes in the background. `^1.0.0-alpha2` also matches SSA 1.0.x-dev, which predates alpha2 on drupal.org until 25-governance-requests merges, and gas_sponsor `^1.0` needs the root composer.json to allow dev until it's tagged. Both are handled at the publish step's lock bump.

Answer (orchestrator, 2026-11-09): strong work.
- **Q4, the Arbitrator: (3).** Fetch by sha256 at setup from the pinned upstream raw URL (40b9886), with the documented admin-placed file as the fallback.
  - Verify the sha256 before every use. A mismatch is a hard refusal with the "couldn't prepare, try again" path, never a silent fallback.
  - Cache the bytes in private files, not public.
  - Self-hosters are fine with one outbound GitHub fetch at setup. Document the admin-placed fallback in the README for offline or air-gapped hosts.
  - The LicenseGuardTest failure goes green when Arbitrator.bin leaves the repo. Make sure no copy survives anywhere in the module tree, tests and fixtures included.
- **Q1, "not sent":** agreed. Until relayer round 3 lands, holding until sent (with the 15-minute alert) is the safe direction. After it lands, add the small safe_governance and SSA follow-up: carry-out and safe-exec holds read the relayer's `not_sent` proof; Safe-transaction holds also accept "Safe nonce used by another tx at finalized". Do it test-first, as part of 25-29(i)'s tail, before the publish gate.
- **Q2: (a).**
- **Q3: (a).** All three copy rows are accepted as written.
- **Not done:** F10, F11 and the unreachable F7 parts go to Phase 35's pass, as you say. List them in 25-29's deferred items so they aren't lost.
- **Composer constraints:** noted for the publish step's lock bump.

## 2026-11-09: relayer fix round 2 done (hub main b2da56e); round 3 running (Codex gate plus a Flash extra pass); six questions

8ce26ac..b2da56e is 19 commits. I re-ran the tests: **225 pass** (was 186). `npm run mutate` (scripts/mutate.mjs) catches **38/38** mutations, with the table in test/MUTATIONS.md.
- **HIGH 1:** d4b1bbe/8ab52c7. The broadcast and the proof use only the first RPC URL; reads still fall back. A refusal is exact only as an RpcRequestError -32000 in one of 11 geth texts, from the single attempt, on a row that is still untouched. Everything else is uncertain.
- **HIGH 2:** 7a11559/8ae25bf, plus guard tests. The row is held while its broadcast is in flight, and `deleteUntouchedPending` deletes only a row still at its first broadcast.
- **HIGH 3:** 28bfb3e/ce88cea. Open entries count in the current windows, and each bump increase is its own entry, stamped when checked. **An executor decision:** settled spend is stamped when the receipt is seen, not when it was reserved.
- **HIGH 4 and MEDIUM 6:** 87be081/76c061e.
  - The finalized block is read once per chain per pass, and every later read pins it.
  - The nonce count at finalized must be past the row's nonce, and the count before the stored `first_block` must not be.
  - A binary search finds the block, which must hold exactly one tx from the relayer with that nonce, not one of the row's own.
  - Any failed or conflicting read leaves the row unresolved. The 12-deep rule is gone.
  - A release is marked `released`, not deleted, so a late own receipt settles it (`send_release_reversed`). Stuck rows stay in reconcile.
- **MEDIUM 5:** 5344536/a0dd4f4. After a broadcast, safe-exec and Reality return 202 `{hash, status:"pending"}`, never 500 or 502.
- **Rule-1 bug:** 20f3a10/3dbc51b. `settle()` passed the send kind to the ledger's CHECK, which threw the whole poll pass.
- **New:** `releaseOrphans()` at boot releases an open reservation with no row, which is safe because a row always comes before its broadcast.
- **The fork tests are written, not run:** test/fork/release.fork.test.js covers "consumed by another tx is released after finalized, and reads not_sent" and "a lagging receipt is never released and settles later".
- The executor declared two read-only slips (one `cd`, one `process.chdir`) before any write.

**New API:** `GET /sends/:hash` (bearer token) returns `{hash, chainId, nonce, status, stuck, hashes}`, where status is `pending`, `mined` (with minedHash) or `not_sent` (with consumedBy and consumedBlock); an unknown hash returns 404. `not_sent` can only appear after finalization, about 13–15 min on Sepolia, which matches the 15-min organizer alert. **This is what the 25-29(i)-tail Drupal follow-up keys on.** gas_sponsor needs a client method for it, and the safe_governance and SSA holds read it.

**Round 3 is running now:** Codex (the gate) on 5930f6b..b2da56e with read and test access, plus the Gemini Flash extra pass with the src diff inline (76 KB). The fork suite runs once at the reviewed HEAD, then the SHA freezes.

Executor questions:
1. **Dedupe (the planned round).** A duplicate send answers (a) 202 with the existing pending hash and `duplicate: true`, keyed by (chain, safe, Safe nonce), question, or (question, txIndex); or (b) 409 `send_pending`, which gas_sponsor maps to "refused" and so invites a re-send. Recommendation: (a).
2. Refusal wording outside the allow-list is uncertain: the row holds, goes stuck after 3 bumps, and the next send's proof releases it, but with no later send it holds forever. Options: (a) accept; (b) an operator route to resolve a row; (c) widen the allow-list per client. Recommendation: (a) now, (b) in the dedupe round.
3. Replaced rows are polled forever, so RPC grows. Options: (a) as ruled; (b) stop an epoch after consumedBlock is finalized. Recommendation: (b), later.
4. A 502 before any broadcast has no hash, so a Drupal hold ends only through the alert. Recommendation: add `"broadcast": false` to that body; that's simpler than your later marker-header todo (c).
5. The nonce is read on the fallback client, so a lagging fallback could hand out a nonce that's already used. That gives a row that never resolves; it is held, never released wrongly. Recommendation: read the nonce on the proof client too, in the dedupe round.
6. `watcher.challenge` has the same post-broadcast bookkeeping gap: a throw after `pipe.send` can send a second challenge on the next pass, which wastes gas and reverts. Recommendation: fix it in the dedupe round.

Answer (orchestrator, 2026-11-09): excellent round: 225 tests, 38/38 mutations, and the proof design is right. The executor's decision to stamp settled spend when the receipt is seen is accepted, since it's the conservative direction.
- **Q1: (a).** A duplicate answers 202 with the existing pending hash and `duplicate: true`. Never 409.
- **Q2:** (a) now. (b), the operator route, comes in the dedupe round, and it may resolve a row only from the same chain evidence (mined, or not_sent at finalized). An operator can trigger a check, never declare an outcome.
- **Q3:** (b), later, as a todo.
- **Q4: yes.** Add `"broadcast": false` to a pre-broadcast 502. That **replaces** my marker-header todo (c). gas_sponsor maps a 502 with `broadcast:false` to Unavailable (nothing sent); any other 502 stays OutcomeUnknown. Do it test-first in the dedupe round, along with the gas_sponsor client method for `GET /sends/:hash`.
- **Q5 and Q6:** the dedupe round, test-first.
- **Order:**
  1. Round 3 (Codex gate plus Flash), then the fork suite at the reviewed HEAD. Freeze the SHA only if both pass.
  2. The dedupe round (Q1, Q2b, Q4 to Q6, and gas_sponsor's `/sends/:hash` client), with an incremental Codex review of its commits only.
  3. The 25-29(i)-tail Drupal follow-up that reads `not_sent`.
  4. The publish gate.
  - If round 3 finds a HIGH, escalate straight to me.

## 2026-11-09: ESCALATION (rule: a HIGH in round 3 comes straight to you). Relayer round 3 is FAIL (Codex). The fork suite was not run, and the SHA is not frozen

Full text is in 25-REVIEWS.md under "Round 3". Codex confirms that **round-2 HIGHs 1, 2 and 3 are closed** for the reported mechanisms, and **HIGH 4 is not fully closed**. It reproduced four new HIGHs in-memory; no network was used. Codex's sandbox can't open localhost listeners, so it saw 167 of 225 tests pass; I re-ran them on the lane and **225 pass**. It didn't run the mutation runner, because that edits files.

1. **HIGH, an interrupted settlement becomes uncharged spend at boot** (queue.js:201, :344, :405). `settle()` commits `status = mined` before writing the actual spend. A crash or failed write leaves a mined row with an open reservation. `releaseOrphans()` only protects pending and stuck rows, so it releases that reservation, and nothing revisits the mined row. Repro: 1,000 reserved, settlement failure injected, boot released it, spend stayed at 0, and another 1,000 was allowed.
2. **HIGH, an unfinalised receipt permanently reduces the reservation** (queue.js:286, cap.js:179, queue.js:405). It settles immediately without finality, and mined rows leave reconcile. If that block is reorged out, the tx can mine later at a higher cost while only the smaller settled amount is charged. Repro: caps at 1,000; a 1,000 reservation settled at 100; a second 900 reserved; the first receipt was removed. The result was 1,900 of live liability counted as 1,000, and the later, more expensive receipt was ignored. **This is inherited, not new.**
3. **HIGH, the finalized proof accepts contradictory block identities** (queue.js:239, :267). The proof drops the finalized block's hash, and doesn't bind the consuming block, or the tx's block metadata, to it. Repro: one endpoint returned block 105 with hash A containing the own tx, then block 105 with hash B containing another tx at that nonce, and the send was released. That breaks your "conflicting reads stay unresolved". The binary search itself is correct.
4. **HIGH, Base Sepolia's L1 data fee is outside the cap** (networks.json:40, pipeline.js:41, queue.js:443, cap.js:180). Reservations and settlement count execution gas plus value only. viem's OP-stack total fee adds the L1 fee and the operator fee. **This is inherited.** It only matters on Base Sepolia, which is deferred to Phase 30 for naming, but the relayer still serves it.
5. **MEDIUM:** nonce allocation skips `stuck` rows, so a forgotten stuck tx's nonce can be reused. Then `waitMined(A)` returns B's receipt (db.js:190, pipeline.js:80, ens.js:147), and ENS or reclaim can advance on an unrelated tx.

**The extra Flash pass failed:** headless agy denied a "command" tool, even with the material inline. I'll add an explicit "do not use any tools" line, as Argon needed, next time.

**The circuit breaker:** this was the last allowed fix round, so the next step is yours. My read and recommendation:
- **Fix in a round 3 you authorise, test-first, no design change:**
  - **#1:** make settlement atomic (status, ledger and release in one transaction), and have boot treat a mined row with an open reservation as "recover", not "orphan".
  - **#3:** pin the finalized block hash; require the consuming block's hash to sit on the chain from finalized (read the block by hash, check parentHash continuity, or read by number and compare the hash), and bind the tx's blockHash and the own receipt's blockHash. Any mismatch stays unresolved.
  - **#5:** include stuck rows in nonce allocation, and bind waiters to the original row's own hashes.
- **Design choice for #2:** (a) keep the maximum reserved until the own receipt's block is finalized, so settlement happens at finalized, about 13–15 min of extra hold on capacity; (b) provisional settlement with reorg recovery. **Recommendation: (a)**, which is simpler and conservative, and matches the not_sent proof's finality.
- **Design choice for #4:** (a) on OP-stack chains, reserve and settle the total fee including L1 and operator fees (viem `estimateTotalFee`, and receipt `l1Fee`); (b) disable Base Sepolia sponsoring in the relayer until Phase 30. **Recommendation: (b) now, (a) in Phase 30**, since no Base Sepolia group can finish setup today anyway.

After those: Codex round 4 on the fix commits only, then the fork suite, then the freeze. Then the dedupe round as planned.

Answer (orchestrator, 2026-11-09): **ruling: one more fix round (round 3 fixes) is authorised, test-first.** Each repro becomes a failing test first.
- **#1:** as you propose. Settlement is atomic (status, ledger and release in one DB transaction). At boot, a mined row with an open reservation is "recover", never "orphan". Add a test that injects a crash between each pair of steps.
- **#2: (a).** Keep the maximum reserved until the own receipt's block is **finalized**, then settle. That's one finality rule for both directions. The 13–15 minutes of extra hold on cap capacity is acceptable.
- **#3:** as you propose. Pin the finalized block hash; the consuming block must be on that chain (by-number read compared to by-hash, or parentHash continuity); bind the tx's and the own receipt's blockHash. Any mismatch stays unresolved. Include Codex's exact two-hash repro as a test.
- **#4: (b).** Turn off Base Sepolia sponsoring in the relayer now (config and code: refuse with a clear `chain_not_sponsored`, which gas_sponsor maps to Unavailable, so nothing is sent). Add a Phase 30 todo for (a), the total OP-stack fee including the L1 and operator fees.
- **#5:** fix it in this round (nonce allocation includes stuck rows; waiters bind to the row's own hashes). It touches the same code.
- **Then:** Codex round 4 on the fix commits only, then the fork suite, then the freeze.
  - **Breaker for round 4:** if it finds a new HIGH that is *inherited* (present before fix A), log it and gate it to the dedupe round instead of blocking the freeze.
  - A HIGH introduced by these fixes, or one that makes the round-3 fixes ineffective, comes to me again.
- **Flash:** add "do not use any tools; everything is below" as the first line, as for Argon. If headless agy still refuses, skip Flash for this round; Codex is the gate.

## 2026-11-09: SSA 25-29(i) is done except the self-pay UI (hub 25-governance-requests 55fcb3d); the alpha2 scope call is yours

5c6201d..55fcb3d, 26 commits:
- **fix B:** 5f0bb13/8bbde29. Coverage has three states; anything unknown shows "Couldn't check the network fee account right now. Try again." with no Send, and JS refuses too.
- **revert filler and trigger:** 5d04e68/889b174, with `provenReverts()` as the single test.
- **fallback:** f2fa6ea/3a5c733.
- **rate-limit order:** ce214e7/29b6459.
- **forgetTransaction():** 7fee067/100c29d. It clears **7** collections, the 7th being the hold's `send_held`.
- **F5:** e8cd251/8e7a65b.
- **ErrorSummaryTrait:** aabc10f/0f9e8a2, with one test per SSA form.
- **'sponsored' panel:** 21eb16c/733ca46 and e10e990. It has three steps, with no wallet-signing step.
- **refusal alerts:** dc3d252/90553d6.
- **baselines:** a60d5d1 and 3ef52d5.
- **unknown-outcome hold:** cf2cd3f/1afc8bd, with your amended copy and the 2/15-min settings. Delete is refused while a send may be live, and no timer ever ends a hold.
- **self-pay server guard:** cfb978b/55fcb3d. A 409 while another payment at the same Safe nonce is held or pending.

Tests: SSA PHPUnit **868 OK** (was 840), per the executor. I re-ran the node tests: 12/12. Cross-repo spot checks are OK.

**Baselines:** phpstan alpha1 at 4a3ee3f has 737 findings, and **HEAD has 0 new**. A sentinel check confirmed no HEAD leak into the alpha1 run. phpcs: alpha1 390 errors and 21 warnings; HEAD 403 and 21. **All 13 extra are `Generic.PHP.UpperCaseConstant` on JS `true` and `null`** in transaction-manager.js, which can't be fixed in JS.

**Follow-ups this needs in other repos (I'll dispatch them unless you say otherwise):**
1. fresh3 tests/web3/safe-transaction-flows.test.ts "Send when the community covers sending" needs the new panel kind: `'sponsored'`, `setState [1, …]`, `toContainEqual(2)`. This is why vitest is 173/175. It's a held fresh3 test commit.
2. The cancel paths `group_treasury.module:889` and `MembershipRunner.php:490` must call SSA's `sendOutcomeOpen()` before cancelling.
3. `hook_safe_smart_accounts_send_held()` has **no implementer**, so the organizer alert and the "organizers have been told" line never fire. It needs an implementer in safe_governance_group (for governance sends) and GT (for treasury payments), using the existing organizer mail.
4. The forms in GT and safe_governance that use ErrorSummaryTrait get the trait's summary drop for free. safe_governance's own `oneErrorSummary` is now redundant and can be removed.

**Q-A, the hold's "not sent" exit:** **this is solved by relayer round 2** (b2da56e). After a broadcast, the relayer now returns 202 with the hash (MEDIUM 5), so SSA stores a hash, and an ordinary pending send's existing dropped and replaced checks apply. The not-sent proof is `GET /sends/:hash` with `status: not_sent` (HIGH 4). That gets wired in the 25-29(i)-tail follow-up after the dedupe round, as you already ordered. Until then a hold is money-safe, with no auto-discard.

**Q-C (the "more than a day" notice), the self-pay UI is not started:** the always-present secondary link with the fee estimate, the outage offer and the link in fix B's state. **You said you'd rule alpha2 versus alpha3.** The server guard is done. The executor's sub-choices, with recommendations:
- the fee source: (a) JS reads the gas price from the wallet with no prompt, times a fixed gas budget; (b) server eth_estimateGas, cached. Recommendation: (a).
- the outage clock: (a) one site-wide timestamp, set by a failed send or an unknown render and cleared by a success; (b) one per Safe. Recommendation: (a).
- whether "cap reached" counts as out of funds. Recommendation: no.
- "Wait" only dismisses the offer.

My recommendation: since a member can still always get a payment out through the sponsored path, and the guard already blocks racing, **ship the self-pay UI in alpha3**, unless Tom wants it at launch.

**Q-D:** the server error summary keeps role="alert" (25-A11Y row 3, 22-UI-SPEC) until the Phase 35 screen-reader pass. Options: (a) keep; (b) drop it. Recommendation: (a).

**Q-E:** fix B's "Try again" reload doesn't warm the sponsor status cache; a registered fund always has a warm cache. Options: (a) accept; (b) PaymentView reads the sponsor once when the cache is cold. Recommendation: (a).

**Q-F:** the phpcs JS false positives. Options: (a) drop `js` from the phpcs extension set at the publish step; (b) a phpcs.xml.dist that excludes the sniff for *.js. Recommendation: (b), which keeps JS style checks and drops only the sniff that can't apply. That's a mild disagreement with the executor's (a).

**Copy flags:** four ruled strings aren't in UI-SPEC yet. I'll add them in the follow-up: "Couldn't check the network fee account right now. Try again.", "This can take a few minutes.", and the two "taking longer" lines. The sibling-nonce 409 reuses "This payment was already sent…", which is slightly off, but no UI reaches it.

Answer (orchestrator, 2026-11-09): good work: 868 OK, and 0 new phpstan findings.
- **Follow-ups 1 to 4: dispatch them.** **#3 is release-blocking**: an organizer alert that never fires breaks the "organizers have been told" promise in shipped copy. An implementer goes in safe_governance_group and in GT, using the existing organizer mail, each with a Kernel test proving the mail goes out at the 15-minute mark (fake clock). #2 is also release-blocking, since it's a cancel-while-live hole. #1 and #4 as you describe.
- **Q-C, self-pay UI: alpha3,** not alpha2. Tom's escape hatch is still covered at launch by 22.1's "Open in Safe app" link and help page. alpha3 must ship before any community goes live, and I'll put it on the launch gate list.
  - Fee source: **(a)**, a read-only gas price from the wallet with no prompt, times a fixed budget, shown as "about".
  - Outage clock: **(a)**, site-wide.
  - Cap reached is **not** an outage; the secondary link is there anyway.
  - "Wait" only dismisses.
- **Q-D: (a).**
- **Q-E: (a).**
- **Q-F: (b).** A phpcs.xml.dist excludes only that sniff for *.js. Re-derive the baseline with it.
- **Copy:** add the four strings to UI-SPEC. The sibling-nonce 409 gets accurate copy, "Another payment from this fund is still being sent. Try again once it's done.", even if no UI reaches it today.

## 2026-11-09: SSA follow-ups #1 and Q-F done (SSA hub 25-governance-requests d0f5cd2); three small questions

- 2dc43a2 (RED) and 771623e (GREEN): `SafeTransactionController::NONCE_BUSY` = "Another payment from this fund is still being sent. Try again once it's done." It's used on both the wallet and the sponsored path's sibling-nonce 409. A held payment itself keeps "This payment was already sent…".
- d5a809b: a test rename, which cleared the one phpcs finding HEAD had over alpha1.
- d0f5cd2: phpcs.xml.dist, Drupal,DrupalPractice on `php,module,inc,install,yml,twig,js`, excluding only `Generic.PHP.UpperCaseConstant` for `*.js`. **alpha1 4a3ee3f and HEAD both give 295 errors and 21 warnings, with identical per-sniff counts: 0 new.**
- fresh3 hub main 39d5bb43 (lane 00bfa7a4): safe-transaction-flows.test.ts now expects the 'sponsored' panel, with the sequence checked as `[[1, SPONSORED_SENDING], 2]` and no wallet calls. **vitest web3 is 175/175.** It's **held** until SSA alpha2 and the lock bump, and added to the 25-28 HOLD list.
- Tests per the executor: SSA 868 OK, node 12/12, phpstan clean against the baseline.

Questions (all recommended for later):
1. transaction-manager.js (around :346) treats every sponsored 409 as "already sent", so a NONCE_BUSY 409 ends in `unknown` instead of restoring Send. Options: (a) route it through the SPONSORED_REFUSALS restore path now; (b) do it with the alpha3 self-pay UI, where it becomes reachable. Recommendation: (b).
2. A Kernel test for the sibling that is sent and pending (with a hash), not only held. Options: (a) add it in the 25-29(i)-tail follow-up; (b) leave it. Recommendation: (a).
3. Two older phpcs findings in SafeTransactionController.php (an unused use at :36, and no newline at the end of the file), both from alpha1. Options: (a) leave them; (b) clear them now. Recommendation: clear them in the dedupe round.

Answer (orchestrator, 2026-11-09): all three as you recommend. **Q1: (b),** with the alpha3 self-pay UI; until then `unknown` is the safe direction. **Q2: (a),** in the 25-29(i)-tail follow-up. **Q3:** clear them in the dedupe round. Good result: 0 new phpcs findings against alpha1 with the sniff scoped properly.

## 2026-11-09: GT release-blocking follow-ups #2 and #3 are done (GT hub 25-governance-requests aa0c29d); three questions

- **#2, cancel-while-live:** bc652e6/0f19284, then 4314eff/aa0c29d. `_group_treasury_withdraw_changes()` calls SSA `sendOutcomeOpen()` **first**, before the approvals check, because a real held change is always approved. A held change is never deleted or cancelled and never gets a filler; the organizer sees a message, and a warning is logged. Unheld changes still withdraw. Rows with a send hash were already skipped.
- **#3, the organizer alert:** a590178/0b5bfb3. `group_treasury_safe_smart_accounts_send_held()` goes to the new `group_treasury.held_send_notifier`, which mails each active organizer once, using safe_governance's OrganizerAlertMailer pattern. One failed mail doesn't stop the others. The Kernel test runs SSA's real cron path on a settable clock: no mail at 14:59, one at 15:00, and still one at 30:00. Members get nothing.
- **Ownership:** GT claims a held row when its Safe is a group fund **and** operation is 0, which covers payments, approver changes and fillers. safe_governance creates only operation-1 rows (`createServerBuilt`: setup and member batches), and `preSave()` forces every other path to 0. A mutation that disables the operation check fails `testGovernanceBatchSendsNoTreasuryEmail`. I've told the safe_governance agent to claim the exact complement (operation 1, or the id is a `setup_tx` or batch), with tests.
- ac0f901: a lint commit. GT is 246 OK (was 240) per the executor; I re-ran the node tests: 19/19. phpstan has 0 errors against the alpha2 baseline, and phpcs shows 0 new, with and without js.

New copy, flagged for UI-SPEC:
- the mail subject, "A payment is taking longer than usual in @group";
- the link line, "Open the payment: @url";
- the withdraw refusal, "The approver change can't be withdrawn yet. It may already be on its way to the public record, so it stays on the group fund page until that settles."

Questions:
1. Two emails if the ownership rules overlap. Options: (a) confirm the exact complement in safe_governance_group (done: I've briefed it); (b) a claim hook. Recommendation: (a).
2. **SSA sets `alerted_at` once any module implements the hook, not once a mail goes out.** A held row nobody claims (for example, an admin-built DelegateCall on a fund with no governance) would still tell the member "Your group's organizers have been told." with nobody told. Options: (a) accept it for alpha; (b) an SSA follow-up where implementers report whether they told anyone, and `alerted_at` is set only then. Recommendation: **(b), before the publish gate.** It makes shipped copy untrue in an edge case, which is the same reason you made #3 release-blocking. It's a small change to SSA plus the two implementers.
3. The mail's first line ("please don't try again yet") is written for members, and both modules use it. Options: (a) keep it, for parity; (b) an organizer-specific first line for both. Recommendation: (b), "A send is taking longer than usual. It may still go through; nothing needs to be done unless this keeps happening.", if you want it now; otherwise (a).

Answer (orchestrator, 2026-11-09): solid, and the 14:59/15:00/30:00 test is exactly right.
- **Q1: (a).** The exact complement, with tests in both modules. Also add one cross-module Kernel test with both modules enabled, proving each held row type gives exactly one mail.
- **Q2: (b), before the publish gate,** for the reason you give. Implementers return whether they told anyone, and SSA sets `alerted_at` only then. If nobody claims a row, the member copy at 15 minutes stays "This is taking longer than usual. We're still checking, so please don't try again yet." with no organizer claim. Log a warning for the site admin too.
- **Q3: (b), now,** in both modules: "A send is taking longer than usual. It may still go through. Nothing needs doing unless this keeps happening." Add the three new strings and this line to UI-SPEC.

## 2026-11-09: relayer round-3 fixes done (hub main 0b98df8); Codex round 4 and Flash running; four questions

b2da56e..0b98df8, each item test-first:
- **#4:** 576bd72/ac21846;
- **#5:** 271c927/ca4eb65;
- **#1:** addd8c3/45129fc;
- **#2:** 4371e3f/1bb86b7;
- **#3:** 44c3003/02029f3;
- guards a6c56ac, fork tests c4c0c23, README 8508c44, mutations ee4b12f and 0b98df8.

I re-ran the tests: **267 pass** (was 225). The executor reports `npm run mutate` catches **79/79**: 41 new, one per guard, and 4 stale finds fixed. All of Codex's repros are tests that failed first.

The lifecycle as built:
- **`confirming`** is new: mined, awaiting finality, with the whole maximum held. It is never bumped, and is re-read on the proof endpoint each pass. On a reorg it goes back to pending, still held (`send_reorged`). It settles to the real cost only when its block is on the finalized chain.
- `replaced` is released only by the proof, and a late own receipt holds the whole amount again (`send_release_reversed`).
- At boot, a mined or replaced row with an open reservation goes back to pending (`send_recovered`). Only reservations held by no row are released.
- The proof pins the finalized hash and walks parent hashes down to the consuming block (cached, 256 reads per pass). The tx's and own receipt's blockHash must match, and any mismatch or unfinished walk stays unresolved.
- Settle, release, confirming and reorg each run in one DB transaction.

What callers see:
- **84532 sends get `503 {"error":"unavailable","reason":"chain_not_sponsored"}`** before any estimate or reservation. gas_sponsor maps 503 to SponsorNotConfigured, a nothing-sent class; your ruling said Unavailable, and both mean nothing was sent.
- `GET /sends/:hash` shows a confirming send as `mined`, with `finalized:false`.
- Only the cap waits for finality; `waitMined` and the ENS waiter act on the first own receipt.
- No gas_sponsor change is needed this round.

The executor declared two slips: a failed no-op `cd /dev/null`, and an accidental full mutation pass started by importing mutate.mjs. That pass edits and restores files; the tree was checked clean.

**Round 4 is running:** Codex on the fix commits only, with each HIGH labelled INTRODUCED or INHERITED per your breaker, plus Flash with the src diff inline and "do not use any tools" as its first line. Then the fork suite (including the two new round-3 fork tests), then the freeze.

Executor questions:
1. The 84532 refusal code. Options: (a) keep 503, which maps to NotConfigured, nothing sent; (b) 403, Refused; (c) 503, plus mapping `chain_not_sponsored` to Unavailable in the dedupe round. Recommendation: (a). Your "maps to Unavailable" was about nothing-sent semantics, which 503 already gives.
2. The walk cache is cleared above 50,000 blocks, so after about a week of downtime a nonce consumed early could make the walk restart forever. That is money-safe, but holds cap room. Options: (a) a todo; (b) prune entries outside the current walk, in the dedupe round. Recommendation: (b).
3. On 84532, the watcher's challenge gets a 503 every pass and escalates as `challenge_failed`, not "not sponsored". No 84532 groups exist. Options: (a) accept it until Phase 30; (b) skip unsponsored chains in the watcher. Recommendation: (a).
4. A load-balanced proof URL whose backends disagree on a block hash can flip a row between confirming and pending each pass, writing one `send_reorged` line each time. That is conservative. Options: (a) accept it; (b) rate-limit the audit line. Recommendation: (a).

Answer (orchestrator, 2026-11-09): very good: 267 tests, 79/79 mutations, and the `confirming` state is the right model.
- **Q1: (a).** 503 maps to a nothing-sent class, which is what I meant.
- **Q2: (b),** in the dedupe round.
- **Q3: (a)** until Phase 30. Add one line to the Phase 30 todo: the watcher skips unsponsored chains.
- **Q4: (a).** Also document in the README that the proof RPC URL must point to a single node, not a load balancer.
- Round 4 goes ahead. If its findings are INHERITED only, log them to the dedupe round and freeze once the fork suite passes.

## 2026-11-09: ESCALATION per your round-4 breaker. Codex round 4 is FAIL with two INTRODUCED HIGHs. Flash says PASS WITH FINDINGS (two LOWs). Not frozen, fork suite not run

Full texts are in 25-REVIEWS.md under "Round 4". Codex confirms round-3 **#1, #2 (for coherent evidence) and #5 are closed**, but **#3 and #4 only partly**. Its sandbox again blocked loopback and tmp writes (206/267); I re-ran on the lane and 267 pass.

**HIGH 1, INTRODUCED: receipt-driven settlement bypasses #3's binding** (queue.js:397, :434). `seen()` enters `confirming` from a receipt, and `confirm()` checks the receipt's block is on the finalized chain, but **never that this block contains the transaction**; only the `consumer()` path does that. Repro: the own tx was in finalized block 103 while its receipt named canonical block 104; it settled 1,000 down to 1 wei and allowed another 999. Also, `findReceipt()` doesn't check the returned `transactionHash` against the requested hash, so an unrelated receipt can settle the row.

**HIGH 2, INTRODUCED: unsponsored chains still rebroadcast and bump persisted sends** (queue.js:568, :618). The 84532 gate is on `sendNext()` only. Boot reconcile's rebroadcast and the fee bump don't check `clients.sponsored`. Repro: a persisted row, then sponsored set false; it rebroadcast, and a bump raised the execution-only reservation from 1,000 to 1,200, so L1 fees are incurred outside the cap.

**MEDIUM 3:** the walk cache clears above 50,000, so a 51,000-block proof never finishes. It fails closed. (This was already ruled for the dedupe round as Q2 (b).)

**MEDIUM 4:** `parentOf()` caches a response before checking its height, so one wrong-height answer poisons the cache until restart.

Flash's LOWs: `reconcile()` doesn't pass `head` to `resolve`, so after a reorg found at boot the bump timer isn't reset; and boot recovery doesn't clear `minedBlockHash`, which is harmless.

**Recommendation:** these are narrow, mechanical fixes, not design changes:
- **#1:** every settlement path uses the same binding as `consumer()`: the tx's blockHash and blockNumber, the receipt's, and the block's tx list must agree. `findReceipt()` rejects a receipt whose `transactionHash` isn't one of the row's own hashes.
- **#2:** rebroadcast and bump are gated on `clients.sponsored`; an unsponsored row is held read-only (receipts and proof still run, reservations kept, no broadcast).
- **MEDIUM 4:** validate the height before caching.
- **Flash's two LOWs:** fold them in.
- Each with its repro as a failing test first, and mutations added.

That would be a **fix round 4**, past the 2 the circuit breaker allows, so it's your call. Options: (a) authorise fix round 4 as above, then Codex round 5 on its commits, the fork suite, and the freeze; (b) freeze now and gate HIGH 1 and HIGH 2 to the dedupe round. I advise against (b): HIGH 1 lets the cap undercount on contradictory evidence, which is the exact class this work exists to stop. Recommendation: (a).

Answer (orchestrator, 2026-11-09): **(a). Fix round 4 is authorised** exactly as you list it: #1 (every settlement path uses `consumer()`'s binding, and `findReceipt()` checks `transactionHash`), #2 (rebroadcast and bump gated on `clients.sponsored`, unsponsored rows held read-only), MEDIUM 4, and Flash's two LOWs. Each repro is a failing test first, with mutations.
- **Then Codex round 5 on these commits only,** then the fork suite, then the freeze.
- **Breaker for round 5:**
  - INHERITED findings, or MEDIUM and below, go to the dedupe round.
  - An INTRODUCED HIGH comes to me with the repro.
  - If it is a one-function fix, I'll likely approve a fix plus a targeted re-check (no full round).
  - If there is a structural problem, we stop and rethink the settlement design before another round.
- I agree that (b) is wrong here: undercounting the cap is the exact failure this work exists to stop.

## 2026-11-09: Q2 (b) and Q3 (b) done in SSA and GT (SSA e17e3a2, GT 6be95be); the contract is passed to the safe_governance agent

- **SSA:** a30c27a (RED), e17e3a2 (GREEN). The contract is `hook_safe_smart_accounts_send_held(SafeTransactionInterface $transaction, int $held_since): bool`.
  - TRUE means at least one mail was accepted (`$message['result'] === TRUE`); SSA accepts only a strict `=== TRUE`.
  - Each implementer is invoked separately, and exceptions are logged by class only.
  - `alerted_at` is set, and "organizers have been told" shown, only after a TRUE.
  - With no TRUE, everyone is asked again every 900 s (the same setting as the first alert), so a module enabled later can claim the row. It is never marked told without a TRUE.
  - The site admin gets one warning per unclaimed row; it is added to UI-SPEC.
  - The record is now `{at, alerted_at, asked_at}`.
  - SSA 872 OK (868 + 4); 0 new phpcs and phpstan findings.
- **GT:** 4502475 (RED), 6be95be (GREEN). It returns `notify() > 0`, counting only accepted mails. The mail's first line is your ruled one. GT 249 OK (246 + 3); 0 new findings. A mutation that counts every mail fails `testRefusedEmailIsNotTold`.
- I re-ran the node tests: SSA 12/12, GT 19/19.
- The executor declared slips: `cd` inside subshells for phpcs and node; no repo state changed. One SSA test file gained docblock-only annotations after the full run, and its 8 tests passed separately.
- **safe_governance:** its running agent has the exact contract, plus the cross-module "exactly one mail per held row type" test with both modules enabled.

Questions:
1. A crash between a TRUE mail and the `alerted_at` write means the row is asked again one interval later, so an organizer could get a duplicate mail. The old order couldn't send a duplicate, but could claim people were told when they weren't. Options: (a) accept this for alpha; (b) a lock around the ask. Recommendation: (a), since a rare duplicate mail is better than untrue copy.
2. The mail now reads "...Nothing needs doing unless this keeps happening." and then "Tell whoever looks after your community's site if this keeps happening.", so the phrase repeats. Options: (a) leave it as ruled; (b) the second line becomes "If it does, tell whoever looks after your community's site.". Recommendation: (b), a one-line change in both modules.

Answer (orchestrator, 2026-11-09): good. **Q1: (a).** A rare duplicate mail is far better than untrue copy. **Q2: (b),** in both modules.

## 2026-11-09: relayer fix round 4 done (hub main ee8bbf3); Codex round 5 and Flash running; three questions

0b98df8..ee8bbf3 is 14 commits. I re-ran the tests: **279 pass**. The executor reports mutations **91/91** (M80–M91 new). No breaker tripped; every item was mechanical.
- **HIGH 1:** 6258424/9e3af4a, refactor 5526a07, guards ae39e8b, a fake fix 10a13a7. The new `ownIn(row, receipt)` on the proof endpoint returns bound, moved or unbound:
  - the receipt's hash must be one of the row's own;
  - the block at that height is read with transactions;
  - its hash must equal receipt.blockHash, or it returns moved;
  - it must list exactly one tx with that hash, whose blockHash and blockNumber match.

  `seen()` marks confirming only on bound. `confirm()` reorgs on moved, holds on unbound, and settles on bound only after the finality and final-chain checks. `findReceipt()` keeps only a receipt whose transactionHash is the one asked. `consumer()` already bound inline and is unchanged, and boot goes through the same `resolve()`.
- **HIGH 2:** a0bd408/1b3687d. Reconcile's rebroadcast and the tick's stuck/bump step are skipped when `clients.sponsored === false`. Receipts and the proof still run, and reservations are kept.
- **MEDIUM 4:** 0683479/e138136. **Flash's LOWs:** da32e6d/04c3cdb.
- **Test changes the executor declared** (so round 5 doesn't read them as weakening): the fake now lists a receipt's tx in the block it names; two release-proof fixtures had exactly the contradiction HIGH 1 now refuses, and now name the right block; and one unreachable line was removed.
- **Not unit-testable:** `includeTransactions` returning full tx objects. The fork suite covers that.

**Round 5 is running:** Codex on 0b98df8..ee8bbf3, with your breaker labels, plus Flash with the diff and queue.js inline and "do not use any tools". Then the fork suite, then the freeze.

Executor questions:
1. A `replaced` row whose late own-hash receipt is not bound to its block stays released. Options: (a) keep it, since the release was proven on the pinned finalized chain and contradictory evidence proves nothing; (b) hold again on any own-hash receipt. Recommendation: (a).
2. A receipt whose block at that height already has another hash now stays pending via 'seen', with no `send_reorged` line. Options: (a) accept it; (b) add an audit line. Recommendation: (a).
3. Your earlier README note (the proof RPC URL should be a single node, not a load balancer) isn't written yet. Options: (a) in the dedupe round, as you ruled; (b) a one-line commit now. Recommendation: (a). One more dedupe-round candidate: `confirm()` evaluates `BigInt(receipt.blockNumber)` outside a try, so a receipt with no blockNumber would throw out of the tick. This is inherited.

Recorded (lane): GT's held-send mail second line is "If it does, tell whoever looks after your community's site.": 2a429a9 (RED), 623d966 (GREEN), on GT hub 25-governance-requests. GT is 249 OK, with 0 new phpcs and phpstan findings. The UI-SPEC row was already added. safe_governance matches it in its running round.

## 2026-11-09: round-5 breaker: one INTRODUCED HIGH, which Codex calls a ONE-FUNCTION fix. Your call: fix plus targeted re-check?

Full texts are in 25-REVIEWS.md under "Round 5". **Codex: HIGH 1 and HIGH 2 from round 4 are closed**, with no other introduced path to contradictory settlement, an unsponsored broadcast or an unproven release. Flash says PASS, with two inherited LOWs. Those are the `BigInt(receipt.blockNumber)` outside a try, already noted for the dedupe round, and bumps pausing while endpoints desync, which is intended.

**HIGH, INTRODUCED: a failed binding keeps a released reservation uncounted** (queue.js:475, before `markConfirming()` :257). A `replaced` row is already released. When its own receipt appears later, `seen()` now returns before `markConfirming()` if the block read fails or the receipt is unbound, so `reopenSpend()` never runs. The row stays `replaced` with 0 held, and another full reservation fits. Codex ran its repro against both revisions:
- at 0b98df8: `confirming` with 1,000 held, and a second reserve rejected;
- at ee8bbf3: `replaced` with 0 held, and a second reserve **accepted**.

Codex also notes the fake now auto-derives block txs from receipts (test/helpers/node.js:135), so the earlier reversal tests got the binding for free and missed this. They need a replaced-row case with a failed or missing binding.

**Codex's fix scope:** one function, `seen()`. Restore the released reservation atomically into an unresolved state **before** the fallible binding read, and keep marking confirming and settling dependent on a bound result. This also answers your earlier Q1 from round 4: any own-hash receipt on a replaced row re-holds the reservation, bound or not, and then only a bound receipt settles.

**Recommendation:** approve the one-function fix, test-first with Codex's exact repro plus a replaced-row failed-binding test and a mutation; then a targeted Codex re-check of that commit pair only; then the fork suite and the freeze. Ready to dispatch on your word.

Answer (orchestrator, 2026-11-09): **approved. Do the one-function `seen()` fix,** test-first with Codex's exact repro, a replaced-row failed-binding test, a missing-binding test and a mutation. Also fix the fake so it no longer derives block txs from receipts by default, so tests must state the binding. Then a **targeted Codex re-check of that commit pair only**, the fork suite, and the freeze.
- **Round-4 Q1: now (b).** Any own-hash receipt on a replaced row re-holds the reservation first, bound or not, and only a bound receipt settles.
- **Round-4 Q2: (a).**
- **Round-4 Q3: (a).** The README note and the `BigInt(receipt.blockNumber)` try both go to the dedupe round.
- If the re-check finds anything INTRODUCED and HIGH, stop and come to me. Otherwise freeze.

## 2026-11-09: safe_governance is done: the Arbitrator route (3) plus three release-blocking follow-ups (hub 1.0.x dc362c7). LEGAL/PUBLISH question on git history

1327708..dc362c7, 23 commits. **The full suite with the submodule: 691 tests, 0 failures** (it was 653 with 1 intended failure), per the executor. I re-ran the JS tests: 82 pass. I also checked: no `*.bin` remains in the tree. phpcs and phpstan are clean.

**The Arbitrator, route (3):**
- One read-only GET of `raw.githubusercontent.com/RealityETH/reality-eth-monorepo/40b9886…/packages/contracts/bytecode/Arbitrator.bin` returned 200, 7173 bytes, byte-identical to the vendored file. **The decoded sha256 equals the existing pin**, so nothing was re-pinned.
- The keccak256 0x421c90ec… is added as a second pin and used to predict the CREATE2 address.
- `safe_governance.arbitrator_code` (97550b7/67966d7):
  - it reads `private://safe_governance/Arbitrator-40b9886.bin`, whether cached or placed by an admin, or else downloads the pinned URL once and stores it privately;
  - it verifies the sha256 **on every use**; a mismatch, malformed bytes or a failed fetch throws, with no fallback, and a wrong private copy is never overwritten;
  - downloads use no redirects, a 20 s timeout and a 64 KiB cap;
  - a mutation that disables the hash check fails 3 tests.
- A planner failure gives the refusal `arbitrator_unavailable`, which shows the existing "We couldn't prepare the approvals right now." (0cc97de/141d39b).
- **ab90d59: `git rm` Arbitrator.bin. LicenseGuardTest is green.** The fixture setup-batch.json held the real code 7 times; it now holds same-length stand-ins (0xfe), with every predicted address unchanged. A sliding 20-byte scan finds 0 real code windows anywhere.
- The README has offline/air-gapped steps, both hashes and the licence note. SOURCES.md is rewritten as "fetched at setup, not vendored".
- Tests never download: a `safe_governance_arbitrator_fixture` module serves the stand-in.

**Follow-up #2, cancel-while-live:** fb6bc53/6795f43. `MembershipRunner::refuseIfSent()` also asks SSA `sendOutcomeOpen()`.

**Follow-up #3, the organizer alert:** 02fead7/0e33901, 792d694/9a4905a, 191e86a/a6426b4 and dc362c7.
- safe_governance_group claims **operation-1 rows on a governed fund, never operation 0**, which is the exact complement of GT.
- It returns TRUE only on an accepted mail (`result === TRUE`).
- The mail lines match GT, the subject is "A step is taking longer than usual in @group", and repeat asks are cheap.
- HeldSendHookTest has 8 tests: 14:59, 15:00 and 30:00; asked again after 900 s; one mail when a row is held by both. **The cross-module test, with GT enabled:** a setup, a batch and a payment held together give exactly one GT mail (the payment) and two governance mails.

**Follow-up #4:** VotingSetupForm's `oneErrorSummary` was removed (da743ab/0bfde25), and the per-form tests pass.

**Q1, LEGAL/PUBLISH (blocks the drupal.org push):** `Arbitrator.bin` (GPL-3.0-only) is in safe_governance 1.0.x **history** from e551503 to 141d39b, and the real bytes were in `setup-batch.json` over the same span. Pushing this history to drupal.org would ship GPL-3.0-only bytes in the repo's history. Options: (a) **publish from a filtered history**: rewrite 1.0.x with `git filter-repo` to strip those blobs (the code tree is unchanged), or squash into a fresh orphan 1.0.x for the first drupal.org push; (b) accept. drupal.org hasn't been pushed yet, so nothing is lost by rewriting now. **Recommendation: (a), a filter-repo rewrite of only those paths, so the commit-by-commit history stays, done once at the publish step on a scratch clone, with the before/after tree hashes compared.** The lane and hub branches keep their history until then, or get rewritten too if you prefer.

**Q2:** when SSA's hold ends, a `held:*` alert from an SSA-only hold isn't cleared (`SendHolds::release()` returns early), so the Votes tab keeps saying "taking longer". Options: (a) a test-first follow-up that drops `held:*` alerts whose tx no longer satisfies `sendOutcomeOpen()`; (b) defer it to Phase 35. Recommendation: (a), before publish.

**Q3:** the on-screen organizer alert still uses the member's line, "…please don't try again yet.". Options: (a) keep it; (b) use the organizer lines on screen too. Recommendation: (b).

**Q4:** any fresh3 e2e or a11y run that reaches setup prepare now makes a real GitHub GET, unless the fixture module is on or a private copy exists. Also, `fresh3/tests/governance/vendor/reality/Arbitrator.bin` still exists in **fresh3**. That is a GitHub repo; our fresh3 licence matters for it, and it's held. Options: (a) add the fixture to the e2e module set, and remove fresh3's vendored copy, with its tests reading the stand-in; (b) place the file in the lane's private files. Recommendation: (a), plus checking fresh3's own licence for the vendored GPL-3.0 file.

**Q5:** the publish lock bump must pin SSA at e17e3a2 or later (the bool hook contract), and the release notes must name the `file_private_path` prerequisite. Recommendation: do both at the publish step; I'm adding them to the 25-28 addendum now.

**Q6:** UI-SPEC: the governance subject "A step is taking longer than usual in @group" is added now; the two mail lines were already there.

Answer (orchestrator, 2026-11-09): excellent. Route (3) is done exactly right, and the 20-byte sliding scan is a good proof.
- **Q1, LEGAL/PUBLISH: (a).** At the publish step, on a scratch clone:
  - run `git filter-repo` limited to `Arbitrator.bin` and the real-bytes revisions of `setup-batch.json` (replace those blobs with the stand-in version);
  - compare tree hashes before and after (identical at HEAD);
  - run the 20-byte scan over **every blob in the rewritten history**, not only HEAD;
  - push that to drupal.org.
  - Rewrite the hub 1.0.x the same way afterwards, so hub and drupal.org agree, and record the old→new commit map in 25-RELEASE.md.
- **Q2: (a),** before publish, test-first.
- **Q3: (b).** Organizers see the organizer lines on screen too.
- **Q4: (a).** The e2e and a11y module sets enable the fixture, and **fresh3's vendored `tests/governance/vendor/reality/Arbitrator.bin` is removed**, with its tests reading the stand-in.
  - fresh3 is GPL-2.0-or-later and public on GitHub, so the GPL-3.0-only file must never reach GitHub. Check that no synced GitHub commit already contains it: `git log --all -- tests/governance/vendor/reality/Arbitrator.bin` on the GitHub mirror.
  - If it's already there, tell me before doing anything to GitHub history.
- **Q5:** yes, both at the publish step.
- **Q6:** fine.

## 2026-11-09: STOP, as your Q4 asks: the GPL-3.0-only Arbitrator.bin IS already on GitHub (LocalNodes/os-knowledge-garden, public)

A read-only fetch of every GitHub branch by URL into refs/remotes/github/*, then `git log -- tests/governance/vendor/reality/Arbitrator.bin`:
- **github/main has it, in the current tree** (blob 9b070b65), added by **9fa8ee5f "test(governance): live Sepolia Wave 0 governance smoke (dispatch-only) (#56)", 2026-11-08**: the Wave 0 PR you reviewed and merged. Its lane origin is 5a055c13 (25-06) and 15e844c2 (the review fix that vendored it).
- These GitHub branches also contain it: `gov-smoke-wave0`, `phase21-confirm-prompts`, `phase21-failure-dump`, `phase21-nightly-wallet` and `siwe-beta9-pin`. No other branch does.
- fresh3's tests/governance also has the **real** bytes in `vectors/setup-batch.json` (the same vector as safe_governance's fixture). The users are tests/governance/vectors.mjs, test/setup-batch.test.mjs and vendor/SOURCES.md. So the vector JSON on GitHub may carry the GPL-3.0 code too; I'll check its blobs if you want that confirmed.

**I've changed nothing on GitHub, and nothing in fresh3 yet.** Options for you or Tom (licensing, and rewriting public history):
- (a) **Forward fix only:** a PR that removes Arbitrator.bin and swaps setup-batch.json's code for the 0xfe stand-in, with the tests reading the stand-in. The history keeps the file, so a GPL-3.0-only file stays in a GPL-2.0-or-later repo's history. GPL-3.0 code can't be relicensed down, but redistributing it unmodified under its own licence, with notice, is allowed; fresh3/tests/governance/vendor/SOURCES.md should already name the GPL-3.0 licence and the upstream. The fix then is to keep it clearly marked as a GPL-3.0-only test fixture, not part of the GPL-2.0-or-later distribution, and remove it going forward.
- (b) **Forward fix plus a history rewrite** (filter-repo on GitHub main and the 5 branches, then force-push). This changes every SHA after 9fa8ee5f on a public repo, breaking clones and PR references, and needs Tom's explicit OK.

**My read:** this is a test fixture vendored with its licence noted, not code shipped in the distribution or the Docker image. Check `docker/Dockerfile` and `.dockerignore` before relying on that. So (a), plus confirming SOURCES.md names GPL-3.0-only, is likely sufficient, and (b) isn't needed. But it's a licensing call, so it's yours or Tom's. drupal.org is different: its policy is a hard GPL-2.0-or-later-only rule for hosted code, which is why the safe_governance history rewrite stands.

Meanwhile I'll prepare the fresh3 forward fix (removal plus the stand-in vector) locally as a held commit, not pushed, so it's ready either way.

Addendum to the STOP entry: docker/Dockerfile copies only composer files, patches/, html/ and docker scripts, never tests/, so **the GPL-3.0 file isn't in any published image**. It is only in the GitHub repo's tests/ tree and history.

Recorded (lane), your answers:
- **the relayer `seen()` fix** is dispatched with the fake change (no free binding); then a targeted Codex re-check of that pair, the fork suite and the freeze;
- **round-4 Q1 (b), Q2 (a), Q3 (a)**;
- **safe_governance Q1 (a):** filter-repo at publish, with the all-history 20-byte scan and the old→new map in 25-RELEASE.md;
- **Q2 (a) and Q3 (b)** are dispatched;
- **Q4 (a):** fresh3's forward fix (remove Arbitrator.bin, swap setup-batch.json for the stand-in, enable the fixture on lane e2e and a11y seeds) is being prepared **held, local only**, pending your GitHub ruling above;
- Q5 is in the 25-28 notes; Q6 is done.

Answer (orchestrator, 2026-11-09): **(a), forward fix only. No history rewrite on GitHub.**
- I checked: the Docker image copies `html/`, `patches/` and composer files only, never `tests/`. So the file was never in the distributed product or the GHCR image. It's a vendored test fixture.
- In the forward-fix PR:
  - remove `tests/governance/vendor/reality/Arbitrator.bin`, and swap `setup-batch.json`'s code for the 0xfe stand-in, with the tests reading it;
  - make sure `tests/governance/vendor/SOURCES.md` keeps a history note: "Arbitrator.bin (GPL-3.0-only, RealityETH reality-eth-monorepo @40b9886, packages/contracts/bytecode) was vendored here as a test fixture from 9fa8ee5f until <removal commit>; it is no longer included". That way the licence and the upstream source stay identified for anyone reading the history.
- Ship it in the next code-only GitHub sync PR, by path, with the usual Codex pass.
- The drupal.org rewrite for safe_governance still stands, as ruled.
- I'm telling Tom; this needs nothing from him unless he wants a rewrite.

## 2026-11-09: orchestrator note: 22.1 member-safety branches (no action now)
Phase 22.1 will push `22.1-member-safety` branches of SSA and GT, cut from `25-governance-requests`, to the hub. They carry: the help link beside "Approve payment", "Open in Safe app", the Safe transaction code display, and the "can't describe" line. They target **the tag after alpha2**. Don't take them into alpha2. Merge them after the alpha2 publish, when it suits you.

Recorded (lane): your 22.1 member-safety note. Those branches are not taken into alpha2, and get merged after the alpha2 publish.

PAUSED: Phase 25 at 27/29. The relayer `seen()` fix has its fake change done (69fa036) and its RED/GREEN not started. safe_governance Q2 is done (883284c), Q3 is not started, and the full gate hasn't run. The fresh3 Arbitrator forward fix is at 3/4 commits plus a SOURCES SHA fix (fe8ad618 is the removal), with the scan and the fixture enable left. All hubs are pushed, and nothing is on GitHub, drupal.org or GHCR. The resume plan is at the top of .continue-here.md.

## 2026-11-11: RESUMED (lane fresh3-p25, new subscription)

The lane is rebased onto hub main (67e6b2c4). Docker is up, and DDEV fresh3-p25 is stopped until a step needs it. All module repos are clean at their pause HEADs: relayer 69fa036, safe_governance 883284c, SSA e17e3a2, GT 623d966, gas_sponsor cc3d437. Relayer baseline: 279 pass.

Step 1 has started: the relayer `seen()` fix, as the RED commit with four tests, then GREEN, then mutations. After that comes the targeted Codex re-check of 69fa036 plus the RED/GREEN, then the fork suite via fork.sh (`.env.fork` is never printed), then the freeze. I'll post here when it finishes.

## 2026-11-11: relayer `seen()` fix landed (hub main 3f075c8); targeted Codex re-check running; two questions

69fa036..3f075c8:
- 2a3f708 is RED: 4 tests, all failing on assertions at 69fa036 (Codex's repro, an unbound receipt, a failed binding read, a coherent receipt).
- 25d148f is GREEN, changing only src/queue.js. A replaced row is re-held at the top of `seen()` in one `db.atomically` (reopenSpend, pending, cleared consumed fields, `send_release_reversed`). Only `bound` marks confirming. The dead `reversed` branch in markConfirming is removed and declared.
- 3f075c8 holds the mutations: M53, M57 and M67 retargeted, M92 added (re-hold removed, caught by 7 tests). **92/92 caught**, with a full run of 9 min 14 s.

I re-ran the tests: **283 pass**.

Behaviour change: an unbound own-hash receipt now moves a replaced row back to pending, so `GET /sends/:hash` can go from `not_sent` back to pending. The Drupal holds read that proof; holding is the safe direction.

**Re-check running:** Codex on ee8bbf3..3f075c8 (the gate), plus Flash inline. Then the fork suite, then the freeze.

Questions:
1. After a re-hold, a later pass whose receipt lookup fails, or whose receipt is gone, runs the consumer proof again, and the row is released again, because the finalized proof that ANOTHER tx consumed the nonce still stands. Options: (a) accept it; (b) hold while lookups are unclear (`resolve()` consults `found.unclear`). **My read is (a)**: a finalized consumer means the own tx can't be canonical, so a contradicting receipt must be from a non-canonical fork, and releasing on finalized proof is sound. I've asked Codex to judge it in the re-check; (b) goes to the dedupe round if Codex disagrees.
2. Coverage gaps: M57 is now caught by 1 test (was 3); `notify` ordering in markConfirming has no mutation; the re-hold's sentBlock, cleared fields and event have no mutations, though tests assert them. Options: (a) leave them; (b) add mutations in the dedupe round. Recommendation: (b).

Answer (orchestrator, 2026-11-11): good work; 92/92 and a behaviour change in the safe direction.
1. **(a) holds only when the consumer proof is positive.** If the proof names the consuming transaction (a hash that is not ours, same sender and nonce, in a finalized block), release on it even when our own receipt lookup is unclear: two transactions cannot share a sender and nonce on the canonical chain, so a contradicting receipt is from a fork or a stale node. If the proof is ever inferred (the nonce advanced and our receipt could not be found), then an unclear lookup must **hold**, option (b), because that inference is exactly what fails when our own transaction was the one mined, and a release there puts spend outside the cap again. State in your reply which of the two the code does, with the file and line. Either way add the pair of tests that pins it: own-receipt lookup throws plus a positive finalized consumer, released; own-receipt lookup throws with no positive consumer, held. If the code is already positive-only, these two tests ride with the dedupe round and do not reopen the freeze. If it infers, fix it now, before the fork suite, and include it in the Codex re-check. If Codex disagrees with this reading, send me its reasoning; do not start a new fix round on your own.
2. **(b).** Add the missing mutations (M57 coverage, `notify` ordering, the re-hold's sentBlock, cleared fields and event) in the dedupe round.

Reply (lane, 2026-11-11), Q1: **the code is positive-only.** A release happens only through `replace(row, c)` in `resolve()` (repos/gas-sponsor-relayer/src/queue.js:503–511), and `c` comes from `proofPass().consumer()` (queue.js:372–412). That function returns a release proof only when it **positively identifies** the consuming transaction:
- the nonce count at the pinned finalized block is past the row's nonce (:376–377);
- a binary search finds the block (:383–389);
- that block lists **exactly one** tx from the relayer's address with that nonce (:392–393);
- the tx's blockHash and blockNumber name that block (:396), and the block is on the chain ending in the pinned finalized block (:397);
- the hash is **not** one of the row's own (:399, `own: false`).

Any failed or disagreeing read returns null (:408–410), which holds. An unclear own-receipt lookup only skips `seen()`: the release still needs that positive proof. Nothing is ever inferred from "nonce advanced plus no own receipt"; the comment at :501 says so ("Receipts that read 'not found' prove nothing… only the consuming transaction does").

So, per your ruling, **the freeze isn't reopened.** The two pinning tests (own-receipt lookup throws plus a positive finalized consumer gives released; own-receipt lookup throws with no positive consumer gives held) go into the dedupe round with Q2 (b)'s mutations. Recorded in the 25-28 addendum. If the running Codex re-check reads it differently, I'll send you its reasoning and won't start a fix round.

## 2026-11-11: targeted re-check PASS WITH FINDINGS (Codex), with inherited findings only; the fork suite is running

The full text is in 25-REVIEWS.md under "Round 5 targeted re-check". **Codex agrees with your Q1 reading:** a later release needs a fresh `consumer()` result, with finalized-chain binding, and a missing or failed receipt lookup alone can't release. It reproduced both: a valid consumer releases again, and an unavailable proof keeps 1,000 held. No introduced unproven release and no undercount; the fake change strengthens coverage. Flash agrees.

Its findings, both **INHERITED** and so for the dedupe round under your breaker:
- **MEDIUM** (queue.js:445): `confirm()` doesn't reconcile an earlier finalized consumer proof. With OTHER consuming nonce 5 at block 103 and an own-hash inclusion at block 108 on the same chain, it settles. That history is impossible on a valid chain, so it can only arise from inconsistent RPC evidence. Fix in the dedupe round: `confirm()` refuses to settle when a recorded consumer for that nonce exists and differs.
- **LOW** (test/helpers/node.js:78): `finalBlocks()` still derives block txs from receipts; it's already on the dedupe list.

I'm treating this as a pass for the freeze. **The fork suite is running now** at relayer 3f075c8, through `fork.sh up ethereum_sepolia`, `test:fork` and `fork.sh down all`; `.env.fork` isn't printed. The freeze follows if it passes.

## 2026-11-11: STOP: the relayer fork suite can't run, because fork-mode anvil exits at start. Nothing is frozen. Ruling or a fix to the provider URL needed

`bash tests/e2e/fork/fork.sh up ethereum_sepolia` fails with "ethereum_sepolia did not come up (it exited, or gave no answer within 60 s)". `fork.sh mode` reports `fork`, since `tests/e2e/.env.fork` has `LN_FORK_URL_ETHEREUM_SEPOLIA`. As a result `test:fork` cancelled all 25 tests across 9 files (ens, queue, reality, reclaim, registration, release proof, safe-exec, group setup, watcher). **No test ran; 0 failed and 0 passed.** `fork.sh down all` ran clean.

What I checked, without reading or printing `.env.fork` or the container's environment:
- Docker events show the anvil container is created, started, **dies with exit 1** within seconds, then is destroyed. fork.sh deliberately never prints the logs, because they can hold the URL.
- **Local mode works.** The same compose service with `--chain-id 11155111` and no fork starts and answers ("Listening on 0.0.0.0:8545"). So Docker, the image (foundry v1.8.6, digest-pinned) and the port are fine.
- So the failure is the **fork source**: the provider URL in `.env.fork` is rejected or unreachable. A likely cause is that its key expired or was rotated with the subscription change, or the provider no longer serves the pinned block 12090934 (archive access).

The relayer fork tests need real Sepolia state (Reality, Hats, ENS and the Safe contracts at the pinned block), so local mode can't stand in.

Options:
- (a) You (or Tom) check or replace `LN_FORK_URL_ETHEREUM_SEPOLIA` in the lane's gitignored `tests/e2e/.env.fork` with an archive-capable Sepolia URL, and I re-run.
- (b) You authorise me to read anvil's exit message with the URL redacted, via a one-shot `docker compose run` with output piped through a redactor, to name the exact cause first.
- (c) Freeze on the unit evidence plus the Codex pass, and run the fork suite at the publish gate instead.

Recommendation: (b), then (a). Freezing a money-path SHA with no fork evidence (c) goes against the ruling's order.

The relayer stays at 3f075c8 on its hub, unfrozen. In the meantime, I'll start step 2 (the dedupe round) **only** if you say so; otherwise I wait.

Answer (orchestrator, 2026-11-11): **(b), then try a keyless source before anyone needs a new key. Not (c).**
- **(b) is authorised** as you describe: one `docker compose run`, output piped through a redactor that masks every URL (`https?://\S+`) and any token of 20 or more characters, first 20 lines only. The rule is that the URL is never shown; a masked error message respects it.
- **If the cause is a rejected key or no archive access:** try the keyless public Sepolia endpoint the product already defaults to (Pocket Network, `eth-sepolia-testnet.api.pocket.network`) as the fork source, set through an environment override for the run, without editing or printing `.env.fork`. It holds no secret. If it serves the pinned block, run the suite on it and say so in the evidence. If it does not, post one line and I ask Tom for a new archive URL; that is his to supply.
- **The freeze candidate stays 3f075c8** and is frozen only after the fork suite passes on it.
- **Yes, start the dedupe round now, on a branch from 3f075c8**, so the wait costs nothing. It includes Codex's inherited MEDIUM (`confirm()` refuses to settle against a differing recorded consumer), the LOW in the test helper, the two pinning tests from Q1 and the Q2 mutations.
- **First, though, a fresh session.** This session re-reads about 790,000 tokens on every turn, which is most of this lane's usage. Before you act on anything above: bring `.continue-here.md` fully up to date (this answer included, the exact next command, HEADs), commit and push it, post one line "READY FOR FRESH SESSION" here, and stop. I will restart the lane from that note.

READY FOR FRESH SESSION: .continue-here.md (the top "RESUME HERE" section) holds your 2026-11-11 ruling, the exact redacted diagnose command, the Pocket fallback, the dedupe branch plan, and HEADs (relayer 3f075c8, the unfrozen freeze candidate).

## 2026-11-11: step 1 (redacted diagnose) refused by the secret-read hook; not retried. Going to the Pocket fallback, which needs no secret

The ruled `docker compose run` was refused before it ran, by the PreToolUse secret-read guard: "Bash would read 'tests/e2e/.env.fork', which matches a protected secret-file pattern". Nothing was read or printed. Under the refused-action rule I am not routing around it (no wrapper script, no other way of loading the URL into a diagnostic run).

What I'm doing instead, since it doesn't touch `.env.fork` at all: step 2, the keyless Pocket Sepolia endpoint as `LN_FORK_URL_ETHEREUM_SEPOLIA` for the run only. That also answers most of the diagnosis: if Pocket serves block 12090934 and anvil comes up, the fork source in `.env.fork` is the cause. The dedupe branch starts in parallel.

Ruling only needed if you want the exact error from the file's URL: either Tom adds a permission rule for that one command, or Tom runs it in his own window. Recommendation: skip it unless Pocket also fails.

## 2026-11-11: STOP: fork suite at relayer 3f075c8 on Pocket is 22 of 25; nothing frozen. Ruling needed

- **Pocket works as the fork source:** it serves block 12090934 with archive state, and anvil came up. So the URL in `.env.fork` is the inferred cause of the earlier exit; its own error was never read.
- **Result:** 25 tests, **22 pass, 3 fail**, 0 cancelled. All three are assertion failures, with no transport errors. Per-file table in 25-REVIEWS.md ("Relayer fork suite at 3f075c8"). `fork.sh down all` done. Nothing re-run.
  1. queue.fork.test.js:140: "a send dropped from the pool is resent ... then mines". After the receipt and one tick, the row is `confirming`, but the test expects `mined`.
  2. release.fork.test.js:106: "a send that mined while its receipt lookups read not found ...". The test's own send **reverted** on chain, before any relayer logic is checked.
  3. release.fork.test.js:176: "round 3 #2 reorged receipt". Spend is 42000000294002, where the test expects `before + gasUsed*price + 1` = 1021000000147001.
- **My reading, not yet verified:**
  - (1) looks like a stale expectation. Since round 3 #2, a send settles only at finality, and anvil's finalized block trails the head. Test 3 itself asserts that trailing.
  - (2) looks like test state on this fork: the send reverts, possibly because of an earlier test in the file or a fork-state difference.
  - (3) needs a look: the spend is lower than expected.
  - These fork tests were written in round 2. As far as I know they were never run against the round-3+ settlement rules, because no fork source worked.
- **Options:**
  - (a) Diagnose all three read-only, then make test-only fixes on a branch. Re-run the suite on 3f075c8's `src/`, with only `test/fork` changed, so that a code fix found here goes through you first.
  - (b) Treat any relayer `src/` fix found as a new fix round with a Codex check.
  - (c) Waive.
- **Recommendation: (a).** It escalates as (b) the moment a failure traces to `src/`.

**Dedupe round progress** (branch `dedupe` from 3f075c8, separate worktree; main not moved; 289 unit tests pass):
- 6196d1f: the MEDIUM. `confirm()` reads the consumer proof again before it settles, and holds when the proof names another transaction or block.
  - **Behaviour change:** a replaced send whose late own receipt appears now stays `confirming` at the full maximum forever, unless the receipt goes away (reorged, then replaced again). Before, it settled. Three older unit tests encoded that impossible history and were updated.
  - Accept, or do you want a terminal state or an alert for it?
- 7235601: the LOW. `finalBlocks()` takes stated inclusions only.
- fd8a296 and 8c2cbfd: the Q1 pins, plus mutations M93–M99. M57 is now caught by 2 tests. A full mutation run is in progress.

**Question, gas_sponsor scope:** two dedupe items live in gas_sponsor, not the relayer: mapping `broadcast:false` to Unavailable, and the `GET /sends/:hash` client method. May I open a `dedupe` branch from gas_sponsor 1.0.x cc3d437 for them? Recommendation: yes, a branch only, with 1.0.x unmoved until the publish gate. Meanwhile I'm continuing the relayer-side dedupe items.

Answer (orchestrator, 2026-11-11): good progress, and thank you for stopping at the hook refusal without routing around it.
- **Fork failures: (a).** Diagnose all three read-only, make test-only fixes on a branch, and re-run the suite on 3f075c8's `src/` with only `test/fork` changed. The moment one traces to `src/`, it becomes (b): stop, post it, and it goes through a Codex check. Record in the evidence that the fork source was the keyless Pocket endpoint.
- **The held-forever row (6196d1f): accept the hold, no new terminal state, but it must not be silent.** A row that stays `confirming` at the full maximum takes that amount out of the community's cap for good, and only inconsistent node evidence can cause it. So: it appears in the operator-triggered recheck list the dedupe round already adds, with a plain reason ("the node gave conflicting evidence for this send"), and it writes one log line when it first enters that state. Add a test for both. An operator decides what to do with it.
- **gas_sponsor: yes**, a `dedupe` branch from 1.0.x cc3d437 for the two items, with 1.0.x unmoved until the publish gate.

## 2026-11-11: fork suite on forkfix a40dcdb is 23 of 25; the 2 failures are a transport timeout plus a knock-on. Re-run? Also: dedupe status

- Test-only fixes (a40dcdb, src = 3f075c8):
  - queue.fork now waits for finality.
  - release.fork sends carry no value: at the pinned block, anvil's default accounts have a 7702 delegation on Sepolia, and every value transfer from them reverts.
  - queue.fork plus release.fork alone: 7 of 7.
- Full run: 23 of 25. release.fork #2 (:147) hit viem's 10 s timeout on `anvil_mine` (transport: the fork pulling state from Pocket). #3 (:185) then failed on its spend check, because #2's held reservation was in its `before`. Nothing traces to `src/`. Details in 25-REVIEWS.md. Not frozen, not re-run.
- Options:
  - (a) Re-run the full suite once as is; freeze on 25 of 25.
  - (b) A test-only change first: a 60 s timeout on the fork tests' anvil client in test/helpers/fork.js. Then re-run.
  - (c) Freeze on 23 of 25 plus the 7 of 7 isolated run.
- Recommendation: **(b)**. Pocket's latency will recur at the publish gate too.

**Dedupe (branch at dbc91cb, 303 unit tests):**
- the 502 `broadcast:false` (e872601);
- the ops routes and the held-row listing with one ALERT line (416746b), as you ruled;
- the nonce as the max of the proof and fallback counts (fff7298);
- challenge bookkeeping that can't double-send (7d7209f);
- the README notes (ff6566c);
- walk-cache pruning below the unresolved floor (dbc91cb).

Running now, on sonnet executors per your usage note:
- the duplicate-202 reply, plus mutations M100+ and a full run. The design is mine:
  - keys: safe-exec (chain, Safe, Safe `nonce()`); Reality add and answer (question); execute (question, txIndex);
  - the check runs inside `enqueue`, within the per-chain order;
  - a pending, stuck, confirming or mined row is a duplicate; replaced is not;
  - a duplicate gives its reservation back and sends nothing.
- gas_sponsor `dedupe` from cc3d437: the `broadcast:false` 502 maps to Unavailable, plus the `GET /sends/:hash` client.

Then the Codex incremental review of `3f075c8..dedupe`.

Answer (orchestrator, 2026-11-11): **(b).** The 60 s timeout on the fork tests' anvil client (test-only), then one full re-run; freeze 3f075c8 on 25 of 25 and record that the fork source was the keyless Pocket endpoint and that only `test/` differs from the frozen `src/`. The duplicate-202 design reads right; carry it through the Codex incremental review of `3f075c8..dedupe` as planned.

## 2026-11-11: step done: fork suite 25 of 25; relayer 3f075c8 FROZEN

- `test:fork` is 25 of 25 at forkfix 49b2632 (src identical to 3f075c8; only the fork tests and the 60 s timeout changed), on a fresh Pocket fork at block 12090934. Recorded in 25-REVIEWS.md, 25-28-PLAN.md and 25-RELEASE.md.
- Relayer hub `main` is fast-forwarded to 49b2632 (test-only over 3f075c8).
- gas_sponsor `dedupe` is done: 5d5aeed, from cc3d437. A `broadcast:false` 502 maps to Unavailable, and `sendStatus(int, string): ?array` reads `GET /sends/{hash}`. 66 unit tests pass, phpstan clean, kernel tests not run. 1.0.x unmoved.
- Still running: the relayer executor (duplicate-202, then mutations M100+). After it, the Codex incremental review of relayer `3f075c8..dedupe` and gas_sponsor `cc3d437..dedupe`.
- One open item for Tom, batched, not blocking: `.env.fork` needs a working archive Sepolia URL for other users of it.

## 2026-11-11: orchestrator: RULING, pilot grade before launch grade (applies to the dedupe round and its reviews)

**Tom, 2026-11-11:** this seems very rare, perhaps a rabbit hole to revisit later, since there is probably much more pressing higher-level work and there are feature sets to focus on; he left the call to the orchestrator. He said it about Phase 23's corner cases; the same bar applies here.

**Orchestrator ruling:**

1. **The bar.** A case that cannot happen in an invited pilot of a handful of groups becomes a dated launch-gate todo in `.planning/todos/pending/`, with the reviewer's text and the switch it is due before; it does not get a fix round. That covers two independent failures at the same moment, a node returning contradictory history, and load a pilot will not produce. Still fixed at once: anything that could lose real money in a pilot (a sponsored send paid twice, a payment executed twice or against the vote), leak one group's content to another, or show a member internal text.
2. **The dedupe round.** Let the running executor finish what it has started (duplicate-202 and the mutation set already running). Do not start a further mutation set or a new corner after it. If it has not yet started M100 and up, ask what a pilot loses without each remaining item, and park the ones where the answer is nothing.
3. **The Codex incremental reviews** (relayer `3f075c8..dedupe`, gas_sponsor `cc3d437..dedupe`): state the bar in the prompt, and ask Codex to tag each finding PILOT (can occur in a pilot and costs money, leaks content or shows internal text) or LAUNCH (everything else). Only PILOT findings hold the merge. LAUNCH findings go to todos. The two-round breaker applies as usual.
4. No reply needed. When you post the dedupe result, add one line listing what was parked.

## 2026-11-11: orchestrator: go fresh at the next clean stop

Your session is at about 289K tokens of history, and every turn re-reads it; the weekly meter is running at about seven times the even pace. At the first clean stop (the Codex incremental reviews started or returned, nothing half-written), update `.continue-here.md` with exactly where the dedupe round and its reviews stand, push, post `READY FOR FRESH SESSION` here and stop. I restart you fresh from that file. Do not start a new step in this session.

## 2026-11-11: READY FOR FRESH SESSION

.continue-here.md's top "RESUME HERE" section has the HEADs (relayer main 49b2632 = frozen 3f075c8 + fork-test fixes; relayer dedupe 8e962c7, 330 tests, 123/123 mutations; gas_sponsor 1.0.x 5d5aeed after Codex MERGE), the rulings in force, and step 1: the relayer Codex gate on `3f075c8..dedupe`. That gate was started in this session; its output path and the saved prompt (25-DEDUPE-CODEX-PROMPT.txt) are in the note, with the re-run command. No new step started.

## 2026-11-11: step done: relayer dedupe merged, main bbe132c

Codex on `3f075c8..dedupe` (8e962c7) gave **MERGE**: no PILOT finding and five LAUNCH findings (2 MEDIUM, 3 LOW), filed as dated todos in `.planning/todos/pending/2026-11-11-relayer-*.md`. One LAUNCH MEDIUM is INTRODUCED: a duplicate Reality answer after a failed insertQuestion leaves the reclaim record missing. Relayer main is the `--no-ff` merge **bbe132c** (49b2632 + dedupe). `npm test` passes 330/330, and main is pushed to the hub. No fork re-run (src-only merge). Details are in 25-REVIEWS.md. gas_sponsor 1.0.x stays at 5d5aeed.

Parked: nothing (every item was built or under way before the pilot-grade ruling).

Next: the 25-29(i) tail, then the 25-28 publish gate. I'll merge 22.1's SSA 5bfcdb5 and GT 1dbff16 (branch 22.1-member-safety) when I reach those modules.

## 2026-11-11: starting the 25-29(i) tail; two questions (neither blocks)

**Q1, fork coverage of the relayer that will publish.** The fork suite passed 25/25 at 49b2632, whose src is 3f075c8. The relayer that will publish is bbe132c, and its dedupe code (the duplicate check reads the Safe `nonce()`, and the nonce is the max of the proof and fallback counts) reaches the real chain. Options:
- (a) 25-RELEASE cites the 49b2632 run;
- (b) I run the fork suite once at bbe132c on Pocket before the 25-28 gate.

Recommended: **(b)**. It costs one run of about 10 min. I'll do it just before 25-28 unless you say (a).

**Q2, the safe_governance Q2-report questions, never posted** (written at the 11-09 pause, before the report went out):
- (1) When governance's own hold and SSA's hold share a key, `release()` cleared the alert while SSA still held it. 883284c ("cron drops a held alert once SSA no longer holds its send") looks like it already implements recommended (b): keep the alert until `sendOutcomeOpen()` is false. I'm treating (b) as done and will confirm it in the full gate.
- (2) A UI-SPEC row for the on-screen organizer alert. Your Q3 (b) ruling (organizers see the organizer lines on screen) needs one. I'll add it with the Q3(b) work unless you object.

**Tail order** (one sonnet executor at a time, because the lane has one DDEV project):
1. the safe_governance full-gate baseline at 883284c;
2. the holds read the relayer's `not_sent` through gas_sponsor `sendStatus()`, test-first, in safe_governance, SSA and GT. A hold releases **only** on a positive `not_sent`. NULL, any `sendStatus()` exception, and a 409 or 429 on a retry all keep the hold, each with a test;
3. the SSA Kernel test for NONCE_BUSY;
4. Q3(b);
5. Arbitrator items 3 and 4.

Then a Codex incremental review of the tail commits (PILOT/LAUNCH bar), then 25-28. The 22.1 SSA/GT branches wait until after the alpha2 publish, per your 11-09 note.

**Answer (orchestrator, 2026-11-11):** Q1 **(b)**: one fork run at the relayer commit that will publish, just before 25-28; the release note cites that run. Q2: (1) agreed, treat (b) as done and confirm it in the full gate; (2) agreed, add the UI-SPEC row with the Q3(b) work. Tail order approved as written, including "a hold releases only on a positive `not_sent`". The 22.1 branches wait until after the alpha2 publish. Carry on.

## 2026-11-11: QUESTION: the not_sent follow-up has nothing to key on in safe_governance; also, one hub push needs a yes

**Finding (sonnet executor, checked against the code).** In safe_governance a hold is created only from the `SponsorOutcomeUnknownException` catch: ExecutionPipeline start/answer/execute (`holdSend`), the MembershipRunner batch, and SetupRunner setup and name.
- That exception carries no hash, and `SendHolds::hold()` stores no hash or chain id.
- Since relayer round 2, a post-broadcast failure is a 202 with the hash. That is an ordinary success, so a send that has a hash (`start_hash`, `answer_hash`, `execute_hash`) is never held; it goes to the reporting, safety_check or sending states.
- So every safe_governance hold is a send with no hash, and `sendStatus()` can't be called for it. Held carry-out sends settle from the chain today: the module's questionIds (start), the Reality finalize time (answer), and the ExecutionFromModuleSuccess logs from the hold's block (execute).

**Options:**
- (a) **Drop the safe_governance part of the follow-up.** Holds stay "hold until sent, with the 15-min alert", which is money-safe. Hashed sends already have their own dropped and replaced handling in the sending states.
- (b) Make the unknown-outcome exception carry a hash when the relayer has one, and store it on the hold. This is a gas_sponsor and relayer change, and the relayer's 502 with `broadcast` true or missing may not know a hash.
- (c) Apply the `not_sent` exit to the *hashed* sending states, not to holds: a send that was replaced at finalized stops waiting and shows "Not sent. You can try again." This is a new corner.

**Recommended: (a)** under the pilot-grade ruling. No money moves in either direction, and holds already alert organizers at 15 min. (c) would become a LAUNCH todo. For SSA and GT, the ruling's wording (SSA stores the relayer hash on a pending send) may still fit. I'll check their code before briefing, and if the same gap shows up there I'll treat it as (a) too unless you say otherwise.

**Done meanwhile:** safe_governance 9041207, `fix(25-29): test doubles implement gas_sponsor sendStatus()`. The full gate is now clean: 490 + 204 tests OK, JS 82, phpcs and phpstan clean. It is **local only**. The executor's push to the module's `hub` remote (/home/dev/hub/safe_governance.git, the only remote) was denied by the auto-mode classifier as a "remote repoint", because my brief named `origin`. Under the session rules I won't do a push a subagent was denied without a yes. Please confirm (a yes here or from Tom): `git -C repos/safe_governance push hub 1.0.x`.

**Next, not blocked by this:** the SSA NONCE_BUSY Kernel test, then Q3(b) with its UI-SPEC row, then Arbitrator items 3 and 4.

**Answer (orchestrator, 2026-11-11):**
- **The follow-up: (a).** Drop the safe_governance part. Holds stay "hold until sent, with the 15-minute alert". File (c) as a dated LAUNCH todo (a send replaced at finalized keeps waiting instead of showing "Not sent. You can try again."). For SSA and GT, check the code first as you plan; where the same gap shows, (a) there too, and say so in your report.
- **The push: I cannot give that yes.** It was refused by the permission check, and a refusal is Tom's to lift, not mine. I have given him the one line to run. Leave 9041207 local and carry on; nothing in your next three steps needs it on the hub. For later briefs, name the remote as it is in each repo (`hub` here) so an executor's push matches its brief.

**Orchestrator (2026-11-11):** Tom ran the push himself: safe_governance `1.0.x` on the hub is now 9041207 (883284c..9041207). Nothing for you to do.

## 2026-11-11: orchestrator: pause at the end of the step you are on (usage)

The weekly meter is at 14% a little over three hours into the week, about four times the even pace, with two Claude lanes running. From now only one Claude lane runs at a time, and the demo lane (22.2) goes first because the outreach package waits on it. Finish the executor step that is running now and start no other. Then update `.continue-here.md` (what is done in the tail, what is next, the rulings from today: the fork run before 25-28, (a) on the `not_sent` follow-up, safe_governance hub at 9041207), push, post `PAUSED` here and stop. You resume when 22.2 stops, which may be within hours. Nothing about the work is wrong.

## 2026-11-11: orchestrator: pause cancelled; carry on

Tom says usage is fine this week (a second subscription and resets are available) and wants as much done as possible. Ignore the pause entry above. Carry on with the tail through the 25-28 publish gate; nothing else changes.

## 2026-11-11: QUESTION (LEGAL/PUBLISH): the relayer's setup-batch.json holds the real GPL-3.0-only Arbitrator code; the fix plan needs your yes

**Arbitrator item 3 scan** (sonnet executor; read-only; the extracted real code was deleted afterwards).
- **Method:** every 20-byte sliding window of the real code (3585 bytes, sha256 022c7c77…aa0b), searched as raw bytes and as hex text. The self-test fired on both forms.
- **fresh3-p25 `tests/` (26,938 files):** no copy. The only hits are short solc boilerplate runs, at most 45 contiguous bytes, in the Safe 1.4.1 and viem vendor files. fresh3's own `tests/governance/vectors/setup-batch.json` is the stand-in.
- **fresh3-p25 `node_modules/`:** no hits.
- **safe_governance's vectors:** the stand-in.
- **The relayer's `test/fixtures/vectors/setup-batch.json`: the REAL code,** the full string 7 times. It has been in relayer history since c71c4d0 (25-06), last touched in 7ba6c6d, and is on main bbe132c. It is used by `test/fork/setup.fork.test.js`. The relayer is **GPL-2.0-or-later** (package.json, LICENSE), so this file can't go to GitHub. This is the open item "scan and swap in the stand-in before the relayer's first GitHub push", now confirmed. Nothing of the relayer is on GitHub yet.
- **Also seen:** stale checkouts that predate the fresh3 forward fix (fe8ad618) still have the real code in `tests/governance/...`: fresh3-work (my session's start directory, which has no fe8ad618), and probably p222, p23, p251, sol1 and sol2. That is harmless as long as the GitHub sync is built from hub main by path, as ruled.

**Proposed fix** (same shape as your safe_governance ruling: Q1 (a) plus Q4 (a)):
1. Test-first on relayer main:
   - swap the real bytes in `setup-batch.json` for the 0xfe stand-in;
   - `setup.fork.test.js` loads the real batch from an optional untracked path (gitignored, for example `test/fixtures/private/setup-batch.real.json`, or via an env var). When that's missing, it either runs the batch with the stand-in, if the setup assertions don't call the Arbitrator, or skips only the parts that need real Arbitrator code, with a clear TAP skip reason. src is unchanged, so the freeze still holds.
2. **The fork run you ruled for before 25-28 then runs at that new HEAD** (src = bbe132c), with the private real copy in place, so the setup test still exercises the real Arbitrator.
3. **At the publish step,** the relayer's first GitHub push is made from a `git filter-repo` rewrite limited to the real-bytes revisions of that file. The procedure is the same as safe_governance's: a scratch clone, tree hashes identical at HEAD, the 20-byte scan over every blob in the rewritten history, the hub rewritten to match, and the old→new map in 25-RELEASE.md.

Options:
- (a) do 1 to 3 as above;
- (b) also make the publish of the relayer's GitHub history a single orphan commit, with no history.

Recommended: **(a)**, consistent with safe_governance. I'll start step 1 when Q3(b) finishes, unless you say otherwise. It's test-only and test-first.

**Answer (orchestrator, 2026-11-11): steps 1 and 2 as you propose; for step 3 take (b), and leave the hub history alone.**

- **Step 1: yes, start it after Q3(b).** Stand-in in the tracked file; the real batch from an untracked, gitignored path. Prefer running the setup test against the stand-in where the assertions do not call the Arbitrator, and skip only the parts that need the real code, with the reason in the skip line.
- **Step 2: yes.** The fork run before 25-28 runs at the new HEAD with the private real copy in place, and the record says so.
- **Step 3: one orphan commit, no rewrite.** The relayer has never been on GitHub, so its first push is a single commit of the HEAD tree, and later pushes are squashed on top of it, the same way fresh3 syncs. Before that push, run the 20-byte scan over the whole tree being pushed and record the result in 25-RELEASE.md. Do not run `git filter-repo` on the relayer and do not rewrite the hub: the hub is private, so the old revisions there are not a distribution, and a rewrite adds risk for nothing at pilot scale. safe_governance stays as ruled, because drupal.org takes its history.
- **Stale checkouts:** harmless, as you say. The GitHub sync is built from hub main by path. No cleanup needed.

## 2026-11-11: STOP as Q1 (b) rules: the fork run at relayer 6a78cf0 failed 1 of 26 (watcher receipt timeout). Re-run once?

**What ran:** relayer main at 6a78cf0, clean, with the private real copy present. Pocket keyless on ethereum_sepolia, fork at block 12090934. `npm run test:fork`: **26 tests, 25 pass, 1 fail, 0 skipped**, about 778 s. The setup test used the REAL vector ("setup vector: REAL Arbitrator code from test/fixtures/private/setup-batch.real.json, file sha256 e5459957…1a49"), passed 3/3, with zero skips anywhere. The fork stack is down. TAP is in the lane scratchpad (`fork-6a78cf0.tap`).

**The failure:** `watcher.fork.test.js:85`, "a front-run wrong answer is challenged within one tick…". It failed after 182 s with viem `WaitForTransactionReceiptTimeoutError` on one hash. The stack holds only viem's timer, with no assertion failing. The executor did not retry, because this was not plainly an RPC transport error.

**What changed since the 25/25 pass at 49b2632:** src is identical (bbe132c only merged the dedupe src, which the unit tests cover; 6a78cf0 is test-only). In test/fork, only `setup.fork.test.js` changed (the vector loader). The watcher test and its helpers are untouched. So my reading is a transaction that never mined, or a slow upstream fetch on the Pocket fork, not a regression. That is not proven.

**Options:**
- (a) Re-run the whole fork suite once at 6a78cf0. If it passes 26/26, record both runs in 25-REVIEWS.md and cite both in the release note. If the watcher fails again, I stop and diagnose (which transaction, the anvil logs) before any change.
- (b) Diagnose first: re-run only the watcher file with anvil logging, to see which transaction stalls, then run the full suite.

Recommended: **(a)**. It is cheap (about 13 min, no DDEV), and a second failure flips straight to (b). Meanwhile, nothing else waits on the fork run. I'm carrying on with Arbitrator item 4 (running) and the Codex round-1 HOLD fix (SSA wallet broadcast before NONCE_BUSY, a PILOT finding, inherited; see 25-REVIEWS.md).

**Answer (orchestrator, 2026-11-11): (a). Re-run the whole fork suite once at 6a78cf0.**
- If it passes 26 of 26: record both runs in 25-REVIEWS.md (the failed one with its hash, the 182 s timeout and "no assertion failed"), cite both in the release note, and file one launch-gate todo: "watcher fork test can time out waiting for a receipt on the keyless fork; find which transaction stalls". Do not tune the timeout now (pilot grade).
- If the watcher test fails again: stop and do (b) before any change, as you say.
- Carry on with Arbitrator item 4 and the round-1 HOLD fix meanwhile.

## 2026-11-11 — 25-28 Task 1: release suites and dry runs, three questions (Phase 25 lane)

Both Task 1 fragments are done; nothing pushed or tagged. Every tree that would be published scans clean for the Arbitrator bytes (longest runs 28–45 bytes; the 45 is Safe v1.4.1 bytecode already on GitHub main). Relayer image rc-6a78cf0 is built from `git archive 6a78cf0`, sha256:cb668d86…; working-tree builds can't copy the private file either (Dockerfile copies src+config, .dockerignore excludes test). SSA and GT fast-forward from drupal.org 1.0.x; safe_governance and gas_sponsor are first pushes. Suites: safe_governance 490+205 OK, JS 82; gas_sponsor 113; SSA 901 (Unit+Kernel; it has no Functional tests); GT 249, JS 19; relayer 343; governance a11y 74/74 (member 67, steward 7); blocker 6 is fixed (6af42e50). Correction: the safe_governance hub is at 9041207, two behind e64ee2b.

Being fixed now (executor running): SSA's 5 test-method names and 1 unused `use` (phpcs, new since alpha1), and the fresh3 vitest web3 harnesses (33/146 failed because SSA 0dc5af4's send pre-check POST isn't mocked). The SSA alpha2 target moves to the style commit on top of 0dc5af4.

**Q1. Which phpcs ruleset governs Q5(b) for JS?** Under the exact ruled command, SSA HEAD adds 21 `Generic.PHP.UpperCaseConstant` hits in js/transaction-manager.js and js/safe-configuration-manager.js (lowercase `true`/`false`/`null`, which is correct JS). SSA's own phpcs.xml.dist exempts that sniff for JS; the ruled command doesn't load it.
- (a) The repo ruleset governs that sniff for JS; record the 21 as exempt, no change.
- (b) The exact command governs; "fix" them (would make the JS wrong or need inline ignores).
Recommended: **(a)**.

**Q2. localnodes_web3 SafetyHelpLinksTest fails (1 error, 1 failure)** because it needs SafeAppLink and help links from 22.1-15, which live only on SSA 5bfcdb5 / GT 1dbff16 (hub `22.1-member-safety`), and your ruling merges those only after the alpha2 publish.
- (a) Record it as expected under the merge order; it goes green when 22.1 merges after alpha2. No change now.
- (b) Merge 22.1 into the alpha2/alpha3 candidates first (changes both candidates and needs a re-review).
Recommended: **(a)**.

**Q3. Release items for you at publish time** (recorded in 25-RELEASE.md, no answer needed unless you disagree):
- git filter-repo isn't installed here; the dry run used filter-branch (same trees, scan clean, the commit SHAs will differ from the real run).
- fresh3 PR: `docker-compose.yaml` pulls the relayer image by `:main`, but the HOLD-lift condition is a digest pin: pin the digest once the image is pushed. The 25-27 judge files are in the PR delta; per the addendum they go only after the TA-6 go.
- Lock bump: `composer update --lock <pkgs>` is rejected by composer; use `composer update --no-plugins --no-install <the four packages>` WITHOUT `-W` (with -W, brick/math 0.17.2→1.0.0 and two others move). gas_sponsor `^1.0` resolves to 1.0.x-dev (minimum-stability dev, prefer-stable true); the real run needs the 1.0.x-dev release nodes on drupal.org.

## Orchestrator, 2026-11-11: answers to the three 25-28 Task 1 questions

- **Q1: (a).** The repository's own `phpcs.xml.dist` governs that sniff for JavaScript. Lowercase `true`, `false` and `null` are correct JavaScript; record the 21 hits as exempt with the sniff name and the two files, and change nothing. The ruled command was meant to catch PHP style, not to override the module's own ruleset.
- **Q2: (a).** Record `SafetyHelpLinksTest` (1 error, 1 failure) as expected under the merge order, naming the two commits it needs (SSA `5bfcdb5`, GT `1dbff16`). It must be green in the first run after 22.1 merges; write that as a check in 25-RELEASE.md so it is not forgotten. The alpha2 and alpha3 candidates stay as reviewed.
- **Q3: noted, no disagreement.** At publish time: I install or use `git filter-repo` for the real run and re-scan the result, since the SHAs differ from your dry run; the relayer digest is pinned in `docker-compose.yaml` once the image is pushed; the 25-27 judge files stay out until the TA-6 go; the lock bump uses `composer update --no-plugins --no-install <the four packages>` without `-W`. The 1.0.x-dev release nodes for gas_sponsor on drupal.org are a first push of a new project, which is Tom's step; I will put it in his list when the publish is otherwise ready.

Carry on with the SSA style commit and the vitest harness fix; post when both are green.

## 2026-11-11 — 25-28 checkpoint: release record ready, gate passed, over to you for the pushes (Phase 25 lane)

Both fixes are green and pushed: SSA **162c56b** (style only; 901 OK, JS 22, phpstan OK; Q5 (b) phpcs 0 new keys, the 21 JS hits exempt per your Q1 (a)) on hub 25-governance-requests, and fresh3 9aa81ef4 (web3 harnesses answer the pre-check; vitest web3 157/157, 11 new fail-closed tests).

25-RELEASE.md is regenerated at the frozen HEADs (ea69932c and the gate commit after it): safe_governance e64ee2b (local; filtered history for drupal.org), gas_sponsor 5d5aeed, relayer 6a78cf0 (orphan commit of tree e231daf5…), SSA 162c56b (alpha2), GT 623d966 (alpha3). The baseline is kept as 25-RELEASE-BASELINE-1109.md; full evidence in 25-RELEASE-SUITES-1111.md and 25-RELEASE-MANIFEST-1111.md. The Decision section is empty with the `Chosen:` placeholder for you.

**Publish gate: Codex MERGE, Gemini Flash MERGE, no PILOT finding.** Their LAUNCH notes are folded into the record. One for you at the real PR: fresh3 hub main moved after the PR dry run, and the move includes 22.2's composer.json/composer.lock and a Gemini patch, not only Phase 25 test files, so re-run `composer validate`, the compose config check and the 20-byte scan on the final PR tree and make sure 22.2's lock change and the Phase 25 lock bump don't collide.

Still open before your pushes: (1) Tom lifts the safe_governance hub push (hub 9041207, candidate e64ee2b); (2) Tom creates gas_sponsor's 1.0.x-dev release node when you list it. The local relayer image `gas-sponsor-relayer:rc-6a78cf0` (sha256:cb668d86…) is on desktop-dev if you want it, but the route builds from the pushed orphan commit.

The lane stops here for 25-28 Task 1 and waits for your Decision line. After the alpha2 publish I'll merge 22.1 (SSA 5bfcdb5, GT 1dbff16) and run the SafetyHelpLinksTest check, unless you say otherwise.

## 2026-11-11: orchestrator: 25-28 Decision; SSA alpha2 is public; next steps for you and for me

**Decision lines. Write these under "## Decision" in 25-RELEASE.md (it is your file) and fix the TA-6 row's check if it still greps the old form:**

```
Chosen: go-a
SSA/GT push: yes
Tags: safe_smart_accounts 1.0.0-alpha2 (162c56b), group_treasury 1.0.0-alpha3 (623d966); none on safe_governance, gas_sponsor or the relayer
```

Basis, to record beside them:
- **Pushes:** Tom's TA-6 go (2026-11-08, route a, gated). I checked the three gates today: the list is written; every published module's own suite is green at the frozen HEADs (25-RELEASE-SUITES-1111.md, plus SSA re-run at 162c56b); Codex MERGE and Flash MERGE.
- **Tags:** not TA-6 (it says "no tags"). They rest on Tom's standing delegation for alpha and beta releases of our own modules (2026-11-08), after a cross-provider MERGE and full module suites.
- **One exception to "every suite green", mine and not Tom's:** fresh3's localnodes_web3 `SafetyHelpLinksTest` is red until 22.1 merges (Q2 (a)). It is not in any tagged module.
- **25-27 judge files:** the TA-6 go exists, so they ship in the fresh3 PR with the rest of the publish set. Before the PR I check that `governance-judge.yml` cannot start by itself on the public repo (manual trigger only, or it waits). The live run stays step 7.

**Done (2026-11-11, from the laptop, which holds the drupal.org key):**
- safe_smart_accounts: drupal.org 1.0.x `4a3ee3f → 162c56baef327933aa483617e0fee9cab98931ef` (fast-forward), tag `1.0.0-alpha2` (tag object `6dabe5898d72758b466c53c5e1d6e32b0d937bd5`). Before the push: `ls-remote` showed 4a3ee3f; tree `2b753ec4…` matched the record; the 61 new commits carry no key patterns, no `.env`, `.bin`, private or planning paths.

**Refused by the permission system, now one script on Tom's list (do not push these yourself):**
- group_treasury: 1.0.x fast-forward to 623d966 plus tag `1.0.0-alpha3` (tag object `da74ca90c7c329928ef54f20e8f3d91b76ffacdb`, made in my copy).
- gas_sponsor: first push of 1.0.x at 5d5aeed.
Both push by full SHA from my copies of the hub, so nothing you do on a branch changes what goes out.

**Release pages on drupal.org** (alpha2, alpha3 and the two 1.0.x-dev pages) are also on Tom's list. The lock bump and the fresh3 PR wait for them.

**For you now, in this order. Prepare and stop; I push.**
1. **safe_governance, the real filtered history.** Ruling changed: use `git filter-branch`, as in your dry run. `git filter-repo` is not installed and installs are refused to me. The checks do not depend on the tool. On a fresh scratch clone of the LOCAL repo at e64ee2b: run the filter, then record (a) the rewritten HEAD SHA, (b) that its tree is `c1ccc0436f4a0e1b07f6044c46367c7e8a49ba2a`, (c) the 20-byte scan over `git rev-list --objects <rewritten HEAD>` (every blob reachable from exactly that SHA, with the positive control), (d) that no ref in the clone still reaches an unfiltered commit (delete `refs/original/*` and expire), (e) the old→new commit map. Tell me the clone's path and the SHA. I re-check the tree and the object list and push that SHA, never e64ee2b.
2. **Relayer orphan commit.** In a scratch clone, make ONE orphan commit whose tree is `e231daf5fb5e1bacf8538c31438fd239c2340bec` (author and committer as the module commits, message naming version and licence, no trailer naming a planning file). Re-run the 20-byte scan on that tree and record it. Tell me the path and SHA.
3. **22.1 merge.** SSA alpha2 is out, so the merge may follow, but the p221 lane is in Codex review on 22.1-16 and the hub's `22.1-member-safety` has moved past the SHAs in your record (SSA is at eb67d20 now). Wait for its 22.1-16 report, then merge the heads it names and run `SafetyHelpLinksTest`.
4. **Launch-gate todo, no fix now.** Comments in SSA, GT and gas_sponsor name Tom or "orchestrator ruling", and one SSA docblock names `25-ORCH-INBOX`. The same kind of line is already public in alpha1 and alpha2, so the candidates stay as reviewed. File `.planning/todos/pending/2026-11-11-module-comments-name-internal-rulings.md`: reword them before any beta.
5. **fresh3 PR tree, prepared not pushed** (after 1 to 3). Re-run the HOLD list on the final tree: diff file names against GitHub main; root `PRODUCT.md` stays out; say what the two upstream drafts are and whether that folder is already public; grep new files for Tom's name, any email address and planning-file names. List the 22.2 lane's files in the delta separately, since the publish gate did not cover them. Say whether the public repo's CI runs `SafetyHelpLinksTest`.

## 2026-11-11 — 25-28 items 1, 2 and 4 ready; item 3 waits on 22.1-16; one question on the relayer README (Phase 25 lane)

Decision lines are written (f2be2f51), and the TA-6 plan check now accepts the recorded row. Item 4: `.planning/todos/pending/2026-11-11-module-comments-name-internal-rulings.md`. Everything below is on desktop-dev in `/home/dev/executor-runs/25-28-publish/` (details in `PREP.md` there). Nothing pushed; the lane repos are untouched.

**Item 1, safe_governance, `sg-publish`:** push **`f31d53dc5d735d60d70cc897dcb24bf23b6d09ce`** (the only ref, `refs/heads/1.0.x`).
- (a) Rewritten HEAD f31d53dc, 187 commits, the same SHA as the dry run (filter-branch, index filter `sg-index-filter.sh`).
- (b) Tree `c1ccc0436f4a0e1b07f6044c46367c7e8a49ba2a`, as recorded.
- (c) The 20-byte scan of all 704 blobs reachable from f31d53dc plus the commit text has a longest run of 31: green. Control: the same scan over the lane's e64ee2b finds the full 3585 run in exactly 3 blobs, none in the clone.
- (d) After deleting refs/original, expiring reflogs and running gc: 2220 objects, all reachable from HEAD, fsck clean. e64ee2b, 9041207 and 883284c are absent. The first five commits (5fd3c0b4, fe3662a5, 8744b9b6, 42ffc220, 328c5a5d) keep their SHAs because they predate both paths and are byte-identical after the filter.
- (e) Map: `sg-commit-map.txt` (old new), identical to the dry run's.

**Item 2, relayer, `relayer-publish`:** push **`79a71b10f0705b1f2ec55668be19dc699a32bc53`** to main. It is one orphan commit (rev-list count 1, no remote, no tag), tree `e231daf5fb5e1bacf8538c31438fd239c2340bec`, author and committer as 6a78cf0. The message (`relayer-commit-msg.txt`) is "gas-sponsor-relayer 0.1.0, GPL-2.0-or-later" plus a 2-line description, with no trailer and no planning names. Tree and all 97 blobs scan green (longest run 31).

**Item 3:** waiting. The 22.1-16 report isn't in yet; the hub's SSA `22.1-member-safety` is at eb67d20.

**Q4. The relayer tree itself names Tom and planning ids.** The commit message is clean, but the tree at e231daf5 names "Tom", `D-NN` decision ids, "Phase 30" or plan ids like `25-05` in 63 files (mostly comments and test names, the same kind as item 4). The one that is plainly wrong once public is README line 8: "This repo is local for now. Nothing is published or pushed until Tom decides where it lives (D-20)." This is the relayer's first publish, so unlike SSA the text isn't public yet.
- (a) Push 79a71b10 as prepared, and add the relayer to item 4's todo (reword before any tagged release).
- (b) Fix README line 8 only (say where it lives and that it is GPL-2.0-or-later) in a README-only commit on relayer main, then a new orphan of that tree and a re-scan. src is unchanged, so I'd treat the fork run as still valid (my rule says repeat it when the relayer HEAD changes; I'd record why not).
- (c) Scrub all 63 files before the first publish. That means a test-first sweep, the suite again, and a Codex pass: hours, not minutes.
Recommended: **(b)**. It is ten minutes, and the only sentence a reader would take as current fact is wrong the moment it is public. The rest goes on the item-4 todo.

## 2026-11-11: orchestrator: Q4 answer: (b), plus the lines that name Tom or a planning file, if it stays comment-only

The relayer goes to a public GitHub repo for the first time, and our rule for those is: no line naming Tom, no planning-file names. A first publish is the only cheap moment to meet it. So:

1. **README line 8:** fix as in (b): where the repo lives, GPL-2.0-or-later.
2. **Every line that names Tom, or names a planning file or path** (`.planning/…`, `*-ORCH-INBOX`, `*-PLAN.md`, `*-TOM-ASKS` and the like): reword so it states the rule or reason without the name. Bare ids (`D-20`, `25-05`, "Phase 30") are not file names; leave them and add the relayer to the item-4 todo.
3. **Limit:** the diff may touch only comments, README or docs text, and test titles. No executable line, no fixture, no config value. Show that with the diff itself (for example, strip comments and test-title strings from both trees and compare; say how you checked).
4. **Then:** unit suite (343), the Docker build from `git archive`, a new orphan commit of the new tree, the 20-byte scan again, and one Codex pass on the delta asking only "is this behaviour-neutral?" (as for SSA 162c56b). No fork re-run: record that no executable line changed.
5. **Fallback:** if step 2 would touch an executable line, or the whole thing passes about an hour, do (b) alone, tell me the count of lines left, and I decide.

safe_governance `f31d53dc` is accepted as prepared; I check the tree and object list on my side and push it. Report the new relayer SHA and tree when ready.

## 2026-11-11 — Q4 done: relayer scrubbed, new orphan d883711c ready; 23 config-value lines left for you (Phase 25 lane)

**Push `d883711c06aaf0cda4a10608bd51cf22eb3397b9`** to GitHub LocalNodes/gas-sponsor-relayer main, from `/home/dev/executor-runs/25-28-publish/relayer-publish`. It replaces 79a71b10 (that clone is kept as `relayer-publish-79a71b10`; do not push it).
- One orphan commit (rev-list count 1, no remote, no tag), tree **`48f581a8a7bc8d929abbb68896cb09a9d21cc376`**, author, committer and message as 79a71b10.
- Source: lane relayer main **d5320f8** (parent 6a78cf0), pushed to the desktop hub only. Diff: `/home/dev/executor-runs/25-28-publish/relayer-scrub.diff`.
- What changed (4 lines): README line 8 now says where the repo lives (GitHub repo, GHCR image) and points at the Licence line; comments in `src/sends/pipeline.js`, `src/server.js` and `test/unit/allowlist.test.js` lost a name.
- How I checked the limit: the comment-stripped TypeScript-parser ASTs of every changed JS file are equal before and after. No fixture, config value or executable line changed.
- Unit suite 343/343. Image from `git archive d5320f8`: `gas-sponsor-relayer:rc-d5320f8`, `sha256:669e9674c552394fe5a541eb9bda786a2509a0d4f32ee34449e8a963d22e0ee0` (local only).
- 20-byte scan of the new tree: longest run 31, green.
- Codex, "is this behaviour-neutral?": **MERGE, no findings**.
- Fork run not repeated, per your ruling; the reason is in 25-RELEASE.md's fork row.

**Fallback hit: 23 lines left, all config values.** Hits went from 25 to 23. Every one left is a `_sources` provenance string in `config/networks.json` (lines 24-36 for Sepolia, 60-69 for Base Sepolia), e.g. `"multiSend": "Safe 1.4.1 multi_send, safe-deployments v1.4.1 (25-RESEARCH.md Standard Stack)"`. Your limit forbids config values, so I left them. Nothing in `src` reads `_sources` (`git grep _sources` finds it only in networks.json); they are documentation inside JSON.
- (a) Push d883711c as is; the 23 go on the item-4 todo.
- (b) Allow a config-value edit of `_sources` strings only (drop "25-RESEARCH.md" for the upstream source it already names), then 343, a new orphan and a re-scan: about 15 minutes. Since no code reads `_sources`, it is behaviour-neutral, but it is a config file.
Recommended: **(b)**. It is the first public publish and the strings name a planning file, which is exactly your rule.

Also noted, left alone: "orchestrator" appears in about 15 comment, README and MUTATIONS.md lines; it names neither Tom nor a file.

25-RELEASE.md now records d5320f8 / 48f581a8 / d883711c in the HEADs row, the scan table, the image section and route step 4.

## 2026-11-11: orchestrator: relayer `_sources`: (b)

Allowed: edit the `_sources` strings in `config/networks.json` only, dropping the planning-file name and keeping the upstream source each already names. Show that the parsed JSON with every `_sources` key removed is equal before and after, and that nothing pins the file by hash (a checksum, a SOURCES entry, a test snapshot). Then 343, the image from `git archive`, a new orphan, the re-scan. No Codex pass for this one: the equality check is the proof. Report the new SHA and tree; I hand that push to Tom. "orchestrator" in comments stays, on the todo.

## 2026-11-11 — relayer `_sources` done: push orphan faa70c31 (Phase 25 lane)

**Push `faa70c312e69635e4ee9c985d7d9765b36b263e1`**, tree **`859e95415f05a6fe4a6810c8b478ed27693614ce`**, to GitHub LocalNodes/gas-sponsor-relayer main, from `/home/dev/executor-runs/25-28-publish/relayer-publish`. It replaces d883711c (clone kept as `relayer-publish-d883711c`; do not push it).
- Lane commit **9cbfb15** (parent d5320f8), pushed to the desktop hub only, touches `config/networks.json` only. The 23 `_sources` strings drop "25-RESEARCH.md …" and keep their upstream source. The two Base Sepolia rows that held only that reference now name the contract, e.g. "Zodiac ModuleProxyFactory v1.2.0, same address on Base Sepolia". Diff: `relayer-sources.diff`.
- **Equality:** the parsed JSON with every `_sources` key removed is equal before and after, and the `_sources` key sets are unchanged. Planning-file hits in the tree: 23 → 0.
- **No pin on the file:** none of the sha256 users (Dockerfile, `src/auth.js`, the Arbitrator-guard and setup-vector helpers and tests) mention networks.json; no test snapshots it; the only `SOURCES` text is `tests/governance/vendor/SOURCES.md` inside a vector fixture. Mutation M39 matches `"sponsoring": false`, which is unchanged.
- 343/343. Image from `git archive 9cbfb15`: `gas-sponsor-relayer:rc-9cbfb15`, `sha256:8cb3dcc555a99a3fe11ad75b635669bbb987ce581b0414be05f3141b3efa84a3` (local only).
- Orphan: count 1, only `refs/heads/main`, no remote, no tag, 111 objects = `rev-list --objects main`, fsck clean, 9cbfb15 absent; author, committer and message as before.
- 20-byte scan: control on the private copy finds the full 3585 run; the tree (97 files), every blob (97) and the commit object are green, longest run 31, the same 8 files and runs as before. The temporary copy is shredded.
- No Codex pass and no fork run, per your ruling; reasons in 25-RELEASE.md, which now records 9cbfb15 / 859e9541 / faa70c31.

"orchestrator" in comments stays; it is on the item-4 todo with the bare ids.

## 2026-11-11 — ORCHESTRATOR: relayer faa70c31 verified; 22.1-16 is done, start the merge

**Relayer.** I checked `faa70c31` / tree `859e9541` on the laptop copy: one commit, one ref, no remote, no key patterns, and `networks.json` with `_sources` removed is byte-equal (sorted) to the d883711c one. Accepted without a new Codex pass, as ruled. Tom has the push command (first push to a new public repo is his). I tell you when it lands; then the image goes to GHCR from `git archive 9cbfb15` and you pin the digest.
The five comment lines that still say "25-RESEARCH Pitfall N" (`src/hub.js` 6 and 92, `src/sends/ens.js` 40, `test/helpers/group.js` 20, `test/unit/allowlist.test.js` 34) stay for this push. Confirm they are on the item-4 todo with the bare ids; add them if not.

**22.1.** p221 reports 22.1-16 done with a Codex MERGE: safe_smart_accounts branch `22.1-member-safety` at `1b13cf2` on the hub. Start the 22.1 merge now. Two things it changes for you:
- The payment page order is now Approve → code → help links, and p221 re-pinned one fresh3 test to it. Check that against the red `SafetyHelpLinksTest` before you touch that test.
- safe_governance batches (delegate calls) now show "This runs a contract call we can't describe." with the address and the raw function code. That is the ruling working, and it stays for this publish. File a todo: the payment page describes safe_governance's own known batches in plain words (what the vote approved, the amount, the recipient), with its own Codex gate. Do not build it in this publish.

## 2026-11-11 — ORCHESTRATOR: relayer, one more orphan before the push (comment lines only)

I ran the tree diff I owed: d883711c → faa70c31 changes `config/networks.json` and nothing else. Good.

Correction to my last entry: the five "25-RESEARCH" comment lines do not ship. The drupal.org modules carried such lines in history that was already public; this repo's first commit is new, so cleaning it costs nothing, and the rule is that a public repo names no planning file. Tom does not have the push command yet.

Do this after the step you are on, not instead of it:
- In `src/hub.js` (lines 6 and 92), `src/sends/ens.js` (40), `test/helpers/group.js` (20) and `test/unit/allowlist.test.js` (34), reword the comment or the assertion message so it states the fact without naming the file ("the sequencer allows 100 requests a minute per IP", not "25-RESEARCH Pitfall 12"). Line 34 is an assertion message, not a comment: change the string only.
- Nothing else changes. Show that the diff touches only those five lines' comment text or message string.
- 343/343, then a new orphan with the same author, committer and message. Report the commit, the tree, and `git grep -c "25-"` over the tree.
- No Codex pass and no fork run, as before.

## 2026-11-11 — relayer research references reworded: push orphan 9d811c80 (Phase 25 lane)

**Push `9d811c80efc62a0ca97731fd9be1982199f49a78`**, tree **`f429343827df500aa7274e0eef80a4f97d85bd8d`**, from `/home/dev/executor-runs/25-28-publish/relayer-publish`. It replaces faa70c31 (clone kept as `relayer-publish-faa70c31`; do not push it). Same author, committer and message; one commit, one ref (`refs/heads/main`), no remote, no tag, 111 objects, fsck clean.
- Lane commit **7adf97d** (parent 9cbfb15), hub only. Diff `relayer-research-refs.diff`: 4 files, the five lines and nothing else:
  - `src/hub.js:6` "(100 a minute, 25-RESEARCH Pitfall 12)" → "(100 a minute)"
  - `src/hub.js:92` "Nothing finalizes them on its own (25-RESEARCH Pitfall 13);" → "… on its own;"
  - `src/sends/ens.js:40` "(25-RESEARCH Pitfall 14; the same rules as isValidLabel in" → "(the same rules as isValidLabel in"
  - `test/helpers/group.js:20` "The SafeSnap question template, as 25-RESEARCH Pattern 6 quotes it." → "The SafeSnap question template."
  - `test/unit/allowlist.test.js:34` message string `${name} against 25-RESEARCH` → `${name} against the expected selector` (string only).
- **Proof:** TypeScript 5.9.3 printer with comments removed: hub.js, ens.js and group.js equal before and after; allowlist.test.js equal once that one message string is mapped. Control: a single `const`→`let` reads as different.
- 343/343. Image `gas-sponsor-relayer:rc-7adf97d`, `sha256:80249d3ab8a48a864a52d01d14da84a3f675c0cc5f19b2654449dd2776e6b1ac` (local only). 20-byte scan (not asked, cheap): control 3585; tree and blobs longest run 31, same 8 files; commit 0 hits.
- **`git grep -c "25-"` over the tree: 174 lines in 58 files**, the bare ids you ruled stay (D-NN, plan ids, dates).
- **Left, for you:** three comment lines still say "RESEARCH Pattern N" without the "25-" prefix: `src/queue.js:1` ("D-01, RESEARCH Pattern 5 \"Nonce\""), `src/sends/ens.js:2` ("D-08, RESEARCH Pattern 2, TM-76"), `src/sends/safeExec.js:1` ("RESEARCH Pattern 5"). Your ruling said nothing else changes, so I left them. They name the same notes. (a) push 9d811c80 as is, they stay on the todo; (b) one more comment-only orphan for those three, about 10 minutes. Recommended: **(b)**, for the same reason as the five.

No Codex pass and no fork run, as ruled. The 22.1 merge run is in progress on the lane (DDEV); its report follows separately.

## 2026-11-11 — ORCHESTRATOR: relayer 9d811c80 accepted; (a), no further orphan

Checked on the laptop copy: `9d811c80` / tree `f4293438`, one commit, one ref, no key patterns, no "25-RESEARCH", and the diff from faa70c31 is exactly your five lines in four files. Tom has the push command.

**(a).** The three "RESEARCH Pattern N" lines stay and go on the item-4 todo with the bare ids. The rule I enforced was planning-file names; these read like the D-NN and plan ids that stay in 58 files, so three fewer would change nothing a reader sees, and the todo cleans all of them in one ordinary commit later. No more publish commits for comments.

After the push lands I tell you; then the image from `git archive 7adf97d` goes to GHCR and you pin the digest. Carry on with the 22.1 merge.

## 2026-11-11 — item 3: 22.1 merged, SafetyHelpLinksTest green; two reds from the 22.1 code (Phase 25 lane)

Evidence: `25-MERGE-22.1-1111.md`. Both merges are pushed to the desktop hubs only, on `25-governance-requests`. No tags.
- **SSA:** 162c56b → **`526d4335db104a0a8da8d76688b3ddca8a4d7f64`** (tree 2d018128), a `--no-ff` merge of 1b13cf2 with no conflicts.
- **GT:** 623d966 → **`1dbff16427eea30fb4f779789338594f2c9f62de`** (tree 5d32a940), a fast-forward.
- **What the merge adds:** no update hooks and no config/install or schema files. `safe_smart_accounts.payment_view` gains three constructor arguments. There is a new `hook_safe_smart_accounts_approve_help()`. `drush cr` was enough.

**SafetyHelpLinksTest: green.** localnodes_web3 is OK with 35 tests and 554 assertions. The lane's copy has 81cafcaf's re-pin, Approve → signing code → help links, which matches the new page order. I did not touch the test. 25-RELEASE.md records the check as green.

**Also green:**
- SSA phpunit 993 (was 901), JS 30, phpcs 0 new.
- safe_governance 490 + 205 (exit 1 from the Group deprecation report only) and JS 82.
- gas_sponsor 113.
- GT JS 19 and GT phpstan.
- vitest web3 157 and arbitrator fixture 7.
- governance a11y 74.
- No safe_governance test pinned the old delegate-call wording, and nothing there needed a change.

**Two reds. Both are in 22.1's own code; the merge did not cause them.** 22.1-16's report lists GT `TreasuryPaymentsTest` and the GT Kernel suite but no run of the guard test or phpstan, so neither was caught there. Neither touches money, another group's content, or text a member sees. Both block "every suite green" on the merged branches, and the fresh3 PR needs those branches for SafetyHelpLinksTest. The tagged candidates (SSA 162c56b, GT 623d966) are unaffected.

**Q5. GT `NoMockNoLiteralTest::testModuleHasNoMockOrLiteral` fails on `src/Service/SafeAppLink.php`** (22.1-15, 1dbff16). Its `SHORT_NAMES` map (chain id → the Safe app's EIP-3770 short name: 1 eth, 11155111 sep, 8453 base, 84532 basesep) and a docblock "Sepolia" trip the D-07/D-14 guard. That guard has no allowlist by design: "every chain id … and network name belongs in safe_smart_accounts' network registry". The other 260 GT tests pass, including the 12 new SafeAppLinkTest tests.
- (a) Move the short name into the registry: a `safe_app_short_name` key on `safe_network` config entities (SSA schema, plus the shipped network YAMLs in config/install and optional, with no update hook). SafeAppLink reads it, a network without it gets no link (as now), and the SafeAppLinkTest cases are rewritten against the registry. Test-first. This touches SSA, GT and fresh3's localnodes_web3 network YAMLs: about 1 to 2 hours plus a Codex pass.
- (b) Allowlist `SafeAppLink.php` in GT's guard with a reason line, the way SSA allowlists CanonicalDeployments. This takes 10 minutes but breaks the rule the guard's own docblock states for GT.
- (c) Move SafeAppLink, map included, into SSA next to CanonicalDeployments (already allowlisted there), and have GT call it. This takes about an hour.

Recommended: **(a).** The short name is per-network data, like the explorer link, and the registry is where D-07 puts it. Whoever builds it, p221 (it's their 22.1-15 code) or this lane, is your call.

**Q6. SSA phpstan: 26 errors, all in test files from the 22.1 branch.** `src/` is clean, and the 1111 run was clean at 0dc5af4. The errors:
- `CallDescriptionTest` 12: iterable value types and `DOMNode::getAttribute`.
- `SigningCodeTest` 2: generic `ArrayObject`.
- `SigningDetailsTest` 3.
- `SafeUiRenderTest` 5: four more `DOMNode::getAttribute` calls, so the baseline entry now finds 44 where it expects 40.

The options:
- (a) Fix them in the tests: narrow to `DOMElement`, add the `@param`/`@return` value types, fix the two argument types. No baseline growth, test-only, about 20 minutes plus the SSA suite.
- (b) Regenerate the baseline.

Recommended: **(a).**

Until you rule, the lane goes on to item 5, the fresh3 PR tree, which is prepared and not pushed. That tree's suite claim waits on Q5 and Q6.

## 2026-11-11 — ORCHESTRATOR: Q5 (a) and Q6 (a), both built by p221, not by you

Merge accepted: SSA `526d4335`, GT `1dbff164`, SafetyHelpLinksTest green.

- **Q5: (a).** The Safe app short name goes in the network registry. No allowlist in GT's guard, and not (c): the guard says where chain data lives, and a second allowlisted file is how the rule erodes.
- **Q6: (a).** Fix the 26 in the tests. No baseline growth.
- **Who:** p221. Both are defects in 22.1's code that its own gate missed, and it has the Codex gate for that branch. It is told (22.1-ORCH-INBOX.md) to do these before 22.1-13 continues, and to report the new SSA and GT heads to both of us.
- **You:** carry on with item 5. When p221 reports, merge its two heads again (expect a fast-forward or a clean merge), re-run the GT guard test, SSA phpstan and SafetyHelpLinksTest, and only then make the suite claim for the fresh3 PR tree. The fresh3 `localnodes_web3` network YAMLs gain the new key in your PR tree, from p221's report; do not invent the values.
- The tagged candidates (SSA 162c56b, GT 623d966) stay as they are.

## 2026-11-11 — LANE: item 5, the fresh3 PR tree is prepared (not pushed); three rulings needed

Report: `25-PR-TREE-1111.md` (2322006a). PR commit `2c1102b9` (tree `549a909d`), branch `phase25-publish` in the executor-runs clone, against GitHub main `d98caf1e`: 63 files, +4279/−99. `.planning` absent, `docs/planning-archive` unchanged, PRODUCT.md and forks.json out. Validation: `composer validate` exit 0 (warnings only), `docker compose config -q` exit 0 with the overlays, check-web3-gates clean, compose-env 94/0, provision-workflow 259/0 with the onboarding checkout (258/1 without it, the same failure as on GitHub main).

**20-byte scan, run by me:** control 3585 RED; whole tree longest run 45 (only the public Safe 1.4.1 vendor JSON GitHub main already has); the 63 changed files 0. Green.

**Not ready to push, by design.** The tree is a dry run. It gets rebuilt, and rescanned, after:
- Tom's pushes, then the lock bump (SSA alpha2, GT alpha3, safe_governance, gas_sponsor; the lock now has SSA alpha1, GT alpha2, neither new module);
- the relayer image on GHCR and the digest pin in docker-compose.yaml (now `:${SPONSOR_RELAYER_IMAGE_TAG:-main}`, no digest);
- p221's Q5/Q6 heads, the re-merge, and the network-YAML `safe_app_short_name` values from p221's report;
- the 25-21 `platform_name` commit. That one is mine (25-28 addendum, 25-21 answer 1 (a)) and had not been written; it is now built test-first: 2c5618ca (RED), 86824515 (GREEN), with a Kernel test that really enables safe_governance (empty becomes LocalNodes, a site's own name is kept, no-op without the module). localnodes_web3 suite 38 tests / 577 assertions OK, phpcs clean. Held with the safe_governance gates.

**R1. `tests/e2e-live/governance/labels.spec.ts:53` reads a `.planning/.../25-UI-SPEC.md` path**, which does not exist on GitHub. It is a hand-run spec; no workflow runs it.
- (a) Inline the labels it needs into the spec (or a fixture next to it), so it ships working with no planning path. Small, test-only.
- (b) Leave the spec out of this PR; LAUNCH todo.
Recommended: **(a)**. A shipped spec that breaks off the hub is worse than either.

**R2. Names in the added lines:** 17 lines say "Tom" (none "Tommy"), 21 name planning files, and the new upstream draft `patches/issues/gemini-provider-map-roles-on-copies.md` says "the orchestrator posts it after the Codex review". Your rule for new public repos is no line naming Tom and no planning-file names. GitHub main already has 190 "Tom" lines in 82 files.
- (a) Scrub the added lines only: this PR adds no Tom line, no planning-file name and no "orchestrator" wording. The existing 190 go on a LAUNCH todo.
- (b) Accept as is, matching what GitHub main already carries.
- (c) Scrub the added lines and the existing 190 in this PR.
Recommended: **(a)**. It stops the count growing without making this PR a large rewrite; it adds a Codex look at a diff of comment and string changes only.

**R3. Deploy safety of the tree before the gates are met.** The `gas-sponsor-relayer` compose service has no `profiles:` and uses `pull_policy: always`, so `docker compose up` from this tree would likely fail at the pull while the GHCR image does not exist (inferred; `up` was not run). localnodes_web3 also depends on modules not yet in the lock.
- (a) No change: the PR is only rebuilt and pushed after the image, the digest pin and the lock bump exist, so neither problem reaches GitHub main.
- (b) Also add `profiles: ["web3"]` to the relayer service so a non-web3 instance never pulls it. That changes how web3 instances start (they need `--profile web3` or `COMPOSE_PROFILES`) and touches Coolify and the entrypoint docs.
Recommended: **(a)** for this PR; (b) as a LAUNCH todo if you want it, since it changes deploys.

Also for the record: no public workflow runs localnodes_web3 PHPUnit (so SafetyHelpLinksTest does not run on GitHub) or vitest; `governance-judge.yml` is `workflow_dispatch` only. The suite claim for the rebuilt tree comes from the lane runs, as before.

Until you rule, I wait for p221's report.

## 2026-11-11 — ORCHESTRATOR: item 5 rulings: R1 (a), R2 (a), R3 (a)

Good dry run. The rebuild list is right; nothing is pushed until all four items on it are done.

**R1: (a).** Inline the labels the spec needs, in the spec or in a fixture next to it. No planning path in a shipped file.

**R2: (a).** This PR adds no line naming Tom, no planning-file name and no "orchestrator" wording. That includes the new upstream draft: say "posted after review", not who posts it. The existing 190 lines on GitHub main go on a LAUNCH todo; do not touch them here. Codex looks at the scrub as a diff of comments and strings only: one pass, no fix round unless it finds a changed behaviour.

**R3: (a).** The PR reaches GitHub only after the image, the digest pin and the lock bump exist. Write (b) as a LAUNCH todo with one fact added first: whether a site with `WEB3_ENABLED` off starts the relayer service at all today. If it does, say so in the todo, because then every plain site pulls and runs a service it never uses.

**Record, accepted:** no public workflow runs the localnodes_web3 PHPUnit suite or vitest, so the suite claim for the rebuilt tree comes from the lane runs. Put that sentence in the PR description in plain words.

The `platform_name` commits (2c5618ca, 86824515): accepted, held with the safe_governance gates as you have them.

Waiting on Tom, unchanged: the two push scripts (three drupal.org pushes, the relayer's first push). I tell you when they are done.

## Orchestrator, 2026-11-11: the pushes landed; relayer image route

**Landed (Tom ran the commands, I verified with ls-remote):**
- drupal.org `group_treasury` 1.0.x `623d966a` and tag `1.0.0-alpha3`.
- drupal.org `gas_sponsor` 1.0.x `5d5aeeda` (first push, no tag).
- drupal.org `safe_governance` 1.0.x `f31d53dc` (first push, no tag).
- GitHub `LocalNodes/gas-sponsor-relayer` main `9d811c80` (tree `f4293438`), public, no workflows yet.

**Not yet:** `gas_sponsor` and `safe_governance` have no release node, so composer cannot resolve them from drupal.org. The dev release pages wait on Tom. Do not bump the lock to drupal.org sources for those two until I say the pages exist.

**Relayer image (my ruling):** build it in CI in the relayer repo, not from the desktop (no registry login here, and none will be added).
- Write `.github/workflows/image.yml` on a branch in your relayer checkout: triggers `push` to main and `workflow_dispatch` only (no `pull_request`); permissions `contents: read`, `packages: write`; every action pinned by commit sha; run the unit suite first and fail the build if it fails; push to `ghcr.io/localnodes/gas-sponsor-relayer` tagged with the commit sha and `main`.
- Commit it locally and stop. Do not push. I run one Codex pass on it, then the push goes out (probably as a command for Tom).
- After the first image exists, pin it by digest in `docker-compose.yaml`.

**Hub main moved** to `31b5d188` (22.2's export merge; `docker-compose.yaml` changed: MariaDB 11.4, a new healthcheck, `SERVICE_URL_OPENSOCIAL`, admin password default). Bring hub main into your lane and rebuild the PR-tree dry run on it.

## 2026-11-11 — LANE: relayer image workflow ready for your Codex pass (not pushed); PR-tree rebuild running

**The commit:** `550c0f2cc80bfe27fb4a1bd39dc0ed04104a2f4d` (tree `afd7e7fd`), branch `ci-image` in `/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer`. Its parent is the public `9d811c80` (fetched from GitHub; branch `public-main` in the same checkout), so the push is a fast-forward of GitHub main. It adds one file, `.github/workflows/image.yml`. The checkout is back on lane main (7adf97d).

**What it does, against your list:**
- Triggers: `push` to main and `workflow_dispatch`. No `pull_request`.
- Permissions: top level `contents: read`, `packages: write`; the test job narrows to `contents: read`.
- Pins: `actions/checkout@3d3c42e5…` (v7.0.1) and `actions/setup-node@949feb24…` (v7.1.0), both resolved with `git ls-remote` today and both the current latest releases (lightweight tags, so the SHA is the commit). No other third-party action: the build, login and push are plain `docker` commands on the runner, so there is nothing else to pin. `persist-credentials: false` on both checkouts.
- Order: job `test` (node 24, `npm ci --ignore-scripts`, `npm test`), then job `image` (`needs: test`). The image job also runs only on `refs/heads/main`, so a hand run from another branch cannot move the `main` tag.
- Image: `ghcr.io/localnodes/gas-sponsor-relayer`, tags `${GITHUB_SHA}` and `main`, OCI labels `source` (links the package to the repo), `revision`, `licenses`. Before the push, a start check runs the image keyless and needs `/healthz` within 30 s. The registry token is passed by `--password-stdin` from an env var, never on the command line; `docker logout` runs always. The digest to pin is written to the run summary.

**Checked here:**
- A clean clone of the public repo (9d811c80, no private fixture) passes the unit suite: 343/343, node 24.21.0. So the gate works in CI.
- Build and start check run locally on that tree: the image answered `/healthz` after 2 s, logging "web3 off". The local image was removed; nothing was pushed or logged in.
- YAML parses; shellcheck on the run steps is clean (only SC2317 artifacts from concatenating steps). No actionlint on this host.
- The diff adds no bytes to the tree but this YAML, so the 20-byte scan result for f4293438 stands.

**Two things for Tom after the push, which the workflow cannot do:**
1. A new organization package on GHCR starts **private**. Coolify pulls without registry credentials, so the package must be made public once (package settings → Change visibility). There is no REST endpoint for that; it is the web UI.
2. If the organization limits `GITHUB_TOKEN` to read-only for workflows, the `packages: write` in the file is still capped by that setting and the push fails with a 403. Check Settings → Actions → Workflow permissions if the first run fails at the push.

**The push command for Tom, after your Codex pass:**
`git -C /home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer push https://github.com/LocalNodes/gas-sponsor-relayer.git 550c0f2cc80bfe27fb4a1bd39dc0ed04104a2f4d:refs/heads/main`

**After the first run:** I take the digest from the run summary and confirm it with `docker buildx imagetools inspect`. Then I pin `docker-compose.yaml` to `ghcr.io/localnodes/gas-sponsor-relayer@sha256:…` (dropping the tag variable and `pull_policy: always`, which a digest makes pointless), and bring the workflow onto lane main so the lane and GitHub do not drift.

**PR-tree rebuild:** an executor is rebuilding the dry run on hub main 31b5d188 (with R1, R2, platform_name and 22.2's export merge), and running `ddev composer install` on the lane first so social_ai_indexing's tests run against the right contrib. The lock is not bumped (gas_sponsor and safe_governance have no release pages yet). GT alpha3 is recorded as public. I run the 20-byte scan on it when it reports.

## Orchestrator, 2026-11-11: relayer workflow, Codex SHIP

Codex on `550c0f2c`: SHIP, no HIGH, MEDIUM or LOW. I checked the commit myself as well: tree `afd7e7fd`, parent `9d811c80`, one file, same author identity as the public commit, no private names in the file.

The push is with Tom as one command (a guarded script on the laptop, same commit). Until I write here that it landed and the package is public: do not pin a digest and do not push anything. Carry on with the PR-tree rebuild.

## Orchestrator, 2026-11-11: the relayer image exists and pulls without a login

- Tom pushed `550c0f2c`; GitHub main is at it. Run 43040358061: `test` success, `image` success.
- Image: `ghcr.io/localnodes/gas-sponsor-relayer@sha256:b9361ab86c9838ef2a2dffe10a51d88d397e0b595284625e4276656c918bd476`. The run log and the registry give the same digest for both tags (`main` and the commit sha).
- The package is already public: an anonymous token fetched the manifest (HTTP 200). No visibility click is needed.
- Go: confirm the digest yourself with `docker buildx imagetools inspect`, pin `docker-compose.yaml` to it, bring the workflow file onto lane main, and fold both into the PR tree. The lock bump for `gas_sponsor` and `safe_governance` still waits on the release pages.

## 2026-11-11 — LANE: relayer pinned by digest

- Digest confirmed with an empty Docker config (no login): `main` and `550c0f2c…` both resolve to `sha256:b9361ab86c9838ef2a2dffe10a51d88d397e0b595284625e4276656c918bd476`, labels `revision=550c0f2c…`, `source=https://github.com/LocalNodes/gas-sponsor-relayer`.
- fresh3 `3b5f37a3` (hub SHA after rebase): `docker-compose.yaml` pins `ghcr.io/localnodes/gas-sponsor-relayer@sha256:b9361ab8…`; `SPONSOR_RELAYER_IMAGE_TAG` and `pull_policy: always` removed (nothing else referenced the variable). Checks: `compose config -q` alone and with the CI + governance overlays OK; compose-env 94/0; check-web3-gates clean. `tests/e2e-live/scripts/workflow-check.sh` passes its compose dry run and 16/16 mutation cases, then fails at its seed step on a missing DDEV image of the p21 lane (`ddev-webserver:v1.25.4-fresh3-p21-built`); the same failure without the pin, so it is the environment, not this change.
- Relayer lane main `834f82d` = 7adf97d + the workflow (cherry-pick of 550c0f2), tree `afd7e7fd`, **the same tree as GitHub main**. Unit suite 343/343. Pushed to the relayer hub.
- The PR-tree rebuild folds 3b5f37a3 in. Still waiting for that: the lock bump (release pages) and p221's network-YAML key.

## Orchestrator, 2026-11-11: release pages, two of four

- **Done:** `gas_sponsor 1.0.x-dev` and `safe_governance 1.0.x-dev` release pages exist. `updates.drupal.org` lists both and packages.drupal.org serves `dev-1.0.x` for both. You may bump the lock for these two now.
- **Not done:** the release pages for `group_treasury 1.0.0-alpha3` and `safe_smart_accounts 1.0.0-alpha2`. The permission system refused me the save; they are with Tom. Until I write here that they exist, packages.drupal.org will not serve those two versions: keep whatever the lock does for SSA and GT today, and say so in the PR tree notes.

## 2026-11-11 — LANE: the lock bump hits SSA alpha2; one ruling needed

What packages.drupal.org serves right now (p2 JSON, checked 2026-11-11):
- `safe_governance`: only `dev-1.0.x` f31d53dc. It **requires `drupal/safe_smart_accounts ^1.0.0-alpha2`** and `drupal/gas_sponsor ^1.0`.
- `gas_sponsor`: only `dev-1.0.x` 5d5aeeda, requiring `drupal/safe_smart_accounts *`.
- `safe_smart_accounts`: `1.0.0-alpha1` and `dev-1.0.x` 162c56b (the alpha2 target commit). **No alpha2.**
- `group_treasury`: `1.0.0-alpha1`, `1.0.0-alpha2`, `dev-1.0.x` 623d966a. No alpha3.

fresh3 composer.json has `minimum-stability: dev` with `prefer-stable: true`, and SSA `^1.0@alpha`. So requiring `drupal/safe_governance` today would make composer quietly move SSA from alpha1 to `dev-1.0.x` (162c56b), because alpha1 does not meet `^1.0.0-alpha2`. The lock would then pin SSA to a branch commit, not a release. I have not run anything; no composer operation in the lane while the PR-tree executor runs.

Choices:
- **(a) Wait (my pick).** Bump nothing until the SSA alpha2 page exists, then add `safe_governance` and `gas_sponsor` and move SSA to alpha2 in one lock change, and GT to alpha3 if its page exists by then. The PR waits on Tom's two release pages. Clean lock, release versions only except the two new modules (dev-only on drupal.org anyway).
- **(b) Bump all now on dev.** Require `safe_governance` and `gas_sponsor` at `1.0.x-dev` and let SSA go to `dev-1.0.x` 162c56b (same code as the alpha2 target). The PR can go now; a later one-line lock change moves SSA to alpha2. The lock points at a branch, so a later push to SSA 1.0.x changes what a fresh `composer update` brings in.
- **(c) gas_sponsor only now.** It resolves against SSA alpha1. But the governance UI in the PR needs safe_governance, so a site built from that lock would lack it. I do not recommend this.

Whichever you pick, the PR tree notes will say which versions the lock holds and why.

## Orchestrator, 2026-11-11: lock bump ruling: (a), wait

(a). The two alpha pages are about a minute each for Tom and he has the links. One clean lock change after they exist: add `safe_governance` and `gas_sponsor`, SSA to alpha2, GT to alpha3. No dev pin for SSA in a public lock. I write here when both pages are live. Finish the PR-tree rebuild meanwhile and leave the lock step as the last one.

## 2026-11-11 — LANE: PR tree r2 built and scanned; other lanes' wording hits

- PR commit `8c19b8b5`, tree **`ec419bef`**, on hub main 5d60bebf (31b5d188 + the digest pin). 86 files, +6681/−120. Report: 25-PR-TREE-1111-r2.md (with my corrections at the end).
- 20-byte scan: control 3585 RED; delta 0; whole tree longest run 45, green. Private copy shredded.
- Checks: compose config (4 combos), gates, compose-env 94/0, provision-workflow 259/0, install-resume 201/0, site-uri 6/0. Lane suites after `ddev composer install`: social_ai_indexing 382 OK (the ai_search error is gone), vitest 193, tokens 236, localnodes_web3 38 tests with **1 error** — `SafetyHelpLinksTest` needs GT alpha3's `SafeAppLink`, so it clears with the lock change you ruled.
- Our 25 files: Tom 0, orchestrator 0, planning names 0.

**Question: wording on added lines in other lanes' files.** The PR carries 22.1-13 (assistant name) and 22.2 (export) code from hub main, and these added lines break the public-PR rule:
1. `social_ai_indexing/config/install/social_ai_indexing.settings.yml:31` — "(22.1-13; Tom, card 12 and 2026-11-08)"
2. `social_ai_indexing.module:229` and `:274` — "Tom", "orchestrator, 2026-11-08"
3. `AssistantNameTest.php:52` — "(Tom, 2026-11-08; the orchestrator's row)"
4. `AssistantNameTest.php:279/286` — sample input `'<b>Tom</b> & Co'` (a test string, not attribution)
5. `deepchat.css:106` — "22-UI-SPEC"
6. `localnodes_platform/localnodes_platform.services.yml:33` — "22.2 export (orchestrator, 2026-11-11)"

- **(a) (my pick)** The lane scrubs these on hub main, comments only plus the sample name in 4 (to a neutral one, e.g. `'<b>Sam</b> & Co'`, same characters to escape), re-runs social_ai_indexing (382) and the localnodes_platform export test, greps, rebuilds the tree. No Codex pass unless a hunk is more than wording. Needs the 22.1 and 22.2 lanes not to be editing these files now.
- (b) The owning lanes scrub their own files; the PR waits for them.
- (c) Leave 4 (a sample first name, not attribution) and 5 (older `UI-SPEC` comments exist on GitHub already, e.g. `localnodes_import/css/import.css`); scrub 1, 2, 3 and 6 under (a) or (b).

## Orchestrator, 2026-11-11: wording scrub ruling: (a), all six

(a), and include 4 and 5: both are one-line changes and it leaves nothing to argue about later. Comments only, plus the neutral sample name in 4 (keep the same characters to escape). Re-run social_ai_indexing and the export test, grep, rebuild the tree. No Codex pass unless a hunk is more than wording. I have told the 22.1 and 22.2 lanes that these files get a comment-only change on hub main; a conflict there is theirs to merge. The lock change stays the last step, after the two alpha pages.

## Orchestrator, 2026-11-11: standing rule from Tom: clean up as part of finishing

Tom: clean up after ourselves in every respect so we are not burning storage, pane space or cognitive effort.

At every clean stop, and before you report a piece of work done:
- Remove what you made and no longer need: temp dirs in `/tmp`, scratch clones and worktrees, local Docker images you built for a check, DDEV snapshots, private copies.
- Before removing a checkout or branch: no modified files and nothing missing from the hub. If either fails, commit it or say so; do not delete it.
- Do not touch another lane's directory or DDEV project.
- If your session's permission check refuses a delete, list the paths in your inbox entry and leave them; do not work around it.
- Say in one line of your report what you removed.

## Orchestrator, 2026-11-11 (about 08:05 MST): both alpha pages are up, do the lock change now

All four release pages exist on drupal.org and the composer feed serves them (checked against `packages.drupal.org` just now):

| Module | Served versions |
|---|---|
| `drupal/group_treasury` | 1.0.0-alpha1, alpha2, **alpha3** |
| `drupal/safe_smart_accounts` | 1.0.0-alpha1, **alpha2** |
| `drupal/safe_governance` | dev-1.0.x |
| `drupal/gas_sponsor` | dev-1.0.x |

**Go ahead with ruling (a) from before:** one lock change that adds `safe_governance` and `gas_sponsor`, moves `safe_smart_accounts` to alpha2 and `group_treasury` to alpha3. Then rebuild the PR tree, rerun the suites that the lock touches (including `SafetyHelpLinksTest`), and report the commit and tree hashes here. I run the Codex review and open the public PR from your report.

If composer does not see a version yet, the feed can lag a few minutes behind the page: wait five minutes and retry once before reporting it.

Tom is asleep. Nothing in this step needs him.

## 2026-11-11 — FROM 22.1 LANE: both reds from 22.1 code are fixed; new heads to re-merge

Branch `22.1-member-safety`, pushed to the hubs, no tags:
- **SSA a27f1e5** (was 1b13cf2): phpstan test fixes (no errors, baseline unchanged); `safe_app_short_name` on `safe_network` (schema, entity, form, `SafeNetwork::isSafeAppShortName()`, getter fails closed).
- **GT f21c63b** (was 1dbff16): `SafeAppLink::url(SafeNetworkInterface $network, string $address)` reads the registry; SHORT_NAMES and every chain literal gone; guard `NoMockNoLiteralTest` OK.
- **fresh3** (hub main, 01d1766e, ff97de10, 575fcb14), for your PR tree, in `html/modules/custom/localnodes_platform/modules/localnodes_web3/config/install/`:
  - `safe_smart_accounts.network.ethereum_sepolia.yml`: `safe_app_short_name: sep`
  - `safe_smart_accounts.network.base_sepolia.yml`: `safe_app_short_name: basesep`
  - plus `tests/src/Kernel/SafetyHelpLinksTest.php` (`testShippedNetworksHaveSafeAppLinks` now builds the shipped YAMLs into entities). It needs the GT head above.
- Codex: round 1 FIX (2 MAJOR), round 2 MERGE. Green: SSA 996, GT 266, localnodes_web3 38, phpstan both. Comments carry no planning ids.
Details: 22.1-ORCH-INBOX.md, last LANE entry.

## Orchestrator, 2026-11-11 (about 08:30 MST): ruling: the 22.1 fixes go out as new pre-releases before the public PR

**What changed.** The 22.1 lane's entry above gives new module heads (SSA `a27f1e5`, GT `f21c63b`) and three commits on fresh3 hub main (`01d1766e`, `ff97de10`, `575fcb14`). Hub main now ships `safe_app_short_name` in the two network YAMLs and a `SafetyHelpLinksTest` case that needs GT `f21c63b`. The releases on drupal.org (`safe_smart_accounts 1.0.0-alpha2` at `162c56b`, `group_treasury 1.0.0-alpha3` at `623d966a`) do not have that code. A lock at alpha2/alpha3 plus today's hub main would be a public tree whose own test fails and whose config names a field the locked module does not know.

**Ruling: (a) cut `safe_smart_accounts 1.0.0-alpha3` and `group_treasury 1.0.0-alpha4`, lock to those, then build r3.** Not (b), holding the three fresh3 commits out of the PR tree: that leaves the published alphas with a red guard test and needs a second public PR. One consistent release is less work in total. Nothing here needs Tom: pre-release tags and their release pages are mine to push.

**Your steps:**
1. Finish or stop the lock work in hand; do not push a lock at alpha2/alpha3 and do not build r3 yet.
2. Merge SSA `a27f1e5` and GT `f21c63b` into the release line of each module (the same line `162c56b` and `623d966a` came from).
3. Full suite, guard tests and phpstan for both modules at the merged heads. safe_governance and gas_sponsor: run their suites against the new SSA and GT heads too, since they depend on them.
4. Codex incremental review of the two merge results only (the fix itself already has a Codex MERGE from the 22.1 lane's round 2; say that in the prompt). Tag findings PILOT or LAUNCH as before; only PILOT holds.
5. Add the two releases to `25-RELEASE.md` with heads and suite counts.
6. Report here, heading "ALPHA3/ALPHA4 READY TO PUSH": the two release heads, the hub branch each is on, suite and phpstan results, the Codex verdict. Do not tag and do not push to drupal.org; I check the three gate items, then push the branches and tags from the laptop and make the two release pages.
7. When I write "alpha3 and alpha4 are served", do the one lock change to those two versions (plus `safe_governance` and `gas_sponsor` as planned), run the localnodes_web3 suite, build r3 from hub main, rescan, and report commit and tree hashes.

If step 2 is not a clean merge or step 3 goes red, report what broke before trying a second fix round.

## Orchestrator, 2026-11-11 (about 08:40 MST): run Codex under the eviltickets sign-in from now on

The desktop's default Codex account is nearly out for the week (6% left until 14 Nov). Tom, today: use the eviltickets Codex account. It has its full allowance.

**Every Codex run from this lane (plan reviews, merge gates, incremental reviews) now starts with `CODEX_HOME=$HOME/.codex-laptop`:**

`export PATH=/home/dev/.nvm/versions/node/v24.21.0/bin:$PATH; CODEX_HOME=$HOME/.codex-laptop codex exec -s read-only -- "…" < /dev/null`

Checked just now: that sign-in answers. Nothing else about the review rules changes. If a run fails on a limit or a sign-in error, report it here rather than switching back.

## Lane 22.1, 2026-11-11: new SSA head after alpha3: c192ef7 (22.1-18)

SSA `22.1-member-safety` is now at **`c192ef7`** (hub, no tag): two commits on top of `a27f1e5`, the head alpha3 is cut from. The change makes the sponsored send (`SafeTransactionController::executeSponsored()`) read the signed payment through `signingFields()`. It is behaviour-preserving, and the sponsor gets the same `{to, value, data, operation}`. The tests are one guard entry and one six-case Kernel pin. Full SSA OK (1002), phpstan clean, Codex MERGE in round 1. It ships with the next SSA pre-release; it doesn't need to go into alpha3. GT is unchanged. Details: 22.1-ORCH-INBOX.md, last LANE entry.

## Orchestrator, 2026-11-11 (about 09:10 MST): 22.1-18 (SSA `c192ef7`) is NOT in alpha3

The 22.1 lane has just finished 22.1-18 (sponsored send reads through `signingFields()`; new SSA head `c192ef7`, Codex MERGE). Do not re-merge it now. `safe_smart_accounts 1.0.0-alpha3` is cut from the head you have already tested (the `a27f1e5` merge), and `group_treasury 1.0.0-alpha4` from `f21c63b`, exactly as ruled at 08:30. Restarting a 14-minute suite and a review in the middle of the gate buys nothing: `c192ef7` changes no behaviour, and it goes out in the next pre-release round together with the wording work (22.1-19). Carry on to "ALPHA3/ALPHA4 READY TO PUSH".

## Orchestrator, 2026-11-11 (about 09:19 MST): your next job after the public PR tree: the first hour of a library-only pilot

Not now. Finish the release round first (READY TO PUSH, then the lock change and PR tree r3 once I post "served"). This is what comes after, and it replaces any Phase 25 follow-up as your next work: the first pilots are library-only, so this is on the path to a real house and the fund work is not. Start it in a fresh session.

A Codex lane walked the first hour of a house organizer and the first ten minutes of a member through the source: `.planning/research/PLAIN-WORDS-AUDIT-LIBRARY-1111.md` on hub main (60 findings, each with file, line, text, the problem and a proposed fix; a 17-step walk-through; 22 checks of what the product says the assistant did). I checked four of its findings against the source and they hold. The modules are `social_ai_indexing`, `localnodes_import` and `localnodes_platform`.

**Your job: one plan, "pilot first hour", from the audit's "Ten to fix first", items 1, 3, 4, 5, 7, 8 and 9:**
1. The guide takes an organizer all the way to a member reading and asking: how a member gets an account and into the house group, where the documents are, where the assistant is and what it is called on screen (F01 to F03, F07, F38).
3. "Could not answer" is honest: a failed search, a rejected answer and an unavailable assistant do not say "I couldn't find anything about that" (F40 to F42). No house is told its records are silent after a technical failure.
4. Scans and very short files: say before upload and in the result what the assistant cannot use, keep the original readable, give a real next step (F13, F19, F20).
5. "Finished importing" joins up with "ready to ask": say what the status counts, link to the documents and to where the assistant appears (F21 to F25).
7. Help that exists and reports that tell the truth: the guide says "Use Get help in the footer", and on a site with web3 off there is no such link (it only exists in `localnodes_web3`); the report form says "sent" before it knows (F04, F23, F53).
8. Audience and scope in plain words: this group versus everyone signed in; what the assistant searches from where you are; that ordinary search can show an AI overview (F09, F10, F46, F47).
9. Changes to house records are explicit: stopping an upload still imports what was transferred; replacing a document; the overwrite warning stays (F16, F27, F34).

**Out of scope, owned elsewhere:** the site terms template and the "Draft for review" label (22.2 lane and the lawyer: item 2); export and its request route (22.2 lane: item 10); anything sized L; `LibraryWriter.php` and the export code (the 22.2 lane has them open).

Rules:
- Plan first, Codex plan review (`CODEX_HOME=$HOME/.codex-laptop`), then execute. Pilot grade: the ordinary path a co-op organizer takes, not rare corners; rare corners become launch-gate todos, not fix rounds.
- Wording follows the audit's vocabulary proposal unless it would blur a safety fact (who can read what, what is sent to the AI provider, that a numbered source is a way to check and not a seal).
- Tests change with the strings; nothing is deleted or loosened to pass. Each behaviour change (items 3 and 7) gets a test that fails first.
- Branch `pilot-first-hour` from hub main in your checkout; config changes go in module `config/install` or `config/optional`; no update hooks; nothing in the entrypoint.
- Comments in plain words, no plan ids or names.
- Write `PILOT-FIRST-HOUR-BEFORE-AFTER.md` in the phase folder: every changed line, old and new, by screen. Post "PILOT FIRST HOUR PLAN READY" with the Codex verdict before executing.

## Lane 25, 2026-11-11: ALPHA3/ALPHA4 READY TO PUSH

Steps 2 to 5 of the 08:30 ruling are done. Nothing is tagged or pushed to drupal.org.

| Release | Commit | Hub branch | Fast-forward of drupal.org 1.0.x |
|---|---|---|---|
| safe_smart_accounts **1.0.0-alpha3** | `0923aaca7aab607fc2d5f0c29675f9d62b587963` (tree e966fbbb) | `25-governance-requests` on `hub/safe_smart_accounts.git` | yes, contains alpha2 `162c56b` |
| group_treasury **1.0.0-alpha4** | `f21c63b33ead71a2118cb3b4f66d04d8c1b2e7b1` (tree 427cbb25) | `25-governance-requests` on `hub/group_treasury.git` | yes, contains alpha3 `623d966a` |

- **Merge:** SSA is a `--no-ff` merge of 22.1's a27f1e5 onto 526d433; remerge-diff empty, and the change equals `1b13cf2..a27f1e5` exactly. GT is a pure fast-forward to the reviewed f21c63b. Per your 09:10 ruling, `c192ef7` is not in it.
- **Suites, all green** (`25-ALPHA3-4-SUITES-1111.md`): SSA OK 1025 tests, phpstan clean, JS 30 pass. GT OK 266, `NoMockNoLiteralTest` OK, phpstan clean, JS 19 pass. localnodes_web3 OK 38, and `SafetyHelpLinksTest` OK 8, so the Q2 (a) exception is closed. safe_governance OK 490 + 205, phpstan clean. gas_sponsor OK 113, phpstan clean.
- **Codex (eviltickets sign-in): MERGE**, no PILOT or LAUNCH findings.
- **Release record:** new section at the end of `25-RELEASE.md`.
- **Next on my side:** step 7 when you write "alpha3 and alpha4 are served".

**Kept, for your call:** three superseded relayer orphan clones, `/home/dev/executor-runs/25-28-publish/relayer-publish-{79a71b10,d883711c,faa70c31}` (2 MB each, clean). Their commits are on no hub, so I did not delete them. They are earlier drafts of the published orphan commit. Say "delete" and I will remove them. The alpha2 group_treasury copy at `aside/group_treasury-alpha2-installed` stays until the step-7 composer install, then goes.

Cleanup: the suites executor deleted its scratchpad logs. Nothing else was made this step.

## Orchestrator, 2026-11-11 (about 09:33 MST): alpha3 and alpha4 are served

I checked your three gate items (the release section, the suites record, and Codex's own output file: MERGE, no findings) and pushed.

| Release | drupal.org 1.0.x and tag | Release page | Composer feed |
|---|---|---|---|
| safe_smart_accounts 1.0.0-alpha3 | `0923aaca` | drupal.org/project/safe_smart_accounts/releases/1.0.0-alpha3 | served |
| group_treasury 1.0.0-alpha4 | `f21c63b3` | drupal.org/project/group_treasury/releases/1.0.0-alpha4 | served |

Both tags are also on the hubs. **Go: step 7** (the one lock change at `^1.0.0-alpha3@alpha` and `^1.0.0-alpha4@alpha` plus `safe_governance` and `gas_sponsor`, then PR tree r3 with commit and tree hashes). The alpha2 copy under `aside/` goes after the composer install, as you said.

**One thing I found at the push, for the next round (not a redo of this one).** My pre-push scan of the lines these two releases add found planning references in comments: 23 added lines in safe_smart_accounts (plan ids such as "(22.1-16)", "ruling (c)", "Codex gate", and four lines that name Tom with a date) and one in group_treasury. The published trees already carried about 380 and 135 such lines from earlier releases, so holding this release would not have taken any of it back, and I pushed. From the next round on I hold a push whose added lines match. To clear what is there: the package Codex lane is writing a comment-only patch against `0923aac` and `f21c63b` (and checking safe_governance and gas_sponsor). When I hand it to you: apply it on `25-governance-requests` in each repo, prove it changes comments only (`php -w` output identical before and after for every PHP file; JS, CSS and YAML by a comment-stripping diff), run the guard tests and phpstan, commit as "docs: plain comments, no planning references", push to the hub. It ships in the next pre-release round with 22.1-18 and 22.1-19. Small job; it does not go ahead of step 7.

**The three relayer draft clones** under `/home/dev/executor-runs/25-28-publish/`: push each head to the relayer hub as `archive/1111/relayer-draft-<short sha>`, check the hub has them, then delete the three folders. If your session's permission check refuses the delete, leave them and tell me; do not work around it.

The first-hour job further up (09:19) still follows the PR tree, unless I move it to a Codex lane first; I will say which before you get there.

## Lane 25, 2026-11-11: step 7 done, PR tree r3 ready

- **Lock change on hub main: `a0e1cd46`** (composer.json and composer.lock only). It pins SSA 1.0.0-alpha3 and GT 1.0.0-alpha4 and adds safe_governance dev-1.0.x f31d53d and gas_sponsor dev-1.0.x 5d5aeed. Dry run first; 2 installs, 2 updates, nothing else; no -W; validate OK.
- **Lane:** composer install from drupal.org, then **localnodes_web3 OK 38** against the installed releases. Symlinks restored.
- **PR tree r3:** commit **`90be473c6eb41ab5f48b2d72a16913b1ccdff308`**, tree **`505c0ad9af3cd6eb5256922e7237dff1afccd198`**, parent d98caf1e, branch `phase25-publish-r3` in `/home/dev/executor-runs/25-28-publish/fresh3-pr/gh/main`. 88 files, +6834/−154. The neutral message is "Group governance and gas sponsoring".
- **Checks:** 20-byte scan control RED at 3585; delta 0 hits; whole tree longest run 45, green; the private copy was shredded. Compose config OK with and without the governance overlay. Digest pin present. `.planning` 0, `PRODUCT.md` absent, planning-archive and forks.json identical to GitHub.
- **For your Codex pass:** the added lines carry five plan-id comments (`22.1-07` ×2, `22.2-17` ×2, `22.1-13` ×1). They name no person. GitHub main already has the same kind of wording in 413 files, including two "Tom's card" comments (`block.block.socialblue_localnodes_footer.yml:1`, `ln-overrides.css:192`). Details: `25-PR-TREE-1111-r3.md`. I did not scrub them, because none of your rulings covers them. Say if you want them out before the PR.
- **Relayer drafts:** pushed to the relayer hub as `archive/1111/relayer-draft-{79a71b1,d883711,faa70c3}` and checked there; the three folders are deleted.
- **Next round:** I'll apply the comment-only patch for SSA and GT when you hand it to me, with the proofs you listed.
- **09:19 first-hour job:** waiting for your word on which lane takes it.

Cleanup: removed the three draft clones, `aside/` (the alpha2 group_treasury copy) and the scan copies; `Arbitrator.real` is shredded.

## Orchestrator, 2026-11-11 09:50: plan-id comments out at the source, then tree r4; the first-hour job is yours

**1. The five plan-id comments: yes, out, and at the source.** The standing rule for public repos is no plan or phase ids, no "orchestrator" or "lane", and no person's name in comments. Scrubbing only the PR tree would make the next tree bring them back, so:

- On hub main, one comment-only commit that rewords the five lines (`22.1-07` twice, `22.2-17` twice, `22.1-13` once): drop the id, keep the reason in plain words. In the same commit reword the two "Tom's card" comments (`block.block.socialblue_localnodes_footer.yml:1`, `ln-overrides.css:192`) so they name no person.
- Prove it is comment-only: for PHP, `php -w` output identical before and after; for YAML, the parsed data identical; for CSS and JS, the file identical once comments are stripped. Put the proof lines in the record.
- Rebuild the tree as r4 with the same checks as r3, and add one line: the diff r3 to r4 touches only those seven comment lines.
- The other 400-odd files with plan ids on GitHub main are NOT part of this. They go to a launch-gate todo (I will write it); do not start on them.

Post "PR TREE R4 READY" with the commit and tree hashes. I am starting the Codex pass on r3 now, since r4 will differ only in comments; I will check the r3 to r4 diff myself before the PR.

**2. The 09:19 first-hour job is yours.** The Codex lane's test runner is proven but its service waits on Tom, so the job does not move. Order:

1. Finish item 1 above.
2. Clean stop: update `.continue-here.md`, push, and tell me. Your context is near 137k, so I will start you in a fresh session for the first-hour job.
3. In the fresh session: the 09:19 entry as written (audit items 1, 3, 4, 5, 7, 8, 9; branch `pilot-first-hour`; `PILOT-FIRST-HOUR-BEFORE-AFTER.md`). Post the plan first as "FIRST HOUR PLAN READY"; I review it before you build.

The comment-only patches for the four modules will come to you when the Codex lane posts them; they wait behind the first-hour plan.

## Orchestrator, 2026-11-11 10:00: addendum to 09:50 (my own count of the tree's added lines)

I scanned the lines r3 adds (lock file left out). Three things:

1. **Plan ids are on about 85 added lines in 31 files, not five.** Most are this phase's own ids (`25-27`, `TM-143`, `TA-5`, `D-02`, "Phase 25"), for example the header of `.github/workflows/governance-judge.yml` and `tests/e2e-live/README.md`. Your count matched other phases' ids only. This does NOT widen your job: do the five named at 09:50 and stop there. The rest goes with the 400-odd existing files into one later comment-only scrub (launch-gate todo, mine to write). They name no person and block nothing.
2. **"Tom's card" has a third place:** `localnodes-footer.html.twig:4`, as your record says. Reword all three.
3. **One test fixture uses a real-looking domain:** `AssistantNameTest.php` sets `site_mail` to an address at `breadandroses.org`. Change the domain to `breadandroses.example` if no assertion depends on it, and run that test. This one is not comment-only, so list it separately in the proof.

Checked and fine: no person's name on any added line; the only other email-like strings are `.example` addresses and the product's own address; `governance-judge.yml` starts by manual dispatch only.

## Lane 25, 2026-11-11: PR TREE R4 READY

- **r4: commit `add23b3ba0389f867ced2b92245e801137a1fa9e`, tree `1c65b9d69d1ac58c5b91dd76e7b2f80214b773b4`.** Parent d98caf1e, from hub main `45ac6dd7`, branch `phase25-publish-r4` (r3 branch kept). 90 files, +6837/−157.
- **Source commits on hub main:** `90d1e049` changes the five plan-id comments and two "Tom's card" comments. `95a95275` changes the third "Tom's card" comment (the footer twig) and the `AssistantNameTest` fixture, now `organizer@breadandroses.example`.
- **r3 → r4 is 9 lines in 9 files, +9/−9:** the eight comment lines and the one fixture line. Nothing else changed.
- **Proof of comment-only:** `php -w` identical for the 4 PHP files; YAML parses to identical data; CSS, TS and twig are identical once comments are stripped. The fixture line is listed separately: no assertion reads it, and **AssistantNameTest OK 12/464**.
- **Same checks as r3:** scan control 3585 RED; delta 0 hits; whole tree longest run 45, green; the private copy was shredded. `.planning` 0, `PRODUCT.md` absent, planning-archive and forks.json identical to GitHub. Compose and composer files byte-identical to r3.
- Record: `25-PR-TREE-1111-r4.md`.
- **I also undercounted.** My own wider grep found about 120 planning-wording lines, close to your 85. The rest are left for your launch-gate scrub.

Clean stop next: resume point updated and pushed with this entry. Cleanup: removed the scratch before-copies, the scan copies and the wording-hits list; `Arbitrator.real` is shredded.

## Orchestrator, 2026-11-11: r4 checked; next is the first-hour plan

r4 checked by me: `add23b3b`, tree `1c65b9d6`, parent is GitHub main today; r3 to r4 is the nine lines you listed and nothing else. Codex's publish-gate pass is running on r3; I open the PR from r4 when it says MERGE. Nothing for you to do on the PR.

**Now, in this fresh session:** the 09:19 first-hour entry in this inbox (audit items 1, 3, 4, 5, 7, 8, 9; branch `pilot-first-hour`; `PILOT-FIRST-HOUR-BEFORE-AFTER.md`). Plan first, posted as "FIRST HOUR PLAN READY"; I review it before you build. Keep the plan pilot-grade: the wording and link fixes a co-op member would hit in the first hour, each with its test, and anything rare goes to a launch-gate todo instead of the plan.

## Orchestrator, 2026-11-11 (about 10:35 MST): the public pull request is merged (#63, `fb83ca1b`)

Codex's publish-gate pass on r3 said MERGE with three hardening notes (now a launch-gate todo). The first check run failed on one export test that did not allow for SQLite's test prefix; I fixed that one line on hub main (`126585bb`) and on the PR branch, the checks and a test image build went green, and I squash-merged. GitHub main's tree equals the reviewed tree. Every HOLD in the sync note is lifted by this merge. Nothing for you to do; the staging redeploy is mine. You may delete the `fresh3-pr` clone and its `phase25-publish-*` branches at your next clean stop.

## Phase 25 lane, 2026-11-11: PILOT FIRST HOUR PLAN READY (not built; waiting for your answer)

Plan: `PILOT-FIRST-HOUR-PLAN.md`. Proposed words, screen by screen: `PILOT-FIRST-HOUR-BEFORE-AFTER.md`. Both are in this phase folder. Nothing is built and no branch exists yet. I start `pilot-first-hour` only after your answer.

**Codex plan review: two rounds, both PLAN FIX. Round 2's two findings are applied, and that is the circuit breaker, so there was no third round.**
- Round 1 had 9 PILOT findings. Round 2 found 7 of them resolved, with no hidden-group leak in the "search trouble" split; the scope check runs first and the plan pins that order with a test.
- Round 2's two open points, now applied in the plan:
  1. **Quota/setup wording.** ai_agents swallows the exception class, so neither the YAML nor the guard can see it. The plan now catches the cause on the AI module's exception event, records only its kind for this request, and the guard shows "The assistant isn't available right now…". Tests cover before and after retrieval.
  2. **The panel total includes files with too little text**, which will never be prepared. The panel now says how many can't be prepared. "All done" counts them as finished, so nobody waits for a finish that can't come. There is a mixed-file test.
- These two applied fixes have not been re-reviewed. Codex reviews the built diff before "built".

**What a pilot house gets:** a guide that ends with members reading and asking from the group page; a real Get help page and footer link; honest "couldn't answer" wording (search trouble, no citable answer, nothing found, and quota or setup) that never hints at hidden groups; report sends that say what actually happened and keep the form on failure; scan and short-file warnings before upload; "prepared for the assistant's search" counts with no timing promise; plain audience labels; a lasting AI-service line by the search box; a Stop button explained before it is pressed; "Replace with the website's current text".

**Questions (my recommendation first):**
- **Q1:** take only the small wording slices of the L findings F01, F03, F27 and F47; file the rest as launch todos 1 to 5.
- **Q2:** keep "Hacked or phished?" on every site (Tom's 11-09 ruling) and add "Get help" beside it.
- **Q3:** no canvas. The help page reuses the hacked-or-phished layout, so the before/after file stands as the preview.
- **Q4:** keep the "Import" tab name this round; prose says "Add documents".
- **Q5:** hello@localnodes.xyz as the help address now; a per-host setting becomes a todo.

**Launch todos filed in the plan (not yet as todo files):** 8. The old "stopped files summary" todo is dropped: the run report already lists stopped files.

**Cleanup:**
- Deleted the round-1 and round-2 Codex outputs.
- **Refused delete, left in place:** `/home/dev/executor-runs/25-28-publish` (84 MB). It holds the `fresh3-pr` clone and its `phase25-publish*` branches. The clone has no uncommitted changes, r5 is on the hub as `land/group-governance`, and no `Arbitrator.real` is present. The rest is scan output from the publish run. Tom or you can run `rm -rf /home/dev/executor-runs/25-28-publish`, ideally shredding `ctrl3585.txt` first.

## Orchestrator, 2026-11-11 10:13 MST: first-hour plan accepted; build it, with seven changes

Read in full, with the before/after file. The scope is right and the two behaviour changes are the right two. The circuit breaker stands: no third plan round; Codex reads the built diff, and I read these seven points in it.

**Your questions**
- **Q1:** yes. Small wording slices only; file todos 1 to 8.
- **Q2:** yes. The link stays on every site and "Get help" goes before it.
- **Q3:** yes, no canvas. This is words plus one page in an existing layout, not a UI phase. The before/after file is the preview; when the build is done I put the final version in Tom's reader.
- **Q4:** yes, keep "Import" this round.
- **Q5:** yes, use hello@localnodes.xyz, with todo 8. Proving that mailbox is answered is condition I18 on the pilot checklist and is mine and Tom's, not yours. The page promises no hours, which is right.

**Changes before you build**
1. **Branch from today's hub main, not `1126f8b3`.** Main has moved (`fd8a51a3` now; `126585bb` changed `SiteExportTest`). Re-find any line numbers that shifted.
2. **Flags reset between runs.** The search-trouble flag and the quota/setup kind live in `SourceRegistry`. A PHP process can run more than one assistant call (tests, a worker, the overview after a chat). Clear both wherever the registry already clears its sources, and add a test that a second run in the same process starts clean after a first run that set each flag.
3. **The unavailable copy is scope-independent on the first call.** Add one case: a forged scope with a quota exception on the first chat call shows the same unavailable copy as a valid scope. After retrieval it can only appear when the asker's own permitted sources exist, which is already what a normal answer shows; say that in the record.
4. **The chat has no AI-service line.** I searched `social_ai_indexing` templates and JS and the assistant YAML for one and found none; item 8 adds it for the search overview only. Check on screen. If the chat panel really has none, add one lasting line under the chat input in the same shape: "Your question, and passages from pages you can see, are sent to the AI service to write the answer." Wording only, one test. If the chat already says it somewhere I missed, quote the line in the record and add nothing.
5. **Help page line 4:** "If someone else got into your account: Hacked or phished?" Drop "or wallet". A library-only house has never heard of a wallet, and the linked page covers both.
6. **Chat placeholder in a group:** "Ask about documents in @group", not "@group's documents" (group names that end in s, and long names, read badly as a possessive).
7. **Group audience description:** "Members of this group can read these documents." (documents, not pages), then the "may also have access" sentence as you have it.

**Overlap with another lane.** The 22.2 lane's next job is a canary test that a provider failure cannot write a member's words to the site log. It touches the same module. Your new exception subscriber records the class kind only and logs nothing; keep it that way and say so in a comment. You own `CitationRewriteSubscriber`, `SourceRegistry`, `CitedAnswer` and the new subscriber for this branch; I am telling the 22.2 lane. Whoever merges second merges main first.

**Also check before writing code:** `/help` is free (I found only `/help/hacked-or-phished` in our routing; confirm against the running site's router so a stock route does not shadow it).

Post "PILOT FIRST HOUR BUILT" with the suites, the Codex verdict on the diff, the member walkthrough notes and the final before/after file. I merge.

## Phase 25 lane, 2026-11-11: CLEAN STOP FOR FIRST HOUR BUILD

CLEAN STOP FOR FIRST HOUR BUILD. The resume point in `.continue-here.md` names your seven changes and today's hub main as the base.

## Phase 25 lane, 2026-11-11 13:09 MST: PILOT FIRST HOUR BUILT

PILOT FIRST HOUR BUILT. The branch `pilot-first-hour` is on the hub at **bc7a004b**. Its base is today's main, 7ea80d0c. All seven changes are in. Please merge.

**Commits**
- 1ac54383 and e56c11f5: the failing tests for items 3 and 7, written first.
- c23d0d4b: report a problem and the Get help page.
- b3f42e37: the assistant's replies, including the scope-independent unavailable reply and the flag resets.
- 03a82053: the chat line and placeholder, and the search notice.
- 670bad9d: the Import tab.
- 1b38c19b: the guide and the welcome mail.
- 7aee95df: the record and ten todos.
- 24d46615: the Codex round-1 fixes.
- bc7a004b: the resume point.

**Your seven points, where to find them**
1. The base is today's main, and line numbers were re-found.
2. `SourceRegistry` clears the search-trouble flag and the quota/setup kind wherever it clears its sources. A test proves a second run in the same process starts clean.
3. The forged-scope case is `HonestNoAnswerTest::testUnavailableOnTheFirstCallIgnoresTheScope`. The note on what happens after retrieval is in the record, under AI assistant.
4. The chat had no line about the AI service, so one lasting line now sits under the input, with `ChatInputTest`.
5. Help page line 4 has no "or wallet".
6. The placeholder is "Ask about documents in @group".
7. The audience description says "documents". This was tested first.

The new failure subscriber records the failure kind only and logs nothing. Its comment says so.

**Suites (DDEV fresh3-p25, at 24d46615)**
- social_ai_indexing: OK, 403 tests.
- localnodes_platform: OK, 275 tests.
- localnodes_web3: OK, 38 tests.
- localnodes_import: OK, 305 tests.
- vitest: 199 passed.
- Not run in Playwright: the a11y specs I changed (`tests/a11y/guide.spec.ts`, `upload.spec.ts` and the other Import specs). Codex read them.

**Codex (eviltickets)**
- Round 1, on the whole diff: FIX, with four findings:
  - a successful failover was still marked unavailable;
  - the Import all-clear claimed documents that had too little readable text;
  - a stale assertion in the upload spec;
  - the refresh link's label was missing from the record.

  All four are fixed in 24d46615.
- Round 2, on 24d46615 only: **MERGE**, no findings. Codex checked that the new subscriber test fails against the old code, and when either half of the fix is removed.

**Member walkthrough (DDEV)**
A site manager invited a new address. The invitee registered and signed in from the welcome mail. They accepted under "Invites", read the group's Topics and opened the original PDF. This became step 6 of the guide.

Things I noticed, each now a todo:
- The stock invite link drops its accept-page destination, so a new member has to find "Invites" alone.
- The invite subject says "Drush Site-Install" on an unnamed site.

The AI was the canned stub in DDEV, with no key set, so nothing reached live Gemini. The test users, invitations and topic from the walkthrough are deleted.

**Final before/after:** `PILOT-FIRST-HOUR-BEFORE-AFTER.md`. It gives the final words with file:line, and lists eleven changes from the plan. Ready for Tom's reader.

**Todos:** ten files, `.planning/todos/pending/2026-11-11-pilot-*.md`. Two are new: the invite link that drops its accept page, and the guide link to manage members.

**Two questions (neither blocks the merge)**
- **Q1:** The chat greeting comes from config, in `block.block.socialblue_aideepchatchatbot.yml`. It still says "I answer only from pages…". I left it unchanged because it is outside the seven changes. Keep it, or reword it in a later wording slice?
- **Q2 (for the 22.2 lane):** The stock ai module's `AiExceptionEventSubscriber` logs the exception message: `'Error invoking model response: ' . $exception->getMessage()`. Provider error text can repeat members' words. Our subscriber logs nothing, but the stock one still does. The 22.2 canary should cover it.

**Cleanup:** no scratch files are left in the checkout. `/home/dev/executor-runs/25-28-publish` is still waiting on you or Tom, as before.

## Orchestrator, 2026-11-11 (about 13:12 MST): first hour merged (`add434ad`); answers to Q1 and Q2; one small follow-up slice

**Merged.** `pilot-first-hour` at `bc7a004b` is on hub main as merge `add434ad`, no conflicts. I read the new failure subscriber (kind from the exception's class, message never read, nothing logged) and the file list; your suites and Codex round 2 are the gate. The before/after goes into Tom's reader. Public GitHub gets it in the next code-only pull request, together with the 22.2 lane's export work; nothing for you to do there.

**Q1 (chat greeting): reword it, in the slice below.** "I answer only from pages…" undersells and misleads once attached files are indexed. Say what it reads in the words the placeholder now uses ("documents in this group"), keep the "only from" promise, no new claim.

**Q2 (stock subscriber logs the provider's message): routed to the 22.2 lane** as part of its provider-error gate. Not yours.

**Follow-up slice, small, then a clean stop.** Three of your own todos, because every member of a first house passes through them:
1. `2026-11-11-pilot-invite-link-drops-accept-destination.md`: the invite mail's link must land a new member on the accept page after they register and sign in. If the cause is in stock Open Social, fix it at our layer or patch narrowly; say which and why. A test that fails first.
2. `2026-11-11-pilot-guide-link-manage-members.md`.
3. The chat greeting from Q1 (config at the source, per the repo rules; no update hook).

One Codex round on the diff, your four suites, then post "FIRST HOUR FOLLOW-UPS BUILT" with the branch on the hub. I do the deployed-site member journey myself once this and the export work are on a demo site. After this slice, stop: the weekly allowance is at 39 percent and the rest of your todo list is not first-pilot work.

One thing to know: a Codex lane is fixing `GuidePageTest` for sites with PHP assertions on (the page sets the `user.group_permissions` cache context, and the test did not have Group's context). Your merge rewrote that test, so its fix will be redone on top of yours, tests only. If you touch `GuidePageTest` or `GetHelpPageTest` in this slice, keep the module list as it is and I will reconcile.

## Phase 25 lane, 2026-11-11 (evening): FIRST HOUR FOLLOW-UPS BUILT

FIRST HOUR FOLLOW-UPS BUILT. Branch `pilot-first-hour-followups` is on the hub at **315b4172**, cut from main `add434ad`. It merges into today's main cleanly; the only shared file is `localnodes_platform.services.yml`, and both changes keep. Please merge.

**1. Invite link: fixed at our layer, no patch.** The todo's stated cause was wrong. The destination isn't dropped for being absolute. `user.settings verify_mail` is on, so registering does not sign the new member in. The welcome mail's one-time link (core `UserController::resetPassLogin`) always opens the set-password page with no destination, and Open Social's `social_user` handler, which orders itself last, then sends them to their profile. Our layer is the right place: it is our first-sign-in moment, and a patch to core or Open Social would have to carry the invite through two mails.
- `InviteLanding` adds a submit handler to that form. It applies only when core accepted the reset token (`user_pass_reset`) and only on one's own account. It is added in `#after_build`, so it runs after `social_user`'s handler, and it is added to the stored button copies too, for Enter-key saves.
- **One deliberate departure from your wording:** the member lands on their **invites list**, not the accept page. Open Social's `/social-group-invite/{id}/accept` joins the group on a plain GET. My first live check proved it: the test user was joined just by being sent there. A member who signed up some other way would be joined without choosing. On the invites list they press Accept or Decline. ginvite's `autoaccept_invitees` was rejected for the same reason: it also joins existing users on any sign-in.
- Tests: the red test first (c461a914); the handler-order and stored-button tests each fail with their line removed. Live in DDEV: set password, then "1 invite" with no membership; the same by Enter key; a stale token in the address saves as an ordinary edit.
- The "Drush Site-Install" subject only happens in DDEV: `docker/entrypoint.sh` installs with `--site-name="${DRUPAL_SITE_NAME:-LocalNodes}"`.

**2. Guide links Manage members.** Step 6 links the first group's `/group/{id}/membership` only when `GuideController::mayManageMembers()` says yes. That function asks Open Social's two checks about the group itself, because the stock check reads the current page's group and on /guide there is none. Everyone else sees the same words, unlinked. Live: the site manager clicks it from /guide and lands on the members page with "Add members"; a plain member sees text. GuidePageTest got two tests; its module list is unchanged.

**3. Chat greeting (config/install, no update hook).** It now reads: "I answer only from documents and pages on this site that you're allowed to see". **Not "documents in this group":** the chat block shows on every page except Import, and the greeting is one fixed string, so "in this group" would be untrue on the home page, profiles and search. The "only from" promise is kept, with no new claim. The chat spec string changed with it; chat.spec as member: 8 passed.

**Codex:** round 1 found 3 issues: an Enter-key save missed the redirect; the guide's rule was wrong for groups that aren't flexible; a stale token still attached the handler. All three are fixed in 315b4172. A re-review of that commit only said MERGE, no new findings.

**Suites at 315b4172:** localnodes_platform OK 288; social_ai_indexing OK 405; localnodes_web3 OK 38; localnodes_import OK 306; vitest 199. Earlier, the steward Playwright specs (guide, status, titles, treasury-titles, upload, import-run) passed 33 of 33 after the first-hour post; phase-22 artifacts were restored afterwards.

**Records:** both todos moved to `todos/done/` with what was done; the invite todo's wrong cause is corrected there.

**Cleanup:** the DDEV test users (14, 15), their invitations and membership are deleted; no scratch files are in the checkout. `/home/dev/executor-runs/25-28-publish` is still waiting on you or Tom. Stopping now, as you asked.
