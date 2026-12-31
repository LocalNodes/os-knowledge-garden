import { useCallback, useEffect, useState } from 'react';
import { Pressable, StyleSheet, TextInput, View } from 'react-native';

import type { CommunityApi } from '@/api';
import { useCommunityApi } from '@/session';
import { StageScreen, Type } from '@/ui/components';
import { EventLink, GroupLink, PagedRows, TopicLink } from '@/ui/lists';
import { color, font, radius, size, space, stage, touchTarget } from '@/ui/theme';
import { usePages } from '@/use-pages';

const KINDS = ['Groups', 'Events', 'Topics'] as const;
type Kind = (typeof KINDS)[number];

/** Long enough that a word being typed isn't searched letter by letter. */
const PAUSE = 300;

export default function Find() {
  const [kind, setKind] = useState<Kind>('Groups');
  const [typed, setTyped] = useState('');
  const [words, setWords] = useState('');
  useEffect(() => {
    const timer = setTimeout(() => setWords(typed.trim()), PAUSE);
    return () => clearTimeout(timer);
  }, [typed]);

  const props = {
    words,
    top: (
      <View style={{ gap: space.md }}>
        <TextInput
          aria-label="Search this community"
          placeholder="Search this community"
          placeholderTextColor={color['text-muted']}
          value={typed}
          onChangeText={setTyped}
          onSubmitEditing={() => setWords(typed.trim())}
          autoCapitalize="none"
          autoCorrect={false}
          inputMode="search"
          enterKeyHint="search"
          clearButtonMode="while-editing"
          style={styles.search}
        />
        <View role="tablist" style={styles.kinds}>
          {KINDS.map((one) => (
            <Pressable
              key={one}
              role="tab"
              aria-label={one}
              aria-selected={one === kind}
              onPress={() => setKind(one)}
              style={[styles.kind, one === kind && styles.kindChosen]}>
              <Type tone="label" style={{ color: one === kind ? stage.bg : stage.text }}>
                {one}
              </Type>
            </Pressable>
          ))}
        </View>
      </View>
    ),
  };
  switch (kind) {
    case 'Groups':
      return <Groups {...props} />;
    case 'Events':
      return <Events {...props} />;
    case 'Topics':
      return <Topics {...props} />;
  }
}

interface ResultsProps {
  words: string;
  top: React.ReactNode;
}

function useFound<K extends 'findGroups' | 'findEvents' | 'findTopics'>(ask: K, words: string) {
  const api = useCommunityApi();
  type Found = Awaited<ReturnType<CommunityApi[K]>>['items'][number];
  return usePages<Found>(
    useCallback(
      (after) => api[ask]({ words, after }) as Promise<{ items: Found[]; next: string | null }>,
      [api, ask, words],
    ),
  );
}

const nothing = (things: string, words: string) =>
  words ? `No ${things} match “${words}”.` : `There are no ${things} you can see yet.`;

function Groups({ words, top }: ResultsProps) {
  const pages = useFound('findGroups', words);
  return (
    <StageScreen stage={top} refreshing={pages.refreshing} onRefresh={pages.refresh}>
      <PagedRows
        pages={pages}
        thing="groups"
        empty={nothing('groups', words)}
        row={(group) => <GroupLink key={group.id} group={group} />}
      />
    </StageScreen>
  );
}

function Events({ words, top }: ResultsProps) {
  const pages = useFound('findEvents', words);
  return (
    <StageScreen stage={top} refreshing={pages.refreshing} onRefresh={pages.refresh}>
      <PagedRows
        pages={pages}
        thing="events"
        empty={nothing('upcoming events', words)}
        row={(event) => <EventLink key={event.id} event={event} />}
      />
    </StageScreen>
  );
}

function Topics({ words, top }: ResultsProps) {
  const pages = useFound('findTopics', words);
  return (
    <StageScreen stage={top} refreshing={pages.refreshing} onRefresh={pages.refresh}>
      <PagedRows
        pages={pages}
        thing="topics"
        empty={nothing('topics', words)}
        row={(topic) => <TopicLink key={topic.id} topic={topic} />}
      />
    </StageScreen>
  );
}

const styles = StyleSheet.create({
  search: {
    minHeight: touchTarget,
    paddingHorizontal: space.md,
    borderRadius: radius.control,
    backgroundColor: color.surface,
    fontFamily: font.regular,
    fontSize: size.body,
    color: color.text,
  },
  kinds: { flexDirection: 'row', gap: space.sm },
  kind: {
    flex: 1,
    minHeight: touchTarget,
    alignItems: 'center',
    justifyContent: 'center',
    borderRadius: radius.pill,
    borderWidth: 1,
    borderColor: stage.line,
  },
  kindChosen: { backgroundColor: stage['text-muted'], borderColor: stage['text-muted'] },
});
