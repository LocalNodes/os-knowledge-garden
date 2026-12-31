#!/bin/bash
# Says whether the checked-out code has already passed every test of
# build-image.yml in an earlier run, so main does not test it a second time.
#
# "The same code" means the same git tree: every file identical. A merge to
# main makes a new commit, but when main did not move in between, its tree is
# the one the pull request's run tested. That run's tests-passed job, which
# needs every test job, leaves an artifact named tests-passed-<tree>.
#
# An artifact counts only when it has not expired and its run belongs to this
# repository (not a fork), is a run of build-image.yml and ended green.
# Any doubt or error answers false, and then the tests run.
#
# Usage: GH_TOKEN=... GITHUB_REPOSITORY=owner/name bash scripts/ci/tests-already-passed.sh
# Prints "passed=true" or "passed=false" for GITHUB_OUTPUT, and why on stderr.
# Always exits 0.
set -u

say() { # true|false, reason
  echo "tests-already-passed.sh: $2" >&2
  echo "passed=$1"
  exit 0
}

repo="${GITHUB_REPOSITORY:-}"
[ -n "$repo" ] || say false "GITHUB_REPOSITORY is not set"
tree="$(git rev-parse 'HEAD^{tree}' 2>/dev/null)" || say false "there is no commit to look at"
[[ "$tree" =~ ^[0-9a-f]{40,64}$ ]] || say false "there is no tree to look at"

runs="$(gh api "repos/$repo/actions/artifacts?name=tests-passed-$tree&per_page=20" --jq '
  .artifacts[]
  | select(.name == "tests-passed-'"$tree"'" and .expired == false)
  | select(.workflow_run.head_repository_id != null)
  | select(.workflow_run.head_repository_id == .workflow_run.repository_id)
  | .workflow_run.id')" || say false "GitHub did not answer the search for tree $tree"

for id in $runs; do
  [[ "$id" =~ ^[0-9]+$ ]] || continue
  state="$(gh api "repos/$repo/actions/runs/$id" --jq '[.path, .status, .conclusion] | join(" ")')" || continue
  if [ "$state" = ".github/workflows/build-image.yml completed success" ]; then
    say true "run $id passed every test on the same tree $tree"
  fi
done
say false "no green run has tested tree $tree"
