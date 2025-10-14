import './bootstrap';
import { createApp } from 'vue';

// Import the root component
import App from './components/App.vue';

// Create and mount the Vue application
const app = createApp(App);
app.mount('#app');