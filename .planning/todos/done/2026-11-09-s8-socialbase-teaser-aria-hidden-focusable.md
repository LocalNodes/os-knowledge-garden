---
created: 2026-11-09
title: "Quick task for Phase 22.1: socialbase profile teaser puts a focusable link inside aria-hidden"
area: theme / accessibility
owner: Phase 22.1 (theme)
source: 22.2-14 later-wave gate; orchestrator ruling S8 (a), 22.2-ORCH-INBOX.md
closed: 2026-11-11
closed_note: "Done: both teaser templates and ProfileTeaserAriaHiddenTest ship; the upstream draft is tracked in .planning/upstream; see TRIAGE-1111.md row 37."
---

## Problem

`tests/a11y/keyboard.spec.ts` S8-loading and S8-loaded (member project) fail on `/search/all/bioregionalism` on fresh localnodes_demo and boulder_demo installs. Open Social's `socialbase` template `profile--profile--teaser.html.twig` renders a focusable "Profile: <member>" link inside an `aria-hidden` element. Keyboard users reach a link that screen readers are told to ignore (axe: aria-hidden-focus). It shows up once search returns member profiles. In 22.2-05 and 22.2-16 the lane Solr core held stale documents and the profiles didn't appear; 22.2-14 emptied the core.

The repro command is in `.planning/workstreams/v4/phases/22.2-open-social-13-1-upgrade/22.2-NOTES.md`, `## Later-wave gate`, under "Findings".

## Fix

Override the socialbase profile teaser in our theme (or localnodes_platform), so the focusable link is not inside `aria-hidden`: either drop `aria-hidden`, or make the link not focusable inside it. Use the S8 spec as the test: it must pass on a fresh demo install with Solr emptied first.

Upstream: draft `patches/issues/socialbase-profile-teaser-aria-hidden-focusable.md` (not posted, D-09).
