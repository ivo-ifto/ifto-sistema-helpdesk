<template>
  <span :class="['inline-flex items-center px-2 py-0.5 rounded text-xs font-medium', variantClass]">{{ label }}</span>
</template>

<script setup>
import { computed } from 'vue'
import translateStatus from '@/utils/statusTranslator'

const props = defineProps({
  status: { type: String, required: true },
  variant: { type: String, default: 'neutral' }
})

const label = computed(() => translateStatus(props.status))

const variantClass = computed(() => {
  switch (props.variant) {
    case 'success': return 'bg-green-100 text-green-800'
    case 'warning': return 'bg-yellow-100 text-yellow-800'
    case 'danger': return 'bg-red-100 text-red-800'
    default: return 'bg-slate-100 text-slate-800'
  }
})
</script>
