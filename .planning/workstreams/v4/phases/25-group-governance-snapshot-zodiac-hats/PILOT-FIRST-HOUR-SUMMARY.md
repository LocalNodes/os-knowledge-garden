---
phase: 25-group-governance-snapshot-zodiac-hats
plan: PILOT-FIRST-HOUR
subsystem: a new member's first hour (guide, help, assistant replies, import)
status: complete
done_in_substance: true
checked: 2026-11-24 on main b4299b43 (lane p222-p25-backlog)
---

# PILOT-FIRST-HOUR: done in substance before this lane (no rebuild)

`add434ad` Merge branch 'pilot-first-hour': a new member's first hour (ancestry checked). The built record, screen by screen, is `PILOT-FIRST-HOUR-BEFORE-AFTER.md` (with "Changes from the plan" 1-11 and the DDEV walkthrough of 11-11). Follow-ups: `847055e9` "FIRST HOUR FOLLOW-UPS BUILT".

| Plan item | Commits | Spot check on main |
|---|---|---|
| 3. Honest "could not answer" | `1ac54383` (red), `b3f42e37`, `24d46615` (Codex fix) | `AiServiceFailureSubscriber`, `CitedAnswer` per BEFORE-AFTER § AI assistant |
| 7. Help that exists, reports that tell the truth | `e56c11f5` (red), `c23d0d4b` | `/help` page, `localnodes-get-help.html.twig` |
| 4. Image-only scans and very short files | `670bad9d` | "can't be prepared" list, `SearchStatusController.php` |
| 5. Finished importing joins ready to ask | `670bad9d`, `24d46615` | all-clear "All documents with enough readable text" |
| 1. Guide reaches reading and asking | `1b38c19b` | guide step 6, welcome mail |
| 8. Audience and scope in plain words | `03a82053` | chat input names the group; search page says what goes to the AI service |
| 9. Changes to house records explicit | (in `670bad9d`/upload work) | `localnodes_import/js/upload.js:157` "Stop remaining uploads"; import report "Replace with the website's current text" |

Ten launch-gate todos were filed by `7aee95df`.
