<script setup>
import { ref, onMounted } from "vue";
import { useRouter, useRoute } from "vue-router";

const route = useRoute();
const router = useRouter();
const API = "http://localhost:8000/api/posts/" + route.params.id;

const form = ref({ user_id: "", title: "", description: "" });
const errors = ref({});
const loadError = ref("");
const loading = ref(true);
const saving = ref(false);

async function fetchPost() {
  try {
    const res = await fetch(API, { headers: { Accept: "application/json" } });
     if (!res.ok) throw new Error("Server error");
    const json = await res.json();
    form.value = {
      user_id: json.post.user_id,
      title: json.post.title,
      description: json.post.description
    };

  } catch (e) {
    loadError.value = "Post load nahi hua";
  } finally {
    loading.value = false;
  }
}

async function submit() {
  saving.value = true;
  errors.value = {};
  try {
    const res = await fetch(API, {
      method: "PUT",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json"
      },
      body: JSON.stringify(form.value)
    });

    if (res.status === 422) {
      errors.value = (await res.json()).errors;
      return;
    }
    if (!res.ok) throw new Error("Server error");

    router.push("/posts");
  } catch (e) {
    errors.value = { general: ["Update nahi hua"] };
  } finally {
    saving.value = false;
  }
}

onMounted(fetchPost);
</script>

<template>
  <h2>Edit Post</h2>

  <p v-if="loading">Loading...</p>
  <p v-else-if="loadError">{{ loadError }}</p>

  <form v-else @submit.prevent="submit">
    <p v-if="errors.general">{{ errors.general[0] }}</p>

    <input v-model="form.user_id" placeholder="User ID">
    <small v-if="errors.user_id">{{ errors.user_id[0] }}</small>

    <input v-model="form.title" placeholder="Title">
    <small v-if="errors.title">{{ errors.title[0] }}</small>

    <input v-model="form.description" placeholder="Description">
    <small v-if="errors.description">{{ errors.description[0] }}</small>

    <button :disabled="saving">{{ saving ? "Saving..." : "Update" }}</button>
  </form>
</template>