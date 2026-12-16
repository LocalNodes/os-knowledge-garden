No HIGH, MEDIUM, or LOW findings in the three commits.

- **Scope:** exclusions use exact `Map` keys. There is no wildcard or prefix matching. The flagged ID represents only the search take-over outline in this snapshot.
- **Failure paths:** a missing twin, unknown twin, non-focus twin, or excluded pair no longer emitted throws `TokenError`. The catch sets `errored`, leading to `process.exitCode = 1`.
- **Failing twin:** its exclusion becomes inactive. The twin prints `FAIL`, increments `failed`, and produces exit code 1. The twin is not itself excluded.
- **Measurement:** the twin measures `semantic.focus-on-dark` against `targets.socialblue.navbar-bg`, the same background as the excluded pair, with an unrounded 3:1 threshold. Its baseline ratio is 12.28; the excluded pair’s is 3.64.
- **Tests:** the accent guard retains all previous assertions and supplies no accent override rules. The separate empty-file test checks the missing-pair error. The new assertions can fail, and “exactly one flagged entry” imports and filters the real `EXCLUDED` list.

Verified the baseline and negative cases using committed sources in a read-only, in-memory harness, including their assigned exit codes. I did not run the original test suite, which creates temporary files, or the browser test. Browser painting was accepted as supplied context. No files changed.

Open HIGH findings: 0
VERDICT: MERGE