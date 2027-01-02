Status: draft, not posted. Nothing is posted upstream without approval. The module is ours, so the change can go into its next release; drop the patch then.

Our patch applies to 1.0.0-beta12 with `siwe-login-waap-json-rpc-answers.patch`.

# drupal.org issue draft: Let a site's own code use WaaP once more after the sign-in

## Problem

After `/siwe/verify` says yes, `siwe-login-waap.js` leaves the page at once. A site that wants one more thing from WaaP while it is open, such as the email the member may share, has no place for it. Doing it on the next page would open WaaP with no click.

## Proposed resolution

After a WaaP sign-in that worked, fire `siweLoginWaap:signedIn` on the document. Its detail holds the SDK instance (`waap`), the server's answer (`result`, which `hook_siwe_login_response_alter()` can add to) and `waitUntil(promise)`. The page leaves once every promise has settled, whatever its outcome. With no listener nothing changes. Injected and WalletConnect wallets don't fire it.

The module itself still never asks for the email (D-11). The library version goes from 1.1 to 1.2, so a returning browser doesn't keep the old script.
