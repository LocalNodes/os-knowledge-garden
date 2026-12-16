---
created: 2026-11-11
title: A switch to turn the search page's AI overview off, or a decision that none is needed
area: social_ai_indexing
gate: launch
source: pilot first hour (PILOT-FIRST-HOUR-PLAN.md, launch-gate list; built record PILOT-FIRST-HOUR-BEFORE-AFTER.md), 2026-11-11
---

## Problem

The search page now says that search words and passages go to the AI service (`html/modules/custom/social_ai_indexing/src/Plugin/Block/AiOverviewBlock.php:86`), but a member who doesn't want that has no way to search without it (audit F47).

## Solution

Either a per-member or per-site switch for the overview, or a recorded decision that the notice is enough.
