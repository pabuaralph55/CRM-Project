import { createRouter, createWebHistory } from 'vue-router'
import DashboardView from '../views/DashboardView.vue'
import CompaniesView from '../views/CompaniesView.vue'
import ContactsView from '../views/ContactsView.vue'
import DealsView from '../views/DealsView.vue'
import TasksView from '../views/TasksView.vue'

export default createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', component: DashboardView },
    { path: '/companies', component: CompaniesView },
    { path: '/contacts', component: ContactsView },
    { path: '/deals', component: DealsView },
    { path: '/tasks', component: TasksView }
  ]
})
