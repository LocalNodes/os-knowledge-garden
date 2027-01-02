import { useEffect } from 'react';

import { send } from '@/phone';
import { useSession } from '@/session';
import { giveEmail } from '@/wallet/sign-in';
import { firstAccount } from '@/wallet/talk';
import { PERSONS_NO, useWallet, WalletClosed, WalletRefused } from '@/wallet/wallet';

/**
 * Right after signing in, asks the wallet for the person's email address, so that nobody types it twice. The wallet shows
 * its own question. Yes, no and "there is none" are all an answer, and after one the site asks no more. Anything that goes
 * wrong is silent: the next sign-in brings the question again.
 */
export function ShareEmail() {
  const { site, account, emailTicket } = useSession();
  const withWallet = useWallet();
  useEffect(() => {
    if (!site || !account || !emailTicket) return;
    let here = true;
    const share = async () => {
      const email = await withWallet(
        site,
        () => here,
        async ({ ask }) => {
          // Never the address of someone else's wallet.
          if (firstAccount(await ask('eth_accounts')) !== account) return null;
          const about = `So that ${site} can write to you`;
          return ask('silk_requestEmail', [], about).catch((error: unknown) => {
            if (
              here &&
              (error instanceof WalletClosed || (error instanceof WalletRefused && error.code === PERSONS_NO))
            )
              return '';
            throw error;
          });
        },
      );
      // The wallet is free again, however long the site takes.
      if (typeof email === 'string') await giveEmail(send, site, emailTicket, email.trim());
    };
    // The sign-in itself gives the wallet back first.
    const soon = setTimeout(() => void share().catch(() => undefined), 0);
    return () => {
      here = false;
      clearTimeout(soon);
    };
  }, [site, account, emailTicket, withWallet]);
  return null;
}
