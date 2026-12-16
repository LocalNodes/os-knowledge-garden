# Milestone context: A1.0 Architecture for every kind of group

Input to `/gsd-new-milestone` for the `architecture` workstream, written 2026-11-24 by the lane lead. The durable record is `MILESTONE-ASSUMPTIONS.md` in this folder (already-ruled list with quotes, assumptions with evidence, lane decisions); `SOURCES-SWEEP-1124.md` holds the source quotes and verified code facts.

## Goal

Write down the feature-complete end state for how LocalNodes models kinds of group, roles and per-group features, and the pieces the owner ruled on 11-23/24 (Community Safe at set-up F32, public consensus record D18, real-money funding rounds F28, the directory N1-N4/G13, sharing public pages between sites), tested on paper against very different groups, so that later build lanes (funds/voting, platform, sign-up, demos) start from numbered decisions instead of guesses. Discuss and research only: this milestone writes no product code.

Owner's framing (11-23): consider all possible group types as we build this; look down the road at what this looks like in its feature-complete implementation rather than building stepping stones.

## Target features (requirement areas)

1. **Group kinds and templates** — how a kind of group is modelled (one group type with per-kind templates versus a Drupal group type per kind), community templates versus group templates, the label-to-shape mapping, per-kind wording, gentle defaults with an advanced path (U8), no exclusions (G8), nesting left parked but placed (G7).
2. **Roles** — Group roles, site roles and on-chain role tokens (Hats): which is the source of truth, how each kind's template brings a role structure that fits it, what holds on a site with web3 off, privacy-narrowed site roles (G1).
3. **Per-group features and one way to spend** — the feature matrix per kind (library, events, decisions, fund, votes, shop, bounty board…), switching features per group, decisions without a fund, one way to spend (his question), the small-payment allowance off by default (F24 amended), every money decision with an amount (D17), the two paused money cards (voted-fund-refusal, approver-asset-choice).
4. **Community Safe at set-up and the handover ladder** — F32 with NEST-01's end state ("No temporary owner remains", the host never an owner), who pays creation, easy top-up, fee wallet refill by decision, the five-step ladder (COMMUNITY-LADDER-1112), proposed NEST-01 text.
5. **Public consensus record** — D18: signed responses, one on-chain fingerprint per closed decision paid by the fee wallet, private groups private but tamper-evident; reconcile with 25.3's lead text overridden by G3/D18.
6. **Funding rounds with real money** — F28: rounds on our own pages versus outside tools, matching pool (Community Safe or group fund), who may contribute, network dependency (F6, F16), no practice money.
7. **Directory and organisation record** — N1-N4, G13 (organisation as own record or a Group), entry states, claims, crediting sources.
8. **Sharing public pages between sites (federation and hubs)** — hub pull versus shared public pair, citing across sites, hubs and their owners, AT Protocol for events, FED-01/FED-03 alignment.
9. **End-state paper test and hand-off** — the whole model tested against co-op house, market vendor, maker space, meetup, guild and giving project (plus gathering, tool library, anonymous fellowship as stress cases); notes for v4 (NEST-01, step 28) and for the build lanes.

## Constraints on the roadmap

- Every phase's deliverable is a decision record: `CONTEXT.md` from discuss in assumptions mode and `RESEARCH.md`. No plan-for-build and no execute in this milestone.
- Success criteria are paper tests against the six groups and quoted agreement with the register, never "user can…" behaviour in a running site.
- Owner questions (look and flow; spending, real money, public promises, legal, credentials; choices already listed as his) go out as files in `~/Code/localnodes/lead-handoff/questions/`, never as a wait.
- The lane writes only inside `.planning/workstreams/architecture/` and the question files.
