import { Link, Stack, useLocalSearchParams } from 'expo-router';
import { useCallback } from 'react';
import { View } from 'react-native';

import { byline, loadProblem } from '@/messages';
import { useCommunityApi } from '@/session';
import { LinkRow, Loading, Notice, Problem, StageScreen, Type } from '@/ui/components';
import { space, stage } from '@/ui/theme';
import { useLoad } from '@/use-load';

export default function TopicScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const api = useCommunityApi();
  const { data: topic, error, refreshing, refresh } = useLoad(useCallback(() => api.topic(id), [api, id]));
  if (!topic) {
    if (!error) return <Loading label="Loading this topic" />;
    const problem = loadProblem(error, 'this topic');
    return <Problem {...problem} onRetry={problem.canRetry ? refresh : undefined} />;
  }
  return (
    <StageScreen
      refreshing={refreshing}
      onRefresh={refresh}
      stage={
        <View style={{ gap: space.xs }}>
          {topic.type ? (
            <Type tone="small" style={{ color: stage['text-muted'] }}>
              {topic.type}
            </Type>
          ) : null}
          <Type tone="display" style={{ color: stage.text }}>
            {topic.title}
          </Type>
          <Type tone="small" style={{ color: stage['text-muted'] }}>
            {byline(topic.author, topic.postedAt)}
          </Type>
        </View>
      }>
      <Stack.Screen options={{ title: topic.title, headerTitle: '' }} />
      {error ? <Notice tone="danger">{loadProblem(error, 'the latest').detail}</Notice> : null}
      <Type>{topic.body}</Type>
      {topic.commentCount > 0 ? (
        <Type tone="small">
          {topic.commentCount === 1 ? '1 comment' : `${topic.commentCount} comments`}. The app can&apos;t show them yet.
        </Type>
      ) : null}
      {topic.group ? (
        <Link href={{ pathname: '/group/[id]', params: { id: topic.group.id } }} asChild>
          <LinkRow title={topic.group.title} detail="The group this topic is in" />
        </Link>
      ) : null}
    </StageScreen>
  );
}
