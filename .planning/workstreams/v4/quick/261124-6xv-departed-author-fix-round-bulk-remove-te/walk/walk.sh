#!/usr/bin/env bash
# Walk for the departed-author card on the local DDEV site ln-departed-author.
# Usage: walk.sh <ids.json>   (output of setup.php)
# Logs each person in with a one-time link and prints, per page, the HTTP code
# and whether the page title and the reply text appear.
set -uo pipefail
IDS="$1"
BASE="http://ln-departed-author.ddev.site:30000"
WD="$(mktemp -d)"
trap 'rm -rf "$WD"' EXIT
id() { python3 -c "import json,sys;print(json.load(open('$IDS'))['$1'])"; }

login() { # $1 = uid, cookie jar $WD/$1.jar
  local link
  link=$(timeout 120 ddev drush uli --uid="$1" --no-browser --uri="$BASE" 2>/dev/null | tail -1)
  curl -s -o /dev/null -c "$WD/$1.jar" -b "$WD/$1.jar" -L "$link"
}

probe() { # $1 = who label, $2 = uid, $3 = page label, $4 = path, $5 = text to look for
  local code found
  code=$(curl -s -o "$WD/page.html" -w '%{http_code}' -b "$WD/$2.jar" "$BASE$4")
  if grep -q -- "$5" "$WD/page.html"; then found=yes; else found=no; fi
  printf '%-16s %-34s %-28s HTTP %s  text-shown=%s\n' "$1" "$3" "$4" "$code" "$found"
}

for who in author other staff organizer; do login "$(id $who)"; done

A=$(id author); O=$(id other); S=$(id staff); G=$(id group)
for who in author:$A other:$O staff:$S; do
  label=${who%%:*}; uid=${who##*:}
  probe "$label" "$uid" "own page (author wrote)"     "/node/$(id own)"       "Walk author own page"
  probe "$label" "$uid" "reply under own page"        "/node/$(id own)"       "Walk reply by someone else"
  probe "$label" "$uid" "someone else's page"         "/node/$(id others)"    "Walk someone else page"
  probe "$label" "$uid" "page author only commented"  "/node/$(id commented)" "Walk page the author only commented on"
  probe "$label" "$uid" "author's comment, direct"    "/comment/$(id authors_comment)" "Walk comment by the author"
  probe "$label" "$uid" "house stream"                "/group/$G/stream"      "Walk someone else page"
done
# Does the leaver's own page offer a comment box?
curl -s -b "$WD/$A.jar" "$BASE/node/$(id own)" > "$WD/own.html"
printf 'author: comment form on own page: %s\n' "$(grep -c 'comment-form' "$WD/own.html")"
printf 'author: retained-reading panel text:\n'; grep -o -i -E '[^<>]{0,80}(can still read|you left|removed)[^<>]{0,80}' "$WD/own.html" | head -3
# What current members see on that page.
curl -s -b "$WD/$O.jar" "$BASE/node/$(id own)" > "$WD/other-own.html"
printf 'other member: departed-author line:\n'; grep -o -i -E '[^<>]{0,80}(can still read|no longer)[^<>]{0,80}' "$WD/other-own.html" | head -3

# Safety close by the organizer, through the real form.
ORG=$(id organizer)
curl -s -b "$WD/$ORG.jar" "$BASE/group/$G/former-members/$A/close-reading" > "$WD/close.html"
code=$(curl -s -o /dev/null -w '%{http_code}' -b "$WD/$ORG.jar" "$BASE/group/$G/former-members/$A/close-reading")
echo "organizer: close-reading form HTTP $code"
code=$(curl -s -o /dev/null -w '%{http_code}' -b "$WD/$O.jar" "$BASE/group/$G/former-members/$A/close-reading")
echo "ordinary member: close-reading form HTTP $code"
sed -n '/id="localnodes-close-retained-reading"/,/<\/form>/p' "$WD/close.html" > "$WD/closeform.html"
fbid=$(grep -o 'name="form_build_id" value="[^"]*"' "$WD/closeform.html" | head -1 | sed 's/.*value="//;s/"//')
ftok=$(grep -o 'name="form_token" value="[^"]*"' "$WD/closeform.html" | head -1 | sed 's/.*value="//;s/"//')
fid=localnodes_close_retained_reading  # the page also carries search forms
code=$(curl -s -o /dev/null -w '%{http_code}' -b "$WD/$ORG.jar" \
  --data-urlencode "form_build_id=$fbid" --data-urlencode "form_token=$ftok" --data-urlencode "form_id=$fid" \
  --data-urlencode "confirm=1" --data-urlencode "op=Close their reading" \
  "$BASE/group/$G/former-members/$A/close-reading")
echo "organizer: close-reading submit HTTP $code (form_id=$fid)"
probe "author" "$A" "own page after safety close" "/node/$(id own)" "Walk author own page"
