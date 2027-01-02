import { Link, router, useNavigation } from 'expo-router';
import { useState } from 'react';

import type { Vote } from '@/api';
import { signedAt, voted } from '@/messages';
import { useSession } from '@/session';
import { isOurs } from '@/site-address';
import { inTime, toApiError } from '@/use-load';
import { hasWallet } from '@/wallet/wallet';

import { Button, LinkRow, Notice, Type } from './components';
import { useMissing } from './sent';
import type { Trip } from './trip';

/** What a trip to the site's page can change about a vote. */
export const voteMark = ({ yourVote, yourVoteAt, standing }: Vote) => `${yourVote} ${yourVoteAt} ${standing}`;

/** A trip only explains a vote that is later than the last one sent from here. */
export const laterThan =
  (last: number | null) =>
  ({ yourVoteAt }: Vote) =>
    last === null || (yourVoteAt ?? 0) > last;

/**
 * What the person can do about a vote. Where LocalNodes runs the site and it takes votes signed in the app, they choose
 * and sign here. Otherwise they do both on the site's own page. `old` says that the last look at the site failed.
 */
export function Ballot({ vote, trip, old }: { vote: Vote; trip: Trip; old: boolean }) {
  const { site, api, signOut } = useSession();
  const navigation = useNavigation();
  const missing = useMissing(vote);
  const [asking, setAsking] = useState(false);
  const { page, open, failed, check, go } = trip;
  const problem = failed ? <Notice tone="danger">We couldn&apos;t open the page of {site}. Try again.</Notice> : null;

  const start = async () => {
    if (!api || !hasWallet || !vote.signing || !isOurs(site)) return void (await go());
    setAsking(true);
    // A site that can't take votes from the app says no to this.
    const no = await inTime(api.publicNotice(vote.group.id)).then(() => null, toApiError);
    setAsking(false);
    // They may have gone elsewhere by now.
    if (!navigation.isFocused()) return;
    if (no?.kind === 'signed-out') return void (await signOut());
    if (!no) router.push({ pathname: '/cast/[id]', params: { id: vote.id } });
    else await go();
  };

  switch (vote.standing) {
    case 'can': {
      const yours = voted(vote);
      const unsure = missing !== null || check === 'checking' || check === 'failed';
      const label = yours ? 'Change your vote' : 'Vote';
      return (
        <>
          {problem}
          {missing !== null ? <Missing at={missing} yours={yours} /> : null}
          {yours && !unsure && old ? <Notice>Last we knew, you voted {yours}.</Notice> : null}
          {yours && !unsure && !old ? (
            <Notice tone="success">You voted {yours}. You can change it until voting ends.</Notice>
          ) : null}
          {yours && !unsure && vote.yourVoteAt ? (
            <Type tone="small">Did you vote later than that? Give it a minute and pull down to look again.</Type>
          ) : null}
          {missing === null && check === 'checking' ? <Notice>Checking your vote…</Notice> : null}
          {missing === null && check === 'failed' ? (
            <Notice>
              We couldn&apos;t check your vote. {yours ? `Last we knew, it was ${yours}. ` : ''}Pull down to look again.
            </Notice>
          ) : null}
          {missing === null && (check === 'unchanged' || check === 'changed') ? (
            <Notice>
              {yours
                ? 'If you just changed it, wait a moment and pull down to look again.'
                : "We don't see your vote yet. If you just voted, wait a moment and pull down to look again."}
            </Notice>
          ) : null}
          {page ? (
            <Button
              label={label}
              description={`${label}. You choose and confirm with your wallet`}
              kind={yours ? 'quiet' : undefined}
              busy={open || asking}
              onPress={() => void start()}
            />
          ) : (
            <Notice>You can only vote in a real community.</Notice>
          )}
        </>
      );
    }
    case 'no-wallet':
      return (
        <>
          {problem}
          <Notice>Voting needs a wallet linked to your account. It&apos;s free, and you do it once.</Notice>
          {page ? <Button label="Link a wallet" busy={open} onPress={() => void go()} /> : null}
        </>
      );
    case 'not-approved':
      return <Notice>You can vote once an organizer approves you.</Notice>;
    case 'too-recent':
      return <Notice>You were approved after this vote started, so you can vote on the next one.</Notice>;
    case 'members-only':
      return (
        <>
          <Notice>Only members of {vote.group.title} can vote.</Notice>
          <Link href={{ pathname: '/group/[id]', params: { id: vote.group.id } }} asChild>
            <LinkRow title="See the group" />
          </Link>
        </>
      );
    case 'unknown':
      return <Notice>We couldn&apos;t check whether you can vote. Pull down to try again.</Notice>;
    default:
      return null;
  }
}

/** Said while the site doesn't show the last vote that was sent from here. */
export function Missing({ at, yours }: { at: number; yours: string | null }) {
  return (
    <Notice>
      We don&apos;t see the vote you signed {signedAt(at)} yet, so we can&apos;t say that it counts.{' '}
      {yours ? `The site still shows ${yours}. ` : ''}Pull down to look again in a minute.
    </Notice>
  );
}
