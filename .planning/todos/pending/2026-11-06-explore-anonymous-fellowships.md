---
created: 2026-11-06
title: Explore serving anonymous recovery fellowships (AA, NA, CA and similar), privacy-first
area: product
resolves_phase: after Phase 32 (host independence and exit)
files:
  - .planning/gtm/POSITIONING.md
---

## Idea

Tom (2026-11-06), on a personal level: one last network he would ambitiously like to serve is Anonymous recovery groups (AA, CA, NA and so on). Reference: Simon Hudson, "Alcoholics Anonymous, the 86-year-old DAO" (FWB, 2022-03-24), archived at https://web.archive.org/web/20251010235404/https://v1.fwb.help/editorial/alcoholics-anonymous-the-86-year-old-dao

## Fit

The Traditions already describe polycentric governance:
- group autonomy (Tradition 4) maps to a group on the site;
- group conscience maps to votes (Phase 25);
- self-support through the basket (Tradition 7) maps to a group fund;
- rotating service positions with terms (secretary, treasurer, GSR) map to Hats with term limits;
- the inverted structure (groups, then intergroups and districts, then areas, then the General Service Office) maps to the community layer (Phase 28).

## Hard requirements (before any build or outreach)

1. **Anonymity first (Traditions 11 and 12).** No real names. A public ledger conflicts: group Safes, member wallet addresses and signer history are visible forever. Funds must be private, either off-chain or on-chain with members unlinkable. Email or WaaP sign-in with no on-chain identity.
2. **Membership is sensitive health information.** A leak reveals someone is in recovery. That needs a higher bar on hosting, access, export and deletion; Phase 32 host independence and exit are prerequisites.
3. **No endorsement or affiliation (Traditions 6 and 10).** Never market "AA uses LocalNodes". The AA names and marks belong to AA World Services. The library must not host copyrighted literature, such as the Big Book, beyond what AAWS permits.
4. **The assistant is never a sponsor or counsellor.** It answers only from the group's own service records (formats, business-meeting minutes, decisions), and anything personal or about a crisis points to real help.
5. **No outside contributions (Tradition 7).** The funding funnel doesn't apply.

## Ecosystem

- AA's own Meeting Guide app.
- Code for Recovery (a nonprofit) and its open-source 12 Step Meeting List WordPress plugin, used by many intergroups. These are possible allies or integrations, not competitors.

## Next step (when revisited)

A /gsd-explore session. Then a few conversations with service workers at the intergroup or district level, not with groups directly. Then a privacy design for funds and identity, before any roadmap placement.
