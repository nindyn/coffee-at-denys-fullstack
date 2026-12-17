import { computed, ref, watch } from 'vue'
import { MAX_QTY, PROMO_CODES, parseCart } from '../utils/shop.js'

const CART_KEY = 'coffee-at-denys:cart'
const PROMO_KEY = 'coffee-at-denys:promo'

// localStorage може бути недоступний (приватний режим), тому всюди try/catch
function read(key) {
  try {
    return localStorage.getItem(key)
  } catch {
    return null
  }
}

function write(key, value) {
  try {
    localStorage.setItem(key, value)
  } catch {
    // кошик працюватиме, але не збережеться
  }
}

export function useCart(products) {
  // у кошику зберігаємо лише id та кількість, ціни беремо з каталогу
  const items = ref(parseCart(read(CART_KEY)))
  const savedPromo = read(PROMO_KEY)
  const promo = ref(Object.hasOwn(PROMO_CODES, savedPromo ?? '') ? savedPromo : '')

  watch(items, (value) => write(CART_KEY, JSON.stringify(value)), { deep: true })
  watch(promo, (value) => write(PROMO_KEY, value))

  // коли каталог завантажився, прибираємо товари, яких більше немає в меню
  watch(products, (list) => {
    if (!list.length) return
    items.value = items.value.filter((item) => list.some((p) => p.id === item.id))
  })

  const lines = computed(() =>
    items.value.flatMap((item) => {
      const product = products.value.find((p) => p.id === item.id)
      return product ? [{ ...product, qty: item.qty, sum: product.price * item.qty }] : []
    })
  )

  const count = computed(() => items.value.reduce((n, item) => n + item.qty, 0))
  const subtotal = computed(() => lines.value.reduce((n, line) => n + line.sum, 0))
  const discount = computed(() =>
    Math.round((subtotal.value * (PROMO_CODES[promo.value] ?? 0)) / 100)
  )
  const total = computed(() => subtotal.value - discount.value)

  const find = (id) => items.value.find((item) => item.id === id)

  function add(id) {
    const item = find(id)
    if (!item) items.value.push({ id, qty: 1 })
    else if (item.qty < MAX_QTY) item.qty++
  }

  function decrease(id) {
    const item = find(id)
    if (item && item.qty > 1) item.qty--
  }

  function remove(id) {
    items.value = items.value.filter((item) => item.id !== id)
  }

  function applyPromo(code) {
    if (Object.hasOwn(PROMO_CODES, code)) promo.value = code
  }

  function removePromo() {
    promo.value = ''
  }

  function clear() {
    items.value = []
    promo.value = ''
  }

  return {
    items, lines, count, promo, subtotal, discount, total,
    add, decrease, remove, applyPromo, removePromo, clear
  }
}
