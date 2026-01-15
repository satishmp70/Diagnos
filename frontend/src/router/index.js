import { createRouter, createWebHistory } from 'vue-router';
import { useAppStore } from '../stores/app';

const routes = [
    {
        path: '/',
        name: 'root',
        component: () => import('../views/Booting.vue'), // Placeholder
    },
    // Central Routes
    {
        path: '/super/login',
        name: 'super-login',
        component: () => import('../views/Central/Login.vue'),
        meta: { context: 'central' }
    },
    {
        path: '/super/dashboard',
        name: 'super-dashboard',
        component: () => import('../views/Central/Dashboard.vue'),
        meta: { context: 'central', requiresAuth: true }
    },
    // Tenant Routes
    {
        path: '/login',
        name: 'tenant-login',
        component: () => import('../views/Tenant/Login.vue'),
        meta: { context: 'tenant' }
    },
    {
        path: '/dashboard',
        name: 'tenant-dashboard',
        component: () => import('../views/Tenant/Dashboard.vue'),
        meta: { context: 'tenant', requiresAuth: true }
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

router.beforeEach(async (to, from, next) => {
    const store = useAppStore();

    // 1. Ensure App is Booted
    if (!store.isBooted) {
        try {
            const redirectPath = await store.boot();
            // If we are at root, redirect to context login
            if (to.path === '/') {
                return next(redirectPath);
            }
        } catch (e) {
            console.error('Failed to boot');
            return next(); // Stay on boot/error page
        }
    }

    // 2. Context Guard (Prevent Tenant accessing Super routes and vice versa)
    if (to.meta.context && to.meta.context !== store.context) {
        // Redirect to appropriate context root
        if (store.context === 'central') return next('/super/login');
        if (store.context === 'tenant') return next('/login');
    }

    // 3. Auth Guard
    if (to.meta.requiresAuth && !store.token) {
        if (store.context === 'central') return next('/super/login');
        return next('/login');
    }

    next();
});

export default router;
