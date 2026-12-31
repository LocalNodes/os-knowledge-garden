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
- **One page, one button.** In the app's sign-in sheet the site shows no header, menu, footer or AI button. The page says what the app may do, so signing in on that very page is the agreement, and the person goes straight back to the app. It counts once, for that request, for five minutes. Someone who was signed in already, or who finished on another page (a new member's name step, the managers' form), gets "Continue as …" with Cancel instead.
- Someone who came from the app goes back to it after signing in, also when joining took them through other pages. The session remembers it for an hour.
- **A vote in the same sheet.** The app opens a vote's own page with `?sheet=1`. That takes the rest of the site off the page and adds "Back to the app" (`localnodes://back`, which says nothing about the vote: ask the site again). The address carries no choice: the person makes it on the page. Everything else is the site's own page: the person's own session there, the proof it asks for, the public-record notice and the wallet's approval. Someone signed out signs in first, which agrees to nothing for the app. The sheet may be signed in as someone else than the app, so the page names the account.
- A new password or a blocked account ends the person's phone sign-ins. So does signing out on the website (Simple OAuth does that).
- Uninstalling deletes the client, its tokens and the scope. The keys stay.
