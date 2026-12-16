---
created: 2026-11-28
title: The mirror's workflow still traces the guard's old address
area: CI, the mirror's workflow (the overlay's .github/workflows/suite.yml); nothing in this repository
source: the guard's move of 2026-11-28 (scripts/ci/ai-egress-guard.sh, scripts/ci/ai-egress-trace.sh)
severity: LOW (not rated by a reviewer); only the naming of a failure is lost, passing runs are unaffected
---

The AI egress guard now listens on 127.83.19.7. The mirror's workflow still carries its own tracer step, "Trace guard connections and their parents", written into the workflow file and fixed on 127.0.0.2. That step still reports "ready" but watches an address the guard no longer uses, so a guard failure on the mirror names no process, and the guard's own report says "no connect-time trace was taken" because the mirror's tracer writes into out/diag and not where the guard looks.

To do in the overlay:

- replace the inline tracer step by one line, `bash scripts/ci/ai-egress-trace.sh start`, kept before "Arm the AI egress guard" and kept `continue-on-error`;
- after "Check the AI egress guard" add a step with `if: always()` and `continue-on-error` that runs `bash scripts/ci/ai-egress-trace.sh stop`; drop the old stop call in "Collect egress-guard and web-server logs";
- to keep the files in the shard's artifact, copy /tmp/ai-egress-trace into out/diag in that collect step (it holds process names, pids, addresses and ports only);
- arming now takes about three seconds longer in every shard, and on a runner whose own service uses the guard's address arming fails at once with its own message; a re-run of that one job is still the way out.

Done on 2026-11-28 in the overlay folder on the desktop: the four points above and nothing else (10 added lines, 180 removed, all of them the inline tracer), one review read with nothing found. Still to show, and only a mirror run can: the tracer attaches there ("ai-egress-trace: tracer ready"), the shard's artifact holds out/diag/ai-egress-trace, and arming is quiet on the new address. The mirror run must be made from a ref that already has the guard's move, because the two scripts come from the snapshot; on an older ref both tracer steps fail harmlessly and the old guard still uses 127.0.0.2. Left as it was: the two tracer steps have no time limit of their own (the public workflows give theirs three minutes).
