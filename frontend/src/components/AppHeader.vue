
<script setup>
import { computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { LogOut } from 'lucide-vue-next';

import auth from '../assets/services/auth';
import session from '../assets/services/session';
import alerts from '../assets/services/alerts';

const route = useRoute();
const router = useRouter();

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

// Usuario autenticado
const userName = computed(() => {
    return session.user.value?.name || 'Usuario';
});

// Iniciales dinámicas
const userInitials = computed(() => {
    return userName.value
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map(word => word.charAt(0).toUpperCase())
        .join('');
});

// Cerrar sesión
const handleLogout = async () => {
    const result = await alerts.confirm(
        'Tu sesión se cerrará y tendrás que iniciar sesión nuevamente.'
    );

    if (!result.isConfirmed) {
        return;
    }

    try {
        await auth.logout();

        session.clear();

        await router.replace({ name: 'login' });

        await alerts.success('Sesión cerrada correctamente.');

    } catch (error) {
        alerts.error(
            error.response?.data?.message ||
            'No fue posible cerrar la sesión.'
        );
    }
};
</script>

<template>
    <header
        class="flex min-h-[100px] items-center justify-between border-b border-slate-100 bg-white px-8 py-5"
    >
        <!-- Información de la página -->
        <div>
            <h2 class="text-xl font-bold text-slate-800">
                {{ pageTitle }}
            </h2>

            <p class="mt-1 text-sm text-slate-400">
                {{ pageDescription }}
            </p>
        </div>

        <!-- Usuario y acciones -->
        <div class="flex items-center gap-5">

            <!-- Usuario -->
            <div class="flex items-center gap-3">
                <div
                    class="grid h-11 w-11 place-items-center rounded-full bg-blue-100 text-sm font-bold text-blue-700"
                    :title="userName"
                >
                    {{ userInitials }}
                </div>

                <div class="hidden sm:block">
                    <p class="text-sm font-semibold text-slate-700">
                        {{ userName }}
                    </p>

                    <p class="text-xs text-slate-400">
                        Usuario
                    </p>
                </div>
            </div>

            <!-- Separador -->
            <div class="h-9 w-px bg-slate-200"></div>

            <!-- Cerrar sesión -->
            <button
                type="button"
                @click="handleLogout"
                class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-slate-500 transition hover:bg-red-50 hover:text-red-600"
                title="Cerrar sesión"
            >
                <LogOut :size="19" />

                <span class="hidden sm:inline">
                    Cerrar sesión
                </span>
            </button>

        </div>
    </header>
</template>
