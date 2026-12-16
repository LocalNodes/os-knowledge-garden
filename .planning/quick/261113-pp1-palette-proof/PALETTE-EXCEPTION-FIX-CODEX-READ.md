**PARTLY.** The original literal and media-query repaints now fail. Two plausible same-stylesheet bypasses remain.

For both HIGH cases below, appending the snippet to `ln-app-look.css` at `4a45ddd9` leaves the full gate at **exit 0**, reporting `PASS (424 OK, 3 EXCLUDED)`. It still measures `#ffc142` against `#09090b` at **12.28:1**; CSS instead selects `#09090b`, giving **1:1**.

1. **HIGH — Nested declarations disappear from the rule count.**  
   The check at `stylesheet_pairs.mjs:847` trusts `parseRules()`, which discards an enclosing selector when its body contains only a nested conditional:

   ```css
   .socialblue--sky .search-take-over :focus-visible {
     @supports (display: grid) {
       outline-color: #09090b !important;
     }
   }
   ```

   The conditional’s declarations apply to the exact parent selector. The parser drops the `@supports` body and then drops the empty parent, leaving only the original rule visible to the gate. Nested `@media`, `@layer`, and `&` variants also passed. This is ordinary responsive/theme syntax. [W3C nesting rules, checked 2026-11-14](https://www.w3.org/TR/css-nesting-1/#conditionals).

   **Proposed patch:** Preserve every enclosing style rule and associate nested conditional declarations with its selector. Until that is supported, make nesting under a painted-ring selector stale. Add the example above as an exit-1 regression test.

2. **HIGH — A standalone at-rule hides the next exact-selector rule.**  
   Append:

   ```css
   @layer defaults;
   .socialblue--sky .search-take-over :focus-visible {
     outline-color: #09090b !important;
   }
   ```

   `parseRules()` never terminates the standalone at-rule at its semicolon. It reads the next selector as `@layer defaults; .socialblue--sky …`, then discards it because it starts with `@`. The browser treats these as separate rules; the repaint remains unlayered and wins by source order. Standalone layer declarations are valid theme syntax. [W3C layer statements, checked 2026-11-14](https://www.w3.org/TR/css-cascade-5/#layer-empty).

   **Proposed patch:** Consume statement at-rules separately and reset the rule prelude at their terminating semicolon, respecting strings and nesting. Add this exact append as another exit-1 test.

3. **MEDIUM — Equivalent CSS identifier spellings escape comparison.**  
   Appending `.socialblue--sky .search-take-over :FOCUS-VISIBLE { outline-color: #09090b !important; }` also exits 0. Selector normalization collapses whitespace but preserves pseudo-class case, although pseudo-class names are case-insensitive. [W3C selectors, checked 2026-11-14](https://www.w3.org/TR/selectors-4/#pseudo-classes).

   Adding `outline-\63 olor: #09090b !important;` inside the original rule likewise passes: browsers decode it as `outline-color`, while the property filter ignores the escaped spelling. [W3C CSS syntax, checked 2026-11-14](https://www.w3.org/TR/css-syntax-3/#escaping).

   **Proposed patch:** Decode CSS identifiers and normalize pseudo-class names before comparison, preserving class-name case. These spellings are less likely in hand-written theme CSS, hence MEDIUM.

Validation used the specified Git directory and commit snapshots, with fixture writes redirected to memory. All **34 stylesheet-test bodies passed** at `4a45ddd9`; both new test bodies **failed at `439aab98` and passed after the fix**.

Ordinary selector whitespace, property case/whitespace, comments, selector lists, and exact-selector rules inside nested grouping blocks were rejected correctly. A custom-property colour indirection was rejected; no supported repaint was established from vendor-prefix probes.

I could not check computed styles in a live browser or Drupal site, or run the disk-writing test runner unchanged. Browser outcomes above follow the cited CSS rules. No files changed.

Open HIGH findings: 2
VERDICT: HOLD