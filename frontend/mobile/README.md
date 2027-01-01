# LocalNodes phone app

The iPhone and Android app, built with Expo. After signing in there are four tabs: Home (what is next, and what is new),
Find (groups, events and topics), New (start one of those, or a post) and You (your groups, and signing out). Groups,
events, topics, posts, votes and payments have pages of their own; events, topics and posts have their comments there.
People vote in the app and sign with their WaaP wallet, which opens in a panel, when LocalNodes runs the community's
site and it takes votes that way. Otherwise, with another wallet, and for payments, the community's own page opens in the browser sheet, and they
choose and confirm there.

It opens a made-up community that talks to no server, or a real one that has the `localnodes_app_sign_in` module on. No
live site has it on by default.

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

`src/__tests__/real-site.test.tsx` runs the real screens against a throwaway Drupal site with made-up people. It is
skipped unless you name one:

```bash
SITE_URL=http://localhost:8088 SITE_USER=alice SITE_PASS=… npx jest real-site
```

Sign-in to a real site comes back to `localnodes://sign-in`. Expo Go doesn't own that address. The iPhone and iPad sheet
is told to wait for it, so it should work there (not yet tried on a device). On Android, and for the emailed link of
someone who just joined, it takes a build of our own.

## Where things are

| Path | What it holds |
| --- | --- |
| `src/app/` | One file per screen (Expo Router) |
| `src/connect.ts` | Signing in and out, what is kept on the phone, and where a session's data comes from |
| `src/oauth.ts` | The sign-in requests, and `Keeper`, which adds the token to each request and renews it |
| `src/phone.ts` | What sign-in needs from the phone: the browser sheet, random numbers and the network |
| `src/use-load.ts` | Loading, refreshing and errors for every screen |
| `src/use-pages.ts` | The same for long lists, which arrive in parts |
| `src/drafts.ts` | What someone is writing, kept until it is sent, with the id that stops it being made twice |
| `src/ui/new-screen.tsx`, `fields.tsx` | The frame and the fields of the forms |
| `src/ui/ring.tsx` | The ring of people around an event or in a group. Who sits where is in `frontend/shared` |
| `src/wallet/` | The WaaP wallet in a panel: its messages, and signing a vote. The app writes the vote itself and never sees a key |
| `src/ui/travel.tsx` | The ring's trip from a list to the page it opens, and what the list already knew while the page loads |
| `src/ui/trip.ts` | The way to the site's page that takes a vote or an approval. The app only asks afterwards what it recorded |
| `src/ui/ballot.tsx` | What someone can do about a vote |
| `src/ui/motion.tsx`, `flight.tsx` | Motion, and the circle that joins the ring at sign-up. Off when the phone asks for less motion |
| `src/ui/theme.ts` | Colours and sizes, checked against the LocalNodes token source by a test |
| `SIGN-IN.md` | How real sign-in works, and what is still open |

## The look

It is called Joined up: people gathered around one thing, drawn from the LocalNodes mark.

- The ring is for people around one thing: an event, a group or a vote, later an approval. Feeds, documents,
  lists and forms stay plain.
- A ring always shows real numbers, and the words beside it say the same, because screen readers skip the ring.
- A vote's ring shows each choice: plain for, amber with a bar against, gray with a dot abstaining, open for votes still
  needed. Your own is bigger, with an edge. The bars below it use the same colors.
- One ring opens per screen. A ring you press travels to its page instead. The only other big motion is the sign-up.
- From 900 points wide the teal stage stands beside the content.

## Not decided yet

- The app's store identity (bundle ID and package name). It can't be changed after release, so `app.json` has none.
- Whether to use Expo's cloud builds. Installing on a phone or sending to a store needs an Expo, Apple or Google account.
