import { Link } from 'expo-router';
import { useCallback } from 'react';
import { Pressable, StyleSheet, View } from 'react-native';

import { loadProblem, members } from '@/messages';
import { useCommunityApi, useSession } from '@/session';
import { Button, Loading, Notice, Problem, Screen, Type } from '@/ui/components';
import { color, radius, space } from '@/ui/theme';
import { useLoad } from '@/use-load';

export default function MyGroups() {
  const api = useCommunityApi();
  const { site, signOut } = useSession();
  const load = useCallback(async () => {
    const [me, groups] = await Promise.all([api.me(), api.myGroups()]);
    return { me, groups };
  }, [api]);
  const { data, error, refreshing, refresh } = useLoad(load);

  if (!data) {
    if (!error) return <Loading label="Loading your groups" />;
    const problem = loadProblem(error, 'your groups');
    return <Problem {...problem} onRetry={problem.canRetry ? refresh : undefined} />;
  }
  return (
    <Screen refreshing={refreshing} onRefresh={refresh}>
      {error ? <Notice tone="danger">{loadProblem(error, 'the latest').detail}</Notice> : null}
      {data.groups.length === 0 ? (
        <Type tone="muted">You haven&apos;t joined a group yet. Groups you join on {site} show up here.</Type>
      ) : (
        <View style={styles.list}>
          {data.groups.map((group, index) => (
            <Link key={group.id} href={{ pathname: '/group/[id]', params: { id: group.id } }} asChild>
              <Pressable
                role="link"
                style={StyleSheet.flatten([styles.row, index > 0 && styles.divided])}>
                <Type tone="heading">{group.title}</Type>
                <Type>{group.summary}</Type>
                <Type tone="label" style={{ color: color['text-muted'] }}>
                  {members(group)}
                </Type>
              </Pressable>
            </Link>
          ))}
        </View>
      )}
      <View style={styles.account}>
        <Type tone="muted">
          Signed in to {site} as {data.me.name}
        </Type>
        <Button label="Sign out" kind="quiet" onPress={() => void signOut()} />
      </View>
    </Screen>
  );
}

const styles = StyleSheet.create({
  list: { borderWidth: 1, borderColor: color.divider, borderRadius: radius.card },
  row: { padding: space.md, gap: space.xs },
  divided: { borderTopWidth: 1, borderTopColor: color.divider },
  account: { marginTop: space.lg, gap: space.md },
});
