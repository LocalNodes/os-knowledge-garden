# Phase close-out read — 12 November 2026

Across these phases, five pieces of work would move the most criteria: **(1)** restore the approved paid AI project and finish 22.2-18’s owed live answer/E2 checks; **(2)** complete the existing hosted invited-pilot practice run, joining sign-up, code use/reuse, stages, welcome, $0 invoice, edited page types and the instance ledger; **(3)** commission the lawyer and publish the approved terms/rights/privacy version; **(4)** attach the already-carried outside-organizer and real keyboard/screen-reader evidence at the proper judge gates, reconciling the old phase wording with those deferrals; **(5)** run the existing live governance judge with independent receipts and authority reads, plus its separate WaaP/zero-balance check. The founder supplies decisions and accounts, not verification labour; the build lanes and orchestrator own runs. Paid-sign-up hard paths remain at their existing paid launch gate.

Read-only basis: the **06:36 hub-main export** at `/tmp/hub-read-1112/`, read on **2026-11-12**. All evidence paths below are repository-relative and refer to that export, not this lane’s older code. No Git, outside research, application or test execution was used. Records naming logs outside the export are attributed recorded results, not logs I independently replayed. Summary files are cited for their named test/run evidence, never their “complete” fields.

**Met** means the stated criterion has a recorded check at its stated scope, including an explicit accepted narrowing. **Partly** means a required part has evidence and a required part remains. **Not met** means a supplied check directly fails or a required approval is recorded missing. **Not established** means the needed outcome has no supplied record; it does not assert that the code is broken. Met is not a claim that a real house is ready. Every criterion below is quoted verbatim from the exported [roadmap](ROADMAP.md); newer evidence and existing rulings are then assessed separately.

## Phase 22.2: Open Social 13.1 upgrade

### Criterion 1

> A fresh install on goalgorilla/open_social 13.1.0 completes for localnodes_demo and boulder_demo, and all existing tests, the chatbot smoke check and hybrid search pass. Every composer patch is applied, dropped as upstreamed, or listed in patches-ignore with a reason. A `composer update --dry-run` settles the firebase/php-jwt and graphql questions first.

**Partly.** [22.2-NOTES.md](phases/22.2-open-social-13-1-upgrade/22.2-NOTES.md), “Later-wave gate”, both demo runs and per-criterion map records fresh installs, all patches applied, chat smoke and hybrid search on both demos; “Dependency questions settled” records the dry run. [22.2-18-SUMMARY.md](phases/22.2-open-social-13-1-upgrade/22.2-18-SUMMARY.md), Tasks 1–3 records the later role-copy patch, a green regression gate at `1455a201` (247 platform, 297 import, 369 indexing, 36 OpenRouter tests) and further unit/mutation fixes. It also explicitly says the fresh eval build and live RQ-01/RQ-05/RQ-18 smoke are owed. The older upgrade pass does not establish the answer path after those changes.

**One closure:** 22.2 lane: complete the already-owed 22.2-18 eval build, live smoke and planted E2 run on the final code, then attach that result to the close-out record; this waits for the approved paid AI project.

### Criterion 2

> Custom-link online events, affiliation (members link to organizations and groups with a role), group-manager edit/delete of member content, and the "Request to join" message are on by default from `localnodes_platform` config, and each is checked on a fresh install for both an online-only community and a place-based one.

**Met.** [22.2-NOTES.md](phases/22.2-open-social-13-1-upgrade/22.2-NOTES.md), “Later-wave gate”, SC2 records `GroupFeatureDefaultsTest` in the passing 10-test Functional run and `check_group_features.php` with 13 PASS lines on each fresh demo. The Functional test covers custom-link events, affiliation, request messages and manager versus member edit/delete; the online-only fixture is created in the test. The place-based run uses an event with an address; the record does not claim the demo group itself has a location.

**One closure:** None for this criterion; retain the dated two-demo record and its stated fixture scope.

### Criterion 3

> BigBlueButton, user segments, the event stream / webhooks, GraphQL 5 and Open Social's own AI stay off, each with its reason in the phase notes.

**Met.** [22.2-NOTES.md](phases/22.2-open-social-13-1-upgrade/22.2-NOTES.md), “Stays off (criterion 3)” and later-wave SC3 gives each reason and records an empty enabled-module match on both fresh demos, plus `StaysOffTest` in the passing platform suite. This is a tested default, not a promise that a host can never enable those modules.

**One closure:** None for this criterion.

### Criterion 4

> The brand-palette hook still works with `color` 2.0.0-alpha1 (checked on the socialblue scheme).

**Met.** [22.2-NOTES.md](phases/22.2-open-social-13-1-upgrade/22.2-NOTES.md), “Brand palette on color 2.0.0-alpha1” and later-wave SC4 records `BrandPaletteTest` passing in the Functional run; it checks generated brand CSS and repeatability on socialblue. The lock and recorded installed version are color 2.0.0-alpha1.

**One closure:** None for this criterion.

### Criterion 5

> **Drupal 11 readiness:** an Upgrade Status / drupal-rector scan of Open Social 13.1 plus our custom modules produces a written blocker list (`D11-BLOCKERS.md`), and community MR !102 on drupal.org issue #3570907 is tested against it. Posting the list or patches upstream waits for Tom's go-ahead. Drupal 10.6 security support ends December 2026.

**Met.** [D11-BLOCKERS.md](phases/22.2-open-social-13-1-upgrade/D11-BLOCKERS.md), blocker table, raw outputs and “MR !102” is the scan record, with 14 blocker rows. The MR inspection recorded zero commits and zero changed files, so no applicable patch existed to test. [22.2-NOTES.md](phases/22.2-open-social-13-1-upgrade/22.2-NOTES.md), later-wave SC5 records the accepted narrowing: Upgrade Status only, no unverified rector package, and inspection of the empty MR. This establishes a blocker list, not Drupal 11 compatibility; nothing was posted upstream.

**One closure:** None under the recorded narrowing; upstream work and an eventual Drupal 11 trial are later work, not this close-out task.

### Criterion 6

> **Drupal AI 1.5 features** (once Phase 20 has ai 1.5.x, or as part of this phase if Phase 20 stayed on 1.4.11 and the standalone `drupal/ai_search` move lands here): batch embeddings for indexing, the Search API AI reranking processor on the hybrid index (with a before/after relevance check on the demo questions), and token-usage logging per instance (ai_observability or ai_logging) so each community's AI spend can be read. **Narrowed (orchestrator, 2026-11-06):** reranking is deferred with a written reason (Gemini has no rerank operation, and the Search API AI processor reranks one index, not our merged hybrid list). Token-usage logging uses ai_usage_limits totals plus Phase 22's content-free TokenTally and ai_health_report, not ai_observability or ai_logging. See `22.2-CONTEXT.md` D-10 and D-11

**Met.** [22.2-NOTES.md](phases/22.2-open-social-13-1-upgrade/22.2-NOTES.md), “Batch embeddings”, “D-07 live check”, “Reading a community’s AI spend”, and SC6 records three batch vectors matching single calls, a real three-chunk reindex, and a paced reindex preserving all 31 points over 751 readings. `GeminiEmbeddingsCollectionTest`, `TokenUsageReadoutTest` and `ObservabilityDefaultsTest` passed in the recorded indexing suite. Reranking is deferred by D-10; D-11 uses content-free totals and the health report. The report excludes embedding usage and undercounts overview support calls in its per-answer view; provider totals still count those chat calls. Free-tier quota counting remains explicitly unmeasured.

**One closure:** None under D-10/D-11. Keep the stated counting limits and existing deferred items; do not describe this as a complete invoice or reranking proof.

**Can it be ticked today? No.** The shortest remaining list is the already-owed 22.2-18 fresh eval/live smoke/planted E2 record and an updated close-out tying it to the final code. The older `22.2-VERIFICATION.md` says the fallback guard is unfixed; later 22.2-17 tests and the inbox’s recorded independent MERGE supersede that claim. Do not rebuild that fixed guard or reopen the accepted low-priority eval normalization todo. Five criteria are Met at their documented scope; SC1 remains Partly after the later answer-path change. Demo redeployment and deferred free-tier measurement do not become new phase requirements here.

## Phase 23: Self-Serve Onboarding

### Criterion 1

> After checkout, the organizer sees live provisioning stages and receives a welcome email with a one-time login link (v2.0 plan 16-02, sibling repo `localnodes-onboarding/`)

**Partly.** [23-04-SUMMARY.md](phases/23-self-serve-onboarding/23-04-SUMMARY.md), “Test evidence” records 11 welcome tests and a fresh-install Mailpit check: one message with the reset link, a second invocation sending none. [23-A11Y-EVIDENCE.md](phases/23-self-serve-onboarding/23-A11Y-EVIDENCE.md), success-progress and success-welcome states records the rendered stages using mocked sign-up APIs. [23-RUNBOOK-DRYRUN.md](phases/23-self-serve-onboarding/23-RUNBOOK-DRYRUN.md) still has no completed hosted checkout → stages → delivered welcome → usable sign-in record.

**One closure:** 23 lane/orchestrator: fill the existing 23-22 hosted invited-pilot tracer with workflow/image, stage, delivered-mail and actual sign-in evidence.

### Criterion 2

> A forced provisioning failure shows a clear error, retry doesn't charge again, and an unrecoverable failure triggers an automatic refund (v2.0 Phase 17)

**Partly.** [23-14-SUMMARY.md](phases/23-self-serve-onboarding/23-14-SUMMARY.md), behaviour-to-test map and 1,047-test run records mocked retry on the same session, one dispatch, no new checkout and a twice-failed clean stop. [23-37-SUMMARY.md](phases/23-self-serve-onboarding/23-37-SUMMARY.md) records invoice/subscription cleanup against mocks. [23-21-SUMMARY.md](phases/23-self-serve-onboarding/23-21-SUMMARY.md), hand-offs says the live hard paths are parked until paid sign-ups. The literal automatic-refund wording predates the approved setup-first/no-charge stop; it must not be treated as a proved refund or used to reopen paid-path work for this free pilot.

**One closure:** Orchestrator: reconcile this criterion with the existing no-charge and before-paid-sign-ups rulings, retaining the already-assigned hard-path run at its proper gate; build completion alone cannot tick the literal criterion.

### Criterion 3

> The one-page organizer guide takes a tester from login to "uploaded a doc and got a cited answer" with no other help

**Partly.** [23-13-SUMMARY.md](phases/23-self-serve-onboarding/23-13-SUMMARY.md) records the guide build and page checks; [23-A11Y-EVIDENCE.md](phases/23-self-serve-onboarding/23-A11Y-EVIDENCE.md) records automated navigation. The manual-only tester-to-cited-answer row in [23-RUNBOOK-DRYRUN.md](phases/23-self-serve-onboarding/23-RUNBOOK-DRYRUN.md) is open. The roadmap carries the unaided organizer/import evidence into Phase 24; a guided demo is not that evidence.

**One closure:** Orchestrator: obtain and record Phase 24’s already-required outside organizer run, or carry this criterion there explicitly when closing the build phase; do not ask the founder to verify it.

### Criterion 4

> Runs in Stripe test mode end to end. Nothing in live mode is used without Tom's OK

**Partly.** [23-RUNBOOK-DRYRUN.md](phases/23-self-serve-onboarding/23-RUNBOOK-DRYRUN.md), D-11 and “Pilot end: test clock” records the deployed key/webhook in test mode and four clock cases, including no continuation, explicit continuation and month-end. It explicitly leaves the app-created pilot’s first invoice open. A helper-made subscription and a test-mode key check are not an end-to-end sign-up.

**One closure:** 23 lane/orchestrator: record the invited 23-22 practice run through the app’s own first $0 invoice, mail and activation, in test mode with public/paid flags closed.

### Criterion 5

> Pilot organizers sign up with a single-use Stripe promotion code (one instance per code, `max_redemptions: 1`); a reused code is rejected before checkout and before any provisioning

**Partly.** [23-15-SUMMARY.md](phases/23-self-serve-onboarding/23-15-SUMMARY.md), verification and mutations records 97 targeted tests and 734 total tests, covering spent-code refusal before checkout/provisioning, holds and a single-use counter. [23-RUNBOOK-DRYRUN.md](phases/23-self-serve-onboarding/23-RUNBOOK-DRYRUN.md), manual-only ONB-04 row still has no actual code-use/reuse run. Mock counters do not show that a real configured promotion code has the intended limit.

**One closure:** 23 lane/orchestrator: use one real single-use code in the existing test-mode practice run and record the second-use refusal before checkout or dispatch.

### Criterion 6

> Test sign-ups provision onto the existing VPS (Tom, 2026-11-03), and every instance created during Phases 23-24 is listed in `OPS-DIAGNOSIS.md` for keep or retire

**Partly.** [OPS-DIAGNOSIS.md](phases/20-production-baseline/OPS-DIAGNOSIS.md) contains dated VPS deployments and keep/retire actions, so the server and ledger are real. [23-RUNBOOK-DRYRUN.md](phases/23-self-serve-onboarding/23-RUNBOOK-DRYRUN.md), SC6 manual-only row remains open for the new sign-up path and its complete inventory. The old deployments do not prove that every Phase 23–24 test instance is accounted for.

**One closure:** Orchestrator: reconcile the existing VPS app list and all practice-created instances against the ledger, recording keep or authorized retirement for each.

### Criterion 7

> **Place-free wording (PLACE-01):** sign-up, onboarding and the organizer guide say "community" for any shared purpose (a neighbourhood, town, watershed, bioregion or online guild) and never assume a place. A copy review against DES-01 finds no place-only wording

**Met.** [23-28-SUMMARY.md](phases/23-self-serve-onboarding/23-28-SUMMARY.md), wording-check description and verification records a passing build/claims check across sign-up pages and mail, 176 claims tests and mutations that catch planted place-only words. [23-13-SUMMARY.md](phases/23-self-serve-onboarding/23-13-SUMMARY.md) records the guide copy checks; [23-09-SUMMARY.md](phases/23-self-serve-onboarding/23-09-SUMMARY.md) records an actual location-free first group. This is evidence for the place-free wording rule, not approval of every commercial or privacy claim.

**One closure:** None for this wording criterion; the separate promises and legal gates remain open.

### Criterion 8

> **Location optional (PLACE-02):** a community or Group can be created and run end to end with no location set, location fields are optional in the data model, and a test creates an online-only guild

**Met.** [23-09-SUMMARY.md](phases/23-self-serve-onboarding/23-09-SUMMARY.md), runs and live lane check records `OnlineOnlyCommunityTest` with 9 tests/1,017 assertions and an actual location-free first group; shipped address/location fields read `required=false`. The test saves/renders the online community’s group, event, topic and imported file; the profile field is checked from YAML, and the event is an entity fixture rather than the full event form. [22.2-NOTES.md](phases/22.2-open-social-13-1-upgrade/22.2-NOTES.md), SC2 supplies the Functional event-form check.

**One closure:** None for this criterion at the recorded test scope; a newly provisioned site’s chosen-image check still belongs to the practice run.

### Criterion 9

> **Design bar:** sign-up, coupon, progress and welcome screens follow DES-01 and pass axe-core WCAG 2.2 AA (zero serious or critical issues) plus a manual keyboard and screen-reader pass

**Partly.** [23-A11Y-EVIDENCE.md](phases/23-self-serve-onboarding/23-A11Y-EVIDENCE.md) records 71 sign-up and 23 Drupal test passes, axe with no serious/critical findings in the stated regions, keyboard traces and a screen-reader proxy; it explicitly says a person’s screen-reader pass was not done. Its 23-39 follow-up leaves real speech checks, including F8/F12, to Phase 24. A proxy is not the manual pass in the quoted criterion.

**One closure:** Orchestrator: attach the carried Phase 24 real keyboard/screen-reader result, or explicitly retain that part at the judge gate in the phase close-out; no new founder verification loop.

### Criterion 10

> **Rights and takedown (ONB-05):** the site terms say members must have the right to share what they post or import; every imported page has a "Report a problem with this page" link; a test report reaches the steward and the host, and the page can be unpublished from it. A lawyer reviews the terms before the first real pilot

**Partly.** [23-05-SUMMARY.md](phases/23-self-serve-onboarding/23-05-SUMMARY.md), verification and live check records `ReportProblemTest` (14 tests/592 assertions), delivered lane Mailpit reports, escaped reporter text and takedown checks. The current terms template and report test exist under the platform/import modules. [23-RUNBOOK-DRYRUN.md](phases/23-self-serve-onboarding/23-RUNBOOK-DRYRUN.md), ONB-05 manual-only row has no recorded lawyer approval. A working report link does not approve the terms.

**One closure:** Founder commissions the lawyer; lawyer approves the offered terms/privacy version, and the orchestrator records and publishes that same version before a real pilot.

### Criterion 11

> **Suggested topic types (ONB-06):** an organizer who describes their community gets a proposed list of topic types they can edit before the site is created, and a test shows the confirmed types exist on the new site

**Partly.** [23-30-SUMMARY.md](phases/23-self-serve-onboarding/23-30-SUMMARY.md), verification and deferred live probe records tested suggestion/cleaning/fallback behavior but no live description probe. [23-09-SUMMARY.md](phases/23-self-serve-onboarding/23-09-SUMMARY.md) records `TopicTypesCommandTest` (21 passing cases) and an actual Drush create/repeat check. Those separate ends do not prove that an edited suggestion survives sign-up and arrives on a newly provisioned site.

**One closure:** 23 lane/orchestrator: in the existing 23-22 tracer, edit the suggested list and record those exact types on the resulting new site.

### Criterion 12

> **Bring your own AI (ONB-07):** an organizer can choose the default, their own Gemini key, or their own OpenRouter key at sign-up; a test site on OpenRouter answers a chat question and indexes content with ZDR enforced, and no key is ever shown back in the UI or logs

**Partly.** [23-18-SUMMARY.md](phases/23-self-serve-onboarding/23-18-SUMMARY.md) records tested key choices and the later scope-back hiding OpenRouter until a model passes. [23-06-SUMMARY.md](phases/23-self-serve-onboarding/23-06-SUMMARY.md) records bounded live provider probes; [23-16-SUMMARY.md](phases/23-self-serve-onboarding/23-16-SUMMARY.md) records Drupal privacy plumbing. None is a sign-up-created OpenRouter site that both answers and indexes with the complete no-key-leak check. The corresponding row in [23-RUNBOOK-DRYRUN.md](phases/23-self-serve-onboarding/23-RUNBOOK-DRYRUN.md) is open, and 23-21 parks live hard paths at the paid gate.

**One closure:** Orchestrator: carry the already-approved provider scope-back into this criterion and keep the full joined provider run at its assigned gate; do not re-enable a hidden option merely to tick the old wording.

**Can it be ticked today? No.** The shortest remaining list is **(1)** the existing free-pilot hosted practice record, including first $0 invoice, delivery/activation, code reuse, confirmed types and complete instance ledger; **(2)** the lawyer-approved offered terms version; **(3)** a close-out that faithfully carries the already-ruled Phase 24 human checks, provider scope-back and before-paid-sign-ups hard paths instead of treating them as passed. The supplied record establishes the wording and location-free criteria, not a completed hosted run. The four clock cases do not replace the app-created pilot invoice. This is not a request to open public/paid sign-ups, switch billing modes or restart the parked hard paths.

## Phase 25: Group Governance

### Criterion 1

> The Group has a Hats Protocol tree (adopted by Tom 2026-11-04; he already runs tree 92 on Gnosis Chain) on the community's network, tested on Sepolia (Hats v1 `0x3bc1…d137`, bytecode confirmed 2026-11-03), administered by the Group Safe, with a member hat (one per SIWE-linked member) and a proposer hat. Joining the Group in Drupal leads to a member hat through a sponsored, Safe-authorized mint, never minted by the host

**Partly.** [25-RELEASE-SUITES-1111.md](phases/25-group-governance-snapshot-zodiac-hats/25-RELEASE-SUITES-1111.md) records module and fork tests; [the judge source](../tests/e2e-live/governance-judge.e2e.ts) drives setup and member approval. [COVERAGE.md](phases/25-group-governance-snapshot-zodiac-hats/COVERAGE.md), Hats Protocol records the accepted queue fallback: joining queues Safe-authorized approval rather than the host minting automatically. There is no `25-JUDGE.md` in this export with a real group’s setup/member receipts or tree authority reads. A hat ID in the Wave 0 space is not a demonstrated Drupal membership mint.

**One closure:** 25 lane/orchestrator: run the existing live judge through setup and member approval, then independently record the mint receipt, Safe administration and member/proposer roles in the planned `25-JUDGE.md`.

### Criterion 2

> The Group's Snapshot space (testnet hub, its own Sepolia ENS name) counts the wearers of the member hat as voters (Snapshot `hats-protocol` strategies), and the organizer sets quorum, voting period and proposer rule at setup (Ostrom 2)

**Partly.** [25-WAVE0-SMOKE.md](phases/25-group-governance-snapshot-zodiac-hats/25-WAVE0-SMOKE.md) records live run `42465627510` at `9fa8ee5`, a Safe-owned name, accepted settings and full hub read-back: network, hats strategy, quorum 1, period 600 and no admins. That is real setup evidence. It does not show the current organizer form’s confirmed choices or a real member vote counted by the strategy; the judge evidence file is absent.

**One closure:** 25 lane/orchestrator: complete the existing live judge’s organizer settings → hub read-back → member-vote proof, including the accepted proposer-rule limitation.

### Criterion 3

> The Group Safe has a Zodiac Reality module (mastercopy `0x4e35…7cC0`, module factory v1.2.0) on Reality.eth Sepolia with short testnet timeout and cooldown, and the space's SafeSnap execution uses it. Snapshot's current app still supports SafeSnap with Reality (checked 2026-11-03)

**Partly.** [25-WAVE0-SMOKE.md](phases/25-group-governance-snapshot-zodiac-hats/25-WAVE0-SMOKE.md) records Reality template 130 and the module address in the signed/read-back SafeSnap settings; the smoke does not prove a deployed, enabled module carrying out a proposal. [25-RELEASE-SUITES-1111.md](phases/25-group-governance-snapshot-zodiac-hats/25-RELEASE-SUITES-1111.md) records fork coverage, but fork receipts are not the required live Sepolia execution.

**One closure:** 25 lane/orchestrator: finish the live judge and record the module’s deployment/enablement, timeout/cooldown and confirmed execution through that same module.

### Criterion 4

> The Group's proposal list, proposal page and vote flow follow DES-01, pass axe-core WCAG 2.2 AA (zero serious or critical issues) plus a manual keyboard and screen-reader pass, and a tester who did not build them votes unaided

**Partly.** [25-A11Y.md](phases/25-group-governance-snapshot-zodiac-hats/25-A11Y.md) records 72 fixture-driven checks, zero serious/critical axe issues, keyboard transcripts and a screen-reader approximation. [25-RELEASE.md](phases/25-group-governance-snapshot-zodiac-hats/25-RELEASE.md), suite table records a later 74/74 run, with rewritten artifacts left outside the committed evidence. Neither supplies the unaided human voter or a real screen reader; those were carried to Phase 35. The automation uses synthetic outside reads.

**One closure:** Orchestrator: retain the human vote/keyboard/screen-reader proof at Phase 35 explicitly in the close-out, or obtain that proof before marking the literal criterion Met; no founder test is required.

### Criterion 5

> A member with only a WaaP email login and zero Sepolia ETH can vote, post the Reality.eth answer and trigger execution, with every on-chain send relayed by the community's own sponsor wallet (GAS-01). A call to a non-allowlisted target is refused

**Partly.** [25-RELEASE-SUITES-1111.md](phases/25-group-governance-snapshot-zodiac-hats/25-RELEASE-SUITES-1111.md) records sponsor/relayer tests and the rerun passing 26/26 fork cases. [25-27-SUMMARY.md](phases/25-group-governance-snapshot-zodiac-hats/25-27-SUMMARY.md), live-run captures and WaaP limit says the judge uses MetaMask, not WaaP; its source checks a zero-balance member but is not a completed run. No joined WaaP-email → vote → answer → execution proof is supplied. The broader no-member-fee rule also covers fund creation; the existing judge still expects its organizer account to pay deployment/funding, so its future zero-balance voter result alone cannot certify that broader rule.

**One closure:** 25 lane/orchestrator: record the existing zero-balance flow with WaaP and non-allowlisted refusal, distinguishing the member’s sends from setup; keep the already-assigned sponsored-creation work as a separate pilot prerequisite, not an inferred pass.

### Criterion 6

> **Judge (rung 2, part b, Group layer):** one real proposal passes and executes on Sepolia from the Group Safe through the Reality module. The receipt is confirmed server-side and the transaction hashes are recorded

**Not established.** [25-29-PLAN.md](phases/25-group-governance-snapshot-zodiac-hats/25-29-PLAN.md) names the required output, `25-JUDGE.md`, independent receipt reads and `ExecutionFromModuleSuccess`. That output and a 25-29 summary are absent from the supplied export. The Wave 0 smoke has setup transactions, not a passed proposal’s payment execution. A fixture’s “Carried out” screen and a written judge test are not a real execution record.

**One closure:** 25 lane/orchestrator: complete the already-written live proposal judge and file its run URL, named transaction hashes, server-confirmed receipt and matching module-execution event.

### Criterion 7

> Tom is not a signer, hat admin or space admin of any pilot Group (Ostrom 7)

**Not established.** [25-WAVE0-SMOKE.md](phases/25-group-governance-snapshot-zodiac-hats/25-WAVE0-SMOKE.md) proves a synthetic smoke space has no admins and its name belongs to its Safe. [The judge source](../tests/e2e-live/governance-judge.e2e.ts) has host-power assertions, but no run record establishes the actual pilot’s owners, hat administration and space administration. No actual pilot authority inventory is supplied.

**One closure:** Orchestrator: record the pilot’s authorized people and independently read owners, top-hat authority, name owner and space admins for that pilot; match them to the roster without publishing private identity details.

**Can it be ticked today? No.** The shortest remaining list is **(1)** the existing live proposal judge with independent setup/member/answer/execution receipts and the accepted setup-rule limitations recorded; **(2)** the separate WaaP-email/zero-balance and refused-target proof; **(3)** an actual pilot authority inventory; **(4)** explicit carry-forward of the Phase 35 human voter/screen-reader work, or its completed evidence if retaining the literal criterion. Publishing modules, unit/fork passes and the Wave 0 smoke do not substitute for the judge. The existing sponsored fund-creation job remains necessary for the practice pilot’s no-member-fee rule; it is not silently added to or counted as a passed governance criterion.

