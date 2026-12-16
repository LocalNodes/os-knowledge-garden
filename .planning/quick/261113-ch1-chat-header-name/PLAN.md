---
type: quick
slug: chat-header-name
---

# Chat header name

From 900px up, the chat bar's assistant name stays on one line, cut with an ellipsis like the top bar's site name. The full name stays the accessible name (the visually hidden span) and becomes the visible span's `title`. Phones keep the two-line clamp. In the same branch, `event-date-tile.spec.ts` asserts the spoken date (label and day in the date line's aria snapshot), not just the label. Red tests first. Checks: `chat-panel-size.spec.ts`, `chat.spec.ts`, `event-date-tile.spec.ts`, and a mutation check of the date assertion.
