# LocalNodes App

The JSON endpoints behind `frontend/web` and `frontend/mobile`. Off by default; no other module enables it.

| Route under `/api/app/v1` | Answer |
|---|---|
| `GET /community` | the site's name, and whether visitors may look around without signing in |
| `GET /me` | who is signed in |
| `GET /groups` | the groups they belong to |
| `GET /events` | the next 20 events of their groups, and any others they signed up for |
| `GET /groups/{uuid}` | one group |
| `GET /groups/{uuid}/events` | its events that are not over |
| `GET /events/{uuid}` | one event, and what the person can do about it |
| `PUT` or `DELETE /events/{uuid}/signup` | signs up or cancels, and answers with the event |
| `GET /feed` | new topics, posts and events, newest first |
| `GET /find/groups`, `/find/events`, `/find/topics` | everything they may see; `?q=` keeps to words in the title |
| `GET /topics/{uuid}`, `GET /groups/{uuid}/topics` | one topic, and a group's topics |
| `PUT` or `DELETE /groups/{uuid}/membership` | joins or leaves, and answers with the group. A group's only organizer can't leave (409) |
| `GET /posts/{uuid}`, `GET /groups/{uuid}/posts` | one post, and a group's posts |
| `GET /topics/{uuid}/comments`, and for `/events` and `/posts` | its comments, oldest first, answers after their comment |
| `POST` to the same | adds a comment, and answers 201 with it |
| `GET /create` | what they may add, and where |
| `POST /groups`, `/events`, `/topics`, `/posts` | adds one, and answers 201 with it |

The answers' shapes are in `frontend/shared/src/types.ts`.

- An item the person may not view answers 404, the same as one that does not exist. A change the site doesn't allow (any more) is 409, and a value it can't use is 422 with `field` and `message`.
- An author is `null` where the site's search names nobody: a switched-off account, or a page that was imported.
- Visitors who are not signed in may read what the site itself shows visitors: `/feed`, `/find/…`, one group, event, topic or post and the lists under it. `/me`, `/groups`, `/events`, `/create` and every change answer them 401. An event that takes sign-ups then has the state `sign-in`.
- The feed, `/find/…` a group's topics and posts, and comments answer `{items, next}`, 20 at a time; send `next` back as `?after=`. Nothing hidden shows as a gap, a short page or a cursor.
- The app picks each new item's UUID and sends it as `id`. Sending the same one again answers with what the first try made.
- A new event's time without an offset is in the time zone of the person's account.
- A browser session must send `X-CSRF-Token` (from `/session/token`) on every write.
- `Create` and `Membership` apply the rules of Open Social's own forms and pages. A group that approves its members can't be joined here yet.
- Open Social lets nobody answer a comment on a post, or an answer. `replyTo` is refused there with 422.
- `EventSignup` applies the rules of Open Social's own sign-up button. Its lock covers these endpoints only: a person using the Drupal page at the same second can still take the same last place.
- Nothing here reads or changes payments, votes or wallets. The submodules `localnodes_app_votes` and `localnodes_app_payments`, also off by default, let the apps show votes and payments.
- The phone app signs in through the submodule `localnodes_app_sign_in`, also off by default.
