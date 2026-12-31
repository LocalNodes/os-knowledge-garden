import { createContext, use, useEffect, useState, type PropsWithChildren } from 'react';
import { AccessibilityInfo, Animated, Easing, Platform, type ViewProps } from 'react-native';

import { duration, settle } from './theme';

/** Off until the phone says it is fine with motion. */
const MotionContext = createContext(false);

export function useMotion(): boolean {
  return use(MotionContext);
}

export function MotionProvider({ children }: PropsWithChildren) {
  const [on, setOn] = useState(false);
  useEffect(() => {
    let changed = false;
    const listener = AccessibilityInfo.addEventListener('reduceMotionChanged', (reduced) => {
      changed = true;
      setOn(!reduced);
    });
    AccessibilityInfo.isReduceMotionEnabled().then(
      (reduced) => {
        if (!changed) setOn(!reduced);
      },
      () => undefined,
    );
    return () => listener.remove();
  }, []);
  return <MotionContext value={on}>{children}</MotionContext>;
}

/** React Native has this hook too, but its browser version doesn't. */
export function useAnimatedValue(start: number): Animated.Value {
  const [value] = useState(() => new Animated.Value(start));
  return value;
}

/** Only position, scale and opacity are animated, so this can run outside JavaScript. */
export const native = Platform.OS !== 'web';
export const settling = Easing.bezier(...settle);

/** Eases in something that has just taken the place of something else. */
export function Appear({ children, style, ...props }: ViewProps) {
  const motion = useMotion();
  const shown = useAnimatedValue(motion ? 0 : 1);
  useEffect(() => {
    const run = Animated.timing(shown, { toValue: 1, duration: duration.move, easing: settling, useNativeDriver: native });
    run.start();
    return () => run.stop();
  }, [shown]);
  return (
    <Animated.View
      {...props}
      style={[
        style,
        {
          opacity: shown,
          transform: [{ translateY: shown.interpolate({ inputRange: [0, 1], outputRange: [8, 0] }) }],
        },
      ]}>
      {children}
    </Animated.View>
  );
}
