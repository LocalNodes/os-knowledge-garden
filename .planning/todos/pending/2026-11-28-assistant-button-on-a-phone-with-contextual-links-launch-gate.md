---
created: 2026-11-28
title: With contextual links on, the phone's assistant button can hang below its own block instead of below the content
area: html/modules/custom/social_ai_indexing/css/deepchat.css
source: Codex, three reads (third pass on 6e308903f; first and second pass on 9fa726266; lead-handoff/assistant-button-on-a-phone/reviews/)
severity: LOW, unlikely (the reviewers' rating in all three; from reading, no run)
---

The closed button under 600px is placed from the content region. Where Drupal's Contextual module is on and the person may use contextual links (a staff permission; not given on a fresh pilot install), the block gets a nearer positioned wrapper and the button is placed from that instead, and could sit on content that follows it.

Proposed by the reviews: under 600px, while the button is closed, keep that wrapper from becoming the button's anchor, and add a check as a person with contextual links.
