---
created: 2026-11-08
title: Base Sepolia groups can name their voting page, and the live fork run (deferred from 25-26)
area: governance / relayer
source: orchestrator ruling on 25-26 Q1 and Q2 (25-ORCH-INBOX.md), Phase 30
files:
  - repos/gas-sponsor-relayer/src/sends/ens.js
  - repos/safe_governance/src/Service/SetupRunner.php
  - repos/safe_governance/modules/safe_governance_group/src/Form/VotingSetupForm.php
---

## Problem
In 25-26, only the host-power **read** moved to the names' network (`name_network`, `GovernanceContracts::nameNetwork()`). The setup **send** path still uses the fund's network:
- `SetupRunner::nameOwner`, `SetupRunner::naming` (`registerName($network->getChainId())`) and V6 `VotingSetupForm::nameIsTaken`.
- `registerName(84532)` is refused because the relayer has no ENS config for Base Sepolia.
- Sending on 11155111 instead fails with `safe_not_registered` / `label_not_space`, because the group is registered on 84532.

## Fix (Phase 30)
- **Relayer design:** either register the group on the names chain as well, or let /send/ens accept a registration made on another chain.
- SetupRunner and V6 switch to `nameNetwork()`.
- The Safe must exist at the same address on Ethereum Sepolia.
- `name_network` has no config dependency on the registry entry it names; consider adding one.

## Also deferred here
The 25-26 Task 3 live Base Sepolia fork run. Until then, D-10 Base Sepolia is covered by canned tests only.
