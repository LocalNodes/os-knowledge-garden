# Phase 49 build: hand-over to the chief (DRAFT, filled as the work lands)

Branch `build-site-manager-jobs`, worktree `plans-site-manager-jobs`, made from hub main e62e692cd. It took hub main ccedb5769 in on 28 November by a normal merge with no conflicts (joined head a3a32232f); lint on the joined code as its own step: 44 of 44 changed PHP files "No syntax errors detected" (`evidence/lint-a3a32232f.txt`). Final ref: PENDING.

## What is built

The site manager removes posts, photo posts, topics, events and replies and edits site pages outside members-only groups; inside one, neither the site manager nor the administrator reads, edits or removes anything. Reporting is on. A report inside a members-only group reaches only that group's organizers, who have a Reports page in their group. After a report the reporter is told "Your report has been submitted." (Open Social's own message; see "The message after a report").

## Test lines (literal)

PENDING: each line on the final ref, with its evidence file.

How they were run: the machine was over the load limit for most of the morning, so kernel classes were run one case at a time, each case started with the load under 11 (the runner scripts are in `evidence/tools/`: `percase.sh`, `quiet.sh`, `pages.sh`). A per-case file ends with a TALLY line. Page tests ran one method at a time on a quiet machine.

The first per-case runner counted a case as not OK when PHPUnit printed its OK line and then ended with status 1 because of a deprecation notice. That erred only towards red: two files carry such a tally line (`k-HousePrivateEventAccessTest-948fc438f.txt` says 3 where 7 are OK; `k-NoticeFollowsItsItemTest-948fc438f.txt` says 0 where 3 are OK and one fails). `evidence/tools/tally-read.sh` reads any per-case file by PHPUnit's own result lines, and the later runs use `percase2.sh`, which counts that way.

The platform's unit folder returns exit status 1 with "OK (825 tests, 6587 assertions)": the status comes from 65 deprecation notices that Drush's own code raises in `DemoPluginsTest`, a test this branch does not touch.

## The administrator's list (the laptop lead's word, 28 November: keep, and the report-reasons list like every other term list)

A site moved from hub main to this cut: the administrator role gains exactly these 22. The walk's existing-site leg is given this exact list (`WALK_ADMIN_GAINS`); one more, one fewer, one taken away or a changed is_admin fails the leg (`tests/walk/admin-role-change.test.sh`: 15 of 15, and red under four mutations).

- Through the site manager's list (3): view inappropriate reports; close inappropriate reports; remove items outside members-only groups.
- Given directly, running the site (16): administer social_content_report settings; and the fifteen permissions of the report-reasons term list: create, edit, delete, reorder, reset, select, select unpublished, view, view unpublished, view term names, view unpublished term names, view vocabulary name, view term revisions, revert term revisions, delete term revisions.
- Already on the role's list on main and existing only once reporting is on (3): flag report_node; flag report_post; flag report_comment.
- "edit any landing_page content" is on both roles' lists but exists on no install of ours (Open Social's landing pages are off), so it is not gained.
- Withheld from every role: unflag report_node, unflag report_post, unflag report_comment.

The tests that refuse BOTH roles inside a members-only group, in the group or not:
- removal and editing: `SiteManagerRemovalTest::testWhoRemoves` (kernel, every kind in every place) and `SiteManagerDailyJobsTest` (page requests);
- the site's list of reports and the close address: `SiteReportsListTest` (page requests; the site manager and the administrator, each outside the group and as a plain member);
- the group's Reports page: `OrganizerReportsTest` (a refusal check changed on purpose, see below);
- notices and emails: `ReportNoticeTest` (kernel);
- a site page put into a members-only group (a made-up placement; no install of ours can do it): `SiteManagerRemovalTest::testASitePageInsideAMembersOnlyGroupStaysWithItsGroup`.

The platform's install test: before the change "Tests: 1, Assertions: 3, Failures: 1." (the twelve named; `evidence/f-AdministratorAllowListInstallTest-before-list-change.txt`); after: PENDING.

## A guard test changed on purpose

`HouseRolePrivacyTest` (the platform's unit test of the site roles' lists): for the SITE MANAGER these moved from unsafe to allowed: delete any post entities, delete any event content, view inappropriate reports, close inappropriate reports. Plan lines: 49-02's must-have "The site manager's list … gains" and 49-03's first must-have. The content manager's list did not change (the test asserts all eight stay unsafe for it). The administrator's list changed with the site manager's, as above.

## A rule on main changes (a second guard test changed on purpose; the chief's yes, 28 November)

A member who reads reports site-wide no longer opens a report notice inside a members-only group; only that group's organizers do. This is plan 49-03's must-have on notices and emails ("on an item inside, only the active members of the item's group whose membership role holds 'see and close reports in this group'"); the plan had named only `NoticeDepartureAccessTest` for it. The platform's `NoticeFollowsItsItemTest::testMemberWhoLeftIsRefusedEveryKindOfNotice` expected the old rule in four rows.

Before:

    'content report (notifications only), members-only group: a member opens it' => 'opens'
    'content report (notifications and mail), members-only group: a member opens it' => 'opens'
    'content report (notifications only), secret group: a member opens it' => 'opens'
    'content report (notifications and mail), secret group: a member opens it' => 'opens'

After (the same four, and two rows added for each):

    'content report (notifications only), members-only group: a member who reads reports on the rest of the site is refused it' => 'refused'
    'content report (notifications only), members-only group: an organizer of the group opens it' => 'opens'
    'content report (notifications only), members-only group: an organizer who has left is refused it' => 'refused'
    (and so for "notifications and mail", and for the secret group)

Red before the change, on the branch alone and on the joined code: "Tests: 1, Assertions: 45, Failures: 1." (`evidence/k-NoticeFollowsItsItemTest-948fc438f.txt`, `…-a3a32232f.txt`). Green after: the case "OK (1 test, 46 assertions)", the class 4 of 4 (210 assertions; `evidence/k-NoticeFollowsItsItemTest-4844ddcdb.txt`). It had been red since the rule was built; the class had not been run on this branch before 28 November. That test runs without the moderation module, so both people in it read reports site-wide (that is what opens the report's own record there) and differ only by the organizer's role. An organizer with no site permission is shown by `ReportNoticeTest` and by the page test below.

## The notification list (found red on this branch alone; green on the code joined with main; nothing of ours was built)

The published filter on main keeps a line in the notification list only when the notice's own page opens for its viewer. This branch's rule decides who that is for a report notice: the organizers the item's group has now.

Each half was on one branch. On this branch alone (f4768ad09) the site manager's notifications page still listed "… reported content as inappropriate" after the group was made members-only: "The notifications page of sm shows nothing of it." … "Tests: 1, Assertions: 31, Failures: 1." (`evidence/f-ReportNoticeAfterPrivacyChangeTest-f4768ad09.txt`). The bell counted nothing, the stored copies were gone and the notice's own page refused; the line in the list stayed, because Open Social's list shows every notice addressed to the person. The page test had never reached that check before: it stopped earlier on a mistake of its own. The same test, unchanged, on the joined code (a3a32232f): "OK (1 test, 64 assertions)".

Two cases were added to that page test as a guard, green on 4844ddcdb: "OK (1 test, 83 assertions)". An organizer who stops being one and stays a member holds no stored copy and finds nothing of the notice on her notifications page or in the bell's list. A group opened to read again shows the site manager the first notice again; made members-only a second time, with no stored copy left to remove, both lists show nothing of it. The two added cases have no red run of their own; the red run above shows that the check they use fires.

Who the actor was: a site manager or administrator who was told while the group was open (the only holders of the report permission on our installs), and a former organizer for reports made while she was one, who holds no staff role. Both are covered by the run above.

## A refusal check changed on purpose (the chief accepted it on 28 November)

A member of the group who asks for the organizers' Reports page or its close address is not shown the refusal page: they are sent to the group's first page and see none of the Reports page. A person who may not open the group gets 403. `OrganizerReportsTest` first expected 403 for everyone; it now names each landing exactly (a plain member, and a site manager or administrator who is a plain member there: the group's first page; the site manager outside the group, and the organizer asking through a group they are not in: 403), and reads back that nothing was closed. The walk's page file says `expect sent away` for the plain member, a new answer word in `tests/walk/existing.spec.ts`. Found by the page test's first full run (it answered 200 where the test expected 403; nothing was closed and nothing shown).

The platform's unit folder had not been run on this branch before 28 November. Two other unit guard tests were red on the branch without anyone knowing, because the platform's unit folder had not been run: fixed in the code, both tests untouched (49-03 summary, "Found by the runs and fixed").

## The message after a report

Open Social itself says "Your report has been submitted." whenever a report is saved. The step this branch had added only repeated it: a run on the local site with a marker sentence as the flag's own message showed both sentences, through the form and through the dialog. The step is taken out (the chief's yes, 28 November). `MemberReportsTest` holds the sentence to exactly once through the form and through the dialog's own two requests (the form asked for as the Report link's dialog asks for it, then sent from the item's page), and to not being said again on the next page.

The cause on 26 November is found: that site ran with a demo module on, and Open Social's demo module drops every status message while it is on (`social_demo/src/Messenger.php`: "Skip all status messages while the demo content module is enabled."). Every demo module of ours requires it; the start script turns it off again on pack sites only (`docker/entrypoint.sh`, after the pack is in). So a site made with `neighbors_demo`, `boulder_demo`, `portland_demo` or `localnodes_demo`, and every walk site, shows no status message of any kind, this one included; a pack site and a blank site show it. This is from the code and the start script's own comment, and the run of 26 November fits it. The step this branch had added used the same message service, so it would not have helped there. Our own messages on the organizers' Reports page (removed, closed) are drawn by that page itself and are not muted.

The laptop lead's rule (28 November, through the chief): "from the next walk on, walk sites for confirmation lines are made from a content pack so messages show." So the walk's acting leg runs on a site made from a content pack (the start script itself removes the loader and the demo content module there) and counts the sentence in a real browser: exactly one. One line comes from a site made with a demo module (the existing-site leg's own site, after its read-only walk): the report made, no sentence. The start script is not changed in this card (the chief put a todo on the hub: the start script dropping the demo content module for every demo module, and the walk checking one confirmation line). PENDING: the two literal lines from the walk.

## Test mistakes found by the first full pass of the page tests (the pages did not change)

- `SiteManagerDailyJobsTest`: "Tests: 1, Assertions: 93, Failures: 1." Its check that a refusal page names nothing of the item looked for the writer's three-letter account name anywhere in the page and found it inside "Image toolkit" in the administrator's own menu. Whole words now.
- `ReportNoticeAfterPrivacyChangeTest`: "Tests: 1, Assertions: 15, Failures: 1." The bell of the site manager who is in the group counted 2 where the test said 1: a member of the group also holds the group's own notice about its new topic. The test names each notice by what it is about (the chief's condition).

## Reviews

PENDING: Codex first pass, fix round, Codex second pass (fresh session, the written brief `.chief-reviews/49-build-codex-brief.md`), verdict lines for every commit; the Gemini prompt `.chief-reviews/49-build-gemini-prompt.md` (Gemini owed). For each finding: who the actor is.

## GSD

PENDING: the execute step for 49-05 (the walk), the verify step on the whole phase, each report's path and result line. Left out of the command as written: the write to STATE.md (lanes do not write it; the resume point is the phase folder's continue file). ROADMAP.md: only this phase's lines.

## Word scan of added lines

Rule: no person's name, no ruling, register, phase, plan or decision ids, no fix letters, no lane or role names in added lines. Scan of `git diff e62e692cd...<ref> -- html tests docker scripts` (3954 added lines at 6afbb6ddf): the only hits are five `@group phase22_functional` lines, the group name the test runner uses to tell page tests apart (every page test in the repository carries it), and the word "card" for the theme's card. PENDING: again on the final ref.

## Pictures (approved beside built)

PENDING: one pair for each screen, at both widths. The one accepted difference: the organizers' Reports page on a phone is the stock table (laptop lead's decision; `~/Code/localnodes/lead-handoff/site-manager-jobs-build-1128/1b-phone-approved-beside-stock-build.png`).

## Other points

- Imported pages: Open Social's Report link is not shown there; "Report a problem with this page" stays the one way. PENDING: a picture of each.
- Help text in two places: the Get help page and the guide page "Report a problem" ("For a post, reply, topic or event, open its menu and choose Report.").
- A site manager who is a plain member and a co-host of an event inside a members-only group cannot edit that event. The only actor holds a site-wide staff role: a launch-gate todo text, blocks nothing.
- New plain sentences: listed in the 49-03 and 49-04 summaries.
- Seen, Open Social's own and unchanged: a report sent with Other and no words reloads as a full page with "1 error has been found: Other Reason" above our sentence.
- Three look points on the group's Reports page are the closest stock, taken by the chief on 28 November (`evidence/shots-1128b/pair-1c-desktop.png`): the action links' weight and colour, the stock message box, the tabs folded under "More" on a desktop.
- On the site's list the sentence for an empty list stands in the admin theme's own card, through the list's settings in our install (no style rule of ours).
- `PrivateHouseQuerySubscriber` is as main has it.
