---
phase: "20"
slug: "production-baseline"
# status lifecycle: draft (seeded by plan-phase) → validated (set by validate-phase §6)
# audit-milestone §5.5 distinguishes NOT-VALIDATED (draft) from PARTIAL (validated + nyquist_compliant: false) (#2117)
status: draft
nyquist_compliant: false
wave_0_complete: false
created: "2026-11-03"
---

# Phase 20 — Validation Strategy

> Per-phase validation contract for feedback sampling during execution.
> Source: `20-RESEARCH.md` § Validation Architecture.

---

## Test Infrastructure

| Property | Value |
|----------|-------|
| **Framework** | Shell checks (curl / jq / gh / git / grep) plus the smoke script. No PHPUnit (ops phase) |
| **Config file** | none. Wave 0 creates `scripts/ops/smoke-instance.sh` |
| **Quick run command** | `bash scripts/ops/smoke-instance.sh <host> --no-chat` |
| **Full suite command** | `bash scripts/ops/smoke-instance.sh <host>` per instance touched, plus the registry digest compare snippet |
| **Estimated runtime** | ~30 seconds per instance (chatbot step dominates) |

---

## Sampling Rate

- **After every task commit:** run the specific check for that task's target (table below)
- **After every plan wave:** full smoke on every instance touched so far
- **Before `/gsd-verify-work`:** every row below green
- **Max feedback latency:** 60 seconds

---

## Per-Task Verification Map

Task IDs are filled in by the planner. Requirement-level map:

| Req / SC | Behavior | Test Type | Automated Command | Fails when | Status |
|----------|----------|-----------|-------------------|------------|--------|
| OPS-01 / SC1 | OPS-DIAGNOSIS.md has all sections + inventory rows for all 6 apps | doc check | section + app-name grep loop over `OPS-DIAGNOSIS.md` (see RESEARCH) | any `MISSING` line | ⬜ pending |
| OPS-01 | app.localnodes.xyz explained | probe | `curl -sS https://app.localnodes.xyz/` vs `curl -sS https://zzz-nope.localnodes.xyz/` + Coolify domain records | diagnosis claims a cause the probes contradict | ⬜ pending |
| OPS-01 | VPS capacity recorded | doc check | `grep -E 'nproc\|available\|Avail' OPS-DIAGNOSIS.md` | no numbers present | ⬜ pending |
| SC2 | Cascadia running image recorded and compared with main | doc + registry | registry compare snippet + `grep -E 'sha256:[0-9a-f]{64}'` and a 40-hex revision in OPS-DIAGNOSIS.md | no digest/revision for Cascadia | ⬜ pending |
| OPS-02 / SC3 | staging on the pinned main image passes smoke | smoke | `bash scripts/ops/smoke-instance.sh <staging-host>` | non-zero exit or any `FAIL` line; recorded revision ≠ chosen sha | ⬜ pending |
| OPS-02 | staging created only with approval | doc check | `grep -iE 'staging.*(Tom\|checkpoint)'` in Action log | create row without approval | ⬜ pending |
| SC4 / OPS-03 | Cascadia on verified image after OK | smoke + identity | `bash scripts/ops/smoke-instance.sh cascadia.localnodes.xyz` | non-zero exit, or revision ≠ staging's | ⬜ pending |
| SC4 | every boot/deploy logged with time + approval | doc check | awk over Action log rows for empty approval column | any `NO APPROVAL:` output | ⬜ pending |
| Boulder | boots and serves its demo | smoke | `bash scripts/ops/smoke-instance.sh boulder.localnodes.xyz solstice "Summer Solstice Gathering"` | non-zero exit | ⬜ pending |

*Status: ⬜ pending · ✅ green · ❌ red · ⚠️ flaky*

---

## Wave 0 Requirements

- [ ] `scripts/ops/smoke-instance.sh` — dry-run against Cascadia with `--no-chat` (read-only)
- [ ] `OPS-DIAGNOSIS.md` skeleton committed before any infrastructure action
- [ ] Coolify version + app domain snapshot (main session, Coolify MCP)

---

## Manual-Only Verifications

| Behavior | Requirement | Why Manual | Test Instructions |
|----------|-------------|------------|-------------------|
| Tom's approval for staging domain/creation, Cascadia path, and each retirement | OPS-02, OPS-03 | Human decision; cannot be automated | Blocking-human checkpoint; approval text quoted in the Action log |
| VPS capacity / running-image digest | OPS-01, SC2 | Needs server access (SSH host or Coolify terminal) not available to Bash-only agents | Main session runs the read-only commands; numbers pasted into OPS-DIAGNOSIS.md |

---

## Validation Sign-Off

- [ ] All tasks have `<automated>` verify or Wave 0 dependencies
- [ ] Sampling continuity: no 3 consecutive tasks without automated verify
- [ ] Wave 0 covers all MISSING references
- [ ] No watch-mode flags
- [ ] Feedback latency < 60s
- [ ] `nyquist_compliant: true` set in frontmatter

**Approval:** pending
