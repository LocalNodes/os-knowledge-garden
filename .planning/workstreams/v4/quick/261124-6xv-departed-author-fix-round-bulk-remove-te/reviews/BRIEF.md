# Review request: departed-author (a member who leaves a private house keeps reading what they wrote), code read

- **Repo:** /home/dev/orca/workspaces/fresh3-orca/departed-author (branch `departed-author`). Read only inside this directory.
- **Ref:** `bf4f0358`. **Base:** `c54bbce4` (main at 2026-11-24 ~07:00).
- **What to read:** `git diff c54bbce4 bf4f0358 -- html`. A copy is at `.chief-reviews/inputs/departed-author-code.diff` (56 files, about 5,160 lines, all under `html/modules/custom/localnodes_platform/`). There are two code commits:
  - `98c0d170`: the feature, brought from a reviewed branch.
  - `00c724bf`: the fix round. Review this one most closely.
- **The fix round should close these (check each is really closed):**
  - **MEDIUM:** the bulk "Remove members" action recorded no removal, so a safety close was impossible.
    - A removal by someone else is now recorded in the relationship predelete hook.
    - An organizer can close reading afterwards at `/group/{group}/former-members/{user}/close-reading` (`src/Form/CloseRetainedReadingForm.php`).
  - **LOW:** a per-user cache on every entity, and the departures list read on every query. Fixed by an early return on non-private pages and a per-request memo that is cleared when a membership changes.
  - **LOW:** reading followed the current owner field. A page must now have been created at or before the departure.
  - **LOW:** a blocked author kept reading, and the notice said they could.
  - **HIGH found this round:** `src/Mention/NewHouseMentionContext.php`, the presave mention check. It read the computed `groups` field of a new node, so Open Social's `SocialGroupReferenceItemList::postSave()` deleted that page's house relationships on its next save. Current members lost the page. It now reads a copy.
- **Read around it:**
  - `src/Access/DepartedAuthorAccess.php`
  - `src/QueryAccess/PrivateHouseQuerySubscriber.php`
  - `_localnodes_platform_private_house_access` and the hooks in `localnodes_platform.module`
  - `src/Mail/GroupNoticeCleanup.php`
  - `src/Activity/HouseActivityFactory.php` and `HouseActivityAccess.php`
  - `src/Form/HouseDepartureForms.php`
  - Open Social's `html/profiles/contrib/social/modules/social_features/social_group/src/Plugin/Field/SocialGroupReferenceItemList.php`
- **Card and notes (copies in `.chief-reviews/inputs/`):**
  - `CARD.md`, the job card.
  - `RESEARCH.md`, which lists the earlier outside read's REVISE findings.
  - `THREAT-CHECK.md`, which maps each threat to its guard and test.
  - `WALK-RESULT.txt`, the walk on the local site. The first close submit there hit the wrong form; read the note at its top.
- **Evidence logs:** `.planning/workstreams/v4/quick/261124-6xv-departed-author-fix-round-bulk-remove-te/logs/` and its SUMMARY.
- Read-only. Run no tests. Never read `.env` files or any secret.

## The change's goal

A member who wrote pages or posts in a private house keeps view-only access to them after they leave or are removed. That includes the replies under those pages, even replies added later. They keep nothing else from the house:
- no other person's page;
- no page they only commented on;
- no stream, listing or notice;
- no writing, reacting or mentioning.

An organizer can close that reading for safety, either at removal (off by default) or later. After a close, the leaver reads none of it, until they rejoin. A site role alone never grants reading of a private house.

## Rulings that bind it (`.planning/RULINGS-REGISTER.md` on main)

- **G4 (owner, 11-12):** he asked whether a person who left could simply lose edit and delete but keep read access, since the pages seem to be their IP. A person who left keeps **reading** the pages they wrote (with replies), and loses edit, delete, comment, reactions and notices.
- **G5 (owner, 11-12):** he agreed to both. Pages a leaver only commented on stay closed to them. An organizer removing someone for safety can close their reading too (off by default).
- **Conflict row "A leaver's own pages":** G4 (owner) against main's old test, which asserted the opposite (code, not a ruling). G4 stands; the test now asserts G4.
- **H3:** "Publish bar: no open HIGH; anything below HIGH becomes a todo; one fix round; the reviewer proposes the fix; tests still gate."
- **W1:** plain words in anything a member reads.
- **CLAUDE.md:** no `hook_update_N()`, no config import; config only in `config/install` or `hook_install()`.

## What counts as HIGH (small invited pilot)

- A former member, or any non-member (site staff included), reads private-house content beyond the leaver's own pages and the replies under them. This covers routes, comments, listings, search, the stream, activity, notices, mentions and cached render output.
- Reading that survives a safety close, or a close that an ordinary member, a site role alone, or the person themselves can trigger.
- Reading that opens through a changed owner field, a page created after leaving, or a blocked account.
- A current member losing a page they may read (as with this round's HIGH), or report handlers losing content-report alerts.
- A leaver who can still write, react, mention, enrol or receive personal notices.
- A test gate that passes vacuously on what it claims to prove.

## Known and accepted (do not report)

- A page in two houses shows no "can still read" line to members of the other house (todo `2026-11-24-departed-author-two-house-member-line.md`).
- In a long cron or queue run, the departures memo can be stale. Its worst effect is under-listing (todo `2026-11-24-departed-groups-memo-stale-in-long-processes.md`). Report it only if you find it can widen access.
- `testNonMemberSiteStaffReadNoneOfIt` is red on main only at its precondition. Main is stricter than G4.

## Evidence already gathered (logs in the quick task directory)

- Card tests, on main's module code with the branch's tests: `Tests: 52, Assertions: 1974, Failures: 20.` On HEAD: `OK (52 tests, 2114 assertions)`.
- Main's `NoticeSendAccessTest`, unchanged: `OK (29 tests, 1360 assertions)`. With the HIGH fix reverted: 3 failures.
- Every fix-round piece was reverted one at a time, and each made its test fail.
- Mutation sweep on the owner, created-before-departure and read_closed guards: caught 4 of 4.

## Output format

Write the review to `.chief-reviews/departed-author-bf4f0358-<reviewer>.md`, where the reviewer is `codex` or `antigravity`.
- First line: `Verdict: N HIGH, N MEDIUM, N LOW`.
- Then a numbered list. Each item gives the severity, `file:line`, a concrete failure scenario and a proposed fix.
