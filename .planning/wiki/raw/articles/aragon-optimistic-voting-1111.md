---
source_url: "https://github.com/aragon/optimistic-token-voting-plugin"
title: "Optimistic token voting plugin for OSx"
ingested: 2026-11-11
sha256: 3bc8a3207d500c2589559a181445c747f0e67a6a028ce276ee79e2be233f05e6
fetch_note: "First-party README and src/OptimisticTokenVotingPlugin.sol read through GitHub connector; notes, not full source. Deployment/audit status not verified."
---
Read 2026-11-11. This OSx plugin restricts proposal creation by permission and records token voting power at a snapshot block. Holders can veto during the configured proposal window. Reaching the configured veto threshold prevents execution. After the end, anyone may execute a proposal whose threshold was not reached. It is a threshold veto, not an unconditional personal veto. Contract lines 245–273, 398–426 and 494–513 were inspected. Current production deployments were not verified.
