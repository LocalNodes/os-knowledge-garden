priority: P3 | cluster: join
created: 2026-11-30
title: Accepting the rules saves the current revision, which can be newer than the one the member read
source: the phase gate's Codex reads of ref 17b1de8d4278db27413e21c0886bb36bb4a5729c (.chief-reviews/61-codex-first-pass.md and 61-codex-second-pass.md); both passes rate it LOW with the word "unlikely"; from reading, not run.

What happens: the accept form carries the id of the revision the member read in a hidden field and checks it in validation, but `submitForm()` in `html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php` (line 151) loads the group's current revision again and records the acceptance for that one. If an organiser publishes new rules between the member's page load and the member's submit, the member is recorded as having accepted the new rules they did not see. It needs an organiser's publish and a member's submit within the same short window, which both passes call unlikely on a pilot site of a few dozen people.

To close: load the revision the form carries, accept that revision, and when it is no longer the current one show the member the new rules instead of saving. Add a test that publishes between the build and the submit.

Reviewer's rating: LOW, "unlikely" (first pass and second pass), kept.

Resolved 2026-12-07 by three bounded quick tasks on the accept form only (261206-vpp, 261207-0xk, 261207-5i6):

- The submit accepts exactly the revision the form carries, and only while it is current. A newer revision published while the member reads is never recorded. The member sees "The rules changed while you were reading. Please read the new rules." and is sent back to the rules page.
- The carried revision is bound to the member's session, group and the revision the page showed, by a token from core's token service, checked against the value the browser posted. A refused form carries only the revision its own page shows.
- Carry-forward regression: html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php, named case testNewerRulesPublishedBeforeSubmitRecordNothing, with the binding cases in the same file. All of them are deterministic and use no clock.
- Final run on the exact reviewed code 0577ebe3d8ccb2243f5fe4e49cda6d4a48dcc00b: `bash scripts/test/php.sh` over the group_agreements Kernel folder plus the Functional AcceptRulesFlowTest, AcceptErrorTest, ChangedRulesPromptTest, WelcomeAfterAcceptTest, JoinRedirectTest and HiddenGroupRulesTest. Exit 0: 24 units, 57 tests, 2615 assertions, 0 failures, errors or skips. JUnit sha256 20e29985...a536b, log sha256 05b0c6f0...c9d6.
- Evidence with red, green and mutant runs for each round: lead-handoff/evidence/quick-261206-vpp-rules-read-revision/.
- Left as it is (a LOW that was already there): RulesRepository::accept() checks the current revision and then saves. A publish that overlaps a save can therefore leave a history row for the revision the member was shown. No path records a newer revision the member did not see.

The original observation and the gate's ratings above are kept unchanged.
