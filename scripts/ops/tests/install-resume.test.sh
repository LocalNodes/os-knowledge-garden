#!/usr/bin/env bash
# Regression test: a fresh install must not die on an indexing failure, and an
# install that stopped part-way must be resumed on the next start, not treated
# as a finished site.
#
# What went wrong (staging, 2026-11-06T04:41Z): Gemini's daily embedding quota
# was used up. During `drush social-demo:add`, search_api's post-request
# indexing (social_posts/social_comments index directly) embedded the new items,
# the quota error ended the command non-zero, `set -e` stopped the entrypoint,
# and the container restarted. Drupal now bootstrapped, so the restart took the
# redeploy path: the Solr index and the three vector cron passes never ran, and
# the log still said `=== EXISTING INSTALL READY ===`.
#
# The fix (docker/entrypoint.sh, settings.php):
#   - the demo content load runs with LOCALNODES_DEFER_INDEXING=1, which turns
#     off direct indexing for that one command;
#   - search-api:index and the cron passes are non-fatal (WARNING, continue);
#   - a completion marker (Drupal state localnodes.install_complete) is written
#     only after every post-install step; a site with no marker resumes them,
#     and `=== FRESH INSTALL COMPLETE ===` is printed only with the marker;
#   - steps that must not run twice (demo content, organizer welcome mail) have
#     their own step markers.
#
# Phase 23 (23-12) changed the organizer part. The entrypoint no longer makes a
# sign-in address, mails with curl, or names the organizer's address in a log
# line. After `drush en localnodes_platform` it runs two Drupal commands
# (localnodes:topic-types, then localnodes:organizer-welcome, which creates the
# account and sends the mail from inside Drupal), and it sends progress
# callbacks that carry the site address and nothing secret, authenticated with
# the per-provision token (the last one is `ready` since 23-35). When a fresh install or a resume run dies, an EXIT
# trap sends one `failed` callback with a fixed reason code; a redeploy stays
# silent.
#
# Phase 23 (23-35, Tom's billing rule B-1) changed the sign-up path again. A
# sign-up run (PROVISION_ID and PROVISION_CALLBACK_TOKEN set) runs
# localnodes:organizer-setup instead of localnodes:organizer-welcome: the
# organizer's account is made blocked, with the first group, and no mail goes
# out. The last callback is `ready`, not `complete`: the sign-up app charges
# the saved card on it and calls the site's POST /localnodes/activate after the
# payment, which unblocks the account and sends the welcome mail. A redeploy of
# a sign-up site whose organizer is not activated yet sends `ready` again, so a
# ready that never arrived is not lost. A manual run (no callback variables)
# keeps localnodes:organizer-welcome and sends nothing.
#
# The entrypoint runs for real under bash, with drush and the system tools
# replaced by stubs that keep state in a temp dir and fail on demand.
#
# Usage: bash scripts/ops/tests/install-resume.test.sh
#   IMAGE=ghcr.io/localnodes/os-knowledge-garden:<sha7>  also checks, inside the
#   built image, that settings.php turns direct indexing off only when
#   LOCALNODES_DEFER_INDEXING=1 (needs docker).
set -u
cd "$(dirname "$0")/../../.."
ROOT="$PWD"
ENTRYPOINT="${RESUME_TEST_ENTRYPOINT:-$ROOT/docker/entrypoint.sh}"  # a mutation check points this at a scratch copy
SETTINGS="$ROOT/html/sites/default/settings.php"

PASS=0; FAIL=0
check() {  # check NAME EXPECTED ACTUAL
  if [ "$2" = "$3" ]; then PASS=$((PASS + 1)); echo "PASS $1"
  else FAIL=$((FAIL + 1)); echo "FAIL $1 (expected $2, got $3)"; fi
}
has() { grep -qF -- "$2" "$1" && echo yes || echo no; }       # has FILE TEXT
calls() { grep -c -- "^$2" "$1/calls" 2>/dev/null || true; }  # calls DIR CMD

TOP="$(mktemp -d)"
trap 'rm -rf "$TOP"' EXIT

new_site() {  # new_site -> prints a fresh state dir with stubs
  local t; t="$(mktemp -d "$TOP/site.XXXXXX")"
  mkdir -p "$t/bin" "$t/state"
  for c in nc chown sleep; do printf '#!/bin/sh\nexit 0\n' > "$t/bin/$c"; done
  # curl: a fake sign-up app. Logs every URL (curlurls). A POST to
  # /api/provision-callback also logs its body (callbacks), its Authorization
  # header (auth) and "callback <status>" in the shared call order (seq).
  # FAIL_CALLBACK=1: the call fails (exit 22), as curl -f does on a 4xx/5xx.
  # A GET (no -X) of the Qdrant collection logs "qdrant read" in seq and prints
  # $SITE/qdrant_info when it exists (23-40). The start-up probe is such a GET,
  # so every run has one "qdrant read" before its drush steps.
  # Anything else (the other Qdrant calls) answers nothing and succeeds.
  cat > "$t/bin/curl" <<'CURL'
#!/bin/sh
url=""; hdr=""; body=""; prev=""; method=GET
for a in "$@"; do
  case "$a" in http*) url="$a" ;; esac
  [ "$prev" = "-H" ] && case "$a" in Authorization:*) hdr="$a" ;; esac
  [ "$prev" = "-d" ] && body="$a"
  [ "$prev" = "-X" ] && method="$a"
  prev="$a"
done
echo "$url" >> "$SITE/curlurls"
case "$url" in
  */api/provision-callback)
    echo "$hdr" >> "$SITE/auth"
    echo "$body" >> "$SITE/callbacks"
    echo "callback $(printf '%s' "$body" | sed -n 's/.*"status":"\([a-z_]*\)".*/\1/p')" >> "$SITE/seq"
    [ "${FAIL_CALLBACK:-0}" = 1 ] && exit 22
    ;;
  */collections/knowledge_garden)
    if [ "$method" = GET ]; then
      echo "qdrant read" >> "$SITE/seq"
      [ -f "$SITE/qdrant_info" ] && cat "$SITE/qdrant_info"
    elif [ "${QDRANT_NO_NEWLINE:-0}" = 1 ]; then
      printf '{"result":true,"status":"ok"}'
    fi
    ;;
esac
exit 0
CURL
  printf '#!/bin/sh\necho deadbeef\n' > "$t/bin/openssl"
  # Only the Qdrant readiness probe calls `bash -c` by name.
  printf '#!/bin/sh\nexit 0\n' > "$t/bin/bash"
  printf '#!/bin/sh\necho "APACHE STARTED"\n' > "$t/bin/apache2-foreground"
  # mariadb: the empty-database check. Answers the table count (users_table = 1
  # table, other_tables = 3 more); logs its argv and whether the password came
  # through a defaults file (never argv, never MYSQL_PWD: the 11.x client then
  # skips the server certificate check).
  cat > "$t/bin/mariadb" <<'DB'
#!/bin/sh
pf=no
case "$1" in --defaults-extra-file=*) grep -q '^password=.' "${1#--defaults-extra-file=}" && pf=set ;; esac
echo "$* PWD_ENV=${MYSQL_PWD:+set} PWD_FILE=$pf" >> "$SITE/dbcalls"
[ "${FAIL_DB_QUERY:-0}" = 1 ] && { echo "ERROR 2002: Can't connect" >&2; exit 1; }
n=0; [ -f "$SITE/users_table" ] && n=$((n + 1))
# A query that asks only about `users` gets only that; any other gets all tables.
case "$*" in *"table_name = 'users'"*) ;; *) [ -f "$SITE/other_tables" ] && n=$((n + 3)) ;; esac
echo "$n"
DB
  cat > "$t/bin/drush" <<'DRUSH'
#!/bin/sh
# Fake drush. Skips the -r/--uri prefix, logs the command, keeps state in $SITE.
# calls: "<cmd> DEFER=<flag>". seq: "drush <cmd> <args>" (the order of events,
# shared with the curl stub's "callback <status>" lines).
while [ $# -gt 0 ]; do
  case "$1" in -r) shift 2 ;; --uri=*) shift ;; *) break ;; esac
done
cmd="$1"; shift
echo "$cmd DEFER=${LOCALNODES_DEFER_INDEXING:-}" >> "$SITE/calls"
echo "drush $cmd $*" >> "$SITE/seq"
case "$cmd" in
  status) [ "${FAIL_BOOTSTRAP:-0}" = 1 ] && exit 1; [ -f "$SITE/installed" ] && echo "Successful" ;;
  site:install) echo "$*" > "$SITE/siteinstall_args"; [ -n "${FAIL_INSTALL:-}" ] && exit "$FAIL_INSTALL"; touch "$SITE/installed" "$SITE/users_table" ;;
  en)
    # Module list (the redeploy fix): $SITE/mods_on holds the modules that are on. As drush and
    # core do, naming a module that is already on installs nothing, not even a module it now
    # requires; naming one that is off turns it on. FAIL_EN_REQ=<name> leaves that one off
    # (exit 1). Without $SITE/mods_on nothing here is recorded.
    if [ -f "$SITE/mods_on" ]; then
      en_rc=0
      for m in "$@"; do
        case "$m" in -*) continue ;; esac
        if [ -n "${FAIL_EN_REQ:-}" ] && [ "$m" = "$FAIL_EN_REQ" ]; then en_rc=1; continue; fi
        # HANG_EN_REQ=<name>: the enable naming it never returns (sleep is stubbed above, so the real one).
        if [ -n "${HANG_EN_REQ:-}" ] && [ "$m" = "$HANG_EN_REQ" ]; then /bin/sleep 3600 & wait; fi
        grep -qx "$m" "$SITE/mods_on" || echo "$m" >> "$SITE/mods_on"
      done
      [ "$en_rc" = 0 ] || { echo "Unable to install modules" >&2; exit 1; }
    fi
    [ "${FAIL_EN:-0}" = 1 ] && [ "$1" = localnodes_platform ] && exit 1
    # FAIL_EN_W3=1 fails enabling localnodes_web3.
    [ "${FAIL_EN_W3:-0}" = 1 ] && [ "$1" = localnodes_web3 ] && { echo "Unable to install modules" >&2; exit 1; }
    # 23-40: FAIL_EN_OR=1 fails enabling localnodes_openrouter; otherwise it is marked on.
    if [ "$1" = localnodes_openrouter ]; then
      [ "${FAIL_EN_OR:-0}" = 1 ] && exit 1
      touch "$SITE/or_enabled"
    fi ;;
  updatedb) [ "${FAIL_UPDB:-0}" = 1 ] && exit 1 ;;
  # The recipe step: FAIL_RECIPE=1 makes drush recipe fail; FAIL_RECIPE_NAME=<name> fails it
  # only for the recipe folder of that name (the last part of the path it is given).
  recipe)
    [ "${FAIL_RECIPE:-0}" = 1 ] && exit 1
    [ -n "${FAIL_RECIPE_NAME:-}" ] && [ "${1##*/}" = "$FAIL_RECIPE_NAME" ] && exit 1 ;;
  cr) [ "${FAIL_FINAL_CR:-0}" = 1 ] && [ -f "$SITE/state/localnodes.install_complete" ] && exit 1 ;;
  state:get)
    [ "${FAIL_STATE:-0}" = 1 ] && exit 1
    # 23-35: FAIL_GET_KEY=<key> fails the read of that one key only.
    [ -n "${FAIL_GET_KEY:-}" ] && [ "$1" = "$FAIL_GET_KEY" ] && exit 1
    [ -f "$SITE/state/$1" ] && cat "$SITE/state/$1" ;;
  state:set) [ -n "${FAIL_SET_KEY:-}" ] && [ "$1" = "$FAIL_SET_KEY" ] && exit 1; printf '%s' "$2" > "$SITE/state/$1" ;;
  php:eval)
    case "$1" in
      *'"node"'*) [ "${FAIL_NODE_COUNT:-0}" = 1 ] && exit 1; cat "$SITE/nodes" 2>/dev/null || echo 0 ;;
      # The recipe step reads the install list of $RECIPE_DIR/recipe.yml (STUB_RECIPE_BAD_LIST=1
      # answers something that is not module names), then reads the listed modules back and
      # prints the ones that are off (nothing; STUB_RECIPE_NOT_ON=1 prints social_content_report).
      *recipe.yml*)
        if [ "${STUB_RECIPE_BAD_LIST:-0}" = 1 ]; then echo 'bad;name'; exit 0; fi
        awk '/^install:/{f=1;next} f&&/^[^ ]/{f=0} f&&/^  - /{printf "%s%s",(n++?" ":""),substr($0,5)} END{print ""}' "$RECIPE_DIR/recipe.yml" ;;
      *RECIPE_MODULES*) [ "${STUB_RECIPE_NOT_ON:-0}" = 1 ] && echo social_content_report; exit 0 ;;
      # 23-40 provider flip guard: the module state (1 when $SITE/or_enabled exists)
      # and the vector index item count ($SITE/indexed; INDEXED_OUT overrides it).
      # The redeploy fix: the modules our installed modules require ($SITE/mods_req, one per
      # line) that are not on ($SITE/mods_on), sorted, one line. FAIL_REQ_READ=1 fails the read;
      # REQ_READ_OUT replaces the answer.
      *extension.list.module*)
        [ "${FAIL_REQ_READ:-0}" = 1 ] && exit 1
        if [ -n "${REQ_READ_OUT:-}" ]; then echo "$REQ_READ_OUT"; exit 0; fi
        # HANG_REQ_READ=1: the read never returns. FAIL_REQ_READBACK=1: only the read after an enable fails.
        if [ "${HANG_REQ_READ:-0}" = 1 ]; then /bin/sleep 3600 & wait; fi
        if [ "${FAIL_REQ_READBACK:-0}" = 1 ] && grep -q '^en ' "$SITE/calls"; then exit 1; fi
        [ -f "$SITE/mods_req" ] || { echo; exit 0; }
        touch "$SITE/mods_on"
        sort -u "$SITE/mods_req" | grep -vxF -f "$SITE/mods_on" | tr '\n' ' ' | sed 's/ $//'; echo ;;
      *moduleExists*) [ "${FAIL_OR_READ:-0}" = 1 ] && exit 1; [ -f "$SITE/or_enabled" ] && echo 1 || echo 0 ;;
      *getIndexedItemsCount*)
        [ "${FAIL_INDEXED_READ:-0}" = 1 ] && exit 1
        if [ -n "${INDEXED_OUT:-}" ]; then echo "$INDEXED_OUT"; else cat "$SITE/indexed" 2>/dev/null || echo 0; fi ;;
      *) exit 1 ;;
    esac ;;
  # The shared demo list (DemoPlugins); an empty answer stops the install.
  localnodes-demo:plugins) [ "${EMPTY_DEMO_LIST:-0}" = 1 ] || echo "${1}_file ${1}_user" ;;
  social-demo:add) [ "${FAIL_DEMO:-0}" = 1 ] && { echo 5 > "$SITE/nodes"; exit 1; }; echo 18 > "$SITE/nodes" ;;
  # 23-40: clearing the vector server empties the Qdrant collection (0 points at
  # 3072) unless QDRANT_KEEPS_POINTS=1 (a backend that only logged a warning).
  search-api:server-clear)
    [ "${FAIL_CLEAR:-0}" = 1 ] && exit 1
    [ "${QDRANT_KEEPS_POINTS:-0}" = 1 ] || printf '%s' '{"result":{"status":"green","optimizer_status":"ok","indexed_vectors_count":0,"points_count":0,"segments_count":2,"config":{"params":{"vectors":{"size":3072,"distance":"Cosine"}}}},"status":"ok","time":0.0001}' > "$SITE/qdrant_info" ;;
  # HANG_INDEX=1: the index command never returns, as the AI Search batch did
  # on a site with content and no AI key (sleep is stubbed above, so the real one).
  search-api:index)
    # The hang runs in a child, as drush's batch does, so the check below
    # also proves the bound ends the children.
    if [ "${HANG_INDEX:-0}" = 1 ]; then /bin/sleep 3600 & wait; fi
    [ "${FAIL_INDEX:-0}" = 1 ] && { echo "AiQuotaException: embed_content per day" >&2; exit 3; } ;;
  cron) [ "${FAIL_CRON:-0}" = 1 ] && exit 4 ;;
  localnodes-web3:check)
    # The readiness check passes while $SITE/w3_ok exists, printing W3_OUT (default a fixed
    # address) on stdout; otherwise one fixed line on stderr and exit 1.
    if [ -f "$SITE/w3_ok" ]; then echo "${W3_OUT:-0x00000000000000000000000000000000000000A1}"; exit 0; fi
    echo "Web3 check failed: sponsor_not_set_up" >&2; exit 1 ;;
  localnodes-web3:enrol)
    # 45-05 (D-23): the site enrols with its fee service. It is recorded in calls like every
    # command, and the stub answers like the real step: one fixed sentence. FAIL_ENROL=1 is the
    # step's soft failure sentence on stderr with exit 1 (the entrypoint must shrug it off).
    if [ "${FAIL_ENROL:-0}" = 1 ]; then echo "The fee service could not be reached. Cron will try again." >&2; exit 1; fi
    echo "This site is now enrolled with the fee service."; exit 0 ;;
  localnodes:topic-types) [ "${FAIL_TOPIC:-0}" = 1 ] && exit 1; echo "Added 0 page types." ;;
  localnodes:seed-community)
    # Mirrors 23-34's command: fixed sentences only, never the value or a text; a
    # set marker means "already applied" (exit 0, nothing changes).
    [ "${FAIL_SEED:-0}" = 1 ] && { echo "LOCALNODES_COMMUNITY_SEED is not a community seed."; exit 1; }
    if [ -f "$SITE/state/localnodes.install_step.community_seed" ]; then echo "Community seed already applied."; exit 0; fi
    printf '%s' "now" > "$SITE/state/localnodes.install_step.community_seed"
    echo "Community seed applied." ;;
  localnodes:organizer-setup)
    # Mirrors 23-35's command: the blocked account and the first group, no mail,
    # fixed sentences only; its step marker is what the entrypoint skips on.
    [ "${FAIL_ORGANIZER_SETUP:-0}" = 1 ] && { echo "The sitemanager role does not exist."; exit 1; }
    touch "$SITE/organizer"
    printf '%s' "now" > "$SITE/state/localnodes.install_step.organizer_account"
    printf '%s' "now" > "$SITE/state/localnodes.install_step.organizer_setup"
    echo "Organizer account ready (blocked until the first payment)." ;;
  localnodes:organizer-welcome)
    # Mirrors 23-04's command: fixed sentences only, never the address; a set
    # sent marker means "already sent" (exit 0, no second mail).
    [ "${FAIL_WELCOME:-0}" = 1 ] && { echo "Welcome mail not sent."; exit 1; }
    if [ -f "$SITE/state/localnodes.install_step.organizer_mail_sent" ]; then echo "Welcome mail already sent."; exit 0; fi
    touch "$SITE/organizer"; echo "welcome" >> "$SITE/mail"
    printf '%s' "now" > "$SITE/state/localnodes.install_step.organizer_account"
    printf '%s' "now" > "$SITE/state/localnodes.install_step.organizer_mail_sent"
    echo "Welcome mail sent." ;;
esac
exit 0
DRUSH
  chmod +x "$t/bin/"*
  echo "$t"
}

run_ep() {  # run_ep DIR [VAR=value ...] -> exit code; output in DIR/out
  local t="$1"; shift
  env -i PATH="$t/bin:/usr/bin:/bin" HOME="$t" SITE="$t" LOCALNODES_DRUSH="$t/bin/drush" LOCALNODES_RECIPES_DIR="$ROOT/recipes" \
    DRUPAL_HASH_SALT=test DEMO_MODULE=localnodes_demo "$@" \
    /bin/bash "$ENTRYPOINT" > "$t/out" 2>&1
  echo $?
}

run_ep_unset() {  # run_ep_unset DIR [VAR=value ...]: as run_ep, with DEMO_MODULE not in the environment
  local t="$1"; shift
  env -i PATH="$t/bin:/usr/bin:/bin" HOME="$t" SITE="$t" LOCALNODES_DRUSH="$t/bin/drush" LOCALNODES_RECIPES_DIR="$ROOT/recipes" \
    DRUPAL_HASH_SALT=test "$@" \
    /bin/bash "$ENTRYPOINT" > "$t/out" 2>&1
  echo $?
}

# 1. Fresh install, every index step fails (quota): no exit, warnings, marker.
t="$(new_site)"
rc="$(run_ep "$t" FAIL_INDEX=1 FAIL_CRON=1 QDRANT_NO_NEWLINE=1)"
check "fresh + index failures: container starts (exit 0)" 0 "$rc"
check "fresh marker starts on its own line after Qdrant JSON" yes "$(grep -qx '=== FRESH INSTALL ===' "$t/out" && echo yes || echo no)"
check "fresh + index failures: apache started" yes "$(has "$t/out" "APACHE STARTED")"
check "fresh + index failures: index warning logged" yes "$(has "$t/out" "WARNING: search-api:index failed (exit 3)")"
# The install-time cron passes were replaced by docker/worker-loop.sh (Phase 22, 22-06).
check "fresh + index failures: no install-time cron passes" 0 "$(grep -c 'WARNING: cron pass' "$t/out")"
check "fresh: worker loop forked before apache" yes "$(has "$t/out" "Worker loop started")"
check "fresh + index failures: FRESH INSTALL COMPLETE" yes "$(has "$t/out" "=== FRESH INSTALL COMPLETE ===")"
check "fresh + index failures: completion marker written" yes "$([ -s "$t/state/localnodes.install_complete" ] && echo yes || echo no)"
check "fresh: demo content loaded with direct indexing deferred" 1 "$(calls "$t" "social-demo:add DEFER=1")"
check "fresh: no other command runs with indexing deferred" 1 "$(grep -c 'DEFER=1' "$t/calls")"
check "fresh: the demo load gets the shared list's ids" 1 "$(grep -cx 'drush social-demo:add localnodes_demo_file localnodes_demo_user' "$t/seq")"

# 1b. The shared demo list comes back empty: the install stops before loading.
t="$(new_site)"
rc="$(run_ep "$t" EMPTY_DEMO_LIST=1)"
check "empty demo list: stops (non-zero), no demo load, no completion" "yes 0 no" "$([ "$rc" -ne 0 ] && echo yes || echo no) $(calls "$t" "social-demo:add") $(has "$t/out" "=== FRESH INSTALL COMPLETE ===")"

# 1c. DEMO_MODULE empty (as unset: the default is none): a blank site.
t="$(new_site)"
rc="$(run_ep "$t" DEMO_MODULE=)"
check "no DEMO_MODULE: exit 0, no demo module, no demo list, no demo load" "0 0 0 0" "$rc $(grep -c '^drush en localnodes_demo' "$t/seq") $(calls "$t" "localnodes-demo:plugins") $(calls "$t" "social-demo:add")"

# 1d. DEMO_MODULE unset (the variable is not in the environment at all) or none: a blank site
#     on the fresh-install path. Unset is not the same test as empty: the entrypoint's default
#     has to handle both, and `none` has to be read as a name that loads nothing.
demo_calls() {  # demo_calls DIR -> demo-related calls: an enabled demo module, the list, a load
  echo "$(grep -cE '^drush en .*demo' "$1/seq") $(calls "$1" "localnodes-demo:plugins") $(calls "$1" "social-demo:add")"
}
t="$(new_site)"
rc="$(run_ep_unset "$t")"
check "fresh, DEMO_MODULE unset: exit 0, no demo module, no demo list, no demo load" "0 0 0 0" "$rc $(demo_calls "$t")"
check "fresh, DEMO_MODULE unset: the install still completes" yes "$(has "$t/out" "=== FRESH INSTALL COMPLETE ===")"
t="$(new_site)"
rc="$(run_ep "$t" DEMO_MODULE=none)"
check "fresh, DEMO_MODULE=none: exit 0, no demo module, no demo list, no demo load" "0 0 0 0" "$rc $(demo_calls "$t")"
check "fresh, DEMO_MODULE=none: the install still completes" yes "$(has "$t/out" "=== FRESH INSTALL COMPLETE ===")"

# 2. Restart of the 2026-11-06 staging state: installed, content present, no
#    markers at all. Must resume (updb, index, cron), not reload demo content.
t="$(new_site)"; touch "$t/installed"; echo 18 > "$t/nodes"
rc="$(run_ep "$t")"
check "no marker: exit 0" 0 "$rc"
check "no marker: RESUMING INSTALL" yes "$(has "$t/out" "=== RESUMING INSTALL (no completion marker) ===")"
check "no marker: not the redeploy path" no "$(has "$t/out" "=== EXISTING INSTALL")"
check "no marker: updatedb ran" 1 "$(calls "$t" "updatedb")"
check "no marker: demo content NOT reloaded" 0 "$(calls "$t" "social-demo:add")"
check "no marker: search-api:index ran" 1 "$(calls "$t" "search-api:index")"
check "no marker: no install-time cron passes (worker loop indexes)" 0 "$(calls "$t" "cron")"
check "no marker: FRESH INSTALL COMPLETE" yes "$(has "$t/out" "=== FRESH INSTALL COMPLETE ===")"
check "no marker: completion marker written" yes "$([ -s "$t/state/localnodes.install_complete" ] && echo yes || echo no)"

# 3b. The redeploy path with DEMO_MODULE unset, empty or none: a running blank site enables no
#     demo module and loads nothing. (The existing install must have its marker, as in case 3.)
for DMCASE in unset empty none; do
  t="$(new_site)"; touch "$t/installed"; echo 18 > "$t/nodes"; echo x > "$t/state/localnodes.install_complete"
  case "$DMCASE" in
    unset) rc="$(run_ep_unset "$t")" ;;
    empty) rc="$(run_ep "$t" DEMO_MODULE=)" ;;
    none)  rc="$(run_ep "$t" DEMO_MODULE=none)" ;;
  esac
  check "redeploy, DEMO_MODULE $DMCASE: ready, no demo module, no demo list, no demo load" "0 yes 0 0 0" "$rc $(has "$t/out" "=== EXISTING INSTALL READY ===") $(demo_calls "$t")"
done

# 3. Restart with the marker: the plain redeploy path, no indexing.
t="$(new_site)"; touch "$t/installed"; echo 18 > "$t/nodes"; echo x > "$t/state/localnodes.install_complete"
rc="$(run_ep "$t")"
check "marker: exit 0" 0 "$rc"
check "marker: EXISTING INSTALL READY" yes "$(has "$t/out" "=== EXISTING INSTALL READY ===")"
check "marker: no resume" no "$(has "$t/out" "RESUMING")"
check "marker: no search-api:index" 0 "$(calls "$t" "search-api:index")"
check "marker: no FRESH INSTALL COMPLETE" no "$(has "$t/out" "FRESH INSTALL COMPLETE")"

# 4. A demo load that fails part-way (5 of 18 nodes) stops the install with no
#    marker; the restart sees demo_content_started without demo_content, warns,
#    and loads again (social-demo:add skips existing UUIDs).
t="$(new_site)"
rc="$(run_ep "$t" FAIL_DEMO=1)"
check "partial demo: install stops (non-zero)" yes "$([ "$rc" != 0 ] && echo yes || echo no)"
check "partial demo: no FRESH INSTALL COMPLETE" no "$(has "$t/out" "FRESH INSTALL COMPLETE")"
check "partial demo: no completion marker" no "$([ -e "$t/state/localnodes.install_complete" ] && echo yes || echo no)"
check "partial demo: started marked, done not marked" "yes no" "$([ -e "$t/state/localnodes.install_step.demo_content_started" ] && echo yes || echo no) $([ -e "$t/state/localnodes.install_step.demo_content" ] && echo yes || echo no)"
rc="$(run_ep "$t")"
check "partial demo, restart: RESUMING INSTALL" yes "$(has "$t/out" "RESUMING INSTALL")"
check "partial demo, restart: loud warning" yes "$(has "$t/out" "WARNING: an earlier demo content load started but did not finish (5 nodes exist)")"
check "partial demo, restart: demo content loaded again" 2 "$(calls "$t" "social-demo:add")"
check "partial demo, restart: demo_content marked, FRESH INSTALL COMPLETE" "yes yes" "$([ -e "$t/state/localnodes.install_step.demo_content" ] && echo yes || echo no) $(has "$t/out" "=== FRESH INSTALL COMPLETE ===")"

# 4b. The node count fails (drush/DB error): stop, load nothing, mark nothing.
t="$(new_site)"; touch "$t/installed"
rc="$(run_ep "$t" FAIL_NODE_COUNT=1)"
check "count failure: stops (non-zero)" yes "$([ "$rc" != 0 ] && echo yes || echo no)"
check "count failure: no demo load" 0 "$(calls "$t" "social-demo:add")"
check "count failure: nothing marked (the recipe step, which comes first, may be)" 0 "$(ls "$t/state" | grep -vc '^localnodes.install_step.recipe_' || true)"
check "count failure: error logged" yes "$(has "$t/out" "ERROR: counting nodes failed")"

# 4c. A state read fails: stop, do not treat it as "no marker" and reload/resend.
t="$(new_site)"; touch "$t/installed"; echo 18 > "$t/nodes"
rc="$(run_ep "$t" FAIL_STATE=1)"
check "state read failure: stops (non-zero)" yes "$([ "$rc" != 0 ] && echo yes || echo no)"
check "state read failure: no updatedb, no index" "0 0" "$(calls "$t" "updatedb") $(calls "$t" "search-api:index")"

# 5. Organizer. ORG = the organizer variables, CB = a sign-up's callback
#    variables. A manual run has neither callback variable, so it sends none.
ORG="ORGANIZER_EMAIL=organizer@example.org ORGANIZER_NAME=Test"
CB="PROVISION_CALLBACK_URL=http://signup.test PROVISION_ID=prov0123456789abcdefAB PROVISION_ATTEMPT=1 PROVISION_CALLBACK_TOKEN=tokensecret0123456789abcdef SERVICE_URL_OPENSOCIAL=https://riverbend.localnodes.test"
TOKEN="tokensecret0123456789abcdef"
mails() { [ -f "$1/mail" ] && wc -l < "$1/mail" | tr -d ' ' || echo 0; }
cbs() { [ -f "$1/callbacks" ] && wc -l < "$1/callbacks" | tr -d ' ' || echo 0; }          # cbs DIR
cb_statuses() { sed -n 's/.*"status":"\([a-z_]*\)".*/\1/p' "$1/callbacks" 2>/dev/null | tr '\n' ',' | sed 's/,$//'; }
cb_keys() { sed -n "${2}p" "$1/callbacks" | python3 -c 'import json,sys; print(",".join(sorted(json.load(sys.stdin))))'; }   # cb_keys DIR N
cb_get() { sed -n "${2}p" "$1/callbacks" | python3 -c 'import json,sys; print(json.dumps(json.load(sys.stdin).get(sys.argv[1])))' "$3"; }  # cb_get DIR N KEY
order() { grep -E '^(drush (site:install|en localnodes_platform |localnodes:topic-types|localnodes:organizer-setup|localnodes:organizer-welcome|localnodes:seed-community)|callback )' "$1/seq" | sed -E 's/^drush //; s/^callback /cb:/; s/ .*//' | tr '\n' ',' | sed 's/,$//'; }
marked() { [ -e "$1/state/localnodes.install_step.$2" ] && echo yes || echo no; }          # marked DIR STEP

# 5a. Fresh install with an organizer: the order of events, in one line.
t="$(new_site)"
rc="$(run_ep "$t" $ORG $CB)"
check "organizer fresh: exit 0, install complete" "0 yes" "$rc $(has "$t/out" "=== FRESH INSTALL COMPLETE ===")"
check "organizer fresh: site:install, en platform, topic types, creating_user, organizer-setup, community seed, ready (in that order)" \
  "site:install,en,localnodes:topic-types,cb:creating_user,localnodes:organizer-setup,localnodes:seed-community,cb:ready" "$(order "$t")"
check "organizer fresh: one organizer-setup, no organizer-welcome, no mail, setup marked, mail not marked" "1 0 0 yes no" "$(calls "$t" "localnodes:organizer-setup") $(calls "$t" "localnodes:organizer-welcome") $(mails "$t") $(marked "$t" organizer_setup) $(marked "$t" organizer_mail_sent)"
check "organizer fresh: the script makes no account, no sign-in address, no mail of its own" "0 0 0 0" "$(calls "$t" "user:create") $(calls "$t" "uli") $(calls "$t" "user:role:add") $(grep -c 'resend' "$t/curlurls")"
check "organizer fresh: the only callbacks are creating_user and ready" "creating_user,ready" "$(cb_statuses "$t")"
check "organizer fresh: site:install turns off the update status mail (23-04 hand-off)" yes "$(grep -q -- 'install_configure_form.enable_update_status_emails=NULL' "$t/siteinstall_args" && echo yes || echo no)"

# 5b. The ready callback (23-35; it replaced complete): provision id, attempt as a
#     number, status, the site address and the source; no sign-in field of any
#     name; the creating_user one has the same shape. Every call carries the
#     per-provision token. No callback says complete: the sign-up app writes that.
check "ready callback: exactly the contract keys" "attempt,provision_id,site_url,source,status" "$(cb_keys "$t" 2)"
check "creating_user callback: the same keys" "attempt,provision_id,site_url,source,status" "$(cb_keys "$t" 1)"
check "ready callback: status ready, provision_id, attempt (number 1), site_url, source" '"ready" "prov0123456789abcdefAB" 1 "https://riverbend.localnodes.test" "site"' "$(cb_get "$t" 2 status) $(cb_get "$t" 2 provision_id) $(cb_get "$t" 2 attempt) $(cb_get "$t" 2 site_url) $(cb_get "$t" 2 source)"
check "callbacks: no body says complete" 0 "$(grep -c 'complete' "$t/callbacks")"
check "callbacks: no sign-in field or address in any body" 0 "$(grep -ciE 'login|reset|one-time|password|mail' "$t/callbacks")"
check "callbacks: Authorization carries the per-provision token, every time" "2 2" "$(grep -cxF "Authorization: Bearer $TOKEN" "$t/auth") $(wc -l < "$t/auth" | tr -d ' ')"
check "callbacks: posted to the sign-up app's callback route" "2" "$(grep -cxF 'http://signup.test/api/provision-callback' "$t/curlurls")"

# 5c. Logs hold no address, token or sign-in link.
check "log: no organizer address, no part of it" "0" "$(grep -ciE 'organizer@|example\.org' "$t/out")"
check "log: no token, no sign-in link, no Login URL line" "0" "$(grep -ciE "$TOKEN|/user/reset|Login URL|login_url" "$t/out")"

# 5d. Not a sign-up (no callback variables): the same install, no callback at all.
#     Each variable missing on its own also keeps it silent.
t="$(new_site)"; rc="$(run_ep "$t" $ORG)"
check "no callback variables: installs, sends nothing" "0 yes 0" "$rc $(has "$t/out" "=== FRESH INSTALL COMPLETE ===") $(cbs "$t")"
check "manual run (23-35 unchanged): one organizer-welcome, one mail at install, no organizer-setup" "1 1 0 yes" "$(calls "$t" "localnodes:organizer-welcome") $(mails "$t") $(calls "$t" "localnodes:organizer-setup") $(marked "$t" organizer_mail_sent)"
check "manual run: the welcome step runs before the community seed" "localnodes:organizer-welcome,localnodes:seed-community" "$(order "$t" | tr ',' '\n' | grep -E '^localnodes:(organizer|seed)' | tr '\n' ',' | sed 's/,$//')"
rm -f "$t/state/localnodes.install_complete"
rc="$(run_ep "$t" $ORG)"
check "manual resume after the welcome: skipped, still one welcome command and one mail, no callback" "yes 1 1 0" "$(has "$t/out" "Organizer already provisioned and emailed; skipping.") $(calls "$t" "localnodes:organizer-welcome") $(mails "$t") $(cbs "$t")"
# PROVISION_ID or PROVISION_CALLBACK_TOKEN missing on its own is a partial pair: 5n.
for drop in PROVISION_CALLBACK_URL PROVISION_ATTEMPT; do
  t="$(new_site)"; rc="$(run_ep "$t" $ORG $(echo $CB | tr ' ' '\n' | grep -v "^$drop=" | tr '\n' ' '))"
  check "$drop missing: installs, sends nothing" "0 0" "$rc $(cbs "$t")"
done
t="$(new_site)"; rc="$(run_ep "$t" $ORG $(echo $CB | sed 's/PROVISION_ATTEMPT=1/PROVISION_ATTEMPT=abc/'))"
check "attempt not a number: installs, sends nothing" "0 0" "$rc $(cbs "$t")"

# 5e. A callback that fails (sign-up app down) is a warning, never a stop.
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB FAIL_CALLBACK=1)"
check "callback fails: install still completes" "0 yes" "$rc $(has "$t/out" "=== FRESH INSTALL COMPLETE ===")"
check "callback fails: warning names the status, never the token" "yes 0" "$(has "$t/out" "Warning: creating_user callback failed (non-fatal)") $(grep -c "$TOKEN" "$t/out")"

# 5f. A restart without the completion marker, after organizer-setup finished: the
#     step is skipped by its marker, the seed still runs, and the sign-up app hears
#     "ready" once (it may never have got the first one). Page types are asked for
#     again (idempotent). No mail on either run.
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB)"
rm -f "$t/state/localnodes.install_complete"; rm -f "$t/callbacks" "$t/auth"
rc="$(run_ep "$t" $ORG $CB)"
check "resume after organizer-setup: skipped, one setup command, no mail" "yes 1 0" "$(has "$t/out" "Organizer account already set up; skipping.") $(calls "$t" "localnodes:organizer-setup") $(mails "$t")"
check "resume after organizer-setup: the seed still runs (outside the skip)" 2 "$(calls "$t" "localnodes:seed-community")"
check "resume after organizer-setup: ready sent once, no creating_user" "ready" "$(cb_statuses "$t")"
check "resume after the welcome: page types asked for again" 2 "$(calls "$t" "localnodes:topic-types")"

# 5g. organizer-setup fails: the install stops (non-zero), nothing is marked
#     complete, one failed callback (organizer_failed), no ready. The restart
#     resumes, finishes and sends ready once.
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB FAIL_ORGANIZER_SETUP=1)"
check "organizer-setup fails: stops (non-zero), no completion marker, no ready callback" "yes no no" "$([ "$rc" != 0 ] && echo yes || echo no) $([ -e "$t/state/localnodes.install_complete" ] && echo yes || echo no) $(grep -q '"status":"ready"' "$t/callbacks" 2>/dev/null && echo yes || echo no)"
check "organizer-setup fails: creating_user, then one failed with organizer_failed; no seed" "creating_user,failed \"organizer_failed\" 0" "$(cb_statuses "$t") $(cb_get "$t" 2 reason) $(calls "$t" "localnodes:seed-community")"
rm -f "$t/callbacks"
rc="$(run_ep "$t" $ORG $CB)"
check "organizer-setup fails, restart: resumes, no mail, complete, ready once" "yes 0 yes creating_user,ready" "$(has "$t/out" "RESUMING INSTALL") $(mails "$t") $(has "$t/out" "=== FRESH INSTALL COMPLETE ===") $(cb_statuses "$t")"

# 5h. The page types command fails: stop before the organizer step.
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB FAIL_TOPIC=1)"
check "topic types fail: stops (non-zero), no organizer-setup, no creating_user" "yes 0 no" "$([ "$rc" != 0 ] && echo yes || echo no) $(calls "$t" "localnodes:organizer-setup") $(grep -q 'creating_user' "$t/callbacks" 2>/dev/null && echo yes || echo no)"

# 5i. No organizer address (a manual demo run): no organizer commands, no
#     organizer callbacks, but page types still run (the command no-ops on an
#     empty list).
t="$(new_site)"; rc="$(run_ep "$t" $CB)"
check "no organizer: installs, no welcome, no setup, no callbacks" "0 0 0 0" "$rc $(calls "$t" "localnodes:organizer-welcome") $(calls "$t" "localnodes:organizer-setup") $(cbs "$t")"
check "no organizer: page types command still runs once" 1 "$(calls "$t" "localnodes:topic-types")"

# 5j. The community's texts (23-34, T-2). The seed command runs after the organizer step
#     (the account and the first group exist) and before ready, also on a resume where
#     organizer-setup had already finished. Its marker makes a second run a no-op.
SEEDVAL="c2VlZHRleHQwMTIzNDU2Nzg5LWFib3V0LXRoZS1jb21tdW5pdHk"
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB LOCALNODES_COMMUNITY_SEED=$SEEDVAL)"
check "seed fresh: one seed command, after organizer-setup and before ready" "0 1" "$rc $(calls "$t" "localnodes:seed-community")"
check "seed fresh: runs with direct indexing off (its saves must not fail the install on an embedding quota)" 1 "$(grep -c '^localnodes:seed-community DEFER=1$' "$t/calls")"
check "seed fresh: marked, and the seed value is never in the log, a callback or a request" "yes 0 0 0" "$(marked "$t" community_seed) $(grep -c "$SEEDVAL" "$t/out") $(grep -c "$SEEDVAL" "$t/callbacks") $(grep -c "$SEEDVAL" "$t/curlurls")"
check "seed fresh: ready is the last callback and the seed step ran before it" "creating_user,ready" "$(cb_statuses "$t")"
rm -f "$t/state/localnodes.install_complete"; rm -f "$t/callbacks" "$t/auth"
rc="$(run_ep "$t" $ORG $CB LOCALNODES_COMMUNITY_SEED=$SEEDVAL)"
check "seed resume after organizer-setup: the command runs again and says it is already applied" "yes 2 ready" "$(has "$t/out" "Community seed already applied.") $(calls "$t" "localnodes:seed-community") $(cb_statuses "$t")"
check "seed resume: still no mail and one marker" "0 yes" "$(mails "$t") $(marked "$t" community_seed)"
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB LOCALNODES_COMMUNITY_SEED=$SEEDVAL FAIL_SEED=1)"
check "seed fails: stops (non-zero), no completion marker, no ready callback" "yes no no" "$([ "$rc" != 0 ] && echo yes || echo no) $([ -e "$t/state/localnodes.install_complete" ] && echo yes || echo no) $(grep -q '"status":"ready"' "$t/callbacks" 2>/dev/null && echo yes || echo no)"
check "seed fails: one failed callback, reason install_failed" "creating_user,failed \"install_failed\"" "$(cb_statuses "$t") $(cb_get "$t" 2 reason)"
check "seed fails: the value is not in the log or a callback" "0 0" "$(grep -c "$SEEDVAL" "$t/out") $(grep -c "$SEEDVAL" "$t/callbacks")"
rc="$(run_ep "$t" $ORG $CB LOCALNODES_COMMUNITY_SEED=$SEEDVAL)"
check "seed fails, restart: resumes, applies the seed once, completes" "yes 1 yes" "$(has "$t/out" "RESUMING INSTALL") $(marked "$t" community_seed | sed 's/yes/1/;s/no/0/') $(has "$t/out" "=== FRESH INSTALL COMPLETE ===")"
t="$(new_site)"; rc="$(run_ep "$t" $CB LOCALNODES_COMMUNITY_SEED=$SEEDVAL)"
check "no organizer: the seed command does not run (it needs the organizer and the first group)" "0 0" "$rc $(calls "$t" "localnodes:seed-community")"
t="$(new_site)"; touch "$t/installed"; echo 18 > "$t/nodes"; printf x > "$t/state/localnodes.install_complete"
rc="$(run_ep "$t" $ORG $CB LOCALNODES_COMMUNITY_SEED=$SEEDVAL)"
check "redeploy: the seed command does not run" "0 0" "$rc $(calls "$t" "localnodes:seed-community")"

# 5k. The AI provider toggle (23-27, ONB-07, D-21). AI_PROVIDER=openrouter (exact) enables
#     localnodes_openrouter once: on a fresh install after localnodes_platform and before
#     localnodes:topic-types (so the provider is fixed before anything is saved or indexed),
#     and on a redeploy (an already-enabled module is a no-op). Unset, gemini or any other
#     spelling: never. `calls` logs no module names, so these read seq.
or_en() { grep -c '^drush en localnodes_openrouter' "$1/seq" 2>/dev/null || true; }    # or_en DIR
line_of() { grep -n -m1 -- "^$2" "$1/seq" 2>/dev/null | cut -d: -f1; }                  # line_of DIR PREFIX
or_between() {  # or_between DIR: yes if en platform < en openrouter < topic-types in seq
  local p o k; p="$(line_of "$1" 'drush en localnodes_platform ')"; o="$(line_of "$1" 'drush en localnodes_openrouter')"; k="$(line_of "$1" 'drush localnodes:topic-types')"
  [ -n "$p" ] && [ -n "$o" ] && [ -n "$k" ] && [ "$p" -lt "$o" ] && [ "$o" -lt "$k" ] && echo yes || echo no
}
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB AI_PROVIDER=openrouter)"
check "openrouter fresh: installs, enabled once" "0 yes 1" "$rc $(has "$t/out" "=== FRESH INSTALL COMPLETE ===") $(or_en "$t")"
check "openrouter fresh: after en localnodes_platform, before localnodes:topic-types" yes "$(or_between "$t")"
check "openrouter fresh: before any demo content or index step" yes "$(o="$(line_of "$t" 'drush en localnodes_openrouter')"; d="$(line_of "$t" 'drush social-demo:add')"; i="$(line_of "$t" 'drush search-api:index')"; [ -n "$o" ] && [ -n "$d" ] && [ -n "$i" ] && [ "$o" -lt "$d" ] && [ "$o" -lt "$i" ] && echo yes || echo no)"
check "openrouter fresh: the 23-12/23-34 event order is unchanged" \
  "site:install,en,localnodes:topic-types,cb:creating_user,localnodes:organizer-setup,localnodes:seed-community,cb:ready" "$(order "$t")"
rm -f "$t/state/localnodes.install_complete"; : > "$t/seq"
rc="$(run_ep "$t" $ORG $CB AI_PROVIDER=openrouter)"
check "openrouter resume: enabled again before topic types, still no mail" "0 1 yes 0" "$rc $(or_en "$t") $(or_between "$t") $(mails "$t")"
t="$(new_site)"; touch "$t/installed"; echo 18 > "$t/nodes"; printf x > "$t/state/localnodes.install_complete"
rc="$(run_ep "$t" AI_PROVIDER=openrouter)"
check "openrouter redeploy: enabled once, no install steps, no indexing" "0 yes 1 0 0" \
  "$rc $(has "$t/out" "=== EXISTING INSTALL READY ===") $(or_en "$t") $(calls "$t" "localnodes:topic-types") $(calls "$t" "search-api:index")"
for v in "" gemini OpenRouter " openrouter" openrouter-x; do
  t="$(new_site)"; rc="$(run_ep "$t" "AI_PROVIDER=$v")"
  check "AI_PROVIDER='$v' fresh: never enabled" "0 0" "$rc $(or_en "$t")"
  t="$(new_site)"; touch "$t/installed"; echo 18 > "$t/nodes"; printf x > "$t/state/localnodes.install_complete"
  rc="$(run_ep "$t" "AI_PROVIDER=$v")"
  check "AI_PROVIDER='$v' redeploy: never enabled" "0 0" "$rc $(or_en "$t")"
done
t="$(new_site)"; rc="$(run_ep "$t")"
check "AI_PROVIDER not set at all: never enabled" "0 0" "$rc $(or_en "$t")"

# 5l. Provider flip guard (23-40, D-21: chat and embedding models are fixed at install).
#     On a redeploy with AI_PROVIDER=openrouter, a site whose localnodes_openrouter is off
#     and whose ai_knowledge_garden indexes hold items is refused (log and skip, exit 0)
#     unless AI_PROVIDER_SWITCH is exactly "reindex". The switch clears the vector server,
#     reads the Qdrant collection back (0 points at 3072), enables the module and indexes
#     again; once the module is on, it never clears again. The fresh and resume paths never
#     read the guard. The fixture is a live Gemini site: 40 indexed items, 40 points at 3072.
QINFO40='{"result":{"status":"green","optimizer_status":"ok","indexed_vectors_count":40,"points_count":40,"segments_count":2,"config":{"params":{"vectors":{"size":3072,"distance":"Cosine"}}}},"status":"ok","time":0.0001}'
gsite() {  # gsite [INDEXED] -> a redeploy fixture holding INDEXED (default 40) items
  local t; t="$(new_site)"; touch "$t/installed"; echo 18 > "$t/nodes"; printf x > "$t/state/localnodes.install_complete"
  echo "${1:-40}" > "$t/indexed"; printf '%s' "$QINFO40" > "$t/qdrant_info"; echo "$t"
}
clears() { grep -c '^drush search-api:server-clear ai_knowledge_garden$' "$1/seq" 2>/dev/null || true; }   # clears DIR
guard_reads() { grep -E '^drush php:eval .*(moduleExists|getIndexedItemsCount)' "$1/seq" 2>/dev/null | grep -vc RECIPE_MODULES || true; }   # the recipe step's own read-back is not a guard read
refused() { grep -c '^REFUSED: AI_PROVIDER=openrouter' "$1/out" 2>/dev/null || true; }     # refused DIR
errors() { grep -c '^ERROR' "$1/out" 2>/dev/null || true; }                                # errors DIR
indexes() { calls "$1" "search-api:index"; }                                               # indexes DIR
t="$(gsite)"; rc="$(run_ep "$t" AI_PROVIDER=openrouter)"
check "flip guard, refused: starts (exit 0, EXISTING INSTALL READY), not enabled, no clear, no index" "0 yes 0 0 0" \
  "$rc $(has "$t/out" "=== EXISTING INSTALL READY ===") $(or_en "$t") $(clears "$t") $(indexes "$t")"
check "flip guard, refused: one REFUSED line naming the 40 items and AI_PROVIDER_SWITCH=reindex" "1 yes yes" \
  "$(refused "$t") $(grep '^REFUSED: AI_PROVIDER=openrouter' "$t/out" | grep -qw 40 && echo yes || echo no) $(grep '^REFUSED: AI_PROVIDER=openrouter' "$t/out" | grep -q 'AI_PROVIDER_SWITCH=reindex' && echo yes || echo no)"
check "flip guard, refused: still prints the 23-27 'Ensuring' line" yes "$(has "$t/out" "Ensuring localnodes_openrouter enabled...")"
check "flip guard, refused: no callback, no ERROR line" "0 0" "$(cbs "$t") $(errors "$t")"
t="$(gsite 0)"; rc="$(run_ep "$t" AI_PROVIDER=openrouter)"
check "flip guard, empty index: enabled once, no clear, no REFUSED line" "0 1 0 0" "$rc $(or_en "$t") $(clears "$t") $(refused "$t")"
for sw in "" reindex; do
  t="$(gsite)"; touch "$t/or_enabled"; rc="$(run_ep "$t" AI_PROVIDER=openrouter "AI_PROVIDER_SWITCH=$sw")"
  check "flip guard, already enabled (switch '$sw'): no en, no clear, no index, no REFUSED, says so" "0 0 0 0 0 yes" \
    "$rc $(or_en "$t") $(clears "$t") $(indexes "$t") $(refused "$t") $(has "$t/out" "already enabled")"
done
t="$(gsite)"; rc="$(run_ep "$t" AI_PROVIDER=openrouter AI_PROVIDER_SWITCH=reindex)"
check "flip guard, switch: exit 0, one clear of ai_knowledge_garden, one en, one index, no REFUSED, no ERROR" "0 1 1 1 0 0" \
  "$rc $(clears "$t") $(or_en "$t") $(indexes "$t") $(refused "$t") $(errors "$t")"
check "flip guard, switch: the log names the switch and the 40 items" yes \
  "$(grep '^AI_PROVIDER_SWITCH=reindex' "$t/out" | grep -qw 40 && echo yes || echo no)"
# The start-up probe is also a "qdrant read", so the read-back is the first one after the clear.
check "flip guard, switch: server-clear < qdrant read-back < en < search-api:index" yes "$(
  c="$(line_of "$t" 'drush search-api:server-clear')"
  q="$(grep -n '^qdrant read' "$t/seq" | cut -d: -f1 | awk -v c="${c:-0}" '$1 > c' | head -1)"
  e="$(line_of "$t" 'drush en localnodes_openrouter')"; i="$(line_of "$t" 'drush search-api:index')"
  [ -n "$c" ] && [ -n "$q" ] && [ -n "$e" ] && [ -n "$i" ] && [ "$c" -lt "$q" ] && [ "$q" -lt "$e" ] && [ "$e" -lt "$i" ] && echo yes || echo no)"
rc="$(run_ep "$t" AI_PROVIDER=openrouter AI_PROVIDER_SWITCH=reindex)"
check "flip guard, switch left set, second redeploy: no second clear, no second en, no second index" "0 1 1 1 yes" \
  "$rc $(clears "$t") $(or_en "$t") $(indexes "$t") $(has "$t/out" "already enabled")"
t="$(gsite)"; rc="$(run_ep "$t" AI_PROVIDER=openrouter AI_PROVIDER_SWITCH=reindex QDRANT_KEEPS_POINTS=1)"
check "flip guard, switch, Qdrant keeps its points: cleared, never enabled, no index, an ERROR line, exit 0" "0 1 0 0 1" \
  "$rc $(clears "$t") $(or_en "$t") $(indexes "$t") $(errors "$t")"
t="$(gsite)"; rc="$(run_ep "$t" AI_PROVIDER=openrouter AI_PROVIDER_SWITCH=reindex FAIL_CLEAR=1)"
check "flip guard, switch, clear fails: no en, no index, an ERROR line, exit 0" "0 1 0 0 1" \
  "$rc $(clears "$t") $(or_en "$t") $(indexes "$t") $(errors "$t")"
t="$(gsite)"; rc="$(run_ep "$t" AI_PROVIDER=openrouter AI_PROVIDER_SWITCH=reindex FAIL_EN_OR=1)"
check "flip guard, switch, enable fails: one en attempt, no index, an ERROR line, exit 0" "0 1 1 0 1" \
  "$rc $(clears "$t") $(or_en "$t") $(indexes "$t") $(errors "$t")"
for sw in Reindex " reindex" "reindex " yes true; do
  t="$(gsite)"; rc="$(run_ep "$t" AI_PROVIDER=openrouter "AI_PROVIDER_SWITCH=$sw")"
  check "flip guard, AI_PROVIDER_SWITCH='$sw' is not the switch: refused, no clear, not enabled" "0 1 0 0" \
    "$rc $(refused "$t") $(clears "$t") $(or_en "$t")"
done
for p in gemini ""; do
  t="$(gsite)"; rc="$(run_ep "$t" "AI_PROVIDER=$p" AI_PROVIDER_SWITCH=reindex)"
  check "flip guard, AI_PROVIDER='$p' with the switch: no clear, no en, no guard read" "0 0 0 0" \
    "$rc $(clears "$t") $(or_en "$t") $(guard_reads "$t")"
done
t="$(gsite)"; rc="$(run_ep "$t" AI_PROVIDER_SWITCH=reindex)"
check "flip guard, AI_PROVIDER unset with the switch: no clear, no en, no guard read" "0 0 0 0" \
  "$rc $(clears "$t") $(or_en "$t") $(guard_reads "$t")"
# A read that fails is never taken as "not enabled" or "empty" (count_query stops the start-up);
# a redeploy sends no callback (10g).
for f in FAIL_OR_READ=1 FAIL_INDEXED_READ=1 INDEXED_OUT=no-server; do
  t="$(gsite)"; rc="$(run_ep "$t" $ORG $CB AI_PROVIDER=openrouter AI_PROVIDER_SWITCH=reindex "$f")"
  check "flip guard, read fails ($f): stops (non-zero), no en, no clear, no callback" "yes 0 0 0" \
    "$([ "$rc" != 0 ] && echo yes || echo no) $(or_en "$t") $(clears "$t") $(cbs "$t")"
done
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB AI_PROVIDER=openrouter AI_PROVIDER_SWITCH=reindex)"
check "flip guard, fresh install: complete, enabled once, no clear, no guard read" "0 yes 1 0 0" \
  "$rc $(has "$t/out" "=== FRESH INSTALL COMPLETE ===") $(or_en "$t") $(clears "$t") $(guard_reads "$t")"
check "flip guard, fresh install: the 23-12/23-34 event order is unchanged" \
  "site:install,en,localnodes:topic-types,cb:creating_user,localnodes:organizer-setup,localnodes:seed-community,cb:ready" "$(order "$t")"
rm -f "$t/state/localnodes.install_complete"; : > "$t/seq"
rc="$(run_ep "$t" $ORG $CB AI_PROVIDER=openrouter AI_PROVIDER_SWITCH=reindex)"
check "flip guard, resume: no clear, no guard read" "0 yes 0 0" \
  "$rc $(has "$t/out" "RESUMING INSTALL") $(clears "$t") $(guard_reads "$t")"

# 5m. The ready re-send on redeploy (23-35, B-1). A sign-up site whose organizer is not
#     activated yet sends ready again on every redeploy, so a ready that never arrived (the
#     container stopped between the install marker and the callback) is not lost; the
#     sign-up app ignores a repeated ready once billing started (23-32). An activated site,
#     a manual site and a site without the callback variables send nothing. A failed state
#     read stops the start-up, as every entrypoint read does.
rsite() {  # rsite -> an installed sign-up site (marker set), organizer not activated
  local t; t="$(new_site)"; touch "$t/installed"; echo 18 > "$t/nodes"; printf x > "$t/state/localnodes.install_complete"
  printf now > "$t/state/localnodes.install_step.organizer_setup"; echo "$t"
}
t="$(rsite)"; rc="$(run_ep "$t" $ORG $CB)"
check "redeploy, not activated: exit 0, EXISTING INSTALL READY, exactly one callback: ready" "0 yes ready" "$rc $(has "$t/out" "=== EXISTING INSTALL READY ===") $(cb_statuses "$t")"
check "redeploy ready: the contract keys, status ready, the per-provision token" "attempt,provision_id,site_url,source,status \"ready\" 1" "$(cb_keys "$t" 1) $(cb_get "$t" 1 status) $(grep -cxF "Authorization: Bearer $TOKEN" "$t/auth")"
check "redeploy ready: no install step, no organizer command, no mail" "0 0 0 0" "$(calls "$t" "localnodes:topic-types") $(calls "$t" "localnodes:organizer-setup") $(calls "$t" "localnodes:organizer-welcome") $(mails "$t")"
check "redeploy ready: the log has no token and no address" "0 0" "$(grep -c "$TOKEN" "$t/out") $(grep -ciE 'organizer@|example\.org' "$t/out")"
rc="$(run_ep "$t" $ORG $CB)"
check "redeploy again, still not activated: ready again (two in all)" "0 ready,ready" "$rc $(cb_statuses "$t")"
t="$(rsite)"; printf '2026-11-08T12:00:00Z' > "$t/state/localnodes.organizer_activated"
rc="$(run_ep "$t" $ORG $CB)"
check "redeploy, activated: exit 0, no callback" "0 0" "$rc $(cbs "$t")"
t="$(rsite)"; rc="$(run_ep "$t" $ORG)"
check "redeploy of a manual site (no callback variables): no callback, no state read of the activation" "0 0 0" "$rc $(cbs "$t") $(grep -c '^drush state:get localnodes.organizer_activated' "$t/seq")"
t="$(rsite)"; rc="$(run_ep "$t" $CB)"
check "redeploy without ORGANIZER_EMAIL: no callback" "0 0" "$rc $(cbs "$t")"
# A redeploy with only one of PROVISION_ID and PROVISION_CALLBACK_TOKEN: 5n.
t="$(rsite)"; rc="$(run_ep "$t" $ORG $CB FAIL_GET_KEY=localnodes.organizer_activated)"
check "redeploy, the activation read fails: stops (non-zero), no callback, says why" "yes 0 yes" "$([ "$rc" != 0 ] && echo yes || echo no) $(cbs "$t") $(has "$t/out" "ERROR: drush state:get localnodes.organizer_activated failed")"
# The re-send comes after the 23-40 provider flip guard (a guard read that stops the start-up
# sends nothing; see 5l) and after the WEB3 toggle.
t="$(rsite)"; echo 0 > "$t/indexed"; rc="$(run_ep "$t" $ORG $CB AI_PROVIDER=openrouter)"
check "redeploy with the openrouter toggle: guard reads, then en, then the ready callback" yes "$(
  g="$(grep -n '^drush php:eval .*getIndexedItemsCount' "$t/seq" | head -1 | cut -d: -f1)"; e="$(line_of "$t" 'drush en localnodes_openrouter')"; c="$(line_of "$t" 'callback ready')"
  [ -n "$g" ] && [ -n "$e" ] && [ -n "$c" ] && [ "$g" -lt "$e" ] && [ "$e" -lt "$c" ] && echo yes || echo no)"
check "redeploy with the openrouter toggle: still exactly one ready" "ready" "$(cb_statuses "$t")"
t="$(rsite)"; touch "$t/w3_ok"; rc="$(run_ep "$t" $ORG $CB WEB3_ENABLED=true)"  # the check passes (section 11)
check "redeploy with WEB3_ENABLED: en localnodes_web3 before the ready callback" yes "$(
  w="$(line_of "$t" 'drush en localnodes_web3')"; c="$(line_of "$t" 'callback ready')"
  [ -n "$w" ] && [ -n "$c" ] && [ "$w" -lt "$c" ] && echo yes || echo no)"

# 5n. A partial PROVISION pair (23-43 Task 5, T-23-201). Exactly one of PROVISION_ID and
#     PROVISION_CALLBACK_TOKEN non-empty is a half-configured container: as a manual run it
#     would make an ACTIVE organizer and send the welcome mail on an unpaid site, as a
#     sign-up run it could never be handed over. The entrypoint stops with a non-zero exit
#     before any install step, drush call or callback, on a fresh install and on a redeploy
#     alike, and prints one fixed line that names the two variables and no value. Both empty
#     (a manual run, 5d) and both set (a sign-up run, 5a and 5m) behave as before.
PAIR_LINE="ERROR: PROVISION_ID and PROVISION_CALLBACK_TOKEN must both be set (a sign-up run) or both be empty (a manual run); only one is set. Stopping before any install step."
PID_VALUE="prov0123456789abcdefAB"
no_drush() { [ ! -s "$1/calls" ] && echo yes || echo no; }                              # no_drush DIR
nz() { [ "$1" != 0 ] && echo yes || echo no; }                                           # nz RC
partial() {  # partial LABEL DIR VAR=value... : the refusal, checked in one line
  local label="$1" t="$2" rc; shift 2
  rc="$(run_ep "$t" "$@")"
  check "partial pair, $label: non-zero exit, no drush call, no callback, no mail, the fixed line" \
    "yes yes 0 0 yes" "$(nz "$rc") $(no_drush "$t") $(cbs "$t") $(mails "$t") $(has "$t/out" "$PAIR_LINE")"
  check "partial pair, $label: the log holds no token, no provision id, no organizer address" \
    "0 0 0" "$(grep -c "$TOKEN" "$t/out") $(grep -c "$PID_VALUE" "$t/out") $(grep -ciE 'organizer@|example\.org' "$t/out")"
  check "partial pair, $label: no site:install, no database check, no request to the sign-up app" \
    "0 no 0" "$(n="$(calls "$t" "site:install")"; echo "${n:-0}") $([ -s "$t/dbcalls" ] && echo yes || echo no) $(n="$(grep -c 'signup.test' "$t/curlurls" 2>/dev/null)"; echo "${n:-0}")"
}
for drop in PROVISION_ID PROVISION_CALLBACK_TOKEN; do
  rest="$(echo $CB | tr ' ' '\n' | grep -v "^$drop=" | tr '\n' ' ')"
  t="$(new_site)"; partial "fresh install, $drop missing" "$t" $ORG $rest
  t="$(new_site)"; partial "fresh install, $drop empty" "$t" $ORG $rest "$drop="
  t="$(rsite)"; partial "redeploy, $drop missing" "$t" $ORG $rest
  check "partial pair, redeploy, $drop missing: the activation state is not read" 0 "$(grep -c '^drush state:get localnodes.organizer_activated' "$t/seq" 2>/dev/null || true)"
  t="$(new_site)"; touch "$t/installed"; echo 18 > "$t/nodes"
  partial "resume (no marker), $drop missing" "$t" $ORG $rest
done
# Without ORGANIZER_EMAIL the pair is still checked: the variables alone are the mismatch.
t="$(new_site)"; partial "no organizer, only PROVISION_ID" "$t" "PROVISION_ID=$PID_VALUE"
t="$(new_site)"; partial "no organizer, only the token" "$t" "PROVISION_CALLBACK_TOKEN=$TOKEN"
# Both empty is a manual run, as before; both set is a sign-up run, as before.
t="$(new_site)"; rc="$(run_ep "$t" $ORG PROVISION_ID= PROVISION_CALLBACK_TOKEN=)"
check "both empty: a manual run as before (exit 0, one organizer-welcome, no callback, no pair line)" \
  "0 1 0 no" "$rc $(calls "$t" "localnodes:organizer-welcome") $(cbs "$t") $(has "$t/out" "$PAIR_LINE")"
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB)"
check "both set: a sign-up run as before (exit 0, organizer-setup, creating_user then ready, no pair line)" \
  "0 1 creating_user,ready no" "$rc $(calls "$t" "localnodes:organizer-setup") $(cb_statuses "$t") $(has "$t/out" "$PAIR_LINE")"
check "entrypoint: the pair check comes before install-state detection (the first drush call)" yes "$(
  p="$(grep -n 'must both be set (a sign-up run)' "$ENTRYPOINT" | head -1 | cut -d: -f1)"
  d="$(grep -n '^if \$DRUSH status --field=bootstrap' "$ENTRYPOINT" | head -1 | cut -d: -f1)"
  [ -n "$p" ] && [ -n "$d" ] && [ "$p" -lt "$d" ] && echo yes || echo no)"

# 9. Empty-database guard before site:install.
t="$(new_site)"
rc="$(run_ep "$t")"
check "empty DB: installs; password via a defaults file, not argv or MYSQL_PWD" "0 1 yes no no" "$rc $(calls "$t" "site:install") $(grep -q 'PWD_FILE=set' "$t/dbcalls" && echo yes || echo no) $(grep -q 'PWD_ENV=set' "$t/dbcalls" && echo yes || echo no) $(grep -qE -- ' -p|--password' "$t/dbcalls" && echo yes || echo no)"
t="$(new_site)"; touch "$t/installed" "$t/users_table"; echo 18 > "$t/nodes"
rc="$(run_ep "$t" FAIL_BOOTSTRAP=1)"
check "bootstrap fails on a live DB: refuses site:install, stops" "yes 0" "$([ "$rc" != 0 ] && echo yes || echo no) $(calls "$t" "site:install")"
check "bootstrap fails on a live DB: says why" yes "$(has "$t/out" "is not empty (it has '1' tables)")"
t="$(new_site)"; touch "$t/other_tables"
rc="$(run_ep "$t")"
check "damaged DB (no users table, other tables): refuses site:install, stops" "yes 0 yes" "$([ "$rc" != 0 ] && echo yes || echo no) $(calls "$t" "site:install") $(has "$t/out" "is not empty (it has '3' tables)")"
t="$(new_site)"
rc="$(run_ep "$t" FAIL_DB_QUERY=1)"
check "empty-DB check fails: no site:install, stops" "yes 0" "$([ "$rc" != 0 ] && echo yes || echo no) $(calls "$t" "site:install")"

# 10. One failed callback, with a fixed reason, when a fresh install or a resume
#     run dies; none for a redeploy. Auth is the same per-provision token. The
#     body has the contract keys only: no free-text error field.
failed_count() { grep -c '"status":"failed"' "$1/callbacks" 2>/dev/null || true; }   # failed_count DIR
nonzero() { [ "$1" != 0 ] && echo yes || echo no; }
FAILED_KEYS="attempt,provision_id,reason,source,status"
# 10a. site:install dies with exit 7: reason install_failed, the exit status is kept.
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB FAIL_INSTALL=7)"
check "install fails: exit status kept, one failed callback" "7 1" "$rc $(failed_count "$t")"
check "install fails: reason install_failed, source site, attempt 1" '"install_failed" "site" 1' "$(cb_get "$t" 1 reason) $(cb_get "$t" 1 source) $(cb_get "$t" 1 attempt)"
check "install fails: body has the contract keys only (no error text, no site_url)" "$FAILED_KEYS" "$(cb_keys "$t" 1)"
check "install fails: token header, nothing secret in the log" "1 0" "$(grep -cxF "Authorization: Bearer $TOKEN" "$t/auth") $(grep -c "$TOKEN" "$t/out")"
# A failed callback that itself fails does not change the exit status.
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB FAIL_INSTALL=7 FAIL_CALLBACK=1)"
check "install fails and the callback fails: same exit status" 7 "$rc"

# 10b. A live database that did not bootstrap: db_not_empty.
t="$(new_site)"; touch "$t/other_tables"
rc="$(run_ep "$t" $ORG $CB)"
check "db not empty: exit 1, one failed callback, reason db_not_empty" "1 1 \"db_not_empty\"" "$rc $(failed_count "$t") $(cb_get "$t" 1 reason)"
# The empty-database check itself failing is an install failure, not db_not_empty.
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB FAIL_DB_QUERY=1)"
check "empty-DB check fails: one failed callback, reason install_failed" "1 \"install_failed\"" "$(failed_count "$t") $(cb_get "$t" 1 reason)"

# 10c. drush en localnodes_platform fails: platform_enable_failed.
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB FAIL_EN=1)"
check "platform enable fails: stops, one failed callback, reason platform_enable_failed" "yes 1 \"platform_enable_failed\"" "$(nonzero "$rc") $(failed_count "$t") $(cb_get "$t" 1 reason)"
check "platform enable fails: no page types, no organizer-setup" "0 0" "$(calls "$t" "localnodes:topic-types") $(calls "$t" "localnodes:organizer-setup")"

# 10d. organizer-setup fails: organizer_failed, after creating_user.
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB FAIL_ORGANIZER_SETUP=1)"
check "organizer-setup fails: creating_user then one failed, reason organizer_failed" "creating_user,failed \"organizer_failed\"" "$(cb_statuses "$t") $(cb_get "$t" 2 reason)"
# A restart that succeeds ends with ready; the sign-up app lets ready win.
rc="$(run_ep "$t" $ORG $CB)"
check "organizer-setup fails, restart: later callbacks end with ready" "ready" "$(cb_statuses "$t" | sed 's/.*,//')"
# A manual run's welcome failing is still organizer_failed: no callback variables, so nothing is sent.
t="$(new_site)"; rc="$(run_ep "$t" $ORG FAIL_WELCOME=1)"
check "manual welcome fails: stops (non-zero), no callback" "yes 0" "$(nonzero "$rc") $(cbs "$t")"

# 10e. Page types fail: no code of its own in the closed reason list, so install_failed.
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB FAIL_TOPIC=1)"
check "topic types fail: one failed callback, reason install_failed" "1 \"install_failed\"" "$(failed_count "$t") $(cb_get "$t" 1 reason)"

# 10f. A resume run that dies: reported once.
t="$(new_site)"; touch "$t/installed"; echo 18 > "$t/nodes"
rc="$(run_ep "$t" $ORG $CB FAIL_UPDB=1)"
check "resume fails: one failed callback, reason install_failed" "1 \"install_failed\"" "$(failed_count "$t") $(cb_get "$t" 1 reason)"

# 10g. A redeploy that dies sends nothing (the site is already live).
t="$(new_site)"; touch "$t/installed"; echo 18 > "$t/nodes"; echo x > "$t/state/localnodes.install_complete"
rc="$(run_ep "$t" $ORG $CB FAIL_UPDB=1)"
check "redeploy fails: non-zero, no callback at all" "yes 0" "$(nonzero "$rc") $(cbs "$t")"

# 10h. After "ready" went out, a later stop (the closing cache clear) must not
#      send "failed": the sign-up app would mark a finished site as failed
#      (READY_SENT guards the trap, 23-35).
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB FAIL_FINAL_CR=1)"
check "stop after ready: non-zero, callbacks end at ready, no failed" "yes creating_user,ready 0" "$(nonzero "$rc") $(cb_statuses "$t") $(failed_count "$t")"

# 10i. Not a sign-up: a dying install sends nothing and keeps its exit status.
t="$(new_site)"; rc="$(run_ep "$t" $ORG FAIL_INSTALL=7)"
check "not a sign-up, install fails: exit status kept, no callback" "7 0" "$rc $(cbs "$t")"

# 10j. The failure is decided before the path is: a state read that fails right
#      at start-up is a "stop so the container retries" with no callback (the run
#      is not yet known to be a fresh install or a resume).
t="$(new_site)"; touch "$t/installed"; echo 18 > "$t/nodes"
rc="$(run_ep "$t" $ORG $CB FAIL_STATE=1)"
check "state read fails at start: non-zero, no callback" "yes 0" "$(nonzero "$rc") $(cbs "$t")"

# 10k. A clean start sends no failed callback (success path and redeploy path).
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB)"
check "clean fresh install: no failed callback" 0 "$(failed_count "$t")"
check "entrypoint carries an EXIT trap and the six reason codes" "yes yes yes yes yes yes yes" "$(grep -qE 'trap .* EXIT' "$ENTRYPOINT" && echo yes || echo no) $(for c in install_failed db_not_empty platform_enable_failed organizer_failed web3_enable_failed web3_check_failed; do grep -q "$c" "$ENTRYPOINT" && echo yes || echo no; done | tr '\n' ' ' | sed 's/ $//')"

# 11. Practice sites. A sign-up site with WEB3_ENABLED=true proves
#     its group funds and decisions work (drush localnodes-web3:check) before the install
#     marker and before every ready, and its ready carries the relayer's public address.
W3ADDR="0x00000000000000000000000000000000000000A1"
W3="WEB3_ENABLED=true WEB3_CHECK_WAIT=0"
w3_checks() { n="$(calls "$1" "localnodes-web3:check")"; echo "${n:-0}"; }               # w3_checks DIR
# The fee module rule, held by these runs: gas_sponsor (and its fee page) comes in only as localnodes_web3's
# dependency, so no drush call of any run names it, and a funds-off run (WEB3_ENABLED unset or false, fresh
# install or redeploy) names localnodes_web3 in no drush call either. Every 0 is read next to the run's exit
# code and a count that proves the run reached its drush steps, so a run that never started cannot pass.
names() {  # names DIR MODULE -> how many drush calls in DIR/seq name MODULE as a word (en, pm:enable, php:eval, a comma list...)
  [ -f "$1/seq" ] || { echo no-seq; return; }
  grep -cE "^drush .*(^|[^A-Za-z0-9_])$2([^A-Za-z0-9_]|\$)" "$1/seq"
}
enabled() {  # enabled DIR MODULE -> how many drush en calls in DIR/seq name MODULE
  [ -f "$1/seq" ] || { echo no-seq; return; }
  grep -cE "^drush en (.*[ ,])?$2([ ,]|\$)" "$1/seq"
}
before() {  # before DIR A B -> yes when the first seq line starting with A comes before the first with B
  local a b; a="$(grep -n -m1 "^$2" "$1/seq" | cut -d: -f1)"; b="$(grep -n -m1 "^$3" "$1/seq" | cut -d: -f1)"
  [ -n "$a" ] && [ -n "$b" ] && [ "$a" -lt "$b" ] && echo yes || echo no
}
# 11a. Check passes: ready carries the address; the check runs before the marker.
t="$(new_site)"; touch "$t/w3_ok"; rc="$(run_ep "$t" $ORG $CB $W3)"
check "practice, check passes: exit 0, creating_user then ready, one check" "0 creating_user,ready 1" "$rc $(cb_statuses "$t") $(w3_checks "$t")"
check "practice, check passes: ready carries relayer_address" "\"$W3ADDR\" attempt,provision_id,relayer_address,site_url,source,status" "$(cb_get "$t" 2 relayer_address) $(cb_keys "$t" 2)"
check "practice: localnodes_web3 enabled, check before the install marker" "yes yes" "$(before "$t" "drush en localnodes_web3" "drush localnodes-web3:check") $(before "$t" "drush localnodes-web3:check" "drush state:set localnodes.install_complete")"
check "practice: creating_user carries no relayer_address" null "$(cb_get "$t" 1 relayer_address)"
check "practice: localnodes_web3 enabled once, no drush call names gas_sponsor" "1 0" "$(enabled "$t" localnodes_web3) $(names "$t" gas_sponsor)"
# 11b. Check fails: no marker, no ready, one failed with web3_check_failed, after the retries.
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB $W3)"
check "practice, check fails: non-zero, creating_user then failed, reason web3_check_failed" "yes creating_user,failed \"web3_check_failed\"" "$(nonzero "$rc") $(cb_statuses "$t") $(cb_get "$t" 2 reason)"
check "practice, check fails: tried 8 times, no install marker" "8 no" "$(w3_checks "$t") $([ -e "$t/state/localnodes.install_complete" ] && echo yes || echo no)"
check "practice, check fails: the failed body has the contract keys only" "$FAILED_KEYS" "$(cb_keys "$t" 2)"
# 11c. The restart (marker unwritten, so the resume path) still fails: no ready.
rc="$(run_ep "$t" $ORG $CB $W3 WEB3_CHECK_TRIES=2)"
check "practice, restart still failing: resume path, no ready on any run, still no marker" "yes yes 0 no" "$(nonzero "$rc") $(has "$t/out" "RESUMING INSTALL") $(grep -c '"status":"ready"' "$t/callbacks") $([ -e "$t/state/localnodes.install_complete" ] && echo yes || echo no)"
# ...and once the check passes, the next restart sends ready with the address and writes the marker.
touch "$t/w3_ok"; rc="$(run_ep "$t" $ORG $CB $W3)"
check "practice, the install and its two restarts: localnodes_web3 enabled on each (three), no drush call names gas_sponsor" "3 0" "$(grep -c '^drush en localnodes_web3' "$t/seq") $(names "$t" gas_sponsor)"
check "practice, restart passing: exit 0, last callback ready with the address, marker written" "0 ready \"$W3ADDR\" yes" "$rc $(cb_statuses "$t" | sed 's/.*,//') $(cb_get "$t" "$(cbs "$t")" relayer_address) $([ -s "$t/state/localnodes.install_complete" ] && echo yes || echo no)"
# 11d. Malformed check output (not 0x + 40 hex) is a failure.
t="$(new_site)"; touch "$t/w3_ok"; rc="$(run_ep "$t" $ORG $CB $W3 WEB3_CHECK_TRIES=1 W3_OUT='0x123 key=abc')"
check "practice, malformed address: failed web3_check_failed, no ready, nothing of it in a callback" "yes \"web3_check_failed\" 0 0" "$(nonzero "$rc") $(cb_get "$t" 2 reason) $(grep -c '"status":"ready"' "$t/callbacks") $(grep -c 'key=abc' "$t/callbacks")"
# 11e. The enable fails: web3_enable_failed, and the check never runs.
t="$(new_site)"; touch "$t/w3_ok"; rc="$(run_ep "$t" $ORG $CB $W3 FAIL_EN_W3=1)"
# The enable runs before the organizer step, so the failed callback is the only one.
check "practice, enable fails: only a failed callback, web3_enable_failed, no check" "yes failed \"web3_enable_failed\" 0" "$(nonzero "$rc") $(cb_statuses "$t") $(cb_get "$t" 1 reason) $(w3_checks "$t")"
# 11f. Redeploy, organizer not activated, check failing: no ready, exit 0, a fixed line, and
#     one explicit failed with web3_check_failed, so the sign-up does not wait for the
#     stuck-provision timeout.
t="$(rsite)"; rc="$(run_ep "$t" $ORG $CB $W3 WEB3_CHECK_TRIES=2)"
check "practice redeploy, check fails: exit 0, one failed callback, fixed line, EXISTING INSTALL READY" "0 failed yes yes" "$rc $(cb_statuses "$t") $(has "$t/out" "group funds and decisions are not working; ready not sent") $(has "$t/out" "=== EXISTING INSTALL READY ===")"
check "practice redeploy, check fails: reason web3_check_failed, the contract keys only" "\"web3_check_failed\" $FAILED_KEYS" "$(cb_get "$t" 1 reason) $(cb_keys "$t" 1)"
touch "$t/w3_ok"; rc="$(run_ep "$t" $ORG $CB $W3)"
check "practice redeploy, check passes: ready with the address" "0 failed,ready \"$W3ADDR\"" "$rc $(cb_statuses "$t") $(cb_get "$t" 2 relayer_address)"
check "practice redeploys: localnodes_web3 enabled on each (two), no drush call names gas_sponsor" "2 0" "$(enabled "$t" localnodes_web3) $(names "$t" gas_sponsor)"
# 11g. Redeploy whose enable fails: a warning, not silence, and the start-up goes on. A site
#     not yet handed over says so with web3_enable_failed; the check does not run.
t="$(rsite)"; touch "$t/w3_ok"; rc="$(run_ep "$t" $ORG $CB $W3 FAIL_EN_W3=1)"
check "practice redeploy, enable fails: exit 0, warning logged, drush error not hidden" "0 yes yes" "$rc $(has "$t/out" "Warning: localnodes_web3 could not be enabled on this redeploy") $(has "$t/out" "Unable to install modules")"
check "practice redeploy, enable fails: one failed web3_enable_failed, no check, no ready" "failed \"web3_enable_failed\" 0" "$(cb_statuses "$t") $(cb_get "$t" 1 reason) $(w3_checks "$t")"
# An activated site whose redeploy enable fails sends nothing (nothing to hand over).
t="$(rsite)"; printf now > "$t/state/localnodes.organizer_activated"; rc="$(run_ep "$t" $ORG $CB $W3 FAIL_EN_W3=1)"
check "practice redeploy, enable fails, organizer activated: exit 0, no callback" "0 0" "$rc $(cbs "$t")"
# A manual site (no callback variables) whose redeploy enable fails sends nothing either.
t="$(rsite)"; rc="$(run_ep "$t" $ORG $W3 FAIL_EN_W3=1)"
check "manual redeploy with web3 on, enable fails: exit 0, no callback" "0 0" "$rc $(cbs "$t")"
# 11h. An activated site's redeploy runs no check (nothing to hand over).
t="$(rsite)"; printf now > "$t/state/localnodes.organizer_activated"; rc="$(run_ep "$t" $ORG $CB $W3)"
check "practice redeploy, organizer activated: no check, no callback" "0 0 0" "$rc $(w3_checks "$t") $(cbs "$t")"
# 11i. Web3 off (the default) is unchanged: no check anywhere, ready without the address.
t="$(new_site)"; touch "$t/w3_ok"; rc="$(run_ep "$t" $ORG $CB)"
check "web3 off: no check, ready body as before (no relayer_address)" "0 0 attempt,provision_id,site_url,source,status" "$rc $(w3_checks "$t") $(cb_keys "$t" 2)"
check "web3 off (unset), fresh install: installed, no drush call names localnodes_web3 or gas_sponsor" "0 1 0 0" "$rc $(calls "$t" site:install) $(names "$t" localnodes_web3) $(names "$t" gas_sponsor)"
t="$(rsite)"; rc="$(run_ep "$t" $ORG $CB)"
check "web3 off redeploy: no check, ready resent as before" "0 0 ready" "$rc $(w3_checks "$t") $(cb_statuses "$t")"
check "web3 off (unset), redeploy: database updated, no drush call names localnodes_web3 or gas_sponsor" "0 1 0 0" "$rc $(calls "$t" updatedb) $(names "$t" localnodes_web3) $(names "$t" gas_sponsor)"
t="$(rsite)"; rc="$(run_ep "$t" $ORG $CB WEB3_ENABLED=false)"
check "WEB3_ENABLED=false, redeploy: database updated, no check, no drush call names localnodes_web3 or gas_sponsor" "0 1 0 0 0" "$rc $(calls "$t" updatedb) $(w3_checks "$t") $(names "$t" localnodes_web3) $(names "$t" gas_sponsor)"
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB WEB3_ENABLED=false)"
check "WEB3_ENABLED=false: no enable, no check" "0 0 0" "$rc $(grep -c '^drush en localnodes_web3' "$t/seq") $(w3_checks "$t")"
check "WEB3_ENABLED=false, fresh install: installed, no drush call names localnodes_web3 or gas_sponsor" "0 1 0 0" "$rc $(calls "$t" site:install) $(names "$t" localnodes_web3) $(names "$t" gas_sponsor)"
# The resume path (installed, no completion marker) has drush steps of its own before the post-install steps.
for W3MODE in unset false; do
  t="$(new_site)"; touch "$t/installed"; echo 18 > "$t/nodes"
  if [ "$W3MODE" = unset ]; then rc="$(run_ep "$t" $ORG $CB)"; else rc="$(run_ep "$t" $ORG $CB WEB3_ENABLED=false)"; fi
  check "web3 $W3MODE, resumed install: resumed and finished, no drush call names localnodes_web3 or gas_sponsor" "0 yes yes 0 0" "$rc $(has "$t/out" "RESUMING INSTALL") $([ -s "$t/state/localnodes.install_complete" ] && echo yes || echo no) $(names "$t" localnodes_web3) $(names "$t" gas_sponsor)"
done
# 11j. A manual run with web3 on (staging, demos) is untouched: enable, but no check, no callback.
t="$(new_site)"; rc="$(run_ep "$t" $ORG $W3)"
check "manual run with web3 on: enabled, no check, no callback" "0 1 0 0" "$rc $(grep -c '^drush en localnodes_web3' "$t/seq") $(w3_checks "$t") $(cbs "$t")"
check "manual run with web3 on: no drush call names gas_sponsor" 0 "$(names "$t" gas_sponsor)"

# 12. An index step that never returns does not stop the install: the
# entrypoint gives search-api:index a time bound (INSTALL_INDEX_TIMEOUT), and
# the run reaches the completion marker. The outer timeout makes a missing
# bound fail this check instead of hanging the test.
t="$(new_site)"
start=$(date +%s)
rc="$(t_out="$t/out"; timeout -k 5 90 env -i PATH="$t/bin:/usr/bin:/bin" HOME="$t" SITE="$t" LOCALNODES_DRUSH="$t/bin/drush" LOCALNODES_RECIPES_DIR="$ROOT/recipes" \
  DRUPAL_HASH_SALT=test DEMO_MODULE=none HANG_INDEX=1 INSTALL_INDEX_TIMEOUT=2 \
  /bin/bash "$ENTRYPOINT" > "$t_out" 2>&1; echo $?)"
took=$(( $(date +%s) - start ))
check "hung index: container starts (exit 0)" 0 "$rc"
check "hung index: within the bound (under 60 s)" yes "$([ "$took" -lt 60 ] && echo yes || echo "no (${took}s)")"
check "hung index: the bound ended it (exit 124)" yes "$(has "$t/out" "WARNING: search-api:index failed (exit 124)")"
check "hung index: FRESH INSTALL COMPLETE" yes "$(has "$t/out" "=== FRESH INSTALL COMPLETE ===")"
check "hung index: completion marker written" yes "$([ -s "$t/state/localnodes.install_complete" ] && echo yes || echo no)"
check "hung index: no index process left" 0 "$(pgrep -f "^/bin/sleep 3600$" | wc -l)"

# 6. settings.php defers exactly the directly-indexed indexes.
direct="$(grep -l 'index_directly: true' html/modules/custom/*/config/install/search_api.index.*.yml 2>/dev/null \
  | sed 's#.*/search_api.index.##; s#\.yml$##' | sort | tr '\n' ' ' | sed 's/ $//')"
listed="$(sed -n "s/.*foreach (\[\(.*\)\] as \$index_id).*/\1/p" "$SETTINGS" | tr -d "' " | tr ',' '\n' | sort | tr '\n' ' ' | sed 's/ $//')"
check "settings.php defers every index_directly index in config/install" "$direct" "$listed"

if [ -n "${IMAGE:-}" ]; then
  probe='$app_root="/var/www/html/html"; $site_path="sites/default"; $settings=[]; $config=[]; $databases=[];
    require "/var/www/html/html/sites/default/settings.php";
    echo var_export($config["search_api.index.social_posts"]["options"]["index_directly"] ?? "unset", TRUE), " ",
         var_export($config["search_api.index.social_comments"]["options"]["index_directly"] ?? "unset", TRUE);'
  on="$(docker run --rm -e LOCALNODES_DEFER_INDEXING=1 --entrypoint php "$IMAGE" -r "$probe" 2>&1)"
  off="$(docker run --rm --entrypoint php "$IMAGE" -r "$probe" 2>&1)"
  check "image: LOCALNODES_DEFER_INDEXING=1 turns direct indexing off" "false false" "$on"
  check "image: without it, settings.php leaves direct indexing alone" "'unset' 'unset'" "$off"
  ep="$(docker run --rm --entrypoint grep "$IMAGE" -c 'localnodes.install_complete' /usr/local/bin/entrypoint.sh 2>&1)"
  check "image: entrypoint carries the completion marker" yes "$([ "${ep:-0}" -gt 0 ] 2>/dev/null && echo yes || echo no)"
else
  echo "SKIP image checks (set IMAGE to run them)"
fi

# 13. The site enrols with its fee service (45-05, D-23): drush localnodes-web3:enrol runs once
#     on every start with WEB3_ENABLED=true (fresh, resume, redeploy), after the readiness check
#     and before the install marker, outside the sign-up-only gates, and never decides the exit
#     status, the callbacks or the marker. The stub above has an explicit arm for it, because an
#     unknown drush command exits 0 and a missing call would otherwise go unseen.
enrols() { n="$(calls "$1" "localnodes-web3:enrol")"; echo "${n:-0}"; }                 # enrols DIR
ENROL_WARN="Warning: the fee service enrolment step did not finish; cron will try again."
outcome() {  # outcome DIR RC -> "<rc> <callback statuses> <marker>", what a failed enrolment must not change
  echo "$2 $(cb_statuses "$1") $([ -s "$1/state/localnodes.install_complete" ] && echo yes || echo no)"
}
resumesite() {  # resumesite -> a site whose install stopped part-way (installed, nodes, no marker)
  local t; t="$(new_site)"; touch "$t/installed"; echo 18 > "$t/nodes"; echo "$t"
}
# 13a. Fresh sign-up practice site: one call, after the check, before the marker; ready as before.
t="$(new_site)"; touch "$t/w3_ok"; rc="$(run_ep "$t" $ORG $CB $W3)"
check "enrol, fresh practice: exit 0, creating_user then ready, one enrol call" "0 creating_user,ready 1" "$rc $(cb_statuses "$t") $(enrols "$t")"
check "enrol, fresh practice: after the check, before the install marker" "yes yes" "$(before "$t" "drush localnodes-web3:check" "drush localnodes-web3:enrol") $(before "$t" "drush localnodes-web3:enrol" "drush state:set localnodes.install_complete")"
check "enrol, fresh practice: the step's sentence is in the output" yes "$(has "$t/out" "This site is now enrolled with the fee service.")"
# 13b. Fresh manual run with web3 on (no callback variables, no check): still one call.
t="$(new_site)"; rc="$(run_ep "$t" $ORG $W3)"
check "enrol, fresh manual run: exit 0, one enrol call, no check, no callback" "0 1 0 0" "$rc $(enrols "$t") $(w3_checks "$t") $(cbs "$t")"
check "enrol, fresh manual run: before the install marker" yes "$(before "$t" "drush localnodes-web3:enrol" "drush state:set localnodes.install_complete")"
# 13c. Resume: a failing check stops the run before the enrol step; the run that passes enrols once.
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB $W3 WEB3_CHECK_TRIES=2)"
check "enrol, check still failing: non-zero, no enrol call yet" "yes 0" "$(nonzero "$rc") $(enrols "$t")"
touch "$t/w3_ok"; rc="$(run_ep "$t" $ORG $CB $W3)"
check "enrol, resume after a failed check: exit 0, RESUMING INSTALL, one enrol call in all" "0 yes 1" "$rc $(has "$t/out" "RESUMING INSTALL") $(enrols "$t")"
t="$(resumesite)"; rc="$(run_ep "$t" $ORG $W3)"
check "enrol, resume of a manual run: exit 0, RESUMING INSTALL, one enrol call" "0 yes 1" "$rc $(has "$t/out" "RESUMING INSTALL") $(enrols "$t")"
# 13d. Redeploy: one call, after the module enable and the ready callback, before the demo module step.
t="$(rsite)"; touch "$t/w3_ok"; rc="$(run_ep "$t" $ORG $CB $W3)"
check "enrol, practice redeploy: exit 0, ready sent, one enrol call" "0 ready 1" "$rc $(cb_statuses "$t") $(enrols "$t")"
check "enrol, practice redeploy: after the enable and ready, before the demo module step" "yes yes yes" "$(before "$t" "drush en localnodes_web3" "drush localnodes-web3:enrol") $(before "$t" "callback ready" "drush localnodes-web3:enrol") $(before "$t" "drush localnodes-web3:enrol" "drush en localnodes_demo")"
t="$(rsite)"; printf now > "$t/state/localnodes.organizer_activated"; rc="$(run_ep "$t" $ORG $CB $W3)"
check "enrol, activated redeploy: no check, no callback, still one enrol call" "0 0 0 1" "$rc $(w3_checks "$t") $(cbs "$t") $(enrols "$t")"
t="$(rsite)"; rc="$(run_ep "$t" $ORG $W3)"
check "enrol, manual redeploy with web3 on: exit 0, one enrol call" "0 1" "$rc $(enrols "$t")"
# 13e. Web3 off, unset or false: never.
t="$(new_site)"; touch "$t/w3_ok"; rc="$(run_ep "$t" $ORG $CB)"
check "enrol, web3 unset, fresh: no enrol call" "0 0" "$rc $(enrols "$t")"
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB WEB3_ENABLED=false)"
check "enrol, web3 false, fresh: no enrol call" "0 0" "$rc $(enrols "$t")"
t="$(resumesite)"; rc="$(run_ep "$t" $ORG)"
check "enrol, web3 unset, resume: no enrol call" "0 0" "$rc $(enrols "$t")"
t="$(rsite)"; rc="$(run_ep "$t" $ORG $CB)"
check "enrol, web3 unset, redeploy: no enrol call" "0 0" "$rc $(enrols "$t")"
t="$(rsite)"; rc="$(run_ep "$t" $ORG $CB WEB3_ENABLED=false)"
check "enrol, web3 false, redeploy: no enrol call" "0 0" "$rc $(enrols "$t")"
# 13f. A redeploy whose localnodes_web3 enable failed never asks: the command does not exist there.
t="$(rsite)"; touch "$t/w3_ok"; rc="$(run_ep "$t" $ORG $CB $W3 FAIL_EN_W3=1)"
check "enrol, redeploy whose enable fails: exit 0, no enrol call" "0 0" "$rc $(enrols "$t")"
t="$(rsite)"; rc="$(run_ep "$t" $ORG $W3 FAIL_EN_W3=1)"
check "enrol, manual redeploy whose enable fails: exit 0, no enrol call" "0 0" "$rc $(enrols "$t")"
# 13g. A failing step changes nothing but one warning line: exit status, callbacks and marker
#      are those of the same run without the failure.
t="$(new_site)"; touch "$t/w3_ok"; rc="$(run_ep "$t" $ORG $CB $W3)"; base_fresh="$(outcome "$t" "$rc")"
t="$(new_site)"; touch "$t/w3_ok"; rc="$(run_ep "$t" $ORG $CB $W3 FAIL_ENROL=1)"
check "enrol fails, fresh practice: same exit, callbacks and marker as without" "$base_fresh" "$(outcome "$t" "$rc")"
check "enrol fails, fresh practice: asked once, warning line printed, run completes" "1 yes yes" "$(enrols "$t") $(has "$t/out" "$ENROL_WARN") $(has "$t/out" "=== FRESH INSTALL COMPLETE ===")"
check "enrol fails, fresh practice: the ready callback still carries the address" "\"$W3ADDR\"" "$(cb_get "$t" 2 relayer_address)"
t="$(new_site)"; rc="$(run_ep "$t" $ORG $W3 FAIL_ENROL=1)"
check "enrol fails, fresh manual run: exit 0, marker written, warning printed" "0 yes yes" "$rc $([ -s "$t/state/localnodes.install_complete" ] && echo yes || echo no) $(has "$t/out" "$ENROL_WARN")"
t="$(resumesite)"; rc="$(run_ep "$t" $ORG $W3 FAIL_ENROL=1)"
check "enrol fails, resume: exit 0, marker written, warning printed" "0 yes yes" "$rc $([ -s "$t/state/localnodes.install_complete" ] && echo yes || echo no) $(has "$t/out" "$ENROL_WARN")"
t="$(rsite)"; touch "$t/w3_ok"; rc="$(run_ep "$t" $ORG $CB $W3)"; base_redeploy="$(outcome "$t" "$rc")"
t="$(rsite)"; touch "$t/w3_ok"; rc="$(run_ep "$t" $ORG $CB $W3 FAIL_ENROL=1)"
check "enrol fails, redeploy: same exit, callbacks and marker as without" "$base_redeploy" "$(outcome "$t" "$rc")"
check "enrol fails, redeploy: asked once, warning printed, EXISTING INSTALL READY" "1 yes yes" "$(enrols "$t") $(has "$t/out" "$ENROL_WARN") $(has "$t/out" "=== EXISTING INSTALL READY ===")"
# 13h. The entrypoint's own words: the helper writes no configuration (CLAUDE.md).
check "enrol: the helper is the only new drush call and sets no configuration" "1 0" "$(grep -c 'DRUSH localnodes-web3:enrol' "$ENTRYPOINT") $(grep -c 'config:set' "$ENTRYPOINT")"

# 14. A redeploy turns on the modules our installed modules newly require. On the published
#     image a redeploy ran `drush en localnodes_web3` and the demo module; both were already on,
#     so nothing was installed (drush still printed "has been installed"), and the group set-up
#     and decisions pages answered "not found". The start must name the modules that are off.
reqsite() {  # reqsite -> a redeploy fixture whose platform now requires three modules that are off
  local t; t="$(rsite)"
  printf '%s\n' localnodes_platform localnodes_web3 localnodes_demo > "$t/mods_on"
  printf '%s\n' localnodes_group_setup localnodes_consensus localnodes_proposal_feed localnodes_platform > "$t/mods_req"
  echo "$t"
}
on3() {  # on3 DIR -> how many of the three modules are on
  grep -cxE 'localnodes_group_setup|localnodes_consensus|localnodes_proposal_feed' "$1/mods_on"
}
REQ_FAIL_LINE="ERROR: modules this site's own modules require are still off after this start"
t="$(reqsite)"; rc="$(run_ep "$t" $ORG)"
check "required modules, manual redeploy: exit 0, ready, all three on, no failure line" "0 yes 3 no" "$rc $(has "$t/out" "=== EXISTING INSTALL READY ===") $(on3 "$t") $(has "$t/out" "$REQ_FAIL_LINE")"
check "required modules: named to drush in one call, after updatedb" "1 yes" \
  "$(grep -cx 'drush en localnodes_consensus localnodes_group_setup localnodes_proposal_feed -y' "$t/seq") $(before "$t" "drush updatedb" "drush en localnodes_consensus")"
check "required modules: the module list is read again after turning them on" 2 "$(grep -c '^drush php:eval .*extension.list.module' "$t/seq")"
t="$(reqsite)"; touch "$t/w3_ok"; rc="$(run_ep "$t" $ORG $CB WEB3_ENABLED=true)"
check "required modules, practice redeploy: all three on, before the readiness check, ready sent" "0 3 yes ready" "$rc $(on3 "$t") $(before "$t" "drush en localnodes_consensus" "drush localnodes-web3:check") $(cb_statuses "$t")"
# Nothing to turn on: one read, no extra drush en.
t="$(reqsite)"; printf '%s\n' localnodes_group_setup localnodes_consensus localnodes_proposal_feed >> "$t/mods_on"
rc="$(run_ep "$t" $ORG)"
check "required modules all on: exit 0, one read, no extra en" "0 1 0" "$rc $(grep -c '^drush php:eval .*extension.list.module' "$t/seq") $(grep -c '^drush en localnodes_consensus' "$t/seq")"
# One stays off: one loud line naming it, the site still starts, no callback for it.
t="$(reqsite)"; rc="$(run_ep "$t" $ORG $CB FAIL_EN_REQ=localnodes_consensus)"
check "required module stays off: exit 0, apache started, the line names it, ready still sent" "0 yes yes ready" \
  "$rc $(has "$t/out" "APACHE STARTED") $(has "$t/out" "$REQ_FAIL_LINE: localnodes_consensus.") $(cb_statuses "$t")"
# The read fails, or answers something that is not module names: one line, nothing named to drush, the site starts.
t="$(reqsite)"; rc="$(run_ep "$t" $ORG FAIL_REQ_READ=1)"
check "required-module read fails: exit 0, apache started, says so, nothing turned on" "0 yes yes 0" "$rc $(has "$t/out" "APACHE STARTED") $(has "$t/out" "ERROR: could not read which modules this site's own modules require") $(on3 "$t")"
t="$(reqsite)"; rc="$(run_ep "$t" $ORG 'REQ_READ_OUT=Deprecated: x; rm -rf')"
check "required-module read answers other words: exit 0, says so, no drush en with them" "0 yes 0" "$rc $(has "$t/out" "ERROR: could not read which modules this site's own modules require") $(grep -c '^drush en Deprecated' "$t/seq")"
# A drush that hangs is ended at its time limit: one line, the site still starts.
t="$(reqsite)"; rc="$(run_ep "$t" $ORG HANG_EN_REQ=localnodes_consensus REQUIRED_EN_TIMEOUT=2)"
check "required-module enable hangs: ended, exit 0, apache started, the lines name the modules" "0 yes yes yes" \
  "$rc $(has "$t/out" "APACHE STARTED") $(has "$t/out" "ERROR: turning on the required modules did not finish (exit 124): localnodes_consensus localnodes_group_setup localnodes_proposal_feed.") $(has "$t/out" "$REQ_FAIL_LINE: localnodes_consensus localnodes_group_setup localnodes_proposal_feed.")"
t="$(reqsite)"; rc="$(run_ep "$t" $ORG HANG_REQ_READ=1 REQUIRED_READ_TIMEOUT=2)"
check "required-module read hangs: ended, exit 0, apache started, says so" "0 yes yes" "$rc $(has "$t/out" "APACHE STARTED") $(has "$t/out" "ERROR: could not read which modules this site's own modules require")"
# The read back fails: the line still names what was turned on.
t="$(reqsite)"; rc="$(run_ep "$t" $ORG FAIL_REQ_READBACK=1)"
check "required-module read back fails: exit 0, the line names the modules" "0 yes" "$rc $(has "$t/out" "ERROR: could not read the module list back after turning on: localnodes_consensus localnodes_group_setup localnodes_proposal_feed.")"
# 15. A fresh install applies the meetup recipe through one helper. The helper turns the recipe's
#     own modules on with an ordinary drush en (a recipe's own install skips a module's config
#     entities and optional config), reads them back, runs drush recipe for the config actions,
#     and marks the step only after all of that. A redeploy never applies a recipe.
RECIPE_FILE="$ROOT/recipes/localnodes_meetup/recipe.yml"
recipe_list() { awk '/^install:/{f=1;next} f&&/^[^ ]/{f=0} f&&/^  - /{printf "%s%s",(n++?" ":""),substr($0,5)} END{print ""}' "$1"; }   # the install list, in file order
RECIPE_EN="drush en $(recipe_list "$RECIPE_FILE") -y"
recipe_runs() { grep -c '^drush recipe ' "$1/seq" 2>/dev/null || true; }                                                          # recipe_runs DIR
recipe_order() {  # recipe_order DIR: yes if platform en < the recipe's en < drush recipe < step marker < first cache rebuild
  local a b c d e
  a="$(line_of "$1" 'drush en localnodes_platform -y')"; b="$(line_of "$1" "$RECIPE_EN")"; c="$(line_of "$1" "drush recipe $ROOT/recipes/localnodes_meetup")"
  d="$(line_of "$1" 'drush state:set localnodes.install_step.recipe_localnodes_meetup ')"; e="$(line_of "$1" 'drush cr')"
  [ -n "$a" ] && [ -n "$b" ] && [ -n "$c" ] && [ -n "$d" ] && [ -n "$e" ] && [ "$a" -lt "$b" ] && [ "$b" -lt "$c" ] && [ "$c" -lt "$d" ] && [ "$d" -lt "$e" ] && echo yes || echo no
}
# 15a, 15b. Fresh install: the steps in order, the recipe applied once, the step marked.
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB)"
check "recipe fresh: exit 0, install complete" "0 yes" "$rc $(has "$t/out" "=== FRESH INSTALL COMPLETE ===")"
check "recipe fresh: platform en, recipe modules en, drush recipe, step marker, first cache rebuild (in that order)" yes "$(recipe_order "$t")"
check "recipe fresh: the recipe runs once, the step is marked, the helper said so" "1 yes yes" "$(recipe_runs "$t") $(marked "$t" recipe_localnodes_meetup) $(has "$t/out" "Applying recipe localnodes_meetup...")"
check "recipe fresh: the modules are named in one drush en, the list is read back once" "1 1" "$(grep -cxF "$RECIPE_EN" "$t/seq") $(grep -c '^drush php:eval .*RECIPE_MODULES' "$t/seq")"
# 15c. A resume with the step already done: no second recipe run, and it says why.
t="$(new_site)"; touch "$t/installed"; echo 18 > "$t/nodes"; printf '%s' now > "$t/state/localnodes.install_step.recipe_localnodes_meetup"
rc="$(run_ep "$t" $ORG $CB)"
check "recipe resume, step done: exit 0, no drush recipe, no module enable for it, skip line printed" "0 0 0 yes" "$rc $(recipe_runs "$t") $(grep -cxF "$RECIPE_EN" "$t/seq") $(has "$t/out" "Recipe localnodes_meetup already applied; skipping.")"
# 15d. drush recipe fails: the closed reason, the step marker unset, no install marker.
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB FAIL_RECIPE=1)"
check "recipe fails: stops, one failed callback with platform_enable_failed" "yes 1 \"platform_enable_failed\"" "$(nonzero "$rc") $(failed_count "$t") $(cb_get "$t" 1 reason)"
check "recipe fails: step marker unset, no install marker, no page types" "no no 0" "$(marked "$t" recipe_localnodes_meetup) $([ -s "$t/state/localnodes.install_complete" ] && echo yes || echo no) $(calls "$t" "localnodes:topic-types")"
# 15e. A listed module is not on after the enable: the same reason, drush recipe never runs.
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB STUB_RECIPE_NOT_ON=1)"
check "recipe module not on: stops, platform_enable_failed, no drush recipe, step marker unset" "yes \"platform_enable_failed\" 0 no" "$(nonzero "$rc") $(cb_get "$t" 1 reason) $(recipe_runs "$t") $(marked "$t" recipe_localnodes_meetup)"
check "recipe module not on: the line names the module" yes "$(has "$t/out" "ERROR: recipe localnodes_meetup: modules not on after enabling: social_content_report")"
# 15f. The list read answers something that is not module names: nothing is named to drush en.
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB STUB_RECIPE_BAD_LIST=1)"
check "recipe bad list: stops, no second drush en, no drush recipe, says so" "yes 0 0 yes" "$(nonzero "$rc") $(grep -cxF "$RECIPE_EN" "$t/seq") $(recipe_runs "$t") $(has "$t/out" "ERROR: the module list of recipe localnodes_meetup could not be read.")"
check "recipe bad list: nothing of the bad answer reached drush" 0 "$(grep -c 'bad' "$t/seq")"
# 15g. A redeploy never applies a recipe.
t="$(new_site)"; touch "$t/installed"; echo 18 > "$t/nodes"; echo x > "$t/state/localnodes.install_complete"
rc="$(run_ep "$t" $ORG $CB)"
check "recipe redeploy: ready, no drush recipe, no recipe step marker" "0 yes 0 no" "$rc $(has "$t/out" "=== EXISTING INSTALL READY ===") $(recipe_runs "$t") $(marked "$t" recipe_localnodes_meetup)"
check "recipe: the entrypoint sets no configuration itself" "0 0" "$(grep -c 'config:set' "$ENTRYPOINT") $(grep -cE '\$DRUSH (config:import|cim|deploy)' "$ENTRYPOINT")"

# 16. A fresh install with WEB3_ENABLED=true turns the practice stack on through the practice-fund
#     recipe: the same helper, run after the meetup recipe, inside the web3 branch only. The helper
#     enables localnodes_web3 with an ordinary drush en, reads it back, runs drush recipe, and marks
#     the step. A stop at any of these reports web3_enable_failed with the step unmarked. Web3 off,
#     unset or false gets no practice step, and a redeploy applies no recipe.
PRACTICE_STEP=recipe_localnodes_practice_fund
practice_order() {  # practice_order DIR: yes if meetup recipe < web3 en < practice drush recipe < practice step marker
  local m e r k
  m="$(line_of "$1" "drush recipe $ROOT/recipes/localnodes_meetup")"; e="$(line_of "$1" 'drush en localnodes_web3 -y')"
  r="$(line_of "$1" "drush recipe $ROOT/recipes/localnodes_practice_fund")"; k="$(line_of "$1" "drush state:set localnodes.install_step.$PRACTICE_STEP ")"
  [ -n "$m" ] && [ -n "$e" ] && [ -n "$r" ] && [ -n "$k" ] && [ "$m" -lt "$e" ] && [ "$e" -lt "$r" ] && [ "$r" -lt "$k" ] && echo yes || echo no
}
practice_lines() { grep -c 'localnodes_practice_fund' "$1/seq" 2>/dev/null || true; }   # practice_lines DIR
# 16a. Fresh practice install: the steps in order, the recipe applied once, the step marked.
t="$(new_site)"; touch "$t/w3_ok"; rc="$(run_ep "$t" $ORG $CB $W3)"
check "practice recipe fresh: exit 0, ready sent, install complete" "0 creating_user,ready yes" "$rc $(cb_statuses "$t") $(has "$t/out" "=== FRESH INSTALL COMPLETE ===")"
check "practice recipe fresh: meetup recipe, web3 en, practice drush recipe, step marker (in that order)" yes "$(practice_order "$t")"
check "practice recipe fresh: web3 enabled once, practice recipe run once, step marked, helper said so" "1 yes yes" "$(enabled "$t" localnodes_web3) $(marked "$t" $PRACTICE_STEP) $(has "$t/out" "Applying recipe localnodes_practice_fund...")"
check "practice recipe fresh: the meetup recipe ran once as well, so two recipe runs in all" 2 "$(recipe_runs "$t")"
# 16b. The web3 enable fails: web3_enable_failed, the step unmarked, no practice recipe run.
t="$(new_site)"; touch "$t/w3_ok"; rc="$(run_ep "$t" $ORG $CB $W3 FAIL_EN_W3=1)"
check "practice recipe, web3 enable fails: stops, web3_enable_failed, step unmarked, no practice drush recipe" "yes \"web3_enable_failed\" no 0" "$(nonzero "$rc") $(cb_get "$t" "$(cbs "$t")" reason) $(marked "$t" $PRACTICE_STEP) $(grep -c "^drush recipe $ROOT/recipes/localnodes_practice_fund" "$t/seq")"
check "practice recipe, web3 enable fails: no install marker, no check, no ready" "no 0 0" "$([ -s "$t/state/localnodes.install_complete" ] && echo yes || echo no) $(w3_checks "$t") $(grep -c '"status":"ready"' "$t/callbacks")"
# 16c. drush recipe fails for the practice recipe only: web3_enable_failed, meetup step kept, practice step unmarked.
t="$(new_site)"; touch "$t/w3_ok"; rc="$(run_ep "$t" $ORG $CB $W3 FAIL_RECIPE_NAME=localnodes_practice_fund)"
check "practice recipe fails: stops, web3_enable_failed, meetup step marked, practice step unmarked" "yes \"web3_enable_failed\" yes no" "$(nonzero "$rc") $(cb_get "$t" "$(cbs "$t")" reason) $(marked "$t" recipe_localnodes_meetup) $(marked "$t" $PRACTICE_STEP)"
check "practice recipe fails: no install marker, no check, no ready" "no 0 0" "$([ -s "$t/state/localnodes.install_complete" ] && echo yes || echo no) $(w3_checks "$t") $(grep -c '"status":"ready"' "$t/callbacks")"
# 16d. A resume with both steps already done: no drush recipe line at all, and it says why.
t="$(new_site)"; touch "$t/installed" "$t/w3_ok"; echo 18 > "$t/nodes"
printf now > "$t/state/localnodes.install_step.recipe_localnodes_meetup"; printf now > "$t/state/localnodes.install_step.$PRACTICE_STEP"
rc="$(run_ep "$t" $ORG $CB $W3)"
check "practice recipe resume, both steps done: exit 0, no drush recipe, skip line printed, finished" "0 0 yes yes" "$rc $(recipe_runs "$t") $(has "$t/out" "Recipe localnodes_practice_fund already applied; skipping.") $([ -s "$t/state/localnodes.install_complete" ] && echo yes || echo no)"
# 16e. Web3 off, unset or false: no line of the run names the practice recipe, and the install is otherwise as before.
for W3MODE in off unset false; do
  t="$(new_site)"; touch "$t/w3_ok"
  case "$W3MODE" in
    off)   rc="$(run_ep "$t" $ORG $CB WEB3_ENABLED=)" ;;
    unset) rc="$(run_ep "$t" $ORG $CB)" ;;
    false) rc="$(run_ep "$t" $ORG $CB WEB3_ENABLED=false)" ;;
  esac
  check "practice recipe, web3 $W3MODE: exit 0, complete, one recipe run (the meetup one), no line names the practice recipe, step unmarked" "0 yes 1 0 no" "$rc $(has "$t/out" "=== FRESH INSTALL COMPLETE ===") $(recipe_runs "$t") $(practice_lines "$t") $(marked "$t" $PRACTICE_STEP)"
done
# 16f. A redeploy with web3 on: the module is named once, no recipe runs, no practice step marker.
t="$(rsite)"; touch "$t/w3_ok"; rc="$(run_ep "$t" $ORG $CB $W3)"
check "practice recipe, redeploy with web3 on: exit 0, ready, web3 en once, no drush recipe, no practice line" "0 yes 1 0 0" "$rc $(has "$t/out" "=== EXISTING INSTALL READY ===") $(enabled "$t" localnodes_web3) $(recipe_runs "$t") $(practice_lines "$t")"
t="$(rsite)"; rc="$(run_ep "$t" $ORG $CB $W3 FAIL_EN_W3=1)"
check "practice recipe, redeploy with a failing web3 enable: exit 0, the same warning line, no recipe" "0 yes 0" "$rc $(has "$t/out" "Warning: localnodes_web3 could not be enabled on this redeploy; group funds and decisions are off.") $(recipe_runs "$t")"
# 16g, 16h. The organiser's set-up calls run with direct indexing off (as the demo load and the seed
#     do): the first group's welcome saves a topic, and an embedding quota error in post-request
#     indexing must not end the command non-zero. Every other organiser-path command stays undeferred.
t="$(new_site)"; rc="$(run_ep "$t" $ORG $CB)"
check "organizer-setup path: exit 0, the setup command runs once with direct indexing off, the welcome command not at all" "0 1 0" "$rc $(grep -c '^localnodes:organizer-setup DEFER=1$' "$t/calls") $(calls "$t" "localnodes:organizer-welcome")"
check "organizer-setup path: the command is called once in all, and the page types command is not deferred" "1 0" "$(grep -c '^localnodes:organizer-setup ' "$t/calls") $(grep -c '^localnodes:topic-types DEFER=1$' "$t/calls")"
t="$(new_site)"; rc="$(run_ep "$t" $ORG)"
check "organizer-welcome path: exit 0, the welcome command runs once with direct indexing off, the setup command not at all" "0 1 0" "$rc $(grep -c '^localnodes:organizer-welcome DEFER=1$' "$t/calls") $(calls "$t" "localnodes:organizer-setup")"
check "organizer calls: the entrypoint prefixes both with the deferral" "1 1" "$(grep -c 'LOCALNODES_DEFER_INDEXING=1 \$DRUSH localnodes:organizer-setup$' "$ENTRYPOINT") $(grep -c 'LOCALNODES_DEFER_INDEXING=1 \$DRUSH localnodes:organizer-welcome$' "$ENTRYPOINT")"

# The entrypoint's own words: the step writes no configuration (CLAUDE.md).
check "required modules: no config:set, no config import, no deploy in the entrypoint" "0 0" "$(grep -c 'config:set' "$ENTRYPOINT") $(grep -cE '\$DRUSH (config:import|cim|deploy)' "$ENTRYPOINT")"

echo "passed $PASS, failed $FAIL"
[ "$FAIL" -eq 0 ]
