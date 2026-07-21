import { createApp } from 'vue';
import App from './App.vue';

const element = document.querySelector<HTMLElement>('#app');

if (!element) {
    throw new Error('The Vue application mount point was not found.');
}

createApp(App, {
    contactEndpoint: element.dataset.contactEndpoint ?? '/contact',
}).mount(element);
