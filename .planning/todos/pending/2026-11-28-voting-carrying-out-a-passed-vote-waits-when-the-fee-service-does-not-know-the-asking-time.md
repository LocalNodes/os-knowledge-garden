---
created: 2026-11-28
title: Carrying out a passed vote waits with a plain line when the fee service does not yet know when the question was asked
area: safe_governance, ExecutionPipeline::safetyCheck (the execute send)
source: the voting module's side of the fee service's fixes (11-28); left out of that job by its card. From reading, not run.
severity: LOW (the lane's own rating, not a reviewer's): wording only; nothing is sent and no money moves
gate: before paying by vote goes on at any site
---

The fee service can answer "asking time not known" to the carry-out call as well as to the answer call, rarely, for an older question whose asking time it has not stored. The reporting step now waits on that answer with "Checking, about 15 minutes."; the last step was left as it is. A person there sees "Something went wrong on our side, and nothing was sent. We'll try again." and the log gets an error line on every run until the fee service takes the call.

To build: the same catch around the carry-out send, with the same window. The line would show under the third step ("Safety check"), and fifteen minutes is not the right promise for an old question, so the sentence for that place needs a yes first.
