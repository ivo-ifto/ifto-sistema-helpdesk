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
            <router-link to="/login" class="text-sm text-slate-600 hover:text-slate-900">Entrar</router-link>
          </div>
        </div>
      </div>
    </nav>

    <header class="max-w-3xl mx-auto p-6 sm:p-10">
      <h1 class="text-3xl font-bold text-slate-800">Abrir Novo Chamado</h1>
      <p class="mt-2 text-slate-600">Preencha os detalhes abaixo para solicitar suporte técnico.</p>
    </header>

    <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
      <div class="bg-white rounded-xl shadow-md p-8">
        <form @submit.prevent="handleSubmit" class="space-y-6">
          <div>
            <label class="block text-sm font-medium text-slate-700">Assunto / Título</label>
            <input v-model="form.title" type="text" required placeholder="Ex: Monitor não liga, Problema no SIGA" 
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label class="block text-sm font-medium text-slate-700">Categoria</label>
              <select v-model="form.category" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="" disabled>Selecione uma categoria</option>
                <option value="hardware">Hardware</option>
                <option value="software">Software / Sistemas</option>
                <option value="rede">Rede / Internet</option>
                <option value="outros">Outros</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Campus</label>
              <select v-model="form.campus" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="" disabled>Selecione o campus</option>
                <option value="palmas">Palmas</option>
                <option value="porto">Porto Nacional</option>
                <option value="gurupi">Gurupi</option>
                <option value="araguaina">Araguaína</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium text-slate-700">Descrição Detalhada</label>
            <textarea v-model="form.description" rows="5" required placeholder="Descreva o problema com o máximo de detalhes possível..."
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
          </div>

          <div>
            <label class="block text-sm font-medium text-slate-700">Anexar Arquivo (Opcional)</label>
            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
              <div class="space-y-1 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                  <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <div class="flex text-sm text-gray-600">
                  <label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none">
                    <span>Enviar um arquivo</span>
                    <input id="file-upload" name="file-upload" type="file" class="sr-only" @change="handleFileUpload" />
                  </label>
                  <p class="pl-1">ou arraste e solte</p>
                </div>
                <p class="text-xs text-gray-500">PNG, JPG, PDF até 10MB</p>
                <p v-if="fileName" class="text-sm font-medium text-indigo-600 mt-2">{{ fileName }}</p>
              </div>
            </div>
          </div>

          <div class="flex items-center justify-end space-x-4">
            <button type="button" @click="$router.push('/')" class="px-4 py-2 text-sm font-medium text-slate-700 hover:text-slate-900">
              Cancelar
            </button>
            <button type="submit" :disabled="loading" 
                    class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-60">
              {{ loading ? 'Enviando...' : 'Enviar Chamado' }}
            </button>
          </div>
        </form>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, reactive, inject } from 'vue'
import { useRouter } from 'vue-router'
import { useStore } from 'vuex'
import axios from 'axios'

const router = useRouter()
const store = useStore()
const swal = inject('$swal')
const loading = ref(false)
const fileName = ref('')
const form = reactive({
  title: '',
  category: '',
  campus: '',
  description: '',
  file: null
})

function handleFileUpload(event) {
  const file = event.target.files[0]
  if (file) {
    form.file = file
    fileName.value = file.name
  }
}

async function handleSubmit() {
  if (!store.state.token) {
    swal({
      title: 'Atenção',
      text: 'Você precisa estar logado para abrir um chamado.',
      icon: 'warning',
      confirmButtonColor: '#4f46e5'
    })
    router.push('/login')
    return
  }

  loading.value = true
  
  try {
    const formData = new FormData()
    formData.append('title', form.title)
    formData.append('category', form.category)
    formData.append('campus', form.campus)
    formData.append('description', form.description)
    if (form.file) {
      formData.append('files[]', form.file)
    }

    const resp = await axios.post('http://localhost:8000/api/tickets', formData, {
      headers: {
        'Authorization': `Bearer ${store.state.token}`,
        'Content-Type': 'multipart/form-data'
      }
    })
    
    await swal({
      title: 'Sucesso!',
      text: `Chamado aberto com sucesso! Protocolo: ${resp.data.ticket.protocol}`,
      icon: 'success',
      confirmButtonColor: '#4f46e5'
    })
    router.push('/')
  } catch (error) {
    console.error(error)
    const message = error.response?.data?.message || 'Erro ao enviar chamado. Tente novamente.'
    swal({
      title: 'Erro',
      text: message,
      icon: 'error',
      confirmButtonColor: '#ef4444'
    })
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
/* Scoped styles if needed */
</style>
