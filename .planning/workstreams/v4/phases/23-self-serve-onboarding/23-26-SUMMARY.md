---
phase: 23-self-serve-onboarding
plan: 26
subsystem: site-terms
status: complete
completed: 2026-11-08
tags: [drupal, controller, twig, form-alter, kernel-test, functional-test, axe, copy-check, privacy]

requires:
  - phase: 23-13
    provides: "GuideController pattern, 72ch library pattern, PHASE23_RESULTS_DIR, check_copy_rules default paths over templates and src/Controller"
  - phase: 22.1 (plan 07)
    provides: "LocalNodesFooterBlock and localnodes-footer.html.twig, which gain the Site terms link"
provides:
  - "/terms: route localnodes_platform.terms (open to everyone, title Site Terms), SiteTermsController, localnodes_site_terms theme hook, localnodes-site-terms.html.twig with the 23-UI-SPEC section 9 text (six h2 sections) and the version line \"Draft for review, November 8, 2026\" generated from SiteTermsController::TERMS_CHANGED"
  - "Register form: required, never pre-ticked terms_consent box with \"site terms\" linking to /terms, above Create new account; not on the admin Add user form; a last validator that keeps the consent error after Open Social clears errors; aria-describedby to the error; focus on the error summary after a failed submit"
  - "Footer: \"Site terms\" after \"Open source\", same middot"
  - "localnodes_platform_install() sets social_profile.settings:social_profile_show_email FALSE (_localnodes_platform_hide_profile_email), so members don't see each other's email unless they choose to show it"
  - "Tests: SiteTermsTest (Kernel, 12), ProfileEmailPrivacyTest (Kernel, 3), ProfileEmailPrivacyTest (Functional, 1), tests/a11y/terms.spec.ts (3, anonymous project)"
affects: [23-23, 23-20, 23-22]

requirements-completed: [ONB-05, PLACE-01]

actuals:
  tokens: 17000      # chars/4 over the code diff of the eight 23-26 commits, .planning excluded (68,642 chars)
  tasks: 2
  commits: 8         # MEASURED: git log --grep='(23-26)' 1fdd40e..HEAD | wc -l. git rev-list --count 1fdd40e..HEAD is 12, because 23-17 committed four times on the same main during this plan (see "Shared main" below)
plan_head_before: 1fdd40edfa3a523ba503c8bcfd29daaaad3d31a0
plan_head_after: 56b716e

key-files:
  created:
    - html/modules/custom/localnodes_platform/src/Controller/SiteTermsController.php
    - html/modules/custom/localnodes_platform/src/Form/TermsConsent.php
    - html/modules/custom/localnodes_platform/templates/localnodes-site-terms.html.twig
    - html/modules/custom/localnodes_platform/css/localnodes-site-terms.css
    - html/modules/custom/localnodes_platform/js/register-error-focus.js
    - html/modules/custom/localnodes_platform/tests/src/Kernel/SiteTermsTest.php
    - html/modules/custom/localnodes_platform/tests/src/Kernel/ProfileEmailPrivacyTest.php
    - html/modules/custom/localnodes_platform/tests/src/Functional/ProfileEmailPrivacyTest.php
    - tests/a11y/terms.spec.ts
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/a11y/axe-terms-default.json
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/a11y/axe-register-default.json
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/a11y/axe-register-consent-error.json
  modified:
    - html/modules/custom/localnodes_platform/localnodes_platform.routing.yml
    - html/modules/custom/localnodes_platform/localnodes_platform.module
    - html/modules/custom/localnodes_platform/localnodes_platform.install
    - html/modules/custom/localnodes_platform/localnodes_platform.libraries.yml
    - html/modules/custom/localnodes_platform/src/Plugin/Block/LocalNodesFooterBlock.php
    - html/modules/custom/localnodes_platform/templates/footer/localnodes-footer.html.twig
    - tests/a11y/playwright.config.ts

key-decisions:
  - "Version date: one constant, SiteTermsController::TERMS_CHANGED ('2026-11-08'), formatted at render time through the date formatter ('F j, Y', UTC). SiteTermsTest pins it together with a SHA-256 of the template's text, so a change to the words without a new date fails the test. Chosen over the alternatives because the image has no .git (no commit date to read) and file mtimes are reset by the Docker copy"
  - "The consent box is only for people signing themselves up: the same form is the admin's Add user page (administer_users), and a site manager must not agree to the terms on someone's behalf"
  - "The box's #title is plain at build time and gets its /terms link in a #pre_render: Inline Form Errors builds the error summary link from #title during validation, and a linked title would nest a link inside a link"
  - "#default_value is 0, not FALSE: core's #required check treats only 0 as an unticked box, so FALSE let a programmatic submit through (found by SiteTermsTest)"
  - "Lane: social_profile_show_email set once with drush cset for the live check (no reinstall)"

metrics:
  duration: "about 75 min of build, after two copy stops"
  started: 2026-11-08T13:55:00Z
  completed: 2026-11-08T14:50:00Z
  tasks: 2
  files: 19
---

# Phase 23 Plan 26: Site terms, register consent, footer link, members' email hidden

**Every community site now serves /terms with the 23-UI-SPEC section 9 text word for word: six sections, including the personal-data list, and the line "Draft for review, November 8, 2026", whose date is generated from one constant. New members must tick an unticked "I agree to the site terms" box to register. The footer links "Site terms". As the terms now promise, members no longer see each other's email address unless they choose to show it.**

## Precondition, recorded

All checks passed from `/home/dev/Code/localnodes/fresh3-p23`:
- `scripts/ops/tests/provision-workflow.test.sh` exists.
- `html/modules/custom/localnodes_import` exists.
- `provision-instance.yml` has `gemini_key_tier`.
- The `localnodes_platform.guide` route exists (23-13).
- The UI-SPEC is approved.

The lane is `fresh3-p23`, assigned by the orchestrator. I did not reinstall the lane site.

## Copy stops before the build

The plan stopped twice before any code, because the copy was not settled. Nothing was committed during either stop.

1. **Missing strings.** The plan needed two strings that were not in 23-UI-SPEC.md: the footer link text and the version line. It also asked for a personal-data section that the UI-SPEC did not have. The orchestrator answered in commit `afd1fa5`: "Site terms"; "Draft for review, ‹date›", with the date generated; and a sixth section, "Your personal data", with four bullets.
2. **A bullet that was false on the lane.** Before building, I checked the four bullets on the lane. Bullet 2 ("Your email is never shown to other members") was false. On the lane, member uid 4 saw `fictional_organizer@example.com` twice on `/user/3/information`. The cause is that Open Social ships `social_profile.settings:social_profile_show_email: true`. The orchestrator ruled (a) in commit `1fdd40e`: turn the setting off at install, inside this plan, and use the amended wording for bullets 2 and 4.

The other three facts held on the lane:
- Members can cancel their own account. They have the `cancel account` permission, and the "Cancel account" button on `/user/N/edit` offers "Delete your account and anonymize all other content".
- The provisioned organizer is a `sitemanager`, with `view profile email` and `administer users`.
- A wallet address is stored only by siwe_login, which is part of the opt-in web3 stack.

## What was built

**Task 1 (tracer): the terms, the consent box, the footer, and email privacy.**
- **The /terms route.** Route `localnodes_platform.terms` at `/terms`, title "Site Terms", `_access: 'TRUE'`. Visitors read the terms before they have an account.
- **The controller and template.**
  - `SiteTermsController::page()` passes `site_name` and `version_date` to the `localnodes_site_terms` theme hook. It attaches the `site_terms` library (72ch wide) and carries the `config:system.site` cache tag.
  - The template has the intro, then six `<section>`s, each with an h2: Who runs this site, What you can share, Taking content down, The AI assistant, Your personal data (a list of four), and Changes. The version line comes last.
  - The template has no h1, because the route title prints as the page's one h1 (as in 23-13).
  - `hello@localnodes.xyz` is a mailto link.
  - The site name is autoescaped (T-23-75).
- **The register form.** `localnodes_platform_form_user_register_form_alter()` adds `$form['account']['terms_consent']`:
  - a checkbox, `#required`, `#default_value` 0, weight 500;
  - it sits after the account fields, before Open Social's "Have an account already?" line (weight 1000), and above the actions;
  - `#required_error` is "Agree to the site terms to create your account.";
  - the "site terms" link is added by `TermsConsent::preRender()`.
- **The footer.** `LocalNodesFooterBlock` passes `terms_url` from the route and merges its cacheability. The template prints `· Site terms` after "Open source".
- **Email privacy.** `_localnodes_platform_hide_profile_email()` is called from `localnodes_platform_install()`.
  - It writes FALSE only when the settings object exists and the value isn't already FALSE.
  - It does not create the object when social_profile has none.
  - Each member's own "Show my email on my profile" switch is now unlocked and off by default. It stays in place.

**Two fixes after the first GREEN, each with its own RED commit:**
- **The consent error after Open Social clears errors** (`6c4f523` RED, `7649a4f` GREEN).
  - `social_user_register_validate()` clears every error when the name or email already exists, then sets its own.
  - On an empty submit, the empty name matches the anonymous user (uid 0), so the consent error disappeared on the lane. The submit still failed, so this was not a way round consent.
  - `TermsConsent::afterBuild()` now adds `validateConsent()` as the form's last validator, after every alter has added its own. It puts the error back once.
  - Live: an empty submit lists "Username" and "I agree to the site terms".
- **aria-describedby** (`17e6b86` RED, `4463cc8` GREEN).
  - socialbase prints field errors in a div with no id.
  - The pre-render wraps the box's message in `<span id="edit-terms-consent--error-message">`, still escaped, and adds that id to the input's `aria-describedby`. This is the UI-SPEC section 9 accessibility row.

**Task 2: copy check and axe.**
- `tests/a11y/terms.spec.ts` is added to `ANONYMOUS_SPECS`. It has three tests:
  - `/terms`: h1 and title, six h2s, four bullets, the version-line format, the mailto link, the footer link, 72ch, and axe.
  - Register form, default state: the box is unticked and required, its label links to `/terms`, it comes before the button, and Space toggles it. Then axe.
  - Consent error after an empty submit: the summary link text is plain, with no link inside a link; the box has `aria-invalid` and `aria-describedby` pointing at the message; focus is on the summary. Then axe.
- The focus check was RED (`7433128`): nothing moved focus. `js/register-error-focus.js` (library `register_error_focus`, attached by the alter) now focuses the error message whose links point into the register form (`56b716e`).

## Test evidence

All runs used `DDEV_NETWORK=ddev-fresh3-p23_default DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p23-built scripts/run-phpunit.sh`.

- **RED (`ea9442c`):**
  - Kernel `SiteTermsTest|ProfileEmailPrivacyTest`: 13 tests, 7 errors and 5 failures. The causes were the missing route, class, helper and footer link. The one passing test was the admin-form check, which passes trivially before the alter exists.
  - Functional `ProfileEmailPrivacyTest` (PHPUNIT_MODE=web): "Call to undefined function _localnodes_platform_hide_profile_email()". This came after setUp had asserted that Open Social installs with `social_profile_show_email` TRUE.
- **GREEN:**
  - Kernel `SiteTermsTest|ProfileEmailPrivacyTest|LocalNodesBrandingTest`: 20 tests, 156 assertions, OK.
  - Functional `ProfileEmailPrivacyTest`: 1 test, 33 assertions, OK. It checks that a member sees no address, a site manager sees it, the member's own switch is off and not disabled, and once the switch is on another member sees the address.
  - The runner exits 1 on the Functional test because of one "Unsilenced deprecation notice", an `explode()` null raised during Open Social's install in setUp. The RED run shows the same notice, so it is not from this plan.
- **After the two fixes:** `SiteTermsTest` 12 tests, 102 assertions, OK.
- **Mutation checks.** Each was restored afterwards, and each was caught by the named test:

  | Mutation | Failing test |
  |---|---|
  | Helper writes TRUE | `testInstallHidesEmailSiteWide` |
  | Call removed from `localnodes_platform_install()` | `testInstallHookCallsTheHelper` |
  | `#required` FALSE | the form test and the submit test |
  | Box pre-ticked | the form test and the submit test |
  | `#default_value` FALSE | `testSubmitWithoutConsentFails` |
  | Footer link removed | `testFooterLinksTheTerms` |
  | Admin gate removed | `testAdminCreateFormHasNoConsentBox` |

- **Full module suite:** `scripts/run-phpunit.sh html/modules/custom/localnodes_platform/tests`. Result: OK, 188 tests and 4495 assertions. That is the 173 baseline plus SiteTermsTest's 12 and the Kernel ProfileEmailPrivacyTest's 3. The run is in sidecar mode, which excludes `@group phase22_functional`, so the Functional test is not counted here. The runner exits 1 only because of the 36 known `explode()` deprecation notices from the email tests, the same count as the baseline. None of them comes from this plan's tests.
- **Copy check:** `node scripts/check_copy_rules.mjs` found 80 files, 437 strings, 0 findings, exit 0.
- **Playwright:** `LN_BASE_URL=https://fresh3-p23.ddev.site LN_BROWSER_CHANNEL=chromium npx --no-install playwright test -c tests/a11y/playwright.config.ts terms.spec.ts --project=anonymous` gave 3 passed and "server-side AI calls during the run: []".

## Accessibility results (axe-core, WCAG 2.2 AA)

| File | Scope | Violations | Serious or critical | Passes |
|---|---|---|---|---|
| `a11y/axe-terms-default.json` | `.localnodes-site-terms`, `.ln-site-footer` | 0 | 0 | 13 |
| `a11y/axe-register-default.json` | `#user-register-form` | 0 | 0 | 14 |
| `a11y/axe-register-consent-error.json` | `#user-register-form`, the error summary | 0 | 0 | 17 (1 incomplete) |

**Scoping, as in 22-11 and 23-13.** I ran an unscoped axe pass once on each of the three states. Each reported exactly one violation, `listitem` (serious), on `.main.nav[role="navigation"] > li:nth-child(1)`, `.profile` and `.expanded`. This is socialblue's main navigation, which every page of the site shares and which has been known since 22-11. It is the theme's, not this plan's, and I did not fix it.

## Live checks on the lane

The lane DB predates this plan, so I set the email setting once with `drush cset social_profile.settings social_profile_show_email 0`. I did not reinstall.

- **Email privacy.** I used a fresh `drush uli` cookie for member uid 4.
  - `/user/3/information`: 200, and the address appears 0 times. Before the change it appeared twice.
  - As admin, the address appears.
  - On uid 4's `/user/4/edit`, "Show my email on my profile" has no `checked` and no `disabled`.
- **`/terms` as anonymous:**
  - 200, with `<title>Site Terms | …`;
  - one h1 and the six h2s;
  - "Draft for review, November 8, 2026";
  - the footer reads `… Open source · Site terms`.
- **Register form:**
  - The box sits between the name field and "Have an account already?", and the button comes after it.
  - A submit with a new name and email but no tick gives one error, and the summary link to `#edit-terms-consent` reads "I agree to the site terms".
  - The input has `aria-describedby="edit-terms-consent--error-message"`.
  - No account was created.

## Deviations from Plan

**1. [Orchestrator ruling, 2026-11-08, bullet 2 (a)] Members' email hidden at install.**
- **What changed:** this was not in the original plan. `localnodes_platform_install()` sets `social_profile_show_email` to FALSE. Before this, Open Social showed every member's address to every other member and locked each member's own switch on, which contradicted the terms' personal-data bullet.
- **Where:**
  - `localnodes_platform.install` (`_localnodes_platform_hide_profile_email()`);
  - the Kernel and Functional `ProfileEmailPrivacyTest`.
- **What stays:** members keep their own switch, now unlocked and off by default.
- **No update hook:** the demo instances are redeployed fresh.
- **Commits:** `ea9442c`, `242fc48`.

**2. [Copy, orchestrator answer, 2026-11-08] Six sections, not five.**
- The UI-SPEC gained "Your personal data", with four bullets, after "The AI assistant".
- The plan's "how personal data is handled" is covered by that section.
- TA-2's privacy sentence is about the sign-up site (Upstash, Stripe), so it is not on `/terms`.
- The title is "Site Terms" (the UI-SPEC's Title Case), not the plan's "Site terms".

**3. [Rule 3, blocking] Files not in `files_modified`.**
- `src/Form/TermsConsent.php` holds the trusted `#pre_render` callback, plus the after-build step and the last validator.
- `css/localnodes-site-terms.css` and the `site_terms` library give the 72ch width.
- `js/register-error-focus.js` and the `register_error_focus` library move focus.
- `LocalNodesFooterBlock.php` and `localnodes-footer.html.twig` are where the footer link lives.
- The three axe JSON files.
- Per the plan's key link, the register form alter itself is in `localnodes_platform.module` (`grep -c terms_consent` = 2).

**4. [Rule 1, bug] `#default_value` FALSE passed `#required` on a programmatic submit.**
- Core's `FormValidator` treats only `0` as an empty checkbox.
- Fixed to `0` before the first GREEN commit, and pinned by a mutation check.

**5. [Rule 1, bug] The consent error vanished when Open Social cleared the errors.**
- See "Two fixes" above (`6c4f523`, `7649a4f`).
- The plan's "consent error after an empty submit" state could not show the consent error without this fix.

**6. [Rule 2, UI-SPEC accessibility row] aria-describedby and focus on the error summary.**
- Neither existed for this form.
- RED and GREEN pairs: `17e6b86` and `4463cc8`; `7433128` and `56b716e`.

**7. [Rule 2] No consent box on the admin's Add user form.**
- `user_register_form` is also `/admin/people/create`.
- Gated on `administer_users` and tested.

**8. [Test fix inside GREEN `242fc48`]** The order checks in `SiteTermsTest` used `compareDocumentPosition()`, which PHP's DOM here does not have. They now use XPath `following::`. The assertions are unchanged.

**Lane state:**
- For the Playwright run, a gitignored `html/sites/default/settings.local.php` held the two a11y guard settings.
- Afterwards I uninstalled `localnodes_a11y_ai_guard` and deleted the file, as 23-13 did.
- The a11y personas from `seed.php` stay, as after 23-13.
- `social_profile_show_email` stays FALSE on the lane, which matches a fresh install now.

### Shared main

23-17 committed four times (`b61141d`, `5fe85cf`, `cca52d4`, `f7155d0`) on the same local main while this plan ran. Those commits touched only `scripts/ops/capacity-push.sh`, its test, its SUMMARY and the ROADMAP. There was no overlap with this plan's files. This plan's eight commits are `ea9442c`, `242fc48`, `6c4f523`, `7649a4f`, `17e6b86`, `4463cc8`, `7433128` and `56b716e`.

## Known Stubs

None. The version line is meant to be replaced: 23-23 replaces "Draft for review" after the lawyer review.

## Threat Flags

None beyond the plan's threat model.
- `/terms` is a static public page.
- The consent box adds no endpoint.
- The email change narrows what members see.
- T-23-41: the box is required and the version line is shown.
- T-23-75: the site name is autoescaped, and `testSiteNameIsEscaped` checks it.

## Hand-offs

- **23-23 (lawyer review):**
  - The text is `templates/localnodes-site-terms.html.twig`.
  - When the reviewed text lands, change `SiteTermsController::TERMS_CHANGED` and update both pins in `SiteTermsTest`. The test's failure message says which to change.
  - Replacing "Draft for review" also means changing `testTermsTextWordForWord` and the version-line regex in `terms.spec.ts`.
  - (withheld from the public copy: legal advice)
- **T-23-41, not built (question for the orchestrator):** consent is enforced at sign-up, but the version a member agreed to is not stored per account. If the lawyer wants a record, add a submit handler that writes `TERMS_CHANGED` and a timestamp to `user.data`. "We'll ask you to agree to the new version" will also need a re-consent step once a second version exists.
- **The error summary heading:** Open Social's form-wide Inline Form Errors summary reads "1 error has been found:", not 22-UI-SPEC Part 3's "Fix these to continue". It is shared by every Drupal form on the site, so I did not change it here. Focus does land on it.
- **The theme `listitem` violation** on socialblue's main nav is still open as a theme-wide item (see 23-13).
- **23-20 and 23-22:** the dry run should show the consent box at sign-up, and that members don't see each other's email.

## Self-Check: PASSED

All 12 created files exist, and all 8 commits (`ea9442c`, `242fc48`, `6c4f523`, `7649a4f`, `17e6b86`, `4463cc8`, `7433128`, `56b716e`) are on HEAD. Both acceptance greps hold: `terms_consent` appears in `localnodes_platform.module` (count 2), and `Draft for review` appears in the template (count 1).
