---
phase: 19
review: 19-REVIEW.md
updated: 2026-11-05
---

# 19 code review disposition

| ID | Severity | Finding | Disposition | Where |
|---|---|---|---|---|
| CR-01 | critical | `reverse_proxy_addresses = ['0.0.0.0/0']` lets clients forge X-Forwarded-For, bypassing per-IP limits and allowing lockout of a victim IP | fixed | fresh3 PR #40 (`78b0173`, origin/main): trusts Cloudflare plus the app's own /24 only. Live on Boulder and Cascadia (image `0282227`), post-deploy check passed 2026-11-05. Local fresh3 main still has the old block until it is reconciled with origin; DDEV doesn't set DRUPAL_REVERSE_PROXY. |
| WR-01 | warning | New-account verification link has no expiry check, though the mail says one day | fixed (local, unreleased) | siwe_login branch beta8 235d7d6; release 1.0.0-beta8 pending Tom |
| WR-02 | warning | `Token::replace()` HTML-escapes into plain-text mail subjects; `[siwe:*]` cleared in subjects | fixed (local, unreleased) | siwe_login branch beta8 133d1bf; release 1.0.0-beta8 pending Tom |
| WR-03 | warning | Email lock wait (up to 5 s) runs inside a 5 s address lock | fixed (local, unreleased) | siwe_login branch beta8 141bdfd; release 1.0.0-beta8 pending Tom |
| WR-04 | warning | Email recheck is case-insensitive only on MySQL collations | fixed (local, unreleased) | siwe_login branch beta8 da75f41; release 1.0.0-beta8 pending Tom |
| WR-05 | warning | Client JS and controller redirects ignore the site base path | fixed (local, unreleased) | siwe_login branch beta8 0d398ef (+ waap-connector 207714e); release 1.0.0-beta8 pending Tom |
| WR-06 | warning | `siwe-web3onboard.js` lacks the JSON/`response.ok` hardening | fixed (local, unreleased) | siwe_login branch beta8 601660f (+ 4c0a6f0); release 1.0.0-beta8 pending Tom |
| IN-01 | info | `createUserWithUsernameUnderLock` writes email without the TM-55 lock | fixed (local, unreleased) | siwe_login branch beta8 2fad63a; release 1.0.0-beta8 pending Tom |
| IN-02 | info | composer `config.platform` and "Not required" GMP wording | fixed (local, unreleased) | siwe_login branch beta8 53bf5f5; release 1.0.0-beta8 pending Tom |
| IN-03 | info | Failures after a proven signature still count against that address | fixed (local, unreleased) | siwe_login branch beta8 9db92a3; release 1.0.0-beta8 pending Tom |
| IN-04 | info | Busy email lock is reported as "email already in use" | fixed (local, unreleased) | siwe_login branch beta8 2fad63a; release 1.0.0-beta8 pending Tom |
| IN-05 | info | 429 text not shown in legacy clients; verify 429 lacks `no-store` | fixed (local, unreleased) | siwe_login branch beta8 9db92a3; release 1.0.0-beta8 pending Tom |
| IN-06 | info | `messages.clear()` wipes unrelated status messages | fixed (local, unreleased) | siwe_login branch beta8 d6743ef (+ waap-connector 207714e); release 1.0.0-beta8 pending Tom |
| OPS-01 | info | A comma-separated SERVICE_FQDN_OPENSOCIAL (several domains) goes into parse_url whole; split it first and set expected_domain to the list (orchestrator, after #45) | fixed (PR open) | fresh3 PR #46 |
