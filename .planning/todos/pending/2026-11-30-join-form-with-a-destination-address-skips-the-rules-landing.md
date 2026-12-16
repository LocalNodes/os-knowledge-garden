priority: P3 | cluster: join
created: 2026-11-30
title: A join form opened with a destination in its address sends the new member there, not to the rules
source: the phase gate's Codex reads of ref 17b1de8d4278db27413e21c0886bb36bb4a5729c (.chief-reviews/61-codex-first-pass.md and 61-codex-second-pass.md); both passes rate it LOW; from reading, not run.

What happens: `html/modules/custom/group_agreements/src/Form/JoinRedirect.php` line 66 sets the redirect with `$form_state->setRedirect(...)`. Drupal's redirect subscriber lets a `destination` query parameter on the join form's address override a form redirect unless the redirect ignores it. A person who follows a join link that carries `destination` and presses Join lands on that address, not on the rules. The prompt on the group's pages still asks them to accept, so nothing is lost; the first landing is missed.

Both passes expect such links to be rare on a pilot site.

To close: ignore the destination when the rules landing is chosen (the response's `setIgnoreDestination(TRUE)` through a redirect response or an equivalent on the form state), and add a case to the join landing test that opens the join form with a `destination` parameter.

Reviewer's rating: LOW (first pass and second pass), kept.
