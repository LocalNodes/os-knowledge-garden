# Decision link screens — Context

**Gathered:** 2026-11-20 (from `decision-link-ASSUMPTIONS.md`, hub `c0c597b9`)
**Status:** DRAFT for the lead's review. Nothing committed.
**Authority:** "From source" lines restate existing answers with their source. "CONFIRMED by the lead, 2026-11-20" lines are this draft's proposals. "OWNER" lines wait on `lead-handoff/OWNER-QUESTIONS-1120.md`.
**Counts:** 14 from sources · 3 proposed · 7 owner.

<domain>
## Phase Boundary

Each payment from a group fund links to an agreed decision, except small payments under the group's limit, which need a written reason. A passed payment vote counts as its own decision. The decision record never sends or authorises money; the approvers' approval in the Fund is the separate money step. The look is the approved house canvas v5 plus the new parts in `decision-link-mockup.html`.
</domain>

<decisions>
## Implementation Decisions

D-nn matches the assumption item An.

### Who can do it
- **D-01 — from source:** The fund's actual signers approve. The organizer starts alone. A second approver is encouraged, not required. (T:18,33)
- **D-02 — CONFIRMED by the lead, 2026-11-20:**
  - Any group member may record a decision. It waits as "Waiting for an organizer to confirm".
  - A group manager confirms it or marks it "Not agreed". An organizer may record and confirm in one step with the "I confirm" box.
  - Any member may propose a payment; only approvers approve.
  - A house's consensus round, once built, is accepted with no organizer step.

  The honest limit is stated in "How this works": one organizer can write, confirm and pay alone. *Why:* R:61–64's recommendation, matching the mockup's "Waiting to confirm" panel. *Rules:* gentle defaults; plain words.
- **D-03 — from source:** Reading follows each item's audience, group-only at first. Site staff get no private-group shortcut. (T:8–9)

### What a first-time person sees
- **D-04 — from source:** A meeting record names the deciding body, method, minutes and human confirmer, and fabricates no online responses. (T:14; C:503–534)
- **D-05 — from source:** The canvas already covers the decisions register, the decision-to-Fund link, the required agreed-decision choice and the Fund's "Carries out" line. (C:241–324,735)
- **D-06 — from source:** The amended allowance is at most $50 a payment and $200 per 30 days, with a reason required. Zero means every payment needs a decision, and changing the limits takes a decision. (R:12, owner ruling confirmed 11-20 by the coordinator)
  - *Register gap:* row F10 in `RULINGS-REGISTER.md` (05:14 copy) still says "left open". Update it from R:12.
- **D-07 — OWNER: see the batch, Q6.** The new fields and states as drawn in the mockup.
- **D-08 — from source:** A small payment shows it is the exception. A passed payment vote shows that it is its own decision. (R:12,24)

### Empty and error states
- **D-09 — from source:** The register's empty, loading and access-denied examples exist. Loading must not imply a result. (C:569–619)
- **D-10 — OWNER: see the batch, Q22.** No eligible decision is partly drawn ("No agreed decision to pay from yet"). Still needed: no provider, allowance used up, a link the reader can't open, and recovery after a failed save.
- **D-11 — OWNER: see the batch, Q7.** Whether an amount is mandatory, and how binding a named recipient is.
- **D-12 — CONFIRMED by the lead, 2026-11-20:** Follow R:82–92 as written:
  - The server checks at validate, at submit (under the existing nonce lock) and before Send.
  - One uniform refusal message.
  - The payment stores the decision ID and revision, locked once anyone approves.
  - A stale revision is refused.
  - Older test rows read "Made before decisions were linked".
  - A retry reuses the same payment row, so no duplicate is made.

  *Why:* this is already specified and keeps hidden decisions hidden. *Rules:* privacy first; anything that could double-pay is fixed at pilot grade.

### Second use
- **D-13 — from source:** Changed decision text needs a new linked round, and the old history is kept. (T:13)
- **D-14 — OWNER: see the batch, Q8.** Spending rules: partial and pending payments, cancellations, and how the period is counted.
- **D-15 — OWNER: see the batch, Q9.** When a changed limit takes effect, and what happens to payments already in progress.
- **D-16 — OWNER: see the batch, Q6.** The prefilled remaining amount, the paid and remaining sums, and several payments on one decision (drawn in the "Agreed decision" panel).

### How it meets other features
- **D-17 — from source:** A voted payment never also creates a manual payment; its passed vote supplies the decision. (R:94–100)
- **D-18 — OWNER: see the batch, Q10.** Whether the allowance survives the voting-active refusal.
- **D-19 — from source:** Public fund views cannot expose private decision titles or text. Each item's reading boundary still applies. (T:8–9; R:126–128)
- **D-20 — CONFIRMED by the lead, 2026-11-20, ON CONDITION: before it lands, a test proves a non-member site manager cannot read a decision in a members-only or secret group; otherwise the node waits for the role narrowing (no privacy regression):** R:68's option (a). The `decision` node is the one decision record now, behind a small `AcceptedDecisions` service (R:73). The planned `MeetingReport` is replaced by it, not duplicated.
  - *Privacy caveat:* a node is weaker than D-13 of 25.3 against site staff who hold node bypass. This choice therefore depends on the role-narrowing job having landed (no pilot person holds bypass), and that dependency is written into the build card.

  *Why:* it is the quickest route to Gate A row 7a, and a meetup has no roster. *Rules:* pilot grade; privacy first (the dependency is recorded, not ignored).

### What it leaves out
- **D-21 — from source:** Notices are short links. Decisions stay outside the assistant and search. (T:16; C:66; X:65)
- **D-22 — from source:** Linking on the site cannot claim to stop approvers paying elsewhere. Audited on-chain protection is separate. (R:23,162)
- **D-23 — from source:** The allowance is not the later member-blockable payment experiment. Real-money launch and full house consensus are separate. (T:178; R:13,16,23)
- **D-24 — from source:** Use practice dollars, actual approval counts and plain labels. Technical facts stay behind a closed disclosure. (H:13–16; T:18)
- **CONFIRMED by the lead, 2026-11-20 (carried from R:158):** the record is only a precondition that the server checks, which keeps the intent of 25.3 D-20 (no consensus record reaches the payment pipeline).
</decisions>

<canonical_refs>
## Canonical References
- T = `.planning/workstreams/v4/phases/25.3-group-templates/25.3-TOM-ANSWERS-1112.md`; C = `25.3-CANVAS.html`; X = `25.3-CONTEXT.md`
- R = `/home/dev/orch/cards/decision-link/RESEARCH.md`; mockup `/home/dev/orch/cards/decision-link/decision-link-mockup.html`
- H = `lead-handoff/LEAD-HANDOFF-1120B.md`
</canonical_refs>

<deferred>
## Deferred
- The SG `kind = decision` proposal as a second decision source (R:100). The on-chain guard (launch gate).
</deferred>
