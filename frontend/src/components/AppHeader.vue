
<script setup>
import { Search, Bell } from 'lucide-vue-next';
import { ref } from 'vue';

const searchQuery = ref('');

const emit = defineEmits(['search']);

const handleSearch = () => {
    emit('search', searchQuery.value);
};
</script>

<template>
    <header class="flex min-h-[100px] items-center justify-between border-b border-slate-100 bg-white px-8">

        <div>
            <h2 class="text-xl font-bold text-slate-800">
                Panel de control
            </h2>

            <p class="mt-1 text-sm text-slate-400">
                Administra y organiza tus actividades.
            </p>
        </div>

        <div class="flex items-center gap-4">

            <div class="flex items-center gap-3 rounded-lg bg-slate-50 px-4 py-3">
                <Search :size="18" class="text-slate-400" />

                <input
                    v-model="searchQuery"
                    @keyup.enter="handleSearch"
                    type="text"
                    placeholder="Buscar tareas..."
                    class="w-44 bg-transparent text-sm text-slate-700 outline-none placeholder:text-slate-400"
                />
            </div>

            <button
                type="button"
                class="grid h-11 w-11 place-items-center rounded-lg bg-slate-50 text-slate-500 transition hover:bg-slate-100"
            >
                <Bell :size="20" />
            </button>

            <div class="grid h-11 w-11 place-items-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                BE
            </div>

        </div>
    </header>
</template>
