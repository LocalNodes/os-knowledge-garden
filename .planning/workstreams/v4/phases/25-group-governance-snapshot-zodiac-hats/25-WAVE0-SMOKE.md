# Phase 25 Wave 0: live Sepolia smoke (D-24 hard stop)

Result: PASS

The D-08 premise holds live on Ethereum Sepolia. A Safe 1.4.1 with two owners and threshold 2 owns a freshly registered ENSv2 `.eth` name from the register call itself. Both owners signed the space settings as a SafeMessage, the Safe's `isValidSignature` returned the EIP-1271 magic value, testnet.seq.snapshot.org accepted the envelope, and the testnet hub serves the space with network 11155111 and no admins. The D-24 hard stop is cleared, so the later Phase 25 plans may start.

Nothing was worked around: the space has no admin, no moderator, no member, no EOA controller and no text record (D-08, TM-66).

## The run

| Item | Value |
|---|---|
| Workflow | `.github/workflows/governance-smoke.yml`, "Governance smoke (testnet)", `workflow_dispatch` on `main` |
| Run | https://github.com/LocalNodes/os-knowledge-garden/actions/runs/42465627510 |
| Job | https://github.com/LocalNodes/os-knowledge-garden/actions/runs/42465627510/job/128684358351 (`governance-smoke`, job id 128684358351) |
| Conclusion | success; the last line of the live step is `SMOKE PASS` |
| Head sha | `9fa8ee5f0829835936454680be17a4febb8e04b5` (the squash merge of PR #56 on GitHub main) |
| Merged PR | https://github.com/LocalNodes/os-knowledge-garden/pull/56 "test(governance): live Sepolia Wave 0 governance smoke (dispatch-only)", branch `gov-smoke-wave0`, merged 2026-11-08T09:04:39Z after Codex round 4 answered MERGE |
| File parity | The 25 files under `tests/governance/` and the workflow file at GitHub `9fa8ee5` have the same git blob ids as hub main in the fresh3-p25 lane (checked 2026-11-08 with the GitHub tree API) |
| Runner | ubuntu-26.04 image 20261101.186.1, runner 2.338.2, Node v24.22.2, npm 11.19.1 |
| Token permissions | Contents: read, Metadata: read |
| Pinned actions | `actions/checkout@3d3c42e5aac5ba805825da76410c181273ba90b1` (v7.0.1), `actions/setup-node@949feb2413d6458794dcd2491c4babbbce0c15c1` (v7.1.0) |
| Install | `npm ci --prefix tests/governance --ignore-scripts`: 13 packages added, 14 audited, 0 vulnerabilities |
| Step env | `SMOKE_MNEMONIC`: masked (from `secrets.SYNPRESS_SEED_PHRASE`); `SMOKE_RPC_URL`: `https://eth-sepolia-testnet.api.pocket.network` (the registry's public Pocket URL; no `SEPOLIA_RPC_URL` secret was used); `SMOKE_EXPLORER_TX`: `https://eth-sepolia.blockscout.com/tx/{hash}` (the registry's explorer tx_url); `SMOKE_HAT_ID`: `3758.1.1` (the default) |
| Secrets in the log | The checkout token and the mnemonic show only as masked. No key, seed or token value appears in this file |

## Timings (UTC, 2026-11-08)

| Event | Time |
|---|---|
| Run created | 09:04:48 |
| Job started | 09:04:52 |
| Live smoke step started | 09:05:01.57 |
| Owner balances read | 09:05:03.86 |
| Safe deployed (receipt) | 09:05:19.03 (about 15 s) |
| Owners and threshold read back | 09:05:22.48 |
| MockUSDC mint, approve | 09:05:41.04, 09:05:55.54 |
| ENS commit (receipt) | 09:06:00.51 |
| Commit-age wait ended (head block time 1794128832, that is 09:07:12) | 09:07:14.10 (about 74 s after the commit receipt; the wait reads block time, not the wall clock) |
| ENS register (receipt) | 09:07:28.96 |
| ENS owner read back | 09:07:29.10 |
| Reality template created, id read from LogNewTemplate | 09:07:39.29 |
| Settings built, isValidSignature checked | 09:07:39.29, 09:07:39.88 |
| Sequencer accepted the envelope | 09:07:41.35 |
| Hub served the space (first read) | 09:07:41.61, about 0.26 s after the sequencer receipt; the 3-minute polling budget was not needed |
| SMOKE PASS | 09:07:41.61 |
| Live step finished | 09:07:42 |
| Job finished | 09:07:45 (2 min 53 s of the 30-minute timeout) |

No step retried, no step warned, and nothing came near a timeout.

## Accounts and the Safe (read back from the chain by the smoke)

| Item | Value |
|---|---|
| Account 0 (owner 0, pays) | `0xc0eE95AE5a54b0AFa511c453459f4d29e22aA4c9`, balance before the run 1010000000000000000 wei (1.01 Sepolia ETH) |
| Account 1 (owner 1, signs only) | `0xE6F18F6d6cB38a502e483e327eABA98c2195b67f`, balance before the run 0 wei |
| Safe | `0x104c533758151051f35c8E59B05AC4707516f0Bd` (Safe 1.4.1 L2 singleton through the 1.4.1 proxy factory) |
| getOwners | `0xc0eE95AE5a54b0AFa511c453459f4d29e22aA4c9`, `0xE6F18F6d6cB38a502e483e327eABA98c2195b67f` (two distinct addresses) |
| getThreshold | threshold 2 |

## ENS

| Item | Value |
|---|---|
| Name | `ln-smoke-125b65.eth` |
| Owner read back after register | `0x104c533758151051f35c8E59B05AC4707516f0Bd` (the Safe, set by the register call itself) |
| Registrar | ENSv2 Sepolia registrar `0xf633e7fc17e2bbe0d0965d18ec1821dcb754a3d3`, paid in MockUSDC `0x240b0316df57887dbbe58b586508b19e633a14aa` (open mint) |

## Transactions (account 0 sent every one)

| Step | Transaction hash | Blockscout |
|---|---|---|
| Safe deploy | `0xa854e318a8a083006835fc8db5b90765d41433d1af29bf99b933286426afc019` | https://eth-sepolia.blockscout.com/tx/0xa854e318a8a083006835fc8db5b90765d41433d1af29bf99b933286426afc019 |
| MockUSDC mint | `0x94bc60d008845c929451b08491171fcdfcc396d5164e761cc5567c785b576e28` | https://eth-sepolia.blockscout.com/tx/0x94bc60d008845c929451b08491171fcdfcc396d5164e761cc5567c785b576e28 |
| MockUSDC approve | `0x3f68c9ca181b12673102aa4964487f0086e7fdfca3efa43d7c6877d7b6bb9822` | https://eth-sepolia.blockscout.com/tx/0x3f68c9ca181b12673102aa4964487f0086e7fdfca3efa43d7c6877d7b6bb9822 |
| ENS commit | `0x5cddb3da08290c83ae3f42812fb4f15b075dc9b8ca3003b11aad80e9464c8add` | https://eth-sepolia.blockscout.com/tx/0x5cddb3da08290c83ae3f42812fb4f15b075dc9b8ca3003b11aad80e9464c8add |
| ENS register | `0x0f0758f92a2079ce77c033d9bdfb2b5cde854456afdb0f9be8744e44aecbac71` | https://eth-sepolia.blockscout.com/tx/0x0f0758f92a2079ce77c033d9bdfb2b5cde854456afdb0f9be8744e44aecbac71 |
| Reality createTemplate | `0x4c279c7ff1ae0f807e9731d3219630b3b8fb2699c69ff743cdc892be1b691986` | https://eth-sepolia.blockscout.com/tx/0x4c279c7ff1ae0f807e9731d3219630b3b8fb2699c69ff743cdc892be1b691986 |

The links follow the registry's explorer pattern `https://eth-sepolia.blockscout.com/tx/{hash}`.

## Reality template

Reality template id on Ethereum Sepolia: 130

The template is the Zodiac default template (byte for byte the upstream `defaultTemplate.json`, checked by the orchestrator in review round 1), created on Reality 3.0 at `0xaf33DcB6E8c5c4D9dDF579f53031b514d19449CA`. The id was read from the LogNewTemplate event of the createTemplate transaction above. Plan 25-11 writes this value into localnodes_web3's ethereum_sepolia third-party settings as `reality_template_id`.

## Settings and signatures

| Item | Value |
|---|---|
| Strategy | `hats-protocol-hat-id`, hat `3758.1.1`, Hats `0x3bc1A0Ad72417f2d411118085256fC53CBdDd137`, network 11155111 |
| Proposal validation | `basic`, minScore 1, the same hats strategy |
| Voting | quorum 1, period 600 |
| safeSnap realityAddress | `0xa2894eBadAB77B6c21fC5792d4f58fc531D9e9a0`, the Reality module address predicted from the Zodiac module proxy factory `0x000000000000aDdB49795b0f9bA5BC298cDda236` for this Safe (no module was deployed) |
| Treasury, symbol | "Group fund" at the Safe on 11155111; symbol VOTE |
| Signatures | both owners signed the SafeMessage; the signatures were sorted by owner and concatenated |
| isValidSignature | `0x1626ba7e` (EIP-1271 magic value), checked before the POST |

## Sequencer receipt

| Item | Value |
|---|---|
| Endpoint | `https://testnet.seq.snapshot.org/` |
| Receipt id | `0xb048a15482a5a225361bcf996971dc25935d4e1f2dbeb767bd43ba87f3054798` |
| IPFS | `bafkreie5vyrmyftsinmk4kiohfsgtu5f5oevhhpame2h3sgvdxmahyypa4` |
| Relayer | not readable in the log: smoke.mjs printed the receipt's relayer object as `[object Object]` (a print bug only; the receipt was accepted) |

## Hub space record

In the run, the smoke's hub read-back compared the space with the signed settings (strategies with params, validation, quorum, period, the full safeSnap safes list, members, onlyMembers, treasuries, symbol, empty admins and moderators) and printed `STEP hub-space-verified the hub serves the signed settings`.

A fresh read made from desktop-dev at 2026-11-08T09:13:04Z (`POST https://testnet.hub.snapshot.org/graphql`, query `space(id: "ln-smoke-125b65.eth")`) returns the same record:

```json
{
  "id": "ln-smoke-125b65.eth",
  "network": "11155111",
  "admins": [],
  "moderators": [],
  "members": [],
  "strategies": [
    {
      "name": "hats-protocol-hat-id",
      "network": "11155111",
      "params": {
        "hatId": "3758.1.1",
        "address": "0x3bc1A0Ad72417f2d411118085256fC53CBdDd137"
      }
    }
  ],
  "validation": {
    "name": "basic",
    "params": {
      "minScore": 1,
      "strategies": [
        {
          "name": "hats-protocol-hat-id",
          "params": {
            "hatId": "3758.1.1",
            "address": "0x3bc1A0Ad72417f2d411118085256fC53CBdDd137"
          },
          "network": "11155111"
        }
      ]
    }
  },
  "voting": {
    "quorum": 1,
    "period": 600
  },
  "plugins": {
    "safeSnap": {
      "safes": [
        {
          "network": "11155111",
          "realityAddress": "0xa2894eBadAB77B6c21fC5792d4f58fc531D9e9a0"
        }
      ]
    }
  },
  "treasuries": [
    {
      "name": "Group fund",
      "address": "0x104c533758151051f35c8E59B05AC4707516f0Bd",
      "network": "11155111"
    }
  ],
  "filters": {
    "onlyMembers": false
  },
  "symbol": "VOTE"
}
```

network 11155111, admins [], moderators [], members [].

## Notes from the log

- The only "warning" text in the log is git's `init.defaultBranch` hint during checkout, which is noise.
- The sequencer STEP line prints `relayer [object Object]`. It is a formatting bug in smoke.mjs, not a failure; a later change can print the relayer field as JSON.
- The smoke's hub poll loop still ignores GraphQL `errors` (known since review round 3). It did not matter here: the first read answered.
