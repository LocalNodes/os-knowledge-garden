# AI egress guard: one runner's own resolver tripped it

Mirror run 43932816820, job k0: the guard counted 573 connections, all from the runner's system process `dns-resolver` (parent systemd), one a second from the moment the guard was armed; no PHP process, no host name. Other jobs on the same image showed 0. Evidence: artifact `shard-k0`, `diag/sink-processes.log`; local control in `~/executor-runs/22.2/egress/` on the desktop.

Handled by re-running that one job. To do in the CI overlay, without weakening the count rule:
- before arming, log what the resolver uses (`resolvectl status`, its unit, `ss -tnp`);
- if the guard's loopback sink address is in there, move the sink to a loopback address nothing else uses.

Not taken: ignoring connections attributed to that service.

- 11-28: the guard moved to 127.83.19.7, listens three seconds before any test, and the public workflows trace who connects (scripts/ci/ai-egress-trace.sh). Still to be shown on a real runner, by the next public pull requests: that nothing there connects to the new address ("ai-egress-guard: armed" and "OK, no AI request was attempted" in both gate jobs); that the tracer attaches ("ai-egress-trace: tracer ready"; "unavailable" means the process is still not named); and, from "What the tracer saw", whether a runner service still connects to 127.0.0.2 and which one. Close this todo after one run where a runner knocks on 127.0.0.2 and the guard stays green, or after two weeks of pull requests with no arming failure.
