# Newest groups: Views result cache can keep a secret group after a member is removed (MEDIUM)

Found by the outside read of the home-page change (2026-11-20). It is source-derived and was not reproduced at runtime. It applies to the stock Open Social view as well.

`views.view.newest_groups` caches query results by user and permissions, not by group membership. A bulk "Remove" of a member (`EntityDeleteAction`) does not invalidate `group_list`. A just-removed member's warm result cache can therefore keep a secret group's teaser in their "Newest groups" block until the cache clears.

**Small invited pilot:** yes, but rare: it needs bulk removal while that person's cache is warm.

**Fix (proposed by the reader, not yet run):** in `_localnodes_platform_hide_empty_newest_groups()`, give every display of the view the `user.group_permissions` cache context in place of `user`. Patch: `~/orch/trial-1120/read2-patches.md` (M1).

Add the real-profile regression test from the same file (L1): warm the block as a member, check that a signed-out visitor, a non-member and a site manager do not see the secret group, and check that it is gone after the member is removed.
