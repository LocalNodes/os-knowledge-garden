// The exact title of the login page for the site's state: "Log in" where the
// sign-in is off (Open Social's own), "Sign in" where it is on. Never either.
export function signInTitle(web3Off: boolean): RegExp {
  return web3Off ? /^Log in$/ : /^Sign in$/;
}
