<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";

const router = useRouter();

const email = ref("");
const password = ref("");
const error = ref("");
const loading = ref(false);

async function submit() {
  loading.value = true;
  error.value = "";
  try {
    const res = await fetch("http://127.0.0.1:8000/api/login", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: JSON.stringify({
        email: email.value,
        password: password.value,
      }),
    });
    const data = await res.json();

    if (!res.ok) {
      error.value = data.message || "Login fail";
      return;
    }

    localStorage.setItem("token", data.token);
    router.push("/");
  } catch (e) {
    error.value = "Server se connect nahi hua";
  } finally {
    loading.value = false;
  }
}
</script>

<template>
  <h2>Login</h2>
  <form @submit.prevent="submit">
    <input v-model="email" type="email" placeholder="Email">
    <input v-model="password" type="password" placeholder="Password">
    <p v-if="error">{{ error }}</p>
    <button :disabled="loading">{{ loading ? "Please wait..." : "Login" }}</button>
  </form>
</template>