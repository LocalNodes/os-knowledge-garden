---
phase: "50"
slug: "the-decisions-pages-match-what-was-approved"
workstream: v4
status: draft
shadcn_initialized: false
preset: none
created: "2026-11-26"
source: "house-decisions-canvas-1126/index.html (screens 1 to 26), with 50-CANVAS-WORDS.json, NOTES.md, 50-DIFFERENCES.md, 50-QUESTIONS.md"
---

# Phase 50: UI design contract for the decisions pages, taken from the approved canvas

**GATE: No build before the owner has looked at house-decisions-canvas-1126.**

> This contract is copied from the canvas file `house-decisions-canvas-1126/index.html`, one screen at a time: its words, controls and states. Nothing on these pages is designed here.
>
> **Where something wins:**
> - Where this contract and the canvas differ, the canvas wins.
> - Where this contract and an owner's answer differ, the answer wins.
>
> **Answers change the canvas, not this contract.** An answer to a draft word changes that word's `D(...)` to `C(...)` in index.html and regenerates `50-CANVAS-WORDS.json` (50-QUESTIONS.md, "an answer changes a line, not a plan").
>
> **How each word is tagged:**
> - **APPROVED 11-12:** `A()` in the canvas, unchanged since the owner's 11-12 approval (D13).
> - **RULING <by>:** `C()` in the canvas. A ruling changed the word; `<by>` is the canvas's own tag, copied as written.
> - **DRAFT:** `D()` in the canvas. The word had to change and no ruling gives it. Build it as drawn (working answer 2). It stays `held` in the JSON, and tests do not pin it until the owner answers.
> - **REMOVED:** `X()` or `TL()` in the canvas. It is not on the page, and tests assert that it is absent.
>
> **Sample content:** `V()` content (titles, names, dates, comments) is shown as a placeholder such as `<title>`. Numbers, dates, names and "Willow House" inside a tagged word are the canvas's seeded example; the page puts in its own values (50-01 t1: such a word is not `fixed`).
>
> **Copying the words:** every string below is copied from the canvas source with its characters as they are (’ “ ” — · …). Do not straighten quotes and do not paraphrase.

---

## Design System

| Property | Value |
|----------|-------|
| Tool | none (Drupal / Open Social; no component library, no `components.json`) |
| Preset | not applicable |
| Component library | none. The parts used are those of the site's theme, socialblue (Open Social), with the LocalNodes tokens and overrides. |
| Theme source | `html/modules/custom/localnodes_platform/css/ln-tokens.css` (generated from `tokens/localnodes.tokens.json` by `scripts/tokens/build_tokens.mjs`), `css/ln-overrides.css` (WCAG AA re-points, var() only) and `css/ln-app-look.css` (group header and tabs). The brief's `html/themes/custom/` does not exist in this worktree; `html/themes/` holds only README.txt. |
| Icon library | the theme's own icons (the group header's gear, the top bar's plus, people, bell). No icon is added by this phase. |
| Font | Montserrat, through `--ln-font-sans: 'Montserrat', system-ui, sans-serif` (the canvas loads the same files from `fonts/`) |
| Palette | teal `#0f766e` (BRAND.md, the owner, 2026-11-12: the landing page's teal replaces B). The 25.3 contract's blue `#176c93` is superseded and is not used. |

**Finding: no plan lists a stylesheet.** None of 50-01 to 50-08 has a CSS file in `files_modified`. Some drawn looks may need styling that socialblue does not give by itself:
- the role word on the right of each row (screen 20);
- the timeline's left rule (17);
- the two-column facts list (21);
- one badge look for every state (1, 4 to 15);
- full-width primary buttons on phone.

This is a gap, listed as P9 under "Plans that disagree".
- **Where CSS is needed:** it is var()-only from the ln tokens, in a module library. That is the rule for `ln-overrides.css`, which holds no colour literal.
- **The canvas's pixel values** (h2 at 30px/500, padding 22px 76px 82px, and so on) are a drawing of the theme, not new tokens. They are not copied.
- **A difference in look** between the built page and the canvas picture goes through the walk's "look required" step (50-08). It is fixed with theme parts or tokens, or NAMED.

**Component Inventory:** omitted (Tool: none). The theme parts used are listed under "Theme parts" below. That is not an enumerated package inventory.

### Theme parts (existing, used as they are)

**What is checked here:**
- socialblue itself is not in this worktree.
- The class names below are the ones our custom modules already use. A grep under `html/modules/custom` (2026-11-26) found:
  - `btn-primary` in 15 files;
  - `btn-default` in 13;
  - `class="card` in 6;
  - `form-control` in 3;
  - `badge-info` in 2.
- `.badge-*`, `.alert-*`, `.has-error` and `.navbar-secondary` are re-pointed in `ln-overrides.css` and `ln-app-look.css`, which were read.
- What socialblue renders around these classes (markup and ARIA) is expected, not checked here.

| Canvas part | Theme part to use | Notes |
|---|---|---|
| top bar, group header, left column card, tabs, footer | Open Social's group page blocks and `.navbar-secondary` tabs (ln-app-look.css) | The frame belongs to the in-flight branch (F1) and to 50-05 t2 (F2), not to a page. In the theme the active tab has a 2px teal underline; the canvas draws it dark. The theme wins: it is the shared frame. |
| `.btn.primary` | socialblue `.btn .btn-primary` (teal fill, white text) | |
| `.btn` | socialblue `.btn .btn-default` (white, grey border) | |
| `.btn.off` (disabled) | `.btn` with the `disabled` attribute | screens 13 and 26 |
| `.state` pill | one badge look for every state, from the theme's existing badge classes (`.badge-info` is the neutral one in ln-overrides.css) | The canvas gives every state the same pill: no green or red per state. The canvas's `#f0f7fb` / `#125574` are not tokens and are not added. |
| `.card2` | socialblue `.card` (white, 1px border, 6 to 8px radius) | the response card (screens 4 and 5) and the change card (screen 20) |
| `.inp`, `.inp.area`, `.inp.sel` | Drupal Form API `textfield`, `textarea`, `select` rendered by socialblue `.form-control` | |
| `.radio`, `.check` | Form API `radios` (each option with `#description`), `checkbox` | |
| `details.sub` | Form API `details` | screen 2 (closed), screen 20 (open) |
| `.list` | a plain list with dividers | screens 1 and 19 |
| `.people` | a bordered list, the name left and the role word right | screen 20 |
| `.timeline` | a list with a left rule, the date line muted | screen 17 |
| `dl.facts` | a definition list, two columns on desktop and one on phone | screen 21 |
| `table.ex` | the site's own table style | screen 23 |
| `.nonauth` | a muted line above a top divider | "This records a decision…" |
| `.hint` | Form API `#description` (muted, 14px) | |
| `.muted` | muted text, `--ln-color-text-muted` | |

---

## Spacing Scale

From `ln-tokens.css`. Every value is a multiple of 4.

| Token | Value | Usage on these pages |
|-------|-------|-------|
| `--ln-space-xs` | 4px | badge padding, label-to-hint gap |
| `--ln-space-sm` | 8px | gap between side-by-side buttons, gap between list line and link |
| `--ln-space-md` | 16px | between fields; phone side padding (the canvas's `.phone .main{padding:0 16px}`) |
| `--ln-space-lg` | 24px | card padding, between blocks |
| `--ln-space-xl` | 32px | the gap between the left column and the main column on desktop (the canvas's `gap:32px`) |
| `--ln-space-2xl` | 48px | before the footer |
| `--ln-space-3xl` | 64px | not used by this phase |

Exceptions: none added by this phase. The frame's own spacing is socialblue's, as it is.

---

## Typography

From `tokens/localnodes.tokens.json`. Four sizes and two weights. The theme's own page-title rule (ln-app-look.css: the group h1 at 1.625rem/600, 1.375rem under 600px) is kept as it is.

| Role | Size | Weight | Line height | Where |
|------|------|--------|-------------|-------|
| Body | 16px | 400 | 1.5 | sentences, list lines, timeline entries |
| Label | 14px | 600 for field labels; 400 for hints, the muted lines, badges and the "Options" text | 1.5 | form labels, `#description`, badges, "Closed: …", role words |
| Heading | 20px | 600 | 1.2 | h3 ("The group’s rule", "Now", "Proposed", "Discussion", "Withdraw this decision", "Change who decides", "Jamie no longer decides"), item titles on the list (600 at body size) |
| Display | 28px | 600 | 1.2 | the page's h2 (the canvas draws it at 30px/500, which is the theme's main-column heading; use the theme's heading, not a new size) |

Weights in use: 400 and 600. The canvas's Montserrat 500 and 700 files only draw the theme's own frame (the stats numbers, the page h2). This phase sets no 500 or 700.

---

## Color

From `ln-tokens.css`.

| Role | Value | Usage |
|------|-------|-------|
| Dominant (60%) | `--ln-color-canvas` #f4f5f4 | page background under the main column (the canvas's `--bg:#f4f4f4`) |
| Secondary (30%) | `--ln-color-surface` #ffffff | group header, tab bar, left-column card, cards, inputs, the people list |
| Accent (10%) | `--ln-color-primary` #0f766e | the reserved list below |
| Text | `--ln-color-text` #27272a; muted `--ln-color-text-muted` #555b57 | body; hints, "Closed: …", role words, the "This records a decision…" line |
| Links | `--ln-color-link` #115e59 | every text link ("Deadline examples", "View history", "Back to Decisions" …) |
| Dividers | `--ln-color-divider` #e2e5e3; control borders `--ln-color-border-control` #828784 | list dividers, the line above "This records a decision…", inputs |
| Footer and top bar | the theme's own (`--ln-color-primary-strong` #134e4a for the footer; the black bar) | frame only |
| Destructive | `--ln-color-danger` #b42318 | **none drawn.** "Withdraw decision", "Stop this person deciding", "Remove a member" and "Leave this group" are plain default buttons or select options on the canvas. Danger colour appears only through the theme's existing form-error style (`.has-error`) on a field that fails. |

**Accent reserved for:**
1. The primary buttons:
   - "Propose a decision" (screen 1);
   - "Propose decision" (2);
   - "Propose this change" (3);
   - "Record my response" (4, 5);
   - "Propose a linked decision" (16);
   - "Save meeting report" (18);
   - "Save this change" (20);
   - "Propose a change to the rules" (22);
   - the theme's own "New post" in the group header.
2. The selected radio's dot (screen 4).
3. The active tab's underline (the theme).
4. The keyboard focus ring (`--ln-color-focus`).

The accent is never used for a badge, a link or a heading.

---

## The two frames

### Group frame (screens 1 to 18 and 20 to 23, 25, 26)

**Desktop 1280, top to bottom:**
1. The black top bar: site name, Home, Explore ▾, "Search or ask a question", the plus, people and bell icons, the avatar.
2. The group header: the group's name (h1), "Access permissions", the "New post" and "Invite" buttons.
3. Two columns:
   - left (362px): the stats card (members, events, topics), "Joined ▾", "See group information";
   - main: the tab bar Stream · About · Events · Quick polls · Fund · Topics · **Decisions** (active), then the page body.
4. The footer.

**Phone 390** (the canvas's inferred phone frame):
- The left column is not shown.
- The top bar keeps the site name and the icons; Home, Explore and search fold away.
- The group header stacks: name 22px, "Access permissions", then the two buttons.
- The tab strip scrolls sideways *inside itself*, with Decisions in view. This is the only sideways scroll allowed.
- The main column has 16px side padding.
- Primary "big" buttons go full width (`.phone .btn.big{display:block}`).
- Two-column fact lists become one column.
- The page itself never scrolls sideways at 390.

**Frame words:**
- They are the theme's and the in-flight branch's, not this phase's. They are not tagged and not pinned.
- On the canvas, "Northside Commons", "Willow House", "12 members · 0 events · 5 topics" and the footer are sample content.

**Who owns the frame:**
- `/group/{g}/decisions*` (F1): NEWER, the in-flight branch `first-decision-on-an-existing-group` (`GroupPageBlocksOverride`, the title and the tab).
- `/decision/{id}` and the pages under it (F2, F3): CLOSE 50-05 t2. The group frame comes in and the round's own tab row (Decision / Respond / Withdraw or replace) goes. The header shows only where the person may see the group.

### Site frame (screens 19 and 24)

- **Layout:** the top bar, then the page title in the left column (desktop) or above the body (phone), then the body, then the footer. There is no group header and there are no tabs.
- **Screen 19:** the notices are not inside one group.
- **Screen 24:** the refused person is not in the group.

---

## Copywriting rules (project and canvas)

1. **No chain or wallet words for visitors (W1).** No "SIWE", "multisig", "chain", "wallet", "Safe", "gas" or "transaction" in any label, sentence or message on these pages. A technical fact may sit only in a "How this works" disclosure, and these pages have none.
2. **The 11-26 words (laptop lead):**
   - Say "the people who decide", "who decides", "Propose a decision", "Propose decision" and "Propose a linked decision".
   - Never say "round", "roster" or "recorded" to a visitor, on any page, button, message, notice or email of this phase.
   - The verb "record" stays where it was approved (working answer 1): "Record a meeting", "Record a meeting decision", "Record my response", "Record an eligibility dispute", "This records a decision…", "Each change records who made it…", "Notices link to the record", "Loading the record", "You can’t read this record", "an accurate report of the meeting record".
3. **Group, not house (R-01).** A group's pages use "group". The house kind keeps only its own role words: "Organizer" / "House member" on the list for a House group, and "Organizer" / "Member" otherwise (working answer 8).
4. **The "does not send a payment" line** ("This records a decision. It does not authorize or send a payment."):
   - It stays on every decision page that pays nobody, wherever the canvas draws it: screens 3 to 18 and 23.
   - It is off the Decisions list (1) and the Propose form (2), and is not drawn on 19 to 22 or 24 to 26.
   - On a decision that pays someone, One Door's box takes its place (NEWER, 44-07).
   - Working answer 5; D20, D26.
5. **Canvas-only links are not on pages** (working answer 11): "Example: before the last person agrees", "See an agreed rule-change example", "Example: access has changed", "View the roster example" and the tag "Fictional result example".
6. **Messages after a save, and refusal or failure messages,** keep the built sentences unless a screen draws them (50-02 t2). A lane may write a new sentence only of that kind, and only if it is plain, true and names nothing (the chief accepts those). The lane lists every such sentence in its report.
   - **This rule does not cover page content.** A page part with no drawn words (a heading, a timeline entry, a list line, the refusal without a group name) is "no approved words; drawing comes first". It is listed under "Pages with no approved screen" and is not written by a lane.

## Copywriting Contract

| Element | Copy | Source |
|---------|------|--------|
| Primary CTA (the list) | "Propose a decision" | screen 1, RULING D32, One Door screen 1 (D26), laptop lead 11-26 |
| Primary CTA (the form) | "Propose decision" | screen 2, RULING One Door screen 2 (D26) |
| Respond CTA | "Record my response" / "Change my response" | screen 4, APPROVED 11-12 |
| Empty state, Decisions page | not this phase's: "Decisions in every group" screens 2 and 3 | NEWER 47-02 (row 1.15) |
| Empty state, notices | "You have no notices." (built, kept) | NAMED 19.4: no approved screen |
| Error state, response save | "Your response wasn’t saved" · "Something went wrong. Your saved response has not changed." · "Try again before the closing time, or return to the decision to check its status." · "Return to the decision" | screen 25 (the last three DRAFT) |
| Refusal | "You can’t read this record" and its two sentences | screen 24 |
| Destructive confirmation | **none drawn.** "Withdraw decision" needs its own "Reason" (screen 16), and "Stop this person deciding" needs a "Reason" (screen 20). No confirm dialog is drawn, so none is added. | screens 16, 20 |

---

## Screens

The order is the canvas's (1 to 26). Each section gives:
- the route;
- the canvas screen id and its pictures (`house-decisions-canvas-1126/NN-<id>-{desktop,phone}.png`), and the clean drawing `index.html?shot=<id>&frame=<desktop|phone>&marks=0`;
- the layout;
- the words;
- the controls;
- the states;
- the disposition.

---

### Screen 1: Decisions, with decisions in it

- **Route:** `/group/{g}/decisions`, as someone who decides, once the group has decisions.
- **Canvas:** `register` · `01-register-desktop.png`, `01-register-phone.png` · 11-12 `#register`.
- **Frame:** group, with Decisions active.
- **Canvas caption:** "The group’s Decisions tab once decisions exist, as someone who decides sees it. (Before the first decision, the approved “Decisions in every group” screens 2 and 3 apply.)"

**Layout, top to bottom (desktop and phone):**
1. h2.
2. The intro sentence.
3. A button row: the primary big "Propose a decision", then the default "Record a meeting".
4. A link row: "Deadline examples".
5. One list. Each item has its title (600 weight), a state badge after the title, and one line under it where drawn.

There are no list headings and no foot line.

**Phone:** the same order. "Propose a decision" goes full width, and "Record a meeting" sits below it.

**Words:**

| Words | Tag |
|---|---|
| Decisions | APPROVED 11-12 |
| Read what the group decided, with its original text and history. | DRAFT |
| Propose a decision | RULING D32, One Door screen 1 (D26), laptop lead 11-26 |
| Record a meeting | APPROVED 11-12 |
| Deadline examples | APPROVED 11-12 |

**The list as drawn, in this order** (the title is `<title>`; badges and lines are APPROVED 11-12 unless marked):

| # | Badge | Line under it |
|---|---|---|
| 1 | Open | 9 of 12 people have responded. |
| 2 | Blocked · still open | An active block prevents agreement. Responses can still change before closing. |
| 3 | Ended · result being worked out (**DRAFT**) | (none drawn) |
| 4 | Agreed | 7 agree · 2 stand aside · 0 blocks · 3 no response · 9 responded; 8 needed |
| 5 | Closed with a block | 7 agree · 0 stand aside · 1 block · 4 no response |
| 6 | Closed without enough responses | 6 agree · 0 stand aside · 0 blocks · 6 no response · 6 responded; 8 needed |
| 7 | Closed without agreement | 0 agree · 8 stand aside · 0 blocks · 4 no response |
| 8 | Withdrawn | 5 agree · 1 stand aside · 1 block |
| 9 | Replaced | 10 agree · 1 stand aside · 1 block |
| 10 | Meeting report | (none drawn) |

The numbers in each line are the seeded example. The page counts its own.

**REMOVED:**
- "House stream" (R-07);
- "This records a decision. It does not authorize or send a payment." (D20, One Door screen 1 (D26)).

**Controls:**

| Control | Kind | Goes to / does | Who sees it | Disabled |
|---|---|---|---|---|
| Propose a decision | primary button (big) | screen 2, `/group/{g}/decisions/new` | someone who decides (caption) | not drawn |
| Record a meeting | default button | screen 18, `/group/{g}/decisions/meeting` | the group's organizers only (canvas aside) | not drawn |
| Deadline examples | link | screen 23, `/group/{g}/decisions/deadlines` | not limited on the canvas | n/a |
| item title | link (the canvas draws bold text; it is a link per 50-03) | that decision's page (screens 4 to 15) or the meeting report's page | anyone who may read that item | n/a |

**States drawn:** populated, with one item in each state above.

**Not drawn here:**
- the empty page and the first list (NEWER 47-02, "Decisions in every group" screens 2 and 3; row 1.15);
- a decision that pays someone: its payment line and state (NEWER One Door screen 1, 44-07 t3; row 1.13). The item keeps an empty slot for it.

**Disposition:**
- **CLOSE 50-03:** 1.1 to 1.11 and 1.14.
- **RULING:** 1.12.
- **HELD:** 1.1 and 1.10.
- **Who sees the Propose button when not deciding:** the canvas does not say. 50-03 hides it from a member who does not decide; that is the plan's proposal.

---

### Screen 2: Propose a decision

- **Route:** `/group/{g}/decisions/new`, with "Everyday decision" chosen.
- **Canvas:** `proposal` · `02-proposal-desktop.png`, `02-proposal-phone.png` · 11-12 `#proposal`.
- **Frame:** group.
- **Canvas caption:** "Someone who decides proposes a decision. Who must respond and for how long come from the group’s rules; the proposer cannot change them."

**Layout, top to bottom:**
1. h2.
2. Intro.
3. Field "What should the group decide?" (one line).
4. Field "Details" (text area).
5. Select "Kind of decision".
6. The closed part "This decision pays someone", with its hint under it.
7. Select "Facilitator".
8. Select "Who can read this?", with its sentence.
9. h3 "The group’s rule".
10. The rule sentence.
11. The share sentence.
12. "Respond by: …".
13. Links "Read the group’s rules" and "See who decides".
14. The confirm tick box.
15. The primary big button "Propose decision".

There is no foot line. The phone keeps the same order, with the button full width.

**Words:**

| Words | Tag |
|---|---|
| Propose a decision | RULING laptop lead 11-26, One Door screen 2 (D26) |
| Describe the decision in your own words. Proposing it keeps this text, its rules and the current list of the people who decide together. | DRAFT (47-02 t7 owns the string; row 2.2 NEWER) |
| What should the group decide? | RULING One Door screen 2 (D26); R-01 |
| Details | APPROVED 11-12 |
| Kind of decision | APPROVED 11-12 |
| Everyday decision | APPROVED 11-12 (the select's value) |
| Options: Everyday decision · Changing the rules | RULING laptop lead 11-26, working answer 4; One Door A6 (D26) |
| This decision pays someone | RULING One Door screen 2 (D26), D20 |
| Open this to name who gets paid and how much. | RULING One Door screen 2 (D26) |
| Facilitator | APPROVED 11-12 |
| Who can read this? | APPROVED 11-12 |
| This group only | RULING R-03, R-12 (the select's value) |
| Options: Public · Whole community · This group only (only what the group allows) | RULING R-03, R-12 |
| This-group-only items can be read by every member of the group. Whole-community items can be read by every signed-in member of the site. Public items can be read by anyone. Only the people who decide on it can respond. | DRAFT |
| The group’s rule | RULING R-01 |
| Rule for everyday decisions: at least 8 of the 12 people who decide must respond within 7 days. Someone must agree, and there must be no blocks. It closes early only if all 12 agree. | DRAFT |
| That is two-thirds of the people who decide, rounded up when the decision opens. Its required number stays the same if the list changes later. | DRAFT |
| Respond by: Nov 18, 2026 at 6:00 PM MST | APPROVED 11-12 (the date is computed) |
| Read the group’s rules | RULING R-01 |
| See who decides | DRAFT |
| I confirm the text, the people who decide, the group’s rule and the closing time. | DRAFT |
| Propose decision | RULING One Door screen 2 (D26) |

**"Options: …" lines:** these are a drawing aid (NOTES: "on the page the options are inside the select"). The words after "Options: " are the select's options, split on " · ".
- "(only what the group allows)" is the canvas's note, not option text (50-01 t1). The reading choices offered are limited to what the group allows.

**Sample:**
- `<title>` in "What should the group decide?";
- `<details>` in "Details";
- `<name>` in Facilitator. The canvas's options are "Options: Avery · Maya", which are sample names; the select lists the group's members (row 2.16).

**REMOVED:**
- "Options: This house only · Whole community" (R-03);
- "This records a decision. It does not authorize or send a payment." (D20, One Door screen 2 (D26)).

**Controls:**

| Control | Kind | Does | Who | Disabled / required |
|---|---|---|---|---|
| What should the group decide? | one-line text field | the decision's title, stored as the first line of the text (row 2.3) | proposer | required (50-04) |
| Details | text area | stored after a blank line | proposer | optional (not marked on the canvas) |
| Kind of decision | select | Everyday decision · Changing the rules; the rule sentence follows the kind chosen | proposer | always has a value |
| This decision pays someone | closed `details` | opened, it is One Door screen 3; not drawn here | proposer | NEWER One Door (44.1-02); rows 2.6 and 2.7 |
| Facilitator | select | names the facilitator | proposer | not drawn |
| Who can read this? | select | the reading choice, limited to what the group allows | proposer | default "This group only" as drawn |
| Read the group’s rules | link | screen 22 | anyone on this page | n/a |
| See who decides | link | screen 20 (members may read it after 50-07, working answer 6) | anyone on this page | n/a |
| I confirm … | checkbox | must be ticked to propose | proposer | required (row 2.11) |
| Propose decision | primary big button | opens the decision; then its page (screen 4) | someone who decides | not drawn |

**States drawn:** the empty form with sample text, the everyday kind, and "This decision pays someone" closed.

**Not drawn:**
- the "Changing the rules" kind chosen (it is screen 3);
- a validation error (use the theme's `.has-error` field style with the error text under its own field);
- "This decision pays someone" opened (One Door screen 3).

**Disposition:**
- **CLOSE 50-04:** 2.1, 2.3, 2.4, 2.8 to 2.13 and 2.15.
- **NEWER:** 2.2, 2.6 and 2.7.
- **Named condition on 2.5:** until One Door's "pays someone" part is on main, the select keeps "Money decision" (otherwise no money decision can be made). After that, a decision saved with that part filled is saved as money and gets the money rule.
- **HELD:** 2.2, 2.9, 2.11 and 2.15.

---

### Screen 3: Propose a change to the rules

- **Route:** `/group/{g}/decisions/new?type=rule_change`. The preset comes from "Decision rules" on the Decisions page (47-02 t4) and from "Propose a change to the rules" (screen 22).
- **Canvas:** `rule-change` · `03-rule-change-desktop.png`, `03-rule-change-phone.png` · 11-12 `#rule-change`.
- **Frame:** group.
- **Canvas caption:** "A change to the rules is itself a decision. “Decision rules” on the Decisions page opens this, with the rules filled in to edit (Decisions in every group, screen 3)."

**Layout, top to bottom:**
1. h2.
2. Intro.
3. h3 "Now", then two sentences.
4. h3 "Proposed", then two sentences.
5. Text area "Why change these rules?".
6. The change's own rule sentence.
7. A line with "Respond by: …" · "See who decides".
8. Select "Who can read this?", with its sentence.
9. The primary big button "Propose this change".
10. The foot line.

**Not drawn on this screen:**
- a title field (row 3.3, N1);
- the kind select;
- Facilitator;
- the confirm tick box;
- "Read the group’s rules".

**Words:**

| Words | Tag |
|---|---|
| Change our group’s rules | RULING R-01 |
| Here are the rules we have now and the changes proposed. If this passes, the new rules apply to new decisions. Decisions already open keep their original rules. | APPROVED 11-12 |
| Now | APPROVED 11-12 |
| Everyday and money decisions — now: At least two-thirds of the people who decide on it must respond within 7 days. Someone must agree, and there must be no blocks. Only everyone agreeing closes it early. | DRAFT |
| Changing the rules — now: At least two-thirds of the people who decide on it must respond within 14 days. Someone must agree, and there must be no blocks. Only everyone agreeing closes it early. | DRAFT |
| Proposed | APPROVED 11-12 |
| Everyday and money decisions — proposed: Every one of the people who decide on it must respond within 7 days. Someone must agree, and there must be no blocks. Only everyone agreeing closes it early. | DRAFT |
| Changing the rules — proposed: Every one of the people who decide on it must respond within 14 days. Someone must agree, and there must be no blocks. Only everyone agreeing closes it early. | DRAFT |
| Why change these rules? | APPROVED 11-12 |
| This change needs at least 8 of the 12 people who decide on it to respond within 14 days, with someone agreeing and no blocks. It closes early only if all 12 agree. | DRAFT |
| Respond by: Nov 25, 2026 at 6:00 PM MST | APPROVED 11-12 (the date is computed) |
| See who decides | DRAFT |
| Who can read this? | APPROVED 11-12 |
| This group only | RULING R-03, R-12 |
| Options: Public · Whole community · This group only (only what the group allows) | RULING R-03, R-12 |
| This-group-only items can be read by every member of the group. Whole-community items can be read by every signed-in member of the site. Public items can be read by anyone. Only the people who decide on it can respond. | DRAFT |
| Propose this change | APPROVED 11-12 |
| This records a decision. It does not authorize or send a payment. | APPROVED 11-12 (kept on this page) |

**Sample:** `<reason>` in "Why change these rules?".

**REMOVED:**
- "Options: This house only · Whole community" (R-03);
- "See an agreed rule-change example" (canvas link, not on the page (working answer 11)).

**Controls:**

| Control | Kind | Does | Who |
|---|---|---|---|
| proposed-rule number fields | number fields under "Proposed" | edit the proposed rules; the "Proposed" sentences follow them (no-JS: on preview) | proposer. **Not drawn.** They are kept by RULING D32 ("with the rules filled in to edit"). Their labels have no approved words: NAMED 3.2, built labels kept and listed. |
| Why change these rules? | text area | the decision's text | proposer |
| See who decides | link | screen 20 | anyone on this page |
| Who can read this? | select | as on screen 2 | proposer |
| Propose this change | primary big button | opens the rule-change decision | someone who decides |

**States drawn:** the form filled with a proposed change (everyone must respond).

**Disposition:**
- **CLOSE 50-04 t4:** 3.1, 3.4 and 3.5.
- **RULING plus NAMED:** 3.2.
- **CLOSE plus NAMED:** 3.3. The stored title is the heading "Change our group’s rules" (N1, recommended).
- **NEWER:** 3.6 (47-02 t4).

---

### Screen 4: An open decision: respond

- **Route:** `/decision/{id}`, open, as someone who decides. `/decision/{id}/respond` redirects here (row 4.1).
- **Canvas:** `respond` · `04-respond-desktop.png`, `04-respond-phone.png` · 11-12 `#respond`.
- **Frame:** group, with Decisions active (F2, F3: no Decision / Respond / Withdraw tab row).
- **Canvas caption:** "Someone who decides reads the open decision, responds and joins the discussion."

**Layout, top to bottom:**
1. h2 `<title>`.
2. Badge.
3. `<details>`.
4. Muted line "Facilitator: `<name>` · `<who can read>`".
5. The counts line.
6. The response card:
   - "Your response";
   - three radios, each with its bold label and a line under it;
   - the label "Explain your response or suggest an alternative" with "Optional";
   - a text area;
   - the hint;
   - the buttons "Record my response" (primary) and "Change my response" (default).
7. The closes-early sentence.
8. h3 "Discussion".
9. The comments (`<name>` `<comment>`).
10. The label "Add to the discussion", a text area, and the default button "Post comment".
11. Links "Replace or withdraw" and "View history".
12. The foot line.

**Phone:** the same order. The card is full width, and each radio's line wraps under its label.

**Words:**

| Words | Tag |
|---|---|
| Open · ends Nov 18 at 6:00 PM MST | APPROVED 11-12 (the date is the decision's) |
| Facilitator: | APPROVED 11-12 |
| This group only | RULING R-12 (the decision's reading choice) |
| Responded: 9 of 12 · Needed: 8 · Agreed: 7 · Standing aside: 2 · Blocking: 0 · No response: 3 | APPROVED 11-12 (the counts vary) |
| Your response | APPROVED 11-12 |
| Agree | APPROVED 11-12 |
| I support this proposal. | APPROVED 11-12 |
| Stand aside | APPROVED 11-12 |
| I can let it go ahead, without supporting it. | APPROVED 11-12 |
| Block | APPROVED 11-12 |
| This stops agreement while my block is active. I need to say why. | APPROVED 11-12 |
| Explain your response or suggest an alternative | APPROVED 11-12 |
| Optional | APPROVED 11-12 |
| A block needs a reason, so the group knows what to work on. If the proposal goes against a group agreement, name it. A stand-aside counts as taking part, not agreement. No response is not consent. | RULING R-01 |
| Record my response | APPROVED 11-12 |
| Change my response | APPROVED 11-12 |
| Responses can change while the decision is open. It closes early only if everyone who decides on it agrees. Otherwise, it stays open until the deadline. | DRAFT (47-02 t7 owns the string; row 4.9 NEWER) |
| Discussion | APPROVED 11-12 |
| Add to the discussion | APPROVED 11-12 |
| Post comment | APPROVED 11-12 |
| Replace or withdraw | APPROVED 11-12 |
| View history | APPROVED 11-12 |
| This records a decision. It does not authorize or send a payment. | APPROVED 11-12 |

**REMOVED:**
- "Paying for it needs its own payment vote in the Fund." (D20 (sample text));
- "Example: before the last person agrees" (canvas link, not on the page (working answer 11)).

**Controls:**

| Control | Kind | Does | Who | Disabled / required |
|---|---|---|---|---|
| Agree / Stand aside / Block | radios, each with its `#description` line | the response | someone who decides | required to save |
| Explain your response or suggest an alternative | text area, marked "Optional" | the reason | the same | optional, but a Block needs a reason (the hint; the built refusal sentence is kept) |
| Record my response | primary button | saves; back to this page | the same | n/a |
| Change my response | default button | the same form with the person's answer preselected | the same | see "Plans that disagree" (P4) |
| Add to the discussion / Post comment | text area and default button | posts a comment | members of the group only (D30; canvas aside) | read-only once closed (43's access) |
| Replace or withdraw | link | screen 16 | screen 16 limits use to the proposer or the facilitator. Whether the link shows to others is not drawn. | n/a |
| View history | link | screen 17, `/decision/{id}/history` | whoever reads the decision | n/a |

**States drawn:** open; this person has not saved (the drawing has Block chosen and the reason empty); one comment.

**Not drawn, and how it is kept:**
- **The names-and-answers list:** kept under the card for members of the group (RULING D25; NAMED 4.5). "Earlier responses" moves to screen 17.
- **A member who does not decide, an outsider, someone signed out:** no approved screen. No names or reasons go to non-members (D29).
- **A decision that pays someone:** One Door screen 11's box (NEWER 44-07; row 4.12).
- **The discussion before phase 43 merges:** NAMED fallback, "the discussion is on the proposal's page (43)" (row 4.10).

**Disposition:**
- **CLOSE 50-05 t2 and t3:** 4.1 to 4.4 and 4.6 to 4.8.
- **CLOSE 50-05 t5, after 43:** 4.10.
- **CLOSE 50-05 t2 and 50-06 t1:** 4.11.
- **NEWER:** 4.9 and 4.12.

---

### Screen 5: Before the last person agrees

- **Route:** `/decision/{id}`, open, when everyone else who decides has agreed and this person has not responded.
- **Canvas:** `last-response` · `05-last-response-desktop.png`, `05-last-response-phone.png` · 11-12 `#last-response`.
- **Frame:** group.
- **Canvas caption:** "Everyone else who decides has agreed. The page says, before the last person answers, that agreeing closes the decision."

**Layout as drawn:**
1. h2 `<title>` (working answer 7).
2. The sentence.
3. The response card:
   - "Your response";
   - the radios Agree, Stand aside and Block, drawn **without** their lines;
   - the bold sentence;
   - the label "Explain your response or suggest an alternative", drawn **without** "Optional";
   - a text area;
   - "Record my response" only.
4. The foot line.

**Not drawn on this screen:** the badge, the details, the facilitator line, the counts, the hint, "Change my response", the discussion and the links.

**Words:**

| Words | Tag |
|---|---|
| 11 of the 12 people who decide on it have agreed. You have not responded yet. | DRAFT |
| Your response | APPROVED 11-12 |
| Agree | APPROVED 11-12 |
| Stand aside | APPROVED 11-12 |
| Block | APPROVED 11-12 |
| Everyone else who decides on it has agreed. If you agree, it will close and everyone’s responses will be final. | DRAFT (bold, inside the card; 47-02 t7 owns the words; row 5.2 NEWER) |
| Explain your response or suggest an alternative | APPROVED 11-12 |
| Record my response | APPROVED 11-12 |
| This records a decision. It does not authorize or send a payment. | APPROVED 11-12 |

**REMOVED:** "Before the last person agrees" (the 11-12 heading named the example; the page shows the decision’s title (working answer 7)).

**Controls:** as on screen 4: the radios and "Record my response". Saving Agree here closes the decision (screen 14).

**Disposition:**
- **CLOSE 50-05 t3:** 5.1 (HELD).
- **NEWER for the words, CLOSE for the place:** 5.2.
- **The parts drawn without:** see P3 under "Plans that disagree".

---

### Screen 6: Blocked, still open

- **Route:** `/decision/{id}`, open, with an active block.
- **Canvas:** `live-blocked` · `06-live-blocked-desktop.png`, `06-live-blocked-phone.png` · 11-12 `#live-blocked`.
- **Frame:** group.
- **Canvas caption:** "An active block stops agreement while the decision stays open."

**Layout:**
1. h2 `<title>`.
2. Badge.
3. The sentence.
4. The short counts line.
5. The active block, as "`<name>`: “`<reason>`”" (the name bold).
6. Links "Work on a replacement" and "Respond or change response".
7. The foot line.

**Not drawn:** the response card, the details, the facilitator line and the discussion.

**Words:**

| Words | Tag |
|---|---|
| Blocked · still open | APPROVED 11-12 |
| One active block prevents agreement. The decision stays open until Nov 18 at 6:00 PM MST. | DRAFT (the date is the deadline) |
| 10 agree · 0 stand aside · 1 block · 1 awaiting response | APPROVED 11-12 (the counts vary) |
| Work on a replacement | APPROVED 11-12 |
| Respond or change response | APPROVED 11-12 |
| This records a decision. It does not authorize or send a payment. | APPROVED 11-12 |

**Controls:**

| Control | Kind | Goes to | Who |
|---|---|---|---|
| Work on a replacement | link | screen 16 | the proposer or the facilitator (row 6.4) |
| Respond or change response | link | the response card on this decision's page (see P3) | someone who decides |

**The block's reason** shows to members of the group only (D25; row 6.3).

**Disposition:**
- **CLOSE 50-05 t4:** 6.1 to 6.4.
- **HELD:** 6.1.

---

### Screens 7 to 15: results

- **Route:** `/decision/{id}`, closed. Frame: group.
- **Common layout (drawn by the canvas's `result()` on screens 7 to 12):**
  1. h2 `<title>`.
  2. The state badge.
  3. The reason sentence.
  4. The counts.
  5. The muted closed line(s).
  6. The links row.
  7. The foot line.
- **Screens 13, 14 and 15** are drawn on their own, and they differ. Each is given in full below.
- **Do not build one layout for all nine;** see P1.

#### Screen 7: Agreed at the deadline

- **Canvas:** `agreed` · `07-agreed-desktop.png`, `07-agreed-phone.png` · 11-12 `#agreed`.
- **Caption:** "The result: the outcome, its reason, the counts and the deadline (D8)."

**Words:**

| Words | Tag |
|---|---|
| Agreed | APPROVED 11-12 (badge) |
| At the deadline, 9 people had responded: someone agreed and no block remained. Three people did not respond. | APPROVED 11-12 (the numbers vary: "Three" is in words up to ten and in digits after, per 50-05 t4) |
| Responded: 9 of 12 · Needed: 8 · Agreed: 7 · Standing aside: 2 · Blocking: 0 · No response: 3 | APPROVED 11-12 |
| Closed: Nov 18, 2026 at 6:00 PM MST | APPROVED 11-12 (first muted line) |
| Original deadline: Nov 18, 2026 at 6:00 PM MST | APPROVED 11-12 (second muted line) |
| people who decide on it: 12 | DRAFT (after " · " on the second muted line; 47-02 t7 owns it, row 7.3 NEWER) |
| View original text and history | APPROVED 11-12 |
| Propose a linked decision | DRAFT |
| Back to Decisions | RULING early-agreed screen (approved 11-12) words it so |
| This records a decision. It does not authorize or send a payment. | APPROVED 11-12 |

**REMOVED (D20):**
- "A payment for this decision needs separate approval in the Fund.";
- "See the linked payment in the Fund".

**Controls (links):**
- "View original text and history" goes to screen 17.
- "Propose a linked decision" goes to screen 2 with the title and details filled in (`?from=<id>`, 50-05 t4). Only someone who may read the decision gets the text.
- "Back to Decisions" goes to screen 1.

**A decision that pays someone:** One Door screens 12 and 16 (NEWER 44-07).

**Disposition:**
- **CLOSE 50-05 t4:** 7.1, 7.2, 7.4 and 7.6. "Responses are final." is no longer its own line.
- **NEWER:** 7.3.
- **RULING:** 7.5.

#### Screen 8: Closed with a block

- **Canvas:** `closed_blocked` · `08-closed_blocked-desktop.png`, `08-closed_blocked-phone.png` · 11-12 `#closed_blocked`.
- **Caption:** "Not agreed: a block remained."

| Words | Tag |
|---|---|
| Closed with a block | APPROVED 11-12 |
| Not agreed. A block remained, although enough people responded. | APPROVED 11-12 |
| Responded: 8 of 12 · Needed: 8 · Agreed: 7 · Standing aside: 0 · Blocking: 1 · No response: 4 | APPROVED 11-12 |
| Closed: Nov 18, 2026 at 6:00 PM MST | APPROVED 11-12 |
| Original deadline: Nov 18, 2026 at 6:00 PM MST | APPROVED 11-12 |
| people who decide on it: 12 | DRAFT |
| View original text and history | APPROVED 11-12 |
| Propose a linked decision | DRAFT |
| Back to Decisions | RULING early-agreed screen (approved 11-12) words it so |
| This records a decision. It does not authorize or send a payment. | APPROVED 11-12 |

**Variant with no approved screen:** closed with a block when *too few* responded. The built sentence stays (NAMED, row 8.1).

#### Screen 9: Closed without enough responses

- **Canvas:** `closed_participation` · `09-closed_participation-desktop.png`, `09-closed_participation-phone.png` · 11-12 `#closed_participation`.
- **Caption:** "Not agreed: too few people responded."

| Words | Tag |
|---|---|
| Closed without enough responses | APPROVED 11-12 |
| Not agreed. Only 6 people responded; 8 were needed. | APPROVED 11-12 |
| Responded: 6 of 12 · Needed: 8 · Agreed: 6 · Standing aside: 0 · Blocking: 0 · No response: 6 | APPROVED 11-12 |
| Closed: Nov 18, 2026 at 6:00 PM MST | APPROVED 11-12 |
| Original deadline: Nov 18, 2026 at 6:00 PM MST | APPROVED 11-12 |
| people who decide on it: 12 | DRAFT |
| View original text and history | APPROVED 11-12 |
| Propose a linked decision | DRAFT |
| Back to Decisions | RULING early-agreed screen (approved 11-12) words it so |
| This records a decision. It does not authorize or send a payment. | APPROVED 11-12 |

#### Screen 10: Closed without agreement

- **Canvas:** `closed_no_agree` · `10-closed_no_agree-desktop.png`, `10-closed_no_agree-phone.png` · 11-12 `#closed_no_agree`.
- **Caption:** "Not agreed: nobody agreed."

| Words | Tag |
|---|---|
| Closed without agreement | APPROVED 11-12 |
| Not agreed. Enough people responded, but no one agreed. Standing aside is not agreement. | APPROVED 11-12 |
| Responded: 8 of 12 · Needed: 8 · Agreed: 0 · Standing aside: 8 · Blocking: 0 · No response: 4 | APPROVED 11-12 |
| Closed: Nov 18, 2026 at 6:00 PM MST | APPROVED 11-12 |
| Original deadline: Nov 18, 2026 at 6:00 PM MST | APPROVED 11-12 |
| people who decide on it: 12 | DRAFT |
| View original text and history | APPROVED 11-12 |
| Propose a linked decision | DRAFT |
| Back to Decisions | RULING early-agreed screen (approved 11-12) words it so |
| This records a decision. It does not authorize or send a payment. | APPROVED 11-12 |

#### Screen 11: Withdrawn

- **Canvas:** `withdrawn` · `11-withdrawn-desktop.png`, `11-withdrawn-phone.png` · 11-12 `#withdrawn`.
- **Caption:** "Someone who decided on it stopped deciding while it was open, so it was withdrawn."
- **Differs from 7 to 10:**
  - the counts are in the short form;
  - there is **one** muted line, "Closed <date>" with **no colon** and **no "Original deadline"**.

| Words | Tag |
|---|---|
| Withdrawn | APPROVED 11-12 |
| Jamie stopped deciding while the decision was open. The decision was withdrawn; Jamie’s block remains in its history. | DRAFT ("Jamie" is the person, read from the list's history; members only, and others read 47's sentence; row 11.1) |
| 5 agree · 1 stand aside · 1 block | APPROVED 11-12 |
| Closed Nov 18, 2026 at 6:00 PM MST | APPROVED 11-12 |
| people who decide on it: 12 | DRAFT (after " · " on the same line) |
| View original text and history | APPROVED 11-12 |
| Propose a linked decision | DRAFT |
| Back to Decisions | RULING early-agreed screen (approved 11-12) words it so |
| This records a decision. It does not authorize or send a payment. | APPROVED 11-12 |

**No approved screen:**
- **Withdrawn by the proposer or the facilitator:** the built sentence stays (NAMED 11.2).
- **"Reason given: …":** moves to screen 17 (row 11.3).

#### Screen 12: Replaced

- **Canvas:** `replaced` · `12-replaced-desktop.png`, `12-replaced-phone.png` · 11-12 `#replaced`.
- **Caption:** "New text means a new linked decision; the old text and its block stay."
- **Muted line:** the same form as screen 11.

| Words | Tag |
|---|---|
| Replaced | APPROVED 11-12 |
| New text needs a new decision with fresh responses. The old text and block stay here. | DRAFT |
| 10 agree · 1 stand aside · 1 block | APPROVED 11-12 |
| Closed Nov 18, 2026 at 6:00 PM MST | APPROVED 11-12 |
| people who decide on it: 12 | DRAFT |
| View original text and history | APPROVED 11-12 |
| Propose a linked decision | DRAFT |
| Back to Decisions | RULING early-agreed screen (approved 11-12) words it so |
| This records a decision. It does not authorize or send a payment. | APPROVED 11-12 |

The built "This round replaces an earlier one. View linked round" and "A linked new round replaced this one." leave this page. The link to the other decision is on screen 17 (row 12.2).

#### Screen 13: Ended, result on its way

- **Canvas:** `ended_pending` · `13-ended_pending-desktop.png`, `13-ended_pending-phone.png` · 11-12 `#ended_pending`.
- **Caption:** "The deadline has passed and the result is not saved yet. This is not a final result."

**Layout:**
1. h2 `<title>`.
2. Badge.
3. The sentence.
4. The **disabled** button "Responses closed".
5. The not-final sentence.
6. The link "Back to Decisions".
7. The foot line.

**Not drawn:** counts, closed lines, and the other result links.

| Words | Tag |
|---|---|
| Ended · result being worked out | DRAFT (badge) |
| The deadline has passed. Responses are closed while the result is worked out. | DRAFT |
| Responses closed | APPROVED 11-12 (a disabled button) |
| This is not a final result. Check this page again shortly. | APPROVED 11-12 |
| Back to Decisions | RULING early-agreed screen (approved 11-12) words it so |
| This records a decision. It does not authorize or send a payment. | APPROVED 11-12 |

**Controls:** "Responses closed" is a `disabled` button with no action. Screen readers get it as disabled.

#### Screen 14: Agreed early: everyone agreed

- **Canvas:** `early-agreed` · `14-early-agreed-desktop.png`, `14-early-agreed-phone.png` · 11-12 `#early-agreed`.
- **Caption:** "The last Agree closes it at once; responses are final."

**Layout:**
1. h2 `<title>` (working answer 7).
2. The badge "Agreed".
3. The sentence.
4. The counts.
5. Muted "Closed: …" / "Original deadline: …", with **no** "people who decide on it".
6. The link "Back to Decisions" **only**.
7. The foot line.

| Words | Tag |
|---|---|
| Agreed | RULING laptop lead 11-26, working answer 7 |
| All 12 people who decide on it agreed. The decision closed when the last Agree was saved. Its responses are final. | DRAFT (row 14.1; 47-02 t7 drafts it differently, and the canvas wins once answered) |
| Responded: 12 of 12 · Needed: 8 · Agreed: 12 · Standing aside: 0 · Blocking: 0 · No response: 0 | APPROVED 11-12 |
| Closed: Nov 16, 2026 at 2:10 PM MST | APPROVED 11-12 |
| Original deadline: Nov 18, 2026 at 6:00 PM MST | APPROVED 11-12 |
| Back to Decisions | APPROVED 11-12 |
| This records a decision. It does not authorize or send a payment. | APPROVED 11-12 |

#### Screen 15: Agreed: the group’s rules changed

- **Canvas:** `rules-changed` · `15-rules-changed-desktop.png`, `15-rules-changed-phone.png` · 11-12 `#rules-changed`.
- **Caption:** "A rule change that passed; new rules apply to decisions proposed from then on."

**Layout:**
1. h2 "Agreed — group rules changed". This is the heading. **There is no decision-title h2 and no badge.** Working answer 7 covers screens 5 and 14 only.
2. The sentence.
3. The counts.
4. Muted "Closed: …" / "Original deadline: …", with no "people who decide on it".
5. The link "Read the proposal and its original rules" **only**.
6. The foot line.

| Words | Tag |
|---|---|
| Agreed — group rules changed | RULING R-01 |
| From today, everyday and money decisions need every one of the people who decide on them to respond within 7 days, and changing the rules allows 14 days with everyone responding. Each decision needs someone agreeing and no blocks, and closes early only if everyone agrees. Decisions already open keep the rules they started with. | DRAFT (built from the passed rules) |
| Responded: 9 of 12 · Needed: 8 · Agreed: 7 · Standing aside: 2 · Blocking: 0 · No response: 3 | APPROVED 11-12 |
| Closed: Nov 25, 2026 at 6:00 PM MST | APPROVED 11-12 |
| Original deadline: Nov 25, 2026 at 6:00 PM MST | APPROVED 11-12 |
| Read the proposal and its original rules | APPROVED 11-12 |
| This records a decision. It does not authorize or send a payment. | APPROVED 11-12 |

**REMOVED:** "Fictional result example" (canvas link, not on the page (working answer 11)).

**"Read the proposal and its original rules":** the canvas does not draw its target. The nearest drawn page is screen 17; the plan must name the target.

**No approved screen:** an open rule change keeps its built proposed-rules list (NAMED 15.2).

**Disposition for 7 to 15:**
- **CLOSE 50-05 t4:** 7.1 to 15.1.
- **CLOSE 50-06 t1:** 11.3 and 12.2.
- **HELD:** 7.3, 7.4 (the link word), 11.1, 12.1, 12.2 ("View linked decision", on screen 17), 13.2, 14.1 and 15.1.
- **NAMED:** 8.1's variant, 11.2 and 15.2.

---

### Screen 16: Replace or withdraw

- **Route:** `/decision/{id}/change`, for the proposer or the facilitator, on an open decision.
- **Canvas:** `replace` · `16-replace-desktop.png`, `16-replace-phone.png` · 11-12 `#replace`.
- **Frame:** group.
- **Canvas caption:** "Only the proposer or the facilitator replaces or withdraws an open decision. New text starts a new linked decision."

**Layout, two parts:**
1. h2.
2. Intro.
3. Part one, replace:
   - text area "New proposal text" (`<new text>`);
   - text area "Reason for replacing" (`<reason>`);
   - the primary button "Propose a linked decision".
4. Part two, withdraw:
   - h3 "Withdraw this decision";
   - text area "Reason";
   - the default button "Withdraw decision".
5. The foot sentence.
6. The foot line.

**Words:**

| Words | Tag |
|---|---|
| Replace or withdraw a decision | DRAFT |
| A new text starts a new decision. The earlier text and every response stay in the history. | DRAFT |
| New proposal text | APPROVED 11-12 |
| Reason for replacing | APPROVED 11-12 |
| Propose a linked decision | DRAFT |
| Withdraw this decision | DRAFT |
| Reason | APPROVED 11-12 |
| Withdraw decision | DRAFT |
| Only the proposer or facilitator can replace or withdraw an open decision. Nobody can remove someone else’s response or declare agreement by hand. | DRAFT |
| This records a decision. It does not authorize or send a payment. | APPROVED 11-12 |

**Controls:**

| Control | Kind | Does | Required |
|---|---|---|---|
| New proposal text | text area | the new decision's text | required for replacing only |
| Reason for replacing | text area | kept in the history | required for replacing only |
| Propose a linked decision | primary button | starts a new linked decision and closes this one as Replaced (screen 12); checks only its own fields | n/a |
| Reason (withdraw) | text area | kept in the history | required for withdrawing only |
| Withdraw decision | default button (**not** danger-coloured; no confirm dialog is drawn) | closes this decision as Withdrawn; checks only its own reason | n/a |

**Who:**
- The proposer or the facilitator.
- An organizer who is neither is refused, as drawn (row 16.5; the audit finding is not a fault).

**No approved screen:** the money and rule-change fields when replacing those kinds are kept as built (NAMED 16.4).

**Disposition:**
- **CLOSE 50-02 t2:** 16.1 to 16.3.
- **HELD:** 16.1 and 16.3.

---

### Screen 17: Original text and history

- **Route:** `/decision/{id}/history` (new).
- **Canvas:** `history` · `17-history-desktop.png`, `17-history-phone.png` · 11-12 `#history`.
- **Frame:** group.
- **Canvas caption:** "Every step of a decision, with who, when and the earlier text."

**Layout:**
1. h2.
2. The decision's title in bold (`<title>`).
3. A timeline: each entry has a muted date line (`<date>`) and a sentence under it.
4. Links "View linked decision" and "Back to Decisions".
5. The foot line.

**Words** (the names and quoted reasons are each entry's own):

| Words | Tag |
|---|---|
| Original text and history | APPROVED 11-12 |
| Jordan proposed the decision with 12 people deciding. Avery was named facilitator. | DRAFT (the pattern for the first entry) |
| Jamie blocked: “Keep a quiet space available on the ground floor.” | APPROVED 11-12 (the pattern for a block with its reason) |
| Maya changed from stand aside to agree. The earlier response is retained. | APPROVED 11-12 (the pattern for a changed response) |
| Jordan replaced the text with a linked new decision. The block and old text were retained. | DRAFT (the pattern for a replacement) |
| View linked decision | DRAFT |
| Back to Decisions | RULING early-agreed screen (approved 11-12) words it so |
| This records a decision. It does not authorize or send a payment. | APPROVED 11-12 |

**Entries with no drawn words:** no approved words; drawing comes first. These are:
- withdrawn, with its reason (row 11.3 moves "Reason given: …" here);
- "Earlier responses" (row 4.5);
- the replaced decision's back-link (row 12.2).

Each is listed under "Pages with no approved screen" and in P10.

**Controls:**
- "View linked decision" goes to the predecessor or the successor.
- "Back to Decisions" goes to screen 1.

**Who reads:**
- Whoever reads the decision.
- Names and reasons are shown only as the decision page shows them (D25, D29; row 17.2).

**Disposition:** CLOSE 50-06 t1 (17.1, 17.2).

---

### Screen 18: Record a meeting decision

- **Route:** `/group/{g}/decisions/meeting`, organizers only.
- **Canvas:** `meeting` · `18-meeting-desktop.png`, `18-meeting-phone.png` · 11-12 `#meeting`.
- **Frame:** group.
- **Canvas caption:** "An organizer saves a decision a meeting made: who decided, how, the minutes and who confirmed it (D10). No online responses."

**Layout, top to bottom:**
1. h2.
2. Intro.
3. The fields, in this order:
   1. Decision title;
   2. Meeting date;
   3. Who made the decision?;
   4. Decision method;
   5. Source or minutes;
   6. What was decided?;
   7. Confirmed by;
   8. Who can read this?
4. The tick box.
5. The primary big button "Save meeting report".
6. The muted provenance line.
7. The foot line.

On this screen "Who can read this?" is drawn with no options line and no sentence.

**Words:**

| Words | Tag |
|---|---|
| Record a meeting decision | APPROVED 11-12 |
| Save an attributed report of a decision made in a meeting. This does not create online responses. | APPROVED 11-12 |
| Decision title | APPROVED 11-12 |
| Meeting date | APPROVED 11-12 |
| Who made the decision? | APPROVED 11-12 |
| Decision method | APPROVED 11-12 |
| Source or minutes | APPROVED 11-12 |
| What was decided? | APPROVED 11-12 |
| Confirmed by | APPROVED 11-12 |
| facilitator | APPROVED 11-12 (in the select's value "`<name>` · facilitator"; see NAMED 18.4) |
| Options: Avery · facilitator · Maya · recorder named by the organizer | APPROVED 11-12 (see NAMED 18.4) |
| Who can read this? | RULING R-03 |
| This group only | RULING R-03, R-12 |
| I confirm this is an accurate report of the meeting record. | APPROVED 11-12 |
| Save meeting report | APPROVED 11-12 |
| Human-confirmed meeting report · no online responses collected | APPROVED 11-12 |
| This records a decision. It does not authorize or send a payment. | APPROVED 11-12 |

**Sample:**
- Decision title: `<title>`;
- Meeting date: `<date>` (the canvas has `2026-11-10`);
- Who made the decision?: `<body>`;
- Decision method: `<method>`;
- Source or minutes: `<source>`;
- What was decided?: `<decision>`.

**Controls:**

| Control | Kind | Note |
|---|---|---|
| Decision title, Who made the decision?, Decision method, Source or minutes | one-line text fields | field names unchanged (50-02 t1) |
| Meeting date | date field | |
| What was decided? | text area | |
| Confirmed by | select | **NAMED 18.4 (N2):** names only. No role at a meeting is stored, so "· facilitator" and "· recorder named by the organizer" are not shown. |
| Who can read this? | select | RULING R-03 (row 18.5: built already) |
| I confirm … | checkbox | required |
| Save meeting report | primary big button | saves; goes to the report's page (no approved screen: NAMED 18.6) |

**Disposition:**
- **CLOSE 50-02 t1:** 18.1 to 18.3.
- **NAMED:** 18.4 and 18.6.
- **RULING:** 18.5.

---

### Screen 19: Your notices

- **Route:** `/decision-notices`.
- **Canvas:** `notices` · `19-notices-desktop.png`, `19-notices-phone.png` · 11-12 `#notices`.
- **Frame:** **site** (the title in the left column on desktop, above the body on phone).
- **Canvas caption:** "Each member’s decision notices: short, a link only, no proposal text or counts (D12)."

**Layout:**
1. The title.
2. Intro.
3. A list of notices. Each notice has a bold heading, a line, and the link "Open decision".
4. The belonging sentence.

**Words** ("Willow House" is the notice's group, `<group>`):

| Words | Tag |
|---|---|
| Your notices | APPROVED 11-12 |
| Notices link to the record. They do not include proposal text or response counts. | APPROVED 11-12 |
| A decision was proposed | DRAFT |
| There is a new decision to read in Willow House. | DRAFT |
| Someone blocked a decision | DRAFT |
| A decision needs your attention in Willow House. | DRAFT |
| A decision was withdrawn or replaced | DRAFT |
| A decision has changed in Willow House. | DRAFT |
| A decision has closed | DRAFT |
| Its result is ready to read in Willow House. | DRAFT |
| Open decision | APPROVED 11-12 |
| Notices follow your existing preferences while you belong to the group. After you leave or are removed, its notices stop, even where you can still read a page you wrote. | RULING R-01 |

**REMOVED:** "Example: access has changed" (canvas link, not on the page (working answer 11)).

**The email:** the four heading-and-line pairs are also the email's words, for old notice rows as well as new ones (50-02 t3).

**Controls:** "Open decision" is a link to that decision's page.

**Who:** each signed-in person sees their own notices.

**No approved screen:** the empty notices state. "You have no notices." stays (NAMED 19.4).

**Disposition:**
- **CLOSE 50-02 t3:** 19.1 (HELD).
- **CLOSE 50-03 t4:** 19.2 and 19.3.
- **NAMED:** 19.4.

---

### Screen 20: The people who decide

- **Route:** `/group/{g}/decisions/roster`, as an organizer.
- **Canvas:** `people` · `20-people-desktop.png`, `20-people-phone.png` · 11-12 `#roster`.
- **Frame:** group.
- **Canvas caption:** "The organizer’s list of the people who decide, and the one place to change it later. Every change asks for a reason and is kept with who and when."

**Layout:**
1. h2.
2. A paragraph of three sentences.
3. A paragraph with the reading sentence.
4. The bordered list: each row has `<name>` on the left and the role word on the right (muted, 14px).
5. The change card:
   - h3 "Change who decides";
   - select "Member";
   - select "Action";
   - text area "Reason";
   - the hint;
   - the primary button "Save this change".
6. `details` "Who can change this?", with its sentence. It is drawn open; its default state is not settled (see Controls).
7. A row: the default button "Leave this group", the default button "Remove a member", and the link "Read the history of this list".

**Words:**

| Words | Tag |
|---|---|
| The people who decide | RULING laptop lead 11-26 (47-02 t6) |
| Twelve people decide in this group. | DRAFT (the count, in words) |
| Every member of the group can read This-group-only items, whether or not they are among the people who decide. | RULING laptop lead 11-26 (47-02 t6); R-12 |
| The people who decide on a decision and its required response count stay with it as proposed. | DRAFT |
| Each decision, document and topic starts on the group’s usual reading choice. Its author can choose another the group allows. Only the people who decide on a decision can respond, whoever can read it. | DRAFT |
| Organizer | APPROVED 11-12 (role word) |
| House member | APPROVED 11-12 (role word, House kind; "Member" for any other kind, working answer 8) |
| Change who decides | RULING laptop lead 11-26 (47-02 t6) |
| Member | APPROVED 11-12 |
| Action | APPROVED 11-12 |
| Stop this person deciding | RULING laptop lead 11-26 (47-02 t6) (the select's value and its first option) |
| Options: | APPROVED 11-12 |
| Record an eligibility dispute | APPROVED 11-12 (option) |
| Approve a new member | APPROVED 11-12 (option) |
| Reason | APPROVED 11-12 |
| Jamie has moved out. | DRAFT (sample text typed in Reason; not built text) |
| Removing someone while a decision they are part of is open withdraws that decision; its responses stay in the history. | RULING laptop lead 11-26 (47-02 t6) |
| Propose it again for the people who decide now. | DRAFT (follows the sentence above, in the same hint) |
| Save this change | RULING laptop lead 11-26 (47-02 t6) |
| Who can change this? | APPROVED 11-12 |
| A current member of the group with the organizer role can change who decides. Each change records who made it, when and why. Changing who decides does not silently lower an open decision’s saved response requirement. | DRAFT |
| Leave this group | RULING R-01 |
| Remove a member | APPROVED 11-12 |
| Read the history of this list | DRAFT |

**Controls:**

| Control | Kind | Does / goes to | Who |
|---|---|---|---|
| Member | select | a member of the group | organizer |
| Action | select | Stop this person deciding · Record an eligibility dispute · Approve a new member | organizer |
| Reason | **text area** | the change's reason, kept with who and when | organizer; required ("Every change asks for a reason") |
| Save this change | primary button | saves the change | organizer |
| Who can change this? | `details` | shows the sentence | organizer (50-07); the canvas draws only the organizer's view. **Default state not settled:** the canvas draws it open (`details … open`), while 50-DIFFERENCES 20.6 says "(opens)". This contract does not choose. |
| Leave this group | default button | Open Social's leave page | any member (50-07) |
| Remove a member | default button | Open Social's member removal | organizers |
| Read the history of this list | link | screen 21 | organizers (N3) |

**No approved screen:** the member's read-only view (see "Pages with no approved screen").

**Disposition:**
- **NEWER 47-02 t6:** 20.1.
- **CLOSE 50-07 t2:** 20.2 to 20.7. The second list "Other members of the group" goes, and the payment sentence goes.
- **CLOSE 50-07 t1:** 20.8 (members read the list, working answer 6).
- **HELD:** 20.2 and 20.5.

---

### Screen 21: History of the people who decide

- **Route:** `/group/{g}/decisions/roster/history` (new), organizers only.
- **Canvas:** `people-history` · `21-people-history-desktop.png`, `21-people-history-phone.png` · 11-12 `#roster-audit`.
- **Frame:** group.
- **Canvas caption:** "Each change to the list keeps who made it, when and why."

**Layout:**
1. h2.
2. Per change (order: see below):
   - h3 "`<name>` no longer decides" (or the change's own heading);
   - a facts list: Changed by, Saved, Reason, Before / after;
   - the withdrawn decision it caused, with its link.
3. The link "Back to the people who decide".

**Phone:** the facts list goes to one column (label above value).

**Words:**

| Words | Tag |
|---|---|
| History of the people who decide | DRAFT |
| Jamie no longer decides | RULING laptop lead 11-26 (47-02 t6) ("no longer decides") (pattern "`<name>` no longer decides") |
| Changed by | APPROVED 11-12 |
| organizer | RULING R-01 (after "`<name>` · ") |
| Saved | DRAFT |
| Reason | APPROVED 11-12 |
| Jamie has moved out. | DRAFT (sample reason; the stored reason is shown) |
| Before / after | APPROVED 11-12 |
| Decides / no longer decides | DRAFT |
| The open bike-storage decision was withdrawn. Jamie’s earlier block remains in its history. | DRAFT (pattern; left out when no withdrawn decision can be matched, 50-06 t2) |
| Read the withdrawn decision | DRAFT |
| Back to the people who decide | DRAFT |

**Sample:** `<name>` and `<date>` in the facts.

**Change kinds with no drawn heading:** an eligibility dispute, approving a new member, and the first list (made without a reason, 47-02). No approved words; drawing comes first. These are listed under "Pages with no approved screen" and in P10.

**Order:** "newest first" is 50-06 t2's. The canvas draws one change.

**Controls:**
- "Read the withdrawn decision" goes to that decision's page (screen 11).
- "Back to the people who decide" goes to screen 20.

**Who reads:** organizers only (NAMED 21.2, N3: reasons can be personal). The canvas does not say.

**Disposition:**
- **CLOSE 50-06 t2:** 21.1.
- **HELD:** all of the drafts above.

---

### Screen 22: The group’s rules

- **Route:** `/group/{g}/decisions/rules` (new), read-only, read by members.
- **Canvas:** `rules-current` · `22-rules-current-desktop.png`, `22-rules-current-phone.png` · 11-12 `#rules-current`.
- **Frame:** group.
- **Canvas caption:** "The rules in force now, in plain sentences, and the way to change them: a decision."
- **Reached from:** "Read the group’s rules" (screen 2). "Decision rules" on the Decisions page opens screen 3 directly.

**Layout:**
1. h2.
2. Five sentences.
3. The primary big button.
4. The link "See deadline examples".
5. The last sentence.

There is no foot line.

**Words:**

| Words | Tag |
|---|---|
| Your group’s rules | RULING R-01 |
| Everyday and money decisions need at least two-thirds of the people who decide to respond within 7 days. | DRAFT (from the group's current rules) |
| Changing the rules allows 14 days, with the same share. | APPROVED 11-12 |
| Someone must agree; there must be no blocks. A block needs a written reason. | APPROVED 11-12 |
| Responses can change until closing. Only everyone agreeing closes it early. | APPROVED 11-12 |
| Each decision shows how many people need to respond. | APPROVED 11-12 |
| Propose a change to the rules | RULING laptop lead 11-26, working answer 9 |
| See deadline examples | APPROVED 11-12 |
| New rules do not change decisions that are already open. | APPROVED 11-12 |

**Controls:**
- "Propose a change to the rules" is a primary big button that goes to screen 3. It is for people who decide; that limit is the plan's, and the canvas does not say.
- "See deadline examples" goes to screen 23.

**Disposition:** CLOSE 50-06 t3; RULING (working answer 9).

---

### Screen 23: How the deadline works

- **Route:** `/group/{g}/decisions/deadlines` (new).
- **Canvas:** `deadline-examples` · `23-deadline-examples-desktop.png`, `23-deadline-examples-phone.png` · 11-12 `#deadline-examples`.
- **Frame:** group.
- **Canvas caption:** "Worked examples of the deadline and early closing."

**Layout:**
1. h2.
2. The line of examples.
3. A table with 3 columns and 6 rows.
4. Two sentences.
5. Two example lines.
6. The foot line.

**Phone:** the table stays three columns, and its cells wrap (as drawn in `23-deadline-examples-phone.png`). There is no sideways scroll.

**Words:**

| Words | Tag |
|---|---|
| How the deadline works | APPROVED 11-12 |
| Fictional examples · 12 people decide · at least 8 must respond. | DRAFT |
| Latest responses | APPROVED 11-12 (column header) |
| At the deadline | APPROVED 11-12 (column header) |
| Before the deadline | APPROVED 11-12 (column header) |

**The table rows** (all APPROVED 11-12):

| Latest responses | At the deadline | Before the deadline |
|---|---|---|
| 4 Agree, 4 Stand aside, 4 no response | Agreed: 8 responded, someone agreed, no blocks. | Stays open. |
| 8 Agree, 4 no response | Agreed. | Stays open: not all 12 agreed. |
| 7 Agree, 5 no response | Not agreed: only 7 responded. | Stays open. |
| 8 Stand aside, 4 no response | Not agreed: no one agreed. | Stays open. |
| 7 Agree, 1 Block, 4 no response | Not agreed: a block remains, although 8 responded. | Stays open; responses may change. |
| All 12 Agree | Already closed as agreed when the last Agree was saved. | Closes immediately. |

**The rest of the page:**

| Words | Tag |
|---|---|
| Silence is no response; it is neither agreement nor an automatic stand-aside. | APPROVED 11-12 |
| A new decision with 13 people needs at least 9 responses. The earlier 8-of-12 decision keeps its saved count. | APPROVED 11-12 |
| 9 responded: agreed at the deadline | APPROVED 11-12 (**plain text, not a link**: NAMED 23.1, N4) |
| 6 responded: not agreed | APPROVED 11-12 (**plain text, not a link**: NAMED 23.1, N4) |
| This records a decision. It does not authorize or send a payment. | APPROVED 11-12 |

**This page is fixed text,** not computed. Use a real `<table>` with `<th>` headers.

**Disposition:** CLOSE 50-06 t3; NAMED for the two example lines.

---

### Screen 24: You can’t read this record

- **Route:** any decision or meeting-report page the person may not read. It returns status 403.
- **Canvas:** `denied` · `24-denied-desktop.png`, `24-denied-phone.png` · 11-12 `#denied`.
- **Frame:** **site** (the person is not in the group).
- **Canvas caption:** "Someone opens a decision they may not read. The page names nothing from it."

**Layout:**
1. The title (the left column on desktop, above the body on phone).
2. Two sentences.

There are no links and no foot line.

**Words:**

| Words | Tag |
|---|---|
| You can’t read this record | APPROVED 11-12 |
| This item is shared with Willow House members. Ask an organizer of the group to check your membership. | RULING R-01 ("Willow House" = `<group>`) |
| The people who decide on a decision are the ones who respond; that does not limit reading by current members of the group. | DRAFT |

**REMOVED:** "View the roster example" (canvas link, not on the page (working answer 11)).

**Privacy (NAMED 24.1, G1):**
- The group's name is shown only to someone who may see that the group exists.
- Otherwise the first sentence has to be shown without the name. **That variant has no approved words; drawing comes first.** Until then the plan's choice is shown to the laptop lead as a NAMED part (row 24.1).
- The test asserts that the group's name is absent from the whole response.

**Disposition:** CLOSE 50-06 t4, with a NAMED part.

---

### Screen 25: Your response wasn’t saved

- **Route:** the decision page after a failed response save.
- **Canvas:** `error` · `25-error-desktop.png`, `25-error-phone.png` · 11-12 `#error`.
- **Frame:** group.
- **Canvas caption:** "Saving a response failed; nothing changed."

**Layout as drawn:** its own page:
1. h2;
2. two sentences;
3. the link "Return to the decision".

**Words:**

| Words | Tag |
|---|---|
| Your response wasn’t saved | APPROVED 11-12 |
| Something went wrong. Your saved response has not changed. | DRAFT |
| Try again before the closing time, or return to the decision to check its status. | DRAFT |
| Return to the decision | DRAFT |

**Plan 50-05 t3** puts these words in an error message block above the card on the decision page, followed by the specific refusal sentence. That is not the drawn layout (see P2).

**Accessibility:** the message has `role="alert"` (the theme's `.alert-danger` messages area) and receives focus or is announced.

**Disposition:** CLOSE 50-05 t3 (25.1); HELD for the three drafts.

---

### Screen 26: Loading the decision

- **Route:** none built.
- **Canvas:** `loading` · `26-loading-desktop.png`, `26-loading-phone.png` · 11-12 `#loading`.
- **Frame:** group.
- **Canvas caption:** "While the record loads, no result is shown."

**Words, as drawn (all on the canvas; none built):**

| Words | Tag |
|---|---|
| Loading the decision | APPROVED 11-12 |
| Loading the record. No result is available yet. | APPROVED 11-12 |
| Loading… | APPROVED 11-12 (a disabled button) |
| Back to Decisions | RULING early-agreed screen (approved 11-12) words it so |

**Disposition:**
- **NAMED 26.1:** the site draws each page whole on the server, so there is no loading state.
- Nothing is built, and 50-08 does not walk screen 26.

---

## Screens drawn 11-26, not yet approved

Seven screens were added to the canvas on 11-26 (canvas NOTES.md, "Drawn 11-26 for the owner"):
- 17b `history-ends` and 17c `history-empty`;
- 20b `people-member`;
- 20c `people-confirm-stop` and 20d `people-confirm-remove`;
- 21b `people-history-more` and 21c `people-history-empty`.

Every word on them is DRAFT, including words also found on approved screens, until the owner answers. The contract for each is its drawing: layout as on the parent screen (17, 20 or 21), words as listed in NOTES.md. The confirm steps use the same frame, h2, body sentences, and a primary button beside a default "Go back". They replace the "Pages with no approved screen" rows below for the member's view and for the history entries. "Withdraw decision" keeps no confirm step (the laptop lead, 11-26).

## Pages with no approved screen

The canvas has no approved screen for any of these. **Drawing comes first;** this contract invents no layout and no words for them. Where a plan keeps the built page, that is NAMED with its reason.

| Page or state | Where | What happens now | Row |
|---|---|---|---|
| The member's read-only view of the people who decide | `/group/{g}/decisions/roster` as a member | **No approved screen; drawing comes first.** 50-07 proposes screen 20 without the change card, "Who can change this?", "Remove a member" and "Read the history of this list". A screenshot goes to the laptop lead, who decides whether a picture is needed first. | 20.8 (NAMED until drawn) |
| An open rule-change decision | `/decision/{id}` for an open `rule_change` | **No approved screen; drawing comes first.** The built proposed-rules list is kept. | 15.2 NAMED |
| A meeting report's own page | the saved report's page | **No approved screen; drawing comes first.** Kept as built. | 18.6 NAMED |
| Withdrawn by the proposer or the facilitator | `/decision/{id}`, withdrawn by hand | **No approved screen; drawing comes first.** The built sentence is kept (screen 11 draws only "stopped deciding"). | 11.2 NAMED |
| The notices empty state | `/decision-notices` with none | **No approved screen; drawing comes first.** "You have no notices." is kept. | 19.4 NAMED |
| The loading screen | none | **NAMED:** the site renders each page whole on the server; there is no loading state to build. | 26.1 NAMED |
| Closed with a block when too few responded | `/decision/{id}` | No approved screen. The built sentence is kept. | 8.1 (NAMED part) |
| Replacing a money or rule-change decision | `/decision/{id}/change` | No approved screen. Their fields are kept. | 16.4 NAMED |
| The proposed-rule number fields' labels | screen 3 | No approved words. The built labels are kept and listed. | 3.2 NAMED |
| The refusal without the group's name | screen 24, someone who may not see the group | **No approved words; drawing comes first.** | 24.1 (NAMED part) |
| History entries not drawn: withdrawn with its reason, "Earlier responses", the replaced decision's back-link | screen 17 | **No approved words; drawing comes first.** Only four entry patterns are drawn (proposed, blocked, changed response, replaced). | 4.5, 11.3, 12.2 (no NAMED row yet: P10) |
| History of the people who decide: change kinds not drawn (an eligibility dispute, approving a new member, the first list), and the page with no changes yet | screen 21 | **No approved words; drawing comes first.** Only "`<name>` no longer decides" is drawn. | 21.1 (no NAMED row yet: P10) |
| The discussion before phase 43 merges | screen 4 | "the discussion is on the proposal's page (43)" | 4.10 (NAMED fallback) |
| An open decision seen by a member who does not decide, an outsider, or someone signed out (public) | `/decision/{id}` | No approved screen. No response card; no names or reasons to non-members (D25, D29). | 4.5, 50-05 t1 |
| The empty Decisions page and the first list | `/group/{g}/decisions` | Not this canvas's: "Decisions in every group" screens 2 and 3 | 1.15 NEWER (47-02) |

---

## Out of scope: the canvas's OUT table (11-12 screens not redrawn)

Copied from the canvas's `OUT` table.

| 11-12 screens | Why | Ruling |
|---|---|---|
| `#setup, #setup-preview, #house-rules, #rules-advanced, #confirm` | No set-up step: Save on the creation form is the only confirm, and /group/{id}/setup redirects to Decisions. | D32; 47-03 t6 (Q14); NOTES of “Decisions in every group”, screen 1 |
| `#empty` | The empty Decisions page is drawn by “Decisions in every group”, screens 2 and 3. | D32 |
| `#stream` | Stream entries dropped; one feed item per decision belongs to the activity feed. | R-07; D19 |
| `#fund, #fund-approvers, #payment` | The fund screens are out of 25.3; paying from a decision is One Door. | R-09; D20, D26 |
| `#leave, #left, #remove, #removed, #removed-safety, #retained-page, #retained-removed, #retained-member, #safety-denied, #comment-only-denied, #community` | Leaver reading is out of 25.3 (G4 is another lane’s). | R-09 |
| `#library, #assistant-form, #assistant-question, #missing-source, #assistant-answer` | Not decision pages (the library and its assistant). | R-09 (L6); not in this canvas’s scope |
| `#document-new, #topic-new` | Not decision pages; their reading choice follows R-03. | R-03; not in this canvas’s scope |
| `#voting-design` | Says on its own face “Design example · not available in the first consensus build”. Not drawn; question 10. | (no ruling; question) |

**Also out, and owned elsewhere:**
- One Door's own parts: the payment line on the list (One Door screen 1), "This decision pays someone" opened (screen 3), the box on an open paying decision (screen 11), and the payment states (screens 12 to 17c). Phases 44 and 44.1.
- The leave page's "this house" words in a general group: todo T1 (50-QUESTIONS.md).

---

## Accessibility

1. **Every control has a visible label.** Use the canvas's label as the `<label>` (or the `legend` for a radio group: "Your response", "Kind of decision" …). Every link and button has text, never an icon alone.
2. **Required marks** (how socialblue renders them is expected, not checked here; the walk checks the built page):
   - The required fields are:
     - "What should the group decide?" and the confirm tick box on screen 2;
     - the response radios;
     - the replace fields and the withdraw "Reason" (each only for its own button) on screen 16;
     - the meeting fields the built form requires, and its tick box;
     - the change "Reason" on screen 20.
   - Mark them with the theme's required marker (Form API `#required`, which renders socialblue's marker and `aria-required`/`required`).
   - The canvas draws no required marks. The theme's own marker is not a difference to name.
   - "Optional" stays as drawn on screen 4.
3. **Error text belongs to its field.**
   - A field error shows under that field, set with `$form_state->setErrorByName()` on that field, so the theme's `.has-error` / `.help-block` style applies (ln-overrides.css).
   - The field is programmatically tied to its error text. Whether the theme already adds `aria-describedby` / `aria-invalid` is not checked here; the lane checks it on the built page and adds the tie if it is missing.
   - A refusal sentence (for example a block without a reason) is set on the reason field, not as a page-level message only.
   - The failed-save message (screen 25) is an alert.
4. **Hints:**
   - Form API `#description` renders under the field and is tied by `aria-describedby`.
   - On screen 4, each radio's line is the option's `#description`, so it is read with its choice.
5. **Focus order = visual order.**
   - On every page, tab order follows the top-to-bottom order listed under each screen's layout: the frame (top bar, header, tabs), then the main column.
   - Do not reorder with CSS (`order`, absolute positioning) or with `tabindex` greater than 0.
   - On screen 2, One Door's part keeps its drawn place (after "Kind of decision"), and its `#weight` gap is the plan's.
6. **The visible focus ring** is the theme's 2px ring (`:focus-visible`, `--ln-color-focus`; amber on the dark bars). It is never removed.
7. **Disabled buttons** ("Responses closed", "Loading…") use the `disabled` attribute, not only a grey look.
8. **The phone at 390 wide:**
   - Nothing on the page scrolls sideways. The one exception is the group tab strip, which scrolls inside itself with Decisions in view.
   - Long titles, long names, the counts line and the table on screen 23 wrap.
   - Full-width primary buttons, as the phone pictures draw them.
   - Buttons and fields keep the theme's size; nothing is made smaller than the theme draws it.
9. **Headings:**
   - The heading levels are as drawn: the page heading is h2 and its sub-parts are h3, under the frame's own heading.
   - Which element the frame renders as h1 is the theme's and the in-flight branch's, and is not checked here.
   - The badge is text in the page, not only colour.
10. **Contrast:**
    - Only token pairs that ln-overrides.css already proves (AA).
    - The badge, muted lines and links use existing tokens; no new colour pair is added.

---

## UI Considerations

Applicable state considerations resolved: 9 covered, 2 backstop, 1 unresolved.

| Category | Element(s) | Status | Resolution / Reason |
|----------|------------|--------|---------------------|
| empty | the Decisions list (screen 1) | ✅ covered | The empty page and the first list are "Decisions in every group" screens 2 and 3 (NEWER 47-02). This phase changes only the page once decisions exist. |
| empty | the notices list (screen 19) | ✅ covered | "You have no notices." is kept (NAMED 19.4). |
| empty | the list's history (screen 21), with no changes yet | ⚠ unresolved | No approved screen and no words; drawing comes first (P10). |
| loading | every page | ✅ covered | The server renders each page whole, so there is no loading state (NAMED 26.1). |
| error | the response save (screens 4, 25) | ✅ covered | The canvas words for screen 25, then the specific refusal sentence (50-05 t3); see P2. |
| error | each form (2, 3, 16, 18, 20) | ✅ covered | Form API field errors under each field, with the built refusal sentences (Accessibility item 3). |
| populated | the Decisions list | ✅ covered | One item per state, as drawn (screen 1). |
| zero-one-many | the counts and "N of M people have responded." | ✅ covered | formatPlural (50-03 t3); "Three people did not respond." is in words up to ten and in digits after (50-05 t4). |
| overflow | the tab strip on phone | ✅ covered | The strip scrolls inside itself with Decisions in view; the page does not scroll sideways. |
| long-text | titles, reasons, quoted blocks, the deadline table | 🧪 backstop | `{ statement: "At 390 wide no decisions page scrolls sideways; long titles and table cells wrap", verification: backstop }` (50-05 DecisionPageLookTest at 390; the walk). |
| partial | the list's history with no matched withdrawn decision | ✅ covered | The line is left out, not guessed (50-06 t2). |
| long-text | the people list with many members | 🧪 backstop | `{ statement: "The people list shows every person who decides, each with a role word, with no truncation", verification: backstop }` |

---

## Plans that disagree

These are places where a plan's line contradicts the canvas or goes beyond it without saying so. **Corrected (2026-11-26).** Each correction below has been made in the plan it names, or turned into a NAMED row in 50-DIFFERENCES.md:
- P1, P5, P6, P7, P8 and P10: built as drawn;
- P2, P3 and P4: NAMED in part (rows 25.1, 5.3, 6.4 and 4.8), each with its reason;
- P9: a token-only stylesheet, 50-03 task 4b.

Each plan carries a `<ui_contract>` line.

| # | Plan, task | The plan's line | The canvas | Correction |
|---|---|---|---|---|
| P1 | 50-05, must_haves ("Results (screens 7 to 15)") and t4 ("The links row") | "Results (screens 7 to 15): the title, the state badge, the reason sentence, the counts, 'Closed: …' / 'Original deadline: … · people who decide on it: @n', then 'View original text and history', 'Propose a linked decision' … and 'Back to Decisions'." | Only screens 7 to 10 draw exactly that. **11 and 12:** short counts; one muted line "Closed <date> · people who decide on it: 12" (no colon, no "Original deadline"). **13:** no counts, no closed lines, a disabled "Responses closed" button, and only "Back to Decisions". **14:** no "people who decide on it", and only "Back to Decisions". **15:** h2 "Agreed — group rules changed" with no title and no badge, no "people who decide on it", and only "Read the proposal and its original rules". | Build each result screen as drawn (this contract, screens 7 to 15), or add NAMED rows for each difference kept. |
| P2 | 50-05, must_haves (screen 25) and t3 | "A failed response save (screen 25) shows 'Your response wasn't saved' and its two sentences with 'Return to the decision' on the decision page" (an error message block above the card) | Screen 25 is its own page: h2 "Your response wasn’t saved", two sentences, and the link "Return to the decision". | Either build it as drawn, or add a NAMED part to row 25.1: "the failure shows as a message on the decision page, not its own page; 'Return to the decision' then points to the page it is on". Today the row is CLOSE with no NAMED part. |
| P3 | 50-05, must_haves (screens 5 and 6) and t3 ("The route `localnodes_consensus.respond` answers a redirect to the decision") | Screen 5 is the screen 4 card plus a line; every radio gets its description line; screen 6 keeps the link "Respond or change response". | **Screen 5:** radios without lines, no "Optional", no hint, no "Change my response", and no badge, details, facilitator line, counts, discussion or links. **Screen 6:** no response card, and "Respond or change response" is a link. Once `/respond` redirects to the decision page, that link points at the page it is on. | Name in 50-DIFFERENCES.md that screen 5 is the screen 4 page in another state (so the omitted parts stay), or build it as drawn. Give "Respond or change response" a target: the card's anchor on the same page (for example `#your-response`), or name it. |
| P4 | 50-05, must_haves (screen 4) and t3 | "'Record my response', or 'Change my response' with their answer preselected" (one or the other) | Screen 4 draws **both** buttons side by side ("Record my response" primary, "Change my response" default) for a person with Block chosen. | Build both as drawn, or name the either/or in row 4.8 with its reason. |
| P5 | 50-04, t2 | "Add the who-can-read sentence, the `confirm` checkbox (required), the button 'Propose decision', and no non-authority line." | That is right for screen 2. Screen 3, built on the same form (t4), **keeps** "This records a decision. It does not authorize or send a payment." (APPROVED 11-12, drawn). | Remove the line only on screen 2. On the rule-change page (t4) it stays. Add it to t4's list and to `RuleChangePageCanvasTest`. |
| P6 | 50-04, t4 | Lists what the rule-change page shows; silent on what it hides. | Screen 3 draws no Facilitator, no kind select, no confirm tick box and no "Read the group’s rules". | Say in t4 whether these are hidden on the rule-change page (as drawn), or add NAMED rows for any kept. |
| P7 | 50-07, must_haves | "the change card ('Change who decides'; Member, Action and Reason selects as drawn …)" | "Reason" is drawn as a text area (`.inp.area`), not a select. 50-07 t2 has it right ("selects for Member and Action; Reason"). | Change the must_have to "Member and Action selects and a Reason text box". |
| P8 | 50-03, t1 and must_haves | "the item order: open ones first, newest first, then closed ones newest first, as drawn"; "each item its title (a link), a state badge and one line, as drawn" | The canvas shows an order (open, blocked, ended, then the closed states, the meeting report last) but no dates, so "newest first" is not drawn. The ended item and the meeting-report item have **no** line. | Say that "newest first" is the plan's sort, not the canvas's. Say that the ended and meeting-report items carry no line (as drawn). |
| P9 | 50-01 to 50-08, `files_modified` | No plan lists a CSS file or library. | The drawn looks include the role word on the right (20), the timeline rule (17), the two-column facts list (21), one badge look for every state (1, 4 to 15), and full-width primary buttons on phone. socialblue may not give all of these by itself. | Choose one: a plan adds a small var()-only module library from the ln tokens (no colour literal, as for ln-overrides.css); or each look difference found by the walk is NAMED. |
| P10 | 50-06, t1 and t2 | t1: "The timeline is built from the round (opened, proposer, facilitator, roster size), its responses with their history rows, its predecessor and successor, and the closing reason and note." t2: built from `RosterAudit` rows. | Screen 17 draws four entry patterns only: proposed, blocked with reason, changed response, replaced. Screen 21 draws one change kind ("`<name>` no longer decides"). The withdrawn entry with its reason, "Earlier responses", the eligibility-dispute and new-member entries, and an empty history have no drawn words. | Add NAMED rows (or questions) for each undrawn entry kind before building, so its words go to the laptop lead. No lane writes them on its own; drawing comes first. |

**Not disagreements, listed so they are not lost:**
- **50-05, screen 4:** the plan's must_haves do not mention the foot line "This records a decision. It does not authorize or send a payment.", which screen 4 draws. `assertCanvasWords('respond')` pins it. Keep it when 44-07's panels slot is added.
- **50-06, screen 22:** "for people who decide" on "Propose a change to the rules" is the plan's audience limit. The canvas does not say who sees the button; list it as the plan's choice in the lane's report.

No plan contradicts a word of the canvas, because every plan's tests read the words from `50-CANVAS-WORDS.json` (50-01). The disagreements above are about layout, controls, states, undrawn content and styling.

---

## Open questions

Nothing here is asked of anyone in this session. Each question is in `50-QUESTIONS.md` with its screen, and in `house-decisions-canvas-1126/NOTES.md` with the laptop lead's working answer. The owner may change any of them.

- **The canvas's twelve questions:**
  1. "record", the verb;
  2. the drafts;
  3. the fuller rule on Propose;
  4. one kind question;
  5. the "does not send a payment" line;
  6. members read the list;
  7. the example headings;
  8. the role words;
  9. the group's rules page;
  10. voting design;
  11. canvas-only links;
  12. the who-can-read sentences.

  The working answers are applied in this contract as drawn.
- **N1:** the title of a proposed rule change (screen 3). Recommended: "Change our group’s rules", stored as the first line.
- **N2:** "Confirmed by" roles on a meeting report (screen 18). Recommended: names only (NAMED).
- **N3:** who reads the history of the people who decide (screen 21). Recommended: organizers only.
- **N4:** the two example lines on screen 23. Recommended: plain text (NAMED).
- **The 74 draft words (HELD):** listed above as DRAFT, screen by screen, and in NOTES.md with each 11-12 word beside its draft.
- **Raised by this contract:**
  - the plan corrections P1 to P10 above, for the plan owners;
  - the undrawn history entries on screens 17 and 21 (P10);
  - the missing stylesheet decision (P9);
  - the default state of "Who can change this?" on screen 20 (drawn open; 50-DIFFERENCES says "(opens)").

  Everything in "Pages with no approved screen" needs drawing first, or a NAMED row.

---

## Registry Safety

Not applicable (Tool: none; no shadcn and no third-party registry).

---

## Checker Sign-Off

Checked by gsd-ui-checker on 2026-11-26 (read-only, against the canvas file and 50-CANVAS-WORDS.json):

`UI-SPEC Review — Phase 50: D1 FLAG · D2 FLAG · D3 PASS · D4 PASS · D5 PASS · D6 PASS · D7 PASS → APPROVED`

- [x] Dimension 1 Copywriting: FLAG. Three points, all the canvas's own:
  - the notices empty state (19.4, NAMED);
  - the empty history of the people who decide (P10, N5: drawing comes first);
  - no confirm step on "Withdraw decision", "Stop this person deciding" and "Remove a member" (canvas screens 16 and 20; a confirm step needs drawing first).
- [x] Dimension 2 Visuals: FLAG. No screen names its focal point; the primary button and the h2 serve as it.
- [x] Dimension 3 Color: PASS
- [x] Dimension 4 Typography: PASS
- [x] Dimension 5 Spacing: PASS
- [x] Dimension 6 Registry Safety: PASS (not applicable)
- [x] Dimension 7 Inventory Provenance: PASS (section omitted: Tool none)

Canvas checks:
- every pinned (234), held (74) and removed (14) word of 50-CANVAS-WORDS.json is in this contract on its screen;
- drafts are tagged DRAFT;
- pages without an approved screen say so.

The JSON was not regenerated during the check, because of the machine's load limit.

**Approval:** contract approved by its checker. No build before the owner has looked at house-decisions-canvas-1126 (status stays draft until then).
