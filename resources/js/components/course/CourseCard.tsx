import * as React from 'react';
import type { CourseListItem } from '@/types/models';

export interface CourseCardProps {
  course: CourseListItem;
  onClick?: () => void;
}

export default function CourseCard({ course, onClick }: CourseCardProps) {
  return (
    <article onClick={onClick} className="cursor-pointer rounded-xl border p-4 hover:shadow-sm">
      <h3 className="font-semibold">{course.title}</h3>
      <p className="text-sm opacity-80 line-clamp-3">{course.description}</p>
      <div className="text-xs mt-2 opacity-70">Lessons: {course.lessons_count ?? course.lessons?.length ?? 0}</div>
    </article>
  );
}
