#!/usr/bin/env bash
# The verdict of scripts/codex-review-gate.sh, with a stand-in `codex`: no network and no real review.
#   bash scripts/ops/tests/codex-review-gate.test.sh
set -uo pipefail
GATE="$(cd "$(dirname "$0")/../.." && pwd)/codex-review-gate.sh"
TMP="$(mktemp -d)"
trap 'rm -rf "$TMP"' EXIT
ID="01a2cef5-9db1-7bb3-a3ce-76355ce800d3"
SESSIONS="$TMP/home/sessions/2026/12/31"
mkdir -p "$TMP/bin" "$SESSIONS"
cat > "$TMP/bin/codex" <<'SH'
#!/usr/bin/env bash
printf 'OpenAI Codex\n--------\nsession id: %s\n--------\nuser\nchanges\ncodex\n%s\n' "$FAKE_ID" "$FAKE_ANSWER"
SH
chmod +x "$TMP/bin/codex"
git init -q "$TMP/repo"
cd "$TMP/repo" || exit 1
git config user.email test@example.invalid; git config user.name Test
echo one > f; git add f; git commit -qm one
echo two > f; git commit -qam two

passed=0; failed=0
# check <name> <expected exit> <text expected in the output> <answer> <stored review_output as JSON, or none> [<thread id in the event>]
check() {
  local name="$1" want="$2" text="$3" answer="$4" stored="$5" thread="${6:-$ID}" out rc
  rm -f "$SESSIONS"/*
  [ "$stored" = none ] || printf '%s\n' '{"type":"session_meta","payload":{}}' 'not json' \
    '{"type":"event_msg","payload":{"type":"item_completed","thread_id":"'"$thread"'","item":{"type":"ExitedReviewMode","review_output":'"$stored"'}}}' \
    '{"type":"event_msg","payload":{"type":"task_complete"}}' > "$SESSIONS/rollout-2026-12-31T18-55-33-$ID.jsonl"
  out="$(PATH="$TMP/bin:$PATH" CODEX_HOME="$TMP/home" CODEX_GATE='' CODEX_GATE_LOG="$TMP/log" FAKE_ID="$ID" FAKE_ANSWER="$answer" bash "$GATE" --base HEAD~1 2>&1)"; rc=$?
  if [ "$rc" -eq "$want" ] && grep -qF -- "$text" <<<"$out"; then
    passed=$((passed + 1)); echo "ok   - $name"
  else
    failed=$((failed + 1)); echo "FAIL - $name: exit $rc, wanted $want with \"$text\""; printf '%s\n' "$out" | sed 's/^/       /'
  fi
}
findings() { local p out=""; for p in "$@"; do out="$out,{\"title\":\"t\",\"priority\":$p}"; done; printf '[%s]' "${out#,}"; }
result() { printf '{"findings":%s,"overall_correctness":"%s"}' "$1" "$2"; }
PLAIN="The changes preserve reservation safety. All 33 queue tests passed."
CLEAN="$(result '[]' 'patch is correct')"

check "a clean stored result passes, whatever the wording" 0 "P0=0 P1=0 P2=0 P3=0" "$PLAIN" "$CLEAN"
check "stored findings below P1 pass" 0 "P0=0 P1=0 P2=2 P3=1" "$PLAIN" "$(result "$(findings 2 3 2)" 'patch is incorrect')"
check "a stored P1 blocks, also when the answer does not tag it" 1 "P0=0 P1=1 P2=1 P3=0" "$PLAIN" "$(result "$(findings 1 2)" 'patch is incorrect')"
check "a stored P0 blocks, also beside \"no issues\"" 1 "P0=1" "No issues found." "$(result "$(findings 0)" 'patch is correct')"
check "a P1 in the answer blocks, also when the stored result is clean" 1 "P1=1" "- [P1] Broken — f:1" "$CLEAN"
check "an answer that could not read the diff does not pass" 3 "could not inspect" "I could not read the diff." "$CLEAN"
check "nor one where the diff could not be read" 3 "could not inspect" "The diff could not be read, so no issues were found." "$CLEAN"
check "nor one that could not run git diff" 3 "could not inspect" "I was unable to run the git diff." "$CLEAN"
check "nor one that is blocked" 3 "could not inspect" "Review blocked: no access." "$CLEAN"
check "a test that could not run in the sandbox does not stop a clean stored result" 0 "P0=0 P1=0 P2=0 P3=0" "The multiplier is right. The new HTTP-based test could not run directly because the sandbox prohibits listening on localhost." "$CLEAN"
check "nor does something else that could not be inspected" 0 "P0=0 P1=0 P2=0 P3=0" "No actionable defects. Full verification is open because the published relayer image could not be inspected." "$CLEAN"
check "with nothing stored it does" 3 "could not inspect" "No issues found. The new test could not run directly." none
check "\"patch is incorrect\" with no finding does not pass" 3 "does not know how to read" "No issues found." "$(result '[]' 'patch is incorrect')"
check "an unknown verdict does not pass" 3 "does not know how to read" "No issues found." "$(result '[]' '')"
check "an unknown priority does not pass" 3 "does not know how to read" "No issues found." "$(result "$(findings null)" 'patch is correct')"
check "a stored result that is not an object does not pass" 3 "does not know how to read" "$PLAIN" '"text"'
check "another session's result is not used" 3 "no recognizable verdict" "$PLAIN" "$CLEAN" "00000000-0000-0000-0000-000000000000"
check "with nothing stored, unknown wording does not pass" 3 "no recognizable verdict" "$PLAIN" none
check "with nothing stored, \"no issues\" passes" 0 "P0=0 P1=0" "I found no issues in this change." none
check "with nothing stored, a tagged P1 blocks" 1 "P1=1" "- [P1] Broken — f:1" none
check "with nothing stored, a tagged P2 passes" 0 "P2=1" "- [P2] Small — f:1" none

echo "passed: $passed  failed: $failed"
[ "$failed" -eq 0 ]
