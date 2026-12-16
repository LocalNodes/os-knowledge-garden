# Demo sites drop every status message

Found 2026-11-12 while checking the first-landing line in a browser.

Open Social's `social_demo` replaces the `messenger` service with
`Drupal\social_demo\Messenger`, whose `addMessage()` returns early for every
status message while the module is enabled (meant to keep drush quiet during
demo content generation). Our demo modules (localnodes_demo, boulder_demo,
portland_demo) depend on social_demo, so on every demo instance no status
message ever shows: the first-landing line "You're in …", "saved" notices,
join confirmations. Warnings and errors still show.

Blank sign-up sites (DEMO_MODULE=none) don't enable social_demo and are not
affected; the kernel tests cover the line there.

Options: a patch to social_demo that skips status messages only on the CLI
(PHP_SAPI === 'cli'), with a draft issue in patches/issues/; or uninstall
social_demo after demo content is generated, if the demo modules can drop the
dependency. Pilot-grade: matters for how demos look to visitors.
