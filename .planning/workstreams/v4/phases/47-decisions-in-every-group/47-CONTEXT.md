# Phase 47: Decisions in every group — context

**Approved by the owner, 2026-11-26 about 01:30, on the canvas page "Decisions in Every Group": he approved it and asked for it to be built.** Register row D32. Canvas: `~/Code/localnodes/lead-handoff/decisions-every-group-canvas/` (index.html, six pictures, NOTES.md with the laptop lead's answers). Plans only in this phase folder; nothing is built until the chief starts a build lane.

## Goal

Every group has a Decisions page that works from the first visit. A new group's kind (General or House) is chosen on the creation form, with a preview line that follows the choice, and Save is the only confirm. Who decides is settled by how people get in: where every way in needs approval or an invite, members decide automatically; where any way in is free, the organizer picks the people who decide on the Decisions page itself (no reason asked the first time). "Decision rules" opens a decision to change the rules. Demo groups come up with decisions on and one example decision.

## Locked decisions (from the owner's approval and the laptop lead's answers, as drawn)

- **L1** The kind question sits on the creation form under "Basic information", after Title and Description, General by default. The preview line follows the choice; "What are the rules?" opens the rules sentence. Save confirms. No set-up step later (replaces the live picker screen: register D2's confirm moves into the form; architecture phase 1 D-07 is replaced; D-04 is narrowed to words, rules and pages at creation).
- **L2** The kind replaces Open Social's optional "Type" field on our form: that field is hidden on the creation and edit forms.
- **L3** The kind can be changed later by an organizer on the group's edit page; that changes the words only, never the rules and never the pages (D3: rules change only by a decision).
- **L4** If any way in is free ("Open to join" among the allowed join methods), the organizer chooses who decides. Members decide automatically only when every allowed way in is "Request to join" or "Invite only".
- **L5** The organizer is ticked by default in the first list and can untick themselves only while someone else stays ticked. The first list asks for no reason. Later changes to the list ask for a reason (the existing list page).
- **L6** "Decision rules" opens "Propose a decision" about the rules, with the rules filled in to edit (D3).
- **L7** Demo groups come up with decisions on and one example decision.
- **L8** Per-group feature switches (fund, decisions, votes) stay a caption; not built (see RESEARCH §8: not needed).
- **L9** Words a visitor reads are the canvas's words exactly. No chain or wallet words (W1). Where the canvas has no words, the plan names a question for the laptop lead (`47-QUESTIONS.md`) and the build waits for that answer at that task only.

## Phase-wide constraint: a redeployed site gets code only

Five demo sites are redeployed, not recreated. A redeploy runs `drush updatedb -y && drush cr`; no config import, no update hook (CLAUDE.md), no entrypoint config line (brief). So this phase adds **no new module, no new config/install or config/optional file or key, no new field, entity type, table or column**. Everything a redeployed site must get is code reading data that already exists, or data written by code paths that run there anyway (cron, page requests by organizers, membership saves). The one thing a redeployed site does not get is demo content (it loads only on a fresh install; entrypoint `docker/entrypoint.sh:138-150` fresh branch vs `:728-732` redeploy branch). See RESEARCH §9 and `47-REDEPLOY.md`.

## Builds on

Hub branch `first-decision-on-an-existing-group` (another lane; planned against local ref `21517573e`, whose head is a wip commit "decisions pages as group pages"; its tested commits are `49cb1e7a0` and `c7648c1a5`). Phase 47's build starts only after that branch is on hub main. It already delivers, and no plan here redoes:
- the Decisions, set-up and list pages shown as ordinary group pages (`GroupPageBlocksOverride`, read-time config override: header, member card, no stray title);
- the Decisions tab kept marked and in view on its child pages (`links.task.yml` children, `group-tabs.js` `showCurrent`);
- the empty-state panel with "No decisions yet" and the canvas sentence "A decision is something this group agrees on together…";
- "Propose a decision" as the action link for people on the list;
- the `who_decides` slot in `decision-register.html.twig` and its cache metadata.

Its two interim sentences ("Nobody can propose a decision yet. Add the people who decide." and "The organizer has not yet chosen who decides.") are replaced by the canvas's words in plan 47-02.

## Canvas screen per page

Every page this phase adds or changes is mapped to its approved canvas screen in `47-CANVAS-MAP.md`, together with the acceptance step (owner, 11-26 01:56). Pages with no approved screen (N1 to N9) have the laptop lead's GO (11-26); a real screenshot of each goes to him as a NAMED CHANGE before it ships.

## Out of scope (held)

Feed cards, Commons fund screens, newsletter, messages, export, fingerprints. (The list page's "roster" words are IN scope since the laptop lead's Q5 answer of 11-26: 47-02 task 6; decision pages wait on Q15.) The button words elsewhere ("Start a decision" todo `2026-11-26-decision-button-says-start-not-propose.md`).
