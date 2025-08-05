import './bootstrap';
import { createApp } from 'vue';
import App from './components/App.vue';

console.log('Vue app is being created and mounted');

// Global API configuration - Fixed for XAMPP
window.API_BASE_URL = '/voyage-management/public/api';
window.API_TEST_BASE_URL = '/voyage-management/public/api/test';

// Create Vue app with global properties
const app = createApp(App);

// Add global API configuration
app.config.globalProperties.$apiUrl = window.API_BASE_URL;
app.config.globalProperties.$testApiUrl = window.API_TEST_BASE_URL;

// Provide API configuration for composition API
app.provide('apiConfig', {
  baseUrl: window.API_BASE_URL,
  testBaseUrl: window.API_TEST_BASE_URL
});

app.mount('#app');

console.log('Vue app mounted on #app with API configuration');
