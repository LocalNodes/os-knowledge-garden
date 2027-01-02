# Approving payments from the phone app

Lets `frontend/mobile` pass on an approval that an approver signed with their own wallet inside the app. Off by default; no other module enables it. It needs the payments module and the voting module, which has the public-record notice.

| Route under `/api/app/v1` | Answer |
|---|---|
| `GET /payments/{uuid}/approval` | `{group, title, address, chainId, domain, message, approvals, needed, last}`: the payment for the wallet to sign; `last` is true when this approval is the last one needed |
| `POST /payments/{uuid}/approval` with `{signature}` | `{approvals, needed, payment}`; `payment` is what `GET /payments/{uuid}` answers |

`domain` and `message` are for the fund's account (EIP-712, primary type `SafeTx`). `chainId` and `operation` are numbers; every other number is a string. The app writes the types itself, and signs only when `to` and `value` are the `account` and `value` of `GET /payments/{uuid}`, `data` is `0x`, `operation` is 0, and `domain`, `chainId` and `nonce` are those of its `transaction`: another payment can have the same recipient and amount. `safeTxGas`, `baseGas` and `gasPrice` are always `0`, `gasToken` and `refundReceiver` the zero address.

- **A token never approves.** The signature does. The site asks the public record whether the person's linked account is an approver, and whether that account signed exactly this payment. Only then is the approval kept.
- How many approvals are needed is read from the public record, at most a few seconds before the answer.
- The site's own approve route does the work (`SafeTransactionController::signTransaction()`), after the same access check and notice. So a new check there applies here too.
- It never answers with a stored approval: with enough of them anyone could send the payment.
- **Plain payments only,** in the network's own coin. Token payments, changes of who approves, anything else with data, and funds whose account is older than Safe 1.3.0 are `on-page`: open the payment's own page.
- It only approves. Sending stays on the payment's own page.
- These routes take the phone app's token only, not the browser's cookie.
- `localnodes_web3`'s `ProofRoutes` lists each route here with its reason. A route added later is closed to phones, reads included, until someone lists it.
- A person can ask for and send 60 approvals an hour in all.

A refusal is `{"error": "refused", "reason": …}`:

| Status | `reason` |
|---|---|
| 409 | `public-notice` (not ticked yet, in every group that has this fund; `group` beside `reason` is the group whose notice is left, or null when the person can't see it: then open the payment's own page), `no-wallet`, `not-approver`, `goes-by-vote`, `already`, `sent`, `cancelled`, `on-page`, `refused` |
| 429 | `busy` |
| 502 | `unavailable`: the public record couldn't be read. After a `POST` the approval may still have been kept, so read the payment again |
