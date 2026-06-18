import { createRouter, createWebHistory } from 'vue-router'

// Automatic routes loader using webpack's require.context (Vue CLI / webpack)
// It scans the `../views` folder recursively and generates routes.
// You can provide overrides for custom paths/names/meta when needed.

let modules
try {
  modules = require.context('../views', true, /\.vue$/)
} catch (e) {
  console.error('require.context failed in router autoloader:', e)
  // fallback stub to avoid breaking the app during diagnosis
  modules = { keys: () => [], __webpack_require__: () => {}, map: () => [] }
}

const overrides = {
  // key: relative path from ../views, starting with './'
  './Home/Home.vue': { path: '/', name: 'home' },
  './Home/Login.vue': { path: '/login', name: 'login' },
  './Home/Register.vue': { path: '/register', name: 'register' },
  './Tickets/MyTickets.vue': { path: '/tickets', name: 'tickets.index' },
  './Tickets/CreateTicket.vue': { path: '/tickets/new', name: 'tickets.create' },
  './Reports/Reports.vue': { path: '/reports', name: 'reports', meta: { requiresAuth: true } },
  './Admin/AdminReports.vue': { path: '/admin', name: 'admin.reports', meta: { requiresAuth: true, requiresRole: 'tech' } }
}

function fileToRoute(file) {
  const module = modules(file)
  const override = overrides[file] || {}

  // derive a sensible name if not overridden: folder.filename (lowercase)
  const parts = file.replace(/^\.\//, '').replace(/\.vue$/, '').split('/')
  const fileName = parts.pop()
  const folder = parts.join('.')
  const defaultName = (folder ? folder + '.' : '') + fileName

  // derive a path if not overridden: /folder/file-name
  const defaultPath = '/' + (parts.length ? parts.join('/').toLowerCase() : '') + (parts.length ? '/' : '') + fileName.replace(/[A-Z]/g, m => '-' + m.toLowerCase()).replace(/^-/, '')

  const route = {
    path: override.path || defaultPath.replace(/\/+/g, '/'),
    name: override.name || defaultName.toLowerCase(),
    component: override.component || module.default || module,
    meta: override.meta || {}
  }

  // normalize root path
  if (route.path === '/home' && override.path === undefined) route.path = '/'

  return route
}

const routes = modules.keys().map(file => fileToRoute(file))

// debug: log generated routes so you can see them in browser console / terminal
try {
  // eslint-disable-next-line no-console
  console.log('Generated routes:', routes)
} catch (e) {
  // ignore
}

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router


