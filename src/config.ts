// Public API endpoint (no secrets here — Neon Functions handles auth & CORS)
export const API_BASE_URL =
  import.meta.env.VITE_API_BASE_URL ||
  'https://br-wandering-bar-bi92kz3m-undangan.compute.c-5.ap-southeast-1.aws.neon.tech';
