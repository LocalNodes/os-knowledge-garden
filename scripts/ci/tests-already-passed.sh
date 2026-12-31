#!/bin/bash
# Says whether the code just pushed to main has already passed every test of
# build-image.yml in its pull request's run, so main need not repeat them.
#
# "The same code" means the same git tree: every file identical. Nothing a run
# says about itself is trusted, because a branch can change build-image.yml.
# Every fact comes from GitHub's own records, and together they prove which
# tree the run checked out and which workflow it ran:
#
# 1. The push is one commit on top of the old main, made by merging one pull
#    request into main (that pull request names it as its merge commit).
# 2. The pull request's last commit has the pushed tree and contains the old
#    main. Main only moves forward, so whatever main was when the run started,
#    the merge of the two that the run tested is this very tree. GitHub takes
#    a pull request run's workflow from that merge too, so the run used the
#    build-image.yml in this tree.
# 3. That holds only if the run merged with main. So the pull request never had
#    another base, and it is the only one ever opened from its branch.
# 4. A green run of build-image.yml for that commit and branch exists, not from
#    a fork, in which every test job this tree's workflow lists is green and
#    ended in the last 7 days.
#
# Any doubt or error answers false, and then the tests run.
#
# Usage, in a checkout of the pushed commit:
#   GH_TOKEN=... GITHUB_REPOSITORY=owner/name GITHUB_SHA=<pushed commit>
#   BEFORE=<main before the push> bash scripts/ci/tests-already-passed.sh
# Prints "passed=true" or "passed=false" for GITHUB_OUTPUT, and why on stderr.
# Always exits 0.
set -u

MAX_AGE_DAYS=7
WORKFLOW=.github/workflows/build-image.yml

say() { # true|false, reason
  echo "tests-already-passed.sh: $2" >&2
  echo "passed=$1"
  exit 0
}
sha() { [[ "$1" =~ ^[0-9a-f]{40}$ ]]; }

repo="${GITHUB_REPOSITORY:-}"
pushed="${GITHUB_SHA:-}"
before="${BEFORE:-}"
[ -n "$repo" ] || say false "GITHUB_REPOSITORY is not set"
sha "$pushed" || say false "GITHUB_SHA is not a commit"
sha "$before" || say false "BEFORE is not a commit"

# The test jobs this tree's workflow runs, by the names GitHub shows.
jobs_of() { # job id: prints the lines of that job
  awk -v job="$1" '
    found && /^  [A-Za-z0-9_-]+:/ { exit }
    found { print }
    $0 ~ "^  " job ":[[:space:]]*$" { found = 1 }' "$WORKFLOW" 2>/dev/null
}
wanted="$(
  jobs_of phase22-evals | sed -nE 's/^ +set: \[([a-z, -]+)\] *$/\1/p' | tr -d ' ' | tr ',' '\n' \
    | sed 's/.*/phase22-evals (&)/'
  jobs_of php-tests | sed -nE 's/^ +- \{ kind: ([a-z]+), shard: ([0-9]+), of: ([0-9]+) \} *$/php-tests (\1 \2 of \3)/p'
)"
grep -q '^phase22-evals (' <<<"$wanted" && grep -q '^php-tests (' <<<"$wanted" \
  || say false "the test jobs in $WORKFLOW could not be read"

# 1. One commit on the old main, made by one pull request.
read -r tree parent < <(gh api "repos/$repo/commits/$pushed" --jq '[.commit.tree.sha, .parents[0].sha] | join(" ")')
sha "${tree:-}" && sha "${parent:-}" || say false "GitHub did not describe the pushed commit"
[ "$(git rev-parse "$pushed^{tree}" 2>/dev/null)" = "$tree" ] || say false "the checkout is not the pushed commit"
[ "$parent" = "$before" ] || say false "the push is more than one commit on the old main"

pulls="$(gh api "repos/$repo/commits/$pushed/pulls?per_page=100" --jq '
  .[] | select(.merged_at != null and .merge_commit_sha == "'"$pushed"'")
  | [.number, .base.ref, .head.sha, (.head.repo.id == .base.repo.id), .head.repo.owner.login, .head.ref] | join(" ")')" \
  || say false "GitHub did not list the pull request"
[ -n "$pulls" ] && [ "$(wc -l <<<"$pulls")" -eq 1 ] || say false "the push is not the merge of one pull request"
read -r number base head same_repo owner branch <<<"$pulls"
[[ "$number" =~ ^[0-9]+$ ]] && sha "$head" && [ -n "$branch" ] || say false "the pull request's record is incomplete"
[ "$base" = main ] || say false "pull request $number was not merged into main"
[ "$same_repo" = true ] || say false "pull request $number comes from a fork"
[[ "$branch" =~ ^[A-Za-z0-9._/-]+$ ]] || say false "the branch name has characters this check does not handle"

# 2. The same tree, on top of the old main.
[ "$(gh api "repos/$repo/commits/$head" --jq .commit.tree.sha)" = "$tree" ] \
  || say false "main differs from the last commit of pull request $number"
[ "$(gh api "repos/$repo/compare/$before...$head" --jq .behind_by)" = 0 ] \
  || say false "main had moved on since the last commit of pull request $number"

# 3. Never another base.
[ "$(gh api "repos/$repo/pulls?state=all&per_page=100&head=$owner:$branch" --jq 'map(.number) | join(" ")')" = "$number" ] \
  || say false "the branch of pull request $number has had other pull requests"
[ "$(gh api "repos/$repo/issues/$number/events?per_page=100" --jq '
  if length < 100 then [.[] | select(.event | test("base"))] | length else "too many" end')" = 0 ] \
  || say false "the base of pull request $number may have changed"

# 4. A green run in which every test job is green and recent.
runs="$(gh api "repos/$repo/actions/workflows/${WORKFLOW##*/}/runs?event=pull_request&status=success&head_sha=$head&per_page=20" --jq '
  .workflow_runs[]
  | select(.event == "pull_request" and .status == "completed" and .conclusion == "success")
  | select(.head_sha == "'"$head"'" and .head_branch == "'"$branch"'")
  | select(.head_repository.id != null and .head_repository.id == .repository.id)
  | .id')" || say false "GitHub did not list the runs"
for id in $runs; do
  green="$(gh api "repos/$repo/actions/runs/$id/jobs?per_page=100" --jq '
    .jobs[] | select(.status == "completed" and .conclusion == "success")
    | select((.completed_at | fromdate) > (now - '"$MAX_AGE_DAYS"' * 86400)) | .name')" || continue
  missing="$(grep -vxFf <(printf '%s\n' "$green") <<<"$wanted")"
  if [ -z "$missing" ] && [ -n "$green" ]; then
    say true "run $id of pull request $number passed every test on the same tree $tree"
  fi
  echo "tests-already-passed.sh: run $id has no recent green job for: $(paste -sd, <<<"$missing")" >&2
done
say false "no green run of the last $MAX_AGE_DAYS days tested commit $head"
