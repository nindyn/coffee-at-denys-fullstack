<script setup>
import { assetUrl } from '../utils/shop.js'
</script>

<template>
  <section id="top" class="hero container">
    <div class="hero-text">
      <p class="script">Ласкаво просимо!</p>
      <h1>Найсмачніша кава у твоєму місті</h1>
      <p class="lead">
        У Coffee at Denys кожна чашка приготована з любов’ю. Заходь за ароматним
        капучино, теплим круасаном і гарним настроєм на весь день.
      </p>
      <a href="#menu" class="btn btn-large">Переглянути меню</a>
      <ul class="hero-tags">
        <li>🫘 Свіже обсмажування</li>
        <li>🥐 Випічка щоранку</li>
        <li>🤎 Затишна атмосфера</li>
      </ul>
    </div>

    <div class="hero-pictures">
      <img class="hero-main" :src="assetUrl('images/cappuccino.jpg')" alt="Капучино з лате-артом у кав’ярні" width="822" height="818" />
      <img class="hero-small" :src="assetUrl('images/croissant.jpg')" alt="Свіжий круасан" width="814" height="816" />
      <p class="sticker">Гарного дня<br />та смачної кави!</p>
    </div>
  </section>
</template>
