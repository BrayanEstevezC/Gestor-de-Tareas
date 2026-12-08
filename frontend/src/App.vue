
<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';

import AppSidebar from './components/AppSidebar.vue';
import AppHeader from './components/AppHeader.vue';

const route = useRoute();

const isAuthPage = computed(() => {
    return ['/login', '/register'].includes(route.path);
});
</script>

<template>
    <!-- Pantallas de autenticación -->
    <router-view v-if="isAuthPage" />

    <!-- Aplicación principal -->
    <div v-else class="min-h-screen bg-slate-50">
        <AppSidebar />

        <main class="ml-[260px] min-h-screen min-w-0">
            <AppHeader />

            <section class="p-8">
                <router-view />
            </section>
        </main>
    </div>
</template>
