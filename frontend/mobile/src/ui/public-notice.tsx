import { useState } from 'react';
import { View } from 'react-native';

import type { PublicNotice } from '@/api';

import { Button, Type } from './components';
import { Toggle } from './fields';
import { space } from './theme';

/** What a vote or an approval puts on public record. Open until the person has agreed to it once. */
export function Public({
  notice,
  ticked,
  onTick,
}: {
  notice: PublicNotice;
  ticked: boolean;
  onTick: (on: boolean) => void;
}) {
  const [open, setOpen] = useState(false);
  if (!notice.text && !notice.needed) return null;
  if (!notice.needed && !open) return <Button label="What becomes public" kind="quiet" onPress={() => setOpen(true)} />;
  return (
    <View style={{ gap: space.sm }}>
      <Type tone="heading">What becomes public</Type>
      <Type>{notice.text}</Type>
      {notice.details ? <Type tone="small">{notice.details}</Type> : null}
      {notice.needed ? <Toggle label={notice.label} value={ticked} onChange={onTick} /> : null}
    </View>
  );
}
