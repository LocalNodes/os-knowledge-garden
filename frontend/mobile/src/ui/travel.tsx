import {
  createContext,
  use,
  useCallback,
  useEffect,
  useMemo,
  useRef,
  useState,
  type ComponentProps,
  type ComponentRef,
  type PropsWithChildren,
  type RefObject,
} from 'react';
import { Animated, StyleSheet, View } from 'react-native';

import type { CommunityApi, EventSummary, GroupSummary, PaymentSummary, VoteSummary } from '@/api';
import { useSession } from '@/session';

import type { Point } from './flight';
import { native, settling, useAnimatedValue, useMotion } from './motion';
import { opening, Ring } from './ring';
import { duration } from './theme';

export type Seen = EventSummary | GroupSummary | VoteSummary | PaymentSummary;
type Host = ComponentRef<typeof View>;
type Look = Pick<ComponentProps<typeof Ring>, 'seats' | 'label' | 'onStage' | 'size'>;

/** The top left corners of a screen's content and of a ring on it, in the window. */
interface Start {
  origin: Point;
  from: Point;
}

/** A ring on its way from the list it was pressed in to the page it opens. */
interface Trip extends Start {
  id: string;
  look: Look;
  /** The big ring, measured from its own screen's content. */
  to?: Point;
  toLook?: Look;
  /** How far the big ring has opened. It goes on in the page once the trip is over, so both draw it from this. */
  opened?: Animated.Value;
}

interface Travel {
  trip: Trip | null;
  /** What the list already knew, so the page has something to show at once. */
  seen: { item: Seen; api: CommunityApi | null } | null;
  leave: (seen: Seen, look: Look, start: Start | null) => void;
  arrive: (id: string, to: Point, toLook: Look) => void;
}

const TravelContext = createContext<Travel>({
  trip: null,
  seen: null,
  leave: () => undefined,
  arrive: () => undefined,
});

/** The content area of the screen a ring is on. Both ends are measured from it, so a header that is still settling can't shift the trip. */
export const ContentContext = createContext<RefObject<Host | null>>({ current: null });

/** Longer than this and the page shows its ring without a trip. */
const GIVE_UP = 800;

export function TravelProvider({ children }: PropsWithChildren) {
  const motion = useMotion();
  const [trip, setTrip] = useState<Trip | null>(null);
  const { api } = useSession();
  const [seen, setSeen] = useState<Travel['seen']>(null);

  const leave = useCallback<Travel['leave']>(
    (item, look, start) => {
      setSeen({ item, api });
      if (motion && start) setTrip({ id: item.id, look, ...start });
    },
    [motion, api],
  );
  const arrive = useCallback<Travel['arrive']>((id, to, toLook) => {
    setTrip((now) => (now?.id === id && !now.to ? { ...now, to, toLook, opened: new Animated.Value(0) } : now));
  }, []);
  const land = useCallback(() => setTrip(null), []);

  const id = trip?.id;
  const flying = trip?.to !== undefined;
  useEffect(() => {
    if (!id || flying) return;
    const timer = setTimeout(land, GIVE_UP);
    return () => clearTimeout(timer);
  }, [id, flying, land]);

  const value = useMemo(() => ({ trip, seen, leave, arrive }), [trip, seen, leave, arrive]);
  return (
    <TravelContext value={value}>
      <View style={{ flex: 1 }}>
        {children}
        {trip?.to && trip.toLook && trip.opened ? (
          <Flying
            key={trip.id}
            look={trip.look}
            opened={trip.opened}
            toLook={trip.toLook}
            from={trip.from}
            to={{ x: trip.origin.x + trip.to.x, y: trip.origin.y + trip.to.y }}
            onLanded={land}
          />
        ) : null}
      </View>
    </TravelContext>
  );
}

/** What a list already knew about this event, group, vote or payment, until the page has loaded it. */
export function useSeen(kind: 'event', id: string): EventSummary | null;
export function useSeen(kind: 'group', id: string): GroupSummary | null;
export function useSeen(kind: 'vote', id: string): VoteSummary | null;
export function useSeen(kind: 'payment', id: string): PaymentSummary | null;
export function useSeen(kind: 'event' | 'group' | 'vote' | 'payment', id: string): Seen | null {
  const { seen } = use(TravelContext);
  const { api } = useSession();
  // Never what another account saw.
  if (seen?.item.id !== id || seen.api !== api) return null;
  // A link can carry any id, so a group's could arrive on an event's page.
  const { item } = seen;
  const is = 'signup' in item ? 'event' : 'needsVote' in item ? 'vote' : 'yourStep' in item ? 'payment' : 'group';
  return is === kind ? item : null;
}

/** Where something is on the screen. Answered at once, so it still holds when the press has opened the next page. */
function cornerOf(host: RefObject<Host | null>): Point | null {
  // Tests have no layout, so no answer there.
  const box = host.current?.getBoundingClientRect?.();
  return box ? { x: box.x, y: box.y } : null;
}

/** For a ring that can be pressed: give `ring` to its box and call `leave` as the page opens. */
export function useDeparture(item: Seen, look: Look) {
  const { leave } = use(TravelContext);
  const content = use(ContentContext);
  const ring = useRef<Host>(null);
  return {
    ring,
    leave: () => {
      const origin = cornerOf(content);
      const from = cornerOf(ring);
      leave(item, look, origin && from && { origin, from });
    },
  };
}

/** The big ring of a page. It waits, unseen, for the ring that was pressed; without one it opens by itself. */
export function Destination({ id, arriving, ...look }: Look & { id: string; arriving?: boolean }) {
  const { trip, arrive } = use(TravelContext);
  const content = use(ContentContext);
  const box = useRef<Host>(null);
  const awaited = trip?.id === id;
  const [alone] = useState(!awaited);
  // The trip is forgotten when it lands, and the ring may still be opening.
  const [opened, setOpened] = useState<Animated.Value>();
  if (awaited && trip.opened && opened !== trip.opened) setOpened(trip.opened);

  const measure = () => {
    if (!awaited) return;
    const origin = cornerOf(content);
    const to = cornerOf(box);
    if (origin && to) arrive(id, { x: to.x - origin.x, y: to.y - origin.y }, look);
  };
  return (
    <View ref={box} collapsable={false} onLayout={measure} style={awaited && { opacity: 0 }}>
      <Ring {...look} opens={opened ?? alone} arriving={arriving} />
    </View>
  );
}

/** Both rings in one place: the small one fades as they grow, while the big one's circles spiral out. */
function Flying({
  look,
  toLook,
  opened,
  from,
  to,
  onLanded,
}: {
  look: Look;
  toLook: Look;
  opened: Animated.Value;
  from: Point;
  to: Point;
  onLanded: () => void;
}) {
  const way = useAnimatedValue(0);
  useEffect(() => {
    const run = Animated.timing(way, {
      toValue: 1,
      duration: duration.move,
      easing: settling,
      useNativeDriver: native,
    });
    run.start(({ finished }) => {
      if (finished) onLanded();
    });
    // Not stopped on landing: the page's own ring goes on with it.
    opening(opened).start();
    return () => run.stop();
  }, [way, opened, onLanded]);

  const between = (start: number, end: number) => way.interpolate({ inputRange: [0, 1], outputRange: [start, end] });
  const grown = toLook.size / look.size;
  const middle = { x: to.x + toLook.size / 2, y: to.y + toLook.size / 2 };
  const move = [
    { translateX: between(from.x + look.size / 2 - middle.x, 0) },
    { translateY: between(from.y + look.size / 2 - middle.y, 0) },
  ];
  const at = (size: number) => ({ left: middle.x - size / 2, top: middle.y - size / 2 });
  return (
    <View aria-hidden style={[StyleSheet.absoluteFill, { pointerEvents: 'none' }]}>
      <Animated.View
        style={[
          styles.free,
          at(toLook.size),
          {
            opacity: way.interpolate({ inputRange: [0, 0.2], outputRange: [0, 1], extrapolate: 'clamp' }),
            transform: [...move, { scale: between(1 / grown, 1) }],
          },
        ]}>
        <Ring {...toLook} opens={opened} />
      </Animated.View>
      <Animated.View
        style={[
          styles.free,
          at(look.size),
          {
            opacity: way.interpolate({ inputRange: [0, 0.1, 0.4], outputRange: [1, 1, 0], extrapolate: 'clamp' }),
            transform: [...move, { scale: between(1, grown) }],
          },
        ]}>
        <Ring {...look} />
      </Animated.View>
    </View>
  );
}

const styles = StyleSheet.create({ free: { position: 'absolute' } });
