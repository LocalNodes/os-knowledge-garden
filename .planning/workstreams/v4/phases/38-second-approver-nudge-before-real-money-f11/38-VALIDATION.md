---
phase: "38"
slug: "second-approver-nudge-before-real-money-f11"
# status lifecycle: draft (seeded by plan-phase) → validated (set by validate-phase §6)
status: draft
nyquist_compliant: false
wave_0_complete: false
created: "2026-11-24"
---

# Phase 38 — Validation Strategy

> Per-phase validation contract for feedback sampling during execution. Source: `38-RESEARCH.md` § Validation Architecture.

---

## Test Infrastructure

| Property | Value |
|----------|-------|
| **Framework** | PHPUnit 9.6 (Drupal KernelTestBase; Unit guards) through `scripts/run-phpunit.sh` |
| **Config file** | Drupal core `phpunit.xml.dist` (script fallback) |
| **Quick run command** | `DDEV_NETWORK=ddev-ln-p38-approver-nudge_default DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.5-ln-p38-approver-nudge-built PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 timeout -k 10s 900 bash scripts/run-phpunit.sh --filter <ClassName> html/modules/contrib/group_treasury` (from the worktree root) |
| **Full suite command** | The quick command once per class in the regression list below, one at a time, never in parallel |
| **Estimated runtime** | ~60 s per kernel class; seconds per unit guard |

Machine rule (chief, 11-24): before each run check `uptime`; if the 1-minute load is above 10, wait and retry every 5 minutes; one test process at a time; `free -g` ≥ 6 GB available.

---

## Sampling Rate

- **After every task commit:** the new or edited class for that task, plus `PageTitlesTest`, `CopyRulesTest`, `NoMockNoLiteralTest` when the task adds strings, forms or YAML.
- **After every plan wave:** every regression class, sequentially.
- **Before `/gsd-verify-work`:** the full list green on the same module ref.
- **Max feedback latency:** ~90 s per class.

---

## Per-Task Verification Map

| Ref | Behavior | Test Type | Class | File Exists | Status |
|-----|----------|-----------|-------|-------------|--------|
| S1 | Manager sees nudge on a 1-owner fund (fresh and last-known); member never; 2 owners none; `enabled: false` none; set-up and unknown-network states none; no banned words; no `btn-primary`; link from config candidates, text-only fallback | Kernel | `ApproverNudgeCardTest` (new) | ❌ W0 | ⬜ pending |
| S2 | "Not now" (in both the ask and the waiting state) stores per person per fund, invalidates the tag, redirects to the fund tab; other managers and a new fund still nudge; a member's submit stores nothing | Kernel | `ApproverNudgeDismissTest` (new) | ❌ W0 | ⬜ pending |
| S3 | Pending add-owner change: waiting wording + link to the change; replaced change and swap show the plain nudge; checksummed vs lowercase owners; no RPC | Kernel | `ApproverNudgeCardTest` | ❌ W0 | ⬜ pending |
| S1/S3 | Cache metadata grows (dismissal tag, `safe_transaction_list`, `user.group_permissions`), max-age unchanged | Kernel | `TreasuryTabRenderTest` (extend) | ✅ | ⬜ pending |
| S4 | Non-test network: notice on create form, wizard step and link form; forms still submit; test-only registry shows none | Kernel | `TreasuryCreateFormTest`, `TreasuryLinkFormTest` (extend) | ✅ | ⬜ pending |
| S5 | No "several organizers" claim anywhere; guard proven to fire on a planted violation | Unit | `NoVoteClaimCopyTest` (new) | ❌ W0 | ⬜ pending |
| S5 | Updated pins for the D-11 sentence | Kernel + e2e text | `TreasuryTabRenderTest`, `TreasuryCreateFormTest`, `TreasuryLinkFormTest`, `tests/e2e/helpers/treasury.ts` | ✅ | ⬜ pending |
| S5 | Web3 off inert | Static grep | only `localnodes_web3` depends on `group_treasury`; entrypoint enables it only when `WEB3_ENABLED=true` | n/a | ⬜ pending |

*Status: ⬜ pending · ✅ green · ❌ red · ⚠️ flaky*

Regression list: `TreasuryTabRenderTest`, `TreasuryRefreshTest`, `TreasuryStatesTest`, `TreasuryBalancesTest`, `TreasuryReadStateTest`, `TreasuryPaymentsTest`, `TreasuryUnlinkTest`, `NetworkNameVisibilityTest`, `SafeAppLinkTest`, `TreasuryCreateFormTest`, `TreasuryLinkFormTest`, `SocialGroupTreasuryInstallTest`, `MembershipChangeNonceTest`, `CopyRulesTest`, `NoMockNoLiteralTest`, `PageTitlesTest`, `RouteMethodsGuardTest`, plus the three new classes.

---

## Wave 0 Requirements

- [ ] `repos/group_treasury/tests/src/Kernel/ApproverNudgeCardTest.php` — S1, S3
- [ ] `repos/group_treasury/tests/src/Kernel/ApproverNudgeDismissTest.php` — S2
- [ ] `repos/group_treasury/tests/src/Unit/Guard/NoVoteClaimCopyTest.php` — S5, with a planted-violation proof
- [ ] Kernel helpers for a pending add-owner change and a manager viewer

---

## Manual-Only Verifications

| Behavior | Requirement | Why Manual | Test Instructions |
|----------|-------------|------------|-------------------|
| Look of the nudge on the real fund tab | F11 / H6 | Look and flow is the owner's; kernel tests check markup, not appearance | Optional screenshot on the lane site for the owner's later eye; not a gate |

---

## Validation Sign-Off

- [ ] All tasks have `<automated>` verify or Wave 0 dependencies
- [ ] Sampling continuity: no 3 consecutive tasks without automated verify
- [ ] Wave 0 covers all MISSING references
- [ ] No watch-mode flags
- [ ] Feedback latency < 120 s
- [ ] `nyquist_compliant: true` set in frontmatter

**Approval:** pending
