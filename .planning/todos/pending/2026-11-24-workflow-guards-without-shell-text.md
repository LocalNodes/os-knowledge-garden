---
title: Workflow guards that do not read shell text (nightly never starts the fee service; the judge job always does; the judge workflow is checked too)
created: 2026-11-24
area: ci
gate: launch
---

# Workflow guards that do not read shell text

Replaces the matcher parked with phase 42 (branch `p42-fee-wallet`, `32a91c15` / `5406bac8`, kept on the hub as the record; nobody builds on it). That matcher read the shell text of workflow steps and stopped with two open HIGHs from a Codex read (`42-PARKED.md` on that branch). Design source: `lead-handoff/chief/P42-SPLIT-AND-GUARD-DESIGN-1124.md`. Decided by the laptop lead on 2026-11-24; not built now.

## The property

- The nightly wallet job never receives a fee-wallet key and never starts the fee service. It holds a real test-wallet seed, so it stays the narrowest job.
- The governance judge job always starts the fee service, because the judged flows need it.
- Whose mistake the guard catches: our own later edit of a workflow file. Someone who can edit the workflow can edit the check; this is a tripwire for honest mistakes.

## Build

1. **Count of 0, checked as data.** The nightly job gets a job-level fee service count of 0, and `tests/e2e-live/scripts/workflow-check.sh` (which already reads the workflow as data and checks its secrets and variables against a fixed list) asserts it. Needs the product part of phase 42 (the count setting in the compose file). One local dry run on Compose v5.5.1 showed that with the count at 0 even an explicit `up` of the fee service creates no container; show it again in the plan.
   Cannot catch: a run line that overrides the setting or passes a scale flag, or a plain `docker run` of the image. Cannot prove the judge job starts the service.
2. **A last step that asks the running system.** In both jobs, a final step (runs always) lists the services that are up: the nightly fails if the fee service is listed, the judge fails if it is not. Catches every way of starting it, whatever the shell text.
   Cannot catch: a service that started and stopped before the step, or the step itself being removed. Reports only after a run; nothing shows offline. Has to be proved once by a deliberate red run. Where that red run may happen is decided at plan time; not on the public repository without the laptop lead's word.
3. **The judge workflow joins the structure check** (folded in from the earlier todo of the same day). `workflow-check.sh` checks the nightly wallet workflow and `governance-smoke.yml` (triggers, permissions, pinned actions, which secrets and variables are named, where the job runs) and does not read `governance-judge.yml` at all, though it reads the wallet seed, the wallet password and the fee-wallet key. Extend the check to it with its own allowed list and a planted break for each rule, each failing with its own message. All three workflows run on a fixed runner as of hub main `7d239ccc`; nothing checks that the judge workflow stays so. Found by the Codex read at `lead-handoff/chief/reviews/fixed-runner-three-workflows-codex.md`.

Also: the check's workflow reader has a Ruby path and a Python fallback; only the Python path has been run on the desktop (no Ruby there).

What main's check does not see today, until this is built: a fee service named on a continued line, behind `env`, or in a second command of the nightly's compose step.

## Two checks that left the phase 42 product branch (laptop lead, 2026-11-24)

The Codex confirm of `p42-fee-service-count` at `26376c4b` rated both checks HIGH. The laptop lead took them out of the branch rather than ship code with an open HIGH, and they were not replaced there. The ratings stay as Codex gave them.

1. **The writer checks in `scripts/ops/tests/compose-env.test.sh`** (Codex HIGH, Gemini A4 still open). These checks read the `update_env` / `verify_env` calls of `provision-instance.yml` and `funds-on.yml` as text. They covered the literal `"true"` / `"1"` values, the form check, the 0-or-1 scale values, the WEB3_ENABLED-then-FEE_WALLET_SCALE pairing and funds-on's true/1-only check.
   - **Ways round:** a call written as `update_env "WEB3_ENABLED" "true""false"` makes bash use `truefalse`, yet the checks read `true`. The form check removes the accepted prefix and misses the suffix.
   - **Held by a run, so removing the checks loses nothing.** These suites run the step against the stand-in API and assert what it stores and reads back:
     - `provision-workflow.test.sh`:
       - "practice succeeds and reads the four values back"
       - "...WEB3_ENABLED=true, SIWE_CHAIN_ID=11155111, SIWE_CHAIN_RPC_URL=the public RPC"
       - "...FEE_WALLET_SCALE is 1 and is verified by value"
       - "web3='$W3' succeeds and writes WEB3_ENABLED=false and FEE_WALLET_SCALE=0 only, and verifies both by value"
       - the drop_scale runs
     - `funds-on-workflow.test.sh`:
       - "ok: WEB3_ENABLED, SIWE_CHAIN_ID, WAAP_ENVIRONMENT and FEE_WALLET_SCALE are stored as practice needs them (a funds-off 0 is turned to 1)"
2. **The count of shared function definitions in `scripts/ops/tests/funds-on-workflow.test.sh`** ("contract: NAME is defined once in each workflow's step"; Codex HIGH, Gemini B2 still open). The count read only lines that start with a definition.
   - **Ways round:** a second definition after a command separator (`:; list_dupes() { :; }`) replaces the function bash runs. The count stays at 1, and the byte-identity hash, which reads the first definition, is unchanged.
   - **The byte-identity hash check stays** unchanged; it came with the funds-on workflow on this branch. It still catches the plain case.
   - **NOT held by a run, gate: before any site holds real funds.** The rule "both workflows run the same shared step" is held only by that hash check, which has the known way round above, and by no run. Each workflow's runs exercise its own copy: fail_key, late_key_row, the empty-list cleanup, the held key kept on a retry, drop_scale and the unreadable key read. No run shows the two copies are the same. The lasting answer is one shared file that both workflows use. This is the key step, so it must be done before any site holds real funds.

## The sub-domain check reads two malformed answers as "free" (Gemini LOW, 2026-11-25)

**Gate: before sign-up is opened to anyone.** Found by Gemini's read of `p42-fee-service-count` at `78213129` (`lead-handoff/chief/reviews/p42-fee-service-count-78213129-gemini.md`, item 2), from a run. Not fixed on that branch: the laptop lead reopened it for the key-picking step only. Gemini's words:

- **Where:** `.github/workflows/provision-instance.yml:365-382` at `78213129` (the `Check subdomain availability` step).
- **Failure scenario:** `printf '%s' "$APPS" | jq -e 'type == "array"'` runs without `-s` and without verifying that array items are objects, and line 382 checks `[ "$HOLDER_COUNT" -gt 0 ]` inside an `if`. While single-document bad responses (`""`, whitespace, `{}`, `{"message":...}`, `null`, `"[]"`, `123`, HTML, `["x"]`) all stop with `coolify_unreachable`, two malformed JSON bodies pass as `"Subdomain demo.localnodes.xyz is available"` with exit 0: (1) `[null]` (passes `type == "array"`, and `null.docker_compose_domains` evaluates to `null`, giving `HOLDER_COUNT=0`), and (2) a multi-document JSON stream ending in an array such as `[{"uuid":"x","docker_compose_domains":"https://demo.localnodes.xyz"}] []` (`jq -e` exits with the status of the last value, `0`; `HOLDER_COUNT` becomes `"1\n0"`; `[ "$HOLDER_COUNT" -gt 0 ]` prints `integer expression expected` and returns 2 inside `if`, bypassing `set -e` and `taken`).
- **Proposed fix:** Replace line 365 with `printf '%s' "$APPS" | jq -se 'length == 1 and (.[0] | type == "array") and (.[0] | all(type == "object"))' >/dev/null 2>&1` and check `[[ "$HOLDER_COUNT" =~ ^[0-9]+$ ]]` before `[ "$HOLDER_COUNT" -gt 0 ]` (and use the same `jq -se` single-array-of-objects check in `dedup_envs` at `provision-instance.yml:572` and `funds-on.yml:238`).

The key-picking step already reads its answer this way (one document, a list, every item an object) since the fix after `78213129`; the sub-domain check and the duplicate cleanup do not yet.
