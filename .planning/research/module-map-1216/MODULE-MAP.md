# Module map: what we build, where each piece belongs, and how to build it

Written 2026-12-16. Read-only: no code was changed. Everything below was read from hub main `416ce7f72` (desktop `~/hub/fresh3.git`), the five module hubs (`~/hub/<module>.git`), the relayer hub, and the v5 phase branches. Each claim names its file.

## The short answer

Most of what we build is already in the right place, and the shape to copy is one we already use: a general module that any Drupal site can install, plus a thin add-on for Open Social (`group_treasury` with its `social_group_treasury` add-on). What is wrong is the direction of a few dependencies. The LocalNodes platform module is both the list of everything a site switches on and a toolbox that other modules reach back into. Three of our most reusable ideas (group rules, decisions, duties) are being built so they only work inside LocalNodes. Nothing here blocks the pilot. The cheap fixes go into the phases being built now, and moving modules onto drupal.org waits until after the pilot, as already ruled.

What I recommend, in five lines:

1. **Four layers, with dependencies pointing down only:** (a) general Drupal modules, (b) Open Social add-ons, (c) the LocalNodes distribution, (d) outside services. A lower layer never names a higher one. When it needs to, it offers a plug-in point that the higher layer fills.
2. **The publishing question is settled:** `safe_governance` and `gas_sponsor` sit in the right layer. Their next pre-releases can go ahead under the existing delegation. The two layer fixes in that family are already ruled and can ride in later alphas: voting no longer requiring the fee module (F41), and the group-fund logic moving out of the accounts module after the pilot (A7-1128).
3. **Fix two things now, while they are cheap:**
   - The duties module (Phase 68, at plan 1 of 12) should not depend on the decisions module. Its "Our milestones" block belongs in the platform.
   - The decisions module (Phase 64, not started) should be built with no dependency on the platform, with its Open Social screens in a separate add-on folder.
4. **Move one small rule into its own module:** `MembersOnlyScope`, the one rule for "inside a members-only group". Three modules reach into the platform for it today (group rules, moderation, events). Moderation and events, together with the document importer's site-guide lookup, form loops: the platform requires each of them, and each calls back into the platform.
5. **After the pilot, graduate in this order:** `social_ai_indexing` first, then `group_agreements`, `group_decisions` (with consensus folded in) and duties. Each goes through a short checklist (section 4), and you approve each permanent name.

## Words used in this document

- **Module**: one installable piece of a Drupal site, in its own folder. Each has an `.info.yml` label file that lists the modules it needs (its hard dependencies).
- **Submodule**: a smaller module shipped inside another module's folder and project. For example, `social_group_treasury` lives inside `group_treasury`.
- **Contrib**: short for "contributed". These are modules published on drupal.org for anyone to install, as opposed to custom modules that live only in our own repository. Our five web3 modules are contrib.
- **Group**: the contrib module that gives Drupal groups with members, roles and group content. Open Social is built on it.
- **Open Social**: the Drupal product LocalNodes is built on. It is packaged as an **install profile**: the instructions Drupal follows the first time it installs a site (which modules, which settings). A **distribution** is a ready-made Drupal product, meaning an install profile plus its modules.
- **Recipe**: a newer Drupal feature. It is a small folder that names modules to switch on and settings to apply, applied once on a fresh site. Ours are in `recipes/`.
- **Plug-in point**: a way for one module to let others add to it without naming them, such as a Drupal hook, an event, or an interface that other modules implement and tag. `localnodes_proposal_feed` is a good example: any module can register a "proposal source" with it.
- **Update hook**: code that changes an existing site's database when a module is updated. Our repo's rule is none for configuration changes. Published modules get a small one only for a new table or column (H39).
- **Patch**: a small change file we apply to someone else's code at build time. Ours are in `patches/`, each with a draft upstream issue in `patches/issues/`.
- **Lock file** (`composer.lock`): pins the exact version of every package a build installs.

---

## 1. Inventory: every module that exists or is planned

How to read the dependency column: "core" means Drupal core only; "contrib: X" names general contrib modules; "Group" and "Open Social" as named; "ours: X" is another of our modules.

### 1a. Our five published modules (each in its own repository, all on drupal.org)

| Module | What it does | Where it lives | Hard dependencies | Status |
|---|---|---|---|---|
| `siwe_login` | Sign in with an Ethereum wallet (the Sign-In with Ethereum standard) | own repo `~/hub/siwe_login.git`, drupal.org/project/siwe_login | core only | built, released |
| `siwe_login_waap` (submodule) | One "Sign in" button (email, Google, wallet) using the WaaP service as the signer | inside `siwe_login` | ours: siwe_login; loads WaaP's script from jsDelivr | built, released |
| `safe_smart_accounts` ("accounts") | Safe multi-signature accounts for signed-in people: payments, approvals, the network list | own repo, drupal.org | core; ours: siwe_login | built, released (alpha) |
| `gas_sponsor` | Asks our relayer service to pay network fees by intent, and shows the fee account page | own repo, drupal.org | core; ours: safe_smart_accounts; needs the relayer service | built, released (alpha) |
| `safe_governance` | A Safe's voting rules: Snapshot votes, Zodiac Reality to carry them out, Hats roles | own repo, drupal.org | core; ours: safe_smart_accounts, gas_sponsor | built, released (alpha) |
| `safe_governance_group` (submodule) | The group's Votes tab and voting set-up | inside `safe_governance` | Group; ours: safe_governance, group_treasury | built, released |
| `group_treasury` | A Safe as a Group's fund | own repo, drupal.org | Group; ours: safe_smart_accounts | built, released (alpha) |
| `social_group_treasury` (submodule) | Open Social screens for the group fund | inside `group_treasury` | Open Social; ours: group_treasury | built, released |

Versions on 12-16 (hub tag, drupal.org tag, version our build installs):

| Module | Newest hub tag | Newest drupal.org tag | Our lock file |
|---|---|---|---|
| siwe_login | 1.0.0-beta12 | 1.0.0-beta12 | 1.0.0-beta12 |
| safe_smart_accounts | 1.0.0-alpha13 | 1.0.0-alpha12 | 1.0.0-alpha9 |
| group_treasury | 1.0.0-alpha11 | 1.0.0-alpha10 | 1.0.0-alpha10 |
| safe_governance | 1.0.0-alpha6 | 1.0.0-alpha5 | 1.0.0-alpha5 |
| gas_sponsor | 1.0.0-alpha1 | 1.0.0-alpha1 | 1.0.0-alpha1 |

**Correction to the root `CLAUDE.md`:** it calls `safe_governance` and `gas_sponsor` "not yet published". Both have drupal.org projects and released alphas, and our lock installs them from drupal.org's packages (`composer.lock`: safe_governance-1.0.0-alpha5.zip, gas_sponsor-1.0.0-alpha1.zip). What neither has is a stable release.

### 1b. Custom modules on hub main (`html/modules/custom/`)

Sizes are lines of PHP outside tests, to show weight.

| Module | What it does | Where it lives | Hard dependencies | Status |
|---|---|---|---|---|
| `localnodes_platform` | The LocalNodes site itself. It configures the AI stack (Solr, Qdrant, Gemini) and installs the search indexes the assistant reads. It also holds roles and privacy rules, notice mail, the newsletter, export and backup, onboarding pages and drush commands. It lists every required module (17,100 lines, 146 test classes) | `localnodes_platform/` | Open Social, Group, core: dblog, tour; contrib: AI modules, Search API, Solr, key, color; ours: social_ai_indexing, localnodes_import, localnodes_group_setup, localnodes_consensus, four nested modules | built |
| `social_ai_indexing` | The group assistant: permission-aware search, cited answers (retrieval-augmented generation, RAG), AI overview, related content (12,100 lines) | `social_ai_indexing/` | Group, contrib: ai, ai_search, search_api. It uses Open Social but does not declare it | built |
| `localnodes_import` | Organisers bring documents into a group. Each file becomes a group topic members can search and the assistant can cite (10,200 lines) | `localnodes_import/` | Group, Open Social, contrib: search_api, ai_file_to_text; ours: social_ai_indexing | built |
| `group_agreements` | A group publishes named rules, keeps who accepted which version, and prompts members when the rules change | `group_agreements/` | Group, Open Social (flexible group); ours: localnodes_platform | built (Phase 61) |
| `localnodes_consensus` | Decision rounds: per-group decision rules, rosters, responses, outcomes, append-only records, notices (7,700 lines) | `localnodes_consensus/` | Group, Open Social; ours: localnodes_group_setup, localnodes_proposal_feed | built |
| `localnodes_group_setup` | A group template applied once (today `house_v1`): the set-up record, starter pages, and starting decision rules handed to consensus | `localnodes_group_setup/` | Group, Open Social (topic) | built |
| `localnodes_group_seeds` | Every new group starts with a welcome discussion | `localnodes_group_seeds/` | Group, Open Social | built (Phase 60) |
| `localnodes_events` | Who may open an event's attendee list, the calendar file, the organiser's notice | nested: `localnodes_platform/modules/` | Open Social (events) | built; Phase 63 changes it on `v5-63-attend` |
| `localnodes_events_calendar` | A month calendar of the events each visitor may see | nested | Group, Open Social, contrib: calendar_view | built |
| `localnodes_moderation` | Reports and removal: the site manager outside members-only groups, organisers inside theirs | nested | Group, Open Social (content report), contrib: flag | built |
| `localnodes_messages` | Optional private messages, readable only by the people in each conversation | nested | Open Social, contrib: private_message; ours: localnodes_platform | built, off by default |
| `localnodes_quick_poll` | Informal quick questions for a group's members | nested | Group, Open Social, contrib: poll | built |
| `localnodes_proposal_feed` | The agreement (an interface plus three events) for "every proposal is one card in its group's feed". The card itself is on the held branch `p43-proposals-feed` | nested | Group | contract built |
| `localnodes_openrouter` | Optional OpenRouter AI with the organiser's key, zero data retention forced on every request | nested | contrib: ai_provider_openrouter, key; ours: localnodes_platform | built, optional |
| `localnodes_web3` | The web3 switch: turns on the five money modules, adds the sign-in panel, runs the `localnodes-web3:check` checks and the Community Safe set-up | nested | ours: the five web3 modules and their submodules, localnodes_platform | built; on only with `WEB3_ENABLED=true` |
| `localnodes_demo_packs` | Loads one fictional community pack, chosen by `DEMO_PACK` | `localnodes_demo_packs/` | Open Social demo tools; ours: platform, calendar, quick poll | built |
| `localnodes_demo`, `boulder_demo`, `portland_demo`, `neighbors_demo` | Older per-instance demo content | own folders | Open Social demo tools; some ours | built |

### 1c. On branches, not on main

| Module | What it does | Branch | Hard dependencies | Status |
|---|---|---|---|---|
| `localnodes_duties` | Rotating duties, a second member confirms, an append-only completion record, the "Our milestones" block | `v5-68-duties` (tracer plan 1 of 12 done) | Group, Open Social; ours: localnodes_group_setup, localnodes_consensus | on a branch |
| `localnodes_payment_decision` | A decision that pays: payee, amount and currency fixed with the decision | `p44-payment-decision-link`, nested under `localnodes_web3/modules/` | ours: safe_smart_accounts, group_treasury, localnodes_consensus | on a branch; folds into Phase 66 (LAND-OR-KILL-1128 row 44) |
| `localnodes_email_link` | Optional emailed sign-in for sites without web3 | `demo-email-signin`, `demo-tour-*` | ours: localnodes_platform | on branches |

A sweep of all 356 branches of the site hub, and all 139 branches of the five module hubs, for new `.info.yml` and recipe files found nothing else. Other branches (`build-decisions-in-every-group`, `p43-proposals-feed`, `export-*`) change existing modules.

### 1d. Planned

| Module | What it will do | Source | Planned dependencies | Status |
|---|---|---|---|---|
| `group_decisions` | Named templates, a meaning under each option, reasons, a closing time, a written outcome. Built on consensus | v5 Phase 64 (discuss area A1, `64-DISCUSS-CHECKPOINT.json` on `v5-64-decide`) | ours: localnodes_consensus, presumably Group and Open Social | planned, discuss held then answered 12-16 (D33, D34) |
| `localnodes_pending_items` | The "Waiting on You" page and a source interface other modules plug into | v5 Phase 69 plans (`v5-69-notifications`) | required by the platform; nested | planned |
| `localnodes_notice_email` | Four new email kinds with a daily default | v5 Phase 69 plans | required by the platform; nested | planned |
| Phase 66 actions | Actions from an outcome, linked to a practice payment | v5 Phase 66 | not named; starts from `localnodes_payment_decision` | planned |
| `localnodes_spend`, `localnodes_funding`, `localnodes_directory`, `public_feed`, `hub_reader`, `remote_page` | Payment-to-decision link and allowance; funding rounds; the directory; sharing public pages between sites | architecture lane research (`workstreams/architecture/research/ARCHITECTURE.md` section 13) | various | **lane proposals, not rulings**; tighten and federation design is frozen until the pilot has run two real events and two real decisions (v5 ROADMAP) |

The architecture lane's proposed `localnodes_groups` was built as `localnodes_group_setup`.

### 1e. Recipes, install profile, and outside services

- **Recipes**: `localnodes_base` (the platform only), `localnodes_meetup` (event sign-up, places, reports, `localnodes_group_seeds`, `group_agreements`, daily email), `localnodes_practice_fund` (turns on `localnodes_web3`).
- **There is no LocalNodes install profile.** A site installs Open Social's own `social` profile. The entrypoint then enables `localnodes_platform` and applies the recipes (`docker/entrypoint.sh`, `apply_recipe`). Today the distribution layer is one glue module plus recipes.
- **Outside services**:
  - `gas-sponsor-relayer`: Node 24, own repo, GPL. Its image is on ghcr.io, pinned by digest in `docker-compose.yaml`, and each community runs its own.
  - `localnodes-onboarding`: the Nuxt sign-up app on Vercel.
  - MariaDB, Solr and Qdrant containers.
  - AI providers: Gemini, OpenRouter.
  - The WaaP sign-in script.
  - Chain services: Safe, Snapshot, Reality.eth, Hats.
  - `contracts/practice-token` (Foundry), the practice money token.
  - Provisioning: GitHub Actions workflows plus Coolify.

---

## 2. The layers, the rules, and where every module belongs

### The four layers

- **(a) General Drupal modules.** They need only Drupal core and general contrib, so any Drupal site could use them. Split in two:
  - **(a1) core only**: `siwe_login`, `safe_smart_accounts`, `gas_sponsor`, `safe_governance`.
  - **(a2) needs Group**: `group_treasury`, `safe_governance_group`.
  - These are published on drupal.org.
- **(b) Open Social add-ons.** Modules that change or extend Open Social, named `social_*` by Open Social's own convention. The existing add-on `social_geolocation` shows the pattern: `package: Social`, dependencies on `social_*` modules, and `goalgorilla/open_social` in its `composer.json`.
- **(c) The LocalNodes distribution.**
  - LocalNodes policy and glue: which modules are on, wording, defaults, templates for kinds of group, demo content, recipes.
  - Features that join several families, such as the "Waiting on You" page.
  - Named `localnodes_*`. Never published on its own.
- **(d) Outside services.** Code that runs outside Drupal: the relayer, the sign-up app, Solr, Qdrant, AI providers, chain services.

### The rules

1. **Dependencies point down only:** Drupal core, then general contrib and Group, then (a), then Open Social, then (b), then (c). A module never depends on a layer above it. That covers its `.info.yml`, its `composer.json`, and any service id, route name, class, function, config id or state key it names.
2. **When a lower module needs something from above, it offers a plug-in point** (hook, event, or a tagged interface), and the higher module fills it. We already do this well in three places:
   - accounts' `FundVotingInterface` and `PaymentDecisionCheckInterface`;
   - the proposal feed's tagged "source" service;
   - Phase 69's providers for the "Waiting on You" page.
3. **One general module plus one thin add-on per platform.** This is our house pattern: `group_treasury` with its Open Social add-on `social_group_treasury`, and `safe_governance` with its Group add-on `safe_governance_group`. Judge every new module against it.
4. **No LocalNodes words in layers (a) and (b).** No `localnodes` ids, state keys or labels. LocalNodes choices reach them as configuration set by layer (c).
5. **Access is checked with permissions, never with a role id or group type name written in code.** A general module declares its group permissions (a `*.group.permissions.yml` file, as `group_treasury` and `group_agreements` do). The distribution grants them to Open Social's group roles in its config.
6. **`localnodes_platform` is the top of the stack.** It is the list of what every site switches on. No required module depends on it. Optional layer (c) add-ons (web3, OpenRouter, messages, emailed sign-in) and demo content may.

### Rule 6 keeps how moved sites get new modules

On a redeploy, the entrypoint's `turn_on_required_modules()` switches on every module that a switched-on module requires. That is how a site moved to a new image picks up a newly required module (69-RESEARCH line 294). The rules keep that intact:

- The platform's `.info.yml` stays the list of what is on.
- When a module moves to its own repository, it comes in through `composer.json` and stays on that list.
- When a module splits into a general part and an Open Social add-on, the list names both.
- Recipes stay for fresh-install choices only, because they never reach a moved site.

Only the calls in the other direction, from feature modules back into the platform, go away.

### Where a new kind of group goes

A new kind of group (meetup, house, co-op, cohousing or ecovillage, membership organisation, self-managing organisation) is layer (c) work: a set-up template in `localnodes_group_setup` (like today's `house_v1`) plus, where the site as a whole differs, a recipe (like `localnodes_meetup`). The general modules stay kind-neutral. They hang every setting and record off the group, never off a kind name or a group type, so one `group_decisions` serves every kind. This rests on the architecture lane's working assumption of one group type with a per-group set-up record (BUILD-GUIDANCE-1124 rule 1, ARCH-05 closed as K3), not on your ruling. You have leaned toward separate types; if that is chosen later, the layers still hold, and only the set-up module and a few Open Social patches change.

### Where every module belongs

"Today" says where the module behaves as if it lives, judged by its dependencies. "Flag" points to the problem list below (numbered "Problem N", not to be confused with the register's F rows).

| Module | Belongs in | Today | Flag |
|---|---|---|---|
| siwe_login, siwe_login_waap | (a1) | (a1) | none. One harmless optional check for Open Social in its install file |
| safe_smart_accounts | (a1) | (a1) but names higher modules | Problem 1 |
| gas_sponsor | (a1), as the client of a (d) service | (a1) | none |
| safe_governance | (a1) | (a1), but always needs the fee module | Problem 2 |
| safe_governance_group | (a2) add-on | (a2) | none |
| group_treasury | (a2) | (a2) | Problem 10 (Drupal 10 only) |
| social_group_treasury | (b) add-on | (b) | Problem 10 (dependency spelling) |
| social_ai_indexing | (b) | (b), leaning on (c) | Problem 3 |
| localnodes_import | (b) | (c), by a code loop | Problem 7 |
| group_agreements | (a2) plus a (b) add-on | (c): requires the platform | Problem 4 |
| localnodes_consensus | (a2), folded into `group_decisions` | (c) | Problem 5 |
| group_decisions (planned) | (a2) plus a (b) add-on | not built | Problem 5 |
| localnodes_proposal_feed | (a2) contract, part of the decisions family; the feed card is (b) | nested in the platform folder | Problem 8 |
| localnodes_duties (branch) | (a2) plus a (b) add-on; its milestones block is (c) | (c): needs consensus and set-up for helpers | Problem 6 |
| localnodes_group_setup | (c): LocalNodes' kinds and templates | (c), but used as a shared helper | Problem 6 |
| localnodes_group_seeds | (c): what every new group starts with is our policy | (c) | none |
| localnodes_events, localnodes_events_calendar, localnodes_moderation, localnodes_messages, localnodes_quick_poll | (b), kept in our repo | nested in the platform folder; three call the platform | Problem 7, Problem 8 |
| localnodes_openrouter | (c), or better, an upstream setting in `ai_provider_openrouter` | (c) | Problem 10 |
| localnodes_web3, localnodes_payment_decision (branch), localnodes_email_link (branch) | (c) | (c) | none |
| localnodes_pending_items, localnodes_notice_email (planned) | (c) | planned in (c) | none; the provider interface is the right shape |
| localnodes_platform | (c), the top | (c), but also a shared toolbox | Problem 7 |
| recipes | (c) | (c) | none |
| demo modules and packs | (c) | (c) | Problem 9 |
| proposed: spend, funding, directory | (c) first | proposals | settle when the frozen design thaws |
| proposed: public_feed, hub_reader, remote_page | (a) candidates: any Drupal site could publish and read public pages | proposals | check prior art first (ruling R2-1128), for example drupal.org's ActivityPub work |

### The problems, one by one

**Problem 1. The accounts module names the fund and fee modules above it.** `safe_smart_accounts` declares only `siwe_login`. Yet at alpha13 it calls `group_treasury` by service and route name in 8 files (`SafeAccountController`, `SafeAccountManageForm`, `GroupFundSendAccess` and others). It also reads `gas_sponsor` in 5 files (`SponsorCoverage`, `PaymentView`, `SafeTransactionController`). Every call is guarded as optional, so the module still installs alone, but the knowledge points upward. This is already ruled (A7-1128):

- the module stays installable and useful without the fund module;
- one test proves it before the pilot;
- no new group logic goes in;
- after the pilot, the group-fund logic moves into `group_treasury` behind plug-in points.

The fee-status reads should follow the same path: one status read owned by `gas_sponsor`, behind an interface the accounts module defines. That is merge item 5 of `.planning/research/MONEY-MODULES-ARCHITECTURE-1128.md`. Size: medium, money code, full money review.

**Problem 2. Voting always requires the fee module.** `safe_governance` lists `gas_sponsor` as a hard dependency in its `.info.yml` and `composer.json` (alpha6 and both 1.0.x branches) and calls it from 7 source files and its services file. Ruling F41 (owner, 11-26) says the fee module becomes an optional integration. It is not built on any branch. (The three places where `safe_governance`'s base module names `group_treasury` at alpha6 are comments, so apart from the fee module its base is clean.)

- Fix: define a small "who pays the fee" interface in `safe_governance`. Then either let `gas_sponsor` implement it, or ship that link as a submodule such as `safe_governance_sponsor`.
- Size: medium, money code.
- This does not hold `safe_governance`'s next pre-release.

**Problem 3. The assistant module leans on the platform.** `social_ai_indexing` is our best candidate for its own drupal.org project (you agreed 11-11), but it does not stand alone yet:

- It hard-codes the search indexes `social_posts` and `social_comments` in 6 source files. Those indexes, their Qdrant server and the assistant's configuration are installed by `localnodes_platform` (`config/install/search_api.index.social_posts.yml` and others).
- It uses Open Social's `social_content` index and Open Social data, but its `.info.yml` declares no Open Social dependency.
- It carries LocalNodes names: guardrail ids `localnodes_ai_requests` and `localnodes_input_length`, the chat style `deepchat_styles/localnodes.yml`, and the state key `localnodes_platform.community_context`.
- It looks for `localnodes_import` services when they exist.

Fix: move the index, server and assistant configuration into the module's own `config/install` or `config/optional`. Then declare Open Social, rename the LocalNodes ids, and turn the import lookup into a plug-in point that `localnodes_import` fills. Size: medium.

**Problem 4. Group rules are LocalNodes-only.** `group_agreements` has a general name and already uses group permissions. But it requires `localnodes_platform` and Open Social's flexible group (`group_agreements.info.yml`). It uses the platform's `MembersOnlyScope` in two files, and it looks up the welcome discussion from `localnodes_group_seeds`.

Fix, using the house pattern:

- a general `group_agreements` with the rules and acceptance records, forms and access handlers;
- an Open Social add-on with the tab, blocks and the members-only "not found" answer;
- the welcome card after accepting delivered through an event that `localnodes_group_seeds` listens to.

Size: medium. After the pilot (the v5 fixed decision keeps it in our repo until then).

**Problem 5. The decision engine is named and wired as LocalNodes-only, and the new module will sit on top of it.** `localnodes_consensus` is a general idea (decision rounds with rosters and an append-only record), but it hard-requires `localnodes_group_setup` and `localnodes_proposal_feed`. Phase 64 decided to build a new `group_decisions` on it (discuss area A1). That creates a general-named module that depends on a LocalNodes-named one, the wrong way round for publishing later.

What to do now, cheaply (lead-level):

- build `group_decisions` flat under `html/modules/custom/group_decisions/` (not nested in the platform);
- give it no dependency on `localnodes_platform`;
- put its Open Social screens in a submodule folder from the first commit;
- check access with group permissions.

After the pilot: fold consensus into the `group_decisions` project as its first decision method, with the house template staying in LocalNodes' set-up module. Size: large (its own phase).

**Problem 6. Duties borrows helpers from decisions and set-up.** On `v5-68-duties`, `localnodes_duties` requires `localnodes_consensus` and `localnodes_group_setup`. It uses them for two small helpers:

- the list of a group's current members (`RosterManager::currentMembers()`, which is a loop over Group's own member list, not the decision roster);
- the member and organiser check (`GroupScope`, which reads the organiser as a role id from `localnodes_group_setup.settings`).

Its research also plans to reuse the consensus module's dollar parser (`Amount`) for the reward amount (68-RESEARCH).

Its planned "Our milestones" block reads events, decisions and duties together (68-CONTEXT D-17), which makes it glue.

The branch is at plan 1 of 12, so the fixes cost little now:

- put the milestones block in the platform or in a small layer (c) module;
- check organisers through group permissions instead of a role id;
- read current members from Group directly, and copy the dollar parser, instead of depending on the modules that own them.

That leaves duties depending only on Group and Open Social. The rename to `group_duties` waits for your answer to question 1. Size: small now, medium later.

**Problem 7. The platform is also a toolbox, and that creates loops.** `localnodes_platform` requires `localnodes_import`, `localnodes_moderation` and `localnodes_events`, and all three call back into the platform without declaring it. These three are the loops:

- `localnodes_import` uses `SiteGuide` in 3 files;
- `localnodes_moderation` uses `MembersOnlyScope` in 4 files;
- `localnodes_events` calls the platform's `_localnodes_platform_private_house_access()` and names `MembersOnlyScope`.

`group_agreements` also requires the platform, for `MembersOnlyScope`. That is not a loop, because the platform does not require it (the meetup recipe turns it on), but it ties a general module to LocalNodes (Problem 4).

`MembersOnlyScope` (195 lines, `src/Access/MembersOnlyScope.php`) is a pure Open Social rule: closed or secret groups, flexible groups with "members" visibility, items marked for the group only.

Fix: move it, together with the private-group access rule, into one small layer (b) module that the platform and these features all require, and pass `SiteGuide` to the importer through configuration. Size: small to medium. Worth doing before the next feature leans on it.

**Problem 8. Independent modules live inside the platform's folder.** Eight modules sit under `localnodes_platform/modules/`, and Phase 69 plans two more there. That is fine for the distribution's own glue (web3, OpenRouter, Waiting on You). But `localnodes_proposal_feed` is a contract that consensus requires, and events, calendar, moderation and quick poll are Open Social add-ons. Nesting hides that they stand apart, and it makes publishing one of them a move. Fix: when a module graduates, flatten it to `html/modules/custom/<name>/`. Create new general modules flat from the start. Size: small each.

**Problem 9. Five demo-content modules do one job.** `localnodes_demo_packs` loads any fictional pack chosen by `DEMO_PACK`. The four older modules (`localnodes_demo`, `boulder_demo`, `portland_demo`, `neighbors_demo`) are per-site loaders. `portland_demo` has no tests, and all five demo modules still declare Drupal 9. Fix: fold each still-used site into a pack, and drop the rest. Boulder stays a linked demo (ruling DC7). Size: small. One feature, one flow (R6-1128).

**Problem 10. Small hygiene.**

- `group_treasury` and `social_group_treasury` still say Drupal 10 only (`core_version_requirement: ^10`, `drupal/core: ^10`), while the other four already allow 11. The Open Social upgrade lane ends on Drupal 11.4 (factory council, 12-11).
- `social_group_treasury` writes its dependency as `social_group:social_group`, while our other modules write `social:social_group` (Open Social's modules sit in its `social` project). Open Social's own add-ons often write the bare name. Pick one spelling for all our modules.
- Our `composer.json` lets `gas_sponsor` float to a development branch (`^1.0@dev`), and accounts accepts any `siwe_login` (`*`). For money modules, pin the version in the distribution so a lock bump is always on purpose.
- `localnodes_openrouter`'s forced zero data retention is a good upstream setting for `ai_provider_openrouter`. It could become an upstream issue instead of our own module.

---

## 3. How they tie together

### Today

Solid arrows are hard dependencies (`.info.yml`). Dashed arrows are code that names another module without declaring it. Every dashed arrow labelled "up" points the wrong way.

```mermaid
flowchart TB
  subgraph OTHERS["Other people's code"]
    core["Drupal core"]
    group["Group"]
    os["Open Social 13.1"]
    aic["AI, Search API, Solr, Qdrant modules"]
  end
  subgraph A1["(a1) general, core only (drupal.org)"]
    siwe["siwe_login"]
    waap["siwe_login_waap"]
    ssa["safe_smart_accounts"]
    gas["gas_sponsor"]
    sg["safe_governance"]
  end
  subgraph A2["(a2) general, needs Group (drupal.org)"]
    gt["group_treasury"]
    sgg["safe_governance_group"]
  end
  subgraph B["(b) Open Social add-ons"]
    sgt["social_group_treasury"]
    sai["social_ai_indexing"]
    imp["localnodes_import"]
    ev["localnodes_events"]
    cal["localnodes_events_calendar"]
    mod["localnodes_moderation"]
    msg["localnodes_messages"]
    qp["localnodes_quick_poll"]
  end
  subgraph C["(c) LocalNodes distribution (our repo)"]
    plat["localnodes_platform"]
    web3["localnodes_web3"]
    orr["localnodes_openrouter"]
    setup["localnodes_group_setup"]
    seeds["localnodes_group_seeds"]
    cons["localnodes_consensus"]
    feed["localnodes_proposal_feed"]
    agr["group_agreements"]
    duties["localnodes_duties (branch)"]
    paydec["localnodes_payment_decision (branch)"]
    rec["recipes: base, meetup, practice_fund"]
    demo["demo modules and packs"]
  end
  subgraph D["(d) outside services"]
    relayer["gas-sponsor-relayer"]
    chain["Safe, Snapshot, Reality.eth, Hats"]
    llm["Gemini, OpenRouter"]
    signup["localnodes-onboarding sign-up app"]
  end

  waap --> siwe
  ssa --> siwe
  gas --> ssa
  sg --> ssa
  sg --> gas
  gt --> ssa
  gt --> group
  sgg --> sg
  sgg --> gt
  sgt --> gt
  sgt --> os
  sai --> group
  sai --> aic
  imp --> sai
  imp --> os
  ev --> os
  cal --> os
  mod --> os
  qp --> os
  msg --> os
  msg --> plat
  setup --> os
  seeds --> os
  feed --> group
  cons --> setup
  cons --> feed
  agr --> os
  agr --> plat
  duties --> cons
  duties --> setup
  paydec --> cons
  paydec --> gt
  plat --> sai
  plat --> imp
  plat --> cons
  plat --> setup
  plat --> ev
  plat --> cal
  plat --> mod
  plat --> qp
  web3 --> plat
  web3 --> sg
  web3 --> sgg
  web3 --> sgt
  web3 --> waap
  orr --> plat
  rec --> plat
  rec --> agr
  rec --> seeds
  rec --> web3
  demo --> plat

  ssa -.->|"up: names it"| gt
  ssa -.->|"up: names it"| gas
  sai -.->|"up: its indexes"| plat
  imp -.->|"up: SiteGuide"| plat
  mod -.->|"up: MembersOnlyScope"| plat
  ev -.->|"up: private-group rule"| plat
  agr -.->|"welcome lookup"| seeds
  setup -.->|"optional"| cons
  gas -.->|"HTTP"| relayer
  sg -.->|"reads"| chain
  sai -.->|"API"| llm
  signup -.->|"provisions"| plat
```

### After the moves (the target)

Only downward arrows remain. The three general group modules each carry an Open Social add-on, and the platform is only the top.

```mermaid
flowchart TB
  subgraph OTHERS["Other people's code"]
    group["Group"]
    os["Open Social"]
  end
  subgraph A1["(a1) general, core only"]
    siwe["siwe_login"]
    ssa["safe_smart_accounts"]
    gas["gas_sponsor"]
    sg["safe_governance (fee module optional)"]
  end
  subgraph A2["(a2) general, needs Group"]
    gt["group_treasury (owns group-fund logic)"]
    sgg["safe_governance_group"]
    ga["group_agreements"]
    gd["group_decisions (consensus inside)"]
    gdu["group_duties"]
  end
  subgraph B["(b) Open Social add-ons"]
    sgt["social_group_treasury"]
    sga["Open Social add-ons of agreements, decisions, duties"]
    sai["social_ai_indexing (own indexes)"]
    scope["members-only scope rule"]
    feat["events, calendar, moderation, quick poll, messages, import"]
  end
  subgraph C["(c) LocalNodes distribution"]
    plat["localnodes_platform (the list of what is on)"]
    glue["set-up templates, seeds, Waiting on You, notice email, milestones, payment decision, web3 switch"]
    rec["recipes and demo packs"]
  end
  ssa --> siwe
  gas --> ssa
  sg --> ssa
  sg -.->|"optional"| gas
  gt --> ssa
  gt --> group
  sgg --> sg
  sgg --> gt
  ga --> group
  gd --> group
  gdu --> group
  sgt --> gt
  sgt --> os
  sga --> os
  sga --> ga
  sga --> gd
  sga --> gdu
  scope --> os
  feat --> scope
  feat --> sai
  plat --> glue
  plat --> feat
  plat --> sga
  glue --> gd
  glue --> gt
  rec --> plat
```

### Which modules stand on their own

- **Today, on any Drupal 10 or 11 site:** `siwe_login`; `safe_smart_accounts` (with `siwe_login`; A7 will prove it with a test); `gas_sponsor` (with accounts and a running relayer, which we publish under GPL); `safe_governance` (with accounts and `gas_sponsor`, until F41).
- **Today, on any Group site:** `group_treasury`, `safe_governance_group`.
- **Today, on any Open Social site:** `social_group_treasury`.
- **After Problem 3:** `social_ai_indexing` on any Open Social site with the AI modules, Solr and Qdrant.
- **Everything else needs LocalNodes today.** After the moves, `group_agreements`, `group_decisions` and duties would run on any Group site, and their add-ons on any Open Social site.

---

## 4. How to build modules in each layer

### Names

- **(a1)**: a plain name for what it does (`siwe_login`, `gas_sponsor`).
- **(a2)**: `group_` prefix, the Group ecosystem's habit (`group_treasury`). A Group add-on of an (a1) module is `<module>_group` (`safe_governance_group`).
- **(b)**: `social_` prefix and `package: Social`, as Open Social's own add-ons do. An Open Social add-on of a general module is `social_<module>`, shipped inside that module's project (`social_group_treasury`).
- **(c)**: `localnodes_` prefix, `package: LocalNodes`; recipes `localnodes_<kind>`; demo content as packs under `localnodes_demo_packs`.
- **Choose the final name before the first build.** A module's machine name is stored in every site's database. Renaming costs nothing while every site is throwaway (repo `CLAUDE.md`), but after the pilot holds real data it needs a migration. On drupal.org a project's short name is permanent; you vet new short names (H4).

### Where the code lives

- **Published (a) and (b) modules:** their own repository on the desktop hub (`~/hub/<name>.git`), pushed to drupal.org. The distribution installs them through `composer.json` at a pinned version, never by copying files.
- **General modules not yet published** (`group_agreements`, `group_decisions`, duties): in our repo, flat under `html/modules/custom/<name>/`. Keep the Open Social parts in a `modules/social_<name>/` folder from the first commit, so publishing later is a copy into a new repository and not a rewrite.
- **(c) modules and recipes:** our repo, `html/modules/custom/localnodes_*` and `recipes/`. Optional distribution add-ons may nest under the platform. General modules may not.
- **(d) services:** their own repositories (`gas-sponsor-relayer`, `localnodes-onboarding`). Images are pinned by digest in `docker-compose.yaml`.

### Versions and releases

- **(a) and (b) on drupal.org:** versions run `1.0.0-alphaN`, then beta, then `1.0.0`. Alpha means "may still change without an upgrade path".
  - Release when the distribution needs the change.
  - Pre-releases are delegated after a Codex merge verdict and the full test suite (H25, H40). Stable releases and new project names are yours (H4).
  - Tag the same commit on the hub and on drupal.org, then bump our lock in a separate commit.
  - drupal.org's security team covers only stable releases (of projects that opt in), so the money modules carry no security coverage until they go stable.
- **(c):** no version numbers. The distribution ships as the Docker image tagged by commit, from hub main through the code-only GitHub sync (H2).

### Tests each layer must have

- **(a) and (b):**
  - drupal.org's standard GitLab pipeline (already in all five repos' `.gitlab-ci.yml`): PHPUnit unit, kernel and functional tests, coding standards, static analysis, spelling.
  - The full suite runs before any tag.
  - **One "stands alone" test per module:** install it with only its declared dependencies and use its main page. This generalises A7's test for accounts, and it is what proves a module is in the layer it claims.
  - Turn on the pipeline's next-Drupal-major option so Drupal 11 breakage shows early.
  - For (b), run tests on the Open Social version we run.
- **(c):**
  - our PHPUnit runner;
  - the fresh-install walk and the existing-site leg (a site moved to the new image reads its module list back and opens the new pages signed in, the Phase 61, 68 and 69 pattern);
  - the guard tests we already keep (`PressureOffTest`, `NoPaymentBridgeTest`, permission classification).
- **Money code in any layer** keeps its extra reviews (factory council card 1, 12-11).
- **Proposed, lead-level:** one repo check that reads every `.info.yml` and fails if a module depends on a higher layer, or if an (a) or (b) module contains the word "localnodes".

### Configuration

- **All layers:** defaults go in the module's `config/install`. Settings that only make sense when another module is present go in `config/optional`, which Drupal installs only when that module is on (`social_ai_indexing` already does this for its guardrails).
- **(a) and (b), once published:** a new table or column ships one small update function (H39, a lead's decision resting on your rule H8). Anything bigger says "install fresh" in the README (H8). No LocalNodes defaults: LocalNodes' choices (daily digests, the `house_v1` template, wording) come from (c).
- **(c):** the repo `CLAUDE.md` rules stand:
  - no `hook_update_N()` for config;
  - no `drush config:set` in the entrypoint;
  - no config import;
  - install-time config that YAML cannot express goes in `hook_install()`.
  - Recipes carry fresh-install choices only. Anything a moved site must also get goes into the `config/install` of a module the platform requires (Phase 69's D-36 pattern).

### Upstream patches

- **Other people's code** (core, Open Social, Group, AI modules): a patch in `patches/` wired in `composer.json`, with a draft issue in `patches/issues/<name>.md`. Post upstream after an outside read, with AI use disclosed and your reading of each post (H24, drupal.org policy). For Open Social behaviour, prefer a small (b) add-on using Drupal's alter hooks. Patch only when no hook exists.
- **Our own published modules:** never patched from the distribution. Fix in the module's repository and release a new alpha. This already holds: `patches/` has none for our modules.
- **Before building anything general,** search for what open source already solved (R2-1128). The federation and directory ideas are the first place this applies.

### When a custom module graduates to drupal.org

A module goes to its own drupal.org project when all of these hold:

1. **Another kind of site would want it.** Nothing in it says LocalNodes, and its dependencies point only down.
2. **It passes the "stands alone" test** on a plain Drupal, Group or Open Social site, as its layer says.
3. **Its stored records have survived real use in the pilot.** After publishing, every change to a table needs an update function on every site that has the module.
4. **It has a README, a `composer.json`, the GitLab pipeline file, and clean coding-standards and static-analysis runs.**
5. **You have approved the short name** (H4).
6. **It is after the pilot.** The v5 fixed decisions: no new modules published before the pilot; `group_agreements` and `group_decisions` stay in our repo until then.

The move itself:

- copy the module's history into a new hub repository (`git subtree split`);
- push it to drupal.org;
- switch our `composer.json` from the custom folder to the package;
- keep the machine name, so sites see no change.

---

## 5. Questions only you can decide

**Q1. The permanent names of the modules that will go public.** These names end up on drupal.org and in every site's database.

My recommendation:

- keep `group_agreements` and `group_decisions`;
- rename `localnodes_duties` to `group_duties` before it lands on main (free now, costly once the pilot holds data);
- keep `social_ai_indexing`;
- their Open Social add-ons become `social_group_agreements`, `social_group_decisions` and `social_group_duties`.

None of `group_agreements`, `group_decisions`, `group_duties` or `social_ai_indexing` answered as an existing project on git.drupalcode.org on 12-16. Until you answer, the lanes keep the current names and nothing waits.

**Q2. The order in which modules move to drupal.org after the pilot.** My recommendation:

1. The two money fixes you already ruled, inside the existing projects: Problem 2 (voting without the fee module) and A7 (group-fund logic out of accounts).
2. `social_ai_indexing`. You agreed on 11-11 it is the best candidate, it is the most finished, and it helps any Open Social site.
3. `group_agreements`.
4. `group_decisions`, with consensus folded in.
5. `group_duties`.

The Open Social add-ons we keep for our own policies (events, moderation, quick poll, messages, import) stay in our repo. Where they fix Open Social itself, they go upstream as issues.

**Q3. Whether LocalNodes becomes its own install profile and drupal.org distribution.** My recommendation is no, for now. Keep Open Social's profile plus `localnodes_platform` plus recipes:

- Drupal core has no supported way for one install profile to build on another, so our own profile would mean copying and then tracking Open Social's.
- Recipes are where Drupal itself is heading.

Revisit only if we want a one-click "LocalNodes" download on drupal.org.

**Q4. When our modules go stable (1.0.0).** Stable releases are yours (H4). They bring drupal.org security coverage and a promise of upgrade paths. My recommendation:

- `siwe_login` first, once it has run through the pilot without a schema change. It needs only core and is the most mature.
- The four money modules stay alpha until three things are done: Problem 2 and A7; the money pass's five changes (`MONEY-MODULES-ARCHITECTURE-1128.md`); and the review gates for real money (the owed Gemini reads and rare-race todos, H40 and H41).

---

## 6. What was read

- **Hub main `416ce7f72`:**
  - every non-test `.info.yml` under `html/modules/custom/`;
  - `composer.json` and `composer.lock`;
  - `recipes/*/recipe.yml`;
  - `docker/entrypoint.sh` (recipes, demo, required modules);
  - `docker-compose.yaml`;
  - the platform README;
  - `localnodes_proposal_feed/README.md`;
  - `localnodes_group_setup.services.yml`;
  - `MembersOnlyScope.php`;
  - cross-module references by `grep` with file names, tests excluded.
- **Module hubs:** `.info.yml`, `composer.json`, README opening and cross-references at siwe_login 1.0.0-beta12, safe_smart_accounts 1.0.0-alpha13, group_treasury 1.0.0-alpha11, safe_governance 1.0.0-alpha6 (and the `1.0.x` and `published-1.0.x` heads), gas_sponsor 1.0.0-alpha1. drupal.org tags were read with `git ls-remote`.
- **Relayer hub:** the README and `package.json`.
- **Branches:**
  - `v5-68-duties`: `localnodes_duties`, 68-CONTEXT, 68-RESEARCH;
  - `v5-69-notifications`: 69-CONTEXT, 69-RESEARCH, plans;
  - `v5-64-decide`: 64-DISCUSS-CHECKPOINT;
  - `v5-63-attend`, `v5-62-integration`: file lists;
  - `p44-payment-decision-link`, `demo-tour-email-release-8df819b`: new `.info.yml` files;
  - all 356 remote branches swept for new modules and recipes.
- **Plans and rulings:**
  - `.planning/workstreams/v5/ROADMAP.md` and `REQUIREMENTS.md`;
  - `.planning/workstreams/architecture/BUILD-GUIDANCE-1124.md`, `ROADMAP.md`, `research/ARCHITECTURE.md` sections 13-15;
  - `.planning/RULINGS-REGISTER.md` (rows A7-1128, F41, F57, D32-D34, H2-H4, H8, H9, H24, H25, H39-H41, R2-1128, R6-1128, DC7);
  - `.planning/LAND-OR-KILL-1128.md`;
  - `.planning/research/MONEY-MODULES-ARCHITECTURE-1128.md`;
  - `.planning/PROJECT.md`.
- **Laptop memory notes** (orchestrator memory, not hub files): `upstream-contribution.md` (your 11-11 agreement that `social_ai_indexing` is the best candidate for its own project), `factory-council-rulings-1211.md` (the Open Social upgrade lane, and the 12-16 request for this map), `drupal-org-release-delegation.md`, `module-update-steps-light.md`, `github-sync-code-only.md`, `architecture-for-all-group-kinds.md`.
- **Not done:** the two Mermaid diagrams were checked by eye, not rendered.
- **Precedent:** `social_geolocation` 3.1.x `.info.yml` and `composer.json` on git.drupalcode.org, for how an Open Social add-on declares itself.
