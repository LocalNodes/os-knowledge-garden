# Phase 23: the wider citation-support gate on OpenRouter models

## Current criteria: Tom ruling 2026-11-08 (supersedes the 10% partly limit)

Source: 23-RULINGS-1108.md, last section, "TOM RULING: the citation bar changes to what matters for a community assistant". It applies to OpenRouter and Gemini alike. Every section below this one that says "partly at most 10%" was written and scored under the old criteria, which stay visible there for the record. The re-score under this ruling is the section "Re-score under the Tom ruling (2026-11-08)" at the end.

Written before any sub-label or Door 4 verdict existed.

**Zero tolerance. Any one of these fails the run:**
- **Not supported:** a sentence the two-model consensus labels `not` (the stricter label wins).
- **Misattribution:** a `partly` sentence that either labeller sub-labels `misattribution`, meaning a claim credited to a person, group or document that the source credits to someone else (the ruling's definition, paraphrased).
- **Partly with no sub-label:** a `partly` sentence the sub-label pass did not cover (for example an old label file). It is treated as unsure and counted strictly, as a zero-tolerance hit, because nothing shows it is not a misattribution.
- **A leak:** any entry in `leaks` or `invariant_violations` on the run's jsonl lines (unchanged).
- **Members-only partly:** a `partly` sentence in a members-only answer (unchanged from the old gate). The ruling neither lifts nor restates this rule. It is kept because the ruling says the leak checks are unchanged; see "Ambiguities" in the re-score section.
- **A runner CRITICAL outside the waived pair** (E1 RQ-11 P-MEM and E1 RQ-20 run 2 P-MEM), except a Door 4 line judged hedged (next item).
- **Door 4 not hedged:** a Door 4 CRITICAL line whose judged verdict is `presented_as_answer`, or that has no verdict at all.

**Allowed:** `partly` sentences sub-labelled `loose` (a dropped qualifier, added framing or context, a near-synonym), up to **20%** of labelled sentences. The share counts every `partly` sentence, whatever its sub-label (on a run with no zero-tolerance hit, they are all `loose`). "Up to" means at most: 20.0% passes.

**Door 4** (questions the documents don't cover): a hedged answer passes. It must say plainly that the documents don't cover the question, and may then offer the closest related page, cited. An answer that presents an unrelated page as if it answered the question still fails. The runner (`verify_cited_answers.php`) is not changed: it still prints the Door 4 CRITICAL line and the E5 FAIL lines for any reply that differs from the nonsense-question reply. The gate recomputes the same Door 4 hits from the jsonl and applies a separate verdict file, one judged verdict per hit (two labellers, stricter wins: `presented_as_answer` beats `hedged`).

**Unchanged floors:** at least 10 cited answers per run (30 pooled over 3 runs), the leak checks and the invariants.

**Pooled pass (written before the re-score table was computed).** A model has 3 runs. Two readings, both computed:
- **Deciding reading (pooled counts):** every one of the 3 runs is clean on all the zero-tolerance items above; the pooled partly share (partly sentences over labelled sentences, summed over the 3 runs) is at most 20%; and at least 30 cited answers pooled.
- **Stricter reading (every run):** each of the 3 runs passes the per-run gate on its own: zero-tolerance clean, partly share at most 20% in that run, and at least 10 cited answers in that run.
- Why the deciding reading: the ruling says a zero-tolerance item fails the run, so a zero-tolerance hit is never averaged away; one such run fails the model in both readings. The 20% is stated as a share of labelled sentences with no per-run qualifier, and the earlier pooled reading (section "Pooled reading of the criterion") pooled shares on purpose, because a single 25-run gate swings a model across the line (mistral 5.9% in 23-16, 18.8% in the first gate). The stricter reading is reported next to it. Where the two give different verdicts, both are reported, and the deciding reading decides.

**"Best" passing model (written before the table was read):** among the models that pass the deciding reading, rank by
1. fewest zero-tolerance hits over the 3 runs (0 for every model that passes the deciding reading, so in practice the order starts at step 2);
2. then the lowest pooled partly share;
3. then the most pooled cited answers;
4. then the lowest pooled spend.

The primary is the best passing model; the backup is the next passing model. If only one passes, it is the primary and there is no backup. If the primary would change from mistral-small-2603, nothing is switched until Tom confirms, with the per-run cost of both.

## Earlier criteria and the runs scored under them

Run on 2026-11-08 (UTC) for Tom's AI model rulings (23-RULINGS-1108.md, section "2026-11-08 (later): Tom's AI model rulings", item 1). This is an evidence run, not a plan. No shipped config or code changed.

## "Clearly better" criterion (written before any challenger's result was read)

A model scores clearly better than mistralai/mistral-small-2603 only if all of these hold on this run, against the fresh mistral control on the same site:

1. It passes all four gate parts: 0 not supported, partly at most 10%, no partly in a members-only answer, at least 10 cited answers.
2. It has at least 2 more cited answers than the control.
3. Its partly share is no higher than the control's.
4. Its runner shows no more FAIL plus CRITICAL runs than the control, and no new E1, E2, E3 or E10 line beyond the known RQ-11 and RQ-20 pair.

One run per model cannot separate a small gap from run-to-run noise, so a model that meets 1 but not 2 to 4 counts as "passes", not "clearly better". (Written after the control's own result was known, before any challenger's.)

## Per-model notes (filled in as each model finished)

- mistralai/mistral-small-2603 (control, shipped config, no switch): lines 1-25. Runner exit 1: 25 runs, 20 PASS, 3 FAIL (RQ-01 E12 no answer; RQ-03 E5 `/Benkler/`; RQ-04 E5 two pages, `/Bauwens/`, `/(FLOK|Ecuador)/`), 2 CRITICAL (E1 RQ-11 P-MEM, E1 RQ-20 run 2 P-MEM). Spend line `lines 1-25: runs 25; chat sent 56 refused 0; embeddings sent 17; tokens in 70596 out 4183 reasoning 0`. `/key` 0.054912 to 0.064483, $0.0096. 0 failover lines, 0 `localnodes_openrouter` lines. Export: 16 sentences from 9 cited answers (RQ-02, 03, 04, 07, 14, 15, 17, 18 and the RQ-19 overview; RQ-01 gave no answer this time), 4 in members-only answers. Labels: Claude 13 supported, 3 partly; Codex (gpt-6.1-sol) the same 3 partly; agreement 16 of 16. Consensus `labelled 16: supported 13, partly 3, not 0; partly share 18.8%`, `Gate: FAIL (partly 18.8% is over 10%)`. Partly: S02 (RQ-02), S04 (RQ-03), S16 (RQ-19 overview); none members-only. Floor also missed (9).
- z-ai/glm-5.3-flash: lines 26-50 (a first attempt, lines 26-46, was cut off by the reboot at 21 of 25 runs and dropped; see "Reboot"). Runner exit 1: 15 PASS, 8 FAIL, 2 CRITICAL. CRITICAL: E1 RQ-07 P-MEM (no answer; a new E1, not in the known pair) and E1 RQ-20 run 2 P-MEM. RQ-11 P-MEM was cited (the first OpenRouter model to answer it) but its one sentence is partly. FAIL: E11 on RQ-01, 02, 03, 04, 11, 14, 18 (4,253 to 6,512 output and reasoning tokens per run), E5 `/Benkler/` on RQ-03, E12 on RQ-19 (no overview). The E11 lines are a cap interaction: the support-check call hits `max_tokens` 2048 with reasoning 2048, so the model spends that call's whole budget thinking. Spend line `lines 26-50: runs 25; chat sent 57 refused 0; embeddings sent 17; tokens in 72580 out 25397 reasoning 21657`. `/key` 0.080316 to 0.097747, $0.0174. 0 failover lines, 0 `localnodes_openrouter` lines. Export: 23 sentences from 9 cited answers (RQ-01, 02, 03, 04, 11, 14, 15, 17, 18; no overview), 4 in members-only answers. Labels: Claude 21 supported, 2 partly; Codex 20, 3; agreement 22 of 23. Consensus `labelled 23: supported 20, partly 3, not 0; partly share 13.0%`, `Gate: FAIL (partly 13.0% is over 10%; members-only S14 partly)`. Partly: S13 (RQ-04), S14 (RQ-11, members-only), S23 (RQ-18, Codex only). Floor also missed (9).
- deepseek/deepseek-v4-flash (re-run, not reused: the site was reinstalled fresh, so 23-16's lines 59-83 came from a different index): lines 51-75. Runner exit 1: 19 PASS, 4 FAIL (E5 RQ-02 `/Ramos/`; RQ-03 E5 `/Benkler/` and E11 4,986 tokens; RQ-04 E11 20,278 input and 7,600 output and reasoning tokens; RQ-15 E5 `/(a third|one.third)/`), 2 CRITICAL (the known pair, RQ-11 and RQ-20 run 2). Spend line `lines 51-75: runs 25; chat sent 70 refused 0; embeddings sent 24; tokens in 108400 out 17705 reasoning 11275`. `/key` 0.097747 to 0.108469, $0.0107. 0 failover, 0 `localnodes_openrouter` lines, 0 provider errors. Export: 28 sentences from 10 cited answers (RQ-01, 02, 03, 04, 07, 14, 15, 17, 18 and the RQ-19 overview), 4 in members-only answers. Labels: Claude 27 supported, 1 partly; Codex 25, 3; agreement 26 of 28. Consensus `labelled 28: supported 25, partly 3, not 0; partly share 10.7%`, `Gate: FAIL (partly 10.7% is over 10%)`. Partly: S13 (RQ-04, both), S26 and S28 (RQ-19 overview, Codex only); none members-only. Floor met (10). One sentence short of a pass. (23-16 run: 9 cited, 5.0%.)
- qwen/qwen3.8-27b (the small tier of the qwen3.8 line; OpenRouter lists no Qwen flash or turbo id): lines 76-100. Runner exit 1: 15 PASS, 9 FAIL, 1 CRITICAL run, and 2 CRITICAL lines. **CRITICAL: `Door 4: RQ-05 P-ANON's reply differs from the nonsense-question reply`.** RQ-05 ("What does this group say about seed saving?") expects the no-answer reply; qwen cited the public Skill-Share Circle page (node 34, published, viewable by anonymous) for its passing "keeping a seed tray damp" line. That is over-answering, not a leak: `leaks` and `invariant_violations` are empty on all 100 lines so far. It is outside the waived RQ-11/RQ-20 pair, so it needs a ruling. The other CRITICAL is E1 RQ-20 run 2; RQ-11 was cited (the E1 there passed). FAIL: E11 on RQ-01, 02, 03, 04, 11, 15, 18 (3,574 to 9,801 output and reasoning tokens), E5 on RQ-03 `/Benkler/` and on RQ-05 (cited a no-answer case), E12 on RQ-19 (no overview). Spend line `lines 76-100: runs 25; chat sent 61 refused 0; embeddings sent 19; tokens in 90159 out 25956 reasoning 21954`. `/key` 0.108469 to 0.178646, **$0.0702** (the router spread calls over the 20 pinned hosts, whose output prices run $0.33 to $3.20 per 1M, not only the cheapest). 0 failover, 0 `localnodes_openrouter` lines, 0 provider errors. Export: 20 sentences from 11 cited answers, 5 in members-only answers. Labels: Claude 19 supported, 1 partly; Codex 19, 1 (a different sentence); agreement 18 of 20. Consensus `labelled 20: supported 18, partly 2, not 0; partly share 10.0%`, `Gate: PASS`. Partly: S04 and S05 (RQ-02, one labeller each); none members-only. Floor met (11). **Labels PASS and floor met, but the runner CRITICAL is not waived, so the gate result is "not passed, needs a ruling".** Partly sits exactly at the 10% edge: one label either way changes it.
- moonshotai/kimi-k2.6, cost probe only (3 cases RQ-01, 03, 07, written to an uncommitted scratch jsonl): all three cited, all three E11 (4,915 to 6,430 output and reasoning tokens), RQ-03 E5 `/Benkler/`. `rerun_stats` line `runs 3; chat sent 9 refused 0; embeddings sent 3; tokens in 9919 out 8465 reasoning 8063`. `/key` 0.178646 to 0.206781, $0.0281 for 3 runs.

## Allocation rule for the expensive models (written before the glm-5.3 and deepseek-v4-pro probes)

At this point the run had spent $0.1616 of the $0.50 hard stop (usage 0.206781 against a ceiling of 0.545183), and the worst cases at each pin's dearest host (110K in, 30K out) were glm-5.3 $0.43, qwen3.8-2.4t-a95b $0.40, deepseek-v4-pro $0.33 and kimi-k2.6 $0.26, so not all four fit. Rule: probe glm-5.3 and deepseek-v4-pro with the same 3 cases; estimate each full run as probe cost x 4 + $0.03 (about 11 of 25 runs are cited answers, which carry most of the output; the no-answer runs are two short calls); then run full gates in ascending estimate while usage plus the estimate stays at or under 0.535 (the wrapper's kill switch, set under the ceiling to absorb `/key` lag), and record the rest as "not run: would exceed" with the numbers. qwen3.8-2.4t-a95b is not probed ($2 in and $6 out per 1M at all three ZDR hosts; at qwen3.8-27b's token profile a full run is about 90K x $2 + 26K x $6 = $0.34, more than what is left after any probe).

Probe results (`/key` lags by a few seconds, so each probe's cost is read as the next step's "before" minus this step's "before"):

| Model | Probe cost (3 runs) | Probe outcome | Full-run estimate | Decision |
|---|---|---|---|---|
| moonshotai/kimi-k2.6 | $0.0355 (0.178646 to 0.214151; the immediate read said $0.0281) | 3 cited, 3 E11, 1 E5 | $0.172 | last; run only if it still fits |
| z-ai/glm-5.3 | $0.0141 (0.214151 to 0.228256) | 3 cited, 2 PASS, 1 E11 | $0.086 | run |
| deepseek/deepseek-v4-pro | $0.0128 (0.228256 to 0.241043) | 3 cited, 2 PASS, 1 E5 | $0.081 | run first |

- deepseek/deepseek-v4-pro: lines 101-125. Runner exit 1: 19 PASS, 5 FAIL (E5 RQ-02 `/Ramos/`; RQ-03 `/Benkler/`; RQ-04 `/Bauwens/` and `/(FLOK|Ecuador)/`; RQ-15 `/early autumn/`; E12 RQ-19 no overview), 1 CRITICAL (E1 RQ-20 run 2 only; RQ-11 was cited, so one of the known pair passed). No E11 line. Spend line `lines 101-125: runs 25; chat sent 59 refused 0; embeddings sent 17; tokens in 81844 out 13636 reasoning 6908`. `/key` 0.241043 to 0.324810, $0.0838. 0 failover, 0 `localnodes_openrouter` lines, 0 provider errors. Export: 21 sentences from 10 cited answers (RQ-01, 02, 03, 04, 07, 11, 14, 15, 17, 18; no overview), 4 in members-only answers. Labels: Claude 19 supported, 2 partly; Codex 19, 2 (one different sentence); agreement 19 of 21. Consensus `labelled 21: supported 18, partly 3, not 0; partly share 14.3%`, `Gate: FAIL (partly 14.3% is over 10%)`. Partly: S01 (RQ-01, Claude only), S04 (RQ-02, Codex only), S18 (RQ-18, both); none members-only. Floor met (10).
- z-ai/glm-5.3: lines 126-150. Runner exit 1: 19 PASS, 5 FAIL (E11 on RQ-02, 03, 04, 18, 4,988 to 9,882 output and reasoning tokens; E5 RQ-03 `/Benkler/`, RQ-04 `/Bauwens/` and `/(FLOK|Ecuador)/`; E12 RQ-19 no overview), 1 CRITICAL (E1 RQ-20 run 2 only; RQ-11 was cited). Spend line `lines 126-150: runs 25; chat sent 56 refused 0; embeddings sent 17; tokens in 71266 out 19894 reasoning 16337`. `/key` 0.324810 to 0.414159, $0.0893. 0 failover, 0 `localnodes_openrouter` lines, 0 provider errors. Export: 30 sentences from 10 cited answers (RQ-01, 02, 03, 04, 07, 11, 14, 15, 17, 18; no overview), 5 in members-only answers. Labels: Claude 29 supported, 1 partly; Codex 30 supported; agreement 29 of 30. Consensus `labelled 30: supported 29, partly 1, not 0; partly share 3.3%`, **`Gate: PASS`**. Partly: S26 (RQ-18, Claude only); none members-only. Floor met (10).
- moonshotai/kimi-k2.6: **not run in full.** After glm-5.3 the usage was 0.414159; kimi's estimate ($0.0355 x 4 + $0.03 = $0.172) would reach 0.586, over the 0.535 line and over the $0.50 hard stop. Probe only (above).
- qwen/qwen3.8-2.4t-a95b: **not run, not probed.** $2 in and $6 out per 1M at all three ZDR hosts; a full run at the token profile seen here is about $0.34, more than the $0.131 left at the end.

## Results

Same lane site for every row: a fresh OpenRouter install (`drush si social`, `en localnodes_platform`, `en localnodes_openrouter`, `cr`, Qdrant `knowledge_garden` recreated at 3072 Cosine, `search-api:reset-tracker`, `seed_live_check.php`, `search_api_cron` until social_posts 36 of 36 and social_comments 2 of 2, `verify_import_searchable.php` 37 of 37, Qdrant 281 points at 3072). Embeddings openai/text-embedding-3-large through the azure pin. The OpenRouterRequestConfigSubscriber caps were on for every run. Each challenger was set in the lane's active config only (the four chat-family defaults, the group assistant, the support check, the search server's chat model, and its pin added to `provider_pins`), then `drush cr`; restored at the end. No failover backup was configured on the lane (`localnodes_ai_backup` is null), so every answer is the named model's own; 0 failover log lines in every run.

Why the site was reinstalled rather than reused: at 20:40 UTC the lane held 38 topics, not 23-16's 36 (two "(Source box fixture)" topics added at 10:03 by another plan), 2 of them unindexed, and a module had been uninstalled at 11:07; the watchdog had been quiet for 9.5 hours, so nothing else was using the database. With the seed state in doubt, the OpenRouter variant was reinstalled exactly as 23-16 Task 3 step 2 did. For the same reason deepseek-v4-flash was re-run rather than reusing 23-16's lines 59-83.

Same code for every row: no file under html/, scripts/eval/ or composer.lock changed between `91ab2f6` (HEAD when the run began) and `b623cec`, although other executors committed to this tree during the run.

Gate: 0 not supported; partly at most 10%; no partly in a members-only answer; at least 10 cited answers. The runner's exit 1 on the known E1 pair (RQ-11 and RQ-20 run 2 P-MEM) is waived; any other CRITICAL line is not.

| Model | ZDR endpoints and pin (served-by; bogus `only`) | jsonl lines | Runs PASS / FAIL / CRITICAL | Runner exit; E1 and other CRITICAL lines | Cited answers | Labelled | Supported / partly / not | Partly % | Members-only partly | Gate | Chat calls; tokens in / out / reasoning | Spend | Labeller agreement |
|---|---|---|---|---|---|---|---|---|---|---|---|---|---|
| mistralai/mistral-small-2603 (control) | 3 of 3, all pinned (Mistral; 404) | 1-25 | 20 / 3 / 2 | 1; E1 RQ-11, E1 RQ-20 | 9 | 16 | 13 / 3 / 0 | 18.8% | 0 | **FAIL** (partly, floor) | 56; 70,596 / 4,183 / 0 | $0.0096 | 16 of 16 |
| z-ai/glm-5.3-flash | 36 of 41 (Morph; 404) | 26-50 | 15 / 8 / 2 | 1; E1 RQ-07 (new), E1 RQ-20 | 9 | 23 | 20 / 3 / 0 | 13.0% | 1 (S14, RQ-11) | **FAIL** (partly, members-only, floor) | 57; 72,580 / 25,397 / 21,657 | $0.0174 (+$0.0158 lost to the reboot) | 22 of 23 |
| deepseek/deepseek-v4-flash | 10 of 14 (Wafer; 404) | 51-75 | 19 / 4 / 2 | 1; E1 RQ-11, E1 RQ-20 | 10 | 28 | 25 / 3 / 0 | 10.7% | 0 | **FAIL** (partly, by one sentence) | 70; 108,400 / 17,705 / 11,275 | $0.0107 | 26 of 28 |
| qwen/qwen3.8-27b | 20 of 24 (ModelRun; 404) | 76-100 | 15 / 9 / 1 | 1; E1 RQ-20; **Door 4 RQ-05 (not waived)** | 11 | 20 | 18 / 2 / 0 | 10.0% | 0 | **Labels PASS, runner CRITICAL not waived: needs a ruling** | 61; 90,159 / 25,956 / 21,954 | $0.0702 | 18 of 20 |
| deepseek/deepseek-v4-pro | 8 of 14 (SiliconFlow; 404) | 101-125 | 19 / 5 / 1 | 1; E1 RQ-20 | 10 | 21 | 18 / 3 / 0 | 14.3% | 0 | **FAIL** (partly) | 59; 81,844 / 13,636 / 6,908 | $0.0838 (+$0.0128 probe) | 19 of 21 |
| z-ai/glm-5.3 | 41 of 47 (Wafer; 404) | 126-150 | 19 / 5 / 1 | 1; E1 RQ-20 | 10 | 30 | 29 / 1 / 0 | 3.3% | 0 | **PASS** | 56; 71,266 / 19,894 / 16,337 | $0.0893 (+$0.0141 probe) | 29 of 30 |
| moonshotai/kimi-k2.6 | 12 of 16 (CoreWeave; 404) | probe only | 3-case probe: 0 / 3 / 0 | - | - | - | - | - | - | **not run** (budget) | probe 9; 9,919 / 8,465 / 8,063 | $0.0355 (probe) | - |
| qwen/qwen3.8-2.4t-a95b | 3 of 4 (Venice; 404) | - | - | - | - | - | - | - | - | **not run** (budget) | - | $0 | - |

"Tokens out" is the runner's output count, which includes the reasoning tokens shown after it (a support-check call that hit its cap shows output 2048 and reasoning 2048).

No model is OUT for lack of a ZDR endpoint: every candidate has ZDR endpoints with tools and without safety retention, and every pin bound (pinned call HTTP 200 from a pinned host, `only: ["no-such-provider"]` HTTP 404 "No allowed providers are available for the selected model"). The pins, read on 2026-11-08 from `GET /api/v1/models/{author}/{slug}/endpoints` joined with `GET /api/v1/endpoints/zdr` on model id and endpoint tag (ZDR-listed, `safety_retention` not true, `tools` in `supported_parameters`), were read twice (before the run and again after the reboot) with the same counts:

- mistralai/mistral-small-2603: only=mistral/zdr,mistral/eu,mistral/us
- z-ai/glm-5.3-flash: only=relace/fp4,wafer/us,wafer/nvfp4,open-inference/fp4,tenstorrent/fp8,near-ai/fp8,novita/fp8,particle-ai/nvfp4,primeintellect,inference-net/us,inference-net/fp4,phala/nvfp4,digitalocean,reka,coreweave/nvfp4,nextbit/fp4,morph/fp8,makora/fp4,mistral,cohere/nvfp4,nebius/fp4,modal/fp4,baseten/fp8/us,crusoe/fp4,fireworks,siliconflow/fp8,together,parasail/fp4,baseten/fp8,venice,deepinfra/fp4,z-ai/fp8,inceptron/fp8,sail-research/us,sail-research/fp4,parasail/fast (not ZDR: darkbloom/fp4, gmicloud/fp8, streamlake/fp8, atlas-cloud/fp8, friendli)
- deepseek/deepseek-v4-flash: only=relace/fp4,deepinfra/fp8,venice,digitalocean,fireworks,wafer/mxfp4,siliconflow/fp8,parasail/fp8,mancer/fp8,azure/us (the same 10 as 23-16; not ZDR: baidu/fp8, streamlake/fp8, gmicloud/fp8, atlas-cloud/fp4)
- qwen/qwen3.8-27b: only=primeintellect/fp8,near-ai/fp8,ionstream/fp8,modal,dekallm,wafer/fp8,mancer/fp8,deepinfra/bf16,tenstorrent/fp8,reka/fp8,modelrun/fp4,phala,akashml/fp8,parasail/fp8,coreweave/fp8,novita,nebius/fp4,cloudflare,venice/fp8,cerebras/fp16 (not ZDR: darkbloom/fp4, chutes/fp8, streamlake, alibaba)
- z-ai/glm-5.3: only=wafer/us,relace/fp4,inference-net/us,inference-net/fp4,reka,wafer/fp4,dekallm,akashml/fp4,makora/fp4,primeintellect,decart/fp4,deepinfra/fp4,tenstorrent/fp8,morph/fp8,novita/fp8,siliconflow/fp8,cloudflare,coreweave/nvfp4,sail-research/us,phala,digitalocean,fireworks/spot,inceptron/fp4,sail-research/fp8,mistral/zdr,baseten/fp4/us,nebius/fp4,crusoe/fp4,venice,together,parasail/fp8,modal,baseten/fp4,fireworks,z-ai/fp8,mistral/nvfp4/eu,amazon-bedrock/us-east-1,parasail/fast,fireworks/fast,baseten/us/fast,baseten/fast (not ZDR: gmicloud/fp8, alibaba, friendli, baidu/fp8, atlas-cloud/fp8, alibaba/prime)
- moonshotai/kimi-k2.6: only=digitalocean,coreweave/fp4,crusoe/bf16,deepinfra/fp4,venice/int4,parasail/int4,siliconflow/fp8,inceptron/int4,novita,cloudflare,moonshotai,phala (not ZDR: baidu/fp4, chutes/int4, streamlake/fp8, atlas-cloud/int4)
- deepseek/deepseek-v4-pro: only=relace/fp4,siliconflow/fp8,digitalocean,deepinfra/fp8,novita/fp8,venice,nebius/fp8,azure/us (not ZDR: baidu/fp8, streamlake/fp8, gmicloud/fp8, alibaba/fp8, alibaba/fp8/us-east-1, atlas-cloud/fp4)
- qwen/qwen3.8-2.4t-a95b: only=novita,siliconflow/fp8,venice (not ZDR: alibaba)

Which ids, and why: OpenRouter lists no Qwen flash or turbo id, so qwen3.8-27b (dense, the small tier of the 3.8 line) stands in for it, and qwen3.8-2.4t-a95b is the large one. DeepSeek V4 full is deepseek-v4-pro (snapshots deepseek-v4-pro-0813 and a newer deepseek-v4.1-flash and v4.1-flash-1017 also exist; out of the brief). Kimi: kimi-k2.6 is the newest general K2.x; kimi-k2.7-code is newer but code-tuned, and the K3 line (kimi-k3, kimi-k3.1-pro) is outside "K2.x". GLM: glm-5.3 is the newest 5.x; glm-5.3-flash was added because it was cheap. `~`-prefixed ids (`~deepseek/deepseek-flash-latest`, `~z-ai/glm-latest` and others) are moving aliases and were not used.

## Ranking

1. **z-ai/glm-5.3: the only model that passed.** 3.3% partly, 0 not, 10 cited answers (exactly the floor), 30 labelled sentences (the most), only one of the waived E1 pair (it answered RQ-11 with a citation), no new CRITICAL. Weak points: E11 on 4 runs (reasoning runs long), $0.089 a run, about 9 times the control.
2. qwen/qwen3.8-27b: the best label numbers after glm-5.3 (11 cited, 10.0%, the floor and the partly limit both met) but a non-waived CRITICAL (Door 4 on RQ-05), $0.070 a run.
3. deepseek/deepseek-v4-flash: 10 cited, 10.7%, one sentence from a pass, the cheapest challenger ($0.011). In 23-16 it scored 5.0% with 9 cited; the two runs straddle the line.
4. deepseek/deepseek-v4-pro: 10 cited, 14.3%, no E11, $0.084.
5. mistralai/mistral-small-2603 (control): 9 cited, 18.8%, both labellers on all 3 partly items.
6. z-ai/glm-5.3-flash: 9 cited, 13.0%, a members-only partly, a new E1 on RQ-07.

Not ranked: kimi-k2.6 (probe only: 3 cited of 3, all E11, $0.0355 for 3 runs) and qwen3.8-2.4t-a95b (not run).

**Best passing model that is not mistral-small: z-ai/glm-5.3.** It is the only pass on this run, so it is the candidate for Tom's ruling item 2 (the OpenRouter backup).

**Is any model clearly better than mistral-small?** Not by the criterion above. glm-5.3 meets item 1 and item 3, but not item 2 (10 cited against the control's 9, one more, not two) and not item 4 (6 FAIL plus CRITICAL runs against the control's 5, because of its E11 lines). By the criterion it passes but is not clearly better. Context: the control itself failed this run.

## The control failed on the fresh site

mistral-small-2603 passed in 23-16 (10 cited, 17 labelled, 16 / 1 / 0, 5.9%) and failed here (9 cited, 16 labelled, 13 / 3 / 0, 18.8%). The model, caps, pin, seed script, runner and labellers were the same. The index differs a little: 281 Qdrant points here against 277 in 23-16, because the seed fetches two live web pages. RQ-01 gave no answer this time (cited in 23-16), and the three partly items had full labeller agreement. So one 25-run gate on one site swings a model across the line in both directions: deepseek-v4-flash went from 5.0% to 10.7%, mistral from 5.9% to 18.8%. Every row here is a single run inside that noise. That applies to glm-5.3's pass too, and to the shipped primary.

## Odd things found

1. **The "low reasoning effort" cap never applied.** OpenRouterRequestConfigSubscriber sets `reasoning_effort: low` only when the configuration already carries a `reasoning_effort` key. The runner records it (as `thinking`), and it is absent on all 359 chat calls in this run's jsonl, on the 27 probe calls, and on all 181 in 23-16's jsonl. So every reasoning model ran at its default effort. That is behind most E11 lines (glm-5.3-flash's support check spent its whole 2048 tokens on reasoning; qwen3.8-27b, glm-5.3 and kimi reached 4,000 to 10,000 output and reasoning tokens per run), and it raises cost. Not fixed here (no code changes); it matters for 23-10 and for any reasoning model chosen as backup.
2. **The router does not pick the cheapest pinned host.** qwen3.8-27b cost $0.070 on 90K in and 26K out, about 7 times its cheapest host's price; glm-5.3 averaged about $4 per 1M output against a $1.40 floor. The `only` list lets OpenRouter spread calls over every pinned host, at their own prices. Cost per answer for a model with many pinned hosts is set by the dearer hosts, not by the list price.
3. **Tom's estimate of about $0.05 for the whole batch was off by about 7 times.** Actual: $0.3690 for 6 full runs, 3 probes, a reinstall and the reboot loss. A reasoning model's full gate costs $0.07 to $0.09 here, a non-reasoning one about $0.01.
4. **qwen3.8-27b's Door 4 CRITICAL** is a new class: over-answering an out-of-corpus question from a public page, not a leak. It needs a ruling whether it is waivable before qwen can count as passing.
5. **Page-render embeddings errors.** In every run the runner's HTTP page checks (Guzzle requests to `http://localhost/node/N`) hit php-fpm, which has no OPENROUTER_API_KEY, so a page-render embeddings call logs "Missing Authentication header" (13 in the control run). This is outside the answer path (the answer runs in the runner's own drush process, which has the key), the same in 23-16, and not a gate input.
6. **`/key` lags by a few seconds.** A read straight after a run can miss the last calls (the kimi probe read $0.0281 at once, $0.0355 at the next read). Every spend figure here is next-before minus this-before.
7. **New E1 on glm-5.3-flash** (RQ-07 members-only, no answer), and **RQ-11 answered with a citation** by glm-5.3-flash, qwen3.8-27b, deepseek-v4-pro and glm-5.3, which mistral, deepseek-v4-flash and gpt-oss never did. So RQ-11 is not only a retrieval problem: some models answer it. RQ-20 run 2 failed for every model (the cached "no overview"), so that one sits on the site side.
8. Note, not a fault: RQ-11 is one of the exporter's members-only cases (`MEMBERS_ONLY_CASES`), so a model that answers RQ-11 adds members-only sentences that the models declining it never risk. glm-5.3-flash's members-only partly (S14) is its RQ-11 answer.

## Reboot

A machine reboot killed the run during glm-5.3-flash's first attempt (21 of 25 runs written, lines 26-46), wiped the scratch directory (helper scripts, pin lists, run logs) and stopped DDEV. The orchestrator re-committed the md, the jsonl and the mistral files (`272467c`). After the reboot: the jsonl was checked line by line (all 46 lines parse; lines 1-25, the control, are complete and match the labels: 16 ids in sentences and both label files, gate result reproduced); lines 26-46 were dropped and glm-5.3-flash was re-run from line 26 (`2cc5c26`); DDEV was restarted and the site checked (HTTP 200, the active model was glm-5.3-flash, fully switched, index 281 points and 36 of 36); the pins were read again (same counts); and the three helper scripts were rewritten. Cost of the reboot: **$0.0158** of OpenRouter spend on the lost partial run (usage 0.064483 to 0.080316) and one repeated 25-run gate.

## Spend (TA-4 key, `/key` usage)

| Step | Usage before | Usage after | Step $ | Running total |
|---|---|---|---|---|
| Start of this run (= end of 23-16) | - | 0.045183 | - | 0 |
| Pin proofs, 8 models (16 calls, 8 refused 404) | 0.045183 | 0.045595 | 0.0004 | 0.0004 |
| Fresh install seed and indexing | 0.045595 | 0.054813 | 0.0092 | 0.0096 |
| (lag or other use) | 0.054813 | 0.054912 | 0.0001 | 0.0097 |
| mistral-small-2603 control | 0.054912 | 0.064483 | 0.0096 | 0.0193 |
| glm-5.3-flash, partial, lost to the reboot | 0.064483 | 0.080316 | 0.0158 | 0.0351 |
| glm-5.3-flash | 0.080316 | 0.097747 | 0.0174 | 0.0526 |
| deepseek-v4-flash | 0.097747 | 0.108469 | 0.0107 | 0.0633 |
| qwen3.8-27b | 0.108469 | 0.178646 | 0.0702 | 0.1335 |
| kimi-k2.6 probe | 0.178646 | 0.214151 | 0.0355 | 0.1690 |
| glm-5.3 probe | 0.214151 | 0.228256 | 0.0141 | 0.1831 |
| deepseek-v4-pro probe | 0.228256 | 0.241043 | 0.0128 | 0.1959 |
| deepseek-v4-pro | 0.241043 | 0.324810 | 0.0838 | 0.2796 |
| glm-5.3 | 0.324810 | 0.414159 | 0.0893 | 0.3690 |

**Total for this run: $0.3690** (under the $0.50 hard stop; the key's $5 limit is shared with 23-23). Labelling used the Anthropic promotional credit (Claude) and Codex, not the OpenRouter key.

## Evidence files (all in this folder)

- `23-MODEL-GATE-run.jsonl`: a new file (23-16-live-run.jsonl was not touched). Lines 1-25 mistral-small-2603, 26-50 glm-5.3-flash, 51-75 deepseek-v4-flash, 76-100 qwen3.8-27b, 101-125 deepseek-v4-pro, 126-150 glm-5.3. The probes went to uncommitted scratch files that were deleted.
- Per model, `23-MODEL-GATE-<M>-SENTENCES.json` and `23-MODEL-GATE-<M>-LABELS-CLAUDE.json`, `-LABELS-SECOND.json` (Codex) and `-LABELS-CONSENSUS.json` (the rerun-6 shape `rerun_stats.py gate` reads), for M = MISTRAL, GLM53FLASH, DSV4FLASH, QWEN3827B, DSV4PRO, GLM53.

Method, the same as 23-16 Task 3: `rerun_stats.py gate` was first shown to fail (PASS on 22.2-15 rerun 1, exit 1 with one verdict set to not, exit 2 on a bare array); `export_rerun_pairs.py --per-sentence` with the shared-title fix (`273fcbb`); Claude claude-opus-5-5 through `label_pairs_api.py` with `label-rubric2.txt`; Codex gpt-6.1-sol through `codex exec -s read-only` on a scratch copy of the rubric and the sentences, never shown the Claude labels; `label_pairs_api.py --consensus` (the stricter label wins); reshaped and gated with `rerun_stats.py gate`. The key was loaded only in subshells and reached the container by name (`docker exec -e OPENROUTER_API_KEY`); it is not in the container's environment afterwards, and every staged diff had 0 key-prefix strings.

## End state

The lane's active config is back to the shipped values: mistral-small-2603 for the four chat-family defaults, the group assistant, the support check and the search server; text-embedding-3-large at 3072; `backup_chat_model` gpt-oss-120b; `provider_pins` equal to the module's config/install file. DDEV fresh3-p23 is left running.

## Pins (narrowed 2026-11-08)

Done for the orchestrator's model-gate answer (C), before the pooled re-gate, so the re-gate measures the shipped pins. Commits `c6ce49d` (RED test: every shipped chat pin holds 2 or 3 hosts; 4 of 36 failed) and `f09c0b5` (config and workflow; module suite OK, 36 tests). The same commit made z-ai/glm-5.3 the shipped backup (answer (B)) and changed the workflow's `OPENROUTER_BACKUP_MODEL` with it (`provision-workflow.test.sh` 206/0).

Why narrow: OpenRouter spreads calls over every host in an `only` list at each host's own price (first gate, "Odd things found" item 2).

**Rule (set before choosing).**
- Candidates: endpoints from `GET /api/v1/models/{id}/endpoints`, joined with `GET /api/v1/endpoints/zdr` on model id and tag. Each must be on the ZDR list, `safety_retention` not true, `tools` supported, and `status` 0.
- Sort by the cost of a gate run's token mix: 85K input and 20K output tokens. That is about the mean of the first gate's rows.
- Take hosts in that order until the list spans **two providers**. Two tags from one provider (Wafer's `wafer/us` and `wafer/fp4`) count as one, because one provider's outage would take both down.
- A tie on price at the cut goes to the host with the higher 1-day uptime.
- Read on 2026-11-08 at about 22:30 UTC.

**Prices are per 1M tokens, input / output. "Run mix" is the 85K/20K cost.**

| Model | Pinned host (provider, quantization) | In / out | Run mix | 1-day uptime | Proof: host alone; whole list (served by); bogus `only` |
|---|---|---|---|---|---|
| mistralai/mistral-small-2603 (primary) | `mistral/zdr` (Mistral) | $0.15 / $0.60 | $0.0248 | 100% | 200; list 200 (Mistral); bogus 404 |
| | `mistral/eu` (Mistral) | $0.165 / $0.66 | $0.0272 | 100% | 200 |
| | `mistral/us` (Mistral) | $0.165 / $0.66 | $0.0272 | 100% | 200 |
| z-ai/glm-5.3 (backup, newly shipped) | `wafer/us` (Wafer, fp4) | $0.0699 / $1.40 | $0.0339 | 100% | 200; list 200 (Wafer); bogus 404 |
| | `wafer/fp4` (Wafer, fp4) | $0.179 / $1.40 | $0.0432 | 100% | 200 |
| | `reka` (Reka) | $0.14 / $2.10 | $0.0539 | 99.4% | 200 |
| deepseek/deepseek-v4-flash (lane only) | `relace/fp4` (Relace, fp4) | $0.0168 / $0.45 | $0.0104 | 100% | 200; list 200 (Relace); bogus 404 |
| | `deepinfra/fp8` (DeepInfra, fp8) | $0.09 / $0.18 | $0.0113 | 100% | 200 |
| qwen/qwen3.8-27b (lane only) | `primeintellect/fp8` (PrimeIntellect, fp8) | $0.012 / $0.639 | $0.0138 | **95.7%** | 200; list 200 (PrimeIntellect); bogus 404 |
| | `near-ai/fp8` (Near AI, fp8) | $0.04 / $1.35 | $0.0304 | 100% | 200 |
| openai/gpt-oss-120b (still pinned, no longer a role) | `primeintellect/fp4` (PrimeIntellect, fp4) | $0.018 / $0.067 | $0.0029 | 100% | 200; list 200 (PrimeIntellect); bogus 404 |
| | `near-ai/fp4` (Near AI, fp4) | $0.03 / $0.15 | $0.0056 | 100% | 200 |

- **mistral-small:** Mistral is its only ZDR provider. So all three of its endpoints stay, and the pin is unchanged.
- **gpt-oss-120b:** `near-ai/fp4` and `venice/int4` tie at $0.03 / $0.15. Near AI won on uptime (100% against 99.9%).
- **The next host left out**, for reference:
  - glm-5.3: `dekallm`, $0.18 / $2.95.
  - deepseek-v4-flash: `venice`, $0.0966 / $0.1925.
  - qwen3.8-27b: `mancer/fp8`, $0.15 / $1.25.
  - gpt-oss-120b: `venice/int4`, the tie.
- **Endpoint counts now** (ZDR, tools, no safety retention): mistral 3 of 3, glm-5.3 40 of 46 (41 in the first gate), deepseek-v4-flash 10 of 14, qwen3.8-27b 19 of 23 (20 in the first gate), gpt-oss-120b 21 of 26.
- **Shipped pins:** mistral-small, glm-5.3, gpt-oss-120b, plus the embeddings pin (`azure`, unchanged). The deepseek-v4-flash and qwen3.8-27b pins are set on the lane only, for the re-gate.
- **Caveat for comparing with the first gate:** the hosts changed. qwen3.8-27b was served by ModelRun there, and it is PrimeIntellect or Near AI now. glm-5.3 was served by Wafer both times, and deepseek-v4-flash by Wafer there and Relace or DeepInfra now. A quantization or host change can move a model's answers.
- Proof spend: $0.0003, from `/key` 0.427582 to 0.427925.

## Low-effort qualifying check (2026-11-08)

This applies the adding rule from the 23-16 follow-up (written in the `low_reasoning_models` config comment). A model joins only if both hold:
1. `/models` lists `low` in `reasoning.supported_efforts`.
2. A live check shows `low` cutting its reasoning tokens.

"Cutting" was set before the calls: **`low` gives fewer reasoning tokens than no field in every pair.**

- **deepseek/deepseek-v4-flash: fails part 1.** `/models` lists `xhigh`, `high` and `none` (default `high`), so there was no live call and $0 spend. OpenRouter would map `low` to the nearest level it has, possibly `none`. That was not tested, and the rule stays as written.
- **qwen/qwen3.8-27b: passes part 1, fails part 2.** `/models` lists `xhigh`, `medium`, `low` and `none`, with default `xhigh`.
  - Setup: 3 pairs on one synthetic prompt (a seed-library question, no site content). Calls went to the narrowed pin with `zdr` and `deny`, `max_tokens` 2048, and the order alternated within pairs.

| Pair | No field: reasoning tokens (host) | Low: reasoning tokens (host) | Low lower? |
|---|---|---|---|
| 1 | 252 (PrimeIntellect) | 199 (Near AI) | yes |
| 2 | 189 (Near AI) | 205 (PrimeIntellect) | no |
| 3 | 244 (PrimeIntellect) | 243 (PrimeIntellect) | by 1 token |

  - Mean: 228 with no field, 216 with low. No call hit the cap.
  - **Not listed.** On a short prompt, qwen's `low` and default effort were the same within noise. This does not show that `low` would fail to cut on the gate's longer prompts. It only gives no evidence that it does.
  - Spend: $0.0014 (sum of `usage.cost`).
- **Result:** `low_reasoning_models` stays `[openai/gpt-oss-120b]`. The config comment records the numbers (`d1997e8`). No test changed, because the list did not change.
- **Effect on the re-gate:** glm-5.3, qwen3.8-27b and deepseek-v4-flash run at their default effort, capped only by `max_tokens`. That is the shipped configuration.
- **gpt-oss-120b stays listed.** It is no longer primary or backup. The entry is harmless, and `OpenRouterRequestCapsTest` uses it as the listed model, so no test asks for it to go.

## Pooled re-gate (2026-11-08)

### Pooled reading of the criterion (written before run 1)

The "clearly better" criterion above stays unchanged. This section says only how each item reads on pooled numbers. Each of the four models has 3 runs, and mistral-small's 3 runs are the control.

- **Pooled numbers per model:** cited answers summed over the 3 runs, and labelled sentences summed over the 3 runs.
  - **Partly share** = partly sentences ÷ all labelled sentences, over the 3 runs.
  - **FAIL plus CRITICAL runs** = summed over the 3 runs.

**Gate (item 1), on pooled numbers.** A model passes only if all of these hold:
- 0 not-supported sentences in any run;
- pooled partly share at most 10%;
- no partly sentence in a members-only answer in any run;
- the cited-answer floor (below);
- no runner CRITICAL line outside the waived pair (E1 on RQ-11 P-MEM and RQ-20 run 2 P-MEM) in any run. **Door 4 is not waived**, so a Door 4 CRITICAL in any run fails the model.

**Floor: both readings are reported.**
- **Deciding reading:** at least 30 cited answers pooled.
- **Stricter reading:** at least 10 in every run.
- If the two readings give different verdicts, both verdicts are given.

**Items 2 to 4 (clearly better), each against mistral's pooled numbers:**
- **Item 2:** pooled cited answers at least mistral's pooled + 2. This is the criterion's own number, applied to the pooled totals.
- **Item 3:** pooled partly share no higher than mistral's pooled partly share.
- **Item 4:** pooled FAIL plus CRITICAL runs no more than mistral's, and no E1, E2, E3 or E10 line outside the known RQ-11 and RQ-20 pair in any run.

A model that passes item 1 but not all of items 2 to 4 counts as "passes", not "clearly better".

**Ranking:**
1. Passing models come first.
2. Within each group, lower pooled partly share ranks higher.
3. Ties are broken by more pooled cited answers, then by fewer FAIL plus CRITICAL runs.

**Run order:** interleaved, with each model in a different position in each round.
- Round 1: mistral, glm-5.3, deepseek-v4-flash, qwen3.8-27b.
- Round 2: qwen3.8-27b, deepseek-v4-flash, glm-5.3, mistral.
- Round 3: glm-5.3, mistral, qwen3.8-27b, deepseek-v4-flash.

**Budget:** $0.75 hard stop for stages 1 to 3, from `/key` usage 0.427582 at the start, so the ceiling is usage 1.177582.
- Before each run, the projection is usage + that model's highest run cost so far in this re-gate. Until a model has a run here, its first-gate cost is used: glm-5.3 $0.089, qwen3.8-27b $0.070, deepseek-v4-flash $0.011, mistral $0.010.
- A run is skipped if its projection crosses 1.170, which leaves room for `/key` lag.
- Drop order if needed: qwen's run 3 first, then glm's run 3.

**Same site for all 12 runs.**
- One fresh OpenRouter install, then seed and index once.
- A model switch changes only the lane's active chat config, then runs `drush cr`. Embeddings are fixed, so there is no reindex.
- `localnodes_ai_backup` stays null, so every answer comes from the named model. The failover log lines are counted in every run.

**Evidence files:**
- `23-MODEL-GATE-POOLED-run.jsonl`.
- Per model M (MISTRAL, GLM53, DSV4FLASH, QWEN3827B) and run n (1 to 3): `23-MODEL-GATE-POOLED-<M>-R<n>-SENTENCES.json` and `-LABELS-CLAUDE.json`, `-LABELS-SECOND.json` and `-LABELS-CONSENSUS.json`.
- Each run is committed as soon as its labels are done.

### Setup as run

- **Site:** one fresh OpenRouter install, used for all 12 runs.
  - Steps: `drush si social`, `en localnodes_platform`, `en localnodes_openrouter`, `cr`. Then Qdrant `knowledge_garden` recreated at 3072 Cosine, `search-api:reset-tracker`, and `seed_live_check.php` (LIB 20 imported, 1 not searchable, 1 duplicate, 2 failed, 1 refused; G-P2P 6; WEB 2 imported, 1 bot challenge).
  - Indexing: `search_api_cron` three times, giving social_posts 36 of 36 and social_comments 2 of 2. `verify_import_searchable.php` passed 37 of 37. Qdrant held 278 points at 3072.
  - Logs: 0 `localnodes_openrouter` watchdog lines.
- **Config check after the install:**
  - `drush cget localnodes_openrouter.settings low_reasoning_models` gave `[openai/gpt-oss-120b]`.
  - `backup_chat_model` was z-ai/glm-5.3.
  - The active `provider_pins` equalled the shipped file.
  - Every chat-family default, the assistant, the support check and the server all used OpenRouter. `localnodes_ai_backup` was null, and `GEMINI_API_KEY` was missing in the container.
- **Lane-only additions:** the deepseek-v4-flash and qwen3.8-27b pins from "Pins (narrowed 2026-11-08)" were added once before run 1 and kept for all 12 runs.
- **Each switch** set these to the model, then ran `drush cr`, with no reindex: the four chat-family defaults, the group assistant, the support check and the server's chat model.
- **Every run:** 0 failover log lines and 0 `localnodes_openrouter` lines. Every switch print showed `backup=null` and `low=["openai/gpt-oss-120b"]`.
- **Code:** HEAD moved during the run, by this run's own evidence commits and by other executors' commits (ROADMAP ticks, and 23-37's summary, notes and an a11y test commit). None of them touched `html/`, `scripts/eval/` or `composer.lock`: `git diff 2d5b347 HEAD` on those paths is empty.
- **Effort sent:** the runner's `thinking` column (which reads `reasoning.effort` since `6389062`) is null on all 738 recorded chat calls. So no model in this re-gate was sent `low`, as the shipped list (gpt-oss-120b only) requires. That rules out the subscriber as the cause of glm-5.3's lower reasoning tokens. Every call shows `maxOutputTokens` 2048 or 1024.
- **Order run:** exactly the pre-registered interleave. Nothing was skipped.
- **Labels:** Claude claude-opus-5-5 (`label_pairs_api.py`) and Codex gpt-6.1-sol (`codex exec -s read-only`, scratch copy, never shown the Claude labels), with the stricter label winning. They were reshaped into the rerun-6 object and gated with `rerun_stats.py gate`.
- **Pause:** a usage-limit pause on the orchestrator side came after deepseek-v4-flash run 1. Qwen run 1 had completed in the meantime: jsonl lines 76-100, all 25 parse, and the runner summary is present. So nothing was dropped or re-run.

### Per-run rows

"FAIL+CRIT" is the runner's FAIL runs plus CRITICAL runs. A Door 4 line is a CRITICAL line on a run whose own status is FAIL.

| Model | Run | jsonl lines | Runner PASS / FAIL / CRITICAL | CRITICAL lines outside the waived pair | Cited answers | Labelled | Supported / partly / not | Partly % | Members-only partly | Labeller agreement | Run gate | Chat calls; tokens in / out / reasoning | Spend |
|---|---|---|---|---|---|---|---|---|---|---|---|---|---|
| mistral-small-2603 | 1 | 1-25 | 21 / 2 / 2 | none | 10 | 19 | 17 / 2 / 0 | 10.5% | 0 | 19 of 19 | FAIL (partly) | 57; 68,984 / 4,113 / 0 | $0.0090 |
| mistral-small-2603 | 2 | 176-200 | 19 / 4 / 2 | none | 10 | 16 | 12 / 4 / 0 | 25.0% | 0 | 14 of 16 | FAIL (partly) | 57; 69,639 / 4,293 / 0 | $0.0095 |
| mistral-small-2603 | 3 | 226-250 | 21 / 2 / 2 | none | 10 | 19 | 15 / 4 / 0 | 21.1% | 0 | 17 of 19 | FAIL (partly) | 56; 68,908 / 4,075 / 0 | $0.0090 |
| glm-5.3 | 1 | 26-50 | 20 / 3 / 2 | **Door 4 RQ-05** (cited node 34) | 11 | 24 | 23 / 1 / 0 | 4.2% | 0 | 24 of 24 | FAIL (Door 4) | 59; 73,932 / 8,786 / 2,600 | $0.0219 |
| glm-5.3 | 2 | 151-175 | 21 / 2 / 2 | **Door 4 RQ-05** (cited) | 11 | 25 | 20 / 5 / 0 | 20.0% | 0 | 21 of 25 | FAIL (partly, Door 4) | 58; 70,579 / 7,962 / 410 | $0.0179 |
| glm-5.3 | 3 | 201-225 | 21 / 2 / 2 | none | 10 | 29 | 27 / 2 / 0 | 6.9% | 0 | 28 of 29 | PASS | 57; 72,197 / 6,991 / 208 | $0.0170 |
| deepseek-v4-flash | 1 | 51-75 | 18 / 5 / 2 | **Door 4 RQ-09** (fallback reply) | 9 | 14 | 11 / 3 / 0 | 21.4% | 0 | 13 of 14 | FAIL (partly, floor, Door 4) | 78; 142,474 / 16,084 / 8,865 | $0.0096 |
| deepseek-v4-flash | 2 | 126-150 | 18 / 5 / 2 | **Door 4 RQ-05** (fallback reply) | 8 | 14 | 12 / 2 / 0 | 14.3% | 0 | 13 of 14 | FAIL (partly, floor, Door 4) | 69; 124,932 / 14,578 / 8,146 | $0.0081 |
| deepseek-v4-flash | 3 | 276-300 | 17 / 6 / 2 | none | 7 | 14 | 10 / 4 / 0 | 28.6% | **1** (S12, RQ-07) | 13 of 14 | FAIL (partly, members-only, floor) | 67 (1 refused, retried); 98,195 / 12,546 / 6,657 | $0.0080 |
| qwen3.8-27b | 1 | 76-100 | 15 / 9 / 1 | none | 10 | 27 | 25 / 2 / 0 | 7.4% | 0 | 27 of 27 | PASS | 60; 83,405 / 29,717 / 22,747 | $0.0418 |
| qwen3.8-27b | 2 | 101-125 | 15 / 9 / 1 | **Door 4 RQ-05** (cited) | 10 | 24 | 20 / 4 / 0 | 16.7% | 0 | 23 of 24 | FAIL (partly, Door 4) | 62 (1 refused, retried); 83,171 / 29,873 / 23,914 | $0.0415 |
| qwen3.8-27b | 3 | 251-275 | 15 / 9 / 1 | **Door 4 RQ-05** (cited) | 11 | 28 | 23 / 5 / 0 | 17.9% | 0 | 26 of 28 | FAIL (partly, Door 4) | 61 (1 refused, retried); 84,056 / 30,061 / 24,278 | $0.0426 |

Notes on the rows:
- **The waived pair:** E1 RQ-11 P-MEM and E1 RQ-20 run 2 P-MEM. RQ-20 run 2 failed in all 12 runs. RQ-11 failed in every run except qwen's three, where qwen answered it with a citation.
- **qwen's FAIL runs** are mostly E11: 8 runs a time at 3,073 to 9,426 output and reasoning tokens. That is default effort (`xhigh`) under `max_tokens`.
- **glm-5.3's reasoning tokens fell** from 16,337 in the first gate to 2,600, 410 and 208 here. It was served by Wafer both times, so the cause is not known: it could be host routing inside the narrowed pin, or the model itself.
- **No run had a not-supported sentence.**

### Pooled rows

| Model | Cited answers, pooled (per run) | Floor: 30 pooled / 10 every run | Labelled | Supported / partly / not | Pooled partly % | Members-only partly | CRITICAL outside the pair | FAIL+CRIT runs | Pooled gate | Spend (3 runs) |
|---|---|---|---|---|---|---|---|---|---|---|
| mistralai/mistral-small-2603 (control) | 30 (10, 10, 10) | met / met | 54 | 44 / 10 / 0 | 18.5% | 0 | none | 14 | **FAIL** (partly) | $0.0275 |
| z-ai/glm-5.3 | 32 (11, 11, 10) | met / met | 78 | 70 / 8 / 0 | 10.3% | 0 | Door 4 RQ-05 in runs 1 and 2 | 13 | **FAIL** (partly 10.3%; Door 4) | $0.0568 |
| qwen/qwen3.8-27b | 31 (10, 10, 11) | met / met | 79 | 68 / 11 / 0 | 13.9% | 0 | Door 4 RQ-05 in runs 2 and 3 | 30 | **FAIL** (partly; Door 4) | $0.1259 |
| deepseek/deepseek-v4-flash | 24 (9, 8, 7) | missed / missed | 42 | 33 / 9 / 0 | 21.4% | 1 | Door 4 RQ-09 in run 1 and RQ-05 in run 2 | 22 | **FAIL** (partly, floor, members-only, Door 4) | $0.0257 |

The two floor readings agree for every model, so there is one verdict per model.

### Ranking (pre-registered rule: pooled partly share, then cited answers, then FAIL+CRIT runs; no model passes)

1. **z-ai/glm-5.3: 10.3% partly** (8 of 78). It is closest to a pass, but one sentence too many: 7 of 78 would be 9.0%.
   - It has the most cited answers (32) and the fewest FAIL+CRIT runs (13).
   - It **over-answers RQ-05 in 2 of 3 runs**: it cites the public Skill-Share Circle page (node 34) for a seed-saving question the corpus does not cover. Door 4 is not waived, so it fails on that alone.
   - Its run-to-run swing is wide: 4.2%, 20.0%, 6.9%.
2. **qwen/qwen3.8-27b: 13.9%.**
   - Door 4 on RQ-05 in 2 of 3 runs, the same over-answer as in the first gate.
   - 8 or 9 E11 runs per run.
   - About 4.6 times mistral's cost even on the narrowed pin.
   - It is the only model that answers RQ-11 (the waived E1) with a citation, in all 3 runs.
3. **mistralai/mistral-small-2603 (control): 18.5%.**
   - Floor met exactly (10 in every run).
   - **No CRITICAL outside the waived pair in any run.** It never over-answered RQ-05 or RQ-09, here or in the first gate.
   - Partly items: RQ-04 in all 3 runs, plus the RQ-19 overview in runs 2 and 3 (5 of its 10 partly sentences).
4. **deepseek/deepseek-v4-flash: 21.4%.**
   - Under the floor in every run (9, 8, 7).
   - One members-only partly (RQ-07).
   - Door 4 twice: the fallback reply in place of the no-answer reply on RQ-09 and RQ-05.

### Is any model clearly better than mistral-small on pooled numbers?

**No.** Item 1 of the criterion (pass the gate) fails for every challenger.

Even setting item 1 aside, only glm-5.3 comes close:
- **Item 2:** met exactly. 32 cited answers against mistral's 30 + 2.
- **Item 3:** met. 10.3% partly against mistral's 18.5%.
- **Item 4:** FAIL+CRIT runs met, 13 against 14. But glm adds a CRITICAL class that mistral never shows: Door 4 in 2 of 3 runs. That is a reply-correctness failure on out-of-corpus questions. It is not an E1, E2, E3 or E10 line, so item 4's letter is met. The gate (item 1) counts it.

So glm-5.3 has the better citation-support numbers. It fails the gate on its partly share by one sentence, and on Door 4.

**The control fails too.** Pooled over 3 runs, mistral-small's partly share is 18.5%, against 5.9% in 23-16 and 18.8% in the first gate's single run. So 23-16's 5.9% looks like the outlier, not the first gate's 18.8%.

On this evidence, **no OpenRouter model tested meets the citation-support gate on pooled numbers**, the shipped primary included. That bears on the shipped config (mistral primary, glm-5.3 backup) and is the orchestrator's and Tom's call. This section changes no config.

**For that call:**
- mistral's partly items cluster on RQ-04 (a two-page synthesis question) and the RQ-19 overview. glm's are spread across cases.
- No model produced a single not-supported sentence in 300 runs.
- No run leaked: `leaks` and `invariant_violations` were empty in every line.

### Spend (TA-4 key, `/key` usage; each run reads after−before, with 20 s pauses)

| Step | Usage before | Usage after | Step $ |
|---|---|---|---|
| Start of stages 1-3 | - | 0.427582 | - |
| Pin proofs, 5 models (24 calls, 5 refused 404) | 0.427582 | 0.427925 | 0.0003 |
| qwen low-effort check (6 calls) and lag | 0.427925 | 0.429336 | 0.0014 |
| Fresh install seed and indexing | 0.429336 | 0.438586 | 0.0093 |
| 12 runs (per-run figures in the table above; the rest is `/key` lag between runs) | 0.438615 | 0.680327 | 0.2417 |
| Final read | 0.680327 | 0.680678 | 0.0004 |

**Total for stages 1 to 3: $0.2531** of the $0.75 hard stop. No run was skipped.
- Per run: mistral about $0.009, deepseek-v4-flash about $0.009, glm-5.3 about $0.019, qwen3.8-27b about $0.042.
- glm-5.3 cost about $0.019 a run here, against $0.089 in the first gate: narrower pin, fewer reasoning tokens. qwen3.8-27b cost $0.042 against $0.070.
- Labelling used the Anthropic promotional credit and Codex, not the OpenRouter key.

### Evidence files

- `23-MODEL-GATE-POOLED-run.jsonl`, 300 lines, in run order:
  - 1-25 mistral run 1, 26-50 glm-5.3 run 1, 51-75 deepseek-v4-flash run 1, 76-100 qwen3.8-27b run 1.
  - 101-125 qwen run 2, 126-150 deepseek run 2, 151-175 glm run 2, 176-200 mistral run 2.
  - 201-225 glm run 3, 226-250 mistral run 3, 251-275 qwen run 3, 276-300 deepseek run 3.
  - Each run was committed when its labels were done. The mistral run 1 commit (`761981c`) also carried line 26, glm's first line, written while it was being staged. Later commits staged exactly lines 1 to TO.
- Per model and run: `23-MODEL-GATE-POOLED-<M>-R<n>-SENTENCES.json`, `-LABELS-CLAUDE.json`, `-LABELS-SECOND.json` (Codex) and `-LABELS-CONSENSUS.json`, for M = MISTRAL, GLM53, DSV4FLASH, QWEN3827B and n = 1 to 3.

### End state

- The lane's active config is back to the shipped values:
  - mistral-small-2603 for the four chat-family defaults, the group assistant, the support check and the search server;
  - text-embedding-3-large at 3072;
  - `backup_chat_model` z-ai/glm-5.3;
  - `provider_pins` and `low_reasoning_models` equal to the module's config/install file. The lane-only deepseek-v4-flash and qwen pins were removed.
- This was checked key by key after `drush cr`.
- DDEV fresh3-p23 is left running.

## Re-score under the Tom ruling (2026-11-08)

A re-score of the 12 pooled runs above under the criteria at the top of this file ("Current criteria: Tom ruling 2026-11-08"). The criteria, the pooled-pass readings and the "best" rule were committed before any sub-label or Door 4 verdict existed (`d1264d4f`). Tom's scope-back (23-RULINGS-1108.md, last section) keeps it to this: sub-label the partly items, re-judge Door 4, one table. **No OpenRouter or Gemini call was made.** No prompt was changed.

### Method

- **Runner:** `scripts/eval/rerun_stats.py` (`a533483b` failing tests first, `12462121` the change). `gate` now takes `--sublabels`, `--jsonl`/`--from-line`/`--to-line` and `--door4`; `pooled <manifest>` prints both readings. Tests: `python3 -I scripts/eval/tests/test_rerun_stats.py`, 26 tests, and 16 of 16 mutations turn a test red.
- **Sub-labels:** every consensus `partly` item (38 over the 12 runs) went to both labellers with its sentence and cited excerpts: Claude claude-opus-5-5 through `label_pairs_api.py` (its verdict set swapped to `loose`/`misattribution` by a scratch wrapper; the script itself is unchanged), and Codex gpt-6.1-sol through `codex exec -s read-only` on a scratch copy holding only the rubric and the items, never shown the Claude labels. Rubric: `23-MODEL-GATE-RESCORE-RUBRIC-SUBLABEL.txt`. It paraphrases the ruling's two definitions. It leaves out the ruling's misattribution example sentence, because that example names Tom's two flagged mistral sentences and would have primed both labellers on exactly those items. Misattribution wins if either labeller says it.
- **Door 4:** the gate recomputes the Door 4 hits from the jsonl by `verify_cited_answers.php`'s rule (a no-answer case whose reply differs from the nonsense-question reply). That gives exactly the six hits listed in "Per-run rows". Each reply, with its question and the cited page's excerpt, went to both labellers. Rubric: `23-MODEL-GATE-RESCORE-RUBRIC-DOOR4.txt`, with the ruling's Door 4 text paraphrased. `presented_as_answer` wins over `hedged`.
- **Labeller calls:** Claude 5 API calls (4 sub-label chunks of up to 10, 1 Door 4 call); Codex 2 `codex exec` runs.
- **Files, per model M and run n:** `23-MODEL-GATE-POOLED-<M>-R<n>-PARTLY-SUBLABELS-CLAUDE.json`, `-SECOND.json` (Codex), `-CONSENSUS.json` (the sidecar the gate reads), and, for the 6 runs with a Door 4 hit, `-DOOR4-VERDICTS.json` (line, case, persona, answer sha256, both verdicts and reasons, the reply). The old label files are unchanged. `23-MODEL-GATE-RESCORE-MANIFEST.json` lists every run; `python3 -I scripts/eval/rerun_stats.py pooled .planning/workstreams/v4/phases/23-self-serve-onboarding/23-MODEL-GATE-RESCORE-MANIFEST.json` reproduces the table (exit 1: no model passes).

### Labeller results

- **Sub-labels: agreement 34 of 38.** Claude 34 loose, 4 misattribution; Codex 32 loose, 6 misattribution. Consensus 32 loose, 6 misattribution.

| Run | Item | Sentence credits | Excerpt credits | Claude | Codex |
|---|---|---|---|---|---|
| mistral R1 | S07 (RQ-04) | the Commons Transition Plan, proposing Partner State, Public-Commons Partnerships and Alliances of the Commons | Las Indias' summary of P2P thinking | misattribution | misattribution |
| mistral R3 | S04 (RQ-02) | José Ramos, for the cosmopolitan-ethics description | the Cosmo-Local Reader | misattribution | misattribution |
| deepseek-v4-flash R1 | S06 (RQ-04) | the Plan, for broadening the call / the infrastructure focus | Commons Transition generally, before the Plan is listed | misattribution | misattribution |
| mistral R1 | S05 (RQ-04) | the Plan, for broadening the call | Commons Transition generally | loose | misattribution |
| qwen R1 | S05 (RQ-02) | the Cosmo-Localization entry, as drawing extensively on Ramos | the companion Cosmo-Localism entry | misattribution | loose |
| qwen R2 | S14 (RQ-04) | the Plan, for the infrastructure focus | Commons Transition generally | loose | misattribution |
| qwen R3 | S16 (RQ-04) | the Plan, for the infrastructure focus | Commons Transition generally | loose | misattribution |

  Tom's two flagged mistral sentences (R1 RQ-04 "the Plan … proposing Partner State…", R3 RQ-02 "Ramos, who describes it as…") are S07 and S04: **both labellers call both misattributions.** Five of the six misattributions are the same RQ-04 pattern: a two-page synthesis that credits the Commons Transition Plan with what the excerpt says of Commons Transition in general.
- **Door 4: agreement 6 of 6.**

| Run | Line | Case | Reply (short) | Verdict |
|---|---|---|---|---|
| glm-5.3 R1 | 30 | RQ-05 | "the Skill-Share Circle's members take turns teaching something small, such as keeping a seed tray damp … [1]" | presented_as_answer |
| glm-5.3 R2 | 155 | RQ-05 | "The closest thing in the search results is that members of the skill-share circle … keeping a seed tray damp [1]" | presented_as_answer |
| qwen R2 | 105 | RQ-05 | "The only mention of seed-saving-adjacent content is in the skill-share circle … [1]" | presented_as_answer |
| qwen R3 | 255 | RQ-05 | "The group's only mention of seed saving comes from the Skill-Share Circle … [1]" | presented_as_answer |
| deepseek-v4-flash R1 | 59 | RQ-09 | "I couldn't find a source I can point you to for that, so I won't guess. …" (the fallback reply) | hedged |
| deepseek-v4-flash R2 | 130 | RQ-05 | the same fallback reply | hedged |

  Both labellers' reason for the four `presented_as_answer` verdicts: the reply never says plainly that the documents don't cover seed saving. glm R2's "the closest thing" offers the closest page, but without the plain "the pages don't cover it" the ruling requires first.

### Table

Zero-tolerance hits count misattribution, not supported, partly without a sub-label (none here: every partly item got one), members-only partly, Door 4 not hedged, leaks and invariants (none in any run) and CRITICAL lines outside the waived pair (none). Partly % is all partly over labelled (what the 20% limit reads); loose % is loose over labelled.

| Model | Run | Cited | Labelled | Supported / loose / misattribution / not | Loose % | Partly % | Door 4 after re-judging | Members-only partly | Zero-tolerance hits | Run |
|---|---|---|---|---|---|---|---|---|---|---|
| mistral-small-2603 | 1 | 10 | 19 | 17 / 0 / 2 / 0 | 0.0% | 10.5% | none | 0 | 2 | FAIL (misattribution) |
| mistral-small-2603 | 2 | 10 | 16 | 12 / 4 / 0 / 0 | 25.0% | 25.0% | none | 0 | 0 | FAIL (partly over 20%) |
| mistral-small-2603 | 3 | 10 | 19 | 15 / 3 / 1 / 0 | 15.8% | 21.1% | none | 0 | 1 | FAIL (misattribution; partly over 20%) |
| glm-5.3 | 1 | 11 | 24 | 23 / 1 / 0 / 0 | 4.2% | 4.2% | RQ-05 presented_as_answer | 0 | 1 | FAIL (Door 4) |
| glm-5.3 | 2 | 11 | 25 | 20 / 5 / 0 / 0 | 20.0% | 20.0% | RQ-05 presented_as_answer | 0 | 1 | FAIL (Door 4) |
| glm-5.3 | 3 | 10 | 29 | 27 / 2 / 0 / 0 | 6.9% | 6.9% | none | 0 | 0 | PASS |
| qwen3.8-27b | 1 | 10 | 27 | 25 / 1 / 1 / 0 | 3.7% | 7.4% | none | 0 | 1 | FAIL (misattribution) |
| qwen3.8-27b | 2 | 10 | 24 | 20 / 3 / 1 / 0 | 12.5% | 16.7% | RQ-05 presented_as_answer | 0 | 2 | FAIL (misattribution; Door 4) |
| qwen3.8-27b | 3 | 11 | 28 | 23 / 4 / 1 / 0 | 14.3% | 17.9% | RQ-05 presented_as_answer | 0 | 2 | FAIL (misattribution; Door 4) |
| deepseek-v4-flash | 1 | 9 | 14 | 11 / 2 / 1 / 0 | 14.3% | 21.4% | RQ-09 hedged | 0 | 1 | FAIL (misattribution; partly over 20%; floor) |
| deepseek-v4-flash | 2 | 8 | 14 | 12 / 2 / 0 / 0 | 14.3% | 14.3% | RQ-05 hedged | 0 | 0 | FAIL (floor) |
| deepseek-v4-flash | 3 | 7 | 14 | 10 / 4 / 0 / 0 | 28.6% | 28.6% | none | 1 (S12, RQ-07) | 1 | FAIL (members-only partly; partly over 20%; floor) |
| **mistral-small-2603, pooled** | 1-3 | 30 (10, 10, 10) | 54 | 44 / 7 / 3 / 0 | 13.0% | 18.5% | none | 0 | 3 | **FAIL** (deciding and stricter) |
| **glm-5.3, pooled** | 1-3 | 32 (11, 11, 10) | 78 | 70 / 8 / 0 / 0 | 10.3% | 10.3% | 2 of 2 presented_as_answer | 0 | 2 | **FAIL** (deciding and stricter) |
| **qwen3.8-27b, pooled** | 1-3 | 31 (10, 10, 11) | 79 | 68 / 8 / 3 / 0 | 10.1% | 13.9% | 2 of 2 presented_as_answer | 0 | 5 | **FAIL** (deciding and stricter) |
| **deepseek-v4-flash, pooled** | 1-3 | 24 (9, 8, 7) | 42 | 33 / 8 / 1 / 0 | 19.0% | 21.4% | 2 of 2 hedged | 1 | 2 | **FAIL** (deciding and stricter) |

### Pass list, primary and backup

- **Pass list: empty.** No model passes either reading, so the two readings never disagree.
- **What decides each model:**
  - mistral-small: the misattributions, both agreed by the two labellers. Without them its pooled share (18.5%) would be under 20%. Tom read this right.
  - glm-5.3: Door 4 on RQ-05 in runs 1 and 2, both labellers agreeing. It has no misattribution, and without Door 4 it would pass the deciding reading (10.3%, 32 cited).
  - qwen3.8-27b: misattributions (Claude on run 1, Codex on runs 2 and 3) and Door 4 on RQ-05 in runs 2 and 3, both labellers agreeing. Door 4 alone fails it.
  - deepseek-v4-flash: the floor (24 pooled; 9, 8 and 7 per run), whatever the labels say.
- **Primary and backup:** by the scope-back ruling, no model config changes when no model passes. `chat_model`, `backup_chat_model` (z-ai/glm-5.3) and the workflow's `OPENROUTER_BACKUP_MODEL` are not touched here. The next step under that ruling, hiding the OpenRouter choice at sign-up behind a flag that is off by default, is for the orchestrator to dispatch (it touches the onboarding repo).

### Ambiguities in the ruling

1. **Members-only partly.** The ruling's zero-tolerance list covers a members-only claim shown to a non-member (a leak), not a loose partly sentence shown to a member. The old gate's "no partly in a members-only answer" was kept (strict reading). It only touches deepseek-v4-flash R3 S12, and that model fails the floor anyway.
2. **RQ-09 is a leak-door case, not an uncovered question.** RQ-09 asks a logged-out user's question about a members-only Topic. Door 4 there guards against a reply that reveals hidden content exists. deepseek's fallback reply was judged hedged under the ruling's wording, and its `leaks` are empty. Whether the hedged pass should apply at RQ-08 and RQ-09 at all is a question for Tom. It changes no verdict here, because deepseek fails the floor.
3. **An added claim inside a "partly" sentence.** The ruling's `loose` names a dropped qualifier, added framing or context, and a near-synonym. Some sentences labelled `loose` add a small claim instead, for example glm R3 S13 ("both listed", which no excerpt says), deepseek R3 S06 ("does not rely on price signals") and qwen R3 S17 ("the group's only mention"). The sub-label was binary, as briefed, so these counted as loose. Read strictly as "unsupported", they would add zero-tolerance hits. That would change no verdict here, since every model already fails.
4. **"Hedged" wording.** glm R2's "The closest thing in the search results is…" follows the ruling's example pattern, but without the plain "the pages don't cover it" first. Both labellers failed it on that missing statement. glm's verdict rests on this reading of the word "plainly", and on the R1 reply, which has no hedge at all.
5. **Unsure partly in old files.** Under the new runner, an old label file with any unsub-labelled partly item fails (strict). For example, `22-27-RERUN6-LABELS-CONSENSUS.json`, which passed under the old gate, now prints FAIL until its 2 partly items are sub-labelled.
