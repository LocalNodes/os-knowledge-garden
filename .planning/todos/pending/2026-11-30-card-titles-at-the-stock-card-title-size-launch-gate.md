priority: P3 | cluster: look
created: 2026-11-30
title: "What changed" and "Your acceptance" on the rules page print at about 24 px, not at the card-title size
source: cut 639228d7ffb639f2876c6dbb44207798c8d82a84 (drawing compare, second round, test 14); pictures phase-61-first-1280.png, phase-61-accepted-1280.png, phase-61-changed-1280.png, phase-61-changed-390.png in lead-handoff/questions/.

The rules' name and the welcome's title now use the stock card title (16 px, was 32 px and 24 px) and are as the drawing in kind; the drawing's own size for them is 18 px, which stock's card title does not give (that part is a stock line of the built note).

Still different: the line "What changed" (shown above the rules after a change) and the heading "Your acceptance" in the side card print at about 24 px. The drawing has "What changed" at 16 px bold and "Your acceptance" as a card title at 18 px.

Why it waits: the fix round tried only a heading-size class on "Your acceptance" and none on "What changed". The stock card-title class that gives the rules' name its 16 px was not tried on these two, and it carries its own padding, so it may need the heading moved out of the card block. By the lane-built rule that makes this a look difference we could still close, but the two-round limit sends it here instead of into a third round.

To close: try the stock card-title class on both headings, read the padding inside the card block, and put a picture pair beside the drawing.
