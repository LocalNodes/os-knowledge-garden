# Reconcile v3: hub main + GitHub main

Status: **merged and verified on the Helsinki VPS lane (2026-11-07).** The branch `reconcile/v3` is pushed to the VPS hub only. It is not on GitHub and not merged into main.

## Branch

- Base: hub main `f60a67e`. Merged in: GitHub main `e18b2da` (PRs #46 to #53). The merge base is `d6127e8`.
- `ed58afa`: the merge commit. It's a real merge, not a rebase.
- `9a1ac79`: a cherry-pick of `4e4c01f` from reconcile/main-origin. It's the agent-loop Kernel test session fix for drupal/ai 1.4.11.
- Method: the hub moved on, and GitHub only added docs since round 1, in `e18b2da` (#53). So the round-1 resolutions from `d710baf` were applied again on the hub's newer files. Each file was merged three ways: the hub's version, round 1's base `68b6dd2`, and `d710baf`. None of these merges had a conflict.
- After that, two checks were made:
  - For every file, the merge result differs from `d710baf` only by the hub's own changes since `68b6dd2`. The exception is docs/security, which takes #53.
  - None of the hub's changes since `68b6dd2` were lost.

## Conflicts and how each was resolved

| File | Resolution |
|---|---|
| `.planning/**` (about 1,300 rename conflicts) | The hub's tree. GitHub #13 only moved the base `.planning/` to `docs/planning-archive/`, and that move is dropped, as in round 1. |
| `composer.json`, `composer.lock` | Round 1's pair, unchanged. Neither side touched them, or `patches/`, since round 1, so no composer run was needed. GitHub's versions win: core 10.6.20, Open Social 13.0.2 and ai 1.4.11. The hub's additions are kept: brick/math, http-client, readability, core-dev, the gemini patch and the ext-gmp shim. |
| siwe_login pin | Lock 1.0.0-beta8 (GitHub #48). beta8 is the newest release on drupal.org (checked with updates.drupal.org). The hub's beta9 is an unreleased local branch that dev lanes run from `repos/`. Releasing beta9 needs Tom's word. |
| `html/modules/contrib/gemini_provider/.../GeminiProvider.php` | Untracked (#47). The patches-only rule is kept. The merge also untracks the hub's other three contrib copies: `ai/.../AgentRunner.php`, `ai/.../DeepChatApi.php` and `gemini_provider/definitions/api_defaults.yml`. The hub hasn't changed them since round 1, and the composer patches carry their content. |
| `docker/entrypoint.sh` | #51/#52's install markers, resume, empty-DB guard and non-fatal indexing, plus the hub's worker loop, without the 3 install-time cron passes. The comments are consistent: the hub's gemini-embedding-2 wording, and GitHub's indexing deferral during demo load. |
| `localnodes_platform.install` | Both checks in one `hook_requirements()`: the hub's G8 data tier and GitHub's Cloudflare fallback warning. The hub's newer `_localnodes_platform_configure_ai_defaults()` models are kept (gemini-3.8-flash, gemini-embedding-2), and so is GitHub's smtps/dsn mailer. |
| `localnodes_platform.module`, `.services.yml` | Union, as in round 1. The module also keeps the hub's new group-tabs library. |
| `localnodes_platform.info.yml` | Auto-merged, which listed `drupal:dblog` twice. Deduped back to round 1's single entry. |
| `ai_assistant_api.ai_assistant.group_assistant.yml` | The hub's prompt rules 4 to 7 and model gemini-3.8-flash. Round 1's "keep A" ruling applies: one UI-SPEC error string, and GitHub #31's per-exception strings stay out. |
| `html/sites/default/settings.php` | Both sides. From the hub: G8 tier, WaaP, Safe RPC as `$settings['safe_rpc_urls']` (21-25), and the DDEV-only e2e chain routing. From GitHub: comma-list SIWE FQDN, the smtps comment and trusted proxies. |
| `.github/workflows/provision-instance.yml` | GitHub's env-only rewrite, with the hub's G8 tier gate ported (round 1). |
| `.gitignore` | Union, including the hub's new Phase 21 e2e lines. |
| `docker-compose.yaml` (auto-merged) | Round 1's hand fix put back. The automatic merge had dropped `SAFE_RPC_URL_*`, `WAAP_ENVIRONMENT`, `WALLETCONNECT_PROJECT_ID`, `WORKER_ENABLED` and `WORKER_INTERVAL`. |
| `scripts/ops/tests/install-resume.test.sh` (auto-merged) | Round 1's change put back: 0 install-time cron passes, and the worker loop starts. The automatic merge had brought back GitHub's "3 cron passes" checks. |
| `docs/security/THREAT-MODEL.md`, `siwe-release-gate.md` | GitHub's versions: TM-58 mitigated, TM-59 accept candidate. The hub hasn't changed either file since round 1. |
| `docs/security/followups.md` | The hub's beta8 review-fix section, then GitHub's beta9 section. Both are additions. |
| `scripts/install.sh` | Merged with no conflict. It's the hub's version, with the ext-gmp shim comment and the gemini-embedding-2 dimensions comment. |

## Verification (VPS DDEV lane `os-knowledge-garden`)

- **composer install:** OK. All local patches applied. The only skip is the known upstream search_api #2949022, the same as both lines.
  - Lane side effect: the merge deleted the four untracked contrib files from the working tree, but composer still listed ai and gemini_provider as installed. Removing both directories and running `composer install` again restored them, with the patches applied.
  - **Any existing checkout that merges this branch needs the same fix.** A fresh clone or an image build does not.
- **Fresh install** through the real `docker/entrypoint.sh` (stub Apache, `WORKER_ENABLED=false`): `=== FRESH INSTALL COMPLETE ===` in 3m14s.
  - Drupal 10.6.20, DB connected, profile social. The install marker is set, and 18 demo nodes are loaded.
  - Errors in the log: the lane's Gemini key has no credits left, which stops embedding indexing. Indexing errors don't stop the install. There are also 4 "Entity post with uuid … doesn't exists" demo-content errors, which round 2 had too.
- **settings.php:** clean. `git status` shows nothing after the install, so it's not even the D-23 diff.
- **Phase 22 gate, both legs: green.** The legs ran with every AI provider host mapped to 127.0.0.2 and no `*_API_KEY` in the environment, so no provider was reachable.
  - gate-a: social_ai_indexing unit 83/83, localnodes_import unit 120/120, localnodes_platform 1/1, SAI Kernel blockers 62/62, LNI Kernel 15/15.
  - gate-b: 59/59 (RQ13StaleAccess, StaleIndex, GuardRunner, SupportCheck*, GenerationConfig…).
  - Limit: CI's egress guard recorder couldn't arm here, because DDEV's nginx holds ports 80 and 443 in the web container, and `unshare -n` isn't allowed. So attempted connections were blocked but not logged. CI's guard runs on the GitHub runner.
- **Module suites on MariaDB:**
  - safe_smart_accounts `2f12424`: OK, 587 tests.
  - group_treasury `5df7a87`: OK, 163 tests.
  - siwe_login beta9 `e929122`: Unit 106 tests, 1 skipped (EnsResolverTest, web3p is replaced, as expected). Kernel OK, 167 tests. Functional OK, 27 tests. FunctionalJavascript wasn't run (no browser driver).
  - No `test*` tables are left behind.
- **scripts/ops/tests:** ai-allowed-hosts 10, compose-env 50, config-sync-dir 4, install-config 3, install-resume 79, no-tracked-contrib 10, provision-workflow 55, reserved-mail 44. All pass. The IMAGE-only checks were skipped, because no image is built on this VPS.

## Not done

- Image build, and the IMAGE-only ops checks (chatbot-provider-errors, and the image parts of the others).
- A recorded egress-guard run (CI does it).
- The Phase 22 full set.

## Top-up: hub main 01f58be (2026-11-07)

- `7521640`: merge of hub main `01f58be` (Phase 22 final after merge-review round 4 and `d5fa3c8`, plus the latest Phase 21 work) into reconcile/v3. It's a real merge, with 59 new hub commits.
- **One conflict: `html/sites/default/settings.php`.** Both sides added the same trailing `settings.local.php` include, with different comments. I kept one include and combined the two comments. The include is last, so a local value wins. Phase 21's `.gitignore` and `.dockerignore` entries merged with no conflict.
- No contrib copies are tracked again: `git ls-files html/modules/contrib` is empty. composer.json, composer.lock and `patches/` are unchanged, so no composer run was needed.
- All hand fixes from rounds 1 and 3 are still in place:
  - `drupal:dblog` is listed once.
  - The 6 compose variables are present.
  - install-resume checks the worker loop, and the 3-cron-pass checks are gone.
  - Both requirements rows are present.
  - The group assistant keeps the single UI-SPEC string.
  - The provision tier gate is present.
  - The AgentLoopTrait session fix is present.

### Results (VPS lane)

- **Fresh install:** `=== FRESH INSTALL COMPLETE ===` in 3m18s. Drupal 10.6.20, the install marker is set, and 18 demo nodes are loaded. The only errors are the known ones: the depleted Gemini key and 4 demo "Entity post … doesn't exists" errors.
- **settings.php:** clean after install (`git status` is empty).
  - The lane has a gitignored `settings.local.php` dated 2026-09-12. GitHub #8's installer fix wrote it, and it holds the DDEV database credentials and a hash salt. The new include loads it.
- **Phase 22 gate, both legs: green.** gate-a: SAI unit 104, LNI unit 120, platform 1, SAI Kernel blockers 62, LNI Kernel 28. gate-b: 68.
  - The legs ran with the guard's 7 provider hosts mapped to 127.0.0.2 (checked against the guard's host list) and no `*_API_KEY` in the environment.
  - As before, the guard's recorder can't run here, because nginx holds ports 80 and 443.
- **MariaDB:**
  - safe_smart_accounts `2f12424`: 587 OK.
  - group_treasury `5df7a87`: 163 OK.
  - siwe_login beta9 `e929122`: Unit 106 (1 expected web3p skip), Kernel 167 OK, Functional 27 OK.
  - The clones match the hub branches. No `test*` tables are left behind.
- **scripts/ops/tests:** 10, 50, 4, 3, 79, 10, 55 and 44 checks. All pass. The IMAGE-only checks were skipped.
- **LANDING.md:** the steps are unchanged. I added one note that the `settings.local.php` include is kept.
