---
created: 2026-11-11
title: The data-tier status row reads "not set up" when the AI key was stored through the Keys screen
area: self-host
grade: LAUNCH
source: orchestrator's real-site check of the first-run fixes, 2026-11-11
---

The status report's "Gemini data tier" row decides "the assistant is not set up" from the environment variable. A site whose key was saved through the Keys screen, with no environment variable, would show that information line although the assistant works, and would not show the paid-key warning it should. Hosted sites and the setup script both use the environment variable, so no first pilot is affected.

Fix: read the key the way the provider does (the key repository), not the environment alone. Test: a key stored in the repository with no environment variable shows the declared-tier row, not "not set up".
