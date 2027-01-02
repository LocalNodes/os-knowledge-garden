# Phone sign-in design

Two ways in. Where the community takes it, people sign in with their WaaP wallet inside the app and never see a browser.
Otherwise, or with another wallet, the community's own page opens in the browser sheet. The site's half of both is the
module `localnodes_app_sign_in`, off by default.

## Looking around first

The app opens on a list of communities (`https://localnodes.xyz/communities.json`), with typing an address as the smaller
way. Being in the list gives a site no trust; it only saves typing. `GET /api/app/v1/community` says whether a site lets
visitors in:

- **`visitors: true`**: the app opens it without a sign-in. It sends no token, asks only for what a site shows visitors,
  and keeps `{kind: 'visit', site}` on the phone. Hidden things and missing ones both answer 404, so the page says it may
  be for members and offers to sign in.
- **Anything else**: the app asks to sign in, or says the community isn't open in the app yet.

Signing in happens from wherever the person is and leads back there. Opening a community ends any sign-in that isn't
finished, so a late answer can't swap the community on the screen. The sign-in page takes its community from what the
person opened, never from a link.

## With the wallet in the app

The app's half is `src/wallet/sign-in.ts`, and `src/connect.ts` picks the way.

1. On a site that LocalNodes runs, `GET /api/app/v1/sign-in` answers `{"wallet": true, "name": "…"}`. Anything else means the browser sheet.
2. The wallet panel opens (`src/wallet/wallet.tsx`). Whoever WaaP still knows is signed out first, then the person signs in.
3. `POST …/sign-in/start` with the address and a PKCE challenge gives a nonce that works once, for that address and challenge.
4. **The app writes the text to sign** (EIP-4361), with the address the person typed as its domain. So a dishonest site can't
   pass on another community's question. The sentence in it says what the app may do, and takes the place of "Continue as".
5. `POST …/sign-in` with the text and the signature gives a code, which the app swaps at `/oauth/token` with its verifier.
   The rest is the same as below.

There is no session and no redirect, so no other app can pick the code up. A token still never counts as wallet proof.

- **Someone new** gets `409` with the reason `new` and a ticket, after the signature. The app asks "Join …?" before
  `POST …/sign-in/join` makes the account, so that a wrong email doesn't quietly become a second member.
- Other reasons: `expired`, `blocked`, `waiting`, `busy`, `refused`. `email-needed` opens the browser sheet.
- **Voting uses the same wallet.** The phone keeps which address signed in. An open wallet is used only if it is that one;
  any other is signed out first.
- **The email address.** With the code, a site can send an `emailTicket`. The app then asks the wallet for the address, which
  shows its own "Share email", and answers `POST …/sign-in/email` with `{ticket, email}`, once. A no, or a wallet without one,
  is an empty `email`. WaaP gives no proof of the address, so the site keeps it as unproven.

### Who the wallet sees

WaaP signs a sign-in text only if it names the site that asks, and it takes that from the browser. So the community's site
is what asks: the panel opens its empty page `/app-wallet` (`<meta name="app-wallet">`, no scripts, no session), and the app
puts WaaP's frame in it, as every website with WaaP does. Opening WaaP's page straight from the app made it refuse every
sign-in, seen on an iPad on 2027-01-02. Votes go the same way.

That page is around the wallet, so a dishonest one could ask it for something else than the panel says. The app therefore
opens the wallet only for sites that LocalNodes runs (`isOurs`). Everywhere else people sign in on the site's own page.

## On the site's own page

The app opens the community's own sign-in page in the phone's secure browser sheet, the person signs in there the way they
already do, and the site hands the app a token. This is OAuth's authorization code flow with PKCE, the standard for phone apps (RFC 8252).

1. The person presses Sign in. The app opens `https://<community>/oauth/authorize`.
2. The site sends a signed-out person to its sign-in page, then back.
3. The site returns to the app with a one-time code, which the app swaps at `/oauth/token` for two tokens.
4. The app keeps them in the iPhone keychain or Android keystore and sends the access token with each request.

Why this way:

- It works with every wallet the site takes, such as MetaMask.
- New sign-in methods on a site reach the app without a store release.
- The app never sees a password or a wallet key.

## What the site does

`localnodes_app_sign_in` sets up `drupal/simple_oauth` 6.1.4, which Open Social already ships. Its README has the details.

- **Client** `localnodes_app`: public (no secret, since an app can't keep one), PKCE required, redirect address
  `localnodes://sign-in` exactly. The person agrees every time, because any app can claim that
  address: they press "Continue as ..." after signing in, also when they were signed in already.
- **Scope** `localnodes_app`. The token opens `/api/app/v1` and nothing else; every other page answers 403, including
  `/oauth/userinfo`. Use `GET /api/app/v1/me` for the person.
- **Lifetimes**: access token 15 minutes, refresh token 60 days, replaced at each use.
- **Signing out**: `POST /api/app/v1/sign-out` with `{"refreshToken": "…"}` and no `Authorization` header. It ends both
  tokens on that phone only, and works after the access token has expired. It answers 204, also when they had already
  ended.
- **Answers**: 401 means the access token is expired or ended, so refresh. 403 means not allowed, so don't.
- A new password, a blocked account or signing out on the website ends the phone's sign-in too.

Rules the app follows: HTTPS only; a fresh `state` and PKCE verifier each time, both checked on return; one refresh at
a time, so two requests can't spend the same refresh token; any refresh in progress finishes before signing out, or the
new pair would live on; tokens tied to the community that issued them; a refused refresh returns to the sign-in screen.

## Votes and payments

A token never counts as wallet proof, so the wallet signs each one. Votes are signed in the app where the site takes that
(`src/wallet/sign-vote.ts`), and so are approvals of plain payments of practice money (`src/wallet/sign-approval.ts`): the
app writes the message from the payment on the screen, and signs only when the site names the same fund, network, number,
account and amount. Sending,
other payments, and votes elsewhere open the site's own page in the browser sheet, and the app then asks the site what it
recorded.

## Built in the app

- **Signing out while offline.** The app notes the sign-in and ends it on the site at the next start, or when the person
  returns to the app. It holds four such notes; without room it tries once.
- **Signing out while a token is being renewed.** The phone forgets the session at once, and ends the new token when it comes.
- **A phone that refuses to delete the session.** The same note marks the session as signed out, so it isn't used again.
- **Coming back by link.** A first-time member's answer can arrive from the phone's browser after the sheet has closed. The
  app keeps `state` and the verifier for an hour, and uses each answer once.
- **Only the newest sign-in counts.** Starting another one, in either way, or signing out ends all earlier ones, also one
  that waits for an email. What the site still gives an old one is ended there.
- **A site that doesn't answer** is given up on after 30 seconds, so it can't keep the wallet busy.
- **The last community** stands first in the list. Its address stays on the phone after signing out.
- **Only the refresh token is stored**, in the keychain or keystore. The access token stays in memory.
- **The site having trouble** (5xx, no connection) never signs anyone out. Only a refusal does.

## Still open

1. **Coming back after sign-in.** The site remembers for an hour that the person came from the app, so they return to
   `/oauth/authorize` after signing in, also when joining took them through the email and username pages. Tested on
   2026-12-31. A real WaaP sign-in worked on an iPad the same day, with the separate Allow page the site had then.
2. **Redirect address.** Any app can claim `localnodes://`. PKCE stops another app from using a stolen code, and the
   agreement stops one from signing in unseen, so the site never opens the wallet by itself. A verified https link is
   stronger, but needs a domain and the final app identity.
3. **Store rules.** Apple requires an app that lets people create accounts to let them start deleting them in the app.
   A reviewer will also need a community to sign in to.

Fine for a first version: if the answer to a refresh gets lost, the phone holds a spent refresh token and goes back to
the sign-in screen.

## Why not WaaP's React Native SDK

It is a web view of the same wallet page, plus native modules that Expo Go doesn't include. Its Google and
other social sign-ins return through a `waap.xyz` link, which opens an app only once WaaP lists it (checked 2026-12-31).
