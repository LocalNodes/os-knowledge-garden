---
phase: 25-group-governance-snapshot-zodiac-hats
plan: PRACTICE-TOKEN
subsystem: practice token contract and site funding
status: complete
done_in_substance: partial
checked: 2026-11-24 on main b4299b43 (lane p222-p25-backlog)
---

# PRACTICE-TOKEN: contract built; the site side is superseded (not built, by ruling)

## Built and merged (ancestry checked)

- `813513f8` Merge the practice token: `contracts/practice-token/` (`src/PracticeMoney.sol`, Foundry tests `test/PracticeMoney.t.sol`, `script/Deploy.s.sol`, `script/deploy.sh`, `script/test-deploy-guard.sh`) and `.github/workflows/practice-token.yml`. Commits `a644e166`, `6b986399`, `44bac877` (test-network allow-list, key off the command line, token cannot fund itself).
- `856a8d0a` deploy scripts in line with public main.

## Not built, superseded (rows quoted)

The site side (relayer call to give 1,000 to each new fund, durable funding record) is not built and should not be:
- F23: "Practice funds stay on test ETH; the practice token is not deployed and nothing on a site refers to it." Status: "Superseded by F12."
- F12: "Practice money is shown in dollars, with practice USDC underneath." (group_treasury `0b6951f` "Let the group payment form pay in practice dollars as well as the network's own currency".)
- F25: the name "Practice Money / PRACTICE" — "Superseded by F12 …; the token itself is parked (F23)."
