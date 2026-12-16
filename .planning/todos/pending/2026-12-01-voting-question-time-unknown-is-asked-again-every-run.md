priority: P3 | cluster: voting

# Voting: a fee-service answer "question time unknown" is asked again on every scheduled run

From reading, 2026-12-01. Codex twice, LOW; present in voting alpha5. No money moves and no outcome is lost.

When the fee service never stored a question's asking time, its answer route says 409 question_time_unknown. `ExecutionPipeline` (src/Service/ExecutionPipeline.php:399) handles it in the general catch: the step stays "reporting" and is asked again on every run. Fix: name this answer, stop asking, and show the organisers a plain sentence.
