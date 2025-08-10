import * as React from 'react';

export interface VideoPlayerProps {
  src: string;
  autoPlay?: boolean;
  onReady?: () => void;
  onProgress?: (seconds: number) => void;
  onEnded?: () => void;
  paused?: boolean;
}

export default function VideoPlayer({ src, autoPlay, onReady, onProgress, onEnded, paused }: VideoPlayerProps) {
  const ref = React.useRef<HTMLVideoElement | null>(null);

  React.useEffect(() => {
    onReady?.();
    const id = setInterval(() => {
      const t = ref.current?.currentTime ?? 0;
      onProgress?.(Math.floor(t));
    }, 1000);
    return () => clearInterval(id);
  }, [onReady, onProgress]);

  React.useEffect(() => {
    if (!ref.current) return;
    paused ? ref.current.pause() : ref.current.play().catch(() => void 0);
  }, [paused]);

  return <video ref={ref} src={src} controls autoPlay={autoPlay} className="w-full rounded-xl" onEnded={onEnded} />;
}
