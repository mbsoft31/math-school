import * as React from 'react';
import type { LessonSummary } from '@/types/models';

export default function LessonListItem({ lesson, onOpen }: { lesson: LessonSummary; onOpen?: () => void }) {
  return (
    <li className="rounded-lg border p-3 flex items-center justify-between">
      <div>
        <div className="text-sm opacity-70">#{lesson.order}</div>
        <div className="font-medium">{lesson.title}</div>
        <div className="text-xs opacity-60">Type: {lesson.type}</div>
      </div>
      <button className="px-3 py-1 rounded border" onClick={onOpen}>Open</button>
    </li>
  );
}
