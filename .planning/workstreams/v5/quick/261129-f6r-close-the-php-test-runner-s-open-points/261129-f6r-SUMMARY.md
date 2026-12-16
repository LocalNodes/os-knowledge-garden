---
phase: quick-261129-f6r
plan: 01
subsystem: test-runner
tags: [php-tests, ci, shell]
requires: []
provides:
  - "Browser test files split per method only when PHPUnit's own list matches the scan"
  - "Stop signals reach the tokenizer download, the warm-up and the list calls"
  - "Units named before set-up; a stopped outer run prints its report path"
affects: [scripts/test/php.sh, scripts/test/tests/php.test.sh]
tech-stack:
  added: []
  patterns: ["background-and-wait helper (run_bg) for any child a stop must reach", "stand-in php/curl/docker/ddev in the self-test"]
key-files:
  created: []
  modified:
    - scripts/test/php.sh
    - scripts/test/tests/php.test.sh
decisions:
  - "Selection (--list, --shard) stays a pure file scan; PHPUnit is asked at run time only, in the run's own environment"
  - "A file whose PHPUnit list cannot be had or differs runs whole in every shard that holds a method of it"
metrics:
  duration: "about 16 minutes"
  completed: 2026-11-29
status: complete
actuals:
  tokens: 6320
  tasks: 3
  commits: 3
plan_head_before: 796fb4b86da5bd834b7a376e0a712f8c06a341be
plan_head_after: 783b645c2e3674454c5c9d20fd6f684c777dfb52
---

# Phase quick-261129-f6r Plan 01: Close the PHP test runner's open points Summary

The PHP test runner now splits a browser test file into per-method calls only when PHPUnit's own list for the file holds exactly the methods the scan found, ends its download, warm-up and list calls on a stop signal, names every unit before set-up, and prints the report path when a stopped outer run exits.

Commits (three, each only `scripts/test/php.sh` and `scripts/test/tests/php.test.sh`):

- `974004ab6` The PHP test runner names every unit before its set-up, so a failed warm-up still reports them all
- `2206d9722` A stop signal ends the PHP test runner's vocab download and warm-up, and a stopped outer run prints its report path
- `783b645c2` A browser test file is split only when PHPUnit lists the same methods, and dependent tests stay together

## What changed

**Task 1 (tracer).** The self-test now drives `php.sh --direct` end to end with a stand-in `php` (run, list, warm-up, and the real php for the merge script) and a stand-in `curl`. `register_units` is a bare call right after the pool files and exports, before the tokenizer step. The warm-up's verdict is the one `php -r` call's status: the check that `Assert.php` and `TestCase.php` are non-empty is inside the call, with the repo root passed as `$argv[1]`.

**Task 2.** A `run_bg` helper runs a command in the background and waits for it (bash runs a trap only after a foreground child returns). The tokenizer download runs as `timeout -k 5 <PHP_TEST_VOCAB_TIMEOUT or 120> bash scripts/ci/tiktoken-vocab.sh`; status 124 prints its own warning. The warm-up runs through `run_bg`. `on_stop` signals the running command and waits up to 6 seconds for it. `PHP_TEST_VOCAB_TIMEOUT` is in the usage text and in the `docker exec` environment list. `stop_outer` prints `test-results/php/run-<id>/report.xml`, waits at most 5 seconds for the file, and exits 143.

**Task 3.** Scan rules (files only) keep a browser test file whole when it has `@depends`, a `Depends` attribute (or import), a lone `function` line, a modifier-only line, or `function test...` with no `(`. A test method with no visibility word is listed. After the warm-up and before the pools, `split_check` runs `timeout -k 5 120 php vendor/bin/phpunit -c ... --list-tests <file>` through `run_bg`, one file at a time, and compares the method names (the identifier after the first `::`, which drops a glued data-set label) with the file's full scan set. When the call fails, lists nothing, or the sets differ, the pool line becomes the bare file, the split `.unit` files are removed, the bare file is registered, and one `php.sh: <file> runs whole: <reason>` line is printed. `run_unit` gives a whole browser test file `PHP_TEST_FILE_TIMEOUT` times the larger of the scan's method count and PHPUnit's listed count, with or without `--filter`.

## Choice for the browser test split, and why

Selection stays a pure scan, and PHPUnit is asked only at run time, in the run's own environment:

- Each CI shard job computes the selection on its own. Any input that can differ per job (a listing that fails or times out in one job) changes the greedy split, and a unit could then be in no shard. A file scan cannot differ between jobs.
- Running PHPUnit on the host rewrites `html/sites/simpletest/TestCase.php` with the host's vendor path (core's ClassWriter embeds the PHPUnit path). A DDEV run shares that file through the bind mount, so a host-side `--list` during a container run would race the starting units: the ParseError the warm-up exists to prevent.
- `--list` must work with no vendor, and `php-tests-workflow.test.sh` relies on that.
- The other fallback, "any trait use keeps the file whole", would un-split 14 of our multi-method browser test files (60 methods) and, at 900 seconds per whole file, time them out.

So the run asks PHPUnit after the warm-up and before anything runs in parallel, compares its list with the file's full scan set (never the shard's methods), and runs the file whole on any difference. In a sharded run every shard holding a method of such a file runs it whole: more runs, never fewer.

Prior art used or skipped: PHPUnit's own `--list-tests` (used at run time); paratest's per-method mode (idea adapted, tool skipped because php.sh already owns sharding, parallel calls and the merged report); Drupal core's run-tests.sh (skipped, lists classes not methods); GNU timeout's process-group handling and bash background-and-wait (used).

## Red lines before each fix

Each line was printed by `bash scripts/test/tests/php.test.sh` against the code as it stood before that task's fix.

**Task 1**

- `FAIL a failed warm-up still reports every selected unit as not finished`

(The first case, "a direct run with stand-ins runs the unit and prints its report path last", was already green here because this checkout holds the two simpletest copies; it guards the harness.)

**Task 2**

- `FAIL a stop during the tokenizer download ends the run and the download` (and `FAIL a stop during the tokenizer download leaves no download process`)
- `FAIL the tokenizer download stops at its own time limit`
- `FAIL a stop during the warm-up ends the run` (and `FAIL a stop during the warm-up leaves no warm-up process`)
- `FAIL a stopped outer run prints the report path last`

**Task 3**

- `FAIL a file with an @depends test is one unit`
- `FAIL a file with a Depends attribute is one unit`
- `FAIL a file with a test method declared over two lines is one unit`
- `FAIL a test method with no visibility word is listed`
- `FAIL the dependent and split-line samples give five units`
- `FAIL a split file with a test PHPUnit sees and the scan does not runs whole`
- `FAIL a split file PHPUnit cannot list runs whole`
- `FAIL a stop during a PHPUnit list call ends the run` (and `FAIL a stop during a PHPUnit list call leaves no list process`)
- `FAIL a whole browser test file gets the time limit times its test count`

The match and shard cases ("a split file whose PHPUnit list matches runs method by method", "with a shard, a matching file runs only that shard's method") were already green before the fix; they guard the split. The shard guard was shown red afterwards by a temporary mutation (the scan set taken from this shard's pool lines instead of the file's full scan set): it printed exactly `FAIL with a shard, a matching file runs only that shard's method`. The mutation was reverted with `git checkout -- scripts/test/php.sh`.

After each fix the self-test printed `all checks passed` (checked three times in a row after Task 3 for flakiness), and `php-tests-workflow.test.sh` ended with `pass 6, fail 0`.

## Checks at the end

- `php.sh --list` sha256 `88aaff5f...a5e` and `--list --web3-contrib` `19f38c24...3a8`: byte-identical to the copies saved before Task 1.
- `WEB3_DEFAULT=off` unchanged. `--help` names `PHP_TEST_VOCAB_TIMEOUT` and the browser test file rules.
- Word scan of added lines under `scripts/test`: 0 hits. Only the two files changed; `.ci/`, `.ci-out/`, `.tiktoken/` and `STOCK-CHECK-RESUME.md` stay untracked.
- `find html/sites/simpletest -newer <marker>` after a self-test run: 0 files. One write outside the self-test's own folders: each stand-in `--direct` run goes through php.sh's deprecation-list join, which rewrites `tests/phpunit/.combined-deprecation-ignore.txt` (git-ignored, the same content a real run writes). The header comment of the self-test names only its temp folder and `test-results/php/`; this file is the exception. No stand-in process left behind; no `test-results/php/selftest-*` or `run-selftest-*` folder left.
- `--list` cost went from about 0.12 s to about 0.18 s for the web3 selection (the first version of the split-line rules took 0.4 s; they were folded into one prefiltered rule).

## Deviations from Plan

**1. [Rule 3 - Blocking] Stand-ins record their pid before writing the calls line.** The plan said to append the call line, then the pid. Doing it in that order let a signal sent on seeing the line arrive before the pid was recorded, which could make a "pid gone" check pass vacuously. The sleeping stand-ins (list, warm-up) now record the pid first, and also write it to a per-case `list.pid` / `warm.pid`. Files: `scripts/test/tests/php.test.sh`. Commit `2206d9722`.

**2. [Rule 1 - Bug, found in own change] The split-line scan rules were three separate anchored regexes and made `--list` 3.5 times slower.** Folded into one rule behind a cheap keyword prefilter that strips modifier words and tests the remainder. Same behaviour, and the list output is byte-identical. Commit `783b645c2`.

**3. [Rule 2 - small addition] `on_stop` waits for the running command to end.** The plan said to signal it; the stop handler also waits up to 6 seconds (then KILL) so the exit does not leave the download or list call running. Commit `2206d9722`.

**4. Self-test additions beyond the plan's list.** Extra checks that the stalled download, warm-up, list call and the stand-in inner run are gone ("... leaves no ... process"), and a `reap` helper that KILLs leftovers and waits for them so bash prints no "Killed" noise.

## Not provable before the gate's full run

- The run-time list check's cost on a full DDEV run (about 30 split files at roughly 0.2 to 1 second each).
- That no real browser test file of ours goes whole at run time. It would show as `php.sh: <file> runs whole: ...` lines in the gate's output.
- The new warm-up call (the real bootstrap plus the in-call file check, now run in the background) has only met the stand-in php. A fault there fails loudly at the gate ("the test bootstrap did not run cleanly"), not silently.
- The parsing of real `--list-tests` output has only met a stand-in's lines in the format measured on PHPUnit 9.6.38. A mismatch makes a file run whole (more runs, never fewer), and shows as a `runs whole` line.
- The stand-in `docker` and `timeout` behave like the real ones for the signal paths used here, but a real `docker exec` stop in a live container was not exercised (no DDEV started, as instructed).

## Known Stubs

None.

## Threat Flags

None. No new network, auth or file-access surface; the one download is still the hash-checked tokenizer vocab, now with a time limit.

## Self-Check: PASSED

- `scripts/test/php.sh` and `scripts/test/tests/php.test.sh` exist and contain the changes above.
- Commits `974004ab6`, `2206d9722` and `783b645c2` are reachable from HEAD.
