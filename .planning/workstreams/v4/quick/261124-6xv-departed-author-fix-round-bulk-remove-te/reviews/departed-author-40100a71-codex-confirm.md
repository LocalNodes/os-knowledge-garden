Verdict: 0 HIGH, 1 MEDIUM, 0 LOW

1. **MEDIUM — `html/modules/custom/localnodes_platform/src/Mail/GroupNoticeCleanup.php:44–48`: Existing departures permanently miss their snapshot.** A person who left before this fix already has a `uid:gid` marker but no `authored:uid:gid` record. `authoredAtDeparture()` returns `[]`, so their own nodes, posts, replies and node listing results now close, contrary to G4. Retrying `remove()` cannot repair this because snapshot creation requires the departure marker to be absent.

   **Proposed fix:** Provide a reviewed backfill using trustworthy pre-departure ownership and house history, preserving departure dates and safety closures. Do not reconstruct eligibility from today’s owner field, which would reopen the reassignment hole. Add regression coverage starting with an existing departure marker and no snapshot.

The original HIGH is closed for newly captured departures: node and post access require snapshot membership, comments inherit their parent’s restriction, and node listings enforce the same snapshot. Gemini’s empty-condition MEDIUM is also closed by the condition-count guard. Rejoining clears the snapshot, so a second departure captures a fresh one; pages first moved into the house after departure remain excluded.

The new kernel tests are non-vacuous for node reassignment and the stale departure list: they establish readable/listed controls, and the supplied old-code log records the intended assertion failure and SQL error. The post denial is exercised, although that log stops at the earlier node assertion and therefore does not independently demonstrate the post regression. The unit `leave()` helper supplies snapshot fixtures; it does not verify snapshot collection.

Static review only; no files edited or tests run.