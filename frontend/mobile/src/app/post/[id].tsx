import { Stack, useLocalSearchParams } from 'expo-router';
import { useCallback } from 'react';
import { View } from 'react-native';

import { byline, loadProblem } from '@/messages';
import { useCommunityApi } from '@/session';
import { Comments } from '@/ui/comments';
import { Loading, Notice, Problem, StageScreen, Type, Where } from '@/ui/components';
import { space, stage } from '@/ui/theme';
import { useLoad } from '@/use-load';

export { Broken as ErrorBoundary } from '@/ui/broken';

export default function PostScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const api = useCommunityApi();
  const { data: post, error, refreshing, refresh } = useLoad(useCallback(() => api.post(id), [api, id]));
  if (!post) {
    if (!error) return <Loading label="Loading this post" />;
    const problem = loadProblem(error, 'this post');
    return <Problem {...problem} onRetry={problem.canRetry ? refresh : undefined} />;
  }
  return (
    <StageScreen
      refreshing={refreshing}
      onRefresh={refresh}
      stage={
        <View style={{ gap: space.xs }}>
          <Where what="Post" group={post.group} onStage />
          <Type style={{ color: stage.text }}>{post.text}</Type>
          <Type tone="small" style={{ color: stage['text-muted'] }}>
            {byline(post.author, post.postedAt)}
          </Type>
        </View>
      }>
      <Stack.Screen options={{ title: 'Post', headerTitle: '' }} />
      {error ? <Notice tone="danger">{loadProblem(error, 'the latest').detail}</Notice> : null}
      <Comments on="posts" id={id} canComment={post.canComment} />
    </StageScreen>
  );
}
