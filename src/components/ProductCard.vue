<script setup>
import { MAX_QTY, assetUrl, formatPrice } from '../utils/shop.js'

defineProps({
  product: { type: Object, required: true },
  qty: { type: Number, default: 0 }
})
defineEmits(['add'])
</script>

<template>
  <article class="card">
    <div class="card-picture">
      <img :src="assetUrl(product.image)" :alt="product.name" loading="lazy" />
      <span class="card-category">{{ product.category }}</span>
    </div>
    <div class="card-body">
      <h3>{{ product.name }}</h3>
      <p class="card-description">{{ product.description }}</p>
      <div class="card-price">
        <strong>{{ formatPrice(product.price) }}</strong>
        <span>{{ product.volume }}</span>
      </div>
      <button
        type="button"
        class="btn"
        :class="{ 'btn-added': qty > 0 }"
        :disabled="qty >= MAX_QTY"
        @click="$emit('add', product.id)"
      >
        {{ qty > 0 ? `У кошику: ${qty} · ще +1` : 'Додати в кошик' }}
      </button>
    </div>
  </article>
</template>
