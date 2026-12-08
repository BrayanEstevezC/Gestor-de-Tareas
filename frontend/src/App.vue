<script setup>
  import AppSidebar from './components/AppSidebar.vue';
  import AppHeader from './components/AppHeader.vue';
</script>

<template>
  <div class="app-layout">
    <AppSidebar />

    <main class="ml-[260px] min-h-screen min-w-0 flex-1">
      <AppHeader />

      <section class="page-content">
        <router-view />
      </section>
    </main>
  </div>
</template>