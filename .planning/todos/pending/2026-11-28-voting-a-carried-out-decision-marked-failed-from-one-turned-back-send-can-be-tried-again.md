---
created: 2026-11-28
title: A carried-out decision marked failed from one turned-back send can be tried again: decide by a run whether that can pay twice
area: safe_governance, ExecutionPipeline (the failed mark at lines 592-596; retry() at line 265), the same in the published version as far as read
source: a bounded read for the accounts module's wording question (11-28). From reading, no run. Not rated by a reviewer.
severity: not rated; a payment question, so it is decided before the gate below, not after
gate: before paying by vote goes on at any site (it is off everywhere today)
---

The voting module keeps its own failed mark for the step that carries out a passed decision. It is set from one turned-back send, with the code comment that no money moved. Members may then try again, and trying again sends again. Whether a payment could go out twice this way (the first send turned back as seen by the site, but paid by another route or a replaced send) is not decided.

To do first: one run of exactly that sequence on a practice chain. If it can pay twice, it is a wrong payment and blocks paying by vote until fixed. The accounts module's wording question (never say no money moved without proof) is the same kind and should be decided together with it.
