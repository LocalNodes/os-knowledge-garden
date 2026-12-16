priority: P2 | cluster: upgrade
created: 2026-11-30
title: A site moved to the new image does not get the group rules module (LAUNCH GATE)
source: the phase gate's Codex reads of ref 17b1de8d4278db27413e21c0886bb36bb4a5729c (.chief-reviews/61-codex-first-pass.md and 61-codex-second-pass.md); both passes rate it MEDIUM; from reading the code, confirmed on a run by the closing walk's moved-site leg (the module is off after the move and the walk turns it on by hand).

What happens: the meetup recipe switches `group_agreements` on, and a recipe is applied on a fresh install only. A redeploy of an existing site runs database updates and a cache rebuild and enables the dependencies of modules that are already on. No enabled module requires `group_agreements`, so on a moved site the rules pages, the publish form, the list and the prompt stay absent until someone turns the module on.

Before launch this is accepted as built: no real site exists and a fresh deploy carries the module (CLAUDE.md, no update function for it). A site in use before the module existed would not show the rules until its host turns the module on.

To decide before the first real site that was installed before this module: either an already-enabled custom module lists `group_agreements` as a dependency (the reviewers' suggestion, with no dependency cycle), or the redeploy step names the module the way it names other newly required modules, with the read-back the redeploy already does; then the moved-site leg opens the rules pages before any manual turning-on.

Reviewer's rating: MEDIUM (first pass and second pass), kept.
