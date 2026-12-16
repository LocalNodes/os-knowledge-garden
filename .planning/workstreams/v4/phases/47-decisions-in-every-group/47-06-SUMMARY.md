# 47-06 summary: the new-decision and respond pages (words, teal button, intro gap)

Ref: `62f51841e`. Plan: `47-06-PLAN.md` (the laptop lead's ruling after the first-decision UI review, relayed as msg_fcc4c08d7334).

## What changed
- Words: the new-decision intro, the eight rule lines, the respond intro, the last-to-agree line, the respond refusal, and the decision page's two twin sentences now say "the people who decide" / "who decides on it". Before/after table: `~/Code/localnodes/lead-handoff/decisions-every-group-build/named-changes/N10-new-decision-and-respond/README.md` (part of the one "roster" named change).
- Waiting, left as built (chief 11-26): "Now: @share of the roster responds within @days days.", "The share who must respond cannot be more than the whole roster.", "Everyone on the opening roster agreed, so it closed early."
- "Open decision" and "Save response": `#button_type` primary → the theme's teal `btn-primary`.
- Both intros are a Form API `item`: the gap before the first field went from −8px (overlap) to 24px, the theme's own field spacing. No stylesheet, so no token pair and no design-tokens gate.

## Assertions updated to the new words
- `ConsensusScreensTest.php:152` (rule line) and `:341` (last to agree).
- `DecisionRegisterTest.php:419` (`CLOSES`).
- `GroupSetupScreenTest.php:216-217` (the two rule lines).
- `tests/a11y/helpers/group-templates.ts:23` (`CLOSE_ON_AGREE`).

## Tests
- Red: "Tests: 4, Assertions: 214, Errors: 2, Failures: 2."
- Green: "OK (4 tests, 225 assertions)". php -l clean.
- Fix round `e40f51345` (Codex second pass LOW): the refusal "Only people on this group's roster can do this." → "Only the people who decide in this group can do this." (the laptop lead's t6 words); pinned by `testRefusalsSayThePeopleWhoDecide`.
- Module Kernel and Functional folders on e40f51345: see the report.

## Review
- Codex first pass: `.chief-reviews/47-06-codex-first-pass.md`, "VERDICT: PASS", no findings.
- Codex second pass: `.chief-reviews/47-06-codex-second-pass.md`, "VERDICT: FAIL — one visitor-readable “roster” refusal remains outside the waiting exceptions." (one LOW, unlikely), fixed in e40f51345.
- Gemini prompt (owed): `.chief-reviews/47-06-gemini-prompt.md`.

## Screens
No approved screen (N10). Before/after desktop 1280 and phone 390 in the N10 folder.
