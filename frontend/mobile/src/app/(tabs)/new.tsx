import { Link, type Href } from 'expo-router';

import { useSession } from '@/session';
import { LinkRow, SignInButton, StageScreen, Type } from '@/ui/components';
import { Rows } from '@/ui/lists';
import { NewScreen } from '@/ui/new-screen';
import { stage } from '@/ui/theme';

export default function New() {
  if (useSession().visiting)
    return (
      <StageScreen
        stage={
          <Type tone="display" style={{ color: stage.text }}>
            Add something to your community
          </Type>
        }>
        <Type>Posts, topics, events and groups come from members.</Type>
        <SignInButton />
      </StageScreen>
    );
  return (
    <NewScreen
      title="Add something to your community"
      form={({ group, places, topicTypes }) => {
        const may = [
          places.some(({ posts }) => posts?.length > 0)
            ? { href: '/new/post', title: 'Post', detail: 'Say something short. It shows in the feed.' }
            : null,
          topicTypes.length > 0 && places.some(({ topics }) => topics.length > 0)
            ? { href: '/new/topic', title: 'Topic', detail: 'Share news or start a discussion.' }
            : null,
          places.some(({ events }) => events.length > 0)
            ? { href: '/new/event', title: 'Event', detail: 'Pick a day and let people sign up.' }
            : null,
          group ? { href: '/new/group', title: 'Group', detail: 'Bring people together around one thing.' } : null,
        ].filter((one) => one !== null);
        if (may.length === 0)
          return <Type tone="muted">You can&apos;t add anything here yet. Join a group first.</Type>;
        return (
          <Rows>
            {may.map(({ href, ...row }) => (
              <Link key={href} href={href as Href} asChild>
                <LinkRow {...row} />
              </Link>
            ))}
          </Rows>
        );
      }}
    />
  );
}
