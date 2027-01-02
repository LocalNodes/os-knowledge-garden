# Group fund payments for the apps

Lets `frontend/web` and `frontend/mobile` show what a group's fund pays. Off by default; no other module enables it, and it needs `localnodes_web3`.

| Route under `/api/app/v1` | Answer |
|---|---|
| `GET /payments` | payments in the person's groups that wait for them to approve or send, oldest first, 20 at most |
| `GET /groups/{uuid}/payments` | the fund's payments as `{items, next}`: unsent in the order they go out, then finished, newest first |
| `GET /payments/{uuid}` | one payment, who approved it, and what the person can do next (`yourStep`) |

- It only reads. Approving and sending happen on the payment's own page (`page`), where the person's wallet approves it; the phone app may also approve through `localnodes_app_approving`. A phone's token is never wallet proof.
- `amount` is for reading: it is cut to six decimals, down, with commas between thousands ("1,250.5 practice coins", "< 0.000001 ETH"). `value` is a plain payment's exact amount in the smallest unit, as text, and `coin` is `{name, decimals}`. `transaction` is `{fund, chainId, nonce}`: the fund's account and this payment's place in it, which together name one transaction (`nonce` is text; `transaction` is also null for a payment without a place yet). All three are null for token payments, and for whoever isn't told who is paid.
- Like the site's own list, it looks up on the public record whether a sent payment arrived, at most once every 15 seconds for a fund.
- It follows the site's Group Fund pages: whoever may not see them, or a group without a fund in use, gets 404. Who is paid, by whom and what for is told to the group's members and the fund's approvers only.
- `unconfirmed` means nobody knows whether the payment went out. Never call it failed, and never suggest paying again without checking.
