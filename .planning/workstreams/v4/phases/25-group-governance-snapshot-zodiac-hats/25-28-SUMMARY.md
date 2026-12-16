---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 28
subsystem: release (modules, relayer image, composer pins)
status: complete
done_in_substance: true
checked: 2026-11-24 on main b4299b43 (lane p222-p25-backlog)
---

# 25-28: done in substance before this lane; nothing published by this lane

`25-RELEASE.md` § Decision records `Chosen: go-a` (Tom's TA-6 go, 2026-11-08, route a; orchestrator gate check 2026-11-11, Codex MERGE and Gemini Flash MERGE). What the plan aimed for is now on main:

| Must-have | On main |
|---|---|
| Modules required from tagged releases | `composer.json:23-33`: `drupal/safe_smart_accounts ^1.0.0-alpha5@alpha`, `drupal/group_treasury ^1.0.0-alpha6@alpha`, `drupal/safe_governance ^1.0.0-alpha3@alpha`, `drupal/gas_sponsor ^1.0@dev` (later than the alpha2/alpha3 tags the plan pinned) |
| Relayer image pinned by digest after it exists | `docker-compose.yaml:189-193`, `ghcr.io/localnodes/gas-sponsor-relayer@sha256:b9361ab8…` (commit 550c0f2 of the relayer repo); `3b5f37a3`, `5d60bebf` |
| Judge workflow present, cannot start by itself | `.github/workflows/governance-judge.yml` (`7f61fb1d`, `3a84f21e`, `082869bc`) |

Not checked by this lane: GitHub's or drupal.org's remote state (the lane has no outside contact). Any further push or tag is a release and stays with the owner/orchestrator (H4).
