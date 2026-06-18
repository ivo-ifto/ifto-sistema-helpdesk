<template>
  <AuthLayout>
    <div class="bg-white rounded-xl shadow-md p-8">
      <h2 class="text-2xl font-bold text-slate-700 mb-2">Criar Conta</h2>
      <p class="text-sm text-slate-500 mb-6">Preencha os dados abaixo para se cadastrar no Helpdesk.</p>

      <form @submit.prevent="handleRegister" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-slate-600">Nome Completo</label>
          <input v-model="form.name" type="text" required class="mt-1 block w-full rounded-md border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-600">E-mail Institucional</label>
          <input v-model="form.email" type="email" required class="mt-1 block w-full rounded-md border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-600">Matrícula</label>
          <input v-model="form.matricula" type="text" required class="mt-1 block w-full rounded-md border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-600">Senha</label>
          <input v-model="form.password" type="password" required class="mt-1 block w-full rounded-md border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-600">Confirmar Senha</label>
          <input v-model="form.password_confirmation" type="password" required class="mt-1 block w-full rounded-md border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
        </div>

        <div>
          <button type="submit" :disabled="loading" class="w-full inline-flex justify-center items-center py-2 px-4 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 disabled:opacity-60">
            <span v-if="!loading">Cadastrar</span>
            <svg v-else class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
          </button>
        </div>

        <p v-if="error" class="text-sm text-red-600">{{ error }}</p>
      </form>

      <p class="mt-6 text-center text-sm text-slate-500">Já tem uma conta? <router-link class="text-indigo-600 hover:underline" to="/login">Entrar</router-link></p>
    </div>
  </AuthLayout>
</template>

<script setup>
import { ref, reactive, inject } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'
import AuthLayout from '../../components/layouts/AuthLayout.vue'

const router = useRouter()
const swal = inject('$swal')
const loading = ref(false)
const error = ref('')

const form = reactive({
  name: '',
  email: '',
  matricula: '',
  password: '',
  password_confirmation: ''
})

async function handleRegister() {
  if (form.password !== form.password_confirmation) {
    error.value = 'As senhas não coincidem.'
    return
  }

  error.value = ''
  loading.value = true
  try {
    const resp = await axios.post('http://localhost:8000/api/register', form)
    if (resp.status === 201) {
      await swal({
        title: 'Sucesso!',
        text: 'Conta criada com sucesso! Você já pode entrar.',
        icon: 'success',
        confirmButtonText: 'OK',
        confirmButtonColor: '#4f46e5'
      })
      router.push({ name: 'login' })
    }
  } catch (err) {
    error.value = err.response?.data?.message || 'Erro ao realizar cadastro.'
  } finally {
    loading.value = false
  }
}
</script>
