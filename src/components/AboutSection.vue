<script setup>
import { assetUrl } from '../utils/shop.js'

const wishes = [
  { image: 'images/espresso.jpg', title: 'Бадьорого ранку', text: 'Нехай перший ковток зарядить тебе енергією на великі справи.' },
  { image: 'images/green-tea.jpg', title: 'Спокійного дня', text: 'Зроби паузу з чашкою чаю — ти на це заслуговуєш.' },
  { image: 'images/cookies.jpg', title: 'Солодкого вечора', text: 'Порадуй себе та близьких чимось смачненьким.' }
]
</script>

<template>
  <section id="about" class="about">
    <div class="container">
      <header class="section-head">
        <p class="script">Від щирого серця</p>
        <h2>Бажаємо тобі</h2>
      </header>
      <div class="wishes">
        <article v-for="wish in wishes" :key="wish.title" class="wish">
          <img :src="assetUrl(wish.image)" :alt="wish.title" loading="lazy" />
          <h3>{{ wish.title }}</h3>
          <p>{{ wish.text }}</p>
        </article>
      </div>
      <blockquote>«Кава смачніша, коли її готують для друга».</blockquote>
    </div>
  </section>
</template>
