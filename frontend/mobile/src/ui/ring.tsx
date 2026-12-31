import { useEffect } from 'react';
import { Animated, StyleSheet, Text, View } from 'react-native';

import { seatAt, type Seat, type VoteSeat } from '@/api';

import { Icon } from './icon';
import { native, settling, useAnimatedValue, useMotion } from './motion';
import { color, duration, font, stage } from './theme';

interface Props {
  seats: (Seat | VoteSeat)[];
  size: number;
  /** What the people gather around, such as a day and month. */
  label?: { day: string; month: string };
  /** On the deep teal field instead of white. */
  onStage?: boolean;
  /** Opens from the middle when it first shows. For the one big ring on a screen. */
  opens?: boolean;
  /** Leaves out the person's own circle while it is on its way. */
  arriving?: boolean;
}

/** People gathered around one thing: the LocalNodes mark, drawn from real numbers. */
export function Ring({ seats, size, label, onStage = false, opens = false, arriving = false }: Props) {
  const motion = useMotion();
  const opened = useAnimatedValue(opens && motion ? 0 : 1);
  useEffect(() => {
    const run = Animated.timing(opened, { toValue: 1, duration: duration.arrive, easing: settling, useNativeDriver: native });
    run.start();
    return () => run.stop();
  }, [opened]);

  const small = size < 100;
  const person = onStage ? stage.person : color.primary;
  const standout = onStage ? stage.text : stage.bg;
  const field = onStage ? stage.bg : color.surface;
  const line = size * 0.022;
  const seat = size * (seats.length > 16 ? 0.07 : 0.13);
  const middle = size * (label ? (small ? 0.54 : 0.46) : 0.24);
  const track = size * 0.78 + line;

  return (
    <View
      aria-hidden
      importantForAccessibility="no-hide-descendants"
      style={{ width: size, height: size, alignItems: 'center', justifyContent: 'center' }}>
      <Animated.View
        style={[
          styles.free,
          round(track),
          {
            left: (size - track) / 2,
            top: (size - track) / 2,
            borderWidth: line,
            borderColor: onStage ? stage.line : color['tint-line'],
            opacity: opened,
            transform: [{ scale: opened.interpolate({ inputRange: [0, 1], outputRange: [0.6, 1] }) }],
          },
        ]}
      />
      {seats.map((kind, index) => {
        const own = kind.startsWith('you');
        const vote = kind.replace('your-', '');
        const open = kind === 'open';
        const edge = own || open || (vote === 'against' && !onStage);
        const across = own ? seat * (small ? 1.25 : 1.4) : seat;
        const { x, y } = seatAt(index, seats.length, size);
        const from = (at: number) => opened.interpolate({ inputRange: [0, 1], outputRange: [(size / 2 - at) * 0.7, 0] });
        return (
          <Animated.View
            key={index}
            style={[
              styles.free,
              styles.centred,
              round(across),
              {
                left: x - across / 2,
                top: y - across / 2,
                backgroundColor:
                  kind === 'you'
                    ? standout
                    : open
                      ? field
                      : vote === 'against' || vote === 'abstain'
                        ? voteColor[vote]
                        : person,
                borderWidth: edge ? Math.max(line, 1.5) : 0,
                // Amber on white needs an edge to be seen.
                borderColor: kind === 'you' ? field : own ? standout : open ? person : color.text,
                opacity: own && arriving ? 0 : opened,
                transform: [{ translateX: from(x) }, { translateY: from(y) }],
              },
            ]}>
            {small ? null : vote === 'against' ? (
              <View style={{ width: across * 0.45, height: across * 0.13, backgroundColor: stage.bg }} />
            ) : vote === 'abstain' ? (
              <View style={[round(across * 0.3), { backgroundColor: stage.bg }]} />
            ) : own ? (
              <Icon name="check" size={across * 0.6} color={kind === 'you' && !onStage ? stage.text : stage.bg} />
            ) : null}
          </Animated.View>
        );
      })}
      <View style={[styles.centred, round(middle), { backgroundColor: color.highlight }]}>
        {label ? (
          <>
            <Text allowFontScaling={false} style={[styles.label, { fontSize: size * (small ? 0.27 : 0.2), lineHeight: size * (small ? 0.33 : 0.23) }]}>
              {label.day}
            </Text>
            {small ? null : (
              <Text allowFontScaling={false} style={[styles.label, { fontSize: size * 0.075, lineHeight: size * 0.1 }]}>
                {label.month}
              </Text>
            )}
          </>
        ) : null}
      </View>
    </View>
  );
}

/** Beside the marks on a big ring and the words next to every ring, never the only sign of a choice. */
export const voteColor = { for: color.primary, against: color.highlight, abstain: color['border-control'] } as const;

function round(across: number) {
  return { width: across, height: across, borderRadius: across / 2 };
}

const styles = StyleSheet.create({
  free: { position: 'absolute' },
  centred: { alignItems: 'center', justifyContent: 'center' },
  label: { fontFamily: font.strong, color: color['on-highlight'], textAlign: 'center' },
});
