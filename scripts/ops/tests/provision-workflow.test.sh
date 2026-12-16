#!/usr/bin/env bash
# Tests for .github/workflows/provision-instance.yml (PR #26 review fixes).
#
# Each case extracts the real `run:` block of a workflow step (via Ruby's YAML parser) and
# runs it as GitHub does (bash --noprofile --norc -eo pipefail) with a fake `curl` and a
# no-op `sleep` on PATH. No network, no Coolify, no secrets.
#
# The workflow's pinned sign-up origin (top-level env SIGNUP_ORIGIN, https://localnodes.xyz) is
# replaced in every run by the fake's https://cb.test, the same way COOLIFY_API becomes
# coolify.test; teardown-workflow.test.sh does the same. The contract checks near the end read
# the real literal and compare it with teardown-instance.yml and with the callback_url that
# localnodes-onboarding's dispatcher sends (${ONBOARDING_DIR:-../localnodes-onboarding}).
#
# Usage: bash scripts/ops/tests/provision-workflow.test.sh
set -u

HERE="$(cd "$(dirname "$0")" && pwd)"
REPO="$(cd "$HERE/../../.." && pwd)"
WF="${WF:-$REPO/.github/workflows/provision-instance.yml}"  # override to test another copy
WORK="$(mktemp -d)"
trap 'rm -rf "$WORK"' EXIT

PASS=0
FAIL=0
ok()   { PASS=$((PASS + 1)); echo "ok   - $1"; }
nok()  { FAIL=$((FAIL + 1)); echo "FAIL - $1"; }
check() { if eval "$2"; then ok "$1"; else nok "$1"; fi; }
# no_writes_at_all: requests.log has no PATCH, POST or DELETE
no_writes_at_all() { ! grep -qE "^(PATCH|POST|DELETE) " "$WORK/state/requests.log"; }
# The six secret names: written only by the run that creates the site
SIX_SECRETS='DRUPAL_ADMIN_PASS|DB_PASSWORD|DB_ROOT_PASSWORD|DRUPAL_HASH_SALT|SPONSOR_RELAYER_PRIVATE_KEY|SPONSOR_RELAYER_TOKEN'
# The three refusal lines of check_secret, by key
line_missing() { printf '%s' "::error::This app's settings do not show $1 as held. Only the run that creates a site writes its keys and passwords: create the site again, or the site's owner must place the key. Nothing was stored or sent."; }
line_taken()   { printf '%s' "::error::The app this run just created already shows a value for $1, so this run does not write it. Nothing was stored or sent."; }
line_unclear() { printf '%s' "::error::This app's settings did not clearly show $1. Nothing was stored or sent."; }

# Provision contract v1 fixtures (23-03 interfaces block)
PID="k3Jx9_Qm-2LpWv7RtYd4Nz"
SECRET="shared-callback-secret"
MANIFEST_SITE="Fern Hollow Commons"
MANIFEST_EMAIL="organizer@fernhollow.example"
MANIFEST_HOST="reports@host.example"
# The four community texts (23-33) as base64url JSON, as the manifest carries them (23-34).
SEED_B64="eyJhYm91dCI6IkZlcm4gSG9sbG93IENvbW1vbnMgaXMgYSBuZWlnaGJvcmhvb2QgZ3JvdXAgdGhhdCBzaGFyZXMgdG9vbHMgYW5kIG1lYWxzLiIsImdyb3VwX2Rlc2NyaXB0aW9uIjoiTmVpZ2hib3JzIG9mIEZlcm4gSG9sbG93IHNoYXJpbmcgdG9vbHMsIG1lYWxzIGFuZCByZXBhaXIgZGF5cy4iLCJhc3Npc3RhbnRfY29udGV4dCI6IkZlcm4gSG9sbG93IENvbW1vbnMgaXMgYSBuZWlnaGJvcmhvb2QgZ3JvdXAgdGhhdCBzaGFyZXMgdG9vbHMgYW5kIHBsYW5zIHJlcGFpciBkYXlzLiIsIndlbGNvbWVfcG9zdCI6IldlbGNvbWUgdG8gRmVybiBIb2xsb3cgQ29tbW9ucy4gU2F5IGhlbGxvIGFuZCB0ZWxsIHVzIHdoYXQgeW91IGNhbiBsZW5kLiJ9"
TOKEN="$(printf '%s' "$PID" | openssl dgst -sha256 -hmac "$SECRET" -r | cut -d' ' -f1)"

# Fake binaries
mkdir -p "$WORK/bin"
cp "$HERE/fake-curl.py" "$WORK/bin/curl"
chmod +x "$WORK/bin/curl"
printf '#!/bin/sh\nexit 0\n' > "$WORK/bin/sleep"
chmod +x "$WORK/bin/sleep"

# The workflow is converted to JSON once (Ruby or, where Ruby is missing, Python with PyYAML),
# and every query below is plain jq. YAML reads a bare `on:` key as boolean true, so it
# arrives as "true" in the JSON.
if command -v ruby >/dev/null 2>&1; then
  ruby -ryaml -rjson -e 'puts JSON.generate(YAML.load_file(ARGV[0]))' "$WF" > "$WORK/wf.json"
else
  python3 -c 'import json, sys, yaml; print(json.dumps(yaml.safe_load(open(sys.argv[1]))))' "$WF" > "$WORK/wf.json"
fi || { echo "FAIL - could not parse $WF as YAML (needs ruby, or python3 with PyYAML)"; exit 1; }

step_script() {  # step_script NAME -> the step's run: text on stdout, nonzero when there is no such step
  jq -j --arg n "$1" '[.jobs.provision.steps[] | select(.name == $n)] | if length == 0 then (("no step " + $n + "\n") | halt_error(1)) else .[0].run end' "$WORK/wf.json"
}

# The compose defaults of the four generated secrets, read from docker-compose.yaml (${KEY:-default}), never typed here.
COMPOSE_FILE="${COMPOSE_FILE:-$REPO/docker-compose.yaml}"
compose_default() {  # compose_default KEY -> the default docker-compose.yaml gives the key; nonzero when it names none
  local d
  d="$(grep -m1 -oE "\\\$\\{$1:-[^}]*\\}" "$COMPOSE_FILE")" || return 1
  d="${d#\$\{$1:-}"
  printf '%s' "${d%\}}"
}
COMPOSE_DEFAULTS='{}'
for k in DRUPAL_ADMIN_PASS DB_PASSWORD DB_ROOT_PASSWORD DRUPAL_HASH_SALT; do
  d="$(compose_default "$k")" || { FAIL=$((FAIL + 1)); echo "FAIL - docker-compose.yaml names no default for $k"; continue; }
  COMPOSE_DEFAULTS="$(jq -c --arg k "$k" --arg v "$d" '. + {($k): $v}' <<<"$COMPOSE_DEFAULTS")"
done

# A fresh Coolify app as the compose parse leaves it: compose defaults, one duplicate of a plain setting, the fee
# wallet rows empty (the token's twice), and a preview copy of the admin password. Every one of the six key and
# password names is listed, so the creating run's wait for the compose file ends at once.
reset_state() {
  rm -rf "$WORK/state"; mkdir -p "$WORK/state"
  cat > "$WORK/state/envs.json" <<'JSON'
[
 {"uuid":"u1","key":"DEMO_MODULE","value":"localnodes_demo","is_preview":false},
 {"uuid":"u2","key":"DRUPAL_SITE_NAME","value":"LocalNodes","is_preview":false},
 {"uuid":"u3","key":"DRUPAL_ADMIN_PASS","value":"FROM-COMPOSE","is_preview":false},
 {"uuid":"u4","key":"IMAGE_TAG","value":"latest","is_preview":false},
 {"uuid":"u5","key":"DB_PASSWORD","value":"FROM-COMPOSE","is_preview":false},
 {"uuid":"u6","key":"DB_ROOT_PASSWORD","value":"FROM-COMPOSE","is_preview":false},
 {"uuid":"u7","key":"DRUPAL_HASH_SALT","value":"FROM-COMPOSE","is_preview":false},
 {"uuid":"u8","key":"GEMINI_API_KEY","value":"","is_preview":false},
 {"uuid":"u9","key":"DRUPAL_SITE_NAME","value":"LocalNodes","is_preview":false},
 {"uuid":"u10","key":"SPONSOR_RELAYER_PRIVATE_KEY","value":"","is_preview":false},
 {"uuid":"u11","key":"SPONSOR_RELAYER_TOKEN","value":"","is_preview":false},
 {"uuid":"u12","key":"SPONSOR_RELAYER_TOKEN","value":"","is_preview":false},
 {"uuid":"p3","key":"DRUPAL_ADMIN_PASS","value":"FROM-COMPOSE","is_preview":true}
]
JSON
  D="$COMPOSE_DEFAULTS" jq '(env.D | fromjson) as $d | map(if .value == "FROM-COMPOSE" then .value = $d[.key] else . end)' \
    "$WORK/state/envs.json" > "$WORK/e.json" && mv "$WORK/e.json" "$WORK/state/envs.json"
  : > "$WORK/state/requests.log"
  : > "$WORK/state/bodies.log"
  : > "$WORK/state/auth.log"
  cat > "$WORK/state/manifest.json" <<JSON
{"provision_id":"$PID","subdomain":"demo","site_name":"$MANIFEST_SITE","organizer_email":"$MANIFEST_EMAIL",
 "topic_types_b64":"WyJHYXJkZW5zIl0","community_seed":"$SEED_B64","ai_provider":"gemini","ai_key_source":"platform",
 "host_report_email":"$MANIFEST_HOST","community_template":"housing_coop"}
JSON
  : > "$WORK/github_env"
  : > "$WORK/github_output"
  : > "$WORK/summary.md"
}
# seed_old_secrets: the app as a complete first provisioning left it, with real values the database was created with
# (the DB passwords, hash salt and admin password: every site holds these). A later run keeps them.
seed_old_secrets() {
  reset_state
  # an older host's second production row of the database password (u9), holding the same value; the fee wallet rows
  # are left to each case
  jq '[.[] | select(.uuid | IN("u9", "u10", "u11", "u12") | not)] + [{"uuid":"u9","key":"DB_PASSWORD","value":"changeme","is_preview":false}]' \
    "$WORK/state/envs.json" > "$WORK/e.json" && mv "$WORK/e.json" "$WORK/state/envs.json"
  jq 'map(if .key == "DB_PASSWORD" then .value = "olddbpass" elif .key == "DB_ROOT_PASSWORD" then .value = "oldrootpass"
            elif .key == "DRUPAL_HASH_SALT" then .value = "oldsalt" elif .key == "DRUPAL_ADMIN_PASS" and (.is_preview | not) then .value = "oldadminpass" else . end)' \
    "$WORK/state/envs.json" > "$WORK/e.json" && mv "$WORK/e.json" "$WORK/state/envs.json"
}

# run_step STEP SCENARIO [NAME=VALUE ...] -> sets RC, OUT (stdout+stderr)
# The Configure step gets CREATED_APP_UUID=app123 (the Create step's output in this run) unless the case passes REUSE=true
# or its own CREATED_APP_UUID (an empty one included).
run_step() {
  local name="$1" scenario="$2" own="CREATED_APP_UUID=app123" a; shift 2
  for a in "$@"; do case "$a" in REUSE=true|CREATED_APP_UUID=*) own="CREATED_APP_UUID=" ;; esac; done
  step_script "$name" > "$WORK/step.sh" || { RC=99; OUT="extract failed"; return; }
  OUT="$(cd "$WORK" && env -i PATH="$WORK/bin:/usr/bin:/bin:/opt/homebrew/bin:/usr/local/bin" HOME="$WORK" \
    FAKE_STATE="$WORK/state" FAKE_SCENARIO="$scenario" \
    COOLIFY_API="http://coolify.test/api/v1" COOLIFY_TOKEN="test-token" SIGNUP_ORIGIN="https://cb.test" \
    COOLIFY_PROJECT="proj" COOLIFY_SERVER="srv" COOLIFY_ENV="production" \
    GIT_REPO="https://github.com/LocalNodes/os-knowledge-garden" GIT_BRANCH="main" \
    GITHUB_ENV="$WORK/github_env" GITHUB_STEP_SUMMARY="$WORK/summary.md" GITHUB_OUTPUT="$WORK/github_output" \
    APP_UUID="app123" SUBDOMAIN="demo" FQDN="demo.localnodes.xyz" DEPLOY_UUID="dep123" \
    "$own" "$@" bash --noprofile --norc ${STEP_FLAGS:--eo pipefail} "$WORK/step.sh" 2>&1)"
  RC=$?
}

genv() {  # genv KEY -> the value the step wrote to GITHUB_ENV (KEY=value or KEY<<DELIM ... DELIM)
  awk -v k="$1" '
    d != "" { if ($0 == d) { d = ""; exit } ; v = v (v == "" ? "" : "\n") $0; next }
    index($0, k "<<") == 1 { d = substr($0, length(k) + 3); next }
    index($0, k "=") == 1 { print substr($0, length(k) + 2); exit }
    END { if (v != "") print v }' "$WORK/github_env"
}

stored() {  # stored KEY -> production value in the fake store
  K="$1" jq -r '[.[] | select(.key == env.K and (.is_preview | not))][0].value // ""' "$WORK/state/envs.json"
}

CONFIG_DEFAULTS=(DEMO_MODULE_INPUT=localnodes_demo SITE_NAME="Demo Commons" ORGANIZER_EMAIL=
  CALLBACK_URL_INPUT= IMAGE_TAG_INPUT=9b8e2a1
  GEMINI_API_KEY_SECRET=g RESEND_API_KEY_SECRET=r)

# The OpenRouter backup chat model (23-40, ONB-07). Both values are read, never typed, so this
# file names no model id. YML_BACKUP is the shipped localnodes_openrouter.settings
# backup_chat_model (empty when the key is null, empty or missing: no gate-passing backup);
# WF_BACKUP is the Configure step's env.OPENROUTER_BACKUP_MODEL (empty when absent).
# BACKUP_FIXTURE is a non-empty value for cases that need one whatever the gate ruled; the
# placeholder is not a real model id.
OR_SETTINGS="${OR_SETTINGS:-$REPO/html/modules/custom/localnodes_platform/modules/localnodes_openrouter/config/install/localnodes_openrouter.settings.yml}"
YML_READ=ok
if command -v ruby >/dev/null 2>&1; then
  YML_BACKUP="$(ruby -ryaml -e 'v = (YAML.load_file(ARGV[0]) || {})["backup_chat_model"]; print(v.nil? ? "" : v.to_s)' "$OR_SETTINGS")" || YML_READ=failed
else
  YML_BACKUP="$(python3 -c 'import sys, yaml; v = (yaml.safe_load(open(sys.argv[1])) or {}).get("backup_chat_model"); sys.stdout.write("" if v is None else str(v))' "$OR_SETTINGS")" || YML_READ=failed
fi
WF_BACKUP="$(jq -r '[.jobs.provision.steps[] | select(.name == "Configure environment variables")][0].env.OPENROUTER_BACKUP_MODEL // ""' "$WORK/wf.json")"
BACKUP_FIXTURE="${WF_BACKUP:-fixture/backup-model}"

INJECT='x$(touch '"$WORK"'/PWNED1)`touch '"$WORK"'/PWNED2`;touch '"$WORK"'/PWNED3'

echo "# static checks"
EXPR_RUNS="$(jq -r '.jobs[].steps[] | select((.run // "") | contains("${{")) | .name' "$WORK/wf.json")"
check "no \${{ }} expression inside any run: block" '[ -z "$EXPR_RUNS" ]'
ORDER="$(jq -r '
  [.jobs.provision.steps[] | .run // ""] as $r
  | (first(range(0; $r | length) | select($r[.] | contains("IMAGE_TAG_INPUT") and contains("{7,40}"))) // null) as $v
  | (first(range(0; $r | length) | select($r[.] | contains("/applications/public"))) // null) as $c
  | ([range(0; $r | length) | select($r[.] | test("-X (POST|PATCH|DELETE)|env_request"))] | min) as $m
  | if $v != null and $c != null and $m != null and $v < $c and $v < $m then "ok" else "bad v=\($v) c=\($c) m=\($m)" end' "$WORK/wf.json")"
check "image_tag is validated before the first Coolify mutation" '[ "$ORDER" = ok ]'
TORDER="$(jq -r '
  [.jobs.provision.steps[]] as $s
  | [range(0; $s | length) | select(($s[.].run // "") | contains("update_env \"COMMUNITY_TEMPLATE\""))] as $w
  | (first(range(0; $s | length) | select($s[.].name == "Deploy instance")) // null) as $d
  | if ($w | length) == 1 and $s[$w[0]].name == "Configure environment variables" and $d != null and $w[0] < $d then "ok" else "bad w=\($w) d=\($d)" end' "$WORK/wf.json")"
check "COMMUNITY_TEMPLATE is written in one step, Configure environment variables, before Deploy instance" '[ "$TORDER" = ok ]'
INPUT_KEYS="$(jq -r '(.["true"] // .on).workflow_dispatch.inputs | keys | join(" ")' "$WORK/wf.json")"
check "dispatch inputs are exactly the contract set (provision contract v1, plus web3)" \
  '[ "$INPUT_KEYS" = "attempt callback_url demo_module gemini_key_tier image_tag provision_id subdomain web3" ]'
check "no organizer email, site name or Stripe session id input (D-05, Pitfall 8)" \
  '! grep -vE "^\s*#" "$WF" | grep -qE "^\s+(stripe_session_id|email|site_name):|inputs\.(stripe_session_id|email|site_name)"'
check "the manifest is fetched from the sign-up app" 'grep -q "api/provision-manifest" "$WF"'
check "at least 4 add-mask lines (admin password, token, and the manifest values)" '[ "$(grep -c "add-mask" "$WF")" -ge 4 ]'
check "the G8 gemini_key_tier step still exists" 'step_script "Check Gemini key tier (G8)" | grep -q "gemini_key_tier=paid"'
check "status callbacks are conditioned on provision_id, not the Stripe session" \
  '[ "$(jq -r "[.jobs.provision.steps[] | select(.name | startswith(\"Notify status\")) | .if] | map(contains(\"inputs.provision_id\")) | all" "$WORK/wf.json")" = true ]'

echo "# Validate inputs (P2)"
for W3 in auto off practice ""; do
  reset_state; run_step "Validate inputs" ok SUBDOMAIN_INPUT=demo IMAGE_TAG_INPUT= WEB3_INPUT="$W3"
  check "web3='$W3' is accepted" '[ $RC -eq 0 ] && [ "$(genv SUBDOMAIN)" = demo ]'
done
for W3 in on true Practice Auto "practice
x" "auto
x" "$INJECT"; do
  reset_state; run_step "Validate inputs" ok SUBDOMAIN_INPUT=demo IMAGE_TAG_INPUT= WEB3_INPUT="$W3"
  check "web3='${W3:0:12}' is refused before any request" '[ $RC -ne 0 ] && grep -q "Invalid web3" <<<"$OUT" && [ "$(genv FAIL_REASON)" = invalid_request ] && [ ! -s "$WORK/state/requests.log" ] && ! ls "$WORK"/PWNED* >/dev/null 2>&1'
done
# A demo pack is chosen as pack:<name>. The name becomes part of a path in the container, so it
# is held to the entrypoint's rule (lower-case letters, digits, underscores) before any request.
for DM in pack:lanternrow pack:a_1 none localnodes_demo; do
  reset_state; run_step "Validate inputs" ok SUBDOMAIN_INPUT=demo IMAGE_TAG_INPUT= DEMO_MODULE_INPUT="$DM"
  check "demo_module='$DM' is accepted" '[ $RC -eq 0 ] && [ "$(genv SUBDOMAIN)" = demo ]'
done
for DM in pack: pack:Bad pack:../x pack:a-b "pack:a b" "pack:lanternrow
x" "pack:$INJECT"; do
  reset_state; run_step "Validate inputs" ok SUBDOMAIN_INPUT=demo IMAGE_TAG_INPUT= DEMO_MODULE_INPUT="$DM"
  check "demo_module='$(printf '%.14s' "$DM" | tr '\n' ' ')' is refused before any request" '[ $RC -ne 0 ] && grep -q "Invalid demo_module" <<<"$OUT" && [ "$(genv FAIL_REASON)" = invalid_request ] && [ ! -s "$WORK/state/requests.log" ] && ! ls "$WORK"/PWNED* >/dev/null 2>&1'
done
reset_state; run_step "Validate inputs" ok SUBDOMAIN_INPUT=demo IMAGE_TAG_INPUT=9B8E2A1
check "uppercase image_tag fails validation" '[ $RC -ne 0 ] && grep -q "Invalid image_tag" <<<"$OUT"'
check "  ...and nothing was sent to Coolify" '[ ! -s "$WORK/state/requests.log" ]'
reset_state; run_step "Validate inputs" ok SUBDOMAIN_INPUT=demo IMAGE_TAG_INPUT=9b8e2a1
check "valid sha7 image_tag passes" '[ $RC -eq 0 ] && grep -qx "FQDN=demo.localnodes.xyz" "$WORK/github_env"'
reset_state; run_step "Validate inputs" ok SUBDOMAIN_INPUT=demo IMAGE_TAG_INPUT=
check "empty image_tag passes (latest)" '[ $RC -eq 0 ]'
reset_state; run_step "Validate inputs" ok SUBDOMAIN_INPUT="$(printf 'demo\nBASH_ENV=/tmp/x')" IMAGE_TAG_INPUT=
check "multi-line subdomain is rejected (no GITHUB_ENV injection)" '[ $RC -ne 0 ] && ! grep -q BASH_ENV "$WORK/github_env" && [ "$(cat "$WORK/github_env")" = "FAIL_REASON=invalid_request" ]'
reset_state; run_step "Validate inputs" ok SUBDOMAIN_INPUT="$INJECT" IMAGE_TAG_INPUT=
check "injected subdomain is rejected and runs nothing" '[ $RC -ne 0 ] && ! ls "$WORK"/PWNED* >/dev/null 2>&1'

echo "# Validate inputs: provision_id and attempt"
VALID=(SUBDOMAIN_INPUT=demo IMAGE_TAG_INPUT= PROVISION_ID_INPUT="$PID" ATTEMPT_INPUT=1 CALLBACK_URL_INPUT=https://cb.test)
reset_state; run_step "Validate inputs" ok "${VALID[@]}"
check "a 22-character url-safe provision_id with attempt 1 passes" '[ $RC -eq 0 ]'
reset_state; run_step "Validate inputs" ok "${VALID[@]}" ATTEMPT_INPUT=2
check "attempt 2 passes" '[ $RC -eq 0 ]'
reset_state; run_step "Validate inputs" ok SUBDOMAIN_INPUT=demo IMAGE_TAG_INPUT=
check "a manual run without provision_id (demo instances) still passes" '[ $RC -eq 0 ]'
for BAD in "short" "${PID}x" "k3Jx9_Qm-2LpWv7RtYd4N!" "$(printf 'k3Jx9_Qm-2LpWv7RtYd4N\nz')" "$INJECT"; do
  reset_state; run_step "Validate inputs" ok "${VALID[@]}" PROVISION_ID_INPUT="$BAD"
  check "provision_id '$(printf '%.12s' "$BAD" | tr '\n' ' ')...' is refused as invalid_request" '[ $RC -ne 0 ] && grep -qx "FAIL_REASON=invalid_request" "$WORK/github_env" && ! ls "$WORK"/PWNED* >/dev/null 2>&1'
done
for BAD in 0 3 "" 12 "1 "; do
  reset_state; run_step "Validate inputs" ok "${VALID[@]}" ATTEMPT_INPUT="$BAD"
  check "attempt '$BAD' is refused as invalid_request" '[ $RC -ne 0 ] && grep -qx "FAIL_REASON=invalid_request" "$WORK/github_env"'
done
reset_state; run_step "Validate inputs" ok "${VALID[@]}" CALLBACK_URL_INPUT=
check "a provision_id without a callback_url is refused" '[ $RC -ne 0 ] && grep -qx "FAIL_REASON=invalid_request" "$WORK/github_env"'
reset_state; run_step "Validate inputs" ok "${VALID[@]}" CALLBACK_URL_INPUT=http://cb.test
check "a plain-http callback_url is refused (the bearer would travel in clear)" '[ $RC -ne 0 ] && grep -qx "FAIL_REASON=invalid_request" "$WORK/github_env"'

echo "# Validate inputs: the pinned sign-up origin (23-43 Task 4; the teardown fix of 2026-11-09)"
# A well-formed https base URL that is not the pinned origin gets nothing: no request, no token
# (no mask line), no REPORT_OK, and so no failure notice either (a foreign host is not a safe
# place to report to, and the pinned origin did not dispatch this run). The runs use the pinned
# value as substituted above (https://cb.test).
for BAD in "https://evil.test" "https://cb.test.evil.test" "https://evilcb.test" "https://site.cb.test" \
           "https://cb.test:8443" "https://cb.test:443" "https://cb.test@evil.test" "https://cb.test." \
           "https://CB.TEST" "http://cb.test"; do
  reset_state; run_step "Validate inputs" ok "${VALID[@]}" CALLBACK_URL_INPUT="$BAD"
  check "callback_url $BAD is refused as invalid_request before any request, with no REPORT_OK and no mask line" \
    '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = invalid_request ] && [ -z "$(genv REPORT_OK)" ] && [ ! -s "$WORK/state/requests.log" ] && ! grep -q "add-mask" <<<"$OUT"'
  # The chain: the refused run's GITHUB_ENV goes to the failure notice, with the secret
  # available and no manifest token, exactly as GitHub would run it after this failure.
  run_step "Notify status - failed" ok CALLBACK_URL_INPUT="$BAD" PROVISION_ID_INPUT="$PID" ATTEMPT_INPUT=1 \
    CALLBACK_SECRET="$SECRET" FAIL_REASON="$(genv FAIL_REASON)" REPORT_OK="$(genv REPORT_OK)"
  check "  ...a refused callback_url gets no failure notice: nothing sent anywhere, no token derived (no mask line)" \
    '[ $RC -eq 0 ] && [ ! -s "$WORK/state/requests.log" ] && ! grep -q "add-mask" <<<"$OUT" && ! grep -qF -- "$TOKEN" <<<"$OUT"'
done
reset_state; run_step "Validate inputs" ok "${VALID[@]}"
check "the pinned origin itself passes and only then sets REPORT_OK=true" '[ $RC -eq 0 ] && [ "$(genv REPORT_OK)" = true ]'
reset_state; run_step "Validate inputs" ok "${VALID[@]}" SUBDOMAIN_INPUT=Bad_Name
check "a sign-up run refused for its subdomain is still reported (REPORT_OK set before the subdomain check)" \
  '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = invalid_request ] && [ "$(genv REPORT_OK)" = true ]'
reset_state; run_step "Validate inputs" ok "${VALID[@]}" PROVISION_ID_INPUT=short
check "a refused provision_id is never reported (no REPORT_OK)" '[ $RC -ne 0 ] && [ -z "$(genv REPORT_OK)" ]'
reset_state; run_step "Validate inputs" ok SUBDOMAIN_INPUT=demo IMAGE_TAG_INPUT= CALLBACK_URL_INPUT=https://evil.test
check "a manual run naming a foreign callback_url is refused too" '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = invalid_request ] && [ -z "$(genv REPORT_OK)" ]'
reset_state; run_step "Validate inputs" ok SUBDOMAIN_INPUT=demo IMAGE_TAG_INPUT=
check "a manual run with neither provision_id nor callback_url passes as before and sets no REPORT_OK" '[ $RC -eq 0 ] && [ -z "$(genv REPORT_OK)" ]'

echo "# Fetch provision manifest (D-17, D-21)"
MF=(CALLBACK_URL_INPUT=https://cb.test PROVISION_ID_INPUT="$PID" CALLBACK_SECRET="$SECRET" SUBDOMAIN="demo")
reset_state; run_step "Fetch provision manifest" ok "${MF[@]}"
check "the manifest is fetched and the step passes" '[ $RC -eq 0 ] && grep -q "^GET https://cb.test/api/provision-manifest?provision_id=$PID " "$WORK/state/requests.log"'
check "  ...with the per-provision HMAC token, not the shared secret" \
  'grep -qx "GET https://cb.test/api/provision-manifest?provision_id=$PID Bearer $TOKEN" "$WORK/state/auth.log" && ! grep -qF -- "$SECRET" "$WORK/state/auth.log" && ! grep -qF -- "$SECRET" "$WORK/state/requests.log"'
check "  ...the token is masked, and appears in the log only on that line" \
  'grep -qx "::add-mask::$TOKEN" <<<"$OUT" && [ "$(grep -F -- "$TOKEN" <<<"$OUT" | grep -vc "^::add-mask::")" -eq 0 ]'
check "  ...the shared secret never reaches the log" '! grep -qF -- "$SECRET" <<<"$OUT"'
check "  ...the organizer email is masked and never printed otherwise" \
  'grep -qx "::add-mask::$MANIFEST_EMAIL" <<<"$OUT" && [ "$(grep -F -- "$MANIFEST_EMAIL" <<<"$OUT" | grep -vc "^::add-mask::")" -eq 0 ]'
check "  ...the site name is masked and never printed otherwise" \
  'grep -qx "::add-mask::$MANIFEST_SITE" <<<"$OUT" && [ "$(grep -F -- "$MANIFEST_SITE" <<<"$OUT" | grep -vc "^::add-mask::")" -eq 0 ]'
check "  ...SITE_NAME, ORGANIZER_EMAIL, TOPIC_TYPES_B64, AI_PROVIDER, AI_KEY_SOURCE and PROVISION_TOKEN reach GITHUB_ENV" \
  '[ "$(genv SITE_NAME)" = "$MANIFEST_SITE" ] && [ "$(genv ORGANIZER_EMAIL)" = "$MANIFEST_EMAIL" ] && [ "$(genv TOPIC_TYPES_B64)" = WyJHYXJkZW5zIl0 ] && [ "$(genv AI_PROVIDER)" = gemini ] && [ "$(genv AI_KEY_SOURCE)" = platform ] && [ "$(genv PROVISION_TOKEN)" = "$TOKEN" ]'
check "  ...a platform key leaves AI_KEY empty" '[ -z "$(genv AI_KEY)" ]'
check "  ...the community seed reaches GITHUB_ENV as COMMUNITY_SEED_B64, exactly as received (23-34)" \
  '[ "$(genv COMMUNITY_SEED_B64)" = "$SEED_B64" ]'
check "  ...the community seed is masked and never printed otherwise (23-34, T-23-96)" \
  'grep -qx "::add-mask::$SEED_B64" <<<"$OUT" && [ "$(grep -F -- "$SEED_B64" <<<"$OUT" | grep -vc "^::add-mask::")" -eq 0 ]'
MSCRIPT="$(step_script "Fetch provision manifest")"
mask_line() { grep -n -- "$1" <<<"$MSCRIPT" | head -1 | cut -d: -f1; }
check "  ...in the script every ::add-mask:: line comes before the first value is written to GITHUB_ENV" \
  '[ "$(grep -n "add-mask" <<<"$MSCRIPT" | tail -1 | cut -d: -f1)" -lt "$(mask_line "put_env SITE_NAME")" ]'
check "  ...the community seed's mask comes before it is written to GITHUB_ENV (23-34)" \
  '[ "$(mask_line "add-mask::\$COMMUNITY_SEED")" -lt "$(mask_line "put_env COMMUNITY_SEED_B64")" ]'
check "  ...and the token mask comes before the manifest request" '[ "$(mask_line "add-mask::\${TOKEN}")" -lt "$(mask_line "curl ")" ]'

reset_state; jq '. + {ai_provider:"openrouter", ai_key_source:"organizer", ai_key:"sk-or-v1-TESTKEY-0123456789"}' "$WORK/state/manifest.json" > "$WORK/m.json" && mv "$WORK/m.json" "$WORK/state/manifest.json"
run_step "Fetch provision manifest" ok "${MF[@]}"
check "an organizer's own key is masked, held in AI_KEY and never printed" \
  '[ $RC -eq 0 ] && grep -qx "::add-mask::sk-or-v1-TESTKEY-0123456789" <<<"$OUT" && [ "$(grep -F -- "sk-or-v1-TESTKEY" <<<"$OUT" | grep -vc "^::add-mask::")" -eq 0 ] && [ "$(genv AI_KEY)" = sk-or-v1-TESTKEY-0123456789 ] && [ "$(genv AI_PROVIDER)" = openrouter ] && [ "$(genv AI_KEY_SOURCE)" = organizer ]'

reset_state; run_step "Fetch provision manifest" manifest_401 "${MF[@]}"
check "a 401 from the sign-up app fails with manifest_failed" '[ $RC -ne 0 ] && grep -qx "FAIL_REASON=manifest_failed" "$WORK/github_env"'
check "  ...and the response body never reaches the log" '! grep -q "SHOULD-NOT-LEAK" <<<"$OUT"'
reset_state; run_step "Fetch provision manifest" manifest_down "${MF[@]}"
check "an unreachable sign-up app fails with manifest_failed" '[ $RC -ne 0 ] && grep -qx "FAIL_REASON=manifest_failed" "$WORK/github_env"'
reset_state; jq '.subdomain = "someone-else"' "$WORK/state/manifest.json" > "$WORK/m.json" && mv "$WORK/m.json" "$WORK/state/manifest.json"
run_step "Fetch provision manifest" ok "${MF[@]}"
check "a manifest for another subdomain is refused (manifest_failed), nothing masked or written" \
  '[ $RC -ne 0 ] && grep -qx "FAIL_REASON=manifest_failed" "$WORK/github_env" && [ -z "$(genv SITE_NAME)" ]'
reset_state; jq '.provision_id = "AAAAAAAAAAAAAAAAAAAAAA"' "$WORK/state/manifest.json" > "$WORK/m.json" && mv "$WORK/m.json" "$WORK/state/manifest.json"
run_step "Fetch provision manifest" ok "${MF[@]}"
check "a manifest for another provision_id is refused (manifest_failed)" '[ $RC -ne 0 ] && grep -qx "FAIL_REASON=manifest_failed" "$WORK/github_env"'
reset_state; jq --arg v "$(printf 'Fern\nBASH_ENV=/tmp/x')" '.site_name = $v' "$WORK/state/manifest.json" > "$WORK/m.json" && mv "$WORK/m.json" "$WORK/state/manifest.json"
run_step "Fetch provision manifest" ok "${MF[@]}"
check "a multi-line site name is refused (it would escape ::add-mask:: and GITHUB_ENV)" \
  '[ $RC -ne 0 ] && grep -qx "FAIL_REASON=manifest_failed" "$WORK/github_env" && ! grep -q "BASH_ENV" "$WORK/github_env" && ! grep -q "BASH_ENV" <<<"$OUT"'
reset_state; jq '.site_name = "x$(touch '"$WORK"'/PWNED1)`touch '"$WORK"'/PWNED2`"' "$WORK/state/manifest.json" > "$WORK/m.json" && mv "$WORK/m.json" "$WORK/state/manifest.json"
run_step "Fetch provision manifest" ok "${MF[@]}"
check "a site name carrying shell syntax is data: runs nothing, stored verbatim" \
  '[ $RC -eq 0 ] && ! ls "$WORK"/PWNED* >/dev/null 2>&1 && grep -qF "touch" "$WORK/github_env"'
reset_state; run_step "Fetch provision manifest" ok "${MF[@]}" CALLBACK_URL_INPUT=https://evil.test
check "the manifest is read from the pinned origin even when the environment holds another callback_url" \
  '[ $RC -eq 0 ] && grep -q "^GET https://cb.test/api/provision-manifest?provision_id=$PID " "$WORK/state/requests.log" && ! grep -q "evil.test" "$WORK/state/requests.log" "$WORK/state/auth.log"'
reset_state; run_step "Fetch provision manifest" ok "${MF[@]}" CALLBACK_SECRET=
check "an empty callback secret fails with manifest_failed before any request" '[ $RC -ne 0 ] && grep -qx "FAIL_REASON=manifest_failed" "$WORK/github_env" && [ ! -s "$WORK/state/requests.log" ]'

echo "# Fetch provision manifest: the host's report address"
reset_state; run_step "Fetch provision manifest" ok "${MF[@]}"
check "the host report address reaches GITHUB_ENV as HOST_REPORT_EMAIL, masked and never printed otherwise" \
  '[ $RC -eq 0 ] && [ "$(genv HOST_REPORT_EMAIL)" = "$MANIFEST_HOST" ] && grep -qx "::add-mask::$MANIFEST_HOST" <<<"$OUT" && [ "$(grep -F -- "$MANIFEST_HOST" <<<"$OUT" | grep -vc "^::add-mask::")" -eq 0 ]'
reset_state; jq 'del(.host_report_email)' "$WORK/state/manifest.json" > "$WORK/m.json" && mv "$WORK/m.json" "$WORK/state/manifest.json"
run_step "Fetch provision manifest" ok "${MF[@]}"
check "a manifest without a host report address still passes and leaves HOST_REPORT_EMAIL empty" \
  '[ $RC -eq 0 ] && [ -z "$(genv HOST_REPORT_EMAIL)" ] && [ "$(genv SITE_NAME)" = "$MANIFEST_SITE" ]'
for BADHOST in "$(printf 'a@b.example\nBASH_ENV=/tmp/x')" 'a@b.example, c@d.example' 'not-an-address' 'a b@c.example'; do
  reset_state; jq --arg v "$BADHOST" '.host_report_email = $v' "$WORK/state/manifest.json" > "$WORK/m.json" && mv "$WORK/m.json" "$WORK/state/manifest.json"
  run_step "Fetch provision manifest" ok "${MF[@]}"
  check "a host report address that is not one plain address ('$(printf '%.12s' "$BADHOST" | tr '\n' ' ')...') fails with manifest_failed and writes nothing" \
    '[ $RC -ne 0 ] && grep -qx "FAIL_REASON=manifest_failed" "$WORK/github_env" && [ -z "$(genv SITE_NAME)" ] && [ -z "$(genv HOST_REPORT_EMAIL)" ] && ! grep -q BASH_ENV "$WORK/github_env"'
done

echo "# Fetch provision manifest: the community seed (23-34)"
for BADSEED in 'abc+def/ghi=' 'has space' 'ev"il' "$(printf 'a\nb')" "$(head -c 16385 /dev/zero | tr '\0' 'A')"; do
  reset_state; jq --arg v "$BADSEED" '.community_seed = $v' "$WORK/state/manifest.json" > "$WORK/m.json" && mv "$WORK/m.json" "$WORK/state/manifest.json"
  run_step "Fetch provision manifest" ok "${MF[@]}"
  check "a community_seed outside base64url or over 16384 characters ('$(printf '%.10s' "$BADSEED" | tr '\n' ' ')...') fails with manifest_failed and writes nothing" \
    '[ $RC -ne 0 ] && grep -qx "FAIL_REASON=manifest_failed" "$WORK/github_env" && [ -z "$(genv SITE_NAME)" ] && [ -z "$(genv COMMUNITY_SEED_B64)" ]'
done
reset_state; jq --arg v "$(head -c 16384 /dev/zero | tr '\0' 'A')" '.community_seed = $v' "$WORK/state/manifest.json" > "$WORK/m.json" && mv "$WORK/m.json" "$WORK/state/manifest.json"
run_step "Fetch provision manifest" ok "${MF[@]}"
check "a community_seed of exactly 16384 characters passes" '[ $RC -eq 0 ] && [ "$(genv COMMUNITY_SEED_B64 | wc -c)" -eq 16385 ]'
reset_state; jq 'del(.community_seed)' "$WORK/state/manifest.json" > "$WORK/m.json" && mv "$WORK/m.json" "$WORK/state/manifest.json"
run_step "Fetch provision manifest" ok "${MF[@]}"
check "a manifest without community_seed still passes, with an empty COMMUNITY_SEED_B64" '[ $RC -eq 0 ] && [ -z "$(genv COMMUNITY_SEED_B64)" ] && [ -n "$(genv SITE_NAME)" ]'

echo "# Fetch provision manifest: the community template"
reset_state; run_step "Fetch provision manifest" ok "${MF[@]}"
check "a manifest naming housing_coop hands COMMUNITY_TEMPLATE=housing_coop to the later steps" \
  '[ $RC -eq 0 ] && [ "$(genv COMMUNITY_TEMPLATE)" = housing_coop ]'
reset_state; jq 'del(.community_template)' "$WORK/state/manifest.json" > "$WORK/m.json" && mv "$WORK/m.json" "$WORK/state/manifest.json"
run_step "Fetch provision manifest" ok "${MF[@]}"
check "a manifest without community_template still passes, with an empty COMMUNITY_TEMPLATE" \
  '[ $RC -eq 0 ] && [ -n "$(genv SITE_NAME)" ] && [ -z "$(genv COMMUNITY_TEMPLATE)" ]'
for EMPTYT in '""' 'null' '7' '["housing_coop"]'; do
  reset_state; jq --argjson v "$EMPTYT" '.community_template = $v' "$WORK/state/manifest.json" > "$WORK/m.json" && mv "$WORK/m.json" "$WORK/state/manifest.json"
  run_step "Fetch provision manifest" ok "${MF[@]}"
  check "a community_template of $EMPTYT still passes, with an empty COMMUNITY_TEMPLATE" \
    '[ $RC -eq 0 ] && [ -n "$(genv SITE_NAME)" ] && [ -z "$(genv COMMUNITY_TEMPLATE)" ]'
done
# Each value is JSON, so a trailing newline survives into the manifest (a shell variable would lose it).
for BADT in '"housing.coop"' '"housing/coop"' '"Housing_coop"' '"housing coop"' '"housing\ncoop"' '"housing_coop\n"' "\"$(printf 'a%.0s' $(seq 65))\""; do
  reset_state; jq --argjson v "$BADT" '.community_template = $v' "$WORK/state/manifest.json" > "$WORK/m.json" && mv "$WORK/m.json" "$WORK/state/manifest.json"
  run_step "Fetch provision manifest" ok "${MF[@]}"
  check "a community_template of $(printf '%.16s' "$BADT") fails with manifest_failed and writes nothing" \
    '[ $RC -ne 0 ] && grep -qx "FAIL_REASON=manifest_failed" "$WORK/github_env" && [ -z "$(genv SITE_NAME)" ] && [ -z "$(genv COMMUNITY_TEMPLATE)" ]'
done
T64="$(printf 'a%.0s' $(seq 64))"
reset_state; jq --arg v "$T64" '.community_template = $v' "$WORK/state/manifest.json" > "$WORK/m.json" && mv "$WORK/m.json" "$WORK/state/manifest.json"
run_step "Fetch provision manifest" ok "${MF[@]}"
check "a community_template of 64 lowercase letters passes unchanged" '[ $RC -eq 0 ] && [ "$(genv COMMUNITY_TEMPLATE)" = "$T64" ]'

echo "# Create Coolify application"
reset_state; run_step "Create Coolify application" ok
check "create passes Coolify 4.1 path validation (leading-slash docker_compose_location)" '[ $RC -eq 0 ] && grep -qx "APP_UUID=app123" "$WORK/github_env"'
check "  ...and sends the compose path and domain as JSON" '[ "$(head -1 "$WORK/state/bodies.log" | jq -r ".docker_compose_location + \" \" + .docker_compose_domains[0].domain")" = "/docker-compose.yaml https://demo.localnodes.xyz" ]'

echo "# Configure environment variables: demo sender (MAIL_FROM)"
for DM in localnodes_demo boulder_demo neighbors_demo portland_demo; do
  reset_state; run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" DEMO_MODULE_INPUT=$DM
  check "$DM instance sends from noreply@demo.localnodes.xyz" '[ $RC -eq 0 ] && [ "$(stored MAIL_FROM)" = noreply@demo.localnodes.xyz ]'
done
echo "# Configure environment variables: a demo pack (pack:<name>)"
reset_state; run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" DEMO_MODULE_INPUT=pack:lanternrow
check "pack:lanternrow stores DEMO_MODULE=localnodes_demo_packs and DEMO_PACK=lanternrow" \
  '[ $RC -eq 0 ] && [ "$(stored DEMO_MODULE)" = localnodes_demo_packs ] && [ "$(stored DEMO_PACK)" = lanternrow ]'
check "  ...and the pack site sends from the demo sender" '[ "$(stored MAIL_FROM)" = noreply@demo.localnodes.xyz ]'
check "  ...and the pack value itself is never stored" '! grep -q "pack:" "$WORK/state/envs.json"'
for DM in none localnodes_demo boulder_demo neighbors_demo portland_demo; do
  reset_state; run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" DEMO_MODULE_INPUT=$DM
  check "$DM stores DEMO_MODULE as given and no DEMO_PACK" '[ $RC -eq 0 ] && [ "$(stored DEMO_MODULE)" = "$DM" ] && [ -z "$(stored DEMO_PACK)" ] && ! grep -q " DEMO_PACK$" "$WORK/state/requests.log"'
done
reset_state; run_step "Check Gemini key tier (G8)" ok DEMO_MODULE_INPUT=pack:lanternrow GEMINI_KEY_TIER_INPUT=undeclared
check "a pack site skips the paid-key check, as any demo does" '[ $RC -eq 0 ] && grep -q "paid-key check skipped" <<<"$OUT"'
reset_state; run_step "Summary" ok DEMO_MODULE_INPUT=pack:lanternrow GEMINI_KEY_TIER_INPUT=paid
check "the Summary shows the pack value as chosen" '[ $RC -eq 0 ] && grep -qF "pack:lanternrow" "$WORK/summary.md"'
# One pack:<name> option per site in the packs README ("The sites"), and every shipped pack
# has its option. An option may come before its pack directory: "Check the demo pack ships"
# refuses it before any Coolify mutation (cases below), so no half-made app is left behind.
PACKS_DIR="$REPO/html/modules/custom/localnodes_demo_packs/packs"
PACKS_README="$REPO/html/modules/custom/localnodes_demo_packs/README.md"
# The README table rows as "<pack>|<site name>", read from the section, never typed here.
README_SITES="$(awk '/^## The sites/ { s = 1; next } /^## / { s = 0 } s && /^\| [^-|]/ && /`[a-z0-9_]+`/' "$PACKS_README" \
  | awk -F'|' '{ n = $2; p = $3; gsub(/^ +| +$/, "", n); gsub(/^ +`|` +$/, "", p); print p "|" n }')"
README_PACKS="$(cut -d'|' -f1 <<<"$README_SITES" | LC_ALL=C sort | tr '\n' ' ')"
SHIPPED_PACKS="$(find "$PACKS_DIR" -mindepth 1 -maxdepth 1 -type d -printf '%f\n' | LC_ALL=C sort | tr '\n' ' ')"
OPTION_PACKS="$(jq -r '(.["true"] // .on).workflow_dispatch.inputs.demo_module.options | map(select(startswith("pack:")) | sub("^pack:"; "")) | sort | join(" ")' "$WORK/wf.json" | tr -d '\n'; echo -n ' ')"
check "the README names five sites (${README_PACKS% })" '[ "$(wc -l <<<"$README_SITES")" -eq 5 ]'
check "the pack:<name> options are the README's packs" '[ -n "$README_PACKS" ] && [ "$OPTION_PACKS" = "$README_PACKS" ]'
check "every shipped pack has its option (shipped: ${SHIPPED_PACKS% })" \
  '[ -n "$SHIPPED_PACKS" ] && [ -z "$(for p in $SHIPPED_PACKS; do grep -qw "$p" <<<"$OPTION_PACKS" || echo "$p"; done)" ]'
# Every offered pack either ships or is refused early: each option runs through the real check
# against this checkout's packs directory. A shipped one passes; one with no directory is
# refused with the fixed message, as invalid_request, with nothing sent anywhere.
SHIPPED_N=0; REFUSED_N=0
for P in $OPTION_PACKS; do
  reset_state; run_step "Check the demo pack ships" ok DEMO_MODULE_INPUT="pack:$P" PACKS_DIR="$PACKS_DIR"
  if [ -d "$PACKS_DIR/$P" ]; then
    SHIPPED_N=$((SHIPPED_N + 1))
    check "offered pack:$P ships and passes the check" '[ $RC -eq 0 ] && [ -z "$(genv FAIL_REASON)" ]'
  else
    REFUSED_N=$((REFUSED_N + 1))
    check "offered pack:$P is not shipped and is refused before any request" \
      '[ $RC -ne 0 ] && grep -qF "That demo pack is not shipped yet." <<<"$OUT" && [ "$(genv FAIL_REASON)" = invalid_request ] && [ ! -s "$WORK/state/requests.log" ]'
  fi
done
check "the pack options were all checked ($SHIPPED_N shipped, $REFUSED_N refused)" \
  '[ "$SHIPPED_N" -ge 1 ] && [ $((SHIPPED_N + REFUSED_N)) -eq "$(wc -w <<<"$OPTION_PACKS")" ]'
reset_state; run_step "Check the demo pack ships" ok DEMO_MODULE_INPUT=pack:lanternrow PACKS_DIR="$WORK/no-such-dir"
check "with no packs directory (no checkout) even a shipped pack is refused" \
  '[ $RC -ne 0 ] && grep -qF "That demo pack is not shipped yet." <<<"$OUT" && [ "$(genv FAIL_REASON)" = invalid_request ]'
for DM in none localnodes_demo; do
  reset_state; run_step "Check the demo pack ships" ok DEMO_MODULE_INPUT="$DM" PACKS_DIR="$WORK/no-such-dir"
  check "demo_module=$DM needs no pack directory" '[ $RC -eq 0 ] && [ -z "$(genv FAIL_REASON)" ]'
done
# The check runs on the deployed branch's packs, after Validate inputs and before anything that
# talks to Coolify or the sign-up app.
STEP_NAMES="$(jq -r '.jobs.provision.steps[].name' "$WORK/wf.json")"
step_at() { grep -nxF "$1" <<<"$STEP_NAMES" | head -1 | cut -d: -f1; }
check "the pack checkout and check come after Validate inputs and before the manifest, the availability check and the app's creation" \
  '[ "$(step_at "Validate inputs")" -lt "$(step_at "Check out the demo packs")" ] && [ "$(step_at "Check out the demo packs")" -lt "$(step_at "Check the demo pack ships")" ] && [ "$(step_at "Check the demo pack ships")" -lt "$(step_at "Fetch provision manifest")" ] && [ "$(step_at "Check the demo pack ships")" -lt "$(step_at "Check subdomain availability")" ] && [ "$(step_at "Check the demo pack ships")" -lt "$(step_at "Create Coolify application")" ]'
CO="$(jq -c '.jobs.provision.steps[] | select(.name == "Check out the demo packs")' "$WORK/wf.json")"
check "the checkout is pinned, of the branch the app deploys, only the packs directory, no credentials kept" \
  'jq -e '"'"'(.uses | test("^actions/checkout@[0-9a-f]{40}$")) and .with.ref == "${{ env.GIT_BRANCH }}" and .with["sparse-checkout"] == "html/modules/custom/localnodes_demo_packs/packs" and .with["persist-credentials"] == false'"'"' <<<"$CO" >/dev/null'
check "the check reads the packs directory the checkout writes" \
  '[ "$(jq -r '"'"'.jobs.provision.steps[] | select(.name == "Check the demo pack ships") | .env.PACKS_DIR'"'"' "$WORK/wf.json")" = "\${{ github.workspace }}/html/modules/custom/localnodes_demo_packs/packs" ]'
# A manual pack run (no manifest, no provision id) names the site from the pack map; the name is
# the README's, for every option.
while IFS='|' read -r P NAME; do
  reset_state; run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" SITE_NAME= DEMO_MODULE_INPUT="pack:$P"
  check "a manual pack:$P run names the site '$NAME' (DRUPAL_SITE_NAME and SITE_NAME)" \
    '[ $RC -eq 0 ] && [ "$(stored DRUPAL_SITE_NAME)" = "$NAME" ] && [ "$(stored SITE_NAME)" = "$NAME" ] && [ "$(stored DEMO_PACK)" = "$P" ]'
done <<<"$README_SITES"
reset_state; run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" SITE_NAME= DEMO_MODULE_INPUT=pack:a_1
check "a manual run of a pack with no map entry keeps the compose default name" \
  '[ $RC -eq 0 ] && [ "$(stored DRUPAL_SITE_NAME)" = LocalNodes ] && [ -z "$(stored SITE_NAME)" ]'
reset_state; run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" SITE_NAME= DEMO_MODULE_INPUT=localnodes_demo
check "a manual non-pack demo run keeps the compose default name" \
  '[ $RC -eq 0 ] && [ "$(stored DRUPAL_SITE_NAME)" = LocalNodes ] && [ -z "$(stored SITE_NAME)" ]'
# A manual run of the two named demos names the site the way their install would locally: Boulder
# by the module's own name, neighbors by SiteName::NAME, read from the PHP file so a rename there
# cannot leave the workflow's copy behind.
NEIGHBORS_NAME="$(sed -n "s/^ *public const NAME = '\(.*\)';\$/\1/p" "$REPO/html/modules/custom/neighbors_demo/src/SiteName.php")"
BOULDER_NAME="$(sed -n "s/^const BOULDER_DEMO_SITE_NAME = '\(.*\)';\$/\1/p" "$REPO/html/modules/custom/boulder_demo/boulder_demo.install")"
check "SiteName::NAME and BOULDER_DEMO_SITE_NAME are read from the modules" \
  '[ -n "$NEIGHBORS_NAME" ] && [ "$BOULDER_NAME" = "Boulder LocalNodes" ]'
for DN in "neighbors_demo|$NEIGHBORS_NAME" "boulder_demo|$BOULDER_NAME"; do
  DM="${DN%%|*}"; NAME="${DN#*|}"
  reset_state; run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" SITE_NAME= DEMO_MODULE_INPUT="$DM"
  check "a manual $DM run names the site '$NAME' (DRUPAL_SITE_NAME and SITE_NAME), the module's own name" \
    '[ $RC -eq 0 ] && [ "$(stored DEMO_MODULE)" = "$DM" ] && [ "$(stored DRUPAL_SITE_NAME)" = "$NAME" ] && [ "$(stored SITE_NAME)" = "$NAME" ]'
  reset_state; run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" SITE_NAME="$MANIFEST_SITE" DEMO_MODULE_INPUT="$DM"
  check "a manifest name wins over $DM's own name" \
    '[ $RC -eq 0 ] && [ "$(stored DRUPAL_SITE_NAME)" = "$MANIFEST_SITE" ] && [ "$(stored SITE_NAME)" = "$MANIFEST_SITE" ]'
done
reset_state; run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" SITE_NAME= DEMO_MODULE_INPUT=portland_demo
check "a manual portland_demo run keeps the compose default name" \
  '[ $RC -eq 0 ] && [ "$(stored DRUPAL_SITE_NAME)" = LocalNodes ] && [ -z "$(stored SITE_NAME)" ]'
reset_state; run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" SITE_NAME="$MANIFEST_SITE" DEMO_MODULE_INPUT=pack:lanternrow
check "a manifest name wins over the pack map" '[ $RC -eq 0 ] && [ "$(stored DRUPAL_SITE_NAME)" = "$MANIFEST_SITE" ] && [ "$(stored SITE_NAME)" = "$MANIFEST_SITE" ]'
OTHER_OPTIONS="$(jq -r '(.["true"] // .on).workflow_dispatch.inputs.demo_module | [.options[] | select(startswith("pack:") | not)] | join(" ")' "$WORK/wf.json")"
check "the other demo_module options are unchanged, and the default is none" \
  '[ "$OTHER_OPTIONS" = "localnodes_demo boulder_demo neighbors_demo portland_demo none" ] && [ "$(jq -r "(.[\"true\"] // .on).workflow_dispatch.inputs.demo_module.default" "$WORK/wf.json")" = none ]'
check "the pack loader module is not an option on its own (a pack module with no pack stops the install)" \
  '! jq -e "(.[\"true\"] // .on).workflow_dispatch.inputs.demo_module.options | index(\"localnodes_demo_packs\")" "$WORK/wf.json" >/dev/null'
reset_state; run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" DEMO_MODULE_INPUT=none
check "blank instance (none) leaves MAIL_FROM unset (default localnodes.xyz sender)" '[ $RC -eq 0 ] && [ -z "$(stored MAIL_FROM)" ] && ! grep -q " MAIL_FROM$" "$WORK/state/requests.log"'
# The welcome mail is sent from Drupal since 23-12 (the entrypoint no longer mails with curl), so its
# sender is the site mail below; the entrypoint has no sender of its own to check.
INSTALL_PHP="$(dirname "$WF")/../../html/modules/custom/localnodes_platform/localnodes_platform.install"
check "site mail (system.site) reads MAIL_FROM" "grep -qF \"getenv('MAIL_FROM') ?: 'noreply@localnodes.xyz'\" \"\$INSTALL_PHP\""

echo "# Configure environment variables: update_env fails hard (P1 #2)"
reset_state; run_step "Configure environment variables" all503 "${CONFIG_DEFAULTS[@]}"
check "HTTP 503 on PATCH fails the step" '[ $RC -ne 0 ] && grep -q "PATCH failed (503)" <<<"$OUT"'
check "  ...without falling back to POST" '! grep -q "^POST .*/envs " "$WORK/state/requests.log"'
check "  ...and stops at the first variable" '[ "$(grep -c "^PATCH" "$WORK/state/requests.log")" -eq 1 ]'
check "  ...and IMAGE_TAG is never written" '! grep -q " IMAGE_TAG$" "$WORK/state/requests.log"'

reset_state; run_step "Configure environment variables" post503 "${CONFIG_DEFAULTS[@]}" ORGANIZER_EMAIL=o@example.org
check "missing variable + POST 503 fails the step" '[ $RC -ne 0 ] && grep -q "POST failed (503)" <<<"$OUT"'

reset_state; run_step "Configure environment variables" app404 "${CONFIG_DEFAULTS[@]}"
check "404 that is not a missing variable fails without POST" '[ $RC -ne 0 ] && ! grep -q "^POST" "$WORK/state/requests.log"'

reset_state; run_step "Configure environment variables" post409_once "${CONFIG_DEFAULTS[@]}" ORGANIZER_EMAIL=o@example.org
check "409 from a concurrent create is retried and succeeds" '[ $RC -eq 0 ] && [ "$(stored ORGANIZER_EMAIL)" = o@example.org ]'

# DEMO_MODULE_INPUT=none keeps MAIL_FROM out, and the fixture store holds every key up to the
# web3 mode (and no site name is set), so WEB3_ENABLED is the first missing (POSTed) key: the
# relayer key is made only inside practice now, after the mode.
reset_state; run_step "Configure environment variables" post409_always "${CONFIG_DEFAULTS[@]}" ORGANIZER_EMAIL=o@example.org DEMO_MODULE_INPUT=none SITE_NAME=
check "persistent 409 fails after 3 bounded attempts" '[ $RC -ne 0 ] && grep -q "still conflicting after 3 attempts" <<<"$OUT" && [ "$(grep -c "^POST .* WEB3_ENABLED$" "$WORK/state/requests.log")" -eq 3 ]'

echo "# Configure environment variables: curl exit status and duplicate deletion"
reset_state; run_step "Configure environment variables" curl23 "${CONFIG_DEFAULTS[@]}"
check "curl exit 23 with HTTP 200 fails update_env" '[ $RC -ne 0 ] && grep -q "PATCH failed (curl-exit-23)" <<<"$OUT"'
check "  ...and nothing after the first variable is written" '[ "$(grep -c "^PATCH" "$WORK/state/requests.log")" -eq 1 ]'

reset_state; run_step "Configure environment variables" delete503 "${CONFIG_DEFAULTS[@]}"
check "DELETE 503 on a duplicate fails the step" '[ $RC -ne 0 ] && grep -q "Deleting duplicate DRUPAL_SITE_NAME (u9) failed (curl exit 0, HTTP 503)" <<<"$OUT"'
check "  ...without claiming the delete happened" '! grep -q "Deleted duplicate DRUPAL_SITE_NAME" <<<"$OUT"'
check "  ...and before any value is written or deployed" '! grep -qE "^(PATCH|POST) " "$WORK/state/requests.log"'

reset_state; run_step "Configure environment variables" delete_curl23 "${CONFIG_DEFAULTS[@]}"
check "DELETE with HTTP 200 but curl exit 23 fails the step" '[ $RC -ne 0 ] && grep -q "failed (curl exit 23, HTTP 200)" <<<"$OUT"'

reset_state; run_step "Configure environment variables" delete_noop "${CONFIG_DEFAULTS[@]}"
check "DELETE that reports 200 but removes nothing is caught by read-back" '[ $RC -ne 0 ] && grep -q "Duplicate env vars remain after 3 cleanup rounds: DRUPAL_SITE_NAME" <<<"$OUT"'
check "  ...after exactly 3 bounded rounds" '[ "$(grep -c "^DELETE .*/u9 " "$WORK/state/requests.log")" -eq 3 ]'

reset_state; run_step "Configure environment variables" delete_late "${CONFIG_DEFAULTS[@]}"
check "a third-round DELETE that succeeds passes (final read-back)" '[ $RC -eq 0 ] && grep -q "Verified: no duplicates remain" <<<"$OUT" && [ "$(grep -c "^DELETE .*/u9 " "$WORK/state/requests.log")" -eq 3 ]'

echo "# Configure environment variables: read-back before deploy"
reset_state; run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" SITE_NAME="$INJECT" ORGANIZER_EMAIL=o@example.org
PASSWD="$(stored DRUPAL_ADMIN_PASS)"
check "happy path succeeds and verifies both values" '[ $RC -eq 0 ] && grep -q "Verified DRUPAL_ADMIN_PASS" <<<"$OUT" && grep -q "Verified IMAGE_TAG" <<<"$OUT"'
check "  ...IMAGE_TAG pinned to 9b8e2a1" '[ "$(stored IMAGE_TAG)" = 9b8e2a1 ]'
check "  ...admin password is 32 random hex, not the compose default" '[[ "$PASSWD" =~ ^[0-9a-f]{32}$ ]]'
check "  ...password appears in output only on the ::add-mask:: line" '[ "$(grep -F -- "$PASSWD" <<<"$OUT" | grep -vc "^::add-mask::")" -eq 0 ]'
check "  ...password is never on a curl command line (requests.log)" '! grep -qF -- "$PASSWD" "$WORK/state/requests.log"'
check "injected site_name runs nothing" '! ls "$WORK"/PWNED* >/dev/null 2>&1'
check "  ...and is stored verbatim in DRUPAL_SITE_NAME and ORGANIZER_NAME" '[ "$(stored DRUPAL_SITE_NAME)" = "$INJECT" ] && [ "$(stored ORGANIZER_NAME)" = "$INJECT" ]'
check "  ...duplicate rows were removed and the removal verified" '[ "$(jq "[.[] | select(.key == \"DB_PASSWORD\")] | length" "$WORK/state/envs.json")" -eq 1 ] && grep -q "Verified: no duplicates remain" <<<"$OUT"'

reset_state; run_step "Configure environment variables" readback_wrong "${CONFIG_DEFAULTS[@]}"
check "IMAGE_TAG read back different from the pin fails" '[ $RC -ne 0 ] && grep -q "IMAGE_TAG: saved value does not match" <<<"$OUT"'

reset_state; run_step "Configure environment variables" dupes_after "${CONFIG_DEFAULTS[@]}"
PASSWD="$(jq -r '.[] | select(.uuid == "u3") | .value' "$WORK/state/envs.json" 2>/dev/null)"
check "a stale admin password row that appears after the run wrote ours: nothing under the name is deleted after the write, and the read-back stops the run" '[ $RC -ne 0 ] && grep -qxF "::error::DRUPAL_ADMIN_PASS: expected exactly one production variable" <<<"$OUT" && ! grep -q "^DELETE .*/envs/stale1 " "$WORK/state/requests.log" && ! grep -q "^DELETE .*/envs/u3 " "$WORK/state/requests.log"'
check "  ...without printing any password" '! grep -qE "[0-9a-f]{32}" <<<"$(grep -v "^::add-mask::" <<<"$OUT")"'

HIDDEN_LINE="::error::This token is not shown this app's saved values, so the run cannot check or read back its settings; the duplicate cleanup stopped and deleted nothing. The owner must give the Coolify API token the ability to read saved values (read:sensitive), then create the site again."
for W3 in off practice; do
  reset_state; BEFORE="$(jq -cS . "$WORK/state/envs.json")"
  STEP_FLAGS=-e run_step "Configure environment variables" hidden "${CONFIG_DEFAULTS[@]}" WEB3_INPUT=$W3 PRACTICE_RPC_URL="https://rpc.test"
  check "token without read:sensitive ($W3), the run that created the app: the key check passes (a row it cannot see holds no key of a new app), then the cleanup stops with the one token line and the names-and-kinds line, before any write, the app as it was" \
    '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && grep -qxF "$HIDDEN_LINE" <<<"$OUT" && grep -q "^What this run saw (names and kinds only, no values): a list of " <<<"$OUT" && [ "$(grep -c "^::error::" <<<"$OUT")" -eq 1 ] && no_writes_at_all && [ "$(jq -cS . "$WORK/state/envs.json")" = "$BEFORE" ]'
  # the next run of the same sign-up reuses that app: refused before any write
  : > "$WORK/state/requests.log"; : > "$WORK/github_env"
  STEP_FLAGS=-e run_step "Configure environment variables" hidden "${CONFIG_DEFAULTS[@]}" REUSE=true ATTEMPT_INPUT=2 WEB3_INPUT=$W3 PRACTICE_RPC_URL="https://rpc.test"
  check "  ...($W3) the next run, which reuses that app, is refused before any write, the app as it was" \
    '[ $RC -ne 0 ] && grep -qxF "::error::Could not read this app'"'"'s settings, or this token cannot read their values; nothing was stored or sent." <<<"$OUT" && no_writes_at_all && [ "$(jq -cS . "$WORK/state/envs.json")" = "$BEFORE" ]'
done

echo "# Configure environment variables: group funds and decisions"
# The practice RPC is read from the step's env, as GitHub would pass it
WF_RPC="$(jq -r '[.jobs.provision.steps[] | select(.name == "Configure environment variables")][0].env.PRACTICE_RPC_URL // ""' "$WORK/wf.json")"
check "the practice RPC is a public keyless https URL (no key in it)" '[[ "$WF_RPC" =~ ^https://[A-Za-z0-9.-]+$ ]]'
check "Validate inputs takes the raw input through env:, and no other step does" '[ "$(jq -r "[.jobs.provision.steps[] | select(.env.WEB3_INPUT == \"\${{ inputs.web3 }}\") | .name] | join(\",\")" "$WORK/wf.json")" = "Validate inputs" ]'
check "Configure environment variables takes the resolved value, and it is the only other step with WEB3_INPUT" '[ "$(jq -r "[.jobs.provision.steps[] | select(.env.WEB3_INPUT == \"\${{ steps.validate.outputs.web3 }}\") | .name] | join(\",\")" "$WORK/wf.json")" = "Configure environment variables" ] && [ "$(jq -r "[.jobs.provision.steps[] | select(.env.WEB3_INPUT != null) | .name] | join(\",\")" "$WORK/wf.json")" = "Validate inputs,Configure environment variables" ]'
check "the raw input is read in one place only (no run: or env: line outside Validate inputs names inputs.web3)" '[ "$(grep -vE "^\s*#" "$WF" | grep -c "inputs\.web3")" -eq 1 ]'
check "Validate inputs has the id validate" '[ "$(jq -r "[.jobs.provision.steps[] | select(.name == \"Validate inputs\") | .id] | join(\",\")" "$WORK/wf.json")" = validate ]'
check "the input is a choice of auto, off or practice, default auto" '[ "$(jq -c ".true.workflow_dispatch.inputs.web3 | [.type, .options, .default]" "$WORK/wf.json")" = "[\"choice\",[\"auto\",\"off\",\"practice\"],\"auto\"]" ]'
WEB3_KEYS='WEB3_ENABLED SIWE_CHAIN_ID SIWE_CHAIN_RPC_URL WAAP_ENVIRONMENT SPONSOR_RELAYER_PRIVATE_KEY SPONSOR_RELAYER_TOKEN FEE_WALLET_SCALE'
w3_written() {  # the web3 names this run wrote (a PATCH or POST line in requests.log), in WEB3_KEYS order, space separated
  for k in $WEB3_KEYS; do grep -qE "^(PATCH|POST) .*/envs $k$" "$WORK/state/requests.log" && printf '%s ' "$k"; done
}
first_write() {  # first_write KEY -> the line number of the first PATCH or POST of KEY in requests.log (empty when never written)
  grep -nE "^(PATCH|POST) .*/envs $1$" "$WORK/state/requests.log" | head -1 | cut -d: -f1
}
reset_state; run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" WEB3_INPUT=practice PRACTICE_RPC_URL="$WF_RPC"
check "practice succeeds and reads the four values back" '[ $RC -eq 0 ] && grep -q "Verified WEB3_ENABLED" <<<"$OUT" && grep -q "Verified SIWE_CHAIN_ID" <<<"$OUT" && grep -q "Verified SIWE_CHAIN_RPC_URL" <<<"$OUT" && grep -q "Verified WAAP_ENVIRONMENT" <<<"$OUT"'
check "  ...WEB3_ENABLED=true, SIWE_CHAIN_ID=11155111, SIWE_CHAIN_RPC_URL=the public RPC" '[ "$(stored WEB3_ENABLED)" = true ] && [ "$(stored SIWE_CHAIN_ID)" = 11155111 ] && [ "$(stored SIWE_CHAIN_RPC_URL)" = "$WF_RPC" ]'
check "  ...WAAP_ENVIRONMENT=production (pilots use WaaP production)" '[ "$(stored WAAP_ENVIRONMENT)" = production ]'
check "  ...exactly those web3 names were written, the key, token and FEE_WALLET_SCALE included" '[ "$(w3_written)" = "WEB3_ENABLED SIWE_CHAIN_ID SIWE_CHAIN_RPC_URL WAAP_ENVIRONMENT SPONSOR_RELAYER_PRIVATE_KEY SPONSOR_RELAYER_TOKEN FEE_WALLET_SCALE " ]'
# The mode is written first; an attempt that dies later leaves a held true
W_MODE="$(first_write WEB3_ENABLED)"; W_KEY="$(first_write SPONSOR_RELAYER_PRIVATE_KEY)"; W_TOK="$(first_write SPONSOR_RELAYER_TOKEN)"; W_PROF="$(first_write FEE_WALLET_SCALE)"
check "  ...WEB3_ENABLED is written before the key, the token and FEE_WALLET_SCALE (requests.log order)" \
  '[ -n "$W_MODE" ] && [ -n "$W_KEY" ] && [ -n "$W_TOK" ] && [ -n "$W_PROF" ] && [ "$W_MODE" -lt "$W_KEY" ] && [ "$W_MODE" -lt "$W_TOK" ] && [ "$W_MODE" -lt "$W_PROF" ]'
check "  ...FEE_WALLET_SCALE is 1 and is verified by value" '[ "$(stored FEE_WALLET_SCALE)" = 1 ] && grep -qx "  Verified FEE_WALLET_SCALE" <<<"$OUT"'
check "  ...the relayer key and token are read back by value" 'grep -qx "  Verified SPONSOR_RELAYER_PRIVATE_KEY" <<<"$OUT" && grep -qx "  Verified SPONSOR_RELAYER_TOKEN" <<<"$OUT"'
RK="$(stored SPONSOR_RELAYER_PRIVATE_KEY)"; RT="$(stored SPONSOR_RELAYER_TOKEN)"
check "  ...the relayer key and token appear in output only on ::add-mask:: lines" '[ -n "$RK" ] && [ "$(grep -F -e "${RK#0x}" -e "$RT" <<<"$OUT" | grep -vc "^::add-mask::")" -eq 0 ]'
for W3 in off ""; do
  reset_state; run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" WEB3_INPUT="$W3" PRACTICE_RPC_URL="$WF_RPC"
  check "web3='$W3' succeeds and writes WEB3_ENABLED=false and FEE_WALLET_SCALE=0 only, and verifies both by value" '[ $RC -eq 0 ] && [ "$(stored WEB3_ENABLED)" = false ] && [ "$(stored FEE_WALLET_SCALE)" = 0 ] && [ "$(w3_written)" = "WEB3_ENABLED FEE_WALLET_SCALE " ] && grep -qx "  Verified WEB3_ENABLED" <<<"$OUT" && grep -qx "  Verified FEE_WALLET_SCALE" <<<"$OUT"'
  check "  ...no PATCH or POST names the relayer key or the token (SC2, requests.log)" \
    '! grep -qE "^(PATCH|POST) .*/envs (SPONSOR_RELAYER_PRIVATE_KEY|SPONSOR_RELAYER_TOKEN)$" "$WORK/state/requests.log"'
done
# The scale row and the key are checked after the write: a fake that drops or changes them fails the step
reset_state; run_step "Configure environment variables" drop_scale "${CONFIG_DEFAULTS[@]}" WEB3_INPUT=practice PRACTICE_RPC_URL="$WF_RPC"
check "a FEE_WALLET_SCALE that did not stick fails practice with env_failed" \
  '[ $RC -ne 0 ] && grep -q "FEE_WALLET_SCALE: expected exactly one production variable" <<<"$OUT" && [ "$(genv FAIL_REASON)" = env_failed ]'
reset_state; run_step "Configure environment variables" drop_scale "${CONFIG_DEFAULTS[@]}" WEB3_INPUT=off PRACTICE_RPC_URL="$WF_RPC"
check "  ...and a FEE_WALLET_SCALE=0 that did not stick fails off with env_failed too (the off branch verifies it)" \
  '[ $RC -ne 0 ] && grep -q "FEE_WALLET_SCALE: expected exactly one production variable" <<<"$OUT" && [ "$(genv FAIL_REASON)" = env_failed ]'
reset_state; run_step "Configure environment variables" readback_wrong_scale "${CONFIG_DEFAULTS[@]}" WEB3_INPUT=practice PRACTICE_RPC_URL="$WF_RPC"
check "a FEE_WALLET_SCALE read back with another value fails practice with env_failed" \
  '[ $RC -ne 0 ] && grep -q "FEE_WALLET_SCALE: saved value does not match" <<<"$OUT" && [ "$(genv FAIL_REASON)" = env_failed ]'
reset_state; run_step "Configure environment variables" readback_wrong_scale "${CONFIG_DEFAULTS[@]}" WEB3_INPUT=off PRACTICE_RPC_URL="$WF_RPC"
check "  ...and a FEE_WALLET_SCALE read back with another value fails off with env_failed" \
  '[ $RC -ne 0 ] && grep -q "FEE_WALLET_SCALE: saved value does not match" <<<"$OUT" && [ "$(genv FAIL_REASON)" = env_failed ]'
# Chain: practice attempt 1 dies writing the key, then an off attempt 2 on the same app. No reset between.
reset_state; run_step "Configure environment variables" fail_key "${CONFIG_DEFAULTS[@]}" WEB3_INPUT=practice PRACTICE_RPC_URL="$WF_RPC"
check "chain: a practice attempt 1 that dies writing the key fails with env_failed and stores no key" \
  '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && [ -z "$(stored SPONSOR_RELAYER_PRIVATE_KEY)" ]'
: > "$WORK/state/requests.log"
STEP_FLAGS=-e run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" REUSE=true ATTEMPT_INPUT=2 WEB3_INPUT=off PRACTICE_RPC_URL="$WF_RPC"
check "  ...an off attempt 2 on the same app is refused with no PATCH, POST or DELETE" \
  '[ $RC -ne 0 ] && grep -q "a retry with them off is refused" <<<"$OUT" && ! grep -qE "^(PATCH|POST|DELETE) " "$WORK/state/requests.log"'
# A new app (no REUSE) never holds a stale true, but off would still write false over one
reset_state
jq '. + [{"uuid":"w1","key":"WEB3_ENABLED","value":"true","is_preview":false}]' "$WORK/state/envs.json" > "$WORK/e.json" && mv "$WORK/e.json" "$WORK/state/envs.json"
run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" WEB3_INPUT=off PRACTICE_RPC_URL="$WF_RPC"
check "off on an app holding WEB3_ENABLED=true sets it back to false" '[ $RC -eq 0 ] && [ "$(stored WEB3_ENABLED)" = false ]'
# A held fee wallet (throwaway values): the key 0x + ab x32, the token cd x32. Only a practice attempt makes these
HK="$(printf 'ab%.0s' $(seq 32))"; HT="$(printf 'cd%.0s' $(seq 32))"
add_rows() {  # add_rows JSON_ARRAY -> appends those rows to the fixture store (in order, after the rows it already holds)
  R="$1" jq '. + (env.R | fromjson)' "$WORK/state/envs.json" > "$WORK/e.json" && mv "$WORK/e.json" "$WORK/state/envs.json"
}
# A retry that reuses its own app: one set up with web3 on is never switched off
hold_web3() {  # hold_web3 VALUE -> an app a first provisioning left (held secrets) that holds WEB3_ENABLED=VALUE
  seed_old_secrets
  V="$1" jq '. + [{"uuid":"w1","key":"WEB3_ENABLED","value":env.V,"is_preview":false}]' "$WORK/state/envs.json" > "$WORK/e.json" && mv "$WORK/e.json" "$WORK/state/envs.json"
}
for W3 in off ""; do
  hold_web3 true
  run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" REUSE=true ATTEMPT_INPUT=2 WEB3_INPUT="$W3" PRACTICE_RPC_URL="$WF_RPC"
  check "a reused practice app retried with web3='$W3' is refused, naming both modes" \
    '[ $RC -ne 0 ] && grep -q "set up with group funds and decisions on (practice); a retry with them off is refused" <<<"$OUT" && [ "$(genv FAIL_REASON)" = env_failed ]'
  check "  ...before any setting is written or removed" \
    '! grep -qE "^(PATCH|POST|DELETE) " "$WORK/state/requests.log" && [ "$(stored WEB3_ENABLED)" = true ]'
done
# The workflow sets no shell:, so GitHub runs steps with bash -e and no pipefail;
# these run the same way, so a read that cannot tell must stop the step on its own.
# Only the first read fails; later reads answer with the held true, so the mode check's own
# message must be the one that stops it.
for SC in envs_down envs_get503 envs_garbage envs_empty envs_blank; do
  hold_web3 true
  STEP_FLAGS=-e run_step "Configure environment variables" "$SC" "${CONFIG_DEFAULTS[@]}" REUSE=true ATTEMPT_INPUT=2 WEB3_INPUT=off PRACTICE_RPC_URL="$WF_RPC"
  check "a reused app whose settings cannot be read ($SC) stops at the first read before any write" \
    '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && grep -qxF "::error::Could not read this app'"'"'s settings, or this token cannot read their values; nothing was stored or sent." <<<"$OUT" && ! grep -qE "^(PATCH|POST|DELETE) " "$WORK/state/requests.log" && [ "$(stored WEB3_ENABLED)" = true ]'
done
reset_state
jq '. + [{"uuid":"w1","key":"WEB3_ENABLED","value":"false","is_preview":false},{"uuid":"w2","key":"WEB3_ENABLED","value":"true","is_preview":false}]' "$WORK/state/envs.json" > "$WORK/e.json" && mv "$WORK/e.json" "$WORK/state/envs.json"
STEP_FLAGS=-e run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" REUSE=true ATTEMPT_INPUT=2 WEB3_INPUT=off PRACTICE_RPC_URL="$WF_RPC"
check "a reused app with a false copy ahead of a true one is still refused" \
  '[ $RC -ne 0 ] && grep -q "a retry with them off is refused" <<<"$OUT" && ! grep -qE "^(PATCH|POST|DELETE) " "$WORK/state/requests.log"'
hold_web3 true; add_rows '[{"uuid":"s1","key":"SPONSOR_RELAYER_PRIVATE_KEY","value":"0x'"$HK"'","is_preview":false},{"uuid":"s2","key":"SPONSOR_RELAYER_TOKEN","value":"'"$HT"'","is_preview":false}]'
run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" REUSE=true ATTEMPT_INPUT=2 WEB3_INPUT=practice PRACTICE_RPC_URL="$WF_RPC"
check "a reused practice app holding its key and token, retried with practice, goes ahead" '[ $RC -eq 0 ] && [ "$(stored WEB3_ENABLED)" = true ]'
hold_web3 false
STEP_FLAGS=-e run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" REUSE=true ATTEMPT_INPUT=2 WEB3_INPUT=practice PRACTICE_RPC_URL="$WF_RPC"
check "a reused app holding false and no key, retried with practice, is refused before any write (only the run that creates a site writes its key)" \
  '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && grep -qxF "$(line_missing SPONSOR_RELAYER_PRIVATE_KEY)" <<<"$OUT" && no_writes_at_all && [ "$(stored WEB3_ENABLED)" = false ]'
hold_web3 false
run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" REUSE=true ATTEMPT_INPUT=2 WEB3_INPUT=off PRACTICE_RPC_URL="$WF_RPC"
check "a reused off app retried with off goes ahead" '[ $RC -eq 0 ] && [ "$(stored WEB3_ENABLED)" = false ]'
# An off retry of an app that already holds any part of the fee wallet is refused before any write.
# A held non-empty key or token, or a held FEE_WALLET_SCALE that is neither empty nor 0, counts; empty or null rows
# (what Coolify's compose parse leaves), a held 0 and preview copies do not; a row with no readable value is refused too, before
# any write.
HELD_MSG="set up with group funds and decisions on (practice); a retry with them off is refused"
UNREAD_MSG="Could not read this app's settings, or this token cannot read their values; nothing was stored or sent."
off_retry() {  # off_retry SCENARIO WEB3_VALUE -> an attempt-2 retry of the same app, run as GitHub does (bash -e, no pipefail)
  STEP_FLAGS=-e run_step "Configure environment variables" "$1" "${CONFIG_DEFAULTS[@]}" REUSE=true ATTEMPT_INPUT=2 WEB3_INPUT="$2" PRACTICE_RPC_URL="$WF_RPC"
}
no_writes() { ! grep -qE "^(PATCH|POST|DELETE) " "$WORK/state/requests.log"; }
MODE_FALSE='{"uuid":"w1","key":"WEB3_ENABLED","value":"false","is_preview":false}'
for W3 in off ""; do
  seed_old_secrets; add_rows "[$MODE_FALSE,"'{"uuid":"s1","key":"SPONSOR_RELAYER_PRIVATE_KEY","value":"0x'"$HK"'","is_preview":false}]'
  off_retry ok "$W3"
  check "web3='$W3': an off retry of an app holding a relayer key is refused before any write, and the key stays" \
    '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && grep -q "$HELD_MSG" <<<"$OUT" && no_writes && [ "$(stored SPONSOR_RELAYER_PRIVATE_KEY)" = "0x$HK" ]'
  seed_old_secrets; add_rows "[$MODE_FALSE,"'{"uuid":"s2","key":"SPONSOR_RELAYER_TOKEN","value":"'"$HT"'","is_preview":false}]'
  off_retry ok "$W3"
  check "web3='$W3': an off retry of an app holding a relayer token is refused before any write, and the token stays" \
    '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && grep -q "$HELD_MSG" <<<"$OUT" && no_writes && [ "$(stored SPONSOR_RELAYER_TOKEN)" = "$HT" ]'
  seed_old_secrets; add_rows "[$MODE_FALSE,"'{"uuid":"c1","key":"FEE_WALLET_SCALE","value":"1","is_preview":false}]'
  off_retry ok "$W3"
  check "web3='$W3': an off retry of an app holding FEE_WALLET_SCALE=1 is refused before any write, and the setting stays" \
    '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && grep -q "$HELD_MSG" <<<"$OUT" && no_writes && [ "$(stored FEE_WALLET_SCALE)" = 1 ]'
  seed_old_secrets; add_rows "[$MODE_FALSE,"'{"uuid":"c2","key":"FEE_WALLET_SCALE","value":"2","is_preview":false}]'
  off_retry ok "$W3"
  check "web3='$W3': an off retry of an app holding any other FEE_WALLET_SCALE (2) is refused before any write" \
    '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && grep -q "$HELD_MSG" <<<"$OUT" && no_writes && [ "$(stored FEE_WALLET_SCALE)" = 2 ]'
  seed_old_secrets; add_rows "[$MODE_FALSE,"'{"uuid":"c3","key":"FEE_WALLET_SCALE","value":"0","is_preview":false}]'
  off_retry ok "$W3"
  check "web3='$W3': an off retry of an app holding FEE_WALLET_SCALE=0 goes ahead (the fee service is already off) and writes the pair only" \
    '[ $RC -eq 0 ] && [ "$(stored WEB3_ENABLED)" = false ] && [ "$(stored FEE_WALLET_SCALE)" = 0 ] && [ "$(w3_written)" = "WEB3_ENABLED FEE_WALLET_SCALE " ]'
  # Pitfall 5: the rows Coolify's compose parse makes are empty, duplicated, or null
  seed_old_secrets; add_rows "[$MODE_FALSE,"'{"uuid":"e1","key":"SPONSOR_RELAYER_PRIVATE_KEY","value":"","is_preview":false},
    {"uuid":"e2","key":"SPONSOR_RELAYER_TOKEN","value":"","is_preview":false},{"uuid":"e3","key":"SPONSOR_RELAYER_TOKEN","value":"","is_preview":false},
    {"uuid":"e4","key":"FEE_WALLET_SCALE","value":"","is_preview":false},{"uuid":"e5","key":"FEE_WALLET_SCALE","value":"","is_preview":false}]'
  off_retry ok "$W3"
  check "web3='$W3': empty and duplicated-empty rows (the scale row included) do not count: the off retry goes ahead and writes the pair only" \
    '[ $RC -eq 0 ] && [ "$(stored WEB3_ENABLED)" = false ] && [ "$(w3_written)" = "WEB3_ENABLED FEE_WALLET_SCALE " ]'
  # A null row is not shown to mean empty: a duplicate group holding one stops the cleanup before any write
  seed_old_secrets; add_rows "[$MODE_FALSE,"'{"uuid":"e4","key":"FEE_WALLET_SCALE","value":null,"is_preview":false},{"uuid":"e5","key":"FEE_WALLET_SCALE","value":"","is_preview":false}]'
  off_retry ok "$W3"
  check "web3='$W3': a null scale row next to an empty one stops the cleanup with the unreadable line before any write" \
    '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && grep -qxF "::error::FEE_WALLET_SCALE has duplicate rows whose values cannot be read (the API token needs read:sensitive); no duplicate was deleted." <<<"$OUT" && no_writes_at_all'
  seed_old_secrets; add_rows "[$MODE_FALSE,"'{"uuid":"v1","key":"SPONSOR_RELAYER_PRIVATE_KEY","value":"0x'"$HK"'","is_preview":true},
    {"uuid":"v2","key":"FEE_WALLET_SCALE","value":"1","is_preview":true}]'
  off_retry ok "$W3"
  check "web3='$W3': a held value only on a preview row does not count: the off retry goes ahead" \
    '[ $RC -eq 0 ] && [ "$(stored WEB3_ENABLED)" = false ] && [ "$(w3_written)" = "WEB3_ENABLED FEE_WALLET_SCALE " ]'
  # A row that cannot be read is refused
  seed_old_secrets; add_rows "[$MODE_FALSE,"'{"uuid":"s1","key":"SPONSOR_RELAYER_PRIVATE_KEY","is_preview":false}]'
  off_retry ok "$W3"
  check "web3='$W3': a relayer key row with no readable value is refused before any write" \
    '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && grep -qF "$UNREAD_MSG" <<<"$OUT" && no_writes'
  seed_old_secrets; add_rows "[$MODE_FALSE,"'{"uuid":"s1","key":"SPONSOR_RELAYER_PRIVATE_KEY","value":"0x'"$HK"'","is_preview":false}]'
  off_retry hidden "$W3"
  check "web3='$W3': the hidden scenario (a token without read:sensitive) with a held key is refused the same way, and the key stays" \
    '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && grep -qF "$UNREAD_MSG" <<<"$OUT" && no_writes && [ "$(stored SPONSOR_RELAYER_PRIVATE_KEY)" = "0x$HK" ]'
done
reset_state; run_step "Configure environment variables" drop_relayer_key "${CONFIG_DEFAULTS[@]}" WEB3_INPUT=practice PRACTICE_RPC_URL="$WF_RPC"
check "a relayer key that did not stick fails the read-back" '[ $RC -ne 0 ] && grep -q "SPONSOR_RELAYER_PRIVATE_KEY: expected exactly one production variable" <<<"$OUT" && [ "$(genv FAIL_REASON)" = env_failed ]'
reset_state; run_step "Configure environment variables" drop_relayer_key "${CONFIG_DEFAULTS[@]}" WEB3_INPUT=off PRACTICE_RPC_URL="$WF_RPC"
check "  ...but web3 off does not check it (off changes nothing)" '[ $RC -eq 0 ] && ! grep -q "Verified SPONSOR_RELAYER" <<<"$OUT"'

echo "# Configure environment variables: sign-up values reach the container (D-12, D-17, D-20, D-21)"
KEYV="sk-or-v1-TESTKEY-0123456789"
GKEY="AIzaSyORGANIZER-GEMINI-KEY-0123456789"
TOPICS_B64="WyJHYXJkZW5zIl0"
# A sign-up run as "Fetch provision manifest" leaves it: the values arrive through GITHUB_ENV
SIGNUP=(DEMO_MODULE_INPUT=none CALLBACK_URL_INPUT=https://cb.test IMAGE_TAG_INPUT=9b8e2a1
  GEMINI_API_KEY_SECRET=platform-gemini-secret RESEND_API_KEY_SECRET=r GEMINI_KEY_TIER_INPUT=paid
  PROVISION_ID_INPUT="$PID" ATTEMPT_INPUT=1 PROVISION_TOKEN="$TOKEN"
  SITE_NAME="$MANIFEST_SITE" ORGANIZER_EMAIL="$MANIFEST_EMAIL" TOPIC_TYPES_B64="$TOPICS_B64" COMMUNITY_SEED_B64="$SEED_B64"
  AI_PROVIDER=gemini AI_KEY_SOURCE=platform PROVISION_CALLBACK_SECRET_VALUE="$SECRET" HOST_REPORT_EMAIL="$MANIFEST_HOST")
# A sign-up run with a pack value and no manifest name still takes no name from the pack map.
reset_state; run_step "Configure environment variables" ok "${SIGNUP[@]}" SITE_NAME= DEMO_MODULE_INPUT=pack:lanternrow
check "a sign-up run never takes a name from the pack map" \
  '[ $RC -eq 0 ] && [ "$(stored DEMO_PACK)" = lanternrow ] && [ "$(stored DRUPAL_SITE_NAME)" = LocalNodes ] && [ -z "$(stored SITE_NAME)" ]'
for DM in neighbors_demo boulder_demo; do
  reset_state; run_step "Configure environment variables" ok "${SIGNUP[@]}" SITE_NAME= DEMO_MODULE_INPUT="$DM"
  check "a sign-up run of $DM with no manifest name takes no name from the demo" \
    '[ $RC -eq 0 ] && [ "$(stored DEMO_MODULE)" = "$DM" ] && [ "$(stored DRUPAL_SITE_NAME)" = LocalNodes ] && [ -z "$(stored SITE_NAME)" ]'
done
flagged() {  # flagged KEY -> true when every body sent for KEY carried is_shown_once and is_literal true
  jq -s -e --arg k "$1" '[.[] | select(.key == $k)] | length > 0 and all(.is_shown_once == true and .is_literal == true)' "$WORK/state/bodies.log" >/dev/null
}
unflagged() {  # unflagged KEY -> true when KEY was sent and no body for it carried is_shown_once
  jq -s -e --arg k "$1" '[.[] | select(.key == $k)] | length > 0 and all((.is_shown_once // false) == false)' "$WORK/state/bodies.log" >/dev/null
}
written() { grep -qE "^(PATCH|POST) .*/envs $1$" "$WORK/state/requests.log"; }

reset_state; run_step "Configure environment variables" ok "${SIGNUP[@]}"
check "a sign-up run passes and sets PROVISION_ID, PROVISION_ATTEMPT and the per-provision PROVISION_CALLBACK_TOKEN" \
  '[ $RC -eq 0 ] && [ "$(stored PROVISION_ID)" = "$PID" ] && [ "$(stored PROVISION_ATTEMPT)" = 1 ] && [ "$(stored PROVISION_CALLBACK_TOKEN)" = "$TOKEN" ]'
check "  ...SITE_NAME, ORGANIZER_EMAIL, LOCALNODES_TOPIC_TYPES (the manifest value as is), AI_PROVIDER and GEMINI_KEY_TIER" \
  '[ "$(stored SITE_NAME)" = "$MANIFEST_SITE" ] && [ "$(stored ORGANIZER_EMAIL)" = "$MANIFEST_EMAIL" ] && [ "$(stored LOCALNODES_TOPIC_TYPES)" = "$TOPICS_B64" ] && [ "$(stored AI_PROVIDER)" = gemini ] && [ "$(stored GEMINI_KEY_TIER)" = paid ]'
check "  ...HOST_REPORT_EMAIL is stored as the manifest gave it" '[ "$(stored HOST_REPORT_EMAIL)" = "$MANIFEST_HOST" ]'
check "  ...LOCALNODES_COMMUNITY_SEED is stored exactly as received, unflagged like the page types (23-34)" \
  '[ "$(stored LOCALNODES_COMMUNITY_SEED)" = "$SEED_B64" ] && ! grep -qF -- "$SEED_B64" <<<"$OUT" && ! grep -qF -- "$SEED_B64" "$WORK/state/requests.log"'
check "  ...a platform AI key keeps today's repository-secret GEMINI_API_KEY and sets no OpenRouter key" \
  '[ "$(stored GEMINI_API_KEY)" = platform-gemini-secret ] && ! written OPENROUTER_API_KEY'
check "  ...the shared callback secret is never written to the container" \
  '! written PROVISION_CALLBACK_SECRET && ! grep -qF -- "$SECRET" "$WORK/state/envs.json" "$WORK/state/bodies.log" "$WORK/state/requests.log" && [ "$(stored PROVISION_CALLBACK_SECRET)" = "" ]'
check "  ...the per-provision token is flagged is_shown_once and is_literal, and never printed" \
  'flagged PROVISION_CALLBACK_TOKEN && ! grep -qF -- "$TOKEN" <<<"$OUT" && ! grep -qF -- "$TOKEN" "$WORK/state/requests.log"'
check "  ...the token is verified by presence, not by value (the API hides write-once values)" \
  'grep -q "Verified PROVISION_CALLBACK_TOKEN" <<<"$OUT"'
check "  ...PROVISION_CALLBACK_URL is the pinned origin" '[ "$(stored PROVISION_CALLBACK_URL)" = https://cb.test ]'
reset_state; run_step "Configure environment variables" ok "${SIGNUP[@]}" CALLBACK_URL_INPUT=https://evil.test
check "a sign-up run writes PROVISION_CALLBACK_URL from the pin, never from the raw callback_url input" \
  '[ $RC -eq 0 ] && [ "$(stored PROVISION_CALLBACK_URL)" = https://cb.test ] && ! grep -qF "evil.test" "$WORK/state/envs.json" "$WORK/state/bodies.log"'
check "  ...and the manifest ack goes to the pinned origin, nothing to the input" \
  'grep -qx "POST https://cb.test/api/provision-manifest/ack -" "$WORK/state/requests.log" && ! grep -q "evil.test" "$WORK/state/requests.log" "$WORK/state/auth.log"'
reset_state; run_step "Configure environment variables" ok "${SIGNUP[@]}" CALLBACK_URL_INPUT=
check "a sign-up run gets PROVISION_CALLBACK_URL and the ack from the pin even with no callback_url in its environment" \
  '[ $RC -eq 0 ] && [ "$(stored PROVISION_CALLBACK_URL)" = https://cb.test ] && grep -qx "POST https://cb.test/api/provision-manifest/ack -" "$WORK/state/requests.log"'
reset_state; run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" CALLBACK_URL_INPUT=https://cb.test
check "a manual run never gets PROVISION_CALLBACK_URL, even with a callback_url" '[ $RC -eq 0 ] && ! written PROVISION_CALLBACK_URL'

# The real Configure step always carries OPENROUTER_BACKUP_MODEL in its env map, so it is
# passed here too: a manual run must write no backup even when the workflow holds one (23-40).
reset_state; run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" OPENROUTER_BACKUP_MODEL="$BACKUP_FIXTURE"
check "a manual demo run sets no sign-up values and makes no ack call" \
  '[ $RC -eq 0 ] && ! written PROVISION_ID && ! written PROVISION_ATTEMPT && ! written PROVISION_CALLBACK_TOKEN && ! written LOCALNODES_TOPIC_TYPES && ! written LOCALNODES_COMMUNITY_SEED && ! written AI_PROVIDER && ! grep -q "provision-manifest/ack" "$WORK/state/requests.log"'
check "  ...and writes neither AI_BACKUP_PROVIDER nor AI_BACKUP_MODEL (23-40)" \
  '! written AI_BACKUP_PROVIDER && ! written AI_BACKUP_MODEL'
check "  ...and keeps today's platform GEMINI_API_KEY" '[ "$(stored GEMINI_API_KEY)" = g ]'
check "  ...and writes no COMMUNITY_TEMPLATE" '! written COMMUNITY_TEMPLATE'

echo "# The web3 input is resolved once, by run kind: auto, off or practice"
# A manual demo run has no provision_id; a sign-up run has one. Validate inputs resolves the input to practice or off and
# writes it as its output web3; the Configure step is then run with that value, as GitHub passes it.
resolved_web3() { sed -n 's/^web3=//p' "$WORK/github_output"; }
validate_web3() {  # validate_web3 KIND WEB3 -> Validate inputs as a manual demo run (KIND=demo) or a sign-up run (KIND=signup)
  if [ "$1" = signup ]; then
    run_step "Validate inputs" ok SUBDOMAIN_INPUT=demo IMAGE_TAG_INPUT= PROVISION_ID_INPUT="$PID" ATTEMPT_INPUT=1 CALLBACK_URL_INPUT=https://cb.test WEB3_INPUT="$2"
  else
    run_step "Validate inputs" ok SUBDOMAIN_INPUT=demo IMAGE_TAG_INPUT= WEB3_INPUT="$2"
  fi
}
configure_resolved() {  # configure_resolved KIND -> the Configure step with the value the Validate run just wrote
  local w="$(resolved_web3)"
  if [ "$1" = signup ]; then
    run_step "Configure environment variables" ok "${SIGNUP[@]}" WEB3_INPUT="$w" PRACTICE_RPC_URL="$WF_RPC"
  else
    run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" WEB3_INPUT="$w" PRACTICE_RPC_URL="$WF_RPC"
  fi
}
PRACTICE_NAMES="WEB3_ENABLED SIWE_CHAIN_ID SIWE_CHAIN_RPC_URL WAAP_ENVIRONMENT SPONSOR_RELAYER_PRIVATE_KEY SPONSOR_RELAYER_TOKEN FEE_WALLET_SCALE "
OFF_NAMES="WEB3_ENABLED FEE_WALLET_SCALE "
# KIND  INPUT  RESOLVED  (an empty input is the input left out)
for CASE in "demo||practice" "demo|auto|practice" "demo|off|off" "demo|practice|practice" \
            "signup||off" "signup|auto|off" "signup|off|off" "signup|practice|practice"; do
  IFS='|' read -r KIND W3 WANT <<<"$CASE"
  reset_state; validate_web3 "$KIND" "$W3"
  check "$KIND run, web3='$W3': Validate inputs succeeds and resolves to $WANT (one web3 output line, one plain line naming it)" \
    '[ $RC -eq 0 ] && [ "$(resolved_web3)" = "$WANT" ] && [ "$(grep -c "^web3=" "$WORK/github_output")" -eq 1 ] && grep -qx "Group funds and decisions: $WANT" <<<"$OUT" && [ ! -s "$WORK/state/requests.log" ]'
  configure_resolved "$KIND"
  if [ "$WANT" = practice ]; then
    check "  ...and the Configure step then writes the practice names, the relayer key, the token and FEE_WALLET_SCALE=1" \
      '[ $RC -eq 0 ] && [ "$(w3_written)" = "$PRACTICE_NAMES" ] && [ "$(stored WEB3_ENABLED)" = true ] && [ "$(stored FEE_WALLET_SCALE)" = 1 ] && [[ "$(stored SPONSOR_RELAYER_PRIVATE_KEY)" =~ ^0x[0-9a-f]{64}$ ]] && [ -n "$(stored SPONSOR_RELAYER_TOKEN)" ]'
  else
    check "  ...and the Configure step then writes WEB3_ENABLED=false and FEE_WALLET_SCALE=0 only, no relayer key and no token" \
      '[ $RC -eq 0 ] && [ "$(w3_written)" = "$OFF_NAMES" ] && [ "$(stored WEB3_ENABLED)" = false ] && [ "$(stored FEE_WALLET_SCALE)" = 0 ] && ! grep -qE "^(PATCH|POST) .*/envs (SPONSOR_RELAYER_PRIVATE_KEY|SPONSOR_RELAYER_TOKEN)$" "$WORK/state/requests.log"'
  fi
done
for KIND in demo signup; do
  for W3 in on Auto "auto
x" "$INJECT"; do
    reset_state; validate_web3 "$KIND" "$W3"
    check "$KIND run, web3='${W3:0:8}': refused before any host request, no resolved value written, FAIL_REASON=invalid_request" \
      '[ $RC -ne 0 ] && grep -qx "::error::Invalid web3. Use auto, off or practice." <<<"$OUT" && [ -z "$(resolved_web3)" ] && [ "$(genv FAIL_REASON)" = invalid_request ] && [ ! -s "$WORK/state/requests.log" ] && ! ls "$WORK"/PWNED* >/dev/null 2>&1'
  done
done

echo "# Configure environment variables: the community template"
reset_state; run_step "Configure environment variables" ok "${SIGNUP[@]}" COMMUNITY_TEMPLATE=housing_coop
check "a sign-up run with a community template writes COMMUNITY_TEMPLATE once and reads it back" \
  '[ $RC -eq 0 ] && [ "$(grep -cE "^  (Created|Updated) COMMUNITY_TEMPLATE$" <<<"$OUT")" -eq 1 ] && [ "$(grep -cE "^PATCH .*/envs COMMUNITY_TEMPLATE$" "$WORK/state/requests.log")" -eq 1 ] && [ "$(grep -cE "^POST .*/envs COMMUNITY_TEMPLATE$" "$WORK/state/requests.log")" -le 1 ] && [ "$(stored COMMUNITY_TEMPLATE)" = housing_coop ] && grep -qx "  Verified COMMUNITY_TEMPLATE" <<<"$OUT"'
reset_state; run_step "Configure environment variables" ok "${SIGNUP[@]}" COMMUNITY_TEMPLATE=
check "a sign-up run without a community template writes no COMMUNITY_TEMPLATE and verifies none" \
  '[ $RC -eq 0 ] && ! written COMMUNITY_TEMPLATE && ! grep -q "Verified COMMUNITY_TEMPLATE" <<<"$OUT"'

echo "# Configure environment variables: an organizer's own key is write-once (D-21, Pitfall 13)"
reset_state; run_step "Configure environment variables" ok "${SIGNUP[@]}" AI_PROVIDER=openrouter AI_KEY_SOURCE=organizer AI_KEY="$KEYV"
check "an own OpenRouter key is stored in OPENROUTER_API_KEY with is_shown_once and is_literal" \
  '[ $RC -eq 0 ] && [ "$(stored OPENROUTER_API_KEY)" = "$KEYV" ] && flagged OPENROUTER_API_KEY && [ "$(stored AI_PROVIDER)" = openrouter ]'
check "  ...the key never reaches the log or a curl command line" '! grep -qF -- "$KEYV" <<<"$OUT" && ! grep -qF -- "$KEYV" "$WORK/state/requests.log"'
# harness self-check: the fake hides a write-once value on read, as Coolify does, so a value
# comparison on such a key could never pass and only a presence check can
HIDDEN_READ="$(PATH="$WORK/bin:$PATH" FAKE_STATE="$WORK/state" FAKE_SCENARIO=ok curl -s http://coolify.test/api/v1/applications/app123/envs | jq -c '[.[] | select(.key == "OPENROUTER_API_KEY")][0] | has("value")')"
check "  ...it is verified by presence only (the fake read hides write-once values, as Coolify does)" \
  '[ "$HIDDEN_READ" = false ] && grep -q "Verified OPENROUTER_API_KEY" <<<"$OUT"'
check "  ...the platform Gemini key is not sent for an OpenRouter site" '! grep -qF -- "platform-gemini-secret" "$WORK/state/bodies.log" && [ -z "$(stored GEMINI_API_KEY)" ]'
reset_state; run_step "Configure environment variables" ok "${SIGNUP[@]}" AI_PROVIDER=gemini AI_KEY_SOURCE=organizer AI_KEY="$GKEY"
check "an own Gemini key goes to GEMINI_API_KEY with is_shown_once and is_literal; the platform key is not used" \
  '[ $RC -eq 0 ] && [ "$(stored GEMINI_API_KEY)" = "$GKEY" ] && flagged GEMINI_API_KEY && ! grep -qF -- "platform-gemini-secret" "$WORK/state/bodies.log" && ! grep -qF -- "$GKEY" <<<"$OUT" && ! grep -qF -- "$GKEY" "$WORK/state/requests.log" && ! written OPENROUTER_API_KEY'
check "  ...and it is verified by presence only" 'grep -q "Verified GEMINI_API_KEY" <<<"$OUT"'
# Retry after the ack: the manifest still says organizer but no longer carries the key, and the
# reused app already holds it, so nothing is written for it and it must still be there.
reset_state
jq '. + [{"uuid":"k1","key":"OPENROUTER_API_KEY","is_preview":false,"is_shown_once":true,"is_literal":true,"value":"kept"}]' "$WORK/state/envs.json" > "$WORK/e.json" && mv "$WORK/e.json" "$WORK/state/envs.json"
run_step "Configure environment variables" ok "${SIGNUP[@]}" ATTEMPT_INPUT=2 AI_PROVIDER=openrouter AI_KEY_SOURCE=organizer AI_KEY=
check "a retry with no key in the manifest keeps the key the reused app holds and does not write it again" \
  '[ $RC -eq 0 ] && ! written OPENROUTER_API_KEY && [ "$(stored OPENROUTER_API_KEY)" = kept ] && grep -q "Verified OPENROUTER_API_KEY" <<<"$OUT"'
reset_state; run_step "Configure environment variables" ok "${SIGNUP[@]}" AI_PROVIDER=openrouter AI_KEY_SOURCE=organizer AI_KEY=
check "an organizer site with no key in the manifest and none on the app fails with env_failed, and no ack is sent" \
  '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && ! grep -q "provision-manifest/ack" "$WORK/state/requests.log"'
reset_state; run_step "Configure environment variables" ok "${SIGNUP[@]}" AI_PROVIDER=openrouter AI_KEY_SOURCE=platform
check "OpenRouter with a platform key source is refused before anything is written" \
  '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && ! grep -qE "^(PATCH|POST) " "$WORK/state/requests.log"'

echo "# Configure environment variables: the sealed key is told to go away after the read-back (D-21)"
reset_state; run_step "Configure environment variables" ok "${SIGNUP[@]}" AI_PROVIDER=openrouter AI_KEY_SOURCE=organizer AI_KEY="$KEYV"
check "after the read-back the workflow POSTs the manifest ack with the per-provision token and only the provision id" \
  '[ $RC -eq 0 ] && grep -qx "POST https://cb.test/api/provision-manifest/ack -" "$WORK/state/requests.log" && grep -qx "POST https://cb.test/api/provision-manifest/ack Bearer $TOKEN" "$WORK/state/auth.log" && [ "$(tail -1 "$WORK/state/bodies.log" | jq -cS .)" = "{\"provision_id\":\"$PID\"}" ]'
ACK_LINE="$(grep -n "provision-manifest/ack" "$WORK/state/requests.log" | head -1 | cut -d: -f1)"
LAST_READ="$(grep -n "^GET .*/envs " "$WORK/state/requests.log" | tail -1 | cut -d: -f1)"
check "  ...the ack comes after the last env read-back, and the log says verified before acked" \
  '[ -n "$ACK_LINE" ] && [ -n "$LAST_READ" ] && [ "$ACK_LINE" -gt "$LAST_READ" ] && [ "$(grep -n "Verified OPENROUTER_API_KEY" <<<"$OUT" | cut -d: -f1)" -lt "$(grep -n "Manifest ack" <<<"$OUT" | cut -d: -f1)" ]'
check "  ...the ack is the last request of the step" '[ "$(tail -1 "$WORK/state/requests.log" | cut -d" " -f1,2)" = "POST https://cb.test/api/provision-manifest/ack" ]'
reset_state; run_step "Configure environment variables" readback_wrong "${SIGNUP[@]}"
check "a failed read-back sends no ack (the sealed key stays until the env is known good)" \
  '[ $RC -ne 0 ] && ! grep -q "provision-manifest/ack" "$WORK/state/requests.log"'
reset_state; run_step "Configure environment variables" ack_down "${SIGNUP[@]}"
check "an unreachable sign-up app at ack time is a warning, not a failure" '[ $RC -eq 0 ] && grep -q "ack failed (non-fatal)" <<<"$OUT"'
reset_state; run_step "Configure environment variables" ack_401 "${SIGNUP[@]}"
check "a 401 on the ack is logged as a status only, and the body never reaches the log" \
  '[ $RC -eq 0 ] && grep -q "Manifest ack: HTTP 401" <<<"$OUT" && ! grep -q "SHOULD-NOT-LEAK" <<<"$OUT"'

echo "# Configure environment variables: the backup chat model (23-40, ONB-07)"
# Orchestrator answer 91ab2f6: only an OpenRouter site gets a backup, always on its own provider
# (23-10 refuses a backup on another one), and its model is the shipped backup_chat_model or
# nothing. A Gemini site and a manual demo run get none.
check "the shipped localnodes_openrouter.settings.yml was read" '[ "$YML_READ" = ok ]'
check "the Configure step carries OPENROUTER_BACKUP_MODEL in its env map" \
  '[ "$(jq -r "[.jobs.provision.steps[] | select(.name == \"Configure environment variables\")][0].env | has(\"OPENROUTER_BACKUP_MODEL\")" "$WORK/wf.json")" = true ]'
check "the workflow's OPENROUTER_BACKUP_MODEL equals the shipped backup_chat_model (change both together)" \
  '[ "$WF_BACKUP" = "$YML_BACKUP" ]'
OR_SIGNUP=("${SIGNUP[@]}" AI_PROVIDER=openrouter AI_KEY_SOURCE=organizer AI_KEY="$KEYV")
reset_state; run_step "Configure environment variables" ok "${OR_SIGNUP[@]}" OPENROUTER_BACKUP_MODEL="$WF_BACKUP"
if [ -n "$YML_BACKUP" ]; then
  check "an OpenRouter sign-up stores AI_BACKUP_PROVIDER=openrouter and AI_BACKUP_MODEL equal to the shipped backup" \
    '[ $RC -eq 0 ] && [ "$(stored AI_BACKUP_PROVIDER)" = openrouter ] && [ -n "$WF_BACKUP" ] && [ "$(stored AI_BACKUP_MODEL)" = "$YML_BACKUP" ]'
  check "  ...neither is sent write-once (no is_shown_once flag): both are read back by value" \
    'unflagged AI_BACKUP_PROVIDER && unflagged AI_BACKUP_MODEL'
  check "  ...both are verified by value before the deploy" \
    'grep -q "Verified AI_BACKUP_PROVIDER$" <<<"$OUT" && grep -q "Verified AI_BACKUP_MODEL$" <<<"$OUT"'
  check "  ...and before the manifest ack" \
    '[ -n "$(grep -n "Manifest ack" <<<"$OUT")" ] && [ "$(grep -n "Verified AI_BACKUP_MODEL" <<<"$OUT" | cut -d: -f1)" -lt "$(grep -n "Manifest ack" <<<"$OUT" | cut -d: -f1)" ]'
else
  check "the distribution ships no OpenRouter backup, so an OpenRouter sign-up writes neither AI_BACKUP variable" \
    '[ $RC -eq 0 ] && ! written AI_BACKUP_PROVIDER && ! written AI_BACKUP_MODEL'
fi
reset_state; run_step "Configure environment variables" ok "${OR_SIGNUP[@]}" OPENROUTER_BACKUP_MODEL=
check "an OpenRouter sign-up with an empty OPENROUTER_BACKUP_MODEL passes and writes neither AI_BACKUP variable" \
  '[ $RC -eq 0 ] && ! written AI_BACKUP_PROVIDER && ! written AI_BACKUP_MODEL'
reset_state; run_step "Configure environment variables" ok "${SIGNUP[@]}" OPENROUTER_BACKUP_MODEL="$BACKUP_FIXTURE"
check "a Gemini sign-up on the platform key passes and writes neither AI_BACKUP variable" \
  '[ $RC -eq 0 ] && [ "$(stored AI_PROVIDER)" = gemini ] && ! written AI_BACKUP_PROVIDER && ! written AI_BACKUP_MODEL'
reset_state; run_step "Configure environment variables" ok "${SIGNUP[@]}" AI_KEY_SOURCE=organizer AI_KEY="$GKEY" OPENROUTER_BACKUP_MODEL="$BACKUP_FIXTURE"
check "a Gemini sign-up on the organizer's own key passes and writes neither AI_BACKUP variable" \
  '[ $RC -eq 0 ] && [ "$(stored GEMINI_API_KEY)" = "$GKEY" ] && ! written AI_BACKUP_PROVIDER && ! written AI_BACKUP_MODEL'
reset_state; run_step "Configure environment variables" readback_wrong_backup "${OR_SIGNUP[@]}" OPENROUTER_BACKUP_MODEL="$BACKUP_FIXTURE"
check "an AI_BACKUP_MODEL read back different from what was sent fails with env_failed, and no ack is sent" \
  '[ $RC -ne 0 ] && grep -q "AI_BACKUP_MODEL: saved value does not match" <<<"$OUT" && [ "$(genv FAIL_REASON)" = env_failed ] && ! grep -q "provision-manifest/ack" "$WORK/state/requests.log"'

echo "# Static checks: secret keys and the shared secret"
UPDATE_NAMES="$(grep -oE 'update_env "[A-Z0-9_]+"' "$WF" | cut -d'"' -f2 | sort -u)"
check "update_env sends the secret flag as is_shown_once and is_literal" 'grep -q "is_shown_once" "$WF" && grep -q "is_literal" "$WF"'
check "the workflow never calls update_env for the shared callback secret" '! grep -qx PROVISION_CALLBACK_SECRET <<<"$UPDATE_NAMES"'
check "the Configure step no longer reads the shared secret" '! step_script "Configure environment variables" | grep -q PROVISION_CALLBACK_SECRET'
check "every Phase 23 container name is set by update_env" \
  '[ -z "$(for n in PROVISION_ID PROVISION_ATTEMPT PROVISION_CALLBACK_TOKEN SITE_NAME ORGANIZER_EMAIL LOCALNODES_TOPIC_TYPES LOCALNODES_COMMUNITY_SEED AI_PROVIDER GEMINI_KEY_TIER GEMINI_API_KEY OPENROUTER_API_KEY AI_BACKUP_PROVIDER AI_BACKUP_MODEL HOST_REPORT_EMAIL COMMUNITY_TEMPLATE; do grep -qx "$n" <<<"$UPDATE_NAMES" || echo "$n"; done)" ]'

echo "# Retry reuses its own half-made app (D-15, D-18, Pitfall 5)"
RETRY=(PROVISION_ID_INPUT="$PID" ATTEMPT_INPUT=2)
reset_state; run_step "Check subdomain availability" reuse "${RETRY[@]}"
check "attempt 2 with an app tagged ln-provision:{provision_id} on the domain reuses it (APP_UUID, REUSE=true)" \
  '[ $RC -eq 0 ] && [ "$(genv APP_UUID)" = half123 ] && [ "$(genv REUSE)" = true ] && ! grep -q "FAIL_REASON" "$WORK/github_env"'
reset_state; run_step "Check subdomain availability" foreign "${RETRY[@]}"
check "attempt 2 with another provision's app on the domain fails with subdomain_taken and reuses nothing" \
  '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = subdomain_taken ] && [ -z "$(genv REUSE)" ] && [ -z "$(genv APP_UUID)" ]'
reset_state; run_step "Check subdomain availability" taken "${RETRY[@]}"
check "attempt 2 with an untagged app on the domain fails with subdomain_taken" '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = subdomain_taken ] && [ -z "$(genv REUSE)" ]'
reset_state; run_step "Check subdomain availability" reuse PROVISION_ID_INPUT="$PID" ATTEMPT_INPUT=1
check "attempt 1 with a tagged app on the domain still fails with subdomain_taken" '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = subdomain_taken ] && [ -z "$(genv REUSE)" ]'
reset_state; run_step "Check subdomain availability" reuse PROVISION_ID_INPUT= ATTEMPT_INPUT=2
check "a manual run (no provision_id) never reuses an app" '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = subdomain_taken ] && [ -z "$(genv REUSE)" ]'
reset_state; run_step "Check subdomain availability" reuse_dup "${RETRY[@]}"
check "two apps on the domain are a collision even when one is tagged for this provision" \
  '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = subdomain_taken ] && [ -z "$(genv REUSE)" ]'
reset_state; run_step "Check subdomain availability" ok "${RETRY[@]}"
check "attempt 2 with nothing on the domain passes and does not set REUSE" '[ $RC -eq 0 ] && [ -z "$(genv REUSE)" ] && grep -q "is available" <<<"$OUT"'
reset_state; run_step "Check subdomain availability" list_garbage "${RETRY[@]}"
check "an unreadable application list fails with coolify_unreachable (it must not read as free)" '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = coolify_unreachable ]'
check "  ...no application or app uuid text from Coolify reaches the log on a reuse" \
  'reset_state; run_step "Check subdomain availability" reuse "${RETRY[@]}"; ! grep -q "ln-provision" <<<"$OUT"'
# An application list answered with an empty body, or with something that is not a list ({}), is not "nothing on the domain":
# the step stops with the fixed error and coolify_unreachable, and no app is taken over or made.
for BODY in '' '{}'; do
  reset_state; printf '%s' "$BODY" > "$WORK/state/apps.json"
  run_step "Check subdomain availability" ok "${RETRY[@]}"
  check "an application list answered with '${BODY:-an empty body}' stops with the fixed error and coolify_unreachable (it must not read as free)" \
    '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = coolify_unreachable ] && grep -qxF "::error::The Coolify application list could not be read." <<<"$OUT" && ! grep -q "is available" <<<"$OUT" && [ -z "$(genv REUSE)" ] && [ -z "$(genv APP_UUID)" ]'
done

reset_state; run_step "Create Coolify application" ok PROVISION_ID_INPUT="$PID"
check "create tags the app with the description ln-provision:{provision_id}" \
  '[ $RC -eq 0 ] && [ "$(head -1 "$WORK/state/bodies.log" | jq -r .description)" = "ln-provision:$PID" ]'
reset_state; run_step "Create Coolify application" ok
check "a manual run's app gets no description" '[ $RC -eq 0 ] && ! head -1 "$WORK/state/bodies.log" | jq -e "has(\"description\")" >/dev/null'
check "the create step is skipped when REUSE is true" \
  '[ "$(jq -r "[.jobs.provision.steps[] | select(.name == \"Create Coolify application\") | .if] | .[0]" "$WORK/wf.json")" = "env.REUSE != '"'"'true'"'"'" ]'
reset_state; run_step "Deploy instance" ok REUSE=true APP_UUID=half123
check "a reused app is redeployed with force=true" \
  '[ $RC -eq 0 ] && grep -qx "POST http://coolify.test/api/v1/deploy?uuid=half123&force=true -" "$WORK/state/requests.log"'
DELETES="$(grep -vE '^\s*#' "$WF" | grep -E -- '(-X *|--request +)DELETE')"
check "the workflow never deletes an application (its only DELETE calls are env-var rows under \$ENVS_URL)" \
  '[ -n "$DELETES" ] && [ -z "$(grep -v "ENVS_URL" <<<"$DELETES")" ]'

echo "# Keys and passwords are written only by the run that creates the site"
# A secret name is written only by the run that creates its row; an existing row is never replaced or deleted by a
# workflow, whatever it reads as. The rows of a new site are created with the site, so this means the run that creates
# the site (the Create step's output in the same run). Every later run keeps a name whose rows all hold one value and
# refuses anything else before its first write. Every case compares the six names' stored rows (uuid and value) before
# and after the run, so a DELETE or a write under one of them shows, whatever requests.log says.
seed_old_pair() {  # the same app, as a practice first provisioning left it
  seed_old_secrets
  add_rows '[{"uuid":"w1","key":"WEB3_ENABLED","value":"true","is_preview":false},
             {"uuid":"s1","key":"SPONSOR_RELAYER_PRIVATE_KEY","value":"0x'"$HK"'","is_preview":false},
             {"uuid":"s2","key":"SPONSOR_RELAYER_TOKEN","value":"'"$HT"'","is_preview":false}]'
}
reset_parsed() {  # a new app as Coolify's compose parse leaves it, with the empty relayer rows (the token twice)
  reset_state
  jq '[.[] | select(.uuid | IN("u10", "u11", "u12") | not)]' "$WORK/state/envs.json" > "$WORK/e.json" && mv "$WORK/e.json" "$WORK/state/envs.json"
  add_rows '[{"uuid":"pk1","key":"SPONSOR_RELAYER_PRIVATE_KEY","value":"","is_preview":false},
             {"uuid":"pt1","key":"SPONSOR_RELAYER_TOKEN","value":"","is_preview":false},
             {"uuid":"pt2","key":"SPONSOR_RELAYER_TOKEN","value":"","is_preview":false}]'
}
secret_rows() { jq -cS --arg re "^($SIX_SECRETS)\$" '[.[] | select(.key | test($re))] | sort_by(.uuid)' "$WORK/state/envs.json"; }
store() { jq -cS . "$WORK/state/envs.json"; }
clear_logs() { : > "$WORK/state/requests.log"; : > "$WORK/state/bodies.log"; : > "$WORK/github_env"; : > "$WORK/github_output"; }
no_secret_sent() { ! jq -Rr 'fromjson? | .key? // empty' "$WORK/state/bodies.log" | grep -qxE "$SIX_SECRETS"; }
no_secret_request() { ! grep -qE "^(PATCH|POST) [^ ]*/envs ($SIX_SECRETS)\$" "$WORK/state/requests.log"; }
writes_of() { grep -cE "^(PATCH|POST) [^ ]*/envs $1\$" "$WORK/state/requests.log"; }
sent_only() {  # sent_only KEY VALUE -> every body sent for KEY (and there is one) carries exactly VALUE
  jq -s -e --arg k "$1" --arg v "$2" '[.[] | select(.key == $k)] | length > 0 and all(.value == $v)' "$WORK/state/bodies.log" >/dev/null
}
deleted() { grep -qE "^DELETE .*/envs/$1 " "$WORK/state/requests.log"; }
row_value() { U="$1" jq -r '[.[] | select(.uuid == env.U)][0].value // ""' "$WORK/state/envs.json"; }
row_count() { U="$1" jq -r '[.[] | select(.uuid == env.U)] | length' "$WORK/state/envs.json"; }
prod_rows() { K="$1" jq -r '[.[] | select(.key == env.K and (.is_preview | not))] | length' "$WORK/state/envs.json"; }
# each_once KEY...: one production row each, and every body sent for it carries the one value stored (a missing row is a
# PATCH that answers 404, then a POST, of the same body)
each_once() {
  local k
  for k in "$@"; do
    { [ "$(prod_rows "$k")" -eq 1 ] && [ "$(jq -s --arg k "$k" '[.[] | select(.key == $k) | .value] | unique | length' "$WORK/state/bodies.log")" -eq 1 ] \
      && jq -s -e --arg k "$k" --arg v "$(stored "$k")" '[.[] | select(.key == $k)] | length > 0 and all(.value == $v)' "$WORK/state/bodies.log" >/dev/null; } || return 1
  done
}
none_deleted() { local u; for u in $(jq -r ".[].uuid" <<<"$1"); do deleted "$u" && return 1; done; return 0; }  # none_deleted ROWS_JSON
none_shown() { local v; while IFS= read -r v; do [ -n "$v" ] && grep -qF -- "$v" <<<"$OUT" && return 1; done < <(jq -r '.[].value // empty' <<<"$1"); return 0; }  # none_shown ROWS_JSON
retry() {  # retry SCENARIO WEB3 -> attempt 2 of the sign-up on the app the store holds, run as GitHub does (bash -e)
  STEP_FLAGS=-e run_step "Configure environment variables" "$1" "${SIGNUP[@]}" REUSE=true ATTEMPT_INPUT=2 WEB3_INPUT="$2" PRACTICE_RPC_URL="$WF_RPC"
}
practice_retry() { retry "$1" practice; }
HELD_TRUE='{"uuid":"w1","key":"WEB3_ENABLED","value":"true","is_preview":false}'
S1='{"uuid":"s1","key":"SPONSOR_RELAYER_PRIVATE_KEY","value":"0x'"$HK"'","is_preview":false}'
S2='{"uuid":"s2","key":"SPONSOR_RELAYER_TOKEN","value":"'"$HT"'","is_preview":false}'

# (A) The first provisioning makes each secret once
for W3 in practice off; do
  reset_parsed; run_step "Configure environment variables" ok "${SIGNUP[@]}" WEB3_INPUT="$W3" PRACTICE_RPC_URL="$WF_RPC"
  check "first provisioning ($W3): the run that creates the app succeeds and makes each database and admin secret once (one value sent, one row holding it, new random values)" \
    '[ $RC -eq 0 ] && each_once DRUPAL_ADMIN_PASS DB_PASSWORD DB_ROOT_PASSWORD DRUPAL_HASH_SALT && [[ "$(stored DB_PASSWORD)" =~ ^[0-9a-f]{32}$ ]] && [[ "$(stored DRUPAL_HASH_SALT)" =~ ^[0-9a-f]{64}$ ]] && [[ "$(stored DRUPAL_ADMIN_PASS)" =~ ^[0-9a-f]{32}$ ]]'
done
check "  ...with funds on (practice) the key and token too, once each, one row each; off writes neither" \
  'reset_parsed; run_step "Configure environment variables" ok "${SIGNUP[@]}" WEB3_INPUT=practice PRACTICE_RPC_URL="$WF_RPC"; [ $RC -eq 0 ] && [ "$(writes_of SPONSOR_RELAYER_PRIVATE_KEY)" -eq 1 ] && [ "$(writes_of SPONSOR_RELAYER_TOKEN)" -eq 1 ] && [ "$(prod_rows SPONSOR_RELAYER_TOKEN)" -eq 1 ] && [[ "$(stored SPONSOR_RELAYER_PRIVATE_KEY)" =~ ^0x[0-9a-f]{64}$ ]]'
reset_state; jq --arg re "^($SIX_SECRETS)\$" '[.[] | select(.key | test($re) | not)]' "$WORK/state/envs.json" > "$WORK/e.json" && mv "$WORK/e.json" "$WORK/state/envs.json"
BEFORE="$(store)"
run_step "Configure environment variables" ok "${SIGNUP[@]}" WEB3_INPUT=practice PRACTICE_RPC_URL="$WF_RPC"
check "first provisioning while the host never lists the six names: the wait ends after its limit with the one plain line, before any write, the app as it was" \
  '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && grep -qxF "::error::The host had not finished reading the site'"'"'s settings after 180 seconds. Nothing was stored or sent." <<<"$OUT" && no_writes_at_all && [ "$(store)" = "$BEFORE" ] && [ "$(grep -c "^GET .*/envs " "$WORK/state/requests.log")" -eq 37 ]'
# The run that creates the app refuses a name that already shows a real-looking value: a new app shows none
reset_state; jq 'map(if .uuid == "u6" then .value = "not-from-compose" else . end)' "$WORK/state/envs.json" > "$WORK/e.json" && mv "$WORK/e.json" "$WORK/state/envs.json"
BEFORE="$(store)"
STEP_FLAGS=-e run_step "Configure environment variables" ok "${SIGNUP[@]}"
check "the creating run finds a value already under DB_ROOT_PASSWORD: refused with its line, before any write, the store as it was" \
  '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && grep -qxF "$(line_taken DB_ROOT_PASSWORD)" <<<"$OUT" && no_writes_at_all && [ "$(store)" = "$BEFORE" ]'

# (B) A second run keeps what the first made: nothing written or deleted under the six names
for W3 in practice off; do
  reset_parsed; run_step "Configure environment variables" ok "${SIGNUP[@]}" WEB3_INPUT="$W3" PRACTICE_RPC_URL="$WF_RPC"
  FIRST_RC=$RC; BEFORE="$(secret_rows)"; clear_logs
  retry ok "$W3"
  check "second run ($W3): the first run succeeded, the retry succeeds and keeps every secret: the six names' rows are as the first run left them" \
    '[ "$FIRST_RC" -eq 0 ] && [ $RC -eq 0 ] && [ "$(secret_rows)" = "$BEFORE" ]'
  check "  ...no write, no body and no DELETE under any of the six names" \
    'no_secret_request && no_secret_sent && none_deleted "$BEFORE"'
  check "  ...no held secret value appears anywhere in the output (a kept value never reaches the shell)" 'none_shown "$BEFORE"'
done
# A later run with equal duplicate rows of a held secret keeps both and deletes neither; a non-secret duplicate is still cleaned
seed_old_secrets; add_rows '[{"uuid":"m1","key":"MAIL_FROM","value":"","is_preview":false},{"uuid":"m2","key":"MAIL_FROM","value":"","is_preview":false}]'
BEFORE="$(secret_rows)"
retry ok off
check "a later run on two equal DB_PASSWORD rows keeps both (no DELETE under a secret name) and still cleans a duplicate of another setting" \
  '[ $RC -eq 0 ] && [ "$(secret_rows)" = "$BEFORE" ] && ! deleted u5 && ! deleted u9 && { deleted m1 || deleted m2; } && no_secret_request'

# (C) An interrupted first provisioning is not resumed: a retry that finds a name empty or at its default refuses, and the row stays
reset_parsed; BEFORE="$(store)"
retry ok off
check "interrupted before any secret was written (every row as the compose parse left it): the retry is refused with the create-again line" \
  '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && grep -qxF "$(line_missing DRUPAL_ADMIN_PASS)" <<<"$OUT"'
check "  ...before any write of any kind: the store is as it was (the empty rows kept)" 'no_writes_at_all && [ "$(store)" = "$BEFORE" ]'
reset_parsed; STEP_FLAGS=-e run_step "Configure environment variables" fail_key "${SIGNUP[@]}" WEB3_INPUT=practice PRACTICE_RPC_URL="$WF_RPC"
FIRST_RC=$RC; BEFORE="$(store)"; clear_logs
practice_retry ok
check "interrupted at the key write (the database and admin secrets made, the key row left empty): the first run failed, the retry is refused naming the key" \
  '[ "$FIRST_RC" -ne 0 ] && [ "$(row_value pk1)" = "" ] && [ "$(row_count pk1)" -eq 1 ] && [ $RC -ne 0 ] && grep -qxF "$(line_missing SPONSOR_RELAYER_PRIVATE_KEY)" <<<"$OUT"'
check "  ...before any write of any kind: the empty key row and every made secret are as the first run left them" 'no_writes_at_all && [ "$(store)" = "$BEFORE" ]'

# (D) Selective blanking by NAME: the host sends "" for the six secret names, every other setting reads as stored. A later
#     run then cannot see what is held: it refuses before any write, and nothing is replaced or deleted.
for SETUP in seed_old_pair "seed_old_secrets; add_rows \"[\$HELD_TRUE,\"'{\"uuid\":\"e1\",\"key\":\"SPONSOR_RELAYER_PRIVATE_KEY\",\"value\":\"\",\"is_preview\":false},'\"\$S1,\$S2]\""; do
  eval "$SETUP"; BEFORE="$(store)"
  practice_retry selective
  check "selective ($SETUP): a practice retry is refused with the create-again line, before any write, the store as it was" \
    '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && grep -qxF "$(line_missing DRUPAL_ADMIN_PASS)" <<<"$OUT" && no_writes_at_all && [ "$(store)" = "$BEFORE" ]'
done
seed_old_secrets; BEFORE="$(store)"
retry selective off
check "selective: an off retry whose app holds the database and admin secrets is refused before any write, the store as it was" \
  '[ $RC -ne 0 ] && grep -qxF "$(line_missing DRUPAL_ADMIN_PASS)" <<<"$OUT" && no_writes_at_all && [ "$(store)" = "$BEFORE" ]'
seed_old_pair; BEFORE="$(store)"
practice_retry secrets_absent
check "secrets_absent: a host that leaves the six names out of the list: refused before any write, the store as it was" \
  '[ $RC -ne 0 ] && grep -qxF "$(line_missing DRUPAL_ADMIN_PASS)" <<<"$OUT" && no_writes_at_all && [ "$(store)" = "$BEFORE" ]'
seed_old_pair; BEFORE="$(secret_rows)"
practice_retry masked
check "masked: a host that shows the six names as ******** : the retry keeps them and writes nothing under them" \
  '[ $RC -eq 0 ] && [ "$(secret_rows)" = "$BEFORE" ] && no_secret_request && no_secret_sent'

# (E) The cleanup on a later run deletes nothing under a secret name; an unclear row refuses at the key check first
seed_old_secrets; add_rows "[$HELD_TRUE,"'{"uuid":"v1","key":"SPONSOR_RELAYER_PRIVATE_KEY","value":"","is_preview":true},
  {"uuid":"v2","key":"SPONSOR_RELAYER_TOKEN","value":"","is_preview":true},'"$S1,$S2]"
BEFORE="$(secret_rows)"
practice_retry ok
check "cleanup (1): empty preview rows listed before the held key and token: the retry succeeds, nothing under the six names deleted or written" \
  '[ $RC -eq 0 ] && [ "$(secret_rows)" = "$BEFORE" ] && no_secret_request && no_secret_sent'
seed_old_secrets; add_rows "[$HELD_TRUE,"'{"uuid":"e1","key":"SPONSOR_RELAYER_PRIVATE_KEY","value":"","is_preview":false},'"$S1,$S2]"
BEFORE="$(store)"
practice_retry ok
check "cleanup (2): an empty production key row ahead of the held key: refused before any write (unclear), both rows kept" \
  '[ $RC -ne 0 ] && grep -qxF "$(line_unclear SPONSOR_RELAYER_PRIVATE_KEY)" <<<"$OUT" && no_writes_at_all && [ "$(store)" = "$BEFORE" ]'
seed_old_secrets; jq 'map(if .uuid == "u5" then .value = "" else . end)' "$WORK/state/envs.json" > "$WORK/e.json" && mv "$WORK/e.json" "$WORK/state/envs.json"
BEFORE="$(store)"
retry ok off
check "cleanup (2b): an empty database password row ahead of the held one: refused before any write, both rows kept" \
  '[ $RC -ne 0 ] && grep -qxF "$(line_unclear DB_PASSWORD)" <<<"$OUT" && no_writes_at_all && [ "$(store)" = "$BEFORE" ]'
seed_old_secrets; jq 'map(if .uuid == "u9" then .value = "otherdbpass" else . end)' "$WORK/state/envs.json" > "$WORK/e.json" && mv "$WORK/e.json" "$WORK/state/envs.json"
BEFORE="$(store)"
retry ok off
check "cleanup (2c): two database password rows holding different values: refused before any write, both rows kept" \
  '[ $RC -ne 0 ] && grep -qxF "$(line_unclear DB_PASSWORD)" <<<"$OUT" && no_writes_at_all && [ "$(store)" = "$BEFORE" ]'
# (3) a late straggler with another value on the creating run: two different values stop the cleanup before any DELETE
reset_state
STEP_FLAGS=-e run_step "Configure environment variables" late_key_row "${CONFIG_DEFAULTS[@]}" WEB3_INPUT=practice PRACTICE_RPC_URL="$WF_RPC"
LATE="0x$(printf 'ef%.0s' $(seq 32))"; OWN="$(row_value u10)"
check "cleanup (3): a late production key row with another value: pass 2 deletes nothing under the name after the write, and the read-back stops the run with env_failed" \
  '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && grep -qxF "::error::SPONSOR_RELAYER_PRIVATE_KEY: expected exactly one production variable" <<<"$OUT"'
check "  ...no DELETE comes after the run wrote the key, and both key rows are still stored" \
  'awk "/^(PATCH|POST) .*\/envs SPONSOR_RELAYER_PRIVATE_KEY\$/ {seen = 1} seen && /^DELETE / {bad = 1} END {exit bad}" "$WORK/state/requests.log" && [ "$(prod_rows SPONSOR_RELAYER_PRIVATE_KEY)" -eq 2 ]'
check "  ...neither key value reaches the output outside ::add-mask:: lines" \
  '[ -n "$OWN" ] && [ "$(grep -F -e "${LATE#0x}" -e "${OWN#0x}" <<<"$OUT" | grep -vc "^::add-mask::")" -eq 0 ]'
# (4) hidden values with duplicate key rows: refused at the key check before any write
seed_old_secrets
add_rows "[$HELD_TRUE,"'{"uuid":"e1","key":"SPONSOR_RELAYER_PRIVATE_KEY","is_preview":false},{"uuid":"s1","key":"SPONSOR_RELAYER_PRIVATE_KEY","is_preview":false},'"$S2]"
BEFORE="$(store)"
practice_retry ok
check "cleanup (4): key rows whose values cannot be read (other rows readable): refused before any write, every row kept" \
  '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && grep -qxF "$(line_unclear SPONSOR_RELAYER_PRIVATE_KEY)" <<<"$OUT" && no_writes_at_all && [ "$(store)" = "$BEFORE" ]'
# (5) on the creating run, empty duplicate key and token rows from the compose parse are still cleaned, preview copies are not touched
reset_state
add_rows '[{"uuid":"e1","key":"SPONSOR_RELAYER_PRIVATE_KEY","value":"","is_preview":false},{"uuid":"e2","key":"SPONSOR_RELAYER_PRIVATE_KEY","value":"","is_preview":false},
  {"uuid":"t1","key":"SPONSOR_RELAYER_TOKEN","value":"","is_preview":false},{"uuid":"t2","key":"SPONSOR_RELAYER_TOKEN","value":"","is_preview":false},
  {"uuid":"pk","key":"SPONSOR_RELAYER_PRIVATE_KEY","value":"","is_preview":true},{"uuid":"pt","key":"SPONSOR_RELAYER_TOKEN","value":"","is_preview":true}]'
run_step "Configure environment variables" ok "${CONFIG_DEFAULTS[@]}" WEB3_INPUT=practice PRACTICE_RPC_URL="$WF_RPC"
check "cleanup (5): on the creating run, empty duplicate key and token rows are cleaned: one production row of each is left, holding this run's value" \
  '[ $RC -eq 0 ] && [ "$(prod_rows SPONSOR_RELAYER_PRIVATE_KEY)" -eq 1 ] && [ "$(prod_rows SPONSOR_RELAYER_TOKEN)" -eq 1 ] && [ -n "$(stored SPONSOR_RELAYER_PRIVATE_KEY)" ] && [ -n "$(stored SPONSOR_RELAYER_TOKEN)" ] && grep -q "Verified: no duplicates remain" <<<"$OUT"'
check "cleanup (5b): the empty preview key and token rows are still stored (production and preview rows never dedup against each other)" \
  '[ "$(row_count pk)" -eq 1 ] && [ "$(row_count pt)" -eq 1 ]'
# (6) the cleanup's own read on a retry answers 200 with an empty or whitespace-only body (after the first read and the key
#     checks passed: a practice retry reads once, then six key checks, then the cleanup; an off retry once, four, the cleanup)
EMPTY_LIST_MSG="::error::The env var list could not be read (empty, not a list, or no value this token can read); duplicate cleanup stopped."
for SC in envs_empty_at_8 envs_blank_at_8; do
  seed_old_pair; BEFORE="$(store)"
  practice_retry "$SC"
  check "cleanup (6, $SC): a practice retry whose cleanup read is that answer stops with the fixed error and env_failed, before any write" \
    '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && grep -qxF "$EMPTY_LIST_MSG" <<<"$OUT" && no_writes_at_all && [ "$(store)" = "$BEFORE" ]'
done
for SC in envs_empty_at_6 envs_blank_at_6; do
  seed_old_secrets; BEFORE="$(store)"
  retry "$SC" off
  check "cleanup (6, $SC): an off retry whose cleanup read is that answer stops with the fixed error, before any write" \
    '[ $RC -ne 0 ] && grep -qxF "$EMPTY_LIST_MSG" <<<"$OUT" && no_writes_at_all && [ "$(store)" = "$BEFORE" ]'
done
# (7) a key check's own read answers 200 with an empty or whitespace-only body: unclear, refused, nothing written
for SC in envs_empty_at_6 envs_blank_at_6; do
  seed_old_pair; BEFORE="$(store)"
  practice_retry "$SC"
  check "key check (7, $SC): a practice retry whose key read (the sixth) is that answer is refused naming the key, before any write" \
    '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && grep -qxF "::error::This app'"'"'s settings did not come back as one readable list, so SPONSOR_RELAYER_PRIVATE_KEY was not checked. Nothing was stored or sent." <<<"$OUT" && no_writes_at_all && [ "$(store)" = "$BEFORE" ]'
done
# (8) A retry reads the app's settings first, before any write: the answer must be one list in which this token reads at
#     least one value. Values left out and values sent back as empty strings stop it at that first read.
GUARD_LINE="::error::Could not read this app's settings, or this token cannot read their values; nothing was stored or sent."
only_one_read() { no_writes_at_all && [ "$(grep -c "^GET [^ ]*/envs " "$WORK/state/requests.log")" -eq 1 ]; }
for SC in hidden blanked; do
  seed_old_pair; BEFORE="$(store)"
  practice_retry "$SC"
  check "first read (8, $SC): a practice retry stops with the fixed line and env_failed, one read, no write, the store as it was" \
    '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && grep -qxF "$GUARD_LINE" <<<"$OUT" && only_one_read && [ "$(store)" = "$BEFORE" ]'
  seed_old_secrets; BEFORE="$(store)"
  retry "$SC" off
  check "first read (8, $SC): an off retry stops the same way, the store as it was" \
    '[ $RC -ne 0 ] && grep -qxF "$GUARD_LINE" <<<"$OUT" && only_one_read && [ "$(store)" = "$BEFORE" ]'
done
# (9) A database password row with no value field on a retry: refused at its key check, before any write
seed_old_secrets
jq '[.[] | select(.uuid != "u9")] | map(if .uuid == "u5" then del(.value) else . end)' "$WORK/state/envs.json" > "$WORK/e.json" && mv "$WORK/e.json" "$WORK/state/envs.json"
BEFORE="$(store)"
retry ok off
check "key check (9): a database password row this token cannot read is refused naming it, before any write, the store as it was" \
  '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && grep -qxF "$(line_unclear DB_PASSWORD)" <<<"$OUT" && no_writes_at_all && [ "$(store)" = "$BEFORE" ]'

# (F) Only the Create step's own output in this run counts as "this run created the app"
CREATE_ID="$(jq -r '[.jobs.provision.steps[] | select(.name == "Create Coolify application")][0].id // ""' "$WORK/wf.json")"
CONF_FLAG="$(jq -r '[.jobs.provision.steps[] | select(.name == "Configure environment variables")][0].env.CREATED_APP_UUID // ""' "$WORK/wf.json")"
check "flag: the Configure step's CREATED_APP_UUID is exactly the Create step's output (\${{ steps.create.outputs.app_uuid }}), and the Create step's id is create" \
  '[ "$CREATE_ID" = create ] && [ "$CONF_FLAG" = "\${{ steps.create.outputs.app_uuid }}" ]'
check "flag: no input, workflow env, job env or other step env names CREATED_APP_UUID" \
  '[ "$(jq "[(.[\"true\"] // .on).workflow_dispatch.inputs // {} | keys[] | ascii_upcase | select(. == \"CREATED_APP_UUID\")] + [(.env // {}), (.jobs[].env // {}) | keys[] | select(. == \"CREATED_APP_UUID\")] + [.jobs.provision.steps[] | select(.name != \"Configure environment variables\") | (.env // {}) | keys[] | select(. == \"CREATED_APP_UUID\")] | length" "$WORK/wf.json")" -eq 0 ]'
check "flag: no step writes CREATED_APP_UUID or app_uuid to GITHUB_ENV, and only the Create step writes app_uuid to GITHUB_OUTPUT" \
  '! grep -qE "CREATED_APP_UUID.*GITHUB_ENV|app_uuid.*GITHUB_ENV" "$WF" && [ "$(jq -r "[.jobs.provision.steps[] | select((.run // \"\") | test(\"app_uuid=.*GITHUB_OUTPUT\")) | .name] | join(\",\")" "$WORK/wf.json")" = "Create Coolify application" ]'
check "flag: the Create step runs only when REUSE is not true" \
  '[ "$(jq -r "[.jobs.provision.steps[] | select(.name == \"Create Coolify application\") | .if] | .[0]" "$WORK/wf.json")" = "env.REUSE != '"'"'true'"'"'" ]'
reset_state; run_step "Create Coolify application" ok PROVISION_ID_INPUT="$PID"
check "flag: the Create step's output names the app it created" '[ $RC -eq 0 ] && grep -qx "app_uuid=app123" "$WORK/github_output"'
for FLAG in "CREATED_APP_UUID=" "CREATED_APP_UUID=app999"; do
  reset_state; BEFORE="$(store)"
  STEP_FLAGS=-e run_step "Configure environment variables" ok "${SIGNUP[@]}" "$FLAG"
  check "flag ($FLAG): without the Create step's output naming this app, a run on a new app makes no secret: refused before any write" \
    '[ $RC -ne 0 ] && grep -qxF "$(line_missing DRUPAL_ADMIN_PASS)" <<<"$OUT" && no_writes_at_all && [ "$(store)" = "$BEFORE" ]'
done
reset_state; BEFORE="$(store)"
STEP_FLAGS=-e run_step "Configure environment variables" ok "${SIGNUP[@]}" REUSE=true ATTEMPT_INPUT=2 CREATED_APP_UUID=app123
check "flag: REUSE=true next to a matching CREATED_APP_UUID is a later run: refused on a new app's rows, before any write" \
  '[ $RC -ne 0 ] && grep -qxF "$(line_missing DRUPAL_ADMIN_PASS)" <<<"$OUT" && no_writes_at_all && [ "$(store)" = "$BEFORE" ]'

# The Create step's answer: only the host's own "created" (curl exit 0, HTTP 201, one object with one id) makes this
# run the one that created the app. Every other answer stops the step with no output and no APP_UUID.
for SC in create_409_id create_200_id create_two create_list; do
  reset_state; run_step "Create Coolify application" "$SC" PROVISION_ID_INPUT="$PID"
  check "flag ($SC): an answer other than one created app gives no output and no APP_UUID, and the step fails" \
    '[ $RC -ne 0 ] && [ ! -s "$WORK/github_output" ] && ! grep -q "^APP_UUID=" "$WORK/github_env" && [ "$(genv FAIL_REASON)" = create_failed ]'
done

# (H) The real host's shape (Coolify 4.7.6, from its source; unverified until a run): a new compose app lists every name
#     the compose file uses with no saved value (null), each with a preview copy, and the site address rows with text.
echo "# Configure environment variables: a new app as Coolify 4.7.6 lists it"
COMPOSE_NAMES="$(grep -oE '\$\{[A-Za-z_][A-Za-z0-9_]*' "$REPO/docker-compose.yaml" | sed 's/^\${//' | sort -u | grep -v '^SERVICE_' | jq -Rsc 'split("\n") | map(select(. != ""))')"
reset_476() {  # reset_476 [NAME...] -> the store as 4.7.6 is read to list a new app; the names given are left out
  reset_state
  L="$COMPOSE_NAMES" X="$(printf '%s\n' "$@" | jq -Rsc 'split("\n") | map(select(. != ""))')" jq -n '
    [(env.L | fromjson)[] | select(IN((env.X | fromjson)[]) | not) | . as $n
      | {uuid: ("c-" + $n), key: $n, value: null, is_preview: false}, {uuid: ("cp-" + $n), key: $n, value: null, is_preview: true}]
    + [{uuid: "sf", key: "SERVICE_FQDN_OPENSOCIAL", value: "demo.localnodes.xyz", is_preview: false},
       {uuid: "su", key: "SERVICE_URL_OPENSOCIAL", value: "https://demo.localnodes.xyz", is_preview: false}]' > "$WORK/state/envs.json"
  printf '%s' "$COMPOSE_NAMES" > "$WORK/state/compose_names.json"
}
previews_untouched() {  # every preview copy of the six names still holds nothing
  [ "$(jq --arg re "^($SIX_SECRETS)\$" '[.[] | select(.is_preview and (.key | test($re)) and .value != null)] | length' "$WORK/state/envs.json")" -eq 0 ]
}
for W3 in practice off; do
  reset_476
  STEP_FLAGS=-e run_step "Configure environment variables" ok "${SIGNUP[@]}" WEB3_INPUT=$W3 PRACTICE_RPC_URL="$WF_RPC"
  check "4.7.6 ($W3): the run that created the app passes its key check on rows with no saved value and succeeds" \
    '[ $RC -eq 0 ] && ! grep -q "did not clearly show" <<<"$OUT"'
  check "  ...($W3) each database and admin secret made once (one value sent, one site row holding it), no DELETE at all" \
    'each_once DRUPAL_ADMIN_PASS DB_PASSWORD DB_ROOT_PASSWORD DRUPAL_HASH_SALT && ! grep -q "^DELETE " "$WORK/state/requests.log"'
  check "  ...($W3) a site row and its preview copy are not duplicates: every preview copy of the six names is left as it was (nothing)" \
    'previews_untouched && [ "$(jq "[.[] | select(.is_preview)] | length" "$WORK/state/envs.json")" -eq "$(jq length <<<"$COMPOSE_NAMES")" ]'
done
check "  ...practice: the key and token made once each, one site row each" \
  'reset_476; STEP_FLAGS=-e run_step "Configure environment variables" ok "${SIGNUP[@]}" WEB3_INPUT=practice PRACTICE_RPC_URL="$WF_RPC"; [ $RC -eq 0 ] && each_once SPONSOR_RELAYER_PRIVATE_KEY SPONSOR_RELAYER_TOKEN && previews_untouched'
reset_476; BEFORE="$(store)"
STEP_FLAGS=-e run_step "Configure environment variables" ok "${SIGNUP[@]}" REUSE=true ATTEMPT_INPUT=2 WEB3_INPUT=practice PRACTICE_RPC_URL="$WF_RPC"
check "4.7.6: a run that reuses such an app (nothing made yet) is refused before any write, the app as it was" \
  '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && grep -qxF "$(line_missing DRUPAL_ADMIN_PASS)" <<<"$OUT" && no_writes_at_all && [ "$(store)" = "$BEFORE" ]'
check "  ...and its refusal says what it saw, names and kinds only" \
  'grep -qxF "What this run saw (names and kinds only, no values): a list of $(jq length "$WORK/state/envs.json") rows, 0 without a value field, 0 not objects; DRUPAL_ADMIN_PASS: null, preview null; DB_PASSWORD: null, preview null; DB_ROOT_PASSWORD: null, preview null; DRUPAL_HASH_SALT: null, preview null; SPONSOR_RELAYER_PRIVATE_KEY: null, preview null; SPONSOR_RELAYER_TOKEN: null, preview null" <<<"$OUT"'
reset_476; jq 'map(if .uuid == "cp-DB_PASSWORD" then .value = "preview-only-value" else . end)' "$WORK/state/envs.json" > "$WORK/e.json" && mv "$WORK/e.json" "$WORK/state/envs.json"
STEP_FLAGS=-e run_step "Configure environment variables" ok "${SIGNUP[@]}" WEB3_INPUT=off PRACTICE_RPC_URL="$WF_RPC"
check "4.7.6: a preview row holding a value is never read as the site's value: the creating run goes ahead and the preview row is left as it was" \
  '[ $RC -eq 0 ] && [ "$(row_value cp-DB_PASSWORD)" = preview-only-value ] && [[ "$(stored DB_PASSWORD)" =~ ^[0-9a-f]{32}$ ]]'

# The compose file is read by a job that runs after the app is made: the run waits for it, bounded
for SC in compose_late compose_partial; do
  reset_476
  STEP_FLAGS=-e run_step "Configure environment variables" "$SC" "${SIGNUP[@]}" WEB3_INPUT=practice PRACTICE_RPC_URL="$WF_RPC"
  check "wait ($SC): the first reads do not list the six names yet; the run waits, then succeeds and makes each once" \
    '[ $RC -eq 0 ] && each_once DRUPAL_ADMIN_PASS DB_PASSWORD DB_ROOT_PASSWORD DRUPAL_HASH_SALT SPONSOR_RELAYER_PRIVATE_KEY SPONSOR_RELAYER_TOKEN && [ "$(awk "/^(PATCH|POST) /{exit} /^GET .*\/envs /{n++} END{print n+0}" "$WORK/state/requests.log")" -ge 4 ]'
done
reset_476
STEP_FLAGS=-e run_step "Configure environment variables" ok "${SIGNUP[@]}" WEB3_INPUT=practice PRACTICE_RPC_URL="$WF_RPC"
check "wait: on a list that is already complete the run reads it twice before its key check" \
  '[ $RC -eq 0 ] && grep -q "^Waiting for Coolify to read the site'"'"'s settings from the compose file...$" <<<"$OUT"'
seed_old_secrets
STEP_FLAGS=-e run_step "Configure environment variables" ok "${SIGNUP[@]}" REUSE=true ATTEMPT_INPUT=2 WEB3_INPUT=off PRACTICE_RPC_URL="$WF_RPC"
check "wait: a run that reuses its app does not wait (its compose file was read long ago)" \
  '! grep -q "^Waiting for Coolify" <<<"$OUT"'
# The compose job arriving after the run's writes (as 4.7.6 is read: it finds a name's row and changes nothing, adds rows
# only for names without one)
reset_476 IMAGE_TAG MAIL_FROM DRUPAL_SITE_NAME
STEP_FLAGS=-e run_step "Configure environment variables" compose_after_write "${SIGNUP[@]}" WEB3_INPUT=practice PRACTICE_RPC_URL="$WF_RPC"
check "late compose job: the run succeeds, the values it wrote are kept, one site row each, and the job's late rows add no second row under any name" \
  '[ $RC -eq 0 ] && [ -e "$WORK/state/compose-loaded" ] && each_once DRUPAL_ADMIN_PASS DB_PASSWORD DB_ROOT_PASSWORD DRUPAL_HASH_SALT SPONSOR_RELAYER_PRIVATE_KEY SPONSOR_RELAYER_TOKEN && [ "$(stored IMAGE_TAG)" = 9b8e2a1 ] && [ "$(prod_rows IMAGE_TAG)" -eq 1 ] && [ "$(jq "[group_by(.key, (.is_preview | not | not))[] | select(length > 1)] | length" "$WORK/state/envs.json")" -eq 0 ]'

# Duplicates under the six names on the run that created the app: deleted only while every row of the name holds nothing,
# only before the run's first write; a duplicate holding a value is never deleted
reset_476; add_rows '[{"uuid":"c2-SPONSOR_RELAYER_TOKEN","key":"SPONSOR_RELAYER_TOKEN","value":null,"is_preview":false}]'
STEP_FLAGS=-e run_step "Configure environment variables" ok "${SIGNUP[@]}" WEB3_INPUT=practice PRACTICE_RPC_URL="$WF_RPC"
check "twin: two token rows holding nothing on the new app: one is deleted before the first write, the token is then written once" \
  '[ $RC -eq 0 ] && awk "/^DELETE .*\/envs\/c2?-SPONSOR_RELAYER_TOKEN /{d = NR} /^(PATCH|POST) /{if (!w) w = NR} END{exit !(d && d < w)}" "$WORK/state/requests.log" && each_once SPONSOR_RELAYER_TOKEN'
for V in '"held-value-0004"' '"changeme"'; do
  reset_476; add_rows '[{"uuid":"c2-DB_PASSWORD","key":"DB_PASSWORD","value":'"$V"',"is_preview":false}]'; BEFORE="$(store)"
  STEP_FLAGS=-e run_step "Configure environment variables" ok "${SIGNUP[@]}" WEB3_INPUT=off PRACTICE_RPC_URL="$WF_RPC"
  check "twin ($V): a database password row holding a value beside an empty one on the new app: no row deleted, nothing written, the app as it was" \
    '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = env_failed ] && no_writes_at_all && [ "$(store)" = "$BEFORE" ] && ! grep -q "held-value-0004" <<<"$OUT"'
done
seed_old_secrets; BEFORE="$(secret_rows)"
retry ok off
check "twin: a reusing run deletes nothing under the six names (two equal database password rows kept)" \
  '[ $RC -eq 0 ] && [ "$(secret_rows)" = "$BEFORE" ] && ! grep -qE "^DELETE .*/envs/(u5|u9) " "$WORK/state/requests.log"'
reset_476
STEP_FLAGS=-e run_step "Configure environment variables" empty_twin_after "${SIGNUP[@]}" WEB3_INPUT=off PRACTICE_RPC_URL="$WF_RPC"
check "twin after the write: an admin password row holding nothing that turns up after the run wrote ours is not deleted; the read-back stops the run" \
  '[ $RC -ne 0 ] && grep -qxF "::error::DRUPAL_ADMIN_PASS: expected exactly one production variable" <<<"$OUT" && ! grep -q "^DELETE .*/envs/twin1 " "$WORK/state/requests.log" && [ "$(row_count twin1)" -eq 1 ]'
# A key or password row with no value field on the app the run just created, other rows readable: not held, the run
# makes it (the cleanup does not read one such row as "this token is shown no values")
reset_476; jq 'map(if .uuid == "c-DB_PASSWORD" then del(.value) else . end)' "$WORK/state/envs.json" > "$WORK/e.json" && mv "$WORK/e.json" "$WORK/state/envs.json"
STEP_FLAGS=-e run_step "Configure environment variables" ok "${SIGNUP[@]}" WEB3_INPUT=off PRACTICE_RPC_URL="$WF_RPC"
check "one row without a value field on the new app (others readable): the creating run makes it once and succeeds" \
  '[ $RC -eq 0 ] && each_once DB_PASSWORD && [[ "$(stored DB_PASSWORD)" =~ ^[0-9a-f]{32}$ ]]'
POLL_CURL="$(step_script "Configure environment variables" | grep -A1 "ROWS_NOW=\$(curl" | head -1)"
check "wait: each read of the wait gives up on its own (connect and total time limits), and the wait also ends by the clock" \
  'grep -q -- "--connect-timeout 10 --max-time 20" <<<"$POLL_CURL" && step_script "Configure environment variables" | grep -qF "[ \$((SECONDS - WAIT_START)) -ge \"\$COMPOSE_WAIT_LIMIT\" ]"'
reset_476; add_rows '[{"uuid":"c2-SPONSOR_RELAYER_TOKEN","key":"SPONSOR_RELAYER_TOKEN","value":null,"is_preview":false}]'
STEP_FLAGS=-e run_step "Configure environment variables" fill_after_delete "${SIGNUP[@]}" WEB3_INPUT=practice PRACTICE_RPC_URL="$WF_RPC"
check "re-read: a name that comes to hold a value between the cleanup and the first write stops the run there, nothing written" \
  '[ $RC -ne 0 ] && grep -qxF "$(line_taken DRUPAL_ADMIN_PASS)" <<<"$OUT" && ! grep -qE "^(PATCH|POST) " "$WORK/state/requests.log" && ! grep -q "appeared-between-reads" <<<"$OUT"'

echo "# Deadlines fail the run"
reset_state; run_step "Wait for deployment" ok
check "deployment that finishes passes" '[ $RC -eq 0 ] && grep -q "Deployment complete" <<<"$OUT"'
reset_state; run_step "Wait for deployment" deploy_stuck
check "deployment still in progress at the deadline fails" '[ $RC -ne 0 ] && grep -q "did not finish within 5 min (last status: in_progress)" <<<"$OUT" && [ "$(grep -c "/deployments/" "$WORK/state/requests.log")" -eq 30 ]'
reset_state; run_step "Wait for deployment" deploy_garbage
check "unreadable deployment status at the deadline fails" '[ $RC -ne 0 ] && grep -q "last status: unknown" <<<"$OUT"'
reset_state; run_step "Wait for site to become healthy" ok
check "site answering 200 passes" '[ $RC -eq 0 ] && grep -qx "HTTP_CODE=200" "$WORK/github_env"'
reset_state; run_step "Wait for site to become healthy" site503
check "site still 503 at the deadline fails" '[ $RC -ne 0 ] && grep -q "Site not healthy after 10 min (last HTTP 503" <<<"$OUT" && [ "$(grep -c "/user/login" "$WORK/state/requests.log")" -eq 60 ]'

echo "# Summary and callbacks (P1 #1, D-05, D-17)"
reset_state; run_step "Summary" ok DEMO_MODULE_INPUT=localnodes_demo GEMINI_KEY_TIER_INPUT=paid SITE_NAME="$MANIFEST_SITE" ORGANIZER_EMAIL="$MANIFEST_EMAIL"
check "Summary step passes" '[ $RC -eq 0 ] && grep -q "Coolify UUID" "$WORK/summary.md"'
check "  ...the run Summary holds no organizer email and no community name (D-05)" \
  '! grep -qiE "fernhollow|Fern Hollow|@" "$WORK/summary.md"'
check "  ...and the workflow has no Organizer Email row at all" '! grep -q "Organizer Email" "$WF"'

# cb_run STEP [NAME=VALUE ...]: runs a Notify step with a valid provision and the per-provision token
cb_run() { local S="$1"; shift; reset_state; run_step "$S" ok CALLBACK_URL_INPUT=https://cb.test PROVISION_ID_INPUT="$PID" ATTEMPT_INPUT=2 \
  PROVISION_TOKEN="$TOKEN" CALLBACK_SECRET="$SECRET" "$@"; }
for S in "Notify status - provisioning" "Notify status - installing"; do
  ST="${S##* - }"
  cb_run "$S"
  check "$S: body is {provision_id, attempt 2 (a number), status $ST, site_url, source workflow}" \
    '[ $RC -eq 0 ] && [ "$(head -1 "$WORK/state/bodies.log" | jq -cS .)" = "{\"attempt\":2,\"provision_id\":\"$PID\",\"site_url\":\"https://demo.localnodes.xyz\",\"source\":\"workflow\",\"status\":\"$ST\"}" ]'
  check "  ...no email, session id or free-text error in the body" '! head -1 "$WORK/state/bodies.log" | jq -e "has(\"email\") or has(\"session_id\") or has(\"error\")" >/dev/null'
  check "  ...authenticated with the per-provision token, never the shared secret" \
    'grep -qx "POST https://cb.test/api/provision-callback Bearer $TOKEN" "$WORK/state/auth.log" && ! grep -qF -- "$SECRET" "$WORK/state/auth.log"'
  cb_run "$S" PROVISION_ID_INPUT="$INJECT" ATTEMPT_INPUT=1
  check "  ...an injected provision_id runs nothing and is sent as JSON data" \
    '[ $RC -eq 0 ] && ! ls "$WORK"/PWNED* >/dev/null 2>&1 && [ "$(head -1 "$WORK/state/bodies.log" | jq -r .provision_id)" = "$INJECT" ]'
  cb_run "$S" CALLBACK_URL_INPUT=https://evil.test
  check "  ...it posts to the pinned origin even when the environment holds another callback_url" \
    '[ $RC -eq 0 ] && grep -qx "POST https://cb.test/api/provision-callback -" "$WORK/state/requests.log" && ! grep -q "evil.test" "$WORK/state/requests.log" "$WORK/state/auth.log"'
  reset_state; run_step "$S" callback_down CALLBACK_URL_INPUT=https://cb.test PROVISION_ID_INPUT="$PID" ATTEMPT_INPUT=1 PROVISION_TOKEN="$TOKEN"
  check "  ...an unreachable sign-up app is a warning, not a failure" '[ $RC -eq 0 ] && grep -q "callback failed (non-fatal)" <<<"$OUT"'
done

echo "# Failure reasons (D-17): each failing step writes one code to FAIL_REASON"
check "the workflow writes at least 8 FAIL_REASON= lines" '[ "$(grep -c "FAIL_REASON=" "$WF")" -ge 8 ]'
# reason_case STEP SCENARIO EXPECTED [NAME=VALUE ...]: a forced failure leaves FAIL_REASON=EXPECTED
# (EXPECTED "none" = the step passes and writes no reason)
reason_case() {
  local step="$1" scenario="$2" want="$3"; shift 3
  reset_state; run_step "$step" "$scenario" "$@"
  if [ "$want" = none ]; then
    check "$step ($scenario) passes and sets no FAIL_REASON" '[ $RC -eq 0 ] && ! grep -q "FAIL_REASON" "$WORK/github_env"'
  else
    check "$step ($scenario) fails with FAIL_REASON=$want" '[ $RC -ne 0 ] && [ "$(genv FAIL_REASON)" = "$want" ]'
  fi
}
reason_case "Validate inputs" ok invalid_request SUBDOMAIN_INPUT=Bad_Name IMAGE_TAG_INPUT=
reason_case "Validate inputs" ok invalid_request SUBDOMAIN_INPUT=www IMAGE_TAG_INPUT=
reason_case "Validate inputs" ok invalid_request SUBDOMAIN_INPUT=demo IMAGE_TAG_INPUT=ZZZ
reason_case "Fetch provision manifest" manifest_401 manifest_failed "${MF[@]}"
reason_case "Check subdomain availability" ok none
reason_case "Check subdomain availability" list503 coolify_unreachable
reason_case "Check subdomain availability" taken subdomain_taken
reason_case "Create Coolify application" ok none
reason_case "Create Coolify application" create_fail create_failed
reason_case "Configure environment variables" ok none "${CONFIG_DEFAULTS[@]}"
reason_case "Configure environment variables" all503 env_failed "${CONFIG_DEFAULTS[@]}"
reason_case "Configure environment variables" delete503 env_failed "${CONFIG_DEFAULTS[@]}"
reason_case "Configure environment variables" readback_wrong env_failed "${CONFIG_DEFAULTS[@]}"
reason_case "Deploy instance" ok none
reason_case "Deploy instance" deploy_fail deploy_failed
reason_case "Wait for deployment" ok none

echo "# Coolify error bodies stay out of the log (23-43 code review fix round 1, LOW)"
# A Coolify reply can carry anything (an echoed request, a token in a message), so a failing
# step logs the HTTP status and a fixed reason only, never the body.
check "no echo in any run: block prints a raw Coolify reply (\$RESPONSE)" \
  '[ "$(jq -r ".jobs.provision.steps[] | .run // empty" "$WORK/wf.json" | grep -cE "echo.*[$][{]?RESPONSE")" -eq 0 ]'
reset_state; run_step "Create Coolify application" create_fail
check "a failed create logs the HTTP status and a fixed reason, not the body" \
  '[ $RC -ne 0 ] && ! grep -q "SHOULD-NOT-LEAK" <<<"$OUT" && grep -qx "::error::Failed to create app (HTTP 200, no app uuid in a created reply)" <<<"$OUT"'
reset_state; run_step "Deploy instance" deploy_fail
check "a failed deploy trigger logs the HTTP status and a fixed reason, not the body" \
  '[ $RC -ne 0 ] && ! grep -q "SHOULD-NOT-LEAK" <<<"$OUT" && grep -qx "::error::Failed to trigger deployment (HTTP 200, no deployment uuid in the reply)" <<<"$OUT"'
reason_case "Wait for deployment" deploy_cancelled deploy_failed
reason_case "Wait for deployment" deploy_stuck deploy_timeout
reason_case "Wait for deployment" deploy_garbage deploy_timeout
reason_case "Wait for site to become healthy" ok none
reason_case "Wait for site to become healthy" site503 install_timeout

echo "# Failure callback (D-17)"
# fail_cb [NAME=VALUE ...]: the failed-status step for sign-up 2, attempt 1, after a deploy timeout
# (REPORT_OK=true: "Validate inputs" accepted the provision_id and the callback_url)
fail_cb() { reset_state; run_step "Notify status - failed" ok CALLBACK_URL_INPUT=https://cb.test PROVISION_ID_INPUT="$PID" ATTEMPT_INPUT=1 \
  PROVISION_TOKEN="$TOKEN" CALLBACK_SECRET="$SECRET" FAIL_REASON=deploy_timeout APP_UUID=app123 REPORT_OK=true "$@"; }
fail_cb
check "the failure body is exactly {provision_id, attempt, status failed, reason, app_uuid, source workflow}" \
  '[ $RC -eq 0 ] && [ "$(head -1 "$WORK/state/bodies.log" | jq -cS .)" = "{\"app_uuid\":\"app123\",\"attempt\":1,\"provision_id\":\"$PID\",\"reason\":\"deploy_timeout\",\"source\":\"workflow\",\"status\":\"failed\"}" ]'
check "  ...it has no error field and no free text" '! head -1 "$WORK/state/bodies.log" | jq -e "has(\"error\") or has(\"message\") or has(\"session_id\")" >/dev/null && head -1 "$WORK/state/bodies.log" | jq -e ".reason | test(\"^[a-z_]+$\")" >/dev/null'
check "  ...it is authenticated with the per-provision token, not the shared secret" \
  'grep -qx "POST https://cb.test/api/provision-callback Bearer $TOKEN" "$WORK/state/auth.log" && ! grep -qF -- "$SECRET" "$WORK/state/auth.log"'
fail_cb APP_UUID=
check "an unknown app uuid is omitted from the body" '[ $RC -eq 0 ] && ! head -1 "$WORK/state/bodies.log" | jq -e "has(\"app_uuid\")" >/dev/null && [ "$(head -1 "$WORK/state/bodies.log" | jq -r .reason)" = deploy_timeout ]'
fail_cb FAIL_REASON=
check "a failure that set no reason is reported as unknown" '[ "$(head -1 "$WORK/state/bodies.log" | jq -r .reason)" = unknown ]'
fail_cb FAIL_REASON="Coolify said: boom <html>"
check "free text in FAIL_REASON is never sent (reported as unknown)" '[ "$(head -1 "$WORK/state/bodies.log" | jq -r .reason)" = unknown ] && ! grep -q "boom" "$WORK/state/bodies.log"'
fail_cb PROVISION_TOKEN=
check "without the manifest token it derives the same per-provision token from the secret" \
  '[ $RC -eq 0 ] && grep -qx "POST https://cb.test/api/provision-callback Bearer $TOKEN" "$WORK/state/auth.log" && grep -qx "::add-mask::$TOKEN" <<<"$OUT"'
fail_cb PROVISION_TOKEN= CALLBACK_SECRET=
check "without token or secret it sends nothing and does not fail the step" '[ $RC -eq 0 ] && [ ! -s "$WORK/state/requests.log" ]'
reset_state; run_step "Notify status - failed" callback_down CALLBACK_URL_INPUT=https://cb.test PROVISION_ID_INPUT="$PID" ATTEMPT_INPUT=1 PROVISION_TOKEN="$TOKEN" REPORT_OK=true
check "an unreachable sign-up app is a warning, not a failure" '[ $RC -eq 0 ] && grep -q "callback failed (non-fatal)" <<<"$OUT"'
fail_cb PROVISION_ID_INPUT="$INJECT"
check "an injected provision_id runs nothing and is sent as JSON data" '[ $RC -eq 0 ] && ! ls "$WORK"/PWNED* >/dev/null 2>&1 && [ "$(head -1 "$WORK/state/bodies.log" | jq -r .provision_id)" = "$INJECT" ]'
# the chain: a taken subdomain leaves a reason that the failure step then reports
reset_state; run_step "Check subdomain availability" taken
CHAIN_REASON="$(genv FAIL_REASON)"
run_step "Notify status - failed" ok CALLBACK_URL_INPUT=https://cb.test PROVISION_ID_INPUT="$PID" ATTEMPT_INPUT=1 PROVISION_TOKEN="$TOKEN" FAIL_REASON="$CHAIN_REASON" APP_UUID= REPORT_OK=true
check "a taken subdomain is reported end to end as subdomain_taken" '[ "$(head -1 "$WORK/state/bodies.log" | jq -r .reason)" = subdomain_taken ]'
fail_cb CALLBACK_URL_INPUT=https://evil.test PROVISION_TOKEN=
check "the failure notice posts to the pinned origin even when the environment holds another callback_url" \
  '[ $RC -eq 0 ] && grep -qx "POST https://cb.test/api/provision-callback Bearer $TOKEN" "$WORK/state/auth.log" && ! grep -q "evil.test" "$WORK/state/requests.log" "$WORK/state/auth.log"'
fail_cb REPORT_OK= PROVISION_TOKEN=
check "without REPORT_OK the failure notice derives no token (no mask line) and sends nothing, though the secret is there" \
  '[ $RC -eq 0 ] && [ ! -s "$WORK/state/requests.log" ] && ! grep -q "add-mask" <<<"$OUT" && ! grep -qF -- "$TOKEN" <<<"$OUT"'
FSCRIPT="$(step_script "Notify status - failed")"
check "  ...the REPORT_OK check is the first line of its script, before any token is derived or masked" \
  'head -1 <<<"$FSCRIPT" | grep -q "REPORT_OK" && [ "$(grep -n "REPORT_OK" <<<"$FSCRIPT" | head -1 | cut -d: -f1)" -lt "$(grep -n -e openssl -e add-mask <<<"$FSCRIPT" | head -1 | cut -d: -f1)" ]'

echo "# The pinned sign-up origin: static checks and the contract (23-43 Task 4)"
PINNED="$(jq -r '.env.SIGNUP_ORIGIN // empty' "$WORK/wf.json")"
check "the workflow pins the sign-up origin as a literal top-level env value (not an input, not a variable)" \
  '[[ "$PINNED" =~ ^https://[a-z0-9.-]+$ ]] && [ "$(jq -r "(.jobs.provision.env.SIGNUP_ORIGIN // \"\")" "$WORK/wf.json")" = "" ]'
TEARDOWN_WF="${TEARDOWN_WF:-$REPO/.github/workflows/teardown-instance.yml}"
if command -v ruby >/dev/null 2>&1; then
  TEARDOWN_PIN="$(ruby -ryaml -e 'print((YAML.load_file(ARGV[0])["env"] || {})["SIGNUP_ORIGIN"].to_s)' "$TEARDOWN_WF" 2>/dev/null)"
else
  TEARDOWN_PIN="$(python3 -I -c 'import sys, yaml; print((yaml.safe_load(open(sys.argv[1])).get("env") or {}).get("SIGNUP_ORIGIN") or "", end="")' "$TEARDOWN_WF" 2>/dev/null)"
fi
check "the pinned origin equals teardown-instance.yml's SIGNUP_ORIGIN" '[ -n "$TEARDOWN_PIN" ] && [ "$PINNED" = "$TEARDOWN_PIN" ]'
ONBOARDING_DIR="${ONBOARDING_DIR:-$REPO/../localnodes-onboarding}"
DISPATCHED="$(python3 -I -c '
import re, sys
src = open(sys.argv[1]).read()
start = src.index("export async function dispatchWorkflow(")
end = src.find("\nexport ", start + 1)
body = src[start:end if end != -1 else len(src)]
hits = re.findall(r"callback_url:\s*([\x27\x22])([^\x27\x22]*)\1", body)
print(hits[0][1] if len(hits) == 1 else "")
' "$ONBOARDING_DIR/server/utils/github.ts" 2>/dev/null)"
check "contract: the pinned origin equals the callback_url the onboarding dispatcher sends ($ONBOARDING_DIR/server/utils/github.ts, dispatchWorkflow; set ONBOARDING_DIR if the checkout is elsewhere)" \
  '[ -n "$DISPATCHED" ] && [ "$PINNED" = "$DISPATCHED" ]'
check "no curl line names the callback_url input" \
  '[ "$(grep -vE "^\s*#" "$WF" | grep -c "curl.*\$CALLBACK_URL_INPUT")" -eq 0 ]'
# Every curl to the sign-up app, continuation lines joined, goes through $SIGNUP_ORIGIN.
SIGNUP_BREACHES="$(python3 -I -c '
import json, re, sys
wf = json.load(open(sys.argv[1]))
for step in wf["jobs"]["provision"]["steps"]:
    run = re.sub(r"\\\n\s*", " ", step.get("run", ""))
    for line in run.split("\n"):
        if not re.search(r"\bcurl\b", line) or line.lstrip().startswith("#"):
            continue
        if "CALLBACK_URL_INPUT" in line:
            print(step["name"] + ": curl names the callback_url input")
        elif "/api/" in line and "$SIGNUP_ORIGIN/api/" not in line:
            print(step["name"] + ": a sign-up app call that does not go to $SIGNUP_ORIGIN")
' "$WORK/wf.json")"
check "every request to the sign-up app goes to \$SIGNUP_ORIGIN (manifest, ack, status notifications, failure notice)" '[ -z "$SIGNUP_BREACHES" ]'
[ -n "$SIGNUP_BREACHES" ] && sed 's/^/#   /' <<<"$SIGNUP_BREACHES"
INPUT_ENV_STEPS="$(jq -r '.jobs.provision.steps[] | select(.name != "Validate inputs") | select((.env // {}) | tostring | contains("inputs.callback_url")) | .name' "$WORK/wf.json")"
check "the callback_url input is in no step's env but \"Validate inputs\"" '[ -z "$INPUT_ENV_STEPS" ]'
check "PROVISION_CALLBACK_URL is never written from the input" \
  '[ "$(grep -vE "^\s*#" "$WF" | grep -c "update_env \"PROVISION_CALLBACK_URL\" \"\$CALLBACK_URL_INPUT\"")" -eq 0 ] && grep -vE "^\s*#" "$WF" | grep -q "update_env \"PROVISION_CALLBACK_URL\" \"\$SIGNUP_ORIGIN\""'

echo
echo "passed: $PASS  failed: $FAIL"
[ "$FAIL" -eq 0 ]
