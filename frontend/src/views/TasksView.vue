<script setup>
import { reactive } from 'vue'
import { useCrmStore } from '../stores/crm'

const store = useCrmStore()
const form = reactive({ title: '', description: '', status: 'todo', due_date: '', deal_id: '' })

const submit = async () => {
  await store.createTask({ ...form, deal_id: form.deal_id ? Number(form.deal_id) : null })
}
</script>

<template>
  <div class="card">
    <h2>Tasks</h2>
    <input v-model="form.title" placeholder="Title" />
    <input v-model="form.description" placeholder="Description" />
    <select v-model="form.status">
      <option value="todo">To do</option>
      <option value="in_progress">In progress</option>
      <option value="done">Done</option>
    </select>
    <input v-model="form.due_date" type="datetime-local" />
    <select v-model="form.deal_id">
      <option value="">No deal</option>
      <option v-for="deal in store.deals" :value="deal.id" :key="deal.id">{{ deal.name }}</option>
    </select>
    <button @click="submit">Add task</button>
  </div>
  <div class="card" v-for="task in store.tasks" :key="task.id">
    <strong>{{ task.title }}</strong> · {{ task.status }}
  </div>
</template>
