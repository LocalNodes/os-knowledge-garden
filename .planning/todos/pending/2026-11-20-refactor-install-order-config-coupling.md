# Refactor after the first pilot is live: install-order-config-coupling

localnodes_platform's install-time code reshapes other modules' config: install order and config coupling are the main risk for a new maintainer.

Measurements and detail: `~/Code/localnodes/lead-handoff/CODE-HEALTH-1120.md`, the code health note measured on hub main `1f7a9bd` on 2026-11-20.

**Marked for a refactor pass after the first pilot is live.** There is no card before then; new work must not make it worse. See the template's rule on install-time config.
