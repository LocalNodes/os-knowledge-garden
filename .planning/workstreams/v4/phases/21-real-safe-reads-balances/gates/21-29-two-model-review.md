# 21-29 two-model reviews (raw outputs)

Inputs: the copy list and prompt (below), 22-UI-SPEC Part 6, and two screenshots of the member's group fund page (fresh3-p21-a11y, 1280 and 390 px, code fresh3 da9f378 / SSA 97ec95c / GT 4817422). Models: Codex (codex exec, read-only) and a fresh Claude instance (claude -p, no tools for the copy review; Read only for the screenshots). Neither built the screens.

## Prompt

You are an independent copy reviewer. You did not write these strings. Do not edit any file; answer in text only.

part6.md holds the binding copy rules (22-UI-SPEC Part 6). strings.md lists new user-facing strings of a Drupal app's "group fund" screens, with who sees each. Context: members are non-crypto community members; organizers set up and send. Organizer-only setup screens may name the network. "Shared account" is the personal variant of "group fund". Page titles are Title Case; everything else is sentence case.

For EVERY id (C01..C52), judge it against Part 6 (plain warm voice, sentence case except page titles, error formula: what happened then what to do, no blame, no jargon words from the table, buttons verb+noun, no hint of hidden things, Title Case rule details for C52). Also judge plainness for a non-technical reader.

Output a markdown table with columns: id | verdict (OK or CHANGE) | rule | reason (one short sentence) | proposed wording (only for CHANGE). Then a final line "CHANGES: <count>". Be strict but don't invent problems.

## Strings

# Phase 21 new strings for review (id | source | who sees it | string)
C01 | 21-18 | organizer/person, personal set-up, no networks | No network is set up on this site yet, so a shared account can't be created. Tell whoever looks after your community's site.
C02 | 21-18 | person, set-up screen (organizer-only setup screen, D-15 allows network name) | Network: ‹label›
C03 | 21-18 | person, receipt panel failed | Setting up didn't go through. No shared account was created.
C04 | 21-18 | person, empty approver row remove button | Remove person ‹n›
C05 | 21-18 | accessible name of a button | Copy ID for your shared account
C06 | 21-18 | organizer, group link form refusal | This account is someone else's shared account on this site. Only one of its approvers can link it.
C07 | 21-19 | person, propose intro | People approve each payment before it's sent. Needs ‹k› of ‹n› people to approve a payment.
C08 | 21-19 | person, propose amount help | Your shared account has ‹amount› right now.
C09 | 21-19 | person, propose save failed | Something went wrong on our side, and nothing was saved. Try proposing again.
C10 | 21-19 | person, success | Payment proposed. People who approve payments can now approve it.
C11 | 21-22 | organizer, group set-up, no networks | No network is set up on this site yet, so a group fund can't be set up. Tell whoever looks after your community's site.
C12 | 21-22 | accessible name | Copy ID for the group fund
C13 | 21-22 | organizer, group set-up save failed | Something went wrong on our side, and nothing was saved. Try setting it up again.
C14 | 21-22 | organizer, wizard no-form states, link | Do this later
C15 | 21-23 | member/organizer, propose form (D-26) | This draft was for a payment in another currency. Payments here are in ETH only, so enter the amount yourself.
C16 | 21-24 | organizer, approval settings | This change is already proposed. It shows in the list below until it's approved and sent.
C17 | 21-24 | organizer, approval settings, read failed | Last known: needs ‹k› of ‹n› people to approve a payment.
C18 | 21-24 | organizer, approval settings | Nothing changed, so nothing was proposed.
C19 | 21-24 | organizer, approval settings validation | List at least one person who approves payments. / List at least one organizer who approves payments.
C20 | 21-24 | person, approval settings | This shared account isn't set up on the public record yet.
C21 | 21-24 | organizer/person | Setting up the shared account didn't finish. / Setting up the group fund didn't finish.
C22 | 21-24 | organizer, approval change panel | Sending the change / Sending… / Your wallet is sending the change. / Change sent. / Copy ID for this change / This change didn't go through. Nothing changed.
C23 | 21-25 | person, profile listing | Accounts that need one or more people to approve each payment.
C24 | 21-25 | person, card titles | Your shared account / Group fund for ‹group›
C25 | 21-25 | person, card | Needs ‹k› of ‹n› people to approve a payment. / Open it to see the latest.
C26 | 21-25 | person, card, failed read | Couldn't read this right now.
C27 | 21-25 | person, card role | You approve payments / You can propose payments
C28 | 21-25 | person, fund badges | Ready / Setup not finished / Setup didn't finish
C29 | 21-25 | person, empty listing | No shared accounts yet / A shared account holds money that needs one or more people to approve each payment. / Create shared account (button)
C30 | 21-25 fix 2 | person, refused no-JS set-up | We couldn't finish setting up this account. Nothing was changed.
C31 | 21-25 fix 6 | organizer, group type without fund support | Group funds aren't turned on for this kind of group yet, so a group fund can't be set up here. Tell whoever looks after your community's site.
C32 | 21-25 fix 7 | member/organizer, amount field error | Enter a smaller amount.
C33 | 21-25 fix 11 | organizer, no-JS set-up post | Setting up a group fund needs your wallet, so the page has to finish loading first. Nothing was set up. Try again in a moment.
C34 | 21-25 fix 12 | organizer, wallet panel | Your wallet may have sent this. Checking…
C35 | 21-25 fix 12 | organizer, wallet panel | Your wallet may have sent this, and we couldn't check it yet. Look at your wallet's activity before you try again.
C36 | 21-25 fix 12 | organizer, wallet panel | The public record has moved past this one, so it was sent or replaced. Reload this page to see which.
C37 | 21-25 fix 12 | organizer, wallet panel | The account is on the public record, but this site couldn't record it yet. Reload this page. If it still isn't set up, tell whoever looks after your community's site.
C38 | 21-25 fix 12 | organizer, wallet panel | Your wallet ran into a problem. Check your wallet, then try again.
C39 | 21-26 | person, after sign-in | Welcome! You can now create a shared account. / Welcome back! Your shared accounts are below.
C40 | 21-26 | person, toolbar link title attribute | Your shared accounts
C41 | 21-27 | organizer changing a member's role | Adding ‹user› as an approver of the group fund is proposed. It shows on the group fund page until it's approved and sent.
C42 | 21-27 | organizer changing a member's role | Removing ‹user› as an approver of the group fund is proposed. It shows on the group fund page until it's approved and sent.
C43 | 21-27 | organizer changing a member's role | ‹user› is already an approver of the group fund, so no change was proposed. / ‹user› isn't an approver of the group fund, so no change was proposed.
C44 | 21-27 | organizer, approval settings warning | A change already in the list below will make payments need 1 approval once it's sent. / … need ‹count› approvals once it's sent.
C45 | 21-27 | person, no-JS Finish post | Setting up a shared account needs your wallet, so the page has to finish loading first. Nothing was set up. Try again in a moment.
C46 | 21-32 | organizer, approval settings warning | A change already in the list below will change who approves payments once it's sent.
C47 | 21-32 | everyone, group tab label (Tom 2026-11-07) | Fund
C48 | 21-20/D-28 | everyone, payment badge + body | Replaced / The group fund moved past this payment, so it can't be sent. Propose it again if it's still needed. / This account moved past this payment, so it can't be sent. Propose it again if it's still needed.
C49 | 21-19/21-23 | member/organizer, propose read failure | We couldn't read the shared account right now. Try proposing again in a minute. / We couldn't read the group fund right now. Try proposing again in a minute.
C50 | 21-24 | organizer, approval settings read failure | We couldn't read the shared account right now. Try saving again in a minute. / We couldn't read the group fund right now. Try saving again in a minute.
C51 | 21-21 | organizer, role change read failure | The approver change couldn't be proposed because the group fund couldn't be read. Try changing the role again in a minute.
C52 | 21-29 | page titles (Title Case rule, Tom 2026-11-07) | Group Fund / Set Up Group Fund / Link an Account You Already Have / Change Linked Account / Unlink Group Fund / Unlink the Group Fund from ‹group›? (modal title) / Propose a Payment / Payment Details (fallback) / Payment: ‹amount› to ‹recipient› / Change: Add ‹name› as an Approver / Change: Remove ‹name› as an Approver / Change: Change to Needing ‹k› of ‹n› Approvals / Shared Accounts / Create Shared Account / Approval Settings

## Codex: copy review

| id | verdict | rule | reason | proposed wording |
|---|---|---|---|---|
| C01 | OK | Setup exception; error formula | The setup message explains the problem and gives a next step. | |
| C02 | OK | Setup exception | This setup screen may name the network. | |
| C03 | CHANGE | Error formula | The failure message gives no next step. | No shared account was created. Try setting it up again. |
| C04 | OK | Button naming | The button names the action and the person being removed. | |
| C05 | OK | Button naming | The accessible name specifies what gets copied. | |
| C06 | CHANGE | Error formula | The refusal needs an actionable next step. | This account is someone else's shared account on this site. Ask someone who approves its payments to link it. |
| C07 | OK | Plain language | The approval count explains how payments work. | |
| C08 | OK | Plain language | The balance help uses familiar words. | |
| C09 | OK | Error formula | The message explains the failure and tells the person what to do. | |
| C10 | OK | Plain language | The confirmation explains what can happen next. | |
| C11 | OK | Setup exception; error formula | The setup message explains the problem and gives a next step. | |
| C12 | OK | Button naming | The accessible name specifies what gets copied. | |
| C13 | OK | Error formula | The message explains the failure and gives a next step. | |
| C14 | CHANGE | Link naming | “Do this” does not name the task. | Skip fund setup |
| C15 | CHANGE | Plain language | “ETH” alone does not explain the currency to a non-technical reader. | This draft uses a different currency. Enter the amount in ether (ETH), the currency used here. |
| C16 | OK | Plain language | The message explains where the existing proposal appears. | |
| C17 | CHANGE | Error formula | The fallback omits the failed check and a next step. | We couldn't check the latest settings; last time, ‹k› of ‹n› people needed to approve each payment. Reload this page to check again. |
| C18 | OK | Plain language | The message clearly explains why nothing was proposed. | |
| C19 | CHANGE | Error formula; numbers | The validation omits the problem and spells out a number. | No one is listed to approve payments. Add at least 1 person who can approve payments. / No organizers are listed to approve payments. Add at least 1 organizer who can approve payments. |
| C20 | OK | Approved terminology | “Public record” follows the terminology rule. | |
| C21 | CHANGE | Error formula | Both failure messages lack a next step. | Setting up the shared account didn't finish. Reload this page to check its status. / Setting up the group fund didn't finish. Reload this page to check its status. |
| C22 | CHANGE | Error formula | The final failure message gives no next step. | This change didn't go through, so nothing changed. Check your wallet, then send the change again. |
| C23 | CHANGE | Numbers | “One” must be written as a digit. | Accounts that need 1 or more people to approve each payment. |
| C24 | OK | Sentence case | These card titles correctly use sentence case. | |
| C25 | OK | Plain language | The card explains the approval requirement and how to get current information. | |
| C26 | CHANGE | Error formula; plain language | The failure is vague and gives no next step. | We couldn't get this account's details right now. Reload this page in a minute. |
| C27 | OK | Voice | Both role descriptions address the person directly. | |
| C28 | OK | Status labels | These brief status badges use plain words and sentence case. | |
| C29 | CHANGE | Numbers | The explanatory text spells out a number. | A shared account holds money that needs 1 or more people to approve each payment. |
| C30 | CHANGE | Error formula | The failure message gives no next step. | We couldn't finish setting up this account, so nothing changed. Wait for this page to finish loading, then try setting it up again. |
| C31 | OK | Error formula; community wording | The message explains the limitation and gives a location-neutral next step. | |
| C32 | CHANGE | Error formula | The error gives an instruction without stating the problem. | This amount is too high. Enter a smaller amount. |
| C33 | CHANGE | Error formula | The error exceeds the limit of 2 sentences. | This page needs to finish loading to use your wallet, so no group fund was set up. Wait for it to load, then try setting up the fund again. |
| C34 | OK | Progress message | The message states the uncertainty and explains that checking is underway. | |
| C35 | OK | Error formula | The message explains the uncertainty and gives a concrete next step. | |
| C36 | CHANGE | Plain language | “Moved past this one” relies on an unexplained technical sequence. | This action was sent or replaced. Reload this page to see which. |
| C37 | CHANGE | Error formula | The error exceeds the limit of 2 sentences. | The account is on the public record, but setup on this site didn't finish. Reload this page, then contact whoever looks after your community's site if setup still isn't finished. |
| C38 | OK | Error formula | The message identifies the wallet problem and gives a next step. | |
| C39 | OK | Voice | Both greetings are warm and explain what the person can do or find. | |
| C40 | CHANGE | Link naming | The link title lacks an action verb. | View your shared accounts |
| C41 | OK | Plain language | The message explains the proposed change and where it appears. | |
| C42 | OK | Plain language | The message explains the proposed change and where it appears. | |
| C43 | OK | Voice | Both messages explain the unchanged result without blame. | |
| C44 | OK | Plain language; numbers | Both warnings explain the future approval requirement using digits. | |
| C45 | CHANGE | Error formula | The error exceeds the limit of 2 sentences. | This page needs to finish loading to use your wallet, so no shared account was set up. Wait for it to load, then try setting up the account again. |
| C46 | OK | Plain language | The warning clearly explains the pending change's effect. | |
| C47 | OK | Sentence case | A tab label uses sentence case, and this single-word label complies. | |
| C48 | CHANGE | Plain language | “Moved past this payment” relies on an unexplained technical sequence. | Replaced / This payment has been replaced, so the group fund can't send it. Propose it again if it's still needed. / This payment has been replaced, so this account can't send it. Propose it again if it's still needed. |
| C49 | CHANGE | Plain language | “Read the account” describes a technical operation rather than understandable information. | We couldn't get the shared account's details right now. Try proposing the payment again in a minute. / We couldn't get the group fund's details right now. Try proposing the payment again in a minute. |
| C50 | CHANGE | Plain language | “Read the account” describes a technical operation rather than understandable information. | We couldn't get the shared account's details right now. Try saving your changes again in a minute. / We couldn't get the group fund's details right now. Try saving your changes again in a minute. |
| C51 | CHANGE | Plain language | “The group fund couldn't be read” uses technical phrasing. | We couldn't get the group fund's details, so the change wasn't proposed. Try changing the role again in a minute. |
| C52 | CHANGE | Title Case scope | The modal needs sentence case; the other page titles follow the capitalization rules. | Unlink the group fund from ‹group›? |

CHANGES: 23

## Claude (fresh instance): copy review

| id | verdict | rule | reason | proposed wording |
|---|---|---|---|---|
| C01 | OK | Error formula; network exception | Says what happened and what to do, on a setup screen where the network may be named. | |
| C02 | OK | Network exception | Only organizers or account creators see this setup screen, so naming the network is allowed. | |
| C03 | CHANGE | Error formula | It says what happened but gives no next step. | Setting up didn't go through, so no shared account was created. Try setting it up again. |
| C04 | OK | Buttons (accessible name) | Verb plus noun. | |
| C05 | OK | Buttons | Verb plus noun, and the ID appears where someone needs to check it. | |
| C06 | CHANGE | Error formula | The second sentence states a rule but not what this organizer can do next. | This account is already someone else's shared account on this site, so you can't link it. Ask one of its approvers to link it. |
| C07 | CHANGE | Voice / plainness | The second sentence has no subject and repeats the first. | Each payment is approved before it's sent. A payment needs ‹k› of ‹n› people to approve it. |
| C08 | OK | Voice | Plain, and the amount carries its currency. | |
| C09 | OK | Error formula | Uses the "our side" wording plus a next step. | |
| C10 | OK | Voice | Plain, and says what happens next. | |
| C11 | OK | Error formula | Says what happened and what to do. | |
| C12 | OK | Buttons | Verb plus noun. | |
| C13 | OK | Error formula | Uses the "our side" wording plus a next step. | |
| C14 | CHANGE | Buttons and links | "Do this later" has no noun and doesn't name what is postponed or where the link goes. | Set up group fund later |
| C15 | OK | Numbers (currency name) | Explains the situation and the next step, and the currency name is allowed. | |
| C16 | OK | Voice | Plain, and says where the change is and what happens next. | |
| C17 | CHANGE | Error formula | It shows a read failure without saying that reading failed or what to do. | We couldn't check the current settings. Last time we checked, payments needed ‹k› of ‹n› people to approve them. Reload this page to check again. |
| C18 | OK | Voice | Plain status message. | |
| C19 | OK | Error formula / no blame | Tells the person what to do without blaming them. | |
| C20 | OK | Jargon table | Uses "public record" correctly. | |
| C21 | CHANGE | Error formula | It says what happened but gives no next step. | Setting up the shared account didn't finish. Open it to finish setting it up. / Setting up the group fund didn't finish. Open it to finish setting it up. |
| C22 | CHANGE | Error formula | The failure line has no next step, and "change… changed" is clumsy. The other strings in this set are fine. | Sending the change / Sending… / Your wallet is sending the change. / Change sent. / Copy ID for this change / This change didn't go through, so nothing changed. Try sending it again. |
| C23 | OK | Voice | Plain description. | |
| C24 | OK | Sentence case | Card titles are correctly in sentence case. | |
| C25 | CHANGE | Plainness | "The latest" doesn't say the latest what. | Needs ‹k› of ‹n› people to approve a payment. / Open it to see its latest balance and payments. |
| C26 | CHANGE | Error formula | It has no subject, "this" is vague, and there's no next step. | We couldn't load this account right now. Reload the page in a minute. |
| C27 | OK | Voice | Plain role labels in second person. | |
| C28 | CHANGE | Plainness | "Setup not finished" and "Setup didn't finish" differ only in tense, so non-technical readers can't tell them apart. | Ready / Setup in progress / Setup didn't finish |
| C29 | CHANGE | Plainness | "Money that needs one or more people to approve" wrongly makes the money, not the payments, need approval. The heading and button are fine. | No shared accounts yet / A shared account holds money. One or more people approve each payment from it. / Create shared account |
| C30 | CHANGE | Error formula | It says what happened but gives no next step. | We couldn't finish setting up this account, so nothing was changed. Reload this page and try again. |
| C31 | OK | Error formula | Says what happened and what to do. | |
| C32 | CHANGE | Error formula | It gives the fix but not what was wrong. | This is more than the account can send. Enter a smaller amount. |
| C33 | CHANGE | Error formula (1–2 sentences) | It's 3 sentences, and errors are limited to 2. | Nothing was set up, because setting up a group fund needs your wallet and the page hadn't finished loading. Wait a moment, then try again. |
| C34 | OK | Voice | Short, honest progress state. | |
| C35 | OK | Error formula | Says what happened and what to do, in 2 sentences. | |
| C36 | CHANGE | Plainness | "Moved past this one" is technical shorthand that readers won't understand. | This was already sent, or another action replaced it. Reload this page to see which. |
| C37 | CHANGE | Error formula (1–2 sentences) / plainness | It's 3 sentences, and "record it" is easy to confuse with "public record". | The account is on the public record, but this site hasn't saved it yet. Reload this page, and if it still isn't set up, tell whoever looks after your community's site. |
| C38 | OK | Error formula | Says what happened and what to do. | |
| C39 | OK | Voice | Warm and plain. | |
| C40 | OK | Links | Names where the link goes. | |
| C41 | CHANGE | Voice / plainness | The passive "Adding ‹user›… is proposed" is stiff and hard to read. | You've proposed adding ‹user› as an approver of the group fund. It shows on the group fund page until it's approved and sent. |
| C42 | CHANGE | Voice / plainness | It has the same stiff passive as C41. | You've proposed removing ‹user› as an approver of the group fund. It shows on the group fund page until it's approved and sent. |
| C43 | OK | Voice | Plain, and says why nothing happened. | |
| C44 | OK | Numbers / voice | Uses digits and a plain warning. | |
| C45 | CHANGE | Error formula (1–2 sentences) | It's 3 sentences, the same issue as C33. | Nothing was set up, because setting up a shared account needs your wallet and the page hadn't finished loading. Wait a moment, then try again. |
| C46 | OK | Voice | Plain warning. | |
| C47 | OK | Sentence case (tab) | Tom approved this tab label, and it's correctly in sentence case. | |
| C48 | CHANGE | Plainness (member-visible) | "Moved past this payment" is technical shorthand that members won't understand. The "Replaced" badge is fine. | Replaced / Another payment or change from the group fund was sent in its place, so this one can't be sent. Propose it again if it's still needed. / Another payment or change from this account was sent in its place, so this one can't be sent. Propose it again if it's still needed. |
| C49 | OK | Error formula | Says what happened and gives a specific next step. | |
| C50 | OK | Error formula | Says what happened and gives a specific next step. | |
| C51 | CHANGE | Voice / plainness | The double passive "couldn't be proposed because… couldn't be read" is hard to follow. | We couldn't check the group fund, so the approver change wasn't proposed. Try changing the role again in a minute. |
| C52 | CHANGE | Page titles / plainness | Title Case is correct throughout, including the lowercase "a", "an", "the", "to", "of", "as" and "from" and the phrasal verb "Set Up". "Change: Change to Needing…" is awkward repetition. The other titles are fine. | Change: Need ‹k› of ‹n› Approvals |

CHANGES: 22

## Unaided read: the goal only

> Open your group's fund page and tell us how much it holds and when that was checked.

### Codex

AMOUNT: 0 ETH; USDC amount hidden / CHECKED: “Updated just now” / CONFUSING: The AI assistant covers the USDC balance, so I couldn’t confirm the full fund amount. / CONFIDENCE: medium

### Claude (fresh instance)

AMOUNT: 0 ETH. The USDC amount is hidden: the "AI assistant" pop-up covers that cell on desktop, and on the phone it covers the whole Amount column, so not even the 0 ETH shows there. On a test network, so it's not real money.

CHECKED: "Updated just now". There is no actual date or time, so I can't tell when "now" was. It probably means when the page loaded, or when someone last pressed "Refresh balances".

CONFUSING:
- The AI assistant panel opens by itself over the Balances table and hides the USDC amount (on the phone, all the amounts). I couldn't see a clear way to close it in the screenshots.
- "Updated just now" gives no timestamp, so I can't report a real check time or tell whether it's stale.
- The balance is 0 ETH, but a 0.05 ETH payment ("Seeds for the spring planting") shows "Ready to send". I'm not sure the fund can pay it, or whether the balance is wrong or out of date.
- Smaller things: the second approver shows only as "0xC3F4…5890", not a name. The "Test network" banner left me unsure whether these numbers mean anything.

CONFIDENCE: medium for the ETH amount, low for USDC and the check time.

## What was applied (21-29 follow-up, orchestrator rulings 2026-11-07)

Rulings: apply the 17 strings both models flagged. On the 11 splits, take the plainer or shorter version unless it loses meaning. C33, C37 and C45 become two sentences at most. Titles: the unlink modal stays Title Case, "Create a Shared Account", "Change: Need ‹k› of ‹n› Approvals". Done test-first (tdd-red/21-29-copy-*.txt).

### The 17 both models flagged

Where the two proposals differed, the choice and the reason are given.

| id | new wording | from | why |
|----|-------------|------|-----|
| C03 | "Setting up didn't go through, so no shared account was created. Try setting it up again." Group twin: "…so no group fund was created. Try setting it up again." | Claude | Keeps what happened, adds the next step. A retry is safe here (the button comes back). The group twin is the same message, so it changed too |
| C06 | "This account is someone else's shared account on this site. Ask someone who approves its payments to link it." | Codex | Shorter, and no "approver" jargon |
| C14 | "Skip fund setup" | Codex | Claude's "Set up group fund later" sits next to the primary "Set up group fund" and reads almost the same |
| C17 | "We couldn't check the latest settings; last time, ‹k› of ‹n› people needed to approve each payment. Reload this page to check again." (group: "organizers") | Codex | Two sentences with the next step. Claude's version was three sentences |
| C21 | "Setting up the shared account didn't finish. Reload this page to check its status." (group: "the group fund") | Codex | Claude's "Open it to finish setting it up" can't work: this alert is on the account's own page, with nothing to press |
| C22 | "This change didn't go through, so nothing changed. Propose it again if it's still needed." | adapted | Both models said "send it again". A failed receipt is final and the Send button stays hidden, so that step isn't possible. The next step is C48's, which is true here |
| C26 | "We couldn't load this account right now. Reload this page in a minute." | Claude | Shorter. "the page" became "this page", like the other copy |
| C29 | "A shared account holds money. One or more people approve each payment from it." (also the personal create page's intro) | Claude | Fixes the meaning: payments need approval, not the money. "One or more" stays a phrase, not a count (see C23) |
| C30 | "We couldn't finish setting up this account, so nothing was changed. Reload this page and try again." | Claude | Shorter |
| C32 | "This amount is too high. Enter a smaller amount." | Codex | Claude's "more than the account can send" is wrong: the limit is the largest number a payment can carry (fix 7), not the balance |
| C33 | "Nothing was set up, because setting up a group fund needs your wallet and the page hadn't finished loading. Wait a moment, then try again." | Claude | Two sentences (it was three), and shorter than Codex's |
| C36 | "This was already sent, or another action replaced it. Reload this page to see which." | Claude | Says what "replaced" means. Codex's "This action was sent or replaced" doesn't |
| C37 | "The account is on the public record, but this site hasn't saved it yet. Reload this page, and if it still isn't set up, tell whoever looks after your community's site." | Claude | Two sentences (it was three). Keeps "tell whoever looks after your community's site", like the other copy |
| C45 | "Nothing was set up, because setting up a shared account needs your wallet and the page hadn't finished loading. Wait a moment, then try again." | Claude | The personal twin of C33 |
| C48 | "Another payment or change from the group fund was sent in its place, so this one can't be sent. Propose it again if it's still needed." (personal: "from this account") | Claude | Codex's "This payment has been replaced" repeats the badge without saying what happened |
| C51 | "We couldn't check the group fund, so the approver change wasn't proposed. Try changing the role again in a minute." | Claude | Shorter, and keeps "approver change" |
| C52 | "Create a Shared Account"; "Change: Need ‹k› of ‹n› Approvals"; the unlink modal stays "Unlink the Group Fund from ‹group›?" | ruling | Codex's sentence-case modal title was not taken (orchestrator ruling) |

### The 11 splits

| id | result | reason |
|----|--------|--------|
| C07 | kept | The current text is as short, and its second sentence is the same approval line used on every screen |
| C15 | Codex: "This draft uses a different currency. Enter the amount in ‹symbol›, the currency used here." | Shorter and plainer. "ether" was dropped: the symbol comes from the network |
| C19 | kept | Shorter. It already says what to do, without blame |
| C23 | kept | The same length. "one or more" is a phrase, not a count, and reads plainer than "1 or more" |
| C25 | Claude: "Open it to see its latest balance and payments." | The short text loses meaning: "the latest" doesn't say what |
| C28 | kept | "Setup in progress" would be wrong for a set-up nobody is finishing |
| C40 | kept | Shorter. A title attribute names where the link goes |
| C41 | Claude: "You've proposed adding ‹user› as an approver of the group fund. It shows…" | Plainer (active voice), the same length |
| C42 | Claude: "You've proposed removing ‹user› as an approver of the group fund. It shows…" | The same as C41 |
| C49 | kept | Shorter |
| C50 | kept | Shorter |

### Scope: one string, several screens

Some flagged strings are also used on screens the review didn't judge. Each screen was decided on its own:
- "Couldn't read this right now." changed on the profile card only (C26). The group fund page keeps it as the alert's first line, under a body that says what to do and a "Refresh balances" button, and in a failed amount cell.
- "Last known: needs ‹k› of ‹n›…" changed on approval settings only (C17), where nothing else says the read failed. The group fund page and the profile card keep it, under an alert that says so.
- "Setting up the group fund didn't finish." changed in the approval settings alert only (C21). The group fund page already has a body line and a "Finish setting up the group fund" link.
- "This payment didn't go through. No money moved." wasn't reviewed, so it is unchanged.

### Guards

- CopyRulesTest::RETIRED (SSA, read by GT too) now bans the old wording that is gone from every screen, so it can't come back.
- PageTitlesTest's rule check now has "Create a Shared Account" and "Change: Need 2 of 3 Approvals" as good titles and "Create A Shared Account" as a bad one.
