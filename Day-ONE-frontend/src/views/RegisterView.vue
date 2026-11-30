<script setup>
import { ref } from "vue";

const name = ref("");
const email = ref("");
const password = ref("");
const confirmPassword = ref("");
const errors = ref({});
const loading = ref(false);

function validate() {
  const e = {};
  if (!name.value.trim()) e.name = "Naam zaroori hai";
  if (!email.value.includes("@")) e.email = "Sahi email daalo";
  if (password.value.length < 6) e.password = "Kam se kam 6 characters";
  if (password.value !== confirmPassword.value) e.confirmPassword = "Password match nahi hua";
  errors.value = e;
  return Object.keys(e).length === 0;
}

async function submit() {
  if (!validate()) return;
  loading.value = true;
  console.log({ name: name.value, email: email.value, password: password.value });
  // API call Part 2 mein
  loading.value = false;
}
</script>

<template>
  <h2>Register</h2>
  <form @submit.prevent="submit">
    <input v-model="name" placeholder="Name">
    <p v-if="errors.name">{{ errors.name }}</p>

    <input v-model="email" type="email" placeholder="Email">
    <p v-if="errors.email">{{ errors.email }}</p>

    <input v-model="password" type="password" placeholder="Password">
    <p v-if="errors.password">{{ errors.password }}</p>

    <input v-model="confirmPassword" type="password" placeholder="Confirm password">
    <p v-if="errors.confirmPassword">{{ errors.confirmPassword }}</p>



    <button :disabled="loading">
      {{ loading ? "Please wait..." : "Register" }}
    </button>
  </form>
</template>