/**
 * @file
 * Makes the search cover behave as a dialog for keyboard and screen readers.
 *
 * Open Social's navbar-search.js opens the cover (body.mode-search) and puts
 * focus in its field, and closes it on Escape or its close button; it does not
 * keep focus inside the cover, and on close focus is lost. While the cover is
 * open, this makes the rest of the page inert, so neither Tab nor a screen
 * reader reaches what lies behind it, and Tab and Shift+Tab wrap between the
 * cover's own controls. When the cover closes, however it closed, focus goes
 * back to the control that opened it.
 */
((Drupal, once) => {
  const OPENERS = '.navbar__open-search-block, .main-navigation__open-search';
  const FOCUSABLE = 'a[href], button:not([disabled]), input:not([type="hidden"]):not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

  Drupal.behaviors.localnodesSearchTakeOver = {
    attach(context) {
      once('ln-search-take-over', 'form.search-take-over', context).forEach((form) => {
        const body = document.body;
        let opener = null;
        let made = [];
        let open = body.classList.contains('mode-search');

        const stops = () => Array.from(form.querySelectorAll(FOCUSABLE))
          .filter((el) => el.getClientRects().length > 0);

        // Every sibling of the cover and of each of its ancestors, up to the
        // body, becomes inert; only what was not inert already is undone.
        const shut = () => {
          made = [];
          for (let node = form; node && node !== body; node = node.parentElement) {
            Array.from(node.parentElement ? node.parentElement.children : []).forEach((sibling) => {
              if (sibling !== node && !sibling.inert && !['SCRIPT', 'STYLE', 'LINK'].includes(sibling.tagName)) {
                sibling.inert = true;
                made.push(sibling);
              }
            });
          }
        };
        const free = () => {
          made.forEach((el) => { el.inert = false; });
          made = [];
        };

        document.addEventListener('click', (event) => {
          const target = event.target.closest(OPENERS);
          if (target) {
            opener = target;
          }
        }, true);

        document.addEventListener('keydown', (event) => {
          if (event.key !== 'Tab' || !body.classList.contains('mode-search')) {
            return;
          }
          const items = stops();
          if (items.length === 0) {
            return;
          }
          const first = items[0];
          const last = items[items.length - 1];
          const active = document.activeElement;
          if (!form.contains(active)) {
            event.preventDefault();
            (event.shiftKey ? last : first).focus();
          }
          else if (event.shiftKey && active === first) {
            event.preventDefault();
            last.focus();
          }
          else if (!event.shiftKey && active === last) {
            event.preventDefault();
            first.focus();
          }
        });

        const follow = () => {
          const now = body.classList.contains('mode-search');
          if (now === open) {
            return;
          }
          open = now;
          if (now) {
            shut();
            return;
          }
          free();
          if (opener && opener.isConnected) {
            opener.focus();
          }
        };
        new MutationObserver(follow).observe(body, { attributes: true, attributeFilter: ['class'] });
        if (open) {
          shut();
        }
      });
    },
  };
})(Drupal, once);
