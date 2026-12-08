
<script setup>
    import { ref, computed, onMounted } from 'vue';

    import {
        ClipboardList,
        Clock,
        CheckCircle2,
        AlertCircle,
        Plus,
        ArrowRight
    } from 'lucide-vue-next';

    import api from '../services/api';

    // ESTADO GENERAL
    const loading = ref(false);
    const error = ref('');

    const stats = ref({
        total: 0,
        pending: 0,
        completed: 0,
        high_priority: 0,
    });

    const tasks = ref([]);

    const statistics = computed(() => [
        {
            title: 'Total de tareas',
            value: stats.value.total,
            icon: ClipboardList,
            color: 'bg-blue-100 text-blue-600',
        },
        {
            title: 'Pendientes',
            value: stats.value.pending,
            icon: Clock,
            color: 'bg-amber-100 text-amber-600',
        },
        {
            title: 'Completadas',
            value: stats.value.completed,
            icon: CheckCircle2,
            color: 'bg-green-100 text-green-600',
        },
        {
            title: 'Prioridad alta',
            value: stats.value.high_priority,
            icon: AlertCircle,
            color: 'bg-red-100 text-red-600',
        },
    ]);

    const fetchStatistics = async () => {
        try {
            const response = await api.get('/tasks/stats');

            const data = response.data.data ?? response.data;

            stats.value = {
                total: data.total ?? 0,
                pending: data.pending ?? 0,
                completed: data.completed ?? 0,
                high_priority: data.high_priority ?? 0,
            };

        } catch (err) {
            console.error('Error al consultar estadísticas:', err);
            throw err;
        }
    };

    
    const fetchRecentTasks = async () => {
        try {
            const response = await api.get('/tasks', {
                params: {
                    per_page: 100,
                },
            });
    
            const result = response.data.data;
    
            const allTasks = Array.isArray(result)
                ? result
                : result?.data ?? [];
    
            // Contar tareas de prioridad alta
            stats.value.high_priority = allTasks.filter(
                task => task.priority === 'high'
            ).length;
    
            // Mostrar únicamente las cinco más recientes
            tasks.value = [...allTasks]
                .sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
                .slice(0, 5);
    
        } catch (err) {
            console.error('Error al consultar tareas recientes:', err);
            throw err;
        }
    };


    const loadDashboard = async () => {
        loading.value = true;
        error.value = '';

        try {
            await Promise.all([
                fetchStatistics(),
                fetchRecentTasks(),
            ]);

        } catch (err) {
            error.value =
                err.response?.data?.message ||
                'No fue posible cargar la información del dashboard.';

        } finally {
            loading.value = false;
        }
    };

    const formatDate = (date) => {
        if (!date) return 'Sin fecha';

        const parsedDate = new Date(date);

        if (Number.isNaN(parsedDate.getTime())) {
            return 'Fecha inválida';
        }

        return parsedDate.toLocaleDateString('es-MX', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            timeZone: 'UTC',
        });
    };

    const getPriorityLabel = (priority) => {
        const labels = {
            high: 'Alta',
            medium: 'Media',
            low: 'Baja',
        };

        return labels[priority] || 'Sin prioridad';
    };

    const getStatusLabel = (status) => {
        const labels = {
            pending: 'Pendiente',
            completed: 'Completada',
        };

        return labels[status] || 'Desconocido';
    };

    onMounted(() => {
        loadDashboard();
    });
</script>


<template>
    <div class="space-y-8">

        <!-- BIENVENIDA -->
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">
                    ¡Hola, Brayan! 👋
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Aquí tienes un resumen de tus actividades.
                </p>
            </div>

            <router-link
                to="/tasks"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700"
            >
                <Plus :size="18" />
                Nueva tarea
            </router-link>
        </div>

        <!-- ERROR -->
        <div
            v-if="error"
            class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700"
        >
            {{ error }}

            <button
                @click="loadDashboard"
                class="ml-2 font-semibold underline"
            >
                Reintentar
            </button>
        </div>

        <!-- ESTADÍSTICAS -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

            <div
                v-for="item in statistics"
                :key="item.title"
                class="rounded-xl border border-slate-100 bg-white p-5 shadow-sm"
            >
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">
                        {{ item.title }}
                    </p>

                    <div :class="['rounded-lg p-3', item.color]">
                        <component :is="item.icon" :size="21" />
                    </div>
                </div>

                <h2 class="mt-4 text-3xl font-bold text-slate-800">
                    {{ loading ? '...' : item.value }}
                </h2>

                <p class="mt-2 text-xs text-slate-400">
                    Resumen de actividades
                </p>
            </div>

        </div>

        <!-- TAREAS RECIENTES -->
        <div class="overflow-hidden rounded-xl border border-slate-100 bg-white shadow-sm">

            <div class="flex items-center justify-between border-b border-slate-100 p-5">
                <div>
                    <h2 class="font-bold text-slate-800">
                        Tareas recientes
                    </h2>

                    <p class="mt-1 text-xs text-slate-400">
                        Consulta tus últimas actividades.
                    </p>
                </div>

                <router-link
                    to="/tasks"
                    class="flex items-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-700"
                >
                    Ver todas
                    <ArrowRight :size="16" />
                </router-link>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Tarea</th>
                            <th class="px-6 py-4 font-semibold">Prioridad</th>
                            <th class="px-6 py-4 font-semibold">Estado</th>
                            <th class="px-6 py-4 font-semibold">Fecha límite</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        <!-- CARGANDO -->
                        <tr v-if="loading">
                            <td colspan="4" class="px-6 py-10 text-center text-slate-500">
                                Cargando tareas...
                            </td>
                        </tr>

                        <!-- SIN RESULTADOS -->
                        <tr v-else-if="tasks.length === 0">
                            <td colspan="4" class="px-6 py-10 text-center text-slate-500">
                                No hay tareas registradas.
                            </td>
                        </tr>

                        <!-- LISTADO -->
                        <tr
                            v-for="task in tasks"
                            :key="task.id"
                            class="transition hover:bg-slate-50"
                        >
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-700">
                                    {{ task.title }}
                                </p>

                                <p class="mt-1 max-w-sm truncate text-xs text-slate-400">
                                    {{ task.description || 'Sin descripción' }}
                                </p>
                            </td>

                            <!-- PRIORIDAD -->
                            <td class="px-6 py-4">
                                <span
                                    :class="{
                                        'bg-red-100 text-red-600': task.priority === 'high',
                                        'bg-amber-100 text-amber-600': task.priority === 'medium',
                                        'bg-green-100 text-green-600': task.priority === 'low',
                                    }"
                                    class="rounded-full px-3 py-1 text-xs font-semibold"
                                >
                                    {{ getPriorityLabel(task.priority) }}
                                </span>
                            </td>

                            <!-- ESTADO -->
                            <td class="px-6 py-4">
                                <span
                                    :class="{
                                        'bg-green-100 text-green-600': task.status === 'completed',
                                        'bg-amber-100 text-amber-600': task.status === 'pending',
                                    }"
                                    class="rounded-full px-3 py-1 text-xs font-semibold"
                                >
                                    {{ getStatusLabel(task.status) }}
                                </span>
                            </td>

                            <!-- FECHA -->
                            <td class="whitespace-nowrap px-6 py-4 text-xs text-slate-500">
                                {{ formatDate(task.due_date) }}
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>

    </div>
</template>
