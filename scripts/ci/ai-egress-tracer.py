#!/usr/bin/env python3
"""Says which process connects to the AI egress guard's address.

The guard (ai-egress-guard.sh) counts every connection to its loopback
address and can often not say who made one: a client that connects and
closes at once is gone before its socket can be looked up. This watches the
kernel's connect call instead, so the process is read at the moment it
connects, with its parents.

  run DIR    attach, prove it on three throwaway connections, then write one
             line per connect to DIR/connects.log until stopped
  stop DIR   stop a running tracer

It records process names and pids only, never a command line or an
environment value. It watches every loopback address except 127.0.0.1, on
ports 80 and 443, so the log also shows whether something on the machine
still knocks on an address the guard used before. It is an observer: the
guard's verdict never depends on it, and when it cannot attach DIR/status
says "unavailable" and the job goes on.

Needs root and bpftrace.
"""
import os
from contextlib import suppress
from pathlib import Path
import re
import signal
import socket
import subprocess
import sys
import threading
import time

# An address for the self-test only: not the guard's, and nothing else's.
SELFTEST_IP = '127.83.19.1'
# Longer than any job that uses the guard.
MAX_SECONDS = 2400
ARG_CANARY = 'TRACER_ARG_CANARY'
ENV_CANARY = 'TRACER_ENV_CANARY'


def program():
    # sockaddr_in holds a network-order port at bytes 2:4 and IPv4 at 4:8.
    # tcp_v4_connect receives the kernel copy, not an expired user pointer.
    lines = [
        'BEGIN { printf("READY\\n"); }',
        'kprobe:tcp_v4_connect {',
        '  $a = (uint8 *)arg1;',
        '  $port = ($a[2] << 8) | $a[3];',
        '  if ($a[4] == 127 && !($a[5] == 0 && $a[6] == 0 && $a[7] == 1) &&',
        '      ($port == 80 || $port == 443 || $port == $1)) {',
        '    $p0 = ((struct task_struct *)curtask)->group_leader;',
    ]
    for n in range(1, 9):
        lines.append(f'    $p{n} = $p{n-1}->real_parent->group_leader;')
    fields = ' | '.join(['pid=%u ppid=%u comm=%s'] * 8) + ' | dst=%d.%d.%d.%d port=%d'
    args = ', '.join(f'$p{n}->tgid, $p{n+1}->tgid, $p{n}->comm' for n in range(8))
    args += ', $a[4], $a[5], $a[6], $a[7], $port'
    lines += [f'    printf("{fields}\\n", {args});', '  }', '}']
    return '\n'.join(lines) + '\n'


PROBER = '''for i in 1 2 3; do
  (printf '%s\\n' "$BASHPID" >> "$1"; exec 3<>"/dev/tcp/$3/$2"; exec 3>&-)
  sleep 1
done
'''


def selftest(log, pids, parent, port):
    """Require all three short-lived bash clients and the known parent chain."""
    ids = pids.read_text().splitlines()
    if len(ids) != 3 or not all(i.isdigit() for i in ids):
        return False
    text = log.read_text()
    records = text.splitlines()
    for pid in ids:
        if not any(re.match(rf'^pid={pid} ppid=\d+ comm=bash(?: \||$)', row)
                   and re.search(rf'(?:^| \| )pid={parent} ppid=\d+ comm=python3(?: \||$)', row)
                   and row.endswith(f' | dst={SELFTEST_IP} port={port}')
                   for row in records):
            return False
    return all(canary not in text for canary in (ARG_CANARY, ENV_CANARY))


def start_tick(pid):
    return Path(f'/proc/{pid}/stat').read_text().rsplit(')', 1)[1].split()[19]


def stop(out):
    pidfile = out / 'tracer.pid'
    if not pidfile.exists():
        return
    pid, tick = pidfile.read_text().split()
    if pid.isdigit():
        try:
            if start_tick(pid) == tick:
                os.kill(int(pid), signal.SIGTERM)
        except (FileNotFoundError, ProcessLookupError):
            pass
    for _ in range(60):
        if not pidfile.exists():
            return
        time.sleep(.1)
    raise RuntimeError('stop timeout')


def run(out):
    os.umask(0o022)  # Root-created, names-only files the job's user can read.
    out.mkdir(parents=True, exist_ok=True)
    status = out / 'status'
    pidfile = out / 'tracer.pid'
    log = out / 'connects.log'
    status.write_text('starting\n')
    pidfile.write_text(f'{os.getpid()} {start_tick(os.getpid())}\n')
    halted, ready = threading.Event(), threading.Event()
    for sig in (signal.SIGTERM, signal.SIGINT, signal.SIGHUP):
        signal.signal(sig, lambda *_: halted.set())
    tracer = None
    reader = None
    try:
        script = out / 'connect.bt'
        script.write_text(program())
        # The self-test uses its own address and a fresh high port. It never
        # connects to the guard's address or to ports 80 and 443.
        with socket.socket(socket.AF_INET, socket.SOCK_STREAM) as listener:
            listener.bind((SELFTEST_IP, 0))
            listener.listen(4)
            listener.settimeout(10)
            port = listener.getsockname()[1]
            env = dict(os.environ, BPFTRACE_MAX_STRLEN='16')
            with (out / 'errors.log').open('w') as errors:
                tracer = subprocess.Popen(['bpftrace', '-q', '-B', 'line', str(script), str(port)],
                                          env=env, stdout=subprocess.PIPE, stderr=errors,
                                          text=True, start_new_session=True)

                def consume():
                    with log.open('w', buffering=1) as stream:
                        for line in tracer.stdout:
                            if line == 'READY\n':
                                ready.set()
                            elif line.startswith('pid='):
                                stream.write(line)

                reader = threading.Thread(target=consume, daemon=True)
                reader.start()
                deadline = time.monotonic() + 20
                while not ready.wait(.1):
                    if tracer.poll() is not None or halted.is_set() or time.monotonic() > deadline:
                        raise RuntimeError('attach unavailable')
                pids = out / 'prober.pids'
                pids.write_text('')
                prober = subprocess.Popen(['bash', '-c', PROBER, 'selftest', str(pids), str(port), SELFTEST_IP, ARG_CANARY],
                                          env=dict(os.environ, TRACER_CANARY=ENV_CANARY),
                                          stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
                try:
                    for _ in range(3):
                        conn, _ = listener.accept()
                        conn.close()
                    if prober.wait(timeout=5) != 0:
                        raise RuntimeError('prober failed')
                finally:
                    if prober.poll() is None:
                        prober.kill()
                        prober.wait()
                deadline = time.monotonic() + 5
                while not selftest(log, pids, os.getpid(), port):
                    if time.monotonic() > deadline:
                        raise RuntimeError('selftest not attributed')
                    time.sleep(.1)
                listener.close()
                status.write_text('ready\n')
                deadline = time.monotonic() + MAX_SECONDS
                while not halted.wait(.2) and time.monotonic() < deadline:
                    if tracer.poll() is not None:
                        raise RuntimeError('tracer exited')
                status.write_text('stopped\n')
    except Exception as error:
        # Exception strings from subprocess APIs can contain command lines.
        status.write_text('unavailable ' + type(error).__name__ + '\n')
    finally:
        try:
            if tracer is not None:
                if tracer.poll() is None:
                    with suppress(ProcessLookupError):
                        os.killpg(tracer.pid, signal.SIGINT)
                    try:
                        tracer.wait(timeout=3)
                    except subprocess.TimeoutExpired:
                        with suppress(ProcessLookupError):
                            os.killpg(tracer.pid, signal.SIGKILL)
                        tracer.wait()
                if reader is not None:
                    reader.join(timeout=2)
        finally:
            pidfile.unlink(missing_ok=True)


if __name__ == '__main__':
    destination = Path(sys.argv[2]).resolve()
    if sys.argv[1] == 'stop':
        stop(destination)
    else:
        run(destination)
