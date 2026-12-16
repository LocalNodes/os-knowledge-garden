# Practice run prep: hosted invited pilot, Stripe test mode

Plan only, written 2026-11-12 from the code on hub `main` (`b959cae1`) and onboarding GitHub `main` (`9fa7176`). Nothing here has been run and no workflow has been dispatched. This page serves Phase 23.1, criterion 6. The steps are the ones in `23-22-PLAN.md`; this page says what must be in place first, what is new (a co-op with a house), and where Stripe is touched. `[O]` is the orchestrator on the laptop, and `[L]` is the lane on desktop-dev.

**Corrected the same day.** The first version said the site side was done and listed three changes. Two were missing. `docker-compose.yaml` does not pass `COMMUNITY_TEMPLATE` into the site's container, so the site would never see it. And the pilot sign-up form has no community-kind field to fill it from. Section 3 now lists six items, and the kind travels on the invite.

## 1. What must be merged and published first

| # | What | Where | Why the run needs it |
|---|---|---|---|
| 1 | `lane/recipes` (`97a68dc5`, `ef389d13`), merged into fresh3 `main` | hub, then the GitHub sync | Ships `single_house`, `market` and `neighbourhood_association` beside `housing_coop`. `housing_coop` itself is already on `main` (`ea3d2257`), so a co-op-only run does not wait for this |
| 2 | The `COMMUNITY_TEMPLATE` pass-through (section 3), merged in both repos | fresh3 `.github/workflows/provision-instance.yml` and `docker-compose.yaml`; onboarding `scripts/invites/add-pilot.mjs`, `server/utils/invites.ts`, `server/utils/checkout.ts` and `server/utils/provision-manifest.ts` | Without it, the site gets today's single group and never reads the template |
| 3 | A site image built from that `main`, with its sha7 noted | GHCR | The dispatch pins `image_tag`. An empty tag means latest, so pin it and record which image ran |
| 4 | The onboarding production deploy holding item 2's manifest field | Vercel production | The workflow fetches the manifest from `https://localnodes.xyz` (SIGNUP_ORIGIN is pinned) |
| 5 | "Before the dry run", items 1 to 4 of `.planning/gtm/LAUNCH-RUNBOOK.md`: production environment, QStash schedule, capacity agent, test inbox and the 100%-off coupon | Vercel, QStash, Stripe test, server | The 23-22 Task 0 precondition |
| 6 | The TA-5 check passes again after the last deploy (D-11 row: livemode false, endpoint enabled, 5 of 5 events) | `ta5-check.sh` | It is the hard gate; nothing else starts until it passes |
| 7 | Optional: 25.3's "Add a house" (house_v1 group template) | 25.3 lane, not on the hub yet | Without it, the organizer adds the house as a plain group by hand (section 3, last paragraph) |

`NUXT_PAID_SIGNUPS_ENABLED` and `NUXT_LAUNCH_OPEN` stay unset for the whole run. `[O]` reads `vercel env ls production` at the start and at the end and pastes both readings into the inbox.

## 2. Steps and what to record

Each row goes into `23-RUNBOOK-DRYRUN.md` with a date, a result and evidence. Evidence is a log line, a run id, a ledger row or a file name. Never record a key, an email address or a sign-in link.

| Step | Who | Do | Record | Stripe test mode |
|---|---|---|---|---|
| 0 | [O] | TA-5 check (`ta5-check.sh`, sha256 checked first) | The output lines, unchanged, in the D-11 evidence block | Reads the account and the webhook endpoint |
| 1 | [O] | Make invites: invite 1 with `--test`, invite 2 with `--test --coupon <100%-off coupon> --template housing_coop` (`scripts/invites/add-pilot.mjs`) | That both invites exist; that invite 2 carries `housing_coop`; the promotion code id (not its text) | Invite 2 creates a single-use promotion code |
| 2 | [O] | Invite 1: fill the form, press "Continue to card details" with no code | The 409 refusal sentence and the Vercel log line `create-checkout: refused, paid sign-ups not open` | Confirm that nothing new appears: no session, customer or SetupIntent |
| 3 | [O] | Room check: `GET /api/capacity` returns room true | The reading and its time | No |
| 4 | [O] | Invite 2: sign up as a housing co-op (for example "Practice Willow Co-op", described as a housing co-op with several houses; the template comes from the invite, not the form), subdomain `dryrun-coop-<date>`, the pilot code, test card 4242 | The price line as shown; the session id starts with `cs_test_` (if it starts with `cs_live_`, stop at once) | Yes: a setup-mode Checkout Session, then a customer and a SetupIntent |
| 4a | [O] | The first `checkout.session.completed` delivery to `/api/stripe-webhook` | Its HTTP status (2xx; a 400 means the webhook secret is wrong, so stop) | Yes |
| 5 | [O] | Stripe readings (a) after the card is saved, (b) while the site builds, (c) at ready, (d) the code's redemptions | Each object, at its time. Expect a $0 first invoice; record what Stripe shows | Yes: subscription with the code as its discount, first invoice, `times_redeemed` 1 of 1 |
| 6 | [O] | `gh run list --workflow provision-instance.yml`: the run the sign-up started | Run id, `image_tag`, conclusion; in the run log, the line `Verified COMMUNITY_TEMPLATE` that `update_env` prints | No |
| 7 | [O] | Over SSH, read only: `drush state:get localnodes.community_template` | `id: housing_coop`, `version: 1`, one group, `repeatable` holding `house` / `house_v1` | No |
| 8 | [O] | /success to ready, then the welcome mail | What the progress page showed at each stage; one welcome mail with the LocalNodes template | No |
| 9 | [O] | Sign in. The co-op group is named after the community, and the organizer is its manager. Add one house (section 3) | The group names and how the house was added | No |
| 10 | [O] | In the house: upload one public document through Import, ask the assistant about it, open a numbered source | Searchable time; that the answer is cited | No |
| 11 | [L] | `curl` `/user/login`; `scripts/ops/smoke-instance.sh dryrun-coop-<date>.localnodes.xyz <word> "<phrase>"` | "Pilot site answers: /user/login 200" and the smoke output | No |
| 12 | [L] | Add the site to `OPS-DIAGNOSIS.md` as "retire pending" | Subdomain, app uuid, date | No |
| 13 | [O] | Afterwards (23-22 Task 5): cancel the test subscription, delete the Coolify app, run reconciliation once more | That Stripe test mode shows no subscription for the site that can still renew | Yes: cancel the subscription; reconciliation reads Stripe |

Steps 2 and 4 to 5 are 23-22 Task 1 unchanged, apart from the community kind and the subdomain. Steps 6, 7 and 9 are what this run adds. 23-22 Tasks 2 to 4 (second use of the code, sweep lines, reconciliation, the full-server message, the guide walk) can run on the same site, or be left to the 23-22 run itself. That is 23.1's choice.

## 3. What `COMMUNITY_TEMPLATE=housing_coop` needs from provisioning

**What the site already does.** `localnodes:organizer-setup` (`OrganizerCommands::ensureFirstGroup`) reads `COMMUNITY_TEMPLATE` from the container's environment. It accepts only `^[a-z0-9_]{1,64}$`. It loads `localnodes_platform.community_template.<id>` and makes each starting group, naming it after `SITE_NAME`, with the organizer as manager. It then stores the template id, version, group ids and repeatable kinds in state `localnodes.community_template`. If the variable is unset or empty, the site makes today's single group and prints nothing. If the value names no template, the site prints a fixed sentence and makes the single group. That code is done, but the variable cannot reach it yet. The site's container gets only the variables named in the `environment:` block of the `opensocial` service in `docker-compose.yaml`; Coolify fills those `${...}` references from the app's settings and passes nothing else (see the header of `scripts/ops/tests/compose-env.test.sh`). That block names `SITE_NAME`, `ORGANIZER_EMAIL` and `LOCALNODES_COMMUNITY_SEED`, not `COMMUNITY_TEMPLATE`. Nothing upstream sets the variable either.

**What is missing, in order:**

1. **Sign-up app** (`localnodes-onboarding`). The pilot sign-up form has no community-kind field (only the early-access form asks for one), so the kind travels on the invite. `scripts/invites/add-pilot.mjs --template <id>` stores `communityTemplate` on the invite (`server/utils/invites.ts`). `server/utils/checkout.ts` copies it onto the `signup:{provisionId}` record when the checkout is created. `server/utils/provision-manifest.ts` returns it in the `/api/provision-manifest` response as `community_template`: a string, empty when the invite has none. The script accepts only `housing_coop`, `single_house`, `market` and `neighbourhood_association`. No screen changes; a form field would come later, after a design canvas.
2. **Workflow, manifest step** (`field()` is at line 204, `put_env SITE_NAME` at line 249): `TEMPLATE="$(field community_template)"`, then `[[ "$TEMPLATE" =~ ^[a-z0-9_]{0,64}$ ]] || manifest_failed "The manifest names an unusable community template."`, and `put_env COMMUNITY_TEMPLATE "$TEMPLATE"`. It does not need masking: the value is a fixed machine name, not organizer text.
3. **Workflow, env step** (next to `SITE_NAME`, around line 580): `if [ -n "$COMMUNITY_TEMPLATE" ]; then update_env "COMMUNITY_TEMPLATE" "$COMMUNITY_TEMPLATE"; fi`. A manual demo run sets nothing and keeps today's single group.
4. **Compose file** (`docker-compose.yaml`, the `opensocial` service's `environment:` block): add `COMMUNITY_TEMPLATE: ${COMMUNITY_TEMPLATE:-}` next to `LOCALNODES_COMMUNITY_SEED`. Without it, items 1 to 3 set a variable that never reaches the container, and check 1 of `compose-env.test.sh` fails as soon as item 3 lands.
5. **Order of setup steps.** The variable must be in the Coolify app's environment before the first deploy, because organizer-setup makes the groups once per site. This holds if item 3 runs in the same place as `SITE_NAME`, which is before the deploy call.
6. **Tests.** In fresh3, `scripts/ops/tests/provision-workflow.test.sh` checks three things. A manifest with `community_template` gives exactly one `update_env COMMUNITY_TEMPLATE`. An empty or missing field gives none and still provisions, so an older sign-up app keeps working. A value with a dot, slash or capital stops the manifest step. `scripts/ops/tests/compose-env.test.sh` passes with the new compose line. In the sign-up app: `add-pilot.mjs` refuses an id that is not on the list; creating the checkout copies the invite's template onto the sign-up record; the manifest returns it, and returns an empty string for an invite without one. Optional: a contract test that each id on the list has a `localnodes_platform.community_template.<id>.yml` in fresh3.

**A shortcut for the practice run only:** add a `community_template` workflow input that is used only when the manifest has no field. This would let `[O]` start a manual run without the sign-up app change (the compose line, item 4, is still needed). However, a sign-up-started run is dispatched by the app, not by hand, so the input would only help a manual run. I recommend items 1 to 4 instead.

**"A co-op with a house".** `housing_coop` makes one starting group, the whole co-op, named `{site}`. It lists houses as a kind the organizer adds one at a time ("Add a house", suggesting `house_v1`). No screen reads that list yet; it is 25.3's confirm step, which is not on the hub. Until 25.3 ships, step 9 adds the house as an ordinary flexible group from the site's own "Add a group", with the organizer as manager, and the log records that "house added by hand, not from the template". If the run must show the template adding the house, 25.3's "Add a house" goes into the merge list (section 1, item 7).

## 4. Stripe test mode, in one place

Stripe is touched in steps 0, 1 (invite 2's promotion code), 2 (to confirm nothing is created), 4, 4a, 5 and 13. No other step reads or writes Stripe. Live mode, a live key and a real card are never used. A `cs_live_` session id, or `livemode: true` from TA-5, stops the run at once with an inbox entry.
