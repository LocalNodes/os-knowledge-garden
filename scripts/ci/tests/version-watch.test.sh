#!/usr/bin/env bash
# Self-test of scripts/ci/version-watch.sh, offline: composer and curl are stubs on PATH that
# answer from the case's files, so no registry is asked. Needs bash, jq, awk and sort.
#
#   bash scripts/ci/tests/version-watch.test.sh
set -uo pipefail

HERE="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
WATCH="$(dirname "$HERE")/version-watch.sh"
work=$(mktemp -d); trap 'rm -rf "$work"' EXIT
pass=0; failed=0

# A distribution directory: Open Social 16.0.0 and core 10.6.23 locked, PHP 8.3.37 images.
mkdir -p "$work/dist/docker" "$work/bin"
cat >"$work/dist/composer.json" <<'EOF'
{"name": "example/distribution", "require": {"goalgorilla/open_social": "~16.0.0"}}
EOF
cat >"$work/dist/composer.lock" <<'EOF'
{"packages": [
  {"name": "goalgorilla/open_social", "version": "16.0.0"},
  {"name": "drupal/core", "version": "10.6.23"}
]}
EOF
printf 'FROM php:8.3.37-cli AS builder\nFROM php:8.3.37-apache AS runtime\n' >"$work/dist/docker/Dockerfile"

# Stubs. Each answer comes from $CASE/<name>; a missing file means "current" answers.
cat >"$work/bin/composer" <<'EOF'
#!/usr/bin/env bash
case "$1" in
  --version) echo "Composer version 2.9.0 (stub)"; exit 0 ;;
  show)
    pkg=${*: -1}; patch=0; [[ " $* " == *" --patch-only "* ]] && patch=1
    [ -f "$CASE/stale" ] && cat "$CASE/stale" >&2
    v=$(jq -r --arg p "$pkg" --argjson patch "$patch" '.[$p][$patch]' "$CASE/latest.json")
    printf '{"name":"%s","latest":"%s"}\n' "$pkg" "$v" ;;
  prohibits)
    [ -f "$CASE/stale" ] && cat "$CASE/stale" >&2
    if [ -f "$CASE/prohibits" ]; then cat "$CASE/prohibits"; exit 1; fi
    exit 0 ;;
esac
EOF
cat >"$work/bin/curl" <<'EOF'
#!/usr/bin/env bash
case "$*" in
  *auth.docker.io*) echo '{"token":"t"}' ;;
  *tags/list*) cat "$CASE/tags.json" ;;
esac
EOF
chmod +x "$work/bin/composer" "$work/bin/curl"

# Each package: [newest overall, newest in the locked minor line (--patch-only)].
current_latest='{"goalgorilla/open_social":["16.0.0","16.0.0"],"drupal/core":["10.6.23","10.6.23"]}'
current_tags='{"tags":["8.3.37-cli","8.3.37-apache","8.3.36-apache"]}'

# case <name> <expected exit> <text the output must contain> ; files already in $work/<name>
check() {
  local name=$1 want_rc=$2 want_text=$3 out rc
  out=$(CASE="$work/$name" PATH="$work/bin:$PATH" bash "$WATCH" "$work/dist" 2>&1); rc=$?
  if [ "$rc" = "$want_rc" ] && grep -qF -- "$want_text" <<<"$out"; then
    echo "ok   $name"; pass=$((pass + 1))
  else
    echo "FAIL $name: exit $rc (wanted $want_rc), output:"; sed 's/^/     /' <<<"$out"; failed=$((failed + 1))
  fi
}
mkcase() { mkdir -p "$work/$1"; echo "${2:-$current_latest}" >"$work/$1/latest.json"; echo "${3:-$current_tags}" >"$work/$1/tags.json"; }

mkcase current
check current 0 "version-watch: PASS"

# A newer PHP patch of the same variant is something to move to.
mkcase php-behind "" '{"tags":["8.3.37-cli","8.3.38-cli","8.3.37-apache","8.3.38-apache"]}'
check php-behind 1 "BEHIND  PHP image php:8.3.37-apache: newest php:8.3.38-apache"

# The registry answers but has no tag of our variant: a lookup failure, never an issue.
mkcase tags-missing-variant "" '{"tags":["8.3.37-cli","8.3.38-cli"]}'
check tags-missing-variant 2 "lookup failed: no php:8.3.N-apache tag"

# Composer could not reach a repository and answered from its cache: a lookup failure.
mkcase stale
echo 'Warning: https://repo.packagist.org could not be fully loaded (curl error 6), package information was loaded from the local cache and may be out of date' >"$work/stale/stale"
check stale 2 "used cached metadata"

# A new Open Social that our constraint holds and that needs newer core and Gin: name the needs.
mkcase os-major '{"goalgorilla/open_social":["17.0.0","16.0.0"],"drupal/core":["10.6.23","10.6.23"]}'
cat >"$work/os-major/prohibits" <<'EOF'
example/distribution -      requires         goalgorilla/open_social (~16.0.0)
goalgorilla/open_social     16.0.0 requires         drupal/kpi_analytics (^3.1)
goalgorilla/open_social     17.0.0 requires         drupal/core (^11.4)
example/distribution -      does not require drupal/core (but 10.6.23 is installed)
goalgorilla/open_social     17.0.0 requires         drupal/gin (^5.0.16)
example/distribution -      does not require drupal/gin (but 3.1.0 is installed)
goalgorilla/open_social     17.0.0 requires         goalgorilla/rich_text_json_exchange (self.version)
EOF
check os-major 1 "goalgorilla/open_social 17.0.0 requires drupal/core (^11.4)"
check os-major 1 "it needs newer packages than we lock"
# Capture first: the watch exits 1 here, and in a pipe that status would decide the branch.
major_out=$(CASE="$work/os-major" PATH="$work/bin:$PATH" bash "$WATCH" "$work/dist" 2>&1 || true)
if grep -qF "rich_text_json_exchange" <<<"$major_out"; then
  echo "FAIL os-major: a requirement the lock already meets is listed"; failed=$((failed + 1))
else echo "ok   os-major lists only unmet needs"; pass=$((pass + 1)); fi

# Our constraint alone holds it: say so.
mkcase os-root-only '{"goalgorilla/open_social":["16.0.1","16.0.1"],"drupal/core":["10.6.23","10.6.23"]}'
echo 'example/distribution -      requires         goalgorilla/open_social (~16.0.0)' >"$work/os-root-only/prohibits"
check os-root-only 1 "(held only by our composer.json)"

echo "version-watch tests: $pass passed, $failed failed"
[ "$failed" -eq 0 ]
