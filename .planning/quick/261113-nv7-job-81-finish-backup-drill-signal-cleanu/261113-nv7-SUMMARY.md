---
status: complete
date: 2026-11-13
branch: lane/p23-drill-scripts
base: 64415aee
---

Job 81: repeated signals no longer interrupt the four cleanup functions. Each removes its EXIT trap and ignores HUP/INT/TERM on entry. The two helpers capture the original exit status before those trap commands and preserve the failure result. Mailpit polling retries a failed read using the supplied one-assignment change.

| Work | Commit | Proof |
|---|---|---|
| Failing-first repeated-signal tests | 064e71e0 | BASELINE-SIGNALS.txt: 11 of 12 fail semantically on unchanged product code; every path fails. Host SIGINT was already a passing control. |
| Four-place HIGH fix | 420f73f5 | GREEN-SIGNALS.txt: all 12 pass (TERM followed by HUP/INT/TERM in each path). Keyrings/private work and host config/temp/resources are removed. |
| Failing-first Mailpit tests | 5b2f127e | BASELINE-MAIL.txt: both transient and persistent failed reads end polling too early. |
| LOW retry fix | 5c876c42 | Transient failure succeeds on read 2; persistent failure exhausts 15 reads, refuses and leaves the module off. |

Full final proof at source head 5c876c42: **101 shell checks** (original 87 + 12 repeated-signal + two Mailpit retry cases), **four HIGH mutations detected**, bash -n on all four changed shell files, ShellCheck clean on both helpers and backup-lib.sh, and restore-site.sh clean with its pre-existing intentional SC2015/SC2016 patterns excluded and source following enabled. Whitespace and unchanged nightly-backup.sh/STATE.md checks pass. No original assertion was removed or loosened.

The deterministic stand-in pauses keyring cleanup in gpgconf; restore/refusal cleanup is then waiting for its tracked descendant. The second signal targets the cleanup owner, not the stand-in. The host case runs the real host guard and cleanup declarations with disposable module/timer/service/conf state, paused at uninstall. Real signals, process waits and filesystem checks are used in a disposable user namespace; no Docker daemon is contacted. Files are examined before the test harness removes scratch data, so harness cleanup cannot make the assertion pass.

DRY-RUN.md records the refreshed five source hashes and points to this task's PROOF.txt. The earlier Job 80 proof remains a historical receipt. No new real-GPG, live-container/site, systemd/provider/SSH or successful application-restore claim is made; the Job 80 sandbox limits remain. M10 stays deferred. SIGKILL and power loss cannot run shell cleanup.

No STATE.md, other lane files or nightly-backup.sh edit, package install, Docker/DDEV invocation or push. The orchestrator explicitly collects this branch and owns the final independent read. Existing dirty inbox/handoff work remains excluded from commits. gsd-quick executed inline under its no-spawn fallback.
