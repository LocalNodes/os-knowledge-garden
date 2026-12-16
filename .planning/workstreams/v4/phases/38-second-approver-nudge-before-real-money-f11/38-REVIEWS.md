# Phase 38 — Plan review (two reviewers, one round)

<!-- gsd:plan-revision-conflicts:begin -->
<!-- gsd:plan-revision-conflicts:end -->

**Ref read:** `cd6e0e0d` (base `b4299b43`). Brief: `~/Code/localnodes/lead-handoff/chief/review-requests/p38-approver-nudge/BRIEF.md`.

| Reviewer | How run | Verdict |
|---|---|---|
| Codex | directly by the lane, `codex exec --sandbox read-only` | 1 HIGH, 2 MEDIUM, 0 LOW |
| Gemini (Neon, through agy) | by the chief through Orca (a headless direct agy call is refused) | 0 HIGH, 0 MEDIUM, 2 LOW |

## Merged list and dispositions (fix round committed as `28b94ded`)

| # | Sev | Finding | Disposition |
|---|---|---|---|
| 1 | HIGH (Codex) | Waiting state had no "Not now"; not dismissible | Fixed: 38-02 renders "Not now" in both states; new per-person per-fund waiting-state test |
| 2 | MEDIUM (Codex) = LOW 1 (Gemini) | Swap then add: "See the change" linked the swap | Fixed: 38-01 links the change after which the projection first reaches two approvers; new swap-then-add test |
| 3 | MEDIUM (Codex) | A route candidate needing more parameters passes access() then throws on render | Fixed: 38-01 builds the URL string inside the guard before accepting; two fallback tests |
| 4 | LOW (Gemini) | 38-02 Artifacts line omitted ApproverNudgeDismissals docs | Fixed in 38-02 with a gate |

No HIGH open. Below-HIGH items all fixed in the round; nothing left for todos from this read.

# Code read (one round)

**Ref read:** module `group_treasury` `c05df69` (base `3590ed3`), main `49c2f441`. Brief: `~/Code/localnodes/lead-handoff/chief/review-requests/p38-approver-nudge/CODE-BRIEF.md`.

| Reviewer | How run | Verdict |
|---|---|---|
| Codex | directly by the lane, `CODEX_HOME=$HOME/.codex-laptop codex exec --sandbox read-only` (22 read commands, ~101K tokens) | 0 HIGH, 0 MEDIUM, 0 LOW |
| Gemini | not run: reviewer out of quota until ~10:40 (chief msg_910c5f9903d4, H26 as amended) | **Codex only, Gemini pass owed** (chief runs it on the merged ref) |

No findings, so no fix round; `c05df69` is the final module ref.

## Confirm reads after the code read (owner ruling F1 change)

| Ref | Change | Codex verdict |
|---|---|---|
| `9a28810` | Set-up intro drops "then confirm it in your wallet" (F1, D-21), with a guard | 0 HIGH, 0 MEDIUM, 0 LOW (it called the guard non-vacuous, which was wrong: the guard was page-wide) |
| `08ff254` | Guard scoped to the intro element, proven red on a plant, then green | 0 HIGH, 0 MEDIUM, 0 LOW (it confirms the guard and that sponsored mode is covered by `SponsoredFundCreationTest:208-210`) |

**Final module ref: `08ff254`.** Codex only; a Gemini pass is owed.
