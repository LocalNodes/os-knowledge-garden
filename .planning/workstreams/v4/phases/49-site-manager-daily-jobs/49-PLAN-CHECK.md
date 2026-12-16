# Phase 49: plan check (Codex, static reading, rating paragraph of 11-26 in every brief)

Briefs and full outputs (local, not in git): `.chief-reviews/49-plans-codex-brief.md` (first and second pass, the same brief), `.chief-reviews/49-plans-codex-first-pass.md`, `.chief-reviews/49-plans-codex-second-pass.md`, `.chief-reviews/49-plans-codex-confirm-brief.md`, `.chief-reviews/49-plans-codex-confirm.md`. Gemini prompt written, owed, not a gate for test-network sites: `.chief-reviews/49-plans-gemini-prompt.md`.

| Read | Ref | Verdict line | Taken |
|---|---|---|---|
| Codex first pass | `2257011f` | VERDICT: not ready (2 HIGH, 6 MEDIUM, 2 LOW) | all ten in one fix round, `78a287ec` |
| Codex second pass, fresh session, same brief | `78a287ec` | VERDICT: not ready (3 HIGH, 1 MEDIUM, 3 LOW) | one bounded round (standing leave for unbuilt plans), `7f4ddf5c` + `722d31d4` |
| Codex scoped confirm, fresh session | `722d31d4` | VERDICT: not clean (0 HIGH, 0 MEDIUM, 1 LOW); all seven second-pass findings CLOSED | the LOW (a settings description promising more than the code does) fixed in words only after the confirm, not re-read |

First-pass findings, one line each: (H) report rows reachable through a copied or other view → filter keyed on the query's tables; (H) a queued report alert after a privacy change → no generic alert for members-only reports, recheck at delivery; (M) our route check must not replace the stock duplicate-report check; (M) replies judged on their own author; (M) "delete all comments" also gives edit → dropped, delete-only hook; (M) cross-module service breaks a fresh install → plain class, fails closed; (M) walk machinery must be extended; (M) help text untrue for open-group organizers → three audiences; (L) organizers' email setting; (L) words list incomplete.

Second-pass findings: (H) Views UI lets an administrator read any content → "administer views" withheld from every site role; (H) stored notices and the bell count survive a privacy change → rows removed on the change, list query filtered, browser test; (H) Group builds the Views SQL first → database-level query alter, rewriting on and off, pager-of-one test; (M) admin-role test expectations belong to G15's cut; (L) photos are posts; (L) settings screen words; (L) empty text.

## Scope against the brief, item by item

| Brief item | Plan, task | Check |
|---|---|---|
| Register the ruling with his words, next free id, first commit | first commit `57429727` took G16, free on every branch then; hub main took G16 for another ruling meanwhile, so the merge of main renumbered this row G17 | covered |
| Closed-but-listed counted as members-only unless the register says otherwise | 49-CONTEXT D-01, Q5 | covered by the code's rule wherever items are for members; one shape asked (Q5) |
| How "outside members-only groups" is enforced for edit and delete, the access path that refuses inside | 49-RESEARCH §1; 49-02 tasks 2, 3 | covered: Group forbids in every group, a calculator allows in groups that are not members-only, an item-level refusal for site-permission holders inside |
| Tests per kind (post, topic, event, reply), for a manager in no group and one who is a plain member | 49-02 tasks 1, 4 (photo and both reply kinds added) | covered |
| Organizer moderates: confirm they can, add if not | 49-RESEARCH §1 (group_manager role); 49-02 task 3 `OrganizerRemovalTest` | covered, nothing to add |
| What turning on reporting adds (routes, permissions, flags, emails, config); install by requirements and config/install; no update hook, no entrypoint line | 49-RESEARCH §2, §4; 49-03 task 1 | covered |
| What a redeployed site gets, proven on the existing-site leg | 49-REDEPLOY; 49-05 task 3 | covered |
| Who sees the reports list, what each row shows; members-only reports show nothing to the site manager | 49-RESEARCH §3; 49-03 tasks 2-4 | covered (list, copies, counts, close, flagging access, notices, digest, generic alert, bell, export) |
| Routing to the group's organizers | 49-03 task 4; 49-04 | covered; Q2, Q3, Q6 |
| What the reporter sees | 49-RESEARCH §2; 49-WORDS; 49-03 task 5 | covered |
| Screens: real screenshots first, desktop and phone, into site-manager-jobs-screens | 49-01; 49-CANVAS-MAP | covered; N4 has no Open Social screen (Q3) |
| Every visitor string listed, plain | 49-WORDS | covered; 49-01 adds what the screens show |
| Walk: three daily jobs, a member reporting, the refusals inside a members-only group | 49-05 | covered, acting leg local only |

## Goal-backward

A member reports (49-03) → the report reaches the site managers' list and notices when the item is outside members-only scope (49-03) or the group's organizers' tab and notices when inside (49-03, 49-04) → the reader removes the item (49-02 access) and closes the report (49-03, 49-04) → the walk proves it on a built site and on a redeployed one (49-05).

## Dependencies and waves

1: 49-01 (pictures, no repo change). 2: 49-02. 3: 49-03. 4: 49-04. 5: 49-05. Outside: the administrator-role work on hub main; G15's allow list (hard cut condition, D-09, Q8); the merged redeploy step.

## Not re-read by a reviewer

Changes made after the scoped confirm, at the planning lead's own reading (advisor check): D-09 moved from "this phase withholds administer views" to a hard cut condition plus Q8; D-04 narrowed for event co-organizers; Q5 reworded to the brief's default; Q7 and Q8 added; 49-01 and 49-REDEPLOY brought in line; the export row; the log line counts only.

## Second pass independence

The second Codex pass ran in a fresh session with the unchanged brief, but the plans it read pointed at the first pass's output file (`.chief-reviews/49-plans-codex-first-pass.md`, named in 49-CONTEXT D-10), and its log shows it opened that file. It was not blind to the first pass.
