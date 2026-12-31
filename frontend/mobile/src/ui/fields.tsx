import { useState, type ComponentProps } from 'react';
import { Pressable, StyleSheet, Switch, TextInput, View } from 'react-native';

import { Button, Type } from './components';
import { color, font, radius, size, space, touchTarget } from './theme';

/** What is wrong with a field, right under it. */
function Wrong({ children }: { children: string | null | undefined }) {
  return children ? (
    <Type tone="small" role="alert" style={{ color: color.danger }}>
      {children}
    </Type>
  ) : null;
}

export function TextField({
  label,
  hint,
  problem,
  multiline = false,
  short = false,
  ...props
}: {
  label: string;
  hint?: string;
  problem?: string | null;
  /** For a line or two, not an essay. */ short?: boolean;
} & Omit<ComponentProps<typeof TextInput>, 'style'>) {
  return (
    <View style={{ gap: space.xs }}>
      <Type tone="label">{label}</Type>
      {hint ? <Type tone="small">{hint}</Type> : null}
      <TextInput
        aria-label={label}
        accessibilityHint={hint}
        multiline={multiline}
        {...props}
        style={[
          styles.input,
          multiline && styles.tall,
          short && styles.short,
          problem ? { borderColor: color.danger } : null,
        ]}
      />
      <Wrong>{problem}</Wrong>
    </View>
  );
}

export interface Option<T> {
  value: T;
  label: string;
  detail?: string;
}

/** More than this and the rest waits behind a button. */
const SHOWN = 6;

/** One choice out of a few, all in view. With only one there is nothing to choose, so it is just said. */
export function Choice<T extends string | null>({
  label,
  options,
  value,
  onChange,
  problem,
}: {
  label: string;
  options: Option<T>[];
  value: T;
  onChange: (value: T) => void;
  problem?: string | null;
}) {
  const [all, setAll] = useState(false);
  const long = options.length > SHOWN && !all;
  const shown = long ? options.filter((option, index) => index < SHOWN - 1 || option.value === value) : options;
  return (
    <View style={{ gap: space.xs }}>
      <Type tone="label">{label}</Type>
      {options.length === 1 ? (
        <Type>{options[0].label}</Type>
      ) : (
        <View role="radiogroup" aria-label={label} style={styles.options}>
          {shown.map((option, index) => {
            const chosen = option.value === value;
            return (
              <Pressable
                key={option.value ?? ''}
                role="radio"
                aria-checked={chosen}
                aria-label={option.detail ? `${option.label}. ${option.detail}` : option.label}
                onPress={() => onChange(option.value)}
                style={({ pressed }) => [
                  styles.option,
                  index > 0 && styles.divided,
                  (chosen || pressed) && { backgroundColor: color.tint },
                ]}>
                <View style={[styles.dot, chosen && { borderColor: color.primary }]}>
                  {chosen ? <View style={styles.dotFill} /> : null}
                </View>
                <View style={{ flex: 1 }}>
                  <Type style={chosen && { fontFamily: font.strong }}>{option.label}</Type>
                  {option.detail ? <Type tone="small">{option.detail}</Type> : null}
                </View>
              </Pressable>
            );
          })}
        </View>
      )}
      {long ? <Button label={`Show all ${options.length}`} kind="quiet" onPress={() => setAll(true)} /> : null}
      <Wrong>{problem}</Wrong>
    </View>
  );
}

export function Toggle({ label, value, onChange }: { label: string; value: boolean; onChange: (on: boolean) => void }) {
  return (
    <View style={styles.toggle}>
      <Type tone="label" style={{ flex: 1 }}>
        {label}
      </Type>
      <Switch
        aria-label={label}
        value={value}
        onValueChange={onChange}
        trackColor={{ true: color.primary, false: color['border-control'] }}
        thumbColor={color.surface}
      />
    </View>
  );
}

const styles = StyleSheet.create({
  input: {
    minHeight: touchTarget,
    paddingHorizontal: space.md,
    borderWidth: 1,
    borderColor: color['border-control'],
    borderRadius: radius.control,
    backgroundColor: color.surface,
    fontFamily: font.regular,
    fontSize: size.body,
    color: color.text,
  },
  tall: { minHeight: 144, paddingVertical: 12, textAlignVertical: 'top' },
  short: { minHeight: 88 },
  options: { borderWidth: 1, borderColor: color['border-control'], borderRadius: radius.control, overflow: 'hidden' },
  option: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
    minHeight: touchTarget,
    paddingHorizontal: space.md,
    paddingVertical: 12,
  },
  divided: { borderTopWidth: 1, borderTopColor: color.divider },
  dot: {
    width: 20,
    height: 20,
    borderRadius: 10,
    borderWidth: 2,
    borderColor: color['border-control'],
    alignItems: 'center',
    justifyContent: 'center',
  },
  dotFill: { width: 10, height: 10, borderRadius: 5, backgroundColor: color.primary },
  toggle: { flexDirection: 'row', alignItems: 'center', minHeight: touchTarget, gap: space.md },
});
