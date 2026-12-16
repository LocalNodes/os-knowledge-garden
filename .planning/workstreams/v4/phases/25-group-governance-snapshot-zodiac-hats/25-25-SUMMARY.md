---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 25
subsystem: safe-governance-drupal
status: complete
tags: [safe_governance, safe_governance_group, gas_sponsor, localnodes_web3, v9, wrong-result, daily-check, gov-02, gov-04, gas-01, d-03, d-09, d-16, d-29, d-30, tm-138, tm-139, tm-140]
requires:
  - phase: 25-group-governance-snapshot-zodiac-hats
    provides: 25-08 relayer wrong-answer watcher and GET /events; 25-10 gas_sponsor events(); 25-11 the record's alerts field; 25-12 PassRule; 25-16 RealityModuleCodec; 25-19 GovernanceDates, RecordWriter, HostPowerCheck; 25-20 ChangesNotice::organizers(); 25-21 GovernanceUi::payment(), V1 organizer alert slot and footer; 25-23 tx_hash; 25-24 ExecutionPipeline (on_hold, escalated), execution.question_id
provides:
  - safe_governance service safe_governance.relayer_event_poller (Service\RelayerEventPoller::poll(); State key safe_governance.relayer_event_cursor), run first in hook_cron
  - safe_governance service safe_governance.alerts (Service\GovernanceAlerts shown(), nextExpiry(), escalatedFor(), find(), fromRelayer(), fromDailyCheck(); types wrong_result, escalation, resolved; sources relayer, daily)
  - safe_governance event Event\GovernanceAlertEvent (NAME safe_governance.alert; types answer_challenged, escalation_needed, resolved, wrong_final, cap_reached, daily_mismatch)
  - safe_governance service safe_governance.wrong_answer_check (Service\WrongAnswerCheck enqueueDue(), check(), lastResult(), cursor(); RESULT_OK, RESULT_NOTHING, RESULT_MISMATCH, RESULT_FAILED; State key safe_governance.daily_check_last_run; key-value collection safe_governance.daily_check)
  - safe_governance queue safe_governance_daily_check (Plugin\QueueWorker\WrongAnswerCheckWorker), queued by hook_cron once a day after 06:00 site time
  - SafeGovernanceInterface::getAlerts(), setAlerts(); ExecutionPipeline::questionIdFor(); GovernanceDates::isSameDay()
  - ExecutionPipeline holds a payment escalated while the relayer's escalation alert stands (orchestrator ruling, 25-24 answer 3 (b))
  - safe_governance_group service safe_governance_group.alert_text (AlertText build(), text(), dailyLine(), nextExpiry())
  - safe_governance_group subscriber safe_governance_group.organizer_alert_mailer (EventSubscriber\OrganizerAlertMailer); hook_mail keys wrong_result, escalation, daily_mismatch
  - V1 wrong-result alerts first among the organizer alerts, the daily check line after the organizer footer; V2 alerts between "what it does" and Details
  - gas_sponsor_fixture scenarios events_challenged, events_escalation, events_resolved (synthetic); EVENT_KEY, EVENTS_KEY, EVENTS_AT, EVENTS_DEADLINE, CHALLENGE_HASH
  - localnodes_web3_mail_alter() (fresh3, HOLD)
affects: [25-26 (relayer events feed is now read by Drupal), 25-27 (live judge: a challenged answer reaches organizers; the daily check on a live chain), 25-28 (HOLD list gains two fresh3 commits; lane and new sites reinstall safe_governance only for earlier fields, none added here), 25-29 (a11y over V9 alerts, the daily line and the emails)]
tech-stack:
  added: []
  patterns:
    - an event feed read after a stored cursor, the cursor written only after the page's alerts are saved; each alert keeps the event ids it holds, so a re-read adds nothing and tells nobody twice
    - a daily chain check queued once per site-time day and run by a queue worker, so cron-driven tests never read the chain by surprise
    - one text builder for the page alerts and the emails, with the reader's timezone passed in
key-files:
  created:
    - repos/safe_governance/src/Event/GovernanceAlertEvent.php
    - repos/safe_governance/src/Service/GovernanceAlerts.php
    - repos/safe_governance/src/Service/RelayerEventPoller.php
    - repos/safe_governance/src/Service/WrongAnswerCheck.php
    - repos/safe_governance/src/Plugin/QueueWorker/WrongAnswerCheckWorker.php
    - repos/safe_governance/tests/src/Kernel/RelayerEventPollerTest.php
    - repos/safe_governance/tests/src/Kernel/WrongAnswerCheckTest.php
    - repos/safe_governance/modules/safe_governance_group/src/AlertText.php
    - repos/safe_governance/modules/safe_governance_group/src/EventSubscriber/OrganizerAlertMailer.php
    - repos/safe_governance/modules/safe_governance_group/tests/src/Kernel/OrganizerAlertTest.php
    - repos/gas_sponsor/tests/src/Kernel/EventsScenariosTest.php
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/GovernanceMailFooterTest.php
  modified:
    - repos/safe_governance/safe_governance.module
    - repos/safe_governance/safe_governance.services.yml
    - repos/safe_governance/src/Entity/SafeGovernance.php
    - repos/safe_governance/src/Entity/SafeGovernanceInterface.php
    - repos/safe_governance/src/Service/ExecutionPipeline.php
    - repos/safe_governance/src/Ui/GovernanceDates.php
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.module
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.services.yml
    - repos/safe_governance/modules/safe_governance_group/src/Controller/VotesController.php
    - repos/safe_governance/modules/safe_governance_group/src/Controller/ProposalController.php
    - repos/gas_sponsor/tests/modules/gas_sponsor_fixture/src/FixtureSponsor.php
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/localnodes_web3.module
decisions:
  - "Alerts live on the voting record's existing alerts field (25-11), one per Reality question, keyed by the question id, with the mirrored proposal id (0 when the group never voted on it). No alerts field on governance_proposal: one place to read, and V2 filters by proposal. Core stores only an unlimited map item's 'value' key in its own table, so each alert is kept under 'value'."
  - "The daily check's result (at, result, block cursor, questions still open) is kept in key-value collection safe_governance.daily_check, not on the record: a record save makes a revision, and a daily revision would bury the rules history (TM-94). V1 is uncached for organizers, and the check invalidates the record's tags."
  - "The claimed payment (D-29) is named only when the question's hash matches a payment the group knows: the proposal's own stored question id first (no read), else the question id worked out for each of the group's payments under that proposal id (ExecutionPipeline::questionIdFor, one minimum-bond read). The daily check has the question text, so it compares the hash directly. A question about a proposal the group never voted on names nothing."
  - "Relayer events: answer_challenged opens an alert (news once; repeated challenges at higher bonds fold in silently); escalation_needed and wrong_final make it the escalation variant (news each time); resolved makes it the success variant for 7 days (no email); cap_reached for a known group is dispatched with no alert (V1's live fee-limit alert shows it); send_stuck and low_balance are the steward's and are ignored here."
  - "Orchestrator ruling 25-24 answer 3 (b): ExecutionPipeline::safetyCheck() holds a payment escalated, not on_hold, while the record has the relayer's escalation alert for its question; a resolved event lets it go back to on_hold or the safety check as the chain reads."
  - "The daily check runs through a queue (safe_governance_daily_check): cron queues every ready record once per site-time day after 06:00, so existing cron-driven tests never read the chain by surprise. Finalized questions are compared once, then dropped, so a wrong answer that became final between checks is still reported."
  - "Mail footer: the generic module ends its emails with 'Sent by <site>'. On a LocalNodes site, localnodes_web3_mail_alter() takes that line out, because the LocalNodes mail template (22.1-07) already prints 'Sent by <community> · a community on LocalNodes' under the card, once (Board 9, 23-13 T-5). The plan said append; appending would print the footer twice (see deviation 3 and question 1)."
metrics:
  duration: "2026-11-08, one executor, about 16:55 to 18:35 MST"
  completed: 2026-11-08
actuals:
  tokens: 60000
  tasks: 3
  commits: 2  # fresh3 code commits (HOLD); module_commits counts the module repos; the docs commit follows
plan_head_before: "fresh3 ea01c7cc; safe_governance c079a02; gas_sponsor 0ddeaaa"
plan_head_after: "fresh3: the docs commit that adds this SUMMARY (code c7026948); safe_governance a3a6165; gas_sponsor 019203e"
module_commits: 10
requirements-progress: "GOV-04 advances: a wrong vote result reported on the public record reaches the group's organizers within a cron minute, and the daily check compares the chain with the group's own vote without trusting the relayer. GOV-02 and GAS-01 advance through the relayer's events (the community's sponsor challenging). Not marked complete: the live judge (25-27) remains, and the lane may run only the ROADMAP verb."
---

# Phase 25 Plan 25: Wrong-Result Alerts and the Daily Check (V9) Summary

When someone reports a vote result that doesn't match the group's vote, the community's relayer challenges it within a minute (25-08); now Drupal reads the relayer's event feed every cron minute and every organizer of the group gets an email in their own timezone and a danger alert on the Votes tab and the proposal's page. Once a day after 06:00 site time the site also checks every open question the group's module asked against the group's own vote, trusting no relayer, and shows organizers "Checked today at 6:00 AM MST: …" or raises the same alert. Members see none of it.

## Where the work landed

Code is in safe_governance `1.0.x` and gas_sponsor `1.0.x` (not pushed), plus two fresh3 commits for localnodes_web3, which join the 25-28 HOLD list. repos/siwe_login, repos/safe_smart_accounts, repos/group_treasury and the relayer were not touched.

**Precondition.** Phase 21 is ticked in ROADMAP (line 69, completed 2026-11-08).

| Work | RED | GREEN |
|---|---|---|
| gas_sponsor fixture: events_challenged, events_escalation, events_resolved | gas_sponsor f500b3b | 019203e |
| Task 1 (tracer): relayer event, alert, email to every organizer, V1 and V2 | safe_governance 01f319e | e9978c6 |
| Task 2: the daily wrong-answer check | 27adc08 | 078cfdc |
| Task 3: variants, the daily line, the relayer's escalation (ruling) | 59305d8 | d64b2a5 |
| Follow-up: a challenge after an escalation stands the alert down | cc89487 | a3a6165 |
| Task 3: localnodes_web3 mail footer (fresh3, HOLD) | fresh3 1fa1ccfc | c7026948 |

## What was built

**Task 1, the tracer.** RelayerEventPoller reads `events($cursor)` (at most 10 pages of 100 a run), finds the group by chain id, fund address and module, folds each event into the record's alerts, saves the changed records through RecordWriter, then stores the cursor, then dispatches one GovernanceAlertEvent per piece of news. OrganizerAlertMailer sends one email to each organizer (admin and group manager roles, ChangesNotice::organizers()) with the times in the organizer's timezone, else the site's. AlertText words the alerts once for the page and the mail. V1 shows them first among the organizer alerts; V2 between "what it does" and Details; never `role="alert"`; the V2 cache is at most an hour while an alert shows (a correction leaves after 7 days, and "today" turns into a date). Tracer gate: RelayerEventPollerTest 8 OK and OrganizerAlertTest 2 OK re-run after GREEN; the full safe_governance suite 588 OK.

**Task 2.** WrongAnswerCheck reads `LogNewQuestion` logs on the registry's Reality.eth with topic2 = the group's module, in ranges of at most 2,000 blocks from the stored cursor (the first check looks back 7,200 blocks; at most 60 ranges a day), keeps every question until it is final, reads `getFinalizeTS`, `isFinalized` and `getBestAnswer` for each, and compares with the relayer's rule computed from the mirror and PassRule. It never calls the sponsor (the class has no sponsor dependency).

**Follow-up (advisor review before hand-back).** The relayer's README says a limit that frees up lets the next tick challenge, so an answer_challenged after an escalation_needed on the same question means the community challenged again. The alert now goes back to the challenge variant (no email), and the payment goes back to on_hold instead of staying escalated. hook_cron also catches a failure to queue the daily check, so the member batches still queue.

**Task 3.** The escalation variant ("Action needed: a vote result in ‹group›", the deadline as Time or Short in each reader's timezone), the resolved success alert for 7 days and no email, the "never voted on" variant with "Open votes", the daily-mismatch email, the daily line, the relayer's escalation mapped to escalated, and the LocalNodes footer through localnodes_web3.

## Tests and checks

All PHPUnit runs used `DDEV_NETWORK=ddev-fresh3-p25_default`, `DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p25-built` and `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1`.
- safe_governance with its submodule: OK, 609 tests at a3a6165 (578 at c079a02; +10 RelayerEventPollerTest, +12 WrongAnswerCheckTest, +9 OrganizerAlertTest), 17,451 assertions. 608 OK, 17,424 assertions, at d64b2a5, before the follow-up pair.
- gas_sponsor: OK, 78 tests, 820 assertions (71; +7 EventsScenariosTest).
- localnodes_web3: OK, 24 tests (22; +2 GovernanceMailFooterTest).
- JavaScript (`node --test repos/safe_governance/tests/js/*.test.mjs`): 67 pass, 0 fail (no JS changed).
- phpcs (Drupal, DrupalPractice; php, module, inc, install, yml, twig, js) over safe_governance, gas_sponsor and the localnodes_web3 files: no output. phpstan level 6 with each module's phpstan.neon: no errors.
- `bash scripts/ci/check-web3-gates.sh`: clean.
- Acceptance: RelayerEventPoller::poll() stores the cursor after the save loop and before dispatching; WrongAnswerCheck has no sponsor; `grep -rn "LocalNodes" repos/safe_governance --include=*.php --include=*.twig --include=*.yml` prints nothing outside tests/ (the hits are 25-21's GovernancePagesTest platform_name cases and GuardTest's planted fixtures, both older than this plan).

## TDD gate compliance

- gas_sponsor RED f500b3b: 5 errors and 1 failure (missing constants; the unreachable feed answered empty).
- Task 1 RED 01f319e: the poller test errored on the missing event class, the organizer test on the missing service.
- Task 2 RED 27adc08: every case errored on the missing WrongAnswerCheck class (run before the class was written).
- Follow-up RED cc89487: testChallengeAfterEscalationStandsDown failed on the alert type (escalation instead of wrong_result).
- Task 3 RED 59305d8: testDailyCheckLine and testRelayerEscalationHoldsThePaymentEscalated failed. The other six new OrganizerAlertTest cases passed at RED, for a stated reason: AlertText and the mailer had to word every variant in Task 1, since the relayer feed carries all event types and the tracer's alert builder is shared. fresh3 RED 1fa1ccfc: the alter case failed; the "untouched" case passed trivially (no alter yet).

Test edits after a RED commit, none weakening an assertion: the poller test keeps the module's log channel directly (the factory logger saw nothing); the organizer test also asserts members and the recipient get no email, and checks "no distribution words" as 'a community on' instead of the brand name (the acceptance grep); the daily test asks its second hash question after the first check's last block and empties the queue before the cron case; renames and doc lines for phpcs.

## Deviations from Plan

**1. [Rule 3] No alerts field on governance_proposal; the daily result is not a record field.** The plan's interface list names an alerts field on both entities; only the record has one (25-11). Every alert is kept on the record with its proposal id, and V2 filters. The daily result lives in key-value storage, so the rules record doesn't gain a revision every day. No schema change, so no reinstall is needed for this plan.

**2. [Rule 3] Alerts kept under 'value'.** Core's own-table storage for an unlimited map field writes only the item's 'value' key; without wrapping, every alert came back empty.

**3. Mail footer: removed on LocalNodes instead of appended.** The plan says localnodes_web3 appends " · a community on LocalNodes". Since 22.1-07 every LocalNodes mail is wrapped in the LocalNodes template, whose footer under the card is already "Sent by ‹community› · a community on LocalNodes", and Tom's Board 9 ruling (23-13 T-5, OrganizerWelcomeFooterTest) is one footer, under the card, never inside it. Appending would print it twice. symfony_mailer's legacy builder does call hook_mail_alter (LegacyEmailBuilder line 145), so the alter takes the generic line out and the template's footer stands. Question 1 below.

**4. Files outside the plan's list.** GovernanceAlerts (the alert book), AlertText (the shared wording), WrongAnswerCheckWorker (the daily queue), GovernanceDates::isSameDay(), ExecutionPipeline::questionIdFor() and the escalation mapping in its safetyCheck() (the 25-24 ruling), SafeGovernance get/setAlerts(), gas_sponsor's EventsScenariosTest. VotesController and ProposalController were in the plan.

**5. The daily check runs from a queue.** The plan says "called from hook_cron under the once-a-day rule"; cron queues it under that rule and a queue worker runs it, so the 06:00 rule holds and cron-driven tests elsewhere never read the chain.

**6. The fixture's feed fails where status() fails.** gas_sponsor_fixture events() now throws in unreachable and not_set_up, as status() does; every other non-feed scenario still answers an empty feed (a read), so existing cron-driven tests see no change.

## Copy with no UI-SPEC source (flagged)

- A wrong "no" or "invalid": "It claims the vote didn't approve the payment, which doesn't match the vote."
- A claimed payment in a currency the network list doesn't name: "It claims the vote approved a payment to ‹name›, which doesn't match the vote."
- Daily-check finding (nobody challenged it): "‹claim› The daily check found it at ‹time›, and it hasn't been challenged. Tell whoever looks after your community's site now."
- Escalation with no group proposal: "The community can't keep challenging a wrong vote result."; with an unknown payment: "… money could leave the group fund."; for a wrong "no": "… the payment the group voted for won't go out."
- wrong_final: "The wrong result for “‹title›” was accepted. Unless the group fund's approvers stop it before ‹time›, ‹amount› could leave the group fund. Tell whoever looks after your community's site now, so they can help you stop it." (and "soon" without a time; a wrong "no": "… The payment the group voted for can't go out this way. Tell whoever looks after your community's site.")
- Resolved with no group proposal: "The wrong vote result was corrected. No money moved."
- A daily line from an earlier day: "Checked ‹Nov 8, 6:00 AM MST›: …"; "couldn't run today" shows only on the day it failed.

## Threat model

- TM-138: the relayer feed every minute plus an independent daily check that reads the chain and the group's own vote (no relayer call, no relayer data); a wrong answer final since the last check is still found.
- TM-139: emails go only to the group's admin and group manager roles; the page alerts and the daily line render only with the manage permission (tests: members, the recipient and non-organizers get nothing).
- TM-140: titles go into the copy as escaped placeholders; the plain-text mail turns entities back into text.

## Threat Flags

None: no new route, no new endpoint. The relayer feed and the chain reads were already in the threat model.

## Hand-offs

- **25-27:** the live judge can check that a challenged answer reaches organizers within a minute and that the daily check reads the judge group's module (its short timeout means questions finalize between checks; the check compares them once).
- **25-28:** add fresh3 1fa1ccfc and c7026948 to the HOLD list (localnodes_web3 now names safe_governance_group mail keys).
- **25-29:** a11y over the V9 alerts (no role on load, the link), the daily line and the warning, and the emails' plain text.

## Open questions

1. **Mail footer on LocalNodes.** Options: (a) as built, localnodes_web3 removes the generic line and the LocalNodes template's footer is the only one; (b) the plan's append, which shows the footer twice on every LocalNodes site; (c) the generic module drops its own footer line and leaves footers to each site's mail theme. Recommendation: (a).
2. **The flagged copy above.** Options: (a) accept; (b) other wording. Recommendation: (a).
3. **cap_reached.** It is dispatched as an event with no alert and no email, because V1's fee-limit alert reads the sponsor's live status. Options: (a) keep; (b) a V9-style organizer email when the relayer's limit stops a group's send. Recommendation: (a).

## Self-Check

Self-Check: PASSED. The safe_governance commits 01f319e, e9978c6, 27adc08, 078cfdc, 59305d8, d64b2a5, cc89487 and a3a6165 are ancestors of 1.0.x HEAD a3a6165; gas_sponsor f500b3b and 019203e of 1.0.x HEAD 019203e; fresh3 1fa1ccfc and c7026948 of lane main. Both module working trees are clean. All twelve created files exist. repos/siwe_login, repos/group_treasury and repos/safe_smart_accounts have no changes from this plan. Not touched: 25-ORCH-INBOX.md, the 25-27/28/29 plans, .planning/config.json, tests/e2e/fork/forks.json, docker-compose.yaml, STATE.md; the only state tool run was roadmap.update-plan-progress 25.
