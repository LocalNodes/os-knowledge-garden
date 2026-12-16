# Threat check: a leaver keeps reading what they wrote

The rule (register G4, owner, 11-12): he asked whether a person who left could simply lose edit and delete but keep read access, since the pages seem to be their IP. G5 (he agreed to both): pages a leaver only commented on stay closed; an organizer removing someone for safety can close their reading too (off by default).

The grant is narrow. `DepartedAuthorAccess` gives `view` only, and only when all of these hold:
- the account is active;
- it owns the page, and owned it in that house when it left (recorded at departure);
- the page was created at or before the recorded departure from that house;
- the person is not a current member;
- their reading in that house has not been closed for safety.

Comments are reached through their parent page. Every other private-house rule from main is unchanged: site roles never read a house they are not in.

| Who could misuse it, and how | What stops it | Test (kernel unless noted) | Walk (2026-11-24, local site) |
|---|---|---|---|
| A removed member reads other people's pages in the house | The grant needs ownership. Other pages fall back to main's members-only rule. | `HousePrivateContentAccessTest::testRemovedWriterReadsNobodyElsesWords` | Someone else's page: 403 |
| …reads through comments: their own comment on someone else's page | A comment's access follows its parent page, and they don't own that page (G5) | `DepartedAuthorReadAccessTest::testCommentingOnAnotherPageDoesNotRetainReading` | Page they only commented on: 403. Their comment opened directly: 403 |
| …reads through threads or listings: the house stream, listings, search | The node query subscriber adds the same owner, created-before-departure and not-closed checks, and keeps the house check on every other row. The house stream still requires membership. | `HousePrivateContentAccessTest::testAccessCheckedListingsHidePrivateText`, `DepartedAuthorReadAccessTest::testLaterCreatedPageDoesNotOpenThroughTheOwnerFieldOrAListing`, `testReadOnlyAuthorListingDoesNotDependOnEditOwnPermission` | House stream: 403 |
| …reads through activity: personal notices, or the stream items of the pages they wrote | A former member is never given a new personal notice (`HouseActivityFactory`). Reading one's own page does not reopen an old notification (`HouseActivityAccess`). Stream metadata is members-only. | `HousePrivateDepartureNoticeTest` (factory refuses even a real context naming the former author), `HousePrivateActivityStreamTest::testLeavingAHouseClosesAnAlreadyCachedHomeStream`, unit `HouseActivityFactoryTest` | n/a |
| …gets in by rewriting the owner field: a page made later, or an older page handed to them after they left (HIGH from the outside read of `bf4f0358`, fixed) | The created-before-departure check, plus a record of exactly which pages and posts they owned in the house at departure (`GroupNoticeCleanup::remove()` stores it; `canRetainView()` and the listing exception both require it) | `testLaterCreatedPageDoesNotOpenThroughTheOwnerFieldOrAListing` (mutant M2 caught), `DepartedAuthorReadAccessTest::testOlderPageHandedOverAfterLeavingDoesNotOpen` (page, listing and post; red on `bf4f0358`) | n/a |
| …keeps writing: comments, AJAX replies, likes, mentions, new posts | Write paths are closed one by one. The grant is `view` only. | `DepartedAuthorInteractionTest` (5 methods) | No comment form on their own page |
| A blocked account keeps reading | The active-account check | `testBlockedFormerAuthorHasNoRetainedReadingOrListingException` | n/a |
| Someone re-reads content after a safety removal | The `read_closed` marker, set at removal or later by a house organizer through `/group/{group}/former-members/{user}/close-reading`. Access is checked again at submit, it can't be reopened, and only rejoining restores member access. | `HousePrivateContentAccessTest::testSafetyRemovalClosesTheWritersReading`, `DepartedAuthorReadAccessTest::testSafetyRemovalClosesRetainedReadingAndRejoinRestoresMembership`, `DepartedAuthorDepartureFormsTest::testAfterTheFactSafetyCloseOnlyForAHouseOrganizerAboutAFormerMember` (mutant M3/M4 caught) | After the organizer's close: own page 403, reply 403. Form refused the second time |
| A removal made through bulk "Remove members" counts as a self-leave and skips the safety choice | The predelete hook records a removal whenever someone else ends the membership | `testActualBulkDeleteActionRecordsEachRemoval` (real VBO action; red with the old predelete hook) | n/a |
| An ordinary member, or a site role alone, closes someone's reading | The close form is open only to current house managers, about a former member | `testAfterTheFactSafetyCloseOnlyForAHouseOrganizerAboutAFormerMember` | Ordinary member is redirected to the stream with no form |
| A site manager who is not a member uses the leaver rule as a back door | The grant is for the author only; site roles get nothing extra | `HousePrivateContentAccessTest::testNonMemberSiteStaffReadNoneOfIt` | Site manager: 403 on all six pages |
| The fix itself drops a current member's access (found this round, HIGH) | The mention check now reads the house list from a copy, so a page's next save no longer deletes its house relationships | `NewNodeHouseRelationshipsTest` (red without the fix), main's `NoticeSendAccessTest` unchanged and green | n/a |

## Left as todos (below HIGH)

- `.planning/todos/pending/2026-11-24-retained-comment-formatters-public-cache.md`: per-user cache metadata on public comment fields (LOW, both outside reads).

- `.planning/todos/pending/2026-11-24-departed-author-two-house-member-line.md`: a page in two houses shows no "can still read" line to members of the other house.
- `.planning/todos/pending/2026-11-24-departed-groups-memo-stale-in-long-processes.md`: in a long cron or queue run, the departure memo can be stale. It can only under-list a leaver's own page, or keep a listing exception for someone who has rejoined. It can't widen a current member's access or reopen a closed reading.
- `.planning/todos/pending/2026-11-24-social-group-computed-groups-field-resave.md`: the Open Social behaviour behind this round's HIGH, for an upstream issue.

## Known limit of the evidence

`testNonMemberSiteStaffReadNoneOfIt` is red on main only at its precondition, which is that the author can read. Main is stricter than G4. No mutant turns its denial red, because the denial is main's own rule and not the new code's.
