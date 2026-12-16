priority: P3 | cluster: voting
created: 2026-11-28
title: An old held set-up step can block a new voting set-up for the same fund for good
area: localnodes_web3, MembersOnlyWait::goneHoldsSetupOfFund() (MembersOnlyWait.php around line 772), SetupApprovalLock
source: Codex twice on held-steps-follow-the-step 26a023d8d (MEDIUM unlikely; LOW unlikely). From reading. Launch gate (R7: members-only only).

How: a members-only group's set-up step is held when the group lets its fund go; a maintainer removes that abandoned voting record; an open group starts a fresh set-up for the fund. Its messages, approval and restart are refused, because the check looks at every old set-up mark of the fund, not the current set-up's.
Fix proposed: check the current set-up's identity; keep the abandoned step refused for good.
