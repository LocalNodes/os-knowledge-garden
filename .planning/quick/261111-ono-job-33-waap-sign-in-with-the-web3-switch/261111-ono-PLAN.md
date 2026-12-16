---
phase: quick
plan: 1
type: execute
autonomous: true
files_modified:
  - html/modules/custom/localnodes_platform/modules/localnodes_web3/localnodes_web3.info.yml
  - html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Unit/ModuleDependenciesTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/WaapWithWeb3Test.php
  - docs/SELF-HOST.md
---

# Job 33: WaaP with the web3 switch

2026-11-11. Branch feat/waap-with-web3 from fetched hub main f945812b. GSD quick --validate inline adapter; no subagents or STATE.md changes. Only this dependency/default integration and operator paragraph are authorized. Member copy and contrib source stay unchanged.

1. Read the locked beta9 connector and existing settings overrides. Record exact defaults, required/optional project ID, empty environment behavior, domain registration uncertainty, and unchanged upstream member wording. Official provider documentation supplements the pinned module source; unconfirmed hosted behavior stays UNVERIFIED.
2. Tests first: extend the exact dependency pin and add a focused regression. Record the missing-dependency failures before changing product YAML. Add a platform kernel case checking Drupal's actual dependency graph, real connector/parent installation and parent-placed block rendering, SDK settings, and retained password controls. Full Open Social installation is not a kernel fixture; staging covers the complete fresh install. Keep that limit explicit.
3. Add siwe_login:siwe_login_waap to localnodes_web3 dependencies. Reuse upstream defaults (staging, email/social with Google, one Sign in button, project ID empty). No copied SDK graph or global override, no hook_update, entrypoint/config-set/lock changes. Document WEB3_ENABLED in step 2, production environment selection and optional browser-wallet project ID. List member wording requiring later review in private notes.
4. Run local web3 units, syntax and whitespace. Kernel through platform-kernel runner; queue platform-unit as regression. Commit only the four owned public paths and these private GSD artifacts as one commit with required identity/footer. Post Job 33 READY with answers and requests; leave source fixed for runner and Claude/staging review.

<verify><automated>php vendor/bin/phpunit -c html/core/phpunit.xml.dist html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Unit</automated></verify>
<verify><automated>php -l html/modules/custom/localnodes_platform/tests/src/Kernel/WaapWithWeb3Test.php</automated></verify>
<verify><automated>git diff --check -- docs/SELF-HOST.md html/modules/custom/localnodes_platform</automated></verify>
