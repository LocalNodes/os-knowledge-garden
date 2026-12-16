# Phase 49: what a redeployed site gets

A redeploy runs `drush updatedb -y && drush cr`, then `turn_on_required_modules` (merged in `docker/entrypoint.sh`), with no config import. This phase adds one module and changes code; it adds no update hook, no entrypoint line and no `drush config:set`.

**Gets, by the required-modules step (the new module is required by `localnodes_platform`, already installed):**
- `localnodes_moderation` and, through its own requirement, Open Social's `social_content_report` come on. Core runs their installs in dependency order: the reasons Abuse, Spam and Other are made; Open Social's grants; ours (the site manager's remove and edit permissions, view and close reports, the organizer group role's "see and close reports in this group", our strings on the flags and settings); then `localnodes_platform_modules_installed()` prunes the site manager to its list (which now holds these).
- The start reads the module list back and prints an ERROR line naming any module still off (existing step).

**Gets from code alone, on the first request after `drush cr`:**
- The refusal inside members-only scope (D-04), the calculator for open groups, the list filter, the close-route guard, the flagging access, the reporting guard and the notice routing.

**Gets with no special step, because it was there before:**
- Blocking a person (unchanged).

**Does not get / gaps:**
- Phase 49 reaches no site before G15's allow list is on its base (D-09, a hard cut condition): so a redeployed site always has the allow list, and this phase's permissions must be in its lists (49-02 Task 1 checks the base).
- Report notices made before this image: none exist (reporting was off on every site), so nothing old needs cleaning.
- Whether the administrator keeps Views UI's "administer views" is G15's lane's list (Q8); the read-back below records what the site has.

**Proof (49-05, existing-site leg):** a site installed from the published version (hub ref `parked/cut-1128a-three-items`, bfc89cf98e41c7c42e20b714aec0070d23899ed3, tree 7283aee83efe93b208ec1f1d22b3b3a0f18e85b2), then started on this phase's image. Read back: the module list (both modules on), the site manager role's permissions (each of 49-RESEARCH §4's site-manager rows present, none of the "nobody" or "running the site" rows), the organizer group role's new permission, the three reason terms, and whether the administrator role holds "administer views" (expected as Q8 is answered). Then pages opened signed in: the site manager's `/admin/content/reports` (200), a site page's edit form (200), a member's topic delete form in an open group (200) and in a members-only group (403), the organizer's group Reports page (200). A fresh-install pass is not accepted for this leg.
