# 25-28 Task 1 part B: release manifest, licence scans, dry runs

Produced 2026-11-11, read-only toward every remote (only `git ls-remote`, `git fetch` into scratch refs, and HTTPS GETs). Nothing pushed, tagged or created. No commits to any repo. No DDEV. Scratch root: `$S` (called `$S` below).

Verdict up front: **no RED.** Every scan is green (longest contiguous run with the real Arbitrator bytes in any publishable tree is 45 bytes, a Safe v1.4.1 bytecode file; everything else is 20 to 41). The positive control worked: the unfiltered safe_governance history scan found the real bytes (run 3585) in exactly three blobs, all of which are gone after the filter.

Real-bytes reference: Arbitrator, 3585 bytes, sha256 `022c7c772f86b46876212d1c48b1190a4a86d723a90b09fc5ae19c55ef96aa0b`. It was found as a substring (offset 132) of a 3748-byte hex string in `repos/gas-sponsor-relayer/test/fixtures/private/setup-batch.real.json`; the decoded sha256 and length were asserted. Never printed.

## Manifest table

| Repo | Branch | Commit SHA | `^{tree}` | Hub ref now (same branch) |
|---|---|---|---|---|
| safe_governance (local repo only) | 1.0.x | `e64ee2b79929f9613fb97b99003a16978ff8c997` | `c1ccc0436f4a0e1b07f6044c46367c7e8a49ba2a` | `9041207e82866d34a936e753b96e61f7be155985` (hub 1.0.x). **Two** commits behind the candidate (0dd2355, e64ee2b), not three as briefed; 883284c is the commit before 9041207. |
| gas_sponsor | 1.0.x | `5d5aeedadbdfbe7ed0ff35368d9ce2f00b8e64d8` | `27339c65bb386fc0ee751c672e3c1b0a8bacc2ac` | `5d5aeed` (same) |
| gas-sponsor-relayer | main | `6a78cf0b6e4385d27243d553b103187f44f190db` | `e231daf5fb5e1bacf8538c31438fd239c2340bec` | `6a78cf0` (same) |
| safe_smart_accounts | 25-governance-requests | `0dc5af4341e1b18389c5cb507736763d6d9e93b5` | `404e83ada202bab9d31b3fc671097f94d1b6200a` | `0dc5af4` (same); hub 1.0.x `9cb8e8128668c6ace74afc6790ba39c997e25775` |
| group_treasury | 25-governance-requests | `623d966a8edb94922c3242b5ba85db0fade4bd90` | `c23c34f12732fe802d43139768b7e1439c251d7a` | `623d966` (same); hub 1.0.x `07b9e5be51fb5079c782e5f49da6a2d55b30d0cc` |
| fresh3 | main (hub) | `0d40b9c1a7009a3428992104b4ef08fd9d9d2773` | `cc27778c1959b2d6e3ebae749e61ecbd4f49024e` | this is the hub ref. **The hub main moved during this run** (88a091ac when I first read it, then 0d40b9c1, a docs-only commit; both have no code difference). All fresh3 work below is pinned to 0d40b9c1. GitHub main is `d98caf1eb951d6823ad962347110eefee042cfe4` (tree `ce539cb456f74655de295af3045f5bf965b1fddc`, "sync: hub main e35e2f56 ... (#62)"). |

Derived trees that will carry new SHAs when published:
- relayer orphan commit: tree `e231daf5...` (above). `git archive 6a78cf0` holds only tracked files; the private real fixture is gitignored (`.gitignore` line `test/fixtures/private/`) and is not in it.
- safe_governance filtered HEAD: tree `c1ccc0436f4a0e1b07f6044c46367c7e8a49ba2a`, identical to the unfiltered tree.
- fresh3 PR tree (hub 0d40b9c1 minus `.planning`, `docs/planning-archive` kept from GitHub main): `c74d62b2feec00c4862cd6f2ab102607a78b51b1`.

## Scans (20-byte sliding window, scanner `scan.py`; longest-run logic of `analyze.py` per hit file)

Method: exact trees exported with `git archive <sha> | tar -x`; `scan.py` finds files with any 20-byte window of the Arbitrator bytes, raw or inside hex text; per hit file the longest contiguous run of consecutive windows is then computed as `analyze.py` does. Wrapper `$S/arb/runscan.py`, blob dumper `$S/arb/dumpblobs.py`. The 45-byte tolerance applies to runs that are generic Solidity/EVM boilerplate. The hits seen are the usual ones: the `6080604052...` constructor prologue, metadata/CBOR tail and ABI/zero-pad patterns, which also occur in the non-Arbitrator Safe/proxy/ENS/Hats bytecode in the same trees.

| Tree | Files scanned | Hit files | Longest run | Verdict |
|---|---|---|---|---|
| relayer 6a78cf0 | 97 | 8 | 31 (test vectors, README) | green (boilerplate, <=45) |
| gas_sponsor 5d5aeed | 44 | 6 | 29 | green |
| SSA 0dc5af4 | 242 | 43 | 37 (`proxycreationcode-141.json` and the bundled Safe protocol-kit: Safe proxy bytecode, not Arbitrator) | green |
| GT 623d966 | 70 | 2 | 28 | green |
| safe_governance, **filtered history**, every blob of every commit (see below) | 704 blobs | 57 | 31 | green |
| fresh3 PR tree c74d62b2 | 1378 | 26 | **45** (`tests/e2e/fork/vendor/safe-1.4.1/safe_l2_singleton.json` and `safe_singleton.json`: Safe v1.4.1 singleton bytecode) | green, at the tolerance edge: 45 is within "<=45", and these are third-party Safe contract files already on GitHub main. Listed so the orchestrator can overrule. |
| safe_governance, **unfiltered** (control) | 707 blobs | 60 | **3585** in 3 blobs | RED, as expected, all removed by the filter |
| rewritten commit messages and author lines (all refs) | 1 file | 0 | 0 | green |

Per-file output: `$S/scan-simple.txt` (relayer, gas_sponsor, SSA, GT), `$S/scan-f3.txt`, `$S/scan-sg-before.txt`, `$S/scan-sg-after.txt`, `$S/scan-image.txt`, `$S/scan-image-node.txt`. In the safe_governance files the left column is the blob SHA; the blob-to-path maps are `$S/sg-before-blob-paths.txt` and `$S/sg-after-blob-paths.txt`.

## Image (relayer from committed objects)

- **Dockerfile** (6a78cf0): `FROM node:24-alpine@sha256:a34ab6d7...` (digest pinned); `COPY package.json package-lock.json .npmrc ./`, `RUN npm ci --omit=dev --ignore-scripts`, `COPY src ./src`, `COPY config ./config`. Nothing else is copied.
- **.dockerignore** (6a78cf0): `node_modules`, `test`, `data`, `.git`, `*.sqlite`, `*.sqlite-journal`, `.env`, `README.md`.
- **Would a working-tree build COPY `test/fixtures/private`? No.** Two independent reasons: the Dockerfile copies only `src` and `config`, and `.dockerignore` drops `test` from the build context entirely. The path is also gitignored. The image contains no `/app/test`.
- Built from the `git archive 6a78cf0` extraction (not the working dir): `docker build -t gas-sponsor-relayer:rc-6a78cf0`. Every layer came from the build cache (identical content built earlier), so the build ran in 0.1 s. Image ID: `sha256:cb668d86c493fd60473e2fcbd82f732ed5e154881b363444ff21ee0bb6837562` (amd64, 217,534,338 bytes). **Kept** locally. Not pushed, not tagged for ghcr. Container removed.
- Image filesystem export (`docker create` + `docker export`, 15,812 files, 85 MB without the node binary): longest run 37 (`app/node_modules/...`, viem/ox/noble ABI and curve constants; busybox and musl give 30 and 31). The first pass reported SKIPPED for `/usr/local/bin/node` (132 MB, over the scanner's 50 MB cap, which made the aggregate line say RED). I raised the cap for that one file and scanned it separately: longest run 32 (raw), green. No `setup-batch*` or `Arbitrator*` file anywhere in the image. Verdict: green, nothing skipped in the end.

## safe_governance filter dry run

- **`git filter-repo` is not installed** (`git: 'filter-repo' is not a git command`; no `git_filter_repo` Python module, no file named `git-filter-repo` on the host). I did not run `pip install` (a package install is not something I do unprompted). Per the brief I would have skipped this step; I instead did the equivalent with the built-in **`git filter-branch`** so the numbers exist. Consequences: (1) the old-to-new SHAs below are NOT what filter-repo will produce (filter-repo also rewrites abbreviated commit hashes quoted in messages, and rewrites committer data differently), so use only the tree hashes and the scan from this run; (2) the real filter-repo run needs the tool installed first.
- Scratch clone: `git clone --no-local repos/safe_governance` (the local repo, 187 commits, branch 1.0.x at e64ee2b, no tags, no merges).
- Filter, justified: `--index-filter` that (a) `git rm --cached --ignore-unmatch resources/reality/Arbitrator.bin` in every commit, and (b) for `tests/fixtures/vectors/setup-batch.json`, replaces the index entry with the stand-in blob `80574ec28425ab5c517a4c9c6ac58415f87a2d0b` (the HEAD version) only where the entry's blob is one of the two known real-bytes blobs `bec2ca33c81faca07084b8dd3120584e820d54cc` (introduced by 8e381d4) or `dbc12b960695328de467ca95cddea97711d73a24` (introduced by e551503, replaced by the stand-in at 0cc97de). Blob-id matching is exact and cannot touch any other file or revision; it avoids text-replacing hex inside JSON. Those two blobs plus `resources/reality/Arbitrator.bin` blob `9b070b65e4130859796be2ac8441e976a0590b45` were the only blobs in the history with a run above 31 (all 3585).
- **HEAD tree before: `c1ccc0436f4a0e1b07f6044c46367c7e8a49ba2a`. After: `c1ccc0436f4a0e1b07f6044c46367c7e8a49ba2a`. Identical.** Rewritten HEAD: `f31d53dc5d735d60d70cc897dcb24bf23b6d09ce` (187 commits, none became empty, so none pruned).
- Per-commit: 164 of 187 commit trees differ from their originals, and only in those two paths (152 in `Arbitrator.bin`, 162 in `setup-batch.json`). Note: in the rewritten history the stand-in replaces the real file in 162 early commits; the stand-in's structure was written for the later tests, so intermediate commits will not be test-green with it. History cleanliness is the goal; no consequence at HEAD.
- Scan of every blob of the rewritten history (`git rev-list --objects --all` + `cat-file`, after dropping `refs/original`, expiring reflogs and `gc --prune=now`): 704 blobs, 57 hit files, longest run 31, green. Commit messages and author lines: no hits.
- Old to new commit map: `$S/sg-commit-map.txt` (187 lines, `old new`, written by a `--commit-filter`; same two-column shape as filter-repo's `commit-map` minus the header). Tree-difference list: `$S/sg-tree-diffs.txt`.
- **drupal.org state for safe_governance:** `git ls-remote https://git.drupalcode.org/project/safe_governance.git` returns no refs (exit 0, empty). So there is nothing to fast-forward from; the filtered 1.0.x is the first push. (Hub 1.0.x is 9041207, two commits behind the candidate, as in the manifest.)

## drupal.org fast-forward checks (`$S/drupalorg-lsremote.txt`, `$S/ff-checks.txt`)

| Project | drupal.org now | Check | Tags |
|---|---|---|---|
| safe_smart_accounts | 1.0.x `4a3ee3f7b78e993d5d162873be82df450c57e555` | is an ancestor of 0dc5af4: **YES**; candidate is 60 commits ahead; hub 1.0.x (9cb8e81) is also an ancestor of 0dc5af4 | `1.0.0-alpha1` only (**alpha2 absent**) |
| group_treasury | 1.0.x `07b9e5be51fb5079c782e5f49da6a2d55b30d0cc` | is an ancestor of 623d966: **YES**; 22 commits ahead; hub 1.0.x (07b9e5be) is also an ancestor | `1.0.0-alpha1`, `1.0.0-alpha2` (**alpha3 absent**) |
| gas_sponsor | no refs (exit 0, empty) | n/a, first push | none |
| safe_governance | no refs (exit 0, empty) | n/a, first push | none |

The check used a bare scratch clone of each lane repo and `git fetch <url> 1.0.x:refs/remotes/drupalorg/1.0.x`; the lane repos were not touched.

## fresh3 PR dry run

- Scratch clone of the hub (`git clone --no-local`), GitHub main fetched by URL `https://github.com/LocalNodes/os-knowledge-garden.git` into `refs/remotes/github/main` (d98caf1e). Worktree detached at github/main; applied the memory-rule recipe: `git read-tree -u --reset 0d40b9c1`, `git rm -r -f .planning`, `git checkout github/main -- docs/planning-archive`. The delta outside `.planning` is the 47 paths below (merge base e18b2da8; GitHub main already carries the earlier Phase 22 to 25 syncs).
- **HOLD list applied** (25-28-PLAN.md addendum and `25-RELEASE.md` "HOLD list dispositions"): the plan's Q3 ruling is "the PR carries the whole hub tree, with this HOLD list applied: code-only paths, no .planning." At the PR step (step 6) the dispositions release every item except one: 25-17 `tests/web3/governance-setup-form.test.ts`, which is absent from both hub main and GitHub main, so there is nothing to withhold (and 25-29(i)'s deletion commit 1803987a is net zero). So the dry run carries the whole non-`.planning` hub delta. Two things the orchestrator should check at the real PR: (a) `docker-compose.yaml` pulls `ghcr.io/localnodes/gas-sponsor-relayer:${SPONSOR_RELAYER_IMAGE_TAG:-main}`, a moving tag, not a digest (25-09's lift condition is "pinned by digest"); (b) the hub delta contains the 25-27 judge files (`.github/workflows/governance-judge.yml`, `tests/e2e-live/governance*`, `compose.governance.yaml`, `seed-governance-live.php`), which the addendum says reach GitHub only after TA-6 go.
- **Diff stat vs github/main** (excluding .planning): **47 files changed, 3491 insertions(+), 74 deletions(-)** (29 modified, 18 added). By area: `scripts/tokens` 12, `tests/e2e-live` 11, `localnodes_platform/modules/localnodes_web3` 11, `tests/a11y` 5, `tests/e2e` 2, `scripts/ops` 2, `.github/workflows` 2, `tests/web3` 1, `docker-compose.yaml` 1. Full list: `$S/f3-diffstat.txt`, `$S/f3-namestatus.txt`. No composer.json or composer.lock change on hub main (the lock bump is still to be made).
- `composer validate --no-check-publish`: **valid** (exit 0, general warnings only about exact constraints on existing packages: gemini_provider, ai_vdb_provider_qdrant, siwe_login beta9, ai_provider_openrouter).
- `docker compose config --quiet`: **OK** (exit 0). The overlay `tests/e2e-live/compose.governance.yaml` alone fails (it has no image, because it is an overlay), and `-f docker-compose.yaml -f tests/e2e-live/compose.governance.yaml config --quiet` is OK (exit 0).
- Scan of the PR tree: green, longest run 45 (see Scans).

## Lock dry run (scratch worktree only; the lane's composer files untouched)

- fresh3 settings: `"minimum-stability": "dev"`, `"prefer-stable": true`. Root requires today: `drupal/safe_smart_accounts ^1.0@alpha`, `drupal/group_treasury ^1.0@alpha`; neither `gas_sponsor` nor `safe_governance` is required yet. Repositories: packages.drupal.org/8 and asset-packagist.
- Setup (scratch copy of `composer.json` only): four composer `path` repositories placed first, pointing at `git archive` extracts of SSA 0dc5af4 (versioned `1.0.0-alpha2`), GT 623d966 (`1.0.0-alpha3`), gas_sponsor 5d5aeed (`1.0.x-dev`) and safe_governance e64ee2b (`1.0.x-dev`), using `options.versions`; root `require` gains `drupal/safe_governance: 1.0.x-dev`. gas_sponsor is left out of the root on purpose, to test transitive resolution.
- The briefed command `composer update --lock ... <pkgs> -W` fails at once: `You cannot simultaneously update only a selection of packages and regenerate the lock file metadata.` (`--lock` cannot be combined with package names). Dropped `--lock`; `--no-install` still keeps it lock-only. On the host, PHP lacks `ext-zip` (the host, not the project: `phpoffice/phpword` needs it), so each run passed `--ignore-platform-req=ext-zip`. The real run should use the DDEV/CI PHP, where this flag is not needed (memory: do not add flags back there).
- Run A (as briefed, with `-W`): `composer update --no-plugins --no-scripts --no-install --ignore-platform-req=ext-zip drupal/safe_smart_accounts drupal/group_treasury drupal/safe_governance drupal/gas_sponsor -W`: resolves (exit 0). 2 installs, 5 updates: gas_sponsor 1.0.x-dev (new), safe_governance 1.0.x-dev (new), SSA alpha1 to alpha2, GT alpha2 to alpha3, **plus** `brick/math` 0.17.2 to 1.0.0, `doctrine/deprecations` 1.1.6 to 1.2.0, `laminas/laminas-stdlib` 3.21.0 to 3.22.0 (`-W` lets the listed packages' dependencies move).
- Run B (no `-W`, from the original lock): resolves (exit 0). 2 installs, 2 updates, and nothing else moves: gas_sponsor 1.0.x-dev (new), safe_governance 1.0.x-dev (new), SSA 1.0.0-alpha2, GT 1.0.0-alpha3. **Recommendation: run it without `-W`**; the three extra upgrades in run A are not needed (every module accepts `^0.17 || ^1.0` for brick/math).
- **safe_governance's `drupal/gas_sponsor: ^1.0` resolves to `1.0.x-dev`** (dev-branch version, accepted because `minimum-stability` is `dev`, with `prefer-stable` irrelevant since no stable gas_sponsor exists), without gas_sponsor being a root requirement. Locked requires confirmed: safe_governance requires `drupal/gas_sponsor ^1.0` and `drupal/safe_smart_accounts ^1.0.0-alpha2`, which alpha2 satisfies.
- Caveat: the lock `dist`/`source` entries here are local paths. In the real run packages.drupal.org must serve `1.0.x-dev` for gas_sponsor and safe_governance, which needs each project's development release node (25-RELEASE.md step 4, the open question); until then it will not resolve from the real repository. Also, safe_governance's require-dev `drupal/group_treasury ^1.0.0-alpha3` is not installed by the root, so it does not matter to the lock.

## Refusals and skips

- No command was refused by a permission prompt or classifier.
- Skipped: the real `git filter-repo` (not installed, see above), replaced by a `git filter-branch` equivalent. The commit map therefore carries filter-branch SHAs.
- Not run (out of scope): anything against ghcr.io, GitHub writes, drupal.org writes, DDEV.
- The briefed hub ref for safe_governance (883284c) did not match the hub (9041207, found by `git rev-parse refs/heads/1.0.x` in `/home/dev/hub/safe_governance.git`).
- Cleanup: clones (`sg-filter`, `f3`, `ff-*`), the fresh3 worktree (`f3-pr`), extracts (`x/`, `lockx/`), `image-fs`, and `arb/Arbitrator.real` (shredded) were removed at the end; text outputs, the scripts (`arb/*.py`, `extract.py`) and the commit map are kept. The Docker image `gas-sponsor-relayer:rc-6a78cf0` is kept.
