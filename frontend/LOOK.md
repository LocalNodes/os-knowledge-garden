# The look: Joined up

The one design reference for the phone app (`mobile`) and the website (`web`). People gathered around one thing, drawn
from the LocalNodes mark. It comes from the mock-ups Tommy picked on 2026-12-31. Change this file and both apps together.

## Where the ring is used

For people around one thing: an event, a group, a vote, a payment's approvals. Feeds, documents, lists and forms stay
plain. A ring shows real numbers, in proportion when there are more than 16. The words beside it always say the same,
and screen readers skip it. One big ring per screen, on the deep teal stage.

## Color and marks

Amber is the middle of a ring and nothing else in it. No choice is told by color alone. Values are in the token source,
`localnodes.tokens.json`.

| In the ring | On white | On the stage | Mark on a big ring |
| --- | --- | --- | --- |
| Someone who is in, or voted for | `primary` | `stage.person` | none |
| You | `stage.bg`, bigger | white, bigger | check |
| Against | `danger` square, white edge | the same | white cross |
| Abstained | `border-control` | the same | dark dot |
| A place still open, or a vote still needed | outline | outline | none |
| The middle | `highlight` | the same | see below |

Your own vote keeps its choice's color and shape, is bigger and has an edge. The bars under a vote use the same colors.

The middle holds what the ring turns on: an event's date, the time an open vote has left, or approvals given and needed.
Small rings show only the number. When there is nothing to count, it is a small plain dot.

## Motion

Only position, rotation, scale and opacity in the app; the website also draws the line. All of it is off when someone
asks for less motion, and then everything is simply in place. Durations are tokens: `fast` 150, `move` 420, `arrive` 620 ms.

- **A big ring opens.** Its circles spiral out of the middle one after another, 22 ms apart and never more than 260 ms
  late, a sixth of a turn on the way, while the line is drawn around from the top.
- **A pressed ring travels.** In the app it moves and grows into the ring of the page it opens, whose circles spiral out
  on the way. The website opens the ring in place.
- **Signing up.** Your circle flies from the button to its place, and a light goes once around the ring. App only.
- Nothing else big moves.

## Where this differs from the mock-ups, on purpose

- Your circle has a check instead of your initial, because it also says that you are going.
- Abstaining is gray with a dot. The mock-up's "stand aside" is an outline, which reads as a missing vote here.
- The app's home shows the next event's ring smaller and beside its title, to leave room for what waits for you.
- Corners follow the site's tokens (6 and 8), not the mock-up's 10.

The mock-up's "Ask" tab and the sections inside a group are features the app doesn't have yet.
