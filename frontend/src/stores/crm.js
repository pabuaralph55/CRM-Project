import { defineStore } from 'pinia'
import api from '../services/api'

export const useCrmStore = defineStore('crm', {
  state: () => ({
    companies: [],
    contacts: [],
    deals: [],
    tasks: []
  }),
  actions: {
    async loadAll() {
      const [companies, contacts, deals, tasks] = await Promise.all([
        api.get('/companies'),
        api.get('/contacts'),
        api.get('/deals'),
        api.get('/tasks')
      ])
      this.companies = companies.data.data || []
      this.contacts = contacts.data.data || []
      this.deals = deals.data.data || []
      this.tasks = tasks.data.data || []
    },
    async createCompany(payload) {
      const { data } = await api.post('/companies', payload)
      this.companies.unshift(data)
    },
    async createContact(payload) {
      const { data } = await api.post('/contacts', payload)
      this.contacts.unshift(data)
    },
    async createDeal(payload) {
      const { data } = await api.post('/deals', payload)
      this.deals.unshift(data)
    },
    async createTask(payload) {
      const { data } = await api.post('/tasks', payload)
      this.tasks.unshift(data)
    }
  }
})
