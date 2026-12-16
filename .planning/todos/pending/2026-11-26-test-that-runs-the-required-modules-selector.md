---
created: 2026-11-26
title: No test runs the PHP that picks the modules a redeploy turns on
area: docker/entrypoint.sh (`REQUIRED_OFF_PHP`), scripts/ops/tests/install-resume.test.sh
source: Codex read of the redeploy fix, 11-26 night (LOW)
severity: LOW (test gap)
gate: none
---

The ops test uses a stand-in for drush, so the PHP that lists "off, but required by one of our installed modules" is only run in the local proof (`lead-handoff/cut-walks/1125g-fix/redeploy-proof/`). Add a test that executes that PHP against a real module list (a kernel test or a container check): it returns exactly the missing required modules, nothing outside our modules' requirements, and nothing when all are on.
