---
phase: 23-self-serve-onboarding
plan: 01
subsystem: design
tags: [ui-spec, canvas, review, tom-sitting-a]

requires:
  - phase: 22-document-importer-cited-group-answers
    provides: 22-UI-SPEC.md (DES-01), cited by part name
  - phase: 22.1-localnodes-brand-design-system
    provides: palette B and the 22.1-07 mail template
provides:
  - 23-UI-SPEC.md, status approved (2026-11-08), with Tom's T-1 to T-5 and TA-2 applied and the T-3 copy signed off by the orchestrator
  - 23-CANVAS.html, the full-state build reference
  - the TA-1, TA-2 and TA-3 answers in 23-TOM-ASKS.md
affects: [23-05, 23-13, 23-14, 23-19, 23-20, 23-26, 23-28, 23-31, 23-32, 23-33, 23-34]

actuals:
  tasks: 3
  commits: 6

key-files:
  created:
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-UI-SPEC.md
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-CANVAS.html
  modified:
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-TOM-ASKS.md

key-decisions:
  - "Tom reviewed a nine-board Design canvas (orchestrator's call: not the 60-frame HTML). Answer: approved with changes."
  - "T-3 (charge after the site is live) replaced the refund screens and mails with one 'stopped, not charged' state and two card mails; the copy was signed off by the orchestrator (ruling C)"
  - "The sign-up form now shows the price itself (pane addition), because a setup-mode Stripe Checkout page shows none"
---

# Phase 23 Plan 01: UI delta, canvas and Tom's review

**The Phase 23 design contract is approved. Every UI plan builds from `23-UI-SPEC.md`; where the canvas and the spec differ, the spec wins.**

## Tasks
1. **Invite entry end to end** (d20ae66): the first screen in the UI delta and canvas.
2. **Every other screen and state** (be3cd32): sign-up, progress, failure, welcome, guide, terms, report, takedown and the mails.
3. **Tom's review (sitting A):** TA-1 was answered approved with changes on 2026-11-08 (`23-RULINGS-1108.md`).
   - TA-2: Tom rewrote the privacy text.
   - TA-3: the OpenRouter module was approved.
   - Changes applied to the UI-SPEC in this plan's closing commit:
     - **T-1:** `hello@localnodes.xyz` for Get help and as reply-to.
     - **T-3:** the new button and step copy; Board 6 became "Stopped, not charged"; the stop, update-card and confirm-card mails.
     - **T-4:** three guide sections, two of them shown only with `localnodes_web3` on.
     - **T-5:** "Open source" in the web footers, none in mail footers; the mail footer sits under the card, as in the 22.1-07 template.
     - **TA-2:** the exact privacy text.

## Deviations
- **Review artifact:** Tom reviewed a curated nine-board Design canvas, not `23-CANVAS.html`, by orchestrator ruling. The canvas artifact can no longer be updated from this session: it was deleted, or write access was lost when the account changed. So the Board 9 footer fix is recorded only in the UI-SPEC "Footers" section. The UI-SPEC is the build contract.
- **Price line (pane addition):** a setup-mode Checkout page shows no price, so the sign-up form shows "‹price› a ‹interval›", read from the Stripe price. It goes into 23-31 and 23-19.
- **Coupon-accepted line reworded:** "You'll see the discount at checkout" is no longer true, so it now reads "Code applied. It's used when we start your subscription, once your site is live."

## Next
23-05, 23-13 and 23-28 build from this. T-3 is built in the new plans 23-31 and 23-32, and T-2 in 23-33 and 23-34.
