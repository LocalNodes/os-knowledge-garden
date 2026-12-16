---
created: 2026-11-28
title: The fee service's README carries thirteen internal decision ids that mean nothing to a reader
area: gas-sponsor-relayer, README.md (docs only)
source: the word scan of the fee service's release range on 2026-11-28 (one hit in an edited table row; the same ids are already in the published README)
severity: not rated (wording; no behaviour)
gate: none
---

The README names internal decision ids of the form "D-" and two digits in thirteen places, for example in the table row for carrying out a passed vote ("the fee account cannot pay"). They are our own bookkeeping and tell an outside reader nothing. The set is the same in the published README and at the head published on 2026-11-28.

Fix, later: one docs change that takes all thirteen out, saying in plain words what each stood for where the sentence needs it. No source change; the word scan of that change's added lines must come back empty.
