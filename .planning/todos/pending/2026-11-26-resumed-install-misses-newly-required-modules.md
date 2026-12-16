---
created: 2026-11-26
title: A resumed first install can miss modules our modules newly require
area: docker/entrypoint.sh (the path that resumes an interrupted install)
source: the redeploy fix's report and Codex read, 11-26 night; laptop lead: "Interrupted-install resume: todo, not in this cut."
severity: MEDIUM (a page set missing after a rare interrupted install; no data or money)
gate: none; before sign-up sites are offered to people outside the pilot
---

The redeploy path now names the modules our installed modules require and reads the list back, because drush reports a newly required module as installed when it is not (draft issue: `patches/issues/drush-enable-reports-dependencies-not-installed.md`). The path that resumes an interrupted first install still enables modules by naming only the parent, so it has the same gap. Call the same step there, with the same read-back and loud lines, and add a case to `scripts/ops/tests/install-resume.test.sh`.
