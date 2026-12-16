---
created: 2026-11-24
title: Departures recorded before the owned-pages record have no record, so those leavers lose their own pages
area: houses
files:
  - html/modules/custom/localnodes_platform/src/Mail/GroupNoticeCleanup.php
---

## Problem

MEDIUM, from the Codex confirm read of `40100a71`. Since the review fix, reading after leaving requires the page or post to be in `authored:uid:gid`, which is written only when the departure is first recorded. A departure recorded by an earlier build has a `uid:gid` marker but no record, so that person's own pages close. That is stricter than G4, and it fails closed, so it is not a leak. `remove()` cannot repair it, because it writes the record only when no departure exists yet.

## Why it is not fixed now

The product is pre-launch (CLAUDE.md): no real site exists and every deployed instance is throwaway, so no departure was ever recorded by an earlier build anywhere that matters. CLAUDE.md also rules out `hook_update_N()` before launch.

## Solution, if a real site ever carries departures from before this build

Backfill from trustworthy history: ownership and house relationship as they were at the departure time, for example node revisions at or before it. Do not use today's owner field, which would reopen the reassignment hole. Keep departure dates and safety closes as they are. Add a test that starts from an existing departure marker with no record.
