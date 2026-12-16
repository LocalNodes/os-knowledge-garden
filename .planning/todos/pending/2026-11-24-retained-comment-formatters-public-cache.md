---
created: 2026-11-24
title: Retained comment formatters add per-user cache metadata to public pages
area: houses
files:
  - html/modules/custom/localnodes_platform/src/Plugin/Field/FieldFormatter/RetainedGroupCommentFormatter.php
  - html/modules/custom/localnodes_platform/src/Plugin/Field/FieldFormatter/RetainedPostCommentFormatter.php
---

## Problem

LOW, from both outside reads of `bf4f0358` (Codex item 2, Gemini item 2). Both formatters always merge `DepartedAuthorAccess::accessMetadata()` into their output. That adds the `user` cache context and the house list tags to every public page and post that shows comments, so the render cache is split per viewer for pages the departed-author rule never touches. It is a performance cost only: no access changes. The fix round's early returns covered the notice and interaction helpers but not these two.

## Solution

In both `viewElements()`, return the parent output unchanged when `!$this->departedAuthors->isPrivate($items->getEntity())`, before `deniesParticipation()` and `accessMetadata()`. Add a unit or kernel case asserting that a public page's comment field keeps its original cache contexts.
