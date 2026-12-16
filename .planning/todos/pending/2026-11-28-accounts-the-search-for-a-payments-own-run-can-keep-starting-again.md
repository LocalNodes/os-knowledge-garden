---
created: 2026-11-28
title: The search for a payment's own run can keep starting again when the network makes fewer blocks than expected
area: safe_smart_accounts, the look-up of a payment's own run
source: the accounts module's late-first-look fix round (11-28), branch late-first-look-reads-the-fund-number on the hub; both review reads of 3035709. From reading, not run.
severity: MEDIUM (both reviewers)
gate: none; the payment stays pending, no money moves
---

The search for a payment's own run starts from about when the payment was made, estimated from the clock and the block height. When the network makes fewer blocks than expected, the estimated start moves back a little on each visit, and a saved search that started later begins again from the start. A payment approved over many days that ran near the end of a long range can stay pending.

To build: keep the search's progress when the start moves back, and search only the newly added earlier blocks; restart a search saved by the released version once. Test: several visits with the clock and the height moving between them.
