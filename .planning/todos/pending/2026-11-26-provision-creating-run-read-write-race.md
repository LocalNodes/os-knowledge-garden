---
title: Provisioning, the creating run's last read and its writes are not one step (Codex HIGH)
created: 2026-11-26
area: ci
rating: HIGH (Codex, pass 1 at 843d907ae; kept at the reviewer's rating)
gate: for the chief and the laptop lead to rule; a same-instant race on the app the run made seconds earlier
---

# The creating run's last read and its writes are separate requests

The rule: a secret name is written only by the run that creates its row; an existing row is never replaced or deleted by a workflow, whatever it reads as.

Source: Codex, fresh session, brief `.chief-reviews/provision-keys-real-shape-gemini-prompt.md`, ref `843d907ae` (branch `provision-keys-check-real-shape`), output `~/Code/localnodes/lead-handoff/chief/reviews/provision-keys-real-shape-codex-843d907a.md`, `VERDICT: 1 HIGH, 2 MEDIUM, 0 LOW`.

## The finding, as Codex wrote it

"Races can overwrite or delete held secrets. `.github/workflows/provision-instance.yml:989`, also line 672. The final checks and duplicate snapshot precede unconditional PATCH/DELETE requests. A value saved between those operations is overwritten or deleted. Reproduced: the complete Configure step, using an in-memory API mock, overwrote a concurrently filled `DB_PASSWORD` and separately deleted a concurrently filled duplicate `DRUPAL_ADMIN_PASS`. Both runs exited successfully. Conditional server-side mutations are needed; another read cannot close this race."

## Where it applies

Only the run whose Create step made the app (HTTP 201 and one id), on that app, between its last read of a name and its PATCH or DELETE of that name: it needs a second writer to save a value under one of the six names on an app created seconds earlier, in that window. Reusing runs and funds-on write and delete nothing under the six names. The same class was on main before this change (the todo `2026-11-25-p42-key-rule-codex-findings.md`, M2); this change narrows it (a second read of the six names after the cleanup and before the first write) but does not close it.

## What would close it

Coolify's env API has no conditional write (no "only if unchanged" on PATCH or DELETE), so it cannot be closed from the workflow alone. Options: accept it as a same-instant race (the owner's 11-25 rule: a two-actions-in-the-same-instant finding ships with a todo), or ask Coolify for a conditional update.

## Also, from the second Codex read (LOW, not fixed)
The wait's two-read test does not prove two reads: removing the equal-reads guard (`ROWS_NOW = ROWS_BEFORE`) still passes `wait: on a list that is already complete the run reads it twice before its key check`.
Fix: a fixture whose rows change between reads, asserting the wait goes on until two reads agree and counting the reads before the key check.
