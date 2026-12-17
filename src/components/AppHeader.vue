<script setup>
import { formatPrice } from '../utils/shop.js'

defineProps({
  count: { type: Number, required: true },
  total: { type: Number, required: true }
})
defineEmits(['open-cart'])
</script>

<template>
  <header class="header">
    <div class="container header-inner">
      <a href="#top" class="logo">
        <svg viewBox="0 0 32 32" aria-hidden="true">
          <path d="M5 13h18v7a8 8 0 0 1-8 8h-2a8 8 0 0 1-8-8z" fill="currentColor" />
          <path d="M23 15h2a4 4 0 0 1 0 8h-3" fill="none" stroke="currentColor" stroke-width="2.2" />
          <path d="M10 9c-2-2 2-3 0-6M17 9c-2-2 2-3 0-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
        </svg>
        <span>Coffee at Denys</span>
      </a>

      <nav class="nav">
        <a href="#menu">Меню</a>
        <a href="#about">Про нас</a>
      </nav>

      <button
        type="button"
        class="cart-button"
        :aria-label="`Відкрити кошик, товарів: ${count}`"
        @click="$emit('open-cart')"
      >
        <span aria-hidden="true">🛒</span>
        <span class="cart-label">Кошик</span>
        <span class="badge">{{ count }}</span>
        <span v-if="total > 0" class="cart-total">{{ formatPrice(total) }}</span>
      </button>
    </div>
  </header>
</template>
