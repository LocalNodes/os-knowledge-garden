# safe_smart_accounts: held wallet keeps one wrapper per listener

In `js/wallet.js` (the held wallet, around line 262), `wrapperFor()` keeps one wrapper per event and listener. Registering the same function twice for one event (for example `on` and then `once`) reuses that wrapper. A `removeListener` then removes only one of the browser wallet's registrations, and a `once` registration can drop the wrapper an `on` registration still uses.

Not fixed now: nothing in this module or the bundled libraries registers the same function twice. A search of the module's `js/` finds no `on`, `once` or `addListener` call on the wallet outside `wallet.js` itself. Raised as a LOW in the wallet-code read of `7864e58..81889e3` (12 Nov).

Fix when the wallet code is next opened: keep a wrapper per registration (a count, or a list per listener), and add a test that registers one function with `on` and `once`, then removes it once.
