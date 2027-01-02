<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_sign_in\Controller;

use Symfony\Component\HttpFoundation\Response;

/**
 * An empty page on this site's address, for the wallet inside the phone app.
 *
 * WaaP signs a sign-in message only when the site it names is the one that
 * asks. So the app opens this page and puts WaaP's own frame in it. The page
 * holds nothing, knows nobody and runs nothing of the site's; all it may show
 * is that frame. It proves nothing either: what the wallet signs is checked
 * where it is sent. The app looks for the "app-wallet" tag, so that no other
 * page at this address can stand in for it.
 */
final class WalletPage {

  private const HTML = '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"><meta name="app-wallet" content="1"><title>Wallet</title></head><body></body></html>';

  public function __invoke(): Response {
    return new Response(self::HTML, 200, [
      'Content-Type' => 'text/html; charset=UTF-8',
      // Nothing between here and the phone may keep it or add to it.
      'Cache-Control' => 'no-store, no-transform, private',
      'Content-Security-Policy' => "default-src 'none'; frame-src https://waap.xyz; style-src 'unsafe-inline'; base-uri 'none'; form-action 'none'; frame-ancestors 'none'",
      'X-Frame-Options' => 'DENY',
      'Referrer-Policy' => 'strict-origin',
      'X-Robots-Tag' => 'noindex',
    ]);
  }

}
