import * as React from 'react';
import { useQuery } from '@tanstack/react-query';
import { Head } from '@inertiajs/react';
import { QueryClient, QueryClientProvider } from '@tanstack/react-query';

import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';


type LessonSummary = {
    id: number;
    course_id: number;
    title: string;
    description: string | null;
    order: number;
    type: 'video' | 'pdf' | 'markdown';
    content_url?: string | null;
};

type CourseItem = {
    id: number;
    title: string;
    description: string;
    published_at: string | null;
    lessons?: LessonSummary[];
    lessons_count?: number;
};

type Paginated<T> = {
    data: T[];
    meta?: { current_page?: number; last_page?: number; total?: number };
};

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Courses',
        href: '/courses',
    },
];


export default function CoursesIndex() {
    const { data, isLoading, error } = useQuery({
        queryKey: ['courses', 1],
        queryFn: async () => {
            const res = await fetch('/api/courses');
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            return (await res.json()) as Paginated<CourseItem>;
        },
    });

    if (isLoading) return <main className="p-6">Loading…</main>;
    if (error) return <main className="p-6 text-red-600">{String((error as Error).message)}</main>;

    const courses = data?.data ?? [];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Dashboard" />
            <div className="flex h-full flex-1 flex-col gap-4 rounded-xl p-4 overflow-x-auto">
                <main className="p-6">
                    <h1 className="text-2xl font-bold mb-4">Courses</h1>

                    {courses.length === 0 && <div className="opacity-70">No courses yet.</div>}

                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        {courses.map((c) => (
                            <article key={c.id} className="rounded-xl border p-4">
                                <h2 className="font-semibold">{c.title}</h2>
                                <p className="text-sm opacity-80 line-clamp-3">{c.description}</p>
                                <div className="text-xs mt-2 opacity-70">
                                    Lessons: {c.lessons_count ?? c.lessons?.length ?? 0}
                                </div>
                            </article>
                        ))}
                    </div>
                </main>
            </div>
        </AppLayout>
    );
}
