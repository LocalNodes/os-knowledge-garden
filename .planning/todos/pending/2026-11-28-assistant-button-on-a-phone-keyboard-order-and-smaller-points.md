---
created: 2026-11-28
title: On a phone the assistant button is reached by keyboard before the page's content, and smaller points from its two reads
area: html/modules/custom/social_ai_indexing/css/deepchat.css, html/modules/custom/localnodes_platform/config/install/block.block.socialblue_aideepchatchatbot.yml, tests/assistant-phone
source: Codex, two reads of the change on 9fa726266 (lead-handoff/assistant-button-on-a-phone/reviews/assistant-button-on-a-phone-merged-codex-first-pass.md and ...-second-pass.md); both ended VERDICT: FAIL, no HIGH
severity: MEDIUM in the first read, LOW in the second (the reviewers' ratings; from reading, no run)
---

Under 600px the closed assistant button rests at the foot of the page, but its block still comes early in the page's order. A person using a keyboard on a phone tabs to the button (the page scrolls to its end), then back up into the content.

Proposed by the reviews: put the phone button after the content in keyboard order without changing the desktop order, and add a check that tabs through a page.

Smaller points from the same reads, each rated LOW by the reviewer:

- The button's spoken name is "LocalNodes Liaison, AI"; the plan line said "Assistant". Decide the name (the visible "AI" has to stay part of it) and assert it.
- The look differs from the drawn button in fill, the green dot's colour and rim, the shadow, the room kept under it (96px built, 80px drawn) and the footer under it (centred with the mark and 25px padding built; left aligned, no mark, 28px and 40px drawn). No stylesheet work of ours chases these; they belong to the shared look.
- The phone check records the button's shape at 599px without asserting it, compares the desktop bar with the earlier measurements only when a folder of them is given, and clicks and hit-tests the button on one page only.
- The event page the check photographs is the newest event on the site, not the event the drawing shows, so the whole-page comparison with the drawing is not proven.
- Seen in the runs, not from a read: on a freshly seeded test site the group stream has no "Read more" link, so the two collapsed-panel checks in tests/a11y/chat.spec.ts fail waiting for one. They passed once the test group had one long topic. The seed (tests/a11y/seed.php) should make that topic.
