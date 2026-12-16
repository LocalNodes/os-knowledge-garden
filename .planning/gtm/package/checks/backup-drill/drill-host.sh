#!/usr/bin/env bash
# shellcheck disable=SC2015,SC2016
# (SC2015: every "a && b || fail" here means fail unless both hold. SC2016: Go
# templates and sh -c bodies are single-quoted on purpose.)
#
# Backup drill helper for the app host (procedure I in PILOT-EVIDENCE-RUNS.md).
# The founder runs it as root on the app host, from a checkout of the hub at the
# commit the drill file records, only after the outside read of this file ends MERGE.
#
#   drill-host.sh setup   --a-name backupdrill-a-<yyyymmdd> --a-app <app uuid>
#                         --b-name backupdrill-b-<yyyymmdd> --b-app <app uuid>
#                         --passwords <file> --storage <file> [--dry-run]
#   drill-host.sh capture --a-name ... --a-app ... --b-name ... --b-app ... [--dry-run]
#   drill-host.sh morning --a-name ... --a-app ... --b-name ... --b-app ...
#                         --passwords <file> [--dry-run]
#
# setup    steps 1 to 3: per house, the mail capture (Mailpit, settings fragment,
#          site_email_checks on, a control message captured, the module off again
#          and a second control seen not sent), then the drill accounts, groups and
#          pages, then enrolment (conf, first run through systemd, timer on when that
#          run is ok).
# capture  the mail capture and control alone, after Coolify recreated a container.
# morning  steps 4 and 5: refuses unless each house's capture is in place, then the
#          timer's run checked, the changes after the copy on A, then the host
#          teardown (timers off, confs deleted, Mailpits removed, passwords file
#          deleted).
#
# The module is on only for the control. Its code is copied into the container, so
# a recreated container loses it, and a database that still lists it as enabled
# stops the site from starting. With it off, the platform's filter drops mail to
# reserved test domains such as example.invalid, and the fragment's transport keeps
# any other mail on that house's Mailpit.
#
# --passwords: mode 600, owned by root, three lines "<account> <password>" for
#   drill_member, drill_other and drill_leaver. Passwords reach the site over stdin,
#   never in a command line, and are never printed.
# --storage: mode 600, owned by root, the S3_ENDPOINT, S3_BUCKET, S3_REGION and
#   S3_PREFIX lines for the conf; no key is in it (the conf names
#   /etc/localnodes-backup/aws-credentials, as the host steps say).
# --dry-run: the conf, systemd and teardown parts print the commands they would
#   run, prefixed "DRY", and run nothing. Everything else runs.
#
# Before any change it refuses: a name that is not backupdrill-a-<yyyymmdd> or
# backupdrill-b-<yyyymmdd>; an app whose running opensocial container does not
# carry Coolify labels naming that site; a conf it did not write. It prints fixed
# labels only, with UTC times, names, UUIDs, hashes, set keys, HTTP statuses and
# exit codes. On any failure it prints "FAIL <label>" and stops. It never prints a
# command's own output, mail content, an address, a password or a key.
#
# Exit status: 0 done, 1 FAIL, 2 usage.
#
# Required environment: DRILL_EXPECT_HOST (this host's independently recorded
# hostname -f) and DRILL_EXPECT_DAEMON_ID (the recorded Docker daemon ID).
# These expectations must come from the operator's inventory, not this run.
# Conf and password directories must be root-owned mode 700, with trusted
# ancestors. Password files must remain at their setup path through morning.
# --localhost-test allows only loopback HTTP storage with a local Docker socket;
# it is for disposable stand-ins. It never weakens TLS or SSH verification.

set +xv
set -euo pipefail
umask 077

HERE="$(dirname "$(readlink -f "${BASH_SOURCE[0]}")")"
KIT="$HERE/.."
REPO="$(readlink -f "$HERE/../../../../..")"
DOCKER="${DRILL_DOCKER_BIN:-docker}"
CONF_DIR="${DRILL_CONF_DIR:-/etc/localnodes-backup}"
STATE_DIR="${DRILL_STATE_DIR:-/var/lib/localnodes-backup}"
MAILPIT_IMAGE=axllent/mailpit:v1.27.4
DRUSH='/var/www/html/vendor/bin/drush --root=/var/www/html/html'
SETTINGS=/var/www/html/html/sites/default/settings.php
MODULE_DIR=/var/www/html/html/modules/custom/site_email_checks
NAME_RE='^backupdrill-[ab]-[0-9]{8}$'
APP_RE='^[a-z0-9]{8,40}$'
UUID_RE='^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$'
CONF_MARK='# Written by drill-host.sh for the backup drill.'
CONF_TMP=""
CAPTURE_ACTIVE=""
ENABLED_TIMERS=()
STARTED_SERVICES=()
CREATED_CONFS=()
CREATED_MAILPITS=()
# Invoked by EXIT, including a signal converted to exit below.
# shellcheck disable=SC2317
cleanup_drill() {
  local rc=$? name mp net
  trap - EXIT
  trap '' HUP INT TERM
  if [ -n "$CAPTURE_ACTIVE" ]; then
    # shellcheck disable=SC2086
    in_app "$CAPTURE_ACTIVE" $DRUSH pm:uninstall site_email_checks -y >/dev/null 2>&1 &&
      in_app "$CAPTURE_ACTIVE" $DRUSH cache:rebuild >/dev/null 2>&1 || { say "FAIL cleanup module"; rc=1; }
  fi
  if [ "$rc" -ne 0 ]; then
    for name in "${ENABLED_TIMERS[@]}"; do
      dry systemctl disable --now "localnodes-backup@$name.timer" || { say "FAIL cleanup timer"; rc=1; }
    done
    for name in "${STARTED_SERVICES[@]}"; do
      dry systemctl stop "localnodes-backup@$name.service" || { say "FAIL cleanup service"; rc=1; }
    done
    for name in "${CREATED_CONFS[@]}"; do
      [ -n "$name" ] && rm -f -- "$CONF_DIR/$name.conf" || { say "FAIL cleanup conf"; rc=1; }
    done
    for name in "${CREATED_MAILPITS[@]}"; do
      mp="${name% *}"; net="${name#* }"
      mailpit_compose "$mp" "$net" | "$DOCKER" compose -p "$mp" -f - down >/dev/null 2>&1 || { say "FAIL cleanup Mailpit"; rc=1; }
    done
  fi
  if [ -n "$CONF_TMP" ]; then
    rm -f -- "$CONF_TMP" || { say "FAIL cleanup conf temporary"; rc=1; }
  fi
  exit "$rc"
}
trap cleanup_drill EXIT
trap 'exit 1' HUP INT TERM

now() { date -u +%Y-%m-%dT%H:%M:%SZ; }
say() { printf '%s\n' "$*"; }
fail() { printf 'FAIL %s\n' "$1"; exit 1; }
usage() { printf 'usage: %s\n' "$1" >&2; exit 2; }

private_dir() {
  local dir="$1" mode
  [ -n "$dir" ] && [ -d "$dir" ] && [ ! -L "$dir" ] &&
    [ "$(readlink -f -- "$dir")" = "$dir" ] &&
    [ "$(stat -c '%u:%a' -- "$dir")" = 0:700 ] || return 1
  # A private leaf can still be renamed through an unsafe ancestor.
  while :; do
    [ "$(stat -c %u -- "$dir")" = 0 ] || return 1
    mode="$(stat -c %a -- "$dir")" || return 1
    (( (8#$mode & 0022) == 0 || (8#$mode & 01000) != 0 )) || return 1
    [ "$dir" != / ] || break
    dir="$(dirname -- "$dir")"
  done
}

CMD="${1:-}"; shift || true
case "$CMD" in setup|capture|morning) ;; *) usage "drill-host.sh setup|capture|morning --a-name … --a-app … --b-name … --b-app … [--passwords F] [--storage F] [--dry-run]" ;; esac
A_NAME="" A_APP="" B_NAME="" B_APP="" PASSWORDS="" STORAGE="" DRY=0 LOCALHOST_TEST=0
while [ $# -gt 0 ]; do
  case "$1" in
    --dry-run|--localhost-test) ;;
    --*) [ $# -ge 2 ] && [ -n "$2" ] && [[ "$2" != --* ]] || usage "option needs a value" ;;
  esac
  case "$1" in
    --a-name) A_NAME="${2:-}"; shift 2 ;;
    --a-app) A_APP="${2:-}"; shift 2 ;;
    --b-name) B_NAME="${2:-}"; shift 2 ;;
    --b-app) B_APP="${2:-}"; shift 2 ;;
    --passwords) PASSWORDS="${2:-}"; shift 2 ;;
    --storage) STORAGE="${2:-}"; shift 2 ;;
    --dry-run) DRY=1; shift ;;
    --localhost-test) LOCALHOST_TEST=1; shift ;;
    *) usage "unknown argument" ;;
  esac
done

# --- the guard: names first, then each container, before anything changes ----------
[[ "$A_NAME" =~ $NAME_RE ]] && [ "${A_NAME:12:1}" = a ] || fail "guard name A"
[[ "$B_NAME" =~ $NAME_RE ]] && [ "${B_NAME:12:1}" = b ] || fail "guard name B"
[[ "$A_APP" =~ $APP_RE ]] || fail "guard app A"
[[ "$B_APP" =~ $APP_RE ]] || fail "guard app B"
[ "$A_APP" != "$B_APP" ] || fail "guard app B"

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
C_a="" C_b="" NET_a="" NET_b="" SEL_a="" SEL_b=""
if [ "$LOCALHOST_TEST" = 1 ]; then
  [[ "${DOCKER_HOST:-unix:///var/run/docker.sock}" == unix:///* ]] || fail "guard docker transport"
fi
[ "$(id -u)" = 0 ] || fail "guard user"
[ -n "${DRILL_EXPECT_HOST:-}" ] && [ "$(hostname -f)" = "$DRILL_EXPECT_HOST" ] || fail "guard host"
[ -n "${DRILL_EXPECT_DAEMON_ID:-}" ] &&
  [ "$("$DOCKER" info --format '{{.ID}}' 2>/dev/null)" = "$DRILL_EXPECT_DAEMON_ID" ] || fail "guard docker host"
find_container a "$A_NAME" "$A_APP"
find_container b "$B_NAME" "$B_APP"
[ "$C_a" != "$C_b" ] || fail "guard container B"

# A conf this script would change must be absent or one it wrote for that same site.
conf_ours() {  # conf_ours NAME SEL
  local f="$CONF_DIR/$1.conf"
  [ ! -L "$f" ] || return 1
  [ -e "$f" ] || return 0
  [ -f "$f" ] && [ "$(stat -c '%u:%a' -- "$f")" = 0:600 ] || return 1
  [ "$(head -1 "$f" 2>/dev/null)" = "$CONF_MARK" ] && grep -qx "CONTAINER=$2" "$f" 2>/dev/null
}
if [ "$CMD" != capture ]; then
  private_dir "$CONF_DIR" || fail "conf directory"
  conf_ours "$A_NAME" "$SEL_a" || fail "guard conf A"
  conf_ours "$B_NAME" "$SEL_b" || fail "guard conf B"
fi

# --- helpers that run after the guard ------------------------------------------------
in_app() {  # in_app CONTAINER ARGS...: as the web user, output discarded unless captured
  local c="$1"; shift
  "$DOCKER" exec -i --user www-data --workdir /var/www/html -e HOME=/tmp "$c" "$@"
}
drush_php() {  # drush_php CONTAINER < php code (no opening tag: drush evaluates it); prints only lines starting "DRILL "
  # shellcheck disable=SC2086
  in_app "$1" $DRUSH php:script - 2>/dev/null | sed -n 's/^DRILL //p'
}
dry() {  # dry CMD...: run it, or print it with --dry-run
  if [ "$DRY" = 1 ]; then say "DRY $*"; return 0; fi
  "$@" >/dev/null 2>&1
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

# --- mail capture and control (step 1) -----------------------------------------------
mailpit_name() { printf 'backupdrill-mailpit-%s' "${1#backupdrill-}"; }
mailpit_compose() {  # the Mailpit service for one house, on that house's own network
  cat <<YAML
services:
  mailpit:
    image: $MAILPIT_IMAGE
    container_name: $1
    environment:
      MP_MAX_MESSAGES: "500"
    networks:
      appnet:
        aliases: [mailpit]
networks:
  appnet:
    external: true
    name: $2
YAML
}
mail_count() {  # mail_count CONTAINER QUERY: messages in that house's Mailpit matching QUERY
  "$DOCKER" exec "$1" curl -fsS --max-time 10 -G --data-urlencode "query=$2" \
    http://mailpit:8025/api/v1/search 2>/dev/null | jq -r '.messages_count // empty' 2>/dev/null
}

# The module stays on only for the control: a container Coolify recreates loses
# the copied module code, and a site whose database still lists it as enabled
# does not start. With the module off, the platform's own filter drops mail to
# reserved test domains such as example.invalid, and the fragment keeps any
# other mail on this house's Mailpit.
send_control() {  # send_control CONTAINER: "sent" or "not-sent"
  drush_php "$1" <<'PHP'
$r = \Drupal::service('plugin.manager.mail')->mail('system', 'action_send_email', 'drill-control@example.invalid', 'en',
  ['context' => ['subject' => 'control', 'message' => 'Backup drill control message.']]);
echo 'DRILL ' . (!empty($r['result']) ? 'sent' : 'not-sent') . "\n";
PHP
}
capture() {  # capture LETTER NAME: Mailpit, settings fragment, module on, control, module off
  local l="$1" name="$2" c net mp n before
  c="C_$l"; c="${!c}"; net="NET_$l"; net="${!net}"; mp="$(mailpit_name "$name")"
  L="${l^^}"
  if [ -z "$("$DOCKER" ps --filter "name=^${mp}$" --filter status=running --format '{{.Names}}' 2>/dev/null)" ]; then
    CREATED_MAILPITS+=("$mp $net")
    mailpit_compose "$mp" "$net" | "$DOCKER" compose -p "$mp" -f - up -d >/dev/null 2>&1 || fail "mailpit $L"
  fi
  # The fragment goes at the end of this container's settings.php, once.
  if ! "$DOCKER" exec "$c" grep -qF "\$settings['site_email_checks'] = TRUE;" "$SETTINGS" 2>/dev/null; then
    "$DOCKER" exec "$c" sh -c 'tail -c 200 "$1" | grep -qF "?>"' _ "$SETTINGS" 2>/dev/null && fail "settings $L"
    "$DOCKER" exec -i -u 0 "$c" sh -c '
      set -eu
      settings="$1"
      m="$(stat -c %a "$settings")"
      restore_mode() { chmod "$m" "$settings"; }
      trap restore_mode EXIT
      trap "exit 1" HUP INT TERM
      chmod u+w "$settings"
      { printf "\n"; cat; } >> "$settings"
    ' _ "$SETTINGS" \
      < "$KIT/site-email-settings.inc" >/dev/null 2>&1 || fail "settings $L"
  fi
  if ! "$DOCKER" exec "$c" test -f "$MODULE_DIR/site_email_checks.module" 2>/dev/null; then
    "$DOCKER" cp "$KIT/site_email_checks" "$c:$MODULE_DIR" >/dev/null 2>&1 || fail "module $L"
  fi
  # shellcheck disable=SC2086
  CAPTURE_ACTIVE="$c"
  # shellcheck disable=SC2086
  in_app "$c" $DRUSH pm:install site_email_checks -y >/dev/null 2>&1 || fail "module $L"
  # shellcheck disable=SC2086
  in_app "$c" $DRUSH cache:rebuild >/dev/null 2>&1 || fail "module $L"
  say "mail capture $L container $c network $net mailpit $mp $(now)"
  before="$(mail_count "$c" 'to:drill-control@example.invalid subject:control')"
  [[ "$before" =~ ^[0-9]+$ ]] || fail "control $L"
  [ "$(send_control "$c")" = sent ] || fail "control $L"
  n=""
  for _ in $(seq 1 15); do
    n="$(mail_count "$c" 'to:drill-control@example.invalid subject:control' || true)"
    [[ "$n" =~ ^[0-9]+$ ]] && [ "$n" -gt "$before" ] && break
    sleep 2
  done
  [[ "$n" =~ ^[0-9]+$ ]] && [ "$n" -gt "$before" ] || fail "control $L"
  say "control $L captured $(now)"
  # shellcheck disable=SC2086
  in_app "$c" $DRUSH pm:uninstall site_email_checks -y >/dev/null 2>&1 || fail "module off $L"
  # shellcheck disable=SC2086
  in_app "$c" $DRUSH cache:rebuild >/dev/null 2>&1 || fail "module off $L"
  module_off "$c" || fail "module off $L"
  CAPTURE_ACTIVE=""
  [ "$(send_control "$c")" = not-sent ] || fail "module off $L"
  sleep 4
  [ "$(mail_count "$c" 'to:drill-control@example.invalid subject:control')" = "$n" ] || fail "module off $L"
  say "control $L with module off not sent $(now)"
}
module_off() {  # module_off CONTAINER: the module is not enabled
  local list
  # shellcheck disable=SC2086
  list="$(in_app "$1" $DRUSH pm:list --status=enabled --field=name 2>/dev/null)" || return 1
  [ -n "$list" ] && ! grep -qx site_email_checks <<<"$list"
}
capture_ok() {  # capture_ok LETTER NAME: fragment present, module off, Mailpit running
  local c="C_$1" mp
  c="${!c}"; mp="$(mailpit_name "$2")"
  "$DOCKER" exec "$c" grep -qF "\$settings['site_email_checks'] = TRUE;" "$SETTINGS" 2>/dev/null \
    && module_off "$c" \
    && [ -n "$("$DOCKER" ps --filter "name=^${mp}$" --filter status=running --format '{{.Names}}' 2>/dev/null)" ]
}

# --- the houses (step 2) -------------------------------------------------------------
password_identity() {
  local ident digest
  [ -n "$PASSWORDS" ] && [ -f "$PASSWORDS" ] && [ ! -L "$PASSWORDS" ] || return 1
  private_dir "$(dirname -- "$PASSWORDS")" || return 1
  ident="$(stat -c '%d:%i' -- "$PASSWORDS")" || return 1
  digest="$(sha256sum < "$PASSWORDS")" || return 1
  printf '# Drill password file: %s %s\n' "$ident" "${digest%% *}"
}

read_passwords() {  # sets PW_JSON (base64 of a JSON object), never printed
  local f="$PASSWORDS" mode owner json
  [ -f "$f" ] && [ ! -L "$f" ] || fail "passwords file"
  private_dir "$(dirname -- "$f")" || fail "passwords directory"
  mode="$(stat -c %a "$f")"; owner="$(stat -c %u "$f")"
  [ "$mode" = 600 ] && [ "$owner" = "$(id -u)" ] || fail "passwords file"
  json="$(awk '
    NF != 2 || $1 !~ /^drill_(member|other|leaver)$/ || seen[$1]++ {bad=1; next}
    {printf "%s\t%s\n", $1, $2}
    END {if (bad || NR != 3) exit 1}' "$f" \
    | jq -Rn '[inputs | split("\t") | {(.[0]): .[1]}] | add // {}')" || fail "passwords file"
  [ "$(jq -r 'keys | join(",")' <<<"$json")" = "drill_leaver,drill_member,drill_other" ] || fail "passwords file"
  jq -e 'all(.[]; length >= 12)' <<<"$json" >/dev/null || fail "passwords file"
  PW_JSON="$(printf '%s' "$json" | base64 -w0)"
}

houses() {
  local out sha_fix sha_read hb
  sha_fix="$(sha256sum "$HERE/fixture-before-copy.txt" | cut -c1-64)"
  out="$({
printf "\$pw = json_decode(base64_decode('%s'), TRUE);\n" "$PW_JSON"
printf "\$fixture = base64_decode('%s');\n" "$(base64 -w0 "$HERE/fixture-before-copy.txt")"
cat <<'PHP'
$et = \Drupal::entityTypeManager();
$users = $et->getStorage('user');
if ($users->loadByProperties(['name' => 'drill_member'])) { echo "DRILL exists\n"; return; }
$acc = [];
foreach (['drill_member', 'drill_other', 'drill_leaver'] as $n) {
  $u = $users->create(['name' => $n, 'mail' => $n . '@example.invalid', 'pass' => $pw[$n], 'status' => 1]);
  $u->save();
  $acc[$n] = $u;
}
$group = function ($label, $owner) use ($et) {
  $g = $et->getStorage('group')->create([
    'type' => 'flexible_group', 'uid' => $owner->id(), 'label' => $label,
    'field_group_description' => ['value' => 'Fictional backup drill group.', 'format' => 'basic_html'],
    'field_flexible_group_visibility' => 'members', 'field_group_allowed_visibility' => ['group'],
    'field_group_allowed_join_method' => 'added',
  ]);
  $g->save();
  if (!$g->getMember($owner)) $g->addMember($owner);
  return $g;
};
$switcher = \Drupal::service('account_switcher');
$switcher->switchTo($acc['drill_member']);
try {
  $g1 = $group('Drill group one', $acc['drill_member']);
  if (!$g1->getMember($acc['drill_leaver'])) $g1->addMember($acc['drill_leaver']);
  $page = $et->getStorage('node')->create([
    'type' => 'topic', 'title' => 'Juniper minutes before copy', 'status' => 1, 'uid' => $acc['drill_member']->id(),
    'field_content_visibility' => 'group',
    'body' => ['value' => '<p>Juniper minutes: fictional drill text.</p>', 'format' => 'basic_html'],
  ]);
  $page->save();
  $g1->addRelationship($page, 'group_node:topic');
  $dir = 'private://drill';
  \Drupal::service('file_system')->prepareDirectory($dir, \Drupal\Core\File\FileSystemInterface::CREATE_DIRECTORY);
  $file = \Drupal::service('file.repository')->writeData($fixture, $dir . '/minutes.txt', \Drupal\Core\File\FileExists::Error);
  $file->setOwnerId($acc['drill_member']->id());
  $file->setPermanent();
  $file->save();
  $page->set('field_files', [['target_id' => $file->id(), 'display' => 1]])->save();
  $public = $et->getStorage('node')->create([
    'type' => 'topic', 'title' => 'Juniper tool library rota', 'status' => 1, 'uid' => $acc['drill_member']->id(),
    'field_content_visibility' => 'public',
    'body' => ['value' => '<p>Juniper tool library rota: fictional drill text.</p>', 'format' => 'basic_html'],
  ]);
  $public->save();
}
finally {
  $switcher->switchBack();
}
$switcher->switchTo($acc['drill_other']);
try {
  $group('Drill group two', $acc['drill_other']);
}
finally {
  $switcher->switchBack();
}
$check = $et->getStorage('file')->load($file->id());
echo 'DRILL ok ' . hash_file('sha256', \Drupal::service('file_system')->realpath($check->getFileUri())) . "\n";
PHP
} | drush_php "$C_a")"
  [ "$out" != exists ] || fail "houses A exist"
  [[ "$out" =~ ^ok\ ([0-9a-f]{64})$ ]] || fail "houses A"
  sha_read="${BASH_REMATCH[1]}"
  [ "$sha_read" = "$sha_fix" ] || fail "attachment A"
  say "houses A accounts groups pages $(now)"
  say "attachment A sha256 $sha_read"
  out="$(drush_php "$C_b" <<'PHP'
$nodes = \Drupal::entityTypeManager()->getStorage('node');
if ($nodes->loadByProperties(['title' => 'Cedar Row sentinel notice'])) { echo "DRILL exists\n"; return; }
$n = $nodes->create(['type' => 'topic', 'title' => 'Cedar Row sentinel notice', 'status' => 1, 'uid' => 1,
  'field_content_visibility' => 'public', 'body' => ['value' => '<p>Cedar Row sentinel: fictional drill text.</p>', 'format' => 'basic_html']]);
$n->save();
echo "DRILL ok\n";
PHP
)"
  [ "$out" != exists ] || fail "houses B exist"
  [ "$out" = ok ] || fail "houses B"
  say "houses B sentinel page $(now)"
  UUID_a="$(site_uuid "$C_a")"; [[ "$UUID_a" =~ $UUID_RE ]] || fail "uuid A"
  UUID_b="$(site_uuid "$C_b")"; [[ "$UUID_b" =~ $UUID_RE ]] || fail "uuid B"
  say "uuid A $UUID_a"
  say "uuid B $UUID_b"
  hb="$(site_hashes "$C_b")" || fail "hashes B"
  say "hashes B database ${hb% *} files ${hb#* }"
}

# --- enrolment (step 3) ---------------------------------------------------------------
read_storage() {
  local f="$STORAGE" mode owner
  [ -f "$f" ] || fail "storage file"
  mode="$(stat -c %a "$f")"; owner="$(stat -c %u "$f")"
  [ "$mode" = 600 ] && [ "$owner" = "$(id -u)" ] || fail "storage file"
  S_ENDPOINT="$(sed -n 's/^S3_ENDPOINT=//p' "$f" | head -1)"
  S_BUCKET="$(sed -n 's/^S3_BUCKET=//p' "$f" | head -1)"
  S_REGION="$(sed -n 's/^S3_REGION=//p' "$f" | head -1)"
  S_PREFIX="$(sed -n 's/^S3_PREFIX=//p' "$f" | head -1)"
  if [ "$LOCALHOST_TEST" = 1 ]; then
    [[ "$S_ENDPOINT" =~ ^http://127[.]0[.]0[.]1:[0-9]+/?$ ]] || fail "guard storage localhost"
  else
    [[ "$S_ENDPOINT" =~ ^https://[A-Za-z0-9.-]+(:[0-9]+)?/?$ ]] || fail "guard storage TLS"
  fi
  [[ "$S_BUCKET" =~ ^[a-z0-9][a-z0-9.-]{1,61}[a-z0-9]$ ]] || fail "storage file"
  [[ "${S_REGION:-auto}" =~ ^[a-z0-9-]+$ ]] || fail "storage file"
  [[ "${S_PREFIX:-localnodes-backup}" =~ ^[A-Za-z0-9._-]+$ ]] || fail "storage file"
}
installed() {  # the host install (host steps section 1) and the keys (section 2.1, 2.2)
  [ "$DRY" = 1 ] && return 0
  [ "$(id -u)" = 0 ] || fail "install root"
  [ -x /usr/local/sbin/localnodes-backup ] || fail "install script"
  systemctl cat localnodes-backup@.timer >/dev/null 2>&1 || fail "install timer"
  local f
  for f in "$CONF_DIR/operator.pub.asc" "$CONF_DIR/aws-credentials"; do
    [ -f "$f" ] && [[ "$(stat -c %a "$f")" =~ ^[46]00$ ]] && [ "$(stat -c %u "$f")" = 0 ] || fail "install keys"
  done
}
write_conf() {  # write_conf NAME SEL UUID: from scripts/backup/backup.conf.example
  local name="$1" f="$CONF_DIR/$1.conf" example="$REPO/scripts/backup/backup.conf.example" body
  [ -f "$example" ] || fail "conf example"
  local password_id
  password_id="$(password_identity)" || fail "passwords file"
  body="$(printf '%s\n' "$CONF_MARK" "$password_id"; awk -v c="$2" -v u="$3" -v e="$S_ENDPOINT" -v b="$S_BUCKET" \
      -v r="${S_REGION:-auto}" -v p="${S_PREFIX:-localnodes-backup}" -v k="$CONF_DIR/operator.pub.asc" -v cr="$CONF_DIR/aws-credentials" '
    /^CONTAINER=/ {print "CONTAINER=" c; next}
    /^SITE_UUID=/ {print "SITE_UUID=" u; next}
    /^RECIPIENT_KEY=/ {print "RECIPIENT_KEY=" k; next}
    /^S3_ENDPOINT=/ {print "S3_ENDPOINT=" e; next}
    /^S3_BUCKET=/ {print "S3_BUCKET=" b; next}
    /^S3_REGION=/ {print "S3_REGION=" r; next}
    /^S3_CREDENTIALS=/ {print "S3_CREDENTIALS=" cr; next}
    /^S3_PREFIX=/ {print "S3_PREFIX=" p; next}
    /^KEEP_DAYS=/ {print "KEEP_DAYS=14"; next}
    {print}' "$example")"
  if [ "$DRY" = 1 ]; then say "DRY write $f mode 600 (CONTAINER=$2 SITE_UUID=$3 KEEP_DAYS=14)"; return 0; fi
  private_dir "$CONF_DIR" || fail "conf directory"
  CONF_TMP="$(mktemp "$CONF_DIR/.drill-conf.XXXXXXXX")" || fail "conf temporary file"
  printf '%s\n' "$body" > "$CONF_TMP" || fail "conf write"
  ln -T -- "$CONF_TMP" "$f" 2>/dev/null || fail "conf destination exists"
  CREATED_CONFS+=("$name")
  rm -f -- "$CONF_TMP" || fail "conf temporary cleanup"
  CONF_TMP=""
}
enrol() {  # enrol LETTER NAME SEL UUID
  local L="${1^^}" name="$2" line status set previous
  write_conf "$name" "$3" "$4"
  previous="$(tail -n1 "$STATE_DIR/$4.status" 2>/dev/null || true)"
  STARTED_SERVICES+=("$name")
  dry systemctl start "localnodes-backup@$name.service" || fail "enrol $L start"
  if [ "$DRY" = 1 ]; then
    say "DRY read the last line of $STATE_DIR/$4.status"
    dry systemctl enable --now "localnodes-backup@$name.timer"
    return 0
  fi
  line="$(tail -n1 "$STATE_DIR/$4.status" 2>/dev/null)" || fail "enrol $L no record"
  [ "$line" != "$previous" ] || fail "enrol $L no new record"
  status="$(jq -r '.status // empty' <<<"$line" 2>/dev/null)"
  if [ "$status" != ok ]; then
    fail "enrol $L $(jq -r '.step // "no-record"' <<<"$line" 2>/dev/null | tr -cd 'a-z0-9-' | head -c 40)"
  fi
  set="$(jq -r '.set_key // empty' <<<"$line")"
  [[ "$set" =~ ^[A-Za-z0-9._/-]+\.tar\.gpg$ ]] || fail "enrol $L set"
  say "enrol $L ok $(now) set $set"
  ENABLED_TIMERS+=("$name")
  systemctl enable --now "localnodes-backup@$name.timer" >/dev/null 2>&1 || fail "timer $L"
  say "timer $L enabled $(now)"
}

# --- the timer's run (step 4) -----------------------------------------------------------
timer_check() {  # timer_check LETTER NAME UUID: prints the fields [O] compares
  local L="${1^^}" name="$2" line status started set sha trig today
  if [ "$DRY" = 1 ]; then
    say "DRY read the last line of $STATE_DIR/$3.status and the last trigger of localnodes-backup@$name.timer"
    return 0
  fi
  line="$(tail -n1 "$STATE_DIR/$3.status" 2>/dev/null)"
  status="$(jq -r '.status // empty' <<<"$line" 2>/dev/null | tr -cd '[:lower:]')"
  started="$(jq -r '.started // empty' <<<"$line" 2>/dev/null)"
  set="$(jq -r '.set_key // empty' <<<"$line" 2>/dev/null)"
  sha="$(jq -r '.set_sha256 // empty' <<<"$line" 2>/dev/null)"
  trig="$(systemctl show "localnodes-backup@$name.timer" -p LastTriggerUSec --value 2>/dev/null)"
  trig="$(date -u -d "$trig" +%Y-%m-%dT%H:%M:%SZ 2>/dev/null || echo none)"
  [[ "$started" =~ ^[0-9]{4}-[0-9]{2}-[0-9]{2}T[0-9]{2}:[0-9]{2}:[0-9]{2}Z$ ]] || started=none
  [[ "$set" =~ ^[A-Za-z0-9._/-]+\.tar\.gpg$ ]] || set=none
  [[ "$sha" =~ ^[0-9a-f]{64}$ ]] || sha=none
  say "timer run $L status ${status:-none} started $started set $set set_sha256 $sha last trigger $trig"
  [ "$L" = A ] || return 0
  today="$(date -u +%Y-%m-%d)"
  [ "$status" = ok ] || fail "timer A"
  [[ "$started" > "${today}T09:29:59Z" && "$started" < "${today}T09:51:00Z" ]] || fail "timer A"
  [[ "$trig" > "${today}T09:29:59Z" && "$trig" < "${today}T09:51:00Z" ]] || fail "timer A"
}

# --- the changes after the copy (step 5) -----------------------------------------------
changes() {
  local out
  out="$({
printf "\$fixture = base64_decode('%s');\n" "$(base64 -w0 "$HERE/fixture-after-copy.txt")"
cat <<'PHP'
$et = \Drupal::entityTypeManager();
$nodes = $et->getStorage('node');
$one = function ($storage, $props) { $r = $storage->loadByProperties($props); return count($r) === 1 ? reset($r) : NULL; };
$page = $one($nodes, ['title' => 'Juniper minutes before copy']);
$rota = $one($nodes, ['title' => 'Juniper tool library rota']);
$g1 = $one($et->getStorage('group'), ['label' => 'Drill group one']);
$member = $one($et->getStorage('user'), ['name' => 'drill_member']);
$leaver = $one($et->getStorage('user'), ['name' => 'drill_leaver']);
if (!$page || !$rota || !$g1 || !$member || !$leaver || $nodes->loadByProperties(['title' => 'Juniper budget added after copy'])) { echo "DRILL missing\n"; return; }
$page->setTitle('Juniper minutes after copy')->save();
echo 'DRILL retitled ' . gmdate('Y-m-d\TH:i:s\Z') . "\n";
$switcher = \Drupal::service('account_switcher');
$switcher->switchTo($member);
try {
  $new = $nodes->create(['type' => 'topic', 'title' => 'Juniper budget added after copy', 'status' => 1, 'uid' => $member->id(),
    'field_content_visibility' => 'group', 'body' => ['value' => '<p>Juniper budget: fictional drill text.</p>', 'format' => 'basic_html']]);
  $new->save();
  $g1->addRelationship($new, 'group_node:topic');
  $file = \Drupal::service('file.repository')->writeData($fixture, 'private://drill/after-copy.txt', \Drupal\Core\File\FileExists::Error);
  $file->setOwnerId($member->id());
  $file->setPermanent();
  $file->save();
  $new->set('field_files', [['target_id' => $file->id(), 'display' => 1]])->save();
}
finally {
  $switcher->switchBack();
}
echo 'DRILL added ' . gmdate('Y-m-d\TH:i:s\Z') . "\n";
$rota->delete();
echo 'DRILL deleted ' . gmdate('Y-m-d\TH:i:s\Z') . "\n";
$g1->removeMember($leaver);
echo 'DRILL removed ' . (\Drupal::entityTypeManager()->getStorage('group')->load($g1->id())->getMember($leaver) ? 'still-member' : gmdate('Y-m-d\TH:i:s\Z')) . "\n";
PHP
} | drush_php "$C_a")"
  local want got
  for want in retitled added deleted removed; do
    got="$(sed -n "s/^$want \\([0-9T:Z-]\\{20\\}\\)\$/\\1/p" <<<"$out")"
    [ -n "$got" ] || fail "changes A $want"
    say "changes A $want $got"
  done
}

# --- the host teardown (step 5, host steps section 4) ------------------------------------
teardown() {  # teardown LETTER NAME
  local L="${1^^}" name="$2" mp
  dry systemctl disable --now "localnodes-backup@$name.timer" || fail "teardown $L timer"
  dry systemctl stop "localnodes-backup@$name.service" || fail "teardown $L service"
  [ "$DRY" = 1 ] || say "teardown $L timer off $(now)"
  dry rm -f -- "$CONF_DIR/$name.conf" || fail "teardown $L conf"
  [ "$DRY" = 1 ] || { [ ! -e "$CONF_DIR/$name.conf" ] || fail "teardown $L conf"; say "teardown $L conf deleted $(now)"; }
}
teardown_mailpit() {  # teardown_mailpit LETTER NAME NET
  local L="${1^^}" mp
  mp="$(mailpit_name "$2")"
  if [ "$DRY" = 1 ]; then say "DRY docker compose -p $mp down (Mailpit $mp on network $3)"; return 0; fi
  mailpit_compose "$mp" "$3" | "$DOCKER" compose -p "$mp" -f - down >/dev/null 2>&1 || fail "teardown Mailpit $L"
  [ -z "$("$DOCKER" ps -a --filter "name=^${mp}$" --format '{{.Names}}' 2>/dev/null)" ] || fail "teardown Mailpit $L"
  say "teardown Mailpit $L removed $(now)"
}

# --- the subcommands ------------------------------------------------------------------------
UUID_a="" UUID_b="" PW_JSON="" S_ENDPOINT="" S_BUCKET="" S_REGION="" S_PREFIX="" L=""
case "$CMD" in
  setup)
    [ -n "$PASSWORDS" ] && [ -n "$STORAGE" ] || usage "setup needs --passwords and --storage"
    read_passwords
    read_storage
    installed
    for x in "$CONF_DIR/$A_NAME.conf" "$CONF_DIR/$B_NAME.conf"; do [ ! -e "$x" ] && [ ! -L "$x" ] || fail "guard conf exists"; done
    say "start setup $(now) A $A_NAME B $B_NAME"
    capture a "$A_NAME"
    capture b "$B_NAME"
    houses
    enrol a "$A_NAME" "$SEL_a" "$UUID_a"
    enrol b "$B_NAME" "$SEL_b" "$UUID_b"
    say "end setup $(now)"
    ;;
  capture)
    say "start capture $(now) A $A_NAME B $B_NAME"
    capture a "$A_NAME"
    capture b "$B_NAME"
    say "end capture $(now)"
    ;;
  morning)
    [ -n "$PASSWORDS" ] || usage "morning needs --passwords"
    read_passwords
    PW_ID="$(password_identity)" || fail "passwords file"
    if [ "$DRY" = 0 ]; then
      for name in "$A_NAME" "$B_NAME"; do
        grep -qxF -- "$PW_ID" "$CONF_DIR/$name.conf" || fail "passwords file differs from setup"
      done
    fi
    [ "$DRY" = 1 ] || [ "$(id -u)" = 0 ] || fail "install root"
    UUID_a="$(site_uuid "$C_a")"; [[ "$UUID_a" =~ $UUID_RE ]] || fail "uuid A"
    UUID_b="$(site_uuid "$C_b")"; [[ "$UUID_b" =~ $UUID_RE ]] || fail "uuid B"
    if [ "$DRY" = 0 ]; then
      grep -qx "SITE_UUID=$UUID_a" "$CONF_DIR/$A_NAME.conf" 2>/dev/null || fail "guard conf A"
      grep -qx "SITE_UUID=$UUID_b" "$CONF_DIR/$B_NAME.conf" 2>/dev/null || fail "guard conf B"
    fi
    if [ "$DRY" = 0 ]; then
      ENABLED_TIMERS=("$A_NAME" "$B_NAME")
      STARTED_SERVICES=("$A_NAME" "$B_NAME")
    fi
    capture_ok a "$A_NAME" || fail "capture A missing, run drill-host.sh capture"
    capture_ok b "$B_NAME" || fail "capture B missing, run drill-host.sh capture"
    say "start morning $(now) A $A_NAME B $B_NAME"
    timer_check a "$A_NAME" "$UUID_a"
    timer_check b "$B_NAME" "$UUID_b"
    changes
    teardown a "$A_NAME"
    teardown b "$B_NAME"
    teardown_mailpit a "$A_NAME" "$NET_a"
    teardown_mailpit b "$B_NAME" "$NET_b"
    [ "$(password_identity)" = "$PW_ID" ] || fail "passwords file changed"
    dry rm -f -- "$PASSWORDS" || fail "passwords file deleted"
    [ "$DRY" = 1 ] || { [ ! -e "$PASSWORDS" ] || fail "passwords file deleted"; say "passwords file deleted $(now)"; }
    say "end morning $(now)"
    ;;
esac
exit 0
