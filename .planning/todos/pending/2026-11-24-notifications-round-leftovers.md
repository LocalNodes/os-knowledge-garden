---
title: Leftovers from the round on who may open a notice
created: 2026-11-24
area: notifications
gate: pilot
---

# Leftovers from the round on who may open a notice

The round on branch `notifications-joined` (`96b56b7c..56fb0da9`) was read by two reviewers, both at 0 HIGH. Their results:

- Codex: `~/Code/localnodes/lead-handoff/chief/reviews/notifications-round-38e15332-codex.md` (0 HIGH, 1 MEDIUM, 2 LOW)
- Gemini: `~/Code/localnodes/lead-handoff/chief/reviews/notifications-round-56fb0da9-gemini.md` (0 HIGH, 1 MEDIUM, 4 LOW)

Both are from reading. Nothing here lets anyone open a notice the rules refuse; every item below refuses too much or keeps too little cache data.

## MEDIUM (both reviewers)

The house rule's check for opening a notice (`GroupNoticeCleanup::opens()`, through `viewTargets()` in its opening mode) still asks the records as well as the item: a mention, a like, a report, a group's content record. It also follows a group invitation or a membership request to the account. So it can refuse a recipient who may view the item, or whose item is gone. It errs to refusing.

Do: in opening mode, ask the item, not the records, the same way the notifications rule does (`ActivityRecipientOnlyFilter::noticeItems()`), and leave a group invitation and a membership request as the thing asked. The mail mode stays as it is. Failing first: a recipient who may view the item but not its record opens the notice. Gemini notes one consequence to weigh with the owner: a report notice would then open for a recipient who has lost the report permission but may still view the reported item.

## LOW

- A notice whose chain of records cannot be followed is refused without the records' cache data, so a repaired record leaves a cached refusal in place (both reviewers).
- The notifications rule does not refuse a notice whose item is another notice; the house rule does (Gemini).
- A like that points at an unknown kind of item is treated as a gone item by the notifications rule, while a mention or a report pointing at one is refused; the house rule refuses it (Gemini).
- Commit subjects `849cf081`, `52152c63`, `38e15332` and `0e11538b` speak of test mechanics, not the rule. They stay as history (both reviewers).

Privacy work: both reviewers.
