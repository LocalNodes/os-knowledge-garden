---
created: 2026-11-26
title: The site's daily check of votes still expects "invalid" only while the count is not final, so it flags a correctly kept "invalid" as wrong
area: safe_governance, src/Service/WrongAnswerCheck.php expected() (the match at "!$proposal->isFinal() => 'invalid'")
source: fee-service-early-question lane, from reading only, no run (unverified). Read in a clone of hub safe_governance.git at 9041207.
severity (my estimate, not a reviewer's): LOW. A false alarm to organizers; no money moves, nothing is sent.
gate: none
---

What a person would see: an organizer gets the email "Daily check of votes in <group>" saying a vote result does not match,
for a question that the fee service (after its fix 869321d) correctly keeps at "invalid". Nothing is wrong on the chain.

How it happens: an outsider asks a payment's question while the vote is still open (cheap, anyone can call the module) and
answers "invalid". The vote then closes and passes. The fee service now leaves the "invalid" standing, because a question
asked before the vote ended is always invalid. The site's daily check reads only the vote's current state: once the count
is final and passed it expects "yes", sees "invalid", and raises a mismatch alert. The reverse also happens: a question
asked after the vote ended while the count is still pending is expected to be "invalid" by the site, where the fee service
now waits.

How likely: rare on a pilot of a few dozen people; it needs someone outside the normal flow to ask a question early.

Fix: give expected() the same rule as the fee service's answer.js: compare the question's asking time (the `created`
field of the LogNewQuestion log the check already reads) with the proposal's vote end; asked before the end means
"invalid" whatever the result; asked after the end with the count not final means "no expectation yet", not a mismatch.
