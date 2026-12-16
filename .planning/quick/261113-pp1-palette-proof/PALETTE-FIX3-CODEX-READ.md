**HOLD: two HIGH findings remain.** Both accept plausible theme selectors and overstate their specificity.

Reviewed `85eae6e6` using the requested Git directory. No files changed.

1. **HIGH — attribute contents are skipped without validation.**  
   `stylesheet_pairs.mjs:628`, `attribute()` accepts:
   ```css
   :is(.button[href=#main-content], :focus-visible)
   ```
   Returned: **`[0,2,0]`**. Correct: **`[0,1,0]`**. The unquoted hash value invalidates the first argument; the forgiving list discards it. Invalid flags also reproduce this: `:is(.button[href="/user" q], :focus-visible)`. Attribute values must be identifiers or strings, and modifiers must be `i` or `s`. [Selectors grammar, checked 2026-11-14](https://www.w3.org/TR/selectors-4/#grammar).

   **Patch:** validate a closed attribute grammar—name, optional matcher/value, optional valid flag—and throw on anything else. Add both cases as regressions.

2. **HIGH — unknown or incomplete pseudo-classes count toward the maximum.**  
   `stylesheet_pairs.mjs:673` accepts every nonfunctional pseudo-class name:
   ```css
   :is(.button:focus-visble, :focus-visible)
   ```
   Returned: **`[0,2,0]`**. Correct: **`[0,1,0]`**. The typo invalidates the first argument. Bare functional names such as `.button:has` reproduce it too. Unsupported pseudo-classes invalidate their selector, and invalid forgiving-list arguments contribute nothing. [Invalid selectors](https://www.w3.org/TR/selectors-4/#invalid), [forgiving lists](https://www.w3.org/TR/selectors-4/#forgiving-selector), checked 2026-11-14.

   **Patch:** allowlist supported nonfunctional pseudo-classes; throw for unknown names and functional names missing arguments.

   For both HIGH findings, I reproduced `stylesheetPairings()` measuring `focus-on-dark` instead of keeping the global `focus` ring. Their actual specificity ties the global rule; the scanner incorrectly declares them more specific.

3. **MEDIUM — JavaScript whitespace accepts characters CSS does not.**  
   `stylesheet_pairs.mjs:619` uses `\s`. For `:is(.a<U+000B>b, :focus-visible)`, where `<U+000B>` is an actual vertical tab, returned specificity is **`[0,1,1]`**; correct is **`[0,1,0]`**, after discarding the invalid first argument. This requires an unusual control character. [CSS whitespace definition, checked 2026-11-14](https://www.w3.org/TR/css-syntax-3/#whitespace).

   **Patch:** use CSS whitespace explicitly and reject unsupported characters before `norm()` can convert them into spaces. Apply this to trimming too.

Earlier findings:

| Earlier issue | Status |
|---|---|
| Attribute contents read as selectors | **FIXED** — counted once |
| Escaped punctuation read as pseudo-classes | **FIXED** — throws |
| Invalid forgiving-list arguments raising the maximum | **PARTLY** — pseudo-elements throw; findings 1–2 remain |
| Quoted `)` and escaped quotes breaking scanning | **FIXED** — quoted `)` works; escapes throw |
| Legacy and functional pseudo-elements overcounting | **FIXED** — throws, including uppercase `:BEFORE` |
| Unsupported functions | **FIXED** — throws |
| Comments | **FIXED** — direct scanner call throws |

Other requested probes behaved safely:

- Valid unquoted attributes and `i`/`s` flags return one attribute count.
- Ordinary whitespace/newlines and uppercase pseudo-class names give correct tuples.
- `:not(#a, .b)` returns `[1,0,0]`.
- Empty `:is()`, leading/trailing combinators outside relative `:has()`, and namespaced universals throw.
- Digit-start identifiers throw; `.-foo` and `.--foo` work. Valid `.--1foo` and non-ASCII identifiers throw conservatively.
- Five nested `:is()` calls preserve `[1,0,0]`; `:has()` inside `:is()` inside `:has()` throws.

The two new unit tests and both new integration tests passed in a memory-only Node harness. Mutating functional specificity to one pseudo-class made the tuple test fail; counting attributes twice made the tuple and integration tests fail. These checks demonstrate that the tests can fail, but they miss the findings above.

I did not run the complete repository suite or browser computed-style checks; browser confirmation is **UNVERIFIED**.

Open HIGH findings: 2
VERDICT: HOLD