import type { DatePickerProps } from './date-picker';
import { color, font, radius, size, space, touchTarget } from './theme';

const two = (n: number) => String(n).padStart(2, '0');

/** For the browser preview, which has pickers of its own. */
export function DatePicker({ label, mode, value, onChange }: DatePickerProps) {
  const date = `${value.getFullYear()}-${two(value.getMonth() + 1)}-${two(value.getDate())}`;
  const time = `${two(value.getHours())}:${two(value.getMinutes())}`;
  return (
    <input
      aria-label={label}
      type={mode}
      value={mode === 'date' ? date : time}
      onChange={({ target }) => {
        const picked = new Date(mode === 'date' ? `${target.value}T${time}` : `${date}T${target.value}`);
        if (!Number.isNaN(picked.getTime())) onChange(picked);
      }}
      style={{
        minHeight: touchTarget - 2,
        padding: `0 ${space.sm}px`,
        border: `1px solid ${color['border-control']}`,
        borderRadius: radius.control,
        font: `${size.body}px ${font.regular}`,
        color: color.text,
      }}
    />
  );
}
