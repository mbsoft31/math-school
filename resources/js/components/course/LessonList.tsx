import * as React from 'react';
import type { LessonSummary } from '@/types/models';
import LessonListItem from './LessonListItem';

export interface LessonListProps {
  lessons: LessonSummary[];
  onOpen?: (lessonId: number) => void;
}

export default function LessonList({ lessons, onOpen }: LessonListProps) {
  return (
    <ul className="space-y-2">
      {lessons.map((l) => (
        <LessonListItem key={l.id} lesson={l} onOpen={() => onOpen?.(l.id)} />
      ))}
    </ul>
  );
}
