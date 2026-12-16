# Governance design vs. Ostrom's 8 design principles

Re-planned 2026-11-04 for full scope. Target: **8 of 8 as built**, re-scored with evidence at the rung 2 gate (Phase 35).

**Short answer:** Every principle now has a phase that builds it, and each is checked in code or by a test, not left to written policy. Principle 3 relies on one new contract (a Safe fallback handler), which you approved on 2026-11-04, with an outside security review planned in. Principle 6 now has Kleros as the last appeal, built and tested on Base Sepolia, the one testnet with every part. Communities that connect existing governance (Phase 31) get an honest per-principle report instead of a guaranteed 8 of 8, because their rules are their own.

**Source:** Elinor Ostrom, *Governing the Commons* (1990), Table 3.1, p. 90. The principle names below are my paraphrase of that table. Check them against a copy before quoting them publicly.

## The table

| # | Principle (paraphrased) | How v4.0 builds it | Phase | As planned |
|---|---|---|---|---|
| 1 | **Clear boundaries.** Who's in, and what the shared resource is | Members are Group members wearing the Group's member hat (Hats Protocol) through a SIWE-linked wallet. The resource is the Group Safe plus the Group's documents | 25 | **Pass** |
| 2 | **Rules fit local conditions** | The organizer sets quorum, voting period, proposer rule, sanction ladder and community threshold at setup. There are no hard-coded defaults | 25, 28, 29 | **Pass** |
| 3 | **Members make the rules**, enforced | The Group Safe owns the space's ENS name, the space has no admins, and the Safe signs a settings change only after a passed proposal (an on-chain-approved message plus a fallback handler that rejects signer-only signatures; approved 2026-11-04, outside security review before use) | 26 | **Pass**, pending the review and a check that Snapshot accepts the signature |
| 4 | **Monitoring** by members | Proposals, votes, Safe transactions, balances, attestations, sanctions and dispute outcomes are public. Each daoURI publishes Safe owners and space controllers | 25, 27, 33 | **Pass** |
| 5 | **Graduated sanctions** | Each Group's own ladder: a warning and a timed mute (expiring Drupal role), a timed loss of proposal rights (proposer hat), and removal only by member vote (member hat removed, off the voter list). Each step is an expiring, revocable EAS attestation, and moderators are elected for fixed terms | 29 | **Pass** |
| 6 | **Conflict resolution**, cheap and local | A dispute form, a panel drawn at random from a pre-committed block's RANDAO value (anyone can re-check it), the decision recorded as an attestation, appeal to a community panel, and Kleros as the last appeal wherever the network has it (tested now on Base Sepolia: the court on Ethereum Sepolia rules, and the ruling relays back) | 30 | **Pass** |
| 7 | **Right to organize recognized**, checked in code | Provisioning and connecting both refuse, and a daily check alerts, if the host holds any Safe, space, ENS, Hats or Moloch power at either layer. One-click export, and an exit drill proves the community runs without the host. Host keys are operator keys, separate from Tom's member wallet | 25, 28, 31, 32 | **Pass** |
| 8 | **Nested enterprises** | A community Safe owned by the Group Safes, a community vote with one vote per Group where each Group's vote is decided by its own members' proposal, execution through the community Safe, and the community daoURI listing the Groups | 28, 33, 34 | **Pass, one level.** Further layers (region of communities) are specced in rung 3 |

## Caveats to keep honest

- **ERC-4824 has no parent/sub-DAO field**, so the nesting is readable (Groups listed by Safe address and daoURI) but not machine-typed. It's documented as a LocalNodes convention.
- **The random panel draw** uses `prevrandao`, so a validator could in theory bias one block. That's acceptable for a member panel, and it's noted in the threat model.
- **Principle 3:** if the outside review finds a problem that can't be fixed, or Snapshot won't accept on-chain-approved Safe signatures, the gate re-scores principle 3 as partial unless something better is found.
- **Connected communities (Phase 31):** a guild that brings its own Safe, Hats tree, Snapshot space or Moloch v3 DAO keeps its own rules. LocalNodes computes an "as reported" Ostrom score from on-chain facts (for example, Moloch v3 ragequit counts toward exit rights, and missing sanctions or arbitration count as gaps) and offers its sanction and dispute features alongside. The 8 of 8 target applies to governance LocalNodes creates.
- **Networks:** nothing here is tied to Sepolia. Every address, chain and arbitrator is per-community config, so the same design runs on whatever network(s) the federation launches on.
