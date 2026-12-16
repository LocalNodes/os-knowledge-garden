---
phase: 22-document-importer-cited-group-answers
plan: 05
subsystem: ui
tags: [design-tokens, socialblue, drupal-color, nuxt-ui, tailwind4, wcag, des-01]

requires:
  - phase: 22-02
    provides: 22-UI-SPEC.md Part 1 token values (teal #0f766e, radius 6/8, dark-mode stance)
provides:
  - socialblue recoloured to the AA palette at install time (config/optional scheme + color_scheme_form_submit() from hook_install)
  - socialblue.settings radius 6 (buttons, form controls) / 8 (cards)
  - localnodes_platform/tokens library (ln-tokens.css) on every socialbase-derived page, loaded after socialblue
  - Nuxt onboarding mirror (ln-teal / ln-amber palettes, --ui-* values, light task pages) in the sibling repo
  - scripts/check_token_parity.mjs (Drupal/Nuxt parity backstop, exit 1 on drift)
affects: [22 import screens, 22-28 chat a11y, 23 onboarding delta, every a11y gate rerun]

actuals:
  tokens: 9532
  tasks: 3
  commits: 5   # measured: git rev-list --count 640bb38..396dea4 (3 code + 2 docs; this SUMMARY update is the 6th)
plan_head_before: 640bb383efdcd0c02686596ee10f996b4e4ffc1e
plan_head_after: 396dea4aad4a69bde4787772c9ff22259f5fbae3
sibling_repo_commits:
  - repo: ../localnodes-onboarding
    hash: af2bc91
    pushed: false

tech-stack:
  added: []
  patterns:
    - "Install-time theme recolouring: ship the palette in module config/optional, regenerate CSS by calling color_scheme_form_submit() from hook_install"
    - "Module CSS that must override a theme: hook_css_alter() moves it to CSS_AGGREGATE_THEME (library weight alone can't)"
    - "Nuxt UI custom palettes as exact hexes in @theme static; unlayered :root/.dark overrides restate every value in both modes"

key-files:
  created:
    - html/modules/custom/localnodes_platform/config/optional/color.theme.socialblue.yml
    - html/modules/custom/localnodes_platform/css/ln-tokens.css
    - html/modules/custom/localnodes_platform/localnodes_platform.libraries.yml
    - html/modules/custom/localnodes_platform/localnodes_platform.module
    - scripts/check_token_parity.mjs
    - ../localnodes-onboarding/app/app.config.ts (moved from repo root)
  modified:
    - html/modules/custom/localnodes_platform/localnodes_platform.install
    - html/modules/custom/localnodes_platform/localnodes_platform.info.yml
    - ../localnodes-onboarding/app/assets/css/main.css
    - ../localnodes-onboarding/app/components/ProvisioningProgress.vue
    - ../localnodes-onboarding/app/pages/onboarding.vue, success.vue, cancel.vue
    - ../localnodes-onboarding/app/components/AppHeader.vue, OnboardingForm.vue, ProvisioningComplete.vue, SubdomainPreview.vue
    - ../localnodes-onboarding/CLAUDE.md

key-decisions:
  - "ln-tokens.css is moved into the theme CSS group by hook_css_alter(): core assigns module CSS to CSS_AGGREGATE_DEFAULT after hook_library_info_alter runs, and sorts by group before weight"
  - "Onboarding app.config.ts moved to app/app.config.ts: Nuxt 4 reads app.config only from srcDir, so the root copy never applied and the app ran on Nuxt UI's default green/blue/slate"
  - "Parity script holds only the name mapping, never the values; changing a colour means editing the three source files, not the script"
  - "Tokens attached only on socialbase-derived themes (admin theme Gin is left alone)"

patterns-established:
  - "Run node scripts/check_token_parity.mjs at every a11y gate (UI Considerations backstop row)"

requirements-completed: [DES-01]

coverage:
  - id: D1
    description: "Fresh-install socialblue brand.css uses the UI-SPEC palette (#0f766e present, #29abe2 absent), from module config + hook_install only"
    requirement: DES-01
    verification:
      - kind: integration
        ref: "ddev drush php:eval ... brand.css check | grep -qx BRAND_OK (plan Task 1 verify 1)"
        status: pass
    human_judgment: true
    rationale: "Verified by calling the two install helpers on the already-installed DDEV site (a reinstall was off limits). Nobody has watched the real fresh-install path: hook_install wiring, config/optional install order, and generation under the entrypoint's user and file permissions. The next fresh Coolify deploy (or a throwaway DDEV reinstall) is the real test: check the served brand.css holds #0f766e and not #29abe2"
  - id: D2
    description: "Radius 6/6/8 in socialblue.settings and rendered into the page head"
    requirement: DES-01
    verification:
      - kind: integration
        ref: "drush config:get socialblue.settings button_radius/card_radius = 6/8; login HTML has border-radius 6px/8px !important"
        status: pass
    human_judgment: false
  - id: D3
    description: "ln-tokens.css served on every socialblue page and ordered after socialblue's CSS"
    requirement: DES-01
    verification:
      - kind: integration
        ref: "fetched /user/login CSS aggregates: --ln-color-primary:#0f766e at offset 309693, after socialblue .alert-danger at 169650"
        status: pass
      - kind: automated_ui
        ref: "npm run test:a11y (login axe): color-contrast nodes 4 -> 0"
        status: pass
      - kind: automated_ui
        ref: "Playwright computed style on /user/login after keyboard focus: #edit-name-or-mail and #edit-submit outline solid 2px rgb(15,118,110), offset 2px, radius 6px; .btn-danger rgb(180,35,24); .main-container padding-bottom 96px with the chat present"
        status: pass
    human_judgment: false
  - id: D4
    description: "Nuxt onboarding mirrors the tokens; task pages light, landing dark; ProvisioningProgress has no text-white/line-through"
    requirement: DES-01
    verification:
      - kind: unit
        ref: "npm --prefix ../localnodes-onboarding run test (122 passed)"
        status: pass
      - kind: other
        ref: "nuxt build in a scratch copy (sqliteConnector native): complete; /cancel html data-color-mode-forced=light; --ui-color-primary-700 -> --color-ln-teal-700"
        status: pass
      - kind: other
        ref: "grep checks: no text-white|line-through in ProvisioningProgress, no color=\"secondary\", ln-teal in app/app.config.ts"
        status: pass
    human_judgment: true
    rationale: "The landing page visibly changes (primary was Nuxt UI's default green, now ln-teal) and the light task pages haven't been looked at in a browser; Tom should eyeball both before any Vercel deploy"
  - id: D5
    description: "Token parity check passes clean and fails on drift"
    requirement: DES-01
    verification:
      - kind: unit
        ref: "node scripts/check_token_parity.mjs (RESULT: PASS, 20 OK)"
        status: pass
      - kind: unit
        ref: "mutated ln-tokens.css primary #0f766f -> exit 1, DIFF primary; sweep caught 12 of 12"
        status: pass
    human_judgment: false

duration: 11min
completed: 2026-11-05
status: complete
---

# Phase 22 Plan 05: Brand Tokens Summary

**socialblue is recoloured to the AA teal palette by an install-hook call to drupal/color's stylesheet generator, a `localnodes_platform/tokens` library adds the `--ln-*` tokens and AA overrides after socialblue, the Nuxt onboarding app names the same hexes through custom `ln-teal`/`ln-amber` palettes, and a no-dependency parity script fails on any drift between them.**

## Performance

- **Duration:** about 11 min of execution after orientation (the timer started at the first write)
- **Started:** 2026-11-05T01:01:03Z
- **Completed:** 2026-11-05T01:12:07Z
- **Tasks:** 3 of 3
- **Files:** 7 in fresh3 (plus 2 planning evidence files), 12 in localnodes-onboarding

## Accomplishments

- On a fresh install, `localnodes_platform_install()` now ships the 15 UI-SPEC scheme values and regenerates socialblue's `brand.css`, `brand--sky.css` and `tokens.css` under `public://color/socialblue-<hash>/`. On DDEV the generated `brand.css` holds `#0f766e` and no `#29abe2`.
- Buttons and form controls have a 6px radius and cards 8px (rendered by `improved_theme_settings` into the page head, and used by `social_swiftmail` in emails).
- `ln-tokens.css` loads on every socialblue page after socialblue's own CSS. It carries the colour and spacing tokens, the AA overrides for exactly the UI-SPEC selectors, a 2px teal `:focus-visible` ring with 2px offset (amber on the dark navbars), `prefers-reduced-motion`, and 96px bottom padding on `.main-container` when the DeepChat toggle is on the page.
- **a11y delta (22-11 harness):** the login page's `color-contrast` violation is gone. It had 4 nodes (white on `#29abe2` at 2.61:1 and white on `#1f80aa` at 4.44:1) and now has 0. The other violations are unchanged (`listitem` from socialblue, plus the DeepChat `button-name`, `aria-command-name` and `nested-interactive`), so `smoke.spec.ts` keeps its `test.fail()`. The updated `a11y/axe-login-empty.json` is committed with Task 1.
- Nuxt now uses `ln-teal` (primary, `--ui-primary` = shade 700), `ln-amber` (secondary) and `zinc`, plus Montserrat and the UI-SPEC `--ui-*` light values. The dark block is restated for the landing page. `/onboarding`, `/success` and `/cancel` are forced light.
- `scripts/check_token_parity.mjs` checks 18 shared tokens, the scheme's 15 distinct values and the `--ui-primary` shade, and prints 20 OK lines.

## Task Commits

1. **Task 1: socialblue scheme, install-time regeneration, radius, tokens library.** `aeb6af4` (feat)
2. **Task 2: Nuxt token mirror.** `af2bc91` in `../localnodes-onboarding` (style, local only, not pushed: `git log origin/main..HEAD` shows only this commit)
3. **Task 3: token parity check.** `8a8fceb` (feat)
4. **Fix: the focus ring survives socialbase's outline resets.** `396dea4` (fix, after the first SUMMARY commit)

**Plan metadata:** the docs commit that follows this SUMMARY.

## Files Created/Modified

- `localnodes_platform/config/optional/color.theme.socialblue.yml`: the 15 scheme values (the single source the install hook reads)
- `localnodes_platform/localnodes_platform.install`: `_localnodes_platform_apply_brand_palette()` and `_localnodes_platform_configure_theme_shape()`, both idempotent, called from `localnodes_platform_install()`
- `localnodes_platform/localnodes_platform.module` (new): `hook_page_attachments()` (socialbase themes only) and `hook_css_alter()` (theme group)
- `localnodes_platform/localnodes_platform.libraries.yml` (new): the `tokens` library
- `localnodes_platform/css/ln-tokens.css` (new): tokens, AA overrides, focus, motion, chat clearance
- `localnodes_platform/localnodes_platform.info.yml`: adds the `color:color` dependency
- `scripts/check_token_parity.mjs` (new): parity check, with `--yml`, `--drupal-css` and `--nuxt` overrides
- `../localnodes-onboarding/app/app.config.ts` (moved from the repo root), `app/assets/css/main.css`, `ProvisioningProgress.vue`, the three task pages, the colour classes in `AppHeader.vue`, `OnboardingForm.vue`, `ProvisioningComplete.vue` and `SubdomainPreview.vue`, and `CLAUDE.md`

## How the running DDEV site was updated (non-destructive)

hook_install doesn't rerun on an installed site. Nothing was uninstalled or reinstalled, and nothing ran `pmu`, `cim` or `deploy`. The steps were:

1. `ddev drush cr` (registers the new `.module` hooks).
2. `ddev drush php:eval '\Drupal::moduleHandler()->loadInclude("localnodes_platform","install"); _localnodes_platform_apply_brand_palette(); _localnodes_platform_configure_theme_shape();'`
3. `ddev drush cr`

To roll back: `ddev drush config:delete color.theme.socialblue`, then `ddev drush config:set socialblue.settings button_radius 10 -y`, `form_control_radius 5`, `card_radius 10`, then `ddev drush cr`. The generated files under `sites/default/files/color/socialblue-908a7d93/` can be deleted. `docker/entrypoint.sh` is untouched.

## Verification

| Check | Result |
|-------|--------|
| Task 1 verify 1 (generated brand.css: teal present, stock blue absent) | BRAND_OK |
| Task 1 verify 2 (radius 6/8; tokens CSS served) | radius 6/6/8 PASS. CSS aggregation is on, so the HTML never names `ln-tokens.css`. The fetched aggregates contain `--ln-color-primary:#0f766e`, ordered after socialblue's `.alert-danger` (see Deviation 2) |
| Task 1 acceptance | 15 palette keys match UI-SPEC; `color_scheme_form_submit` appears in the .install; no commit touches `docker/entrypoint.sh` |
| Task 2 `npm run test` | 11 files, 122 tests passed |
| Task 2 `npm run build` | Fails in the real repo for a reason that predates 22-05 (see Issues). It passes in a scratch copy of the tracked files: build complete, 5 routes prerendered, `/cancel` has `data-color-mode-forced="light"` and `/` doesn't |
| Task 2 grep verify | PASS against `app/app.config.ts` (the file's new path) |
| Task 2 acceptance | `log -1 %s` is the planned message; the 6 files are clean; `colorMode: 'light'` appears once in onboarding.vue; the commit is local only (`origin/main..HEAD`, because the repo has no `origin/HEAD`) |
| Task 3 clean run | exit 0, `RESULT: PASS (20 OK)` |
| Task 3 mutated run (ln-tokens.css primary changed to `#0f766f`) | exit 1, `DIFF primary yml=#0f766e drupal=#0f766f nuxt=#0f766e` (and `DIFF focus`) |
| Parity mutation sweep (scratch copies, anchor count asserted to be 1 for each mutant) | `pristine: rc=0`, then `caught 12 of 12; uncaught/anchor errors: 0/0`. The 12 include 2 changes that must not fire (a dark-block `--ui-text` change and an uppercase hex), so the light-only scoping and case folding are proven too. Residue 0 |

## Decisions Made

See key-decisions in the frontmatter. The admin theme is Gin, so the tokens are attached only when the active theme is socialbase or derives from it, the same check `improved_theme_settings` uses. Email colours come from `color_get_palette()`, which reads `color.theme.socialblue`, so emails get the new palette without touching socialblue.settings' unused `color_*` keys.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] The library weight alone couldn't order ln-tokens.css after socialblue**
- **Found during:** Task 1
- **Issue:** `LibraryDiscoveryParser` always puts module CSS in `CSS_AGGREGATE_DEFAULT`, and `AssetResolver::sort` orders by group before weight. It does this after `hook_library_info_alter()` runs, so that hook can't fix it either (tried, then confirmed in the core source).
- **Fix:** `localnodes_platform_css_alter()` sets `group = CSS_AGGREGATE_THEME` and `weight = CSS_THEME + 900`.
- **Verification:** In the served aggregates the token CSS comes after socialblue's alert CSS, and the axe color-contrast count fell to 0.
- **Commit:** aeb6af4

**2. [Rule 3 - Blocking] The plan's `curl … | grep ln-tokens.css` can't pass with CSS aggregation on**
- **Found during:** Task 1 verification
- **Fix:** Fetched every `media="all"` aggregate linked from `/user/login` and checked that the token declaration is present and comes after socialblue. Aggregation was left on (it's site config).
- **Commit:** none needed (verification method only)

**3. [Rule 2 - Missing critical] Declared `color:color` in localnodes_platform.info.yml**
- **Found during:** Task 1
- **Issue:** The install hook calls `color_scheme_form_submit()` directly. The profile happens to install color, but the dependency wasn't declared. The helper also checks `moduleExists('color')`.
- **Commit:** aeb6af4

**4. [Rule 1 - Bug] Onboarding `app.config.ts` was never loaded**
- **Found during:** Task 2 (the built HTML showed `--ui-color-primary-700: var(--color-green-700…)`)
- **Issue:** Nuxt 4 resolves `app.config` from `dirs.app` (srcDir `app/`) only (nuxt/dist/index.mjs:7041). The root file the plan pointed at (overriding UI-SPEC's `app/app.config.ts`) had been ignored since the scaffold, so the app ran on Nuxt UI's default green, blue and slate.
- **Fix:** `git mv app.config.ts app/app.config.ts`. A rebuild then shows primary → `--color-ln-teal-700` and secondary → `--color-ln-amber-700`. The plan's grep verify was run against the new path.
- **Visible effect:** The dark landing page's primary buttons change from Nuxt UI's default green to `#2dd4bf` teal, which matches the intended D-03 palette.
- **Commit:** af2bc91

**5. [Rule 1 - Bug] Forcing light mode broke contrast in task-page components**
- **Found during:** Task 2
- **Issue:** Classes written for dark mode fail AA on white: `text-primary-400`/`-500` (about 1.9 to 2.5:1), `text-teal-400` on the header wordmark, `text-red-500`, `text-green-500` and `text-amber-500` in the subdomain preview, and `text-white font-medium` in ProvisioningProgress.
- **Fix:** Changed colour and weight classes only, to `text-primary`, `text-error`, `text-success`, `text-warning`, `text-(--ui-text)` and `font-semibold`, in `success.vue`, `ProvisioningComplete.vue`, `AppHeader.vue`, `OnboardingForm.vue` and `SubdomainPreview.vue`. The pending-step ring now uses `--ui-border-accented` (3:1). Landing-only components and the dark footer were left alone.
- **Commit:** af2bc91

**6. [Rule 2] Nuxt `--ui-border: #e6e6e6` and the full dark block**
- **Issue:** The UI-SPEC token table maps divider to `--ui-border`, but the wiring list left it out. Also, unlayered `:root` values outrank Nuxt UI's layered `.dark` rules, so without a restated dark block the landing page would have rendered `#343434` text on `#09090b`.
- **Fix:** Added `--ui-border` to the light block, and restated every light value in `.dark` using the UI-SPEC dark table (Nuxt UI defaults where the spec gives no dark value).
- **Commit:** af2bc91

**8. [Rule 1 - Bug] socialbase's resets hid the focus ring on buttons and inputs**
- **Found during:** the post-summary review
- **Issue:** socialbase sets `outline: 0` on `.btn:not(.btn-link):focus` (0,3,0), `.form-control:focus` (0,2,0), `.navbar-toggle:focus`, `.badge a:focus` and others. All of them beat a bare `:focus-visible` (0,1,0), whatever the load order.
- **Fix:** The two focus-ring rules in `ln-tokens.css` now use `!important`. It's still the single UI-SPEC focus override.
- **Verification:** Playwright read the computed style after keyboard focus on `/user/login`. `#edit-name-or-mail` and `#edit-submit` both show `solid 2px rgb(15, 118, 110)` with a 2px offset (the button's `.btn` transition needs about 300ms to settle). Parity still passes with 20 OK.
- **Commit:** 396dea4

**7. [Doc] Onboarding CLAUDE.md** now gives the correct dark/light stance and the `app/app.config.ts` path. **Plan text discrepancy:** the plan's trailing "Artifacts" line says `config/install/color.theme.socialblue.yml`. The task and must_haves say `config/optional`, and that is what was built.

---

**Total deviations:** 8 (4 Rule 1, 2 Rule 2, 1 Rule 3, 1 doc). **Impact:** all of them were needed for the tokens to apply and pass AA. Scope stayed limited to colour, weight and token wiring.

## Issues Encountered

- **Onboarding `npm run build` fails in the real repo, and did before 22-05.** `better-sqlite3` was compiled for ABI 141 (Node 25), but the default `node` is v24.21.0 (ABI 137), so `@nuxt/content` crashes at module setup. Native modules weren't rebuilt. The build was verified in a scratch copy, which is logged in deferred-items. One scratch run had `node_modules` symlinked back, so Nuxt's default buildDir resolved into the real repo's gitignored `node_modules/.cache/nuxt/.nuxt`. That cache is overwritten on the next build.
- **16 socialbase/socialblue component selectors still use stock `#29abe2`** outside the three stylesheets drupal/color rewrites (for example `.text-primary`, `.btn-flat`, `.card__link`). UI-SPEC limits `ln-tokens.css` to its listed overrides, so this is logged in deferred-items for the import-screen axe runs to decide.
- Load average was 5 to 9 on the 6-CPU cap. Playwright, vitest and the Nuxt builds were run one at a time.

## Known Stubs

None.

## User Setup Required

None. Deploying to Vercel and pushing the onboarding commit are Tom's call.

## Next Phase Readiness

- The import screens can be built on AA tokens. Rerun `node scripts/check_token_parity.mjs` and `npm run test:a11y` at each a11y gate.
- For Tom to confirm: the teal palette, light task pages and 6/8 radius (orchestrator defaults), and the landing page's change from green to teal now that app.config actually loads.
- Phase 23's onboarding delta owns type weights (`font-bold` headings) and copy.

---
*Phase: 22-document-importer-cited-group-answers*
*Completed: 2026-11-05*

## Self-Check: PASSED

All 6 created files exist. Commits aeb6af4, 8a8fceb and 396dea4 are on fresh3 HEAD, and af2bc91 is on localnodes-onboarding HEAD (not pushed).
