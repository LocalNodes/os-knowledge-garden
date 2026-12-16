#!/usr/bin/env bash
# The orchestrator runs this on the desktop, against the selected nested daemon.
set -Eeuo pipefail
trap 'echo "INCOMPLETE: a setup/scene/queue step failed; inspect the result logs" >&2; exit 2' ERR
cd -- "$(dirname -- "$0")"
site_container=work-opensocial-1
drush_path=/var/www/html/vendor/bin/drush
kit=/tmp/site-email-checks
result_dir="${1:-site-email-results}"
mailpit_url="${SITE_EMAIL_MAILPIT_URL:-http://127.0.0.1:8025}"
mkdir -p -- "$result_dir"
docker cp . "$site_container:$kit"
drush() { docker exec --user www-data --workdir /var/www/html "$site_container" "$drush_path" --root=/var/www/html/html "$@"; }
phase() {
  docker exec --user www-data --workdir /var/www/html \
    --env "SITE_EMAIL_ACTION=$1" "$site_container" "$drush_path" --root=/var/www/html/html php:script "$kit/site-email-phase.php"
}
email_queue() {
  drush queue:run activity_send_email_worker --time-limit=60
  # This is the backend the shipped social_advanced_queue module selects.
  if [[ "$advanced" == yes ]]; then drush advancedqueue:queue:process default --timeout=60; fi
}
drush php:script "$kit/site-email-r1.php" > "$result_dir/r1-capture-config.json"
advanced=no
if python3 -c 'import json,sys; sys.exit("social_advanced_queue" not in json.load(open(sys.argv[1]))["modules"])' "$result_dir/r1-capture-config.json"; then
  advanced=yes
fi
for frequency in immediately daily weekly; do
  for revoke in 0 1; do
    name="$frequency-$revoke"
    echo "RUN $name"
    docker exec --user www-data --workdir /var/www/html \
      --env "SITE_EMAIL_FREQUENCY=$frequency" --env "SITE_EMAIL_REVOKE=$revoke" \
      "$site_container" "$drush_path" --root=/var/www/html/html php:script "$kit/site-email-scene.php" > "$result_dir/$name.log"
    # Freeze SMTP until real recipient selection has completed.
    for queue in activity_logger_message activity_creator_logger activity_creator_activities; do
      drush queue:run "$queue" --time-limit=60 >> "$result_dir/$name.log" 2>&1
    done
    phase seal >> "$result_dir/$name.log"
    if [[ "$frequency" == immediately ]]; then
      if [[ "$revoke" == 1 ]]; then phase remove >> "$result_dir/$name.log"; fi
      phase access >> "$result_dir/$name.log"
      email_queue >> "$result_dir/$name.log" 2>&1
    else
      # Store digest IDs while both recipients still have group access.
      email_queue >> "$result_dir/$name.log" 2>&1
      if [[ "$revoke" == 1 ]]; then phase remove >> "$result_dir/$name.log"; fi
      phase access >> "$result_dir/$name.log"
      phase due >> "$result_dir/$name.log"
      drush queue:run activity_digest_worker --time-limit=60 >> "$result_dir/$name.log" 2>&1
    fi
    phase finish >> "$result_dir/$name.log"
    docker cp "$site_container:/tmp/site-email-check-state/manifest.json" "$result_dir/$name.json"
  done
done
check_status=0
python3 site-email-check.py --mailpit "$mailpit_url" --results "$result_dir" || check_status=$?
exit "$check_status"
