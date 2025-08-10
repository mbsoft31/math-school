import * as React from 'react';
import type { Section } from '@/types/models';

export interface SectionItemProps {
  section: Section;
  onEnter?: (order: number) => void;
  checkpointSlot?: React.ReactNode;
}

export default function SectionItem({ section, onEnter, checkpointSlot }: SectionItemProps) {
  const ref = React.useRef<HTMLDivElement | null>(null);
  React.useEffect(() => {
    const el = ref.current; if (!el) return;
    const io = new IntersectionObserver((entries) => {
      if (entries[0].isIntersecting) onEnter?.(section.order);
    }, { threshold: 0.5 });
    io.observe(el);
    return () => io.disconnect();
  }, [onEnter, section.order]);
  return (
    <section ref={ref}>
      <h2 className="text-lg font-semibold mb-2">{section.title}</h2>
      <div className="prose max-w-none" dangerouslySetInnerHTML={{ __html: section.body }} />
      {checkpointSlot}
    </section>
  );
}
