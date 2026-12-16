# The words for a house's rules

Housing co-op template · 2026-11-12 · Jobs 51 and 55. Words only, for the canvas lane to place. No product screen, configuration or code was changed.

**Confirmed default:** at least two-thirds of the people on the decision's roster must respond by the deadline; someone must agree; nobody may be blocking. Only everyone agreeing closes a decision early. Source: `.planning/workstreams/v4/phases/25.3-group-templates/25.3-TOM-ANSWERS-1112.md:44–47`, read from the supplied hub clone at `/tmp/rm-edit` on 2026-11-12. This supersedes Job 51's Everyone default. It is a share of the roster who **respond**, not a share of responses choosing Agree.

The earlier TA-01/02/03/04/06 answers still apply: setup previews before confirmation; the house owns its rules; changing them is a decision; only the roster responds; responses can change while open; a block needs a written reason; changed decision text starts a linked new round.

**Draft choices, not further founder rulings:** seven days for everyday/money decisions and fourteen for changing rules remain proposed template defaults. Protective comparisons, the share-editor presentation and refusal wording below remain drafting choices. The advanced settings now follow the founder’s later answer: how many must respond, and, under a voting method only, how many of those must agree (`.planning/workstreams/v4/phases/25.3-group-templates/25.3-TOM-ANSWERS-1112.md:56`; also the 04:06 Job 55 inbox update). The books inform the reasons, not those numbers or settings. See [What these mean for house rules](../../wiki/queries/what-these-mean-for-house-rules.md), especially (a)–(d). No current implementation or runtime support is certified here.

## 1. Housing co-op defaults

| Kind | Required responses | Time allowed — proposed template default | What a block does | When it closes |
|---|---|---|---|---|
| Everyday and money decisions, sharing one rule | At least two-thirds of the roster, rounded up to people when the decision opens | Up to 7 days from opening | Any current block prevents agreement, even after enough people have responded. Its author can change their response while open. | Early only when the whole opening roster has chosen Agree; otherwise at the deadline. Agreement at the deadline also needs someone agreeing and no blocks. |
| Changing any house rule, including this rule | The same two-thirds share, calculated for that decision's opening roster | Up to 14 days from opening | The same protection, including a written reason; no organizer override. | The same early-closing and deadline tests. |

- **Reason for the shared rule — draft inference:** a visible response requirement lets the house decide after giving everyone a chance, without treating silence as agreement. Seven days is a proposed allowance, not a book finding. [Wiki (a), (c)](../../wiki/queries/what-these-mean-for-house-rules.md).
- **Reason for the rule-change rule — draft inference:** allow longer for changes to shared authority while keeping the confirmed response share. Fourteen days is proposed, not a guaranteed minority protection. [Wiki (b)](../../wiki/queries/what-these-mean-for-house-rules.md).

### Meaning used consistently by the copy

- Save the opening roster and calculate its required people count once: **round two-thirds of that roster up to the next whole person**. For 12 people, at least 8 must respond; for 13, at least 9. Use the exact fraction, not an approximation such as 66%. Show the saved count as people.
- A later roster change does **nothing to that saved count**. Adding a thirteenth person does not turn an open 8-of-12 decision into 9-of-13; removing someone does not lower its count. This does not give a removed person continuing response rights. If the applicable roster-change process withdraws/replaces the round, keep its old count in history; a new round takes its own roster and count. No roster change silently passes an old round.
- **Agree**, **Stand aside** and **Block** are the response words. Each person's latest saved response counts once toward **responded**. Standing aside counts as responding, but never as Agree. A block also counts as a response, while preventing agreement. Silence is no response; it is neither agreement nor an automatic stand-aside.
- **At the deadline:** enough people must have responded, at least one must have chosen Agree, and no current block may remain. Otherwise the result is Not agreed. Everyone standing aside does not pass a decision.
- **Before the deadline:** only the entire opening roster choosing Agree closes early. Enough responses, enough agreements to reach the minimum, or a result that appears unlikely to change do not close it. A block holds it open; it does not close it immediately or permanently cancel it.
- While still eligible in the house, everyone on the opening roster can respond or block; the minimum does not select an inner group. The one-day lower limit is a response allowance, not a minimum waiting time. After closing, responses are final.
- A rule change applies to new decisions only. Its proposal follows the existing rule-change rule saved when it opened, even when replacing that very rule. Changed proposal text requires a linked new round with fresh responses.

**Worked response examples — 12 people, at least 8 responses:**

| Latest responses | At the deadline | Before the deadline |
|---|---|---|
| 4 Agree, 4 Stand aside, 4 no response | Agreed: 8 responded, someone agreed, no blocks. | Stays open. |
| 8 Agree, 4 no response | Agreed. | Stays open: not all 12 agreed. |
| 7 Agree, 5 no response | Not agreed: only 7 responded. | Stays open. |
| 8 Stand aside, 4 no response | Not agreed: no one agreed. | Stays open. |
| 7 Agree, 1 Block, 4 no response | Not agreed: a block remains, although 8 responded. | Stays open; responses may change. |
| All 12 Agree | Already closed as agreed when the last Agree was saved. | Closes immediately. |

A replacement round leaves the old one read-only, labelled **Replaced — continue in the new decision**, with its text, roster, saved count, rules and responses preserved. An unrelated house-rule change leaves already-open decisions on their original rules. These history/placement details remain drafting interpretations, not a new power to admit, remove or appoint people.

## 2. Gentle setup screen

This is the entire proposed screen text, including heading, primary action and secondary link. The day counts are template defaults, not separately confirmed founder choices. The setup screen states the share; each decision shows its actual people count before opening.

<!-- gentle-screen:start -->
> **Your house’s rules**
>
> Everyday and money decisions need at least two-thirds of the roster to respond within 7 days.
>
> Changing the rules allows 14 days, with the same share.
>
> Someone must agree; there must be no blocks. A block needs a written reason.
>
> Responses can change until closing. Only everyone agreeing closes it early.
>
> Each decision shows how many people need to respond.
>
> **Use these rules**
>
> Change these rules
<!-- gentle-screen:end -->

“Use these rules” is the single primary action. “Change these rules” opens section 3. Both select rules for the setup preview; neither skips preview/confirmation or opens a member decision during initial setup.

## 3. What “Change these rules” opens

> **Choose your house’s rules**
>
> Start with one rule for everyday and money decisions, or give each its own rule. Keep a separate rule for changing the rules.

There are two different numbers. The first is a share of the **whole roster who must respond**. The second is a share of **the people who responded who must agree**, and appears only for a voting method. The housing default is consensus: it has no second number. The voting labels below are **designed for the later voting path**, not a claim that voting methods are already implemented or available in the first consensus build.

| Setting | Member-facing words | Limits and meaning for the canvas lane |
|---|---|---|
| Whether to split everyday and money | **Use a separate rule for money decisions**. “When this is off, everyday and money decisions use the same rule.” | Off by default. Turning it on copies the shared values without silently changing them. The rule-change rule remains separate. |
| Rule headings | **Everyday and money decisions** when shared; **Everyday decisions**, **Money decisions**, **Changing the rules** when split. | Payments use the money rule; changing the rules uses the existing rule-change rule. |
| Method | **How do we decide?** **Consensus** / **Voting**. For consensus: “Enough people respond, someone agrees and nobody blocks.” | Consensus is the house default. Show Voting as an available action only when that later path is actually supported. Switching method needs a proposal and must explain the changed protections; it is not merely changing a response count. |
| First number, every method | **How many must respond?** [quorum]. “Choose a share of the whole roster. Each decision rounds it up to people when it opens.” | Default **Two-thirds of the roster**. Advanced values are other valid shares or **All of the roster**; Everyone means this first number is all, not a separate agreement requirement. The editor represents the exact share, not today's calculated people count. No fixed-person-count mode is proposed here. |
| Share explanation | “For 12 people, two-thirds means at least 8 must respond. That decision keeps its required number even if the roster changes later.” | A share must be greater than zero and no greater than all. Keep two-thirds exact; do not approximate it as 66%. Other shares use the same rounding-up rule. Show the people count before opening. |
| Second number, voting only — designed | **How many of those must agree?** [threshold]. Choices: **A majority** / **At least two-thirds**. “This is a share of the people who respond, not of the whole roster.” | Majority means strictly more than half of respondents; two-thirds is rounded up to whole people. If 8 respond, majority needs 5 agreeing; two-thirds needs 6. This number never replaces the first response requirement. Voting response labels and early-closing behavior are not settled here; no mathematical early-close promise is added. |
| Instead of a second number, consensus | “Someone must agree, and there must be no blocks.” | Information, not an agree-count setting. Do not ask for two-thirds agreeing under consensus. Changing the response share does not weaken any roster member's block. |
| Time, in each rule | **How many days can people respond?** “Allow at least one whole day. If everyone agrees sooner under consensus, it closes then.” | Whole days, at least 1. Proposed template defaults 7 / 14; no new maximum. The opening form does not allow a different deadline. |
| Consensus block information | “A block needs a written reason. It prevents agreement while it remains. The person who blocked can change their response while the decision is open.” | No option to ignore a consensus block, waive its reason or demand a replacement proposal. |
| Consensus closing information | “Responses can change while the decision is open. Only everyone on its opening roster agreeing closes it early. Otherwise, it stays open until the deadline.” | No organizer early-close action. Reaching two-thirds, everyone responding with some standing aside, or a predicted outcome is not early agreement. |

> After setup, changing these rules is itself a house decision. It follows the rule for changing rules already in place. Once a change passes, the new rules apply to decisions opened from then on.
>
> New rules do not change decisions that are already open.

Initial setup action: **Use these rules**, continuing to preview. On an existing house: **Propose this change**, under the existing rule-change rule; never a direct save. Turning the split off is also a proposed change. Show the proposed method, response share, agreement share where applicable and time rather than silently discarding either current rule. Section 6's protective comparison remains a proposal for review, not a complete comparison between decision methods.

## 4. Read-only rule on the opening form

The kind selects the house's actual rule. The opener cannot change the response requirement or time here. Calculate the count from the roster that will be saved at opening, and show it before confirmation. After opening, render the saved count rather than a freshly calculated one.

**Default, 12 people:**

> House rule for money decisions: at least 8 of the 12 people on this decision’s roster must respond within 7 days. Someone must agree, and there must be no blocks. It closes early only if all 12 agree.

Help:

> That is two-thirds of the roster, rounded up when the decision opens. Its required number stays the same if the roster changes later.

For a new decision with 13 people, use **at least 9 of the 13 people**, and early closing needs **all 13**. Do not change the earlier 8-of-12 decision's display.

**All must respond, advanced value of the first number:**

> House rule for money decisions: all 12 people on this decision’s roster must respond within 7 days. Someone must agree, and there must be no blocks. It closes early only if all 12 agree.

For any other response share, show its exact rule and its rounded people count. Under a later voting method, add a separate line for the agreement share: **At the deadline, enough people must have responded and {a majority / at least two-thirds} of those who responded must agree.** Render only the actual selected value. With 8 respondents, this is 5 for a majority or 6 for two-thirds. These designed voting words do not describe consensus or establish voting early-close behavior.

For changing the rules, use its actual saved requirement and time; the template example is two-thirds and 14 days. Provide **Read the house’s rules** and **See who can respond** links. Show **Respond by: {date, time, timezone}** from the saved rule, not a second editable field.

Before the last person chooses Agree:

> Everyone else on this decision’s roster has agreed. If you agree, it will close and everyone’s responses will be final.

## 5. A proposed rule change and its result

> **Change our house’s rules**
>
> Here are the rules we have now and the changes proposed. If this passes, the new rules apply to new decisions. Decisions already open keep their original rules.

Use full sentences under **Now** and **Proposed**, including response, block and closing terms. This example changes future everyday/money and rule-change decisions from two-thirds to Everyone; it does not change the rule deciding this proposal:

> **Everyday and money decisions — now:** At least two-thirds of the opening roster must respond within 7 days. Someone must agree, and there must be no blocks. Only everyone agreeing closes it early.
>
> **Everyday and money decisions — proposed:** Everyone on the opening roster must respond within 7 days. Someone must agree, and there must be no blocks. Only everyone agreeing closes it early.
>
> **Changing the rules — now:** At least two-thirds of the opening roster must respond within 14 days. Someone must agree, and there must be no blocks. Only everyone agreeing closes it early.
>
> **Changing the rules — proposed:** Everyone on the opening roster must respond within 14 days. Someone must agree, and there must be no blocks. Only everyone agreeing closes it early.

Label the reason **Why change these rules?** The read-only line for approving this example, with 12 people, is:

> This change needs at least 8 of the 12 people on its roster to respond within 14 days, with someone agreeing and no blocks. It closes early only if all 12 agree.

Show the named opening roster, actual deadline and counts. The proposed Everyone rule cannot approve itself, and a displayed 8-of-12 is not a permanent eight-person rule for future rosters.

When it passes and the new rules are confirmed in place:

> **Agreed — house rules changed**
>
> From today, everyday and money decisions need everyone on their opening roster to respond within 7 days, and changing the rules allows 14 days with everyone responding. Each decision needs someone agreeing and no blocks, and closes early only if everyone agrees. Decisions already open keep the rules they started with.

For a different amendment, render its actual adopted response share (including all), method, voting agreement share if applicable, time and affected kinds; never paste this consensus/Everyone example over another result. A newly adopted share is stated as a share in the house rules and calculated as people separately for each new decision.

For consensus, keep outcome, reason and closing/deadline information visible: **Closed: {date, time, timezone}** and **Original deadline: {date, time, timezone}**. Counts: **Responded: {R} of {opening roster size} · Needed: {required} · Agreed: {A} · Standing aside: {S} · Blocking: {B} · No response: {U}**. Responded includes Agree, Stand aside and Block; R + U equals the opening roster size. Keep block reasons with their responses under the decision's audience. Emails remain short links only.

At the deadline, show each applicable reason:

> **Not agreed — the house’s rules stay the same.** A block remains.
>
> **Not agreed — the house’s rules stay the same.** Only {responded} people responded; {required} were needed.
>
> **Not agreed — the house’s rules stay the same.** No one agreed to this change.

These reasons may appear together. No response is converted into a stand-aside or agreement.

## 6. What to refuse

**Draft protective comparison, not a new founder ruling:** a future rule-change rule must require at least as large a response share and at least as long a response allowance as either current or proposed everyday/money rule. Everyone is the share set to all. More responses cannot compensate for less time. The existing rule-change rule still decides the amendment. Compare exact shares, not only coincidentally equal rounded people counts. A switch between consensus and voting changes block protection and cannot be declared equally protective by comparing these two numbers alone; the method-change process remains designed, not settled by this guard.

| Refuse | Member-facing refusal sentence |
|---|---|
| Less than 1 day, zero, negative or a fraction of a day | “Allow at least one whole day for responses.” |
| Missing or nonnumeric time | “Enter the number of days people have to respond.” |
| Missing required-response share | “Choose how much of the roster must respond.” |
| Zero, a negative or invalid share, or more than all of the roster | “Choose a share greater than zero and no greater than all of the roster.” |
| An empty opening roster | “Add the people who can respond before opening this decision.” |
| A lower response share for changing rules, including less than all when everyday/money needs all | “Changing the rules must need at least as large a share of the roster to respond as everyday and money decisions.” |
| Less time for changing rules | “Give people at least as long to change the rules as they have for everyday and money decisions.” |
| New rule-change rule covers only proposed everyday/money settings, not current ones | “The proposed rule for changing rules must also cover the rules your house uses now.” |
| Under voting, a missing agreement share or a value outside the offered majority/two-thirds choices | “Choose how many of the people who respond must agree.” |
| An agreement number under consensus | “For consensus, someone must agree and nobody may block. There is no agreement number to set.” |
| Offering an unimplemented voting method | “Voting is not available for this house yet. Keep its current way of deciding.” |
| A consensus block without a written reason | “Write a reason for your block.” |
| Ignoring a consensus block or accepting a response from outside the saved opening roster | “A block from anyone on this decision’s roster must be respected.” / “Only people on this decision’s roster can respond.” |
| Saving live house rules without a passed rule-change decision | “Propose this change so the house can decide under its current rules.” |
| Using a proposed easier rule to approve itself | “This change must follow the rule for changing rules that was in place when it opened.” |
| Editing an open decision's text, roster, rule, saved count or deadline in place | “Start a linked new decision. This round will close as replaced, with its original text, roster, rules and responses kept in the history.” |
| Changing a response after close | “This decision has closed. Its responses are final.” |
| Closing consensus early because two-thirds responded, the minimum agreed, or an outcome appears inevitable | “This decision stays open until the deadline unless everyone on its opening roster agrees.” |

A new round calculates its response share for its own roster; an existing round never recalculates its saved required number. Where a roster change requires withdrawal/replacement, use that procedure and keep the old count/history. No organizer power to lower an open requirement or erase a block is added. Operational support and previously settled response-label compatibility remain **UNVERIFIED**; these words do not certify a build.
