#!/usr/bin/env bash
#
# The assistant button on a phone, against a running walk site
# (tests/walk/local.sh with WALK_KEEP_UP=1, or tests/walk/site.sh up).
#
#   tests/assistant-phone/run.sh <project> <out dir> [<before dir> [playwright arguments]]
#
# Environment: WALK_PORT (default 38080). Picks the pages in the site itself:
# group 1's Decisions page (it must have no decisions), and as its organizer
# the roster, record-a-meeting and set-up pages; the front
# page, the newest event, its sign-up list (as the event's owner, its
# organizer) and the longest topic or page, then runs
# assistant-phone.spec.ts as the group's member (a11y-member) and organizer
# (a11y-steward). Exit status: the spec's.
set -euo pipefail
PROJECT="${1:?usage: run.sh <project> <out dir> [<before dir>]}"
OUT="${2:?usage: run.sh <project> <out dir> [<before dir>]}"
BEFORE="${3:-}"
shift $(( $# < 3 ? $# : 3 ))
PORT="${WALK_PORT:-38080}"
REPO="$(git rev-parse --show-toplevel)"
CID="$(docker ps -q --filter "label=com.docker.compose.project=$PROJECT" --filter "label=com.docker.compose.service=opensocial")"
[ -n "$CID" ] || { echo "no running opensocial container in $PROJECT" >&2; exit 2; }
drush() { docker exec -u www-data "$CID" /var/www/html/vendor/bin/drush -r /var/www/html/html --uri="http://127.0.0.1:$PORT" "$@"; }

# The state the check expects: the neighbours demo's first group (a header picture,
# no decisions), with the walk's member as a member and its steward as the
# group's organizer (this throwaway site only).
PICK="$(drush php:eval '
$et = \Drupal::entityTypeManager();
$g = \Drupal\group\Entity\Group::load(1);
$member = user_load_by_name("a11y-member");
$steward = user_load_by_name("a11y-steward");
if (!$g->getMember($member)) { $g->addMember($member); }
if (!$g->getMember($steward)) { $g->addMember($steward, ["group_roles" => ["flexible_group-group_manager"]]); }
$rounds = (int) $et->getStorage("localnodes_consensus_round")->getQuery()->accessCheck(FALSE)->condition("gid", 1)->count()->execute();
$ev = \Drupal::entityQuery("node")->accessCheck(FALSE)->condition("type", "event")->condition("status", 1)->sort("nid", "DESC")->range(0, 1)->execute();
$long = \Drupal::database()->query("SELECT b.entity_id FROM {node__body} b JOIN {node_field_data} n ON n.nid = b.entity_id WHERE n.status = 1 AND n.type IN (\x27topic\x27, \x27page\x27, \x27book\x27) ORDER BY LENGTH(b.body_value) DESC LIMIT 1")->fetchField();
$owner = \Drupal\node\Entity\Node::load((int) reset($ev))->getOwner()->getAccountName();
echo json_encode(["group" => (int) $g->id(), "decisions" => $rounds, "event" => (int) reset($ev), "long" => (int) $long, "owner" => $owner]);
' | tail -1)"
echo "pages picked: $PICK"
[ "$(echo "$PICK" | node -pe 'JSON.parse(require("fs").readFileSync(0)).decisions')" = "0" ] || { echo "group 1 has decisions; the state is not the one this check expects" >&2; exit 2; }
G="$(echo "$PICK" | node -pe 'JSON.parse(require("fs").readFileSync(0)).group')"
EV="$(echo "$PICK" | node -pe 'JSON.parse(require("fs").readFileSync(0)).event')"
OWNER="$(echo "$PICK" | node -pe 'JSON.parse(require("fs").readFileSync(0)).owner')"
# The event's owner is its organizer. When that is the group's organizer
# already, its sign-in is reused (a second one-time link for the same
# account stops working once the first is used).
OWNER_WHO=eventowner; [ "$OWNER" != "a11y-steward" ] || OWNER_WHO=organizer
LONG="$(echo "$PICK" | node -pe 'JSON.parse(require("fs").readFileSync(0)).long')"
PAGES="[{\"who\":\"member\",\"path\":\"/group/$G/decisions\",\"name\":\"decisions\"},{\"who\":\"organizer\",\"path\":\"/group/$G/decisions\",\"name\":\"decisions\"},{\"who\":\"organizer\",\"path\":\"/group/$G/decisions/roster\",\"name\":\"decisions-roster\"},{\"who\":\"organizer\",\"path\":\"/group/$G/decisions/meeting\",\"name\":\"decisions-meeting\"},{\"who\":\"organizer\",\"path\":\"/group/$G/setup\",\"name\":\"group-setup\"},{\"who\":\"member\",\"path\":\"/\",\"name\":\"front\"},{\"who\":\"member\",\"path\":\"/node/$EV\",\"name\":\"event\"},{\"who\":\"member\",\"path\":\"/node/$LONG\",\"name\":\"long-text\"},{\"who\":\"$OWNER_WHO\",\"path\":\"/node/$EV/all-enrollments\",\"name\":\"event-enrollments\"}]"
link() { drush uli --name="$1" --no-browser | tail -n1 | tr -d '\r'; }
mkdir -p "$OUT"
cd "$REPO"
AP_RUN="$(date +%s)" AP_BASE_URL="http://127.0.0.1:$PORT" AP_OUT="$OUT" AP_BEFORE="$BEFORE" AP_PAGES="$PAGES" \
  AP_LINK_MEMBER="$(link a11y-member)" AP_LINK_ORGANIZER="$(link a11y-steward)" AP_LINK_EVENTOWNER="$([ "$OWNER_WHO" = organizer ] || link "$OWNER")" \
  npx --no-install playwright test -c tests/assistant-phone/playwright.config.ts "$@"
