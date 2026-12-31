Status: draft, not posted. Nothing is posted upstream without approval. The module is ours, so the fix can go into its next release; drop the patch then.

Our patch applies to 1.0.0-alpha14.

# drupal.org issue draft: A wallet from email sign-in can't approve: it starts on another network and is never asked to change

## Problem

A member who signed in by email through WaaP presses "Approve payment" on a fund on Ethereum Sepolia and gets "Your wallet is on a different network. Switch it to Ethereum Sepolia, then approve again." The WaaP wallet starts on Optimism (chain 10) and we found no control on the page or in its window to change that, so the member can't follow the advice.

The three flows that use the member's wallet (approve and send, approval settings, account set-up) only check the network with `Drupal.safeSDK.isCorrectNetwork()`. None asks the wallet to change.

Seen on a demo site on 2026-12-31 with WaaP SDK 2.4.2. Asked with `wallet_switchEthereumChain`, the same wallet changed at once, answered `null`, and the approval went through.

## Proposed resolution

Add `Drupal.safeSDK.requestNetwork(provider, networkId)` and call it right before each of the three `isCorrectNetwork()` checks.

- It asks only when the wallet reports another chain, and only for the chain id the site's own network list gives.
- It decides nothing. `isCorrectNetwork()` still runs after it, so a wallet that refuses, can't change, or says yes and stays where it is gets the same message as before and signs nothing.
- It talks to the wallet behind the ethers `BrowserProvider`, before anything calls `getNetwork()`. ethers 6 keeps the first network it reads.

- The four changed libraries get a new version (`1.x` to `1.1`). Drupal builds script addresses from that version, not from the file, so without it a returning member's browser can keep the old script.

A browser wallet such as MetaMask now shows its own "change network" question instead of our message. The held browser wallet used without a sign-in module still refuses chain changes (`js/wallet.js`), so there the message stays.

## Tests

`tests/js/safe-sdk-manager.test.mjs` covers a wallet that changes, one already there, one that refuses, one that says yes and stays, and an unknown network.

## Remaining tasks

- `group_treasury` and `safe_governance` have the same check. Their fixes are in `group-treasury-ask-wallet-for-network.md` and `safe-governance-ask-wallet-for-network.md`.
