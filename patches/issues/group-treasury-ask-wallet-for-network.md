Status: draft, not posted. Nothing is posted upstream without approval. The module is ours, so the fix can go into its next release; drop the patch then.

Our patch applies to 1.0.0-alpha10.

# drupal.org issue draft: A wallet from email sign-in can't create a group fund: it is never asked to change network

## Problem

When an organizer's own wallet creates the group fund, `js/treasury-deployment.js` only checks the wallet's network. A wallet from email sign-in (WaaP) starts on Optimism and shows no control to change that, so the organizer gets the wrong-network message and can't go on.

## Proposed resolution

Call `Drupal.safeSDK.requestNetwork(provider, networkId)` right before the existing `isCorrectNetwork()` check. The check still decides: a wallet that refuses or stays where it is sends nothing. The library gets a new version, so a returning browser doesn't keep the old script.

This needs the `safe_smart_accounts` release that has `requestNetwork()` (see `safe-smart-accounts-ask-wallet-for-network.md`). Raise the module's requirement to it in the same release.

## Tests

`tests/js/treasury-deployment.test.mjs`: the wallet is asked once and before the check, and a wallet that stays on another network sends nothing.
