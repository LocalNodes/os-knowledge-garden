# Requirements pass: what a cohesive communication, coordination and collaboration app for a local community needs, and how to cut it into Drupal modules and recipes

You are an outside adviser. Read only; change nothing. Use web search for facts about Drupal core, contrib and Open Social; say "not checked" where you did not check. Plain words. At most 1,400 words, in the output format at the end.

## Inputs in this folder
- REPORT.md: a study of the leaders of each slice (Loomio, Decidim, Open Collective, Hylo, Karrot, Snapshot/Safe/Aragon/Hats, Luma, Bonfires) with a pattern map and things to borrow.
- ROADMAP-GOALS.txt: the names and goals of the current roadmap's phases.

## The product
LocalNodes: an open-source Drupal distribution on Open Social (currently 13.x) for local communities. Built so far: a document library with an AI assistant that cites sources; self-serve sign-up for a new community site; group kinds and house decisions by consensus; events; and five web3 modules of our own (siwe_login, safe_smart_accounts and group_treasury on drupal.org; safe_governance and gas_sponsor not yet published) for sign-in with an embedded wallet, Safe group funds, Snapshot/Zodiac votes, Hats roles and gas sponsoring. Pre-launch, no real users. First pilot: a local crypto meetup. End goal: a federated network of community sites sharing knowledge, decisions and money, on Elinor Ostrom's principles.

## What the owner is asking
After the reverse-engineering study, take one pass at what a holistic, cohesive comms + coordination + collaboration app requires, then specify the result as Drupal contrib modules and/or an install profile or recipes, planned as phases and milestones, possibly re-cutting the current roadmap. He feels this is the moment to change course if there ever is one. He wants a prototype soon, consistency with Open Social, and to lean on and contribute back to open source.

## Questions
1. The capability map: list the capabilities such an app needs, grouped (identity and membership; conversation; knowledge; events; decisions; money; roles and trust; moderation, sanctions and conflict; notifications; onboarding; federation; agent/API access). For each, one line on what "good enough for a prototype" means, taken from the leaders in REPORT.md.
2. For each capability: what stock Open Social already gives, what an existing Drupal contrib module gives (name it: for example Group, ECA, Flag, Message/Message Notify, Voting API, Poll, Advanced Poll, Private Message, Search API, AI, Commerce, ActivityPub, Recipes), what LocalNodes already built, and what is truly missing. Mark each "use stock", "configure", "small custom module", or "new module".
3. The cut: propose the set of modules and recipes (names, one-line purpose, what depends on what), saying which are generic enough to publish as Drupal contrib for anyone and which are LocalNodes glue. Say whether a Drupal recipe set should replace or sit beside the install profile, given Open Social is itself a distribution.
4. Should the roadmap be re-cut around this map? Propose milestones (prototype, pilot, tighten, federation), with what goes in each, and what of the current roadmap to keep, merge or drop.
5. The biggest risk of this change of course, and how to keep it from becoming another planning spiral (a time box, a stopping rule).
6. One thing in the owner's request you would push back on.

## Output format
`## Verdict` (5 lines), `## Capability map` (a table: capability | prototype bar | stock / contrib / built / missing | call), `## The cut` (list), `## Milestones` (list), `## Risk and stopping rule`, `## Pushback`.
