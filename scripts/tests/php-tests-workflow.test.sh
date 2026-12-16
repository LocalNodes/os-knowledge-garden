#!/bin/bash
# Shell test for the php-tests job in .github/workflows/build-image.yml.
#
# The job runs the PHPUnit suite as a matrix of shards, one php.sh call each.
# A unit in no shard would never run in CI, and a unit in two shards would run
# twice, so this checks that:
# - every matrix entry reads "- { kind: K, shard: I, of: N }";
# - for each kind, the entries are shards 1 to N of one N, each once;
# - no test unit is in two shards;
# - the shards together hold exactly the units of `php.sh --list`.
# It needs only bash, awk, grep, sort and comm: no YAML library, no vendor,
# no DDEV. Output is TAP; the exit status is non-zero when any check fails.
#
# Usage: bash scripts/tests/php-tests-workflow.test.sh [workflow-file]
#
# The workflow file defaults to the repo's .github/workflows/build-image.yml.
# The optional argument lets a planted copy be checked. The repo's
# scripts/test/php.sh is always the one that runs.

set -u

REPO_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
PHP_SH="$REPO_ROOT/scripts/test/php.sh"
WORKFLOW="${1:-$REPO_ROOT/.github/workflows/build-image.yml}"

PASS=0
FAIL=0
N=0
ok() { N=$((N + 1)); PASS=$((PASS + 1)); echo "ok $N - $1"; }
not_ok() { N=$((N + 1)); FAIL=$((FAIL + 1)); echo "not ok $N - $1"; }

TMP="$(mktemp -d)"
trap 'rm -rf "$TMP"' EXIT

# The php-tests job's block: from the line after "  php-tests:" up to the next
# line that starts a job at two-space indent.
block="$(awk '
  found && /^  [A-Za-z0-9_-]+:/ { exit }
  found { print }
  /^  php-tests:[[:space:]]*$/ { found = 1 }
' "$WORKFLOW" 2>/dev/null)"

# Entry lines: after spaces, a dash, a space and an opening brace.
entries="$(printf '%s\n' "$block" | grep -E '^[[:space:]]*- \{' || true)"

strict='^[[:space:]]*- \{ kind: (unit|kernel|functional), shard: ([0-9]+), of: ([0-9]+) \}[[:space:]]*$'

# One "kind shard of" line per well-formed entry.
: > "$TMP/entries"
malformed=""
while IFS= read -r line; do
  [ -n "$line" ] || continue
  if [[ "$line" =~ $strict ]]; then
    echo "${BASH_REMATCH[1]} ${BASH_REMATCH[2]} ${BASH_REMATCH[3]}" >> "$TMP/entries"
  else
    malformed="$malformed
$line"
  fi
done <<< "$entries"

name="the php-tests matrix entries read - { kind: K, shard: I, of: N }"
if [ -z "$block" ]; then
  not_ok "$name"
  echo "# there is no php-tests job in $WORKFLOW"
elif [ -n "$malformed" ]; then
  not_ok "$name"
  printf '%s\n' "$malformed" | sed -n '2,6p' | sed 's/^/# malformed entry: /'
elif [ ! -s "$TMP/entries" ]; then
  not_ok "$name"
  echo "# the php-tests job has no matrix entries"
else
  ok "$name"
fi

# Each kind that has entries: one N, shards 1 to N, each once.
for kind in unit kernel functional; do
  rows="$(awk -v k="$kind" '$1 == k' "$TMP/entries")"
  [ -n "$rows" ] || continue
  check_name="$kind entries are shards 1 to N of one N, each once"
  sizes="$(printf '%s\n' "$rows" | awk '{ print $3 }' | sort -u)"
  if [ "$(printf '%s\n' "$sizes" | wc -l)" -ne 1 ]; then
    not_ok "$check_name"
    echo "# $kind entries use more than one N: $(echo $sizes)"
    continue
  fi
  size="$sizes"
  have="$(printf '%s\n' "$rows" | awk '{ print $2 }' | sort -n | tr '\n' ' ')"
  want="$(seq 1 "$size" | tr '\n' ' ')"
  if [ "$have" = "$want" ]; then
    ok "$check_name"
  else
    not_ok "$check_name"
    echo "# $kind shards listed: $have; wanted: $want"
  fi
done

# The units of each entry's shard, one "kind unit" line each.
: > "$TMP/collected"
while read -r kind shard of; do
  [ -n "$kind" ] || continue
  if ! bash "$PHP_SH" --list --kind "$kind" --shard "$shard/$of" >> "$TMP/collected" 2> "$TMP/err"; then
    echo "# php.sh --list failed for { kind: $kind, shard: $shard, of: $of }: $(head -n 1 "$TMP/err")"
    : > "$TMP/entry-failed"
  fi
done < "$TMP/entries"
sort "$TMP/collected" > "$TMP/collected.sorted"

doubled="$(uniq -d "$TMP/collected.sorted")"
if [ -z "$doubled" ] && [ ! -e "$TMP/entry-failed" ]; then
  ok "no test unit is in two shards"
else
  not_ok "no test unit is in two shards"
  printf '%s\n' "$doubled" | sed -n '1,5p' | sed '/^$/d; s/^/# in two shards: /'
fi

if bash "$PHP_SH" --list 2> "$TMP/err" | sort -u > "$TMP/full.sorted" && [ -s "$TMP/full.sorted" ]; then
  uniq "$TMP/collected.sorted" > "$TMP/union.sorted"
  missing="$(comm -13 "$TMP/union.sorted" "$TMP/full.sorted")"
  extra="$(comm -23 "$TMP/union.sorted" "$TMP/full.sorted")"
  if [ -z "$missing" ] && [ -z "$extra" ] && [ ! -e "$TMP/entry-failed" ]; then
    ok "the shards together hold every listed test unit and nothing else"
  else
    not_ok "the shards together hold every listed test unit and nothing else"
    printf '%s\n' "$missing" | sed -n '1,5p' | sed '/^$/d; s/^/# in no shard: /'
    printf '%s\n' "$extra" | sed -n '1,5p' | sed '/^$/d; s/^/# in a shard but not listed: /'
  fi
else
  not_ok "the shards together hold every listed test unit and nothing else"
  echo "# php.sh --list gave no units: $(head -n 1 "$TMP/err")"
fi

echo "1..$N"
echo "# pass $PASS, fail $FAIL"
[ "$FAIL" -eq 0 ]
