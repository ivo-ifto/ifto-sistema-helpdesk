<template>
  <div class="min-h-screen flex flex-col bg-slate-50">
    <AuthHeader />
    <div class="flex-1 flex items-center justify-center">
      <div class="w-full max-w-md px-4">
        <slot />
      </div>
    </div>
    <footer class="text-center py-6 text-sm text-slate-500">
      © IFTO — Sistema de Helpdesk
    </footer>
  </div>
</template>

<script setup>
import AuthHeader from '../partials/AuthHeader.vue'
</script>

<style scoped>
/* layout styles are handled by Tailwind utilities */
</style>
