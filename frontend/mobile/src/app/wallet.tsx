import { useState } from 'react';
import { View } from 'react-native';

import { Button, Notice, StageScreen, Type } from '@/ui/components';
import { space, stage } from '@/ui/theme';
import { firstAccount, signature, type WalletMethod } from '@/wallet/talk';
import { useWallet, WalletClosed, WalletRefused } from '@/wallet/wallet';

/** The practice network (Sepolia). WaaP refuses to sign a vote that doesn't name its network. */
const CHAIN = 11155111;

/** Shaped like a real vote, for a decision that doesn't exist. It goes to nobody. */
const practiceVote = (from: string) => ({
  domain: { name: 'snapshot', version: '0.1.4', chainId: CHAIN },
  primaryType: 'Vote',
  types: {
    EIP712Domain: [
      { name: 'name', type: 'string' },
      { name: 'version', type: 'string' },
      { name: 'chainId', type: 'uint256' },
    ],
    Vote: [
      { name: 'from', type: 'address' },
      { name: 'space', type: 'string' },
      { name: 'timestamp', type: 'uint64' },
      { name: 'proposal', type: 'bytes32' },
      { name: 'choice', type: 'uint32' },
      { name: 'reason', type: 'string' },
      { name: 'app', type: 'string' },
      { name: 'metadata', type: 'string' },
    ],
  },
  message: {
    from,
    space: 'practice.example',
    timestamp: Math.floor(Date.now() / 1000),
    proposal: `0x${'0'.repeat(64)}`,
    choice: 1,
    reason: 'Trying the wallet',
    app: 'practice',
    metadata: '{}',
  },
});

const hex = (text: string) =>
  `0x${[...new TextEncoder().encode(text)].map((b) => b.toString(16).padStart(2, '0')).join('')}`;

/** A trial of WaaP's wallet inside the app. Nothing here reaches the community's site, and nothing can move money. */
export default function TryWallet() {
  const ask = useWallet();
  const [account, setAccount] = useState<string | null>(null);
  const [busy, setBusy] = useState(false);
  const [said, setSaid] = useState<{ tone: 'success' | 'danger'; text: string } | null>(null);

  const go = async (steps: () => Promise<string>) => {
    setBusy(true);
    setSaid(null);
    try {
      setSaid({ tone: 'success', text: await steps() });
    } catch (error) {
      const text =
        error instanceof WalletClosed
          ? 'You closed the wallet, so nothing was approved.'
          : error instanceof WalletRefused
            ? 'The wallet says it was not approved.'
            : "The wallet didn't load. Check your connection and try again.";
      setSaid({ tone: 'danger', text });
    } finally {
      setBusy(false);
    }
  };
  const signIn = async () => {
    await ask('login');
    const found = firstAccount(await ask('eth_accounts'));
    if (!found) throw new WalletRefused();
    setAccount(found);
    return 'You are signed in to your wallet.';
  };
  const signVote = async (from: string) => {
    // The wallet starts on another network. If it won't change, signing itself shows whether that matters.
    await ask('wallet_switchEthereumChain', [{ chainId: `0x${CHAIN.toString(16)}` }]).catch((error: unknown) => {
      if (!(error instanceof WalletRefused)) throw error;
    });
    return sign('eth_signTypedData_v4', [from, JSON.stringify(practiceVote(from))]);
  };
  const sign = async (method: WalletMethod, params: unknown[]) => {
    if (!signature(await ask(method, params))) throw new WalletRefused();
    return 'Signed in the app. It was only a try, and it was sent to nobody.';
  };

  return (
    <StageScreen
      stage={
        <Type tone="display" style={{ color: stage.text }}>
          Your wallet, in the app
        </Type>
      }>
      <Type>This is a trial. Nothing you sign here is sent anywhere, and no money can move.</Type>
      {said ? <Notice tone={said.tone}>{said.text}</Notice> : null}
      {account ? (
        <View style={{ gap: space.sm }}>
          <Type tone="label">Wallet address</Type>
          <Type tone="small" selectable>
            {account}
          </Type>
          <Button
            label="Sign a sentence"
            busy={busy}
            onPress={() => void go(() => sign('personal_sign', [hex('Trying my wallet in the app.'), account]))}
          />
          <Type tone="small">In the practice vote, your wallet says Choice 1. That means For.</Type>
          <Button label="Sign a practice vote" busy={busy} onPress={() => void go(() => signVote(account))} />
          <Button
            label="Sign out of the wallet"
            kind="quiet"
            busy={busy}
            onPress={() =>
              void go(async () => {
                await ask('logout');
                setAccount(null);
                return 'You are signed out of your wallet.';
              })
            }
          />
        </View>
      ) : (
        <Button label="Sign in to your wallet" busy={busy} onPress={() => void go(signIn)} />
      )}
    </StageScreen>
  );
}
