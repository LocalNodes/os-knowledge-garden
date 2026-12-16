---
gsd_state_version: "1.0"
milestone: v4.0
milestone_name: Safe Group OS → Standard DAO
status: executing
stopped_at: See each phase directory .continue-here.md
last_updated: "2026-11-24T21:26:04.418Z"
last_activity: 2026-11-05. Orchestrator reconciled this section after the 44d3c2f pointer collision.
state_head: 7367fab5e52b2f4234a4127e0ac0220ca2c23fc4
progress:
  total_phases: 36
  completed_phases: 1
  total_plans: 254
  completed_plans: 221
  percent: 3
current_phase: 21, 22, 22.1 (parallel)
current_phase_name: Parallel phases (see Current Position)
last_activity_desc: Orchestrator reconciled parallel phase state
---

# Project State

## Project Reference

See: .planning/PROJECT.md (updated 2026-11-03)

**Core value:** Group Assistants: each Group feels like it has its own intelligent assistant (unchanged). v4.0 adds a safe, standards-based treasury and governance layer on top
**Current focus:** Phases 19, 20, 21, 22 and 22.1 in parallel (see Current Position)

## Current Position

Several phases run in parallel (orchestrated from one session). Each phase keeps its own resume point in its phase directory; per-session STATE verbs are paused to avoid collisions (orchestrator rule, 2026-11-05).

| Phase | Status | Where it stands |
|---|---|---|
| 19 SIWE hardening / WaaP | **Complete** (2026-11-05) | All gates passed (review, security 66/66, validation, verifier 6/6); siwe_login beta5 to beta7 released; beta8 follow-up on a local branch |
| 20 Production baseline | Complete (7/7 plans, verified 7/7 on 2026-11-06, 5add983) | Gap 2 closed by override (Tom); staging on c76934f; Boulder and Cascadia on fb0b4e2 until Tom gives the go |
| 21 Real Safe reads | Executing (wave 1) | 37 plans in 27 waves, 0 complete; Tom's baseline run (21-02) needed before wave 5 |
| 21.1 Treasury-aware assistant | Not started | Inserted 2026-11-05; waits on Phases 21 and 22 |
| 22 Document importer | Executing | 19 of 33 plans done |
| 22.1 Brand & design system | Executing (wave 1) | Brand + landing canvas next, for Tom's approval |
| 22.2 Open Social 13.1 | Not started | Waits on Phase 22 |

Last activity: 2026-11-05. Orchestrator reconciled this section after the 44d3c2f pointer collision.

## Performance Metrics

**Velocity:**
- Total plans completed: 8 (v2.0)
- Average duration: ~10min
- Total execution time: ~76min

**By Phase:**

| Phase | Plans | Total | Avg/Plan |
|-------|-------|-------|----------|
| 12 | 2 | ~27min | ~14min |
| 13 | 2 | ~34min | ~17min |
| 14 | 2 | ~5min | ~3min |
| 15 | 2/2 | multi-session | ~5min |
| 16 | 1/3 | ~3min | ~3min |
| 18 | 3/3 | ~33min | ~11min |

*Updated after each plan completion*
| Phase 18 P02 | 16min | 3 tasks | 4 files |
| Phase 18 P03 | 8min | 3 tasks | 8 files |
**Per-Plan Metrics:**

| Plan | Duration | Tasks | Files |
|------|----------|-------|-------|
| Phase 20 P01 | 10 min | 2 tasks | 3 files |
| Phase 19 P01 | 20 min | 3 tasks | 10 files |
| Phase 19 P03 | 9min | 2 tasks | 16 files |
| Phase 19 P04 | 27min | 3 tasks | 20 files |
| Phase 19 P05 | 14min | 2 tasks | 12 files |
| Phase 19 P06 | 32min | 3 tasks | 16 files |
| Phase 19 P13 | 24min | 3 tasks | 14 files |
| Phase 19 P02 | 70min | 3 tasks | 10 files |
| Phase 22 P01 | 18 min | 2 tasks | 7 files |
| Phase 22 P02 | 35 min | 3 tasks | 9 files |
| Phase 22 P06 | 10min | 2 tasks | 4 files |
| Phase 22 P04 | 12min | 3 tasks | 31 files |
| Phase 22 P03 | 5min | 2 tasks | 3 files |
| Phase 22 P07 | 25min | 3 tasks | 31 files |
| Phase 22 P08 | 15min | 2 tasks | 12 files |
| Phase 22 P09 | 35 min | 3 tasks | 21 files |
| Phase 22 P10 | 10min | 2 tasks | 6 files |
| Phase 22 P11 | 10 min | 2 tasks | 9 files |
| Phase 22 P05 | 11 min | 3 tasks | 19 files |
| Phase 22 P12 | 27 min | 3 tasks | 15 files |
| Phase 22 P13 | 46min | 3 tasks | 13 files |
| Phase 22 P14 | 50min | 3 tasks | 26 files |
| Phase 22 P15 | 11min | 2 tasks | 3 files |
| Phase 22 P16 | 33 min | 3 tasks | 13 files |
| Phase 22 P17 | 38min | 3 tasks | 18 files |
| Phase 22 P19 | 20min | 3 tasks | 14 files |
| Phase 22 P18 | 59min | 3 tasks | 21 files |

## Accumulated Context

### Decisions

**v3.0 (Web3 Treasury & Identity) — roadmap-level:**
- Hybrid hardening, not rewrite: keep strong (correct SIWE crypto, Group↔Safe scaffolding), rebuild weak (mock on-chain layer, abandoned balance feature, nonce-replay bug)
- Architectural spine: signing keys never touch PHP — browser signs/executes (protocol-kit@7/viem); PHP only reads chain state + confirms receipts server-side
- One shared on-chain read path (`EthRpcClient` + `brick/math`) lives in `siwe_login` (base of the four-module chain) — every upper module consumes it without cycles
- Mock-mode deleted from runtime entirely (mocks live only in `tests/`); RPC-down → explicit error, never fabricated/silent-zero
- EIP-1271 smart-contract-wallet login fenced (EOA-only) for v3.0; fail closed with clear message
- Finality per-network configurable, Sepolia = 1 confirmation; Safe Tx Service backing (API key vs self-host) decided in Phase 24
- TDD (TEST-01) woven through every phase as failing-then-passing tests, not a trailing phase; UI-01/02 consolidate in Phase 25

**v2.0 (LocalNodes-as-a-Service) — preserved history:**
- Nuxt 4 on Vercel with Nitro server routes (BFF pattern) — no separate backend
- Stripe Checkout (hosted redirect), webhook-first provisioning — payment before infra
- Upstash Redis as state bridge between Stripe webhooks, GitHub Actions, frontend polling
- Resend for transactional email — DNS (SPF/DKIM/DMARC) configured in Phase 12, DMARC p=none for warmup
- Polling (not SSE) for status updates during provisioning wait
- GitHub Actions `return_run_details` (Feb 2026) for reliable run ID tracking
- Nuxt 4 project in sibling directory localnodes-onboarding/ (separate git repo from Drupal codebase)
- Marketing copy in content/index.yml for easy iteration without touching components
- CSS-only geometric art in hero (no photos per locked decision)
- Valibot for both client-side form and server-side query validation (1.4 kB vs Zod's 17.7 kB)
- Pure function unit tests for server route logic instead of full integration tests
- 13 reserved subdomains covering infrastructure and common admin paths
- Password field removed from onboarding form — 2 fields (community name + email). Password auto-generated server-side with one-time login link (Phase 15).
- Drupal username format: "[Community Name] Admin" (e.g., "Cascadia Admin") — email set separately via --mail flag
- Valibot schema extracted to utils/ for independent testability without component mounting
- autofocus on Community Name input to control initial focus
- [Phase quick]: Self-Host card positioned left with neutral styling; Managed card right with highlight as recommended option
- Server-side Stripe SDK only (no @stripe/stripe-js) -- Checkout redirect mode handles all payment UI on Stripe's domain
- Stripe metadata on both Checkout Session and subscription_data for webhook access in both checkout.session.completed and recurring events
- useStripe() singleton pattern in server/utils/ with Nitro auto-import
- readRawBody (not readBody) for webhook signature verification -- parsed JSON destroys Stripe signature
- Pure function testing pattern for webhook logic: validateWebhookHeaders, parseWebhookEvent, handleCheckoutCompleted
- Stripe Dashboard receipt emails enabled for both successful payments and refunds (PAY-02 verified)
- triggerProvisioning extracted to server/utils/provisioning.ts with dependency injection (redis + dispatchFn) for testability
- provision-handlers.ts holds pure handler functions for status and callback endpoints
- Redis SETNX with 1-hour TTL for idempotency, 24-hour TTL for provisioning state hash
- Provisioning state machine: triggered -> provisioning -> installing -> creating_user -> sending_email -> complete/failed
- User creation moved from GitHub Actions SSH to Docker entrypoint (SSH port 22 blocked from GH runners)
- Organizer details passed as Coolify env vars (ORGANIZER_EMAIL, ORGANIZER_NAME, RESEND_API_KEY, etc.)
- Coolify API: PATCH only updates existing env vars, POST creates new ones. POST must NOT include is_build_time (causes 422)
- Drupal outbound email switched from sendmail to Resend SMTP (smtp.resend.com:465), API key via settings.php $config override
- Pure helper extraction pattern: composables export testable pure functions (getStageIndex, formatTimeRemaining, etc.) for unit testing without Vue reactivity context
- useCountdown returns `remaining` (not `count`) in @vueuse/core@14.2.1 — corrected from research
- [Phase 18]: OQ-1 = Branch (b): no functional web3p-free siwe_login release exists (only beta4, which declares web3p; betas 1-3 predate crypto integration). The replace:{web3p/web3.php:*} directive is RETAINED as the web3p exclusion mechanism; only the patch entry + patch file are deleted. DEPS-02 stays Pending (full closure needs an upstream web3p-free release).
- [Phase 18]: composer.lock was synced by recomputing content-hash via Composer\Package\Locker (not a full composer update --lock, which fails on pre-existing upstream drift: ai_agents dev-1.3.x now needs drupal/ai ^1.4.0). One-line lock diff, zero package version bumps.
- [Phase 18 / DEPS-03]: ext-gmp relaxed via config.platform.ext-gmp shim (composer.json) — relax-don't-compile. Verified empirically: DDEV has bcmath, lacks gmp; elliptic-php auto-selects bcmath. Flag-free `composer install` now exits 0 across DDEV/worktree/prod; every `--ignore-platform-req=ext-gmp` call site removed.
- [Phase 18 / DEPS-03]: config.platform alone is NOT enough when the lock is hand-synced — composer's install-time lock-compat check reads `platform-overrides` from the lock body, not config.platform. Had to inject `platform-overrides.ext-gmp` into composer.lock (the block a full `composer update` would write). Content-hash is composer.json-only, so adding it to the lock does not desync.
- [Phase 18]: [Phase 18 / DEPS-04]: require-dev = drupal/core-dev ^10.6 (->10.6.10, holds PHPUnit at 9.6.34 to match core 10.6.3 test base classes) + brick/math ^0.17 (->0.17.2, gmp-free, php ^8.2 ZERO ext, for the Phase-20 EthRpcClient). phpstan/extension-installer + dealerdirect/phpcodesniffer-composer-installer pre-approved so non-interactive installs never prompt.
- [Phase 18]: [Phase 18 / DEPS-04]: composer.lock re-synced by GRAFT, not full re-resolution (which hits the ai_agents dev-1.3.x -> drupal/ai ^1.4.0 drift and drops ai_provider_deepseek/ollama/openai, Pitfall 4). Scoped 'composer update core-dev brick/math --no-install' produced a resolved lock; grafted its 84-pkg packages-dev + composer.json content-hash onto HEAD's 263 production packages, re-adding the 5 wrongly-removed prod packages. Flag-free install exits 0; watched prod pkgs unchanged.
- [Phase 18]: [Phase 18 / DEPS-04]: html/core/phpunit.xml is GITIGNORED by Drupal core (env-local), filled with DDEV values (SIMPLETEST_DB=mysql://db:db@db:3306/db) but NOT committed; the git-tracked harness artifact is SmokeTest.php in the localnodes_web3 wrapper. Smoke tests prove the harness BOOTS (PHPUnit OK 1 test; vitest 1 passed); real TEST-01 per-module coverage lands upstream in Phases 19/22/23.
- [Phase 20]: [Phase 20 / 20-01]: Phase 20 runs inline in the main session (interactive mode), not via gsd-executor subagents. Tom invoked /gsd-execute-phase 20 without --interactive and chose Execute at the 20-01 menu. — Only the main session has the mcp__coolify__* tools; a Bash-only gsd-executor would halt at the plan precondition. The plan objective names --interactive as the way to run this phase.
- [Phase 20]: [Phase 20 / 20-01]: The Coolify auto-deploy flag is UNKNOWN (get_application returns no auto-deploy key), but the four os-knowledge-garden apps use the Public GitHub source (github_apps id 0) and the repo has 0 webhooks, so no push can reach Coolify for them today. Plan 20-02 re-checks the webhook count right before Tom merges. — Plan 20-02 cannot merge while auto-deploy is on (P8). The flag is not readable through the API, so the merge gate rests on the push route (source type plus repo webhooks), checked again at merge time.
- [Phase 20]: [Phase 20 / 20-01]: Cascadia running image stays UNVERIFIED - Coolify keeps no deployment records for any app (list_for_app count 0), so no pull digest exists to read. 8d03591 remains an assumption (20-RESEARCH A1) for plan 20-03 to settle over a shell. — Plan rule: no image identity is recorded as fact without a cited probe or MCP output; unsupported claims are marked UNVERIFIED.
- [Phase 19]: [Phase 19 / 19-01]: siwe_login dev home = manual clone at repos/siwe_login on 1.0.x with a relative symlink from html/modules/contrib/siwe_login; composer.json/lock untouched; the beta4 composer copy is parked at repos/.siwe_login-1.0.0-beta4-composer-copy
- [Phase 19]: [Phase 19 / 19-01]: Upstream delta frozen at origin/1.0.x 39d0642; 1.0.x is fit as the beta5 base once 19-03..19-08 land (19-DELTA-REVIEW.md)
- [Phase 19]: [Phase 19 / 19-01]: ddev start cannot finish (host mkcert missing); PHPUnit runs via docker run of ddev/ddev-webserver:v1.24.6-fresh3-built on ddev-fresh3_default with the tree bind-mounted. Kernel runs need -c /var/www/html/html/core/phpunit.xml (absolute)
- [Phase 19]: 19-03: InvalidSiweMessageException logs only when a logger service exists, so the plain-PHP SIWE core throws its typed exception without a container
- [Phase 19]: 19-03: SignatureVerifier rejects r/s outside [1, n-1] before EC work (elliptic-php has no range check; s = n would return FALSE and skip 19-05's classifier)
- [Phase 19]: 19-03: v narrowed to {0,1,27,28}; leading-zero Chain ID rejected; ABNF statement charset enforced; empty Resources: accepted but not round-tripped (19-04 should fix the JS emitter)
- [Phase 19]: 19-04: SIWE nonce binding is an explicit per-session token (session attribute siwe_login.nonce_binding, sha256 in tempstore key and record), never the PrivateTempStore owner; issue/consume lock the session slot
- [Phase 19]: 19-04: validateMessage(string,string) returns VerifiedSiweLogin, validated once per request; typed exceptions propagate (MalformedSignatureException reaches 19-05)
- [Phase 19]: 19-04: nonce statement 'Sign in to <site name>' only when it fits the EIP-4361 charset, else the module default
- [Phase 19]: 19-05: the eth_getCode RPC only words a rejected signature (403 contract / 401 unknown / 400 EOA); every classifier outcome rejects, at most 2 URLs, chain_rpc_url else mainnet-only fallbacks
- [Phase 19]: 19-05: /siwe/verify error bodies are fixed strings; exception text goes to the siwe_login logger only
- [Phase 19]: 19-05: siwe_login Kernel tests default http_client to an empty MockHandler, so no test can reach a live RPC
- [Phase 19]: 19-06: Functional tests run over real HTTP against a throwaway php -S container (siwe-web:8080) on the DDEV network; the DDEV web container serves nothing and its /var/www is the Mutagen volume
- [Phase 19]: 19-06: pending_siwe_data is kept after the email form on every path until a link is confirmed, so a revisit gives no enumeration signal
- [Phase 19]: 19-06: D-12 links attach only through EthereumUserManager::linkVerifiedAddress() (address lock, then account lock, loadUnchanged, empty and unique recheck); confirm() judges uid > 0 only by the session's link_<hash> entry, HMAC over timestamp:uid:mail:address, 86400 s
- [Phase 19]: 19-13: onboarding hand-offs (pending_siwe_data, verification_<hash>, link_<hash>) live in SiweHandoffStore, bound to SiweNonceStore::currentBinding() and staged; key is 'siwe_handoff:' + sha256(name:binding) because key_value_expire.name is 128 chars
- [Phase 19]: 19-13: /siwe/create-username acts only on STAGE_USERNAME, which only the inbox link (confirm uid 0) sets while require_email_verification is on (D-13)
- [Phase 19]: 19-13: every wallet-binding writer runs lookup+save under withAddressLock ('siwe_login_link:<sha256>'), once per public writer; lock failure is AddressLockUnavailableException, FALSE in linkVerifiedAddress (D-11)
- [Phase 22]: Phase 22 tests use Kernel (GroupAccessKernelTestBase): Open Social's flexible-group access stack boots in KernelTestBase (37 modules, 7/10 attempts); no BrowserTestBase or DTT
- [Phase 22]: Kernel tests mirror Open Social hook_install() role grants (grantShippedPermissions) because Kernel never runs hook_install
- [Phase 22]: H-MO for members of H is access-visible; leak tests must hide it via the G scope hint (SCOPE_HIDDEN), not access('view')
- [Phase 22]: Anonymous visitors are denied comments inside groups (flexible_group-anonymous lacks access comments): policy, not a leak
- [Phase 22]: P2P Foundation Wiki API path is /api.php (not /w/api.php); fixtures captured 2026-11-04 by browser automation in the orchestrator session, pending Tom's confirmation (D-23)
- [Phase 22]: Check Drupal private:// with \Drupal::service('file_system')->realpath(); PHP realpath() never resolves stream wrappers (returns false)
- [Phase 22]: 22-06: Worker loop is a separate docker/worker-loop.sh forked by the entrypoint before exec apache2-foreground; WORKER_ENABLED=false disables it
- [Phase 22]: 22-06: Worker discards all drush output and logs only UTC timestamp, command and exit code (T-22-12)
- [Phase 22]: 22-06: Install-time 3x drush cron block removed; the worker's first pass does the indexing (search_api_cron is on a 15-min ultimate_cron schedule)
- [Phase 22]: 22-06: KNOW-01 left open; the worker is one of four parts (upload route, batch, worker, extraction)
- [Phase 22]: Encrypted and truncated PDFs are expect failed (reason unreadable); smalot throws on both, no fatal
- [Phase 22]: PhpWord MsDoc reads all three .doc fixtures, so no legacy .doc decision was needed; it emits ~56k warnings per .doc that 22-13 must contain with a local error handler
- [Phase 22]: cases.yml conventions: RQ-10 list scope, RQ-11 negative half in RQ-08/09 forbidden, RQ-17 forbidden covers output doors only, all cases label.by draft until Tom confirms
- [Phase 22]: 22-03: symfony/http-foundation bumped v6.4.34->v6.4.50 with the http-client/readability additions (Tom, option both): CVE-2026-48736 PRIVATE_SUBNETS IPv6 transition gap + CVE-2026-108082 ReDoS. 22-15 SafeFetcher must still pass explicit subnets (PRIVATE_SUBNETS + ::/96, 2002::/16, 2001::/32, 64:ff9b::/96, 64:ff9b:1::/48) and test one address per prefix
- [Phase 22]: 22-03: scoped composer update drops 5 orphan packages (deepseek/ollama/openai providers, polyfill-php85); lock rebuilt via Phase 18 graft so they stay. Pause only the fresh3 Mutagen session (MUTAGEN_DATA_DIRECTORY=~/.ddev_mutagen_data_directory), never --all
- [Phase 20]: [Phase 20 / 20-02]: VERIFIED IMAGE is GHCR 809adf9 (PR #26 merge, contains PR #27): PHP 8.3.36 from image config, revision 809adf9794362a456dd77819a7442d9e5a2d58be, latest = same index digest. No instance starts below PHP 8.3.36 (PHP2Shell). Provisioning now needs COOLIFY_API_TOKEN with read:sensitive (unverified).
- [Phase 22]: 22-07: localnodes_import tracer works end to end (form -> batch -> group Topic tracked status 1, nothing registered for post-request indexing -> report); later importer Kernel tests extend ImportKernelTestBase (module_installer install with dependencies off, real private://, UploadTestFileSystem)
- [Phase 22]: 22-07: progressive batches serialize form_state; the file element's UploadedFile value must be dropped after file_save_upload (HTTP 500 otherwise). Titles and source_name use the uploaded client name, not core's renamed name_0 file name
- [Phase 22]: 22-07: shipped config/install YAML in localnodes_import carries dependencies.enforced.module so uninstall removes it; localnodes_platform now depends on localnodes_import, so pmu of the importer also uninstalls platform (whose config survives, blocking plain drush en)
- [Phase 22]: 22-08: citation copy (no-answer per scope, fallback) lives in CitedAnswer public constants, not t(); byte-identical per scope (T-22-20); translation deferred
- [Phase 22]: 22-08: CitedAnswer::linkTexts() makes Sources link texts unique (brackets->parens, ' (2)' suffix for repeated titles); comments are 'Comment on <parent title>' linking parent#comment-N
- [Phase 22]: 22-08: CitationInvariants::check() returns 'code: detail' violations (numbering, dangling, orphan, duplicate_link_text, leftover_label, absolute_url_in_body, link_in_body, url_not_root_relative, not_in_registry, duplicate_entity, malformed_sources_line, parse_failure); CitationRewriter never calls markRewritten() (22-16 owns it)
- [Phase 22]: 22-09: A present but unusable scope hint (non-numeric, 0, a group that doesn't exist or that the asker can't view) aborts AI search with zero results; NULL/'' count as absent on both the option and runner-context paths
- [Phase 22]: 22-09: Site-wide AI search (no hint) returns no members-only (group) content for anyone; inside a group's assistant, members of that group get it
- [Phase 22]: 22-09: Every AI search abort logs one 'permission_abort index=@index reason=@reason' warning (codes missing_group_id, missing_field_content_visibility, invalid_scope_hint, scope_group_unavailable, filter_error); exception text is never logged
- [Phase 22]: 22-09: Comments take their post's field_content_visibility via the content_visibility_metadata processor; comments on Post entities (field_visibility) get no value and fail closed
- [Phase 22]: 22-10: FileContentExtractor support follows ai_file_to_text's installed extractors (isSupported), then FileTextStore first, then extract once from the real path and store (empty results too, so a hostile file is parsed at most once per sha256)
- [Phase 22]: 22-10: ai_file_to_text stays optional for social_ai_indexing: the processor gets a NULL extractor manager and extracts nothing without it
- [Phase 22]: 22-11: a11y harness stays on @playwright/test 1.63.0 + @axe-core/playwright 4.13.0 (fallback unused; Chrome 155 works); specs map to anonymous/steward/member projects by file-name lists in tests/a11y/playwright.config.ts
- [Phase 22]: 22-05: ln-tokens.css is moved to CSS_AGGREGATE_THEME via hook_css_alter (core assigns module CSS to the default group after hook_library_info_alter; group sorts before weight)
- [Phase 22]: 22-05: onboarding app.config.ts moved to app/app.config.ts - Nuxt 4 only reads it from srcDir, so the old root copy never applied (app ran on Nuxt UI default green)
- [Phase 22]: 22-05: check_token_parity.mjs holds only the name mapping, never values; rerun it at every a11y gate
- [Phase 22]: 22-12: F-3 leak (vector filter failing open) was both visibility and scope; on the real backend checkEntityAccess covers visibility, so the residual leak is scope (other groups' pages). PermissionAwareRagTool (class swap on ai_search:rag_search) checks access('view') then group scope per result before labelling
- [Phase 22]: 22-12: RAG tool fails closed with one byte-identical no-results text (unusable scope hint, disallowed index, aborted query, search error); 12-source budget per request, chunks of one entity merged under one [R#]; fences stripped from excerpts and titles
- [Phase 22]: 22-12: Vector server embedding_strategy switched to contextual_chunks; applies on next fresh install + full reindex (22-26)
- [Phase 22]: 22-13: .doc files get file-name titles; MsDoc never parses SummaryInformation into DocInfo, so one parse gives text only
- [Phase 22]: 22-13: TopicFactory saves the item outcome and content_hash inside the localnodes_import:{gid}:{sha256} lock, so a simultaneous same-file import sees the first Topic
- [Phase 22]: 22-13: ExtractedDocument.failure may also be 'unsupported_type'; ImportOutcome::duplicate has no reason code; only Topic-creating outcomes get search_item_id
- [Phase 22]: 22-13: ImportRunFinalizer::finalize(run, status=finished) leaves closed runs alone; ImportBatch::finished passes stopped for an errored batch; callers must decide staleness first (22-17)
- [Phase 22]: 22-14: rights checkbox validated on the raw input being exactly 1 (core checkbox treats a posted 0 as ticked); run records rights_confirmed_by/at from session and request time
- [Phase 22]: 22-14: UploadRules service is the single source for the importer's allow-list, size limit and refusal copy (form, endpoint, upload.js via drupalSettings)
- [Phase 22]: 22-14: axe on Phase 22 screens scopes to #block-socialblue-content and h1 (DeepChat sits inside main)
- [Phase 22]: 22-15: SafeFetcher EXTRA_BLOCKED holds 8 ranges (CGNAT, 192.0.0.0/24, 198.18.0.0/15 + the five IPv6 transition prefixes) and the guard client is built with the explicit 25-range list; a reflection test proves it (22-03 'both')
- [Phase 22]: 22-15: SafeFetcher sets Accept-Encoding: gzip itself, which disables Symfony's auto-decoding, so it inflates gzip/deflate in 8 KB slices and returns too_big past 5 MB (gzip-bomb safe)
- [Phase 22]: 22-15: reason mapping beyond the plan: redirect exhaustion and 5xx -> no_response; plain 403/401/other 4xx, 3xx without Location, broken body -> unknown; a challenged host is remembered per fetcher and never asked again (D-23)
- [Phase 22]: 22-15: SafeFetcher gained an optional 5th constructor arg ?Closure $resolve (test seam, passed as the pinned 'resolve' option); 22-18 should keep one fetcher per batch run so politeness, challenge memory and DNS pins persist
- [Phase 22]: 22-16: in_group (no-answer copy) = a group_id key is present in the runner context, valid or not, so forged scopes S/999999/abc get one reply
- [Phase 22]: 22-16: subscribers use literal ai_agents event-name strings, since social_ai_indexing doesn't depend on ai_agents
- [Phase 22]: 22-16: guard exits log guard_fallback only; fallback rate = answer_summary outcome=fallback + guard_fallback count
- [Phase 22]: 22-16: on a non-verbose guard fallback the guard deletes the stored unfinished agent (ai_assistant_threads) so the thread isn't poisoned
- [Phase 22]: 22-17: Report summary numerator is imported + not searchable ('18 of 21 imported.' over '17 imported'); the UI-SPEC example reads '18 imported'. Tom to confirm which document moves
- [Phase 22]: 22-17: An in-progress run is finalised on report load only after 30 minutes without any item change; a live run shows the run title and an In progress badge
- [Phase 22]: 22-17: BatchThemeNegotiator (priority 500) picks the default theme on /batch only when the stored batch's first set carries localnodes_import; progress-a11y.js loads only through the importer's progress-bar suggestion
- [Phase 22]: 22-17: bot_challenge fetch failures have no copy row and fall back to the unknown-error copy; 22-23 should decide
- [Phase 22]: [22-19] G8 = warn-and-provision, demos exempt (Tom, 2026-11-05): status-report error + provisioning check, no runtime block; exemption reads DEMO_MODULE ?: 'localnodes_demo' (entrypoint default), so only DEMO_MODULE=none needs GEMINI_KEY_TIER=paid
- [Phase 22]: [22-19] Gemini caps at PreGenerateResponseEvent by caller tag (assistant 2048, overview 1024, thinking LOW, no sampling keys); gemini_provider content-parts reset via composer patch; ai_observability DDEV-only with log_input/log_output false
- [Phase 22]: 22-18: Stored imported HTML keeps only the imported_html format's tags and attributes; i/b become em/strong so quotes keep emphasis
- [Phase 22]: 22-18: A MediaWiki is trusted only on its own host (EditURI/script link and siteinfo server must match the page/api host)
- [Phase 22]: 22-18: licenseIn: the first rel=license decides even if not open; badges only without rel=license, exactly one open licence, any non-open CC badge voids them
- [Phase 22]: 22-18: Ordinary page canonical URL = fetched final URL normalised; rel=canonical not trusted
- [Phase 22]: 22-18: Ported CC deeds (/licenses/by-sa/3.0/us/) are not recognised and record not_stated (deferred)
- [Phase 22.1]: 22.1-01: RESEARCH A5 holds (tailwindcss v3.4.17 colors.js: sky and zinc hexes match) and A4 holds (Mailpit /api/v1/message/<ID>); option A's Nuxt scale constructed by the planner (900 = #0e4b66)
- [Phase 22.1]: 22.1-01: measured 283 pairings: stock fails 22/30, A and C fail only primary on Nuxt's default bg-accented (zinc-200), B fails none; shared Nuxt defaults (text-dimmed, dark border-accented 1.91) fail in every option and go to 22.1-05/08
- [Phase 22.1]: 22.1-01: orchestrator-proposed rows in BRAND.md (teal, dark-mode stance, radius) dated 2026-11-04 per 22-UI-SPEC; only three rows are Tom's
- [Phase 22]: 22-20: The Source box reads DetectedLicense::fromLabel() for the deed and full licence name (22-18 is committed and names it the 22-20 contract), not a copy of the label format
- [Phase 22]: 22-20: An open field_source_license key shows its allowed-values label on the Source box and in citation_license (one source for both); a DetectedLicense label in field_source_license_text shows as itself; anything else shows no licence
- [Phase 22]: 22-20: Licence link aria-label is the full licence name; its '(opens another site)' note is attached via aria-describedby so screen readers still hear it
- [Phase 22]: 22-20: The credit paragraph after an imported blockquote keeps body styling; only the quote (4px #8a8a8a rule, 16px padding) and a cite inside it are styled, since CSS can't tell a credit from the page's next paragraph
- [Phase 22]: 22-20: citation_url and comment permalinks are stored root-relative (D-19); citation_source_url, citation_license, citation_attribution are social_posts attributes
- [Phase 22]: 22-21: The chat service-error copy lives on the assistant entity (error_message and all five specific_error_messages; DeepChatApi returns it with a 500), mirrored in DeepChat errorMessages overrides
- [Phase 22]: 22-21: DeepChat 'names' not set; bot_name 'AI assistant' stays in config, and the always-visible header plus first message carry the AI disclosure (a name column squeezed answers in the floating panel)
- [Phase 22]: 22-21: ai_deepchat template overridden from social_ai_indexing (hook_theme_registry_alter) to clear the chat's axe violations: menu button beside the role=button header, named 'Chat options'
- [Phase 22]: 22-21: Functional (BrowserTestBase) tests run inside the DDEV web container via scripts/run-phpunit.sh (auto-picked); sidecar runs exclude phase22_functional
- [Phase 22]: 22-22: The overview's keyword leg (Open Social social_content) lets a member see their own groups' members-only Topics (applyMemberAwareFilters: visibility public/community OR (group AND groups IN memberships)), the same rule as the search results list on that page. The vector leg and the assistant keep 22-09's rule (no members-only content without a scope group). Every result is still checked with access('view').
- [Phase 22]: 22-22: The overview builds a fresh SourceRegistry per generation (not the shared request service), so no labels carry over between overview calls or into an agent run.
- [Phase 22]: 22-22: A provider failure or uncitable reply is cached as 'no overview' for 600s, like NO_RELEVANT_CONTENT, so a failing provider is not called again on every search (D-27 cost safety).
- [Phase 22]: 22-23: The import summary's related object is the first imported Topic's group relationship (like create_topic_gc), not the group: a group-entity activity gets no recipient group and the stream filter drops it
- [Phase 22]: 22-23: Summary message template and fields ship in config/optional; count is a field plus the [message:localnodes_import_summary] token, because message arguments break Open Social's ActivityFactory text
- [Phase 22]: 22-24: S3 licence line always reads 'We'll credit the ‹site name› on each one.' (D-25 example literal); live it reads 'credit the Wikipedia'. Tom to confirm the wording rule.
- [Phase 22]: 22-24: With JavaScript, a textarea change runs Check licences through that button's #ajax (no #ajax on the textarea: core disables the triggering field, so a quick Import posted no addresses). Check licences reports no errors.
- [Phase 22]: 22-24: Refresh from source confirmation is a page, not a modal: initial focus on Keep current version, Escape and cancel return to the report (?run=). Route parameter is {topic}, not {node}, so Open Social doesn't show the node hero.
- [Phase 22]: 22-24: Each refresh is its own web run (rights from session and request time, visibility and page type from the Topic) with one refreshed row, or one failed row that keeps the nid; the body gets a new revision, saved syncing, credit fields untouched.
- [Phase 22]: 22-25: S5 M counts imported and imported-not-searchable rows only (refreshed/duplicate/failed rows name a Topic already counted); an imported page with no social_posts tracker row counts as waiting
- [Phase 22]: 22-25: stale = a waiting page whose tracker row (or the item, untracked) changed over an hour ago; a deleted Topic unlinks every row naming it and only its import row becomes 'deleted'
- [Phase 22]: 22-25: Import tab empty state and S5 panel key on M = 0, Past imports on any run; the landing closes stale open runs on load like the report
- [Phase 22]: 22-31: The overview route is _format json, so an anonymous request gets a JSON 403 instead of r4032login's 307 to /user/login
- [Phase 22]: 22-31: AiOverviewController falls back to the shipped limits (30/120/3600/300) when social_ai_indexing.settings is missing, so pre-existing instances need only the 'use ai overview' grant
- [Phase 22]: 22-32: The embedding cache is gated on the search_api_ai_search backend id; in Kernel tests the stub backend (social_ai_indexing_test_stub) opens no query context, so a test that needs the cache live on the stub must mock the server or widen the gate
- [Phase 22]: 22-32: The chatbot guard (REQUEST priority 25, ai_chatbot.api POST) falls back to built-in DEFAULTS (2000/60/200/120/3600) when social_ai_indexing.chatbot_limits is missing, since existing instances never get the new config object on redeploy
- [Phase 22]: 22-33: An AI index run at the ai_usage_limits ceiling stops at search_api INDEXING_ITEMS (before the VDB backend deletes old vectors), and a run that crosses the ceiling stops at its next embeddings call; both throw SearchApiException so search_api logs it and keeps the items tracked.
- [Phase 22]: 22-33: On drupal/ai dev-1.3.x no InputLengthLimit guardrail config ships; the overview attaches localnodes_ai_requests when it exists, and the chatbot has no attach point (22-GUARDRAILS.md). Re-run Tasks 2 and 3 after the Phase 20 bump.
- [Phase 22]: 22-26: every shipped AI search index (social_posts, social_comments) caps cron_limit at 8, guarded by AiIndexCronLimitTest; free-tier Gemini 100 req/min and a 429 aborts the whole batch. Mitigation only: the drupal/ai fix (embed before delete, or retry/backoff) is 22.2's.

### Blockers/Concerns

- **Release gate (2026-11-05, orchestrator): no real community is provisioned until Phase 22's comment-visibility fix (22-09 b3e5bc7: ContentVisibilityMetadata on social_comments, fail-closed SearchQuerySubscriber) is on origin/main and a live leak check passes.** origin/main's social_comments index has no field_content_visibility, so the Qdrant backend drops the permission filter on comment search. Demo sites hold only sample content, so no hotfix.

- [v3.0 Phase 23/24]: Highest-risk phases (client/server signing boundary, Safe Tx Service API-key migration retired 2025-10-27, tx state machine + finality). Flagged for `/gsd:research-phase` at plan time.
- [v3.0 Phase 18]: Three drifting module copies + stale composer.lock + over-strict ext-gmp must resolve before any code is reliably TDD-able. Hard prerequisite. (UPDATE 18-01: stale lock RESOLVED. UPDATE 18-02: over-strict ext-gmp RESOLVED via config.platform shim. Remaining: module drift = cross-repo os-sandbox subtree retirement, follow-up.)
- [v3.0 Phase 18 DEPS-02 follow-up]: To fully close DEPS-02 (drop the retained `replace:{web3p/web3.php:*}` hack), a web3p-free `siwe_login` release must land upstream on drupal.org and root `require` repoint at it. Until then the `replace` directive stays. DEPS-02 left Pending in REQUIREMENTS.md.

### Quick Tasks Completed

| # | Description | Date | Commit | Directory |
|---|-------------|------|--------|-----------|
| 1 | Add self-host card alongside managed pricing card on landing page | 2026-03-04 | e0739db | [1-add-self-host-card-alongside-managed-pri](./quick/1-add-self-host-card-alongside-managed-pri/) |

### Roadmap Evolution

- Phase 46 added: Take back a proposed payment before it is sent (pilot gate; depends on phase 44; owner canvas before any build)

## Session Continuity

Last session: 2026-11-05T09:41:08.561Z
Stopped at: Completed 22-18-PLAN.md
Resume file: None

---
*State initialized: 2026-02-23*
*Last updated: 2026-05-31 (v3.0 roadmap created)*
