#!/usr/bin/env bash
# D3b: one mutant per claimed fix-round fix, reverted to its a06e24be text. Verdicts: CAUGHT = red by assertion.
set -u
cd /home/dev/orca/workspaces/fresh3-orca/departed-author
T=.planning/workstreams/v4/quick/261124-6xv-departed-author-fix-round-bulk-remove-te
M=html/modules/custom/localnodes_platform
A='Failed asserting|Test\.php:[0-9]+'
r() { # id target suite filter testregex assertregex logname
  echo "== $7"; bash $T/bin/mutate-run.sh "$M/$2" "$1" "$7" "$3" "$4" "$5" "$6" 2>&1 | grep -E 'verdict|ANCHOR|DIRTY'
}
r b1-predelete-record-removal localnodes_platform.module Kernel 'DepartedAuthorDepartureFormsTest::testActualBulkDeleteActionRecordsEachRemoval' 'testActualBulkDeleteActionRecordsEachRemoval' 'The bulk action reaches the actual relationship predelete hook' 30-b1-kernel-bulk-predelete.log
r b2-created-before-departure src/Access/DepartedAuthorAccess.php Unit 'DepartedAuthorAccessTest::testRetainedPageMustExistByTheRecordedDeparture' 'testRetainedPageMustExistByTheRecordedDeparture' "$A" 31-b2-unit-created-before-departure.log
r b2-created-before-departure src/Access/DepartedAuthorAccess.php Kernel 'DepartedAuthorReadAccessTest::testLaterCreatedPageDoesNotOpenThroughTheOwnerFieldOrAListing' 'testLaterCreatedPageDoesNotOpenThroughTheOwnerFieldOrAListing' "$A" 32-b2-kernel-created-before-departure.log
r b3-listing-before-departure src/QueryAccess/PrivateHouseQuerySubscriber.php Kernel 'DepartedAuthorReadAccessTest::testLaterCreatedPageDoesNotOpenThroughTheOwnerFieldOrAListing' 'testLaterCreatedPageDoesNotOpenThroughTheOwnerFieldOrAListing' "$A" 33-b3-kernel-listing-before-departure.log
r b4-blocked-access src/Access/DepartedAuthorAccess.php Unit 'DepartedAuthorAccessTest::testBlockedAuthorCannotUseRetainedReading' 'testBlockedAuthorCannotUseRetainedReading' "$A" 34-b4-unit-blocked-access.log
r b4-blocked-access src/Access/DepartedAuthorAccess.php Kernel 'DepartedAuthorReadAccessTest::testBlockedFormerAuthorHasNoRetainedReadingOrListingException' 'testBlockedFormerAuthorHasNoRetainedReadingOrListingException' "$A" 35-b4-kernel-blocked-access.log
r b5-blocked-listing src/Access/DepartedAuthorAccess.php Kernel 'DepartedAuthorReadAccessTest::testBlockedFormerAuthorHasNoRetainedReadingOrListingException' 'testBlockedFormerAuthorHasNoRetainedReadingOrListingException' "$A" 36-b5-kernel-blocked-listing.log
r b6-blocked-notice src/Render/DepartedAuthorNotice.php Unit 'DepartedAuthorNoticeTest::testMemberNoticeDoesNotPromiseReadingForABlockedAuthor' 'testMemberNoticeDoesNotPromiseReadingForABlockedAuthor' "$A" 37-b6-unit-blocked-notice.log
r b7-notice-early-return src/Render/DepartedAuthorNotice.php Unit 'DepartedAuthorNoticeTest::testPublicPageDoesNotAcquireHouseCacheMetadata' 'testPublicPageDoesNotAcquireHouseCacheMetadata' "$A" 38-b7-unit-notice-early-return.log
r b8a-controls-entity-early-return src/Comment/HouseInteractionControls.php Unit 'HouseInteractionControlsTest::testPublicEntityAndCommentLinksKeepTheirExistingCacheScope' 'testPublicEntityAndCommentLinksKeepTheirExistingCacheScope' "$A" 39-b8a-unit-controls-entity.log
r b8b-controls-comment-early-return src/Comment/HouseInteractionControls.php Unit 'HouseInteractionControlsTest::testPublicEntityAndCommentLinksKeepTheirExistingCacheScope' 'testPublicEntityAndCommentLinksKeepTheirExistingCacheScope' "$A" 40-b8b-unit-controls-comment.log
r b9-memo-read-write src/Mail/GroupNoticeCleanup.php Unit 'DepartedAuthorAccessTest::testDepartureEnumerationIsMemoisedAndLocalMutationsRefreshIt' 'testDepartureEnumerationIsMemoisedAndLocalMutationsRefreshIt' "$A" 41-b9-unit-memo.log
r b10-memo-invalidation src/Mail/GroupNoticeCleanup.php Unit 'DepartedAuthorAccessTest::testDepartureEnumerationIsMemoisedAndLocalMutationsRefreshIt' 'testDepartureEnumerationIsMemoisedAndLocalMutationsRefreshIt' "$A" 42-b10-unit-memo-invalidation.log
r b11-factory-delivery-rule src/Activity/HouseActivityFactory.php Unit 'HouseActivityFactoryTest' 'HouseActivityFactoryTest::' "$A" 43-b11-unit-factory-delivery.log
# a06e24be aggregate (all non-test module paths at the feature commit, tests of HEAD)
echo "== 44"; bash $T/bin/swap-run.sh a06e24be 44-agg-a06e24be-unit.log Unit 'DepartedAuthorAccessTest|DepartedAuthorNoticeTest|HouseInteractionControlsTest|HouseActivityFactoryTest' >/dev/null 2>&1
echo "== 45"; bash $T/bin/swap-run.sh a06e24be 45-agg-a06e24be-kernel.log Kernel 'DepartedAuthorDepartureFormsTest|DepartedAuthorReadAccessTest' >/dev/null 2>&1
echo done > $T/logs/.d3b-done
