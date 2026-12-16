# 21-45: why group fund set-up fails with real MetaMask (root-cause pass, 2026-11-07)

Bounded pass: 2 runs, as ruled. No product code changed, nothing patched in node_modules,
host block unchanged. Diagnostics came from our test files only (`local-anvil.e2e.ts` logs
every request, failure and console line, and the JSON-RPC method of each call to the chain).

## The answer in short

- **The exception:** MetaMask's `eth_sendTransaction` returns JSON-RPC error
  `{"code": -32603, "message": "Failed to fetch"}`. ethers wraps it as
  `could not coalesce error (… code=UNKNOWN_ERROR, version=6.16.0)`. The deploy JS catches
  it and shows "Something went wrong on our side, and nothing was sent."
- **The root cause:** after the person presses Confirm, MetaMask 13.13.1 fetches
  `https://tx-sentinel-ethereum-mainnet.api.cx.metamask.io/networks` before it broadcasts.
  The host block makes that fetch fail (`net::ERR_NAME_NOT_RESOLVED`). MetaMask then gives up
  on the send. The transaction never reaches the chain.
- **So the deploy code isn't the cause.** The site's request is correct and on the right
  chain. The failure is MetaMask behind our host block.
- **A real product finding on the way:** the site blames itself. A wallet-side failure with
  no transaction hash reads "Something went wrong on our side". See "Fix location" below.

## Evidence

Run 2 (20261107T093627Z), set-up test only. Times are from the diagnostics file.

| Time | What happened |
|---|---|
| 09:36:50.437 | MetaMask → anvil: `eth_estimateGas` (works) |
| 09:36:52.3–52.4 | MetaMask → anvil: a burst of `eth_call` (works) |
| (Confirm) | our step clicks `confirm-footer-button` on MetaMask's "Transaction request" |
| 09:36:53.540 | MetaMask → anvil: `eth_getTransactionCount` (works) |
| 09:36:53.559 | MetaMask → `tx-sentinel-ethereum-mainnet.api.cx.metamask.io/networks` |
| 09:36:53.570 | that request fails: `net::ERR_NAME_NOT_RESOLVED` |
| 09:36:53.570 | MetaMask logs `RPC (https://fresh3.test): eth_sendTransaction -> error` |
| right after | the page logs `[Safe] Wallet or network error: … "code": -32603, "message": "Failed to fetch" … method "eth_sendTransaction"` |

- **Nothing was broadcast.** No `eth_sendRawTransaction` was ever sent to the chain (0 in the
  log). Dev 0's nonce on anvil was 9 before and 9 after. The mempool was empty
  (`{"pending":{},"queued":{}}`). The block number stayed at 10.
- **Run 1 (20261107T093020Z) showed the same order:** the anvil call, then the failed sentinel
  fetch at 09:30:46.833, then `eth_sendTransaction -> error` at 09:30:46.834.
- **MetaMask's own prompt** said "Be careful. Because of an error, we couldn't check for
  security alerts" (Blockaid isn't available behind the block; it didn't stop the Confirm).

**What this doesn't prove:** I can't show the send succeeding with the sentinel reachable,
because that would mean loosening the host block. The conclusion rests on the order and
timing above, plus the empty chain. It's not a "MetaMask on localhost" effect: every call to
the local chain succeeded, and the only failure in the window is the blocked MetaMask service.

## The obvious suspects, checked by reading the code first

1. **Chain id, hex vs decimal.** Not it.
   - The site checks the chain in `Drupal.safeSDK.isCorrectNetwork()`
     (`repos/safe_smart_accounts/js/safe-sdk-manager.js`, lines 304–315). It compares
     `BigInt(current.chainId)` to `BigInt(network.chainId)`, so hex and decimal are equal.
   - MetaMask reported `Connected to chain with ID "0x14a34"` (= 84532), and ethers saw
     chain id 84532 (its ENS warning names `"chainId": "84532"`). The check passed: the code
     reached `sendTransaction`.
2. **The hash, receipt shape and `wait()`.** Not reached.
   - The error comes from `signer.sendTransaction(...)` itself
     (`repos/group_treasury/js/treasury-deployment.js`, line 134). No hash came back, so
     `tx.wait()` and the receipt handling never ran.
3. **MetaMask's RPC vs the site's RPC.** The same node.
   - MetaMask uses `http://localhost:18546`, and the site uses `http://anvil-base-sepolia:8545`.
     Both are the container `fresh3-e2e-anvil-base-sepolia` (forks-run.json: `hostUrl
     http://127.0.0.1:18546`, `siteUrl http://anvil-base-sepolia:8545`, one container, one
     instanceId).
   - MetaMask's reads against it worked (`eth_estimateGas`, `eth_call`,
     `eth_getTransactionCount`).
4. **Which code shows the message, and what reaches it.**
   - `treasury-deployment.js` catch (line 174) → `walletErrors.describe()`
     (`repos/safe_smart_accounts/js/wallet-errors.js`, line 181).
   - `classify()` (line 83) finds no known code: -32603 isn't rejected, wrong-network,
     insufficient-funds or not-approver. So the kind is `unknown`.
   - `message()` then returns line 171: "Something went wrong on our side, and nothing was
     sent." (no hash, so not the "check the public record" variant).

These files are unchanged between the lane site's build (SSA 54d11ec, GT dafd010) and the
current heads.

## Fix location (for the main lane, test-first)

- **The copy is wrong for this case.** The failure was in the wallet, not the site, and
  "on our side" sends the person the wrong way.
- **Where:** `repos/safe_smart_accounts/js/wallet-errors.js`:
  - `classify()` (line 83): add a kind for an internal error from the wallet provider, for
    example JSON-RPC `-32603` (or the -32000 range) on a layer that came from the wallet, with
    no transaction hash;
  - `message()` (lines 165–171): give that kind its own sentence, along the lines of "Your
    wallet couldn't send it, so nothing was sent. Try again, or check your wallet's
    connection."
  - It's shared by personal set-up (`safe-deployment.js`), group set-up
    (`treasury-deployment.js`), approve and send (`transaction-manager.js`).
- **The test:** vitest on `wallet-errors.js`. A `{code: -32603, message: 'Failed to fetch'}`
  wrapped the way ethers 6.16 wraps it (`code=UNKNOWN_ERROR`, `error.error` or
  `error.info.error`) classifies as the wallet kind and doesn't say "on our side".
- **Copy review:** the new sentence goes to 21-29.

The send itself needs no product fix. In real use MetaMask can reach its own services.

## Other observations (not this failure)

- **SIWE message chain.** MetaMask's sign-in prompt showed "Network Ethereum, Chain ID 1"
  inside the message, while the wallet was on 84532. That's the known Phase 25 item (the
  plan says not to assert the SIWE chain line). MetaMask showed no warning for it.
- **MetaMask's blocked services** in these runs: tx-sentinel, authentication (backup and
  sync), client-config (flags), price, gas, dapp-scanning, bridge, chainid.network, 4byte, and
  Infura for its default networks. Only the tx-sentinel one blocked a step.

## What would let the recording pass

These are options for the follow-up todo, not done here:
- A local stand-in for the sentinel's `/networks` answer via `context.route` for MetaMask's
  service worker. Nothing would leave the box, and the host block stays as it is. MetaMask
  13.13.1's expected response shape would have to come from its bundle.
- Or a MetaMask setting that turns off the sentinel/relay path, if one exists in 13.13.1
  (not checked).

## Runs used

- Run 1: 20261107T093020Z (requests, failures and console).
- Run 2: 20261107T093627Z (plus JSON-RPC method names, and dev 0's nonce, the mempool and the
  block before and after).

Both runs are under `e2e-evidence/runs/<id>/synpress/` (`diagnostics.txt`, trace, videos).

## Follow-up cycle (the one extra cycle, run 20261107T094421Z)

- **The stub works.** `tx-sentinel-ethereum-mainnet.api.cx.metamask.io/networks` answered
  locally with `{}` (34 hits, logged as STUB). After Confirm, MetaMask sent
  `eth_sendRawTransaction` to the local chain. **Group fund set-up passed with real MetaMask:**
  fund 0xeA639925afB1A49df8D929583772314A26E613c0, deploy tx
  0x0616b99dc628bef912bbb78a3e8cae5cafbddff0006be097e4c307a685447f49.
- That confirms the root cause above. With the sentinel reachable (locally), the send goes
  through. The deploy code needed nothing.
- **The run then failed at propose, on our test.** It looked for "Approved by 0 of 2." in the
  flow panel (`[data-safe-flow-panel]`), which is empty until someone approves. The page itself
  showed "Payment proposed. Organizers can now approve it." and "Approved by 0 of 2. Needs 2."
  That's a test bug, not product.
- The propose and approve assertions are now fixed in `local-anvil.e2e.ts`, the way 21-43
  asserts them (`approvalsSentence()`, and `approvePayment()`'s panel text). **Not run:** the
  ruling allowed one cycle.
