---
title: Export by signature — launch-gate items from the independent read
created: 2026-11-11
gate: launch
---

From the independent source read of the export-by-signature change (`2f91abcd`) and the sign-in module's signer API (`e111c65`). None blocks a pilot; each must be closed or ruled before a real community's owner uses export.

1. **A session can set up its own export credential.** An owner with no password and no recorded address: whoever holds that session (for example from an emailed sign-in link) can attach their own address at the connect route, and then sign exports. Core's password-reset form gives the same person the same power today, so this is not new, but it defeats "a session alone never confirms" for that one case. Fix direction: refuse an export proof from an address attached during the current session, or within a waiting period, and mail the owner when an address is attached. The attach-a-wallet plan (Job 44) must carry this.
2. **Failure counter keyed by user id only.** Someone holding the owner's session can keep the owner locked out of export while they hold it (five an hour, rolling). Add a second key or an owner mail on lockout.
3. **`available()` asks the chain to classify the address on every render** of the export screen, outside any try. A slow or failing RPC slows or breaks the page; cache the answer and catch the failure. An EIP-7702-delegated account is classified as a contract and gets only the help path.
4. **Signer API: methods not on the checked list pass through** (`wallet_sendCalls`, `eth_sendUserOperation`). A caller that uses the returned provider for a batched payment after the member switches accounts would send from the new account. Add them before any module uses batched calls.
5. **Signer API: `signMessage` returns the expected address, not the recovered one.** Every caller must verify on the server (export does). Say so in each caller's review.
