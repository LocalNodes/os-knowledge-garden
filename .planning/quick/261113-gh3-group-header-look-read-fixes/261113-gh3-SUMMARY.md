---
type: quick
status: complete
branch: 22.1-group-header
---
# Group header: three look-read fixes, done

1. `8d8ec25a`: cover and footer fixture groups in `tests/a11y/seed.php`, the cover test on the steward session. Proof: `.auth/` deleted, test run alone, 3 passed.
2. `85afaad1`: focus ring inside the fill for buttons over a cover picture. Red before the CSS was applied (ring outside the fill, all 3 widths), green after; contrast gate 418 OK (was 417), raw colours PASS.
3. `e29e9002`: the footer location test uses its own fixture group and restores it. 1 passed; location count after 0.

The header followed as `d14ac285` and `0a875041` (see the inbox entry GROUP HEADER READY).
