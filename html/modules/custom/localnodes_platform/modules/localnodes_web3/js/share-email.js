/**
 * @file
 * Asks WaaP once for the member's email, right after it signed them in.
 *
 * WaaP shows its own question. Whatever goes wrong, or a "no", is silent: the
 * member is signed in either way.
 */
((Drupal) => {
  const PATIENCE = 120000;

  document.addEventListener('siweLoginWaap:signedIn', (event) => {
    const { waap, result, waitUntil } = event.detail;
    if (!result.askEmail) {
      return;
    }
    const share = async () => {
      const email = await waap.requestEmail();
      if (typeof email !== 'string' || !email) {
        return;
      }
      const token = await (await fetch(Drupal.url('session/token'), { credentials: 'same-origin' })).text();
      await fetch(Drupal.url('user/share-email'), {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': token },
        body: JSON.stringify({ email }),
      });
    };
    waitUntil(Promise.race([share(), new Promise((resolve) => { setTimeout(resolve, PATIENCE); })]).catch(() => {}));
  });
})(Drupal);
