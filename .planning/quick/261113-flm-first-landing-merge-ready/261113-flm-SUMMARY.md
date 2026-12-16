---
status: complete
---
# FIRST LANDING merge-ready

- `11483de3`: `failedJoins` in `FirstLanding::join()`; `testRecordWriteFailureIsNotRetriedDuringSignIn` red before (joined, "true is false"), green after. `failWrites()` now takes one name and an optional count of failing writes.
- `efdec08d`: hub main `e794475e` merged, no rebase. Code conflict only in `GroupNoticeCleanupTest.php` imports (kept both). Planning conflicts: resume note kept ours, inbox and archive kept the newest local copy.
- Lane site contrib moved to main's lock (group_treasury alpha8, safe_smart_accounts alpha6, siwe_login beta12, safe_governance alpha1), `updatedb` ran safe_smart_accounts_update_9004.
- Platform suite: Tests 1374, Assertions 22838, Errors 9 (all `MessagePrivacyTest` Functional, missing private salt in the test container).
