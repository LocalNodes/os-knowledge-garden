---
created: 2026-11-11
title: Store the house group's id at setup instead of taking the lowest group id
area: platform
gate: launch
source: pilot first hour (PILOT-FIRST-HOUR-PLAN.md, launch-gate list; built record PILOT-FIRST-HOUR-BEFORE-AFTER.md), 2026-11-11
---

## Problem

The guide links "your group" by taking the first group by id (`html/modules/custom/localnodes_platform/src/Controller/GuideController.php`, `firstGroup()`). On a site where an organizer has made more groups, or deleted the first, that is a guess (audit F02).

## Solution

Record the house group's id when the site is set up, and use it in the guide and anywhere else that means "the community's group".
