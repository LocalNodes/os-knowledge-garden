---
phase: 19
plan: 12
status: complete
requirements-completed: [SEC-01]
completed: 2026-11-05
key-decisions:
  - "Tom accepted TM-57 and confirmed all 14 orchestrator-proposed accepts, the TM-14 ruling, the TM-35 deferral and the TM-55/TM-56 rulings (2026-11-05)"
  - "Every accepted risk carries a Revisit trigger (Tom asked whether we'd circle back)"
  - "Option B (Tom): the threat model and its evidence docs live in docs/security/, the single source; the .planning copies are pointer stubs"
  - "Task 3 became a PR from origin/main (#39), because local main had diverged from origin; the D-16 gate checks docs/security/ instead of .planning/"
---

# 19-12 Summary: threat model reconciled, decided and published

## Task 1: reconcile (executor; commits de21cd1, 05df61c)

THREAT-MODEL.md now matches what was built and released:
- the beta5 and beta6 tags;
- the evidence each "pending" marker was waiting for;
- TM-15 (stray tag deleted) and TM-16 (no validator fixes in 19-10);
- the WaaP rows, against waap-connector tests and the Brave UAT;
- TM-55 (mitigated, 73f0490) and TM-56 (fixed on the unshipped waap-connector branch), moved to an as-built addendum;
- a new accept candidate, TM-57.

Verify blocks were all rc=0 (0 pending markers, STRIDE 6/6, every cited test found). The siwe_login suite passed at 241 tests, 1 skipped; siwe_login_waap passed 34/34.

## Task 2: Tom's decisions (commit 6cb4f5c, then 8ddffb0)

Tom's decision, 2026-11-05, relayed by the orchestrator: he chose A for TM-57 and confirmed all.
- TM-57 is accepted.
- The 14 accepts, TM-14 and TM-35 carry "Tom Cox, 2026-11-05". TM-55 and TM-56 carry "Confirmed by: Tom Cox, 2026-11-05".
- Every accepted row names its Revisit trigger. TM-24 is planned as a siwe_login beta7 follow-up; TM-38 and TM-39 go to Phase 21.
- 0 PENDING rows remain.

## Task 3: publish and the D-16 gate

Deviation from the plan, by Tom's choice: local main can't be pushed (about 320 commits ahead of origin/main and 61 behind), so the docs went to origin through PR #39 instead. They moved to `docs/security/`:

| Public file | Was |
|---|---|
| `THREAT-MODEL.md` | `.planning/THREAT-MODEL.md` |
| `siwe-release-gate.md` | `19-RELEASE-GATE.md` |
| `waap-uat.md` | `19-WAAP-UAT.md` |
| `followups.md` | `19-FOLLOWUPS.md` |

- Links are relative. The member wallet address is shortened. The secrets grep was clean.
- #39 merged as `39828bc`.
- Gate run on 2026-11-05: the blob URL returns 200, the four raw files are byte-identical to fresh3's `docs/security/`, and there are 0 PENDING rows. **Passed.**

## Open

- The released module READMEs still link to `.planning/THREAT-MODEL.md`, which returns 404:
  - siwe_login: fixed on the local beta7 branch, together with TM-24 flood control;
  - safe_smart_accounts and group_treasury: in Phase 21's first tagged releases (21-31).
- Before waap-connector ships, Tom still has to check WaaP in Brave with wallet extensions on.
- The allowed-to-fail lint jobs (phpcs, cspell, eslint, stylelint) still need triage.
