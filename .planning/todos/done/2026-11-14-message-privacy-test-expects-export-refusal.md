# MessagePrivacyTest fails since site export refuses while direct messages are on

Found 2026-11-14 by the demo-sites lane while running web-mode tests.

`MessagePrivacyTest` (module `localnodes_messages`, web mode) has 2 errors: "Site export is not available while direct messages are switched on" (`SiteExporter.php:601`). The refusal came in with commit `8cb50f0b`; the test is older and switches messages on before exporting.

Fix: the test should expect the refusal while messages are on (and, if it still needs an export, take it with messages off). The module is left out of the public repo and off by default, so no public test run sees this.

Owner: whoever next works on direct messages (25.3).

**Closed 2026-11-24:** the refusal is removed on branch `export-refusal-off` (quick task 261124-ah6, the laptop lead's step A). MessagePrivacyTest needed no refusal expectation: its export tests already check that the copy leaves messages out, and now reach the exporter.
