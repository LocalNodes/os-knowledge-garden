---
title: Six gaps in the comment listing guard test
created: 2026-11-24
area: tests
gate: launch
---

# Six gaps in the comment listing guard test

`CommentAdminListingAccessTest` (social_ai_indexing, on hub main since `fa7cc458`) guards the rule that site-wide roles do not open comments in members-only or secret groups (G1, owner 11-12). Codex read it on 2026-11-24: "honest with gaps", no HIGH (`lead-handoff/chief/reviews/comment-admin-listing-guard-codex.md`). The gaps, as Codex ranked them:

- [ ] 1. No account is a member of only one group.
- [ ] 2. The test calls the protect function itself rather than running the real install.
- [ ] 3. The denial checks do not switch the current user.
- [ ] 4. Only the exempt administrator exercises the cached listing (managers cannot open it at all).
- [ ] 5. Both topics use group visibility.
- [ ] 6. There is no HTTP-level check.

Phase 43's plan 04 extends this test to its new comment type; it closes the gaps that touch that type and ticks them here. No fix round on main for the rest before launch-gate work (laptop lead, 11-24).
