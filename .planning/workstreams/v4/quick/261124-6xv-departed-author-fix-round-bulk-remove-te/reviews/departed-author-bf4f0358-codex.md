Verdict: 1 HIGH, 0 MEDIUM, 1 LOW

1. **HIGH — `html/modules/custom/localnodes_platform/src/Access/DepartedAuthorAccess.php:97`: Older pages still open through ownership reassignment.** Suppose B’s private page exists before A leaves. After A leaves, an editor changes that page’s owner to A. The current-owner check and created-before-departure check both pass, granting A the page and its replies despite A never writing it. `src/QueryAccess/PrivateHouseQuerySubscriber.php:119` grants the same listing exception. The new regression test only checks reassignment of a page created *after* departure.

   **Proposed fix:** Persist eligibility using authorship and house association established before departure, and require that eligibility in both entity access and query access. Cover an older page reassigned after departure for nodes and posts.

2. **LOW — `html/modules/custom/localnodes_platform/src/Plugin/Field/FieldFormatter/RetainedGroupCommentFormatter.php:29`: Public comment fields still acquire per-user cache metadata.** Both retained-comment formatters unconditionally apply `accessMetadata()`, which adds the `user` context and house-related invalidation tags. An ungrouped public page using this formatter therefore gets separate render-cache entries for each viewer, even though departed-author behavior does not apply. The early returns added to the notice and interaction helpers leave this path unchanged.

   **Proposed fix:** Return the parent formatter’s output unchanged when the parent entity is non-private, in both formatter subclasses. Verify the public formatter’s cache scope remains unchanged.

Static review only; no tests run and no files edited.