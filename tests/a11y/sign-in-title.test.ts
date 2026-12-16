// Guard for the login page title in the smoke test. The title is exact for the
// site's state, so a site whose sign-in is on cannot pass on the old words.
// Runs in `npm test` with no site: it checks the helper and reads the smoke
// test as text.
import { readFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { describe, expect, it } from 'vitest';
import { signInTitle } from './helpers/sign-in-title';

const HERE = dirname(fileURLToPath(import.meta.url));
const smoke = readFileSync(join(HERE, 'smoke.spec.ts'), 'utf8');

describe('signInTitle', () => {
  it('matches exactly "Sign in" where the sign-in is on', () => {
    const title = signInTitle(false);
    expect(title.test('Sign in')).toBe(true);
    expect(title.test('Log in')).toBe(false);
  });

  it('matches exactly "Log in" where the sign-in is off', () => {
    const title = signInTitle(true);
    expect(title.test('Log in')).toBe(true);
    expect(title.test('Sign in')).toBe(false);
  });

  it('matches neither state on a longer title', () => {
    for (const off of [false, true]) {
      expect(signInTitle(off).test('Sign in or log in')).toBe(false);
      expect(signInTitle(off).test('Log in to Sign in')).toBe(false);
      expect(signInTitle(off).test('Sign in Log in')).toBe(false);
    }
  });
});

describe('the smoke test', () => {
  it('asks the helper for the title of the site\'s state', () => {
    expect(smoke).toContain('signInTitle(');
    expect(smoke).toContain("process.env.LN_WEB3_OFF === '1'");
  });

  it('no longer accepts either word', () => {
    expect(smoke).not.toMatch(/Sign in\s*\|\s*Log in/);
    expect(smoke).not.toMatch(/Log in\s*\|\s*Sign in/);
  });
});
