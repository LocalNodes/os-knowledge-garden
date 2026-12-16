---
phase: quick-261206-vpp
plan: 01
type: execute
wave: 1
depends_on: []
files_modified:
  - html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php
  - html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php
autonomous: true
requirements:
  - quick-261206-vpp

estimate:
  tokens: 65000
  raw_tokens: 65000
  tasks: 2
  confidence: low

must_haves:
  truths:
    - "A member whose accept form carries revision A, and whose submit passed the form's checks, gets no acceptance saved when the group publishes revision B before the submit runs: no row for B, no row for A. The member sees exactly 'The rules changed while you were reading. Please read the new rules.' and is sent to the group's rules page (route group_agreements.rules, the form's group). That page already shows the current revision with its own accept form; this is existing controller behaviour, not changed or tested here"
    - "With no publish in between, the submit records exactly one acceptance for that member, of revision A in A's group, announces 'You accepted <strong>A's name</strong>.' and sends the member to the group's rules page"
    - "The submit never accepts a revision of another group or a revision that does not exist, whatever the hidden rules_id holds: nothing is saved in any group and 'Your acceptance could not be saved.' is shown"
    - "submitForm() passes RulesRepository::accept() only the revision loaded from the form's rules_id value, never the result of current(). current() is read only after accept() refused, to choose which refusal words to show"
    - "validateForm(), accept()'s own rules (current user only, member only, current revision only, the duplicate-save handling), the stored acceptance history, routes and who sees what are unchanged. The existing group_agreements Kernel tests and AcceptRulesFlowTest, AcceptErrorTest, ChangedRulesPromptTest and WelcomeAfterAcceptTest pass"
    - "The new Kernel test was red on the code before the fix, because that code recorded B. It was committed as the test commit before the fix commit, and each of the two new guards is shown to fire by its own one-line mutation run"
  artifacts:
    - path: html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php
      provides: "Deterministic Kernel regression: form built for A, checks pass, B published by the test, submit; plus the ordinary submit and the foreign or missing revision"
      contains: "testNewerRulesPublishedBeforeSubmitRecordNothing"
    - path: html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php
      provides: "submitForm() accepts exactly the revision the form carries, only when it belongs to the form's group and accept() takes it; otherwise saves nothing and shows the refusal"
      contains: "group_agreements_rules"
  key_links:
    - from: html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php
      to: html/modules/custom/group_agreements/src/RulesRepository.php
      via: "accept() called with the revision loaded by the rules_id value; its InvalidArgumentException is the only refusal of a stale revision, and current() is read only inside the catch to pick the words"
    - from: html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php
      to: html/modules/custom/group_agreements/group_agreements.routing.yml
      via: "setRedirectUrl(Url::fromRoute('group_agreements.rules', ['group' => group id])) on the changed-rules refusal and on success"
    - from: html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php
      to: html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php
      via: "buildForm(), validateForm(), setValidationComplete(), then submitForm() on one FormState, with the test's own publish between validateForm() and submitForm()"
---

<objective>
Accepting a group's rules must record the exact revision the member read, never a newer one.

The bug: `submitForm()` in html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php reloads the group's current revision and accepts that one. When an organiser publishes between the member's validated submit and the submit handler, the member is recorded as accepting rules they never saw. Source: .planning/todos/pending/2026-11-30-accepting-rules-saves-the-current-revision-not-the-one-the-member-read.md (rated LOW, "unlikely"; this task closes it).

Purpose: an acceptance is a member's consent record. It must name what they actually read.

Output: one new Kernel test, html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php, red on today's code. Then a bounded change to `submitForm()` (plus its two comments and the class doc line) that makes it green. Exactly two code commits: the red test commit, then the fix commit.

Scope fence (from the task description; do not widen):
- This module only. No UI redesign, no broader governance, no organiser-side or voting logic, no hook_update_N(), no config, no routing or permission change.
- Keep: current user only; the form's authorization; the stored acceptance history; accept()'s duplicate-save handling; validateForm() exactly as it is, words and two-line shape included; who sees the form and where; every other flow.
- Do NOT edit any STATE.md or state.json (project rule).
- Code comments and test assertion messages are plain words: no workflow or item ids and no people's names.

Choices made here (discretion, with reasons):
- One authority for "stale": RulesRepository::accept() already refuses a revision that is not current, before it writes anything. submitForm() makes no separate staleness check of its own before calling accept(). When accept() refuses, submitForm() compares the carried revision with current() only to choose the words. A check before accept() would still leave a window between that check and accept(), and a refusal in that window would show the wrong words.
- The submit refusal is a plain messenger error with the same translatable sentence validateForm() uses. It is not the linked-label two-line shape: that shape reads the box's #id and lives on the re-shown form, but here the member is redirected to the rules page, which shows the new revision with a fresh accept form. setErrorByName() is not used in submitForm(): core throws a LogicException once validation is complete (html/core/lib/Drupal/Core/Form/FormState.php line 1117).
- A revision that does not exist or belongs to another group gets the existing "Your acceptance could not be saved." words, with no redirect set, as that refusal behaves today.

Coverage of the task description:
- Load the revision the form carries, refuse it unless it is the form's group's, pass exactly it to accept(): Task 1 (fix), Task 2 (mutation M1).
- When it is no longer current, save nothing, show the existing refusal words, send the member to the rules page: Task 1 (fix), Task 2 (mutation M2).
- One Kernel regression named AcceptReadRevisionTest, publish between validate and submit with no clock or sleep, asserting no acceptance of A or B and the refusal; plus the ordinary case recording exactly A: Task 1.
- Red first on current code (it records B): Task 1, red gate before the fix.
- Run AcceptReadRevisionTest, the existing group_agreements Kernel tests and the four Functional tests with bash scripts/test/php.sh only: Task 1 and Task 2.
- Commit subjects for the test commit and the fix commit: Task 1.
</objective>

<execution_context>
@.claude/gsd-core/workflows/execute-plan.md
@.claude/gsd-core/templates/summary.md
</execution_context>

<context>
@CLAUDE.md
@html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php
@html/modules/custom/group_agreements/src/RulesRepository.php
@html/modules/custom/group_agreements/tests/src/Kernel/AcceptanceRecordTest.php

Facts checked at planning time (HEAD 84aad5ac2):
- RulesRepository::accept(GroupRules $rules, AccountInterface $account), RulesRepository.php line 207. It throws \InvalidArgumentException when the revision's group is gone, when the account is not an authenticated member of that group, or when the revision is not the group's current one. All of these checks come before any write. When the member already accepted the same revision, it returns the stored row.
- RulesRepository::current($group) returns the highest-id revision of the group. publish($group, $publisher, $name, $body, $agreementNote, ?$changeSummary) needs a change line once a revision exists. publish() reads the request time but ordering is by id, so the test needs no clock.
- GroupRules::getGroupId(): ?int. RulesAcceptance::getRulesId() and getGroupId() return int; getOwnerId() is the account.
- RulesPageController::view() (src/Controller/RulesPageController.php line 55) builds the accept form with current($group) on every request, the POST included. So on POST the hidden rules_id value comes from the submitted input, not from the rebuilt default. That is why the value must be what submitForm() trusts, after the group check.
- Kernel analog that reads the messenger and a form's redirect: html/modules/custom/localnodes_import/tests/src/Kernel/ReportProblemTest.php lines 166-169 (array_map('strval', $this->container->get('messenger')->messagesByType('status')), and $state->getRedirect()->getRouteName()).
- FormState::getRedirect() returns the set Url when the state is not programmed, not rebuilding and redirect is not disabled; a plain `new FormState()` meets all three.
- GroupAccessKernelTestBase (html/modules/custom/social_ai_indexing/tests/src/Kernel/GroupAccessKernelTestBase.php) uses UserCreationTrait, so setCurrentUser() and createUser() are available; it also gives $this->siteOwner and anonymous().
- Test runner: bash scripts/test/php.sh <paths>, from the checkout root. Exit 0 means at least one test ran and nothing was red, 1 means red (or crashed, timed out, or nothing ran), 2 means a setup error and nothing ran. The last line of stdout is the merged JUnit report path. In that report each testcase keeps name equal to the method and class equal to the test class, and holds its failure or error child (merge-junit.php line 168 imports the nodes whole).
- `bash scripts/test/php.sh --list` on the Kernel folder lists 4 kernel units at HEAD. This worktree's DDEV project (ln-meetup-setup, approot this checkout) was stopped at planning time.
</context>

<tasks>

<task type="tracer" tdd="true">
  <name>Task 1: Tracer: the member's submit records the revision they read, end to end (red test commit, then the fix commit)</name>
  <files>html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php, html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php</files>
  <read_first>html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php (all), html/modules/custom/group_agreements/src/RulesRepository.php (lines 26-56, 195-245), html/modules/custom/group_agreements/tests/src/Kernel/AcceptanceRecordTest.php (lines 1-175), html/modules/custom/localnodes_import/tests/src/Kernel/ReportProblemTest.php (lines 160-170)</read_first>
  <precondition>This worktree's DDEV project is running. If `ddev describe` shows ln-meetup-setup stopped, run `ddev start` from the checkout root before the first test run. A runner exit of 2 is a setup failure, never the red or the green result.</precondition>
  <behavior>
    - testNewerRulesPublishedBeforeSubmitRecordNothing: form built for A, validateForm() leaves no error, the test publishes B, then submitForm(). The member's accepted rules ids hold neither B nor A, and are empty. The error messages are exactly the changed-rules sentence, there is no status message, and the redirect is group_agreements.rules for the form's group. Red on today's code, on the first assertion, because today's code records B.
    - testOrdinarySubmitRecordsTheRevisionRead: form built for A, checks pass, nothing published, submit. Exactly one row for the member, with rules id A, group id the form's group and owner the member. The status message is exactly "You accepted <strong>{A name}</strong>.", there is no error message, and the redirect is the rules page. Green on today's code and after the fix.
    - testRevisionOfAnotherGroupIsRefused: the member belongs to both groups, and C is current in the other group. The form built for A carries C's id (a forged hidden value), and submitForm() is called directly. No row in any group, and the error messages are exactly "Your acceptance could not be saved.". The same holds for an id that does not exist. Red on today's code, because it records A.
  </behavior>
  <action>
Step 1, the test (red). Create html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php:
- Namespace Drupal\Tests\group_agreements\Kernel. Declare final class AcceptReadRevisionTest extends Drupal\Tests\social_ai_indexing\Kernel\GroupAccessKernelTestBase, with a plain-words class doc and `@group group_agreements`. Set $modules to ['block', 'localnodes_platform', 'group_agreements'].
- setUp(): copy AcceptanceRecordTest::setUp() lines 79-96 as they are (the two entity schemas, the role grants, the localnodes_platform install include with its guarded call, and group_agreements_install(FALSE)). Then create an organiser and a member, both with the verified role. Create two public flexible groups with a makeGroup helper shaped like AcceptanceRecordTest's (organiser as group manager, member added): $group labelled 'Shared care circle' and $otherGroup labelled 'Second care circle'. Use plain ASCII revision names in this file, for example 'Shared care first', 'Shared care second' and 'Second care first', so the status message compares byte for byte.
- Helpers:
  - repository(): returns the group_agreements.repository service.
  - publishFirst(group, name): publish() with no change line. publishLater(group, name): publish() with a change line. Both publish as the organiser.
  - checkedForm(GroupInterface, GroupRules): calls $this->setCurrentUser($this->member). It makes the object with AcceptRulesForm::create($this->container) and a `new FormState()`, then builds with the object's own buildForm([], $state, $group, $rules). It asserts (int) $form['rules_id']['#default_value'] equals the revision's id, with the message 'The form carries the revision the member read'. It sets the values rules_id (that id) and agree (1), and returns [object, form, state].
  - memberRows(): loadByProperties(['uid' => member id]) on group_agreements_acceptance storage, all groups.
  - acceptedRulesIds(): the getRulesId() ints of memberRows(), sorted. Every assertion that is meant to go red compares these ints or arrays of strings, never an entity object, so a red run prints a short failure instead of exporting a whole entity.
  - messages(type): array_map('strval', messenger messagesByType(type)).
- testNewerRulesPublishedBeforeSubmitRecordNothing:
  - Publish A. Get checkedForm for A. Call validateForm($form, $state) and assert $state->getErrors() is [] with the message 'The form for the current revision passes its checks'. Call $state->setValidationComplete() as core's validator does. Clear the messenger with deleteAll().
  - Publish B with publishLater, as the test's own step between the checks and the submit. Call submitForm($form, $state).
  - Assert in this order:
    1. assertNotContains((int) B's id, acceptedRulesIds()), with the exact message 'Nothing is recorded for rules the member never read'.
    2. assertNotContains((int) A's id, acceptedRulesIds()), with the message 'Nothing is recorded for rules that are no longer current'.
    3. acceptedRulesIds() is [].
    4. messages('error') is exactly ['The rules changed while you were reading. Please read the new rules.'], with the exact message 'The member is told the rules changed while reading'.
    5. messages('status') is [].
    6. $state->getRedirect() is an instance of Drupal\Core\Url, its route name is group_agreements.rules, and (int) its 'group' route parameter is the group's id.
- testOrdinarySubmitRecordsTheRevisionRead: same set-up with no publish between validateForm() and submitForm(). Assert:
  1. acceptedRulesIds() is exactly [(int) A's id]. Then the one row from memberRows() has getGroupId() equal to the group's id and (int) getOwnerId() equal to the member's id.
  2. messages('error') is [].
  3. messages('status') is exactly ['You accepted <strong>' . A's name . '</strong>.'].
  4. The redirect is the same as in the first test.
- testRevisionOfAnotherGroupIsRefused:
  - Publish A in $group and C in $otherGroup. Get checkedForm for ($group, A), then overwrite the rules_id value with C's id. Add a comment: validateForm() already refuses this value, so the test calls submitForm() directly to check the submit's own guard.
  - setValidationComplete(), deleteAll(), submitForm().
  - Assert acceptedRulesIds() is [], with the exact message 'A revision of another group is never accepted through this form'. Assert messages('error') is exactly ['Your acceptance could not be saved.'] and messages('status') is [].
  - Then deleteAll(), set rules_id to the highest of A's and C's ids plus 1000, and submitForm() again. Assert acceptedRulesIds() is [], with the message 'A revision that does not exist is never accepted', and the same single error sentence.
- No sleep, no clock, no time mocking anywhere. Ordering comes from the test's own publish call.

Run only the new file and check the red shape with the Task 1 red gate in acceptance_criteria. It must exit 1, with both red methods failing on their pinned messages as failures (not errors) and the ordinary method passing. If the shape differs, fix the test (not the form) until it matches. Commit only the test file with the subject `test(quick-261206-vpp): accepting the rules records the revision the member read`. <!-- planner-discipline-allow: 261206 -->

Step 2, the fix (green). In html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php, change submitForm() only, plus the class doc line and the comment above $form['rules_id'] so they say what the code now does:
- Keep the first early return: no group, or the box not ticked, saves nothing.
- Load the carried revision: (int) of $form_state->getValue('rules_id') through $this->entityTypeManager->getStorage('group_agreements_rules')->load(). When the result is not a GroupRules, or (int) its getGroupId() is not the form's group id, add the messenger error 'Your acceptance could not be saved.' and return, saving nothing. A small private helper that returns ?GroupRules is fine.
- Call $this->repository->accept() with exactly that revision and $this->currentUser(); the current user only, as today.
- In the catch of \InvalidArgumentException, read $this->repository->current($group). When it is not the carried revision (compare ids as int), add the messenger error with the same translatable sentence validateForm() uses ('The rules changed while you were reading. Please read the new rules.'), set the redirect to Url::fromRoute('group_agreements.rules', ['group' => $group->id()]) and return. Otherwise keep today's 'Your acceptance could not be saved.' error and return with no redirect.
- On success, the status message names the carried revision's getName(), and the redirect to the rules page stays.
- The call that hands the group's current revision to accept() is removed. current() appears in submitForm() only inside the catch. Do not call setErrorByName() in submitForm(). Do not touch validateForm(), buildForm()'s elements, RulesRepository, routes, templates or config.
- Comments in plain words. One near the load: the acceptance is for the revision the member read, and only while it is still the current one; a revision of another group is never taken from the hidden value. One in the catch: why current() is read there (only to choose the words, never to choose what is accepted).

Run the new file again: exit 0 and all three methods pass. Commit only AcceptRulesForm.php with the subject `fix(quick-261206-vpp): accepting the rules records the revision the member read, never a newer one`. <!-- planner-discipline-allow: 261206 -->
  </action>
  <verify>
    <automated>out=$(bash scripts/test/php.sh html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php); rc=$?; report=$(printf '%s\n' "$out" | tail -n 1); echo "rc=$rc report=$report"; test "$rc" -eq 0 && python3 -I -c 'import sys,xml.etree.ElementTree as E;want=dict(zip(sys.argv[2::2],sys.argv[3::2]));c={t.get("name"):t for t in E.parse(sys.argv[1]).iter("testcase") if t.get("class","").endswith("AcceptReadRevisionTest")};assert len(c)==3,sorted(c);bad=[n for n,t in c.items() if t.find("error") is not None or (n in want)!=(t.find("failure") is not None) or (n in want and want[n] not in (t.find("failure").text or ""))];assert not bad,bad;print("as expected:",sorted(want) or "all pass")' "$report" && test "$(grep -v '^\s*//' html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php | grep -c 'accept(\$current')" -eq 0 && subjects=$(git log --format=%s -n 2 -- html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php) && test "$(printf '%s\n' "$subjects" | cut -d: -f1 | paste -sd' ')" = "fix(quick-261206-vpp) test(quick-261206-vpp)" # runner exit at HEAD is 2 (the file does not exist) [HEAD=error:2 EXPECT==0]; accept-current count [HEAD=1 EXPECT==0]; the last two subjects on the two files read "fix(61-20) feat(61-14)" at HEAD</automated>
  </verify>
  <acceptance_criteria>
- Red gate, run after Step 1 and before any edit to AcceptRulesForm.php (copy the python3 -I -c check code verbatim from this task's verify): `out=$(bash scripts/test/php.sh html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php); rc=$?; report=$(printf '%s\n' "$out" | tail -n 1); test "$rc" -eq 1 && python3 -I -c '<the same check code as in verify>' "$report" testNewerRulesPublishedBeforeSubmitRecordNothing "Nothing is recorded for rules the member never read" testRevisionOfAnotherGroupIsRefused "A revision of another group is never accepted through this form"` prints `as expected: ['testNewerRulesPublishedBeforeSubmitRecordNothing', 'testRevisionOfAnotherGroupIsRefused']`. Record the report path and that line in the SUMMARY. The runner exits 2 at HEAD because the file is absent [HEAD=error:2 EXPECT==1]
- `test -f html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php` succeeds [HEAD=absent EXPECT==present]
- `grep -c 'public function test' html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php` prints 3 (the file is absent at HEAD) [HEAD=absent EXPECT==3]
- `grep -Ec 'sleep\(|usleep|setRequestTime|time\(\)' html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php` prints 0 (the file is absent at HEAD) [HEAD=absent EXPECT==0]
- `bash scripts/test/php.sh --list html/modules/custom/group_agreements/tests/src/Kernel | grep -c '^kernel '` prints 5 [HEAD=4 EXPECT==5]
- `grep -v '^\s*//' html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php | grep -c 'group_agreements_rules'` prints at least 1 [HEAD=0 EXPECT>=1]
- `grep -v '^\s*//' html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php | grep -c 'accept(\$current'` prints 0 [HEAD=1 EXPECT==0]
- `a=$(git show --name-only --format= HEAD~1) && b=$(git show --name-only --format= HEAD) && printf '%s\n' "$a" | grep -c . && printf '%s\n' "$b" | grep -c .` prints 1 and 1, run right after the fix commit (git's status is captured before any pipe): the test commit holds only the test file, the fix commit only AcceptRulesForm.php (at planning time the two latest commits were other work, so this says nothing until both commits exist)
- `old=$(git show 84aad5ac2:html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php) && diff <(printf '%s\n' "$old" | awk '/function validateForm/,/^  }$/') <(awk '/function validateForm/,/^  }$/' html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php) | wc -l` prints 0, so the 40 lines of validateForm() are byte for byte unchanged; a guard against widening, not a detector [HEAD=0 EXPECT==0 @84aad5ac2 GUARD MUTATION: changing any line inside validateForm(), for example its refusal sentence, makes it print a non-zero count]
  </acceptance_criteria>
  <done>The test commit adds AcceptReadRevisionTest.php alone, and on that commit the stale-revision and foreign-revision methods fail on their pinned messages while the ordinary method passes. The fix commit changes AcceptRulesForm.php alone, and after it all three methods pass. submitForm() accepts only the carried revision of the form's group; when that revision is stale it saves nothing, shows the changed-rules sentence and redirects to the group's rules page.</done>
</task>

<task type="auto">
  <name>Task 2: Show each new guard fires, then run the module's acceptance suite</name>
  <files>html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php (mutated temporarily and restored byte for byte; nothing committed)</files>
  <read_first>html/modules/custom/group_agreements/src/Form/AcceptRulesForm.php (submitForm, as committed in Task 1)</read_first>
  <precondition>Task 1's fix commit is HEAD and `git status --porcelain -- html/modules/custom/group_agreements` prints nothing. The DDEV project is running, as in Task 1.</precondition>
  <action>
Mutation runs. One mutant per guard, each run on its own:
- Before the first mutant, copy the committed AcceptRulesForm.php to a fresh `mktemp -d` folder outside the repo. Restore from that copy after each mutant, never with git checkout.
- M1, the group guard. Make one line edit: the part of the carried-revision refusal that compares the revision's group with the form's group can never refuse (for example, that comparison becomes FALSE), while the not-found part stays. `diff` against the saved copy must show exactly one changed line.
  - Run only html/modules/custom/group_agreements/tests/src/Kernel/AcceptReadRevisionTest.php. Require rc 1.
  - Run the report check from Task 1's verify with the arguments testRevisionOfAnotherGroupIsRefused "A revision of another group is never accepted through this form". It must print the as-expected line: that method fails on that message and the other two pass.
  - Restore the file from the copy.
- M2, the changed-rules branch. Make one line edit: in the catch after accept() refuses, the condition that picks the changed-rules sentence is always false, so the generic sentence shows and no redirect is set. Check exactly one changed line.
  - Run the same file. Require rc 1.
  - Run the report check with testNewerRulesPublishedBeforeSubmitRecordNothing "The member is told the rules changed while reading".
  - Restore the file from the copy.
- A mutant counts as caught only when the named method fails as a failure (not an error) on its own pinned message. A run that exits 1 for another reason is not caught: fix the test, rerun from the pristine file, and repeat that mutant.
- After both mutants, `git status --porcelain -- html/modules/custom/group_agreements` prints nothing, and `cmp` of the file with the saved copy succeeds.
- Record each mutant's one-line diff, the rc, the report path and the check's printed line in the SUMMARY. The mutation for the original bug (accepting current() instead of the carried revision) is the red run of Task 1's test commit; cite it there.

Suite run. The suite is this task's verify command, run once: start it with run_in_background and wait for it, because the Functional tests take about two minutes per method and the whole run can pass ten minutes. Do not run it a second time in the foreground. Require exit 0, and record the runner's summary line ("php tests: N units, ...") and the report path in the SUMMARY. It selects:
- html/modules/custom/group_agreements/tests/src/Kernel
- html/modules/custom/group_agreements/tests/src/Functional/AcceptRulesFlowTest.php
- html/modules/custom/group_agreements/tests/src/Functional/AcceptErrorTest.php
- html/modules/custom/group_agreements/tests/src/Functional/ChangedRulesPromptTest.php
- html/modules/custom/group_agreements/tests/src/Functional/WelcomeAfterAcceptTest.php

If an existing test goes red, stop. Do not add a third commit, amend or rewrite history. Record the failing test, its failure text and the report path in the SUMMARY, and report the task as not done.
  </action>
  <verify>
    <automated>bash scripts/test/php.sh html/modules/custom/group_agreements/tests/src/Kernel html/modules/custom/group_agreements/tests/src/Functional/AcceptRulesFlowTest.php html/modules/custom/group_agreements/tests/src/Functional/AcceptErrorTest.php html/modules/custom/group_agreements/tests/src/Functional/ChangedRulesPromptTest.php html/modules/custom/group_agreements/tests/src/Functional/WelcomeAfterAcceptTest.php; rc=$?; echo "rc=$rc"; test "$rc" -eq 0 && st=$(git status --porcelain -- html/modules/custom/group_agreements) && test -z "$st" # run once, in the background, and wait; a regression gate that also passes at HEAD by design (4 Kernel units and 15 Functional methods there; 5 Kernel units after this plan) [HEAD=0 EXPECT==0 @84aad5ac2 GUARD MUTATION: mutants M1 and M2 in this task each make AcceptReadRevisionTest red, so this run exits 1]</automated>
  </verify>
  <acceptance_criteria>
- M1 check prints `as expected: ['testRevisionOfAnotherGroupIsRefused']` from a run that exited 1
- M2 check prints `as expected: ['testNewerRulesPublishedBeforeSubmitRecordNothing']` from a run that exited 1
- After the mutants, `st=$(git status --porcelain -- html/modules/custom/group_agreements) && test -z "$st"` succeeds
- `n=$(git diff 84aad5ac2..HEAD --name-only -- html/modules/custom/group_agreements) && printf '%s\n' "$n" | grep -c .` prints 2 [HEAD=0 EXPECT==2]
- `d=$(git diff 84aad5ac2..HEAD -- html/modules/custom/group_agreements) && printf '%s\n' "$d" | grep '^+' | grep -Ec '261206|[Pp]hase [0-9]|[Pp]lan [0-9]|\bD-[0-9]'` prints 0: no workflow ids in added code or comments; a hygiene guard on added lines [HEAD=0 EXPECT==0 @84aad5ac2 GUARD MUTATION: an added comment line naming an id such as a phase number makes it print 1]
<!-- planner-discipline-allow: 261206|[Pp]hase [0-9]|[Pp]lan [0-9]|\bD-[0-9] -->
- The full selection exits 0, and its summary line shows 0 failures and 0 errors
  </acceptance_criteria>
  <done>Both one-line mutants were caught by their own test method on their own pinned message, and the file is restored byte for byte. AcceptReadRevisionTest, the four existing group_agreements Kernel tests and the four acceptance Functional tests all pass on the fix commit. The SUMMARY records the red run, both mutant runs and the suite run with their report paths.</done>
</task>

</tasks>

<threat_model>
## Trust Boundaries

| Boundary | Description |
|----------|-------------|
| browser POST -> AcceptRulesForm | The hidden rules_id and the agree box come from the member's browser and can be edited. group_id is server-side form state, set from the route's group. |
| AcceptRulesForm -> RulesRepository::accept() | The repository writes the consent record, and it must only ever be handed the revision the member read. |

## STRIDE Threat Register

| Threat ID | Category | Component | Severity | Disposition | Mitigation Plan |
|-----------|----------|-----------|----------|-------------|-----------------|
| T-vpp-01 | Repudiation | AcceptRulesForm::submitForm() | medium | mitigate | Accept only the revision loaded from rules_id. accept()'s current-only check refuses a revision published over before the write. A refusal saves nothing, shows the changed-rules sentence and redirects to the rules page. Pinned by testNewerRulesPublishedBeforeSubmitRecordNothing (red on old code) and by mutant M2. |
| T-vpp-02 | Tampering | hidden rules_id in AcceptRulesForm | low | mitigate | submitForm() refuses a revision that does not exist or whose getGroupId() is not the form's group, before calling accept(), so a forged id cannot record consent in another group through this form. Pinned by testRevisionOfAnotherGroupIsRefused and by mutant M1. |
| T-vpp-03 | Spoofing | account the acceptance is made for | high | mitigate | Unchanged: $this->currentUser() only, no account field, and accept() still refuses non-members. The ordinary test asserts the row's owner is the submitting member. |
| T-vpp-04 | Information disclosure | refusal messages | low | accept | Both refusals are fixed sentences that name no revision, group or person. The redirect target is the rules page the member could already read. |
| T-vpp-SC | Tampering | npm/pip/composer installs | low | accept | No package is added or installed by this plan. |
</threat_model>

<verification>
- Task 1's verify passes: the new test is green, the call that accepts the current revision is gone from submitForm(), and the last two commits on the two files are the fix commit over the test commit.
- Task 1's red gate output (from the test commit, before the fix) and Task 2's two mutant check lines are in the SUMMARY with their report paths.
- Task 2's verify passes: the group_agreements Kernel folder and the four acceptance Functional tests exit 0 through bash scripts/test/php.sh, and the module tree is clean.
- No STATE.md, state.json, config, hook_update_N(), route, template or other module file is in `git diff 84aad5ac2..HEAD --name-only` beyond the two files.
</verification>

<success_criteria>
- A publish between a member's checked submit and the submit handler leaves no acceptance for that member, of either revision. The member sees "The rules changed while you were reading. Please read the new rules." on the group's rules page, which now shows the new revision.
- An ordinary submit records exactly the revision the form carried.
- A forged or missing rules_id records nothing.
- Exactly two code commits: the red test commit, then the fix commit.
- Every listed test passes through the project runner.
</success_criteria>

<output>
Create `.planning/workstreams/v5/quick/261206-vpp-accept-rules-binds-the-read-revision/261206-vpp-SUMMARY.md` when done. Do not edit STATE.md or state.json.
</output>
