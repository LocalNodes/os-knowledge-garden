# LocalNodes phone app

The iPhone and Android app, built with Expo. This first version has four screens (sign in, home, a group, an
event with sign-up) and shows a made-up community. It talks to no server.

Types, rules and the client come from [`frontend/shared`](../shared), imported through `src/api/index.ts`. Screens are
the app's own; the website has separate ones.

## Run it

```bash
npm ci
npm start          # then press i, a or w, or open it from a phone on the same network
npm run typecheck
npm test
npm run bundle     # builds the iPhone and Android JavaScript, not an installable app
```

## Where things are

| Path | What it holds |
| --- | --- |
| `src/app/` | One file per screen (Expo Router) |
| `src/connect.ts` | How a person signs in and where data comes from. The only file real sign-in has to replace |
| `src/use-load.ts` | Loading, refreshing and errors for every screen |
| `src/upcoming.ts` | The next events of a person's groups, with who is going |
| `src/ui/ring.tsx`, `seats.ts` | The ring of people around an event or in a group |
| `src/ui/motion.tsx`, `flight.tsx` | Motion, and the circle that joins the ring at sign-up. Off when the phone asks for less motion |
| `src/ui/theme.ts` | Colours and sizes, checked against the LocalNodes token source by a test |
| `SIGN-IN.md` | The design for real sign-in, not built yet |

## The look

It is called Joined up: people gathered around one thing, drawn from the LocalNodes mark.

- The ring is for people around one thing: an event, a group, later a decision or an approval. Feeds, documents,
  lists and forms stay plain.
- A ring always shows real numbers, and the words beside it say the same, because screen readers skip the ring.
- One ring opens per screen. The only other big motion is the sign-up.
- From 900 points wide the teal stage stands beside the content.

## Not decided yet

- The app's store identity (bundle ID and package name). It can't be changed after release, so `app.json` has none.
- Whether to use Expo's cloud builds. Installing on a phone or sending to a store needs an Expo, Apple or Google account.
