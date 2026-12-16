# Practice-fund tour — Context

**Gathered:** 2026-11-20 (from `practice-fund-tour-ASSUMPTIONS.md`, hub `c0c597b9`)
**Status:** DRAFT for the lead's review. Nothing committed.
**Authority:** "From source" lines restate existing answers with their source. "CONFIRMED by the lead, 2026-11-20" lines are this draft's proposals. "OWNER" lines wait on `lead-handoff/OWNER-QUESTIONS-1120.md`.
**Counts:** 12 from sources · 4 proposed · 8 owner.

<domain>
## Phase Boundary

A guided walk that rehearses one whole practice payment on a test-network fund: decision, approval, payment, history. It ends once the payment has gone through. It moves no real money and replaces neither the payment build nor the decision build. P is draft words only; no mockup exists yet.
</domain>

<decisions>
## Implementation Decisions

D-nn matches the assumption item An.

### Who can do it
- **D-01 — from source:** The organizer starts as the only approver. The fund's settings supply the approval count, and another approver is optional. (T:18,33)
- **D-02 — from source:** Decision responders and fund approvers are separate authorities. Reading confers neither role. (T:8,18)
- **D-03 — CONFIRMED by the lead, 2026-11-20:** Each card shows only to someone who holds that step's actual role (P:23–34 "who" column). When the organizer lacks a role:
  - The card reads "Waiting for {role} to do this step", with a link to invite or add them.
  - The tour never grants a role and never acts on anyone's behalf.

  *Why:* separate authorities (D-02); no forged steps. *Rules:* gentle defaults; the actual rules apply (D-15).

### What a first-time person sees
- **D-04 — from source:** The first-Fund walk rehearses one whole payment and ends once it has gone through. (F:14–15)
- **D-05 — OWNER: see the batch, Q11.** The entry trigger, card order, wording, placement on phones, skip/close, and member entry.
- **D-06 — from source:** Practice dollars with practice USDC underneath. This replaces the draft's "practice units" and its no-dollar-sign instruction. (H:16; P:66)
- **D-07 — OWNER: see the batch, Q13.** The sample amount, starting balance, practice recipient, and who funds or resets it.
- **D-08 — OWNER: see the batch, Q14.** An honest path for someone practising alone.

### Empty and error states
- **D-09 — from source:** Practice stays on test networks. A practice label cannot make an uncertain or real destination safe. (H:83; P:15)
- **D-10 — from source:** Members never buy fee currency or pay network fees. A failed sponsor must not fall back to making them pay. (N:11; P:72,115)
- **D-11 — OWNER: see the batch, Q22.** Unread, empty or insufficient balance, cancelled sign-in, refusal, and recovery from an uncertain send (words are in P:100–119).
- **D-12 — CONFIRMED by the lead, 2026-11-20:** Progress is derived from the real records (the decision state and the `safe_transaction` status), not stored separately. The tour asks the records "what step is this person on?" each time it opens. There are no saved drafts, as P:121 already says. A duplicate is prevented by the payment's existing nonce lock and its link to one decision. "Check this step" re-reads status before any retry. *Why:* nothing is stored that can disagree with the money record. *Rules:* anything that could double-pay is fixed at pilot grade; no claims the site can't verify.

### Second use
- **D-13 — OWNER: see the batch, Q15.** Replay or resume, the entry after finishing, and a second practice payment.
- **D-14 — CONFIRMED by the lead, 2026-11-20:** Because the state lives in the records (D-12), a change of device or session picks up where the records are. A changed role changes which cards show. Only a fund approver may ask for a practice top-up. Nobody can "reset" a fund's history, because history is real test-network records. *Why:* one source of truth. *Rules:* pilot grade; no forged evidence.
- **D-15 — from source:** Don't shorten the house rule or forge responses. The actual rules apply, and only unanimous agreement closes a decision early. (T:10–11,46–47)
- **D-16 — from source:** Replacing decision text starts a new linked round, and earlier responses are kept. (T:13)

### How it meets other features
- **D-17 — OWNER: see the batch, Q12.** Which route the practice payment takes: approver, or automatic vote.
- **D-18 — from source:** A passed payment vote is its own decision. Automatic execution is never paired with a second manual payment. (D:24,96–99)
- **D-19 — OWNER: see the batch, Q12.** Whether the exercise requires a decision even though the allowance would allow none. Merged with D-17.
- **D-20 — from source:** Decisions and notices keep their audience and short-link boundary. The assistant has no money action. (T:8,16–17)
- **D-21 — CONFIRMED by the lead, 2026-11-20:** The tour waits for:
  - the decision-link card's `AcceptedDecisions` service (decision-link D-20) as its decision provider;
  - a confirmed payment status from the fixed Send path (`9930b9f2`) as its proof of payment;
  - the P11/P12 help pages, published alongside it.

  It is not switched on before all three land. *Why:* the tour cannot claim success because someone clicked Next (D-24). *Rule:* pilot grade.

### What it leaves out
- **D-22 — from source:** No real-fund action, network choice or acceptance of terms. (P:90–98; H:83)
- **D-23 — From the owner's ruling (11-11, register F4, F6 and F7):** practice first, then real. The final card's text: "When your group is ready, open a real fund", shown only once that step is built. This is not a conflict; it was decided on 11-11 (corrected 2026-11-20). The leads' recommendation, not a ruling: first real funds should be approver funds, told to start small. The exact wording stays on the owner's sheet, Q23.
- **D-24 — from source:** A tour cannot replace the payment or decision build, or claim success because the reader clicked Next. (F:15; P:13,40)
</decisions>

<canonical_refs>
## Canonical References
- P = `.planning/gtm/package/PRACTICE-FUND-TOUR-WORDS-1112.md`; T = `.planning/workstreams/v4/phases/25.3-group-templates/25.3-TOM-ANSWERS-1112.md`
- F = `.planning/todos/pending/2026-11-11-practice-round-then-real-fund.md`; H = `lead-handoff/LEAD-HANDOFF-1120B.md`
- N = `lead-handoff/memory/no-user-gas.md`; D = `/home/dev/orch/cards/decision-link/RESEARCH.md`
- Rulings conflicts: `lead-handoff/RULINGS-CONFLICTS-1120.md` (1)
</canonical_refs>

<deferred>
## Deferred
- A mockup of the tour cards (needed before the build; see Q11). Real-fund opening.
</deferred>
