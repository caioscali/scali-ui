import { defineConfig } from 'vite';

export default defineConfig({
  publicDir: 'resources/static',
  build: {
    outDir: 'resources/dist',
    emptyOutDir: true,
    cssCodeSplit: true,
    rollupOptions: {
      input: 'resources/src/js/scali-ui.js',
      output: {
        entryFileNames: 'scali-ui.js',
        assetFileNames: (assetInfo) => (
          assetInfo.names?.some((name) => name.endsWith('.css'))
            ? 'scali-ui.css'
            : 'assets/[name][extname]'
        ),
      },
    },
  },
});
