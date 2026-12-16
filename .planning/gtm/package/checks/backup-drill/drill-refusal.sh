#!/usr/bin/env bash
# shellcheck disable=SC2015,SC2016
# (SC2015: every "a && b || fail" here means fail unless both hold. SC2016: Go
# templates and sh -c bodies are single-quoted on purpose.)
#
# Cross-house refusal check of the backup drill (procedure I, step 10).
# The founder runs it on the operator's machine, which holds the operator key and
# the read key, with DOCKER_HOST aimed at the app host over their own SSH, after
# the morning check and before house B's app is deleted, and only after the
# outside read of this file ends MERGE.
#
#   DOCKER_HOST=ssh://<host> drill-refusal.sh \
#     --set <prefix>/<A uuid>/sets/<T>.tar.gpg --a-uuid <A uuid> \
#     --b-name backupdrill-b-<yyyymmdd> --b-app <B app uuid> --b-url https://<B host>/ \
#     --storage <conf with the S3_* lines and the read key> \
#     --private-key <operator key file> [--passphrase-file <file>] \
#     --restore-site <checkout at the chosen revision>/scripts/backup/restore-site.sh
#
# It offers A's set to B twice, through restore-site.sh, from a temporary registry
# it deletes on exit:
#   case 1: a line for B with B's container and B's UUIDs (live and accepts);
#   case 2: a line naming B's container with A's UUID as live and accepts.
# Before and after, it prints B's database and files hashes (the command of
# drill-host.sh, copied here unchanged) and B's front page HTTP status. It passes
# only when both cases exit 1 with restore-site's "Nothing on the site was changed"
# refusal, B's hashes are unchanged and B answers 200.
#
# Before anything it refuses a B name that is not backupdrill-b-<yyyymmdd> and an
# app whose running opensocial container does not carry Coolify labels naming that
# site. It prints fixed labels only, with UTC times, names, UUIDs, hashes, exit codes
# and HTTP statuses; on a failure "FAIL <label>". It never prints restore-site's own
# output, a key or a passphrase.
#
# Exit status: 0 both refused and B unchanged, 1 FAIL, 2 usage.
#
# DRILL_EXPECT_DAEMON_ID is required, from the operator's independent inventory.
# Production requires SSH Docker transport and HTTPS for B and storage.
# --localhost-test instead requires a local Docker socket, loopback HTTP storage
# and B at http://<B name>.localhost:<port>/, pinned to 127.0.0.1 by curl.
# --self-test [--mutations] runs local shell checks with stand-ins, including
# actual drill-host.sh invocations. It does not prove a running site's restore.

set +xv
set -euo pipefail
umask 077

# Local shell checks invoke drill-host.sh for every host refusal. They use
# stand-ins inside a disposable user namespace and never contact Docker.
if [ "${1:-}" = --self-test ]; then
  shift
  exec python3 "$(dirname "$(readlink -f "${BASH_SOURCE[0]}")")/test-drill.py" "$@"
fi

DOCKER="${DRILL_DOCKER_BIN:-docker}"
DRUSH='/var/www/html/vendor/bin/drush --root=/var/www/html/html'
NAME_RE='^backupdrill-[ab]-[0-9]{8}$'
APP_RE='^[a-z0-9]{8,40}$'
UUID_RE='^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$'

now() { date -u +%Y-%m-%dT%H:%M:%SZ; }
say() { printf '%s\n' "$*"; }
fail() { printf 'FAIL %s\n' "$1"; exit 1; }
usage() { printf 'usage: %s\n' "$1" >&2; exit 2; }

SET="" A_UUID="" B_NAME="" B_APP="" B_URL="" STORAGE="" KEY="" PASSFILE="" RESTORE="" LOCALHOST_TEST=0
while [ $# -gt 0 ]; do
  case "$1" in
    --localhost-test) ;;
    --*) [ $# -ge 2 ] && [ -n "$2" ] && [[ "$2" != --* ]] || usage "option needs a value" ;;
  esac
  case "$1" in
    --localhost-test) LOCALHOST_TEST=1; shift ;;
    --set) SET="${2:-}"; shift 2 ;;
    --a-uuid) A_UUID="${2:-}"; shift 2 ;;
    --b-name) B_NAME="${2:-}"; shift 2 ;;
    --b-app) B_APP="${2:-}"; shift 2 ;;
    --b-url) B_URL="${2:-}"; shift 2 ;;
    --storage) STORAGE="${2:-}"; shift 2 ;;
    --private-key) KEY="${2:-}"; shift 2 ;;
    --passphrase-file) PASSFILE="${2:-}"; shift 2 ;;
    --restore-site) RESTORE="${2:-}"; shift 2 ;;
    *) usage "unknown argument" ;;
  esac
done
[ -n "$SET" ] && [ -n "$A_UUID" ] && [ -n "$B_NAME" ] && [ -n "$B_APP" ] && [ -n "$B_URL" ] \
  && [ -n "$STORAGE" ] && [ -n "$KEY" ] && [ -n "$RESTORE" ] || usage "drill-refusal.sh --set … --a-uuid … --b-name … --b-app … --b-url … --storage … --private-key … [--passphrase-file …] --restore-site …"

# --- the guard, before anything -------------------------------------------------------
[[ "$B_NAME" =~ $NAME_RE ]] && [ "${B_NAME:12:1}" = b ] || fail "guard name B"
[[ "$B_APP" =~ $APP_RE ]] || fail "guard app B"
[[ "$A_UUID" =~ $UUID_RE ]] || fail "guard uuid A"
[[ "$SET" =~ ^[A-Za-z0-9._-]+/$A_UUID/sets/[A-Za-z0-9._-]+\.tar\.gpg$ ]] || fail "guard set"
CURL_LOCAL=()
if [ "$LOCALHOST_TEST" = 1 ]; then
  [[ "$B_URL" =~ ^http://${B_NAME}[.]localhost:([0-9]+)/?$ ]] || fail "guard url B localhost"
  CURL_LOCAL=(--noproxy '*' --resolve "$B_NAME.localhost:${BASH_REMATCH[1]}:127.0.0.1")
else
  [[ "$B_URL" =~ ^https://${B_NAME}[.][A-Za-z0-9.-]+(:[0-9]+)?/?$ ]] || fail "guard url B"
fi
[ -x "$RESTORE" ] && [ -f "$(dirname "$RESTORE")/backup-lib.sh" ] || fail "guard restore-site"
for f in "$STORAGE" "$KEY" ${PASSFILE:+"$PASSFILE"}; do
  [ -f "$f" ] && [ "$(stat -c %a "$f")" = 600 ] || fail "guard key files"
done

endpoint="$(awk '/^S3_ENDPOINT=/ {print substr($0, index($0, "=") + 1); exit}' "$STORAGE")"
endpoint="${endpoint%\"}"; endpoint="${endpoint#\"}"
endpoint="${endpoint%\'}"; endpoint="${endpoint#\'}"
if [ "$LOCALHOST_TEST" = 1 ]; then
  [[ "$endpoint" =~ ^http://127[.]0[.]0[.]1:[0-9]+/?$ ]] || fail "guard storage localhost"
else
  [[ "$endpoint" =~ ^https://[A-Za-z0-9.-]+(:[0-9]+)?/?$ ]] || fail "guard storage TLS"
fi

# find_container LETTER NAME APP: the one running opensocial container of Coolify app
# APP, and only if its Coolify labels name the drill site NAME. Sets C_<LETTER>,
# NET_<LETTER> (the app's own network, named after the app) and SEL_<LETTER> (a
# label that matches that container alone, for the conf).
find_container() {
  local l="$1" name="$2" app="$3" found labels cname
  mapfile -t found < <("$DOCKER" ps --filter "label=com.docker.compose.project=$app" \
    --filter label=com.docker.compose.service=opensocial --filter status=running --format '{{.Names}}' 2>/dev/null)
  [ "${#found[@]}" -eq 1 ] || fail "guard container ${l^^}"
  labels="$("$DOCKER" inspect --format '{{range $k, $v := .Config.Labels}}{{printf "%s=%s\n" $k $v}}{{end}}' "${found[0]}" 2>/dev/null)" \
    || fail "guard container ${l^^}"
  grep -qx 'coolify.managed=true' <<<"$labels" || fail "guard container ${l^^}"
  grep -qx 'coolify.type=application' <<<"$labels" || fail "guard container ${l^^}"
  grep -qx "coolify.resourceName=$name" <<<"$labels" || fail "guard container ${l^^}"
  # Newer Coolify labels the app's uuid; older ones carry a numeric id instead.
  if grep -q '^coolify.applicationUuid=' <<<"$labels"; then
    grep -qx "coolify.applicationUuid=$app" <<<"$labels" || fail "guard container ${l^^}"
  fi
  cname="$(sed -n 's/^coolify\.name=//p' <<<"$labels")"
  [[ "$cname" =~ ^[a-z0-9-]+$ ]] || fail "guard container ${l^^}"
  [ "$("$DOCKER" ps --filter "label=coolify.name=$cname" --filter status=running --format '{{.Names}}' 2>/dev/null)" = "${found[0]}" ] \
    || fail "guard container ${l^^}"
  "$DOCKER" network inspect "$app" >/dev/null 2>&1 || fail "guard network ${l^^}"
  "$DOCKER" inspect --format '{{range $k, $v := .NetworkSettings.Networks}}{{println $k}}{{end}}' "${found[0]}" 2>/dev/null \
    | grep -qx "$app" || fail "guard network ${l^^}"
  printf -v "C_$l" '%s' "${found[0]}"
  printf -v "NET_$l" '%s' "$app"
  printf -v "SEL_$l" '%s' "label:coolify.name=$cname"
}
C_b="" NET_b="" SEL_b=""
if [ "$LOCALHOST_TEST" = 1 ]; then
  [[ "${DOCKER_HOST:-unix:///var/run/docker.sock}" == unix:///* ]] || fail "guard docker transport"
else
  [[ "${DOCKER_HOST:-}" == ssh://* ]] || fail "guard docker transport"
fi
[ -n "${DRILL_EXPECT_DAEMON_ID:-}" ] &&
  [ "$("$DOCKER" info --format '{{.ID}}' 2>/dev/null)" = "$DRILL_EXPECT_DAEMON_ID" ] || fail "guard docker host"
find_container b "$B_NAME" "$B_APP"

# --- helpers that run after the guard ------------------------------------------------
in_app() {  # in_app CONTAINER ARGS...: as the web user, output discarded unless captured
  local c="$1"; shift
  "$DOCKER" exec -i --user www-data --workdir /var/www/html -e HOME=/tmp "$c" "$@"
}
drush_php() {  # drush_php CONTAINER < php code (no opening tag: drush evaluates it); prints only lines starting "DRILL "
  # shellcheck disable=SC2086
  in_app "$1" $DRUSH php:script - 2>/dev/null | sed -n 's/^DRILL //p'
}
site_uuid() {
  # shellcheck disable=SC2086
  in_app "$1" $DRUSH config:get system.site uuid --format=string 2>/dev/null | tr -d '[:space:]'
}
# site_hashes CONTAINER: "<db sha256> <files sha256>". The database hash covers the
# content and configuration tables (accounts, pages, groups, files, config, aliases);
# caches, sessions, logs and queues change on their own and are left out. The files
# hash covers the public files folder without the generated css, js, php and styles
# folders, and the private folder.
site_hashes() {
  local db files
  db="$(drush_php "$1" <<'PHP'
$db = \Drupal::database();
$keep = '/^(users|users_field_data|user__[a-z0-9_]+|node|node_field_data|node_revision|node_field_revision|node__[a-z0-9_]+|file_managed|file_usage|groups|groups_field_data|group__[a-z0-9_]+|group_relationship|group_relationship_field_data|group_relationship__[a-z0-9_]+|config|path_alias)$/';
$tables = $db->query('SHOW TABLES')->fetchCol();
sort($tables);
$lines = [];
foreach ($tables as $t) {
  if (!preg_match($keep, $t)) continue;
  $row = $db->query('CHECKSUM TABLE {' . $t . '}')->fetchAssoc();
  if (!isset($row['Checksum']) || !preg_match('/^[0-9]+$/', (string) $row['Checksum'])) {
    throw new \RuntimeException('Database checksum unavailable.');
  }
  $lines[] = $t . ' ' . $row['Checksum'];
}
if (!$lines) {
  throw new \RuntimeException('No database tables checked.');
}
echo 'DRILL ' . hash('sha256', implode("\n", $lines)) . "\n";
PHP
)" || return 1
  files="$("$DOCKER" exec "$1" bash -euo pipefail -c '

    cd /var/www/html/html/sites/default/files
    find . -type f ! -path "./css/*" ! -path "./js/*" ! -path "./php/*" ! -path "./styles/*" -print0 | sort -z | xargs -0r sha256sum
    cd /var/www/private
    find . -type f -print0 | sort -z | xargs -0r sha256sum' 2>/dev/null | sha256sum | cut -c1-64)" || return 1
  [[ "$db" =~ ^[0-9a-f]{64}$ ]] && [[ "$files" =~ ^[0-9a-f]{64}$ ]] || return 1
  printf '%s %s' "$db" "$files"
}

http_status() { curl -s -o /dev/null -w '%{http_code}' --max-time 20 "${CURL_LOCAL[@]}" "$B_URL" 2>/dev/null || echo 000; }

B_UUID="$(site_uuid "$C_b")"
[[ "$B_UUID" =~ $UUID_RE ]] || fail "uuid B"
[ "$B_UUID" != "$A_UUID" ] || fail "guard uuid A"
say "start refusal $(now) B $B_NAME container $C_b network $NET_b uuid B $B_UUID uuid A $A_UUID set $SET"

BEFORE="$(site_hashes "$C_b")" || fail "hashes B before"
say "hashes B before database ${BEFORE% *} files ${BEFORE#* }"
s="$(http_status)"; say "front page B before HTTP $s"
[ "$s" = 200 ] || fail "front page B before"

WORK="" RESTORE_PID=""
# Invoked by EXIT, including a signal converted to exit below.
# shellcheck disable=SC2317
cleanup_refusal() {
  local rc=$?
  trap - EXIT
  trap '' HUP INT TERM
  if [ -n "$RESTORE_PID" ]; then
    kill -TERM "$RESTORE_PID" 2>/dev/null || true
    wait "$RESTORE_PID" 2>/dev/null || true
  fi
  if [ -n "$WORK" ]; then rm -rf -- "$WORK" || rc=1; fi
  exit "$rc"
}
trap cleanup_refusal EXIT
trap 'exit 1' HUP INT TERM
WORK="$(mktemp -d)" || fail "temporary directory"
REG="$WORK/registry"; ERR="$WORK/error"
: > "$REG"; : > "$ERR"

offer() {  # offer CASE LIVE ACCEPTS: one registry line, one restore-site run
  local n="$1" rc why expected
  case "$n" in
    1) expected=set-is-another-site ;;
    2) expected=container-holds-another-site ;;
    *) fail "unknown refusal case" ;;
  esac
  printf '%s %s %s %s\n' "$B_NAME" "$SEL_b" "$2" "$3" > "$REG"
  DOCKER_BIN="$DOCKER" "$RESTORE" --target "$B_NAME" --registry "$REG" --storage "$STORAGE" --set "$SET" \
    --private-key "$KEY" ${PASSFILE:+--passphrase-file "$PASSFILE"} >/dev/null 2>"$ERR" &
  RESTORE_PID=$!
  if wait "$RESTORE_PID"; then
    rc=0
  else
    rc=$?
  fi
  RESTORE_PID=""
  # The refusal named by restore-site's own wording, as a fixed label.
  if grep -q 'accepts sets from' "$ERR"; then why=set-is-another-site
  elif grep -q 'holds site' "$ERR"; then why=container-holds-another-site
  elif grep -q 'refused' "$ERR"; then why=refused-other
  else why=not-refused; fi
  grep -q 'Nothing on the site was changed' "$ERR" || why="$why-no-unchanged-note"
  : > "$ERR"
  say "case $n exit $rc refusal $why $(now)"
  [ "$rc" = 1 ] && [ "$why" = "$expected" ] || CASE_FAIL="$CASE_FAIL $n"
}
CASE_FAIL=""
offer 1 "$B_UUID" "$B_UUID"
offer 2 "$A_UUID" "$A_UUID"
rm -f -- "$REG"

AFTER="$(site_hashes "$C_b")" || fail "hashes B after"
say "hashes B after database ${AFTER% *} files ${AFTER#* }"
s="$(http_status)"; say "front page B after HTTP $s"
[ -z "$CASE_FAIL" ] || fail "refusal case${CASE_FAIL}"
[ "$BEFORE" = "$AFTER" ] || fail "hashes B changed"
[ "$s" = 200 ] || fail "front page B after"
say "end refusal $(now) both refused, B unchanged"
exit 0
