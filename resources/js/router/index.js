import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '../stores/auth';

// Import components
import Home from '../components/pages/Home.vue';
import Products from '../components/pages/Products.vue';
import ProductDetail from '../components/pages/ProductDetail.vue';
import Cart from '../components/pages/Cart.vue';
import Checkout from '../components/pages/Checkout.vue';
import Orders from '../components/pages/Orders.vue';
import Login from '../components/auth/Login.vue';
import Register from '../components/auth/Register.vue';
import Dashboard from '../components/admin/Dashboard.vue';
import AdminProducts from '../components/admin/Products.vue';
import AdminCategories from '../components/admin/Categories.vue';
import AdminCustomers from '../components/admin/Customers.vue';
import AdminOrders from '../components/admin/Orders.vue';

const routes = [
    {
        path: '/',
        name: 'home',
        component: Home,
    },
    {
        path: '/products',
        name: 'products',
        component: Products,
    },
    {
        path: '/products/:id',
        name: 'product-detail',
        component: ProductDetail,
        props: true,
    },
    {
        path: '/login',
        name: 'login',
        component: Login,
        meta: { guest: true },
    },
    {
        path: '/register',
        name: 'register',
        component: Register,
        meta: { guest: true },
    },
    {
        path: '/cart',
        name: 'cart',
        component: Cart,
        meta: { requiresAuth: true },
    },
    {
        path: '/checkout',
        name: 'checkout',
        component: Checkout,
        meta: { requiresAuth: true },
    },
    {
        path: '/orders',
        name: 'orders',
        component: Orders,
        meta: { requiresAuth: true },
    },
    {
        path: '/admin',
        name: 'admin',
        redirect: '/admin/dashboard',
        meta: { requiresAuth: true, requiresAdmin: true },
    },
    {
        path: '/admin/dashboard',
        name: 'admin-dashboard',
        component: Dashboard,
        meta: { requiresAuth: true, requiresAdmin: true },
    },
    {
        path: '/admin/products',
        name: 'admin-products',
        component: AdminProducts,
        meta: { requiresAuth: true, requiresAdmin: true },
    },
    {
        path: '/admin/categories',
        name: 'admin-categories',
        component: AdminCategories,
        meta: { requiresAuth: true, requiresAdmin: true },
    },
    {
        path: '/admin/customers',
        name: 'admin-customers',
        component: AdminCustomers,
        meta: { requiresAuth: true, requiresAdmin: true },
    },
    {
        path: '/admin/orders',
        name: 'admin-orders',
        component: AdminOrders,
        meta: { requiresAuth: true, requiresAdmin: true },
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

// Navigation guards
router.beforeEach((to, from, next) => {
    const authStore = useAuthStore();
    
    if (to.meta.requiresAuth && !authStore.isAuthenticated) {
        next({ name: 'login' });
    } else if (to.meta.guest && authStore.isAuthenticated) {
        next({ name: 'home' });
    } else if (to.meta.requiresAdmin && !authStore.isAdmin) {
        next({ name: 'home' });
    } else {
        next();
    }
});

export default router;