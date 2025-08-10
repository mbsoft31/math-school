import * as React from 'react';
import type { LessonDetail } from '@/types/models';

export default function LessonHeader({ lesson }: { lesson: LessonDetail }) {
  return (
    <header className="space-y-1">
      <div className="text-xs opacity-60">{lesson.course?.title}</div>
      <h1 className="text-xl font-semibold">{lesson.title}</h1>
      <div className="text-xs opacity-60">Order: {lesson.order} · {lesson.type}</div>
    </header>
  );
}
