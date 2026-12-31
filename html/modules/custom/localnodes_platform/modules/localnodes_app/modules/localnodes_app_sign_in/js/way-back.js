/**
 * @file
 * The way back to the vote or payment that the phone app opened.
 *
 * A name or the help link on that page leads to an ordinary page of the site,
 * in the same sheet. The site says which vote or payment it is, and the tab
 * remembers its address for those pages: no choice, amount or sign-in.
 */

((Drupal, drupalSettings, once) => {
  const KEY = 'localnodes_app_sign_in.opened';
  const WORDS = {
    vote: () => Drupal.t('Back to the vote'),
    payment: () => Drupal.t('Back to the payment'),
  };

  /** Keeps this and nothing older. A browser may refuse to. */
  const keep = (value) => {
    try {
      window.sessionStorage.removeItem(KEY);
      if (value) {
        window.sessionStorage.setItem(KEY, JSON.stringify(value));
      }
    }
    catch (error) {
      // Then there is no way back to offer.
    }
  };

  const kept = () => {
    try {
      return JSON.parse(window.sessionStorage.getItem(KEY));
    }
    catch (error) {
      return null;
    }
  };

  /**
   * What the tab remembers for the person signed in now, or null.
   *
   * What was opened signed out belongs to whoever signs in next. Anything else
   * is forgotten when the account changes or signs out.
   */
  const remembered = (uid) => {
    const last = kept();
    if (last && last.uid !== uid) {
      keep(last.uid === 0 ? { ...last, uid } : null);
      return kept();
    }
    return last;
  };

  Drupal.behaviors.localnodesAppWayBack = {
    attach(context) {
      once('ln-way-back', 'body', context).forEach((body) => {
        const uid = Number(drupalSettings.user.uid);
        const opened = drupalSettings.localnodesAppOpened;
        if (opened) {
          keep({ ...opened, uid });
          return;
        }
        const last = remembered(uid);
        const main = body.querySelector('main');
        if (!last || !WORDS[last.for] || !main) {
          return;
        }
        const words = WORDS[last.for]();
        // A page may have its own way back to the same place, out of the sheet.
        const [path] = last.address.split('?');
        const own = [...main.querySelectorAll('a')].find((link) => link.textContent.trim() === words && link.pathname === path);
        if (own) {
          own.href = last.address;
          return;
        }
        const back = document.createElement('a');
        back.className = 'btn btn-default ln-way-back';
        back.href = last.address;
        back.textContent = words;
        main.prepend(back);
      });
    },
  };
})(Drupal, drupalSettings, once);
