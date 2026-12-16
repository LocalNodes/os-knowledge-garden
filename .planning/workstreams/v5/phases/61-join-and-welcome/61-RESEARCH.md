# Phase 61: Join and welcome - Research

**Researched:** 2026-11-29
**Domain:** Drupal 10.6.21, Group 2.3.2, Open Social 13.1.0; a new group-scoped consent module (`group_agreements`), join redirect, welcome-seed retry, and running-site checks of sign-in, joining and members-only protections.
**Confidence:** MEDIUM-HIGH for the code reading (most of it opened and quoted); MEDIUM for prior art (web pages are thin); everything about behaviour on a running site is "from reading", because this lane ran nothing.

<user_constraints>
## User Constraints (from CONTEXT.md)

### Locked Decisions

#### What is built new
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

#### The record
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

#### Verify-only requirements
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

#### Words and the gate
- **D-14:** Every label is for an ordinary neighbour, with no technical words (W1, W2, W5). Page titles are in Title Case; labels, buttons and prose in sentence case (W13). New public wording that makes a promise goes to the owner (W15). Accepting a group's rules promises nothing beyond what the rules say.
- **D-15:** The gate is the same as Phase 60's:
  - the word scan of added lines;
  - tests green on one ref;
  - the fresh walk with this cut's pages, plus the existing-site leg (`tests/walk/local.sh` and `tests/walk/existing.sh`);
  - Codex twice on the same ref with no open HIGH, the second pass fresh;
  - one fix round;
  - a Gemini prompt written and named as owed.

  Docker test sites: at most two at a time, deleted when done. GSD's gate command now includes `bash scripts/test/php.sh` (hub main 5fe1548be).

#### Folded Todos
- **D-16:** `.planning/todos/pending/2026-11-28-the-smoke-test-of-the-sign-in-title-accepts-the-old-words.md`. The sign-in title smoke test still passes on the old words, so JOIN-01's check needs it fixed.
- **D-17:** `.planning/todos/pending/2026-11-29-a-welcome-that-failed-at-group-creation-is-not-tried-again.md` (LOW, Codex). A welcome that failed at group creation is not tried again when the group is saved. JOIN-05 promises the welcome is there, so the retry (bounded, recorded once, never duplicating) is built here.
- **D-18:** Branch `22.1-20-first-minutes` (LAND-OR-KILL-1128 row: "fold: Phase 61 Join and welcome"). Research reads its notes and takes only the entry steps that fit D-09 and the welcome. Anything beyond the phase boundary goes to Deferred.

### Claude's Discretion
- The entity design (content entities against `group_relationship`, or plain entities with a group reference), the routes and the access handlers, chosen from the prior-art read.
- How the prompt is placed (a block in the group's region, or a message on group routes), within stock components.
- Test split between Kernel and Functional classes.

### Deferred Ideas (OUT OF SCOPE)
- **Phase 64 (Decide):** link a rules revision to a recorded group decision, and require an agreed decision for publishing a changed revision (D3). Keep the free agreement line for a group's first rules (D-05).
- **Phase 69 (Notifications):** a notice, or a waiting-on-you entry, when the rules change.
- **Later:** a hierarchy of rules or rule templates (D16). Requiring acceptance before posting (option (b) of the drawing) only if the owner asks at his look.
### Reviewed Todos (not folded)
- `.planning/todos/pending/2026-11-06-explore-codifying-rules-and-hierarchies.md`: D16 approves agreements only; the hierarchy design stays deferred.
</user_constraints>

<phase_requirements>
## Phase Requirements

| ID | Description | Research Support |
|----|-------------|------------------|
| JOIN-01 | Stock password sign-in with funds off; with funds on: Sign in, Use a browser wallet, then Email me a sign-in link, Manager sign-in separate, wallet proof before funds or votes; verify on a running site | The sign-in panel is `localnodes_web3`'s `SignIn.php` plus a `form_alter`; funds-off leaves stock untouched. Existing Kernel tests pin order, labels and wallet proof. The smoke test fix (D-16) and a two-site read are the new work. See "JOIN-01". |
| JOIN-02 | Join an open meetup group; verify on a running site | Stock join form; a verified member holds `join group` on the outsider-verified role. Redirect to the rules page is hooked without a patch. See "Join flow". |
| JOIN-03 | Accept a named rules revision | New module: rules entity (immutable, named, per group) and acceptance entity (one per revision and member). See "Architecture Patterns". |
| JOIN-04 | Prompt to accept changed rules | A group-scoped block in the `content` region beside the stock messages block; no posting barrier. See Pattern 5. |
| JOIN-05 | Open the seeded welcome discussion; the seed remains | Seed exists; add the bounded retry (D-17) and a welcome lookup used by the accepted panel. See "Welcome seed retry". |
| JOIN-06 | Members-only group works with existing access protections; verify on a running site | Protections live on main (scope class, install step, tests, walk). Old 49 adds a module and tests. See "JOIN-06 and old 49". |
</phase_requirements>

## How to read the tags

Nothing in this file was proven by a run. The lane is read-only: no Docker site, no test run, no workflow.

- `[VERIFIED: path:lines]` means the file was opened with the Read tool in this session and the value is quoted beside the claim.
- `[FROM READING: path:lines]` means the file was read this session through the shell (`cat`, `sed`, `grep`), so the claim is from reading only. The planner must treat these as claims to be proved by a test or the walk, not as facts.
- `[CITED: url]` means a web page was fetched and read.
- `[ASSUMED]` means a search snippet, or training knowledge, or a guess. It needs the planner's or owner's confirmation.

## Summary

The phase is mostly one new module plus checks. The module needs two plain content entities (rules revisions and acceptances) that carry a group id, not group relationships; one local task tab on the group page; one block for the prompt; one Form API accept form; one organiser publish form; one organiser list; one exception subscriber so a group the viewer cannot see answers "not found"; and a form-level hook that sends a freshly joined member to the rules page. It adds no site permission, so the administrator allow-list needs no new classification, only the module added to the meetup test lists. Everything the module needs from Group and Open Social already exists (tab pattern, hero-block path lists, roles, join form). No patch is needed anywhere.

Two traps change the design. First, `MembersOnlyScope::isMembersOnly()` answers FALSE for anything that is not a node, post or comment, so passing it our entities would fail open; the reader check must call `groupIsMembersOnly($group)` (unchanged on the old 49 branch) and then require real membership. Second, stock's site-manager group roles are `admin: true` until `_localnodes_platform_protect_private_groups()` empties them, so every Kernel test of access must run that step, and the handler must not lean on it for the non-member case.

Prior art says build small. Neither Drupal Legal module is in the code, both are site-wide (Legal logs in-block until accept; Entity Legal scopes by role and uses one config bundle per document), and neither can be scoped per group without more code than a small module. We adapt their shape (immutable versions, one acceptance row per user and version, a soft prompt on change) and skip the rest.

**Primary recommendation:** build `group_agreements` as two plain content entities with a `gid` reference (unique keys in the storage schema), group-view access for reading, two group permissions for organisers, and a `KernelEvents::EXCEPTION` subscriber for the "not found" rule; wire the join redirect in an `#after_build` callback so it runs after Open Social's submit handler; keep the welcome retry to a failure marker with a cap of three tries.

**Suggested plan shape** (for the planner to refine):
1. Entities, schema keys, access handlers, services and their Kernel tests (no pages yet).
2. Pages: rules tab, accept form, publish form, organiser list, not-found subscriber, hero-block paths, group permissions grant in `hook_install`, recipe and install-test wiring.
3. Prompt block, join redirect, welcome link, and Functional tests.
4. Welcome seed retry (independent of 1 to 3) and the smoke test fix (independent).
5. Walk pages file, running-site checks of JOIN-01, JOIN-02, JOIN-05, existing-site leg, word scan, review gate.
6. Last, after old 49 lands (or is killed): JOIN-06 check and phase close.

## Architectural Responsibility Map

| Capability | Primary Tier | Secondary Tier | Rationale |
|------------|-------------|----------------|-----------|
| Store rules revisions and acceptances | Database / Storage | API / Backend | Content entities with unique keys; the database refuses a duplicate even in a race. |
| Who may read rules, accept, publish, read the list | API / Backend | none | Entity access handlers and route checks; never the browser or hidden controls. |
| "Not found" for a hidden group | API / Backend | none | An exception subscriber that runs before the login redirect; the browser only shows the page it is given. |
| Rules tab, accept and publish pages | Frontend Server (Drupal render) | API / Backend | Stock local task, stock card and form markup. |
| Changed-rules prompt | Frontend Server (block) | none | A block per request with user and group cache contexts. |
| Redirect after joining | API / Backend | none | Form submit handler; the browser only follows it. |
| Sign-in panel order, "Manager sign-in" | Frontend Server | Browser / Client | Server renders the order; `js/signin.js` only reveals the wallet choice once the wallet script is ready. |
| Wallet proof before funds and votes | API / Backend | Browser / Client | `SignatureGuard` refuses unproven sessions; the browser only supplies the signature. |

## Prior Art (R2-1128): what we use, adapt or skip

| Source | What it does | Decision | Why |
|--------|-------------|----------|-----|
| Drupal Legal (`legal`) | One site-wide Terms page, each acceptance logged with version, language, revision and time; a new version asks every user again; users who have not accepted cannot log in. 4.0.0-beta3 (13 July 2025), stable 3.0.3, "minimally maintained". `[CITED: https://www.drupal.org/project/legal]` Its acceptance entity `legal_accepted` has fields version, revision, language, uid and a time. `[CITED: https://git.drupalcode.org/project/legal/-/raw/4.0.x/src/Entity/Accepted.php]` | **Skip as a dependency; adapt the shape.** Keep: one immutable text per version, one acceptance row per user and version. Skip: login blocking, languages, site-wide scope. | Not in `composer.lock` or `html/modules/contrib` (STOCK-CHECK row 12 and a listing of the folder). No group scope. Blocking login on change is the opposite of D-03 (a). |
| Drupal Entity Legal (`entity_legal`) | Documents are config entities (bundles), versions are content entities, acceptances are content entities with `vid`, `uid`, `acceptance_date`, `data`. Re-acceptance can be a popup, a status message or a redirect. Scoping is by user role only. 4.1.0-alpha1 (21 March 2025), no stable release, minimally maintained. `[CITED: https://www.drupal.org/project/entity_legal]` `[CITED: https://git.drupalcode.org/project/entity_legal/-/raw/4.1.x/src/Entity/EntityLegalDocumentAcceptance.php]` | **Skip as a dependency; adapt two ideas.** Keep: acceptance row = version + user + time; a soft "status message" way of asking again. Skip: a config bundle per document. | A document is a config bundle, so a new document per group would mean creating config at runtime for every group, which breaks "fresh deploy carries config" and the no-update-hook rule. No per-group scope; alpha only. Taking it whole fails D-02's own test. |
| Loomio | Searched for a built-in accept-the-agreement step. None found: a 2014 feature request, and communities running their own vetting by hand. `[ASSUMED]` from search snippets (not opened) | **Skip.** Nothing to reuse for the record or the prompt. | Thin source. |
| Decidim | Platform terms: acceptance stored as a timestamp on the user (`accepted_tos_version`), set by an accept action. Re-prompt logic not confirmed. `[ASSUMED]` from search snippets (rubydoc summary, not opened) | **Adapt the idea only:** one timestamp per acceptance, own-account only. | Site-wide, one value per user; we need history per revision and group. |
| Open Collective | Terms accepted by creating an account; the code of conduct pages carry no sign-off step or record. `[ASSUMED]` from search snippets | **Skip.** | No acceptance record. |
| Hylo | Platform agreements are consented to by everyone; **group agreements** are set by each group's stewards and "presented to members when they are joining a group, and for people who already joined but have yet to agree to a new agreement". `[ASSUMED]` from a search snippet; the page itself 404'd when fetched. | **Adapt the idea:** ask at joining and ask again for people who joined earlier. This is the only one of the six with group-scoped agreements and a re-prompt, and it matches D-08 and D-09. | Not read in full, so only the idea is taken; no labels. |
| Karrot | Each group has an "agreements" section with vision and rules; entries are marked published or pending; no member acceptance found; a forum post says edit rights were never settled. `[ASSUMED]` from search snippets; its forum page did not describe the feature when fetched. `[CITED: https://community.karrot.world/t/default-group-agreements/1778]` (page says an agreement section exists and proposes a default text; nothing on acceptance) | **Skip**, except the idea that a group's first rules may be free-form. | No consent record. |
| Luma | Event terms are accepted by a checkbox "By registering, I agree to the event terms" with an optional "show text before accept" and an optional typed signature. The page does not say whether acceptance is stored, versioned or shown again. `[CITED: https://help.luma.com/p/event-terms]` | **Skip.** | Event scope, no record described. |
| Our own `TermsConsent`, `SiteTermsController`, `TermsAgreementRecordTest` | See "How our code already does consent" below. | **Adapt the form pattern and the tests' principles; skip the storage.** | Same checkbox, same error linkage; the storage is one site-terms version in `user.data`, which cannot hold history per revision and group. |

Labels are not copied from any product. The only words that come from existing text are the drawing's and `TermsConsent`'s own sentence "I agree to the site terms", changed to "I agree to the group rules" as the drawing already does.

## Standard Stack

No new external package is installed. Everything is Drupal core, Group, Open Social and our own modules.

### Core
| Library | Version | Purpose | Why standard |
|---------|---------|---------|--------------|
| Drupal core | 10.6.21 `[FROM READING: composer.lock, read through the shell]` | Content entities, Form API, block and local task plugins, event subscribers | The platform. |
| `drupal/group` | 2.3.2 `[FROM READING: composer.lock; html/modules/contrib/group/group.info.yml line 13 `version: '2.3.2'`]` | Group entity, roles, `_group_permission` route requirement, `GroupAccessResult` | Already on, and Open Social pins it. |
| `goalgorilla/open_social` | 13.1.0 `[FROM READING: composer.lock]` | Flexible group type, roles, join form, hero blocks | The base of every site. |
| `localnodes_platform` (ours) | in repo | `MembersOnlyScope`, install step that empties site-role group roles | Needed for D-06. |
| `localnodes_group_seeds` (ours) | in repo | Welcome seed and its retry | JOIN-05, D-17. |

### Supporting
| Library | Version | Purpose | When to use |
|---------|---------|---------|-------------|
| Core `inline_form_errors` | core | Error summary shape shown in the drawing (frame 2) | Already used by the register form. `[FROM READING: TermsConsent.php docblock lines 18-22]` |
| Core `date.formatter` | core | Viewer's own time zone in "Accepted on" | Format `F j, Y, g:i a T` gives "November 28, 2026, 6:10 pm MST". |

### Alternatives Considered
| Instead of | Could Use | Tradeoff |
|------------|-----------|----------|
| Plain entities with a `gid` reference | Group relationship plugin (`group_content`) | A relationship shows up in Group's own lists: the "All entities" task at `entity.group_content.collection` (`group.links.task.yml`, `group.content`, weight 15) and `group_content_list` cache tags; `MembersOnlyScope::groupsOf()` only knows nodes and posts. It also needs a content-type config entity per group type. Acceptances are personal records and must appear in no stock list. Use plain entities. |
| `legal` / `entity_legal` | build small | See the prior-art table. |
| Core entity revisions for "rules revision" | one entity per published revision | Do not use Drupal's own revision system: the group's current rules and its history must both be addressable by id from an acceptance row, and an in-place revision of one entity is what D-04 forbids. A new entity per revision is the plain reading of D-04. |

**Installation:** none. Add the module to `recipes/localnodes_meetup/recipe.yml` under `install:` (see "Wiring").

**Version verification:** no package is installed, so no registry command applies.

## Package Legitimacy Audit

No external package is installed in this phase, so the seam check was not run. Both Drupal Legal modules were read from drupal.org and git.drupalcode.org and are not installed. **Packages removed due to [SLOP] verdict:** none. **Packages flagged as suspicious [SUS]:** none.

## Architecture Patterns

### System Architecture Diagram

```
 Newcomer ──sign in (stock, or S11 panel on funds-on)──► site
     │
     ▼
 Open group page ──"Join"──► entity.group.join  (Group; _social_group_access; join group)
     │                         form: group_content_flexible_group-group_membership_group-join_form
     │   submit handlers, in order:
     │     1 stock save  2 Open Social _social_group_action_form_submit (redirect = group home)
     │     3 OURS (added in #after_build, so last): group has a current rules revision?
     │            yes → redirect to /group/{gid}/rules + stock status message
     │            no  → leave stock redirect
     ▼
 /group/{gid}/rules  (tab "Rules")
     ├─ exception subscriber: viewer cannot view group → 404 (not 403, not login redirect)
     ├─ current revision text (group-view access; no form for non-members)
     ├─ member panel: "Your acceptance" (own rows only)
     ├─ AcceptRulesForm ── tick? ── no → error, nothing saved
     │                         └─ yes → still current? member? → insert acceptance
     │                                    (unique key: revision+member; a repeat is a no-op)
     │                                    → same page, saved state + "Open welcome discussion"
     ├─ organiser buttons (group permission): "Publish rules" → /rules/publish
     │                                         "Rules acceptance" → /rules/acceptances
     ▼
 Every other page of that group (member, not accepted current revision)
     └─ GroupRulesPromptBlock (content region, after stock messages) → "Read the rules" → /rules
        (no posting barrier: nothing in topic or comment access reads acceptance)
```

### Recommended Project Structure
```
html/modules/custom/group_agreements/
├── group_agreements.info.yml            # deps: group:group, social:social_group, social:social_group_flexible_group, localnodes_platform:localnodes_platform
├── group_agreements.install             # hook_install: grant group permissions, add path lines to hero blocks, (no update hooks)
├── group_agreements.module              # form_alter + module_implements_alter (join), user and group delete cleanup
├── group_agreements.routing.yml         # rules, publish, acceptances
├── group_agreements.links.task.yml      # "Rules" tab on entity.group.canonical
├── group_agreements.group.permissions.yml  # two organiser permissions
├── group_agreements.services.yml        # repository service, subscriber
├── config/install/block.block.socialblue_group_agreements_prompt.yml
├── src/Entity/{GroupRules,RulesAcceptance}.php (+ storage schema classes with unique keys)
├── src/Access/{RulesAccessControlHandler,AcceptanceAccessControlHandler,GroupRulesScope}.php
├── src/Controller/RulesPageController.php, AcceptanceListController.php
├── src/Form/{AcceptRulesForm,PublishRulesForm}.php
├── src/Plugin/Block/GroupRulesPromptBlock.php
├── src/EventSubscriber/HiddenGroupNotFoundSubscriber.php
├── src/Service/RulesRepository.php      # current(group), acceptedBy(group, uid), accept(...)
└── tests/src/{Kernel,Functional}/...
```

### Pattern 1: plain content entities with a group id
**What:** `group_agreements_rules` (one row per published revision) and `group_agreements_acceptance`. Model on `localnodes_import_run`: base fields only, no bundles, `gid` entity reference, owner key. `[FROM READING: html/modules/custom/localnodes_import/src/Entity/ImportRun.php lines 1-70]`

Rules fields: `gid` (required), `name` (string 255, required), `body` (string_long, plain text), `agreement_note` (string 255, required), `change_summary` (open question, see below), `uid` (publisher, owner key), `created` (publish time). Acceptance fields: `gid`, `uid` (member, owner key), `rules` (entity reference, required), `created` (accepted time).

**Keys:** the database must refuse a duplicate name in a group and a repeated acceptance. Core's storage schema supports `'unique keys'` in `getEntitySchema()` (core's `SqlContentEntityStorageSchema` handles the `unique keys` array, lines 1069 and 1117). `[FROM READING: html/core/lib/Drupal/Core/Entity/Sql/SqlContentEntityStorageSchema.php:1069,1117]` `localnodes_import` adds an index the same way, with `$schema[$base_table]['indexes'] += [...]` and the column named `gid`. `[FROM READING: html/modules/custom/localnodes_import/src/Entity/ImportItemStorageSchema.php lines 24-35]` Use `$schema[$base_table]['unique keys']['group_agreements_rules__gid_name'] = ['gid', 'name']` and `['rules', 'uid']` for acceptances. MariaDB's default collation compares names case-insensitively, so "Shared care" and "shared care" collide: say so in the form's error. Catch the integrity exception in the form and in the repository (an acceptance repeat becomes a no-op, a duplicate name becomes a form error).

**Current revision:** the group's rules with the highest id (no flag column, no race on a "current" boolean).

**Immutability:** no edit route or form; `preSave()` throws a `\LogicException` when an existing row's `gid`, `name`, `body`, `agreement_note` or `change_summary` differs from `$this->original`. Access handler refuses `update` and `delete` for everyone except the cleanup below.

**Cleanup:** delete a group's rows in `hook_group_delete`; delete a member's acceptances in `hook_user_delete` (this matches the site-terms record, which core removes with the account; `[FROM READING: TermsConsent.php docblock lines 38-40]`). Leaving a group keeps the acceptances (history); the organiser list shows only current members (open question 3).

### Pattern 2: access by group view plus explicit membership, no new site permission
- **Read rules:** `$group->access('view', $account, TRUE)`. Open Social decides visibility in `social_group_flexible_group_group_access`: for `public` and `community` it forbids unless the viewer holds "view public/community flexible_group group", and for `members` it forbids unless the viewer `hasMember` and holds "view members flexible_group group". `[FROM READING: html/profiles/contrib/social/modules/social_features/social_group/modules/social_group_flexible_group/social_group_flexible_group.module:302-340]` That is "follows the group's own visibility" in one call.
- **Members-only extra guard (D-06):** call `MembersOnlyScope::groupIsMembersOnly($group)`, then require `$group->getMember($account)`. Do **not** call `MembersOnlyScope::isMembersOnly()` on our entities: it returns FALSE for every entity that is not a comment, post or node (the `else { return FALSE; }` branch). `[VERIFIED: html/modules/custom/localnodes_platform/src/Access/MembersOnlyScope.php:47-49, quoted next; lines 34-36 also return FALSE for any non-fieldable entity]`

```php
    else {
      return FALSE;
    }
```
  `groupIsMembersOnly()` is unchanged on `origin/build-site-manager-jobs` (that branch adds `sqlCondition()` and `sqlInside()`, and changes one `hasDefinition('group')` to `hasDefinition('group_content')` in `groupsOf()`). `[FROM READING: git diff ccedb576929 origin/build-site-manager-jobs -- .../MembersOnlyScope.php]` So the call is stable either way. Keep the call in one helper (`GroupRulesScope`), so a later published module can swap it for an interface in one file. `group_agreements` depends on `localnodes_platform` for now (pre-launch, repository only); say so in the info file and in the plan.
- **Accept:** allowed when the viewer is a member of the group (membership, not a permission). Always take the member from the current account, never from the request.
- **Publish and read the list:** two group permissions in `group_agreements.group.permissions.yml` (the file pattern is `localnodes_import.group.permissions.yml`, `[FROM READING]`), granted in `hook_install` to `flexible_group-group_manager` only, with the same idempotent shape as `_localnodes_import_grant_group_permission()`:

```php
function _localnodes_import_grant_group_permission(): void {
  $role = GroupRole::load('flexible_group-group_manager');
  if ($role !== NULL && !$role->hasPermission('import content into group')) {
    $role->grantPermission('import content into group')->save();
  }
}
```
  `[VERIFIED: html/modules/custom/localnodes_import/localnodes_import.install:57-62]`
- **Group permissions are per group type, and `flexible_group` is the only type on the site** (STOCK-CHECK row 21: "`flexible_group` is the only group type on the site"), so there is no outsider group permission to design for reading: reading rides on group view access.
- **Why not rely on Group's admin bypass:** a group role with `admin: true` passes every `hasPermission()`. Stock ships the site-manager and administrator group roles as `admin: true` (`flexible_group-sm-insider`, `flexible_group-ba5854c29`, `flexible_group-a416e6833`, `flexible_group-admin-insider`, content-manager equivalents). `[FROM READING: group.role.*.yml, `admin: true` lines]` `_localnodes_platform_protect_private_groups()` then sets `admin` FALSE and empties `permissions` for every group role tied to `sitemanager`, `contentmanager` or `administrator`. `[FROM READING: html/modules/custom/localnodes_platform/localnodes_platform.install:117-141]` So every Kernel test of access must run that step in `setUp()` (as `SiteRolesOutsideMembersOnlyGroupTest` does, `[FROM READING: lines 40-55]`), and the non-member case must be refused by our own check even when the step has not run (run the non-member test both before and after).
- **No uid 1 special case beyond what `private_house_access` does:** that function lets account 1 and holders of a user role flagged `admin` through. `[FROM READING: localnodes_platform.module:294-312]` Follow the same two exceptions for our entities, and add none for site managers or administrators (D-06).

### Pattern 3: the Rules tab, the group frame, and "not found"
- **Tab:** `group_agreements.links.task.yml` with `base_route: entity.group.canonical`, as `localnodes_import` and `group_treasury` do. `[FROM READING: localnodes_import.links.task.yml; group_treasury.links.task.yml]` Weight: Topics is 50, Members 60, Import 55. The drawing shows Rules right after Topics, so use 52 and check the walk's "tab in view" look test; Import's comment says 55 stays visible from 900 px.
- **Group frame:** stock shows the group header and statistic card only on paths each block lists. `socialblue_groupheroblock` has `request_path` visibility with a fixed list. `[FROM READING: social_group/config/optional/block.block.socialblue_groupheroblock.yml]` Two precedents add a path in `hook_install` (events calendar and quick polls: load the block, append the path to `visibility.request_path.pages`, skip if present) and one at read time (`localnodes_consensus` `GroupPageBlocksOverride`). `[FROM READING: localnodes_events_calendar.install:20-50; localnodes_quick_poll.install; GroupPageBlocksOverride.php]` Use `hook_install` (repo rule: install-time config that YAML cannot express). Paths: `/group/*/rules` and `/group/*/rules/*`, on `socialblue_groupheroblock` and `socialblue_group_statistic_block`.
- **"Not found" (D-07, drawing frame 8):** stock answers a group the viewer may not see with a 403; `r4032login` is a required dependency of `social_core` (`social_core.info.yml:25`) and turns a signed-out 403 into a login redirect (`R4032LoginSubscriber::on403`, default priority 0 from `HttpExceptionSubscriberBase::getPriority()`). `[FROM READING]` Open Social's own `RedirectSubscriber::onKernelException` runs at priority 100 and explicitly returns early when the viewer cannot view the group, so it will not turn our 403 into a 404. `[FROM READING: social_group_flexible_group/src/EventSubscriber/RedirectSubscriber.php lines 60-62, 130-150]` No stock code throws a 404 for this. So add `HiddenGroupNotFoundSubscriber` on `KernelEvents::EXCEPTION` at priority above 0 (use 100): if the exception is `AccessDeniedHttpException`, the route name starts with `group_agreements.`, the route has a `group` parameter, and `!$group->access('view', $currentUser)`, then `$event->setThrowable(new NotFoundHttpException())`. The rule in one line: **cannot view the group gives 404; can view the group but lacks the right gives 403** (frame 7: a member opening the organiser list gets "Access Denied"). A running-site check of the real answers is in the walk list below because the stock answer for the group's own canonical page was not observed.

### Pattern 4: the accept form (adapted from `TermsConsent`)
Reuse: required checkbox, unticked at start, title plain text so Inline Form Errors builds a link-free summary; the words "group rules" become a link at render time through a `#pre_render` that is listed in `trustedCallbacks()`; the error message gets an id and the checkbox `aria-describedby` points at it; a final validator names an unticked box. `[FROM READING: TermsConsent.php lines 41-94]` Do not extend `TermsConsent`: it hard-codes the `localnodes_platform.terms` route and the register form. Copy the shape into `AcceptRulesForm`.

Words, from the drawing: label "I agree to the group rules", helper "You're agreeing to {name}.", button "Accept rules", error "Agree to the group rules to save your acceptance.", success "You accepted {name}." (temporary status message), panel "Your acceptance".

Validation and submit rules, from `TermsAgreementRecordTest`'s principles (no record without a saved account and a tick; a failed submit records nothing; nobody accepts for another person): `[FROM READING: TermsAgreementRecordTest.php docblock lines 14-24 and the drawing's notes]`
- unticked: no row, error beside the box, same page;
- the member comes from `\Drupal::currentUser()`, never from a form value;
- the posted revision id must still be the group's current one, else an error ("The rules changed while you were reading. Please read the new rules.") and no row (stale form after a new publish);
- a repeat of the same member and revision adds no second row and shows the saved state;
- time shown in the viewer's zone through `date.formatter` (no hand-made UTC), as `SiteTermsController::formatVersionDate` pins UTC for a document date, which is a different job. `[FROM READING: SiteTermsController.php:84-93]`

### Pattern 5: the changed-rules prompt is a block, not a messenger message
`GroupRulesPromptBlock` placed in the `content` region of `socialblue` at weight -16, right after the stock messages block (`socialblue_messages`: region `content`, weight -17). `[FROM READING: social_core/config/optional/block.block.socialblue_messages.yml lines 10-11]` Config lives in `config/install/block.block.socialblue_group_agreements_prompt.yml`; the shape is the same as `block.block.socialblue_aideepchatchatbot.yml` (theme dependency on `socialblue`, `plugin`, `settings`, `visibility`). `[FROM READING]`

Why a block: a `messenger()->addStatus()` call is stored in the session and shown on the next page that renders the messages block, which can be a different page or an AJAX response, so the prompt could show outside its group; a block is evaluated on each render and carries cache metadata. The block resolves the group with `social_group.current_group_provider` (`_social_group_get_current_group()`, `social_group.module:1575-1581`, `[FROM READING]`), so it also works on a topic or event inside the group. It returns an empty build unless: the viewer is a member, the group has a current revision, and the viewer has no acceptance of that revision. Render with the stock `status_messages` theme (`#theme => 'status_messages'`, `#message_list`) so the markup is the stock message look; the "Read the rules" control is a link styled as the stock button. Cache: contexts `user` and `route`; tags: the group's, the rules list tag, the acceptance list tag. Hide it on the rules routes (the page shows its own message, frames 1 and 5). No access check reads acceptance, so posting and replying stay available (D-03 choice (a)); a Functional test asserts the "Create topic" route still opens for a member with an outstanding prompt.

### Pattern 6: the join redirect without a patch
- The Join button links straight to `entity.group.join` with no `?destination=` (`SocialGroupDirectJoin::actions`, lines 62-65). `[FROM READING: .../Plugin/Join/SocialGroupDirectJoin.php]`
- `entity.group.join` needs `_group_permission: 'join group'` and `_group_member: 'FALSE'` (`group.routing.yml` lines 12-19), and the verified outsider role holds `join group`: `[VERIFIED: group.role.flexible_group-verified.yml lines 8-15]` ``scope: outsider``, ``global_role: verified``, ``- 'join group'``. So a member who has not yet confirmed their email (no Verified role) cannot join (STOCK-CHECK row 23); the JOIN-02 check member must hold `verified`.
- Open Social adds `_social_group_action_form_submit` to the join form's submit button in `social_group_form_alter` (line 844) and that handler sets the redirect:

```php
      // Set redirect to group home page for people joining the group.
      $form_state->setRedirect(
        'entity.group.canonical',
        ['group' => $group->id(), []]
      );
```
  `[VERIFIED: html/profiles/contrib/social/modules/social_features/social_group/social_group.module:1157-1161]` for the form id `'group_content_' . $group->bundle() . '-group_membership_group-join_form'` `[VERIFIED: social_group.module:1154]`.
- `social_group`'s module weight is 2 (`module_set_weight('social_group', 2)`, `social_group.install:121`), so a plain `hook_form_alter` of ours at weight 0 would run first and Open Social's redirect would win. Two safe ways, both with precedent: (a) add our handler from an `#after_build` callback, as `TermsConsent::afterBuild` does so its validator is "the form's last"; (b) `hook_module_implements_alter` moving ours last, as `localnodes_platform_module_implements_alter` does for `form_alter`. `[FROM READING: html/modules/custom/localnodes_platform/localnodes_platform.module:1100-1107]` Prefer (a): it does not depend on module order at all. Core 10.6.21 in this repo has no `Hook` attribute folder, so use procedural hooks. `[FROM READING: ls html/core/lib/Drupal/Core/Hook returned nothing]`
- The handler: read `$form_state->getCompleteForm()['#form_id']` for the join form id, load the group the same way, ask the repository for the current revision; if there is one, `$form_state->setRedirect('group_agreements.rules', ['group' => $gid])` and add the status message "You've joined {group}. Please read and accept the group rules."; if none, do nothing (stock redirect stands, D-09).
- **What does not pass this form** (so the redirect is a convenience, and the D-08 prompt is the guarantee): `FirstLanding::join()` (adds the member in code and lands on the group with `?tour=1`, `[FROM READING: src/FirstLanding.php:94-156, 182-205]`); an organiser adding people (the same Open Social handler, for the `..._add_form`, redirects to the members page); an approved join request; and an invitation accept (`ginvite.invitation.accept` uses the same form id, `[FROM READING: social_group.module lines 814-824]`, so it gets the same redirect, which is right). `social_group_quickjoin` has its own route and redirect and is not named in our recipes, docker or custom code, so it is off on our sites. `[FROM READING: grep over recipes, docker, html/modules/custom returned nothing]`
- **First-landing gap:** on a site that records a template ("everyone" group), the first sign-in joins the community group in code and lands on its page, not on its rules. With the prompt block this member still sees "Please read and accept" on that page. If the planner wants the landing to go to the rules page, `FirstLanding::landOnce()` is the one place (it returns the group URL with `?tour=1`); that is a change to `localnodes_platform` and is listed in open question 6, not assumed.

### Pattern 7: welcome link after accepting
The accepted panel offers "Open welcome discussion". The welcome topic's only stored pointer is the key `pending:{gid}:welcome` holding the node uuid in keyvalue `localnodes_group_seeds`; it is written in `seed()` and nothing in the module deletes it. `[FROM READING: WelcomeSeed.php lines 202-228; module has no delete hook]` Add a small public method on the seed service, `welcomeFor(GroupInterface): ?NodeInterface` (load by uuid, check it is still in the group), and have `group_agreements` call it only through `\Drupal::hasService('localnodes_group_seeds.welcome')` and only show the card when the node loads and `$node->access('view', $account)`. This keeps the dependency optional in the info file. The drawing's welcome title is "Welcome to {group}"; the seed's real title is `Say Hello`. `[FROM READING: WelcomeSeed.php:161]` Show the real title; list the difference with the screenshots.

### Anti-Patterns to Avoid
- **Group relationship for acceptances:** puts personal records into Group's lists and cache tags.
- **A site permission** (`administer ...`): forces a decision in `AdministratorPermissions` and risks a staff path; there is no need.
- **`$group->hasPermission()` alone for the non-member case:** an `admin: true` group role would pass it.
- **`MembersOnlyScope::isMembersOnly($ourEntity)`:** fails open (see above).
- **A posting barrier in comment or node access:** the owner chose carry-on (D-03).
- **`hook_update_N`, `drush config:set`, anything in `config/sync`:** forbidden by CLAUDE.md.
- **Messenger for the prompt:** session leakage across pages.
- **Ruling, phase or plan ids in added lines:** the word scan fails them (Phase 60's scan covers person names, `D`/`F`/`W`/`G`/`H`/`U`/`S`/`A` ids, phase and plan numbers). `TermsConsent.php` itself carries "23-26" style ids; do not copy that habit.

## Don't Hand-Roll

| Problem | Don't Build | Use Instead | Why |
|---------|-------------|-------------|-----|
| One acceptance per revision and member | A check-then-insert in PHP | Unique key in the entity's storage schema plus a caught integrity exception | Two tabs or two requests can both pass a PHP check. |
| Time in the viewer's zone | Manual UTC conversion | `date.formatter` | Handles the user's own zone and daylight time. |
| Tab on the group page | Custom menu code | `links.task.yml` with `base_route: entity.group.canonical` | Stock tab bar and its "More" overflow. |
| The prompt's look | CSS | Stock `status_messages` theme | R4-1128: no custom look. |
| Rules text safety | Custom sanitising | Store plain text and render it through the core `plain_text` text format (`#type` `processed_text`) | No HTML ever stored or printed; no XSS surface. |
| Group-scoped "may this person" | Role-name string checks | `GroupAccessResult::allowedIfHasGroupPermission` with the two group permissions | `ImportLogAccessControlHandler` does the same. `[FROM READING: localnodes_import/src/Access/ImportLogAccessControlHandler.php lines 38-42]` Do not copy its `administer group` shortcut (that permission is withheld from site roles, but a handler of ours should not have a staff path at all). |
| 404 for a hidden group | A custom 404 page | `NotFoundHttpException` from the subscriber | Core renders its own "Page Not Found". |

**Key insight:** every part of this module is either a Form API form, a plain entity or a stock extension point. Custom behaviour is limited to the access rule and the immutability rule, and both need tests that fail when the rule is removed.

## How our code already does consent and scoping (item 3)

| Piece | Reusable for group rules? |
|-------|---------------------------|
| `TermsConsent::preRender` (link inside the label at render time, error id, `aria-describedby`), `afterBuild` (last validator), `validateConsent` | **Pattern: yes. Class: no** (hard-wired to `/terms` and the register form). |
| `TermsConsent::recordAgreement` (`user.data`, one version, one time) | **No.** One site-terms version per user cannot keep history per revision and group. |
| `SiteTermsController::TERMS_CHANGED` and `formatVersionDate` (UTC date of a document) | **No.** Our revision has a name and a real publish time shown in the viewer's zone. |
| `TermsAgreementRecordTest` (nothing recorded without a saved account and a tick; failed register records nothing; a manager cannot accept for another person) | **Principles: yes.** Mirror them as Kernel tests of the form object, using `FormState` and `getFormObject`. `[FROM READING: lines 60-80]` |
| `MembersOnlyScope::groupIsMembersOnly` | **Yes**, then `getMember()`. `isMembersOnly` is for nodes, posts and comments only. |

## Welcome seed retry (item 4, D-17)

**Today:** `localnodes_group_seeds_group_insert()` calls `seedGroup()` once at group insert; `seedGroup()` skips a seed whose `done:{gid}:{seed}` key exists, writes `done` only after a seed returns, and on failure logs one fixed line and writes nothing. `[FROM READING: localnodes_group_seeds.module; GroupSeeder.php]` `WelcomeSeed::seed()` already survives a half-finished try: it stores the new node's uuid under `pending:{gid}:welcome` before saving, finds that node again on the next try and adds the missing relationship only if absent. `[FROM READING: WelcomeSeed.php:195-234]` So the seed itself never duplicates; only the trigger is missing.

**Smallest retry that never duplicates and records once:**
1. In the `catch`, write a failure marker `failed:{gid}:{seed}` holding the count of tries so far (first failure = 1). Do not log differently: keep the one fixed line.
2. Add `localnodes_group_seeds_group_update(GroupInterface $group)` calling a new `GroupSeeder::retryGroup($group)`. It loops the seeds and, for each seed that has a `failed:` marker, no `done:` key, and a try count under 3, calls the same code path as `seedGroup()`. On success it writes `done:` (once, as today) and deletes the marker. On failure it logs the fixed line and writes count + 1. At 3 it stops and logs nothing more.
3. Do **not** simply call `seedGroup()` from `hook_group_update`. That would seed every group that has no `done:` key: groups made before the module was on, and groups whose welcome was deleted before the record existed. Only a group that failed gets a retry. (Existing test `testDeletedWelcomeIsNotMadeAgain` at line 242 relies on the `done:` key, and `testSeedingAgainAndResavingAddNothing` at line 212 re-saves a seeded group and expects one topic.)
4. Guard against doing the retry in the same request as the failure (a second save inside the insert's own request would log twice and break `testFailureLeavesTheGroupSavedLogsOnceAndCanBeRetried`, which expects exactly one log line, `[FROM READING: WelcomeSeedTest.php:350-367]`): keep a per-request static set of group ids that already failed in this request and skip them in `retryGroup()`.
5. Recursion: the seed adds a relationship to the group and may save related entities; the static in-progress set also prevents `hook_group_update` re-entering the seeder for the same group.

**Tests to add** (in `WelcomeSeedTest`, same base class): the failure leaves a marker; saving the group again after the topic types are back adds exactly one welcome and records `done` once and clears the marker; a second save adds nothing; three failed tries stop further tries (count the log lines); a group that was never attempted gets no welcome from a save (set up by deleting its `done` key and marker, or by creating it before the seed service has run); the existing tests at lines 212, 242, 350 and 378 still pass unchanged. `testSeederRunsEachSeedOncePerGroupAndRetriesFailure` (line 378) calls `seedGroup()` twice and expects the failing seed to run twice: keep `seedGroup()`'s behaviour for a direct call and put the cap only on `retryGroup()`.

## JOIN-01 and D-16 (item 5)

**Where the funds-on panel lives (all FROM READING):**
- `html/modules/custom/localnodes_platform/modules/localnodes_web3/src/SignIn.php`: constants `FORM_IDS` (line 64), `LOGIN_FORM_IDS` (76), `MANAGER_QUERY = 'manager'` (81); `available()` (69, true only when `siwe_login_waap` is on); `hidePasswordForMembers()` (100); `managerLink()` (114, "Manager sign-in"); `formElement()` (132); `signInWords()` (197); `emailLink()` (213, "Email me a sign-in link"); `heroLinks()` (279, welcome block); `walletChoice()` (322, "Use a browser wallet").
- `localnodes_web3.module`: `localnodes_web3_form_alter()` at line 167 puts `ln_signin` first, hides the password fields unless `?manager=1`, and adds the cache context for that query.
- `js/signin.js` and `css/signin.css`: the controls are in the server HTML; the script forwards the click to the top-bar sign-in button and reveals the wallet choice only when `walletReady()` is true (`window.ethers`, `Drupal.behaviors.siweLogin` and a live wallet button). `[FROM READING: signin.js lines 195-245]`
- Contrib side: `html/modules/contrib/siwe_login/modules/siwe_login_waap/src/SiweLoginBlockPreRender.php` (the top-bar "Sign in" and the wallet button, label `Use a browser wallet` at line 69).
- The order in the docblock of `SignIn.php` (lines 14-30): the sign-in button, the person's own browser wallet, then "Email me a sign-in link", then a quiet "Manager sign-in". That matches JOIN-01's words in `REQUIREMENTS.md` line 30.

**A funds-off site** keeps Open Social's own `social_user_login_form`, with title "Log in" and the name and password fields: `SignIn::available()` is FALSE without `siwe_login_waap` and the form alter returns before changing anything (`SignInEntryTest::testNoSignInNoButton` at line 315 is the test name; its assertions were not read). Funds-off sites are made with `WEB3_ENABLED=false` (no `localnodes_web3`).

**Existing tests that prove the panel and wallet proof** (names are from reading the files; none was run):
- Order and labels: `SignInEntryTest` (`html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/`) `testFundsSiteOrderAndManagerLink` (147), `testChoicesInOneCardHelpAtTheFoot` (182), `testPageTitleIsSignIn` (199; asserts the route's `_title` default is `Sign in`), `testManagerLinkShowsPasswordForm` (239), `testPasswordPostIgnoredForMembers` (263), `testPasswordPostSignsInFromManagerView` (272), `testWelcomeBlockFundsOrder` (378), `testWalletChoiceOnTheLoginPage` (426), `testNoSignInNoButton` (315), `testNoWalletChoiceWhenSwitchedOff` (414). Also `SafetyHelpLinksTest` and `WaapWithWeb3Test`.
- Wallet proof before funds or votes: `ProofRoutesTest` (`testEveryRouteIsListed` 181, `testMarksOnTheBuiltRouter` 201, `testNewRouteIsClosed` 217, `testEveryFormIsOnMarkedPage` 235) and `SignatureSessionTest` (`testOtherSignInsAreNotProven` 131, `testSignatureSignInIsProven` 190, `testGuard` 514, `testGuardPageForBrowserFormPosts` 568, `testGuardThroughDispatcher` 640), with the guard in `src/EventSubscriber/SignatureGuard.php` and the session in `src/SignatureSession.php`. The siwe_login_waap fixture test `WaapSignatureFixtureTest` covers the signature fixture.
- Playwright: `tests/a11y/sign-in-entry.spec.ts` pins the order at 1280 and 390 px, skips only when `LN_WEB3_OFF=1`, and never starts a real sign-in; but it shells out to `ddev drush` (its `emailLink()` and `manager()` helpers), and `tests/a11y/playwright.config.ts` defaults to `https://fresh3.ddev.site` and a global setup that seeds personas. `[FROM READING: sign-in-entry.spec.ts lines 28-42; playwright.config.ts lines 28-30]` So it does not run unchanged against a Docker compose walk site.

**D-16, the smoke test:** `tests/a11y/smoke.spec.ts` line 9 reads `{ level: 1, name: /^(Sign in|Log in)$/ }`, so a funds-on site that fell back to "Log in" still passes. Fix: read `process.env.LN_WEB3_OFF === '1'` as `sign-in-entry.spec.ts` does (its `WEB3_OFF` constant), and expect `^Log in$` when off and `^Sign in$` when on. Prove the guard fires (the project rule on guards): run it once against a site in the wrong state (or with the env flag flipped) and keep the failing output in the summary. The smoke test needs a DDEV site and persona seeding, so that proof is a person's run on the lane's DDEV site, not the Docker walk site. `[FROM READING: smoke.spec.ts lines 6-13]`

**What a running-site check needs without a provider sign-in:**
- **Funds-on site:** the walk's local site is already funds-on in practice shape with no outside network (`tests/walk/compose.walk.yaml`: `WEB3_ENABLED: "true"`, `SIWE_CHAIN_ID: "11155111"`, `WAAP_ENVIRONMENT: production`, every service on one internal network). Because nothing can reach the provider's script, read the **server HTML** of `/user/login`, `/` and `/user/register` signed out (for example with `curl` against `127.0.0.1:38080`): the order of the controls, the label words, `Manager sign-in` linking to `/user/login?manager=1`, and no `name`/`pass` fields on the plain login page but present with `?manager=1`. Anything shown only after `walletReady()` (the wallet choice reveals itself in the browser) is recorded as "not rendered without the provider's script", not as a failure. A Playwright read of the rendered page can be run for the same URLs, but the connector will fail to load, and `signin.js` then offers the emailed link in one plain line instead (that is its designed fallback).
- **Funds-off site:** needs an untracked compose overlay with `WEB3_ENABLED: "false"` (the walk's compose forces `true`), as Phase 60's funds-off site did (60-07 plan: overlay file, `walk_export_build`, `walk_tiktoken`, project name, `site.sh`'s compose call). Read `/user/login`: heading "Log in", `name` and `pass` fields present, no `ln-signin` area, no wallet words.
- **No sign-in link or password printed:** make the member with `drush user:create` plus the `verified` role and set a known password, post the login form (or use `drush uli` captured into a variable and never echoed), as `tests/walk/lib.sh` and `existing.sh` do with their `link()` helper. The check must also say which of these were from the rendered page and which from the server HTML.

## JOIN-02 and JOIN-05

JOIN-02 is stock; the proofs are: the join form submit on a funds-off site as a fresh **verified** member (Functional test for the redirect, plus the running-site read), and `FirstLandingTest` (existing, `testMayJoin`-style cases at lines 266 and 579 of `tests/src/Kernel/FirstLandingTest.php`) for the code join path. JOIN-05: Kernel proof that a new member can `view` the welcome node (add to `WelcomeSeedTest`: `addMember`, then `assertTrue($welcome->access('view', $member))`, for open, community and members-only groups), and the Functional test that the accepted panel's link opens it.

## JOIN-06 and old 49 (item 7)

**What `origin/build-site-manager-jobs` adds** (79 commits ahead of the merge base `ccedb576929`; 124 commits of main it lacks; `[FROM READING: git rev-list]`):
- A new submodule `localnodes_platform/modules/localnodes_moderation` (reports tab for organisers, `OpenGroupRemovalCalculator`, `ReportAccess`, `GroupReportsController`, install grants), tests `SiteManagerRemovalTest` (Kernel: `testWhoRemoves`, `testOwnReplyOnSomeoneElsesMembersO...`, `testSitePagesAreTheSiteManagersTo...`, `testASitePageInsideAMembersOnlyGr...`, `testTheSiteManagersList`), `SiteManagerDailyJobsTest` (Functional), organiser and member reports tests.
- `MembersOnlyScope::sqlCondition()` and `sqlInside()` (+109 lines): the same rule as a database condition for lists.
- `AdministratorPermissions` additions (report-reason term permissions, `administer social_content_report settings`, `administer views` under `groups`, three `unflag` entries) and the two lists in `_localnodes_platform_house_role_allowed_permissions()` (`remove items outside members-only groups`, `view/close inappropriate reports`, `delete any ... content`, `edit any page content`).
- `localnodes_platform.info.yml` gains a dependency line for `localnodes_moderation`.
- Walk changes: `tests/walk/existing.sh` (+49), `existing.spec.ts` (+35), `lib.sh` (+34), `local.sh` (+54), `playwright.config.ts`, new `tests/walk/cuts/site-manager-jobs.pages` (which uses `WALK_SEED_AFTER`, `WALK_EXPECT_PERMISSIONS`, `WALK_ADMIN_GAINS`), `jobs.spec.ts`, seeds.
- **Merge conflict warning for this phase:** it changes `AdministratorAllowListInstallTest` (+27 on the branch; this phase adds one module name to the list at lines 158-163), `localnodes_platform.info.yml`, and the walk scripts. Plan the walk additions as separable commits so a merge of old 49 does not cost a rework.
- Because on main `WALK_SEED_AFTER` appears only in the branch's pages file header and nowhere in main's scripts (grep over `tests/walk/*.sh *.ts *.md` found no hit on main), the seeding the Phase 61 walk needs (a published rules revision, an accepted state) is not available through that variable on main: see the walk section.

**What main already has for JOIN-06 (the check if old 49 is killed, D-13)** `[FROM READING]`:
- `MembersOnlyScope` and `MembersOnlyScopeTest` (`testWhichItemsAreMembersOnly`, `testClosedAndSecretGroupsAreMembersOnly`, `testAgreesWithThePrivateGroupRuleAndGrantsNothing`). `[FROM READING: MembersOnlyScopeTest.php:34, 50, 60]`
- `SiteRolesOutsideMembersOnlyGroupTest` (site manager and content manager outside a members-only group cannot read the group, its topic or replies; as members they can; the administrator role still runs the site; the recovery account keeps access; people list group filter; group overview), the `HousePrivate*Test` family (content, account, activity, event, notice, retrieval, departure, late-module), `_localnodes_platform_private_house_access()` in `localnodes_platform.module:294`, and the install step `_localnodes_platform_protect_private_groups()` (`localnodes_platform.install:117`).
- The walk: `tests/walk/walk.spec.ts` `walkClosed()` (lines ~509-540) opens a members-only group's address, about, members and stream pages as the outsider, the site manager and the administrator against the seed's "Walk Closed Circle" (`seed-walk.php`, `field_flexible_group_visibility` = `members`); it fails the run for the outsider and the site manager if a member's name or the group's topic reaches them. `existing.sh` reads back "SITE ROLE IN GROUPS" (site roles are not admin roles and their group roles hold nothing). `[FROM READING: walk README lines "The members-only group", "Site roles inside groups"]`

**How the plan can check JOIN-06 either way:** the same list works with or without old 49. Add two lines to `walkClosed()`'s page list (`/group/{closed}/rules` and `/group/{closed}/rules/acceptances`) so the outsider and site manager are also refused our pages. The existing-site pages file has no placeholder for a members-only group (it has `{group}`, `{approval_group}`, `{round}`, `{event}`, `{member_uid}`, `existing.spec.ts` lines 88-96), so either extend `existing.spec.ts` with a `{members_only_group}` placeholder (precedent: `{approval_group}`), or do the check in `walk.spec.ts`'s closed-group walk. With old 49 landed, also run its own `tests/walk/cuts/site-manager-jobs.pages` leg and Kernel tests unchanged.

## D-18: `origin/22.1-20-first-minutes` (item 6)

The branch is 8 documentation commits (a plan, two review files, a resume note), no code. `[FROM READING: git log, git diff --stat]` Its plan (`22.1-20-PLAN.md`) is about the first minutes after a provider sign-in: a "What should we call you?" name step, a landing gate, a username made from the name, a "New member" display fallback, and a two-part tour. Entry steps that fit this phase:

| Branch step | Fits? | How |
|-------------|-------|-----|
| T1 landing gate: one hook asked first in `InviteLanding::afterSignIn`/`walletRedirect`/`target()`, plus `afterGate()` that finishes the landing | **Idea only** | The one place that decides where a person lands after sign-in is `InviteLanding::target()` and `FirstLanding::landOnce()`. If the planner wants a first-sign-in member of a template site to land on the rules page, that is where (open question 6). Do not build the gate hook now; there is no second user of it. |
| T5 first landing: `landOnce` keeps the community-group branch; no group gets home with a tour | **Idea only** | Confirms that the landing is spent once and goes to the group page with `?tour=1`; the prompt block is what guarantees the rules prompt. |
| T6 tour on any group the member belongs to, "Take the tour" button, member-only tips | **No** | A tour, not an entry step into rules or the welcome. |
| T2 name step, T3 username from the name, T4 "New member" fallback | **No** (Deferred) | WaaP name handling; beyond the boundary. |
| First group tip: "Read the stream, or use the post box to say hello" | **Overlaps the welcome** | No code to take; keep the welcome seed's own body. |

**Deferred from this branch (for CONTEXT's Deferred block):** the name step and username maker, the display-name fallback, the site-steps tour, the tour on every group, the landing-gate hook, the Site guide link.

## Stock check rows (item 8)

`[FROM READING: .planning/research/REQUIREMENTS-PASS-1128/STOCK-CHECK.md lines 66-67, 83, 85]`
- **Row 12** (NEON:13, legal / entity_legal per-group consent): **not there** in stock (neither module is in the code); per-group consent is not a running-site question. Stock's nearest is `social_gdpr` (off by default) with `data_policy`, a site-wide consent; not switched on in that check. This is why JOIN-03 uses `group_agreements`.
- **Row 21** (flexible group, open join): **stock does it**. `flexible_group` is the only group type; the create form offers Group visibility Public, Community, Group members only (secret); content visibility Public, Community, Group members; join methods Open to join, Request to join, Invite only.
- **Row 23** (registration): **stock does it**: `register: visitors`, `verify_mail: true`; a new account does not hold the role Verified until the email is confirmed, and the rights to create topics, events and groups, to message and to report sit on that role. Consequence for JOIN-02: the member used for the check must hold `verified`, because `join group` sits on the verified outsider role. Also note the quick-join and stock "send a welcome message to new members" (`social_group_welcome_message`) are off here; the latter sends a private message and private messages stay off.

## AdministratorPermissions (item 9)

`AdministratorPermissions` is a fixed allow list of **site (user) permissions** for the administrator role: `ALLOWED` plus the site manager's list, `WITHHELD` with a reason from `REASONS`; a permission on neither list is "unclassified" and the install test fails. `[FROM READING: AdministratorPermissions.php lines 1-95, 386-529]` Group permissions live in `*.group.permissions.yml` and on group roles, not in `user.permissions`, so they are not classified here.

`AdministratorAllowListInstallTest` builds a fresh install, installs the meetup recipe's modules with the normal installer and asserts `assertEveryPermissionClassified('meetup on')` (`unclassified($existing)` must be `[]`, the role holds exactly `grantable($existing)`):

```php
    $this->container->get('module_installer')->install([
      'social_event_an_enroll',
      'social_event_max_enroll',
      'social_content_report',
      'localnodes_group_seeds',
    ]);
    $this->rebuildAll();
    $this->assertEveryPermissionClassified('meetup on');
```
`[VERIFIED: AdministratorAllowListInstallTest.php:158-165]`

**Recommendation: define no site permission in `group_agreements`.** Then: (1) add `'group_agreements'` to that install list (and to `MeetupRecipeSiteTest`'s module list, which names `localnodes_group_seeds` at line 128, `[FROM READING]`); (2) the existing assertion proves nothing was left unclassified; (3) add one explicit assertion that `user.permissions` gains no name containing `group_agreements` and that no group-agreements entity type declares an `admin_permission` (the sibling `localnodes_import_run` declares `admin_permission = "administer group"`, which is already withheld as `'administer group' => 'groups'`; copying it would be safe but is unnecessary). If a later reader needs a site permission, it goes into `WITHHELD` with reason `'groups'` ("Group content is for the group's members.").

## Wiring (what else names the module)

- `recipes/localnodes_meetup/recipe.yml` `install:` list (lines 6-10): add `group_agreements`. The entrypoint applies `localnodes_meetup` on every fresh install (`docker/entrypoint.sh:406`), reads the `install:` list through `RECIPE_LIST_PHP`, validates it against `^[a-z0-9_ ]*$`, enables each module with the normal installer, and reads each one back before running the recipe (lines 105-140). `[FROM READING]` A redeploy does not apply a recipe, so an existing site does not get the module (CLAUDE.md and CONTEXT code context).
- Tests that name the recipe's modules: `AdministratorAllowListInstallTest`, `MeetupRecipeSiteTest`. `RecipeFilesTest` checks the shape of recipe files and money modules only (`MONEY_MODULES`, `PRACTICE_RECIPE`); the new module is not a money module. `[FROM READING: RecipeFilesTest.php lines 32-52]`
- `hook_install` order on a fresh site: `localnodes_platform` installs first (so the hero blocks, flexible group roles and the protect step already exist), then the recipe's modules, then the recipe's config actions.
- Not a `hook_update_N`, not `config/sync`, not the entrypoint (CLAUDE.md).

## Common Pitfalls

### Pitfall 1: Fail-open scope check
**What goes wrong:** `MembersOnlyScope::isMembersOnly($rules)` returns FALSE, so a members-only group's rules look public.
**How to avoid:** call `groupIsMembersOnly($group)` with the group object; the Kernel test uses a members-only group and expects refusal for a signed-in outsider, a site manager and a contentmanager (before and after the protect step).
**Warning signs:** a test that only uses an open group.

### Pitfall 2: `admin: true` group roles pass `hasPermission`
**What goes wrong:** a site manager outside the group passes `hasPermission('publish ...')` on a fresh Kernel base that has not run `_localnodes_platform_protect_private_groups()`.
**How to avoid:** the explicit membership requirement in the handler for every operation except "read an open group's rules"; run the protect step in the Kernel `setUp()` for member-level cases.

### Pitfall 3: Open Social's redirect wins
**What goes wrong:** our join redirect never fires because `social_group` runs after our `form_alter`.
**How to avoid:** `#after_build` (or `hook_module_implements_alter`). The Functional test must submit the real join form and read the final URL.

### Pitfall 4: 403 for a hidden group, or a login redirect for a signed-out visitor
**What goes wrong:** the exception subscriber loses to `r4032login`, or it is too wide and turns real 403s into 404s.
**How to avoid:** priority 100, only our route names, only when `!$group->access('view')`; Functional tests for four viewers (signed-out visitor, signed-in outsider, member without the right, organiser) on a members-only group and an open group.

### Pitfall 5: A stale form accepts old rules
**What goes wrong:** an organiser publishes while a member has the old form open; the tick records the old revision as the member's acceptance of the "current" rules.
**How to avoid:** the revision id is a hidden form value checked against the current revision at validate time; a Kernel/Functional test publishes between building and submitting the form.

### Pitfall 6: Cached prompt shown to the wrong person
**What goes wrong:** the block is cached once for all members.
**How to avoid:** contexts `user` and `route`, tags from the rules and acceptance lists; a Functional test with Dynamic Page Cache warm: two members of the same group with different acceptance state, then accept and reload.

### Pitfall 7: Fresh walk never reads the pages file
Phase 60 recorded that `local.sh` does not read a pages file, so the cut's pages were also walked as a fresh-kind `existing.sh` leg. `[FROM READING: STATE.md decision "Plan 06"]`. Plan both legs from the start.

### Pitfall 8: A moved site never has the module
`existing.sh <before> <cut>` starts a site from the code before and moves it; no recipe runs, so `group_agreements` stays off and its routes answer 404; the leg fails on a 404 for any listed page. `[FROM READING: existing.spec.ts line 734]` Use `expect fresh open` lines (the README defines `fresh`/`moved` prefixes) and `WALK_ENABLE_AFTER=group_agreements` with `WALK_PAGES_AFTER_ENABLE=tests/walk/cuts/<name>-after-module.pages`, recorded only (`existing.sh` lines 304-340; precedent `cuts/1126e-after-module.pages`). Read the module's state back after the enable: CLAUDE.md says `drush en` printed "has been installed" for modules it did not install. The read-back is part of the leg.

### Pitfall 9: The walk is read-only (GET only) and every pages-file walker is signed in
The README says the walk "stops every request a page makes that isn't a GET" and lists only signed-in walkers (`member`, `organizer`, `approval-*`, `admin-*`, `sitemanager`, `first-account`). `[FROM READING: README; existing.spec.ts lines 49-58]` So accepted, unaccepted and changed-rules **states must be seeded** before the pages are opened (no `WALK_SEED_AFTER` on main), the accept submit, the join redirect and the signed-out hidden-group 404 belong in Functional tests (the walk's own signed-out step opens only the front page, `walk.spec.ts:557-570`), and the signed-out check on the running site is a `curl`.

### Pitfall 10: Words and ids in added lines
The word scan runs `git diff <base>..HEAD -- recipes docker html/modules/custom tests scripts | grep '^+'` for person names and ruling, register, phase, plan and decision ids (60-08 plan, step 1). Keep comments in plain words.

## Code Examples

Design skeletons. Everything named here is a proposal of this research, not an existing value, except where a `[VERIFIED]` quote is given above.

### Storage schema with unique keys
```php
// Design. Pattern: ImportItemStorageSchema (indexes) extended with unique keys.
protected function getEntitySchema(ContentEntityTypeInterface $entity_type, $reset = FALSE) {
  $schema = parent::getEntitySchema($entity_type, $reset);
  $table = $this->storage->getBaseTable();
  if ($table && isset($schema[$table])) {
    $schema[$table]['unique keys']['group_agreements_rules__gid_name'] = ['gid', 'name'];
  }
  return $schema;
}
```

### The join redirect, last in order
```php
// Design. Pattern: TermsConsent::afterBuild adds its validator last.
function group_agreements_form_alter(array &$form, FormStateInterface $form_state, string $form_id): void {
  if (str_ends_with($form_id, '-group_membership_group-join_form')) {
    $form['#after_build'][] = ['\Drupal\group_agreements\JoinRedirect', 'afterBuild'];
  }
}
// JoinRedirect::afterBuild(): append [self::class, 'redirect'] to
// $form['actions']['submit']['#submit']; redirect() runs after
// _social_group_action_form_submit and only calls setRedirect() when the
// group has a current rules revision.
```

### Group permission grant (organisers only)
```php
// Design. Same shape as the import module's install step quoted above.
function group_agreements_install(bool $is_syncing): void {
  if ($is_syncing) {
    return;
  }
  $role = GroupRole::load('flexible_group-group_manager');
  foreach (['publish group rules', 'view group rules acceptances'] as $permission) {
    if ($role !== NULL && !$role->hasPermission($permission)) {
      $role->grantPermission($permission);
    }
  }
  $role?->save();
}
```

## State of the Art

| Old approach | Current approach | When changed | Impact |
|--------------|------------------|--------------|--------|
| Group relationship entity id `group_content` | Group 3.x renames it `group_relationship` | Group 2.3.2 still ships id `group_content` with a `@todo Rename machine name group_relationship` `[FROM READING: GroupRelationship.php lines 15-23]` | Our code and `MembersOnlyScope` use `group_content`; do not write `group_relationship`. Plain entities avoid the rename entirely. |
| Drupal `Hook` attribute and `Order` | Procedural hooks plus `hook_module_implements_alter` | Core here is 10.6.21 with no `Hook` folder `[FROM READING]` | Use procedural hooks. |

**Deprecated/outdated:** none relied on.

## Assumptions Log

| # | Claim | Section | Risk if Wrong |
|---|-------|---------|---------------|
| A1 | Hylo presents group agreements at joining and again to members who have not agreed to a new one | Prior art | Low: only an idea is adapted, no label. |
| A2 | Loomio, Open Collective, Decidim and Karrot have no per-group acceptance record worth reusing | Prior art | Low: they are skipped either way. |
| A3 | Stock answers a group the viewer cannot see with 403 (and r4032login makes a signed-out visitor go to login), so the "not found" rule needs our subscriber | Pattern 3 | Medium: if stock already answers 404 on the group's own pages, the subscriber still covers our routes; the walk's signed-out `curl` settles it. |
| A4 | `#theme => 'status_messages'` renders the stock message look inside a block in socialblue | Pattern 5 | Medium: if the markup differs, the closest stock part is used and a picture pair goes on the look list (D-03). |
| A5 | Core `plain_text` format exists on every site and renders line breaks and links safely | Don't hand-roll | Low: verify in a Kernel test of the rules page. |
| A6 | The retry cap of three tries is acceptable | Welcome seed retry | Low: a number the planner may change. |
| A7 | Weight 52 puts the Rules tab right after Topics and keeps it in view | Pattern 3 | Low: the walk's tab-in-view check settles it. |
| A8 | `FirstLanding` is active on a meetup site only when a template is recorded | Pattern 6 | Medium: decides whether open question 6 matters. |

## Open Questions (RESOLVED)

All ten are answered by the journey lead in 61-CONTEXT.md:
- Q1 by D-19.
- Q2 and Q3 by D-23.
- Q4, Q5 and Q7 by D-24.
- Q6 by D-21.
- Q8 by D-20 and D-20a.
- Q9 by D-22 and D-22a.
- Q10 is decided by D-24 (stock's own join message is left as it is) and listed for the owner's look in 61-09.

**Superseded:** every line in this file that allows account 1 or an admin user role through on a members-only group's rules is overridden by D-20a (no exception).

1. **Is "What changed" a stored field?**
   - Known: D-04 lists name, text, publisher and time, agreement note. The drawing's publish frame has "What changed *" and its rules page (frame 5) shows it above the new words; the drawing's publishing default requires it, and D-05 replaces only the decision field.
   - Unclear: whether D-03's "except publishing" drops it too.
   - Recommendation: store `change_summary` (required for every revision after a group's first, hidden for the first) so frame 5 can be built as drawn; list it as an addition to D-04.
2. **Does an acceptance row go when the account is cancelled?**
   - Recommendation: delete with the account in `hook_user_delete` (same as the site-terms record). A group's rows go when the group is deleted.
3. **A member leaves the group: keep the rows?**
   - Recommendation: keep (history, and a returning member's earlier acceptance still shows); the organiser list shows only current members. Name it in the summary.
4. **Rules text format.** Recommend plain text with line breaks (the drawing's "1. 2. 3." is typed text). A richer format needs the owner's look.
5. **Prompt on the rules page itself.** Recommend the block hides there and the page shows its own message (frames 1 and 5).
6. **Should a first sign-in that joins the community group in code land on its rules?** `FirstLanding::landOnce()` is the one place. The prompt block already covers it; changing the landing is a `localnodes_platform` change and the owner-visible journey. Default: do not change it; record it as a note for the owner's look.
7. **Welcome title** shown in the drawing ("Welcome to Cloudberry Circle") is not the seed's real title ("Say Hello"). Default: show the real title, list the difference.
8. **Hidden group definition.** Default: a flexible group whose visibility is `members` (the only hidden shape on this site); stock's `closed_group`/`secret_group` types are not installed. If the owner means more by hidden, say so.
9. **Where does the JOIN-06 members-only placeholder go** in the existing-site leg (extend `existing.spec.ts` or only `walk.spec.ts`'s closed walk)? Default: both, as separable commits (merge risk with old 49).
10. **Does stock show its own "You are now a member" message on join?** Not read. If it does, the new status line follows it. A running-site read settles it.

## Environment Availability

Probed read-only (versions and file/network existence only; no container was started or stopped).

| Dependency | Required By | Available | Version | Fallback |
|------------|------------|-----------|---------|----------|
| Docker | Walk sites, funds-off overlay | yes | 29.9.3 | none |
| DDEV | PHPUnit runner, smoke test | yes | v1.25.5 | none |
| DDEV project `ln-meetup-setup` (web, db, solr, qdrant containers) | PHPUnit | running at probe time | image `ddev/ddev-webserver:v1.25.5-ln-meetup-setup-built` exists; network `ddev-ln-meetup-setup_default` exists | recreate as in the Phase 60 validation notes (untracked `.ddev/config.local.yaml`) |
| Node | `npm test`, Playwright | yes | v24.21.0 | none |
| PHP (host) | lint, `php.sh --direct` | yes | 8.3.6 | none |
| Composer | none new | yes | 2.8.10 | none |
| `drush` on the host | none (runs inside containers) | no | none | `docker exec` / `ddev drush`, as the walk does |
| `scripts/test/php.sh` | whole suite | present in this tree | `--help`, `--list`, `--filter`, `--kind` read | none |
| Outside network | provider script on the funds-on page | not reachable from walk sites by design | none | read the server HTML; record the browser-only parts as not rendered |

**Missing dependencies with no fallback:** none for planning. **Note:** at most two Docker test sites at a time (D-11, D-15); delete each when done.

## Validation Architecture

`workflow.nyquist_validation` is `true` in `.planning/workstreams/v5/config.json` (`"nyquist_validation": true`). `[FROM READING]`

### Test Framework
| Property | Value |
|----------|-------|
| Framework | PHPUnit (Drupal core 10.6.21 bundle) via `scripts/run-phpunit.sh`; the whole suite via `bash scripts/test/php.sh`; Playwright for the walk and a11y specs; bash tests under `scripts/ops/tests/` |
| Config file | `html/core/phpunit.xml(.dist)` (local copy is gitignored) |
| Quick run command (one class) | `env DDEV_NETWORK=ddev-ln-meetup-setup_default DDEV_WEB_CONTAINER=ddev-ln-meetup-setup-web DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.5-ln-meetup-setup-built PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 scripts/run-phpunit.sh --filter <Test> <path>` |
| Full suite command | `bash scripts/test/php.sh` (selection is every test under `html/modules/custom`; flags `--kind unit|kernel|functional`, `--filter`, `--list`, `--shard I/N`; the report is `test-results/php/run-<time>-<pid>/report.xml`; exit 0 only when at least one test ran and none was red) plus `npm test` (GSD's `test_command` is `npm test && bash scripts/test/php.sh`) |
| Functional note | Functional runs print `OK (...)` but exit 1 on deprecation notices (a known todo): green means an `OK (...)` line with no failures or errors. Functional tests run inside the web container (the runner picks the mode from the path). |
| Walk | `tests/walk/local.sh <commit> <cut name>` (fresh); `tests/walk/existing.sh <cut before> <cut> <cut name>` (existing-site leg); `WALK_KEEP_UP=1`, `WALK_ENABLE_AFTER`, `WALK_PAGES_AFTER_ENABLE`, `WALK_EXPECT_PERMISSIONS` as documented in the script headers |

### Phase Requirements to Test Map

Test classes below are proposed names unless an existing file is named. "Running site" means the Docker walk site or the funds-off overlay site.

| Req ID | Behavior | Test Type | Automated Command (path argument shown; prefix with the runner above) | File Exists? |
|--------|----------|-----------|----------------------------------------------------------------|-------------|
| JOIN-01 | Funds-on order and labels, manager link, password hidden, title "Sign in" | Kernel (existing) | `--filter SignInEntryTest html/modules/custom/localnodes_platform/modules/localnodes_web3` | yes |
| JOIN-01 | Wallet proof before funds and votes | Kernel (existing) | `--filter 'ProofRoutesTest|SignatureSessionTest' html/modules/custom/localnodes_platform/modules/localnodes_web3` | yes |
| JOIN-01 | Smoke title expects the right words for the site's state, guard proven to fire | Playwright | `npx playwright test -c tests/a11y/playwright.config.ts smoke.spec.ts` with and without `LN_WEB3_OFF=1` (needs the DDEV site) | edit `tests/a11y/smoke.spec.ts` |
| JOIN-01 | Both sites read from the rendered page and server HTML | running site (two Docker sites) | untracked reader script on `127.0.0.1` ports; output under `test-results/p61/` | Wave 0 |
| JOIN-02 | Joining an open group, redirect to rules or group | Functional | `--filter JoinRedirectTest html/modules/custom/group_agreements` | Wave 0 |
| JOIN-02 | Fresh verified member joins on a running funds-off site | running site | the same reader script, `drush` user with `verified`, no link printed | Wave 0 |
| JOIN-03 | Rules entity: group-scoped unique name, immutable, current = highest id | Kernel | `--filter RulesRevisionTest html/modules/custom/group_agreements` | Wave 0 |
| JOIN-03 | Acceptance: own account, current revision only, once per revision, history kept, nothing on untick | Kernel + Functional | `--filter 'AcceptanceRecordTest|AcceptRulesFlowTest' html/modules/custom/group_agreements` | Wave 0 |
| JOIN-03 | Read matrix: open, community, members-only, hidden; member, other member, other group's organiser, site manager, content manager, administrator (before and after the protect step), signed-out, uid 1 | Kernel | `--filter RulesAccessMatrixTest html/modules/custom/group_agreements` | Wave 0 |
| JOIN-03 | Organiser-only publish and list; member and other-group organiser refused (403); hidden group gives 404 | Functional | `--filter 'PublishRulesTest|HiddenGroupRulesTest' html/modules/custom/group_agreements` | Wave 0 |
| JOIN-03 | No site permission added; module in the meetup install list; role holds exactly the allowed set | Functional | `--filter AdministratorAllowListInstallTest html/modules/custom/localnodes_platform` and `--filter MeetupRecipeSiteTest html/modules/custom/localnodes_platform` | yes, extend |
| JOIN-04 | Prompt for an earlier acceptance and for a never-accepted member who joined after rules; none after accepting; only in that group; not for non-members or visitors; Dynamic Page Cache warm; posting still allowed | Functional | `--filter ChangedRulesPromptTest html/modules/custom/group_agreements` | Wave 0 |
| JOIN-05 | New member can view and open the welcome (open, community, members-only) | Kernel + Functional | extend `WelcomeSeedTest`; `--filter WelcomeAfterAcceptTest html/modules/custom/group_agreements` | extend + Wave 0 |
| JOIN-05 / D-17 | Failed welcome retried once when the group is saved again, bounded at three, recorded once, no duplicate, never-attempted group not seeded | Kernel | `--filter WelcomeSeedTest html/modules/custom/localnodes_group_seeds` | exists, extend |
| JOIN-06 | Existing protections (scope class, site roles outside a members-only group, house-private family) | Kernel (existing) | `--filter 'MembersOnlyScopeTest|SiteRolesOutsideMembersOnlyGroupTest' html/modules/custom/localnodes_platform` | yes |
| JOIN-06 | Our pages refused to outsider, site manager, administrator outside a members-only group | Kernel + walk | `RulesAccessMatrixTest`; `walk.spec.ts` closed-group page list; existing leg | extend |
| JOIN-06 | With old 49 landed: its tests and its walk leg | Kernel + Functional + walk | `--filter 'SiteManagerRemovalTest|SiteManagerDailyJobsTest' html/modules/custom/localnodes_platform/modules/localnodes_moderation`; `tests/walk/existing.sh <before> <cut> site-manager-jobs` | on the branch only |

Which Kernel base: `Drupal\Tests\social_ai_indexing\Kernel\GroupAccessKernelTestBase` (it boots Group, gnode, Open Social's flexible group stack and `group_core_comments`; helpers `createFlexibleGroup($label, $visibility)`, `createSecretGroup`, `addMember`, `createPersona`, `anonymous`, `installShippedConfig`, `grantShippedPermissions`; used by `WelcomeSeedTest` and `SiteRolesOutsideMembersOnlyGroupTest`). `[FROM READING: GroupAccessKernelTestBase.php lines 1-60, 222-340]` Its docblock says shipped group-role permissions are mirrored by `grantShippedPermissions()`; role `admin` flags are the shipped ones until `_localnodes_platform_protect_private_groups()` runs. Functional base: `BrowserTestBase` with `$profile = 'social'` and `RecipeSiteTrait` (`installPlatformAsTheEntrypointDoes()`, `applyRecipeAsTheEntrypointDoes('localnodes_meetup')`, `createVerifiedMember`, `createPublicGroup`), as `MeetupRecipeSiteTest` does. `[FROM READING: RecipeSiteTrait.php lines 25-110]` Put `localnodes_platform` in `$modules` for the Kernel tests (as `MembersOnlyScopeTest` does, line 26: `protected static $modules = ['localnodes_platform'];`).

### Sampling Rate
- **Per task commit:** `scripts/run-phpunit.sh --filter <touched class> <module path>` with the lane's runner variables.
- **Per wave merge:** all new `group_agreements` tests, `WelcomeSeedTest`, `AdministratorAllowListInstallTest`, `MeetupRecipeSiteTest`, `SignInEntryTest`.
- **Phase gate:** `bash scripts/test/php.sh` and `npm test` green on one ref (an `OK (...)` line for Functional), then `tests/walk/local.sh <ref> join-and-welcome`, then `tests/walk/existing.sh <before> <ref> join-and-welcome`.

### Walk (running-site proofs)
- **Pages file:** `tests/walk/cuts/join-and-welcome.pages` (name is a proposal). One line per page: `member /group/{group}/rules /group/{group}/about`, `organizer /group/{group}/rules/publish`, `organizer /group/{group}/rules/acceptances`, `member /group/{group}/rules/acceptances` with `expect refused`, the group's stream with the prompt. `canvas` lines point at the drawing: `canvas questions/phase-61-group-rules-drawing.html#first` for the new-member page, `#accepted`, `#publish`, `#changed`, `#list`, `#refused`; the drawing's section ids are `choice-a`, `choice-b`, `first`, `unchecked`, `accepted`, `publish`, `changed`, `list`, `refused`, `hidden` `[FROM READING: grep of the HTML]`. The README says an HTML canvas is named with its route and drawn at 1280 and 390 px; first run saves the canvas text beside it to copy the words from.
- **Known differences from the drawing** to give as `named` lines (the pages-file syntax requires a reason): the decision field is replaced by the agreement-note line (D-05); the welcome card's title is the seed's real title; any stock look that differs.
- **States the walk cannot create** (GET only, no `WALK_SEED_AFTER` on main): seed a published revision, a member who has accepted, a member with an earlier acceptance and a newer revision, an organiser, and a members-only group with its own revision, through a small seed file the plan adds (precedent: `tests/walk/seed-walk.php`); for the moved-site leg use `expect fresh ...` lines and the after-module pages file.
- **Existing-site leg:** `tests/walk/existing.sh <cut before> <cut> join-and-welcome`: module list read back, admin role unchanged, pages (fresh kind), plus `WALK_ENABLE_AFTER=group_agreements` with `WALK_PAGES_AFTER_ENABLE` to open the pages after the module is turned on (recorded only; read the module's state back too). The leg fails on a 404 on a listed page for a moved site, so mark them `fresh`.
- **Look:** every page is also compared with its neighbour (group header there, own tab active and in view, title visible, nothing fixed covers a heading at 390 px). The new tab is the main risk.

### Wave 0 Gaps
- [ ] `html/modules/custom/group_agreements/` (module skeleton, `tests/src/{Kernel,Functional}`)
- [ ] The Kernel and Functional classes in the map above
- [ ] `tests/walk/cuts/join-and-welcome.pages` and its after-module pages file, and a walk seed file
- [ ] A reader script for the two Docker sites (untracked, `test-results/p61/`)
- [ ] Edit `tests/a11y/smoke.spec.ts` (D-16)
- [ ] Extend `WelcomeSeedTest`, `AdministratorAllowListInstallTest`, `MeetupRecipeSiteTest`

## Security Domain

`security_enforcement` is absent from `.planning/workstreams/v5/config.json`, so it is enabled. `[FROM READING]`

### Applicable ASVS Categories

| ASVS Category | Applies | Standard Control |
|---------------|---------|-----------------|
| V2 Authentication | no (sign-in is verified, not changed) | existing `SignIn`, `SignatureSession` |
| V3 Session Management | no | core |
| V4 Access Control | **yes** | Entity access handlers; group view access; two organiser group permissions; explicit membership; `MembersOnlyScope::groupIsMembersOnly`; 404 subscriber; no staff path |
| V5 Input Validation | **yes** | Form API required checkbox; name length and uniqueness; rules text stored as plain text and rendered through `plain_text`; hidden revision id checked against current; member id from the session |
| V6 Cryptography | no | none |
| V8 Data Protection | **yes** | Acceptance records list a person and a time: readable by that person and the group's organisers only; no email field; no count or status for others; deleted with the account |
| V13 / CSRF | **yes** | Form API's form token on both forms; no GET route changes state |

### Known Threat Patterns

| Pattern | STRIDE | Standard Mitigation |
|---------|--------|---------------------|
| Site manager reads a members-only group's rules or list through an `admin: true` group role | Information disclosure | Explicit `getMember()` after `groupIsMembersOnly`; Kernel matrix before and after the protect step |
| Acceptance recorded for another person | Spoofing | Member from `currentUser()` only; a test posts another uid and sees it ignored |
| Stale or tampered revision id | Tampering | Revision id validated against current, group checked against the revision's `gid` |
| Duplicate acceptance or duplicate name by race | Tampering | Database unique keys plus caught exceptions |
| Hidden group's name leaked by rules URL | Information disclosure | 404 subscriber; no group name in the not-found page; Functional test reads the response body |
| Stored XSS in rules text or agreement note | Tampering | Plain text, escaped on render |
| Prompt shown to a visitor or another member | Information disclosure | Block returns empty unless member; cache contexts `user`, `route`; warm-cache test |
| Account 1 or recovery paths | Elevation | Same two exceptions as `private_house_access` (uid 1, admin user role) and no others |

## Project Constraints (from CLAUDE.md)

`[FROM READING: ./CLAUDE.md]`
- Config source of truth is `config/install` and `config/optional`; install-time config YAML cannot express goes in `hook_install()`.
- No `hook_update_N` for config; no `drush config:set` in `docker/entrypoint.sh`; no `drush deploy`, no `config:import`, no exported YAML in `config/sync/`.
- To change config: edit the module's YAML and deploy fresh.
- The entrypoint is infrastructure only; app configuration belongs in module config.
- A tool's success line is not proof; a newly required module is checked on an existing site moved to the new image (read the module list back, open the new pages signed in). The walk of every cut includes the existing-site leg.
- Ours: everything under `html/modules/custom/`, `docker/`, `scripts/`. Others' code (core, Open Social, contrib) changes only by a patch in `patches/` with an issue draft. This research found no need for any patch.
- Keep a diff that moves money or publishes a release to what its plan says (not touched here).
- When changing our code and finding a nearby problem in it, fix it and say so in the summary.

## Sources

### Primary (HIGH confidence, opened with Read this session)
- `html/modules/custom/localnodes_platform/src/Access/MembersOnlyScope.php` lines 25-64 (`isMembersOnly` else-branch, `groupIsMembersOnly`)
- `html/profiles/contrib/social/modules/social_features/social_group/social_group.module` lines 1139-1162 (join redirect)
- `html/modules/custom/localnodes_import/localnodes_import.install` lines 50-62 (grant to `flexible_group-group_manager`)
- `html/modules/custom/localnodes_platform/localnodes_platform.module` lines 1099-1107 (module order alter)
- `html/modules/custom/localnodes_platform/tests/src/Functional/AdministratorAllowListInstallTest.php` lines 155-166
- `recipes/localnodes_meetup/recipe.yml` lines 1-12
- `html/profiles/contrib/social/modules/social_features/social_group/modules/social_group_flexible_group/config/install/group.role.flexible_group-verified.yml`
- `html/modules/custom/localnodes_platform/tests/src/Kernel/MembersOnlyScopeTest.php` lines 25-84
- `html/modules/custom/localnodes_group_seeds/tests/src/Kernel/WelcomeSeedTest.php` lines 138-165, 205-264, 345-445
- `61-CONTEXT.md`

### Secondary (MEDIUM confidence, read through the shell: from reading)
- Group 2.3.2: `html/modules/contrib/group/group.routing.yml` (lines 12-19), `src/Entity/GroupRelationship.php`, `src/Entity/GroupRole.php` (`isAdmin` 160, `hasPermission` 234), `src/Access/SynchronizedGroupPermissionCalculator.php`, `group.links.task.yml`
- Open Social 13.1.0: `social_group.routing.yml`, `social_group.links.task.yml`, `social_group.install:121`, `src/Routing/RouteSubscriber.php`, `src/Plugin/Join/SocialGroupDirectJoin.php`, `social_group_flexible_group.module:302-340`, `social_group_flexible_group/src/EventSubscriber/RedirectSubscriber.php`, `config/optional/block.block.socialblue_groupheroblock.yml`, `social_core/config/optional/block.block.socialblue_messages.yml`
- Ours: `MembersOnlyScope.php`, `TermsConsent.php`, `SiteTermsController.php`, `TermsAgreementRecordTest.php`, `AdministratorPermissions.php`, `localnodes_platform.install` (117-141), `localnodes_platform.module` (294-312), `FirstLanding.php`, `localnodes_group_seeds/*`, `localnodes_import/*`, `localnodes_events/src/Access/AttendeeListAccess.php`, `localnodes_consensus/src/Config/GroupPageBlocksOverride.php`, `localnodes_web3/src/SignIn.php`, `localnodes_web3.module`, `js/signin.js`, `SignInEntryTest.php`, `ProofRoutesTest.php`, `SignatureSessionTest.php`, `tests/a11y/smoke.spec.ts`, `tests/a11y/sign-in-entry.spec.ts`, `tests/walk/*` (README, existing.sh, existing.spec.ts, walk.spec.ts, compose.walk.yaml, cuts), `docker/entrypoint.sh` (105-140, 406), `scripts/test/php.sh`, `scripts/run-phpunit.sh`
- Git: `origin/build-site-manager-jobs` (diff stat and diffs of `MembersOnlyScope.php`, `AdministratorPermissions.php`, `localnodes_platform.info.yml`, `localnodes_platform.install`, walk pages file), `origin/22.1-20-first-minutes` (`22.1-20-PLAN.md`), read with `git show` and `git diff`, no checkout
- `.planning/` files: `RULINGS-SORTED-1128.md`, `LAND-OR-KILL-1128.md`, `STOCK-CHECK.md` rows 12, 21, 23, STATE, REQUIREMENTS, ROADMAP, Phase 60 validation and research, the two todos, the drawing (text dump of the HTML)

### Web (MEDIUM for fetched pages, LOW for snippets)
- `[CITED]` https://www.drupal.org/project/legal; https://www.drupal.org/project/entity_legal; https://git.drupalcode.org/project/legal/-/raw/4.0.x/src/Entity/Accepted.php; https://git.drupalcode.org/project/entity_legal/-/raw/4.1.x/src/Entity/EntityLegalDocumentAcceptance.php (and `EntityLegalDocumentVersion.php`, `EntityLegalDocument.php`, listed by field and annotation lines); https://help.luma.com/p/event-terms; https://community.karrot.world/t/default-group-agreements/1778
- `[ASSUMED]` search snippets only: Loomio, Decidim, Hylo (page body 404), Open Collective, Karrot (feature summary)

## Metadata

**Confidence breakdown:**
- Standard stack: HIGH. Nothing new is installed; all pieces read in the code.
- Architecture: MEDIUM-HIGH. The access traps, tab, block-path and join-redirect facts are read in the code with line numbers; the exact stock 403/404 behaviour and the stock message markup need one running-site read (A3, A4).
- Prior art: MEDIUM for Legal and Entity Legal (project pages and source fetched); LOW for Loomio, Decidim, Open Collective, Hylo and Karrot (snippets).
- Pitfalls: MEDIUM-HIGH. Each is tied to a file read.
- Validation: MEDIUM. Test class names are proposals; existing test names and line numbers are from reading and no test was run.

**Not done on purpose (lane rules):** the research cache and commit seams (`research-store`, `query commit`) were skipped because they write other files; the package-legitimacy seam was skipped because no package is installed; no test, Docker site, push, message or workflow was run.

**Research date:** 2026-11-29
**Valid until:** 2026-12-13 (the old 49 branch and hub main move quickly; re-read the diff of `MembersOnlyScope.php` and `AdministratorAllowListInstallTest.php` before planning the last plan)
