# Upstream posting plan

2026-11-11. Triage of the 12 drafts in `patches/issues/` against each project's current code and issue queue. Nothing was posted, nobody was contacted, and no account was signed in to. Everything here was read from public pages and public APIs.

## In short

| Outcome | Count | Drafts |
|---|---|---|
| Comment on an existing issue | 2 | ai-search-rethrow-provider-limits, open-social-d11-blockers |
| New issue | 2 | ai-assistant-api-agent-runner-failed-run, socialbase-profile-teaser-aria-hidden-focusable |
| Hold | 3 | ai-vdb-provider-qdrant-embed-before-delete, ai-search-citation-fields, group-core-comments-missing-comment-preprocess-keys |
| Drop | 5 | ai-assistant-api-runner-null-safety, ai-deepchat-verbose-mode-passthrough, gemini-provider-chat-with-tools-and-roles, gemini-provider-embeddings-collection, ai-chatbot-provider-error-200 (folded into the agent-runner issue) |

Eight of the twelve are already fixed upstream, already reported by someone else, or no longer match the current code. Posting all twelve would have put four duplicates in two queues (ai_search and gemini_provider) and two reports of things already fixed in a third (drupal/ai).

**One decision is Tom's before anything goes up.** drupal.org's AI policy (updated 2026-10-20) says the account holder must stand behind each post, write it in their own words, and answer reviewers. It lists unreviewed AI comments as a violation, and repeated ones as grounds for a ban. So the earlier arrangement, where the orchestrator posts as Tom while Tom stays out of the loop, does not fit these rules. See "The AI policy" below for the recommendation.

## The AI policy

Source: https://www.drupal.org/docs/develop/issues/issue-procedures-and-etiquette/policy-on-the-use-of-ai-when-contributing-to-drupal

The binding rule on disclosure: "You must disclose this use regardless of how thoroughly you reviewed the output."

What else the policy says, in my words:

- The person posting is responsible for every word and line, and must be able to explain it when a reviewer asks. "The AI wrote it" gets the contribution closed.
- Do not paste AI output as it comes. Use your own words and keep it short. A long output can go in as an attachment.
- Posting and then not answering feedback (a "drive-by") gets an account banned if repeated.
- Use the template's AI section where the project has one. Otherwise end the post with a plain statement.
- The Terms of Service will later cover automated agents acting for a contributor. Today the policy is silent on who presses the button, and firm on who answers for the post.

**The line each post carries:**

- Comment anywhere, any Open Social issue, and a new bug report on ai or ai_search (whose bug template asks for the note "in a comment below"): the policy's own form, as the last line or as a first comment:
  `AI-Generated: Yes (<what the tool did>; I reviewed and edited it).`
- New issue from the `Default` template (gemini_provider, ai_vdb_provider_qdrant, and non-bug issues on ai): the template's own section, at the top:
  `## AI disclosure` then `Generated with the help of an LLM: <what it did>. I reviewed and edited it.`

Both lines are only true once Tom has read and edited the text.

**Recommendation.** Tom reads each file in `ready/` (about a minute each), changes the wording to his own, and then either posts it himself or tells the orchestrator to post that one. The orchestrator checks the threads weekly and drafts any reply; Tom reads the reply before it goes. This is the one place where "Tom out of verification loops" should not apply: the risk is to his personal account, not to our code.

## How posting works now

- **The five AI-family projects moved their issue queues to GitLab.** `drupal.org/project/issues/<name>` redirects to `https://git.drupalcode.org/project/<name>/-/work_items`. Issue numbers kept their drupal.org values. The saved steps ("post on drupal.org through Chrome") are out of date for these projects.
- **Open Social still uses the drupal.org queue.** Its GitHub repository has issues turned off. Code goes in as GitHub pull requests titled "Issue #NNN by user: …". Tom's instruction to post and open MRs did not name GitHub pull requests, so this plan attaches a patch and offers a pull request.
- **Templates.** ai and ai_search have `bug_report`, `feature_request` and `task` templates (Summary, Steps to reproduce, Expected, Actual, Environment). gemini_provider and ai_vdb_provider_qdrant have only `Default` (Problem/motivation, Steps, Proposed resolution, Remaining tasks, UI, API and data model changes). The `ready/` files use the right one for each.
- **Not verified:** what the signed-in posting screen looks like on GitLab work items, and whether a comment can carry an attachment there. I did not sign in.

## Per draft

Versions we run: drupal/ai 1.5.2, ai_agents 1.3.5, ai_search 1.3.0-alpha6, gemini_provider 1.x at d77b529, ai_vdb_provider_qdrant 1.0.x at e12c3df, Open Social 13.1.0, Drupal 10.6.21.

### 1. ai-assistant-api-agent-runner-failed-run: NEW ISSUE (drupal/ai)

- **Branch:** 1.5.x (c725c31, 2026-10-24). Same code on 1.6.x and 2.0.x (ffcb7bb, 2026-11-11).
- **Still needed:** yes. `AgentRunner.php` line 130 calls `determineSolvability()` and ignores the result; line 152 returns `end($history)`.
- **Existing issue:** none found (searched AgentRunner, runAsAgent, determineSolvability, JOB_NOT_SOLVABLE). Related: ai_agents #3586079 (fixed 2026-09-02) added `getLastError()` for callers; the runner is the caller that does not use it.
- **Project rules:** very active queue with sprint labels; bug template; MR expected for code. We have no patch, so this is a report with an offer.
- **One issue?** Yes, after cutting the draft's second suggestion (an ai_agents event change) and folding draft 3 in as one sentence.
- **Verdict:** post as `ready/3-ai-agent-runner-failed-run.md`, with its AI note as a first comment (that template asks for it there).

### 2. ai-assistant-api-runner-null-safety: DROP

Fixed upstream by drupal/ai #3555856 ("Uninitialized $userMessage property in AiAssistantApiRunner", closed 2026-10-08). 1.5.x guards `getChatHistory()` with `isset()`. We carry no patch.

### 3. ai-chatbot-provider-error-200: DROP as its own post (folded into draft 1)

- **Still in the code:** yes. `DeepChatApi::api()` (lines 224 to 230 on 1.5.x) answers every exception with a fixed text and HTTP 500, so the message `AiAssistantApiProcessor::execute()` chose is lost. Our patch applies to 1.5.x, 1.6.x and 2.0.x.
- **Why not post it:** on stock code the draft's steps do not reach that branch. A classic assistant catches the provider error inside `AiAssistantApiRunner::process()` and returns the assistant's message with HTTP 200. An agent-backed assistant never throws, which is draft 1. Our site only reaches the 500 because our own code throws on a failed agent run.
- **Also:** #3499597 (closed) records the maintainer's decision not to show raw errors to visitors. Our patch shows the message of any `AiRequestErrorException`, which is wider than the assistant's chosen text.
- **What happens to it:** one sentence in the agent-runner issue raises the 500. The patch stays local until a maintainer picks a direction there.

### 4. ai-deepchat-verbose-mode-passthrough: DROP

Already marked obsolete in the draft. 1.5.x sends `verbose_mode` in `plugin_configuration`.

### 5. ai-search-citation-fields: HOLD (watch ai_search #3584066)

- **Existing issue:** #3584066 "Add title, URL, chunk id and rank to RAG results", opened 2026-11-06, labelled sprint-candidate, no MR yet. It asks for the same outcome with a cleaner design than ours.
- **Our patch:** hard-codes our own field names, applies to 1.3.x and fails on 2.0.x. Not something to offer.
- **Verdict:** post nothing. When an MR appears there, test it on our site and say so in one comment. Remove our patch when it lands.

### 6. ai-search-rethrow-provider-limits: COMMENT on ai_search #3584070

- **Existing issue:** #3584070 "Embedding provider failures are logged and dropped, so items are marked as indexed without vectors", opened 2026-11-09 by the author of MR !115 (#3584062). No MR yet. It is the same bug.
- **What we add:** the batch fallback turns one rate-limited request into one request per chunk, and a narrower rule (rethrow only rate limit, quota and 5xx) that has worked for us.
- **Our patch:** applies to 1.3.x only. It fails on 2.0.x, with or without MR !115. Do not attach it; offer it.
- **Verdict:** post as `ready/1-ai-search-3584070-comment.md`.

### 7. ai-vdb-provider-qdrant-embed-before-delete: HOLD (written, posts later)

- **Still needed:** yes. `QdrantProvider::indexItems()` on 1.0.x (e12c3df, the commit we run, also tagged 1.3.3) deletes the batch at line 911 and embeds from line 918. It also ignores `skipDeleteItemIds`, which the base class honours.
- **Existing issue:** none. #3612764 is a different delete bug.
- **Why hold:**
  1. On stock code the loss does not happen yet. #3612764 shows that deletes do nothing today because ids are hashed twice. Our site saw the loss because it carries a local fix for that. (Codex found this.) So the report is only true upstream after #3612764 is merged.
  2. The right fix depends on what ai_search #3584070 decides about embeddings errors.
  3. This queue has three issues waiting for review since late October with no maintainer reply.
- **Verdict:** `ready/5-qdrant-indexitems-delete-before-embed.md` is written as a follow-up to #3612764. Post it after MR !8 merges and #3584070 has a maintainer's direction. Confirm with the build lane first that both local patches were applied on the day the point counts were taken.

### 8. gemini-provider-chat-with-tools-and-roles: DROP

- **Existing issues:** gemini_provider #3589188 and #3589189 (both open, needs work). A contributor posted a full patch on #3589188 on 2026-10-06 that covers tool calls, tool-result turns, roles, streaming and thought signatures, with unit tests.
- **Our patch:** five changes in one, and it no longer applies to 1.x (the branch moved from d77b529 to e5fe65c on 2026-11-10).
- **Useful instead:** test that contributor's patch on our site and report the result on #3589188. That needs a lane run first.

### 9. gemini-provider-embeddings-collection: DROP

gemini_provider #3589183 "Add support for batch embeddings" is RTBC with MR !37. Remove our patch when it merges.

### 10. group-core-comments-missing-comment-preprocess-keys: HOLD

- Our patch applies to 13.1.0 and fails on `main`. `main` has rewritten `CommentGroupContentFormatter::viewElements()` and now sets `#comment_type` and `#comment_display_mode` itself on one path.
- Whether the warning still happens on `main` is unknown. Re-test when the next Open Social release is out, then report or delete the draft.

### 11. open-social-d11-blockers: COMMENT on Open Social #3570907

- **Existing issue:** #3570907 "Drupal 11 compatible Open Social", Active. The last comment (2026-09-29) quotes a maintainer on Slack: there is no list of blockers. Nobody has posted one. MR !102 is still empty.
- **Changes from the draft:** five lines plus the table as an attached text file; the gin_toolbar cell is filled (3.0.3 allows `^11.2`); counts re-checked on `main`; the paragraph about MR !102 is gone.
- **Verdict:** post as `ready/2-open-social-3570907-d11-comment.md` with `ready/open-social-d11-blockers.txt`.

### 12. socialbase-profile-teaser-aria-hidden-focusable: NEW ISSUE (Open Social)

- **Still needed:** yes. The template is identical in 13.1.0 and on `main` (dc52b9a): lines 28 to 29 and line 36.
- **Existing issue:** none found by title in the 400 most recently changed issues. #3503294 "Accessibility improvements" is about zoom. A full-text search needs a browser.
- **Patch:** two attributes, made against `main`, `git apply --check` passes.
- **Project rules:** maintainers have closed none of the 21 issues opened since May, and four outside pull requests on GitHub are still open, the oldest last touched in July. Expect a slow answer.
- **Verdict:** post as `ready/4-socialbase-profile-teaser-aria-hidden-focus.md`, after the Drupal 11 comment has had a reply (see the schedule).

## Our three patches that have no draft

| Patch | Upstream state | What to do |
|---|---|---|
| `qdrant-provider-fix-double-md5-delete.patch` | ai_vdb_provider_qdrant #3612764, MR !8, needs review. MR !8 fixes the same bug a different way (returns `drupal_long_id` from `getVdbIds()`; ours removes the hash in the client). The two cannot both be applied. | Have a lane test MR !8 on our site. If it works, say so on #3612764 in one comment and swap our patch for theirs. |
| `gemini-provider-map-api-errors.patch` | gemini_provider #3589199, accepted, no MR. It asks for what our patch does. Ours no longer applies to 1.x. | Candidate for a real merge request after a reroll and a test on current 1.x. Lane work first. |
| `gemini-provider-reset-content-parts.patch` | No issue of its own. Line 354 on 1.x still appends to `$content_parts` without a reset. The patch on #3589188 says it gives each message its own parts. | Nothing to post. Check it when testing that patch. |

## Added 2026-11-11: four log-privacy drafts, not yet triaged

The log-hygiene work (hub main `005dfa1a`) left four new drafts in `patches/issues/`, each marked "draft, not posted":

- `ai-exception-log-without-message.md` (drupal/ai): the exception subscriber logs the provider's error message, which can repeat the prompt. We swap the subscriber and carry no patch.
- `ai-provider-openrouter-log-without-text.md` (OpenRouter provider): API errors logged with their message. We carry a patch.
- `ai-search-log-without-text.md` (AI Search): embedding and RAG errors log the provider's message. We carry a patch.
- `search-api-solr-log-without-text.md` (Search API Solr): indexing and search errors log Solr's message, which can quote field values and search keys. We carry a patch.

None is posted and none is scheduled. Each goes through the same steps as the twelve above before it joins the schedule: search the project's queue for an existing report, decide new issue or comment or drop, a Codex review of the text, the AI disclosure line, and Tom reads the text and tells the orchestrator to post it by number. At triage, first check whether the project treats "private text in the site log" as a security report: if its policy says so, the report goes to the security team's private queue and not to the public one. Triage is due with the weekly thread check.

## Posting schedule

Rules: at most two posts to one project in a week; comments on existing threads before new issues; smallest first; nothing new to a project (or to the same maintainers) while our last post there has had no reply; every maintainer reply gets an answer within two working days.

| When | Post | Project | Why this order |
|---|---|---|---|
| Week 1 | READY 1, comment on #3584070 | ai_search | The issue is two days old and has no MR; our point is cheapest for them to use now. |
| Week 1 | READY 2, comment on #3570907 | Open Social | Other users asked for this list in the thread. |
| Week 2, once someone has answered READY 1 | READY 3, new issue | drupal/ai | Same maintainers as ai_search; one post to them at a time. That queue answers within days. |
| After a reply to READY 2 | READY 4, new issue with patch | Open Social | Open Social's queue has been quiet since May, so this may wait a long time. It is a separate two-line fix; sending it anyway in week 2 is the orchestrator's call, and would be a departure from the rule above. |
| Later | READY 5, new issue | ai_vdb_provider_qdrant | After MR !8 (#3612764) merges and #3584070 has a maintainer's direction. |

**Stop rule.** If the first two posts (READY 1 and READY 2) have no reply after two weeks, the rest wait. If any post draws a "please don't" from a maintainer, everything stops and the plan is re-read.

**Not posts, but the most useful next work:** run MR !8 (Qdrant), the tool-calling patch on gemini_provider #3589188, and MR !37 (Gemini batch embeddings) on our site. A "tested on a real site, here is what happened" comment helps those maintainers more than a new issue, and each one lets us delete a local patch.

## Posted

| Date | Item | Where | Link |
|---|---|---|---|
| 2026-11-11 | READY 1, comment | ai_search #3584070 | https://git.drupalcode.org/project/ai_search/-/work_items/3584070#note_5574109 |
| 2026-11-11 | READY 2, comment #10, with `open-social-d11-blockers.txt` attached | Open Social #3570907 | https://www.drupal.org/project/social/issues/3570907#comment-16838383 |

Both were shown to Tom in full and posted after he told the orchestrator to post items 1 and 2, each with the AI disclosure line. Next: check both threads weekly and answer replies. READY 3 waits for a reply to READY 1; READY 4 waits for a reply to READY 2. The two-week stop rule runs from 2026-11-11, so it is checked on 2026-11-25.

## Codex reviews

Run on the desktop under the second Codex sign-in, one review per file in `ready/`, read-only, with the upstream source and issue text and without my verdict.

| File in `ready/` | Round 1 | What it caught | Round 2, on the edited text |
|---|---|---|---|
| 1, comment on ai_search #3584070 | FIX | I had described their proposal as "failing on every exception", which it is not; and our patch still swallows unsafe-prompt errors, which their issue fixes. | POST |
| 2, comment on Open Social #3570907 | FIX | "No Drupal 11 release" was too strong (gin allows 11.0 and 11.1); "composer stops" claimed an install attempt nobody made; scan findings were presented as proven blockers. | POST |
| 3, new issue on drupal/ai | FIX | Steps were a sketch, not verified on a clean install; a wrong method name; the "expected" line overstated what a classic assistant does. | FIX on one point: put the AI note in a first comment, as that template says. Applied; not re-reviewed. |
| 4, new issue on Open Social | FIX | "The one keyboard stop per teaser" was false (the teaser has other links); screen-reader claims were not tested. | POST |
| 5, new issue on Qdrant (held) | FIX | On stock code the loss cannot happen yet: #3612764 shows deletes do nothing today. Our site saw it only because it carries a local fix for that. | FIX on four wording points. Applied; not re-reviewed. Held anyway. |

Every round-1 verdict was FIX, and each fix made the post smaller or more careful. Two rounds were run and no third (the usual limit). In both rounds Codex also said, for every file, that "I reviewed and edited it" is not true until Tom has done so.

Verdict files: `codex/` (round 1) and `codex/round2/`, next to this plan.

## Not verified

- Two sentences were added to READY 1 and READY 3 after the Codex rounds (both say our Gemini provider is locally patched). Codex has not seen them.

- Tom's drupal.org and GitLab usernames were not looked up, so "no thread of ours is already open" rests on our own records (nothing posted since 2026-11-09).
- The Open Social duplicate search covered issue titles only (400 most recently changed, through the official API). drupal.org's search page refused the script with a browser check, and I did not work around it.
- Draft 1's failure was seen on our site with our versions. It was not reproduced on a clean upstream install.
- The axe result for draft 12 is from the build lane's record. I did not re-run it.
- In the Drupal 11 list: the count of 37 views files in 13.1.0, and the newer-release column for gin, inline_entity_form, video_embed_field and votingapi, are from the lane's scan. The rest I re-checked on `main`.
- How long each maintainer takes to answer is a guess from queue dates.
