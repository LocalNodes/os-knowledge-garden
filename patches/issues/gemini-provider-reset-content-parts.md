Status: draft, not posted. Nothing is posted upstream without approval.

**Partly reported upstream.** [#3589189 "Tool-result turns are rejected when building the request."](https://git.drupalcode.org/project/gemini_provider/-/work_items/3589189) (opened 2026-07-17, open, no merge request on 2026-11-28) mentions, inside its proposed resolution: "Also reset the per-message parts buffer, which currently accumulates across messages." No issue of its own was found for that bug. It is still present in 1.1.1 (e5fe65c): `chat()` appends to `$content_parts[]` in the message loop (line 354) and never empties it.

Post this as a new issue, because the fix is one line and does not have to wait for #3589189's larger tool-history work. Link #3589189 as related. Attach `patches/gemini-provider-reset-content-parts.patch` from our repository by that file name. It applies to 1.x at d77b529 after our `gemini-provider-chat-with-tools-and-roles.patch` and `gemini-provider-map-api-errors.patch`, so reroll it on 1.1.1 before attaching. Only the reset hunk applies to stock 1.1.1 as is. The second part (the neutral mark) matters only where tool-call turns reach `chat()`, so offer it on #3589189 rather than here.

# drupal.org Issue: chat() sends every earlier message's text again inside each later message

## Issue Metadata

- **Title:** chat() sends every earlier message's text again inside each later message
- **Project:** Gemini AI Provider (drupal/gemini_provider)
- **Version:** 1.1.1 (also 1.x-dev at commit d77b529)
- **Component:** Code
- **Category:** Bug report
- **Priority:** Normal
- **Status:** Active

## Problem/Motivation

`GeminiProvider::chat()` builds one Gemini `Content` per message of the `ChatInput`. Inside the loop it appends the message's text (and files) to `$content_parts[]` and then calls `Content::parse($content_parts, $role)`. `$content_parts` is never reset between messages. The second message's `Content` therefore carries the first message's text as well as its own, the third carries all three, and so on.

The effects:

- In a multi-turn chat the model sees earlier turns repeated inside later ones, under the later turn's role. A user's earlier question appears again inside the model's own past answer, and the model's answer inside the next user turn.
- The request grows with the square of the number of turns, which costs tokens and reaches the context limit sooner.
- Answers drift. The model reacts to text that is repeated out of order.

### Steps to reproduce

1. Build a `ChatInput` with three messages: `user` "A", `assistant` "B", `user` "C".
2. Call `GeminiProvider::chat()` with a client that records the request (or read the request body in a proxy).

### Actual result

The request's `contents` hold three entries whose text parts are `["A"]`, `["A", "B"]` and `["A", "B", "C"]`.

### Expected result

`["A"]`, `["B"]` and `["C"]`.

## Proposed resolution

Empty the parts at the start of each loop pass:

```php
foreach ($input->getMessages() as $message) {
  $content_parts = [];
  // ...
```

Our patch also has a second part, which only matters for callers that send a model turn with tool calls and no text. Gemini refuses an empty text part, so that turn gets the neutral text `…`. This is related to #3589189. We can post it there if the maintainers prefer.

Our unit test (`ToolTurnRenderingTest`, outside this module) records the request and checks two things: each turn keeps only its own text, and a tool-call-only turn is sent as the neutral mark.

### Remaining tasks

- Review and commit.

### User interface changes

None.

### API changes

None.

### Data model changes

None.
