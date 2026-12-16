---
phase: 23-self-serve-onboarding
plan: 06
subsystem: ops-probe
status: complete
completed: 2026-11-08
tags: [openrouter, zdr, embeddings, node, ops-script]

requires:
  - phase: 23-01
    provides: "TA-4: the OpenRouter test key, ZDR on, in ~/.openrouter-test.env on desktop-dev"
provides:
  - "scripts/ops/openrouter-probe.mjs: ZDR model listing, embedding-size probe and one chat call per candidate, with an offline self-test; reusable by the runbook to check an organizer's key (--key-env, --base-url)"
  - "scripts/ops/tests/openrouter-probe.test.mjs: 5 node:test cases, the live path run against a local stub server"
  - "The live probe table below, and the model-decision entry in 23-ORCH-INBOX.md"
affects: [23-16, 23-21, 23-23]

requirements-completed: []

actuals:
  tokens: 5100       # chars/4 over the 20,532 added characters of the one production commit (the SUMMARY and inbox entry are not counted)
  tasks: 2           # Task 1 done; Task 2 (the decision) decided by the orchestrator
  commits: 1         # MEASURED: git rev-list --count 6c5f401..HEAD, taken before the docs commit that holds this SUMMARY and the inbox entry (that commit is the 2nd)
plan_head_before: 6c5f40153cce9d109ce63bae6629ef140940f45c
plan_head_after: b34a4bf05b6090b6040e3e4e91558f2d4b66d199

key-files:
  created:
    - scripts/ops/openrouter-probe.mjs
    - scripts/ops/tests/openrouter-probe.test.mjs
  modified:
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-ORCH-INBOX.md

key-decisions:
  - "Models and vector size decided by the orchestrator (not the executor), 2026-11-08: embedding openai/text-embedding-3-large at 3072 with a length guard; chat openai/gpt-oss-120b pinned to ZDR-only providers; backup mistralai/mistral-small-2603; Gemini backup models/gemini-3.8-flash"
---

# Phase 23 Plan 06: OpenRouter BYOK probe Summary

**Status: both tasks done. Task 1 is the probe; Task 2 (model decision) was decided by the orchestrator on 2026-11-08 (ruling in `23-RULINGS-1108.md`, "23-06 model ruling"). One follow-up gate remains before 23-16 locks the chat pair (see Decisions).**

A Node-built-ins-only probe that asks OpenRouter which models have a Zero Data Retention endpoint, embeds one fixed public sentence at 3072 (and each model's native size) and makes one chat call per candidate, always with `provider: {zdr: true, data_collection: "deny"}`. It prints ids, sizes, status codes and the serving provider only. The live run showed that two ZDR-only embedding models return 3072 numbers, so the vector size can stay 3072.

## What was built

- `scripts/ops/openrouter-probe.mjs`. Modes: `--self-test` (offline), live (default). Flags `--base-url`, `--key-env NAME`, `--dimensions`, `--embedding-models`, `--chat-models`. Exit codes: 0 ran and at least one row answered 200, 1 no row answered 200, 2 key variable not set, 3 key rejected or OpenRouter unreachable. The key is read from the environment, sent only as a bearer header, and every output line passes through a redactor. The `/key` response label is never printed (it can hold a key prefix); only numeric usage and limit are.
- `scripts/ops/tests/openrouter-probe.test.mjs`. Five cases: self-test passes, missing key exits 2 with the variable name, `--key-env` names the variable, the live path against a local stub (every POST body carries `zdr: true` and `data_collection: "deny"`, the fixed sentence is the only input, the native size is probed when it differs, the key and its label never reach stdout or stderr, an unlisted model makes no call), and `--key-env` reads the named variable.

## Verification

| Check | Result |
|---|---|
| `node scripts/ops/openrouter-probe.mjs --self-test` | exit 0, "self-test: ok" |
| `node --test scripts/ops/tests/openrouter-probe.test.mjs` | 5 tests, 5 pass, 0 fail |
| RED first | the test file was run before the probe existed and failed |
| Guard fires | with `data_collection: 'deny'` changed to `'allow'` in the probe, the self-test exits 1 and 2 of 5 tests fail; reverted |
| Live run, grep of the output file for the OpenRouter key prefix | 0 matches |

Tracer gate: Task 1 is the plan's only auto task and no expansion task follows it, so no tracer re-run was needed.

## Live probe table (2026-11-08, test account, ZDR on, $5 limit)

Run as `(set -a; . ~/.openrouter-test.env; set +a; node scripts/ops/openrouter-probe.mjs)`. OpenRouter lists 40 embedding models, 26 with a ZDR endpoint; 383 models overall have a ZDR endpoint. 14 embedding calls and 5 chat calls were made. OpenRouter reported usage `$0 of $5` before and after (read as rounding on their side, not as free calls).

```
kind   model                              asked  got    http  served by / result
embed  openai/text-embedding-ada-002      -      -      -     skipped (no ZDR endpoint listed)
embed  openai/text-embedding-3-small      3072   -      400   error
embed  openai/text-embedding-3-small      1536   1536   200   Azure zdr
embed  openai/text-embedding-3-large      3072   3072   200   Azure zdr
embed  google/gemini-embedding-001        3072   3072   200   Google safety-retention
embed  google/gemini-embedding-001        768    768    200   Google safety-retention
embed  mistralai/mistral-embed-2312       3072   -      422   error
embed  mistralai/mistral-embed-2312       1024   -      422   error
embed  mistralai/codestral-embed-2505     3072   -      422   error
embed  mistralai/codestral-embed-2505     1024   -      422   error
embed  qwen/qwen3-embedding-8b            3072   3072   200   Nebius zdr
embed  qwen/qwen3-embedding-8b            4096   4096   200   Nebius zdr
embed  qwen/qwen3-embedding-4b            3072   2560   200   DeepInfra zdr
embed  qwen/qwen3-embedding-4b            2560   2560   200   DeepInfra zdr
embed  qwen/qwen3-embedding-0.6b          -      -      -     skipped (no ZDR endpoint listed)
embed  google/gemini-embedding-2          3072   3072   200   Google safety-retention
chat   openai/gpt-oss-120b                -      -      200   Amazon Bedrock zdr
chat   qwen/qwen3.6-35b-a3b               -      -      200   CoreWeave zdr
chat   deepseek/deepseek-v4-flash         -      -      200   Wafer zdr
chat   mistralai/mistral-small-2603       -      -      200   Mistral zdr
chat   meta-llama/llama-3.3-70b-instruct  -      -      200   CoreWeave zdr
```

What it shows:

- Two ZDR-only embedding models return 3072 numbers: `openai/text-embedding-3-large` (native, one ZDR endpoint, Azure) and `qwen/qwen3-embedding-8b` (truncated from 4096, three ZDR endpoints). Research assumption A11 holds.
- `dimensions` is honoured per host, not per model: `qwen3-embedding-4b` on DeepInfra ignored 3072 and returned its native 2560. Routing between hosts is dynamic, so a truncated Qwen vector needs provider pinning or a length check before it is written.
- The Mistral embedding models return 422 for the `dimensions` field at any value.
- The Gemini embedding models answered through safety-retention endpoints only. Request-level `zdr: true` follows the account's Safety Retention allowance (TA-4 allows it for Google and open-weight models), so it does not force ZDR-only.
- All five chat candidates answered 200 from a ZDR endpoint.

## Decisions

Decided by the orchestrator on 2026-11-08 (ruling: `23-RULINGS-1108.md`, "23-06 model ruling"; evidence and options: `23-ORCH-INBOX.md`, entry "2026-11-08 (23-06)"). Not the executor's choice.

- Chat model: openai/gpt-oss-120b
- Backup chat model: mistralai/mistral-small-2603
- Embedding model: openai/text-embedding-3-large
- Vector size: 3072
- Gemini backup chat model: `models/gemini-3.1-flash-lite` (orchestrator, 2026-11-08, replacing `models/gemini-3.8-flash`, which is the same id as the Gemini primary; if 23-10's live `models.list` shows a 3.8-generation flash-lite, use that instead)

Reasons and conditions from the ruling:

- Embedding: E1 at its native 3072 (keep-3072). Its one ZDR endpoint (Azure) is acceptable because indexing pauses and retries and never fails over. E2 (Qwen truncated) was rejected because the size depends on the host honouring `dimensions`, and the probe showed a host ignoring it. 23-16 adds a defensive length check: refuse to write any vector whose length is not 3072, and log a plain error.
- Chat primary: routing pinned to ZDR-only providers. Its one safety-retention endpoint is excluded with `provider.only` or `provider.ignore` (or the equivalent), not just `zdr: true`.
- Chat backup: the EU vendor option (C2) over Chinese-origin weights, to keep the default uncontroversial for the civic and localism segment. A different model family from the primary is kept.
- Gemini backup: `models/gemini-3.8-flash`. The platform moved to Gemini 3.8 Flash and Embedding 2 on Tom's word (2026-11-07); references to `gemini-3-flash-preview` and `3.6-flash` in 22-AI-SPEC are stale. Check that the id is in `gemini_provider`'s configured models with the `models/` prefix before 23-16 uses it.
- ZDR rule (D-21): request-level `zdr: true` follows the account's Safety Retention setting, so the module pins providers to ZDR-only endpoints for every fixed model, with the pin list kept in config. The sign-up and runbook text tells organizers who bring their own key to choose "ZDR only" in OpenRouter, Settings, Privacy.

Follow-up gate (open, owned by whoever runs 23-16): the Phase 22 citation-support judge must pass on the `openai/gpt-oss-120b` / `mistralai/mistral-small-2603` pair before 23-16 locks them. Use the promo-credit Claude labeller (`~/bin/label_pairs_api.py`) with Codex or agy as the second labeller, and the same gate as Phase 22. If the pair misses the gate, report in `23-ORCH-INBOX.md` before locking.

**Amendment, 2026-11-08 (23-16 citation gate; orchestrator's answers "(b) first" and "(i)" in `23-ORCH-INBOX.md`).** The chat lines above are superseded for the OpenRouter variant; the embedding model, the vector size and the ZDR rule stand. The Decisions lines are left as written so the history reads.

- Chat model: `mistralai/mistral-small-2603` (was the backup). Gate on the lane, with the OpenRouter output caps on: 10 cited answers (floor 10), consensus 16 supported, 1 partly, 0 not (5.9%), `Gate: PASS`. The runner exited 1 on two `E1 positive control` lines (RQ-11 P-MEM answer, RQ-20 run 2 P-MEM overview; no leak, no invariant violation; both also fail for gpt-oss-120b and deepseek-v4-flash). **Waived miss:** the orchestrator accepted it in answer (i), because both fail closed and the RQ-20 one belongs to retrieval on text-embedding-3-large; the two checks are filed as todo `2026-11-08-openrouter-member-recall.md`, must-fix before bring-your-own is offered to a paying community.
- Backup chat model: `openai/gpt-oss-120b`, with the OpenRouter output cap and low reasoning effort. Its own gate missed (7 cited answers, partly 42.9%, uncapped); the orchestrator keeps it as backup because a failover answer that cites less beats no answer.
- Not chosen: `deepseek/deepseek-v4-flash` (C1). Labels passed (19 supported, 1 partly, 0 not; 5.0%) but it gave 9 cited answers, under the floor of 10, so it is not the backup.
- Evidence and spend: `23-16-SUMMARY.md` "Model lock"; `23-16-live-run.jsonl` lines 9-33 (gpt-oss), 34-58 (mistral), 59-83 (deepseek); the `23-16-*-LABELS-CONSENSUS.json` files.

Task 2 (type `checkpoint:decision`): done, decided by the orchestrator.

## Deviations from Plan

**1. [Process note, not a code change] The OpenRouter key-prefix string appears in the committed test and probe files.** The task brief asked for a grep for the key prefix before committing. That grep over the two committed files finds 4 matches in `scripts/ops/tests/openrouter-probe.test.mjs` and 1 in `scripts/ops/openrouter-probe.mjs`. All are made-up fixtures (a fake key, a fake key label and a fake self-test key) that the redactor and no-leak tests need in the real key's shape. The same grep over the live probe's output file found 0 matches, and the real key was never printed, written or committed.

**2. [Scope, within the plan's wording] Extra candidates.** The plan asked for the research-table embedding models plus any that report 3072 or more. OpenRouter's API reports no dimensions, so the probe also tries `google/gemini-embedding-2` (the announced replacement for `gemini-embedding-001`, 22-AI-SPEC line 370) and any embedding model whose description names 3072, 4096 or 8192. Models with no ZDR endpoint are skipped without a call. One extra free `GET /key` call checks the key and reports spend as numbers. No other deviations.

## Known Stubs

None.

## Threat Flags

None. The probe sends only the fixed public sentence and prompt to OpenRouter (T-23-21) and never prints the key (T-23-20; the redactor and the stub test cover it).

## Notes for the next plans

- 23-16 must, in the `localnodes_openrouter` submodule: pin providers to ZDR-only endpoints for each fixed model (pin list in config), refuse to write any vector whose length is not 3072, and set `embeddings_engine: openrouter__openai/text-embedding-3-large` with 3072 dimensions.
- The sign-up and runbook text should tell organizers to choose "ZDR only" in OpenRouter's privacy settings, because the request-level flag follows the account's Safety Retention choice.
- Gemini backup chat model: the probe is OpenRouter-only, so there is no probe evidence for it. The ruled id `models/gemini-3.8-flash` must be checked as listed in `gemini_provider`'s configured models before use.
- Not measured: answer quality and citation behaviour of any chat candidate; truncation quality of `qwen3-embedding-8b` at 3072.

## Self-Check: PASSED

- `scripts/ops/openrouter-probe.mjs` and `scripts/ops/tests/openrouter-probe.test.mjs` exist.
- Commit b34a4bf is on `main` (`git merge-base --is-ancestor b34a4bf HEAD`).
