---
type: quick
slug: group-header-access-cache
status: complete
completed: 2026-11-13
commit: 2da2beb3
---

# Summary

Both findings fixed in `2da2beb3` (same two files, one commit). On the old code the four new tests failed (22 tests, 4 failures); with the fix `GroupHeaderTest` OK (22, 681). `GroupHeroTemplateTest`, `FirstLandingTest`, `GroupTourTest` OK; `group-header.spec.ts` 11 passed; phpcs no new findings.

Measured on the lane site: the buttons carry only the two permission contexts, and the group view check and the rendered hero already vary by `user`, so neither fix adds a per-person cost. That `user` on the hero is why a full render-cache test did not show the description leak on the old code; it was dropped in favour of the element-level tests.
