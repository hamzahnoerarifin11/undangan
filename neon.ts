import { defineConfig } from "@neon/config/v1";

export default defineConfig({
  functions: {
    undangan: {
      name: "undangan api",
      source: "api/index.ts",
      env: {
        ADMIN_TOKEN_SECRET: { value: process.env.ADMIN_TOKEN_SECRET, required: true },
        ALLOWED_ORIGINS: {
          value: process.env.ALLOWED_ORIGINS ?? "https://hamzahnoerarifin11.github.io,https://*.vercel.app,http://localhost:5173,http://127.0.0.1:5173,http://localhost:4173,http://127.0.0.1:4173",
          required: false,
        },
      },
    },
  },
});
