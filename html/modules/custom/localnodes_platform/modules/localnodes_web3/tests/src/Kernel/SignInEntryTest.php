<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_web3\Kernel;

use Drupal\block\Entity\Block;
use Drupal\block_content\Entity\BlockContent;
use Drupal\block_content\Entity\BlockContentType;
use Drupal\Core\Entity\Entity\EntityViewDisplay;
use Drupal\Core\Form\FormState;
use Drupal\Core\Render\Element;
use Drupal\field\Entity\FieldConfig;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\KernelTests\KernelTestBase;
use Drupal\localnodes_web3\EmailLink;
use Drupal\localnodes_web3\SignIn;
use Drupal\user\Entity\User;
use Symfony\Component\HttpFoundation\Request;

/**
 * Signed-out visitors meet the sign-in button, not "Sign up" and "Login".
 *
 * With the sign-in on (siwe_login_waap), which is a site with funds on:
 * - the log-in page (core's user_login_form, or Open Social's
 *   social_user_login_form) and the sign-up page offer, in this order, a
 *   "Sign in" button with the help link, "Use a browser wallet", "Email me a
 *   sign-in link" and a quiet "Manager sign-in";
 * - the log-in page does not show members the password form; "Manager
 *   sign-in" opens the same page with ?manager=1, which shows it;
 * - the front-page welcome block shows the same choices in place of its
 *   stored "Sign up" and "Login" buttons.
 * Without it, every form and the welcome block are left as they are.
 *
 * With siwe_login_waap's show_siwe_wallet_button on, which this module's
 * install turns on, both places add a quiet "Use a browser wallet" below the
 * main button, and the top-bar block is marked so its own wallet button is
 * hidden there.
 *
 * localnodes_web3, localnodes_platform and siwe_login_waap are added with
 * enableModules(), as in SafetyHelpLinksTest: their .info.yml dependencies
 * pull in Open Social, which a Kernel test can't boot.
 *
 * @group localnodes_web3
 */
final class SignInEntryTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'field',
    'link',
    'text',
    'filter',
    'block',
    'block_content',
    'siwe_login',
  ];

  /**
   * The help link's words.
   */
  private const HELP = 'Hacked or phished? Get help';

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installConfig(['system', 'user', 'filter']);
    $this->installEntitySchema('user');
    $this->installEntitySchema('block_content');
    $this->installSchema('user', ['users_data']);

    // The welcome block's shape in social_core: a link field with the two
    // stored buttons.
    BlockContentType::create(['id' => 'hero_call_to_action_block', 'label' => 'Hero call to action block'])->save();
    FieldStorageConfig::create([
      'field_name' => 'field_call_to_action_link',
      'entity_type' => 'block_content',
      'type' => 'link',
      'cardinality' => -1,
    ])->save();
    FieldConfig::create([
      'field_name' => 'field_call_to_action_link',
      'entity_type' => 'block_content',
      'bundle' => 'hero_call_to_action_block',
      'label' => 'Call to action',
    ])->save();
    EntityViewDisplay::create([
      'targetEntityType' => 'block_content',
      'bundle' => 'hero_call_to_action_block',
      'mode' => 'default',
      'status' => TRUE,
    ])->setComponent('field_call_to_action_link', ['type' => 'link', 'label' => 'hidden'])->save();
    BlockContent::create([
      'type' => 'hero_call_to_action_block',
      'info' => 'Welcome',
      'field_call_to_action_link' => [
        ['uri' => 'internal:/user/register', 'title' => 'Sign up'],
        ['uri' => 'internal:/user/login', 'title' => 'Login'],
      ],
    ])->save();
  }

  /**
   * The log-in page leads with the button; members get no password form.
   */
  public function testLoginFormLeadsWithTheButton(): void {
    $this->signInOn();
    $form = $this->container->get('form_builder')->getForm('Drupal\user\Form\UserLoginForm');
    $this->assertArrayHasKey('ln_signin', $form);

    $xpath = $this->dom($this->container->get('renderer')->renderInIsolation($form));
    $wrap = $xpath->query('//*[@data-ln-signin-wrap]');
    $this->assertSame(1, $wrap->length);
    $this->assertTrue($wrap->item(0)->hasAttribute('hidden'), 'Hidden until the script finds the top-bar sign-in.');
    $button = $xpath->query('//*[@data-ln-signin-wrap]//button[@data-ln-signin]');
    $this->assertSame(1, $button->length);
    $this->assertSame('Sign in', trim($button->item(0)->textContent));
    $this->assertSame('button', $button->item(0)->getAttribute('type'), 'It never submits a form.');
    $this->assertSame(1, $xpath->query('//*[contains(@class, "ln-signin__help")]//a[normalize-space(.)="' . self::HELP . '"]')->length, 'The help link, at the foot.');
    // The email link sits outside the hidden wrapper: a page whose top-bar
    // sign-in never loads still shows it.
    $this->assertSame(0, $xpath->query('//*[@data-ln-signin-wrap]//*[contains(@class, "ln-signin__email")]')->length);
    $email = $xpath->query('//*[contains(@class, "ln-signin-entry")]/*[contains(@class, "ln-signin__email")]//a');
    $this->assertSame(1, $email->length);
    $this->assertSame('Email me a sign-in link', trim($email->item(0)->textContent));
    $this->assertStringEndsWith('/user/email-link', $email->item(0)->getAttribute('href'));
    $this->assertStringNotContainsString('password', strtolower($xpath->document->textContent), 'No password line.');
    // In that order: button, email link, manager link.
    $this->assertSame(1, $xpath->query('//*[@data-ln-signin-wrap]/following-sibling::*[contains(@class, "ln-signin__email")]/following-sibling::*[contains(@class, "ln-signin__manager")]')->length);
    $this->assertSame(0, $xpath->query('//input[@type="password"]')->length, 'No password field for members.');
    $this->assertSame(0, $xpath->query('//input[@name="name"]')->length, 'No username field for members.');
    $this->assertSame(0, $xpath->query('//*[@id="siwe-login-waap"]')->length, 'No second sign-in mount on the page body.');
  }

  /**
   * On a funds site the order is button, wallet, emailed link, manager link.
   *
   * For core's log-in form and for Open Social's, which is the one the
   * log-in page serves.
   */
  public function testFundsSiteOrderAndManagerLink(): void {
    $this->signInOn();
    $this->walletButtonOn();
    foreach ($this->loginForms() as $id => $form) {
      $this->assertSame(['sign_in', 'wallet', 'failed', 'email_link', 'account', 'manager_link', 'help'], Element::children($form['ln_signin'], TRUE), $id);
      $this->assertContains('url.query_args:manager', $form['#cache']['contexts'], $id);
      $hidden = $id === 'social_user_login_form' ? ['username_login', 'actions'] : ['name', 'pass', 'actions'];
      foreach ($hidden as $key) {
        $this->assertFalse($form[$key]['#access'], "$id: $key is not shown to members.");
      }
      $link = $form['ln_signin']['manager_link']['link'];
      $this->assertSame('Manager sign-in', (string) $link['#title'], $id);
      $this->assertSame('/user/login?manager=1', $link['#url']->toString(), $id);

      $xpath = $this->dom($this->container->get('renderer')->renderInIsolation($form));
      $this->assertSame(0, $xpath->query('//input[@type="password"]')->length, $id);
      $this->assertSame(0, $xpath->query('//*[contains(@class, "ln-signin__or")]')->length, "$id: no 'Or use a password'.");
      $manager = $xpath->query('//*[contains(@class, "ln-signin__manager")]//a');
      $this->assertSame(1, $manager->length, $id);
      $this->assertSame('Manager sign-in', trim($manager->item(0)->textContent), $id);
      $this->assertStringNotContainsString('btn', $manager->item(0)->getAttribute('class'), "$id: a quiet link.");
      $order = array_map(
        fn ($node) => $node->getAttribute('class'),
        iterator_to_array($xpath->query('//*[contains(@class, "ln-signin-entry")]/*')),
      );
      $this->assertSame(['ln-signin', 'ln-signin-wallet', 'ln-signin__failed', 'ln-signin__email', 'ln-signin__account', 'ln-signin__manager', 'ln-signin__help'], array_map(fn ($c) => explode(' ', $c)[0], $order), $id);
    }
  }

  /**
   * The choices sit in one white card, the help link small at its foot.
   *
   * The card is Open Social's own form card (card, card__block), the one
   * its "Reset your password" form uses.
   */
  public function testChoicesInOneCardHelpAtTheFoot(): void {
    $this->signInOn();
    foreach ($this->loginForms() as $id => $form) {
      $xpath = $this->dom($this->container->get('renderer')->renderInIsolation($form));
      $card = $xpath->query('//*[contains(concat(" ", @class, " "), " ln-signin-entry ")][contains(concat(" ", @class, " "), " card ")][contains(concat(" ", @class, " "), " card__block ")]');
      $this->assertSame(1, $card->length, "$id: one card.");
      $help = $xpath->query('//*[contains(@class, "ln-signin__help")]//a');
      $this->assertSame(1, $help->length, $id);
      $this->assertSame('Hacked or phished? Get help', trim($help->item(0)->textContent), $id);
      $this->assertSame(0, $xpath->query('//*[@data-ln-signin-wrap]//*[contains(@class, "ln-safety-help-link")]')->length, "$id: not under the button.");
      $this->assertSame(1, $xpath->query('//*[contains(@class, "ln-signin-entry")]/*[last()][contains(@class, "ln-signin__help")]')->length, "$id: last in the card.");
    }
  }

  /**
   * One word: the page is called "Sign in", as its button is.
   */
  public function testPageTitleIsSignIn(): void {
    $this->signInOn();
    $this->container->get('router.builder')->rebuild();
    $route = $this->container->get('router.route_provider')->getRouteByName('user.login');
    $this->assertSame('Sign in', $route->getDefault('_title'));
  }

  /**
   * The line for a sign-in that does not open: empty, its words held.
   *
   * With the emailed link on it offers the link; off, it says to try again.
   * Either way it names no network or wallet.
   */
  public function testFailedLineWords(): void {
    $this->signInOn();
    $words = [
      TRUE => "Sign-in didn't open here. We can email you a link instead.",
      FALSE => "Sign-in didn't open here. Please try again in a few minutes.",
    ];
    foreach ($words as $on => $text) {
      $this->config(EmailLink::SETTINGS)->set('email_link', $on)->save();
      $forms = ['log-in page' => $this->container->get('form_builder')->getForm('Drupal\user\Form\UserLoginForm')];
      foreach ($forms + ['welcome block' => NULL] as $where => $form) {
        $html = $form === NULL ? $this->renderWelcome() : $this->container->get('renderer')->renderInIsolation($form);
        $xpath = $this->dom($html);
        $areas = $xpath->query('//*[@data-ln-signin-area]');
        $this->assertSame(1, $areas->length, $where);
        $note = $xpath->query('//*[@data-ln-signin-area]//p[@data-ln-signin-failed]');
        $this->assertSame(1, $note->length, $where);
        $this->assertSame($text, $note->item(0)->getAttribute('data-ln-signin-failed'), $where);
        $this->assertSame('', trim($note->item(0)->textContent), "$where: empty until the script writes it in.");
        $this->assertSame('status', $note->item(0)->getAttribute('role'), $where);
      }
      $this->assertContains('config:' . EmailLink::SETTINGS, SignIn::failedNote()['#cache']['tags']);
    }
  }

  /**
   * "Manager sign-in" opens the log-in page with the password form.
   */
  public function testManagerLinkShowsPasswordForm(): void {
    $this->signInOn();
    $this->walletButtonOn();
    $request = Request::create('/user/login', 'GET', ['manager' => '1']);
    $request->setSession($this->container->get('session'));
    $this->container->get('request_stack')->push($request);
    foreach ($this->loginForms() as $id => $form) {
      $this->assertArrayNotHasKey('manager_link', $form['ln_signin'], "$id: the manager view has no link to itself.");
      $this->assertContains('url.query_args:manager', $form['#cache']['contexts'], $id);
      $xpath = $this->dom($this->container->get('renderer')->renderInIsolation($form));
      $this->assertSame(1, $xpath->query('//input[@type="password"]')->length, $id);
      $this->assertSame(1, $xpath->query('//input[@type="submit"][@value="Sign in"]')->length, "$id: the password form's button says Sign in.");
      $this->assertStringNotContainsString('Log in', $xpath->document->textContent, "$id: one word, Sign in.");
      $this->assertSame(1, $xpath->query('//*[@data-ln-signin-wrap]//button[@data-ln-signin]')->length, "$id: the sign-in stays above it.");
    }
  }

  /**
   * A password posted to the members' log-in page signs nobody in.
   *
   * The form there has no password field and no button, so a posted
   * password is not read. The wallet proof, not this, is what guards funds
   * and votes.
   */
  public function testPasswordPostIgnoredForMembers(): void {
    $this->signInOn();
    $this->assertNotSame(303, $this->postPassword('/user/login'));
    $this->assertTrue($this->container->get('current_user')->isAnonymous());
  }

  /**
   * A password posted from the manager view signs in.
   */
  public function testPasswordPostSignsInFromManagerView(): void {
    $this->signInOn();
    $this->assertSame(303, $this->postPassword('/user/login?manager=1'));
    $this->assertSame('manager', $this->container->get('current_user')->getAccountName());
  }

  /**
   * Open Social's log-in form and the sign-up form get it too.
   */
  public function testOpenSocialLoginAndSignUpForms(): void {
    $this->signInOn();
    $this->assertSame(['user_login_form', 'social_user_login_form', 'user_register_form'], SignIn::FORM_IDS);
    foreach (['social_user_login_form', 'user_register_form'] as $id) {
      $form = ['pass' => ['#type' => 'password']];
      localnodes_web3_form_alter($form, new FormState(), $id);
      $this->assertArrayHasKey('ln_signin', $form, $id);
      $this->assertArrayHasKey('pass', $form, $id);
    }
    $form = [];
    localnodes_web3_form_alter($form, new FormState(), 'user_pass');
    // Every form varies by route and role for the proven-session mark.
    unset($form['#cache']);
    $this->assertSame([], $form, 'Other forms are left alone.');
  }

  /**
   * An administrator adding an account gets no button on the sign-up form.
   */
  public function testAdminAddingAnAccountGetsNoButton(): void {
    $this->signInOn();
    $admin = User::create(['name' => 'admin', 'status' => 1]);
    $admin->save();
    $this->container->get('current_user')->setAccount($admin);
    $form = [];
    localnodes_web3_form_alter($form, new FormState(), 'user_register_form');
    // Every form varies by route and role for the proven-session mark.
    unset($form['#cache']);
    $this->assertSame([], $form);
  }

  /**
   * Without the sign-in, the forms are left as they are.
   */
  public function testNoSignInNoButton(): void {
    $this->enableModules(['localnodes_platform', 'localnodes_web3']);
    $this->container->get('router.builder')->rebuild();
    $form = $this->container->get('form_builder')->getForm('Drupal\user\Form\UserLoginForm');
    $this->assertArrayNotHasKey('ln_signin', $form);
    $this->assertStringContainsString('Sign up', $this->renderWelcome());
    $this->assertStringContainsString('/user/register', $this->renderWelcome());
  }

  /**
   * With the emailed link off, neither place offers it; nothing else changes.
   */
  public function testEmailLinkOffIsNotOffered(): void {
    $this->signInOn();
    $this->config(EmailLink::SETTINGS)->set('email_link', FALSE)->save();

    $form = $this->container->get('form_builder')->getForm('Drupal\user\Form\UserLoginForm');
    $xpath = $this->dom($this->container->get('renderer')->renderInIsolation($form));
    $this->assertSame(0, $xpath->query('//a[contains(@href, "/user/email-link")]')->length, 'No emailed link while it is off.');
    $this->assertContains('config:' . EmailLink::SETTINGS, $form['ln_signin']['email_link']['#cache']['tags'], 'Switching it on shows the link on the next render.');
    $this->assertSame(0, $xpath->query('//*[contains(@class, "ln-signin__email")]')->length);
    $this->assertSame(1, $xpath->query('//*[@data-ln-signin-wrap]//button[@data-ln-signin]')->length, 'The button stays.');
    $this->assertSame(1, $xpath->query('//*[@data-ln-signin-wrap]/following-sibling::*[contains(@class, "ln-signin__manager")]')->length, 'The manager link follows the button.');
    $this->assertSame(0, $xpath->query('//input[@name="name"]')->length, 'Still no password form for members.');

    $xpath = $this->dom($this->renderWelcome());
    $links = $xpath->query('//*[contains(@class, "hero-cta-wrapper")]//a');
    $this->assertSame(['Sign in', 'I already have an account here', 'Manager sign-in'], array_map(fn ($a) => trim($a->textContent), iterator_to_array($links)));
  }

  /**
   * The welcome block: "Sign in" and quiet links, no "Sign up", no password.
   */
  public function testWelcomeBlockShowsSignIn(): void {
    $this->signInOn();
    $xpath = $this->dom($this->renderWelcome());

    $links = $xpath->query('//*[contains(@class, "hero-cta-wrapper")]//a');
    $this->assertSame(4, $links->length);
    $this->assertSame('Sign in', trim($links->item(0)->textContent));
    $this->assertTrue($links->item(0)->hasAttribute('data-ln-signin'), 'Sign in opens the top-bar sign-in.');
    $this->assertStringEndsWith('/user/login', $links->item(0)->getAttribute('href'), 'Without the script it still leads to the log-in page.');
    $this->assertStringContainsString('btn-primary', $links->item(0)->getAttribute('class'));

    $this->assertSame('Email me a sign-in link', trim($links->item(1)->textContent));
    $this->assertFalse($links->item(1)->hasAttribute('data-ln-signin'));
    $this->assertStringEndsWith('/user/email-link', $links->item(1)->getAttribute('href'));
    $this->assertStringNotContainsString('btn', $links->item(1)->getAttribute('class'));
    $this->assertSame('/user/login?account=1', $links->item(2)->getAttribute('href'));

    $this->assertSame('Manager sign-in', trim($links->item(3)->textContent));
    $this->assertStringEndsWith('/user/login?manager=1', $links->item(3)->getAttribute('href'));
    $this->assertStringNotContainsString('btn', $links->item(3)->getAttribute('class'), 'A quiet text link, not a button.');

    $this->assertSame(0, $xpath->query('//a[contains(@href, "/user/register")]')->length, 'No Sign up.');
    $this->assertStringNotContainsString('Use a password', $xpath->document->textContent);
    // The stored links are kept, for when the sign-in is off.
    $stored = BlockContent::load(1)->get('field_call_to_action_link')->getValue();
    $this->assertSame('internal:/user/register', $stored[0]['uri']);
  }

  /**
   * The welcome block on a funds site: sign in, wallet, emailed link, manager.
   */
  public function testWelcomeBlockFundsOrder(): void {
    $this->signInOn();
    $this->walletButtonOn();
    $links = SignIn::heroLinks();
    $this->assertArrayNotHasKey('password', $links);
    $this->assertSame(['sign_in', 'wallet', 'failed', 'email_link', 'account', 'manager_link'], Element::children($links, TRUE));
    $xpath = $this->dom($this->renderWelcome());
    $order = array_map(
      fn ($node) => explode(' ', $node->getAttribute('class') ?: 'btn')[0],
      iterator_to_array($xpath->query('//*[contains(@class, "hero-cta-wrapper")]/*')),
    );
    $this->assertSame(['btn', 'ln-signin-wallet', 'ln-signin__failed', 'ln-signin-hero__email', 'ln-signin-hero__account', 'ln-signin-hero__manager'], $order);
  }

  /**
   * The install turns the wallet button on, once, and only where it exists.
   */
  public function testInstallShowsTheWalletButton(): void {
    $this->enableModules(['localnodes_platform', 'localnodes_web3']);
    $this->container->get('module_handler')->loadInclude('localnodes_web3', 'install');
    // No siwe_login_waap settings yet: nothing is made up.
    _localnodes_web3_show_wallet_button();
    $this->assertTrue($this->config('siwe_login_waap.settings')->isNew());

    $this->signInOn();
    $this->assertFalse($this->config('siwe_login_waap.settings')->get('show_siwe_wallet_button'), 'siwe_login_waap ships it off.');
    _localnodes_web3_show_wallet_button();
    $this->assertTrue($this->config('siwe_login_waap.settings')->get('show_siwe_wallet_button'));
    $this->assertSame('production', $this->config('siwe_login_waap.settings')->get('environment'), 'Its other settings are kept.');
    _localnodes_web3_show_wallet_button();
    $this->assertTrue($this->config('siwe_login_waap.settings')->get('show_siwe_wallet_button'));
  }

  /**
   * Switched off, there is no wallet choice on the log-in page or the block.
   */
  public function testNoWalletChoiceWhenSwitchedOff(): void {
    $this->signInOn();
    $form = $this->container->get('form_builder')->getForm('Drupal\user\Form\UserLoginForm');
    $html = (string) $this->container->get('renderer')->renderInIsolation($form);
    $this->assertStringNotContainsString('data-ln-wallet', $html);
    $this->assertStringNotContainsString('Use a browser wallet', $html);
    $this->assertStringNotContainsString('Use a browser wallet', $this->renderWelcome());
  }

  /**
   * The log-in page: "Use a browser wallet" under the button, quiet.
   */
  public function testWalletChoiceOnTheLoginPage(): void {
    $this->signInOn();
    $this->walletButtonOn();
    $form = $this->container->get('form_builder')->getForm('Drupal\user\Form\UserLoginForm');
    $xpath = $this->dom($this->container->get('renderer')->renderInIsolation($form));

    $wrap = $xpath->query('//*[@data-ln-wallet-wrap]');
    $this->assertSame(1, $wrap->length);
    $this->assertTrue($wrap->item(0)->hasAttribute('hidden'), 'Hidden until the script finds the wallet button.');
    $button = $xpath->query('//*[@data-ln-wallet-wrap]//button[@data-ln-wallet]');
    $this->assertSame(1, $button->length);
    $this->assertSame('Use a browser wallet', trim($button->item(0)->textContent));
    $this->assertSame('button', $button->item(0)->getAttribute('type'), 'It never submits the password form.');
    $this->assertStringNotContainsString('btn', $button->item(0)->getAttribute('class'), 'A quiet text button.');
    $note = $xpath->query('//*[@data-ln-wallet-wrap]//p[@data-ln-wallet-note]');
    $this->assertSame(1, $note->length);
    $this->assertSame('status', $note->item(0)->getAttribute('role'));
    $this->assertSame('', trim($note->item(0)->textContent));
    // After the main button, before the email link: it never pushes Sign in
    // down.
    $this->assertSame(1, $xpath->query('//*[@data-ln-signin-wrap]/following-sibling::*[@data-ln-wallet-wrap]/following-sibling::*[contains(@class, "ln-signin__email")]')->length);
  }

  /**
   * The welcome block: "Use a browser wallet" right after "Sign in".
   */
  public function testWalletChoiceInTheWelcomeBlock(): void {
    $this->signInOn();
    $this->walletButtonOn();
    $xpath = $this->dom($this->renderWelcome());
    $this->assertSame(4, $xpath->query('//*[contains(@class, "hero-cta-wrapper")]//a')->length, 'The links are unchanged.');
    $button = $xpath->query('//*[contains(@class, "hero-cta-wrapper")]/*[@data-ln-wallet-wrap][following-sibling::a[contains(@class, "ln-signin-hero__email")]]//button[@data-ln-wallet]');
    $this->assertSame(1, $button->length);
    $this->assertSame('Use a browser wallet', trim($button->item(0)->textContent));
  }

  /**
   * In the top bar the block is marked, so its wallet button is hidden there.
   */
  public function testTopBarHidesItsWalletButton(): void {
    $this->signInOn();
    $this->walletButtonOn();
    $this->installConfig(['block']);
    $this->container->get('theme_installer')->install(['stark']);
    foreach (['header' => 1, 'content' => 0] as $region => $marked) {
      $block = Block::create([
        'id' => 'siwe_login_' . $region,
        'plugin' => 'siwe_login_block',
        'theme' => 'stark',
        'region' => $region,
        'settings' => ['label' => 'SIWE Login', 'label_display' => FALSE, 'provider' => 'siwe_login'],
      ]);
      $block->save();
      $build = $this->container->get('entity_type.manager')->getViewBuilder('block')->view($block);
      $xpath = $this->dom($this->container->get('renderer')->renderInIsolation($build));
      $this->assertSame(1, $xpath->query('//*[@id="siwe-login-button"]')->length, "$region: the wallet button stays in the page.");
      $this->assertSame($marked, $xpath->query('//*[contains(concat(" ", @class, " "), " ln-signin-topbar ")]//*[@id="siwe-login-button"]')->length, $region);
    }
  }

  /**
   * Posts a manager's name and password to a log-in address.
   *
   * @return int
   *   The answer's status code; 303 is a sign-in.
   */
  private function postPassword(string $path): int {
    User::create(['name' => 'manager', 'mail' => 'manager@example.com', 'pass' => 'a-password', 'status' => 1])->save();
    $post = ['name' => 'manager', 'pass' => 'a-password', 'form_id' => 'user_login_form', 'op' => 'Log in'];
    return $this->container->get('http_kernel')->handle(Request::create($path, 'POST', $post))->getStatusCode();
  }

  /**
   * Core's and Open Social's log-in forms, built by the form builder.
   *
   * Open Social's form class is loaded from its module folder without
   * enabling social_user, which a Kernel test can't boot.
   *
   * @return array<string, array<string, mixed>>
   *   The built forms, by form id.
   */
  private function loginForms(): array {
    $this->container->get('class_loader')->addPsr4('Drupal\\social_user\\', $this->root . '/profiles/contrib/social/modules/social_features/social_user/src');
    $builder = $this->container->get('form_builder');
    return [
      'user_login_form' => $builder->getForm('Drupal\user\Form\UserLoginForm'),
      'social_user_login_form' => $builder->getForm('Drupal\social_user\Form\SocialUserLoginForm'),
    ];
  }

  /**
   * Turns siwe_login_waap's wallet button on.
   */
  private function walletButtonOn(): void {
    $this->config('siwe_login_waap.settings')->set('show_siwe_wallet_button', TRUE)->save();
  }

  /**
   * Turns the sign-in on, in the order a site lists the modules.
   *
   * The emailed link is switched on too, as the other tests here expect;
   * testEmailLinkOffIsNotOffered switches it off again.
   */
  private function signInOn(): void {
    $this->enableModules(['localnodes_platform', 'localnodes_web3', 'siwe_login_waap']);
    $this->installConfig(['siwe_login_waap']);
    $this->config(EmailLink::SETTINGS)->set('email_link', TRUE)->save();
    $this->container->get('router.builder')->rebuild();
    $this->assertTrue(SignIn::available());
  }

  /**
   * Renders the welcome block the way its block plugin does.
   */
  private function renderWelcome(): string {
    $build = $this->container->get('entity_type.manager')->getViewBuilder('block_content')->view(BlockContent::load(1));
    return (string) $this->container->get('renderer')->renderInIsolation($build);
  }

  /**
   * An XPath over an HTML fragment.
   */
  private function dom(string|\Stringable $html): \DOMXPath {
    $doc = new \DOMDocument();
    @$doc->loadHTML('<?xml encoding="utf-8"?><div>' . $html . '</div>');
    return new \DOMXPath($doc);
  }

}
