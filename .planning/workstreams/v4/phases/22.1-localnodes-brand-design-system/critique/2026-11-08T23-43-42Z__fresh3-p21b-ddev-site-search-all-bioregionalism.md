---
target: "S8 AI overview on the search page (first pass), member, http://fresh3-p21b.ddev.site:33000/search/all/bioregionalism"
total_score: 30
max_score: 40
na_heuristics: 
p0_count: 0
p1_count: 0
target_identity: "url:http://fresh3-p21b.ddev.site:33000/search/all/bioregionalism"
timestamp: 2026-11-08T23-43-42Z
slug: fresh3-p21b-ddev-site-search-all-bioregionalism
---
DEGRADED: single-context (the executor has no sub-agent tool). The design review below was written down before the detector ran on this pass (crit/review-first notes were taken before `detect`).

Context loading did not run: `impeccable context` finds no PRODUCT.md or DESIGN.md under `.planning/brand/`. Per the orchestrator's ruling (inbox Q7, 2026-11-08: manual-read) both files were read directly from `.planning/brand/` before this critique, and no root copies exist.

Screen: S8 AI overview on the search page. Persona: member. Pass: first. Site: http://fresh3-p21b.ddev.site:33000/search/all/bioregionalism.

## Design Health Score

| # | Heuristic | Score |
|---|-----------|-------|
| 1 | Visibility of System Status | 3 |
| 2 | Match System / Real World | 3 |
| 3 | User Control and Freedom | 3 |
| 4 | Consistency and Standards | 3 |
| 5 | Error Prevention | 3 |
| 6 | Recognition Rather Than Recall | 3 |
| 7 | Flexibility and Efficiency | 3 |
| 8 | Aesthetic and Minimalist Design | 3 |
| 9 | Error Recovery | 3 |
| 10 | Help and Documentation | 3 |
| **Total** | | **30/40** |

## Priority Issues

- [P2] The floating "AI assistant" bar can sit over the overview's last source in a short window (the 96px clearance covers focus, not reading)
- [P3] h2 "Primary tabs" is followed by an h4 "All results"

## Deterministic scan

`impeccable detect --cdp 9222 --target <path> --json`:
- overused-font (warning): Montserrat is Tom's approved typeface (BRAND.md section 6, 2026-11-06), false positive, not fixed (D-13)
- side-tab (warning): the 4px left rule is the approved Source box and AI overview mark (BRAND.md section 5, 60/30/10 accent roles), not a defect
- skipped-heading (warning, P3): socialblue's own headings after the Phase 22 h2; not caused by a Phase 22 screen

P0: 0. P1: 0.
