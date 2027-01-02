# Phone sign-in

Lets the LocalNodes phone app sign a person in through this site's own sign-in page. Off by default; no other module enables it. The design is in `frontend/mobile/SIGN-IN.md`.

Turning it on also turns on Simple OAuth, and sets up:

- a signing key pair in `private://phone-sign-in`, made for this site, unless Simple OAuth already has one (run drush as the web server's user, which has to read the keys)
- one client, `localnodes_app`: no secret, PKCE required, redirect `localnodes://sign-in`, access token 15 minutes, refresh token 60 days and replaced at each use. The person agrees every time, because any app can claim that address
- one scope, `localnodes_app`, with the `verified` role and no more, whoever signs in

What it holds to:

- **The app's token opens `/api/app/v1` and nothing else.** Simple OAuth accepts a token on every page, so `TokenLimit` answers 403 everywhere else. Tokens of other integrations can't open `/api/app/v1`. A token is never wallet proof: a vote or a payment under that path needs its own wallet signature, checked by the site.
- **`POST /api/app/v1/sign-out`** with `{"refreshToken": "…"}` ends that phone's two tokens. It needs no access token, so send no `Authorization` header. The answer is 204, also for a token that had already ended.
- An ended or expired access token answers 401.
- **One page, one button.** In the app's sign-in sheet the site shows no header, menu, footer or AI button. After signing in the person is always asked, on a page that says what the app may do: "Continue as …" or Cancel. Signing in is never the answer by itself. An address can't show which page a person really saw, so tying the two together would need a record made on the server.
- Someone who came from the app goes back to it after signing in, also when joining took them through other pages. The session remembers it for an hour.
- **A vote in the same sheet.** The app opens a vote's own page with `?sheet=1`. That takes the rest of the site off the page and adds "Back to the app" (`localnodes://back`, which says nothing about the vote: ask the site again). The address carries no choice: the person makes it on the page. Everything else is the site's own page: the person's own session there, the proof it asks for, the public-record notice and the wallet's approval. Someone signed out signs in first, which agrees to nothing for the app. If signing in takes them through other pages (a new account, the managers' form), they may end elsewhere on the site, and go on with "Back to the vote". The sheet may be signed in as someone else than the app, so the page names the group and the account.
- **A payment in the same sheet.** The app opens a payment's own page the same way, and the same holds: approving, sending, the notice, the fee and the wallet are the site's own page and rules. The address says only which payment.
- **Back to the vote or payment.** A name, the help link or the managers' form leads from that page to an ordinary page of the site, in the same sheet. The browser tab remembers which vote or payment the app opened, and those pages then start with "Back to the vote" or "Back to the payment". The site hands the tab that address, and the tab keeps it with the account's number until another account signs in or this one signs out: no choice, amount or sign-in.
- **The wallet's page.** `GET /app-wallet` is an empty page on this site's address, there only while `localnodes_app_wallet_sign_in` or `localnodes_app_voting` is on. WaaP signs a sign-in message only when the site it names is the one asking, so the app opens this page and puts WaaP's frame in it. It has no session, script or content of the site, and its policy allows no frame but `https://waap.xyz`. It is no proof of anything: signatures are checked where they are sent.
- A new password or a blocked account ends the person's phone sign-ins. So does signing out on the website (Simple OAuth does that).
- Uninstalling deletes the client, its tokens and the scope. The keys stay.
