---
created: 2026-11-09
title: Eval fixtures, drop the "Fictional:" seed marker (or tell labellers to ignore it)
area: testing / eval
source: orchestrator D-12 ruling, ticket 2 (22.2-ORCH-INBOX.md, 2026-11-09)
---

## Problem

The members-only seed text in the live-check fixtures (`seed_live_check.php`) starts with "Fictional:". Labellers can read the marker as content a member needs. In the 22.2 end-of-phase eval, R1-S14 and R1-S27 were labelled "members-only partly" in R1 only. Their byte-identical pairs in R2 and R3 were labelled supported, and Claude labelled all four supported. The orchestrator ruled them supported.

## Fix

Either drop the "Fictional:" prefix from the members-only seed text, or add a line to the labelling rubrics (`~/bin/label-rubric2.txt` and the Phase 23 sub-label/Door 4 rubrics) telling labellers to ignore fixture markers. The second option keeps earlier runs comparable. Test-harness only.
