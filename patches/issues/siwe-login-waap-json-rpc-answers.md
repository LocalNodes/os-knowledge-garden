Status: draft, not posted. Nothing is posted upstream without approval. The module is ours, so the fix can go into its next release; drop the patch then.

Our patch applies to 1.0.0-beta12.

# drupal.org issue draft: A wallet from WaaP email sign-in answers network reads in viem's form, so a group fund can't be created with it

## Problem

An organizer who signed in by email through WaaP sets up a group fund with their own wallet. The page always stops with "Something went wrong on our side, and nothing was sent." before the wallet opens.

`connectWallet()` in `siwe_login_waap` hands the WaaP SDK to other code as an EIP-1193 provider. The SDK reads the network with viem and passes on viem's own values. Seen on a site on 2026-12-31 with SDK 2.4.2 (viem 2.55.13):

| Method | JSON-RPC | WaaP |
| --- | --- | --- |
| `eth_getCode`, address without code | `"0x"` | `undefined` |
| `eth_getBalance` | hex string | BigInt |
| `eth_getTransactionByHash`, `eth_getTransactionReceipt` | hex strings, `type` `"0x2"`, `status` `"0x1"` | BigInts and numbers, `type` `"eip1559"`, `status` `"success"` |
| the same two, not found yet | `null` | rejects with the string `... could not be found` |

ethers refuses the first one, so the check that the new fund's address is free fails. Correcting that one alone would be worse: ethers also refuses the transaction it reads back after sending, so the page would lose the id of a transaction that was sent.

## Proposed resolution

Give each of these answers its JSON-RPC form in `connectWallet()`'s `request()`, the one place every caller goes through. Answers that already have that form, as from a browser wallet picked in WaaP's window, don't change.

Is `undefined` safe to read as "no code"? Yes, as far as we can tell:

- viem's `getCode()` returns `undefined` only when the node answered `"0x"`. A failed read rejects; on the same site a bad request gave `eth_getCode failed. Invalid parameters...`. A failure, and `null`, still stop the set-up.
- If it were wrong, the factory can't create a second account at the same address (CREATE2). The gas estimate that runs before the wallet is asked would fail, and nothing would be sent.

"Not found yet" becomes `null` only for the two transaction reads and only for viem's exact sentence. Every other failure stays one.

The connector library gets a new version (`1.x` to `1.1`), so a returning browser doesn't keep the old script.

## Tests

`tests/js/signer.test.mjs` covers each answer above, failures and answers already in JSON-RPC form. LocalNodes' `email-wallet.test.mjs` creates a fund with the real scripts, ethers and protocol-kit against a stand-in wallet that answers as WaaP does.

## Remaining tasks

- WaaP refuses `eth_getTransactionCount`, `eth_getBlockByNumber` and the fee reads as not implemented. The fund set-up works without them: when the receipt isn't there on the first look, ethers asks for the transaction count and gives up, and the page leaves the check to the site, which reads the public record itself.
