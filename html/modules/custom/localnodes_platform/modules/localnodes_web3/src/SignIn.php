<?php

declare(strict_types=1);

namespace Drupal\localnodes_web3;

use Drupal\Core\Url;
use Drupal\localnodes_platform\InviteLanding;

/**
 * The sign-in button where a signed-out visitor meets the site.
 *
 * The site's one sign-in is siwe_login's block in the top bar, which
 * siwe_login_waap fills with its "Sign in" button. The log-in page, the
 * sign-up page and the front-page welcome block lead with the same sign-in.
 * They do not get a second copy of it: the connector would then run two
 * sign-ins side by side, and its mount element has a fixed id. Each place
 * gets a plain control instead, and js/signin.js hands its click to the
 * top-bar button.
 *
 * The sign-in is on only where the site's funds are on, and there members
 * sign in in this order: the sign-in button, their own browser wallet, then
 * "Email me a sign-in link". Every place ends with a quiet "Manager sign-in".
 *
 * - On the two pages the control is followed by the wallet choice, the
 *   emailed link and "Manager sign-in". The log-in page does not show
 *   members the password form; "Manager sign-in" opens the same page with
 *   ?manager=1, which shows it, for site managers and demo accounts. Anyone
 *   can open that, so hiding the form is a convenience, not a control: the
 *   wallet proof (SignatureSession) is what guards funds and votes. Hidden,
 *   the form takes no password, as its fields are not there.
 *   The button's wrapper is hidden until the script finds the top-bar
 *   sign-in.
 * - In the welcome block the control is a link to the log-in page, followed
 *   by the same choices. The control stays a plain link until the script
 *   finds the top-bar button, so a connector that never loads leaves a
 *   working way in, not a dead button.
 * - When the sign-in does not open or fails, the script offers the emailed
 *   link in one plain sentence (see js/signin.js); it never sends a member
 *   to the password form.
 * - With siwe_login_waap's show_siwe_wallet_button on (this module's install
 *   turns it on), both places also offer a quiet "Use a browser wallet",
 *   right below the main button. siwe_login's own
 *   wallet button stays in the top bar's block but is hidden there (see
 *   signin.css); the choice hands its click to it. It shows only once the
 *   script finds that button. With no wallet in the browser, a click says so
 *   in plain words instead of starting a sign-in that cannot finish.
 *
 * After a sign-in the connector reloads the page. On the log-in page core
 * then sends the signed-in member on to ?destination=, or else to their
 * stream, so the destination is kept without extra code.
 */
final class SignIn {

  /**
   * The library with the forwarding script and the layout.
   */
  public const LIBRARY = 'localnodes_web3/signin';

  /**
   * The forms that lead with the button.
   *
   * Core's and Open Social's log-in forms, and the sign-up form.
   */
  public const FORM_IDS = ['user_login_form', 'social_user_login_form', 'user_register_form'];

  /**
   * Whether the sign-in button exists on this site.
   */
  public static function available(): bool {
    return \Drupal::moduleHandler()->moduleExists('siwe_login_waap');
  }

  /**
   * The forms that are log-in forms: they hide the password from members.
   */
  public const LOGIN_FORM_IDS = ['user_login_form', 'social_user_login_form'];

  /**
   * The query that opens the log-in page with the password form.
   */
  public const MANAGER_QUERY = 'manager';

  /**
   * The query that opens the log-in page for someone who has an account.
   */
  public const ACCOUNT_QUERY = 'account';

  /**
   * The way to add the sign-in button to an account made from an email.
   *
   * Without it a first sign-in with the button starts a new account. The
   * page it opens asks for the account's address next (see WalletAccounts).
   *
   * @return array<string, mixed>
   *   A render array: the link, or on the page it opens, what happens next.
   */
  public static function accountNote(): array {
    $cache = ['#cache' => ['contexts' => ['url.query_args:' . self::ACCOUNT_QUERY, 'url.query_args:destination']]];
    $here = \Drupal::requestStack()->getCurrentRequest()?->query->all() ?? [];
    if (($here[self::ACCOUNT_QUERY] ?? NULL) === '1') {
      return $cache + [
        '#type' => 'html_tag',
        '#tag' => 'p',
        '#value' => t('Sign in, then give the email address of your account here. We email it a link that adds this way of signing in.'),
      ];
    }
    // Where they were going, such as back to the phone app, stays.
    $destination = InviteLanding::localDestination($here['destination'] ?? NULL);
    return $cache + [
      '#type' => 'container',
      '#attributes' => ['class' => ['ln-signin__account']],
      'link' => self::accountLink($destination),
    ];
  }

  /**
   * The quiet "I already have an account here" link.
   *
   * @return array<string, mixed>
   *   A render array.
   */
  private static function accountLink(?string $destination = NULL): array {
    return [
      '#type' => 'link',
      '#title' => t('I already have an account here'),
      '#url' => Url::fromRoute('user.login', [], ['query' => [self::ACCOUNT_QUERY => 1] + ($destination === NULL ? [] : ['destination' => $destination])]),
    ];
  }

  /**
   * Whether this request is the manager view of the log-in page.
   */
  public static function managerView(): bool {
    $request = \Drupal::requestStack()->getCurrentRequest();
    return $request !== NULL && $request->query->get(self::MANAGER_QUERY) === '1';
  }

  /**
   * Takes the password fields and the log-in button away from a form.
   *
   * Open Social's form keeps them in its username_login container, core's at
   * the top. Fields without access are neither shown nor read on a post.
   *
   * @param array<string, mixed> $form
   *   A log-in form.
   */
  public static function hidePasswordForMembers(array &$form): void {
    foreach (['username_login', 'name', 'pass', 'actions'] as $key) {
      if (isset($form[$key]) && is_array($form[$key])) {
        $form[$key]['#access'] = FALSE;
      }
    }
  }

  /**
   * The quiet "Manager sign-in" link to the log-in page's password form.
   *
   * @return array<string, mixed>
   *   A render array.
   */
  public static function managerLink(): array {
    return [
      '#type' => 'link',
      '#title' => t('Manager sign-in'),
      '#url' => Url::fromRoute('user.login', [], ['query' => [self::MANAGER_QUERY => 1]]),
    ];
  }

  /**
   * The sign-in choices on /user/login and /user/register.
   *
   * @param bool $manager_link
   *   Whether to end with "Manager sign-in"; the manager view itself does
   *   not link to itself.
   *
   * @return array<string, mixed>
   *   A render array.
   */
  public static function formElement(bool $manager_link = TRUE): array {
    $element = [
      '#type' => 'container',
      '#weight' => -1000,
      // Open Social's own form card (as on its "Reset your password" form).
      '#attributes' => ['class' => ['ln-signin-entry', 'card', 'card__block'], 'data-ln-signin-area' => ''],
      '#attached' => ['library' => [self::LIBRARY]],
      'sign_in' => [
        '#weight' => 0,
        '#type' => 'container',
        '#attributes' => [
          'class' => ['ln-signin'],
          'data-ln-signin-wrap' => '',
          'hidden' => 'hidden',
        ],
        'button' => [
          '#type' => 'html_tag',
          '#tag' => 'button',
          '#value' => t('Sign in'),
          '#attributes' => [
            'type' => 'button',
            'class' => ['btn', 'btn-primary', 'ln-signin__button'],
            'data-ln-signin' => '',
          ],
        ],
      ],
    ];
    $element['wallet'] = ['#weight' => 10] + self::walletChoice();
    $element['failed'] = ['#weight' => 15] + self::failedNote();
    $email = self::emailLink();
    $element['email_link'] = ['#weight' => 20] + (isset($email['#type']) ? [
      '#type' => 'container',
      '#attributes' => ['class' => ['ln-signin__email']],
      'link' => $email,
    ] : $email);
    $account = self::accountNote();
    // What happens next is said above the button.
    $element['account'] = ['#weight' => isset($account['link']) ? 25 : -10] + $account;
    if ($manager_link) {
      $element['manager_link'] = [
        '#weight' => 30,
        '#type' => 'container',
        '#attributes' => ['class' => ['ln-signin__manager']],
        'link' => self::managerLink(),
      ];
    }
    $help = SiweHelpLink::link();
    if ($help !== NULL) {
      // Small, at the foot of the card.
      $element['help'] = [
        '#weight' => 40,
        '#type' => 'container',
        '#attributes' => ['class' => ['ln-signin__help', 'ln-safety-help-link']],
        'link' => $help,
      ];
    }
    return $element;
  }

  /**
   * One word on the log-in form: its password form says "Sign in" too.
   *
   * The page title is set in SignInTitle; the sign-in button already says
   * it. Open Social's form heading and button said "Log in".
   *
   * @param array<string, mixed> $form
   *   A log-in form.
   */
  public static function signInWords(array &$form): void {
    if (isset($form['username_login']['#title'])) {
      $form['username_login']['#title'] = t('Sign in with <b>username</b> or <b>email</b>');
    }
    if (isset($form['actions']['submit'])) {
      $form['actions']['submit']['#value'] = t('Sign in');
    }
  }

  /**
   * The quiet "Email me a sign-in link" link (see EmailLink).
   *
   * @return array<string, mixed>
   *   A render array. Switched off, it holds only the setting's cache tag, so
   *   turning the setting on shows the link on the next render.
   */
  public static function emailLink(): array {
    $cache = ['#cache' => ['tags' => \Drupal::config(EmailLink::SETTINGS)->getCacheTags()]];
    if (!EmailLink::switchedOn()) {
      return $cache;
    }
    return $cache + [
      '#type' => 'link',
      '#title' => t('Email me a sign-in link'),
      '#url' => Url::fromRoute('localnodes_web3.email_link'),
    ];
  }

  /**
   * The line that says the sign-in did not open; empty until then.
   *
   * js/signin.js writes the words in when the sign-in does not load, fails
   * or stalls. A status region, so they are read out when they appear. With
   * the emailed link off there is no link to offer, so the words say to try
   * again later.
   *
   * @return array<string, mixed>
   *   A render array.
   */
  public static function failedNote(): array {
    $text = EmailLink::switchedOn()
      ? t("Sign-in didn't open here. We can email you a link instead.")
      : t("Sign-in didn't open here. Please try again in a few minutes.");
    return [
      '#type' => 'html_tag',
      '#tag' => 'p',
      '#value' => '',
      '#attributes' => [
        'class' => ['ln-signin__failed'],
        'role' => 'status',
        'data-ln-signin-failed' => (string) $text,
      ],
      '#cache' => ['tags' => \Drupal::config(EmailLink::SETTINGS)->getCacheTags()],
    ];
  }

  /**
   * The welcome block's "Email me a sign-in link", when it is switched on.
   *
   * @return array<string, mixed>
   *   A render array.
   */
  private static function heroEmailLink(): array {
    $link = self::emailLink();
    if (isset($link['#type'])) {
      $link['#attributes'] = ['class' => ['ln-signin-hero__email']];
    }
    return $link;
  }

  /**
   * The welcome block's buttons: "Sign in", then the quiet choices.
   *
   * Each when it is switched on, "Use a browser wallet" and "Email me a
   * sign-in link"; then "Manager sign-in".
   *
   * @param int|float $weight
   *   The weight of the field these replace.
   *
   * @return array<string, mixed>
   *   A render array.
   */
  public static function heroLinks(int|float $weight = 0): array {
    // One Url object each: the link element writes its #attributes into the
    // Url's options, so a shared object would give both links both sets.
    return [
      '#type' => 'container',
      '#weight' => $weight,
      '#attributes' => ['class' => ['hero-cta-wrapper', 'ln-signin-hero'], 'data-ln-signin-area' => ''],
      '#attached' => ['library' => [self::LIBRARY]],
      'sign_in' => [
        '#weight' => 0,
        '#type' => 'link',
        '#title' => t('Sign in'),
        '#url' => Url::fromRoute('user.login'),
        '#attributes' => [
          'class' => ['btn', 'btn-primary'],
          'data-ln-signin' => '',
        ],
      ],
      'wallet' => ['#weight' => 10] + self::walletChoice(),
      'failed' => ['#weight' => 15] + self::failedNote(),
      'email_link' => ['#weight' => 20] + self::heroEmailLink(),
      // The button above starts the sign-in right here.
      'account' => [
        '#weight' => 25,
        '#attributes' => ['class' => ['ln-signin-hero__account']],
      ] + self::accountLink(),
      'manager_link' => [
        '#weight' => 30,
        '#attributes' => ['class' => ['ln-signin-hero__manager']],
      ] + self::managerLink(),
    ];
  }

  /**
   * The quiet "Use a browser wallet" choice; nothing when it is switched off.
   *
   * The show_siwe_wallet_button setting of siwe_login_waap decides. The
   * wrapper is hidden until js/signin.js runs. It shows the button once
   * siwe_login's wallet button, the script that handles it and the ethers
   * library are all in the page; otherwise the note under it says the wallet
   * sign-in is not available. The note is also where a click that finds no
   * wallet says so; it is a status region, so the words are read out when
   * they appear.
   *
   * @return array<string, mixed>
   *   A render array. Switched off, it holds only the setting's cache tag, so
   *   turning the setting on shows the choice on the next render.
   */
  public static function walletChoice(): array {
    $config = \Drupal::config('siwe_login_waap.settings');
    $cache = ['#cache' => ['tags' => $config->getCacheTags()]];
    if (!$config->get('show_siwe_wallet_button')) {
      return $cache;
    }
    return [
      '#type' => 'container',
      '#attributes' => [
        'class' => ['ln-signin-wallet'],
        'data-ln-wallet-wrap' => '',
        'hidden' => 'hidden',
      ],
      '#attached' => ['library' => [self::LIBRARY]],
      'button' => [
        '#type' => 'html_tag',
        '#tag' => 'button',
        '#value' => t('Use a browser wallet'),
        '#attributes' => [
          'type' => 'button',
          'class' => ['ln-signin-wallet__button'],
          'data-ln-wallet' => '',
        ],
      ],
      'note' => [
        '#type' => 'html_tag',
        '#tag' => 'p',
        '#value' => '',
        '#attributes' => [
          'class' => ['ln-signin-wallet__note'],
          'role' => 'status',
          'data-ln-wallet-note' => '',
        ],
      ],
    ] + $cache;
  }

}
