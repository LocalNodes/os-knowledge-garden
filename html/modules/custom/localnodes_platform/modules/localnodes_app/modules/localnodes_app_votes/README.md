# Group votes for the apps

Lets `frontend/web` and `frontend/mobile` show the votes of groups that have voting set up. Off by default; no other module enables it, and it needs `localnodes_web3`.

| Route under `/api/app/v1` | Answer |
|---|---|
| `GET /votes` | the open votes in all of the person's groups, ending soonest first, 20 at most |
| `GET /groups/{uuid}/votes` | the group's votes as `{items, next}`, open ones first |
| `GET /votes/{uuid}` | one vote, its results, and whether the person can vote (`standing`) |

- It only reads. Voting happens on the vote's own page (`page`), where the person's wallet approves it. A phone's token is never wallet proof.
- It reads the site's own copy of the votes, which cron keeps up to date. `results.asOf` says from when it is.
- It follows the site's Votes pages: whoever may not see them, or a group without voting, gets 404. Who proposed a vote, and who a payment goes to, is told to members of the group only.
- `yourVoteAt` is the time inside the person's signed vote, in seconds: it says which of their votes `yourVote` is.
- `signing` is `{space, proposal}`, what a signed vote must name, or `null` unless `standing` is `can`. The app checks what it signs against it.
- `standing` asks the public record for the person's voting role while a vote is open. When nobody answers it is `unknown`.
