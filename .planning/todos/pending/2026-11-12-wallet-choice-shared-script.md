# Browser-wallet choice can show when one shared script is blocked

Filed 2026-11-12 from the outside read of the sign-in look fixes (`~/orch/lw2-delta-codex.md` on the desktop, MEDIUM).

With JavaScript aggregation off and the sign-in module's shared helper script blocked, the "Use a browser wallet" choice still shows (`localnodes_web3/js/signin.js:118` checks for the handler and the wallet library, not the shared helpers). A click opens the wallet and then fails with no visible explanation.

**Why it waits (before public launch):** it needs aggregation off plus exactly one blocked script; our image ships with aggregation on. The main sign-in button, the password form and the other choices still work, so nobody is locked out.

**Fix:** require the shared helpers and the message builder before offering the choice, and recheck when the choice is activated.
