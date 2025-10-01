<template>
  <div class="p-8">
    <h1 class="text-3xl font-bold mb-6">{{ t('settings.title') }}</h1>
    <div class="glass rounded-lg p-6">
      <p>Paramètres - En développement</p>
    </div>
  </div>
</template>

<script setup>
import { useI18n } from 'vue-i18n';
const { t } = useI18n();
</script>
