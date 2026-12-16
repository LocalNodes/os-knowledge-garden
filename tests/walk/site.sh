#!/usr/bin/env bash
#
# Bring one existing walk site up, or stop it, with the walk's own compose files
# (for a look or a read-back between runs; local.sh and existing.sh do the same
# inside a run).
#
# Usage, from the repo root of a checkout that has tests/walk/:
#   tests/walk/site.sh up   <commit> <project>
#   tests/walk/site.sh stop <commit> <project>
#
#   tests/walk/site.sh up c124b9c walk-existing-156c760-c124b9c
#
# <commit> is the cut the site runs (its image localnodes-walk:<sha7> and the
# compose file exported in ~/.cache/localnodes-walk/<sha7>); <project> is the
# site's compose project.
# Environment (optional): WALK_PORT (default 38080), WALK_COMPOSE_EXTRA, as in local.sh.
#
# up:   when the site's networks were removed, its containers are recreated on
#       new networks (volumes kept); then it waits until the site answers.
# stop: stops the site's containers, then removes its own two networks by name
#       (WALK_KEEP_UP does not apply here; it is local.sh's and existing.sh's).
# Nothing else is deleted. Exit status: 0 done, 2 a set-up failure.
set -euo pipefail

ACTION="${1:?usage: tests/walk/site.sh up|stop <commit> <project>}"
REF="${2:?usage: tests/walk/site.sh up|stop <commit> <project>}"
PROJECT="${3:?usage: tests/walk/site.sh up|stop <commit> <project>}"
REPO="$(git rev-parse --show-toplevel)"
SHA="$(git -C "$REPO" rev-parse --verify "${REF}^{commit}")"
PORT="${WALK_PORT:-38080}"
WORK="$HOME/.cache/localnodes-walk/${SHA:0:7}"

say() { printf '[site %s] %s\n' "$(date +%H:%M:%S)" "$*"; }
fail() { say "STOPPED: $*"; exit 2; }

# shellcheck source=tests/walk/lib.sh
. "$REPO/tests/walk/lib.sh"
[ -n "$(docker ps -aq --filter "label=com.docker.compose.project=$PROJECT")" ] \
  || fail "no container of $PROJECT exists; local.sh or existing.sh makes a site"
walk_export_build "$SHA" "$WORK"
walk_tiktoken "localnodes-walk:${SHA:0:7}"
compose() {
  WALK_SHA7="${SHA:0:7}" WALK_PORT="$PORT" WALK_TIKTOKEN_FILE="$TIKTOKEN_DIR/$VOCAB_NAME" WALK_TIKTOKEN_NAME="$VOCAB_NAME" \
    docker compose -p "$PROJECT" -f "$WORK/src/docker-compose.yaml" -f "$REPO/tests/walk/compose.walk.yaml" \
    ${WALK_COMPOSE_EXTRA:+-f "$WALK_COMPOSE_EXTRA"} "$@"
}

case "$ACTION" in
  up)
    UP_FLAGS="$(walk_up_flags "$PROJECT")"
    [ -z "$UP_FLAGS" ] || say "Its networks were removed: recreating its containers (volumes kept)"
    compose up -d $UP_FLAGS >"$WORK/site-up-$PROJECT.log" 2>&1 || fail "compose up failed; see $WORK/site-up-$PROJECT.log"
    for _ in $(seq 1 90); do
      curl -sf --max-time 20 -o /dev/null "http://127.0.0.1:$PORT/user/login" && break
      sleep 5
    done
    curl -sf --max-time 20 -o /dev/null "http://127.0.0.1:$PORT/user/login" || fail "the site did not answer within about 8 minutes"
    # A recreated container lost the walk's settings.local.php that local.sh
    # copies in (test-module discovery, no outside AI). A site local.sh set up
    # (its walk fixture module is on) gets it back, as local.sh does after its up.
    if [ -n "$UP_FLAGS" ]; then
      CID="$(compose ps -q opensocial)"
      drush() { docker exec -u www-data "$CID" /var/www/html/vendor/bin/drush -r /var/www/html/html --uri="http://127.0.0.1:$PORT" "$@"; }
      if [ "$(drush php:eval 'echo \Drupal::config("core.extension")->get("module.safe_smart_accounts_rpc_fixture") !== NULL ? "1" : "0";' 2>/dev/null | tail -1)" = "1" ]; then
        docker cp "$REPO/tests/walk/settings.walk.php" "$CID:/var/www/html/html/sites/default/settings.local.php"
        docker exec "$CID" chmod a+r /var/www/html/html/sites/default/settings.local.php
        drush cr >/dev/null 2>&1 || true
        say "Put the walk's settings.local.php back (a site local.sh set up)"
      fi
    fi
    say "$PROJECT answers on http://127.0.0.1:$PORT; networks: $(docker network ls --format '{{.Name}}' --filter "name=^${PROJECT}_" | tr '\n' ' ')"
    ;;
  stop)
    compose stop >/dev/null 2>&1 || true
    say "$PROJECT stopped (volumes kept)"
    walk_remove_networks "$PROJECT"
    ;;
  *) fail "the action is up or stop" ;;
esac
