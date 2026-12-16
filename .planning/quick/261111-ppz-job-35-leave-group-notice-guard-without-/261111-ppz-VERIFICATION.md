---
status: human_needed
---

# Job 35 verification

2026-11-11. Build-lane evidence only; independent review and runtime pending.

- Age-based allowance and purge removed; legacy timestamp-valued markers remain recognized regardless of age.
- Exemption follows current Open Social/Drupal content bypass permissions, not a visible group page or role label.
- Manager removal records departure but preserves stored digest rows. Send/digest guards recheck current permissions; rejoin clears the marker.
- Failing unit cases were observed before source edits. Focused units, PHP syntax and scoped whitespace pass.
- Both actual membership deletion paths now include a nine-day time jump before queued notice/digest guards, then rejoin. New kernel case uses real users/roles/group/node/activity and the installed content visibility access hook.
- Kernel setup reads module/schema providers explicitly. No entity-interface mocks. No live network or mail transport claim.
- Full platform-kernel and local platform-unit outcome will be recorded in the inbox after the runner handoff. No product changes while runner reads this head.


Runtime follow-up, 2026-11-11: local platform unit directory passes 391 tests / 5,228 assertions. First kernel request 20261112T013607Z ended exit 2: 303 tests / 6,308 assertions, two setup errors in the new access fixture. FieldStorageConfig programmatic settings require a group => label map, not the serialized value/label list; corrected that one fixture line. Core ListStringItem::storageSettingsToConfigData now produces the declared value/label schema shape in a direct no-database check. Production source is unchanged from the first request; the nine-day kernel cases had no errors. Corrected-head kernel rerun pending.
