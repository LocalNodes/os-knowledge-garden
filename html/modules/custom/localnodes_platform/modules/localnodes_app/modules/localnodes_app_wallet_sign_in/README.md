# Wallet sign-in inside the phone app

Lets `frontend/mobile` sign a person in with the wallet inside the app, with no page of the site on top. Off by default; no other module enables it. It needs the phone sign-in and `localnodes_web3`. The sign-in page in the browser keeps working beside it.

| Route under `/api/app/v1` | Answer |
|---|---|
| `GET /sign-in` | `{wallet: true, name}`: the site takes this kind of sign-in |
| `POST /sign-in/start` with `{address, challenge}` | `{nonce, address, chainId, issuedAt, expirationTime}`. `challenge` is the phone's PKCE challenge (S256) |
| `POST /sign-in` with `{message, signature}` | `{code}`, for `POST /oauth/token` with the verifier of that challenge |
| `POST /sign-in/join` with `{ticket}` | `{code}`; makes the new member's account |
| `POST /sign-in/email` with `{ticket, email}` | `{done: true}`, whether or not the address was kept |

The app writes the message itself, so a dishonest site can't pass on another community's question. It is EIP-4361 with this site's domain, the URI `https://<domain>`, the five values from `start`, and exactly this statement, with no other field:

> Sign in to the LocalNodes app. It can show your groups and act for you there. Votes and payments always ask your wallet again.

- **The signature is the sign-in and the yes to the app.** The site checks it as it checks its own sign-in, then gives an ordinary code. Only the phone that started can swap the code.
- **Kept apart from the site's own sign-in.** Each nonce works once, for ten minutes, for one wallet and one challenge. Neither kind of sign-in accepts the other's.
- **No browser session or cookie is made**, and a token is never wallet proof: votes and payments ask the wallet again.
- **Nobody joins by accident.** A wallet no account has gets `new` and a ticket, and nothing is made until the app sends the ticket back. It works once, for ten minutes. Only someone who signed is told that the wallet is unknown.
- **The wallet's email, asked for once.** Beside a `code` the site may give an `emailTicket`, for an account with no email. The app then asks the wallet for the email and sends the answer with the ticket, `""` for a no or none. It works once, for ten minutes; after an answer there is no ticket again. A token can't do this. Nothing proves the address, so the site only sends its mail and sign-in links there (`SharedEmail` in `localnodes_web3`) until such a link is opened.

A refusal is `{"error": "refused", "reason": …}`:

| Status | `reason` |
|---|---|
| 409 | `new` (with `ticket`), `expired` (start again), `waiting` (the account isn't approved yet), `blocked`, `email-needed` (open the browser sign-in: the site asks something on a page first), `refused` |
| 429 | `busy` |
