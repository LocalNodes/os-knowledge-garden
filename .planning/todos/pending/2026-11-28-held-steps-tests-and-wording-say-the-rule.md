priority: P3 | cluster: voting
created: 2026-11-28
title: The held-steps tests and texts should prove and say the rule itself
area: localnodes_web3 tests/src/Kernel/PublicVotesTest.php (set-up route test around line 2078, approval entry test around 2050), MembersOnlyWait.php comment around line 84; commit subjects 158d8af2f, c1b769bbc, 7ec1308b3
source: Codex twice on held-steps-follow-the-step 26a023d8d, LOW, from reading.

- The set-up route test uses a record that the approval route already refuses, so it can pass without proving that a usable approval stores nothing. Use an approving record with a valid signature and an expired restart; assert nothing is stored.
- Removing the newer group's relationship delete hook (localnodes_web3_group_relationship_delete) would not be caught: the installed Group 2.3.2 uses group_content. Add a test for the newer entity name.
- Two commit subjects say a deleted group's steps stay held (the rule: dropped); one and a comment describe the "mark" rather than the rule. Fix in the comments pass before the branch is ever released.
