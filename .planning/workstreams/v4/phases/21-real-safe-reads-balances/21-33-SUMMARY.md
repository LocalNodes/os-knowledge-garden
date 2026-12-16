---
phase: 21-real-safe-reads-balances
plan: 33
subsystem: safe_smart_accounts
tags: [brick-math, bigdecimal, value-object, amounts, composer, tdd, phpunit-unit]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-01: branch 21-real-reads in repos/safe_smart_accounts; 21-03: brick/math 0.17.2 as a runtime package in the fresh3 lock"
provides:
  - "Drupal\\safe_smart_accounts\\Value\\TokenAmount: fromRaw, parse, raw, decimals, symbol, isZero, compareTo, amount, format"
  - "parse() refusal codes as class constants: EMPTY 1, NOT_NUMBER 2, NOT_POSITIVE 3, TOO_MANY_DECIMALS 4 (21-19 / 21-23 map them to the T5 copy)"
  - "safe_smart_accounts composer.json requires brick/math ^0.17 || ^1.0 and kornrunner/keccak ^1.0 (D-11), before 21-04 uses them"
affects: [21-04, 21-09, 21-10, 21-19, 21-20, 21-23, 21-32]

actuals:
  tokens: 4300       # chars/4 over git diff d27aec9..d6add54 in repos/safe_smart_accounts (17247 chars)
  tasks: 2
  commits: 4         # MEASURED in repos/safe_smart_accounts: git rev-list --count d27aec9..HEAD
plan_head_before: d27aec907e34e9ad0468d15dae82777cfcb0cfe3   # repos/safe_smart_accounts (the code repo); fresh3 gets only the docs commit
plan_head_after: d6add54d713907e42ba5bd2c825e2b0178649e0b    # repos/safe_smart_accounts 21-real-reads

tech-stack:
  added: []
  patterns:
    - "Amount display: BigDecimal::ofUnscaledValue(raw, decimals)->toScale(min(decimals, maxFraction), RoundingMode::Down)->strippedOfTrailingZeros(), then comma grouping of the integer part with strrev/str_split"
    - "Typed amount: trim, /\\A(-?)([0-9]+)(?:\\.([0-9]+))?\\z/, fraction length vs decimals, BigDecimal::of -> multipliedBy(10^decimals) -> toBigInteger"
    - "RED evidence for PHPUnit: --log-junit into the project dir, record passed to gsd-tools check tdd-red-evidence; target named by its JUnit dotted identity"

key-files:
  created:
    - repos/safe_smart_accounts/src/Value/TokenAmount.php
    - repos/safe_smart_accounts/tests/src/Unit/Value/TokenAmountTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-33-task1-red.json
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-33-task1-red.xml
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-33-task1-red-console.txt
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-33-task2-red.json
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-33-task2-red.xml
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-33-task2-red-console.txt
  modified:
    - repos/safe_smart_accounts/composer.json

key-decisions:
  - "parse() matches an optional leading minus so '-1' and '-0.5' are refused as NOT_POSITIVE (3), as the plan's behavior asks; the plan's literal regex ^\\d+(\\.\\d+)?$ would have made them NOT_NUMBER (2). Check order: EMPTY, NOT_NUMBER, negative -> NOT_POSITIVE, TOO_MANY_DECIMALS, zero -> NOT_POSITIVE"
  - "Fraction digits are counted literally, so '1.50' on a 1-decimal token is TOO_MANY_DECIMALS, matching the copy 'Use up to ‹decimals› digits after the decimal point.'"
  - "fromRaw refuses a negative raw value and a non-integer string with \\InvalidArgumentException (brick's MathException is wrapped), so callers see one exception type"
  - "parse() does not cap the result at 2^256-1: no refusal code exists for it in the contract. 21-19 / 21-23 can rely on the balance check or add a code on purpose"

patterns-established:
  - "Every amount shown in Phase 21 goes through TokenAmount::format()/amount(); a positive amount below the display scale reads '< 0.000001 ‹symbol›'"

requirements-completed: [CHAIN-01, CHAIN-03]

coverage:
  - id: D1
    description: "Raw on-chain amounts format exactly with on-chain decimals, no float: 0.52 ETH, 1,250.5 USDC, 0 ETH (real zero), 2^256-1 wei to its exact 60-digit grouped value"
    requirement: CHAIN-03
    verification:
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Value/TokenAmountTest.php#testMaxUint256FormatsExactlyWithoutExponent"
        status: pass
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Value/TokenAmountTest.php#testFractionalEther"
        status: pass
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Value/TokenAmountTest.php#testThousandsGroupingWithSixDecimals"
        status: pass
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Value/TokenAmountTest.php#testRealZero"
        status: pass
    human_judgment: false
  - id: D2
    description: "Display boundary: exactly 0.000001 ETH prints 0.000001 ETH; 1 wei less and 1 wei print < 0.000001 ETH; display rounds down"
    requirement: CHAIN-01
    verification:
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Value/TokenAmountTest.php#testDustNeverReadsAsZero"
        status: pass
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Value/TokenAmountTest.php#testDisplayRoundsDown"
        status: pass
    human_judgment: false
  - id: D3
    description: "parse() gives exact base units or a coded \\InvalidArgumentException (EMPTY 1, NOT_NUMBER 2, NOT_POSITIVE 3, TOO_MANY_DECIMALS 4); input trimmed; compareTo orders raw values and refuses another token"
    requirement: CHAIN-03
    verification:
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Value/TokenAmountTest.php#testParseRefusesWithCode (14 data sets)"
        status: pass
      - kind: unit
        ref: "repos/safe_smart_accounts/tests/src/Unit/Value/TokenAmountTest.php#testCompareTo"
        status: pass
      - kind: other
        ref: "bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit/Value/TokenAmountTest.php -> OK (30 tests, 59 assertions), exit 0"
        status: pass
    human_judgment: false
  - id: D4
    description: "No float or number_format path in TokenAmount"
    requirement: CHAIN-03
    verification:
      - kind: other
        ref: "! grep -nE \"number_format|\\(float\\)|floatval\\(|/ ?1e18\" repos/safe_smart_accounts/src/Value/TokenAmount.php -> no lines"
        status: pass
    human_judgment: false
  - id: D5
    description: "Module composer.json requires brick/math ^0.17 || ^1.0 and kornrunner/keccak ^1.0, every other key unchanged"
    requirement: CHAIN-01
    verification:
      - kind: other
        ref: "jq -e '.require[\"brick/math\"] == \"^0.17 || ^1.0\" and .require[\"kornrunner/keccak\"] == \"^1.0\"' repos/safe_smart_accounts/composer.json -> true"
        status: pass
    human_judgment: false

duration: 11min
completed: 2026-11-05
status: complete
---

# Phase 21 Plan 33: TokenAmount and module runtime requirements Summary

**`Value\TokenAmount` turns uint256 base units into exact display text with brick/math (0.52 ETH, 1,250.5 USDC, every digit of 2^256-1, "< 0.000001 ETH" for dust, never 0). It also parses typed amounts into exact base units or refuses them with codes 1 to 4. safe_smart_accounts now declares brick/math and kornrunner/keccak itself (D-11).**

## Performance

- **Duration:** about 11 min
- **Started:** 2026-11-05T13:28Z
- **Completed:** 2026-11-05T13:39Z
- **Tasks:** 2 of 2 (Task 1 tracer, Task 2 auto; both TDD)
- **Files:** 2 created and 1 modified in repos/safe_smart_accounts; 6 RED evidence files in fresh3

## Accomplishments

- `TokenAmount::fromRaw()` takes a BigInteger or an integer string and decimals from 0 to 77. It refuses decimals of 78 or -1, a negative raw value and a non-integer string, each with `\InvalidArgumentException`.
- `amount()` / `format()` use `ofUnscaledValue` → `toScale(min(decimals, maxFraction), RoundingMode::Down)` → `strippedOfTrailingZeros`, then group thousands on the integer part with string operations. A positive amount that scales to zero prints `< 0.000001`.
- `parse()` trims the input and accepts only ASCII digits with an optional fraction. It refuses: an empty input with EMPTY (1); text, exponents, separators, a bare dot or non-ASCII digits with NOT_NUMBER (2); zero and negatives with NOT_POSITIVE (3); more fraction digits than decimals with TOO_MANY_DECIMALS (4).
- `compareTo()` compares the raw BigIntegers and refuses a different symbol or different decimals.
- In `composer.json` `require`: `"brick/math": "^0.17 || ^1.0"` and `"kornrunner/keccak": "^1.0"`. The `extra` version block is unchanged; 21-32 removes it (D-20a). Nothing was installed: both packages are already in the fresh3 lock.

## Task Commits

In repos/safe_smart_accounts, branch `21-real-reads`. Not pushed, no tag (D-10).

1. **Task 1 RED:** `00a6e3a` test: TokenAmount display cases (21-33)
2. **Task 1 GREEN:** `8b83b69` feat: TokenAmount and runtime requirements (D-11, 21-33)
3. **Task 2 RED:** `d80f348` test: TokenAmount parse cases (21-33)
4. **Task 2 GREEN:** `d6add54` feat: TokenAmount parse and compare (21-33)

No REFACTOR commit. The phpcs docblock fixes went into the Task 2 GREEN commit.

## TDD Gate Compliance

Each RED was recorded from the real run with `--log-junit` and passed to `gsd-tools check tdd-red-evidence`, which returned `RED_EVIDENCE_OK` (`target_test_failed`) before any production edit. The records, JUnit XML and console output are in `tdd-red/`.

| Task | RED target | What failed | Semantic assessment |
|------|-----------|-------------|---------------------|
| 1 | `TokenAmountTest#testDecimalsOutOfRangeAreRefused with data set "minus one"` | 9 of 9. 3 failures (`<failure>`): both decimals rows and the negative-raw test failed on `expectException` (expected `InvalidArgumentException`, got `Error: Class … TokenAmount not found`). 6 errors (`<error>`): the display tests failed at the first call into the missing class. | Setup completed. The refusal contract failed on its assertion. The display tests failed because the class didn't exist yet, which is the RED the plan names ("it fails (no class)"). There was no syntax, fixture or unrelated failure. |
| 2 | `TokenAmountTest#testParseRefusesBadDecimals` | 21 of 30. The 9 Task 1 tests passed. 3 failures (`expectException` got `Error: undefined method parse()/compareTo()`), 18 errors (17 undefined `parse()`, 1 undefined constant `EMPTY`). | The class loads and the display tests pass. Every new case failed only because the planned API was missing. |

Classifier note (Task 1): the first classification used the target `Drupal\Tests\…\TokenAmountTest` (backslash FQCN) and returned `INVALID_RED / no_target_test_failure`, because JUnit identities are dotted (`Drupal.Tests.….TokenAmountTest`). Only `targetTest` was renamed; the report is from the same single run and was not re-executed. The simple class name and the exact method identity both returned `RED_EVIDENCE_OK`. Like other PHPUnit runs, the classifier counts `<error>` as failed, so the split above is the honest reading.

The plan's commit messages (`test: … (21-33)` / `feat: … (21-33)`) follow the module repo's convention, not `test(21-33):`. The orchestrator's gate grep for `^test\(21-33\):` will therefore not match. RED preceded GREEN for both tasks (00a6e3a before 8b83b69, d80f348 before d6add54).

Tracer gate (Task 1): no `gate` attribute, auto mode off, `human_verify_mode` at the default end-of-phase, automated-only verify. Both `<verify>` commands were re-run after the GREEN commit (OK 9 tests, exit 0; jq `true`), so the plan expanded to Task 2 with no checkpoint.

## Verification

| Check | Result |
|-------|--------|
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit/Value/TokenAmountTest.php` | `OK (30 tests, 59 assertions)`, exit 0 (≥ 6 after Task 1: 9; ≥ 11 after Task 2: 30) |
| `jq -e '.require["brick/math"] == "^0.17 \|\| ^1.0" and .require["kornrunner/keccak"] == "^1.0"' repos/safe_smart_accounts/composer.json` | `true` |
| `grep -c "ofUnscaledValue" repos/safe_smart_accounts/src/Value/TokenAmount.php` | 1 |
| `! grep -nE "number_format\|\(float\)\|floatval\(\|/ ?1e18" repos/safe_smart_accounts/src/Value/TokenAmount.php` | no lines (this is `grep -E`, so BSD grep reads the `\|` alternation as intended; no adjustment needed) |
| `phpcs --standard=Drupal,DrupalPractice` on both files (in the webserver image) | clean |

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] The plan's regex can't produce code 3 for '-1'**
- **Found during:** Task 2
- **Issue:** `^\d+(\.\d+)?$` rejects `-1` as NOT_NUMBER (2), but the plan's behavior says `parse('-1')` gives code 3.
- **Fix:** match an optional leading `-` and refuse any negative as NOT_POSITIVE before the decimals check. This also stops `-0.0000001` from reaching `toBigInteger()` and throwing `RoundingNecessaryException`. The regex uses `[0-9]` with `\A…\z`, so non-ASCII digits and a trailing newline are refused.
- **Files modified:** repos/safe_smart_accounts/src/Value/TokenAmount.php
- **Commit:** d6add54

**2. [Rule 2 - Missing critical] fromRaw validates the raw value**
- **Found during:** Task 1
- **Issue:** the contract doesn't say what happens with a negative or non-integer raw value. brick throws its own `MathException` for a non-integer string.
- **Fix:** a negative raw value is refused, and brick's exception is wrapped in `\InvalidArgumentException`. `testNegativeRawIsRefused` pins this.
- **Commit:** 8b83b69

**3. [Rule 3 - Blocking] The docblock wording tripped the plan's float grep gate**
- **Found during:** Task 2 verify
- **Issue:** the class docblock said "number_format()", so the gate printed a line.
- **Fix:** it now says "PHP's number formatting". The gate is clean and still checks the same thing.
- **Commit:** d6add54

**Total deviations:** 3 auto-fixed (1 bug, 1 missing validation, 1 blocking). **Impact:** the public contract matches the plan's interfaces block. The extra tests (exponent, separators, bare dots, non-ASCII digits, round-down, max-uint compare) add cover; they don't change behavior.

## Issues Encountered

- One PHPUnit run, the exit-code re-check right after Task 1 GREEN, started without the slot check in that shell call. It came seconds after a run that had passed the check, and it was a sub-second Unit run. Every other run passed the slot check first.
- Host `php -l` is broken (Homebrew libaspell). Syntax was proven by the PHPUnit and phpcs runs in the webserver image.

## Orchestrator Rules Honored

- STATE.md not edited, and no `state.*` verb was run (the workflow's state steps were skipped on purpose).
- Nothing under repos/siwe_login was touched. Nothing was pushed or tagged. DDEV was not touched.
- fresh3 files were committed by explicit pathspec only. ROADMAP.md: only the Phase 21 hunk was committed.

## Next Phase Readiness

Ready for 21-04 (AbiDecoder and Address can now `use` brick/math and kornrunner/keccak, both declared by the module).

## Self-Check: PASSED

- Files: TokenAmount.php, TokenAmountTest.php and this SUMMARY exist.
- Commits: 00a6e3a, 8b83b69, d80f348 and d6add54 are ancestors of repos/safe_smart_accounts HEAD (21-real-reads). That clone is clean, and origin/1.0.x is still 9cb8e81.
