# Co-op demo queue, items 1–2 — Context

**Gathered:** 2026-11-20 (from `coop-demo-queue-ASSUMPTIONS.md`, hub `c0c597b9`)
**Status:** DRAFT for the lead's review. Nothing committed.
**Authority:** "From source" lines restate existing answers with their source. "CONFIRMED by the lead, 2026-11-20" lines are this draft's proposals. "OWNER" lines wait on `lead-handoff/OWNER-QUESTIONS-1120.md`.
**Counts:** 16 from sources · 4 proposed · 4 owner.

<domain>
## Phase Boundary

Build-queue items 1–2 of COOP-DEMO-GAP (G:114–115):
1. Verify main's Lantern Row pack and the self-entry path.
2. Finish and merge retained-author reading (`feat/departed-author-reading`, `21ce41cc`) with the review's MEDIUM and three requested LOWs.

Rulings conflict 4: the owner's ruling (a leaver keeps reading what they wrote, G4, 11-12) stands. Main's `HousePrivateContentAccessTest.php:231–244` is a test, not a ruling, and this card brings it into line.
</domain>

<decisions>
## Implementation Decisions

D-nn matches the assumption item An.

### Who can do it
- **D-01 — from source:** The fresh reader is an ordinary member, not staff. Common-room membership joins neither house. (G:33,114)
- **D-02 — from source:** A departed author keeps reading the pages they wrote and their published replies, including later replies. Pages they only commented on stay closed. (T:48–57; C:740,764)
- **D-03 — from source:** Only an organizer's explicit safety choice closes retained reading. Leaving voluntarily has no safety checkbox. (T:57; C:739,749–750)
- **D-04 — CONFIRMED by the lead, 2026-11-20:** Each departure is one record, and the latest one wins:
  - Rejoining clears retained reading, and full membership applies.
  - Leaving again writes a new departure date.
  - A second removal of a person already gone is a no-op.
  - Timestamps are stored as UTC and shown in site time.
  - Reading closed for safety stays closed unless an organizer deliberately re-adds the person.

  *Why:* one plain state per person, and a safety closure is never undone by accident. *Rules:* privacy first; pilot grade.

### What a first-time person sees
- **D-05 — from source:** Use main's fictional Lantern Row common room, its two houses and the repairs group. Keep Rowan's private records. (G:27–33,114)
- **D-06 — OWNER: see the batch, Q20.** Unaided entry from visitor to sign-in to joining Willow House.
- **D-07 — from source:** Before leaving or removal, explain what reading is kept and what actions are lost. Safety is off by default, with an explicit warning. (C:737–760)
- **D-08 — from source:** Current members see who still reads and the actual departure date, plus a suggestion to start a new private page. (C:772–775)

### Empty and error states
- **D-09 — from source:** A safety refusal reveals no private title or text. Ordinary wider audiences are separate from retained house-only access. (C:777–785)
- **D-10 — OWNER: see the batch, Q22.** States for no authored pages, removed or deleted pages, a failed departure or closure, and an empty library.
- **D-11 — from source:** Fix bulk-removal safety and the wrong "You left" attribution. Blocked accounts must not read, and eligible pages must predate the departure. (G:57–61)
- **D-12 — CONFIRMED by the lead, 2026-11-20:** All removal entry points (single remove, bulk remove, admin delete) go through one departure service. It writes the departure record and the optional safety closure in one transaction. On failure nothing is saved, the person stays a member, and the organizer sees "Not removed. Try again." A retry is safe because the service is idempotent. *Why:* this closes G:58's MEDIUM at its root. *Rules:* privacy first (fix in product); pilot grade.

### Second use
- **D-13 — from source:** Later published replies stay readable. Edit, delete, comment, react, enrol and notices are not restored. (G:43; C:764–770)
- **D-14 — OWNER: see the batch, Q21.** An after-the-fact "close reading" action, which needs a small mockup.
- **D-15 — from source:** A confirmed safety closure removes the former-reader banner. No success message may claim a closure that is not confirmed. (C:774; L:49,59)
- **D-16 — CONFIRMED by the lead, 2026-11-20:** Retained reading covers published pages (`group_node:page` and topic) the person wrote in that group before leaving, and published replies on them. It leaves out:
  - files outside those pages,
  - events,
  - unpublished replies (unpublished items stay closed),
  - historical departures before this lands (no backfill).

  The test matrix is one row per kind: page, reply, unpublished reply, file, and page created after departure, each allowed or denied. The multi-house banner gap stays deferred. *Why:* this bounds G:60–62 with the owner's reading that the content is the departing person's own intellectual property. *Rules:* pilot grade; CLAUDE.md (no migration).

### How it meets other features
- **D-17 — from source:** Keep main's newer notice mail and apply the requested cache/memoisation LOW. The two-house notice LOW is explicitly deferred. (G:43,59,62,115)
- **D-18 — from source:** The citation bar: zero unsupported, leaked or misattributed claims; at most 20% loose wording; honest no-source hedging passes; lr-01 stays unclosed. (Q:224–234; G:65)
- **D-19 — CONFIRMED by the lead, 2026-11-20:** Evidence uses the current `origin/main` demo image on a fresh DDEV install with `lanternrow` loaded, the AI service already set up on test sites (Gemini, key added by the owner), and one fresh scored run of the answer bank, recorded with its failures. Without the key, the run is marked "not run" and the card stays open. Item 2 is done when the departure tests and the matrix in D-16 pass. No claim that the site is ready to invite. *Why:* G:44,65,75. *Rules:* a check proves what it claims; pilot grade.
- **D-20 — from source:** Retained reading is not membership, voting or signing authority, export rights or a public privacy promise. (L:9,97)

### What it leaves out
- **D-21 — from source:** No Juniper replacement, optional recipe dependency or generic practice-seed merge. (G:114,121)
- **D-22 — from source:** Fund integration, consensus runtime, the practice tour and the remaining service, legal and commercial acceptance are later queue work. (G:116–119)
- **D-23 — OWNER: see the batch, Q24.** Any newly published wording on ownership, retention or departure.
- **D-24 — from source:** These items do not authorise inviting a real co-op, revising the price, real money or new credentials. (G:75,119,131)
</decisions>

<canonical_refs>
## Canonical References
- G = `lead-handoff/COOP-DEMO-GAP-1120.md`; T = `.planning/workstreams/v4/phases/25.3-group-templates/25.3-TOM-ANSWERS-1112.md`; C = `25.3-CANVAS.html`
- L = `.planning/gtm/package/LEAVER-WORDS-1112.md`; Q = `.planning/workstreams/v4/phases/23-self-serve-onboarding/23-RULINGS-1108.md`
- Rulings conflicts: `lead-handoff/RULINGS-CONFLICTS-1120.md` (4)
</canonical_refs>

<deferred>
## Deferred
- The multi-house banner LOW (G:62). Backfilling historical departures (D-16).
</deferred>
