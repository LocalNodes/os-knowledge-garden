# 19 — Browser verification of the hardened siwe_login

Run: 2026-11-04, local DDEV site https://fresh3.ddev.site, siwe_login clone at `d1b06d7`.
Browser: agent-browser 0.38.1, `navigator.userAgent` = `Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/154.0.0.0 Safari/537.36`. ethers 6.16.0 loaded from the module's pinned CDN URL.

## Verdict

Every fix exercised here held in a real browser (see "Fix coverage" for what was and wasn't exercised). New-wallet login, returning-wallet login and email-verified onboarding all worked end to end, including the email-then-username path. Each attack was refused and left the browser logged out: replaying a captured login, a bare address, a garbage signature, a wrong domain, URI or chain, an expired or reused nonce, a contract wallet, a verification link opened in another browser, and jumping straight to the username form. The database showed one account per wallet. There were two things to fix before release and one setup note. (1) **The login button shows the user nothing when sign-in is refused.** The server returns a clear message for a contract wallet (HTTP 403, "Smart-contract wallets (like Safe) aren't supported…"), but `js/siwe-login.js` ignores any response without `success`. The user sees no message, no console error and no change on the page. Scenario 5's "clear refusal message shown to the user" therefore fails in the UI. (2) **The verification email shows raw tokens.** The subject reads "Verify your email address for [site:name]" and the body has `[user:display-name]` and `[site:name]`, unreplaced. (3) Setup note, not a module bug: on this dev site the SIWE block is disabled and sits in the `hidden` region, so `/user/login` has no SIWE button. I placed it in `content` for the test and put it back afterwards.

## Results

| # | Scenario | Expected | Observed | Result |
|---|---|---|---|---|
| 1 | New-wallet login | Nonce, sign, verify, then logged in as a new user with the wallet bound | `/siwe/nonce` 200, `/siwe/verify` 200 `{success, uid 2}`. Browser logged in at `/user/2/safe-accounts/create`. In the DB, uid 2 is bound to `0xc538…5cb6`. Email verification and ENS/username were off, so there was no onboarding form | PASS |
| 2 | Replay refused | The exact captured message and signature are refused in the same session and in a fresh one | Same session (still logged in): 400. New cookie-less session, twice: 400, 400. New session holding its own pending nonce for the same address: 400. Server log: "Invalid or expired nonce". Browser stayed anonymous | PASS |
| 3 | Returning wallet | Same user, no duplicate | Login with the same key gave uid 2 again. The DB has exactly 1 row with that address | PASS |
| 4a | Bare address / garbage signature | Refused | `{address}` only: 400 (invalid request data). Address as the message: 400 (malformed header). Valid message with signature `0xdeadbeef`: 400. With 65 bytes of junk: 400. Form-encoded valid login: 415 | PASS |
| 4b | Wrong domain / URI | Refused | `evil.example` domain: 400 (log: Invalid domain). `https://evil.example` URI: 400 (log: Invalid URI) | PASS |
| 4c | Wrong chain ID | Refused | Chain 137: 400 (log: Invalid chain ID) | PASS |
| 4d | Expired / reused nonce | Refused | A nonce burned by a failed attempt, then retried with a correct signature: 400. A message whose expiration is already past: 400 ("Message has expired"). A made-up nonce: 400. `nonce_ttl`=3, waited 6 s, then a valid signature: 400 ("Invalid or expired nonce"). A successful login re-posted at once: 400 | PASS |
| 4+ | Positive control (same helper, valid input) | Logs in | 200, new uid 3, browser on `/user/3/stream`. So the refusals above are real, not a broken helper | PASS |
| 5 | Contract wallet fails closed | Clear refusal shown to the user, no login | Server side: stub returns code → **403** with the "Smart-contract wallets … aren't supported" text. Stub returns a JSON-RPC error → **401** "Signature verification failed. If you're using a smart-contract wallet…". Stub returns `0x` → 400 generic. No login in any case, and no account row for the address. **UI: no message at all** (screenshot), no console output | **PARTIAL: security PASS, user-facing message FAIL** |
| 6a | Email-verification onboarding | Email form → mail → link in the same browser → logged in | Redirected to `/siwe/email-verification`. Submitted the email, then "Check your inbox and open the link in this same browser". Mailpit received the mail. Opening the link in the same browser logged in as uid 4 (`siwe-s6-new@example.com`, wallet bound) | PASS |
| 6b | Link bound to the browser session | The link refuses in another browser | A second agent-browser session got "The verification link is invalid or has expired." and stayed anonymous. That attempt did not burn the link: the original browser then completed. Re-opening the link after logout was refused | PASS |
| 6c | Email already in use: link-existing-account | The mail goes to the existing account; the link works only in the starting browser; it links the wallet and logs in | Fresh wallet plus the email of password user uid 5: the same neutral "check your inbox" text, and a mail to that account. Other browser: "Open this link in the same browser where you started signing in.", with no wallet bound (DB count 0). Same browser: "Your wallet is now linked to your account. You have been logged in." uid 5 now holds `0xf56f…565e` | PASS |
| 6d | Email of an account that already has a wallet | No link offered, same neutral message (no enumeration) | The same "check your inbox" text, **no mail sent** (Mailpit total unchanged), log: "Account link not offered for uid 4" | PASS |
| 6e | Skipping to the username stage before inbox proof | Refused | GET `/siwe/create-username`: "No pending SIWE authentication found.", no username field, still anonymous | PASS |
| 6g | Email then username stage (19-13 positive path; `require_ens_or_username` and `require_email_verification` both on) | The inbox link moves to the username stage; choosing a name logs in | Fresh wallet: email form, then mail, then link. Landed on `/siwe/create-username` with "Email verified successfully. Please create a username…", still anonymous, username field present. Submitted `siwe_s6_chosen`: logged in at `/user/6/…`. DB: uid 6 `siwe_s6_chosen`, `siwe-s6-username@example.com`, wallet `0xfeff…7d02`, 1 row for that address | PASS |
| 6f | Verification mail content | Readable mail | Subject and body contain the raw tokens `[site:name]` and `[user:display-name]` | **FAIL (cosmetic)** |
| 7 | Console / PHP errors | No unexpected siwe errors | No page errors in any scenario. The console showed only `[Safe SDK] Manager initialized` logs. Every siwe_login watchdog Error matches a refusal I triggered on purpose (each logged twice: "Invalid SIWE message: …" and "SIWE verification failed: …"). There was 1 expected Warning ("Contract-wallet check failed at 127.0.0.1: JSON-RPC error", stub in error mode). Other site errors are unrelated (`file_mdm` missing default profile picture, missing `libraries/diff/dist/diff.min.js`) | PASS |

## Defects

1. **Refusals are silent in the UI** (`repos/siwe_login/js/siwe-login.js`). The click handler only acts on `result.success`. A 400, 401 or 403 JSON body, including the contract-wallet text written for users, is dropped. It doesn't even reach `console.error`, because nothing throws. Evidence: `browser-verify/s5-contract-wallet-ui-after-click.png`; captured `/siwe/verify 403 {"error":"Smart-contract wallets (like Safe) aren't supported for sign-in yet. Please use a regular wallet or sign in with email."}`; `visibleText: []`; the console is empty. The same silence applies to every failed sign-in, such as an expired nonce. This is not a regression against a phase claim: 19-05's summary promises the endpoint's error contract (403 / 401 / 400 bodies), which holds, but it never claims the browser shows them. It is a gap in the module's JS that the contract-wallet wording relies on.
2. **The verification mail doesn't replace its tokens.** Subject: `Verify your email address for [site:name]`. Body: `[user:display-name], Thank you for signing in with Ethereum at [site:name] … -- [site:name] team`. Seen in Mailpit messages `jPPhpUacfjAaXkFvoH7Bwq` and `68Qc6qtKSqNbs9xZE3HuBR`. Cause (read in source, not changed): `siwe_login_mail()` in `siwe_login.module` (around lines 52–54) only `str_replace`s `[siwe:email-verification-url]`. It never calls the `token` service, so the `[site:name]` and `[user:display-name]` from `config/install/siwe_login.mail.yml` go out raw.
3. Minor: every refusal is logged twice at Error level. The validator logs "Invalid SIWE message: X", then the controller logs "SIWE verification failed: X".

Site setup note: `block.block.siwe_login` is `status: false, region: hidden` on fresh3, so no SIWE button renders on `/user/login` (`browser-verify/00-login-page.png`). For the test I set it to enabled in `content` (`01-login-page-with-siwe-button.png`), then restored `status: false, region: hidden, weight: 0`.

## Fix coverage (from the 19-0x "provides" lists)

| Plan | Fix | Exercised in browser? |
|---|---|---|
| 19-01 | Lazy ENS resolver, test harness | Indirectly only (ENS reverse lookup ran in the browser via ethers and was handled; no ENS name claimed). No ENS-claim scenario |
| 19-03 | Strict EIP-4361 parser, byte-exact serializer, EOA signature verifier | Yes: malformed header rejected (4a), JS-built text accepted by the server (1, 3, 4+), wrong signer and malformed signature rejected (4a, 4d, 5) |
| 19-04 | Session- and address-bound single-use nonce, fixed validation order, server-supplied message fields, JSON-only `/siwe/verify` | Yes: 2, 4b–4d, 415 for form-encoded (4a). Nonce issued for one address and used by another: **not exercised** |
| 19-05 | Contract-wallet detector, 403/401/400 error contract, ethers 6.16.0 pinned with SRI | Yes: 5 (all three outcomes); ethers 6.16.0 loaded from the SRI-pinned URL. A transport failure (RPC down) was not run separately; JSON-RPC error mode covers the UNKNOWN branch |
| 19-06 | Email-clash account-link flow (D-12), bare-address login removed | Yes: 6c, 6d, 4a |
| 19-13 | Session-bound, staged hand-offs (D-13), per-address writer lock (D-11) | Hand-offs and stages: 6b, 6c, 6e, 6g. The per-address lock under real concurrency was **not exercised** (no parallel race driven from the browser); 1 row per address was observed throughout |

Not exercised at all: web3onboard / WalletConnect client (`web3onboard_enabled` is false), ENS claims (`ens:` resource), the 24 h link expiry, and any WaaP signature.

## Shared-site state toggled during the run

Another agent was using fresh3 at the same time. Times are local (UTC−7), 2026-11-04. Block `siwe_login` was enabled in `content` ~11:00–11:08 and again ~11:12–11:15. `dblog` was installed ~11:01 and uninstalled ~11:08. `nonce_ttl` was 3 for about 6 s around 11:03. `chain_rpc_url` pointed to the stub ~11:04–11:05. `require_email_verification` was on ~11:05–11:08 and ~11:12–11:15. `require_ens_or_username` was on ~11:12–11:15. If the other run saw an unexplained nonce or onboarding failure in those windows, this is why.

## How it was driven

- One named session, `siwe-verify`, plus `siwe-verify-b` as the "other browser" in 6b and 6c. Both were closed at the end.
- No MetaMask: after page load and before the click, an EIP-1193 provider was injected with `agent-browser eval --stdin` (`browser-verify/injected-provider.js.txt`). It is backed by `ethers.Wallet(<fresh random key per scenario>)` and answers `eth_requestAccounts`, `eth_accounts`, `eth_chainId` (`0x1`) and `personal_sign`. It also wraps `fetch` to record every `/siwe/*` request and response in sessionStorage, which survives the post-login reload.
- Scenarios 1, 3, 5 (UI), 6a and 6c went through the real "Sign in with Ethereum" button and the module's own JS. Scenarios 2, 4 and 5 (other outcomes) used `fetch` from the page, so the cookies and session are the browser's. Scenario 4 built the EIP-4361 text from a real `/siwe/nonce` response.
- Scenario 5 stub: a Python JSON-RPC server inside the web container on `127.0.0.1:8545` (`browser-verify/rpc-stub.py.txt`), switched between contract, error and eoa modes. `chain_rpc_url` was set to it. The login reported address A (key K3) but signed with key K4, as a Safe would (not a valid EOA signature for A). The stub log shows the module called `eth_getCode` for `0x8be9…d579`.
- Server-side reasons came from dblog. dblog was not enabled on fresh3, so I enabled it after scenario 1 and uninstalled it at the end. Scenario 1's first server-side log lines are therefore missing; the replays were re-run after enabling it to capture "Invalid or expired nonce".

## Evidence per scenario (`browser-verify/`)

- S1: `s1-after-login.png`, `s1-captured-verify-body.json`. DB: `2 | 0xc538...5cb6 | c538fee0f1e1@ethereum.local | 1 | 0xc538fee0f1e1e43c4a85ba08b94e60a18b6a5cb6`.
- S2: `s2-after-replay-still-anonymous.png`. Responses: all `400 {"error":"Sign-in failed. Please request a new sign-in and try again."}`.
- S3: `s3-returning-login.png`. `/siwe/verify` 200 `{"uid":"2"}`. Address row count = 1.
- S4: `s4-tampered-inputs-responses.json` (every status and body), `s4-positive-control-logged-in.png`.
- S5: `s5-contract-wallet-ui-after-click.png` (no message shown, still on `/user/login`). Responses: 403 / 401 / 400 for contract / error / eoa.
- S6: `s6-email-form.png`, `s6-after-email-submit.png`, `s6-link-in-other-browser-refused.png`, `s6-link-in-same-browser-logged-in.png`, `s6-link-reuse-refused.png`, `s6-link-existing-after-submit.png`, `s6-link-existing-other-browser-refused.png`, `s6-link-existing-same-browser-linked.png`, `s6-skip-to-username-refused.png`, `s6g-username-form-after-inbox-link.png`, `s6g-username-created-logged-in.png`.
- S7: `watchdog-all.tsv` (94 entries from this run).

Test users left on the dev site: uid 2 (`0xc538…`), 3 (`0x1b5b…`), 4 (`siwe-s6-new@example.com`), 5 (`siwe-s6-existing`, now linked to `0xf56f…`), 6 (`siwe_s6_chosen`).

## State restored

`chain_rpc_url: ''`, `require_email_verification: false`, `require_ens_or_username: false`, `nonce_ttl: 300` (set to 3 for one check, then put back). The SIWE block is back to disabled/hidden. dblog is uninstalled. The RPC stub is stopped (port 8545 closed, no process). No module code, settings.php or git-tracked file was changed apart from this report and `browser-verify/`.

## Re-check after fixes (2026-11-04, siwe_login c1b1dfa)

Both defects are fixed and re-checked in the same headless Chrome on DDEV.

| Defect | Fix | Re-check | Result |
|---|---|---|---|
| Refused sign-in shows nothing | `siwe-login.js` and `siwe-web3onboard.js` show the server's `error` text as an escaped Drupal error message (`core/drupal.message`) | Contract-wallet login (claimed address A, signed with key B, stub RPC reporting code): page shows "Smart-contract wallets (like Safe) aren't supported for sign-in yet. Please use a regular wallet or sign in with email." and stays logged out. `browser-verify/s5-contract-wallet-ui-after-fix.png` | PASS |
| Raw tokens in verification mail | `siwe_login_mail()` runs core token replacement on subject and body; new `VerificationMailTest` (red before, green after) | Fresh wallet with email verification on: Mailpit subject "Verify your email address for Drush Site-Install", body greets `0xb87f...e319`, no `[site:` or `[user:` left (`browser-verify/s6-mail-after-fix.txt`). Opening the link logged the new member in (uid 8) | PASS |

Side check: a correctly signed login with the stub RPC in "contract" mode logged in normally (uid 7) and the stub saw no lookup for that address. That is by design: the contract-wallet check only runs when the signature is not a valid EOA signature for the claimed address.

Full suite after the fixes, literal `ddev exec`: 231 tests, 1263 assertions, 1 skip, exit 0.

Dev-site state restored: `chain_rpc_url ''`, `require_email_verification false`, SIWE block back to disabled/hidden, stub stopped. Follow-up for Tom: on this dev site the SIWE block is disabled in the hidden region, so `/user/login` has no wallet button. Whether a fresh `WEB3_ENABLED=true` install shows it is unchecked.

## safe_smart_accounts TM-37 browser check

Run 2026-11-04 by the 19-07 Task 3 executor on DDEV (`https://fresh3.ddev.site`), agent-browser 0.38.1, session `safe-verify` (closed at the end). Browser log, console, exception and network entries were captured over CDP (`Log`, `Runtime`, `Network` enabled, cache disabled), because SRI failures are browser log entries that `agent-browser console` doesn't show.

**Change under test:** `repos/safe_smart_accounts` commit `0333ae9` (1.0.x). The `ethers` library now loads `https://cdn.jsdelivr.net/npm/ethers@6.16.0/dist/ethers.umd.min.js` with `integrity="sha384-id0TslbJZjX9r2IGNL8B1MyE0pjkF0h8S+5bc8YV+VE+AQ7N1aOlGKYy+Dy3CD0V"` and `crossorigin="anonymous"`. It used to load a floating `ethers@6` URL with no integrity. The hash was recomputed this session with `curl -sf URL | openssl dgst -sha384 -binary | openssl base64 -A`, and it equals siwe_login's. A grep of both modules for jsdelivr, unpkg, esm.sh, cdnjs and `cdn.` found no other CDN load. The Safe protocol-kit is a committed bundle, served from the module.

**Wiring:** `html/modules/contrib/safe_smart_accounts` and `html/modules/contrib/group_treasury` are now symlinks to `../../../repos/<name>`. The composer copies moved to `repos/.<name>-composer-copy`; apart from `.git`, they were byte-identical to the clones at `f5593a6` / `80ee45e`. Then `ddev mutagen sync`, `ddev drush updb -y` ("No pending updates") and `ddev drush cr`.

**Fixtures (dev DB):**
- Safe account 3: uid 2, `active`, signer = uid 2's address.
- Configuration `safe_3`.
- Group 1 (`flexible_group`, "TM-37 check group"), linked to Safe 3 as its treasury. The `group_safe_account:safe_account` relationship type was installed on `flexible_group`, which is the README's manual step 3.
- Seeds: `repos/.parity/tm37-seed.php`, `repos/.parity/tm37-seed-group.php`.

A proposal could not be created, because this dev DB's `safe_transaction` table has no `description` column (see the Defect below). So the transaction view page wasn't opened. It attaches the same `transaction_manager` library as the manage page, which was covered.

| Run | Page (user) | ethers request | `<script>` attributes | `window.ethers` | Behaviours | SRI / console errors | Screenshot |
|---|---|---|---|---|---|---|---|
| a | `/user/3/safe-accounts/create` (uid 3, no Safe yet) | 200 | integrity + `crossorigin="anonymous"` | `object`, `version` 6.16.0; `ethers.getAddress('0x55…55')` returns the address; `BrowserProvider` is a function | `safeSDKManager`, `safeDeployment`, `safeDeploymentTrigger`; `window.Safe` is a function; `data-once="safe-sdk-manager"` applied | none (only 404s for the theme's default profile-picture image styles, unrelated) | `browser-verify/tm37-a-create.png` |
| b | `/user/2/safe-accounts/3` (uid 2, manage) | 200 | same | same | `safeSDKManager`, `safeConfigurationManager`, `safeDeployment`, `safeDeploymentTrigger`, `safeTransactionManager`; once marker applied | none (same unrelated 404s) | `browser-verify/tm37-b-manage.png` |
| c | `/group/1/treasury` (uid 2, group treasury tab) | 200 | same | same | `safeSDKManager`, `safeTransactionManager`; once marker applied | none (same unrelated 404) | `browser-verify/tm37-c-treasury.png` |
| d (negative control) | `/user/3/safe-accounts/create`, after changing the hash's last character `V` → `W` in the clone, then sync + `cr` | 200, then blocked | integrity `…Dy3CD0W` | `undefined` | the behaviours register, but have no ethers | `[error/security] Failed to find a valid digest in the 'integrity' attribute for resource 'https://cdn.jsdelivr.net/npm/ethers@6.16.0/dist/ethers.umd.min.js' with computed SHA-384 integrity 'id0TslbJZjX9r2IGNL8B1MyE0pjkF0h8S+5bc8YV+VE+AQ7N1aOlGKYy+Dy3CD0V'. The resource has been blocked.` | `browser-verify/tm37-d-badsri-create.png` |
| e (restored) | same page, hash restored, sync + `cr` | 200 | correct integrity | `object`, 6.16.0, usable | as in (a) | none | `browser-verify/tm37-e-restored-create.png` |

**Verdict: PASS.**
- ethers loads under SRI with no integrity errors.
- The global is usable.
- The page behaviours attach.
- A one-character change to the hash makes Chrome refuse the file.
- After the check, the clone's diff is exactly the committed change.

**Tests:** neither `repos/safe_smart_accounts` nor `repos/group_treasury` has a `tests/` directory or any `*Test.php`, so there was no PHPUnit suite to run.

**Defect found (pre-existing, not caused by the switch; the clone equals the composer copy):**
- `safe_smart_accounts_schema()` declares the entity base tables in `hook_schema()` without the `description` column. The column comes from `SafeTransaction`'s base field (added by update 9003).
- On this dev DB (schema version 9003), `SHOW COLUMNS FROM safe_transaction` has no `description`, yet core reports the entity definitions "Up to date". Every `SafeTransaction` save fails with `Unknown column 'description'`.
- So proposals can't be created here. A fresh install likely has the same problem, because `hook_schema()` creates the table before the entity schema handler runs.
- Logged for the Safe phases. It is not fixed in 19-07.

## Fresh WEB3_ENABLED=true install: is the SIWE button there? (2026-11-04)

Yes. The hidden SIWE block on the main dev site is old dev-database state, not an install bug.

How: the production entrypoint's fresh-install steps (`site:install social`, `en localnodes_platform`, `cr`, `en localnodes_web3`, `cr`; demo content skipped), run into a separate throwaway database `web3check` from the same code and DDEV image. A throwaway container served it on http://localhost:8099, so the main dev site and the concurrent Phase 22 session's data were untouched. Script: `browser-verify/fresh-install-web3check.sh.txt`.

- After install: `block.block.siwe_login` is enabled, in region `header`, theme `socialblue`.
- Anonymous `/user/login` in HeadlessChrome: "Sign in with Ethereum" is visible top right in the header, and `ethers` has loaded (`browser-verify/fresh-install-login.png`).
- Wallet sign-in with an injected test wallet: the browser landed logged in as uid 2 (`0x31d7...d140`) at `/user/2/safe-accounts/create` (`browser-verify/fresh-install-after-wallet-login.png`).

The throwaway container and database are removed.
