// Option-2 stub (19-APPKIT-SPIKE.md). Mapped from @reown/appkit, @reown/appkit/networks
// and @reown/appkit-adapter-ethers so the WaaP 2.4.2 WalletConnect chunk resolves without
// shipping any Reown code. Clicking WalletConnect then fails with a clear message, and
// nothing else in the modal is affected. Covers exactly the names WalletConnect-DXiTxC-F.mjs
// uses: createAppKit, the 12 networks, EthersAdapter, and the instance methods open,
// getIsConnectedState, subscribeAccount, getWalletProvider, disconnect.
export const WALLETCONNECT_UNAVAILABLE = 'WalletConnect is not available on this site. Use Browser Wallet, email or Google instead.';
const net = (id, name) => Object.freeze({ id, name });
export const mainnet = net(1, 'Ethereum');
export const sepolia = net(11155111, 'Sepolia');
export const optimism = net(10, 'OP Mainnet');
export const arbitrum = net(42161, 'Arbitrum One');
export const optimismGoerli = net(420, 'Optimism Goerli');
export const polygon = net(137, 'Polygon');
export const gnosis = net(100, 'Gnosis');
export const avalanche = net(43114, 'Avalanche');
export const aurora = net(1313161554, 'Aurora');
export const fantom = net(250, 'Fantom');
export const base = net(8453, 'Base');
export const celo = net(42220, 'Celo');
export class EthersAdapter {}
export function createAppKit() {
  return {
    open() { return Promise.reject(new Error(WALLETCONNECT_UNAVAILABLE)); },
    getIsConnectedState() { return false; },
    subscribeAccount() { return () => {}; },
    getWalletProvider() { return null; },
    disconnect() { return Promise.resolve(); },
  };
}
