import {
  ApiError,
  type Author,
  type EventSummary,
  type FeedItem,
  type GroupSummary,
  type JoinMethod,
  type Visibility,
} from '@/api';
import { StaleSignIn } from '@/connect';
import { Declined, NoAppSignIn } from '@/oauth';
import { ago } from '@/when';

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

export function signInProblem(error: unknown, site = 'your community'): string {
  if (error instanceof NoAppSignIn)
    return `${site} doesn't offer sign-in from this app. You can still use it in your browser.`;
  if (error instanceof Declined) return "You didn't allow the app to sign you in. Press Sign in to try again.";
  if (error instanceof StaleSignIn)
    return 'That sign-in took too long or was already used. Press Sign in to start again.';
  if (error instanceof ApiError && error.kind === 'offline') {
    return `We couldn't reach ${site}. Check the address and your connection.`;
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
    case 'open':
      return (
        attendance({
          attendeeCount: event.spotsLeft === null ? event.attendeeCount : null,
          spotsLeft: event.spotsLeft,
        }) ?? 'Open'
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

/** The line above something in the feed: what it is, and where. */
export function heading(item: FeedItem): string {
  switch (item.kind) {
    case 'event':
      return item.event.group ? `New event in ${item.event.group.title}` : 'New event';
    case 'topic': {
      const what = item.topic.type ?? 'Topic';
      return item.topic.group ? `${what} in ${item.topic.group.title}` : what;
    }
    case 'post':
      return item.post.group ? `Post in ${item.post.group.title}` : 'Post';
  }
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
      return "You can't add this here. Try another place.";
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
