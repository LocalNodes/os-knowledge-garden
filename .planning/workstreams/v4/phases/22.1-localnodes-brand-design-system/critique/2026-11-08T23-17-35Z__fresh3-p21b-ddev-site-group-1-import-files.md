---
target: "S2 upload files, steward, http://fresh3-p21b.ddev.site:33000/group/1/import/files"
total_score: 29
max_score: 40
na_heuristics: 
p0_count: 0
p1_count: 0
target_identity: "url:http://fresh3-p21b.ddev.site:33000/group/1/import/files"
timestamp: 2026-11-08T23-17-35Z
slug: fresh3-p21b-ddev-site-group-1-import-files
---
DEGRADED: single-context (the executor has no sub-agent tool, so A and B ran in one context. On this S2 run the screenshots and computed styles were read first and the detector ran before the review was written down; its one finding, a false positive, shaped none of the priority issues. From Task 3 on, the design review is written down before `detect` runs)

Context loading did not run (`impeccable context` found no PRODUCT.md or DESIGN.md under `.planning/brand/`); PRODUCT.md and DESIGN.md were read directly from `.planning/brand/` for this critique. Persona: steward (a11y-steward, group "A11y Garden"). Screen: S2 upload files, empty, error and filled states, 1280 and 390 wide. Site: http://fresh3-p21b.ddev.site:33000.

## Design Health Score

| # | Heuristic | Score | Key Issue |
|---|-----------|-------|-----------|
| 1 | Visibility of System Status | 3 | Chosen count and per-file status show before submit |
| 2 | Match System / Real World | 3 | Plain words; "Licence" and "Credit" fit the audience |
| 3 | User Control and Freedom | 3 | Remove button per file, "Back to import options" |
| 4 | Consistency and Standards | 2 | Native file button, h1 off the type scale, 35px button against the 44px rule |
| 5 | Error Prevention | 3 | Rights box, "Can't import" shown per file before submit |
| 6 | Recognition Rather Than Recall | 3 | Help text under every field |
| 7 | Flexibility and Efficiency | 3 | Drop zone, keyboard path |
| 8 | Aesthetic and Minimalist Design | 3 | Quiet; the left third of the page is empty |
| 9 | Error Recovery | 3 | Error summary takes focus and says what to do |
| 10 | Help and Documentation | 3 | Field help, no longer guide |
| **Total** | | **29/40** | Good |

## Design Specificity Verdict

LLM assessment: the screen reads as a calm Open Social form in the approved palette: canvas `#f3f3f3`, white controls, one blue primary button, Montserrat. The brand shows in the colour roles (focus ring, selected radio, error summary) and the footer. It is not yet authored for this task: the one control that matters, choosing files, is a browser default.

Deterministic scan: `impeccable detect --cdp 9222 --target import/files --json`, 1 finding: `overused-font`, "Primary font: montserrat (100% of text)", severity warning. False positive for this project: Montserrat is Tom's approved typeface (BRAND.md section 6, 2026-11-06). Not a P-tier issue; not fixed (D-13).

## Priority Issues

- [P2] Page title is weaker than the section heading under it. h1 "Upload Files" is 20px at 500 (socialbase `h4 section-title`); the h2 "Choose your files" is 20px at 600. BRAND.md section 6: one 28px/600 h1 per screen. Fix: a token-sized h1 rule in ln-overrides.css. Suggested command: /impeccable typeset.
- [P2] The file picker is a browser default. The grey "Choose Files" button sits in a bordered box with a system font look and Title Case, next to a 600-weight "Choose files" label. Fix: style the `::file-selector-button` from tokens. Suggested command: /impeccable polish.
- [P2] "Import files" is 35px tall at 14px/400. BRAND.md section 7 and 22-UI-SPEC: every control at least 44px. WCAG 2.5.8 (24px) passes. Fix: min-height from the token scale. Suggested command: /impeccable adapt.
- [P2] "Back to import options" has no underline or colour, so it reads as body text beside the button. Fix: link colour and underline. Suggested command: /impeccable clarify.
- [P2] Filled state: for a file that can't be imported, the remove button wraps below the explanation onto its own row. Fix: keep the row's grid. Suggested command: /impeccable layout.
- [P3] At 1280 wide the form sits in the right two thirds under a left-aligned title, leaving the left third blank (socialbase layout).

## What's Working

- The error state: a red-bordered summary takes focus, names each problem as a link, and the field repeats it ("Choose at least one file to import.").
- The filled state says "2 files chosen. 1 can be imported." and marks the spreadsheet "Can't import" with an icon and a word, then says what to do.
- Colour roles follow the brand: primary `#176c93` button, focus ring, selected radio in the primary, help text `#555555`.

## Persona Red Flags

**Jordan (first-timer organizer):** the grey default "Choose Files" button does not look like the primary action of a branded page; the 35px "Import files" is small on a phone. Both still work.
**Casey (mobile, one thumb):** at 390 wide the form reflows to one column with no horizontal scroll; the 35px button and the 44px remove buttons are the only small targets.

## Minor Observations

- "Type of page" lists Blog, Content, Dialog, News, Reference with Reference preselected; "Dialog" may confuse a first-time organizer. Copy is Tom's; recorded, not changed.
- The footer band is `#0f4f6d` full width, a large dark area on a page the brand calls light.

## Questions to Consider

- What would the first-time steward see if the drop zone were the one obvious, branded target on the page?
