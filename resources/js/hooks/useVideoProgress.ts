import { useRef, useEffect } from 'react';
export function useVideoProgress(onTick: (s: number)=>void, interval = 1000) {
  const timer = useRef<number | null>(null);
  useEffect(() => () => { if (timer.current) window.clearInterval(timer.current); }, []);
  return {
    start: () => {
      if (timer.current) return;
      timer.current = window.setInterval(() => onTick(Math.floor(performance.now()/1000)), interval);
    },
    stop: () => { if (timer.current) { window.clearInterval(timer.current); timer.current = null; } }
  };
}
