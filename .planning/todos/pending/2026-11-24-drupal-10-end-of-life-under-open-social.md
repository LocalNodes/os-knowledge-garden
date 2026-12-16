---
title: Drupal 10 stops getting security releases on 2026-12-09, and Open Social has no Drupal 11 release
created: 2026-11-24
area: platform
gate: launch (and a written choice before the first pilot with a real community)
source: architecture research risk (TEST-03), checked by the laptop lead on 2026-11-24 against the pages below
---

# Drupal 10 end of life under Open Social

## Facts, read on 2026-11-24

- Drupal 10 end of life: December 9, 2026. "No new releases of the major version will be made after the given date." 10.6.x is the last minor version. (drupal.org, core release cycle schedule, end-of-life table.) No extended support for Drupal 10 is named on that page; other pages were not checked.
- We run `drupal/core` 10.6.21 and `goalgorilla/open_social` 13.1.0 (hub main `composer.lock`).
- Open Social 14.0.0 was released on 2026-11-23 and still requires `drupal/core: ^10.6.19` (Packagist). No 15.x is listed.
- Open Social issue 3570907, "Drupal 11 compatible Open Social": active, updated on 2026-11-23, no date promised in what was read.

## What it means

From December 9 a security fix for core arrives only for Drupal 11. Our sites stay on Drupal 10 until Open Social supports 11. Every site today is a throwaway demo, so nothing is exposed that matters yet.

## To decide and do (not started)

1. Before the first pilot with a real community: write down the choice. The lead's working answer: go ahead on Drupal 10, watch Drupal 11 security advisories, and carry a relevant core fix as a patch in `patches/` until Open Social supports 11.
2. Someone has to watch the advisories. The roadmap already says nothing does ("nothing watches for security releases"); this todo makes that a launch gate.
3. Follow issue 3570907. When Open Social ships Drupal 11 support, plan the upgrade as its own phase (the 13.1 upgrade was phase 22.2).
4. Checked on 2026-11-24 (web search, not a full survey): drupal.org has no extended-support programme for Drupal 10; the only official one is for Drupal 7. One hosting company writes that vendors may sell one but none has been announced. So there is no spending question today. Look again in January 2027.
5. Drupal's own update notices go to the site's admin address, which on our sites is a made-up one, so today nobody receives them (seen 2026-11-24 on a test site: the notice was mailed to the made-up admin address). Point them at an operator address as part of 'someone watches the advisories' (item 2).

## Upstream state, from the owner (2026-11-25)

The owner pointed at a new maintainer comment on issue 3570907 (comment 16852053, 2026-11-24) and three new issues opened with it: 3641089, 3641090, 3641091 (drupal.org/project/social/issues/NNN). Not read by the lead yet. The owner: helping Open Social reach Drupal 11 is something we discussed and can pick up once we have an MVP. Read these four first when this todo is picked up; our patches in `patches/` and the 11 upstream drafts are the natural first contributions.

Read by the lead on 2026-11-25:
- 3570907 comment 11 (kingdutch, 2026-11-23): 14.0.0 "removes or upgrades many of the incompatible versions"; "In the coming week we will release 15.0.0 which will remove or upgrade the remainder"; "Version 16.0.0 will follow shortly after which adds Drupal 11 and allow upgrading Drupal core." No date. Merge request 102 exists on the issue. Our own blocker analysis is comment 10 (2026-11-11).
- 3641089 to 3641091 (plans, 2026-11-23): calendar versioning from January 2027 (a `^13.1` constraint will not pick up `2027.x`; the constraint has to be changed once); weekly releases, only the latest version supported, no backports; modules move to `modules/features` and `modules/systems`, with "features" free to change in any weekly release and "systems" meant to stay stable.
- What this changes: Drupal 11 is likely weeks away, so the gap after 2026-12-09 should be short. The real cost for us is the path 13.1 -> 14 -> 15 -> 16 (three major upgrades, each against our patches in `patches/`) and then a weekly, no-backport release train. Plan the first step (13.1 -> 14.0) as its own phase after the MVP; check every patch and every place we extend a "feature" module, since those may change weekly.
