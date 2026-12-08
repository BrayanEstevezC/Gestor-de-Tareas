import { createApp } from 'vue'
import './style.css'
import App from './App.vue'
import router from './assets/router'

createApp(App)
    .use(router)
    .mount('#app');
