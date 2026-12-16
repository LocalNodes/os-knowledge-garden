priority: P3 | cluster: fund

# Fund: an upgraded site misses the payment page's group frame

From reading, 2026-11-29 (not run on a site with a payment). Fund alpha11 (a816d38, 450c7f0) changed `_social_group_treasury_update_block_visibility()` and `_social_group_treasury_update_page_title_block()`, which the install hook and the already-run updates 9001 and 9002 call. The schema stays at 9003. A site that ran 9001 and 9002 on fund alpha10 or earlier and is started on alpha11 keeps its old block settings: a group's payment page (`/group/*/treasury/transaction/*`) doesn't show in the group's frame, and the title-block changes don't arrive. A fresh install gets both.

Looks only: no money or privacy effect. Pre-launch rule: fresh installs only, so today the answer is to recreate such a site. Once a real site exists, the fix is a new update hook (9004) that calls both helpers again.
