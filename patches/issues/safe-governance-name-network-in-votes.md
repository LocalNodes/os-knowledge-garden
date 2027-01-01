Status: draft, not posted. Nothing is posted upstream without approval. The module is ours, so the fix can go into its next release; drop the patch then.

Our patch applies to 1.0.0-alpha5, after `safe-governance-ask-wallet-for-network.patch`, whose `requestNetwork()` it uses.

# drupal.org issue draft: A wallet from email sign-in can't sign votes or proposals, because their domain names no network

## Problem

`js/vote.js` and `js/propose.js` ask the wallet to sign with no `chainId` in the EIP-712 domain, as snapshot.js does, and ask once more with it only when the wallet's error mentions the chain ID. A wallet from email sign-in (WaaP) refuses the first request without showing anything. `siwe_login` replaces the wallet's error text with its own, so the second request never starts, and the member reads "Something went wrong on our side".

Seen on a test site on 2027-01-01, twice. With `chainId` in the domain, the same wallet signed a proposal and two votes, and the voting service accepted all three.

## Proposed resolution

Add `Drupal.safeGovernance.nameNetwork(provider, payload, chainId)`. It asks the wallet for the group fund's network, and puts that `chainId` in the domain when the wallet is on it. A wallet that stays on another network gets the payload as before, because such a wallet may refuse a domain that names a network it isn't on. Each press asks the wallet to sign once, and no error text is read.

The server needs no change: `VoteForwarder` and `ProposalPublisher` already accept the domain with or without the network's own `chainId`, and no other.

## Tests

`tests/js/vote.test.mjs` and `tests/js/propose.test.mjs`: a wallet that refuses a domain without `chainId`, one that changes network, one that stays on another, and one that fails and isn't asked again.
