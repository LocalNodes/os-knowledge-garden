#!/usr/bin/env bash
cd /home/dev/orca/workspaces/fresh3-orca/departed-author
T=.planning/workstreams/v4/quick/261124-6xv-departed-author-fix-round-bulk-remove-te
bash $T/bin/swap-run.sh HEAD 26-d3-card-on-head.log Kernel HousePrivateContentAccessTest > /dev/null 2>&1
bash $T/bin/d3b-driver.sh > $T/logs/d3b-driver.out 2>&1
echo done > $T/logs/.chain1-done
