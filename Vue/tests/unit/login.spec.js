import { shallowMount, mount  } from '@vue/test-utils'
import { createStore } from 'vuex'
import { createRouter, createWebHistory } from 'vue-router'
import Home from '@/views/Home/Home'
import Login from '@/views/Home/Login'

const store = createStore({
  state() {
    return {
      user: ''
    }
  },
  mutations: {
  }
})

const routes = [
  {
    path: '/',
    name: 'home',
    component: Home
  },
  {
    path: '/login',
    name: 'login',
    component: Login
  }
]


const router = createRouter({
  history: createWebHistory(process.env.BASE_URL),
  routes,
  mode: 'history'
})


test('Entrar', async() => {

  const wrapper = mount(Login, { shallow: true,
    global: {
      plugins: [store],
      mocks: {
        $route: routes,
        $router: router
      }
    }
  })

  expect(wrapper.html()).toContain(
    `Entrar`
  )

  const matricula = wrapper.find('input[type="email"]')
  const senha = wrapper.find('input[type="password"]')

  await matricula.setValue('23444')
  await senha.setValue('046')

  await wrapper.find('button').trigger('click')
  const user = {
    nome : ""
  }

  expect(user.nome).not.toEqual("")

})