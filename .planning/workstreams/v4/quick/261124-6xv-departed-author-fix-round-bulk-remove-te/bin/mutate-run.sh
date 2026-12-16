#!/usr/bin/env bash
# Usage: mutate-run.sh <target-file> <mutant-id> <log-name> <Kernel|Unit> <filter> <test-regex> <assertion-regex>
# CAUGHT = one PHPUnit *failure* block (not an error) whose header matches <test-regex> and whose body matches <assertion-regex>.
# Mutant text: bin/mutants/<id>.old and <id>.new. Single-anchor replace, copy-aside restore.
set -euo pipefail
TARGET="$1"; ID="$2"; LOGN="$3"; SUITE="$4"; FILTER="$5"; EXPECT_T="$6"; EXPECT_M="$7"
ROOT=$(git rev-parse --show-toplevel); cd "$ROOT"
MOD=html/modules/custom/localnodes_platform
TD="$ROOT/.planning/workstreams/v4/quick/261124-6xv-departed-author-fix-round-bulk-remove-te"
LOG="$TD/logs/$LOGN"
mkdir -p "$TD/logs"
if [ -n "$(git status --porcelain -- $MOD)" ]; then echo "module not clean" >&2; exit 3; fi
source "$(dirname "$0")/loadgate.sh"; GATE=$(loadgate 2>&1 | tail -1)
if ! git diff --quiet HEAD -- "$TARGET"; then echo "target dirty" >&2; exit 3; fi
CMD="DDEV_NETWORK=ddev-ln-departed-author_default DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.5-ln-departed-author-built PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 timeout -k 10s 1500 scripts/run-phpunit.sh --filter '$FILTER' $MOD/tests/src/$SUITE"
{
  echo "date: $(date -u +%FT%TZ)"
  echo "HEAD: $(git rev-parse HEAD)"
  echo "HEAD-tree: $(git rev-parse 'HEAD^{tree}')"
  echo "mutant: $ID on $TARGET"
  echo "old: $(cat $TD/bin/mutants/$ID.old)"
  echo "new: $(cat $TD/bin/mutants/$ID.new)"
  echo "filter: $FILTER"
  echo "expect-test: $EXPECT_T"
  echo "expect-assertion: $EXPECT_M"
  echo "loadgate: $GATE"
  echo "command: $CMD"
  echo "-----"
} > "$LOG"
ASIDE=$(mktemp)
cp "$TARGET" "$ASIDE"
restore() {
  cp "$ASIDE" "$TARGET"; rm -f "$ASIDE"
  if git diff --quiet HEAD -- "$TARGET" && [ -z "$(git status --porcelain -- $MOD)" ]; then echo "restore: clean" >> "$LOG"; else echo "restore: DIRTY" >> "$LOG"; exit 9; fi
}
trap restore EXIT
if ! python3 -I - "$TARGET" "$TD/bin/mutants/$ID.old" "$TD/bin/mutants/$ID.new" <<'PY'
import sys
t, o, n = sys.argv[1:4]
s = open(t).read(); old = open(o).read().rstrip('\n'); new = open(n).read().rstrip('\n')
if s.count(old) != 1:
    print("ANCHOR-ERROR: count=%d" % s.count(old)); sys.exit(4)
open(t, 'w').write(s.replace(old, new))
PY
then echo "ANCHOR-ERROR" | tee -a "$LOG"; echo "verdict: ANCHOR-ERROR" >> "$LOG"; exit 4; fi
set +e
eval "$CMD" 2>&1 | tee -a "$LOG" >/dev/null
RC=${PIPESTATUS[0]}
set -e
echo "exit: $RC" >> "$LOG"
BODY=$(sed -n '/^-----$/,$p' "$LOG")
V=$(printf '%s\n' "$BODY" | python3 -I -c '
import re, sys
t_re, m_re, rc = sys.argv[1], sys.argv[2], sys.argv[3]
text = sys.stdin.read()
if rc == "0":
    print("SURVIVED"); sys.exit()
# Failures section: from "There w.. N failure(s):" up to the next "There w.." or "FAILURES!"/"ERRORS!".
m = re.search(r"^There w(?:as|ere) \d+ failures?:\n(.*?)(?=^There w(?:as|ere) \d+ (?:errors?|failures?):|^FAILURES!|^ERRORS!|\Z)", text, re.M | re.S)
caught = False
if m:
    blocks = re.split(r"^(?=\d+\) )", m.group(1), flags=re.M)
    for b in blocks:
        if not re.match(r"\d+\) ", b): continue
        head = b.split("\n", 1)[0]
        if re.search(t_re, head) and re.search(m_re, b):
            caught = True; break
if caught: print("CAUGHT")
elif re.search(r"^There w(?:as|ere) \d+ errors?:", text, re.M): print("CAUGHT-BY-ERROR (not counted)")
else: print("OTHER-FAILURE (not counted)")
' "$EXPECT_T" "$EXPECT_M" "$RC")
echo "verdict: $V" | tee -a "$LOG"
exit 0
