---
created: 2026-11-28
title: The AI egress guard's tracer is unavailable on some test runners, so a refused connection there names no process
area: scripts/ci (the guard's tracer script) and the private test mirror's workflow
source: the first mirror run with the tracer, on the three-item cut of 2026-11-28 (12 shards)
severity: not rated (a diagnostic; the guard's own verdict does not depend on it)
gate: none
---

In that run ten of twelve shards print "ai-egress-trace: tracer ready" and count the guard's own self-test connection; two print "ai-egress-trace: tracer unavailable" and count none. The guard was armed and gave its verdict in all twelve ("OK, no AI request was attempted"), and the script is written to go on without the tracer. But on a runner without it, a test that does try to reach an AI provider would be refused and reported without the name of the process that tried, which is what the tracer was added for.

Fix, later: find why the tracer does not start on those runners (the shard logs of that run are the place to look), and either make it start or have the summary say plainly in which shards a failure would carry no process name.
