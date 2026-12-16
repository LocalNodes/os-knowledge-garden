#!/usr/bin/env bash
cd /home/dev/orca/workspaces/fresh3-orca/departed-author
T=.planning/workstreams/v4/quick/261124-6xv-departed-author-fix-round-bulk-remove-te
M=html/modules/custom/localnodes_platform
source $T/bin/loadgate.sh
E="DDEV_NETWORK=ddev-ln-departed-author_default DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.5-ln-departed-author-built PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1"
run() { # log suite filter secs
  loadgate >/dev/null 2>&1
  { echo "date: $(date -u +%FT%TZ)"; echo "HEAD: $(git rev-parse HEAD)"; echo "HEAD-tree: $(git rev-parse 'HEAD^{tree}')"; echo "suite: $2  filter: $3"; echo "-----"; } > $T/logs/$1
  env $E timeout -k 10s $4 scripts/run-phpunit.sh --filter "$3" $M/tests/src/$2 >> $T/logs/$1 2>&1; echo "exit: $?" >> $T/logs/$1
}
run t1-green-unit.log Unit 'Departed|HouseInteractionControlsTest|HouseActivityFactoryTest|NewHouseMentionContextTest|MentionEligibilityTest' 600
run t2-green-forms.log Kernel DepartedAuthorDepartureFormsTest 900
run t1-green-notice.log Kernel NoticeSendAccessTest 900
run t1-green-card-read.log Kernel 'HousePrivateContentAccessTest|DepartedAuthorReadAccessTest|NewNodeHouseRelationshipsTest' 1500
echo done > $T/logs/.chain2-done
