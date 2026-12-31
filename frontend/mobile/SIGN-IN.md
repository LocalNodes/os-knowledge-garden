# Phone sign-in design

Status: the site's half is built, in the module `localnodes_app_sign_in`, and is off on every site. The app's half isn't
built yet.

## The idea

The app never shows its own password or wallet form. It opens the community's own sign-in page in the phone's secure
browser sheet, the person signs in there the way they already do (email, or a wallet through WaaP), and the site hands
the app a token. This is OAuth's authorization code flow with PKCE, the standard for phone apps (RFC 8252).

1. The person types their community's address. The app opens `https://<community>/oauth/authorize`.
2. The site shows one plain page that says what the app may do. Signing in there is the agreement. Someone already
   signed in sees "Continue as …" instead.
3. The site returns to the app with a one-time code, which the app swaps at `/oauth/token` for two tokens.
4. The app keeps them in the iPhone keychain or Android keystore and sends the access token with each request.

Why this way:

- Wallet sign-in needs no wallet code in the app, because WaaP runs on the site's own page.
- New sign-in methods on a site reach the app without a store release.
- The app never sees a password or a wallet key.

## What the site does

`localnodes_app_sign_in` sets up `drupal/simple_oauth` 6.1.4, which Open Social already ships. Its README has the details.

- **Client** `localnodes_app`: public (no secret, since an app can't keep one), PKCE required, redirect address
  `localnodes://sign-in` exactly. The person agrees every time, because any app can claim that address.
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

**Votes and payments always need the wallet too.** They aren't in the app yet. A token must never count as the wallet
proof they ask for.

## To settle before building

1. **Coming back after sign-in.** The site remembers for an hour that the person came from the app, so they return to
   `/oauth/authorize` after signing in, also when joining took them through the email and username pages. Tested on
   2026-12-31 without a real WaaP sign-in, which is still to do. On a phone the emailed link opens in the normal
   browser, so the app must also accept `localnodes://sign-in` as an ordinary link and keep its `state` and PKCE
   verifier until then.
2. **Signing out while offline.** The call can't go through, and the tokens live until they expire. The app has to keep
   the refresh token and try again.
3. **Sign-out that can't clear the phone.** If the phone refuses to delete the saved session, the app signs out only
   until it restarts. Harmless with a made-up community; with real tokens it must be fixed first.
4. **Redirect address.** Any app can claim `localnodes://`. PKCE stops another app from using a stolen code, and the
   agreement stops one from signing in unseen, so the site never opens the wallet by itself. A verified https link is stronger, but needs a domain and the final app
   identity.
5. **Store rules.** Apple requires an app that lets people create accounts to let them start deleting them in the app.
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
