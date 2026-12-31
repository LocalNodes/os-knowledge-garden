import * as Crypto from 'expo-crypto';
import * as WebBrowser from 'expo-web-browser';
import { fetch } from 'expo/fetch';

import { REDIRECT, type Randomness, type Send } from '@/oauth';

/** What sign-in needs from the phone itself. */
export const randomness: Randomness = {
  bytes: Crypto.getRandomBytes,
  sha256: (text) =>
    Crypto.digestStringAsync(Crypto.CryptoDigestAlgorithm.SHA256, text, { encoding: Crypto.CryptoEncoding.BASE64 }),
};

/** A token never follows a redirect to another address, and no cookie is sent along. */
export const send: Send = (url, init) => fetch(url, { ...init, redirect: 'error', credentials: 'omit' });

/**
 * Opens a site's page in the phone's secure browser sheet and returns the address it sent back to the app, or null
 * when the person closed it. It shares the browser's cookies, so that a second try goes on where the first one stopped.
 */
export async function openSheet(url: string, back = REDIRECT): Promise<string | null> {
  const result = await WebBrowser.openAuthSessionAsync(url, back);
  return result.type === 'success' ? result.url : null;
}

/** An id for something new, chosen here so that a second try can't make it twice. */
export const newId = (): string => Crypto.randomUUID();
