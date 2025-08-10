export const isUrl = (s: string) => /^https?:\/\//i.test(s);
export const required = (s: string) => s.trim().length > 0;
export const minMax = (n: number, min: number, max: number) => n >= min && n <= max;
