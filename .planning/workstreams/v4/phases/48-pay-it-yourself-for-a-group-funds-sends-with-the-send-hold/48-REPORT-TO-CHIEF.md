# Report to the chief: pay it yourself everywhere (task task_39e220ac0966)

**Ref:** hub `fresh3.git`, branch `plans-pay-it-yourself-everywhere`. The tip is in the worker_done message; at this report's writing it is the commit after 5974715f.

**Commits:**
- `a7e4f8ac`: register F41. The owner's words are quoted; the chief's reading is marked, not as his words. F37 is marked un-parked by F41.
- `477fab87`: research, `.planning/research/pay-it-yourself-everywhere.md`.
- `8d7c89c9`: phase 48 plans.
- `bc0bb906`: the fix round.
- `8dd29d65`: the bounded round.
- `db071fbd`: the review log.
- `5974715f`: research and plans updated after both reads; a todo; F41's wording.

No build, no run, no network. Every code claim is from reading and is marked file:line or unknown.

## Ten plain lines for the owner

1. Today, if the community's fee service stops answering or runs out of money, a group's payment is stuck. People are only offered to pay the fee themselves when the fee service has clearly said "not covered", and a fee service that is down never says that.
2. When the fee service is down, the site keeps believing it covers the group, so Send keeps saying "try again in a few minutes", for as long as it is down.
3. Voting is worse: every voting step on the public record is sent only by the fee service, and while it can't be read, new proposals are paused in every voting group.
4. The plan does this in your order: a group's own payments first, then carrying out a vote's result, then voting set-up, the name and role changes.
5. For payments, Send still tries the community first. If the community answers "can't pay", "limit reached" or "can't be reached", the approvers and the person being paid can cover the fee from their own wallet on the same page. Ordinary members are never asked.
6. Two sends of the same payment can never both go out: every send is written down first, and a later one waits until the public record settles the earlier one.
7. If a send is lost in between (the fee service may or may not have sent it), an organizer has one way out: a do-nothing payment at that number. It costs one fee at most and never pays anyone twice.
8. Paying yourself needs a little coin in your own wallet for the fee. If the wallet refuses, the plan asks the lead whether the site may simply free the payment again (my recommendation).
9. For a vote's result, whoever reports it puts up a small deposit (0.001 of the network's coin by default) and takes it back once the result is final. The site will remind them.
10. Without the fee module at all, voting will still work, and each step is paid by the person who does it. That is the third piece, and it ships as the voting module's next version.

## Questions for the laptop lead

**Answered 11-26 (all twelve; register F42 to F53).** The answers are in the research, in the plans, and in `44-PLAN-EDITS-FOR-Q1.md` for phase 44.

Full text, options and recommendations are in the research document under "Open questions".

- **Q1. When is "down" definite enough to offer paying yourself?** Recommend (a): only from the fee service's answer to an actual send. When the status can't be checked, Send asks the fee service instead of refusing. This widens F39/F37 Q5 and touches F35. The chief must update 44-05:63, 44-12:206-209 and 44-10 G43-G45.
- **Q2. "Maybe sent" behind the gateway.** Recommend strict now (the do-nothing payment); later, ask the fee service whether it sent anything (unknown if possible).
- **Q3. Wording.** Working text: "The community's fee account isn't answering right now. You can cover the fee yourself and send it." and "… has run out for now. …"
- **Q4. Who is offered.** Recommend F40 (approvers and the person being paid) over 44.2-03's "members and approvers".
- **Q5. The voting module without the fee module.** Recommend that every step offers the person's own wallet.
- **Q6. Proposals paused while the fee service can't be read.** Recommend using the last address the fee service gave, and pausing only when it was never read.
- **Q7. The deposit for reporting a vote's result.** Recommend that the organizer who reports puts it up and takes it back.
- **Q8. Wrong results while the fee service is down.** Recommend accepting it now and saying so in "How this works"; an organizer's own challenge comes later.
- **Q9. A new site while the fee service is down** fails its sign-up. Recommend keeping that now.
- **Q10. A wallet refuses after the site said "may send".** Recommend (c): the same browser may report "refused, nothing sent" with its attempt id, which frees the number (at most one fee if it lies), and the page says paying yourself needs a little coin. Found after both reads; **Codex has not read this addition.**
- **Q11. The do-nothing replacement always offers paying yourself,** whatever the status. This goes past F35. Recommend yes, for that replacement only.
- **Q12. A missing or broken covering setting** now asks the fee service. Recommend yes.

## Screens that need a canvas (none drawn)

| Item | Screen | Approved canvas screen it changes |
|---|---|---|
| 1 | The fee service can't be reached or has run out: the cause line and "Cover the fee yourself" | 15 (later also 17b and 21a) |
| 2 | The payment while an earlier send is being settled, with the link "The earlier send didn't go out" | 15 |
| 3 | The way-out confirm page | none |
| 3b | The do-nothing replacement's page | none (17b and 21a pattern) |
| 4 | Vote result: start it yourself | 7b |
| 5 | Vote result: report it yourself, with a deposit | 7b |
| 6 | Take your deposit back | none |
| 7 | Voting set-up: send it yourself | none |
| 8 | The name in two steps | none |
| 9 | Role changes: send them yourself | none |
| 10 | Proposals paused while the fee service can't be read | none |

Phase 48 needs items 1, 2, 3 and 3b. Its plans stop at a checkpoint before any of them is built.

## Verdict lines (as returned)

- Codex plan read at `8d7c89c9`: "Verdict: 3 HIGH", plus MEDIUM 4-7 and LOW 8-10 (`.chief-reviews/p48-plan-codex-read.md`).
- One fix round: all ten findings addressed at `bc0bb906`.
- Codex second pass at `bc0bb906`, in a fresh session with the brief unchanged except the commit: "Verdict: 2 HIGH", plus MEDIUM 3-6 and LOW 7 (`.chief-reviews/p48-plan-codex-second-pass.md`). Both HIGH are in the strict way-out's recovery: the replacement needed its own-wallet route, and every sibling check needed to know the replaced original.
- One bounded round with a hard exit, at `8dd29d65`, under the laptop lead's standing leave for second-pass HIGH on unbuilt plans (11-25). It was checked by a Codex **scoped confirm only, not a fresh read**: "Verdict: all fixed" (`.chief-reviews/p48-plan-scoped-confirm.md`).
- The changes after that (Q10 to Q12 in 48-06 Task 1, the walk leg for an empty wallet, and the STOP list) have **not been read by Codex**.
- The Gemini read is owed (money change): `/home/dev/orca/workspaces/fresh3-orca/plans-pay-it-yourself/.chief-reviews/p48-plan-gemini-prompt.md`. The `.chief-reviews` folder is ignored by git and is not on the hub.
- All files above are in that worktree's `.chief-reviews/`.

## For the chief (STOP list, research and 48-CONTEXT)

- Who builds the send hold: phase 39's lane or phase 48.
- The 44 binds on the offer (44-05:63, 44-12:206-209, 44-10 G43-G45, 44-12 Task 3).
- 44.2-03's audience and data stripping, and 44-11/44-12's signer-only routes, against F40.
- **F40 is a gate for 48-06.** It is being built by the accounts lane on the 44.2 hub branch (correction from the chief, 11-26).
- The merge order of the SSA lines (`p44-2-members-and-approvers`, `vfr-p39-offer-returns`, `vfr-p39-attempt-record`).
- **Privacy, HIGH (Codex's rating, unverified):** a site administrator outside the group can read a group payment's data on every current ref. Todo: `2026-11-26-site-administrator-outside-group-reads-payment-data.md`.

## Gaps, said plainly

- The planning flow was done inline by one session, with no planner or checker subagents (the task forbids helpers). Phase 48 has CONTEXT, seven PLANs, this report and `.continue-here.md`. It has no separate RESEARCH, PATTERNS or VALIDATION file: the research document stands in for RESEARCH, and each plan carries its own tests.
- ROADMAP and STATE have no phase 48 entry; that is left to the chief's merge.
- Not read:
  - SSA `vfr-p39-own-wallet-removal` (its later state is on `vfr-p39-offer-returns`);
  - SG and GT `wallet-step` (an old line from 11-12, before the attempt record);
  - the full Codex reads of the 39 send-hold plans (I read the scoped confirm and the index's tables).
- Part 2 (a vote's result) and part 3 (set-up, the name, roles, the voting module without the fee module) are sized in the research, not planned.
