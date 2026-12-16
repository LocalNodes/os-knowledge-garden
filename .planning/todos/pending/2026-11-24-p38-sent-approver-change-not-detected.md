# A sent but unconfirmed approver change shows the plain nudge (LOW)

From phase 38 (D-03, an accepted gap). `_group_treasury_live_owner_changes()` in `group_treasury.module` drops a change once it has a transaction hash, so between sending and confirmation `ApproverNudge::state()` asks for a second approver again. Phase 38 accepted this because the window is short and the nudge never blocks. Next step: count a sent change as on its way until a snapshot shows it or it fails.
