---
created: 2026-12-16
title: What the first practice site on accounts alpha14 and fee image fc685b0b must show
area: money (practice sites), fee service
source: the 11-28 lock-raise condition and the accounts release cut, 2026-12-16
status: open; for the first practice provisioning (or redeploy) after the cut; never on a live demo without the owner's run
---

The cut's local walk (fresh and moved sites, fee service keyless, chain reads from the walk's fixtures) cannot show these. The first practice site with funds on, holding its own fee key, should:

1. Answer `GET /status` over HTTP from the keyed fee service with `covered: true` for Ethereum Sepolia (the walk read the keyless answer only: `configured: false`, no networks).
2. Send one group payment through the community's fee account (covered), and show "Send payment" with "The community covers the network fee for this step." before it.
3. Have its fee service log read for "finalized block unknown" (the 11-28 hand-over's line; the walk's log had none, but its chain was a closed port).

Prefer recreating a practice site to moving one in place. A site moved from alpha9 keeps two kinds of old rows the new rules read differently: an old failed payment is refused while its number still counts, and (withheld from the public copy: an open money-safety finding).

Also owed, from the fee service's own record: a Gemini read of relayer 95adb3e and 7e1a953 (Codex read both, 0 HIGH) and of dcd6a17..3399cb9.
