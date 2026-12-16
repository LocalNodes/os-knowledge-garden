---
phase: 19-siwe-hardening-waap-login-threat-model
plan: 07
subsystem: security
tags: [threat-model, stride, sec-01, safe, group-treasury, waap, sri, drupal-org]
status: complete

requires:
  - phase: 19-02
    provides: "WaaP spike verdicts (graph evm, SRI enforced incl. transitive, wallet fallback-siwe-button, browser floor)"
  - phase: 19-05
    provides: "siwe_login ethers SRI pattern, fixed error strings, contract-wallet fail-closed"
  - phase: 19-06
    provides: "RecoveryPathTest, EnsHandoffTest, EmailClashLinkTest, AccountLinkTest, BareAddressLoginTest results"
  - phase: 19-13
    provides: "OnboardingStageTest, HandoffStoreTest, BindingWriterLockTest results"
provides:
  - ".planning/THREAT-MODEL.md: STRIDE model of siwe_login, safe_smart_accounts, group_treasury and the WaaP integration (TM-01 to TM-54), every accept row decided"
  - "safe_smart_accounts 1.0.x: ethers pinned to 6.16.0 with SRI (TM-37), pushed to drupal.org"
  - "README Security sections in safe_smart_accounts (pushed) and group_treasury (committed; push needs Tom)"
  - "DDEV runs the safe_smart_accounts and group_treasury clones through contrib symlinks"
affects: [19-08, 19-11, 19-12, phase-21-real-safe-reads, phase-22, phase-23]

actuals:
  tokens: 14400
  tasks: 3
  commits: 27
plan_head_before: 3b3532d6eb423cdf6b47206040a2e5a8d80e8f51
plan_head_after: 2239be308f6f1b35669821f53843e35c025effda

tech-stack:
  added: []
  patterns:
    - "External CDN library in libraries.yml: exact version + sha384 integrity + crossorigin anonymous, browser-proven with a one-character negative control"
    - "Owned drupal.org modules run in DDEV through html/modules/contrib/<m> -> ../../../repos/<m> symlinks; composer copies parked in repos/.<m>-composer-copy"

key-files:
  created:
    - .planning/THREAT-MODEL.md
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/browser-verify/tm37-a-create.png
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/browser-verify/tm37-b-manage.png
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/browser-verify/tm37-c-treasury.png
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/browser-verify/tm37-d-badsri-create.png
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/browser-verify/tm37-e-restored-create.png
  modified:
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-BROWSER-VERIFY.md
    - repos/safe_smart_accounts/safe_smart_accounts.libraries.yml
    - repos/safe_smart_accounts/README.md
    - repos/group_treasury/README.md

key-decisions:
  - "15 candidate accept rows decided by the orchestrator on Tom's behalf, 2026-11-04 (Tom to confirm); only D-17 (TM-34) carries Tom's own stamp"
  - "TM-35 (one Safe signer can forge Drupal's signer list, threshold and executed status) deferred to Phase 21 Real Safe Reads, not accepted"
  - "TM-37 mitigated in Phase 19 by pinning safe_smart_accounts' ethers to 6.16.0 with SRI (not vendored); protocol-kit bundle provenance and sha384 recorded in the README"
  - "Evidence from 19-06 and 19-13 is cited with recorded results instead of 'pending' markers, since both ran before this plan"

patterns-established:
  - "CDP capture (Log/Runtime/Network) for SRI verdicts, because agent-browser console misses browser security log entries"

requirements-completed: [SEC-01]

coverage:
  - id: D1
    description: "THREAT-MODEL.md: four components, six STRIDE categories each, unique ordered TM IDs, sandbox waap_login finding, TEE custody, SDK SRI, D-19 hold, conditional WaaP liveness row citing RecoveryPathTest"
    requirement: SEC-01
    verification:
      - kind: other
        ref: "Task 1 <automated> gates (component count, STRIDE per component, TM ID definition/order/reference, RecoveryPathTest and @ethereum.local)"
        status: pass
  - id: D2
    description: "No PENDING remains; every accept row carries a stamp (Tom's for D-17, the orchestrator's for the other 15)"
    requirement: SEC-01
    verification:
      - kind: other
        ref: "Task 3 gate adapted to the orchestrator stamp (the plan's literal 'Accepted by: Tom Cox' grep fails by instruction)"
        status: pass
  - id: D3
    description: "safe_smart_accounts ethers pinned with SRI; loads and works on create, manage and treasury pages; a corrupted hash is blocked"
    requirement: SEC-01
    verification:
      - kind: automated_ui
        ref: "19-BROWSER-VERIFY.md 'safe_smart_accounts TM-37 browser check', runs a-e, browser-verify/tm37-*.png"
        status: pass
  - id: D4
    description: "README Security sections with the THREAT-MODEL URL in both module READMEs; pushed for safe_smart_accounts"
    requirement: SEC-01
    verification:
      - kind: other
        ref: "grep os-knowledge-garden/blob/main/.planning/THREAT-MODEL.md in both READMEs = 1; ls-remote safe_smart_accounts refs/heads/1.0.x = 9cb8e81 = local HEAD; group_treasury push pending (Tom)"
        status: pass

duration: "~4h wall clock (Task 1 + checkpoint wait + Task 3)"
completed: 2026-11-04
---

# Phase 19 Plan 07: Web3 threat model (SEC-01) Summary

**A STRIDE threat model of siwe_login, safe_smart_accounts, group_treasury and the WaaP integration (54 threats, each with a disposition), plus an SRI pin on safe_smart_accounts' ethers, browser-proven and pushed to drupal.org.**

## Accomplishments

- **THREAT-MODEL.md** (fresh3 `.planning/`) contains:
  - assets, trust boundaries and entry points, read from each module's routing file;
  - four component sections, each naming all six STRIDE categories, with threats TM-01 to TM-54.
- The model includes:
  - the sandbox `waap_login` finding;
  - WaaP's TEE/2PC key custody (transferred to human.tech);
  - the 19-02 SRI verdicts and the browser floor;
  - the D-19 licence hold;
  - a conditional WaaP liveness row backed by `RecoveryPathTest`.
- **Decisions stamped (D-15):**
  - TM-34 (D-17) keeps Tom's 2026-11-03 stamp.
  - The 15 other accept rows read "Decided by: orchestrator on Tom's behalf, 2026-11-04 (Tom to confirm)" with their reasons: TM-08, 12, 14, 22, 23, 24, 26, 28, 36, 38, 39, 42, 43, 49, 52.
  - TM-35 is `mitigate later` (Phase 21 Real Safe Reads) and listed under Open items.
  - TM-37 is `mitigate`.
- **TM-37 fix:**
  - safe_smart_accounts 1.0.x commit `0333ae9` pins `ethers@6.16.0` with `sha384-id0TslbJ…CD0V` and `crossorigin: anonymous`, the same hash as siwe_login, recomputed this session.
  - A grep of both Safe modules found no other CDN load.
  - The approach is pinning, not vendoring: the library shape takes `attributes` directly, so SRI fit without trouble.
  - The README records the protocol-kit bundle's provenance and hashes: `@safe-global/protocol-kit ^5.0.4`, esbuild, `f6c2691`, `sha384-iIcR…gUK`.
- **DDEV now runs the clones.**
  - `html/modules/contrib/{safe_smart_accounts,group_treasury}` are symlinks into `repos/`.
  - The composer copies were parked in `repos/.<m>-composer-copy`. Apart from `.git` they were byte-identical to the clones, so there was no material difference.
  - `updb` reported no pending updates, and `cr` succeeded.
- **Browser check: PASS** (agent-browser session `safe-verify`, closed afterwards). On the create (uid 3), manage (uid 2) and group treasury (uid 2) pages:
  - ethers 6.16.0 loaded with integrity, and `ethers.getAddress` worked;
  - `window.Safe` was present and the Safe behaviours attached;
  - there were no SRI or console errors.
- **Negative control:** with one hash character changed, Chrome logged "Failed to find a valid digest … The resource has been blocked" and `window.ethers` was undefined. The hash was restored and re-verified.
- **READMEs:** `## Security` sections link the THREAT-MODEL URL. safe_smart_accounts `9cb8e81` and group_treasury `57f1b62` are committed in their clones.
- **Push:**
  - safe_smart_accounts: `refs/heads/1.0.x` pushed (`f5593a6..9cb8e81`); `ls-remote` shows `9cb8e81` for HEAD and 1.0.x, and 0 tags.
  - group_treasury: the push was denied by the permission system and is waiting for Tom (see Tom gates).

## Task Commits

| Task | Repo | Commit | Message |
|---|---|---|---|
| 1 | fresh3 | `d5e79a5` | docs(19): draft web3 threat model (SEC-01) |
| 2 | — | — | checkpoint:decision (answered by the orchestrator on Tom's behalf) |
| 3 | safe_smart_accounts | `0333ae9` | fix: pin ethers to 6.16.0 with Subresource Integrity |
| 3 | fresh3 | `355b475` | docs(19-07): browser check of safe_smart_accounts ethers SRI (TM-37) |
| 3 | safe_smart_accounts | `9cb8e81` | docs: add Security section linking the LocalNodes threat model (pushed) |
| 3 | group_treasury | `57f1b62` | docs: add Security section linking the LocalNodes threat model (not pushed) |
| 3 | fresh3 | `2239be3` | docs(19): record accepted-risk decisions (D-15) |

`commits: 27` is the ledger measurement (`git rev-list --count 3b3532d..2239be3`). main is shared, and 24 of those commits came from concurrent Phase 20/22 sessions. This plan's fresh3 commits are `d5e79a5`, `355b475` and `2239be3`, plus the metadata commit. Clone commits aren't counted by the ledger.

## Deviations from Plan

1. **[Coordinator instruction] Stamp wording.**
   - The orchestrator decided the accept rows on Tom's behalf, so they read "Decided by: orchestrator on Tom's behalf, 2026-11-04 (Tom to confirm)", not "Accepted by: Tom Cox".
   - So the plan's literal Task 3 gate (accept rows must contain "Accepted by: Tom Cox, YYYY-MM-DD") fails for those 15 rows on purpose.
   - The adapted gate passes: no PENDING remains, and every accept row carries one of the two stamps.
2. **[Coordinator instruction] TM-37 became an in-phase fix.**
   - This added the libraries.yml change, the DDEV symlink switch, the browser check and the negative control.
   - TM-35 got the new `mitigate later` disposition, outside the plan's mitigate/accept/transfer vocabulary.
3. **[Rule 1 - honesty] Recorded results instead of pending markers.** Evidence from 19-06 and 19-13 is cited with their recorded results rather than "pending 19-06/19-13", because both plans completed before this one. Only pending 19-09 (3), 19-10 (1) and 19-11 (2) remain, for 19-12.
4. **[Rule 2] Threats beyond the plan's list.** The model adds threats found by reading the clones:
   - TM-35: signer forgery and the forged execute/config mirror;
   - TM-36: client-trusted deployment reports;
   - TM-39: exception text in Safe 500 responses;
   - TM-42: stub role subscribers;
   - TM-43: duplicate proposal nonce;
   - TM-44: Safe Transaction Service trust.
5. **[Rule 3] Mutagen was paused for every project.**
   - `ddev mutagen sync` couldn't propagate the symlinks, so I resumed only the fresh3 session (`mutagen sync resume fresh3`). The other projects' sessions, including eviltickets, were left paused.
   - On resume, container-side `composer.json` / `composer.lock` changes from another session synced to the host. Phase 22-03 then committed them as `f1fe0f6` (symfony/http-client, fivefilters/readability.php). This plan never touched composer files.
6. **[Rule 3] Dev-DB fixtures.**
   - The treasury page needed the `group_safe_account:safe_account` relationship type on `flexible_group`. That is the README's manual install step, done with drush.
   - I seeded Safe account 3 (with config `safe_3`) and group 1 ("TM-37 check group"). They are left in the dev DB.

## Issues / Deferred

- **Pre-existing bug: proposals can't be saved.**
  - `safe_smart_accounts_schema()` creates `safe_transaction` in `hook_schema()` without the `description` column, which `SafeTransaction` defines as a base field.
  - On this dev DB (schema 9003) every proposal save fails with `Unknown column 'description'`, while core reports the entity definitions "Up to date".
  - A fresh install likely has the same bug. Logged for the Safe phases; not fixed here.
  - Because of it, the transaction view page wasn't opened. It uses the same `transaction_manager` library as the manage page, which was covered.
- Neither Safe module has a `tests/` directory, so there was no PHPUnit suite to run.
- **Gap between READMEs:** the group_treasury README now links the threat model locally, but drupal.org won't show it until the push lands.

## Tom gates

1. **Push group_treasury.** `git -C repos/group_treasury push origin 1.0.x` was denied by the Claude Code permission classifier ("Create Public Surface"). The safe_smart_accounts push a moment earlier went through. The dry-run succeeded (`80ee45e..57f1b62`). Commit `57f1b62` is waiting in the clone; push only `refs/heads/1.0.x`, with no tags (the remote has none).
2. **Confirm the 15 orchestrator-decided accepted risks and the TM-35 deferral.** Stamps reading "(Tom to confirm)" should become "Accepted by: Tom Cox, <date>" once Tom confirms.

## Self-Check: PASSED

- `.planning/THREAT-MODEL.md`, `19-BROWSER-VERIFY.md` and `browser-verify/tm37-{a,b,c,d,e}*.png` exist.
- `d5e79a5`, `355b475` and `2239be3` are ancestors of fresh3 HEAD.
- `0333ae9` and `9cb8e81` are in safe_smart_accounts and on origin/1.0.x.
- `57f1b62` is in group_treasury, local only.
