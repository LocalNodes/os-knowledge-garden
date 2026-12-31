#!/usr/bin/env bash
# Runs our PHPUnit tests and writes one merged JUnit report.
#
# The default mode runs inside this worktree's own DDEV web container.
# --direct runs with the local php, from the repo root (for CI with no DDEV).
# Run it from anywhere in a lane worktree: the root is found from this file.
set -uo pipefail

# The repo root is found from this file's place, never from git: in a linked
# worktree .git is a file that points into a checkout the container does not
# mount, so git does not work inside the container.
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd -P)"
CALLER_PWD="$PWD"

# Whether the web3 contrib modules are in the default selection. --web3-contrib
# and --custom-only override it. Off, because one of their tests is red today
# (siwe_login's EmailClaimLockTest); turn it on once the whole set is green.
WEB3_DEFAULT=off
WEB3_MODULES=(siwe_login safe_smart_accounts group_treasury safe_governance gas_sponsor)

usage() {
  cat <<EOF
Usage: bash scripts/test/php.sh [options] [path ...]

Runs the PHPUnit tests under html/modules/custom and writes one merged JUnit
report. The web3 contrib modules (${WEB3_MODULES[*]})
are in the default selection: $([ "$WEB3_DEFAULT" = on ] && echo yes || echo no).
$([ "$WEB3_DEFAULT" = on ] || echo "They stay out until all of their tests pass: siwe_login's EmailClaimLockTest is red today.")

Modes
  (default)       Runs inside this worktree's own DDEV web container. It stops
                  with exit 2 when that container is not running or serves
                  another folder.
  --direct        Runs with the local php from the repo root, for CI with no
                  DDEV. Functional tests then need SIMPLETEST_DB and
                  SIMPLETEST_BASE_URL in the environment.

Selection
  path ...        Test files or folders (repo-relative, or absolute under the
                  repo) to run instead of the default selection.
  --kind K        Only unit, kernel or functional tests. Repeat it or give a
                  comma list. Under tests/src, Unit/ is unit, Functional*/ is
                  functional and anything else is kernel.
  --shard I/N     Keep the I-th of N shards (I counts from 1). Each shard is a
                  fixed split of the same tree; the N shards of a kind cover
                  every test unit once.
  --filter P      Run every selected file as one call with this PHPUnit filter.
  --web3-contrib  Also run the web3 contrib modules' tests.
  --custom-only   Leave the web3 contrib modules out.
  --list          Print "<kind> <unit>" lines for the selection and run nothing.
                  It needs no DDEV, and it only reads files. A Functional unit
                  is one test method (path::method); a Unit or Kernel unit is
                  one file. A browser test file that uses @depends or a Depends
                  attribute, or declares a test method over more than one line,
                  is one unit.
  --help          This text.

Environment
  PHP_TEST_FILE_TIMEOUT  Seconds one phpunit call may run (default 900).
  PHP_TEST_VOCAB_TIMEOUT  Seconds the tokenizer vocab download may take (default 120).
  PHP_TEST_PARALLEL      Lowers the number of parallel calls; it never raises it.
  PHP_TEST_JOBS          Runs this many calls at once, whatever the machine's load
                         (at most 6 light and 4 Functional calls). For a
                         machine that does nothing else, such as a CI runner.
  PHP_TEST_FAIL_ON_SKIPPED  1 makes a skipped or incomplete test red (CI sets it).

Browser test files
  A browser test file is split into one call per test method only when
  PHPUnit's own list for the file holds exactly the methods the scan found.
  Before running, a run asks PHPUnit for each split file's tests (after the
  warm-up, in the run's own environment) and runs the file whole when that list
  cannot be had or differs from the scan's. In a sharded run every shard that
  holds a method of such a file then runs it whole. --list reads files only.

Output
  The merged report is test-results/php/run-<time>-<pid>/report.xml. Git ignores
  test-results/. The last line of output is the path of the report.

Exit codes
  0  at least one test ran and nothing was red
  1  a test failed or errored, a file crashed or hit its time limit, or no test ran
  2  usage or setup error (nothing ran)
  143  stopped by a signal; the report holds what had finished

Naming a target for red evidence
  Use the testcase's classname attribute, then #, then the method:
    Drupal.Tests.<module>.<Kind>.<Class>#<method>
  for example Drupal.Tests.localnodes_platform.Unit.CommonsNameTest#testOf.
  A bare method name works only when it is unique in the report. Never use the
  class name with backslashes: the checker does not match it.
EOF
}

die() {
  echo "php.sh: $2" >&2
  exit "$1"
}

MODE=ddev
LIST=0
KINDS=""
SHARD=""
USER_FILTER=""
WEB3="$WEB3_DEFAULT"
RUN_ID=""
PATHS=()
while [ $# -gt 0 ]; do
  case "$1" in
    -h|--help) usage; exit 0 ;;
    --direct) MODE=direct ;;
    --list) LIST=1 ;;
    --kind) [ $# -ge 2 ] || die 2 "--kind needs a value"; KINDS="$KINDS,$2"; shift ;;
    --kind=*) KINDS="$KINDS,${1#--kind=}" ;;
    --shard) [ $# -ge 2 ] || die 2 "--shard needs a value like 1/3"; SHARD="$2"; shift ;;
    --shard=*) SHARD="${1#--shard=}" ;;
    --filter) [ $# -ge 2 ] || die 2 "--filter needs a pattern"; USER_FILTER="$2"; shift ;;
    --filter=*) USER_FILTER="${1#--filter=}" ;;
    --web3-contrib) WEB3=on ;;
    --custom-only) WEB3=off ;;
    --run-id) RUN_ID="${2:-}"; shift ;;
    --) shift; PATHS+=("$@"); break ;;
    -*) die 2 "unknown option $1 (see --help)" ;;
    *) PATHS+=("$1") ;;
  esac
  shift
done

KIND_LIST=""
if [ -n "$KINDS" ]; then
  IFS=',' read -r -a _kinds <<<"$KINDS"
  for k in "${_kinds[@]}"; do
    [ -z "$k" ] && continue
    case "$k" in
      unit|kernel|functional) KIND_LIST="$KIND_LIST,$k" ;;
      *) die 2 "unknown kind '$k': use unit, kernel or functional" ;;
    esac
  done
fi
[ -n "$KIND_LIST" ] || KIND_LIST=",unit,kernel,functional"
KIND_LIST="$KIND_LIST,"

SHARD_I=""
SHARD_N=""
if [ -n "$SHARD" ]; then
  [[ "$SHARD" =~ ^([0-9]+)/([0-9]+)$ ]] || die 2 "--shard must look like 1/3, not '$SHARD'"
  SHARD_I="${BASH_REMATCH[1]}"
  SHARD_N="${BASH_REMATCH[2]}"
  { [ "$SHARD_N" -ge 1 ] && [ "$SHARD_I" -ge 1 ] && [ "$SHARD_I" -le "$SHARD_N" ]; } \
    || die 2 "--shard $SHARD is out of range: I must be from 1 to N"
fi

# Turns a path the caller gave into one relative to the repo root. The caller
# may pass an absolute host path or one relative to another folder, and neither
# exists inside the container.
to_rel() {
  local abs
  case "$1" in
    /*) abs="$(realpath -m -- "$1")" ;;
    *) abs="$(realpath -m -- "$CALLER_PWD/$1")" ;;
  esac
  if [ "$abs" = "$ROOT" ]; then
    echo "."
  elif [[ "$abs" == "$ROOT"/* ]]; then
    echo "${abs#"$ROOT"/}"
  else
    echo "php.sh: $1 is outside the repo $ROOT" >&2
    return 1
  fi
}

REL_PATHS=()
for p in "${PATHS[@]+"${PATHS[@]}"}"; do
  r="$(to_rel "$p")" || exit 2
  [ -e "$ROOT/$r" ] || die 2 "$p does not exist"
  REL_PATHS+=("$r")
done

cd "$ROOT" || exit 2

# --- Selection: which test units, in run order (heaviest first). ---

# Prints the test files to look at.
select_files() {
  local p m d
  if [ "${#REL_PATHS[@]}" -gt 0 ]; then
    for p in "${REL_PATHS[@]}"; do
      if [ -f "$p" ]; then
        echo "$p"
      else
        find "$p" -path '*/tests/src/*' -name '*Test.php' -type f
      fi
    done
    return
  fi
  find html/modules/custom -path '*/tests/src/*' -name '*Test.php' -type f
  if [ "$WEB3" = on ]; then
    for m in "${WEB3_MODULES[@]}"; do
      d="html/modules/contrib/$m"
      if [ -d "$d" ]; then
        find "$d" -path '*/tests/src/*' -name '*Test.php' -type f
      else
        echo "php.sh: $d is missing, skipped" >&2
      fi
    done
  fi
}

# Prints "<weight> <kind> <unit>" lines (tab separated). A unit or kernel file
# is one unit, weighed at 5 seconds a test method. A Functional test method is
# one unit (path::method) weighed at 150 seconds, since each one installs the
# whole profile. A Functional file stays one unit when a user filter is given,
# or when this scan may not see all its tests or must not split them: no method
# found, a test marked by annotation or attribute, a test that depends on
# another (@depends or a Depends attribute), a test method declared over more
# than one line, or a class that does not extend the browser test base directly
# (inherited tests). Every file named is printed, even an empty one, so a file
# that runs no test still shows as a unit. This is a scan of files only: a run
# then checks each split file against PHPUnit's own list (split_check below).
unit_lines() {
  xargs -r -d '\n' awk -v wanted="$KIND_LIST" -v byfile="$([ -n "$USER_FILTER" ] && echo 1 || echo 0)" '
    function kind(f) {
      if (f ~ /\/tests\/src\/Unit\//) return "unit"
      if (f ~ /\/tests\/src\/Functional[^\/]*\//) return "functional"
      return "kernel"
    }
    BEGIN {
      for (a = 1; a < ARGC; a++) {
        files[++n] = ARGV[a]; count[ARGV[a]] = 0; opaque[ARGV[a]] = 1
      }
    }
    /^[ \t]*((abstract|final)[ \t]+)*class[ \t].*[ \t]extends[ \t]+\\?([A-Za-z0-9_]+\\)*(BrowserTestBase|WebDriverTestBase)([ \t{]|$)/ {
      opaque[FILENAME] = 0
    }
    /@test([^A-Za-z0-9_]|$)|#\[[ \t]*\\?([A-Za-z0-9_]+\\)*Test[ \t]*[\](]/ { marked[FILENAME] = 1 }
    /@[Dd][Ee][Pp][Ee][Nn][Dd][Ss]([^A-Za-z0-9_]|$)/ { marked[FILENAME] = 1 }
    /#\[.*Depends/ { marked[FILENAME] = 1 }
    /^[ \t]*use[ \t].*[^A-Za-z0-9_]Depends/ { marked[FILENAME] = 1 }
    /function|public|protected|private|final|static|abstract/ {
      # Without its modifiers, a line that is only "function", only modifier
      # words, or "function" and a test name with no "(" is a declaration cut
      # over two lines.
      t = $0
      sub(/^[ \t]+/, "", t)
      sub(/[ \t\r]+$/, "", t)
      while (match(t, /^(public|protected|private|final|static|abstract)[ \t]+/)) t = substr(t, RLENGTH + 1)
      if (t ~ /^(function|public|protected|private|final|static|abstract)$/ \
        || t ~ /^function[ \t]+test[A-Za-z0-9_]*[^A-Za-z0-9_(]*$/) marked[FILENAME] = 1
    }
    /^[ \t]*((public|final|static)[ \t]+)*function[ \t]+test[A-Za-z0-9_]*[ \t]*\(/ {
      m = $0
      sub(/^[ \t]*((public|final|static)[ \t]+)*function[ \t]+/, "", m)
      sub(/[ \t]*\(.*/, "", m)
      methods[FILENAME, ++count[FILENAME]] = m
    }
    END {
      for (i = 1; i <= n; i++) {
        f = files[i]; k = kind(f)
        if (index(wanted, "," k ",") == 0) continue
        c = count[f]
        if (k == "functional" && !byfile && c > 0 && !opaque[f] && !marked[f]) {
          for (j = 1; j <= c; j++) printf "150\t%s\t%s::%s\n", k, f, methods[f, j]
        } else if (k == "functional") {
          printf "%d\t%s\t%s\n", (c > 0 ? c * 150 : 150), k, f
        } else {
          printf "%d\t%s\t%s\n", (c > 0 ? c * 5 : 5), k, f
        }
      }
    }'
}

# Keeps the I-th of N shards: heaviest first, each unit to the lightest shard
# so far, ties to the lowest index. Same tree, same split; no timings are read.
shard_filter() {
  if [ -z "$SHARD_N" ]; then
    cat
    return
  fi
  awk -F'\t' -v n="$SHARD_N" -v want="$SHARD_I" '
    BEGIN { for (k = 1; k <= n; k++) load[k] = 0 }
    {
      best = 1
      for (k = 2; k <= n; k++) if (load[k] < load[best]) best = k
      load[best] += $1
      if (best == want) print
    }'
}

select_units() {
  select_files | LC_ALL=C sort -u | unit_lines | LC_ALL=C sort -t "$(printf '\t')" -k1,1nr -k3,3 | shard_filter
}

if [ "$LIST" -eq 1 ]; then
  select_units | awk -F'\t' '{ print $2 " " $3 }'
  exit 0
fi

# --- DDEV mode: find this worktree's web container and run inside it. ---
if [ "$MODE" = ddev ] && [ -z "${PHP_TEST_INNER:-}" ]; then
  NAME=""
  if command -v ddev >/dev/null 2>&1; then
    NAME="$(ddev describe -j 2>/dev/null | python3 -c 'import json,sys
for line in sys.stdin:
    try:
        print(json.loads(line)["raw"]["name"])
        break
    except Exception:
        pass' 2>/dev/null)"
  fi
  if [ -z "$NAME" ]; then
    for f in "$ROOT/.ddev/config.local.yaml" "$ROOT/.ddev/config.yaml"; do
      [ -f "$f" ] || continue
      NAME="$(sed -n 's/^name:[[:space:]]*//p' "$f" | head -n 1 | tr -d "\"' \r")"
      [ -n "$NAME" ] && break
    done
  fi
  [ -n "$NAME" ] || NAME="$(basename "$ROOT")"
  CONTAINER="ddev-$NAME-web"

  [ "$(docker inspect -f '{{.State.Running}}' "$CONTAINER" 2>/dev/null)" = true ] \
    || die 2 "the web container $CONTAINER is not running: start the project with 'ddev start'"
  SOURCE="$(docker inspect -f '{{range .Mounts}}{{if eq .Destination "/var/www/html"}}{{.Source}}{{end}}{{end}}' "$CONTAINER" 2>/dev/null)"
  [ -n "$SOURCE" ] && [ "$(realpath -m -- "$SOURCE")" = "$ROOT" ] \
    || die 2 "the container $CONTAINER serves another folder ($SOURCE), not $ROOT: start this folder's own DDEV project"

  RUN_ID="$(date -u +%Y%m%dT%H%M%SZ)-$$"

  # The same options again, with the paths now relative to the repo root.
  INNER_ARGS=(--direct --run-id "$RUN_ID")
  [ "$KIND_LIST" = ",unit,kernel,functional," ] || INNER_ARGS+=(--kind "${KIND_LIST#,}")
  [ -z "$SHARD" ] || INNER_ARGS+=(--shard "$SHARD")
  [ -z "$USER_FILTER" ] || INNER_ARGS+=(--filter "$USER_FILTER")
  [ "$WEB3" = "$WEB3_DEFAULT" ] || INNER_ARGS+=("$([ "$WEB3" = on ] && echo --web3-contrib || echo --custom-only)")
  INNER_ARGS+=(-- "${REL_PATHS[@]+"${REL_PATHS[@]}"}")

  EXEC_USER="$(id -u):$(id -g)"
  docker exec --user "$EXEC_USER" -e HOME=/tmp \
    -e SIMPLETEST_DB=mysql://db:db@db:3306/db -e SIMPLETEST_BASE_URL=http://localhost \
    -e PHP_TEST_INNER=1 -e PHP_TEST_FILE_TIMEOUT -e PHP_TEST_VOCAB_TIMEOUT -e PHP_TEST_PARALLEL -e PHP_TEST_JOBS -e PHP_TEST_FAIL_ON_SKIPPED \
    -w /var/www/html "$CONTAINER" bash scripts/test/php.sh "${INNER_ARGS[@]}" &
  EXEC_PID=$!

  # A process started by docker exec lives in the container, outside the
  # caller's process group, so a stop signal sent to the caller never reaches
  # it. This trap asks the inner run to stop (it writes its pid to inner.pid;
  # if the signal comes before that, it is found by its run id). It prints the
  # report path first, so a caller that is stopped too still has it as the
  # last line, then waits a few seconds at most for the inner run to write its
  # report: a timeout wrapper sends a kill a few seconds after its stop signal.
  stop_outer() {
    trap '' TERM INT HUP
    docker exec --user "$EXEC_USER" "$CONTAINER" sh -c '
      pid="$(cat "$1" 2>/dev/null)"
      if [ -n "$pid" ]; then kill -TERM "$pid"; else pkill -TERM -f -- "$2"; fi' _ \
      "/var/www/html/test-results/php/run-$RUN_ID/inner.pid" "[-]-run-id $RUN_ID" >/dev/null 2>&1
    kill -TERM "$EXEC_PID" 2>/dev/null
    local stopped_report="$ROOT/test-results/php/run-$RUN_ID/report.xml" waited=0
    echo "$stopped_report"
    while [ ! -f "$stopped_report" ] && [ "$waited" -lt 20 ]; do
      sleep 0.25
      waited=$((waited + 1))
    done
    exit 143
  }
  trap stop_outer TERM INT HUP

  wait "$EXEC_PID"
  RC=$?
  REPORT="$ROOT/test-results/php/run-$RUN_ID/report.xml"
  [ -f "$REPORT" ] && echo "$REPORT"
  exit "$RC"
fi

# --- Direct run (also the inner half of a DDEV run). ---

kind_of() {
  case "$1" in
    */tests/src/Unit/*) echo unit ;;
    */tests/src/Functional*/*) echo functional ;;
    *) echo kernel ;;
  esac
}

UNITS_FILE_ALL="$(mktemp)"
select_units > "$UNITS_FILE_ALL"
if [ ! -s "$UNITS_FILE_ALL" ]; then
  rm -f "$UNITS_FILE_ALL"
  die 1 "the filter matched no test: no test file was selected"
fi
if grep -q "$(printf '\tfunctional\t')" "$UNITS_FILE_ALL" \
  && { [ -z "${SIMPLETEST_DB:-}" ] || [ -z "${SIMPLETEST_BASE_URL:-}" ]; }; then
  rm -f "$UNITS_FILE_ALL"
  die 2 "Functional tests need SIMPLETEST_DB and SIMPLETEST_BASE_URL in the environment (or leave them out with --kind unit,kernel)"
fi

[ -n "$RUN_ID" ] || RUN_ID="$(date -u +%Y%m%dT%H%M%SZ)-$$"
# Absolute: core's test bootstrap changes directory.
RUN="$ROOT/test-results/php/run-$RUN_ID"
mkdir -p "$RUN/units" "$RUN/browser_output" || exit 2
echo "$$" > "$RUN/inner.pid"
awk -F'\t' '$2 != "functional" { print $3 }' "$UNITS_FILE_ALL" > "$RUN/pool-light.txt"
awk -F'\t' '$2 == "functional" { print $3 }' "$UNITS_FILE_ALL" > "$RUN/pool-functional.txt"
rm -f "$UNITS_FILE_ALL"

export ROOT RUN RUN_ID USER_FILTER
export BROWSERTEST_OUTPUT_DIRECTORY="$RUN/browser_output"

# Every selected unit is named in the run before the set-up steps, so a unit
# that never starts (a failed download or warm-up, a stop, or the runner
# failing) shows in the report as not done.
register_units() {
  local unit id
  while IFS= read -r unit; do
    [ -n "$unit" ] || continue
    id="$(printf %s "$unit" | md5sum | cut -c1-12)"
    printf '%s\n' "$unit" > "$RUN/units/$id.unit"
  done < <(cat "$RUN/pool-light.txt" "$RUN/pool-functional.txt" 2>/dev/null)
}
register_units

# One unit, one phpunit call. The report keeps phpunit's own XML, and a call
# that ends without one still shows up as an error in the merged report.
run_unit() {
  local unit="$1" file="$1" method="" id kind start rc limit n listed filter=()
  [ -e "$RUN/stop" ] && return 0
  case "$unit" in
    *::*) file="${unit%%::*}"; method="${unit##*::}" ;;
  esac
  id="$(printf %s "$unit" | md5sum | cut -c1-12)"
  kind="$(kind_of "$file")"
  printf '%s\n' "$unit" > "$RUN/units/$id.unit"
  limit="${PHP_TEST_FILE_TIMEOUT:-900}"
  if [ -n "$method" ]; then
    filter=(--filter "/::${method}( |\$)/")
  elif [ -n "${USER_FILTER:-}" ]; then
    filter=(--filter "$USER_FILTER")
  fi
  # A whole browser test file gets the time limit once for each of its tests:
  # the larger of the scan's count and the number PHPUnit listed for it.
  if [ -z "$method" ] && [ "$kind" = functional ]; then
    n="$(grep -cE '^[[:space:]]*((public|final|static)[[:space:]]+)*function[[:space:]]+test[A-Za-z0-9_]*[[:space:]]*\(' "$file")"
    if [ -f "$RUN/lists/$id.txt" ]; then
      listed="$(grep -c '::' "$RUN/lists/$id.txt")"
      [ "$listed" -gt "$n" ] && n="$listed"
    fi
    [ "$n" -ge 1 ] || n=1
    limit=$((limit * n))
  fi
  # Unit and kernel tests each get their own SQLite file in memory, so
  # parallel calls never share one. Functional tests use the environment's.
  if [ "$kind" != functional ]; then
    export SIMPLETEST_DB="sqlite://localhost//dev/shm/t-$RUN_ID-$id.sqlite"
  fi
  start=$SECONDS
  # The config path is absolute: some kernel tests start a child php process,
  # and Drupal 10's bootstrap has changed directory by then.
  timeout -k 10 "$limit" php vendor/bin/phpunit -c "$ROOT/html/core/phpunit.xml.dist" \
    --log-junit "$RUN/units/$id.xml" "${filter[@]+"${filter[@]}"}" "$file" > "$RUN/units/$id.log" 2>&1
  rc=$?
  echo "$unit $rc $((SECONDS - start))" > "$RUN/units/$id.rc"
  rm -f "/dev/shm/t-$RUN_ID-$id.sqlite"*
  echo "$([ "$rc" -eq 0 ] && echo ok || echo RED) rc=$rc $((SECONDS - start))s $unit"
  return 0
}
export -f run_unit kind_of

# How many calls at once: half of the idle cores, or PHP_TEST_JOBS when it is
# set, at most $1.
parallel_cap() {
  local load cores c
  load="$(cut -d' ' -f1 /proc/loadavg)"
  cores="$(nproc)"
  c="$(awk -v n="$cores" -v l="$load" -v m="$1" 'BEGIN { c = int((n - l) / 2); if (c < 1) c = 1; if (c > m) c = m; print c }')"
  if [[ "${PHP_TEST_JOBS:-}" =~ ^[0-9]+$ ]] && [ "$PHP_TEST_JOBS" -ge 1 ]; then
    c="$PHP_TEST_JOBS"
    [ "$c" -gt "$1" ] && c="$1"
  fi
  if [[ "${PHP_TEST_PARALLEL:-}" =~ ^[0-9]+$ ]] && [ "$PHP_TEST_PARALLEL" -ge 1 ] && [ "$PHP_TEST_PARALLEL" -lt "$c" ]; then
    c="$PHP_TEST_PARALLEL"
  fi
  echo "$c"
}

XARGS_PID=""
CMD_PID=""
# Runs a command in the background and waits for it, then returns its status.
# Like the pool below, this is so a stop signal is handled at once: bash runs
# a trap only after a foreground child returns. Redirections on the call apply
# to the command.
run_bg() {
  local rc
  "$@" &
  CMD_PID=$!
  wait "$CMD_PID"
  rc=$?
  CMD_PID=""
  return "$rc"
}

# True while the process exists and is not an unreaped zombie.
is_running() {
  [ -d "/proc/$1" ] && ! grep -q '^State:[[:space:]]*Z' "/proc/$1/status" 2>/dev/null
}

# The pool runs in the background and is waited for, because bash runs a trap
# only after a foreground child returns: a foreground xargs would keep the
# pool going after a stop signal.
run_pool() { # list file, max parallel
  local n
  [ -s "$1" ] || return 0
  n="$(parallel_cap "$2")"
  echo "php.sh: $(wc -l < "$1") units from $(basename "$1" .txt), $n at a time"
  xargs -a "$1" -d '\n' -P "$n" -I{} bash -c 'run_unit "$@"' _ {} &
  XARGS_PID=$!
  wait "$XARGS_PID"
  # 123 means a unit was red, which the report shows. Anything above it means
  # xargs itself could not go on, so later units may never have started.
  local xrc=$?
  XARGS_PID=""
  if [ "$xrc" -gt 123 ]; then
    echo "php.sh: the runner for $(basename "$1" .txt) stopped early (xargs exit $xrc)"
    : > "$RUN/dispatch-failed"
  fi
}

merge_report() {
  local filtered=()
  [ -n "$USER_FILTER" ] && filtered=(--filtered)
  [ "${PHP_TEST_FAIL_ON_SKIPPED:-}" = 1 ] && filtered+=(--fail-on-skipped)
  php scripts/test/merge-junit.php "$RUN" "$RUN/report.xml" "${filtered[@]+"${filtered[@]}"}"
}

print_report_path() {
  # In a DDEV run the caller prints the path, so it is the very last line.
  [ -z "${PHP_TEST_INNER:-}" ] && [ -f "$RUN/report.xml" ] && echo "$RUN/report.xml"
  return 0
}

# GNU timeout puts each phpunit in its own process group, so a signal to this
# run does not reach them. Stop the dispatcher first (or the next unit would
# start), then every per-unit command, which every command line names by the
# run folder; each timeout passes the signal on to its phpunit.
on_stop() {
  trap '' TERM INT HUP
  touch "$RUN/stop"
  [ -n "$XARGS_PID" ] && kill -TERM "$XARGS_PID" 2>/dev/null
  pkill -TERM -f -- "--log-junit $RUN/units/" 2>/dev/null
  local waited=0
  # A download, a warm-up or a test list call that is running: signal it and
  # give it a moment to end (a timeout around it ends its command in turn).
  if [ -n "$CMD_PID" ]; then
    kill -TERM "$CMD_PID" 2>/dev/null
    while is_running "$CMD_PID" && [ "$waited" -lt 24 ]; do
      sleep 0.25
      waited=$((waited + 1))
    done
    kill -KILL "$CMD_PID" 2>/dev/null
    waited=0
  fi
  while pgrep -f -- "--log-junit $RUN/units/" >/dev/null 2>&1 && [ "$waited" -lt 40 ]; do
    sleep 0.25
    waited=$((waited + 1))
  done
  pkill -KILL -f -- "--log-junit $RUN/units/" 2>/dev/null
  rm -f /dev/shm/t-"$RUN_ID"-*
  merge_report >/dev/null 2>&1
  print_report_path
  exit 143
}
trap on_stop TERM INT HUP

# Joins core's deprecation ignore list and ours. Notices are counted, not
# failed on. The file is written beside its final name and moved into place.
combined="$ROOT/tests/phpunit/.combined-deprecation-ignore.txt"
cat html/core/.deprecation-ignore.txt tests/phpunit/contrib-deprecations.txt > "$combined.$$" 2>/dev/null \
  && mv "$combined.$$" "$combined"
rm -f "$combined.$$"
export SYMFONY_DEPRECATIONS_HELPER="ignoreFile=$combined&max[total]=999999"

# Some kernel tests index content, and the tokenizer needs its vocab file. It
# is fetched once, hash-checked, ahead of the pools (not needed by unit tests).
if grep -qv '^html/.*/tests/src/Unit/' "$RUN/pool-light.txt" 2>/dev/null || [ -s "$RUN/pool-functional.txt" ]; then
  export TIKTOKEN_CACHE_DIR="${TIKTOKEN_CACHE_DIR:-$ROOT/test-results/php/.tiktoken}"
  vocab_limit=120
  if [[ "${PHP_TEST_VOCAB_TIMEOUT:-}" =~ ^[0-9]+$ ]] && [ "$PHP_TEST_VOCAB_TIMEOUT" -ge 1 ]; then
    vocab_limit="$PHP_TEST_VOCAB_TIMEOUT"
  fi
  # timeout gives the download its own process group and passes a stop signal
  # on to it, so a stop ends the download and any curl under it.
  run_bg timeout -k 5 "$vocab_limit" bash scripts/ci/tiktoken-vocab.sh > "$RUN/tiktoken.log" 2>&1
  vocab_rc=$?
  if [ "$vocab_rc" -eq 124 ]; then
    echo "php.sh: warning: the tokenizer vocab download did not finish within $vocab_limit seconds (see $RUN/tiktoken.log)"
  elif [ "$vocab_rc" -ne 0 ]; then
    echo "php.sh: warning: the tokenizer vocab was not fetched (see $RUN/tiktoken.log)"
  fi
fi

# The test bootstrap runs once here, alone, before anything runs in parallel.
#
# Drupal 10's bootstrap writes rewritten copies of PHPUnit's Assert and TestCase
# into html/sites/simpletest/ and includes them. Two processes that start
# together can include each other's half-written file and fail with a ParseError,
# so there the copies must exist before the pools start. Drupal 11.4's bootstrap
# writes none (it has no ClassWriter call), so none are asked for: old copies
# from an earlier checkout must not decide whether a run may start.
#
# The check for the copies is inside the one call, so the call's status alone
# says whether the warm-up worked. Drupal 10's bootstrap changes directory and
# Drupal 11.4's does not, so the copies are named by absolute path.
# Outside PHPUnit, Drupal 11's deprecation layer cannot start (it asks PHPUnit
# for its configuration), so the warm-up runs with it switched off.
warm_copies=()
if grep -q 'ClassWriter::' html/core/tests/bootstrap.php 2>/dev/null; then
  warm_copies=("$ROOT/html/sites/simpletest/Assert.php" "$ROOT/html/sites/simpletest/TestCase.php")
fi
if ! run_bg env SYMFONY_DEPRECATIONS_HELPER=disabled php -r 'require "html/core/tests/bootstrap.php";
  foreach (array_slice($argv, 1) as $p) {
    clearstatcache();
    if (!is_file($p) || filesize($p) === 0) {
      fwrite(STDERR, "the bootstrap did not write " . $p . "\n");
      exit(1);
    }
  }' "${warm_copies[@]+"${warm_copies[@]}"}" > "$RUN/bootstrap-warm.log" 2>&1; then
  echo "php.sh: the test bootstrap did not run cleanly:"
  tail -n 20 "$RUN/bootstrap-warm.log"
  merge_report
  print_report_path
  exit 1
fi

# A browser test file is split into one call per method only when PHPUnit's own
# list for it holds exactly the methods the scan found. PHPUnit is asked here,
# in this run's own environment, after the warm-up has written its copies and
# one file at a time before anything runs in parallel. When the list cannot be
# had or holds other methods (a test from a trait, one declared in a way the
# scan misses), the file runs whole. In a sharded run every shard that holds a
# method of such a file runs it whole: more runs, never fewer. --list itself
# stays a scan of files, so every shard job computes the same split.
split_check() {
  local files=() file id unit scan_set php_set scan_n php_n why rc
  [ -s "$RUN/pool-functional.txt" ] || return 0
  mapfile -t files < <(grep '::' "$RUN/pool-functional.txt" | sed 's/::.*$//' | LC_ALL=C sort -u)
  [ "${#files[@]}" -gt 0 ] || return 0
  mkdir -p "$RUN/lists"
  for file in "${files[@]}"; do
    id="$(printf %s "$file" | md5sum | cut -c1-12)"
    # The file's full set, not the methods this shard holds.
    scan_set="$(printf '%s\n' "$file" | unit_lines | awk -F'\t' '{ print $3 }' | sed -n 's/^.*:://p' | LC_ALL=C sort -u)"
    rc=0
    run_bg timeout -k 5 120 php vendor/bin/phpunit -c "$ROOT/html/core/phpunit.xml.dist" \
      --list-tests "$file" > "$RUN/lists/$id.txt" 2> "$RUN/lists/$id.err" < /dev/null || rc=$?
    # The name after the first "::", which drops a data-set label glued on.
    php_set="$(grep '^ - .*::' "$RUN/lists/$id.txt" 2>/dev/null | sed -E 's/^[^:]*::([A-Za-z0-9_]*).*$/\1/' | grep . | LC_ALL=C sort -u)"
    scan_n="$(printf '%s\n' "$scan_set" | grep -c .)"
    php_n="$(printf '%s\n' "$php_set" | grep -c .)"
    why=""
    if [ "$rc" -ne 0 ] || [ -z "$php_set" ]; then
      why="PHPUnit's list could not be read"
    elif [ "$php_set" != "$scan_set" ]; then
      why="PHPUnit lists $php_n tests and the scan $scan_n"
    fi
    [ -n "$why" ] || continue
    while IFS= read -r unit; do
      rm -f "$RUN/units/$(printf %s "$unit" | md5sum | cut -c1-12).unit"
    done < <(awk -v f="$file" 'index($0, f "::") == 1' "$RUN/pool-functional.txt")
    awk -v f="$file" 'index($0, f "::") == 1 { if (!done) { print f; done = 1 } next } { print }' \
      "$RUN/pool-functional.txt" > "$RUN/pool-functional.new" \
      && mv "$RUN/pool-functional.new" "$RUN/pool-functional.txt"
    printf '%s\n' "$file" > "$RUN/units/$id.unit"
    echo "php.sh: $file runs whole: $why"
  done
}
split_check

# At most 6 light calls at once, and 4 Functional calls: each of those loads
# the one shared database server.
run_pool "$RUN/pool-light.txt" 6
run_pool "$RUN/pool-functional.txt" 4

merge_report
RC=$?
[ -e "$RUN/dispatch-failed" ] && [ "$RC" -eq 0 ] && RC=1
rm -f /dev/shm/t-"$RUN_ID"-*
if [ -n "$USER_FILTER" ] && [ "$RC" -eq 1 ] && ! grep -q '<testcase' "$RUN/report.xml" 2>/dev/null; then
  echo "php.sh: the filter matched no test"
fi
print_report_path
exit "$RC"
