import * as React from 'react';
import type { AttemptResource } from '@/types/models';
import QuestionBlock from './QuestionBlock';
import AnswerInput from './AnswerInput';
import AttemptFooter from './AttemptFooter';

export interface CheckpointModalProps {
  open: boolean;
  onOpenChange: (v: boolean) => void;
  question?: { title?: string; body?: string | null };
  attempt?: AttemptResource | null;
  required?: boolean;
  onSave: (data: { answer_text?: string; answer_data?: Record<string, unknown> }) => void;
  onSubmit: () => void;
  onSkip?: () => void;
}

export default function CheckpointModal(props: CheckpointModalProps) {
  const { open, onOpenChange, question, attempt, required, onSave, onSubmit, onSkip } = props;
  if (!open) return null;
  return (
    <div role="dialog" className="fixed inset-0 grid place-items-center bg-black/40 z-50">
      <div className="w-full max-w-xl rounded-xl bg-background p-4 shadow-lg">
        <QuestionBlock title={question?.title ?? 'Question'} body={question?.body ?? ''} />
        <AnswerInput
          valueText={attempt?.answer?.answer_text ?? ''}
          onChange={(v) => onSave({ answer_text: v })}
        />
        <AttemptFooter
          required={!!required}
          status={attempt?.status ?? 'started'}
          onSubmit={onSubmit}
          onSkip={onSkip}
          onClose={() => onOpenChange(false)}
        />
      </div>
    </div>
  );
}
