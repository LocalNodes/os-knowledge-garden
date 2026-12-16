---
created: 2026-11-11
title: Finish the wider notice-mail check, and decide event-organizer emails
area: mail, privacy
priority: launch-gate
---

## What

1. The wider mail check (`.planning/gtm/package/checks/`, three patches applied in order) stopped twice on test-fixture faults. Last stop: `create_node_following_tag-weekly-0`, "real selection did not select member". Either drop the tag scenes for good (the product does not enable tag following) or fix the fixture, then run the kit to its final judge on the launch image.
2. Ordinary event organizers never get "someone joined your event" or "someone asked to join your event" by email, because they cannot view another member's enrollment and Open Social's mail job skips them. Decide whether organizers should get that mail; if yes, it needs a permission or a hook, and a test.
3. Three low findings from the notice-mail review (2026-11-11): a cross-posted document can still notify a person who left one of its groups (cross-posting is off by default); a site manager who left a group is muted for up to 8 days for report mail from it; an error inside the guard is not caught in the mail job.

## Why it is not pilot work

The narrow judge passed 48 of 48 on the merged build, and the wider run saw no mail reach a removed person in the scenes it reached. The rest are rare corners.

## Record

`.planning/gtm/SITE-EMAILS-RUN-1111.md`, last two sections. Evidence on the desktop: `~/orch/runner-state/emailcheck-acc3/`.
