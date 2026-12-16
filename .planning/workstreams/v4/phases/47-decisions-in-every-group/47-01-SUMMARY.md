# 47-01 summary: who decides by default (data layer, no screen)

Ref: `17e471b7d` (branch `build-decisions-in-every-group`).

## What was built
- `JoinRule::isAutomatic()`: the one place the join rule lives. Automatic only when the join-method field has at least one value and every value is "request" or "added"; any "direct", no field or no value means the organizer chooses.
- `RosterManager::approveAutomatically()` (insert hook on a new membership in an automatic group: approved entry plus audit row, code `automatic`; an existing entry of any standing is never overwritten).
- `RosterManager::catchUpAutomatic()` (cron: members with no entry in automatic groups, batched, group cursor in state); this is what a redeployed site gets at its first cron pass.
- `RosterManager::approveFirstList()` / `hasAnyRow()`: the organizer's first list, once, no reason (code `first_list`), empty set = the organizer alone.
- Test fixture: `ConsensusPersonasTrait` groups use join method "direct" (was "added"), so the existing tests keep an organizer-chooses group.
- No entity, field, table, config or update hook.

## Tests
- Red (before the code): "Tests: 14, Assertions: 431, Errors: 9, Failures: 4."
- Green (`WhoDecidesByDefaultTest`): "OK (14 tests, 479 assertions)".
- php -l clean on the four PHP files.
- Module suite: see the report line in `.continue-here.md` (Kernel, then Functional as a separate run: PHPUnit 9 takes one path per run).

## Review
- Codex first pass: `.chief-reviews/47-01-codex-first-pass.md`: VERDICT: PASS, no findings.
- Codex second pass (fresh session, same brief): `.chief-reviews/47-01-codex-second-pass.md`: VERDICT: PASS, no findings.
- Gemini prompt (owed, not a gate on test-network sites): `.chief-reviews/47-01-gemini-prompt.md`.

## Screens
None (no page changes). The first screens arrive in 47-02.
