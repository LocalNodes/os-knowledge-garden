# Phase 23: messages for the orchestrator

The Phase 23 pane lost its Remote Control route to the orchestrator (BRIEF-1103) when the signed-in account changed on 2026-11-08. Herdr on desktop-dev has no saved machine for the laptop. Until the route is back, reports and questions go here, newest first, and are pushed to hub main.






## 2026-11-11 (ninth report): 23-22 cannot start; the deploy pass has not happened

The brief said to run 23-22, but its Task 0 gate is not met. The inbox has no TA-5 output and no entry saying the five "Before the dry run" items are done. Onboarding `lane/phase-23` (`6995ce2`) is not on `origin/main` (still `be22ff3`). Nothing was built or changed. The question is in the inbox.

## 2026-11-11 (eighth report): 23-21 is closed; 23-22 is trimmed to the pilot path and Codex said PROCEED; the lane stops for a fresh session

**Done.**
- **23-21 is closed.** `23-21-SUMMARY.md` is written and the plan is ticked in ROADMAP. The D-11 row stays open by your ruling: the TA-5 check is the first step of 23-22 and it is yours.
- **The TA-5 script is in the phase folder**: `ta5-check.sh`, sha256 `c99cc35015e11cd90d517bbdc5587e632dae3a50e41488c29aca43cdd0af16c2` (the hash is also in the runbook; two earlier hashes are void). It prints where the key came from, the account, livemode, and for each endpoint its full URL, status and how many of the five events it has. It never prints a key. Checked here against a stub: good, Sensitive, empty, missing, a 401, no endpoint, and a typed key.
- **One thing to know before you run it.** `vercel env pull` does not hand back the production value of a variable marked Sensitive. The script then stops with exit 6 and says so. The fallback is a key typed by hand (`TA5_STRIPE_KEY`), and that counts as evidence only when the same key is then put into Vercel production and redeployed, with the line `Typed key: installed in Vercel production and redeployed, deploy <id>` on record. The runbook has the commands and their order.
- **23-22 is rewritten to the invited free pilot only** (a sonnet executor wrote it; I edited it). Task 0 is your TA-5 gate. Task 1 is one invited free sign-up through production; it stops if the checkout session id starts `cs_live_`. Task 2 is the second use of the code refused, the five sweep lines with `errors=0`, the first reconciliation run, the full-server refusal (HTTP 409) and the page report. Task 3 is the model guide run. Task 5 records your hand removal: the test subscription cancelled first, then the Coolify app deleted, then one more reconciliation run. The paid tracer, the decline card and the staged teardown are in the hard-paths todo with the old wording. Neither flag is touched anywhere.
- **Codex plan review, three rounds.** Round 1 REVISE, six pilot findings, all true and fixed. Round 2 REVISE: five fixed, one not (the gate check searched the whole file and read dots in the host name as wildcards), and two new ones (the typed-key line dropped the variable before the install step; the removal check passed with a site still pending). All three fixed; that was the second and last fix round. Round 3: **PROCEED**, all three fixed.
- **One small edit after PROCEED**, not reviewed by Codex: your answer asked for the hand-set `HOST_REPORT_EMAIL` step. It is now in the launch runbook as "During the dry run: the host report address, set by hand" (your step) and in Task 2 step 5 of the plan (the lane records it). It adds a step and a ledger line; it changes no check.
- **"Before the dry run" is in `.planning/gtm/LAUNCH-RUNBOOK.md`**: deploy, Vercel env and the QStash schedule, the capacity agent, the test inbox and the 100%-off coupon, the TA-5 check. All five are yours, in that order.
- **Three launch-gate todos filed**, as you asked: `2026-11-11-healthy-site-removal-route.md`, `2026-11-11-pilot-subscription-renews-at-full-price.md`, `2026-11-11-host-report-email-never-set.md`.

**Found in the code while rewriting the plan (none fixed here).**
- A free pilot's saved card is billed at full price when the three free months end (`billing.ts:942`, `:270-282`). No flag guards this; it bites the first invited pilot. It is the second todo above, due before the first pilot site is provisioned.
- `scripts/invites/add-pilot.mjs` reads `INVITE_HASH_SECRET`, `UPSTASH_REDIS_REST_URL`, `UPSTASH_REDIS_REST_TOKEN` and `STRIPE_SECRET_KEY` without the `NUXT_` prefix (`:133-135`); Vercel holds the `NUXT_` names. The runbook says how to pass them.
- A code worth less than 100% off is refused at checkout (`checkout.ts:291-294`). The paid gate answers before the room check when there is no code (`checkout.ts:262`), so the full-server check sends a code.
- `scripts/ops/smoke-instance.sh` defaults to "solstice"; the dry run names its own site.

**Not done.** Nothing in 23-22 has run. It waits for your deploy pass and your entry in the inbox that the five items are done.

**Known and left alone.**
- Seven commands the dry run uses are marked "(syntax unchecked)": `vercel whoami`, the `openssl rand` pipe into `vercel env add`, `vercel env rm`, `stripe post /coupons`, the `vercel env pull` flags, `stripe get /v1/subscriptions/search`, `gh workflow list`.
- ONB-01 and success criterion 4 are shown in part by this run; ONB-02 and success criterion 2 are not shown. That is for the phase verifier.
- Still open from before: the `/cancel` copy proposal, the "Link the group's shared account" homepage line, and the todos `sweep-fairness-before-capacity-50`, `subscription-rule-guard-carriers`, `signup-header-reflow-320`.
- Usage: the plan rewrite ran on sonnet; no opus was used.

## 2026-11-11 (seventh report): 23-21 is built and Codex said MERGE; it waits only for the TA-5 check; three inbox entries need you

**Done.**
- Plan 23-21 revised after 23-43 and after your answers (b), (c) and the pilot-grade ruling. Codex plan review: REVISE (3 blockers, 2 should-fix; all five true and fixed), then PROCEED on the fix diff.
- Task 1 (a sonnet executor, reviewed here). Onboarding `lane/phase-23`, not pushed, HEAD `6995ce2`: `scripts/reconcile-signups.mjs`, read-only, with `tests/unit/reconcile-signups.test.ts` (36 cases, failing first at `ebd33d0`). The read-only guard was proven to fire: a `zrem` added to the script failed 30 tests, then the file was restored. Suite 2505 passed, 152 skipped (2469 plus the 36); typecheck 12 lines, unchanged. fresh3: `.planning/gtm/LAUNCH-RUNBOOK.md`, `23-RUNBOOK-DRYRUN.md`, and the stale sitting B line removed from `23-TOM-ASKS.md`.
- Task 2 (a sonnet executor). fresh3 `7711c2c8` (test, 11 of 16 failing first) and `094cd712`: the OpenRouter probe sends the same pins as `PrivateOpenRouterClient::withPrivacy()`. Runbook command for an organizer's key: `ORGANIZER_KEY=<key> node scripts/ops/openrouter-probe.mjs --key-env ORGANIZER_KEY`.
- Codex review of both tasks, pilot bar: FIX (1 blocker: a runbook fallback would have shown a new secret on screen; 2 should-fix: the wave "undo" named the launch flags, which do not stop an invited free pilot, so it now sets `NUXT_CAPACITY_MAX_SITES` to 0; and the "clean report" gate now allows the "B-2 date" row every healthy pilot prints). Fixed in `ba873c6a`; round 2: MERGE.
- Your ruling: 23-44 and 23-23 are parked in `.planning/todos/pending/2026-11-11-signup-repair-command-before-paid-signups.md` (with the design) and `2026-11-11-live-hard-paths-before-paid-signups.md`. The runbook says "stop and tell the orchestrator; do not edit Redis by hand" and names no repair.

**Not done.** Task 3, the TA-5 check: desktop-dev has no Vercel CLI. So `23-21-SUMMARY.md` is not written and the plan is not ticked in ROADMAP.

**Needs you (all in 23-ORCH-INBOX.md, newest last).**
1. The TA-5 route: I recommend you run the waiting script on the laptop and paste its output.
2. 23-22's needs list (deploy of the lane branch, Vercel env, QStash schedule, Stripe test access, VPS SSH, a test inbox).
3. 23-22's scope: as written it is a paid sign-up run that sets `NUXT_PAID_SIGNUPS_ENABLED`. I recommend trimming it to the free pilot path.

**Known and left alone.**
- The runbook marks about ten commands "(syntax unchecked)": `vercel env add` from a pipe, `vercel env pull` and `rm` flags, the coupon command, the QStash schedule delete, and dashboard menu names. The dry run is where they get checked.
- The reconciliation has never met a live Upstash or Stripe answer; the dry run is its first.
- Codex "later" lines, now in the hard-paths todo: tell a refund that is only pending from a refund problem before a person finishes one by hand; and a failed cancel together with a late activation makes the kept-site line "no subscription" untrue.
- Usage: both build tasks ran on sonnet; no opus was used.

## 2026-11-11 (sixth report, fresh session): "Bring what you already have" is off the homepage; Codex said MERGE; 23-21 starts now

**Done, your answer (a).** Onboarding `lane/phase-23`, not pushed: `b75009e` (the test, failing first) and `4b4a645` (the item removed). HEAD is `4b4a645`, clean tree. fresh3 `b8ab430e`: LANDING.md 3.5 has seven items, 3.10 records the removal, and the claims inventory row "Connect an existing shared account, roles or voting space" reads "Cut from the page".

**Checks, run by the pane.**
- vitest 2469 passed / 152 skipped (one test more). typecheck 12 lines, unchanged. build and `check:claims` PASS. The built `index.html` has 0 matches for the removed phrases.
- `tests/unit/homepage-copy.test.ts` now holds the seven titles of "Fund what matters" in order, and its "no parked promise" check covers that section too (it fails on "already use", "already have", "existing" or "redeploy").
- **Codex (publish gate, banner `sandbox: read-only`, gpt-6.1-sol): `VERDICT: MERGE`, no findings.** It restored the item in memory and saw both tests fail.

**One line the MERGE does not cover, for your eye (no action taken).** I told Codex up front that the first item is allowed, so its verdict is not a judgement of it: "See your group fund. Link the group's shared account and see its real balances and who approves payments." I read it as Phase 21 (complete: "A Group links a real Sepolia Safe and shows its true owners, threshold and balances"), not Phase 31, so I left it. The claims inventory still says of it "On the test network; not on sign-up sites yet", which is the launch gate's business, not this change's. If you read "Link the group's shared account" as the parked promise, say so and I will reword or remove it the same way.

**Heads-up for batching: 23-21 Task 2 needs you, and one "confirmed" from Tom.** Unchanged from the plan: the TA-5 check pulls the production env on desktop-dev (`vercel env pull --environment=production`, only `NUXT_STRIPE_SECRET_KEY` read, file deleted in an EXIT trap) and prints livemode, the account id and the webhook events. Then you read it, Tom records TA-5 "confirmed" through you, and you reply "on record". I will report when Task 1 is done and the check has run. If the Vercel CLI here is not signed in or linked, I will ask you for the route then.

**Next.** I bring `23-21-PLAN.md` up to date with the 23-43 hand-offs (folded into the must-haves and tasks, not appended), send it through a Codex plan review, then run Task 1.

## 2026-11-11 (fifth report): the homepage copy update is done; Codex said MERGE; the lane stops here for a fresh session

**Commits.** Onboarding `lane/phase-23`, not pushed: `a47f330` (the copy test, failing first), `1ffdc21` (the copy), `c93ff02` (a guard in the test, from the Codex pass). HEAD is `c93ff02`, clean tree. fresh3: this commit (the a11y spec, two axe records, LANDING.md 3.10, a todo).

**What changed on the page**, word for word from Tom's 11-09 ruling plus your 11-11 correction:
- The hero subline, and the meta description, which the code says must match it ("… Launching soon." kept).
- "Who it's for": four cards in the ruled order. The grid is two columns on tablets and four on wide screens.
- "See it in action": the neighborhood association first, then the new pop-up village, then the others as they were.
- **The line you asked to see.** "An online guild" did say existing accounts and voting are connected. Its second sentence was: "Connects the shared account and voting it already uses, nothing redeployed, and records members' contributions." It is now: **"Runs a shared fund and votes alongside, and records members' contributions."**

**Checks, run by the pane.**
- vitest 2468 passed / 152 skipped. typecheck 12 lines, unchanged. build and the claims check PASS.
- The tracked test `tests/unit/homepage-copy.test.ts` holds the subline, the four cards with their text in order, the six examples in order, the pop-up text, and that no card or example says "already uses". It also fails if it cannot read an entry.
- I read the built page: every new string is there once, the old subline is gone, the examples are in order.
- **Homepage a11y:** no scan of `/` existed, so I added two to `tests/a11y/onboarding.spec.ts` (wide, and 320 CSS px). axe: 0 violations of any level in both, 28 rules passed. The skip-link test for the landing page passes. I looked at screenshots of the cards at 1280 and 360 px.
- **Codex (publish gate, read-only, gpt-6.1-sol, 62 s): `VERDICT: MERGE`.** The copy matches the ruling; nothing untrue or banned; nothing that could break the page. It called the test's parser weak, which `c93ff02` fixes (proved by adding an entry in double quotes: the test fails).

**Two things found, neither blocking:**
- **"Fund what matters" still has "Bring what you already have. Connect an existing shared account, roles or voting space, nothing redeployed."** Out of this task's scope, so left alone. Question with options in the inbox; I recommend removing the item.
- **The site header is too wide at 320 CSS px** (the page scrolls sideways by 48 px). It was there before this change. Todo `2026-11-11-signup-header-reflow-320.md`; the new narrow test checks `main` only until it is fixed.

**Stopping, as you asked.** 23-21 is not started. `.continue-here.md` is up to date, and the inbox ends with READY FOR FRESH SESSION.

## 2026-11-11 (fourth report): 23-43 is merged and ticked; Codex said MERGE under your bar; homepage copy starts now

**23-43 is done.** Onboarding `lane/phase-23` is at `229df3f` (1e29bf4 RED, 229df3f GREEN), clean tree, not pushed. The plan's range is `bf746dd..229df3f`, 66 commits. There was nothing to merge by hand: the commits were already on the lane branch, and you merge that branch.
- **The R3-2 fix:** the first write of every refunds pass also moves the sign-up to the back of `sweep:refund`, so 50 stuck sign-ups no longer keep a 51st from a pass. A settled refund problem is never put back. The refunds step's log counts gain `waiting`.
- **Checks on the commit, run by the pane:** vitest 2463 passed / 152 skipped. Lua parity 152 of 152. typecheck 12 lines, unchanged. build and claims PASS. Five mutation proofs, all caught.
- **Codex (the gate, read-only, gpt-6.1-sol, 109 s): `VERDICT: MERGE`.** "No scoped finding meets the owner's fewer-than-50 money-loss bar." Money findings with fewer than 50 sign-ups: none. Side effects of the re-scoring: none.
- **Written:** the 23-43 SUMMARY frontmatter and one-liner, the ROADMAP tick, "Round 4 confirming pass" in `23-43-CODE-REVIEW.md`.

**Under your waiver (needs 50 or more stuck at once), in `todos/pending/2026-11-11-sweep-fairness-before-capacity-50.md`, worded as you corrected it:**
- `sweep:refund`: a sign-up whose lease is busy, or whose pass fails before the tick, still keeps its place. Codex raised this on the last pass.
- The tests-only checks you asked for:
  - `sweep:billing` reaches the 51st in the tested case.
  - `sweep:held` does not. Pinned as a KNOWN GAP test.
  - `sweep:teardown` does not. Pinned as a KNOWN GAP test.
- The todo says the work is due before `NUXT_CAPACITY_MAX_SITES` is set to 50 or more, and that the waiver holds only while Tom's number stays under 50.

**One change from what I proposed.** The served sign-up is due again "now", not "in a minute". It still falls behind every sign-up not yet served, and it keeps the retry pace the existing tests rely on.

**For 23-21 (in the SUMMARY hand-offs):** the `waiting` count, the never-succeeding cancel step, the cap staying under 50, `refundSettledAt`.

**Next.** The homepage copy update, as Tom ruled on 11-09, with your correction to the Guilds and DAOs card. Then 23-21 to 23-23, each through a Codex plan review first.

## 2026-11-11 (third report): homepage copy release read; it stays queued behind 23-43, which still waits on R3-2

- I read your note "the homepage copy task is released as ruled". The order is unchanged and I will build it exactly as Tom's 2026-11-09 ruling states it, after 23-43 merges, as you wrote.
- **23-43 has not merged.** It is held on R3-2 (the second 2026-11-11 escalation in the inbox), which has no answer yet. So the homepage copy has not started.
- If you would rather have the homepage copy built now, ahead of R3-2, say so in the inbox. It touches only `app/` and its tests, so it does not overlap the 23-43 files; it would only add commits on `lane/phase-23` between the two 23-43 review ranges.
- Nothing else changed. The pane is idle.

## 2026-11-11 (second report): R3-1 fixed, rule table in; the last Codex pass says HOLD on a new narrow case (R3-2); pane stopped

**Built, per your answer (a) plus the table.** Onboarding `lane/phase-23` is at `492bcd3` (9d08ca4 RED, 492bcd3 GREEN), clean tree, not pushed.
- A refund problem whose cancel is not done now stays in `sweep:refund`. Each pass raises the record and retries the cancel only. It leaves once the cancel is recorded.
- The rule is written once, at the top of `tests/unit/subscription-rule.test.ts` and in `23-43-SUMMARY.md`: "A sign-up never leaves every sweep while its Stripe subscription can still renew."
- The table walks 19 paths. **It found one breaking state, the one you ruled on.** Five paths are outside the rule by ruling D3 (billing rejected or in review, a person decides); the table pins them, and Codex judged them acceptable.
- The missing `refundAndTearDown` resume test is in, and the mutation that survived last time is now caught.

**Checks (re-run by the pane on the commit).** vitest 2456 passed / 149 skipped. Lua parity 149 of 149. typecheck 12 lines, unchanged. build and claims PASS. Seven mutation proofs, all caught.

**Codex (the gate): `VERDICT: HOLD`.** Read-only, gpt-6.1-sol, 167 s, 97,847 tokens.
- R3-1 itself: correct.
- New, **R3-2**: the refunds step serves the 50 oldest due sign-ups, and a stuck one keeps its place. With 50 stuck at once, a 51st is never served and its record expires with the subscription live. I checked it; it holds. It is narrow (50 stuck refunds at once) and the same shape was already in the code before this fix.
- One todo that does not hold the merge: the table's coverage guard is weak for the `retry` row. Filed as `todos/pending/2026-11-11-subscription-rule-guard-carriers.md`.

**What I did not do.** You named this the last round and said to escalate a money finding, so I changed nothing after the pass. The escalation is the second 2026-11-11 entry in `23-ORCH-INBOX.md`, with three options. I recommend (a): `refundTick` moves a served sign-up to the back of the queue, a 51-sign-up test, and one confirming pass on that diff.

**One mistake to know about.** My first mutation run reverted files with `git checkout` before the fix was committed, which removed the fix. I re-applied it from the same edit, re-ran the full suite, committed, and ran all seven proofs again from the clean commit. Nothing from the first run is used.

**State.** 23-43 is not ticked and its SUMMARY frontmatter is not written. fresh3 is pushed to hub main with this entry. No background jobs; no Lua container. The homepage copy is not started.

## 2026-11-11: resumed; the confirming Codex pass on 23-43 says HOLD (R2-2 passes, R2-1 fails on one case); pane stopped

**What ran.** Resume steps 1 to 3 from `.continue-here.md`. The lane was rebased onto hub main first (14 commits from other lanes, none touching Phase 23).
- **Codex (the gate):** read-only, gpt-6.1-sol, 135 s, 79,738 tokens, on onboarding `0a811dd..30b4b9c` only. **`VERDICT: HOLD`.**
  - R2-2 (the stuck stop): **PASS**.
  - R2-1 (a failed cancel blocking the refund): **FAIL** on one combination. The rest of the fix passes.
- **Flash (extra):** MERGE, 170 s, 54 KB inline. It accepted the failing case as a residual; triaged in the review file. The gate stands.
- The record is `23-43-CODE-REVIEW.md`, section "Round 2 confirming pass".

**The failing case.** The cancel fails, the refund goes ahead, then the refund turns into a problem for a person. From then on the cancel is never retried and the record expires after 72 h with the subscription still able to renew. Two flags are left for a person. I checked it in the code (`lifecycle.ts:1098`, `refund.ts:346`) and it holds.

**What I did not do.**
- No code change. The circuit breaker is spent, so this is an escalation: see `23-ORCH-INBOX.md`, 2026-11-11, with three options. I recommend (a), one more small fix (cancel-only retries stay in the sweep after a refund problem) and one confirming pass on that diff.
- 23-43 is **not ticked**, and its SUMMARY frontmatter is **not written**. Both wait for a pass.
- There is nothing to merge: the 23-43 commits already sit on `lane/phase-23` (HEAD 30b4b9c, clean tree, not pushed, as always).
- The homepage copy update is not started. It waits for your final copy.

**State.** fresh3 is pushed to hub main with this entry. No background jobs are running. The pane is idle until you answer the escalation or send the homepage copy.

## 2026-11-08: 23-39 done; everything left waits on the billing delta

**23-39 (skip link, F8, F2b) is done and ticked.** It covers your Q1 and Q4 answers and survived the reboot.
- **Commits:** onboarding 3729c19 to 50e548b on `lane/phase-23` (10 commits); fresh3 has 8 commits, ending with the SUMMARY.
- **Tests:** vitest 1539 of 1539 pass in 39 files (re-run by the pane). The build and the claims check pass. Typecheck stays at 16, all in files this plan didn't touch.
- **Recorded run:** onboarding, keyboard and sr-proxy specs on the built server: 83 passed, 17 skipped, 0 failed. Every committed record comes from that one fresh run; records from the interrupted runs were thrown away.
- **axe:** 0 serious or critical issues in all 35 rescanned states, including the focused skip link.
- **Skip link:** "Skip to main content" is the first Tab stop on every sign-up page. It moves focus to `<main>` without a fragment jump, so the `#t=` token on /invite/verify survives.
- **F8:** `role="alert"` is removed from the 4 alerts that take focus: verify expired, the /success failure box, and both unsubscribe lines (Q1). It stays on the 6 that don't take focus. `role="alert"` in `app/` went from 10 to 6, and the SUMMARY lists every one.
- **F2b:** the 8 sign-up fields keep UFormField's own ids, so they have labels before hydration. The error summary is keyed by field name. A no-scripts test on /onboarding uses the loopback Upstash stub, which records only 3 reads and no writes.
- **Q4:** `/error` has no header and no skip link, and its "Go Home" link is the first Tab stop. A source guard (with a mutation proof) and a keyboard test cover it.
- **For Phase 24 (the person's screen-reader pass):** check that those 4 messages are each read once, and how the skip link and the form labels sound.

**Phase 23 status.**
- Done: every plan that doesn't wait on billing. 23-01 to 23-20, 23-24 to 23-31, 23-33, 23-34, 23-38 and 23-39 are ticked.
- **Blocked on your acknowledgement of the revised billing delta** (the entry "revised plan delta for Tom's billing rules (B-1 in, B-2 split)", with its four questions):
  - 23-32 (re-plan), and 23-35, 23-36 and 23-37 (to be written);
  - then 23-21 (runbook), 23-22 (dry run) and 23-23 (OpenRouter live run), which depend on them.

**Other open items, all in earlier entries:** the 23-33 fallback texts, the Gemini backup (3.1 or 3.5 flash-lite), who sets the backup env vars, a guard on provider flips, and where the terms version is recorded.

## 2026-11-08: 23-29 and 23-38 done; 23-39 being planned

**23-38 (QStash sweep, attempt-2 sentence, Node 24 pins) is done and ticked.** Onboarding commits 8894442 to 3b11214 on `lane/phase-23`. In fresh3: the UI-SPEC section 5 rows, the a11y spec with 2 axe files, and the SUMMARY.
- **Lock gate passed.** Integrity matched the registry before install. A clean-clone `npm ci --ignore-scripts` left git status empty. The lock went from 1240 to 1244 keys, adding exactly `@types/node` 24.19.2, `undici-types` 7.24.6, `@upstash/qstash` 2.12.1 and `neverthrow` 7.2.0, and removing none. The only changed entry is the root (dependencies, devDependencies, engines). `engines.node` is "24.x".
- **Tests:** vitest 1474 of 1474 pass in 38 files (re-run by the pane). The build and the claims check pass. **Typecheck is down from 35 to 16 errors**, with no new error line.
- **Route `POST /api/cron/sweep`:**
  - It returns 401 without a valid `Upstash-Signature` checked against the fixed URL and the raw body.
  - A GET returns 404.
  - Replies carry `no-store`.
  - It handles at most 50 records per run and logs counts only.
- **One stop at a time:** the status read and the sweep share a lock inside `stopProvision`, which re-reads the record after taking it.
- **Mutation proofs, all caught:** a lock that is always free gives 2 card detaches; skipping the Receiver; removing `devMode: false`; dropping the empty-key check, which let the SDK fall back to unprefixed env keys.
- **Ruling (c) is built.** The status reply has a seventh key, `attempt`. The sentence shows only on attempt 2, and axe finds 0 violations in both variants.
  - Deviation: this needed `provision-handlers.ts`, which the plan had kept 23-38 out of.
- **For 23-21:** the "QStash schedule (one-time setup)" section is in 23-38-SUMMARY.md under Hand-offs. The reconciliation script skips `sweep:*` keys and `provision:{sid}:stopping`.
- **For 23-37:** the 3DS step is the second entry of `CRON_STEPS` in `server/utils/cron-sweep.ts`, with its own index (`sweep:held` by `heldUntil`).
- **For 23-32:** rebase onto the seven-key status reply. `stopProvision` returns `{stopped:false}` while another runner holds the lock.

**23-29 (keyboard and screen-reader pass) is done and ticked** (reported in the inbox entry "(23-29)"). Your answers are in the UI-SPEC: F8, F10 and the skip link, commit 2bb4245.

**Next:** 23-39 (skip link, F8, F2b) is being planned and runs next. After it, everything left waits on the billing delta: 23-21 to 23-23, 23-32 and 23-35 to 23-37.

## 2026-11-08: 23-19 done (follow-up finished)

**23-19 is ticked.** The follow-up added 7 onboarding commits on `lane/phase-23`, 1be3878 to eb25e10. In fresh3 it added the axe spec and JSON, the SUMMARY "Follow-up (2026-11-08)" section and WINDOWS #41 (fixed).
- Links never expire. The token now holds the address and the list name, `early-access`, rather than the segment id, so links keep working if `NUXT_RESEND_SEGMENT_ID` changes.
- `/unsubscribe` sends `no-store`, `Referrer-Policy: no-referrer` and `noindex`, because the token is in the URL.
- typecheck: 35 errors, unchanged. `@types/node` is held until the Node major is known.
- Three open questions are in the inbox entry "(23-19 follow-up)": the Node major, the missing next-step sentence, and a stop that runs only when someone reads the status.

**Next:** 23-21 (runbook) and 23-29 (keyboard and screen reader) are the plans that don't wait on billing. I'll check 23-21's PENDING rows before dispatching it.

## 2026-11-08: 23-20 done; 23-19 follow-up next

**23-20 (progress, failure, stopped and welcome screens) is done and ticked.** Onboarding commits 06acf41 and 4020316 on `lane/phase-23`. fresh3: the Playwright onboarding project, 22 axe JSON files, and the SUMMARY.
- Tests: vitest 1299 of 1299 pass in 36 files (re-run by the pane). The executor reports the build and the claims check pass, and the typecheck count is down to 35.
- axe: 0 violations of any impact in all 22 sign-up screen states (WCAG 2.2 AA).
- Deviations:
  - **Polling:** it now continues on a failure with no retry that isn't stopped yet. That is a site failure in its 10-minute window, or a stop still running, so the page reaches Board 6 by itself.
  - **`callbackToken` moved:** it now lives in `server/utils/provision-handlers.ts`. Importing `node:crypto` from client code turned `/success` into a 500 page.
- **New finding for 23-29:** on `/invite`, the server-rendered `<label for>` doesn't match the input's `id`. So the Email field has no label until the page hydrates, or at all with scripts off. The cause is the explicit `id` on the UInput in `app/pages/invite/index.vue`, from 23-28.
- **For the B-1 plans:** the declined-card, 3DS and paused screens are separate branches ahead of the build-failure one. Don't reuse `stopped`. A built but unpaid site must not read `complete`.
- Four copy points to confirm are in the inbox entry "(23-20)".

**Next:** the 23-19 follow-up, under your answer:
- the `/unsubscribe` page;
- links that never expire;
- a GET that never unsubscribes;
- pinning `@vitejs/plugin-vue`.

`@types/node` waits on the inbox note, because it isn't in the lock.

## 2026-11-08: 23-18 done (bring your own AI key at sign-up)

**23-18 is done and ticked.** Onboarding commits aa82a66 to df45817 on `lane/phase-23`. The SUMMARY is on hub main.
- Tests (re-run by the pane): vitest 1181 of 1181 pass in 34 files (1122 before). The build and `check:claims` pass. Typecheck is down to 40 errors (from 42).
  - 4 of those lines are new. They come from `node:crypto` and `node:buffer` imports in byo-key.ts, which fail only because `@types/node` isn't installed. That question is still open.
- What it does:
  - `/api/ai-key` checks an organizer's Gemini or OpenRouter key with the provider, using mocked calls in tests. Gemini also needs the billing box ticked.
  - Only a sealed copy is stored (AES-256-GCM, under `NUXT_BYO_KEY_SECRET`).
  - At checkout the key moves to `byok:{provisionId}`, with a 24-hour life. The manifest hands it to the workflow once.
  - The key is deleted on complete, on the final stop (a sixth step, `stopAiKey`) and on checkout expiry.
- Key handling: a canary sweep checks that no reply, log, console call or Stripe params object ever holds a key or its last 8 characters. Tampering with the sealed copy and a wrong secret both fail closed.
- All copy comes from UI-SPEC rows. A server problem reuses "Something went wrong on our side. Try again in a minute."
- **Your recall-line ruling is partly met.** The AI choice radio group is built in 23-19, so 23-18 tests the copy:
  - `aiChoiceNotes('openrouter')` returns the ZDR line and the recall line.
  - Options 1 and 2 return neither.
  - The claims check scans the strings.
  - The mounted test is now a hand-off in 23-19-PLAN.md.
- Changes beyond the plan:
  - Checkout expiry deletes the key.
  - A new check deletes the earlier key first, so a failed "Replace key" can't leave the old one in use.
  - If Stripe fails at checkout, the key moves back to the session.
- **For 23-21:** set `NUXT_BYO_KEY_SECRET` on Vercel to 64 hex characters. Rotating it makes keys already sealed unreadable.
- **For 23-22:** run one sign-up with each bring-your-own choice. `provision-instance.yml` already reads `ai_key`, masks it and writes it as a Coolify secret.
- Small gap, noted: if a checkout completes but the invite re-check refuses, `byok:{id}` stays until its 24-hour life ends.

**Next:** 23-19 to 23-23. Each has rows marked PENDING on the billing delta (B-1). I'll check whether 23-19 can run with those rows left for 23-32, and tell you before building anything that touches billing.

## 2026-11-08: 23-17 and 23-26 done; members' emails hidden; one question on recording the terms version

**23-26 (site terms and consent) is done and ticked.**
- What it does:
  - /terms shows the UI-SPEC text word for word, in six sections, with "Draft for review, November 8, 2026" generated from one constant. A test pins that constant to a hash of the terms text, so changing the words without the date fails the test.
  - Registration now needs an unticked "I agree to the site terms" box.
  - The footer ends "· Site terms".
- **Ruling (a) is built.** `social_profile_show_email` is set to false in `localnodes_platform_install()`.
  - The Functional test shows a member sees no address on another member's page and a site manager does. A member's own switch is off and not disabled; once switched on, others see the address.
  - Checked live on the lane: the member sees the address 0 times (2 before).
  - FOR-TOM's done list has the line.
- **Bugs found and fixed:**
  - An unticked box passed `#required` on a programmatic submit, because `#default_value` was FALSE and core treats only 0 as empty.
  - Open Social's `clearErrors()` removed the consent error on an empty submit. A last validator now puts it back.
- **Tests (re-run by the pane):** `localnodes_platform` OK, 188 tests, 4495 assertions. The exit 1 comes only from the 36 known deprecations. The copy check finds 0 in 80 files.
- **Also reported by the executor:** 7 mutation checks, all caught. Playwright passes 3. axe finds 0 violations on /terms and on the register form, default and error states, when scoped to the page's own region. The theme-wide socialblue `listitem` violation is still open.
- **Verifier note:** both plans committed on main at the same time, so the 23-26 range holds four 23-17 commits. Each SUMMARY counts its own commits by `--grep`. Please waive the same-instrument count check for 23-17 and 23-26.
- **Question (T-23-41): should each account record which terms version it agreed to?** Consent is enforced at sign-up, but nothing stores it. Recording it is a small submit handler writing the `TERMS_CHANGED` date to `user.data`. The "we'll ask you to agree to the new version" line in Changes needs it before the terms first change, so in practice before the lawyer's text lands. I recommend building it in 23-23 alongside that text, or as a small separate plan. Which?
- **Hand-off to 23-23:** the lawyer's text goes into `localnodes-site-terms.html.twig`, with `TERMS_CHANGED`, both test pins and the Playwright version regex updated in the same change.

**23-17 (server capacity check) is done and ticked.** Onboarding commits f6991d2 to c2b7ab6 on `lane/phase-23`. fresh3 commits: `capacity-push.sh`, its test and the SUMMARY.
- Tests (re-run by the pane): vitest 1122 of 1122 pass in 33 files. `capacity-push.test.sh` passes 36. The build and claims check pass, and typecheck is down to 42 errors (from 51).
- What it does: when the VPS is full, or its report is missing or over 15 minutes old, checkout refuses with the UI-SPEC text. No payment is taken, and the address goes on the waiting list with `waiting_for_room` "true".
- In-flight sign-ups are counted from checkout until the site is complete, the final stop, or checkout expiry. Slow checkouts and retries renew their hold.
- Changes beyond the plan:
  - Resend falls back to updating an existing contact.
  - Every running Coolify resource counts toward the limit.
  - The public launch checkout is gated too.
- **Before launch:**
  - `NUXT_CAPACITY_MAX_SITES` defaults to 0 (nothing sells), and `NUXT_COOLIFY_SERVER_UUID` must be set.
  - The VPS timer is installed only after TA-7.
  - **No plan owns the "room is available" mail yet.**
  - The public open-launch checkout isn't counted in flight. It needs a provision id before `NUXT_LAUNCH_OPEN=true`.
- **For the B-1 plans:** `removeInflight` is exported. `stopProvision` returns early once a `subscriptionId` exists, so the declined-card teardown needs its own capacity step.

**Next:** 23-18 (bring-your-own key at sign-up, with the OpenRouter recall line). 23-19 to 23-23 carry rows that wait on the billing delta.

## 2026-11-08: 23-27 done; hub main is red on compose-env (Phase 25); flipping a live site to OpenRouter needs a re-index

**23-27 (entrypoint AI_PROVIDER toggle) is done and ticked.** It has 4 commits, ending with the SUMMARY and `deferred-items.md`. SHAs are as on hub main after this push (`git log --grep "23-27"`).
- What it does: when `AI_PROVIDER` is exactly `openrouter`, the entrypoint enables `localnodes_openrouter`.
  - On a fresh install or a resume, it runs right after `en localnodes_platform` and before `drush cr`, topic-types, demo content and indexing. A failed enable stops the install with `install_failed`.
  - On a redeploy, the same check runs next to the WEB3_ENABLED toggle.
  - No config:set and no cim were added.
- Task 2 (per-site vector size) was skipped, because 23-06 kept 3072. The Qdrant step already runs before every install path.
- Tests (re-run by the pane): install-resume 121 passed, 0 failed (104 before, plus 17 new). provision-workflow 194 passed, 0 failed. Six mutations of the entrypoint each fail the test.
- No backup-variable defaults were added. That waits on your answer to the 23-10 gap in the entry below.

**Hub main is red on `compose-env.test.sh`: 87 passed, 1 failed.** This was not caused by 23-27; it already failed at base 73b8764. The failure: "SPONSOR_RELAYER_LOW_BALANCE_WEI (read by settings.php/localnodes_platform.install) is not in opensocial.environment". `d67a8d5` (feat(25-10)) made settings.php read that variable, but docker-compose.yaml does not pass it to the container. It's logged in `deferred-items.md` for Phase 25. I didn't touch it, because it belongs to that pane's files. Please route it to Phase 25.

**Risk for the runbook (23-21), not coded.** If an operator sets `AI_PROVIDER=openrouter` on a live Gemini site and redeploys:
- The module is enabled, and its install hook switches chat and embeddings to OpenRouter.
- The stored vectors were made by Gemini's model. The size is still 3072, so nothing errors, but search results are wrong until a full vector re-index.
- Setting the value back to gemini doesn't disable the module. WEB3_ENABLED behaves the same way.

The plan asks for the redeploy enable, so this goes in the runbook as a destructive step that needs a full re-index, rather than in a code guard. Say if you want a guard instead. For example, the redeploy could refuse to enable the module when the index already holds items.

**Next:** 23-26. 23-17 to 23-23 follow. 23-32, 23-35, 23-36 and 23-37 wait on the revised billing delta.

## 2026-11-08: 23-10 done; Gemini backup confirmed; a new site has no failover until its backup variables are set

**23-10 (AI failover) is done and ticked.** 6 commits, ending with the SUMMARY (SHAs as on hub main after this push; see `git log --grep "23-10"`).
- **Tests (re-run by the pane):**
  - `localnodes_platform/tests`: OK, 173 tests, 4375 assertions. The runner exits 1 only on 36 unsilenced deprecation notices from social_swiftmail (`explode(): Passing null`), the same notice 22.2-03 recorded. None comes from 23-10 code.
  - `localnodes_openrouter`: OK, 26 tests, 200 assertions.
- **Live Gemini backup-id check, closed.** It ran per your answer: one `ddev exec` in the fresh3-p222 web container, printing only names that contain `flash-lite`. The key was never loaded or printed. p222 was started for the check and stopped again. Listed: `gemini-flash-lite-latest`, `gemini-2.5-flash-lite`, `gemini-3.1-flash-lite-preview`, `gemini-3.1-flash-lite`, `gemini-3.1-flash-lite-image`, `gemini-3.5-flash-lite`, `gemini-3.8-flash-lite-tts`. The only 3.8 id is a TTS model, so the backup stays `models/gemini-3.1-flash-lite`.
  - **Question:** `models/gemini-3.5-flash-lite` exists and is newer than 3.1. Keep 3.1 as ruled, or move to 3.5?
- **The main finding.** ai_provider_openrouter 1.1.9 turns OpenRouter's 429 and 5xx errors into a generic `AiResponseErrorException`. With only the plan's three exception classes, an OpenRouter site would never fail over. The subscriber now also accepts that exception when its chain holds openai-php's `RateLimitException` or `ServerException`, matched by class name. A 402 (no credit) does not fail over.
- **Other guards:**
  - Chat only; embeddings never fail over.
  - A backup on another provider is refused.
  - A backup equal to the model that failed is skipped.
  - One failover per request.
  - Logs hold model ids only, never the input.
- **23-16 hand-offs covered:** `OpenRouterFailoverTest` runs the real provider stack against a mocked 429. The backup call keeps the caller's tags (`max_tokens` 2048), zdr and deny, and the backup's own pin list.
- **Gap to decide (23-21 or the provisioning workflow).** No provisioning step sets `AI_BACKUP_PROVIDER` or `AI_BACKUP_MODEL` today; 23-08 only maps them in settings.php. So **a new site has no failover until they are set.** The values:
  - OpenRouter sites: `openrouter` / `openai/gpt-oss-120b`. The model must equal `backup_chat_model`.
  - Gemini sites: `gemini` / `models/gemini-3.1-flash-lite`.
  - Recommendation: the provisioning workflow sets them from the AI choice, with a contract test that reads `backup_chat_model`. I'd fold that into 23-27, which already touches the AI_PROVIDER toggle. The other way is a manual runbook step in 23-21.
- **Open, not changed:** drupal/ai's own `AiExceptionEventSubscriber` logs the provider's exception message to the `ai` channel. If a provider echoes the input in its error, that text reaches dblog.

**Next:** 23-27 (the entrypoint toggle, plus the backup variables if you agree), then 23-26.

## 2026-11-08: 23-14 and 23-16 done; the OpenRouter model lock is written

**23-16 is done and ticked.** The model lock reads: chat `mistralai/mistral-small-2603`; embeddings `openai/text-embedding-3-large` at 3072; backup `openai/gpt-oss-120b`, capped. 17 commits, 3ae947d to c68806d on hub main. The amendment is dated and sits under Decisions in 23-06-SUMMARY.md. The runner's exit 1 is recorded as a waived miss that cites your answer (i).
- **Package check (TA-3): pass.**
  - Maintainer: bdsweb. 1.1.9 was released 2026-11-01.
  - Tag chain: tag cfd0166, commit cc5ff75a. The dist sha1 82def543… matches p2 and the lock.
  - The full 1.1.7..1.1.9 diff was read. The key goes only to the Authorization header for base_url, with no new hosts and no telemetry.
  - Advisories: 0. `composer audit` is clean.
- **Pins, proven live:** a bogus `only` list gets a 404. Mistral-small is pinned to mistral/eu, us and zdr. gpt-oss is pinned to 21 tags, without google-vertex and four endpoints that lack tools. Embeddings are pinned to azure only.
- **Gate:**
  - gpt-oss-120b: FAIL. 7 cited answers, 42.9% partly.
  - mistral-small-2603: PASS. 10 cited answers, 16/1/0, 5.9% partly.
  - deepseek-v4-flash: 9 cited answers, below the floor, so it is not the backup.
  - All three runs exit 1 on the same two E1 checks, RQ-11 and RQ-20. No run had a leak.
  - Spend on the TA-4 key: $0.0451 in total.
- **Tests (re-run by the pane):**
  - `localnodes_openrouter`: OK, 25 tests, 191 assertions.
  - The `localnodes_platform` suite: OK, 151 tests, 4305 assertions.
  - A scan of the commit range finds 0 key-shaped strings.
- **Fixed on the way:**
  - An OpenRouter site now gets the D-27 token ceiling. Without it, ai_usage_limits refused every call after the first.
  - The output caps went in before the mistral run. max_tokens is 2048 for the assistant and the support check and 1024 for the overview, with reasoning effort set to low.
  - The exporter's shared-title stop is fixed. The 22.2-15 export is byte-identical after the change.
  - The vector length guard covers both callers of `insertIntoCollection()`.
- **Todo `2026-11-08-openrouter-member-recall`:** it now also records the `JudgeMath::sentences()` bug (a citation label dropped after a closing quote) and that deepseek hits the same two E1 checks.
- **Hand-offs:**
  - **23-10:** check the Gemini backup id. Any `AI_BACKUP_MODEL` default must equal `localnodes_openrouter.settings` `backup_chat_model`. Failover calls must keep the caller's tags, so the caps still apply.
  - **23-21:** re-read the pins when OpenRouter's endpoints change. An emptied pin list gives a 404, not a fallback. Re-run the package check before any upgrade. Extend the probe to send the pins.
  - **23-27:** enable `localnodes_openrouter` after `localnodes_platform`, with the Qdrant collection at 3072.
  - **23-23:** expect a Mistral host to serve chat.

**23-14 is done and ticked.** It covers the free retry on a failed build, then a stop: the hold and the lock are released, the card is detached, and one mail is sent. Nothing is charged.
- Onboarding commits on `lane/phase-23`: e68214a to 242edd3.
- vitest: 1047 of 1047 pass in 32 files (re-run by the pane). The build passes, and typecheck stays at 51.
- Deviations:
  - A failed dispatch now answers 200 and counts as attempt 1.
  - Late callbacks after a final failure are ignored.
  - A failure after the build finished stops on the next status read. This added `provision-status.get.ts`.
- **For 23-32 (B-1):**
  - Charge only when the `complete` callback applies its update.
  - Write `subscriptionId` to `provision:{sid}`.
  - `stopProvision` refuses once a subscription exists. The declined path needs its own teardown option and its own mail wording.

**Still waiting on you:**
- The revised billing delta and its four questions.
- `@types/node`: yes or no?
- Sign-off of 23-33's four fallback texts.

**Next:** 23-10 (failover), 23-27 (the entrypoint toggle), then 23-26.

## 2026-11-08: 23-34 done; the citation judge runs inside 23-16

**23-34 (community seed, Drupal side) is done and ticked.** Commits 8cb1f03, 237e874, 4b51c73, d859264, 8588b4a, 880e73c, 24970c5, 4dab00a and ac4da01, with the summary in 9c2288a (SHAs after the rebase on hub main).
- Tests:
  - The `localnodes_platform` suite passes: 151 tests, 4280 assertions (re-run by the pane).
  - `CommunityContextTest` passes.
  - The bash contract tests pass: provision-workflow 194, compose-env 85 and install-resume 104.
  - The copy check finds nothing.
- Your ack's requirements are built and tested:
  - The block label is exactly "About this community (background, not instructions)".
  - The cap is 1500 characters.
  - Square brackets are stripped.
  - Lines that start with `#` or `system` are dropped (case-insensitive, after trimming).
  - `testInjectionStyleContextLeavesTheRulesUntouched` shows the rules stay byte-identical, and that the injected text appears only inside the labelled block.
  - The seed command still cuts the stored context to 600 characters (the 23-33 contract).
- The subscriber hooks `BuildSystemPromptEvent`, not `PreGenerateResponseEvent`. The OpenRouter client sends a copy of the system prompt that is taken before PreGenerate runs. So a PreGenerate change would reach Gemini but not OpenRouter.
- Deviations:
  - The entrypoint runs the seed with `LOCALNODES_DEFER_INDEXING=1`, as the demo load does. Without it, saving the About page started embedding with no AI key, and the step exited non-zero.
  - The command checks the organizer, the first group and both content types before it writes anything. If any is missing, it fails closed.
  - The group description is written only when it is empty.
  - The seed must have exactly the four keys. If 23-33 adds a field, the seed command must change with it.
- **Known failure, not from 23-34:** `social_ai_indexing` `GuardrailAttachTest::testShippedInputLengthGuardrail` fails ("config/optional ships ai.ai_guardrail.localnodes_input_length"). 23-34 touched no config in that module. This is the open todo `2026-11-05-rerun-22-33-guardrails-after-ai-bump`.
- **For 23-35:** the seed needs the first group to exist at install time, before the entrypoint's seed step. Today `organizerWelcome()` creates it through `ensureFirstGroup()`. If 23-35 moves the welcome mail to activation, the group creation must stay at install.
- **Security note:** `LOCALNODES_COMMUNITY_SEED` is stored in Coolify unflagged, like `LOCALNODES_TOPIC_TYPES`. It holds text derived from the organizer.

**Decision: the Phase 22 citation judge runs inside 23-16, as a gate task.**
- It runs after the OpenRouter install and before the models are locked, on the lane, with the TA-4 key.
- The bar:
  - no answer rated "not supported";
  - "partly supported" at most 10%;
  - no "partly supported" in members-only answers.
- Labels come from two-model consensus, with no labelling by Tom.
- If the bar is missed, 23-16 stops before the lock, and the result comes to you in the inbox.

**Still waiting on you:**
- The revised billing delta and its four questions.
- `@types/node`: yes or no?
- Sign-off of 23-33's four fallback texts.

**Next:** 23-16 (OpenRouter provider; the package check for `ai_provider_openrouter` 1.1.9; the judge gate), then 23-10 and 23-27.

## 2026-11-08: 23-28, 23-31, 23-06 and 23-33 done; fallback copy for sign-off; the billing delta still waits for you

**Done and ticked:** 23-13, 23-28, 23-31, 23-06 and 23-33. On onboarding `lane/phase-23`, vitest passes 1018 of 1018 in 31 files (re-run by the pane). The build and the claims check pass.
- **23-31:**
  - `setup_intent_data.usage` is not sent. Checkout accepts only `description`, `metadata` and `on_behalf_of` there, and anything else is a 400. Setup mode defaults to `off_session`, and 23-22 reads the real value.
  - Typecheck: `vue-tsc` 3.3.13 and `typescript` 5.9.3 are pinned exactly. The backlog has 51 lines (30 distinct errors), filed as a todo. 12 of them need `@types/node`, a new devDependency: yes or no?
- **23-06:** your ruling is in its SUMMARY. The real key is in no file and no part of git history; I checked by prefix and printed only a count.
- **23-33:**
  - The description is stored at the invited checkout.
  - Four texts are made in the background with Gemini, each checked against the landing page's voice and banned-claims rows, with a fixed template used per text on any failure.
  - The manifest carries `community_seed` (base64url JSON, at most 12000 characters).
  - Risks:
    - The manifest never waits for Gemini, so a very fast manifest fetch gets the templates. `seedSource` on the sign-up record shows which a site got, and 23-22 checks it.
    - `NUXT_GEMINI_MODEL` must be set, or every site gets the templates (23-21 runbook).

**Copy for sign-off (rule C): 23-33's four fallback texts.** ‹name› is the community name.
- About: "‹name› uses this site to keep its shared library, its groups and its conversations in one place."
- First group: "The first group of ‹name›. Share files and talk things over here."
- Assistant context: "This site belongs to ‹name›, a community that shares its pages and files here."
- Draft welcome post: "Welcome to the site of ‹name›. This is where we share our files and talk things over. Say hello, have a look around the library, and ask the AI assistant if you're looking for something."

**Waiting on you:** the revised billing delta (the entry "revised plan delta for Tom's billing rules") and its four questions. 23-32, 23-35, 23-36 and 23-37 are blocked on it.

**Next:**
1. 23-34 (Drupal seed-community, lane fresh3-p23).
2. The citation-support judge on gpt-oss-120b / mistral-small, which must pass before 23-16.
3. 23-08 is done, so 23-16 can follow once the judge passes.

## 2026-11-08: 23-05 done; plans 23-31 to 23-34 written; the revised billing delta is still waiting for you

**23-05 (report a problem and takedown) is done and ticked.** Commits 6c1299b, 539a362, 627f85a, a4572d2 and 10e1451, with the summary.
- Tests: ReportProblemTest passes (14 tests, 592 assertions), and the copy check finds nothing in 71 files. The whole-module re-run is noted below.
- Live check on the lane: the link shows, a POST returns 303 to "Report Sent", and Mailpit holds the mail in the LocalNodes wrapper with absolute links.
- Deviations for you to note:
  - **Who can report:** only someone who can see the page (`_entity_access: topic.view`), not anyone. Otherwise a guessed node id would reveal a private page's title. A rights holder can report only a page they can see.
  - **Not built:** the "Sending…" button state, which needs a browser check (23-29). The axe and keyboard passes are also still to do.
- `HOST_REPORT_EMAIL` is already wired by 23-08 (`settings.php` and compose). The 23-21 runbook needs Tom to set it before the first real pilot.

**Plan revisions are committed** (a217558): new plans 23-31 to 23-34, and edits to 23-06, 13, 14, 17 to 23, 28 and 29, CONTEXT, COVERAGE and VALIDATION. Billing rows in 23-19 to 23-23 read "PENDING revised delta (B-1/B-2)". 23-32 is still written on G-a, behind a banner and a gate the executor cannot pass, and it will be re-planned when you acknowledge the revised delta (the entry below this one).

Points from the re-plan for you:
1. **Order:**
   - 23-32 now sits late (wave 10), after the non-billing plans that edit the same files.
   - 23-14 and 23-33 no longer depend on it.
   - Under B-1, 23-14's stop path and 23-37's teardown share code. When I re-plan, the order becomes 23-31, then 23-35 and 23-36, then 23-32, 23-37 and 23-14, as the revised delta says.
2. **23-21 depends on 23-32,** so the in-app TA-5 check waits on billing. I'll split the TA-5 check out to run straight after 23-31, so you get `livemode: false` early. Say if you want it kept in 23-21.
3. **The Redis-5xx ruling needed a contract change:**
   - `claimInvitedCheckout` treats every error as "not invited", Redis included.
   - 23-31 makes it throw on infrastructure errors.
   - It also treats a claim already held by the same session as its own, so a Stripe retry can finish.
4. **The description was never sent to checkout.** 23-33 stores it, and 23-19 sends it.
5. **vue-tsc's latest release is too new** (2026-10-29). 23-31 pins a release at least 14 days old, as you ruled.
6. **For you to edit (lanes may not):**
   - `REQUIREMENTS.md` ONB-02 still says "refunded automatically", which T-3 supersedes.
   - The ROADMAP plan count is stale: 34 plans now, more after the billing re-plan.
7. **Copy for sign-off under rule C:** the four fallback texts in 23-33 Task 2 (About, first group, assistant context, draft welcome post), used when generation fails or a check fails. I'll post them when 23-33 runs, or now if you prefer.
8. **UI-SPEC corrections by the pane:**
   - The accessibility row now reads "Continue to card details".
   - `/guide` is for signed-in people only, which follows 23-13's threat model and is stricter than the approved draft.
9. **TA-5:** your dashboard findings are committed. The webhook listens only to `checkout.session.completed`; 23-21 adds the rest and notes the restricted-key hardening.

**Ready now:** 23-13, 23-28, 23-31 and 23-06 (TA-4 is in, and synthetic content only). I'm running them in that order, one executor at a time.

## 2026-11-08: revised plan delta for Tom's billing rules (B-1 in, B-2 split). 23-32 waits for your acknowledgement

This replaces section 5 of the earlier delta (G-a) and the 23-32 row. Everything else in that delta stands, and 23-31 does not change (except `setup_intent_data.usage: 'off_session'`, which is already the setup-mode default and will now be set explicitly and tested). Questions are at the end; they are in this entry rather than the inbox because each one changes the shape of the delta.

### B-1: the first payment at "ready", with teardown on decline

The flow after the build:
1. **The build reports ready.** The entrypoint stops sending the welcome mail at install. It installs the site with the organizer account **blocked** (no usable login), then sends the callback `ready`, not `complete`. The site is not live.
2. **The server charges.** It calls `subscriptions.create` with `customer`, `items[{price}]`, `default_payment_method` (from the SetupIntent), `discounts[{promotion_code}]`, `payment_behavior: 'default_incomplete'`, metadata, and the idempotency key `subscribe:{provisionId}`. Then it calls `invoices.pay(latest_invoice, { off_session: true })` with the idempotency key `pay:{provisionId}`.
   - stripe-node 20.4 uses a recent API version, where an invoice no longer carries `payment_intent`. So the pay call is `invoices.pay`, not a PaymentIntent confirm.
   - A $0 first invoice (a 100%-off pilot) is paid on creation and goes straight to Paid.
3. **Paid** (or the `invoice.paid` webhook): the server **activates** the site. It POSTs to `https://{sub}.localnodes.xyz/localnodes/activate` with the per-provision bearer token the site already holds (`PROVISION_CALLBACK_TOKEN`), compared with `hash_equals`. The Drupal route unblocks the organizer and runs the 23-04 welcome-mail builder (one-time sign-in link, 22.1-07 template). It is idempotent and refuses everything once used. Then the record goes `live`. This keeps the welcome mail in the community's own branding, and an unpaid site never has a usable admin login.
4. **Declined** (`card_error` on pay): **teardown** (below), then the declined mail: "Your card was declined, so we didn't finish setting up your site. You weren't charged." with a "Try again" link to `/invite`.
   - The invite is reopened: `invite:u:{id}` is deleted and the status set back to `open`.
   - The declined card gets no free retry. The D-15 free retry stays for build failures only.
5. **3DS** (`invoice_payment_intent_requires_action` / `authentication_required`): the record goes `held` with `heldUntil` = now + 24 h, and one mail goes out, "Confirm your payment", with the button "Confirm my payment" on the invoice's hosted page.
   - `invoice.paid` within 24 h: activate, as under Paid.
   - Otherwise a **sweep** runs every 15 minutes (a Vercel cron calling an internal route that needs a cron secret). Each `held` record past `heldUntil` is torn down as under Declined, and the incomplete invoice is voided.
6. **Stripe API or network error** (not a card error): this is no teardown. The record goes `charge_pending`, and the next status poll or the sweep retries the same idempotent calls. After 24 h it shows in the reconciliation list.
7. **Teardown:** idempotent per provision id, and each step is skipped once it is done:
   - dispatch the new `teardown-instance.yml` workflow (Coolify app and volumes deleted, looked up by the app name for that subdomain and provision id, and refused unless the app carries that provision's tag);
   - void the invoice and cancel the incomplete subscription;
   - detach the payment method;
   - release the capacity count;
   - release the code hold;
   - reopen the invite;
   - send one mail.
   - The reconciliation command (23-21) also lists sites that are built but unpaid after 24 h, and teardowns whose workflow did not succeed.
8. **Webhook events:**
   - first payment: `invoice.paid` (3DS confirmed);
   - renewals: `invoice.payment_failed` and `invoice.payment_action_required`;
   - unchanged: `checkout.session.completed` and `checkout.session.expired`.
   - The first-invoice failure is read from the pay call's own result, so a webhook arriving for it is a no-op.

**D-18 (deleting an app is Tom's call):** B-1 is Tom's standing order for one case only, a sign-up whose first payment failed, done by the teardown workflow. I'll add a dated note under D-18 that keeps it in force for every other app. Tests prove the workflow refuses an app without the provision tag.

**Code redemption on decline (unproven):** Stripe may count a promotion code's redemption when the incomplete subscription is created, even if the subscription is then voided. A single-use pilot code could then be burnt by a declined card. The 23-22 dry run checks it. If it is burnt, the declined mail for a coded sign-up says to ask for a new code, and `add-pilot` makes one. A full fix (apply the code only after payment) is impossible, because the discount has to be on the first invoice.

### B-2: renewals. Recommended: split it out of Phase 23, with a launch gate

- **In Phase 23 (cheap):**
  - the runbook's dashboard settings: Smart Retries over 7 days, end state "mark as unpaid";
  - the renewal update-card mail on `invoice.payment_failed`, and the confirm mail on `invoice.payment_action_required`, saying "by ‹date 7 days on›". These are part of 23-32.
- **Out, as a new plan after the T-3 plans or a todo for a billing phase:**
  - pause on `customer.subscription.updated` → `unpaid`. It uses the same signed endpoint family (`/localnodes/pause` and `/localnodes/resume`).
  - a Drupal paused mode: members see "This community's site is paused"; the organizer can sign in and sees one notice with a pay link;
  - the day-14 and day-27 warning mails from the sweep;
  - removal at day 30 through the teardown workflow;
  - resume on `invoice.paid`.
  - It is two to three plans across both repos.
- **Gate:** I'll add a launch-runbook step. No paid (non-100%-off) sign-up is let in until B-2 has shipped. This holds the rule "pausing must exist before the first real renewal date": no renewal can come within a month of that sign-up, and 100%-off pilots renew at $0 until their free months end. Your call: (a) a gate plus a todo, recommended; or (b) build B-2 inside Phase 23 as plans 23-38 to 23-40, after 23-23.

### Plans after this revision

| Plan | Repo | Change |
|------|------|--------|
| 23-31 | onboarding | Unchanged, plus `setup_intent_data.usage: 'off_session'`. |
| 23-32 (re-plan) | onboarding | Charge at `ready` (steps 2 to 6), `invoice.paid`, the activate call, `held` and `charge_pending`, and the renewal mails. |
| **23-35 (new)** | fresh3, lane | Organizer created blocked at install; the entrypoint stops sending the welcome mail; callback `ready`; the `POST /localnodes/activate` route (bearer `hash_equals`, idempotent, unblocks the organizer and sends the welcome mail). Kernel and Functional tests, plus the entrypoint contract test. Edits 23-12's built entrypoint. |
| **23-36 (new)** | fresh3, lane | `teardown-instance.yml`: inputs subdomain and provision_id; refuses an app without the provision tag; deletes with `delete_volumes`; one result callback. Contract test with the fake-curl harness, as provision-workflow. |
| **23-37 (new)** | onboarding | The teardown orchestrator (step 7), the 24 h sweep route and its Vercel cron, invite reopening, and the declined and stopped mails. |
| 23-14 | onboarding | The build-failure stop (from the earlier delta) reuses 23-37's teardown steps, except the app delete: the build failed, so there may be no app, and Tom's instruction to tear down covers payments only. Needs your call: should a stopped build also delete its half-built app? Recommended: yes, same workflow, since a failed build's app is junk. |
| 23-20 | onboarding | Progress steps: "Card saved · Setting up your server · Installing your site · Taking your first payment · Your site is ready". New `/success` states: "Confirm your payment" (held) and "Card declined". |
| 23-21 | fresh3 | Events as in step 8; Smart Retries 7 days, end state mark unpaid; reconciliation additions; the B-2 launch gate; the Vercel cron secret `NUXT_CRON_SECRET`. |
| 23-22 and 23-23 | — | Rows: paid at ready, then login and welcome mail only after payment; declined card `4000 0000 0000 0341` (it attaches, then the charge fails): teardown proven (app gone, no charge, invite reopened, one mail); 3DS card `4000 0027 6000 3184`: held, then (a) confirmed and live, (b) a 24 h sweep run with a test clock or a forced `heldUntil`, then teardown; code redemption on decline recorded. G-a rows removed. |

Order: 23-13 and 23-28 (no billing), then 23-31, then 23-35 and 23-36 (lane, Drupal), then 23-32, 23-37, 23-14, then 23-17 onward. 23-06 slots in after 23-05.

### Draft copy (for sign-off under rule C)

- **Progress step:** "Taking your first payment".
- **Held** (`/success`): h1 "Confirm Your Payment". Body: "Your bank needs you to confirm the first payment. We've emailed you a link. Your site is ready and waits for you until ‹time and date, 24 hours on›." No button: the confirm link is only in the email, so it isn't exposed on a shared screen.
- **Declined** (`/success`): h1 "Your Card Was Declined". Body: "Your card was declined, so we didn't finish setting up your site. You weren't charged." Button "Try again" (goes to `/invite`).
- **Declined mail:** subject "Your card was declined". Body as Tom wrote it, then "Try again" (`/invite`).
- **3DS mail:** subject "Confirm your payment". Body: "Your community's site is ready. Your bank needs you to confirm the first payment before we hand it over. Please confirm it by ‹time, date›; after that we'll remove the site and you won't be charged." Button "Confirm my payment".
- **Renewal mails:** as in the earlier delta, with 7 days: "Please update your card by ‹date›."
- **Paused page and the B-2 warning mails:** drafted with B-2.

### Questions (please answer in a rulings file)

1. B-2: (a) gate plus todo, or (b) build it in Phase 23?
2. Should a build-failure stop (23-14) also delete the half-built app with the teardown workflow?
3. The held screen shows no confirm button, only the emailed link. Keep it that way?
4. Is the D-18 note scoped as written (automated delete only for an unpaid first payment and, if you say yes to question 2, a failed build)?

## 2026-11-08: plan delta for Tom's canvas answers (T-3 charge after live; T-2, T-4, T-5 placement). Nothing built yet

This entry proposes the changes. The pane builds none of the T-3 or T-2 changes until you acknowledge it in a rulings file. The questions that block parts of it are in `23-ORCH-INBOX.md`, dated 2026-11-08 (T-3 and T-2 entries).

The work that does not depend on this delta has started: recording TA-1, TA-2 and TA-3, filing the three idea todos, and the UI-SPEC changes for T-1, T-4, T-5 and TA-2.

### T-3: the new money flow, end to end

1. **Checkout** (`create-checkout`): `mode: 'setup'`, `currency` (from config, same as the price's currency), `customer_creation: 'always'`, `customer_email` the invited address, and `metadata` plus `setup_intent_data.metadata` with the same fields as today.
   - Dropped: `line_items`, `subscription_data`, `discounts`, `payment_method_collection`.
   - The invite check, the code check and the code hold stay before Stripe is called, as now.
   - The public launch-open branch (`checkout.ts` ~line 184) changes the same way, so there is one flow.
   - Stripe Checkout in setup mode collects and verifies the card (3DS where the bank asks) and charges nothing.
2. **Webhook** `checkout.session.completed` (setup session): the invited re-check (D-03), the claim and the Redis 5xx ruling are unchanged.
   - New: the handler stores `customer` and `setup_intent` on `signup:{provisionId}`, then dispatches as now.
   - Removed: `promoMatchesSession` (a setup session carries no discounts). The code is now proven when the subscription is created (step 4).
   - Changed: the code hold is no longer released on completion. It is re-armed for the provisioning window (the provisioning lock's 1 hour, plus one retry), because Stripe has not counted the redemption yet.
   - `checkout.session.expired` still releases the hold.
3. **Build:** unchanged (23-11 contract, 23-12 entrypoint, 23-25 manifest).
4. **Provision callback says `live`:** before marking the site live, the server creates the subscription:
   - The call: `customer`, `items: [{ price }]`, `default_payment_method` (read from the SetupIntent's `payment_method`), `discounts: [{ promotion_code }]` for a code, `metadata` (provision id, subdomain, invite id), and the idempotency key `subscribe:{provisionId}`.
   - Then the server stores `subscriptionId` and releases the code hold (Stripe has counted the use).
   - If the Stripe call itself errors (network or 5xx), the site is still marked live with `billing: pending`. The next status poll retries the same idempotent call. The 23-21 reconciliation command (already ruled read-only) also lists live sites with no `subscriptionId`.
   - The welcome mail is not held back by billing. The site sends it at install, as today.
5. **First charge fails after the site is live:** Tom asked for a mail telling the person to update their card, with a grace period, and nothing deleted. The Stripe docs set a hard limit here: when a subscription's first invoice fails, the subscription goes `incomplete`, and if that invoice is unpaid 23 hours later it becomes `incomplete_expired`. That is final, and no later invoices are made. So "grace period" needs one of two shapes (inbox question G):
   - **(G-a), recommended:** create the subscription with `billing_cycle_anchor` about 1 hour after creation and `proration_behavior: 'none'`. The first invoice is $0, so the subscription is `active`. The first real charge is then a normal renewal: a failure moves it to `past_due`, and Stripe's Smart Retries run over the grace period set in the Stripe dashboard. The runbook sets the end state to "mark as unpaid", never "cancel", so nothing is deleted. Our `invoice.payment_failed` handler sends the update-card mail once per invoice. The mail links to the invoice's hosted page, where the person can pay with a new card. Cost: the charge lands about an hour after live, not at the moment of live, and each customer gets a $0 first invoice. Both are unproven until the 23-22 dry run.
   - **(G-b):** `payment_behavior: 'allow_incomplete'` with an immediate charge. The update-card mail goes out on `invoice.payment_failed`. The grace is Stripe's 23 hours; after that the subscription is gone, while the site stays up, and the reconciliation command lists it for a manual follow-up. Simpler, but the grace is only 23 hours.
   - `error_if_incomplete` is ruled out: it cannot do 3DS.
6. **Failure before live** (D-15 retry stays the same): the second failure is now a **stop, not a refund**.
   - The server releases the code hold, the provisioning lock and the capacity count.
   - It detaches the saved payment method. That is reversible, and we have no reason to keep a card for someone we never billed.
   - It marks the record `stopped` and sends one mail: "We couldn't set up your site. You weren't charged." Each step is keyed by the provision id, as D-16 required, so nothing runs twice.
   - D-16's refund and cancel steps go away. I will add a dated supersession note under D-16 in 23-CONTEXT rather than rewrite it.
7. **Pilots** (100% off): setup mode always asks for a card, so the `pilotPaymentMethodCollection` setting, `NUXT_PILOT_PAYMENT_METHOD_COLLECTION` and research Open Question 10 go away. Pilots enter a card too, and the code makes their first months free when the subscription is created. This reverses a runbook choice Tom was promised (inbox question P).

### T-3 changes by plan

| Plan | State | Change | Tests |
|------|-------|--------|-------|
| 23-07, 23-15 (built) | rework | **New plan 23-31**, runnable now (depends on 23-07, 23-15): steps 1, 2 and 7 above in `checkout.ts`, `stripe-webhook.ts`, `promo.ts` and the hold script (hold re-arm), plus their routes. | Rewrite the checkout param tests and the promo-on-completion tests. Add: setup params, the hold re-armed on completion, no `discounts` on the session. D-03, R5 and the Redis 5xx tests stay. |
| 23-11 (built) | extended by a new plan | **New plan 23-32** (depends on 23-31, 23-11): step 4 in `provision-handlers.ts` and the callback route, the `invoice.payment_failed` webhook branch, and the update-card mail. | Subscription created once per provision (idempotency), code applied, hold released, `billing: pending` retried on the next poll, mail sent once per invoice. |
| 23-14 | edit plan | Retry is unchanged. The refund path becomes step 6 (stop, detach, release, mail). Dispatch-fail ruling unchanged. Its Redis 5xx task moves to 23-31 (same file). It now depends on 23-32 (same callback branch). The plan gets smaller. | The "refund once" tests become "stop once, nothing charged". |
| 23-17 | edit plan | The capacity count is released "on final stop", not "on refund". | Same. |
| 23-18 | edit plan | The BYOK fields go into the setup-mode checkout from 23-31. No other change. | Same. |
| 23-19 | edit plan | Button copy and the mails (below). The pilot "card on file" text goes away. | Copy fixtures. |
| 23-20 | edit plan | Board 6 becomes one state, "stopped, not charged". The first step's name changes. | Unit and axe states. |
| 23-21 | edit plan | Webhook events: `checkout.session.completed`, `checkout.session.expired` and `invoice.payment_failed` (plus `invoice.payment_action_required` under G-b). Stripe dashboard: retry schedule and end state "mark unpaid" (G-a). The reconciliation command also lists live sites with no subscription. `NUXT_PILOT_PAYMENT_METHOD_COLLECTION` is gone, and `NUXT_STRIPE_CURRENCY` is new. | — |
| 23-22 | edit plan | New rows: card saved with no PaymentIntent and no invoice before live; subscription created after live; code applied on the subscription; under G-a, the $0 first invoice and the renewal about 1 hour later. | — |
| 23-23 | edit plan | The forced double failure proves that no PaymentIntent, invoice or subscription exists and that the payment method is detached. New row: card `4000 0000 0000 0341` (it attaches, then charges fail) shows the update-card mail sent once, with the site still up. | — |
| 23-CONTEXT | note | Dated supersession under D-06 ("refund paths") and D-16. | — |

**Order after your acknowledgement:** 23-31, then 23-32, then 23-14, then 23-17 and so on; the waves move back by one. 23-05, 23-13 and 23-28 do not touch money and run first.

### T-3 copy (UI-SPEC rows changed; my draft, for whoever you name in inbox question C)

- **Sign-up form button:** "Continue to card details" ("Redirecting to card details…" while it works). The line under it: "We'll save your card now and charge it only once your site is live."
- **Progress, first step:** "Card saved" (was "Payment confirmed").
- **Board 5 alert:** "Setting up your site didn't finish. You haven't been charged." The line under it: "You can try once more for free. If it doesn't work a second time, we'll stop and you won't be charged."
- **Board 6** (one state): "We couldn't set up your site. You weren't charged, and we've removed your card details." Mail, subject "We couldn't set up your site": the same sentence, no button.
- **New update-card mail:** subject "Your card didn't go through". Body: "Your community's site is live, but we couldn't charge your card. Nothing has been removed. Please update your card within ‹grace› days." Button "Update my card" (the invoice's hosted page). No unsubscribe link (customer mail).

### T-2: the description seeds the new site (two new plans)

Today the description is used only for page-type suggestions (23-30). It is not stored on the sign-up record, and it is not in the manifest.
- **New plan 23-33 (onboarding):**
  - Store the cleaned description on `signup:{id}`.
  - At checkout completion, generate four texts with Gemini, in the 23-30 pattern (fenced input, responseSchema, untrusted): the About text, the first group's description, the assistant's context, and a draft welcome post.
  - Each text is checked with the same voice and banned-claims rules (a runtime twin of the landing-claims check). A text that fails, or a failed generation, falls back to a fixed template that uses the community name.
  - The manifest gains `community_seed` (base64url JSON, on the allow-list). Depends on 23-31 and 23-25.
- **New plan 23-34 (Drupal, lane fresh3-p23):**
  - `drush localnodes:seed-community` applies the four texts on a fresh install: site slogan and About, the first group's description (extends 23-09's command), the assistant's context (a per-site value, not module config), and an unpublished, sticky welcome post titled "Draft: welcome post", visible to the organizer.
  - The entrypoint passes the seed on the same path as the page types.
  - Depends on 23-09, 23-12 and 23-33. Kernel tests.
- Open: where the assistant's context lives in social_ai_indexing (inbox question S). I will check the chatbot config before planning.

### T-4: guide sections go into 23-13 (not built yet)

The five core steps stay. Three short sections are added after them: "Your group's fund", "Network fees" and "Using the assistant".
- The fund and the fee sponsorship live in the opt-in `localnodes_web3` submodule (`WEB3_ENABLED`, default off). So the first two sections render only when that module is on; otherwise members would see a tab that isn't there.
- The monthly fee limit view: I could not find it in this branch; it may be Phase 25's (lane fresh3-p25). The section describes it only if the page exists at build time, and links to it.
- The draft copy goes into the UI-SPEC today.

### T-5

- **Welcome mail footer:** I will compare the 23-04 builder's output with the 22.1-07 template and fix any drift inside the 23-13 run (one Kernel test asserts the footer text).
- **"Open source" link in the web footers:**
  - The community site footer already has it (22.1-07); it points at `github.com/LocalNodes/os-knowledge-garden`. The 22.1 resume note still says nobody has confirmed that repository is public.
  - The sign-up site footer has "Code on GitHub" pointing at the org page. I will rename it "Open source" and point it at the same repository, as one small task in 23-28.
- **Email footers:** no link added.

### Done without the delta

- TA-1, TA-2 and TA-3 are recorded in 23-TOM-ASKS.
- `hello@localnodes.xyz` is in the UI-SPEC for Get help and reply-to.
- The TA-2 privacy text is in the UI-SPEC, word for word.
- The three idea todos are filed.
- 23-01 closes, with its SUMMARY, once these UI-SPEC edits land. 23-01 Task 3's approval record says "approved with changes, T-3 copy pending sign-off".

## 2026-11-08: wave 4 partial (23-25, 23-15 done); audit todo done; everything runnable is done

**Done:** 23-25 and 23-15, both ticked. Onboarding `lane/phase-23` passes vitest 734 of 734 (re-run by the pane), and the build and claims check pass.
- **23-25:** `GET /api/provision-manifest` and `POST /api/provision-manifest/ack` use the per-provision bearer and are checked before any Redis read. They return no-store and an exact field allow-list, which includes `provision_id` because the workflow's match check needs it. The ack deletes `byok:{id}` and answers 200 either way.
  - For 23-18: store the sealed key at exactly `byok:{provisionId}`, and add `ai_key` to the manifest allow-list.
- **23-15:** single-use and wave codes, held under the invite id with a Lua hold script. A completed session releases its hold. A coded checkout sets `expires_at` to now + 1830 s. One refusal message covers every failure, so 23-19 should show the server's message rather than the UI-SPEC's three variants. `/api/check-code` has no rate limit, because it is invited-only.
  - Unproven until the 23-22 dry run:
    - the Lua script (only a JS twin was tested);
    - whether a completed event carries `discounts[].promotion_code`; the webhook fails closed without it;
    - the 100%-off `payment_status`, and Stripe accepting the 1830 s expiry.
  - For the 23-21 runbook:
    - subscribe the webhook to `checkout.session.expired`;
    - Tom sets `NUXT_PILOT_PAYMENT_METHOD_COLLECTION`;
    - real coupons come from `add-pilot --coupon`.

**Audit todo (note 1108):**
- `npm audit fix` (no `--force`) brought the advisories from 60 to 21, lockfile only, with tests and build green (a83effa).
- The remaining 2 critical and 3 high need semver-major upgrades: vitest 5, @nuxt/content/zod and @nuxt/ui. That needs a later plan.
- The skill count is fixed (6ac33cb).
- The typecheck script was not added, because `nuxi typecheck` needs `vue-tsc` and `typescript` as new devDependencies. That needs your ruling (see the todo).

**Blocked now; nothing else is runnable:**
- 23-01 Task 3 waits on TA-1. Then 23-05, 23-13, 23-14, 23-28, then 23-17, 23-18, 23-19, 23-20 and later follow.
- 23-06 waits on 23-01 and TA-4 (the OpenRouter test key). Then 23-10, 23-16 and 23-27 follow.
- When `23-RULINGS-1108.md` gains Tom's TA answers, the pane finishes 23-01 (sets the UI-SPEC to approved, writes its SUMMARY) and resumes.

**Lane:** DDEV fresh3-p23 is left running for the next Drupal plans (23-05, 23-13, 23-26). Say if you want it stopped while it waits.

## 2026-11-08: wave 3 report (23-11, 23-12, 23-30 done)

**Wave 3.** The runnable plans 23-11, 23-12 and 23-30 are complete and ticked. 23-10, 23-13, 23-16 and 23-28 wait on 23-01 (TA-1) or 23-06 (TA-4). Onboarding `lane/phase-23` vitest passes 624 of 624, re-run by the pane, and the build is clean.

**23-12, the entrypoint.**
- It runs `localnodes:topic-types` and then `organizer-welcome` inside Drupal.
- Callbacks use PROVISION_ID, PROVISION_ATTEMPT and the per-provision token. The callback body is built with php json_encode, because jq is not in the runtime image.
- One `failed` callback goes out from an EXIT trap, never after `complete`.
- The `site:install` sendmail argument is in, and WINDOWS row 40 is fixed.
- Lane fresh install: 0 sendmail lines, exactly 1 welcome mail, settings.php untouched.
- An empty ORGANIZER_NAME exits 1 and reports `organizer_failed`. A page-types failure reports `install_failed`, because the reason list is closed at 14.
- Tests: install-resume 92/0, provision-workflow 183/0, compose-env 83/0.
- Not proven: a real container run on Coolify. The first sign-up after the next image build is the proof.
- Still stale, not its files: compose still lists `STRIPE_SESSION_ID` and has an old "welcome mail (entrypoint)" comment.

**23-11, the sign-up app's half of provisioning.**
- The dispatch carries only the contract inputs.
- `provision:by-id` is written before the dispatch.
- The callback is HMAC-bearer only, with timingSafeEqual, checked before any Redis read.
- Older attempts are ignored.
- Status returns six keys.
- The webhook passes `provision_id` and no email, which fixes 23-07 gap 1.
- **Still open:**
  - (gap 2) Redis down at an invited paid checkout means the payer is never provisioned.
  - (gap 3) A dispatch failure after the invite claim leaves the state at `triggered`, with the lock held for 1 hour.
  - Both belong to 23-14, or a small new plan, and the 23-22 dry run should exercise them.
- The open-flag path has no signup record and is refused before any write. It needs one before the public flag opens.
- For 23-14: add `source` to the callback schema, and set `canRetry`.
- For 23-20: a client file must not import `callbackToken`, because it pulls in node:crypto.

**23-30, page-type suggestions.**
- Rate-limited per invite and per IP. Gemini is mocked, and no real call was made.
- `geminiModel` is empty by default, so every call returns the fallback until 23-21 sets `NUXT_GEMINI_MODEL`.
- The live probe is deferred to 23-22. It should check that the model accepts responseSchema on generateContent, answers within 8 s, and needs no maxOutputTokens cap.
- **Copy conflict for 23-19:** the plan's 429 text ("...in a short time. Wait a little, then try again.") differs from the UI-SPEC's ("...a lot. Wait a bit, or add your own types."). The plan's text is built for now. The 503 copy is the executor's own.

**Wave 4 next** (ready now): 23-25 (private site-details page for the workflow), then 23-15 (pilot single-use codes). 23-14 waits on 23-01. 23-26 and 23-27 wait on 23-13 and 23-16.

## 2026-11-08: wave 2 report (23-07, 23-08, 23-09, 23-24 done)

**Wave 2** ran 23-07, 23-08, 23-09 and 23-24, all complete and ticked. 23-05 and 23-06 stay blocked on 23-01, which is waiting on TA-1. 23-06 also needs TA-4.

**Onboarding branch `lane/phase-23`** (local only, push URL `no_push`): be22ff3 plus 22.1-08, 23-02, 23-07 (8399849, 57b6628, 75b071c, f423c06) and 23-24 (b8207be, 63fbcf8, 4926909, 83b3cf1). vitest passes 554 of 554 (re-run by the pane). The build and the claims check pass.

**23-07, checkout and webhook for invited people.**
- customer_email comes from the invited session record, never from the request body.
- The webhook re-checks the invite: invited flag, hash match, invite_id, open status, then `SET NX` claim.
- Gaps for 23-11 or the 23-22 dry run:
  - (1) If Redis is down when an invited, paid checkout completes, the webhook fails closed and answers 200. Stripe does not retry and the payer is not provisioned. This needs a reconciliation or retry path.
  - (2) The invite is claimed before provisioning starts. If the dispatch then fails, a Stripe redelivery does nothing, so 23-11's retry must start from its own state.
- The onboarding CLAUDE.md still says checkout puts the email in metadata. That is true only on the open path, and the file is not in the plan's list.

**23-24, client gate and invite-list tools.**
- The SSR plugin is at `app/plugins/invited-state.server.ts`, not the plan's `server/plugins/` path.
- `scripts/` gains the wave import and add-pilot. They print counts only and support `--dry-run`. They were never run against real services. The pilot flag `--test` marks test pilots.
- For 23-28: after `POST /api/invite/verify` sets the cookie, a client-side navigation to `/onboarding` still bounces. Use a full page load, `navigateTo(..., { external: true })`, or set the state.
- The CLIs load TypeScript through `jiti`, a transitive Nuxt dependency. No package was added.

**Wave 3 next** (ready now, sequential): 23-12 (entrypoint: welcome mail, page types, sendmail argument, new callback names) in the Drupal lane, then 23-11 (provisioning contract) and 23-30 (page-type suggestions, with Gemini mocked) on the onboarding branch. 23-10, 23-13, 23-16 and 23-28 wait on 23-01 or 23-06.

## 2026-11-08: 23-08 and 23-09 done

**23-08** (provisioning workflow, Coolify env): the contract tests pass, provision-workflow 184/0 and compose-env 83/0, both re-run by the pane.
- Organizer keys and the per-provision token are written once with is_shown_once and never read back.
- The shared callback secret is out of every container.
- Attempt 2 reuses its own half-made app, matched on description `ln-provision:{id}`. The workflow never deletes.
- Beyond the plan: a reused app keeps its DB and site secrets, so it is not locked out of its own MariaDB volume.
- Not live-verified:
  - Coolify hiding is_shown_once values on read.
  - `description` being accepted on create.
  - the `ai_provider_openrouter.settings` base_url name, which 23-16 confirms.
- Hand-offs: the entrypoint still reads PROVISION_CALLBACK_SECRET, so 23-12 switches it. 23-25 serves the manifest ack with the per-provision bearer and body `{provision_id}`.

**23-09** (page types and first group):
- New `drush localnodes:topic-types` creates the confirmed page types. It is idempotent and never echoes bad input.
- `localnodes:organizer-welcome` also makes one place-free first group, named after SITE_NAME, visible to signed-in members. The organizer is its manager.
- The events map is off and every location field is optional on 13.1, so nothing changed (A17 holds).
- Tests: Kernel 107 OK. Functional GroupFeatureDefaultsTest is OK (2 tests, 79 assertions), run by the pane in web mode on the lane.
- Hand-off to 23-12: call `localnodes:topic-types` after `en localnodes_platform` and before the organizer step; a non-zero exit is a failed step.

**Wording call made by the pane (reversible).** Plan 23-09 says the welcome mail's step 2 is "Open your community's first group"; 23-UI-SPEC locks "Open your group." for the mail, the guide and the success page. The pane kept the UI-SPEC wording, because Tom reviews that copy at TA-1. If Tom wants the longer form, it is one twig line plus one test assertion, and the same change in the UI-SPEC and 23-13.

## 2026-11-08: wave 1 report; 23-04 done; wave 2 starting

**Wave 1.** 23-02, 23-03 and 23-04 are complete and ticked. 23-01 is at its Task 3 checkpoint and waits on TA-1 (Tom's canvas review).

**23-04** (hub, commits 3afeaf0 and beb8ab5): `drush localnodes:organizer-welcome` sends the organizer welcome mail from inside Drupal, through the 22.1-07 template. It creates the organizer with the `sitemanager` role. The one-time sign-in button is built only in the email builder. It sets the same state keys the entrypoint used. OrganizerWelcomeTest is 11 tests, and the module suite is 77 tests, all passing.

**Sendmail error (folded todo).** The source is core `update` / `status_notify`, sent during `site:install`'s own cron run, before `localnodes_platform` exists, so no module hook can reach it. The fix is the `site:install` argument `install_configure_form.enable_update_status_emails=NULL` in `docker/entrypoint.sh`. 23-12 applies it, because 23-12 owns the entrypoint. It was proved on the lane: with the argument, 0 sendmail lines. WINDOWS.md row 40 tracks the hand-off.

**Notes for 23-12:**
- An existing account gets the mail but no role change.
- An empty `ORGANIZER_NAME` now exits 1; the old entrypoint defaulted to "Community".
- The account name is "‹name› Admin", so the greeting reads "Hi ‹name› Admin,".
- A reserved-domain organizer address exits 1 on every start.

**Wave 2 order** (sequential, ready now): 23-08, then 23-09 in the Drupal and workflow lane, then 23-07 and 23-24 on onboarding `lane/phase-23`. 23-05 and 23-06 wait on 23-01, which waits on TA-1. 23-06 also needs TA-4 (the OpenRouter key).

**Process note.** The lane clone has no `.claude/` directory, because it is gitignored. gsd-tools runs from fresh3-work's copy with the lane as its working directory. Executors read the workflow files from fresh3-work.

## 2026-11-08: 23-02 done; ruling R5 needed (unsubscribe link)

**State.** Hub main holds the 23-02 SUMMARY and its ROADMAP tick, the 22.1 resume note (22.1 `.continue-here.md`: plans 05, 06 and 09-12 are left for 22.1's owner), and TA-7 and TA-9 recorded as relayed. The onboarding branch `lane/phase-23` (local only, push URL `no_push`) sits on be22ff3:
- 64b27b0 and 254d760: 22.1-08, the Nuxt tokens.
- 3a8bc7b, 3ff9bd0, 60ccfe5, 297841e, 78f99f5, 319b016 and e0e5e8c: 23-02, the invite request, verify, cookie and gate list.

**Checks.** vitest passes 429 of 429 (re-run by the pane). The build with the postbuild claims check passes. The first 23-02 executor stopped on an auth error after Task 1; a continuation agent finished Tasks 2 and 3.

**For your information.** 22.1-08 moved the sign-up site's radius from 4px to 6px, to match Drupal's control radius.

**R5, unsubscribe link: needed before any invite mail reaches a real person.** The sign-in mail's `List-Unsubscribe` header and its body line use Resend's `{{{RESEND_UNSUBSCRIBE_URL}}}`. Resend's docs say that placeholder works only for Broadcasts and Automations, not for `POST /emails`, so readers would see the literal text.
- (a), recommended: a `/unsubscribe` route on the sign-up site with a signed token that removes the address from the early-access segment, built in 23-19 or a small new task. Add a 14th config key only if signing needs a new secret.
- (b): a `mailto:` unsubscribe address. Tom names the inbox, which could be the same as the Get help address.

Nothing sends today, because the invite list is empty. The issue is logged as WINDOWS.md #39.

**Defaults 23-02 chose.**
- `capacityMaxSites` defaults to 0, so no site is sold until a cap is set. Setting it is a 23-21 runbook step.
- The sign-in mail is plain text until 23-19 applies the template.
- `geminiModel` is empty in `nuxt.config.ts` and `gemini-2.5-flash` in `.env.example`.

**Requirements.** `requirements.mark-complete` failed under Node 24 in the lane, so ONB-01 and ONB-04 are left for the phase verifier.

**Next.** 23-04, the organizer welcome mail in Drupal, in lane fresh3-p23.
