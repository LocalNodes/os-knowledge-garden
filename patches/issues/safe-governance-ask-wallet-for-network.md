Status: draft, not posted. Nothing is posted upstream without approval. The module is ours, so the fix can go into its next release; drop the patch then.

Our patch applies to 1.0.0-alpha5.

# drupal.org issue draft: A wallet from email sign-in can't approve the voting setup or new members: it is never asked to change network

## Problem

`safe_governance_group` compares the wallet's network with the group fund's in `js/setup-approve.js` and `js/approve-members.js`, and stops when they differ. A wallet from email sign-in (WaaP) starts on Optimism and shows no control to change that, so an approver can't approve the voting setup or a batch of new members.

## Proposed resolution

Add `Drupal.safeGovernance.requestNetwork(provider, chainId)` beside `signTypedData()` and call it right before both checks. The account is read after the change, because a wallet can have another account on another network. It asks only when the wallet reports another chain, and only for the chain id the server gave. The checks still decide: a wallet that refuses, or says yes and stays where it is, signs nothing.

The three libraries have no version, so Drupal follows the files' contents and no version change is needed.

## Tests

`tests/js/setup-approve.test.mjs` and `tests/js/approve-members.test.mjs`: a wallet that changes, one that refuses, one that says yes and stays, and one already there.
