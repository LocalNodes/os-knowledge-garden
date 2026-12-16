# Phase 50: the decisions pages match what was approved

**Status:** plans only. **No build starts before the owner has looked at the redrawn canvas** (the laptop lead, 11-26, through the chief). Each plan's first line says so.

## The source

The one source for these screens is the redrawn house-decisions canvas in this folder: `house-decisions-canvas-1126/` (index.html, 52 pictures, NOTES.md). It is the owner's approved house canvas of 11-12 (D13) with the rulings since then applied and marked:
- the 11-24 rows R-01 to R-12;
- D20, D25, D26 (One Door), D32 (Decisions in every group);
- the laptop lead's words of 11-26.

Rule of 11-26 02:41 (RULES-FOR-LANES): plans and tests are written from the canvas FILE, never from a restatement.
- **The words a test pins** are in `50-CANVAS-WORDS.json`. That file is generated from the canvas (`tools/canvas-words.cjs`). For each screen it lists:
  - `pin`: words approved 11-12 or changed by a ruling. Tests assert these;
  - `held`: drafts. Not asserted until the owner answers;
  - `removed`: words a test asserts are absent.
- **An answer changes a line, not a plan.** When the owner answers a draft, the canvas line is changed from `D(...)` to `C(...)` in index.html, and the JSON is regenerated. The tests pick the word up with no change to any plan.
- **The clean page:** `index.html?shot=<id>&frame=<desktop|phone>&marks=0` is the page as a visitor reads it, with no marks and nothing struck. The walk compares against this.

Other approved screens these pages meet:
- **Decisions in every group** (D32): screens 2 and 3, the empty Decisions page. Phase 47 builds them.
- **One Door** (D26): screen 1 (the payment line on the list), screens 2 and 3 ("This decision pays someone"), screen 11 (the payment box on an open decision), screens 12 to 17c (the payment states). Phases 44 and 44.1 build them. This phase leaves room for them and builds none of them.

## The laptop lead's working answers (11-26, the owner may change any)

They are recorded in the canvas NOTES.md under each question:
1. "Record" (the verb) stays.
2. The drafts stand as drawn, as drafts.
3. Propose a decision keeps the fuller rule.
4. One kind question: "Money decision" goes as a kind; a decision that pays someone gets the money rule by itself.
5. "This records a decision…" comes off the list, the Propose form and the result's Fund sentence, and stays on decisions that pay nobody.
6. **Members may read the list of the people who decide; only organizers change it.** This is an access change with its own test (50-07).
7. The decision's title, with the state under it, on screens 5 and 14.
8. Role words "Organizer" / "House member" on the list for a House group, "Organizer" / "Member" otherwise.
9. "Your group's rules" is kept, read-only, with one button.
10. Voting design is not drawn.
11. Canvas-only links are not on pages.
12. The who-can-read sentences stay drafts.

## What is already in flight (this phase plans what is LEFT after it)

- **Hub branch `first-decision-on-an-existing-group`:**
  - the group frame on `/group/*/decisions*` (`GroupPageBlocksOverride`), the title and the tab;
  - the empty-state words and "Propose a decision" (the action link);
  - who decides, while nobody does.
- **Phase 47 (plans on main):**
  - 47-01: join rule;
  - 47-02: the first screens, the first list, the "Decision rules" link with the `?type=rule_change` preset, t6 (the list page's words, ruled), t7 (the decision pages' "roster" words, drafted);
  - 47-03: the creation form, and the set-up page retired to a redirect;
  - 47-04: demo decisions;
  - 47-05: the walk for those pages.
- **Phase 44 (plans on `p44-payment-decision-link`):**
  - 44-06: "Propose a payment" leaves;
  - 44-07: the decision page shows its payment, and the list gets a state line (t3);
  - 44-09: small expenses on the new-decision form.

  Phase 44.1-02 builds One Door's "pays someone" part.
- **Phase 43 (built on `p43-proposals-feed`, not on main):** a card record per proposal with its own page and the discussion as comments (43-CONTEXT D-04, D-21). The source page gets a "Discussion (N)" link.

## Binding rules used

- CLAUDE.md: config only in `config/install`; no `hook_update_N` for config; no entrypoint config line. Contrib changes only by patch.
- The canvas rule: each page names its screen; a built screenshot goes beside that screen, desktop and phone; every difference is fixed or NAMED.
- The rating paragraph (`chief/review-note.md`) goes into every review brief, word for word.
- No chain or wallet words for visitors (W1).
- Privacy: a group's name or members never reach someone the group does not let in (G1, D25, D29).

## Two findings from the audit, placed

- **The organizer is refused "Withdraw or replace" on a member's decision.** This is as drawn: canvas screen 16 says "Only the proposer or facilitator can replace or withdraw an open decision." It is not a fault, and no task covers it.
- **The leave page in a general group says "this house" three times and has no title.** This is a todo (R-01). The leave screens are out of this canvas (R-09), and the page is the leaver lane's (`localnodes_platform`). Todo text is in 50-QUESTIONS.md.
