---
schema_version: 1
open_count: 28
waived_count: 3
fixed_count: 29
total_count: 60
last_updated: 2026-11-14T06:08:17.879Z
---

# Broken Windows Ledger

> Cross-phase defect register. With `workflow.windows_enforce` enabled, `/gsd-ship` blocks while `open_count > 0`.
> Waive with `gsd-tools windows waive <id> "<reason>"` (reason required).
> Mark fixed with `gsd-tools windows fixed <id>`.

| id | phase | kind | file | line | description | status | reason | recorded_at | resolved_at |
|----|-------|------|------|------|-------------|--------|--------|-------------|-------------|
| 1 | 19 | unrun-verify | repos/siwe_login/tests/src/Unit |  | 19-03: literal 'ddev exec vendor/bin/phpunit' verify not run (DDEV half-started, mkcert missing); ran via repos/run-phpunit.sh instead | fixed |  | 2026-11-04T11:30:33.811Z | 2026-11-04T18:02:19.473Z |
| 2 | 19 | unrun-verify | repos/siwe_login/tests/src/Kernel |  | 19-04: literal 'ddev exec vendor/bin/phpunit' verifies (NonceStoreTest, MessagePolicyTest, full siwe_login suite) not run (DDEV half-started, mkcert missing); ran via repos/run-phpunit.sh instead | fixed |  | 2026-11-04T12:03:27.516Z | 2026-11-04T18:02:19.642Z |
| 3 | 19 | unrun-verify | .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-js-message-parity.mjs |  | 19-04: plan's 'ddev mutagen sync && ddev drush php:eval' parity check not run; 19-js-message-roundtrip.php in the DDEV image printed PARITY_OK instead | fixed |  | 2026-11-04T12:03:27.648Z | 2026-11-04T18:02:19.773Z |
| 4 | 19 | unrun-verify | repos/siwe_login/js/siwe-login.js |  | 19-04: human-check not run: MetaMask login through the SIWE button on the DDEV site (needs ddev router + browser wallet) | fixed |  | 2026-11-04T12:03:27.770Z | 2026-11-04T19:19:27.773Z |
| 5 | 19 | unrun-verify | repos/siwe_login/tests/src/Kernel |  | 19-05: literal 'ddev exec vendor/bin/phpunit' verifies (ContractWalletTest, full siwe_login suite) not run (DDEV half-started, mkcert missing); ran via repos/run-phpunit.sh instead (15 tests OK; suite 183 tests, 1 skip) | fixed |  | 2026-11-04T12:21:30.384Z | 2026-11-04T18:02:19.896Z |
| 6 | 19 | unrun-verify | html/sites/default/settings.php |  | 19-05: literal 'ddev exec php -l' and 'ddev exec "SERVICE_FQDN_OPENSOCIAL=... vendor/bin/drush php:eval ..."' checks not run (ddev exec refuses, drush unavailable); same php8.3 lint and a settings.php include in the DDEV webserver image printed 'cascadia.localnodes.xyz https://cascadia.localnodes.xyz' instead | fixed |  | 2026-11-04T12:21:30.486Z | 2026-11-04T18:02:20.020Z |
| 7 | 19 | unrun-verify | repos/siwe_login/tests/src/Functional |  | 19-06: literal 'ddev exec vendor/bin/phpunit' verifies (BareAddressLoginTest, EnsHandoffTest, RecoveryPathTest, EmailClashLinkTest, tests/src/Functional) not run (DDEV half-started, mkcert missing; web container serves nothing); ran via repos/run-phpunit-functional.sh against a throwaway php -S container 'siwe-web:8080' on the DDEV network instead | fixed |  | 2026-11-04T12:51:52.036Z | 2026-11-04T18:02:20.185Z |
| 8 | 19 | unrun-verify | repos/siwe_login/tests/src/Kernel/AccountLinkTest.php |  | 19-06: literal 'ddev exec vendor/bin/phpunit' verifies (AccountLinkTest, full repos/siwe_login/tests suite) not run (DDEV half-started, mkcert missing); ran via repos/run-phpunit.sh / run-phpunit-functional.sh instead | fixed |  | 2026-11-04T12:51:52.158Z | 2026-11-04T18:02:20.338Z |
| 9 | 19 | unrun-verify | repos/siwe_login/tests/src/Kernel/HandoffStoreTest.php |  | 19-13: literal 'ddev exec vendor/bin/phpunit' verifies (HandoffStoreTest, BindingWriterLockTest) not run (DDEV half-started, mkcert missing); ran via repos/run-phpunit.sh in the DDEV webserver image instead | fixed |  | 2026-11-04T13:22:25.220Z | 2026-11-04T18:02:20.497Z |
| 10 | 19 | unrun-verify | repos/siwe_login/tests/src/Functional/OnboardingStageTest.php |  | 19-13: literal 'ddev exec vendor/bin/phpunit' verifies (OnboardingStageTest, full repos/siwe_login/tests suite after Tasks 2 and 3) not run (DDEV half-started, mkcert missing; web container serves nothing); ran via repos/run-phpunit-functional.sh against the throwaway php -S container 'siwe-web:8080' instead | fixed |  | 2026-11-04T13:22:25.437Z | 2026-11-04T18:02:20.655Z |
| 11 | 22 | deviation | composer.lock |  | symfony/http-foundation v6.4.34->v6.4.50 bumped with 22-03 additions (approved by Tom, CVE-2026-48736 + CVE-2026-108082) | open |  | 2026-11-04T19:26:47.242Z |  |
| 12 | 22 | stub | html/modules/custom/localnodes_import/src/Controller/ImportLandingController.php | 59 | 22-07: landing '#status' => NULL; the S5 search status panel is rendered by 22-25 | open |  | 2026-11-04T20:00:01.413Z |  |
| 13 | 22 | stub | html/modules/custom/localnodes_import/src/Controller/ImportLandingController.php | 37 | 22-07: empty-state 'Import web pages' is plain text and the second choice card is absent until its route exists (22-24) | open |  | 2026-11-04T20:00:01.686Z |  |
| 14 | 22 | stub | html/modules/custom/localnodes_import/templates/localnodes-import-landing.html.twig |  | 22-07: no CSS library shipped; choice-card 20px/600 heading and side-by-side layout from 768px (UI-SPEC S1) not styled yet (libraries arrive with 22-14) | open |  | 2026-11-04T20:00:01.918Z |  |
| 15 | 22 | stub | html/modules/custom/localnodes_import/src/Service/TopicFactory.php |  | 22-07: Topic title is the uploaded file name without extension and body is empty; D-16 metadata titles arrive in 22-13 | fixed |  | 2026-11-04T20:02:13.028Z | 2026-11-05T02:47:04.453Z |
| 16 | 22 | skipped-test | tests/a11y/smoke.spec.ts | 13 | login axe check expected-fail (test.fail): 5 pre-existing serious/critical violations (3 DeepChat, 2 socialblue) | open |  | 2026-11-05T00:50:03.691Z |  |
| 17 | 19 | unrun-verify | .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-waap-fixture-check.php |  | 19-11: installed-package WaaP fixture check never written or run; pin was lock-only, dev site still runs the clone symlink | open |  | 2026-11-05T10:13:19.323Z |  |
| 18 | 19 | unrun-verify | repos/siwe_login/modules/siwe_login_waap/tests/src/Kernel/WaapSignatureFixtureTest.php |  | 19-11: WaapSignatureFixtureTest not re-run on the tagged source; waap-connector (9a53d51 base) lacks 460f5b8; verification path identical but plan pathspec differs | open |  | 2026-11-05T10:13:19.485Z |  |
| 19 | 19 | deviation | composer.json |  | 19-11: constraint stays ^1.0 (plan: ^1.0.0-beta5); lock not confined (web3p replace dropped, 5 orphans pruned, patch deleted in PR #37) | open |  | 2026-11-05T10:13:19.638Z |  |
| 20 | 21 | deviation | repos/safe_smart_accounts/tests/src/Kernel/SafeKernelTestBase.php |  | SafeConfiguration has no config schema; Kernel base excludes safe_configuration.safe_1..50 from strict checking (deferred to 21-05) | open |  | 2026-11-05T13:19:30.614Z |  |
| 21 | 21 | deviation | composer.lock |  | 21-03 Task 2 orphan assertion is stale: 122274f (19-11) pruned ai_provider_deepseek/ollama/openai + polyfill-php85 on purpose before this plan; adapted check (presence unchanged, 0 before and after) prints LOCK GRAFT OK | waived | Ruled by orchestrator 2026-11-05: the check was out of date (19-11 had already removed the four packages), not a defect; the corrected check passed. | 2026-11-05T13:26:04.281Z | 2026-11-05T14:53:13.932Z |
| 22 | 22 | deviation | html/modules/custom/social_ai_indexing/social_ai_indexing.routing.yml |  | 22-31: overview route made _format json so r4032login doesn't turn the anonymous 403 into a 307 login redirect | open |  | 2026-11-05T17:04:14.878Z |  |
| 23 | 22 | deviation | html/modules/custom/social_ai_indexing/src/Controller/AiOverviewController.php |  | 22-31: flood limits fall back to class constants when social_ai_indexing.settings is missing; flood identifiers passed explicitly | open |  | 2026-11-05T17:04:15.005Z |  |
| 24 | 22 | deviation | html/modules/custom/social_ai_indexing/tests/src/Kernel/EmbeddingCacheTest.php |  | 22-32 Rule 3: EmbeddingCacheTest installs ai_mock_provider_result for the echo provider's chat call | open |  | 2026-11-05T17:28:07.657Z |  |
| 25 | 22 | deviation | html/modules/custom/social_ai_indexing/src/EventSubscriber/EmbeddingCacheSubscriber.php |  | 22-32 Rule 2: query context opens at QUERY_PRE_EXECUTE priority -1000 and only for a query not already aborted (aborted queries never reach PROCESSING_RESULTS) | open |  | 2026-11-05T17:28:07.806Z |  |
| 26 | 22 | deviation | html/modules/custom/social_ai_indexing/src/EventSubscriber/EmbeddingCacheSubscriber.php |  | 22-32 Rule 2: cache id computed on the pre event and carried to the post event by request thread id (bounded at 64 pending) | open |  | 2026-11-05T17:28:07.953Z |  |
| 27 | 22 | deviation | html/modules/custom/social_ai_indexing/src/EventSubscriber/ChatbotGuardSubscriber.php |  | 22-32 Rule 3: chatbot guard reads _route from the event request and passes the client IP to flood explicitly (22-31 pattern) | open |  | 2026-11-05T17:28:08.075Z |  |
| 28 | 22 | skipped-test | html/modules/custom/social_ai_indexing/tests/src/Kernel/GuardrailAttachTest.php |  | 22-33 GuardrailAttachTest::testShippedInputLengthGuardrail skips on drupal/ai dev-1.3.x (no InputLengthLimit plugin); runs after Phase 20's drupal/ai 1.4.11/1.5.2 bump, todo 2026-11-05-rerun-22-33-guardrails-after-ai-bump | open |  | 2026-11-05T18:05:41.271Z |  |
| 29 | 22 | deviation | html/modules/custom/localnodes_platform/src/EventSubscriber/AiCeilingIndexingSubscriber.php |  | 22-33 Rule 2: AI index runs at the ceiling stop at INDEXING_ITEMS, before the VDB backend deletes old vectors (plan converted only at the embeddings call) | open |  | 2026-11-05T18:05:49.202Z |  |
| 30 | 22 | deviation | html/modules/custom/localnodes_platform/localnodes_platform.install |  | 22-33 Rule 2: install helper initialises the ai_usage_limits State to [] (ai_usage_limits_cron foreach has no NULL check) | open |  | 2026-11-05T18:05:49.348Z |  |
| 31 | 21 | stub | repos/group_treasury/src/Service/TreasuryViewBuilder.php |  | group_treasury_fund 'actions' is always NULL until 21-15 (Refresh balances) and 21-17 (Manage section) | fixed |  | 2026-11-06T11:36:14.025Z | 2026-11-06T16:13:42.782Z |
| 32 | 21 | stub | repos/safe_smart_accounts/src/Controller/SafeSignerAutocompleteController.php |  | 21-18: personal signer search returns nothing until group_treasury answers hook_safe_smart_accounts_signer_candidates for 'personal' (D-27, 21-22); pasting an account ID works meanwhile | fixed |  | 2026-11-06T17:21:12.635Z | 2026-11-06T21:23:34.602Z |
| 33 | 21 | stub | repos/safe_smart_accounts/src/Form/SafeTransactionFormTrait.php |  | 21-19: personal propose recipient by typed name resolves only among hook_safe_smart_accounts_signer_candidates('personal') answers, so it finds nobody until 21-22 (D-27); pasting an account ID works | fixed |  | 2026-11-06T18:16:37.035Z | 2026-11-06T22:17:23.385Z |
| 34 | 21 | unrun-verify | repos/safe_smart_accounts/src/Form/SafeTransactionForm.php |  | 21-19: dev-site GET of /user/2/safe-accounts/3/transactions/create and /user/13/safe-accounts/create not done: logging in as those users (drush uli) was refused by the permission classifier; the Kernel tests render both | open |  | 2026-11-06T18:16:37.285Z |  |
| 35 | 22 | deviation | tests/a11y/keyboard.spec.ts |  | KB-08: Import tab unreachable by keyboard from the group page (socialblue overflow arrow); test.fail() until orchestrator decides Q1 | open |  | 2026-11-07T11:11:19.261Z |  |
| 36 | 21 | deviation | tests/a11y/treasury.spec.ts |  | 21-28: T7 failed-save state reached by removing the in-flight marker; works around the bug where Save approval settings never posts with JS (safe-configuration-manager.js) | fixed |  | 2026-11-07T12:08:54.468Z | 2026-11-07T12:36:14.879Z |
| 37 | 22.2 | unmet-truth | html/modules/custom/localnodes_import/tests/src/Kernel/ImportKernelTestBase.php | 84 | localnodes_import Kernel suite: 152 of 282 tests error in setUp on Open Social 13.1 ('hubs_filter' is not a supported key on group role save after the container rebuild); test-only, pre-existing; see 22.2 deferred-items.md | fixed |  | 2026-11-07T20:36:57.207Z | 2026-11-11T08:31:42.748Z |
| 38 | 22.2 | unrun-verify | tests/a11y/treasury-keyboard.spec.ts |  | 22.2-05: the six Phase 21 treasury a11y specs (treasury-*.spec.ts) were left out of the Playwright run: seed-treasury.php needs ChainSnapshotStore, which the composer copy of safe_smart_accounts (dev-1.0.x f5593a6) lacks; same before 22.2. Needs a WEB3_ENABLED lane with a Phase 21 build. | open |  | 2026-11-08T00:44:42.502Z |  |
| 39 | 23 | stub | localnodes-onboarding/server/utils/mail-copy.ts |  | Sign-in mail unsubscribe URL is Resend's {{{RESEND_UNSUBSCRIBE_URL}}} placeholder, which Resend fills only for Broadcasts and Automations; List-Unsubscribe header and body line need a real URL before any invite mail goes to a real person (23-02, file is in the onboarding repo) | fixed |  | 2026-11-08T03:27:17.229Z | 2026-11-08T15:51:10.751Z |
| 40 | 23 | deviation | docker/entrypoint.sh |  | 23-04: the early sendmail error comes from core's update module (status_notify mail during site:install's cron run); the fix is the site:install argument install_configure_form.enable_update_status_emails=NULL, handed to 23-12 because 23-04 may not edit docker/entrypoint.sh | fixed |  | 2026-11-08T03:46:46.577Z | 2026-11-08T05:10:26.100Z |
| 41 | 23 | stub | localnodes-onboarding/app/pages/unsubscribe.vue |  | 23-19: GET /unsubscribe page (onboarding repo) not built; 23-UI-SPEC has no copy for it (h1, button, done, refused). The invite mail's footer Unsubscribe link opens a 404 until it exists; the RFC 8058 one-click POST works. | fixed |  | 2026-11-08T15:51:00.528Z | 2026-11-08T16:44:42.730Z |
| 42 | 22.1 | deviation | scripts/tokens/pairings.mjs |  | 22.1-05 Q2 Group B (updated 22.1-12: now 2 pairs; the muted-text pair passes at 7.87 now that the dark muted text is the approved band's, so its EXCLUDED entry was removed): 2 Nuxt dark pairs on --ui-bg-accented fail contrast (dimmed 4.07, error 3.78 vs 4.5) and are EXCLUDED in pairings.mjs because dark mode is not rendered (22.1-08: sign-up pages are light). MUST be fixed before any dark mode ships: lift dark bg-accented a step or lighten dark muted/error roles, then delete the 2 remaining EXCLUDED entries (the gate reports STALE once they pass) and set targets.nuxt.dark-mode-rendered true (the tripwire fails the gate if a dark page or this flag appears first). | open |  | 2026-11-08T22:16:57.083Z |  |
| 43 | 22.1 | deviation | scripts/tokens/prove_token_swap.sh |  | 22.1-09 Q5: the palette-swap proof ran against the Nuxt ref lane/phase-23 (LN_SWAP_NUXT_REF), not origin/main, because the sign-up site's main lacks Phase 23. Once P-2 merges the onboarding PR, re-run scripts/tokens/prove_token_swap.sh for palette-a, -b and -c with LN_SWAP_NUXT_REF unset (origin/main) and record the RESULT lines; close this entry when all three pass. | open |  | 2026-11-08T22:51:04.766Z |  |
| 44 | 22.1 | deviation | localnodes-onboarding/server/utils/mail-copy.ts |  | 22.1-09 swap proof finding: the Nuxt sign-up site's MAIL_COLORS (server/utils/mail-copy.ts, lane/phase-23) are hand-written hexes, so a palette swap to option A or C is NOT token-only there: tests/unit/mail-copy.test.ts fails after the swap (by design) until the hexes are edited. prove_token_swap.sh lists it as a named GAP and fails with STALE GAP the moment it closes. Fix: add a generator target that writes the mail colours into the Nuxt repo (mail clients cannot read CSS custom properties), then delete KNOWN_NUXT_GAPS from the proof. Owner: Phase 23 lane with 22.1. | fixed |  | 2026-11-08T22:51:04.877Z | 2026-11-14T06:08:17.879Z |
| 45 | 22.1 | deviation | html/modules/custom/localnodes_platform/css/ln-overrides.css |  | 22.1-10 fresh-install finding: socialblue's generated brand.css keeps the stock primary once, URL-encoded (%2329abe2) in the data-URI sort icon of .table th a::after, so sortable table headers show the stock light blue. The colour module does not rewrite hex inside data URIs and the 22.1-10 check (no #29abe2) cannot see it. Fix: one ln-overrides.css rule restyling .table th a::after with the primary token; extend the brand check to also search %2329abe2. Owner: 22.1. | fixed | Fixed in 8ffb6a9 (22.1-11): ln-overrides.css draws the sort icon as a mask over a primary-token background; browser check on a th.sortable header gives rgb(23, 108, 147). Correction: the stock-blue stroke never painted (socialbase's .table th.sortable a::after is more specific and drew a 40% black icon), so the visible icon was grey; the %2329abe2 string stays in brand.css unpainted | 2026-11-08T23:11:56.093Z | 2026-11-08T23:37:39.406Z |
| 46 | 22.1 | deviation | html/modules/custom/localnodes_platform/css/ln-overrides.css |  | 22.1-11 critique, needs Tom: the group page's 'Joined' button is a solid amber fill (socialblue btn accent), but BRAND.md section 5 says the highlight is never a button. The brand files do not say what colour a joined state takes; not changed. Owner: orchestrator to put to Tom. | fixed |  | 2026-11-08T23:49:36.058Z | 2026-11-11T11:03:53.730Z |
| 47 | 22.1 | deviation | .planning/brand/BRAND.md |  | 22.1-11 critique, needs Tom (copy): the anonymous home page hero still reads 'This community is powered by Open Social, the plug-and-play community solution for NGOs and semi-governmental organizations' (stock Open Social copy), against BRAND.md section 3. Not a Phase 22 screen; replacement copy is Tom's to decide. Owner: orchestrator, with 22.2 or 22-28. | fixed | Fixed in 29bd37fc (test b417f6a4): _localnodes_platform_configure_hero_copy() rewrites the social_core hero block_content from localnodes_platform_install(); heading is [site:name] resolved at render time, body per the orchestrator ruling; HeroCopyTest 9 tests; lane curl shows the new copy, no stock text | 2026-11-08T23:49:36.177Z | 2026-11-09T15:28:03.103Z |
| 48 | 22.1 | deviation | scripts/tokens/tests/build_tokens.test.mjs | 57 | 22.1-12: two fresh3 tests (build_tokens.test.mjs '--check passes on the repo' and 'check_token_parity.mjs defaults still run from any cwd') compare against the default sibling ../localnodes-onboarding, which is Phase 23's checkout. Until Phase 23 merges feat/22.1-critique-fixes (the regenerated ln-tokens.css), both fail there; against the worktree (--sibling) they pass. Close when the branch is merged and the two tests pass on the default sibling. | fixed |  | 2026-11-09T06:20:57.593Z | 2026-11-09T15:16:23.812Z |
| 49 | 22.1 | deviation | localnodes-onboarding/app/components/HeroSearchDemo.vue |  | 22.1-12: the demo's answer card and source chip use the ln-brand-900 and ln-brand-100 palette shades, not a token role, because pointing --ui-bg-elevated at semantic.band.answer-card puts the primary and error text roles under 4.5:1 (P9). The values are the band's, but they follow a palette swap only through the brand scale. A band-specific generated role would be the clean fix. | open |  | 2026-11-09T06:21:02.592Z |  |
| 50 | 22.1 | deviation | localnodes-onboarding/tests/unit/critique-fixes.test.ts |  | 22.1-14 swap proof finding: against lane/phase-23 at f989977 (22.1-12's branch merged), palette C prints NEW FAILURE and the proof FAILs: tests/unit/critique-fixes.test.ts 'the dark bands are the approved band blue, not zinc' pins the band hexes as literals (--ui-bg #082f49, --ui-text-muted #bae6fd, --ui-text-inverted #082f49), so it fails when a palette moves brand 950 or 200. Not caused by 22.1-14 (the pre-14 proof script fails the same way at that ref). Palette A and B pass; A, B and C pass at 4b8cc45. Fix: read the values from app/assets/css/ln-tokens.css in that test (Nuxt repo, Phase 23), or list it as a second KNOWN_NUXT_GAPS entry. Orchestrator decision. | fixed |  | 2026-11-09T06:36:42.515Z | 2026-11-09T15:16:23.692Z |
| 51 | 22.1 | deviation | scripts/tokens/tests |  | Flaky token test (seen 3 times on 2026-11-08/09, not yet pinned to one test): a full run of 'node --test scripts/tokens/tests/*.test.mjs' sometimes reports 1 failure and the next run passes. Inside prove_token_swap.sh the 'token test suite' check then fails, and the proof prints RESULT: FAIL for a palette that passes on rerun (palette B failed once against fix/22.1-critique-test-tokens, then PASS). One failure output showed an assertion expecting /RESULT: FAIL \\(\\d+ FAIL\\)/, so a test that spawns a child checker and reads its output is the likely source (timing or a shared temp path). Fix: find the test with a repeat loop (for i in 1..20), then remove the race. Until then CI can go red at random. Owner: 22.1. | fixed |  | 2026-11-09T06:50:22.163Z | 2026-11-09T11:52:09.444Z |
| 52 | 22.2 | unrun-verify | html/modules/custom/social_ai_indexing/scripts/verify_cited_answers.php |  | 22.2 backup-model gate (orchestrator answer (c), 2026-11-08): after 22.2-14, rebuild a fresh eval site the 22.2-15 way (one reinstall), run models/gemini-3.7-flash and models/gemini-3.5-flash-lite (pooled over >=3 runs if budget allows), score under Tom's 2026-11-08 citation bar (0 unsupported/leaks/misattribution, partly <=20%, hedged 'documents don't cover this' passes Door 4) against the 3.8-flash baseline, then reinstall the demo. First fix the runner: chat_calls must record the model id, and rerun_stats.py spend must price per model. | waived | Deferred to Phase 37 (orchestrator ruling 2026-11-09): Tom parked AI model choice; gemini-3.7-flash recorded there as the provisional Gemini backup, 3.5-flash-lite ruled out (todo 2026-11-08-model-choice-later.md); no official labels for the backup files. | 2026-11-09T07:18:16.740Z | 2026-11-09T20:11:37.606Z |
| 53 | 22.2 | unrun-verify | html/modules/custom/social_ai_indexing/src/Service/AiOverviewService.php |  | 22.2-09 D-12 citation rerun (D-24 guard): the overview's sources moved from the user turn to the system prompt, so the live citation gate on the final code has not run for the overview path. Orchestrator answer (c): the end-of-phase eval build after 22.2-14 reruns the gemini-3.8-flash baseline on the final code and covers this. Only unit/kernel tests and two unscored demo-site overviews ran in 22.2-09. | waived | Closed by orchestrator ruling 2026-11-09 (22.2-ORCH-INBOX.md): D-12 guard PASS for gemini-3.8-flash on final code on official two-model labels (4b75b5d2); R3-S22 recorded as a known guard gap, ticket todo 2026-11-09-support-check-hardening.md | 2026-11-09T07:18:16.905Z | 2026-11-09T20:11:37.726Z |
| 54 | 22.2 | deviation | html/modules/custom/localnodes_platform/config/install/search_api.index.social_posts.yml |  | 22.2-10: the AI indexes ship on ai_search_tracker (fresh installs only). This lane's live site and the demo sites still run the default tracker, where an edit leaves chunk progress at complete and the edited item is marked indexed with stale vectors. Fixed by the D-14 demo reinstall; no update hook by design. | open |  | 2026-11-09T07:18:17.090Z |  |
| 55 | 22.2 | todo | html/modules/custom/social_ai_indexing/src/Service/AiOverviewService.php |  | 22.2-08: the overview's support-check chat call is not added to TokenTally, so answer_summary tokens and ai_health_report's monthly cost estimate leave it out (about 840 in and 350 out per checked overview). ai_usage_limits counts it. See deferred-items.md | open |  | 2026-11-09T07:18:17.268Z |  |
| 56 | 22.1 | deviation | localnodes-onboarding/server/api/early-access.post.ts |  | 22.1 security audit (Q11b-1): POST /api/early-access, added by 22.1-04, is an anonymous endpoint that sends mail through Resend, and its per-IP rate limit fails OPEN when Redis is down, so mail goes out unbounded. The orchestrator ruled that it must fail closed (refuse with the generic error) and handed the fix to Phase 23 on 2026-11-09 (23-ORCH-INBOX: 'orchestrator hand-off from 22.1's security audit: /api/early-access fails open'). Owner: Phase 23. This entry only points there. | open |  | 2026-11-09T11:52:09.573Z |  |
| 57 | 22.2 | unmet-truth | .planning/workstreams/v4/phases/22.2-open-social-13-1-upgrade/22.2-NOTES.md |  | 22.2-11: whether one Gemini batchEmbedContents call counts as 1 request or N texts against the free tier's per-minute cap is not measured (the lane key is paid tier, no free-tier key slot). 22.2-12 counts texts (cautious). Measure with two 60-text batches inside a minute on a free-tier key if one becomes available. | open |  | 2026-11-09T15:17:12.117Z |  |
| 58 | 22.1 | deviation | html/modules/custom/localnodes_platform/modules/localnodes_web3/css/treasury.css |  | WR-06b: treasury.css's 15 var(--ln-color-*) declarations are not in the contrast gate's partner map (scripts/tokens/lib/stylesheet_pairs.mjs); owner 22.1-15, once the web3 setup exists in the lane (orchestrator Q14). | fixed |  | 2026-11-09T20:08:36.332Z | 2026-11-11T09:28:22.676Z |
| 59 | 22.2 | unmet-truth | tests/a11y/keyboard.spec.ts |  | 22.2-14: keyboard.spec.ts S8-loading and S8-loaded (member) fail on /search/all on fresh demo installs: Open Social socialbase profile--profile--teaser.html.twig puts a focusable 'Profile: <member>' link inside aria-hidden. Orchestrator ruling S8 (a), 2026-11-09: not blocking 22.2; exposed upstream template bug. Fix: quick task for Phase 22.1, todo 2026-11-09-s8-socialbase-teaser-aria-hidden-focusable.md; upstream draft patches/issues/socialbase-profile-teaser-aria-hidden-focusable.md (D-09). | fixed |  | 2026-11-09T20:11:37.844Z | 2026-11-11T08:26:46.449Z |
| 60 | 22.1 | deviation | html/modules/custom/localnodes_platform/templates/profile/profile--profile--teaser--localnodes.html.twig |  | Open Social socialbase profile teaser left two profile links focusable inside aria-hidden (keyboard.spec.ts S8 on /search/all, found by 22.2); localnodes_platform renders the member teaser from its own copy with tabindex=-1 on both via suggestion profile__profile__teaser__localnodes; upstream draft patches/issues/socialbase-profile-teaser-aria-hidden-focusable.md | fixed |  | 2026-11-11T08:10:25.373Z | 2026-11-11T08:10:38.574Z |

````json
[
  {
    "id": 1,
    "kind": "unrun-verify",
    "phase": "19",
    "file": "repos/siwe_login/tests/src/Unit",
    "line": null,
    "description": "19-03: literal 'ddev exec vendor/bin/phpunit' verify not run (DDEV half-started, mkcert missing); ran via repos/run-phpunit.sh instead",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-04T11:30:33.811Z",
    "resolved_at": "2026-11-04T18:02:19.473Z",
    "milestone": "v4.0"
  },
  {
    "id": 2,
    "kind": "unrun-verify",
    "phase": "19",
    "file": "repos/siwe_login/tests/src/Kernel",
    "line": null,
    "description": "19-04: literal 'ddev exec vendor/bin/phpunit' verifies (NonceStoreTest, MessagePolicyTest, full siwe_login suite) not run (DDEV half-started, mkcert missing); ran via repos/run-phpunit.sh instead",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-04T12:03:27.516Z",
    "resolved_at": "2026-11-04T18:02:19.642Z",
    "milestone": "v4.0"
  },
  {
    "id": 3,
    "kind": "unrun-verify",
    "phase": "19",
    "file": ".planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-js-message-parity.mjs",
    "line": null,
    "description": "19-04: plan's 'ddev mutagen sync && ddev drush php:eval' parity check not run; 19-js-message-roundtrip.php in the DDEV image printed PARITY_OK instead",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-04T12:03:27.648Z",
    "resolved_at": "2026-11-04T18:02:19.773Z",
    "milestone": "v4.0"
  },
  {
    "id": 4,
    "kind": "unrun-verify",
    "phase": "19",
    "file": "repos/siwe_login/js/siwe-login.js",
    "line": null,
    "description": "19-04: human-check not run: MetaMask login through the SIWE button on the DDEV site (needs ddev router + browser wallet)",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-04T12:03:27.770Z",
    "resolved_at": "2026-11-04T19:19:27.773Z",
    "milestone": "v4.0"
  },
  {
    "id": 5,
    "kind": "unrun-verify",
    "phase": "19",
    "file": "repos/siwe_login/tests/src/Kernel",
    "line": null,
    "description": "19-05: literal 'ddev exec vendor/bin/phpunit' verifies (ContractWalletTest, full siwe_login suite) not run (DDEV half-started, mkcert missing); ran via repos/run-phpunit.sh instead (15 tests OK; suite 183 tests, 1 skip)",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-04T12:21:30.384Z",
    "resolved_at": "2026-11-04T18:02:19.896Z",
    "milestone": "v4.0"
  },
  {
    "id": 6,
    "kind": "unrun-verify",
    "phase": "19",
    "file": "html/sites/default/settings.php",
    "line": null,
    "description": "19-05: literal 'ddev exec php -l' and 'ddev exec \"SERVICE_FQDN_OPENSOCIAL=... vendor/bin/drush php:eval ...\"' checks not run (ddev exec refuses, drush unavailable); same php8.3 lint and a settings.php include in the DDEV webserver image printed 'cascadia.localnodes.xyz https://cascadia.localnodes.xyz' instead",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-04T12:21:30.486Z",
    "resolved_at": "2026-11-04T18:02:20.020Z",
    "milestone": "v4.0"
  },
  {
    "id": 7,
    "kind": "unrun-verify",
    "phase": "19",
    "file": "repos/siwe_login/tests/src/Functional",
    "line": null,
    "description": "19-06: literal 'ddev exec vendor/bin/phpunit' verifies (BareAddressLoginTest, EnsHandoffTest, RecoveryPathTest, EmailClashLinkTest, tests/src/Functional) not run (DDEV half-started, mkcert missing; web container serves nothing); ran via repos/run-phpunit-functional.sh against a throwaway php -S container 'siwe-web:8080' on the DDEV network instead",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-04T12:51:52.036Z",
    "resolved_at": "2026-11-04T18:02:20.185Z",
    "milestone": "v4.0"
  },
  {
    "id": 8,
    "kind": "unrun-verify",
    "phase": "19",
    "file": "repos/siwe_login/tests/src/Kernel/AccountLinkTest.php",
    "line": null,
    "description": "19-06: literal 'ddev exec vendor/bin/phpunit' verifies (AccountLinkTest, full repos/siwe_login/tests suite) not run (DDEV half-started, mkcert missing); ran via repos/run-phpunit.sh / run-phpunit-functional.sh instead",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-04T12:51:52.158Z",
    "resolved_at": "2026-11-04T18:02:20.338Z",
    "milestone": "v4.0"
  },
  {
    "id": 9,
    "kind": "unrun-verify",
    "phase": "19",
    "file": "repos/siwe_login/tests/src/Kernel/HandoffStoreTest.php",
    "line": null,
    "description": "19-13: literal 'ddev exec vendor/bin/phpunit' verifies (HandoffStoreTest, BindingWriterLockTest) not run (DDEV half-started, mkcert missing); ran via repos/run-phpunit.sh in the DDEV webserver image instead",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-04T13:22:25.220Z",
    "resolved_at": "2026-11-04T18:02:20.497Z",
    "milestone": "v4.0"
  },
  {
    "id": 10,
    "kind": "unrun-verify",
    "phase": "19",
    "file": "repos/siwe_login/tests/src/Functional/OnboardingStageTest.php",
    "line": null,
    "description": "19-13: literal 'ddev exec vendor/bin/phpunit' verifies (OnboardingStageTest, full repos/siwe_login/tests suite after Tasks 2 and 3) not run (DDEV half-started, mkcert missing; web container serves nothing); ran via repos/run-phpunit-functional.sh against the throwaway php -S container 'siwe-web:8080' instead",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-04T13:22:25.437Z",
    "resolved_at": "2026-11-04T18:02:20.655Z",
    "milestone": "v4.0"
  },
  {
    "id": 11,
    "kind": "deviation",
    "phase": "22",
    "file": "composer.lock",
    "line": null,
    "description": "symfony/http-foundation v6.4.34->v6.4.50 bumped with 22-03 additions (approved by Tom, CVE-2026-48736 + CVE-2026-108082)",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-04T19:26:47.242Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 12,
    "kind": "stub",
    "phase": "22",
    "file": "html/modules/custom/localnodes_import/src/Controller/ImportLandingController.php",
    "line": 59,
    "description": "22-07: landing '#status' => NULL; the S5 search status panel is rendered by 22-25",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-04T20:00:01.413Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 13,
    "kind": "stub",
    "phase": "22",
    "file": "html/modules/custom/localnodes_import/src/Controller/ImportLandingController.php",
    "line": 37,
    "description": "22-07: empty-state 'Import web pages' is plain text and the second choice card is absent until its route exists (22-24)",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-04T20:00:01.686Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 14,
    "kind": "stub",
    "phase": "22",
    "file": "html/modules/custom/localnodes_import/templates/localnodes-import-landing.html.twig",
    "line": null,
    "description": "22-07: no CSS library shipped; choice-card 20px/600 heading and side-by-side layout from 768px (UI-SPEC S1) not styled yet (libraries arrive with 22-14)",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-04T20:00:01.918Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 15,
    "kind": "stub",
    "phase": "22",
    "file": "html/modules/custom/localnodes_import/src/Service/TopicFactory.php",
    "line": null,
    "description": "22-07: Topic title is the uploaded file name without extension and body is empty; D-16 metadata titles arrive in 22-13",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-04T20:02:13.028Z",
    "resolved_at": "2026-11-05T02:47:04.453Z",
    "milestone": "v4.0"
  },
  {
    "id": 16,
    "kind": "skipped-test",
    "phase": "22",
    "file": "tests/a11y/smoke.spec.ts",
    "line": 13,
    "description": "login axe check expected-fail (test.fail): 5 pre-existing serious/critical violations (3 DeepChat, 2 socialblue)",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-05T00:50:03.691Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 17,
    "kind": "unrun-verify",
    "phase": "19",
    "file": ".planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-waap-fixture-check.php",
    "line": null,
    "description": "19-11: installed-package WaaP fixture check never written or run; pin was lock-only, dev site still runs the clone symlink",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-05T10:13:19.323Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 18,
    "kind": "unrun-verify",
    "phase": "19",
    "file": "repos/siwe_login/modules/siwe_login_waap/tests/src/Kernel/WaapSignatureFixtureTest.php",
    "line": null,
    "description": "19-11: WaapSignatureFixtureTest not re-run on the tagged source; waap-connector (9a53d51 base) lacks 460f5b8; verification path identical but plan pathspec differs",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-05T10:13:19.485Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 19,
    "kind": "deviation",
    "phase": "19",
    "file": "composer.json",
    "line": null,
    "description": "19-11: constraint stays ^1.0 (plan: ^1.0.0-beta5); lock not confined (web3p replace dropped, 5 orphans pruned, patch deleted in PR #37)",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-05T10:13:19.638Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 20,
    "kind": "deviation",
    "phase": "21",
    "file": "repos/safe_smart_accounts/tests/src/Kernel/SafeKernelTestBase.php",
    "line": null,
    "description": "SafeConfiguration has no config schema; Kernel base excludes safe_configuration.safe_1..50 from strict checking (deferred to 21-05)",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-05T13:19:30.614Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 21,
    "kind": "deviation",
    "phase": "21",
    "file": "composer.lock",
    "line": null,
    "description": "21-03 Task 2 orphan assertion is stale: 122274f (19-11) pruned ai_provider_deepseek/ollama/openai + polyfill-php85 on purpose before this plan; adapted check (presence unchanged, 0 before and after) prints LOCK GRAFT OK",
    "status": "waived",
    "reason": "Ruled by orchestrator 2026-11-05: the check was out of date (19-11 had already removed the four packages), not a defect; the corrected check passed.",
    "recorded_at": "2026-11-05T13:26:04.281Z",
    "resolved_at": "2026-11-05T14:53:13.932Z",
    "milestone": "v4.0"
  },
  {
    "id": 22,
    "kind": "deviation",
    "phase": "22",
    "file": "html/modules/custom/social_ai_indexing/social_ai_indexing.routing.yml",
    "line": null,
    "description": "22-31: overview route made _format json so r4032login doesn't turn the anonymous 403 into a 307 login redirect",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-05T17:04:14.878Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 23,
    "kind": "deviation",
    "phase": "22",
    "file": "html/modules/custom/social_ai_indexing/src/Controller/AiOverviewController.php",
    "line": null,
    "description": "22-31: flood limits fall back to class constants when social_ai_indexing.settings is missing; flood identifiers passed explicitly",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-05T17:04:15.005Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 24,
    "kind": "deviation",
    "phase": "22",
    "file": "html/modules/custom/social_ai_indexing/tests/src/Kernel/EmbeddingCacheTest.php",
    "line": null,
    "description": "22-32 Rule 3: EmbeddingCacheTest installs ai_mock_provider_result for the echo provider's chat call",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-05T17:28:07.657Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 25,
    "kind": "deviation",
    "phase": "22",
    "file": "html/modules/custom/social_ai_indexing/src/EventSubscriber/EmbeddingCacheSubscriber.php",
    "line": null,
    "description": "22-32 Rule 2: query context opens at QUERY_PRE_EXECUTE priority -1000 and only for a query not already aborted (aborted queries never reach PROCESSING_RESULTS)",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-05T17:28:07.806Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 26,
    "kind": "deviation",
    "phase": "22",
    "file": "html/modules/custom/social_ai_indexing/src/EventSubscriber/EmbeddingCacheSubscriber.php",
    "line": null,
    "description": "22-32 Rule 2: cache id computed on the pre event and carried to the post event by request thread id (bounded at 64 pending)",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-05T17:28:07.953Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 27,
    "kind": "deviation",
    "phase": "22",
    "file": "html/modules/custom/social_ai_indexing/src/EventSubscriber/ChatbotGuardSubscriber.php",
    "line": null,
    "description": "22-32 Rule 3: chatbot guard reads _route from the event request and passes the client IP to flood explicitly (22-31 pattern)",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-05T17:28:08.075Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 28,
    "kind": "skipped-test",
    "phase": "22",
    "file": "html/modules/custom/social_ai_indexing/tests/src/Kernel/GuardrailAttachTest.php",
    "line": null,
    "description": "22-33 GuardrailAttachTest::testShippedInputLengthGuardrail skips on drupal/ai dev-1.3.x (no InputLengthLimit plugin); runs after Phase 20's drupal/ai 1.4.11/1.5.2 bump, todo 2026-11-05-rerun-22-33-guardrails-after-ai-bump",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-05T18:05:41.271Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 29,
    "kind": "deviation",
    "phase": "22",
    "file": "html/modules/custom/localnodes_platform/src/EventSubscriber/AiCeilingIndexingSubscriber.php",
    "line": null,
    "description": "22-33 Rule 2: AI index runs at the ceiling stop at INDEXING_ITEMS, before the VDB backend deletes old vectors (plan converted only at the embeddings call)",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-05T18:05:49.202Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 30,
    "kind": "deviation",
    "phase": "22",
    "file": "html/modules/custom/localnodes_platform/localnodes_platform.install",
    "line": null,
    "description": "22-33 Rule 2: install helper initialises the ai_usage_limits State to [] (ai_usage_limits_cron foreach has no NULL check)",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-05T18:05:49.348Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 31,
    "kind": "stub",
    "phase": "21",
    "file": "repos/group_treasury/src/Service/TreasuryViewBuilder.php",
    "line": null,
    "description": "group_treasury_fund 'actions' is always NULL until 21-15 (Refresh balances) and 21-17 (Manage section)",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-06T11:36:14.025Z",
    "resolved_at": "2026-11-06T16:13:42.782Z",
    "milestone": "v4.0"
  },
  {
    "id": 32,
    "kind": "stub",
    "phase": "21",
    "file": "repos/safe_smart_accounts/src/Controller/SafeSignerAutocompleteController.php",
    "line": null,
    "description": "21-18: personal signer search returns nothing until group_treasury answers hook_safe_smart_accounts_signer_candidates for 'personal' (D-27, 21-22); pasting an account ID works meanwhile",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-06T17:21:12.635Z",
    "resolved_at": "2026-11-06T21:23:34.602Z",
    "milestone": "v4.0"
  },
  {
    "id": 33,
    "kind": "stub",
    "phase": "21",
    "file": "repos/safe_smart_accounts/src/Form/SafeTransactionFormTrait.php",
    "line": null,
    "description": "21-19: personal propose recipient by typed name resolves only among hook_safe_smart_accounts_signer_candidates('personal') answers, so it finds nobody until 21-22 (D-27); pasting an account ID works",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-06T18:16:37.035Z",
    "resolved_at": "2026-11-06T22:17:23.385Z",
    "milestone": "v4.0"
  },
  {
    "id": 34,
    "kind": "unrun-verify",
    "phase": "21",
    "file": "repos/safe_smart_accounts/src/Form/SafeTransactionForm.php",
    "line": null,
    "description": "21-19: dev-site GET of /user/2/safe-accounts/3/transactions/create and /user/13/safe-accounts/create not done: logging in as those users (drush uli) was refused by the permission classifier; the Kernel tests render both",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-06T18:16:37.285Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 35,
    "kind": "deviation",
    "phase": "22",
    "file": "tests/a11y/keyboard.spec.ts",
    "line": null,
    "description": "KB-08: Import tab unreachable by keyboard from the group page (socialblue overflow arrow); test.fail() until orchestrator decides Q1",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-07T11:11:19.261Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 36,
    "kind": "deviation",
    "phase": "21",
    "file": "tests/a11y/treasury.spec.ts",
    "line": null,
    "description": "21-28: T7 failed-save state reached by removing the in-flight marker; works around the bug where Save approval settings never posts with JS (safe-configuration-manager.js)",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-07T12:08:54.468Z",
    "resolved_at": "2026-11-07T12:36:14.879Z",
    "milestone": "v4.0"
  },
  {
    "id": 37,
    "kind": "unmet-truth",
    "phase": "22.2",
    "file": "html/modules/custom/localnodes_import/tests/src/Kernel/ImportKernelTestBase.php",
    "line": 84,
    "description": "localnodes_import Kernel suite: 152 of 282 tests error in setUp on Open Social 13.1 ('hubs_filter' is not a supported key on group role save after the container rebuild); test-only, pre-existing; see 22.2 deferred-items.md",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-07T20:36:57.207Z",
    "resolved_at": "2026-11-11T08:31:42.748Z",
    "milestone": "v4.0"
  },
  {
    "id": 38,
    "kind": "unrun-verify",
    "phase": "22.2",
    "file": "tests/a11y/treasury-keyboard.spec.ts",
    "line": null,
    "description": "22.2-05: the six Phase 21 treasury a11y specs (treasury-*.spec.ts) were left out of the Playwright run: seed-treasury.php needs ChainSnapshotStore, which the composer copy of safe_smart_accounts (dev-1.0.x f5593a6) lacks; same before 22.2. Needs a WEB3_ENABLED lane with a Phase 21 build.",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-08T00:44:42.502Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 39,
    "kind": "stub",
    "phase": "23",
    "file": "localnodes-onboarding/server/utils/mail-copy.ts",
    "line": null,
    "description": "Sign-in mail unsubscribe URL is Resend's {{{RESEND_UNSUBSCRIBE_URL}}} placeholder, which Resend fills only for Broadcasts and Automations; List-Unsubscribe header and body line need a real URL before any invite mail goes to a real person (23-02, file is in the onboarding repo)",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-08T03:27:17.229Z",
    "resolved_at": "2026-11-08T15:51:10.751Z",
    "milestone": "v4.0"
  },
  {
    "id": 40,
    "kind": "deviation",
    "phase": "23",
    "file": "docker/entrypoint.sh",
    "line": null,
    "description": "23-04: the early sendmail error comes from core's update module (status_notify mail during site:install's cron run); the fix is the site:install argument install_configure_form.enable_update_status_emails=NULL, handed to 23-12 because 23-04 may not edit docker/entrypoint.sh",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-08T03:46:46.577Z",
    "resolved_at": "2026-11-08T05:10:26.100Z",
    "milestone": "v4.0"
  },
  {
    "id": 41,
    "kind": "stub",
    "phase": "23",
    "file": "localnodes-onboarding/app/pages/unsubscribe.vue",
    "line": null,
    "description": "23-19: GET /unsubscribe page (onboarding repo) not built; 23-UI-SPEC has no copy for it (h1, button, done, refused). The invite mail's footer Unsubscribe link opens a 404 until it exists; the RFC 8058 one-click POST works.",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-08T15:51:00.528Z",
    "resolved_at": "2026-11-08T16:44:42.730Z",
    "milestone": "v4.0"
  },
  {
    "id": 42,
    "kind": "deviation",
    "phase": "22.1",
    "file": "scripts/tokens/pairings.mjs",
    "line": null,
    "description": "22.1-05 Q2 Group B (updated 22.1-12: now 2 pairs; the muted-text pair passes at 7.87 now that the dark muted text is the approved band's, so its EXCLUDED entry was removed): 2 Nuxt dark pairs on --ui-bg-accented fail contrast (dimmed 4.07, error 3.78 vs 4.5) and are EXCLUDED in pairings.mjs because dark mode is not rendered (22.1-08: sign-up pages are light). MUST be fixed before any dark mode ships: lift dark bg-accented a step or lighten dark muted/error roles, then delete the 2 remaining EXCLUDED entries (the gate reports STALE once they pass) and set targets.nuxt.dark-mode-rendered true (the tripwire fails the gate if a dark page or this flag appears first).",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-08T22:16:57.083Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 43,
    "kind": "deviation",
    "phase": "22.1",
    "file": "scripts/tokens/prove_token_swap.sh",
    "line": null,
    "description": "22.1-09 Q5: the palette-swap proof ran against the Nuxt ref lane/phase-23 (LN_SWAP_NUXT_REF), not origin/main, because the sign-up site's main lacks Phase 23. Once P-2 merges the onboarding PR, re-run scripts/tokens/prove_token_swap.sh for palette-a, -b and -c with LN_SWAP_NUXT_REF unset (origin/main) and record the RESULT lines; close this entry when all three pass.",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-08T22:51:04.766Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 44,
    "kind": "deviation",
    "phase": "22.1",
    "file": "localnodes-onboarding/server/utils/mail-copy.ts",
    "line": null,
    "description": "22.1-09 swap proof finding: the Nuxt sign-up site's MAIL_COLORS (server/utils/mail-copy.ts, lane/phase-23) are hand-written hexes, so a palette swap to option A or C is NOT token-only there: tests/unit/mail-copy.test.ts fails after the swap (by design) until the hexes are edited. prove_token_swap.sh lists it as a named GAP and fails with STALE GAP the moment it closes. Fix: add a generator target that writes the mail colours into the Nuxt repo (mail clients cannot read CSS custom properties), then delete KNOWN_NUXT_GAPS from the proof. Owner: Phase 23 lane with 22.1.",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-08T22:51:04.877Z",
    "resolved_at": "2026-11-14T06:08:17.879Z",
    "milestone": "v4.0"
  },
  {
    "id": 45,
    "kind": "deviation",
    "phase": "22.1",
    "file": "html/modules/custom/localnodes_platform/css/ln-overrides.css",
    "line": null,
    "description": "22.1-10 fresh-install finding: socialblue's generated brand.css keeps the stock primary once, URL-encoded (%2329abe2) in the data-URI sort icon of .table th a::after, so sortable table headers show the stock light blue. The colour module does not rewrite hex inside data URIs and the 22.1-10 check (no #29abe2) cannot see it. Fix: one ln-overrides.css rule restyling .table th a::after with the primary token; extend the brand check to also search %2329abe2. Owner: 22.1.",
    "status": "fixed",
    "reason": "Fixed in 8ffb6a9 (22.1-11): ln-overrides.css draws the sort icon as a mask over a primary-token background; browser check on a th.sortable header gives rgb(23, 108, 147). Correction: the stock-blue stroke never painted (socialbase's .table th.sortable a::after is more specific and drew a 40% black icon), so the visible icon was grey; the %2329abe2 string stays in brand.css unpainted",
    "recorded_at": "2026-11-08T23:11:56.093Z",
    "resolved_at": "2026-11-08T23:37:39.406Z",
    "milestone": "v4.0"
  },
  {
    "id": 46,
    "kind": "deviation",
    "phase": "22.1",
    "file": "html/modules/custom/localnodes_platform/css/ln-overrides.css",
    "line": null,
    "description": "22.1-11 critique, needs Tom: the group page's 'Joined' button is a solid amber fill (socialblue btn accent), but BRAND.md section 5 says the highlight is never a button. The brand files do not say what colour a joined state takes; not changed. Owner: orchestrator to put to Tom.",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-08T23:49:36.058Z",
    "resolved_at": "2026-11-11T11:03:53.730Z",
    "milestone": "v4.0"
  },
  {
    "id": 47,
    "kind": "deviation",
    "phase": "22.1",
    "file": ".planning/brand/BRAND.md",
    "line": null,
    "description": "22.1-11 critique, needs Tom (copy): the anonymous home page hero still reads 'This community is powered by Open Social, the plug-and-play community solution for NGOs and semi-governmental organizations' (stock Open Social copy), against BRAND.md section 3. Not a Phase 22 screen; replacement copy is Tom's to decide. Owner: orchestrator, with 22.2 or 22-28.",
    "status": "fixed",
    "reason": "Fixed in 29bd37fc (test b417f6a4): _localnodes_platform_configure_hero_copy() rewrites the social_core hero block_content from localnodes_platform_install(); heading is [site:name] resolved at render time, body per the orchestrator ruling; HeroCopyTest 9 tests; lane curl shows the new copy, no stock text",
    "recorded_at": "2026-11-08T23:49:36.177Z",
    "resolved_at": "2026-11-09T15:28:03.103Z",
    "milestone": "v4.0"
  },
  {
    "id": 48,
    "kind": "deviation",
    "phase": "22.1",
    "file": "scripts/tokens/tests/build_tokens.test.mjs",
    "line": 57,
    "description": "22.1-12: two fresh3 tests (build_tokens.test.mjs '--check passes on the repo' and 'check_token_parity.mjs defaults still run from any cwd') compare against the default sibling ../localnodes-onboarding, which is Phase 23's checkout. Until Phase 23 merges feat/22.1-critique-fixes (the regenerated ln-tokens.css), both fail there; against the worktree (--sibling) they pass. Close when the branch is merged and the two tests pass on the default sibling.",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-09T06:20:57.593Z",
    "resolved_at": "2026-11-09T15:16:23.812Z",
    "milestone": "v4.0"
  },
  {
    "id": 49,
    "kind": "deviation",
    "phase": "22.1",
    "file": "localnodes-onboarding/app/components/HeroSearchDemo.vue",
    "line": null,
    "description": "22.1-12: the demo's answer card and source chip use the ln-brand-900 and ln-brand-100 palette shades, not a token role, because pointing --ui-bg-elevated at semantic.band.answer-card puts the primary and error text roles under 4.5:1 (P9). The values are the band's, but they follow a palette swap only through the brand scale. A band-specific generated role would be the clean fix.",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-09T06:21:02.592Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 50,
    "kind": "deviation",
    "phase": "22.1",
    "file": "localnodes-onboarding/tests/unit/critique-fixes.test.ts",
    "line": null,
    "description": "22.1-14 swap proof finding: against lane/phase-23 at f989977 (22.1-12's branch merged), palette C prints NEW FAILURE and the proof FAILs: tests/unit/critique-fixes.test.ts 'the dark bands are the approved band blue, not zinc' pins the band hexes as literals (--ui-bg #082f49, --ui-text-muted #bae6fd, --ui-text-inverted #082f49), so it fails when a palette moves brand 950 or 200. Not caused by 22.1-14 (the pre-14 proof script fails the same way at that ref). Palette A and B pass; A, B and C pass at 4b8cc45. Fix: read the values from app/assets/css/ln-tokens.css in that test (Nuxt repo, Phase 23), or list it as a second KNOWN_NUXT_GAPS entry. Orchestrator decision.",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-09T06:36:42.515Z",
    "resolved_at": "2026-11-09T15:16:23.692Z",
    "milestone": "v4.0"
  },
  {
    "id": 51,
    "kind": "deviation",
    "phase": "22.1",
    "file": "scripts/tokens/tests",
    "line": null,
    "description": "Flaky token test (seen 3 times on 2026-11-08/09, not yet pinned to one test): a full run of 'node --test scripts/tokens/tests/*.test.mjs' sometimes reports 1 failure and the next run passes. Inside prove_token_swap.sh the 'token test suite' check then fails, and the proof prints RESULT: FAIL for a palette that passes on rerun (palette B failed once against fix/22.1-critique-test-tokens, then PASS). One failure output showed an assertion expecting /RESULT: FAIL \\(\\d+ FAIL\\)/, so a test that spawns a child checker and reads its output is the likely source (timing or a shared temp path). Fix: find the test with a repeat loop (for i in 1..20), then remove the race. Until then CI can go red at random. Owner: 22.1.",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-09T06:50:22.163Z",
    "resolved_at": "2026-11-09T11:52:09.444Z",
    "milestone": "v4.0"
  },
  {
    "id": 52,
    "kind": "unrun-verify",
    "phase": "22.2",
    "file": "html/modules/custom/social_ai_indexing/scripts/verify_cited_answers.php",
    "line": null,
    "description": "22.2 backup-model gate (orchestrator answer (c), 2026-11-08): after 22.2-14, rebuild a fresh eval site the 22.2-15 way (one reinstall), run models/gemini-3.7-flash and models/gemini-3.5-flash-lite (pooled over >=3 runs if budget allows), score under Tom's 2026-11-08 citation bar (0 unsupported/leaks/misattribution, partly <=20%, hedged 'documents don't cover this' passes Door 4) against the 3.8-flash baseline, then reinstall the demo. First fix the runner: chat_calls must record the model id, and rerun_stats.py spend must price per model.",
    "status": "waived",
    "reason": "Deferred to Phase 37 (orchestrator ruling 2026-11-09): Tom parked AI model choice; gemini-3.7-flash recorded there as the provisional Gemini backup, 3.5-flash-lite ruled out (todo 2026-11-08-model-choice-later.md); no official labels for the backup files.",
    "recorded_at": "2026-11-09T07:18:16.740Z",
    "resolved_at": "2026-11-09T20:11:37.606Z",
    "milestone": "v4.0"
  },
  {
    "id": 53,
    "kind": "unrun-verify",
    "phase": "22.2",
    "file": "html/modules/custom/social_ai_indexing/src/Service/AiOverviewService.php",
    "line": null,
    "description": "22.2-09 D-12 citation rerun (D-24 guard): the overview's sources moved from the user turn to the system prompt, so the live citation gate on the final code has not run for the overview path. Orchestrator answer (c): the end-of-phase eval build after 22.2-14 reruns the gemini-3.8-flash baseline on the final code and covers this. Only unit/kernel tests and two unscored demo-site overviews ran in 22.2-09.",
    "status": "waived",
    "reason": "Closed by orchestrator ruling 2026-11-09 (22.2-ORCH-INBOX.md): D-12 guard PASS for gemini-3.8-flash on final code on official two-model labels (4b75b5d2); R3-S22 recorded as a known guard gap, ticket todo 2026-11-09-support-check-hardening.md",
    "recorded_at": "2026-11-09T07:18:16.905Z",
    "resolved_at": "2026-11-09T20:11:37.726Z",
    "milestone": "v4.0"
  },
  {
    "id": 54,
    "kind": "deviation",
    "phase": "22.2",
    "file": "html/modules/custom/localnodes_platform/config/install/search_api.index.social_posts.yml",
    "line": null,
    "description": "22.2-10: the AI indexes ship on ai_search_tracker (fresh installs only). This lane's live site and the demo sites still run the default tracker, where an edit leaves chunk progress at complete and the edited item is marked indexed with stale vectors. Fixed by the D-14 demo reinstall; no update hook by design.",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-09T07:18:17.090Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 55,
    "kind": "todo",
    "phase": "22.2",
    "file": "html/modules/custom/social_ai_indexing/src/Service/AiOverviewService.php",
    "line": null,
    "description": "22.2-08: the overview's support-check chat call is not added to TokenTally, so answer_summary tokens and ai_health_report's monthly cost estimate leave it out (about 840 in and 350 out per checked overview). ai_usage_limits counts it. See deferred-items.md",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-09T07:18:17.268Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 56,
    "kind": "deviation",
    "phase": "22.1",
    "file": "localnodes-onboarding/server/api/early-access.post.ts",
    "line": null,
    "description": "22.1 security audit (Q11b-1): POST /api/early-access, added by 22.1-04, is an anonymous endpoint that sends mail through Resend, and its per-IP rate limit fails OPEN when Redis is down, so mail goes out unbounded. The orchestrator ruled that it must fail closed (refuse with the generic error) and handed the fix to Phase 23 on 2026-11-09 (23-ORCH-INBOX: 'orchestrator hand-off from 22.1's security audit: /api/early-access fails open'). Owner: Phase 23. This entry only points there.",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-09T11:52:09.573Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 57,
    "kind": "unmet-truth",
    "phase": "22.2",
    "file": ".planning/workstreams/v4/phases/22.2-open-social-13-1-upgrade/22.2-NOTES.md",
    "line": null,
    "description": "22.2-11: whether one Gemini batchEmbedContents call counts as 1 request or N texts against the free tier's per-minute cap is not measured (the lane key is paid tier, no free-tier key slot). 22.2-12 counts texts (cautious). Measure with two 60-text batches inside a minute on a free-tier key if one becomes available.",
    "status": "open",
    "reason": "",
    "recorded_at": "2026-11-09T15:17:12.117Z",
    "resolved_at": null,
    "milestone": "v4.0"
  },
  {
    "id": 58,
    "kind": "deviation",
    "phase": "22.1",
    "file": "html/modules/custom/localnodes_platform/modules/localnodes_web3/css/treasury.css",
    "line": null,
    "description": "WR-06b: treasury.css's 15 var(--ln-color-*) declarations are not in the contrast gate's partner map (scripts/tokens/lib/stylesheet_pairs.mjs); owner 22.1-15, once the web3 setup exists in the lane (orchestrator Q14).",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-09T20:08:36.332Z",
    "resolved_at": "2026-11-11T09:28:22.676Z",
    "milestone": "v4.0"
  },
  {
    "id": 59,
    "kind": "unmet-truth",
    "phase": "22.2",
    "file": "tests/a11y/keyboard.spec.ts",
    "line": null,
    "description": "22.2-14: keyboard.spec.ts S8-loading and S8-loaded (member) fail on /search/all on fresh demo installs: Open Social socialbase profile--profile--teaser.html.twig puts a focusable 'Profile: <member>' link inside aria-hidden. Orchestrator ruling S8 (a), 2026-11-09: not blocking 22.2; exposed upstream template bug. Fix: quick task for Phase 22.1, todo 2026-11-09-s8-socialbase-teaser-aria-hidden-focusable.md; upstream draft patches/issues/socialbase-profile-teaser-aria-hidden-focusable.md (D-09).",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-09T20:11:37.844Z",
    "resolved_at": "2026-11-11T08:26:46.449Z",
    "milestone": "v4.0"
  },
  {
    "id": 60,
    "kind": "deviation",
    "phase": "22.1",
    "file": "html/modules/custom/localnodes_platform/templates/profile/profile--profile--teaser--localnodes.html.twig",
    "line": null,
    "description": "Open Social socialbase profile teaser left two profile links focusable inside aria-hidden (keyboard.spec.ts S8 on /search/all, found by 22.2); localnodes_platform renders the member teaser from its own copy with tabindex=-1 on both via suggestion profile__profile__teaser__localnodes; upstream draft patches/issues/socialbase-profile-teaser-aria-hidden-focusable.md",
    "status": "fixed",
    "reason": "",
    "recorded_at": "2026-11-11T08:10:25.373Z",
    "resolved_at": "2026-11-11T08:10:38.574Z",
    "milestone": "v4.0"
  }
]
````
