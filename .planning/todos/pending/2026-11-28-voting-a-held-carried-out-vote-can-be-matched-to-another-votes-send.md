priority: P1 | cluster: money
created: 2026-11-28
title: A vote whose carrying out was held can be marked carried out by another vote's send from the same fund
area: safe_governance 1.0.0-alpha5, ExecutionPipeline::settleHeldExecute() and sending(); ReceiptVerifier::event()
source: the read-only architecture pass over the money modules (28 November); SHOWN BY A RUN on 11-29 (voting 28dc4bc, ~/executor-runs/voting-held-probe/probe-28dc4bc.txt): a native payment and a token payment to the same person for the same amount are marked carried out from another vote's send; a token payment to someone else stays at "sending" with its hold released. It blocks the voting tag.
status: fix on voting hub branch held-carry-out-own-proof (tests 0e67f0d, red on the old code; fix 01774f2): the hold ends only when the module's executedProposalTransactions says this vote's transaction ran and the send read went to the module with this vote's own carry-out call. Suite and two Codex reads running.

How it would happen: vote A's send is made but its answer is lost, so A is held. Vote B is carried out through the same fund and module. The held check looks for the fund's module-success event naming the module, can take B's send as A's, and marks A carried out while A's payee was never paid.
Fix proposed: release a held carrying-out only on proof bound to that vote (its question, the send's hash and the event's index; for a native payment, the transfer itself). Test: two native-payment votes, B's success receipt while A is unresolved, A stays held. Before real money also a case where the receipt disappears (finality).
