#!/bin/bash
# Shell test for scripts/ci/tests-already-passed.sh and for how
# build-image.yml uses it, with a stand-in for gh's answers (real jq, no
# network). Output is TAP; non-zero when any check fails.
#
# Usage: bash scripts/ci/tests/tests-already-passed.test.sh
set -u

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../../.." && pwd)"
SCRIPT="$ROOT/scripts/ci/tests-already-passed.sh"
WORKFLOW="$ROOT/.github/workflows/build-image.yml"
TMP="$(mktemp -d)"
trap 'rm -rf "$TMP"' EXIT
N=0
FAIL=0
check() { # name, command...
  local name="$1"
  shift
  N=$((N + 1))
  if "$@"; then echo "ok $N - $name"; else FAIL=$((FAIL + 1)); echo "not ok $N - $name"; fi
}

mkdir "$TMP/bin" "$TMP/repo"
cat > "$TMP/bin/gh" <<'STANDIN'
#!/bin/bash
# gh api <path> --jq <filter>
case "$2" in
  */artifacts\?*) file="$ANSWERS/artifacts.json" ;;
  *) file="$ANSWERS/run-${2##*/}.json" ;;
esac
[ -f "$file" ] || { echo "HTTP 500" >&2; exit 1; }
jq -r "$4" "$file"
STANDIN
chmod +x "$TMP/bin/gh"
export ANSWERS="$TMP/answers"

cd "$TMP/repo" || exit 1
git init -q .
echo code > file
git add file
git -c user.name=t -c user.email=t@example.invalid commit -q -m one
TREE="$(git rev-parse 'HEAD^{tree}')"

artifact() { # name, expired, head repository id
  mkdir -p "$ANSWERS"
  printf '{"artifacts":[{"name":"%s","expired":%s,"workflow_run":{"id":7,"repository_id":1,"head_repository_id":%s}}]}' \
    "$1" "$2" "$3" > "$ANSWERS/artifacts.json"
}
run7() { # path, status, conclusion
  printf '{"path":"%s","status":"%s","conclusion":"%s"}' "$1" "$2" "$3" > "$ANSWERS/run-7.json"
}
answers() { # wanted output
  [ "$(PATH="$TMP/bin:$PATH" GITHUB_REPOSITORY=o/r bash "$SCRIPT" 2>/dev/null)" = "$1" ]
}
WF=.github/workflows/build-image.yml

artifact "tests-passed-$TREE" false 1; run7 "$WF" completed success
check "a green run on the same tree counts" answers passed=true
run7 "$WF" completed failure
check "a red run does not count" answers passed=false
run7 "$WF" in_progress ""
check "a run that has not ended does not count" answers passed=false
run7 .github/workflows/other.yml completed success
check "another workflow's run does not count" answers passed=false
run7 "$WF" completed success
artifact "tests-passed-$TREE" false 2
check "a fork's run does not count" answers passed=false
artifact "tests-passed-$TREE" false null
check "a run with no known repository does not count" answers passed=false
artifact "tests-passed-$TREE" true 1
check "an expired artifact does not count" answers passed=false
artifact "tests-passed-0000" false 1
check "another tree's artifact does not count" answers passed=false
echo '{"artifacts":[]}' > "$ANSWERS/artifacts.json"
check "no artifact means the tests run" answers passed=false
rm -rf "$ANSWERS"
check "an error from GitHub means the tests run" answers passed=false

# The workflow: only a push may skip, both test jobs run on any answer but
# true, and the build needs either that answer or two green test jobs.
count() { [ "$(grep -cF -- "$2" "$WORKFLOW")" -eq "$1" ]; }
check "only a push looks for an earlier run" count 1 "    if: github.event_name == 'push'"
check "both test jobs run unless the answer is true" \
  count 2 "    if: \${{ !cancelled() && needs.already-passed.outputs.passed != 'true' }}"
check "the marker needs every test job" count 1 "    needs: [phase22-evals, php-tests]"
check "the build wants the answer or green tests" bash -c '
  tr -s " \n" " " < "$1" | grep -qF "(needs.already-passed.outputs.passed == '"'true'"' || (needs.phase22-evals.result == '"'success'"' && needs.php-tests.result == '"'success'"'))"' _ "$WORKFLOW"

echo "1..$N"
[ "$FAIL" -eq 0 ]
