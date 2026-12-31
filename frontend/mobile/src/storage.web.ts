/**
 * The browser build is only a preview for development and forgets the session
 * when the tab closes. Never keep a real sign-in here: page scripts can read it.
 * A browser can refuse storage altogether, and the preview still works then.
 */
const attempt = <T>(action: () => T, otherwise: T): T => {
  try {
    return action();
  } catch {
    return otherwise;
  }
};

export const storage = {
  get: async (key: string) => attempt(() => sessionStorage.getItem(key), null),
  set: async (key: string, value: string) => attempt(() => sessionStorage.setItem(key, value), undefined),
  remove: async (key: string) => attempt(() => sessionStorage.removeItem(key), undefined),
};
