#!/usr/bin/env bash
# Orchestrator only: disposable-site data and private, short-lived log copies.
set -Eeuo pipefail
umask 077
trap 'echo "INCOMPLETE: a kit transport or recording step failed" >&2; exit 2' ERR
source_dir="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
app=''; search=''; vector=''; origin=''; results=''; paid=0
access_path=/var/log/apache2/access.log
error_path=/var/log/apache2/error.log
search_dir=/var/solr/logs
vector_dir=none
while (($#)); do
  case "$1" in
    --paid-ai) paid=1; shift ;;
    --app|--search|--vector|--url|--results|--access-log|--error-log|--search-log-dir|--vector-log-dir)
      (($# >= 2)) || { echo 'INCOMPLETE: option value missing' >&2; exit 2; }
      case "$1" in
        --app) app="$2" ;; --search) search="$2" ;; --vector) vector="$2" ;;
        --url) origin="$2" ;; --results) results="$2" ;;
        --access-log) access_path="$2" ;; --error-log) error_path="$2" ;;
        --search-log-dir) search_dir="$2" ;; --vector-log-dir) vector_dir="$2" ;;
      esac
      shift 2 ;;
    --help|-h)
      echo 'Usage: member-logs-run.sh --app APP --search SOLR --vector QDRANT --url ORIGIN --results NEW-DIRECTORY [--paid-ai]'
      echo 'Optional log destinations: --access-log PATH --error-log PATH --search-log-dir PATH --vector-log-dir PATH|none'
      echo 'Read member-logs-checks.md first; paid AI is off by default.'
      exit 0 ;;
    *) echo 'INCOMPLETE: unknown option' >&2; exit 2 ;;
  esac
done
for value in "$app" "$search" "$vector"; do
  [[ -n "$value" && "$value" != -* ]] || { echo 'INCOMPLETE: three container names are required' >&2; exit 2; }
done
[[ "$app" != "$search" && "$app" != "$vector" && "$search" != "$vector" ]] || { echo 'INCOMPLETE: container names must be distinct' >&2; exit 2; }
origin="${origin%/}"
case "$origin" in http://*|https://*) ;; *) echo 'INCOMPLETE: use an HTTP(S) origin' >&2; exit 2 ;; esac
case "${origin#*://}" in ''|*@*|*\?*|*\#*|*/*) echo 'INCOMPLETE: origin must have no credentials, path, query or fragment' >&2; exit 2 ;; esac
for value in "$access_path" "$error_path" "$search_dir"; do
  [[ "$value" == /* && "$value" != / ]] || { echo 'INCOMPLETE: log paths must be absolute' >&2; exit 2; }
done
[[ "$vector_dir" == none || ( "$vector_dir" == /* && "$vector_dir" != / ) ]] || { echo 'INCOMPLETE: invalid vector log directory' >&2; exit 2; }
[[ -n "$results" && ! -e "$results" ]] || { echo 'INCOMPLETE: new results directory required' >&2; exit 2; }
command -v docker >/dev/null 2>&1 || { echo 'INCOMPLETE: Docker CLI unavailable' >&2; exit 2; }
mkdir -- "$results"
scratch="$(mktemp -d /tmp/member-logs-host.XXXXXXXX)"
remote=''
cleanup() {
  if [[ "$remote" =~ ^/tmp/member-logs\.[[:alnum:]]+$ ]]; then
    docker exec "$app" rm -rf -- "$remote" >/dev/null 2>&1 || true
  fi
  if [[ "$scratch" =~ ^/tmp/member-logs-host\.[[:alnum:]]+$ ]]; then rm -rf -- "$scratch"; fi
}
trap cleanup EXIT
remote="$(docker exec --user www-data "$app" mktemp -d /tmp/member-logs.XXXXXXXX 2>/dev/null)"
[[ "$remote" =~ ^/tmp/member-logs\.[[:alnum:]]+$ ]] || { echo 'INCOMPLETE: temporary directory missing' >&2; exit 2; }
docker exec --user www-data "$app" mkdir "$remote/raw"
for file in member-logs-check.php member-logs-expected.csv; do
  docker cp -- "$source_dir/$file" "$app:$remote/$file" >/dev/null 2>&1
  docker exec "$app" chmod 0644 -- "$remote/$file"
done
# Docker exec inherits the actual worker/key configuration; do not fake it.
drush_mode() {
  docker exec --user www-data --workdir /var/www/html \
    --env "MEMBER_LOG_ACTION=$1" --env "MEMBER_LOG_ORIGIN=$origin" \
    --env "MEMBER_LOG_PAID_AI=$paid" --env LOCALNODES_DEFER_INDEXING=1 \
    "$app" /var/www/html/vendor/bin/drush --quiet --root=/var/www/html/html --uri="$origin" \
    php:script "$remote/member-logs-check.php" 2>/dev/null
}
fixture_status=0
capture_status=0
drush_mode fixture | awk '/^(ACTION |SOURCE |FAIL |TOTAL )/ {print; fflush()}' > "$results/fixture.log" || fixture_status=$?
# Retain partial observations after a failed action; never call them a full pass.
if docker cp "$app:$remote/manifest.json" "$results/manifest.json" >/dev/null 2>&1; then
  drush_mode dblog > "$scratch/dblog-status" || capture_status=1
fi
capture_streams() {
  local name="$1" id="$2"
  if docker logs "$name" > "$scratch/$id.stdout" 2> "$scratch/$id.stderr"; then
    : > "$scratch/$id.ok"
  else
    capture_status=1
  fi
}
capture_streams "$app" app
capture_streams "$search" search
capture_streams "$vector" vector
if ! docker cp "$search:$search_dir" "$scratch/search-files" >/dev/null 2>&1; then
  rm -f -- "$scratch/search.ok"; capture_status=1
fi
if [[ "$vector_dir" != none ]]; then
  if ! docker cp "$vector:$vector_dir" "$scratch/vector-files" >/dev/null 2>&1; then
    rm -f -- "$scratch/vector.ok"; capture_status=1
  fi
fi
# Raw log data stays private and is removed by the trap. Never tee it.
for id in app search vector; do
  docker cp -- "$scratch/$id.stdout" "$app:$remote/raw/$id.stdout" >/dev/null 2>&1
  docker cp -- "$scratch/$id.stderr" "$app:$remote/raw/$id.stderr" >/dev/null 2>&1
  if [[ -e "$scratch/$id.ok" ]]; then
    docker cp -- "$scratch/$id.ok" "$app:$remote/raw/$id.ok" >/dev/null 2>&1
  fi
done
for id in search vector; do
  if [[ -d "$scratch/$id-files" ]]; then docker cp -- "$scratch/$id-files" "$app:$remote/raw/$id-files" >/dev/null 2>&1; fi
done
# Logs may be root-owned. Judge under root; no permissions on site data change.
docker exec --env MEMBER_LOG_ACTION=web --env "MEMBER_LOG_ACCESS_PATH=$access_path" --env "MEMBER_LOG_ERROR_PATH=$error_path" \
  "$app" php "$remote/member-logs-check.php" > "$scratch/web-status" 2>/dev/null || capture_status=1
judge_status=0
docker exec --env MEMBER_LOG_ACTION=judge "$app" php "$remote/member-logs-check.php" 2>/dev/null \
  | awk '/^(PASS |FAIL |SKIPPED |TOTAL )/ {print; fflush()}' | tee "$results/cells.log" || judge_status=$?
if ! awk '/^TOTAL /{found=1} END{exit !found}' "$results/cells.log"; then
  echo 'INCOMPLETE: judge produced no total' >&2; exit 2
fi
if ((fixture_status != 0 || capture_status != 0)); then
  echo 'INCOMPLETE: fixture or capture did not finish; retain the failing cells' >&2
  exit 2
fi
exit "$judge_status"
