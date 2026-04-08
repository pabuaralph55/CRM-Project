<script setup>
import { reactive } from 'vue'
import { useCrmStore } from '../stores/crm'

const store = useCrmStore()
const form = reactive({ name: '', industry: '', website: '', phone: '' })

const submit = async () => {
  await store.createCompany(form)
  Object.assign(form, { name: '', industry: '', website: '', phone: '' })
}
</script>

<template>
  <div class="card">
    <h2>Companies</h2>
    <input v-model="form.name" placeholder="Name" />
    <input v-model="form.industry" placeholder="Industry" />
    <input v-model="form.website" placeholder="Website" />
    <input v-model="form.phone" placeholder="Phone" />
    <button @click="submit">Add company</button>
  </div>
  <div class="card" v-for="company in store.companies" :key="company.id">
    <strong>{{ company.name }}</strong> · {{ company.industry || 'N/A' }}
  </div>
</template>
