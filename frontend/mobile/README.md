# LocalNodes phone app

The iPhone and Android app, built with Expo. This first version has four screens (sign in, my groups, a group, an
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
| `src/ui/theme.ts` | Colours and sizes, checked against the LocalNodes token source by a test |
| `SIGN-IN.md` | The design for real sign-in, not built yet |

## Not decided yet

- The app's store identity (bundle ID and package name). It can't be changed after release, so `app.json` has none.
- Whether to use Expo's cloud builds. Installing on a phone or sending to a store needs an Expo, Apple or Google account.
