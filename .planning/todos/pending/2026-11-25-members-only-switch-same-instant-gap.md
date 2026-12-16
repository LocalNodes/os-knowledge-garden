---
created: 2026-11-25
source: Codex's read of the built plan 44.1-01 (hub branch p441-01-members-only-refusal, read of ac7d2b81..4cc47149), from reading, not run; the same gap as the plan read's finding. Laptop lead, 11-25: the earlier ruling stands for the hub merge; the finding is kept at HIGH in the reviewer's own words; filed by the chief
area: localnodes_web3, a group's switch to members-only while a fund payment is stored
severity: HIGH (the reviewer's rating, kept; from reading, not run)
gate: launch gate. Until it is closed, no pilot site turns on a fund in a members-only group. A public cut carrying 44.1-01 has its own gate (the laptop lead's bounded step: a recovery test and one scoped question to the reviewer).
---

# Todo: a save of an already members-only group can land over a newly stored payment

## The reviewer's words

"HIGH — an already-members save can restore members-only over a newly stored payment. MembersOnlyWait.php:282 excludes already-members saves from both validation locking and presave protection. Request A begins saving another field while its transaction sees members visibility; B makes the group public; an approval stores a role batch; A commits its old members visibility. The queue then holds that batch and later fund payments wait behind it. The earlier review and launch-gate todo explicitly acknowledge this pilot deferral; it still violates the shipping guarantee. Protect every funded save whose resulting visibility is members, taking the lock before its transaction. Add an independent-connection interleaving test."

## In plain words

Two organizers act in the same instant: one saves some other field of a members-only group, the other makes the group public, and an approval stores a role change in between. The first save lands last and the group is members-only again, with that role change held. Nothing is published that should not be. The fund's later payments wait behind the held change until an organizer acts.

## What to build (its own small job, after the voting module's alpha5)

- Every save of a group with a fund that ends members-only takes the fund's lock at validation, before its transaction.
- A test with two separate database connections that plays the order above.
- This reopens the storage question the laptop lead closed for 44.1-01 (no storage-class swap): ask him before choosing the shape.

## The reviewer's answer for a public release (11-25, asked once, on the built code at 42eaa2ce)

The laptop lead's question: given a test showing the way out (an organizer makes the group public again, the held role change is sent once, the fund's later payments move) and that nothing is published wrongly, is the finding still HIGH for a public release?

"MEDIUM for a public release. At 42eaa2ce, I would downgrade HIGH 1." ... "The test constructs the end state; it does not demonstrate that the concurrent overwrite is fixed. But the demonstrated recovery and enforced hold support treating this scoped finding as recoverable payment disruption, without evidence of wrongful publication, unauthorized execution, or permanent fund loss sufficient to retain HIGH."

The first rating above stands as written; this answer is why the change may be in a public cut. The gap itself is not closed.

## Standing limit

No pilot site turns on a fund in a members-only group until this is closed.

2026-11-28: the condition above no longer holds. Pilot sites keep members-only groups as stock, with no extra promise, and a members-only group on a pilot site may have a fund. This stays a todo for the launch gate at its rating and blocks no cut. It pays nobody wrongly: a payment waits until an organizer acts.
