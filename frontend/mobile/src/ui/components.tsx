import type { PropsWithChildren, ReactNode } from 'react';
import {
  ActivityIndicator,
  Pressable,
  RefreshControl,
  ScrollView,
  StyleSheet,
  Text,
  View,
  type TextProps,
} from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';

import { color, font, radius, size, space, touchTarget } from './theme';

type Tone = 'body' | 'muted' | 'label' | 'heading' | 'display';

export function Type({ tone = 'body', style, ...props }: TextProps & { tone?: Tone }) {
  const heading = tone === 'heading' || tone === 'display';
  return <Text role={heading ? 'heading' : undefined} {...props} style={[styles[tone], style]} />;
}

export function Screen({
  children,
  footer,
  refreshing = false,
  onRefresh,
}: PropsWithChildren<{ footer?: ReactNode; refreshing?: boolean; onRefresh?: () => void }>) {
  const insets = useSafeAreaInsets();
  return (
    <View style={styles.screen}>
      <ScrollView
        keyboardShouldPersistTaps="handled"
        contentContainerStyle={[styles.content, { paddingBottom: space.xl + (footer ? 0 : insets.bottom) }]}
        refreshControl={
          onRefresh ? (
            <RefreshControl refreshing={refreshing} onRefresh={onRefresh} tintColor={color.primary} />
          ) : undefined
        }>
        {children}
      </ScrollView>
      {footer ? (
        <View style={[styles.footer, { paddingBottom: space.md + insets.bottom }]}>
          <View style={styles.footerInner}>{footer}</View>
        </View>
      ) : null}
    </View>
  );
}

export function Button({
  label,
  onPress,
  kind = 'primary',
  busy = false,
}: {
  label: string;
  onPress: () => void;
  kind?: 'primary' | 'quiet';
  busy?: boolean;
}) {
  const quiet = kind === 'quiet';
  return (
    <Pressable
      role="button"
      aria-label={label}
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

/** A whole-screen message for when there is nothing to show. */
export function Problem({ title, detail, onRetry }: { title: string; detail: string; onRetry?: () => void }) {
  return (
    <View style={[styles.centered, { gap: space.sm }]}>
      <Type tone="heading" style={{ textAlign: 'center' }}>
        {title}
      </Type>
      <Type tone="muted" style={{ textAlign: 'center' }}>
        {detail}
      </Type>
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
  content: { padding: space.md, gap: space.md, width: '100%', maxWidth: 640, alignSelf: 'center' },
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
  buttonPressed: { backgroundColor: color['primary-strong'] },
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
