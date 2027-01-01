/**
 * How the app talks to the WaaP wallet. WaaP's own phone kit shows the page https://waap.xyz/iframe in a web view and
 * passes these same messages; the app does that part itself, so that it also runs in Expo Go.
 * The app never sees a key or a code: people type those into WaaP's page, and only the answers come back.
 */
export const WALLET = 'https://waap.xyz';

/** The one page of WaaP that fills the panel. */
const PAGE = '/iframe';
/** True in that page alone. */
const HERE = `(window === window.top && location.origin === '${WALLET}' && location.pathname.replace(/\\/$/, '') === '${PAGE}')`;

/**
 * Runs in WaaP's page, which talks to "the site around it" through `window.parent`. At the top that is the page itself,
 * and it has to stay so: the page only hears what comes from its parent. So its postMessage is what gets replaced, and
 * passes everything on to the app with this visit's key.
 *
 * Frames from elsewhere can't reach the replacement. The browser hands another origin its own postMessage, whatever the
 * page put there. On Android such a frame can reach the app's bridge, but it has no key. WaaP's own code is trusted: it
 * holds the wallet, and could press its buttons itself.
 */
export const listen = (key: string) => `(function () {
  if (window.__localnodes || !${HERE}) return;
  window.__localnodes = ${JSON.stringify(key)};
  window.postMessage = function (message) {
    if (message && typeof message === 'object') window.ReactNativeWebView.postMessage(JSON.stringify({ key: ${JSON.stringify(key)}, message: message }));
  };
})(); true;`;

/** What the wallet can be asked. Everything that signs shows the wallet, so the person sees what they approve. */
export type WalletMethod =
  'login' | 'logout' | 'eth_accounts' | 'wallet_switchEthereumChain' | 'personal_sign' | 'eth_signTypedData_v4';

const SHOWS: ReadonlySet<string> = new Set<WalletMethod>([
  'login',
  'wallet_switchEthereumChain',
  'personal_sign',
  'eth_signTypedData_v4',
]);
export const showsWallet = (method: WalletMethod) => SHOWS.has(method);

/** Script that gives the page one message, as if the site around it had sent it. */
export function tell(message: object, key: string): string {
  const data = JSON.stringify({ target: 'silk', ...message });
  // Only the page that `listen` ran in gets it.
  return `if (window.__localnodes === ${JSON.stringify(key)} && location.origin === '${WALLET}') window.dispatchEvent(new MessageEvent('message', { data: ${data}, origin: 'react-native-sdk://waap', source: window })); true;`;
}

export type FromWallet =
  | { kind: 'ready' }
  | { kind: 'show' }
  | { kind: 'hide' }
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

/** Whether the web view may go to this address. Only WaaP's wallet page ever fills the panel. */
export function isWallet(url: string): boolean {
  try {
    const { origin, pathname } = new URL(url);
    return origin === WALLET && pathname.replace(/\/$/, '') === PAGE;
  } catch {
    return false;
  }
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
