# Phase 25: Group Governance (Snapshot + Zodiac + Hats) - Context

**Gathered:** 2026-11-06. The planner sent the orchestrator (fresh3-64) one batch of 12 questions, and the orchestrator ruled on all of them the same day. No interactive discuss-phase with Tom was run.
**Status:** Ready for planning

<domain>
## Phase Boundary

A Group's members vote on proposals in screens they can use without help. When a proposal passes, its payment leaves the Group's shared account (the Group Safe) automatically, using standard tools:

- **Membership:** a Hats Protocol tree. The Group Safe is its admin. Each SIWE-linked member wears one member hat, and some members also wear a proposer hat.
- **Voting:** a Snapshot space on the testnet hub. It counts wearers of the member hat as voters.
- **Carrying out the result:** the Group Safe runs a Zodiac Reality module on Reality.eth, which the space's SafeSnap execution uses.
- **Gas:** a per-community sponsor relayer pays every on-chain send, so a member with only a WaaP email login and no test ETH can vote, post the answer and trigger execution.
- **Judge:** one real proposal passes and executes on Sepolia, and its receipt is confirmed on the server.

Requirements: GOV-01, GOV-02 (partial, see D-07), GOV-03, GOV-04, UX-01, GAS-01. The 7 success criteria are in `.planning/workstreams/v4/ROADMAP.md` § Phase 25.

Not in this phase:
- Settings that only a proposal can change (Phase 26, GOV-06).
- EAS attestations (Phase 27; it reuses this phase's relayer).
- The community layer (28), sanctions (29) and the community dispute panel (30).

</domain>

<decisions>
## Implementation Decisions

The orchestrator made every decision below on 2026-11-06, with Tom's standing rules applied. The one exception is D-02, which is Tom's call and still open.

### Keys, hosting and code home
- **D-01 (Q1: A):** Each community gets its own **sponsor relayer as a separate container**. The container holds the key and enforces the allowed targets and the spend cap itself, so a compromised Drupal can't get around either. **The key never touches PHP.** Phase 21's rule still holds: PHP only reads chain state.
  - Drupal asks the relayer to send a call. Before sending, the relayer checks the call against its allowlist (chain id, target address, function selector) and its cap.
  - A new key is generated at provisioning and stored as an env secret, never in config export.
  - Stewards can see the balance and the cap.
  - The relayer sits behind one interface, so a WaaP Gas Tank backend can replace it later (WAAP-F3).
  - The plan states the hosting cost: one more container per instance, plus a DDEV service on desktop-dev.
  - Any later sponsor funding with real money is Tom's call.
  - **Reversibility:** costly. The provisioning flow, the docker-compose file, the DDEV setup and every on-chain send path in later phases (27, 29, 30) depend on this shape.
- **D-02 (Q2, Tom, 2026-11-06):** For the Phase 25 judge, criterion 7 (Tom isn't a signer, hat admin or space admin) is met by a **dedicated test-operator wallet that isn't Tom's**: the CI-secret throwaway wallet from the Synpress plan (Phase 21 plans 21-39..46), driven by Synpress.
  - **No Claude session generates, holds or sees that wallet's seed.** Tom creates it with one command, straight into the CI secret. Plan that as a `checkpoint:human-action` giving him the one command.
  - Tom's Run 1 Safe (`0x3E85…F142`) can't be the pilot Group's Safe.
  - A **real human organizer** (Tom is looking for one in a local blockchain meetup group) is a later Rung 2 item (Phase 35), **not** a Phase 25 blocker.
- **D-03 (Q5: A):** The new code lives in **generic drupal.org-style module(s) with no LocalNodes coupling**, following Phase 21's D-04 pattern. Examples: a governance module covering Snapshot, Reality and Hats, plus a sponsor-relayer client module. The planner picks the names and how the code splits.
  - **Built to be published on drupal.org from day one (Tom, 2026-11-06):**
    - drupal.org coding standards, clean under phpcs and phpstan;
    - a contrib README and composer.json;
    - no LocalNodes coupling (hooks and config instead);
    - its own tests;
    - GPL-2.0-or-later;
    - no CLAUDE.md or other agent files left in the module unless Tom asks.
  - Work happens on local branches only.
  - **Publishing a new drupal.org project, pushing to it or tagging a release waits for Tom's word through the orchestrator.**
  - `localnodes_web3` only supplies defaults through `config/install` or its install hook. Never `hook_update_N()` and never `drush config:set` in the entrypoint.
  - **Reversibility:** one-way once published, because a drupal.org project name and its public API can't be withdrawn. So nothing is published without Tom.

### How the Group governs
- **D-04 (Q3: A):** **Snapshot (testnet hub) → Reality.eth → Zodiac Reality module** (mastercopy `0x4e35DA39Fa5893a70A40Ce964F993d891E607cC0`, module proxy factory v1.2.0 `0x000000000000aDdB49795b0f9bA5BC298cDda236`).
  - **oSnap is not used in v4.0.** It is recorded as a mainnet candidate under NET-F1, and its real-stablecoin bond is Tom's spending call at that point.
  - Why Reality.eth: it has code on Sepolia itself, and criterion 6 needs a real Sepolia run, not a fork. GOV-02 names it. Phase 30's arbitrator and its Kleros path both plug into Reality.
- **D-05 (Q6):** **A member hat is authorized by the Safe and only sponsored by the host.**
  - The Group Safe wears (or is) the admin of the member and proposer hats.
  - A member who joins the Group in Drupal goes into an **"Approve new members"** queue.
  - Organizers approve a batch with the existing Phase 21 propose/sign flow: off-chain owner signatures, checked server-side by `SignatureVerifier`. The calls are `mintHat`, or `batchMintHats` through MultiSend.
  - The relayer only submits `execTransaction` and pays its gas. It is never `msg.sender` of a mint.
  - Leaving the Group queues the removal of the hat in the same way. Removing a member against their will waits for Phase 29's member vote.
  - One member hat per SIWE-linked address.
- **D-06 (Q11):** **Proposals are created in our screens.** There are two kinds:
  - (a) a **payment**, which reuses the Phase 21 T5 propose form: native currency or test USDC from the Group Safe, with the SafeSnap transaction attached;
  - (b) a **plain decision** with no transaction.
  - Voting is single choice: For, Against or Abstain.
  - At setup the organizer **must choose** quorum, voting period and the proposer rule (any member, or proposer-hat wearers only). **Nothing is preselected** (Ostrom 2). Hints may be shown.
  - The Snapshot app appears only as a "public record" link.
- **D-07 (Q7):** **The interim arbitrator** is Reality.eth's reference `Arbitrator`, **owned by the Group Safe**, never by the host.
  - Phase 30 replaces it with the community panel arbitrator (DISP-04) through a passed proposal. `setArbitrator` can only be called by the Safe.
  - GOV-02 is marked **"partial: the arbitrator moves in Phase 30"** in REQUIREMENTS traceability. The orchestrator makes that edit, not this phase.
- **D-08 (Q12):** **Space name and setup.**
  - The relayer registers the space's **Sepolia ENS name with the Group Safe as owner from the start**.
  - The space has **no admins**.
  - Space settings are signed by the Safe: the owners' off-chain signatures, accepted through EIP-1271. This removes the old "Sepolia ENS is an action for Tom" step.
  - **Research must check that the testnet hub accepts a Safe EIP-1271 signature for space settings on Sepolia.** If it doesn't, **stop and go back to the orchestrator before planning around it.**
  - **Reversibility:** costly. ENS ownership and the space controller are the base that Phase 26's "settings only by proposal" builds on.

### Gas and on-chain sends
- **D-09 (Q9):** **Who sends what.**
  - Votes are signatures sent to the Snapshot hub. They need no gas.
  - The relayer sends every step anyone is allowed to call:
    - start execution (the Reality module's `addProposal`);
    - post the answer (Reality.eth `submitAnswer`, with a small testnet bond that is refunded to the relayer);
    - execute (`executeProposal`).
  - Group payments (Safe `execTransaction`) become sponsored too. This closes Phase 21's deferred item "move execute to sponsored gas".
  - Deploying a Safe stays paid by the organizer. Setup steps that go through the Safe (enabling the module, the Hats tree, ENS, settings) are sponsored.
  - The allowlist is built from the registry, plus the Group's own Safe, Reality module, Reality.eth, the Hats contract and the ENS contracts. **A call to any other target is refused** (criterion 5), with a test.
  - **Orchestrator note (must be in the plan):**
    - The host's relayer posting Reality answers is acceptable on testnet, because any answer can be challenged and the arbitrator belongs to the Group Safe. **The plan spells out that an answer from the host carries no special weight.**
    - A **daily wrong-answer check** compares each open question on the Group's module with the Snapshot result. **Its alert must reach the Group's organizers.**
- **D-10 (Q8):** **Network.**
  - The code reads everything from the registry. The `reality`, `hats`, `eas` and `arbitrator` fields already exist, empty, in `safe_network` config.
  - **The Phase 25 judge runs on Ethereum Sepolia.** Base Sepolia is covered by fork or canned-RPC tests.
  - **Note for Phase 30:** its Kleros test (DISP-05) needs a Group on Base Sepolia.

### Dependencies and boundaries
- **D-11 (Q4):** **siwe_login beta9 is an external dependency, not a Phase 25 plan.**
  - Phase 19 resumed beta9 on 2026-11-06 on desktop-dev (project `siwe-beta9`). Its scope: "Connect your wallet" on the account page, the list of allowed chain IDs, and the field-access lock.
  - beta8 is released (tag `5f21667` on `1.0.x` `a461e5d`).
  - Phase 25 plans name beta9 landing as a precondition for the vote flow's "Connect a wallet to vote" state. They **don't edit `repos/siwe_login`**.
- **D-12:** **Phase 21 isn't closed.** Phase 25 **doesn't edit `repos/safe_smart_accounts` or `repos/group_treasury`** until the orchestrator says Phase 21 is closed.
  - Each Phase 25 wave names the Phase 21 plans it waits on: the registry (`SafeNetwork`, `NetworkRegistry`), `EthRpcClient` and its move to a shared package (D-30), `SafeReader`, `ReceiptVerifier`, `SignatureVerifier`, the T5 propose form and D-26 drafts.
  - Any change Phase 25 needs inside SSA or GT is listed as a request to the orchestrator, not done.
- **D-13 (Q10):** **The "codify written rules and hierarchies" todo doesn't block this phase.**
  - The Group's voting settings (quorum, period, proposer rule) are stored as **one structured Drupal record per Group**, so a recorded-rules feature can drive them later.
  - The Hats tree stays minimal: top hat, then admin (the Safe), then member and proposer.
  - Subgroup stays out. The todo becomes its own `/gsd-explore`.

### Carried forward (already decided, not re-asked)
- Design contract:
  - Write a UI-SPEC delta in this phase folder through `/gsd-ui-phase 25`. It cites `22-UI-SPEC.md` and may add components and copy only.
  - **Tom reviews a visual preview (Design canvas) before execution.**
  - 22-UI-SPEC Part 7 "Proposals and voting (25, 26, 28)" is the screen pattern.
- Copy (22-UI-SPEC Part 6; POSITIONING.md):
  - **No crypto words on member screens.** Snapshot, space, strategy, ENS, Reality.eth, Zodiac, module, arbitrator, Hats, gas and bond don't appear. Use "vote", "voting settings", "the group's voting page" and "the step that carries out a passed proposal".
  - Network names appear only on organizer setup screens (Phase 21 D-15).
  - The test-network banner shows on every screen that involves money or votes.
  - Funds and votes must make sense with no crypto terms (localism segment).
- Accessibility: axe-core WCAG 2.2 AA with zero serious or critical issues, plus a manual keyboard and screen-reader pass. Reuse the `22-document-importer-cited-group-answers/a11y/` harness.
- Unaided tester: Tom (he didn't build the screens) unless he names someone else.
- Receipts: nothing shows as "Carried out" or "executed" until the receipt is confirmed server-side (GOV-04, criterion 6). The transaction hashes are recorded in the phase folder.
- TDD: failing test first. Automated tests use canned JSON-RPC and canned hub responses, or Phase 21's anvil forks (D-31). Live Sepolia is only for the judge and the walkthrough.
- Phase rules: nothing Docker on the Mac (DDEV and tests run on desktop-dev; ask the orchestrator for a site). No drupal.org push without Tom. Decisions go to fresh3-64. STATE.md is untouched, and the resume point lives in `.continue-here.md`.
- Ostrom 7: provisioning refuses if the host holds any power over the Safe, the space, ENS or Hats. The host's relayer is a gas payer only.
- Phase 21's cancelled-nonce filler (21-30; Tom's ruling, 2026-11-06): when an approver change is cancelled behind a later payment, its nonce must still be used on chain. Today an organizer sends the filler by hand from their own wallet in Safe{Wallet} (a 0 ETH self-transfer, nonce set by hand). Once this phase's relayer exists, the filler becomes a sponsored no-op through the Safe.

### Post-research rulings (orchestrator, 2026-11-06, after 25-RESEARCH.md)
- **D-14 (size):** The phase is sized at **about 13 days**, run as **two parallel lanes**: the relayer lane and the Drupal lane. It is not split.
- **D-15 (OQ-1 quorum):** Quorum is a **number of votes** that the organizer chooses, with the Group's current member count shown beside it ("At least 5 votes; your group has 12 members today"). This replaces the "30% of members" example in D-06 and in Specific Ideas. Snapshot stores quorum as an absolute number.
- **D-16 (OQ-3 security):**
  - The relayer runs a **wrong-answer watcher every minute** on registered Reality modules. It challenges any answer that doesn't match a passed hub proposal with the same transactions, posting double the bond, and **alerts organizers at once**.
  - The **daily check (D-09) stays** as the organizers' report.
  - Real Groups get a **1-hour Reality timeout**. Short values are only for the judge Group and fork tests.
  - Bond escalation is bounded by the relayer's cap; past that, the arbitrator owned by the Group Safe is the backstop.
  - New threat-model rows are numbered **from TM-60** (TM-58/59 belong to Phase 19 beta9).
- **D-17 (OQ-2):** The **top hat, worn by the Group Safe, is the admin hat**. The member hat is `<top>.1`, the proposer hat `<top>.2`.
- **D-18 (OQ-4):** A Group gets onto the relayer's allowlist **only through a registration message its Safe signs**, which the relayer checks on-chain (EIP-1271). A forged registration is refused.
- **D-19 (OQ-5):** Testnet caps are **0.05 Sepolia ETH per rolling day and 0.5 per month**, set per instance by env. Real-money funding is Tom's call.
- **D-20 (OQ-6):** The relayer lives in **`repos/gas-sponsor-relayer`**, licensed GPL-2.0-or-later. The Drupal modules are **`safe_governance`** and **`gas_sponsor`**. drupal.org name availability is checked before the first publish, not now. Publishing waits for Tom.
- **D-21 (OQ-7, OQ-8, OQ-9):**
  - CI proves voting with zero ETH using a **second MetaMask account whose balance is checked to be 0**.
  - The judge Group uses short values (vote 10 min, timeout 600 s, cooldown 300 s). Split the judge into a vote job and an execute job if it doesn't fit in one CI job.
  - **No Snapshot API key** in this phase.
- **D-22 (D-12 requests R1–R5):**
  - R1–R5 become **Phase 25's own first wave**, sequenced **after Phase 21 closes**. Don't wait on new Phase 21 plans.
  - The rule "don't edit SSA/GT until 21 closes" stands, so that wave is gated on 21's close.
  - The five items:
    - R1: AbiEncoder gains `string`, `bool`, `uint32`, `uint64` and dynamic arrays.
    - R2: ReceiptVerifier gains an "event X from address Y" check (`ExecutionFromModuleSuccess`).
    - R3: SignatureVerifier verifies owner signatures over a SafeMessage digest.
    - R4: a service turns T5 form values into `{to, value, data, operation}`.
    - R5: execute goes through the sponsor, behind a setting.
  - **R5 also covers Phase 21's cancelled-nonce filler**: a sponsored no-op through the Safe.
- **D-23 (tester):** **Tom is out of verification loops.** For Phase 25, criterion 4's unaided tester is **the automated judge**. A human organizer who isn't Tom tests at the Rung 2 gate (Phase 35). The WaaP email walkthrough is **optional and not a gate**; it folds into Tom's existing "one-minute WaaP check with wallet extensions" item. This replaces "Unaided tester: Tom" in Carried forward.
- **D-24 (lane and gate):** The orchestrator assigns the DDEV lane **`fresh3-p25`** at execution, after a disk check. The **Wave 0 live test** (a threshold-2 Safe signs the settings of a Safe-owned ENSv2 name on the testnet hub) is a **hard stop**: if it fails, the build stops and goes back to the orchestrator.
- **D-25 (framework, orchestrator 2026-11-07):** Phase 25 **keeps Snapshot + Zodiac Reality + Hats on the Group Safe**, and the 29 plans stand. The comparison is in `25-FRAMEWORK-COMPARE.md` (Aragon OSx, Baal, Snapshot X, OZ Governor). oSnap is out: UMA deprecated it on 2025-12-15, so Reality.eth stays.
- **D-26 (Snapshot X spike):** There is **one forks-only Snapshot X spike, one day**, taken from spare relayer-lane time and **never ahead of the critical path**. It is specified in `25-SX-SPIKE.md` and answers three questions:
  - (1) Can our relayer drive its gasless votes?
  - (2) How much work is a Hats voting strategy?
  - (3) Does direct execution from a threshold-2 Group Safe work?

  Switch to Snapshot X only on one of these triggers:
  - (a) an audited Hats voting strategy for Snapshot X already exists;
  - (b) Snapshot drops SafeSnap/Reality support in the hub, or retires the testnet hub;
  - (c) the Reality answer window is ruled unacceptable for mainnet;
  - (d) the spike shows the Hats strategy, including eligibility frozen at proposal start (no mid-vote grants or revocations), is under about 3 days of work and simpler than Reality's bond-and-arbitrator path.

  A trigger goes to the orchestrator; it doesn't switch the plan by itself.
- **D-27 (Reality answer window):** The short window is **acceptable on testnet**, with the relayer watcher and alerts (D-16). For mainnet, the window length and the bond source are **Tom's decision**, taken after the spike, because the window is the user-facing delay before money moves. Bonds are paid by the community relayer; members never pay. Tracked in `.planning/todos/pending/2026-11-07-mainnet-reality-window-review.md`.

### Execution rulings (orchestrator and Tom, 2026-11-08)

The source is `25-RULINGS-1108.md`, delivered as a file because cross-session messages were not reaching the executor pane. These entries replace any earlier text they contradict, including the 25-06 "hats option (b)" carry-forward.

- **D-28 (hats and proposers):** The Group Safe wears the top hat, which is the admin hat. The member hat is `<top>.1` and the proposer hat is `<top>.2`.
  - Under the rule "members with the proposer role", every owner (signer) of the Group Safe always wears the proposer hat.
  - Voting setup refuses to finish if no proposer rule is chosen. The setup batch must not default the rule.
  - **After setup:** the proposer role is granted and removed through the same "Approve new members" queue (V8). The queue has two changes, "let them propose" and "remove their proposing", and the Safe's threshold approves them.
  - A Safe owner keeps the proposer hat for as long as they are an owner. When an owner is removed, the proposer hat is removed in the same queued batch.
- **D-26 outcome (Snapshot X spike):** **Stopped** by the orchestrator on 2026-11-08. Hand-writing the sx-evm ABIs from a source read on stdout would route around the classifier's "Untrusted Code Integration" denial. **Trigger (d) did not fire, and the Reality path stands.** The spike is not reopened without the orchestrator. Tom had allowed solc 0.8.24, so only the spike's own Hats strategy code was compiled and unit-tested against a mock.
- **D-29 (payment rows, Board 3):** The rows read "Amount / Paid from / Pay to", in that order.
  - "Paid from: ‹Group name›'s fund" links to the group's Fund tab.
  - "Pay to: ‹recipient name›" links to the recipient's page.
  - Show names, never addresses; the address appears on the linked page.
  - Use the same wording wherever a payment's parties appear (V2, V4, V5).
- **D-30 (dates and times, every LocalNodes site, Tom):** US style with the timezone named, shown in each viewer's own timezone.
  - Full: "November 9, 2026 at 2:30 PM MST".
  - Short: "Nov 9, 2:30 PM MST".
  - Relative: "Ends in 3 days", with the full date on hover.
  - The shared date formats and helper (a Twig filter in `localnodes_platform` config/install) are platform work outside this lane. A todo tracks it, and Phase 25 templates use the format directly.
- **D-31 (Votes needed, V6):** Fraction buttons ⅓, ½ and ⅔ sit beside the field, each a share of the members who can vote. Each button fills in the rounded-up number. Nothing is preselected. The group-size line stays.
- **D-32 (safety-check length per group):** The organizer sets the Reality timeout at voting setup.
  - The field starts empty, with "1 hour" as a hint.
  - The minimum is 1 hour for every real group; only test groups may go shorter.
  - After setup it changes only through a passed vote (Phase 26 settings-by-proposal; noted on the Phase 26 todo).
- **D-33 (votes by group type, Tom):** Voting setup gets the setting "Give new members a vote automatically".
  - It defaults on for request and invite-only groups, and off for open groups, whose members go through the V8 queue. Tom chose these defaults himself, as a stated exception to "nothing preselected".
  - The planner picks the mechanism, for example a Safe-authorized Hats eligibility module or a narrow minting rule. Auto-grant must need no signature round per member, must be authorized by the Safe, and must give the host no power (Ostrom 7).
  - Fallback if no safe mechanism fits this phase: auto-grant puts the member in the queue already selected, and organizers get a notice. The plan reports which way it went.
- **D-34 (group managers propose):** Open Social group managers get the proposer role automatically, and lose it automatically when they stop being a group manager.
  - Both changes use the same mechanism or queue as D-33.
  - There is no extra setting in this phase.
  - Wording: "members with the proposer role (group managers and the fund's signers always have it)".
- **D-35 (V7):** Show which wallet confirmation the organizer is on: "Confirmation 2 of 3".
- **D-36 (canvas approval):** Tom approved Boards 1, 2, 5 and 8 as drawn, with the changes above. Boards 3, 4, 6 and 7 carry D-29 to D-35. **Board 9 (V10 fee limit) is still pending.**
  - Network: the site manager enables networks site-wide, and each group's fund sits on one network.
  - A vote is one member hat per person, not weighted.
- **D-38 (Board 9):** Board 9 (V10 fee limit) is approved as drawn, with the D-30 date format. **TA-1 is "approved with changes" for all nine boards.** Tom's later idea, that groups pay or contribute to their own network fees with a fee limit that grows with what they contribute, is filed as `.planning/todos/pending/2026-11-08-group-fee-sustainability.md`. Nothing changes in Phase 25. The relayer's spend cap stays per community, and no design may block a later per-group sub-cap.
- **D-39 (vote weight later):** In Phase 25 a vote stays one non-transferable member hat per linked wallet. The group's voting strategy is stored **as data** in the per-group voting settings record (D-13), as a strategy name plus params. It is not hard-coded, so a later phase can change it without a migration, and the settings codec builds Snapshot `strategies` from the record. Tom's reputation-weighted idea (weight by contributions, for example EAS attestations received, in the spirit of Colony) is filed as `.planning/todos/pending/2026-11-08-reputation-weighted-votes.md` for a later phase.
- **D-28 amendment (orchestrator, 2026-11-08, ORCH-INBOX answer (a)):** Proposer-hat changes for signers go through V8 queue rows:
  - when safe_governance sees from the chain that a signer is no longer an owner, a selected "Remove their proposing" row appears;
  - a new signer gets a selected "Let them propose" row;
  - organizers get a notice for both.
  The short window in which an ex-signer still holds the proposer role is accepted. A member who leaves the group with the proposer role gets one row that removes both roles in one batch. There is no R6 request to SSA.
- **D-33 resolution (orchestrator, 2026-11-08, ORCH-INBOX answer):** The fallback is confirmed. The setting is relabelled **"Add new members to the approval list automatically"**, with the same defaults as D-33. A new member who connects a wallet goes on V8 already selected, organizers get a notice, and organizers still approve with the fund's threshold. True auto-grant through a contract (a claims hatter with the member hat moved under a hatter hat) is a later-phase todo, after a contract review.
- **D-29 resolution (orchestrator, 2026-11-08, ORCH-INBOX answer (a)):** A recipient with no account on the site shows as "Pay to: An account outside the group", linked to a small recipient page under the proposal. That page shows the account ID with Copy ID and the public record link.
- **D-37 (routing):** Questions for the orchestrator go in `25-ORCH-INBOX.md` as dated entries. After writing one, the executor drops that thread and continues other work. No question goes up as a dialog in the executor pane.

### Claude's Discretion
These are for the researcher and planner:
- Module names and boundaries.
- The relayer container's stack (Node plus viem is the working assumption), its API, and how its cap is measured (per day or per month).
- How the approval queue batches mints.
- Reality.eth testnet values (timeout and cooldown of about 5 to 10 minutes, the minimum bond).
- The Snapshot strategy parameters: `hats-protocol-hat-id` or `single-vote-per-org`.
- How a WaaP member's vote signature reaches the hub (browser snapshot.js, or relayed by Drupal).
- How the proposal list is cached and synced from the hub.
- How the fork tests are set up.

</decisions>

<canonical_refs>
## Canonical References

**Downstream agents MUST read these before planning or implementing.**

### Phase scope
- `.planning/workstreams/v4/ROADMAP.md` § Phase 25: 7 success criteria and plan inputs (the connect-wallet and oSnap notes); § Notes line ~781 (research flag for Phase 25); line ~774 (the judges)
- `.planning/workstreams/v4/REQUIREMENTS.md`: GOV-01..04, UX-01, GAS-01, DES-01, DISP-04, WAAP-F3, NET-F1
- `.planning/gtm/OSTROM-CHECK.md`: rows 1, 2, 4 and 7 (Phase 25's Ostrom claims)
- `.planning/gtm/POSITIONING.md`: the localism segment, and the "no crypto terms" rule for funds and votes

### Research already done
- `.planning/research/SUMMARY.md` § "Snapshot + Zodiac (governance)", "Testnets, Kleros and existing DAOs", "Ostrom mechanisms" (Snapshot space control via the ENS controller, EIP-1271, Hats strategies, Reality.eth Arbitrator), and the WaaP Gas Tank findings (no testnets, so it's the reason for GAS-01)

### Phase 21 (depends on; still executing)
- `.planning/workstreams/v4/phases/21-real-safe-reads-balances/21-CONTEXT.md`: D-01 (kept client flows), D-04 to D-07 (registry), D-15 (network names only on organizer screens), D-23 (TM-34/35/36/43: signature and receipt verification, nonce), D-25/D-26 (read service, drafts), D-30 (shared EVM read package), D-31 (anvil forks, `.test` host), D-33 (`safe_version`)
- `.planning/workstreams/v4/phases/21-real-safe-reads-balances/21-LIVE-CHECK.md`: Run 1 results; the Run 1 Safe is Tom's; the kept flows that are off until their re-enable plans land
- `.planning/workstreams/v4/phases/21-real-safe-reads-balances/21-RESEARCH.md` and `21-PATTERNS.md`
- `html/modules/custom/localnodes_platform/modules/localnodes_web3/config/install/safe_smart_accounts.network.*.yml`: registry entries with empty `contracts.reality/hats/eas/arbitrator`

### Design contract
- `.planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-UI-SPEC.md`: Parts 1–7 binding; Part 3 "Test network"; Part 4 "Results bar (votes)"; Part 6 copy table (lines ~398–399); Part 7 "Proposals and voting (25, 26, 28)" (line ~430)
- `.planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/`: the axe-core/Playwright harness

### Security
- `docs/security/THREAT-MODEL.md`: the published threat model. Phase 25 adds rows for the relayer key, the allowlist, wrong Reality answers and the hat-mint authority (the plan proposes them; the orchestrator reconciles)

### Pending todo (reviewed, not folded)
- `.planning/todos/pending/2026-11-06-explore-codifying-rules-and-hierarchies.md`

</canonical_refs>

<code_context>
## Existing Code Insights

### Reusable Assets (on Phase 21's `21-real-reads` branches; read-only for Phase 25 until 21 closes)
- `repos/safe_smart_accounts/src/Rpc/EthRpcClient*`: JSON-RPC reads. They take `RpcEndpointInterface` and are moving to a shared EVM package (D-30).
- `src/Abi/AbiEncoder`, `AbiDecoder`: encoding calls to Hats, Reality and the module.
- `src/Service/ReceiptVerifier`, `ReceiptStatusUpdater`: server-side receipt confirmation, for GOV-04 "executed only after the receipt".
- `src/Service/SignatureVerifier`: server-side Safe signature checks, for the D-05 mint-approval queue.
- `src/Service/SafeReader` (`SafeReaderInterface`), `SafeSnapshotService`: owners, threshold and nonce.
- `src/Entity/SafeNetwork` + `src/Network/NetworkRegistry`: per-network contract addresses (add Reality, Hats, Arbitrator, ENS, MultiSend).
- `src/Safe/CanonicalDeployments`: per-version canonical addresses (a pattern to copy for Zodiac and Hats).
- The T5 propose form and Phase 21 D-26 drafts (`PrivateTempStore`): the payment-proposal builder.
- `src/Ui/PaymentView`, `SafeUi`, and the receipt panel pattern ("Setting up the group fund").
- `group_treasury`: the Group ↔ Safe relation (`GroupSafeAccount`). The Group page tab sits next to the treasury tab.

### Established Patterns
- Owned modules are edited in `repos/<module>` git clones, on local branches. New generic modules follow the same pattern (D-03).
- Install-time config goes in module `config/install` or a `hook_install()`.
- Guard tests prove themselves with planted violations (Phase 21 D-14). Add one each for the relayer allowlist and for "no literal addresses".
- Client-side wallet code is Drupal behaviors plus vanilla JS, with no new framework or build step (21 D-01c).

### Integration Points
- Group join and leave events in Drupal feed the D-05 approval queue.
- Provisioning (`.github/workflows/provision-instance.yml`, `docker-compose.yaml`, `docker/entrypoint.sh`) gains the relayer container and the per-instance key secret.
- `.ddev/` on desktop-dev needs a relayer service.

</code_context>

<specifics>
## Specific Ideas

- A proposal page leads with what it does in one sentence ("Pays 200 USDC to the Garden Tools Fund"), then the detail, then the vote (22-UI-SPEC Part 7).
- A list badge reads Open ("Ends in 3 days"), Passed, Didn't pass or Carried out.
- If a member has no wallet linked, the first vote shows "Connect a wallet to vote" with the beta9 button, not an error.
- Settings set by the organizer at setup are stated in plain words: "Needs 30% of members to vote; voting lasts 3 days; any member can propose."

</specifics>

<deferred>
## Deferred Ideas

- **oSnap (UMA Optimistic Governor):** a mainnet candidate under NET-F1. The real-stablecoin bond is Tom's spending call at that point.
- **A WaaP Gas Tank replacing the relayer** (WAAP-F3): once LocalNodes is on a mainnet L2.
- **Sponsoring the Safe deploy itself:** stays organizer-paid in Phase 25.
- **Settings only changeable by a proposal:** Phase 26.
- **The community dispute panel arbitrator:** Phase 30, swapped in by a proposal.

### Reviewed Todos (not folded)
- **Explore codifying written rules and hierarchies** (charter → settings; Subgroup ↔ Hats): not folded. It gets its own `/gsd-explore`. Phase 25 leaves the seam described in D-13.

</deferred>

---

*Phase: 25-group-governance-snapshot-zodiac-hats*
*Context gathered: 2026-11-06*
