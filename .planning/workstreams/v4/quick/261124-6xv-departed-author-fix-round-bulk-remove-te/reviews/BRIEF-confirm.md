# Confirm read: departed-author review fix, ref 40100a71

Read only inside /home/dev/orca/workspaces/fresh3-orca/departed-author. Run no tests. Never read `.env` files or any secret.

Context: `.chief-reviews/inputs/BRIEF.md` (the goal, the rulings G4 and G5, what counts as HIGH). Your earlier read of `bf4f0358` is at `.chief-reviews/departed-author-bf4f0358-codex.md`; Gemini's at `.chief-reviews/departed-author-bf4f0358-antigravity.md`.

What changed since then: `git diff bf4f0358 40100a71 -- html` (commit `463cf163`). At departure, `GroupNoticeCleanup::remove()` records the pages and posts the person owned in that house (`authored:uid:gid`). `DepartedAuthorAccess::canRetainView()` and the listing exception in `PrivateHouseQuerySubscriber` require the page to be in that record. The listing exception is added only when at least one house condition was built (Gemini's MEDIUM). There are new kernel tests `testOlderPageHandedOverAfterLeavingDoesNotOpen` and `testADepartureClearedAfterTheListWasReadKeepsListingsWorking`, and a unit fixture helper `leave()`.

Questions:
1. Are your HIGH (an older page reassigned after leaving) and Gemini's MEDIUM (an empty SQL group) closed, on every path (node access, post access, comments through their parent, listings)?
2. Does the change open any new hole? For example: a departure recorded before the snapshot, a rejoin and second leave, a page moved into the house after leaving, or the snapshot missing pages the person really wrote (which would wrongly close their reading, against G4).
3. Do the new tests prove what they claim (not vacuous)?

Answer with your findings as the final message. First line: `Verdict: N HIGH, N MEDIUM, N LOW`. Then a numbered list; each item gives the severity, `file:line`, a concrete failure scenario and a proposed fix.
