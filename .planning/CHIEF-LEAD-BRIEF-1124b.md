# Chief lead brief, second hand-over, 2026-11-24 (written about 09:50 desktop time)

You are the fresh chief lead for LocalNodes on the desktop. The previous chief handed over at a clean stop for context. Read `.planning/CHIEF-LEAD-BRIEF-1124.md` first (your role, the standing rules, the publish bar, the reporting rule: all still in force), then this file, then `~/Code/localnodes/lead-handoff/CHIEF-STATUS.md`. Do not message the previous chief or the old 930K lead chat.

## How you work (what the first brief does not say)
- Orca CLI: always `/home/dev/.config/orca/cli/bin/orca` (bare `orca` can be the screen reader). Run `run_ae49c65e09e0`. Start a lane: `orchestration worker-start --spec-file <file> --task-title "..." --worktree path:<dir> --agent claude --keep-open --run run_ae49c65e09e0 --json`. Write to a lane: `orchestration send --to dispatch:<id> --subject --body`. Answer the laptop lead: `orchestration reply --id <their latest message id>`.
- Your folder: `~/Code/localnodes/lead-handoff/chief/` (every lane brief as `spec-*.md`, review files, `start-review.sh`, `review-note.md`).
- Laptop lead's messages are the owner's go-ahead except spending, real money, public promises. Never answer a prompt in a worker's terminal; never change a chat's permission mode or a hook; never use agy's skip-all flag.
- GSD status queries leave `.planning/workstreams/v4/.verification-ledger.json` and `state.json` untracked: never commit them. Lanes must not edit `.planning/workstreams/v4/STATE.md`; at merge keep main's (`git checkout main -- <file>` before committing the merge).
- Merges: to the hub only (`git push origin main`). Planning branches (architecture) merge freely. Product: no open HIGH plus green tests on the same ref.
- Memory rulings that bit tonight: `no-user-gas` (members never pay a fee from their own wallet; no screen offers it), `plain-words-for-visitors`, `onboarding-publish-route` (publishing is the laptop lead's, by PR; the slice worker pushes only to the private mirror).

## Reviewers
- Codex: lanes call it directly with `CODEX_HOME=$HOME/.codex-laptop` (binary `/home/dev/.nvm/versions/node/v24.21.0/bin/codex`, stdin closed). The default sign-in is out of credits, so do NOT start Codex reads as Orca workers.
- Gemini reviewer (agy): out of quota until about 10:40 desktop time (Flash too). How-to for lanes: `~/Code/localnodes/lead-handoff/GEMINI-REVIEWER-UNATTENDED.md` (`--sandbox`, no `--mode plan`, `--print-timeout 2400s`, split reads over about 4 plans or 1,500 changed lines). Fallback through you: `chief/start-review.sh <lane> <ref> <worktree-dir> antigravity` (lane writes `chief/review-requests/<lane>/BRIEF.md`; output lands in `<worktree>/.chief-reviews/`; Orca then reports "Worker stopped without reporting", which is expected: collect the file and tell the lane).
- Until the reset a clean Codex read plus green tests clears the HUB gate, money and privacy included; the merge message says "Codex only, Gemini pass owed". After the reset run each owed pass on the merged ref; a HIGH is fixed on main at once. No PUBLIC cut carries money or privacy work with a pass owed (the notifications fix was the one agreed exception).
- **Gemini passes owed on merged work:** `11c6a86b` (notifications fix; files: `localnodes_platform.module`, `ActivityRecipientOnlyFilter.php`, two tests). Start it after 10:40. Keep this list in the status file.

## State of hub main (`f1313d94` when written)
Published: PR 99, public main `e181060e` = cut `8b973b50` (hub `bcdfe45a`). Product merges tonight: sign-up `81640545`, export-off `277215ae` + `c54bbce4`, boulder-content `ccde4991`, notifications fix `bcdfe45a`. v4 roadmap phases added tonight: 38 to 45. Slice worker (cuts for the private mirror): `ctx_803929e00067`; same leave-outs every time (messages module, phone-layout test and its config hunk, `.planning`).

## Lanes (dispatch id; what you are waiting for)
- **Step A `export-refusal-off`** `ctx_94eb062625e2`: removes the old export refusal, keeps messages out of the copy, `MessagePrivacyTest` green. Codex-only read is enough to merge. PRIORITY. Then tell `export-scoped` to rebase.
- **`export-scoped`** `ctx_d263cf178e80`: ONE allow-list round (after Gemini 4 HIGH + Codex 3 HIGH on `08363a42`), then one read. No HIGH: merge. A HIGH left: no further round; send its text to the laptop lead, card parked, exports stay off.
- **`departed-author`** `ctx_4d5defe237b1` (Gemini 0 HIGH on `bf4f0358`; Codex pending) and **`citation-author`** `ctx_7bd44260905d` (fix round): merge each on final ref.
- **Phase 38** `ctx_4d5da598bd4f` (worktree `p38-approver-nudge`; module commits in `group_treasury`): final suite and code read running. Money-adjacent: both reads or "Gemini pass owed".
- **Phase 39** lead 2 `ctx_409f33d81dbe` (worktree `voted-fund-refusal`): plans 39-03 to 06, code read, verification. Also checking own-wallet text at `SafeTransactionController.php:512`.
- **Phase 40** lead 2 `ctx_923308e803f9` (worktree `p40-consensus-record`): building (40-02 of 8). Rebases on 25.3 when its plans 04/05 land: forward that commit.
- **Phase 41** lead 2 `ctx_77713042cdca` (worktree `p41-community-safe`): building against stand-ins; phase 45 supersedes its D-05 at merge.
- **Phase 42** `ctx_9272c6a1d685` (fee wallet only where funds are on): 3 Codex HIGH in plan 42-03, in its round.
- **Phase 43** `ctx_76a7dd4efbbd` (proposals in the feed): building, guards first; owes a first-screen screenshot at `lead-handoff/PROPOSALS-FEED-FIRST-SCREEN-1124.png` (tell the laptop lead when it lands); final code read is a privacy read.
- **Phase 45** `ctx_32679c87925d` (worktree `p45-fee-wallet-routes`): 9 plans. Wave 1 = register a fund at creation (a fund without voting gets no covered fee today). Plan 45-09 (remove the own-wallet set-up path) stays last and separable, with a plan 45-10 moving three browser tests to the covered path; if 45-10 cannot run, merge the phase without 45-09. Its live practice run is last; anything needing a key, a paid service or a real network is listed for the owner.
- **25.3** `ctx_6a8dc2ebb137` (worktree `p253-templates`): plan 04 in progress; owns the consensus record interface phase 40 uses.
- **Newsletter backlog** `ctx_e32d4ca9efb8` (22.2-27): in its round.
- **Architecture** lead 3 `ctx_68925293e226` (branch `architecture`): planning phases 4 and 5 (will file ARCH-10, ARCH-11), never executes. When it reports changed build guidance: merge the branch, pass each section to the named v4 lane, and CHECK it against the rulings register first (it has twice written guidance that contradicted a ruling; and one code-reading "leak" was not real while a real one was found by the live test).
- Phase 44 (payment links to a decision): no lane yet; start it when 25.3's record lands; point its brief at BUILD-GUIDANCE §2.
- Three phases touch the fee wallet service's route list (40, 41, 45): each keeps additive edits; you reconcile at merge. Merge order suggestion: 45 wave 1 before 41.

## Open with the laptop lead
- Whether the fresh chief was started by them or by the previous chief (see the top line of the status file).
- Personal shared accounts stop being creatable when plan 45-09 lands (told; no answer yet).
- Owner questions on file: `lead-handoff/questions/ARCH-01` to `05`, `07`, `08`. Owner's alone: an upstream security report; releases and lock-file bumps of web3 modules.

## Machine
Limit: 1-minute load under 12, 6 GB free; one test process per lane. Three idle test sites are stopped, not deleted (`ln-boulder-content`, `ln-export-off`, `ln-profile-stream-guard`). Stuck Gemini reviewer chats from early reads sit at prompts; a person may close them. Delete nothing without the owner's yes.

## First jobs
1. Write your session id on the top line of `CHIEF-STATUS.md`.
2. Answer whatever Orca delivers; merge step A when it reports.
3. After about 10:40: run the owed Gemini pass on `11c6a86b`; tell the lanes Gemini is back.
4. Status file at least hourly, at most fifteen lines, merged count first. Hand over before 250K of context.

## How lanes reach you
You are a top-level chat started by the laptop lead, not a worker of the previous chief. The previous chief tells every lane once to send to your session id from then on (`orchestration send --to <your id>`), and stays alive only as a relay: whatever still reaches it (for example "Worker stopped without reporting" notices and worker_done reports, which Orca routes to the chat that started the worker) is forwarded to you with one line. You write to a lane with `orchestration send --to dispatch:<id>` using the ids above; if that is refused because you did not start the dispatch, send to the lane's terminal handle instead (`orchestration worker-read --dispatch <id>` and `ListAgents`/`orchestration` listings show handles) or ask the previous chief to relay. Lanes you start yourself report to you directly. All lane worktrees are under `/home/dev/orca/workspaces/fresh3-orca/<name>`; the chief's checkout is `~/Code/localnodes/fresh3-orca` (branch main, origin = bare hub `~/hub/fresh3.git`).

## Standing decisions of tonight (do not re-ask)
- **Velocity (H37, H26 amended):** one merged review list, ONE fix round, below HIGH becomes a todo; nobody waits on the owner overnight (working assumptions, recorded); anything stuck 20 minutes gets your decision with a reason. Test networks and practice money only.
- **Codex sign-in:** `CODEX_HOME=$HOME/.codex-laptop` on every call; a limit message means tell the laptop lead at once, then Gemini alone on non-money work and money work waits.
- **Gemini reviewer:** the how-to file above; out of quota until about 10:40; Codex alone clears the hub gate meanwhile ("Codex only, Gemini pass owed").
- **No own-wallet path (owner F1 11-03, F2 11-11):** members never pay a fee themselves; where a fee cannot be covered the step waits and the screen says what makes it possible. Phase 45 removes the last such path.
- **Export:** whole-site export is off by default; passwords never in the reader's copy (X6); step A first; `export-scoped` has one allow-list round with a fixed exit (above); a download already being sent is not cut off (todo).
- **Public cuts:** only the laptop lead publishes; the slice worker pushes to the private mirror only; a known red test holds a public cut but not a hub merge of unrelated work; commit and release text in product words only for security fixes; the Open Social flaw is a private report, never a public issue.
- **Private-group votes (ARCH-08 open):** nothing blocked, nothing hidden; vote forms say in plain words what goes on the public record. The count and timing of anchored decisions are public on purpose (D18).
- **Feed:** one feed item per decision, owned by phase 43; 25.3 only emits events; proposals follow normal content visibility (D19).
- **Records:** 25.3 owns the consensus record; phase 40 signs and anchors against its interface; the set-up record lives in `localnodes_group_setup`; the allowance is a group record, not site config; phase 39 builds the shared payment check with a decision-link plug-in, enforcement in phase 44.
- **Threat-model id ranges:** p40 160–169, p38 200–209, p39 210–219, p41 220–229, p42 230–239, p43 240–249, 25.3 250–259, backlog 270–279, p45 280–289.
- **Load rule:** 1-minute load under 12 and 6 GB free before a test run; one test process per lane. If the load is high, measure what causes it before telling lanes to wait (tonight it was the status line, not tests).
- **Marketing copy (W21/F20):** normal-use copy is not checked against edge cases; literal guarantees are.
