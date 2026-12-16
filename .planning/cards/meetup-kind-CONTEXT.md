# Meetup kind — Context

**Gathered:** 2026-11-20 (from `meetup-kind-ASSUMPTIONS.md`, hub `c0c597b9`)
**Status:** DRAFT for the lead's review. Nothing committed.
**Authority:** "From source" lines restate existing answers with their source. "CONFIRMED by the lead, 2026-11-20" lines are this draft's proposals. "OWNER" lines wait on `lead-handoff/OWNER-QUESTIONS-1120.md`.
**Counts:** 11 from sources · 5 proposed · 8 owner.

<domain>
## Phase Boundary

A `local_meetup` community kind, delivered by invite. It sets up a public shared group and a private planning group, with gentle editable defaults for events, library labels, a welcome line and a fund label. It needs no new event, recurrence or nested-group system. The defaults wait on the owner's look at the "Local meetup" column of MEETUP-DEFAULTS.
</domain>

<decisions>
## Implementation Decisions

D-nn matches the assumption item An.

### Who can do it
- **D-01 — from source:** The organizer arrives through a kind-specific invite. The sign-up form has no kind picker. (J:9; M:49)
- **D-02 — from source:** Members of the event's group see attendee display names. Signed-out visitors see counts. Guest emails stay organizer-only. (M:31, follow-up attendee ruling)
- **D-03 — OWNER: see the batch, Q17.** Planning-group invitations, joining and delegating chapters, and guest/nonmember attendee edge cases.

### What a first-time person sees
- **D-04 — OWNER: see the batch, Q16.** The name and description, the public shared group and the private planning group.
- **D-05 — OWNER: see the batch, Q16.** The event presets and the evening outline.
- **D-06 — OWNER: see the batch, Q16.** The library labels, the welcome line and "Evening costs".
- **D-07 — from source:** One gentle default path, with fuller editable controls, is already ruled. A fixed-only setup would contradict it. (G:11–15)
- **D-08 — OWNER: see the batch, Q18.** The review screen, "Change details", cancelling, and the full editing routes (needs a mockup).

### Empty and error states
- **D-09 — from source:** Don't invent event dates, a fund or spending. The organizer chooses dates and place, and "What we paid for" starts empty. (M:19)
- **D-10 — CONFIRMED by the lead, 2026-11-20:** An unknown or uninstalled kind is refused at invite creation (the existing allowed lists). If one still reaches the site, it falls back to the existing single community-visible group (`OrganizerCommands.php:367–390`) and logs a warning. Checkout never blocks on it. *Why:* the fallback already exists, and the sign-up path should never strand an organizer. *Rules:* gentle defaults; pilot grade.
- **D-11 — OWNER: see the batch, Q22.** No events, attendees, library or fund, and failed setup with retry.
- **D-12 — CONFIRMED by the lead, 2026-11-20:** Apply presets once per item, keyed by the kind and version recorded in site state, the same way starting texts are applied today (`OrganizerCommands.php:617–693`).
  - A rerun skips anything already present and never overwrites an organizer's edit.
  - A duplicate submission is a no-op.
  - A partial run resumes from the first missing item.

  *Why:* it reuses the proven once-only pattern. *Rule:* pilot grade.

### Second use
- **D-13 — from source:** First landing joins only the eligible shared group, and never rejoins someone who left. (M:41)
- **D-14 — from source:** Monthly evenings may be separate dated events. No automatic recurrence for this pilot. (M:57)
- **D-15 — CONFIRMED by the lead, 2026-11-20:** The kind is fixed after provisioning. Defaults apply once at setup and are not pushed to existing sites later. Every value stays editable through the normal settings. There is no upgrade path for existing sites. *Why:* no real sites exist. *Rules:* CLAUDE.md (config/install, fresh install, no `hook_update_N`); pilot grade.
- **D-16 — OWNER: see the batch, Q18.** The editors after setup for event presets, welcome and library labels, and fund names.

### How it meets other features
- **D-17 — from source:** One site may be a network of like groups. No nested-group platform. (T:105–116; M:24–30)
- **D-18 — CONFIRMED by the lead, 2026-11-20:** This build is the meetup kind only. The network column stays a comparison in the doc, with no network kind file and no list entries. One small fix is in scope: correct the tour noun-map key (`neighbourhood` against `neighbourhood_association`, M:44). *Why:* build what the owner reviews first; the network can follow the same wiring. *Rules:* pilot grade; gentle defaults.
- **D-19 — OWNER: see the batch, Q19.** Network and chapter words, optional chapter joining, and tour nouns.
- **D-20 — from source:** A public group does not publish every document or attendee detail. Attendee access needs its own membership and cache checks. (M:31,41)
- **D-21 — CONFIRMED by the lead, 2026-11-20:** Extend the kind schema with optional preset keys:
  - `events` (visibility, guest sign-up),
  - `library_types` (fed to the existing `LOCALNODES_TOPIC_TYPES` path),
  - `welcome` (written into the existing draft-welcome and group-description text path, not auto-published),
  - `fund_label` (stored for a naming field added to `group_treasury`, our module),
  - `tour_noun`.

  The keys go in module `config/install` with their schema, and the sign-up side carries only the kind name. *Why:* M:38–45 shows the current schema can't express these, and each key has an existing consumer. *Rule:* CLAUDE.md (config in config/install).

### What it leaves out
- **D-22 — from source:** A fund label creates no fund or payment authority. Funds confirm approvers separately and never pool chapter balances automatically. (M:19,29–30,45)
- **D-23 — from source:** The optional slogan and any kind chooser are separate cards. The invite supplies the kind. (J:9; S:158,228)
- **D-24 — from source:** Use invented examples, with no invented expense history and no automatic monthly series. Pricing and launch promises are outside this card. (J:24–39; M:19,57)
</decisions>

<canonical_refs>
## Canonical References
- M = `lead-handoff/MEETUP-DEFAULTS-1120.md`; J = `/home/dev/orch/cards/MEETUP-KIND.md`
- G = `lead-handoff/memory/gentle-defaults-power-user-option.md`; T = `.planning/workstreams/v4/phases/25.3-group-templates/25.3-TOM-ANSWERS-1112.md`
- S = `/home/dev/orch/cards/card-b/slogan-mockup.html`
</canonical_refs>

<deferred>
## Deferred
- The network-with-chapters kind (D-18). Automatic monthly series. A combined chapter fund report.
</deferred>
