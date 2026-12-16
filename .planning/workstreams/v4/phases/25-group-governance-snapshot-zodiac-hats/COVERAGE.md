# API Coverage — Phase 25 (Group Governance)

> Full coverage by default. Opt-outs are explicit, reasoned decisions. One table per external service; the capability surface comes from 25-RESEARCH.md (sources pinned there). "Plan" names where the capability is built.

## Snapshot testnet hub, sequencer and score API

| capability | decision | reason |
|---|---|---|
| sequencer POST settings envelope (Safe EIP-1271 signed) | INTEGRATE | 25-03 smoke, 25-19 setup |
| sequencer POST proposal envelope (member signed) | INTEGRATE | 25-23 |
| sequencer POST vote envelope (member signed, single choice) | INTEGRATE | 25-22 |
| sequencer GET /scores/:proposalId (score finalization) | INTEGRATE | 25-07 relayer, 25-13 and 25-24 Drupal |
| hub GraphQL proposals / proposal / votes / space | INTEGRATE | 25-13 (mirror), 25-07 (relayer's own check), 25-19 (space read-back) |
| hub GraphQL messages | OPT-OUT | not needed: research-only evidence; runtime reads space, proposals and votes |
| score API POST /api/scores (voting power) | OPT-OUT | not needed: Drupal reads member status with isWearerOfHat directly; the hub computes voting power itself |
| hats-protocol-hat-id strategy | INTEGRATE | 25-12 SettingsBuilder, built from the record's voting_strategy entry (D-39), written by 25-16 |
| other voting strategies (weighted, reputation, EAS-count) | OPT-OUT | not needed yet: one unweighted member hat per person (D-36, D-39); the strategy is stored as data so a later phase can switch; todo `2026-11-08-reputation-weighted-votes.md` |
| hats-protocol-single-vote-per-org strategy | OPT-OUT | explicitly out of scope: fails on 11155111 (no subgraph), RESEARCH Alternatives |
| basic proposal validation (proposer rule) | INTEGRATE | 25-12 |
| plugins.safeSnap (SafeSnap with the Reality module) | INTEGRATE | 25-12 settings, 25-23 proposals |
| voting types other than basic (ranked, weighted, quadratic, approval) | OPT-OUT | explicitly out of scope: D-06 single choice For/Against/Abstain |
| shielded / private voting | OPT-OUT | explicitly out of scope: D-06 basic, privacy '' |
| space admins, moderators, members lists | OPT-OUT | explicitly out of scope: D-08 no admins; the Safe is the controller |
| delete-proposal, cancel, update-proposal messages | OPT-OUT | not needed yet: no screen for withdrawing a published proposal in 25-UI-SPEC; proposals run to their end |
| alias / revoke-alias / follow / profile / subscriptions / statement messages | OPT-OUT | not needed: members sign each vote with their own wallet; no social features in scope |
| flag-proposal, delete-space | OPT-OUT | not needed: moderation and space deletion are out of scope |
| Snapshot API key (x-api-key) | OPT-OUT | explicitly out of scope: D-21 (no key this phase); unkeyed limits fit Group scale with backoff |
| sequencer relayer (sig '0x' pending path) | OPT-OUT | not needed: Phase 26's on-chain-approved message path; Phase 25 posts complete signatures |
| Snapshot webhooks / notifications | OPT-OUT | not needed: Drupal polls every cron minute and alerts organizers itself |
| Snapshot app (UI) | INTEGRATE | as the public record link only (D-06), 25-21 |

## Reality.eth 3.0

| capability | decision | reason |
|---|---|---|
| askQuestion (via the Zodiac module's addProposal) | INTEGRATE | 25-07, 25-24 |
| submitAnswer (bonded) | INTEGRATE | 25-07 pipeline answers, 25-08 watcher challenges |
| getBestAnswer / getBond / getFinalizeTS / isFinalized / resultFor | INTEGRATE | 25-07, 25-08, 25-24, 25-25 |
| claimWinnings / withdraw (bond refund) | INTEGRATE | 25-07 |
| createTemplate (Zodiac default template) | INTEGRATE | 25-03 (Sepolia), fork tests (Base Sepolia) |
| LogNewQuestion / LogNewAnswer events | INTEGRATE | 25-08 watcher, 25-25 daily check |
| commit-reveal answers (submitAnswerCommitment / submitAnswerReveal) | OPT-OUT | not needed: plain answers suffice; the watcher challenges in the open |
| notifyOfArbitrationRequest / submitAnswerByArbitrator | OPT-OUT | not needed yet: arbitration requests come with Phase 30's panel (D-07); the Safe-owned reference Arbitrator is the backstop |
| ERC-20 bonded Reality instances | OPT-OUT | explicitly out of scope: ETH-bond Reality 3.0 on both networks (one code path) |

## Zodiac Reality module v2.0.0 and ModuleProxyFactory v1.2.0

| capability | decision | reason |
|---|---|---|
| ModuleProxyFactory.deployModule with setUp initializer | INTEGRATE | 25-06, 25-16 |
| addProposal | INTEGRATE | 25-07, 25-24 |
| executeProposalWithIndex | INTEGRATE | 25-07, 25-24 |
| getTransactionHash / buildQuestion / getQuestionId / questionIds views (cross-check) | INTEGRATE | 25-02, 25-16, 25-23, 25-24 |
| owner / avatar / target / oracle / timeouts / bond views | INTEGRATE | 25-06, 25-17 host-power check, 25-19 |
| executeProposal (no index) | OPT-OUT | not needed: executeProposalWithIndex covers it |
| markProposalAsInvalid / markProposalWithExpiredAnswerAsInvalid | OPT-OUT | not needed yet: invalidation is a Safe action; a proposal-driven path belongs with Phase 26/29 |
| setArbitrator / setQuestionTimeout / setQuestionCooldown / setAnswerExpiration / setMinimumBond / setTemplate | OPT-OUT | explicitly out of scope: settings changes only by proposal are Phase 26 (the per-Group timeout is set once in the setUp initializer and changes only by a passed vote, D-32, todo `2026-11-08-phase-26-settings-by-proposal.md`); arbitrator swap is Phase 30 (D-07) |

## Reality.eth reference Arbitrator

| capability | decision | reason |
|---|---|---|
| deploy owned by the Group Safe (CreateCall.performCreate2 in the setup batch) | INTEGRATE | 25-06, 25-16 (D-07) |
| setRealitio | INTEGRATE | 25-06, 25-16 |
| owner read (host-power check) | INTEGRATE | 25-17 |
| requestArbitration / submitAnswerByArbitrator / setDisputeFee / withdraw | OPT-OUT | not needed yet: appeals screen and panel come in Phase 30 (D-07, V9 escalation copy) |

## Hats Protocol v1

| capability | decision | reason |
|---|---|---|
| mintTopHat (worn by the Safe) | INTEGRATE | 25-06, 25-16 (D-17) |
| createHat (member, proposer; eligibility and toggle = Safe) | INTEGRATE | 25-06, 25-16 |
| mintHat / batchMintHats | INTEGRATE | 25-16, 25-20 (D-05); the proposer hat to every signer at setup only under the proposer-role rule, and proposer grants through the V8 queue (D-28) |
| setHatWearerStatus (remove on leaving; remove the proposer role) | INTEGRATE | 25-16, 25-20 (D-05, D-28 as amended) |
| isWearerOfHat / viewHat / lastTopHatId | INTEGRATE | 25-16, 25-17, 25-20, 25-21 |
| transferHat / renounceHat | OPT-OUT | not needed: one role per address; leaving removes it through the Safe |
| changeHatDetails / changeHatEligibility / changeHatToggle / setHatStatus / changeHatMaxSupply | OPT-OUT | not needed yet: tree stays minimal (D-13); changes by proposal are Phase 26 |
| eligibility modules, claims hatters (MultiClaimsHatter) for automatic member grants | OPT-OUT | not needed yet: D-33 uses the queue fallback ("Add new members to the approval list automatically"); a claims hatter would need the member hat moved under a hatter hat (D-17, D-28 fix `<top>.1`) and a contract review; later todo `2026-11-08-member-hat-auto-grant-contract.md` |
| linked trees (requestLinkTopHatToTree, approveLinkTopHatToTree) and subgroups | OPT-OUT | explicitly out of scope: D-13 no Subgroup; the rules todo gets its own explore |

## ENSv2 on Ethereum Sepolia

| capability | decision | reason |
|---|---|---|
| makeCommitment / commit / register with owner = the Safe (relayer pays) | INTEGRATE | 25-03, 25-06, 25-16 (D-08) |
| availability check before commit | INTEGRATE | 25-06, 25-17 |
| UniversalHelper owner read | INTEGRATE | 25-03, 25-17, 25-19 |
| MockUSDC mint and approve (testnet payment) | INTEGRATE | 25-06 (testnet flag only) |
| renew | OPT-OUT | not needed yet: names are registered for 365 days on testnet; renewal is a follow-up before expiry |
| text records (snapshot record) and resolver | OPT-OUT | explicitly out of scope: no text record means the controller is the owner (D-08; Phase 26 criterion 1) |
| transfer / subnames | OPT-OUT | not needed: the Safe owns the name from the register call |
| ENS on Base Sepolia | OPT-OUT | not available: no ENS on 84532 (RESEARCH Pitfall 8; Phase 30 note) |

## Safe 1.4.1 contracts

| capability | decision | reason |
|---|---|---|
| execTransaction (sponsored) | INTEGRATE | 25-04 relayer, 25-15 R5, 25-19, 25-20 |
| enableModule (inside the setup batch) | INTEGRATE | 25-06, 25-16 |
| isValidSignature(bytes32,bytes) via CompatibilityFallbackHandler | INTEGRATE | 25-02, 25-03, 25-04 registration |
| getMessageHash (SafeMessage hash read for R3) | INTEGRATE | 25-14 |
| getOwners / getThreshold / nonce / getModulesPaginated / isModuleEnabled | INTEGRATE | 25-04, 25-06, 25-17 |
| MultiSend (setup) and MultiSendCallOnly (member batches) | INTEGRATE | 25-16 |
| CreateCall.performCreate2 | INTEGRATE | 25-16 |
| SignMessageLib / on-chain approved messages (signedMessages) | OPT-OUT | not needed yet: Phase 26 uses it for settings only by proposal |
| disableModule / guards / owner management from governance | OPT-OUT | not needed yet: owner changes stay in Phase 21's flows, and the proposer role follows a signer change through a selected V8 queue row read from the chain (D-28 as amended, no SSA change); module removal is a proposal-era feature |
| Safe deploy sponsored by the relayer | OPT-OUT | explicitly out of scope: deferred (CONTEXT Deferred: the organizer pays the Safe deploy) |

## Gas sponsor relayer HTTP API (the phase's own service, consumed by gas_sponsor)

| capability | decision | reason |
|---|---|---|
| GET /healthz, GET /status | INTEGRATE | 25-04, 25-05, 25-10 (the cap stays per community; gas_sponsor reads caps per scope so a later per-group sub-cap fits, D-38) |
| POST /groups (Safe-signed registration) | INTEGRATE | 25-04, 25-19 (D-18) |
| POST /send/safe-exec | INTEGRATE | 25-04, 25-15, 25-19, 25-20 |
| POST /send/ens, GET /jobs/:id | INTEGRATE | 25-06, 25-19 |
| POST /send/reality/add, /answer, /execute | INTEGRATE | 25-07, 25-24 |
| GET /events | INTEGRATE | 25-08, 25-25 |

## WaaP and other sponsors

| capability | decision | reason |
|---|---|---|
| WaaP wallet typed-data signing (eth_signTypedData_v4, EOA) | INTEGRATE | 25-22, 25-23 through the site's injected provider; WaaP email walkthrough is optional, not a gate (D-23) |
| WaaP Gas Tank backend | OPT-OUT | explicitly out of scope: WAAP-F3, deferred until a mainnet L2; GasSponsorInterface is the seam (D-01) |
| UMA Optimistic Governor (oSnap) | OPT-OUT | explicitly out of scope: D-04, NET-F1 mainnet candidate; its bond is Tom's spending call |
| OpenZeppelin Defender / Gelato / ERC-4337 paymasters | OPT-OUT | explicitly out of scope: D-01 self-hosted relayer per community (RESEARCH Alternatives) |
