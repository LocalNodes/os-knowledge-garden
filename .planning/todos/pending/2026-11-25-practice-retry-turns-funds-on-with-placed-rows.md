---
title: A practice sign-up retry can turn funds on for an app whose key rows were placed from outside
created: 2026-11-25
area: ci
rating: LOW (Codex second pass on plan 46.2-01, from an in-memory run)
gate: none (test network); look again before a real-money provision
---

# A practice retry on an app with funds off and placed key rows turns funds on

Source: Codex, fresh session, brief `.chief-reviews/plans-signin-demo-funds-brief.md`, ref `ce9c790f7`, finding 9 of the second pass. Chief's ruling: a hub todo at LOW (QB2 of plan 46.2-01).

`.github/workflows/provision-instance.yml`, Configure environment variables. A sign-up retry (attempt 2, the only path that reuses an app) asked for `web3=practice` on an app holding `WEB3_ENABLED=false`, whose six key and password rows, the two relayer rows among them, already hold values, passes the practice checks (`check_secret` keeps a held row) and writes `WEB3_ENABLED=true`. No secret is rewritten. The held-mode guard (:824) runs only when a retry asks for off.

It needs relayer rows placed from outside the workflow; no workflow run writes them on an app it did not create. It predates plan 46.2-01, which does not change it (demos never reuse an app).

Possible fix: before the first write, refuse a practice retry when the app holds `WEB3_ENABLED` other than `true`, as funds-on.yml does (:479), outside the eleven byte-copied functions.
