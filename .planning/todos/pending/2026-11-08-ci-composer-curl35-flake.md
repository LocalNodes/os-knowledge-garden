# CI: composer install in phase22-evals fails with curl error 35 (recurring)

Seen on PR #54 run 42402938758 and PR #55 run 42431417888: phase22-evals (gate-a) composer install fails with "curl error 35 while downloading https://api.github.com/repos/.../zipball/..." (TLS handshake). A rerun passes. gate-b and the dispatch runs passed on the same commits.

Suspect: the AI egress guard is armed before composer install and interferes with TLS to api.github.com, or GitHub's API rate/TLS on dist downloads.
Fix ideas: arm the egress guard after composer install; add a Composer cache step keyed on composer.lock; set COMPOSER_MAX_PARALLEL_HTTP lower / retry the install step once.
Owner: Phase 22.2 later waves (CI hygiene). Orchestrator, 2026-11-08.
