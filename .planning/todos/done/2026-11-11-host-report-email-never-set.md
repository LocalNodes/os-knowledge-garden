---
created: 2026-11-11
title: HOST_REPORT_EMAIL is never set on a new site, so a page report sends no mail to the host
area: provisioning
gate: launch
source: orchestrator answer (a) to "23-22: there is no route that removes a healthy test site", 2026-11-11, 23-ORCH-INBOX.md
status: resolved
resolved: 2026-11-11
resolved_by: onboarding pull request #11 (main a9e55ba): NUXT_HOST_REPORT_EMAIL goes into the provision manifest as host_report_email; provision-instance.yml on fresh3 main writes it to the site as HOST_REPORT_EMAIL
---

## Problem

`.github/workflows/provision-instance.yml` never sets `HOST_REPORT_EMAIL`. `docker-compose.yaml:70` only passes `${HOST_REPORT_EMAIL:-}` through. With it empty, the report form logs "No host address is set" (`ReportProblemForm.php:339`) and sends no mail to the host. So on every self-serve site a member's report of a page reaches nobody. The runbook has no command that sets it.

## Solution

Decide where the host address comes from (research Open Question 5 in Phase 23: the organizer's sign-up address, or a LocalNodes address, or both), then set it at provisioning: a workflow input written into the app's environment, or a default in the site's own config from the organizer's account. Add a test that a fresh site has a host address, and a runbook line that checks it.

For the 23-22 dry run the orchestrator sets it by hand on the test site, or the run records "no host mail" as this gap.

Due: before the first real pilot site with imported pages goes to its members.

## Resolution (2026-11-11)

Fixed in onboarding a9e55ba together with the workflow on fresh3 main. One host address for every site, set on Vercel; the runbook ("Before the dry run", item 6, and the Keys table) now says so. Still to do by hand: set NUXT_HOST_REPORT_EMAIL (test inbox for the dry run, the real address before the first real pilot); 23-22 Task 2 step 5 checks the site got it.
