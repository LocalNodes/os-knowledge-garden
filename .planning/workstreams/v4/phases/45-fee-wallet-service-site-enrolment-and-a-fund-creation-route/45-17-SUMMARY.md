---
phase: 45-fee-wallet-service-site-enrolment-and-a-fund-creation-route
plan: "17"
subsystem: gas-sponsor-relayer, gas_sponsor
tags: [relayer, safe-exec, reality-execute, payer_empty, D-35, D-36, D-37, D-39, tdd]
requires:
  - phase: 45
    provides: "45-06 the create path's payer_empty; 45-11 status; the round of 11-25 (relayer dcd6a17, gas_sponsor 0aa223b)"
provides:
  - "relayer POST /send/safe-exec and POST /send/reality/execute: 502 payer_empty (three keys) when the fee account cannot pay a send that would succeed"
  - "relayer src/feeAccount.js and queue.js fundsRefusal(e)"
  - "gas_sponsor SponsorFeeAccountEmptyException; fixture scenarios send_fee_account_empty, send_not_sponsored, execute_fee_account_empty"
affects: [phase 39 (the offer on a send rests on the three definite answers), phase 44 (screen 7b, the execute's offer)]
key-files:
  created:
    - repos/gas-sponsor-relayer/src/feeAccount.js
    - repos/gas-sponsor-relayer/test/unit/safe-exec-fee-account.test.js
    - repos/gas-sponsor-relayer/test/unit/reality-execute-fee-account.test.js
    - repos/gas_sponsor/src/Exception/SponsorFeeAccountEmptyException.php
    - repos/gas_sponsor/tests/src/Unit/SelfHostedRelayerFeeAccountTest.php
    - repos/gas_sponsor/tests/src/Unit/FixtureSponsorSendTest.php
  modified:
    - repos/gas-sponsor-relayer/src/sends/safeExec.js
    - repos/gas-sponsor-relayer/src/sends/pipeline.js
    - repos/gas-sponsor-relayer/src/sends/reality.js
    - repos/gas-sponsor-relayer/src/queue.js
    - repos/gas-sponsor-relayer/test/unit/safe-exec.test.js
    - repos/gas-sponsor-relayer/scripts/mutate.mjs
    - repos/gas-sponsor-relayer/test/MUTATIONS.md
    - repos/gas-sponsor-relayer/README.md
    - repos/gas_sponsor/src/Exception/SponsorUnavailableException.php
    - repos/gas_sponsor/src/SelfHostedRelayer.php
    - repos/gas_sponsor/src/GasSponsorInterface.php
    - repos/gas_sponsor/tests/modules/gas_sponsor_fixture/src/FixtureSponsor.php
---

# 45-17: a definite "the fee account cannot pay" on a send

Built test-first on relayer dcd6a17 and gas_sponsor 0aa223b, per the plan as amended for Gemini's plan read (69493b85).

## Commits
- relayer (branch p45-fee-wallet-routes):
  - e3b9d5c test, red (Task 1): 534 tests, 522 pass, 12 fail (the 12 new D-35 tests);
  - b6425ea feat, green (Task 1): 534 pass;
  - 3c262b9 test, red (Task 1b): the new file 6 tests, 1 pass (the other callers pinned), 5 fail;
  - 6de9a18 feat, green (Task 1b): 540 pass;
  - 3c95f21 mutation records (Task 2);
  - b1b4d4f README (Task 2).
- gas_sponsor (branch p45-fee-wallet-routes):
  - 56e9bcf tests, red (Task 3): 10 tests, 1 error, 4 failures (the five that pass pin today's answers);
  - 4db3cf6 green (Task 3).

## Evidence
- Relayer `npm test`: 540 pass, 0 fail at b1b4d4f; 541 pass, 0 fail at 3399cb9.
- `node scripts/mutate.mjs --check`: all finds occur once.
- `--only` for each of M4, M110, M113, M114, M184, M185 and M241 to M256, one at a time: baseline 540 pass, 1 mutation, 1 caught, 0 survived. The rows and their first failing tests are in test/MUTATIONS.md.
- Files the plan leaves alone: `git diff --quiet dcd6a17 -- src/sends/safeCreate.js src/sends/ens.js src/reclaim.js test/unit/reclaim.test.js test/unit/queue.test.js test/unit/broadcast.test.js` exits 0. `reality.js` differs by one line (`feeVerdict: true`).
- gas_sponsor full suite through the lane runner: `OK (324 tests, 2778 assertions)`.
- gas_sponsor phpcs (Drupal, DrupalPractice): exit 0.
- gas_sponsor phpstan: `[OK] No errors`.

## Named edits and deviations
- **The named edit.** In safe-exec.test.js, 'a failed simulation answers 409' builds its revert with `new ExecutionRevertedError()`.
- **Test fixes during green, not changes of rule:**
  - safe-exec D-35's broadcast case checks that nothing went out (`calls.sent`), not that no send was tried. The stub counts the refused attempt in `calls.send`.
  - FixtureSponsorSendTest's pin of the configured scenario names the exact class. Its first form, `assertNotInstanceOf` on a class not yet written, errored on the old code.
  - Two phpstan and five phpcs findings in the new files were fixed before the green commit.
- **A 409 body changed.** The 409 that the simulation after the reservation answers for a typed revert now has no `detail` key; a decode of false never had one. No test or client reads it.
- **A pre-existing safe-exec behaviour kept.** On the post-reserve path, a revert typed only by RPC code 3 counts as a revert; a plain `Error` does not (it is simulation_unavailable).
- **M111 did not move.** The pipeline's funds answer is its own branch above the unchanged enqueue line.
- **Interfaces.** In the plan's lines for FixtureSponsor, the line numbers had shifted. The calls were found by name.

## Gemini's round confirm (11-25), its three LOWs
- LOW 3, the README fund-creation sentence on when a call is 409, is fixed in b1b4d4f.
- LOW 1 (safeCreate.js, which 45-17 must leave unchanged) and LOW 2 (site-binding.test.js) are in `.planning/todos/pending/2026-11-25-p45-gemini-round-lows.md`.

## Reviews
- **Codex build read** (`.chief-reviews/p45-plan17-build-codex.md`): 2 HIGH, 1 MEDIUM, 0 LOW. The chief got the HIGHs as text and allowed the one fix round:
  - 141b95f: the red tests;
  - bf16c69: the fix. The execute's funds refusal now needs the fee account's simulation, both test files spy on `cap.reserve`, and the post-reservation 409 keeps its detail.
  - 540 pass. M253 and M256 were retargeted and M260 added; each is caught alone.
- **Codex confirm** (`.chief-reviews/p45-plan17-confirm-build-codex.md`): 1 HIGH, 0 MEDIUM, 0 LOW. The fix's new `await simulate` on the refused broadcast lets a duplicate go live before payer_empty, with no re-read. Sent to the chief as text. The laptop lead allowed the one fix:
  - 1b409f3: the red interleaving test;
  - 70a6447: the fix. The branch ends with `live()`. 541 pass; M256, M260 and M261 each caught alone.
- **Codex second confirm** (`.chief-reviews/p45-plan17-confirm2-build-codex.md`): 1 HIGH, 0 MEDIUM, 0 LOW. The execute HIGH was closed. The new HIGH, on safe-exec's enqueue catch and there before the fix, was payer_empty after queueing without a duplicate re-read; a replaced send can come back to life during the broadcast. Sent to the chief as text. The laptop lead's answer was (a), the could-not-check fallback, as **the service's rule: a definite payer_empty is only ever given before anything is queued.**
  - 28fb250: red, safe-exec and the execute;
  - 7a3820e: red, safe-create;
  - 3399cb9: the rule. After queueing, a funds refusal is the retryable 502 with `broadcast: false` and the node's own reason (`"send failed"` on fund creation). The execute still answers a live duplicate as already pending; its simulation after the refusal goes. The README states the rule.
  - 541 pass. M114, M163, M249, M260 and M261 are each caught alone; M225 is retired.
- **The freeze on `src/sends/safeCreate.js` was lifted for one line, by the laptop lead's rule of 2026-11-25:** the after-queue reason became `'send failed'`. The pattern it used went with it. The frozen contract test's one case 'an empty payer (insufficient funds)' was re-pointed to the contract's `notSentNodeRefused`, with its other cases untouched. The two D-15 tests of the broadcast refusal (-32003, and the wrapped one) were re-pointed too, since they asserted the old answer. The contract file is unchanged: `notSentEmptyPayer` stays for the pre-queue paths.
- **gas_sponsor:** no status code moved (502 with `broadcast: false` either way), so its reading is unchanged at 4db3cf6.
- **Codex's fresh second pass on the Gemini brief** (`.chief-reviews/p45-plan17-codex-second-pass.md`, refs dcd6a17..3399cb9 and 0aa223b..4db3cf6): 0 HIGH, 1 MEDIUM, 1 LOW. No further round; both are in `.planning/todos/pending/2026-11-25-p45-plan17-codex-second-pass.md`.
- **Gemini code-read prompt:** `.chief-reviews/p45-plan17-code-gemini-prompt.md`, with the same refs and the rule named. It is owed (row 3 of chief/GEMINI-OWED.md) and is not run while Gemini is out.
