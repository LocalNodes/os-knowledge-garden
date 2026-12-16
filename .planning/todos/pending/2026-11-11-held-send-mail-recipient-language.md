---
created: 2026-11-11
title: Held-send organizer mail uses the site language, not the recipient's
area: safe_governance
grade: LAUNCH
---

safe_governance e64ee2b (25-29 Q3 (b)) moved the held-send organizer mail lines into `AlertText::text()` SEND_HELD, shared with the on-screen alert. As a side effect, the mail now turns the lines into strings in the site's current language, as the other organizer mail families already do. Before, it passed the recipient's langcode through `t(..., $options)`.

English output is unchanged, so this matters only once translations of these lines exist. Fix for all organizer mail families together: build mail lines with the recipient's langcode (for example `AlertText::text($kind, $langcode)`), with a test that a non-default-language recipient gets their language.

Rationale for LAUNCH (the lane's own judgement): the pilot is English-only, and no translations exist.
