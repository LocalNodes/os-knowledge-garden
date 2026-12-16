# Members’ words in logs: disposable-site kit

Prepared 2026-11-12 for Job 85 / I04. **The author ran syntax and offline judge checks only. No Docker, Drupal fixture, HTTP, log-service or paid-AI run was performed.** The orchestrator runs the kit and files the evidence.

Four files: `member-logs-run.sh`, `member-logs-check.php`, `member-logs-expected.csv` (the one expected table), and this readme. The table has 36 absence cells: six member-word markers across six places. A 37th cell requires a positive-control marker in Drupal’s application log.

## Preparation

Use a fresh throwaway installation with fictional accounts at `@example.invalid`, `DEMO_MODULE=none`, and `WORKER_ENABLED=false`. Keep the shipped roles/permissions. The kit refuses more than one existing group, two nodes or four accounts. It refuses reuse after setting `member_logs_checks.started`.

Set `$settings['member_logs_checks'] = TRUE;` in disposable settings. Enable the distribution’s ordinary post/comment/search/import features and `dblog`. Keep ordinary Solr search healthy. Route the installed `smtp` transport to `smtp://mailpit:1025`; any configured host report recipient must be fictional. Report mail is exercised through the real form, into that capture sink. No mail worker is drained.

For the default run, remove Gemini/OpenRouter keys from the container environment. The wrapper sets `LOCALNODES_DEFER_INDEXING=1` for its Drush fixture process; it runs no AI indexer, cron or background queue. Its worker check uses the actual container environment.

The app container must reach its own HTTP(S) origin with valid TLS. Use no credentials, path prefix, query or fragment in the origin. Supply the app, Solr and Qdrant containers belonging to this same disposable stack, using the same Docker context/daemon.

## Run

From the kit directory:

```sh
bash member-logs-run.sh \
  --app YOUR_APP_CONTAINER \
  --search YOUR_SOLR_CONTAINER \
  --vector YOUR_QDRANT_CONTAINER \
  --url YOUR_DISPOSABLE_SITE_ORIGIN \
  --results member-logs-results-1112
```

The assistant question is **off by default**. Six question cells print `SKIPPED ... actual=OFF`; skipped is not passed. For a separate fresh run against the intended paid provider, configure its key privately, confirm its paid project/tier, and add `--paid-ai`. This makes one real assistant HTTP request; the agent may make several paid model/tool calls. The Gemini configuration must state `GEMINI_KEY_TIER=paid`; an OpenRouter key is also accepted. The kit prints neither key nor question/answer text. A refused/error/empty answer fails the action receipt, so its absence from logs cannot produce a successful run.

## Actions and places

The fictional member authors a members-only page, post and page comment through the real entity APIs under that account. HTTP login and page reads verify the session and all three markers. Ordinary search sends its unique word in the actual `/search/all/<word>` route and query string. A synthetic completed import row makes the page eligible for the real report-a-problem form; its report details carry another marker. The optional question uses the real DeepChat session-token route and assistant API, with CSRF validation enabled. The positive control goes through Drupal’s normal logger.

| Place label | What is read |
|---|---|
| `web_access` | `/var/log/apache2/access.log`; standard stdout links use captured Docker stdout. |
| `web_error` | `/var/log/apache2/error.log`; standard stderr links use captured Docker stderr. |
| `application` | Watchdog rows after the fixture’s starting row ID, including message, variables, location, referer and all other detail fields. The message uses the same `DbLogController::formatMessage()` as `/admin/reports/dblog`. This is a Drush collection of that report’s records, not an HTTP reports-page run. |
| `container` | App Docker stdout **and stderr**, including container output beyond Apache. |
| `search` | Solr Docker stdout/stderr and every captured file under `/var/solr/logs`, including gzip rotations. |
| `vector` | Qdrant Docker stdout/stderr; add its log directory if file logging is configured. |

Check the selected image’s active logging destinations before running. Override changed Apache files with `--access-log PATH` / `--error-log PATH`, or the Solr directory with `--search-log-dir PATH`. If Qdrant writes files, supply `--vector-log-dir PATH`; the default `none` covers its container streams only. Additional virtual hosts, proxy/host logging, external log shippers and custom destinations are outside this standard-stack kit. Do not claim those were scanned. Do not point it at another stack or use empty substitute files for an unavailable sink.

Docker captures include each fresh container’s available lifetime output. Application rows begin before any fixture action. No tail limit or time filter can hide an early marker. Missing captures, unreadable files, unsupported pipe targets, invalid gzip, a file above 64 MiB or expanded gzip above 128 MiB fail rather than count as absent. Rotation/retention outside Docker’s available output is not recovered. Keep this small run isolated and file its source/image identity.

## Results and cleanup

`cells.log` prints PASS when an expected-absent marker is absent, FAIL when present, or FAIL/ERROR when a place cannot be checked. The control must be PRESENT: deleting it makes the run fail. `fixture.log` records action completion; any failed action also makes the judge fail. `manifest.json` contains fictional marker words, fixture IDs and action receipts, never credentials.

The TOTAL counts PASS, FAIL and SKIPPED. Exit 0 means all attempted actions/cells passed, with any skipped AI cells still explicit. Exit 1 means a judged failure. Exit 2 means fixture/capture/transport/recording was incomplete. Every FAIL exits non-zero.

Raw logs are copied only into private temporary host/container directories, never printed or kept in results. The exit trap removes those copies and runtime scripts. Passwords/cookies/tokens remain in memory; fixture sessions are deleted. Fixture records and captured report mail remain: discard the site and Mailpit after filing results. A killed process may require removal of its own temporary directories.

This tests ordinary member-word flows. It does not inject provider/indexing errors or replace the broader I04 procedure B in `PILOT-EVIDENCE-RUNS.md`; no skipped question or successful syntax check closes I04.

Source read, 2026-11-12: supplied hub export `/tmp/rm-edit`, HEAD `006e2b1c22bb`: `docker/Dockerfile`, `docker/apache-access-log.sh`, `docker-compose.yaml`, `DbLogWithoutQuery`, import report routes/form/audience/entities, `ChatbotGuardSubscriber`, house-privacy fixtures and the earlier report-mail kit. Installed dependency read copy `/home/dev/Code/localnodes/fresh3-p222` supplied `user.login/user.page`, `view.search_all.page`, `ai_chatbot.session/api`, `ai_assistant_api_processor`, and core’s report-message formatter. Actual image schemas, routes and log destinations remain for the orchestrator’s run.
