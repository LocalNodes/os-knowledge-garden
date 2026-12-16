# Phase 47: what a redeployed site gets

A redeploy runs `drush updatedb -y && drush cr` and no config import. This phase adds no module, no config file or key, no field, table or column, and no update hook or entrypoint line. Prerequisite (another lane): the redeploy turns on `localnodes_group_setup`, `localnodes_consensus` and `localnodes_proposal_feed` (`chief/spec-redeploy-turns-on-newly-required-modules.md`). Without it none of this shows.

**Gets, from code alone, on the first request after `drush cr`:**
- The creation form's kind question, preview line, rules sentence and join hint; Open Social's Type field hidden; "Create a group" as the title.
- No Set up tab; /group/{id}/setup redirects to Decisions.
- The member and organizer first screens on every existing open group's Decisions page, and the no-reason first list for its organizer.
- "Decision rules" opening a rule-change decision.
- The kind field on the edit page (an existing group reads as General unless it has a House set-up record).

**Gets from the worker's cron pass (about a minute after start):**
- Every current member of an existing group that people can only ask or be invited to join, who has no list entry of any kind, is put on the list of the people who decide (batched over passes on a large site). Anyone an organizer removed or disputed stays as they are.
- A starting group whose community template named a group template (e.g. house) and whose organizer is active gets that template applied, once.

**Does not get:**
- The demo example decisions and the demo first lists. Demo content loads only on a fresh install. An existing open demo group shows the organizer's first-list box instead. To get the examples, recreate the site (DC6: demo sites are throwaway).
- Anything already in a set-up record or rules version is unchanged: no rules change.

**Proof:** 47-05's existing-site leg (module list read back, roster rows read back after one cron pass, pages opened signed in), never a fresh-install pass.
