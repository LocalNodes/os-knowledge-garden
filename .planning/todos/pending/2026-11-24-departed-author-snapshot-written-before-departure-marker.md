---
created: 2026-11-24
title: A failure while recording owned pages leaves a departure with no owned-pages record
area: houses
files:
  - html/modules/custom/localnodes_platform/src/Mail/GroupNoticeCleanup.php
---

## Problem

LOW, from the Gemini read of `aa02149a`. `GroupNoticeCleanup::remove()` writes the `uid:gid` departure marker first, then queries `ownedInHouse()`. If that query throws (for example a lock timeout), the predelete hook swallows the error and the membership is still deleted. The `authored:uid:gid` record is then never written: a retry of `remove()` skips it, because a departure already exists. That leaver loses reading of their own pages. It fails closed, so nothing leaks, but it is against G4.

## Solution

Compute the owned list before writing anything, then write both keys together with `setMultiple()`, then invalidate. Add a unit case where the owned query throws, and check that no half-written state is left.
