<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";

const API = "http://localhost:8000/api/posts";
const router = useRouter();

const form = ref({ title: "", content: "", author: "" });
const errors = ref({});
const saving = ref(false);

async function submit() {
  saving.value = true;
  errors.value = {};
  try {
    const res = await fetch(API, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json"
      },
      body: JSON.stringify(form.value)
    });

    if (res.status === 422) {
      // TODO: json se errors nikalo aur errors.value mein rakho
      return;
    }
    if (!res.ok) throw new Error("Server error");

    // TODO: router.push se "/posts" par jao
  } catch (e) {
    errors.value = { general: ["Kuch galat hua"] };
  } finally {
    saving.value = false;
  }
}
</script>
<template>
  <h2>Create Post</h2>

  <form @submit.prevent="submit">
    <input v-model="form.user_id" placeholder="user_id">
    <small v-if="errors.user_id">{{ errors.user_id[0] }}</small>

    <input v-model="form.title" placeholder="title">
    <small v-if="errors.title">{{ errors.title[0] }}</small>

    <input v-model="form.description" placeholder="description">
    <small v-if="errors.description">{{ errors.description[0] }}</small>

    <button :disabled="saving">{{ saving ? "Saving..." : "Save" }}</button>
  </form>
</template>