import * as React from 'react';
import type { Course } from '@/types/models';

export interface CourseFormValues extends Pick<Course,'title'|'description'|'author_id'|'published_at'> {}
export interface CourseFormProps {
  initial?: Partial<CourseFormValues>;
  onSubmit: (values: CourseFormValues) => void;
}

export default function CourseForm({ initial, onSubmit }: CourseFormProps) {
  const [values, set] = React.useState<CourseFormValues>({
    title: initial?.title ?? '',
    description: initial?.description ?? '',
    author_id: initial?.author_id ?? 0,
    published_at: initial?.published_at ?? null,
  });
  return (
    <form onSubmit={(e) => { e.preventDefault(); onSubmit(values); }} className="space-y-3">
      <input className="w-full border rounded p-2" placeholder="Title" value={values.title}
             onChange={(e) => set({ ...values, title: e.target.value })}/>
      <textarea className="w-full border rounded p-2" placeholder="Description" value={values.description}
             onChange={(e) => set({ ...values, description: e.target.value })}/>
      <input className="w-full border rounded p-2" placeholder="Author ID" type="number" value={values.author_id}
             onChange={(e) => set({ ...values, author_id: Number(e.target.value) })}/>
      <input className="w-full border rounded p-2" placeholder="Published at (ISO)" value={values.published_at ?? ''}
             onChange={(e) => set({ ...values, published_at: e.target.value || null })}/>
      <button className="px-3 py-1 border rounded bg-primary text-primary-foreground">Save</button>
    </form>
  );
}
