# A second recipient cannot open the page of their own notice

gate: next cut after the notifications fix

When a notice is addressed to several members and goes only to the notification list (not also by email), the first recipient can open the notice's own page and the others are refused. They still see it in their notification list. Members on the live sites can meet this until it is fixed. It was like this before today's notifications fix; that fix left it as it was, because it only narrows who can open a notice.

The fix is its own small change on a branch from main: a recipient is allowed only when the notification list is the notice's only destination; otherwise our rule stays neutral, so the related item's own access check still decides. Two tests that fail first: every recipient of such a notice can open it; a recipient who has since been removed from a hidden group cannot open a notice about a topic there.

Both reviewers read it before it merges, because it widens access. A first attempt (local branch `notifications-recipient-2-round`, `45d4e009`, worktree `profile-stream-guard`) allowed every recipient of every personal notice; Codex's confirm read found that this would let a removed member open such a notice (`lead-handoff/chief/reviews/notifications-recipient-2-45d4e009-codex-confirm.md`).
