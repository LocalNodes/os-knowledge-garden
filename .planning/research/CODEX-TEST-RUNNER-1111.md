# Lane test runner — draft for Claude review

2026-11-11. **Not activated or executed.** Private draft: `.planning/research/codex-test-runner/lane-test-runner.sh` (105 lines). This is a fixed-suite queue for cooperating lanes, not a sandbox for test code.

## Contract and commands

The host runs a reviewed copy outside the lane with three trusted arguments: canonical lane root, DDEV project name and host-owned mode-700 state directory outside container mounts. The draft refuses root execution and its lane-local copy. It creates neither a DDEV project nor the request directory.

A lane atomically publishes `YYYYMMDDTHHMMSSZ.req`: one exact allowlisted name plus LF, at most 32 bytes. No commands, flags, paths, CR or extra lines. The loop rejects symlinks, hardlinks and nonregular requests, ignores unsafe filenames, and never evaluates request content. Existing result paths are untouched, recorded as skipped in host-side `.done`, and never retried. Consumers wait for a complete numeric `.exit` line, then read `.log`.

A host lock enforces one runner per project/state registry. Before each run, DDEV labels must match the approved lane/project; execution pins the inspected container ID. Direct `docker exec` avoids lane-modifiable DDEV host hooks. The working directory is `/var/www/html`, user is the host UID/GID, and no dependency is installed. [Docker exec documentation](https://docs.docker.com/reference/cli/docker/container/exec/), checked 2026-11-11.

| Exact request | Fixed in-container command | Limit |
|---|---|---|
| `ai-unit` | `php vendor/bin/phpunit -c html/core/phpunit.xml.dist html/modules/custom/social_ai_indexing/tests/src/Unit` | 300 s |
| `import-unit` | `php vendor/bin/phpunit -c html/core/phpunit.xml.dist html/modules/custom/localnodes_import/tests/src/Unit` | 300 s |
| `platform-unit` | `php vendor/bin/phpunit -c html/core/phpunit.xml.dist html/modules/custom/localnodes_platform/tests/src/Unit` | 300 s |
| `ai-kernel` | `php vendor/bin/phpunit -c html/core/phpunit.xml.dist html/modules/custom/social_ai_indexing/tests/src/Kernel` | 900 s |
| `import-kernel` | `php vendor/bin/phpunit -c html/core/phpunit.xml.dist html/modules/custom/localnodes_import/tests/src/Kernel` | 900 s |
| `platform-kernel` | `php vendor/bin/phpunit -c html/core/phpunit.xml.dist html/modules/custom/localnodes_platform/tests/src/Kernel` | 900 s |
| `js-unit` | `node node_modules/vitest/vitest.mjs run` | 300 s |

Local sources checked 2026-11-11: those directories, `scripts/run-phpunit.sh:82`, `scripts/ci/phase22-evals.sh:42`, `package.json:6`, `vitest.config.ts:7`. All six PHPUnit suites use `SIMPLETEST_DB=mysql://db:db@db:3306/db`; kernel tests create prefixed tables in the lane site's own MariaDB database, matching Claude's helper. SQLite is CI-only. Deprecations use `weak`. Browser, end-to-end, live-network, deployment and install requests are excluded.

Core/dependencies and every `phpunit.xml*` are absent here. The [lock-matched Drupal XML](https://raw.githubusercontent.com/drupal/core/7953509367583b3df58cd6ac559a187bc284f115/phpunit.xml.dist), checked 2026-11-11, defines bootstrap/testsuites and unlimited PHP memory. Installed prerequisites remain UNVERIFIED.

## Completion and limits

Host-only `.active` claims precede execution; completed requests become `.done`, preventing replay after result deletion. Invalid content returns 64. Ordinary test failures continue. A fixed wrapper maps inner timeout/kill to reserved exit 97, records that reason and continues. Container/execution errors 125–127 or outer transport timeouts 124/137 stop execution, leaving the active claim for host reconciliation. Interruption also blocks restart. Never retry an uncertain run automatically.

The inner timeout has ten-second termination grace; the outer limit is sixty seconds longer. See [GNU timeout](https://www.gnu.org/software/coreutils/manual/html_node/timeout-invocation.html), checked 2026-11-11. Saved logs, including metadata, stop at 5 MiB. The consumer keeps draining excess output, avoiding SIGPIPE; `PIPESTATUS[0]` preserves execution status. Log I/O failure stops publication.

## Trust, capacity and activation

Tests, autoloaders and dependencies remain executable lane code. Expect access to writable checkout files, potentially `.git` and private planning, container files/settings/credentials, mounted caches and reachable databases. Tests may contact host/internet/other projects, use an exposed agent, forge results, exhaust memory/disk or detach processes. Logs may reveal secrets. The Codex filesystem restriction does not automatically follow execution into DDEV.

[DDEV architecture](https://docs.ddev.com/en/stable/users/usage/architecture/), checked 2026-11-11, documents mounts, cross-project communication, shared cache and SSH agent. Actual reach is UNVERIFIED without host inspection. There is no network, memory or malicious-code isolation here. Never enable this on production or money-holding environments.

Config shows PHP/nginx plus MariaDB (`.ddev/config.yaml`), Qdrant storage bind (`.ddev/docker-compose.qdrant.yaml:7`), and Solr project image/volume/shared cache (`.ddev/docker-compose.solr.yaml:4`, `:40`, `:42`). Relayer is opt-in. No active memory/disk caps; the commented Solr heap is not a setting. One DDEV project per lane is accepted, but exact RAM/disk costs remain UNVERIFIED and require host measurement.

### Activation prerequisites — host checklist, not completed work

- Orchestrator separately approves activation and reports it to Tom; the 25.3 lane goes first.
- Own DDEV project, reviewed mounts/network and disposable data; `.ddev/.env` holds no keys. Codex does not read it.
- Host completed `composer install` and `npm ci`; verified MariaDB, bootstrap, UID permissions, labels and timeout tools.
- No `ddev auth ssh`, forwarded agent, privileged socket or real service credentials exposed to tests.
- Every host Git command uses `git -c core.hooksPath=/dev/null -c core.fsmonitor=false ...`: tests can write `.git`.
- Host provisions/excludes `.lane-requests/`, private state and reviewed runner outside container mounts.
- Host verifies a request, capped log, failure, inner timeout and following request before broader use.

Validation: Bash syntax parsing and ShellCheck only. Queue behavior, suite execution and runtime resources remain UNVERIFIED. No request directory, daemon or activation was created.
