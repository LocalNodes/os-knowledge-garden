import type { Approval, Payment, TypedData } from '@/api';
import { OtherWallet } from '@/wallet/sign-vote';
import { signature } from '@/wallet/talk';
import { WalletRefused, type Ask } from '@/wallet/wallet';

/** What the site wants signed isn't the payment on the screen. */
export class NotThisPayment extends Error {}

/** The fund's own form for an approval (Safe). It hashes the types as written, so their order counts. */
const SAFE_TX = [
  { name: 'to', type: 'address' },
  { name: 'value', type: 'uint256' },
  { name: 'data', type: 'bytes' },
  { name: 'operation', type: 'uint8' },
  { name: 'safeTxGas', type: 'uint256' },
  { name: 'baseGas', type: 'uint256' },
  { name: 'gasPrice', type: 'uint256' },
  { name: 'gasToken', type: 'address' },
  { name: 'refundReceiver', type: 'address' },
  { name: 'nonce', type: 'uint256' },
];
const IN_DOMAIN = [
  { name: 'chainId', type: 'uint256' },
  { name: 'verifyingContract', type: 'address' },
];
/** Ethereum's test network, where practice money lives. The app signs for no other. */
const PRACTICE_NETWORK = 11155111;
const NOBODY = `0x${'0'.repeat(40)}`;

const isAddress = (value: unknown): value is string => typeof value === 'string' && /^0x[0-9a-fA-F]{40}$/.test(value);
/** Short enough to always fit the 256 bits that it is signed in. */
const isNumber = (value: unknown): value is string => typeof value === 'string' && /^(?:0|[1-9]\d{0,76})$/.test(value);

/**
 * All of the amount, to the last digit, such as '0.03 practice coins'. Null when the site doesn't say it exactly. The app
 * names the unit itself: it signs for one network only, and a unit from the site could make an amount look smaller.
 */
export function exactAmount({ value, coin }: Pick<Payment, 'value' | 'coin'>): string | null {
  if (!isNumber(value) || coin?.decimals !== 18) return null;
  const digits = value.padStart(19, '0');
  const rest = digits.slice(-18).replace(/0+$/, '');
  return `${digits.slice(0, -18)}${rest && `.${rest}`} practice coins`;
}

/**
 * Everything about a payment that someone agrees to, as one text. What stands on the screen, what is signed and what the
 * receipt is about have to be the same one. Who approved and how far it is may change meanwhile.
 */
export const termsOf = ({ id, kind, group, title, to, account, value, practice, transaction }: Payment): string =>
  JSON.stringify([
    id,
    kind,
    group.id,
    group.title,
    title,
    to,
    account?.toLowerCase(),
    value,
    practice,
    transaction?.fund.toLowerCase(),
    transaction?.chainId,
    transaction?.nonce,
  ]);

/** Whether the app can have this payment signed at all. Everything else is approved on the site's own page. */
export function signsHere(payment: Payment): boolean {
  const { kind, yourStep, practice, account, transaction } = payment;
  return (
    kind === 'payment' &&
    yourStep === 'approve' &&
    practice === true &&
    isAddress(account) &&
    exactAmount(payment) !== null &&
    !!transaction &&
    isAddress(transaction.fund) &&
    transaction.chainId === PRACTICE_NETWORK &&
    isNumber(transaction.nonce)
  );
}

/**
 * Has the wallet sign one approval. The app writes the message itself, from the payment the person sees: which fund, on
 * which network, the payment's number in it, the account, the amount, and nothing besides. What the site wants signed has
 * to say the same, or nothing is signed.
 */
export async function signApproval(
  ask: Ask,
  account: string,
  approval: Approval,
  payment: Payment,
  about: string,
): Promise<string> {
  if (!isAddress(approval.address) || approval.address.toLowerCase() !== account.toLowerCase()) throw new OtherWallet();
  const { chainId, domain, message, group, title } = approval;
  const { transaction } = payment;
  const { to, value, data, operation, gasPrice, gasToken, refundReceiver, safeTxGas, baseGas, nonce } = message;
  if (
    !signsHere(payment) ||
    !transaction ||
    group.id !== payment.group.id ||
    group.title !== payment.group.title ||
    title !== payment.title ||
    chainId !== transaction.chainId ||
    domain.chainId !== transaction.chainId ||
    !isAddress(domain.verifyingContract) ||
    domain.verifyingContract.toLowerCase() !== transaction.fund.toLowerCase() ||
    nonce !== transaction.nonce ||
    !isAddress(to) ||
    to.toLowerCase() !== payment.account!.toLowerCase() ||
    value !== payment.value ||
    data !== '0x' ||
    operation !== 0 ||
    // A price here would pay someone else out of the fund, on top of the amount.
    gasPrice !== '0' ||
    gasToken !== NOBODY ||
    refundReceiver !== NOBODY ||
    safeTxGas !== '0' ||
    baseGas !== '0'
  )
    throw new NotThisPayment();

  // The wallet may start on another network. If it won't change, it can still refuse to sign.
  await ask('wallet_switchEthereumChain', [{ chainId: `0x${chainId.toString(16)}` }], about).catch((error: unknown) => {
    if (!(error instanceof WalletRefused)) throw error;
  });
  const typed: TypedData = {
    domain: { chainId, verifyingContract: domain.verifyingContract },
    types: { EIP712Domain: IN_DOMAIN, SafeTx: SAFE_TX },
    primaryType: 'SafeTx',
    message: { to, value, data, operation, safeTxGas, baseGas, gasPrice, gasToken, refundReceiver, nonce },
  };
  const signed = signature(await ask('eth_signTypedData_v4', [account, JSON.stringify(typed)], about));
  if (!signed) throw new WalletRefused();
  return signed;
}
