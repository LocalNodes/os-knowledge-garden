/**
 * How the app talks to the WaaP wallet, the way a website does: the community's site has an empty page, and the app puts
 * WaaP's own frame in it. So WaaP sees which community asks, and keeps checking that a sign-in text names that one.
 * The app never sees a key or a code: people type those into WaaP's frame, and only the answers come back.
 */
export const WALLET = 'https://waap.xyz';

/** The empty page, on the community's own site. It marks itself with a meta tag of this name. */
export const HOLDER = 'app-wallet';
export const holderOf = (site: string) => `https://${site}/${HOLDER}`;

/**
 * Runs in the empty page, and only there. It opens the wallet in a frame and passes messages both ways: to the app with
 * this visit's key, and to the frame only while WaaP is in it. Nothing else in the page or the frame is listened to, and
 * nothing before the frame has loaded, so that a page that is still being replaced can't take a request along.
 */
export const listen = (key: string, site: string) => `(function () {
  var key = ${JSON.stringify(key)}, wallet = ${JSON.stringify(WALLET)};
  if (window.__localnodes || window !== window.top || location.href !== ${JSON.stringify(holderOf(site))}) return;
  var app = window.ReactNativeWebView;
  var pass = function (message) { app.postMessage(JSON.stringify({ key: key, message: message })); };
  if (!document.querySelector('meta[name="${HOLDER}"]')) return pass({ messageType: 'gone' });
  var frame = document.createElement('iframe');
  var loads = 0;
  frame.onload = function () { if (++loads > 1) pass({ messageType: 'gone' }); };
  window.addEventListener('message', function (event) {
    if (loads !== 1 || event.source !== frame.contentWindow || event.origin !== wallet) return;
    if (event.data && typeof event.data === 'object') pass(event.data);
  });
  window.__localnodes = { key: key, tell: function (message) { frame.contentWindow.postMessage(message, wallet); } };
  frame.allow = 'publickey-credentials-get; publickey-credentials-create';
  frame.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;border:0';
  frame.src = wallet + '/iframe';
  document.body.appendChild(frame);
})(); true;`;

/**
 * What the wallet can be asked. Everything that signs shows the wallet, so the person sees what they approve. Nothing else
 * may say that it does: WaaP has no screen for a change of network, and would show an empty one and never answer.
 */
export type WalletMethod =
  | 'login'
  | 'logout'
  | 'eth_accounts'
  | 'wallet_switchEthereumChain'
  | 'personal_sign'
  | 'eth_signTypedData_v4'
  | 'silk_requestEmail';

const SHOWS: ReadonlySet<string> = new Set<WalletMethod>([
  'login',
  'personal_sign',
  'eth_signTypedData_v4',
  'silk_requestEmail',
]);
export const showsWallet = (method: WalletMethod) => SHOWS.has(method);

/** Script that gives the wallet one message. Only the page that `listen` ran in passes it on. */
export function tell(message: object, key: string): string {
  const data = JSON.stringify({ target: 'silk', ...message });
  return `if (window.__localnodes && window.__localnodes.key === ${JSON.stringify(key)}) window.__localnodes.tell(${data}); true;`;
}

export type FromWallet =
  | { kind: 'ready' }
  | { kind: 'show' }
  | { kind: 'hide' }
  | { kind: 'gone' }
  | { kind: 'answer'; id: string; data: unknown; error: unknown };

/** What the page said on this visit, or null for anything the app has no use for. */
export function hear(text: string, key: string): FromWallet | null {
  let said: Record<string, unknown>;
  try {
    const sent = JSON.parse(text) as { key?: unknown; message?: unknown } | null;
    if (sent?.key !== key) return null;
    const value = sent.message;
    if (typeof value !== 'object' || value === null) return null;
    said = value as Record<string, unknown>;
  } catch {
    return null;
  }
  if (said.messageType === 'notification' && said.data === 'ready') return { kind: 'ready' };
  if (said.messageType === 'gone') return { kind: 'gone' };
  if (said.messageType === 'request' && said.method === 'show_modal') return { kind: 'show' };
  if (said.messageType === 'request' && said.method === 'hide_modal') return { kind: 'hide' };
  if (said.messageType === 'response' && typeof said.id === 'string') {
    // The wallet puts some refusals in the answer itself.
    const within =
      typeof said.data === 'object' && said.data !== null ? (said.data as { error?: unknown }).error : null;
    return { kind: 'answer', id: said.id, data: said.data, error: said.error ?? within ?? null };
  }
  return null;
}

/** Whether the panel may show this address. Only the community's empty page ever fills it. */
export const isHolder = (url: string, site: string) => url === holderOf(site);

/** The number that says why the wallet refused. 4001 is the person's own no. */
export function refusal(error: unknown): number | null {
  const code = typeof error === 'object' && error !== null ? (error as { code?: unknown }).code : null;
  return Number.isSafeInteger(code) ? (code as number) : null;
}

/** The wallet's first account in lower case, or null when it says that nobody is signed in. Undefined is no answer. */
export function firstAccount(answer: unknown): string | null | undefined {
  if (!Array.isArray(answer)) return undefined;
  if (answer.length === 0) return null;
  const first: unknown = answer[0];
  return typeof first === 'string' && /^0x[0-9a-fA-F]{40}$/.test(first) ? first.toLowerCase() : undefined;
}

/** A signature as the site takes it, or null for anything else. */
export function signature(answer: unknown): string | null {
  return typeof answer === 'string' && /^0x[0-9a-fA-F]{130}$/.test(answer) ? answer : null;
}
