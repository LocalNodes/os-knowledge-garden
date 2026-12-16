priority: P3 | cluster: cache
created: 2026-11-30
title: The acceptance list and the side panel can show a member's old display name after it is changed
source: the phase gate's first Codex pass of ref 17b1de8d4278db27413e21c0886bb36bb4a5729c (.chief-reviews/61-codex-first-pass.md); rated LOW; from reading, not run.

What happens: `AcceptanceListController.php` (line 84) and `AcceptancePanelBlock.php` (line 137) print each person's display name but do not depend on that person's user or profile in their cache metadata. An organiser who opened the list and later sees a member's changed name sees the old name until something else clears the cache. The reviewer calls it a misleading label; it does not show a person to anyone who could not see them before (not checked by a run).

To close: add the user (and the profile that supplies the name) as cache dependencies of each row, and a test that renames a member and reads the list again.

Reviewer's rating: LOW (first pass only), kept.
