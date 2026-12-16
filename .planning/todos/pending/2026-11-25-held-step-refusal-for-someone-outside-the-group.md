---
created: 2026-11-25
source: the builder's notes at the end of plan 44.1-01 (hub main 52827ae4); laptop lead, 11-25: a todo for both, no wording now
area: localnodes_web3, the send guard for a members-only group's held steps (FundSendLock)
severity: low (wording and a test's reach; nothing is shown to anyone)
gate: none; with the next change to this guard
---

# Todo: the refusal a held step gives someone who cannot see the group

1. **Wording.** A caller who cannot see the group and asks to send a held role or set-up step is refused with the payment module's own busy sentence: "Another payment from this fund is still being sent. Try again once it's done." That is untrue there: nothing is being sent, the step waits because the group is members-only. The sentence reaches only someone who cannot see the group, and it names nothing. A truer plain line that still names no group is the laptop lead's to word.

2. **The test's outsider.** The test that pins this uses a plain site user and calls the routed controller. The payment module's own access check, which lets a real fund approver who is not a member through, is not exercised. Add a test through the full request with such an approver: the generic refusal, nothing sent.

## Added 11-25: publishing from a fund that a members-only group also uses (laptop lead: to this todo, no round)

Source: Codex's one read of branch p441-publish-reads-the-fund (`.chief-reviews/p441-publish-reads-the-fund-codex.md` in the p441-01-members-only-refusal worktree), "VERDICT: changes needed", one MEDIUM, reproduced by the reviewer.

1. MEDIUM: a publisher who cannot see the fund's other, members-only group gets the publish route's busy answer (same status, body and headers) in about 0.003 s, where a truly busy fund answers after about 5 s. Timing tells the two apart. Not acted on. The voting module's own publish gives the same answer fast when it cannot read the network, and no screen was shown to link two groups to one fund (the Group module's add-existing route lets an administrator's site role reach its form; whether it completes is unverified).
2. Wording: that publisher reads "We couldn't publish the proposal right now. Your draft is saved. Try publishing again in a minute." for as long as the other group stays members-only. It is untrue for them and needs a sentence that is true without naming the other group.
3. Noted by the reviewer from reading, outside that change: set-up (`SetupApprovalLock.php:117`) gives the group sentence without a check of who can see the group.

## Added 11-25: a fund shared by more than one group (register F38)

A payment from a fund that more than one group holds is refused with "Propose a decision instead." For such a fund that is not true: a decision will not help. It needs a true sentence when the rule for shared funds is made (the work on kinds of group). No screen makes such a fund today.
