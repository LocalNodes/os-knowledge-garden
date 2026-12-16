#!/usr/bin/env bash
#
# The cut walk's existing-site leg (local): a site installed from the code of
# the cut before is started on the new cut, as a redeploy does. The module
# list is read back against what the enabled modules require, the cut's new
# pages are opened signed in, and summary.txt gets one PASS or FAIL line.
#
# Usage, from the repo root of a checkout that has tests/walk/ and both commits:
#   tests/walk/existing.sh <cut before> <cut> [<cut name>]
#
#   tests/walk/existing.sh 0244974 156c760 cut-1126a
#
# Environment (all optional):
#   WALK_INSTALL_FROM   install from this commit, then start once on <cut before>,
#                       then on <cut> (a site as old as staging's; default: install
#                       from <cut before>)
#   WALK_PAGES          the cut's new or changed pages (default tests/walk/cuts/<cut name>.pages;
#                       without one, only the module check runs and the summary says so)
#   WALK_PORT, WALK_COMPOSE_EXTRA, WALK_KEEP_UP=1   as in local.sh
#   WALK_OUT            default test-results/walk/<cut name>-<sha7>/existing-site
#   WALK_PROJECT        default walk-existing-<before7>-<sha7> (a new name gives new volumes)
#
# The leg FAILS when, after the start on the cut, an enabled module requires a
# module that is off or missing; when a site role (site manager, content
# manager) is an admin role, or a group role tied to one of them is an admin
# role or holds any permission (what the platform's install step
# _localnodes_platform_protect_private_groups() leaves; one line names each
# role and what it holds; SITE_ROLE_GROUP_ROLES_PHP in lib.sh); or when a
# listed page answers 404 or a server error to a walker it lists. Every other answer (a redirect, a 403) is recorded.
# A page whose expect line is "not found" must answer 404 instead.
# A BROKEN LOOK or NOT AS CANVAS line (tests/walk/README.md) does not change
# PASS or FAIL; it stops the hand-over by itself.
#   WALK_SEED_AFTER     a PHP script in the repository, run once after the start on the cut with
#                       WALK_GROUP, WALK_MEMBER and WALK_ORGANIZER (seed-after.txt); the leg FAILS when it fails
#   WALK_EXPECT_PERMISSIONS  role:permission pairs, separated by "|", read back after
#                       the start on the cut; the leg FAILS when a role does not hold one
#                       (a permission a newly required module grants on enable)
#   WALK_ADMIN_GAINS    permission names, separated by "|": what the moved site's administrator
#                       role gains by the start on the cut (a cut that turns on a module whose
#                       permissions the role's fixed list allows). The role must gain exactly
#                       these; one more, one fewer, one taken away or a changed is_admin FAILS
#                       the leg. Unset: any change of the moved site's role fails, as before
#   {site_page}, {open_topic}, {closed_topic}, {post} in a pages file: read from the REPORTS_JSON line
#                       the cut's own seed (WALK_SEED_AFTER) prints (a site page, a topic in a group anyone can read,
#                       a topic in a members-only group, a post a member has not reported)
#   {event} in a pages file: an event in the walk's group made by its organizer; the
#                       leg makes one on this throwaway site when there is none
#   {members_only_group} in a pages file or in the after-module pages file: the lowest-id
#                       members-only group, read back from the site after the cut's own seed;
#                       the leg FAILS when there is none
#   WALK_ENABLE_AFTER   a module that is off on the site: turned on after the pages, and the
#                       administrator role read back again; WALK_PAGES_AFTER_ENABLE opens
#                       that pages file again after it, into after-module/ (recorded only)
#   WALK_CANVAS_DIR     where the pages file's canvas screens are found (default
#                       ~/Code/localnodes/lead-handoff; then the repository)
#
# Exit status: 0 PASS, 1 FAIL, 2 a set-up failure.
set -euo pipefail

BEFORE_REF="${1:?usage: tests/walk/existing.sh <cut before> <cut> [<cut name>]}"
CUT_REF="${2:?usage: tests/walk/existing.sh <cut before> <cut> [<cut name>]}"
REPO="$(git rev-parse --show-toplevel)"
sha() { git -C "$REPO" rev-parse --verify "${1}^{commit}"; }
BEFORE="$(sha "$BEFORE_REF")"
CUT_SHA="$(sha "$CUT_REF")"
INSTALL="$(sha "${WALK_INSTALL_FROM:-$BEFORE}")"
CUT="${3:-${CUT_SHA:0:7}}"
PORT="${WALK_PORT:-38080}"
OUT="${WALK_OUT:-$REPO/test-results/walk/$CUT-${CUT_SHA:0:7}/existing-site}"
PROJECT="${WALK_PROJECT:-walk-existing-${BEFORE:0:7}-${CUT_SHA:0:7}}"
PAGES="${WALK_PAGES:-$REPO/tests/walk/cuts/$CUT.pages}"
work() { echo "$HOME/.cache/localnodes-walk/${1:0:7}"; }

say() { printf '[existing %s] %s\n' "$(date +%H:%M:%S)" "$*"; }
fail() { say "STOPPED: $*"; exit 2; }

# shellcheck source=tests/walk/lib.sh
. "$REPO/tests/walk/lib.sh"
for c in "$INSTALL" "$BEFORE" "$CUT_SHA"; do
  walk_export_build "$c" "$(work "$c")"
done
walk_tiktoken "localnodes-walk:${CUT_SHA:0:7}"
mkdir -p "$OUT"

# compose <commit> <args>: that commit's own compose file and image, the walk's overlay.
compose() {
  local c="$1"; shift
  WALK_SHA7="${c:0:7}" WALK_PORT="$PORT" WALK_TIKTOKEN_FILE="$TIKTOKEN_DIR/$VOCAB_NAME" WALK_TIKTOKEN_NAME="$VOCAB_NAME" \
    docker compose -p "$PROJECT" -f "$(work "$c")/src/docker-compose.yaml" -f "$REPO/tests/walk/compose.walk.yaml" \
    ${WALK_COMPOSE_EXTRA:+-f "$WALK_COMPOSE_EXTRA"} "$@"
}
ON="$INSTALL"
stop_site() {
  if [ "${WALK_KEEP_UP:-0}" != "1" ]; then
    say "Stopping $PROJECT (volumes kept)"
    compose "$ON" stop >/dev/null 2>&1 || true
    walk_remove_networks "$PROJECT"
  fi
}
trap stop_site EXIT

# start <commit>: (re)create the site container on that commit's image over the
# same volumes, and wait until its start-up has handed over to the web server.
start() {
  local c="$1" cid
  ON="$c"
  say "Starting the site on ${c:0:7}"
  # Only the site container is recreated, unless the project's networks were
  # removed: then every container is (volumes kept).
  local only=opensocial
  if walk_networks_missing "$PROJECT"; then only=""; say "Its networks were removed: recreating every container (volumes kept)"; fi
  compose "$c" up -d --force-recreate $only >"$OUT/up-${c:0:7}.log" 2>&1 || fail "compose up on ${c:0:7} failed; see $OUT/up-${c:0:7}.log"
  cid="$(compose "$c" ps -q opensocial)"
  for _ in $(seq 1 180); do
    docker logs "$cid" 2>&1 | grep -q '^Starting Apache' && curl -sf --max-time 20 -o /dev/null "http://127.0.0.1:$PORT/user/login" && return 0
    [ "$(docker inspect --format '{{.State.Running}}' "$cid")" = "true" ] || { docker logs --tail 40 "$cid" >&2; fail "the site container stopped while starting on ${c:0:7}"; }
    sleep 5
  done
  fail "the site did not answer within 15 minutes of starting on ${c:0:7}"
}

# required_off: every enabled module's required modules that are off or missing.
REQUIRED_PHP='$all = \Drupal::service("extension.list.module")->getList(); $on = \Drupal::moduleHandler()->getModuleList(); $off = []; foreach (array_keys($on) as $name) { foreach (array_keys($all[$name]->requires ?? []) as $dep) { if (!isset($on[$dep])) { $off[$dep] = $dep . (isset($all[$dep]) ? " (off, needed by $name)" : " (missing, needed by $name)"); } } } ksort($off); echo implode("; ", $off), "\n";'
# The administrator role as stored: whether it is an admin role (one that holds
# every permission whatever is stored), each stored permission, and, where the
# code has the administrator's fixed list, each stored permission that list
# withholds or does not classify (its public withheldReason() and
# unclassified(), run over every stored permission).
ADMIN_ROLE_PHP='$r = \Drupal\user\Entity\Role::load("administrator"); if (!$r) { echo "ADMIN ROLE: no administrator role\n"; return; } $p = $r->getPermissions(); sort($p); echo "is_admin ", ($r->isAdmin() ? 1 : 0), "\n"; foreach ($p as $x) { echo "perm $x\n"; } $c = "\\Drupal\\localnodes_platform\\Account\\AdministratorPermissions"; if (class_exists($c)) { $n = 0; foreach (array_keys(\Drupal::service("user.permissions")->getPermissions()) as $x) { if ($c::withheldReason($x) !== NULL) { $n++; } } echo "withheld on this site ", $n, "\n"; foreach ($p as $x) { $w = $c::withheldReason($x); if ($w !== NULL) { echo "withheld held $x ($w)\n"; } } foreach ($c::unclassified($p) as $x) { echo "unclassified held $x\n"; } } else { echo "no fixed list in this code\n"; }'
# role_line <file>: one line for the summary.
role_line() {
  local f="$1"
  if grep -q '^ADMIN ROLE' "$f"; then grep '^ADMIN ROLE' "$f" | head -1; return; fi
  printf 'is_admin %s, %s permissions stored (sha %s)' "$(sed -n 's/^is_admin //p' "$f")" "$(grep -c '^perm ' "$f")" "$(grep '^perm ' "$f" | sha256sum | cut -c1-12)"
  if grep -q '^withheld on this site' "$f"; then
    printf ', %s of the %s withheld permissions stored, %s unclassified stored' "$(grep -c '^withheld held ' "$f")" "$(sed -n 's/^withheld on this site //p' "$f")" "$(grep -c '^unclassified held ' "$f")"
  else printf ', no fixed list in this code'; fi
  echo
}
drush() { timeout --kill-after=10 180 docker exec -u www-data "$(compose "$ON" ps -q opensocial)" /var/www/html/vendor/bin/drush -r /var/www/html/html --uri="http://127.0.0.1:$PORT" "$@"; }

# The leg needs a site that has never run the cut: a project whose volumes
# already exist (an earlier run, already started on the cut) is refused.
if [ -n "$(docker volume ls -q --filter "label=com.docker.compose.project=$PROJECT")" ]; then
  fail "the project $PROJECT already has volumes from an earlier run; give WALK_PROJECT a new name (nothing is deleted)"
fi

T0=$(date +%s)
say "Installing from ${INSTALL:0:7} (project $PROJECT)"
compose "$INSTALL" up -d $(walk_up_flags "$PROJECT") >"$OUT/up-install.log" 2>&1 || fail "compose up failed; see $OUT/up-install.log"
for _ in $(seq 1 180); do
  curl -sf --max-time 20 -o /dev/null "http://127.0.0.1:$PORT/user/login" && break
  [ "$(docker inspect --format '{{.State.Running}}' "$(compose "$INSTALL" ps -aq opensocial)")" = "true" ] || fail "the site container stopped during the install"
  sleep 10
done
curl -sf --max-time 20 -o /dev/null "http://127.0.0.1:$PORT/user/login" || fail "the install did not answer within 30 minutes"
if [ "$INSTALL" != "$BEFORE" ]; then
  start "$BEFORE"
fi
OFF_BEFORE="$(drush php:eval "$REQUIRED_PHP" 2>/dev/null | tail -1)"
# The administrator role as stored, before the start on the cut.
drush php:eval "$ADMIN_ROLE_PHP" > "$OUT/admin-role-before.txt" 2>&1 || echo "ADMIN ROLE: could not be read" >> "$OUT/admin-role-before.txt"

start "$CUT_SHA"
CID="$(compose "$CUT_SHA" ps -q opensocial)"
docker logs "$CID" > "$OUT/start-log.txt" 2>&1
# The start's own lines about modules, literally.
grep -E "^(Turning on|Required modules|Every module)|ERROR|will be installed|has been installed" "$OUT/start-log.txt" > "$OUT/start-lines.txt" || true
OFF_AFTER="$(drush php:eval "$REQUIRED_PHP" 2>/dev/null | tail -1)" || OFF_AFTER="(could not read the module list)"
# Site roles grant nothing inside groups (read back after the start on the cut).
drush php:eval "$SITE_ROLE_GROUP_ROLES_PHP" > "$OUT/site-role-group-roles.txt" 2>/dev/null \
  || echo "SITE ROLE IN GROUPS: could not read the roles back" >> "$OUT/site-role-group-roles.txt"
grep -q '^site-role group roles: ' "$OUT/site-role-group-roles.txt" \
  || echo "SITE ROLE IN GROUPS: the read-back did not finish" >> "$OUT/site-role-group-roles.txt"
# The administrator role again, after the start on the cut. A moved site keeps
# its role as the cut before stored it (no update function changes it): any
# difference fails the leg, unless the cut names what the role gains
# (WALK_ADMIN_GAINS): then exactly those, and nothing else, may differ
# (walk_admin_role_change in lib.sh). A fresh site of a cut with the fixed
# list must be no admin role and store no withheld or unclassified permission.
SITE_KIND=moved
if [ "$CUT_SHA" = "$BEFORE" ] && [ "$INSTALL" = "$BEFORE" ]; then SITE_KIND=fresh; fi
drush php:eval "$ADMIN_ROLE_PHP" > "$OUT/admin-role-after.txt" 2>&1 || echo "ADMIN ROLE: could not be read" >> "$OUT/admin-role-after.txt"
: > "$OUT/admin-role.txt"
if grep -q '^ADMIN ROLE' "$OUT/admin-role-before.txt" "$OUT/admin-role-after.txt"; then
  grep -h '^ADMIN ROLE' "$OUT/admin-role-before.txt" "$OUT/admin-role-after.txt" >> "$OUT/admin-role.txt"
else
  walk_admin_role_change "$OUT/admin-role-before.txt" "$OUT/admin-role-after.txt" "$SITE_KIND" "${WALK_ADMIN_GAINS:-}" >> "$OUT/admin-role.txt"
  if [ "$SITE_KIND" = fresh ] && grep -q '^withheld on this site' "$OUT/admin-role-after.txt"; then
    if grep -q '^is_admin 1' "$OUT/admin-role-after.txt"; then echo "ADMIN ROLE: the fresh site's administrator role is an admin role" >> "$OUT/admin-role.txt"; fi
    grep -E '^(withheld|unclassified) held ' "$OUT/admin-role-after.txt" | sed 's/^/ADMIN ROLE: the fresh site'"'"'s administrator role stores /' >> "$OUT/admin-role.txt" || true
  fi
fi

# A group with a plain member and an organizer (a group manager), lowest id first.
read -r GROUP MEMBER ORGANIZER < <(drush php:eval '$ids = \Drupal::entityTypeManager()->getStorage("group")->getQuery()->accessCheck(FALSE)->sort("id")->execute(); foreach ($ids as $id) { $g = \Drupal\group\Entity\Group::load($id); $m = $o = NULL; foreach ($g->getMembers() as $ms) { $managed = (bool) array_filter(array_keys($ms->getRoles(FALSE)), fn($r) => str_ends_with($r, "group_manager")); if ($managed && !$o) { $o = $ms->getUser()->getAccountName(); } if (!$managed && !$m) { $m = $ms->getUser()->getAccountName(); } } if ($m && $o) { echo "$id $m $o\n"; break; } }' 2>/dev/null | tail -1) || true

# An event of the organizer's in that group, for {event} in the pages file.
EVENT=""
if [ -n "${GROUP:-}" ] && [ -f "$PAGES" ] && grep -q '{event}' "$PAGES"; then
  EVENT="$(drush php:eval '$g = \Drupal\group\Entity\Group::load('"$GROUP"'); $u = user_load_by_name("'"$ORGANIZER"'"); foreach ($g->getRelatedEntities("group_node:event") as $n) { if ((int) $n->getOwnerId() === (int) $u->id()) { echo $n->id(), "\n"; return; } } $n = \Drupal\node\Entity\Node::create(["type" => "event", "title" => "Walk: spring seed swap", "uid" => $u->id(), "status" => 1, "field_event_date" => "2027-04-10T17:00:00", "field_event_date_end" => "2027-04-10T19:00:00", "field_content_visibility" => "group", "field_event_enroll" => 1, "field_enroll_method" => 1]); $n->save(); $g->addRelationship($n, "group_node:event"); echo $n->id(), "\n";' 2>/dev/null | tail -1)" || EVENT=""
fi
# {approval_group}, {round} and the approval-member and approval-organizer
# walkers: the lowest-id group whose every way in needs approval or an invite
# (request, added), with a plain member and an organizer. Who decides there is
# read back before and after one cron run (members of such a group decide by
# default; earlier members are put on the list by cron). {round} is an open
# decision there that both walkers decide on; one is opened by the member when
# there is none.
APPROVAL_GROUP=""; APPROVAL_MEMBER=""; APPROVAL_ORGANIZER=""; ROUND=""
: > "$OUT/approval.txt"
if [ -f "$PAGES" ] && grep -qE '\{approval_group\}|\{round\}|approval-(member|organizer)' "$PAGES"; then
  read -r APPROVAL_GROUP APPROVAL_MEMBER APPROVAL_ORGANIZER < <(drush php:eval '$ids = \Drupal::entityTypeManager()->getStorage("group")->getQuery()->accessCheck(FALSE)->sort("id")->execute(); foreach ($ids as $id) { $g = \Drupal\group\Entity\Group::load($id); if (!$g->hasField("field_group_allowed_join_method")) { continue; } $ways = array_filter(array_column($g->get("field_group_allowed_join_method")->getValue(), "value")); if (!$ways || array_diff($ways, ["request", "added"])) { continue; } $m = $o = NULL; foreach ($g->getMembers() as $ms) { $managed = (bool) array_filter(array_keys($ms->getRoles(FALSE)), fn($r) => str_ends_with($r, "group_manager")); if ($managed && !$o) { $o = $ms->getUser()->getAccountName(); } if (!$managed && !$m) { $m = $ms->getUser()->getAccountName(); } } if ($m && $o) { echo "$id $m $o\n"; break; } }' 2>/dev/null | tail -1) || true
  if [ -n "$APPROVAL_GROUP" ]; then
    STANDING_PHP='$g = \Drupal\group\Entity\Group::load('"$APPROVAL_GROUP"'); $r = \Drupal::service("localnodes_consensus.roster"); $ways = implode(", ", array_column($g->get("field_group_allowed_join_method")->getValue(), "value")); foreach (["member" => "'"$APPROVAL_MEMBER"'", "organizer" => "'"$APPROVAL_ORGANIZER"'"] as $k => $n) { $u = user_load_by_name($n); echo "$k $n: ", ($r->standing($g, (int) $u->id()) ?? "not on the list"), "; "; } echo "(group ", $g->id(), ", ways in: $ways)\n";'
    echo "who decides in the approval group, before cron: $(drush php:eval "$STANDING_PHP" 2>&1 | tail -1)" >> "$OUT/approval.txt"
    drush cron >/dev/null 2>&1 || echo "cron: the run reported an error" >> "$OUT/approval.txt"
    echo "who decides in the approval group, after cron: $(drush php:eval "$STANDING_PHP" 2>&1 | tail -1)" >> "$OUT/approval.txt"
    if grep -q '{round}' "$PAGES"; then
      ROUND="$(drush php:eval '$g = \Drupal\group\Entity\Group::load('"$APPROVAL_GROUP"'); $m = user_load_by_name("'"$APPROVAL_MEMBER"'"); $o = user_load_by_name("'"$APPROVAL_ORGANIZER"'"); $want = [(int) $m->id(), (int) $o->id()]; foreach (\Drupal::entityTypeManager()->getStorage("localnodes_consensus_round")->loadByProperties(["gid" => $g->id()]) as $round) { if ($round->getStatus() === "open" && !array_diff($want, $round->getOpeningRoster())) { echo $round->id(), " existing\n"; return; } } $allowed = array_column($g->get("field_group_allowed_visibility")->getValue(), "value"); $round = \Drupal::service("localnodes_consensus.round_lifecycle")->open($g, $m, "everyday", "Walk: bring a folding table to the next evening.", in_array("group", $allowed, TRUE) ? ["visibility" => "group"] : []); echo $round->id(), " opened by the member\n";' 2>&1 | tail -1)" || ROUND=""
      echo "decision for {round}: ${ROUND:-none (could not be found or opened)}" >> "$OUT/approval.txt"
      ROUND="${ROUND%% *}"; [[ "$ROUND" =~ ^[0-9]+$ ]] || ROUND=""
    fi
  else
    echo "APPROVAL GROUP: no group whose every way in needs approval has both a plain member and an organizer" >> "$OUT/approval.txt"
  fi
fi

# The administrator who runs no group (admin-none), the administrator who runs
# the walked group (admin-runs, given the organizer's own group roles there)
# and a site manager in no group (sitemanager), made on this throwaway site
# when the pages file walks them. The roles are the site's own, as installed.
ADMIN_NONE=""; ADMIN_RUNS=""; SITEMANAGER=""
: > "$OUT/people.txt"
if [ -f "$PAGES" ] && [ -n "${GROUP:-}" ] && grep -qE '^(admin-none|admin-runs|sitemanager)[ ,]|,(admin-none|admin-runs|sitemanager)[ ,]' "$PAGES"; then
  drush php:eval '$g = \Drupal\group\Entity\Group::load('"$GROUP"'); $own = array_keys($g->getMember(user_load_by_name("'"$ORGANIZER"'"))->getRoles(FALSE)); foreach (["walk-admin-none" => ["administrator"], "walk-admin-runs" => ["administrator"], "walk-sitemanager" => ["sitemanager"]] as $name => $roles) { $u = user_load_by_name($name) ?: \Drupal\user\Entity\User::create(["name" => $name, "mail" => "$name@example.invalid", "status" => 1]); foreach (array_merge($roles, ["verified"]) as $role) { if (\Drupal\user\Entity\Role::load($role)) { $u->addRole($role); } } $u->save(); if ($name === "walk-admin-runs" && !$g->getMember($u)) { $g->addMember($u, ["group_roles" => $own]); } $runs = []; if (class_exists("\\Drupal\\localnodes_platform\\Plugin\\Action\\AddMembersToRunGroup")) { foreach (\Drupal::entityTypeManager()->getStorage("group")->getQuery()->accessCheck(FALSE)->execute() as $id) { if (\Drupal\localnodes_platform\Plugin\Action\AddMembersToRunGroup::runs($id, $u)) { $runs[] = $id; } } $runs = $runs ? "runs group " . implode(", ", $runs) : "runs no group"; } else { $runs = "the rule of who runs a group is not in this code"; } $a = \Drupal\user\Entity\Role::load($roles[0]); echo "walker $name: roles ", implode(", ", $u->getRoles(TRUE)), "; ", $roles[0], " is ", ($a && $a->isAdmin() ? "an admin role" : "not an admin role"), "; ", $runs, "\n"; }' >> "$OUT/people.txt" 2>&1 \
    || echo "PEOPLE: the administrator and site manager walkers could not be made" >> "$OUT/people.txt"
  grep -q '^walker walk-admin-none' "$OUT/people.txt" && ADMIN_NONE=walk-admin-none
  grep -q '^walker walk-admin-runs' "$OUT/people.txt" && ADMIN_RUNS=walk-admin-runs
  grep -q '^walker walk-sitemanager' "$OUT/people.txt" && SITEMANAGER=walk-sitemanager
fi
# One sign-in link per person: a walker who is the same person as another gets
# the same link (a one-time link stops working once that person signs in).
declare -A LINKS_BY_NAME=()
for n in "${MEMBER:-}" "${ORGANIZER:-}" "$APPROVAL_MEMBER" "$APPROVAL_ORGANIZER" "$ADMIN_NONE" "$ADMIN_RUNS" "$SITEMANAGER"; do
  if [ -n "$n" ] && [ -z "${LINKS_BY_NAME[$n]:-}" ]; then LINKS_BY_NAME[$n]="$(drush uli --name="$n" --no-browser 2>/dev/null | tail -1)"; fi
done
link() { if [ -n "$1" ]; then echo "${LINKS_BY_NAME[$1]:-}"; fi; }
# The site's first account (uid 1), when the pages file walks it, and the
# walked member's account id for {member_uid}.
# The platform blocks account 1 at install, so it cannot sign in; on this
# throwaway site it is unblocked for the walk and blocked again at the end
# (both read back, first-account.txt).
FIRST_LINK=""
: > "$OUT/first-account.txt"
ACCOUNT1_PHP='$u = \Drupal\user\Entity\User::load(1); echo $u ? ($u->isActive() ? "active" : "blocked") : "none", "\n";'
if [ -f "$PAGES" ] && grep -qE '^(first-account)[ ,]|,first-account[ ,]|^(first-account)[ ,]' "$PAGES" "${WALK_PAGES_AFTER_ENABLE:-/dev/null}"; then
  A1="$(drush php:eval "$ACCOUNT1_PHP" 2>/dev/null | tail -1)" || A1="unread"
  echo "account 1 before the walk: $A1" >> "$OUT/first-account.txt"
  if [ "$A1" = blocked ]; then
    drush php:eval '\Drupal\user\Entity\User::load(1)->activate()->save();' >/dev/null 2>&1 || true
    echo "account 1 unblocked for the walk: $(drush php:eval "$ACCOUNT1_PHP" 2>/dev/null | tail -1)" >> "$OUT/first-account.txt"
  fi
  FIRST_LINK="$(drush uli --uid=1 --no-browser 2>/dev/null | tail -1)" || FIRST_LINK=""
  [ -n "$FIRST_LINK" ] || echo "FIRST ACCOUNT: no sign-in link" >> "$OUT/first-account.txt"
fi
# block_account1_again: put account 1 back as it was before the walk.
block_account1_again() {
  if [ "${A1:-}" = blocked ]; then
    drush php:eval '\Drupal\user\Entity\User::load(1)->block()->save();' >/dev/null 2>&1 || true
    echo "account 1 after the walk, blocked again: $(drush php:eval "$ACCOUNT1_PHP" 2>/dev/null | tail -1)" >> "$OUT/first-account.txt"
  fi
}
MEMBER_UID=""
if [ -f "$PAGES" ] && grep -q '{member_uid}' "$PAGES" && [ -n "${MEMBER:-}" ]; then
  MEMBER_UID="$(drush php:eval 'echo user_load_by_name("'"$MEMBER"'")->id(), "\n";' 2>/dev/null | tail -1)" || MEMBER_UID=""
  [[ "$MEMBER_UID" =~ ^[0-9]+$ ]] || MEMBER_UID=""
fi

# A cut's own seed (WALK_SEED_AFTER, a PHP script in the repository): run once
# on this throwaway site after the start on the cut, told the walked group
# and its member and organizer. What it prints is kept in seed-after.txt; a
# seed that fails fails the leg.
SEED_AFTER_FAILED=""
: > "$OUT/seed-after.txt"
if [ -n "${WALK_SEED_AFTER:-}" ] && [ -n "${GROUP:-}" ]; then
  [ -f "$REPO/$WALK_SEED_AFTER" ] || fail "WALK_SEED_AFTER names no file in the repository: $WALK_SEED_AFTER"
  SEED_CID="$(compose "$ON" ps -q opensocial)"
  docker exec "$SEED_CID" mkdir -p /tmp/walk
  docker cp "$REPO/$WALK_SEED_AFTER" "$SEED_CID:/tmp/walk/seed-after.php"
  timeout --kill-after=10 300 docker exec -u www-data -e WALK_GROUP="$GROUP" -e WALK_MEMBER="$MEMBER" -e WALK_ORGANIZER="$ORGANIZER" "$SEED_CID" \
    /var/www/html/vendor/bin/drush -r /var/www/html/html --uri="http://127.0.0.1:$PORT" php:script /tmp/walk/seed-after.php > "$OUT/seed-after.txt" 2>&1 \
    || { SEED_AFTER_FAILED=1; echo "SEED AFTER: $WALK_SEED_AFTER failed; see seed-after.txt" >> "$OUT/seed-after.txt"; }
fi

# The ids the cut's seed printed, for {site_page}, {open_topic}, {closed_topic} and {post}.
SEED_SITE_PAGE=""; SEED_OPEN_TOPIC=""; SEED_CLOSED_TOPIC=""; SEED_POST=""
if [ -s "$OUT/seed-after.txt" ] && grep -q '^REPORTS_JSON=' "$OUT/seed-after.txt"; then
  seed_id() { sed -n 's/^REPORTS_JSON=//p' "$OUT/seed-after.txt" | tail -1 | sed -n 's/.*"'"$1"'":\([0-9]*\).*/\1/p'; }
  SEED_SITE_PAGE="$(seed_id site_page)"; SEED_OPEN_TOPIC="$(seed_id open_topic)"; SEED_CLOSED_TOPIC="$(seed_id closed_topic)"; SEED_POST="$(seed_id member_post)"
fi
# {members_only_group} in a pages file: the lowest-id members-only flexible
# group, read back from the site after the cut's own seed. It is found by its
# visibility, never by its name or a fixed id, and the visibility is read from
# the loaded group. The leg FAILS when a pages file wants one and there is none.
WALK_MEMBERS_ONLY_GROUP=""; MEMBERS_ONLY_VISIBILITY=""; MEMBERS_ONLY_WANTED=""
if grep -qs '{members_only_group}' "$PAGES" "${WALK_PAGES_AFTER_ENABLE:-/dev/null}"; then MEMBERS_ONLY_WANTED=1; fi
if [ -n "$MEMBERS_ONLY_WANTED" ]; then
  read -r WALK_MEMBERS_ONLY_GROUP MEMBERS_ONLY_VISIBILITY < <(drush php:eval '$ids = \Drupal::entityTypeManager()->getStorage("group")->getQuery()->accessCheck(FALSE)->condition("type", "flexible_group")->condition("field_flexible_group_visibility", "members")->sort("id")->range(0, 1)->execute(); foreach ($ids as $id) { $g = \Drupal\group\Entity\Group::load($id); if ($g) { echo $g->id(), " ", $g->get("field_flexible_group_visibility")->value, "\n"; } }' 2>/dev/null | tail -1) || true
  if ! [[ "$WALK_MEMBERS_ONLY_GROUP" =~ ^[0-9]+$ ]] || [ "$MEMBERS_ONLY_VISIBILITY" != members ]; then WALK_MEMBERS_ONLY_GROUP=""; fi
  if [ -z "$WALK_MEMBERS_ONLY_GROUP" ]; then say "no members-only group on the $SITE_KIND site"; fi
fi
export WALK_MEMBERS_ONLY_GROUP

# Permissions a role must hold after the start on the cut (WALK_EXPECT_PERMISSIONS).
: > "$OUT/permissions.txt"
if [ -n "${WALK_EXPECT_PERMISSIONS:-}" ]; then
  IFS='|' read -r -a PAIRS <<< "$WALK_EXPECT_PERMISSIONS"
  for pair in "${PAIRS[@]}"; do
    role="${pair%%:*}"; perm="${pair#*:}"
    held="$(drush php:eval '$r = \Drupal\user\Entity\Role::load("'"$role"'"); echo ($r && $r->hasPermission("'"$perm"'")) ? "yes" : "no", "\n";' 2>/dev/null | tail -1)" || held="unread"
    if [ "$held" = yes ]; then echo "permission: $role holds \"$perm\"" >> "$OUT/permissions.txt"
    else echo "PERMISSION MISSING: $role does not hold \"$perm\" ($held)" >> "$OUT/permissions.txt"; fi
  done
fi

STATUS=0
if [ -n "$OFF_AFTER" ]; then STATUS=1; fi
if grep -q '^PERMISSION MISSING' "$OUT/permissions.txt"; then STATUS=1; fi
if [ -n "$SEED_AFTER_FAILED" ]; then STATUS=1; fi
if [ -n "$MEMBERS_ONLY_WANTED" ] && [ -z "$WALK_MEMBERS_ONLY_GROUP" ]; then STATUS=1; fi
if [ -f "$PAGES" ] && grep -q '{event}' "$PAGES" && [ -z "$EVENT" ]; then STATUS=1; fi
if grep -q '^SITE ROLE IN GROUPS' "$OUT/site-role-group-roles.txt"; then STATUS=1; fi
if grep -q '^ADMIN ROLE' "$OUT/admin-role.txt"; then STATUS=1; fi
if [ -f "$PAGES" ] && [ -z "${GROUP:-}" ]; then STATUS=1; fi
if grep -q '^APPROVAL GROUP' "$OUT/approval.txt" || grep -q '^PEOPLE' "$OUT/people.txt"; then STATUS=1; fi
if [ -f "$PAGES" ] && grep -q '{round}' "$PAGES" && [ -z "$ROUND" ]; then STATUS=1; fi
if [ -f "$PAGES" ] && [ -n "${GROUP:-}" ]; then
  say "Opening the cut's pages in group $GROUP as each listed walker"
  set +e
  (cd "$REPO" && WALK_SPEC=existing.spec.ts WALK_BASE_URL="http://127.0.0.1:$PORT" WALK_OUT="$OUT" WALK_PAGES="$PAGES" WALK_GROUP="$GROUP" WALK_EVENT="$EVENT" \
    WALK_APPROVAL_GROUP="$APPROVAL_GROUP" WALK_ROUND="$ROUND" WALK_SITE_KIND="$SITE_KIND" WALK_MEMBER_UID="$MEMBER_UID" WALK_LINK_FIRST_ACCOUNT="$FIRST_LINK" \
    WALK_SITE_PAGE="$SEED_SITE_PAGE" WALK_OPEN_TOPIC="$SEED_OPEN_TOPIC" WALK_CLOSED_TOPIC="$SEED_CLOSED_TOPIC" WALK_POST="$SEED_POST" \
    WALK_LINK_MEMBER="$(link "$MEMBER")" WALK_LINK_ORGANIZER="$(link "$ORGANIZER")" \
    WALK_LINK_APPROVAL_MEMBER="$(link "$APPROVAL_MEMBER")" WALK_LINK_APPROVAL_ORGANIZER="$(link "$APPROVAL_ORGANIZER")" \
    WALK_LINK_ADMIN_NONE="$(link "$ADMIN_NONE")" WALK_LINK_ADMIN_RUNS="$(link "$ADMIN_RUNS")" WALK_LINK_SITEMANAGER="$(link "$SITEMANAGER")" \
    timeout --kill-after=30 1800 npx --no-install playwright test -c tests/walk/playwright.config.ts) > "$OUT/pages-run.log" 2>&1
  PAGES_STATUS=$?
  set -e
  [ "$PAGES_STATUS" -eq 0 ] || STATUS=1
fi

# WALK_ENABLE_AFTER=<module>: after the pages, turn on one module that is off
# on this site and read the administrator role back again (whether turning a
# module on rewrites the role). The module's state is read back before and
# after; a module already on is not turned on. Recorded only: PASS or FAIL
# does not change.
: > "$OUT/enable-after.txt"
if [ -n "${WALK_ENABLE_AFTER:-}" ]; then
  M_ON_PHP='echo \Drupal::moduleHandler()->moduleExists("'"$WALK_ENABLE_AFTER"'") ? "on" : "off", "\n";'
  M_BEFORE="$(drush php:eval "$M_ON_PHP" 2>/dev/null | tail -1)" || M_BEFORE="unread"
  if [ "$M_BEFORE" = off ]; then
    drush en -y "$WALK_ENABLE_AFTER" > "$OUT/enable-after-drush.txt" 2>&1 || true
    drush cr >/dev/null 2>&1 || true
    M_AFTER="$(drush php:eval "$M_ON_PHP" 2>/dev/null | tail -1)" || M_AFTER="unread"
    drush php:eval "$ADMIN_ROLE_PHP" > "$OUT/admin-role-after-module.txt" 2>&1 || echo "ADMIN ROLE: could not be read" >> "$OUT/admin-role-after-module.txt"
    echo "module $WALK_ENABLE_AFTER: $M_BEFORE before, $M_AFTER after turning it on (read back)" >> "$OUT/enable-after.txt"
    echo "administrator role after turning on $WALK_ENABLE_AFTER: $(role_line "$OUT/admin-role-after-module.txt")" >> "$OUT/enable-after.txt"
    B="$(grep -E '^(is_admin|perm) ' "$OUT/admin-role-after.txt" || true)"; A="$(grep -E '^(is_admin|perm) ' "$OUT/admin-role-after-module.txt" || true)"
    if [ -z "$A" ]; then echo "administrator role: not read after turning on $WALK_ENABLE_AFTER (admin-role-after-module.txt)" >> "$OUT/enable-after.txt"
    elif [ "$B" = "$A" ]; then echo "administrator role: unchanged by turning on $WALK_ENABLE_AFTER" >> "$OUT/enable-after.txt"
    else echo "administrator role: changed by turning on $WALK_ENABLE_AFTER: $(diff <(echo "$B") <(echo "$A") | grep -c '^<') lines gone, $(diff <(echo "$B") <(echo "$A") | grep -c '^>') lines new (admin-role-after.txt, admin-role-after-module.txt)" >> "$OUT/enable-after.txt"; fi
    # WALK_PAGES_AFTER_ENABLE=<pages file>: those pages again, after the module,
    # with new sign-in links, into after-module/ (recorded only).
    if [ -n "${WALK_PAGES_AFTER_ENABLE:-}" ] && [ -n "${GROUP:-}" ]; then
      fresh_link() { if [ -n "$1" ]; then drush uli --name="$1" --no-browser 2>/dev/null | tail -1; fi; }
      mkdir -p "$OUT/after-module"
      set +e
      (cd "$REPO" && WALK_SPEC=existing.spec.ts WALK_BASE_URL="http://127.0.0.1:$PORT" WALK_OUT="$OUT/after-module" WALK_PAGES="$WALK_PAGES_AFTER_ENABLE" WALK_GROUP="$GROUP" \
        WALK_SITE_KIND="$SITE_KIND" WALK_MEMBER_UID="$MEMBER_UID" WALK_LINK_FIRST_ACCOUNT="$(drush uli --uid=1 --no-browser 2>/dev/null | tail -1)" \
        WALK_LINK_ADMIN_NONE="$(fresh_link "$ADMIN_NONE")" WALK_LINK_ADMIN_RUNS="$(fresh_link "$ADMIN_RUNS")" WALK_LINK_SITEMANAGER="$(fresh_link "$SITEMANAGER")" \
        WALK_LINK_MEMBER="$(fresh_link "$MEMBER")" \
        timeout --kill-after=30 1800 npx --no-install playwright test -c tests/walk/playwright.config.ts) > "$OUT/after-module/pages-run.log" 2>&1
      echo "pages after turning on $WALK_ENABLE_AFTER ($WALK_PAGES_AFTER_ENABLE): exit $? (after-module/)" >> "$OUT/enable-after.txt"
      set -e
      cat "$OUT/after-module/steps.txt" "$OUT/after-module/pages.txt" >> "$OUT/enable-after.txt" 2>/dev/null || true
      grep -h '^BROKEN LOOK' "$OUT/after-module/look.txt" >> "$OUT/enable-after.txt" 2>/dev/null || true
    fi
  else
    echo "module $WALK_ENABLE_AFTER: $M_BEFORE before the step; not turned on (it must be off)" >> "$OUT/enable-after.txt"
  fi
fi

block_account1_again
if grep -q '^FIRST ACCOUNT' "$OUT/first-account.txt"; then STATUS=1; fi
{
  if [ "$STATUS" -eq 0 ]; then echo "# EXISTING-SITE LEG: PASS"; else echo "# EXISTING-SITE LEG: FAIL"; fi
  sed 's/^/# /' "$OUT/first-account.txt"
  grep '^SITE ROLE IN GROUPS' "$OUT/site-role-group-roles.txt" | sed 's/^/# /' || true
  grep '^ADMIN ROLE' "$OUT/admin-role.txt" | sed 's/^/# /' || true
  if [ -f "$OUT/look.txt" ]; then grep '^BROKEN LOOK' "$OUT/look.txt" | sed 's/^/# /' || true; fi
  if [ -f "$OUT/canvas.txt" ]; then grep '^NOT AS CANVAS' "$OUT/canvas.txt" | sed 's/^/# /' || true; fi
  if [ -f "$OUT/steps.txt" ]; then grep '^NOT AS EXPECTED' "$OUT/steps.txt" | sed 's/^/# /' || true; fi
  grep -E '^(APPROVAL GROUP|PEOPLE)' "$OUT/approval.txt" "$OUT/people.txt" -h | sed 's/^/# /' || true
  if [ -n "$MEMBERS_ONLY_WANTED" ] && [ -z "$WALK_MEMBERS_ONLY_GROUP" ]; then echo "# MEMBERS-ONLY GROUP: no members-only group on the $SITE_KIND site"; fi
  echo "# local build; installed from ${INSTALL:0:7}$([ "$INSTALL" != "$BEFORE" ] && echo ", started on ${BEFORE:0:7}"), then started on ${CUT_SHA:0:7} ($CUT); project $PROJECT"
  echo "# required modules off before the cut's start: ${OFF_BEFORE:-none}"
  echo "# required modules off after the cut's start: ${OFF_AFTER:-none}"
  echo "# $(grep '^site-role group roles: ' "$OUT/site-role-group-roles.txt" || echo 'site-role group roles: not read'), after the cut's start"
  echo "# site kind: $SITE_KIND"
  echo "# administrator role before the cut's start: $(role_line "$OUT/admin-role-before.txt")"
  echo "# administrator role after the cut's start: $(role_line "$OUT/admin-role-after.txt")"
  grep -v '^ADMIN ROLE' "$OUT/admin-role.txt" | sed 's/^/# /' || true
  sed 's/^/# /' "$OUT/enable-after.txt"
  echo "# the start's module lines:"; sed 's/^/#   /' "$OUT/start-lines.txt"
  sed 's/^/# /' "$OUT/permissions.txt"
  grep -E '^(SEED AFTER|REPORTS_JSON|READBACK)' "$OUT/seed-after.txt" | sed 's/^/# /' || true
  if [ -n "$EVENT" ]; then echo "# event for {event}: $EVENT (the organizer's, in group ${GROUP:-})"; fi
  sed 's/^/# /' "$OUT/approval.txt" "$OUT/people.txt"
  if [ -n "$APPROVAL_GROUP" ]; then echo "# approval group for {approval_group}: $APPROVAL_GROUP, member $APPROVAL_MEMBER, organizer $APPROVAL_ORGANIZER"; fi
  if [ -n "$WALK_MEMBERS_ONLY_GROUP" ]; then echo "# members_only_group: gid=$WALK_MEMBERS_ONLY_GROUP visibility=$MEMBERS_ONLY_VISIBILITY"; fi
  if [ ! -f "$PAGES" ]; then echo "# pages: none listed for $CUT ($PAGES); only the module check ran"
  elif [ -z "${GROUP:-}" ]; then echo "# pages: not opened, no group with both a plain member and an organizer"
  else echo "# pages: group $GROUP, member $MEMBER, organizer $ORGANIZER; exit ${PAGES_STATUS}"; cat "$OUT/pages.txt" 2>/dev/null; echo; cat "$OUT/look.txt" 2>/dev/null; echo; cat "$OUT/canvas.txt" 2>/dev/null; echo; cat "$OUT/steps.txt" 2>/dev/null; fi
  echo "# seconds: $(( $(date +%s) - T0 ))"
} > "$OUT/summary.txt"
cat "$OUT/summary.txt"
exit "$STATUS"
