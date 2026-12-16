# Phase 61: Join and welcome - Context

**Gathered:** 2026-11-29
**Status:** Ready for planning
**Decided by:** the journey lead, answering GSD's questions under the lane's standing leave. The owner sees the drawing and the built screen together at his weekly look (rule of 28 November: build without waiting).

<domain>
## Phase Boundary

A newcomer gets into a meetup group and knows its rules. They sign in the way the site offers, join an open group, accept the group's named rules revision, and find the welcome waiting. A members-only group keeps its records from site managers who are not in it.

The phase has three kinds of work:
- **Verify on a running site, nothing rebuilt:** JOIN-01 (sign-in, both paths), JOIN-02 (open joining) and JOIN-06 (members-only protections).
- **New module `group_agreements`:** JOIN-03 (accept a named rules revision, with a record kept) and JOIN-04 (a prompt to accept changed rules).
- **Part built:** JOIN-05 (open the seeded welcome). The seed exists from Phase 60; this phase checks that a new member can open it and closes the seed's retry gap.

Out of scope:
- A hierarchy of rules (D16: agreements only).
- Notices or email about changed rules (Phase 69).
- Rules changed through a recorded group decision (Phase 64; see D-05).
- Any new staff or members-only hardening (A13-1128, R1-1128).
- The practice sense check seed (SETUP-03, Phase 65).

</domain>

<decisions>
## Implementation Decisions

### What is built new
- **D-01:** `group_agreements` is a new module in our repository at `html/modules/custom/group_agreements`. It stays unpublished until after the pilot (evening file).
  - The meetup recipe switches it on, so a funds-off meetup site has it without the practice-fund recipe.
  - Its config lives in its own `config/install`, or in `hook_install` where YAML cannot express it.
  - — **Reversibility:** costly — its entity tables are new schema. It is pre-launch, so a fresh deploy carries any change, but after the pilot a change needs update steps (H8, H39).
- **D-02:** Prior art comes first (R2-1128, owner 11-26).
  - Research reads Drupal's Legal and Entity Legal modules: document versions, an acceptance record per person and version, and asking again on a new version.
  - It also reads how the leaders handle group agreements: Loomio, Decidim, Open Collective, Hylo, Karrot and Luma.
  - The plan says what it uses, adapts or skips, and why. Taking a contrib module whole is acceptable only if it can be scoped per group and fits D-04 to D-08. Otherwise we build a small module and say so.
  - Labels are never copied from another product.
- **D-03:** The acceptance test is the drawing `~/Code/localnodes/lead-handoff/questions/phase-61-group-rules-drawing.html` (R3-1128, W3).
  - Its open choice is answered **(a): a member carries on posting, with a prompt to accept**. Neither joining nor posting waits for acceptance.
  - Every "Our default" in the drawing's notes is adopted as drawn, except publishing, which D-05 replaces.
  - Where stock cannot give a drawn look point, the closest stock part is built, and a picture pair goes on the look layer's list with one line to the laptop lead (11-28 rule).
  - Once built, the running screen's screenshots go beside the drawing in `lead-handoff/questions/`.

### The record
- **D-04:** A rules revision belongs to one group. It has:
  - a name, non-empty and unique within the group;
  - the rules text;
  - who published it and when;
  - the agreement note (D-05).

  An acceptance records:
  - the group;
  - the member's account;
  - the exact revision;
  - the time.

  Earlier acceptances are kept when a new one is made. A published revision's name and text are never edited in place; a change is a new revision. — **Reversibility:** costly — this is the shape every later reader (Phase 64 and the waiting-on-you page in Phase 69) builds on.
- **D-05:** Publishing works around D3 versus the phase order. D3 says changing the rules is itself a decision, but `group_decisions` arrives only in Phase 64.
  - In this phase, a group organiser publishes a revision with a **required plain line saying how the group agreed it** (for example "Agreed at the December meetup").
  - The line is stored with the revision and shown on the rules page beside the change.
  - Phase 64 adds the link to a recorded group decision and makes publishing a *changed* revision go through an agreed decision. The free line stays for a group's first rules.
  - Phase 64's discuss must carry this: it is written into its Deferred block below and into the todo of D-17.
  - The drawing's "choose the decision" field is therefore not built here. It is a known difference from the drawing, listed with the screenshots.
- **D-06:** Who reads what, per the drawing's defaults and G9, G11, G14 and G18:
  - A member reads their own acceptance on the rules page.
  - The group's organisers read the group's acceptance list.
  - Other members, visitors, organisers of other groups and site staff outside the group get no list, no count and no one's status.
  - No new staff access is added. Site managers get nothing here that they do not already get.
  - In a members-only group, everything follows `MembersOnlyScope`: a site manager who is not a member sees nothing.
- **D-07:** The rules text follows the group's own visibility.
  - An open group's rules can be read by anyone who can read the group, without the accept form or anyone's acceptance.
  - A members-only group's rules are for its members.
  - A hidden group answers "not found" (G11, A6-1128).
- **D-08:** The changed-rules prompt is group-scoped. It shows on the member's own pages in that group while the current revision is unaccepted, and its control opens the current rules.
  - It uses a stock message or notice component, with no look of our own (R4-1128, W14).
  - It is not a site-wide banner, an email or a notification. Notices are Phase 69's.
  - A member who has never accepted, but who joined after rules existed, sees the same prompt (the drawing's default).
- **D-09:** The joining order: the open-group join completes first (stock). The member then lands on the rules page if the group has rules, and on the group otherwise.
  - Accepting keeps the member on the rules page, shows the saved state and offers the welcome discussion.
  - With no rules published, the Rules tab tells organisers how to publish and tells members that the group has no written rules yet.
- **D-10:** No group starts with seeded rules. A group's rules are its own agreement (D3), so the welcome seed stays the only seed in this phase.

### Verify-only requirements
- **D-11:** JOIN-01 is checked on two local Docker test sites built from the phase's ref, at most two at a time, each deleted when done.
  - **Funds-off site:** stock password sign-in, read from the rendered page.
  - **Funds-on site (practice recipe, Sepolia, test network):**
    - the sign-in panel's order and labels per S11, read from the rendered page and checked against JOIN-01's words;
    - "Manager sign-in" kept separate;
    - member password forms hidden.
  - The provider's own sign-in is not completed, because that needs a real account, which is the owner's. Wallet proof before funds or votes is covered by the existing tests, named in the plan.
  - Fold: the todo on the sign-in title smoke test (D-16).
- **D-12:** JOIN-02 (open joining) and JOIN-05 (opening the seeded welcome as a new member) are checked on the same funds-off site, signed in as a fresh member, with no sign-in link printed.
- **D-13:** JOIN-06 waits for old 49.
  - Old 49 (`build-site-manager-jobs`) is not on hub main on 2026-11-29: it is 79 commits ahead, and its own lane is finishing the queue, the existing-site leg and two reads.
  - Everything else in this phase is planned and built now. The JOIN-06 check on a running site is the phase's last plan and runs only once old 49 is on hub main.
  - The `group_agreements` build may land on hub main on its own gate before then. The phase is marked complete only after JOIN-06 is checked.
  - If old 49 is killed instead, JOIN-06 is checked against main's existing protections (`MembersOnlyScope` and its tests), and the plan says so.

### Words and the gate
- **D-14:** Every label is for an ordinary neighbour, with no technical words (W1, W2, W5). Page titles are in Title Case; labels, buttons and prose in sentence case (W13). New public wording that makes a promise goes to the owner (W15). Accepting a group's rules promises nothing beyond what the rules say.
- **D-15:** The gate is the same as Phase 60's:
  - the word scan of added lines;
  - tests green on one ref;
  - the fresh walk with this cut's pages, plus the existing-site leg (`tests/walk/local.sh` and `tests/walk/existing.sh`);
  - Codex twice on the same ref with no open HIGH, the second pass fresh;
  - one fix round;
  - a Gemini prompt written and named as owed.

  Docker test sites: at most two at a time, deleted when done. GSD's gate command now includes `bash scripts/test/php.sh` (hub main 5fe1548be).

### Amendments after research (journey lead, 2026-11-29, from 61-RESEARCH.md's open questions)
- **D-19 (what changed):** a revision stores a "what changed" line, required on every revision after the group's first and shown on the rules page beside the earlier acceptance. This is in addition to D-05's agreement line.
- **D-20 (not found):** on this site the only hidden shape is a members-only group. For a members-only group, the rules routes answer "not found" to anyone who is not a member: visitors, other members, and site staff outside the group. This follows G11 and A6-1128 and reveals less than stock's 403. The conversion is limited to the module's own routes. Access is checked with `MembersOnlyScope::groupIsMembersOnly()` plus group membership, never `isMembersOnly()`, which returns FALSE for entities other than nodes, posts and comments.
- **D-21 (first landing):** `FirstLanding` is unchanged. The prompt block (D-08) is the guarantee for members who join by any route; the join redirect (D-09) is a convenience on the stock join form only. A note for the owner's look is listed with the screenshots.
- **D-22 (walk):** the existing-site leg gets a members-only group placeholder, and the closed-group list in the walk is kept. Each is a separate commit, so old 49's walk changes merge cleanly. A moved site never gets the module (recipes apply on fresh install only), so the rules pages are `expect fresh` lines.
- **D-23 (clean-up):** a member's acceptances are deleted when their account is deleted, and a group's revisions and acceptances when the group is deleted. They are kept when a member leaves the group, so the record of who accepted what holds.
- **D-24 (smaller points):**
  - The welcome topic keeps Phase 60's "Say Hello" title. The drawing's "Welcome to ..." is listed as a known difference with the screenshots.
  - Rules are plain text with paragraphs.
  - The prompt shows on the member's group pages, not on the rules page itself; the rules page shows the member's state.
  - Stock's own join message is left as it is.

### Amendments after plan check (journey lead, 2026-11-29)
- **D-20a (no house exception):** D-20 holds as written. Account 1, the administrator role and every other site role get "not found" on a members-only group's rules routes unless they are a member of that group. Our code adds no exception for `isAdmin()` roles or for account 1, even where other members-only content has one. Being stricter here reveals less, and nothing in this phase needs staff to read the rules.
- **D-22a (moved-site walk):** replaces D-22's "expect fresh" wording. The moved site walks a stock-only pages file first. Then the rules pages are walked after the module is switched on (`WALK_ENABLE_AFTER` with the after-module pages file), because the leg fails on any "not found". The members-only placeholder and the closed-group list remain separate commits.
- **D-08a (never-accepted wording):** the same prompt component carries different words for a member who has never accepted ("Please read and accept {name}.") and for one who accepted an earlier revision. Both open the current rules. This is accepted, and listed for the owner's look with the screenshots.
- **D-18a (where the record goes):** the taken-or-deferred list from the `22.1-20-first-minutes` notes goes in the 61-06 summary, and its deferred items go as one bullet in this file's Deferred block, as D-18 directs.

### Amendments after the drawing check (journey lead, 2026-11-29, from 61-UAT.md)
- **D-25 (lead-in):** "These are the rules for taking part in {group}." is the rules page's own line, not part of the organiser's text. It shows under the rules' name and above the rules text on every state of the rules page, with the group's label as plain text.
- **D-26 (refused frame):** on the module's own routes, a viewer who can see the group but may not use the page (a plain member on the publish page or the acceptance list) gets Drupal's own refusal page, "Access Denied: You are not authorized to access this page.", on that address. This supersedes 61-01's "this is stock and is kept" line for the module's routes only. Stock's move to the About page stays on every stock route, the join page included, and D-20 and D-20a (not found on a members-only group) stand.

### Claude's Discretion
- The entity design (content entities against `group_relationship`, or plain entities with a group reference), the routes and the access handlers, chosen from the prior-art read.
- How the prompt is placed (a block in the group's region, or a message on group routes), within stock components.
- Test split between Kernel and Functional classes.

### Folded Todos
- **D-16:** `.planning/todos/pending/2026-11-28-the-smoke-test-of-the-sign-in-title-accepts-the-old-words.md`. The sign-in title smoke test still passes on the old words, so JOIN-01's check needs it fixed.
- **D-17:** `.planning/todos/pending/2026-11-29-a-welcome-that-failed-at-group-creation-is-not-tried-again.md` (LOW, Codex). A welcome that failed at group creation is not tried again when the group is saved. JOIN-05 promises the welcome is there, so the retry (bounded, recorded once, never duplicating) is built here.
- **D-18:** Branch `22.1-20-first-minutes` (LAND-OR-KILL-1128 row: "fold: Phase 61 Join and welcome"). Research reads its notes and takes only the entry steps that fit D-09 and the welcome. Anything beyond the phase boundary goes to Deferred.

</decisions>

<canonical_refs>
## Canonical References

**Downstream agents MUST read these before planning or implementing.**

### Rulings and scope
- `.planning/RULINGS-SORTED-1128.md`: part 3, "Across all ten phases" and "Phase 61 — Join and welcome"; part 1 rows D3, D16, S1, S4, S5, S6, S7, S11, G1, G2, G9, G11, G14, G18 and U8.
- `.planning/research/REQUIREMENTS-PASS-1128/OWNER-GO-AND-ADDITIONS-1128.md`: the owner's own file.
- `.planning/workstreams/v5/REQUIREMENTS.md`: JOIN-01 to JOIN-06.
- `.planning/workstreams/v5/ROADMAP.md`: the Phase 61 section.
- `.planning/research/REQUIREMENTS-PASS-1128/STOCK-CHECK.md`: rows 12, 21 and 23.
- `.planning/LAND-OR-KILL-1128.md`: the rows for `build-site-manager-jobs` and `22.1-20-first-minutes`.

### Drawing (the acceptance test)
- `~/Code/localnodes/lead-handoff/questions/phase-61-group-rules-drawing.html`: frames, sources table, "Our default" notes and prior-art lines.
- `~/Code/localnodes/lead-handoff/questions/INDEX.md`: the section "Drawings for his weekly look" (61 built on choice (a)).
- `~/Code/localnodes/lead-handoff/journey-v5/mockups-1128/NOTES.md`: the D3 note this context answers with D-05.

### Lane rules
- `~/Code/localnodes/lead-handoff/chief/RULES-FOR-LANES-1125.md`, `~/Code/localnodes/lead-handoff/chief/R7-1128.md` and `~/Code/localnodes/lead-handoff/chief/review-note.md` (the rating paragraph for every review brief).
- `.planning/LAUNCH-GATE.md`: header rules on what waits.

### Previous phase
- `.planning/workstreams/v5/phases/60-meetup-site-set-up/60-CONTEXT.md` (D-01 to D-24) and `60-VERIFICATION.md`.

</canonical_refs>

<code_context>
## Existing Code Insights

### Reusable Assets
- `html/modules/custom/localnodes_platform/src/Form/TermsConsent.php`, `src/Controller/SiteTermsController.php` and `tests/src/Kernel/TermsAgreementRecordTest.php`: the site-terms consent and how acceptance is recorded. These are the shape and words to reuse for group rules where they fit.
- `html/modules/custom/localnodes_platform/src/Access/MembersOnlyScope.php` (`isMembersOnly`, `groupIsMembersOnly`, `groupsOf`) and its Kernel test: every reader check in a members-only group goes through it.
- `html/modules/custom/localnodes_group_seeds`: `GroupSeeder` plus the tagged `localnodes_group_seed` services, with done-records in keyvalue `localnodes_group_seeds`. The welcome seed and the D-17 retry live here.
- `recipes/localnodes_meetup/recipe.yml`: where `group_agreements` is switched on.
- `html/modules/custom/localnodes_platform/src/Account/AdministratorPermissions.php`: every new permission is classified here, and the install test fails on an unclassified one.
- `tests/walk/cuts/*.pages`, `tests/walk/local.sh`, `tests/walk/existing.sh` and `tests/walk/site.sh`: the walk and the existing-site leg.

### Established Patterns
- Group-scoped access goes through Group's permissions plus `MembersOnlyScope`, never a role-wide bypass.
- Plain-word labels, stock components and no custom styling (R4-1128).
- Recipes switch modules on during a fresh install only. A redeploy applies no recipe, so an existing site does not get `group_agreements` (as in Phase 60, D-03).

### Integration Points
- The group's tabs (a "Rules" tab), the group pages where the prompt shows, the join redirect, and the welcome topic's link after acceptance.

</code_context>

<specifics>
## Specific Ideas

- The drawing's names, groups and dates are invented, and so is all demo content. Never a real person, group or place.
- The accept button reads "Accept rules". The rules page keeps the group frame throughout.

</specifics>

<deferred>
## Deferred Ideas

- **Phase 64 (Decide):** link a rules revision to a recorded group decision, and require an agreed decision for publishing a changed revision (D3). Keep the free agreement line for a group's first rules (D-05).
- **Phase 69 (Notifications):** a notice, or a waiting-on-you entry, when the rules change.
- **Later:** a hierarchy of rules or rule templates (D16). Requiring acceptance before posting (option (b) of the drawing) only if the owner asks at his look.
- **From branch `22.1-20-first-minutes` (D-18):** the name step ("What should we call you?") and its prefill from the sign-in provider, the username made from the name, the "New member" display-name fallback, the landing-gate hook with its finishing step, the first landing on home with a tour when no group is marked for everyone, the three site tour steps with their seen-state and phone handling, the Site guide link in the help menu, the "Take the site tour" links, the tour on every group a member belongs to with its "Take the tour" button, and the first-group tip (the welcome keeps its own body). Only the idea of landing on the rules page after joining is taken, as the join redirect of D-09. Not built in this phase.

### Reviewed Todos (not folded)
- `.planning/todos/pending/2026-11-06-explore-codifying-rules-and-hierarchies.md`: D16 approves agreements only; the hierarchy design stays deferred.

</deferred>

---

*Phase: 61-join-and-welcome*
*Context gathered: 2026-11-29*
