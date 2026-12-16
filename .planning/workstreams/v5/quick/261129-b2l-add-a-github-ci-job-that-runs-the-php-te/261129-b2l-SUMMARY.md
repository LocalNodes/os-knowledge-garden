---
phase: quick-261129-b2l
plan: 01
subsystem: ci
tags: [github-actions, phpunit, sharding]
status: complete
commits: 3
plan_head_before: 1b7e0307ad631e043fe34f68ae4bc824798836e3
plan_head_after: c8264aacc
key-files:
  created:
    - scripts/tests/php-tests-workflow.test.sh
  modified:
    - .github/workflows/build-image.yml
    - scripts/tests/phase22-evals-gate.test.sh
    - docs/hosting/UPDATES.md
---

# Quick 261129-b2l: php-tests CI job

A php-tests matrix job (1 unit, 4 kernel, 8 functional shards, fail-fast off) now runs `php.sh --direct` in build-image.yml; the build job needs `[phase22-evals, php-tests]`.

## Commits
- 1310dfec7 ci: run the PHP unit tests before the image build
- d6a264a54 ci: run the kernel and functional PHP tests in shards
- c8264aacc ci: check that the PHP test shards cover each test once

## Checks
- YAML parse: ok (actionlint not installed).
- Shard check on the real workflow: 6 ok, 0 not ok. Three planted copies, 3 of 3 caught: functional 8/8 removed (union check fails), kernel 2/4 doubled (two-shards check fails), unit entry removed (union check the only failure).
- Gate test: 56 ok; mutation (needs line without phase22-evals) made "the build needs the gate job" fail, workflow restored byte-identical.
- php.sh self-test: all checks passed. Direct unit run of shard 1/40: green, report path printed.
- Web server probe (php -S with .ht.router.php, port 18187): answered, process stopped, none left.
- Shard sizes: kernel 44/45/45/45, functional 16 then seven 17.
- Word scan of added lines: 0.

## Deviations
- The acceptance grep for the run line (`...--shard "$PHP_TESTS_SHARD"$` as a regex) prints 0 because `$` in the pattern acts as an anchor; the same line matches with `grep -F` (count 1). The line is as the plan specifies.
- The shard check also uses uniq, sed, tr, seq, wc and head besides the tools the plan names; it needs no YAML library or vendor.

## Not provable before the first GitHub run
Functional shard duration at one call at a time (120 minutes is a guess); the MariaDB health check and empty-image conditional service on the real runner; whether the added PHP extensions are all a functional test needs; the background web server surviving past its step.

## Self-Check: PASSED
