---
created: 2026-11-11
title: Link the guide's "Manage members" step to the group's Manage members tab
area: platform
gate: launch
source: pilot first hour (PILOT-FIRST-HOUR-PLAN.md, launch-gate list; built record PILOT-FIRST-HOUR-BEFORE-AFTER.md), 2026-11-11
---

## Problem

Guide step 6 names the Manage members tab without linking it. Open Social's Manage members page (`GroupManagersController::access`) checks access against the group of the current page, so a link built on `/guide` is denied even for the site manager.

## Solution

Link to the group's members page through a route whose access check takes the group from the URL, or add a small controller that redirects to it, then link step 6.

## Done (2026-11-11, branch pilot-first-hour-followups)

`GuideController::manageMembersUrl()` links "Manage members tab" in step 6 to `/group/‹first group›/membership`. Its access isn't asked through the tab's address (that check reads the group of the current page, none on /guide); `GuideController::mayManageMembers()` asks Open Social's two checks about the group itself: manages members (site-wide or in the group) and is inside it (manages all groups, or is a member). Otherwise the same words print unlinked. Checked live in DDEV: the site manager clicks it from /guide and lands on the group's members page with "Add members"; a plain member sees plain text. GuidePageTest's module list is unchanged.
