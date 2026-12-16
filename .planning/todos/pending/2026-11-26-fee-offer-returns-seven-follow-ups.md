---
created: 2026-11-26
title: "Cover the fee yourself" returns: seven follow-ups from its reads
area: safe_smart_accounts, group_treasury (the payment page and its answers)
source: Codex twice and a scoped confirm on the fee offer's return, 11-26; none fixed in that change. Detail with the lane's notes (not in the repository).
severity: two MEDIUM (one rated unlikely), three LOW, two unverified (from reading)
gate: items 1 and 2 before a real-money network; the rest none
---

1. MEDIUM, unlikely: who may read a payment's stored approvals follows the same rule as the payment's details, whatever the fee coverage. To be settled with the accounts module's readers rule.
2. MEDIUM: the fee offer is shown only to someone who may carry out the payment; a site administrator outside the group is not offered it.
3. LOW: one test checks the payment's state where it should render the page and assert the Send button and the fee line.
4. LOW: the refusal test compares status and body only; also assert headers and cache data, and one more caller kind.
5. LOW: the payment page's words differ in small ways from the approved one-door screen for it; align them or name each.
6. Unverified, from reading: a rendered payment page may show an old covered or not-covered answer until its cache clears; tie the page to the fee account's status.
7. From the canvas proof: the ordinary member's line on a payment whose fee is not covered does not say it waits for the fee account, as the approved screen's note asks; needs one new sentence from the laptop lead.
