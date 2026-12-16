#!/usr/bin/env bash
# D4: pristine green run, then four guard mutants in DepartedAuthorAccess.php. Prints its own counts.
set -u
cd /home/dev/orca/workspaces/fresh3-orca/departed-author
T=.planning/workstreams/v4/quick/261124-6xv-departed-author-fix-round-bulk-remove-te
M=html/modules/custom/localnodes_platform
TARGET=$M/src/Access/DepartedAuthorAccess.php
A='Failed asserting|Test\.php:[0-9]+'
E="DDEV_NETWORK=ddev-ln-departed-author_default DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.5-ln-departed-author-built PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1"
echo "HEAD: $(git rev-parse HEAD)  tree: $(git rev-parse 'HEAD^{tree}')"
# 1. exactly four mutants
MUTANTS="m1-owner m2-created-before-departure m3-read-closed-canretain m4-read-closed-departedgroupids"
N=$(echo $MUTANTS | wc -w)
[ "$N" = 4 ] || { echo "mutant list has $N entries, expected 4"; exit 2; }
echo "mutant list: 4 entries"
# 2. pristine
PU='DepartedAuthorAccessTest::testAnotherMembersPageDoesNotBecomeReadable|DepartedAuthorAccessTest::testRetainedPageMustExistByTheRecordedDeparture|DepartedAuthorAccessTest::testSafetyClosureIsExplicitAndExcludesOnlyThatHouse'
PK='HousePrivateContentAccessTest::testRemovedWriterReadsNobodyElsesWords|HousePrivateContentAccessTest::testSafetyRemovalClosesTheWritersReading|DepartedAuthorReadAccessTest::testLaterCreatedPageDoesNotOpenThroughTheOwnerFieldOrAListing|DepartedAuthorReadAccessTest::testBlockedFormerAuthorHasNoRetainedReadingOrListingException|DepartedAuthorReadAccessTest::testDepartedAuthorCanReadThePageAndLaterRepliesButCannotChangeIt'
PRC=0
source $T/bin/loadgate.sh
loadgate
env $E timeout -k 10s 600 scripts/run-phpunit.sh --filter "$PU" $M/tests/src/Unit > $T/logs/50-d4-pristine-unit.log 2>&1 || PRC=1
loadgate
env $E timeout -k 10s 1500 scripts/run-phpunit.sh --filter "$PK" $M/tests/src/Kernel > $T/logs/51-d4-pristine-kernel.log 2>&1 || PRC=1
grep -E '^(OK|Tests:)' $T/logs/50-d4-pristine-unit.log $T/logs/51-d4-pristine-kernel.log
echo "pristine: rc=$PRC"
[ "$PRC" = 0 ] || { echo "pristine run not green; stop"; exit 3; }
run() { # id suite filter testregex logname
  bash $T/bin/mutate-run.sh $TARGET "$1" "$5" "$2" "$3" "$4" "$A" 2>&1 | grep -E '^verdict' | sed "s/^/  $5: /"
}
v() { grep -h '^verdict:' $T/logs/$1 | tail -1; }
CAUGHT=0; BAD=0
res() { # id logs...
  local id=$1; shift; local ok=1
  for l in "$@"; do case "$(v $l)" in "verdict: CAUGHT") ;; *) ok=0;; esac; done
  if [ $ok = 1 ]; then CAUGHT=$((CAUGHT+1)); echo "mutant $id: caught (stages: $*)"; else BAD=$((BAD+1)); echo "mutant $id: NOT CAUGHT ($(for l in "$@"; do echo -n "$l=$(v $l | sed 's/verdict: //') "; done))"; fi
}
# M1 owner: unit then kernel (kernel always run)
run m1-owner Unit 'DepartedAuthorAccessTest::testAnotherMembersPageDoesNotBecomeReadable' 'testAnotherMembersPageDoesNotBecomeReadable' 52-m1-owner-unit.log
run m1-owner Kernel 'HousePrivateContentAccessTest::testRemovedWriterReadsNobodyElsesWords' 'testRemovedWriterReadsNobodyElsesWords' 53-m1-owner-kernel.log
res M1-owner 52-m1-owner-unit.log 53-m1-owner-kernel.log
# M2 created-before-departure: unit + kernel
run m2-created-before-departure Unit 'DepartedAuthorAccessTest::testRetainedPageMustExistByTheRecordedDeparture' 'testRetainedPageMustExistByTheRecordedDeparture' 54-m2-created-unit.log
run m2-created-before-departure Kernel 'DepartedAuthorReadAccessTest::testLaterCreatedPageDoesNotOpenThroughTheOwnerFieldOrAListing' 'testLaterCreatedPageDoesNotOpenThroughTheOwnerFieldOrAListing' 55-m2-created-kernel.log
res M2-created-before-departure 54-m2-created-unit.log 55-m2-created-kernel.log
# M3 read_closed in canRetainView: unit then kernel
run m3-read-closed-canretain Unit 'DepartedAuthorAccessTest::testSafetyClosureIsExplicitAndExcludesOnlyThatHouse' 'testSafetyClosureIsExplicitAndExcludesOnlyThatHouse' 56-m3-readclosed-unit.log
run m3-read-closed-canretain Kernel 'HousePrivateContentAccessTest::testSafetyRemovalClosesTheWritersReading' 'testSafetyRemovalClosesTheWritersReading' 57-m3-readclosed-kernel.log
res M3-read-closed-canRetainView 56-m3-readclosed-unit.log 57-m3-readclosed-kernel.log
# M4 read_closed in departedGroupIds: kernel listing assertions (whole classes that list)
run m4-read-closed-departedgroupids Kernel 'HousePrivateContentAccessTest::testSafetyRemovalClosesTheWritersReading|DepartedAuthorReadAccessTest' 'HousePrivateContentAccessTest::testSafetyRemovalClosesTheWritersReading|DepartedAuthorReadAccessTest::' 58-m4-readclosed-listing-kernel.log
res M4-read-closed-departedGroupIds 58-m4-readclosed-listing-kernel.log
echo "caught $CAUGHT of 4"
echo "uncaught/anchor errors: $BAD of 4"
