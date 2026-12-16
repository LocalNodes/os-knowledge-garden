---
created: 2026-11-25
title: Voting pages open to a site administrator outside the group; two wordings on the Voting Setup page
area: safe_governance (voting module): access to the votes list, a vote, the voting members page and Voting Setup; the Voting Setup page's text
source: the signed-in walk of 11-25 on a local build of the cut's image (lead-handoff/cut-walks/1125f-recut/admin-administrator-role/admin/06-votes.png to 09-setup.png); laptop lead, 11-25 night: "(a), (b) as a todo. Wording: todo for the module's next release, no touch now."
severity: not a leak (no name or address reaches that person); a later rule and two wording fixes
gate: none for test-network cuts
---

# 1. Who opens the voting pages

A site administrator who is in no group opens the group's votes list, a vote, the voting members page and Voting Setup. The released rule already keeps names and addresses from them (set-up details go to the group's members and the fund's approvers only), and the walk's screenshots show none. A site manager and a plain signed-in outsider are refused.

Later change, if taken up: refuse those pages to anyone who is neither a member of the group nor an approver of its fund, as the payment pages do (the owner's rule that site-wide roles do not reach into groups). It is a new rule for these pages, so it needs the laptop lead's word before it is built; beside the accounts module's change of who sends.

# 2. Wording on the Voting Setup page, for the module's next release

- The page body says "Network: Ethereum Sepolia" outside the "Technical details for other tools" part. Network names belong only inside that part.
- An administrator outside the group is told "Members you approve can now vote." The sentence is written for an organizer; someone who cannot approve should not be addressed as if they can.

Added 2026-11-28 (triage of the Gemini reads, row 22), now a LAUNCH-GATE item: a reviewer (Gemini) rates HIGH, privacy, from reading, no run, that a site manager outside the group still opens the voting members page, its withdraw step and its name lookup, which show member, organizer and proposer names (the published voting releases guard those three with the manage check); only site staff reach it, so under the staff-only rule of 2026-11-28 it blocks no pilot cut or release.
Before launch: those three pages for the group's organizers only, with a test for a site manager outside the group, two reads; review lead-handoff/chief/reviews/row9-plan-read-44.1-gemini.md (HIGH 1).
