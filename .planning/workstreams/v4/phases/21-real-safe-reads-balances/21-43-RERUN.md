# 21-43 rerun after the 21-25 fixes 7 to 11 (2026-11-07)

The payments suite now reaches "Sent" on both local chains.
Page, chain and database agree.
All three 21-43 findings are gone.

## The site

`tests/e2e/site/build.sh --reinstall`, from committed HEADs. A reinstall was needed: the
`safe_transaction.value` column type changed (fix 7) and `safe_account.safe_version` is new
(fix 9).

- fresh3 `e831e15`, safe_smart_accounts `54d11ec`, group_treasury `dafd010`,
  siwe_login `e929122` (a `git clone --shared` copy).
- Installed 2026-11-07T08:24:27Z. The build took 84 s.
- `SHOW COLUMNS`: `value varchar(78)`, `safe_version varchar(16)`.

## The run that counts: 20261107T083751Z

`npm run test:e2e` (run.sh all). Exit 0.

| Chain | Passed | Failed | Skipped |
|-------|--------|--------|---------|
| ethereum_sepolia (11155111) | 22 | 0 | 1 (link b, as before) |
| base_sepolia (84532) | 22 | 0 | 1 (link b, as before) |

Every step passed on both chains: set up, fund, balances, no-JS set-up, link (a),
pay set up, propose, both approvals, send, reload while waiting.

INDEX.md lists the run (49 rows). Evidence: `e2e-evidence/runs/20261107T083751Z/`.

## Finding 1 (no payment reached "Sent"): fixed by fix 9

The `send` test passes on both chains. Values seen (the same on both):

- The panel says "Payment sent.".
- After a reload the badge says "Sent". The record link equals the registry's `tx_url`.
- The row is `executed`, with 2 approvals and the Safe's old nonce.
- The Safe's nonce went 0 to 1. The receipt has status 0x1 and an ExecutionSuccess log.
- The recipient gained exactly 10^15 wei.
- The fund tab, after "Refresh balances", shows 0.009 ETH, the chain's balance.
  This tail of the test never ran in 21-43. It passes now.

## Finding 2 (a reload mid-send offered "Send payment" again): fixed by fix 10

The `reload while waiting` test passes on both chains. With automine off:

- The page posted the hash to `/execute` before the block was mined.
- The row was `pending` with the hash stored.
- After a reload, the badge said "Waiting for confirmation". The panel was titled
  "Sending the payment" and said "Waiting for the public record to confirm this.".
- No "Send payment" button showed.
- After mining (nonce 1 to 2, status 0x1) and a reload, the badge said "Sent" and the
  row was `executed`.

Fix 10 kept the existing "pending with a hash" state instead of a new `submitted` status.
The plan's assertion is about what the person sees, so the test checks that outcome.
It needed no change for the state's name.

## Finding 3 (an early click saved a fund with no address): fixed by fix 11

A new check, `a plain set-up post creates no fund`, passes on both chains:

- It fills the set-up form, then posts it the way a browser does with JavaScript off
  (`form.submit()`, no `ajax_form`).
- The answer is `POST 200 …/treasury/create`, the form again.
- The page shows "Setting up a group fund needs your wallet, so the page has to finish
  loading first. Nothing was set up. Try again in a moment."
- No "This group already has a group fund." page.
- The group has no fund row before or after.

## Test changes

1. `payments.e2e.ts`, reload while waiting:
   - new assertion: no "Send payment" button after the reload before the block;
   - "Sending the payment" and the waiting line's match count are recorded;
   - the waiting-line check uses `.first()`, so a second match can't throw.
2. `group-fund.e2e.ts`: the no-JS check above. It seeds its own groups (`<runId>-nojs`),
   so a regression can't break the serial set-up test.

No other test changed. No product code changed.

## Runs that don't count

- **20261107T082623Z:** everything passed, including send and reload while waiting, on
  both chains, except the new no-JS check. Its warning check ran the instant the page
  loaded, before Drupal showed the message. The failure screenshot shows the warning.
  A test timing bug, not the product. The check now waits up to 10 s for the message.
- **20261107T083037Z:** started 3.5 minutes after the run above. Sign-ins hit SIWE
  flood control ("Too many sign-in attempts. Please wait and try again."): 30 nonce
  requests per IP per 300 s. Each chain's run signs in about 12 times. That's the
  rate limit working as designed, not a bug. The next run waited for the window to clear.

Both runs stay in INDEX.md and under `e2e-evidence/runs/`.

## Notes

- Run suites at least 5 minutes apart, or the SIWE nonce limit refuses sign-ins.
- No chain container was left running. Free disk: 40 GB.

## Bugs

None found.
