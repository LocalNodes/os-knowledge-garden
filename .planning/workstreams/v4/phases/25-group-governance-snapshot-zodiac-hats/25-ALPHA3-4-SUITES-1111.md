# 25 alpha3 / alpha4 release suites, 2026-11-11

Lane `/home/dev/Code/localnodes/fresh3-p25`, DDEV project `fresh3-p25`. Method as in `25-RELEASE-SUITES-1111.md`: PHPUnit in sidecar mode (`DDEV_NETWORK=ddev-fresh3-p25_default DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.5-fresh3-p25-built PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 scripts/run-phpunit.sh <path>`), phpstan with each repo's own `phpstan.neon` (+ baseline), JS with `node --test tests/js/*.test.mjs`. No code changes, commits, pushes or tags. Full logs were kept under the scratchpad during the run (deleted since everything is green).

Heads verified before running (all clean working trees): safe_smart_accounts `0923aac`, group_treasury `f21c63b`, safe_governance `e64ee2b`, gas_sponsor `5d5aeed`; fresh3 lane main `619bdc0d`.

| Suite | Head | Command | Result | Exit | Duration |
|---|---|---|---|---|---|
| group_treasury PHPUnit (full) | GT f21c63b | `run-phpunit.sh html/modules/contrib/group_treasury` | OK 266 tests, 9475 assertions | 0 | 10:42 |
| group_treasury guard `NoMockNoLiteralTest` | GT f21c63b | `run-phpunit.sh --filter NoMockNoLiteralTest html/modules/contrib/group_treasury` | OK 2 tests, 8 assertions | 0 | <1 s |
| group_treasury phpstan | GT f21c63b | `ddev exec vendor/bin/phpstan analyse -c repos/group_treasury/phpstan.neon --no-progress repos/group_treasury` | [OK] No errors | 0 | 18 s |
| group_treasury JS | GT f21c63b | `node --test tests/js/*.test.mjs` | 19 pass / 0 fail | 0 | 1 s |
| safe_smart_accounts PHPUnit (full) | SSA 0923aac | `run-phpunit.sh html/modules/contrib/safe_smart_accounts` | OK 1025 tests, 16825 assertions | 0 | 13:43 |
| safe_smart_accounts phpstan | SSA 0923aac | `... -c repos/safe_smart_accounts/phpstan.neon ...` | [OK] No errors | 0 | 16 s |
| safe_smart_accounts JS | SSA 0923aac | `node --test tests/js/*.test.mjs` | 30 pass / 0 fail (7 suites) | 0 | 1 s |
| localnodes_web3 PHPUnit (full) | fresh3 619bdc0d | `run-phpunit.sh html/modules/custom/localnodes_platform/modules/localnodes_web3` | OK 38 tests, 581 assertions | 0 | 35 s |
| localnodes_web3 `SafetyHelpLinksTest` | fresh3 619bdc0d + GT f21c63b | `run-phpunit.sh --filter SafetyHelpLinksTest ...` | OK 8 tests, 126 assertions (passes now that GT f21c63b is linked) | 0 | 19 s |
| safe_governance PHPUnit tests/ | SG e64ee2b | `run-phpunit.sh html/modules/contrib/safe_governance/tests` | OK 490 tests, 8276 assertions | 0 | 8:03 |
| safe_governance PHPUnit modules/ | SG e64ee2b | `run-phpunit.sh html/modules/contrib/safe_governance/modules` | OK 205 tests, 11889 assertions | 0 | 16:20 |
| safe_governance phpstan | SG e64ee2b | `... -c repos/safe_governance/phpstan.neon ...` | [OK] No errors | 0 | 26 s |
| gas_sponsor PHPUnit | GS 5d5aeed | `run-phpunit.sh html/modules/contrib/gas_sponsor` | OK 113 tests, 1595 assertions | 0 | 1:11 |
| gas_sponsor phpstan | GS 5d5aeed | `... -c repos/gas_sponsor/phpstan.neon ...` | [OK] No errors | 0 | 11 s |

Counts against the references: SSA 1025 (alpha2 901; 22.1 branch reported 996), GT 266 (alpha2 249; matches the 22.1 lane's 266), localnodes_web3 38, safe_governance 490 + 205, gas_sponsor 113: all as expected or higher.

## Reds

None.

Notes: the `git status` of the fresh3 lane shows modified a11y evidence files and `25-ORCH-INBOX.md` that were already modified before this run; this run touched no tracked files.
