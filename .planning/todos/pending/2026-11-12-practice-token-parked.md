# Practice Money token: parked after the second failed deploy

**Decided 2026-11-12, 15:00 MST, by the orchestrator. The founder may reverse this.**

Practice funds for demos and the first pilots stay on test ETH, sent by the funding workflow that already works. The Practice Money (PRACTICE) token is not deployed and nothing on any site refers to it. Its contract, tests, deploy script and workflow stay on public main (`contracts/practice-token/`, `58e314a3`); nothing is removed.

## Why parked

- Three fix rounds on the deploy script, one past the two-round limit. The last outside read ended MERGE (`~/orch/tokengas-delta2-codex.md`).
- Two deploy runs on Sepolia, both failed. Run 43267398884 sent one transaction that ran out of gas. Run 43315008574 (public main `58e314a3`) sent nothing: forge exited with an error before any transaction, and the address `0x9Ba46838c872fE916BbFF1699166c86A95E4a655` still has no code.
- The second failure's cause is not known. The script now keeps forge's error text out of the public log by design, so the log shows only "forge exited with an error; the checks below decide" and "forge recorded no transaction".
- The token is a convenience (no topping up of test ETH and test USDC), not something a pilot needs. The judge run and the pilot-readiness work matter more for the same lane.

## If it is picked up again

1. Find the cause without a key and without sending: on the desktop, run the same `forge script script/Deploy.s.sol:Deploy` against the same Sepolia endpoint with `--sender` set to the CI wallet's public address and no `--broadcast`, with `DEPLOY_GAS_LIMIT=4917646`. That shows whether forge's own run of the script on a copy of the network fails (the explicit gas amount is the likely suspect, since a local chain charges far less for new code than Sepolia), or whether the failure is in the send step.
2. If the copy-of-network run passes, the failure is in broadcasting through the endpoint. Try a second Sepolia endpoint in the workflow before anything else.
3. One fix, one outside read of the fix, one deploy run. If that fails, drop the token for good and write practice funds up as test ETH only.

## Still open from the reads (all LOW)

- The temporary error file is not removed if the script is killed by a signal.
- Text printed by the tools before the send can still reach the public log; the refusal line prints `EXPECT_CHAIN_ID` without checking it is a number.
