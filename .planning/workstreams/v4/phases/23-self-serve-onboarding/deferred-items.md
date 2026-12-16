# Phase 23 deferred items

Out-of-scope findings logged by executors. Not fixed by the plan that found them.

## Found during 23-27 (2026-11-08)

- **compose-env.test.sh is red on hub-main: 87 passed, 1 failed.** The failing check is
  `FAIL - SPONSOR_RELAYER_LOW_BALANCE_WEI (read by settings.php/localnodes_platform.install) is not in opensocial.environment`.
  Cause: `d67a8d5` (feat(25-10)) made `html/sites/default/settings.php` read
  `SPONSOR_RELAYER_LOW_BALANCE_WEI` with `getenv()`, but `docker-compose.yaml` does not pass it
  through to the opensocial container. It was red before 23-27's first commit (base `73b8764`).
  23-27 does not touch settings.php or the sponsor relayer, so it did not fix it. Owner: Phase 25
  (25-10 or a follow-up). The orchestrator's quoted baseline of 85 passed is out of date.

## Found during 23-19 (2026-11-08)

- **The primary button's hover colour fails text contrast (axe color-contrast, serious).** With the
  mouse over a primary button, Nuxt UI's solid primary variant uses `hover:bg-primary/75`, which on
  white gives `#5191ae` behind white text: 3.49:1, under the 4.5:1 that WCAG 1.4.3 asks of 16px text.
  axe flagged it on `/onboarding` after a mouse click on "Continue to card details"
  (`a11y/23-19-hover-axe-onboarding-error-summary.json` and `...-checkout-could-not-start.json`); with
  the mouse moved away the same states have no finding. It is the app-wide theme, not the form: every
  primary button on the sign-up site (the 23-28 invite pages too) does the same. Fix belongs in
  `app/app.config.ts` (a button hover such as `ln-brand-800`, already in the token file), which is a
  22.1 theme decision, so it is not changed here. Owner: 23-29 findings table, or the orchestrator.

## Found during 23-29 (2026-11-08)

- **Phase 22's importer forms have the same unnamed-error gap 23-29 fixed on the report form.**
  The screen-reader proxy's tree for 22's S3 error state (`22-…/a11y/sr-S3-error.yml`) shows
  `textbox "Page addresses" [invalid]` with the message printed next to it but not in its
  description: socialbase's form-element template prints the message in a div with no id. 23-29
  fixed it for the report form with `ReportProblemForm::describeError()` (the same pattern as
  23-26's `TermsConsent::preRender()`). The importer forms (upload, web, refresh) are Phase 22
  screens, so they are not changed here. A theme-level fix (an id on socialbase's error div and
  aria-describedby on every field with an error) would cover every form. Owner: the orchestrator
  (a Phase 22 follow-up or a 22.1 theme todo).
- **Two error summaries on Drupal forms.** After a failed submit, core's inline_form_errors status
  message ("Error message", "N errors have been found: …") sits above the form's own "Fix these to
  continue" summary, on the report form, the register form and Phase 22's importer forms. Focus goes
  to "Fix these to continue", so a screen reader hears that one first; the core one is read in browse
  mode. Not a WCAG failure; recorded in 23-A11Y-EVIDENCE.md for the deferred human pass.
- **Phase 22's error summary carries `aria-labelledby` on a plain div.** axe lists it as
  `aria-prohibited-attr` "incomplete" on the report form's error state
  (`a11y/axe-report-error.json`): the shared `.localnodes-import-error-summary` from
  `ImportFormTrait`. The summary takes focus and its text is read, so nothing is lost; a
  `role="group"` (or no label) would settle it. Phase 22's component, so not changed here.

- **`provision-instance.yml` trusts a caller-chosen `callback_url` (found 2026-11-09, during
  the 23-36 review fix).** Same shape as 23-REVIEWS.md item 1: any https base URL passes
  (line 113), and the workflow sends the per-provision bearer there (manifest, ack, ready and
  failed callbacks), fetches the site's manifest from it, and writes it into the site as
  `PROVISION_CALLBACK_URL`. It creates rather than deletes, so it was left out of the item 1
  fix; pin it to the same `SIGNUP_ORIGIN` (and extend the contract test to github.ts:37) in
  23-43 or a follow-up.

- **The lane `fresh3-p23` runs an old vendor (found 2026-11-09, 23-43 Task 5).** The installed
  `drupal/ai` is 1.4.11 with no `drupal/ai_search`, while `composer.lock` asks for `drupal/ai`
  1.5.2 plus the standalone `drupal/ai_search` 1.3.0-alpha6 (the 22.2 lock changes were never
  installed here). The full `localnodes_platform/tests` run gives 77 errors in `CommunitySeedTest`,
  `OnlineOnlyCommunityTest`, `SolrIndexDirectlyTest` and `TopicTypesCommandTest`
  (`ai_search_install()` undefined at `GroupAccessKernelTestBase.php:141`) until `composer install`
  runs in the lane. Not a code defect; no composer change was made.
