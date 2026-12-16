---
created: 2026-11-28
title: A payment marked failed is left out of the direct-payment allowance total, also when it in fact paid
area: safe_smart_accounts, DirectPaymentRule.php:231 (published alpha12)
source: a bounded read for the accounts module's wording question (11-28). From reading, no run. Not rated by a reviewer.
severity: placed by the laptop lead (11-28) with the wrong-payment items, which block at their gate; no reviewer has rated it
gate: before paying by vote goes on at any site (the allowance exists only on a fund that pays by vote, so nothing is exposed today); one line in the owner's question on what a payment's page may say
---

The total that limits what one person may pay from a group's fund without a vote leaves out payments marked failed. Where the site marked a payment failed although it paid (the cases in the accounts todos of this date), that payment is not counted, so the allowance can be passed by that amount.

To build: a payment that may have paid counts against the direct-payment allowance until it is proven failed (the same two proofs the wording question names).
