---
status: complete
---
# FIRST LANDING 1: no wallet push at sign-in

- Repo `safe_smart_accounts`, branch `first-landing-no-push` from 1.0.x `f7f0f41` (alpha5), commit `5f15ace`, pushed to `~/hub/safe_smart_accounts.git`. No tag.
- Removed the sign-in push (response alter, user_login hook, redirect helper and its welcome message). Every page and route kept.
- Kernel test red on `f7f0f41`, green after. Full test tree: OK (1033 tests, 16989 assertions).
- Follow-up: setting `ui.redirect_after_login` still exists but nothing reads it.
- Caveat: a fresh install still pulls alpha5 until a release carries this; with web3 on, alpha5's push wins.
