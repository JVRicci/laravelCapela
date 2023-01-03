

import './bootstrap';

import {createApp} from 'vue';

import App from './components/App.vue';
import inicio from './components/inicio/inicio.vue';

 const app = createApp(App)

app.component('app',App)
app.component('inicio',inicio)

createApp(App).mount('#app');
 



