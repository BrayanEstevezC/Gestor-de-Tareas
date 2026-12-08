<script setup>
import AppSidebar from './assets/components/AppSidebar.vue';
import AppHeader from './assets/components/AppHeader.vue';
</script>

<template>
  <div class="app-layout">
    <AppSidebar />

    <main class="main-content">
      <AppHeader />

      <section class="page-content">
        <router-view />
      </section>
    </main>
  </div>
</template>