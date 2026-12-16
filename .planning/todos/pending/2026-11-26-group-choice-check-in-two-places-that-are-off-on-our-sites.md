---
created: 2026-11-26
title: The group choice's access check in two places that are off on our sites
area: patches (Open Social, through our patch `social-group-choice-checks-access`)
source: Codex twice on the group choice patch, 11-26
severity: LOW (the reviewers' rating: inactive on our sites)
gate: before either feature is switched on at any site
---

The rule "the group choice on a content form checks the visitor's access to the group" is applied in the two places our sites use. Two further places are not covered because the features are off here: posting one item in several groups (off by default) and the book module's form (module not on). Before either is switched on: extend the patch and its test to them. The reviews also asked for a test of the form's own choices on its own; that was added in the patch's fix round.
