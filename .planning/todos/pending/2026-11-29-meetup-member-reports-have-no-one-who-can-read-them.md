priority: P2 | cluster: reports
created: 2026-11-29
title: On a meetup site a member's report reaches nobody, because no role holds the report permissions
source: the review gate of the meetup set-up (Codex, first pass, review ref 543f2a5e0). Rating as given by the reviewer: MEDIUM, from reading, no run. The second pass did not raise it.

How it would happen, as the reviewer gave it: a member reports spam or a rude post. The meetup set-up turns the report module on and the administrator's fixed list withholds `view inappropriate reports` and `close inappropriate reports`; stock's role sanitation already leaves them off the content manager and the site manager on the platform. Notices go to active accounts that may view reports, and account 1 is blocked, so no ordinary account is told and none can open or close the report. On a pilot of a few dozen people a spam post or a mistaken post is plausible now and then, and each report waits unread.

Reviewer's fix: a handling path scoped to the people who may act, with notice, review and closure, keeping the members-only group boundary (a handler sees one reported item, never the rest of the group); tests for a member's report, the handler's notice, review and closure.

This is the other side of the existing rows "the stock report queue shows members-only group reports to staff" and "a host must be able to act on a report": withholding the permissions closes the exposure and leaves nobody to act. It is not limited to members-only groups: a member's report in an open group goes unread in the same way.

Raised again at the same rating (MEDIUM, from reading, no run) by both Codex passes on review ref 0946b651d, after the export modules were taken out of the meetup recipe. Unchanged by that change.
