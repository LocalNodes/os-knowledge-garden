# The old roadmap's phases: where each one goes

Written for the v5.0 milestone ("Prototype: one meetup journey"), 28 November 2026. One line per phase of the old v4 roadmap: folded into a part of the new milestone, landed as it was built, parked for a later milestone, or closed. Drafted by an outside reader from the owner's file and the two drafts in `.planning/research/REQUIREMENTS-PASS-1128/`; the six rows of the third table were added from the phase folders. Where a verdict says `prototype: <part>`, the part is a heading of the new roadmap's requirements; the new roadmap's phase for it is named in `ROADMAP.md` beside this file.

47 old phase headings.

The first table follows every numbered phase heading in the old roadmap. This includes the retained details for 12–17. The second table repeats the older checklist entries for 12–18.

| Old phase number | Name | Verdict | Reason |
|---|---|---|---|
| 19 | Sign-in hardening and threat model | closed: complete | Keep the completed sign-in work and its evidence. |
| 20 | Production baseline | closed: complete | Keep the verified baseline without rebuilding it. |
| 21 | Real fund reads and balances | closed: complete | Keep the built chain reads and honest balance states. |
| 21.1 | Treasury-aware assistant | parked: tighten | The drafts differ, so assistant expansion takes the later milestone. |
| 22 | Document import and cited answers | closed: built | Keep the built importer and permission checks as the record foundation. |
| 22.1 | Brand and design system | parked: pilot | Keep existing tokens; any remaining full brand work takes the later cut. |
| 22.2 | Open Social 13.1 upgrade | closed: upgrade built | The site runs 13.1.0, which the stock check uses; 14.0 is its own issue. Its two open plans (a failed assistant answer shows the fallback text, never raw tool text) are a todo: `.planning/todos/pending/2026-11-28-a-failed-assistant-answer-shows-the-fallback-text.md`. |
| 22.3 | Extra answers and page context | parked: tighten | Broader assistant answers wait beyond the meetup journey. |
| 23 | Self-serve onboarding | prototype: Phase 60 Meetup site set-up | Reuse the built provisioning path and finish the meetup defaults. |
| 23.1 | Co-op pilot readiness | parked: tighten | The drafts place this in pilot and tighten, so the co-op gate takes tighten. |
| 24 | First outside organiser gate | parked: pilot | Fold the outside organiser run into observed pilot acceptance. |
| 25 | On-chain group governance | parked: tighten | Keep the built modules while deferring the remaining governance gate. |
| 25.1 | Money in and out | parked: tighten | Card and bank rails take the later cut; practice links stay separate. |
| 25.2 | Private contributions | closed: dropped from re-cut | Both drafts remove this from the planned build. |
| 25.3 | Group templates and consensus | prototype: Phase 60 Meetup site set-up | Build base and meetup defaults while retaining existing House consensus. |
| 26 | Settings controlled by proposals | parked: tighten | Enforcement and its review wait for pilot evidence. |
| 27 | Contribution attestations | parked: federation | The owner explicitly keeps attestations in federation. |
| 28 | Community governance layer | parked: federation | Cross-group authority belongs with the later federation experiment. |
| 29 | Graduated sanctions | parked: tighten | The owner puts the sanctions module after the pilot. |
| 30 | Conflict resolution | parked: tighten | Mediation and appeals wait beyond basic reporting. |
| 31 | Connect an existing DAO | parked: tighten | One draft keeps this and one drops it, so keep it parked. |
| 32 | Host independence and exit | parked: tighten | Keep existing recovery evidence; defer full exit proof and scoped export. |
| 33 | Standard DAO record publication | parked: federation | Shared organisation records belong with federation. |
| 34 | DAO registration and indexer | parked: federation | External discovery waits with the records it reads. |
| 35 | Full governance gate | parked: federation | The drafts differ, so the full gate takes federation. |
| 36 | Two-site federation specification | parked: federation | The owner freezes this design until the pilot threshold passes. |
| 37 | Self-hosting and local AI | parked: federation | Keep existing recovery work while parking the broader hosting and AI scope. |
| 38 | Second approver nudge | closed: merged | The branch record says this work is already on main. |
| 39 | Spending enforcement and coin choice | parked: tighten | The drafts differ, so the full spending rule takes tighten. |
| 40 | Signed consensus chain fingerprint | parked: tighten | One draft drops it from launch and one keeps it in tighten. |
| 41 | Community practice fund at setup | parked: pilot | The saved branch is parked, with no evidence that its work is ready to land. |
| 42 | Fee wallet only with funds | parked: pilot | Keep the saved work parked with its two open HIGH findings. |
| 43 | Proposals in the discussion feed | prototype: Phase 64 Decide | Reuse the held feed work for the discussion-to-decision link, built against `group_decisions`. |
| 44 | Payments linked to decisions | prototype: Phase 66 Act and follow through | The payment-link branch is unfinished and its stop test is deliberately red; Phase 66 takes it as its starting point. |
| 45 | Practice fee service and creation | parked: pilot | Its code is on main, but the old roadmap shows the phase open with seventeen plans unticked and no live practice run; what is left waits with the pilot's practice-fund work. |
| 46 | Take back an unsent payment | parked: pilot | Both drafts keep payment withdrawal with later practice-fund work. |
| 47 | Decisions in every group | prototype: Phase 64 Decide | Carry the three built plans forward and finish only the meetup decision slice. |
| 48 | Own-wallet send fallback | parked: pilot | Both drafts place the planned fallback with pilot money work. |
| 49 | Site manager jobs and reports | lands as built, then closed | The code is finished on its branch but still needs final tests, walks and outside reads. |
| 51 | Meetup event basics | prototype: Phase 63 Attend | Reuse the three built plans and finish the needed event gaps. |
| 51.1 | Later event reminders and filter | parked: pilot | The drafts differ, so reminders and the group filter take pilot. |
| 12 | Landing page and foundation | closed: complete | Keep the completed landing-page foundation. |
| 13 | Onboarding form and validation | closed: complete | Keep the completed form and validation work. |
| 14 | Subscription payment integration | closed: complete | Keep the built billing path without making paid signup a prototype gate. |
| 15 | Provisioning pipeline | closed: complete | Reuse the completed pipeline through Set-up. |
| 16 | Provisioning status and welcome | closed: absorbed into 23 | Remaining acceptance belongs to the retained onboarding work. |
| 17 | Provisioning failure and retry | closed: absorbed into 23 | Keep failure handling under onboarding rather than opening it twice. |

### The first roadmap's phases (1 to 10)

The old roadmap also lists the eleven phases of the first version, all ticked and shipped on 2 March 2026.

| Old phase number | Name | Verdict | Reason |
|---|---|---|---|
| 1 | AI infrastructure | closed: complete | Shipped with the first version. |
| 2 | Content indexing | closed: complete | Shipped with the first version. |
| 3 | Permission-aware retrieval | closed: complete | Shipped with the first version; the new record search rests on it. |
| 4 | Questions, answers and search | closed: complete | Shipped with the first version. |
| 5 | User interface | closed: complete | Shipped with the first version. |
| 5.1 | Split related content | closed: complete | Shipped with the first version. |
| 6 | Demo content | closed: complete | Shipped with the first version. |
| 7 | Fix integration bugs | closed: complete | Resolved in the first version. |
| 8 | Re-verify and track | closed: complete | Resolved in the first version. |
| 9 | Deploy to the host | closed: complete | Shipped with the first version. |
| 10 | Config management | closed: complete | Shipped with the first version. |

### Older checklist entries

| Old phase number | Name | Verdict | Reason |
|---|---|---|---|
| 12 | Landing page and foundation | closed: complete | The checklist marks this complete. |
| 13 | Onboarding form and validation | closed: complete | The checklist marks this complete. |
| 14 | Subscription payment integration | closed: complete | The checklist marks this complete. |
| 15 | Provisioning pipeline | closed: complete | The checklist marks this complete. |
| 16 | Provisioning status and welcome | closed: absorbed into 23 | The checklist sends its remaining work to phase 23. |
| 17 | Provisioning failure and retry | closed: absorbed into 23 | The checklist sends this work to phase 23. |
| 18 | Dependency hygiene and consolidation | closed: complete | The checklist records this phase as shipped. |

Landing verdicts are not claims that checks passed or merges happened. Finish the saved checks first. A saved branch alone is not proof that its phase is nearly finished.

The accounts fix stays unreleased on its branch. It gets one saved touch, the suite and two reads during land-or-kill. If closed, it rides the next accounts release. Otherwise, its findings stay launch-gate todos at their ratings. No accounts release goes out with an open HIGH on a payment path.

Later milestones get no phases yet. The pilot milestone gets its phases when the prototype is built. The design of the tighten and federation milestones stays frozen until the pilot has run two real events and two real decisions.

### Phases with a folder but no heading in the old roadmap

Six phase folders exist on main or on a hub branch without a heading in the old roadmap. They get a line too.

| Old phase number | Name | Verdict | Reason |
|---|---|---|---|
| 44.1 | Voting module, next version | parked: pilot | Plans only, on a branch; voting on practice funds is pilot work and its branch is decided in the land-or-kill table. |
| 44.2 | Accounts module, next version | held on its branch | Its fix gets one saved touch, the suite and two outside reads, once. Closed: it rides the next accounts release. Not closed: the branch stays and its findings are launch-gate todos at their rating. No accounts release goes out with an open HIGH on a payment path. |
| 46.1 | Sign-in order on funds sites | parked: pilot | One plan, nothing built; it matters only where funds are on. |
| 46.2 | Demo sites come up with practice funds on | parked: pilot | Four plans, nothing built under this number; practice funds are optional in the prototype. |
| 50 | Decisions pages match what was approved | prototype: Phase 64 Decide | Eight plans, nothing built; the approved decision screens are built with the new decisions part, not twice. |
| 52 | Voting module's side of the fee service's fixes | closed: record only | The work went out on its tests and outside reads; the phase record stayed on a branch and the number is retired. |

New phases start at 60, so that no number is used twice: 52 is taken by the record above.

## Picks

- **19:** SOL puts it in prototype. NEON puts it in pilot. Pick: closed, because it is already complete.
- **21.1:** SOL says tighten. NEON says pilot. Pick: tighten.
- **22:** SOL carries permission-critical work into prototype. NEON keeps the broader phase there. Pick: close the built phase and retain its access checks under Find the record.
- **22.1:** SOL keeps minimal accessible theme changes in prototype. NEON puts the full brand system in pilot. Pick: park remaining brand work in pilot; keep existing tokens and stock accessibility.
- **22.2:** SOL asks for reassessment against 14.0. NEON keeps 13.1 in prototype. Pick: follow the owner; use 13.1.0 and track the upgrade separately.
- **22.3:** SOL says tighten. NEON defers it from pilot without naming its next home. Pick: tighten.
- **23.1:** SOL replaces the co-op gate with meetup pilot acceptance. NEON keeps the phase in tighten. Pick: park the old co-op scope in tighten; meetup acceptance belongs to pilot.
- **25.1:** SOL includes it in an optional pilot practice-money bundle. NEON puts money rails in tighten. Pick: tighten for the old card-to-bank scope; retain the owner's optional practice-payment link in prototype.
- **25.3:** SOL carries the phase into prototype. NEON carries only the meetup part, with House recipes later. Pick: base and meetup in Set-up; broader recipes wait.
- **27:** SOL defers attestations to federation. NEON drops them. Pick: federation, as the owner requires.
- **31:** SOL keeps it in tighten. NEON drops it. Pick: tighten; only a shared drop would close it.
- **32:** SOL brings backup, restore and export forward from the tighten scope. NEON keeps the phase in tighten. Pick: keep existing recovery evidence now; park the full exit and scoped-export work in tighten.
- **35:** SOL says tighten. NEON says federation. Pick: federation.
- **37:** SOL brings recovery work forward and defers local AI. NEON keeps the whole phase in federation. Pick: federation for the unfinished phase; preserve recovery work already built.
- **39:** SOL says pilot. NEON says tighten. Pick: tighten. The send hold already assigned to 48 does not bring the whole phase forward.
- **40:** SOL drops fingerprints from launch and keeps them as a research option. NEON keeps them in tighten. Pick: tighten, with no new research now.
- **51.1:** SOL says pilot. NEON says prototype. Pick: pilot.
- **12–17:** SOL retains provisioning without a paid-signup prerequisite. NEON keeps it in maintenance only. Pick: close completed phases 12–15 and close 16–17 as absorbed into 23; reuse the built path.
