priority: P2 | cluster: accounts

# Accounts: a lost send holds the fund's queue until the payment is sent from outside the site

From the 2026-12-05 decision that a lost send stays pending with its hash and allows no site resend (accounts af76ea369edc4ddcabac9e8e8e6d203d2b3e5362, private branch).

How it happens: an organizer sends a payment; the send never reaches the public record (a node drops it, a fee spike). Past the drop time no node knows it and the fund's number still reads free. The payment stays "sending" with its hash, the site refuses a new send, and every later payment in the fund waits behind that number. Rare on a test-network pilot, but when it happens the fund is stuck for everyone.

The only way out today: someone sends the same approved payment from outside the site (the Safe app). The number then reads used, the search finds that run, and the payment settles once its block is safe (real-check test, af76ea3). A free number at the safe head does not by itself show what happened to the attempt, so the site does not resend.

Also named: payments noted as dropped before this change (hash already cleared) are still shown as sendable; no update hook, as there are no installed sites to migrate.

Open for the coordinator: whether the site should offer a guided recovery (explain the outside send to organizers, or a separately approved replacement at the same number), and the page wording for a payment held this way. Tied to the duplicate-payment and replacement-intent hold.
