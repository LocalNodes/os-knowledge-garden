# LocalNodes launch runbook

## In short

This is the list of things to do, in order, to open self-serve sign-up for LocalNodes. It is for Tom and for the orchestrator. Each step says who does it, the one terminal command to start with, what you should see, and how to undo it. Five steps lead to the public flag. Set-up that you do once is in "One-off set-up". What to do when a sign-up gets stuck is in "After launch: flags and stuck sign-ups".

Three rules hold for the whole runbook:

- Money first. Nothing here charges a real card until Tom has confirmed Stripe live mode in step 1. Until then every key is a Stripe test key (`sk_test_`) and the price is a test price.
- Paid sign-ups stay off until the repair command (launch-gate todo `2026-11-11-signup-repair-command-before-paid-signups.md`) and the live hard-path run (todo `2026-11-11-live-hard-paths-before-paid-signups.md`) are done. Until then the early waves are free pilots.
- Never edit the database (Upstash Redis) by hand on the money path. If a repair is needed, stop and tell the orchestrator.

A production dry run in Stripe test mode comes before the first pilot. What to have in place before it starts is in "Before the dry run", after step 5.

Commands marked "(syntax unchecked)" have not been run or checked against current docs. Try them with `--help` first, and fix this file if they differ. Commands run in the `localnodes-onboarding` repo unless a step says otherwise. Steps that read planning files (`less`, `grep` on `.planning/`) run in the planning repo, `fresh3`. Replace words in angle brackets, like `<production host>`, with the real value.

The public pages this runbook must match: [LANDING.md](../brand/LANDING.md), section 5 "Claims inventory".

### 1. Tom confirms launch shape, price, perks and Stripe live mode

**Who:** Tom. The orchestrator prepares the list and writes the answers down.

**Command:** `less .planning/workstreams/v4/phases/23-self-serve-onboarding/23-TOM-ASKS.md` (sitting B is the list to answer; sitting A answers are already recorded).

**Expect:** a written answer for each item in sitting B, in that file, with the date:

- Launch shape: the waves, grouped by kind of group (D-07). First wave: co-ops, online guilds or DAOs, land trusts.
- Price, and the perk or code each wave gets (D-09). The pilot offer is three months of hosting free (a 100% off code that lasts 3 months), then the full price.
- Stripe live mode: yes or not yet (D-11). The answer is "not yet" until the repair command and the live hard-path run are done.
- A second server: yes or no (D-08). This sets `NUXT_CAPACITY_MAX_SITES`.
- The real host report address (`NUXT_HOST_REPORT_EMAIL`, passed to every new site as `HOST_REPORT_EMAIL`). Dry-run sites use a test inbox the orchestrator picks.

**Undo:** change the answer in the file. Nothing is live yet.

### 2. Launch gate (LANDING.md §5)

**Who:** the orchestrator checks; Tom signs off.

**Command:** `node scripts/check-landing-claims.mjs` (syntax unchecked; the script is in the onboarding repo and checks the claims on the page).

**Expect:** every row in the claims inventory in [LANDING.md](../brand/LANDING.md) section 5 is either Live or cut from the page. The POSITIONING.md launch gate also needs funds and votes to be complete (Phase 25 at the earliest) and the birthday-party test to pass (Phase 25.1). The approved privacy sentence is on the page (LANDING.md section 3.9).

**Undo:** put a claim back to "not live" and cut its words from the page. Do not go to step 5.

### 3. Server room

**Who:** the orchestrator. Tom approves any new server or timer.

**Command:** `ssh <server> 'bash ~/bin/localnodes-capacity-push.sh ~/.config/localnodes/capacity-push.env'` (the capacity agent, run once by hand as the `localnodes` account).

**Expect:** one status line saying the reading was sent. In Vercel's logs for the site, a capacity report arrives. Then the timer runs it every 5 minutes (see "Capacity agent" in the set-up). Check `NUXT_CAPACITY_MAX_SITES` is set, and under 50.

**Undo:** `ssh <server> 'systemctl --user disable --now localnodes-capacity-push.timer'`. With no fresh reading the site refuses new sign-ups, which is the safe state.

### 4. Waves

**Who:** the orchestrator sends; Tom decides who and when.

**Command:** `node scripts/invites/import-wave.mjs --wave 1 --kinds "Co-op,Online guild or DAO,Land trust" --dry-run`

**Expect:** counts and ids only, no email addresses, and a line saying nothing was written. Run again without `--dry-run` to load the wave, then send the invite mail from Resend. Every mail to the early-access list carries the unsubscribe link (`{{{RESEND_UNSUBSCRIBE_URL}}}`). Then add pilots one at a time with `add-pilot.mjs` (see "Pilot coupon").

Before the first pilot that is not a test, check these:

- The lawyer-reviewed terms are in place (D-25). Tom decides when; the lawyer brief is `.planning/gtm/LAWYER-BRIEF-1111.md`.
- `NUXT_HOST_REPORT_EMAIL` is the real address (step 1), set before the first real pilot is built.
- Run `node scripts/reconcile-signups.mjs --hours 72` (see "Reconciliation") and read every row. The gate is: no row that needs a person. A "B-2 date" row with no warning is information (every healthy pilot with a coupon prints one), and a flag already in the "Dealt with" list at the end of this runbook does not count.

Send waves one at a time. Wait for the first wave to finish before the next.

**Undo:** an invite cannot be unsent. To stop a wave, set `NUXT_CAPACITY_MAX_SITES` to 0 and redeploy: no new sign-up can start. The two launch flags do not stop an invited person, because an invite passes the closed gate and a 100%-off code needs no paid sign-ups. A person who is already on Stripe's page when you redeploy can still finish, so run the reconciliation an hour later and look for a new sign-up. Sites already built are removed only with Tom's OK (D-18).

### 5. Open the public flag

**Who:** Tom says yes; the orchestrator runs it.

**Command:** `printf 'true' | vercel env add NUXT_LAUNCH_OPEN production` (syntax unchecked), then redeploy.

**Expect:** the sign-up page opens to anyone, not just invited people. The conditions are all true: steps 1 to 4 done, claims clear, a fresh capacity reading, the reconciliation prints nothing, and the first wave went through with no stuck sign-up.

**Undo:** `vercel env rm NUXT_LAUNCH_OPEN production --yes` (syntax unchecked), then redeploy. This closes the public page. Sites already built stay.

## Before the dry run

These are the things to have in place before plan 23-22 (the production dry run in Stripe test mode, `.planning/workstreams/v4/phases/23-self-serve-onboarding/23-22-PLAN.md`) starts. The orchestrator does all of it, from the laptop, where Vercel and Stripe are signed in. Tom does nothing here. The lane on desktop-dev cannot do any of it: it has no Vercel CLI, no Stripe CLI, no SSH to the server and no readable test inbox.

Do the five items in this order, because each one needs the one before. Commands run in the `localnodes-onboarding` repo unless an item says otherwise. Paths that start with `.planning/` are in the planning repo, `fresh3`. When all five are done, write an entry in `23-ORCH-INBOX.md` that says so. Plan 23-22 starts only after that entry.

Stay in test mode all the way through. Every Stripe key is `sk_test_`, neither `NUXT_LAUNCH_OPEN` nor `NUXT_PAID_SIGNUPS_ENABLED` is added (unset means closed and off). The dry run never sets either flag.

### 1. Merge and deploy

**Who:** the orchestrator.

**First, prove the Redis database answers.** Every route in the app reads or writes Upstash Redis, and since the 11-09 security follow-up the early-access form's rate limit fails closed: with no Redis, every early-access sign-up gets the generic 503. So before any deploy, send one `PING` through the database's REST URL, with the two values production uses:

```
read -r UPSTASH_URL; read -rs UPSTASH_TOKEN
curl -s -X POST -H "Authorization: Bearer $UPSTASH_TOKEN" "$UPSTASH_URL/ping"
```

(syntax unchecked: the two lines above have not been run.)

Expect `{"result":"PONG"}`. Anything else (on 2026-11-11 the old database's host no longer resolved: `getaddrinfo ENOTFOUND`) means stop: make a new database in the Upstash console, set `NUXT_UPSTASH_REDIS_URL` and `NUXT_UPSTASH_REDIS_TOKEN` (the REST URL and token) newline-free (see "Found by doing it" in item 2), `PING` again, and only then deploy. A new database starts empty; that is fine before any sign-up, because the only thing production keeps in Redis before then is the early-access rate limit, which lasts an hour.

**Do:** merge the branch `lane/phase-23` of the onboarding repo (its head when this was written was `6995ce2`; use the branch head) into the branch that Vercel deploys to production, push it, and let Vercel build the production deploy. Make sure that continuous integration has built the fresh3 image, and that the provision and teardown workflows (`provision-instance.yml` and `teardown-instance.yml`) are on `main` of `LocalNodes/os-knowledge-garden`. Set `NUXT_PROVISION_IMAGE_TAG` to empty, or to an image built from fresh3 commit `de67466d` or later (that image holds 23-35); see "Site image".

**Command:** `gh workflow list --repo LocalNodes/os-knowledge-garden` (syntax unchecked), then `vercel env ls production | grep NUXT_PROVISION_IMAGE_TAG`, then `gh secret list --repo LocalNodes/os-knowledge-garden` (see "Teardown workflow").

**Expect:** both workflow names are listed, the image variable is there, and both teardown secrets are listed. The latest production deploy in Vercel is the merged commit.

**Undo:** roll back to the previous production deploy: `vercel redeploy <old deployment URL> --scope localnodes` (on 2026-11-11 the pre-merge deploy was `6p15txgkb`; redeploying it made `1ra7q527x`). Nothing else in this section is live yet.

**If Redis dies after the deploy:** the early-access form answers 503 to everyone (fail closed is right for the rate limit; do not change it), sign-in links, invites and sign-ups stop, and the capacity report answers 500. The roll-back above does not help once today's code is the only one with the gates: make a new database, set the two values, `PING`, then `vercel redeploy <current deployment URL> --scope localnodes` so the deploy picks them up. The old pre-merge deploy is the stop-gap only while there are no invites or sign-ups, because its early-access route let requests through when Redis was unreachable.

### 2. Vercel production environment and the QStash schedule

**Who:** the orchestrator.

**Command:** `vercel whoami` (syntax unchecked) must show the right account. Then add every key in the "Keys" table with `vercel env add <NAME> production`, and the four "make" keys with `openssl rand -hex 32 | tr -d '\n' | vercel env add <NAME> production` (syntax unchecked), as that section shows. Four values differ from a normal set-up:

- `NUXT_LAUNCH_OPEN` is **not added at all**. Unset means closed (`nuxt.config.ts`, line 7).
- `NUXT_PAID_SIGNUPS_ENABLED` is **not added at all**. The "Keys" table says false; an unset key means the same thing to the app (`nuxt.config.ts`, line 65), and the dry run checks that a paid sign-up is refused while the key is unset.
- `NUXT_CAPACITY_MAX_SITES` is a number above the count of sites already on the server and under 50, set after item 3 shows a fresh reading. With 0 every sign-up would be told the server is full.
- The Stripe key is `sk_test_`, the price is a test price, and `NUXT_STRIPE_CURRENCY` equals that price's currency (see "Currency"). The webhook endpoint is the one in "Stripe webhook", with its five events.

Then create the QStash schedule, running the commands in "QStash schedule" in that order: `read -rs QSTASH_TOKEN && export QSTASH_TOKEN`; the `SWEEP_URL` and `NUXT_CRON_SWEEP_URL` lines; the two signing-key lines that pipe straight into `vercel env add`; the schedule call; then redeploy. The signing keys are piped and never shown. Never run the bare `/v2/keys` command.

**Found by doing it (orchestrator, 2026-11-11):**
- **A piped value keeps its trailing newline.** `echo 10 | vercel env add …` stored `"10\n"`. Every value piped into `vercel env add` goes through `printf '%s'` or `| tr -d '\n'`; the lines in this runbook now do.
- **Redeploy** is `vercel redeploy <deployment URL> --scope localnodes`. Without `--scope` it says "Deployment belongs to a different team".
- **`vercel env rm` needs `--yes`** to run without a prompt.

**Sensitive variables:** Vercel does not return the production value of a Sensitive variable. `vercel env pull` writes it empty or as `[SENSITIVE]`. Seen on 2026-11-11: `NUXT_COOLIFY_API_TOKEN`, `NUXT_GITHUB_TOKEN` and `NUXT_RESEND_API_KEY` come back empty; the Stripe test key and the Upstash values come back. That matters later, because the TA-5 check (item 5), the reconciliation and `add-pilot.mjs` all read keys that way. Do not make a key non-Sensitive to get around this, and never paste one into a file or a chat.

**Expect:** `vercel env ls production` lists the keys and does not list `NUXT_PAID_SIGNUPS_ENABLED`. Within 5 minutes of the redeploy the schedule shows a last run time, QStash logs status 200, Vercel's logs show five `cron-sweep:` lines in the order stops, held, billing, refunds, teardowns, and `curl -s -o /dev/null -w '%{http_code}' -X POST "$SWEEP_URL"` returns 401.

**Undo:** the undo lines in "Keys" and "QStash schedule".

### 3. Capacity agent

**Who:** the orchestrator. Tom approved the agent (TA-7).

**Done 2026-11-11:** Tom installed it as a user-level timer of the `localnodes` account (first successful run 11:51:42 UTC). The rest of this item is how to check or redo it.

**Command:** follow "Capacity agent": the env file, the script copied to `~/bin/localnodes-capacity-push.sh`, the user service and timer files, then `systemctl --user daemon-reload && systemctl --user enable --now localnodes-capacity-push.timer`, all as `localnodes`, no sudo. Then send one reading by hand: `ssh <server> 'bash ~/bin/localnodes-capacity-push.sh ~/.config/localnodes/capacity-push.env'`.

**Expect:** one status line saying the reading was sent, `ssh <server> 'systemctl --user list-timers | grep capacity-push'` shows the timer, and a capacity report arrives in Vercel's logs. Do not check with `systemctl list-timers | grep localnodes`: it also matches the unrelated `seat-guard@localnodes.timer`, so it passes with nothing installed. A reading lasts 15 minutes. When it is fresh, set `NUXT_CAPACITY_MAX_SITES` as item 2 says and redeploy.

**Undo:** `ssh <server> 'systemctl --user disable --now localnodes-capacity-push.timer'`. With no fresh reading the site refuses new sign-ups, which is the safe state.

### 4. A test inbox and the test coupon

**Who:** the orchestrator.

**The inbox.** Pick one inbox that the orchestrator can read. It receives the invite mails (the dry run uses four invite addresses: a refusal check, the pilot, a second use of the code, and the guide site; use plus-addresses of the same inbox) and it is the value of `HOST_REPORT_EMAIL`. Never write an address in a planning file. One thing to settle first: `HOST_REPORT_EMAIL` reaches a new site through `docker-compose.yaml` (line 70, `${HOST_REPORT_EMAIL:-}`), but the provision workflow `.github/workflows/provision-instance.yml` does not set it (the file has no match for it). On a site where it is empty, the report form logs "No host address is set" and sends no host mail (`ReportProblemForm.php`, line 339). So before the first dry-run sign-up, check that the value will reach new sites by some route; if it will not, say so in `23-ORCH-INBOX.md`. This runbook has no command for it yet. The dry run's report step shows whether the host mail arrives.

**The coupon.** Make a test coupon with the command in "Pilot coupon", in Stripe test mode (the default):

`stripe post /coupons -d percent_off=100 -d duration=repeating -d duration_in_months=3 -d name="Pilot, 3 months free"` (syntax unchecked)

Keep the coupon id. The coupon must be 100% off: while paid sign-ups are off, a code on a smaller discount is refused at checkout. A pilot's subscription is created at ready and renews at full price after the three months unless it is cancelled, which is why the dry run ends by checking Stripe after a test site is removed.

**Add the test invites.** `node scripts/invites/add-pilot.mjs --email <address> --coupon <coupon id> --test --dry-run` first, then without `--dry-run`. The script reads its keys under the names `INVITE_HASH_SECRET`, `UPSTASH_REDIS_REST_URL`, `UPSTASH_REDIS_REST_TOKEN` and, with `--coupon`, `STRIPE_SECRET_KEY` (`scripts/invites/add-pilot.mjs`, lines 133 to 135). Vercel holds the same values under the names `NUXT_INVITE_HASH_SECRET`, `NUXT_UPSTASH_REDIS_URL`, `NUXT_UPSTASH_REDIS_TOKEN` and `NUXT_STRIPE_SECRET_KEY`, so a file pulled from Vercel does not fill the script's names by itself. "Pilot coupon" above names only `STRIPE_SECRET_KEY`. If the `--dry-run` says a name is missing, stop and say so in the inbox. Do not paste a key.

**Expect:** a coupon id, and a `--dry-run` that checks everything and writes nothing.

**Undo:** delete the coupon in the Stripe dashboard.

### 5. The TA-5 check

**Who:** the orchestrator, on the laptop. Not Tom: his confirmation is not needed, because his standing rule since 11-08 is that he does no spot checks and recorded evidence stands in.

**Command, first:** `sha256sum .planning/workstreams/v4/phases/23-self-serve-onboarding/ta5-check.sh`. It must print `c99cc35015e11cd90d517bbdc5587e632dae3a50e41488c29aca43cdd0af16c2`. If it prints anything else, stop and do not run the script.

**Command, then:** `bash .planning/workstreams/v4/phases/23-self-serve-onboarding/ta5-check.sh <linked onboarding checkout>`. The script only reads. It prints no key and no response body.

**Expect:** these lines, in this order:

- `key source: vercel production env`
- `account: acct_…`
- `livemode: false`
- one `endpoint:` line for each webhook endpoint. Read the line whose `url=` is exactly `https://<production host>/api/stripe-webhook`: that same line must show `status=enabled`, `livemode=false` and `wanted=5 of 5`. Another endpoint does not count, and the right host with another path does not count. The five events are `checkout.session.completed`, `checkout.session.expired`, `invoice.paid`, `invoice.payment_failed` and `invoice.payment_action_required`. The line ends with the `events=` list; keep it. A `*` in that list also counts as 5 of 5, so say so if it appears.

**Stop** on any of these: `livemode: true` (then write an inbox entry and do nothing else), `livemode: mixed`, `livemode: unknown (no endpoints)`, no `endpoint:` line with the exact production URL, a status that is not `enabled`, fewer than 5 of 5, or any line that starts with `ta5:`.

**If the script says Vercel did not hand back a usable key:** the key is a Sensitive variable (see item 2). The script says so. Run it again with the test key typed silently:

`read -rs TA5_STRIPE_KEY && export TA5_STRIPE_KEY && bash .planning/workstreams/v4/phases/23-self-serve-onboarding/ta5-check.sh <linked onboarding checkout>`

Take the `sk_test_` key from the Stripe test dashboard and paste it when `read` waits. Nothing shows on screen.

A key typed by hand shows nothing about the key production uses (the script then prints `key source: typed by hand`). So, in the same shell and before the variable is unset, put that same variable into production and redeploy: `vercel env rm NUXT_STRIPE_SECRET_KEY production`, then `printf %s "$TA5_STRIPE_KEY" | vercel env add NUXT_STRIPE_SECRET_KEY production` (both syntax unchecked; never `echo` the variable), then redeploy and run the script again. Add this line to the pasted output: `Typed key: installed in Vercel production and redeployed, deploy <deploy id>`. Without it the check does not count. Only then, last of all: `unset TA5_STRIPE_KEY`.

**Record:** paste the output lines under the D-11 row of `.planning/workstreams/v4/phases/23-self-serve-onboarding/23-RUNBOOK-DRYRUN.md`, with the date and the words "on record". Nothing in plan 23-22 starts before that row reads "livemode false, enabled, 5 of 5 events".

**Undo:** none; the check only reads.

### 6. The host report address

Since onboarding `a9e55ba` the sign-up app passes one host address to every new site: Vercel's `NUXT_HOST_REPORT_EMAIL` goes into the provision manifest as `host_report_email`, and the build workflow writes it to the site's Coolify app as `HOST_REPORT_EMAIL` (`provision-instance.yml`). Empty means new sites get none, and a member's page report reaches no host. It is one plain address, the same for every site; a site built before it was set keeps none.

For the dry run, set it to the test inbox from item 4 before the first sign-up. It is the orchestrator's step.

**Command:** `read -r HOST_INBOX && printf '%s' "$HOST_INBOX" | vercel env add NUXT_HOST_REPORT_EMAIL production` (syntax unchecked), then redeploy. Type the address when asked; it does not go into any file.

**Expect:** after the pilot site is built, its Coolify app's environment lists `HOST_REPORT_EMAIL` with that inbox. If it does not, record it as a fault in the dry-run ledger and write an inbox entry; then, for the dry run only, add the line on the Coolify app by hand and restart the app (a restart of an installed site runs database updates and a cache rebuild only; it imports no config).

**Record:** the lane writes "HOST_REPORT_EMAIL: from the manifest" (or "set by hand after a fault") in the dry-run ledger.

**Undo:** `vercel env rm NUXT_HOST_REPORT_EMAIL production --yes` (syntax unchecked), then redeploy. Sites already built keep their value.

## One-off set-up

Do each part once. The orchestrator does all of them unless it says Tom. Put the real values in Vercel (production), never in a file in the repo. Before you start, check that `vercel whoami` shows the right account (syntax unchecked).

### Keys

Add each key with `vercel env add <NAME> production` and type the value when asked. Do not paste a secret on the command line. The four keys marked "make" are random: make each with `openssl rand -hex 32 | tr -d '\n'` piped into `vercel env add`.

| Key | What it is | Value |
|---|---|---|
| `NUXT_BYO_KEY_SECRET` | Locks the AI keys organizers bring | make |
| `NUXT_CAPACITY_HEADROOM_MB` | Memory kept free on the server | 1024 |
| `NUXT_CAPACITY_MAX_SITES` | Most sites on the server; 0 means none | 0 until step 3, then under 50 |
| `NUXT_CAPACITY_MIN_DOCKER_FREE_GB` | Disk kept free | 10 |
| `NUXT_CAPACITY_PER_SITE_MB` | Memory one site needs | 2048 |
| `NUXT_CAPACITY_REPORT_SECRET` | The capacity agent's password | make |
| `NUXT_COOLIFY_API_TOKEN` | Lets the site talk to Coolify | from Coolify |
| `NUXT_COOLIFY_SERVER_UUID` | Which server the sites go on | from Coolify (without it every capacity reading says full) |
| `NUXT_CRON_SWEEP_URL` | The address QStash calls | see "QStash schedule" |
| `NUXT_GEMINI_API_KEY` | AI key for new sites | from Google |
| `NUXT_GEMINI_MODEL` | Which Gemini model | the default in `.env.example` |
| `NUXT_HOST_REPORT_EMAIL` | The host's address for page reports, passed to every new site | the test inbox for the dry run; Tom's real address before the first real pilot |
| `NUXT_GITHUB_REPO` | Repo with the build workflow | `LocalNodes/os-knowledge-garden` |
| `NUXT_GITHUB_TOKEN` | Starts the build workflow | a fine-grained token with `actions:write` and `metadata:read` |
| `NUXT_INVITE_HASH_SECRET` | Hides invite emails in storage | make |
| `NUXT_LAUNCH_OPEN` | Public sign-up flag | false until step 5 |
| `NUXT_MAIL_FROM` | Sender of the site's mail | the Resend address |
| `NUXT_OPENROUTER_CHOICE_ENABLED` | Lets organizers bring an OpenRouter key | false |
| `NUXT_PAID_SIGNUPS_ENABLED` | Paid sign-ups on or off | false (see below) |
| `NUXT_PROVISION_CALLBACK_SECRET` | The build workflow's password | make |
| `NUXT_PROVISION_IMAGE_TAG` | Which site image new sites use | an image built from fresh3 commit `de67466d` or later (it holds 23-35), or empty |
| `NUXT_QSTASH_CURRENT_SIGNING_KEY` | Proves a sweep call came from QStash | see "QStash schedule" |
| `NUXT_QSTASH_NEXT_SIGNING_KEY` | The same, for the next key | see "QStash schedule" |
| `NUXT_RESEND_API_KEY` | Sends mail | from Resend |
| `NUXT_RESEND_SEGMENT_ID` | The early-access list | from Resend |
| `NUXT_STRIPE_CURRENCY` | Currency of the price, lowercase | see "Currency" |
| `NUXT_STRIPE_PRICE_ID` | The monthly price | from Stripe (a test price until live mode) |
| `NUXT_STRIPE_SECRET_KEY` | Stripe key | `sk_test_` until step 1 says live |
| `NUXT_STRIPE_WEBHOOK_SECRET` | Proves a call came from Stripe | see "Stripe webhook" |
| `NUXT_UPSTASH_REDIS_TOKEN` | Database password | from Upstash |
| `NUXT_UPSTASH_REDIS_URL` | Database address | from Upstash |

`NUXT_PAID_SIGNUPS_ENABLED` stays false. Paid sign-ups stay off until the repair command (launch-gate todo `2026-11-11-signup-repair-command-before-paid-signups.md`) and the live hard-path run (todo `2026-11-11-live-hard-paths-before-paid-signups.md`) are done. It also stays false until pause and removal (B-2) ships. The latest date B-2 can ship is the earliest pilot's first full-price renewal: the sign-up date plus 3 months (Q-pilot-renewal). The reconciliation prints a warning 14 days before that date.

**Command:** `openssl rand -hex 32 | tr -d '\n' | vercel env add NUXT_INVITE_HASH_SECRET production` (syntax unchecked). If the pipe does not work, stop and tell the orchestrator. Do not run `openssl rand` on its own: that shows the secret on screen.

**Expect:** `vercel env ls production` lists the key.

**Undo:** `vercel env rm <NAME> production --yes` (syntax unchecked), then redeploy.

### Currency

An empty `NUXT_STRIPE_CURRENCY` makes every checkout fail with a 500. It must equal the price's currency.

**Command:** `stripe get /prices/<price id> | jq -r '.currency, .livemode'` (test mode is the default; the `--live` flag is syntax unchecked).

**Expect:** the first line is the currency, for example `usd`, and the same word is the value of `NUXT_STRIPE_CURRENCY`. The second line says `false` until live mode.

**Undo:** set `NUXT_STRIPE_CURRENCY` again and redeploy.

### Stripe webhook

**Command:** in the Stripe dashboard, Developers, Webhooks, add an endpoint at `https://<production host>/api/stripe-webhook` (menu names unchecked).

**Expect:** these five events are chosen, and no others: `checkout.session.completed`, `checkout.session.expired`, `invoice.paid`, `invoice.payment_failed`, `invoice.payment_action_required`. Copy the signing secret into `NUXT_STRIPE_WEBHOOK_SECRET` with `vercel env add`. In the same place, under subscription retries: Smart Retries over 7 days, and the end state "mark as unpaid". Never "cancel" (B-2). Send a test event from the dashboard; it should show a 200.

**Undo:** disable the endpoint in the dashboard. Sign-ups then stop completing.

### QStash schedule

QStash is the timer that calls the site every 5 minutes. Each call runs six sweeps in order: stops, held, billing, refunds, teardowns, pilotNotice (the pilot end notice; its line reads `ran=false unconfigured=true` when its keys are missing).

**Region.** A QStash token works only in its own region. The two hosts are `qstash.upstash.io` and `qstash-us-east-1.upstash.io`; the commands below use the first. If a call is refused with a token that is correct, run it again against the other host. On 2026-11-11 Tom's first run was refused and a second went through; which host accepted it was not recorded, so note it here the next time.

**Command:** `read -rs QSTASH_TOKEN && export QSTASH_TOKEN` (paste the token from the Upstash console, QStash, then press Enter; nothing shows on screen).

Then set the address, which must equal `NUXT_CRON_SWEEP_URL` byte for byte (https, no slash at the end, no query):

```
SWEEP_URL=https://<production host>/api/cron/sweep
printf '%s' "$SWEEP_URL" | vercel env add NUXT_CRON_SWEEP_URL production
```

Signing keys: in the Upstash console, QStash, Signing keys, copy the current and next keys into `NUXT_QSTASH_CURRENT_SIGNING_KEY` and `NUXT_QSTASH_NEXT_SIGNING_KEY` with `vercel env add`. Or pipe the answer straight into Vercel so it never prints:

```
curl -s -H "Authorization: Bearer $QSTASH_TOKEN" https://qstash.upstash.io/v2/keys | jq -r .current | tr -d '\n' | vercel env add NUXT_QSTASH_CURRENT_SIGNING_KEY production
curl -s -H "Authorization: Bearer $QSTASH_TOKEN" https://qstash.upstash.io/v2/keys | jq -r .next | tr -d '\n' | vercel env add NUXT_QSTASH_NEXT_SIGNING_KEY production
```

Never run the bare `/v2/keys` command. It prints both signing keys on screen.

Create the schedule:

```
curl -s -X POST "https://qstash.upstash.io/v2/schedules/${SWEEP_URL}" \
  -H "Authorization: Bearer $QSTASH_TOKEN" \
  -H "Upstash-Cron: */5 * * * *" \
  -H "Upstash-Method: POST" \
  -H "Upstash-Retries: 0" \
  -H "Upstash-Schedule-Id: localnodes-sweep" \
  -H "Content-Type: application/json" \
  -d '{}'
```

Redeploy after the variables are set. Fluid compute must be on in Vercel. Do not set `QSTASH_TOKEN` or `QSTASH_DEV` in Vercel. The free plan allows 1000 messages a day and 10 schedules; one call every 5 minutes is 288 a day.

**Expect (first run, within 5 minutes):**

- In the Upstash console the schedule shows a last run time.
- QStash logs the call with status 200.
- Vercel's logs show five `cron-sweep:` lines, one per step, in this order: stops, held, billing, refunds, teardowns.
- A call with no signature, for example `curl -s -o /dev/null -w '%{http_code}' -X POST "$SWEEP_URL"`, returns 401.

If QStash logs a 401, the signing keys in Vercel do not match, or `NUXT_CRON_SWEEP_URL` differs from the address QStash calls. Fix the key or the address and redeploy.

To change the signing keys: roll them in the Upstash console once, update both variables, redeploy, and check one run. Do not roll twice in a row.

**Undo:** `curl -s -X DELETE -H "Authorization: Bearer $QSTASH_TOKEN" https://qstash.upstash.io/v2/schedules/localnodes-sweep` (syntax unchecked). With no schedule nothing sweeps, so held, billing, refunds and teardowns all wait.

`NUXT_CAPACITY_MAX_SITES` stays under 50 until todo `2026-11-11-sweep-fairness-before-capacity-50.md` is done. Above that, one sweep could starve some sign-ups.

### Site image

`NUXT_PROVISION_IMAGE_TAG` must name an image built from fresh3 commit `de67466d` or later (it contains 23-35), or be empty. **Command:** `vercel env ls production | grep NUXT_PROVISION_IMAGE_TAG`. **Expect:** the line is there. **Undo:** `vercel env rm`, then redeploy.

### Teardown workflow

The workflow `.github/workflows/teardown-instance.yml` (23-36) deletes the Coolify app of a stopped site. It needs two GitHub secrets: `COOLIFY_API_TOKEN` (with write and delete rights) and `PROVISION_CALLBACK_SECRET` (equal to `NUXT_PROVISION_CALLBACK_SECRET`). The callback goes only to `https://localnodes.xyz`.

**Command:** `gh secret list --repo LocalNodes/os-knowledge-garden`

**Expect:** both names are listed. A teardown result is `deleted`, `gone`, `refused` or `failed`. `refused` and `failed` are left to Tom (D-18). Delete a Coolify app by hand only with Tom's OK.

**Undo:** remove the secret; the workflow then cannot delete anything.

### OPS-DIAGNOSIS ledger

Every site and every automated delete gets one row in `.planning/workstreams/v4/phases/20-production-baseline/OPS-DIAGNOSIS.md`, section 8, "Action log (append-only)". A row has the UTC time, the action, the target name or uuid, the image, the mechanism, the approval and the result. No secrets. For an automated delete the row reads "deleted by teardown-instance.yml (D-18 note), run <id>".

**Command:** `tail -n 20 .planning/workstreams/v4/phases/20-production-baseline/OPS-DIAGNOSIS.md`

**Expect:** a row for each site created or deleted since the last look.

**Undo:** add a correcting row. The log is append-only.

### Pilot coupon

The pilot offer is three months of hosting free (`.planning/gtm/PILOT-OFFER.md`). In Stripe that is a coupon with 100% off, repeating for 3 months.

**Command:** `stripe post /coupons -d percent_off=100 -d duration=repeating -d duration_in_months=3 -d name="Pilot, 3 months free"` (syntax unchecked).

**Expect:** a coupon id in the answer. Use `node scripts/invites/add-pilot.mjs --email <address> --coupon <coupon id> --wave 1 --dry-run` first. It needs the Stripe key in `STRIPE_SECRET_KEY`. Take away `--dry-run` to add the pilot. Add `--test` for a test pilot. The pilot still saves a card like everyone else; the code only makes the first months free.

**Undo:** delete the coupon in the Stripe dashboard. Codes already used keep working.

### Resend contact property

The early-access list has a property `waiting_for_room`. It is a String, created on 2026-11-08 (TA-8). The app writes the value `"true"`. The segment for the "room is available" mail filters on `waiting_for_room = "true"`.

**Command:** in the Resend dashboard, Audiences, Contact properties (menu names unchecked), check that `waiting_for_room` exists and is a String.

**Expect:** the property is there. The "room is available" mail has no owner yet. Before wave 2, Tom or the orchestrator decides who sends it and when.

**Undo:** none needed.

### Capacity agent

The capacity agent is `scripts/ops/capacity-push.sh`. It reads the server's free memory, disk and load and posts them to the site. It needs `jq`, `curl` and GNU `df`. Tom approved it (TA-7).

It runs as the server account `localnodes`, as a user-level systemd timer. That account has no sudo and needs none: lingering is on (so the timer runs with nobody signed in), and all four readings (memory, Docker disk, load, CPU count) work without root. Tom installed it on 2026-11-11; the steps below are the lane's write-up of a user-level install, not a copy of the installed units (the orchestrator compares the `ExecStart` line with `systemctl --user cat localnodes-capacity-push.service` and fixes this file if they differ). To redo it, check the script's sha256 first (`1dbecbd047797618b3f379fe7015d4521d02c6824c11a5bbfa244a7ffb9f250b` for `scripts/ops/capacity-push.sh` at fresh3 `d98caf1`; check again if the script changes).

**Command:** `ssh <server> 'loginctl show-user localnodes -p Linger && install -d -m 700 ~/.config/localnodes ~/bin ~/.config/systemd/user && install -m 600 /dev/null ~/.config/localnodes/capacity-push.env'` (syntax unchecked). Expect `Linger=yes` first.

Then put this one line in `~/.config/localnodes/capacity-push.env`, with the same value as Vercel's `NUXT_CAPACITY_REPORT_SECRET`, and copy the script to `~/bin/localnodes-capacity-push.sh`:

```
CAPACITY_REPORT_SECRET=<the value>
```

Install a timer that runs every 5 minutes. Service file `~/.config/systemd/user/localnodes-capacity-push.service` (`%h` is the account's home):

```
[Unit]
Description=LocalNodes capacity push

[Service]
Type=oneshot
ExecStart=/bin/bash %h/bin/localnodes-capacity-push.sh %h/.config/localnodes/capacity-push.env
```

Timer file `~/.config/systemd/user/localnodes-capacity-push.timer`:

```
[Unit]
Description=LocalNodes capacity push every 5 minutes

[Timer]
OnBootSec=1min
OnUnitActiveSec=5min

[Install]
WantedBy=timers.target
```

Then `systemctl --user daemon-reload && systemctl --user enable --now localnodes-capacity-push.timer`.

**Expect:** `systemctl --user list-timers | grep capacity-push` shows the timer, `systemctl --user show localnodes-capacity-push.service -p Result` (syntax unchecked) says `Result=success` after the first run, and the site stops saying "no fresh reading". (`systemctl list-timers | grep localnodes` is not a check: it matches the unrelated `seat-guard@localnodes.timer`.)

**Undo:** `systemctl --user disable --now localnodes-capacity-push.timer`.

**No agent instead:** install nothing. Before each dry-run sign-up, run the script once by hand over SSH (the command in step 3). A reading lasts 15 minutes.

### HOST_REPORT_EMAIL

Each new site gets `HOST_REPORT_EMAIL` from Vercel's `NUXT_HOST_REPORT_EMAIL` through the provision manifest (see "Before the dry run", item 6). Tom sets the real address before the first real pilot (step 1). **Command:** `vercel env ls production | grep NUXT_HOST_REPORT_EMAIL` (syntax unchecked). **Expect:** one line. **Undo:** none; each site takes the value when it is created.

### OpenRouter key re-check

When an organizer brings an OpenRouter key, check it and read the provider pins again whenever OpenRouter's endpoints change.

**Command:** `node scripts/ops/openrouter-probe.mjs --key-env ORGANIZER_KEY` (put the key in the environment variable first; `node scripts/ops/openrouter-probe.mjs --self-test` checks the probe itself).

**Expect:** a pass or fail line and no key in the output. In the logs a search for `sk-or-` finds nothing.

**Undo:** none; the probe only reads.

### Reconciliation

`scripts/reconcile-signups.mjs` lists sign-ups that are stuck or out of step. It only reads: it never writes, refunds, cancels, creates or deletes, and it prints no email address. Run it from the onboarding repo with the production keys, read from a temporary file that is deleted at once:

```
umask 077
T=$(mktemp)
vercel env pull --environment production "$T" --yes
set -a; . "$T"; set +a
node scripts/reconcile-signups.mjs --hours 72
rm -f "$T"
```

(`vercel env pull` flags are syntax unchecked. Never `cat` the temporary file, and never put it in the repo.) The `--hours` flag sets how far back to look at finished Stripe checkouts (default 72). Add `--json` for a machine-readable report. Exit 0 means it ran, even if it printed rows. Exit 1 means it could not read. Exit 2 means a missing key or a wrong flag.

**Expect:** "Nothing to report" when all is well. Otherwise one line per thing that needs a look, each with a row name, the sign-up id, the provision id, the site name, the state and the age.

**Undo:** nothing to undo. It writes nothing.

### Privacy sentence

The approved sentence for LANDING.md section 3.9 is recorded in `.planning/workstreams/v4/phases/23-self-serve-onboarding/23-RULINGS-1108.md` (TA-2, rewritten). **Command:** `grep -n "3.9" ../brand/LANDING.md`. **Expect:** the page uses that sentence word for word. **Undo:** put the sentence back.

## After launch: flags and stuck sign-ups

### Every day

The orchestrator runs the reconciliation (see "Reconciliation") once a day while sites are being sold. Tom is told only about money or a person to contact.

Also read the five `cron-sweep:` count lines in Vercel's logs. They come in this order, with these counts:

- stops: `due settled stopped cleared busy errors`
- held: `due mailed confirmed expired busy errors`
- billing: `due charged held declined pending activated busy errors refundStarted refundBusy`
- refunds: `due refunded pending problems tornDown busy cleared errors waiting`
- teardowns: `due tornDown mailed busy cleared errors`

If `errors` is above 0, or the refunds `waiting` count is above 0 on three runs in a row (15 minutes), the orchestrator looks the same day. A `waiting` count that stays up means a backlog. The cap (`NUXT_CAPACITY_MAX_SITES` under 50) is why a backlog cannot starve a sign-up today.

Every entry below has "Means:", "Check in Stripe:", "Do:" and "Record repair:". To find a provision in Stripe, use its provision id (printed on the row): `stripe get /v1/subscriptions/search -d "query=metadata['provision_id']:'<provision id>'"` (syntax unchecked). If the row has no provision id, find the customer from the checkout session first: `stripe get /checkout/sessions/<session id>`, then `stripe get /subscriptions -d customer=<customer id>`.

Every "Record repair:" line says the same thing: stop and tell the orchestrator; do not edit Redis by hand.

### Practice pilot sites (group funds and decisions)

A sign-up provisioned with `web3=practice` (the switch, B4, decides when) proves its group funds and decisions work before it reports ready.

| What you see | What it means | What to do |
|---|---|---|
| `failed` with `web3_enable_failed` | The site could not turn on `localnodes_web3` (on the install, a resume, or a redeploy before hand-over) | Read the app's deploy log for the drush error. The site's own failure waits 10 minutes; a restart that works in that time still sends ready. |
| `failed` with `web3_check_failed` | `drush localnodes-web3:check` failed for about two minutes on the install, a resume, or a redeploy before hand-over (a module or the Sepolia network off, the gas sponsor not set up, not answering, or its balance unreadable) | Run `drush localnodes-web3:check` in the app's container: it prints one fixed reason on stderr. A restart checks again. |
| A ready sign-up record with `relayerAddress` | The site's gas-sponsor wallet, public address only | Run the `fund-practice-relayer` workflow from main with the sign-up's provision id; it reads the address itself, sends 0.1 Sepolia test ETH once, and prints FUNDING lines in the run summary. Never type the address by hand. It shares the `sepolia-test-wallet` group with `governance-judge` (same practice wallet), so runs queue one at a time; a dispatch while one runs and one waits cancels the waiting run (funding or judge), which did nothing yet: dispatch it again. A `FUNDING_STOP` line names the reason (for example "the practice wallet is low"); `not_mined_yet` means run it again later; `nonce_used_no_receipt` or `record_stopped` goes to the orchestrator. Such a record has no way out in the app for pilots, and never a Redis hand edit: send test ETH by hand to the relayer's public address, or provision the practice site again. Any test ETH left at teardown is lost (Q5). |

### Flags

#### site_never_answered

**Means:** the site did not answer over HTTPS within 24 hours of being ready. No card was charged. The record waits in no sweep. The record field is `siteNeverAnswered`.
**Check in Stripe:** there should be no subscription for the provision id.
**Do:** check the site and the Coolify app. Decide with the organizer whether to try again or remove it.
**Record repair:** stop and tell the orchestrator; do not edit Redis by hand.

#### stripe_unclear

**Means:** Stripe gave a stored error and nothing could be taken over three times (billing review), or the tenth pending or unclear outcome was reached (billing rejected).
**Check in Stripe:** the subscriptions for the provision. Exactly one: the sign-up should take it over. None: the attempt should start again.
**Do:** write down which it is (one or none) for the orchestrator.
**Record repair:** stop and tell the orchestrator; do not edit Redis by hand.

#### multiple_subscriptions

**Means:** more than one subscription exists for one provision.
**Check in Stripe:** list the subscriptions for the provision. Cancel all but the right one, and refund any second charge.
**Do:** once exactly one subscription is left, tell the orchestrator which.
**Record repair:** stop and tell the orchestrator; do not edit Redis by hand.

#### idempotency_mismatch

**Means:** Stripe refused a repeat of a call whose content had changed (billing rejected, invalid). That call made no charge.
**Check in Stripe:** make sure no subscription exists for the provision.
**Do:** if none exists, tell the orchestrator the attempt can start again.
**Record repair:** stop and tell the orchestrator; do not edit Redis by hand.

#### refund_started

**Means:** information for Tom: one per automatic refund.
**Check in Stripe:** the refund appears on the payment.
**Do:** nothing, unless a `refund_problem` follows for the same sign-up.
**Record repair:** stop and tell the orchestrator; do not edit Redis by hand.

#### refund_problem

**Means:** the automatic refund could not be made, or does not match. The record field `refundProblem` says which (mismatch, partial, no_invoice, no_amount, payment, multiple, or a Stripe status). If `refundSettledAt` is set, the cancel is done and only the refund waits.
**Check in Stripe:** the payment and its refunds for the provision.
**Do:** finish the refund by hand in Stripe. Then tell the orchestrator.
**Record repair:** stop and tell the orchestrator; do not edit Redis by hand.

Two longer shapes of this flag exist:

- `refund_problem:{sid}:pending`: the refund has been pending at Stripe for 7 days. It is still being checked. Look at the refund in Stripe.
- `refund_problem:{sid}:cancel`: the subscription's cancel has not worked. It was raised after 7 days, or at once when a refund problem came with a cancel that failed. It is still tried again, and the sign-up stays in the refunds sweep. A subscription Stripe no longer knows keeps this flag up for good. Confirm in Stripe that the subscription is canceled or gone, so it cannot renew, then tell the orchestrator.

`{sid}` is the sign-up id. It holds underscores, never a colon.

#### late_activation

**Means:** the site came up after the refund or the delete had started. The teardown finishes.
**Check in Stripe:** the refund went through.
**Do:** a person writes to the organizer.
**Record repair:** stop and tell the orchestrator; do not edit Redis by hand.

#### late_activation, kept (`late_activation:{sid}:kept:mail_{sent|maybe|none}:{steps}`)

**Means:** a free site was kept. `steps` (and `lateKeptAfter` on the record) list what had already run: cancel, hold, lock, card, invite, capacity, aikey. This site has no subscription; it gets one when B-2 ships. The site stays free and unbilled, and no card is asked for again before B-2. Never subscribe a kept site by hand.
**Check in Stripe:** if `cancel` is listed, the subscription is canceled. Nothing to restart.
**Do:** put back the invite and the AI key if they are in `steps`. `mail_sent` or `mail_maybe` means the organizer may hold a "Stopped" mail that is not true: write to them.
**Record repair:** none. The flag stays in the list as the register of kept sites that B-2 must give a billing home before their first full-price renewal.

#### held_until_bad

**Means:** a held payment has no usable `heldUntil`. It stays held and the flag is raised again on every run.
**Check in Stripe:** the invoice of the provision.
**Do:** tell the orchestrator what the invoice shows.
**Record repair:** stop and tell the orchestrator; do not edit Redis by hand.

#### teardown_refused_or_failed

**Means:** the delete workflow refused or failed.
**Check in Stripe:** the subscription is canceled.
**Do:** Tom decides. A Coolify app is deleted by hand only with Tom's OK (D-18), and gets an OPS-DIAGNOSIS ledger row.
**Record repair:** stop and tell the orchestrator; do not edit Redis by hand.

#### paid_after_void

**Means:** an invoice was paid after it was voided, or after the sign-up was stopped.
**Check in Stripe:** the invoice and its payment.
**Do:** refund it in Stripe.
**Record repair:** stop and tell the orchestrator; do not edit Redis by hand.

#### paid_in_review (`paid_in_review:{sid}:{eventId}:{invoiceId}:{amount}`)

**Means:** a payment came in while billing waited for a person. One flag for each event.
**Check in Stripe:** the invoice, and the subscription it belongs to.
**Do:** read it with the review row above it. Decide: keep the subscription, or refund the payment.
**Record repair:** stop and tell the orchestrator; do not edit Redis by hand.

#### Flags the code does not know

A flag whose kind is not in the list prints as "unknown flag". It is never dropped. Tell the orchestrator.

### Rows that are not flags

#### no provision record, record expired

**Means:** a finished checkout has no sign-up record. "Record expired" means the repeat-call key still shows the subscription id, so the record has aged out.
**Check in Stripe:** the checkout session and its subscription.
**Do:** if a subscription is running, tell the orchestrator.
**Record repair:** stop and tell the orchestrator; do not edit Redis by hand.

#### triggered, no run

**Means:** the build was started more than 15 minutes ago and has not moved on.
**Check in Stripe:** nothing yet; no card is charged before the site is built.
**Do:** look at the build run in GitHub Actions for the repo.
**Record repair:** stop and tell the orchestrator; do not edit Redis by hand.

#### waiting for a person

**Means:** the sign-up is ready, but billing waits on a person (review or rejected), or the site never answered. It is in no sweep, so nothing moves it.
**Check in Stripe:** subscriptions for the provision.
**Do:** read the review or flag with it. See `stripe_unclear` and `site_never_answered` above.
**Record repair:** stop and tell the orchestrator; do not edit Redis by hand.

#### built, not paid

**Means:** a site is built but billing has not finished, for more than 24 hours since the last update. A sweep may have stalled.
**Check in Stripe:** the subscription and its latest invoice.
**Do:** check the QStash logs and the `cron-sweep:` lines. If those look fine, tell the orchestrator.
**Record repair:** stop and tell the orchestrator; do not edit Redis by hand.

#### paid, not activated

**Means:** the card was charged, the site was not activated by its deadline, and the sign-up is still ready. The refund should have started.
**Check in Stripe:** the payment and any refund.
**Do:** on the site, run `drush state:get localnodes.organizer_activated`. If activation fails with a 503, check the Resend mail first.
**Record repair:** stop and tell the orchestrator; do not edit Redis by hand.

#### refund waiting

**Means:** the status is refunding or refunded. The row shows `refundProblem`, `refundSettledAt` and whether the refund is done or the cancel is closed. It says "needs attention" when `refundProblem` is set.
**Check in Stripe:** the refund and the subscription.
**Do:** see `refund_problem` above.
**Record repair:** stop and tell the orchestrator; do not edit Redis by hand.

#### teardown unfinished

**Means:** a delete was started over an hour ago and has not ended with `deleted` or `gone`, or it ended with `refused` or `failed`.
**Check in Stripe:** the subscription is canceled.
**Do:** see `teardown_refused_or_failed`.
**Record repair:** stop and tell the orchestrator; do not edit Redis by hand.

#### index mismatch

**Means:** a sign-up that must be in a sweep is not, or a sweep holds a name with no sign-up. A sign-up must never leave every sweep while its subscription can still renew.
**Check in Stripe:** whether the subscription is running.
**Do:** tell the orchestrator at once if a subscription is running.
**Record repair:** stop and tell the orchestrator; do not edit Redis by hand.

#### subscription without a record

**Means:** a running subscription belongs to a sign-up that is torn down, refunded or declined. It can still renew.
**Check in Stripe:** the subscription.
**Do:** tell the orchestrator. Cancel it in Stripe if Tom agrees.
**Record repair:** stop and tell the orchestrator; do not edit Redis by hand.

#### pilot without end

**Means:** a running subscription is a free pilot without its frozen end. Either it is marked `pilot: ends` but its `cancel_at` is missing or differs from `pilot_ends_at`, or it has a 100% discount and no pilot mark at all. Left alone it renews at full price when the discount runs out. The row shows the subscription id, the mark and the `cancel_at` date.
**Check in Stripe:** the subscription's `cancel_at`, its metadata (`pilot`, `pilot_ends_at`) and its discount.
**Do:** tell the orchestrator at once. The sign-up app never makes such a subscription, so this means a hand edit in Stripe or a bug. Do not set `cancel_at` by hand without the orchestrator.
**Record repair:** stop and tell the orchestrator; do not edit Redis by hand.

#### pilot notice not sent

**Means:** a free pilot ends within 12 days and its subscription has no `pilot_notice_sent` mark, so the sweep could not send the end notice or could not confirm it went out. The row shows the subscription id and the end date.
**Check in Stripe:** the subscription's metadata (`pilot_notice_sent`) and `cancel_at`. Then check Resend for a pilot end notice to that organizer.
**Do:** if Resend shows the notice was delivered, only the mark is missing. If no mail went out, tell the orchestrator, who writes to the organizer by hand with the end date (a hand-written mail carries no continue link; the organizer answers by mail). Do not send a second notice when one was delivered.
**Record repair:** set `pilot_notice_sent` on the subscription in Stripe (the date the mail went out), with the orchestrator's agreement. Do not edit Redis by hand.

#### pilot ended

**Means:** a free pilot ended by itself: its subscription is canceled with the `pilot: ends` mark, because the organizer did not say yes. The site keeps running, unchanged; the app is not told, and the teardown check refuses a lapsed pilot. The row prints `endedAt`, `noticeFrom` (end + 23 days), `removeFrom` (end + 30 days) and `removalDue` (true from day 30). It needs a person for 60 days after the end (or when the end date is unknown); after that it is information only, so a site still up then is found by its date, not by the mark. Nothing in the app removes the site.
**The rule (Tom, 2026-11-11):** a lapsed pilot's site stays up unchanged for 30 days after the end, then a person removes it after a written notice sent at least 7 days before the removal. The pilot end mail says the same: "Your site stays open for 30 days after that so you can export what you need, and we'll write to you at least a week before we remove it."
**Check in Stripe:** the subscription is canceled, has no unpaid invoice, and its metadata still says `pilot: ends` (a `pilot: continued` subscription that was canceled later is not this row).
**Do:** the steps under "Removing a lapsed pilot's site" below.
**Record repair:** none in Redis. Each removal gets an OPS-DIAGNOSIS ledger row.

##### Removing a lapsed pilot's site

A hand job for the orchestrator, until a removal route exists (todo `2026-11-11-healthy-site-removal-route.md`). Nothing goes to a real organizer before the practice run.

1. **Who is due for the notice:** every "pilot ended" row whose `noticeFrom` date has come, with no later yes (the subscription is still canceled and still marked `pilot: ends`) and no notice sent yet for it. Look the site up by the row's provision id.
2. **The notice**, on or after `noticeFrom` and at least 7 days before the removal. Plain text, from hello@localnodes.xyz, to the organizer's sign-up address, written by a person (the app has no such mail). It says, in plain words: the free pilot ended on <endedAt>; the site <site address> will be removed on or after <removal date>, at least 7 days after this mail; until then it stays up as it is; to keep a copy of the community's pages and files, "ask us for a copy" by replying (the export command now exists, so a copy can be made; who may ask for one and how it is handed over are not decided yet: pilot-sheet answers 12 and 16); to keep the site instead, reply before the removal date and we will set it up at the normal price. Record the date sent next to the provision id (not the address) in the OPS-DIAGNOSIS ledger.
3. **Wait** until both have passed: `removeFrom`, and 7 full days after the notice. If the organizer replied, stop and tell Tom; do not remove.
4. **Remove:** first check again in Stripe that the subscription is canceled and nothing can renew. Then delete the site's Coolify app, with Tom's OK (D-18). A copy promised in step 2 is made and sent before the delete.
5. **Record:** an OPS-DIAGNOSIS ledger row (UTC time, action "hand removal: lapsed pilot", target name or uuid, notice date, approval). The sign-up record is left to age out.

#### B-2 date

**Means:** the earliest date a discount ends on a running subscription. The row warns when that is 14 days away or less. A pilot still marked `pilot: ends` is canceled by Stripe at its end instead of renewing; only a pilot whose organizer said yes (`pilot: continued`) or a paid discount renews at full price on that date.
**Check in Stripe:** the subscription's discount end date.
**Do:** pause and removal (B-2) must ship before that date. Tell Tom.
**Record repair:** none.

### The welcome mail

A second welcome mail is possible. The mail lease is renewed 180 seconds before the send and nothing limits a slow send below that, so a slow send, or a crash after delivery and before the record says it was sent, can send it twice. It is known and harmless. Nothing is planned.

### Flags stay

Flags are never removed, so a dealt-with flag keeps showing; keep a dated 'dealt with' list at the end of this runbook.

## Dealt with

Date, sign-up id, flag, what was done. Add a row each time.

| Date | Sign-up id | Flag | What was done |
|---|---|---|---|
