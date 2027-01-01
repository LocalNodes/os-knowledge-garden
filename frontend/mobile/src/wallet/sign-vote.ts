import type { Ballot, Choice, SignedVote, TypedData, Vote } from '@/api';
import { signature } from '@/wallet/talk';
import { WalletRefused, type Ask } from '@/wallet/wallet';

/** The wallet in the app isn't the one linked to the person's account. */
export class OtherWallet extends Error {}

/** What the voting service, and so the wallet, calls each choice. */
export const NUMBER: Record<Choice, number> = { for: 1, against: 2, abstain: 3 };

/** The voting service's own form for a vote (Snapshot). It hashes the types as written, so their order counts. */
const VOTE = [
  { name: 'from', type: 'string' },
  { name: 'space', type: 'string' },
  { name: 'timestamp', type: 'uint64' },
  { name: 'proposal', type: 'string' },
  { name: 'choice', type: 'uint32' },
  { name: 'reason', type: 'string' },
  { name: 'app', type: 'string' },
  { name: 'metadata', type: 'string' },
];
const IN_DOMAIN = [
  { name: 'name', type: 'string' },
  { name: 'version', type: 'string' },
  { name: 'chainId', type: 'uint256' },
];

/**
 * Has the wallet sign one choice. The app writes the message itself, from the vote and the choice the person sees, and
 * takes only the time, the app's name and the spelling of their address from the site. So a mixed-up ballot can't turn
 * their signature into a vote on something else.
 */
export async function signVote(
  ask: Ask,
  account: string,
  ballot: Ballot,
  vote: Pick<Vote, 'signing'>,
  choice: Choice,
  about: string,
): Promise<SignedVote> {
  if (ballot.address.toLowerCase() !== account.toLowerCase()) throw new OtherWallet();
  const { from, timestamp, app } = ballot.typedData.message;
  if (
    !vote.signing ||
    typeof from !== 'string' ||
    from.toLowerCase() !== account.toLowerCase() ||
    !Number.isSafeInteger(timestamp) ||
    !Number.isSafeInteger(ballot.chainId) ||
    typeof app !== 'string'
  )
    throw new Error('The site sent something else to sign.');
  const message = {
    from,
    space: vote.signing.space,
    timestamp,
    proposal: vote.signing.proposal,
    choice: NUMBER[choice],
    reason: '',
    app,
    metadata: '{}',
  };

  // WaaP refuses a vote that doesn't name its network, and it may start on another one. If it won't change, it can still
  // refuse to sign.
  await ask('wallet_switchEthereumChain', [{ chainId: `0x${ballot.chainId.toString(16)}` }], about).catch(
    (error: unknown) => {
      if (!(error instanceof WalletRefused)) throw error;
    },
  );
  const domain = { name: 'snapshot', version: '0.1.4', chainId: ballot.chainId };
  const data: TypedData = { domain, types: { EIP712Domain: IN_DOMAIN, Vote: VOTE }, primaryType: 'Vote', message };
  const sig = signature(await ask('eth_signTypedData_v4', [account, JSON.stringify(data)], about));
  if (!sig) throw new WalletRefused();
  return { address: from, sig, data: { domain, types: { Vote: VOTE }, message } };
}
