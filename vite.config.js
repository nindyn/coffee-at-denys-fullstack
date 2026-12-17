import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

export default defineConfig({
  // відносні шляхи, щоб зібраний сайт працював і в підпапці (наприклад, GitHub Pages)
  base: './',
  plugins: [vue()],
  server: {
    // у dev-режимі запити /api йдуть на PHP-бекенд (php -S 127.0.0.1:8000 -t backend/public)
    proxy: {
      '/api': 'http://127.0.0.1:8000'
    }
  }
})
