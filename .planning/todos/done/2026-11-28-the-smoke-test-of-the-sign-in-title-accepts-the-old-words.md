---
created: 2026-11-28
title: The smoke test of the sign-in page's title also accepts the old words
area: tests/a11y/smoke.spec.ts
source: Codex, second pass on the sign-in look (lead-handoff/chief/reviews/signin-look-6e302a9c9-codex-second-pass.md)
severity: LOW, non-blocking (the reviewer's rating; unlikely to matter, because sign-in-entry.spec.ts pins "Sign in")
---

The smoke test accepts "Log in" in the page title even on a site where the new sign-in is on, so it would not notice the title going back to the old words. Make it expect "Sign in" when the sign-in is on.

Done 2026-11-29: the smoke test now expects the exact title for the site's state, and a guard in `npm test` (tests/a11y/sign-in-title.test.ts) keeps it so.
