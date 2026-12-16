# Turning on the core system-log module leaves the site's command line broken (not yet rated by a reviewer)

Rating: none yet. Shown by a run (the walk of the allow-list cut, cut-walks/1126e/syslog/result.txt), the same on the published cut before it and on the allow-list cut; each site built from its commit's own tree, with the web3 modules, the queue module and the events module on. Unlikely in use: nobody turns that module on unasked. A reviewer's rating is owed when a test slot is free (laptop lead, 2026-11-26).
What happens: `drush en -y syslog` reports success. The next cache rebuild exits 1 and every later command fails with:
`Circular reference detected for service "localnodes_web3.export_proof_logger_factory", path: "advancedqueue.processor -> localnodes_web3.export_proof_logger_factory -> localnodes_platform.export_notice_logger_factory -> logger.syslog -> Drupal\social_event\Hooks\EventOnline -> Drupal\social_event\Service\EventOnline".`
The sign-in page still answered 200 right after.
Where to look: our two logger factory services (`localnodes_web3.export_proof_logger_factory`, `localnodes_platform.export_notice_logger_factory`) sit in the loop; they should not pull in every logger when they are built.
Not yet shown: whether any other module that adds a logger does the same, and whether the site's pages keep working after the next cache clear by a person.
