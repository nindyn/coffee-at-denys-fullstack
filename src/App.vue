<script setup>
import { computed, onMounted, ref } from 'vue'
import AppHeader from './components/AppHeader.vue'
import HeroSection from './components/HeroSection.vue'
import CatalogFilters from './components/CatalogFilters.vue'
import ProductCard from './components/ProductCard.vue'
import CartPanel from './components/CartPanel.vue'
import AboutSection from './components/AboutSection.vue'
import { useCart } from './composables/useCart.js'
import { API_URL, filterProducts } from './utils/shop.js'

const products = ref([])
const loading = ref(true)
const error = ref('')

const search = ref('')
const category = ref('Усі')
const sort = ref('default')
const cartOpen = ref(false)
const order = ref(null)

const cart = useCart(products)
const { items, lines, count, promo, subtotal, discount, total } = cart

const categories = computed(() => ['Усі', ...new Set(products.value.map((p) => p.category))])

const visibleProducts = computed(() =>
  filterProducts(products.value, {
    search: search.value,
    category: category.value,
    sort: sort.value
  })
)

const quantities = computed(() => Object.fromEntries(items.value.map((i) => [i.id, i.qty])))

async function loadProducts() {
  loading.value = true
  error.value = ''
  try {
    const response = await fetch(`${API_URL}/products`)
    if (!response.ok) throw new Error(`HTTP ${response.status}`)
    products.value = await response.json()
  } catch (e) {
    console.error(e)
    error.value = 'Не вдалося завантажити меню. Спробуйте ще раз.'
  } finally {
    loading.value = false
  }
}

function resetFilters() {
  search.value = ''
  category.value = 'Усі'
  sort.value = 'default'
}

function placeOrder(customer) {
  order.value = {
    number: Date.now().toString().slice(-6),
    name: customer.name.trim(),
    total: total.value
  }
  cart.clear()
}

function closeCart() {
  cartOpen.value = false
  order.value = null
}

onMounted(loadProducts)
</script>

<template>
  <AppHeader :count="count" :total="total" @open-cart="cartOpen = true" />

  <main>
    <HeroSection />

    <section id="menu" class="catalog container">
      <header class="section-head">
        <p class="script">Обирай своє</p>
        <h2>Наше меню</h2>
        <p>Свіжообсмажена кава, листовий чай і десерти, які хочеться замовити ще раз.</p>
      </header>

      <p v-if="loading" class="notice" role="status">Готуємо меню…</p>

      <div v-else-if="error" class="notice" role="alert">
        <p>{{ error }}</p>
        <button type="button" class="btn" @click="loadProducts">Спробувати знову</button>
      </div>

      <template v-else>
        <CatalogFilters
          v-model:search="search"
          v-model:category="category"
          v-model:sort="sort"
          :categories="categories"
        />

        <div v-if="visibleProducts.length" class="grid">
          <ProductCard
            v-for="product in visibleProducts"
            :key="product.id"
            :product="product"
            :qty="quantities[product.id] ?? 0"
            @add="cart.add"
          />
        </div>

        <div v-else class="notice" role="status">
          <span class="notice-icon" aria-hidden="true">🔍</span>
          <h3>Нічого не знайдено</h3>
          <p>Спробуйте іншу назву або категорію.</p>
          <button type="button" class="btn" @click="resetFilters">Скинути фільтри</button>
        </div>
      </template>
    </section>

    <AboutSection />
  </main>

  <footer class="footer">
    <p class="footer-logo">Coffee at Denys</p>
    <p>Київ · щодня 08:00–21:00</p>
    <p>Зазирай на каву — тут тобі завжди раді ☕</p>
  </footer>

  <Transition name="drawer">
    <CartPanel
      v-if="cartOpen"
      :lines="lines"
      :count="count"
      :loading="loading"
      :error="error"
      :promo="promo"
      :subtotal="subtotal"
      :discount="discount"
      :total="total"
      :order="order"
      @close="closeCart"
      @increase="cart.add"
      @decrease="cart.decrease"
      @remove="cart.remove"
      @apply-promo="cart.applyPromo"
      @remove-promo="cart.removePromo"
      @order="placeOrder"
    />
  </Transition>
</template>
