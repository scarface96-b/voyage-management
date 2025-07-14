import './bootstrap';
import { createApp } from 'vue';
import App from './components/App.vue';

console.log('Vue app is being created and mounted');

const app = createApp(App);
app.mount('#app');

console.log('Vue app mounted on #app');
