# Emailed sign-in link: a cached "not found" outlives switching the link on

Recorded 2026-11-13 at the merge of `22.1-email-link-switch`. Launch list; no effect while the link stays off, which is the installed default.

The off switch answers before routing with a plain `NotFoundHttpException` (`localnodes_web3/src/EmailLink.php`, `requireSwitchedOn()`), so the page cache can keep that 404 for up to an hour after an operator switches the link on. The outside read (`~/orch/elswitch-codex.md`) gives the patch: throw `CacheableNotFoundHttpException` carrying the settings config as its cache dependency. Apply it with a test when the link is first offered.

Do this together with the redesign in `2026-11-12-email-link-launch-gate.md`.
