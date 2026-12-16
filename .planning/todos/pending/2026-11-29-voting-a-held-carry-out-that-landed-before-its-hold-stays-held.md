priority: P2 | cluster: money

# Voting: a held carry-out whose payment landed before the hold was written stays held

From both Codex reads of voting 01774f2 (both "Verdict: Ready"; worktree p441-setup-leak-run `.chief-reviews/voting-held-proof-codex-first.md` and `-second-pass.md`). MEDIUM, pre-existing, shown by an in-memory run in both reads; "unlikely".

How it happens: the fee service sends the carry-out, it lands, its answer is lost, and another block comes before the site writes the hold. The hold records the latest block after the send, and the search for the fund's module successes starts there, so it never sees the payment's block. The module says the vote ran, but no send of its own is found: the vote stays at the safety check with the longer-wait note and the organizers' alert. The money did go out; nothing is sent again.

Fix proposed: read the search start before asking for the send (keep it with the hold), and for holds already written search a bounded stretch further back. Keep both proofs (the module's own record and this vote's own call).

Also from the reads (LOW): the test fixture ignores the asked block range and every send goes to the module, so dropping the destination check, or comparing the payment without the vote's id while the module flag is TRUE, is not caught; a carry-out through another entry point (executeProposal, a forwarding contract) stays held (the fee service doesn't send that way); the class summary of ExecutionPipeline (about line 91) still describes the old rule.
