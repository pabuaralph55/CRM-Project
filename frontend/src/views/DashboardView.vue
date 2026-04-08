<script setup>
import { onMounted } from 'vue'
import { useCrmStore } from '../stores/crm'

const store = useCrmStore()

onMounted(() => {
  store.loadAll()
})
</script>

<template>
  <div class="grid">
    <div class="card"><h3>Companies</h3><p>{{ store.companies.length }}</p></div>
    <div class="card"><h3>Contacts</h3><p>{{ store.contacts.length }}</p></div>
    <div class="card"><h3>Deals</h3><p>{{ store.deals.length }}</p></div>
    <div class="card"><h3>Tasks</h3><p>{{ store.tasks.length }}</p></div>
  </div>
</template>
