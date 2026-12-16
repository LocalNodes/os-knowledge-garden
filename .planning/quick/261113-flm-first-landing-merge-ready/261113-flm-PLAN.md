---
type: quick
branch: 22.1-first-landing
---
# FIRST LANDING merge-ready

1. Red test `testRecordWriteFailureIsNotRetriedDuringSignIn` (only the first JOINED write fails), then the reviewer's `failedJoins` patch in `FirstLanding::join()`.
2. Merge hub main `e794475e` (no rebase), keeping main's notice-mail, email-link switch and red-test fixes.
3. Affected classes, then the whole platform suite once; word scan of added lines.
4. Push; post FIRST LANDING MERGE-READY in the inbox.
