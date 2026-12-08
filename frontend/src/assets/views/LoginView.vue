<script setup>
    import { ref } from 'vue';
    import { useRouter } from 'vue-router';
    import { ListTodo, Mail, Lock, Loader2 } from 'lucide-vue-next';
    import session from '../services/session';
    
    import auth from '../services/auth';
    import alerts from '../services/alerts';
    
    const router = useRouter();
    
    const form = ref({
        email: '',
        password: '',
    });
    
    const loading = ref(false);
    
    const handleLogin = async () => {
        if (!form.value.email || !form.value.password) {
            alerts.error('Completa todos los campos.');
            return;
        }
    
        loading.value = true;
    
        try {
            const response = await auth.login(form.value);
    
            session.setUser(response.data.user);
    
            await alerts.success('¡Bienvenido a TaskManager!');
    
            router.push('/');
        } catch (error) {
            const message =
                error.response?.data?.message ||
                'No fue posible iniciar sesión. Verifica tus credenciales.';
    
            alerts.error(message);
        } finally {
            loading.value = false;
        }
    };
</script>

<template>
    <div class="min-h-screen flex items-center justify-center bg-slate-100 px-4">
        <div class="w-full max-w-md">

            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-blue-600 text-white mb-4 shadow-lg shadow-blue-200">
                    <ListTodo :size="32" />
                </div>

                <h1 class="text-3xl font-bold text-slate-800">
                    TaskManager
                </h1>

                <p class="text-slate-500 mt-2">
                    Inicia sesión para administrar tus tareas
                </p>
            </div>

            <!-- Formulario -->
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 p-8 border border-slate-200">

                <h2 class="text-xl font-semibold text-slate-800 mb-6">
                    Iniciar sesión
                </h2>

                <form @submit.prevent="handleLogin" class="space-y-5">

                    <!-- Correo -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Correo electrónico
                        </label>

                        <div class="relative">
                            <Mail class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" :size="19" />

                            <input
                                v-model="form.email"
                                type="email"
                                placeholder="correo@ejemplo.com"
                                autocomplete="email"
                                class="w-full pl-11 pr-4 py-3 border border-slate-300 rounded-xl outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                            />
                        </div>
                    </div>

                    <!-- Contraseña -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Contraseña
                        </label>

                        <div class="relative">
                            <Lock class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" :size="19" />

                            <input
                                v-model="form.password"
                                type="password"
                                placeholder="Ingresa tu contraseña"
                                autocomplete="current-password"
                                class="w-full pl-11 pr-4 py-3 border border-slate-300 rounded-xl outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                            />
                        </div>
                    </div>

                    <!-- Botón -->
                    <button
                        type="submit"
                        :disabled="loading"
                        class="w-full flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 disabled:bg-blue-400 text-white font-semibold py-3 rounded-xl transition shadow-lg shadow-blue-200"
                    >
                        <Loader2 v-if="loading" class="animate-spin" :size="20" />

                        {{ loading ? 'Iniciando sesión...' : 'Iniciar sesión' }}
                    </button>

                </form>

                <div class="mt-6 text-center text-sm text-slate-500">
                    ¿No tienes una cuenta?

                    <router-link
                        to="/register"
                        class="text-blue-600 font-semibold hover:text-blue-700"
                    >
                        Regístrate
                    </router-link>
                </div>

            </div>

            <p class="text-center text-xs text-slate-400 mt-6">
                © 2026 TaskManager. Todos los derechos reservados.
            </p>

        </div>
    </div>
</template>
