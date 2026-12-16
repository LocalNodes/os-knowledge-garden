---
phase: "49"
slug: "site-manager-daily-jobs"
status: approved
reviewed_at: "2026-11-26"
shadcn_initialized: false
preset: none
created: "2026-11-26"
---

# Phase 49 — UI Design Contract

> The visual and interaction contract for phase 49's pages. It is written FROM the canvas, screen by screen, by the phase 49 planning lane. This follows the owner's order of 11-26, passed on by the laptop lead: the contract comes from the canvas, before planning or building, and the UI review runs after the build, beside the walk's canvas leg.

## Sources and approval state

| Source | Path | State |
|---|---|---|
| Canvas "The site manager's daily jobs: reports" | `site-manager-jobs-canvas-1126/` in this folder: `index.html`, `NOTES.md`, pictures 1280 and 390 wide, and real screenshots in `source/`. A copy is in `~/Code/localnodes/lead-handoff/site-manager-jobs-canvas-1126/`. | **Not yet approved.** Drawn 11-26 (Q3 answered (b): drawn first). The chief passed it to the laptop lead on 11-26 for his and the owner's look. |
| Real screenshots of the published cut | `site-manager-jobs-canvas-1126/source/real-*.png`. Local build of `156c760`, with reporting turned on by hand on that local site only. | What Open Social's own pages look like today. Screens 2 and 3 are drawn from them. |
| Approved canvas "Decisions in every group" (11-26) | the group frame of `phases/50-…/house-decisions-canvas-1126/` | **Approved.** Only the frame is reused: site bar, group header, left column, tabs and footer. It is corrected to the real cut, as `NOTES.md` says. |

Word markers:
- **Open Social's own** means unchanged from Open Social, as seen on the published cut.
- **already on the site** means unchanged site words in the frame.
- **changed, draft** means an Open Social word we change (49-WORDS "change").
- **new, draft** means a new word.

Every "draft" stays draft until the owner's look. It is built as drawn, and it changes if the look changes it.

**No page in this phase has an owner-approved screen.**
- The drawing exists for every page this phase adds or changes: the organizer's Reports tab (1a to 1c), the Report step (2a to 2c) and the site manager's list (3a, 3b).
- The build of these pages waits for the owner's look (Q3, 49-CONTEXT D-13).
- Pages this phase opens to the site manager but does not change are Open Social's own and are not drawn: a site page's edit form, the delete confirmation for a post, topic, event or reply, and Block on People. 49-01 photographs them, and 49-05 compares them to those pictures.
- Nothing in this contract holds up phase 49's work that changes no page: 49-02, and 49-03 Tasks 1 to 4.

---

## Design System

| Property | Value |
|----------|-------|
| Tool | none (Drupal 10; Open Social 13.1's theme as built on the site; Drupal's administration theme Gin for `/admin` pages) |
| Preset | not applicable |
| Component library | none (Drupal render arrays, Views, Form API, Open Social's dropdown and dialog) |
| Icon library | the theme's own icons only; no new icon |
| Font | Montserrat 400 and 600 on site pages (the theme's). Gin's own system font stack on `/admin` pages. |

There is no component inventory: `Tool: none`, so the inventory section is omitted by design. The pages reuse:
- Open Social's group page layout and local tasks (tabs);
- Open Social's report dialog (`social_content_report`);
- the installed view `report_overview` in Gin;
- Drupal's status messages and confirm forms.

**Source of sizes and spacing (chief 9, 11-26, the laptop lead's order).**
- The theme's real font sizes and spacing win. They are taken from the built pages: the real screenshots in `source/`, and the canvas drawn to match them.
- The canvas is not reshaped to a scale.
- At the walk the drawn values win: a built page that matches the picture passes. Screen 1's own values are on the grid (chief 9, (b), 11-26).
- The tables below name the values the new page uses as drawn. They do not set a new scale. This follows the contract of phase 48 (48-UI-SPEC.md on hub main).

---

## Spacing Scale

Screen 1 is a new page, so its own values were invented, not photographed. Chief 9 ruled (b) on 11-26: those values move onto values the site already has, and where the theme gives none, onto the grid. Screens 2 and 3 stay as photographed, and no theme value is touched.

The new page uses only these values:

| Token | Value | Usage |
|-------|-------|-------|
| xs | 4px | between the row actions in a table row; between the lines of a phone card's details |
| sm | 8px | table header padding top and bottom; the gap between a phone card's label and value; the space above the line under the heading |
| md | 16px | table cell padding; table header padding at the sides; the message's padding and its space above and below; a phone card's padding and its space from the next card; the space below the line under the heading; the tabs' side padding |
| lg | 24px | the empty box's padding |
| xl | 32px | the gap between the left column and the main column (the theme's own) |

Exceptions, all the theme's own values on the frame, as photographed:
- the heading's h2 margins, 26px above and 10px below;
- the tabs' 12px above and below, and on a phone their 14px side padding (the frame's own, as drawn on the approved canvas); The tabs' side padding is drawn at 16px, against the theme's 20px, so seven tabs fit at 1280. This is the one drawn change to the frame, and it is checked at the walk.

---

## Typography

| Role | Size | Weight | Line Height |
|------|------|--------|-------------|
| Note and table ("Post by Kit Moreno"; the desktop table's cells and column headers) | 14px | 400; column headers 600 | 1.55 |
| Body (the line under the heading, the message, the empty box, the phone cards) | 16px (the page's base size) | 400; a card's item 600 | 1.55 |
| Page heading ("Reports in this group", the theme's h2) | 30px (26px on a phone) | 500 (the theme's h2) | 1.25 |

These are three sizes for the new page's own text. The heading is the theme's h2, and its weight 500 is the theme's, not a new weight. Elements the theme already styles keep its style exactly as drawn and are not re-specified here: buttons, the site bar, the group header, the group card, the tabs (16px; 15px on a phone) and the footer. The same holds for Open Social's own dialog and Gin's administration page (screens 2 and 3): their sizes are the real page's, as photographed.

---

## Color

| Role | Value | Usage |
|------|-------|-------|
| Dominant (60%) | #f4f4f4 page, #ffffff surfaces | page background; the table, the cards, the empty box |
| Secondary (30%) | #134e4a | footer, the group card's "Joined" outline (the theme's) |
| Accent (10%) | #0f766e | only the theme's existing primary buttons: "New post" in the group header, the dialog's "Report", "Post" and "Comment" in the stream |
| Link | #115e59 | the organizer's row actions "View", "Remove", "Close report"; "See group information" |
| Success (semantic) | #eef7ee fill, #2e7d32 border (4px left) | the message after "Remove" (1c) and after reporting (2c); Drupal's status message |
| Administration (Gin) | #0550e6 | screen 3 only: Gin's own buttons, links and active column, as on the real page |
| Destructive | not used on the drawn screens | "Remove" is a link. It opens Open Social's own delete confirmation, which keeps its own style. |

Accent reserved for these elements only, all existing:
- "New post";
- the report dialog's "Report" button;
- the stream's "Post" and "Comment".

The new page adds no accent element.

---

## Screen by screen

The names, groups, posts and times are the canvas's sample content. Real pages show their own.

### Screen 1: the organizer's Reports tab (NEW: no approved screen; drawn, owner's look awaited)

**Where and who.**
- A new group tab "Reports" (new, draft), last in the group's tabs: Stream, About, Events, Quick polls, Fund, Topics, Reports.
- In every group (Q2 (a)).
- Shown only to the group's organizers (the group permission "see and close reports in this group").
- No one else sees the tab, the page or any count. A site manager outside the group gets Open Social's normal "Access denied".

**Frame.** The group frame as the published cut draws it:
- the group's name and description;
- the organizer's round edit button;
- "Access permissions", "New post", "Invite";
- the group card (members, events, topics, "Joined", "See group information");
- the tabs and the footer.

On a phone, the group card sits above the tabs and the tab strip scrolls so "Reports" is in view.

**Focal point.** The first open report: its quoted item text.

**Content, top to bottom.**
1. Heading "Reports in this group" (new, draft).
2. The line "Reports from members about items in this group. Only the group's organizers see this page." (new, draft).
3. The open reports on items in this group, newest first. The open reports only: a closed report leaves the list.
   - **Desktop:** a table with the columns:
     - "Reported item": the item's text in quotes, and under it "Post by <author>" (kind and author);
     - "Reported by";
     - "Reason": Open Social's terms Abuse / Spam / Other;
     - "Their words": the reporter's own text, if any;
     - "When";
     - a last column with no heading holding the row actions.
     
     The column words are new, draft. The table on 1b is the populated state.
   - **Phone (390):** one card per report: the item in quotes (600), "Post by <author>", then Reported by / Reason / Their words / When as label-value lines, then the actions. This is a drawing choice so nothing is cut off; the built page follows it.
4. Row actions, in this order:
   - "View" opens the item;
   - "Remove" opens Open Social's own delete confirmation for the item (Q4: delete). After it is confirmed, the organizer returns to this page;
   - "Close report" is a POST with its token. It closes this report and leaves the item.

   The words are new, draft.

**States.**

| State | Picture | What shows |
|---|---|---|
| Empty | `1a-org-empty-*` | the heading, the line, a box "No open reports." (new, draft) |
| Populated | `1b-org-two-*` | two reports: Spam with "Looks like a scam link."; Other with "This is unkind to the people who made the rota." |
| After "Remove" | `1c-org-removed-*` | the message "The post is removed, and its report with it." (new, draft); the other report stays |
| After "Close report" | not drawn (49-WORDS and 49-04 only) | the message "The report is closed." (new, draft, 49-WORDS); the row leaves the list |

### Screen 2: a member reports a post (Open Social's own; changed words drawn, owner's look awaited)

**Who.** Any member who can read the item, on a post, a reply, a topic or an event. Drawn on a post in a group anyone can read.

**Focal point.** The dialog.

**2a.**
- The post's small menu (the round ⌄ at its top right) holds "Report" (Open Social's own), the only item for a member on someone else's post.
- This is unchanged, from `source/real-2a-menu-*`.

**2b, the dialog**, Open Social's own except one line:
1. Title bar "Report as inappropriate", with a close ✕ (Open Social's own).
2. "Reason" with the required mark (Open Social's own).
3. The radio choices Abuse / Spam / Other (Open Social's own terms).
4. When "Other" is chosen, a text box.
5. Under the box, the help line. **Changed, draft**, in three forms by where the item is:
   - outside any group: "Please say what is wrong with it. Only the site's managers will see your report.";
   - in a group anyone can read (drawn): "Please say what is wrong with it. Only the site's managers and this group's organizers will see your report.";
   - in a members-only group: "Please say what is wrong with it. Only this group's organizers will see your report."

   Open Social's own line, "Please describe in detail what you find inappropriate about this content. Your report will only be visible to the content moderation team.", goes.
6. The button "Report" (Open Social's own), in the dialog's footer, right-aligned.

**2c.**
- The dialog closes.
- The post's menu reads "Reported", greyed (Open Social's own).
- The message "Your report has been submitted." (Open Social's own words) is drawn shown at the top of the page, marked **new, draft**. On the published cut it does not appear at all. The owner's look decides; the built page shows it once, not twice.

**Error.** "Other" with no words gives "Please say what is wrong with it." (changed, draft; Open Social's is "A description of your report is mandatory.").

### Screen 3: the site manager's list of reports (Open Social's own; changed words drawn, owner's look awaited)

**Who.** The site manager (and the administrator), at `/admin/content/reports`, in Gin.

**Focal point.** The table's first row.

**Content.**
1. Gin's bar: "Back to site", "Administration", the person's name.
2. Title "Report overview" (Open Social's own, as seen).
3. The filter card:
   - "Status" (changed, draft; was "Report Status") with the choices Open / Closed / "- Any -" (Open Social's own);
   - "Kind" (changed, draft; was "Content Type") with boxes:
     - "Reply" (changed, draft; was "Comment");
     - "Pages" (changed, draft; was "Nodes");
     - "Post";
   - the button "Filter" (Open Social's own).
4. The table, with the columns:
   - Reporter;
   - Reported (sorted, active);
   - "Kind" (changed, draft);
   - Author;
   - Updated;
   - Reason;
   - Description;
   - "Actions" (changed, draft; was "Operations").
5. Each row's actions: one button "View post" (changed, draft; was "View Post") with a small menu. For a post outside members-only groups the menu holds:
   - "Close report" (changed, draft; was "Close Report");
   - "Delete post" (changed, draft; was "Delete Post").

   On the cut the site manager has only "Close Report" here; "Delete post" appears because 49-02 lets her remove such posts. The same lower-case rule applies to the other kinds: "View page", "Edit page", "Delete page", "View reply", "Delete reply".
6. On a phone the table scrolls sideways inside its card, as on the cut.

**Never shown.** A report on an item inside a members-only group: no row, no count, no notice (G17; 49-03 Task 2).

**States.**

| State | Picture | What shows |
|---|---|---|
| Populated, one row's menu open | `3a-sm-list-*` | three open reports on items outside members-only groups |
| Empty, or no match | `3b-sm-list-empty-*` | "No reports match these filters." (changed, draft; was "No reports available.") |
| Closed chosen | not drawn | the same table with the closed reports |

---

## Copywriting Contract

| Element | Copy |
|---------|------|
| Primary CTA (screen 2) | "Report" (Open Social's own, unchanged; the dialog's title "Report as inappropriate" names what is reported) |
| Organizer row actions (screen 1) | "View" / "Remove" / "Close report" (new, draft) |
| Site manager row actions (screen 3) | "View post" with "Close report", "Delete post" (changed, draft) |
| Empty state (screen 1) | "No open reports." (new, draft) under the heading and the line saying who sees the page |
| Empty state (screen 3) | "No reports match these filters." (changed, draft); the way on is the filter card above it |
| Error state (screen 2) | "Please say what is wrong with it." under the box, when "Other" has no words (changed, draft) |
| Success after reporting (screen 2c) | "Your report has been submitted." (Open Social's words; shown is new, draft) |
| Success after removing (1c) | "The post is removed, and its report with it." (new, draft) |
| Success after closing (screen 1) | "The report is closed." (new, draft) |
| Destructive confirmation | "Remove" and "Delete post" open Open Social's own delete confirmation for the item ("Are you sure you want to delete …? This action cannot be undone.", read in the code, not photographed; 49-01 photographs it). "Close report" has no confirmation (it deletes nothing). |

All words avoid the technical vocabulary that W1 and the memory "plain words for visitors" forbid. There is no "node", "flag", "entity", "moderation team", chain or wallet word. "Nodes" and "Comment" on Open Social's filter become "Pages" and "Reply".

---

## UI Considerations

Applicable state considerations resolved: 10 covered, 2 backstop, 0 unresolved

| Category | Element(s) | Status | Resolution / Reason |
|----------|------------|--------|---------------------|
| empty | organizer's Reports tab | ✅ covered | No open report renders "No open reports." under the heading and line (1a) |
| populated | organizer's Reports tab | ✅ covered | Each open report on an item in the group renders one row (desktop) or card (phone) with item, author, reporter, reason, words, time and three actions (1b) |
| partial | after Remove / after Close report | ✅ covered | The message shows once; the removed or closed report leaves the list; others stay (1c) |
| zero-one-many | who sees the tab | ✅ covered | Organizers of the group see it; members, outsiders and the site manager get no tab and "Access denied" at its address |
| zero-one-many | the site manager's list | ✅ covered | Reports on items outside members-only groups only; none inside (3a; 49-03 Task 2) |
| empty | the site manager's list | ✅ covered | Renders "No reports match these filters." for no report and for filters that match none (3b) |
| error | Report step, Other without words | ✅ covered | Renders "Please say what is wrong with it." and keeps the dialog open |
| partial | the help line by place | ✅ covered | The line under the box renders the right one of its three forms (outside any group, open group, members-only group) |
| populated | after reporting | ✅ covered | The message "Your report has been submitted." shows once; the menu link reads "Reported" (2c) |
| populated | the site manager's row menu | ✅ covered | "Close report" always; "Delete post" (or page, reply) only where she may remove the item |
| long-text | a long reported item or long "Their words" | 🧪 backstop | The cell or card wraps; the actions stay whole words; checked at the walk against 1b phone and desktop |
| overflow | the administration table on a phone | 🧪 backstop | Scrolls sideways inside its card, as the cut does; checked at the walk against 3a phone |

---

## Registry Safety

| Registry | Blocks Used | Safety Gate |
|----------|-------------|-------------|
| none | none (Drupal; no shadcn, no third-party UI registry) | not applicable |

---

## Acceptance (how the build is compared)

- At the walk (49-05), each built page is screenshotted at desktop 1280 and phone 390, in the same state as its canvas picture, and put beside it by name: `1a`, `1b`, `1c`, `2a`, `2b`, `2c`, `3a`, `3b`.
- Every difference in layout, words and controls is fixed, or listed as a NAMED CHANGE with its reason. A BROKEN LOOK blocks the hand-over.
- After the build, `/gsd-ui-review 49` runs beside that canvas leg.
- If the owner's look changes a picture or a draft word, this contract is updated first, and the plans follow it.

## Plans corrected to this contract (2026-11-26)

- **49-WORDS.** Corrected to what the real pages show:
  - the title "Report overview";
  - the status choices Open / Closed / "- Any -";
  - the boxes Comment / Nodes / Post and one Filter button;
  - the row button with a small menu;
  - no message after reporting on the cut.

  Added:
  - "Comment" to "Reply" on the filter;
  - the message after Remove;
  - the phone cards.
- **49-03 Task 5.** The test "after submit the message shows once" stays. It now names this contract: the message must be made to show, since the cut shows none. The filter's "Comment" becomes "Reply", and the title stays "Report overview".
- **49-04 Task 2.** The page follows screen 1: the tab last, the table on desktop, one card per report on a phone, the message after Remove. **Task 4** compares with canvas 1a to 1c, not the Members tab.
- **49-05.** The walk compares with the canvas pictures by name and with this contract. `/gsd-ui-review 49` is added after the build.
- **49-CANVAS-MAP.** N1, N2 and N4 point to canvas screens 2, 3 and 1.

## Checker Sign-Off

**Second check, gsd-ui-checker, 2026-11-26, on 4d448ad81: "Status: APPROVED".**

| Dimension | Result |
|---|---|
| 1 Copywriting | FLAG |
| 2 Visuals | PASS |
| 3 Color | PASS |
| 4 Typography | PASS |
| 5 Spacing | FLAG |
| 6 Registry Safety | PASS |
| 7 Inventory Provenance | PASS |

FLAGs:
- **Copywriting.** "View" and "Remove" are single words. They are kept as 49-WORDS has them; "Remove post" is a possible draft for the owner's look.
- **Spacing.** The phone tabs' 14px side padding is the frame's own, not new. It is now named in the exceptions, after the check; that change was not checked again, since it was a FLAG, not a BLOCK.

**First check, on ebd55ce55: "Status: BLOCKED"** (Typography BLOCK, Spacing BLOCK; Copywriting FLAG; the rest PASS).
- **What was blocked.** Both BLOCKs were screen 1's own invented values: five text sizes, and paddings of 10, 14, 18, 28 and 20px.
- **Chief 9's answer, 11-26:** (b). Those values move onto values the site has, or onto the grid. Screens 2 and 3 stay as photographed.
- **The change.** Screen 1 was redrawn at 14 and 16px with paddings of 4, 8, 16 and 24px (4d448ad81). The canvas pictures changed, and the copy in lead-handoff is updated.
- **The other FLAG from the first check.** Two states named "caption only" had no caption on the canvas. They are now "not drawn".

**Approval.** Approved 2026-11-26 as a contract. The canvas itself still awaits the owner's look, which gates the drawn pages' build (49-03 Task 5, 49-04 Tasks 2 and 4).
