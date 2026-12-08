
import { createRouter, createWebHistory } from 'vue-router';

import DashboardView from '../views/DashboardView.vue';
import TasksView from '../views/TasksView.vue';
import LoginView from '../views/LoginView.vue';
import RegisterView from '../views/RegisterView.vue';

import session from '../services/session';

const routes = [
    {
        path: '/login',
        name: 'login',
        component: LoginView,
        meta: { guest: true },
    },
    {
        path: '/register',
        name: 'register',
        component: RegisterView,
        meta: { guest: true },
    },
    {
        path: '/',
        name: 'dashboard',
        component: DashboardView,
        meta: { requiresAuth: true },
    },
    {
        path: '/tasks',
        name: 'tasks',
        component: TasksView,
        meta: { requiresAuth: true },
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

router.beforeEach(async (to) => {
    if (!session.initialized.value) {
        await session.check();
    }

    const isAuthenticated = !!session.user.value;

    if (to.meta.requiresAuth && !isAuthenticated) {
        return { name: 'login' };
    }

    if (to.meta.guest && isAuthenticated) {
        return { name: 'dashboard' };
    }

    return true;
});

export default router;
