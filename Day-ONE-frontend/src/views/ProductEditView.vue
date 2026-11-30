<script setup>
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";

const route = useRoute();
const router = useRouter();

const API = "http://localhost:8000/api/products/" + route.params.id;

const form = ref({
  name: "",
  price: "",
  quantity: "",
  description: "",
  category_id: ""
});
const loading = ref(true);
const loadError = ref("");
const errors = ref({});
const saving = ref(false);

async function fetchProduct() {
  try {
    const res = await fetch(API, { headers: { Accept: "application/json" } });
    console.log("URL:", API, "Status:", res.status);
    if (!res.ok) throw new Error("Server Error");
    const json = await res.json();
    const p = json.data ?? json.product ?? json;

    form.value = {
      name: p.name,
      price: p.price,
      quantity: p.quantity,
      description: p.description,
      category_id: p.category_id
    };
  } catch (e) {
      console.error("Fetch error:", e);

    loadError.value = "Product load nahi hua";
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
      headers: { "Content-Type": "application/json", Accept: "application/json" },
      body: JSON.stringify(form.value)
    });

    if (res.status === 422) {
      errors.value = (await res.json()).errors;
      return;
    }
    if (!res.ok) throw new Error("Server error");

    router.push("/products");
  } catch (e) {
    errors.value = { general: ["Update nahi hua"] };
  } finally {
    saving.value = false;
  }
}

onMounted(fetchProduct);
</script>

<template>
  <h2>Update Product</h2>

  <p v-if="loading">Loading...</p>
  <p v-else-if="loadError">{{ loadError }}</p>

  <form v-else @submit.prevent="submit">
    <p v-if="errors.general">{{ errors.general[0] }}</p>

    <input v-model="form.name" placeholder="Name">
    <small v-if="errors.name">{{ errors.name[0] }}</small>

    <input v-model="form.price" placeholder="Price">
    <small v-if="errors.price">{{ errors.price[0] }}</small>

    <input v-model="form.quantity" placeholder="Quantity">
    <small v-if="errors.quantity">{{ errors.quantity[0] }}</small>

    <input v-model="form.description" placeholder="Description">
    <small v-if="errors.description">{{ errors.description[0] }}</small>

    <input v-model="form.category_id" placeholder="Category ID">
    <small v-if="errors.category_id">{{ errors.category_id[0] }}</small>

    <button :disabled="saving">{{ saving ? "Saving..." : "Update" }}</button>
  </form>
</template>