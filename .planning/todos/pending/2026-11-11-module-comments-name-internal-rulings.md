---
created: 2026-11-11
title: "Reword module comments that name Tom, orchestrator rulings or planning files, before any beta"
area: launch
source: "Orchestrator, 25-28 Decision (25-ORCH-INBOX.md, 2026-11-11), item 4"
---

Code comments in safe_smart_accounts, group_treasury and gas_sponsor name Tom or an "orchestrator ruling", and one SSA docblock names `25-ORCH-INBOX`. The same kind of line is already public in SSA 1.0.0-alpha1 and alpha2, so the alpha candidates stay as reviewed; no fix now.

Before any beta of these modules (and before safe_governance's first tagged release):
- grep each module for `Tom`, `orchestrator`, `ruling`, `ORCH-INBOX`, `.planning`, `PLAN.md`, `D-[0-9]` and similar planning references;
- reword each so it states the reason in product terms (what the code guarantees and why), with no person or internal file named;
- keep test names and behaviour unchanged; phpcs and the full suites must stay green.

Added 2026-11-11 (orchestrator, Q4): the gas-sponsor-relayer too. Before its first GitHub publish, lines naming Tom or a planning file are reworded (comment-only commit). Bare decision and plan ids (`D-20`, `25-05`, "Phase 30") stay in its tree; reword them before any tagged relayer release.

Relayer, still to reword before any tagged release: the word "orchestrator" in about 15 comment, README and test/MUTATIONS.md lines, and the bare ids (D-NN, plan ids, "Phase 30"), including the Base Sepolia `_sources.sponsoring` string in config/networks.json. Its 25-RESEARCH.md references went in 9cbfb15 (2026-11-11).

Relayer lines that cite the research notes by short name (no ".md", so the first-publish grep missed them), left for the faa70c31 push by the orchestrator's ruling (2026-11-11). Reword before any tagged release:
- `src/hub.js:6` and `:92` ("25-RESEARCH Pitfall 12/13"), `src/sends/ens.js:40` ("25-RESEARCH Pitfall 14"), `test/helpers/group.js:20` ("25-RESEARCH Pattern 6"): comments.
- `src/queue.js:1`, `src/sends/ens.js:2`, `src/sends/safeExec.js:1` ("RESEARCH Pattern 2/5"): comments, found by the lane on 2026-11-11 beyond the orchestrator's five.
- `test/unit/allowlist.test.js:34`: an assertion message string (`against 25-RESEARCH`), not a comment; changing it changes only failure output.
