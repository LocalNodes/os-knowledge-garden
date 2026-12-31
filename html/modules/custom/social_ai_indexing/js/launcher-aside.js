/**
 * @file
 * Moves the closed round "AI" button aside while someone reads down a page.
 *
 * On a phone it is fixed in the bottom right corner, where cards keep their
 * menus, likes and "send" buttons. Scrolling down moves it out of the way;
 * scrolling up, or reaching either end of the page, brings it back. The style
 * (css/deepchat.css) does this under 600px only, and never while the keyboard
 * is on the button or the chat is open.
 */
((Drupal, once) => {
  'use strict';

  // Less than this is a resting thumb, not a scroll.
  const STEP = 8;

  Drupal.behaviors.lnLauncherAside = {
    attach(context) {
      once('ln-launcher-aside', '.ai-deepchat.chat-container', context).forEach((launcher) => {
        let last = window.scrollY;
        window.addEventListener('scroll', () => {
          const now = window.scrollY;
          const end = document.documentElement.scrollHeight - window.innerHeight;
          if (now <= 0 || now >= end - STEP || !launcher.classList.contains('chat-collapsed')) {
            launcher.classList.remove('ln-aside');
          }
          else if (Math.abs(now - last) < STEP) {
            return;
          }
          else {
            launcher.classList.toggle('ln-aside', now > last);
          }
          last = now;
        }, { passive: true });
      });
    },
  };
})(Drupal, once);
