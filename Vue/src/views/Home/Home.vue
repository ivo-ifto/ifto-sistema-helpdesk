<template>
  <div class="min-h-screen bg-slate-50 text-slate-800">
    <nav class="bg-white shadow">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center">
            <img class="h-8 w-8 mr-3" src="/assets/logo.png" alt="logo" onerror="this.style.display='none'" />
            <div class="text-lg font-semibold">Helpdesk IFTO</div>
          </div>
          <div class="flex items-center space-x-3">
            <router-link to="/" class="text-sm text-slate-600 hover:text-slate-900">Home</router-link>
            <template v-if="user">
              <span class="text-sm font-medium text-slate-700">Olá, {{ user.name }}</span>
              <button @click="logout" class="text-sm text-red-600 hover:text-red-700 font-medium">Sair</button>
            </template>
            <router-link v-else to="/login" data-cy="login-link" class="text-sm text-slate-600 hover:text-slate-900">Entrar</router-link>
          </div>
        </div>
      </div>
    </nav>

    <header class="max-w-7xl mx-auto p-6 sm:p-10">
      <div class="bg-gradient-to-r from-indigo-600 to-sky-500 rounded-xl p-8 text-white shadow-lg">
        <h1 class="text-3xl sm:text-4xl font-bold">Sistema de Helpdesk - IFTO</h1>
        <p class="mt-2 text-lg opacity-90">Abra, acompanhe e gerencie chamados de infraestrutura com rapidez e controle.</p>
        <div class="mt-4 flex gap-3">
          <router-link to="/tickets/new" class="inline-flex items-center px-4 py-2 bg-white text-indigo-600 rounded-md font-medium shadow-sm">Abrir Chamado</router-link>
          <router-link v-if="user?.admin" to="/reports" class="inline-flex items-center px-4 py-2 bg-indigo-100 text-white/90 rounded-md font-medium">Relatórios</router-link>
          <!-- atalho administrativo visível apenas para técnicos -->
          <router-link v-if="user?.role === 'tech'" to="/admin" class="inline-flex items-center px-4 py-2 bg-yellow-500 text-white rounded-md font-medium shadow-sm">Painel Técnico</router-link>
        </div>
      </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6">
      <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="col-span-2">
          <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold">Visão Geral</h2>
            <p class="mt-2 text-slate-600">Autenticação por perfis, abertura de chamados com anexos, triagem por campus e notificações assíncronas. Acompanhe protocolos e o histórico de atendimentos.</p>

            <div v-if="user" class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
              <router-link to="/tickets" class="p-4 bg-slate-50 rounded-lg hover:bg-indigo-50 transition border border-transparent hover:border-indigo-200 group">
                <div class="text-sm text-slate-500 group-hover:text-indigo-600 transition">Meus Chamados</div>
                <div class="text-2xl font-bold mt-1 text-slate-800 group-hover:text-indigo-700 transition">{{ tickets.length }}</div>
              </router-link>
              <div v-if="user.admin" class="p-4 bg-slate-50 rounded-lg">
                <div class="text-sm text-slate-500">Pendentes (Geral)</div>
                <div class="text-2xl font-bold mt-1">{{ allTicketsCount }}</div>
              </div>
            </div>
          </div>

          <div v-if="user && tickets.length > 0" class="bg-white p-6 rounded-lg shadow mt-6">
            <h3 class="text-lg font-semibold">Meus Últimos Chamados</h3>
            <ul class="mt-3 divide-y">
              <li v-for="ticket in tickets.slice(0, 5)" :key="ticket.id" class="py-3 flex justify-between items-start">
                <div>
                  <div class="font-medium">{{ ticket.protocol }} - {{ ticket.title }}</div>
                  <div class="text-sm text-slate-500">{{ ticket.campus }} - {{ ticket.category }} • Status: {{ ticket.status }}</div>
                </div>
                <div class="text-sm font-medium" :class="{
                  'text-red-600': ticket.priority === 'alta',
                  'text-yellow-600': ticket.priority === 'media',
                  'text-blue-600': ticket.priority === 'baixa'
                }">
                  {{ ticket.priority.charAt(0).toUpperCase() + ticket.priority.slice(1) }}
                </div>
              </li>
            </ul>
          </div>
        </div>

        <aside>
          <div class="bg-white p-6 rounded-lg shadow">
            <h4 class="text-lg font-semibold">Atalhos</h4>
            <div class="mt-3 flex flex-col gap-2">
              <template v-if="user">
                <router-link to="/tickets/new" class="block px-3 py-2 rounded bg-indigo-50 text-indigo-700 font-medium">Abrir Chamado</router-link>
                <button @click="logout" class="block w-full text-left px-3 py-2 rounded bg-slate-50 text-red-600">Sair da Conta</button>
                <!-- link rápido para painel técnico -->
                <router-link v-if="user.role === 'tech'" to="/admin" class="block px-3 py-2 rounded bg-yellow-50 text-yellow-700 font-medium mt-2">Painel Técnico</router-link>
              </template>
              <template v-else>
                <router-link to="/login" class="block px-3 py-2 rounded bg-indigo-50 text-indigo-700">Entrar</router-link>
                <router-link to="/register" class="block px-3 py-2 rounded bg-slate-50 text-slate-700">Criar Conta</router-link>
              </template>
            </div>
          </div>
        </aside>
      </section>
    </main>

    <footer class="max-w-7xl mx-auto p-6 text-center text-sm text-slate-500">
    </footer>
  </div>
</template>

<script setup>
import { computed, ref, onMounted } from 'vue'
import { useStore } from 'vuex'
import { useRouter } from 'vue-router'
import axios from 'axios'

const store = useStore()
const router = useRouter()

const user = computed(() => store.state.user)
const tickets = ref([])
const allTicketsCount = ref(0) // For admin view

async function fetchTickets() {
  if (!user.value || !store.state.token) return

  try {
    const resp = await axios.get('http://localhost:8000/api/tickets', {
      headers: {
        'Authorization': `Bearer ${store.state.token}`
      }
    })
    
    // The current API index returns all tickets. 
    // For a real app, we should filter by user_id or have a specific endpoint.
    // For now, let's filter here to show "Meus Chamados" correctly.
    const allData = resp.data
    tickets.value = allData.filter(t => t.user_id === user.value.id)
    allTicketsCount.value = allData.length
  } catch (error) {
    console.error('Erro ao buscar chamados:', error)
  }
}

onMounted(() => {
  fetchTickets()
})

function logout() {
  store.dispatch('clearUserData')
  router.push('/login')
}
</script>

<style>
/* visual tweaks left to Tailwind utilities; keep file for future global tweaks */
</style>
