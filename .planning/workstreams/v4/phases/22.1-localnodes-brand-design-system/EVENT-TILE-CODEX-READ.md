No HIGH or MEDIUM findings identified in the code diff reviewed at `0b4ab745`.

**LOW — `tests/a11y/event-date-tile.spec.ts:49`: the accessibility assertion checks the label, not the spoken date.**

Cause: `toBeAttached()` succeeds when “Event date” exists anywhere in the card, including hidden content.

Failing scenario: remove `{{ event_date }}` from the template. This browser assertion still passes, although the remaining date tile is hidden from screen readers.

Proposed patch: check the date row’s accessibility snapshot for the label and expected day. Playwright supports this through [`ariaSnapshot()`](https://playwright.dev/docs/api/class-locator#locator-aria-snapshot), checked 2026-11-13.

```diff
diff --git a/tests/a11y/event-date-tile.spec.ts b/tests/a11y/event-date-tile.spec.ts
--- a/tests/a11y/event-date-tile.spec.ts
+++ b/tests/a11y/event-date-tile.spec.ts
@@ -48,2 +48,9 @@
-      // The stock date line stays, with its screen-reader label.
-      await expect(card(page, nid).getByText('Event date', { exact: false }).first()).toBeAttached();
+      // The label and date remain available to screen readers.
+      const dateLine = card(page, nid)
+        .locator('span.sr-only')
+        .filter({ hasText: /^Event date\s*$/ })
+        .locator('..');
+      await expect(dateLine).toHaveCount(1);
+      await expect.poll(() => dateLine.ariaSnapshot()).toContain('Event date');
+      await expect.poll(() => dateLine.ariaSnapshot())
+        .toMatch(new RegExp(`\\b${parts[1]}\\b`));
```

The production code includes `timezone` and `languages:language_interface` cache contexts, preserves event cache dependencies, and escapes tile text through `#plain_text`. Timed events use the viewer’s timezone; all-day events explicitly use UTC. Drupal’s formatter defaults to the interface language, so the weekday and month names are not hard-coded English. [Drupal formatter source](https://api.drupal.org/api/drupal/core%21lib%21Drupal%21Core%21Datetime%21DateFormatter.php/function/DateFormatter%3A%3Aformat/10), checked 2026-11-13.

PHP syntax checks passed for all five changed PHP/module files, and `git diff --check` passed.

Could not check: Drupal kernel or browser execution; live cache reuse across viewers; multilingual and daylight-saving rendering; or independent parity with the stock teaser. Dependencies are absent locally, and upstream teaser retrieval failed. Preservation of inherited visibility labels, access-sensitive output, and behavior outside the app theme therefore remains UNVERIFIED. No files changed.

Open HIGH findings: 0
VERDICT: MERGE