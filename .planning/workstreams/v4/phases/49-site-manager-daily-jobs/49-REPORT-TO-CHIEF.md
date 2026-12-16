# Phase 49 plans: report to the chief (task_1f5c134ce597)

**Ref:** hub branch `plans-site-manager-daily-jobs` (plans only, no build). It contains hub main `4fccdfe7`. Phase folder: `.planning/workstreams/v4/phases/49-site-manager-daily-jobs/`.

## First, three things to know

1. **The build's base is not on the hub.** The administrator-role work is the local branch `administrators-outside-private-groups` (`7415dd830`, worktree `private-groups-admin`). It has not been pushed or merged, and the administrator there is still the deny list, not G15's allow list. The plans name functions on that branch.
2. **Register id.** The ruling was committed as G16, which was free then. Hub main has since given G16 to another ruling (a leaver keeps reading their own pages), so the merge renumbered ours **G17**.
3. **Every page in this phase is "no approved screen".** Reporting's screens are Open Social's own. The organizer's Reports tab (N4) is a new page with no Open Social screen to copy (Q3).

## Plans in build order

- **49-01:** pictures first. Open Social's reporting screens in our theme on a local build, desktop and phone, into `~/Code/localnodes/lead-handoff/site-manager-jobs-screens/`, for the owner to see before the build ships.
- **49-02:** access. One members-only rule. The site manager may remove any post (photos included), topic, event or reply, and edit any site page, outside members-only groups, but nothing inside them. Organizers keep removing everything in their group. A test covers every kind, zone and person.
- **49-03:** reporting on. Install, permissions and plain words. The site list, copies of it, counts, the close address, notices, emails, the digest and the bell show nothing of a report inside a members-only group to the site manager.
- **49-04:** the organizer's Reports tab in their group: see the report, remove the item, close the report.
- **49-05:** the walk. The three daily jobs, a member reporting, the refusals inside a members-only group, and the existing-site leg (local acting leg, read back by drush).

## Questions (decision, options, recommendation)

These are in `49-QUESTIONS.md`. The plans are written to each recommendation.

- **Q1.** Can a site manager who is a plain member of a members-only group remove others' items there? Options: no, or yes. **Recommended: no.** A site role adds nothing there; the organizers moderate.
- **Q2.** Does the organizer's Reports tab exist in every group, or only members-only ones? **Recommended: every group.**
- **Q3.** The organizer's tab has no screen to work from. Options: build it and show the owner real screenshots before it ships, or draw a mock first. **Recommended: build, then show.**
- **Q4.** Does "remove" on a report delete the item or hide it? **Recommended: delete**, as Open Social does.
- **Q5.** Closed-but-listed groups. The brief's default is followed wherever a group's items are for its members. One shape is left: an item in a listed group that people must ask or be invited to join, where the item itself is visible to the whole community. Options: treat that item as outside (the site manager may remove it), or as members-only. **Recommended: outside.** Every member of the site can already read it.
- **Q6.** Do organizers get report emails, with the same settings choice site managers have? **Recommended: yes.**
- **Q7.** Two limits of "the organizer moderates": a report about the only organizer's own item goes only to them, and a group with no active organizer gets nobody. **Recommended:** accept both for the pilot and name them in the hand-over.
- **Q8.** Does the administrator keep "administer views" (Views UI) under G15's list? With it, an administrator can read any content, members-only groups included. **Recommended: withhold it from every site role; user 1 only.**

## Verdict lines (Codex, rating paragraph in every brief)

| Read | Ref | Verdict | Output file |
|---|---|---|---|
| First pass | `2257011f` | not ready (2 HIGH, 6 MEDIUM, 2 LOW). All taken in one round, `78a287ec`. | `/home/dev/orca/workspaces/fresh3-orca/plans-site-manager-jobs/.chief-reviews/49-plans-codex-first-pass.md` |
| Second pass, fresh session, same brief | `78a287ec` | not ready (3 HIGH, 1 MEDIUM, 3 LOW). One bounded round, `7f4ddf5c` and `722d31d4`. | `.../.chief-reviews/49-plans-codex-second-pass.md` |
| Scoped confirm, fresh session | `722d31d4` | not clean (0 HIGH, 0 MEDIUM, 1 LOW). All seven second-pass findings CLOSED; the LOW was a wording fix. | `.../.chief-reviews/49-plans-codex-confirm.md` |

Briefs: `.chief-reviews/49-plans-codex-brief.md` and `49-plans-codex-confirm-brief.md`. The Gemini prompt is written and owed, not a gate: `.chief-reviews/49-plans-gemini-prompt.md`. Run it on ref `fab964d8`. All of these sit in the worktree `/home/dev/orca/workspaces/fresh3-orca/plans-site-manager-jobs` and are gitignored.

**The three second-pass HIGHs, at their rating:**

1. **Views UI lets the administrator read any content.**
   - Status: kept HIGH. It is true of the administrator role with or without this phase, and its fix belongs to G15's allow list, which is planned and not built.
   - Action: it is now a hard cut condition (D-09), with the todo `2026-11-26-administrator-views-ui-reads-members-only-content.md` and Q8.
   - **One line for the laptop lead:** phase 49 reaches no cut until G15's list is built with "administer views" decided.
2. **Stored report notices and the bell count survive a group becoming members-only.**
   - Status: closed by the confirm.
   - Plan change: when an item becomes members-only, those notice rows are removed, the list query is filtered, and a browser test is added.
3. **Group builds the Views SQL before a Views-level filter can run.**
   - Status: closed by the confirm.
   - Plan change: the filter moves to the database query, with tests for SQL rewriting on and off and a pager of one.

**Changed after the confirm, and not re-read by a reviewer:**
- Q8 and D-09 replace "this phase withholds administer views".
- The members-only refusal (D-04) is narrowed so it does not block event co-organizers (Open Social's `social_event_managers`).
- Q5 is reworded to the brief's default, and Q7 is added.
- The export row is added, and the log line counts only.

**Second pass independence:** the second pass was not blind. The plans pointed at the first pass's output, and its log shows it opened that file.

**Main behaviour this reverses:** main sends a site manager who cannot read a reported item a generic email, "A report was made on this site." Under G17 that email is not sent for a members-only item, and main's `NoticeDepartureAccessTest` expectation changes with it (D-12).

## What a redeployed site gets (49-REDEPLOY.md)

- **From the required-modules step:** the new `localnodes_moderation` module and Open Social's reporting module turn on. That gives the reasons Abuse, Spam and Other, the site manager's remove, edit and report permissions, and the organizer role's new group permission. It is the same as a fresh install.
- **From code, after `drush cr`:** the refusal, the open-group grant, the list filter, the close guard and the notice routing.
- **Gaps:** none expected. Phase 49 reaches no site before G15's list is on its base.
- **Proof:** the walk's existing-site leg reads back the module list, the permissions, the group role and the terms, and opens the pages signed in.
