---
created: 2026-11-11
title: Practice round, then the real fund
area: web3
priority: next-plan
---

# Practice round, then the real fund

**Tom, 2026-11-11 evening:** practice money should read as a good way to start, not as a limitation. What he said (paraphrased): he is thinking it is good practice to have groups practice the flow on a testnet Safe first (which he assumes we cover for them, and he asked whether that is right), maybe with a tour walkthrough, and then deploy their own non-testnet Safe to their chosen network.

## What this means for the product

1. **Practice round.** A new group's fund starts on the test network. Nothing real moves, and the network fees are covered (the relayer pays; test-network fees cost nothing real).
2. **A guided walk-through.** The first time an organizer opens the fund, a short tour takes the group through one whole payment: propose, approve, send, see it in the record. It ends when one practice payment has gone through.
3. **Opening the real fund.** When the group is ready, it opens its own fund on the network it chooses. The practice fund's record stays readable and is clearly marked as practice. Members still pay no fees; the community funds its own sponsor wallet.

## Tom's answers, 2026-11-11 about 21:50 MST

He was asked the three open questions and answered each. His answers are paraphrased; the rest is the orchestrator's reading and recommendation, marked as such.

1. (Withheld from the public copy: a question on legal stance and its answer.) The screen that opens a real fund and the pilot sheet say plainly that LocalNodes cannot move, freeze or recover a group's fund. There has been no outside security review of our modules yet (a launch-gate item), so the first real funds should be told to start small; that sentence is the orchestrator's recommendation and Tom may drop it.

2. **Which networks?** Tom: he assumes we are pretty much bound to whatever networks Safe supports and, probably more important and more limiting, whatever WaaP supports. Orchestrator's addition: also where group votes (Snapshot), the voting-to-payment pieces safe_governance uses, and dollar tokens (USDC) exist, and where a fee is small enough to sponsor. The plan carries a table of candidate networks against those needs, each cell with its source. Recommendation: offer one network at first. Every network offered is one more sponsor wallet to fund and one more path to test.

3. **Who pays to create the real fund?** Tom: simplest is the organizer of the group; more complex is the community fund/relayer, which seems like it would have to be approved by a decision, and which seems more appropriate for pre-funding a group (he put this as a question). He thinks we may want to provide both possibilities. Both stay possible. Orchestrator's proposed shape, for the plan to cost out:
   - **A community's first real fund** has nothing to pay from yet. Proposed: the host's fee service pays this one creation (one per community, capped), as part of setup. On a low-fee network this should be cents; the plan measures it. This is the one piece where the host pays, so it becomes real only on Tom's yes: he said on 11-11 the community, not the LLC, funds the sponsor wallet.
   - **Every later fund** (a new group in a community that already has one): paid from the community's sponsor wallet, and topping that wallet up from the community fund is a decision the members approve. This is Tom's idea of a decision-approved way of pre-funding a group.
   - **An organizer with their own wallet may always pay it themselves.** This is today's code path and stays, for self-hosters and for anyone who prefers it. It is never the only way: a person who signed in by email has an empty wallet.

## Still open

- Tom's yes or no on the host paying the one-time creation of a community's first real fund.
- The one network to start on, after the plan's table.
- What carries over from practice to real (members and approvers yes; balances and history no): to be proposed in the plan.

## Next step

A plan from the Phase 25 lane after its demo seed and demo video: screens for the tour, the "open your real fund" step, what is reused from the existing fund-creation plan (`.planning/research/SPONSORED-FUND-CREATION-PLAN-1111.md`), and what a pilot-grade first cut leaves out. Plan first; no build until it has been read.

The home page already says it in one sentence (Funds section): "Start with practice money, so everyone can try a payment before anything real moves. Open your real fund when the group is ready."
