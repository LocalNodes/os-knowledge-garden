---
type: quick
slug: chat-header-name
status: complete
---

# Chat header name: summary

On `22.1-chat-header-name`: from 900px up, `.ln-assistant-name` is one line (`white-space: nowrap; text-overflow: ellipsis`, no two-line clamp), the same rule as the top bar's site name. The span carries `title="{{ settings.label }}"`, and the header's accessible name is unchanged (the full spoken name). Phones and tablets below 900 keep the two-line clamp. The event tile spec asserts the date line's aria snapshot holds "Event date" and the day; with `{{ event_date }}` removed from the teaser template it fails, and with it in place it passes.

Checks: `chat-panel-size.spec.ts` and `chat.spec.ts` (member): 34 passed, 4 failed. The same 4 fail on the unchanged tree (see the inbox entry). `event-date-tile.spec.ts`: 5 passed. Shots: `chat-header-shots/`.
