Status: draft, not posted. Nothing is posted upstream without approval. The module is ours, so the fix can go into its next release; drop the patch then.

Our patch applies to 1.0.0-alpha14, after `safe-smart-accounts-sent-waiting-words.patch`.

# drupal.org issue draft: A network address that refuses a read stops every read, although the next address would answer

## Problem

A network has a list of RPC URLs, and `EthRpcClient` tries them in order. It moves on after a failed request or a malformed body, but not after a JSON-RPC error: that is thrown at once, as the chain's own answer.

Only a revert is the chain's answer. A rate limit or an internal error is one node refusing, and another node may answer. On a demo site on 2027-01-01 a group's voting set-up failed about once a minute for at least eight minutes with `RpcRemoteException`. The site never asked its second URL. The same read, sent by hand to both URLs, was answered by both. The site logs only the exception's class, so the first node's exact error isn't known; one check saw HTTP 429 (too many requests).

## Proposed resolution

`EthRpcClient::call()` tries the next URL after any JSON-RPC error that isn't a revert, whatever the HTTP status. A revert is still thrown at once. When every URL failed, the last failure is thrown, with the same exception classes as before.

What counts as a revert doesn't change: code 3, or a message with "execution reverted". `SafeReader` and `BalanceReader` each had a copy of that rule; it is now `RpcRemoteException::isRevert()`.

Only reads go through this client, so asking a second node never sends anything twice. Every URL's chain ID is still checked before its first read.

## Tests

`EthRpcClientTest` covers a refusal on HTTP 200, 429 and 500, as an object and as plain text, for the read and for the chain check; reverts in both forms on HTTP 200, 429 and 500; and a refusal by every URL.
