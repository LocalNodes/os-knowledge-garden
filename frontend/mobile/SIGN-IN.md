# Phone sign-in design

Status: proposed. Nothing here is built, and no OAuth module is switched on by this change.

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

## What the site needs

Open Social already ships `drupal/simple_oauth` 6.1.4, which has these endpoints. A site would need:

- `simple_oauth` on, with a signing key pair made per site and never committed or baked into the image.
- One consumer for the app: public (no secret, since an app can't keep one), PKCE required, redirect address
  registered exactly.
- One scope that reaches only the app's own endpoints (`/api/app/v1`).
- Those endpoints accepting the token as well as the website's cookie. Tested on a throwaway site on 2026-12-31: a token
  issued this way gives the same answers as the cookie.
- Every other route refusing the token. `simple_oauth` doesn't do this by itself: in the same test the token also opened
  an ordinary page. Real sign-in stays off until `localnodes_app` adds that limit.

Proposed lifetimes: access token 15 minutes, refresh token 60 days, replaced at each use.

Rules the app follows: HTTPS only; a fresh `state` and PKCE verifier each time, both checked on return; one refresh at
a time, so two requests can't spend the same refresh token; tokens tied to the community that issued them; a refused
refresh returns to the sign-in screen.

**Payments and votes stay on the website.** A token must never count as the wallet proof those pages ask for.

## To settle before building

1. **Coming back after sign-in.** The wallet and new-member paths have their own redirects. Each must return to
   `/oauth/authorize`, checked on a test site for email, wallet, and a first-time member.
2. **Signing out.** `simple_oauth` 6.1 has no route for an app to revoke its own token. Deleting it from the phone
   isn't enough, so `localnodes_app` will get a sign-out call that revokes both tokens.
3. **Sign-out that can't clear the phone.** If the phone refuses to delete the saved session, the app signs out only
   until it restarts. Harmless with a made-up community; with real tokens it must be fixed first.
4. **Redirect address.** Any app can claim `localnodes://`. PKCE stops another app from using a stolen code. A verified
   https link is stronger, but needs a domain and the final app identity.
5. **Store rules.** Apple requires an app that lets people create accounts to let them start deleting them in the app.
   A reviewer will also need a community to sign in to.

## The WaaP React Native SDK

Checked on 2026-12-31. `@human.tech/waap-sdk-react-native` exists and its README covers Expo, so wallet signing inside
the app looks possible. It isn't needed for sign-in, and we shouldn't depend on it yet:

- The last stable release is 1.0.8 (February 2026). Newer builds (1.1.0, September 2026) are marked staging.
- Its README imports `WalletComponent`, which the package doesn't export. It exports `WaaPModule`.
- It needs native modules that Expo Go doesn't include, so trying it takes a custom build of the app.
- Its WalletConnect option needs a Reown project ID.
- Not known: whether a person gets the same wallet address in the app as on the website. Accounts are matched by
  address, so this has to be tested on a real phone first.
