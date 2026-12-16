<?php

/**
 * @file
 * The site's own public address, for links that must never come from a request.
 *
 * The organizers' newsletter (22.2-27) carries a one-click stop link and a
 * List-Unsubscribe header. Mail clients and providers expect an https link,
 * and the newsletter is sent from cron or the queue, where the request (or
 * drush's --uri) can be http://localhost. So the link is built on this
 * address instead, and localnodes_platform's NewsletterMailer refuses to send
 * when it is missing or not https.
 *
 * The rule is the entrypoint's site_uri() without its localhost fallback:
 * - the first comma-separated SERVICE_URL_OPENSOCIAL entry, trimmed, with any
 *   trailing slash dropped (an explicit http address stays http, and the
 *   mailer then refuses it);
 * - else the first SERVICE_FQDN_OPENSOCIAL entry, with https:// added when it
 *   has no scheme;
 * - else NULL.
 *
 * Returns the address, or NULL.
 */

return (static function (): ?string {
  $first = static function (string|false $value): string {
    if ($value === FALSE) {
      return '';
    }
    $parts = explode(',', $value);
    return rtrim(trim($parts[0]), '/');
  };

  $url = $first(getenv('SERVICE_URL_OPENSOCIAL'));
  if ($url !== '') {
    return $url;
  }
  $fqdn = $first(getenv('SERVICE_FQDN_OPENSOCIAL'));
  if ($fqdn !== '') {
    return str_contains($fqdn, '://') ? $fqdn : 'https://' . $fqdn;
  }
  return NULL;
})();
