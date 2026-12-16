---
created: 2026-11-26
title: Three ways the cut walk could put a sign-in secret on disk or outside, before it is ever pointed at a live site
area: tests/walk/
source: Codex second read of the walk tooling, 11-25 (unverified: from reading; the walk has only run on local builds with made-up accounts)
severity: HIGH x3 (kept at the reviewer's rating)
gate: none of the three may be open when `WALK_MODE=live` is first run against a real site; local walks are not affected
---

1. **Error context file:** Playwright writes `error-context.md` on a failure even with trace, video and screenshot off. A context that holds a filled password form could be written to disk. Turn that output off, or sign in in a way that leaves no filled form in any page a failure could snapshot.
2. **Debug output:** an inherited `DEBUG=pw:api` (or `DEBUG=pw:*`) makes Playwright print the values it fills, which include passwords, and the addresses it opens, which include one-time links. The walk should refuse to start when `DEBUG` names Playwright.
3. **Redirects past the request guard:** a request handler sees only the first address of a redirect chain. A local page that redirects to an outside host, or a 307 or 308 answer to the allowed sign-in POST, can therefore go outside the guard, with the password in the body. Check every redirect hop, or sign in with redirects not followed.

Also: a local walk exits 1 today on the site administrator reading a members-only group's member name; that is the product (being closed by the administrator-role work), not the walk.
