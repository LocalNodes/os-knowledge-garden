# Phase 25 package check: viem 2.57.10

Gathered by plan 25-02 Task 1 on 2026-11-08 00:05 UTC (desktop-dev clock). Nothing was installed: the lockfile was resolved with `npm install --package-lock-only --ignore-scripts --save-exact` in `tests/governance`, which writes `package-lock.json` and never downloads or runs package code. The age cutoff used is 14 days back from the run, 2026-10-25T00:05:53Z.

The orchestrator reads this file and records the verdict at the bottom. Not a Tom item.

## Package under check

| Item | Value |
|---|---|
| Package | viem, pinned exactly to 2.57.10 (no caret or tilde in `tests/governance/package.json`) |
| viem 2.57.10 publish time | 2026-10-22T07:33:14.905Z (16.7 days old at the run; 2.57.10 is the version RESEARCH approved, newer 2.57.16 is the "too-new" latest that the pin avoids) |
| Source repository (registry metadata) | https://github.com/wevm/viem.git |
| npm maintainers of viem@2.57.10 | awkweb, jmoxey |
| Lock integrity vs registry `dist.integrity` | identical: `sha512-gQ6aELkfwvJDeWObxdOwWIQw8coUJhKhXDbyXCMOzzopU1F8s5Xs4l1HWQ4uaXa/uJ1/3uz8DiBU+RozllxPhw==` |

## Per-package age table (every locked package, 13 total)

Same method as the 21-45 age check: list every `node_modules/` entry of the lockfile as `name@version`, read its publish time with `npm view <name> time --json`, flag anything newer than the cutoff. The check printed no "too new or unknown" line (exit 0).

| Package | Published (UTC) | Age in days | Source repository |
|---|---|---|---|
| eventemitter3@5.0.1 | 2023-04-30T19:49:14.500Z | 1287.2 | github.com/primus/eventemitter3 |
| @noble/hashes@1.8.0 | 2025-04-21T21:24:05.654Z | 565.1 | github.com/paulmillr/noble-hashes |
| @scure/bip32@1.7.0 | 2025-04-24T15:33:21.947Z | 562.4 | github.com/paulmillr/scure-bip32 |
| @scure/bip39@1.6.0 | 2025-04-24T15:34:55.651Z | 562.4 | github.com/paulmillr/scure-bip39 |
| @noble/ciphers@1.3.0 | 2025-04-24T17:04:06.305Z | 562.3 | github.com/paulmillr/noble-ciphers |
| isows@1.0.7 | 2025-05-13T19:37:19.715Z | 543.2 | github.com/wevm/isows |
| @noble/curves@1.9.1 | 2025-05-14T10:00:26.850Z | 542.6 | github.com/paulmillr/noble-curves |
| @scure/base@1.2.6 | 2025-05-29T19:44:58.974Z | 527.2 | github.com/paulmillr/scure-base |
| @adraffy/ens-normalize@1.11.1 | 2025-09-18T19:40:31.258Z | 415.2 | github.com/adraffy/ens-normalize.js |
| abitype@1.2.3 | 2025-12-15T21:07:29.275Z | 327.1 | github.com/wevm/abitype |
| ws@8.21.0 | 2026-05-22T17:59:59.453Z | 169.3 | github.com/websockets/ws |
| ox@0.14.57 | 2026-10-22T01:35:20.721Z | 16.9 | github.com/wevm/ox |
| viem@2.57.10 | 2026-10-22T07:33:14.905Z | 16.7 | github.com/wevm/viem |

Oldest: eventemitter3@5.0.1 (2023-04-30). Youngest: viem@2.57.10 (2026-10-22T07:33Z, 16.7 days); the youngest dependency is ox@0.14.57 (2026-10-22T01:35Z, 16.9 days). Both clear the 14-day floor by about 3 days. Note for the reader: `ox` is a wevm package like viem, released the same morning, so the lock has no older fallback for it at this viem version.

## Install scripts

Lockfile entries with `hasInstallScript: true`: none (the list is empty). Cross-check against the registry for each of the 13 name@version pairs: `scripts.preinstall`, `scripts.install`, `scripts.postinstall` and `hasInstallScript` are all absent for every package.

## Integrity

All 13 lock entries carry an integrity value starting `sha512-` (0 entries without it). All 13 `resolved` URLs are on https://registry.npmjs.org/. Automated verify clause (viem version, sha512, no install scripts) returns true on the lockfile.

## Reproduce

```
cd tests/governance
jq -r '.packages | to_entries[] | select(.key | startswith("node_modules/")) | "\(.key | sub("^.*node_modules/"; ""))@\(.value.version)"' package-lock.json | sort -u
npm view viem@2.57.10 time --json | jq -r '.["2.57.10"]'
jq '[.packages[] | select(.hasInstallScript == true)] | length' package-lock.json
```

Verdict: PASSED (orchestrator, 2026-11-07)

Note from the orchestrator: viem and ox clear the 14-day floor by only about 3 days. The orchestrator compared viem's dist.integrity against the registry, and it matches the lock entry (sha512-gQ6aELkf...PhwQ==, checked byte-equal on 2026-11-08). The exact pin 2.57.10 is kept.
