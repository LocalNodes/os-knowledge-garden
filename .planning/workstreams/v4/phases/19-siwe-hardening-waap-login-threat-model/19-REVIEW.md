---
phase: 19-siwe-hardening-waap-login-threat-model
reviewed: 2026-11-05T11:59:01Z
depth: standard
files_reviewed: 30
files_reviewed_list:
  - repos/siwe_login/composer.json
  - repos/siwe_login/config/install/siwe_login.mail.yml
  - repos/siwe_login/config/install/siwe_login.settings.yml
  - repos/siwe_login/config/schema/siwe_login.mail.schema.yml
  - repos/siwe_login/config/schema/siwe_login.schema.yml
  - repos/siwe_login/js/siwe-login.js
  - repos/siwe_login/js/siwe-web3onboard.js
  - repos/siwe_login/siwe_login.install
  - repos/siwe_login/siwe_login.libraries.yml
  - repos/siwe_login/siwe_login.module
  - repos/siwe_login/siwe_login.services.yml
  - repos/siwe_login/src/Controller/EmailVerificationController.php
  - repos/siwe_login/src/Controller/SiweAuthController.php
  - repos/siwe_login/src/Exception/EmailInUseException.php
  - repos/siwe_login/src/Exception/InvalidSiweMessageException.php
  - repos/siwe_login/src/Exception/WalletAuthenticationException.php
  - repos/siwe_login/src/Form/EmailVerificationForm.php
  - repos/siwe_login/src/Form/SiweSettingsForm.php
  - repos/siwe_login/src/Service/EnsResolver.php
  - repos/siwe_login/src/Service/EthereumUserManager.php
  - repos/siwe_login/src/Service/SiweFloodControl.php
  - repos/safe_smart_accounts/safe_smart_accounts.libraries.yml
  - repos/siwe_login@waap-connector:modules/siwe_login_waap/siwe_login_waap.module
  - repos/siwe_login@waap-connector:modules/siwe_login_waap/siwe_login_waap.libraries.yml
  - repos/siwe_login@waap-connector:modules/siwe_login_waap/src/ImportMapBuilder.php
  - repos/siwe_login@waap-connector:modules/siwe_login_waap/src/SiweLoginBlockPreRender.php
  - repos/siwe_login@waap-connector:modules/siwe_login_waap/src/WaapLogoutCookie.php
  - repos/siwe_login@waap-connector:modules/siwe_login_waap/js/siwe-login-waap.js
  - repos/siwe_login@waap-connector:modules/siwe_login_waap/js/walletconnect-unavailable.js
  - repos/siwe_login@waap-connector:modules/siwe_login_waap/config/install/siwe_login_waap.settings.yml
findings:
  critical: 1
  warning: 6
  info: 6
  total: 13
status: issues_found
---

# Phase 19: Code Review Report

**Reviewed:** 2026-11-05T11:59:01Z
**Depth:** standard
**Files Reviewed:** 30
**Status:** issues_found

## Narrative Findings (AI reviewer)

## Summary

Scope: the siwe_login 1.0.x changes from `d1b06d7` to `004eeb9` (nonce binding, contract-wallet refusal, the TM-55 email lock, the `account_link` mail and mail tokens, TM-24 flood control, optional web3p), the unpushed `waap-connector` submodule `siwe_login_waap` (read with `git show waap-connector:<path>`; the clone stayed on 1.0.x), and the ethers pin in `safe_smart_accounts.libraries.yml`. I left out risks the threat model already accepts (TM-08, 12, 14, 22, 23, 26, 28, 49, 52, 57).

Checked and clean:
- The SRI hashes match the live jsDelivr bytes. That covers `ethers@6.16.0/dist/ethers.umd.min.js`, all four `@human.tech/waap-sdk@2.4.2` chunks and the `walletconnect-unavailable.js` stub.
- The SDK's import graph is fully covered. Static imports are `./evm-*`, `./UIMessageManager-*`, `./WalletConnect-*`, `ethers` and `events`. Dynamic imports are the three `@reown/*` specifiers. Each one has an integrity entry.
- The SDK really does use the `${window.location.origin}-connected` marker that TM-56's on-load path reads.
- The import-map JSON escaping and the local-path regex are sound.

Main concerns:
- On the LocalNodes deployment, anyone can spoof the client IP. That defeats the new flood control and lets an attacker lock other people out.
- The new email-verification mail says the link expires after one day. The new-account path never checks that.
- Mail tokens are HTML-escaped into plain-text subjects.
- The TM-55 locks have a lifetime gap.
- Several client-side robustness gaps.

## Critical Issues

### CR-01: The flood-control client IP can be spoofed on Coolify instances: limits are bypassed and anyone can be locked out

**File:** `html/sites/default/settings.php:149-157` (not in the file list; it is the deployment config the new code depends on), affecting `repos/siwe_login/src/Controller/SiweAuthController.php:208-210` and `repos/siwe_login/src/Service/SiweFloodControl.php:64-120`
**Issue:**
- `docker-compose.yaml:14` sets `DRUPAL_REVERSE_PROXY=true`. settings.php then sets `reverse_proxy_addresses = ['0.0.0.0/0']` and trusts `X-Forwarded-For`.
- Every IPv4 peer, including the attacker, counts as a trusted proxy. Symfony's `getClientIps()` drops every trusted hop and falls back to the first one, which is the left-most `X-Forwarded-For` value. The client writes that value itself.
- `clientIp()` returns that value, and every TM-24 identifier is built on it.

Two consequences:
1. **Bypass.** A new random `X-Forwarded-For` on each request resets every per-IP and per-address-and-IP counter. `/siwe/nonce` and `/siwe/verify` are then unlimited, as they were before beta7.
2. **New targeted lockout, which beta7 introduced.** The docblock at `SiweFloodControl.php:14-16` says keying the address window on the IP means "nobody can lock a wallet out from somewhere else". That is false here. An attacker sets `X-Forwarded-For: <victim IP>` and posts 5 malformed messages that name the victim's address, and the victim's own sign-in gets 429 for 6 hours. With 50 posts and no address, the victim's whole IP is blocked for an hour (for example an office or campus NAT). The attacker only needs to know the victim's public IP.

`docs/security/followups.md` ("For the orchestrator") records the bypass as needing a decision. It does not record the lockout. TM-24 should not move to `mitigate` while this config is live.
**Fix:** Trust only Traefik's real address or Docker network, for example:
```php
$settings['reverse_proxy_addresses'] = array_filter(array_map('trim', explode(',', getenv('DRUPAL_REVERSE_PROXY_ADDRESSES') ?: '')));
// e.g. DRUPAL_REVERSE_PROXY_ADDRESSES=10.0.1.0/24 (the coolify network), never 0.0.0.0/0
```
Then add a kernel or functional test that sends a forged `X-Forwarded-For` from an untrusted REMOTE_ADDR and asserts the flood identifier is REMOTE_ADDR.

## Warnings

### WR-01: The new-account verification link never expires after the promised one day

**File:** `repos/siwe_login/src/Controller/EmailVerificationController.php:135-151`; `repos/siwe_login/config/install/siwe_login.mail.yml:11`
**Issue:**
- For `uid === 0`, `confirm()` only looks up `verification_<hash>` in the hand-off store. `$timestamp` is cast and then never used.
- The entry lives in PrivateTempStore for `tempstore.expire`, which is 604800 s (7 days) in `core.services.yml:65`.
- The new install mail says "This link can only be used once and will expire after one day".
- `confirmLink()` (lines 239-246) enforces `LINK_TIMEOUT` (86400) for the account-link path, so the two paths disagree.

The entry is session-bound, so this is not cross-session exploitable. But the shipped security statement is false by a factor of 7, and a stale link still creates an account.
**Fix:** Store the issue time in the verification entry (`generateVerificationUrl()` already has `$timestamp`) and check it in `confirm()`:
```php
$age = $this->time->getRequestTime() - $timestamp;
if (!$siwe_data || (int) ($siwe_data['issued'] ?? -1) !== $timestamp || $age < 0 || $age > static::LINK_TIMEOUT) {
  $handoffs->delete('verification_' . $hash);
  $this->messenger()->addError($this->t('The verification link is invalid or has expired.'));
  return $this->redirect('<front>');
}
```

### WR-02: Mail tokens are HTML-escaped into plain-text subjects, and custom tokens in a subject are silently removed

**File:** `repos/siwe_login/siwe_login.module:67-81`
**Issue:**
- `Token::replace()` runs in markup mode. `core/lib/Drupal/Core/Utility/Token.php:258` wraps every value in `HtmlEscapedText`.
- A site called "Bob's Garden" or "Food & Land" gets the subject "Verify your email address for Bob&#039;s Garden" or "Link a wallet to your Food &amp; Land account". Display names with `'`, `&` or `<` are escaped the same way.
- Nothing decodes the subject. Core's `user_mail()` passes the subject through `PlainTextOutput::renderFromHtml()` (`user.module:790`) for this reason.
- The body is decoded only when the mail plugin is `php_mail` (through `htmlToText`). The module's own `SiweMail::format()` only runs `strip_tags()`, so it leaves the entities.
- `strtr()` with the `[siwe:*]` replacements runs on the body only. A `[siwe:wallet-address]` or `[siwe:email-verification-url]` that an admin puts in the subject is then wiped by `'clear' => TRUE`.

**Fix:**
```php
$message['subject'] = strtr((string) $message['subject'], $replacements);
$message['subject'] = $token->replacePlain((string) $message['subject'], $token_data, $token_options);
$message['body'][0] = $token->replacePlain((string) $message['body'][0], $token_data, $token_options);
```
(`Token::replacePlain()` exists in this core, `Token.php:213`.)

### WR-03: The TM-55 inner email lock can wait as long as the outer address lock lives

**File:** `repos/siwe_login/src/Service/EthereumUserManager.php:50, 212-235, 408-466`
**Issue:**
- `findOrCreateUserWithEmail()` takes the address lock with a 5 s lifetime (`LINK_LOCK_TIMEOUT`).
- Inside it, `withEmailLock()` → `acquireLinkLock()` may `wait()` up to 5 s for the email lock, then acquire it and save the user.
- If another confirmation for the same email holds the email lock, the address lock can expire before the save starts. A concurrent writer for the same address can then pass `findUserByAddress()` under a fresh address lock.
- That breaks the D-11 invariant the docblock (lines 190-199) promises, that the lookup and the write run under one lock.

It is unlikely, because it needs two concurrent confirmations of one email plus a third writer for the address. Still, the lock lifetimes are wrong by construction.
**Fix:** Make the outer lifetime cover the worst-case inner wait plus the write. Alternatively, don't wait for the inner lock and fail closed at once:
```php
protected const LINK_LOCK_TIMEOUT = 5.0;
protected const ADDRESS_LOCK_LIFETIME = 30.0; // > inner wait + save
// withAddressLock(): $this->lock->acquire($name, static::ADDRESS_LOCK_LIFETIME) ...
// withEmailLock(): if (!$this->lock->acquire($name, static::LINK_LOCK_TIMEOUT)) { throw new EmailInUseException(...); }
```

### WR-04: The "case-insensitive" email recheck depends on the database collation

**File:** `repos/siwe_login/src/Service/EthereumUserManager.php:469-479`; `repos/siwe_login/src/Form/EmailVerificationForm.php:261-268`
**Issue:**
- The docblock ("any case") and the TM-55 row ("rechecks case-insensitively") promise a case-insensitive match. The code doesn't guarantee one.
- `EmailItem` doesn't set `case_sensitive`, so the entity-query `=` condition stays a plain `=` (`Sql/Condition.php` translateCondition; the pgsql override only lowercases array values).
- On MySQL/MariaDB with `_ci` collations (LocalNodes) this happens to be case-insensitive. On PostgreSQL, and on SQLite in kernel tests, `Victim@x.org` and `victim@x.org` are different. A new wallet account can then take a case variant of an existing member's email, which is the TM-55 outcome.
- Only the lock key is lowercased (line 455).

**Fix:** Compare case-insensitively whatever the backend:
```php
$query = $storage->getQuery()->accessCheck(FALSE)
  ->condition('mail', \Drupal::database()->escapeLike($email), 'LIKE');
```
Apply the same in `otherAccountWithEmail()`. Or run a `LOWER(mail) = LOWER(:mail)` select. Then reword the comment and the TM-55 row to match.

### WR-05: Client code hard-codes root-relative `/siwe/*` URLs although the connector handles a base path everywhere else

**File:** `repos/siwe_login@waap-connector:modules/siwe_login_waap/js/siwe-login-waap.js:269, 283`; also `repos/siwe_login/js/siwe-login.js:64, 100`, `repos/siwe_login/js/siwe-web3onboard.js:167, 200`, `repos/siwe_login/src/Controller/SiweAuthController.php:296, 331`
**Issue:**
- `siwe_login_waap` carefully builds the logout-cookie path and the import-map URLs from `$request->getBasePath()` (`WaapLogoutCookie::path()`, `.module:96-97`).
- The connector JS then fetches `/siwe/nonce` and `/siwe/verify` from the domain root.
- The controller returns `'redirect' => '/siwe/email-verification'` and `'/siwe/create-username'` as literals.
- On a site installed under a sub-path, or with a language prefix, sign-in goes to the wrong path: 404, or another app's route on the same host.

**Fix:** In the JS, use `drupalSettings.path.baseUrl + drupalSettings.path.pathPrefix + 'siwe/nonce'` (core/drupalSettings is already a dependency). In the controller, use `Url::fromRoute('siwe_login.email_verification_form')->toString()` and `Url::fromRoute('siwe_login.username_creation_form')->toString()`.

### WR-06: `siwe-web3onboard.js` didn't get the response hardening that `siwe-login.js` got

**File:** `repos/siwe_login/js/siwe-web3onboard.js:212-215, 254`
**Issue:**
- `siwe-login.js` now does `verifyResponse.json().catch(() => ({}))` and checks `verifyResponse.ok && result.success`. The web3onboard client still does a bare `await verifyResponse.json()`.
- A non-JSON 5xx or 429 page from a proxy throws `SyntaxError`, and its raw text ("Unexpected token '<'...") is shown to the member through `Drupal.Message`.
- `onboard.disconnectWallet()` on line 215 is skipped on that path, so the wallet stays connected.
- The success test ignores the HTTP status.

The client is off by default (TM-14), but this phase edited this exact block.
**Fix:**
```js
const result = await verifyResponse.json().catch(() => ({}));
try { await onboard.disconnectWallet({ label: wallet.label }); } catch (e) { /* ignore */ }
return { ...result, ok: verifyResponse.ok };
// caller: if (result.ok && result.success) { ... }
```

## Info

### IN-01: `createUserWithUsernameUnderLock()` writes `mail` without the TM-55 email lock or recheck

**File:** `repos/siwe_login/src/Service/EthereumUserManager.php:328-352` (email at line 340)
**Issue:** When the username stage follows email verification, `pending_siwe_data` carries `email`. If the account created at confirmation is gone by the time `UsernameCreationForm` submits (`UsernameCreationForm.php:193`), this path creates an account with that email and no `otherAccountHoldsEmail()` check. It is hard to reach, but it contradicts "every writer" in the TM-55 description.
**Fix:** Route a non-empty `$data['email']` through `withEmailLock()` and `otherAccountHoldsEmail()` here too. Or drop `email` from the data passed to this creator.

### IN-02: composer.json `config.platform` has no effect for consumers, and "Not required" overstates things

**File:** `repos/siwe_login/composer.json:10-13, 19-23`
**Issue:** `config` is root-only, so it never applies to a site that requires `drupal/siwe_login`. `simplito/elliptic-php` hard-requires `ext-gmp` (`vendor/simplito/elliptic-php/composer.json`), so `composer require` fails without GMP or a root platform override. The `suggest` text says GMP is "Not required". The README (line 300) explains the workaround.
**Fix:** Reword the suggest entry, for example: "Composer requires it through simplito/elliptic-php; BCMath-only hosts need `config.platform.ext-gmp` in the site's root composer.json".

### IN-03: Failures after the signature is proven still count against the address

**File:** `repos/siwe_login/src/Controller/SiweAuthController.php:278, 366, 381-385`
**Issue:** After `clearVerifyFailures()` on line 278, any later exception (`AddressLockUnavailableException` from `authenticate()`, `InvalidSiweMessageException('No sign-in session')` from `handoffStore->set()`) or a NULL user registers a failure for an address whose signature was just verified. A member who hits server-side lock contention or session loss 5 times is locked out for 6 hours, for failures that are not guesses.
**Fix:** After a successful `validateMessage()`, register only the IP event (or nothing). Keep the per-address event for failures before the proof.

### IN-04: Lock contention is reported as "email already in use"

**File:** `repos/siwe_login/src/Service/EthereumUserManager.php:456-459`; `repos/siwe_login/src/Controller/EmailVerificationController.php:168-175`
**Issue:** If `withEmailLock()` can't get the lock, it throws the same `EmailInUseException`. The member is then told their own email is taken and sent back to enter a different one. It fails closed correctly, but the message is wrong.
**Fix:** Throw a distinct subclass (or set a code) for the lock case, and show "Please try again" without deleting the verification hand-off.

### IN-05: The 429 text doesn't reach the member in the legacy clients; the verify 429 lacks `no-store`

**File:** `repos/siwe_login/js/siwe-login.js:67-69`; `repos/siwe_login/js/siwe-web3onboard.js:170-172`; `repos/siwe_login/src/Controller/SiweAuthController.php:265-267`
**Issue:** Both legacy clients replace the server's "Too many sign-in attempts…" body with "Could not get a sign-in nonce". The WaaP connector does show it (`fields.error`). Also, every `getNonce()` response goes through `noStore()`, but the `verify()` 429 doesn't. That is harmless for a POST, but inconsistent.
**Fix:** `const body = await nonceResponse.json().catch(() => ({})); throw new Error(body.error || Drupal.t('Could not get a sign-in nonce'));` and `return $this->noStore($this->tooManyRequests($window, 'verify'));`.

### IN-06: Error display wipes unrelated status messages

**File:** `repos/siwe_login/js/siwe-login.js:8-10`; `repos/siwe_login/js/siwe-web3onboard.js` (catch block); `repos/siwe_login@waap-connector:modules/siwe_login_waap/js/siwe-login-waap.js:116-118`
**Issue:** `messages.clear()` removes every message in the region, including server-rendered ones such as "Check your inbox and open the link…" from the email form redirect, before it adds the sign-in error.
**Fix:** Give the message an id (`{ type: 'error', id: 'siwe-login-error' }`) and `messages.remove('siwe-login-error')` instead of `clear()`.

---

_Reviewed: 2026-11-05T11:59:01Z_
_Reviewer: Claude (gsd-code-reviewer)_
_Depth: standard_
