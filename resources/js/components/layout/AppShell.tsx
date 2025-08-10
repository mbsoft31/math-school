import * as React from 'react';

export interface AppShellProps {
  sidebar?: React.ReactNode;
  header?: React.ReactNode;
  children: React.ReactNode;
}

export default function AppShell({ sidebar, header, children }: AppShellProps) {
  return (
    <div className="min-h-dvh grid grid-cols-1 lg:grid-cols-[260px_1fr]">
      <aside className="border-r hidden lg:block">{sidebar}</aside>
      <div className="flex min-h-dvh flex-col">
        <header className="border-b">{header}</header>
        <main className="flex-1">{children}</main>
      </div>
    </div>
  );
}
