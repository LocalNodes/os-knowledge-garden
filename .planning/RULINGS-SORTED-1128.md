# Rulings sorted for the prototype (28 November 2026)

Sorted by Sol (codex, read-only) from RULINGS-REGISTER.md and the owner's go file of 28 November, which wins. 165 standing, 37 superseded, 59 parked for a later milestone, 0 open conflicts. Builders read part 3 ("What the prototype must obey") instead of the whole register; where a row is unclear it is marked STANDING and says so. Not checked line by line by a person.

# Rulings after the 28 November re-cut

## 1. Ruling-by-ruling table

There are **261 distinct ruling IDs** in the supplied register; its count headings are outdated.

The owner’s evening file wins. Later owner decisions replace earlier ones; a lead’s choice cannot override the owner. Status describes what applies now, not whether the code is built or tested.

A STANDING row may retain only part of an older ruling; the replaced part is named. PARKED means no new prototype work, while keeping protections already shipped. An unclear STANDING row does not approve an unanswered option.

**Result: 165 STANDING, 59 PARKED, 37 SUPERSEDED, no unresolved prototype CONFLICT.**

| ID | One-line summary | Status |
|---|---|---|
| S1 | Keep one sign-in panel offering email, social sign-in and the person’s own wallet. | STANDING |
| S2 | The released sign-in work came from the main development branch, not a temporary fix branch. | STANDING |
| S3 | The sign-in provider’s licence does not hold up the shipped module. | STANDING |
| S4 | Use the sign-in provider’s production service by default, including on practice sites. | STANDING |
| S5 | Say “Sign in” and “Use a browser wallet” in ordinary words. | STANDING |
| S6 | Block the first account after installation; retain existing protection without reopening staff lockdown. | STANDING |
| S7 | Describe the sign-in service as shipped; do not repeat obsolete sandbox claims. | STANDING |
| S8 | Prefill name and email from social sign-in and offer an expert view when choosing a username. | PARKED — pilot; extra sign-in polish. |
| S9 | The older funds-site sign-in rule omitted the emailed-link fallback. | SUPERSEDED — S11; password sign-in remains available on funds-off sites. |
| S10 | Offer “Hacked or phished? Get help” wherever a person is about to sign. | STANDING |
| S11 | Funds sites offer the provider, a browser wallet, then an emailed link; funds and votes still require wallet proof. | STANDING |
| G1 | Keep existing limits on staff reading private groups; extra lockdown is deferred under R1-1128 and A13-1128. | STANDING |
| G2 | Protect privacy through access rules; disclose unavoidable host access without promising protection stock cannot provide. | STANDING |
| G3 | House members read; a chosen list responds; individual records start house-only. | PARKED — tighten; the later House recipe does not expand the meetup prototype. |
| G4 | A former member keeps reading their own pages, without editing, replies, reactions or notices. | PARKED — tighten, under A13-1128; the contrary test is a code finding. |
| G5 | Former commenters get no continuing access; removal for safety may also close an author’s reading. | PARKED — tighten, under A13-1128. |
| G6 | One site serves one organisation or a network of like groups; a directory of sites comes later. | STANDING |
| G7 | Nested groups are possible, but building them remains deferred. | PARKED — tighten; cross-site work belongs to federation. |
| G8 | Offer group shapes and helpful questions without declaring other kinds of group invalid. | STANDING |
| G9 | Hide member email addresses from other members by default; members may reveal theirs and organisers may read them. | STANDING |
| G10 | Do not offer direct messages before their privacy is adequate; A6-1128 still keeps that module out. | STANDING |
| G11 | Signed-out visitors must not learn the name of a hidden group; preserve stock protection. | STANDING |
| G12 | Unclear: the Colorado site with city groups was tentative, not an approved site structure; demo names stay invented. | STANDING — unclear. |
| G13 | Unclear: organisations are separate records or Groups, but the owner has not chosen between them. | STANDING — unclear; no new organisation feature authorised. |
| G14 | Open and community-visible groups may publish public items; members-only groups follow G18 and A6-1128. | STANDING |
| G15 | Replace broad staff permissions with an explicit approved list. | PARKED — tighten, by R1-1128; keep restrictions already shipped. |
| G16 | Limit a departed author’s reading to replies written before departure. | PARKED — tighten, under A13-1128. |
| G17 | Keep site-manager moderation and reporting outside private groups; extra private-group handling is deferred by A13-1128. | STANDING |
| G18 | Members-only groups stay closed despite an item’s setting; public-item markings apply to open and community groups. | STANDING — keep stock privacy; extra hardening is parked by A13-1128. |
| E1 | Show US-style dates and times in the viewer’s time zone and name the zone. | STANDING |
| E2 | A gathering or conference may eventually have its own site shape. | PARKED — tighten; no extra event-site recipe in the meetup prototype. |
| E3 | Let someone take an existing group tour within any group. | PARKED — pilot; no new tour required for the prototype. |
| E4 | The original event-default rule used installation settings alone. | SUPERSEDED — E14 and E15; the evening file then requires checking stock before adding code. |
| E5 | Send event details and a corrected calendar file in confirmations. | SUPERSEDED — E13 defines which events may send details; keep the calendar-file corrections. |
| E6 | Event attendance originally required an account and prohibited account-free sign-up. | SUPERSEDED — A2-1128 permits name-and-email attendance without an account. |
| E7 | Notify the organiser when someone signs up, observing E13’s privacy limits. | STANDING |
| E8 | Enable capacity and attendee export; E16 supplies the final export access rules. | STANDING |
| E9 | Show both creator and co-hosts; A2-1128 treats the stock fault as an upstream issue with a small patch if feasible. | STANDING |
| E10 | Fix the phone attendee list, calendar layout and assistant button covering text using stock components. | STANDING |
| E11 | Add day-before reminders and an events-group filter after the pilot starts; waitlists and repeating events remain later. | PARKED — pilot for reminders/filter; tighten for further event features. |
| E12 | Prove real email delivery on staging before handing the site to the pilot. | STANDING |
| E13 | Full event mail details are allowed only for events any member can read; private-event mail is one line and a link. | STANDING |
| E14 | Event visibility starts from the group’s visibility; public means publicly visible, regardless of how membership is approved. | STANDING |
| E15 | A custom event module was prescribed for starting choices, without changing site-wide visibility. | SUPERSEDED — evening file: check stock first and add code only for a proven gap; retain the site-wide visibility restriction. |
| E16 | Attendee export goes to creator and co-hosts, plus site managers outside members-only groups; other organisers are refused. | STANDING |
| E17 | Returning account holders land enrolled at the event; password setup is offered only where funds are off. | STANDING — A2-1128’s guest path remains available. |
| E18 | Ask for the site’s time zone, save it at install and use it for new accounts. | STANDING |
| L1 | Check licence and rights when importing material rather than choosing from an organiser’s licence list. | PARKED — pilot; retain the built import rules. |
| L2 | Imported material starts as a Reference page. | PARKED — pilot; no new import work in the prototype. |
| L3 | Keep the existing assistant’s input-length and per-person/address usage limits. | STANDING |
| L4 | Assistant answers must not invent claims, leak private content or misattribute sources; cautious answers are acceptable. | STANDING |
| L5 | Keep Gemini as the default; do not reopen model selection. | STANDING |
| L6 | Put the question box first, cite answers, label unadopted examples and keep money actions outside the assistant. | STANDING |
| L7 | Name it after the community, label it as AI and allow the community to rename it. | STANDING |
| L8 | Keep editable how-to pages in the library and explain that the assistant answers from them. | STANDING |
| L9 | An assistant may later prepare permitted management actions, each confirmed by the person. | PARKED — tighten. |
| L10 | Add OpenAI as another direct provider. | SUPERSEDED — L5; provider choice remains deferred. |
| D1 | Consensus once required a separate money proposal; the blockable-payment experiment was only a later idea. | SUPERSEDED — D20 replaces the separate step; the experiment remains parked for tighten. |
| D2 | Creating a house originally had a separate preview-and-confirm step. | SUPERSEDED — D32 puts the preview in the creation form and uses Save as confirmation. |
| D3 | The group’s rules set participation and deadlines; changing those rules is itself a decision. | STANDING |
| D4 | A block on a proposal needs a written reason; the evening file’s one-tap sense check needs no writing. | STANDING |
| D5 | Responses may change while open; closing early requires everyone to agree. | STANDING |
| D6 | The house default requires two-thirds to respond, at least one agreement and no block. | PARKED — tighten for new House work; preserve existing consensus without building the later House recipe. |
| D7 | Advanced decision settings separately control the minimum response and agreement levels. | STANDING |
| D8 | Show the outcome, its reason, response counts and closing time. | STANDING |
| D9 | Changing proposal text starts a linked round and preserves the previous answers. | STANDING |
| D10 | A decision recorded from a meeting names the body, method, minutes and human confirmer. | PARKED — pilot; meeting-record entry is beyond the first online journey. |
| D11 | Give each group a Decisions page; the separate decision-feed work remains held under A5-1128. | STANDING |
| D12 | Decision emails are short and link back to the site. | STANDING |
| D13 | The entire house canvas was once approved as the next build. | SUPERSEDED — evening file’s meetup cut; D32 retains the stated editable defaults, while the House recipe is later. |
| D14 | Automatically choosing voters originally depended only on the group’s main join setting. | SUPERSEDED — D32: any free route into the group means the organiser chooses who decides. |
| D15 | Contribution may later affect votes, with fading weight; keep the stored voting method separate from future weight calculations. | PARKED — tighten for voting changes; attestations belong to federation. |
| D16 | Unclear: the request to explore written rules and hierarchies chose no hierarchy design; the evening file approves agreements only. | STANDING — unclear beyond the approved agreements work. |
| D17 | A spending decision must state a maximum amount. | STANDING |
| D18 | Sign every consensus response and publish a fingerprint of each closed decision, without exposing private contents. | PARKED — tighten; the approved drafts move fingerprints out of the prototype. |
| D19 | Publish proposals in the activity feed, within their permitted audience. | PARKED — pilot; A5-1128 holds the separate feed work, without preventing the approved discussion-to-decision link. |
| D20 | A passed decision naming amount and payee starts its payment without making a second proposal. | STANDING |
| D21 | Do not publish members-only decisions to Snapshot; private voting research comes later. | STANDING — retain refusals already built; A13-1128 parks new private-group hardening. |
| D22 | Add independently checkable, unchangeable vote records and personal receipts before exploring more elaborate proofs. | PARKED — tighten, with the fingerprint work. |
| D23 | Unclear: the promise about what decision proofs establish was rejected and no replacement wording was approved. | STANDING — unclear; make no new proof promise. |
| D24 | Community-visible groups may publish Snapshot votes, with the existing first-publish notice. | STANDING — only where the optional practice fund uses that path. |
| D25 | Non-members see decision outcomes and counts; group members see names and answers; published Snapshot votes are public. | STANDING |
| D26 | The old One Door canvas was the complete contract for the old money phases. | SUPERSEDED — A5-1128 holds the mismatched form; evening file replaces the old build scope with the meetup journey. |
| D27 | Hold fingerprint publication if a response came from outside the opening list of eligible members. | PARKED — tighten, with fingerprint publication. |
| D28 | Hide the payee’s identity from outsiders and warn that readable decision titles/text are visible outside the group. | STANDING |
| D29 | Hide proposer and facilitator names from people outside the group, including outside site managers. | STANDING — keep existing protection; staff-only hardening follows R1-1128. |
| D30 | A discussion card cannot outgrow its source’s audience; outsiders see comment counts, not the group’s discussion. | STANDING |
| D31 | Keep setup details with members and fund approvers; its old sending permission is replaced by F40, with payment reading refined by F56. | STANDING — surviving setup and access rules only. |
| D32 | Every group gets Decisions and editable defaults; creation uses one Save, and any free join route requires chosen decision-makers. | STANDING |
| F1 | Cover fees by default; an authorised person may choose to pay them, without making ordinary members fund unrelated steps. | STANDING — as amended by F41 and F42. |
| F2 | The community funds its fee account; the host company does not fund communities. | STANDING |
| F3 | Funds and Decisions were to be enabled for every first pilot. | SUPERSEDED — evening file: Decisions remain, but the practice-fund recipe is optional; U14 still governs demo defaults. |
| F4 | Practice the money flow before opening a real fund; a dedicated tour can wait. | STANDING |
| F5 | (Withheld from the public copy: a ruling on legal stance.) | PARKED — pilot; prototype and team work use practice money only. |
| F6 | Real-money networks must be supported by both the account system and the sign-in wallet. | PARKED — pilot. |
| F7 | Preserve both community-covered and organiser-paid creation; registering a fund must not depend on who paid or on voting setup. | STANDING — real-money use remains later. |
| F8 | Approvers are chosen by the group, starting with the organiser; never assume a fixed two-out-of-three arrangement. | STANDING |
| F9 | Every payment originally needed a prior linked decision without exception. | SUPERSEDED — F24 permits an explicitly enabled small-payment exception; D20 removes duplicate proposals. |
| F10 | The small-payment exception was initially unanswered. | SUPERSEDED — F24. |
| F11 | Suggest a second approver before real money, without blocking the group. | PARKED — pilot, before real-money use. |
| F12 | Show practice amounts in dollars, with practice USDC underneath. | STANDING — the later, specific practice-display ruling replaces F13’s blanket token-name ban for this display. |
| F13 | Keep ordinary money screens plain and amounts in dollars; the host never holds funds and technical facts are deliberately opened. | STANDING — F12 supplies the later practice-unit exception. |
| F14 | Network names were allowed on organiser setup screens. | SUPERSEDED — W1 moves those names into the closed explanation. |
| F15 | Keep transaction operation and fee-limit controls in an administrator-only details section. | STANDING — wording follows W1. |
| F16 | Keep our testing on test networks and add no real-network listing before the owner chooses one. | STANDING |
| F17 | Groups choose a real-money waiting period of at least an hour; the owner still chooses the wider launch settings. | PARKED — pilot, before real-money use. |
| F18 | (Withheld from the public copy: legal work.) | SUPERSEDED. |
| F19 | Unclear: no host usage fee has been decided. | STANDING — unclear; do not add a fee. |
| F20 | Do not make literal guarantees about payment enforcement that the underlying money system does not provide. | STANDING — W21 permits ordinary descriptions of normal use. |
| F21 | Voting replaces direct payments in the site, except an enabled F24 small-payment allowance. | STANDING — the row’s recorded 24 November clarification resolves the old proposal. |
| F22 | A passed payment vote is its decision; show no demo payments before payment refusal and decision-link safeguards land. | STANDING |
| F23 | Practice funds were to use test ETH without a practice token. | SUPERSEDED — F12. |
| F24 | Small payments without a decision start off, with a zero limit and no controls shown; enabling or changing them requires a decision. | STANDING — additional allowance work can wait for pilot. |
| F25 | The earlier practice token was named Practice Money, symbol PRACTICE. | SUPERSEDED — F12. |
| F26 | Payment rows say Amount, Paid from and Pay to, using names instead of exposed addresses. | STANDING |
| F27 | Group fee contributions may later determine each group’s fee allowance. | PARKED — pilot. |
| F28 | Groups may later run matching rounds that favour broad small-donor support; these use real money. | PARKED — tighten. |
| F29 | Explore an Open Collective-style community funding route; no implementation has been selected. | PARKED — tighten; exploration is not build approval. |
| F30 | Explore reserves funded from dues and possible community currencies. | PARKED — tighten; the idea is not an approved design. |
| F31 | Unclear: “approver funds first, start small” is a leads’ recommendation, not the owner’s ruling or a new real-money gate. | STANDING — unclear. |
| F32 | Begin a community fund with organisers, then transfer ownership toward the groups. | PARKED — pilot; evening file removes compulsory fund creation from funds-off prototype sites. |
| F33 | Earlier rules allowed sending based on group payment permission or approver status. | SUPERSEDED — F40 defines senders; F55 and F56 refine payment access. |
| F34 | (Withheld from the public copy: a legal view on funding rounds.) | PARKED — tighten, with F28. |
| F35 | An unreadable fee-status check originally prevented offering the person’s own payment path. | SUPERSEDED — F42, F52 and F53; a status read alone still makes no offer. |
| F36 | Group funds temporarily withheld the option to pay a fee oneself. | SUPERSEDED — F39 withdrew the interim hold. |
| F37 | The older send-hold plan required strict clearing before retrying a payment. | SUPERSEDED — A10-1128 replaces the strict exit; F42 and F51 replace narrower answers; evening file bounds the held fix. |
| F38 | Refuse payments from funds shared by several groups until their decision authority is settled; record the misleading refusal text as a gap. | STANDING |
| F39 | The fee offer returned only for definitely uncovered networks, accepting a possible small wasted fee. | SUPERSEDED — F41 and F42 widen the offer; H41 retains the small-fee rule, subject to the evening accounts-release rule. |
| F40 | Only the fund’s approvers and payee may send through the site; site rank grants no extra sending power. | STANDING |
| F41 | Keep the fee service optional and allow authorised people to continue with their own wallet when covering is absent or fails. | STANDING — do not expand the prototype into every later money workflow. |
| F42 | When status is unknown, try the fee service; a failed actual send can lead to the authorised person’s own-fee option. | STANDING — where the optional practice-payment path uses it. |
| F43 | A possibly sent payment originally required a do-nothing replacement to get past it. | SUPERSEDED — A4-1128 and A10-1128 require resend first when the approval is reusable. |
| F44 | Explain plainly whether the community fee account is not answering or has run out before offering self-payment. | STANDING |
| F45 | Offer self-payment on a group payment only to F40’s approvers and payee. | STANDING |
| F46 | Without the fee module, every voting step should offer the person’s own wallet. | PARKED — pilot for completing all voting steps; F41 remains the rule for prototype paths used. |
| F47 | Use the last fee-service address for the voting host check; pause when none was ever read. | STANDING — unclear how the never-configured case meets F41; no new dependency is approved. |
| F48 | An organiser reporting a vote result puts up the deposit, receives its return and is told the amount. | PARKED — pilot; completing result-reporting fallback is outside the minimal payment link. |
| F49 | A wrong result may go unchallenged while the fee service is down; explain this accepted limitation. | PARKED — pilot; no wider safety promise is approved. |
| F50 | New sign-up sites retain the existing failed-ready check when the fee service is down. | PARKED — pilot; paid self-serve launch is not a prototype prerequisite. |
| F51 | The same browser may report that its wallet refused and release its attempt; explain that self-payment needs funds in the wallet. | PARKED — pilot, with the smaller send plan; do not expand the bounded held fix. |
| F52 | A do-nothing replacement may offer self-payment regardless of the fee-status check. | PARKED — pilot; A10-1128 makes replacement a fallback, not the only exit. |
| F53 | A broken covering setting makes Send ask the fee service, rather than itself offering self-payment. | STANDING — where this existing setting is used. |
| F54 | Hide every private-group fund detail from outsiders, with the later F56 approver exception. | PARKED — tighten, under A13-1128; retain protection already shipped. |
| F55 | Refuse all payment answers before returning details to someone who lacks access; render allowed public summaries separately. | STANDING — ordinary payment privacy still matters on open-group paths. |
| F56 | A named approver may read only their chosen fund’s payments, even without group membership, without gaining other group access. | STANDING — extra private-group hardening is deferred under A13-1128. |
| U1 | The recorded offer is three free months, then $49 per site per month, with separate setup pricing for pitches. | PARKED — pilot; no paid-sign-up build is required now. |
| U2 | Price by community/site, never by group. | STANDING |
| U3 | Unclear: pricing for a many-house co-op is undecided. | STANDING — unclear; no new price authorised. |
| U4 | A lapsed free pilot gets 30 days and written notice before removal. | PARKED — pilot. |
| U5 | Only failed first payment or a twice-failed build automatically deletes a customer site. | PARKED — pilot; throwaway development sites follow R5-1128 instead. |
| U6 | Show payment confirmation only to the browser that started that sign-up. | PARKED — pilot, for paid sign-up. |
| U7 | Charge after the site is live; free pilots still enter a card. | PARKED — pilot, for self-serve sign-up; it does not block a manually provisioned prototype. |
| U8 | Give gentle, editable defaults with a separate advanced path. | STANDING |
| U9 | Only the owner opens public sign-ups. | STANDING |
| U10 | Paid sign-ups stay closed until the repair command lands; the record does not name who ruled it. | STANDING — unclear authority; retain the existing gate. |
| U11 | Recipes and setup were once prescribed as a universal post-launch wizard. | SUPERSEDED — D32 removes the later group-setup screen; evening file uses recipes beside the install profile. |
| U12 | Keep a spare ready-built site for faster future sign-up. | PARKED — tighten. |
| U13 | Capacity is the owner’s number; fix allocation fairness before reaching 50 sites. | PARKED — pilot; retain existing capacity rather than raising it for the prototype. |
| U14 | New demo sites start with practice funds and the corresponding sign-in panel; ordinary sign-up sites keep their own choice. | STANDING — demo default, not a requirement to enable funds on every site. |
| X1 | Keep the promise that a community can export and move its site. | PARKED — tighten; preserve existing export work without adding migration to this journey. |
| X2 | Export belongs behind a settings button rather than requiring a customer command. | PARKED — tighten. |
| X3 | Keep readable exports separate from encrypted moving copies; private data must not be exposed to the carrier. | PARKED — tighten; cross-site group movement belongs to federation. |
| X4 | Whole-site exports were temporarily allowed with notices to group organisers. | SUPERSEDED — X3 and the recorded export-off/readable-copy decision. |
| X5 | A departing group keeps its own fund and should later be able to move its group elsewhere. | PARKED — federation. |
| X6 | Never put protected passwords into a readable export or offer a switch that restores them. | STANDING — preserve the existing export restriction. |
| W1 | Use plain labels; put network names and technical explanations in one closed “How this works” section. | STANDING |
| W2 | Write for an ordinary neighbour; keep optional technical facts together rather than rewriting for insiders. | STANDING |
| W3 | Start a mockup from the real screen and identify only the new parts. | STANDING — routine stock work follows the evening file’s review rule. |
| W4 | The public home page may describe the finished offer before launch, while tracked missing promises keep sign-ups closed. | STANDING — this exception does not remove demo labels or payment-truth rules. |
| W5 | Do not introduce worries about hidden technology or costs that the reader never knew existed. | STANDING |
| W6 | Keep the shared memory, fund and say positioning; the lead owns routine site wording. | STANDING |
| W7 | The owner approved shipping the landing page; no repeat approval is needed for that old decision. | STANDING |
| W8 | Communities can share any purpose; do not default to a bioregional identity. | STANDING |
| W9 | Co-ops were once the first customer target. | SUPERSEDED — W17 and the evening file’s meetup-first pilot ladder. |
| W10 | Keep civic wording nonpartisan and make funds understandable without specialist words. | STANDING |
| W11 | Villages and funders were once proposed as the first focus. | SUPERSEDED — evening file: meetup, then shared house/workspace, then housing co-op. |
| W12 | Do not add fraternity or sorority houses as a target segment. | STANDING |
| W13 | Use Title Case for page titles and sentence case for buttons, labels and prose. | STANDING |
| W14 | Keep the existing LocalNodes name and brand where stock supports it; do not add custom styling to reproduce old drawings. | STANDING — styling is narrowed by R4-1128 and the evening file. |
| W15 | Label demos as demos and keep claims truthful; only the home-page prelaunch wording has W4’s exception. | STANDING |
| W16 | Name the company Panarch LLC. | STANDING |
| W17 | Start with the blockchain meetup, not a housing co-op; the owner handles sharing the link. | STANDING |
| W18 | All outreach originally waited for a complete outreach package. | SUPERSEDED — W17 and DC9 allow shared links; evening file keeps contact with the owner. |
| W19 | Explore serving anonymous recovery fellowships. | PARKED — federation; no prototype audience expansion. |
| W20 | Explore connecting with Bonfires; only the owner opens that conversation. | PARKED — tighten. |
| W21 | Describe normal fund use naturally; fix small inaccuracies without asking, but take new public promises to the owner. | STANDING |
| W22 | Technical language is acceptable with the owner, and video briefs are available when requested. | STANDING — this requested file still uses plain English. |
| W23 | Call the initial shared group “<Community name> Commons”, without a duplicate Commons suffix; allow renaming. | STANDING |
| DC1 | Demos were required to demonstrate every feature. | SUPERSEDED — evening file limits the prototype to the meetup journey; U14 retains practice-funded demo defaults. |
| DC2 | The house demo’s content matches the Willow House landing example. | PARKED — pilot; keep existing content without making house-demo completion a prototype dependency. |
| DC3 | Additional demos show like groups together: houses, market vendors or neighbourhood blocks. | PARKED — pilot for the house example; tighten for additional shapes. |
| DC4 | New demos use matching addresses; Boulder retirement is replaced by DC7, while other replacements need their own completion. | STANDING — its Boulder-retirement clause is superseded by DC7. |
| DC5 | Keep old demo modules; retire their hosted sites only when replacements are ready, with DC7’s Boulder exception. | STANDING |
| DC6 | Demo sites may be recreated freely and need no retained content or backups. | STANDING |
| DC7 | Keep the Boulder demo linked and enable practice funds there. | STANDING |
| DC8 | Rehearse and record any demo shown to the Boulder hub before showing it. | STANDING |
| DC9 | Keep the house demo for later outreach; any shared demo and landing page must make sense without a walkthrough. | STANDING — full house-demo completion is parked for pilot. |
| H1 | Workers, tests and demos use test networks, test keys and practice money only. | STANDING |
| H2 | Public code changes use one squashed, code-only pull request per sync; planning files remain private. | STANDING |
| H3 | Tests and review reads govern release; H41 narrows ordinary blocking findings and the evening file forbids open HIGH payment findings in accounts. | STANDING — retain the bounded fix round and reviewer-proposed fixes; H40 specifies the reads. |
| H4 | Routine installs and releases need no owner approval; reserved spending, real money, stable releases, public promises and other listed decisions remain his. | STANDING |
| H5 | Laptop-lead messages carry the owner’s go-ahead except for spending, real money and public promises. | STANDING |
| H6 | The owner previously reviewed the look and flow of all builds through mockups. | SUPERSEDED — evening file: routine stock work ships; only a new pattern goes to him first, with a weekly running-site look. |
| H7 | Work briefly moved from GSD to job cards. | SUPERSEDED — H34 restores GSD; evening file expressly prohibits job cards. |
| H8 | For published modules, use cheap update steps; otherwise say to install fresh. | STANDING — H39 specifies small database-structure updates. |
| H9 | Existing money modules use their approved drupal.org release route when required checks pass. | STANDING — evening file keeps the two new modules in the repository until after pilot. |
| H10 | Leads own the roadmap; the ETHBoulder date was a working target, not permission to enlarge the prototype. | STANDING — evening file fixes milestones and the pilot ladder. |
| H11 | Defer unlikely pilot cases; fix ordinary leaks, wrong payments and broken member-facing paths under the later release rules. | STANDING — R1-1128, A13-1128 and the evening accounts rule refine this. |
| H12 | The owner is not a manual tester or verifier. | STANDING |
| H13 | Every piece of interface work previously required a preview before build. | SUPERSEDED — evening file requires owner review only for new patterns. |
| H14 | (Withheld from the public copy: legal work.) | PARKED — pilot. |
| H15 | Keep the recorded $10 cap on each paid AI project. | STANDING |
| H16 | Unclear: no update-service promise is approved until a real update has proved the routine. | STANDING — unclear promise; the owner retains it. |
| H17 | Use GSD’s plan review, as restored by H34. | STANDING |
| H18 | Give idle coding workers useful work; the Gemini reviewer reads only, and changing its paid plan is spending. | STANDING |
| H19 | Apply tool updates at a clean stop and pin them; the evening file puts the Open Social upgrade in its own issue. | STANDING |
| H20 | Clean up finished work and remove disposable local sites freely. | STANDING |
| H21 | Monitor workers so stalled work does not sit unattended. | STANDING |
| H22 | When the owner must do something, put the terminal command first. | STANDING |
| H23 | A request for the lead’s recommendation delegates ordinary choices; decide, record and report, except spending, legal and real money. | STANDING |
| H24 | Existing upstream contributions require an outside read, disclosed AI use and the recorded owner check of the post. | STANDING — no new-module publication project before pilot. |
| H25 | Routine alpha and beta releases of existing modules need not wait for the owner. | STANDING — subject to H40 and the evening file’s new-module boundary. |
| H26 | Older cross-provider release-review requirements applied more broadly. | SUPERSEDED — H40 sets the test-site rule and retains owed Gemini reads before real money. |
| H27 | Review and merge ordinary technical pull requests without waiting for the owner. | STANDING |
| H28 | Keep Docker work off the laptop. | STANDING |
| H29 | Use Orca for day-to-day coding-worker work. | STANDING |
| H30 | Search earlier rulings and designs before new plans or questions; record assumptions and treat missing approved behaviour as a finding. | STANDING — use the current process, not job cards. |
| H31 | Paid AI spending was initially set at $5 a day. | SUPERSEDED — H15. |
| H32 | Use the existing browser-wallet test runner for wallet checks. | STANDING |
| H33 | Add automated help-mailbox and support sorting later. | PARKED — tighten. |
| H34 | GSD remains the agreed planning process; use it fully within the re-cut. | STANDING — evening file replaces old work organisation with three product-area leads and no job cards. |
| H35 | The old work pause is lifted; releases retain their own checks. | STANDING |
| H36 | Present necessary owner decisions in short, watchable form that he can answer by voice. | STANDING |
| H37 | Keep useful work moving and avoid endless discussion; the evening file replaces the old unlimited build lanes with three leads. | STANDING |
| H38 | Give the Gemini reviewer only the narrow permissions needed to stop prompt stalls; do not remove all checks. | STANDING |
| H39 | Published-module database additions get a small update step; configuration-only changes use fresh installs and data-moving changes say install fresh. | STANDING |
| H40 | Practice/no-funds releases need two Codex reads, the second fresh, and tests on the same revision; Gemini is owed before real money. | STANDING |
| H41 | Rare simultaneous actions or one small lost fee usually become later issues; ordinary leaks, wrong payments and broken main paths still block. | STANDING — evening file adds immediate GitHub recording and the stricter accounts payment-release rule. |
| N1 | Apply the recorded test for whether something merits its own directory entry. | PARKED — federation. |
| N2 | Treat funders as a filter, reserving “fund” for a named pool run by someone else. | PARKED — federation. |
| N3 | Verify directory claims by site link or domain email and identify the team rather than an individual. | PARKED — federation. |
| N4 | Credit authors and podcast hosts exactly as printed, without extra personal information. | PARKED — federation. |
| R1-1128 | Staff-only privacy lockdown is deferred; keep restrictions already shipped and do not let ordinary leaks or wrong payments through. | STANDING — A13-1128 and the evening accounts rule further refine the release boundary. |
| R2-1128 | Before designing or fixing, look for existing open-source solutions and explain what is reused, adapted or skipped. | STANDING |
| R3-1128 | Fix departures from the approved design before the owner sees it; send only stock-component limits to the laptop lead. | STANDING |
| R4-1128 | Use stock Open Social/Drupal styles; match wording, layout, order, flow and states without new custom styling. | STANDING |
| R5-1128 | Development, test, staging and demo sites are disposable; recreating them needs no owner decision. | STANDING |
| R6-1128 | Give the member one flow for one job; combine duplicate pages. | STANDING |
| A1-1128 | Enable practice paying-by-vote only after settled-block reads, invalid-question checks, two Codex reads and passing tests. | STANDING — real money still needs the owner’s separate word. |
| A2-1128 | Use Going language, allow account-free name/email attendance, show later account claiming, and keep private-event emails minimal. | STANDING — build only the re-cut journey’s event needs, not an automatic fifteen-screen project. |
| A3-1128 | Keep decision, fund and payment pages in their group’s frame; undecided pages stay hidden. | STANDING — unclear screen references remain unresolved, not new build permission. |
| A4-1128 | Use the approved fee-fallback behaviour; retry an existing usable payment before offering a confirmed copy of its decision. | STANDING — A10-1128 supplies the final retry rule; larger send work belongs to pilot. |
| A5-1128 | Land the sign-in look and manager jobs; hold the mismatched money form and unanswered separate feed/newsletter work. | STANDING — evening file re-cuts the build; required discussion links remain in scope. |
| A6-1128 | Delete-thread acts only for its user; direct messages stay out; hidden groups answer not found and private-group items stay private. | STANDING — stock privacy, with no fresh private-group hardening under A13-1128. |
| A7-1128 | Accounts must work on plain Drupal without the fund module; add no new group rules there. | STANDING — moving existing group rules out is parked until after pilot. |
| A8-1128 | Old review findings originally waited for a triage table and two named checks. | SUPERSEDED — A9-1128, then A13-1128 and the evening file’s bounded accounts-fix decision. |
| A9-1128 | The old triage ordered several checks and a smaller send plan. | SUPERSEDED — A13-1128 and evening file set the current limits, release rule and land-or-kill sequence. |
| A10-1128 | Resend a still-usable approved payment; offer a prefilled decision copy only after payment or another use consumes its number. | STANDING |
| A11-1128 | Enable member/agent data access only after its access faults are closed; research existing tools before building it. | PARKED — tighten; no new data-access service in the prototype. |
| A12-1128 | Correct vote-result answers only when needed; show the roughly fifteen-minute check as waiting and require at least thirty minutes in setup. | STANDING — where the retained practice-voting path is used. |
| A13-1128 | Use open-working pilot groups and stock private-group privacy; extra private/staff hardening waits, while wrong payments still block. | STANDING — evening file gives the held accounts fix one saved touch, tests and two reads, with no open HIGH payment release. |

## 2. Conflicts for the owner

**None require an owner answer for this prototype after applying the stated precedence.**

The three conflicts listed in the register are already settled:

- **Network names:** W1 replaces F14’s permission to put them on organiser screens.
- **Departed authors:** G4 versus its contrary test is a difference between a ruling and code; A13-1128 parks further private-group work.
- **Boulder retirement:** DC7 replaces that part of DC4.

F21’s recorded clarification keeps F24’s small-payment exception. F31 remains a recommendation, not a competing owner ruling.

F47’s never-configured fee-service case remains **unclear**, rather than an established contradiction: the record does not explain how that check works without the integration. It does not authorise making the optional fee service compulsory.

## 3. What the prototype must obey

These are constraints on the ten phases, not an instruction to rebuild every existing feature. Repeated instructions share a line. “Evening file” refers to the owner’s supplied file, not a new ruling ID.

### Across all ten phases: build and release

- **Evening file:** Check unverified stock behaviour on running Open Social 13.1.0 for two to five days, then build; track the 14.0 upgrade separately.
- **Evening file:** Clean up, settle every open branch, complete one read-only money-module architecture pass, then work through three product-area leads.
- **Evening file:** Routine stock work ships to demos; the owner sees the running site about weekly and approves only new patterns before build.
- **Evening file:** Keep the five existing money/sign-in modules; keep `group_decisions` and `group_agreements` in our repository until after pilot.
- **Evening file:** Put gaps into GitHub issues immediately, with priority and a cluster label; use no job cards.
- **Evening file:** Freeze tighten and federation design until the pilot has completed two real events and two real decisions.
- **Evening file:** Give the held accounts fix its one saved touch, suite and two reads once; closed fixes ride the next release, otherwise preserve the branch and findings.
- **H3, H40:** Require tests on the reviewed revision and two Codex reads, the second fresh; no accounts release with an open HIGH finding on a payment path.
- **H11, H41:** Defer rare simultaneous-action cases and one small wasted fee; ordinary privacy leaks, wrong payments and a broken main journey still block, subject to the narrower accounts rule.
- **R1-1128, A13-1128:** Keep stock private-group privacy and protections already shipped; start no extra staff/private-group hardening, and finish only already-bounded work.
- **R2-1128, H30:** Search earlier rulings, approved designs and existing open-source solutions before designing a fix; record what is reused and why.
- **R3-1128, W3:** Compare with the real screen and approved drawing; fix differences before showing the owner and send stock limits to the laptop lead.
- **R4-1128, W14:** Use stock components and styles; preserve supported branding without new custom styling.
- **R6-1128:** Give each member job one coherent flow.
- **W1, W2, W5:** Write for an ordinary neighbour; keep technical facts in one deliberately opened explanation.
- **W13:** Use Title Case for page titles and sentence case for labels, buttons and prose.
- **W15, W21:** Label demos, keep claims truthful and ask the owner about a new public promise; W4’s prelaunch exception is confined to the home page.
- **H1:** Team work and demos use test networks, test keys and practice money only.
- **H2:** Publish code-only, squashed changes; keep planning files private.
- **H8, H39:** Fresh installs carry configuration; published modules get small database-structure update steps, while larger changes say to install fresh.
- **H4, H5, H23, H25, H27:** Leads handle ordinary technical work and routine releases; keep the owner’s reserved spending, real-money, stable-release, legal, credentials, new-project, sign-up and public-promise decisions.
- **H12, H36:** Do verification without the owner; make necessary owner decisions short, watchable and answerable by voice.
- **H17, H34:** Keep the agreed GSD planning and review process within the re-cut, with no job cards.
- **H19:** Apply tool updates at clean stops and pin them; do not fold the Open Social upgrade into this milestone.
- **H20, R5-1128, DC6:** Clean up freely and recreate disposable development, test, staging and demo sites without asking the owner.
- **H28, H29:** Keep Docker off the laptop and use Orca for coding-worker work.
- **H24:** Existing upstream contributions retain their outside read, AI disclosure and recorded owner check; new-module publication is later.

### Phase 60 — Meetup site set-up

- **Evening file:** Put base, meetup and optional practice-fund recipes beside Open Social’s install profile; the House recipe comes later.
- **G6, G8:** One site serves one organisation or like-group network; helpful group shapes must not become exclusions.
- **D32:** Keep General/House choice and preview on the group creation form; Save confirms, without a later setup screen.
- **U8:** Start with gentle, editable defaults and keep advanced choices separate.
- **U14, DC7:** New demos default to practice funds, and Boulder remains linked with practice funds; other sites keep the optional-fund choice.
- **W23:** Name the shared group “<Community name> Commons”, avoid a repeated suffix and allow renaming.
- **DC4, DC5:** Keep old demo modules; use matching addresses for replacements without retiring Boulder.
- **DC9:** Shared demos must make sense without a walkthrough; completing a house demo is not a prototype dependency.
- **W17:** Build for the blockchain meetup first; contact with pilot groups belongs to the owner.
- **U9, U10:** Public and paid sign-ups remain closed behind their existing decisions and checks; building this prototype does not open them.

### Phase 61 — Join and welcome

- **S1, S5:** Keep one understandable sign-in panel with ordinary labels and an own-wallet choice.
- **S4, S7:** Use the provider’s production service and describe the shipped route accurately.
- **S6:** Retain the existing block on the installation’s first account.
- **S11:** Funds-on sites offer provider sign-in, browser wallet, then emailed-link fallback; funds and votes need wallet proof, and member password forms stay hidden.
- **Evening file:** Funds-off groups must work without enabling the practice-fund recipe.
- **Evening file:** Use `group_agreements` for consent to named rules revisions and the approved changed-rules prompt.
- **G1, G2:** Preserve existing privacy restrictions without reopening the deferred staff-lockdown project.
- **G9:** Hide member email from other members by default; reveal it only by the recorded member/organiser rules.
- **G11, A6-1128:** Hidden groups reveal no name to visitors and answer “not found”.
- **G14, G18:** Public items are allowed only within the group’s permitted openness; members-only groups keep stock closed access.

### Phase 62 — Discuss

- **Evening file:** Use stock topics, replies and mentions; connect the discussion to its decision.
- **G10:** Keep direct messages out until their privacy is adequate.
- **G17:** Retain reporting and manager moderation outside members-only groups; do not add the deferred private-group handling.
- **D30:** Keep a linked card no wider than its source, and keep its discussion for group members.
- **A5-1128:** A discussion link does not approve the held full proposals feed or newsletter.

### Phase 63 — Attend

- **A2-1128:** Use Going / You’re going / Cancel my spot; allow name-and-email attendance without an account and explain later account claiming.
- **E1, E18:** Use the viewer’s named time zone; save the site’s starting zone and give it to new accounts.
- **E14:** Set event starting visibility from the group’s visibility without changing site-wide visibility.
- **E8:** Enable capacity and attendee export from stock where it works.
- **E16:** Export names/emails only to the event creator/co-hosts and site managers outside members-only groups.
- **E7, E13:** Notify organisers; send full details and a corrected calendar file only for events any signed-in member may read.
- **E13, A2-1128:** Private-event emails are one plain line and a link, with no place, calendar file or per-event override.
- **E17:** Returning account holders land on the event enrolled; offer password setup only on funds-off sites.
- **E9, A2-1128:** Keep creator and co-host visible; record the upstream fault and patch it only if small.
- **E10:** Fix the attendee list, calendar layout and assistant overlap on phones with stock components.
- **E12:** Prove real email delivery on staging before pilot handover.

### Phase 64 — Decide

- **Evening file:** Build `group_decisions` with named templates, option meanings, reasons, a closing time and written outcomes.
- **Evening file:** A sense check takes one tap and no written reply; it can lead to a proposal and then an outcome.
- **Evening file:** Offer one optional “What we learned” line when closing a decision.
- **D3:** Let group rules set who decides and how long they have; changing the rules is a decision.
- **D32:** Give every group a Decisions page; retain editable two-in-three participation and seven-day/fourteen-day defaults, and preserve built consensus without adding the later House recipe.
- **D32:** Where any join route is free, the organiser chooses who decides; keep at least one chosen decision-maker.
- **D4:** Require a reason for a proposal block, never for the one-tap sense check.
- **D5:** Allow changed responses while open; close early only when everyone agrees.
- **D7:** Keep minimum response and agreement levels as separate advanced settings.
- **D8:** Show outcome, reason, counts and closing time.
- **D9:** Start a linked new round after proposal-text changes and retain the old answers.
- **D11:** Keep one Decisions page per group without making the held feed a prerequisite.
- **D25, D29:** Outsiders see permitted outcomes/counts, while names and answers remain within the group; published Snapshot votes carry their public nature.
- **D23:** Do not invent a promise about decision proofs; its replacement wording remains unclear and unapproved.
- **A3-1128:** Keep decision, fund, payment and setup pages in the group frame; leave undecided pages hidden.

### Phase 65 — Practice sense check in new groups

- **Evening file:** Seed a welcome discussion and practice sense check in every new group as content, not a new welcome feature.

### Phase 66 — Act and follow through

- **Evening file:** Connect decision, assigned action and optional practice payment; the action path must also work with funds off.
- **D17, D20:** A spending decision states a maximum amount and payee, then starts its payment without another proposal.
- **F1, F2, F7:** Community fees are covered by default; preserve the authorised own-wallet choice and never make registration depend on voting setup or who paid.
- **F4:** Practice comes before real money.
- **F8:** Start with the organiser as approver; let the group choose more, without assuming a fixed approval count.
- **F12:** Show dollars with practice USDC underneath; this is the recorded specific exception to the older blanket token-name ban.
- **F13, F26:** Keep ordinary payment rows to Amount / Paid from / Pay to with names; the host never holds the money and technical facts are deliberately opened.
- **F15:** Keep operation and fee-limit controls in administrator-only details.
- **F16:** Do not add a real-network listing before the owner’s choice.
- **F19:** The usage fee is undecided; do not add one.
- **F20:** Make no literal claim that the site prevents money actions the underlying system still permits.
- **F21, F24:** Voting replaces direct payments, except an expressly enabled small-payment rule; that rule starts off at zero with its controls hidden.
- **F22:** Show demo payments only after the applicable site refusal and decision link are in place.
- **F38:** Refuse shared-fund payments; record the known false refusal sentence as a gap rather than inventing a shared-fund rule.
- **F40, F45:** Through the site, only approvers and the payee send or take the own-fee offer; site rank grants no extra power.
- **F41:** A used practice-payment path must not become dependent on fee covering; completing every later voting fallback remains parked.
- **F42, F53:** An unknown/broken status asks the fee service; the failed actual send, not a guessed status, can trigger the own-fee offer.
- **F44:** Use the approved cause sentences: “The community’s fee account isn’t answering right now. You can cover the fee yourself and send it.” / “The community’s fee account has run out for now. You can cover the fee yourself and send it.”
- **F47:** The never-read fee-service address case is unclear; it does not approve a new compulsory fee-service dependency.
- **D21, D24:** Keep members-only decisions off Snapshot; eligible community-visible groups may use the retained practice-voting path with the publish notice.
- **D28:** Hide payee identity from outsiders and warn that readable proposal titles/text may be seen outside the group.
- **D31, F55, F56:** Refuse unpermitted payment details; approvers read their chosen fund, not the rest of a private group; retain the setup access rule.
- **A1-1128:** Turn practice paying-by-vote on only after settled-block reads and invalid-question checks pass the required tests and two reads.
- **A4-1128, A10-1128:** Retry a still-usable approved payment; copy its decision only after payment or another use consumes its number.
- **A7-1128:** Accounts must remain useful without funds on plain Drupal; add no new group logic there, and prove independence before pilot.
- **A12-1128:** Show “checking, about 15 minutes”; require a setup wait of at least thirty minutes and avoid spending deposits on answers already blocking payment.
- **S10, H32:** Put the help link beside signing steps and use the existing browser-wallet test runner for wallet checks.
- **A5-1128:** Keep the mismatched old money form out until its listed differences are closed; do not revive the whole old canvas as prototype scope.

### Phase 67 — Find the record

- **Evening file:** Make outcomes findable with their actions; reuse stock search and the existing cited assistant.
- **L3:** Retain input-length and per-person/address assistant limits.
- **L4:** Reject invented claims, private-content leaks and false attribution; cautious answers are acceptable.
- **L5:** Keep Gemini; model selection stays deferred.
- **L6:** Lead with the assistant question box, cite answers, label unadopted examples and keep money actions out.
- **L7:** Use the community’s assistant name, show the AI label and allow renaming.
- **L8:** Keep editable how-to pages and say the assistant answers from them.
- **X6:** Existing readable exports never include protected passwords; this phase does not add a new export system.

### Phase 68 — Duties

- **Evening file:** A duty has a name, role and schedule; it rotates, its holder marks it done and a second person confirms.
- **Evening file:** Append the duty, area, doer, confirmer and date to a completion record that cannot be rewritten.
- **Evening file:** Weights are optional per group, computed when read and never stored; do not turn them into weighted votes.
- **Evening file:** Rewards are optional practice-money slots that can later hold payments, credits or vouchers.
- **Evening file:** Include thanks, milestones and visible change; keep streaks, random rewards, pressure prompts and leaderboards off by default.
- **Evening file:** Share signed statements rather than scores between sites later; attestations remain in federation.

### Phase 69 — Notifications and the waiting-on-you page

- **Evening file and approved drafts:** Give members a daily-digest choice and control of interruptions; send one invitation per action and stop missing-response reminders after response.
- **Evening file and approved drafts:** Put pending decisions, actions, due duties, confirmations, changed-rule consent and enabled practice approvals on one waiting-on-you page.
- **D12:** Keep decision mail short and link-only; event confirmations follow E13 rather than this decision-mail rule.
