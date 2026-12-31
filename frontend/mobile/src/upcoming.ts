import type { CommunityApi, Event } from '@/api';
import { toApiError } from '@/use-load';

/**
 * The next events of some groups, soonest first, with who is going.
 *
 * The site's event lists leave out attendance, so this asks for each event as
 * well. `limit` keeps that small; one call that answers both would replace it.
 */
export async function upcoming(api: CommunityApi, groupIds: string[], limit: number): Promise<Event[]> {
  const lists = await Promise.all(groupIds.map((id) => api.groupEvents(id)));
  const soonest = [...new Map(lists.flat().map((event) => [event.id, event])).values()]
    .sort((a, b) => Date.parse(a.startsAt) - Date.parse(b.startsAt))
    .slice(0, limit);
  const events = await Promise.all(
    soonest.map(async ({ id }) => {
      try {
        return await api.event(id);
      } catch (thrown) {
        const { kind } = toApiError(thrown);
        // Deleted or closed to this person since the list was made.
        if (kind === 'not-found' || kind === 'not-allowed') return null;
        throw thrown;
      }
    }),
  );
  return events.filter((event) => event !== null);
}
