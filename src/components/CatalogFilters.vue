<script setup>
defineProps({
  categories: { type: Array, required: true },
  search: { type: String, required: true },
  category: { type: String, required: true },
  sort: { type: String, required: true }
})
defineEmits(['update:search', 'update:category', 'update:sort'])
</script>

<template>
  <div class="filters">
    <div class="chips" role="group" aria-label="Категорії">
      <button
        v-for="name in categories"
        :key="name"
        type="button"
        class="chip"
        :class="{ active: name === category }"
        :aria-pressed="name === category"
        @click="$emit('update:category', name)"
      >
        {{ name }}
      </button>
    </div>

    <div class="filter-fields">
      <input
        type="search"
        :value="search"
        placeholder="Пошук за назвою…"
        aria-label="Пошук за назвою"
        @input="$emit('update:search', $event.target.value)"
      />
      <select
        :value="sort"
        aria-label="Сортування"
        @change="$emit('update:sort', $event.target.value)"
      >
        <option value="default">За замовчуванням</option>
        <option value="cheap">Спочатку дешевші</option>
        <option value="expensive">Спочатку дорожчі</option>
      </select>
    </div>
  </div>
</template>
