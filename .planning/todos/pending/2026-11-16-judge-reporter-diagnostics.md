# Live governance test: leftovers from the outside reads of 2026-11-16 (launch grade)

Reads: `~/orch/pn-codex.md`, `pn2-codex.md`, `pn3-codex.md` on desktop-dev.

1. A failed navigation (its URL carries a public address) and the batch assertion still put raw diagnostics into reporter step events. The public log is safe today only because the list reporter prints `test.step` categories alone and no artifacts are uploaded. If a reporter or an artifact upload is ever added to `governance-judge.yml`, first replace these with an evaluate-based navigation check and a polled attribute read.
2. `secret-scan-reporter.ts`: hit labels keep `test.title` and attachment names (could echo the stand-in secret); a secret split across two stdout chunks is missed. Use fixed location labels and keep a short overlap per stream.
3. Publish capture (`~/orch/pc-codex.md`): MEDIUM, `governance-judge.e2e.ts:588` parses the whole publish response with no size budget; LOW, the watcher accepts any POST ending `/votes/publish` and is never removed (correlate the request, remove the listener in `finally`); LOW, `publish-capture.test.ts` accepts any snake-case word as fixed and never tests the stdout call (assert exact enum membership and the sink).
