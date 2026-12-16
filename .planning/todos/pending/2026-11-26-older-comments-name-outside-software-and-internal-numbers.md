# Older comments in the platform module still say what other software does, and carry internal numbers (LOW)

Found by the read of the wording round for the cut of 2026-11-26 (`lead-handoff/chief/reviews/cut-wording-rule-only-codex.md`, 'VERDICT: FINDINGS — HIGH: 0, MEDIUM: 0, LOW: 2'). Both are on lines published in earlier cuts, not on lines that cut added, so they were left for their own small change.

1. `localnodes_platform.install` (near lines 64-68, 184, 430-435) and `localnodes_platform.info.yml` (lines 9-12): comments describe what Open Social does without our setting. The rule for public text: state our rule only.
2. `localnodes_platform.info.yml` (lines 9, 22, 36, 38, 45) and `localnodes_platform.install` (near 507): planning numbers and internal row names in comments.
3. The same work names as were cleaned in the Cryptorado fixture are in the other packs' `walk.yml` fixtures (`owner:` values).

A wording-only commit (comments and fixture words, no code line), proved as the wording round was: the diff, lint, the touched tests, one scoped read. Rides any later cut.
