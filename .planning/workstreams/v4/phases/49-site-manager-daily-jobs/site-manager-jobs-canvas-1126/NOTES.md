# The site manager's daily jobs: reports, drawn 11-26 (notes for the canvas)

Drawing only; nothing here is built. Open `index.html`, which shows every picture with its caption. Each screen is also drawn live at `index.html?shot=<id>&frame=<desktop|phone>`; add `&marks=0` to see the page as a visitor reads it, with no marks. The pictures are taken with the marks on, from that live drawing (desktop 1280 wide, phone 390 wide).

**Why it exists.** Phase 49, question 3, answered by the laptop lead on 11-26: (b), drawn first. The build of these pages waits for the owner's look; the permission and access parts of phase 49 do not wait. Sample names and content only (the community, groups and people are fictional).

**How it was made.**
- **Screens 2 and 3 are Open Social's own pages**, drawn from real screenshots of the published cut (public main `156c760`, cut 1126a). The screenshots came from a local build of that commit only: `tests/walk/local.sh 156c760`, with the walk's seed, then on that local site only Open Social's reporting module turned on by hand (`drush en social_content_report`, read back in the module list), the site manager given "view inappropriate reports" and "close inappropriate reports" by hand (our module prunes them today; phase 49 grants them), and the sample people, posts and reports below. The site was stopped afterwards, nothing deleted. The real screenshots are in `source/` (`real-*.png`).
- **Screen 1 is a new page** (Open Social has no group report page), so it is drawn, in the group frame as the published cut draws it (`source/real-1-frame-*.png`).
- **Page frame.** The site bar, group header, left column, tabs and footer are taken from the approved canvas "Decisions in every group" (11-26) and corrected to the real cut: the group's description under its name, the organizer's round edit button, the tabs Stream, About, Events, Quick polls, Fund, Topics (the cut has no Members or Decisions tab), and on a phone the group card shown above the tabs (the approved canvas hid it; the cut shows it). The administration page (screen 3) is drawn in Drupal's administration look (Gin) as the cut shows it.
- **Theme sizes and spacing** are the site's own, as photographed, on every part taken from the real pages. Screen 1's own new parts (its table, cards, message, empty box and the line under the heading) were redrawn on 11-26 at sizes 14 and 16px and paddings of 4, 8, 16 and 24px (chief 9, answer (b) to the UI checker's blocks): they are invented, not photographed, so they take the grid.
- **Left out:** the floating assistant button.

## Marks
- **unmarked:** Open Social's own, or already on the site, unchanged.
- **blue, "changed, draft":** an Open Social word we change (49-WORDS "change"); draft until the owner says yes.
- **blue, "new, draft":** a new word or page; draft until the owner says yes.

## The screens

| # | Screen | Live id | Pictures | Drawn from |
|---|---|---|---|---|
| 1a | The organizer's Reports tab, empty | `org-empty` | `1a-org-empty-{desktop,phone}.png` | new page, real frame |
| 1b | The organizer's Reports tab, two open reports | `org-two` | `1b-org-two-{desktop,phone}.png` | new page, real frame |
| 1c | After "Remove" | `org-removed` | `1c-org-removed-{desktop,phone}.png` | new page, real frame |
| 2a | A member opens a post's menu | `report-menu` | `2a-report-menu-{desktop,phone}.png` | `source/real-2a-menu-*.png` |
| 2b | The Report step: reason chosen, words typed | `report-dialog` | `2b-report-dialog-{desktop,phone}.png` | `source/real-2c-modal-other-*.png` (empty dialog: `real-2b-modal-*`) |
| 2c | After "Report" | `report-after` | `2c-report-after-{desktop,phone}.png` | `source/real-2e-reported-*.png` |
| 3a | The site manager's list of reports | `sm-list` | `3a-sm-list-{desktop,phone}.png` | `source/real-3b-list-actions-*.png`, `real-3a-list-*.png` |
| 3b | The list, when no report matches | `sm-list-empty` | `3b-sm-list-empty-{desktop,phone}.png` | the same page; empty words per 49-WORDS |

## What the real pages showed (findings)
1. **No message after reporting.** On the cut the dialog closes and nothing says the report went through; Open Social's "Your report has been submitted." did not appear on the page or after a reload. The post's menu then reads "Reported", greyed. Screen 2c draws the message shown, as a draft (a question for the owner: show it, or leave the page as the cut has it).
2. **The site manager's page differs from what was read in the code** (49-WORDS is corrected): its title is "Report overview"; the status choices are Open, Closed, "- Any -" (not Active); the kind boxes are Comment, Nodes, Post with one "Filter" button (no Reset); each row's actions are one button "View Post" with a small menu.
3. **On the cut the site manager can only close a report on a group post**, not remove it: the menu holds "Close Report" only. Phase 49 (49-02) lets her remove posts outside members-only groups, so "Delete post" is drawn in the menu (draft words).
4. **Reports inside a members-only group were not made** on the local site, so screen 3 never shows them. On the cut as built they would appear in her list; that is the leak phase 49 closes (G17).
5. On a phone the administration table scrolls sideways inside its card (as drawn; the cut does the same).

## Sample content
Community "Northside Commons" (the real screenshots show the walk's site name). Groups: "Maple Street Neighbors" (anyone can read; join directly), "Garden Committee" (members only). People: Rosa Diaz (organizer of both), Sam Lee and Priya Nair (members who report), Kit Moreno (wrote the reported posts), June Park (site manager, in no group). Posts, reasons and report words are invented.

## The frame's words (Open Social's own or already on the site, unchanged; not marked)
Site bar: Home, Explore, Search or ask a question. Group header: Access permissions, New post, Invite. Group card: members, events, topics, Joined, See group information. Tabs: Stream, About, Events, Quick polls, Fund, Topics. Stream: Say something to the group, Add images, Public, Post, posted in, Community, likes, Write a comment…, Comment. Footer: a community on LocalNodes, Open source, Site terms, Get help, Hacked or phished? Administration bar: Back to site, Administration (also in the table below). "Fund" is the group's fund tab as the cut shows it; no chain or wallet word appears on any screen.

## Every other word a visitor reads (generated from the drawing, `words.json`)

| Words | Whose | Was | Note | Screens |
|---|---|---|---|---|
| Reports in this group | new, draft |  | 49-WORDS, organizer page heading | org-empty, org-two, org-removed |
| Reports from members about items in this group. Only the group's organizers see this page. | new, draft |  | 49-WORDS, line under the heading | org-empty, org-two, org-removed |
| No open reports. | new, draft |  | 49-WORDS empty list | org-empty |
| Reports | new, draft |  | new group tab, organizers only (49-WORDS) | org-empty, org-two, org-removed |
| Reported item | new, draft |  | 49-WORDS column | org-two, org-removed |
| Reported by | new, draft |  | 49-WORDS column | org-two, org-removed |
| Reason | new, draft |  | 49-WORDS column (the same word as the reporting form) | org-two, org-removed |
| Their words | new, draft |  | 49-WORDS column | org-two, org-removed |
| When | new, draft |  | 49-WORDS column | org-two, org-removed |
| Spam | Open Social's own |  | report reason term | org-two, report-dialog, sm-list |
| View | new, draft |  | 49-WORDS row action | org-two, org-removed |
| Remove | new, draft |  | 49-WORDS row action; opens the delete confirmation (Q4: delete) | org-two, org-removed |
| Close report | new, draft |  | 49-WORDS row action | org-two, org-removed |
| Other | Open Social's own |  | report reason term | org-two, org-removed, report-dialog, sm-list |
| The post is removed, and its report with it. | new, draft |  | no Open Social word fits this page; the message after Remove | org-removed |
| Report | Open Social's own |  | the post menu link | report-menu, report-dialog |
| Report as inappropriate | Open Social's own |  | dialog title | report-dialog |
| Reason | Open Social's own |  | field label | report-dialog, sm-list |
| Abuse | Open Social's own |  | report reason term | report-dialog |
| Please say what is wrong with it. Only the site's managers and this group's organizers will see your report. | changed, draft | Open Social: “Please describe in detail what you find inappropriate about this content. Your report will only be visible to the content moderation team.” | 49-WORDS, three audiences; the form in a group anyone can read | report-dialog |
| Reported | Open Social's own |  | the post menu link after reporting | report-after, sm-list |
| Your report has been submitted. | new, draft |  | Open Social's own words, not shown on the cut; drawn shown, draft | report-after |
| Report overview | Open Social's own |  | page title | sm-list, sm-list-empty |
| Status | changed, draft | Open Social: “Report Status” | 49-WORDS | sm-list, sm-list-empty |
| Open | Open Social's own |  | status choice; also Closed, - Any - | sm-list, sm-list-empty |
| Kind | changed, draft | Open Social: “Content Type” | 49-WORDS | sm-list, sm-list-empty |
| Reply | changed, draft | Open Social: “Comment” | 49-WORDS: "reply", not "comment" | sm-list, sm-list-empty |
| Pages | changed, draft | Open Social: “Nodes” | 49-WORDS | sm-list, sm-list-empty |
| Post | Open Social's own |  | kind | sm-list, sm-list-empty |
| Filter | Open Social's own |  | filter button | sm-list, sm-list-empty |
| Reporter | Open Social's own |  | column | sm-list |
| Author | Open Social's own |  | column | sm-list |
| Updated | Open Social's own |  | column | sm-list |
| Description | Open Social's own |  | column | sm-list |
| Actions | changed, draft | Open Social: “Operations” | 49-WORDS | sm-list |
| View post | changed, draft | Open Social: “View Post” | 49-WORDS: lower-case second word | sm-list |
| Close report | changed, draft | Open Social: “Close Report” | 49-WORDS | sm-list |
| Delete post | changed, draft | Open Social: “Delete Post” | 49-WORDS; shown once 49-02 lets the site manager remove posts outside members-only groups | sm-list |
| Back to site | Open Social's own |  | administration bar | sm-list, sm-list-empty |
| Administration | Open Social's own |  | administration bar | sm-list, sm-list-empty |
| No reports match these filters. | changed, draft | Open Social: “No reports available.” | 49-WORDS | sm-list-empty |
