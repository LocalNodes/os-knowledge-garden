import DateTimePicker, { DateTimePickerAndroid } from '@react-native-community/datetimepicker';
import { Platform } from 'react-native';

import { shownDate } from '@/when';

import { Button } from './components';
import { color } from './theme';

export interface DatePickerProps {
  label: string;
  mode: 'date' | 'time';
  value: Date;
  onChange: (value: Date) => void;
}

/** The phone's own picker: a small button on an iPhone or iPad, a dialog on Android. */
export function DatePicker({ label, mode, value, onChange }: DatePickerProps) {
  if (Platform.OS === 'android') {
    const shown = shownDate(value, mode);
    return (
      <Button
        label={shown}
        description={`${label}: ${shown}`}
        kind="quiet"
        onPress={() => DateTimePickerAndroid.open({ mode, value, onValueChange: (_, picked) => onChange(picked) })}
      />
    );
  }
  return (
    <DateTimePicker
      accessibilityLabel={label}
      mode={mode}
      display="compact"
      themeVariant="light"
      accentColor={color.primary}
      value={value}
      onValueChange={(_, picked) => onChange(picked)}
    />
  );
}
