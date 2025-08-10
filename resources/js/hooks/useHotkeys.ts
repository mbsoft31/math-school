import { useEffect } from 'react';
export function useHotkeys(map: Record<string, (e: KeyboardEvent)=>void>) {
  useEffect(() => {
    const h = (e: KeyboardEvent) => { const fn = map[e.key.toLowerCase()]; if (fn) fn(e); };
    window.addEventListener('keydown', h); return () => window.removeEventListener('keydown', h);
  }, [map]);
}
