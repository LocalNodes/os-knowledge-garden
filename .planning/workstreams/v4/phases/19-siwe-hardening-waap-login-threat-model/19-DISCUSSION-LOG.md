# Phase 19: SIWE Hardening, WaaP Login & Threat Model - Discussion Log

> **Audit trail only.** Do not use as input to planning, research, or execution agents.
> Decisions are captured in CONTEXT.md — this log preserves the alternatives considered.

**Date:** 2026-11-03
**Phase:** 19-siwe-hardening-waap-login-threat-model
**Areas discussed:** siwe_login code home, WaaP connector home & SDK, WaaP sign-in UX & accounts, Threat model ownership

---

## siwe_login code home

Tom's opening note: all the modules are his drupal.org projects that started as custom modules. Could they run in `/custom` and push releases to drupal.org, or is there a better approach? He then asked to check Drupal best practice.

| Option | Description | Selected |
|--------|-------------|----------|
| drupal.org + path repo | Gitignored drupal.org clones symlinked via composer path repo; composer.lock pins | ✓ |
| Git submodules in /custom | Submodules of drupal.org repos; CI checks out submodules | |
| Plain copy in /custom | Commit here, sync via git subtree push | |

**User's choice:** drupal.org + path repo (after Claude reviewed Drupalize.Me, DrupalEasy and the joachim-n plugin: the community norm is path repo + clone, not submodules)

| Option | Description | Selected |
|--------|-------------|----------|
| Tag a beta5 release | Ship the fix to all beta4 users; stable pin | ✓ |
| 1.0.x-dev locked to SHA | Faster, no release ceremony | |
| Dev now, tag at phase end | Hybrid | |

| Option | Description | Selected |
|--------|-------------|----------|
| Tests in siwe_login upstream | Fixtures + Unit/Kernel tests ship with the module | ✓ |
| Tests in fresh3 localnodes_web3 | Easy DDEV runs, tests from outside | |

| Option | Description | Selected |
|--------|-------------|----------|
| Separate commit + saved log | git order proves red-then-green | ✓ |
| Log in SUMMARY only | Lighter | |

| Option | Description | Selected |
|--------|-------------|----------|
| Checkpoint for me | Tom reviews, pushes and tags | |
| Executor pushes, I tag | Split | |
| Fully autonomous | Agent pushes and tags | ✓ |

| Option | Description | Selected |
|--------|-------------|----------|
| You decide | Planner picks the path-repo mechanics | |
| joachim-n plugin | drupal-project-contrib-development | ✓ |
| Manual path repo | Clone into ./repos/, local path repo | |

---

## WaaP connector home & SDK

| Option | Description | Selected |
|--------|-------------|----------|
| siwe_login submodule | siwe_login/modules/siwe_login_waap, JS connector only | ✓ (leaning; Claude confirmed) |
| localnodes_waap in fresh3 | Site-specific | |
| Rebuild waap_login sandbox | Overlaps deferred WAAP-F2 | |

**Notes:** "leaning towards siwe_login submodule but feel free to rebuild the waap_login sandbox if it makes more sense". Claude kept the submodule because the sandbox work is WAAP-F2.

| Option | Description | Selected |
|--------|-------------|----------|
| Bundled via npm | Committed js/dist bundle | |
| CDN + SRI pinned | External library with integrity hash | ✓ (via drupal.org policy) |
| You decide | Researcher checks distribution | |

**Notes:** "might be answered by drupal best practices but if not then you decide". drupal.org's third-party-library policy points to an external pinned library with SRI; the researcher verifies.

---

## WaaP sign-in UX & accounts

| Option | Description | Selected |
|--------|-------------|----------|
| One button, WaaP modal | Single path, no jargon | ✓ |
| Two buttons | Separate SIWE and email | |

Email clash, first ask: Tom noted that Drupal doesn't allow duplicate emails and asked how best to handle it. Follow-up:

| Option | Description | Selected |
|--------|-------------|----------|
| Link after email proof | siwe_login verification email; link proves ownership, then attach | ✓ |
| Block with a message | Log in with password, link wallet in settings | |
| Account without email | No clash, duplicate person | |

| Option | Description | Selected |
|--------|-------------|----------|
| Keep siwe_login setting | Same require_email_verification for WaaP | ✓ |
| Skip for WaaP | Trust WaaP's email | |

---

## Threat model ownership

| Option | Description | Selected |
|--------|-------------|----------|
| Tom by name + date | "Accepted by: Tom Cox, date" | ✓ |
| Tom + named reviewer | Co-sign | |

| Option | Description | Selected |
|--------|-------------|----------|
| Security section + public URL | README summary + link to public GitHub | ✓ |
| Ship a copy per module | SECURITY.md per module | |
| localnodes_web3 README only | Misses SEC-01 wording | |

| Option | Description | Selected |
|--------|-------------|----------|
| Accepted risk, revisit later | Safe sigs not verified server-side | ✓ |
| Mitigation required | Flag for a later build | |

---

## Claude's Discretion

- Connector placement (confirmed siwe_login submodule)
- SDK loading fallback if policy and distribution don't settle it
- Per-instance expected URI/chainId config; smart-contract-wallet detection and RPC-down message

## Deferred Ideas

- WAAP-F2 sandbox fix or retire
- Path-repo workflow for safe_smart_accounts/group_treasury in phases 22/23
- Server-side Safe signature verification (Safe phases)
