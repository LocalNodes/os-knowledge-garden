# Phase 50: what a redeployed site gets

A redeploy runs `drush updatedb -y && drush cr`, with no config import. This phase adds:
- no module;
- no config file or key;
- no entity, field, table or column;
- no permission;
- no update hook;
- no entrypoint line.

**Gets, from code alone, on the first request after `drush cr`:**
- **Every redrawn page:**
  - the list;
  - Propose and the rule change;
  - a decision's page in every state, with the response card on it;
  - replace or withdraw;
  - the meeting form;
  - the list of the people who decide;
  - the four new pages (history, the list's history, the group's rules, the deadline examples);
  - the refusal page.
- **The group frame on decision pages.** It comes from a context provider or a read-time config override, so nothing is written to the site's configuration.
- **Members reading the list of the people who decide** (a route access change in code).
- **The notices' new words, for old notice rows too.** The words are computed from the row's kind when shown, and the same goes for emails sent after the redeploy.
- **History pages for decisions made before the redeploy.** They are built from rows already stored: responses, their history, the list's audit rows, predecessor and successor. A decision older than the response history (none on any site: 25.3 kept history from its first build) would show its proposal line only.

**Does not get, and why:**
- **The discussion on a decision page** arrives with phase 43's own module and configuration (its comment field). If 43's comment field is config installed with a module already on, a redeployed site gets it only through 43's own redeploy note. That is 43's gap, named in 43, not here.
- **The walk's seeded example** is test data only.
- **Demo content** (phase 47-04's example decisions) loads on a fresh install only (DC6).

**Gap named:** none from this phase. Everything is code that reads stored rows.

**Proof:** 50-08's existing-site leg. A site is installed from hub main before this phase, with decisions in several states, and then started on this phase's image. The module list is read back and every page is opened signed in. A fresh-install pass is never the proof.
