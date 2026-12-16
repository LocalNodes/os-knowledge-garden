---
created: 2026-11-11
title: Boulder demo loader creates comments before the posts they belong to
area: demo-content
gate: launch
source: Phase 22.2 quick task 2 (Juniper House check), 2-SUMMARY.md on hub branch quick/juniper-house-check; orchestrator answer to Q-1111-J (22.2-ORCH-INBOX.md, 2026-11-11)
---

## Problem

Every Boulder demo load (`social-demo:add ... boulder_comment boulder_post ...`, the order `docker/entrypoint.sh` `load_demo_content` uses) logs five "Entity post with uuid ... doesn't exists" errors. The comments plugin runs before the posts plugin, so the comments on those five posts are dropped. Known since Phase 20 and still unfixed.

## Steps

- Load posts before comments in the Boulder load order (and check portland_demo and localnodes_demo for the same order).
- A fresh load logs no "doesn't exists" error, and all seeded comments exist.

No work before launch-gate planning (orchestrator, 2026-11-11).
