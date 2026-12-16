# LAUNCH GATE: the record that ties a members-only group to its fund is for the group's members only, site staff included

Rating: HIGH from a reviewer (Codex, second pass), a privacy finding, kept at its rating. Shown by a run on 2026-11-26.
The rule: nobody outside a members-only group learns which fund it uses, on any page, list or data answer; this holds for the site's administrator, site manager and content manager too.
Who reaches it today: only a person with one of those three site-wide staff roles who is not a member of the group. An approver who is not a member, a signed-in non-member, a person who left, a signed-out visitor: none of them. So under the rule of 2026-11-28 (staff-only findings are launch-gate items) it blocks no pilot cut or release.
It also needs the site's JSON:API module to be on, which published sites do not have.
Before launch: tests first for that data answer, the fix in the fund module, two reads.
The reviews and the run's lines stay with the accounts lane's review files (not here).

Added 2026-11-28 (triage of the Gemini reads, row 3): the same rule covers the page for making a shared account; HIGH from a reviewer (Gemini), a privacy finding, from reading, no run; only a site administrator outside the group reaches it (accounts release 1.0.0-alpha12, not on sites), so it is launch gate like the rest of this file.
Before launch, with the fix above: that page leaves out any fund the person opening it may not read, also when the hiding rule cannot answer; review lead-handoff/chief/reviews/accounts-alpha12-members-only-group-funds-gemini.md (HIGH 2).

Added 2026-11-28 (owner's direction, register A11-1128): this is a prerequisite of switching the site's JSON:API on, not only a launch-gate item.
