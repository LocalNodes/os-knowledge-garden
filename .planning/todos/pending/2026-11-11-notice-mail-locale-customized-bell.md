---
created: 2026-11-11
title: Verify notice-mail policy does not customize translated bell paragraphs
area: platform
gate: launch
source: Claude review of Job 18 at d2db2f58, orchestrator inbox 2026-11-11 about 15:57 MST
---

The independent reviewer traced a possible locale interaction, not a reproduced failure: if another language is installed before localnodes_platform, or an administrator edits a translation in the UI, saving its message-template override may be recorded by locale as a customized translation. On a later locale refresh, background_process_finished's bell paragraph could pick up the neutral email paragraph.

The invited pilot is English. This is a launch gate for other languages, not a change to make in the current Job 18 fix round. Source: `.planning/workstreams/v4/phases/25.3-group-templates/25.3-ORCH-INBOX.md`, orchestrator entry of 2026-11-11 about 15:57 MST. Runtime status: UNVERIFIED; the 48-case real-site acceptance record was English and does not clear this concern.

Before enabling another language: use a disposable site to test both installation orders and a UI translation edit followed by a locale refresh. Compare rendered bell paragraphs 0/1 and email paragraph 2 for all classified templates, with an explicit background_process_finished case. Confirm translated bells remain intact and the neutral email fallback stays separate. Record actual locale customization state and runtime results; fix only what the reproduction establishes.
