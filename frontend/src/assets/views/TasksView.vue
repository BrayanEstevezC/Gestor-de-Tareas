
<script setup>
    import { ref, watch } from 'vue';
    import { useRoute } from 'vue-router';
    import alerts from '../services/alerts';

    import {
        Search,
        RefreshCw,
        ClipboardList,
        CalendarDays,
        AlertCircle,
        Pencil,
        Trash2
    } from 'lucide-vue-next';

    import api from '../services/api';

    const route = useRoute();
    

    const tasks = ref([]);
    const loading = ref(false);
    const error = ref('');

    

    const filters = ref({
        search: '',
        status: typeof route.query.status === 'string'
            ? route.query.status
            : '',
        priority: '',
    });

    

    const showModal = ref(false);
    const saving = ref(false);
    const formError = ref('');

    const isEditing = ref(false);
    const editingTaskId = ref(null);

    const newTask = ref({
        title: '',
        description: '',
        priority: 'medium',
        due_date: '',
        status: 'pending',
    });

    

    const fetchTasks = async () => {
        loading.value = true;
        error.value = '';

        try {
            const response = await api.get('/tasks', {
                params: {
                    search: filters.value.search || undefined,
                    status: filters.value.status || undefined,
                    priority: filters.value.priority || undefined,
                },
            });

            const result = response.data.data;

            tasks.value = Array.isArray(result)
                ? result
                : result?.data ?? [];

        } catch (err) {
            console.error('Error al consultar tareas:', err);

            error.value =
                err.response?.data?.message ||
                'No fue posible cargar las tareas. Verifica la conexión con Laravel.';

        } finally {
            loading.value = false;
        }
    };

    

    const clearFilters = () => {
        filters.value.search = '';
        filters.value.status = '';
        filters.value.priority = '';

        fetchTasks();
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

    

    const priorityClass = (priority) => {
        const classes = {
            high: 'bg-red-100 text-red-700',
            medium: 'bg-amber-100 text-amber-700',
            low: 'bg-green-100 text-green-700',
        };

        return classes[priority] || 'bg-gray-100 text-gray-600';
    };

    

    const statusClass = (status) => {
        return status === 'completed'
            ? 'bg-green-100 text-green-700'
            : 'bg-blue-100 text-blue-700';
    };

    

    const openCreateModal = () => {
        isEditing.value = false;
        editingTaskId.value = null;

        newTask.value = {
            title: '',
            description: '',
            priority: 'medium',
            due_date: '',
            status: 'pending',
        };

        formError.value = '';
        showModal.value = true;
    };

    
    const openEditModal = (task) => {
        isEditing.value = true;
        editingTaskId.value = task.id;

        newTask.value = {
            title: task.title || '',
            description: task.description || '',
            priority: task.priority || 'medium',
            due_date: task.due_date
                ? String(task.due_date).substring(0, 10)
                : '',
            status: task.status || 'pending',
        };

        formError.value = '';
        showModal.value = true;
    };


    const closeModal = () => {
        if (saving.value) return;

        showModal.value = false;
        formError.value = '';
    };


    
    const createTask = async () => {
    saving.value = true;
    formError.value = '';

    const wasEditing = isEditing.value;

    try {
        if (wasEditing) {
            await api.put(
                `/tasks/${editingTaskId.value}`,
                newTask.value
            );
        } else {
            await api.post('/tasks', newTask.value);
        }

        showModal.value = false;

        await fetchTasks();

        alerts.success(
            wasEditing
                ? 'La tarea se actualizó correctamente.'
                : 'La tarea se creó correctamente.'
        );

    } catch (err) {
        console.error('Error al guardar tarea:', err);

        const validationErrors = err.response?.data?.errors;

        if (validationErrors) {
            formError.value = Object.values(validationErrors)
                .flat()
                .join(' ');
        } else {
            alerts.error(
                err.response?.data?.message ||
                'No fue posible guardar la tarea.'
            );
        }

    } finally {
        saving.value = false;
    }
    };



    const deleteTask = async (task) => {
        const result = await alerts.confirm(
            `¿Deseas eliminar la tarea "${task.title}"? Esta acción no se puede deshacer.`
        );

        if (!result.isConfirmed) return;

        try {
            await api.delete(`/tasks/${task.id}`);

            await fetchTasks();

            alerts.success('La tarea se eliminó correctamente.');

        } catch (err) {
            console.error('Error al eliminar tarea:', err);

            alerts.error(
                err.response?.data?.message ||
                'No fue posible eliminar la tarea.'
            );
        }
    };



    watch(
        () => route.query.status,
        (status) => {
            filters.value.status =
                typeof status === 'string' ? status : '';

            fetchTasks();
        },
        { immediate: true }
    );

</script>


<template>
    <div class="space-y-6">

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">
                    Gestión de tareas
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Administra y organiza todas tus actividades.
                </p>
            </div>

            <button
                @click="openCreateModal"
                type="button"
                class="flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700"
            >
                <ClipboardList :size="18" />
                Nueva tarea
            </button>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">

                <div class="relative">
                    <Search
                        :size="18"
                        class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"
                    />

                    <input
                        v-model="filters.search"
                        @keyup.enter="fetchTasks"
                        type="text"
                        placeholder="Buscar tareas..."
                        class="w-full rounded-lg border border-slate-200 py-2.5 pl-10 pr-3 text-sm outline-none focus:border-blue-500"
                    />
                </div>

                <select
                    v-model="filters.status"
                    class="rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-blue-500"
                >
                    <option value="">Todos los estados</option>
                    <option value="pending">Pendientes</option>
                    <option value="completed">Completadas</option>
                </select>

                <select
                    v-model="filters.priority"
                    class="rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-blue-500"
                >
                    <option value="">Todas las prioridades</option>
                    <option value="high">Alta</option>
                    <option value="medium">Media</option>
                    <option value="low">Baja</option>
                </select>

                <div class="flex gap-2">
                    <button
                        @click="fetchTasks"
                        type="button"
                        class="flex flex-1 items-center justify-center gap-2 rounded-lg bg-blue-600 px-3 py-2.5 text-sm font-semibold text-white hover:bg-blue-700"
                    >
                        <Search :size="17" />
                        Buscar
                    </button>

                    <button
                        @click="clearFilters"
                        type="button"
                        title="Limpiar filtros"
                        class="rounded-lg border border-slate-200 px-3 text-slate-500 hover:bg-slate-50"
                    >
                        <RefreshCw :size="17" />
                    </button>
                </div>

            </div>
        </div>

        <div
            v-if="error"
            class="flex items-center gap-3 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700"
        >
            <AlertCircle :size="20" />
            {{ error }}
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="font-semibold text-slate-800">
                    Listado de tareas
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-4">Tarea</th>
                            <th class="px-5 py-4">Prioridad</th>
                            <th class="px-5 py-4">Estado</th>
                            <th class="px-5 py-4">Fecha límite</th>
                            <th class="px-5 py-4 text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        <tr v-if="loading">
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                Cargando tareas...
                            </td>
                        </tr>

                        <tr v-else-if="tasks.length === 0">
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                No se encontraron tareas.
                            </td>
                        </tr>

                        <tr
                            v-for="task in tasks"
                            :key="task.id"
                            class="transition hover:bg-slate-50"
                        >
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ task.title }}
                                </p>

                                <p class="mt-1 max-w-sm truncate text-xs text-slate-500">
                                    {{ task.description || 'Sin descripción' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <span
                                    :class="priorityClass(task.priority)"
                                    class="rounded-full px-3 py-1 text-xs font-semibold"
                                >
                                    {{
                                        task.priority === 'high' ? 'Alta' :
                                        task.priority === 'medium' ? 'Media' : 'Baja'
                                    }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <span
                                    :class="statusClass(task.status)"
                                    class="rounded-full px-3 py-1 text-xs font-semibold"
                                >
                                    {{ task.status === 'completed' ? 'Completada' : 'Pendiente' }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-slate-500">
                                <span class="flex items-center gap-2">
                                    <CalendarDays :size="16" />
                                    {{ formatDate(task.due_date) }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-center">
                                    <button
                                        @click="openEditModal(task)" type="button"
                                        title="Editar tarea"
                                        class="rounded-lg p-2 text-blue-600 transition hover:bg-blue-50">
                                        <Pencil :size="18" />
                                    </button>

                                    <button
                                        @click="deleteTask(task)"
                                        type="button"
                                        title="Eliminar tarea"
                                        class="rounded-lg p-2 text-red-600 transition hover:bg-red-50"
                                    >
                                        <Trash2 :size="18" />
                                    </button>

                                </div>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>

        <!-- MODAL CREAR / EDITAR -->
        <div
            v-if="showModal"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
            @click.self="closeModal"
        >
            <div class="w-full max-w-lg rounded-xl bg-white p-6 shadow-xl">

                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-slate-800">
                            {{ isEditing ? 'Editar tarea' : 'Nueva tarea' }}
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            {{
                                isEditing
                                    ? 'Modifica la información de la tarea.'
                                    : 'Completa los datos de la nueva tarea.'
                            }}
                        </p>
                    </div>

                    <button
                        @click="closeModal"
                        type="button"
                        class="text-xl text-slate-400 hover:text-slate-700"
                    >
                        &times;
                    </button>
                </div>

                <form @submit.prevent="createTask" class="space-y-4">

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">
                            Título *
                        </label>

                        <input
                            v-model="newTask.title"
                            type="text"
                            required
                            maxlength="150"
                            placeholder="Ej. Terminar reporte"
                            class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-blue-500"
                        />
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">
                            Descripción
                        </label>

                        <textarea
                            v-model="newTask.description"
                            rows="3"
                            placeholder="Describe la tarea..."
                            class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-blue-500"
                        ></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">

                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">
                                Prioridad
                            </label>

                            <select
                                v-model="newTask.priority"
                                class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-blue-500"
                            >
                                <option value="low">Baja</option>
                                <option value="medium">Media</option>
                                <option value="high">Alta</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">
                                Fecha límite
                            </label>

                            <input
                                v-model="newTask.due_date"
                                type="date"
                                class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-blue-500"
                            />
                        </div>

                    </div>

                    <div v-if="isEditing">
                        <label class="mb-1 block text-sm font-medium text-slate-700">
                            Estado
                        </label>

                        <select
                            v-model="newTask.status"
                            class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-blue-500"
                        >
                            <option value="pending">Pendiente</option>
                            <option value="completed">Completada</option>
                        </select>
                    </div>

                    <p
                        v-if="formError"
                        class="rounded-lg bg-red-50 p-3 text-sm text-red-600"
                    >
                        {{ formError }}
                    </p>

                    <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">

                        <button
                            @click="closeModal"
                            type="button"
                            :disabled="saving"
                            class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 disabled:opacity-50"
                        >
                            Cancelar
                        </button>

                        <button
                            type="submit"
                            :disabled="saving"
                            class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 disabled:opacity-50"
                        >
                            {{
                                saving
                                    ? 'Guardando...'
                                    : (isEditing ? 'Guardar cambios' : 'Crear tarea')
                            }}
                        </button>

                    </div>

                </form>
            </div>
        </div>

    </div>
</template>
