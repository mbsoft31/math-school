import * as React from 'react';

export interface AnswerInputProps {
  valueText?: string;
  onChange?: (text: string) => void;
}

export default function AnswerInput({ valueText, onChange }: AnswerInputProps) {
  return (
    <textarea
      className="w-full min-h-28 resize-y rounded-lg border p-2"
      value={valueText ?? ''}
      onChange={(e) => onChange?.(e.target.value)}
      placeholder="Type your answer…"
    />
  );
}
