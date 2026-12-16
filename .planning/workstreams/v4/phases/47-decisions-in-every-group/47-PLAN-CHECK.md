# Phase 47: plan check (by the planning lead, by hand; no checker agent was used)

## Scope against the brief, item by item

| Brief item | Plan | Check |
|---|---|---|
| Kind question with preview line; Save the only confirm; no later set-up step | 47-03 tasks 3, 5, 6 | covered; starting groups get their template by cron once the organizer is active (Q13) |
| Decisions in every group with default rules | already true (RESEARCH §1); 47-03 keeps General on defaults | covered, no rules data written |
| Member first screen | 47-02 task 2 | covered, canvas words |
| Organizer first screen | 47-02 tasks 2, 3 | covered; Q7, Q8 gate small details |
| "Decision rules" opens a rule-change decision | 47-02 task 4 | covered; Q2 for the not-yet-listed organizer |
| Members decide automatically where every way in needs approval or invite | 47-01 | covered, new joins + cron catch-up |
| Demo groups with decisions on and one example decision | 47-04 | covered on fresh install; texts are Q6 |
| Feature switches only a caption | RESEARCH §8 | not built, not needed |
| Look rule against the canvas | 47-02 t5, 47-03 t7, 47-05 | covered |
| Existing groups on existing sites; walk's existing-site leg | 47-REDEPLOY.md, 47-05 t3 | covered; no update hook, no entrypoint line |
| Words from the canvas; no chain words | every plan's must_haves quote the canvas | no word in a plan is new except "(you)", "Organizer", "Show all", "Showing 5 of N members.", which are on the canvas |
| Held work out | CONTEXT "Out of scope" | none touched |

## Goal-backward

- A person creating a group sees the kind question and saves once → 47-03. The group has a Decisions page with rules → existing code. Someone can propose: automatic groups at once (47-01), open groups after the organizer's first list (47-01 + 47-02). The rules can be changed only by a decision → 47-02 task 4 and existing `DecisionRules` locks. Demo visitors see a decision → 47-04 (fresh install).

## Failing-first tests named

47-01 `WhoDecidesByDefaultTest` (12 cases) and the fixture changes of task 5; 47-02 `DecisionsFirstScreensTest` (12 cases), `FirstListLiveTest` (2) and the rewritten in-flight asserts; 47-03 `GroupKindOnCreateTest`, `GroupKindTest` (16 cases) and `GroupKindLiveTest` (2); 47-04 `DemoPluginsTest` change and `DemoDecisionTest` (4 cases); 47-05 walk pages and the existing-site leg. Each task 1 is red on the joined ref before any product change.

## Dependencies and waves

1: 47-01. 2: 47-02 and 47-03 (both need 47-01's JoinRule; they touch different modules except that both read JoinRule). 3: 47-04. 4: 47-05. Outside: the in-flight branch `first-decision-on-an-existing-group` on main; the redeploy module fix; the walk lane's existing-site leg and look rule.

## Risks found while checking

- **R1 (RESEARCH §4 inference):** the creator being a manager when the save handler runs. 47-03 task 1 proves it first; if false, the handler moves to `hook_group_insert` after the membership or to a post-save callback, and the plan says which.
- **R2 money (D20):** in an automatic group every member answers money decisions. Owner-approved design; noted, not a finding.
- **R3 privacy:** the first-list box lists names. It shows only to people passing the list page's own access, who already see those names there. 47-02's outsider and second-person cache tests guard it.
- **R4:** hiding Open Social's Type field on a site whose manager filled that vocabulary loses that field on our forms. That is the lead's answer as drawn (L2).
- **R5:** the House preview line's "members called house members" is true because Q1 was answered A (11-26): 47-03 task 8 shows the kind's words on the group's Members page.
- **R7 (checked after the review round):** the community-wide group must allow "Open to join" (`FirstLanding.php:232-235`), so the join rule leaves it with the organizer choosing; nobody who registers is put on its list automatically (D20 money decisions there stay with people the organizer adds).
- **R8 (checked after the review round, not read by a reviewer):** the starting-group cron step skips groups with any set-up record or rules version and never retries a refusal (47-03 task 5).
- **R6 the cron catch-up** approves members with no entry in automatic groups, 50 per pass from a cursor kept in state, so a large site finishes over several passes (tested in 47-01).

## Review round (Codex twice on 3378b3a1e, same brief; one fix round)

Both passes: VERDICT FAIL. Same HIGH in both (starting-group confirmation at creation would stop sign-up provisioning: the organizer is blocked). Fixed in 47-03 task 5 by a cron step after activation; OrganizerCommands untouched. MEDIUMs fixed: catch-up keyed per member, not per group (47-01); emptied list vs first list (47-02); Type hidden in `#after_build` (47-03); one canonical kind id (47-03); demo idempotency by key-value (47-04); fixtures planned explicitly (47-01 task 5); demo plugin order after extras, social_demo fallback kept (47-04). LOWs fixed: `reader_line` declared in the theme hook (47-02); JavaScript tests added (47-02, 47-03). Ratings are the reviewer's; none relabelled. Reports: `.chief-reviews/47-plans-codex-first-pass.md`, `.chief-reviews/47-plans-codex-second-pass.md` (local, not committed).

## Scoped confirm of the fix round (Codex, fresh session, static reading, on ce7b96af9)

"VERDICT: CLOSED WITH FINDINGS — The original findings are closed in the plans, with two new LOW, unlikely gaps remaining."

The HIGH is closed in the plans, and so is every earlier MEDIUM and LOW. The two new findings are LOW, unlikely (the reviewer's rating, not changed), and both are fixed in the same commit as the laptop lead's answers:
- **Kind saved before the cron step:** an organizer's kind saved on the edit page cancels the suggested starting template (47-03 task 5, with a new test).
- **Demo round and mapping:** each demo round and its mapping are saved in one transaction (47-04 task 2, with a new test).

The bounded round ends here. Report: `.chief-reviews/47-plans-codex-confirm.md` (local).
