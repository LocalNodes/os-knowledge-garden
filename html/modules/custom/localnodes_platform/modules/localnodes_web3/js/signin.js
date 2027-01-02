/**
 * @file
 * Hands a click on a [data-ln-signin] control to the top-bar sign-in.
 *
 * The top-bar block holds the site's one sign-in ([data-siwe-login-waap]),
 * whose script adds its "Sign in" button once the connector has loaded. That
 * script comes from elsewhere and may never arrive, so a control only opens
 * the sign-in while that button is really there:
 *
 * - Until then, the welcome block's link stays a plain link to the log-in
 *   page, and the wrapper above the password form stays hidden.
 * - Once the button is there, the controls are marked ready: the wrapper
 *   shows, the link takes button semantics (Enter and Space), and a click
 *   clicks the top-bar button.
 * - When the sign-in does not open here, the sign-in area
 *   ([data-ln-signin-area]) says so in one plain line and offers "Email me a
 *   sign-in link", which gets the keyboard focus. That is when:
 *   - the button is not there ten seconds after the page is ready;
 *   - after a click on a control or on the top-bar button, the page shows
 *     an error message (the sign-in reports its failures only that way);
 *   - the button, or the whole top-bar block, is gone when a ready control
 *     is clicked;
 *   - or, twenty seconds after such a click, the page is still here: then
 *     the line and the link show without taking the focus, and the open
 *     sign-in is left alone.
 *   Nothing here sends a member to a password form. Once the area has said
 *   so, a click on a plain "Sign in" link offers the emailed link again
 *   instead of opening the log-in page.
 *
 * It also places the sign-in's "Opening sign-in…" line, which the connector
 * adds to the top of <main>, just under the fixed top bar (see signin.css).
 */
((Drupal, once) => {
  const BUTTON = '.siwe-login-waap__button';
  const READY = 'data-ln-signin-ready';

  /**
   * Puts the connector's waiting line just under the fixed top bar.
   */
  function placeWaiting(main) {
    const line = main.querySelector(':scope > .siwe-login-waap__waiting');
    const bar = document.querySelector('.navbar-fixed-top');
    if (line && bar) {
      line.style.top = `${Math.round(bar.getBoundingClientRect().bottom)}px`;
    }
  }

  /**
   * The top-bar sign-in's button, if it is in the page now.
   *
   * Looked up in the live document each time: the whole mount may have been
   * taken out after load, and a detached button opens nothing.
   */
  function liveButton() {
    const button = document.querySelector(`[data-siwe-login-waap] ${BUTTON}`);
    return button && button.isConnected ? button : null;
  }

  /**
   * How long the page waits for the sign-in's button, in milliseconds.
   */
  const LOAD_WAIT = 10000;

  /**
   * How long an opened sign-in may take before the emailed link is offered.
   */
  const OPEN_WAIT = 20000;

  /**
   * A Drupal message of the error type, as Drupal.Message and the server
   * write it.
   */
  const ERROR_MESSAGE = '[data-drupal-message-type="error"]';

  /**
   * The state attribute on a sign-in area: "failed" or "stalled".
   */
  const STATE = 'data-ln-signin-state';

  /**
   * Says in the area that the sign-in did not open, and offers the link.
   *
   * @param {HTMLElement} area
   *   A [data-ln-signin-area].
   * @param {boolean} failed
   *   TRUE when the sign-in failed: the emailed link takes the focus. FALSE
   *   when it is only slow: the focus stays where it is.
   */
  function offerEmailLink(area, failed) {
    if (area.getAttribute(STATE) !== 'failed') {
      area.setAttribute(STATE, failed ? 'failed' : 'stalled');
    }
    const note = area.querySelector('[data-ln-signin-failed]');
    if (note && note.textContent === '') {
      note.textContent = note.getAttribute('data-ln-signin-failed');
    }
    const link = area.querySelector('a[href$="/user/email-link"]');
    if (!failed || !link) {
      return;
    }
    // Only take the focus from the page itself or from the sign-in area, not
    // from a field the visitor is typing in.
    const active = document.activeElement;
    if (!active || active === document.body || area.contains(active) || active.closest('[data-siwe-login-waap]')) {
      link.focus();
    }
  }

  /**
   * Offers the emailed link in every sign-in area on the page.
   */
  function offerEverywhere(failed) {
    document.querySelectorAll('[data-ln-signin-area]').forEach((area) => offerEmailLink(area, failed));
  }

  /**
   * Marks a control ready (it opens the sign-in) or plain.
   */
  function setReady(control, ready) {
    control.toggleAttribute(READY, ready);
    const wrap = control.closest('[data-ln-signin-wrap]');
    if (wrap) {
      // Hiding the wrapper would drop the focus to the page; the sign-in is
      // gone, so the emailed link takes it instead.
      const hadFocus = !ready && wrap.contains(document.activeElement);
      wrap.hidden = !ready;
      const area = control.closest('[data-ln-signin-area]');
      if (hadFocus && area) {
        offerEmailLink(area, true);
      }
    }
    if (control.tagName === 'A') {
      if (ready) {
        control.setAttribute('role', 'button');
      }
      else {
        control.removeAttribute('role');
      }
    }
  }

  /**
   * After a click that opens the sign-in: watches for its failure.
   *
   * An error message anywhere on the page fails it; the sign-in puts its
   * message in Drupal's message area, which it may first create. Still on
   * the page after OPEN_WAIT, it is only slow: the link is offered, and an
   * error after that still fails it. Leaving the page, or the next click,
   * ends the watch.
   */
  let watching = null;
  function watchOpening() {
    if (!document.querySelector('[data-ln-signin-area]')) {
      return;
    }
    if (watching) {
      watching.stop();
    }
    const seen = new Set(document.querySelectorAll(ERROR_MESSAGE));
    const observer = new MutationObserver(() => {
      const fresh = [...document.querySelectorAll(ERROR_MESSAGE)].some((message) => !seen.has(message));
      if (fresh) {
        stop();
        offerEverywhere(true);
      }
    });
    const timer = window.setTimeout(() => offerEverywhere(false), OPEN_WAIT);
    function stop() {
      observer.disconnect();
      window.clearTimeout(timer);
      if (watching && watching.stop === stop) {
        watching = null;
      }
    }
    observer.observe(document.body, { childList: true, subtree: true });
    watching = { stop };
  }

  /**
   * siwe_login's wallet button (hidden in the top bar), if it is in the page.
   */
  function liveWallet() {
    const button = document.getElementById('siwe-login-button');
    return button && button.isConnected ? button : null;
  }

  /**
   * Whether siwe_login's wallet sign-in can take a click.
   *
   * Its button is written by the server, so it can be in the page while the
   * script that handles its click never loaded, or loaded without the
   * ethers library it signs with (from a CDN); a click would then do
   * nothing. All three have to be there. siwe_login sends no ready signal of
   * its own, so its behaviour being defined stands in for one: behaviours
   * attach only after every script on the page has run.
   */
  function walletReady() {
    return !!liveWallet() && !!Drupal.behaviors.siweLogin && typeof window.ethers !== 'undefined';
  }

  /**
   * "Use a browser wallet": shown once siwe_login's wallet sign-in is ready,
   * and a click is handed to it. When it is not, a plain line under the
   * other choices says so instead of a button that does nothing. With no
   * wallet in this browser the click says so under the choice; siwe_login
   * would only show a message at the top of the page, under the fixed top
   * bar.
   */
  Drupal.behaviors.localnodesWalletChoice = {
    attach(context) {
      once('ln-wallet', '[data-ln-wallet]', context).forEach((control) => {
        const wrap = control.closest('[data-ln-wallet-wrap]');
        const note = wrap?.querySelector('[data-ln-wallet-note]');
        const ready = walletReady();
        control.hidden = !ready;
        if (!ready && note) {
          note.textContent = Drupal.t('Signing in with a browser wallet is not available right now. Use Sign in instead.');
        }
        if (wrap) {
          wrap.hidden = false;
        }
        control.addEventListener('click', () => {
          const button = liveWallet();
          if (typeof window.ethereum === 'undefined' || !button) {
            if (note) {
              note.textContent = Drupal.t('No browser wallet was found in this browser. Add a wallet such as MetaMask and reload this page, or use Sign in instead.');
            }
            return;
          }
          if (note) {
            note.textContent = '';
          }
          if (!button.disabled) {
            button.click();
          }
        });
      });
    },
  };

  Drupal.behaviors.localnodesSignIn = {
    attach(context) {
      once('ln-signin-waiting', 'main, [role="main"]', context).forEach((main) => {
        new MutationObserver(() => placeWaiting(main)).observe(main, { childList: true });
      });
      // Any click that opens the sign-in, the top bar's own button included,
      // is watched. Capture phase: it runs before the click is handled.
      once('ln-signin-watch', 'body', context).forEach(() => {
        document.addEventListener('click', (event) => {
          const target = event.target instanceof Element ? event.target : null;
          if (target && target.closest(`[data-ln-signin][${READY}], ${BUTTON}`)) {
            watchOpening();
          }
        }, true);
        window.addEventListener('pagehide', () => watching?.stop());
        // It opened and worked; WaaP may now ask for the email (share-email.js).
        document.addEventListener('siweLoginWaap:signedIn', () => watching?.stop());
      });
      const controls = once('ln-signin', '[data-ln-signin]', context);
      if (!controls.length) {
        return;
      }
      let loadTimer = null;
      const sync = () => {
        const ready = !!liveButton();
        if (ready && loadTimer !== null) {
          window.clearTimeout(loadTimer);
          loadTimer = null;
        }
        let lost = false;
        controls.forEach((control) => {
          if (control.hasAttribute(READY) !== ready) {
            lost = lost || !ready;
            setReady(control, ready);
          }
        });
        // The sign-in was here and has gone. While one is open, its own
        // watch decides; otherwise the emailed link is offered now.
        if (lost && !watching) {
          offerEverywhere(true);
        }
      };
      sync();
      if (!liveButton()) {
        loadTimer = window.setTimeout(() => {
          loadTimer = null;
          if (!liveButton()) {
            offerEverywhere(true);
          }
        }, LOAD_WAIT);
      }
      // Watches the whole body, so that the mount itself going counts too.
      new MutationObserver(sync).observe(document.body, { childList: true, subtree: true });
      controls.forEach((control) => {
        control.addEventListener('click', (event) => {
          const area = control.closest('[data-ln-signin-area]');
          if (!control.hasAttribute(READY)) {
            // A plain link goes to the log-in page until the area has said
            // the sign-in does not open here; then it offers the link again.
            if (control.tagName !== 'A' || area?.getAttribute(STATE) === 'failed') {
              event.preventDefault();
              if (area) {
                offerEmailLink(area, true);
              }
            }
            return;
          }
          event.preventDefault();
          const button = liveButton();
          if (!button) {
            watching?.stop();
            setReady(control, false);
            offerEverywhere(true);
            return;
          }
          // A disabled button means a sign-in is already open.
          if (!button.disabled) {
            button.click();
          }
        });
        if (control.tagName === 'A') {
          // A link acting as a button also answers to Space.
          control.addEventListener('keydown', (event) => {
            if (event.key === ' ' && control.hasAttribute(READY)) {
              event.preventDefault();
              control.click();
            }
          });
        }
      });
    },
  };
})(Drupal, once);
