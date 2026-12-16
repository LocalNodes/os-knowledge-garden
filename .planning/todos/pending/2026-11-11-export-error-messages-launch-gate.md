---
created: 2026-11-11
title: "Export: two error-message paths can still carry a secret (Codex, after the fixed exit)"
area: launch
source: "22.2 export job, ruling 2 (fixed exit); Codex review of d6be3958"
---

Launch-gate todo. Codex reviewed the stderr fix (`d6be3958`, branch `export-restore`) and found two more ways a secret can reach the export's error message. The orchestrator's ruling set a fixed exit, so they are filed here, not fixed in that branch. The archive itself is not affected; only the message the host sees in the terminal or log.

1. **Program name from a command line** (`SiteExporter::toolFailed()`, used by the `ProcessFailedException` catch in `export()`). The regex stops at the first space, so a command whose path holds a space and a secret, such as `'/srv/seeded-key-123456 build/vendor/bin/drush' ...`, gives `seeded-key-123456` as the program name, and that path skips the `[secret]` replacement. `d6be3958` itself opened this path: before it, a failed dumper's message went through the `[secret]` replacement. Fix: a fixed label (for example "the database dump" for the dumper, the literal program for `run()`), never text parsed from the command line.
2. **Timeouts** (`run()` and the dumper). `ProcessTimedOutException` is not a `ProcessFailedException`, so it falls through to the generic catch, and Symfony's message holds the whole command line. A secret with an apostrophe in the destination path is shell-escaped as `'\''`, a form `scanForms()` does not cover. Fix: catch `ProcessTimedOutException` (or any Symfony process exception) and give the same fixed "<label> timed out" message.

Test for each, written RED first, in `SiteExportTest`. Both need a secret inside the install path or the archive's destination path. Our image installs at `/var/www/html` and writes to `/var/www/html/exports`, so we expect neither in the invited pilot; that is reasoning, not a test.
