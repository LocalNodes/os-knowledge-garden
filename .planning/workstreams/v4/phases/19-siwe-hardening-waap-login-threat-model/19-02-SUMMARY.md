---
phase: 19-siwe-hardening-waap-login-threat-model
plan: 02
subsystem: auth
tags: [waap, human-tech, import-map, sri, subresource-integrity, jsdelivr, walletconnect, reown, spike, agent-browser, cdp]
status: complete

requires: []
provides:
  - "Approved pin: @human.tech/waap-sdk 2.4.2 (Tom approved 2.4.2), CDN-only, never npm-installed"
  - "Reown/WalletConnect project ID stored only in gitignored .ddev/.env (WALLETCONNECT_PROJECT_ID) with WAAP_ENVIRONMENT=staging; value in no tracked file"
  - "19-WAAP-SPIKE.md: exact six-module URL list + sha384 (recomputed 2026-11-04), Graph verdict: evm, SRI enforcement: enforced, SRI transitive: enforced, Wallet verdict: fallback-siwe-button, per-run evidence blocks"
  - "spike/waap-importmap.html (passing import map), spike/waap-importmap-badsri.html (entry negative control), spike/waap-importmap-badsri-chunk.html (relative-chunk negative control), spike/screenshots/*.png"
affects: [19-07, 19-09, 19-10, 19-12]

actuals:
  tokens: 7800
  tasks: 3
  commits: 2
plan_head_before: 9e592ab7f2c0c0772bb98808675959fc69c6545d
plan_head_after: 0c93ba940f8dab79d944a6bacf98e9bef15add7a

tech-stack:
  added: []
  patterns:
    - "Import map with an integrity entry per module URL, keyed by the browser's absolute resolved URL; relative chunks are covered even though they never pass through `imports`"
    - "SRI failures surface as browser Log entries (CDP Log.entryAdded, source=security), not console API calls; capture them over CDP"
    - "Secrets for browser runs are passed only in the URL query string and every tool output is piped through a redaction sed"

key-files:
  created:
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/spike/waap-importmap.html
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/spike/waap-importmap-badsri.html
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/spike/waap-importmap-badsri-chunk.html
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/spike/screenshots/run-a-email-social.png
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/spike/screenshots/run-b-wallet-modal.png
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/spike/screenshots/run-b-walletconnect-click.png
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/spike/screenshots/run-b-localhost-browser-wallet.png
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/spike/screenshots/run-c-badsri-entry.png
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/spike/screenshots/run-d-badsri-chunk.png
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-WAAP-SPIKE.md
  modified: []

key-decisions:
  - "WaaP SDK pinned at exactly 2.4.2 (Tom approved at the blocking-human legitimacy gate); licence still empty, so per D-19 the connector is held from drupal.org until human.tech grants a GPL-compatible licence"
  - "Graph verdict: evm. The /evm entry's login() opens the full WaaP Sign On chooser modal (A13 confirmed); the root index.mjs graph is not needed. 19-09 maps 3 imports and 6 integrity entries"
  - "Wallet verdict: fallback-siwe-button. With a Reown ID the modal shows Browser Wallet + WalletConnect, but WalletConnect lazily imports @reown/appkit, an unbundled graph (~10 packages, 43 ESM files in appkit alone, bare viem/valtio/@walletconnect imports) that the import map can't pin. 19-09 keeps authenticationMethods=['email','social'] and the existing siwe_login wallet button stays beside the WaaP button (D-10)"
  - "SRI enforced for both the entry and a relative transitive chunk on HeadlessChrome 154; browser floor (Chrome 127 / Firefox 138 / Safari 18-18.4) goes to THREAT-MODEL.md as a note"

metrics:
  duration: "~70 min (Task 3 session); Tasks 1-2 were human gates cleared between sessions"
  completed: 2026-11-04
---

# Phase 19 Plan 02: WaaP gates and import-map SRI spike Summary

**The pinned @human.tech/waap-sdk 2.4.2 `/evm` graph (six modules) loads through an import map with an integrity entry for every module. It opens WaaP's staging "Sign On" modal. Chrome 154 blocks it when the entry hash or a relative chunk's hash is wrong. The WalletConnect wallet path can't be pinned, so the SIWE wallet button stays.**

## Human gates (Tasks 1 and 2)

- **Task 1, package legitimacy (blocking-human):** Tom approved version **2.4.2**. The pin is `@human.tech/waap-sdk@2.4.2`. Its npm maintainers are on holonym.id and it's published through GitHub Actions trusted publishing. The licence field is empty and the source repo is private. Per D-19, human.tech must grant a GPL-compatible licence before the connector goes on drupal.org; that doesn't block the phase. The facts Tom saw are in `19-WAITING-FOR-TOM.md` under "Gate facts".
- **Task 2, Reown project ID (D-20):** Tom supplied a Reown/WalletConnect project ID. The orchestrator appended `WALLETCONNECT_PROJECT_ID=<id>` and `WAAP_ENVIRONMENT=staging` to `.ddev/.env`. The ID is stored there and its value is not recorded anywhere else. Verification: `git check-ignore .ddev/.env` exits 0, and `git grep` for the ID returns nothing. The `grep -c '^WALLETCONNECT_PROJECT_ID=.' .ddev/.env` count couldn't be run, because a secret-read guard blocks any read of `.ddev/.env`. That the variable is in the file therefore rests on the orchestrator's report that it appended it. Run (b) used the ID from the orchestrator's message, passed only in the browser URL, not from a file read.

## Task 3: the spike

| Run | Page | Result |
|---|---|---|
| (a) email/social | `waap-importmap.html` | PASS: no resolution or integrity errors; `#waap-wallet-iframe` at `https://staging.waap.xyz/iframe` shows the Sign On modal |
| (b) wallet, `?wc=<WC_ID>` | same page, on `127.0.0.1:8765` and `localhost:8765` | The modal shows Browser Wallet + WalletConnect. WalletConnect fails with `Failed to resolve module specifier '@reown/appkit'`. Browser Wallet resolves `injected` with no extra modules (no extension in the test browser, so accounts are `[]`) |
| (c) wrong entry hash | `waap-importmap-badsri.html` | BLOCKED: `Failed to find a valid digest in the 'integrity' attribute for resource '.../evm.mjs'`; 0 WaaP iframes |
| (d) wrong chunk hash | `waap-importmap-badsri-chunk.html` | BLOCKED: same error for `.../evm-dDrPUbNZ.mjs` (keyed by its absolute URL); 0 WaaP iframes |

Verdict lines (as written in 19-WAAP-SPIKE.md):

- `Graph verdict: evm`
- `SRI enforcement: enforced (HeadlessChrome 154.0.0.0)`
- `SRI transitive: enforced (HeadlessChrome 154.0.0.0)`
- `Wallet verdict: fallback-siwe-button`

**A4** holds: eventemitter3 stands in for `events`. **A5:** staging rendered the modal on both dev origins without rejecting either; a completed login is still untested and belongs to 19-10's UAT. **A6:** only partly settled; see 19-WAAP-SPIKE.md. **A13:** confirmed.

**Reown allowlist:** no Reown network call was ever made. The WalletConnect path fails on module resolution first. So the allowlist didn't affect the verdict, and nothing is pending on Tom for it.

All four `<automated>` verifies pass.

## Task Commits

1. **Task 1:** human gate, no commit
2. **Task 2:** human gate. The env vars are in the gitignored `.ddev/.env` (written by the orchestrator), so there's no commit.
3. **Task 3:** `0c93ba9` spike(19): WaaP import-map SRI loader (A13, D-09)

`commits: 2` is measured as `git rev-list --count` from the ledger base. One of the two, `55cbdff` ("docs(19): close re-verified windows after DDEV came fully up"), was made by another session on main during this run and isn't this plan's.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] SRI errors were invisible to `agent-browser console`**
- **Found during:** Task 3, run (c)
- **Issue:** Chrome reports import-map integrity failures as browser log entries (`Log.entryAdded`, source `security`), not console API calls. `agent-browser console` showed only a generic `[object Event]`, which isn't enough evidence for the verdict.
- **Fix:** a small scratchpad Node script attached to the agent-browser session over its CDP URL. It enabled Log, Runtime and Network, disabled the cache, navigated, and clicked Sign in. Runs (a), (c) and (d) were recorded this way. The script wasn't committed; the method is described in 19-WAAP-SPIKE.md.
- **Files modified:** none in the repo

**2. [Rule 2 - Evidence durability] Screenshots committed under `spike/screenshots/`**
- The plan listed four files to commit. The six screenshots that 19-WAAP-SPIKE.md references were committed too, so 19-07, 19-09 and 19-12 can see them. A scratchpad path wouldn't last.

**3. [Rule 1 - Verify conflict] Verdict lines appear once**
- The first draft repeated the four verdict lines in a summary paragraph, which would have broken the "exactly one `Graph verdict:` line" and "exactly one `SRI transitive:` line" verifies. They're now written once each, and the summary paragraph only paraphrases them.

**4. [Process] STATE.md left uncommitted**
- `.planning/workstreams/v4/STATE.md` holds a concurrent Phase 22 session's uncommitted edits (current focus, Phase 22 position) alongside this plan's tool updates (metric row, `completed_plans`, `state_head`). Committing it would have put another session's state into a 19-02 commit. So the final docs commit covers only this SUMMARY and `.planning/workstreams/v4/ROADMAP.md`, and STATE.md stays in the working tree for the orchestrator to reconcile. `state.add-decision` and `state.record-session` were skipped for the same reason; the decisions are in `key-decisions` above. `state.advance-plan` rewrites the body `Plan: N of M` line, and that line now reads `Plan: 2 of 30` for Phase 22. It may have been bumped by one by this run.
- WAAP-01 was **not** marked complete in REQUIREMENTS.md. The spike proves the loader, but a member logging in with email or social through WaaP is 19-09 and 19-10's job.

## Known Stubs

None. The spike pages are standalone test artifacts, not product code.

## Threat Flags

None beyond the plan's threat register. Run (b) observed third-party origins inside the WaaP iframe (`eu-assets.i.posthog.com`, `vercel.live`, `auth-server.azure-staging.silk-protector.com`). They're listed in 19-WAAP-SPIKE.md for 19-07 under T-19-06, an existing transferred threat.

## Next

19-07 (threat model) can take the SRI, browser-floor and iframe-origin findings. 19-09 builds `siwe_login_waap` from the six-entry import map with `authenticationMethods=['email','social']` and keeps the siwe_login wallet button beside it.

## Self-Check: PASSED

- All three spike pages, 19-WAAP-SPIKE.md and this SUMMARY exist on disk
- Commit 0c93ba9 is an ancestor of HEAD
- All four Task 3 `<automated>` verifies pass; `git grep` and a phase-dir `grep -rn` for the Reown ID return nothing
