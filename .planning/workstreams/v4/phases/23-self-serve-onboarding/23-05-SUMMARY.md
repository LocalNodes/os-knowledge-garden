---
phase: 23-self-serve-onboarding
plan: 05
subsystem: content-takedown
status: complete
completed: 2026-11-08
tags: [drupal, form-api, flood, honeypot, symfony-mailer, access-check, kernel-test]

requires:
  - phase: 23-01
    provides: "the approved 23-UI-SPEC.md (sections 10 and 11, the report notification mail table)"
  - phase: 22.1 (plan 07)
    provides: "the LocalNodes mail wrapper that every Drupal mail renders in"
provides:
  - "Report a problem with this page: link in the Source box of imported pages only, a public report form, a thank-you page, and one mail per steward, group manager and host"
  - "Takedown: /node/{id}/takedown confirmation that unpublishes (new revision, nothing deleted) for page editors, site managers and the page's group managers; 403 for everyone else"
  - "ReportAudience service (is the page imported, who are its stewards) and TakedownAccessCheck, shared by the form, the mail and the route"
  - "ReportProblemTest (group phase23, 14 tests, 592 assertions)"
affects: [23-08, 23-21, 23-22, 23-23, 23-26]

requirements-completed: [ONB-05, PLACE-01]

actuals:
  tokens: 16300      # chars/4 over the added lines of the first 3 code commits (about 65,300 chars); the two small fixes and the SUMMARY are not counted
  tasks: 2
  commits: 5         # MEASURED: git rev-list --count 8c8b47f..HEAD gives 8: this plan's 5 test/feat/fix commits listed below, its first SUMMARY commit (934b649), and 2 docs commits from other sessions that landed on the lane meanwhile (44ab2ad, 7414616)
plan_head_before: 8c8b47f624fb970878d17fb27e45af93f6c40273
plan_head_after: 10e14514a713866383faf38caa82e48c2b6f7a7b

key-files:
  created:
    - html/modules/custom/localnodes_import/src/Form/ReportProblemForm.php
    - html/modules/custom/localnodes_import/src/Form/TakedownConfirmForm.php
    - html/modules/custom/localnodes_import/src/Controller/ReportSentController.php
    - html/modules/custom/localnodes_import/src/Service/ReportAudience.php
    - html/modules/custom/localnodes_import/src/Access/TakedownAccessCheck.php
    - html/modules/custom/localnodes_import/templates/localnodes-import-report-mail.html.twig
    - html/modules/custom/localnodes_import/js/report-sent.js
    - html/modules/custom/localnodes_import/tests/src/Kernel/ReportProblemTest.php
  modified:
    - html/modules/custom/localnodes_import/localnodes_import.routing.yml
    - html/modules/custom/localnodes_import/localnodes_import.services.yml
    - html/modules/custom/localnodes_import/localnodes_import.module
    - html/modules/custom/localnodes_import/localnodes_import.libraries.yml
    - html/modules/custom/localnodes_import/templates/localnodes-import-source-box.html.twig
    - html/modules/custom/localnodes_import/src/Entity/ImportItem.php
    - html/modules/custom/localnodes_import/js/web.js
    - html/modules/custom/localnodes_import/css/import.css

key-decisions:
  - "Copy comes from the approved UI-SPEC, not the plan text where they differ: mail subject 'A page was reported on <community name>', safe button 'Keep page published', flood sentence 'Too many reports from this connection. Wait a while, then try again.', takedown body and done message as in section 11"
  - "The route placeholder is {topic}, not {node}, with the same public paths (/node/123/report-problem, /node/123/takedown): Open Social treats a route with a node parameter as that node's page (the refresh route's own comment). Route names are as the plan says"
  - "The report form's thank-you is a redirect to /node/{id}/report-problem/sent, so its h1 is 'Report Sent' and focus starts there; the alert is the status message the form leaves, and nothing the reporter typed is shown back"
  - "The report route requires view access to the page (_entity_access topic.view), so an anonymous visitor cannot learn a private page's title by guessing ids. A page that is unpublished or private to its group gives a 403 on the report route"
  - "'Is this page imported' is one predicate (ImportItem::IMPORTED_OUTCOMES, used by the Source box query and ReportAudience::isImportedPage), so the link, the report route and the takedown route cannot disagree"
  - "The takedown route is also limited to imported pages (404 otherwise), after the access check"
  - "Group managers are the members holding '<group bundle>-group_manager' (flexible_group-group_manager on Open Social). The account that created a group holds that role, so it is a recipient and a steward"
  - "A filled honeypot gets the normal thank-you and redirect, sends nothing, logs nothing (spec: a bot learns nothing); the attempt still counts against the flood limit"
  - "Mail: legacy hook_mail (key report_problem) rendered through a Twig template whose variables are escaped; the contact address is printed in the body, not set as Reply-To. The mail renders in the LocalNodes wrapper because every symfony_mailer message does"

patterns-established:
  - "One shared predicate or service for 'who is this about' (ReportAudience) used by form, mail and access check"
  - "Kernel mail tests for localnodes_import: dblog + symfony_mailer + symfony_mailer_test in $modules, the watchdog table installed in setUpBeforeImporter(), the localnodes_stock_email_test theme from localnodes_platform as default theme"

coverage:
  - id: D1
    description: "Every imported page's Source box links to /node/{id}/report-problem; a page that was not imported has no link and the report route is a 404"
    requirement: ONB-05
    verification:
      - kind: integration
        ref: "ReportProblemTest::testReportReachesStewardOrganizerAndHostThenTakedownUnpublishes, ::testNonImportedPageHasNoLinkAndNoReportRoute"
        status: pass
    human_judgment: false
  - id: D2
    description: "An anonymous report with a reason (details and address optional) mails every active site manager, the page's group managers and the host address, once each, with links to the page and to the takedown confirmation"
    requirement: ONB-05
    verification:
      - kind: integration
        ref: "ReportProblemTest::testReportReachesStewardOrganizerAndHostThenTakedownUnpublishes, ::testReasonOnlyReportIsAccepted, ::testPageInNoGroupGoesToStewardsAndHost, ::testNoHostSettingStillMailsStewardsAndWarnsOnce, ::testDuplicateReportsAreDeliveredSeparately"
        status: pass
      - kind: e2e
        ref: "live DDEV site fresh3-p23: curl anonymous GET and POST of /node/1/report-problem, then the message in Mailpit (LocalNodes wrapper marker, escaped details, both links)"
        status: pass
    human_judgment: false
  - id: D3
    description: "Takedown unpublishes for editors, site managers and group managers; members and anonymous visitors are refused; after takedown an anonymous visitor cannot see the page; nothing is deleted; an already unpublished page changes nothing and says so"
    requirement: ONB-05
    verification:
      - kind: integration
        ref: "ReportProblemTest::testReportReachesStewardOrganizerAndHostThenTakedownUnpublishes, ::testTakedownConfirmationCopy, ::testTakedownOfAnAlreadyUnpublishedPageChangesNothing"
        status: pass
    human_judgment: false
  - id: D4
    description: "Spam and privacy: 5 reports an hour per network address, a honeypot, validation messages from the spec, reporter text escaped in the mail, and no log record holding the reporter's address or words"
    requirement: ONB-05
    verification:
      - kind: integration
        ref: "ReportProblemTest::testFloodLimitStopsTheSixthReport, ::testHoneypotDropsTheReportSilently, ::testValidationMessagesAndNothingSent, ::testReporterTextIsEscapedInTheMail, ::testTheLogNeverHoldsTheReportersAddressOrWords"
        status: pass
    human_judgment: false
  - id: D5
    description: "The 'Sending...' state of the Send report button and the screen-reader and keyboard passes for sections 10 and 11"
    verification: []
    human_judgment: true
    rationale: "Needs a real browser; the axe, keyboard-only and screen-reader pass for Phase 23 screens belongs to the 23-22 recording. The 'Sending...' state (spec UI Considerations) is not built in this plan"

duration: 1h 50m
---

# Phase 23 Plan 05: Report a problem and takedown Summary

**A rights holder can report any imported page from its Source box with no account and no puzzle, the community's site managers, the group's organizers and the host get one mail each with a link to a takedown screen, and one confirmed click hides the page without deleting it.**

## Performance

- **Duration:** about 1h 50m
- **Tasks:** 2 (tracer, then edge cases and spam)
- **Commits:** 5 (test, feat, test, fix, test) plus the SUMMARY

## Accomplishments

- **The link.** `report_url` goes to the Source box from `localnodes_import_node_view()`, so it appears exactly where the box does (imported Topics) and nowhere else.
- **The form** (`ReportProblemForm`, `/node/{topic}/report-problem`): four radios, no default; details and email optional; honeypot; core flood control; the spec's messages. On submit: one dblog notice (node id and reason key), one mail per recipient, status message, redirect to `/report-problem/sent`.
- **The mail** (`localnodes_import_mail()`, template `localnodes-import-report-mail.html.twig`): subject "A page was reported on ‹community›", the page, the reason, details or "none", the reporter's address when given, a "Review the page" button and an "Unpublish this page" link. Reporter text goes through Twig auto-escaping; the live check showed `<b>` arrive as `&lt;b&gt;`.
- **The takedown** (`TakedownConfirmForm`, `/node/{topic}/takedown`): the spec's question, body and buttons, "Keep page published" first with autofocus. On confirm: new revision with a log message, `status = 0`, a notice with the user id and node id, the spec's done message. Access is re-checked on submit.
- **The access rule** (`TakedownAccessCheck`): can update the page, or site manager, or manager of the page's group. A plain member and anonymous get access denied (Open Social turns the anonymous 403 into a redirect to sign-in; live check: 307).

## Task Commits

1. **Task 1 test (RED):** `6c1299b` test(23-05): a report on an imported page reaches the steward, organizer and host, and the takedown unpublishes it
2. **Task 1 feat (GREEN):** `539a362` feat(23-05): report a problem on imported pages, with a takedown that unpublishes
3. **Task 2:** `627f85a` test(23-05): flood, honeypot, duplicate report, already unpublished, no group, no host, non-imported page, log hygiene
4. **Fix:** `a4572d2` fix(23-05): the thank-you page is invalidated when import rows change
5. **Fix:** `10e1451` test(23-05): the Source box test no longer counts the report link as an attribution link

## Verification

- `DDEV_NETWORK=ddev-fresh3-p23_default DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p23-built scripts/run-phpunit.sh --filter ReportProblemTest html/modules/custom/localnodes_import`: **OK (14 tests, 592 assertions)**.
- `node scripts/check_copy_rules.mjs`: **71 files, 327 strings, 0 findings**.
- Whole module, `scripts/run-phpunit.sh html/modules/custom/localnodes_import` (same two environment variables, run in the background because it takes over 15 minutes): **297 tests, 7361 assertions, 1 failure**. The one failure was `ProvenanceTest::testUnrecognisedTextOnAWebTopicIsNotShown`, caused by this plan: it counted every `<a>` in the Source box and the new report link is a second one. Fixed in `10e1451`; `--filter ProvenanceTest` then gave **OK (13 tests, 458 assertions)**. The whole module was not run a second time, so the other 296 tests passed before the fix and the fix touched only that test.
- Live check on the lane's DDEV site (after `ddev drush cr`): imported page shows the link; `/node/1/report-problem` 200 with the h1 "Report a Problem with This Page" and the fields reason, details, contact_email and the website trap; anonymous POST gave 303 to `/report-problem/sent` ("Report Sent", the thank-you sentence); Mailpit held the mail to the site manager in the real LocalNodes wrapper (`<!-- localnodes-email -->`, "Hi ‹name›,", footer "Sent by LocalNodes · a community on LocalNodes") with absolute links to `/node/1` and `/node/1/takedown`; the dblog held the one notice (page 1, reason owner) and one warning (no host address set). No takedown POST was driven live (it needs a signed-in session); the Kernel test covers it.

## Deviations from Plan

**1. [Spec over plan] Copy follows the approved UI-SPEC.** The plan text and the spec differ in four strings (mail subject, safe button, flood sentence, and the spec's richer takedown body). The plan's objective says copy comes from the approved spec, so the spec won. No behaviour changed.

**2. [Rule 1/2 - Security] Report route requires view access to the page.** The plan says only `_access: TRUE`. With that, anyone could read a private group page's title ("Tell us what's wrong with ‹title›") by guessing node ids. The route now uses `_entity_access: topic.view`. Cost: a rights holder can only report a page they can see, which is the case the link serves.

**3. [Rule 3 - Blocking] Route parameter named `{topic}`** (not `{node}` as the plan's path text), same public URL. See key-decisions.

**4. [Addition] Thank-you page and its controller/route** (`localnodes_import.report_sent`, `ReportSentController`, `report-sent.js`): the spec asks for an "h1 Report Sent" and focus on it, which a rebuilt form cannot give with Open Social's route-title h1.

**5. [Addition] Services** `localnodes_import.report_audience` and `localnodes_import.takedown_access`, and `ImportItem::IMPORTED_OUTCOMES`, so the "imported" predicate and the steward lookup are written once. The module's Source box query now reads the constant (no behaviour change).

**6. [Addition] The takedown also 404s for pages that are not imported**, and shows no destructive button for a page that is already unpublished (the sentence and a way back instead).

**7. [Process] Task 2's behaviour was built in Task 1's form** (flood, honeypot and edge-case handling cannot be added to a form after the fact without rewriting its submit). Task 2's commit is therefore tests plus a reworded warning ("...was not sent to a host" instead of implying who got it). The RED-first order held for Task 1; for Task 2 the tests were written after the code and verified by one failing pass that exposed two mistakes in the tests themselves (an '@' placeholder and a log-message prefix).

**8. [Process] Test fixture.** The account that creates a group in the Kernel base (`fixture_owner@example.com`) is a group manager, so it is a recipient. The tracer test expects it and says why.

**9. [Process] Commit trailer.** The task prompt's binding trailer (`Co-Authored-By: Claude Opus 5.5 <noreply@anthropic.com>`) was used, though the harness reminder names a different model.

**10. [Rule 1 - Bug] ProvenanceTest counted anchors in the Source box** and failed on the report link; fixed in `10e1451` by leaving the report paragraph out of that count (the test's intent is that no licence link appears).

**11. [Review] The thank-you page's cache tags** now include `localnodes_import_item_list` (`a4572d2`), since its 404 depends on the import rows.

**12. [Process] Commit count.** `plan_head_before` is `8c8b47f`, the lane HEAD when the first commit was made; another session had committed between the task start (`ac480da`) and then, so the ledger starts later than the task's first read. The count of 3 covers only this plan's commits.

## Known Stubs

None. The "Sending..." state and spinner from the spec's UI Considerations table were not built (see D5); the button works without them.

## Issues Encountered

- Kernel set-up: the watchdog table has to exist before the importer is installed (the module installer logs), so it is installed in `setUpBeforeImporter()`. The flood table needs no schema (core creates it on first use).
- The lane's DDEV site already had no imported pages; the live check created a group, two Topics and import rows by hand. They are still in the lane's database (nodes 1 and 2, group "Live check circle"), as are one dblog notice, one warning and one Mailpit message. Kernel tests use prefixed tables and are not affected.

## Next Phase Readiness (what later plans need)

- **23-08:** `ReportProblemForm::HOST_SETTING` is `localnodes_host_report_email`, read with `Settings::get()`. Wire it in settings.php as `$settings['localnodes_host_report_email'] = getenv('HOST_REPORT_EMAIL') ?: '';`. While it is unset the form still mails the site managers and logs one warning per report with the page id only.
- **23-21 (runbook):** Tom sets `HOST_REPORT_EMAIL` before the first real pilot; the host acts on a report through the site's admin account (site manager role or edit access). A dry-run site needs an inbox the orchestrator names.
- **23-22 (recording and a11y):** screens to scan are `/node/{id}/report-problem` (empty, error, too many reports, thank-you at `/report-problem/sent`) and `/node/{id}/takedown` (confirmation, done, already unpublished). Keyboard focus rules are in `web.js` (error summary, autofocus and Escape on the takedown confirm) and `report-sent.js`. The "Sending..." state is open.
- **23-23 / 23-26 (terms, lawyer review):** the thank-you line and the mail say "They can unpublish the page if it shouldn't be here"; the terms page should say who the organizers and host are in the same words.
- **Mail look:** the mail renders in whatever mail theme and wrapper the site has. In the live check the real LocalNodes wrapper applied. The Kernel test uses the stub theme from `localnodes_platform` and does not assert the wrapper; 22.1-07's test list does not yet include the report mail family.

## Threat Flags

| Flag | File | Description |
|------|------|-------------|
| threat_flag: public-write-endpoint | localnodes_import.routing.yml (localnodes_import.report_problem) | Anonymous POST that sends mail to up to (site managers + group managers + 1) addresses. Covered by T-23-16 (flood 5/hour/IP, honeypot, length caps). One report mails every steward, so the flood limit is the only cap on mail volume per source: 5 reports x recipients per hour per address behind a shared NAT or proxy. Cloudflare's real client address is used (CloudflareClientIpMiddleware) |

## Self-Check: PASSED

- Created files all exist: ReportProblemForm.php, TakedownConfirmForm.php, ReportSentController.php, ReportAudience.php, TakedownAccessCheck.php, localnodes-import-report-mail.html.twig, report-sent.js, ReportProblemTest.php.
- Commits are ancestors of HEAD: 6c1299b, 539a362, 627f85a, a4572d2, 10e1451 (and 934b649, the first SUMMARY).
