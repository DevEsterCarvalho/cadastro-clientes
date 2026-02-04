import type { RouteRecordRaw } from 'vue-router';
import ClientsPage from '../pages/ClientsPage.vue';
import DemandsPage from '../pages/DemandsPage.vue';
import KanbanPage from '../pages/KanbanPage.vue';
import ReportPage from '../pages/ReportPage.vue';
const routes: RouteRecordRaw[] = [
  {
    path: '/',
    component: () => import('layouts/MainLayout.vue'),
    children: [
      { path: '', component: () => import('pages/IndexPage.vue') },
      { path: '/clients', component: ClientsPage },
      { path: '/demands', component: DemandsPage },
      { path: '/kanban', component: KanbanPage },
      { path: '/report', component: ReportPage },
    ],
  },

  // Always leave this as last one,
  // but you can also remove it
  {
    path: '/:catchAll(.*)*',
    component: () => import('pages/ErrorNotFound.vue'),
  },
];

export default routes;
