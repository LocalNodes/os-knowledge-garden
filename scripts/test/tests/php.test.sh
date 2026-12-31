#!/usr/bin/env bash
# Self-test of scripts/test/php.sh and scripts/test/merge-junit.php.
#
# It needs no DDEV, network or database: it lists and splits tests, reads the
# usage text, and merges small JUnit files it writes itself. It also runs php.sh
# for real, with stand-ins for php, curl, docker and ddev, so the run steps
# (set-up, stop signals, report) are checked. It never runs PHPUnit or core's
# test bootstrap, and writes only under its own temp folder and test-results/php/.
#
# Usage: bash scripts/test/tests/php.test.sh
set -u

HERE="$(cd "$(dirname "$0")" && pwd)"
REPO="$(cd "$HERE/../../.." && pwd)"
PHP_SH="$REPO/scripts/test/php.sh"
MERGE="$REPO/scripts/test/merge-junit.php"
WORK="$(mktemp -d)"
trap 'rm -rf "$WORK"' EXIT

FAILS=0
ok() { echo "ok   $1"; }
bad() { echo "FAIL $1"; FAILS=$((FAILS + 1)); }
check() { # check "name" command...
  local name="$1"
  shift
  if "$@"; then ok "$name"; else bad "$name"; fi
}

cd "$REPO" || exit 1

# --- usage text ---
help_out="$(bash "$PHP_SH" --help 2>&1)"
help_rc=$?
check "help exits 0" test "$help_rc" -eq 0
check "help names a red-evidence target by classname attribute, # and method" \
  grep -qF 'Drupal.Tests.<module>.<Kind>.<Class>#<method>' <<<"$help_out"
check "help says never the backslash class name" grep -qi 'backslash' <<<"$help_out"
check "help says where the report is" grep -qF 'test-results/php/' <<<"$help_out"
check "help names the exit codes" bash -c 'grep -q "0 " <<<"$1" && grep -q "1 " <<<"$1" && grep -q "2 " <<<"$1"' _ "$help_out"
check "help names every option" bash -c 'for o in --direct --kind --shard --filter --list --web3-contrib --custom-only; do grep -qF -- "$o" <<<"$1" || exit 1; done' _ "$help_out"

# --- usage errors: exit 2 and one plain sentence ---
for args in "--shard 4/3" "--shard 0/3" "--shard 1/0" "--shard x" "--kind nope" "--bogus"; do
  # shellcheck disable=SC2086
  err="$(bash "$PHP_SH" --direct --list $args 2>&1 >/dev/null)"
  rc=$?
  check "usage error '$args' exits 2" test "$rc" -eq 2
  check "usage error '$args' says one line" test "$(printf '%s\n' "$err" | grep -c .)" -eq 1
done
check "a missing path exits 2" bash -c 'bash "$1" --direct --list no/such/file.php >/dev/null 2>&1; test $? -eq 2' _ "$PHP_SH"
check "a path outside the repo exits 2" bash -c 'bash "$1" --direct --list /etc/hostname >/dev/null 2>&1; test $? -eq 2' _ "$PHP_SH"

# --- listing and shards ---
for web in "" "--web3-contrib"; do
  for kind in unit kernel functional; do
    # shellcheck disable=SC2086
    full="$(bash "$PHP_SH" --direct --list --kind $kind $web 2>/dev/null | LC_ALL=C sort)"
    parts=""
    for i in 1 2 3; do
      # shellcheck disable=SC2086
      parts+="$(bash "$PHP_SH" --direct --list --kind $kind $web --shard $i/3 2>/dev/null)"$'\n'
    done
    parts="$(printf '%s' "$parts" | grep . | LC_ALL=C sort)"
    label="$kind${web:+ with $web}"
    check "$label: the list is not empty" test -n "$full"
    check "$label: the three shards together equal the list" test "$full" = "$parts"
    check "$label: no unit is in two shards" test -z "$(printf '%s\n' "$parts" | uniq -d)"
    check "$label: every line starts with the kind" test -z "$(printf '%s\n' "$full" | grep -v "^$kind ")"
  done
done

# A Functional file with several methods lists one unit per method.
fun_file=""
while read -r kind unit; do
  [ "$kind" = functional ] || continue
  case "$unit" in *::*) ;; *) continue ;; esac
  file="${unit%%::*}"
  if [ "$(grep -cE '^[[:space:]]*public function test[A-Za-z0-9_]*\(' "$file")" -ge 2 ]; then
    fun_file="$file"
    break
  fi
done < <(bash "$PHP_SH" --direct --list --kind functional 2>/dev/null)
if [ -n "$fun_file" ]; then
  methods="$(grep -cE '^[[:space:]]*public function test[A-Za-z0-9_]*\(' "$fun_file")"
  listed="$(bash "$PHP_SH" --direct --list --kind functional "$fun_file" 2>/dev/null | grep -c "^functional $fun_file::test")"
  check "a Functional file lists one path::method unit per test method" test "$methods" -eq "$listed"
  filt="$(bash "$PHP_SH" --direct --list --kind functional --filter x "$fun_file" 2>/dev/null)"
  check "with --filter a Functional file is one unit" test "$filt" = "functional $fun_file"
else
  bad "a Functional file with two or more test methods was found"
fi

# A Functional file whose tests the scan may not all see stays one unit, and
# an empty file still shows, so no test can drop out of the run unseen.
FIX="test-results/php/selftest-$$/m/tests/src/Functional"
mkdir -p "$REPO/$FIX"
trap 'rm -rf "$WORK" "$REPO/test-results/php/selftest-$$" "$REPO"/test-results/php/run-selftest-$$-*' EXIT
: >"$REPO/$FIX/EmptyTest.php"
printf '<?php\nclass MarkedTest extends BrowserTestBase {\n  public function testA() {}\n  /** @test */\n  public function another() {}\n}\n' >"$REPO/$FIX/MarkedTest.php"
printf '<?php\nfinal class InheritsTest extends SomeBase {\n  public function testA() {}\n}\n' >"$REPO/$FIX/InheritsTest.php"
printf '<?php\nfinal class PlainTest extends \\Drupal\\Tests\\BrowserTestBase {\n  public function testA() {}\n  final public function testB(): void {}\n}\n' >"$REPO/$FIX/PlainTest.php"
fixl="$(bash "$PHP_SH" --direct --list --kind functional "$FIX" 2>/dev/null)"
check "an empty test file is still a unit" grep -qxF "functional $FIX/EmptyTest.php" <<<"$fixl"
check "a file with an annotated test is one unit" grep -qxF "functional $FIX/MarkedTest.php" <<<"$fixl"
check "a file that may inherit tests is one unit" grep -qxF "functional $FIX/InheritsTest.php" <<<"$fixl"
check "a final test method is split out too" grep -qxF "functional $FIX/PlainTest.php::testB" <<<"$fixl"
check "the sample files give five units" test "$(grep -c . <<<"$fixl")" -eq 5

# A file with dependent tests, or a test method declared over several lines, is
# one unit; a test method with no visibility word is still listed.
FIXS="test-results/php/selftest-$$/s/tests/src/Functional"
mkdir -p "$REPO/$FIXS"
cat >"$REPO/$FIXS/DependsTest.php" <<'PHP'
<?php
class DependsTest extends \Drupal\Tests\BrowserTestBase {
  public function testA() {}
  /**
   * @depends testA
   */
  public function testB() {}
}
PHP
cat >"$REPO/$FIXS/DependsAttrTest.php" <<'PHP'
<?php
class DependsAttrTest extends \Drupal\Tests\BrowserTestBase {
  public function testA() {}
  #[Depends('testA')]
  public function testB() {}
}
PHP
cat >"$REPO/$FIXS/SplitLineTest.php" <<'PHP'
<?php
class SplitLineTest extends \Drupal\Tests\BrowserTestBase {
  public function testA() {}
  public function
  testB(): void {}
}
PHP
cat >"$REPO/$FIXS/NoVisibilityTest.php" <<'PHP'
<?php
class NoVisibilityTest extends \Drupal\Tests\BrowserTestBase {
  function testA() {}
  public function testB() {}
}
PHP
fixs="$(bash "$PHP_SH" --direct --list --kind functional "$FIXS" 2>/dev/null)"
check "a file with an @depends test is one unit" grep -qxF "functional $FIXS/DependsTest.php" <<<"$fixs"
check "a file with a Depends attribute is one unit" grep -qxF "functional $FIXS/DependsAttrTest.php" <<<"$fixs"
check "a file with a test method declared over two lines is one unit" grep -qxF "functional $FIXS/SplitLineTest.php" <<<"$fixs"
check "a test method with no visibility word is listed" bash -c 'grep -qxF "functional $2/NoVisibilityTest.php::testA" <<<"$1" && grep -qxF "functional $2/NoVisibilityTest.php::testB" <<<"$1"' _ "$fixs" "$FIXS"
check "the dependent and split-line samples give five units" test "$(grep -c . <<<"$fixs")" -eq 5

# Paths narrow the selection; kinds can be repeated or comma separated.
unit_dir=html/modules/custom/localnodes_platform/tests/src/Unit
narrow="$(bash "$PHP_SH" --direct --list "$unit_dir" 2>/dev/null)"
check "a folder narrows the list to its own tests" bash -c 'test -n "$1" && ! grep -qv "^unit html/modules/custom/localnodes_platform/tests/src/Unit/" <<<"$1"' _ "$narrow"
check "an absolute path works the same" test "$narrow" = "$(bash "$PHP_SH" --direct --list "$REPO/$unit_dir" 2>/dev/null)"
check "--kind accepts a comma list and repeats" test \
  "$(bash "$PHP_SH" --direct --list --kind unit,kernel 2>/dev/null | LC_ALL=C sort)" = \
  "$(bash "$PHP_SH" --direct --list --kind unit --kind kernel 2>/dev/null | LC_ALL=C sort)"
check "--custom-only lists no contrib test" test -z "$(bash "$PHP_SH" --direct --list --custom-only 2>/dev/null | grep ' html/modules/contrib/')"
check "--web3-contrib lists contrib tests" test -n "$(bash "$PHP_SH" --direct --list --web3-contrib 2>/dev/null | grep ' html/modules/contrib/')"

# --list needs no DDEV: with a docker and a ddev that record being called, it calls neither.
mkdir -p "$WORK/fakebin"
for tool in docker ddev; do
  printf '#!/bin/sh\necho called > "%s/%s-called"\nexit 1\n' "$WORK" "$tool" > "$WORK/fakebin/$tool"
  chmod +x "$WORK/fakebin/$tool"
done
check "--list in the default mode never asks DDEV or docker" bash -c '
  PATH="$1/fakebin:$PATH" bash "$2" --list "$3" >/dev/null 2>&1 || exit 1
  [ ! -e "$1/docker-called" ] && [ ! -e "$1/ddev-called" ]' _ "$WORK" "$PHP_SH" "$unit_dir"

# A direct run of a Functional test with no database or base URL is refused before anything runs.
check "--direct refuses Functional with no SIMPLETEST_DB" bash -c '
  env -u SIMPLETEST_DB -u SIMPLETEST_BASE_URL bash "$1" --direct --kind functional "$2" >/dev/null 2>&1; test $? -eq 2' _ "$PHP_SH" "${fun_file:-html/modules/custom}"

# --- the ignore rule ---
check "test-results/php/ is git-ignored" git check-ignore -q test-results/php/x.xml
check "the combined deprecation list is git-ignored" git check-ignore -q tests/phpunit/.combined-deprecation-ignore.txt

# --- no outside paths ---
check "php.sh names no home-directory path" test -z "$(grep -nE '/home/|~/|\$HOME|\$\{HOME' "$PHP_SH" | grep -v 'HOME=/tmp')"
check "php.sh does not name the CI mirror's folders" test -z "$(grep -nF -e '.ci/' -e '.ci-out' -e '.ci ' "$PHP_SH")"

# --- merging ---
if ! command -v php >/dev/null 2>&1; then
  echo "skip merge checks: no php on this machine"
else
  # Writes the three files of one unit: its name, its rc line and its log.
  mk_unit() { # dir id unit rc seconds
    mkdir -p "$1/units"
    printf '%s\n' "$3" > "$1/units/$2.unit"
    echo "$3 $4 $5" > "$1/units/$2.rc"
    echo "log of $3" > "$1/units/$2.log"
  }
  run="$WORK/run1"
  mk_unit "$run" aaa Foo/PassTest.php 0 1
  cat > "$run/units/aaa.xml" <<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<testsuites>
  <testsuite name="Foo\PassTest" file="/x/PassTest.php" tests="2" assertions="2" errors="0" warnings="0" failures="0" skipped="0" time="0.5">
    <testcase name="testA" class="Foo\PassTest" classname="Foo.PassTest" file="/x/PassTest.php" line="5" assertions="1" time="0.2"/>
    <testcase name="testB" class="Foo\PassTest" classname="Foo.PassTest" file="/x/PassTest.php" line="9" assertions="1" time="0.3"/>
  </testsuite>
</testsuites>
XML
  mk_unit "$run" bbb Foo/FailTest.php 1 2
  cat > "$run/units/bbb.xml" <<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<testsuites>
  <testsuite name="Foo\FailTest" file="/x/FailTest.php" tests="1" assertions="1" errors="0" warnings="0" failures="1" skipped="0" time="0.1">
    <testcase name="testBad" class="Foo\FailTest" classname="Foo.FailTest" file="/x/FailTest.php" line="7" assertions="1" time="0.1">
      <failure type="PHPUnit\Framework\ExpectationFailedException">Foo\FailTest::testBad
Failed asserting that 1 is identical to 2.
</failure>
    </testcase>
  </testsuite>
</testsuites>
XML
  mk_unit "$run" ccc Foo/CrashTest.php 255 3
  echo "PHP Fatal error: it crashed" > "$run/units/ccc.log"
  out="$(php "$MERGE" "$run" "$run/report.xml")"
  rc=$?
  check "merge exits 1 when a unit is red" test "$rc" -eq 1
  check "merge writes one testsuites root" test "$(grep -c '<testsuites' "$run/report.xml")" -eq 1
  check "merge sums the tests (2 + 1 + the crashed unit's error)" grep -q '<testsuites tests="4"' "$run/report.xml"
  check "merge keeps PHPUnit's classname" grep -qF 'classname="Foo.FailTest"' "$run/report.xml"
  check "merge keeps the failure" grep -qF 'Failed asserting that 1 is identical to 2.' "$run/report.xml"
  check "merge shows the crashed unit as an error that names it" bash -c 'grep -q "<error" "$1" && grep -qF "Foo/CrashTest.php" "$1" && grep -qF "it crashed" "$1"' _ "$run/report.xml"
  check "merge prints one line per red unit and a totals line" bash -c 'test "$(grep -c "RED" <<<"$1")" -eq 2 && grep -q "^php tests: 3 units, 4 tests" <<<"$1"' _ "$out"

  # A test that passed its checks but triggered a PHP warning ends non-zero, and
  # PHPUnit 11 names the warning in its log only.
  warned="$WORK/warned"
  mk_unit "$warned" www Foo/WarnTest.php 1 2
  cp "$run/units/aaa.xml" "$warned/units/www.xml"
  cat > "$warned/units/www.log" <<'LOG'
W                                                                   1 / 1 (100%)

1 test triggered 1 PHP warning:

1) /x/core/lib/FileSystem.php:266
rmdir(sites/simpletest/123): Directory not empty

Triggered by:

* Foo\WarnTest::testA
  /x/WarnTest.php:5

--

1 test triggered 2 deprecations:

1) /x/old.php:1
old() is deprecated

OK, but there were issues!
Tests: 1, Assertions: 1, Warnings: 1, Deprecations: 2.
LOG
  out="$(php "$MERGE" "$warned" "$warned/report.xml")"
  check "a unit red for a PHP warning says which warning, in the log line and the report" bash -c '
    want="rmdir(sites/simpletest/123): Directory not empty (/x/core/lib/FileSystem.php:266)"
    grep "RED" <<<"$1" | grep -qF "$want" && grep -qF "$want" "$2"' _ "$out" "$warned/report.xml"
  sed -i -e '/PHP warning:$/,/^--$/d' "$warned/units/www.log"
  check "a deprecation is not named as the reason" bash -c 'grep -q "no error text found" <<<"$1"' _ "$(php "$MERGE" "$warned" "$warned/report.xml")"

  green="$WORK/run2"
  mk_unit "$green" aaa Foo/PassTest.php 0 1
  cp "$run/units/aaa.xml" "$green/units/aaa.xml"
  php "$MERGE" "$green" "$green/report.xml" >/dev/null
  check "merge exits 0 when every unit is green" test "$?" -eq 0

  empty="$WORK/run3"
  mkdir -p "$empty/units"
  php "$MERGE" "$empty" "$empty/report.xml" >/dev/null
  check "merge exits 1 when no test ran" test "$?" -eq 1

  # A unit that ran no test is red, unless the caller's own filter chose it.
  none="$WORK/run4"
  mk_unit "$none" aaa Foo/PassTest.php 0 1
  cp "$run/units/aaa.xml" "$none/units/aaa.xml"
  mk_unit "$none" ddd Foo/NoneTest.php 0 1
  cat > "$none/units/ddd.xml" <<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<testsuites>
  <testsuite name="Foo\NoneTest" file="/x/NoneTest.php" tests="0" assertions="0" errors="0" warnings="0" failures="0" skipped="0" time="0"/>
</testsuites>
XML
  php "$MERGE" "$none" "$none/report.xml" >/dev/null
  check "a unit that ran no test is red" test "$?" -eq 1
  php "$MERGE" "$none" "$none/report.xml" --filtered >/dev/null
  check "under the caller's filter an unmatched unit PHPUnit did not report on stays red" test "$?" -eq 1
  printf 'PHPUnit 9.6\n\nNo tests executed!\n' > "$none/units/ddd.log"
  php "$MERGE" "$none" "$none/report.xml" --filtered >/dev/null
  check "under the caller's filter an unmatched unit is left out" bash -c 'test "$1" -eq 0 && ! grep -q NoneTest "$2"' _ "$?" "$none/report.xml"
  rm -f "$none/units/ddd.xml"
  php "$MERGE" "$none" "$none/report.xml" --filtered >/dev/null
  check "under the caller's filter a unit with no JUnit file stays red" test "$?" -eq 1

  # A skipped test passes, unless the caller asks for skips to be red.
  skip="$WORK/skip"
  mk_unit "$skip" sss Foo/SkipTest.php 0 1
  cat > "$skip/units/sss.xml" <<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<testsuites>
  <testsuite name="Foo\SkipTest" file="/x/SkipTest.php" tests="2" assertions="1" errors="0" warnings="0" failures="0" skipped="1" time="0.1">
    <testcase name="testRuns" class="Foo\SkipTest" classname="Foo.SkipTest" file="/x/SkipTest.php" line="5" assertions="1" time="0.05"/>
    <testcase name="testSkips" class="Foo\SkipTest" classname="Foo.SkipTest" file="/x/SkipTest.php" line="9" assertions="0" time="0.05"><skipped/></testcase>
  </testsuite>
</testsuites>
XML
  php "$MERGE" "$skip" "$skip/report.xml" >/dev/null
  check "a skipped test passes by default" test "$?" -eq 0
  php "$MERGE" "$skip" "$skip/report.xml" --fail-on-skipped >/dev/null
  check "with --fail-on-skipped a skipped test is red" test "$?" -eq 1
  check "php.sh passes the skip switch on" grep -q 'PHP_TEST_FAIL_ON_SKIPPED:-}" = 1 ] && filtered+=(--fail-on-skipped)' "$PHP_SH"

  # A report that cannot be written is a failed run, and none is left behind.
  ro="$WORK/ro"
  mkdir -p "$ro"
  chmod 555 "$ro"
  php "$MERGE" "$run" "$ro/report.xml" >/dev/null 2>&1
  check "a report that cannot be written fails the run" test "$?" -eq 1
  check "no partial report is left" test ! -e "$ro/report.xml.partial"
  chmod 755 "$ro"

  # A unit named in the run that never started is in the report as not done.
  mk_unit "$none" eee Foo/QueuedTest.php 0 1
  rm -f "$none/units/eee.rc" "$none/units/eee.xml" "$none/units/eee.log"
  php "$MERGE" "$none" "$none/report.xml" >/dev/null
  check "a unit that never started is red" bash -c 'test "$1" -eq 1 && grep -q "QueuedTest.php did not finish" "$2"' _ "$?" "$none/report.xml"
fi

# --- run mode, with stand-ins for php, curl, docker and ddev ---
if ! command -v php >/dev/null 2>&1; then
  echo "skip run-mode checks: no php on this machine"
else
  REAL_PHP="$(command -v php)"
  STUB="$WORK/stub"
  PIDS="$WORK/stand-in.pids"
  SBIN="$WORK/standin-bin"
  mkdir -p "$STUB" "$SBIN" "$WORK/tikcache"
  : >"$PIDS"

  # The stand-in php. It reads PHP_STUB_DIR; php.sh never does.
  cat >"$SBIN/php" <<'STANDIN'
#!/bin/bash
S="${PHP_STUB_DIR:-}"
phpunit=0 lt=0 junit="" prev=""
for a in "$@"; do
  [ "$a" = vendor/bin/phpunit ] && phpunit=1
  [ "$a" = --list-tests ] && lt=1
  [ "$prev" = --log-junit ] && junit="$a"
  prev="$a"
done
if [ "$phpunit" = 1 ] && [ "$lt" = 1 ]; then
  if [ -f "$S/list.sleep" ]; then
    echo $$ >"$S/list.pid"
    echo $$ >>"@PIDS@"
  fi
  printf 'list %s\n' "${@: -1}" >>"$S/calls"
  [ -f "$S/list.sleep" ] && exec sleep "$(cat "$S/list.sleep")"
  [ -f "$S/list.txt" ] && cat "$S/list.txt"
  exit "$(cat "$S/list.rc" 2>/dev/null || echo 0)"
fi
if [ "$phpunit" = 1 ]; then
  printf 'run %s\n' "$*" >>"$S/calls"
  [ -f "$S/run.sleep" ] && sleep "$(cat "$S/run.sleep")"
  cat >"$junit" <<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<testsuites>
  <testsuite name="Stand\In" tests="1" assertions="1" errors="0" warnings="0" failures="0" skipped="0" time="0.1">
    <testcase name="testIt" class="Stand\In" classname="Stand.In" assertions="1" time="0.1"/>
  </testsuite>
</testsuites>
XML
  exit 0
fi
if [ "${1:-}" = -r ]; then
  if [ -f "$S/warm.sleep" ]; then
    echo $$ >"$S/warm.pid"
    echo $$ >>"@PIDS@"
  fi
  printf 'warm\n' >>"$S/calls"
  [ -f "$S/warm.real" ] && exec "@REAL_PHP@" "$@"
  [ -f "$S/warm.sleep" ] && exec sleep "$(cat "$S/warm.sleep")"
  exit "$(cat "$S/warm.rc" 2>/dev/null || echo 0)"
fi
exec "@REAL_PHP@" "$@"
STANDIN
  sed -i -e "s|@PIDS@|$PIDS|g" -e "s|@REAL_PHP@|$REAL_PHP|g" "$SBIN/php"
  # The stand-in curl reaches no network: it waits, then ends with nothing
  # fetched, so the vocab script fails its hash check.
  cat >"$SBIN/curl" <<'STANDIN'
#!/bin/bash
S="${PHP_STUB_DIR:-}"
echo $$ >"$S/curl.pid"
echo $$ >>"@PIDS@"
exec sleep "$(cat "$S/curl.sleep" 2>/dev/null || echo 0)"
STANDIN
  sed -i -e "s|@PIDS@|$PIDS|g" "$SBIN/curl"
  chmod +x "$SBIN/php" "$SBIN/curl"

  FIXR="test-results/php/selftest-$$/r/tests/src"
  mkdir -p "$REPO/$FIXR/Unit"
  printf '<?php\nclass RunUnitTest extends \\PHPUnit\\Framework\\TestCase {\n  public function testIt() {}\n}\n' >"$REPO/$FIXR/Unit/RunUnitTest.php"

  WRAP=()
  # A pid is alive when it exists and is not a zombie.
  alive() { [ -d "/proc/$1" ] && ! grep -q '^State:[[:space:]]*Z' "/proc/$1/status" 2>/dev/null; }
  stub_reset() { rm -rf "$STUB"; mkdir -p "$STUB"; }
  # Starts php.sh --direct in the background for a case and sets BG_PID. The
  # run folder is run-selftest-<pid>-<case>; output goes to out-<case>.txt.
  launch() { # case, php.sh arguments...
    local c="$1"
    shift
    PATH="$SBIN:$PATH" PHP_STUB_DIR="$STUB" TIKTOKEN_CACHE_DIR="$WORK/tikcache" PHP_TEST_PARALLEL=1 \
      "${WRAP[@]+"${WRAP[@]}"}" bash "$PHP_SH" --direct --run-id "selftest-$$-$c" "$@" >"$WORK/out-$c.txt" 2>&1 &
    BG_PID=$!
  }
  run_php() { # case, php.sh arguments... ; sets RUN_RC
    launch "$@"
    wait "$BG_PID"
    RUN_RC=$?
  }
  report_of() { echo "$REPO/test-results/php/run-selftest-$$-$1/report.xml"; }
  last_line() { tail -n 1 "$WORK/out-$1.txt"; }
  calls_count() { # prefix
    grep -c "^$1" "$STUB/calls" 2>/dev/null || true
  }
  # Waits up to 20 seconds for a condition (a command), polling.
  wait_for() {
    local i
    for i in $(seq 1 80); do
      "$@" && return 0
      sleep 0.25
    done
    return 1
  }
  # Ends whatever a case left behind, with KILL.
  reap() {
    local p
    if [ -n "${BG_PID:-}" ]; then
      kill -KILL "$BG_PID" 2>/dev/null
      wait "$BG_PID" 2>/dev/null
    fi
    while read -r p; do
      [ -n "$p" ] && kill -KILL "$p" 2>/dev/null
    done <"$PIDS"
    BG_PID=""
    return 0
  }
  UNIT_FIX="$FIXR/Unit/RunUnitTest.php"

  stub_reset
  echo 0 >"$STUB/warm.rc"
  run_php direct --kind unit "$UNIT_FIX"
  check "a direct run with stand-ins runs the unit and prints its report path last" bash -c '
    [ "$1" -eq 0 ] && [ "$(grep -c "^run" "$2/calls")" -eq 1 ] && grep "^run" "$2/calls" | grep -q RunUnitTest.php \
      && [ "$3" = "$4" ] && [ -f "$4" ]' _ "$RUN_RC" "$STUB" "$(last_line direct)" "$(report_of direct)"

  # PHP_TEST_JOBS sets the number of calls at once, up to the pool's own limit.
  for jobs in "3 3" "50 6"; do
    stub_reset
    echo 0 >"$STUB/warm.rc"
    WRAP=(env -u PHP_TEST_PARALLEL PHP_TEST_JOBS="${jobs% *}")
    run_php "jobs${jobs% *}" --kind unit "$UNIT_FIX"
    WRAP=()
    check "PHP_TEST_JOBS=${jobs% *} runs ${jobs#* } light calls at a time" \
      grep -q "from pool-light, ${jobs#* } at a time" "$WORK/out-jobs${jobs% *}.txt"
  done

  stub_reset
  echo 1 >"$STUB/warm.rc"
  run_php warmfail --kind unit "$UNIT_FIX"
  check "a failed warm-up still reports every selected unit as not finished" bash -c '
    [ "$1" -eq 1 ] && ! grep -q "^run" "$2/calls" && [ "$3" = "$4" ] && grep -q "RunUnitTest.php did not finish" "$4"' \
    _ "$RUN_RC" "$STUB" "$(last_line warmfail)" "$(report_of warmfail)"

  # The warm-up against small stand-in bootstraps, run by the real php in a copy
  # of the runner: the two copies are required only where core writes them.
  MINI="$WORK/mini"
  mkdir -p "$MINI/scripts/test" "$MINI/html/core/tests" "$MINI/html/sites" "$MINI/tests/phpunit" "$MINI/html/modules/custom/m/tests/src/Unit"
  cp "$PHP_SH" "$MERGE" "$MINI/scripts/test/"
  cp "$REPO/$UNIT_FIX" "$MINI/html/modules/custom/m/tests/src/Unit/"
  mini_run() { # case, bootstrap body; sets RUN_RC
    stub_reset
    : >"$STUB/warm.real"
    rm -rf "$MINI/html/sites/simpletest"
    printf '<?php\n%s\n' "$2" >"$MINI/html/core/tests/bootstrap.php"
    (cd "$MINI" && PATH="$SBIN:$PATH" PHP_STUB_DIR="$STUB" PHP_TEST_PARALLEL=1 \
      bash scripts/test/php.sh --direct --run-id "$1" --kind unit html/modules/custom/m) >"$WORK/out-$1.txt" 2>&1
    RUN_RC=$?
  }
  writer='final class ClassWriter { public static function mutateTestBase(array $f): void { $d = dirname(__DIR__, 2) . "/sites/simpletest"; mkdir($d); foreach ($f as $n) { file_put_contents("$d/$n", "x"); } } }'
  mini_run mini-none '$ready = TRUE;'
  check "a bootstrap that writes no copies (Drupal 11.4) lets the tests run" bash -c '[ "$1" -eq 0 ] && grep -q "^run" "$2/calls"' _ "$RUN_RC" "$STUB"
  mini_run mini-both "$writer ClassWriter::mutateTestBase(['Assert.php', 'TestCase.php']); chdir(dirname(__DIR__, 2));"
  check "a bootstrap that writes both copies (Drupal 10) lets the tests run" bash -c '[ "$1" -eq 0 ] && grep -q "^run" "$2/calls"' _ "$RUN_RC" "$STUB"
  mini_run mini-one "$writer ClassWriter::mutateTestBase(['Assert.php']);"
  check "a bootstrap that should write both copies and misses one stops the run" bash -c '
    [ "$1" -eq 1 ] && ! grep -q "^run" "$2/calls" && grep -q "did not write .*/TestCase.php" "$3"' _ "$RUN_RC" "$STUB" "$WORK/out-mini-one.txt"
  mini_run mini-broken 'throw new Exception("broken bootstrap");'
  check "a bootstrap that fails stops the run" bash -c '[ "$1" -eq 1 ] && ! grep -q "^run" "$2/calls" && grep -q "broken bootstrap" "$3"' _ "$RUN_RC" "$STUB" "$WORK/out-mini-broken.txt"

  # Helpers for the signal cases.
  not_alive() { ! alive "$1"; }
  has_file() { [ -s "$1" ]; }
  has_call() { grep -q "^$1" "$STUB/calls" 2>/dev/null; }
  # Sends TERM to the background php.sh and waits up to 20 seconds for it to end.
  # RUN_RC is its exit status, or 999 when it did not end.
  stop_run() {
    kill -TERM "$BG_PID" 2>/dev/null
    if wait_for not_alive "$BG_PID"; then
      wait "$BG_PID"
      RUN_RC=$?
    else
      RUN_RC=999
    fi
  }
  # True when the pid in a file is gone within 5 seconds.
  pid_gone() {
    local pid i
    pid="$(cat "$1" 2>/dev/null)"
    [ -n "$pid" ] || return 1
    for i in 1 2 3 4 5 6 7 8 9 10 11 12 13 14 15 16 17 18 19 20; do
      alive "$pid" || return 0
      sleep 0.25
    done
    return 1
  }

  mkdir -p "$REPO/$FIXR/Kernel"
  printf '<?php\nclass RunKernelTest extends \\PHPUnit\\Framework\\TestCase {\n  public function testIt() {}\n}\n' >"$REPO/$FIXR/Kernel/RunKernelTest.php"
  KERNEL_FIX="$FIXR/Kernel/RunKernelTest.php"

  # A stop during the tokenizer download.
  stub_reset
  echo 60 >"$STUB/curl.sleep"
  launch stopdl --kind kernel "$KERNEL_FIX"
  wait_for has_file "$STUB/curl.pid"
  stop_run
  check "a stop during the tokenizer download ends the run and the download" bash -c '[ "$1" -eq 143 ]' _ "$RUN_RC"
  check "a stop during the tokenizer download leaves no download process" pid_gone "$STUB/curl.pid"
  reap

  # The download has its own time limit.
  stub_reset
  echo 60 >"$STUB/curl.sleep"
  echo 1 >"$STUB/warm.rc"
  WRAP=(timeout -k 5 30)
  PHP_TEST_VOCAB_TIMEOUT=2 run_php vocablimit --kind kernel "$KERNEL_FIX"
  WRAP=()
  check "the tokenizer download stops at its own time limit" bash -c '[ "$1" -eq 1 ] && grep -q "tokenizer vocab" "$2"' _ "$RUN_RC" "$WORK/out-vocablimit.txt"
  check "the tokenizer download that hit its limit is gone" pid_gone "$STUB/curl.pid"
  reap

  # A stop during the warm-up.
  stub_reset
  echo 60 >"$STUB/warm.sleep"
  launch stopwarm --kind kernel "$KERNEL_FIX"
  wait_for has_call warm
  stop_run
  check "a stop during the warm-up ends the run" bash -c '[ "$1" -eq 143 ]' _ "$RUN_RC"
  check "a stop during the warm-up leaves no warm-up process" pid_gone "$STUB/warm.pid"
  reap

  # A stop of the outer (default mode) run prints the report path last.
  DBIN="$WORK/standin-docker"
  mkdir -p "$DBIN"
  printf '#!/bin/sh\nexit 1\n' >"$DBIN/ddev"
  cat >"$DBIN/docker" <<'STANDIN'
#!/bin/bash
S="${PHP_STUB_DIR:-}"
for a in "$@"; do
  case "$a" in
    *State.Running*) echo true; exit 0 ;;
    *Mounts*) echo "@REPO@"; exit 0 ;;
    scripts/test/php.sh)
      echo $$ >"$S/docker.pid"
      echo $$ >>"@PIDS@"
      exec sleep 60 ;;
  esac
done
exit 0
STANDIN
  sed -i -e "s|@PIDS@|$PIDS|g" -e "s|@REPO@|$(cd "$REPO" && pwd -P)|g" "$DBIN/docker"
  chmod +x "$DBIN/docker" "$DBIN/ddev"
  stub_reset
  PATH="$DBIN:$PATH" PHP_STUB_DIR="$STUB" bash "$PHP_SH" --kind unit "$UNIT_FIX" >"$WORK/out-outer.txt" 2>&1 &
  BG_PID=$!
  wait_for has_file "$STUB/docker.pid"
  stop_run
  check "a stopped outer run prints the report path last" bash -c '
    [ "$1" -eq 143 ] && [[ "$(tail -n 1 "$2")" =~ ^$3/test-results/php/run-[0-9TZ]+-[0-9]+/report\.xml$ ]]' \
    _ "$RUN_RC" "$WORK/out-outer.txt" "$(cd "$REPO" && pwd -P)"
  check "a stopped outer run leaves no inner process" pid_gone "$STUB/docker.pid"
  reap

  # A browser test file is split only when PHPUnit lists the same methods.
  mkdir -p "$REPO/$FIXR/Functional"
  cat >"$REPO/$FIXR/Functional/RunSplitTest.php" <<'PHP'
<?php
class RunSplitTest extends \Drupal\Tests\BrowserTestBase {
  use SomeHelperTrait;
  public function testA() {}
  public function testB() {}
}
PHP
  cat >"$REPO/$FIXR/Functional/RunWholeTest.php" <<'PHP'
<?php
class RunWholeTest extends SomeOtherBase {
  public function testA() {}
  public function testB() {}
  public function testC() {}
  public function testD() {}
}
PHP
  SPLIT_FIX="$FIXR/Functional/RunSplitTest.php"
  WHOLE_FIX="$FIXR/Functional/RunWholeTest.php"
  export SIMPLETEST_DB=mysql://x:x@localhost/x SIMPLETEST_BASE_URL=http://localhost
  list_of() { # method...: a stand-in PHPUnit list for RunSplitTest
    local m
    echo "Available test(s):"
    for m in "$@"; do
      printf ' - Drupal\\Tests\\x\\Functional\\RunSplitTest::%s\n' "$m"
    done
  }
  runs_with_filter() { grep -c '^run.*--filter' "$STUB/calls" 2>/dev/null || true; }
  runs_total() { grep -c '^run' "$STUB/calls" 2>/dev/null || true; }

  stub_reset
  list_of testA 'testA"set::with::colons"' testB >"$STUB/list.txt"
  run_php splitmatch --kind functional "$SPLIT_FIX"
  check "a split file whose PHPUnit list matches runs method by method" bash -c '
    [ "$1" -eq 0 ] && [ "$2" -eq 2 ] && [ "$3" -eq 2 ]' _ "$RUN_RC" "$(runs_total)" "$(runs_with_filter)"

  stub_reset
  list_of testA 'testA"set::with::colons"' testB >"$STUB/list.txt"
  shard_method="$(bash "$PHP_SH" --direct --list --kind functional --shard 1/2 "$SPLIT_FIX" 2>/dev/null | sed -n 's/^.*:://p')"
  run_php splitshard --kind functional --shard 1/2 "$SPLIT_FIX"
  check "with a shard, a matching file runs only that shard's method" bash -c '
    [ "$1" -eq 0 ] && [ "$2" -eq 1 ] && [ "$3" -eq 1 ] && [ -n "$4" ] && grep "^run" "$5/calls" | grep -qF -- "--filter /::$4( |\$)/"' \
    _ "$RUN_RC" "$(runs_total)" "$(runs_with_filter)" "$shard_method" "$STUB"

  stub_reset
  list_of testA testB testFromTrait >"$STUB/list.txt"
  run_php splitextra --kind functional "$SPLIT_FIX"
  check "a split file with a test PHPUnit sees and the scan does not runs whole" bash -c '
    [ "$1" -eq 0 ] && [ "$2" -eq 1 ] && [ "$3" -eq 0 ] && grep "^run" "$4/calls" | grep -q RunSplitTest.php && ! grep -q "did not finish" "$5"' \
    _ "$RUN_RC" "$(runs_total)" "$(runs_with_filter)" "$STUB" "$(report_of splitextra)"

  stub_reset
  echo 255 >"$STUB/list.rc"
  run_php splitnolist --kind functional "$SPLIT_FIX"
  check "a split file PHPUnit cannot list runs whole" bash -c '
    [ "$1" -eq 0 ] && [ "$2" -eq 1 ] && [ "$3" -eq 0 ]' _ "$RUN_RC" "$(runs_total)" "$(runs_with_filter)"

  stub_reset
  echo 60 >"$STUB/list.sleep"
  launch stoplist --kind functional "$SPLIT_FIX"
  wait_for has_call list
  stop_run
  check "a stop during a PHPUnit list call ends the run" bash -c '[ "$1" -eq 143 ]' _ "$RUN_RC"
  check "a stop during a PHPUnit list call leaves no list process" pid_gone "$STUB/list.pid"
  reap

  stub_reset
  echo 4 >"$STUB/run.sleep"
  PHP_TEST_FILE_TIMEOUT=2 run_php wholetime --kind functional "$WHOLE_FIX"
  check "a whole browser test file gets the time limit times its test count" test "$RUN_RC" -eq 0

  check "no stand-in process is left" bash -c '
    while read -r p; do
      [ -n "$p" ] && [ -d "/proc/$p" ] && ! grep -q "^State:[[:space:]]*Z" "/proc/$p/status" 2>/dev/null && exit 1
    done <"$1"
    exit 0' _ "$PIDS"
fi

echo
if [ "$FAILS" -eq 0 ]; then
  echo "all checks passed"
  exit 0
fi
echo "$FAILS check(s) failed"
exit 1
