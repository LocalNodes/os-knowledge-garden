import { Link } from 'expo-router';
import { useState } from 'react';

import type { Vote } from '@/api';
import { choiceLabel } from '@/messages';
import { openSheet } from '@/phone';
import { useSession } from '@/session';

import { Button, LinkRow, Notice } from './components';

/** Where the site's page sends the sheet when it is done. It carries nothing, so the vote is asked for again. */
const BACK = 'localnodes://back';

/** The site's page for one vote, for the sheet. Null for anything but a page of this community, whatever the answer holds. */
function sheetPage(site: string | null, page: string): string | null {
  return site && /^\/(?![/\\])[^?#\s]*$/.test(page) ? `https://${site}${page}?sheet=1` : null;
}

/**
 * What the person can do about a vote. The choice is made on the site's page, right where the wallet is asked, so the
 * app never says one thing while the wallet confirms another.
 */
export function Ballot({
  vote,
  unchecked,
  looking,
  look,
}: {
  vote: Vote;
  /** The last look at the vote failed, so `vote` may be old. */
  unchecked: boolean;
  /** The vote is being asked for again. */
  looking: boolean;
  /** Asks the site for the vote again. */
  look: () => void;
}) {
  const { site } = useSession();
  const [open, setOpen] = useState(false);
  const [failed, setFailed] = useState(false);
  /** The vote as it was when the person went to the site's page, until something about it changes. */
  const [before, setBefore] = useState<Pick<Vote, 'yourVote' | 'standing'> | null>(null);
  if (before && (before.yourVote !== vote.yourVote || before.standing !== vote.standing)) setBefore(null);

  const page = sheetPage(site, vote.page);
  const busy = open || (before !== null && looking);
  const go = async () => {
    if (!page) return;
    setOpen(true);
    setFailed(false);
    setBefore(null);
    try {
      await openSheet(page, BACK);
      // However the sheet closed, only the site knows what happened there.
      setBefore({ yourVote: vote.yourVote, standing: vote.standing });
      look();
    } catch {
      setFailed(true);
    }
    setOpen(false);
  };
  const problem = failed ? <Notice tone="danger">We couldn&apos;t open the page of {site}. Try again.</Notice> : null;

  switch (vote.standing) {
    case 'can': {
      const yours = vote.yourVote && choiceLabel[vote.yourVote];
      const label = yours ? 'Change your vote' : 'Vote';
      return (
        <>
          {problem}
          {yours ? <Notice tone="success">You voted {yours}. You can change it until voting ends.</Notice> : null}
          {before && !busy ? (
            <Notice>
              {unchecked
                ? "We couldn't check your vote. Pull down to look again."
                : yours
                  ? 'If you just changed it, wait a moment and pull down to look again.'
                  : "We don't see your vote yet. If you just voted, wait a moment and pull down to look again."}
            </Notice>
          ) : null}
          {page ? (
            <Button
              label={label}
              description={`${label}. Opens ${site}, where you choose and confirm with your wallet`}
              kind={yours ? 'quiet' : undefined}
              busy={busy}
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
          {page ? <Button label="Link a wallet" busy={busy} onPress={() => void go()} /> : null}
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
