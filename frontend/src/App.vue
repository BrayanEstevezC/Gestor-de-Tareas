<template>
  <div>
    <h1>Gestor de Tareas</h1>
    <nav>
      <router-link to="/">Dashboard</router-link>
      |
      <router-link to="/tasks">Tareas</router-link>
    </nav>

    <router-view />
  </div>
</template>
