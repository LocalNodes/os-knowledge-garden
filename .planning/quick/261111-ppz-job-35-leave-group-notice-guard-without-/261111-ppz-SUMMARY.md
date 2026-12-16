---
status: incomplete
---

# Job 35 build; runtime pending

2026-11-11. No age limit for departure markers. Removed RETENTION_SECONDS, purgeExpired and its sole cron hook. Existing stored timestamps remain compatible; clearDeparture on membership insert still clears only the matching marker. No purge is retained in this pilot implementation.

Content exemption: current manage all groups or bypass node access permission. Checked on 2026-11-11 against installed Open Social entity_access_by_field/src/EntityAccessHelper.php:135 and Drupal core/modules/node/src/NodeAccessControlHandler.php:95. These bypass group-only content restrictions; view group only grants the group's page. No role-name check. Preserve manager digest rows at removal as well as allowing queued/digest delivery, while recording the departure for later permission loss.

Tests first: old-marker refusal and both content bypass cases fail on the original guard. Changed kernel removal cases retain queue snapshots, add nine-day queued/digest checks, and still prove rejoin clears the marker. New real-entity kernel fixture gives an outsider view group but no private content access, then checks ordinary leaver denial, former/never-member report-notice manager allowance, stored-manager digest preservation, lost-permission denial and rejoin. Two data sets exercise Open Social/Drupal content bypasses. The small stored-activity fixture adds a recipient-group field; its permission provider declares manage all groups without requiring full Open Social. Report activity input is modeled at the guard boundary; actual report email delivery is not an SMTP receipt.

Focused local units and PHP syntax pass; full local units and platform-kernel are pending at commit time. Kernel SQL cannot run locally (no PDO driver). Runtime source will stay committed while runner executes. No mail text/template, queue, lock, entrypoint, upstream, package, Docker/DDEV or real .env changes. The independent review stays with Claude.


Runtime follow-up, 2026-11-11: local platform unit directory passes 391 tests / 5,228 assertions. First kernel request 20261112T013607Z ended exit 2: 303 tests / 6,308 assertions, two setup errors in the new access fixture. FieldStorageConfig programmatic settings require a group => label map, not the serialized value/label list; corrected that one fixture line. Core ListStringItem::storageSettingsToConfigData now produces the declared value/label schema shape in a direct no-database check. Production source is unchanged from the first request; the nine-day kernel cases had no errors. Corrected-head kernel rerun pending.
