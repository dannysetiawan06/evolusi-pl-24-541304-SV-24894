import { createRouter, createWebHistory } from 'vue-router';
import HomeView from '../views/HomeView.vue';
import PeralatanView from '../views/PeralatanView.vue';

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', name: 'home', component: HomeView },
    { path: '/peralatan', name: 'peralatan', component: PeralatanView },
  ],
});

export default router;
