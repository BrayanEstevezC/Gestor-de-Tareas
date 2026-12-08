
<script setup>
    import { ref } from 'vue';
    import session from '../services/session';
    import { useRouter } from 'vue-router';
    import {
        ListTodo,
        User,
        Mail,
        Lock,
        Loader2,
    } from 'lucide-vue-next';
    
    import auth from '../services/auth';
    import alerts from '../services/alerts';
    
    const router = useRouter();
    
    const form = ref({
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
    });
    
    const loading = ref(false);
    
    const handleRegister = async () => {
        if (
            !form.value.name ||
            !form.value.email ||
            !form.value.password ||
            !form.value.password_confirmation
        ) {
            alerts.error('Completa todos los campos.');
            return;
        }
    
        if (form.value.password !== form.value.password_confirmation) {
            alerts.error('Las contraseñas no coinciden.');
            return;
        }
    
        loading.value = true;
    
        try {
            const response = await auth.register(form.value);
    
            session.setUser(response.data.user);
            
            await alerts.success('¡Tu cuenta fue creada correctamente!');
            
            router.push('/');
        } catch (error) {
            const errors = error.response?.data?.errors;
    
            if (errors) {
                const firstError = Object.values(errors)[0][0];
                alerts.error(firstError);
            } else {
                alerts.error(
                    error.response?.data?.message ||
                    'No fue posible crear tu cuenta.'
                );
            }
        } finally {
            loading.value = false;
        }
    };
</script>

<template>
    <div class="min-h-screen flex items-center justify-center bg-slate-100 px-4 py-10">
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
                    Crea tu cuenta y comienza a organizarte
                </p>
            </div>

            <!-- Formulario -->
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 p-8 border border-slate-200">

                <h2 class="text-xl font-semibold text-slate-800 mb-6">
                    Crear una cuenta
                </h2>

                <form @submit.prevent="handleRegister" class="space-y-5">

                    <!-- Nombre -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Nombre completo
                        </label>

                        <div class="relative">
                            <User class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" :size="19" />

                            <input
                                v-model="form.name"
                                type="text"
                                placeholder="Tu nombre"
                                autocomplete="name"
                                class="w-full pl-11 pr-4 py-3 border border-slate-300 rounded-xl outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                            />
                        </div>
                    </div>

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
                                placeholder="Mínimo 8 caracteres"
                                autocomplete="new-password"
                                class="w-full pl-11 pr-4 py-3 border border-slate-300 rounded-xl outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                            />
                        </div>
                    </div>

                    <!-- Confirmar contraseña -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Confirmar contraseña
                        </label>

                        <div class="relative">
                            <Lock class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" :size="19" />

                            <input
                                v-model="form.password_confirmation"
                                type="password"
                                placeholder="Repite tu contraseña"
                                autocomplete="new-password"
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

                        {{ loading ? 'Creando cuenta...' : 'Crear cuenta' }}
                    </button>

                </form>

                <div class="mt-6 text-center text-sm text-slate-500">
                    ¿Ya tienes una cuenta?

                    <router-link
                        to="/login"
                        class="text-blue-600 font-semibold hover:text-blue-700"
                    >
                        Inicia sesión
                    </router-link>
                </div>

            </div>

            <p class="text-center text-xs text-slate-400 mt-6">
                © 2026 TaskManager. Todos los derechos reservados.
            </p>

        </div>
    </div>
</template>
