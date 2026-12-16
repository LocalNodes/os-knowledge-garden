priority: P2 | cluster: voting

# Voting: the Votes tab shows no group header

Seen 2026-11-29 in the existing-site leg (installed on hub main 13f0cceee, started on accounts 48836a8, fund 42ff989 and voting 7702e3f): `/group/1/votes` has no group header, for the member and the organizer, at desktop and phone width. The sidebar shows the page title "Votes" where the group's header stands on the Fund tab. The leg wrote BROKEN LOOK for all four. Screens: `~/executor-runs/fee-not-in-use/walk-exactset/money-exactset-1129-4b97a15/existing-site/member-group_1_votes.png` and the three others beside it.

Reproduced on the published baseline, 2026-11-29: the same leg and pages on hub main 13f0cceee alone (voting 1.0.0-alpha5 as on drupal.org, read back from the image) give the same four BROKEN LOOK lines. Screens: `~/executor-runs/fee-not-in-use/feasibility/alpha5-votes-1129-13f0cce/existing-site/`. So it is older than the candidate, not made by it.

Fix: show the Votes page in the group's frame, as the Fund tab and a group's payment page are (fund a816d38).
