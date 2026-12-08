
<script setup>
    import { computed } from 'vue';
    import { useRoute } from 'vue-router';

    const route = useRoute();

    const pageTitle = computed(() => {
        if (route.path === '/') {
            return 'Panel de control';
        }

        if (route.path === '/tasks') {
            if (route.query.status === 'pending') {
                return 'Tareas pendientes';
            }

            if (route.query.status === 'completed') {
                return 'Tareas completadas';
            }

            return 'Gestión de tareas';
        }

        return 'TaskManager';
    });

    const pageDescription = computed(() => {
        if (route.path === '/') {
            return 'Administra y organiza tus actividades.';
        }

        if (route.path === '/tasks') {
            return 'Consulta, organiza y administra tus tareas.';
        }

        return 'Bienvenido a TaskManager.';
    });
</script>

<template>
    <header
        class="flex min-h-[100px] items-center justify-between border-b border-slate-100 bg-white px-8 py-5"
    >
        <div>
            <h2 class="text-xl font-bold text-slate-800">
                {{ pageTitle }}
            </h2>

            <p class="mt-1 text-sm text-slate-400">
                {{ pageDescription }}
            </p>
        </div>

        <div
            class="grid h-11 w-11 place-items-center rounded-full bg-blue-100 text-sm font-bold text-blue-700"
            title="Brayan Estevez"
        >
            BE
        </div>
    </header>
</template>
