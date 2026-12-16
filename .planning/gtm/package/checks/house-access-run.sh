#!/usr/bin/env bash
# Run only on the disposable site described in house-access-checks.md.
set -Eeuo pipefail
umask 077
kit_source="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
container=''
base_url=''
results=''
while (($#)); do
  case "$1" in
    --container|--url|--results)
      if (($# < 2)); then echo 'INCOMPLETE: option value missing' >&2; exit 2; fi
      case "$1" in
        --container) container="$2" ;;
        --url) base_url="$2" ;;
        --results) results="$2" ;;
      esac
      shift 2 ;;
    --help|-h)
      echo 'Usage: house-access-run.sh --container NAME --url https://test-site.invalid --results NEW-DIRECTORY'
      echo 'See house-access-checks.md for disposable-site guards and preparation.'
      exit 0 ;;
    *) echo 'INCOMPLETE: unknown option' >&2; exit 2 ;;
  esac
done
if [[ -z "$container" || -z "$base_url" || -z "$results" || "$container" == -* ]]; then
  echo 'INCOMPLETE: container, url and a new results directory are required' >&2
  exit 2
fi
base_url="${base_url%/}"
case "$base_url" in http://*|https://*) ;; *) echo 'INCOMPLETE: use an HTTP(S) origin' >&2; exit 2 ;; esac
case "${base_url#*://}" in *@*|*\?*|*\#*|*/*) echo 'INCOMPLETE: origin must not contain credentials, a path, query or fragment' >&2; exit 2 ;; esac
if ! command -v docker >/dev/null 2>&1; then echo 'INCOMPLETE: Docker CLI unavailable' >&2; exit 2; fi
if [[ -e "$results" ]]; then echo 'INCOMPLETE: results directory must be new' >&2; exit 2; fi
if ! mkdir -- "$results"; then echo 'INCOMPLETE: cannot create results directory' >&2; exit 2; fi
kit_remote=''
cleanup() {
  if [[ "$kit_remote" == /tmp/house-access.* ]]; then
    docker exec --user www-data "$container" rm -f -- "$kit_remote/house-access-check.php" "$kit_remote/house-access-expected.csv" >/dev/null 2>&1 || true
    docker exec --user www-data "$container" rmdir -- "$kit_remote" >/dev/null 2>&1 || true
  fi
}
trap cleanup EXIT
if ! kit_remote="$(docker exec --user www-data "$container" mktemp -d /tmp/house-access.XXXXXXXX)"; then
  echo 'INCOMPLETE: cannot prepare disposable container' >&2; exit 2
fi
[[ "$kit_remote" == /tmp/house-access.* ]] || { echo 'INCOMPLETE: temporary directory missing' >&2; exit 2; }
for file in house-access-check.php house-access-expected.csv; do
  if ! docker cp -- "$kit_source/$file" "$container:$kit_remote/$file" >/dev/null 2>&1 \
    || ! docker exec "$container" chmod 0644 -- "$kit_remote/$file" >/dev/null 2>&1; then
    echo 'INCOMPLETE: cannot copy runtime files' >&2; exit 2
  fi
done
set +e
docker exec --user www-data --workdir /var/www/html \
  --env "HOUSE_ACCESS_BASE_URL=$base_url" --env LOCALNODES_DEFER_INDEXING=1 \
  "$container" /var/www/html/vendor/bin/drush --quiet --root=/var/www/html/html --uri="$base_url" \
  php:script "$kit_remote/house-access-check.php" 2>/dev/null \
  | awk '/^(PASS |FAIL |NOT DECIDED |TOTAL |SOURCE |FEATURE )/ { print; fflush(); }' \
  | tee "$results/cells.log"
statuses=("${PIPESTATUS[@]}")
set -e
if [[ "${statuses[1]}" != 0 || "${statuses[2]}" != 0 ]]; then
  echo 'INCOMPLETE: result recording failed' >&2; exit 2
fi
if ! awk '/^TOTAL / { found=1 } END { exit !found }' "$results/cells.log"; then
  echo 'INCOMPLETE: no matrix total; check bootstrap and the documented preconditions' >&2
  exit 2
fi
exit "${statuses[0]}"
