import type { LessonDetail } from '@/types/models';
export function useLessonRuntime(lesson?: LessonDetail) {
  const isVideo = lesson?.type === 'video';
  const isMarkdown = lesson?.type === 'markdown';
  return { isVideo, isMarkdown };
}
