import { useEffect, useRef, useState } from 'react';
import { Animated, Easing, StyleSheet, Text, View } from 'react-native';

import { seatAt, type RingLabel, type Seat, type VoteSeat } from '@/api';

import { Icon } from './icon';
import { native, settling, useAnimatedValue, useMotion } from './motion';
import { color, duration, font, stage } from './theme';

interface Props {
  seats: (Seat | VoteSeat)[];
  size: number;
  /** What the people gather around, such as a day and month. */
  label?: RingLabel;
  /** On the deep teal field instead of white. */
  onStage?: boolean;
  /** Opens from the middle when it first shows, or as this value goes from 0 to 1. For the one big ring on a screen. */
  opens?: boolean | Animated.Value;
  /** Leaves out the person's own circle while it is on its way. */
  arriving?: boolean;
}

/** How long after the one before it each circle sets out, and the longest any of them waits. */
const NEXT = 22;
const LAST = 260;
/** From the first circle setting out to the last one in place. */
const OPENS = duration.arrive + LAST;
/** How far around the middle a circle goes on its way out, in radians. */
const TURN = Math.PI / 3;
/** Native motion takes no easing for a part of the way, so the way is drawn as points along it. */
const STEPS = Array.from({ length: 13 }, (_, i) => i / 12);

/** Opens a ring, from 0 to 1. Linear, because each circle eases by itself. */
export const opening = (value: Animated.Value) =>
  Animated.timing(value, { toValue: 1, duration: OPENS, easing: Easing.linear, useNativeDriver: native });

/** People gathered around one thing: the LocalNodes mark, drawn from real numbers. */
export function Ring({ seats, size, label, onStage = false, opens = false, arriving = false }: Props) {
  const motion = useMotion();
  const [alone] = useState(() => opens === true && motion);
  const own = useAnimatedValue(alone ? 0 : 1);
  useEffect(() => {
    if (!alone) return;
    const run = opening(own);
    run.start();
    return () => run.stop();
  }, [alone, own]);
  const opened = typeof opens === 'object' ? opens : alone ? own : null;

  const small = size < 100;
  const person = onStage ? stage.person : color.primary;
  const standout = onStage ? stage.text : stage.bg;
  const field = onStage ? stage.bg : color.surface;
  const line = size * 0.022;
  const seat = size * (seats.length > 16 ? 0.07 : 0.13);
  const middle = size * (label ? (small ? 0.54 : 0.46) : 0.24);
  const track = size * 0.78 + line;
  const at = { left: (size - track) / 2, top: (size - track) / 2 };
  const drawn = { across: track, line, color: onStage ? stage.line : color['tint-line'] };
  const landed = useAnimatedValue(1);
  const waited = useRef(arriving);
  useEffect(() => {
    const lands = waited.current && !arriving;
    waited.current = arriving;
    if (!lands || !motion) return;
    landed.setValue(0);
    const run = Animated.timing(landed, { toValue: 1, duration: OPENS, easing: settling, useNativeDriver: native });
    run.start();
    return () => run.stop();
  }, [arriving, motion, landed]);

  return (
    <View
      aria-hidden
      importantForAccessibility="no-hide-descendants"
      style={{ width: size, height: size, alignItems: 'center', justifyContent: 'center' }}>
      <View style={[styles.free, at]}>
        {opened ? <Drawn {...drawn} way={opened} /> : <View style={outline(drawn)} />}
      </View>
      {small ? null : (
        // Once the person's circle is in its place, a light goes around.
        <Animated.View
          style={[
            styles.free,
            at,
            { opacity: landed.interpolate({ inputRange: [0, 0.01, 0.7, 1], outputRange: [0, 1, 1, 0] }) },
          ]}>
          <Drawn {...drawn} color={standout} way={landed} />
        </Animated.View>
      )}
      {seats.map((kind, index) => {
        const own = kind.startsWith('you');
        const vote = kind.replace('your-', '');
        const open = kind === 'open';
        const against = vote === 'against';
        const edge = own || open || against;
        const across = own ? seat * (small ? 1.25 : 1.4) : seat;
        const { x, y } = seatAt(index, seats.length, size);
        return (
          <Animated.View
            key={index}
            style={[
              styles.free,
              styles.centred,
              round(across),
              against && { borderRadius: across / 6 },
              {
                left: x - across / 2,
                top: y - across / 2,
                backgroundColor:
                  kind === 'you'
                    ? standout
                    : open
                      ? field
                      : against || vote === 'abstain'
                        ? voteColor[vote as 'against' | 'abstain']
                        : person,
                borderWidth: edge ? Math.max(against && !own ? line / 2 : line, 1.5) : 0,
                borderColor: kind === 'you' ? field : own ? standout : open ? person : color.surface,
                opacity: own && arriving ? 0 : 1,
              },
              opened && outward(opened, index, x - size / 2, y - size / 2, own && arriving),
            ]}>
            {small ? null : against ? (
              <Icon name="cross" size={across * 0.7} color={stage.text} />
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
            <Text
              allowFontScaling={false}
              style={[
                styles.label,
                {
                  fontSize: size * (small ? 0.27 : 0.2) * (label.day.length > 2 ? 0.72 : 1),
                  lineHeight: size * (small ? 0.33 : 0.23),
                },
              ]}>
              {label.day}
            </Text>
            {small ? null : (
              <Text
                allowFontScaling={false}
                style={[
                  styles.label,
                  { fontSize: size * (label.month.length > 9 ? 0.055 : 0.065), lineHeight: size * 0.1 },
                ]}>
                {label.month}
              </Text>
            )}
          </>
        ) : null}
      </View>
    </View>
  );
}

/** A circle's way from the middle to its place, a little around it, each setting out just after the one before. */
function outward(opened: Animated.Value, index: number, x: number, y: number, hidden: boolean) {
  const starts = Math.min(index * NEXT, LAST) / OPENS;
  const takes = duration.arrive / OPENS;
  const inputRange = STEPS.map((step) => starts + step * takes);
  const along = (at: (left: number) => number) =>
    opened.interpolate({ inputRange, outputRange: STEPS.map((step) => at(1 - settling(step))), extrapolate: 'clamp' });
  // `left` is what is still to go. Turned and shortened by that, and taken from where it ends up.
  const turned = (left: number) => {
    const reach = 1 - 0.8 * left;
    const [cos, sin] = [Math.cos(-TURN * left) * reach, Math.sin(-TURN * left) * reach];
    return { x: x * cos - y * sin - x, y: x * sin + y * cos - y };
  };
  return {
    opacity: hidden
      ? 0
      : opened.interpolate({
          inputRange: [starts, starts + takes / 4],
          outputRange: [0, 1],
          extrapolate: 'clamp',
        }),
    transform: [{ translateX: along((left) => turned(left).x) }, { translateY: along((left) => turned(left).y) }],
  };
}

interface Line {
  across: number;
  line: number;
  color: string;
}
const outline = ({ across, line, color: borderColor }: Line) => ({ ...round(across), borderWidth: line, borderColor });

/** A circle that is drawn around from the top: two halves that each turn into view, so it needs no more than rotation. */
function Drawn({ way, ...line }: Line & { way: Animated.Value }) {
  const { across } = line;
  const half = { width: across / 2, height: across, overflow: 'hidden' } as const;
  return (
    <View style={{ width: across, height: across }}>
      {[0, 1].map((side) => (
        <View key={side} style={[styles.free, half, { left: side ? 0 : across / 2 }]}>
          <Animated.View
            style={{
              width: across,
              height: across,
              marginLeft: side ? 0 : -across / 2,
              transform: [
                {
                  rotate: way.interpolate({
                    inputRange: [side / 2, (side + 1) / 2],
                    outputRange: ['0deg', '180deg'],
                    extrapolate: 'clamp',
                  }),
                },
              ],
            }}>
            <View style={[styles.free, half, { left: side ? across / 2 : 0 }]}>
              <View style={[outline(line), { marginLeft: side ? -across / 2 : 0 }]} />
            </View>
          </Animated.View>
        </View>
      ))}
    </View>
  );
}

/** Beside the marks on a big ring and the words next to every ring, never the only sign of a choice. */
export const voteColor = { for: color.primary, against: color.danger, abstain: color['border-control'] } as const;

function round(across: number) {
  return { width: across, height: across, borderRadius: across / 2 };
}

const styles = StyleSheet.create({
  free: { position: 'absolute' },
  centred: { alignItems: 'center', justifyContent: 'center' },
  label: { fontFamily: font.strong, color: color['on-highlight'], textAlign: 'center' },
});
