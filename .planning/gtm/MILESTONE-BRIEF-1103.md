# Next task (Tom, 2026-11-03): plan a 30-day LocalNodes milestone, gated rung by rung

Using .planning/ and your GTM docs in .planning/gtm/ (especially DEMO-AUDIT.md), plan a 30-day milestone in GSD phases:

(1) Safe group OS for one real community: ship Phase 19 SIWE hardening with EIP-4361 test vectors and a written threat model for siwe_login, safe_smart_accounts and group_treasury; real Safe balances; AI answers with citations over the group's own docs; a document importer (your audit says there is none); a demo that runs end to end. Include getting production off March code and the 503 instances (Boulder, Portland, app.localnodes.xyz) diagnosed — plan it, don't restart or deploy anything without Tom's OK.
(2) Make each node a standard DAO: publish an ERC-4824 daoURI (members, proposals, activities), Safe as treasury, Snapshot/Zodiac governance, EAS attestations for contributions. No new protocols; conform to existing standards (verify each standard's current spec from primary sources before planning against it).
(3) Only if (1) and (2) pass: a two-node federation design (shared knowledge with cited cross-node answers, cross-node proposal funding), as a spec, not code.

Also: check the governance design against Elinor Ostrom's 8 commons design principles as a pass/fail table. Keep scope to the smallest complete change at each rung.

Outside judges, and what counts as a pass: the SIWE replay test fails before the fix and passes after; an external ERC-4824 indexer reads a node's daoURI; one real proposal passes and executes on Sepolia through the Safe; one organizer who isn't Tom completes onboarding unassisted. A rung isn't done until its judge passes.

Output: the milestone in GSD form (ROADMAP/phases as your GSD workflow expects) plus a one-page .planning/gtm/MILESTONE-SUMMARY.md in plain words: phases, order, rough days each, what's on the critical path, and what needs Tom (decisions, logins, money). Plan only this round; don't start building. Don't contact anyone or change production.
