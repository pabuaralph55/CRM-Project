<template>
  <div class="container">
    <h1>CRM System</h1>
    <nav>
      <router-link to="/">Dashboard</router-link>
      <router-link to="/companies">Companies</router-link>
      <router-link to="/contacts">Contacts</router-link>
      <router-link to="/deals">Deals</router-link>
      <router-link to="/tasks">Tasks</router-link>
    </nav>
    <router-view />
  </div>
</template>
