---
created: 2026-11-11
title: Tell a permission-filter error apart from a denied scope in the assistant's reply
area: social_ai_indexing
gate: launch
source: pilot first hour (PILOT-FIRST-HOUR-PLAN.md, launch-gate list; built record PILOT-FIRST-HOUR-BEFORE-AFTER.md), 2026-11-11
---

## Problem

When the permission filter throws (`filter_error`, `html/modules/custom/social_ai_indexing/src/EventSubscriber/SearchQuerySubscriber.php`), the assistant gives the "nothing found" reply, the same as a denied or forged group. That keeps a denied scope unreadable, but hides real search trouble.

## Solution

First show that the error cannot depend on which group was asked for (so it leaks nothing about a group's existence or access). Then give it the "couldn't look through the documents" reply.
