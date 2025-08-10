import type { Checkpoint } from '@/types/models';

export function useCheckpointRunner(opts: {
  checkpoints: Checkpoint[];
  onTrigger: (cp: Checkpoint) => void;
}) {
  const { checkpoints, onTrigger } = opts;
  const checkTime = (seconds: number) => {
    const hit = checkpoints.find(c => c.trigger_type === 'time' && c.timecode_seconds === seconds);
    if (hit) onTrigger(hit);
  };
  const checkSection = (order: number) => {
    const hit = checkpoints.find(c => c.trigger_type === 'section' && c.section_order === order);
    if (hit) onTrigger(hit);
  };
  return { checkTime, checkSection };
}
