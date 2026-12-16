# Phase 47: Decisions in every group — research

Read on hub main `153fe9ebd` (this branch's base) and the in-flight branch `first-decision-on-an-existing-group` at local ref `21517573e`. Open Social paths are read in the sibling worktree `~/orca/workspaces/fresh3-orca/first-decision-existing-group/html/profiles/contrib/social/` (this worktree has no contrib installed); written `OS/` below. Nothing was run. Every line is **verified by reading** unless marked *inference*.

## 1. What already works for every group

- The Decisions page opens for every group of a listed type: `DecisionsController::access()` (`localnodes_consensus/src/Controller/DecisionsController.php:52`) asks only `GroupScope::isAllowedGroup()` (`localnodes_group_setup/src/Service/GroupScope.php:49-50`), which needs the group's type in `localnodes_group_setup.settings` `group_types` (only `flexible_group`).
- A group with no rules version reads the module defaults (`DecisionRulesManager::currentRules()` `:52-58`, `defaults()` `:41-44`; `localnodes_consensus.settings.yml` `decision_rules`): consensus, 2/3 quorum, 7/7/14 days. `house_v1` has the same rules (`localnodes_group_setup.template.house_v1.yml`). So **"Decisions in every group with default rules" needs no new rules data**: General = module defaults, no set-up record.
- What blocks a decision is the list of the people who decide (code name: roster). `OpenRoundForm::access()` (`OpenRoundForm.php:35-37`) needs an approved entry; nothing fills the list except the manager's `RosterForm` (reason required, `RosterManager::change()` `:263-301`, `reason_required` `:270-273`; manager only `:267-269`).

## 2. The in-flight branch (`first-decision-on-an-existing-group`, ref `21517573e`)

Delivers the group-page frame for `/group/*/decisions`, `/decisions/*` and `/setup` (`src/Config/GroupPageBlocksOverride.php`, read-time override, so a redeploy gets it), the tab kept active and in view (`links.task.yml` children + `localnodes_platform/js/group-tabs.js` `showCurrent`), the empty-state panel with the canvas's "No decisions yet" and definition sentence (`decision-register.html.twig`), the `who_decides` slot, "Propose a decision" as the action link (`links.action.yml`), and cache metadata on the register (`DecisionsController::register()`/`whoDecides()`: contexts `user`; tags group, `group_content_list:plugin:group_membership:group:<id>`, `localnodes_roster_entry_list`, `user_list`, `config:localnodes_group_setup.settings`). Organizer = the router's own access to `localnodes_consensus.roster` (`checkNamedRoute`). Its interim sentences differ from the canvas and are replaced in 47-02. The head commit is "wip"; the build lane rebases on whatever that lane merges.

## 3. Join methods (L4)

- Stored in `field_group_allowed_join_method`, a multi-value list (`OS/.../social_group_flexible_group/config/install/field.storage.group.field_group_allowed_join_method.yml`: `cardinality: -1`, values from `_social_group_allowed_values_callback`, `OS/.../social_group/social_group.module:557-576`).
- Ids and labels: `direct` "Open to join" (`social_group.module:640-641`), `added` "Invite only" (`:646-647`), `request` "Request to join" (`OS/.../social_group_request/social_group_request.module:79-82`).
- **Rule for code:** members decide automatically iff the group has the field, it holds at least one value, and every value is `added` or `request`. Any `direct`, no field, or no value → the organizer chooses (the safe default; changed in the review round so a missing setting never gives anyone a say, and so kernel fixtures without the field keep their meaning).
- Demo groups: almost all `direct` (`boulder_demo/content/entity/group.yml` 4 of 5, `neighbors_demo` 4 of 5, `portland_demo` 2 of 2); `added` in `boulder_demo` (Governance Circle), `neighbors_demo` (one), `localnodes_demo_packs/packs/lanternrow` (two).

## 4. The creation and edit forms

- Open Social's flexible group form alter: `OS/.../social_group_flexible_group/social_group_flexible_group.module` around `:84-171`. The "Type" field (`field_group_type`, taxonomy `group_type`) is already hidden when the vocabulary is empty (`:163-171`); L2 hides it always on our forms with `#access = FALSE` in our own `hook_form_alter` (form ids `group_flexible_group_add_form`, `group_flexible_group_edit_form`). Not in form-display config (a redeploy would not get config).
- **Creator membership:** `flexible_group` has `creator_membership: true` with creator roles (`OS/.../config/install/group.type.flexible_group.yml:13-16`); Group adds it in the group's post-save. So a submit handler appended after the entity form's save runs when the creator is already a current manager, and `TemplateApplicationManager::confirm()`'s `authorize()` (`:558-565`) passes. *Inference until the build's first kernel test proves it* (47-03 task 1 is that test).
- Page title of the creation page was not checked (canvas NOTES); "Create a group" is the canvas's title.

## 5. Templates, the set-up record and the picker

- `TemplateApplicationManager::confirm()` (`:176-220`) creates one record per group and refuses a second (`already_applied`/`in_progress`); `runSteps()` (`:280-345`) seeds rules once (`seedDecisionRules()` `:352-363` → `DecisionRulesManager::seedFromSetup()` `:217`), then creates the five starter topics, then marks applied. `DecisionRules::preSave()` (`:159-188`) allows a set-up seed only for a group with no rules version. At creation that always holds.
- `community_wide` is the picker's "everyone" flag from the starting-groups state (`TemplatePickerForm::startingEntry()` `:364-371`, used at `:302-305`). A group made on the creation form is never a starting group → `FALSE`.
- **Starting groups made at sign-up** (`localnodes_platform/src/Drush/Commands/OrganizerCommands.php` `ensureFirstGroup()` `:262-...`): a community template names a group template per starting group and records it in state "for the step that confirms them" — that step is today's picker. Removing the picker (L1) means something else must confirm them. **Not at creation:** on a sign-up site the organizer is blocked until the first payment (`OrganizerActivation.php` doc block), and `confirm()` refuses a blocked account (`authorize()` → `GroupScope::membership()` needs an active account), so it would stop provisioning (both Codex passes, HIGH). 47-03 uses a cron step that applies the named template once the organizer is active and a current manager.
- **The template's words are shown nowhere but the picker's preview** (`TemplatePickerForm.php:153-171`; grep for `group_noun`/`member_role` finds no other reader). So today "members called house members" and "changing the kind changes the words" change nothing a visitor reads. Question Q1.
- No new config: the kind options are "General" (a code constant: module default rules, no record) plus the installed templates (`house_v1`, already on every site with the module).

## 6. Where the kind lives (L3), redeploy-safe

- A new field on the group or a new column would not exist on a redeployed site. Chosen: the kind a group **started with** is its set-up record's `kind` (House) or nothing (General); a later change on the edit page is kept in a key-value collection `localnodes_group_setup.kind` (gid → current kind id plus a history list of {from, to, uid, at}). Reading: key-value if set, else record kind, else `general`. `confirm()` is never called for a later change, so `already_applied` and the rules seed are never touched; the rules never change (D3). The key-value table exists on every site.

## 7. The first list and automatic members

- Two new `RosterManager` paths, both under the group's existing lock and writing ordinary `RosterEntry` + `RosterAudit` rows (no new storage):
  - `approveFirstList(group, uids, organizer)`: only while the group has **no roster entry and no audit row at all**; the actor must be a current manager; every uid a current member; the organizer is added if the set would otherwise be empty (L5 without an error message); reason stored as a fixed internal code `first_list`. No screen renders a roster audit row's reason: the only readers of `localnodes_roster_audit` are `RoundRosterInvalidator.php:55-64` and `RoundLifecycle.php:338,383-410`, both for endings (removal, dispute, leaving), never approvals; `consensus-record.html.twig:70,81` render round events. So the code is never read by a visitor today (Q4 asks whether it should be words anyway).
  - `approveAutomatically(group, member)`: only when the group's join rule (§3) is automatic; writes nothing if the member already has an entry of any standing (an organizer's removal or dispute is never undone); actor recorded as the member themselves, reason code `automatic`.
- Triggers for automatic: `hook_group_content_insert` for `group_membership` (precedent: `localnodes_platform.module:1003`, `localnodes_consensus.module:35` for delete) **and** a cron catch-up in `localnodes_consensus_cron()` (`:66`): in each allowed group whose join rule is automatic, approve every current member who has no entry of any standing (batched, cursor in state). Keyed per member, not per group, so a newcomer approved before the first pass does not stop earlier members being caught up (review round). The worker runs cron about once a minute (CLAUDE.md, worker loop). This is what reaches members who joined before the code (redeployed sites) and demo memberships, with no update hook and no entrypoint line.
- Approving writes no event (`write()` announces only endings, `RosterManager.php:313-316`), so the insert hook inside Group's save transaction is safe.

## 8. Feature switches (L8): not needed

Decisions are on for every group; nothing in the canvas turns them off. Phase 3 D-02's locks (Decisions cannot be off while a fund is on; a fund cannot be on without Decisions) hold trivially when Decisions is always on. No plan builds a switch.

## 9. Redeploy (summary; detail in 47-REDEPLOY.md)

Code-only changes reach a redeployed site after `drush cr`. Data: automatic members by the cron catch-up within about a minute of the first worker pass; open groups show the organizer's first-list box. Not reached: the demo example decision and demo first lists (demo content loads only in the fresh branch, `docker/entrypoint.sh:138-150`; the redeploy branch only re-enables the demo module, `:728-732`). The three modules being on at all on a redeployed site is the other lane's fix (`chief/spec-redeploy-turns-on-newly-required-modules.md`); this phase depends on it and adds no module.

## 10. Demo content

- Demo content plugins are listed by `localnodes_platform/src/Demo/DemoPlugins.php` (`ORDER` `:20`, per-module prefixes `:37-42`); the quick poll is the precedent for one extra plugin per demo module (`DemoPluginsTest.php:35-39`). Group memberships come from each group's `members:` list (`boulder_demo/src/Plugin/DemoContent/BoulderGroup.php:82-84,148`).
- An example decision needs people on the list, so the demo plugin must also write the first list (open groups) — closed groups get theirs from the insert hook as members are added.
- A 7-day decision on a long-lived demo closes by itself (`DueRoundSweeper`). Question Q6.

## 11. Money and privacy notes

- D20: a passed decision naming an amount and a payee is the payment. With L4, in a group people ask or are invited to join, **every member** answers money decisions; in an open group, the people the organizer adds do. That is the owner's approved design (D14 + canvas); recorded here, not a finding.
- The first-list box lists member names; it is shown only to whoever passes the list page's own access (the organizer), the same people who already see the list page. A member sees no names. An outsider sees neither sentence nor list (in-flight branch behaviour, kept).
