# Phase 25: governance framework comparison

Checked 2026-11-07 against primary sources (repos, release pages, deployment files, docs and audit lists). This is research only. No plan was changed.

**Answer: keep the current plan (Snapshot + Zodiac Reality + Hats on the Group Safe) for Phase 25.** Nothing else clearly beats it on our constraints today.

- **Aragon OSx** moves the money out of the Safe and has no Hats support. Its gasless voting runs only on ZKsync.
- **Moloch v3 (Baal)** keeps the Safe and has proper member-share quorum. But its contracts have had no commits since June 2024, its app is "packed away in the attic", it isn't deployed on Base Sepolia, and any member can rage-quit with their share of the fund. That last point is a poor fit for a tenant or neighbourhood fund.
- **Snapshot X** (Snapshot's on-chain version) is the one serious rival.
  - It executes straight from the Safe with no Reality.eth answer window, so the wrong-answer risk and its watcher go away.
  - It has a self-hostable gasless relayer and is deployed on Sepolia, Base Sepolia, Base and Ethereum.
  - But it has no Hats voting strategy. We would have to write and audit one, and replanning now costs about 2–3 days on the critical path.

**Recommendation:** keep (a) now, and spend about one spare relayer-lane day on a forks-only Snapshot X spike. Switching later costs about 6–9 plan-days, and most of Phase 25's work carries over.

Two findings change the current plan's inputs:

- **oSnap is out.** UMA's docs title the page "oSnap (Deprecated)", with support ending 2025-12-15. This settles the ROADMAP's "re-decide oSnap versus Reality.eth" input: Reality.eth stays.
- **Snapshot's off-chain code has moved, not died.** The `snapshot-hub` repo now says "Moved to sx-monorepo". `snapshot-strategies` was archived on 2025-08-22, and the strategies, Hats ones included, now live in `score-api`. The testnet hub answered a live query today.

Marked **UNVERIFIED** below where a primary source could not be opened. GitHub's API rate-limited us partway through, so some dates came from repo pages instead.

---

## The constraints, in short

1. Members never pay gas (a sponsor or relayer counts).
2. The group fund stays a Safe, or the cost of leaving it is stated.
3. The group controls its own rules, with no single admin key.
4. Quorum is a share of members.
5. Roles come from Hats or an equivalent.
6. The Drupal wrapper hides the crypto, so we judge the wrapper's work, not the native UI.
7. Sepolia and Base Sepolia now, a mainnet later.
8. Licence.
9. Maintenance health.
10. Dependence on a vendor or hosted service.
11. AI stays advisory (D-lineage).
12. Fits both tenant and neighbourhood groups and guild-style groups such as Raid Guild.

## Scorecard

✓ = meets, ~ = partly or with our own work, ✗ = fails.

| | (a) Snapshot + Reality + Hats | (b) Aragon OSx | (c) Baal (Moloch v3) | (d1) Snapshot X | (d2) OZ Governor + Zodiac module |
|---|---|---|---|---|---|
| 1 No member gas | ✓ off-chain votes; our relayer sends Reality steps | ✗ only on ZKsync (Toucan v2); Vocdoni plugin is rc-only | ✓ `submitVoteWithSig`, relayer pays per vote | ✓ Mana relayer (self-hostable) or ours | ✓ `castVoteBySig`, relayer pays per vote |
| 2 Fund stays a Safe | ✓ | ✗ funds move to the DAO contract | ✓ Zodiac module on an existing Safe | ✓ Avatar execution strategy = Zodiac module | ✓ Zodiac module |
| 3 No single admin key | ✓ Safe owns space, module, top hat | ~ DAO governs its plugins; core upgrades by Aragon's management DAO | ~ yes, unless a manager shaman is set at summon | ✓ space and strategy owned by the Safe | ✓ |
| 4 Quorum = share of members | ~ absolute vote count (D-15) | ~ only token voting with 1 token per member | ✓ with 1 share each | ~ absolute count | ✓ quorum fraction, 1 token per member |
| 5 Hats roles | ✓ `hats-protocol-*` strategies exist | ✗ none found | ~ hats-baal-shamans (no audit found) | ✗ must write and audit a strategy | ✗ needs a hat-gated vote token |
| 7 Sepolia / Base Sepolia / mainnet | ✓ / ✓ / ✓ | ✓ / ✗ / ✓ | ✓ / ✗ / ✓ | ✓ / ✓ / ✓ | deploy your own |
| 8 Licence | MIT, LGPL-3.0, GPL-3.0, AGPL-3.0 | AGPL-3.0 | MIT in source (GitHub says GPL-3.0) | MIT | MIT, LGPL-3.0+ |
| 9 Health | Snapshot active; Reality module last released 2022 | active, audits to 2026 | dormant since 2024-06 | active, audited 2023 and 2025 | OZ very active; module old |
| 10 Hosted dependence | Snapshot hub (self-hostable) | Aragon app (contracts work alone) | none for contracts | none required (indexer self-hostable) | none |
| 12 Fit for both group types | ✓ | ~ | ~ guilds yes; rage quit hurts shared funds | ✓ | ✓ |

AI stays advisory under every option. None of them lets an AI execute anything. Votes and the Safe decide, so constraint 11 doesn't separate them.

---

## (a) The current plan: Snapshot + Zodiac Reality + Hats on a Safe

Members sign votes off-chain for free. A passed proposal is posted to Reality.eth, which our relayer answers from its own hub read. After a timeout and cooldown, the Zodiac Reality module on the Safe executes it. Hats decides who votes and who proposes, and the Group Safe wears the top hat.

**Health:**
- `snapshot.js` v0.18.0 was released 2026-10-29. Hub code now lives in `sx-monorepo/apps/hub` (MIT), and the old `snapshot-hub` repo reads "Moved to sx-monorepo".
- Voting strategies moved from the archived `snapshot-strategies` into `score-api`. `hats-protocol-hat-id`, `hats-protocol-hat-ids`, `hats-protocol-single-vote-per-org` and `hats-strategy` are all there.
- The testnet hub (`testnet.hub.snapshot.org`) answered a spaces query on 2026-11-07.
- The SafeSnap/Reality plugin is still documented, but under the docs' "v1-interface" section. That matters little to us, because our own screens replace Snapshot's UI.
- Zodiac Reality module (now `zodiaceco/zodiac-module-reality`): LGPL-3.0, last release v2.0.0 in 2022-08, last push 2025-02, G0 Group audit in 2021-09. It is stable but quiet.
- Reality.eth: GPL-3.0, pushed 2026-10-30. RealityETH-3.0 is deployed on Sepolia (`0xaf33…49CA`), on Base Sepolia (`0x86b6…91CB`, bytecode checked), and on Base and Ethereum.
- Hats v1: AGPL-3.0, same address on every chain (`0x3bc1…d137`), audited by Trust Security (2023-02) and Sherlock (2023-05). It is in the docs for Sepolia and Base. On Base Sepolia the bytecode exists, but that chain isn't in the docs list.

**Weak spots:**
- Quorum is a vote count, not a share; D-15 shows the member count beside it.
- The short Reality timeout is a real risk window. The plans cover it with the relayer's wrong-answer watcher (25-08) and alerts (25-25).
- We depend on Snapshot's hub (the testnet hub now, mainnet later). The hub is MIT and can be self-hosted, but running our own would be new ops work.

**What the wrapper must do:** everything Phase 25 already plans. That covers EIP-712 vote envelopes, Safe-signed space settings, ENSv2 name, Reality steps, the hub mirror, and hat mints.

## (b) Aragon OSx

- **Health and licence:** active and well audited. v1.4.0 was released 2025-04-02. There are Halborn audits from 2023 to 2025, plugin re-audits in 2026, and new chains added in 2026. Licence AGPL-3.0.
- **Treasury:** a DAO holds its money in its own contract. There is no Safe-as-treasury mode. The new "Safe owner" condition only limits a permission to a Safe's owners. Leaving the Safe means moving every asset to the DAO address, one transfer per asset. Treasury code in Phase 21 (`group_treasury`, `safe_smart_accounts`) would stop applying.
- **Gas:** Aragon's own gasless voting is in the Toucan v2 / multichain plugin and runs on ZKsync only (Aragon blog, 2024-10). `@vocdoni/gasless-voting` exists only as 0.0.1 release candidates with Rinkeby examples, and it needs the Vocdoni network. We found no relayed-vote path such as `castVoteBySig` in token voting or multisig.
- **Quorum:** the multisig plugin is N-of-M approvals with no percentage, and address-list voting is deprecated. A share of members needs token voting with one token per member.
- **Roles:** no Hats integration found; roles come from Aragon's permission manager.
- **Chains:** the official address list has Sepolia, Base and Ethereum, but **not Base Sepolia**.
- **Organisation:** the Aragon Association announced its dissolution in 2023-11 (secondary reports, primary post not opened, UNVERIFIED). Engineering continues under the aragon org.

**Verdict:** it fails constraints 1, 2 and 5, and misses one testnet. Not a fit.

## (c) Moloch v3 / Baal (DAOhaus)

- **Architecture:** a Zodiac module on the Safe, so the Safe stays the fund. It can attach to an existing Safe: summon with the Safe's address, then the owners enable the module.
- **Voting and gas:** voting is on-chain. `submitVoteWithSig` (EIP-712) lets a relayer pay for each vote, and anyone can call `processProposal`.
- **Quorum:** a true share. Yes votes must reach `quorumPercent` of total shares, so with one share per member it is a share of members.
- **Roles:** Hats roles come through `Hats-Protocol/hats-baal-shamans` (MIT; onboarding mints shares to hat wearers, last push 2024-05). We found no audit for it (UNVERIFIED).
- **Health is the problem:**
  - No tags or releases. npm `@daohaus/baal-contracts` 1.2.18 is from 2024-06-11, and that was also the last commit.
  - The audits (Hacken 2022-08, Quantstamp 2022-10) predate the 2024 factory change.
  - The DAOhaus monorepo README says it "has been packed away in the attic — not actively maintained".
  - Deployments exist for Sepolia, Base and Ethereum, but not Base Sepolia.
  - Licence: GitHub shows GPL-3.0 but `Baal.sol` says MIT.
- **Fit:**
  - `ragequit` lets any member burn shares and leave at any time with a pro-rata cut of the fund, with no vote. That suits guilds (Raid Guild's home turf) but works against a tenant group's shared reserve.
  - A manager shaman set at summon can mint shares without a vote, so the summon must be checked.
  - Each vote costs gas on-chain, paid by the community's sponsor.

**Verdict:** best on quorum, worst on maintenance, and risky for shared funds. Not a fit now.

## (d) Others

### (d1) Snapshot X (on-chain Snapshot, `snapshot-labs/sx-monorepo`)

- **What it is:** a space contract per group. Votes are on-chain but gasless through Snapshot's Mana relayer (`apps/mana`, "Transaction relayer for gasless voting"), and anyone can run it. Our own relayer could also submit the signed votes.
- **Execution:** the `AvatarExecutionStrategy` executes a passed proposal directly from the Safe as a Zodiac module. There is no oracle question, bond, timeout or arbitrator.
- **Quorum:** `SimpleQuorumExecutionStrategy` counts For + Abstain against an absolute `quorum`, changed only by the owner (our Safe).
- **Chains:** deployment files exist for Sepolia, Base Sepolia (checked: `AvatarExecutionStrategyImplementation 0xecE4…5e42` and others), Base and Ethereum.
- **Licence, audits, activity:** MIT. Audited by ChainSecurity (2023-07) and Cairo Security Clan (2025-06). The monorepo was pushed today.
- **The gap is roles.** The voting strategies are whitelist, Merkle whitelist, OZ Votes, Comp and vanilla (testnet only). No Hats strategy exists, so we would write one (`getVotingPower` returning 1 for a wearer of the member hat), whitelist it in the space, and audit it before mainnet. A whitelist or Merkle strategy updated by the Safe could stand in. Membership changes already need a Safe transaction under D-05, but the strategy-update mechanics are UNVERIFIED.
- **What changes for the wrapper:**
  - Reality steps, the bond, the arbitrator, the wrong-answer watcher and the ENSv2 name all go away.
  - The relayer submits votes and one execute call.
  - Screens read from the chain or a self-hosted indexer instead of the hub.

### (d2) OpenZeppelin Governor + Zodiac OZ Governor module

- **Pieces:** OZ `Governor.sol` is MIT and has `castVoteBySig`, so relayed votes work. `GovernorVotesQuorumFraction` gives quorum as a share of a votes token. `zodiaceco/zodiac-module-oz-governor` (LGPL-3.0+, G0 Group audit) executes on a Safe.
- **What we would build:**
  - A non-transferable one-per-member votes token, minted only to hat wearers. That token is our own contract to audit.
  - A Governor and token per group, deployed by us.
- **Hosted options:** Tally and Agora are hosted UIs only (not checked this session); we wouldn't use them.

**Verdict:** a clean fit on quorum, with more custom Solidity than Snapshot X.

Others ruled out in one line:
- Zodiac Roles is permissions, not voting.
- oSnap is deprecated (see the top).

---

## Effort against the accepted plan (about 19.5 plan-days)

| Option | Plans that survive (some edited) | Plans dropped or redone | New work | Rough plan-days |
|---|---|---|---|---|
| (a) keep | all 29 | — | — | **19.5** (as accepted) |
| (d1) Snapshot X now | 25-01, 25-02 (new vectors), 25-04, 25-05, 25-09, 25-10, 25-11, 25-14, 25-15, 25-16 (new codecs), 25-17 to 25-23, 25-24 (simpler), 25-26 to 25-29 | 25-03 (hub smoke, becomes a space-deploy smoke), 25-06 (ENS part dropped), 25-07 (becomes one execute call), 25-08 and 25-25 (watcher and alerts dropped), 25-13 (hub mirror becomes chain or indexer reads) | Hats voting strategy contract and tests, space-deploy codec, re-research and replan (about 2 days), outside audit before mainnet | **about 18–21**, plus 2–3 days of calendar slip for replanning and a new D-24 smoke |
| (c) Baal | relayer core (25-04, 25-05, 25-09, 25-10), 25-11, 25-14, 25-15, 25-17, 25-20 (with shaman), screens 25-21 to 25-23 rewritten, 25-26 to 25-29 | all Snapshot, ENS, Reality and watcher work (25-03, 25-06 to 25-08, 25-12, 25-13, 25-24, 25-25) | summon and enable codecs, Base Sepolia deployment of our own, shaman review, rage-quit product decisions | **about 17–20**, with contracts nobody maintains |
| (b) Aragon | relayer core only | most of the Drupal lane, plus Phase 21's treasury fit | treasury migration, own gasless path, roles without Hats | **about 25+**; fails constraints anyway |

These numbers are rough: they scale each plan's share of the 19.5 days, not a fresh estimate.

## Cost of switching later if we keep (a) now

Most of Phase 25 carries over to Snapshot X or OZ Governor unchanged:
- the Group Safe;
- the Hats tree and Safe-approved member mints (25-16 codecs for Hats, 25-20);
- the sponsor relayer and its cap, allowlist and registration (25-04, 25-05, 25-09);
- `gas_sponsor`;
- the SSA/GT changes R1–R5;
- the setup approval and runner screens;
- the accessibility work.

**What changes per group:** one Safe transaction disables the Reality module and enables the new execution strategy. A new space is deployed, and Drupal's governance entities and the vote, carry-out and alert screens are re-pointed.

**Our estimate: about 6–9 plan-days later.** Past Snapshot proposals stay readable on the hub as history. Moving now costs about as much as moving later, but moving now also delays the critical path.

## Recommendation

**Keep (a) for Phase 25 as planned.**

- It is the only option that meets all of "no member gas", "fund stays a Safe", "Safe-owned rules" and "Hats roles" today without new Solidity. Every part is live on both testnets.
- Its two known weak points are already handled in the plans:
  - quorum as a count beside the member count (D-15);
  - the short Reality window, through the relayer watcher plus alerts (D-16).

**Add one forks-only Snapshot X spike** in spare relayer-lane time (about 1 plan-day). It would deploy a space with a small Hats voting strategy and the Avatar execution strategy against a forked Safe, and measure the relayer's gas per vote. This adds no plan to the critical path.

**What would change this recommendation:**

- **Switch to Snapshot X now** if any of these turns out true:
  - an audited Hats voting strategy for Snapshot X already exists;
  - Snapshot announces an end to SafeSnap/Reality support in the hub, or retires the testnet hub;
  - the orchestrator rates the Reality answer window (a wrong yes plus a missed challenge moves money) as unacceptable for mainnet even with the watcher.
- **Move to OZ Governor (d2) or Baal (c)** if quorum as a true share of members becomes a hard requirement rather than D-15's count. Prefer OZ, because it is maintained.
- **Re-weigh (a)** if a security issue is found in the Zodiac Reality module (last audited 2021, last released 2022).
- **Drop the spike** if mainnet gas per on-chain vote, paid by the sponsor, is too costly for small groups. Off-chain votes in (a) cost nothing.

## Sources

- Snapshot:
  - https://github.com/snapshot-labs/snapshot-hub ("Moved to sx-monorepo")
  - https://github.com/snapshot-labs/sx-monorepo
  - https://github.com/snapshot-labs/snapshot.js
  - https://github.com/snapshot-labs/snapshot-strategies (archived 2025-08-22)
  - https://github.com/snapshot-labs/score-api/tree/master/src/strategies/strategies (Hats strategies)
  - https://docs.snapshot.box/v1-interface/plugins/safesnap-reality.md
  - testnet hub query at https://testnet.hub.snapshot.org/graphql
- Snapshot X:
  - https://github.com/snapshot-labs/sx-monorepo/tree/master/contracts/sx-evm/deployments (base-sepolia.json read)
  - `SimpleQuorumExecutionStrategy.sol`
  - https://docs.snapshot.box/snapshot-x/protocol/audits.md
  - https://docs.snapshot.box/snapshot-x/protocol/voting-strategies.md
  - https://docs.snapshot.box/snapshot-x/services/mana.md
  - https://docs.snapshot.box/snapshot-x/user-guides/safe-execution-setup.md
- Zodiac:
  - https://github.com/zodiaceco/zodiac-module-reality
  - https://github.com/zodiaceco/zodiac-module-oz-governor
- Reality.eth: https://github.com/RealityETH/reality-eth-monorepo (deployments 11155111 and 84532)
- Hats:
  - https://github.com/Hats-Protocol/hats-protocol
  - https://docs.hatsprotocol.xyz/for-developers/hats-security-audits.md
  - https://github.com/Hats-Protocol/hats-baal-shamans
- UMA: https://docs.uma.xyz/developers/osnap ("oSnap (Deprecated)")
- Aragon:
  - https://api.github.com/repos/aragon/osx/releases
  - https://raw.githubusercontent.com/aragon/osx/main/npm-artifacts/src/addresses.json
  - https://github.com/aragon/protocol-doc
  - https://github.com/aragon/conditions
  - https://blog.aragon.org/gasless-voting-onchain/
  - https://www.npmjs.com/package/@vocdoni/gasless-voting
- Baal:
  - https://github.com/HausDAO/Baal (branch `feat/baalZodiac`, `deployments/`, `audits/`)
  - https://registry.npmjs.org/@daohaus/baal-contracts
  - https://github.com/HausDAO/monorepo
- OpenZeppelin:
  - https://github.com/OpenZeppelin/openzeppelin-contracts/blob/master/contracts/governance/Governor.sol
  - `extensions/GovernorVotesQuorumFraction.sol`

UNVERIFIED items:
- the Aragon Association dissolution post (secondary sources only);
- the Spearbit Aragon review;
- an audit of hats-baal-shamans;
- Base Sepolia deployments of Aragon and Baal outside their official lists;
- whether the new Snapshot app still ships the SafeSnap plugin (we don't use it);
- the mechanics of updating a Snapshot X whitelist strategy;
- Tally and Agora details.
