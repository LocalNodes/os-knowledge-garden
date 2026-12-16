# Accessibility suite on a web3-on site, and the phone check's limits (2026-11-20)

1. **42 a11y tests fail on a web3-on site with or without the footer CSS.** Mostly the treasury and governance form tests stop at a "Confirm your sign-in" panel. Whether a real member is blocked is being checked separately (`~/orch/cards/SIGNIN-PANEL.md`). If only the test helper is affected, give the helper the proof step. No clean baseline excluding the new phone spec has been run yet.
2. **LOW: the phone check uses a fixed 740 px height.** Add a shorter height.
3. **LOW: the tall-target fallback can accept offscreen content.** Tighten it.

Read with patches: `~/orch/cards/phone-footer/READ.md`.
