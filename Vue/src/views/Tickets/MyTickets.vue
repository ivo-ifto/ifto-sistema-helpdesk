<template>
  <div class="min-h-screen bg-slate-50 text-slate-800">
    <nav class="bg-white shadow">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center">
            <img class="h-8 w-8 mr-3" src="/assets/logo.png" alt="logo" onerror="this.style.display='none'" />
            <div class="text-lg font-semibold cursor-pointer" @click="$router.push('/')">Helpdesk IFTO</div>
          </div>
            <div class="flex items-center space-x-3">
              <router-link to="/" class="text-sm text-slate-600 hover:text-slate-900">Home</router-link>
              <router-link to="/reports" class="text-sm text-slate-600 hover:text-slate-900">Relatórios</router-link>
              <!-- link visível apenas para técnicos -->
              <router-link v-if="user && user.role === 'tech'" to="/admin" class="text-sm text-slate-600 hover:text-slate-900">Painel Técnico</router-link>
              <template v-if="user">
                <span class="text-sm font-medium text-slate-700">Olá, {{ user.name }}</span>
                <button @click="logout" class="text-sm text-red-600 hover:text-red-700 font-medium">Sair</button>
              </template>
            </div>
        </div>
      </div>
    </nav>

    <header class="max-w-7xl mx-auto p-6 sm:p-10">
      <div class="flex justify-between items-center">
        <div>
          <h1 class="text-3xl font-bold text-slate-800">Meus Chamados</h1>
          <p class="mt-2 text-slate-600">Visualize e acompanhe todos os seus chamados abertos.</p>
        </div>
        <router-link to="/tickets/new" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md font-medium shadow-sm hover:bg-indigo-700 transition">
          Novo Chamado
        </router-link>
      </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
      <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div v-if="loading" class="p-12 text-center">
          <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-indigo-600 border-t-transparent"></div>
          <p class="mt-2 text-slate-500">Carregando seus chamados...</p>
        </div>

        <div v-else-if="tickets.length === 0" class="p-12 text-center">
          <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <h3 class="mt-2 text-sm font-medium text-slate-900">Nenhum chamado encontrado</h3>
          <p class="mt-1 text-sm text-slate-500">Você ainda não abriu nenhum chamado de suporte.</p>
          <div class="mt-6">
            <router-link to="/tickets/new" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
              Abrir meu primeiro chamado
            </router-link>
          </div>
        </div>

        <table v-else class="min-w-full divide-y divide-slate-200">
          <thead class="bg-slate-50">
            <tr>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Protocolo</th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Assunto</th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Categoria / Campus</th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Prioridade</th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Data</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-slate-200">
            <tr v-for="ticket in tickets" :key="ticket.id" class="hover:bg-slate-50 transition cursor-pointer">
              <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-indigo-600">
                {{ ticket.protocol }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900">
                {{ ticket.title }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                <div class="capitalize">{{ ticket.category }}</div>
                <div class="text-xs text-slate-400 capitalize">{{ ticket.campus }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" 
                      :class="statusClass(ticket.status)">
                  {{ ticket.status.toUpperCase() }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm">
                <span :class="priorityClass(ticket.priority)">
                  {{ ticket.priority.charAt(0).toUpperCase() + ticket.priority.slice(1) }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                {{ new Date(ticket.created_at).toLocaleDateString('pt-BR') }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useStore } from 'vuex'
import { useRouter } from 'vue-router'
import axios from 'axios'

const store = useStore()
const router = useRouter()
const tickets = ref([])
const loading = ref(true)

const user = computed(() => store.state.user)

async function fetchMyTickets() {
  if (!user.value || !store.state.token) {
    router.push('/login')
    return
  }

  try {
    const resp = await axios.get('http://localhost:8000/api/tickets', {
      headers: {
        'Authorization': `Bearer ${store.state.token}`
      }
    })
    // Filter by user ID
    tickets.value = resp.data.filter(t => t.user_id === user.value.id)
  } catch (error) {
    console.error('Erro ao buscar chamados:', error)
  } finally {
    loading.value = false
  }
}

function statusClass(status) {
  switch (status.toLowerCase()) {
    case 'aberto': return 'bg-green-100 text-green-800'
    case 'pendente': return 'bg-yellow-100 text-yellow-800'
    case 'resolvido': return 'bg-blue-100 text-blue-800'
    case 'fechado': return 'bg-slate-100 text-slate-800'
    default: return 'bg-slate-100 text-slate-800'
  }
}

function priorityClass(priority) {
  switch (priority.toLowerCase()) {
    case 'alta': return 'text-red-600 font-bold'
    case 'media': return 'text-yellow-600 font-medium'
    case 'baixa': return 'text-blue-600'
    default: return 'text-slate-600'
  }
}

function logout() {
  store.dispatch('clearUserData')
  router.push('/login')
}

onMounted(fetchMyTickets)
</script>
