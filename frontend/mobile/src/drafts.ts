import { useState } from 'react';

import type { CommunityApi, NewEvent, NewGroup, NewPost, NewTopic } from '@/api';
import { newId } from '@/phone';
import { useCommunityApi } from '@/session';

interface Drafts {
  group: NewGroup;
  event: Omit<NewEvent, 'startsAt' | 'endsAt'> & { startsAt: Date; endsAt: Date };
  topic: NewTopic;
  post: NewPost;
}

/** Gone when the app closes or the person signs out. */
const kept = new WeakMap<CommunityApi, Partial<Drafts>>();

/**
 * What someone is writing. It survives leaving the screen by accident.
 *
 * Its id is chosen once, so that pressing the button again after a lost connection can't make the same thing twice.
 */
export function useDraft<K extends keyof Drafts>(
  kind: K,
  blank: () => Omit<Drafts[K], 'id'>,
  opened: Partial<Drafts[K]> = {},
): { draft: Drafts[K]; change: (changes: Partial<Drafts[K]>) => void; done: () => void } {
  const api = useCommunityApi();
  const [draft, setDraft] = useState<Drafts[K]>(
    () => ({ id: newId(), ...blank(), ...kept.get(api)?.[kind], ...opened }) as Drafts[K],
  );
  return {
    draft,
    change: (changes) => {
      const next = { ...draft, ...changes };
      kept.set(api, { ...kept.get(api), [kind]: next });
      setDraft(next);
    },
    done: () => void kept.set(api, { ...kept.get(api), [kind]: undefined }),
  };
}
