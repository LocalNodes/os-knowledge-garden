/** The sample community this version can open. `.example` never resolves. */
export const SAMPLE_SITE = 'maple-street.example';

/**
 * Turns what a person typed into a community's host name, or null.
 *
 * Drops a scheme, path and trailing dot, so a pasted link works. Refuses
 * anything carrying a user name ("https://bank.example@evil.example"), because
 * the host that would be opened isn't the one the person reads first.
 */
export function parseSiteAddress(typed: string): string | null {
  const text = typed.trim().toLowerCase();
  if (text === '') return null;
  const match = /^(?:https?:\/\/)?([^/?#]+)(?:[/?#].*)?$/.exec(text);
  const host = match?.[1].replace(/\.$/, '');
  if (!host || host.length > 253) return null;
  const label = '[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?';
  return new RegExp(`^(?:${label}\\.)+[a-z](?:[a-z0-9-]*[a-z0-9])$`).test(host) ? host : null;
}

/**
 * Whether LocalNodes runs this community's site. Only such a site may hold the app's wallet: its page is around the wallet
 * and could ask it for something else than the app says, and the app can't check which vote a site asks a signature for.
 */
export const isOurs = (site: string | null) => site !== null && /^[a-z0-9-]+\.localnodes\.xyz$/.test(site);
