import {
  ApiError,
  approvalSeats,
  votesCast,
  type Author,
  type Choice,
  type EventSummary,
  type FeedItem,
  type GroupSummary,
  type JoinMethod,
  type PaymentSummary,
  type Seat,
  type Visibility,
  type VotePayment,
  type VoteSummary,
} from '@/api';
import { JoinedOnly, StaleSignIn } from '@/connect';
import { Declined, NoAppSignIn } from '@/oauth';
import { NotThisPayment } from '@/wallet/sign-approval';
import { OtherWallet } from '@/wallet/sign-vote';
import { refusedText, WalletBusy, WalletClosed, WalletRefused, WalletUnreachable } from '@/wallet/wallet';
import { ago, ahead, formatMoment, formatSecond } from '@/when';

export function loadProblem(error: ApiError, thing: string): { title: string; detail: string; canRetry: boolean } {
  switch (error.kind) {
    case 'offline':
      return { title: "You're offline", detail: `Connect to the internet to see ${thing}.`, canRetry: true };
    case 'not-found':
      return { title: "We can't find this", detail: 'It may have been moved or deleted.', canRetry: false };
    case 'not-allowed':
      return { title: "You can't see this", detail: 'Only some members of the community can.', canRetry: false };
    default:
      return { title: 'Something went wrong', detail: `We couldn't load ${thing}.`, canRetry: true };
  }
}

/** Why a community couldn't be opened from the list. */
export function openProblem(error: unknown, site: string): string {
  if (error instanceof NoAppSignIn) return `${site} isn't open in the app yet. You can still use it in your browser.`;
  if (error instanceof ApiError && error.kind === 'offline')
    return `We couldn't reach ${site}. Check the address and your connection.`;
  return `We couldn't open ${site}. Try again in a moment.`;
}

export function signInProblem(error: unknown, site = 'your community'): string {
  if (error instanceof NoAppSignIn)
    return `${site} doesn't offer sign-in from this app. You can still use it in your browser.`;
  if (error instanceof Declined) return "You didn't allow the app to sign you in. Press Sign in to try again.";
  if (error instanceof StaleSignIn)
    return 'That sign-in took too long or was already used. Press Sign in to start again.';
  if (error instanceof ApiError && error.kind === 'offline') {
    return `We couldn't reach ${site}. Check the address and your connection.`;
  }
  if (error instanceof JoinedOnly) {
    return error.sure
      ? `You've joined, but signing in didn't finish. Press Sign in.`
      : `The connection dropped, so you may have joined already. Press Sign in to find out.`;
  }
  switch (error instanceof ApiError ? error.reason : null) {
    case 'waiting':
      return 'An organizer has to let you in first. Try again after that.';
    case 'blocked':
      return `Your account at ${site} is blocked. Ask an organizer.`;
    case 'expired':
      return 'That took too long. Press Sign in to start again.';
    case 'busy':
      return 'The site is busy. Wait a minute and try again.';
  }
  return "We couldn't sign you in. Nothing was saved.";
}

export function signUpProblem(error: ApiError): string {
  switch (error.kind) {
    case 'conflict':
      return 'This event changed while you were looking. Here is how it is now.';
    case 'offline':
      return "The connection dropped. Once you're back online, check whether you're signed up before you press again.";
    case 'not-allowed':
      return "You can't sign up for this event.";
    case 'not-found':
      return 'This event is no longer here.';
    default:
      return "That didn't work. Check below whether you're signed up before you press again.";
  }
}

export const visibilityLabel: Record<Visibility, string> = {
  public: 'Anyone can see this group',
  community: 'Community members can see this group',
  members: 'Only group members can see this group',
};

export function members({ memberCount }: GroupSummary): string {
  return memberCount === 1 ? '1 member' : `${memberCount} members`;
}

/** Who is going and what room is left, or null when the site tells neither. */
export function attendance({
  attendeeCount,
  spotsLeft,
}: Pick<EventSummary, 'attendeeCount' | 'spotsLeft'>): string | null {
  const places =
    spotsLeft === null
      ? null
      : spotsLeft <= 0
        ? 'No places left'
        : `${spotsLeft === 1 ? '1 place' : `${spotsLeft} places`} left`;
  if (attendeeCount === null) return places;
  const going =
    attendeeCount === 0
      ? 'Nobody has signed up yet'
      : attendeeCount === 1
        ? '1 person is going'
        : `${attendeeCount} people are going`;
  return places ? `${going}. ${places}` : going;
}

/** One short line on where an event stands for this person, for lists. */
export function standing(event: EventSummary): string {
  switch (event.signup.state) {
    case 'going':
      return "You're going";
    case 'full':
      return 'Full';
    case 'closed':
      return 'Sign-ups are closed';
    case 'request-only':
      return 'An organizer confirms places';
    case 'members-only':
      return 'For group members';
    case 'sign-in':
    case 'open':
      return (
        attendance({
          attendeeCount: event.spotsLeft === null ? event.attendeeCount : null,
          spotsLeft: event.spotsLeft,
        }) ?? (event.signup.state === 'open' ? 'Open' : 'Sign in to take part')
      );
  }
}

export const audience: Record<Visibility, string> = {
  public: 'Anyone',
  community: 'Community members',
  members: 'Only members of the group',
};

export const joining: Record<JoinMethod, string> = {
  open: 'Anyone who can see it joins at once',
  'request-only': 'People ask, and an organizer lets them in',
  closed: 'Only people you invite',
};

/** What the person chose if it is allowed here. Otherwise the community, before anything wider. */
export function firstVisibility(allowed: Visibility[], wanted: Visibility): Visibility {
  if (allowed.includes(wanted)) return wanted;
  return (['community', 'members', 'public'] as const).find((one) => allowed.includes(one)) ?? wanted;
}

/** Who wrote something and when, such as 'Bo Lindqvist, 2 hours ago'. */
export function byline(author: Author, at: string): string {
  return [author?.name, ago(at)].filter(Boolean).join(', ');
}

/** What something in the feed is, for the line above it. */
export function kindOf(item: FeedItem): string {
  switch (item.kind) {
    case 'event':
      return 'New event';
    case 'topic':
      return item.topic.type ?? 'Topic';
    case 'post':
      return 'Post';
  }
}

/** How much was said about something, or nothing when nobody did. */
export function talk(count: number): string {
  return count === 0 ? '' : count === 1 ? '1 comment' : `${count} comments`;
}

/** What went wrong with the wallet, or null when it was something else. `so` is what that means. */
export function walletProblem(error: unknown, so: string): string | null {
  if (error instanceof WalletClosed) return `You closed the wallet, so ${so}.`;
  if (error instanceof WalletRefused) return refusedText(error, so);
  if (error instanceof WalletBusy) return 'Your wallet is still busy. Wait a moment and try again.';
  if (error instanceof WalletUnreachable)
    return `Your wallet didn't load, so ${so}. Check your connection and try again.`;
  if (error instanceof OtherWallet)
    return `That isn't the wallet linked to your account, so ${so}. Try again with the right email.`;
  if (error instanceof NotThisPayment)
    return `The site asked for something else than this payment, so ${so}. Approve it on the site's own page.`;
  return null;
}

/** The site won't take an approval before something public is read. Another group with the same fund may have a notice too. */
export const unreadNotice = (here: boolean): string =>
  here
    ? 'What becomes public has changed. Read it again, then approve.'
    : "There is more about what becomes public that you haven't read, and the app can't show it. Approve it on the website.";

/** Which payment of which fund this is, for telling apart two that are otherwise the same. */
export const whichPayment = ({ fund, nonce }: { fund: string; nonce: string }): string =>
  `Payment number ${nonce} of the fund ${fund}, on the Sepolia test network`;

/** Why the site didn't take an approval that was signed in the app. `so` is what that means. */
export function approveProblem({ kind, reason }: ApiError, so: string): string {
  switch (reason) {
    case 'refused':
      return "The site couldn't take this approval from the app. Approve it on the website.";
    case 'notice-changed':
      return 'What becomes public has changed. Read it again, then approve.';
    case 'no-wallet':
      return `Your account has no linked wallet any more, so ${so}.`;
    case 'wrong-account':
      return `This isn't the wallet linked to your account, so ${so}.`;
    case 'not-approver':
      return "You don't approve this group's payments any more.";
    case 'goes-by-vote':
      return 'The group decides on this payment with a vote.';
    case 'already':
      return 'You approved this payment before.';
    case 'sent':
      return 'This payment was sent already.';
    case 'cancelled':
      return 'This payment was cancelled.';
    case 'not-in-app':
      return "This community doesn't take approvals from the app yet. Approve it on the website.";
    case 'on-page':
      return 'This one can only be approved on the website.';
    case 'busy':
      return `The site is busy, so ${so}. Wait a minute and try again.`;
  }
  if (kind === 'not-found') return `The site can't find this payment any more, so ${so}.`;
  if (kind === 'offline') return `You're offline, so ${so}. Try again once you're back.`;
  return `That didn't work, so ${so}. Try again.`;
}

/** Why the site didn't take a vote that was signed in the app. */
export function castProblem({ kind, reason }: ApiError): string {
  switch (reason) {
    case 'public-notice':
    case 'notice-changed':
      return 'What becomes public has changed. Read it again, then vote. Your vote was not taken.';
    case 'no-wallet':
      return 'Your account has no linked wallet any more, so your vote was not taken.';
    case 'wrong-account':
      return "This isn't the wallet linked to your account, so your vote was not taken.";
    case 'members-only':
      return 'Only members of this group can vote.';
    case 'no-power':
      return "You couldn't vote yet when this one started, so your vote was not taken.";
    case 'closed':
      return 'Voting is not open any more, so your vote was not taken.';
    case 'busy':
      return 'The site is busy, so your vote was not taken. Wait a minute and try again.';
    case 'refused':
      return 'The site did not take your vote. Try again.';
  }
  if (kind === 'offline') return "You're offline, so your vote wasn't submitted. Try again once you're back.";
  return "That didn't work, so your vote was not taken. Try again.";
}

export function createProblem(error: ApiError): string {
  switch (error.kind) {
    case 'invalid':
      // The site may send its own sentence. Without one the message is only the kind.
      return error.message === error.kind ? "The community didn't accept this. Check it and try again." : error.message;
    case 'offline':
      return "The connection dropped. What you wrote is still here. Press the button again once you're back online. It won't be added twice.";
    case 'not-allowed':
    case 'not-found':
    case 'conflict':
      return "You can't add this here.";
    default:
      return "That didn't work. What you wrote is still here, so you can try again. It won't be added twice.";
  }
}

export function membershipProblem(error: ApiError): string {
  switch (error.kind) {
    case 'conflict':
      return 'This group changed while you were looking. Here is how it is now.';
    case 'offline':
      return "The connection dropped. Once you're back online, check whether it worked before you press again.";
    case 'not-allowed':
      return "You can't do that in this group.";
    default:
      return "That didn't work. Check below before you press again.";
  }
}

export const choiceLabel: Record<Choice, string> = { for: 'For', against: 'Against', abstain: 'Abstain' };

/** When a vote was signed, from the seconds in its message. */
export const signedAt = (seconds: number) => formatSecond(new Date(seconds * 1000).toISOString());

/**
 * Which vote of this person's the site has, and when they signed it. The site can run a little behind, so the time lets
 * them see whether it is their latest.
 */
export function voted({ yourVote, yourVoteAt }: VoteSummary): string | null {
  if (!yourVote) return null;
  const when = yourVoteAt ? `, ${signedAt(yourVoteAt)}` : '';
  return `${choiceLabel[yourVote]}${when}`;
}

/** Where a vote stands for this person, for lists. `missing` says that the site doesn't show their last vote yet. */
export function voteStanding(vote: VoteSummary, missing = false): string {
  switch (vote.state) {
    case 'upcoming':
      return `Voting starts ${ahead(vote.startsAt)}`;
    case 'open': {
      const ends = `Ends ${ahead(vote.endsAt)}`;
      if (missing) return `We don't see your last vote yet. ${ends}`;
      const yours = voted(vote);
      if (yours) return `You voted ${yours}. ${ends}`;
      return vote.needsVote ? `We don't see a vote from you yet. ${ends}` : ends;
    }
    case 'counting':
      return 'Votes are being counted';
    case 'passed':
      return outcome(vote.payment);
    case 'not-passed':
      return "Didn't pass";
  }
}

/** What came of a vote that passed. Passing alone doesn't mean the money went out. */
function outcome(payment: VotePayment | null): string {
  switch (payment?.progress) {
    case 'waiting':
      return "Passed. The payment hasn't gone out yet";
    case 'sending':
      return 'Passed. The payment is on its way';
    case 'paid':
      return 'Passed and paid';
    case 'stopped':
      return "Passed, but the payment didn't go out";
    default:
      return 'Passed';
  }
}

/** When voting ends or ended, on the phone's own clock. */
export function votingTime({ state, startsAt, endsAt }: VoteSummary): string {
  if (state === 'upcoming') return `Voting starts ${formatMoment(startsAt)} and ends ${formatMoment(endsAt)}`;
  return state === 'open'
    ? `Voting ends ${formatMoment(endsAt)} (${ahead(endsAt)})`
    : `Voting ended ${formatMoment(endsAt)}`;
}

/** How many voted and how many it takes, or that the site doesn't know. */
export function turnout({ results, state }: VoteSummary): string {
  if (state === 'counting') return 'The votes are being counted';
  if (state === 'upcoming') return 'Nobody can vote yet';
  if (!results) return "We can't show the votes right now";
  const over = state !== 'open';
  const cast = votesCast(results);
  const votes = cast === 1 ? '1 vote' : `${cast} votes`;
  return over
    ? `${votes}. It needed at least ${results.needed}`
    : `${votes} so far. It needs at least ${results.needed}`;
}

/** An amount with its currency. */
export function price({ amount }: Pick<VotePayment, 'amount'>): string {
  return amount ?? "an amount we can't show right now";
}

/** Who a payment goes to. */
export function payee({ to, account }: Pick<VotePayment, 'to' | 'account'>): string {
  return to ?? (account ? 'an account outside the group' : "someone only the group's members can see");
}

/** Its title, or what it is when only the group's members see more. */
export function paymentTitle({ title, kind }: PaymentSummary): string {
  if (title) return title;
  return kind === 'payment' ? 'A payment' : kind === 'change' ? 'A change to who approves' : 'Something else';
}

/** How many approved it and how many it takes. */
export function approvals({ approvals, needed }: PaymentSummary): string {
  return needed === null
    ? `${approvals} ${approvals === 1 ? 'approval' : 'approvals'}`
    : `${approvals} of ${needed} approvals`;
}

/** Where a payment stands, for this person too. */
export function paymentStanding(payment: PaymentSummary): string {
  switch (payment.state) {
    case 'needs-approvals':
      if (payment.yourStep === 'approve') return `Waiting for you. ${approvals(payment)}`;
      return payment.youApproved ? `You approved it. ${approvals(payment)}` : approvals(payment);
    case 'waiting':
      return 'Approved. An earlier one goes first';
    case 'ready':
      return payment.yourStep === 'send' ? 'Approved. You can send it now' : 'Approved and ready to send';
    case 'sending':
      return 'On its way';
    case 'sent':
      return payment.kind === 'payment' ? 'Sent' : 'Done';
    case 'failed':
      return payment.kind === 'payment' ? "Didn't go through, so no money moved" : "Didn't go through";
    // It may have gone out, so never "failed" and never "paid".
    case 'unconfirmed':
      return "Couldn't confirm whether it went out";
    case 'cancelled':
      return 'Cancelled';
  }
}

/** The ring's places. A mark on the person's own reads as "done", so there is none where it isn't. */
export function paymentSeats(payment: PaymentSummary): Seat[] {
  const undone = payment.state === 'failed' || payment.state === 'unconfirmed' || payment.state === 'cancelled';
  return approvalSeats(undone ? { ...payment, youApproved: false } : payment);
}

/** What is said before the amount. */
export function paymentVerb({ state }: PaymentSummary): string {
  if (state === 'sent') return 'Paid';
  return state === 'failed' || state === 'unconfirmed' || state === 'cancelled' ? 'Was to pay' : 'Pays';
}
