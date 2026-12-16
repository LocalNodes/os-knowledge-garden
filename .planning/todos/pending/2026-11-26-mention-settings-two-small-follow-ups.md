# Todos from the G15 touch (892371ef3)

1. LOW ("unlikely", reviewer) — The mention-settings test can pass without the path rule
   Source: chief/reviews/administrator-fixed-allow-list-touch-892371e-codex.md, finding 2 (from reading, no run).
   How: the administrator in the test lacks the mention display permissions, so the field-group mention pages refuse it anyway; if the route rule were removed the test would stay green, and a later account given those permissions could open them unnoticed.
   Fix: test an account other than account 1 that holds the display permissions, or assert the account-1 requirement on every mention route.

2. LOW (lane, by a run in the test) — Two mention settings forms fail with a server error for everyone
   The mention type add form and the mention type form answer 500 (the contributed mentions module: a form id read from nothing; a name read before it is set). Only account 1 can reach them now. Fix by a patch to the contributed module with an upstream issue, or hide the two links.
