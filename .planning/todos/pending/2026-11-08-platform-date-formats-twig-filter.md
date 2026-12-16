---
created: 2026-11-08
title: Shared US date and time formats and a Twig filter for every LocalNodes site (D-30)
area: platform
resolves_phase: a platform plan after Phase 25 (outside the Phase 25 lane)
files:
  - html/modules/custom/localnodes_platform/config/install/
  - html/modules/custom/localnodes_platform/localnodes_platform.module
  - .planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-UI-SPEC.md
  - .planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-CONTEXT.md
---

## Why

Tom ruled D-30 on 2026-11-08: every LocalNodes site shows dates and times in US style, in each viewer's own timezone, with the timezone named. Phase 25 uses the format in its own templates, but the shared fix belongs to the platform, so every screen (Open Social core pages, Phase 21's treasury screens, emails) reads the same way.

## The formats (from D-30 and 25-UI-SPEC § Dates and times)

| Name | Example | PHP date pattern | Where |
|------|---------|------------------|-------|
| Full | November 9, 2026 at 2:30 PM MST | `F j, Y \a\t g:i A T` | deadlines and end times in sentences |
| Short | Nov 9, 2:30 PM MST | `M j, g:i A T` | compact places: meta rows, table cells |
| Time | 2:30 PM MST | `g:i A T` | a moment later on the viewer's same day; another day uses Short |
| Relative | Ends in 3 days | (computed) | in `<time datetime>` with the Full date as `title` (hover) and accessible name |

## Do

1. Ship core `date_format` config entities for Full, Short and Time in `localnodes_platform` `config/install` (no `hook_update_N`; fresh installs only, per CLAUDE.md).
2. Add a Twig filter (for example `|ln_date('full')`) and a small PHP helper that format a timestamp in the current viewer's timezone (Drupal's user timezone; the site default for anonymous viewers) and add the `timezone` cache context.
3. Emails: format with each recipient's timezone, not the sender's.
4. Relative times: one helper that renders `<time datetime title>` with the Full date.
5. Check that user-configurable timezones are on, and that the site default timezone is set at install.
6. Move Phase 21's `SafeUi::updatedStamp` and other treasury dates onto the shared formats (an SSA/GT change, so after Phase 21 closes, through the orchestrator).
7. The generic drupal.org modules (`safe_governance`, `gas_sponsor`) keep their own pattern constants because they can't depend on `localnodes_platform` (D-03). Option: let them read named core date formats (for example `safe_governance_full`) that LocalNodes can override from `localnodes_platform`.

## Meanwhile

Phase 25 plans 25-10 and 25-17 to 25-26 format dates themselves through core `date.formatter` with the `custom` type, using the patterns above held in one constants class per module.
