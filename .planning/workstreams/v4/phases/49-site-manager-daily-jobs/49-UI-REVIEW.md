---
phase: "49"
status: advisory
overall_score: "16/24"
audited: "2026-11-28"
mode: code-only (no pictures taken or read by the auditor)
---

# Phase 49 — UI Review

> Saved from the UI auditor's returned report (it wrote no file). Advisory only: this review is no gate of this work. The auditor read code; it did not look at the walk's pictures (approved beside built, 16 pairs, in the walk's folder named in the hand-over).

**Overall: 16/24**

| Pillar | Score | Key finding |
|---|---|---|
| Copywriting | 3/4 | Contract strings are present; the close action and a few fallback words are not in the contract |
| Visuals | 2/4 | The phone layout is a table, not the drawn cards; link and message look differ from the canvas |
| Color | 2/4 | No hex or inline colors, but the drawn link and success colors are not applied |
| Typography | 3/4 | Inherited from the theme; no new sizes or weights in the code |
| Spacing | 3/4 | The contract's 4/8/16/24 values are not applied in code; inherited from the theme |
| Experience Design | 3/4 | States are covered; the phone table is the weak point; a dead branch remains |

## Top findings

1. **Phone layout differs from the contract (Visuals).** The organizers' Reports page at 390 px is the theme's table, where 49-UI-SPEC.md draws one card per report (`GroupReportsController::ON_A_PHONE` is `'table'`). Decided already: the stock table at both widths. 49-UI-SPEC.md does not record that decision.
2. **Drawn colors are not applied (Color, Visuals).** "View", "Remove", "Close report" show in the theme's bold dark link style, and the message after Remove or Close is the theme's stock message box. Taken already as closest stock parts (no style rule of ours). 49-UI-SPEC.md does not record it.
3. **Close report is a link (GET) with a token, where 49-UI-SPEC.md line 156 says "a POST with its token" (Experience Design).** Route `/group/{group}/reports/{flagging}/close` with `_csrf_token` (`localnodes_moderation.routing.yml` lines 18-23); the token is checked and `OrganizerReportsTest` covers it. Open Social's own close address is the same kind.

## Other points

- The phone-only card branch in `GroupReportsController.php` (lines 118-152) never runs while `ON_A_PHONE` is `'table'`, and the classes `localnodes-phone-only` and `hidden-for-phone-only` are defined nowhere.
- The fallback word "someone" for an unknown author (controller line 177) and the "Status message" heading (line 106) are not in the contract's word list.
- `group-tabs.js` `watchSize()` adds a fonts listener and a window load listener and never removes them; added once per strip.
- Spacing, sizes and the color split cannot be settled from code; the walk's pictures do that.
