# Launch gate: a site upgraded in place keeps the old notice templates

Found by Codex's publish check of the backup, notice-mail and WaaP sync on 11-11 (desktop `~/orch/okg-sync3-gate-codex.md`, second pass `okg-sync3-delta-codex.md`).

The rewrite that stops notice emails quoting members' words runs when `localnodes_platform` is installed, when any module is installed afterwards, and when a template's config is saved. A plain `drush updatedb && drush cr` does not run it. Today that is by rule: there are no real sites to upgrade and the repo forbids update hooks before launch. The three demo sites hold made-up content and pick the rewrite up at their next fresh install or the next time a module is switched on.

**Before the first in-place upgrade of a real site:** add the post-launch update step (an update hook or a deploy step that calls `NoticeMailTemplates::configure()`), and check it on a copy of that site.

## Corrected 11-11, 18:40

An earlier version of this note also ruled two more findings out of pilot scope. Codex's second pass showed both rulings rested on wrong facts, so both are being fixed instead:

- **The leave-a-group guard.** I wrote that a leaver's waiting notices are deleted when they leave. Only stored digest rows are. Notices already handed to the core queue or Advanced Queue stay, and are refused at send time only while an eight-day marker lasts. Fix: the marker gets no end date, with an exemption for people who can read the group's content without being members (sol1 Job 35, branch `fix/notice-guard-no-end`).
- **The storage company's error text.** I wrote that it reaches only the backup host. The restore script runs on the operator's own machine and calls the same wrapper. Fix: the scripts print a fixed operation name and exit code instead of the store's text.

The public code update stays unpublished until both fixes pass one more Codex read.
