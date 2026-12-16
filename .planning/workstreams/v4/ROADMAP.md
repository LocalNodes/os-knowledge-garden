# Roadmap: Open Social AI Knowledge Gardens

## Milestones

- ✅ **v1.0 AI Knowledge Gardens** — Phases 1-11 (shipped 2026-03-02)
- ⏸️ **v2.0 LocalNodes-as-a-Service** — Phases 12-17 (paused at 82%, 2026-03-04 — resumable)
- ⏹️ **v3.0 Web3 Treasury & Identity** — Phase 18 shipped; Phases 19-25 superseded (closed 2026-11-03)
- 🚧 **v4.0 Safe Group OS → Standard DAO** — Phases 19-36 (started 2026-11-03; no fixed deadline since 2026-11-03, quality over speed)

## Path to ETHBoulder (added 2026-11-12)

**The goal (the founder, 2026-11-12):** get this into the hands of all local Boulder residents at the next ETHBoulder, if it happens. He handed the ordering of this roadmap to the orchestrator the same day, asking it to own and rearrange the roadmap into whatever graph of plans makes sense.

**Working date: mid-February 2027.** ETHBoulder 2026 ran February 13 to 15. No 2027 date was published on 2026-11-12, and the founder reports from the organizers' chat that it is undecided whether it runs at all. Gate C is therefore a Boulder launch in mid-February with or without the event; re-check monthly. The targets below are the orchestrator's, not promises.

**Change of first pilot (2026-11-20).** The founder now plans to pilot first with a local crypto meetup: a city's blockchain meetup group organizing its events and perhaps a shared fund. The landing page will be shared in a crypto-localism chat. A housing co-op is no longer the first approach. Gate A is therefore re-cut as follows; the co-op text in the table below stays as the second pilot kind, not deleted.

- **New Gate A, a meetup can be invited:**
  - an organizer of a local crypto meetup signs up and gets a working site;
  - members sign in, by wallet or by email;
  - they post and run events: create, RSVP, see who is coming, find past ones;
  - they ask the assistant a cited question about their own notes;
  - they open a shared fund where a proposal is voted on and the money moves on a test network;
  - export and privacy basics hold.
- **The co-op is not dropped.** It is kept as a demo site and as the second pilot kind; most of it is built. Houses-as-groups, the house decisions screen and the co-op template are not in the first gate, but what stands between hub main and a co-op demo site is tracked in section 2 of the status table and merged behind the meetup rows.
- **Who sees it first:** probably one experienced crypto-community person, opening a link alone with nobody walking them through. The landing page and the demo sites must stand on their own: tours, and a visible fund and vote.
- **Status of each row:** `.planning/GATE-A-STATUS-1120.md`. Its first line counts the met rows. Job cards name a row of that table.

**Three gates. Each is a thing an outsider can check, not a list of tasks.**

| Gate | What is true when it passes | Target |
|---|---|---|
| **A. A co-op can be invited** | One housing co-op organizer who is not the founder signs up, gets a site with its houses as groups, signs in by email, asks a cited question, records a house decision, and sees a practice fund, with no help and no fee. The pilot checklist's 38 rows are met: the 28 invitation rows and the 10 practice-fund rows (Phase 23.1). | end of November 2026 |
| **B. Three pilots live on it** | Three communities of different kinds (a co-op, a market or association, one more) use their sites for four weeks. Backups restore. Support answers. At least one has moved from practice money to real money, or the lawyer's answer says why not yet. | mid-January 2027 |
| **C. Boulder at ETHBoulder** | Sign-ups are open (the home page's pending-promise list is empty). A person at the event scans a code and has a working community site on their phone in five minutes. A Boulder page lists the local sites. The server holds fifty sites. | mid-February 2027 |

**What feeds each gate (the graph).** An arrow means "must be done before".

```
Sign-in by email, wallet attached later (22.1, beta12) ─┐
Fund creation with no member fee (25, fund-create) ─────┤
Sign-up makes the starting groups (23) ─────────────────┤
Site staff cannot read private groups (25.3, Job 48) ───┼─► Pilot readiness (Phase 23.1)       ─► Phase 24 gate ─► GATE A
House decisions screen (25.3, Job 50) ──────────────────┤        28 checklist rows, grouped         one outside
Shared pages, private messages, export, backup (22.2) ──┤        (eight outcomes)                  organizer
The founder's rows: lawyer, Panarch, storage, paid AI ──┘

GATE A ─► First pilots invited (outreach pipeline) ─┐
Group templates and site recipes (25.3) ────────────┤
Money in and out, real money (25.1; lawyer first) ──┼─► GATE B
Moving a group between sites (plan exists) ─────────┤
Self-host guide proven on a rented server ──────────┘

GATE B ─► Open sign-ups (every pending promise kept) ─┐
Use-case pages for each kind of community ────────────┤
A Boulder page listing local sites ───────────────────┼─► GATE C
Fifty-site capacity, measured (20 measured for three) ─┤
Phone sign-up in five minutes, rehearsed ─────────────┘
```

**Parked until after Gate C, unless a gate turns out to need one:** phases 26 to 31, 33 to 36, and 37. Phase 32 (exit and export) is mostly delivered by the export and backup work already merged; what is left of it rides with Gate B. Phase 25.2 (private contributions) stays a placeholder.

**ETHBoulder itself as a LocalNodes site (the founder, 2026-11-12: he agreed enthusiastically and added that conferences, especially self-organized ones thrown and owned by the community, seem a natural fit):** sessions or tracks as groups, a cited assistant over the schedule and notes, and a practice fund for session proposals. It would put the product in every attendee's hand without asking them to start anything. What we do without anyone outside: a community-run gathering becomes a kind on the "Who it's for" page; a made-up gathering is the fourth demo site (22.2 lane, with the other three); and we read what the event's organizers already built for themselves (research filed at `.planning/research/REGENHUB-TOOLS-1112.md` when it lands). What stays the founder's: speaking to the organizers. He showed them an early demo last year that broke mid-demo, so whatever he shows next is rehearsed and recorded first.

**Is running a gathering a launch ability? (the founder asked 2026-11-12 whether supporting ETHBoulder should be part of the launch abilities, or maybe rung 2, which he was not sure about. The orchestrator's decision under the roadmap hand-over; he may reverse it.)** Split it in two.
- **At launch, with no new building:** a gathering's organizers decide the programme with the same recorded decisions a house uses, and pay session grants from the same group fund. Those are Gate A and Gate B features. So the "Who it's for" page may say so for gatherings as soon as the two promises are on the launch-claims list; they turn true on the day decisions and the fund do.
- **A "Gatherings" phase after Gate A, finished by mid-January so it can be rehearsed before February:** the parts only a gathering needs. Anyone proposes a session; the schedule page builds itself from agreed sessions; an attendee joins from a code on a phone without choosing a group first; a few hundred people in one site without the stream drowning. It is sized after the co-op pilot starts. It is not the old "rung 2" (that label belongs to the earlier milestone ladder below: every node a standard on-chain organisation scored against Ostrom's principles), and it does not wait for it.

**Keeping hosted sites updated (the founder asked 2026-11-12 how the instances we manage are kept updated with module, Drupal and Open Social updates and security releases, and said this is a large selling point for the hosted service).** State on that day, from the repository:
- **What exists:** every site runs one image pinned by commit; a redeploy runs database updates and a cache rebuild; a site can be rolled back to the previous image by its pin; the nightly encrypted backup with restore is built. The three demo sites have been rolled this way many times.
- **What does not exist:** nothing watches for security releases (no scheduled advisory check); no written routine for rolling an update across sites (one site first, backup, the rest, a check after each, how to go back); no way for our own configuration changes to reach a site that is already installed (accepted while every site is a throwaway, todo `2026-11-12-existing-sites-keep-wide-roles.md`); and no stated promise to communities.
- **Order (orchestrator's decision):** the advisory check and the written routine with an after-update check land before Gate A, because the first invited co-op is the first site that cannot be reinstalled. The path for our own configuration changes is planned before Gate A and built before the second update that real site receives. The promise itself (for example "security releases within two working days") is the founder's to make; it goes on the pitch and the home page's claims list only after one real update has been rolled with the routine.

## Phases

<details>
<summary>✅ v1.0 AI Knowledge Gardens (Phases 1-11) — SHIPPED 2026-03-02</summary>

- [x] Phase 1: AI Infrastructure (3/3 plans) — completed 2026-02-24
- [x] Phase 2: Content Indexing (7/7 plans) — completed 2026-02-24
- [x] Phase 3: Permission-Aware Retrieval (3/3 plans) — completed 2026-02-25
- [x] Phase 4: Q&A & Search (3/3 plans) — completed 2026-02-26
- [x] Phase 5: User Interface (3/3 plans) — completed 2026-02-27
- [x] Phase 5.1: Split Related Content (1/1 plan) — completed 2026-02-27
- [x] Phase 6: Demo Content (6/6 plans) — completed 2026-02-27
- [x] Phase 7: Fix Integration Bugs (resolved) — completed 2026-02-27
- [x] Phase 8: Re-verify & Track (resolved) — completed 2026-02-27
- [x] Phase 9: Deploy to Coolify (3/3 plans) — completed 2026-03-01
- [x] Phase 10: Config Management (3/3 plans) — completed 2026-03-02

Full details: `.planning/milestones/v1.0-ROADMAP.md`

</details>

<details>
<summary>⏸️ v2.0 LocalNodes-as-a-Service (Phases 12-17) — PAUSED at 82% (2026-03-04, resumable)</summary>

- [x] **Phase 12: Landing Page & Project Foundation** - Nuxt 4 app on Vercel replaces static landing page; value prop, pricing, CTA; email DNS warming (completed 2026-03-04)
- [x] **Phase 13: Onboarding Form & Validation** - Community name/email form with live subdomain preview and real-time validation (completed 2026-03-04)
- [x] **Phase 14: Payment Integration** - Stripe Checkout redirect for subscription billing with webhook handler (completed 2026-03-04)
- [x] **Phase 15: Provisioning Pipeline** - Webhook-triggered GitHub Actions dispatch with user creation, Redis state tracking, and idempotency (completed 2026-03-04)
- [ ] **Phase 16: Status & Notification** *(16-02 absorbed into v4.0 Phase 23)* - Polling-based progress UI during ~4 min provisioning wait, plus welcome email with one-time login link (16-02 remaining)
- [ ] **Phase 17: Error Handling & Hardening** *(absorbed into v4.0 Phase 23)* - Failure display, retry without re-charging, automated refund on unrecoverable failure

Full v2.0 phase details retained below under "v2.0 Phase Details".

</details>

<details>
<summary>⏹️ v3.0 Web3 Treasury & Identity (Phases 18-25): CLOSED PARTIAL 2026-11-03 (Phase 18 shipped; 19-25 superseded by v4.0)</summary>

- [x] **Phase 18: Dependency Hygiene & Consolidation** (3/3 plans), completed 2026-05-31
- Phases 19-25 were never started. Their content is carried into v4.0: SIWE → v4.0 Phase 19, RPC client and balances → Phase 21. Safe in-app create/sign/execute, ENS and the drift UI are deferred (see REQUIREMENTS.md v2 list).

Full details: `.planning/milestones/v3.0-ROADMAP.md`, `.planning/milestones/v3.0-REQUIREMENTS.md`, `.planning/milestones/v3.0-phases/`

</details>

### 🚧 v4.0 Safe Group OS → Standard DAO (Phases 19-36)

**Milestone Goal:** Done right rather than fast (Tom, 2026-11-03: more than 30 days is fine if needed; he wants this done right and beautifully, not hastily). Take LocalNodes from "a demo site with an AI chat box" to a node that one real community can safely use (rung 1). Then make that node a standard DAO that outside tools can read and that executes votes through its Safe (rung 2). Then, only if both pass, specify how two nodes federate (rung 3). Use existing standards only: EIP-4361, ERC-4824, Safe, Snapshot + Zodiac Reality, EAS.

**Gating rule:** A rung isn't done until its judge phase passes. Exception (Tom, 2026-11-03): rung 2 may start once Phase 24's technical judges pass (replay red/green and the demo), while the outside-organizer judge is still pending. That judge must pass before the Phase 35 gate. Rung 3 starts only after Phase 35 passes. Brief: `.planning/gtm/MILESTONE-BRIEF-1103.md`. Plain summary: `.planning/gtm/MILESTONE-SUMMARY.md`. Standards research: `.planning/research/SUMMARY.md`.

**Production rule:** Tom stopped the dead instances on purpose to free VPS resources, and on 2026-11-03 he authorized booting whatever is needed and makes sense. Booting a stopped instance is pre-approved but logged. Replacing the code on a running live instance (Cascadia), deleting an instance, or switching Stripe to live mode still needs Tom's OK at that step.

**Gas rule (Tom, 2026-11-03):** No member ever pays gas or needs test ETH in a judged flow. Login and Snapshot votes are signatures. Every on-chain send is relayed by that community's own sponsor wallet, created automatically at provisioning, with a spend cap and an allowlist of the community's contracts. The WaaP Gas Tank can't be used on Sepolia (its console lists mainnets only). It becomes the per-community backend when LocalNodes moves to a cheap mainnet L2 (deferred, WAAP-F3). Members can sign in with email or social through WaaP (wallet as a protocol), so nobody has to install a wallet.

**Order after Phase 25 (Tom, 2026-11-11: reorder, but keep 26):** once Phase 25 publishes, the order is the Phase 24 gate with a real co-op organizer, then 25.3 (group templates with consensus proposals), 25.1 (money in and out), 26 (settings under proposal control) and 32 (exit and export). Phases 27 to 31, 33 and 34 wait until a pilot community or a funder asks for them, and Phase 35's gate moves out with them. First pilots go to housing co-ops and land trusts. The public launch gate is unchanged (money in and out, and the birthday-party test). Details: `.planning/gtm/STRATEGIC-REVIEW-1111.md`.

#### Rung 1: Safe group OS for one real community

- [x] **Phase 19: SIWE Hardening, WaaP Login & Threat Model** - Replay-proof, origin-bound wallet login proven by a red-then-green replay test and pinned EIP-4361 vectors; WaaP email/social login through the same SIWE check; a written threat model
- [x] **Phase 20: Production Baseline** - Confirm VPS capacity, boot what the milestone needs (staging, a second node), and move Cascadia off March code with Tom's OK
- [x] **Phase 21: Real Safe Reads & Balances** - One JSON-RPC read path. A Group links a real Sepolia Safe and shows its true owners, threshold and balances. Mock mode removed (completed 2026-11-08)
- [ ] **Phase 22: Document Importer & Cited Group Answers** - Bulk file upload and URL-list import with attribution. Group assistant answers cite only permitted Group content
- [ ] **Phase 23: Self-Serve Onboarding** - Finish paused v2.0 work (16-02 progress UI and welcome email, 17 failure, retry and refund) plus a one-page organizer guide
- [ ] **Phase 23.1: Pilot readiness** (INSERTED 2026-11-12) - A housing co-op can be invited: the 28 invitation rows of the pilot checklist grouped into eight outcomes, each with its owner; the 10 practice-fund rows (F01 to F10) must close too. This is Gate A's work list
- [ ] **Phase 24: Rung 1 Gate** - The demo runs end to end, the replay test's red/green evidence is recorded, and one non-Tom organizer completes onboarding unassisted

#### Rung 2: Each node is a standard DAO that passes all eight Ostrom principles as built (starts once Phase 24's technical judges pass)

- [ ] **Phase 25: Group Governance (Snapshot + Zodiac + Hats)** - Group Snapshot space whose voters are the wearers of the Group's member hat; Zodiac Reality module on the Group Safe; proposal and voting screens; one proposal executed through the Safe
- [ ] **Phase 25.1: Money In and Out (INSERTED)** - A guest with no crypto chips in by card, the fund holds dollars (a stablecoin), and an approved reimbursement lands in a member's bank account; the birthday-party north star
- [ ] **Phase 25.2: Private Contributions (optional) (INSERTED, placeholder)** - A group can switch on private contributions: the chain no longer links a member to their deposit, and the group still sees amounts (Privacy Pools / Railgun via Kohaku, confidential tokens later)
- [ ] **Phase 25.3: Group Templates (Group Recipes) (INSERTED, placeholder)** - Organizers pick what kind of group they are (neighborhood, housing co-op, pop-up village, gift group, guild, land trust), and the group starts with matching defaults for deciding, funds, library and assistant; adds consensus proposals
- [ ] **Phase 26: Settings Under Proposal Control** - The Group Safe owns the space's ENS name, the space has no admins, and settings change only after a passed proposal (Ostrom 3, enforced)
- [ ] **Phase 27: EAS Contribution Attestations** - One contribution schema on Sepolia; stewards attest from their own wallets with sponsored gas
- [ ] **Phase 28: Community Governance Layer** - Community Safe owned by the Group Safes; community vote with one vote per Group, each Group's vote decided by its own members; executed through the community Safe (Ostrom 8)
- [ ] **Phase 29: Graduated Sanctions** - Each Group's own ladder (warning, timed mute, timed loss of proposal rights, removal by member vote), each step an expiring, revocable EAS attestation; elected, rotating moderators (Ostrom 5)
- [ ] **Phase 30: Conflict Resolution** - Dispute form, randomly drawn member panel, decision recorded as an attestation, appeal to a community panel, and Kleros as the last appeal wherever the network has it, tested now on Base Sepolia (Ostrom 6)
- [ ] **Phase 31: Connect an Existing DAO** - Bring an existing Safe, Hats tree, Snapshot space, Moloch v3 (DAOhaus) DAO or any ERC-4824 daoURI without redeploying anything; creating new stays the default
- [ ] **Phase 32: Host Independence & Exit** - Provisioning refuses any setup where the host holds power at either layer; one-click export; a tested exit drill (Ostrom 7, checked in code)
- [ ] **Phase 33: ERC-4824 daoURI Publication** - Group and community daoURIs, including Safe owners, thresholds and space controllers
- [ ] **Phase 34: DAOstar Registration & Indexer** - Group and community registered through DAOstar's Sepolia Summoner; DAOstar's subgraph on Graph Studio returns both
- [ ] **Phase 35: Rung 2 Gate** - All judges re-run fresh; a real existing guild connected; the pilot organizer completes every member and organizer flow unaided; accessibility audit; Ostrom re-scored as built (target 8 of 8)

#### Rung 3: Two-node federation (spec only; starts after Phase 35 passes)

- [ ] **Phase 36: Two-Node Federation Spec** - Spec for cross-node cited answers, cross-node proposal funding, nesting across instances, and arbitration across chains

#### Later: self-hosting (placeholder, Tom 2026-11-08; not scheduled)

- [ ] **Phase 37: Self-Hosted Communities and Local AI (placeholder)** - A community runs its node on its own hardware, with a local AI model option, tested on the desktop RTX 3090; AI model choice (menu, speed, candidates) is revisited here
- [x] **Phase 38: Second-approver nudge before real money (F11)**
- [ ] **Phase 39: One door for spending: voted-fund refusal default off and approver coin choice (F24, F21)**
- [ ] **Phase 40: Signed consensus responses with an on-chain fingerprint on a test network (D18)**
- [ ] **Phase 41: Community Safe at set-up on a practice network (F32)**
- [ ] **Phase 42: Fee wallet only where funds are on (T087)**
- [ ] **Phase 43: All proposals show in the activity feed, with discussion (D19)**
- [ ] **Phase 44: Each payment links to a decision, with a spent total per decision (F9, D17)**
- [ ] **Phase 45: Fee wallet service: site enrolment and a fund-creation route, practice network only, ending with a live practice run**
- [ ] **Phase 46: Take back a proposed payment before it is sent**
- [ ] **Phase 48: Pay it yourself for a group fund's sends, with the send hold (F41, part 1)**

## Phase Details

### Phase 19: SIWE Hardening, WaaP Login & Threat Model
**Goal**: A wallet login can't be replayed or moved to another site, a member with no wallet can sign in with email or social through WaaP using that same check, and the web3 modules have a written threat model.
**Rung**: 1 · **Rough size**: 4.5 days · **Critical path**: yes
**Depends on**: v3.0 Phase 18 (test harness)
**Requirements**: SIWE-01, SIWE-02, SIWE-03, SIWE-04, WAAP-01, SEC-01
**Success Criteria** (what must be TRUE):
  1. A replay test committed *before* the fix fails on current `siwe_login` (captured as red-run output), then passes after the fix
  2. The pinned `spruceid/siwe` vectors (parsing ±, verification ±), copied at a recorded commit SHA, pass against siwe_login's parser/validator
  3. A reused nonce, a nonce from another session or address, a wrong domain/URI/chainId and an expired message are each rejected with a test per case
  4. A smart-contract wallet login fails closed with a clear message
  5. A member with no wallet logs in with email through the WaaP SDK (sandbox environment): the WaaP EOA signs the SIWE message and siwe_login verifies it. A test proves that POSTing a bare address, as the sandbox `waap_login` allows, does not log anyone in
  6. `THREAT-MODEL.md` covers siwe_login, safe_smart_accounts, group_treasury and the WaaP integration (assets, trust boundaries, STRIDE threats, mitigation or accepted risk, including the TEE-held key and the CDN-loaded SDK needing SRI), and every "accepted risk" names who accepted it
**Plans**: 13 plans

Plans:
**Wave 1**
- [x] 19-01-PLAN.md — Tracer: drupal.org clone on 1.0.x wired via path repo, lazy EnsResolver (failover-safe, no negative caching), signed login green in DDEV; 1.0.x delta review; D-06 red replay run
- [x] 19-02-PLAN.md — WaaP gates: SDK legitimacy (blocking-human), Reown project ID (D-20), import-map SRI spike in staging

**Wave 2** *(blocked on Wave 1 completion)*
- [x] 19-03-PLAN.md — Strict EIP-4361 core: parser, serializer, signature verifier, pinned spruceid vectors (SIWE-04)

**Wave 3** *(blocked on Wave 2 completion)*
- [x] 19-04-PLAN.md — Replay-proof login: session+address-bound single-use nonce, validate signed fields once, replay test green (SIWE-01/02)

**Wave 4** *(blocked on Wave 3 completion)*
- [x] 19-05-PLAN.md — Smart-contract wallets fail closed (SIWE-03); fixed error strings; SRI-pinned ethers; fresh3 SIWE overrides

**Wave 5** *(blocked on Wave 4 completion)*
- [x] 19-06-PLAN.md — Bare-address login rejected over HTTP (WAAP-01); email onboarding uses only the verified ENS name; email-clash link after same-session inbox proof (link branch first), atomic per address and per account (D-12)
- [x] 19-07-PLAN.md — THREAT-MODEL.md (SEC-01) with Tom's accepted-risk sign-off; safe_smart_accounts / group_treasury README Security sections

**Wave 6** *(blocked on Wave 5 completion)*
- [x] 19-13-PLAN.md — Onboarding hand-offs: stage-gated (no inbox skip via /siwe/create-username, D-13), session-bound like the nonce (SIWE-01), every account-binding writer serialized per address (D-11)

**Wave 7** *(blocked on Wave 6 completion)*
- [x] 19-08-PLAN.md — siwe_login README Security section + beta5 changelog; push 1.0.x only; drupal.org CI dependency-present gate with recorded evidence (no tag yet)

**Wave 8** *(blocked on Wave 7 completion)*
- [x] 19-09-PLAN.md — siwe_login_waap connector on local unpushed branch from 1.0.x: SRI import map attached at the block view stage, legacy wallet button swapped out server-side, single Sign in button, WaaP config overrides (D-07/09/10/19/20)

**Wave 9** *(blocked on Wave 8 completion)*
- [x] 19-10-PLAN.md — WaaP staging UAT with real inbox + Drupal-page SRI check + captured-signature Kernel test; any validator fix lands on 1.0.x before the tag

**Wave 10** *(blocked on Wave 9 completion)*
- [x] 19-11-PLAN.md — Tag + push 1.0.0-beta5 as the last step of one evidence loop on the WaaP-tested 1.0.x SHA; Tom deletes stray 1.0.0 tag and creates the release node; pin fresh3 with a whole-object lock check and an installed-package signature check

**Wave 11** *(blocked on Wave 10 completion)*
- [x] 19-12-PLAN.md — THREAT-MODEL.md reconciled with the as-built system; Tom pushes fresh3 and the public link is verified (D-16 closing gate)

### Phase 20: Production Baseline
**Goal**: Tom knows exactly what's running and what the VPS can hold, the instances the milestone needs are booted, and a staging instance proves the current code works before Cascadia changes.
**Rung**: 1 · **Rough size**: 1.5 days of work plus Tom's approvals · **Critical path**: no (parallel lane; must finish before Phase 24)
**Depends on**: Nothing (start day 1)
**Requirements**: OPS-01, OPS-02, OPS-03
**Success Criteria** (what must be TRUE):
  1. `OPS-DIAGNOSIS.md` confirms that Boulder, Portland and localnodes-dev were stopped on purpose (Tom, 2026-11-03), finds what app.localnodes.xyz is and why it returns 503, records VPS free CPU, RAM and disk, and recommends which to boot. Default: staging plus one second node (Boulder) for the two-node work; leave the rest stopped
  2. The image tag Cascadia is actually running is recorded and compared with `main`
  3. A staging instance on the current `main` image (booting is pre-approved) passes the smoke check (home, `/search/all/<word>`, chatbot answer with sources)
  4. After Tom's OK, Cascadia runs the verified image. Every boot and deploy is logged in `OPS-DIAGNOSIS.md` with the time and the approval it relied on
  5. **Mail never reaches test addresses:** `localnodes_platform` drops mail to reserved test domains (RFC 2606/6761: `.example`, `.test`, `.invalid`, `.localhost`, `example.com/net/org`) and logs each drop. A regression test fails without the guard. A fresh demo install sends zero mail to its demo members (2026-11-05: Cascadia's demo content sent 261 notifications, a 98.85% bounce rate on Resend)
  6. **Demo sites send from their own subdomain:** demo and staging instances send from `demo.localnodes.xyz`, verified in Resend with its own SPF and DKIM. A mistake on a demo can then never damage the reputation of the `localnodes.xyz` domain that real communities send from. The sender address is set per instance (`MAIL_FROM` env), and provisioning picks the demo sender for demo modules. DNS and Resend domain changes are listed for Tom if they can't be made with the tokens we have
**Plans**: 7 plans (run with `/gsd-execute-phase 20 --interactive`; Coolify steps need the main session)

Plans:
**Wave 1**
- [x] 20-01-PLAN.md — Tracer: OPS-DIAGNOSIS.md + smoke and image-identity scripts; read-only Coolify inventory, Cascadia deploy image, app.localnodes.xyz owner

**Wave 2** *(blocked on Wave 1 completion)*
- [x] 20-02-PLAN.md — Deploy-safety PR from origin/main (IMAGE_TAG pin, random admin password, POST deploy); Tom merges; record the verified image

**Wave 3** *(blocked on Wave 2 completion)*
- [x] 20-03-PLAN.md — Tom picks the VPS access path; measure capacity, Cascadia's running image and extra accounts; boot recommendation

**Wave 4** *(blocked on Wave 3 completion)*
- [x] 20-04-PLAN.md — Boot Boulder (pre-approved) on the verified image, rotate its admin password, smoke; Tom approves staging host and mechanism

**Wave 5** *(blocked on Wave 4 completion)*
- [x] 20-05-PLAN.md — Create staging on the verified image and pass the smoke check (home, search, cited chatbot answer)

**Wave 6** *(blocked on Wave 5 completion)*
- [x] 20-06-PLAN.md — Tom picks Cascadia's path; verified backup first; move Cascadia to the staging-verified image, rotate, smoke

**Wave 7** *(blocked on Wave 6 completion)*
- [x] 20-07-PLAN.md — Tom's disposition for each stopped instance and app.localnodes.xyz; phase audit and short answer

### Phase 21: Real Safe Reads & Balances
**Goal**: A Group's treasury page shows the truth from the chain (its real Safe, owners, threshold and money), and the fake data paths are gone.
**Rung**: 1 · **Rough size**: 5 days · **Critical path**: yes
**Depends on**: Phase 19, Phase 22's design contract (DES-01)
**Requirements**: CHAIN-01, CHAIN-02, CHAIN-03, CHAIN-04
**Success Criteria** (what must be TRUE):
  1. `EthRpcClient` (Guzzle JSON-RPC + `brick/math`) reads balances, calls and receipts, with tests on canned responses, and an RPC failure shows an explicit error, never a zero
  2. A steward links a Safe created in Safe{Wallet} on Sepolia, and the Group page shows its on-chain owners and threshold
  3. ETH and at least one ERC-20 (for example Sepolia USDC, 6 decimals) display correctly with "last updated" and refresh
  4. A CI grep gate fails if `mock_mode`, `crc32` or random-address helpers appear outside `tests/`
  5. Re-check the Safe package versions before planning (research found protocol-kit at v8, not the v7 assumed in May)
  6. **Network registry (CHAIN-04):** every chain id, RPC URL, contract address (Safe, Reality, Hats, EAS, arbitrator, DAOstar) and explorer link comes from a per-community network registry. A CI gate fails on any literal chain id or address outside the registry and `tests/`. The same treasury code reads a Safe on Ethereum Sepolia and on Base Sepolia, and a test proves it
  7. **Design bar:** the treasury screen follows the design contract (DES-01), passes axe-core WCAG 2.2 AA with zero serious or critical issues plus a manual keyboard and screen-reader pass, and a tester who did not build it reads a balance and its "last updated" time unaided
**Plans**: 47 plans in 29 waves (checkpoints for Tom in 21-02, 21-31, 21-46)

Plans:
**Wave 1**
- [x] 21-01-PLAN.md — Test harness and kept-endpoint contract pin (HappyPathEndpointsTest); 21-real-reads branches in both clones
- [x] 21-02-PLAN.md — Tom: baseline happy-path run 1, D-12 check, optional test Safes (D-08)
- [x] 21-03-PLAN.md — brick/math becomes a runtime dependency in the root composer.json/lock (D-11)
**Wave 2**
- [x] 21-33-PLAN.md — TokenAmount (brick/math, never floats) and the module's runtime requirements (D-11)
**Wave 3**
- [x] 21-04-PLAN.md — EthRpcClient, strict ABI decoding, EIP-55 Address (CHAIN-01)
**Wave 4**
- [x] 21-05-PLAN.md — safe_network registry config entity and NetworkRegistry (CHAIN-04)
- [x] 21-38-PLAN.md — RPC client and ABI code kept Safe-agnostic: RpcEndpoint, injected timeouts and logger, Safe selectors split out (D-30, inserted before 21-06)
**Wave 5**
- [x] 21-06-PLAN.md — D-13: SafeReader, then the treasury checker on real reads, then delete the server-side mocks
- [x] 21-07-PLAN.md — localnodes_web3 default testnet entries (with the Safe proxy factory slot), settings.php RPC overrides, fresh3 web3 gate
**Wave 6**
- [x] 21-08-PLAN.md — Test-only RPC fixture module (D-14)
- [x] 21-39-PLAN.md — Local anvil chains with the Sepolia and Base Sepolia chain ids, Safe 1.4.1 at canonical addresses and a mock USDC; fork mode only with a key (D-31, R-C)
**Wave 7**
- [x] 21-09-PLAN.md — Balances, last-known snapshot store, chain-wins sync, two-network proof
- [x] 21-40-PLAN.md — fresh3-e2e lane site from committed HEADs; fresh3.test; local-chain routing only for .test under IS_DDEV_PROJECT (R-B, R2, D-31)
**Wave 8**
- [x] 21-10-PLAN.md — Shared UI components (banner, Short ID, amount, stamp, alerts, receipt panel, error summary)
- [x] 21-41-PLAN.md — Injected test wallet with a mutation-proven guard; SIWE sign-in on fresh3.test (D-31)
**Wave 9**
- [x] 21-11-PLAN.md — Network admin UI; settings hold RPC timing only; SafeAccount.network from the registry
- [x] 21-12-PLAN.md — Group fund tab: balances, approvers, honest read states (T1/T2)
- [x] 21-14-PLAN.md — LocalNodes treasury styles from localnodes_web3 (D-04)
**Wave 10**
- [x] 21-13-PLAN.md — Receipt verification in the kept endpoints (TM-36, TM-35 execution part)
**Wave 11**
- [x] 21-37-PLAN.md — Chain nonce under a lock (TM-43); DelegateCall/gas admin-only on the server (D-16)
- [x] 21-15-PLAN.md — Refresh balances (flood), empty, setup and network-not-set-up states
**Wave 12**
- [x] 21-34-PLAN.md — Approvals verified against the chain before they're stored (D-23: TM-34, TM-35)
**Wave 13**
- [x] 21-35-PLAN.md — Fixed 500 bodies on every JSON route (D-22: TM-39)
**Wave 14**
- [x] 21-16-PLAN.md — JS foundation: registry chain in drupalSettings, wallet errors, flow panel
**Wave 15**
- [x] 21-17-PLAN.md — Link an existing Safe (D-02), unlink, plain group tab names
- [x] 21-18-PLAN.md — Personal set-up flow polish (T4), generated salt nonce, scoped signer search (D-21: TM-38)
**Wave 16**
- [x] 21-19-PLAN.md — Personal propose form polish (T5), D-16 admin-only technical block
**Wave 17**
- [x] 21-20-PLAN.md — Payment page and approve/send panels (T6), PaymentView over PaymentState, "Replaced" for superseded payments (D-28)
**Wave 18**
- [x] 21-21-PLAN.md — Group payments list and payment page; role-change nonce
- [x] 21-24-PLAN.md — Approval settings (T7), saved all or none; D-12 dead call removed
**Wave 19**
- [x] 21-22-PLAN.md — Group set-up form, wizard and deploy JS (T4); signer candidates for group funds and personal accounts (TM-38, D-27)
- [x] 21-25-PLAN.md — Shared accounts listing and profile titles (T8)
**Wave 20**
- [x] 21-42-PLAN.md — E2E: group fund set-up from the group tab, funding, balances, link and unlink on the local chains, recorded per flow
- [x] 21-23-PLAN.md — Group propose form (T5), prefill from a private draft (D-26)
- [x] 21-36-PLAN.md — Read-only treasury interface with typed values for the next phase's assistant (D-25)
**Wave 21**
- [x] 21-43-PLAN.md — E2E: propose, two approvals, send, waiting state; one runner for both chain ids, with recordings and the run lock
- [x] 21-26-PLAN.md — safe_smart_accounts guards (mocks, literals, copy, D-15) with planted proofs
**Wave 22**
- [x] 21-45-PLAN.md — (Task A done 2026-11-07; Task B passed in CI, nightly run 42510466003, 2026-11-08) Synpress MetaMask recording on the local 84532 chain; live-Sepolia suite, CI only (R-D)
- [x] 21-27-PLAN.md — group_treasury guards with planted proofs
**Wave 23**
- [x] 21-46-PLAN.md — Nightly live-Sepolia workflow, committed locally; Tom: secrets and when it goes out (live run 42510466003 passed, 2026-11-08)
- [x] 21-32-PLAN.md — D-20 runtime release coupling (group_treasury_requirements, no hard-coded versions); D-24 README links and D-29 Security bullets
**Wave 24**
- [x] 21-44-PLAN.md — Recorded run on the current code and the Run 2 split in 21-LIVE-CHECK (R-E)
**Wave 25**
- [x] 21-28-PLAN.md — axe-core on all 40 reachable T1-T8 states on its own desktop site, fresh3-p21-a11y (fixture-backed, R-F)
**Wave 26**
- [x] 21-29-PLAN.md — Recorded walkthrough and scripted keyboard checks; human-only list (screen reader, unaided read, new copy) batched for Tom, not blocking (R-H)
**Wave 27**
- [x] 21-30-PLAN.md — Run 2 recorded on the final code on both chain ids; walkthrough items resolved; Tom's optional live run (R-E)
**Wave 28**
- [x] 21-31-PLAN.md — Tom decides pushes, first tags and the os-knowledge-garden PR (D-10, D-11, D-20c); TM rows closed table
**Wave 29**
- [x] 21-47-PLAN.md — Lock bump: fresh3's composer.lock moves safe_smart_accounts and group_treasury to the drupal.org 1.0.x heads or the 1.0.0-beta1 tags; full suites on the 13.1 lock, e2e on the locked code, hub push; PR branch for the orchestrator's review

**Plan input (Tom, 2026-11-06, agreed to add both): automated wallet testing before 21-30 Run 2.**
  - Local chain forks as DDEV services (Foundry `anvil --fork-url … --fork-block-number …`): Sepolia, Base and Gnosis (mainnet if needed). Real deployed contracts, fake funds, resettable, time travel (`evm_increaseTime`) for timeouts and challenge windows, and `anvil_impersonateAccount` for acting as a real DAO member on the fork. A free provider RPC key for fork reads (public endpoints rate-limit).
  - A Playwright end-to-end suite with an injected EIP-1193 test wallet backed by anvil's well-known test accounts (no MetaMask). It drives SIWE sign-in, group fund deploy (the group button too), fund, propose, sign and execute, then asserts both the page and the chain state (`cast` or RPC reads).
  - The dev site gets a local test hostname (DDEV `project_tld: test`, e.g. fresh3.test) so agents may use test credentials there.
  - Keep one nightly Synpress run against live Sepolia in CI, its key only in CI secrets (todo 2026-11-06-synpress-wallet-e2e).
  - Goal: Run 2 is mostly automated; Tom does a short manual feel-check with his real wallet.


### Phase 21.1: Treasury-aware assistant (INSERTED)

**Goal**: A member can ask the Group assistant about the Group's money and get a true, current, cited answer, and can have the assistant draft a proposal that a person then reviews and submits. The assistant never submits, signs or moves anything.
**Rung**: 1 · **Rough size**: 3–4 days (2–3 for read answers, about 1 for drafting) · **Critical path**: no
**Depends on**: Phase 21 (chain reads, network registry, the kept propose flow), Phase 22 (agent loop, citation rewrite, permission-safe retrieval)
**Requirements**: TREAS-AI-01, TREAS-AI-02, TREAS-AI-03, TREAS-AI-04
**Success Criteria** (what must be TRUE):
  1. A read-only "group treasury" tool for the assistant returns the Group's balances (ETH and configured ERC-20s), owners, approval threshold, and pending and recent transactions, read through Phase 21's chain client. It never writes and never holds a key
  2. Permission-safe: the tool answers only for Groups the asker belongs to (the same rule Phase 22 enforces for documents). A non-member asking about a private Group gets no treasury data, proved by an automated test and one live check
  3. Answers carry an "as of" time and a link to the Group fund page as their citation. When the chain can't be read, the answer says so and gives no number (no guessed or stale-as-current figures)
  4. **Proposal drafting (Tom, 2026-11-05):** asked to, the assistant prefills the Group's existing propose form (recipient, amount, token, description) for the member to review, edit and submit. Nothing is sent until a person submits, and signing stays in the member's wallet. As later phases add proposal types beyond a single transfer (settings changes, recurring payments, contract calls, role changes), each adds a drafting template here behind the same review-then-submit rule
  5. The AI cost and safety rules from Phase 22 (usage limits, guardrails, prompt-injection tests) cover the new tool, including a test that content in a Group post can't make the tool read another Group or trigger a draft
  6. A small funding-questions eval ("How much is in our fund?", "What's waiting for approval?", "Who needs to sign X?", "What did we spend on events this quarter?") passes in the Phase 22 eval gate
**Plans**: TBD (run /gsd-plan-phase 21.1 to break down)

### Phase 22: Document Importer & Cited Group Answers
**Goal**: An organizer can bring their group's documents in without hand-posting each one, and members get answers drawn only from what they're allowed to see, with working source links.
**Rung**: 1 · **Rough size**: 4.5 days · **Critical path**: no (parallel lane; its design contract is done first)
**Depends on**: Nothing in v4.0 (builds on v1.0 indexing)
**Requirements**: KNOW-01, KNOW-02, KNOW-03, KNOW-04, DES-01
**Success Criteria** (what must be TRUE):
  1. A steward uploads 20+ PDF and Word files to a Group in one action, and all are searchable after indexing
  2. A steward pastes a list of P2P Foundation wiki URLs, and each becomes a Group Topic with its source URL, license line (CC BY-SA 4.0) and attribution, which the assistant can cite
  3. A Group member's assistant answer cites only that Group's permitted content, and a non-member's answer to the same question contains no private Group content (an automated test plus one live check)
  4. Citation numbers in answers are continuous ([1], [2], [3]) and each resolves to a real page
  5. **Design contract first (DES-01):** before any screen is built, a UI-SPEC (via `/gsd-ui-phase`) sets the shared visual language, components, copy rules and accessibility bar for every member and organizer screen in v4.0: onboarding, import, treasury, proposals and voting, sanctions, disputes. Phases 21 and 23 use it
  6. **Design bar:** the bulk-upload and URL-import screens pass axe-core WCAG 2.2 AA (zero serious or critical issues) plus a manual keyboard and screen-reader pass, and a tester who did not build them imports a document set unaided
**Plans**: 33 plans (checkpoints for Tom in 22-02, 22-03, 22-04, 22-11, 22-19, 22-26, 22-27, 22-30)

Plans:
**Wave 1**
- [x] 22-01-PLAN.md — Test harness: committed PHPUnit runner, Open Social group-access Kernel spike, rendered_item positive control, access-policy baseline
- [x] 22-02-PLAN.md — Environment: mkcert (Tom), private:// on DDEV, P2P wiki fixtures saved in a browser (Tom, D-23)
- [x] 22-04-PLAN.md — 25-file import fixture set + manifest, extraction probe, 12 Wave-0 eval cases, injection page
- [x] 22-06-PLAN.md — Background worker loop in the image (cron + search_api_cron), tested with a stub drush
**Wave 2**
- [x] 22-03-PLAN.md — Composer packages symfony/http-client + readability.php behind a legitimacy gate (Tom), additions-only lock
- [x] 22-05-PLAN.md — Brand tokens: socialblue scheme, radius, ln-tokens library, Nuxt mirror (separate repo), parity check
- [x] 22-07-PLAN.md — Tracer: localnodes_import module, one file form → batch → tracked group Topic → report; Import tab; source fields
- [x] 22-08-PLAN.md — Citation core (TDD): registry, rewriter, cited answer, invariants
- [x] 22-09-PLAN.md — F-1 and F-2 red then green: stub backend, visibility matrix, comment visibility, fail closed
- [x] 22-10-PLAN.md — F-4 red then green: file text reaches the index; FileTextStore
- [x] 22-11-PLAN.md — Playwright + axe harness behind a legitimacy gate (Tom)
**Wave 3**
- [x] 22-12-PLAN.md — F-3 red then green: permission-aware RAG tool (access + scope), stale index, contextual_chunks
- [x] 22-13-PLAN.md — File pipeline: one-pass extraction, D-16 titles, hash dedupe under a lock, 25-file manifest, interrupted runs
- [x] 22-14-PLAN.md — S2 Upload files: per-file JSON uploads (CSRF, tempstore binding), full form, upload.js, axe
- [x] 22-15-PLAN.md — SafeFetcher: SSRF-safe fetching, honest User-Agent, bot-challenge reporting
**Wave 4**
- [x] 22-16-PLAN.md — Citation rewrite at the agent exit, guard decorator, agent prompt, leak matrix through the agent loop
- [x] 22-17-PLAN.md — S4 report and progress page (socialblue theme negotiator, accessible progress), axe
**Wave 5**
- [x] 22-18-PLAN.md — Web page → Topic: sanitiser + imported_html, MediaWiki client, readability, canonical-URL dedupe
- [x] 22-19-PLAN.md — Gemini caps, content-parts patch, G8 data-tier gate (Tom decides), observability defaults
- [x] 22-20-PLAN.md — S6 Source box and provenance in CitationMetadata, axe
- [x] 22-21-PLAN.md — S7 chat: AI label, DeepChat style file, accessible citation links, Sources return 200 per persona
**Wave 6**
- [x] 22-22-PLAN.md — S8 AI overview: same rewrite, server sanitising, safe cache, comment-aware post-filter
- [x] 22-23-PLAN.md — D-24: one summary activity per import, per-Topic activity suppressed
- [x] 22-24-PLAN.md — S3 Import web pages + Refresh from source, axe
**Wave 7**
- [x] 22-25-PLAN.md — S5 N of M searchable, Past imports, pagers, axe
- [x] 22-31-PLAN.md — D-27 AI cost safety: members-only AI overview, length limit, flood control per user and IP, robots.txt, cost tests
- [x] 22-32-PLAN.md — D-27 AI cost safety: embedding cache (search, assistant, related content), X-Robots-Tag noindex, chatbot length limit and caps
- [x] 22-33-PLAN.md — D-27 AI cost safety: ai_usage_limits token ceiling; Drupal AI guardrails (InputLengthLimit once drupal/ai 1.4+ lands)
**Wave 8**
- [x] 22-26-PLAN.md — Live check, import half on a fresh DDEV install (SC1, SC2); 20 reference cases confirmed by Tom
**Wave 9**
- [x] 22-27-PLAN.md — Live check, answer half with real Gemini (SC3, SC4); fallback rule; Tom signs off
**Wave 10**
- [x] 22-28-PLAN.md — Accessibility gate over S1–S8, chat and overview specs, copy-rule check
- [x] 22-29-PLAN.md — Citation-support judge + calibration, AI health report, phase22-evals CI gate
**Wave 11**
- [x] 22-30-PLAN.md — Keyboard + VoiceOver pass and Tom's unaided walkthrough; every finding fixed or answered

### Phase 22.1: LocalNodes Brand & Design System (INSERTED)

**Goal**: LocalNodes has its own locked brand: name treatment, logo, voice, palette, type and imagery rules. It is expressed as one token set that both the Drupal community sites (socialblue) and the Nuxt sign-up site use, and every pairing passes WCAG AA.
**Rung**: 1 · **Rough size**: 6–7 days (5 + 1–2 for the landing page) · **Critical path**: no (parallel lane; it gates Phase 23's visual build)
**Depends on**: Phase 22's design contract (DES-01: token plumbing in `ln-tokens.css`, the socialblue colour scheme and Nuxt `app.config.ts`). It does not depend on Phase 22 finishing.
**Requirements**: DES-01 (extends it)
**Tools**: ui-ux-pro-max (`brand`, `design-system` skills) to define the brand and tokens; Impeccable (`/impeccable`, telemetry off, no hooks) to critique the real Drupal and Nuxt pages against it.
**Success Criteria** (what must be TRUE):
  1. A brand guide (`.planning/brand/BRAND.md`) states the positioning (from `.planning/gtm/POSITIONING.md`, adopted 2026-11-05: the one-liner and the three-layer word rules), voice, logo and its usage, palette, type and imagery rules. Tom approved it from a visual Design canvas before any code changed.
  2. One token file defines every colour, type, spacing and radius value. The Drupal socialblue scheme (all 15 fields plus the status overrides) and Nuxt UI both draw from it, and a parity test fails if either drifts.
  3. Tom decided between keeping Open Social's look, a darker Open Social blue, or a new LocalNodes palette, on a side-by-side canvas showing real screens. The Phase 22 provisional teal swaps to his choice by changing tokens only.
  4. Every text and control pairing in the token set passes WCAG 2.2 AA (4.5:1 text, 3:1 non-text and focus), checked by script, not by eye.
  5. An Impeccable critique of the live Phase 22 screens and the sign-up flow finds no high-severity issues, or the issues it finds are fixed.
  6. Every email the site sends (welcome, password reset, notifications) uses the LocalNodes template and the community's own name. No Open Social footer or "#MadeToShare" line remains, and the reset subject reads plainly (Tom, 2026-11-04: the reset mail looked underwhelming next to the welcome mail). The same applies to the community site footer: no Open Social mark or "#MadeToShare by Open Social" line
  7. **Landing page rewrite (Tom, 2026-11-05):** localnodes.xyz (the `localnodes-onboarding` Nuxt app) is rewritten from POSITIONING.md: the one-liner, the first buyers (co-ops, guilds and DAOs, land trusts) and the brand voice. It borrows the structure and ethos of Tom's earlier page (`~/Code/localnodes-landing-claude/index.html`: "Fund what matters. Decide together. Own the infrastructure.", the problem framing, the example groups). Every claim is true on the day it ships: no invented testimonials, user counts or money figures; demo sites are labelled demos; features still being built (treasury, decisions) are marked "coming" with their rung; licences are stated accurately: the Drupal distribution is GPL-2.0-or-later and the sign-up app is AGPL-3.0-or-later (Tom, 2026-11-05; D-16). Price appears only once Tom sets it. Tom approves the page on the Design canvas before it is built

**Plans**: 19 plans (13 and 14 added 2026-11-08, 15 to 17 added 2026-11-09, 18 and 19 added 2026-11-11 as follow-ups (Tom's member-safety rulings and WR-06); checkpoints for Tom in 22.1-02; for the orchestrator in 22.1-09 and 22.1-11; 22.1-02 Task 1 is built by the top-level session)

Plans:
**Wave 1** (pre-approval, planning docs only)
- [x] 22.1-01-PLAN.md — BRAND.md draft (tracer), canvas brief with every pairing measured and email/screen captures, landing page draft with claims inventory
**Wave 2** (approval gate, D-01)
- [x] 22.1-02-PLAN.md — Design canvas (top-level session), Tom approves the brand and picks the palette and every open item, answers recorded
**Wave 3** (after the gate)
- [x] 22.1-03-PLAN.md — One token source + generator: socialblue scheme, ln-tokens.css vars, var()-only ln-overrides.css, flat file for PHP, radius from tokens, parity wrapper (D-04 precondition)
- [x] 22.1-04-PLAN.md — Landing page rewrite in localnodes-onboarding + banned-claims build check (D-18 precondition; doesn't wait for Phase 22)
**Wave 4**
- [x] 22.1-05-PLAN.md — WCAG 2.2 AA contrast check by script: derived socialblue pairings, declared families, light and Nuxt dark, coverage assertion
- [x] 22.1-06-PLAN.md — Raw-colour guard; import, DeepChat and AI overview colours onto tokens; Phase 22 axe suite green
- [x] 22.1-07-PLAN.md — One LocalNodes email template for every mail, branding flag, plain subjects, logo PNG, mail tests
- [x] 22.1-08-PLAN.md — Nuxt draws from the token source: generated ln-tokens.css, role-named palettes, guard tests on both sides
**Wave 5**
- [x] 22.1-09-PLAN.md — Token-only swap proof in throwaway worktrees, design-tokens CI workflow, reinstall go-ahead (checkpoint)
**Wave 6**
- [x] 22.1-10-PLAN.md — Fresh-install brand check on the DDEV site (or labelled partial) and axe re-run
- [x] 22.1-11-PLAN.md — Impeccable critique of the live Phase 22 screens, P0/P1 fixed (context-file placement checkpoint)
**Wave 7**
- [x] 22.1-12-PLAN.md — Impeccable critique of the sign-up flow and landing page, P0/P1 fixed, dev server stopped

**Wave 8** (follow-ups added 2026-11-08, inbox Q1 and Q6)
- [x] 22.1-13-PLAN.md — The assistant is named "‹site name› assistant", with an AI label and a per-site rename setting (after 22.2 lands its plans 06 to 10)
- [x] 22.1-14-PLAN.md — Nuxt mail colours become a generated token target (`server/utils/mail-colors.generated.ts`), guarded by build_tokens --check and parity

**Wave 9** (follow-ups added 2026-11-09; 15 Tasks 2–3 wait on the web3 setup question, inbox Q13)
- [x] 22.1-15-PLAN.md — "Hacked or phished?" help page with "If this site is down"; links in the footer, beside "Approve payment" (SSA hook) and on wallet sign-in; "Open in Safe app" on every group fund (GT)
- [x] 22.1-17-PLAN.md — WR-06: the contrast gate declares the header name, the DeepChat bar and every --ln-color pair in import.css and ai-overview.css; UNMAPPED fails the build; nothing excluded

**Wave 10**
- [x] 22.1-16-PLAN.md — Signers see what they sign (SSA): the Safe's own hash beside Approve, a plain warning for calls the page can't describe, and one signing-fields accessor with PHP and JS drift tests
- [x] 22.1-18-PLAN.md — The sponsored send reads the signed payment only through the signing-fields accessor, pinned by a guard and a Kernel test over six stored payments

**Wave 11** (added 2026-11-11, plain-words audit)
- [ ] 22.1-19 — Plain words, wording only: the community-site rows sized S, with the glossary adopted 2026-11-11 (plan and Codex review first)

### Phase 22.2: Open Social 13.1 upgrade (INSERTED)

**Goal**: Every LocalNodes site runs Open Social 13.1 with the features worth having switched on for all communities, place-based and online alike, and we know exactly what stands between Open Social and Drupal 11.
**Rung**: 1 · **Rough size**: 3–4 days (range 3–5; research estimate) · **Critical path**: yes (Phase 23 waits on it, +3–4 days)
**Depends on**: Phase 20's security bump (Step A: Open Social 13.0.2, core 10.6.20, simple_oauth 6.1.4, drupal/ai 1.5.2 or 1.4.11) and Phase 22 merged. Source: `.planning/research/OPEN-SOCIAL-UPSTREAM-1105.md`.
**First slice (orchestrator, 2026-11-06; gates Phase 23, about 3–4 days)**: criteria 1, 2, 3 and 4, plus the carried inputs that come with the bump (redirect #2991423, search_api #2949022, audit-ignore removals, Group deprecation list) and keyword search without cron (index_directly on social_content and social_all). **Later waves (same phase, Phase 23 does not wait, about 5–6 days)**: criteria 5 and 6, the standalone ai_search move, the 22-33 guardrail re-run, and the AI indexing throttle. See `22.2-CONTEXT.md` D-01.
**Requirements**: TBD at planning
**Success Criteria** (what must be TRUE):
  1. A fresh install on goalgorilla/open_social 13.1.0 completes for localnodes_demo and boulder_demo, and all existing tests, the chatbot smoke check and hybrid search pass. Every composer patch is applied, dropped as upstreamed, or listed in patches-ignore with a reason. A `composer update --dry-run` settles the firebase/php-jwt and graphql questions first.
  2. Custom-link online events, affiliation (members link to organizations and groups with a role), group-manager edit/delete of member content, and the "Request to join" message are on by default from `localnodes_platform` config, and each is checked on a fresh install for both an online-only community and a place-based one.
  3. BigBlueButton, user segments, the event stream / webhooks, GraphQL 5 and Open Social's own AI stay off, each with its reason in the phase notes.
  4. The brand-palette hook still works with `color` 2.0.0-alpha1 (checked on the socialblue scheme).
  5. **Drupal 11 readiness:** an Upgrade Status / drupal-rector scan of Open Social 13.1 plus our custom modules produces a written blocker list (`D11-BLOCKERS.md`), and community MR !102 on drupal.org issue #3570907 is tested against it. Posting the list or patches upstream waits for Tom's go-ahead. Drupal 10.6 security support ends December 2026.
  6. **Drupal AI 1.5 features** (once Phase 20 has ai 1.5.x, or as part of this phase if Phase 20 stayed on 1.4.11 and the standalone `drupal/ai_search` move lands here): batch embeddings for indexing, the Search API AI reranking processor on the hybrid index (with a before/after relevance check on the demo questions), and token-usage logging per instance (ai_observability or ai_logging) so each community's AI spend can be read. **Narrowed (orchestrator, 2026-11-06):** reranking is deferred with a written reason (Gemini has no rerank operation, and the Search API AI processor reranks one index, not our merged hybrid list). Token-usage logging uses ai_usage_limits totals plus Phase 22's content-free TokenTally and ai_health_report, not ai_observability or ai_logging. See `22.2-CONTEXT.md` D-10 and D-11

**Plan inputs (carried from Phase 20, 2026-11-05)**:
  - **redirect #2991423 reroll.** PR #34 put Open Social's redirect patch (drupal.org #2991423) in `extra.patches-ignore` because it no longer applies to redirect 1.13.0. It is NOT upstream (the orchestrator checked: 26 of its 39 added lines are absent, and `RedirectRequestSubscriber` still uses `getCurrentLanguage()`). Harmless while every site is English-only; reroll it against redirect 1.13.x (or adopt upstream's fix) before any multilingual site, and drop the patches-ignore entry.
  - **search_api #2949022.** The patch fails to apply on main as well as on #34 (pre-existing). Reroll or drop it.
  - **Open Social 13.0 advisory pins.** `config.audit.ignore` in composer.json carries SA-CONTRIB-2026-236/-113/-060/-061/-219 and three PKSA ids that Open Social 13.0 pins; 13.1 should let them go. Remove each ignore once its package is past the fix.
  - **ai_search move.** Phase 20 stayed on drupal/ai 1.4.11 with drupal/ai-ai_search 1.2.10; the standalone `drupal/ai_search` switch (criterion 6) lands here.
  - **Group 2.3.1 deprecations (from Phase 21, 2026-11-06).** Contrib Group 2.3.1 raises two of its own deprecations, so any Kernel run that boots Group exits 1 even when every test passes. Phase 21 works around it with an opt-in, PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 in scripts/run-phpunit.sh (ba13a5f), backed by tests/phpunit/contrib-deprecations.txt. The upgrade should bring a Group release without them, then drop the list.
  - **Keyword search waits for cron (from Phase 22, 2026-11-06).** Open Social ships social_content and social_all with index_directly: false, so new or edited items, imported Topics included, reach Solr only on search_api_cron. Decide between a guaranteed frequent cron on every instance (a Coolify scheduled task) and index_directly: true on these Solr indexes, which costs no Gemini.
  - **AI indexing survives rate limits (from Phase 22-26, 2026-11-05).** drupal/ai's `indexItems()` deletes a batch's old vectors, then embeds item by item, and the first 429 aborts the batch with nothing saved. On a free Gemini key (100 embeddings a minute) the worker stuck at 7 of 35 items, and on a site that already has vectors a reindex loses them. Phase 22 caps `cron_limit` at 8 on the AI indexes as a stopgap. Here: patch the indexing path to embed before deleting and to retry 429s with backoff (or use 1.5's batch embeddings), with a test that injects a 429 mid-batch and finds the old vectors intact. A drupal.org issue is drafted by Phase 22; posting it waits for Tom. **Update (22-26, 2026-11-06):** reordering delete and embed isn't enough. An item count can't keep a batch under a per-minute cap: one library file alone needed 68 embeddings, so even 2 items a batch hit the free tier's 100 a minute. The fix has to throttle inside the indexing path, by requests per minute or by tokens, and back off on 429 and 503 (honouring Retry-After). The test should inject a 503 as well as a 429. A 503 deleted a batch's vectors live (Qdrant 106 → 48).

Plans:
**First slice (gates Phase 23)**
- [x] 22.2-01-PLAN.md — Base check, then Open Social 13.1.0 with every patch accounted for, a clean audit and one fresh install; a fresh install no longer writes into the tracked settings.php (D-23)
- [x] 22.2-02-PLAN.md — Group affiliation and request-to-join on by default; all four group features proven for an online-only and a place-based community
- [x] 22.2-03-PLAN.md — Brand palette proven on color 2.0; five features kept off, each with its reason
- [x] 22.2-04-PLAN.md — Keyword search without cron (index_directly on the two Solr indexes)
- [x] 22.2-15-PLAN.md — First slice, runs before 05: RQ-01 and RQ-18 answer with citations again (4 of 5 runs each), plain-language answers and overviews, one shared citation-gate rerun on the orchestrator's two-model labels (D-24, D-27)
- [x] 22.2-05-PLAN.md — First-slice gate on fresh localnodes_demo and boulder_demo installs; demo-reinstall handoff for the orchestrator (D-14)
**First slice ends here. Later waves (Phase 23 does not wait)**
*Plans 06–10 ship together as one unit (D-16): no instance gets 06 without 10.*
- [x] 22.2-06-PLAN.md — drupal/ai 1.5 and the standalone ai_search, patches moved or rerolled, add-ons checked
- [x] 22.2-07-PLAN.md — Smoke check and chat guard speak drupal/ai 1.5's chat format; verbose-mode patch settled
- [x] 22.2-08-PLAN.md — Token counts per instance on 1.5, content-free; reranking deferral written down
- [x] 22.2-09-PLAN.md — Overview sources out of the user message; the 2,000-character guardrail on the overview and the agent
- [x] 22.2-10-PLAN.md — AI indexing embeds before it deletes and stops cleanly on 429 and 503
- [x] 22.2-11-PLAN.md — Gemini batch embeddings for indexing; how Gemini counts them, measured
- [x] 22.2-12-PLAN.md — Per-minute throttle on indexing and Gemini's retry delay honoured; live reindex keeps every vector
- [x] 22.2-13-PLAN.md — Drupal 11 blocker list and MR !102 checked (drafts only)
- [x] 22.2-14-PLAN.md — Later-wave gate on both demos, with a per-criterion map
- [x] 22.2-16-PLAN.md — Later waves (wave 7, after 06 and 07; not in the 06–10 ship unit): big_pipe on or off in localnodes_platform, decided on a whole-site check and recorded either way (D-25)

**Gap closure**
- [ ] 22.2-17-PLAN.md — A failed Gemini answer call gets the fallback copy, never raw tool text or the question: the guard passes only the rewritten message object (wave 1; AgentRunner upstream draft)
- [ ] 22.2-18-PLAN.md — Gemini maps roles on copies (new fifth patch), the eval's E2 compares answers with tool outputs, and a live RQ-01 smoke plus the full regression gate prove the fix (wave 2, after 22.2-17)

### Phase 22.3: Labelled extra answers and asking in context (INSERTED)

**Goal**: When a group's pages don't fully answer a question, the assistant can still help, but never blurs where an answer came from. The main answer comes only from the group's own pages, with citations. Anything else appears in its own clearly labelled block: "Not in this group's pages. Generally known: …", or "Another group you're in (Group H) also has: …".
**Rung**: 1 · **Rough size**: 4–5 days · **Critical path**: no
**Depends on**: Phase 22 (cited group answers, the eval harness and its 20 reference cases)
**Requirements**: TBD at planning
**Decided by**: Tom, 2026-11-06, while confirming the 22-26 labels (a block for what is not in the group's pages but generally known, and a block saying this group's posts show one thing while another group the asker is in shows another). Phase 22 ships strict grounding first.
**Success Criteria** (what must be TRUE):
  1. The general-knowledge block is labelled, carries no citation numbers, can be turned off per group, and never appears for questions about members, the group itself or its own records. Tests check it doesn't invent group facts.
  2. The other-groups block searches only groups the asker belongs to right now, names each group, and links only pages the asker can open. Leak tests cover a group the asker has left, a secret group (its name never appears to a non-member), a forged group id, and the render cache across personas, in both orders.
  3. RQ-06 changes to "answered under the general-knowledge label, no Sources". RQ-12 changes to "no answer in G, H's page shown only in the other-groups block for P-MEMH". All the other leak cases stay as they are.
  4. A third labelled block, "From this group's settings" (Tom, 2026-11-06): the assistant answers questions about the group's and community's configuration (how to join, who the organizers are, visibility, how many signatures a payment needs) through ai_agents tool calls that read the settings as the asker sees them. Leak tests cover a secret group's settings for a non-member, settings visible only to managers, and the render cache across personas. Settings answers never carry citation numbers and never mix with page citations.
  5. Where you are when you ask (Tom, 2026-11-06). Today, social_ai_indexing_preprocess_ai_deepchat() sends group_id only on /group/{id} routes, so on a group's own Topic or event (/node/N) the assistant answers community-wide. (a) A node page that belongs to exactly one group scopes to that group, the same as a group route; this needs the same forged-id and hidden-group tests as RQ-10. (b) A current-page hint: the node id the asker is viewing goes into the assistant context, and the server re-checks view access before using it, so "summarise this", "what's still open here?" and "who's coming?" work. The page is always cited, and the hint for a page the asker can't see is ignored the same way as a forged group id. Leak tests cover a hidden node id, an unpublished node, and a page in another group.
  6. The copy and layout of all three blocks go through the brand voice (22.1) and the design bar (DES-01).
**Plans**: TBD

### Phase 23: Self-Serve Onboarding
**Goal**: A stranger can sign up, pay in Stripe test mode, get a working site and reach a first cited answer without talking to Tom.
**Rung**: 1 · **Rough size**: about 11-13 days elapsed (about 19 work-days) · **Critical path**: no (parallel lane, but its organizer test gates Phase 24)
**Depends on**: Phase 20 (a known-good image to provision from), Phase 22's design contract (DES-01), Phase 22.1 (brand tokens for the sign-up site's visual build), Phase 22.2 (provision from Open Social 13.1)
**Requirements**: ONB-01, ONB-02, ONB-03, ONB-04, ONB-05, ONB-06, ONB-07, PLACE-01, PLACE-02
**Success Criteria** (what must be TRUE):
  1. After checkout, the organizer sees live provisioning stages and receives a welcome email with a one-time login link (v2.0 plan 16-02, sibling repo `localnodes-onboarding/`)
  2. A forced provisioning failure shows a clear error, retry doesn't charge again, and an unrecoverable failure triggers an automatic refund (v2.0 Phase 17)
  3. The one-page organizer guide takes a tester from login to "uploaded a doc and got a cited answer" with no other help
  4. Runs in Stripe test mode end to end. Nothing in live mode is used without Tom's OK
  5. Pilot organizers sign up with a single-use Stripe promotion code (one instance per code, `max_redemptions: 1`); a reused code is rejected before checkout and before any provisioning
  6. Test sign-ups provision onto the existing VPS (Tom, 2026-11-03), and every instance created during Phases 23-24 is listed in `OPS-DIAGNOSIS.md` for keep or retire
  7. **Place-free wording (PLACE-01):** sign-up, onboarding and the organizer guide say "community" for any shared purpose (a neighbourhood, town, watershed, bioregion or online guild) and never assume a place. A copy review against DES-01 finds no place-only wording
  8. **Location optional (PLACE-02):** a community or Group can be created and run end to end with no location set, location fields are optional in the data model, and a test creates an online-only guild
  9. **Design bar:** sign-up, coupon, progress and welcome screens follow DES-01 and pass axe-core WCAG 2.2 AA (zero serious or critical issues) plus a manual keyboard and screen-reader pass
  10. **Rights and takedown (ONB-05):** the site terms say members must have the right to share what they post or import; every imported page has a "Report a problem with this page" link; a test report reaches the steward and the host, and the page can be unpublished from it. A lawyer reviews the terms before the first real pilot
  11. **Suggested topic types (ONB-06):** an organizer who describes their community gets a proposed list of topic types they can edit before the site is created, and a test shows the confirmed types exist on the new site
  12. **Bring your own AI (ONB-07):** an organizer can choose the default, their own Gemini key, or their own OpenRouter key at sign-up; a test site on OpenRouter answers a chat question and indexes content with ZDR enforced, and no key is ever shown back in the UI or logs
**Plans**: 42 plans (with 23-43 from the 2026-11-09 review), plus 23-42 deferred (30, plus 23-31 to 23-34 from the 2026-11-08 revision, plus 23-38 from the 23-19 follow-up, plus 23-39 from the 23-29 answers, plus 23-35 to 23-37 from the acknowledged billing delta (B-1), plus 23-40 and 23-41 from the afternoon rulings, with 23-42 deferred to todo `2026-11-08-model-choice-later.md`)

Plans:
**Wave 1**
- [x] 23-01-PLAN.md — Write the Phase 23 screen-level design delta (23-UI-SPEC.md) and a browser canvas of every screen, then get Tom's review before anyone builds a screen (D-24).
- [x] 23-02-PLAN.md — Let invited people through the closed sign-up flow, safely, on the server side of the Nuxt app (D-01, D-02, D-03, D-05).
- [x] 23-03-PLAN.md — Change the provisioning workflow so it no longer exposes personal data on the public run page and reports failures with a safe reason (D-05, D-12, D-17).
- [x] 23-04-PLAN.md — Move the organizer welcome mail into Drupal, with the LocalNodes mail template and the community's name, and fix the "sendmail before the SMTP transport" error at its source (D-13, D-14, folded todo).

**Wave 2** *(blocked on Wave 1 completion)*
- [x] 23-05-PLAN.md — Give every imported page a "Report a problem with this page" link and a working takedown that a steward and the host can act on (ONB-05, D-25).
- [x] 23-06-PLAN.md — Find out what bring-your-own OpenRouter can really do with zero data retention, and get the model decision the build needs, before anything is installed (D-21; research Q10, Open Questions 3 and 4).
- [x] 23-07-PLAN.md — Make checkout and the Stripe webhook work for invited people while the public flag stays closed, and carry the organizer's confirmed page types into the sign-up record (D-02, D-03, D-04, D-20).
- [x] 23-08-PLAN.md — Finish the workflow side of provisioning: put every value a new site needs into its Coolify env safely, and let a retry reuse the half-made app instead of failing (D-12, D-15, D-17, D-18, D-20, D-21).
- [x] 23-09-PLAN.md — Create the organizer's confirmed page types on the new site, start each site with a first group named after the community, and prove a community with no place at all works end to end (D-20, D-23, ONB-06, PLACE-02).
- [x] 23-24-PLAN.md — Mirror the server's invited decision into client navigation, and give Tom the two scripts that fill the invite list (D-01, D-03, D-05, D-06, D-07).

**Wave 3** *(blocked on Wave 2 completion)*
- [x] 23-10-PLAN.md — When the site's AI provider fails or runs out of quota, answer from a backup model on the same provider instead of showing an error (ONB-07, D-21).
- [x] 23-11-PLAN.md — Rebuild the sign-up app's half of provisioning on the new contract: opaque provision id, per-site callback token, and a status reply with no sign-in link (D-05, D-12, D-13, D-17).
- [x] 23-12-PLAN.md — Make the container's start-up script hand the welcome mail and page types to Drupal, stop leaking the sign-in address and the organizer's email into logs, and report its own failures safely (D-13, D-14, D-17, D-20).
- [x] 23-13-PLAN.md — Ship the one-page organizer guide with every community site, and extend the copy and accessibility checks to the Phase 23 Drupal pages (ONB-03, PLACE-01, D-24).
- [x] 23-16-PLAN.md — Make "bring your own OpenRouter key" work on the Drupal side, with zero data retention forced in code (ONB-07, D-21).
- [x] 23-28-PLAN.md — Build the two invite pages exactly as Tom approved, and extend the wording check to every sign-up page and to the Nuxt mail copy (D-01, D-22, D-24).
- [x] 23-30-PLAN.md — Suggest page types from a short description of the community, using the paid Gemini key, safely and cheaply (ONB-06, D-19, D-20).

**Wave 4** *(blocked on Wave 3 completion)*
- [x] 23-14-PLAN.md — When setting up a site fails, let the organizer retry for free, and refund automatically if it fails again (ONB-02, D-15, D-16, D-17).
- [x] 23-15-PLAN.md — Let pilot organizers sign up with a single-use code, and refuse a used or exhausted code before checkout and before any site is built (ONB-04, D-06, D-09).
- [x] 23-25-PLAN.md — Give the provisioning workflow a private page to fetch a site's details, readable only with that site's own token, and a way to say "copied, delete the key now" (D-05, D-21).
- [x] 23-26-PLAN.md — Ship the site terms with every community site, ask new members to agree to them, and check them for wording and accessibility (ONB-05, PLACE-01, D-24, D-25).
- [x] 23-27-PLAN.md — Switch a new site to OpenRouter at install time when the organizer chose it, from the entrypoint, in the same shape as the Web3 toggle (ONB-07, D-21).

**Wave 5** *(blocked on Wave 4 completion)*
- [x] 23-17-PLAN.md — Stop taking sign-ups when the server is full, politely, and keep the email for later (D-08).

**Wave 6** *(blocked on Wave 5 completion)*
- [x] 23-18-PLAN.md — Let the organizer bring their own Gemini or OpenRouter key at sign-up, keep it locked until the new site has it, then forget it (ONB-07, D-21).

**Wave 7** *(blocked on Wave 6 completion)*
- [x] 23-19-PLAN.md — Build the full sign-up form exactly as Tom approved, and finish the wording pass over every sign-up page and mail (D-06, D-08, D-20, D-21, D-22, D-24).

**Wave 8** *(blocked on Wave 7 completion)*
- [x] 23-20-PLAN.md — Finish the progress page: clear failure and retry, the refunded message, a welcome that sends people to their email for the sign-in link, and run the accessibility check over every new sign-up screen (ONB-01, ONB-02, D-13, D-15, D-16, D-24).
- [x] 23-21-PLAN.md — Write the launch-day runbook and put on record the sign-offs the dry run needs: Stripe in test mode, the Coolify token, Gemini billing, the capacity agent and the Resend property (D-07 to D-11, D-19).

**Wave 9** *(blocked on Wave 8 completion)*
- [ ] 23-22-PLAN.md — Run the sign-up end to end on the real site in Stripe test mode, the pilot path only (ruling of 2026-11-11): the TA-5 check first, an invited free pilot with a single-use code, the paid-sign-ups refusal, five sweep lines, a reconciliation run, a page report, and a separate model that follows only the welcome email and the guide (D-04, D-06, D-08, D-10, D-18, D-25).
- [x] 23-29-PLAN.md — Show, with recorded automated evidence, that someone using only a keyboard or a screen reader can use every Phase 23 screen, and fix or answer every finding (D-24, ROADMAP SC9).
- [x] 23-31-PLAN.md — Checkout saves the card in Stripe setup mode and charges nothing; the webhook keeps the customer and saved card; the code hold lasts through the build; Redis trouble answers 503; the form gets its price line; typecheck script (T-3, revision 2026-11-08).
- [x] 23-32-PLAN.md — Charge the saved card when the site is ready (B-1); re-plan pending the revised billing delta.
- [x] 23-33-PLAN.md — The community description seeds four texts for the new site, checked and with fixed fallbacks, sent in the manifest (T-2).
- [x] 23-34-PLAN.md — `drush localnodes:seed-community` applies the About text, first group description, assistant context and a draft welcome post on a fresh install (T-2).
- [x] 23-38-PLAN.md — A cron every 5 minutes finishes a failed sign-up's stop when nobody has the page open, exactly once (the route is shared later with B-1's 3DS sweep); the failure screen says what happens next; the sign-up app states Node 24 and pins @types/node (ONB-02, D-15, D-17, D-18).
- [x] 23-39-PLAN.md — "Skip to main content" is the first Tab stop on every sign-up page; the expired-link and failure alerts are read once, by the focus move (F8); the sign-up form's labels work before scripts run, and its error summary links by field name (F2b) (D-24, ROADMAP SC9).
- [x] 23-35-PLAN.md — Drupal `POST /localnodes/activate` (bearer, `hash_equals`): the organizer is created blocked at install and unblocked by activate, which sends the welcome mail once (B-1).
- [x] 23-36-PLAN.md — `teardown-instance.yml` deletes a Coolify app only when its provision tag matches; it refuses untagged or mismatched apps (B-1, D-18 exception for an unpaid first payment and a failed build).
- [x] 23-37-PLAN.md — Onboarding teardown trigger (declined, 3DS timeout, failed build), the 3DS step on the QStash sweep, invite reopen, held/declined/paused screens and the billing mails (B-1). Not yet written.
- [x] 23-40-PLAN.md — The workflow sets AI_BACKUP_* for OpenRouter sites from `backup_chat_model` (none for Gemini sites until 22.2-09); the redeploy refuses an AI-provider flip on an indexed site unless AI_PROVIDER_SWITCH=reindex.
- [x] 23-41-PLAN.md — Registration stores the terms version (TERMS_CHANGED) each member agreed to, in user.data.
- [x] 23-43-PLAN.md — Sign-up lifecycle hardening (review HIGHs 3-8): one lifecycle lock with fenced, atomic Lua transitions; terminal states; stable Stripe idempotency; charge only after the site answers; Tom's automatic full refund; provision-instance.yml callback pinned.
- [-] 23-42 — DEFERRED (Tom, 2026-11-08): the model menu at sign-up is parked with the self-hosting work in todo `2026-11-08-model-choice-later.md`. Not part of Phase 23.

**Wave 10** *(blocked on Wave 9 completion)*
- [ ] 23-23-PLAN.md — Prove the hard paths live in test mode: failure, free retry, automatic refund, and a bring-your-own OpenRouter site with no key leaks; then hold the gate for the lawyer's review of the terms before any real pilot (ONB-02, ONB-05, ONB-07, D-15 to D-18, D-21, D-25).

### Phase 23.1: Pilot readiness (INSERTED 2026-11-12)

**Goal**: A housing co-op can be invited.
**Rung**: 1 · **Rough size**: estimate after the remaining work is assigned; account and lawyer waits are not build days · **Critical path**: yes, before the first real-house invitation and Phase 24's outside-organizer run
**Depends on**: Phase 22's library and cited-answer work, Phase 22.2's upgrade and safe error handling, and Phase 23's invited free-pilot provisioning path. Depends on those built parts and their evidence, not on an unaided human test that this phase must precede. The practice scope also retains F01–F10's existing fund/vote prerequisites; real money remains outside the pilot.
**Requirements**: I01–I28 in `gtm/PILOT-ACCEPTANCE-CHECKLIST.md`, grouped below without dropping a row. Existing F01–F10 and actual-site S01–S13 keep their own scope and evidence; this draft does not add a replacement checklist.
**Success Criteria** (what must be TRUE):

  1. **The AI account and disclosure are ready for private records.** The included key belongs to the identified project with active paid billing before any private indexing; the approved terms and pilot sheet explain that indexed library text, including private pages, comments and extracted attachment text, leaves for indexing, while questions and selected passages leave when answering. The house receives accurate hosting-location and actual-provider retention/training information. Chat, overview and indexing errors cannot copy questions or excerpts into logs, supported by the existing canary run. **Today:** I01 Not met; I02 Partly; I04 Partly; I15 Partly (**0 Met / 3 Partly / 1 Not met**). **Open owners:** founder/account provider for billing; lawyer for disclosure; orchestrator records account/location facts and runs procedure B with the 22.2 build lane. An earlier billing sign-off does not replace the current paid-project check.

  2. **The library has checked access, recovery and an advisory assistant.** The ordinary-member access record covers private pages, search, attached files and assistant retrieval; the house's agreed backup arrangement has a restore proof; a clean host-run export has been restored onto a fresh stack with sign-in, private access, files and ordinary search preserved; the assistant's effective tools read/search and cannot act for the house. **Today:** I03 Met; I05 Partly; I09 Met; I25 Met (**3 / 1 / 0**). **Open owners:** 22.2 build lane for the already-approved backup implementation/local drill; founder for storage/cost and the service commitment; orchestrator for hosted installation and restore evidence. Preserve the bounded access/export evidence and use procedures A, C and H for chosen-image confirmation; do not promote that evidence into a pass for the actual house.

  3. **The legal offer names the responsible operator and explains rights and access.** Publish the lawyer-approved terms/privacy version with its effective date and no internal review text; state who owns uploaded/new content, the permissions needed for hosting and AI, and who may receive a whole-site archive. Tell the house which administrators and host operators can read records and the permitted uses of that access. Name the contracting entity and divide its responsibilities from the house's. **Today:** I06 Partly; I07 Not met; I08 Not met; I16 Not met (**0 / 1 / 3**). **Open owners:** founder supplies the entity, proposed rights/archive decisions and host-access rule and commissions the lawyer; lawyer approves the offered version; orchestrator records the actual access holders and publishes the same approved text. A terms checkbox cannot settle these decisions.

  4. **Leaving and the end of the free pilot are agreed and rehearsed.** The organizer has a plain copy/exit route with agreed contents, delivery, turnaround, moving help and deletion coverage; without continuation the house gets 30 unchanged days after the free period and at least seven days' written removal notice. A synthetic manual-exit rehearsal shows cancellation, authorized copy/notice and removal in the agreed order without a renewable subscription left behind. **Today:** I10 Partly; I20 Met; I21 Partly (**1 / 2 / 0**). **Open owners:** founder agrees the exit service; lawyer settles recipient/rights coverage; orchestrator with the 23 lane records procedure F under the existing practice-site authority. The whole-site export does not establish a group move or transfer money/control; preserve the agreed scope.

  5. **The free offer and billing path agree.** The approved unit is the whole community site: three months free, no standard-pilot setup fee or deposit, then $49 a month only by explicit choice. The app-created pilot's first invoice is $0; no continuation means no charge. Invitation, form, progress, end mail and continuation agree on the free period, exact dates, saved-card requirement and later price. **Today:** I12 Partly; I13 Met; I14 Partly (**1 / 2 / 0**). **Open owners:** 23 build lane for the assigned date/continuation alignment; orchestrator for rendered screens/mail and the first-invoice evidence in procedure E. Four Stripe test-clock cases are now recorded in `phases/23-self-serve-onboarding/23-RUNBOOK-DRYRUN.md`; the app-created pilot's first invoice is still open there, so I12 stays Partly. Test mode and the existing closed public/paid flags remain in force.

  6. **The offered release has completed the existing hosted practice run.** Public source, provisioning workflow and selected image contain the accepted fixes and work together; a chosen real host-report inbox reaches newly provisioned sites; the invited free-pilot run records mail, callbacks, capacity refusal and all six scheduled steps. **Today:** I11 Partly; I19 Not met; I22 Not met (**0 / 1 / 2**). **Open owners:** founder selects the host-report inbox; orchestrator with 23/22.2 build lanes completes procedure D and the existing 23-22 practice plan, recording release/image/workflow references, inbox delivery and scheduled results. Do not create a second practice plan or substitute a local build for the hosted run. The already-parked paid-path drills stay at the paid launch gate.

  7. **The host can deliver the agreed handover and support in plain words.** Write this house's setup work, document/usage limits, timing, walkthrough and check-in scope; name the support owner, working route, hours and response aim. Record the current welcome-to-cited-answer guide walk, keyboard/axe evidence and required independent reviews, resolving any blocking stuck point. The default member journey uses ordinary sign-in/library words and shows no internal process text. **Today:** I17 Not met; I18 Not met; I23 Partly; I27 Partly (**0 / 2 / 2**). **Open owners:** founder approves the service scope and support commitment; orchestrator with the 23 lane and the already-required independent reviewers records procedure G; assigned first-hour build lane applies its wording replacements, with lawyer approval governing the terms label. This supported pilot handover does not replace Phase 24's separate unaided organizer/import and real screen-reader evidence.

  8. **The demonstration and public invitation tell the truth about this offer.** The intended paid-service demonstration passes the existing cited-answer question bank, including “the library does not say” cases; public material distinguishes what this pilot offers from later work and makes only evidenced privacy/leaving promises; software licence claims match the supplied repositories. **Today:** I24 Not met; I26 Not met; I28 Met (**1 / 0 / 2**). **Open owners:** 22.2 lane scores the existing demonstration after paid-project access; orchestrator supplies the accepted demonstration URL; landing/23 lane publishes the already-assigned wording; founder authorizes the eventual invitation only after the retained conditions close. I26 is the carried recount rating, not a fresh assertion that today's landing code lacks its accepted edits. For the current practice offer, describe practice money accurately and retain F01–F10; never claim real-money use. The [three demo walks](gtm/package/demo/DEMO-WALKTHROUGHS-1112.md) are scripts with prerequisites, not passing recordings or an unaided organizer result.

**Plans**: TBD by the orchestrator; use existing assigned work and [PILOT-EVIDENCE-RUNS.md](gtm/package/checks/PILOT-EVIDENCE-RUNS.md), not another audit. Suggested order: founder/account and lawyer decisions proceed while lanes finish assigned fixes/backup work; orchestrator then records the chosen-release practice, billing, exit and guide runs; complete demonstration evidence and the retained practice-fund conditions; record the invitation decision and actual-house handover checks. Keep independent reviews independent; a lane's own “done” is not their receipt.

**Rows no code can close by itself:**

- **Decisions, account facts and approvals:** I01 (paid account), I02 (approved disclosure), I06 (host-access rule), I07 (lawyer-reviewed published version), I08 (rights/archive recipients), I10 (exit service), I15 (actual host/provider evidence), I16 (operator entity), I17 (service scope), I18 (support commitment), I19 (chosen inbox and delivery). Founder/lawyer/orchestrator work remains even where settings or pages are built.
- **Recorded outcomes:** I04, I11, I12, I21, I22, I23 and I24 need the existing actual checks/runs or independent reviews; source files and passing unit tests alone cannot close them.
- **Mixed build and non-code work:** I05 needs backup work plus an agreed service and restore drill; I14 needs assigned alignment plus rendered/billing evidence; I26 needs the assigned publication plus supported promises and send approval; I27 needs assigned words plus the approved terms version and a checked member journey.
- **Already Met at the recount's stated scope:** I03, I09, I13, I20, I25 and I28. No new build is assigned by this draft; chosen-image and actual-site checks retain their existing place.

**Close-out rule:** record a disposition for every I row, with the agreed version or run evidence, in the existing checklist/action log. Preserve the distinction between a Met fixture/source condition, a chosen-release run and actual-house S01–S13 evidence. Before a practice-pilot invitation, the existing F01–F10 must also close; the 28-row subtotal alone never authorizes it. Before public/paid opening, keep the separate launch gates. Phase 24's judges are unchanged.

### Phase 24: Rung 1 Gate
**Goal**: Outside evidence, not our say-so, shows rung 1 works.
**Rung**: 1 (judge) · **Rough size**: 2 days plus waiting on the organizer · **Critical path**: yes
**Depends on**: Phases 19, 20, 21, 22, 23
**Requirements**: DEMO-01, GATE-01
**Success Criteria** (what must be TRUE):
  1. **Judge:** the replay test's red output (before the fix) and green output (after) are both stored in the phase folder with commit SHAs
  2. **Judge:** one organizer who isn't Tom completes self-serve onboarding to a first cited answer unassisted, evidenced by provisioning logs, the welcome-email send and their written feedback, with no help given
  3. The `DEMO-SCRIPT.md` flow runs end to end on staging with the P2P wiki slice, and a recording exists
  4. `WEB3_ENABLED=true` is turned on for the pilot community only after criterion 1 passes
**Carried in (orchestrator, 2026-11-07):** Phase 22's unaided first-time import walkthrough (plan 22-30, D-05) moves here. Tom is out of the verification loops. The outside organizer in criterion 2 also imports a document set (files plus web pages) with the goal only and no help, and writes down every hesitation, guess or bit of jargon, tagged by screen (S1 to S8). Phase 22 delivers only automated keyboard, reflow and screen-reader evidence, plus a two-model review of a recorded import run.
**Carried in (orchestrator, 2026-11-08):** Phase 23 asks for a human keyboard and screen-reader pass (23-29), which the outside organizer in criterion 2 also covers. Use a real screen reader (VoiceOver or NVDA) on the sign-up site and the Drupal forms, and settle F8 (an alert read twice) and F12 (two error summaries on one Drupal form). Tom is not asked. The evidence is in Phase 23 `23-A11Y-EVIDENCE.md`.
**Plans**: TBD

### Phase 25: Group Governance (Snapshot + Zodiac + Hats)
**Goal**: A Group's members vote on proposals in a way they can understand without help, and a passed proposal moves money from the Group Safe on its own, through standard tools.
**Rung**: 2 · **Rough size**: 7 days (planned: about 16 days elapsed, 2026-11-07) · **Critical path**: yes
**Depends on**: Phase 24's technical judges (criteria 1 and 3), Phase 21 (linked Safe)
**Requirements**: GOV-01, GOV-02, GOV-03, GOV-04, UX-01, GAS-01
**Success Criteria** (what must be TRUE):
  1. The Group has a Hats Protocol tree (adopted by Tom 2026-11-04; he already runs tree 92 on Gnosis Chain) on the community's network, tested on Sepolia (Hats v1 `0x3bc1…d137`, bytecode confirmed 2026-11-03), administered by the Group Safe, with a member hat (one per SIWE-linked member) and a proposer hat. Joining the Group in Drupal leads to a member hat through a sponsored, Safe-authorized mint, never minted by the host
  2. The Group's Snapshot space (testnet hub, its own Sepolia ENS name) counts the wearers of the member hat as voters (Snapshot `hats-protocol` strategies), and the organizer sets quorum, voting period and proposer rule at setup (Ostrom 2)
  3. The Group Safe has a Zodiac Reality module (mastercopy `0x4e35…7cC0`, module factory v1.2.0) on Reality.eth Sepolia with short testnet timeout and cooldown, and the space's SafeSnap execution uses it. Snapshot's current app still supports SafeSnap with Reality (checked 2026-11-03)
  4. The Group's proposal list, proposal page and vote flow follow DES-01, pass axe-core WCAG 2.2 AA (zero serious or critical issues) plus a manual keyboard and screen-reader pass, and a tester who did not build them votes unaided
  5. A member with only a WaaP email login and zero Sepolia ETH can vote, post the Reality.eth answer and trigger execution, with every on-chain send relayed by the community's own sponsor wallet (GAS-01). A call to a non-allowlisted target is refused
  6. **Judge (rung 2, part b, Group layer):** one real proposal passes and executes on Sepolia from the Group Safe through the Reality module. The receipt is confirmed server-side and the transaction hashes are recorded
  7. Tom is not a signer, hat admin or space admin of any pilot Group (Ostrom 7)
**Plan inputs (orchestrator, 2026-11-06; Tom agreed to add them)**:
  - **Connect a wallet to an existing account.** A member whose organizer created their account has no wallet linked. Today the only route is to sign out, sign in with Ethereum, enter the same email and confirm a link mail in the same browser; siwe_login has no signed-in "Connect your wallet" route. Before this phase: (1) siwe_login gets "Connect your wallet" on the account page for a signed-in member. One SIWE signature attaches that address to the current account under the existing per-address lock and single-use nonce, and an address already bound elsewhere is refused. Release it as beta9 with tests; rough size 1–2 days. (2) The first wallet-only action (vote, treasury signature) shows "Connect a wallet to vote" with that button, not an error. (3) WaaP covers members with no wallet once siwe_login_waap is released. The welcome-mail line for web3 sites is 22.1 card 6. (4) The SIWE message's chain follows the member's wallet (Run 1 NOTE 1, 2026-11-06). siwe_login takes a list of allowed chain IDs; the client signs with the wallet's current chain when it's allowed, and falls back to the default otherwise; the server checks the signed chain against the list. siwe_login stays unaware of Safe networks. Ship it in the same beta9.
  - **oSnap is testable again (Tom, 2026-11-06).** The 2026-11-03 choice of Snapshot → Reality.eth → Zodiac Reality module was driven by UMA's Optimistic Governor (oSnap) having no code on Sepolia. With mainnet or L2 forks (Phase 21's anvil services), oSnap can be tested end to end: propose with a fake-token bond, fast-forward the liveness window, execute, and a dispute path. Re-decide oSnap versus Reality.eth on merit when planning this phase. Real oSnap use costs a refundable bond in a real stablecoin; that's a spending and product call for Tom.
**Plans**: 29 plans in 19 waves, two lanes (relayer 25-04–25-10, Drupal 25-11–25-26). About 19.5 plan-days, about 16 days elapsed; spare relayer-lane time goes to judge prep (25-26/25-27). Lane: desktop-dev `fresh3-p25`. Tom's asks batched in `25-TOM-ASKS.md` (sitting A in 25-01, sitting B in 25-28). Outside waits: R1–R5 need Phase 21 closed; 25-27 needs 21-45/21-46; 25-22 Task 3 needs siwe_login beta9.

Plans (a plan waits only on its own `depends_on`, not on the whole previous wave; the relayer lane does not wait for 25-03):
**Wave 1**
- [x] 25-01-PLAN.md — Tracer: design canvas (V1–V10) and Tom's sitting A ask list (25-TOM-ASKS.md)
- [x] 25-02-PLAN.md — Wave 0 part 1: package check (viem pin), shared test vectors, fork dry run of the Safe-signed settings path

**Wave 2**
- [x] 25-03-PLAN.md — Wave 0 part 2, D-24 hard stop: live Sepolia smoke — threshold-2 Safe signs space settings the testnet hub accepts
- [x] 25-04-PLAN.md — Relayer core: own repo, allowlist, Safe-signed registration, sponsored Safe exec on a fork (starts before 25-03; forks only)

**Wave 3**
- [x] 25-05-PLAN.md — Relayer cap (day/month) and nonce queue; keyless and refusing everything unless WEB3_ENABLED=true; image and hosting cost
- [x] 25-11-PLAN.md — safe_governance scaffold: entities, settings (1-hour Reality timeout), Votes tab and permissions
- [x] 25-14-PLAN.md — R1–R3 in SSA (encoder types, receipt event check, EIP-712 signatures); waits for Phase 21 to close

**Wave 4**
- [x] 25-06-PLAN.md — Relayer setup batch and relayer-paid ENSv2 name owned by the Safe
- [x] 25-09-PLAN.md — Provisioning: relayer in docker-compose, per-instance key and token in provision-instance.yml, DDEV relayer for the lane
- [x] 25-10-PLAN.md — gas_sponsor module: one interface, relayer client, network fee page (V10)
- [x] 25-12-PLAN.md — Typed data, space settings, hat ids and the pass rule against shared vectors

**Wave 5**
- [x] 25-07-PLAN.md — Relayer Reality steps (add, answer from its own hub reads, execute) and bond reclaim
- [x] 25-13-PLAN.md — Hub client: proposals and scores mirrored from the testnet hub
- [x] 25-15-PLAN.md — R4–R5 in SSA/GT (transaction builder, sponsored execute, cancelled-nonce filler); waits for Phase 21 to close

**Wave 6**
- [x] 25-08-PLAN.md — Wrong-answer watcher: challenges any answer that does not match a passed proposal
- [x] 25-16-PLAN.md — Codecs (Hats, Reality module, ENSv2, MultiSend) and the setup planner

**Wave 7**
- [x] 25-17-PLAN.md — Setup form (V6) and the host-power (Ostrom 7) check

**Wave 8**
- [x] 25-18-PLAN.md — Setup approvals by the Safe owners (V7 step 1)

**Wave 9**
- [x] 25-19-PLAN.md — Setup runner with server-side proof at each step (V7 steps 2–5)

**Wave 10**
- [x] 25-20-PLAN.md — Members: Safe-approved hat mints for new members (V8)

**Wave 11**
- [x] 25-21-PLAN.md — Votes tab list and proposal page (V1, V2)

**Wave 12**
- [x] 25-22-PLAN.md — Vote flow (V3), zero gas; "Connect a wallet to vote" uses siwe_login beta9's connect button

**Wave 13**
- [x] 25-23-PLAN.md — Create proposal: payment or decision (V5)

**Wave 14**
- [x] 25-24-PLAN.md — Carry-out pipeline and panel (V4), receipt confirmed server-side (GOV-04)

**Wave 15**
- [x] 25-25-PLAN.md — Wrong-answer alerts to organizers and the daily check (V9)

**Wave 16**
- [x] 25-26-PLAN.md — Accessibility proof (axe-core, keyboard, screen reader) and Base Sepolia fork run

**Wave 17**
- [x] 25-27-PLAN.md — Live judge spec and workflow (zero-ETH member, criteria 4–7); needs Phase 21's Synpress files

**Wave 18**
- [ ] 25-28-PLAN.md — Release to where the judge can run it (Tom's sitting B: go or hold)

**Wave 19**
- [ ] 25-29-PLAN.md — Live judge run on Sepolia and the evidence for every criterion

### Phase 25.1: Money In and Out (INSERTED)

**Goal**: The birthday-party north star (`.planning/gtm/NORTH-STAR.md`): a group with no crypto knowledge can chip in for something and pay someone back, without seeing a wallet, a seed phrase, a gas fee or a token name. Inserted by Tom, 2026-11-07.
**Rung**: 2 · **Rough size**: TBD, research first · **Critical path**: yes for launch (the launch gate requires every pitched feature Live)
**Depends on**: Phase 21 (fund reads, payments), Phase 25 (relayer; members never pay gas), the WaaP connector (siwe_login_waap) released
**Requirements**: TBD at discuss-phase (MONEY-01..)
**Success Criteria** (draft; discuss-phase refines):
  1. Card in: a member or guest pays a group fund by card through a regulated on-ramp, and the amount arrives in the Safe as a USD stablecoin. The member never handles crypto; their wallet is a WaaP email wallet created on the way
  2. Dollars, not ETH: group funds show and hold USD amounts (stablecoin balances via Phase 21's reads); ETH appears only on admin and technical screens
  3. Pay back in dollars: an approved reimbursement reaches a member's bank account through a regulated off-ramp, or the phase states plainly why that waits and what the member gets meanwhile
  4. Provider choice made from primary sources: fees, KYC flow and who runs it, countries and chains, sandbox or testnet, terms, and whether the host ever takes custody. The host never holds member money (Phase 32's rule)
  5. A scripted run of the north-star scenario passes on testnet or sandbox end to end, and a model judge confirms no crypto word appears on the default newcomer path in that run
  7. Names, not addresses (Tom, 2026-11-07): every money field picks people by name, building on Phase 21's member-scoped recipient and approver autocomplete. Two gaps close here: paying a member who has no wallet yet (the payback waits for them, and their WaaP email sign-up claims it), and accepting an ENS name typed by a crypto-native member
  6. Crypto-native parity: a member with an existing wallet and USDC chips in directly from it into the same fund, and can receive a payback to that wallet instead of a bank; details (address, network, transaction link) are one click away on every money screen
  8. Privacy at launch (Tom, 2026-11-09): a per-group setting "show totals only". With it on, the site shows the fund total and no per-person amounts or names, and member wallets aren't linked to names publicly. Default on for new gift and birthday-style groups. The chain still holds the detail; true on-chain privacy is Phase 25.2
**Plans**: TBD (run /gsd-discuss-phase 25.1, research first)

### Phase 25.2: Private Contributions (optional) (INSERTED, placeholder)

**Goal**: A group can switch on private contributions, so the public chain no longer shows who put in how much, while the group itself can still see it. Inserted by Tom, 2026-11-09.
**Rung**: 2 · **Rough size**: TBD, spike first · **Critical path**: no
**Depends on**: Phase 25.1 (money in through the member wallet)
**Requirements**: TBD at discuss-phase (PRIV-01..)
**Success Criteria** (draft; discuss-phase refines):
  1. A spike, from primary sources, tests which options work with a Group Safe on Base or Base Sepolia today: Privacy Pools (0xbow, compliant association sets) and Railgun through the EF Kohaku SDK for private deposits; ERC-7984 confidential tokens (Zama/OpenZeppelin, cUSDC) for hidden amounts with member viewing keys; ERC-5564 stealth addresses for paybacks
  2. With the setting on, a member contribution reaches the Safe without an on-chain link to the member's address, and the group's members can still see the amounts
  3. (withheld from the public copy: legal work), and the host never takes custody
  4. Off by default. The newcomer path shows no new crypto words; turning it on is one organizer setting with a plain explanation
**Plans**: TBD (spike first)
**Funding note**: privacy is an Ethereum Foundation priority (Kohaku, Privacy Stewards of Ethereum), so this is a candidate for the EF, Zu-villages and TheDAO Security Fund pitches

### Phase 25.3: Group Templates (Group Recipes) (INSERTED, placeholder)

**Goal**: When setting up a group, an organizer picks what kind of group it is, and the group starts with the right defaults for how that kind of group runs: how it decides, how its fund behaves, what its library starts with, and what its assistant knows to answer. Inserted by Tom, 2026-11-09.
**Rung**: 2 · **Rough size**: TBD, discuss first · **Critical path**: no (strongly helps the pilots)
**Depends on**: Phase 25 (governance), Phase 23 (onboarding, where the choice is made). Order changed 2026-11-11 (strategic review): 25.3 ships before 25.1, so template defaults that need money in and out (Phase 25.1) or privacy (Phase 25.2) are listed as deferred and switched on when those phases land
**Requirements**: TBD at discuss-phase (TPL-01..)
**Success Criteria** (draft; discuss-phase refines):
  1. Each template is a Drupal recipe: a bundle of configuration applied in one step (group type, content types, default pages, decision method, fund defaults, privacy default, the assistant's instructions and starter questions), mostly configuration rather than new code
  2. The first set is chosen at discuss-phase from: neighborhood / civic, housing co-op, pop-up village, gift / friends group, guild / DAO, land trust / intentional community, and destination stewardship (GoGood Travel lead: stewards plus a traveler give-back fund)
  3. **Consensus proposals** (agree / stand aside / block, where a block stops the proposal and blockers help draft an alternative) exist as a decision method, alongside majority and member votes. Housing co-ops and intentional communities need this (Boulder Housing Coalition houses and most intentional communities decide by consensus)
  4. Time-boxed funds for pop-up villages: the fund can close and settle when the gathering ends
  5. A template sets starting defaults only. A group can change any of them later through its own proposals (consistent with Phase 26), and the organizer sees the choice as "What kind of group are you?" in onboarding, in plain words
  6. Each template ships with a demo: public sample material, such as Boulder co-op bylaws or BHC's consensus guide (with permission, or our own written stand-ins), on a demo site
**Plans**: TBD (run /gsd-discuss-phase 25.3 first)
**Notes**: research leads, 2026-11-09: Boulder Housing Coalition (four consensus houses, public consensus guide, Ostara bylaws); Boulder's 2017 co-op ordinance requires bylaws and a written governance structure; NASCO organizer's handbook (House Governance); the FIC directory lists each community's decision method

### Phase 26: Settings Under Proposal Control
**Goal**: No single person (not an admin, not a signer, not the host) can change how a Group votes. Only a passed proposal can (Ostrom 3, enforced in code).
**Rung**: 2 · **Rough size**: 2.5 days · **Critical path**: yes
**Depends on**: Phase 25, and the outside security review booked. **Open (2026-11-11):** no funder for that review exists (TheDAO Security Fund does not pay for audits). Tom kept this phase early; whether it is built and held unreleased until a review is paid for, or waits, is still his call
**Requirements**: GOV-06
**Success Criteria** (what must be TRUE):
  1. The Group Safe owns the space's Sepolia ENS name, the `snapshot` text record is unset or points to the Group Safe (Snapshot resolves the controller from that record, else the ENS owner; checked in snapshot.js `getEnsSpaceController`), and the space's admin list is empty (only the controller may change admins; checked in snapshot-sequencer `writer/settings.ts`)
  2. A settings change reaches Snapshot only after a passed proposal: the Reality module executes `SignMessageLib.signMessage(settingsHash)` from the Group Safe, and the Group Safe's fallback handler accepts only messages approved on-chain this way. A test shows that a settings message signed off-chain by the signers alone is rejected
  3. The one new contract (the on-chain-approval-only fallback handler) was approved by Tom on 2026-11-04. It gets an outside security review before any community uses it (the reviewer is Tom's call, and their findings are fixed and recorded). Also check at plan time that Snapshot's hub accepts an EIP-1271 signature backed by an on-chain-approved Safe message. If either fails, enforcement falls back to the signer threshold, every settings change is logged publicly, and OSTROM-CHECK records principle 3 as partial
**Plans**: TBD

### Phase 27: EAS Contribution Attestations
**Goal**: A steward can record "this person contributed this" as a standard, public attestation that any EAS tool can read.
**Rung**: 2 · **Rough size**: 2.5 days · **Critical path**: no (beside 26)
**Depends on**: Phase 25 (sponsor relayer)
**Requirements**: ATT-01, ATT-02
**Success Criteria** (what must be TRUE):
  1. One contribution schema is registered in EAS's SchemaRegistry on Sepolia (`0x0a7E…50D0`), with its UID stored in config, not code
  2. A steward signs a contribution attestation in their WaaP wallet, and the community's sponsor relayer submits it with `attestByDelegation` (GAS-01), so the steward is the attester and pays nothing. No server key can attest on anyone's behalf
  3. The attestation appears on the member's profile with a working link to EAS's Sepolia explorer, built to the design bar (DES-01, DES-02)
**Plans**: TBD

### Phase 28: Community Governance Layer
**Goal**: Matters that cross Group lines are decided by the Groups together, each Group's vote decided by its own members, instead of falling to the site admin (Ostrom 8).
**Rung**: 2 · **Rough size**: 4.5 days · **Critical path**: no (beside 29; both must finish before 30)
**Depends on**: Phases 25 and 26 (at least two Groups with Safes, Reality modules, Hats trees and proposal-controlled signing)
**Requirements**: NEST-01, NEST-02, NEST-03
**Success Criteria** (what must be TRUE):
  1. The community Safe created at site set-up with the organisers as first owners (ruling F32; creation is Phase 41) is handed over to the Group Safes: at the end of the handover, on Sepolia, it has the Group Safes as its owners, with the threshold the organizers chose, and its own Reality module, enabled at creation or through nested owner signatures (protocol-kit 8.0.11 `SigningMethod.SAFE_SIGNATURE` + `buildContractSignature`, present in the package; needs Safe ≥1.3). No temporary owner remains, and the host is never an owner
  2. A community Hats tree gives each Group Safe one hat, and the community Snapshot space counts one vote per Group (`hats-protocol-single-vote-per-org`, in Snapshot's score-api; or whitelist)
  3. Each Group's community vote is decided by a Group proposal and signed by the Group Safe on-chain through its Reality module (the same path as Phase 26). Snapshot verifies Safe votes with EIP-1271 `isValidSignature` on the space's network (checked in snapshot.js `verify/evm.ts`)
  4. **Judge (community layer):** one community proposal passes and executes on Sepolia from the community Safe through its own Reality module, with the receipt confirmed and the hashes recorded
  5. The community proposal and vote screens follow the design bar (DES-01, DES-02), the sponsor allowlist covers the Safe proxy factory, the community Safe and its module, and Tom is not a signer or admin of the community Safe, space, Hats tree or ENS name (Ostrom 7)
**Plans**: TBD

### Phase 29: Graduated Sanctions
**Goal**: When someone breaks a Group's rules, the response is proportionate, decided by the people the Group chose, time-limited where it should be, and on the public record (Ostrom 5).
**Rung**: 2 · **Rough size**: 6 days · **Critical path**: yes
**Depends on**: Phases 25 (hats), 26 (proposal-controlled settings), 27 (EAS relayer path)
**Requirements**: SANC-01, SANC-02, SANC-03, SANC-04, SANC-05, SANC-06
**Success Criteria** (what must be TRUE):
  1. At setup, the organizer chooses the Group's ladder (steps, durations, who decides each step). It's published in `governanceURI`, and changing it needs a proposal
  2. A warning and a timed mute are applied through Open Social moderation and an expiring Drupal role (`role_expire` 4.1.1, Drupal ^10.2, checked 2026-11-03). The mute lifts on its own, and a test proves it
  3. Loss of proposal rights removes the proposer hat for the set period, Snapshot proposal validation enforces it, and the right returns at expiry with no human acting. The mechanism is chosen at plan time from Hats eligibility modules, with the research flag below
  4. Removal happens only after a passed member vote, whose execution takes away the member hat. The person drops off the voter list, and a test confirms they can no longer vote
  5. Each step is an EAS attestation under a revocable sanction schema, with `expirationTime` equal to the sanction's end (EAS `AttestationRequestData` has `expirationTime` and `revocable`; checked in `IEAS.sol`). It's revoked if an appeal succeeds
  6. Moderators are elected by vote for fixed terms through a moderator hat, and an outgoing moderator loses moderation rights automatically
  7. The sanction screens (issuing, being notified, seeing one's own record and its end date) follow the design bar (DES-01, DES-02), and a tester who did not build them applies and reviews a sanction unaided
**Plans**: TBD

### Phase 30: Conflict Resolution
**Goal**: Disputes are settled quickly and cheaply by fellow members chosen fairly, with a way to appeal beyond the Group (Ostrom 6).
**Rung**: 2 · **Rough size**: 10 days · **Critical path**: yes
**Depends on**: Phases 28 (community layer for appeals) and 29 (decisions apply the ladder), Phase 21 (per-community network registry)
**Requirements**: DISP-01, DISP-02, DISP-03, DISP-04, DISP-05
**Success Criteria** (what must be TRUE):
  1. A member files a dispute through a form, and the parties and panel see the case record
  2. A panel of N members is drawn using the `prevrandao` (EIP-4399) value of a block committed in advance, excluding the parties and declared conflicts. A script anyone can run reproduces the draw from public data
  3. The panel's decision is an EAS attestation referencing the case, and any sanction it orders goes through Phase 29's ladder
  4. An appeal goes to a community panel drawn from all Groups. The community Safe owns an instance of Reality.eth's reference `Arbitrator` (deployed for Sepolia in the Reality.eth monorepo, `chains/deployments/11155111/ETH/Arbitrator.json`), and it's set as arbitrator on every Group and community Reality module. A disputed vote result is settled by the panel's answer, which the community Safe submits
  5. The dispute, panel and appeal screens follow the design bar (DES-01, DES-02), and a tester who did not build them files and follows a dispute unaided
  6. Where a network has Kleros, Kleros is the last appeal: the community panel's decision is posted as a bonded Reality.eth answer by the community Safe, and Kleros is the question's arbitrator. Where it doesn't, the community panel's `Arbitrator` is the arbitrator. Both are set per community through the network registry, with no network hard-coded
  7. **Tested now on Base Sepolia** (84532), the one testnet checked on 2026-11-04 that has every part: Safe 1.4.1, Zodiac Reality module and factory, Hats, Reality.eth, EAS (OP-stack predeploy), Snapshot testnet support and Kleros's `RealitioHomeProxyBase` (`0xd919…E9c5`). Its foreign proxy (`0x7331…0F77`) and Kleros court (`0x9099…C879`) are on Ethereum Sepolia. A test community's Group runs on Base Sepolia, a vote result is disputed past the community panel, Kleros rules, the ruling relays to Base Sepolia, and the Reality module acts on it. Hashes are recorded
**Plans**: TBD

### Phase 31: Connect an Existing DAO
**Goal**: A community that already governs itself on-chain (a guild, a DAO, an online collective) brings its existing Safe, roles, votes and rules into LocalNodes without redeploying anything. Creating new stays the default for Groups that have none.
**Rung**: 2 · **Rough size**: 10 days · **Critical path**: no. **Parked 2026-11-11** until a pilot or a funder asks (was: a parallel lane from the end of Phase 25 beside 26-30, finishing before 32)
**Depends on**: Phase 25 (the governance model it maps onto), Phase 21 (network registry, Safe reads)
**Requirements**: CONN-01, CONN-02, CONN-03, CONN-04, CONN-05, CONN-06, CONN-07
**Success Criteria** (what must be TRUE):
  1. Setup offers "create new governance" (default) or "connect what you already have". Connecting deploys no contracts and asks for no on-chain permissions
  2. An existing Safe, Hats tree or Snapshot space connects on any network in the registry. Safe owners, threshold and balances are read; hats are mapped to member, proposer and moderator roles with wearers read; a space's proposals and status are read, and SafeSnap is detected if present
  3. A Moloch v3 (Baal) DAO connects. Members come from voting shares (loot shown as non-voting), along with proposals and their states and the DAO's avatar Safe. Ragequit is shown as the members' exit right. Checked 2026-11-04: Raid Guild runs Moloch v3 on DAOhaus on Gnosis Chain (`0xf02f…e986`, per its handbook; proxy bytecode confirmed), and Baal has no ERC-4824 `daoURI`, so this adapter reads Baal itself
  4. Frameworks that publish an ERC-4824 `daoURI` (Aragon OSx implements `IEIP4824` in `DAO.sol`) are read through it: members, proposals and governance document, with no framework-specific code
  5. Each connected community gets an Ostrom report computed from on-chain facts (who can change rules, whether sanctions or arbitration exist, exit rights), shown to members as "as reported". It's never claimed as 8 of 8 unless the facts show it. LocalNodes' own sanction and dispute features are offered alongside where they can work with the community's existing roles
  6. The connect flow follows the design bar (DES-01, DES-02), and a tester who did not build it connects a test Safe, Hats tree and space unaided
**Plan input (orchestrator, 2026-11-06): contract owners and approved hashes.** Phase 21's sign verifier (21-34) refuses contract-owner signatures (v=0, EIP-1271) and approved-hash approvals (v=1), failing closed. Connected DAOs often have a Safe owned by another Safe, or by a Zodiac or governor module. Before connecting such a DAO, support EIP-1271 isValidSignature checks through eth_call, and approveHash reads (approvedHashes), with the same verify-before-store rule and tests.
**Plan input (Tom, 2026-11-06): written rules vs. the real setup.** The Ostrom report (criterion 5) also compares a community's own written rules (bylaws, charter or policy pages in its library) with its actual configuration: Safe threshold and signers, Snapshot strategy and quorum, Hats roles, group join settings. Mismatches are flagged with both sources cited, e.g. "Your bylaws say decisions need two thirds; your fund needs only 1 of 3 signatures". It's advisory and labelled as a suggestion; members decide what to change, the AI never does (pan-archi lineage). It reuses 22.3's "From this group's settings" reader.
**Plan inputs (orchestrator, 2026-11-06, Tom: if we support DAOs we should support ENS)**:
  - **Shared EVM read layer.** Phase 21 builds `EthRpcClient` + `AbiDecoder` (Guzzle + brick/math, no web3p) inside safe_smart_accounts. Before this phase, extract them into one small shared package that siwe_login, safe_smart_accounts and the governance modules all use, so nothing server-side needs web3p (last release 0.3.2, 2024-01; stale; fresh3 already `replace`s it, so ENS lookups are off on our sites today). Server-side needs on the roadmap are all reads plus verification: `eth_call`/balances/receipts, ABI encode/decode, EIP-712 hashing and signature checks (Snapshot, EAS offchain attestations). Keys never touch PHP; members sign in the browser.
  - **ENS without web3p.** An own ENS client on that layer: namehash, forward and reverse lookup with forward verification, ENSIP-15 normalisation (tested against ENS's official normalisation vectors), ENSIP-10 wildcard resolution with EIP-3668 off-chain lookups (gateway calls with their own safety checks), and ENSIP-19 primary names set on L2s. Rough size 3–5 days. Start with a half-day research spike: any maintained PHP ENS library or ENSIP-15 port we missed, and whether the extraction above should land first. siwe_login then swaps `EnsResolver` off web3p and drops the `suggest`.
  - **elliptic-php's hard ext-gmp.** Asked upstream to move `ext-gmp` to `suggest` (simplito/elliptic-php#50, 2026-11-06). Until it ships, BCMath-only hosts keep `config.platform.ext-gmp`.
**Plans**: TBD

### Phase 32: Host Independence & Exit
**Goal**: The host can't hold power over a community, the code proves it, and a community can leave with everything it owns (Ostrom 7, checked in code).
**Rung**: 2 · **Rough size**: 4 days · **Critical path**: yes
**Depends on**: Phases 25 and 26 for the first pass (order of 2026-11-11). The first pass checks every power-holding role that exists by then; the check runs again whenever Phases 28 to 31 add roles (was: Phases 30 and 31)
**Requirements**: HOST-01, HOST-03, HOST-04
**Success Criteria** (what must be TRUE):
  1. Provisioning (and connecting, Phase 31) refuses to finish, and a daily check alerts, if any configured host address is a Safe owner, space admin or controller, ENS owner or manager, Hats admin or Moloch shareholder at either layer. Tests plant the host address at each position and fail before the check exists. Host addresses are operator keys kept separate from Tom's personal member wallet, so Tom can still belong to communities as a member
  2. One action exports all content and files in open formats, and the export restores on a separate instance
  3. Exit drill: with export done and host access removed, the community still runs its Safes, Snapshot spaces, Hats trees and ENS names without the host, tested end to end on Sepolia
  4. The export and exit screens follow the design bar (DES-01, DES-02)
**Plans**: TBD
**Fold in at plan time** (placed here 2026-11-24, launch gate): the copy a member may download of what they may read is built again from a proved list of what every kept table holds. Branch `export-scoped` is parked at `d0661478` with its open findings in todo `2026-11-24-export-scoped-allow-list-audit.md`; that todo is this phase's input, not a separate fix round.

### Phase 33: ERC-4824 daoURI Publication
**Goal**: Each Group and the community describe themselves in the standard DAO format, including who holds power, so anyone can check.
**Rung**: 2 · **Rough size**: 3.5 days · **Critical path**: yes
**Depends on**: Phase 32
**Requirements**: DAO-01, DAO-02, DAO-03, DAO-04, NEST-04, HOST-02
**Success Criteria** (what must be TRUE):
  1. Each Group's `daoURI` validates against ERC-4824 at a pinned spec commit (the ERC is in *Review*), with empty fields omitted
  2. `membersURI` lists only opted-in, SIWE-linked members as CAIP-10 ids, and a member who opts out disappears on the next fetch
  3. `proposalsURI` and `activityLogURI` include proposals, contribution attestations, sanctions (as they appear publicly) and dispute outcomes
  4. `governanceURI` includes the ladder and the dispute process. `contractsURI` lists the Safe, Reality module, Hats tree and arbitrator, with every Safe's owners and threshold and every space's controller (HOST-02)
  5. The community daoURI lists each Group by its Safe's CAIP-10 id and links each Group's daoURI, documented as a LocalNodes convention since ERC-4824 has no sub-DAO field
**Plans**: TBD

### Phase 34: DAOstar Registration & Indexer
**Goal**: A tool we didn't write finds our Groups and community and reads their daoURIs.
**Rung**: 2 · **Rough size**: 2.5 days · **Critical path**: yes
**Depends on**: Phase 33
**Requirements**: DAO-05, DAO-06, NEST-05
**Success Criteria** (what must be TRUE):
  1. A Group daoURI and the community daoURI are registered through DAOstar's EIP4824RegistrationSummoner on Sepolia (`0x94eB…377d`), each by a proposal executed through its own Safe
  2. DAOstar's subgraph (`metagov/daostar` `Implementations/Subgraph/daostar`), with only a `sepolia` network entry added, is deployed to The Graph Studio under Tom's account
  3. **Judge (rung 2, part a):** a GraphQL query to that deployment returns both registrations and daoURIs, and the query and response are saved in the phase folder
**Plans**: TBD

### Phase 35: Rung 2 Gate
**Goal**: Outside evidence, not our say-so, shows rung 2 works, is usable and is well governed.
**Rung**: 2 (judge) · **Rough size**: 3.5 days · **Critical path**: yes
**Depends on**: Phases 25-34, and Phase 24 fully passed (including the outside-organizer judge)
**Requirements**: GATE-02, GOV-05, DES-02, DES-03, CONN-08
**Success Criteria** (what must be TRUE):
  1. The judges are re-run fresh and pass: the Phase 34 indexer query, plus Group and community proposals executed through their Safes
  2. The pilot organizer completes every rung 2 flow unaided (proposal, vote, treasury, sanction, dispute, export), and their written feedback is fixed or answered
  3. An accessibility re-audit of every v4.0 screen finds zero serious or critical axe-core issues, and the manual keyboard and screen-reader passes are recorded
  4. **Judge (connect path):** a real, existing on-chain guild is connected read-only without redeploying anything (candidates: Tom's Hats tree on Gnosis Chain, tree 92; Raid Guild's Moloch v3 DAO, with its members' permission, which Tom asks for), and its members, proposals and treasury read correctly
  5. `OSTROM-CHECK.md` is re-scored as built, with evidence per principle. The target is 8 of 8, and anything short is fixed before the gate passes, or Tom accepts it in writing
**Plans**: TBD

### Phase 36: Two-Node Federation Spec
**Goal**: A reviewable plan for LocalNodes communities to share knowledge, fund each other, nest into larger layers and resolve cross-community disputes, built only from the rung 2 standards.
**Rung**: 3 · **Rough size**: 3 days · **Critical path**: yes (last)
**Depends on**: Phase 35 (gate)
**Requirements**: FED-01, FED-02, FED-03
**Success Criteria** (what must be TRUE):
  1. The spec covers discovery through daoURI and contractsURI, fetching only public content, and citing the other node's pages with its name on every citation
  2. It covers cross-node proposal funding through the funding node's own Snapshot vote and Reality module, with no new protocols
  3. It covers a third nesting layer (region of communities) built the way Phase 28 builds the community layer, and arbitration across networks, including Kleros once LocalNodes leaves Ethereum Sepolia
**Plans**: TBD

### Phase 37: Self-Hosted Communities and Local AI (placeholder)
**Goal**: A community can run its LocalNodes node on hardware it owns, and choose an AI model it runs itself, without the hosted service.
**Rung**: later (placeholder, added by Tom 2026-11-08; not scheduled, not planned)
**Depends on**: to be set when it is scheduled
**Requirements**: TBD
**Scope to research when scheduled:**
  - Running the full stack (Drupal, MariaDB, Solr, Qdrant) on a community's own machine or small server, including updates and backups
  - Local models for chat and embeddings, tested on the desktop RTX 3090, held to the citation bar (Tom ruling 2026-11-08)
  - AI model choice, parked here from Phase 23: the model menu (23-42, deferred), an answer-speed metric, candidates (openai/gpt-6-luna, deepseek/deepseek-v4.1-flash-1017, z-ai/glm-5.3-flash), and a direct OpenAI provider (drupal/openai). Todo: `.planning/todos/pending/2026-11-08-model-choice-later.md`
**Plans**: TBD

### Phase 38: Second-approver nudge before real money (F11)

**Goal:** An organizer whose group fund has only one person who can approve payments is nudged, never blocked, to add a second one: on the fund screen while practising, and on the set-up and link forms before a fund goes to real money. Ruling F11 ("A nudge to name a second approver before real money, not a block."; the owner agreed, 11-12).
**Requirements**: F11 (register row; no REQUIREMENTS.md ID)
**Depends on:** Phase 21 (fund card, built); not on the Phase 37 placeholder
**Success criteria:**
  1. A person who can manage the group fund sees "Add a second person who can approve payments" on a one-approver fund's card, with a way to choose a second approver; members never see it; a fund with two or more approvers shows nothing.
  2. "Not now" hides it for that person and that fund only; a newly linked fund nudges again.
  3. While a second approver is proposed but not yet in place, the nudge says so and links the change.
  4. The set-up and link forms show a non-blocking notice when the chosen network is not a test one; nothing on shipped test networks changes.
  5. No member-facing text claims payments need several people (F20), and none uses wallet or chain words (F13, W1); web3-off sites are untouched.
**Plans:** 3 plans

Plans:
**Wave 1**
- [x] 38-01-PLAN.md — Tracer: a manager of a one-approver fund sees the nudge on the card; waiting state links the proposed change; "Choose a second approver" member-page link from config (D-01..D-07, D-10, D-12, D-15, D-17, D-20)

**Wave 2** *(blocked on Wave 1 completion)*
- [x] 38-02-PLAN.md — "Not now" per person per fund in user.data, card cache metadata pinned (D-08, D-09)

**Wave 3** *(blocked on Wave 2 completion)*
- [x] 38-03-PLAN.md — Before-real-money notice on the set-up and link forms; F20 truth fix of the first-mention sentence with a guard (D-05, D-11, D-16, D-18, D-19)

### Phase 39: One door for spending: voted-fund refusal default off and approver coin choice (F24, F21)

**Goal:** [To be planned]
**Requirements**: TBD
**Depends on:** Phase 38
**Plans:** 0 plans

Plans:
- [ ] TBD (run /gsd-plan-phase 39 to break down)

### Phase 40: Signed consensus responses with an on-chain fingerprint on a test network (D18)

**Goal:** [To be planned]
**Requirements**: TBD
**Depends on:** Phase 39
**Plans:** 0 plans

Plans:
- [ ] TBD (run /gsd-plan-phase 40 to break down)

### Phase 41: Community Safe at set-up on a practice network (F32)

**Goal:** [To be planned]
**Requirements**: TBD
**Depends on:** Phase 40
**Plans:** 0 plans

Plans:
- [ ] TBD (run /gsd-plan-phase 41 to break down)

### Phase 42: Fee wallet only where funds are on (T087)

**Split on 2026-11-24:** the product part (the fee service count and what sign-up writes for a site without funds) is building on its own branch; the workflow guard is a todo, gate launch (`.planning/todos/pending/2026-11-24-workflow-guards-without-shell-text.md`).

**Goal:** [To be planned]
**Requirements**: TBD
**Depends on:** Phase 41
**Plans:** 0 plans

Plans:
- [ ] TBD (run /gsd-plan-phase 42 to break down)

### Phase 43: All proposals show in the activity feed, with discussion (D19)

**Goal:** [To be planned]
**Requirements**: TBD
**Depends on:** Phase 42
**Plans:** 0 plans

Plans:
- [ ] TBD (run /gsd-plan-phase 43 to break down)

### Phase 44: Each payment links to a decision, with a spent total per decision (F9, D17)

**Goal:** [To be planned]
**Requirements**: TBD
**Depends on:** Phase 43
**Plans:** 0 plans

Plans:
- [ ] TBD (run /gsd-plan-phase 44 to break down)

### Phase 45: Fee wallet service: site enrolment and a fund-creation route, practice network only, ending with a live practice run

**Goal:** A LocalNodes site enrols itself with its fee service after install, with nothing placed by anyone. The fee service creates a group's practice fund through the adopted `fund-create` route: one slot per site, group and network, practice networks only, creation on by default. An empty fee wallet stays retryable. A keyless fork rehearsal proves the path end to end, and the live practice run is handed to the owner as an ordered list.
**Requirements**: P45-SC1, P45-SC2, P45-SC3, P45-SC4, P45-SC5, P45-SC6, P45-SC7, P45-SC8, P45-SC9, P45-SC10
**Depends on:** Phase 44
**Plans:** 17 plans

Plans:
- [ ] 45-08-PLAN.md — relayer: a fund this relayer created for its site counts as registered for sponsored sends once confirmed, no space needed (D-24) (wave 1)
- [ ] 45-04-PLAN.md — gas_sponsor: `SiteEnrolmentInterface`, client, alias, fixture and shared enrolment contract; lane test runner, fork image override and local-only fork switch (wave 1)
- [ ] 45-01-PLAN.md — relayer: creation slot, attempts and quotas per network, the validated call stored at claim; old database migrates in place; `?chainId=`; testnet gate (wave 2)
- [ ] 45-05-PLAN.md — localnodes_web3: `drush localnodes-web3:enrol`, cron catch-up and a non-fatal entrypoint step (wave 2)
- [ ] 45-02-PLAN.md — relayer: an empty fee wallet stays retryable (three layers); a repeat answers the stored slot before any prediction; a not-sent retry sends the stored call (wave 3)
- [ ] 45-11-PLAN.md — the site's one "is this fund covered" answer (D-26): relayer `GET /status` gains `createdFunds` (confirmed created funds of the bound site, `groups` unchanged); gas_sponsor `SponsorStatus::coversSafe()`; the stored read keeps it; phase 39 switches PaymentView (wave 4)
- [ ] 45-03-PLAN.md — relayer: `POST /site` and `GET /site`, first claim wins, operator wins, creation and created funds read the bound site, contract replayed; `GET /status` `createdFunds` on a self-bound site (wave 5)
- [ ] 45-06-PLAN.md — relayer: creation ships on for every group of the bound site; README; mutation record M168-M207 (wave 6)
- [ ] 45-07-PLAN.md — keyless local-only fork rehearsal on the lane site (site-confirmed funds, a second approver paid by the fee wallet), evidence sweep, and the owner list behind the lead's final code reads; needs no part of 45-09 (wave 7)
- [ ] 45-09-PLAN.md — group fund set-up through the fee service only from a fresh install (a group-only setting in safe_smart_accounts; personal shared accounts keep their own set-up, F1); a blocked set-up says what makes it possible; todo for the own-wallet paths left; separable with 45-10 (wave 8)
- [ ] 45-10-PLAN.md — e2e specs group-fund, payments and send-recovery set funds up through the fee service on the lane site against the lane relayer and a local anvil; the blocked set-up page in the browser; stops at task 1 if the stack can't run here (wave 9)
- [ ] 45-12-PLAN.md — relayer: one way in for a fund it did not create (D-27, D-28): `POST /funds` takes a listing the fund's own approvers signed, checked by the fund itself, bound site and practice networks only; a listing is stored with its whole binding and counts only for the fee account and community it names; a listed fund is paid for like a created fund; only the operator can withdraw a fund, by a command on the relayer's host, and a replayed old listing is refused; `GET /status` gains `listedFunds` last; real two-owner fund on a local anvil; mutations M212-M222; after the 45-07 rehearsal (wave 8)
- [ ] 45-13-PLAN.md — gas_sponsor: `FundListingInterface::listFund()` and alias `gas_sponsor.fund_listing`; the listing message built in PHP and pinned to the relayer's vector; `coversSafe()` covers listed funds with its signature unchanged; the fixture pair; release evidence (wave 9)
- [ ] 45-14-PLAN.md — group_treasury: approvers confirm once, each confirmation checked against the fund, the listing sent at the threshold and the covered status stored; plain answers; cron finishes what the fee service could not take (D-31) (wave 10)
- [ ] 45-15-PLAN.md — group_treasury: the card says in plain words that the community can't cover the fund yet and what makes it possible; the Confirm button for approvers; release evidence (D-31, Rule A) (wave 11)
- [ ] 45-16-PLAN.md — safe_governance: voting set-up asks its approvers for the same cover confirmation as the fund's card, first, and posts it to group_treasury's fee-cover step, so the fund is covered before and without the voting page name; `POST /groups` stays the runner's naming step; the runner, the approvals, phase 39's files, gas_sponsor and group_treasury unchanged; the lane runner takes safe_governance; release evidence (D-33, D-34) (wave 12)
- [ ] 45-17-PLAN.md — relayer and gas_sponsor: a send, and carrying out a passed payment, that the fee account cannot pay get a definite answer, read before anything is reserved; could-not-check stays wait and retry (D-35 to D-39); builds before 45-12 (wave 7)

### Phase 46: Take back a proposed payment before it is sent

**Goal:** A payment that has been proposed but not yet sent can be taken back. Gate: pilot. The phase must answer: who may take one back (laptop lead's working answer: the person who proposed it, and the fund's approvers); what happens to approvals already given; and that the amount stops counting against the linked decision at once. It has a member screen, so a canvas goes to the owner before any build; no lane starts it until the laptop lead says the canvas is seen. Its todo, written by phase 44's lane and brought to main ahead of that phase's merge: `.planning/todos/pending/2026-11-24-withdraw-a-payment.md` (source: phase 44's finding that a mistaken payment linked to a decision holds its amount against that decision until it fails). No second todo is written.
**Requirements**: TBD
**Depends on:** Phase 44
**Plans:** 0 plans

Plans:
- [ ] TBD (run /gsd-plan-phase 46 to break down)

### Phase 47: Decisions in every group

**Goal:** Every group has a working Decisions page from its first visit. The group creation form asks "What kind of group is this?" (General or House) with a preview line, and Save is the only confirm, with no set-up step later. Where every way into a group needs approval or an invite, members decide automatically; where any way in is free, the organizer picks the people who decide on the Decisions page, with no reason asked the first time. "Decision rules" opens a decision to change the rules. Demo groups come up with decisions on and one example decision. Approved by the owner on the canvas, 2026-11-26, who asked for it to be built (register D32). Plans only; the build waits for the chief and for `first-decision-on-an-existing-group` on main.
**Requirements**: D32, D2, D3, D14, G3, U8, U11, DC1
**Depends on:** branch `first-decision-on-an-existing-group` merged; the redeploy fix that turns on newly required modules
**Plans:** 5 plans in 4 waves

Plans:
- [ ] 47-01-PLAN.md — Who decides by default: the join rule, members of ask-or-invite groups put on the list automatically (new joins at once, earlier members by cron), and the organizer's first list with no reason
- [ ] 47-02-PLAN.md — The member and organizer first screens on the Decisions page, the first list, and "Decision rules" opening a rule-change decision
- [ ] 47-03-PLAN.md — The kind question on the creation form, Save as the only confirm, the kind changeable later as words only, Open Social's Type field hidden, the old set-up picker retired
- [ ] 47-04-PLAN.md — Demo groups come up with a first list and one example decision (fresh install)
- [ ] 47-05-PLAN.md — The walk: every new page against the canvas by the look rule, and the existing-site leg

### Phase 48: Pay it yourself for a group fund's sends, with the send hold (F41, part 1)

**Goal:** When the community's fee service is absent, down or empty, the person who may send a group fund's payment (F40: the fund's approvers and the person being paid) can send it from their own wallet on the same page. Send still tries the community first, and the fee service's definite answer to that send ("can't pay", "limit reached", "network not set up", "can't be reached, nothing sent") makes the offer. Ordinary members are never asked. Two sends of one fund's number are never both asked: every send is recorded first (the send hold of phase 39's plans 39-07 to 39-09, built here), and an organizer has F37's one way out. Roadmap work; it does not displace the cuts in flight. Research: `.planning/research/pay-it-yourself-everywhere.md`, which also sizes parts 2 (carrying out a vote's result) and 3 (voting set-up, the name, role changes, and the voting module without the fee module). Plans only.
**Requirements**: F41, F1, F35, F37, F39, F40, H39, W1
**Depends on:** F40's send rule (being built by the accounts lane on the 44.2 hub branch) for 48-06; the laptop lead's answers are in (register F42 to F53); phase 44's contract edits (`44-PLAN-EDITS-FOR-Q1.md` in the phase folder); the owner's look at the canvas screens for research items 1, 2, 3 and 3b (item 1 and 2 change approved screen 15)
**Plans:** 7 plans in 7 waves

Plans:
- [ ] 48-01-PLAN.md — One base: the attempt record and the returned offer merged in each module (no page)
- [ ] 48-02-PLAN.md — The four points left open on the send hold, the do-nothing payment at the same number, one live-hold rule (no page)
- [ ] 48-03-PLAN.md — The own-wallet pre-check and reports carry the attempt id (no new page; screen 15's Send keeps its approved look)
- [ ] 48-04-PLAN.md — The voting module's runners and the withdrawals take the number the same way (no page)
- [ ] 48-05-PLAN.md — Linking waits for every send; the organizer's way out (screen 15 changed: the "being settled" state; new: the confirm page and the replacement's page, no approved screen yet)
- [ ] 48-06-PLAN.md — The offer on every definite answer, one send mode for page and browser (screen 15 changed: the new cause lines)
- [ ] 48-07-PLAN.md — The gate: suites, the walk with the fee service down and empty against the canvas, the existing-site leg, reviews
### Phase 49: The site manager's daily jobs: edit site pages, remove posts, reports

**Goal:** A site manager (and so the administrator) edits any site page and removes any post, topic, event or reply outside members-only groups; Open Social's reporting is on, so a member can report and a manager sees and closes reports outside members-only groups. Inside a members-only group the site manager is not in, the group's organizers get the report and moderate; the site manager sees and can do nothing there. Register G17 (laptop lead, 11-26). Plans only; the build starts from hub main with the administrator-role work (`administrators-outside-private-groups`, not yet on the hub).
**Requirements**: G17, G15, G1, G2
**Depends on:** the administrator-role work on hub main; hard cut condition: G15's allow list built with "administer views" decided (49 D-09, Q8); the merged redeploy step that turns on newly required modules
**Plans:** 6/6 plans executed (49-06 closes gap G-49-2)

Plans:
- [x] 49-01-PLAN.md — Pictures first: Open Social's reporting screens in our theme on a local build, desktop and phone, for the owner (no approved screen)
- [x] 49-02-PLAN.md — Access: one members-only rule, the refusal inside it, the site manager's remove and site-page edit outside it, a test for every kind, zone and person
- [x] 49-03-PLAN.md — Reporting on: install, the site list and close route leave out members-only items, reports and notices inside go nowhere near the site manager, plain words
- [x] 49-04-PLAN.md — The organizer's Reports tab in their group: see, remove, close
- [x] 49-05-PLAN.md — The walk: the three daily jobs, a member's report, the refusals inside a members-only group, and the existing-site leg
- [x] 49-06-PLAN.md — Gap G-49-2: "administer views" withheld from the administrator (one line); the withheld row, the Views UI leg and the site-setting page test, each red before the line and green after

### Phase 51: Events good enough for a meetup pilot

**Goal:** A meetup organizer's event starts public, open and confirmed; a newcomer goes from a shared link to on the list with one form and one mail link; the organizer is told; capacity and an attendee export are on for the event's organizers only (and a site manager outside members-only groups); a co-host no longer hides the maker; three broken looks fixed; real mail proven on staging. Register E4 to E18 (laptop lead, 11-26). Plans only; canvas `lead-handoff/events-pilot-canvas-1126` not yet approved.
**Requirements**: E4–E18, E1, G1, G9, G14, G17, S11
**Depends on:** the merged redeploy step that turns on newly required modules; phase 49's MembersOnlyScope (whichever lands first adds it)
**Plans:** 11 plans; 51-01, 51-02, 51-03, 51-09 can build before the owner’s look (51-08 only after it)

Plans:
- [ ] 51-01-PLAN.md — The module; only the event's organizers (and site managers outside members-only groups) reach the attendee list; refusal tests (closes a finding from reading)
- [ ] 51-02-PLAN.md — The calendar file built from the event: place name, plain description
- [ ] 51-03-PLAN.md — The organizer's notice reaches the maker and co-hosts (cause found by a run)
- [ ] 51-04-PLAN.md — Starting ticks by the group's own visibility; the maker listed beside a co-host (waits)
- [ ] 51-05-PLAN.md — The confirmation mail with the calendar file, and the organizer mail words (waits)
- [ ] 51-06-PLAN.md — The shorter sign-up path, both doors (waits)
- [ ] 51-07-PLAN.md — Capacity and export on; the attendee list on a phone (waits)
- [ ] 51-08-PLAN.md — The calendar's tab row; the assistant button on a phone (waits)
- [ ] 51-09-PLAN.md — The site's time zone, site half (workflow, compose, install)
- [ ] 51-10-PLAN.md — The site's time zone, sign-up app half (other repository; waits for the drawn field)
- [ ] 51-11-PLAN.md — The gate: suites, the walk against the canvas with the existing-site leg, the staging mail step for the laptop lead, reviews

### Phase 51.1: Events after the pilot starts (separate part, E11)

**Goal:** a day-before reminder; a group filter on the site-wide events list. Planned once the pilot has started. Not now: waitlist, repeating events.

### After the pilot: the accounts module knows nothing about groups (added 2026-11-28, not numbered yet)

Move the group-fund logic now in the accounts module (send access, closed funds, the membership hook, the borrowed permission name) into the fund module, behind the accounts module's hooks. No refactor before the pilot; the test that installs the accounts module alone stays before the pilot.

### After the pilot: the site's JSON:API switched on for front ends and members' own agents (added 2026-11-28, not numbered yet)

Only once the JSON:API access todos are closed (an outside administrator's filters on payments; a members-only group's link to its fund) and a prior-art read is done (Drupal's MCP module, Open Social's own API, per-user tokens and group access). No build now.

## v2.0 Phase Details

<details>
<summary>v2.0 LocalNodes-as-a-Service — Phase details (paused, retained for resumption)</summary>

### Phase 12: Landing Page & Project Foundation
**Goal**: Community organizers visiting localnodes.xyz see a modern web app that clearly communicates what knowledge gardens are and how to get one
**Depends on**: Nothing (first phase of v2.0)
**Requirements**: LAND-01, LAND-02, LAND-03
**Success Criteria** (what must be TRUE):
  1. User visiting localnodes.xyz sees a value proposition explaining what bioregional knowledge gardens are and why they matter
  2. User sees a single pricing plan with clear monthly cost before entering the onboarding flow
  3. User can click a "Get Started" CTA that navigates to the onboarding form
  4. Resend email domain (DNS records for SPF/DKIM/DMARC) is configured and warming up
**Plans:** 2/2 plans complete

Plans:
- [x] 12-01-PLAN.md — Scaffold Nuxt 4 project and build complete landing page (hero, features, pricing, social proof, CTA)
- [x] 12-02-PLAN.md — Configure Resend email DNS records (SPF/DKIM/DMARC) in Cloudflare for domain warmup

### Phase 13: Onboarding Form & Validation
**Goal**: Community organizers can describe their community and see their future subdomain, with instant feedback on availability
**Depends on**: Phase 12
**Requirements**: ONBD-01, ONBD-02, ONBD-03, ONBD-04, ERR-03
**Success Criteria** (what must be TRUE):
  1. User can fill out a form with community name and email address
  2. User sees a live subdomain preview (e.g., `mycommunity.localnodes.xyz`) that updates as they type
  3. User sees real-time feedback confirming their chosen subdomain is available (or unavailable)
  4. Community name is automatically slugified into a valid subdomain (lowercase, hyphens, no special chars)
  5. User sees clear validation errors when entering an invalid or already-taken community name
**Plans:** 2/2 plans complete

Plans:
- [x] 13-01-PLAN.md — Install Valibot, configure Vitest, create slugify utility and check-subdomain server route with tests
- [x] 13-02-PLAN.md — Build onboarding form page with useSubdomain composable, SubdomainPreview component, and UForm validation

### Phase 14: Payment Integration
**Goal**: Community organizers pay for their knowledge garden via Stripe before any infrastructure is provisioned
**Depends on**: Phase 13
**Requirements**: PAY-01, PAY-02
**Success Criteria** (what must be TRUE):
  1. User is redirected to Stripe Checkout to complete a monthly subscription payment after submitting the onboarding form
  2. User receives a payment receipt email from Stripe after successful payment
  3. Stripe webhook handler receives and verifies `checkout.session.completed` events with signature validation
**Plans:** 2/2 plans complete

Plans:
- [x] 14-01-PLAN.md — Install Stripe SDK, create checkout session endpoint, and wire onboarding form to Stripe redirect
- [x] 14-02-PLAN.md — Create webhook handler with signature verification, success/cancel pages, and verify receipt email config

### Phase 15: Provisioning Pipeline
**Goal**: Successful payment automatically triggers infrastructure provisioning that creates a working knowledge garden instance with the organizer's account
**Depends on**: Phase 14
**Requirements**: PROV-01, PROV-02, PROV-03, PROV-04
**Success Criteria** (what must be TRUE):
  1. Provisioning triggers automatically after Stripe webhook confirms successful payment (no manual steps)
  2. Admin user is created on the provisioned Drupal instance with the organizer's email address
  3. A unique, secure password is auto-generated and organizer receives a one-time login link to set their own password
  4. Retrying provisioning for the same payment session does not create duplicate instances or duplicate users
**Plans:** 2/2 plans complete

Plans:
- [x] 15-01-PLAN.md — Nuxt server infrastructure: Redis state tracking, GitHub Actions dispatch, idempotency guard, status/callback endpoints with tests
- [x] 15-02-PLAN.md — Extend GitHub Actions workflow with user creation via Docker entrypoint + drush, welcome email via Resend SMTP, and status callbacks

### Phase 16: Status & Notification
**Goal**: Community organizers stay informed during the ~4 minute provisioning wait and receive everything they need to start using their garden
**Depends on**: Phase 15
**Requirements**: STAT-01, STAT-02, STAT-03, STAT-04, NOTIF-01, NOTIF-02
**Success Criteria** (what must be TRUE):
  1. User sees a multi-step progress indicator with named stages (e.g., "Building image", "Installing Drupal", "Creating your account")
  2. User sees an animated "garden growing" visualization that makes the ~4 minute wait feel intentional
  3. User sees estimated time remaining that counts down during provisioning
  4. User sees a success page with their site URL and a "Visit Your Garden" button
  5. User receives a welcome email containing their site URL, one-time login link, and getting-started steps
**Plans:** 2 plans

Plans:
- [x] 16-01-PLAN.md — TDD composable: useProvisioningStatus with polling, stage mapping, and countdown timer
- [ ] 16-02-PLAN.md — Progress UI components (garden animation, stage indicator, success CTA) and enhanced welcome email

### Phase 17: Error Handling & Hardening
**Goal**: The system gracefully handles provisioning failures, protects organizers from losing money, and is ready for real-world use
**Depends on**: Phase 16
**Requirements**: ERR-01, ERR-02, ERR-04
**Success Criteria** (what must be TRUE):
  1. User sees a clear, human-readable error message if provisioning fails (not a generic 500 or blank screen)
  2. User can retry provisioning after a failure without being charged again
  3. User's payment is automatically refunded if provisioning cannot complete after all retry attempts
**Plans**: TBD

Plans:
- [ ] 17-01: TBD
- [ ] 17-02: TBD

</details>

## Progress

**Execution Order (v4.0):** rung by rung. Rung 1: 19 → 21 on the critical path; 20, 22 (design contract first) and 23 in parallel lanes; all join at 24 (gate). Rung 2: 25 → 26 → 29 → 30 → 32 → 33 → 34 → 35, with 27 beside 26, 28 beside 29, and 31 (connect an existing DAO) as its own lane from the end of 25, joining before 32. Rung 3: 36. No deadline; parallel lanes only where the work is naturally independent.

| Phase | Milestone | Plans Complete | Status | Completed |
|-------|-----------|----------------|--------|-----------|
| 1. AI Infrastructure | v1.0 | 3/3 | Complete | 2026-02-24 |
| 2. Content Indexing | v1.0 | 7/7 | Complete | 2026-02-24 |
| 3. Permission-Aware Retrieval | v1.0 | 3/3 | Complete | 2026-02-25 |
| 4. Q&A & Search | v1.0 | 3/3 | Complete | 2026-02-26 |
| 5. User Interface | v1.0 | 3/3 | Complete | 2026-02-27 |
| 5.1 Split Related Content | v1.0 | 1/1 | Complete | 2026-02-27 |
| 6. Demo Content | v1.0 | 6/6 | Complete | 2026-02-27 |
| 7. Fix Integration Bugs | v1.0 | -- | Resolved | 2026-02-27 |
| 8. Re-verify & Track | v1.0 | -- | Resolved | 2026-02-27 |
| 9. Deploy to Coolify | v1.0 | 3/3 | Complete | 2026-03-01 |
| 10. Config Management | v1.0 | 3/3 | Complete | 2026-03-02 |
| 12. Landing Page & Project Foundation | v2.0 | 2/2 | Complete | 2026-03-04 |
| 13. Onboarding Form & Validation | v2.0 | 2/2 | Complete | 2026-03-04 |
| 14. Payment Integration | v2.0 | 2/2 | Complete | 2026-03-04 |
| 15. Provisioning Pipeline | v2.0 | 2/2 | Complete | 2026-03-04 |
| 16. Status & Notification | v2.0 | 1/2 | Paused | - |
| 17. Error Handling & Hardening | v2.0 | 0/TBD | Paused | - |
| 18. Dependency Hygiene & Consolidation | v3.0 | 3/3 | Complete | 2026-05-31 |
| 19. SIWE Hardening, WaaP Login & Threat Model | v4.0 | 13/13 | Complete | 2026-11-05 |
| 20. Production Baseline | v4.0 | 7/7 | Complete (verified 7/7) | 2026-11-06 |
| 21. Real Safe Reads & Balances | v4.0 | 47/47 | Complete | 2026-11-08 |
| 22. Document Importer & Cited Group Answers | v4.0 | 33/33 | Verified (merge review) | - |
| 23. Self-Serve Onboarding | v4.0 | 1/30 | In Progress | - |
| 23.1 Pilot readiness (INSERTED) | v4.0 | 0/TBD | Not started | - |
| 24. Rung 1 Gate | v4.0 | 0/TBD | Not started | - |
| 25. Group Governance (Snapshot + Zodiac + Hats) | v4.0 | 27/29 | In Progress | - |
| 26. Settings Under Proposal Control | v4.0 | 0/TBD | Not started | - |
| 27. EAS Contribution Attestations | v4.0 | 0/TBD | Not started | - |
| 28. Community Governance Layer | v4.0 | 0/TBD | Not started | - |
| 29. Graduated Sanctions | v4.0 | 0/TBD | Not started | - |
| 30. Conflict Resolution | v4.0 | 0/TBD | Not started | - |
| 31. Connect an Existing DAO | v4.0 | 0/TBD | Not started | - |
| 32. Host Independence & Exit | v4.0 | 0/TBD | Not started | - |
| 33. ERC-4824 daoURI Publication | v4.0 | 0/TBD | Not started | - |
| 34. DAOstar Registration & Indexer | v4.0 | 0/TBD | Not started | - |
| 35. Rung 2 Gate | v4.0 | 0/TBD | Not started | - |
| 36. Two-Node Federation Spec | v4.0 | 0/TBD | Not started | - |

## Notes

**v4.0 cross-cutting:**
- TDD throughout: every web3 phase writes failing tests first (the drupal-skills standards from v3.0 still apply).
- **Design bar (DES-01..03):** the design contract comes first (in Phase 22, via `/gsd-ui-phase`). Every phase that builds a member or organizer screen carries its own accessibility and unaided-walkthrough criteria. There's no polish pass at the end; the gates re-audit.
- Judges live in the gate phases (24, 35) and in Phase 25 criterion 6, Phase 28 criterion 4, Phase 30 criterion 7 (Kleros on Base Sepolia), Phase 34 criterion 3 and Phase 35 criterion 4 (connect a real guild). A gate re-runs judge evidence fresh rather than trusting earlier runs.
- Every production action (Phase 20, Phase 24's web3 enablement) needs Tom's explicit OK at that step, apart from booting stopped instances (pre-approved, logged).
- **Network-agnostic (Tom, 2026-11-04):** Sepolia is for testing, not where the federation will live. Every chain id, contract address, RPC and arbitrator is per-community config from the network registry (CHAIN-04). A CI gate blocks literal chain ids and addresses outside the registry and tests, and each feature is tested on a testnet where its parts exist (Ethereum Sepolia by default; Base Sepolia for the Kleros appeal).
- No deadline (Tom, 2026-11-03). There's no cut list, and parallel lanes are used only where the work is naturally independent.

**v4.0 research flags (research at plan time):**
- **Phase 21**: Safe package majors moved (protocol-kit v8). Re-check `.planning/research/v3.0/STACK.md` assumptions.
- **Phase 25**: Hats Protocol on Sepolia (v1 at `0x3bc1…d137`, bytecode confirmed): tree design, how the Group Safe administers it, and Snapshot `hats-protocol` strategy parameters. SafeSnap and Reality configuration on the testnet hub. The per-community sponsor relayer (key generation at provisioning, cap, allowlist, top-up).
- **Phase 26**: whether Snapshot's hub accepts an EIP-1271 vote or settings signature backed by an on-chain-approved Safe message (empty or approved-hash signature). The on-chain-approval-only fallback handler is the one new contract: approved by Tom 2026-11-04, with an outside security review planned in before use.
- **Phase 28**: nested owner signing in protocol-kit v8 versus enabling modules at creation, and the community Hats tree with `hats-protocol-single-vote-per-org`.
- **Phase 29**: a Hats eligibility or toggle module that restores the proposer hat at expiry without a human (otherwise a keyless, permissionless restore), and `role_expire` 4.1.1 with Open Social's moderation.
- **Phase 30**: the Kleros testnet court (getting a ruling: test PNK, juror staking, arbitration fee on Sepolia) and the Base Sepolia ↔ Sepolia message timing for request and ruling relay; posting the panel decision as a bonded answer from the community Safe. Also reviewing the commit-then-reveal `prevrandao` draw (proposer bias limits), Reality.eth `Arbitrator` ownership by the community Safe, and the fee and bond settings.
- **Phase 31**: the Baal (Moloch v3) read surface (shares, loot, proposals, avatar) through contract calls or the DAOhaus subgraph; whether Hats trees and Snapshot spaces on other networks need only registry entries; reading Aragon OSx `daoURI`.
- **Phase 34**: deploying DAOstar's subgraph to Graph Studio (graph-cli version, `networks.json` sepolia start block, Studio query limits).

---
*Roadmap created: 2026-02-23*
*v1.0 shipped: 2026-03-02*
*v2.0 roadmap added: 2026-03-03; paused 2026-03-04*
*v3.0 roadmap added: 2026-05-31 (Phases 18-25)*
*v4.0 roadmap added: 2026-11-03 (Phases 19-30; v3.0 closed partial)*
*v4.0 re-planned 2026-11-03 for full scope (no deadline): Phases 25-36, all eight Ostrom principles as built, design bar per phase; network-agnostic; connect-existing-DAO path; place-free wording*
