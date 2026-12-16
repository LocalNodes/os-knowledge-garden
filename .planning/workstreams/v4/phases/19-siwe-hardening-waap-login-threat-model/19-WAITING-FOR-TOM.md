# Phase 19: what's waiting for Tom

The siwe_login security fixes are built and pass their tests: 6 of the 13 Phase 19 plans finished overnight on 2026-11-04. The replay bug is fixed, the message parser follows the EIP-4361 standard exactly, smart-contract wallets fail closed, and the email-onboarding bypasses are closed. The full suite passes: 230 tests, 1 expected skip. Everything ran locally. Nothing was pushed, tagged or released, and production and Coolify were not touched.

The rest of the phase is waiting on two answers from you. Approve the WaaP SDK version to pin, and create a Reown project ID (or say "skip-wallet"). Both are in the first section below, with the facts you need. After that, run `/gsd-execute-phase 19` again and it picks up at 19-02.

## What I need from you (one answer each)

### 1. Approve the WaaP SDK package (19-02 Task 1)

The plan flags `@human.tech/waap-sdk` as suspicious: it's very new, its source repo is private, and it declares no licence. You confirm the publisher is really human.tech (Holonym), pick the exact version to pin, and acknowledge the licence situation. The connector gets built and tested either way, but per D-19 it stays off drupal.org until human.tech grants a GPL-compatible licence.

**Answer needed:** `approved <version>` (for example `approved 2.4.2`), or your concerns.

The facts for this decision are in "Gate facts" at the bottom. My read: 2.4.2 looks like the genuine human.tech package. The gaps are the licence and the private source.

### 2. Create the Reown (WalletConnect) project ID (19-02 Task 2)

The WaaP sign-in window can also offer external wallets (MetaMask and similar) if it has a Reown project ID. The steps are in "Gate facts" at the bottom.

**Answer needed:** paste the Project ID, or say `skip-wallet` to ship email and social login only (the D-10 fallback).

### 3. One drupal.org check I skipped on purpose

Plan 19-01 asks for `git -C repos/siwe_login push --dry-run origin 1.0.x` to see whether your drupal.org account may push to siwe_login. A dry run sends nothing, but it still logs in to drupal.org with your SSH key, and your limits said no pushes. So I left it for you. It only matters for 19-08 ("if denied, Tom pushes"), and 19-08 can't run tonight anyway.

**Answer needed:** run it from the fresh3 root and note the result, or tell me to run it.

## What's blocked behind those answers

19-07 (the threat model) waits for 19-02. 19-08 waits for 19-07, and its Task 2 pushes to drupal.org, so it wouldn't run tonight anyway. 19-09 (the WaaP connector) waits for 19-02 and 19-08. 19-10, 19-11 and 19-12 follow in a line, and each has a gate of yours: signing in through WaaP, the drupal.org release node, and pushing fresh3. None of them can start tonight.

## Tonight's progress

| Plan | What it does | Status |
|------|--------------|--------|
| 19-02 | WaaP gates, then the import-map spike | Stopped at your gate 1; facts below |
| 19-01 | Clone siwe_login 1.0.x, wire into fresh3, first signed login test | Done. Signed login green, replay test red as designed |
| 19-03 | Strict EIP-4361 (SIWE message standard) parser and verifier | Done. 62 spruceid vectors pass |
| 19-04 | Fix the replay bug: single-use nonces bound to session and address | Done. ReplayTest green, 162 tests pass |
| 19-05 | Smart-contract wallets fail closed with a clear message | Done. 183 tests pass; settings.php overrides committed locally only |
| 19-06 | Over-HTTP proof that address-only login fails; email onboarding fixes | Done. 207 tests pass, Functional tests over real HTTP |
| 19-13 | Onboarding gaps from review round 2 (staged hand-offs, per-address lock) | Done. 230 tests pass; email-verification bypass closed |
| 19-07 to 19-12 | Threat model, release, WaaP connector | Blocked (see above) |

## Choices I made without asking

- **No worktrees.** Executors ran one at a time in this checkout. The siwe_login clone is gitignored and DDEV mounts this checkout, so a separate worktree would have had neither. I didn't change `workflow.use_worktrees` in `.planning/config.json`, because the Phase 22 session reads the same file. Instead each run recorded "sequential" for that one plan.
- **Host PHP is broken.** Homebrew's php@8.3 can't load `libaspell.15.dylib`, so host `php` and `composer` both fail. I didn't touch Homebrew. Because of it, 19-01 used the plan's manual fallback rather than the composer plugin: a plain `git clone` into `repos/siwe_login`, with `html/modules/contrib/siwe_login` now a symlink to it. `composer.json` and `composer.lock` are untouched. The old composer copy of the module was moved, not deleted, to `repos/.siwe_login-1.0.0-beta4-composer-copy`.
- **DDEV only half-starts.** Host `mkcert` (the local HTTPS certificate tool) is missing, so `ddev start` stops at certificate setup and `ddev exec` refuses to run. The web, db, solr and qdrant containers are up, but the router and Mutagen are not. Tests ran with DDEV's own webserver image through `docker run` on the DDEV network. The script is `repos/run-phpunit.sh <test file>` (gitignored). To fix it properly once Homebrew works: `brew install mkcert nss && mkcert -install`, then `ddev start`. I didn't install anything on the host.
- **Kernel tests need an absolute config path** (`-c /var/www/html/html/core/phpunit.xml`), because Drupal's test bootstrap changes directory. The plans' literal `ddev exec ... -c html/core/phpunit.xml` would fail the same way.

## Smaller calls for you (none blocks anything)

**Ruled by the orchestrator, 2026-11-04 (Tom can overrule):**
- Email-in-use race: recheck under a lock at the first-time email confirmation. Recorded as TM-55 (mitigate later) in THREAT-MODEL.md; fixed in a small follow-up task with a kernel test.
- Link-email wording: the link-to-existing-account email gets its own text. Same follow-up task.
- web3onboard CDN files: risk not accepted for an enabled client. TM-14 is now mitigate later: the client stays off by default and must load from a self-hosted, hashed bundle before it can be enabled.
- `drupal:field` dependency and the `/siwe/verify` and `/siwe/nonce` behaviour change: both go in the 1.0.0-beta5 release notes (CHANGELOG).

- **Email-in-use race.** A new account can still end up with an email that another account claimed a moment earlier, because Drupal doesn't enforce unique emails when it saves. The window is the first-time email confirmation. 19-13's tasks didn't cover it. Do you want a recheck under a lock? It would fit in 19-07's threat model or a small follow-up.
- **Link-email wording.** When a wallet links to an existing account, the email reuses the "complete your registration" text, which reads oddly. It needs a one-line copy change.
- **web3onboard files from the CDN** can't carry integrity hashes (they're module imports). That client is off by default. 19-07 asks you whether to accept this risk.
- **New hard dependency.** siwe_login now declares `drupal:field`, because its install hook needed it. This is a real bug fix and will ship in beta5.
- **Behaviour change on `/siwe/verify`.** It accepts only JSON with `message` and `signature`, and `/siwe/nonce` now needs an `address`. Old clients that post other fields stop working. That's intended, but say so in the release notes.

## Checks I couldn't run (they need a working DDEV)

Every test ran in DDEV's own webserver image instead of through `ddev exec`. Once mkcert is installed and `ddev start` completes, re-run the literal `ddev exec` commands listed in `.planning/WINDOWS.md` (entries 1 to 10) and mark them fixed. You'll also want three checks in a real browser: a MetaMask login, a smart-contract wallet seeing the "not yet supported" message, and the email link flow with real mail.

## What's left running

OrbStack is running, along with the DDEV containers (web, db, solr, qdrant), which are up but only half-started. Stop them with `orb stop` if you want the memory back. The throwaway test-server containers were removed.

## Small loose ends from tonight

- The four commits in the siwe_login clone carry Claude attribution lines. Strip them before pushing to drupal.org if you don't want them there.
- fresh3 commit c8b08e6 (19-01's state and roadmap update, made by the gsd-tools commit command) is missing the attribution lines. It was left as is, because amending on a tree the Phase 22 session also commits to could race.
- Delete `repos/.siwe_login-1.0.0-beta4-composer-copy` once 19-11 hands siwe_login back to composer.
- The clone's local `1.0.x` is 32 commits ahead of drupal.org, and nothing is pushed. Every one of those commits carries Claude attribution lines. Strip them before the 19-08 push if you don't want them on drupal.org.
- Several state and roadmap commits made by the gsd-tools commit command lack attribution lines (c8b08e6, 3ee907f, 62a2aae and similar).
- STATE.md's `total_plans` jumped from 20 to 31, because the tool counted the Phase 22 session's plan files. That's harmless, but the number is off.

## Gate facts (from the 19-02 executor, gathered read-only on 2026-11-04)

### Gate 1: the WaaP SDK

**The short version:** 2.4.2 is the only real candidate. The publisher looks like human.tech: both npm maintainers use holonym.id addresses, and the package is published from GitHub Actions through npm's trusted publishing. Two weak spots remain. No licence is declared, and the source repo can't be seen without a login. There is also no provenance attestation, i.e. no signed link from the package to a public commit.

- **Package:** `@human.tech/waap-sdk`. First published 2025-10-16, so about 13 months old.
- **Candidate:** `latest` = **2.4.2**, published 2026-10-14 (about 3 weeks ago). The only newer builds are `-staging` prereleases (2.4.3-staging-d877a1 and -9a7f91), so they're not candidates. Earlier releases: 2.0.0 (Apr 2026), 2.1.0 (Aug), 2.2.0 and 2.3.0 (Aug), 2.4.0 (Sep), 2.4.1 (Oct 7).
- **Maintainers:** `secure-human <secureshady@holonym.id>` and `human-tech-releases <human-tech-releases@holonym.id>`. Homepage: https://docs.waap.human.tech/for-apps
- **Licence:** the field is present but empty.
- **Source repo:** `github.com/holonym-foundation/silk` (directory `packages/waap-sdk`). GitHub returns 404 without a login, which fits a private repo but could also mean it doesn't exist.
- **How it was published:** by `GitHub Actions <npm-oidc-no-reply@github.com>` (npm trusted publishing). The registry signature is present, but there is no provenance attestation.
- **Install scripts:** none (no preinstall, install or postinstall). We load it from the CDN anyway and never npm-install it.
- **Tarball check:** the sha512 of the downloaded tarball matches the registry's `dist.integrity`. The four SDK files on jsDelivr are byte-identical to the tarball's copies.
- **Dependencies:** `@reown/appkit` and `@reown/appkit-adapter-ethers` 1.8.22, `@mysten/sui` 2.17.0, `@mysten/wallet-standard`, `@wallet-standard/*`, `ethers ^6.16.0`, `events ^3.3.0`. React is an optional peer.

**Integrity hashes for the /evm sign-in code.** These are the six files the browser loads for sign-in. Each hash was fetched twice with matching results, and all six match 19-RESEARCH.md, so nothing changed since research:

| File | sha384 |
|---|---|
| `@human.tech/waap-sdk@2.4.2/dist/evm.mjs` | `sha384-idjcCz8DdvvgqijqZoqA0K9VcelmvlHJzxB6Fu4p4gpjyDojbpS/TZsyFRh1SSeB` |
| `@human.tech/waap-sdk@2.4.2/dist/evm-dDrPUbNZ.mjs` | `sha384-ezp0qySbXuWF3n8YWfw9Xglj7QM834eit2vYYKll+MegI3ILC6A6xqOb4HWWquyB` |
| `@human.tech/waap-sdk@2.4.2/dist/UIMessageManager-BSJdvCEF.mjs` | `sha384-Nuu4nf4NKohpkyzt0lwoQEJoWIVJaGVyKf3/Qy+aMyJw5A8CL6SheXyP7pDD14UJ` |
| `@human.tech/waap-sdk@2.4.2/dist/WalletConnect-DXiTxC-F.mjs` | `sha384-fUeyc0zgcW/pYJni19zsYxluNt7n6bANW5/qvj3NSkKzzPCqFOnBJOX03PnM3DSu` |
| `ethers@6.16.0/dist/ethers.min.js` | `sha384-PicbCmDr1lZqvqvORN2RLnN+vPECUYb+3jCgn6E1UW204KAue5BbAmv1WOfSuPzZ` |
| `eventemitter3@5.0.1/dist/eventemitter3.esm.min.js` | `sha384-yWyqICE0B+0JptfZu5xqCqPZevRKqhmHnoTy0uhfE+uj5S6cjZQRv41o+XhQyb68` |

All URLs are under `https://cdn.jsdelivr.net/npm/`.

**Notes for the spike (Task 3), not for your approval:**
- The SDK declares the npm `events` package, but the import map points `events` at eventemitter3. The spike has to confirm that swap works in the browser.
- The WalletConnect chunk lazily loads three packages the map doesn't cover yet: `@reown/appkit`, `@reown/appkit-adapter-ethers` and `@reown/appkit/networks`.

**Your steps:** check https://www.npmjs.com/package/@human.tech/waap-sdk. Then answer `approved 2.4.2` or give your concerns. Per D-19, the missing licence holds the connector back from drupal.org, not from being built; you ask human.tech for a GPL-compatible licence.

### Gate 2: the Reown project ID

`.ddev/.env` is gitignored (`.gitignore` line 36) and doesn't exist yet. The DDEV address is **https://fresh3.ddev.site**.

1. Sign in at https://cloud.reown.com and create a project named "LocalNodes".
2. Add these to its domain allowlist: `https://fresh3.ddev.site`, `https://*.localnodes.xyz`, and `http://127.0.0.1:8765` (use `http://localhost:8765` if Reown rejects the IP form).
3. Paste the Project ID, or say `skip-wallet`. The executor then writes it only to `.ddev/.env`, never to a tracked file.

The downloads behind these facts are in my session scratchpad (`/private/tmp/claude-501/-Users-proofoftom-Code-os-decoupled-fresh3/779a80c1-18c4-4369-97a2-404d52bac4b4/scratchpad/waap/`). Nothing downloaded was run.
