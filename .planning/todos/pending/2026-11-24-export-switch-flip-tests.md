# Export switch: test the flip itself, and run the switch's tests somewhere automatic

From the review of the export off switch (quick task `261124-6st`, `.planning/workstreams/v4/quick/261124-6st-export-off-switch-final-review-threat-ch/261124-6st-REVIEW.md`, M-01, M-02, L-03). No access path. Below HIGH, so a todo (register H3).

- **M-01:** `ExportRouteSubscriber::onConfigSave()` has no test. `ExportOffByDefaultTest` calls `rebuildAll()` by hand after it turns the switch on, so it passes whether the subscriber asks for a rebuild or not. Turning the switch from on to off is not tested at all, and that is the direction that matters for privacy. Add a Unit test of `onConfigSave()` with a `ConfigCrudEvent`. Also add an on-then-off flip in the Functional test without a manual rebuild, checked after `drush cset` in a separate process. The documented step ("then rebuild caches") and the switch checks inside `request()`, `download()` and `work()` cover the gap meanwhile.
- **M-02:** no CI job runs these tests (`scripts/ci/phase22-evals.sh` runs `--group phase22` only). That is the same as `MessagesOffByDefaultTest`. Decide whether the privacy switches get a group the CI runs.
- **L-03:** the wallet challenge route is checked only in the Unit test's hand-built route collection. Add a Kernel test that builds the real router with `localnodes_web3` enabled and the switch off.
