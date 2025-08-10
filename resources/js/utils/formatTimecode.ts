export function formatTimecode(seconds: number): string {
  const m = Math.floor(seconds / 60).toString().padStart(2, '0');
  const s = (seconds % 60).toString().padStart(2, '0');
  return `${m}:${s}`;
}
export function parseTimecode(input: string): number {
  const [m,s] = input.split(':').map((x) => parseInt(x || '0',10));
  return (isNaN(m)?0:m)*60 + (isNaN(s)?0:s);
}
