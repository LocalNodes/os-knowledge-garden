#!/usr/bin/env bash
# Self-test of walk_admin_role_change (tests/walk/lib.sh): what the existing-site
# leg says about the administrator role, from hand-made read-backs. No site,
# no Docker.
#
# A moved site's role may differ from the cut before only by the cut's own
# list of gains, exactly: one more, one fewer, one taken away or a changed
# is_admin each give an "ADMIN ROLE CHANGED" line (which fails the leg), and
# the permission is named in full. Without a list any change of a moved
# site's role fails, as before; a fresh site is not compared against a list.
#
# Usage: bash tests/walk/admin-role-change.test.sh
set -uo pipefail
REPO="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
# shellcheck source=tests/walk/lib.sh
. "$REPO/tests/walk/lib.sh"
T="$(mktemp -d)"; trap 'rm -r "$T"' EXIT
PASS=0; FAIL=0
ok() { PASS=$((PASS + 1)); echo "ok   $1"; }
no() { FAIL=$((FAIL + 1)); echo "FAIL $1"; shift; printf '       %s\n' "$@"; }
# role <file> <is_admin> <permission>...
role() { local f="$1" admin="$2"; shift 2; { echo "is_admin $admin"; local p; for p in "$@"; do echo "perm $p"; done; echo "withheld on this site 40"; } > "$f"; }
# expect <name> <fails: yes|no> <a line the output must hold, or ""> -- <before> <after> <kind> [<gains>]
expect() {
  local name="$1" fails="$2" line="$3"; shift 4
  local out; out="$(walk_admin_role_change "$@")"
  local got=no; if grep -q '^ADMIN ROLE CHANGED' <<< "$out"; then got=yes; fi
  if [ "$got" != "$fails" ]; then no "$name" "fails the leg: $got, expected $fails" "$out"; return; fi
  if [ -n "$line" ] && ! grep -qxF -- "$line" <<< "$out"; then no "$name" "missing line: $line" "$out"; return; fi
  ok "$name"
}

BASE=("access content" "administer menu" "view node.topic.field_content_visibility:community content")
GAINS="view inappropriate reports|close inappropriate reports|remove items outside members-only groups"
role "$T/before" 0 "${BASE[@]}"
role "$T/same" 0 "${BASE[@]}"
role "$T/exact" 0 "${BASE[@]}" "view inappropriate reports" "close inappropriate reports" "remove items outside members-only groups"
role "$T/extra" 0 "${BASE[@]}" "view inappropriate reports" "close inappropriate reports" "remove items outside members-only groups" "administer users"
role "$T/fewer" 0 "${BASE[@]}" "view inappropriate reports" "close inappropriate reports"
role "$T/lost" 0 "access content" "administer menu" "view inappropriate reports" "close inappropriate reports" "remove items outside members-only groups"
role "$T/admin" 1 "${BASE[@]}" "view inappropriate reports" "close inappropriate reports" "remove items outside members-only groups"
role "$T/held" 0 "${BASE[@]}" "view inappropriate reports"

# Without a list: the leg's earlier behaviour.
expect "no list, moved, unchanged: passes" no "administrator role: unchanged by the start on the cut (is_admin and every stored permission)" -- "$T/before" "$T/same" moved
expect "no list, moved, any change: fails" yes "ADMIN ROLE CHANGED: the start on the cut changed the moved site's administrator role (admin-role-before.txt, admin-role-after.txt)" -- "$T/before" "$T/exact" moved
expect "no list, fresh, a change: recorded only" no "" -- "$T/before" "$T/exact" fresh
expect "a list, fresh site: not compared against the list" no "" -- "$T/before" "$T/exact" fresh "$GAINS"

# With the cut's list on a moved site: exactly those.
expect "exactly the listed gains: passes" no "administrator role: gained 3 permissions by the start on the cut; the cut's list has 3" -- "$T/before" "$T/exact" moved "$GAINS"
expect "each gain is named" no "administrator role gained: remove items outside members-only groups" -- "$T/before" "$T/exact" moved "$GAINS"
expect "one more than listed: fails and names it" yes "ADMIN ROLE CHANGED: the moved site's administrator role gained a permission that is not on the cut's list: administer users" -- "$T/before" "$T/extra" moved "$GAINS"
expect "one fewer than listed: fails and names it" yes "ADMIN ROLE CHANGED: the moved site's administrator role did not gain a permission on the cut's list: remove items outside members-only groups" -- "$T/before" "$T/fewer" moved "$GAINS"
expect "nothing gained though listed: fails" yes "ADMIN ROLE CHANGED: the moved site's administrator role did not gain a permission on the cut's list: view inappropriate reports" -- "$T/before" "$T/same" moved "$GAINS"
expect "a permission taken away: fails and names it" yes "ADMIN ROLE CHANGED: the start on the cut took a permission from the moved site's administrator role: view node.topic.field_content_visibility:community content" -- "$T/before" "$T/lost" moved "$GAINS"
expect "is_admin changed: fails" yes "ADMIN ROLE CHANGED: is_admin went from 0 to 1 on the moved site" -- "$T/before" "$T/admin" moved "$GAINS"
expect "a listed one already held before: fails" yes "ADMIN ROLE CHANGED: the moved site's administrator role did not gain a permission on the cut's list: view inappropriate reports" -- "$T/held" "$T/exact" moved "$GAINS"
expect "spaces around a listed name do not matter" no "" -- "$T/before" "$T/exact" moved " view inappropriate reports | close inappropriate reports|remove items outside members-only groups "

# A long list is named in full (no cut at a line length).
LONG=(); LIST=""
for i in $(seq 1 40); do LONG+=("a rather long permission name that fills a line number $i"); LIST="$LIST|a rather long permission name that fills a line number $i"; done
role "$T/long" 0 "${BASE[@]}" "${LONG[@]}"
expect "forty gains, all named" no "administrator role gained: a rather long permission name that fills a line number 40" -- "$T/before" "$T/long" moved "${LIST#|}"
expect "forty gains, one unlisted: the last one is still named" yes "ADMIN ROLE CHANGED: the moved site's administrator role gained a permission that is not on the cut's list: a rather long permission name that fills a line number 40" -- "$T/before" "$T/long" moved "$(sed 's/|a rather long permission name that fills a line number 40$//' <<< "${LIST#|}")"

echo "passed: $PASS  failed: $FAIL"
[ "$FAIL" -eq 0 ]
