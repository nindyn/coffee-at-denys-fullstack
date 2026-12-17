// Чисті функції магазину (без Vue) — їх легко перевіряти окремо

export const MAX_QTY = 99

export const PROMO_CODES = {
  DENYS10: 10 // знижка у відсотках
}

export const formatPrice = (value) => `${value} грн`

// Шлях до файлів із папки public з урахуванням base у Vite
export const assetUrl = (path) => `${import.meta.env.BASE_URL}${path}`

// Адреса бекенду. У dev-режимі запити на /api проксіюються на PHP-сервер (див. vite.config.js),
// для продакшн-збірки адресу можна задати змінною VITE_API_URL (наприклад, https://example.com/api)
export const API_URL = (import.meta.env.VITE_API_URL ?? '/api').replace(/\/$/, '')

// Дані з localStorage могли бути зіпсовані, тому перевіряємо кожен запис
export function parseCart(raw) {
  try {
    const data = JSON.parse(raw)
    if (!Array.isArray(data)) return []
    const seen = new Set()
    return data.filter((item) => {
      const valid =
        item !== null &&
        typeof item === 'object' &&
        Number.isInteger(item.id) &&
        Number.isInteger(item.qty) &&
        item.qty >= 1 &&
        item.qty <= MAX_QTY &&
        !seen.has(item.id)
      if (valid) seen.add(item.id)
      return valid
    })
  } catch {
    return []
  }
}

export function filterProducts(products, { search, category, sort }) {
  const query = search.trim().toLocaleLowerCase('uk')
  const result = products.filter(
    (p) =>
      (category === 'Усі' || p.category === category) &&
      p.name.toLocaleLowerCase('uk').includes(query)
  )
  if (sort === 'cheap') result.sort((a, b) => a.price - b.price)
  if (sort === 'expensive') result.sort((a, b) => b.price - a.price)
  return result
}

export function validateOrder(form) {
  const errors = {}
  if (form.name.trim().length < 2) {
    errors.name = 'Вкажіть ім’я (щонайменше 2 літери)'
  }
  const phone = form.phone.replace(/[\s()-]/g, '')
  if (!/^(\+38|38)?0\d{9}$/.test(phone)) {
    errors.phone = 'Номер у форматі +380XXXXXXXXX або 0XXXXXXXXX'
  }
  if (form.delivery === 'courier' && form.address.trim().length < 5) {
    errors.address = 'Вкажіть адресу доставки'
  }
  return errors
}
