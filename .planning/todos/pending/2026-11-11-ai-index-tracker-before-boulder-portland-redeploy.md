---
created: 2026-11-11
title: Move boulder's and portland's AI indexes to ai_search_tracker before redeploying them
area: platform
gate: launch
source: Codex review of sync branch land/sync-1111 (GitHub PR #62), LAUNCH note, 2026-11-11
---

## Problem

`search_api.index.social_posts.yml:143` (and the other AI index) now uses the `ai_search_tracker`. The change lives in `config/install`, so fresh installs get it. Boulder and portland are existing installs, and a redeploy runs only `updatedb + cr`, which never re-reads module config. Their indexes keep the old tracker, so an edited post can keep a stale embedding in Qdrant.

## Solution

Before either site is redeployed on an image at or after `d98caf1`, switch both AI indexes to `ai_search_tracker` on that site (or fresh-install it, since demo instances are throwaway), then reindex. Check: edit a post, and the AI answer cites the new text.
