# v4.0 in one page: Safe Group OS → Standard DAO

**Short answer:** v4.0 is now **18 phases and about 82.5 working days of work**, roughly **3 to 4 months** (about 11 weeks if the naturally parallel lanes run side by side, up to about 17 if they don't). The critical path is **about 53.5 working days**. Nothing is cut. Every Ostrom principle is built and checked, Kleros is built and tested now as the last appeal, existing DAOs can connect without redeploying anything, and nothing is tied to Sepolia.

## The three rungs and their judges

1. **A safe group OS for one real community** (any community: a neighbourhood, a watershed or an online guild). Judges: the login replay test fails before the fix and passes after it, and an organizer who isn't you signs up, imports documents and gets a cited answer unaided.
2. **Each node is a standard DAO that passes all eight Ostrom principles as built.** Judges:
   - DAOstar's indexer returns our Group and community daoURIs.
   - A Group proposal and a community proposal each execute through their Safes.
   - A Kleros ruling settles a disputed vote on Base Sepolia.
   - A real existing guild connects without redeploying anything.
   - The organizer completes every flow unaided.
   - An accessibility audit is clean.
   - Ostrom scores 8 of 8 with evidence.
3. **Federation, as a written spec.**

## Phases and rough size

Working days for you plus Claude, including your reviews.

| Phase | What it is | Days | Critical path? |
|---|---|---|---|
| 19 | Login replay fix, WaaP email login, threat model | 4.5 | Yes |
| 20 | Production baseline | 1.5 | No, day 1 |
| 21 | Real Safe reads and balances, **network registry (no chain assumed)** | 5 | Yes |
| 22 | **Design contract first**, then importer and cited answers | 4.5 | No |
| 23 | Self-serve sign-up, coupons, guide, **place-free wording, optional location** | 6 | No |
| 24 | **Rung 1 gate** | 2 | Yes |
| 25 | Group governance: Hats, Snapshot, Zodiac Reality, voting screens | 7 | Yes |
| 26 | Settings under proposal control (new contract, outside security review) | 2.5 | Yes |
| 27 | EAS contribution attestations | 2.5 | No, beside 26 |
| 28 | Community layer (Ostrom 8) | 4.5 | No, beside 29 |
| 29 | Graduated sanctions (Ostrom 5) | 6 | Yes |
| 30 | Conflict resolution, **Kleros last appeal tested on Base Sepolia** (Ostrom 6) | 10 | Yes |
| 31 | **Connect an existing DAO** (Safe, Hats, Snapshot, Moloch v3, any ERC-4824 daoURI) | 10 | No, own lane from the end of 25 |
| 32 | Host independence checked in code, export and exit (Ostrom 7) | 4 | Yes |
| 33 | ERC-4824 daoURIs, including who holds power | 3.5 | Yes |
| 34 | DAOstar registration and indexer | 2.5 | Yes |
| 35 | **Rung 2 gate** (includes connecting a real guild) | 3.5 | Yes |
| 36 | Federation spec | 3 | Yes |

**Critical path:** 19 → 21 → 24 → 25 → 26 → 29 → 30 → 32 → 33 → 34 → 35 → 36.
**In parallel, because the work is naturally independent:** 20, 22 and 23 beside 19–21; 27 beside 26; 28 beside 29; 31 from the end of 25 until 32.

## What changed since the last version

- **Kleros is built now, not deferred (+3.5 days).** Base Sepolia is the one testnet where every part exists: Safe, the Zodiac Reality module, Hats, Reality.eth, EAS, Snapshot, and a Kleros home proxy whose court sits on Ethereum Sepolia. The community panel posts its decision as a bonded answer, and Kleros is the final arbitrator. On a network without Kleros, the panel is the arbitrator. That's set per community. It costs only test ETH, but getting a ruling on a testnet court probably means staking test PNK and acting as a juror ourselves. That gets researched when Phase 30 is planned.
- **No network assumptions (+1.5 days in Phase 21).** A per-community registry holds every chain id, address and arbitrator. A CI check blocks hard-coded ones, and the same code is proven on two networks.
- **Connect an existing DAO (+10 days, own lane).** Raid Guild runs Moloch v3 on DAOhaus on Gnosis Chain, and Moloch v3 has no ERC-4824 daoURI, so it needs its own reader. Aragon OSx does publish a daoURI and is read through it. Connecting deploys nothing. A connected community gets an honest "as reported" Ostrom score, because its rules are its own. The 8 of 8 target applies to governance LocalNodes creates.
- **Place-free (+1 day in Phase 23).** "Community" means any shared purpose, and location is optional everywhere.

## What needs you

**Decisions:** who does the outside security review of the Phase 26 contract; the sign-up price, the coupon value and the sponsor spend cap.

**Asks only you can make:** permission from Raid Guild's members if you want their DAO as the connect-path judge. Your own Hats tree on Gnosis (tree 92) also works, but the host check needs operator keys separate from your personal wallet, since you're its admin.

**OKs, logins and money** (unchanged): Cascadia's code move, `WEB3_ENABLED` for the pilot, Stripe test mode, Vercel, Resend, a Graph Studio account, test ETH on Sepolia and Base Sepolia, Sepolia ENS names, and drupal.org releases.

**People:** the pilot organizer is the design judge at both gates. Start with `OUTREACH.md`.

## Files

`.planning/workstreams/v4/ROADMAP.md` (Phases 19–36), `.planning/workstreams/v4/REQUIREMENTS.md` (76 requirements), `.planning/gtm/OSTROM-CHECK.md` and `.planning/research/SUMMARY.md`.
