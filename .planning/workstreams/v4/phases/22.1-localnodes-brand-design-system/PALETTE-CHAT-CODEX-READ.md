Found **one HIGH in A**. No substantiated finding in B. No files changed.

**A — `22.1-palette-proof` — HIGH — `scripts/tokens/lib/stylesheet_pairs.mjs:599`**

`specificity()` adds all arguments of `:is()`, `:not()` and `:has()`. CSS uses the most specific argument. Nested functions can also be miscounted. [W3C specificity rules](https://www.w3.org/TR/selectors-4/#specificity-rules), checked 2026-11-13.

Concrete failing scenario: a module loaded before the overrides contains this rule on a dark panel, correctly recorded in the partner map:

```css
:is(:focus-visible, :hover) {
  outline: 2px solid var(--ln-color-focus-on-dark) !important;
}
```

The helper returns `[0,2,0]`; the correct specificity is `[0,1,0]`. It therefore incorrectly selects the module’s light ring over the later global `:focus-visible` rule.

Using the branch’s actual token values, the in-memory reproduction produced:

- Gate measurement: light ring on dark panel, **9.19:1 — PASS**.
- Actual cascade: global teal ring on dark panel, **2.72:1 — FAIL**.
- No stale-partner or unmapped-declaration errors.

Current committed selectors do not trigger this scenario, but the new ranking creates a demonstrated false pass.

A minimal patch rejects unsupported selector forms until they can be parsed correctly:

```diff
diff --git a/scripts/tokens/lib/stylesheet_pairs.mjs b/scripts/tokens/lib/stylesheet_pairs.mjs
--- a/scripts/tokens/lib/stylesheet_pairs.mjs
+++ b/scripts/tokens/lib/stylesheet_pairs.mjs
@@ -598,2 +598,6 @@
 export function specificity(selector) {
+  // Reject selector lists and nested functions rather than guessing their rank.
+  if (/:[\w-]+\([^)]*[,(]/.test(selector)) {
+    throw new Error(`unsupported functional selector: ${selector}`);
+  }
   let s = selector.replace(/:(?:not|is|has)\(([^()]*)\)/g, ' $1').replace(/:where\([^()]*\)/g, '');
```

I verified in memory that this patch rejects both reproductions and preserves the pairings and diagnostics for every committed stylesheet. Add a regression asserting rejection through `stylesheetPairings()`; the new simple-selector test misses this case.

The remaining A changes checked out: generated Drupal CSS matches the source exactly; `paper-link` is emitted, used and paired against paper; all four fixtures resolve to 15 distinct theme values; real colour edits remain counted; and removing the mail gap makes new failures fail even when zero Nuxt files changed.

For **B**, the title receives a plain string through normal Twig escaping, the hidden spoken name remains, and the desktop rule stays scoped beneath `.ai-deepchat`. [Twig confirms HTML escaping protects quoted attribute values](https://twig.symfony.com/doc/3.x/filters/escape.html), checked 2026-11-13.

Could not check: live Drupal rendering, browser layout/tooltips, the full palette proof, or the file-writing test suites. The existing assumption that overrides win specificity ties remains a limitation where a stylesheet loads later.

Open HIGH findings: 1
VERDICT A: HOLD
VERDICT B: MERGE