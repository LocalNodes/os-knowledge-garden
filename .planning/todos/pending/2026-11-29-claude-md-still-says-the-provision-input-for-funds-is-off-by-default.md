priority: P3 | cluster: docs
created: 2026-11-29
title: The repository's CLAUDE.md still says the provisioning workflow's funds input is off by default, or practice
source: the review gate of the provisioning workflow's funds input (Codex, first pass, review ref e6cffba3f). Rating as given by the reviewer: LOW, from reading, no run. The second pass raised no finding and named the same line as outside the reviewed diff.

How it would happen, as the reviewer gave it: `CLAUDE.md` line 52 still says the `web3` input is "`off` by default, or `practice`". The input is now `auto`, `off` or `practice`, default `auto`; auto is practice for a manual demo run and off for a sign-up run. A maintainer who follows the old line could start a manual demo run without the input, expect funds off, and get practice funds plus a new relayer key and token for that site. Each such run is test-network only.

Reviewer's fix: update the documentation to describe `auto` and to say that a funds-off demo needs an explicit `off`.

Not fixed in the plan: the lead's instruction was that CLAUDE.md is not edited by the executor; the lead decides that line. The summary of plan 60-09 carries the exact current sentence and a proposed replacement.

Other lines that read stale after the change (named, none edited):
- `html/modules/custom/localnodes_demo_packs/README.md` line 43 says `WEB3_ENABLED` is `false` on the first four pack sites; a manual run of a pack that leaves the input out now gets practice funds, so those four need `off` given explicitly.
- `CLAUDE.md` line 57 says manual runs and demos are not checked by the entrypoint's web3 check; demos now get funds by default, so a demo site with funds on is still not checked.
