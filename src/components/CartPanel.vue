<script setup>
import { ref } from 'vue'
import CartItem from './CartItem.vue'
import CheckoutForm from './CheckoutForm.vue'
import { PROMO_CODES, formatPrice } from '../utils/shop.js'

defineProps({
  lines: { type: Array, required: true },
  count: { type: Number, required: true },
  loading: { type: Boolean, required: true },
  error: { type: String, default: '' },
  promo: { type: String, default: '' },
  subtotal: { type: Number, required: true },
  discount: { type: Number, required: true },
  total: { type: Number, required: true },
  order: { type: Object, default: null }
})
const emit = defineEmits(['close', 'increase', 'decrease', 'remove', 'apply-promo', 'remove-promo', 'order'])

const code = ref('')
const promoError = ref(false)
const checkout = ref(false)

function submitPromo() {
  const normalized = code.value.trim().toUpperCase()
  promoError.value = !Object.hasOwn(PROMO_CODES, normalized)
  if (promoError.value) return
  emit('apply-promo', normalized)
  code.value = ''
}
</script>

<template>
  <div class="overlay" @click.self="$emit('close')">
    <aside class="drawer" role="dialog" aria-modal="true" aria-label="Кошик">
      <header class="drawer-head">
        <h2>Ваш кошик</h2>
        <button type="button" class="close" aria-label="Закрити кошик" @click="$emit('close')">×</button>
      </header>

      <div v-if="order" class="notice" role="status">
        <span class="notice-icon" aria-hidden="true">🎉</span>
        <h3>Дякуємо, {{ order.name }}!</h3>
        <p>Замовлення №{{ order.number }} на суму {{ formatPrice(order.total) }} прийнято.</p>
        <p class="muted">Це навчальний сайт: замовлення нікуди не надсилається.</p>
        <button type="button" class="btn" @click="$emit('close')">Повернутися до меню</button>
      </div>

      <div v-else-if="count === 0" class="notice">
        <span class="notice-icon" aria-hidden="true">☕</span>
        <h3>Кошик поки порожній</h3>
        <p>Додайте щось смачне з нашого меню.</p>
        <a href="#menu" class="btn" @click="$emit('close')">До меню</a>
      </div>

      <p v-else-if="loading || error" class="notice" role="status">
        {{ error || 'Завантажуємо кошик…' }}
      </p>

      <template v-else>
        <ul class="cart-list">
          <CartItem
            v-for="line in lines"
            :key="line.id"
            :item="line"
            @increase="$emit('increase', $event)"
            @decrease="$emit('decrease', $event)"
            @remove="$emit('remove', $event)"
          />
        </ul>

        <form v-if="!promo" class="promo" @submit.prevent="submitPromo">
          <input v-model="code" type="text" placeholder="Промокод" aria-label="Промокод" @input="promoError = false" />
          <button type="submit" class="btn btn-light" :disabled="!code.trim()">Застосувати</button>
          <p v-if="promoError" class="field-error" role="alert">Такого промокоду немає</p>
        </form>
        <p v-else class="promo-active">
          Промокод <b>{{ promo }}</b> застосовано
          <button type="button" class="link" @click="$emit('remove-promo')">Скасувати</button>
        </p>

        <dl class="totals">
          <div><dt>Товари ({{ count }})</dt><dd>{{ formatPrice(subtotal) }}</dd></div>
          <div v-if="discount"><dt>Знижка</dt><dd>−{{ formatPrice(discount) }}</dd></div>
          <div class="totals-main"><dt>Разом</dt><dd>{{ formatPrice(total) }}</dd></div>
        </dl>

        <CheckoutForm v-if="checkout" :total="total" @submit="$emit('order', $event); checkout = false" />
        <button v-else type="button" class="btn btn-large btn-wide" @click="checkout = true">
          Оформити замовлення
        </button>
      </template>
    </aside>
  </div>
</template>
