<template>
  <div class="p-8">
    <h1 class="text-3xl font-bold mb-6">{{ t('products.title') }}</h1>
    <div class="glass rounded-lg p-6">
      <p>Liste des produits - En développement</p>
      <router-link to="/dashboard/products/create" class="mt-4 inline-block px-4 py-2 bg-blue-600 text-white rounded-lg">
        {{ t('products.create') }}
      </router-link>
    </div>
  </div>
</template>

<script setup>
import { useI18n } from 'vue-i18n';
const { t } = useI18n();
</script>
