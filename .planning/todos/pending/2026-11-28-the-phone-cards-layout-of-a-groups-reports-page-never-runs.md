---
created: 2026-11-28
title: The phone cards layout of a group's Reports page never runs
area: moderation
source: the code read and the look read of the site manager's daily jobs, 28 November 2026 (49-REVIEW.md, WR-03, warning; 49-UI-REVIEW.md)
---

# The phone cards layout of a group's Reports page never runs

**What happens.** `GroupReportsController` holds a constant `ON_A_PHONE` fixed to `'table'`, and the one branch that builds cards for a phone runs only when it reads `'cards'`. So on a phone the page always shows the table. The cards branch also names two classes (`localnodes-phone-only`, `hidden-for-phone-only`) that no stylesheet defines, so turning the constant would show broken markup.

**Why it waits.** Nothing a visitor sees is wrong today: the table on a phone is the accepted look. The branch is about 25 lines that no test can reach.

**To do.** Either remove the constant, the cards branch and the conditional class, or build the cards layout for real: the two classes in the platform stylesheet, the constant gone, and a look check at 390 wide against the drawing.
