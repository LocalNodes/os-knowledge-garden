---
created: 2026-11-11
title: Relayer licence guard scans only test/, not every tracked file
area: gas-sponsor-relayer
grade: LAUNCH
---

Codex tail review (2026-11-11), [LAUNCH] MEDIUM, INTRODUCED in 6a78cf0. `test/unit/arbitrator-guard.test.js:85` scans only `test/`, so real Arbitrator code copied into `src/` or `config/` would escape it and could reach the Docker image. `test/helpers/arbitrator-guard.js:58` always skips `test/fixtures/private/`, even when someone force-adds a file there to git.

Fix: scan `git ls-files` (the whole tracked tree), and fail if any file under `test/fixtures/private/` is tracked.

Interim cover (the lane's own judgement): the orchestrator's ruling requires the 20-byte scan over the whole pushed tree before each GitHub push, recorded in 25-RELEASE.md. That catches this case at the publish boundary.
