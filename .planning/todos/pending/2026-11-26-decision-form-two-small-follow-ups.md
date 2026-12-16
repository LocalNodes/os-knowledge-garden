# Decision form: two small follow-ups (LOW, reviewer's rating)

From the read of the decision form's fix to the approved one-door screens (2026-11-26; review files in the one-door worktree, `.chief-reviews/codex-code-read-44-01-canvas-fix*.md`).

1. LOW. Reader lines: the lines "People outside the group can read the title and text." and "Members of the site who are not in this group can read the title and text." sit inside the part "This decision pays someone". A proposer who fills the payment and then folds the part no longer sees them. Fix: move them below the part, where screen 2 draws them, keeping their show-when rules (`PaysSomeonePart.php`, near line 226).
2. LOW. Amount field: a proposer types 240 and the field keeps 240, where screen 3 shows $240.00. Cosmetic. Fix: a dollar prefix and two-decimal display that the amount parser still accepts (`PaysSomeonePart.php`, near line 328).
