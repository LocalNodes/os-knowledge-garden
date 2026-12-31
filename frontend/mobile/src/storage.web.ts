/**
 * The browser build is only a preview for development and forgets the session
 * when the tab closes. Never keep a real sign-in here: page scripts can read it.
 */
export const storage = {
  get: async (key: string) => sessionStorage.getItem(key),
  set: async (key: string, value: string) => sessionStorage.setItem(key, value),
  remove: async (key: string) => sessionStorage.removeItem(key),
};
