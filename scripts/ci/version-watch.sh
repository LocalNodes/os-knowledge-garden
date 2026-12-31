#!/usr/bin/env bash
# Version watch: is the distribution on the newest Open Social, Drupal core and PHP image?
#
# Reads composer.json, composer.lock and docker/Dockerfile in the given directory (default: the
# repo root). Nothing is installed and no plugin runs. Network use: Composer's package metadata
# (Packagist and packages.drupal.org) and Docker Hub's registry tag list for the official php image.
#
# Prints one line per check:
#   BEHIND  <what>: locked <a>, newest <b>   something we can and should move to
#   HELD    <what>: locked <a>, newest <b>   newer exists, but a locked package does not allow it yet;
#                                            the packages holding it back follow, indented
#   CURRENT <what>: <a>
#   NOTE    <text>                           facts that need no move (a newer PHP minor while we stay
#                                            on the current one)
# Exit 0: no BEHIND line. Exit 1: at least one BEHIND line. Exit 2: a lookup failed or an input is
# missing; a watch that cannot see must not pass.
#
# What counts:
# - Open Social: the newest stable goalgorilla/open_social, against the locked one.
# - Drupal core: the newest stable in the locked minor line (security and bug-fix releases), and
#   the newest stable overall. A newer one that the locked packages allow is BEHIND; one they hold
#   back (usually Open Social's own core constraint) is HELD.
# - PHP: every FROM php:<x.y.z>-<variant> in docker/Dockerfile, against the newest x.y.N tag of
#   the same variant on Docker Hub. A newer PHP minor (8.4 while we use 8.3) is a NOTE only: the
#   PHP minor is moved on purpose, not by this watch.
set -euo pipefail

dir="${1:-$(cd "$(dirname "$0")/../.." && pwd)}"
for f in composer.json composer.lock docker/Dockerfile; do
  [ -f "$dir/$f" ] || { echo "version-watch: $dir/$f not found" >&2; exit 2; }
done
cd "$dir"

behind=0
fail() { echo "version-watch: lookup failed: $*" >&2; exit 2; }

# Newest version Composer reports for a locked package. With --patch-only it stays within the
# locked minor line (x.y.*).
# Composer falls back to its local cache when a repository cannot be reached, and says so only
# as a warning; stale metadata could pass the watch, so that warning counts as a failed lookup.
composer_stale() { grep -qiE 'could not be (fully loaded|downloaded)|from the local cache|may be out of date' "$1"; }
errlog=$(mktemp); trap 'rm -f "$errlog"' EXIT
latest() {   # latest <package> [--patch-only]
  local out
  out=$(composer show --locked --latest ${2:-} --no-plugins --no-interaction --format=json "$1" 2>"$errlog") \
    || fail "composer show --latest $1"
  ! composer_stale "$errlog" || fail "composer show --latest $1 used cached metadata: $(head -1 "$errlog")"
  jq -er '.latest' <<<"$out" || fail "no latest version for $1"
}
locked() {   # locked <package>
  jq -er --arg p "$1" '.packages[] | select(.name == $p) | .version' composer.lock \
    || fail "$1 is not in composer.lock"
}
newer() { [ "$1" != "$2" ] && [ "$(printf '%s\n%s\n' "$1" "$2" | sort -V | tail -1)" = "$2" ]; }

# A newer version of a locked package: BEHIND when the lock's other packages allow it, else HELD
# with what holds it back (composer prohibits exits 1 and names them).
judge() {   # judge <label> <package> <locked> <newest>
  local label=$1 pkg=$2 have=$3 want=$4 why rc held
  rc=0
  why=$(composer prohibits --locked --no-plugins --no-interaction "$pkg" "$want" 2>"$errlog") || rc=$?
  ! composer_stale "$errlog" || fail "composer prohibits $pkg $want used cached metadata: $(head -1 "$errlog")"
  case "$rc" in
    0) echo "BEHIND  $label: locked $have, newest $want"; behind=1; return ;;
    1) ;;
    *) fail "composer prohibits $pkg $want (exit $rc)" ;;
  esac
  [ -n "$why" ] || fail "composer prohibits $pkg $want gave no reason"
  # Packages other than our own composer.json (the root package) that require it. Our own
  # constraint holding it back is our choice, so that alone is BEHIND.
  held=$(grep -E "requires[[:space:]]+$pkg[[:space:]]" <<<"$why" | grep -vE "^$root[[:space:]]" || true)
  if [ -z "$held" ] && grep -qE "^$root[[:space:]]" <<<"$why"; then
    # Our own constraint holds it. The candidate may also need newer versions of packages we
    # lock ("does not require X (but V is installed)"): then it is a move of its own, not a
    # constraint to loosen. Name them either way.
    needs=$(awk -v p="$pkg" -v w="$want" '
      $2 == "-" && $3 == "does" && $4 == "not" { bad[$6] = 1; next }
      $1 == p && $2 == w && $3 == "requires" { req[$4] = $0 }
      END { for (d in req) if (d in bad) print req[d] }' <<<"$why" | sort)
    if [ -n "$needs" ]; then
      echo "BEHIND  $label: locked $have, newest $want (our composer.json holds it, and it needs newer packages than we lock)"
      sed 's/[[:space:]]\+/ /g; s/^/          /' <<<"$needs"
    else
      echo "BEHIND  $label: locked $have, newest $want (held only by our composer.json)"
    fi
    behind=1
  elif [ -n "$held" ]; then
    echo "HELD    $label: locked $have, newest $want"
    sed 's/[[:space:]]\+/ /g; s/^/          /' <<<"$held"
  else
    echo "HELD    $label: locked $have, newest $want (by its own requirements; see composer prohibits $pkg $want)"
  fi
}

root=$(jq -er '.name' composer.json) || fail "no name in composer.json"
composer --version 2>/dev/null | head -1

# Open Social.
os_have=$(locked goalgorilla/open_social)
os_want=$(latest goalgorilla/open_social)
if newer "$os_have" "$os_want"; then judge "Open Social" goalgorilla/open_social "$os_have" "$os_want"
else echo "CURRENT Open Social: $os_have"; fi

# Drupal core: the locked minor line first, then overall.
core_have=$(locked drupal/core)
core_patch=$(latest drupal/core --patch-only)
if newer "$core_have" "$core_patch"; then judge "Drupal core $(cut -d. -f1-2 <<<"$core_have").x" drupal/core "$core_have" "$core_patch"
else echo "CURRENT Drupal core $(cut -d. -f1-2 <<<"$core_have").x: $core_have"; fi
core_want=$(latest drupal/core)
if newer "$core_have" "$core_want" && [ "$core_want" != "$core_patch" ]; then
  judge "Drupal core" drupal/core "$core_have" "$core_want"
fi

# PHP images.
mapfile -t froms < <(grep -oE '^FROM[[:space:]]+php:[0-9]+\.[0-9]+\.[0-9]+-[a-z0-9.-]+' docker/Dockerfile | awk '{print $2}' | sort -u)
[ "${#froms[@]}" -gt 0 ] || fail "no FROM php:<x.y.z>-<variant> line in docker/Dockerfile"
# Every tag of the official php image, from the registry's own list (an anonymous pull token;
# Docker Hub's web API refuses unauthenticated paging past its first pages).
token=$(curl -fsS --retry 3 --max-time 30 "https://auth.docker.io/token?service=registry.docker.io&scope=repository:library/php:pull" | jq -er '.token') \
  || fail "Docker registry token"
php_tags=$(curl -fsS --retry 3 --max-time 60 -H "Authorization: Bearer $token" "https://registry-1.docker.io/v2/library/php/tags/list?n=100000" | jq -er '.tags[]') \
  || fail "Docker registry tag list for php"
for from in "${froms[@]}"; do
  tag=${from#php:}; ver=${tag%%-*}; variant=${tag#*-}; minor=$(cut -d. -f1-2 <<<"$ver")
  want=$( (grep -E "^${minor//./\\.}\.[0-9]+-${variant//./\\.}\$" <<<"$php_tags" || true) | sed "s/-$variant\$//" | sort -V | tail -1)
  [ -n "$want" ] || fail "no php:$minor.N-$variant tag on Docker Hub"
  if newer "$ver" "$want"; then echo "BEHIND  PHP image php:$tag: newest php:$want-$variant"; behind=1
  else echo "CURRENT PHP image php:$tag"; fi
done
major=$(cut -d. -f1 <<<"${froms[0]#php:}")
newest_minor=$( (grep -oE "^$major\.[0-9]+\.[0-9]+-apache\$" <<<"$php_tags" || true) | sed 's/-apache$//' | sort -V | tail -1)
[ -n "$newest_minor" ] || fail "no php:$major.x tags on Docker Hub"
used_minor=$(cut -d. -f1-2 <<<"${froms[0]#php:}")
if [ "$(cut -d. -f1-2 <<<"$newest_minor")" != "$used_minor" ]; then
  echo "NOTE    PHP $newest_minor is the newest PHP $major release; the images stay on $used_minor until it is moved on purpose"
fi

if [ "$behind" -eq 0 ]; then echo "version-watch: PASS (nothing to move to)"; else echo "version-watch: BEHIND (see the lines above)"; fi
exit "$behind"
