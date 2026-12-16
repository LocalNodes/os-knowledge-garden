#!/usr/bin/env bash
# Machine rule from the chief: before EVERY phpunit run, if the 1-minute load is above 10,
# recheck every 5 minutes, at most 30 minutes, then record it and go on.
loadgate() {
  local waited=0 load
  while :; do
    load=$(cut -d' ' -f1 /proc/loadavg)
    if awk -v l="$load" 'BEGIN{exit !(l<=10)}'; then echo "load $load ok after ${waited}s wait" >&2; return 0; fi
    if [ "$waited" -ge 1800 ]; then echo "load $load still above 10 after 30 min; going on" >&2; return 0; fi
    echo "load $load above 10, waiting 5 min" >&2
    sleep 300; waited=$((waited+300))
  done
}
