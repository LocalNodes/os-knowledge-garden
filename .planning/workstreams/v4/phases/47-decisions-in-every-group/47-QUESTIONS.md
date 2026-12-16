# Phase 47: questions for the laptop lead

Each is a place where the canvas has no words or no answer that a plan needs. Each one holds back only the task named. Recommendation first.

- **Q1. Where do a kind's words show?** (47-03) Today the template's words ("House member", "Organizer", "house") show only on the old set-up preview, which this phase removes. So the House preview line's "members called house members" and "the kind changes the words only" would change nothing anyone reads. Options: (A) show the kind's member and organizer words where Open Social shows a member's role in this group (the group's Members page), one small task; (B) keep it as stored data now and show it in a later phase, accepting that the preview line promises something not yet visible; (C) the owner rewords the House line. **Recommend A.**
- **Q2. "Decision rules" for an organizer not on the list yet.** (47-02) The new-decision page refuses anyone not on the list, and on screen 3 the organizer is not on it until they press "Add N people". Options: (A) the line shows without a link until they are on the list; (B) the link shows and leads to the first list; (C) hide the line until then. **Recommend A** (same words, nothing new).
- **Q3. A member not on a list that has people (open group).** (47-02) The canvas draws only the empty list. Options: (A) "In this group, the organizer chooses who decides." (the first half of the canvas sentence); (B) nothing. **Recommend A**: the look rule wants a sentence saying who can act.
- **Q4. Stored reasons and the stale-page refusal.** (47-01, 47-02) The first list and automatic additions store a reason; nobody reads roster reasons today. Recommend internal codes `first_list` and `automatic`, not words. If the first list was already made by someone else while the page was open, recommend no message: the page reloads and shows the list as it now is. Yes, or words?
- **Q5. The later-changes list page still says "roster" throughout** ("Record roster change", "On the roster", "Approve to respond to decisions"). NOTES says "the people who decide" stands in for "roster" wherever a visitor reads it. Recommend a separate wording pass with the canvas's words, outside this phase; or does he want it in phase 47?
- **Q6. The demo example decision.** (47-04) Text per demo group (none written), and its state: (A) open, with one or two demo responses so it looks lived in, closing after 7 days on a long-lived demo; (B) open with no responses; (C) recorded from a meeting (never expires, but shows no responding). **Recommend A**, everyday type, no amount; the chief or lead supplies the five texts or asks a lane to draft them for his yes.
- **Q7. Which organizers start ticked?** (47-02) "The organizer is ticked by default." A group can have more than one organizer. Recommend: every organizer of the group starts ticked; the one viewing reads "(you)".
- **Q8. "Add 1 people".** (47-02) The button follows the ticks; for one person, recommend "Add 1 person".
- **Q9. Words on the edit page under the kind.** (47-03) The creation line "after you save" and the preview line do not fit an existing group. Recommend the radios with their one-line descriptions only, and the existing sentence "An organizer can change the kind later…" left out on the edit page.
- **Q10. Switching to House later: the five example pages?** (47-03) As drawn, "the words only". Recommend: no pages are added on a later switch.
- **Q11. Which demo groups get an example decision?** (47-04) "Demo groups come up with … one example decision." Recommend every demo group, one each.
- **Q12. A group that changes its join method later.** (47-01) Open → invite-only: recommend (updated in the review round) the group then follows the rule fully: every member with no entry is added at the next cron pass, new members at once; anyone the organizer removed or disputed stays as they are. Invite-only → open: everyone already on the list stays; new members are not added. Yes?
- **Q13. Starting groups made at sign-up.** (47-03) With no later set-up step, recommend a starting group's named template (e.g. house) is applied automatically, as the organizer, within a minute of the organizer's account being turned on after the first payment (not at creation: the account is blocked then). The five example pages then appear without the organizer doing anything. **This also fires on a redeployed site** whose starting group named a template that was never confirmed in the old picker: that group gets its template (words, five example pages) at the first cron pass, unless it already has rules of its own (then it is left alone). Yes?
- **Q14. Removed set-up address.** (47-03) Recommend /group/{id}/setup redirects to the group's Decisions page rather than answering "not found".

## Answered by the laptop lead, 2026-11-26 (relayed by the chief, msg_bf1f7d8a777a)

- **Q1: A.** The kind's words show on the group's Members page. Added as 47-03 task 8.
- **Q3: yes:** "In this group, the organizer chooses who decides." (47-02)
- **Q6 and Q11: yes:**
  - one open example decision per demo group;
  - an everyday subject fitting that demo's audience;
  - one or two demo responses;
  - no amount;
  - no real organisation, person or address.
  
  The texts are drafted in `47-DEMO-DECISIONS.md` for his look before 47-04 is built. That plan's first step says so.
- **Q13: yes, both halves:** the template is applied within a minute of activation, and once on a redeployed site whose starting group never had its template confirmed, unless that group already has rules.
- **Q2, Q4, Q7, Q8, Q9, Q10, Q12, Q14:** the recommendations are accepted.
- **Q5: CHANGED.** The list page's word "roster" is reworded to "the people who decide" inside this phase, wherever a visitor reads it (page title, links, messages). Internal names in code may stay. Added as 47-02 task 6; the drafted strings are there.

## New question from the answers

- **Q15.** "Roster" is also on pages other than the list page, where a visitor reads it:
  - the decision page's counts and state lines (`DecisionRegister.php:541-601,652`, for example "opening roster: @count people" and "Everyone on the opening roster agreed");
  - the rule lines on the new-decision page and the decision page (`DecisionRulesManager.php:105-115`, "…of the roster to respond within @days days").
  
  Does the Q5 rewording cover these too? Recommend yes, in the same task, with the same drafted-strings table for his look. The rule lines are also read by 47-03's "What are the rules?" check, which compares against the canvas sentence only. Until answered, 47-02 task 6 does the list page and its messages only.

## Answered 11-26, second round (the laptop lead, through the chief)

- **Q15: yes.** "The people who decide" is used in the decision pages' counts and rule lines too (47-02 task 7, with the drafted strings).
- **The nine pages with no approved screen (N1 to N9): GO.** They are built from the captions and his answers, with no drawing first. A real screenshot of each goes to him as a NAMED CHANGE before it ships.
- **The 22 example decisions:** approved as drafted. Each stays open with its one or two Agree responses.
- **The list-page strings (the laptop lead, 11-26):** lines 1, 2, 3, 4, 6 and 10 are accepted as reworded. His own words for the rest:
  - line 5: "Stop this person deciding";
  - line 7: "Removing someone while a decision they are part of is open withdraws that decision; its responses stay in the history.";
  - line 8: "Save this change" / "The change is saved.";
  - line 9: "no longer decides" / "does not decide".

  They are written word for word in 47-02 task 6.

## Answered 11-26, on the UI contract (the laptop lead, through the chief, msg_fc924ad29182), literal

"Decisions in Every Group: 1 (a). 2 (a), after the checked line confirms Open Social's field is tick-several. Both as named changes with screenshots; redraw the two screens the same day, marked changed. The teal underline: named change, fine. The side-by-side of the overlapping words: yes, before either is built into the same page. The owner is away until morning; collect named changes for one look, do not hold the build for them."

- **NC-3 (C-Q1):** no "Decision rules" link until the organizer is among the people who decide (Q2 stands); named change.
- **NC-1:** Join method stays Open Social's tick boxes. Checked line (installed source, 11-26): `core.entity_form_display.group.flexible_group.default.yml:130` widget `options_buttons`, `field.storage.group.field_group_allowed_join_method.yml:16` `cardinality: -1` → tick boxes, several allowed. Named change.
- **NC-2:** the teal tab underline; named change.
- Redrawn the same day, marked changed, beside the approved files: `decisions-every-group-canvas/index-changed-1126.html` and `0{1,2,3}-*-{desktop,phone}-changed.png`.
- The overlapping words (47-02 t7 "agreed early" vs phase 50 row 14.1; the list page) are built into no shared page before the chief answers.

## Answered 11-26 (the laptop lead, through the chief, msg_19a1d752436d), literal

"(b): leave the page's present sentence until the owner has looked." The decision page's "agreed early" sentence ("Everyone on the opening roster agreed, so it closed early.") stays as built; it is out of 47-02 task 7, waiting for the owner's look at the decisions-pages canvas (phase 50 row 14.1). Chief, same day: any other t7 string that phase 50's canvas draws differently waits the same way; t7 strings that are only "roster" rewordings, not drawn differently there, are built and listed as the one named change.

## Rulings relayed with the successor's task (the chief, 11-26 05:14)

- **A small extra plan right after 47-01** (the laptop lead, msg_fcc4c08d7334), from the UI review of the first-decision cut (`cut-walks/first-decision/ui-review-f13bbc5/47-UI-REVIEW.md`): (A) "roster" on the new-decision and respond pages ("the current roster", "two-thirds of the roster", "everyone on its roster") → "the people who decide", listed with the other roster rewordings as one named change; (B) "Open decision" and "Save response" become the theme's teal main button, with a gap between the intro paragraph and the first field on both pages. Red first, Codex twice. Written as `47-06-PLAN.md`.
- **The owner is away until morning:** named changes are collected for one look; the build does not wait for them.
- **The flow's command files:** `/home/dev/Code/localnodes/fresh3-orca/.claude/commands/` (`gsd-ui-phase.md`, `gsd-ui-review.md`). The UI review needs a SUMMARY file per plan, written as each plan is finished.
- **Not this phase's:** the assistant button on a phone (lane assistant-button-on-a-phone); the respond page's missing group frame and "Facilitator" (the decisions-pages work, phase 50); the group frame differences (named for the owner by another worker).
