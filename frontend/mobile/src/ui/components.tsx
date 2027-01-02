import { Link, router } from 'expo-router';
import {
  useRef,
  type ComponentProps,
  type ComponentRef,
  type PropsWithChildren,
  type ReactNode,
  type Ref,
} from 'react';
import {
  ActivityIndicator,
  Pressable,
  RefreshControl,
  ScrollView,
  StyleSheet,
  Text,
  View,
  useWindowDimensions,
  type PressableProps,
  type TextProps,
} from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';

import {
  eventSeats,
  memberSeats,
  approvalLabel,
  voteLabel,
  voteSeats,
  type EventSummary,
  type GroupSummary,
  type InGroup,
  type PaymentSummary,
  type VoteSummary,
} from '@/api';
import {
  members,
  paymentSeats,
  paymentStanding,
  paymentTitle,
  paymentVerb,
  price,
  standing,
  voteStanding,
} from '@/messages';
import { useSession } from '@/session';
import { formatStart, startDay } from '@/when';

import { Icon } from './icon';
import { Ring } from './ring';
import { useMissing } from './sent';
import { color, font, radius, size, space, stage, touchTarget } from './theme';
import { ContentContext, useDeparture, type Seen } from './travel';

type Tone = 'body' | 'muted' | 'small' | 'label' | 'heading' | 'display';

export function Type({ tone = 'body', style, ...props }: TextProps & { tone?: Tone }) {
  const heading = tone === 'heading' || tone === 'display';
  return <Text role={heading ? 'heading' : undefined} {...props} style={[styles[tone], style]} />;
}

/** From this width the stage stands beside the content instead of above it: an iPad on its side. */
const WIDE = 900;

/** Below this height, divided by the text size setting, the footer scrolls: a phone on its side, or very large text. */
const FIXED_FOOTER = 480;

export function useWide(): boolean {
  return useWindowDimensions().width >= WIDE;
}

/** A screen with the deep teal stage first, then its content on white. */
export function StageScreen({
  stage: onStage,
  children,
  footer,
  refreshing = false,
  onRefresh,
  scroller,
  onScrolled,
  topInset = false,
}: PropsWithChildren<{
  stage: ReactNode;
  footer?: ReactNode;
  refreshing?: boolean;
  onRefresh?: () => void;
  scroller?: Ref<ComponentRef<typeof ScrollView>>;
  onScrolled?: (y: number) => void;
  /** For a screen without a header, which has to clear the status bar itself. */
  topInset?: boolean;
}>) {
  const insets = useSafeAreaInsets();
  const wide = useWide();
  const { height, fontScale } = useWindowDimensions();
  // On a short screen or with very large text, a fixed footer would leave no room to read, so it scrolls along.
  const fixed = height / fontScale >= FIXED_FOOTER;
  const content = useRef<ComponentRef<typeof View>>(null);
  const top = topInset ? insets.top : 0;
  const field = (
    <View style={[styles.stage, { paddingTop: top + space.md }, wide && styles.stageWide]}>
      <View style={styles.stageInner}>{onStage}</View>
    </View>
  );
  const page = (
    <View style={styles.screen}>
      <ScrollView
        ref={scroller}
        automaticallyAdjustKeyboardInsets
        keyboardShouldPersistTaps="handled"
        scrollEventThrottle={32}
        onScroll={onScrolled ? (event) => onScrolled(event.nativeEvent.contentOffset.y) : undefined}
        contentContainerStyle={{ flexGrow: 1 }}
        refreshControl={
          onRefresh ? (
            <RefreshControl
              refreshing={refreshing}
              onRefresh={onRefresh}
              tintColor={wide ? color.primary : stage.text}
            />
          ) : undefined
        }>
        {wide ? null : (
          <>
            {/* Pulling down shows more stage, not a white gap. */}
            <View aria-hidden style={styles.above} />
            {field}
          </>
        )}
        <View
          style={[
            styles.content,
            wide && { paddingTop: top + space.xl },
            // Without a header, a short form lines up with what the stage says.
            wide && topInset && { flexGrow: 1, justifyContent: 'center' },
            { paddingBottom: space.xl + (footer && fixed ? 0 : insets.bottom) },
          ]}>
          {children}
          {footer && !fixed ? <View style={{ gap: space.sm }}>{footer}</View> : null}
        </View>
      </ScrollView>
      {footer && fixed ? (
        <View style={[styles.footer, { paddingBottom: space.md + insets.bottom }]}>
          <View style={styles.footerInner}>{footer}</View>
        </View>
      ) : null}
    </View>
  );
  return (
    <ContentContext value={content}>
      <View ref={content} collapsable={false} style={wide ? styles.sideBySide : styles.screen}>
        {wide ? (
          <ScrollView style={styles.side} contentContainerStyle={{ flexGrow: 1 }}>
            {field}
          </ScrollView>
        ) : null}
        {page}
      </View>
    </ContentContext>
  );
}

/** A list row that opens an event, a group, a vote or a payment: its small ring, a title and a line or two. The ring travels to the page. */
function Row({
  item,
  seats,
  label,
  title,
  children,
  onPress,
  ...props
}: PressableProps &
  Pick<ComponentProps<typeof Ring>, 'seats' | 'label'> & {
    item: Seen;
    title: string;
    children: ReactNode;
  }) {
  const look = { seats, label, size: 64 };
  const { ring, leave } = useDeparture(item, look);
  return (
    <Pressable
      role="link"
      {...props}
      onPress={(event) => {
        leave();
        onPress?.(event);
      }}
      style={({ pressed }) => [styles.row, pressed && styles.rowPressed]}>
      <View ref={ring} collapsable={false}>
        <Ring {...look} />
      </View>
      <View style={{ flex: 1 }}>
        <Type style={styles.rowTitle}>{title}</Type>
        {children}
      </View>
    </Pressable>
  );
}

export function EventRow({ event, ...props }: Omit<PressableProps, 'children'> & { event: EventSummary }) {
  const going = event.signup.state === 'going';
  return (
    <Row {...props} item={event} title={event.title} seats={eventSeats(event)} label={startDay(event)}>
      <Type tone="small">{formatStart(event)}</Type>
      <View style={styles.standing}>
        {going ? <Icon name="check" size={18} color={color.link} /> : null}
        <Type tone="small" style={going && { fontFamily: font.strong, color: color.link }}>
          {standing(event)}
        </Type>
      </View>
    </Row>
  );
}

export function GroupRow({ group, ...props }: Omit<PressableProps, 'children'> & { group: GroupSummary }) {
  return (
    <Row {...props} item={group} title={group.title} seats={memberSeats(group.memberCount)}>
      <Type tone="small">{group.summary}</Type>
      <Type tone="small">{members(group)}</Type>
    </Row>
  );
}

export function VoteRow({ vote, ...props }: Omit<PressableProps, 'children'> & { vote: VoteSummary }) {
  const missing = useMissing(vote) !== null;
  return (
    <Row
      {...props}
      item={vote}
      title={vote.title}
      seats={voteSeats({ results: vote.results, yourVote: missing ? null : vote.yourVote })}
      label={voteLabel(vote)}>
      {vote.payment ? <Type tone="small">Pays {price(vote.payment)}</Type> : null}
      <Type tone="small" style={vote.needsVote && { fontFamily: font.strong, color: color.link }}>
        {voteStanding(vote, missing)}
      </Type>
    </Row>
  );
}

export function PaymentRow({ payment, ...props }: Omit<PressableProps, 'children'> & { payment: PaymentSummary }) {
  return (
    <Row
      {...props}
      item={payment}
      title={paymentTitle(payment)}
      seats={paymentSeats(payment)}
      label={approvalLabel(payment)}>
      {payment.amount ? (
        <Type tone="small">
          {paymentVerb(payment)} {price(payment)}
        </Type>
      ) : null}
      <Type tone="small" style={payment.yourStep && { fontFamily: font.strong, color: color.link }}>
        {paymentStanding(payment)}
      </Type>
    </Row>
  );
}

/** A row without a ring, for something to read or a way on. */
export function LinkRow({
  title,
  detail,
  below,
  icon = 'next',
  plain = false,
  ...props
}: Omit<PressableProps, 'children'> & {
  title: string;
  detail?: string;
  below?: string;
  icon?: 'next' | 'plus';
  /** For words that are the thing itself, not its title. */
  plain?: boolean;
}) {
  return (
    <Pressable role="link" {...props} style={({ pressed }) => [styles.plain, pressed && styles.rowPressed]}>
      <View style={{ flex: 1 }}>
        <Type style={plain ? undefined : styles.rowTitle}>{title}</Type>
        {detail ? (
          <Type tone="small" numberOfLines={3} style={{ color: color.text }}>
            {detail}
          </Type>
        ) : null}
        {below ? <Type tone="small">{below}</Type> : null}
      </View>
      <Icon name={icon} size={18} color={icon === 'plus' ? color.link : color['border-control']} />
    </Pressable>
  );
}

/** What something is and the group it is in, which opens that group. */
export function Where({ what, group, onStage = false }: { what: string; group: InGroup; onStage?: boolean }) {
  const quiet = onStage && { color: stage['text-muted'] };
  return (
    <View style={styles.where}>
      <Type tone="small" style={quiet}>
        {group && what ? `${what} in ` : what}
      </Type>
      {group ? (
        <Link href={{ pathname: '/group/[id]', params: { id: group.id } }} asChild>
          <Pressable role="link" hitSlop={8} style={styles.whereGroup}>
            <Type tone="small" style={[styles.whereName, onStage && { color: stage.text }]}>
              {group.title}
            </Type>
          </Pressable>
        </Link>
      ) : null}
    </View>
  );
}

/** A fact with a small drawing before it. */
export function Fact({ icon, children }: PropsWithChildren<{ icon: ComponentProps<typeof Icon>['name'] }>) {
  return (
    <View style={styles.fact}>
      <Icon name={icon} color={color.primary} />
      <Type style={{ flex: 1 }}>{children}</Type>
    </View>
  );
}

export function Button({
  label,
  description = label,
  onPress,
  kind = 'primary',
  busy = false,
}: {
  label: string;
  /** What a screen reader says, when the label alone isn't enough. */
  description?: string;
  onPress: () => void;
  kind?: 'primary' | 'quiet';
  busy?: boolean;
}) {
  const quiet = kind === 'quiet';
  return (
    <Pressable
      role="button"
      aria-label={description}
      aria-busy={busy}
      aria-disabled={busy}
      disabled={busy}
      onPress={onPress}
      style={({ pressed }) => [
        styles.button,
        quiet && styles.buttonQuiet,
        pressed && (quiet ? styles.buttonQuietPressed : styles.buttonPressed),
      ]}>
      {busy ? (
        <ActivityIndicator color={quiet ? color.link : color['on-primary']} />
      ) : (
        <Text style={[styles.buttonText, quiet && styles.buttonTextQuiet]}>{label}</Text>
      )}
    </Pressable>
  );
}

export function Notice({ children, tone = 'info' }: PropsWithChildren<{ tone?: 'info' | 'success' | 'danger' }>) {
  return (
    <View role={tone === 'danger' ? 'alert' : 'status'} aria-live="polite" style={[styles.notice, noticeFill[tone]]}>
      <Text style={[styles.body, noticeText[tone]]}>{children}</Text>
    </View>
  );
}

export function Loading({ label }: { label: string }) {
  return (
    <View style={styles.centered} role="status" aria-label={label}>
      <ActivityIndicator size="large" color={color.primary} />
    </View>
  );
}

/** For the part of a page that is still on its way. */
export function Waiting({ label }: { label: string }) {
  return (
    <View style={{ paddingVertical: space.lg }} role="status" aria-label={label}>
      <ActivityIndicator color={color.primary} />
    </View>
  );
}

/** For a visitor: the way to take part. It leads back to the page they were on. */
export function SignInButton({ label = 'Sign in' }: { label?: string }) {
  return <Button label={label} onPress={() => router.navigate('/sign-in')} />;
}

/** A whole-screen message for when there is nothing to show. */
export function Problem({ title, detail, onRetry }: { title: string; detail: string; onRetry?: () => void }) {
  // What only members may see looks the same to a visitor as what isn't there.
  const maybeHidden = useSession().visiting && !onRetry;
  return (
    <View style={[styles.centered, { gap: space.sm }]}>
      <Type tone="heading" style={{ textAlign: 'center' }}>
        {title}
      </Type>
      <Type tone="muted" style={{ textAlign: 'center' }}>
        {maybeHidden ? 'It may be for members only. Sign in to find out.' : detail}
      </Type>
      {maybeHidden ? (
        <View style={{ marginTop: space.md }}>
          <SignInButton />
        </View>
      ) : null}
      {onRetry ? (
        <View style={{ marginTop: space.md }}>
          <Button label="Load again" kind="quiet" onPress={onRetry} />
        </View>
      ) : null}
    </View>
  );
}

const styles = StyleSheet.create({
  screen: { flex: 1, backgroundColor: color.surface },
  sideBySide: { flex: 1, flexDirection: 'row', backgroundColor: stage.bg },
  side: { flexGrow: 0, flexShrink: 0, flexBasis: '42%', backgroundColor: stage.bg },
  above: { position: 'absolute', top: -1000, left: 0, right: 0, height: 1000, backgroundColor: stage.bg },
  stage: { backgroundColor: stage.bg, paddingHorizontal: space.md, paddingBottom: space.lg },
  stageWide: { flexGrow: 1, justifyContent: 'center', paddingHorizontal: space.xl, paddingBottom: space.xl },
  stageInner: { width: '100%', maxWidth: 608, alignSelf: 'center' },
  row: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: space.md,
    minHeight: 88,
    paddingVertical: 12,
    borderRadius: radius.card,
  },
  plain: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: space.md,
    minHeight: 64,
    paddingVertical: 12,
    borderRadius: radius.card,
  },
  where: { flexDirection: 'row', flexWrap: 'wrap', alignItems: 'center' },
  whereGroup: { minHeight: 28, justifyContent: 'center' },
  whereName: { fontFamily: font.strong, color: color.link, textDecorationLine: 'underline' },
  rowPressed: { backgroundColor: color.tint, transform: [{ scale: 0.98 }] },
  rowTitle: { fontFamily: font.strong, color: color['text-strong'] },
  standing: { flexDirection: 'row', alignItems: 'center', gap: space.xs },
  fact: { flexDirection: 'row', alignItems: 'flex-start', gap: 12 },
  content: {
    padding: space.md,
    paddingTop: space.lg,
    gap: space.md,
    width: '100%',
    maxWidth: 640,
    alignSelf: 'center',
  },
  footer: {
    paddingHorizontal: space.md,
    paddingTop: space.md,
    borderTopWidth: StyleSheet.hairlineWidth,
    borderTopColor: color.divider,
    backgroundColor: color.surface,
  },
  footerInner: { width: '100%', maxWidth: 608, alignSelf: 'center', gap: space.sm },
  centered: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
    padding: space.lg,
    backgroundColor: color.surface,
  },
  body: { fontFamily: font.regular, fontSize: size.body, lineHeight: 24, color: color.text },
  muted: { fontFamily: font.regular, fontSize: size.body, lineHeight: 24, color: color['text-muted'] },
  small: { fontFamily: font.regular, fontSize: size.label, lineHeight: 20, color: color['text-muted'] },
  label: { fontFamily: font.strong, fontSize: size.label, lineHeight: 20, color: color.text },
  heading: { fontFamily: font.strong, fontSize: size.heading, lineHeight: 26, color: color['text-strong'] },
  display: { fontFamily: font.strong, fontSize: size.display, lineHeight: 34, color: color['text-strong'] },
  button: {
    minHeight: touchTarget,
    paddingHorizontal: space.lg,
    paddingVertical: space.sm,
    borderRadius: radius.control,
    alignItems: 'center',
    justifyContent: 'center',
    backgroundColor: color.primary,
  },
  buttonPressed: { backgroundColor: color['primary-strong'], transform: [{ scale: 0.98 }] },
  buttonQuiet: { backgroundColor: color.surface, borderWidth: 1, borderColor: color['border-control'] },
  buttonQuietPressed: { backgroundColor: color.tint },
  buttonText: { fontFamily: font.strong, fontSize: size.body, color: color['on-primary'] },
  buttonTextQuiet: { color: color.link },
  notice: { padding: space.md, borderRadius: radius.card },
});

const noticeFill = StyleSheet.create({
  info: { backgroundColor: color.tint },
  success: { backgroundColor: color['success-bg'] },
  danger: { backgroundColor: color['danger-bg'] },
});
const noticeText = StyleSheet.create({
  info: { color: color.text },
  success: { color: color.success },
  danger: { color: color.danger },
});
