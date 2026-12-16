---
created: 2026-11-11
source: Codex review of the item-5 public-wording scrub (25-28), LAUNCH finding, pre-existing
area: social_ai_indexing (22.1/22.2 code)
gate: LAUNCH (not this publish)
closed: 2026-11-11
closed_note: "Done by building the feature: a community can rename the assistant (AssistantName, AssistantNameTest); the comment is now true; see TRIAGE-1111.md row 45."
---

# AssistantName's docblock says communities can rename the assistant

`html/modules/custom/social_ai_indexing/src/Service/AssistantName.php:12` says "Each community can rename the assistant", but both label methods return constants; there is no setting. Either make the docblock say the name is fixed for now, or build the rename (with its own plan). The scrub kept the sentence as it was; it did not introduce it. The owning lane (22.x) decides which.
