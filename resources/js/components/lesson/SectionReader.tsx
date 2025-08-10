import * as React from 'react';
import type { Section } from '@/types/models';
import SectionItem from './SectionItem';

export interface SectionReaderProps {
  sections: Section[];
  onEnterSection?: (order: number) => void;
  inlineCheckpointSlot?: (section: Section) => React.ReactNode;
}

export default function SectionReader({ sections, onEnterSection, inlineCheckpointSlot }: SectionReaderProps) {
  return (
    <div className="space-y-6">
      {sections.map((s) => (
        <SectionItem key={s.id} section={s} onEnter={onEnterSection} checkpointSlot={inlineCheckpointSlot?.(s)} />
      ))}
    </div>
  );
}
