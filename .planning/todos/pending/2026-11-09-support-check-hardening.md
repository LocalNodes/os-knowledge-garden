---
created: 2026-11-09
title: "Support check hardening (Phase 22.3): attribution check and the stray-< exact-quote bug"
phase: 22.3 (labelled extra answers)
area: ai / citations
source: 22.2 end-of-phase eval (22.2-ORCH-INBOX.md)
---

## Problem

RQ-01's source page has a stray `<` in its text ("...sustain us." Description < "Bioregionalism..."). The support checker's quote of the passage leaves the `<` out, so the exact-quote match fails and a supported sentence is dropped. RQ-01 cited 5 of 5 in 22.2-15, but only 2 of 3 (3.8-flash) and 1 of 3 (3.7-flash) in the end-of-phase eval.

## Fix

Normalise both sides the same way before the exact-quote match. Strip or decode markup-like characters identically in the passage and in the checker's quote, or match on text with tags stripped the same way. Add a unit test with a passage that contains a bare `<`.

## Part 2: the check must verify attribution (orchestrator ticket 1, D-12 ruling 2026-11-09)

In the 22.2 end-of-phase eval (gemini-3.8-flash, final code), sentence R3-S22 (an RQ-18 answer) credits the "share designs at near-zero cost, cost materials truly" argument to the Design Global, Manufacture Local model. The excerpt credits it to Bauwens (2006). Both official labellers marked it a misattribution, and the runtime support check passed it. The check confirms the quoted text is present, but not who the source credits for the claim.

Fix: make the support check verify attribution too. When a sentence credits a claim to a person, model or source, the cited excerpt must credit the same one. Add a test built from the R3-S22 excerpt. Not launch-blocking: the answer stayed on topic and cited. Evidence: `.planning/workstreams/v4/phases/22.2-open-social-13-1-upgrade/22.2-EOP-38flash-LABELS-CONSENSUS.json` (R3-S22) and the inbox entry "official 3.8-flash labels: D-12 guard verdict (WINDOWS 53)".
