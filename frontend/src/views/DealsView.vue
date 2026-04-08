<script setup>
import { reactive } from 'vue'
import { useCrmStore } from '../stores/crm'

const store = useCrmStore()
const form = reactive({ name: '', amount: 0, stage: 'lead', close_date: '', company_id: '', contact_id: '' })

const submit = async () => {
  await store.createDeal({
    ...form,
    amount: Number(form.amount),
    company_id: Number(form.company_id),
    contact_id: form.contact_id ? Number(form.contact_id) : null
  })
}
</script>

<template>
  <div class="card">
    <h2>Deals</h2>
    <input v-model="form.name" placeholder="Deal name" />
    <input v-model="form.amount" placeholder="Amount" type="number" />
    <select v-model="form.stage">
      <option value="lead">Lead</option>
      <option value="qualified">Qualified</option>
      <option value="proposal">Proposal</option>
      <option value="negotiation">Negotiation</option>
      <option value="won">Won</option>
      <option value="lost">Lost</option>
    </select>
    <input v-model="form.close_date" type="date" />
    <select v-model="form.company_id">
      <option disabled value="">Select company</option>
      <option v-for="company in store.companies" :value="company.id" :key="company.id">{{ company.name }}</option>
    </select>
    <select v-model="form.contact_id">
      <option value="">No contact</option>
      <option v-for="contact in store.contacts" :value="contact.id" :key="contact.id">{{ contact.first_name }} {{ contact.last_name }}</option>
    </select>
    <button @click="submit">Add deal</button>
  </div>
  <div class="card" v-for="deal in store.deals" :key="deal.id">
    <strong>{{ deal.name }}</strong> · ${{ deal.amount }} · {{ deal.stage }}
  </div>
</template>
