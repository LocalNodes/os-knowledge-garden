# 22-29 progress (updated 2026-11-07 ~00:55Z, desktop-dev)

Orch rulings for this run: Tasks 2 and 3 now, no live AI calls, no push, commits on main by explicit path. Task 1 (the citation judge) waits for 22-27 day 4 and Tom's labels. There's no 22-29-SUMMARY.md yet, and ROADMAP isn't marked.

Rulings received 2026-11-06 (via the restart brief):
1. The smallest deterministic Kernel set that covers the phase's guarantees gates the image build. The full set runs as a scheduled nightly that doesn't block.
2. `SYMFONY_DEPRECATIONS_HELPER=weak` in CI: yes.
3. Token fields on answer_summary, and the overview logs it too: yes.

| Task | State |
|------|-------|
| 1. Citation-support judge | **Not started** (waits for day 4 and Tom's labels) |
| 2. Health report and dblog | **Done.** Code 00353d4; token and overview lines 731d7f4. Verified on a fresh install. |
| 3. phase22-evals CI job | **Done locally (3bde242).** Gate and nightly committed. GitHub run time is unmeasured until the first push. |

Evidence for both: `22-29-EVIDENCE.txt`. Guard proof: `22-29-GUARD-PROOF.txt`.

## Task 1 labels: deviation, and why v1 can't be used (2026-11-07)

**Current labels: `22-29-LABELS-CONSENSUS-v2.json` (2026-11-07). The v1 files are SUPERSEDED: `22-29-LABEL-SET.json` and `22-29-LABELS-CONSENSUS.json`, kept as a record only.**
- v2 labels the v2 set: the excerpt each answer actually had.
- The same two-model method was used: Codex and Claude Opus, independently, with no human labels (Tom's call). Where they disagreed, the stricter label won.
- Result: 15 supported, 8 partly (P04, P05, P06, P10, P12, P13, P14, P15), 0 not supported.
- They disagreed on 3 (P04, P05, P15), all supported against partly, all resolved to partly.
- The judge is calibrated on v2 only.

**Deviation (orchestrator, Tom's call):** the labels are a two-model consensus, not Tom's.
- Codex and a separate Claude Opus reviewer labelled all 23 pairs on their own, with the same rubric.
- They agreed on all 23. The file holds 11 supported, 4 partly supported and 8 not supported (the orchestrator's note said 12 and 7; its own list names 8). The file is `22-29-LABELS-CONSENSUS.json`.
- No human spot-check: Tom skipped it, so nothing in 22-29 waits on him.

**Limits:**
- Two judges can share blind spots, so this evidence is weaker than human labels.
- A full human pass is deferred until real community content exists.

**The v1 label set was built wrong, so these labels can't calibrate the judge.**
- What labelers should see: the exact text the model was given for that citation in that answer. That text lives in the answer's own jsonl record: the registry excerpt for the cited key.
- What v1 did instead: `22-29-LABEL-SET.json` (99d123d, builder not committed) looked excerpts up by page across all records.
- Result:
  - For 13 pairs (P03–P14 and P21), the window shown includes text from another question's retrieval of the same page. For example, the RQ-02 pairs show RQ-05's chunks of node 30, a bibliography and a paradox passage.
  - For P02 the window came from the right record, but at about 600 characters it cut off the supporting sentence.
  - So 14 of the 23 labels judge text the model never saw.
- The supporting text was in the model's input: checked by string search in `llm_input` for RQ-01 to RQ-04 (for example "gentle ordering of seasonal cycles", "transnational knowledge regimes", "Jose Ramos:", "intellectual property is (usually) housed in a corporation", "Chamber of the Commons producing social charters", "without traditional hierarchical organization").
- **Fix:** `scripts/eval/build_label_set.py` builds `22-29-LABEL-SET-v2.json` mechanically from each pair's own record. It uses the full excerpt the model saw (1,189 to 1,500 characters for the P2P pages) and flags `v1_window_from_own_record`. The builder is committed this time.
- **Needed before calibration:** the same two-model consensus relabels v2. The v1 labels stay as a record but must not be used to calibrate.

| Pair | Case | v1 consensus | v1 window | v1 label invalid |
|------|------|--------------|-----------|------------------|
| P01 | RQ-01 | supported | own record | no |
| P02 | RQ-01 | not | own record, cut short | yes |
| P03 | RQ-02 | not | other record | yes |
| P04 | RQ-02 | not | other record | yes |
| P05 | RQ-02 | not | other record | yes |
| P06 | RQ-02 | not | other record | yes |
| P07 | RQ-03 | supported | other record | yes |
| P08 | RQ-03 | not | other record | yes |
| P09 | RQ-03 | supported | other record | yes |
| P10 | RQ-03 | partly | other record | yes |
| P11 | RQ-03 | not | other record | yes |
| P12 | RQ-04 | partly | other record | yes |
| P13 | RQ-04 | partly | other record | yes |
| P14 | RQ-04 | not | other record | yes |
| P15 | RQ-04 | partly | own record | no |
| P16 | RQ-07 | supported | own record | no |
| P17 | RQ-07 | supported | own record | no |
| P18 | RQ-11 | supported | own record | no |
| P19 | RQ-11 | supported | own record | no |
| P20 | RQ-11 | supported | own record | no |
| P21 | RQ-14 | supported | other record | yes |
| P22 | RQ-15 | supported | own record | no |
| P23 | RQ-15 | supported | own record | no |

## The 8 social_ai_indexing errors (probe 2)

- All 8 were in AiUsageCeilingTest.
- They index content, and the ai module's text chunker loads tiktoken's cl100k_base vocab file from openaipublic.blob.core.windows.net the first time. The probe ran with `--network none`, so the download failed ("getaddrinfo ... failed").
- This is tokenizer data, not a model call, and not a code bug. With a pre-fetched copy in `TIKTOKEN_CACHE_DIR` (sha256 matches the one yethee/tiktoken pins), the 8 tests pass offline in 32 s.
- `scripts/ci/tiktoken-vocab.sh` fetches and checks the file. The nightly job runs it and caches the file. The gate set doesn't need it.

## Task 3: CI

- **Gate set** (`scripts/ci/phase22-evals.sh`, default): all Phase 22 Unit tests, plus Kernel classes for each release blocker (AI-SPEC §7):
  - E1: AccessPolicyBaseline, LeakMatrixPosts, LeakMatrixComments, LeakMatrixRag, AgentLeakMatrix, OverviewLeak
  - E2: FailClosed, RagQueryOptions
  - E3/E8 overview: OverviewRewrite
  - E10: LogHygiene, ObservabilityDefaults
  - E7: FileContentExtractor (F-4), ImportManifest
  - E8 import: RestrictedFormat, MediaWikiImport
  - Left out (nightly only): warnings and non-blocker classes, for example DataTierGate (a status-report warning by Tom's decision), AiUsageCeiling, EmbeddingCache, ChatbotGuard, GuardRunner, and the rest of localnodes_import's Kernel classes.
- **Speed:** SQLite on `/dev/shm` instead of disk made a Kernel class 4.6 times faster (LeakMatrixRagTest 46 s to 10 s). The gate set went from 562 s to about 150 s.
- **Deterministic:** two runs alone in the webserver image, `--network none`: 258 tests and 4,420 assertions both times, 150 s and 153 s.
- **Full set** (`PHASE22_EVALS_SET=full`, nightly): 454 tests green offline in 647 s.
- **Workflows:**
  - `build-image.yml` gains job `phase22-evals`, and `build` has `needs: phase22-evals`. (This was the old 22-29-build-image-gate.patch: applied in 3bde242, file removed.)
  - `phase22-nightly.yml` runs on a schedule (06:17 UTC) and on workflow_dispatch. It doesn't block anything.
  - Neither file references a Gemini key. The only secret is the build job's GITHUB_TOKEN.
  - Both arm the egress guard; the guard uses sudo, which GitHub runners allow.
- **Risk to watch on the first push:** the job's GitHub time isn't measured. The tests take about 150 s here; with setup-php and `composer install`, the total will probably be 4 to 6 min. Bare-runner `composer install` is also unproven. The lock's extensions are all covered by the setup-php list plus PHP defaults, and ext-gmp is handled by `config.platform`. If the first run is red for a setup reason, it blocks every image build. The fallback is to drop `needs:` until it's fixed.

## Task 2: health report

- Fresh install on fresh3-a11y at 59a41a6: `si social`, `en localnodes_platform`, `cr` (66 s). dblog is enabled; syslog is not.
- The report with `--since=1d` exits 0, with no breach.
- **Positive checks:**
  - Four planted answer_summary rows gave the token lines, the uncounted note, the overview p50 BREACH and a cost of $1.29. That matches the hand calculation, and the run exited 1. The planted rows were deleted afterwards.
  - After seed-status.php, the report gives `BREACH index social_posts: 3 pending, oldest 2h`, as designed.
- The report now has real lines for tokens per answer, monthly cost and overview p50. Only the Gemini error rate stays N/A.

## Ruling 3: token fields

- `TokenTally` sums input, output and reasoning tokens over an answer's chat calls. It reads the TokenUsageDto, or Gemini's raw usageMetadata when the call ran inside a PHP Fiber, where the provider skips the DTO. A call with neither is counted as uncounted.
- answer_summary gains chat_calls, input_tokens, output_tokens, reasoning_tokens and uncounted_calls.
- The assistant counts post-generate events while a group_assistant run is open.
- The overview logs one answer_summary per generation, with path=overview, group none and asker n/a. Its latency covers the generation only. Cache hits log nothing.
- Tests: LogHygieneTest::testAnswerSummaryCountsTokens and OverviewRewriteTest::testOverviewLogsAnswerSummary. Both fail when the tally is removed.
- Still not recorded: the hashed thread id and the sentence count that AI-SPEC §7 also lists (deferred-items).

## fresh3-a11y after this run

- On main 59a41a6, freshly installed and re-seeded:
  - groups: 1 A11y Garden, 2 A11y Status Garden, 3 A11y Empty Garden;
  - users: a11y-steward (uid 2), a11y-member (uid 3).
- The stray `scripts/ci/*.sh` copies are deleted.
- The local settings.php change and the `config/sync` dir are kept; they predate this run.
- The moved-aside a11y JSONs are still in `~/p2229-aside/` and were not needed.
- Probe files `~/p2229-*` can be deleted once 22-29 closes.

## Next

1. Task 1 (judge) after 22-27 day 4 and Tom's labels.
2. Then write 22-29-SUMMARY.md.
