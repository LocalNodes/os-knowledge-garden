#!/usr/bin/env bash
# Usage: swap-run.sh <source-rev> <log-name> <Kernel|Unit> <filter> [paths...]
# Swap module paths to <source-rev>, run phpunit, restore from HEAD (EXIT trap), assert clean.
set -euo pipefail
REV="$1"; LOGN="$2"; SUITE="$3"; FILTER="$4"; shift 4
ROOT=$(git rev-parse --show-toplevel); cd "$ROOT"
MOD=html/modules/custom/localnodes_platform
LOGDIR="$ROOT/.planning/workstreams/v4/quick/261124-6xv-departed-author-fix-round-bulk-remove-te/logs"
LOG="$LOGDIR/$LOGN"
mkdir -p "$LOGDIR"
if [ -n "$(git status --porcelain -- $MOD)" ]; then echo "module not clean" >&2; exit 3; fi
source "$(dirname "$0")/loadgate.sh"; GATE=$(loadgate 2>&1 | tail -1)
if [ "$#" -gt 0 ]; then PATHS="$*"; else
  PATHS=$(cd $MOD && ls -d * | grep -v '^tests$' | sed "s|^|$MOD/|")
fi
SRC=$(git rev-parse "$REV^{commit}")
CMD="DDEV_NETWORK=ddev-ln-departed-author_default DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.5-ln-departed-author-built PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 timeout -k 10s 1500 scripts/run-phpunit.sh --filter '$FILTER' $MOD/tests/src/$SUITE"
{
  echo "date: $(date -u +%FT%TZ)"
  echo "HEAD: $(git rev-parse HEAD)"
  echo "HEAD-tree: $(git rev-parse 'HEAD^{tree}')"
  echo "swap-source: $REV = $SRC"
  echo "swapped-paths: $(echo $PATHS | tr '\n' ' ')"
  echo "filter: $FILTER"
  echo "loadgate: $GATE"
  echo "command: $CMD"
  echo "-----"
} > "$LOG"
restore() {
  git restore --source=HEAD --staged --worktree --no-overlay -- $PATHS || true
  S=$(git status --porcelain -- $MOD); D=$(git diff HEAD --stat -- $MOD)
  if [ -z "$S" ] && [ -z "$D" ]; then echo "restore: clean" >> "$LOG"; else echo "restore: DIRTY" >> "$LOG"; echo "$S" >> "$LOG"; exit 9; fi
}
trap restore EXIT
git restore --source="$SRC" --staged --worktree --no-overlay -- $PATHS
if ! git diff --quiet "$SRC" -- $PATHS; then echo "SWAP-NOT-APPLIED" | tee -a "$LOG"; exit 5; fi
set +e
eval "$CMD" 2>&1 | tee -a "$LOG"
RC=${PIPESTATUS[0]}
set -e
echo "exit: $RC" >> "$LOG"
exit 0
