---
created: 2026-11-25
source: Codex's read of phase 41's code (both passes), from reading; laptop lead, 11-25: yes to a todo for the other groups' set-up form
area: group_treasury (the fund module), the "Set Up Group Fund" form
severity: wording (register W1: nothing a visitor reads uses network or wallet words outside "How this works")
gate: the fund module's next pre-release (the laptop lead tags)
---

# Todo: plain words on every group's fund set-up form

The fund module's set-up form shows, open on the page: "Network: <network label>" and "This step needs a small network fee, paid from your own wallet. Members never pay it." These are already public on every group's set-up.

For the Commons fund only, phase 41 changes this through the site's form alter (laptop lead's wording, 11-25):

- open on the page: "You cover the small fee to set up the Commons fund. Members never pay it."
- under a closed "How this works": "The fee is paid in practice ETH on <network label> from the wallet you signed in with. Practice ETH is free and has no value."
- the "Network:" line goes.

To do: the same shape in the fund module itself for every group (a plain fee line naming the group's fund; the network and the wallet under a closed "How this works"), with the plain-words test on that form. The wording for other groups is the laptop lead's to approve.

## Added 11-25 (laptop lead: keep for now, on this todo)

The account module's shared progress panel says "Confirm it in your wallet." after the button on every set-up form, the Commons fund's included (safe_smart_accounts `SafeUi::receiptPanel()`). Reword it once, for all forms, in the same pre-release as the set-up form's plain words.

## Added 11-25: two places left on the set-up form, kept at the reviewer's rating (HIGH, from reading, not run)

Source: Codex scoped confirm of phase 41 at a6eceac4, "Verdict: 1 HIGH, 0 MEDIUM, 0 LOW" (`.chief-reviews/p41-41-07-08-confirm-a6eceac4-codex.md` in the p41-community-safe worktree). The laptop lead's ruling, 11-25: both go here at their rating, no change in phase 41's lane; one wording pass in the modules covers every form.

1. With more than one network configured, the set-up form shows an open "Network" choice with network names as labels (safe_smart_accounts `SafeAccountFormTrait.php:75`). A sign-up site has one entry, so it is seen on none of them.
2. After the button, error messages from the shared script name the network and the coin: "Your wallet is on a different network. Switch it to Sepolia, then finish setting up." (group_treasury `treasury-deployment.js:315`, safe_smart_accounts `wallet-errors.js:251`); too little money names "ETH" and "network fee". Shown open, on every group's set-up. The laptop lead: they are read only by someone paying from their own wallet, where the network's name and the coin are what they need to act.

## Added 11-25: the voting module's publishing form and script (reviewer's HIGH, kept; laptop lead: this todo)

Source: Codex read of phase 43's code at c28d8b51 (C#2), item 13 of `.chief-reviews/codex-43-code-c28d8b51-one-list.md` in the p43-proposals-feed worktree. The voting module's own publishing form and script say "Confirm it in your wallet.", "public test network" and "500 USDC". Published module text, outside phase 43. Reword in the voting module's next pre-release, in the same wording pass as the set-up forms.
