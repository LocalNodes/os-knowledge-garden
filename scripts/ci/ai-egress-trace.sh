#!/usr/bin/env bash
# Tracer for the AI egress guard (ai-egress-guard.sh): who connects to the
# guard's address.
#
#   start  Before the guard is armed: log what already listens on this
#          machine and how it resolves names, then start
#          ai-egress-tracer.py, which records the process behind every
#          connect to the guard's address from then on.
#   stop   After the guard's check: stop the tracer and print what it saw.
#
# Everything printed is a process name, a pid, an address, a port or a
# resolver setting. No command line and no environment value is read or
# printed. This is an observer: run both steps with `continue-on-error`, the
# guard's verdict does not depend on them.
#
# Needs passwordless sudo and bpftrace (GitHub's ubuntu runners have both;
# bpftrace is installed when missing).
set -uo pipefail

HERE="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
TRACE_DIR="${AI_TRACE_DIR:-/tmp/ai-egress-trace}"
SINK_IP="$(bash "$HERE/ai-egress-guard.sh" sink-ip)"

facts() {
  echo "ai-egress-trace: the guard's address is $SINK_IP"
  echo "ai-egress-trace: listening TCP sockets (address, port, process name and pid):"
  sudo -n ss -H -tlnp 2>/dev/null | awk '{print "  " $4 "  " $6}'
  echo "ai-egress-trace: addresses this machine's own name resolves to:"
  getent ahosts "$(hostname)" 2>/dev/null | awk '{print "  " $1}' | sort -u
  echo "ai-egress-trace: loopback lines of /etc/hosts:"
  grep -E '^(127\.|::1)' /etc/hosts | sed 's/^/  /'
  echo "ai-egress-trace: /etc/resolv.conf:"
  grep -E '^(nameserver|search|options)' /etc/resolv.conf | sed 's/^/  /'
  echo "ai-egress-trace: resolver status:"
  resolvectl status 2>/dev/null | grep -E 'Link|DNS|resolv.conf' | sed 's/^/  /'
  echo "ai-egress-trace: running services and processes with dns or resolv in the name:"
  systemctl list-units --type=service --state=running --no-legend --plain 2>/dev/null \
    | awk '{print "  unit " $1}' | grep -i -E 'dns|resolv'
  ps -eo pid=,ppid=,comm= | awk '{print "  pid=" $1 " ppid=" $2 " comm=" $3}' | grep -i -E 'dns|resolv'
  return 0
}

start() {
  local launcher _
  facts
  mkdir -p "$TRACE_DIR"
  printf 'unavailable\n' > "$TRACE_DIR/status"
  if ! command -v bpftrace > /dev/null 2>&1; then
    {
      sudo -n apt-get -q update
      sudo -n apt-get -y -q install --no-install-recommends bpftrace
    } > "$TRACE_DIR/setup.log" 2>&1
  fi
  # sudo drops the job's environment; the one variable kept is the runner's
  # own job label, by which it ends left-over processes when the job ends.
  nohup sudo -n --preserve-env=RUNNER_TRACKING_ID python3 "$HERE/ai-egress-tracer.py" run "$TRACE_DIR" \
    < /dev/null > "$TRACE_DIR/manager.log" 2>&1 &
  launcher=$!
  for _ in $(seq 1 400); do
    grep -qx ready "$TRACE_DIR/status" 2>/dev/null && break
    kill -0 "$launcher" 2>/dev/null || break
    sleep 0.1
  done
  echo "ai-egress-trace: tracer $(head -n 1 "$TRACE_DIR/status" 2>/dev/null || echo unavailable)"
  grep -qx ready "$TRACE_DIR/status" 2>/dev/null
}

stop() {
  if [ -f "$TRACE_DIR/tracer.pid" ]; then
    sudo -n python3 "$HERE/ai-egress-tracer.py" stop "$TRACE_DIR" > /dev/null 2>&1
  fi
  echo "ai-egress-trace: tracer $(head -n 1 "$TRACE_DIR/status" 2>/dev/null || echo 'did not run')"
  if [ -r "$TRACE_DIR/connects.log" ]; then
    echo "ai-egress-trace: connects seen since the tracer started, by process chain, address and port. The line to 127.83.19.1 is the tracer's own self-test; a bash that connected to $SINK_IP while the guard was being armed is the guard's own self-test:"
    sed -E 's/pid=[0-9]+ ppid=[0-9]+ //g' "$TRACE_DIR/connects.log" | sort | uniq -c | sort -rn | head -n 40
    echo "ai-egress-trace: $(grep -c -F " dst=$SINK_IP port=" "$TRACE_DIR/connects.log") connect(s) to the guard's address $SINK_IP, the guard's own self-test included"
  fi
  return 0
}

case "${1:-}" in
  start) start ;;
  stop) stop ;;
  *) echo "usage: $0 start|stop" >&2; exit 2 ;;
esac
