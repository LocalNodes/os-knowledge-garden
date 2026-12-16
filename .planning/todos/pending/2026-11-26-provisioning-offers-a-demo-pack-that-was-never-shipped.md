---
created: 2026-11-26
title: Provisioning offers the demo pack "maplestreet", which was never shipped
area: .github/workflows/provision-instance.yml:65; html/modules/custom/localnodes_demo_packs/packs/
source: the Cryptorado pack lane's reading, 11-26 night
severity: LOW (the run is refused before any app is made; nothing is created or lost)
gate: none
---

The `demo_module` choices include `pack:maplestreet`, but `packs/` holds only `lanternrow`. The step "Check the demo pack ships" refuses it. Remove the choice, or ship the pack.
