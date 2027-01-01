import * as Crypto from 'expo-crypto';
import * as WebBrowser from 'expo-web-browser';
import { fetch } from 'expo/fetch';

import { REDIRECT, type Randomness, type Send } from '@/oauth';

/** What sign-in needs from the phone itself. */
export const randomness: Randomness = {
  // Unlike getRandomBytes, this never falls back to Math.random in a development build.
  bytes: (count) => Crypto.getRandomValues(new Uint8Array(count)),
  sha256: (text) =>
    Crypto.digestStringAsync(Crypto.CryptoDigestAlgorithm.SHA256, text, { encoding: Crypto.CryptoEncoding.BASE64 }),
};

const PATIENCE = 30_000;

/**
 * A token never follows a redirect to another address, and no cookie is sent along. The whole answer has to arrive in
 * time, because the phone itself may wait for ever.
 */
export const send: Send = async (url, init) => {
  const stop = new AbortController();
  let timer: ReturnType<typeof setTimeout> | undefined;
  const late = new Promise<never>((_, fail) => {
    timer = setTimeout(() => {
      stop.abort();
      fail(new Error('No answer in time'));
    }, PATIENCE);
  });
  const answer = async () => {
    const response = await fetch(url, { ...init, redirect: 'error', credentials: 'omit', signal: stop.signal });
    const text = await response.text();
    return { ok: response.ok, status: response.status, json: async () => JSON.parse(text) as unknown };
  };
  try {
    return await Promise.race([answer(), late]);
  } finally {
    clearTimeout(timer);
  }
};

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
