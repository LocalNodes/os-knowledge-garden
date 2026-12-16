**PARTLY** — [`stylesheet_pairs.mjs:617`](/home/dev/Code/localnodes/fresh3-sol2/scripts/tokens/lib/stylesheet_pairs.mjs:617) fixes the reported summation bug: ordinary `:is()`, `:not()` and `:has()` arguments now use their recursive maximum. The resulting function still overestimates valid selectors.

All line numbers below refer to `ded76810`. No files changed. CSS rules were checked against [Selectors Level 4](https://www.w3.org/TR/selectors-4/#specificity-rules) on 2026-11-14.

The three HIGH reproductions share a concrete failure scenario: a module requests `focus-on-dark !important`, followed by the global `:focus-visible` override using `focus !important`. Their real specificity is `(0,1,0)`, so the later global rule wins. In-memory calls through `stylesheetPairings()` instead measured `focus-on-dark`, with no override or import mapping errors. On the committed `text` background, that reports **9.19:1** while the painted `focus` colour would give **2.72:1**, below the gate’s 3:1 requirement.

1. **HIGH — Attribute contents become selector tokens.**  
   [`stylesheet_pairs.mjs:630`](/home/dev/Code/localnodes/fresh3-sol2/scripts/tokens/lib/stylesheet_pairs.mjs:630)

   `:is([href="#main-content"], :focus-visible)` returns **`(1,1,0)`**, rather than `(0,1,0)`. The ID regex runs inside the quoted attribute value. This is a plausible theme rule grouping a skip link with focused controls.

   A second example, `:is([data-x="].a.b"], :focus-visible)`, returns `(0,3,0)`: the attribute regex stops at the quoted `]`, exposing string contents.

   **Proposed patch:** consume each complete attribute selector, respecting strings and escapes, and count it exactly once before examining other tokens.

2. **HIGH — Escaped punctuation becomes additional selectors.**  
   [`stylesheet_pairs.mjs:632`](/home/dev/Code/localnodes/fresh3-sol2/scripts/tokens/lib/stylesheet_pairs.mjs:632)

   `:is(.focus\:ring, :focus-visible)` returns **`(0,2,0)`**, rather than `(0,1,0)`. The escaped colon belongs to one utility class; the regex counts another pseudo-class. A Drupal theme grouping a utility class with keyboard focus therefore reaches the false-pass scenario above.

   **Proposed patch:** tokenize CSS identifiers with escape handling, or reject escaped selectors until supported. [CSS escape rules](https://www.w3.org/TR/css-syntax-3/#escaping), checked 2026-11-14.

3. **HIGH — Invalid forgiving-list arguments inflate the maximum.**  
   [`stylesheet_pairs.mjs:617`](/home/dev/Code/localnodes/fresh3-sol2/scripts/tokens/lib/stylesheet_pairs.mjs:617)

   `:is(:focus-visible, .button::before)` returns **`(0,1,1)`**, rather than `(0,1,0)`. Pseudo-elements are forbidden inside `:is()`; its forgiving list discards that argument. A theme author grouping focused controls and button decorations can thus receive a passing measurement for the wrong ring.

   **Proposed patch:** validate arguments before ranking them; discard invalid arguments according to CSS rules, or throw when validity cannot be established. [Forgiving-list rules](https://www.w3.org/TR/selectors-4/#forgiving-selector-list), checked 2026-11-14.

4. **MEDIUM — Parenthesis scanning and comma splitting ignore escapes.**  
   [`stylesheet_pairs.mjs:613`](/home/dev/Code/localnodes/fresh3-sol2/scripts/tokens/lib/stylesheet_pairs.mjs:613), [`stylesheet_pairs.mjs:522`](/home/dev/Code/localnodes/fresh3-sol2/scripts/tokens/lib/stylesheet_pairs.mjs:522)

   `:where([title="Smile :) hello"]):focus-visible` returns `(0,1,1)` instead of `(0,1,0)`: a quoted `)` prematurely closes `:where()`. Likewise, `:is([data-x="x\",.a.b"], :focus-visible)` returns `(0,2,0)` instead of `(0,1,0)` because the escaped quote breaks splitting.

   **Scenario:** selectors targeting generated labels containing punctuation.  
   **Proposed patch:** use one scanner tracking strings, escapes, brackets and parentheses for both operations.

5. **MEDIUM — Pseudo-elements still overcount.**  
   [`stylesheet_pairs.mjs:631`](/home/dev/Code/localnodes/fresh3-sol2/scripts/tokens/lib/stylesheet_pairs.mjs:631)

   `:focus-visible:before` returns `(0,2,0)` instead of `(0,1,1)`. `::part(foo bar):focus-visible` returns `(0,1,2)` instead of `(0,1,1)`. These affect legacy theme decorations and component parts, although I did not establish another false pass through the current global-rule comparison.

   **Proposed patch:** recognize legacy single-colon pseudo-elements and consume functional pseudo-element arguments according to their grammar, or reject them.

6. **LOW — Unsupported-selector handling is incomplete.**  
   [`stylesheet_pairs.mjs:620`](/home/dev/Code/localnodes/fresh3-sol2/scripts/tokens/lib/stylesheet_pairs.mjs:620)

   Lowercase `:nth-child(2 of .a)` throws as claimed. Uppercase `OF` and escaped `of` bypass the check and undercount. `:host(.a)` and `::slotted(span)` also undercount; nesting `&` is accepted without parent context. Conversely, `:lang(en, fr)` throws despite needing only one pseudo-class contribution.

   **Proposed patch:** explicitly support known function grammars and reject unsupported selector-bearing constructs; decode identifiers before testing `of`. [Shadow selector rules](https://drafts.csswg.org/css-shadow-1/), checked 2026-11-14.

7. **LOW — Comments inflate direct helper calls.**  
   [`stylesheet_pairs.mjs:630`](/home/dev/Code/localnodes/fresh3-sol2/scripts/tokens/lib/stylesheet_pairs.mjs:630)

   `specificity(':focus-visible/* #id */')` returns `(1,1,0)`. The current pairing path strips comments upstream, so this did **not** reproduce a gate bypass.

   **Proposed patch:** strip comments lexically or enforce a documented comment-free input contract.

The attribute, escape and legacy pseudo-element weaknesses predate this commit; they remain relevant to the requested check of the resulting function.

The new regression at [`stylesheet_pairs.test.mjs:164`](/home/dev/Code/localnodes/fresh3-sol2/scripts/tokens/tests/stylesheet_pairs.test.mjs:164) **can fail**: I replayed its body using memory-backed fixtures; it passes on `ded76810` and fails at assertion 188 with the parent implementation. However, a mutation counting every `:is()`, `:not()` and `:has()` as one pseudo-class also passes. Add exact tuple assertions and explicit `:has()` coverage.

I did not run the complete suite or browser rendering. CSS expectations were checked by reasoning from the specifications; pairing behaviour was executed in Node with in-memory fixtures.

Open HIGH findings: 3
VERDICT: HOLD