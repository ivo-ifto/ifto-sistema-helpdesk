<template>
  <div class="min-h-screen bg-slate-50 text-slate-800 p-6">
    <div class="max-w-7xl mx-auto">
      <header class="flex justify-between items-center mb-6">
        <div>
          <h1 class="text-2xl font-bold">Relatórios de Chamados</h1>
          <p class="text-sm text-slate-600">Gere relatórios em PDF dos chamados filtrados.</p>
        </div>
        <div class="space-x-2">
          <button @click="exportPdf" class="px-4 py-2 bg-indigo-600 text-white rounded-md">Exportar PDF</button>
          <router-link to="/tickets" class="px-4 py-2 border rounded-md">Voltar</router-link>
        </div>
      </header>

      <report-filters @apply="onApplyFilters" />

      <div class="bg-white rounded-xl shadow-md overflow-hidden mt-4">
        <!-- area capturada para PDF -->
        <div class="p-6" ref="reportArea">
          <!-- Cabeçalho do relatório -->
          <div class="text-center mb-6">
            <div class="text-sm font-semibold">INSTITUTO FEDERAL DE TECNOLOGIA DO TOCANTINS - IFTO</div>
            <div class="text-lg font-bold mt-1">RELATÓRIO DE CHAMADOS</div>
            <div class="text-xs text-slate-500 mt-1">Gerado em: {{ generatedAt }}</div>
          </div>

          <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
              <tr>
                <th class="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Protocolo</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Assunto</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Categoria</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Status</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Prioridade</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Data</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
              <tr v-for="t in filtered" :key="t.id">
                <td class="px-4 py-3 text-sm font-medium text-indigo-600">{{ t.protocol }}</td>
                <td class="px-4 py-3 text-sm">{{ t.title }}</td>
                <td class="px-4 py-3 text-sm capitalize">{{ t.category }} / {{ t.campus }}</td>
                <td class="px-4 py-3 text-sm">{{ t.status }}</td>
                <td class="px-4 py-3 text-sm">{{ t.priority }}</td>
                <td class="px-4 py-3 text-sm">{{ new Date(t.created_at).toLocaleDateString('pt-BR') }}</td>
              </tr>
              <tr v-if="filtered.length === 0">
                <td colspan="6" class="p-6 text-center text-sm text-slate-500">Nenhum chamado encontrado para os filtros.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>
<script setup>
import { ref, onMounted, computed } from 'vue'
import { useStore } from 'vuex'
import { useRouter } from 'vue-router'
import reportService from '@/services/reportService'
import ReportFilters from '@/components/reports/ReportFilters.vue'
import { exportElementToPdfSanitized } from '@/utils/pdfGenerator'

const store = useStore()
const router = useRouter()
const tickets = ref([])
const filters = ref({})
const reportArea = ref(null)

// data para exibir no cabeçalho / PDF
const generatedAt = new Date().toLocaleString('pt-BR')

async function loadTickets() {
  if (!store.state.token) {
    router.push('/login')
    return
  }
  try {
    const all = await reportService.fetchTickets(store.state.token)
    tickets.value = all
  } catch (e) {
    console.error(e)
  }
}

function onApplyFilters(f) {
  filters.value = f
}

const filtered = computed(() => {
  let list = tickets.value.slice()
  if (filters.value.status) {
    list = list.filter(t => t.status.toLowerCase() === filters.value.status.toLowerCase())
  }
  if (filters.value.priority) {
    list = list.filter(t => t.priority.toLowerCase() === filters.value.priority.toLowerCase())
  }
  if (filters.value.from) {
    const from = new Date(filters.value.from)
    list = list.filter(t => new Date(t.created_at) >= from)
  }
  if (filters.value.to) {
    const to = new Date(filters.value.to)
    list = list.filter(t => new Date(t.created_at) <= to)
  }
  return list
})

function exportPdf() {
  if (!reportArea.value) return
  exportElementToPdfSanitized(reportArea.value, `relatorio-chamados-${new Date().toISOString().slice(0,10)}.pdf`)
}

onMounted(loadTickets)
</script>