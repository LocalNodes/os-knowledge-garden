# Site emails: what a running site sent (first run of the check kit)

2026-11-11, about 14:40 MST. Run by the orchestrator on a throwaway site; made-up people and text only. The kit is `.planning/gtm/package/checks/` (package lane, Job 27B); the source audit it follows is `SITE-EMAILS-1111.md`.

## The answer

**A person who was never in a private group received nothing from it.** In all six scenes (immediate, daily and weekly mail; with and without a removal), no marker from the private group reached the non-member.

**A person removed from a private group still received three kinds of notice about it afterwards.** In all three removal scenes, the removed member's mail, sent after the removal, carried:

1. the text of a private post that mentioned them ("mentioned you in a post", with the post's opening words);
2. the title of a document created in the private group ("created a Topic in the … group you are member of", with the title);
3. a "likes your post" notice quoting the liked post. The quoted post was the removed member's own, so the new information is only that someone liked it.

Everything quoted was written while that person was still a member and could read it. What fails is that the notice is still delivered after they have lost access: at once if the mail worker runs after the removal, and up to a day or a week later for someone on a daily or weekly digest. A new post and a new comment in the group were correctly withheld from the removed member in all three removal scenes.

A document's body and the part of a long post past the preview length appeared in no mail to anyone.

## Counts

42 cases, 33 pass, 9 fail (three kinds of notice, in each of the three removal scenes). The kit's exit code was 1, which it defines as "a prohibited marker was caught". 76 messages were caught in all.

| Notice | Non-member | Removed member, after removal |
|---|---|---|
| New post in the group | nothing (pass) | nothing (pass) |
| Comment on a post | nothing (pass) | nothing (pass) |
| Like on their post | nothing (pass) | **delivered, quoting their own post (fail)** |
| Mention in a post | nothing (pass) | **delivered, quoting the post (fail)** |
| New document (title) | nothing (pass) | **delivered, with the title (fail)** |
| Document body, long-post tail | in no mail | in no mail |

This matches what the source audit predicted: the worker checks access to the like, the mention or the group-relationship record, and each of those still says yes after the person has left; for a post or a comment it checks the page itself.

## What was run

- The public image as published on 2026-11-11 (image id beginning `26d990f66620`), from a fresh clone of the public repository at `c0f2e40`, started with the repository's own compose file in a nested Docker on the desktop. Drupal 10.6.21, Open Social 13.1.0. No demo content, no AI key, the background worker off, the shipped advanced queue as the mail backend.
- A mail catcher (Mailpit v1.27.4) on the site's own network; no mail left the nested Docker.
- The kit's small test module, which lets `@example.invalid` recipients through to the catcher. Our own filter for reserved addresses was therefore bypassed, as the kit says; this run says nothing about that filter.
- The kit's runner as written, with no change: six scenes, the real queues and the real mail cron hook. It took 54 seconds.
- Evidence (the caught mail, the six logs and manifests, the settings snapshot with addresses replaced by roles): desktop `~/orch/runner-state/emailcheck/`. The site, its volumes and the clone are deleted.

## What this does not show

One run, one image, default settings, English only. Not covered: event and enrollment notices, private messages, report-a-problem mail, invitations, bulk mail, attachments, a member who mutes a group or changes a setting after mail is queued, and a real sign-in to confirm page denial in a browser (the kit checked page access through the access API, in a fresh process). Checks 4 to 7 of the source audit are still unrun.

## What follows

1. **Notice mail stops quoting members' words and titles** (orchestrator's ruling, 2026-11-11; Tom may reverse it): the change in `NOTICE-PREVIEW-OPTIONS-1111.md`, choice 1. After it, the three failing notices would carry "who did what, in which group" and a link the removed person cannot open.
2. **Drop a person's waiting notices for a group when they leave or are removed from it**, so even the bare notice is not sent. Smaller and separate; to be planned with item 1.
3. Until both are built, the site terms and the pilot sheet must say that notice emails quote part of posts, and that a person removed from a group can still receive notices already waiting for them.
4. Upstream: the access check on like, mention and group-relationship notices is Open Social's. A report belongs in their queue once we have our own fix; it joins the upstream posting list, with the usual review first.

## Acceptance run on the merged build (2026-11-11, about 17:00 MST)

**Result: the narrow judge passed 48 of 48 on the build that is now hub main (`09ed21a3`). The wider kit did not finish; it stopped on a test-fixture fault, not on the notice-mail change.**

- **Site:** throwaway nested-Docker site on the desktop, image built from `09ed21a3` (notice-mail branch `6eb96da2` merged with main), fresh install, Mailpit catcher, made-up `@example.invalid` people, worker frozen. No AI key (embedding warnings are expected and unrelated).
- **Suites before the run:** platform-unit exit 0 (at `a650b72e`, production and unit source unchanged since); platform-kernel 263 tests, 6042 assertions, exit 0 (at `6eb96da2`).
- **Narrow judge (acceptance mode):** 48 PASS, 0 FAIL across immediate, daily and weekly, each with and without removal. In every case: no marker text from a post, comment or title in subject, text or HTML; the current member gets the approved sentence; the never-member gets only the public control; the removed person gets nothing from the group after removal and still gets mail from their other group.
- **Wider kit (`acceptance-wide.patch`, sol2's Job 30):** applied cleanly. First start stopped at scene 1: the shipped image does not enable `social_follow_tag`. With it enabled on the throwaway, 14 scenes ran (comment reply and followed-content comment, all six variants each; two event scenes) and the runner stopped at `activity_on_events_im_organizing-daily-0` with "no stored digest before due for member".
- **Why it stopped:** the two fixture people cannot view the event enrollment (`access('view')` is false for both), and Open Social's mail job skips a recipient who cannot view the related entity. Our guard allowed the mail (`allows()` returned true). So either the fixture does not build a real event organizer, or a stock organizer on our shipped settings never gets "someone joined your event" by email. Unknown which until sol2's one fix round (Job 32) comes back.
- **Not covered by this run:** the report-a-problem and invitation mail witnesses, the translated-site scene, the event and join-request templates, the two tag templates (their module is not enabled in the product).
- **Evidence kept:** desktop `~/orch/runner-state/emailcheck-acc2/` (narrow judge log and results, wide logs for the 15 scenes). The throwaway stays up for the one wide re-run, then is deleted.

## Wider kit, second and last try (2026-11-11, about 17:30 MST)

**Result: the wider kit got much further and found no notice reaching a removed person, but it stopped again on a test-fixture fault before its final judge ran. As agreed, it is now parked as a launch-gate todo. The 48-of-48 narrow pass above is the acceptance evidence for the pilot.**

- **What changed:** sol2's one fix round (`acceptance-wide-fix.patch`, Job 32) applied cleanly on top of the two earlier patches. Same throwaway site and image (`09ed21a3`), same un-cleared catcher. The run resumed at the first event-organizer scene, reused the 12 earlier scenes and re-judged the narrow results in acceptance mode (48 PASS again, 0 FAIL).
- **How far it got:** 45 of 54 scenes. Eight notice types reached: event-organizer activity, enrolled to an event, added by an event organizer, event enrollment request, event request approved, request to join a group, join request approved, and the first tag scenes.
- **What the immediate scenes showed (delivery lines, not a judge verdict):** before removal, the current member and the soon-to-be-removed person each got the mail in six of six immediate scenes. After removal, the current member got it in five scenes and the removed person got none.
- **Event organizers:** confirmed as a real product behaviour, not a fixture mistake. On shipped permissions an ordinary event organizer cannot view another member's enrollment, and Open Social's mail job skips recipients who cannot view it. So "someone joined your event" and "someone asked to join your event" emails never reach an ordinary organizer. The kit records these as witnesses (8 lines), not as pass or fail.
- **Where it stopped:** `create_node_following_tag-weekly-0`, with "real selection did not select member". That is a tag-follow notice, and the product does not enable tag following (`social_follow_tag` was switched on by hand on the throwaway only). Exit 2, kit fault.
- **Not run:** the remaining tag scenes, anything scheduled after them, and the wide judge's paragraph and privacy checks on the digest scenes. Report-a-problem and invitation witnesses, and the translated-site scene, are still uncovered.
- **Evidence kept:** desktop `~/orch/runner-state/emailcheck-acc3/` (run output, error output, 250 result files). The throwaway site, its volumes and its folder are deleted.

## Assistant can only read (checklist I25, procedure H), same site

On the same fresh install (image from `09ed21a3`, web3 off, no demo content), read with `drush config:get`, both exit 0:

- The active agent `group_assistant` has one tool enabled: `ai_search:rag_search` (search the library).
- The assistant `group_assistant` is on, is bound to that agent, and has `actions_enabled: {  }` (no actions).
- No web3 module is enabled.

This confirms the shipped configuration on an installed site. A real house's own configuration and answers remain checklist row S08.
