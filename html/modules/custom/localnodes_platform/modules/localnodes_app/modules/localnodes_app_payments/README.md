# Group fund payments for the apps

Lets `frontend/web` and `frontend/mobile` show what a group's fund pays. Off by default; no other module enables it, and it needs `localnodes_web3`.

| Route under `/api/app/v1` | Answer |
|---|---|
| `GET /payments` | payments in the person's groups that wait for them to approve or send, oldest first, 20 at most |
| `GET /groups/{uuid}/payments` | the fund's payments as `{items, next}`: unsent in the order they go out, then finished, newest first |
| `GET /payments/{uuid}` | one payment, who approved it, and what the person can do next (`yourStep`) |

- It only reads. Approving and sending happen on the payment's own page (`page`), where the person's wallet approves it. A phone's token is never wallet proof.
- Like the site's own list, it looks up on the public record whether a sent payment arrived, at most once every 15 seconds for a fund.
- It follows the site's Group Fund pages: whoever may not see them, or a group without a fund in use, gets 404. Who is paid, by whom and what for is told to the group's members and the fund's approvers only.
- `unconfirmed` means nobody knows whether the payment went out. Never call it failed, and never suggest paying again without checking.
