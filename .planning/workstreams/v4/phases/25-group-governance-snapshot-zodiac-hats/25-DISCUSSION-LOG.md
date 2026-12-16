# Phase 25: Group Governance (Snapshot + Zodiac + Hats) - Discussion Log

> **Audit trail only.** Do not use as input to planning, research, or execution agents.
> Decisions are captured in CONTEXT.md — this log preserves the alternatives considered.

**Date:** 2026-11-06
**Phase:** 25-group-governance-snapshot-zodiac-hats
**How:** The planner sent one batched SendMessage (25-Q1 to Q12) to the orchestrator, fresh3-64, and the orchestrator ruled on all of them. Q2 went on to Tom.
**Areas discussed:** relayer key home, pilot organizer, oSnap vs Reality, siwe_login beta9 ownership, code home, hat-mint authority, interim arbitrator, judge network, who sends on-chain steps, rules/hierarchies todo, proposal kinds, space ENS/setup

---

| Q | Options | Recommended | Ruling |
|---|---|---|---|
| Q1 Relayer key home | A separate container per community; B PHP signs, as an exception to the rule; C paid relay (Gelato) | A | **A** (orchestrator). The hosting cost goes in the plan; real-money funding is Tom's call |
| Q2 Pilot organizer (not Tom) | Tom names a person, or a second operator WaaP account | Ask Tom; plan as a checkpoint | **To Tom.** Plan it as `checkpoint:human-action` "pilot organizer (not Tom)"; don't block planning |
| Q3 Execution path | A Snapshot → Reality.eth → Zodiac Reality; B oSnap on forks | A | **A.** oSnap recorded as a NET-F1 mainnet candidate |
| Q4 siwe_login beta9 | Phase 25 owns it as wave 1 / someone else owns it | Phase 25 owns it | **Not Phase 25.** Phase 19 resumed beta9 on desktop-dev (`siwe-beta9`). It's an external dependency |
| Q5 Code home | A new generic drupal.org-style modules; B inside localnodes_web3 | A | **A.** Local branches; publishing waits for Tom |
| Q6 Hat-mint authority | Safe-authorized approval queue, with the relayer as gas payer only | as rec | **Rec** |
| Q7 Interim arbitrator | Reference Arbitrator owned by the Group Safe; GOV-02 partial | as rec | **Rec** |
| Q8 Judge network | Ethereum Sepolia judge; Base Sepolia via tests | as rec | **Rec**, with a note for Phase 30 (Kleros needs Base Sepolia) |
| Q9 Who sends on-chain steps | Relayer sends addProposal, submitAnswer and executeProposal; Safe execs sponsored; deploy organizer-paid | as rec | **Rec**, plus: spell out that the host's answer has no special weight, and the daily wrong-answer alert must reach organizers |
| Q10 Rules/hierarchies todo | Don't block; store settings as one structured record; minimal Hats tree; own /gsd-explore | as rec | **Rec** |
| Q11 Proposal kinds | Payment plus plain decision in our UI; For/Against/Abstain; organizer must choose settings | as rec | **Rec** |
| Q12 Space ENS and setup | Relayer registers ENS with the Safe as owner; no admins; Safe EIP-1271 settings | as rec | **Rec**. If the hub refuses EIP-1271, go back to the orchestrator before planning around it |

Also from the orchestrator: Phase 21 isn't closed, so don't touch safe_smart_accounts or group_treasury. The carried-forward items were confirmed.

## Claude's Discretion
Module names and how the code splits, the relayer stack and API, how the cap is measured, how mints are batched, Reality testnet values, Snapshot strategy parameters, the route for vote signatures, hub sync and caching, and the fork-test setup.

## Deferred Ideas
oSnap (NET-F1), WaaP Gas Tank (WAAP-F3), sponsored Safe deploy, settings that only a proposal can change (Phase 26), the community panel arbitrator (Phase 30), the rules/hierarchies explore.

## Follow-up from Tom (via the orchestrator, 2026-11-06)
- Modules: build them to drupal.org contrib standards from day one (coding standards, phpcs/phpstan, README, composer.json, own tests, GPL-2.0-or-later, no agent files). Publishing still waits for Tom.
- Pilot organizer: not a blocker. Criterion 7 is met by a dedicated CI-secret test-operator wallet (the Synpress plan, 21-39..46) that Tom creates with one command. No Claude session sees its seed. The real human organizer moves to Phase 35.
