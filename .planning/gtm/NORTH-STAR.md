# North star: the birthday party

**Adopted by Tom, 2026-11-07.** The usability bar, heard from the Ethereum public-goods crowd (Benjamin Life or Kevin Owocki): could you throw a birthday party for people who have never touched crypto, using this?

## The scenario

1. An organizer creates a group and posts an invite. Guests sign up with email.
2. Guests RSVP and post in the group.
3. The group votes on the venue. Nobody installs anything or pays a fee.
4. Guests chip in $20 each for the cake and decorations, by card.
5. The organizer who bought the cake asks to be paid back, the group approves it, and the money lands in their bank account.
6. Afterwards the group asks the assistant "how much did we spend and who chipped in?" and gets a cited answer.

## Rules for every step

- No member screen shows a wallet, a seed phrase, a gas fee, a network name or a token name.
- Amounts are in dollars.
- Only the group can move the group's money; the host never holds it.

## Don't over-correct (Tom, 2026-11-07)

- Crypto-native members are first-class, not an afterthought. Someone who already has a wallet or USDC chips in from it directly, with the same group fund, the same votes and the same paybacks. WaaP covers both: email sign-up for newcomers, and existing wallets connect the same way.
- "No crypto words" describes the default path a newcomer sees. Anyone who wants the details (address, network, transaction link) can open them; nothing is hidden from those who look.
- Crypto goes deeper later. Community currencies (for example commitment pooling, cosmo-local exchange) are a likely future step. The rule stays the same: the most plainly understandable version we can build, not the absence of crypto.

## Where it stands (2026-11-07)

| Step | Status | Phase |
|---|---|---|
| 1-2 group, invite, RSVP, posts | Live (Open Social) | - |
| 3 venue vote | Planned | 25 (relayer pays; member wallet is WaaP via siwe_login_waap) |
| 4 chip in by card | Newly planned | 25.1 |
| 5 pay back to a bank | Newly planned | 25.1 |
| 6 cited money answer | Planned | 21.1 |

## How it is used

- Launch test: a scripted run of the scenario by people with no crypto background passes before `NUXT_LAUNCH_OPEN` (POSITIONING.md launch gate).
- Any phase that touches a member screen checks its screens against the rules above.
