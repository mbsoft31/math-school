import * as React from 'react';

export interface LangSwitchProps {
  value: 'ar' | 'en';
  onChange: (lang: 'ar' | 'en') => void;
}

export default function LangSwitch({ value, onChange }: LangSwitchProps) {
  return (
    <div className="inline-flex gap-2 p-1 border rounded-lg">
      {(['ar','en'] as const).map((l) => (
        <button
          key={l}
          onClick={() => onChange(l)}
          className={`px-3 py-1 rounded ${value === l ? 'bg-muted' : ''}`}
        >
          {l.toUpperCase()}
        </button>
      ))}
    </div>
  );
}
