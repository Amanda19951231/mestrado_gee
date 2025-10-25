import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'
import vue from '@vitejs/plugin-vue'

export default defineConfig({
  plugins: [
    laravel({
      input: ['resources/js/app.js'],
      refresh: true,
    }),
    vue({
      template: {
        transformAssetUrls: {
          base: null,
          includeAbsolute: false,
        },
      },
    }),
  ],
  server: {
    host: '0.0.0.0', // isso abre o Vite pra toda a rede
    port: 5173,
    strictPort: true,
    hmr: {
      host: '192.168.18.22', // coloca aqui o IP EXATO do teu PC na rede
      protocol: 'ws',
      port: 5173,
    },
  },
})
