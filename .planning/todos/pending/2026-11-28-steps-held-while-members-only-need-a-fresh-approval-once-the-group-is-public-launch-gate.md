---
created: 2026-11-28
title: Steps held while a group was members-only need a fresh approval once the group is public (launch gate)
area: localnodes_platform, the members-only wait for a group fund's steps
source: Codex, first read of the held-steps fix after its fix round (worktree p441-setup-leak-run, .chief-reviews/held-steps-codex-r2-first.md); ruled 2026-11-28
severity: HIGH (the reviewer's rating, unchanged). Ruled for the pilot on 2026-11-28: it stays as built, because the published code already behaves this way and turning a group public is an organizer's deliberate act. Launch gate: before real communities.
---

When a members-only group turns public, the steps its fund held while it was members-only are carried out and become public. The members approved those steps expecting a members-only group.

Not built (the held-steps fix was parked the same day): one sentence for the organizer who turns a group public, before confirming: "Steps your group held while it was members-only will now be carried out and become public." It goes in with this todo.

Before real communities: a step that was held while the group was members-only is not released by turning public. It needs a fresh approval by the now-public group; only steps started after that moment go out as usual. The hold has to be marked when the step is first held, and today's tests that expect release on turning public change with it.

Also under this todo (both reads of the parked fix, HIGH): an organizer turns the group public and then unlinks the fund or deletes the group before the next scheduled run; nothing marks the held approval, set-up or batch, and they go out. The same rule closes it.
