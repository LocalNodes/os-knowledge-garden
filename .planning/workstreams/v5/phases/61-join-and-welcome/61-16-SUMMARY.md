---
phase: 61-join-and-welcome
plan: 16
subsystem: group_agreements
tags: [drupal, open-social, status-messages, gap-closure, canvas-match]

requires:
  - phase: 61-join-and-welcome
    provides: "The rules prompt block and the join redirect (plan 09)"
provides:
  - "The changed-rules prompt is Open Social's information message ('alert-info') holding its words and a bordered default 'Read the rules' button, as the drawing's choice (a) frame draws it"
  - "'You can keep posting while you read the new rules.' is its own paragraph after the message, topics page only, directly above the topic list"
  - "The join message 'You've joined {group}. Please read and accept the group rules.' is an information message, as the drawing's first frame draws it"
affects: [61-19 (UAT re-test of test 7), walk of the cut]

actuals:
  tokens: 8000
  tasks: 2
  commits: 2
  plan_head_before: 6bf1737c4776625beeeff0a55dceb2b0f4e946a6
  plan_head_after: c1beee997c24a061c508732a38ab635dac112a17

tech-stack:
  added: []
  patterns:
    - "A render array as the one message of a stock status_messages type: socialbase prints {{ messages|first }} whole inside the box, so words and a button sit inside one stock message"

key-files:
  created: []
  modified:
    - html/modules/custom/group_agreements/src/Plugin/Block/RulesPromptBlock.php
    - html/modules/custom/group_agreements/src/Form/JoinRedirect.php
    - html/modules/custom/group_agreements/tests/src/Functional/ChangedRulesPromptTest.php
    - html/modules/custom/group_agreements/tests/src/Functional/JoinRedirectTest.php

key-decisions:
  - "The button's paragraph is a plain prefix/suffix wrapper ('<p>' and '</p>') rather than an html_tag with a child: the test asserts 'alert-info > p > a.btn.btn-default', and a wrapper keeps the link a direct child of its paragraph in the printed page"
  - "The Functional runs use PHPUNIT_MODE=web and a class::method filter: with the plan's bare filter string the runner picks sidecar mode and runs nothing ('No tests executed')"

requirements-completed: [JOIN-02, JOIN-04]

coverage:
  - id: D1
    description: "On the topics and stream pages the prompt is an information message holding the words and one default 'Read the rules' button leading to the rules page; no success box, no main button in the block"
    requirement: JOIN-02
    verification:
      - kind: e2e
        ref: "html/modules/custom/group_agreements/tests/src/Functional/ChangedRulesPromptTest.php#testPromptIsAnInformationMessageWithItsButton"
        status: pass
    human_judgment: false
  - id: D2
    description: "The posting sentence is its own paragraph after the information message (not inside it), on the topics page only"
    requirement: JOIN-02
    verification:
      - kind: e2e
        ref: "html/modules/custom/group_agreements/tests/src/Functional/ChangedRulesPromptTest.php#testPromptIsAnInformationMessageWithItsButton"
        status: pass
    human_judgment: false
  - id: D3
    description: "The join message is printed inside an information box and not a success box"
    requirement: JOIN-04
    verification:
      - kind: e2e
        ref: "html/modules/custom/group_agreements/tests/src/Functional/JoinRedirectTest.php#testJoiningGroupWithRulesLandsOnItsRules"
        status: pass
    human_judgment: false
  - id: D4
    description: "UAT test 7 as drawn (sentence under a 'Topics' heading beside a Create topic button) is not reachable with stock parts; the closest stock part is built"
    verification: []
    human_judgment: true
    rationale: "The drawing's heading and button placement need Open Social changes for every group; the owner's look decides whether the closest stock part is accepted (plan 19 re-test)"

duration: 38min
completed: 2026-11-30
status: complete
---

# Phase 61 Plan 16: The prompt and the join message as stock information messages Summary

**The changed-rules prompt is now Open Social's information message with a bordered "Read the rules" button inside it and the posting sentence as its own line after it; the join message is an information message too.**

## Performance

- **Duration:** about 38 min, most of it Functional runs (about 2.5 min for one test, longer per class on the loaded machine)
- **Completed:** 2026-11-30
- **Tasks:** 2
- **Files modified:** 4

## Accomplishments

- `RulesPromptBlock::build()`: the `message` element keeps `#theme` `status_messages`, now keyed `info` in `#message_list` and `#status_headings` ("Informative message"). Its one message is a render array: the words in a `p` (an `html_tag`, both wordings as before), then a `p` holding the link, classes `btn btn-default`. The separate `read` element (class `btn-primary`) is gone. `posting` stays a `p` after `message`, on the topics route only. Cache contexts (`user`, `route`), tags and the empty answer on the module's own routes are unchanged.
- `JoinRedirect::submit()`: `addStatus(...)` became `addMessage(..., 'info')`; words and placeholder unchanged.

## Task Commits

1. **Task 1 (tracer): the prompt is an information message holding its button, the sentence is its own line after it** - `bf6106818` (feat)
2. **Task 2: the join message is a stock information message** - `c1beee997` (feat)

**Plan metadata:** the docs commit that carries this file and ROADMAP.md.

## Red and green runs

Runner: `env PHPUNIT_MODE=web DDEV_NETWORK=ddev-ln-meetup-setup_default ... PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 scripts/run-phpunit.sh --filter <class or class::method> html/modules/custom/group_agreements`. One class per run. A first attempt without `PHPUNIT_MODE=web` and with a bare method filter printed "No tests executed!" (sidecar mode excludes the Functional group); that is not a result.

| Run | Result |
| --- | --- |
| Task 1 red, `ChangedRulesPromptTest::testPromptIsAnInformationMessageWithItsButton`, before the block change | `ERRORS!` / `Tests: 1, Assertions: 15, Errors: 1.` - `ElementNotFoundException: Element matching css "[id="block-socialblue-group-agreements-prompt"] .alert.alert-info" not found.` |
| Task 1 green, same method, after the block change | `OK (1 test, 23 assertions)` |
| Task 1, `ChangedRulesPromptTest` (all methods), after the last test and block edit | `OK (6 tests, 122 assertions)` |
| Task 1, `PublishRulesTest` | `OK (5 tests, 189 assertions)` |
| Task 2 red, `JoinRedirectTest`, before the change | `ERRORS!` / `Tests: 2, Assertions: 35, Errors: 1.` - `ElementNotFoundException: Element matching xpath "//div[contains(... " alert-info ")][contains(normalize-space(.), "You've joined Shared care circle. Please read and accept the group rules.")]" not found.` |
| Task 2 green, `JoinRedirectTest` | `OK (2 tests, 37 assertions)` |
| Task 2, `WelcomeAfterAcceptTest` | `OK (3 tests, 65 assertions)` |

All runs ended with an `OK (` line and no `FAILURES!` or `ERRORS!` line (each class run on its own, not the plan's single combined filter). `ChangedRulesPromptTest` ran after the Task 1 code and before the Task 2 commit; Task 2 touched only `JoinRedirect.php` and its test, so it was not rerun after it. The plan's grep checks hold: `grep -c "'info'"` is at least 1 in both classes, `btn-default` is present and `btn-primary` is absent in the block, `addStatus` is absent in `JoinRedirect.php`, and all three PHP files lint.

## UAT test 7: what stock gives and what it cannot

Built (the closest stock part): the sentence is its own line right after the prompt, which is directly above the topic list (the prompt block is in `content` at weight -16, the page's list at -13). It is no longer inside the prompt and no longer under the button.

Stock cannot give, so it is not built, and no stock file is patched:

1. A "Topics" heading for the sentence to sit under. Open Social's title block is turned off on every `*/topics` page: `html/profiles/contrib/social/modules/social_features/social_core/config/optional/block.block.socialblue_pagetitleblock_content.yml`, `visibility.request_path.pages` with `negate: true`. Giving the topics page a heading would change Open Social's page for every group.
2. The "Create topic" button beside the sentence. It is Open Social's block in the side column: `html/profiles/contrib/social/modules/social_features/social_group/config/optional/block.block.socialblue_group_add_topic_block.yml` lines 11-12 (region `complementary_top`, weight -95). Moving it changes Open Social's topics page for every group.

Picture pair for the look layer: the drawing's choice (a) frame (`section#choice-a`, `phase-61-group-rules-drawing.html` lines 138-140, sentence beside "Create topic" under "Topics") against the built topics page (prompt, then the sentence line, then the list, with Create Topic in the side column). Not taken in this plan (no screenshot run); plan 19's walk of the cut takes the built side.

## Trace of Task 2 to the drawing

The drawing's frame 1 is `section#first`; its join message is drawn as `div.msg.info` with "You've joined Cloudberry Circle. Please read and accept the group rules." (drawing line 206 in `/home/dev/Code/localnodes/lead-handoff/questions/phase-61-group-rules-drawing.html`). Open Social's `status-messages.html.twig` (socialbase, lines 33 and 41) maps the type `info` to `alert-info`, so `addMessage(..., 'info')` is the stock part for `msg info`. The choice (a) frame's prompt is likewise `div.msg.info` (lines 138-140): words in a `p`, then a `p` with `a.btn`, the default button.

The funds-off check script (`test-results/p61/fundsoff-walk.mjs`, lines 100-107) reads the page text for `You've joined {group}. Please read and accept the group rules.` and records `message=1`; it reads words only, so the type change leaves that line true. The walk's pages file for the prompt (`tests/walk/cuts/join-and-welcome.pages` lines 18-23) reads the block's own words and the sentence, which the block still prints.

## Decisions Made

See `key-decisions` above. State rule: STATE.md and `state.json` were not touched (concurrent phases), so no `add-decision` was run; decisions are recorded here.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] Runner mode for the Functional classes**
- **Found during:** Task 1 (red run)
- **Issue:** the plan's runner line with a method filter ran in sidecar mode and printed "No tests executed!"
- **Fix:** `PHPUNIT_MODE=web` and a `Class::method` filter for the single-method runs; classes were run one per run
- **Files modified:** none
- **Commit:** none

**2. [Plan wording] Button paragraph built with a prefix/suffix wrapper**
- **Found during:** Task 1
- **Issue:** the plan names `html_tag` `p` for the words and a `p` holding the link; an `html_tag` with a child element does not guarantee the link is inside its paragraph in the printed markup
- **Fix:** the words use `html_tag` `p`; the button's `p` is a `#prefix`/`#suffix` wrapper; the test asserts `alert-info > p > a.btn.btn-default`
- **Files modified:** `RulesPromptBlock.php`, `ChangedRulesPromptTest.php`
- **Commit:** `bf6106818`

**Total deviations:** 2 (one blocking runner fix, one markup choice). **Impact:** none on scope or outcome.

## Issues Encountered

None. The three-class combined filter in the plan's `<verify>` was run as separate class runs to fit the machine's run times.

## Known Stubs

None.

## Threat Flags

None. T-61-38 (cache of the prompt) holds: contexts `user` and `route`, the plugin's tags and the build's tags are unchanged, and `ChangedRulesPromptTest`'s warm-cache, other-group and visitor cases ran green (6 tests, 122 assertions).

## Next Phase Readiness

Plan 19 can re-test UAT test 7 against the built topics page and take the picture pair; the two stock-only parts above go to the look layer's list. UAT.md was not edited here.

## Self-Check: PASSED

- Files: the four modified files and this SUMMARY exist.
- Commits: `bf6106818` and `c1beee997` are on the branch.
- Word scan of added lines in `html/`: no person's name, no decision, plan or phase id.
