<template>
  <AuthLayout>
    <div class="bg-white rounded-xl shadow-md p-8">
      <h2 class="text-2xl font-bold text-slate-700 mb-2">Entrar no Helpdesk</h2>
      <p class="text-sm text-slate-500 mb-6">Use suas credenciais institucionais para acessar o sistema.</p>

      <form @submit.prevent="handleSubmit" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-slate-600">E-mail</label>
          <input data-cy="email" v-model="email" type="email" required class="mt-1 block w-full rounded-md border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-600">Senha</label>
          <input data-cy="password" v-model="password" type="password" required class="mt-1 block w-full rounded-md border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
        </div>

        <div class="flex items-center justify-between">
          <label class="flex items-center text-sm text-slate-600"><input type="checkbox" v-model="remember" class="mr-2" /> Lembrar</label>
          <a class="text-sm text-indigo-600 hover:underline" href="#">Esqueceu a senha?</a>
        </div>

        <div>
          <button data-cy="login-submit" type="submit" :disabled="loading" class="w-full inline-flex justify-center items-center py-2 px-4 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 disabled:opacity-60">
            <span v-if="!loading">Entrar</span>
            <svg v-else class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
          </button>
        </div>

        <p v-if="error" class="text-sm text-red-600">{{ error }}</p>
      </form>

      <p class="mt-6 text-center text-sm text-slate-500">Não tem conta? <router-link class="text-indigo-600 hover:underline" to="/register">Criar conta</router-link></p>
    </div>
  </AuthLayout>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'
import AuthLayout from '../../components/layouts/AuthLayout.vue'

import { useStore } from 'vuex'

const email = ref('')
const password = ref('')
const remember = ref(false)
const loading = ref(false)
const error = ref('')
const router = useRouter()
const store = useStore()

async function handleSubmit() {
  error.value = ''
  loading.value = true
  try {
    const payload = { email: email.value, password: password.value, remember: remember.value }
    const resp = await axios.post('http://localhost:8000/api/login', payload)
    
    if (resp.status === 200) {
      store.dispatch('storeUser', resp.data.user)
      store.dispatch('storeToken', resp.data.access_token)
      
      router.push({ name: 'home' })
    } else {
      error.value = 'Credenciais inválidas.'
    }
  } catch (err) {
    error.value = err.response?.data?.message || 'Erro ao conectar com o servidor.'
  } finally {
    loading.value = false
  }
}
</script>

<style>
/* Styling handled by Tailwind utilities; leave room for custom additions */
</style>
