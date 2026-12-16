# Who can read what: house access kit

Prepared 2026-11-12 for the orchestrator’s I03 run. **The author ran no Drupal, Docker, HTTP, login, indexing or fixture test.** Syntax and offline judge checks are recorded in the inbox. They do not establish a privacy pass.

One kit, four files: `house-access-run.sh` (wrapper), `house-access-check.php` (Drush fixture/runner), `house-access-expected.csv` (the one policy table), and this readme.

## Prepare and run

Use a fresh housing-co-op installation from the intended hub-main image. The kit adds fictional records; discard the site afterwards.

1. Install with `DEMO_MODULE=none`, `WORKER_ENABLED=false`, `COMMUNITY_TEMPLATE=housing_coop`, no Gemini/OpenRouter keys, and a made-up organizer at `@example.invalid`. Keep the shipped roles and group permissions unchanged.
2. Complete `localnodes:organizer-setup` with that organizer/site/template environment. It creates a blocked organizer and the starting group without welcome mail. The kit checks the recorded organizer and `localnodes.community_template` state. It temporarily activates that account and restores its original hash/status afterwards.
3. In disposable settings, set `$settings['house_access_checks'] = TRUE;`. Keep the worker off in the container environment; the wrapper does not fake that condition. Guards refuse more than one existing group, two nodes or four accounts, or any non-root account outside `@example.invalid`.
4. Route the installed `smtp` transport to `smtp://mailpit:1025`. Account activation/blocking can send immediate notices even with workers off; the kit requires this capture sink. Ensure ordinary Solr search works and the container can reach its own public HTTP(S) origin with valid TLS. No credentials, path prefix, query or fragment belong in that origin.
5. Leave optional polls and messaging as selected on the image. FEATURE lines record whether their cells are included. The kit installs nothing. Recreate the site for another run: `house_access_checks.started` prevents partial-fixture reuse.

From the kit directory on the orchestrator’s host:

```sh
bash house-access-run.sh \
  --container YOUR_DISPOSABLE_CONTAINER \
  --url YOUR_DISPOSABLE_SITE_ORIGIN \
  --results house-access-results-1112
```

The wrapper removes its temporary script/table copies. Fixtures and queued work remain for inspection. Discard the installation instead of enabling its worker later. Keep the settings flag out of production.

## What runs

Eleven personas cover the ten requested cases plus a separate safety removal. The visitor has no account. Staff receive only the named shipped roles. The recorded organizer belongs to neither new house.

Two members-only houses and one public/open group each get a page, post, comment, event and private-scheme page attachment; optional quick polls follow. The open group’s ordinary content is deliberately public. One optional DM joins two current A members.

Each departing person first authors an A page/post and comments on somebody else’s page. Real HTTP sessions open their own pages before membership removal, warming caches. Membership removal uses Group’s API under the leaver or organizer. The organizer adds later replies afterwards. No synthetic departure flags are written.

**Safety setup:** the supplied hub has no implemented safety-close action to call. The runner prints `FAIL ... item=safety_close_setup`, continues observations, and cannot pass overall. Wire that fixture to the real reviewed action when available. An ordinary removal cannot prove the safety choice worked.

Every persona/item receives real entity access checks and HTTP requests. Attachments use `download`; update/delete checks exercise access handlers without changing content. Group fronts, streams and member lists also receive route checks. Password-form login verifies `/user` redirects to the intended account.

Search renders the shipped `search_all:page` View and requests `/search/all/<unique-word>`. Only a link to the fixture counts, not an echoed search word. Home checks render `activity_stream:block_stream_homepage` with normal filters and all rows, and request the actual home stream. House-name markers separately catch metadata exposure. Only in-process home pagination is removed.

The runner drains only the three activity-producer queues and indexes/commits only `social_all` on Solr. It runs no mail, digest, Advanced Queue, import, cron or AI-index worker.

## Read the table

Expected values come from recorded decisions, independently of observed permissions:

| Columns | Meaning |
|---|---|
| `a`, `b`, `public` | Ordinary content reading: house members read their house; outsiders and non-member staff do not. Published public fixtures are positive controls. |
| `structure_a/b`, `open_structure` | Group front/stream/member-list access; former-author and open-group structure rights remain undecided. |
| `dm` | Participants alone read the conversation/message. |
| `own_retained`, `comment_only` | Former authors retain their page/post and later replies; commenting alone gives no retained access. Safety closure denies reading. |
| `poll_a/b`, `poll_open` | Private-house boundary; open-group poll policy undecided. |
| `listing_a/b/public` | Search exposure; former-author search and guaranteed public placement remain undecided. |
| `retained_attachment/listing` | Ordinary former-author rights undecided; safety closure expects denial. |
| `feed_when_readable` | Read rights do not promise personalized-feed placement. Forbidden content must stay absent. |
| `write_a/b/public/dm` | Former authors lose edit/delete; positive editing grants remain undecided. |

Unavailable observations are FAIL/ERROR even for undecided policy. A broken listing or a successful direct response missing its fixture marker is an error, not proof of denial.

## Results and limits

`cells.log` contains PASS, FAIL or NOT DECIDED per cell, source/feature labels and a TOTAL. Output excludes passwords, sessions, cookies, form tokens, one-time links, HTTP bodies and raw exceptions. Credentials stay in memory; cleanup deletes fixture sessions and restores the organizer. A killed process cannot guarantee cleanup.

Exit 0 means no decided cell failed; it does not settle undecided policy or close I03. Exit 1 means a FAIL; exit 2 means setup/recording/cleanup was incomplete. Requests have timeouts and same-origin redirect checks, with a 15-minute request-start deadline. Queue/index loops are bounded.

File the image/source identity, exit status and `cells.log` in the existing run record. **Decision gaps:** open-group structure/polls, ordinary former-author attachments/search and guaranteed personalized-feed placement.

Source read, 2026-11-12, supplied export HEAD `dfea7a704f7e`: `/tmp/rm-edit/.planning/workstreams/v4/phases/25.3-group-templates/25.3-TOM-ANSWERS-1112.md` (TA-02; 03:52/04:03 leaver rulings), Job 84’s DM rule, and hub platform access hooks, organizer commands, house-privacy tests, quick-poll and message modules. The export has no CodeGraph index or installed dependencies. `/home/dev/Code/localnodes/fresh3-p222` supplied Open Social’s route/View definitions, core account-mail behavior and Search API Solr’s synchronous-commit call. No permissions are imported from that copy. Runtime route/schema compatibility remains unverified.
