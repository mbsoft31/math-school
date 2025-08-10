import type { AttemptResource } from '@/types/models';
import { useSafeMutation } from './useSafeMutation';
import { useApi } from './useApi';

export function useAttempt() {
  const { api } = useApi();
  const start = useSafeMutation(async (args: { lessonId: number; checkpointId: number }) => {
    const { data } = await api.postLessonsLessonCheckpointsCheckpointStart({ params: { path: { lesson: args.lessonId, checkpoint: args.checkpointId } } });
    return data as AttemptResource;
  });
  const save = useSafeMutation(async (args: { attemptId: number; answer_text?: string }) => {
    const { data } = await api.patchAttemptsAttemptAnswer({ params: { path: { attempt: args.attemptId } }, body: { answer_text: args.answer_text } });
    return data as AttemptResource;
  });
  const submit = useSafeMutation(async (args: { attemptId: number }) => {
    const { data } = await api.postAttemptsAttemptSubmit({ params: { path: { attempt: args.attemptId } } });
    return data as AttemptResource;
  });
  return { start, save, submit };
}
