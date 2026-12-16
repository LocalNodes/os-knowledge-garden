#!/usr/bin/env bash
set -u
cd /home/dev/orca/workspaces/fresh3-orca/departed-author
T=.planning/workstreams/v4/quick/261124-6xv-departed-author-fix-round-bulk-remove-te
bash $T/bin/swap-run.sh main 25-d3-card-on-main-module.log Kernel HousePrivateContentAccessTest > /dev/null 2>&1
bash $T/bin/swap-run.sh HEAD 26-d3-card-on-head.log Kernel HousePrivateContentAccessTest > /dev/null 2>&1
echo done > $T/logs/.d3-done
