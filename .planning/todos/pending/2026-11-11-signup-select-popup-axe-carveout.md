---
created: 2026-11-11
title: "Sign-up site: two serious axe findings under the open group-kind select (Reka UI)"
area: signup-site
grade: LAUNCH
source: "Phase 23 lane, landing build report, 23-ORCH-INBOX.md 2026-11-11 about 11:20 MST"
---

With the early-access form's "What kind of group?" select open, axe reports two serious findings that come from Reka UI under Nuxt UI's `USelect`: `aria-hidden-focus` and `scrollable-region-focusable`. The landing build's browser specs exclude them for that one open state only; every other recorded state has 0 violations.

Before sign-up opens to the public:

1. Check whether a newer Nuxt UI or Reka UI release fixes both. If so, update and remove the carve-out.
2. If not, test the open select with a keyboard and a screen reader. If a person can still choose every option and leave the list, record that and keep the carve-out with a link to the upstream issue. If not, replace the control with a native `select` on this form.
