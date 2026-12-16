---
phase: 23-self-serve-onboarding
plan: 40
subsystem: provisioning, entrypoint
status: complete
tags: [onb-07, d-21, failover, openrouter, provisioning, entrypoint, guard]
requires:
  - "23-10 (AiFailoverSubscriber, localnodes_ai_backup from AI_BACKUP_PROVIDER / AI_BACKUP_MODEL)"
  - "23-16 (localnodes_openrouter.settings backup_chat_model)"
  - "23-27 (AI_PROVIDER toggle, count_query, redeploy branch)"
provides:
  - "Workflow: OPENROUTER_BACKUP_MODEL in the Configure step env (equal to backup_chat_model); AI_BACKUP_PROVIDER=openrouter and AI_BACKUP_MODEL written and read back by value for OpenRouter sites only"
  - "provision-workflow.test.sh: backup contract test (reads the shipped YAML and the parsed workflow, names no model id), OpenRouter, empty-backup, Gemini (both key sources), manual and read-back-failure cases"
  - "fake-curl.py scenario readback_wrong_backup"
  - "Entrypoint: redeploy provider-flip guard with the AI_PROVIDER_SWITCH=reindex path"
  - "install-resume.test.sh section 5l and the stub hooks it needs"
  - "docker-compose.yaml passes AI_PROVIDER_SWITCH; compose-env.test.sh check 3 lists it"
affects: ["23-21", "23-22", "23-35", "23-42", "23-MODEL-GATE", "22.2-09"]
tech-stack:
  added: []
  patterns:
    - "Contract test reads both sides (shipped YAML, parsed workflow) so the test names no id"
    - "Destructive switch: clear, read the store back, then enable; every failure keeps the old provider and exits 0"
key-files:
  created:
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-40-SUMMARY.md
  modified:
    - .github/workflows/provision-instance.yml
    - scripts/ops/tests/provision-workflow.test.sh
    - scripts/ops/tests/fake-curl.py
    - docker/entrypoint.sh
    - scripts/ops/tests/install-resume.test.sh
    - docker-compose.yaml
    - scripts/ops/tests/compose-env.test.sh
key-decisions:
  - "The guard's refusal logs one REFUSED line and skips: exit 0, no new FAIL_REASON code, the site keeps its current provider"
  - "The switch clears the vector server before enabling localnodes_openrouter, and reads the Qdrant collection back (0 points at 3072) before the enable"
  - "The workflow's OPENROUTER_BACKUP_MODEL is openai/gpt-oss-120b, the value backup_chat_model holds at 01fde88..748200e; the test follows the YAML, so a gate change moves both together"
duration: "about 15 min"
completed: 2026-11-08
actuals:
  tokens: 7800
  tasks: 2
  commits: 7
plan_head_before: 01fde88721e56433bac565c5663dc5b6a748b9de
plan_head_after: 748200e7408297b7a22a5707c795c75be40abcc2
---

# Phase 23 Plan 40: Backup env vars for OpenRouter sites, and the provider-flip guard Summary

**An OpenRouter sign-up now gets the shipped backup chat model (`AI_BACKUP_PROVIDER=openrouter`, `AI_BACKUP_MODEL` = `backup_chat_model`), and the workflow reads both back before the deploy. Gemini sign-ups and manual runs get none. A test fails if the workflow and the shipped setting ever differ. A redeploy now refuses to turn on OpenRouter for a live site whose vector index already holds items, unless `AI_PROVIDER_SWITCH=reindex` is set. With the switch, it clears the vector store, checks that Qdrant is empty at 3072, then enables OpenRouter and indexes everything again.**

## Commits (this plan)

| Task | Commit | What |
|------|--------|------|
| 1 RED | `5067195` | provision-workflow.test.sh backup section, fake-curl.py `readback_wrong_backup` |
| 1 GREEN | `30ce47d` | provision-instance.yml: `OPENROUTER_BACKUP_MODEL`, update_env and verify_env for the pair |
| 2 RED | `99dba26` | install-resume.test.sh section 5l and stub hooks |
| 2 GREEN | `9d98b89` | entrypoint.sh: provider-flip guard and switch path |
| 2 compose | `d8a6217` | docker-compose.yaml `AI_PROVIDER_SWITCH`; compose-env.test.sh check 3 |

`commits: 7` is the measured `git rev-list --count 01fde88..748200e`. Two of the seven are not this plan's. Other panes committed them on the shared lane between this plan's commits: `fd2be8f` (model gate run for qwen3.8-27b) and `748200e` (model gate labels for qwen3.8-27b). Neither touches this plan's files or `localnodes_openrouter.settings.yml`.

## Task 1: the backup chat model in the workflow

- **Workflow** (Configure environment variables step only):
  - `OPENROUTER_BACKUP_MODEL: "openai/gpt-oss-120b"` goes in the step's `env:` map. A YAML comment says it must equal `backup_chat_model`, that empty means no backup, which test checks it, and that 23-42 replaces it.
  - Inside the existing `AI_PROVIDER` block: when `AI_PROVIDER` is exactly `openrouter` and `${OPENROUTER_BACKUP_MODEL:-}` is not empty, the step runs `update_env "AI_BACKUP_PROVIDER" "openrouter"` and `update_env "AI_BACKUP_MODEL" "$OPENROUTER_BACKUP_MODEL"`. Neither is secret.
  - In the read-back block, under the same condition and before the manifest ack, it runs `verify_env` for both.
- **Test:** a new section, "Configure environment variables: the backup chat model (23-40, ONB-07)".
  - `YML_BACKUP` is read from the shipped settings YAML with the file's YAML reader: ruby, or python3 with PyYAML. Ruby is missing here, so only the PyYAML branch ran. Null, empty or missing reads as empty.
  - `WF_BACKUP` is read with jq from the parsed workflow's step `env`.
  - Checks:
    - the YAML was read;
    - the env key exists;
    - `WF_BACKUP` equals `YML_BACKUP`;
    - an OpenRouter sign-up stores the pair unflagged, verified by value, before the ack. If the shipped backup is empty, the test asserts that neither is written instead;
    - an empty backup writes neither;
    - a Gemini sign-up on the platform key writes neither, and so does one on the organizer's own key;
    - a manual demo run writes neither (the existing check, extended);
    - `readback_wrong_backup` gives a non-zero exit, `FAIL_REASON=env_failed` and no ack.
  - The Gemini and manual runs are passed a non-empty `OPENROUTER_BACKUP_MODEL`, as the real step always carries one. Without it, dropping the openrouter condition could not show.
  - `AI_BACKUP_PROVIDER` and `AI_BACKUP_MODEL` joined the static update_env list. That turned one existing check red in the RED commit, as the plan instructs. It is not a regression.
- RED: `passed: 198  failed: 8`. All 194 old checks passed except the extended static list.
- GREEN: `passed: 206  failed: 0`.
- `grep -cE 'gpt-oss|gemini-3\.[0-9]+-flash-lite|mistral-small' scripts/ops/tests/provision-workflow.test.sh` = 0. `grep -c 'update_env "AI_BACKUP_'` = 2. `grep -c OPENROUTER_BACKUP_MODEL` in the workflow = 5.
- Tracer gate: the task's `<verify>` was re-run end to end after GREEN and passed (206/0; compose-env 90/0). Expansion continued.

### Task 1 mutation checks (each restored, then `git diff --quiet` on the file)

| # | Mutation | Result | FAIL lines |
|---|----------|--------|------------|
| 1 | Workflow `OPENROUTER_BACKUP_MODEL` set to `fixture/mutated` | 204/2 | `FAIL - the workflow's OPENROUTER_BACKUP_MODEL equals the shipped backup_chat_model (change both together)`; `FAIL - an OpenRouter sign-up stores AI_BACKUP_PROVIDER=openrouter and AI_BACKUP_MODEL equal to the shipped backup` |
| 2 | YAML `backup_chat_model` set to `fixture/mutated` (proves the test reads the YAML; restored byte for byte with `git checkout --`) | 204/2 | the same two lines |
| 3 | Not-empty condition dropped (both places) | 205/1 | `FAIL - an OpenRouter sign-up with an empty OPENROUTER_BACKUP_MODEL passes and writes neither AI_BACKUP variable` |
| 4 | Openrouter condition dropped (both places) | 203/3 | `FAIL - a manual demo run sets no sign-up values and makes no ack call`; `FAIL - a Gemini sign-up on the platform key passes and writes neither AI_BACKUP variable`; `FAIL - a Gemini sign-up on the organizer's own key passes and writes neither AI_BACKUP variable` |
| 5 | Both `verify_env` calls replaced by `:` | 203/3 | `FAIL -   ...both are verified by value before the deploy`; `FAIL -   ...and before the manifest ack`; `FAIL - an AI_BACKUP_MODEL read back different from what was sent fails with env_failed, and no ack is sent` |

The first attempt at mutation 5 deleted the two lines. That left an empty `if ... then fi`, a bash syntax error that failed 28 unrelated checks. It was discarded and re-run with `:` in place of the calls (the result above).

## Task 2: the provider-flip guard

**Decision: log and skip, exit 0, no new reason code.** The reasons:
- The FAIL_REASON codes are the sign-up callback contract. The list is closed at four (23-27; test 10k), and `on_exit` sends a code only for RUN_KIND fresh or resume. A redeploy sends no callback, so a new code would reach no one.
- A non-zero exit on a redeploy would crash-loop a live site that works on Gemini, over an env mismatch. That outage is worse than the harm the guard prevents.
- A refusal leaves the site exactly as it was, on its current provider.
- Reads are different. Both state reads go through `count_query`, so a drush that cannot answer stops the start-up, as every other entrypoint read does. A failed or non-numeric read is never taken as "not enabled" or "empty".

**Entrypoint** (`docker/entrypoint.sh`): the change replaces only the 23-27 redeploy toggle; `run_post_install` is unchanged. Nothing runs unless `AI_PROVIDER` is exactly `openrouter`. Then:
1. It prints `Ensuring localnodes_openrouter enabled...`, as before.
2. `count_query` reads the module state (`moduleExists("localnodes_openrouter")`). If the module is on, it prints `localnodes_openrouter is already enabled; nothing to change.` and stops there.
3. Otherwise `count_query` sums `getTrackerInstance()->getIndexedItemsCount()` over the indexes of the `search_api_server` `ai_knowledge_garden`. A missing server prints `no-server`, which stops the start-up.
4. If the sum is 0, it runs `drush en localnodes_openrouter -y`, tolerant of failure, as 23-27 did.
5. If the sum is above 0 and `AI_PROVIDER_SWITCH` is exactly `reindex`:
   - it prints the switch line with the count;
   - it runs `search-api:server-clear ai_knowledge_garden`;
   - it reads `curl -sf $QDRANT_URL/collections/knowledge_garden` back, which must hold `"points_count":0` followed by `,` or `}`, and `"size":3072`;
   - it runs `en localnodes_openrouter`;
   - it runs `cr` (on failure, a WARNING);
   - it runs `soft search-api:index`.
   If the clear, the read-back or the enable fails, the entrypoint prints an ERROR line and stops the switch, and the site stays on its current provider.
6. If the sum is above 0 and there is no switch, it prints one line beginning `REFUSED: AI_PROVIDER=openrouter`. The line gives the count and how to switch (`AI_PROVIDER_SWITCH=reindex`). It holds no key and no address.

Every command that can fail sits inside an `if` or an `||`.

**Compose:** `AI_PROVIDER_SWITCH: ${AI_PROVIDER_SWITCH:-}` follows `AI_PROVIDER`, with a one-line comment. compose-env check 3 lists it. Against the old compose file that check fails (`FAIL - AI_PROVIDER_SWITCH (read by entrypoint.sh) is not in opensocial.environment`).

**Test (section 5l)**, with stubs extended so every older case still passes:
- `en` marks `localnodes_openrouter` on (`$SITE/or_enabled`); `FAIL_EN_OR=1` fails it.
- `php:eval` gains two patterns before the catch-all:
  - `moduleExists`, which fails under `FAIL_OR_READ`;
  - `getIndexedItemsCount`, which fails under `FAIL_INDEXED_READ`; `INDEXED_OUT` replaces its output.
- `search-api:server-clear` writes an empty Qdrant fixture (0 points, 3072). `FAIL_CLEAR` fails it, and `QDRANT_KEEPS_POINTS` leaves the old fixture.
- curl tracks `-X`. A GET of the collection logs `qdrant read` in seq and prints `$SITE/qdrant_info`.
- The start-up probe is also such a GET, so the order check takes the first `qdrant read` after the clear.
- Cases:
  - refused;
  - empty index;
  - already enabled, with and without the switch;
  - the switch and its order;
  - a second redeploy with the switch left set;
  - Qdrant keeping its points;
  - the clear failing;
  - the enable failing;
  - five inexact switch values (`Reindex`, ` reindex`, `reindex `, `yes`, `true`);
  - gemini, empty and unset providers with the switch;
  - three read failures (with `$CB` set, so a stray callback would show);
  - the fresh install with its exact event order string, and the resume.
- RED: `passed 130, failed 19`. All 121 old checks passed, and 9 new checks already held.
- GREEN: `passed 149, failed 0`. Every 5k check still passes.
- Acceptance greps, comment lines excluded:
  - `AI_PROVIDER_SWITCH`: 4 lines;
  - `search-api:server-clear ai_knowledge_garden`: 1 line;
  - `grep -c 'FAIL_REASON='`: 8 (unchanged);
  - `config:set|config-set|cim|config:import|drush deploy`: 0;
  - the compose line: 1.
- `bash -n docker/entrypoint.sh` is clean.

### Task 2 mutation checks (each restored from a saved copy; `cmp` and `git diff --quiet` clean after each)

| # | Mutation | Result | FAIL lines (abridged to the ones the plan names) |
|---|----------|--------|------------|
| 1 | Skip the item count, enable whenever the module is off | 135/14 | `FAIL flip guard, refused: starts (exit 0, EXISTING INSTALL READY), not enabled, no clear, no index (expected 0 yes 0 0 0, got 0 yes 1 0 0)`, the REFUSED-line check, and 12 more switch and exact-match checks |
| 2 | A failed or non-numeric read taken as 0 | 146/3 | `FAIL flip guard, read fails (FAIL_OR_READ=1): ... (expected yes 0 0 0, got no 1 1 0)`; the same for `FAIL_INDEXED_READ=1` and `INDEXED_OUT=no-server` (got `no 1 0 0`) |
| 3 | `AI_PROVIDER_SWITCH` tested for non-empty, not exactly reindex | 144/5 | `FAIL flip guard, AI_PROVIDER_SWITCH='Reindex' is not the switch: refused, no clear, not enabled (expected 0 1 0 0, got 0 0 1 1)`; the same for ` reindex`, `reindex `, `yes`, `true` |
| 4 | Enable before the clear | 143/6 | `FAIL flip guard, switch: server-clear < qdrant read-back < en < search-api:index (expected yes, got no)`, plus the switch, second-redeploy, keeps-points, clear-fails and enable-fails counts |
| 5 | Qdrant read-back dropped | 148/1 | `FAIL flip guard, switch, Qdrant keeps its points: cleared, never enabled, no index, an ERROR line, exit 0 (expected 0 1 0 0 1, got 0 1 1 1 0)` |
| 6 | Already-enabled check dropped | 146/3 | `FAIL flip guard, already enabled (switch ''): ... (expected 0 0 0 0 0 yes, got 0 0 0 0 1 no)`; `... (switch 'reindex') ... got 0 1 1 1 0 no`; `FAIL flip guard, switch left set, second redeploy: ... (expected 0 1 1 1 yes, got 0 2 2 2 no)` |
| 7 | The guard copied into run_post_install as well | 147/2 | `FAIL flip guard, fresh install: complete, enabled once, no clear, no guard read (expected 0 yes 1 0 0, got 0 yes 1 0 1)`; `FAIL flip guard, resume: no clear, no guard read (expected 0 yes 0 0, got 0 yes 0 1)` |

## Final test counts

- `bash scripts/ops/tests/provision-workflow.test.sh`: **passed: 206  failed: 0** (baseline 194).
- `bash scripts/ops/tests/install-resume.test.sh`: **passed 149, failed 0** (baseline 121).
- `bash scripts/ops/tests/compose-env.test.sh`: **passed: 91  failed: 0**. The plan's baseline was 87/1. On this lane it was already 88/0 before this plan: Phase 25 has fixed `SPONSOR_RELAYER_LOW_BALANCE_WEI`. So the count went 88, then 90 after Task 1 (the two new update_env keys), then 91 after Task 2.

## Deviations from Plan

1. **[Rule 1 - Test strength] The OpenRouter case branches on the shipped value, not on `WF_BACKUP`.** The plan says "when WF_BACKUP is not empty …, when WF_BACKUP is empty, assert neither is written". The run still passes `OPENROUTER_BACKUP_MODEL="$WF_BACKUP"`, as planned, but the branch keys on `YML_BACKUP`. Keyed on `WF_BACKUP`, the RED tree (no env key yet) would have taken the "writes neither" branch and passed. Keyed on the shipped value, RED was red, and the test still holds whichever way the gate rules, as long as both values change together (which the contract check enforces). Files: `scripts/ops/tests/provision-workflow.test.sh`. Commit `5067195`.
2. **[Rule 2 - Coverage] Extra checks beyond the plan's list:**
   - Task 1: the YAML was read, the env key exists, and the read-back comes before the manifest ack.
   - Task 2: the refused run still prints the 23-27 `Ensuring` line and no ERROR line; the switch line names the count; "already enabled" is said on the already-on and second-redeploy runs.
3. **compose-env baseline differs from the plan (88/0, not 87/1).** This is a fact on the lane, not a change made here. See the counts above.
4. **The `<final_commit>` and `state_updates` steps were skipped** on the orchestrator's instruction: no STATE.md, ROADMAP or REQUIREMENTS edits and no `state.*` verbs. The SUMMARY is committed alone by path.

## Known Stubs

None. The workflow carries the real shipped id, and the guard reads live Drupal state. The stubs in the test files are test doubles, not product stubs.

## Threat Flags

None beyond the plan's register:
- T-23-128 to T-23-132 are mitigated as planned, with the tests and the 12 mutation checks above.
- T-23-SC: no package, no composer change and no new workflow action.

## Hand-offs

- **23-35 (next on the same entrypoint and test).** Keep the guard block intact. It sits in the `else` (redeploy) branch, after the `WEB3_ENABLED` toggle and before the demo-module step. Its comment block starts "Ensure the OpenRouter submodule matches AI_PROVIDER on redeploy, with the provider flip guard (23-40 …)".
  - Stub hooks added to `new_site`:
    - `en localnodes_openrouter` touches `$SITE/or_enabled` (`FAIL_EN_OR`);
    - `php:eval` patterns `*moduleExists*` (`FAIL_OR_READ`) and `*getIndexedItemsCount*` (`FAIL_INDEXED_READ`, `INDEXED_OUT`, `$SITE/indexed`);
    - `search-api:server-clear` (`FAIL_CLEAR`, `QDRANT_KEEPS_POINTS`, writes `$SITE/qdrant_info`);
    - curl records `-X`, and a GET of `/collections/knowledge_garden` appends `qdrant read` to seq. **Every run's seq now has one `qdrant read` line from the start-up probe**; `order()` filters it out.
  - Helpers added in 5l: `gsite`, `clears`, `guard_reads`, `refused`, `errors`, `indexes`, `QINFO40`.
  - Section 5l asserts the fresh-path `order` string ending in `cb:complete` ("flip guard, fresh install: the 23-12/23-34 event order is unchanged"). When 23-35 changes complete to ready and organizer-welcome to organizer-setup, update that string along with 5a and 5k.
  - The three 5l read-failure cases run a redeploy with `$CB` set and expect **0 callbacks**. 23-35 adds a ready re-send on redeploy for a sign-up site whose organizer is not activated. Put that re-send after this guard, so a guard read that stops the start-up sends nothing. If you put it before the guard, these cases need `$CB` dropped or their expected callback count changed.
  - New baseline for install-resume: **149 passed**.
- **23-21 (runbook).** New OpenRouter sites no longer need the backup pair set by hand. To switch a live Gemini site to OpenRouter:
  1. Set `AI_PROVIDER=openrouter`, `OPENROUTER_API_KEY`, `AI_BACKUP_PROVIDER=openrouter` and `AI_BACKUP_MODEL` (or neither, per the gate), and `AI_PROVIDER_SWITCH=reindex`.
  2. Redeploy.
  3. Check the log for the `AI_PROVIDER_SWITCH=reindex: switching …` and `Switched to OpenRouter.` lines and no `ERROR` line.
  4. Unset `AI_PROVIDER_SWITCH`.

  Without the switch, the log shows the `REFUSED:` line and nothing changes. Flipping back to gemini still does not disable the module. Gemini sites have no `AI_BACKUP_*` by default.
- **23-22 (dry run).** If the dry run includes an OpenRouter sign-up, check that the app's Coolify env holds `AI_BACKUP_PROVIDER=openrouter` and `AI_BACKUP_MODEL` equal to `backup_chat_model`. A Gemini sign-up must hold neither. A second start of an OpenRouter site prints `Ensuring localnodes_openrouter enabled...` and then `localnodes_openrouter is already enabled; nothing to change.` (this also covers 23-23's live proof).
- **23-42 (model menu).** The Configure step's `OPENROUTER_BACKUP_MODEL` becomes the organizer's choice from the manifest, checked against the gate-passing list. Keep both the `AI_PROVIDER = openrouter` and the not-empty conditions, the read-back before the ack, and a contract test that names no id. The test currently reads `env.OPENROUTER_BACKUP_MODEL` from the parsed workflow; point it at the new single source.
- **23-MODEL-GATE / Tom's backup ruling.** Whoever changes `backup_chat_model` in `localnodes_openrouter.settings.yml` changes the workflow's `OPENROUTER_BACKUP_MODEL` in the same commit. If no model passes, both become empty (`""`), and the workflow then writes no backup. The contract test fails on any difference.
- **22.2-09, then whoever adds the Gemini backup.** Gemini sites ship with no backup (orchestrator answer 91ab2f6). Once the gate reports on models/gemini-3.1-flash-lite and models/gemini-3.5-flash-lite, a follow-up plan adds the Gemini pair to the same workflow block. That plan also adds a single source the test can read, so the test still names no id.

## Self-Check: PASSED

- Files exist: all seven modified files and this SUMMARY.
- Commits are in HEAD's history: `5067195`, `30ce47d`, `99dba26`, `9d98b89`, `d8a6217`.
