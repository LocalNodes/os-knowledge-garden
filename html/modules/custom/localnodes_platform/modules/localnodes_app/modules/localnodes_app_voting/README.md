# Voting from the phone app

Lets `frontend/mobile` cast a vote that the member signed with their own wallet inside the app. Off by default; no other module enables it. It needs the phone sign-in and the votes module.

| Route under `/api/app/v1` | Answer |
|---|---|
| `GET /groups/{uuid}/public-notice` | `{needed, version, text, details, label}`: the public-record notice; `needed` is false once the member ticked it, or when the site has none |
| `POST /groups/{uuid}/public-notice` with `{version}` | the same, once the tick is stored |
| `GET /votes/{uuid}/ballot?choice=for\|against\|abstain` | `{group, title, choice, address, chainId, typedData}`: the vote for the wallet to sign |
| `POST /votes/{uuid}/ballot` with the signed vote, below | `{choice, vote}`; `vote` is what `GET /votes/{uuid}` answers |

The signed vote, with exactly these keys in this order:

```
{address, sig, data: {domain, types: {Vote: typedData.types.Vote}, message}}
```

`address` and `message` are as given. `types` leaves out the `EIP712Domain` that the wallet was given. `domain` is the one that was signed: as given, or with the answer's `chainId` added last, as a number. Always add it for WaaP, to the domain and as `uint256` to `EIP712Domain`: without it WaaP refuses and shows nothing. Anything else is `refused`.

- **A token never votes.** The signature does. The site checks that the signed vote is the member's own and exactly what it gave out, and the voting service checks the signature.
- The site's own vote routes do the work (`VoteController`), after the same access check. So a new check there applies here too.
- These routes take the phone app's token only, not the browser's cookie.
- `localnodes_web3`'s `ProofRoutes` lists each route here with its reason. A route added later is closed to phones, reads included, until someone lists it.
- A member can ask for and send 60 ballots an hour in all.

A refusal is `{"error": "refused", "reason": …}`:

| Status | `reason` |
|---|---|
| 409 | `public-notice` (not ticked yet), `notice-changed` (read it again), `no-wallet`, `wrong-account`, `members-only`, `no-power`, `closed`, `refused` |
| 429 | `busy` |
| 502 | `unavailable`: after a `POST` the vote may still have gone through, so read the vote again |
