export const toInt = (v: unknown, fallback=0) => {
  const n = Number(v); return Number.isFinite(n) ? n : fallback;
};
export const toBool = (v: unknown, fallback=false) => v === true || v === 'true' ? true : v === false || v === 'false' ? false : fallback;
