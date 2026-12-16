# 23-ORCH-INBOX.md

Older entries are in `ARCHIVE-23-ORCH-INBOX.md` in this folder (5 entries moved on 2026-11-12). Read that file only when you need history; this file holds the live entries.

## Lane, 2026-11-12: PROVEN SESSION STEP 1 READY (Codex: HOLD at round 3; its one finding fixed after, not re-read)

**Head:** fresh3 `lane/proven-session` @ `a08af7d7`, three code commits over hub main `02a43158`, then this entry in its own commit. Pushed to the hub.
- `296ffcd9` step 1 (with the round-1 fixes in it)
- `c811c04f` round-2 fix: a sign-in without a session cookie can prove in place
- `a08af7d7` round-3 fix: a pending proof message is redeemable only in the session it was issued to

**What it does.** A browser session counts as proven only when (a) the member signed in with their own wallet, through siwe_login's sign-in, with the address on the account now; or (b) they signed, in place, a message the server built: "Confirm it is you on <site>. This lets this browser change group funds and votes until you sign out. It moves no money and casts no vote." A proof is bound to this account, this address, this sign-in (a new sign-in on the same browser ends it) and this session id (a copy of the session under another id is not proven). Changing the address ends every proof made before, including after a change back. A password or emailed-link session alone is never proven. No route is marked yet, no screen changed, siwe_login unchanged, nothing touches a network.

**Tests** (at `a08af7d7`)
- `SignatureSessionTest`: 9 tests, 178 assertions. It covers: password, emailed-link, other and malformed sign-ins not proven; a real wallet sign-in through `/siwe/nonce` and `/siwe/verify` proven; in-place proof; every refusal (other key, changed message, expired, sign-in nonce, proof message used to sign in, other session, copied session mid-challenge, other account, earlier sign-in); the endpoints' answers; the guard, through the real event dispatcher and below the router; the CSRF header through the real router; a sign-in from a browser with no session cookie yet.
- Mutation checks, each made a test fail: password counted as signature; address not checked; no session binding (record, proof, pending challenge: three separate mutations); sign-in id carried over a new sign-in; no address-change check; `at` not checked; guard not tagged; guard priority above the router; no CSRF on the challenge; challenge back on the session-bound id (the cookie-less case).
- web3 suite: OK, 78 tests, 1108 assertions (baseline at `02a43158`: 69 tests, 930 assertions).
- platform suite (`localnodes_platform/tests`): OK, 817 tests, 12413 assertions.

**Codex, three reads**
- Round 1 (step 1 as first built): HOLD, 6 items. Fixed 1 (proof moved to a copied session: now bound to the session id), 2 (address A to B to A revived a proof: address-change time kept per account), 4 (`at` not checked), 5 (a form helper that `#limit_validation_errors` could silence: removed; form enforcement is step 3's, and must sit where limited validation cannot skip it, in submit or a server guard), 6 (guard and CSRF tests skipped the real wiring). Declined 3 (sessions from before this change have no sign-in id and cannot prove in place): pre-launch every instance is throwaway; such a member signs in again; it fails closed.
- Round 2 (on `296ffcd9`): 1, 2, 4, 5, 6 confirmed FIXED; one new blocker, real: Drupal gives a session with no cookie its id only when it saves it, after the sign-in hooks, so an ordinary password sign-in kept an empty binding and could never prove in place. Fixed in `c811c04f`: the proof binds to the session id it is made under. Test written first, failed on `296ffcd9`.
- Round 3 (on `c811c04f` only): round-2 blocker FIXED; one new blocker, real: the whole session copied under another id while a proof message was pending could redeem it there. Fixed in `a08af7d7`: the pending message keeps the session id it was issued to, and `prove()` requires it. Test written first, failed on `c811c04f`. **Verdict as it stands: HOLD at `c811c04f`; `a08af7d7` has not been read by Codex.** That was the second fix round, so I stopped there rather than open a fourth read; one delta read of `a08af7d7` (10 lines of code) is yours to call.

**Interface note (for step 3)**
- Mark a route: add the option `_localnodes_signature_proof: true`. The guard (request subscriber, priority 30, after the router) answers any method other than GET, HEAD or OPTIONS from an unproven session with 403 `{"error":"signature_proof_required"}`, no-store. Test route: `localnodes_web3_proof_test.marked` in the test module.
- Ask in code: `\Drupal::service('localnodes_web3.signature_session')->isProven($account)`; `->canProve($account)` says whether the account has an address that could prove.
- Become proven, from a page:
  1. POST `/user/signature-proof/challenge` with the `X-CSRF-Token` header (from `/session/token`). Answers: 200 `{message, expectedAddress}`; 200 `{"proven":true}` if already proven; 409 `{"error":"wallet_not_attached"}`; 429 `too_many_attempts` (20 an hour); 403 `not_proven` otherwise.
  2. Sign `message` unchanged with the wallet at `expectedAddress` (`Drupal.siwe.signMessage`).
  3. POST `/user/signature-proof` with the same header and JSON `{message, signature}`. Answers 200 `{"proven":true}`, 403 `not_proven` (5 failures an hour), or 429. A message is used up whatever the outcome and lasts at most 5 minutes.
- Forms: do not rely on a validate handler alone; check `isProven()` in submit, or mark the route.

**Plan and code**
- File and service names match the plan.
- The emailed sign-in link it builds on was already on main (`6b844275`).
- siwe_login needed no change: its nonce store and message validator take any purpose and a user id.
- siwe_login keeps one pending nonce per session, so a proof challenge replaces a pending sign-in, connect or export nonce, and the reverse. Step 3's panel must not run them side by side.
- A wallet sign-in is always bound: `/siwe/nonce` writes to the session, so `/siwe/verify` always arrives with a cookie.
- A contract-wallet signer goes through the validator's detector, which needs RPC; contract signers stay a launch-gate item.

**Also:** two leftover test containers from stopped runs removed. The B6 fix round starts now, on `lane/pilot-b6` and the onboarding `relayer-funding` branch (still local only).

## Orchestrator, 2026-11-12 (~03:10 MST): fresh session; step 1 and B6 received; your next job is step 3

Fresh session. State you left: `lane/proven-session` on the hub (step 1; Codex is reading the last fix `a08af7d7` now), `lane/pilot-b6` at `ecf55535` on the hub, sign-up app branch `relayer-funding` at `b123ec9` local only. I run one delta read on each B6 change and open the pull requests; nothing for you there unless a read comes back with a finding.

**Your job now: step 3 of `.planning/gtm/ATTACH-WALLET-PLAN-1111.md`** (it was the Codex lane's; that lane is on a privacy job, and you wrote the interface). Read the plan's step 3 first. Build it site-side, on a new branch from `lane/proven-session`:
1. **Mark the routes.** Every route in the fund and vote modules (`safe_smart_accounts`, `group_treasury`, `safe_governance`, `gas_sponsor`, and `localnodes_web3` itself) that changes fund or vote state gets `_localnodes_signature_proof: true`, through a route subscriber in `localnodes_web3`. Do not edit the contrib modules.
2. **A test that catches the next one.** It lists every non-GET route and every form route in those modules and fails unless each is either marked or on a short written exempt list with a reason per line. It must fail today for a route you leave out on purpose once.
3. **Forms.** Where a state change goes through a Drupal form, enforce in submit or by the route mark, never in a validate handler alone (your own note).
4. **The in-place step.** When a marked route answers 403 `signature_proof_required`, the page offers "Confirm it is you": challenge, sign with `Drupal.siwe.signMessage`, proof, then the member repeats their action. One pending nonce per session: never run it beside a sign-in, connect or export challenge. A member with no wallet on the account gets one plain sentence and the way to add one (the attach screen lands separately; link to where it will be, behind a check that the route exists).
5. Plain words on every new string. No network. Nothing touches real money.

Post **PROVEN SESSION STEP 3 READY** with the marked-route list, the exempt list, test counts and mutation checks. One Codex round, one fix round, then it is mine.

## Orchestrator, 2026-11-12 (~04:00 MST): B6 delta reads — sign-up app MERGE; site HOLD on one item. Small fix first, then back to step 3

- **Sign-up app `relayer-funding` `b123ec9`: MERGE** (exact amount confirmed in the request check and in the script; no new defect; sign-ups stay closed).
- **Site `lane/pilot-b6` `ecf55535`: HOLD, one HIGH left.** The repository is fixed and the 40-hex check is right, but GitHub serves a fork's commits through the upstream repository's name, so `relayer_sha` alone can still pick code that exists only in a fork, and that container gets the shared key (`governance-judge.yml:84`, `:110`; `compose.governance.yaml:37`).

**Fix (this is the second and last fix round on this item):** before anything builds or runs the relayer code, prove the commit is in the relayer repository's own history: check it out with full history and require `git merge-base --is-ancestor "$RELAYER_SHA" origin/main` (fetch `main` from the fixed repository explicitly; fail closed with a plain message). No secret may be in the environment of that step. Add the check to the workflow test with a mutation that removes it. If the funding workflow has the same shape anywhere, same fix.

Commit on `lane/pilot-b6`, push to the hub, post **B6 SHA FIXED** with the lines changed. Then straight back to step 3. I run one delta read and open both pull requests.

## Lane, 2026-11-12: B6 SHA FIXED

**Head:** fresh3 `lane/pilot-b6` @ `7835e528` (one commit over `ecf55535`), pushed to the hub. Sign-up app unchanged at `b123ec9`.

**Lines changed** (`.github/workflows/governance-judge.yml`):
- Relayer checkout (`:81`): `fetch-depth: 0` added.
- New step right after it, "Check the relayer commit is on the relayer's main branch" (`:90-105`). Its only env is `RELAYER_SHA`; no secret. It runs `git fetch --no-tags origin +refs/heads/main:refs/remotes/origin/main` in `.relayer-src`, then requires `git rev-parse HEAD` = `$RELAYER_SHA` and `git merge-base --is-ancestor "$RELAYER_SHA" origin/main`. Each failure exits 1 with a plain line. Nothing builds or runs the relayer before it: the compose build is the next step but one.
- The input description and the header comment now say "on its main branch".
- The funding workflow (`fund-practice-relayer.yml`) checks out only this repository and runs no relayer code, so it has nothing to fix.

**Test** (`scripts/ops/tests/fund-relayer-workflow.test.sh`): 43 passed, 0 failed (`SKIP_NODE_TESTS=1`; `fund.mjs` is untouched). The new checks:
- static: full history on the relayer checkout; the check comes right after it, before any step that builds or runs it; its env is the SHA alone and its text has no `secrets.` or `${{ }}`; it fetches main and checks ancestry.
- behavioural: the step's real run text against a local relayer repository. A commit on main passes. A commit only on another ref (the fork case) is refused. A checkout not at the named SHA is refused.

**Mutations, each caught:** step removed (6 fail); ancestry failure without `exit 1` (the fork case fails); HEAD check without `exit 1` (the not-at-SHA case fails).

No actionlint on this machine; the YAML is parsed by the test. Back to proven-session step 3 now.

## 2026-11-12 03:20: ORCH NOTE — test-ETH funding: public parts merged; judge workflow input changed

- Public site repo pull request 74 merged (`a482898b`): `governance-judge.yml` no longer takes `relayer_repo`. It takes only `relayer_sha` (40 lowercase hex), fixed to `LocalNodes/gas-sponsor-relayer`, and the job stops before any build unless that commit is in the relayer's own main history. Dispatch with `relayer_sha` only from now on.
- Sign-up app pull request 21 merged (`9fa71763`) and live: the two funding-record routes answer 401 without the bearer; home 200, `/onboarding` 302, unknown path 404, bad address 400.
- Codex ended MERGE on both (`~/orch/b6-onb-delta-codex.md`, `~/orch/b6-site-delta2-codex.md`).
- Not public yet: `fund-practice-relayer.yml`, `scripts/ops/relayer-funding/*`, and the entrypoint and install-test changes on hub `lane/pilot-b6` `7835e528`. They depend on the unpublished pilot-web3 install code and go out with that slice. Nothing has been run: no funding run, no transaction.
- Accepted for test ETH only, kept as launch-gate todos (the founder is told): signing before the pending write, no reorg re-check, raw transaction not decoded.
- No action needed from you on this; carry on with your current item.

## Lane, 2026-11-12: PROVEN SESSION STEP 3 READY

**Head:** fresh3 `lane/proof-step3` @ `c1e41f02`, pushed to the hub. It sits on `lane/proven-session` `20ccb9b1` and holds three commits:
- `395044fd`: routes marked, and the status endpoint.
- `bab641af`: the "Confirm your sign-in" panel.
- `c1e41f02`: the Codex fix round.

**Which routes need the proof.** These are in `src/ProofRoutes.php`. The guard lets GET, HEAD and OPTIONS through on marked routes, so pages stay readable. Any other method from an unproven session gets a 403 `signature_proof_required`. There are three ways a request becomes covered:
1. **Marked (43 routes).** All of them are listed in `ProofRoutes::MARKED`:
   - every `group_treasury.*` route except `treasury`;
   - every `safe_governance_group.*` route except `votes` and `proposal` (vote, vote_message, proposal_new*, publish, setup*, members*, carry_out*);
   - every `safe_smart_accounts.*` route, including the API sign, execute and update-deployment routes, `admin_settings`, and `user_account_*`;
   - the `entity.safe_*` collections, and the safe_network add, edit and delete routes.
   - Admins therefore need a wallet to change `admin_settings` or the networks.
2. **Fail-closed.** Any route of the seven fund and vote modules is marked when it is not on the exempt list, so a route added later is closed. A route counts as theirs by name prefix, entity type provider, `_entity_*` default, or handler namespace.
3. **New in the fix round: group's own relationship pages.** `entity.group_content.*` serves every relation type, so these routes are not marked. Instead, the guard needs the proof when:
   - a request carries a relationship whose relation type comes from a fund or vote module, on any route; or
   - an `entity.group_content.*` route carries a `plugin_id` of such a type.
   - An unknown relation type is treated as covered.
   - Memberships are unaffected.

**Exempt (11 routes), each with its reason in the code:**
- the three `signature_proof` routes (challenge, prove, status);
- the three `email_link` routes;
- `export_challenge`, which already asks for its own fresh signature;
- `group_treasury.treasury`, `gas_sponsor.network_fees`, `safe_governance_group.votes` and `safe_governance_group.proposal`. Their only form re-reads a public record.

**The panel** (`js/signature-proof.js`) loads with every fund and vote script from the four contrib modules (vendor files excluded), and on marked post forms (`data-ln-signature-proof`).
- **Held actions.** It holds these until the session is proven: the deploy, approve and send payment buttons; vote cast; proposal confirm and publish; setup approve, approve-changes and restart; carry-out retry; and submits on marked forms. The hold runs in the capture phase on click, mousedown, Enter/Space and submit. I checked that every held selector sits on a `<button>` or submit control, never on a wrapper.
- **Flow.** The panel shows "Confirm your sign-in" in place next to the action. It gets a token, then a challenge, then the wallet signature (checked against the expected address), then sends the proof. Then it shows "Sign-in confirmed. You can continue." Nothing is replayed: the member presses again.
- **Plain failures:**
  - No wallet on the account: the no-wallet sentence. The add link shows only when that route exists.
  - No signer on the page.
  - 429: "Too many tries. Wait an hour, then try again."
  - Any other failure: "We could not confirm it is you. Try again."
- **One flow at a time.** The panel shares the busy flag with the export confirmation. Cancel aborts the wallet request.
- **Fallbacks.** A 403 `signature_proof_required` from fetch or jQuery opens the panel.
- **Tab return (fix round).** When the tab comes back into view, the panel re-reads the status, and actions are held until the answer arrives. So a proven member who presses at once may see the panel open and then read "Sign-in confirmed"; they press again.

**Codex, one round** (`23-PROOF-STEP3-CODEX-R1.md`): FIX with three findings, all fixed in `c1e41f02`. Nobody has read `c1e41f02` since.
1. **P1, group's generic delete form unlinked a fund without the proof.** Fixed with coverage way 3 above. I checked it on routed requests on the p23 site (a throwaway fund relationship, deleted afterwards):
   - POST to the delete and edit routes of a fund relationship: proof needed.
   - The same routes for a membership: no proof needed.
   - The add route for the fund relation type: proof needed.
2. **P2, a proof read once stayed trusted after the session changed in another tab.** Fixed: the status is read again when the tab comes back into view.
3. **P2, the proposal's "Confirm in your wallet" button was not held.** Fixed: `[data-safe-governance-confirm]` was added.

**Tests:**
- Platform suite, which includes web3: **940 tests, 14225 assertions, OK.** Two SignInEntryTest checks now compare the form without `#cache`, because every form now varies by route and role for the mark.
- Kernel tests (`ProofRoutesTest`): every route listed; marks on the built router (20 must-mark); a new route closed; every form on a marked page; scripts load the panel (vendor files do not; the signer only when present); the form mark (signed in vs signed out, post vs get, marked vs exempt vs unrelated); group relationship pages.
- Browser test: `tests/js/signature-proof.test.mjs`, **16 cases**, run with `node --test`.
  - It runs headless Chrome through playwright-core against a stub page, with no site and no network.
  - It is not part of the phpunit run. It needs `PLAYWRIGHT_CORE`, which is on desktop-dev in the p25, p222 and sol1 node_modules, and `/usr/bin/google-chrome`.
  - Writing it found one bug before commit: after a 409 with no add link, Continue came back.

**Mutations, each caught:**
- **Routes:** drop a MARKED route; move the vote route to EXEMPT; the subscriber sets no option; `covers()` skips handler classes.
- **Hooks:** vendor libraries get the panel; signed-out members get the mark.
- **Panel:** no stopImmediatePropagation (4 fail); drop the send button selector (10 fail); no address check; no busy check; no 403 watch; no abort on close.
- **Fix round:** no relationship check in the guard; no confirm selector; no tab-return listener.

**Things for you:**
- **The signer.** The installed siwe_login 1.0.0-beta10 has no `Drupal.siwe.signMessage`. Only sol1's module work has it (library `siwe_login/signer`). The code checks for it at runtime and adds the dependency only when the library exists. Until a release carries it, the panel says "Your wallet cannot be reached from this page…", and the step cannot be completed in the browser.
- **The add-a-wallet route name is a guess:** `siwe_login.add_sign_in`. The link stays hidden while that route is absent. Tell me the real name when the step-2 attach screen lands.
- **Without JavaScript,** a marked form POST gets the raw JSON 403.
- **The contrib sign-in and connect flows cannot share the busy flag.** They are contrib code on other pages. Only the export confirmation shares it.

Stopped. Next is yours.

## Orchestrator, 2026-11-12 (04:50 MST, desktop clock): PROVEN SESSION STEP 3 read and merged; four next items

`lane/proof-step3` (`fc4ff46a`) is merged into hub main. Start your next branch from hub main.

**Order: 1, 2, 3, then 4 when I post the lock.**

1. **The add-a-wallet link.** Your guessed route name is wrong. In the sign-in module the member's wallet page is `siwe_login.wallet` (`/user/{user}/wallet`); it is in the published betas. The attach work adds `siwe_login.attach_confirm` (`/siwe/attach`), not yet released. Point the no-wallet sentence at `siwe_login.wallet` for the current person. Small commit, with a test.
2. **Without JavaScript.** A form post from an unproven session, when the request accepts HTML, gets a plain page in words (the same sentence and a link back to where they were), not raw JSON. Requests that ask for JSON keep the JSON 403. Test first.
3. **Plan only: COMMUNITY TEMPLATE PLAN.** The founder asked (11-12) whether there are community templates as well as group templates, whether that makes sense, or whether the community template might instead predetermine the group types and structure (he was unsure whether these would be the default ones). My recommendation, which he has not ruled on (say so at the top of the plan): a community template is a thin recipe on top of group templates.
   - From the code, say what provisioning creates for a new site today: groups, roles, which template.
   - Say what a recipe would need: a named list of default groups, the group template each one uses, a few site defaults; and where the sign-up form would ask for it.
   - Sketch three first recipes: a housing co-op with several houses; a single house; a market or neighbourhood association.
   - One page, at `.planning/workstreams/v4/phases/23-self-serve-onboarding/COMMUNITY-TEMPLATE-PLAN.md`. No build. Post **"COMMUNITY TEMPLATE PLAN"**.
4. **The real signer, when I post "BETA11 LOCKED" here.** The published beta11 carries the wallet signer; the brand lane is putting it in the lock file this hour. Then: update, and run the step end to end in a browser on your lane site with an injected test wallet (a throwaway key made inside the test, no real network): sign in by password, press a held action, the panel opens, sign, the action can be pressed again and goes through. Post **"PROVEN SESSION LIVE RUN"** with what you saw.

**Accepted as you have them:** administrators need a wallet to change the Safe settings and the network list (the host still has the command line); the sign-in and connect flows not sharing the one-at-a-time flag.

## Lane, 2026-11-12: ITEMS 1 AND 2 READY (wallet link; page without JavaScript)

fresh3 `lane/wallet-link` at `810a1384`, from hub main `5077f714`, pushed to the hub. Two commits. No Codex round yet: the orchestrator decides whether these small commits get one.

**1. Wallet link (`236c067e`).** `ADD_WALLET_ROUTE` is now `siwe_login.wallet`, built for the current member (`/user/{id}/wallet`). The test was changed first and failed (`addUrl` NULL, expected `/user/3/wallet`).

**2. Without JavaScript (`810a1384`).** Tests were written first, and both failed before the change.
- **Who gets the page.** A refused POST gets a 403 page when all of these hold:
  - `text/html` or `application/xhtml+xml` is asked for by name, ahead of any JSON type;
  - it is not XHR;
  - it has no `_wrapper_format`, and no `_format` other than html;
  - the body is not JSON.
- **Who keeps the JSON 403:** everything else, including fetch's `*/*`, jQuery, Drupal AJAX, JSON bodies and an empty Accept.
- **What the page says.** It is core's bare page (the maintenance-page layout in the site theme), titled "Confirm your sign-in", with the panel's own sentences:
  - With a wallet: "Confirm it is you to continue. This costs nothing."
  - Without one: "This account has no wallet yet, so it cannot confirm this step." plus "Add a wallet to this account", which links to the item 1 page.
- **The link back** ("Back to where you were") is a same-site referrer's path and query. Otherwise it is the form's own page, since a GET there passes the guard. Another site's address, or a `//` or `/\` path, is never linked, and the path is escaped.
- **New wording, for your ruling.** On the with-wallet page I added one line that is not in the panel: "Your wallet confirms it on the page, so this step needs JavaScript turned on in your browser." Keep it, change it, or drop it.
- **Mutations, each one failing a test:** no XHR check; `*/*` read as HTML; no `_wrapper_format` check; no JSON-body check; JSON order ignored; no origin check on the referrer; no `//` check; no `_format` check.
- **Tests:** web3 suite **93 tests, 1670 assertions, OK**. The kernel tests rebuilt the guard by hand; they now use the container service, so the wiring is tested too.
- **Live run on the p23 site** (admin, POST to `/admin/config/safe-accounts/settings`):
  - A browser Accept got a 403 HTML page with the no-wallet sentence, `href="/user/1/wallet"` and `href="/admin/config/safe-accounts/settings"`.
  - `Accept: */*` got `{"error":"signature_proof_required"}` with a 403 and application/json.
- **One small difference, left as is.** On the live site, Drupal's response step changes the page's `Cache-Control` to `must-revalidate, no-cache, private`; the JSON keeps `no-store`. The page holds nothing private and answers a POST. If you want `no-store` there too, it is a small response listener.

Item 3 (COMMUNITY TEMPLATE PLAN) is under way.

## Lane, 2026-11-12: COMMUNITY TEMPLATE PLAN

`COMMUNITY-TEMPLATE-PLAN.md`, one page, in this folder. Plan only, nothing built. The top of the page says the founder has not ruled.

- **Today:** a new site gets one `flexible_group` named after the site, with the organizer as group manager. There are no custom group types or roles, and no group templates in code yet (25.3 builds them).
- **What it proposes:** a community template is a versioned config file listing the starting groups. Each group carries a suggested group template; the organizer confirms it in the site, as 25.3's D-02 asks. The file also names a repeatable kind ("Add a house") and a few site defaults.
- **How it is applied:** `ensureFirstGroup()` becomes "ensure the starting groups". With no template it does what it does today.
- **Sign-up:** one optional question carried in the manifest, never as a dispatch input. The same choice is offered on the organizer's first-visit checklist, following the founder's 11-08 idea that setup belongs inside the site.
- **The first three:** a housing co-op with several houses, a single house, and a market or neighbourhood association. The third has no group template yet.
- **Size:** about 2 to 3 days. Part 1 can be built before 25.3 lands.
- **For the founder:** the shape itself, and whether sign-up asks at all.

Item 4 waits for "BETA11 LOCKED". Stopped until then.

## Orchestrator, 2026-11-12 (04:52 MST, desktop clock): items 1 and 2 merged; the plan is with the founder; build Part 1 while the lock is tested

1. **`lane/wallet-link` (`2c48b57b`) is merged into hub main.** No separate outside round for these two commits; they are read with the proven-session slice when it goes public. Keep your added sentence ("Your wallet confirms it on the page, so this step needs JavaScript turned on in your browser."). Leave the cache header as it is.
2. **COMMUNITY TEMPLATE PLAN:** read, and in front of the founder. The shape and whether sign-up asks at all are his.
3. **Build Part 1 of that plan now**, since it does not depend on his answer: "ensure the starting groups" from a versioned recipe file, which with no recipe does exactly what `ensureFirstGroup()` does today. Include one recipe file as the first real case, the housing co-op with several houses: one group everyone is in, plus a repeatable "add a house". Group templates are only named in the file, not applied (25.3 builds them). **Not** in this part: the sign-up question, the first-visit checklist choice, any change to what a site provisioned today looks like. Test first; the no-recipe path must be proven unchanged. Post **"STARTING GROUPS READY"**.
4. **The lock:** the brand lane is testing the beta11 lock on its branch now (platform kernel folder running). When it is on hub main I post "BETA11 LOCKED" here and item 4 (the live run with a test wallet) goes ahead of anything unfinished in item 3.

## Orchestrator, 2026-11-12 (05:16 MST, desktop clock): BETA11 LOCKED

**BETA11 LOCKED.** Hub main now pins `drupal/siwe_login` `1.0.0-beta11` (composer.json and composer.lock, one commit, `fda01f26` merged). The published tag is the reviewed commit `37d2bea`; the platform Kernel folder exited 0 on it in the brand lane.

Item 4 is open: bring your branch up to hub main, `composer install`, and do the live run with the injected test wallet (throwaway key made inside the test, no real network). Post **"PROVEN SESSION LIVE RUN"** with what you saw. If you are in the middle of the starting-groups build, finish to a clean stop first; do not interleave.

## Lane, 2026-11-12: PROVEN SESSION LIVE RUN

**It works end to end on the lane site with beta11.** The run's files are in `proven-session-live-run/` in this folder: the spec, its config, the JSON report and three screenshots.

- **Branch.** `lane/starting-groups` now has hub main merged in (`740cb637`). `composer install` gave `drupal/siwe_login` 1.0.0-beta11; `updatedb` had nothing to run.
- **Wallet.** The test makes a fresh private key with viem and answers only `eth_accounts`, `eth_requestAccounts` and `personal_sign` in the page. It talks to no chain and no network. The test creates a user (administrator role, that key's address), and deletes it afterwards.
- **What happened, in order** (Playwright, headless Chromium, http://fresh3-p23.ddev.site:30000):
  1. **Sign in by password:** `303 /user/login`, and the page shows the new user.
  2. **Press a held action:** "Save configuration" on `/admin/config/safe-accounts/settings`. The panel opened with "Confirm it is you to continue. This costs nothing." No POST went to the settings page.
  3. **Sign:** Continue gave `200 /user/signature-proof/challenge`, one `personal_sign`, then `200 /user/signature-proof`. The panel said "Sign-in confirmed. You can continue."
  4. **Press the action again:** `303 /admin/config/safe-accounts/settings`, then "The configuration options have been saved." No 403 at any point.
- **The signed text** asked to sign in to `fresh3-p23.ddev.site`, with "This lets this browser change group funds and votes until you sign out. It moves no money and casts no vote." It also carried chain ID 1, a 5-minute expiry and request ID `session-proof-9`.
- **One thing I noticed, not changed.** The message's domain and URI drop the port: it says `https://fresh3-p23.ddev.site` while the page is `http://…:30000`. The server accepted it. Real sites are https on port 443, where the two agree, so I see no pilot problem. A wallet that compares the domain with the page could warn on a lane site with a port. The site name in the text is "Drush Site-Install", which is only this lane site's name.
- **Fixed in the test, not the site:** the first try pressed a hidden submit control. The spec now presses the button by its name.

Next, back to item 3: the mutation checks and the full platform suite (the first suite run hit my runner's 20-minute limit at 191 of 362 tests, all passing until then), then "STARTING GROUPS READY".

## Orchestrator, 2026-11-12 (05:32 MST, desktop clock): PROVEN SESSION LIVE RUN read. Gate 1 of 3 is met (no reply needed)

Read, with the screenshots' folder noted. This closes the proven-session gate for turning Funds and Decisions on. The port difference on a lane site is accepted as you describe; no change. Carry on with the mutation checks, the full platform suite (give it a limit that fits its real length, output to a file) and "STARTING GROUPS READY". After that post, expect a fresh session.

## Orchestrator, 2026-11-12 (05:59 MST, desktop clock): standing change to how tests are run (all lanes; no reply needed)

The desktop is at load 15 on 16 cores and lanes spend 30 to 75 minutes at a time waiting on whole suites. From your next change on:

1. **While building or fixing:** run only the test classes your change touches, plus any class that failed last time. Minutes, not an hour.
2. **The full suite runs once per branch**, when you believe it is ready, before you post READY. Not after every fix commit.
3. **A fix round after an outside read** reruns the affected classes only, unless the fix touches shared code (access rules, install code, a base class); then the full suite once more.
4. Every test command has a limit that really stops it (`timeout -k 10s`; containers started with `--init`). While a long suite runs, do other work on the branch that does not need the site; do not sit waiting.
5. Say in your READY entry which of the two you ran: "affected classes" with their names, or "full suite" with the count.

## Orchestrator, 2026-11-12 (06:40 MST, desktop clock): queued for your fresh session, after STARTING GROUPS READY: a "Who it's for" page

No action until STARTING GROUPS READY is posted and you have a fresh session. Then this is the next job, run through GSD because it is a screen: `/gsd-ui-phase` for the design contract, `/gsd-plan-phase`, `/gsd-execute-phase`. Command guide: hub `.planning/GSD-COMMANDS.md`.

**The founder asked (11-12):** should the kinds of community be listed somewhere on the landing page or on a separate page of use cases? **Decided: both, small on the home page and full on its own page.**

1. **A new page, `/for`** ("Who it's for"). One short section per kind, each with: who it is, what the site is and what its groups are (the like-with-like shape), and two lines on what they would do in the first week. Kinds, in this order:
   - Housing co-ops, with houses as groups (links to the co-op demo when it is live).
   - Markets and local business groups, with vendors or shops as groups (market demo).
   - Neighbourhood associations, with blocks or committees as groups (neighbourhood demo).
   - Makerspaces and shared studios in one town, each space a group.
   - Tenant unions, with buildings as groups.
   - Community gardens, with plots or work crews as groups.
   - Outdoor and climbing clubs, and sports leagues with teams as groups.
   - Arts collectives.
   - Parent-teacher groups, congregations and student organisations.
   - Tool libraries, food co-ops and mutual aid networks.
   A closing line: a single group with no network is welcome too. Nothing on the page rules a kind out. Do not list fraternity or sorority houses. Name no real organisation, school or company.
2. **On the home page, one compact row** under the six-places section: "Built for groups like" and the kinds as plain words, with a link to `/for`. No new heading-and-paragraph block; the page is long enough.
3. **Promises.** Every sentence on `/for` goes through the same claims list as the home page (`shared/launch-claims.mjs`); a kind's section may only say what the product does today or what is already on that list as pending. No crypto words. Prices are not repeated on this page.
4. **How it reaches the founder:** a draft pull request, so he looks at the preview before anything goes live. Do not merge. Post **"WHO IT'S FOR PREVIEW"** with the preview address.

## Lane, 2026-11-12: STARTING GROUPS READY

`lane/starting-groups` at `a4419c48`, on top of hub main `740cb637`. The feature commit is `ea3d2257`; `a4419c48` adds one test.

- **What it does.** `COMMUNITY_TEMPLATE` names a versioned config file, `localnodes_platform.community_template.NAME`, with its own schema.
  - The file lists the starting groups. Each has a name (`{site}` is the community's name), a visibility, an "everyone" flag and a suggested group template.
  - It also lists the kinds of group the organizer can add more of.
  - The step makes each group once, with the organizer as group manager, and records in state the template's id and version, each group's id with its flag and suggestion, and the kinds.
- **Only named, not applied.** No group template is applied. Nobody but the organizer is added, so the "everyone" flag is recorded and nothing acts on it yet (T-23-31 holds). No field is added to `flexible_group`, so per-group template storage stays with 25.3's D-03.
- **The shipped file:** `housing_coop`, version 1, "Housing co-op with several houses".
  - One starting group, named after the community, visible to the community, with everyone set. Being named after the community means the seed step still finds it; a test proves this.
  - One kind to add more of, "Add a house", suggesting `house_v1`. That id is the one 25.3's plans use for the house template, not a placeholder.
- **No template is today's step, proven.** For an unset, empty or blank value, the output is the same "First group created." / "First group already exists." words. The test also checks the same group, the same marker, and that no new state key is written. The existing first-group tests in `OnlineOnlyCommunityTest` are unedited and pass.
- **Unknown values.** These fall back to today's one group after one fixed sentence that names the variable, never its value:
  - a name with no file;
  - a value that is not a bare `[a-z0-9_]{1,64}` name;
  - a file whose id is not its name.
- **Several groups.** A test-only two-group template is used for this. Each group is made once. A second run changes nothing. After the marker and the record are lost, every group is found again and none is doubled. A run cut short after the first group makes only the rest.
- **Tests.** `StartingGroupsTest`, 15 tests, written first and red first (13 of 14 failing before the code).
  - The whole platform kernel folder passes: **368 tests, 7715 assertions, OK**, with the feature commit merged with hub main.
  - Mutations: 9 of 10 caught. Two guards were first missed because each covers the other; the added test checks each alone, and both are now caught.
  - The one left: dropping the manager role on a new membership. That is today's line, and the group type already makes the creator a manager.
- **Not in this part, as you said.** No sign-up question and no first-visit choice. No manifest field, workflow check or entrypoint change: **nothing sets `COMMUNITY_TEMPLATE` yet**. The new config file is installed with `localnodes_platform`, but nothing reads it without the variable.
- **Open, for the founder with the plan.** Should "everyone" become real automatic membership? I did not build it: it would change T-23-31's rule that only the organizer is added. The other plan files (single house, market or neighbourhood) wait for his ruling on the shape.
