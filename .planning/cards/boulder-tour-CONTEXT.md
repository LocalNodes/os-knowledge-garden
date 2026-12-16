# Boulder first-landing tour — Context

**Gathered:** 2026-11-20 (from `boulder-tour-ASSUMPTIONS.md`, hub `c0c597b9`)
**Status:** DRAFT for the lead's review. Nothing committed.
**Authority:** "From source" lines restate existing answers with their source. "CONFIRMED by the lead, 2026-11-20" lines are this draft's proposals. "OWNER" lines wait on `lead-handoff/OWNER-QUESTIONS-1120.md`.
**Counts:** 15 from sources · 4 proposed · 3 owner.

<domain>
## Phase Boundary

Bring the Lantern Row first landing and five-tip tour (`2b955261`) to the `boulder_demo` install, so that a fresh member of the Boulder demo lands once in one common group and is offered the tour. The scope is Boulder only. It adds no meetup kind, practice progression or sign-in provider.

Rulings conflict 5 (Boulder retires, 11-12, against Boulder kept with web3 on, 11-20) is settled by the later word: option B, Boulder stays as the linked demo (`demo-mockup.html` panel 1).
</domain>

<decisions>
## Implementation Decisions

D-nn matches the assumption item An.

### Who can do it
- **D-01 — from source:** A fresh signed-in active account needs current Join-route access and a group it can join directly. No private invitation bypass. (P/src/FirstLanding.php:207–235)
- **D-02 — OWNER: see the batch, Q1.** Which group is the common front door, and the noun the tour uses for it.
- **D-03 — from source:** Seeded existing members can receive the once-only landing without a duplicate membership. Signed-out readers do not get the member tour. (R:94–100)

### What a first-time person sees
- **D-04 — from source:** Reuse the five tips (shared group, events, library, cited assistant, other groups) with the actual group names. (W:9,17–21; tour.tour.localnodes_group.yml:19–57)
- **D-05 — from source:** An existing destination wins, then invitations, then the first group landing. Never pull an invitee away from accepting. (W:11; InviteLanding.php:96–122)
- **D-06 — from source:** No post, RSVP, assistant question or other-group join is needed to finish. Close, Next and Back stay available. (W:57,62)
- **D-07 — OWNER: see the batch, Q2.** Boulder-specific welcome or tip wording, versus the shipped words with names swapped in.

### Empty and error states
- **D-08 — from source:** The loader refuses absent or multiple markers, an unknown template, a missing group, private visibility, or a join method that is not direct, and never overwrites existing state. (R:96; K:24–30)
- **D-09 — from source:** A failed join or landing must not block sign-in. The landing checks actual membership and viewing access again. (FirstLanding.php:120–139,182–204)
- **D-10 — OWNER: see the batch, Q22.** Gentle fallbacks for an empty stream, events or library, an unavailable assistant, and a missing tip target.
- **D-11 — CONFIRMED by the lead, 2026-11-20:** No repair path. If the template state is stale or its group is deleted, the landing and tour skip quietly; a fresh install is the fix. A member who signed in before the marker existed gets no landing, which is acceptable on a throwaway demo. *Why:* demos are throwaway and rebuilt fresh. *Rule:* pilot grade before launch grade; CLAUDE.md (fresh install, no migration).

### Second use
- **D-12 — from source:** No automatic landing or tour on a second sign-in. Someone who left is never rejoined automatically. (W:11,71; FirstLanding.php:96–118,182–189)
- **D-13 — from source:** Help's replay opens the tour without repeating joins. Closing early does not undo membership. (W:55–57)
- **D-14 — from source:** "Once" means one automatic landing chance, not a saved finished-tour record. Refreshing a tour URL can replay it. (R:94)
- **D-15 — CONFIRMED by the lead, 2026-11-20:** Fresh install only. No backfill for an existing database. Test cleanup deletes the template state (READ's `PackTestTrait::removePack()` patch); the pack's uninstall hook leaves it. *Why:* no real sites exist, and READ:73–90 gives this exact cleanup. *Rule:* CLAUDE.md (no `hook_update_N`, deploy fresh); pilot grade.

### How it meets other features
- **D-16 — from source:** Joining the common group grants no private-group reading and no fund authority. Other groups keep their own joining rules. (W:43,71)
- **D-17 — CONFIRMED by the lead, 2026-11-20:** Move the guarded record helper into `localnodes_platform` and call it from `BoulderGroup` after `parent::createContent()`, as `PackGroup` does. Add a small neutral community-template config (for example `boulder`). *Why:* the helper must survive removal of the loader; this is READ:15's recommendation. *Rule:* our code, smallest change that survives fresh install.
- **D-18 — from source:** Use the Boulder content's public welcome group and keep the private examples. Do not quietly publish old community-visible records. (B:9–17,30–33)
- **D-19 — CONFIRMED by the lead, 2026-11-20:** Done means one browser check on a fresh install at 390 px and desktop: a fresh member sees all five tips render, Close and Escape work, focus moves and is announced, the Groups link works, and a second password sign-in shows no repeat. It also covers one empty stream/library/event case and a long group name. The remaining pack functional classes must run to a summary. No live assistant calls. *Why:* this is READ:19–27's recommended closure, and saved pack runs left gaps. *Rule:* pilot grade; a check proves what it claims.

### What it leaves out
- **D-20 — from source:** The tour promises no fund or vote workflow, complete privacy, or a guaranteed answer or action from the assistant. (W:66–72)
- **D-21 — from source:** No meetup kind, practice progression or new sign-in provider here; those are separate cards. (W:59–72; R:15)
- **D-22 — from source:** Tour and replay stay on the one common group. House-level or any-group replay is outside this card. (W:9,55–57; G:31,128)
</decisions>

<canonical_refs>
## Canonical References
- W = `.planning/gtm/package/FIRST-LANDING-TOUR-WORDS-1112.md`; P/ = `html/modules/custom/localnodes_platform/`
- R = `/home/dev/orch/cards/first-landing-tour/READ.md`; B = `/home/dev/orch/cards/BOULDER-CONTENT.md`
- G = `lead-handoff/COOP-DEMO-GAP-1120.md`; K = `localnodes_demo_packs/src/PackCommunityGroup.php` at `2b955261`
- Demo look: `/home/dev/orch/cards/demo-mockup/demo-mockup.html` panel 2; rulings conflicts: `lead-handoff/RULINGS-CONFLICTS-1120.md` (5)
</canonical_refs>

<deferred>
## Deferred
- Repair or backfill for existing databases (D-11, D-15), until a real site exists.
</deferred>
