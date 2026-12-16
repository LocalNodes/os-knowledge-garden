---
created: 2026-11-26
title: The walk's overlap check: three gaps left after its fix round
area: tests/walk/existing.spec.ts
source: Codex scoped confirm of the overlap check, 11-26 ('VERDICT: 0 HIGH, 1 MEDIUM, 2 LOW.'); the fix round was spent
severity: one MEDIUM, two LOW (both rated unlikely)
gate: the MEDIUM before the cut after next
---

1. MEDIUM: the check accepts the page as settled after two empty samples, so a floating control that appears later than about a third of a second can escape at both positions. Fix: watch a fixed arrival window (about 1.5 s) before accepting stability.
2. LOW, unlikely: see-through padding on a text control can still give a false alarm, and a control drawn only with borders or generated content is missed.
3. LOW, unlikely: a sticky control stuck inside a nested scrolling area is missed.
