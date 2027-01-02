import { router } from 'expo-router';
import { useCallback } from 'react';
import { View } from 'react-native';

import { loadProblem } from '@/messages';
import { useCommunityApi, useSession } from '@/session';
import { Button, Notice, SignInButton, StageScreen, Type } from '@/ui/components';
import { GroupLink, Rows } from '@/ui/lists';
import { space, stage } from '@/ui/theme';
import { useLoad } from '@/use-load';

export default function You() {
  return useSession().visiting ? <Visitor /> : <Member />;
}

function Visitor() {
  const { site, signOut } = useSession();
  return (
    <StageScreen
      stage={
        <View style={{ gap: space.xs }}>
          <Type tone="display" style={{ color: stage.text }}>
            Just looking around
          </Type>
          <Type tone="small" style={{ color: stage['text-muted'] }}>
            {site}
          </Type>
        </View>
      }>
      <Type>
        You see what this community shows everyone. Sign in to join groups, sign up for events, post and vote.
      </Type>
      <SignInButton />
      <Button label="Choose another community" kind="quiet" onPress={() => void signOut()} />
    </StageScreen>
  );
}

function Member() {
  const api = useCommunityApi();
  const { site, signOut } = useSession();
  const { data, error, refreshing, refresh } = useLoad(
    useCallback(async () => {
      const [me, groups] = await Promise.all([api.me(), api.myGroups()]);
      return { me, groups };
    }, [api]),
  );
  // Signing out has to work, also when nothing loads.
  return (
    <StageScreen
      refreshing={refreshing}
      onRefresh={refresh}
      stage={
        <View style={{ gap: space.xs }}>
          <Type tone="display" style={{ color: stage.text }}>
            {data?.me.name ?? ' '}
          </Type>
          <Type tone="small" style={{ color: stage['text-muted'] }}>
            Signed in to {site}
          </Type>
        </View>
      }>
      {error ? <Notice tone="danger">{loadProblem(error, 'your groups').detail}</Notice> : null}
      {data ? (
        <View>
          <Type tone="heading">Your groups</Type>
          {data.groups.length === 0 ? (
            <Type tone="muted">You haven&apos;t joined a group yet. Look for one under Find.</Type>
          ) : (
            <Rows>
              {data.groups.map((group) => (
                <GroupLink key={group.id} group={group} />
              ))}
            </Rows>
          )}
        </View>
      ) : null}
      <View style={{ marginTop: space.md, gap: space.sm }}>
        <Button label="Sign out" kind="quiet" onPress={() => void signOut()} />
      </View>
    </StageScreen>
  );
}
