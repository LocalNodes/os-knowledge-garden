---
title: Three direct-message privacy tests are red when the platform module is on
created: 2026-11-24
area: messages
severity: HIGH
gate: the messages module does not go into a public cut or onto a pilot site while this is open
---

# Three direct-message privacy tests are red when the platform module is on

`MessagePrivacyTest` (`localnodes_messages`) installs the messages module without `localnodes_platform`, so it has never tested the two together. With the platform module on, which is how every real site runs, three of its tests fail:

- `testOnlyThePeopleInAConversationReadIt`: a page answers 200 where 403 is expected (line 123).
- `testNoticeMailNamesOnlyTheSender`: no notice mail is sent (line 218).
- `testNoticeRecordsStayWithTheConversation`: a page answers 200 where 403 is expected (line 309).

## The runs (worker of step A, 2026-11-24)

- Main `566c046f` as is: 'OK (3 tests, 239 assertions)'.
- Main with only line 70 changed to also install `localnodes_platform`: 'Tests: 3, Assertions: 205, Errors: 2, Failures: 1.'
- Branch `step-a-hook-move` (`e7457eec`), where the test has the platform module on: the same three, at the same lines.

## Known and not known

- Just before each 200 the test asserts that the conversation's own access handler refuses the account, and that passes. A page or route answers; the conversation's access rule does not grant.
- Experiment, 13:41 to 13:52 (log: `lead-handoff/chief/reviews/step-a-hook-move-privacy-experiment.log`):
  - Line 309, from a run: a site manager and an administrator get 403 on view, edit and delete of the notice record. The first account gets 200 on a page whose final address is the sign-in page (title "Log in"), with nothing of the conversation on it. With the platform module on, the first account is not signed in when it asks. Why: not found; the platform module's sign-in hook is the suspect from reading only.
  - Line 123: not named; the test runner dropped the diagnostic output. The sign-in page for the first account is the likely 200 there too: an inference, not verified.
  - Line 218, from a run: no mail is sent. From reading: test accounts get an example.com address and the platform module's reserved-address filter drops mail to such addresses, so this looks like a test set-up effect, not a gap on a real site. Not checked: whether the platform module's mail transport alone also stops the test mailer.
  - In the experiment no page showed the message, its subject or a member's name to anyone outside the conversation.
  - Not run with the platform module on: `testWholeCopyHoldsNothingOfTheConversation`, `testDeletedConversationLeavesNoAttachment`, `MessagesOffByDefaultTest`.
- No live site has the messages module, so nothing is exposed today.

## What closes it

The cause is named by a run, the fix is on a branch with the test's module list changed to turn the platform module on (so the test covers what sites run), all of `MessagePrivacyTest` is green on that ref, and both reviewers have read it. Until then step A's hook move (`step-a-hook-move`) stays off hub main, because merging it turns the platform module on in this test.

## Closed 2026-11-24

Shown from a run to be test set-up, not a leak: the platform module blocks the first account at install, and the test reader had a reserved mail address. With the first account activated and its sign-in asserted, it is refused (403, no message text, member name or subject) on all five conversation addresses and all three notice-record admin addresses: whole `MessagePrivacyTest` plus `ExportOffByDefaultTest` `OK (11 tests, 7706 assertions)` on the branch joined with main (`step-a-hook-move`, `6f5e7914`). No assertion weakened (Codex read of the test commit). The other condition for the direct-message module joining a public cut, `2026-11-12-direct-messages-before-offered.md`, is still open.
