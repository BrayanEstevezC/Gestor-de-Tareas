
<script setup>
  import { computed } from 'vue';
  import { useRoute } from 'vue-router';
  
  import {
      LayoutDashboard,
      ClipboardList,
      CheckCircle2,
      Clock,
      Settings
  } from 'lucide-vue-next';
  
  const route = useRoute();
  
  // Detectar sección activa
  const isDashboard = computed(() => route.path === '/');
  
  const isAllTasks = computed(() =>
      route.path === '/tasks' && !route.query.status
  );
  
  const isPending = computed(() =>
      route.path === '/tasks' && route.query.status === 'pending'
  );
  
  const isCompleted = computed(() =>
      route.path === '/tasks' && route.query.status === 'completed'
  );
</script>

<template>
    <aside
        class="fixed left-0 top-0 z-40 flex h-screen w-[250px] flex-col bg-[#172033] px-5 py-7 text-white" >

        <div class="mb-12 flex items-center gap-3 px-2">
            <div
                class="grid h-10 w-10 place-items-center rounded-xl bg-blue-600 text-xl font-extrabold shadow-lg shadow-blue-900/30"
            >
                T
            </div>

            <h2 class="text-lg font-bold tracking-wide">
                TaskManager
            </h2>
        </div>

        <p class="mb-4 px-3 text-[11px] font-bold tracking-widest text-slate-400">
            MENÚ PRINCIPAL
        </p>

        <nav class="flex flex-col gap-2">

            <router-link
                to="/"
                :class="[
                    'flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium transition-all duration-200',
                    isDashboard
                        ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30'
                        : 'text-slate-300 hover:bg-slate-700 hover:text-white'
                ]"
            >
                <LayoutDashboard :size="19" />
                <span>Dashboard</span>
            </router-link>

            <router-link
                to="/tasks"
                :class="[
                    'flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium transition-all duration-200',
                    isAllTasks
                        ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30'
                        : 'text-slate-300 hover:bg-slate-700 hover:text-white'
                ]"
            >
                <ClipboardList :size="19" />
                <span>Todas las tareas</span>
            </router-link>

            <router-link
                :to="{ path: '/tasks', query: { status: 'pending' } }"
                :class="[
                    'flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium transition-all duration-200',
                    isPending
                        ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30'
                        : 'text-slate-300 hover:bg-slate-700 hover:text-white'
                ]"
            >
                <Clock :size="19" />
                <span>Pendientes</span>
            </router-link>

            <router-link
                :to="{ path: '/tasks', query: { status: 'completed' } }"
                :class="[
                    'flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium transition-all duration-200',
                    isCompleted
                        ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30'
                        : 'text-slate-300 hover:bg-slate-700 hover:text-white'
                ]"
            >
                <CheckCircle2 :size="19" />
                <span>Completadas</span>
            </router-link>

        </nav>

        <div class="mt-auto border-t border-slate-700 pt-5">


            <p class="mt-2 px-3 text-xs text-slate-500">
                TaskManager v1.0.0
            </p>

        </div>

    </aside>
</template>
