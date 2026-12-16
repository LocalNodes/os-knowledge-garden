priority: P3 | cluster: voting
created: 2026-11-28
title: The sentence that held steps will go out when a group turns public can be missing before Save
area: localnodes_web3.module (group edit form, around line 480), MembersOnlyWait::holdsSteps() (around line 433)
source: Codex twice on held-steps-follow-the-step 26a023d8d (MEDIUM; LOW). From reading; the page was not looked at in a browser. Launch gate (R7).

The words are the laptop lead's, exactly: "Steps your group held while it was members-only will now be carried out and become public." Two gaps: it is hidden while members-only is still selected on the form, and held set-up or batch work counts only after the voting worker has recorded its hold, so before that worker's first run an organizer can turn the group public without the sentence.
Fix proposed: show the stock message whenever the saved group is members-only and has work held by the rule, including work the worker has not reached yet.
