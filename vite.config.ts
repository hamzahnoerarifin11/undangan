import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite';
import { resolve } from 'node:path';

export default defineConfig({
  base: './',
  plugins: [tailwindcss()],
  css: {
    lightningcss: {
      targets: {
        chrome: 80 << 16,
        edge: 80 << 16,
        firefox: 80 << 16,
        safari: 13 << 16,
        ios_saf: 13 << 16,
        samsung: 13 << 16,
        android: 80 << 16,
      },
    },
  },
  build: {
    outDir: 'dist',
    emptyOutDir: true,
    cssMinify: 'lightningcss',
    cssTarget: ['chrome80', 'safari13', 'ios13', 'firefox80', 'edge80'],
    rollupOptions: {
      input: {
        main: resolve(__dirname, 'index.html'),
        admin: resolve(__dirname, 'admin.html'),
      },
    },
  },
});
