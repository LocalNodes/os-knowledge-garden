# Phase 49: each page and the approved screen it implements

Rule (owner through the laptop lead, RULES-FOR-LANES-1125 "CHANGED 11-26 01:56"): the approved canvas is the acceptance test. **No page in this phase has an approved screen** (`~/Code/localnodes/lead-handoff/chief/APPROVED-CANVASES-1126.md` has none for reporting, moderation or site pages). The chief was told in the plan report. The reporting screens are Open Social's own; 49-01 Task 1 makes real screenshots of them in our theme on a local build, desktop 1280 and phone 390, into `~/Code/localnodes/lead-handoff/site-manager-jobs-screens/`, for the laptop lead to show the owner as a NAMED CHANGE before the build ships. Q3 answered (b), laptop lead 11-26: the organizer's page (N4), the Report step (N1) and the site manager's list (N2) are drawn first in `site-manager-jobs-canvas-1126/`; the build of those pages waits for the owner's look; the permission and access parts do not wait.

| # | Page and state | Plan, task | Approved screen | Screenshot (49-01 T1 before the build; 49-05 after) | Fallback for the look rule |
|---|---|---|---|---|---|
| N1 | A member reports a post (the modal open, Other chosen, the help line) | 49-03 | drawn: canvas screens 2a to 2c (49-UI-SPEC), owner's look awaited | `01-report-post-{desktop,phone}.png` | the post's own stream page |
| N2 | The site's reports list with one open report outside groups and one in an open group | 49-03 | drawn: canvas screens 3a, 3b (49-UI-SPEC), owner's look awaited | `02-reports-list-{desktop,phone}.png` | `/admin/people` (same admin theme) |
| N3 | Closing a report (the action chosen, then the list after) | 49-03 | no approved screen (Open Social's) | `03-close-report-{desktop,phone}.png`, `03b-after-close-…` | N2 |
| N4 | The organizer's Reports page in their members-only group, one open report | 49-04 | drawn first (Q3 answered (b), 11-26): `site-manager-jobs-canvas-1126/` screen 1 (empty, two reports, after Remove); approved once the owner has looked | 49-01 T1 cannot photograph it before it exists: it photographs the nearest state (the organizer on the group's Members tab) and 49-05 photographs N4 | the group's Members tab |
| N5 | The site manager's list while a report inside a members-only group is open (must show nothing of it) | 49-03 | no approved screen | `05-list-members-only-hidden-{desktop,phone}.png` | N2 |
| N6 | Edit a site page written by another account (site manager) | 49-02 | no approved screen (Open Social's edit form, unchanged) | `06-edit-site-page-{desktop,phone}.png` | the guide page's edit form |
| N7 | Remove a topic (the delete confirmation) | 49-02 | no approved screen (Open Social's, unchanged) | `07-remove-topic-{desktop,phone}.png` | — |
| N9 | Reporting settings (administrator) | 49-03 | no approved screen (Open Social's) | `09-report-settings-{desktop,phone}.png` | — |
| N8 | Block a person on People | — (already built) | no approved screen | `08-block-{desktop,phone}.png` | — |

After the build, 49-05 puts each built screenshot beside its 49-01 picture and writes every difference (layout, every word, each control and what it does); each is fixed or listed as a NAMED CHANGE.
