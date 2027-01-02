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
    const ticket = result.emailTicket;
    if (!ticket) {
      return;
    }
    const share = async () => {
      // A "no" and an account without an email both reject.
      const email = await waap.requestEmail().catch(() => '');
      await fetch(Drupal.url('user/share-email'), {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ ticket, email: typeof email === 'string' ? email : '' }),
      });
    };
    waitUntil(Promise.race([share(), new Promise((resolve) => { setTimeout(resolve, PATIENCE); })]).catch(() => {}));
  });
})(Drupal);
