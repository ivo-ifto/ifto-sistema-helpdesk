<template>
  <div class="bg-white p-4 rounded-md shadow-sm">
    <form @submit.prevent="apply">
      <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
        <select v-model="local.status" class="border rounded px-2 py-1">
          <option value="">Todos os status</option>
          <option>aberto</option>
          <option>pendente</option>
          <option>resolvido</option>
          <option>fechado</option>
        </select>

        <select v-model="local.priority" class="border rounded px-2 py-1">
          <option value="">Todas as prioridades</option>
          <option>alta</option>
          <option>media</option>
          <option>baixa</option>
        </select>

        <input type="date" v-model="local.from" class="border rounded px-2 py-1" />
        <input type="date" v-model="local.to" class="border rounded px-2 py-1" />

      </div>

      <div class="mt-3 flex space-x-2">
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md">Aplicar</button>
        <button type="button" @click="reset" class="px-4 py-2 border rounded-md">Limpar</button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { reactive } from 'vue'
const emits = defineEmits(['apply'])
const local = reactive({ status: '', priority: '', from: '', to: '' })

function apply() {
  emits('apply', { ...local })
}

function reset() {
  local.status = ''
  local.priority = ''
  local.from = ''
  local.to = ''
  emits('apply', { ...local })
}
</script>