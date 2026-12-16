---
source_url: "file:///home/dev/Code/localnodes/fresh3-sol1/repos/"
title: "Consensus payment source audit of supplied module copies"
ingested: 2026-11-11
sha256: 831941deed9759dfbe61789bf9378070c04c7387a60db7ce5d230f8ef70c82b1
fetch_note: "Local source inspection after codegraph lookup; ignored copies absent from code index. Exact file hashes below; revisions of these non-Git read copies were not supplied."
---
Read 2026-11-11. This is a source audit of supplied read copies, not a declaration of LocalNodes policy or a running-stack verification. Paths are relative to this checkout. No module was edited.

- `repos/safe_governance/src/Service/PassRule.php:87–112`: closed/final, enough aggregate votes, For greater than Against; ties do not pass.
- `repos/safe_governance/src/Snapshot/SettingsBuilder.php:89–108,153–159`: requires quorum >=1 and period >=1, builds basic voting.
- `repos/safe_governance/src/Service/ProposalBuilder.php:54,214–222`: fixed For/Against/Abstain choices, basic proposal with start/end and a snapshot.
- `repos/safe_governance/src/Service/ExecutionPipeline.php:291–305,396–448`: PHP pass rule before reporting, final Reality yes/cooldown/balance before execution.
- `repos/safe_governance/src/Service/WrongAnswerCheck.php:327–333`: independently expects no when the PHP rule does not pass.
- `repos/gas-sponsor-relayer/src/passRule.js:10–18`: independently checks closed/final, quorum and For > Against.
- `repos/gas-sponsor-relayer/src/answer.js:90–139`: reads the hub itself, applies pass rule, checks three-score shape, binds Safe/space/module/transaction hash, returns yes/no/invalid.
- `repos/gas-sponsor-relayer/src/watcher.js:120–128`: watcher calls that same answerer to assess a question, including independently submitted questions.
- `repos/gas-sponsor-relayer/src/sends/reality.js:126–145,149–180,207–220`: sponsor gates question creation with answerer, computes its own answer, checks finalized yes/cooldown for execution. Anyone may call the underlying contract functions; these HTTP gates are not contract authorization.
- `repos/safe_governance/src/Service/SetupPlanner.php:214–236`: module initializer binds owner/avatar/target to Safe, registry template_id, oracle, timeout, cooldown, expiration and bond; enables module on Safe. No consensus veto registry or Delay/ Roles modifier is configured by this setup.
- `repos/safe_governance/src/Service/HostPowerCheck.php:392–406`: checks module owner/avatar/target, not an enforceable consensus block on every Safe execution route.

Actual on-chain template text, deployments, complete enabled-module/guard configuration, live hub behavior with zero votes and gas-free veto functionality were not verified. Job 3's compatible-source warning remains: imported SSA ReceiptVerifier/SafeReaderInterface are absent from that supplied module copy. No claim that these copies run together. The future design/estimates in the query are analysis, not existing functionality.

Source file SHA-256 at inspection:

- `repos/gas-sponsor-relayer/src/answer.js`: `ccf9102471cd800691ae48134b8a6c7288a4ecc800a510425e3ead9f56ff0d9e`
- `repos/gas-sponsor-relayer/src/passRule.js`: `18965d660ab608de5c779d690ca6ee808109cb89cfc413f37bb84b3a39aeaab4`
- `repos/gas-sponsor-relayer/src/sends/reality.js`: `d34903fd407549453fe411b59a9591869a2c42da6cf3594ae6eb413d2499b973`
- `repos/gas-sponsor-relayer/src/watcher.js`: `6e305cea9f4dcdf6ff58b5f5c2d45be6924cc6361da36646cb2c66d4fad25b99`
- `repos/safe_governance/src/Service/ExecutionPipeline.php`: `7b3f1a81b363447d69ad91c613559cd2797119bf9b59b2b2fb8a6af8806a1d4f`
- `repos/safe_governance/src/Service/HostPowerCheck.php`: `faaf2bf4a7b5ae12615c70efbd563c62c24626c08cd177a04711605022cc23f5`
- `repos/safe_governance/src/Service/PassRule.php`: `67a79b72696a6f80fdfcd1dfdd4672e35c3476eee1aaac2dc7d38231c952d672`
- `repos/safe_governance/src/Service/ProposalBuilder.php`: `40339a25647569f18728022bfdb01834d55f816d380beb6d02f1680d04bdc6d3`
- `repos/safe_governance/src/Service/SetupPlanner.php`: `d87795bdc1fa212f36a6f03d8eee54eedc97626d1a4ffdc7e09a5000ca6093c4`
- `repos/safe_governance/src/Service/WrongAnswerCheck.php`: `faebc045df7789947dbae33d8a0c343e8ef26637a2735a0be87b666d6e761196`
- `repos/safe_governance/src/Snapshot/SettingsBuilder.php`: `dce0b340fec7aa3db9287a911ba2060adea4e630aa7d1955efb71fc198319acb`
