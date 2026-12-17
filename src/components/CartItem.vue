<script setup>
import { MAX_QTY, assetUrl, formatPrice } from '../utils/shop.js'

defineProps({
  item: { type: Object, required: true }
})
defineEmits(['increase', 'decrease', 'remove'])
</script>

<template>
  <li class="cart-item">
    <img :src="assetUrl(item.image)" :alt="item.name" />
    <div class="cart-item-info">
      <h3>{{ item.name }}</h3>
      <p>{{ formatPrice(item.price) }} за одиницю</p>
      <div class="cart-item-row">
        <div class="stepper">
          <button type="button" :disabled="item.qty <= 1" :aria-label="`Зменшити кількість: ${item.name}`" @click="$emit('decrease', item.id)">−</button>
          <span aria-live="polite">{{ item.qty }}</span>
          <button type="button" :disabled="item.qty >= MAX_QTY" :aria-label="`Збільшити кількість: ${item.name}`" @click="$emit('increase', item.id)">+</button>
        </div>
        <strong>{{ formatPrice(item.sum) }}</strong>
      </div>
      <button type="button" class="link" @click="$emit('remove', item.id)">Видалити</button>
    </div>
  </li>
</template>
