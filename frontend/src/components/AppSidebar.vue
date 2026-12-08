
<script setup>
import {
    LayoutDashboard,
    ClipboardList,
    CheckCircle2,
    Clock,
    Settings
} from 'lucide-vue-next';
</script>

<template>
    <aside class="fixed left-0 top-0 z-40 flex h-screen w-[260px] flex-col bg-[#172033] px-5 py-7 text-white">

        <!-- Logo -->
        <div class="mb-12 flex items-center gap-3 px-2">
            <div class="grid h-10 w-10 place-items-center rounded-xl bg-blue-600 text-xl font-extrabold">
                T
            </div>

            <h2 class="text-lg font-bold tracking-wide">
                TaskManager
            </h2>
        </div>

        <!-- Menú -->
        <p class="mb-4 px-3 text-[11px] font-bold tracking-widest text-slate-400">
            MENÚ PRINCIPAL
        </p>

        <nav class="flex flex-col gap-2">

            <router-link
                to="/"
                class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-slate-300 transition hover:bg-slate-700 hover:text-white"
                active-class="!bg-blue-600 !text-white"
            >
                <LayoutDashboard :size="19" />
                <span>Dashboard</span>
            </router-link>

            <router-link
                to="/tasks"
                :class="[
                    'flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-slate-300 transition hover:bg-slate-700 hover:text-white',
                    $route.path === '/tasks' && !$route.query.status
                        ? '!bg-blue-600 !text-white'
                        : ''
                ]"
            >
                <ClipboardList :size="19" />
                <span>Todas las tareas</span>
            </router-link>

            <router-link
                to="/tasks?status=pending"
                class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-slate-300 transition hover:bg-slate-700 hover:text-white"
                active-class="!bg-blue-600 !text-white"
            >
                <Clock :size="19" />
                <span>Pendientes</span>
            </router-link>

            <router-link
                to="/tasks?status=completed"
                class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-slate-300 transition hover:bg-slate-700 hover:text-white"
                active-class="!bg-blue-600 !text-white"
            >
                <CheckCircle2 :size="19" />
                <span>Completadas</span>
            </router-link>

        </nav>

        <!-- Configuración -->
        <div class="mt-auto border-t border-slate-700 pt-5">
            <a
                href="#"
                @click.prevent
                class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-slate-300 transition hover:bg-slate-700 hover:text-white"
            >
                <Settings :size="19" />
                <span>Configuración</span>
            </a>
        </div>

    </aside>
</template>
