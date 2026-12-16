# LAUNCH GATE: the site's log holds nothing written inside a members-only group

Rating: HIGH from a reviewer (Gemini), a privacy finding, from reading, no run. Kept at its rating.
The rule: messages the site writes to its log carry no name, label or question from a members-only group (group names, membership labels, quick-poll questions included); the log reads the same whether a group is members-only or not.
Who reaches it: only a person who may read the site's log, which is the administrator role. An ordinary member, a signed-out visitor: none of them. So under the rule of 2026-11-28 (findings only site-wide staff can reach are launch-gate items) it blocks no pilot cut or release.
Where: the platform module's log writer (published, on sites).
Before launch: a test per channel the review names (groups, polls, the label and poll placeholders), then the fix in the platform module's log writer, two reads. Also decide with the administrator role's fixed list whether that role reads the log at all.
The review: lead-handoff/chief/reviews/site-release-1126c-a9e25648d-part3of3-gemini.md (HIGH 1).
