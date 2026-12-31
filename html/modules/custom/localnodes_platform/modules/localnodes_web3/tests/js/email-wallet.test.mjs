// A member whose wallet came with email sign-in: "Confirm your sign-in",
// "Approve payment" and creating a group fund, with no person and no real WaaP.
//
// The real scripts run in headless Chrome, in the page's order: siwe_login's
// signer and WaaP connector, safe_smart_accounts' wallet, sdk manager,
// protocol-kit bundle, transaction manager and deployment, group_treasury's
// fund set-up, and our signature-proof.js.
// Only two things are stand-ins, and nothing leaves the browser:
//
// - the WaaP SDK module. It behaves as the real one was seen to on a demo
//   site on 2026-12-31: it starts on Optimism (0xa), answers a network change
//   with null, and signs with one key. It answers network reads with viem's
//   values, not JSON-RPC's: undefined for an address without code, BigInts and
//   words in a transaction and its receipt, and a rejected plain string while
//   neither is there yet. The key is made in the page for each test and is
//   never written anywhere.
// - the site's own endpoints, and the few contract reads protocol-kit makes.
//   The Safe exists on Ethereum Sepolia only, as a real one would.
//
// A browser extension wallet holding another account is always installed. It
// records every request that would open it.
//
// What this can't show: WaaP's own window, its human check, and whether a
// new SDK release still behaves this way. Only a real WaaP wallet proves those.
//
// Run from the repo root, after composer install:
//   node --test html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/js/email-wallet.test.mjs
// Needs playwright-core and Chrome as signature-proof.test.mjs does
// (PLAYWRIGHT_CORE, CHROME_PATH), and ethers 6.16.0's dist folder
// (ETHERS_DIST, or resolvable from here); its files must match the hashes the
// site pins. SAFE_MODULE, SIWE_MODULE and TREASURY_MODULE point at other
// copies of the contrib modules. A missing one fails the run, never skips it.
import { after, before, describe, it } from 'node:test';
import assert from 'node:assert/strict';
import { createHash } from 'node:crypto';
import { readFileSync } from 'node:fs';
import { createRequire } from 'node:module';
import { fileURLToPath } from 'node:url';
import { dirname, resolve } from 'node:path';

const MODULE = resolve(dirname(fileURLToPath(import.meta.url)), '../..');
const CONTRIB = resolve(MODULE, '../../../../contrib');
const SAFE = process.env.SAFE_MODULE || resolve(CONTRIB, 'safe_smart_accounts');
const SIWE = process.env.SIWE_MODULE || resolve(CONTRIB, 'siwe_login');
const TREASURY = process.env.TREASURY_MODULE || resolve(CONTRIB, 'group_treasury');
const require = createRequire(import.meta.url);
const { chromium } = require(process.env.PLAYWRIGHT_CORE || 'playwright-core');
// The package exports only its entry point, <root>/lib.commonjs/index.js.
const ETHERS = process.env.ETHERS_DIST || resolve(dirname(require.resolve('ethers')), '../dist');

// Loopback, so nothing could leave the machine even if a request got past the
// page's own answers.
const SITE = 'http://garden.localhost';
const SAFE_ADDRESS = '0x73509489F0939eFDa59f4879255eCb160337EE87';
const EXTENSION_ACCOUNT = '0x9965507D1a55bcC2695C58ba16FB37d819B0A4dc';
// Safe 1.4.1's own contracts, the same on every network.
const DEPLOYMENT = {
  safeVersion: '1.4.1',
  safeProxyFactory: '0x4e1DCf7AD4e460CfD30791CCC4F9c8a4f820ec67',
  safeSingleton: '0x29fcB43b46531BcA003ddC8FCB67FFE91900C762',
  fallbackHandler: '0xfd0732Dc9E303f09fCEf3a7388Ad10A83459Ec99',
  canonical: {
    safeProxyFactory: ['0x4e1DCf7AD4e460CfD30791CCC4F9c8a4f820ec67'],
    safeSingleton: ['0x29fcB43b46531BcA003ddC8FCB67FFE91900C762'],
  },
};
// The other 1.4.1 contracts protocol-kit looks for: the L1 singleton,
// MultiSend, MultiSendCallOnly, SignMessageLib, CreateCall and
// SimulateTxAccessor.
const LIBRARIES = [
  '0x41675C099F32341bf84BFc5382aF534df5C7461a',
  '0x38869bf66a61cF6bDB996A6aE40D5853Fd43B526', '0x9641d764fc13c8B624c04430C7356C1C7C8102e2', '0xd53cd0aB83D845Ac265BE939c57F53AD838012c9',
  '0x9b35Af71d77eaf8d7e40252370304687390A1A52', '0x3d4BA2E0884aa488718476ca2FB8Efc291A46199',
];
const RECIPIENT = '0x3C44CdDdB6a900fa2b585dd299e03d12FA4293BC';

/** Reads an ethers build, refusing one the site would not run. */
function pinned(file, listedIn) {
  const body = readFileSync(resolve(ETHERS, file));
  const hash = 'sha384-' + createHash('sha384').update(body).digest('base64');
  assert.ok(readFileSync(listedIn, 'utf8').includes(hash), `${file} is the build the site pins`);
  return body;
}

// The stand-in SDK, an ES module in place of @human.tech/waap-sdk/evm.
const STAND_IN = `
  export function initWaaP() {
    const wallet = window.emailWallet;
    return { login: async () => { wallet.log.push('login'); return 'waap'; }, request: (args) => wallet.request(args), logout: async () => {}, destroy() {} };
  }
  export const normalizeWaaPError = (e) => ({ code: e?.code === 4001 ? 'user_rejected' : 'unknown' });
  export const getWaaPIframeDiagnostics = () => ({});
  export const subscribeWaaPIframeLifecycle = () => () => {};
`;

const files = {};
before(() => {
  const read = (root, path) => readFileSync(resolve(root, path));
  Object.assign(files, {
    '/ethers.umd.min.js': pinned('ethers.umd.min.js', resolve(SAFE, 'safe_smart_accounts.libraries.yml')),
    '/ethers.min.js': pinned('ethers.min.js', resolve(SIWE, 'modules/siwe_login_waap/config/install/siwe_login_waap.settings.yml')),
    '/waap.js': STAND_IN,
    '/connector.js': read(SIWE, 'modules/siwe_login_waap/js/siwe-login-waap.js'),
    '/signer.js': read(SIWE, 'js/siwe-signer.js'),
    '/bundle.js': read(SAFE, 'libraries/safe-sdk/protocol-kit.bundle.js'),
    '/signature-proof.js': read(MODULE, 'js/signature-proof.js'),
  });
  for (const name of ['wallet', 'wallet-errors', 'flow-panel', 'safe-sdk-manager', 'transaction-manager', 'safe-deployment']) {
    files[`/${name}.js`] = read(SAFE, `js/${name}.js`);
  }
  files['/treasury-deployment.js'] = read(TREASURY, 'js/treasury-deployment.js');
});

const HTML = `<!doctype html><html><head>
  <script type="importmap">{"imports":{"@human.tech/waap-sdk/evm":"/waap.js","ethers":"/ethers.min.js"}}</script>
</head><body><main>
  <div class="safe-payment-actions">
    <button type="button" class="safe-transaction-sign" data-safe-account-id="1" data-transaction-id="1">Approve payment</button>
    <div data-safe-flow-panel></div>
  </div>
  <form method="post" data-ln-signature-proof id="fund"><button type="submit" id="save">Set up the fund</button></form>
  <div id="safe-deployment-status-container"></div>
</main></body></html>`;

// Runs in the page after ethers, before every other script.
function setUp({ connector, proven, onSwitch, codeRead, fundExists, receiptReady, safe, recipient, extensionAccount, deployment, libraries }) {
  const key = window.ethers.Wallet.createRandom();
  const abi = window.ethers.AbiCoder.defaultAbiCoder();
  const same = (a, b) => String(a).toLowerCase() === String(b).toLowerCase();
  const contracts = [safe, deployment.safeProxyFactory, deployment.safeSingleton, deployment.fallbackHandler, ...libraries];
  const HASH = '0x' + 'ab'.repeat(32);
  const BLOCK = '0x' + 'cd'.repeat(32);
  const looked = new Set(receiptReady ? ['eth_getTransactionReceipt'] : []);
  let block = 16;
  // Neither is there on the first look, as on a real network, unless the test
  // asks for a receipt that is.
  const found = (method, params, what, value) => {
    if (!wallet.sent || params[0] !== HASH || !looked.has(method)) {
      looked.add(method);
      throw `${method} failed. ${what} with hash "${params[0]}" could not be found.\n\nVersion: viem@2.55.13`;
    }
    return value;
  };
  const wallet = window.emailWallet = {
    address: key.address,
    chain: '0xa',
    log: [],
    async request({ method, params }) {
      wallet.log.push(method);
      const sepolia = wallet.chain === '0xaa36a7';
      switch (method) {
        case 'eth_accounts':
        case 'eth_requestAccounts': return [key.address];
        case 'eth_chainId': return wallet.chain;
        case 'wallet_switchEthereumChain':
          if (onSwitch === 'refuse') throw Object.assign(new Error('User rejected'), { code: 4001 });
          if (onSwitch !== 'ignore') wallet.chain = params[0].chainId;
          return null;
        case 'eth_getCode':
          if (contracts.some((a) => same(a, params[0]))) return sepolia ? '0x6080' : undefined;
          wallet.fundAddress = params[0];
          if (codeRead === 'fails') throw 'eth_getCode failed. HTTP request failed.';
          return fundExists ? '0x6080' : undefined;
        case 'eth_blockNumber': return '0x' + (block++).toString(16);
        case 'eth_estimateGas': return '0x493e0';
        case 'eth_sendTransaction': wallet.sent = params[0]; return HASH;
        case 'eth_getTransactionByHash': return found(method, params, 'Transaction', {
          type: 'eip1559', typeHex: '0x2', chainId: 11155111, nonce: 0, gas: 300000n, maxFeePerGas: 9282n, maxPriorityFeePerGas: 2n, gasPrice: 9000n,
          to: deployment.safeProxyFactory.toLowerCase(), from: key.address.toLowerCase(), value: 0n, accessList: [], input: wallet.sent?.data, hash: HASH,
          r: '0x' + '1'.repeat(64), s: '0x' + '2'.repeat(64), yParity: 1, v: 1n, blockHash: BLOCK, blockNumber: 16n, transactionIndex: 0,
        });
        case 'eth_getTransactionReceipt': return found(method, params, 'Transaction receipt', {
          type: 'eip1559', status: 'success', cumulativeGasUsed: 300000n, gasUsed: 280000n, effectiveGasPrice: 9000n, logs: [], logsBloom: '0x' + '0'.repeat(512),
          transactionHash: HASH, transactionIndex: 0, blockHash: BLOCK, blockNumber: 16n, from: key.address.toLowerCase(), to: deployment.safeProxyFactory.toLowerCase(), contractAddress: null,
        });
        case 'eth_call':
          // The factory's proxyCreationCode(), any bytes will do.
          if (sepolia && same(params[0].to, deployment.safeProxyFactory) && params[0].data === '0x53e5d935') return abi.encode(['bytes'], ['0x608060']);
          if (!sepolia || !same(params[0].to, safe)) return '0x';
          switch (params[0].data.slice(0, 10)) {
            case '0xffa1ad74': return abi.encode(['string'], ['1.4.1']);
            case '0xe75235b8': return abi.encode(['uint256'], [1]);
            case '0xa0e67e2b': return abi.encode(['address[]'], [[key.address]]);
            case '0x2f54bf6e': return abi.encode(['bool'], [same(abi.decode(['address'], '0x' + params[0].data.slice(10))[0], key.address)]);
          }
          throw new Error('No answer for eth_call ' + params[0].data.slice(0, 10));
        case 'personal_sign': return key.signMessage(window.ethers.getBytes(params[0]));
        case 'eth_signTypedData_v4': {
          const { domain, types: { EIP712Domain, ...types }, message } = JSON.parse(params[1]);
          wallet.signedOn = Number(domain.chainId);
          return key.signTypedData(domain, types, message);
        }
      }
      throw Object.assign(new Error('Not answered: ' + method), { code: 4200 });
    },
  };

  window.extensionOpened = [];
  window.ethereum = {
    async request({ method }) {
      if (method === 'eth_accounts') return [];
      window.extensionOpened.push(method);
      return method === 'eth_requestAccounts' ? [extensionAccount] : null;
    },
  };

  window.Drupal = {
    behaviors: {}, announce() {}, url: (path) => '/' + path,
    t: (text, args = {}) => Object.entries(args).reduce((s, [k, v]) => s.split(k).join(String(v)), text),
  };
  window.drupalSettings = {
    user: { uid: 5 },
    siweLoginWaap: { environment: 'production', authenticationMethods: ['email'], allowedSocials: [] },
    siweSigner: connector ? { connectorUrl: '/connector.js' } : undefined,
    safeSmartAccounts: {
      walletAddress: key.address,
      networks: { ethereum_sepolia: { chainId: 11155111, label: 'Ethereum Sepolia', isTestnet: true, nativeSymbol: 'ETH', deployment } },
    },
  };
  window.once = (id, selector, context) => [...(context || document).querySelectorAll(selector)];

  window.posted = {};
  const real = window.fetch;
  const answers = {
    '/user/signature-proof/status': () => ({ proven, canProve: true, addUrl: null }),
    '/user/signature-proof/challenge': () => ({ message: 'garden.localhost: confirm it is you', expectedAddress: key.address }),
    '/user/signature-proof': () => ({ proven: true }),
    '/safe-accounts/1/transactions/1/data': () => ({
      success: true, safe_address: safe, network: 'ethereum_sepolia', to: recipient, value: '10000000000000',
      data: '0x', operation: 0, nonce: 0, signers: [key.address], threshold: 1,
    }),
    '/safe-accounts/2/configuration': () => ({
      success: true, network: 'ethereum_sepolia', signers: [key.address], threshold: 1, salt_nonce: '7', require_sponsored_deployment: false,
      configuration: { network: 'ethereum_sepolia', signers: [key.address], threshold: 1, salt_nonce: '7', require_sponsored_deployment: false },
    }),
    '/safe-accounts/2/update-deployment': () => ({ success: true, status: 'active', receipt_status: 'confirmed' }),
    '/safe-accounts/1/transactions/1/sign': () => ({ success: true, signature_count: 1, threshold: 1 }),
  };
  window.fetch = async (url, init = {}) => {
    const path = new URL(String(url), location.href).pathname;
    if (path === '/session/token') return new Response('token');
    if (!answers[path]) return real(url, init);
    if (init.body) window.posted[path] = JSON.parse(init.body);
    return new Response(JSON.stringify(answers[path]()), { headers: { 'Content-Type': 'application/json' } });
  };
}

let browser;
before(async () => {
  browser = await chromium.launch({ executablePath: process.env.CHROME_PATH || '/usr/bin/google-chrome', headless: true });
});
after(async () => { await browser?.close(); });

async function open(t, { connector = true, proven = true, onSwitch = 'follow', codeRead = 'works', fundExists = false, receiptReady = false } = {}) {
  const page = await browser.newPage();
  t.after(() => page.close());
  page.setDefaultTimeout(20000);
  await page.route('**/*', (route) => {
    const { origin, pathname } = new URL(route.request().url());
    if (origin !== SITE) return route.abort();
    if (pathname === '/') return route.fulfill({ contentType: 'text/html', body: HTML });
    if (files[pathname]) return route.fulfill({ contentType: 'text/javascript', body: files[pathname] });
    return route.fulfill({ status: 404, body: '' });
  });
  await page.goto(SITE + '/');
  await page.addScriptTag({ url: '/ethers.umd.min.js' });
  await page.evaluate(setUp, { connector, proven, onSwitch, codeRead, fundExists, receiptReady, safe: SAFE_ADDRESS, recipient: RECIPIENT, extensionAccount: EXTENSION_ACCOUNT, deployment: DEPLOYMENT, libraries: LIBRARIES });
  for (const name of ['signer', 'bundle', 'wallet-errors', 'flow-panel', 'wallet', 'safe-sdk-manager', 'transaction-manager', 'safe-deployment', 'treasury-deployment', 'signature-proof']) {
    await page.addScriptTag({ url: `/${name}.js` });
  }
  await page.evaluate(() => {
    window.Drupal.behaviors.safeTransactionManager.attach(document);
    window.Drupal.behaviors.localnodesSignatureProof.attach(document);
  });
  await page.waitForTimeout(50);
  return page;
}

const state = (page) => page.evaluate(() => ({
  log: window.emailWallet.log, chain: window.emailWallet.chain, signedOn: window.emailWallet.signedOn ?? null,
  address: window.emailWallet.address, opened: window.extensionOpened, posted: window.posted,
}));
const createFund = (page) => page.evaluate(() => {
  document.dispatchEvent(new CustomEvent('treasuryCreated', { detail: { safeAccountId: 2, groupId: 1, fundUrl: '/group/1/treasury' } }));
});
const SIGN = '/safe-accounts/1/transactions/1/sign';

describe('a wallet that came with email sign-in', () => {
  it('confirms the sign-in, and the browser extension is never opened', async (t) => {
    const page = await open(t, { proven: false });
    await page.click('#save');
    await page.click('[data-ln-proof-continue]');
    await page.getByText('Sign-in confirmed. You can continue.').waitFor();
    const { posted, opened, address } = await state(page);
    const proof = posted['/user/signature-proof'];
    const signer = await page.evaluate(({ message, signature }) => window.ethers.verifyMessage(message, signature), proof);
    assert.equal(signer, address);
    assert.deepEqual(opened, []);
  });

  it('control: on a page without the connector, the extension is opened instead', async (t) => {
    const page = await open(t, { proven: false, connector: false });
    await page.click('#save');
    await page.click('[data-ln-proof-continue]');
    await page.waitForFunction(() => window.extensionOpened.length > 0);
    const { log, posted } = await state(page);
    assert.deepEqual(log, []);
    assert.equal(posted['/user/signature-proof'], undefined);
  });

  it('approves a payment although it starts on another network', async (t) => {
    const page = await open(t);
    await page.click('.safe-transaction-sign');
    const panel = page.locator('[data-safe-flow-panel]');
    await panel.getByText(/You approved this payment|different network|could not connect|Something went wrong/).first().waitFor();
    assert.match(await panel.innerText(), /You approved this payment\. Approved by 1 of 1\. It's ready to send\./);
    const { chain, signedOn, opened, posted, address } = await state(page);
    assert.equal(chain, '0xaa36a7');
    assert.equal(signedOn, 11155111);
    assert.deepEqual(opened, []);
    // The posted approval is this wallet's, for this payment, Safe and network.
    const signer = await page.evaluate(({ signature, safe, to }) => window.ethers.verifyTypedData(
      { chainId: 11155111, verifyingContract: safe },
      { SafeTx: [
        ['address', 'to'], ['uint256', 'value'], ['bytes', 'data'], ['uint8', 'operation'], ['uint256', 'safeTxGas'], ['uint256', 'baseGas'],
        ['uint256', 'gasPrice'], ['address', 'gasToken'], ['address', 'refundReceiver'], ['uint256', 'nonce'],
      ].map(([type, name]) => ({ type, name })) },
      { to, value: 10000000000000n, data: '0x', operation: 0, safeTxGas: 0, baseGas: 0, gasPrice: 0, gasToken: window.ethers.ZeroAddress, refundReceiver: window.ethers.ZeroAddress, nonce: 0 },
      signature,
    ), { signature: posted[SIGN].signature, safe: SAFE_ADDRESS, to: RECIPIENT });
    assert.equal(signer, address);
    assert.equal(posted[SIGN].signer, address);
  });

  for (const [onSwitch, title] of [['refuse', 'refuses to change network'], ['ignore', 'says yes but stays on its network']]) {
    it(`signs nothing when it ${title}`, async (t) => {
      const page = await open(t, { onSwitch });
      await page.click('.safe-transaction-sign');
      await page.locator('[data-safe-flow-panel]').getByText('Your wallet is on a different network.').waitFor();
      const { log, posted } = await state(page);
      assert.ok(log.includes('wallet_switchEthereumChain'));
      assert.ok(!log.includes('eth_signTypedData_v4'));
      assert.equal(posted[SIGN], undefined);
      assert.ok(await page.isEnabled('.safe-transaction-sign'), 'the member can try again');
    });
  }

  // ethers reads the receipt itself when it is there at once. When it isn't,
  // ethers asks for the account's transaction count, which WaaP refuses, and
  // the page leaves the check to the site.
  for (const [receiptReady, title] of [[true, 'ethers reads the receipt'], [false, 'the receipt comes later']]) it(`creates a group fund and reports the transaction it sent: ${title}`, async (t) => {
    const page = await open(t, { receiptReady });
    await createFund(page);
    const panel = page.locator('#safe-deployment-status-container');
    await panel.getByText(/The group fund is ready|Something went wrong|couldn't confirm|different network/).first().waitFor();
    assert.match(await panel.innerText(), /The group fund is ready\./);
    const { log, chain, opened, posted, address } = await state(page);
    assert.equal(log.includes('eth_getTransactionCount'), !receiptReady);
    const { sent, fundAddress } = await page.evaluate(() => ({ sent: window.emailWallet.sent, fundAddress: window.emailWallet.fundAddress }));
    assert.equal(chain, '0xaa36a7');
    assert.deepEqual(opened, []);
    assert.equal(sent.from.toLowerCase(), address.toLowerCase());
    assert.equal(sent.to.toLowerCase(), DEPLOYMENT.safeProxyFactory.toLowerCase());
    const report = JSON.stringify(posted['/safe-accounts/2/update-deployment']).toLowerCase();
    assert.ok(report.includes('ab'.repeat(32)), 'the transaction id reaches the site');
    assert.ok(report.includes(fundAddress.toLowerCase()), 'and the new address');
  });

  for (const [options, title, text] of [
    [{ codeRead: 'fails' }, "the new address can't be read", /could not connect|nothing was sent/],
    [{ fundExists: true }, 'an account is already at the new address', /./],
  ]) {
    it(`sends nothing when ${title}`, async (t) => {
      const page = await open(t, options);
      await createFund(page);
      const alert = page.locator('#safe-deployment-status-container .safe-receipt-panel__error');
      await alert.waitFor();
      assert.match(await alert.innerText(), text);
      const { log, posted } = await state(page);
      assert.ok(log.includes('eth_getCode'));
      assert.ok(!log.includes('eth_sendTransaction'));
      assert.equal(posted['/safe-accounts/2/update-deployment'], undefined);
    });
  }
});
