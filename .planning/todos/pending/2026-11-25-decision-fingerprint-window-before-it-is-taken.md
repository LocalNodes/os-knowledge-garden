---
created: 2026-11-25
source: phase 40, plan 40-11's threat table, row T-40-66; the laptop lead's ruling of 2026-11-25: accepted for the pilot, to be looked at again before any real community; text from the phase 40 lead, filed by the chief
area: localnodes_web3, a decision's public fingerprint (phase 40)
severity: accepted for the pilot (laptop lead's ruling, not the owner's words)
gate: launch gate. Looked at again before any real community uses decisions with a public fingerprint.
---

# Todo: the window before a decision's fingerprint is taken

1. **What:** a decision's public fingerprint is not taken when it closes but a little later, once it has settled and every member's confirmation step has finished.
2. **How long:** at least two minutes (`AnchorRunner::SETTLE_SECONDS`), then until the next scheduled run picks it up. A decision still without a fingerprint after an hour is logged once (`HELD_AFTER_SECONDS`).
3. **What someone could do:** a person who can write to the site's database (a host, or a site administrator with that access) could change an answer, a reason, or who was on the list during that window. The fingerprint would then cover the changed version.
4. **What a member can already see:** a member who confirmed their answer finds the change in their own receipt check ("your signed answer differs"). An unconfirmed answer, someone else's answer and the member list are not visible to them.
5. **What would close it:** take the fingerprint at the moment of close, at every way a round closes (an answer, the deadline sweep, the facilitator); or require every answer to be confirmed; and publish the list of who may answer when the decision opens (the phase 25 todo on the list at opening, T-40-65).

Not built, not run. The setting that turns fingerprints on is on at no site.
