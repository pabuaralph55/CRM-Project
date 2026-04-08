<script setup>
import { reactive } from 'vue'
import { useCrmStore } from '../stores/crm'

const store = useCrmStore()
const form = reactive({ first_name: '', last_name: '', email: '', phone: '', title: '', company_id: '' })

const submit = async () => {
  await store.createContact({ ...form, company_id: Number(form.company_id) })
  Object.assign(form, { first_name: '', last_name: '', email: '', phone: '', title: '', company_id: '' })
}
</script>

<template>
  <div class="card">
    <h2>Contacts</h2>
    <input v-model="form.first_name" placeholder="First name" />
    <input v-model="form.last_name" placeholder="Last name" />
    <input v-model="form.email" placeholder="Email" />
    <input v-model="form.phone" placeholder="Phone" />
    <input v-model="form.title" placeholder="Title" />
    <select v-model="form.company_id">
      <option disabled value="">Select company</option>
      <option v-for="company in store.companies" :value="company.id" :key="company.id">{{ company.name }}</option>
    </select>
    <button @click="submit">Add contact</button>
  </div>
  <div class="card" v-for="contact in store.contacts" :key="contact.id">
    <strong>{{ contact.first_name }} {{ contact.last_name }}</strong> · {{ contact.email }}
  </div>
</template>
