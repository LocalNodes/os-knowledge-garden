# Making an organizer with no linked account adds no approver, silently (MEDIUM)

From phase 38 (D-18, research open question 3). The organizer-role sync in `group_treasury.module` skips a member with no linked account without saying so, and nothing re-syncs after they link one; the nudge's help text only tells people they must have signed in once. Phase 38 builds no new add-approver flow. Next step: tell the organizer when the sync skipped someone, and re-sync on account link. Check this against the architecture lane's separate approver role (D-20) before building.
