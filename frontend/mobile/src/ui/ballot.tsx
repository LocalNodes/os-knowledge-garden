import { Link } from 'expo-router';

import type { Vote } from '@/api';
import { choiceLabel } from '@/messages';
import { useSession } from '@/session';

import { Button, LinkRow, Notice } from './components';
import type { Trip } from './trip';

/** What a trip to the site's page can change about a vote. */
export const voteMark = ({ yourVote, standing }: Vote) => `${yourVote} ${standing}`;

/**
 * What the person can do about a vote. The choice is made on the site's page, right where the wallet is asked, so the
 * app never says one thing while the wallet confirms another.
 */
export function Ballot({ vote, trip }: { vote: Vote; trip: Trip }) {
  const { site } = useSession();
  const { page, open, failed, check, go } = trip;
  const problem = failed ? <Notice tone="danger">We couldn&apos;t open the page of {site}. Try again.</Notice> : null;

  switch (vote.standing) {
    case 'can': {
      const yours = vote.yourVote && choiceLabel[vote.yourVote];
      const unsure = check === 'checking' || check === 'failed';
      const label = yours ? 'Change your vote' : 'Vote';
      return (
        <>
          {problem}
          {yours && !unsure ? (
            <Notice tone="success">You voted {yours}. You can change it until voting ends.</Notice>
          ) : null}
          {check === 'checking' ? <Notice>Checking your vote…</Notice> : null}
          {check === 'failed' ? (
            <Notice>
              We couldn&apos;t check your vote. {yours ? `Last we knew, it was ${yours}. ` : ''}Pull down to look again.
            </Notice>
          ) : null}
          {check === 'unchanged' ? (
            <Notice>
              {yours
                ? 'If you just changed it, wait a moment and pull down to look again.'
                : "We don't see your vote yet. If you just voted, wait a moment and pull down to look again."}
            </Notice>
          ) : null}
          {page ? (
            <Button
              label={label}
              description={`${label}. Opens ${site}, where you choose and confirm with your wallet`}
              kind={yours ? 'quiet' : undefined}
              busy={open}
              onPress={() => void go()}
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
