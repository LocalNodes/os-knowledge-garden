# LocalNodes App

The JSON endpoints behind `frontend/web` and `frontend/mobile`. Off by default; no other module enables it.

| Route under `/api/app/v1` | Answer |
|---|---|
| `GET /me` | who is signed in |
| `GET /groups` | the groups they belong to |
| `GET /events` | the next 20 events of their groups, and any others they signed up for |
| `GET /groups/{uuid}` | one group |
| `GET /groups/{uuid}/events` | its events that are not over |
| `GET /events/{uuid}` | one event, and what the person can do about it |
| `PUT` or `DELETE /events/{uuid}/signup` | signs up or cancels, and answers with the event |

The answers' shapes are in `frontend/shared/src/types.ts`.

- An item the person may not view answers 404, the same as one that does not exist. Signed out is 401, and an event that no longer allows the change is 409.
- A browser session must send `X-CSRF-Token` (from `/session/token`) on the two writes.
- `EventSignup` applies the rules of Open Social's own sign-up button. Its lock covers these endpoints only: a person using the Drupal page at the same second can still take the same last place.
- Nothing here reads or changes payments, votes or wallets.
- The phone app signs in through the submodule `localnodes_app_sign_in`, also off by default.
