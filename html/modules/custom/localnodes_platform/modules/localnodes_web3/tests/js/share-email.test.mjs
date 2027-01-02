// Run: node --test share-email.test.mjs
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { test } from 'node:test';
import vm from 'node:vm';

const source = readFileSync(new URL('../../js/share-email.js', import.meta.url), 'utf8');

async function signedIn(result, requestEmail) {
  const sent = [];
  const waits = [];
  let listener;
  const scope = {
    Drupal: { url: (path) => `/${path}` },
    document: { addEventListener: (name, callback) => { assert.equal(name, 'siweLoginWaap:signedIn'); listener = callback; } },
    fetch: async (url, options) => { sent.push([url, options]);  },
    setTimeout: (callback, time) => setTimeout(callback, time).unref(),
  };
  vm.runInNewContext(source, scope);
  let asked = 0;
  const waap = { requestEmail: async () => { asked += 1; return requestEmail(); } };
  listener({ detail: { waap, result, waitUntil: (promise) => waits.push(promise) } });
  await Promise.all(waits);
  return { asked, sent };
}

test('asks only when the site says so', async () => {
  assert.deepEqual(await signedIn({ success: true }, () => 'ana@garden.org'), { asked: 0, sent: [] });
});

test('sends the shared email with the ticket of that sign-in', async () => {
  const { asked, sent } = await signedIn({ emailTicket: 't1' }, () => 'ana@garden.org');
  assert.equal(asked, 1);
  assert.deepEqual(sent.map(([url]) => url), ['/user/share-email']);
  assert.equal(sent[0][1].body, '{"ticket":"t1","email":"ana@garden.org"}');
});

test('a wallet that could not ask is asked again next time', async () => {
  const { asked, sent } = await signedIn({ emailTicket: 't1' }, () => { throw new Error('Network'); });
  assert.deepEqual([asked, sent], [1, []]);
});

test('a no, or an account without an email, is an empty answer', async () => {
  const no = () => { throw Object.assign(new Error('User rejected'), { code: 4001 }); };
  for (const answer of [no, () => undefined]) {
    const { sent } = await signedIn({ emailTicket: 't1' }, answer);
    assert.equal(sent[0][1].body, '{"ticket":"t1","email":""}');
  }
});
