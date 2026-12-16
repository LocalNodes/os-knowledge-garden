# 22-30 Codex recheck (orchestrator, codex exec read-only, 2026-11-07, recording at 62b9eb3)

Checked all 17 window screenshots and per-step text, plus the full-page captures where needed. The Claude review section was not read. Verdicts apply to the captured states; unshown behavior remains unverified.

**1. Requested rechecks**

| ID | Verdict | Step and evidence |
|---|---|---|
| CX-01 | FIXED | **1–2:** “Import” is directly visible in the group navigation. |
| CX-02 | FIXED | **1–2:** “Import” appears as a normal, readable tab; the disabled-looking menu item is no longer the recorded route. The overflow-menu color itself is unverified. |
| CX-06 | FIXED | **8:** Past imports displays “just now”; the text capture also contains the absolute timestamp. |
| CX-13 | FIXED | **9–10:** “Group members only” is visibly selected before importing web pages, matching file upload. |
| CX-16 | PARTLY | **10–11:** “This site blocks automatic imports” correctly identifies blocking. Other unreadable-site cases are not demonstrated; see the disposition response below. |
| CX-17 | FIXED | **11:** The Source preview contains “Source: wiki.p2pfoundation.net…” without “Imported” or “Formatting was converted.” A separate new warning issue appears below. |
| CX-18 | FIXED | **11:** “Preview of the first page” explicitly labels both its provisional state and its scope. |
| CX-21 | PARTLY | **6, 12:** Still only “0 of 25” and “0 of 5.” These are initial states, so they do not prove later filenames are missing, but neither screenshots nor text demonstrate the claimed later fix. |
| CX-22 | FIXED | **6, 12:** “Keep this tab open until the import finishes.” The requirement is now explicit. |
| CX-23 | FIXED | **7:** “0 of 20 new pages are searchable so far” excludes the separately reported unreadable page. |
| CX-25 | FIXED | **7:** “Not searchable” now has an exclamation icon; the clock accompanies the temporary search delay instead. |
| CX-27 | FIXED | **13:** “0 of 5 imported.” is followed by “Import more documents”; “View imported pages” is absent. |
| CX-28 | PARTLY | **7, 13:** “Import more documents” supplies the missing noun, but still does not explain that the link returns to import options. |
| CX-31 | FIXED | **14:** The page now says, “Members can open it, but search and the AI assistant won’t find it.” |
| CX-38 | FIXED | **17:** Both “Bioregionalism” and “Cosmo-Localization” source links are fully readable to the left of the narrowed assistant launcher. |

**2. ANSWERED or DEFERRED dispositions**

AGREE accepts the stated reason or deferral; it does not mean the original concern disappeared.

| ID | Judgment |
|---|---|
| CX-03 | **AGREE** — Deferring inherited, site-wide terminology is reasonable; “Flexible group” and “Topics” remain usability debt. |
| CX-04 | **DISAGREE** — Acknowledging the missing destination but citing the copy contract does not resolve the risk of importing into the wrong group. |
| CX-05 | **DISAGREE** — Later exceptions do not correct the initial promise that “Each one” becomes searchable. |
| CX-07 | **DISAGREE** — The upload form still lacks the destination group; the same contract limitation is not a usability answer. |
| CX-08 | **DISAGREE** — Page scrolling is reasonable, but does not require leaving the long list without a nearby cue to the remaining controls. |
| CX-09 | **AGREE** — Community-defined types justify a separate configuration/copy follow-up; preselecting Reference limits the immediate burden. |
| CX-10 | **AGREE** — “If you know it” makes leaving the licence blank reasonably clear; the abbreviation remains a minor comprehension cost. |
| CX-11 | **AGREE** — The required-field asterisk convention distinguishes Credit from required fields without adding another label. |
| CX-12 | **AGREE** — Preserving the native file input reasonably outweighs this cosmetic casing inconsistency. |
| CX-14 | **DISAGREE** — Step 10 still begins with the fragment “ism”; eight rows and consistent field width have not solved paste verification. |
| CX-15 | **DISAGREE** — A no-JavaScript fallback does not explain the button’s continued role after an automatic check in the recorded JavaScript flow. |
| CX-16 | **DISAGREE** — Safe permission advice does not justify describing an unreadable licence as an established absence of reuse permission. |
| CX-19 | **AGREE** — The same community-configuration boundary as CX-09 reasonably supports a separate follow-up. |
| CX-20 | **DISAGREE** — Reporting every chosen file is sensible, but does not explain the transition from “Import 24 files” to a denominator of 25. |
| CX-21 | **AGREE** — Zero completed items reasonably explains the initial nameless state; the supplied captures still do not verify subsequent filenames. |
| CX-24 | **AGREE** — Once the first copy exists, “Already here” is accurate and the linked page provides a usable destination; same-import wording would improve clarity. |
| CX-26 | **DISAGREE** — The specified table placement leaves the scrolling problem intact, and the cited Import tab is absent from the captured report. |
| CX-29 | **DISAGREE** — A previously viewed report and an eventual one-hour warning do not give the standalone status panel an expected wait. |
| CX-30 | **DISAGREE** — The intro and unreadable-file warning do not explicitly explain whether pages waiting for search are ready for assistant questions. |
| CX-32 | **AGREE** — Attribution and the attachment display have distinct purposes; consolidating inherited attachment UI can reasonably wait. |
| CX-33 | **AGREE** — Deferral of inherited Open Social labels is reasonable; the jargon and uppercase “REFERENCE” remain. |
| CX-34 | **DISAGREE** — Site-wide access wording does not identify the current group’s answer scope; the proposed follow-up remains necessary. |
| CX-35 | **DISAGREE** — A screen-reader announcement does not resolve the sighted user’s clipped answer beginning in step 16. |
| CX-36 | **DISAGREE** — Model- or source-derived wording still affects comprehension; accurate attribution does not require abstract phrasing. |
| CX-37 | **DISAGREE** — The same applies to the overview: specialist source language can be paraphrased plainly while retaining citations. |

**3. New problems**

| ID | Seriousness | Evidence and needed correction |
|---|---|---|
| N-01 | **Slows it down** | **10–11:** The new pre-import warning says “this page couldn’t be brought in,” while the form still offers “Import 5 pages.” This reintroduces completed-action confusion outside the corrected Source preview. Use prospective wording, such as “This site blocks automatic imports. Save these pages as PDFs…” and explain the available next action. |
| N-02 | **Cosmetic; new-rule noncompliance** | **14:** The page title remains “Scanned notice,” rather than “Scanned Notice.” Other displayed imported titles include “Bike repair steps” and “Storytelling evening” (**7, 15**). The new Title Case rule has not been applied consistently to imported-page titles. |

No new jargon or privacy-default regression is visible. Both import forms now start with “Group members only.” Existing terminology findings remain covered by their original rows.

RECHECK FAIL — blocking row: N-01 (new pre-import failure-state confusion; “slows it down”).
