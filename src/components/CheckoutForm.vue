<script setup>
import { computed, reactive, ref } from 'vue'
import { formatPrice, validateOrder } from '../utils/shop.js'

defineProps({
  total: { type: Number, required: true }
})
const emit = defineEmits(['submit'])

const form = reactive({ name: '', phone: '', delivery: 'pickup', address: '', comment: '' })
const tried = ref(false)

const errors = computed(() => validateOrder(form))
// помилки показуємо лише після першої спроби надіслати форму
const shown = computed(() => (tried.value ? errors.value : {}))

function onSubmit() {
  tried.value = true
  if (Object.keys(errors.value).length === 0) emit('submit', { ...form })
}
</script>

<template>
  <form class="checkout" novalidate @submit.prevent="onSubmit">
    <h3>Оформлення замовлення</h3>

    <label>
      Ім’я
      <input v-model="form.name" type="text" autocomplete="name" :aria-invalid="!!shown.name" />
      <span v-if="shown.name" class="field-error">{{ shown.name }}</span>
    </label>

    <label>
      Телефон
      <input v-model="form.phone" type="tel" autocomplete="tel" placeholder="+380 67 123 45 67" :aria-invalid="!!shown.phone" />
      <span v-if="shown.phone" class="field-error">{{ shown.phone }}</span>
    </label>

    <label>
      Спосіб отримання
      <select v-model="form.delivery">
        <option value="pickup">Заберу в кав’ярні</option>
        <option value="courier">Доставка кур’єром</option>
      </select>
    </label>

    <label v-if="form.delivery === 'courier'">
      Адреса доставки
      <input v-model="form.address" type="text" autocomplete="street-address" :aria-invalid="!!shown.address" />
      <span v-if="shown.address" class="field-error">{{ shown.address }}</span>
    </label>

    <label>
      Коментар (необов’язково)
      <textarea v-model="form.comment" rows="2"></textarea>
    </label>

    <button type="submit" class="btn btn-large btn-wide">Підтвердити · {{ formatPrice(total) }}</button>
  </form>
</template>
