# Sign-in mail limit: one inbox can get more than one allowance through address variants

Filed 2026-11-12 from the outside read of the sign-in mail limits (`~/orch/el2-delta-codex.md` on the desktop, MEDIUM).

The per-recipient limit in the wallet email step keys on the typed address (`localnodes_web3/src/FloodAllowance.php:96`, `SignInEmail.php:88`). Plus-tags and, at some providers, dots reach the same inbox but count as different recipients, so someone rotating wallets and network addresses can send five mails per variant. Unicode forms of one address also key differently.

**Why it waits (before three pilots):** the per-network-address and per-wallet limits still apply, so it takes deliberate rotation; the mail is a short verification notice, not a member's words. A pilot house does not face this.

**Fix, simplest first:** a site-wide hourly ceiling on sign-in mail, which bounds every variant trick at once; then canonical forms for domains and the common provider aliases, with tests that variants share one allowance.
