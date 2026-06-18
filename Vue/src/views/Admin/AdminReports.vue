<template>
  <div class="min-h-screen bg-slate-50 text-slate-800 p-6">
    <div class="max-w-7xl mx-auto">
      <header class="flex justify-between items-center mb-6">
        <div>
          <h1 class="text-2xl font-bold">Painel Técnico — Relatórios e Gestão</h1>
          <p class="text-sm text-slate-600">Visualize, filtre, gere PDF e gerencie chamados e usuários.</p>
        </div>
        <div class="space-x-2">
          <button @click="exportPdf" class="px-4 py-2 bg-indigo-600 text-white rounded-md">Exportar PDF</button>
          <router-link to="/" class="px-4 py-2 border rounded-md">Voltar</router-link>
        </div>
      </header>

      <report-filters @apply="onApplyFilters" />

      <div ref="reportArea">

      <!-- Gerenciar Usuários -->
      <div class="bg-white rounded-xl shadow-md overflow-hidden mt-6 p-4">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-lg font-semibold">Gerenciar Usuários</h2>
          <div class="text-xs text-slate-500">Atribua/remova role <strong>tech</strong></div>
        </div>

        <table class="min-w-full divide-y divide-slate-200">
          <thead class="bg-slate-50">
            <tr>
              <th class="px-3 py-2 text-left text-xs font-medium text-slate-500 uppercase">Nome</th>
              <th class="px-3 py-2 text-left text-xs font-medium text-slate-500 uppercase">Email</th>
              <th class="px-3 py-2 text-left text-xs font-medium text-slate-500 uppercase">Role</th>
              <th class="px-3 py-2 text-left text-xs font-medium text-slate-500 uppercase">Ações</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-slate-200">
            <tr v-for="u in users" :key="u.id">
              <td class="px-3 py-2 text-sm">{{ u.name }}</td>
              <td class="px-3 py-2 text-sm">{{ u.email }}</td>
              <td class="px-3 py-2 text-sm">
                <select v-model="ensureUserRole(u.id).role" class="border rounded px-2 py-1 text-sm">
                  <option value="user">user</option>
                  <option value="tech">tech</option>
                </select>
              </td>
              <td class="px-3 py-2 text-sm space-x-2">
                <button @click="saveUserRole(u.id)" class="px-2 py-1 bg-indigo-600 text-white rounded text-xs">Salvar</button>
                <button @click="resetUserRole(u.id)" class="px-2 py-1 border rounded text-xs">Cancelar</button>
              </td>
            </tr>
            <tr v-if="users.length === 0">
              <td colspan="4" class="p-6 text-center text-sm text-slate-500">Nenhum usuário encontrado.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Gerenciar Chamados -->
      <div class="bg-white rounded-xl shadow-md overflow-hidden mt-6 p-4">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-lg font-semibold">Gerenciar Chamados</h2>
          <div class="text-xs text-slate-500">Altere status e atribua chamados a técnicos</div>
        </div>

        <table class="min-w-full divide-y divide-slate-200">
          <thead class="bg-slate-50">
            <tr>
              <th class="px-3 py-2 text-left text-xs font-medium text-slate-500 uppercase">ID</th>
              <th class="px-3 py-2 text-left text-xs font-medium text-slate-500 uppercase">Título</th>
              <th class="px-3 py-2 text-left text-xs font-medium text-slate-500 uppercase">Status</th>
              <th class="px-3 py-2 text-left text-xs font-medium text-slate-500 uppercase">Atribuído a</th>
              <th class="px-3 py-2 text-left text-xs font-medium text-slate-500 uppercase">Ações</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-slate-200">
            <tr v-for="t in tickets" :key="t.id">
              <td class="px-3 py-2 text-sm">{{ t.id }}</td>
              <td class="px-3 py-2 text-sm">{{ t.title || t.subject || '—' }}</td>
              <td class="px-3 py-2 text-sm">
             <select v-model="ensureEdit(t.id).status">
               <option v-for="o in STATUS_OPTIONS" :key="o.value" :value="o.value">{{ o.label }}</option>
             </select>

              </td>
              <td class="px-3 py-2 text-sm">
                <select v-model="ensureEdit(t.id).assigned_to" class="border rounded px-2 py-1 text-sm">
                  <option value="">Nenhum</option>
                  <option v-for="u in users.filter(x => x.role === 'tech')" :key="u.id" :value="u.id">{{ u.name }} ({{ u.email }})</option>
                </select>
              </td>
              <td class="px-3 py-2 text-sm space-x-2">
                <button @click="saveTicket(t.id)" class="px-2 py-1 bg-indigo-600 text-white rounded text-xs">Salvar</button>
                <button @click="resetEdit(t.id)" class="px-2 py-1 border rounded text-xs">Cancelar</button>
              </td>
            </tr>
            <tr v-if="tickets.length === 0">
              <td colspan="5" class="p-6 text-center text-sm text-slate-500">Nenhum chamado encontrado.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  </div>
</template>

<script setup>
import { ref, onMounted, reactive, computed } from 'vue'
import { useStore } from 'vuex'
import { useRouter } from 'vue-router'
import ReportFilters from '@/components/reports/ReportFilters.vue'
import adminService from '@/services/adminService'
import { exportElementToPdfSanitized } from '@/utils/pdfGenerator'
import { translateStatus, STATUS_OPTIONS } from '@/utils/statusTranslator'
import StatusBadge from '@/components/StatusBadge.vue'

const store = useStore()
const router = useRouter()
const tickets = ref([])
const users = ref([])
const filters = ref({})
const reportArea = ref(null)
const localEdits = reactive({}) // { [ticketId]: {status, priority, assigned_to} }

// novo: local copy para roles dos usuários
const localUserRoles = reactive({}) // { [userId]: { role } }

function ensureUserRole(id) {
  if (!localUserRoles[id]) {
    const u = users.value.find(x => x.id === id) || {}
    localUserRoles[id] = { role: (u.role || 'user') }
  }
  return localUserRoles[id]
}

// garante objeto de edição antes de usar v-model
function ensureEdit(id) {
  if (!localEdits[id]) {
    localEdits[id] = { status: '', priority: '', assigned_to: '' }
  }
  return localEdits[id]
}

const generatedAt = new Date().toLocaleString('pt-BR')

async function loadAll() {
  if (!store.state.token) { router.push('/login'); return }
  try {
    tickets.value = await adminService.fetchTickets(store.state.token)
    users.value = await adminService.fetchUsers(store.state.token)
    // seed localEdits with current values
    tickets.value.forEach(t => {
      localEdits[t.id] = {
        status: t.status || '',
        priority: t.priority || '',
        assigned_to: t.assigned_to || ''
      }
    })
    // seed localUserRoles
    users.value.forEach(u => {
      localUserRoles[u.id] = { role: u.role || 'user' }
    })
  } catch (e) {
    console.error('Erro ao carregar dados administrativos:', e)
    // mostra mensagem curta ao usuário
    alert('Erro ao carregar dados do servidor. Verifique logs do backend.')
  }
}

function resetUserRole(id) {
  const u = users.value.find(x => x.id === id)
  localUserRoles[id] = { role: u?.role || 'user' }
}

async function saveUserRole(id) {
  if (!store.state.token) { alert('Sem token'); return }
  const role = localUserRoles[id]?.role || 'user'
  try {
    await adminService.updateUserRole(store.state.token, id, role)
    // atualizar lista local
    const idx = users.value.findIndex(x => x.id === id)
    if (idx >= 0) users.value[idx].role = role
    alert('Role atualizada.')
  } catch (e) {
    console.error(e)
    alert('Erro ao atualizar role.')
    resetUserRole(id)
  }
}

/* Funções usadas pelo report/tickets area */
function onApplyFilters(f) {
  filters.value = f
}

function resetEdit(id) {
  const t = tickets.value.find(x => x.id === id)
  if (!t) return
  localEdits[id] = { status: t.status || '', priority: t.priority || '', assigned_to: t.assigned_to || '' }
}

async function saveTicket(id) {
  if (!store.state.token) { alert('Sem token'); return }
  const payload = { ...ensureEdit(id) }
  try {
    await adminService.updateTicket(store.state.token, id, payload)
    const idx = tickets.value.findIndex(x => x.id === id)
    if (idx >= 0) tickets.value[idx] = { ...tickets.value[idx], ...payload }
    alert('Chamado atualizado.')
  } catch (e) {
    console.error('Erro ao salvar chamado:', e)
    alert('Erro ao atualizar chamado.')
  }
}

function exportPdf() {
  if (!reportArea.value) {
    alert('Área do relatório não disponível para exportação.')
    return
  }
  exportElementToPdfSanitized(reportArea.value, `relatorio-tecnicos-${new Date().toISOString().slice(0,10)}.pdf`)
}

onMounted(loadAll)
</script>
