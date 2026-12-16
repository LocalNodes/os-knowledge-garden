# Resume order, 28 November (laptop lead)

RESUME. The owner reset the usage allowance, answered the 26 November brief and is away until tomorrow morning, when the next brief is due. Plan nothing that needs him before then (no Coolify delete prompts, no drupal.org posts, no real money, no outside contact). This file replaces the "at resume" lists in my messages of 26 to 28 November where they differ. Record every numbered ruling below in the rulings register.

## Standing rules new since the pause

- R1 Administrator lockdown is parked for the pilot. A finding whose only actor is a site administrator or site manager is a launch-gate todo and blocks no cut or tag. Leaks between ordinary members, and wrong payments, still block. The allow-list cut 91c9a9f76 stays parked.
- R2 Prior art first. Every research step, plan and fix round on a design problem starts with a search for what open source already solved, and the plan says what was found and why we use, adapt or skip it. A plan without that section goes back.
- R3 Built pages match the approved drawing. A difference between a built page and its approved drawing is fixed before the owner sees it. It is never listed for him to accept. The only exception is a difference the lane cannot close with stock components; that one comes to me as one before/after picture with the reason, and I decide or redraw.
- R4 Stock components. Use Open Social's and Drupal's own components and styles, in the best-looking and most usable way they allow. No new custom CSS to chase a drawing's look; no CSS fix rounds. Layout, order, wording, flow and states must match the drawing.
- R5 Dev, test, staging and demo sites are throwaway. Nobody asks the owner about recreating one or about content lost on one, ever again. (A delete through the Coolify connector still shows him a prompt, so schedule recreates for when he is at his desk.)
- R6 One feature, one flow. Before a plan is cut, check whether another module already has a page for the same job; if two pages do one job for the member, the plan says how they become one.

## Owner's answers, by decision

1. Fee service: he wants paying by vote ON. Three things first, one branch on 5054f11, tests green, Codex twice: the watcher reads only finalized blocks (discover and questionAskedAt); tests and mutation entries that pin block <= finalized and the stored finalized flag; report what the watcher does with a proposal id containing U+241F, then make it compare the full on-chain question and hashes with the Snapshot proposal and treat a mismatch or the separator as invalid. Then the hand-over to me; I publish; the sites pin the image; paying by vote goes on at practice sites through module config and a fresh install (never drush config:set in the entrypoint). Real-money networks stay his. Also one page to me comparing our watcher with github.com/kleros/zodiac-bots.
2. Events: build the 15 screens. Going / You're going / Cancel my spot. A signed-out visitor's button never says Register. Members-only group event emails: one plain line and a link, no per-event toggle. Signing up without an account is ON (name and email enough): redraw that path first, with how the person later claims an account from the same email. The organizers list naming co-host and creator: upstream draft issue with a repro on plain Open Social, and a patch if small. The sign-up notice fix that is built and green: write its hand-over.
3. Decisions pages: 3 keep. 3a the quiet link. 3c build the redrawn set, BUT start with the screens that do not depend on the tab row, the sidebar or the assistant button; those three wait for item U below. 3e yes: a create form opened inside a group gets the group's header and tabs; and every fund and voting page lives inside the group frame: the lane lists each fund, payment, voting and set-up page that today opens outside it, and brings them in. 3d is NOT decided (he tentatively wrote organizer, thinking that was my recommendation; mine was nobody): the page stays hidden; I ask him tomorrow. 3b: neither "rest" nor "float" as drawn; see U.
4. Cover the fee yourself: fine, build the harder states, EXCEPT the way out of a stuck send. His point in short: if nothing reached the chain there is no reason for a new decision, send the transaction again. The lane writes one paragraph on why the drawing re-proposes at all (which approval, hash or nonce cannot be reused, and when). Redraw: resend first whenever the approved transaction is still valid; a new decision only when it cannot be reused, and then as a prefilled copy the organizer only confirms. Money path: plan, Codex twice, tests, as usual.
5a. Sign-in look: merge; next cut.
5b. Site manager's jobs: build it, with the "your report went through" message.
5c. One door: NOT approved. He asked for better work; the approved drawings look better than what was built; the result feels sloppy. The built form stays out of every cut. The one-door lane does a fix-to-drawing pass under R3 and R4: all six listed differences closed, first the member named in the summary line only after a save. Then one page of side-by-side pictures (approved, built) to me. His second point, twice: proposing and voting feel split in two; see U.
5d. Not answered. Proposals feed and newsletter stay out of every cut.
6a. Delete thread removes the thread only for the person pressing. Build it. The messages module still goes in no cut.
6b. See R5. Nothing to do; the allow-list cut is parked.
6e. A group nobody may find answers "not found", not "access denied": a todo at pilot grade; if the change is small it rides in the next cut after Codex. A members-only group shows no public item for the pilot; its communication stays inside. If any lane is building a public item for members-only groups, stop that part and tell me.

## U: one design proposal, for tomorrow's brief

One worker with the design skills, research first (R2: how comparable products do it, with pictures), then drawings on our real pages at phone and desktop width, stock components. Three questions, one set, because they touch the same group frame:

- U1 The assistant button. Fact from a live page: it is a bar fixed to the bottom right (position fixed, bottom 0, right 20px, about 276 by 44 at desktop width). First measure it at a real phone width on a live site and say what it covers. Then draw three: today's bar; a speech-bubble button with a notification dot; a tab on the screen edge that opens a side drawer. His references are in lead-handoff/owner-inspiration-1127/. He leans to the tab and drawer and says he ignores bottom-right chat buttons; he is open to what the research says. Give a recommendation with reasons.
- U2 Decisions and Votes. Today they are two tabs from two modules: Decisions (localnodes_consensus: agree, stand aside, block, a site record) and Votes (safe_governance_group: votes on paying from the fund, on the public voting service). They were planned apart under the 11 November ruling (record consensus, pay by a separate vote); one door then made a passed decision that names an amount and a payee the payment. Show the member's path today across both tabs with real screenshots of every Votes screen (he has not seen them as a set). Then draw the path as one: my lean is a single Decisions tab where a decision that pays shows its vote and payment inside its own card, and no Votes tab once one door ships. Say what would be lost.
- U3 The group sidebar. On decision, fund and voting pages it could show what matters there: open decisions, newest results, the fund's balance, a Create decision button. Draw one uncluttered version and say whether it replaces or adds to today's block.

## Other work, in this order after the above are staffed

- G Gemini table: no lane starts a fix from chief/GEMINI-BACKLOG-1126.md. One reader makes a triage table of the 33 highs for me: file, one-line finding, the actor (administrator or site manager only; ordinary member; anyone), published or not, how realistic for a pilot site, proposed bucket (launch-gate todo; pilot todo; blocks a cut or tag). Reconcile the count on published code (the message said 12, its list adds to 10). I rule on the table. Two runs go ahead now without waiting: who-is-coming for an event's author who left a members-only group (events lane), and held steps released when a members-only group's fund is unlinked, replaced or the group deleted (accounts lane).
- A Accounts: the test that installs safe_smart_accounts alone and walks create account and send payment; no new group logic in accounts. The lock bump for alpha10 to alpha12 waits for my ruling on the triage table.
- S Sign-in research, two short notes to me: (1) does WaaP give the site the member's email in a form the server can verify (a signed claim or a server-side lookup)? Only then may the email step be skipped; a value sent by the browser is prefilled and still verified. (2) password-less sign-in for sites with web3 off and as the fallback when WaaP is down: which maintained Drupal modules do one-time email links or codes, and how Open Social treats them. No build; screens come later.
- D Decisions in Every Group: check the two red tests against hub main, then carry on with the build.
- T The fund and voting tag batch, as owed.
- P Reader tables: the 26 patches/issues drafts (project, still needed, already reported upstream by someone else, ready to post); the list of places where we wrote our own code for something a maintained upstream project already does.
- Roadmap: add the post-pilot phase "the accounts module knows nothing about groups".

## The next brief

Tomorrow by 06:00 desktop time: one file to me with what shipped, what is built and unreleased, and each lane's questions for the owner as question files. Rules for what goes to him, from his answers to this brief: only real choices of look, flow or policy; no question about a throwaway site; no built-versus-drawn difference (R3); every picture pair marks the difference so it can be seen at a glance; a video is under eight minutes or it is split.

## Publishing while he is away

Cuts go out on the usual gate (tests green and Codex twice on the same ref, review files and verdict lines named in the hand-over, my word scan). Nothing held above enters a cut: one door's form, the feed, the newsletter, the messages module, the allow-list cut.
