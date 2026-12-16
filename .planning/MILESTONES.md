# Milestones

## v1.0 AI Knowledge Gardens (Shipped: 2026-03-02)

**Phases completed:** 11 phases, 32 plans, 3 tasks

**Key accomplishments:**
- AI-powered knowledge garden with Gemini (chat + embeddings) and Qdrant vector DB
- Full content indexing pipeline (posts, comments, files) with Group metadata
- Permission-aware retrieval with pre-filter + post-filter defense-in-depth
- Natural language Q&A with RAG pipeline and citation links
- Hybrid search combining Solr keywords + Qdrant vector similarity
- Three live demo instances deployed (Cascadia, Boulder, Portland bioregional communities)
- Production config management with 12-factor settings.php and drush deploy

**Timeline:** 8 days (2026-02-23 → 2026-03-02)
**Stats:** 245 commits, 1771 files changed, 345k+ lines
**Requirements:** 40/40 satisfied (AI 5, IDX 6, PERM 5, QA 5, SRCH 4, UI 5, DEPLOY 4, CFG 6)

---

## v2.0 LocalNodes-as-a-Service (PAUSED at 82%: 2026-03-04)

Self-service onboarding frontend (Nuxt 4 on Vercel + Stripe Checkout + Upstash Redis + Resend) where community organizers provision their own knowledge garden. **Paused — resumable.**

**Progress:** Phases 12–16 done (4 of 6 phases; 9 of 11 plans). Remaining: Phase 16-03 (notification UI) + Phase 17.
**Why paused:** Project pivoted to config-management rework (no-cim), the opt-in web3 submodule, and per-worktree DDEV provisioning hooks, then to the v3.0 web3 milestone.
**Code:** Nuxt 4 app in sibling repo `localnodes-onboarding/` (separate from the Drupal codebase).

---

---

## v3.0 Web3 Treasury & Identity (CLOSED PARTIAL: 2026-11-03)

**Shipped:** Phase 18 Dependency Hygiene & Consolidation (3/3 plans, 2026-05-31). DEPS-01, DEPS-03 and DEPS-04 were satisfied; DEPS-02 is still waiting on the upstream web3p-free siwe_login release.
**Not started, superseded by v4.0:** Phases 19-25. SIWE hardening, the RPC client and balances carry into v4.0 Phases 19 and 21. ENS, the drift UI and in-app Safe signing are deferred.
**Why closed:** The 2026-11-03 go-to-market brief re-scoped the web3 work into a gated 30-day ladder (Safe group OS → standard DAO → federation spec).
**Archive:** `.planning/milestones/v3.0-ROADMAP.md`, `v3.0-REQUIREMENTS.md`, `v3.0-phases/`, `.planning/research/v3.0/`

---

## v4.0 Safe Group OS → Standard DAO (IN PROGRESS: started 2026-11-03)

Phases 19-30, three gated rungs. See `.planning/workstreams/v4/ROADMAP.md` and `.planning/gtm/MILESTONE-SUMMARY.md`.

