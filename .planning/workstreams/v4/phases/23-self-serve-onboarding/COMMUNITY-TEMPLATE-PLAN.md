# Community template plan (plan only, nothing built)

**Not ruled.** The founder asked on 11-12 whether there are community templates as well as group templates, or whether the community template might instead predetermine the (default) group types and structure. The orchestrator's recommendation, which this plan follows, is that a community template is a thin recipe on top of group templates. The founder has not ruled on it. The same recommendation is recorded in `25.3-TOM-ANSWERS-1112.md` ("Community shape") and in the todo `2026-11-12-umbrella-community-and-market.md`.

## What a new site gets today

Read from the code on hub main `5077f714` and onboarding `b123ec9`.

- **Sign-up.** The sign-up app collects:
  - the community name and address;
  - the organizer's email;
  - a short description, from which AI suggests topic types;
  - an AI provider choice.
- **The private manifest.** The provisioning run fetches it (`server/utils/provision-manifest.ts`), and it carries:
  - `site_name`, `organizer_email`, `topic_types_b64`;
  - `ai_provider` and `ai_key_source`;
  - `community_seed`: the tagline, the About page, the first group's description, the assistant's background, and a draft welcome post.
- **The dispatch inputs** carry no site details: `demo_module: none` and `gemini_key_tier: paid`.
- **Install** (`docker/entrypoint.sh`): `site:install social`, then `localnodes_platform` (plus `localnodes_openrouter` and `localnodes_web3` when switched on).
  - `drush localnodes:topic-types` writes the topic types into Open Social's `topic_types` vocabulary.
  - `localnodes:organizer-setup` creates the organizer's account, blocked until activation.
  - `localnodes:seed-community` writes the seed texts.
- **Groups.** Exactly one is created: `ensureFirstGroup()` (`OrganizerCommands.php:262`) makes one `flexible_group` named after the site, visible to the community, with the organizer as `flexible_group-group_manager`.
- **Group types and roles.** The custom modules define no group types and no roles. They use Open Social's own `flexible_group`, and `localnodes_platform_install()` adds a single permission to `sitemanager`.
- **Group templates.** None exist in code yet. Phase 25.3 is building them. The pilot template is a housing co-op house, with neighbourhood, pop-up village and land-trust templates later. Its rulings that bind this plan:
  - Sign-up only *suggests* a template, through one field, `group_template`.
  - The organizer confirms the template inside the site (D-02).
  - A group gets one template, applied once (D-03).
  - The entrypoint has no template step, and Drupal recipes are not used (D-04).

## What a community template is

A community template is a named list of the groups a new site starts with, plus a few site defaults. It applies nothing itself: each group only carries a *suggested* group template, and the organizer confirms that suggestion in the site under 25.3's own flow.

- **Where it lives.** One versioned config file per template, in `localnodes_platform/config/install/` with a config schema. Fields:
  - `id`, `version`, `label`, and a one-line description for the sign-up page;
  - `groups`: for each group, a name (it may use the site name), its visibility, and its `group_template` suggestion (or none);
  - `repeatable`: a group kind the organizer can add more of later ("Add a house", "Add a vendor"), with the template that kind suggests;
  - `site_defaults`: a few items only. Fallback topic types for when sign-up suggests none, the default join method for new groups, and which front-page wording to use.
- **The name.** Call them "community templates" in code and words, not "recipes". Drupal's own recipes are a different thing, and 25.3 rules them out.
- **How it is applied at install.** `ensureFirstGroup()` becomes "ensure the starting groups":
  - It reads `COMMUNITY_TEMPLATE` from the manifest.
  - It creates each listed group with the organizer as manager.
  - It stores the suggested group template on each group, for 25.3's confirm step.
  - Without a template, or with an unknown one, it does what it does today: one group named after the site.
  - The step can run again safely, like the current one: a group already created is found and not duplicated.
- **Sign-up.** Add one optional question after the description: "What kind of community is this?"
  - The answers are the first three templates, plus "Something else" (today's single group).
  - The answer goes into the manifest as `community_template` (id and version), never as a dispatch input.
  - The provisioning workflow checks it against a fixed list, the same way it checks topic types.
  - This keeps the founder's 11-08 idea (todo `2026-11-08-community-recipes-setup-wizards.md`) that setup belongs inside the site rather than in sign-up. So the same choice is also offered once on the organizer's first-visit checklist, for anyone who skipped it.

## The first three templates

| Template | Starting groups | Kind to add more of | Group template suggested |
|---|---|---|---|
| **Housing co-op with several houses** | "{Site} commons" (the whole co-op: shared rules, shared library); "Membership" (joining and leaving) | House ("Add a house") | The house template on each house; none on commons or Membership until a co-op-council template exists |
| **Single house** | "{Site}" (the house itself); "Upkeep"; "Money and bills" | Working group | The house template on the house group; none on the working groups |
| **Market or neighbourhood association** | "{Site} office" (or "Association"); "Committee" | Vendor (market) or Block (neighbourhood) | None yet: 25.3 builds only the house template. The neighbourhood template is later catalogue work, and a market template is not in the catalogue yet. Groups are created plain and can take a template when one exists |

On the third row: the market and the neighbourhood association share one shape, an office plus many small member groups. They may need to split into two templates once their group templates exist. Starting as one keeps the sign-up question short.

## Size and order

About 2 to 3 days, in two parts.

1. **Can be built before 25.3 lands:**
   - the schema and the three files;
   - the starting-groups step;
   - the manifest field and its workflow check;
   - the sign-up question.

   Suggestions are only stored, so nothing depends on the template machine.
2. **After 25.3:**
   - "Add a house" and the other add-more links, which create a group with its suggestion set;
   - the first-visit checklist choice.

No `hook_update_N`, no config import and no entrypoint config hacks: the templates ship in `config/install`, and the step runs at fresh install only.

## For the founder (through the orchestrator)

- Is "a thin recipe on top of group templates" the shape he wants? Everything above assumes yes.
- Should sign-up ask the question at all, or should it only be offered inside the site? The plan does both, with sign-up optional.
- The pricing and export consequences recorded in `25.3-TOM-ANSWERS-1112.md` (a co-op of many houses is one site at one price; a leaving house cannot take "its site") apply here unchanged.
