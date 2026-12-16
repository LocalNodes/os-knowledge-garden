# LAUNCH GATE: a members-only group's fund appears on a person's list of shared accounts only for the group's members, site staff included

Rating: HIGH from a reviewer (Gemini), a privacy finding, from reading, no run. Kept at its rating.
The rule: nobody outside a members-only group sees its fund on another person's list of shared accounts, or learns from that list who holds the fund; this holds for the site's administrator, site manager and content manager too.
Who reaches it: only a site administrator who is not a member of the group and is also one of the fund's approvers. A non-member approver without a staff role, a signed-in non-member, a signed-out visitor: none of them. So under the rule of 2026-11-28 (findings only site-wide staff can reach are launch-gate items) it blocks no pilot cut or release.
Where: the accounts module's account list, published in accounts release 1.0.0-alpha12 (not on any site; sites run alpha9).
Before launch: a test with that administrator opening another member's list, then the fix in the accounts module (the approvers' exception applies on their own list only), two reads.
The review: lead-handoff/chief/reviews/accounts-alpha12-members-only-group-funds-gemini.md (HIGH 1).
