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
  `localnodes://sign-in` exactly. The person taps Allow every time, because any app can claim that address.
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

**Payments and votes stay on the website.** A token must never count as the wallet proof those pages ask for.

## Built in the app

- **Signing out while offline.** The app notes the sign-in and ends it on the site at the next start, or when the person
  returns to the app. It holds four such notes; without room it tries once.
- **A phone that refuses to delete the session.** The same note marks the session as signed out, so it isn't used again.
- **Coming back by link.** A first-time member's answer can arrive from the phone's browser after the sheet has closed. The
  app keeps `state` and the verifier for an hour, and uses each answer once.
- **Only the refresh token is stored**, in the keychain or keystore. The access token stays in memory.
- **The site having trouble** (5xx, no connection) never signs anyone out. Only a refusal does.

## Still open

1. **Coming back after sign-in.** Someone who already has an account should come back by themselves: the sign-in page
   reloads and sends them on to `/oauth/authorize`. The page's side of that was tested on 2026-12-31, a real WaaP
   sign-in was not. A first-time member goes through the email and username pages, which don't keep the return address,
   so they would have to start again from the app. "Manager sign-in" loses it too.
2. **Redirect address.** Any app can claim `localnodes://`. PKCE stops another app from using a stolen code, and the
   Allow step stops one from signing in unseen. A verified https link is stronger, but needs a domain and the final app
   identity.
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
- Its WalletConnect option needs a Reown project ID.
- Not known: whether a person gets the same wallet address in the app as on the website. Accounts are matched by
  address, so this has to be tested on a real phone first.
