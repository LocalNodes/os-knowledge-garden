# Project Research Summary

**Project:** LocalNodes (Drupal / Open Social distribution, opt-in web3 layer), milestone A1.0 "Architecture for every kind of group", architecture workstream
**Researched:** 2026-11-24
**Confidence:** MEDIUM overall (discuss and research only; no product code, no transactions, no accounts)

> Written by `gsd-research-synthesizer` from STACK, FEATURES, ARCHITECTURE and PITFALLS in this folder. The runtime refused the subagent's write of this file name, so the lane lead persisted the returned document (GSD #222 self-heal), lightly condensed (the per-phase pitfall lists and the full source list are in the four input files). Owner rulings are quoted from `../MILESTONE-ASSUMPTIONS.md` section 1 and never presented as open. OWNER = his to decide; LANE REC = a recommendation that binds nobody.

## Executive Summary

One site hosts houses, market vendors, maker spaces, meetup chapters, guilds and giving projects without a code fork per kind. The research agrees on the shape: one Drupal group type (`flexible_group`), a per-group record holding kind, template id and feature switches, a short shared role catalogue renamed per kind, and money moving through one door. Every design must work with web3 off (A9), the default site.

LANE REC: one group type, a second type only with a written reason (K1 with K3 as escape hatch); Drupal group roles as source of truth and Hats as a reconciled mirror; every payment behind one front door with a server-checked decision reference and an amount (S1); funding rounds on our own pages once the network is chosen; the directory as its own entity with an optional link to a Group; the Community Safe as the fund of the everyone-group (H1), with a separate-owner fallback (H2). Two decisions gate the design and are his: the kinds model (his lean is toward types) and one way to spend.

## Cross-Cutting Flags

1. **Drupal 10 end of life on 2026-12-09.** Open Social 14.0.0 still requires core `^10.6.19`; `search_api_solr` 4.4.0 and Group 4 need Drupal 11. A risk for every milestone; raise with the chief. (STACK, V)
2. **EAS is not in the official deployments for Gnosis.** The anchor is an adapter: EAS where officially deployed, plain calldata everywhere. (STACK, V)
3. **The pinned SignatureVerifier rejects contract signatures** (v=0) and approved hashes (v=1): a Group Safe cannot co-sign as a Community Safe owner through our site. Fix by `approveHash` (recommended) or EIP-1271. (STACK, ARCHITECTURE 6.4, PITFALLS CS2, V)
4. **A second group type escapes the private-group guard** (PITFALLS K1, critical): `localnodes_platform.module:191-194` and `PrivateHouseQuerySubscriber.php:62-78` recognise only `closed_group`, `secret_group` or `field_flexible_group_visibility` = members. Fail closed; one privacy service for every consumer. (V)
5. **D18 on web3-off sites:** no wallets, so no signed responses and no anchor; the record is a hash-chained site record and must never be called on-chain. (STACK, FEATURES, ARCHITECTURE)
6. **Disagreement (reported, not resolved):** STACK rejects batching fingerprints across decisions as contradicting D18; PITFALLS and ARCHITECTURE treat a periodic batch as an owner option that reduces timing and count leaks. Until he says otherwise: one fingerprint per closed decision.
7. **Two privacy forks for him:** member hats are public on chain, so private-group rosters could be read from wearer lists (PITFALLS R2, wearer visibility unverified); public decision signatures publish signer addresses.

## Key Findings

### Recommended Stack
Mostly extensions to our own modules; libraries already present (keccak, elliptic-php, brick/math, php-jwt, http-client, drupal/address; viem in the relayer).
- `flexible_group` plus per-group kind data; a new `group_template` config entity beside `community_template.*`.
- Drupal group roles for every site; Hats v1 core, HatsModuleFactory v0.7.0, MultiClaimsHatter v0.2.0 (reviewer is his) where web3 is on.
- Safe 1.4.1; no move to 1.5.0 this milestone.
- An EIP-712 hasher in `siwe_login`; WaaP typed-data verifiability unverified (spike S1).
- Anchor adapter: EasAnchor where official, CalldataAnchor default.
- Own QF in PHP (brick/math); Allo, Octant, Giveth and Gitcoin rejected.
- `localnodes_directory` content entities.
- A public manifest per site; hub pull through `localnodes_import`; shared pair deferred.
- Do not add: Hats Signer Gate v2 (locks owners, clashes with the handover), Hats SDKs, `hats-protocol-single-vote-per-org` (subgraph), Safe Transaction Service, drupal/subgroup, ggroup until G7 unparks, Group 3.x/4.x, drupal/activitypub for sharing.

### Expected Features
Comparables that serve many purposes use one container with switchable features (Open Collective, Loomio, Circle, Mighty Networks). Decisions without money are table stakes elsewhere and are our biggest gap (votes need a fund today; consensus designed, not built).
- **Floor on a web3-off site:** kinds and templates with switches; few roles per group, renamed per kind; library with per-item audience; events; consensus decisions with no fund; public pages only for signed-out visitors; directory entries per N1-N4.
- **Should have:** one way to spend with amounts and decision references; allowance off at $0 (F24, ruled); staged decision methods; per-kind wording via mockup; round participation as a project page; claimable and term-limited roles later.
- **Defer:** running a real-money round (network); signed record and anchor on web3-off sites; shop payments (his); bounty payouts (through the one door); nesting (G7); reputation weighting (D15); AT Protocol events; route B; anonymous fellowships beyond a stress case.
- **Anti-features:** a fixed list of kinds (G8); a Shop tab on every group; two payment paths side by side; roles implying enforcement we lack (F20); a switch that deletes; practice-money rounds (F28); anything redeemable before the lawyer; listing a site's groups in the directory automatically (G1); entries for people.

### Architecture Approach
A per-group, revisioned `group_setup` record (kind, template id and version, snapshot of confirmed values, feature switches, allowance, decision method, hat map); the template is applied once and editing a template never changes a live group. Components: `localnodes_groups` (web3 off), a `DecisionRecords` interface, `localnodes_consensus` (25.3), `localnodes_spend` (decision link; needs a new pre-send hook in `safe_smart_accounts`), a role-to-hat map and tree generator in `safe_governance`, the Community Safe and handover, `localnodes_funding`, `localnodes_directory`, a public feed and hub reader. Patterns: interface at the seam; reference, never trigger; projection with reconcile loop. Anti-patterns: type per kind by default; authority from site roles; a generic "send this data" relayer intent; config fixes in the entrypoint.

### Critical Pitfalls
1. Second type escapes the private guard (K1). 2. Roles drift between site and chain (R1). 3. Site refusal read as enforcement (SP1). 4. Nested Safes cannot sign; owner-swap order can lock the fund (CS2, CS1). 5. Fingerprint guessable or over-claimed (PR1, PR2). 6. Payout errors and paying twice (Q5, SP2). 7. A page made private after a hub copied it (FD1).

## Implications for Roadmap

The milestone writes decisions, not code. Each phase delivers a decision record (CONTEXT from assumptions-mode discuss plus RESEARCH), tested on paper against the six groups (co-op house, market vendor, maker space, meetup, guild, giving project), with a web3-off row for every kind.

1. **Kinds, templates and the group record** — gates everything. Owner gate: kinds model (ARCH-05). Flag: behaviour of a second type on Open Social 13.1.0; tab alter point.
2. **Roles, role tokens and source of truth** — after 1. Owner: per-kind tree beyond member/proposer (O9); hats for private groups (O10). Flag: Hats beyond our code; claims hatter review.
3. **Features, decisions without a fund, one way to spend** — after 1, 2. Owner gate: none (ARCH-06 closed and ruled 11-24, after this summary). Allowance stays $0 (ruled). Flag: on-chain guard choice; pre-send hook; fundless majority.
4. **Community Safe, handover ladder, fee wallet** — after 2, 3. F32 ruled; the record is how. Owner: who pays creation (ARCH-03); network (F16). Flag: nested signatures, fallback handler, relayer intent for a non-group Safe.
5. **Public consensus record (D18)** — after 3, 4. Owner: batching, signer addresses, wording. Flag: WaaP typed data, EAS per network.
6. **Funding rounds** — after 3, 4; network unchosen. Owner: own pages (ARCH-02), network, pool, legal.
7. **Directory** — needs only 1. Owner: G13 (ARCH-01), entry states, MIT credit.
8. **Sharing public pages** — after 7. Owner: route (ARCH-04); hubs and AT Protocol are riffs.
9. **End-state paper test and hand-off** — last.

5 and 6 can run in parallel after 4; 7 can start early. The web3-off parts (1, roles in 2, features and decisions in 3, 7, the feed in 8) can be built before any web3 work.

## Owner Decisions (research does not decide them)

| # | Question | Lane rec | Question file |
|---|---|---|---|
| O1 | Kinds model | K1, K3 escape | ARCH-05 |
| O2 | One way to spend | S1 | ARCH-06 (ruled 11-24: closed) |
| O3 | Who pays the first Community Safe | address at set-up, created on first use from the community's fee account | ARCH-03 |
| O4 | One fingerprint per decision or a batch; signer addresses | one per decision | phase 5 |
| O5 | Rounds on our own pages; network | own pages | ARCH-02 |
| O6 | Directory record (G13); entry states | own record linked to a Group | ARCH-01 |
| O7 | Hub route; AT Protocol; hub ownership | feed first, pull | ARCH-04 |
| O8 | Fundless groups wanting majority votes | consensus | phase 3 (lane) |
| O9 | Per-kind role-token tree | yes, minimal default | phase 2 |
| O10 | Member role tokens for private groups | fork for phase 2 | phase 2 |

## Confidence Assessment

| Area | Confidence | Notes |
|---|---|---|
| Stack | MEDIUM | Versions verified; WaaP typed data, EAS per network, ggroup in Open Social unverified |
| Features | MEDIUM | Rulings HIGH; comparables fetched once, several search-only |
| Architecture | MEDIUM-HIGH | Code facts verified at pinned tags; designs are recommendations |
| Pitfalls | MEDIUM | HIGH on our code and Safe contracts; LOW on money-transmission law |

### Gaps to Address
Second type on Open Social 13.1.0; Group 2.3.2 versus 4.x docs; nested signatures and the fallback handler; WaaP typed data (S1); EAS per network and cost (S5); launch network (F16); Hats claims hatter review and wearer visibility; Snapshot weighting with Hats (S9); (withheld from the public copy: a legal question); Qdrant and embedding exposure for route B; route A local-entity check; re-count Open Social hard-coded sites; Drupal 10 end of life.

## Sources

Primary: `../MILESTONE-ASSUMPTIONS.md`; `.planning/RULINGS-REGISTER.md` rows by id; Open Social 13.1.0 (`social_group.api.php:26,378`); pinned group_treasury 1.0.0-alpha8, safe_governance 1.0.0-alpha3, safe_smart_accounts 1.0.0-alpha7 (`SignatureVerifier.php:262-277`), gas_sponsor `eae1283`; `localnodes_platform` (`OrganizerCommands.php`, `localnodes_platform.module:184-194`, `PrivateHouseQuerySubscriber.php:62-78`); Safe 1.4.1 `OwnerManager.sol`, `Safe.sol`; Hats core and module registry; Drupal core release schedule; EAS deployments; WaaP docs; `.planning/research/NETWORK-CHOICE-1112.md`; `.planning/research/regen-1124/*`; `.planning/gtm/package/COMMUNITY-LADDER-1112.md`; `../SOURCES-SWEEP-1124.md`. Secondary and tertiary sources are listed in STACK, FEATURES, ARCHITECTURE and PITFALLS.
