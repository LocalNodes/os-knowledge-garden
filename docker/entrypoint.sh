#!/bin/bash
set -e

# The site's address, for every drush call: links in mail the worker sends
# (cron, queues) and the provision callback use it. SERVICE_URL_OPENSOCIAL
# (https://community.example.org) comes first; without it, the first domain in
# SERVICE_FQDN_OPENSOCIAL, with https:// when it has no scheme (Coolify can
# list several, comma-separated). localhost only when neither is set.
site_uri() {
  local url="${SERVICE_URL_OPENSOCIAL:-}" fqdn="${SERVICE_FQDN_OPENSOCIAL:-}"
  url="${url%%,*}"; url="${url// /}"
  if [ -n "$url" ]; then
    printf '%s' "${url%/}"; return
  fi
  fqdn="${fqdn%%,*}"; fqdn="${fqdn// /}"
  if [ -n "$fqdn" ]; then
    case "$fqdn" in
      *://*) printf '%s' "${fqdn%/}" ;;
      *) printf 'https://%s' "${fqdn%/}" ;;
    esac
    return
  fi
  printf 'http://localhost'
}
SITE_URI="$(site_uri)"
if [ "$SITE_URI" = "http://localhost" ]; then
  echo "WARNING: SERVICE_URL_OPENSOCIAL is not set, so links in mail the site sends in the background will point to http://localhost. Set it in .env (docs/SELF-HOST.md, step 2)." >&2
fi
DRUSH="${LOCALNODES_DRUSH:-/var/www/html/vendor/bin/drush} -r /var/www/html/html --uri=$SITE_URI"

# --- One private salt shared by web, worker and exec processes ---
if [ "${DRUPAL_HASH_SALT:-}" = "generate-random" ] || [ -z "${DRUPAL_HASH_SALT:-}" ]; then
  mkdir -p /var/www/private
  chown www-data:www-data /var/www/private
  su -s /bin/sh www-data -c 'php /var/www/html/html/sites/default/hash-salt.php'
fi

# --- Wait for services ---
echo "Waiting for MariaDB..."
while ! nc -z "${DB_HOST:-mariadb}" "${DB_PORT:-3306}" 2>/dev/null; do sleep 1; done
echo "MariaDB is available."

echo "Waiting for Solr..."
while ! nc -z "${SOLR_HOST:-solr}" "${SOLR_PORT:-8983}" 2>/dev/null; do sleep 1; done
echo "Solr is available."

echo "Waiting for Qdrant..."
while ! bash -c "echo > /dev/tcp/${QDRANT_HOST:-qdrant}/${QDRANT_PORT:-6333}" 2>/dev/null; do sleep 1; done
echo "Qdrant is available."

# --- Qdrant collection setup ---
# Ensure knowledge_garden collection exists with correct dimensions (3072, the default size of gemini-embedding-2).
# The Qdrant provider defaults to 1536 dims, so we must manage this ourselves.
QDRANT_URL="http://${QDRANT_HOST:-qdrant}:${QDRANT_PORT:-6333}"
QDRANT_COLLECTION_INFO=$(curl -sf "$QDRANT_URL/collections/knowledge_garden" 2>/dev/null || true)

if echo "$QDRANT_COLLECTION_INFO" | grep -q '"size":1536'; then
  echo "WARNING: Qdrant collection has wrong dimensions (1536 vs 3072). Recreating..."
  curl -sf -X DELETE "$QDRANT_URL/collections/knowledge_garden" || true
  QDRANT_COLLECTION_INFO=""
fi

if [ -z "$QDRANT_COLLECTION_INFO" ] || ! echo "$QDRANT_COLLECTION_INFO" | grep -q '"size":3072'; then
  echo "Creating Qdrant collection with 3072 dimensions..."
  curl -sf -X PUT "$QDRANT_URL/collections/knowledge_garden" \
    -H 'Content-Type: application/json' \
    -d '{"vectors":{"size":3072,"distance":"Cosine"}}' || true
fi

# --- Ensure file permissions on mounted volumes ---
chown -R www-data:www-data /var/www/html/html/sites/default/files 2>/dev/null || true
chown -R www-data:www-data /var/www/private 2>/dev/null || true

# --- Install completion marker ---
# A Drupal state key, so it lives in the database and goes with the install.
# It is written only after every post-install step below has run. A database
# that bootstraps but has no marker is an install that stopped part-way (for
# example the container was killed or a step failed): the next start resumes
# the post-install steps instead of taking the redeploy path, which would skip
# them for good and still print READY (staging, 2026-11-06).
# Test: scripts/ops/tests/install-resume.test.sh
INSTALL_MARKER="localnodes.install_complete"
# Reads never guess: if drush cannot answer, the entrypoint stops (non-zero),
# nothing is marked, and the container's restart tries again. A failed read must
# not look like "not done" (re-sending mail) or "empty site" (reloading content).
read_state() {     # read_state KEY: sets STATE_VALUE ('' when the key is unset)
  if ! STATE_VALUE="$($DRUSH state:get "$1")"; then
    echo "ERROR: drush state:get $1 failed; stopping so the container retries."
    exit 1
  fi
}
install_marker_present() {
  read_state "$INSTALL_MARKER"
  [ -n "$STATE_VALUE" ]
}
step_done() {      # step_done NAME: the step finished on an earlier run
  read_state "localnodes.install_step.$1"
  [ -n "$STATE_VALUE" ]
}
mark_step() {      # mark_step NAME
  $DRUSH state:set "localnodes.install_step.$1" "$(date -u +%Y-%m-%dT%H:%M:%SZ)"
}

# --- Recipes ---
# A recipe is a folder with a recipe.yml under RECIPES_DIR (the image's recipes/ folder, as
# LOCALNODES_PACKS_DIR is for demo packs). apply_recipe NAME applies one on a fresh install, once:
#   1. Read the recipe's own install list from its recipe.yml.
#   2. Turn those modules on with an ordinary drush en. A recipe that installs its own modules runs
#      the installer in a mode that skips a module's config entities and optional config, so the
#      modules are turned on here, the normal way, and the recipe is left only the config actions.
#   3. Read the list back: every module must be on, or the step stops.
#   4. drush recipe applies the recipe's config actions.
#   5. Only then the step is marked done. A restart in the middle repeats the whole step.
# The caller keeps FAIL_REASON as it is, so every stop here is one of the sign-up app's known reasons.
# Test: scripts/ops/tests/install-resume.test.sh (section 15)
RECIPES_DIR="${LOCALNODES_RECIPES_DIR:-/var/www/html/recipes}"
RECIPE_LIST_PHP='echo implode(" ", (array) (\Drupal\Component\Serialization\Yaml::decode(file_get_contents(getenv("RECIPE_DIR") . "/recipe.yml"))["install"] ?? []));'
RECIPE_OFF_PHP='$m = \Drupal::moduleHandler(); $off = []; foreach (explode(" ", (string) getenv("RECIPE_MODULES")) as $n) { if ($n !== "" && !$m->moduleExists($n)) { $off[] = $n; } } echo implode(" ", $off);'
apply_recipe() {   # apply_recipe NAME
  local name="$1" mods off
  if step_done "recipe_$name"; then
    echo "Recipe $name already applied; skipping."
    return 0
  fi
  echo "Applying recipe $name..."
  if ! mods="$(RECIPE_DIR="$RECIPES_DIR/$name" $DRUSH php:eval "$RECIPE_LIST_PHP")" || ! [[ "$mods" =~ ^[a-z0-9_\ ]*$ ]]; then
    echo "ERROR: the module list of recipe $name could not be read."
    return 1
  fi
  if [ -n "$mods" ]; then
    # shellcheck disable=SC2086  # one word per module name, checked above
    $DRUSH en $mods -y || return 1
    if ! off="$(RECIPE_MODULES="$mods" $DRUSH php:eval "$RECIPE_OFF_PHP")" || [ -n "$off" ]; then
      echo "ERROR: recipe $name: modules not on after enabling: $off"
      return 1
    fi
  fi
  $DRUSH recipe "$RECIPES_DIR/$name" || return 1
  mark_step "recipe_$name"
}
count_query() {    # count_query LABEL PHP: sets COUNT, or stops the entrypoint
  if ! COUNT="$($DRUSH php:eval "$2")"; then
    echo "ERROR: counting $1 failed; stopping so the container retries (nothing loaded, created or sent)."
    exit 1
  fi
  case "$COUNT" in
    ''|*[!0-9]*)
      echo "ERROR: counting $1 returned '$COUNT', not a number; stopping so the container retries."
      exit 1
      ;;
  esac
}
# Index steps are allowed to fail: an AI quota or a slow Solr must not stop the
# install or the container. Items that did not index stay tracked, and cron
# indexes them later.
soft() {           # soft LABEL CMD...
  local label="$1" rc=0; shift
  "$@" || rc=$?
  [ "$rc" -eq 0 ] && return 0
  echo "WARNING: $label failed (exit $rc); continuing. Unindexed items stay tracked for cron."
}
# Indexes every search index once, under a time bound, so no indexing problem
# (a missing AI key, a provider limit, a slow Solr) keeps the install from
# finishing. timeout ends drush and its batch processes at the bound (exit
# 124); what is not indexed by then stays tracked for the worker loop.
# INSTALL_INDEX_TIMEOUT is in seconds.
index_all() {
  local limit="${INSTALL_INDEX_TIMEOUT:-900}"
  case "$limit" in ''|*[!0-9]*|0) limit=900 ;; esac
  # shellcheck disable=SC2086 # $DRUSH is the command and its options.
  soft "search-api:index" timeout --kill-after=30 "$limit" $DRUSH search-api:index
}

load_demo_content() {
  # The demo content plugins come from the platform's one list
  # (DemoPlugins), the same list drush localnodes-demo:install loads: each
  # demo module's prefixed ids (localnodes_user, boulder_user and so on) in
  # load order, or social_demo's unprefixed ids for any other module.
  echo "Loading demo content for $DEMO_MODULE..."
  DEMO_PLUGINS="$($DRUSH localnodes-demo:plugins "$DEMO_MODULE")"
  if [ -z "$DEMO_PLUGINS" ]; then
    echo "ERROR: no demo content plugins for $DEMO_MODULE; stopping so the container retries."
    exit 1
  fi
  # A pack's content comes from packs/<DEMO_PACK>/; check_demo_pack has
  # already vetted the value before the module was enabled.
  DEMO_PROFILE_OPT=""
  if [ "$DEMO_MODULE" = "localnodes_demo_packs" ]; then DEMO_PROFILE_OPT="--profile=packs/${DEMO_PACK}/"; fi
  # LOCALNODES_DEFER_INDEXING=1 turns off direct (post-request) indexing for
  # this one command (settings.php), so no embedding call runs inside it.
  # Both values are word-split on purpose: one argument per plugin id, and
  # no argument at all when there is no profile option.
  # shellcheck disable=SC2086
  LOCALNODES_DEFER_INDEXING=1 $DRUSH social-demo:add $DEMO_PLUGINS $DEMO_PROFILE_OPT
  mark_step demo_content
}

check_demo_pack() {
  # DEMO_PACK becomes part of a path (packs/<name>/), so it is checked as a
  # plain name before any path is built, and the pack must ship in the image.
  local dir="${LOCALNODES_PACKS_DIR:-/var/www/html/html/modules/custom/localnodes_demo_packs/packs}"
  if [ -z "${DEMO_PACK:-}" ]; then
    echo "ERROR: DEMO_PACK is not set; set it to a directory name under localnodes_demo_packs/packs."
    return 1
  fi
  if ! [[ "$DEMO_PACK" =~ ^[a-z0-9_]+$ ]]; then
    echo "ERROR: DEMO_PACK must be lower-case letters, digits and underscores."
    return 1
  fi
  if [ ! -d "$dir/$DEMO_PACK" ]; then
    echo "ERROR: no pack directory named $DEMO_PACK under $dir."
    return 1
  fi
  echo "Demo pack: $DEMO_PACK"
  return 0
}

# --- Sign-up or manual run: the PROVISION pair must agree (23-43, T-23-201) ---
# PROVISION_ID and PROVISION_CALLBACK_TOKEN decide the run: both set is a sign-up run
# (the organizer is made blocked and handed over after the first payment), both empty is
# a manual run (an active organizer and the welcome mail at install). Exactly one of them
# non-empty is a half-configured container: taken as a manual run it would make an active
# organizer on an unpaid site; taken as a sign-up run it could never be handed over. So
# it stops here, before install-state detection and before any drush call or callback,
# on a fresh install and on a redeploy alike. The line names the variables, never a value.
# Test: scripts/ops/tests/install-resume.test.sh (5n)
if { [ -n "${PROVISION_ID:-}" ] && [ -z "${PROVISION_CALLBACK_TOKEN:-}" ]; } \
  || { [ -z "${PROVISION_ID:-}" ] && [ -n "${PROVISION_CALLBACK_TOKEN:-}" ]; }; then
  echo "ERROR: PROVISION_ID and PROVISION_CALLBACK_TOKEN must both be set (a sign-up run) or both be empty (a manual run); only one is set. Stopping before any install step."
  exit 1
fi

# --- Callbacks to the sign-up app (automated provisioning) ---
# Sent only for a sign-up: PROVISION_CALLBACK_URL, PROVISION_ID, PROVISION_ATTEMPT (a
# number) and PROVISION_CALLBACK_TOKEN must all be set (provision-instance.yml sets them
# from the private manifest). Any other instance skips this silently.
# The token is this sign-up's own HMAC, so a site can speak only for itself. A callback
# carries the provision id, the attempt, a status and the site address, or, for a
# failure, one fixed reason code. Never a sign-in address, a key, an email or free text.
# A callback that cannot be sent is a warning, never a stop: the install goes on.
# The body is built by PHP (always in this image, json_encode escapes everything); the
# values reach it through the environment, never through the code string.
send_callback() {  # send_callback STATUS REASON SITE_URL (REASON and SITE_URL may be empty)
  local status="$1" reason="$2" site_url="$3" body
  [ -n "$PROVISION_CALLBACK_URL" ] && [ -n "$PROVISION_ID" ] && [ -n "$PROVISION_ATTEMPT" ] \
    && [ -n "$PROVISION_CALLBACK_TOKEN" ] || return 0
  case "$PROVISION_ATTEMPT" in
    *[!0-9]*)
      echo "Warning: PROVISION_ATTEMPT is not a number; $status callback not sent."
      return 0
      ;;
  esac
  # A practice site's ready also carries its relayer's public address (RELAYER_ADDRESS, set
  # by web3_ready_check only after the 0x + 40 hex check), so the sign-up app knows where
  # test-network money for the fees goes. Never the key or the token.
  local relayer=""
  [ "$status" = "ready" ] && relayer="${RELAYER_ADDRESS:-}"
  if ! body="$(CB_STATUS="$status" CB_REASON="$reason" CB_SITE_URL="$site_url" CB_RELAYER_ADDRESS="$relayer" php -r '
      $b = ["provision_id" => (string) getenv("PROVISION_ID"), "attempt" => (int) getenv("PROVISION_ATTEMPT"), "status" => (string) getenv("CB_STATUS")];
      if ((string) getenv("CB_REASON") !== "") { $b["reason"] = getenv("CB_REASON"); }
      if ((string) getenv("CB_SITE_URL") !== "") { $b["site_url"] = getenv("CB_SITE_URL"); }
      if ((string) getenv("CB_RELAYER_ADDRESS") !== "") { $b["relayer_address"] = getenv("CB_RELAYER_ADDRESS"); }
      $b["source"] = "site";
      echo json_encode($b, JSON_UNESCAPED_SLASHES);')"; then
    echo "Warning: $status callback not built (non-fatal)"
    return 0
  fi
  # -o /dev/null: the sign-up app's answer is not logged, whatever it says.
  curl -sf --max-time 15 -o /dev/null -X POST "$PROVISION_CALLBACK_URL/api/provision-callback" \
    -H "Content-Type: application/json" \
    -H "Authorization: Bearer $PROVISION_CALLBACK_TOKEN" \
    -d "$body" \
    || echo "Warning: $status callback failed (non-fatal)"
}
provision_callback() {  # provision_callback STATUS: a progress callback with the site address
  send_callback "$1" "" "$SITE_URI"
}
fail_callback() {       # fail_callback REASON: status failed and a fixed code, nothing else
  send_callback "failed" "$1" ""
}

# --- One failed callback when a fresh install or a resume run dies ---
# FAIL_REASON is set to the code of the step about to run and put back to install_failed
# after it. RUN_KIND is set where the script decides the path: fresh, resume or redeploy.
# On a non-zero exit the trap sends ONE failed callback with the current code, only for
# fresh and resume runs, and only while "ready" has not gone out (READY_SENT; a stop after
# ready, such as the closing cache clear, must not mark a finished site as failed). A
# redeploy's trap sends none: its site is already live (its one explicit failed is the
# practice-site case in the ready re-send below). A stop before the path is decided (a state
# read failing right at start-up) sends none either. The exit status is kept. The sign-up
# app treats a failed from the site as provisional; a later ready for the same attempt wins.
# Codes: install_failed (any other step), db_not_empty, platform_enable_failed,
# organizer_failed, web3_enable_failed and web3_check_failed (practice sites only).
# The code is a fixed word: no step output, key or address ever goes in it.
# Test: scripts/ops/tests/install-resume.test.sh
FAIL_REASON=install_failed
RUN_KIND=""
READY_SENT=false
RELAYER_ADDRESS=""
REDEPLOY_W3_EN_FAILED=false
on_exit() {
  local rc=$?
  trap - EXIT
  if [ "$rc" -ne 0 ] && [ "$READY_SENT" != "true" ]; then
    case "$RUN_KIND" in
      fresh|resume) fail_callback "$FAIL_REASON" ;;
    esac
  fi
  exit "$rc"
}
trap on_exit EXIT

# --- Practice sites: prove group funds and decisions work before "ready" ---
# web3_ready_check: runs `drush localnodes-web3:check` until it passes, for about two minutes
# (WEB3_CHECK_TRIES tries, WEB3_CHECK_WAIT seconds apart), because the relayer container has
# no depends_on and may still be starting. The check needs the eight web3 modules on, the
# Ethereum Sepolia network on, the relayer configured with an address, and its Sepolia
# balance readable (zero is fine). On success it sets RELAYER_ADDRESS, after checking it is
# 0x + 40 hex, and returns 0; otherwise it returns 1 with RELAYER_ADDRESS empty. The command
# prints fixed words (stderr) and the public address (stdout) only. Only sign-up sites with
# WEB3_ENABLED=true run it (the callers check), so manual, staging and demo runs are untouched.
web3_ready_check() {
  local tries="${WEB3_CHECK_TRIES:-8}" wait="${WEB3_CHECK_WAIT:-15}" n=1 out
  RELAYER_ADDRESS=""
  while :; do
    if out="$($DRUSH localnodes-web3:check)" && [[ "$out" =~ ^0x[0-9a-fA-F]{40}$ ]]; then
      RELAYER_ADDRESS="$out"
      echo "Group funds and decisions are working (relayer $RELAYER_ADDRESS)."
      return 0
    fi
    if [ "$n" -ge "$tries" ]; then
      echo "Group funds and decisions are not working after $n tries."
      return 1
    fi
    n=$((n + 1))
    sleep "$wait"
  done
}

# --- Redeploy: turn on the modules this site's own modules now require ---
# A new release can make one of our modules require a module the site does not have yet.
# Naming the already-installed module to drush (`drush en localnodes_web3`) does not install
# it: core skips a module that is already on before it looks at requirements, though drush
# prints "has been installed" for each one (patches/issues/drush-enable-reports-dependencies-not-installed.md).
# So the redeploy asks the site which modules are off but required by a module of ours that is
# on (under modules/custom, requirements followed through, from the site's own module list,
# not a kept list), names exactly those to drush so core installs them in its own order, and
# reads the list again. Their config/install is applied by that install; nothing else is set.
# Nothing here stops the start: a read that fails, or a module still off, is one loud ERROR
# line and the site comes up (the pages needing that module answer "not found" until a later
# start turns it on). It sends no callback. Each drush call has a time limit (REQUIRED_READ_TIMEOUT,
# default 120 s; REQUIRED_EN_TIMEOUT, default 600 s), so a drush that hangs is ended and logged.
# Test: scripts/ops/tests/install-resume.test.sh (section 14)
REQUIRED_OFF_PHP='$all = \Drupal::service("extension.list.module")->getList(); $on = \Drupal::moduleHandler()->getModuleList(); $off = []; foreach (array_keys($on) as $name) { if (!isset($all[$name]) || strpos($all[$name]->getPath(), "modules/custom/") !== 0) { continue; } foreach (array_keys($all[$name]->requires ?? []) as $dep) { if (!isset($on[$dep])) { $off[$dep] = $dep; } } } ksort($off); echo implode(" ", $off), "\n";'
REQUIRED_OFF=""
required_modules_off() {  # sets REQUIRED_OFF to the names, space-separated; returns 1 when unreadable
  local out
  REQUIRED_OFF=""
  out="$(timeout --kill-after=10 "${REQUIRED_READ_TIMEOUT:-120}" $DRUSH php:eval "$REQUIRED_OFF_PHP")" || return 1
  [[ "$out" =~ ^[a-z0-9_\ ]*$ ]] || return 1
  REQUIRED_OFF="$out"
}
turn_on_required_modules() {
  local wanted
  if ! required_modules_off; then
    echo "ERROR: could not read which modules this site's own modules require; none were turned on by this start."
    return 0
  fi
  if [ -z "$REQUIRED_OFF" ]; then
    echo "Every module this site's own modules require is on."
    return 0
  fi
  wanted="$REQUIRED_OFF"
  echo "Turning on modules this site's own modules now require: $wanted"
  # shellcheck disable=SC2086  # one word per module name, checked above
  timeout --kill-after=30 "${REQUIRED_EN_TIMEOUT:-600}" $DRUSH en $wanted -y \
    || echo "ERROR: turning on the required modules did not finish (exit $?): $wanted."
  if ! required_modules_off; then
    echo "ERROR: could not read the module list back after turning on: $wanted."
  elif [ -n "$REQUIRED_OFF" ]; then
    echo "ERROR: modules this site's own modules require are still off after this start: $REQUIRED_OFF."
  else
    echo "Required modules are on."
  fi
  return 0
}

# --- Enrol the site with its fee service (45-05, D-23) ---
# web3_enrol: runs `drush localnodes-web3:enrol` once, on every start with WEB3_ENABLED=true
# (fresh, resume and redeploy). The site tells its fee service which site it is; the site's id
# exists only after site:install, so nothing can be placed on the service beforehand. It is
# non-fatal on purpose: it writes no configuration, never gates the install marker or the ready
# callback, and a failure is one warning line (cron tries again). The drush step prints fixed
# sentences only (never a token, address or site id) and exits 0 for every soft outcome.
web3_enrol() {
  [ "${WEB3_ENABLED:-false}" = "true" ] || return 0
  $DRUSH localnodes-web3:enrol || echo "Warning: the fee service enrolment step did not finish; cron will try again."
}

# Every step after site:install. Each one is safe to run again on resume.
run_post_install() {
  # Enable LocalNodes platform (AI config, block placement, Solr/Qdrant overrides)
  echo "Enabling localnodes_platform..."
  FAIL_REASON=platform_enable_failed
  $DRUSH en localnodes_platform -y
  apply_recipe localnodes_meetup
  FAIL_REASON=install_failed

  # Optional OpenRouter AI (the organizer's own key, ONB-07). Off unless AI_PROVIDER is
  # exactly "openrouter". Enabled here, before page types, demo content and indexing, so
  # the site's AI provider is fixed before anything is saved or embedded. The module's
  # install hook does the AI configuration; this only turns it on (D-21).
  if [ "${AI_PROVIDER:-}" = "openrouter" ]; then
    echo "Enabling localnodes_openrouter..."
    $DRUSH en localnodes_openrouter -y
  fi

  # NOTE: We deliberately do NOT run `drush deploy`/`config:import` here.
  # This is a distribution: all platform config lives in module config/install
  # (applied by `drush en localnodes_platform` above) plus Open Social's profile.
  # config/sync was exported from a different site instance, so its site UUID
  # and per-entity UUIDs never match a fresh `site:install`, and cim aborts with
  # "Site UUID ... does not match" + "Entities exist ... must be deleted".
  # A cache rebuild is all that's needed after module enablement.
  echo "Rebuilding caches..."
  $DRUSH cr

  # Page types the organizer confirmed at sign-up (LOCALNODES_TOPIC_TYPES). Drupal does the
  # work and the command is safe to run again, so a resume just repeats it. It prints fixed
  # sentences only. A non-zero exit stops the install here (set -e); the container retries.
  echo "Creating the community's page types..."
  $DRUSH localnodes:topic-types

  # Optional Web3 stack (SIWE login, Safe smart accounts, group treasuries).
  # Off by default; set WEB3_ENABLED=true to enable on this instance.
  if [ "${WEB3_ENABLED:-false}" = "true" ]; then
    echo "Enabling localnodes_web3..."
    FAIL_REASON=web3_enable_failed
    # The practice-fund recipe: the helper turns localnodes_web3 on with an ordinary drush en
    # (so its network entities install), reads it back, then applies the recipe and marks the step.
    # A restart after the step finished skips the whole helper, so the module is named to drush
    # again here, as every start did before the recipe; enabling a module that is on changes nothing.
    if step_done recipe_localnodes_practice_fund; then
      $DRUSH en localnodes_web3 -y
    fi
    apply_recipe localnodes_practice_fund
    FAIL_REASON=install_failed
  fi

  # Enable the demo module DEMO_MODULE names. Unset, empty or none is a blank site.
  DEMO_MODULE="${DEMO_MODULE:-none}"

  if [ "$DEMO_MODULE" != "none" ]; then
    echo "Enabling demo module: $DEMO_MODULE..."
    if [ "$DEMO_MODULE" = "localnodes_demo_packs" ]; then check_demo_pack || exit 1; fi
    $DRUSH en "$DEMO_MODULE" -y

    # Demo content loads once. demo_content_started is marked before the load
    # and demo_content after it, so a load that stopped part-way is told apart
    # from a site installed before these markers (content, no markers).
    if step_done demo_content; then
      echo "Demo content already loaded; skipping."
    else
      count_query "nodes" 'echo \Drupal::entityQuery("node")->accessCheck(FALSE)->count()->execute();'
      if step_done demo_content_started; then
        echo "WARNING: an earlier demo content load started but did not finish ($COUNT nodes exist). Loading again; social-demo:add skips every entity whose UUID already exists."
        load_demo_content
      elif [ "$COUNT" -gt 0 ]; then
        echo "Demo content: $COUNT nodes from an install made before the step markers; adopting it as loaded."
        mark_step demo_content
      else
        mark_step demo_content_started
        load_demo_content
      fi
    fi
    # social_demo mutes every status message while it is enabled (its
    # Messenger). Once the pack is in, the loader and social_demo go; the
    # content stays. A resumed install passes here again after re-enabling.
    if [ "$DEMO_MODULE" = "localnodes_demo_packs" ]; then
      $DRUSH pm:uninstall localnodes_demo_packs social_demo -y
    fi
  else
    echo "DEMO_MODULE=none — skipping demo content"
  fi

  # Index Solr (and the vector indexes). Non-fatal and time-bound: see index_all().
  echo "Indexing content in Solr..."
  index_all

  # Vector indexing is left to the worker loop forked below: the old 3x install-time cron passes mostly indexed nothing (ultimate_cron runs search_api_cron every 15 min).

  # --- Organizer account (and, on a manual run, the welcome mail) ---
  # When ORGANIZER_EMAIL is set, Drupal creates the organizer's admin account and the first
  # group from inside the site. This script only triggers it: it makes no sign-in address and
  # sends no mail, and nothing here names the organizer's address.
  # - Sign-up run (PROVISION_ID and PROVISION_CALLBACK_TOKEN set; 23-35, Tom's billing rule
  #   B-1): the organizer-setup command makes the account BLOCKED and sends no mail. The
  #   sign-up app charges the saved card when it hears "ready" and then calls the site's
  #   POST /localnodes/activate, which unblocks the account and sends the welcome mail. An
  #   unpaid site never has a usable organizer login. The command's step marker
  #   (organizer_setup) is what a resume skips on.
  # - Manual run (no callback variables): localnodes:organizer-welcome, as before (23-04):
  #   an active account and the welcome mail at install. Its marker (organizer_mail_sent)
  #   is what a resume skips on.
  # Either command skips what it already did, so a run that stopped part-way retries.
  if [ -n "$ORGANIZER_EMAIL" ]; then
    ORGANIZER_DONE=true
    SIGNUP_RUN=false
    if [ -n "${PROVISION_ID:-}" ] && [ -n "${PROVISION_CALLBACK_TOKEN:-}" ]; then
      SIGNUP_RUN=true
    fi
    if [ "$SIGNUP_RUN" = "true" ]; then
      if step_done organizer_setup; then
        echo "Organizer account already set up; skipping."
      else
        provision_callback "creating_user"
        # A non-zero exit stops the install (set -e): the container retries. Direct indexing is
        # off for this command, as for the demo load, because it now saves a topic in the first
        # group; the worker loop indexes it.
        FAIL_REASON=organizer_failed
        LOCALNODES_DEFER_INDEXING=1 $DRUSH localnodes:organizer-setup
        FAIL_REASON=install_failed
        echo "Organizer account ready; the welcome mail goes out after the first payment."
      fi
    elif step_done organizer_mail_sent; then
      echo "Organizer already provisioned and emailed; skipping."
    else
      provision_callback "creating_user"
      # A non-zero exit stops the install (set -e): the container retries, and the
      # command skips what it already did. Direct indexing is off for this command, as for
      # the demo load, because it now saves a topic in the first group; the worker loop
      # indexes it.
      FAIL_REASON=organizer_failed
      LOCALNODES_DEFER_INDEXING=1 $DRUSH localnodes:organizer-welcome
      FAIL_REASON=install_failed
      echo "Organizer provisioning complete."
    fi

    # The community's texts from sign-up (LOCALNODES_COMMUNITY_SEED, 23-34): the tagline and
    # About page, the first group's description, the assistant's context and a draft welcome
    # post. They need the organizer's account and the first group, which the step above makes
    # (organizer-setup or organizer-welcome; a blocked account is fine), so this runs after it,
    # outside both "already done" skips, also on a resume where that step had finished. The
    # command keeps its own marker (community_seed): a second run changes nothing, so an
    # organizer's edits are never put back. It needs no sign-in by the organizer, and it prints
    # fixed sentences only, never the value or a text. No closed reason code fits this step, as
    # with topic-types, so a failure reports install_failed; set -e stops the install and the
    # container retries. Direct indexing is off for this one command (as for the demo load): it
    # saves content, and an embedding quota error in search_api's post-request indexing would
    # otherwise end the command non-zero after the work is done. The worker loop indexes it.
    echo "Applying the community's texts..."
    FAIL_REASON=install_failed
    LOCALNODES_DEFER_INDEXING=1 $DRUSH localnodes:seed-community
    FAIL_REASON=install_failed
  fi

  # A practice sign-up site proves its group funds and decisions work before the install
  # marker and before ready. A failure stops the install here (set -e) with
  # web3_check_failed, the marker unwritten, so a restart takes the resume path and checks
  # again: a half-on site never reports ready.
  if [ "${WEB3_ENABLED:-false}" = "true" ] && [ "${ORGANIZER_DONE:-false}" = "true" ] && [ "${SIGNUP_RUN:-false}" = "true" ]; then
    FAIL_REASON=web3_check_failed
    web3_ready_check
    FAIL_REASON=install_failed
  fi

  # Enrol with the fee service after the check above, outside the sign-up-only gates, so fresh
  # and resume both run it; never fatal (web3_enrol).
  web3_enrol

  $DRUSH state:set "$INSTALL_MARKER" "$(date -u +%Y-%m-%dT%H:%M:%SZ)"
  # "ready" goes out only now, with the install marker written, and on a resume too (the
  # first one may never have arrived). It carries the site address and nothing secret. The
  # sign-up app charges the saved card on it and calls /localnodes/activate after the payment
  # (23-35, B-1); a site never sends complete (the sign-up app writes that itself). A manual
  # run sends nothing (it has no callback variables).
  if [ "${ORGANIZER_DONE:-false}" = "true" ] && [ "${SIGNUP_RUN:-false}" = "true" ]; then
    provision_callback "ready"
    READY_SENT=true
  fi
  echo "=== FRESH INSTALL COMPLETE ==="
}

# --- Detect install state ---
# Use drush bootstrap check instead of raw MySQL query (more reliable, avoids spurious reinstall on DB connection issues)
INSTALLED=false
if $DRUSH status --field=bootstrap 2>/dev/null | grep -q 'Successful'; then
  INSTALLED=true
fi

if [ "$INSTALLED" = false ]; then
  RUN_KIND=fresh
  # Drupal did not bootstrap. That alone is not proof of an empty database: a
  # DB hiccup, a bad setting or a PHP fatal would otherwise run site:install
  # over a live site and wipe it. Install only on positive evidence that the
  # database is EMPTY (no tables at all: a damaged site may have lost `users`
  # but still hold node or config tables, which site:install would drop); if
  # the check itself fails, or any table exists, stop so the container retries
  # (and a human looks).
  # Test: scripts/ops/tests/install-resume.test.sh
  # The password goes in a defaults file, not MYSQL_PWD: with MYSQL_PWD the
  # 11.x client counts the login as passwordless and turns off the check of
  # the server's certificate (MariaDB 11.4 zero-configuration TLS).
  if ! DB_TABLES="$(mariadb --defaults-extra-file=<(printf '[client]\npassword=%s\n' "${DB_PASSWORD:-changeme}") -h "${DB_HOST:-mariadb}" -P "${DB_PORT:-3306}" -u "${DB_USER:-opensocial}" -N -B \
      -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE()" "${DB_NAME:-opensocial}")"; then
    echo "ERROR: Drupal did not bootstrap and the empty-database check failed; not installing. Stopping so the container retries."
    exit 1
  fi
  if [ "$DB_TABLES" != "0" ]; then
    FAIL_REASON=db_not_empty
    echo "ERROR: Drupal did not bootstrap, but database ${DB_NAME:-opensocial} is not empty (it has '$DB_TABLES' tables). Refusing to run site:install over it; stopping so the container retries. If this is a broken install on a throwaway instance, delete its volumes and redeploy."
    exit 1
  fi

  printf '\n=== FRESH INSTALL ===\n'

  # No default admin password. When none is set (or it is the old "admin"),
  # the account gets a random one that is never printed. Account 1 is blocked
  # after install; server-only setup access is described in docs/SELF-HOST.md.
  ADMIN_PASS="${DRUPAL_ADMIN_PASS:-}"
  if [ -z "$ADMIN_PASS" ] || [ "$ADMIN_PASS" = "admin" ]; then
    ADMIN_PASS="$(openssl rand -hex 24)"
    echo "No DRUPAL_ADMIN_PASS set: account 1 gets a random password (not shown). It is blocked after install; see docs/SELF-HOST.md for server-only setup access."
  fi

  # Install Open Social
  $DRUSH site:install social \
    --site-name="${DRUPAL_SITE_NAME:-LocalNodes}" \
    --account-name="${DRUPAL_ADMIN_USER:-admin}" \
    --account-pass="$ADMIN_PASS" \
    --account-mail="${DRUPAL_ADMIN_EMAIL:-admin@example.com}" \
    --db-url="mysql://${DB_USER:-opensocial}:${DB_PASSWORD:-changeme}@${DB_HOST:-mariadb}:${DB_PORT:-3306}/${DB_NAME:-opensocial}" \
    install_configure_form.enable_update_status_emails=NULL \
    -y

  run_post_install
elif ! install_marker_present; then
  # Installed, but the post-install steps never all finished. This includes
  # installs made before the marker existed: their next start runs the
  # (re-runnable) post-install steps once and writes the marker.
  RUN_KIND=resume
  echo "=== RESUMING INSTALL (no completion marker) ==="
  echo "Running database updates..."
  $DRUSH updatedb -y
  $DRUSH cr
  run_post_install
else
  RUN_KIND=redeploy
  echo "=== EXISTING INSTALL ==="

  # Apply pending DB updates and rebuild caches. We intentionally do NOT run
  # `config:import` (i.e. not `drush deploy`): config/sync carries a foreign
  # site UUID and per-entity UUIDs, so cim aborts on every instance — including
  # boulder/portland if they were ever redeployed. Platform config ships in
  # module config/install and updates via module install/update hooks instead.
  echo "Running database updates..."
  $DRUSH updatedb -y
  $DRUSH cr

  # Ensure optional Web3 stack matches WEB3_ENABLED on redeploy.
  if [ "${WEB3_ENABLED:-false}" = "true" ]; then
    echo "Ensuring localnodes_web3 enabled..."
    # A redeploy never stops on this (its site is live), but a failure is logged, not hidden.
    # A sign-up site not yet handed over also has its ready held back below, and says
    # why with web3_enable_failed (REDEPLOY_W3_EN_FAILED).
    if ! $DRUSH en localnodes_web3 -y; then
      echo "Warning: localnodes_web3 could not be enabled on this redeploy; group funds and decisions are off."
      REDEPLOY_W3_EN_FAILED=true
    fi
  fi

  # After the web3 enable, so a module it now requires is turned on too, and before the
  # practice readiness check below (which needs the web3 modules on).
  turn_on_required_modules

  # Ensure the OpenRouter submodule matches AI_PROVIDER on redeploy, with the provider flip
  # guard (23-40, D-21: a site's chat and embedding models are fixed at install). Redeploy
  # only: run_post_install enables the module on the fresh and resume paths, where nothing
  # is indexed yet, and reads none of this.
  # - Module already on: nothing to do. So AI_PROVIDER_SWITCH acts only while the module is
  #   off, and a switch left set never clears the index again.
  # - Module off and the vector server's indexes empty: enable it, as the 23-27 toggle did.
  # - Module off and items already indexed (a live site on another provider): enabling
  #   OpenRouter would query its embeddings against the old provider's vectors, and search
  #   answers would go wrong with no error. Refused unless AI_PROVIDER_SWITCH is exactly
  #   "reindex". A refusal logs one REFUSED line and skips: exit 0 and no FAIL_REASON code.
  #   The codes are the sign-up callback contract (a closed list, sent only on fresh and
  #   resume runs), the guard sends no callback on a redeploy, and a non-zero exit would crash-loop a
  #   working live site over an env mismatch. The site keeps its current provider.
  # - The switch clears the vector server BEFORE enabling the module. If the clear fails, the
  #   site stays on its current provider with that provider's vectors, which is consistent;
  #   enabling first and then failing to clear would leave OpenRouter querying the old
  #   vectors, the state this guard exists to prevent. The Qdrant provider only logs a
  #   warning when a drop or create fails, so a zero drush exit is not proof: the collection
  #   is read back (0 points at 3072) before the module is enabled.
  # Both reads go through count_query: a read that fails stops the start-up, as every
  # entrypoint read does, and is never taken as "not enabled" or "empty". Every other
  # command here sits in an if or an ||, so set -e cannot end the redeploy.
  # Test: scripts/ops/tests/install-resume.test.sh (section 5l)
  if [ "${AI_PROVIDER:-}" = "openrouter" ]; then
    echo "Ensuring localnodes_openrouter enabled..."
    count_query "the localnodes_openrouter module state" \
      'echo (int) \Drupal::moduleHandler()->moduleExists("localnodes_openrouter");'
    if [ "$COUNT" -gt 0 ]; then
      echo "localnodes_openrouter is already enabled; nothing to change."
    else
      count_query "the vector index items" \
        '$server = \Drupal::entityTypeManager()->getStorage("search_api_server")->load("ai_knowledge_garden"); if (!$server) { echo "no-server"; } else { $sum = 0; foreach ($server->getIndexes() as $index) { $sum += (int) $index->getTrackerInstance()->getIndexedItemsCount(); } echo $sum; }'
      if [ "$COUNT" -eq 0 ]; then
        $DRUSH en localnodes_openrouter -y 2>/dev/null || true
      elif [ "${AI_PROVIDER_SWITCH:-}" = "reindex" ]; then
        echo "AI_PROVIDER_SWITCH=reindex: switching this site to OpenRouter. Clearing its vector index ($COUNT items), then indexing every item again with the new model."
        if ! $DRUSH search-api:server-clear ai_knowledge_garden; then
          echo "ERROR: clearing the vector index failed; localnodes_openrouter was not enabled. The site keeps its current AI provider and indexes again with it."
        else
          QDRANT_AFTER_CLEAR="$(curl -sf "$QDRANT_URL/collections/knowledge_garden" 2>/dev/null || true)"
          POINTS_CLEARED=no
          case "$QDRANT_AFTER_CLEAR" in *'"points_count":0,'*|*'"points_count":0}'*) POINTS_CLEARED=yes ;; esac
          case "$QDRANT_AFTER_CLEAR" in *'"size":3072'*) ;; *) POINTS_CLEARED=no ;; esac
          if [ "$POINTS_CLEARED" != yes ]; then
            echo "ERROR: the Qdrant collection still holds points or could not be read after the clear; localnodes_openrouter was not enabled. The site keeps its current AI provider and indexes again with it."
          elif ! $DRUSH en localnodes_openrouter -y; then
            echo "ERROR: enabling localnodes_openrouter failed after the clear. The site keeps its current AI provider and indexes again with it."
          else
            $DRUSH cr || echo "WARNING: drush cr failed after enabling localnodes_openrouter; continuing."
            index_all
            echo "Switched to OpenRouter. Items not indexed yet stay tracked for the worker loop. Unset AI_PROVIDER_SWITCH."
          fi
        fi
      else
        echo "REFUSED: AI_PROVIDER=openrouter, but this site's vector index already holds $COUNT items made with its current embedding model. localnodes_openrouter was not enabled and the site keeps its current AI provider. To switch, set AI_PROVIDER_SWITCH=reindex and redeploy: that clears the vector index and indexes every item again with the new model."
      fi
    fi
  fi

  # Re-send "ready" for a sign-up site that has not been handed over yet (23-35, B-1). The
  # install marker is written before the install's ready callback, so a container stopped
  # between the two would come back on this path and never report: a built site that is
  # never charged. While localnodes.organizer_activated is unset, every redeploy sends ready
  # again; the sign-up app ignores a repeated ready once billing has started (23-32). It sits
  # after the provider flip guard, so a guard read that stops the start-up sends nothing, and
  # read_state stops the start-up too if the read itself fails (never taken as "not
  # activated"). The trap sends no failed callback on a redeploy (it reports fresh and resume
  # runs only); the one failed a redeploy can send is the practice-site case below. A manual
  # site, without the callback variables, sends nothing.
  if [ -n "$ORGANIZER_EMAIL" ] && [ -n "${PROVISION_ID:-}" ] && [ -n "${PROVISION_CALLBACK_TOKEN:-}" ]; then
    read_state localnodes.organizer_activated
    if [ -z "$STATE_VALUE" ]; then
      # A practice site resends ready only once its group funds and decisions work. The
      # check sits in an if, so a failure never ends the redeploy; no ready goes out. Instead
      # one failed callback says why (web3_enable_failed when the enable above failed, and the
      # check is then skipped; web3_check_failed otherwise), so the sign-up does not wait for
      # the stuck-provision timeout. The sign-up app holds a site's failed as provisional for
      # its window, so a later redeploy that passes still sends a ready that wins, and it
      # ignores any callback once a sign-up is ready or past it.
      if [ "${WEB3_ENABLED:-false}" = "true" ] && { [ "${REDEPLOY_W3_EN_FAILED:-false}" = "true" ] || ! web3_ready_check; }; then
        echo "Organizer not activated yet, but group funds and decisions are not working; ready not sent."
        if [ "${REDEPLOY_W3_EN_FAILED:-false}" = "true" ]; then
          fail_callback "web3_enable_failed"
        else
          fail_callback "web3_check_failed"
        fi
      else
        echo "Organizer not activated yet; telling the sign-up app this site is ready."
        provision_callback "ready"
      fi
    fi
  fi

  # Enrol with the fee service on every redeploy with web3 on, outside the sign-up gates and after
  # the ready block above. Skipped when localnodes_web3 could not be enabled: the command is not there.
  if [ "${REDEPLOY_W3_EN_FAILED:-false}" != "true" ]; then
    web3_enrol
  fi

  # Ensure instance-specific demo module is enabled (excluded from config sync)
  # A pack site keeps its loader uninstalled (see the fresh install): enabling
  # it again would bring back social_demo, which mutes status messages.
  DEMO_MODULE="${DEMO_MODULE:-none}"
  if [ "$DEMO_MODULE" != "none" ] && [ "$DEMO_MODULE" != "localnodes_demo_packs" ]; then
    echo "Ensuring demo module enabled: $DEMO_MODULE..."
    $DRUSH en "$DEMO_MODULE" -y 2>/dev/null || true
  fi

  echo "=== EXISTING INSTALL READY ==="
fi

# Ensure file permissions after install/content loading
# (Demo content creates files owned by root; Apache/PHP needs www-data)
chown -R www-data:www-data /var/www/html/html/sites/default/files 2>/dev/null || true
chown -R www-data:www-data /var/www/private 2>/dev/null || true

# Clear caches
$DRUSH cr

# --- Recurring cron + search indexing worker (Solr/vector indexing) ---
# Runs drush cron:run search_api_cron --force and drush cron as www-data every
# WORKER_INTERVAL seconds (default 60). See docker/worker-loop.sh. DRUSH is not
# exported, so pass it explicitly. Set WORKER_ENABLED=false to turn it off.
if [ "${WORKER_ENABLED:-true}" = "true" ]; then
  DRUSH="$DRUSH" /usr/local/bin/worker-loop.sh &
  echo "Worker loop started (pid $!, interval ${WORKER_INTERVAL:-60}s)."
else
  echo "Worker loop disabled (WORKER_ENABLED=${WORKER_ENABLED})."
fi

# Start Apache in foreground
echo "Starting Apache..."
exec apache2-foreground
