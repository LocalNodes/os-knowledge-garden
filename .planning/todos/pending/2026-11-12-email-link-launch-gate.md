---
title: Email sign-in link, two launch-gate items left by the security read
created: 2026-11-12
area: sign-in
gate: launch
---

From Codex's delta read of the email sign-in link (`~/orch/emaillink-delta-codex.md` on the desktop, branch `22.1-email-link`), ruled out of pilot scope by the orchestrator on 2026-11-12. The founder may reverse this.

1. **A failed send is silent to the member.** The link mail is sent after the page has answered, so the answer is the same whether or not the address has an account. If the send fails, the member has already read "a link is on its way" and nothing tells them otherwise. Pilot: the failure is logged truthfully. Launch: a stored delivery status and a retry, or a queue with a worker, and a plain "we could not send it, try again" on the next visit.
2. **Timing under Apache.** The send runs at the end of the request. A second request on the same kept-open connection waits for it, so someone measuring that wait can still tell a known address from an unknown one. Launch: send from a queue worker, not from the request.

Why not pilot: both need a queue worker for mail, which is a larger change than the pilot's fix rounds allow, and a pilot house's member list is small and mostly known to its members.

## 2026-11-12: current outside-read evidence (Job 80)

These are the same two launch-gate items above, not two new findings. The existing hub text is retained. Source read on 2026-11-12: `~/orch/t-emaillink-codex.md`, findings 1 and 2, both MEDIUM.

### Timing difference between known and unknown addresses

The read's lines 16–17 cite `html/modules/custom/localnodes_platform/modules/localnodes_web3/src/EmailLinkMailer.php:55` and `docker/Dockerfile:47`. Unknown addresses return without sending; eligible accounts send during request termination. Under the shipped Apache PHP runtime, response completion or another request on the same connection can reveal the difference. The reader verified this by source reading; deployment timing was not measured.

### Failed delivery is discarded while the member waits

The read's lines 19–20 cite `html/modules/custom/localnodes_platform/modules/localnodes_web3/src/Form/EmailLinkRequestForm.php:70` and `html/modules/custom/localnodes_platform/modules/localnodes_web3/src/EmailLinkMailer.php:81`. The in-memory pending list has already been cleared when delivery fails. Its allowance is consumed and a truthful error is logged, but the member has already been told that a link is on its way. There is no retained failed delivery for retry. This was verified by the outside reader's source reading, not a delivery run here.

### Why not now

Recorded by the orchestrator on 2026-11-12 at 10:50 MST: these are already filed as launch-gate work in this file; extend that record rather than create another todo. The existing reason above remains: moving mail to a separate worker exceeds the pilot fix-round scope, and a pilot house's membership is small and mostly known to its members.

### Trigger and fix

Close these as part of the filed launch-gate mail-worker work, before broader launch. Enqueue every accepted request for independent processing so the requesting connection does no account-dependent delivery work. Retain failed deliveries for bounded retry and give all requesters neutral failure/recovery guidance, without revealing whether an account exists. The outside read recommends these changes; this job does not implement or test them.

The founder may reverse this.

## 2026-11-12 midday: the link ships off for the first pilots

The outside read of the limits fix (`~/orch/el2-delta-codex.md`) says the timing finding and the same-second reuse finding would each alone hold publication. Rather than a fifth round, the emailed link gets an off switch, off by default, and is not offered to pilot houses. The founder asked for this feature, so he is told and may reverse this.

What turning it on for real needs (one piece of work, before three pilots): issued links recorded in a small table and deleted in one step on use (ends same-second reuse); the same amount of work for a known and an unknown address before the page answers (ends the timing difference); the member told when a mail could not be sent; a site-wide hourly ceiling on sign-in mail.
