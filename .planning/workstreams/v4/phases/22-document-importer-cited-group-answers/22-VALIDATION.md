---
phase: "22"
slug: "document-importer-cited-group-answers"
# status lifecycle: draft (seeded by plan-phase) → validated (set by validate-phase §6)
# audit-milestone §5.5 distinguishes NOT-VALIDATED (draft) from PARTIAL (validated + nyquist_compliant: false) (#2117)
status: draft
nyquist_compliant: false
wave_0_complete: false
created: "2026-11-04"
---

# Phase 22 — Validation Strategy

> Per-phase validation contract for feedback sampling during execution.
> Source: 22-RESEARCH.md § Validation Architecture; eval dimensions E1–E12 in 22-AI-SPEC.md §5.

---

## Test Infrastructure

| Property | Value |
|----------|-------|
| **Framework** | PHPUnit 9.6.34 (Drupal core UnitTestCase / KernelTestBase / BrowserTestBase); Playwright Test + `@axe-core/playwright` for browser accessibility checks |
| **Config file** | `html/core/phpunit.xml` (gitignored, DDEV values); `tests/a11y/playwright.config.ts` (Wave 0) |
| **Quick run command** | `bash scripts/run-phpunit.sh --group phase22_unit html/modules/custom` (committed runner from 22-01) |
| **Full suite command** | `bash scripts/run-phpunit.sh --group phase22 html/modules/custom && npx playwright test -c tests/a11y/playwright.config.ts` |
| **Estimated runtime** | ~10 seconds (unit); ~5–15 minutes (full, Kernel + Functional + browser) |

`repos/run-phpunit.sh` is gitignored (`.gitignore:8`). A committed runner is a Wave 0 task if CI is wanted.

---

## Sampling Rate

- **After every task commit:** Run the `phase22_unit` group
- **After every plan wave:** Run the full `phase22` PHPUnit group, plus the Playwright accessibility suite for any wave that touched screens
- **Before `/gsd-verify-work`:** Full suite green, D-20 live check recorded in `22-LIVE-CHECK.md`, axe JSON and manual accessibility logs saved
- **Max feedback latency:** 60 seconds for the per-commit sample

---

## Per-Task Verification Map

Task IDs filled in by the planner (2026-11-04). Runner: `bash scripts/run-phpunit.sh <args>` (committed in 22-01; replaces the gitignored `repos/run-phpunit.sh`).

| Task ID | Requirement | Behavior | Test Type | Automated Command | File Exists | Status |
|---------|-------------|----------|-----------|-------------------|-------------|--------|
| 22-14-T1 | KNOW-01 | Upload route: one file per request; 403 without CSRF header or steward permission; bad extension / oversize refused; fid bound to tempstore | Kernel controller | `--filter UploadRouteTest` | ❌ W0 | ⬜ pending |
| 22-14-T1 | KNOW-01 | Form submit rejects fids not in tempstore, not owned, not temporary; run stores rights_confirmed_by/at and topic_type (22-07 follow-up) | Kernel | `--filter UploadFidBindingTest` | ❌ W0 | ⬜ pending |
| 22-14-T2 | KNOW-01 | Rights checkbox enforced on the server (crafted POST without it → no run) and recorded; optional licence text up to 255 characters, checked on the server; Type of page defaults to Reference, foreign tid rejected; Reference term idempotent; field_source_license_text hidden (D-25b/d, D-26) | Kernel | `--filter UploadFormTest` | ❌ W0 | ⬜ pending |
| 22-24-T1 | KNOW-02 | S3: one detected licence line or no-licence alert per site, no picker, "Check licences" without JS; page type; rights checkbox enforced and recorded (D-25, D-26) | Kernel | `--filter ImportWebPagesFormTest` | ❌ W0 | ⬜ pending |
| 22-13-T2 | KNOW-01 / SC1 | 25-file manifest: one row per file with expected outcome, titles (D-16), dupes (D-15), refused xlsx, no fatal | Kernel | `--filter ImportManifestTest` (E7) | ❌ W0 | ⬜ pending |
| 22-07-T1 | KNOW-01 | Topic + `group_node:topic` exist after the op; tracked for social_posts; no post-request indexing | Kernel | `--filter ImportTracerTest` (replaces DeferredIndexingTest) | ❌ W0 | ⬜ pending |
| 22-01-T1 | KNOW-01 | Members-only Topic's rendered item contains body text (positive control for E1) | Kernel | `--filter RenderedItemMembersOnlyTest` | ❌ W0 | ⬜ pending |
| 22-10-T1/T2 | KNOW-01 | F-4: `FileContentExtractor` returns attached DOCX/PDF text (red first → `22-F4-RED.txt`) | Kernel | `--filter FileContentExtractorTest` | ❌ W0 | ⬜ pending |
| 22-26-T1 | KNOW-01 / SC1 | Worker command indexes imported items; S5 counts match (20 of 21) | Live (DDEV) script | `ddev drush php-script html/modules/custom/localnodes_import/scripts/verify_import_searchable.php` | ❌ W0 | ⬜ pending |
| 22-06-T1/T2 | KNOW-01 | Worker loop survives a failing drush command; runs as www-data; su keeps env (A1) | Shell test + image probe | `bash scripts/tests/worker-loop.test.sh` | ❌ W0 | ⬜ pending |
| 22-18-T2 | KNOW-02 | MediaWiki parse fixture → sanitised body, blockquotes kept, links absolutised, revid stored; licence detected from rightsinfo, rel=license or one CC badge, only CC BY / BY-SA / CC0 open, other hosts and NC/ND rejected (D-25a/c) | Kernel | `--filter MediaWikiImportTest` | ❌ W0 | ⬜ pending |
| 22-18-T3 | KNOW-02 | Each web page stores its own detected licence (key, or label text for other versions, else not_stated); file Topics get the run's licence text; Topics get the run's page type, Reference by default (D-25, D-26) | Kernel | `--filter WebImportTest` | ❌ W0 | ⬜ pending |
| 22-18-T1 | KNOW-02 | Stored imported body has no script/iframe/style/img/on* (E8) | Kernel | `--filter RestrictedFormatTest` | ❌ W0 | ⬜ pending |
| 22-15-T1/T2 | KNOW-02 | SSRF blocklist, redirects, DNS-private answers, ports, userinfo, oversize, wrong content type, bot challenge | Unit | `--filter SafeFetcherTest` | ❌ W0 | ⬜ pending |
| 22-20-T1/T2, 22-24-T2 | KNOW-02 | Provenance fields + Source box + refresh from source; CitationMetadata exposes them (E6); each refresh is a new run with its own rights confirmation and one refreshed row (D-25b default) | Kernel | `--filter ProvenanceTest`, `RefreshFromSourceTest` | ❌ W0 | ⬜ pending |
| 22-13-T2, 22-18-T3 | KNOW-02 | Dedupe by hash and canonical URL within a Group only | Kernel | `--filter ImportManifestTest`, `WebImportTest` | ❌ W0 | ⬜ pending |
| 22-26-T1 | KNOW-02 / SC2 | P2P fixtures + live Wikipedia → credited Topics; P2P live → "blocks automatic imports" (D-23) | Live script | recorded in `22-LIVE-CHECK.md` | ❌ W0 | ⬜ pending |
| 22-09-T2/T3 | KNOW-03 / SC3 | F-1, F-2 red then green: posts and comments leak matrix, fail-closed | Kernel | `--filter 'LeakMatrixPostsTest\|LeakMatrixCommentsTest\|FailClosedTest'` (E1, E2) | ❌ W0 | ⬜ pending |
| 22-12-T1/T2 | KNOW-03 / SC3 | F-3 red then green: tool-path access + scope check; query options; stale index | Kernel | `--filter 'LeakMatrixRagTest\|RagQueryOptionsTest\|StaleIndexTest'` | ❌ W0 | ⬜ pending |
| 22-16-T2/T3 | KNOW-03 / SC3 | Leak matrix through the agent loop (doors 1-4), guard exits, log hygiene | Kernel | `--filter 'AgentLeakMatrixTest\|GuardRunnerTest\|LogHygieneTest'` | ❌ W0 | ⬜ pending |
| 22-22-T1/T3 | KNOW-03 | Overview door 5: keyword leg, cache keyed on query + permitted source set (24h, shared only by same-access users, D-27), sanitising | Kernel + Functional | `--filter 'OverviewLeakTest\|OverviewRewriteTest\|OverviewCacheLeakTest\|OverviewSanitiseTest'` | ❌ W0 | ⬜ pending |
| 22-31-T1/T2/T3 | KNOW-03 | D-27: anonymous 403 on /api/ai/overview and no block; hook_install grant; flood per user and IP trips with 429, every answer-cache miss counts (empty and 'no overview' included); repeated query makes no second chat call; 300-char query limit; robots.txt Disallow /api/ai/ with Locker content-hash (no composer update) | Kernel + DDEV curl | `--filter 'OverviewAccessTest\|OverviewCostTest'` | ❌ W0 | ⬜ pending |
| 22-32-T1/T2/T3 | KNOW-01 / KNOW-03 | D-27: embedding cache, query-side only (on in a search query context, off during indexing, which writes no entry; one provider call per text; 1,000-char cap; related-content text reused); chatbot 2,000-char limit and per-member, shared-anonymous and per-IP caps (Tom 2026-11-05); X-Robots-Tag on /search and /api/ai; | Kernel + DDEV curl | `--filter 'EmbeddingCacheTest\|NoIndexHeaderTest\|ChatbotGuardTest'` | ❌ W0 | ⬜ pending |
| 22-33-T1/T2/T3 | KNOW-03 | ai_usage_limits site-wide Gemini token ceiling; at the ceiling search falls back to keyword, the RAG tool fails closed, index runs log and keep items tracked (W-1); overview attaches guardrail set localnodes_ai_requests; InputLengthLimit guardrail config only with drupal/ai 1.4+; chatbot attach point recorded (Tom 2026-11-05) | Kernel + record | `--filter 'AiUsageCeilingTest\|GuardrailAttachTest'`; 22-GUARDRAILS.md | ❌ W0 | ⬜ pending |
| 22-27-T1 | KNOW-03 / SC3 | Live check with real Gemini per persona (D-20) | Live script | `ddev drush php-script html/modules/custom/social_ai_indexing/scripts/verify_cited_answers.php` | ❌ W0 | ⬜ pending |
| 22-08-T1/T2 | KNOW-04 / SC4 | Citation invariants and rewriter cases | Unit | `--group phase22_unit html/modules/custom/social_ai_indexing/tests/src/Unit/Citation` (E3) | ❌ W0 | ⬜ pending |
| 22-21-T3 | KNOW-04 / SC4 | Sources links return 200 per persona | Functional | `--filter CitedLinksResolveTest` | ❌ W0 | ⬜ pending |
| 22-19-T1 | KNOW-04 | Generation caps per caller (E11) | Kernel | `--filter GenerationConfigTest` | ❌ W0 | ⬜ pending |
| 22-19-T3 | KNOW-03 | Data-tier gate (G8) and observability logging off (E10) | Kernel | `--filter 'DataTierGateTest\|ObservabilityDefaultsTest'` | ❌ W0 | ⬜ pending |
| — | DES-01 / SC5 | Contract exists and covers all v4.0 flows | Doc check | `test -f 22-UI-SPEC.md && grep -q 'status: approved' 22-UI-SPEC.md` | ✅ | ✅ green |
| 22-05-T3 | DES-01 | Token parity Drupal ↔ Nuxt, proven to fire | Script | `node scripts/check_token_parity.mjs --nuxt ../localnodes-onboarding/app/assets/css/main.css` | ❌ W0 | ⬜ pending |
| 22-28-T1 | SC6 | S1–S8 states: zero serious/critical axe issues; results saved | Browser | `npx playwright test -c tests/a11y/playwright.config.ts` | ❌ W0 | ⬜ pending |
| 22-17-T2/T3 | SC6 | Batch page in socialblue for our batch; progress `aria-valuetext`; throttled announcements | Kernel + Browser | `--filter BatchThemeNegotiatorTest`; `batch.spec.ts` | ❌ W0 | ⬜ pending |
| 22-28-T2 | DES-01 | Copy rules (PLACE-01, no jargon, no lone buttons), proven to fire | Script | `node scripts/check_copy_rules.mjs` | ❌ W0 | ⬜ pending |
| 22-25-T2 | D-21 / D-22 | Import log stored and reopenable; pagers (51 items → 2 pages, `aria-current`, labelled nav) | Kernel + browser | `--filter ImportLogPagerTest` | ❌ W0 | ⬜ pending |
| 22-23-T1/T2 | D-24 | One summary activity item per run; no per-Topic activity or notifications | Kernel | `--filter ImportActivityTest` | ❌ W0 | ⬜ pending |
| 22-30-T1/T2 | SC6 | Keyboard, reflow and screen-reader proxy over S1-S8; recorded import run reviewed by Codex (blind) and Claude; the person-run pass is carried to Phase 24 (orchestrator, 2026-11-07) | Automated (Playwright: keyboard.spec, reflow.spec, sr-proxy.spec, import-run.spec, titles.spec) | `22-A11Y-MANUAL.md`, `22-WALKTHROUGH.md`, `22-30-CODEX-REVIEW.md`, `22-30-CODEX-RECHECK.md`, `22-30-CODEX-FINAL.md` | ✅ | ✅ green (142 passed, 0 failed at 00b55bb) |

*Status: ⬜ pending · ✅ green · ❌ red · ⚠️ flaky*

---

## Wave 0 Requirements

- [ ] DDEV serving HTTP (mkcert on the host, Tom) and `private://` writable locally
- [ ] Time-boxed Kernel spike for the flexible-group access stack → decides Kernel vs Drupal Test Traits vs BrowserTestBase for the leak matrix
- [ ] `localnodes_import/tests/fixtures/import/` (25-file manifest incl. 3 .doc and 1 scanned PDF; outcomes for encrypted/truncated PDFs fixed in the manifest first)
- [ ] `tests/fixtures/mediawiki/*.json`: Tom's browser captures of the five P2P pages' `action=parse` responses + README with revid and credit (D-23)
- [ ] `tests/a11y/{playwright.config.ts,global-setup.ts}` + seeding script (group, steward, member); `npm i -D` after a human-verify checkpoint
- [ ] A committed PHPUnit runner if CI is wanted
- [ ] Probe A1 (worker env under `su`) and A9 (activity/email flood) on DDEV

---

## Manual-Only Verifications

| Behavior | Requirement | Why Manual | Test Instructions |
|----------|-------------|------------|-------------------|
| Keyboard-only and VoiceOver pass of S1–S8 | SC6 / D-05 | Human judgement by definition | Walk every S1–S8 state with keyboard only, then VoiceOver on macOS; log findings in the phase folder |
| Unaided import walkthrough | SC6 / D-05 | Must be a person who didn't build it (Tom) | Tom imports the 21-file set and the MediaWiki slice with no help; writes what confused him |
| Live Gemini check of member vs non-member answers | SC3 / D-20 | Real model + real index; only fictional data on the free tier | Run the live script on DDEV (or staging); record in `22-LIVE-CHECK.md` |
| Citation-support judgement calibration | E4 | Judge trusted only after matching Tom's labels | Tom labels the reference cases; judge must reach ≥90% agreement and miss no "not supported" label |

---

## Validation Sign-Off

- [ ] All tasks have `<automated>` verify or Wave 0 dependencies
- [ ] Sampling continuity: no 3 consecutive tasks without automated verify
- [ ] Wave 0 covers all MISSING references
- [ ] No watch-mode flags
- [ ] Feedback latency < 60s
- [ ] `nyquist_compliant: true` set in frontmatter

**Approval:** pending
