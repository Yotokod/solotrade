import { createRouter, createWebHistory } from 'vue-router';

// Public pages
import Home from '@/pages/Home.vue';
import Login from '@/pages/auth/Login.vue';
import Register from '@/pages/auth/Register.vue';

// Dashboard pages
import Dashboard from '@/pages/dashboard/Index.vue';
import Products from '@/pages/dashboard/products/Index.vue';
import ProductCreate from '@/pages/dashboard/products/Create.vue';
import ProductEdit from '@/pages/dashboard/products/Edit.vue';
import Orders from '@/pages/dashboard/orders/Index.vue';
import OrderDetail from '@/pages/dashboard/orders/Detail.vue';
import Stock from '@/pages/dashboard/stock/Index.vue';
import Warehouses from '@/pages/dashboard/warehouses/Index.vue';
import Finances from '@/pages/dashboard/finances/Index.vue';
import Settings from '@/pages/dashboard/settings/Index.vue';

const routes = [
  {
    path: '/',
    name: 'home',
    component: Home,
    meta: { public: true }
  },
  {
    path: '/login',
    name: 'login',
    component: Login,
    meta: { public: true }
  },
  {
    path: '/register',
    name: 'register',
    component: Register,
    meta: { public: true }
  },
  {
    path: '/dashboard',
    name: 'dashboard',
    component: Dashboard,
    meta: { requiresAuth: true }
  },
  {
    path: '/dashboard/products',
    name: 'products',
    component: Products,
    meta: { requiresAuth: true }
  },
  {
    path: '/dashboard/products/create',
    name: 'products.create',
    component: ProductCreate,
    meta: { requiresAuth: true }
  },
  {
    path: '/dashboard/products/:id/edit',
    name: 'products.edit',
    component: ProductEdit,
    meta: { requiresAuth: true }
  },
  {
    path: '/dashboard/orders',
    name: 'orders',
    component: Orders,
    meta: { requiresAuth: true }
  },
  {
    path: '/dashboard/orders/:id',
    name: 'orders.detail',
    component: OrderDetail,
    meta: { requiresAuth: true }
  },
  {
    path: '/dashboard/stock',
    name: 'stock',
    component: Stock,
    meta: { requiresAuth: true }
  },
  {
    path: '/dashboard/warehouses',
    name: 'warehouses',
    component: Warehouses,
    meta: { requiresAuth: true }
  },
  {
    path: '/dashboard/finances',
    name: 'finances',
    component: Finances,
    meta: { requiresAuth: true }
  },
  {
    path: '/dashboard/settings',
    name: 'settings',
    component: Settings,
    meta: { requiresAuth: true }
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

// Navigation guard
router.beforeEach((to, from, next) => {
  const isAuthenticated = !!localStorage.getItem('auth_token');
  
  if (to.meta.requiresAuth && !isAuthenticated) {
    next({ name: 'login' });
  } else if (to.meta.public && isAuthenticated && to.name === 'login') {
    next({ name: 'dashboard' });
  } else {
    next();
  }
});

export default router;
