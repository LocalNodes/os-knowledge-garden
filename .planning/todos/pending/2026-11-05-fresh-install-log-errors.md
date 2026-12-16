---
created: 2026-11-05
title: Two error groups in every fresh-install log (sendmail before the SMTP transport; social_demo missing post uuids)
area: ops
resolves_phase: 20
files:
  - docker/entrypoint.sh
  - html/modules/custom/localnodes_platform/localnodes_platform.install
  - .planning/workstreams/v4/phases/20-production-baseline/OPS-DIAGNOSIS.md
---

## Problem

Every fresh install since at least 4cf880a (Cascadia 2026-11-05T01:29Z, Boulder 07:56Z, Cascadia again 08:49Z) logs two groups of errors. The install still completes and the smoke checks pass, so neither one is blocking today.

1. **sendmail before the SMTP transport.** Early in the install, a mail is attempted through PHP's default sendmail. That happens before `localnodes_platform_install()` creates the Resend `smtp` transport and makes it the default, and the image has no sendmail, so the send fails. Which mail it is has not been confirmed. Likely candidates: site:install's own notification, or an Open Social install-time mail.
2. **social_demo "Entity post with uuid ... doesn't exists" ×5.** The demo content loader creates something that references five post uuids that do not exist (yet) when it runs. This is either a load-order problem between the demo yml files or a dangling reference in the demo content.

Evidence: OPS-DIAGNOSIS section 8, Boulder install row (2026-11-05T07:50:01Z). The row notes that the same lines appear on Cascadia's 4cf880a install.

## Solution

- **Mail:** find the mail that is sent before the transport exists. Then either stop it from sending during install (for example a mail-off flag during site:install), or configure the transport before that point. Fix it at the source: the module install hook or the profile, not `drush config:set` in the entrypoint.
- **social_demo:** find the five references (the uuid is in the log line) and fix either the order or the reference in the demo content yml.
- **Check:** a fresh install on staging should log neither group.

## Update 2026-11-11 (todo triage)

The demo load-order part (comments loaded before posts) is tracked in `2026-11-11-boulder-loader-comments-before-posts.md`. What stays here is the install-time mail error.
