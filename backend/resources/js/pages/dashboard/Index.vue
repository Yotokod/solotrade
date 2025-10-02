<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center">
            <div class="flex-shrink-0 flex items-center">
              <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                <span class="text-white font-bold text-xl">S</span>
              </div>
              <span class="ml-2 text-xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                SoloTrade
              </span>
            </div>
          </div>
          <div class="flex items-center space-x-4">
            <button @click="logout" class="text-gray-700 hover:text-blue-600">
              {{ t('auth.logout') }}
            </button>
          </div>
        </div>
      </div>
    </nav>

    <div class="flex">
      <!-- Sidebar -->
      <aside class="w-64 bg-white h-screen shadow-lg">
        <nav class="mt-5 px-2">
          <router-link
            v-for="item in navigation"
            :key="item.name"
            :to="item.href"
            class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg hover:bg-gray-50 text-gray-700 hover:text-blue-600 mb-1"
          >
            <span>{{ item.name }}</span>
          </router-link>
        </nav>
      </aside>

      <!-- Main content -->
      <main class="flex-1 p-8">
        <div class="max-w-7xl mx-auto">
          <h1 class="text-3xl font-bold text-gray-900 mb-8">
            {{ t('dashboard.title') }}
          </h1>

          <!-- Stats Grid -->
          <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
            <div
              v-for="(stat, index) in stats"
              :key="index"
              class="glass rounded-lg p-6 hover:shadow-lg transition-shadow"
            >
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm text-gray-600">{{ stat.name }}</p>
                  <p class="mt-2 text-3xl font-bold text-gray-900">{{ stat.value }}</p>
                </div>
                <div :class="`w-12 h-12 bg-gradient-to-br ${stat.color} rounded-lg flex items-center justify-center`">
                  <span class="text-white text-xl">{{ stat.icon }}</span>
                </div>
              </div>
              <div class="mt-4">
                <span :class="`text-sm ${stat.change >= 0 ? 'text-green-600' : 'text-red-600'}`">
                  {{ stat.change >= 0 ? '+' : '' }}{{ stat.change }}%
                </span>
                <span class="text-sm text-gray-500 ml-2">vs mois dernier</span>
              </div>
            </div>
          </div>

          <!-- Charts placeholder -->
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="glass rounded-lg p-6">
              <h3 class="text-lg font-semibold text-gray-900 mb-4">Ventes par jour</h3>
              <div class="h-64 flex items-center justify-center text-gray-400">
                [Graphique des ventes]
              </div>
            </div>

            <div class="glass rounded-lg p-6">
              <h3 class="text-lg font-semibold text-gray-900 mb-4">Produits populaires</h3>
              <div class="h-64 flex items-center justify-center text-gray-400">
                [Top 5 produits]
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();
const router = useRouter();

const navigation = ref([
  { name: t('dashboard.title'), href: '/dashboard' },
  { name: t('products.title'), href: '/dashboard/products' },
  { name: t('orders.title'), href: '/dashboard/orders' },
  { name: t('stock.title'), href: '/dashboard/stock' },
  { name: t('stock.warehouses'), href: '/dashboard/warehouses' },
  { name: t('finances.title'), href: '/dashboard/finances' },
  { name: t('settings.title'), href: '/dashboard/settings' },
]);

const stats = ref([
  { name: t('dashboard.stats.total_sales'), value: '€45,231', change: 12.5, icon: '💰', color: 'from-blue-500 to-blue-600' },
  { name: t('dashboard.stats.total_orders'), value: '1,234', change: 8.3, icon: '📦', color: 'from-purple-500 to-purple-600' },
  { name: t('dashboard.stats.total_products'), value: '567', change: 3.2, icon: '🏷️', color: 'from-pink-500 to-pink-600' },
  { name: t('dashboard.stats.low_stock'), value: '23', change: -5.1, icon: '⚠️', color: 'from-red-500 to-red-600' },
]);

const logout = () => {
  localStorage.removeItem('auth_token');
  localStorage.removeItem('user');
  router.push('/login');
};
</script>
