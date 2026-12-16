#!/usr/bin/env bash
# Phase 45 lane test runner (machine rule, 11-24).
#
# - One test process at a time for this lane: a lock shared by every
#   executor on this machine (waits up to 50 minutes: a holder may wait 15
#   minutes for load and then run up to about 90 minutes).
# - Runs only with the 1-minute load under 12 and 6 GB available: prints
#   uptime and the available memory each round, waits 5 minutes and checks
#   again, gives up after 15 minutes (exit 75: busy, not a test result).
# - Never the whole repo suite: a path under html/modules/custom/ or under
#   html/modules/contrib/{gas_sponsor,group_treasury,safe_smart_accounts} is
#   required (exit 2 otherwise: usage, not a test result).
# - The time limit is 1700 seconds, or P45_TEST_TIMEOUT (a whole number from
#   60 to 5400) for a whole-module suite: lengthen the limit, never retry.
# - A filter that matches nothing is a failure (exit 1 on "No tests executed").
#
# Usage, from the repo root:
#   bash .planning/workstreams/v4/phases/45-fee-wallet-service-site-enrolment-and-a-fund-creation-route/45-run-test.sh --filter <Class> <module path>
#   P45_TEST_TIMEOUT=3000 bash .../45-run-test.sh html/modules/contrib/gas_sponsor
set -u
ok=0
for arg in "$@"; do
  case "$arg" in
    html/modules/custom/*|html/modules/contrib/gas_sponsor*|html/modules/contrib/group_treasury*|html/modules/contrib/safe_smart_accounts*) ok=1 ;;
  esac
done
if [ "$ok" -ne 1 ]; then
  echo "45-run-test: give a module path under html/modules/custom/ or html/modules/contrib/{gas_sponsor,group_treasury,safe_smart_accounts}" >&2
  exit 2
fi
exec 9>/tmp/ln-p45-phpunit.lock
flock -w 3000 9 || { echo "LANE_LOCK_TIMEOUT: another p45 test run held the lock for 50 minutes"; exit 75; }
# Machine rule: the 1-minute load under 12 and at least 6 GB available.
deadline=$(( $(date +%s) + 900 ))
while :; do
  uptime
  load=$(cut -d' ' -f1 /proc/loadavg)
  avail_kb=$(awk '/^MemAvailable:/ {print $2}' /proc/meminfo)
  echo "45-run-test: MemAvailable ${avail_kb:-0} kB"
  if awk -v l="$load" 'BEGIN { exit !(l < 12) }' && [ "${avail_kb:-0}" -ge 6291456 ]; then
    break
  fi
  if [ "$(date +%s)" -ge "$deadline" ]; then
    echo "LOAD_TOO_HIGH: load $load or memory ${avail_kb:-0} kB outside the limit for 15 minutes; not run"
    exit 75
  fi
  echo "45-run-test: load $load or memory ${avail_kb:-0} kB outside the limit, waiting 5 minutes"
  sleep 300
done
T=1700
case "${P45_TEST_TIMEOUT:-}" in
  ''|*[!0-9]*) ;;
  *) if [ "$P45_TEST_TIMEOUT" -ge 60 ] && [ "$P45_TEST_TIMEOUT" -le 5400 ]; then T=$P45_TEST_TIMEOUT; fi ;;
esac
out=$(mktemp)
DDEV_NETWORK=ddev-ln-p45-fee-wallet-routes_default \
DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.5-ln-p45-fee-wallet-routes-built \
  timeout -k 10s "$T" scripts/run-phpunit.sh "$@" 2>&1 | tee "$out"
status=${PIPESTATUS[0]}
if grep -q "No tests executed" "$out"; then
  echo "45-run-test: the filter matched no test"
  rm -f "$out"
  exit 1
fi
rm -f "$out"
exit "$status"
