# Phase 25 spike: Snapshot X on forks (D-26)

**What this is:** one day of throwaway work, only on forked chains. It answers three questions, so the orchestrator can decide whether Snapshot X should replace the Snapshot + Reality.eth path later (D-26 trigger d). Phase 25's plans do not change because of it.

**When it runs:** in spare relayer-lane time on desktop-dev lane `fresh3-p25`, after 25-04 (the relayer core exists) and never ahead of a critical-path plan. It never runs on the Helsinki VPS (no Docker there). It uses no live chain, so it needs no faucet and no Tom step.

**Timebox:** one plan-day. If a question isn't answered by then, write down what blocked it and stop. Don't extend.

**Where the code goes:** a throwaway branch `spike/25-sx` in `repos/gas-sponsor-relayer`, with a `spike/` folder holding a Foundry project and one viem script. It is never merged. The only thing kept on `main` is the "Results" section of this file.

## Setup (shared by all three questions)

1. Start an anvil fork of Base Sepolia (Snapshot X's deployment file lists it). If Base Sepolia RPC is flaky, fork Sepolia instead. Use the fork setup from 25-02 and 25-04.
2. On the fork, deploy a threshold-2 Group Safe (2 of 3 owners, test keys), funded with fork ETH. This is the same shape as the D-24 smoke.
3. Wear a test hat tree on Hats v1 (`0x3bc1A0Ad72417f2d411118085256fC53CBdDd137`, bytecode present on both testnets):
   - the top hat is worn by the Safe;
   - the member hat is `<top>.1`, worn by 2 test voters with **zero ETH**.
4. Through `ProxyFactory` (base-sepolia.json `0x4B4F…631c`), deploy a Snapshot X space:
   - the space owner is the Safe;
   - authenticators: `EthSigAuthenticator` (`0x95CF…496D`) and `EthTxAuthenticator`;
   - voting strategy: the spike's Hats strategy (Q2);
   - execution strategy: an `AvatarExecutionStrategy` with owner = Safe, target = Safe, and quorum 2.

## Q1: can our relayer drive gasless votes?

**Why:** members never pay gas (GAS-01). Snapshot's own relayer, Mana, exists. We want to know whether our relayer (D-01: allowlist, cap, Safe-signed registration) can do the same job, so that no extra hosted service is needed.

**Steps:**
1. Each zero-ETH voter signs the EIP-712 vote message that `EthSigAuthenticator` checks. The voter is checked with OZ `SignatureChecker`, so both an EOA and an EIP-1271 wallet should pass; test the EOA case and note the 1271 case.
2. The relayer key sends `authenticate(...)` to the authenticator, targeting the space.
3. Also send a proposal creation through `EthSigAuthenticator` from a hat wearer, the same way.

**Record:**
- whether both votes count;
- the gas used per vote and per proposal on the fork;
- the allowlist entries the relayer would need (chain, authenticator address, `authenticate` selector);
- whether the cap and nonce queue from 25-05 work unchanged.

**Pass:** two zero-ETH members vote, the relayer pays, and the voters' balances stay at 0.

## Q2: how much work is a Hats voting strategy?

**Why:** no Hats strategy exists for Snapshot X. Our roles depend on Hats (D-17).

**Steps:**
1. Write `HatsVotingStrategy` against `IVotingStrategy.getVotingPower(uint32 blockNumber, address voter, bytes params, bytes userParams)`:
   - `params` holds the hat id;
   - it returns 1 if `isWearerOfHat(voter, hatId)`, else 0.
2. Write Foundry tests:
   - a wearer counts 1;
   - a non-wearer counts 0;
   - a revoked or ineligible wearer counts 0;
   - a wearer who votes twice is refused by the space.

**Required: freeze eligibility at proposal start (orchestrator, 2026-11-07).** Hats keeps no history, so a strategy that reads only current wearing has a voting hole:
- a hat granted mid-proposal could vote;
- a member whose hat is revoked mid-proposal would be blocked.

The current plan doesn't have this hole. Snapshot's Hats strategy reads wearing at the proposal's snapshot block through archive calls. The space passes `proposal.startBlockNumber` to `getVotingPower` as `blockNumber`, so the strategy can compare against it.

The spike must show one of these two outcomes:
- **(a) Frozen eligibility working, with negative tests.** Candidates:
  - a Hats eligibility module that keeps a per-wearer checkpoint log of admitted and removed blocks; the strategy asks it for the voter's status at `blockNumber`;
  - a simpler "admitted at" block, if revocation can be shown not to need history;
  - a member list stored per proposal, such as a Merkle root fixed at proposal creation.
- **(b) A written reason it can't be done** in Snapshot X's model.

For (a), these negative tests must pass:
- a hat minted after `startBlockNumber` gets power 0 for that proposal;
- a hat revoked after `startBlockNumber` still counts 1 for that proposal and 0 for the next one;
- a hat minted before start counts 1.

**Rejected:** accepting current-wearing-only on the grounds that mints need Safe approval.

**Record:**
- hours actually spent;
- lines of Solidity;
- what an outside audit would cover, and a rough audit size;
- a side-by-side with the Reality path it would replace (25-07 Reality steps, 25-08 watcher, 25-25 wrong-answer alerts, the bond and the Safe-owned arbitrator from D-07).

**Pass:** frozen eligibility is shown working with the negative tests above, or (b) is written up. Plus a written estimate, in plan-days, of a production-ready, audited strategy **including the frozen-eligibility piece** (module or per-proposal list). Trigger (d) in D-26 fires only if that total is **under about 3 days** and simpler than the bond-and-arbitrator path. If the outcome is (b), trigger (d) does not fire.

## Q3: does direct execution from a threshold-2 Safe work?

**Why:** the Safe stays the fund, and a passed vote should move money with no Reality window.

**Steps:**
1. Enable the `AvatarExecutionStrategy` as a module on the threshold-2 Safe. Two owners sign, through the codec shape 25-16 uses for `enableModule`, and the relayer sends `execTransaction`.
2. Create a payment proposal (0.01 fork ETH to a test address) whose execution payload is a MultiSend through the strategy.
3. Both voters vote For (quorum 2). Wait out the voting period on the fork (`anvil_mine`), then let the relayer call `execute`.
4. Check the payment landed, and that the receipt has `ExecutionFromModuleSuccess` from the Safe. This is the same check as R2 in the ReceiptVerifier, so 25-14's verifier should accept it unchanged.
5. Negative cases:
   - one vote only (below quorum): `execute` reverts;
   - a proposal executed twice: the second call reverts;
   - `setQuorum` from a non-owner: reverts.

**Record:**
- gas per execute;
- the time from vote end to money moved (with no oracle, it should be the voting period alone);
- any setting that would let one key change the rules (constraint 3).

**Pass:** the payment moves from the threshold-2 Safe through the strategy with no single key involved, and every negative case reverts.

## Results (spike stopped 2026-11-08 by Tom's ruling)

Tom stopped the spike rather than allow the Snapshot X source (sx-evm) to be read; the auto-mode classifier had denied fetching it into a file. Only the unit-level part of Q2 was done. Code is on the throwaway branch `spike/25-sx` of `repos/gas-sponsor-relayer`, commits `6f8589d` and `f489ccd`, never merged. No fork step was run after the ruling.

| Question | Answer | Evidence (test name, fork tx, gas) |
|---|---|---|
| Q1 relayer drives gasless votes | **Not run.** Blocked: without the sx-evm source there are no ABIs or EIP-712 types for `EthSigAuthenticator.authenticate`, so no vote could be built. Unanswered, not "no". | None. Only fact found: on a Sepolia fork (block 12088178) ProxyFactory, SpaceImplementation, both authenticators, AvatarExecutionStrategyImplementation, Hats v1 and three more Snapshot X contracts have bytecode at the addresses in `deployments/base-sepolia.json`. The Base Sepolia fork is not configured in this lane (`fork.sh pin base_sepolia` refuses), so Sepolia would have been used. |
| Q2 Hats strategy effort (plan-days incl. frozen eligibility, audit scope) | **About 4 plan-days, range 3 to 6, low confidence**, for a production-ready strategy plus the eligibility module, excluding the audit's calendar time and excluding the Snapshot X replan (about 2 days in 25-FRAMEWORK-COMPARE). Breakdown: hardening, fuzz and invariant tests 1.5; real-Hats and real-Space fork tests, including the double-vote refusal 1; deploying the module per Group inside the setup batch (new codec, vector and fork proof, as 25-06 did for the Arbitrator) 1; audit support and fixes 0.5 to 1. **Audit scope:** two contracts, 139 lines (strategy 39, module 100), plus the integration assumptions: that Hats consults the module on mint and in `isWearerOfHat`, what the space passes as the snapshot (block or timestamp), the Safe as sole owner, and that the hat's admin can swap the eligibility address (the strategy then fails closed). Rough audit size: small, a few auditor-days. The estimate is a guess from a 2-hour prototype, with no real-Hats or Space run behind it. | Prototype only: `spike/src/HatsVotingStrategy.sol`, `spike/src/HatsCheckpointEligibility.sol` |
| Q2 frozen eligibility: (a) working or (b) why not | **(a) shown at unit level against a mock Hats only.** Real Hats v1 behaviour is unverified: that `getHatEligibilityModule(uint256)` exists with that signature, and that Hats consults the eligibility module on `mintHat` and inside `isWearerOfHat`. The Space-level case "a wearer who votes twice is refused by the space" is unverified. Whether the space passes a block number (the spec) or a timestamp is unverified; `_clock()` in the module is the one line that changes. | `forge test` on solc 0.8.24: 12 passed, 0 failed. Required cases: `test_hatMintedAfterStartCountsZeroForThatProposal` (minted after start gives 0, then 1 on the next proposal), `test_hatRevokedAfterStartStillCountsThenZero` (revoked after start gives 1, then 0 on the next), `test_wearerMintedBeforeStartCountsOne`, `test_nonWearerCountsZero`, `test_revokedBeforeStartCountsZero`. Also `test_readmittedWearerFollowsHistory`, `test_sameSecondChangeIsNotVisibleToThatSnapshot`, `test_twoChangesInOneSecondKeepTheLast`, `test_onlyTheOwnerChangesEligibility`, `test_hatCannotBeMintedToAnUnadmittedWearer`, `test_noModuleOrBrokenModuleFailsClosed`, `test_binarySearchMatchesACountOverManyCheckpoints`. Planted mutations (`<=` in the lookup, a module that ignores its log, a strategy that reads current wearing) make 2, 7 and 6 tests fail. |
| Q3 execution from threshold-2 Safe | **Not run** (same blocker as Q1). | None |
| D-26 trigger (d) fires? | **No.** The spike was stopped by Tom's ruling and the Reality path stays. Separately, the Q2 estimate is above about 3 days, so trigger (d) would not fire on the numbers either, though that number is low-confidence. | n/a |

Other records for Q2: hours actually spent, about 2.5 (about 2 before the package checkpoint, about 0.5 to compile and test afterwards). Lines of Solidity: 190 in `src` including 51 of hand-written interfaces, and 248 in tests, the cheatcode harness and the mock. Dependencies: none; solc 0.8.24 only (binary sha256 `fb03a29a517452b9f12bcf459ef37d0a543765bb3bbc911e70a87d6a37c30d5f`, release date 2024-01-25, cached outside the repo).

The side-by-side with the Reality path (25-07, 25-08, 25-25, the bond and the Safe-owned arbitrator) was not done. The one design finding that matters for it: the frozen-eligibility piece adds a second contract per Group (the module, owned by the Safe), so the Hats strategy path is not "one small strategy" but a strategy plus a per-Group module whose deploy goes into the setup batch.

After filling in this table, send the orchestrator `25: Snapshot X spike: Q1 …, Q2 …, Q3 …, trigger (d) yes/no`. The mainnet Reality-window decision goes to Tom only after this result (D-27).
