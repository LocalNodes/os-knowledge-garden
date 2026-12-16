# Phase 25: Tom's asks, batched

**In short:** Phase 25 asks Tom for things in one sitting only, sitting A, at the design canvas review (25-01 Task 3). The publish go-ahead waits for sitting B, which is a single go or hold much later. Everything else is decided or checked without Tom.

Rules (standing user rule and the memory "Tom out of verification loops"):
- Ask Tom only for spend, legal, accounts and keys, and product and design calls. No test walkthroughs, spot-checks or manual test runs. The canvas is a design approval, not a test.
- The orchestrator sends sitting A as **one message**, in the order below, with the one terminal command first for each item. Nothing reaches Tom as a dialog from a phase pane.
- Each answer goes into the Answers table, one row per item, with the date and the recorder. An answer is never a secret value and never an address beyond the two public ones.
- A plan that needs an answer greps its row in a `<precondition>` (`| TA-`) and halts if the row is still `open`. It never asks Tom again by itself.
- If some answers are still open after sitting A, the orchestrator re-sends only the open items, together, once.

## Sitting A: at the canvas review (25-01 Task 3, wave 1)

| Item | What Tom does (the one command first) | Why only Tom | Needed by (halts until answered) |
|------|----------------------------------------|--------------|----------------------------------|
| TA-1 | Open the canvas: `xdg-open .planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-CANVAS.html` (on a Mac, `open` with the same path; any browser works). Reply "approved" or list the frames to change, by their captions. The UI-SPEC open items are already settled by the orchestrator, so only design changes are asked | Design call | Every Phase 25 UI plan: 25-10, 25-17 to 25-26 |
| TA-2 | Run the one command below in your own terminal, not in a Claude pane. It creates the throwaway test wallet and the sponsor's test key straight into the GitHub Actions secrets of LocalNodes/os-knowledge-garden, and prints two public addresses. Reply "done" (new wallet) or "reused" (the wallet from the earlier test-wallet plan already existed) | Account and keys. No Claude session may create, hold or see the seed (D-02) | 25-03 (Wave 0 live check, the D-24 hard stop), 25-27 and 25-28 (judge) |
| TA-3 | Send about 0.1 Sepolia test ETH from any faucet (see 21-LIVE-CHECK "Getting test ETH") to each of the two addresses TA-2 printed. Reply "funded" | Faucet use needs a person with an account | 25-03, 25-27 |
| TA-4 | Not asked of Tom. The testnet-only governance smoke workflow (workflow_dispatch only, plan 25-03) reaches LocalNodes/os-knowledge-garden through a pull request from GitHub's main that the orchestrator reviews and merges (orchestrator ruling 2026-11-07). It is a technical PR with test-network keys only. The CI secrets (TA-2) and the faucet funding (TA-3) stay Tom's | Not Tom's: the orchestrator reviews and merges the PR (orchestrator ruling 2026-11-07) | 25-03 |
| TA-5 | Choose how the live judge gets the new code. (a) New drupal.org projects `safe_governance` and `gas_sponsor` on 1.0.x with no tag, plus LocalNodes/gas-sponsor-relayer on GitHub and its GHCR image. (b) LocalNodes GitHub repos only for now, drupal.org later. (later) Decide at sitting B. Recommendation: (b). A GitHub repo can be made private or deleted, while a drupal.org project name cannot be withdrawn (D-03). Reply "a", "b" or "later" | Publishing is Tom's call | 25-27 |

## Sitting B: later

| Item | What Tom does | Why only Tom | Needed by (halts until answered) |
|------|----------------|--------------|----------------------------------|
| TA-6 | Publish go or hold, per the TA-5 route. Asked later, from the launch runbook | Publishing | 25-28 |

## The TA-2 command

Needs Foundry (`cast`), `gh` (logged in with rights on LocalNodes/os-knowledge-garden), `jq` and `openssl` on your machine, and bash 5.1 or later (the command checks this itself). On a Mac, `/bin/bash` is too old, so install a newer one with `brew install bash` if the check complains. Do not use Docker on the Mac for this. It never prints a secret, it refuses to overwrite an existing seed, and the only things it prints to the terminal are the two public addresses.

```bash
bash -s <<'SCRIPT'
set -euo pipefail
(( BASH_VERSINFO[0] > 5 || (BASH_VERSINFO[0] == 5 && BASH_VERSINFO[1] >= 1) )) || { echo "This needs bash 5.1 or later." >&2; exit 1; }
for t in gh cast jq openssl; do command -v "$t" >/dev/null || { echo "Missing tool: $t" >&2; exit 1; }; done
R=LocalNodes/os-knowledge-garden
N="$(gh secret list -R "$R" --json name --jq '.[].name' </dev/null)"
has() { case $'\n'"$N"$'\n' in *$'\n'"$1"$'\n'*) return 0 ;; esac; return 1; }
is_addr() { [[ "$1" =~ ^0x[0-9a-fA-F]{40}$ ]]; }
if has SYNPRESS_SEED_PHRASE; then
  echo "SYNPRESS_SEED_PHRASE already exists. Reusing it." >&2
else
  J="$(cast wallet new-mnemonic --json </dev/null)"
  W="$(printf '%s' "$J" | jq -r '(.data // .).accounts[0].address')"
  M="$(printf '%s' "$J" | jq -j '(.data // .).mnemonic')"
  unset J
  is_addr "$W" || { echo "Could not read the new wallet address. Nothing was saved." >&2; exit 1; }
  set -- $M
  [ "$#" -ge 12 ] || { echo "Could not read the new seed. Nothing was saved." >&2; exit 1; }
  printf '%s' "$W" | gh variable set SYNPRESS_WALLET_ADDRESS -R "$R" >&2
  openssl rand -base64 24 | tr -d '\n' | gh secret set SYNPRESS_WALLET_PASSWORD -R "$R" >&2
  printf '%s' "$M" | gh secret set SYNPRESS_SEED_PHRASE -R "$R" >&2
  unset M W
fi
if has SPONSOR_RELAYER_PRIVATE_KEY_CI; then
  echo "SPONSOR_RELAYER_PRIVATE_KEY_CI already exists. Reusing it." >&2
else
  K="0x$(openssl rand -hex 32)"
  A="$(cast wallet address --private-key "$K" </dev/null)"
  is_addr "$A" || { echo "Could not derive the relayer address. Nothing was saved." >&2; exit 1; }
  printf '%s' "$A" | gh variable set SPONSOR_RELAYER_ADDRESS_CI -R "$R" >&2
  printf '%s' "$K" | gh secret set SPONSOR_RELAYER_PRIVATE_KEY_CI -R "$R" >&2
  unset K A
fi
gh variable get SYNPRESS_WALLET_ADDRESS -R "$R" </dev/null
gh variable get SPONSOR_RELAYER_ADDRESS_CI -R "$R" </dev/null
SCRIPT
```

Notes on the command:
- The seed is the last thing saved, so a half-finished first run can simply be run again. If a seed already exists (the earlier test-wallet plan may have created it), it is reused and its public address is printed.
- If `SPONSOR_RELAYER_PRIVATE_KEY_CI` is missing, it makes a fresh test key with `openssl`, saves it by pipe, derives its public address with `cast wallet address`, and saves that address as the variable `SPONSOR_RELAYER_ADDRESS_CI`. The key passes through `cast`'s command line for a moment on your own machine. It is a throwaway test-network key.
- Secrets are piped to `gh secret set` and never put in a here-string. Nothing is printed to the terminal except the two addresses. Status lines go to stderr and never contain a value.
- The first line the command prints is the test wallet's address (`SYNPRESS_WALLET_ADDRESS`). The second is the sponsor's test key address (`SPONSOR_RELAYER_ADDRESS_CI`). Fund both (TA-3).
- Checked with stubbed `gh`, `cast` and `openssl` (no real secret exists in the check): see the dry-run record below.

Dry-run record: dry run OK, 2026-11-07.

## Not asked of Tom

- The package verdict for the relayer's viem pin (25-02): the orchestrator answers it.
- The smoke workflow pull request (TA-4): the orchestrator reviews and merges.
- Unaided testing of the screens: the automated judge is the unaided tester (D-23). A human organizer who is not Tom repeats it at the Phase 35 gate.
- The WaaP email check: shown in a manual walkthrough on the dev site by someone other than Tom, per the 25-RESEARCH note on criterion 5.

## Answers

One row per item. Allowed answers the plans check: TA-1 `approved` or `changes`; TA-2 `done` or `reused`; TA-3 `funded`; TA-5 `a`, `b` or `later`; TA-6 `go` or `hold`. TA-4 has no row because it is not Tom's.

| Item | Answer | Date | Recorder |
|------|--------|------|----------|
| TA-1 | approved | 2026-11-08 | orchestrator (Design canvas review; all 9 boards approved with changes D-29 to D-35, board 9 per D-38) |
| TA-2 | done | 2026-11-08 | orchestrator (CI secrets SYNPRESS_SEED_PHRASE and SPONSOR_RELAYER_PRIVATE_KEY_CI exist) |
| TA-3 | funded | 2026-11-08 | orchestrator (both addresses hold 1.01 Sepolia ETH) |
| TA-5 | a (drupal.org projects safe_governance and gas_sponsor and GitHub repo LocalNodes/gas-sponsor-relayer created empty; push only after the phase tests pass, on 1.0.x/main, no tags, Tom confirms each push) | 2026-11-08 | Tom, directly |
| TA-6 | go (route a, gated: the 25-RELEASE.md list written, every module's full suite green at those HEADs, and a Codex MERGE; the orchestrator checks all three, then pushes; no tags) | 2026-11-08 | Tom, through the orchestrator (AskUserQuestion) |
