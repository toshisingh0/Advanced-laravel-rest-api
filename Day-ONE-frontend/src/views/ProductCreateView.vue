<script setup>
import { ref , onMounted } from "vue";
import { useRouter } from "vue-router";

const API = "http://localhost:8000/api/products";
const form = ref({name: "", price: "", quantity: "", description: "", category_id: ""});
const router = useRouter();
const saving = ref(false);
const errors = ref({});

async function submit(){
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
    if(res.response === 422){
    errors.value = (await res.json()).errors;
    return;
    }
    if(!res.ok) throw new Error("Server Error");
       router.push("/products");
	 } catch (e) {
    errors.value = { general: ["Kuch galat hua"] };
  } finally {
    saving.value = false;
  }
}
</script>

<template>

<h2>Create Product</h2>
<form @submit.prevent="submit">
<input v-model="form.name" placeholder="Enter the Name">
<small v-if="errors.name">{{errors.name[0]}}</small>

<input v-model="form.price" placeholder="Enter the price">
<small v-if="errors.price">{{errors.price[0]}}</small>

<input v-model="form.quantity" placeholder="Enter the quantity">
<small v-if="errors.quantity">{{errors.quantity[0]}}</small>

<input v-model="form.description" placeholder="Enter the description">
<small v-if="errors.description">{{errors.description[0]}}</small>

<input v-model="form.category_id" placeholder="Enter the category_id">
<small v-if="errors.category_id">{{errors.category_id[0]}}</small>

<button :disable="saving">{{ saving ? "Saving...." : "Save" }}</button>
</form>
</template>