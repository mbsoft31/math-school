import * as React from 'react';
import type { CourseDetail } from '@/types/models';

export default function CourseHeader({ course }: { course: CourseDetail }) {
  return (
    <header className="space-y-1">
      <h1 className="text-2xl font-bold">{course.title}</h1>
      <div className="text-sm opacity-70">
        {course.author?.name} · {course.published_at ?? 'Draft'}
      </div>
    </header>
  );
}
