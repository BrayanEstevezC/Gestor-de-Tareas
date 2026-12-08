
<script setup>
import { LayoutDashboard, ClipboardList, CheckCircle2, Clock, Settings } from 'lucide-vue-next';
</script>

<template>
  <aside class="sidebar">
    <div class="sidebar-brand">
      <div class="brand-icon">T</div>
      <h2>TaskManager</h2>
    </div>

    <p class="menu-label">MENÚ PRINCIPAL</p>

    <nav class="sidebar-nav">
      <router-link to="/" class="nav-item">
        <LayoutDashboard :size="19" />
        <span>Dashboard</span>
      </router-link>

      <router-link to="/tasks" class="nav-item">
        <ClipboardList :size="19" />
        <span>Todas las tareas</span>
      </router-link>

      <a href="#" class="nav-item" @click.prevent>
        <Clock :size="19" />
        <span>Pendientes</span>
      </a>

      <a href="#" class="nav-item" @click.prevent>
        <CheckCircle2 :size="19" />
        <span>Completadas</span>
      </a>
    </nav>

    <div class="sidebar-bottom">
      <a href="#" class="nav-item" @click.prevent>
        <Settings :size="19" />
        <span>Configuración</span>
      </a>
    </div>
  </aside>
</template>
