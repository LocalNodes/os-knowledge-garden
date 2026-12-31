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
# gh api <path> --jq <filter>: answers from the files of $ANSWERS.
cat > "$TMP/bin/gh" <<'STANDIN'
#!/bin/bash
case "$2" in
  */compare/*) file=compare ;;
  */commits/*/pulls*) file=pulls-of-commit ;;
  */commits/"$PUSHED") file=pushed ;;
  */commits/"$HEAD_SHA") file=head ;;
  */pulls\?*) file=pulls-of-branch ;;
  */issues/*/events*) file=events ;;
  */actions/workflows/build-image.yml/runs\?*) file=runs ;;
  */actions/runs/7/jobs*) file=jobs ;;
  *) echo "unexpected: $2" >&2; exit 1 ;;
esac
[ -f "$ANSWERS/$file" ] || { echo "HTTP 500" >&2; exit 1; }
jq -r "$4" "$ANSWERS/$file"
STANDIN
chmod +x "$TMP/bin/gh"
export ANSWERS="$TMP/answers"

cd "$TMP/repo" || exit 1
git init -q .
mkdir -p .github/workflows
cp "$WORKFLOW" .github/workflows/build-image.yml
git add .
git -c user.name=t -c user.email=t@example.invalid commit -q -m one
PUSHED="$(git rev-parse HEAD)"
TREE="$(git rev-parse 'HEAD^{tree}')"
OLD=1111111111111111111111111111111111111111
HEAD_SHA=2222222222222222222222222222222222222222
export PUSHED HEAD_SHA

# The state in which main may skip its tests. Each case below breaks one part.
good() {
  rm -rf "$ANSWERS"
  mkdir "$ANSWERS"
  echo '{"commit":{"tree":{"sha":"'"$TREE"'"}},"parents":[{"sha":"'"$OLD"'"}]}' > "$ANSWERS/pushed"
  echo '{"commit":{"tree":{"sha":"'"$TREE"'"}}}' > "$ANSWERS/head"
  echo '[{"number":5,"merged_at":"x","merge_commit_sha":"'"$PUSHED"'","base":{"ref":"main","repo":{"id":1}},"head":{"sha":"'"$HEAD_SHA"'","ref":"b/x","repo":{"id":1,"owner":{"login":"o"}}}}]' > "$ANSWERS/pulls-of-commit"
  echo '{"behind_by":0}' > "$ANSWERS/compare"
  echo '[{"number":5}]' > "$ANSWERS/pulls-of-branch"
  echo '[{"event":"merged"}]' > "$ANSWERS/events"
  echo '{"workflow_runs":[{"id":7,"event":"pull_request","status":"completed","conclusion":"success","head_sha":"'"$HEAD_SHA"'","head_branch":"b/x","repository":{"id":1},"head_repository":{"id":1}}]}' > "$ANSWERS/runs"
  { printf 'phase22-evals (%s)\n' gate-a gate-b
    sed -nE 's/^ +- \{ kind: ([a-z]+), shard: ([0-9]+), of: ([0-9]+) \}$/php-tests (\1 \2 of \3)/p' "$WORKFLOW"
  } | jq -R '{name: ., status: "completed", conclusion: "success", completed_at: (now - 3600 | todate)}' \
    | jq -s '{jobs: .}' > "$ANSWERS/jobs"
}
change() { # file, jq program
  jq "$2" "$ANSWERS/$1" > "$ANSWERS/new" && mv "$ANSWERS/new" "$ANSWERS/$1"
}
answers() { # wanted output
  [ "$(PATH="$TMP/bin:$PATH" GITHUB_REPOSITORY=o/r GITHUB_SHA="$PUSHED" BEFORE="${BEFORE:-$OLD}" \
    bash "$SCRIPT" 2>"$TMP/why")" = "$1" ]
}
refuses() { # name, file, jq program, words of the reason
  good
  change "$2" "$3"
  check "$1" bash -c '[ "$1" = 0 ] && grep -qF -- "$2" "$3"' _ "$(answers passed=false; echo $?)" "$4" "$TMP/why"
}

good
check "a merge whose tree the pull request's run tested may skip" answers passed=true
refuses "not when main differs from the pull request's last commit" head '.commit.tree.sha = "'"$OLD"'"' "main differs"
refuses "not when main had moved on" compare '.behind_by = 1' "main had moved on"
refuses "not when the push is more than one commit" pushed '.parents[0].sha = "'"$HEAD_SHA"'"' "more than one commit"
refuses "not for a commit no pull request made" pulls-of-commit '.[0].merge_commit_sha = "'"$OLD"'"' "not the merge of one"
refuses "not for a pull request into another branch" pulls-of-commit '.[0].base.ref = "dev"' "not merged into main"
refuses "not for a fork's pull request" pulls-of-commit '.[0].head.repo.id = 2' "from a fork"
refuses "not when the branch had another pull request" pulls-of-branch '. + [{"number":4}]' "other pull requests"
refuses "not when the base was changed" events '. + [{"event":"base_ref_changed"}]' "may have changed"
refuses "not when there are too many events to read" events '[range(100) | {"event":"x"}]' "may have changed"
refuses "not without a run" runs '.workflow_runs = []' "no green run"
refuses "not with a red run" runs '.workflow_runs[0].conclusion = "failure"' "no green run"
refuses "not with a run of another commit" runs '.workflow_runs[0].head_sha = "'"$OLD"'"' "no green run"
refuses "not with a manual run" runs '.workflow_runs[0].event = "workflow_dispatch"' "no green run"
refuses "not with a fork's run" runs '.workflow_runs[0].head_repository.id = 2' "no green run"
refuses "not when one shard is missing" jobs '.jobs |= map(select(.name != "php-tests (functional 7 of 8)"))' "functional 7 of 8"
refuses "not when one test job was skipped" jobs '.jobs[0].conclusion = "skipped"' "gate-a"
refuses "not when one test job ended over 7 days ago" jobs '.jobs[1].completed_at = (now - 7.1 * 86400 | floor | todate)' "gate-b"

for f in pushed head pulls-of-commit compare pulls-of-branch events runs jobs; do
  good
  rm "$ANSWERS/$f"
  check "an error from GitHub ($f) means the tests run" answers passed=false
done
good
check "no known old main means the tests run" env BEFORE=0 bash -c '
  [ "$(PATH="$1:$PATH" GITHUB_REPOSITORY=o/r GITHUB_SHA="$2" bash "$3" 2>/dev/null)" = passed=false ]' _ "$TMP/bin" "$PUSHED" "$SCRIPT"

# The workflow: only a push may skip, both test jobs run on any answer but
# true, and the build needs either that answer or two green test jobs.
count() { [ "$(grep -cF -- "$2" "$WORKFLOW")" -eq "$1" ]; }
check "only a push looks for an earlier run" count 1 "    if: github.event_name == 'push'"
check "both test jobs run unless the answer is true" \
  count 2 "    if: \${{ !cancelled() && needs.already-passed.outputs.passed != 'true' }}"
check "the build wants the answer or green tests" bash -c '
  tr -s " \n" " " < "$1" | grep -qF "(needs.already-passed.outputs.passed == '"'true'"' || (needs.phase22-evals.result == '"'success'"' && needs.php-tests.result == '"'success'"'))"' _ "$WORKFLOW"

echo "1..$N"
[ "$FAIL" -eq 0 ]
