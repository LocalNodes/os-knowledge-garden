// 19-js-message-parity.mjs: both siwe_login browser clients must build the
// same EIP-4361 text, with the server's Expiration Time, from one set of
// /siwe/nonce fields (19-04 Task 3, threat T-19-45).
//
// Usage: node 19-js-message-parity.mjs <path to the siwe_login clone>
// Prints the message text alone on stdout and exits 0, or prints
// "JS_PARITY_FAIL <reason>" and exits 1. Node built-ins only.
//
// - siwe-login.js builds the message with `new SiweMessage(params)
//   .prepareMessage()`, the class from siwe-browser-wrapper.js (UMD; run
//   as CommonJS in a vm context, it exports SiweMessage).
// - siwe-web3onboard.js has its own createSiweMessage(params); the file is
//   evaluated in a node:vm context with Drupal/drupalSettings/once/window/
//   document stubbed, and the function is read from that context.

import { readFileSync } from 'node:fs';
import path from 'node:path';
import vm from 'node:vm';

function fail(reason) {
  process.stdout.write(`JS_PARITY_FAIL ${reason}\n`);
  process.exit(1);
}

const clone = process.argv[2];
if (!clone) {
  fail('usage: node 19-js-message-parity.mjs <siwe_login clone path>');
}
const jsDir = path.resolve(clone, 'js');

const params = {
  domain: 'siwe.test',
  address: '0xf39Fd6e51aad88F6F4ce6aB8827279cffFb92266',
  statement: 'Sign in to Drupal',
  uri: 'https://siwe.test',
  version: '1',
  chainId: 1,
  nonce: 'abcdef1234567890',
  issuedAt: '2030-01-01T00:00:00.000Z',
  expirationTime: '2030-01-01T00:10:00.000Z',
};

// Path 1: siwe-login.js -> siwe-browser-wrapper.js SiweMessage.
// The file is UMD. createRequire() would honour the nearest package.json, and
// fresh3's root package.json says "type": "module", which makes Node load
// the wrapper as ESM (its CommonJS branch never runs, nothing is exported).
// So it is evaluated as a CommonJS script in a vm context instead: the UMD
// sees `exports` and `module` and exports SiweMessage, exactly as under
// require() in a CommonJS package.
let wrapperText;
try {
  const cjs = { exports: {} };
  const wrapperContext = vm.createContext({ module: cjs, exports: cjs.exports, console });
  vm.runInContext(readFileSync(path.join(jsDir, 'siwe-browser-wrapper.js'), 'utf8'), wrapperContext, { filename: 'siwe-browser-wrapper.js' });
  const { SiweMessage } = cjs.exports;
  if (typeof SiweMessage !== 'function') {
    fail('siwe-browser-wrapper.js does not export SiweMessage');
  }
  wrapperText = new SiweMessage({ ...params }).prepareMessage();
}
catch (e) {
  fail(`siwe-browser-wrapper.js: ${e.message}`);
}

// Path 2: siwe-web3onboard.js createSiweMessage().
let onboardText;
try {
  const source = readFileSync(path.join(jsDir, 'siwe-web3onboard.js'), 'utf8');
  if (/^\s*(import|export)\s/m.test(source)) {
    fail('siwe-web3onboard.js uses ES module syntax; extend this script to extract createSiweMessage');
  }
  const context = vm.createContext({
    Drupal: { behaviors: {} },
    drupalSettings: {},
    once: () => [],
    window: {},
    document: {},
    console,
  });
  vm.runInContext(source, context, { filename: 'siwe-web3onboard.js' });
  if (typeof context.createSiweMessage !== 'function') {
    fail('siwe-web3onboard.js defines no createSiweMessage');
  }
  onboardText = context.createSiweMessage({ ...params });
}
catch (e) {
  fail(`siwe-web3onboard.js: ${e.message}`);
}

if (wrapperText !== onboardText) {
  fail(`clients differ: wrapper=${JSON.stringify(wrapperText)} web3onboard=${JSON.stringify(onboardText)}`);
}
const lines = wrapperText.split('\n');
const issued = lines.indexOf(`Issued At: ${params.issuedAt}`);
if (issued < 0) {
  fail('no Issued At line');
}
if (lines[issued + 1] !== `Expiration Time: ${params.expirationTime}`) {
  fail(`line after Issued At is ${JSON.stringify(lines[issued + 1] ?? null)}, expected "Expiration Time: ${params.expirationTime}"`);
}

process.stdout.write(wrapperText);
process.exit(0);
