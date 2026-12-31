# Phone sign-in design

Status: both halves are built. The site's is the module `localnodes_app_sign_in`, off by default; the app's is
`src/oauth.ts` and `src/connect.ts`. They were tested together on a throwaway site on 2026-12-31. A real wallet sign-in
and a real phone are still to be tried.

## The idea

The app never shows its own password or wallet form. It opens the community's own sign-in page in the phone's secure
browser sheet, the person signs in there the way they already do (email, or a wallet through WaaP), and the site hands
the app a token. This is OAuth's authorization code flow with PKCE, the standard for phone apps (RFC 8252).

1. The person types their community's address. The app opens `https://<community>/oauth/authorize`.
2. The site sends a signed-out person to its sign-in page, then back.
3. The site returns to the app with a one-time code, which the app swaps at `/oauth/token` for two tokens.
4. The app keeps them in the iPhone keychain or Android keystore and sends the access token with each request.

Why this way:

- Wallet sign-in needs no wallet code in the app, because WaaP runs on the site's own page.
- New sign-in methods on a site reach the app without a store release.
- The app never sees a password or a wallet key.

## What the site does

`localnodes_app_sign_in` sets up `drupal/simple_oauth` 6.1.4, which Open Social already ships. Its README has the details.

- **Client** `localnodes_app`: public (no secret, since an app can't keep one), PKCE required, redirect address
  `localnodes://sign-in` exactly. The person agrees every time, because any app can claim that
  address: by signing in on the sheet's one page, or with one button when they are already signed in.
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

## Votes and payments (proposed, not built)

People should vote and approve payments in the app, without being sent to the website's pages. A token must still never
count as wallet proof, so the wallet signs each one:

1. The app shows the vote or payment on its own screen and asks the site to start one approval.
2. The site makes a request that works once, for a short time, for that person and that exact vote or payment.
3. The secure browser sheet opens one bare page on the site, where WaaP asks the person to approve it.
4. That page sends the signature to the site, which checks it. The app only hears "done" or "cancelled", then asks the
   site for the result.

The app never handles a signature. Building the site's side counts as a change that moves money (see `AGENTS.md`).

## Built in the app

- **Signing out while offline.** The app notes the sign-in and ends it on the site at the next start, or when the person
  returns to the app. It holds four such notes; without room it tries once.
- **A phone that refuses to delete the session.** The same note marks the session as signed out, so it isn't used again.
- **Coming back by link.** A first-time member's answer can arrive from the phone's browser after the sheet has closed. The
  app keeps `state` and the verifier for an hour, and uses each answer once.
- **The last community's address** is filled in at the next sign-in. It stays on the phone after signing out.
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

## The WaaP React Native SDK

Checked on 2026-12-31. `@human.tech/waap-sdk-react-native` exists and its README covers Expo, so wallet signing inside
the app looks possible. It isn't needed for sign-in, and we shouldn't depend on it yet:

- The last stable release is 1.0.8 (February 2026). Newer builds (1.1.0, September 2026) are marked staging.
- Its README imports `WalletComponent`, which the package doesn't export. It exports `WaaPModule`.
- It needs native modules that Expo Go doesn't include, so trying it takes a custom build of the app.
- Signing in with it opens a browser that returns through a `waap.xyz` link. A phone follows that link into an app only
  if `waap.xyz` lists the app, and its lists for iPhone and Android were empty.
- Its WalletConnect option needs a Reown project ID.
- The address should match the website's: WaaP's documentation says one account works across applications, and the SDK
  loads the wallet from the same host as the website. Accounts are matched by address, so test it on a real phone first.
