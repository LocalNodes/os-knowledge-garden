## Verdict

Keep Open Social 13.x and LocalNodes' built core; no studied leader combines a cited library, gasless self-custodied funds, and per-community sites.
Most gaps from REPORT.md are defaults, wording, and small rules rather than missing architecture—except structured decisions, plain-English fund UX, and later sanctions.
Layer composable Drupal Recipes *beside* (on top of) Open Social's `social` install profile instead of replacing or sub-profiling it.
Re-cut the 40+-phase roadmap into four user-gated milestones focused on shipping the meetup pilot first, parking DAO and federation work until real groups exist.
Time-box this re-cut to five days and get the meetup live before polishing contrib releases, or this pause becomes another planning spiral.

## Capability map

| Capability | Prototype bar | Stock / contrib / built / missing | Call |
|---|---|---|---|
| Identity & membership | Purpose-first group setup; open join (General) or 1 join question (House); "I agree" House rules on join. | **Stock:** `social_group_flexible_group`, `social_group_request` (multi-question support not checked). **Contrib:** `group` v2, `legal`/`entity_legal` (per-group consent not checked). **Built:** `siwe_login`, General/House kinds. **Missing:** purpose-first form tweak, per-group rule consent + re-prompt. | small custom module |
| Conversation | Group topics, threaded comments, @mentions, and direct messages; reply-by-email waits. | **Stock:** `social_topic`, `social_activity`, `social_mentions`, `social_private_message`. **Contrib:** `private_message`. **Built:** none needed. **Missing:** reply-by-email (deferred). | use stock |
| Knowledge | Group library with cited plain-language answers; decision outcomes indexed; AI drafts only, human publishes. | **Stock:** `social_book`, `social_search`. **Contrib:** `search_api`, `ai`, `ai_search`. **Built:** doc library + cited assistant. **Missing:** index decision outcomes into Search API + confirm-before-act drafting. | configure |
| Events | Name-and-email RSVP with no account, `.ics` on confirm, 1d/1h reminders, capacity/waitlist, +1, CSV export. | **Stock:** `social_event`, `social_event_an_enroll`, `social_event_max_enroll` (waitlist not checked), `social_event_addtocal` (auto `.ics` mail attachment not checked), `social_event_enrolments_export`, `social_event_managers`. **Contrib:** `eca`. **Built:** basic events. **Missing:** reminder rules, waitlist/manual promote, +1 cap count. | small custom module |
| Decisions | Sense check, Consent, Consensus (House), Pick a time; option meanings, required reasons, 24h non-voter nudge, mandatory outcome + review date. | **Stock:** none. **Contrib:** `votingapi`, `poll`, `advpoll` (D11 readiness lags; patch status not checked)—none fits Loomio templates. **Built:** house consensus, `safe_governance`. **Missing:** template engine, meanings, close/outcome flow, event creation from time poll. | new module |
| Money | One fund per group; 3-number header + feed; "Pay someone / Pay me back"; plain approval card ("1 of 2"); no self-approval; private receipts. | **Stock:** none. **Contrib:** `commerce` (storefront-focused, poor fit). **Built:** `safe_smart_accounts`, `group_treasury`, `gas_sponsor`. **Missing:** plain-English card/statuses, no-self-approval rule, private receipts, budget header, decision link. | small custom module |
| Roles & trust | Organiser, Moderator, Host roles on stock permissions; plain "My roles" summary; fund approvers separate from readers. | **Stock:** Open Social group roles (`group` v2). **Contrib:** `group`. **Built:** Hats roles in `safe_governance`. **Missing:** role presets + human-readable role card (Karrot trust thresholds skipped). | configure |
| Moderation, sanctions & conflict | Flag cites a House rule; content hidden under review; mandatory reason on removal; Karrot mediator ladder post-pilot. | **Stock:** `social_content_report` (reasons taxonomy; auto-blur not checked). **Contrib:** `flag`. **Built:** none. **Missing:** wire rules into report taxonomy, block-reason template (Karrot ladder is a post-pilot new module). | configure |
| Notifications | "When notified" + daily digest default; immediate only for open decisions, 24h close, approvals, outcomes, reminders, @mentions; no double invites; "Waiting on you" page. | **Stock:** `social_activity`, `activity_send_email` digests (admin override lock not checked). **Contrib:** `message`, `message_notify`, `eca`. **Built:** none. **Missing:** Loomio defaults, single-invite rule, cross-group "Waiting on you" view. | small custom module |
| Onboarding | 3-field self-serve sign-up picks a community template ("Meetup group"), seeds welcome post + starter sense check + dismissible 4-step checklist. | **Stock:** `social` profile. **Contrib:** Drupal core Recipes + default content. **Built:** Nuxt/Stripe sign-up + provisioning. **Missing:** community recipes, seeded starter content, member checklist. | configure |
| Federation | Not in prototype; later within-site sub-groups inheriting rules, then cross-site "protected" visibility for linked communities. | **Stock:** none. **Contrib:** `subgroup`/`ggroup` (D10.3/11 within-site), `activitypub` (D10/11). **Built:** none. **Missing:** cross-site protected visibility, federated decisions/funds. | new module |
| Agent / API access | Scoped read-only API + assistant drafting proposals/outcomes with human publish; no autonomous actions. | **Stock:** `social_graphql`. **Contrib:** core `jsonapi`, `simple_oauth`, `mcp_server`/`mcp_tools`, `ai`. **Built:** group assistant. **Missing:** scoped draft tools and confirmation guard. | configure |

## The cut

- **Recipes vs. install profile:** Keep Open Social's `social` install profile and layer **Drupal Recipes** (core 10.3+/11) *beside* it—do not replace or sub-profile `social`. Open Social ships quarterly majors; sub-profiles lock you into brittle inheritance, whereas recipes apply via `drush recipe`, patch existing config with Config Actions, and get out of the way.
- **Generic Drupal contrib modules (publish on drupal.org):**
  - `siwe_login` *(published)* — Wallet/WaaP sign-in with domain and replay protection.
  - `safe_smart_accounts` *(published)* — Safe account linking, real on-chain reads, and transaction state.
  - `group_treasury` *(published; depends on `group`, `safe_smart_accounts`)* — Group fund page, plain-English approval card, no-self-approval, and private receipts.
  - `gas_sponsor` *(publish; depends on `safe_smart_accounts`)* — Sponsored transaction relay with user-pays fallback.
  - `safe_governance` *(publish after Reality vs. oSnap decision; depends on `group_treasury`)* — Snapshot/oSnap/Hats bridge for fund-moving votes.
  - `group_decisions` *(new; depends on `group`, optional `votingapi`)* — Loomio-style templates, option meanings, required reasons, close reminders, and mandatory outcomes with zero web3 dependencies.
  - `group_agreements` *(new; depends on `group`)* — Versioned per-group rules with tracked consent and re-prompts on edit.
  - `group_sanctions` *(post-pilot; depends on `group`, `group_agreements`)* — Karrot-style mediator ladder with scoped, time-limited restrictions and audit log.
- **LocalNodes glue modules (stay in distribution repo):**
  - `localnodes_core` *(depends on `group_decisions`, `group_treasury`, `ai_search`)* — Brand tokens, "Waiting on you" view, outcome indexing, and decision-to-payment link.
  - `localnodes_events` *(depends on `social_event_*`, `eca`)* — Auto `.ics` email, 1d/1h reminders, waitlist and plus-one gaps.
  - `localnodes_notifications` *(depends on `activity_send_email`, `group_decisions`, `group_treasury`)* — Interrupt defaults and single-invite suppression.
- **Drupal Recipes (applied over `social`):**
  - `localnodes_base` — Installs glue, `group_decisions`, and `group_agreements`; sets Organiser/Moderator/Host roles and report taxonomy.
  - `localnodes_meetup` *(depends on `localnodes_base`)* — Public meetup defaults, welcome thread, starter sense check, and five House rules.
  - `localnodes_house` *(later; depends on `localnodes_base`)* — House consensus, join question, and hidden event locations.
  - `localnodes_treasury` *(optional; depends on `localnodes_base`)* — Turns on the web3 modules on a practice network first.

## Milestones

Yes—re-cut the roadmap. Over 40 phases currently bury pilot essentials (Phases 47, 49, 51) behind speculative DAO machinery.

- **1. Prototype (2–3 weeks):** Open Social 13.1 + `localnodes_base` and `localnodes_meetup` recipes; Luma-bar events; `group_decisions` (Sense check, Pick a time, outcome indexing); `group_agreements` + content reporting; Loomio notification defaults + "Waiting on you". *Keep:* 20, 22, 22.2, 23 (keep 12–17 in maintenance only). *Merge in:* 43, 47, 49, 51, 51.1, and the Meetup part of 25.3.
- **2. Pilot (4–6 weeks live with the crypto meetup):** Enable `localnodes_treasury` (practice network, then small real fund) with plain-English approval card, 3-number header, no-self-approval, payment retraction, second-approver nudge, and user-pays fallback; SIWE/WaaP hardening + threat model. *Keep:* 19, 21, 21.1, 24. *Merge in:* 38, 41, 42, 44, 45, 46, 48. *Defer:* full 22.1 brand system (ship minimal tokens only), 22.3.
- **3. Tighten (housing co-op & real money):** Settle Reality vs. oSnap and Snapshot exit risk before `safe_governance` moves real money; ship `localnodes_house`, `group_sanctions` (Karrot ladder), payment "Raise a concern" hold, host exit proof, `subgroup` nesting, and scoped MCP drafting. *Keep:* 23.1, 25, 25.1, 26, 29, 30, 32. *Merge in:* 39, 40.
- **4. Federation (only after ≥3 active communities):** Cross-site protected visibility, ActivityPub/ERC-4824/DAOstar federation spec, self-hosted + local AI. *Keep here:* 28, 33, 34, 35, 36, 37.
- **Drop:** 25.2 (private contributions—premature crypto complexity), 27 (EAS attestations—badge/farming risk with no user pull), 31 (connect existing DAO—distracts from local groups).

## Risk and stopping rule

The biggest risk is turning a healthy course-correction into a multi-month "clean Drupal architecture" refactor—polishing recipes, generalizing contrib APIs, and debating Reality vs. oSnap—while still at zero real users.

- **Time box:** Five working days to verify the "not checked" stock Open Social 13.1 behaviors and lock Milestone 1; three weeks maximum to hand a live site to the meetup organizer.
- **Stopping rule:** Freeze all Milestone 3–4 design, extra recipes, and drupal.org module releases until the pilot meetup has run **two real events and two real decisions** (with ~20 real RSVPs) and you have written feedback from real members.

## Pushback

Push back on **treating "contribute back to open source" as a pre-pilot deliverable alongside getting a prototype soon**. Generalizing new modules like `group_decisions` and `group_agreements` for drupal.org strangers—clean APIs, docs, upgrade paths, issue queues—easily doubles build time before a single meetup member has clicked a button. Keep clean module boundaries *inside* the LocalNodes repository now so extraction stays cheap, validate the UX with the live meetup first, and publish to drupal.org only after real people prove the workflow is worth copying.
