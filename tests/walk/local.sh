#!/usr/bin/env bash
#
# The cut walk, way 1 (local): build the site image from a named commit, bring
# it up as a throwaway site on this machine, seed it, walk it, stop it.
#
# Usage, from the repo root of a checkout that has tests/walk/:
#   tests/walk/local.sh <commit-ish> [<cut name>]
#
#   tests/walk/local.sh origin/main
#   tests/walk/local.sh 1a2b3c4 cut-1125f
#
# Environment (all optional):
#   WALK_PORT       the local port the site answers on (default 38080, 127.0.0.1 only)
#   WALK_OUT        where screenshots and notes go (default test-results/walk/<cut>-<sha7>)
#   WALK_COMPOSE_EXTRA  one more compose file laid over the rest (for example fixed
#                   subnets when Docker has no address pool left)
#   WALK_WORK       where the commit's files are exported (default ~/.cache/localnodes-walk/<sha7>)
#   WALK_KEEP_UP=1  leave the containers running afterwards (default: stopped)
#   WALK_PROJECT    the compose project name (default walk-<sha7>; a new name gives new volumes)
#   WALK_ACTING=1   the acting leg (below)
#   WALK_PACK       the content pack the acting leg's site is made from (default lanternrow)
#
# The acting leg (WALK_ACTING=1), a separate run that is local only:
#   The read-only walk stops every request that is not a GET. This run acts: it
#   reports, removes, closes, blocks and edits, as the people tests/walk/seed-jobs.php
#   makes, and reads each result back with drush. So it has its own site, made from
#   a content pack (WALK_DEMO_MODULE=localnodes_demo_packs and WALK_DEMO_PACK=<pack>),
#   because the demo content module drops every status message while it is on, and a
#   confirmation line cannot be counted on a site that has it. The start script turns
#   that module off once a pack is in; nothing is uninstalled by hand here. The
#   project is walk-jobs-<sha7> (new volumes, not the read-only walk's). It runs only
#   against http://127.0.0.1:<port> and runs tests/walk/jobs.spec.ts (not walk.spec.ts).
#   Re-running it on a site kept up (WALK_KEEP_UP=1) puts the seed's state back first.
#
# What it does:
#   1. Exports the commit with `git archive` and builds docker/Dockerfile from it as
#      localnodes-walk:<sha7> (no registry; an existing image of that tag is reused).
#   2. Brings up the commit's own docker-compose.yaml under the project walk-<sha7>
#      with tests/walk/compose.walk.yaml over it: the neighbours demo, web3 on in its
#      practice shape with no key, every service on an internal network (no outside
#      contact), the site on 127.0.0.1:$WALK_PORT. Volumes are kept between runs.
#   3. Inside the container: the walk's settings.local.php, the test-only fixture
#      modules, the commit's a11y seeds (seed.php, seed-governance.php, unchanged)
#      and tests/walk/seed-walk.php, then one-time sign-in links from drush.
#   4. Runs the Playwright walk (tests/walk/walk.spec.ts) in local mode.
#   5. Stops the containers and removes the project's own two networks (no
#      volume, container or image is deleted). A stopped site whose networks are
#      gone gets its containers recreated on the next run, volumes kept.
#
# Exit status: the walk's (0 when every expectation held), 2 on a set-up failure.
set -euo pipefail

REF="${1:?usage: tests/walk/local.sh <commit-ish> [<cut name>]}"
REPO="$(git rev-parse --show-toplevel)"
SHA="$(git -C "$REPO" rev-parse --verify "${REF}^{commit}")"
SHA7="${SHA:0:7}"
CUT="${2:-$SHA7}"
PORT="${WALK_PORT:-38080}"
WORK="${WALK_WORK:-$HOME/.cache/localnodes-walk/$SHA7}"
OUT="${WALK_OUT:-$REPO/test-results/walk/$CUT-$SHA7}"
ACTING="${WALK_ACTING:-0}"
PROJECT="${WALK_PROJECT:-walk-$SHA7}"
if [ "$ACTING" = "1" ]; then
  PROJECT="${WALK_PROJECT:-walk-jobs-$SHA7}"
  # The site is made from a content pack, never from a demo module switched off by hand.
  export WALK_DEMO_MODULE=localnodes_demo_packs WALK_DEMO_PACK="${WALK_PACK:-lanternrow}"
fi
IMAGE="localnodes-walk:$SHA7"
T0=$(date +%s)

say() { printf '[walk %s] %s\n' "$(date +%H:%M:%S)" "$*"; }
fail() { say "STOPPED: $*"; exit 2; }

# 1. Export and build, and the tokenizer vocabulary (tests/walk/lib.sh).
# shellcheck source=tests/walk/lib.sh
. "$REPO/tests/walk/lib.sh"
walk_export_build "$SHA" "$WORK"
T_BUILT=$(date +%s)
walk_tiktoken "$IMAGE"

compose() {
  WALK_SHA7="$SHA7" WALK_PORT="$PORT" WALK_TIKTOKEN_FILE="$TIKTOKEN_DIR/$VOCAB_NAME" WALK_TIKTOKEN_NAME="$VOCAB_NAME" docker compose -p "$PROJECT" \
    -f "$WORK/src/docker-compose.yaml" -f "$REPO/tests/walk/compose.walk.yaml" ${WALK_COMPOSE_EXTRA:+-f "$WALK_COMPOSE_EXTRA"} "$@"
}
stop_site() {
  if [ "${WALK_KEEP_UP:-0}" != "1" ]; then
    say "Stopping $PROJECT (volumes kept)"
    compose stop >/dev/null 2>&1 || true
    walk_remove_networks "$PROJECT"
  fi
}
trap stop_site EXIT

# 2. Up.
say "Starting $PROJECT on http://127.0.0.1:$PORT"
# A stopped site whose networks were removed gets its containers recreated (volumes kept).
UP_FLAGS="$(walk_up_flags "$PROJECT")"
[ -z "$UP_FLAGS" ] || say "Its networks were removed: recreating its containers (volumes kept)"
compose up -d $UP_FLAGS >"$WORK/up.log" 2>&1 || fail "compose up failed; see $WORK/up.log"
RUNNING_IMAGE="$(docker inspect --format '{{.Image}}' "$(compose ps -q opensocial)")"
[ "$RUNNING_IMAGE" = "$(docker image inspect --format '{{.Id}}' "$IMAGE")" ] \
  || fail "the opensocial container is not running $IMAGE"

say "Waiting for the install (up to 30 minutes)"
for _ in $(seq 1 180); do
  if curl -sf -o /dev/null "http://127.0.0.1:$PORT/user/login"; then break; fi
  if [ "$(docker inspect --format '{{.State.Running}}' "$(compose ps -aq opensocial)")" != "true" ]; then
    compose logs --tail 40 opensocial >&2 || true
    fail "the site container stopped during the install"
  fi
  sleep 10
done
curl -sf -o /dev/null "http://127.0.0.1:$PORT/user/login" || { compose logs --tail 40 opensocial >&2; fail "the site did not answer within 30 minutes"; }
T_UP=$(date +%s)

# 3. Test-only settings, fixtures and seeds, inside the container.
CID="$(compose ps -q opensocial)"
drush() { docker exec -u www-data "$CID" /var/www/html/vendor/bin/drush -r /var/www/html/html --uri="http://127.0.0.1:$PORT" "$@"; }
docker exec "$CID" mkdir -p /tmp/walk
docker cp "$REPO/tests/walk/settings.walk.php" "$CID:/var/www/html/html/sites/default/settings.local.php"
if [ "$ACTING" = "1" ]; then
  # The acting leg needs its own people and nothing of the fund walk's seeds or
  # chain fixtures; only the guard that keeps every page from asking an AI provider.
  docker cp "$REPO/tests/walk/seed-jobs.php" "$CID:/tmp/walk/seed-jobs.php"
  docker exec "$CID" chmod -R a+rX /tmp/walk /var/www/html/html/sites/default/settings.local.php
  docker exec "$CID" apache2ctl -k graceful >/dev/null 2>&1 || true
  drush cr >/dev/null
  [ -n "$(docker exec "$CID" find /var/www/html/html/modules -path "*/tests/modules/localnodes_a11y_ai_guard/localnodes_a11y_ai_guard.info.yml" -print -quit)" ] \
    || fail "the image has no test module localnodes_a11y_ai_guard"
  drush pm:enable -y localnodes_a11y_ai_guard >/dev/null
  mkdir -p "$OUT"
  # What the start script left of the demo content module and the pack's loader,
  # and the pack's own content, read back (nothing is uninstalled here).
  drush php:eval '$h = \Drupal::moduleHandler(); foreach (["localnodes_demo_packs", "social_demo"] as $m) { echo $m, ": ", $h->moduleExists($m) ? "ON" : "off", "\n"; } $q = \Drupal::entityTypeManager(); echo "demo module set to: ", getenv("DEMO_MODULE"), ", pack: ", getenv("DEMO_PACK"), "\n"; foreach (["node" => "nodes", "group" => "groups", "user" => "accounts"] as $t => $w) { echo "pack content, ", $w, ": ", $q->getStorage($t)->getQuery()->accessCheck(FALSE)->count()->execute(), "\n"; }' > "$OUT/pack-readback.txt" 2>&1 || echo "PACK READ-BACK: could not be read" >> "$OUT/pack-readback.txt"
  say "Seeding"
  SEED_JSON="$(drush php:script /tmp/walk/seed-jobs.php 2>"$WORK/seed.log" | sed -n 's/^JOBS_JSON=//p')"
  [ -n "$SEED_JSON" ] || fail "seed-jobs.php printed no JOBS_JSON; see $WORK/seed.log"
else
for f in seed.php seed-governance.php; do
  [ -f "$WORK/src/tests/a11y/$f" ] || fail "the commit has no tests/a11y/$f"
  docker cp "$WORK/src/tests/a11y/$f" "$CID:/tmp/walk/$f"
done
docker cp "$REPO/tests/walk/seed-walk.php" "$CID:/tmp/walk/seed-walk.php"
docker exec "$CID" chmod -R a+rX /tmp/walk /var/www/html/html/sites/default/settings.local.php
# opcache does not re-read files in this image; a graceful reload picks up settings.local.php.
docker exec "$CID" apache2ctl -k graceful >/dev/null 2>&1 || true
drush cr >/dev/null
for m in localnodes_a11y_ai_guard safe_smart_accounts_rpc_fixture safe_governance_chain_fixture safe_governance_hub_fixture gas_sponsor_fixture; do
  [ -n "$(docker exec "$CID" find /var/www/html/html/modules -path "*/tests/modules/$m/$m.info.yml" -print -quit)" ] \
    || fail "the image has no test module $m, so pages would read a real network; walk DDEV at this commit instead"
done
say "Enabling the test-only fixture modules"
drush pm:enable -y localnodes_a11y_ai_guard safe_smart_accounts_rpc_fixture safe_governance_chain_fixture safe_governance_hub_fixture gas_sponsor_fixture >/dev/null
drush state:set safe_smart_accounts_rpc_fixture.scenario ok >/dev/null
say "Seeding"
drush php:script /tmp/walk/seed.php >"$WORK/seed.log" 2>&1 || fail "seed.php failed; see $WORK/seed.log"
drush php:script /tmp/walk/seed-governance.php >>"$WORK/seed.log" 2>&1 || fail "seed-governance.php failed; see $WORK/seed.log"
SEED_JSON="$(drush php:script /tmp/walk/seed-walk.php 2>>"$WORK/seed.log" | sed -n 's/^WALK_JSON=//p')"
[ -n "$SEED_JSON" ] || fail "seed-walk.php printed no WALK_JSON; see $WORK/seed.log"
fi
drush cr >/dev/null
T_SEEDED=$(date +%s)

link() { drush uli --name="$1" --no-browser | tail -n1 | tr -d '\r'; }
mkdir -p "$OUT"
set +e
if [ "$ACTING" = "1" ]; then
  # The acting leg makes its own sign-in links (one for each person, when the person is first needed).
  say "Acting (screenshots: $OUT)"
  # The leg appends to these; a failing test restarts its worker, so they are cleared here, not there.
  rm -f "$OUT/jobs.txt" "$OUT/readback.txt" "$OUT/results.txt"
  rm -rf "$OUT/pictures" "$OUT/beside"
  (cd "$REPO" && WALK_MODE=local WALK_ACTING=1 WALK_PORT="$PORT" WALK_BASE_URL="http://127.0.0.1:$PORT" WALK_OUT="$OUT" \
    WALK_COMMIT="$SHA" WALK_CUT="$CUT" WALK_SEED_JSON="$SEED_JSON" WALK_CONTAINER="$CID" WALK_DEMO_MODULE_USED="$WALK_DEMO_MODULE" WALK_DEMO_PACK_USED="$WALK_DEMO_PACK" \
    npx --no-install playwright test -c tests/walk/playwright.config.ts)
else
WALK_LINK_MEMBER="$(link a11y-member)"
WALK_LINK_OUTSIDER="$(link walk-outsider)"
WALK_LINK_SITEMANAGER="$(link a11y-sitemanager)"
WALK_LINK_ADMINISTRATOR="$(link walk-administrator)"
WALK_LINK_ORGANIZER="$(link a11y-steward)"

# 4. Walk.
say "Walking (screenshots: $OUT)"
(cd "$REPO" && WALK_MODE=local WALK_BASE_URL="http://127.0.0.1:$PORT" WALK_OUT="$OUT" \
  WALK_COMMIT="$SHA" WALK_CUT="$CUT" WALK_SEED_JSON="$SEED_JSON" \
  WALK_LINK_MEMBER="$WALK_LINK_MEMBER" WALK_LINK_OUTSIDER="$WALK_LINK_OUTSIDER" \
  WALK_LINK_SITEMANAGER="$WALK_LINK_SITEMANAGER" WALK_LINK_ADMINISTRATOR="$WALK_LINK_ADMINISTRATOR" \
  WALK_LINK_ORGANIZER="$WALK_LINK_ORGANIZER" \
  npx --no-install playwright test -c tests/walk/playwright.config.ts)
fi
STATUS=$?
set -e
T_END=$(date +%s)
{
  echo "commit: $SHA ($CUT), way: image $IMAGE (project $PROJECT)"
  echo "seconds: build $((T_BUILT - T0)), up and install $((T_UP - T_BUILT)), seed $((T_SEEDED - T_UP)), walk $((T_END - T_SEEDED)), total $((T_END - T0))"
  echo "walk exit status: $STATUS"
} | tee "$OUT/run.txt"
exit "$STATUS"
