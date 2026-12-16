<?php

/**
 * @file
 * 19-04 Task 3: the JS-built message round-trips through the strict core.
 *
 * Stand-in for the plan's `ddev drush php:eval` check while ddev exec is
 * unavailable. The parser and serializer are plain PHP, so this loads
 * composer's autoloader, maps Drupal\siwe_login\ to the clone's src/, and
 * prints PARITY_OK when the message has an Expiration Time and
 * serialize(parse(m)) === m byte for byte, PARITY_FAIL otherwise.
 *
 * Usage, from the fresh3 root (paths inside the DDEV webserver image):
 *   php8.3 .planning/workstreams/v4/phases/19-.../19-js-message-roundtrip.php \
 *     repos/.parity/js-message.txt repos/siwe_login
 */

$root = dirname(__DIR__, 3);
$message_file = $argv[1] ?? 'repos/.parity/js-message.txt';
$clone = $argv[2] ?? 'repos/siwe_login';

$loader = require $root . '/vendor/autoload.php';
$loader->addPsr4('Drupal\\siwe_login\\', $root . '/' . $clone . '/src');

$m = file_get_contents($root . '/' . $message_file);
if ($m === FALSE || $m === '') {
  echo "PARITY_FAIL (no message text)\n";
  exit(1);
}
try {
  $p = (new \Drupal\siwe_login\Siwe\SiweMessageParser())->parse($m);
  $s = new \Drupal\siwe_login\Siwe\SiweMessageSerializer();
  $ok = $p->expirationTime !== NULL && $s->serialize($p) === $m;
}
catch (\Throwable $e) {
  echo 'PARITY_FAIL (' . get_class($e) . ': ' . $e->getMessage() . ")\n";
  exit(1);
}
echo $ok ? "PARITY_OK\n" : "PARITY_FAIL\n";
exit($ok ? 0 : 1);
