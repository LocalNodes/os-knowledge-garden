#!/usr/bin/env python3
"""Disposable shell regression checks. No Docker daemon or site is contacted."""

import argparse
import base64
import hashlib
import json
import os
import re
from pathlib import Path
import shutil
import signal
import subprocess
import sys
import tempfile
import time

HERE = Path(__file__).resolve().parent
REPO = HERE.parents[4]
A = "backupdrill-a-20261113"
B = "backupdrill-b-20261113"
AA = "drillappaaaaaaaaa"
BA = "drillappbbbbbbbbb"
AU = "aaaaaaaa-aaaa-aaaa-aaaa-aaaaaaaaaaaa"
BU = "bbbbbbbb-bbbb-bbbb-bbbb-bbbbbbbbbbbb"
MARK = "# Written by drill-host.sh for the backup drill."
PASSWORD_TEXT = "".join(f"drill_{n} Synthetic-{n}-password\n" for n in ("member", "other", "leaver"))

# Every unrecognised command fails. The stand-ins persist only synthetic state.
STUB = r'''#!/usr/bin/env python3
import hashlib, json, os, signal, sys, time
from pathlib import Path
p = Path(os.environ['CASE_ROOT'])
name = Path(sys.argv[0]).name
a = sys.argv[1:]
mode = os.environ.get('FAULT', '')
with (p/'calls').open('a') as f: f.write(json.dumps([name] + a) + '\n')
def out(s=''): print(s); sys.exit(0)
def state(n, v=None):
    f=p/n
    if v is not None: f.write_text(str(v))
    return f.read_text() if f.exists() else ''
def pause_cleanup(kind):
    if os.environ.get('SLOW_CLEANUP') != kind: return
    state('cleanup-ready', os.getppid())
    end=time.monotonic()+5
    while not (p/'cleanup-release').exists():
        if time.monotonic()>end: sys.exit(96)
        time.sleep(.01)
if name == 'stat':
    # Host root and /tmp are outside this user namespace's uid map.
    # Their trust is a stand-in; private directories use real filesystem stat.
    if a[-1] in ('/', '/tmp') and a[1] == '%u': out('0')
    os.execv('/usr/bin/stat', ['stat']+a)
if name == 'sleep': sys.exit(0)
if name == 'curl': out('200')
if name == 'gpgconf':
    pause_cleanup('keyring')
    state('agent-killed', 'yes'); sys.exit(0)
if name == 'gpg':
    home=Path(a[a.index('--homedir')+1])
    if '--import' in a:
        (home/'private-key').write_text('synthetic private key')
        sys.exit(1 if mode == 'import-fail' else 0)
    if '--decrypt' in a:
        if '--output' in a:
            Path(a[a.index('--output')+1]).write_text('synthetic decrypted database and private file bytes')
        state('decrypt-ready', str(home))
        if mode == 'block-decrypt':
            while True: time.sleep(.1)
        sys.exit(1 if mode == 'decrypt-fail' else 0)
if name == 'aws':
    if 'get-object' in a:
        Path(a[-1]).write_bytes(b'synthetic-encrypted-set')
        out('{}')
    if 'head-object' in a:
        out(json.dumps({'Metadata': {'sha256': hashlib.sha256(b'synthetic-encrypted-set').hexdigest()}}))
if name == 'restore-standin':
    assert os.environ['DOCKER_BIN'] == os.environ['DRILL_DOCKER_BIN']
    r=Path(a[a.index('--registry')+1]).read_text().split()
    why='unrelated missing object' if mode == 'unrelated' else ('accepts sets from' if r[2].startswith('b') else 'holds site')
    print('restore-site: refused: ' + why + '. Nothing on the site was changed.', file=sys.stderr)
    sys.exit(1)
if name == 'systemctl':
    if a[0] == 'start':
        if mode == 'start-fail': sys.exit(1)
        if mode != 'stale-status':
            uuid=os.environ['AU'] if os.environ['A_NAME'] in a[1] else os.environ['BU']
            state('status/'+uuid+'.status', json.dumps({'status': 'ok', 'set_key': 'prefix/new.tar.gpg'}))
        sys.exit(0)
    if a[0] == 'enable' and mode == 'enable-fail': sys.exit(1)
    if a[0] in ('enable','disable','stop','cat'): sys.exit(0)
    if a[0] == 'show': out(time.strftime('%Y-%m-%d 09:31:00 UTC',time.gmtime()))
if name == 'docker-standin':
    if a[0] == 'info': out('other-daemon' if mode == 'wrong-daemon' else 'recorded-daemon')
    if a[0] == 'ps':
        s=' '.join(a)
        if 'name=^backupdrill-mailpit-' in s:
            if mode == 'new-mailpit' or state('removed-mailpit') in s and state('removed-mailpit'): out('')
            out('backupdrill-mailpit-running')
        out('container-a' if os.environ['AA'] in s else 'container-b')
    if a[0] == 'inspect':
        c=a[-1]; is_a=c=='container-a'; app=os.environ['AA' if is_a else 'BA']; site=os.environ['A_NAME' if is_a else 'B_NAME']
        if '.Config.Labels' in a[2]:
            if mode == 'wrong-label': site='another-site'
            out('\n'.join(['coolify.managed=true','coolify.type=application','coolify.resourceName='+site,
                'coolify.applicationUuid='+app,'coolify.name=opensocial-'+app]))
        if '.NetworkSettings.Networks' in a[2]: out(app)
        if '.State.Running' in a[2]: out('true')
    if a[0] == 'network': sys.exit(0)
    if a[0] == 'compose':
        sys.stdin.read()
        if 'down' in a:
            state('removed-mailpit', a[a.index('-p')+1])
            if mode=='replace-password-late' and '-b-' in a[a.index('-p')+1]:
                with (p/'private/passwords').open('a') as f: f.write('changed after validation\n')
        sys.exit(0)
    if a[0] == 'exec':
        if mode == 'docker-fail': sys.exit(1)
        if 'php:script' in a:
            php=sys.stdin.read()
            if 'CHECKSUM TABLE' in php:
                if mode == 'db-fail': sys.exit(1)
                out('DRILL '+ 'a'*64)
            if "'sent' : 'not-sent'" in php:
                if mode=='block-control':
                    state('control-ready','yes')
                    while True: time.sleep(.1)
                if mode in ('control-fail','new-mailpit'): out('DRILL not-sent')
                n=int(state('mail-count') or '0')
                if state('module') == 'on':
                    state('mail-count', n+1); out('DRILL sent')
                out('DRILL not-sent')
            if "echo 'DRILL retitled '" in php:
                out('\n'.join('DRILL '+s+' '+time.strftime('%Y-%m-%dT%H:%M:%SZ', time.gmtime()) for s in ['retitled','added','deleted','removed']))
        if 'config:get' in a: out(os.environ['AU'] if 'container-a' in a else os.environ['BU'])
        if 'pm:install' in a: state('module','on'); sys.exit(0)
        if 'pm:uninstall' in a:
            pause_cleanup('module')
            state('module','off'); sys.exit(0)
        if 'cache:rebuild' in a: sys.exit(0)
        if 'pm:list' in a: out('system\nuser'+ ('\nsite_email_checks' if state('module')=='on' else ''))
        if 'curl' in a:
            n=int(state('mail-count') or '0')
            if mode in ('mail-transient','mail-unavailable') and state('module')=='on' and n>0:
                attempt=int(state('poll-reads') or '0')+1
                state('poll-reads',attempt)
                if mode=='mail-unavailable' or attempt==1: sys.exit(1)
            out(json.dumps({'messages_count': n}))
        if 'grep' in a: sys.exit(1 if mode == 'missing-capture' else 0)
        if 'test' in a: sys.exit(0)
        if 'bash' in a:
            if mode == 'file-fail': sys.exit(1)
            assert 'pipefail' in a
            out('synthetic-file-checksums')
sys.exit(97)
'''


class Checks:
    def __init__(self, root, host=None, lib=None):
        self.root = root
        self.host = host or HERE / "drill-host.sh"
        self.lib = lib or REPO / "scripts/backup/backup-lib.sh"
        self.count = 0

    def case(self):
        p = Path(tempfile.mkdtemp(dir=self.root))
        for d in ("bin", "conf", "private", "status", "tmp"):
            (p / d).mkdir(mode=0o700)
        for name in ("docker-standin", "systemctl", "curl", "stat", "sleep", "gpg", "gpgconf", "aws", "restore-standin"):
            (p / "bin" / name).write_text(STUB)
            (p / "bin" / name).chmod(0o700)
        # Only the restore-path guard consumes this stand-in dependency.
        (p / "bin/backup-lib.sh").touch(mode=0o600)
        (p / "private/passwords").write_text(PASSWORD_TEXT)
        (p / "private/passwords").chmod(0o600)
        (p / "storage").write_text("S3_ENDPOINT=https://storage.example.invalid\nS3_BUCKET=drill-bucket\nS3_CREDENTIALS="+str(p / "key")+"\n")
        (p / "storage").chmod(0o600)
        (p / "key").write_text("synthetic only")
        (p / "key").chmod(0o600)
        env = dict(os.environ, CASE_ROOT=str(p), A_NAME=A, B_NAME=B, AA=AA, BA=BA, AU=AU, BU=BU,
                   PATH=str(p / "bin") + ":/usr/bin:/bin", DRILL_DOCKER_BIN=str(p / "bin/docker-standin"),
                   DRILL_CONF_DIR=str(p / "conf"), DRILL_STATE_DIR=str(p / "status"),
                   DRILL_EXPECT_HOST=subprocess.check_output(["hostname", "-f"], text=True).strip(),
                   DRILL_EXPECT_DAEMON_ID="recorded-daemon", DOCKER_HOST="ssh://recorded-host",
                   TMPDIR=str(p / "tmp"), FAULT="")
        for key in ("BASH_ENV", "ENV", "SHELLOPTS", "BASHOPTS", "DOCKER_CONTEXT"):
            env.pop(key, None)
        return p, env

    def run(self, args, env, **kwargs):
        return subprocess.run(args, env=env, text=True, stdout=subprocess.PIPE, stderr=subprocess.PIPE, timeout=12, **kwargs)

    def host_args(self, p, cmd="morning"):
        return [cmd, "--a-name", A, "--a-app", AA, "--b-name", B, "--b-app", BA,
                "--passwords", str(p / "private/passwords"), "--storage", str(p / "storage")]

    def host_run(self, p, env, args=None, flags=()):
        return self.run(["bash", *flags, str(self.host), *(args or self.host_args(p))], env)

    def confs(self, p, identity=True):
        f = p / "private/passwords"
        st = f.stat()
        record = f"# Drill password file: {st.st_dev}:{st.st_ino} {hashlib.sha256(f.read_bytes()).hexdigest()}"
        for name, app, uuid in ((A, AA, AU), (B, BA, BU)):
            (p / "conf" / (name + ".conf")).write_text(f"{MARK}\n{record if identity else '# different password file'}\nCONTAINER=label:coolify.name=opensocial-{app}\nSITE_UUID={uuid}\n")
            (p / "conf" / (name + ".conf")).chmod(0o600)
            (p / "status" / (uuid + ".status")).write_text(json.dumps({"status": "ok", "set_key": "prefix/set.tar.gpg", "set_sha256": "a"*64, "started": time.strftime("%Y-%m-%dT09:31:02Z", time.gmtime())}))

    def expect(self, result, rc, label):
        assert result.returncode == rc, (label, result.returncode, result.stdout, result.stderr)
        assert label in result.stdout + result.stderr, (label, result.stdout, result.stderr)
        self.count += 1

    def probe(self, p, env, body):
        # Run the actual host guard and declarations, then a named function.
        # Full host command refusals below do not use this function probe.
        prefix = self.host.read_text().split("# --- the subcommands")[0]
        script = p / "probe.sh"
        # Preserve BASH_SOURCE-dependent HERE/REPO in this function-only probe.
        prefix = prefix.replace('HERE="$(dirname "$(readlink -f "${BASH_SOURCE[0]}")")"', 'HERE="$PROBE_HERE"')
        script.write_text(prefix + "\n" + body + "\n")
        return self.run(["bash", str(script), *self.host_args(p, "capture")], dict(env, PROBE_HERE=str(HERE)))

    def h1(self):
        p, env = self.case(); self.confs(p, False)
        self.expect(self.host_run(p, env), 1, "FAIL passwords file differs from setup")
        assert (p / "private/passwords").read_text() == PASSWORD_TEXT
        p, env = self.case(); self.confs(p)
        (p / "private/passwords").write_text(PASSWORD_TEXT.replace("Synthetic-member", "Changed-member"))
        self.expect(self.host_run(p, env), 1, "FAIL passwords file differs from setup")
        p, env = self.case(); self.confs(p)
        f = p / "private/passwords"; f.rename(p / "private/original"); f.write_text(PASSWORD_TEXT); f.chmod(0o600)
        self.expect(self.host_run(p, env), 1, "FAIL passwords file differs from setup")
        p, env = self.case(); self.confs(p)
        f = p / "private/passwords"; f.rename(p / "private/original"); f.symlink_to("original")
        self.expect(self.host_run(p, env), 1, "FAIL passwords file")
        p, env = self.case(); self.confs(p)
        (p / "private/passwords").write_text("S3_ENDPOINT=https://storage.example.invalid\n")
        self.expect(self.host_run(p, env), 1, "FAIL passwords file")
        p, env = self.case(); self.confs(p)
        (p / "private/passwords").write_text(PASSWORD_TEXT + "drill_member Duplicate-password\n")
        self.expect(self.host_run(p, env), 1, "FAIL passwords file")
        p, env = self.case(); self.confs(p)
        self.expect(self.host_run(p, dict(env, FAULT="missing-capture")), 1, "FAIL capture A missing")

        p, env = self.case(); self.confs(p)
        self.expect(self.host_run(p,env),0,'end morning')
        assert not (p/'private/passwords').exists() and not list((p/'conf').iterdir())
        p, env = self.case(); self.confs(p)
        self.expect(self.host_run(p,dict(env,FAULT='replace-password-late')),1,'FAIL passwords file changed')
        assert (p/'private/passwords').exists()

        p, env = self.case(); self.confs(p)
        (p/'private').chmod(0o700); p.chmod(0o777)
        self.expect(self.host_run(p,env),1,'FAIL conf directory')

    def h2(self):
        for flags in (("-x",), ("-v",), ("-xv",)):
            p, env = self.case(); self.confs(p, False)
            r = self.host_run(p, env, flags=flags)
            self.expect(r, 1, "FAIL passwords file differs from setup")
            rendered = r.stdout + r.stderr + (p / "calls").read_text()
            passwords = {"drill_"+n: "Synthetic-"+n+"-password" for n in ("member", "other", "leaver")}
            compact = json.dumps(passwords, separators=(",", ":"))
            for text in [*passwords.values(), compact, base64.b64encode(compact.encode()).decode()]:
                assert text not in rendered, "secret exposed by tracing"
        p, env = self.case(); self.confs(p, False)
        r = self.run(["bash", "-c", 'export SHELLOPTS; set -x; bash "$@"', "trace", str(self.host), *self.host_args(p)], env)
        self.expect(r, 1, "FAIL passwords file differs from setup")
        assert "Synthetic-" not in r.stdout+r.stderr

    def h3(self):
        p, env = self.case(); (p / "conf").chmod(0o777)
        self.expect(self.host_run(p, env), 1, "FAIL conf directory")
        p, env = self.case(); (p / "conf").rename(p / "real-conf"); (p / "conf").symlink_to("real-conf")
        self.expect(self.host_run(p, env), 1, "FAIL conf directory")
        p, env = self.case()
        victim = p / "victim"; victim.write_text("preserve")
        dest = p / "conf" / (A + ".conf")
        dest.with_suffix(".conf.tmp").symlink_to(victim)
        body = 'read_passwords; S_ENDPOINT=https://storage.example.invalid; S_BUCKET=drill-bucket; write_conf "$A_NAME" "$SEL_a" "'+AU+'"'
        self.expect(self.probe(p, env, body + '; echo conf-created'), 0, "conf-created")
        assert victim.read_text() == "preserve" and dest.stat().st_mode & 0o777 == 0o600
        assert not list((p / "conf").glob(".drill-conf.*"))
        before = dest.read_bytes()
        self.expect(self.probe(p, env, body), 1, "FAIL conf destination exists")
        assert dest.read_bytes() == before and victim.read_text() == "preserve"
        assert not list((p / "conf").glob(".drill-conf.*"))
        p, env = self.case(); (p / "conf" / (A+".conf")).symlink_to(p / "absent")
        self.expect(self.host_run(p, env), 1, "FAIL guard conf A")

    def h4(self):
        for sig in (signal.SIGTERM, signal.SIGHUP, signal.SIGINT):
            p, env = self.case()
            # The function remains foreground here so all three signals are catchable.
            cmd = ['bash', '-c', '. "$LIB"; decrypt_with "$KEY" "$KEY" "$OUT"', 'decrypt']
            proc = subprocess.Popen(cmd, env=dict(env, LIB=str(self.lib), KEY=str(p/"key"), OUT=str(p/"out"),
                                                GPG_BIN=str(p/"bin/gpg"), FAULT="block-decrypt"),
                                    stdout=subprocess.PIPE, stderr=subprocess.PIPE, text=True, start_new_session=True)
            self.wait_ready(p, proc)
            # Target only the keyring-owning subshell. Its child must also exit.
            gpg_call = [json.loads(x) for x in (p/"calls").read_text().splitlines() if json.loads(x)[0]=='gpg'][-1]
            assert '--decrypt' in gpg_call
            # The subshell is the only direct child of the foreground shell.
            children = Path(f"/proc/{proc.pid}/task/{proc.pid}/children").read_text().split()
            assert len(children) == 1, children
            os.kill(int(children[0]), sig)
            try: proc.communicate(timeout=5)
            except subprocess.TimeoutExpired:
                os.killpg(proc.pid, signal.SIGKILL); proc.communicate()
                raise AssertionError('interrupted decrypt left its worker running')
            assert proc.returncode != 0, "interrupted decrypt succeeded"
            assert not list((p/"tmp").iterdir()), "private keyring survived interruption"
            assert (p/"agent-killed").exists(), "agent cleanup not called"
            self.count += 1
        for fault in ("", "import-fail", "decrypt-fail"):
            p, env = self.case()
            r = self.run(['bash','-c','. "$LIB"; decrypt_with "$KEY" "$KEY" "$OUT"', 'decrypt'],
                         dict(env, LIB=str(self.lib), KEY=str(p/"key"), OUT=str(p/"out"), GPG_BIN=str(p/"bin/gpg"), FAULT=fault))
            assert r.returncode == (0 if not fault else 1)
            assert not list((p/"tmp").iterdir())
            self.count += 1
        # A TERM aimed only at restore-site must reach the independent decrypt.
        p, env = self.case()
        reg = p/'registry'; reg.write_text(f'{B} container-b {BU} {AU}\n')
        proc = subprocess.Popen([str(REPO/'scripts/backup/restore-site.sh'), '--target',B,'--registry',str(reg),
                                 '--storage',str(p/'storage'),'--set',f'prefix/{AU}/sets/set.tar.gpg','--private-key',str(p/'key')],
                                env=dict(env, GPG_BIN=str(p/'bin/gpg'), AWS_BIN=str(p/'bin/aws'), FAULT='block-decrypt', LOCK_DIR=str(p/'lock')),
                                stdout=subprocess.PIPE, stderr=subprocess.PIPE, text=True, start_new_session=True)
        self.wait_ready(p, proc)
        proc.terminate()
        try: proc.communicate(timeout=5)
        except subprocess.TimeoutExpired:
            os.killpg(proc.pid, signal.SIGKILL); proc.communicate()
            raise AssertionError('restore-only TERM did not stop decrypt')
        assert proc.returncode == 1 and not list((p/'tmp').iterdir()), 'parent-only TERM left decrypted work or a keyring'
        assert (p/'agent-killed').exists()
        self.count += 1

    def h4_real(self):
        p, env = self.case()
        home=p/'generation'; home.mkdir(mode=0o700)
        (p/'pass').write_text('Synthetic encryption passphrase\n'); (p/'pass').chmod(0o600)
        clean=dict(env,PATH='/usr/bin:/bin',GPG_BIN='/usr/bin/gpg')
        gen=['/usr/bin/gpg','--homedir',str(home),'--batch','--pinentry-mode','loopback','--passphrase-file',str(p/'pass')]
        try:
            r=self.run([*gen,'--quick-generate-key','Drill fixture <drill@example.invalid>','default','default','1d'],clean)
            assert r.returncode==0, ('throwaway GPG generation failed',r.stderr)
            for option,file in [('--export-secret-keys','private-key'),('--export','public-key')]:
                r=self.run([*gen,'--armor',option],clean)
                assert r.returncode==0
                (p/file).write_text(r.stdout); (p/file).chmod(0o600)
            (p/'plain').write_text('Synthetic roundtrip bytes.\n')
            r=self.run(['bash','-c','. "$LIB"; encrypt_to "$PUB" "$PLAIN" "$ENC" && decrypt_with "$KEY" "$ENC" "$OUT" "$PASS"','roundtrip'],
                       dict(clean,LIB=str(self.lib),PUB=str(p/'public-key'),PLAIN=str(p/'plain'),ENC=str(p/'encrypted'),KEY=str(p/'private-key'),OUT=str(p/'decrypted'),PASS=str(p/'pass')))
            assert r.returncode==0 and (p/'decrypted').read_bytes()==(p/'plain').read_bytes(), 'real GPG roundtrip failed'
            assert not list((p/'tmp').iterdir()), 'real GPG keyring survived'
            self.count+=1
        finally:
            self.run(['/usr/bin/gpgconf','--homedir',str(home),'--kill','all'],clean)

    def cleanup_signal(self, place, second):
        """Pause actual cleanup before deletion, then signal its owner again."""
        p, env = self.case()
        env.update(GPG_BIN=str(p/'bin/gpg'), AWS_BIN=str(p/'bin/aws'),
                   FAULT='block-decrypt', SLOW_CLEANUP='keyring', LOCK_DIR=str(p/'lock'))
        if place == 'keyring':
            cmd = ['bash', '-c', '. "$LIB"; decrypt_with "$KEY" "$KEY" "$OUT"', 'decrypt']
            env.update(LIB=str(self.lib), KEY=str(p/'key'), OUT=str(p/'out'))
        elif place == 'restore':
            reg=p/'registry'; reg.write_text(f'{B} container-b {BU} {AU}\n')
            cmd = [str(REPO/'scripts/backup/restore-site.sh'), '--target', B,
                   '--registry', str(reg), '--storage', str(p/'storage'),
                   '--set', f'prefix/{AU}/sets/set.tar.gpg', '--private-key', str(p/'key')]
        elif place == 'refusal':
            cmd = self.refusal_args(p)
            cmd[cmd.index('--restore-site')+1] = str(REPO/'scripts/backup/restore-site.sh')
        elif place == 'host':
            # Keep the real host guards and cleanup declarations. Seed only
            # disposable resource state, then interrupt its blocked control.
            prefix=self.host.read_text().split('# --- the subcommands')[0]
            prefix=prefix.replace('HERE="$(dirname "$(readlink -f "${BASH_SOURCE[0]}")")"', 'HERE="$PROBE_HERE"')
            script=p/'host-cleanup.sh'
            script.write_text(prefix + '''
CONF_TMP="$HOST_TEMP"
CAPTURE_ACTIVE="$C_a"
ENABLED_TIMERS=("$A_NAME")
STARTED_SERVICES=("$A_NAME")
CREATED_CONFS=("$A_NAME")
in_app "$C_a" $DRUSH pm:install site_email_checks -y
send_control "$C_a"
''')
            (p/'conf'/(A+'.conf')).write_text('synthetic drill config')
            (p/'conf/temporary').write_text('synthetic temporary config')
            env.update(PROBE_HERE=str(HERE), HOST_TEMP=str(p/'conf/temporary'),
                       FAULT='block-control', SLOW_CLEANUP='module')
            cmd = ['bash', str(script), *self.host_args(p,'capture')]
        else:
            raise AssertionError('unknown cleanup path')

        proc=subprocess.Popen(cmd,env=env,stdout=subprocess.PIPE,stderr=subprocess.PIPE,
                              text=True,start_new_session=True)
        try:
            ready='control-ready' if place=='host' else 'decrypt-ready'
            self.wait_marker(p,proc,ready)
            target=proc.pid
            if place=='keyring':
                children=Path(f'/proc/{proc.pid}/task/{proc.pid}/children').read_text().split()
                assert len(children)==1, 'keyring owner not uniquely identified'
                target=int(children[0])
            if place=='host':
                os.killpg(proc.pid,signal.SIGTERM)
            else:
                os.kill(target,signal.SIGTERM)
            self.wait_marker(p,proc,'cleanup-ready')
            owner=int((p/'cleanup-ready').read_text())
            if place in ('keyring','host'):
                assert owner==target, 'stand-in paused a different cleanup'
            # The first TERM has entered cleanup. For restore/refusal, the
            # parent is now waiting for the paused keyring-owning descendant.
            os.kill(target,second)
            (p/'cleanup-release').touch()
            proc.communicate(timeout=5)
            if place=='host':
                assert not list((p/'conf').iterdir()), 'host config/temp survived second signal'
                assert (p/'module').read_text()=='off', 'module stayed enabled'
                calls=(p/'calls').read_text()
                assert '"disable"' in calls and '"stop"' in calls, 'host resource cleanup aborted'
            else:
                assert not list((p/'tmp').iterdir()), 'keyring or private work survived second signal'
                assert (p/'agent-killed').exists(), 'agent cleanup did not finish'
            assert proc.returncode==1, 'cleanup did not preserve the first interruption failure'
            self.count+=1
        finally:
            (p/'cleanup-release').touch()
            # These processes were created in their own session for this test.
            try: os.killpg(proc.pid,signal.SIGKILL)
            except ProcessLookupError: pass
            proc.communicate(timeout=5)

    def cleanup_signals(self):
        failures=[]
        for place in ('keyring','restore','host','refusal'):
            for sig in (signal.SIGHUP,signal.SIGINT,signal.SIGTERM):
                label=f'{place} TERM then {sig.name}'
                try:
                    self.cleanup_signal(place,sig)
                except AssertionError as error:
                    failures.append(label)
                    print(f'FAIL {label}: {error}',flush=True)
                else:
                    print(f'PASS {label}',flush=True)
        assert not failures, f'{len(failures)}/12 second-signal checks failed'

    def mail_retry(self):
        failures=[]
        for mode,rc,reads,label in (
            ('mail-transient',0,2,'control A with module off not sent'),
            ('mail-unavailable',1,15,'FAIL control A'),
        ):
            p,env=self.case()
            result=self.probe(p,dict(env,FAULT=mode),'capture a "$A_NAME"')
            try:
                assert result.returncode==rc and label in result.stdout, 'poll ended before its expected outcome'
                assert int((p/'poll-reads').read_text())==reads, 'wrong number of poll attempts'
                assert (p/'module').read_text()=='off', 'module stayed enabled after poll'
            except AssertionError as error:
                failures.append(mode)
                print(f'FAIL {mode}: {error}',flush=True)
            else:
                self.count+=1
                print(f'PASS {mode}: {reads} reads, module off',flush=True)
        assert not failures, f'{len(failures)}/2 Mailpit retry checks failed'

    @staticmethod
    def wait_marker(p, proc, marker):
        end=time.monotonic()+5
        while not (p/marker).exists():
            assert proc.poll() is None, f'process exited before {marker}'
            assert time.monotonic()<end, f'timed out before {marker}'
            time.sleep(.01)

    @staticmethod
    def wait_ready(p, proc):
        end = time.monotonic()+5
        while not (p/'decrypt-ready').exists():
            if proc.poll() is not None: raise AssertionError(('decrypt exited early', proc.communicate()))
            if time.monotonic() > end:
                os.killpg(proc.pid, signal.SIGKILL)
                raise AssertionError('decrypt never started')
            time.sleep(.02)

    def mediums(self):
        # Every host refusal executes drill-host.sh, rather than reimplementing its checks.
        for cmd in ("setup", "morning"):
            p, env = self.case(); args=self.host_args(p,cmd); args[2]='another-site'
            self.expect(self.host_run(p,env,args),1,'FAIL guard name A')
            p, env = self.case()
            self.expect(self.host_run(p,dict(env,FAULT='wrong-label'),self.host_args(p,cmd)),1,'FAIL guard container A')
            p, env = self.case(); (p/'conf'/(A+'.conf')).write_text('foreign conf\n'); (p/'conf'/(A+'.conf')).chmod(0o600)
            self.expect(self.host_run(p,env,self.host_args(p,cmd)),1,'FAIL guard conf A')
            assert not any(json.loads(x)[0]=='systemctl' for x in (p/'calls').read_text().splitlines())
        p, env = self.case()
        (p/'bin/id').write_text('#!/bin/sh\n[ "$1" = -u ] && echo 99\n')
        (p/'bin/id').chmod(0o700)
        self.expect(self.host_run(p,env),1,'FAIL guard user')
        p, env = self.case()
        self.expect(self.host_run(p,dict(env,DRILL_EXPECT_HOST='wrong-host')),1,'FAIL guard host')
        p, env = self.case()
        self.expect(self.host_run(p,dict(env,FAULT='wrong-daemon')),1,'FAIL guard docker host')
        p, env = self.case()
        for opt in ('--a-name','--a-app','--b-name','--b-app','--passwords','--storage'):
            self.expect(self.host_run(p,env,['setup',opt]),2,'option needs a value')
            self.expect(self.host_run(p,env,['setup',opt,'--dry-run']),2,'option needs a value')
        # Failed start, stale success and failure after A has enrolled.
        enrol='read_passwords; S_ENDPOINT=https://storage.example.invalid; S_BUCKET=drill-bucket; enrol a "$A_NAME" "$SEL_a" "'+AU+'"'
        for fault, label in [('start-fail','FAIL enrol A start'), ('stale-status','FAIL enrol A no new record'), ('enable-fail','FAIL timer A')]:
            p, env = self.case(); (p/'status'/(AU+'.status')).write_text('{"status":"ok","set_key":"prefix/old.tar.gpg"}')
            self.expect(self.probe(p,dict(env,FAULT=fault),enrol),1,label)
            assert not list((p/'conf').iterdir())
        p, env = self.case()
        self.expect(self.probe(p,env,enrol+'; fail "B enrolment"'),1,'FAIL B enrolment')
        calls=(p/'calls').read_text()
        assert 'disable' in calls and 'stop' in calls and not list((p/'conf').iterdir())
        for fault in ('control-fail','new-mailpit'):
            p, env = self.case()
            self.expect(self.host_run(p,dict(env,FAULT=fault),self.host_args(p,'capture')),1,'FAIL control A')
            assert (p/'module').read_text()=='off'
            if fault=='new-mailpit': assert '"down"' in (p/'calls').read_text()
        p, env = self.case()
        proc=subprocess.Popen(['bash',str(self.host),*self.host_args(p,'capture')],env=dict(env,FAULT='block-control'),
                              stdout=subprocess.PIPE,stderr=subprocess.PIPE,text=True,start_new_session=True)
        end=time.monotonic()+5
        while not (p/'control-ready').exists():
            if proc.poll() is not None or time.monotonic()>end:
                os.killpg(proc.pid,signal.SIGKILL); proc.communicate(); raise AssertionError('capture control did not start')
            time.sleep(.02)
        os.killpg(proc.pid,signal.SIGTERM); proc.communicate(timeout=5)
        assert proc.returncode==1 and (p/'module').read_text()=='off', 'signal left module enabled'
        self.count+=1
        # Execute the actual container-side settings append with failing input.
        inner=re.search(r"sh -c '(\n      set -eu\n      settings=.*?)' _ \"\$SETTINGS\"",self.host.read_text(),re.S).group(1)
        for sig in (False,True):
            p, env = self.case(); settings=p/'settings'; settings.write_text('synthetic settings\n'); settings.chmod(0o444)
            (p/'bin/cat').write_text('#!/usr/bin/python3\nimport os,signal,sys\n'+('os.kill(os.getppid(),signal.SIGTERM)\n' if sig else '')+'sys.exit(1)\n'); (p/'bin/cat').chmod(0o700)
            r=self.run(['sh','-c',inner,'_',str(settings)],env)
            assert r.returncode!=0 and settings.stat().st_mode & 0o777==0o444, 'settings mode not restored after failed append'
            self.count+=1
        # Hash read failures in both copies of the function.
        for fault in ('db-fail','file-fail','docker-fail'):
            p, env = self.case()
            r=self.probe(p,dict(env,FAULT=fault),'site_hashes "$C_b"')
            assert r.returncode!=0, 'failed hash read accepted'
            self.count+=1
        # Execute each PHP checksum body with minimal stand-ins for the DB API.
        for source in (self.host,HERE/'drill-refusal.sh'):
            php=source.read_text().split("db=\"$(drush_php \"$1\" <<'PHP'\n",1)[1].split('\nPHP\n',1)[0]
            prelude=r"""<?php
class DrillRows {
  public function fetchCol() { return getenv('DB_CASE') === 'empty' ? [] : ['users']; }
  public function fetchAssoc() { return ['Checksum' => match (getenv('DB_CASE')) { 'null' => NULL, 'bad' => 'not-a-number', default => '123' }]; }
}
class DrillDatabase { public function query($sql) { return new DrillRows(); } }
class Drupal { public static function database() { return new DrillDatabase(); } }
"""
            for case in ('ok','empty','null','bad'):
                p, env=self.case(); program=p/'hash.php'; program.write_text(prelude+php)
                r=self.run(['php',str(program)],dict(env,DB_CASE=case))
                if case=='ok': assert r.returncode==0 and 'DRILL '+hashlib.sha256(b'users 123').hexdigest() in r.stdout
                else: assert r.returncode!=0, 'unavailable database checksum accepted'
                self.count+=1
        # The remote refusal entry point: intended reasons pass; unrelated ones fail.
        for fault, rc, label in [('',0,'both refused, B unchanged'),('unrelated',1,'FAIL refusal case'),('db-fail',1,'FAIL hashes B before'),('file-fail',1,'FAIL hashes B before')]:
            p, env = self.case()
            self.expect(self.run(self.refusal_args(p),dict(env,FAULT=fault)),rc,label)
            assert not list((p/'tmp').iterdir()), 'refusal temporary file survived'
        for flags in (('-x',),('-v',)):
            p, env=self.case(); args=self.refusal_args(p); args[1:1]=flags
            r=self.run(args,env)
            self.expect(r,0,'both refused, B unchanged')
            assert '+ DOCKER=' not in r.stderr and 'offer 1 "$B_UUID"' not in r.stderr, 'refusal tracing stayed enabled'
        p, env = self.case()
        args=self.refusal_args(p); args[args.index('--restore-site')+1]=str(REPO/'scripts/backup/restore-site.sh')
        proc=subprocess.Popen(args,env=dict(env,GPG_BIN=str(p/'bin/gpg'),AWS_BIN=str(p/'bin/aws'),FAULT='block-decrypt',LOCK_DIR=str(p/'lock')),
                              stdout=subprocess.PIPE,stderr=subprocess.PIPE,text=True,start_new_session=True)
        self.wait_ready(p,proc); proc.terminate()
        try: proc.communicate(timeout=5)
        except subprocess.TimeoutExpired:
            os.killpg(proc.pid,signal.SIGKILL); proc.communicate(); raise AssertionError('helper-only TERM did not stop restore')
        assert proc.returncode==1 and not list((p/'tmp').iterdir()) and (p/'agent-killed').exists(), 'helper interruption left private work'
        self.count+=1
        p, env = self.case()
        for opt in ('--set','--a-uuid','--b-name','--b-app','--b-url','--storage','--private-key','--passphrase-file','--restore-site'):
            self.expect(self.run(['bash',str(HERE/'drill-refusal.sh'),opt],env),2,'option needs a value')
        p, env = self.case(); args=self.refusal_args(p); args[args.index('--b-url')+1]='http://'+B+'.example.invalid'
        self.expect(self.run(args,env),1,'FAIL guard url B')
        p, env = self.case(); (p/'storage').write_text('S3_ENDPOINT=http://storage.example.invalid\n')
        self.expect(self.run(self.refusal_args(p),env),1,'FAIL guard storage TLS')
        p, env = self.case(); (p/'storage').write_text('S3_ENDPOINT=http://127.0.0.1:19000\n')
        args=self.refusal_args(p); args[args.index('--b-url')+1]=f'http://{B}.localhost:18080/'
        self.expect(self.run([*args,'--localhost-test'],dict(env,DOCKER_HOST='unix:///throwaway.sock')),0,'both refused, B unchanged')
        calls=(p/'calls').read_text(); assert '--resolve' in calls and '127.0.0.1' in calls
        self.expect(self.run([*args,'--localhost-test'],env),1,'FAIL guard docker transport')

    @staticmethod
    def refusal_args(p):
        return ['bash',str(HERE/'drill-refusal.sh'),'--set',f'prefix/{AU}/sets/set.tar.gpg','--a-uuid',AU,
                '--b-name',B,'--b-app',BA,'--b-url',f'https://{B}.example.invalid/',
                '--storage',str(p/'storage'),'--private-key',str(p/'key'),'--restore-site',str(p/'bin/restore-standin')]


def main():
    parser=argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--mutations',action='store_true')
    parser.add_argument('--cleanup-signals',action='store_true',help='run only second-signal cleanup checks')
    parser.add_argument('--mail-retry',action='store_true',help='run only Mailpit read retry checks')
    parser.add_argument('--real-gpg',action='store_true',help='also requires a usable local gpg-agent')
    parser.add_argument('--in-userns',action='store_true',help=argparse.SUPPRESS)
    args=parser.parse_args()
    if args.real_gpg:
        with tempfile.TemporaryDirectory(prefix='drill-real-gpg-') as d:
            Checks(Path(d)).h4_real()
            print('PASS real GPG roundtrip')
        return
    if not args.in_userns:
        # No root host operation: the only uid 0 is mapped to this invoking user.
        forwarded=[flag for flag,enabled in (('--mutations',args.mutations),('--cleanup-signals',args.cleanup_signals),('--mail-retry',args.mail_retry)) if enabled]
        os.execvp('unshare',['unshare','--user','--map-root-user','--',sys.executable,str(Path(__file__).resolve()),'--in-userns',*forwarded])
    assert os.getuid()==0
    with tempfile.TemporaryDirectory(prefix='drill-shell-check-') as d:
        root=Path(d)
        checks=Checks(root)
        groups=('cleanup_signals',) if args.cleanup_signals else (('mail_retry',) if args.mail_retry else ('h1','h2','h3','h4','mediums','cleanup_signals','mail_retry'))
        for name in groups:
            getattr(checks,name)()
            print(f'PASS {name}',flush=True)
        print(f'PASS {checks.count} shell checks (stand-ins, disposable user namespace)',flush=True)
        if args.mutations:
            mutations=[('H1',HERE/'drill-host.sh',' || fail "passwords file differs from setup"',' || true','h1'),
                       ('H2',HERE/'drill-host.sh','set +xv\n','', 'h2'),
                       ('H3',HERE/'drill-host.sh','ln -T -- "$CONF_TMP" "$f"','mv -f -- "$CONF_TMP" "$f"','h3'),
                       ('H4',REPO/'scripts/backup/backup-lib.sh','trap cleanup_keyring EXIT','trap : EXIT','h4')]
            for label,source,old,new,test in mutations:
                text=source.read_text(); assert text.count(old)==1, (label,'mutation target changed')
                mutant=root/(label+'.sh'); mutant.write_text(text.replace(old,new)); mutant.chmod(0o700)
                # Mutant host is placed beside the real fixtures in a disposable mirror.
                if label!='H4':
                    mirror=root/label/'repo'/'.planning/gtm/package/checks/backup-drill'
                    mirror.mkdir(parents=True)
                    mutant.rename(mirror/'drill-host.sh'); mutant=mirror/'drill-host.sh'
                    example=mirror.parents[4]/'scripts/backup'; example.mkdir(parents=True)
                    shutil.copy(REPO/'scripts/backup/backup.conf.example',example)
                    c=Checks(root,host=mutant)
                else: c=Checks(root,lib=mutant)
                try: getattr(c,test)()
                except AssertionError: print(f'PASS mutation {label}: regression rejects removed protection',flush=True)
                else: raise AssertionError(f'{label} mutation survived')


if __name__=='__main__':
    main()
