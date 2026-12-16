---
status: human_needed
---

# Job 40 verification

2026-11-11. Inline build evidence, not independent review.

- Tests first: initial helper cases fail on missing implementation. Focused final units exercise private/symlink confinement, shared pause cleanup, safe logs, real Twig structure for six states, and disk bounds. Full local platform units: 439 tests / 5365 assertions, pass.
- Worker contract: 22 checks pass, including dedicated consumer frequency, suppression of command output, pause handling and no inherited worker-lock descriptor. Shell syntax passes. No Docker test was run.
- Contrast gate: PASS (348 OK, 5 EXCLUDED); export stylesheet is registered with documented real template partners. PHP syntax and scoped whitespace pass.
- New/extended kernel and mail-capture tests are written and syntax-checked. Runtime requires the external platform-kernel runner; no local PDO driver is available. Request full platform-unit and platform-kernel at the committed fixed head and post numeric receipts.
- Current-password validation clears the password from values/input. No code or field holds a reusable proof. Only the recorded active site-manager owner with permission can mutate or download. Missing/blocked owner explanation has no export control. Real HTTP CSRF/session, HEAD/range/cache behavior and browser visual parity remain hosted checks.
- No member data/filenames/links are intentionally logged; fixed worker failures and scoped mail-transport filtering cover the newly used error paths. Raw actual SMTP behavior remains UNVERIFIED.
- Shared backup in-flight drain finding remains assigned to the backup lane. Hosted proof steps 1/2/5, render/comprehension and external Claude review are owed. No deployment or migration claims.


## Build corrections before the restarted runner

2026-11-11. Initial external platform-unit passed 439 / 5365. Initial kernel request 20261112T033654Z ended with host exit 137 at its runner session limit after thirteen minutes; **no test result**, neither pass nor failure. Superseded by new requests at the correction commit.

An empty private path now refuses explicitly, so PHP cannot interpret it as the current working directory. The added unit first failed against the original guard when cwd was outside the web root, then passes. Page and ready-mail dates explicitly use system.date timezone.default (UTC fallback), with a kernel case that forces PHP UTC but expects the configured America/Denver display. Current full local platform units: **OK (440 tests, 5366 assertions)**. Changed PHP syntax and whitespace pass. No other product change. The orchestrator has restarted the runner for about 110 minutes and requested fresh unit/kernel receipts at the corrected fixed head.


## First completed kernel receipt and fixture corrections

2026-11-11. Corrected-head platform-unit request 20261112T035351Z passed **440 / 5366**, exit 0, 11.490s. Completed kernel request 20261112T035352Z: **exit 2, 321 tests / 6588 assertions, one error and two failures**, 09:19.519. All three are new fixtures, not an accepted passing receipt.

LibraryWriterTest inherits the import fixture without the platform service; its new case now instantiates LibraryWriter like the existing helper. Drupal preserves an existing password if it is cleared, so the passwordless case now creates an account with no password and asserts that precondition. The mail fixture's example.org address was intentionally dropped by ReservedRecipientFilter before the capture transport; it now uses the same mail.localnodes.xyz fixture domain as existing email tests. An initial progress message misidentified null as a production success-return problem; source tracing corrected this. Normal sends return true; deliberate reserved-recipient skips return null. **Production success handling is unchanged.** These three fixture corrections require a new fixed-head full kernel run. No product source change.


## Completed fixture-corrected run and final authority/stream checks

2026-11-11. At 9a801160, request 20261112T040634Z platform-unit **exit 0, OK (440 tests, 5366 assertions)**, 11.734s; request 20261112T040635Z platform-kernel **exit 0, OK (321 tests, 6612 assertions)**, 09:23.326. These close all three fixture errors.

A further first-written five-case permission unit was red in two rows: core uid-1/admin hasPermission() is not an explicit grant. ExportAccess now re-reads current role configuration and requires an explicit permission in addition to that API, owner record and sitemanager role. Administrator roles expose no explicit permission list. A named uid-1 owner meeting all explicit criteria remains allowed; the automatic bypass alone is refused. Real kernel cases cover both privileged owner types and revocation. The role reset also prevents long consumers from trusting stale role configuration after external revocation. The five focused cases pass.

Download streaming opens its descriptor during authorization, derives length from fstat and uses a fixed attachment name. The previous BinaryFileResponse delayed opening until sendContent(); deleting first produces a path-bearing fopen warning (captured in a standalone synthetic reproduction). A prepared open stream now finishes after expiry cleanup, with no second path open. Missing files return no response; I/O errors never become a path-bearing error body or log. Two pure-filesystem units pass seven assertions; the real lifecycle kernel case now also streams its authorized response after cleanup. Transfers are full password-confirmed POST responses; no bearer URL or automatic resume control was added.

Full local platform units after these narrow changes: **OK (447 tests, 5378 assertions)**. Changed PHP syntax and whitespace pass. Fresh full unit/kernel requests are needed at this final fixed head; the earlier 321-test green is parent evidence, not a substitute for that receipt. No further UI/snapshot scope changes.
