#!/usr/bin/env bash
# Self-test of scripts/ci/ai-egress-guard.sh.
#
#   bash scripts/ci/tests/ai-egress-guard.test.sh              the cases
#   bash scripts/ci/tests/ai-egress-guard.test.sh --mutations  the cases, then
#                                                              each planted fault
#   ... --mutations NAME                                       one planted fault
#   AI_GUARD_TEST_GUARD=/path/to/another/ai-egress-guard.sh    test that copy
#
# The guard edits /etc/hosts, binds ports 443 and 80 and needs root, and the
# cases ask for real provider names. So they run only inside a throwaway
# container with no network at all (`--network none`): no packet can leave
# it, whatever the guard under test does or fails to do. Needs docker and
# the public image named below (bash and python3 are all it must have).
set -uo pipefail

HERE="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
CI_DIR="$(dirname "$HERE")"
IMAGE="${AI_GUARD_TEST_IMAGE:-python:3.12-slim}"

# ---------------------------------------------------------------------------
# Outside the container: start it, and for --mutations plant the faults.
# ---------------------------------------------------------------------------

run_in_container() {
  # $1: the guard script to test. SYS_PTRACE lets the recorder (root in the
  # container) read which process owns a socket, as root on a CI runner can.
  docker run --rm --network none --cap-add SYS_PTRACE \
    -e AI_GUARD_TEST_THROWAWAY=1 \
    -v "$CI_DIR:/ci:ro" -v "$1:/guard/ai-egress-guard.sh:ro" \
    "$IMAGE" bash /ci/tests/ai-egress-guard.test.sh --inside
}

# The planted faults: name, the case that must go red, text that occurs
# exactly once in the guard, what replaces it, and for some a message the
# red case must show (so the fault is caught by the check that guards it).
#   mutant list                 the names, one a line
#   mutant apply NAME SRC DST   write the faulty copy, print the case and,
#                               on a second line, the message (or nothing)
mutant() {
  python3 - "$@" <<'PY'
import sys
MUTANTS = [
    ("address-back-to-the-probed-one",
     "a connection to the old address is not counted",
     "SINK_IP=127.83.19.7\n",
     "SINK_IP=127.0.0.2\n"),
    ("check-lets-connections-pass",
     "a request to a provider's name fails the check and is named",
     '  if [ -s "$LOG" ]; then\n    echo "ai-egress-guard: connections to an AI provider host were attempted:" >&2\n',
     '  if false; then\n    echo "ai-egress-guard: connections to an AI provider host were attempted:" >&2\n'),
    ("provider-name-not-pointed-at-the-guard",
     "a clean run passes",
     '    echo "$SINK_IP $host" | $SUDO tee -a /etc/hosts > /dev/null\n',
     '    [ "$host" = api.openai.com ] || echo "$SINK_IP $host" | $SUDO tee -a /etc/hosts > /dev/null\n'),
    ("no-listening-before-armed",
     "a machine that already uses the guard's address stops arming",
     '  sleep "$QUIET_SECONDS"\n',
     '  :\n'),
    ("recorder-writes-no-accept-line",
     "a clean run passes",
     '        write(log, f"{at} port={port} from={peer[0]}:{peer[1]}")\n',
     '        pass\n',
     "ai-egress-guard: FAIL: the recorder did not log its self-test connection"),
    ("recorder-logs-only-its-first-connection",
     "a request to a provider's name fails the check and is named",
     '        write(log, f"{at} port={port} from={peer[0]}:{peer[1]}")\n',
     '        if not globals().get("seen"):\n'
     '            write(log, f"{at} port={port} from={peer[0]}:{peer[1]}")\n'
     '        globals()["seen"] = 1\n'),
    ("check-counts-only-named-hosts",
     "a connection that says nothing fails the check",
     '  if [ -s "$LOG" ]; then\n    echo "ai-egress-guard: connections to an AI provider host were attempted:" >&2\n',
     '  sleep 3\n  if grep -q "host=[a-z]*\\." "$DIAG"; then\n    echo "ai-egress-guard: connections to an AI provider host were attempted:" >&2\n'),
    ("trace-lines-from-before-arming-printed",
     "a failure prints the tracer's lines for the guard's address",
     '    { tail -n +"$((skip + 1))" "$TRACE_LOG" | grep',
     '    { cat "$TRACE_LOG" | grep'),
    ("trace-lines-not-printed",
     "a failure prints the tracer's lines for the guard's address",
     '  if [ -r "$TRACE_LOG" ]; then\n    if [ "$skip" = 0 ]; then\n',
     '  if false; then\n    if [ "$skip" = 0 ]; then\n'),
]
if sys.argv[1] == "list":
    print("\n".join(m[0] for m in MUTANTS))
else:
    name, case, old, new, *message = next(m for m in MUTANTS if m[0] == sys.argv[2])
    source = open(sys.argv[3]).read()
    if source.count(old) != 1:
        sys.exit("anchor occurs %d time(s)" % source.count(old))
    open(sys.argv[4], "w").write(source.replace(old, new))
    print(case)
    print(message[0] if message else "")
PY
}

if [ "${1:-}" != "--inside" ]; then
  command -v docker > /dev/null || { echo "ai-egress-guard.test: docker is needed" >&2; exit 2; }
  guard="${AI_GUARD_TEST_GUARD:-$CI_DIR/ai-egress-guard.sh}"
  [ -f "$guard" ] || { echo "ai-egress-guard.test: no guard at $guard" >&2; exit 2; }
  guard="$(cd "$(dirname "$guard")" && pwd)/$(basename "$guard")"

  run_in_container "$guard"
  rc=$?
  [ "${1:-}" = "--mutations" ] || exit "$rc"
  [ "$rc" = 0 ] || { echo "mutations: not run, the unchanged guard is not green (rc=$rc)"; exit 1; }
  echo "pristine: rc=0"

  work="$(mktemp -d "${TMPDIR:-/tmp}/ai-egress-guard-mutants.XXXXXX")"
  trap 'rm -rf "$work"' EXIT
  total=0
  caught=0
  errors=0
  for name in $(mutant list); do
    [ -z "${2:-}" ] || [ "$2" = "$name" ] || continue
    total=$((total + 1))
    mkdir -p "$work/$name"
    if ! applied="$(mutant apply "$name" "$guard" "$work/$name/ai-egress-guard.sh")"; then
      errors=$((errors + 1))
      echo "mutant $name: ANCHOR ERROR"
      continue
    fi
    want="$(printf '%s\n' "$applied" | sed -n 1p)"
    message="$(printf '%s\n' "$applied" | sed -n 2p)"
    out="$(run_in_container "$work/$name/ai-egress-guard.sh" 2>&1)"
    if printf '%s\n' "$out" | grep -qxF "not ok - $want" \
      && { [ -z "$message" ] || printf '%s\n' "$out" | grep -qF "$message"; }; then
      caught=$((caught + 1))
      echo "mutant $name: caught by \"$want\""
    else
      echo "mutant $name: NOT CAUGHT (wanted \"not ok - $want\"${message:+ with \"$message\"})"
      printf '%s\n' "$out" | grep -E '^(ok|not ok) ' | sed 's/^/    /'
    fi
  done
  echo "caught $caught of $total; anchor errors: $errors"
  [ "$caught" = "$total" ] && [ "$errors" = 0 ]
  exit $?
fi

# ---------------------------------------------------------------------------
# Inside the container: the cases.
# ---------------------------------------------------------------------------

[ "${AI_GUARD_TEST_THROWAWAY:-}" = 1 ] && [ "$(id -u)" = 0 ] \
  || { echo "ai-egress-guard.test: --inside is for the throwaway container only" >&2; exit 2; }
# No route out: only the loopback may exist.
if python3 -c 'import socket, sys
names = [n for _, n in socket.if_nameindex()]
sys.exit(0 if names == ["lo"] else 1)'; then :; else
  echo "ai-egress-guard.test: this container has a network; refusing to run" >&2
  exit 2
fi

GUARD=/guard/ai-egress-guard.sh
OLD_ADDRESS=127.0.0.2
cp /etc/hosts /tmp/hosts.pristine
failures=0
n=0
out=""
rc=0
prober_pid=""

fresh() {
  # A new state folder, the first /etc/hosts, no recorder, no prober, no key.
  if [ -n "${AI_GUARD_DIR:-}" ] && [ -f "$AI_GUARD_DIR/recorder.pid" ]; then
    kill "$(cat "$AI_GUARD_DIR/recorder.pid")" 2>/dev/null
  fi
  if [ -n "$prober_pid" ]; then
    kill "$prober_pid" 2>/dev/null
    wait "$prober_pid" 2>/dev/null
    prober_pid=""
  fi
  cat /tmp/hosts.pristine > /etc/hosts
  n=$((n + 1))
  export AI_GUARD_DIR="/tmp/guard-state-$n"
  export AI_TRACE_DIR="/tmp/guard-trace-$n"
  unset OPENAI_API_KEY
  sleep 0.2
}

guard() {
  out="$(bash "$GUARD" "$@" 2>&1)"
  rc=$?
}

# What the runner's own service did: connect and close, a few times a second.
prober() {
  bash -c 'while :; do (exec 3<>"/dev/tcp/$1/443") 2>/dev/null; sleep 0.25; done' prober "$1" &
  prober_pid=$!
}

# What a test that reaches a provider does: a TLS hello with the name in it.
# The error is swallowed, as a test might.
cat > /tmp/tls_request.py <<'PY'
import socket, ssl, sys
try:
    raw = socket.create_connection((sys.argv[1], 443), timeout=5)
    ssl.create_default_context().wrap_socket(raw, server_hostname=sys.argv[1])
except Exception:
    pass
PY
tls_request() {
  python3 /tmp/tls_request.py "$1"
}

verdict() {
  # $1: the case, $2: 0 when it held.
  if [ "$2" = 0 ]; then
    echo "ok - $1"
  else
    echo "not ok - $1"
    printf '%s\n' "$out" | sed 's/^/    | /'
    failures=$((failures + 1))
  fi
}

has() { printf '%s\n' "$out" | grep -qF -- "$1"; }

# 1
fresh
guard arm; arm_rc=$rc; arm_out=$out
guard check
held=1
[ "$arm_rc" = 0 ] && [ "$rc" = 0 ] && has "ai-egress-guard: OK, no AI request was attempted" && held=0
[ "$held" = 0 ] || out="$arm_out"$'\n'"$out"
verdict "a clean run passes" "$held"

# 2
fresh
prober "$OLD_ADDRESS"
guard arm; arm_rc=$rc; arm_out=$out
sleep 1.5
guard check
held=1
[ "$arm_rc" = 0 ] && [ "$rc" = 0 ] && has "ai-egress-guard: OK, no AI request was attempted" && held=0
[ "$held" = 0 ] || out="$arm_out"$'\n'"$out"
verdict "a connection to the old address is not counted" "$held"

# 3
fresh
guard arm; arm_rc=$rc
python3 /tmp/tls_request.py api.openai.com &
client=$!
wait "$client"
sleep 0.5
guard check
held=1
[ "$arm_rc" = 0 ] && [ "$rc" = 1 ] \
  && has "ai-egress-guard: FAIL: 1 attempted AI request(s); the CI tests must make none" \
  && has "1 host=api.openai.com process=pid=$client comm=python3" && held=0
verdict "a request to a provider's name fails the check and is named" "$held"

# 4
fresh
guard arm; arm_rc=$rc
(
  exec 3<>/dev/tcp/api.anthropic.com/80
  printf 'GET / HTTP/1.1\r\nHost: api.anthropic.com\r\n\r\n' >&3
  cat <&3 > /dev/null
) 2>/dev/null
sleep 0.5
guard check
held=1
[ "$arm_rc" = 0 ] && [ "$rc" = 1 ] \
  && has "ai-egress-guard: FAIL: 1 attempted AI request(s); the CI tests must make none" \
  && has "1 host=api.anthropic.com process=" && held=0
verdict "a plain HTTP request to a provider's name fails the check and is named" "$held"

# 5
fresh
sink="$(bash "$GUARD" sink-ip 2>/dev/null)"
prober "${sink:-127.0.0.1}"
guard arm
held=1
[ -n "$sink" ] && [ "$sink" != "$OLD_ADDRESS" ] && [ "$rc" = 1 ] \
  && has "connection(s) to the guard's address before any test ran" && ! has "ai-egress-guard: armed" && held=0
verdict "a machine that already uses the guard's address stops arming" "$held"

# 6
fresh
guard check
held=1
[ "$rc" = 1 ] && has "ai-egress-guard: FAIL: the guard was never armed" && held=0
verdict "a check without arming fails" "$held"

# 7
fresh
guard arm; arm_rc=$rc
cat /tmp/hosts.pristine > /etc/hosts
guard check
held=1
[ "$arm_rc" = 0 ] && [ "$rc" = 1 ] && has "ai-egress-guard: FAIL: generativelanguage.googleapis.com resolves to" && held=0
verdict "a lost mapping fails the check" "$held"

# 8
fresh
export OPENAI_API_KEY=not-a-key
guard arm
unset OPENAI_API_KEY
held=1
[ "$rc" = 1 ] && has "ai-egress-guard: FAIL: OPENAI_API_KEY is set" && held=0
verdict "a provider key in the environment stops arming" "$held"

# 9: the tracer's lines for the guard's address are printed with a failure,
# pids left out of the count, lines for other addresses and lines from
# before the guard was armed left out. The lines are written in the shape
# scripts/ci/ai-egress-tracer.py prints.
fresh
sink="$(bash "$GUARD" sink-ip 2>/dev/null)"
mkdir -p "$AI_TRACE_DIR"
echo "pid=40 ppid=39 comm=before-armed | pid=39 ppid=1 comm=bash | pid=1 ppid=0 comm=systemd | dst=$sink port=443" > "$AI_TRACE_DIR/connects.log"
guard arm; arm_rc=$rc
{
  echo "pid=901 ppid=77 comm=php | pid=77 ppid=1 comm=bash | pid=1 ppid=0 comm=systemd | dst=$sink port=443"
  echo "pid=902 ppid=77 comm=php | pid=77 ppid=1 comm=bash | pid=1 ppid=0 comm=systemd | dst=$sink port=443"
  echo "pid=55 ppid=1 comm=some-service | pid=1 ppid=0 comm=systemd | dst=$OLD_ADDRESS port=443"
} >> "$AI_TRACE_DIR/connects.log"
tls_request api.mistral.ai
sleep 0.5
guard check
held=1
[ "$arm_rc" = 0 ] && [ "$rc" = 1 ] \
  && has "2 comm=php | comm=bash | comm=systemd | dst=$sink port=443" \
  && ! has "some-service" && ! has "before-armed" \
  && grep -qF 'dst=%d.%d.%d.%d port=%d' /ci/ai-egress-tracer.py && held=0
verdict "a failure prints the tracer's lines for the guard's address" "$held"

# 10
fresh
guard arm; arm_rc=$rc
tls_request api.groq.com
sleep 0.5
guard check
held=1
[ "$arm_rc" = 0 ] && [ "$rc" = 1 ] && has "no connect-time trace was taken" && held=0
verdict "a failure without a trace says there is none" "$held"

# 11: the rule is every connection, also one that connects and closes
# without a word, on either port, and with no trace to name it.
fresh
guard arm; arm_rc=$rc
sink="$(bash "$GUARD" sink-ip 2>/dev/null)"
(exec 3<>"/dev/tcp/${sink:-127.0.0.1}/443") 2>/dev/null
(exec 3<>"/dev/tcp/${sink:-127.0.0.1}/80") 2>/dev/null
sleep 0.5
guard check
held=1
[ "$arm_rc" = 0 ] && [ "$rc" = 1 ] \
  && has "ai-egress-guard: FAIL: 2 attempted AI request(s); the CI tests must make none" \
  && has "host=none process=" && held=0
verdict "a connection that says nothing fails the check" "$held"

fresh
echo "ai-egress-guard.test: $((11 - failures)) of 11 cases passed"
[ "$failures" = 0 ]
