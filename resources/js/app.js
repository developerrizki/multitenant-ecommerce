// resources/js/app.js

import { createApp } from 'vue';
import { createPinia } from 'pinia';
import router from './router';
import axios from 'axios';

// Set up axios defaults
axios.defaults.baseURL = window.location.origin;
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Add token to requests if available
const token = localStorage.getItem('token');
if (token) {
    axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
}

// Add CSRF token to requests
const csrfToken = document.querySelector('meta[name="csrf-token"]');
if (csrfToken) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken.getAttribute('content');
}

// Main App Component
import App from './components/App.vue';

const app = createApp(App);
const pinia = createPinia();

app.use(pinia);
app.use(router);

// Global properties
app.config.globalProperties.$http = axios;

app.mount('#app');