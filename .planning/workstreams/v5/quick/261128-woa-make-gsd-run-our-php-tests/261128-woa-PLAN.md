---
phase: quick-261128-woa
plan: 01
type: execute
wave: 1
depends_on: []
files_modified:
  - scripts/test/php.sh
  - scripts/test/merge-junit.php
  - scripts/test/tests/php.test.sh
  - .planning/workstreams/v5/config.json
autonomous: true
requirements:
  - quick-261128-woa

estimate:
  tokens: 160000
  raw_tokens: 160000
  tasks: 3
  confidence: low

must_haves:
  truths:
    - "From any lane worktree whose DDEV project is running, `bash scripts/test/php.sh` runs every PHPUnit test file under html/modules/custom in that worktree's own DDEV web container, with no hand edits, and its last output line is the path of one merged JUnit report under test-results/php/ that git ignores"
    - "php.sh exits non-zero when any test fails or errors, when a test file crashes or hits its time limit, or when nothing ran; it exits 0 only when at least one test ran and nothing was red"
    - "A deliberately failing PHPUnit test, run through php.sh together with a passing file, gives a merged report that `gsd-tools check tdd-red-evidence` accepts as RED_EVIDENCE_OK when the record's targetTest is the dotted class name with #method"
    - "`--direct --kind K --shard I/N` splits the test list so the N shards of a kind cover each test unit exactly once"
    - "When GSD's timeout wrapper stops php.sh, no phpunit process of that run keeps running in the web container"
    - "GSD's regression gate command for workstream v5 (`npm test && bash scripts/test/php.sh`, bounded by workflow.test_gate_timeout seconds through `gsd-tools run-with-timeout`) runs both suites to a result inside that bound"
    - "review.models.agy in the v5 workstream config is gemini-4-neon-high"
  artifacts:
    - path: scripts/test/php.sh
      provides: "PHPUnit runner: DDEV mode (default) and --direct mode, filters, kinds, shards, parallel cap, merged JUnit report"
    - path: scripts/test/merge-junit.php
      provides: "Merges the per-unit JUnit files of one run into one <testsuites> document and prints the totals"
    - path: scripts/test/tests/php.test.sh
      provides: "Self-test of php.sh that needs no DDEV: usage text, shard coverage, merge, ignore rule, no outside paths"
    - path: .planning/workstreams/v5/config.json
      provides: "workflow.test_command, workflow.test_gate_timeout (seconds), review.models.agy"
  key_links:
    - from: .planning/workstreams/v5/config.json
      to: scripts/test/php.sh
      via: "workflow.test_command `npm test && bash scripts/test/php.sh`, read by the regression gate through config-get"
    - from: scripts/test/php.sh
      to: scripts/test/merge-junit.php
      via: "php scripts/test/merge-junit.php <run dir> <report path> after the last unit ends"
    - from: scripts/test/php.sh
      to: html/core/phpunit.xml.dist
      via: "php vendor/bin/phpunit -c html/core/phpunit.xml.dist --log-junit <unit xml> <file>"
    - from: scripts/test/php.sh
      to: tests/phpunit/contrib-deprecations.txt
      via: "joined with html/core/.deprecation-ignore.txt into tests/phpunit/.combined-deprecation-ignore.txt, named by SYMFONY_DEPRECATIONS_HELPER ignoreFile"
---

<objective>
Make GSD run our PHP tests. Add `scripts/test/php.sh`, which runs PHPUnit for every test file under
html/modules/custom (and, by flag, the five web3 contrib modules our install pulls in) inside the lane
worktree's own DDEV web container, writes one merged JUnit report to a git-ignored path under
test-results/php/, prints that path as its last line, and exits non-zero on any failure or error. It also
has a `--direct` mode for CI with no DDEV, with `--kind` and `--shard I/N`. Then point workstream v5's
regression gate at it (`workflow.test_command`, `workflow.test_gate_timeout` in seconds, measured), switch
`review.models.agy` to gemini-4-neon-high, and prove both checks the job names on this worktree.

One choice made in planning: Unit and Kernel tests run one phpunit call per file, as the job says. A
Functional test runs one phpunit call per test method (path::method, by --filter), as the mirror's runner
does. Each Functional method installs the whole social profile (2 to 3 minutes). The largest file here,
QuickPollAccessTest, has 11 methods, so as one call it needs 25 to 33 minutes, and no single per-call time
limit fits both it and a small file. The job's "109 functional files" were the mirror's per-method units
too: its f.console opens with "109 f files" and lists them as path::method. Custom has 44 files and,
today, 127 methods. The merged report still holds every file's results. When
a user `--filter` is given, every selected file is one call with that filter, and a Functional file's limit
is the per-call limit times its method count.

Output: three new files under scripts/test/, one changed config file, check (a) and check (b) results with
their numbers written into the SUMMARY, and the web3 contrib result with the default it led to.
</objective>

<execution_context>
@.claude/gsd-core/workflows/execute-plan.md
@.claude/gsd-core/templates/summary.md
</execution_context>

<context>
@.planning/workstreams/v5/STATE.md
@./CLAUDE.md
@scripts/run-phpunit.sh
@.claude/gsd-core/workflows/execute-phase/steps/regression-gate-run.md
@.claude/gsd-core/bin/lib/tdd-red-evidence.cjs
@.planning/workstreams/v5/config.json

Prior art. Read these and model on them; do not copy their paths into the script, and do not read them
at run time:
- /home/dev/Code/localnodes/lead-handoff/site-lead-1128/cut-1128b/suite-65be307/local-run.sh (how the mirror's run was started in the DDEV container)
- /home/dev/orch/ci-mirror-overlay/.ci/run-shard.sh and shard.py beside it (one call per unit, SQLite per file on /dev/shm, warming the bootstrap, deprecation settings, per-method Functional units, totals, a unit that ran 0 tests counts as red, a weighted split)
- /home/dev/Code/localnodes/lead-handoff/site-lead-1128/php-test-script/exp-1/ (record.json, record-dotted.json and record-method.json are the record shapes; report.xml is PHPUnit's own JUnit)

Facts measured while planning (HEAD 319c5beb8, load about 0.2 to 1.3, nproc 16):
- DDEV project name `ln-stock-check` is in .ddev/config.local.yaml (.ddev/config.yaml has no name). `ddev describe -j` gives raw.name, raw.approot (this worktree) and mutagen_enabled false. Web container `ddev-ln-stock-check-web`; its /var/www/html is a bind mount whose Source is this worktree's root. Inside: uid 1001 like the host, php 8.3 with dom and pdo_sqlite, `timeout`, python3, /dev/shm 64 MB.
- One Unit file run through the container (`docker exec --user 1001:1001 -e HOME=/tmp -w /var/www/html ddev-ln-stock-check-web timeout 120 php vendor/bin/phpunit -c html/core/phpunit.xml.dist --log-junit … html/modules/custom/localnodes_platform/tests/src/Unit/CommonsNameTest.php`): rc 0 in 1 s, 13 tests. The report is `<testsuites><testsuite name="Drupal\Tests\…" file="/var/www/html/…">`.
- Test files: custom has 115 Unit, 178 Kernel and 44 Functional files (127 Functional methods). The five web3 contrib modules have 196 Unit plus Kernel files and 14 Functional files with 58 methods. Three of those are siwe_login FunctionalJavascript files, which skip themselves when no browser driver answers (WebDriverTestBase calls markTestSkipped). html/core/phpunit.xml.dist has cacheResult="false" and bootstrap tests/bootstrap.php.
- `git check-ignore` says ignored for test-results/php/x.xml (.gitignore line 63), tests/phpunit/.combined-deprecation-ignore.txt (line 80) and html/sites/simpletest/ (line 59). `.gsd/` is NOT ignored. `.tiktoken/` is untracked and not ignored.
- `npm test` is `vitest run`. node_modules was missing; `npm ci --ignore-scripts` restored the locked dev dependencies during planning (57 packages, no new package). `npm test` then ran over 300 s: tests/e2e-live/metamask-steps.test.ts alone passes in 364 s (60 tests, real waits of up to 9.5 s). The other 18 spec files finish in under a second each. Expect `npm test` to take about 6 to 7 minutes.
- `gsd-tools run-with-timeout <seconds>` takes SECONDS (exit 124 on timeout). It runs the command detached in its own process group, sends TERM to that group, then KILL 3 s later. Processes started by `docker exec` live in the container and are NOT in that group. Note that `review.timeouts` beside the key is in milliseconds; `workflow.test_gate_timeout` is not.
- `gsd-tools check tdd-red-evidence <record.json>` refuses a record path outside the repo ("path escapes its allowed directory"). A copy of record-dotted.json under test-results/php/ gave `"verdict": "RED_EVIDENCE_OK"`. Required record fields: command, exitCode (integer), output, targetTest. A bare method name must be unique across the whole report, so for red evidence run php.sh on the one test file (plus any others) and name the target `<classname attribute>#<method>`.
- `config-get workflow.test_command --ws v5` today: "Key not found" (rc 1). `review.models.agy --ws v5` is the old model name. `normalize-test-command "npm test && bash scripts/test/php.sh"` returns it unchanged.
- The real gate (regression-gate-run.md) calls config-get with no --ws, so it relies on the active workstream.

Rules for every task (from the job):
- Before any full-suite run (any run expected to take over two minutes: the contrib run and check (a)), read /proc/loadavg and start only if the first number is under 11. Then take a test slot: `mkdir ~/Code/localnodes/lead-handoff/chief/test-turns/slot-N` for the first N from 1 to 6 that succeeds, and write `echo "stock-check-1128 <what> started $(date +%H:%M)" > ~/Code/localnodes/lead-handoff/chief/test-turns/slot-N/who`. When the run ends, for any reason, remove it by its literal path (`rm -r ~/Code/localnodes/lead-handoff/chief/test-turns/slot-3`, with the real N). No slot free: wait five minutes and try again, at most six tries, then stop and report. Short runs (one file, a few seconds) take no slot but still obey the load rule. The slot and load rules live in these task steps only, never in the script.
- Never read or print a .env file or a secret.
- Stage files by name only. Never stage the untracked CI-mirror overlay folder at the repo root, its output folder, the tiktoken folder or .planning/research/REQUIREMENTS-PASS-1128/STOCK-CHECK-RESUME.md. No `git add -A`, `git add .` or `git commit -a`.
- Code comments, usage text and commit messages in plain words: no planning ids, phase numbers, people's names or review words.
- A full-suite run takes over an hour. Start it detached (`setsid nohup … > log 2>&1 < /dev/null &`) and write its log and an rc file under test-results/php/. Poll for the rc file in polls of under 10 minutes each, for example `timeout 540 bash -c 'until [ -f test-results/php/gate.rc ]; do sleep 15; done'`, repeated until it exists. A foreground Bash call is capped at 600 s, and a background one at 2 h at most, so neither may be what holds or ends the run. Never cut a run short.
- No GitHub CI job in this task.
</context>

<tasks>

<task type="tracer">
  <name>Task 1: One test file through php.sh into GSD's red-evidence check, end to end</name>
  <files>scripts/test/php.sh, scripts/test/merge-junit.php</files>
  <read_first>
    scripts/run-phpunit.sh (the repo's current DDEV runner, its docker exec form and comments style)
    /home/dev/orch/ci-mirror-overlay/.ci/run-shard.sh and shard.py (read only; the unit runner and totals this models)
    /home/dev/Code/localnodes/lead-handoff/site-lead-1128/php-test-script/exp-1/record-dotted.json (record shape)
    .claude/gsd-core/bin/lib/tdd-red-evidence.cjs (what the checker requires)
  </read_first>
  <action>
Build the skeleton the rest of the job extends, wired from the caller's shell to GSD's checker on one path.

scripts/test/php.sh (bash, `set -uo pipefail`, executable). Find ROOT from the script's own location, two folders up from scripts/test/ (`cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd`), so the script works from any cwd in any lane worktree. Do NOT use git to find ROOT, and make no git call at all on the container side. In a linked worktree, .git is a file that points into the main checkout, and that checkout is not mounted in the container. Measured: `docker exec -w /var/www/html ddev-ln-stock-check-web git rev-parse --show-toplevel` gives "fatal: not a git repository". Everything the script reads or writes is under ROOT. It never names a path outside the repo and never refers to the untracked CI-mirror overlay folder.

Two modes:
- DDEV mode (the default).
  - Find the project name: the `raw.name` of `ddev describe -j` run in ROOT. If ddev is missing or that fails, use the `name:` line of .ddev/config.local.yaml, then of .ddev/config.yaml, and otherwise the root folder's basename (DDEV's own default).
  - The container is `ddev-<name>-web`. Refuse with exit 2 and one plain sentence (start the project with `ddev start`, or this container serves another folder) when it is not running, or when its /var/www/html mount Source (from `docker inspect`) is not ROOT.
  - Before the exec, rewrite every path argument to repo-relative form on the host. The caller may give an absolute host path or a path relative to another cwd, and neither exists under /var/www/html. Resolve it against the caller's cwd, refuse with exit 2 if it falls outside ROOT, then strip the ROOT prefix.
  - Run the same script inside the container: `docker exec --user "$(id -u):$(id -g)" -e HOME=/tmp -e SIMPLETEST_DB=mysql://db:db@db:3306/db -e SIMPLETEST_BASE_URL=http://localhost -w /var/www/html <container> bash scripts/test/php.sh --direct <the rewritten arguments>`. Also pass the run id and an internal variable that tells the inner run the caller prints the last line.
  - Start the docker exec in the background and `wait` on it, so a trap can run at once (Task 2 adds the trap's work).
  - When it ends, print the report's host path (ROOT plus the repo-relative path) as the very last line, and exit with the inner run's status.
- `--direct` mode: the same logic with the local php, from ROOT. When it is not an inner run, it prints the report path itself as its last line.

Unit selection in this task: positional arguments are files or folders, repo-relative or absolute under ROOT. With none, select every `*Test.php` under html/modules/custom/**/tests/src/. A path that does not exist, or that is outside ROOT, exits 2.

One run:
- Make the run folder test-results/php/run-<UTC yyyymmddThhmmssZ>-<pid>/ with units/ inside it. The repo's .gitignore already ignores test-results/.
- Run each unit as `timeout -k 10 "${PHP_TEST_FILE_TIMEOUT:-900}" php vendor/bin/phpunit -c html/core/phpunit.xml.dist --log-junit <run>/units/<id>.xml <file>`. Write its output to <run>/units/<id>.log and one line `<unit> <rc> <seconds>` to <run>/units/<id>.rc. The id is the first 12 hex digits of the md5 of the unit string. Use absolute paths for the run folder, because core's test bootstrap changes directory.
- In this task, units run one after another through a single runner function; Task 2 puts the same function under a parallel dispatcher.

scripts/test/merge-junit.php (php with DOM, which PHPUnit already needs, so it works in the container and in CI). Usage: `php scripts/test/merge-junit.php <run dir> <report path>`. It writes one `<testsuites>` document:
- It imports every unit file's top-level `<testsuite>` elements verbatim, so the classname and file attributes PHPUnit wrote stay as they are.
- A unit whose XML is missing or unreadable, or whose rc is non-zero with no failure or error counted, gets one synthesized `<testsuite>`/`<testcase>` with an `<error>` naming the unit, its rc, its seconds, the log path and the log's last 40 lines. A fatal error or a timeout therefore shows in the report.
- The root carries the summed tests, assertions, failures, errors, skipped and time.
- It prints one line per red unit and one totals line (units, tests, assertions, failures, errors, skipped, deprecation notices counted from the logs as the mirror's totals do, summed seconds).
- It exits 1 when any unit is red (rc non-zero, failures, errors, or 0 tests in a unit whose filter the script chose) or when no test ran at all, and 0 otherwise.

php.sh calls it after the last unit and passes its status on. Write comments in plain words saying why: the bootstrap changes directory, the report keeps PHPUnit's own XML, and a crash still shows as an error.

Then prove the slice on this worktree (load under 11; one file is not a suite, so no slot):
- Run `bash scripts/test/php.sh html/modules/custom/localnodes_platform/tests/src/Unit/CommonsNameTest.php`. Expect exit 0, last line an existing, git-ignored report holding 13 tests.
- Write the throwaway file html/modules/custom/localnodes_platform/tests/src/Unit/RedProbeTest.php, the same probe as exp-1/RedProbeTest.php: namespace Drupal\Tests\localnodes_platform\Unit, class RedProbeTest extends PHPUnit TestCase, testTheAnswerIsFortyTwo asserting assertSame(42, 41). Never stage it.
- Note the UTC start time and run `bash scripts/test/php.sh html/modules/custom/localnodes_platform/tests/src/Unit/RedProbeTest.php html/modules/custom/localnodes_platform/tests/src/Unit/CommonsNameTest.php`. Expect exit 1, and a last line whose report has both files' testsuites under one root.
- With node, write test-results/php/red-record.json in the exp-1 record shape. command is the exact php.sh command line; exitCode is its status; output is the merged report's full text; targetTest is `Drupal.Tests.localnodes_platform.Unit.RedProbeTest#testTheAnswerIsFortyTwo`; targetFile is RedProbeTest.php. expected, actual, reportPath (the report's repo-relative path), runStartedAt and reportModifiedAt are as in exp-1.
- Run `node .claude/gsd-core/bin/gsd-tools.cjs check tdd-red-evidence test-results/php/red-record.json`; it must print RED_EVIDENCE_OK. This is check (b) of the job, shown through the merged report rather than PHPUnit's raw file.
- Also try targetTest set to the bare method name and to the backslash class name, and write the three verdicts into the SUMMARY.
- Delete RedProbeTest.php and check that `git status --porcelain -- html/modules/custom` prints nothing.

Commit scripts/test/php.sh and scripts/test/merge-junit.php by name, with a plain message such as "Add a PHPUnit runner that writes one JUnit report for GSD".
  </action>
  <verify>
    <automated>out=$(bash scripts/test/php.sh html/modules/custom/localnodes_platform/tests/src/Unit/CommonsNameTest.php); rc=$?; p=$(printf '%s\n' "$out" | tail -n 1); test "$rc" -eq 0 && test -f "$p" && git check-ignore -q "$p" && grep -q '<testsuites' "$p" && grep -q 'tests="13"' "$p" && node .claude/gsd-core/bin/gsd-tools.cjs check tdd-red-evidence test-results/php/red-record.json 2>/dev/null | grep -q '"verdict": "RED_EVIDENCE_OK"' && test -z "$(git status --porcelain -- html/modules/custom)" # test -f scripts/test/php.sh [HEAD=absent EXPECT==present @319c5beb8]</automated>
  </verify>
  <acceptance_criteria>
    - `test -x scripts/test/php.sh && test -f scripts/test/merge-junit.php` succeeds [HEAD=absent EXPECT==present @319c5beb8]
    - The one-file run exits 0 and its last line is an existing report that `git check-ignore -q` accepts
    - The probe run exits 1, its report has one `<testsuites>` root holding both files' suites, and the red-evidence check of the dotted Class#method record prints RED_EVIDENCE_OK
    - `git status --porcelain -- html/modules/custom` prints nothing after the probe is deleted (a leftover guard: it is empty at HEAD too, and must stay empty once the probe has come and gone)
    - `git show --name-only --format= HEAD` lists exactly scripts/test/merge-junit.php and scripts/test/php.sh
  </acceptance_criteria>
  <done>From this worktree, php.sh runs one or more named test files in the lane's own web container, writes one merged JUnit report under test-results/php/, prints its host path as the last line, passes the PHPUnit status on, and GSD's red-evidence check accepts a failing probe's merged report with the dotted Class#method target. Both files are committed; the probe is gone.</done>
</task>

<task type="auto" tdd="true">
  <name>Task 2: The whole suite: kinds, parallel cap, Functional per method, filters, web3 contrib flag, shards, clean stop, self-test</name>
  <files>scripts/test/php.sh, scripts/test/merge-junit.php, scripts/test/tests/php.test.sh</files>
  <read_first>
    scripts/test/php.sh and scripts/test/merge-junit.php (as Task 1 left them)
    scripts/ops/tests/funds-on-workflow.test.sh (header only: how this repo's shell tests are laid out and report)
    /home/dev/orch/ci-mirror-overlay/.ci/run-shard.sh and shard.py (read only: bootstrap warm, deprecations, per-method units, weighted split)
    scripts/ci/tiktoken-vocab.sh (hash-checked tokenizer vocab fetch the mirror's run used)
  </read_first>
  <behavior>
    - `bash scripts/test/php.sh --help` exits 0. Its text says how to name a red-evidence target (`Drupal.Tests.<module>.<Kind>.<Class>#<method>`, that is the testcase's classname attribute then # then the method; a bare method only when unique in the report; never the backslash class name) and that the report is under test-results/php/
    - For each kind (unit, kernel, functional), with and without --web3-contrib, the union of `--direct --list --kind K --shard i/3` for i = 1..3 equals `--direct --list --kind K`, and no unit appears twice
    - `--list` of a Functional file with M test methods lists M units, each path::method
    - `--shard 4/3`, `--shard 0/3` and `--kind nope` exit 2 with one plain sentence
    - merge-junit.php run on fixture unit files written by the test (one passing, one failing, one with an rc file and no XML) gives one `<testsuites>` root with summed counts, keeps the failure and its classname, shows the missing unit as an error, and exits 1
    - `git check-ignore -q test-results/php/x.xml` succeeds
    - php.sh names no absolute path outside the repo (no home-directory form, no /home/ path) and does not name the untracked CI-mirror overlay folder
  </behavior>
  <action>
Write scripts/test/tests/php.test.sh first, from the behaviour list. It is bash, needs no DDEV, uses mktemp for its fixtures, and prints one ok/FAIL line per check, exiting non-zero on any FAIL. Run it and see it fail on the parts not yet built. Then extend php.sh and merge-junit.php until it passes.

Kinds:
- A file under tests/src/Unit/ is unit, under tests/src/Functional<anything>/ is functional, and anything else under tests/src/ is kernel.
- `--kind unit|kernel|functional` (repeatable or comma-separated; default all three) narrows the selection.
- Unit and kernel units are files. A Functional unit is one test method, `<file>::<method>`, from the file's `public function test…(` lines, run with `--filter '/::<method>( |$)/'`. A unit whose own generated filter runs 0 tests is red, so a wrong method list cannot pass quietly.

Web3 contrib: `--web3-contrib` adds every test file of html/modules/contrib/{siwe_login,safe_smart_accounts,group_treasury,safe_governance,gas_sponsor}. A module folder that is missing is named in one line and skipped. `--custom-only` leaves them out. The default is decided by the contrib run at the end of this task.

Filters: positional paths narrow the selection to those files and folders, as in Task 1. `--filter <pattern>` runs every selected file as one call with that pattern; a Functional file then gets the per-call limit times its method count. A unit with 0 tests under a user filter is left out of the report and the counts. If nothing ran at all, the script exits 1 with "the filter matched no test".

`--list` prints `<kind> <unit>` lines for the selection and runs nothing. It is handled before any DDEV lookup, so it works without DDEV.

`--shard I/N` (1-based) keeps the I-th of N shards. Sort units by weight, heaviest first, then by path. Give each unit to the lightest shard so far, ties to the lowest index. The weight is the test-method count times 5 s for a unit or kernel file, and 150 s per Functional method unit. Same tree, same split; no timings file is read.

Per-kind environment:
- Each unit or kernel unit gets its own database, `SIMPLETEST_DB=sqlite://localhost//dev/shm/t-<run id>-<id>.sqlite`. Remove it and its side files after the unit ends.
- Functional units use SIMPLETEST_DB and SIMPLETEST_BASE_URL from the environment; DDEV mode passes mysql://db:db@db:3306/db and http://localhost. If they are empty, --direct refuses Functional with exit 2.
- BROWSERTEST_OUTPUT_DIRECTORY is <run>/browser_output.

Parallel:
- Read the first number of /proc/loadavg and nproc before each pool starts. The cap is floor((nproc − load) / 2), at least 1, at most 6 for the unit plus kernel pool and at most 4 for the Functional pool. 4 is the Functional count the measured mirror run used, and every Functional call loads the one shared database server.
- PHP_TEST_PARALLEL may lower the cap, never raise it. Print the count used.
- Run the unit plus kernel pool first, then the Functional pool, each heaviest first, through xargs -P with Task 1's runner function. Start each pool's xargs in the background and `wait` on it. Bash runs a trap only after a foreground child returns, so a foreground xargs would keep the pool running after TERM.

Before the first pool, warm core's test bootstrap once, alone: `php -r 'require "html/core/tests/bootstrap.php";'`. Refuse with exit 1, and still write the report, unless html/sites/simpletest/Assert.php and TestCase.php are then non-empty. Say why in a comment: parallel first writes of those two files race and give a ParseError.

Deprecations: join html/core/.deprecation-ignore.txt and tests/phpunit/contrib-deprecations.txt into tests/phpunit/.combined-deprecation-ignore.txt (write a temp file in the same folder, then mv). Export `SYMFONY_DEPRECATIONS_HELPER="ignoreFile=<absolute path of that file>&max[total]=999999"`, so notices are counted, not failed, as the mirror runs them.

Tokenizer vocab: if TIKTOKEN_CACHE_DIR is unset, set it to <ROOT>/test-results/php/.tiktoken. Run `bash scripts/ci/tiktoken-vocab.sh` once before the pools; on failure print one warning line and go on.

Clean stop:
- In DDEV mode, the outer script traps TERM, INT and HUP. The trap runs `docker exec <container> kill -TERM <inner pid>`; the inner run writes its pid to <run>/inner.pid at start. Then it exits 143. This has to finish well inside the 3 s before GSD's wrapper sends KILL.
- The inner run (and a plain --direct run) traps the same signals. It stops xargs and every running per-unit `timeout`, for example `pkill -TERM -f` on the run folder's path, which every per-unit command line contains; each timeout forwards the signal to its phpunit. It removes its /dev/shm files, writes the report from what finished, and exits 143.
- Comment why: docker exec processes are outside the caller's process group, and GNU timeout puts each phpunit in its own group.

Usage text (`--help`, also printed on a usage error): every option above; DDEV and --direct modes; the report location and that the last line is its path; the exit codes 0, 1 and 2; and how to name a red-evidence target, as in the behaviour list. Plain words.

When the self-test passes, check the clean stop on this worktree (load under 11; a 25-second run, no slot). Run `node .claude/gsd-core/bin/gsd-tools.cjs run-with-timeout 25 -- bash scripts/test/php.sh html/modules/custom/localnodes_platform/tests/src/Kernel`. Expect exit 124. Within 15 s, the web container must show no `vendor/bin/phpunit` process and no `t-` file in /dev/shm.

Then the web3 contrib run, once, on its own, before Task 3. Load under 11 and take a slot. Start it detached: `bash scripts/test/php.sh --web3-contrib html/modules/contrib/siwe_login html/modules/contrib/safe_smart_accounts html/modules/contrib/group_treasury html/modules/contrib/safe_governance html/modules/contrib/gas_sponsor`, with its output in test-results/php/contrib.log and `<rc> <seconds>` in test-results/php/contrib.rc. Poll until the rc file exists, then remove the slot by its literal path. Record the wall time, the totals line and every red unit.
- If it is green (skips allowed; the three FunctionalJavascript files skip without a browser driver), make the contrib modules part of the default selection. Keep `--custom-only` to leave them out, and `--web3-contrib` as a no-op that still works.
- If anything is red, keep the default custom only. `--web3-contrib` then adds them, and the SUMMARY names each red file and its first error line.
- Write the decision into the usage text and the SUMMARY.

Run the self-test again. Commit the three files by name with a plain message such as "Run the whole PHPUnit suite in parallel with kinds, shards and a clean stop".
  </action>
  <verify>
    <automated>bash scripts/test/tests/php.test.sh && out=$(node .claude/gsd-core/bin/gsd-tools.cjs run-with-timeout 25 -- bash scripts/test/php.sh html/modules/custom/localnodes_platform/tests/src/Kernel); rc=$?; test "$rc" -eq 124 && timeout 15 bash -c 'while docker exec ddev-ln-stock-check-web pgrep -f vendor/bin/phpunit >/dev/null; do sleep 1; done' && test "$(docker exec ddev-ln-stock-check-web sh -c 'ls /dev/shm | grep -c "^t-"')" -eq 0 && test -f test-results/php/contrib.rc # test -f scripts/test/tests/php.test.sh [HEAD=absent EXPECT==present @319c5beb8]</automated>
  </verify>
  <acceptance_criteria>
    - `bash scripts/test/tests/php.test.sh` exits 0, with one ok line per behaviour [HEAD=error:127 EXPECT==0 @319c5beb8]
    - The 25-second timed run exits 124 and leaves no phpunit process and no `t-` file in the web container
    - test-results/php/contrib.rc exists, and the SUMMARY gives the contrib run's wall time, totals, red files (if any) and the default chosen from it
    - `git show --name-only --format= HEAD` lists only files among scripts/test/php.sh, scripts/test/merge-junit.php and scripts/test/tests/php.test.sh
  </acceptance_criteria>
  <done>php.sh runs the whole custom suite (plus web3 contrib as the contrib result decided), Unit and Kernel per file on their own SQLite and Functional per method on MariaDB, at a parallel count the load allows. Filters, kinds, shards and --list work and are covered by a self-test that needs no DDEV. A timeout leaves nothing running. The contrib result and the default are recorded.</done>
</task>

<task type="auto">
  <name>Task 3: Point workstream v5's regression gate at php.sh, measure it as GSD runs it, set the timeout</name>
  <files>.planning/workstreams/v5/config.json</files>
  <read_first>
    .planning/workstreams/v5/config.json
    .claude/gsd-core/workflows/execute-phase/steps/regression-gate-run.md (the exact sequence the gate runs)
  </read_first>
  <action>
Edit .planning/workstreams/v5/config.json with node: parse it, set the keys, and write it back with 2-space indent and a trailing newline. Change nothing else.
- workflow.test_command = "npm test && bash scripts/test/php.sh".
- workflow.test_gate_timeout = 18000, a number in SECONDS. GSD passes it straight to `run-with-timeout <seconds>`. Unlike review.timeouts, it is not milliseconds. This is the value before measurement: tonight's mirror figures (summed 4187 s plus 15013 s at 6 and 4 parallel, about 100 minutes) grown by today's 127 Functional methods, possibly the contrib modules, and `npm test`'s 6 to 7 minutes, then doubled.
- review.models.agy = "gemini-4-neon-high".

Read the three values back with `node .claude/gsd-core/bin/gsd-tools.cjs query config-get <key> --ws v5 --raw`. Also run `node .claude/gsd-core/bin/gsd-tools.cjs query config-get workflow.test_command --raw` with no --ws, as the real gate does, and write what it returns into the SUMMARY. If it is not the new command, say that GSD's gate then needs workstream v5 active (an active-workstream pointer or GSD_WORKSTREAM=v5). Do not edit the root .planning/config.json. Run `node .claude/gsd-core/bin/gsd-tools.cjs query normalize-test-command "npm test && bash scripts/test/php.sh" --cwd .` and note that it comes back unchanged.

Before the gate run: if node_modules is missing, run `npm ci --no-audit --no-fund --ignore-scripts`. It restores only the dependencies already locked in package-lock.json; no package is added. Run `npm test` once on its own and record its time. If it is red, stop and report the failing spec; do not change vitest's config or the test command.

Check (a), the gate as GSD runs it:
- Read /proc/loadavg (start only under 11) and take a test slot.
- Start one detached `setsid nohup bash -c '…' > test-results/php/gate.log 2>&1 < /dev/null &` whose inner script does, in order:
  - CMD from `node .claude/gsd-core/bin/gsd-tools.cjs query config-get workflow.test_command --ws v5 --raw 2>/dev/null`;
  - CMD passed through `node .claude/gsd-core/bin/gsd-tools.cjs query normalize-test-command "$CMD" --cwd .`, keeping CMD if that fails;
  - T from `node .claude/gsd-core/bin/gsd-tools.cjs query config-get workflow.test_gate_timeout --ws v5 --raw 2>/dev/null`;
  - note the epoch start, run `node .claude/gsd-core/bin/gsd-tools.cjs run-with-timeout "$T" -- bash -c "$CMD"`, and write `<rc> <wall seconds>` to test-results/php/gate.rc.
- Poll for gate.rc and do not cut the run short. Then remove the slot by its literal path.

Record in the SUMMARY: rc; wall seconds; vitest's result line; php.sh's totals line and its last line (the report path, which must exist and be git-ignored); the parallel counts it printed; every red unit with its first error line. Check (a) passes when the gate ended with a result inside its bound, rc 0 or 1 and never 124.
- rc 1 means a real test is red. Name each red unit; do not fix product code or tests in this task. Do say which were already red in the mirror's run if the mirror's console under the cut-1128b suite folder shows it.
- rc 124 means the bound was too small: raise the value and run (a) again.

Then set the measured value: workflow.test_gate_timeout = 2 × the measured wall seconds, rounded up to the next multiple of 600. The factor of 2 is there because the load cap can halve the parallel count on a busy machine. Write it with node as above, read it back with config-get --ws v5, and write the measured wall time, the formula and the final value into the SUMMARY.

Commit .planning/workstreams/v5/config.json by name with a plain message such as "Run the PHP suite in the regression gate and give it a measured time limit".
  </action>
  <verify>
    <automated>test "$(node .claude/gsd-core/bin/gsd-tools.cjs query config-get workflow.test_command --ws v5 --raw 2>/dev/null)" = "npm test && bash scripts/test/php.sh" && test "$(node .claude/gsd-core/bin/gsd-tools.cjs query config-get review.models.agy --ws v5 --raw 2>/dev/null)" = "gemini-4-neon-high" && t=$(node .claude/gsd-core/bin/gsd-tools.cjs query config-get workflow.test_gate_timeout --ws v5 --raw 2>/dev/null) && read grc gwall < test-results/php/gate.rc && test "$grc" != 124 && test "$t" -ge $((2 * gwall)) && test $((t % 600)) -eq 0 && p=$(grep -v '^\s*$' test-results/php/gate.log | tail -n 1) && test -f "$p" && git check-ignore -q "$p" # config-get workflow.test_command --ws v5 [HEAD=error:1 EXPECT==present @319c5beb8]</automated>
  </verify>
  <acceptance_criteria>
    - `config-get workflow.test_command --ws v5 --raw` prints `npm test && bash scripts/test/php.sh` [HEAD=error:1 EXPECT==present @319c5beb8]
    - `config-get review.models.agy --ws v5 --raw` prints `gemini-4-neon-high`
    - test-results/php/gate.rc holds an rc other than 124, and its wall seconds are in the SUMMARY
    - workflow.test_gate_timeout is a number of seconds, at least 2 × the measured wall time and a multiple of 600
    - The gate log's last non-empty line is an existing, git-ignored JUnit report path
    - The flagless config-get result is in the SUMMARY
    - `git show --name-only --format= HEAD` lists exactly .planning/workstreams/v5/config.json
  </acceptance_criteria>
  <done>Workstream v5's regression gate runs `npm test && bash scripts/test/php.sh` under a measured time limit in seconds. It has been run once exactly as GSD runs it and came to a result with its report path last. The agy review model is gemini-4-neon-high. The config change is committed alone.</done>
</task>

</tasks>

<threat_model>
## Trust Boundaries

| Boundary | Description |
|----------|-------------|
| caller shell → DDEV web container | php.sh runs commands in the container with docker exec as the caller's uid:gid |
| test runs → the lane's dev database | Functional tests use the lane's MariaDB (db/db) with Drupal's random test table prefixes |
| repo → network | `npm ci` restores locked packages; the tokenizer vocab fetch is hash-checked |
| GSD config → shell | workflow.test_command is run with `bash -c` by the gate |

## STRIDE Threat Register

| Threat ID | Category | Component | Severity | Disposition | Mitigation Plan |
|-----------|----------|-----------|----------|-------------|-----------------|
| T-261128-woa-01 | Tampering | php.sh in DDEV mode | medium | mitigate | Before any exec, refuse when the container's /var/www/html mount Source is not this worktree's root, so a lane never runs or writes into another lane's tree or database |
| T-261128-woa-02 | Elevation of privilege | docker exec | low | mitigate | Always `--user "$(id -u):$(id -g)"` with HOME=/tmp, never root, so files written in the shared bind mount belong to the caller |
| T-261128-woa-03 | Information disclosure | logs and report | medium | mitigate | The script reads no .env file and prints no environment; reports and logs go only to the git-ignored test-results/php/; the executor never prints a .env file or a secret |
| T-261128-woa-04 | Denial of service | shared machine | medium | mitigate | Parallel cap from /proc/loadavg (at most 6, Functional at most 4), per-call `timeout -k 10`, a clean stop that kills the in-container runs on TERM, and the load-under-11 and slot rules in the task steps |
| T-261128-woa-05 | Tampering | lane dev database | low | accept | Functional tests write only prefixed test tables, as the mirror's run and scripts/run-phpunit.sh already do on these sites; dev content is untouched, and the lane site is throwaway |
| T-261128-woa-06 | Tampering | workflow.test_command | low | accept | The value is a fixed string written by this task in a committed file; the gate already runs it through `bash -c` by design |
| T-261128-woa-SC | Tampering | npm installs | high | mitigate | No new package: `npm ci --ignore-scripts` restores only packages already locked on main, with integrity hashes from package-lock.json; the tokenizer vocab script checks a pinned sha256 |
</threat_model>

<verification>
- `bash scripts/test/tests/php.test.sh` exits 0.
- Check (b): test-results/php/red-record.json, built from a merged php.sh report of a failing probe plus a passing file, gives RED_EVIDENCE_OK with the dotted Class#method target. The bare-method and backslash verdicts are recorded too.
- The timed stop leaves nothing running in the container.
- The web3 contrib run's result and the default it led to are recorded.
- Check (a): the gate sequence, exactly as regression-gate-run.md runs it (config-get with --ws v5, normalize-test-command, run-with-timeout, bash -c), came to a result, not 124. Its wall time sets workflow.test_gate_timeout.
- `git diff --name-only 319c5beb8..HEAD -- . ':!.planning'` names only scripts/test/php.sh, scripts/test/merge-junit.php and scripts/test/tests/php.test.sh. `git diff --name-only 319c5beb8..HEAD -- .planning/workstreams/v5/config.json` names that file. The untracked CI-mirror overlay folder, its output folder, the tiktoken folder and the research resume file are still untracked (`git status --porcelain` shows them as ??).
</verification>

<success_criteria>
- GSD's regression gate for workstream v5 runs vitest and the whole PHPUnit suite and gets a pass or fail inside its measured bound
- A PHP TDD red run can be recorded and accepted by GSD's red-evidence check, and the script's usage text says how to name the target
- The same script serves CI with --direct, --kind and --shard I/N
- No file outside the plan is committed, and nothing outside the repo is read by the script
</success_criteria>

<output>
Create `.planning/workstreams/v5/quick/261128-woa-make-gsd-run-our-php-tests/261128-woa-SUMMARY.md` when done
</output>
