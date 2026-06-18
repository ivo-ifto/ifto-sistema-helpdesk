import { createApp } from 'vue'
import App from '../src/App'
import router from './router/router'
import store from './store'

import "bootstrap/dist/css/bootstrap.min.css"
import "bootstrap"

import VueSweetalert2 from 'vue-sweetalert2'
import 'sweetalert2/dist/sweetalert2.all.js'

import './index.css'
import axios from 'axios'

// Enable sending cookies for Sanctum SPA authentication
axios.defaults.withCredentials = true

createApp(App).use(store).use(router).use(VueSweetalert2).mount('#app')
