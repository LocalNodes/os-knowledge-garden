#!/usr/bin/env bash
# Read-only checks of one Coolify instance after a redeploy. Usage: verify-instance.sh <app uuid>
U="$1"
docker ps -a --format "{{.Names}}\t{{.Image}}\t{{.Status}}" | grep "$U" | cut -c1-150
M=$(docker ps --format "{{.Names}}" | grep -E "^mariadb-$U" | head -1)
O=$(docker ps --format "{{.Names}}" | grep -E "^opensocial-$U" | head -1)
R=$(docker ps --format "{{.Names}}" | grep -E "^gas-sponsor-relayer-$U" | head -1)
echo "--- database"; docker exec "$M" mariadbd --version | cut -c1-60
docker inspect "$M" --format "{{range .Mounts}}{{.Name}}{{end}}"
docker logs "$M" 2>&1 | grep -E "upgrade information|Starting mariadb-upgrade|Finished mariadb-upgrade|Initializing database files|ERROR" | cut -c1-140
echo "--- site log"; docker logs "$O" 2>&1 | grep -nE "=== |site:install|Demo content|social-demo" | cut -c1-120
echo "updates completed: $(docker logs "$O" 2>&1 | grep -c "Update completed")"
docker logs "$O" 2>&1 | grep -iE "\[error\]|fatal|ERROR:|Update failed|aborted" | cut -c1-200 | head -8
docker logs "$O" 2>&1 | grep "\[worker\]" | tail -3
echo "--- relayer"; docker logs "$R" 2>&1 | tail -2 | cut -c1-160
echo "--- php"; echo -n "build: "; docker exec "$O" cat /var/www/html/BUILD_COMMIT 2>/dev/null | cut -c1-12
# Open Social's add-content pages call transliterator_transliterate(); without intl each answers 500.
echo -n "intl transliterator: "; docker exec "$O" php -r 'echo function_exists("transliterator_transliterate") ? "yes" : "NO: add-content pages will answer 500";'; echo
D="docker exec $O /var/www/html/vendor/bin/drush -r /var/www/html/html"
echo "--- drush"; $D updatedb:status 2>&1 | tail -1
echo -n "marker: "; $D state:get localnodes.install_complete 2>&1 | tail -1
$D php:eval 'echo \Drupal::entityQuery("node")->accessCheck(FALSE)->count()->execute(), " nodes; ", \Drupal::entityQuery("user")->accessCheck(FALSE)->count()->execute(), " users";' 2>&1 | tail -1; echo
$D search-api:status 2>&1 | grep -E "social_" | cut -c1-80
$D watchdog:show --severity-min=3 --count=5 --fields=date,type,message 2>&1 | cut -c1-160 | tail -8
df --output=avail -BM /var/lib/docker | tail -1
