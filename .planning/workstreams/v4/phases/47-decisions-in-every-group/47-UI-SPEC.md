---
phase: "47"
slug: "decisions-in-every-group"
workstream: v4
status: approved
reviewed_at: "2026-11-26"
shadcn_initialized: false
preset: none
created: "2026-11-26"
source: "~/Code/localnodes/lead-handoff/decisions-every-group-canvas/index.html (screens 1 to 3, approved 11-26 with a go to build, D32), its six pictures and NOTES.md; 47-CANVAS-MAP.md; 47-QUESTIONS.md (answers of 11-26)"
---

# Phase 47: UI design contract, taken from the approved canvas

> **How this was made.** The `/gsd-ui-phase` command loaded, but its workflow file (`.claude/gsd-core/workflows/ui-phase.md`) is not installed on this machine, and the worktree has no `.claude/`. The contract was written by the build lane by hand from the canvas file, in the phase-50 contract's format, and checked by the flow's own checker agent (gsd-ui-checker), whose verdict is below.
>
> **One source.** This contract is copied from the canvas file `decisions-every-group-canvas/index.html` (the `create`, `member` and `organizer` renders and the three asides), one screen at a time: its words, controls and states. Nothing here is designed. Where this contract and the canvas differ, the canvas wins; where the canvas and a later answer of the laptop lead differ, the difference is a NAMED CHANGE (listed below), never silent.
>
> **Tags.**
> - **CANVAS**: drawn on the approved screen; tests pin it character for character.
> - **CAPTION**: in the canvas's aside for that screen (approved words, no picture).
> - **ANSWER <Qn>**: the laptop lead's answer of 11-26 (47-QUESTIONS.md); not drawn.
> - **DRAFT**: no approved words; built as written, sent to the laptop lead with a screenshot as a NAMED CHANGE before it ships.
> - **THEME / OPEN SOCIAL**: words the canvas reuses as they are ("These words are reused as they are", NOTES.md). Not this phase's; not pinned.
>
> **Characters.** Copy every string with its characters as the canvas has them (’ “ ” · ▸ …). Do not straighten quotes.
>
> **Sample content.** "Northside Commons", "Maple Street Neighbours", the description text, "Avery", "Jordan", "Priya", "Sam", "Lee" and the counts 14 / 0 / 0 are the canvas's fictional sample. The page puts in its own values.

---

## Design System

| Property | Value |
|----------|-------|
| Tool | none (Drupal 10 / Open Social; no component library, no `components.json`) |
| Preset | not applicable |
| Component library | none. The parts used are the site theme's (socialblue) with the LocalNodes tokens and overrides. |
| **Theme source (sizes, spacing, colours win from here)** | `html/modules/custom/localnodes_platform/css/ln-tokens.css` (generated from `tokens/localnodes.tokens.json` by `scripts/tokens/build_tokens.mjs`), `ln-overrides.css`, `ln-app-look.css`. The canvas's pixel values are a drawing of this theme, not new tokens; a checker flag about a scale is answered by the theme, never by reshaping. |
| Icon library | the theme's own (gear in the group header; plus, people, bell in the top bar). This phase adds no icon. |
| Font | Montserrat via `--ln-font-sans` (the canvas loads the theme's own files from `fonts/`) |
| Palette | teal: `--ln-color-primary` #0f766e, `--ln-color-primary-strong` #134e4a, `--ln-color-link` #115e59 (canvas `--primary`, `--secondary`, `--link`, same values) |

### Theme parts used for the canvas's parts

| Canvas part (class in index.html) | Theme / Drupal part | Notes |
|---|---|---|
| top bar, group header, left card, tabs, footer | Open Social's own blocks; the group frame on `/group/{g}/decisions*` is the in-flight branch's (`GroupPageBlocksOverride`, on main) | Not this phase's. Active tab: the theme's 2px teal underline wins over the canvas's dark one (as in the 50 contract). |
| `.btn.primary`, `.btn.primary.big` | `.btn.btn-primary` (Form API `submit` / link with that class) | phone: full width (`.phone .btn.big{display:block}`) |
| `fieldset` + `legend` (screen 1) | Open Social's own form groups "Basic information" and "Access permissions" (field_group cards) | not restyled |
| `.lbl` | Form API element `#title` | |
| `.inp`, `.inp.area` | Open Social's Title and Description fields as they are | |
| `.kind` / `.kind.on` (bordered option card, selected one teal-bordered with a tinted fill) | Form API `radios` with per-option `#description` | **Needs a stylesheet** (no theme part draws an option card). var() only from ln tokens, in `localnodes_group_setup`'s library; the selected fill and border are measured pairs in `scripts/tokens/lib/stylesheet_pairs.mjs`; the design-tokens gate runs. |
| `.preview` (left rule in primary, light fill) with `.more` | a container with a `details` element ("▸ What are the rules?" is the details summary) | **Stylesheet** (same library). The tint is `--ln-color-tint` (the token the built empty-state panel already uses), not a new colour. |
| `.hint` | Form API `#description` / a muted `p` (`--ln-color-text-muted`) | |
| `.opt` + `.radio` (Visibility, Join method) | Open Social's own fields as they are | Join method is checkboxes on the real form (NOTES open question 2); see NAMED CHANGES NC-1. |
| `.panel` (screens 2, 3: "No decisions yet") | the empty-state box already on main (`.decision-register__empty`) | built by the in-flight branch; kept |
| `.panel.white` (screen 3 box) | a white card holding a form | **Stylesheet** in `localnodes_consensus` (var() only), beside the built `.decision-register__empty` rule; measured pairs; design-tokens gate |
| `.people` (bordered list; each row: checkbox, picture, name, role word right, muted) | Form API `checkboxes` rendered as a bordered list; picture = the member's Open Social avatar at the small style | **Stylesheet** for the row layout |
| `.check` / `.check.on` | the theme's checkbox | |
| `.rules` | a `p` with a link | |

## Spacing Scale

From `ln-tokens.css`; every value a multiple of 4. The theme's own frame spacing is kept as it is.

| Token | Value | Use on these pages |
|---|---|---|
| `--ln-space-xs` | 4px | label-to-hint gap |
| `--ln-space-sm` | 8px | gap between option cards; between the two hint lines |
| `--ln-space-md` | 16px | between fields; phone side padding; row padding in the people list |
| `--ln-space-lg` | 24px | card padding; between the box and the "Decision rules" line |
| `--ln-space-xl` | 32px | desktop gap between left column and main column (theme) |
| `--ln-space-2xl` | 48px | before the footer (theme) |

Exceptions: none.

## Typography

**Source:** `ln-tokens.css` carries no type sizes (only `--ln-font-sans`). The sizes below are the theme's real ones: socialblue's own base and form styles, plus the rules already in `ln-overrides.css` and `ln-app-look.css` (cited). This phase adds no size. The canvas's pixel values are a drawing of these; where they differ, the theme wins.

| Role | Size | Weight | Line height | Where | Source |
|---|---|---|---|---|---|
| Body | 16px | 400 (600 for the option names "General" / "House") | 1.5 | panel sentences, names in the list, option names | socialblue base; `ln-app-look.css:271` (1rem/400) |
| Label / hint | 14px | 600 labels / 400 hints | 1.5 | "What kind of group is this?", "Join method"; hints, "Showing 5 of 14 members.", role word "Organizer", option descriptions | socialblue form labels and `.help-block` / `#description`; `ln-overrides.css:488` (0.875rem) |
| Panel heading | 17px | 600 | 1.2 | "No decisions yet", "Add the people who decide" (h3) | `ln-overrides.css:510-514` (`.decision-register__empty h3`, built for this canvas); the screen-3 card's h3 reuses the same rule |
| Page title | the theme's | 600 | 1.2 | "Decisions" (main-column heading), "Create a group" (page title) | socialblue page title; group h1 `ln-app-look.css:63` (1.625rem/600, 1.375rem under 600px) |

Weights in use: 400 and 600. The canvas's 500 and 700 draw the theme's own frame and are not set by this phase.

## Color

| Role | Value | Usage |
|---|---|---|
| Dominant (60%) | `--ln-color-canvas` #f4f5f4 | page background |
| Secondary (30%) | `--ln-color-surface` #ffffff | cards, option cards, the people list |
| Accent (10%) | `--ln-color-primary` #0f766e | reserved list below |
| Text / muted | `--ln-color-text` / `--ln-color-text-muted` | body / hints, role word, option descriptions |
| Link | `--ln-color-link` | "▸ What are the rules?", "Show all", "Decision rules", "See group information" |
| Dividers / control borders | `--ln-color-divider` / `--ln-color-border-control` | rows of the people list; unselected option card border |
| Destructive | none drawn on these screens | — |

**Accent reserved for:** the primary buttons ("Save", "Add 3 people", "New post", "Propose a decision"); the selected option card's border and radio dot; the preview's left rule; ticked checkboxes; the active tab underline (theme); the focus ring (`--ln-color-focus`). Never a heading or a link.

---

## Copywriting rules

1. **No chain or wallet words (W1)** on any of these pages.
2. **"The people who decide"** stands in for "roster" wherever a visitor reads it (NOTES.md; Q5, Q15). Internal names stay.
3. **"Propose a decision"** is the button's name everywhere it is named (NOTES.md answer).
4. Refusal and after-save messages: built sentences kept; a new one only if plain, true and names nothing; listed in the report.

## Copywriting Contract

| Element | Copy | Source |
|---|---|---|
| Primary CTA, screen 1 | "Save" | CANVAS (Open Social's own word) |
| Primary CTA, screen 3 | "Add 3 people" — the number follows the ticks; "Add 1 person" for one | CANVAS; singular ANSWER Q8 |
| Primary CTA once someone decides | "Propose a decision" | CANVAS caption / NOTES |
| Empty state heading | "No decisions yet" | CANVAS (screens 2, 3) |
| Empty state body | "A decision is something this group agrees on together, such as a rule, a plan or how to spend money. One of the people who decide proposes it, and the others respond." | CANVAS (screens 2, 3) |
| Error state | none drawn. The first list cannot fail for an ordinary person: an empty tick set saves the organizer alone (CAPTION "can untick themselves only while someone else stays ticked"); a stale page reloads and shows the list as it is (ANSWER Q4, no message). | — |
| Destructive confirmation | none on these screens | — |

---

## Screens

### Screen 1: Create a group (A1), with captions C1, C2, C3

- **Route:** `/group/add/flexible_group` (Open Social's form `group_flexible_group_add_form`), any person who may create groups.
- **Canvas:** `index.html?shot=create`, `01-create-desktop.png`, `01-create-phone.png`.
- **Frame:** site frame: top bar; on desktop the page title at the top of the left column above a thin top rule; the form cards in the main column; the footer. Phone: no left column; the title above the first card.

**Layout (top to bottom, main column):**
1. Card "Basic information": Title (required star), Description, then **"What kind of group is this?"** with two option cards (General first and selected by default; House), then the preview box, then the kind hint.
2. Card "Access permissions": Group visibility (Public, Community, Group members only), Join method (Open to join, Request to join, Invite only), then the join hint.
3. "Save" (primary, big; full width on phone).

**Words:**

| Words | Tag |
|---|---|
| Create a group | CANVAS (page title; Open Social's own title not checked, NOTES) |
| Basic information · Title · Description · Access permissions · Group visibility · Public · Community · Group members only · Join method · Open to join · Request to join · Invite only · Save | OPEN SOCIAL (reused as they are) |
| What kind of group is this? | CANVAS |
| General / For any group. | CANVAS |
| House / For people who share a home. | CANVAS ("House" is the house kind's existing label) |
| **A general group starts with** a Decisions page and simple rules for deciding. You can change the rules later by a decision. | CANVAS (the first four words bold) |
| ▸ What are the rules? | CANVAS (summary of a closed `details`) |
| A decision is agreed when at least two in three of the people who decide respond, someone agrees and nobody blocks it. They have 7 days to respond, or 14 days for a change to the rules. | CAPTION (C3: what "What are the rules?" opens) |
| **A house starts with** a Decisions page, the same simple rules, members called house members, and five example pages to keep or delete. | CAPTION (C1: replaces the general line when House is chosen; first four words bold) |
| An organizer can change the kind later on the group’s edit page. That changes the words only; the rules change only by a decision. | CANVAS (curly ’) |
| Anyone can join, so you choose who decides after you save. | CANVAS (when Open to join is among the ticked join methods) |
| Members decide automatically. | CAPTION (C2: when every ticked join method is Request to join or Invite only) |

**Controls:**

| Control | Kind | Does | Who |
|---|---|---|---|
| What kind of group is this? | radios, two option cards, General default | chooses the kind; the preview box follows at once (JS), and is right without JS on a reload | creator |
| ▸ What are the rules? | `details`, closed | opens the rules sentence in place | creator |
| Join method | Open Social's field (checkboxes on the real form) | the join hint follows the ticks (JS), right without JS on a reload; rule = `JoinRule` | creator |
| Save | primary button | saves the group; General: nothing else; House: the house set-up is confirmed in the same save (no later step); lands on the group | creator |

**States:** General chosen + Open to join (drawn); House chosen (C1); Request/Invite only (C2); rules opened (C3). Open Social's optional "Type" field is NOT on the form (L2).

**Not on the page:** Open Social's "Type" field; any later set-up step or "Set up" tab.

**"Save"** stays as the button word: it is Open Social's own and drawn on the approved canvas.

**Focal point:** the kind cards and the preview box, then Save.

---

### Screen 2: Decisions page, a member (A2)

- **Route:** `/group/{g}/decisions`; a current member who is not an organizer; open group (any way in is free); nobody decides yet; no decisions.
- **Canvas:** `index.html?shot=member`, `02-member-desktop.png`, `02-member-phone.png`.
- **Frame:** group frame (in-flight branch, on main): header with name, "Access permissions", "New post", "Invite"; left card with members/events/topics, "Joined ▾", "See group information"; tabs Stream · About · Events · Quick polls · Fund · Topics · **Decisions** (active). Phone: left card hidden, tab strip scrolled to Decisions with "‹".

**Layout:** page heading "Decisions"; the light panel (h3, two paragraphs); under the panel one plain line.

**Words:**

| Words | Tag |
|---|---|
| Decisions | CANVAS (tab and page heading; the tab exists on main) |
| No decisions yet | CANVAS |
| A decision is something this group agrees on together, such as a rule, a plan or how to spend money. One of the people who decide proposes it, and the others respond. | CANVAS |
| In this group, the organizer chooses who decides. Nobody has been chosen yet. | CANVAS (inside the panel) |
| You can read every decision shared with this group. | CANVAS (under the panel) |

**Controls:** none of this phase's. No button, no names (CAPTION: "No button: in an open group a member can propose once the organizer adds them to the people who decide.").

**Focal point:** the "No decisions yet" panel.

**Who sees what:** member: all of the above. Outsider (signed in, not a member) and signed-out visitor: neither who-decides sentence nor the reading line, no names.

---

### Screen 3: Decisions page, the organizer (A3), with caption C4

- **Route:** `/group/{g}/decisions`; an organizer (= whoever passes the list page's own route access, `localnodes_consensus.roster`); open group; the group has never had a list entry or a list change; no decisions.
- **Canvas:** `index.html?shot=organizer`, `03-organizer-desktop.png`, `03-organizer-phone.png`.
- **Frame:** as screen 2.

**Layout:**
1. Heading "Decisions".
2. The light panel: h3 "No decisions yet", the definition sentence, the organizer's sentence.
3. A white card: h3 "Add the people who decide"; a bordered list of five rows (checkbox, picture, name; the organizer's row says "(you)" and carries the muted role word "Organizer" on the right); under it two muted lines; then the primary button (full width on phone).
4. Under the card: "Decision rules" (link) · "Changing them is itself a decision."

No "You can read every decision shared with this group." line for the organizer (not drawn).

**Words:**

| Words | Tag |
|---|---|
| Decisions · No decisions yet · (definition sentence, as screen 2) | CANVAS |
| Anyone can join this group, so you choose who decides. Add them below; then any of them can propose a decision. | CANVAS |
| Add the people who decide | CANVAS |
| <name> (you) | CANVAS ("Avery (you)") |
| Organizer | CANVAS (role word on organizer rows) |
| Showing 5 of 14 members. | CANVAS (count is the group's; shown only when the group has more than five members; DRAFT for ≤5: the line is left out) |
| Show all | CANVAS (link) |
| You stay ticked unless someone else is. Later changes to this list ask for a reason. | CANVAS |
| Add 3 people | CANVAS (follows the ticks; "Add 1 person" ANSWER Q8) |
| Decision rules | CANVAS (link) |
| · Changing them is itself a decision. | CANVAS |

**Controls:**

| Control | Kind | Does | Who |
|---|---|---|---|
| Row checkbox | checkbox | ticks a member; every organizer starts ticked (ANSWER Q7); others unticked | organizer |
| Show all | link (`?all=1` without JS; reveals the rest in place with JS, keeping ticks) | lists every member | organizer |
| Add N people | primary submit | saves the first list with no reason; an empty set saves the organizer alone; the box goes and "Propose a decision" shows (N2) | organizer |
| Decision rules | link | CAPTION: “Decision rules” opens “Propose a decision” about the rules, with the rules filled in to edit. (N6) | organizer once on the list; before that the words show as plain text (NC-3, decided) |

**C4 (caption only, layout = screen 3 without the box):** in a group people ask or are invited to join, every member decides automatically, so this box is not there and the organizer sees “Propose a decision” at once. (A member there is also on the list by 47-01 and so also sees "Propose a decision": ANSWER/plan 47-01, not drawn.)

**Not drawn, left out (CAPTION):** “Turning a group’s fund, decisions or votes on or off would be switches with gentle defaults. They are not drawn here.” Nothing is built for it (L8).

**Focal point:** the "Add the people who decide" card and its button.

**Who sees what:** organizer: all above. Member: screen 2. Outsider / visitor: no sentence, no box, no names.

---

## States with no approved screen (DRAFT; GO 11-26; each a NAMED CHANGE with a real screenshot, desktop and phone, before it ships)

| # | Page and state | Words | Layout fallback |
|---|---|---|---|
| N1 | Group edit page: the kind radios with their one-line descriptions only (organizers); Type hidden | ANSWER Q9 (no preview, no hint) | screen 1's field |
| N2 | Decisions page after the first list, someone on it: box gone, "Propose a decision", "Decision rules" line | CANVAS words | built page |
| N3 | Open group, list has people, a member not on it | "In this group, the organizer chooses who decides." ANSWER Q3 | screen 2 |
| N4 | List had people, now empty | organizer: in-flight "Nobody can propose a decision yet. Add the people who decide." + link to the list page; member: "In this group, the organizer chooses who decides." (ANSWER Q3; screen 2's "Nobody has been chosen yet." would be untrue here) | screen 3 / 2 |
| N5 | Screen 3 after "Show all" | CANVAS words | screen 3 |
| N6 | New-decision page from "Decision rules" | built page; rule-change preset | built page |
| N7 | Fresh demo site, one example decision open | `47-DEMO-DECISIONS.md` texts (approved) | built pages |
| N8 | Members page of a House group | "Organizer" / "House member" (house_v1 words, ANSWER Q1) | built Members page |
| N9 | The list page `/decisions/roster` reworded; plus decision-page strings (47-02 t7) | 47-02 t6 (decided) and t7 (drafted) tables | built list page |

Redrawn 11-26, marked changed, beside the approved files: `decisions-every-group-canvas/index-changed-1126.html` and the `-changed.png` pictures.

## NAMED CHANGES found while writing this contract (differences the canvas itself forces or the answers make)

- **NC-1 Join method is checkboxes, not radios.** The real field holds more than one choice (NOTES open question 2, answered: "any way to join without approval" → the organizer chooses). The canvas drew radios. Built as Open Social's own checkboxes. **Decided 11-26 (laptop lead): (a).** Checked in the installed source: widget `options_buttons`, cardinality -1.
- **NC-2 Active tab underline** is the theme's teal, the canvas draws it dark (shared frame; theme wins, same as the 50 contract).
- **NC-3 (OPEN C-Q1, for the laptop lead)** "Decision rules" on screen 3 is drawn as a link in the exact state where the organizer is not yet among the people who decide; the new-decision page refuses anyone not on the list. ANSWER Q2 says: the line shows without a link until they are on the list. That makes screen 3 differ from the canvas (no link). **Decided 11-26 (laptop lead): (a)**, no link until the organizer is on the list; named change.

## Plan lines corrected to the canvas (this contract's corrections)

| Plan line | Was | Corrected to | Why |
|---|---|---|---|
| 47-02 must_haves, Screen 3 | "the panel reads the definition sentence and 'Anyone can join…'" | the panel reads **"No decisions yet"**, the definition sentence and "Anyone can join…" | canvas screen 3 has the h3 |
| 47-02 must_haves, Screen 3 / task 3 | rows: checkbox, name, "(you)", "Organizer" | rows: checkbox, **the member's picture**, name, "(you)", "Organizer" right-aligned muted | canvas `.pic` per row |
| 47-02 task 1 | "Add 1 people"/"Add 1 person" per Q8 | "Add 1 person" (singular), "Add @count people" (plural) | Q8 answered; canvas "Add 3 people" |
| 47-02 task 2 | new `reader_line` variable declared in the theme hook | the reading line already exists on main as `reads_line` with the canvas sentence; task 2 keeps it and adds nothing | built by the in-flight branch |
| 47-02 task 2 / must_haves | "Decision rules" line "under the box (organizer) and under the register for people who may propose" | on screen 3 only under the box (CANVAS); under the register for proposers is N2 (DRAFT, named) | canvas draws it once |
| 47-03 must_haves, Screen 1 | "group's edit page" (straight ') | "group’s edit page" (curly ’) | canvas character |
| 47-03 must_haves, Screen 1 | preview lines as plain text | "A general group starts with" / "A house starts with" in bold, the rest plain | canvas `<b>` |
| 47-03 task 3 | "the kind radios (with per-option description)" | radios drawn as **bordered option cards**, the selected one teal-bordered and tinted; needs a stylesheet in `localnodes_group_setup` (var() only) and the design-tokens gate | canvas `.kind` / `.kind.on` |
| 47-03 task 3 | preview containers | a box with a primary left rule on the theme's light panel tint, "▸ What are the rules?" as its `details` summary | canvas `.preview` |
| 47-03 task 3 | (not said) | on desktop the page title sits at the top of the left column; on phone above the first card | canvas create layout |
| 47-02 must_haves, N4 member | "a member reads Q3's sentence" (contract draft said screen 2's) | Q3's "In this group, the organizer chooses who decides." | screen 2's "Nobody has been chosen yet." is untrue for an emptied list |
| 47-02 files_modified | no stylesheet | `css/first-list.css` + `stylesheet_pairs.mjs` | the white card and people rows are not theme parts |
| 47-03 files_modified | no stylesheet | `css/group-kind.css` + `stylesheet_pairs.mjs` | option cards and preview box |
| 47-05 must_haves, look line | "against a neighbouring page of the same kind (a group tab against the Fund tab; Create a group against the group edit page)" | A and C rows against their canvas screen (as the plan's own `<canvas_screens>` says); a neighbouring page only for N rows | canvas is the acceptance test |

## Overlap with phase 50 (its canvas is not yet approved)

- Phase 50's screen 20 ("The people who decide", `/group/{g}/decisions/roster`) draws the list page whose words 47-02 t6 changes (50-DIFFERENCES 20.1: NEWER 47-02 t6). 47 builds only the words; 50-07 builds that page's layout.
- Phase 50's screen 3 ("Propose a change to the rules") is the page N6 lands on; 47 builds only the preset (50-DIFFERENCES 3.6).
- Phase 50 rows 2.2, 4.9, 5.2, 7.3, 11.1, 14.1 are 47-02 t7's strings. Row 14.1 notes 47's draft ("Everyone who decides on it agreed, so it closed early.") differs from 50's canvas draft ("All 12 people who decide on it agreed. …"). 47 builds its own drafted string (laptop lead's table) and says so.

## UI Considerations

From the flow's step 9.5 probe (`ui-consideration-probe.cjs`, run 11-26 on five elements; 33 applicable, 0 unclassified). Resolved by the lane in the flow's `--auto` form (an Orca worker may not use a local question prompt). **S** = Specify (a truth the tests pin), **B** = Backstop (the walk's look line / a screenshot), **D** = Dismiss with reason.

| Element | Category | Resolution |
|---|---|---|
| E1 Create a group | loading | D: a plain server form; no async load. The preview follows the kind in the browser with no request. |
| E1 | error | S: Open Social's own field errors (Title required) as they are; the kind radios always hold a value (General default), so the kind has no error. A refused House set-up after save shows nothing new (47-03 t3) and cron finishes it. |
| E1 | long-text | B: a long title or description wraps inside its card at 390 (walk phone shot). |
| E2 Member's empty state | empty / populated | S: empty = screen 2; populated (decisions exist) = the built register, the who-decides sentence above it (N3/N4 words). |
| E2 | loading / error / partial / overflow / zero-one-many | D: server-rendered text, no async, no list. |
| E2 | long-text | B: a long group name in the header wraps (theme). |
| E3 Organizer's first list | empty | S: the box never shows with zero members (the organizer is always a member); with only the organizer, one ticked row, no "Showing" line, "Add 1 person". |
| E3 | zero-one-many | S: 1 → "Add 1 person"; n → "Add n people"; ≤5 members → no "Showing 5 of N members." line and no "Show all"; >5 → the line and the link. |
| E3 | partial / overflow | S: 5 rows then "Show all"; without JS `?all=1` lists all; with JS it reveals the rest in place keeping ticks (FirstListLiveTest). Very many members: the full list scrolls with the page, no inner scroll. |
| E3 | populated | S: after the first list the box is gone and "Propose a decision" shows (N2). |
| E3 | error | S: unticking everyone saves the organizer alone (no message); a stale page reloads and shows the list as it now is (Q4); a refusal to a non-organizer changes nothing. |
| E3 | loading | D: one form post; no async. |
| E3 | long-text | B: a long display name wraps beside its avatar; the role word stays right on desktop and wraps under on phone if needed (walk phone shot). |
| E4 Edit page kind | empty / error | S: the current kind is always selected (General when none stored). |
| E4 | loading / partial / overflow | D: two radios, server form. |
| E4 | long-text | D: fixed words only. |
| E5 List page words | empty / populated / zero-one-many | S: words only in this phase (47-02 t6); the page's states are the built ones. |
| E5 | error | S: "Say why this change is made." on a missing reason; the two refusals as decided. |
| E5 | loading / partial / overflow / long-text | D: words-only change; layout is phase 50-07's. |

## Checker Sign-Off

- [x] Dimension 1 Copywriting (FLAG answered: captions copied word for word; "Save" kept as Open Social's and drawn)
- [x] Dimension 2 Visuals (FLAG answered: focal point per screen)
- [x] Dimension 3 Color
- [x] Dimension 4 Typography (FLAG answered by the theme: real sources cited, panel h3 17px as built)
- [x] Dimension 5 Spacing
- [x] Dimension 6 Registry Safety
- [x] Dimension 7 Inventory Provenance

**Approval:** gsd-ui-checker 2026-11-26: "VERDICT: APPROVED (Dimensions 1, 2 and 4 flagged, no blocks)"; flags answered above without a new scale.
