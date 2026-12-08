
<script setup>
import { Search, Bell } from 'lucide-vue-next';
</script>

<template>
  <header class="app-header">
    <div>
      <h2>Panel de control</h2>
      <p>Administra y organiza tus actividades.</p>
    </div>

    <div class="header-actions">
      <div class="search-box">
        <Search :size="18" />
        <input type="text" placeholder="Buscar tareas..." />
      </div>

      <button class="notification-button">
        <Bell :size="20" />
      </button>

      <div class="user-avatar">BE</div>
    </div>
  </header>
</template>
