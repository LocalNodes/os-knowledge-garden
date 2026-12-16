## Verdict
Re-cut the roadmap around a complete meetup journey; keep Drupal, Open Social and the existing build.  
Prototype: join → discuss → attend → decide → act → find the record.  
Use stock screens and permissions, with REPORT.md’s facilitation defaults.  
Make money optional; defer federation until two communities need it.  
Installed code, enabled configuration and dependency compatibility: **not checked**.

## Capability map

Prototype bars borrow designs from REPORT.md; leader claims were not independently rechecked. **S** = stock Open Social; **C** = contrib/core building blocks; **B** = built, as reported; **M** = missing integration or behaviour. Paid Open Social products are excluded from stock.

| capability | prototype bar | stock / contrib / built / missing | call |
|---|---|---|---|
| Identity and membership | Hylo: purpose, clear membership boundaries, easy entry and agreed rules. | S: profiles, invitations, join requests. C: [Group](https://www.drupal.org/project/group) supplies scoped membership/access. B: group kinds, embedded-wallet sign-in through `siwe_login`. M: versioned agreement consent. | small custom module |
| Conversation | Loomio: one understandable discussion linked to its decision; replies and mentions. | S: posts, topics, comments, mentions; bundled [Private Message integration](https://raw.githubusercontent.com/goalgorilla/open_social/13.1.0/modules/social_features/social_private_message/social_private_message.info.yml). C: Private Message. B: separate conversation work not stated. M: decision links; inbound-email support not checked. | use stock |
| Knowledge | Loomio/Hylo: shared documents and searchable outcomes with citations; people publish deliberately. | S: pages, topics, search. C: [Search API](https://www.drupal.org/project/search_api), [AI](https://www.drupal.org/project/ai). B: cited library assistant. M: outcome indexing, document ownership/review dates. Retrieval permissions need explicit checks; Search API does not guarantee them. | small custom module |
| Events | Luma: account-free RSVP, confirmation, calendar invitation, capacity, organiser export; reminders. | S: enrollment, anonymous enrollment and capacity are documented in the [Drupal Groups migration comparison](https://project.pages.drupalcode.org/groupsdrupalorg/migration/architecture-differences/). C: core Views for lists. B: events. M: exact confirmation, export and calendar fit not checked; reminder policy. | configure |
| Decisions and follow-through | Loomio/Decidim: meanings, reasons, deadline, outcome, review date; each next action has an owner, due date and status. | S: discussion/feed. C: [Poll](https://www.drupal.org/project/poll) supplies polls; [Voting API](https://www.drupal.org/project/votingapi) supplies storage/tabulation, no voting UI. B: house consensus, `safe_governance`. M: reusable templates, eligibility, closure and action links. Advanced Poll has [no supported stable release](https://www.drupal.org/project/advpoll). | small custom module |
| Money | Open Collective/Safe: understandable requests, approval progress, private receipts, clear balance and payment states; practice only. | S: no treasury evidenced. C: [ECA](https://www.drupal.org/project/eca) can route workflow, not establish custody. B: `safe_smart_accounts`, `group_treasury`, `safe_governance`, `gas_sponsor`. M: coherent request-to-payment flow and proven chain reads. | small custom module |
| Roles and trust | Hats/Hylo: show who holds each role, its powers, duties and revocation route. | S/C: Group permissions. B: Hats integration reported. M: readable role cards, expiry/revocation handling; trust scores unnecessary. | configure |
| Moderation, sanctions and conflict | Hylo/Karrot: report against a rule, named mediator, reasoned response and appeal contact. | S: reporting and threshold-based hiding documented in [13.1](https://www.drupal.org/project/social/releases/13.1.0). C: Flag records reports; core Workflows can model states. B: sanctions not built. M: agreement-linked reports; later scoped, expiring sanctions and appeals. | small custom module now; new module later |
| Notifications | Loomio: controlled interruptions, digest, one invitation per action and “waiting on you.” | S: activity/email pipeline. C: Message is already in [Social Activity](https://raw.githubusercontent.com/goalgorilla/open_social/13.1.0/modules/social_features/social_activity/social_activity.info.yml); [Message Notify](https://www.drupal.org/project/message_notify) offers delivery plugins. B: custom policy not stated. M: preferences, deduplication, reminders and unified inbox. | small custom module |
| Onboarding | Hylo/Loomio: purpose-first setup, seeded welcome, one real low-stakes decision, dismissible checklist. | S: registration, profiles, groups. C: Recipes configure sites. B: self-serve provisioning. M: meetup defaults and runtime group-template application. | configure |
| Federation | Hylo’s nesting informs boundaries; prototype needs portable records, not cross-site authority. | S: federation not checked. C: [ActivityPub](https://www.drupal.org/project/activitypub) supports social publishing/interactions, lacks security-advisory coverage. B: planned only. M: shared identity, private access, decision authority and money agreements. | new module, deferred |
| Agent/API access | Loomio: read permitted sources, draft, obtain human confirmation before publishing. | S: experimental GraphQL in 13.1. C: core [JSON:API](https://www.drupal.org/docs/core-modules-and-themes/core-modules/jsonapi-module/api-overview) exposes entities. B: assistant. M: narrowly permitted draft actions, authentication and audit trail; endpoint coverage not checked. | small custom module |

## The cut

All new names below are proposals.

- **`group_decisions` — reusable contrib:** extract existing consensus behaviour into templates, eligibility, deadlines and outcomes; depends on Group and the current ballot implementation. Use fields and Views for actions. Avoid a replacement voting engine.
- **`group_agreements` — reusable contrib:** record consent to specific rule revisions; depends on Group and core revisions. Connect existing reports to those rules.
- **`group_cases` — later contrib:** confidential mediation cases, scoped sanctions, expiry and appeals; depends on Group, agreements and Workflows. Public accountability should expose appropriate outcomes, not private case evidence.
- **Existing five web3 modules — retain their boundaries:** login, accounts, treasury, governance and sponsoring. Exact dependency graph: not checked. Publish the two unpublished modules after hardening; contribute general fixes upstream.
- **`localnodes_flow` — LocalNodes glue:** connect discussion, decision, assigned action, library record and optional payment; provide inbox and role cards. Depends on Social Activity and existing library/decision services; treasury integration stays optional.
- **Recipes:** reusable `community_rules_defaults` and `community_decision_defaults` depend on their matching modules. LocalNodes `localnodes_base` adds glue and stock defaults; `localnodes_meetup` adds events and starter decisions; optional `localnodes_practice_fund` adds the web3 stack. Recipes seed site configuration; runtime group templates instantiate individual groups.
- **Keep Open Social’s install profile; put recipes beside it.** Replace duplicated LocalNodes installation configuration gradually. Recipes are [applied once](https://www.drupal.org/docs/extending-drupal/drupal-recipes/how-to-download-and-apply-drupal-recipes), so ongoing changes need configuration deployment/update code. Check compatibility before selecting branches: ECA 2.1 supports Drupal 10; ECA 3 requires Drupal 11.

## Milestones

- **Prototype:** merge 19–20, permission-critical 22, 23, 25.3, 43, 47, 49 and 51 around one meetup journey. Keep house consensus. Reduce 22.1 to accessible stock-theme adjustments. Reassess 22.2 against [Open Social 14.0.0](https://www.drupal.org/project/social/releases/14.0.0), now released; do not automatically enable every feature.
- **Pilot:** replace housing-co-op gate 23.1 with the meetup; merge 24 into observed acceptance. Retain 12–17 provisioning work, without making paid signup a pilot prerequisite. Add 51.1 reminders; defer waitlist and recurrence. Optional practice money bundles 21, 25.1, 38–39, 41–42, 44–46 and 48.
- **Tighten:** keep 25–26, 29–32 and 35, driven by pilot evidence. Resolve transaction enforcement and hosted-service failure before real money; Drupal-only restrictions cannot prevent direct Safe actions. Defer 21.1/22.3 assistant expansion. Bring backup, restore and export from 32/37 forward.
- **Federation:** retain 28, 33–34 and 36 as a two-site experiment: public knowledge first, then explicit authority and funds agreements. Defer 27 attestations and 37 local AI. Drop 25.2 private contributions and 40 fingerprints from launch scope; retain as separate research options.

## Risk and stopping rule

The biggest risk is turning untested workflows into permanent module-maintenance obligations. Spend two working days checking stock, then eight building the journey. Freeze scope afterward. Stop when four of five newcomers independently RSVP, discuss, vote and retrieve the recorded outcome, with no access leak. If that fails, narrow the journey; do not commission another broad study.

## Pushback

A cohesive app does not require feature parity across every slice. Ostrom’s principles require workable community practices and accountable people; software should support those practices without forcing every meetup through a governance system.
