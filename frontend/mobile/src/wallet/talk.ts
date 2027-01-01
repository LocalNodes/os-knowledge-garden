/**
 * How the app talks to the WaaP wallet. WaaP's own phone kit shows the page https://waap.xyz/iframe in a web view and
 * passes these same messages; the app does that part itself, so that it also runs in Expo Go.
 * The app never sees a key or a code: people type those into WaaP's page, and only the answers come back.
 */
export const WALLET = 'https://waap.xyz';

/** Runs in WaaP's page. It hands what the page tells "the site around it" to the app. */
export const LISTEN = `(function () {
  if (window.__localnodes || location.origin !== '${WALLET}') return;
  window.__localnodes = true;
  window.parent.postMessage = function (message) {
    if (message && typeof message === 'object') window.ReactNativeWebView.postMessage(JSON.stringify(message));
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
export function tell(message: object): string {
  const data = JSON.stringify({ target: 'silk', ...message });
  return `window.dispatchEvent(new MessageEvent('message', { data: ${data}, origin: 'react-native-sdk://waap', source: window })); true;`;
}

export type FromWallet =
  | { kind: 'ready' }
  | { kind: 'show' }
  | { kind: 'hide' }
  | { kind: 'answer'; id: string; data: unknown; error: unknown };

/** What the page said, or null for anything the app has no use for. */
export function hear(text: string): FromWallet | null {
  let said: Record<string, unknown>;
  try {
    const value: unknown = JSON.parse(text);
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

/** Whether the web view may go to this address. Only WaaP's own pages ever fill the panel. */
export function isWallet(url: string): boolean {
  try {
    return new URL(url).origin === WALLET;
  } catch {
    return false;
  }
}

/** The wallet's first account, in lower case, or null when nobody is signed in to it. */
export function firstAccount(answer: unknown): string | null {
  const first: unknown = Array.isArray(answer) ? answer[0] : null;
  return typeof first === 'string' && /^0x[0-9a-fA-F]{40}$/.test(first) ? first.toLowerCase() : null;
}

/** A signature as the site takes it, or null for anything else. */
export function signature(answer: unknown): string | null {
  return typeof answer === 'string' && /^0x[0-9a-fA-F]{130}$/.test(answer) ? answer : null;
}
