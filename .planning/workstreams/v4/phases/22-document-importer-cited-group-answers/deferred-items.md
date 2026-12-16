# Phase 22: Deferred Items

Out-of-scope findings logged during execution. None of these were fixed by the plan that found them.

## From 22-03 (composer packages, 2026-11-04)

### 1. Pre-existing security advisories in composer.lock (not introduced by 22-03)

`composer audit --locked` on the 22-03 lock reports 91 advisories across 19 packages. The base lock (f03e31d) had 93. The 2 that went away were both on symfony/http-foundation, which 22-03 bumped on purpose (CVE-2026-48736, CVE-2026-108082). The 22-03 lock change introduced no new advisories.

The remaining advisories, per package:

| Package | Advisories | Example CVEs |
|---------|-----------:|--------------|
| composer/composer | 5 | CVE-2026-59944, CVE-2026-84361 |
| drupal/ai | 8 | CVE-2026-118545, CVE-2026-118546 |
| drupal/ai_provider_openai | 1 | CVE-2026-13233 |
| drupal/bootstrap | 1 | CVE-2026-114538 |
| drupal/core | 17 | CVE-2026-6365, CVE-2026-9082 |
| drupal/entity | 1 | CVE-2026-81158 |
| drupal/gin | 1 | CVE-2026-110738 |
| drupal/paragraphs | 2 | CVE-2026-13241, CVE-2026-13240 |
| drupal/simple_oauth | 2 | CVE-2026-114542, CVE-2026-122058 |
| guzzlehttp/guzzle | 9 | CVE-2026-69246, CVE-2026-67354 |
| guzzlehttp/psr7 | 4 | CVE-2026-59882, CVE-2026-48998 |
| league/commonmark | 14 | CVE-2026-71488, CVE-2026-33347 |
| squizlabs/php_codesniffer (dev) | 1 | CVE-2026-67434 |
| symfony/mailer | 1 | CVE-2026-45068 |
| symfony/mime | 2 | CVE-2026-45070, CVE-2026-45067 |
| symfony/routing | 2 | CVE-2026-48784, CVE-2026-45065 |
| symfony/yaml | 1 | CVE-2026-109413 |
| twig/twig | 16 | CVE-2026-49981, CVE-2026-48808 |
| webonyx/graphql-php | 3 | CVE-2026-40476 (plus 2 PKSA-only advisories) |

Why it was deferred: Phase 18 lock discipline means changing these versions needs its own scoped and gated plan. guzzlehttp/guzzle and guzzlehttp/psr7 matter to Phase 22, because Drupal's `http_client` service uses them. 22-15 uses symfony/http-client for untrusted fetches, so the importer does not depend on them.

### 2. composer-patches reinstalls redirect and search_api on every install (pre-existing)

On every `composer install`, cweagans/composer-patches removes drupal/redirect and drupal/search_api and reinstalls them with "so that it can be re-installed and re-patched". It then skips two patches with "Could not apply patch":

- search_api: `views_filter_options_callback--2949022-18_0.patch` (Issue #2949022)
- redirect: `redirect-interface_language_different_from_content_language_2991423-22.patch` (Issue #2991423)

Evidence that this was already happening: after 22-03's install, the module trees in the container were byte-identical to the pre-change copies on the host (Mutagen was paused). The only difference was the `.git/` internals of the search_api source clone. The patches most likely already landed upstream (search_api dev-1.x 8f74569, redirect 1.12.0), or no longer apply. Fix: remove the dead patch entries from `composer.json` `extra.patches` (or the patches file) in a dependency-hygiene plan.

## From 22-09 (2026-11-04)

- **`scripts/run-phpunit.sh` exits 1 when every test passes.** The Symfony deprecation helper counts self-deprecation notices ("Using a translatable string as a category for field type", from a contrib field-type plugin) and indirect notices (group's deprecated `GroupMembershipLoader` behind `group.membership_loader`). Plan verify blocks that say "non-zero exit fails" can't pass while this holds, so read the `OK (` line instead. Possible fix in a harness plan: pass `SYMFONY_DEPRECATIONS_HELPER` through the runner (for example `max[self]=…` or `disabled`), or fix the contrib field type's category at source. Not caused by 22-09.
- **`SearchQuerySubscriber` uses `\Drupal::logger()`** for `permission_abort`, because 22-10 owns `social_ai_indexing.services.yml` this wave. Inject `logger.channel.social_ai_indexing` when that file is free.
- **Comments on Open Social Post entities drop out of AI search.** Posts use `field_visibility` (`0` and `2` both labelled Community, `1` Public), not `field_content_visibility`, so `content_visibility_metadata` gives them no value and they fail closed. Map Post visibility deliberately if post comments should be searchable.

## From 22-10 (2026-11-04)

- **`social_ai_indexing.module` has 3 coding-standard errors from before 22-10:** lines 42 and 45 (a case-breaking statement isn't followed by a blank line) and line 78 (inline `\Drupal\group\Entity\GroupInterface` instead of a `use` statement). phpcbf can fix all three. 22-10 added `use Drupal\file\FileInterface;` for its own hook and left these alone.
- **`social_ai_indexing.services.yml` is free again.** 22-09's note asked for `logger.channel.social_ai_indexing` to be injected into `SearchQuerySubscriber` once 22-10 released this file. 22-10 only added `social_ai_indexing.file_text_store`, so that change is still open.

## From 22-11 (2026-11-04)

- **The login page has 5 serious or critical axe violations from before Phase 22** (axe-core 4.13.0, WCAG 2.2 AA tags, Chrome 155; full results in `a11y/axe-login-empty.json`). `tests/a11y/smoke.spec.ts` marks its axe test `test.fail()` until they're fixed.
  - DeepChat widget (`ai_deepchat`), on every page that shows the chat: `button-name` (critical, `.chat-dropdown-button`), `aria-command-name` (serious, `#chat-element`, `.input-button`), `nested-interactive` (serious, `.ai-deepchat--header`). **22-28's `chat.spec.ts` checks this widget's 'closed' state and will fail on these unless 22-28 fixes them.**
  - socialblue: `color-contrast` (serious, `.button--small`, `#edit-submit`, the intro paragraphs), `listitem` (serious, main nav `.nav > li`, `.expanded`).
- **`npm audit` reports 8 advisories in the vitest tree from before 22-11** (vitest, @vitest/mocker, tinypool, vite, esbuild, postcss, nanoid, source-map-js; only vitest is a direct dependency). None are in the Playwright or axe packages. Fix in a dependency-hygiene plan by bumping vitest.

## From 22-05 (2026-11-04)

- **Login page `color-contrast` is fixed by the brand tokens.** After 22-05's palette, `npm run test:a11y` reports 0 `color-contrast` nodes on `/user/login` (was 4: `.button--small` and `#edit-submit` white on `#29abe2` at 2.61:1, the two intro paragraphs white on `#1f80aa` at 4.44:1). The remaining violations are `listitem` (socialblue main nav) and the three DeepChat ones, so `smoke.spec.ts` keeps its `test.fail()`.
- **16 socialbase/socialblue component selectors still declare the stock `#29abe2`** outside the three stylesheets drupal/color rewrites (brand.css, brand--sky.css, tokens.css) and aren't re-declared later, for example `.text-primary`, `.bg-primary`, `.btn-flat`, `.card__link`, `.btn-link:hover`, `.table th.is-active > a`, `.spinner > div`. UI-SPEC Part 1 limits `ln-tokens.css` to its listed AA overrides, so 22-05 left them. If an import screen's axe run flags one, add the selector to the UI-SPEC override list first, then to `ln-tokens.css`.
- **`npm run build` in `../localnodes-onboarding` fails before it compiles anything, and did before 22-05.** `node_modules/better-sqlite3` was compiled for NODE_MODULE_VERSION 141 (Node 25) but the default `node` is v24.21.0 (ABI 137), so `@nuxt/content` dies at module setup. 22-05 didn't rebuild native modules. It verified the build in a scratch copy of the tracked files with `content.experimental.sqliteConnector: 'native'` and a local `buildDir` (build complete, 5 routes prerendered). Fix: `npm rebuild better-sqlite3` under the Node that Vercel and Tom use, or switch Nuxt Content to the native `node:sqlite` connector in `nuxt.config.ts`.
- **Onboarding typography isn't on the 400/600 weights yet.** Task-page headings use `font-bold` (700) and landing components use `font-medium`/`font-bold`. 22-05 only changed colour classes that forcing light mode made fail AA. Phase 23's onboarding delta owns type and copy.

## From 22-12 (2026-11-05)

- **A group comment's own text never reaches the `social_comments` index.** Measured in Kernel on the shipped config: for a comment on a group Topic, `rendered_item` (rendered as the anonymous role, who can't see group comments) and `subject` are both empty. The only text ai_search would embed is the contextual `parent_post_title` (and `parent_post_summary`, empty here), so the comment body (`ZQ7-COMMENT` in the fixture) isn't searchable at all. This is a KNOW-01-style coverage gap, not a leak. Possible fixes: index `comment_body` directly as a main-content fulltext field, or render comments with a role that can view them (AI-SPEC pitfall 11). 22-12's tests mirror the real payload (parent title) in the stub, so the comment door isn't vacuous. Check it in the 22-26 live run.
- **`logger.channel.social_ai_indexing` now exists** (22-12 registered it for the RAG tool). `SearchQuerySubscriber` still calls `\Drupal::logger('social_ai_indexing')`; injecting the service there is the open follow-up from 22-09/22-10. Both resolve to the same channel, so it's tidiness, not behaviour.
- **The function-call plugin manager can't build any tool in a Kernel test without `social_email_broadcast`.** ai's `ActionPluginDeriver` instantiates every action plugin, and social_group's `SocialSendEmail` needs that module's service. Any Kernel test that creates a function-call plugin must enable it (22-12's tests do, through `RagToolTrait`'s note).

## From 22-16 (2026-11-05)

- **The assistant entity still carries the old prompt.** `localnodes_platform/config/install/ai_assistant_api.ai_assistant.group_assistant.yml` `instructions` still tells the model to cite `[1]` and write a SOURCES list. It isn't used on the agent path (`AiAssistantApiRunner::process()` returns through the agent runner before `assistantMessage()` reads it), so answers are unaffected. AI-SPEC §4 "Tool Use" asks for it to be mirrored from the agent YAML or blanked. The file isn't in 22-16's files_modified; whoever next edits that assistant config should do it.
- **`history_context_length: '20'` on the same assistant.** AI-SPEC "State Management" recommends 5 (cost, and less stale material in the replayed history). Same file, same owner.
- **Guard exits log `guard_fallback`, not `answer_summary`.** `answer_summary` is one per answer that reached the finished event. The fallback-rate metric (AI-SPEC §7) is `answer_summary outcome=fallback` plus the `guard_fallback` count. 22-xx's `ai_health_report.php` should sum both.

## From 22-19 (2026-11-05)

- **Resolved here:** both 22-16 items above. The assistant's `instructions` now mirror the agent prompt, and `history_context_length` is 5.
- **`ddev composer reinstall drupal/gemini_provider` is unsafe in this repo.** With cweagans/composer-patches 1.7.3 it removed drupal/gemini_provider, drupal/redirect and drupal/search_api from disk and then aborted ("Package is not installed"). `ddev composer install`, with fresh3's Mutagen session paused, put all three back from the lock and applied both gemini_provider patches. To re-apply a changed patch, delete the package folder and run `composer install` instead.
- **Two dependency patches don't apply, and didn't before 22-19.** On that install composer-patches printed "Could not apply patch! Skipping" for search_api #2949022 (`views_filter_options_callback--2949022-18_0.patch`) and redirect #2991423. Both come from Open Social's own patch list, against unchanged locked versions, so every image build gets the same result. The redirect reroll is already queued (commit 0a1654f, 22.2 plan inputs). The search_api one isn't tracked anywhere yet.
- **The `social_ai_overview` cap is waiting for its tag.** `GeminiRequestConfigSubscriber` caps that tag at 1024, but `AiOverviewService::summarize()` doesn't pass it yet. 22-22/22-31 add it with the overview rewrite.
- **Live checks for 22-27:** (a) the request carries `thinkingConfig.thinkingLevel = "low"` and reasoning tokens drop; (b) with the content-parts patch, loop 2 of the agent doesn't return a 400 (the empty tool-call turn is now sent as `Called <fn> <args JSON>`); (c) input tokens per loop stop growing quadratically; (d) ai_observability's dblog logger copes with the `ThinkingConfig` object in `configuration`. ai_observability is now enabled on DDEV, with log_input and log_output both false.

## From 22-18 (2026-11-05)

- **The "not searchable, no text" report copy says "file" for a web page.** A web page whose wiki text is empty is recorded `imported_not_searchable` / `no_text` (22-18), and `RunReportController::action()` shows "We couldn't find any text in this file. …" for it. The copy is 22-17's and there is no UI-SPEC row for a web page with no text yet; whoever owns the report copy next should add one.
  status: open
- **Ported Creative Commons deeds aren't recognised.** `DetectedLicense::fromUrl()` accepts only the international deeds (`/licenses/by-sa/3.0/`, plus deed/legalcode suffixes), so a jurisdiction port such as `/licenses/by-sa/3.0/us/` records no licence (`not_stated`). That's the conservative reading of D-25a; widening it is a product call.
  status: open

## From 22-31 (2026-11-05)

- **Core's logger channel writes the full request URL into every log record.** `LoggerChannel::log()` sets `request_uri` from the current request, so on the overview route every record (22-22's `AI overview failed`, `Vector search failed`, and this plan's `overview_rate_limited`) carries `?q=<question>` in dblog's location column. This plan's own message and context hold only the limit and the window (OverviewCostTest), and the web server's access log has the same URL anyway. Stripping it would need a log processor or moving the question out of the query string (POST); that's a product/ops call, not done here.
  status: open
- **Per-IP flood limit trusts any proxy.** settings.php sets `reverse_proxy_addresses` to 0.0.0.0/0 when DRUPAL_REVERSE_PROXY is true, so the client IP the per-IP limit sees can be forged with X-Forwarded-For. The per-user limit is the binding control (members-only route). Narrowing the trusted proxy list to Coolify's Traefik network is for Tom.
  status: open
- **Existing instances need the permission and config by hand.** hook_install doesn't run on redeploy, so Cascadia (and boulder/portland if rebuilt in place) need `use ai overview` granted to authenticated. The controller falls back to the shipped limits (30/120/3600/300) when `social_ai_indexing.settings` is missing, so only the permission is required. Deploy note in 22-CONTEXT D-27; needs Tom's OK.
  status: open

## From 22-26 (2026-11-05)

- **On a free-tier Gemini key the worker never finishes indexing this corpus.** Free tier allows 100 embedding requests per minute (`embed_content_free_tier_requests`). The worker's `drush cron:run search_api_cron --force` sends one batch of up to `cron_limit` 50 items. drupal/ai's `AiVdbProviderClientBase::indexItems()` deletes the batch's old vectors, embeds item by item and catches only `AiUnsafePromptException`, so the first 429 aborts the whole batch and nothing in it is marked indexed. On the 22-26 desktop seed (28 pending items, roughly 130 chunks) every pass stalled at 7 of 35, even with the worker's 60 s spacing, and each pass spent about 100 requests of the daily quota. Indexing finished only in smaller spaced batches (`drush search-api:index social_posts --limit=8`, 65 s apart). A paid key (billing accounts closed) or a smaller cron_limit avoids it for this corpus; a real fix is per-item handling or backoff in the indexing path. Product/ops call for Tom and 22.2.
  Update: the shipped AI indexes now cap `cron_limit` at 8 (d13a19e, guarded by `AiIndexCronLimitTest`). That's the mitigation; the drupal/ai fix (embed before delete, or retry/backoff) stays with 22.2. 22-LIVE-CHECK.md has the finding and 22-UPSTREAM-ISSUE-DRAFT.md the unposted issue.
  status: open
- **Fragment-shaped HTML is "not a page".** readability.php rejects HTML without an html/body shell ("Invalid or incomplete HTML"), so the E8 injection fixture imported as `not_a_page` until the seed served it inside a document shell (commit 6e0e2a5). Real sites send whole documents; noted in case a server sends a bare fragment.
  status: open

## From 22-27 (2026-11-06)

- **Keyword search lags until cron runs, for every save, not just the seed's.** Found on desktop-dev: node 36 ("Skill-Share Circle", imported as the E8 injection page on 2026-11-05 19:18 UTC) is in the AI index but not in Solr's `social_content` or `social_all`. The seed did nothing unusual. Open Social ships `social_content` and `social_all` with `index_directly: false` (`social_search/config/install/search_api.index.social_content.yml:227`), so every new or edited item waits for `search_api_cron`. That includes a member's ordinary save and the importer's Topics. The seed's other items got into Solr only because an explicit `search-api:index` ran after they were created, and node 36 came later. `social_posts` (the AI index) has `index_directly: true`, so the assistant isn't affected. Keyword search and the overview's keyword leg are. To check after Phase 22: does every deployed instance run cron often enough (Coolify scheduled task or the entrypoint), or should our distribution set `index_directly: true` on these Solr indexes (cheap: Solr only, no Gemini)? It's a product/ops call. Logged in 22-LIVE-CHECK ("Found on 2026-11-06").
  Side note: the desktop site's `social_posts` still shows `cron_limit` 50, because it was installed before d13a19e (cron_limit 8, config/install only applies on a fresh install). This doesn't matter for the eval, which indexes nothing.
  status: open

## From 22-28 (2026-11-06)

- **Run S7 'answered' and S8 'loaded' once against real answers, after 22-27 day 4.** 22-28 ran both states on canned AI bodies (`tests/a11y/fixtures/canned-ai.ts`, recorded from RQ-01 and RQ-02 in 22-live-run.jsonl) so it wouldn't spend 22-27's free quota. Once day 4 is done, run each state once on a site with a key and an indexed corpus, with the canned route switched off: one chat question (RQ-01 in the P2P group, 1 to 2 chat requests) and one overview for "bioregionalism". Confirm the live markup matches the canned shape, then save the axe results. Known differences to check: the real `/api/deepchat` HTML also carries ai_chatbot's message buttons (the copy icon), which the canned body leaves out. The real agent flow might also return a `should_continue: true` step first ("Calling agents.." / "Searching pages you can see…"). The canned body is a single final answer.
  status: open
- **Desktop Chromium flake on the first suite run.** The first global-setup visit failed with `net::ERR_NETWORK_CHANGED` (desktop-dev, fresh3-a11y). The site answered 200 with curl, and the rerun passed. This is likely Docker network churn from another project starting at the same time. If it happens again, add one retry to global-setup's `page.goto(link)`.
  status: open

## From 22-29 (2026-11-06)

- **`answer_summary` carries no token counts.** AI-SPEC §7 says each answer_summary records input, output and reasoning tokens, a hashed thread id and the sentence count. The record at `CitationRewriteSubscriber.php:137` has none of them. So `ai_health_report.php` prints "tokens per answer" and "monthly cost estimate" as N/A, with the reason. `ai_usage_limits` keeps running token totals per provider since its retention start; the report shows them as context only, because that period isn't the report window and the totals cover every call, not answers. Fix: sum `getTokenUsage()` per agent run (for example on PostGenerateResponseEvent, keyed by the runner id the subscriber already tracks) and add the fields, plus a LogHygieneTest case. Needs a ruling: is it in Phase 22?
  status: resolved (2026-11-06, ruling 3: yes). `TokenTally` sums input, output and reasoning tokens over a run's chat calls (from the TokenUsageDto, or Gemini's raw usageMetadata when the call ran in a Fiber), and answer_summary gains chat_calls, input_tokens, output_tokens, reasoning_tokens and uncounted_calls. The report now prints tokens per answer and a monthly cost estimate. Tests: LogHygieneTest::testAnswerSummaryCountsTokens. Still not recorded: the hashed thread id and the sentence count AI-SPEC §7 also lists.
- **The overview path logs no `answer_summary`.** Only the assistant path does (`@path` is hard-coded to 'assistant'), so §7's "overview p50 above 5 s" has no data and the report prints N/A. AiOverviewService logs `overview_uncitable` only.
  status: resolved (2026-11-06, ruling 3). Each generateFromResults() logs one answer_summary with path=overview (group none, asker n/a; latency is the generation only) and the same token fields. Cache hits log nothing. The report prints overview p50 and overview tokens. Test: OverviewRewriteTest::testOverviewLogsAnswerSummary.
- **Gemini error rate (§7 metric 5) isn't instrumented.** No event records provider exceptions or HTTP status codes (AiOverviewService logs only the exception class). The report prints N/A.
  status: open
- **`html/modules/custom` can't be loaded by PHPUnit as one directory.** `localnodes_web3/tests/src/Kernel/{DefaultNetworksTest,TreasuryStylesTest}.php` extend `Drupal\Tests\safe_smart_accounts\Kernel\SafeKernelTestBase`, which lives only in Phase 21's `repos/safe_smart_accounts` checkout. The composer-installed `safe_smart_accounts` (dev-1.0.x dist) has no `tests/`. On such a tree, any phpunit run over `html/modules/custom` dies with "Class ... SafeKernelTestBase not found" while loading files, before group filtering (seen on fresh3-a11y). The AI-SPEC commands `--group phase22_unit html/modules/custom` and 22-29's Task 3 verify use that path. The CI script runs one directory per module instead. Resolves when the Phase 21 test base reaches the safe_smart_accounts release the lock pins.
  status: open
- **AI-SPEC §5's proposed CI command uses a relative `-c html/core/phpunit.xml.dist`.** Kernel tests run in child processes that can't read a relative config path, so every Kernel test errors ("Could not read html/core/phpunit.xml.dist", 129 of 191 in social_ai_indexing on SQLite). `scripts/ci/phase22-evals.sh` passes an absolute path.
  status: open
- **The tiktoken vocab needs the network the first time.** AiUsageCeilingTest (8 tests) indexes content, and the ai module's TextChunker loads tiktoken's cl100k_base vocab from openaipublic.blob.core.windows.net unless it's in TIKTOKEN_CACHE_DIR (default /tmp/tiktoken). Under `--network none` all 8 errored with "getaddrinfo ... failed"; with a pre-fetched copy they pass (8 tests, 335 assertions). It's tokenizer data, not a model call. The nightly CI job fetches it with `scripts/ci/tiktoken-vocab.sh` (sha256 pinned to yethee/tiktoken's own) and caches it. The gating set doesn't need it.
  status: resolved (CI)
- **"7 of 23 cited sentences not supported" is a label-set artifact, not a retrieval or answer problem (checked 2026-11-07 for the orchestrator).**
  - The v1 label set showed labelers excerpts from another question's retrieval of the same page (P03–P14, P21), or a window that cut off the support (P02).
  - The text the model actually got held the support. For example, RQ-02's excerpt of node 30 has the definition, Jose Ramos twice and the re-localization passage. RQ-03's excerpt of node 31 has the corporate IP and distributed production lines.
  - Retrieval chose the right chunks, and the 1,500-character excerpt window wasn't the cause.
  - Corrected set: `22-29-LABEL-SET-v2.json` (builder `scripts/eval/build_label_set.py`). It needs the two-model relabel before 22-29 calibration and the 22-27 sign-off.
  - Some sentences may still overclaim, for example P06's "primarily associated with Jose Ramos". Only the v2 relabel can say.
  status: resolved as a finding (v2 relabel: 0 not supported, 8 partly). Promoted to a 22-27 merge gate (orchestrator): fix A+B built, rerun after billing.
- **Process slip: a commit identity was set on the command line in fresh3-desk (2026-11-07 ~03:50Z).** fresh3-desk has no git identity. To bring the judge label fix (1cc99c0) into the eval lane, I cherry-picked it with `git -c user.name=... -c user.email=...`, which made desk commit 8b64b4a76 on branch p22-27d. The orchestrator ruled it stays: p22-27d is a throwaway eval branch that is never pushed. From now on, changes reach fresh3-desk with `git cherry-pick --no-commit <sha>` (6a7bd2b went in that way). There are no more identity overrides.
  status: closed (logged)
- **The citation judge is advisory, so improving it is its own backlog item (orchestrator, 2026-11-07).** On the v2 labels it agreed on 12 of 23, with 0 false passes and 4 passes on partly-labelled pairs. Most misses are supported-versus-partial boundary calls. Two bugs in the quote check were fixed along the way (1cc99c0: a bare "1" label; 6a7bd2b: markdown links and curly quotes). Options are a tighter rubric prompt or a stronger judge model, such as a Pro tier. Until then, the 22-27 gate is measured against two-model consensus labels on every cited pair of the rerun. The judge runs alongside, and its agreement with those labels is recorded.
  status: open (backlog). Update 2026-11-07: option B is no longer backlog. The runtime support check is live and on by default (40f31b9, eff51d4, e35c81a). The judge-improvement item stays open.
- **Importer follow-up: strip maintenance and notice boxes on import (orchestrator, 2026-11-07).** The P2P "Bioregionalism (2)" page (node 34) was imported with Wikipedia-style maintenance banners as body text ("do not represent a … improve this article, discuss the issue on the …"). Its excerpt is garbled, which explains the overview's misses on RQ-19 in rerun 2 (S25, S27, S29). The fix: the web importer drops notice/maintenance boxes (ambox and similar classes) before conversion, with a fixture test.
  status: open (importer backlog)
- **Upstream observation: account.set and AccountSwitcher (2026-11-07, from the RQ-13 round 4 tests).** Search API processors switch accounts through core's AccountSwitcher, which dispatches account.set. If a subscriber to account.set throws during that switch, the vector leg's own catch swallows the exception, and the switch is never undone: the current user stays switched for the rest of the request. This is core and contrib behaviour, not ours, and our own swaps restore in finally. Worth an upstream issue: AccountSwitcher::switchTo() sets the account before dispatching, with no rollback.
  status: open (upstream observation)
- **Pre-existing warning on RQ-13 runs:** "Vector search failed: The datasource with ID 'entity:comment' could not be retrieved for index 'Social Posts'". It was seen at 04:06Z and 06:34Z. The overview's vector leg queries social_posts with a comment datasource id. Not investigated.
  status: open
- **Known cost of the support check (B): recall (orchestrator, 2026-11-07: accuracy over completeness).** In reruns 3b and 4, the check removed sentences carrying expected facts: RQ-15 lost "a third" and RQ-18 lost "global/commons" (E5). That is accepted for the 22-27 gate and goes in the 22-27 summary. A way to win them back later: a better judge (the backlog item above), or trimming instead of dropping.
  status: open (known cost)
- **RQ-04 is a known miss (orchestrator, 2026-11-07).** "How does the Commons Transition Plan relate to commons-based peer production?" now gets NO_RELEVANT_CONTENT from the model itself, even with the softened side-by-side rule; line 100's logged prompt carried that rule. Its two sources were cited in reruns 1 and 3. The case is not rephrased.
  status: open (known miss)
- **RQ-01 is a known recall cost on gemini-3.8-flash (orchestrator, option A, 2026-11-07).** "What does bioregionalism organize life around?" was cited in 5 of 5 runs on the earlier models (jsonl lines 1, 29, 59, 94, 97). On 3.8-flash it was cited in 0 of 2. Line 129 got the fallback; line 174, after option A, got the honest no-answer copy. The search found the Bioregionalism page both times, but the model wrote no valid label. It sits next to RQ-04 (not cited in 2 of 5 runs: lines 62 and 100 on the strict join rule; cited on 3.8-flash, line 132). Tuning (prompt, thinking budget) belongs to 22.2, after the gate.
  status: open (known cost)

## From 22-30 (2026-11-07)

Pre-existing Open Social and socialblue issues the 22-30 keyboard and screen-reader runs found on pages that hold Phase 22 screens. None is a Phase 22 screen, so none was fixed here (22-A11Y-MANUAL.md).
- **KB-04: Open Social's emoji picker stays in the Tab order while closed.** On pages with a post or comment form (a group stream, an imported page with comments), the picker sits off screen but keeps 189 Tab stops. Suggested fix: make it `inert` while it's closed. `keyboard.spec.ts` records the count ("Pre-existing stops left out"), so a fix shows as that number dropping to 0.
  status: open (question Q4 for the orchestrator)
- **KB-05: socialblue's stream teaser image links are `aria-hidden="true"` but focusable,** with an empty box (axe rule aria-hidden-focus). There are 3 on the A11y Garden stream.
  status: open
- **SR-06: socialblue's account-header dropdown buttons say `aria-expanded="true"` while closed** ("New Content", "Notifications", the account menu). It shows in every `a11y/sr-*.yml`.
  status: open
- **KB-08 / WK-01, the one that touches Phase 22: socialblue's tab bar hides Import behind a mouse-only arrow.** From 900 px wide, tabs that don't fit move into a list behind a `<span class="caret">` with no role, name or Tab stop. For an organizer that's Import, Membership requests and Invitations. Question Q1 in 22-A11Y-MANUAL.md has the options. `keyboard.spec.ts` keeps a `test.fail()` test that flips when it's fixed.
  status: open (question Q1 for the orchestrator)
- **WK-09: Open Social's social_mentions library asks for `libraries/diff/dist/diff.min.js`, which the installed jsdiff doesn't ship** (only `dist/diff.js`). Each JS aggregation logs three PHP warnings, and a site that shows warnings (local DDEV) puts them in a red box on group pages. Production hides warnings, but the file is still missing. Seen on fresh3-a11y since its install (watchdog from 2026-11-07 02:20). Possible fix: a composer pin or a library override.
  status: open

## From 22-30, after the orchestrator's rulings and the Codex review (2026-11-07)

### Open Social WCAG issue: facts (FOR-TOM #2)

Evidence from 22-30 for the drupal.org issue on socialblue's accessibility. Each item says what we changed in our own layer, so the upstream fix can be compared.
- **The group tab bar's overflow list.**
  - What upstream does: socialblue's `navbar-secondary.js` moves the tabs that don't fit (from 900 px wide) behind a `<span class="caret">` with a jQuery click handler. The span has no role, no name and no Tab stop, which fails WCAG 2.1.1 and 4.1.2. The list's links are `#9b9b9b` on white (`navbar--sky.scss`, `.hidden-list li a`), 2.8:1, which fails 1.4.3.
  - What we do: `localnodes_platform/js/group-tabs.js` puts a real button, "More group pages", inside the caret, with aria-expanded; Escape closes the list and focus returns to the button. `ln-tokens.css` sets the links to palette A's muted text, `#555555` (7.46:1).
- **The emoji picker (Q4, follow-up only).** Open Social's social_emoji picker sits off screen while closed but keeps 189 Tab stops on every page with a post or comment form (WCAG 2.4.3, 2.4.7). Suggested fix: make it `inert` while it's closed. `keyboard.spec.ts` reports the count as "pre-existing stops left out", so a fix shows as 0.
  status: open (follow-up; not fixed in 22-30, orchestrator ruling Q4)
- **Teaser image links** in the stream are `aria-hidden="true"` but focusable, with an empty box (KB-05, above).
- **Account-header dropdown toggles** say `aria-expanded="true"` while closed (SR-06, above).

### Codex review rows that are Open Social's own words or controls (deferred with a reason)

- **"Flexible group"** (the group hero's type label) and **"Topics"** (the tab and list name): Open Social's group type and content type names, shown on every group. They aren't Phase 22's copy. Changing them is a site-wide content-model rename (Topics is also what imported pages are). Deferred to the brand and copy work (22.1 or later). The S1 empty state already says "Pages you import appear in the group's Topics list".
  status: open (deferred)
- **"REFERENCE" in capitals** above a page's title: socialblue's teaser and hero style for the topic type (CSS `text-transform: uppercase`). It's a theme style, not our copy. Deferred to the 22.1 theme pass.
  status: open (deferred)
- **"Follow content"** and the short **"Group"** visibility chip on a page: Open Social's own page actions, not Phase 22's. Deferred with the Open Social copy items above.
  status: open (deferred)
- **The native "Choose Files" button**: its words come from the browser (Chrome's own label, in the browser's language), so a page can't change them. The field's label, "Choose files", is ours and is sentence case. A styled button would replace the native control, which UI-SPEC S2 keeps on purpose (D-11: the native input is always the control). Deferred, with no change planned.
  status: open (deferred, answered)
- **RQ-03 never carries Benkler or "hierarchy" (22-27, every run 2026-11-06 to 11-07).** The answer about commons-based peer production is cited and supported, but the two facts the case requires (E5) never appear. The excerpts retrieved for it rarely contain them. The prohibition "Benkler is credited as Benkler" is met only because no answer mentions him. This is a known recall gap; tuning belongs to 22.2.
  status: open (known cost)
- **Follow-ups from phase verification (22-VERIFICATION.md, 2026-11-07):**
  - The CI gate set (`phase22-evals.sh`) leaves out RQ13StaleAccessTest, GuardRunnerTest and the SupportCheck Kernel tests; they run nightly only, so the leak fix doesn't block an image build. Proposed: add them to the gate set if it stays under about 5 minutes (orchestrator's call).
  - Live RQ-13 positive control: in every live RQ-13 run, the "before" step for P-NON retrieved nothing, so the live passes don't prove the fix by themselves (the Kernel test does). Add an in-process run whose "before" step retrieves G-COM.
  - Re-run `verify_import_searchable.php` on gemini-embedding-2 (the 37/37 result predates the switch).
  - The first GitHub run of the CI gate (time it).
  - Re-run the health report after option A (the 19.5% fallback rate was measured before it).
  - Run S7 and S8 once against real answers (from 22-28).
  status: open
- **22-30 Codex recheck follow-ups (orchestrator, 2026-11-07: logged, no change now).** Our answer stands in 22-WALKTHROUGH.md; Codex's disagreement is quoted:
  - CX-08 (S2 long list): "Page scrolling is reasonable, but does not require leaving the long list without a nearby cue to the remaining controls."
  - CX-14 (S3 address box): "Step 10 still begins with the fragment 'ism'; eight rows and consistent field width have not solved paste verification."
  - CX-15 (S3 'Check licences' button): "A no-JavaScript fallback does not explain the button's continued role after an automatic check in the recorded JavaScript flow."
  - CX-26 (S4 report actions after the table): "The specified table placement leaves the scrolling problem intact, and the cited Import tab is absent from the captured report."
  - CX-28 ("Import more documents"), partly: "'Import more documents' supplies the missing noun, but still does not explain that the link returns to import options."
  - CX-29 (status panel wait): "A previously viewed report and an eventual one-hour warning do not give the standalone status panel an expected wait."
  - CX-30 (searchable vs. ready for the assistant): "The intro and unreadable-file warning do not explicitly explain whether pages waiting for search are ready for assistant questions."
  - CX-34 (assistant scope): "Site-wide access wording does not identify the current group's answer scope; the proposed follow-up remains necessary."
  - CX-36/37 (plain-language answers) moved to 22.2 as D-27: they change cited-answer behaviour and rerun the citation gate.
  status: open (follow-ups)
- **22-30 Codex final pass: two rows partly fixed (orchestrator, 2026-11-07: logged, no change now).**
  - CX-04: the import options screen (S1) still says only "this group"; the forms name the group ("Importing into ‹group name›"), the options screen doesn't.
  - CX-20: the progress line goes from 24 to 25 with no note, while the report explains the count ("25 files, including 1 that can't be imported").
  - CX-16 was verified as wording only; both branches are covered by ImportWebPagesFormTest.
  status: open (follow-ups)
- **Merge review R1, items 1 and 2: known gaps after the fixes (2026-11-07).**
  - The refresh form's own pre-check, and its catch of RefreshNotAllowedException, are covered only through the route and service tests.
  - The second access check, right before the save (access changing while the page is being fetched), isn't exercised. The tests reach only the first check.
  - `SearchStatus::visibleNids()` loads and access-checks every imported Topic of the group, in batches of 100, on each status request and `/import/status` poll. That's correct, but it costs more on very large groups. A per-request memo or a bypass shortcut is a possible follow-up.
  status: open (follow-ups)
- **S7: dragging the scrollbar doesn't stop the answer-start re-check (from the round-3 panel fix, 5a16473).** `showAnswerStart` re-checks at 50, 200, 600 and 1000 ms and stops on wheel, pointer, touch or key input. In Chromium, dragging the scrollbar fires neither `wheel` nor `pointerdown`, so a member dragging it in the first second could be pulled back once. Adding `mousedown` to the stop list would close it.
  status: open (follow-up)
- **Merge review R2, items 1 and 2: known gaps after the fixes (2026-11-07).**
  - Refresh: the refusal when the Topic is deleted during the fetch isn't tested. The pre-save reload would find no Topic; the code path exists but has no test.
  - phpcs: older errors from before this work remain in RunReportController (lines 393-394, 437), RefreshFromSourceConfirmForm (line 26), RefreshFromSource's class comment, and about 10 in RefreshFromSourceTest. New files and the changed DuplicateFinder and TopicFactory pass.
  status: open (follow-ups)
