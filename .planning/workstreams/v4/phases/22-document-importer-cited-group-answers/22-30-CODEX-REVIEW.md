# 22-30 Codex walkthrough review (blind; run by the orchestrator, codex exec read-only, 2026-11-07, on a11y/walkthrough after fixes)

The main choices are understandable once you reach Import. The biggest problems are finding it, reconciling the file counts, and distinguishing “imported” from “ready for the assistant.”

These findings describe likely first-time reactions, not recorded statements from the organizer. I excluded the PHP warnings, unchanging search count, recorded AI sources, and empty search results as instructed. No confirmed product defect blocks the whole goal in this recording.

## S1 — Group’s Import tab and getting to it

| Step | On-screen text | Finding and likely first-time reaction | Seriousness |
|---|---|---|---|
| 1–3 | “Manage members”; hidden “Import” | Import is behind a small, unlabelled arrow immediately beside Manage members. An organizer could mistake it for a members menu and look elsewhere for documents. | Slows it down |
| 3 | “Import” | The menu item is pale grey and looks disabled, although it works. Someone may assume importing is unavailable or requires additional permission. | Slows it down |
| 1–4 | “Flexible group”, “Stream”, “Topics” | These are unexplained product categories. “Flexible group” is especially opaque; “Topics” does not naturally mean imported documents. The empty-state explanation helps only after finding Import. | Slows it down |
| 4, 10 | “Bring in your group’s documents”; “this group” | The group’s name disappears from the import screen. Someone managing several groups must remember which group they entered before adding documents. | Slows it down |
| 4, 10 | “Each one becomes its own page that members can search” | This promises searchability for every item. The later scanned-file exception and search delay contradict that expectation. This matches the contract, but the contract’s wording overpromises. | Slows it down |
| 10 | “7 November 2026, 04:05” | Past imports uses an absolute time for an import made moments ago. The rule requires relative times under 24 hours. | Cosmetic |

## S2 — Upload files

| Step | On-screen text | Finding and likely first-time reaction | Seriousness |
|---|---|---|---|
| 5–7 | “Upload files”; “Import 24 files” | The form does not name the destination group, and the group navigation disappears. Someone may hesitate before importing because they cannot verify where the files will go. | Slows it down |
| 6–7 | “25 files chosen. 24 can be imported.” | The expanded file list pushes visibility, the rights checkbox, and the import button several screens away. There is no nearby action or cue to the remaining form; someone may wonder whether choosing the files already started uploading them. | Slows it down |
| 5, 7 | “Type of page”; “Reference” | The help explains filtering, but not what the types mean or which to choose. The available “Content” and “Dialog” options are particularly unclear. An organizer bringing in mixed documents has to guess whether Reference is appropriate for everything. | Slows it down |
| 5, 7 | “Licence (if you know it)”; “CC BY 4.0” | The optional wording is helpful, but the example is an unexplained licence abbreviation. An organizer with ordinary internal documents may wonder what belongs here and whether leaving it blank affects sharing rights. | Slows it down |
| 7 | “Credit”; “Who wrote or published these files?” | Credit is optional in the contract, but is not explicitly labelled optional. For 25 files with different authors, the organizer must decide whether to enter a shared credit or leave it blank. | Slows it down |
| 5–6 | “Choose Files” | The visible native button uses title case, while the surrounding label and contract say “Choose files.” | Cosmetic |

The spreadsheet refusal is clear: it explains the limitation and gives a concrete next step. Its inability to import is not itself a usability defect.

## S3 — Import web pages

| Step | On-screen text | Finding and likely first-time reaction | Seriousness |
|---|---|---|---|
| 11–12 | “Public — Anyone, including search engines.” | Public is selected by default here, whereas file upload defaults to Group members only. The unexplained change can surprise someone doing both parts of the same group-document task. They must notice that the imported copies will have a different audience. | Slows it down |
| 12 | “Paste one address per line” | The narrow address box wraps long addresses across several visible lines and is scrolled so the first address begins with only “ism” visible. Someone checking their paste must distinguish wrapped lines from separate addresses and scroll to verify all five. | Slows it down |
| 11–13 | “Check licences” | A licence warning appears after pasting, yet the checking button remains without an explanation. It is unclear whether the check already ran, whether pressing it is required, or whether it can resolve the warning. | Slows it down |
| 12–13 | “This site doesn’t say its pages can be reused.” | The message does not distinguish a confirmed absence of reuse permission from an inability to read the site’s licence. An organizer cannot tell how conclusive the warning is or what the check established. | Slows it down |
| 12–13 | “Formatting was converted…”; “Imported 7 November 2026” | Before pressing Import, the Source box claims that conversion and importing have already happened. Someone may think pasting the addresses imported a page automatically and wonder what “Import 5 pages” will do next. | Slows it down |
| 13 | “Source: … /Bioregionalism” | The Source box describes only the first of five pages and is not labelled as a preview or example. Someone must guess whether only that page was recognized or whether this represents all five. | Slows it down |
| 11–13 | “Type of page”; “Reference” | The same unexplained classification choice from S2 recurs. Nothing explains whether wiki pages should use Reference or another type. | Slows it down |

## S4 — Import progress and report

| Step | On-screen text | Finding and likely first-time reaction | Seriousness |
|---|---|---|---|
| 7–9 | “Import 24 files” → “0 of 25” → “21 of 25 imported.” | The denominator changes without explaining that the refused spreadsheet is included in the report. Someone may wonder whether an extra file was uploaded or the spreadsheet was processed despite being excluded. | Slows it down |
| 8, 14 | “0 of 25”; “0 of 5” | The progress display omits the current item’s name and does not say whether it counts processed or successfully imported items. The contract calls for “‹i› of ‹N›: ‹name›.” These captures do not establish whether later updates provide it. | Slows it down |
| 8, 14 | “You can keep this tab open.” | This does not answer the practical question: must the organizer stay here, or can they leave safely? Someone may wait unnecessarily because they fear interrupting the import. | Slows it down |
| 9 | “The rest are usually ready within a few minutes.” | “The rest” includes the scanned page that the report says cannot be searched. Someone may wait for all 21 to become ready, although only 20 are waiting. This is a wording problem independent of the test site’s fixed zero count. | Slows it down |
| 9 | “Already here”; “This file is already in the group.” | On this first import, the duplicate appears alongside another file named “copy-of-pdf-03.pdf” with the same page title. The report does not explain that the duplicate matches another file in this import. Someone may think the supposedly empty group already contained documents. | Slows it down |
| 9 | “Not searchable” | The scanned-file explanation is useful, but its yellow clock badge suggests a temporary wait. That conflicts with the permanent unreadable-text condition described beside it. | Slows it down |
| 9 | “View imported pages”; “Import more” | Both next actions come after the entire 25-item results table. Someone who has read the failures must scroll through every successful item before finding how to continue with the wiki pages. | Slows it down |
| 15 | “0 of 5 imported”; “View imported pages” | The primary button offers imported pages after a run that imported none. Someone may think some wiki pages succeeded after all, or be unsure whether the button opens earlier file imports. The PDF recovery route is clearer than this primary action. | Slows it down |
| 9, 15 | “Import more” | The action omits the noun required by the button rule and does not name its destination. “Back to import options” would explain where it goes. | Cosmetic |

The blocked-wiki error correctly explains what happened and links to Upload files for recovery. The intentional blocking is not a finding.

## S5 — Search status

S5 appears within step 10 rather than as a separately recorded screen.

| Step | On-screen text | Finding and likely first-time reaction | Seriousness |
|---|---|---|---|
| 10 | “20 waiting to be added to search” | This panel gives no expected wait or next-step guidance for pending pages. Viewed independently of the report, it leaves the organizer guessing whether to wait, refresh, or repeat the import. | Slows it down |
| 10 | “0 of 21 imported pages are searchable.” | The panel does not explicitly connect this status to the assistant’s ability to answer from the documents. For the assigned goal, someone must infer whether to open the assistant now or wait until search is ready. | Slows it down |

“Refresh search status,” the relative “Updated just now,” and the “0 of 21” count format follow the copy rules. The zero value itself is excluded as test setup.

## S6 — Source box on an imported page

| Step | On-screen text | Finding and likely first-time reaction | Seriousness |
|---|---|---|---|
| 16 | “Scanned notice”; “Source: uploaded file scanned-notice.pdf” | The page does not carry forward the report’s warning that its text cannot be read or found by the assistant. Someone opening the page directly may assume this successful import is ready for questions. | Slows it down |
| 16 | “Source: … scanned-notice.pdf”; “Files” | The same file is offered in both the Source box and the attachment card without distinguishing their purpose. Someone may pause to decide whether one is the original and the other a converted copy. | Slows it down |
| 16 | “REFERENCE”; “Follow content”; “Group” | The surrounding page returns to system terminology and shorthand. Reference is unexplained, “content” is less concrete than “page,” and “Group” is less explicit than the form’s “Group members only.” REFERENCE also breaks sentence case. | Slows it down; casing is cosmetic |

The file Source wording and import date otherwise match the contract. The recording does not establish a missing credit or licence because neither was supplied.

## S7 — AI assistant’s answer

| Step | On-screen text | Finding and likely first-time reaction | Seriousness |
|---|---|---|---|
| 18 | “AI assistant” | The open panel does not identify the group or state its answer scope in the visible area. After visiting an imported page and returning to the group, someone must infer whether this assistant uses this group’s pages or the whole site. | Slows it down |
| 18 | “such as watersheds and living landscapes…” | The visible answer starts midway through a sentence; the question and beginning of the answer are above the small conversation viewport. Someone must discover how to scroll within the panel to read the response in context. | Slows it down |
| 18 | “administrative abstractions”; “ordering of seasonal cycles”; “guiding principles of the natural order” | The answer uses abstract language where the question asks for a simple explanation. An organizer may follow the citation merely to understand the answer’s wording. | Slows it down |

The visible header identifies AI, and numbered citations lead to a Sources list. The captures do **not** establish whether the required introductory message and source-checking reminder appeared earlier, so I would not report them as missing. Writer attribution cannot be verified without the underlying source passage.

## S8 — AI overview on search

| Step | On-screen text | Finding and likely first-time reaction | Seriousness |
|---|---|---|---|
| 19 | “dynamic potential of globally distributed knowledge commons”; “localized production of value” | The overview repeats specialist language without explaining it. Someone looking for a quick understanding must decode several concepts before benefiting from the summary. | Slows it down |
| 19 | “Sources”; “AI assistant” | In the window screenshot, the closed assistant bar covers parts of both overview source links. It obstructs the very links people are told to check, requiring scrolling or repositioning to read them. | Slows it down |

“AI overview” and “Written by AI from pages you can see. Check the sources.” satisfy the visible disclosure requirement. I found no copy that assumes the community is a physical place.
