import { useEffect } from 'react';
import { Animated, StyleSheet } from 'react-native';

import { native, useAnimatedValue } from './motion';
import { color, duration, stage } from './theme';

export interface Point {
  x: number;
  y: number;
}

/** The person's circle on its way from the button to its place in the ring. */
export function Flight({ from, to, across, onLanded }: { from: Point; to: Point; across: number; onLanded: () => void }) {
  const way = useAnimatedValue(0);
  useEffect(() => {
    const run = Animated.timing(way, { toValue: 1, duration: duration.arrive, useNativeDriver: native });
    run.start(({ finished }) => {
      if (finished) onLanded();
    });
    return () => run.stop();
  }, [way, onLanded]);

  return (
    <Animated.View
      aria-hidden
      style={[
        styles.dot,
        {
          width: across,
          height: across,
          borderRadius: across / 2,
          left: to.x - across / 2,
          top: to.y - across / 2,
          transform: [
            // It bows to the side on the way up, so it reads as thrown, not slid.
            {
              translateX: way.interpolate({ inputRange: [0, 0.5, 1], outputRange: [from.x - to.x, (from.x - to.x) / 2 + 44, 0] }),
            },
            { translateY: way.interpolate({ inputRange: [0, 1], outputRange: [from.y - to.y, 0] }) },
            { scale: way.interpolate({ inputRange: [0, 0.5, 1], outputRange: [0.5, 1.3, 1] }) },
          ],
        },
      ]}>
      {/* Teal while it crosses the white page, white once it is over the stage. */}
      <Animated.View
        style={[
          StyleSheet.absoluteFill,
          { borderRadius: across / 2, backgroundColor: stage.text, opacity: way.interpolate({ inputRange: [0, 0.4, 0.7, 1], outputRange: [0, 0, 1, 1] }) },
        ]}
      />
    </Animated.View>
  );
}

const styles = StyleSheet.create({
  dot: { position: 'absolute', backgroundColor: color.primary, pointerEvents: 'none' },
});
