priority: P2 | cluster: money

# Voting: after a group links its fund again, the voting pages don't find the old voting record

Rating: MEDIUM (Codex, first read of the voting fee gate, 11-29, finding 5; it predates that change).

How it happens: an organizer unlinks the group fund and later links the same fund again through the normal form. Linking makes a new account record. The fee rule (register F57) sees the same network and address, so the paused voting work goes on in the background. But the voting pages look the record up by the new account id: the Votes tab offers setup again, and old proposal pages fail the account-id check (`safe_governance_group` VotingSetupForm.php about line 679, ProposalController.php about line 493). Background payments can go on without their progress showing in the group.

Fix: find the existing voting record across every account record of the same fund (accounts' SameFund), keeping the current group's access checks. Test an actual unlink and relink through the forms.

Also from the same read (LOW): a member-change batch stopped because no group uses the fund keeps "Waiting for approvals"; member changes show no refusal sentence at all. Give the batch the same plain line the setup and carry-out panels now show.
