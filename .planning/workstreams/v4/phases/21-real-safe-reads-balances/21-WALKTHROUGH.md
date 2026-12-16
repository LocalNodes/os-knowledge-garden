# Phase 21 walkthrough: the unaided read, the human-only list and the new copy (21-29)

Tom is out of verification loops (orchestrator ruling, 2026-11-07). So each item a person was meant to judge here now has recorded evidence first: a two-model review (Codex and a fresh Claude instance, neither of which built the screens) plus screenshots, traces and videos. The few items that truly need a person are named in the human-only list. They don't block 21-29. The orchestrator batches them with Tom's 22-30 walkthrough. Tom's sitting is optional.

**SC7 stays partly open** until that optional sitting (ruling 3, 2026-11-06). ROADMAP SC7 asks for a manual screen-reader pass and an unaided tester; the recorded evidence below covers what a script and a model can show.

## Unaided

The goal only, with no instructions about the screen:

> Open your group's fund page and tell us how much it holds and when that was checked.

**Recorded stand-in (2026-11-07):** two models that didn't build the screens each got the goal and two screenshots of the member's group fund page (1280 and 390 px; `e2e-evidence/runs/20261107T133921Z/unaided/`, gitignored). Raw answers: `gates/21-29-two-model-review.md`.

| step | done (yes/no) | confusion | screen |
|------|---------------|-----------|--------|
| Codex: found the amount | partly: "0 ETH; USDC amount hidden" | the AI assistant panel covers the USDC amount | T1 member, filled |
| Codex: found when it was checked | yes: "Updated just now" | none | T1 member, filled |
| Claude: found the amount | partly: "0 ETH"; USDC hidden, and on the phone the whole Amount column is covered | the AI assistant panel sits over the Balances table, with no clear way to close it | T1 member, filled |
| Claude: found when it was checked | yes: "Updated just now" | no clock time is shown, so it can't tell how old "now" is | T1 member, filled |
| Claude: other confusion | n/a | a 0.05 ETH payment reads "Ready to send" while the fund shows 0 ETH; the second approver shows as "0xC3F4…5890"; the Test network banner made it unsure the numbers mean anything | T1 member, filled |

**What this means:**
- The balance and its time are findable and plain. Both models read "Updated just now" at once.
- The one real blocker is the floating AI assistant panel. It covers part of the Balances table (the USDC row on desktop, every amount on a phone). It's Phase 22's chat widget. Reported to the orchestrator (21-A11Y-MANUAL finding 4); not fixed here.
- "Updated just now" with no clock time is the Part 6 rule (relative times under 24 hours; the absolute time is in the `<time>` element). Answered, no change.
- "Ready to send" above the balance is preview decision 13 (proposals above the balance are allowed; T6 warns). Answered, no change.
- A real person's unaided read is still item 2 of the human-only list.

## Human-only list (not blocking; batched with Tom's 22-30 walkthrough)

1. **A real screen-reader listen-through.** What to do: with VoiceOver in Safari (Cmd+F5), go through T1 to T8 as `a11y-member` and as an organizer, listening to the page title, the Balances table, the "Updated…" time, the alerts and the receipt panel steps. Where to write it: the "screen-reader" column of `21-A11Y-MANUAL.md`, one row per state. Recorded stand-in today: the accessibility tree and live announcements in the keyboard run (focus JSON, Copy ID's single "Copied"), the axe results, and the traces.
2. **An unaided read by someone who didn't build the screens (DES-03).** What to do: give the person the goal above and nothing else, on the member's group fund page. Where to write it: the result table under "Unaided" above (step, done yes/no, confusion, screen). Recorded stand-in today: the two-model read above.
3. **Tom's judgement on the new copy.** What to do: read the table below after the unaided part, and write a reaction per row. Where to write it: the "Tom's reaction" column below. The orchestrator then adds the agreed rows to the 21-UI-SPEC copy table. Recorded stand-in today: the two-model copy review (verdict column below; all 52 strings in `21-29-SUMMARY.md` § Copy review, raw in `gates/21-29-two-model-review.md`).

## New copy for Tom's eye

Read this only after the unaided part.

| # | Copy | Screen | Two-model verdict | Tom's reaction |
|---|------|--------|-------------------|----------------|
| 1 | "Replaced" (badge) with "The group fund moved past this payment, so it can't be sent. Propose it again if it's still needed." | T6 group payment, T1 payments list (D-28) | Both CHANGE: "moved past this payment" is technical shorthand. Claude: "Another payment or change from the group fund was sent in its place, so this one can't be sent. Propose it again if it's still needed." Codex: "This payment has been replaced, so the group fund can't send it. …" | |
| 2 | "Replaced" with "This account moved past this payment, so it can't be sent. Propose it again if it's still needed." | T6 personal payment (D-28) | Both CHANGE (same reason as row 1; personal wording) | |
| 3 | "This draft was for a payment in another currency. Payments here are in ETH only, so enter the amount yourself." | T5 propose (D-26, 21-23) | Split: Codex CHANGE ("ETH" alone may not mean much: "…Enter the amount in ether (ETH), the currency used here."); Claude OK | |
| 4 | "We couldn't read the shared account right now. Try proposing again in a minute." | T5 personal (21-19) | Split: Codex CHANGE ("read" is technical: "We couldn't get the shared account's details right now. …"); Claude OK | |
| 5 | "We couldn't read the group fund right now. Try proposing again in a minute." | T5 group (21-23) | Split (as row 4) | |
| 6 | "We couldn't read the shared account right now. Try saving again in a minute." | T7 personal (21-24) | Split (as row 4) | |
| 7 | "We couldn't read the group fund right now. Try saving again in a minute." | T7 group fund (21-24) | Split (as row 4) | |
| 8 | "The approver change couldn't be proposed because the group fund couldn't be read. Try changing the role again in a minute." | Organizer message on a role change (21-21) | Both CHANGE: the double passive is hard to follow. Claude: "We couldn't check the group fund, so the approver change wasn't proposed. Try changing the role again in a minute." | |
| 9 | Page titles in Title Case: "Group Fund", "Set Up Group Fund", "Link an Account You Already Have", "Change Linked Account", "Propose a Payment", "Payment: 0.05 ETH to Ana Ruiz", "Shared Accounts", "Create Shared Account", "Approval Settings" | Every Phase 21 page (Tom, 2026-11-07) | Both: Title Case is right. Codex would keep the unlink modal's question in sentence case; Claude finds "Change: Change to Needing…" repetitive ("Change: Need ‹k› of ‹n› Approvals") | |

## How to reach the site

- **fresh3-p21-a11y was deleted after 21-29** (orchestrator ruling, 2026-11-07: evidence must come from the code it covers, and idle lane sites go). To sit this, rebuild it first: `LN_SITE_PROJECT=fresh3-p21-a11y bash tests/e2e/site/build.sh` from fresh3-work on desktop-dev, then the D-18 guard check, then `drush en safe_smart_accounts_rpc_fixture -y`, the a11y seeds, and the scenario `ok` (21-28-SUMMARY § The site).
- From the Mac: `ssh -N -L 33000:127.0.0.1:33000 desktop-dev`, then open http://fresh3-p21-a11y.ddev.site:33000 (`*.ddev.site` resolves to 127.0.0.1, so no hosts file or sudo).
- A one-time login for a11y-member is made when the sitting is scheduled, with `ddev drush uli --name=a11y-member --uri=http://fresh3-p21-a11y.ddev.site:33000`. It's never written to a tracked file.
- **Copy ID:** browsers allow the clipboard only on secure origins, so "Copy ID" may not copy over the plain-HTTP tunnel. The recorded keyboard run checks it on HTTPS (it announces "Copied" once).
