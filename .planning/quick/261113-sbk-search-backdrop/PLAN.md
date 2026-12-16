---
type: quick
slug: search-backdrop
---

# Search backdrop

The search pill's outside read found one MEDIUM: the 36px pill, scaled 100 times, leaves about 335px of a 3840x2160 window uncovered while the search form is open. Fix: `height: 50px` under `.socialblue--sky.mode-search .ln-search-pill` in `ln-app-look.css`; move the tall-window test in `search-pill.spec.ts` to 3840x2160. Red test first. Checks: `search-pill.spec.ts`, `top-bar`, contrast gate, raw-colour check.
