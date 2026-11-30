<script setup>
import { ref, onMounted } from "vue";

const API = "http://localhost:8000/api/products";
const products = ref([]);
const loading = ref(true);
const error = ref("");

async function fetchProducts() {
  try {
    const res = await fetch(API, { headers: { Accept: "application/json" } });
    if (!res.ok) throw new Error("Server Error");
    const json = await res.json();
    products.value = json.data ?? json.product ?? json;
  } catch (e) {
    error.value = "Products load nahi hue";
  } finally {
    loading.value = false;
  }
}

async function deleteProduct(id){
	if(!confirm("Are you sure"));
	try{
	const res = await fetch(API + "/" + id,{
	method: "DELETE",
       header: {Accept: "application/json"}
	});
	if(!res.ok) throw new Error("Server Error");
	products.value = products.value.filter(p => p.id !== id);
	}catch(e){
         alert("Not Delete");
	}
}

onMounted(fetchProducts);
</script>

<template>
  <h2>Product List</h2>
  <RouterLink to="/products/create">Add Product</RouterLink>
  <p v-if="loading">Loading...</p>
  <p v-else-if="error">{{ error }}</p>
  <p v-else-if="products.length === 0">Not Found</p>
  <table v-else>
    <tbody>
      <tr v-for="p in products" :key="p.id">
        <td>{{ p.name }}</td>
        <td>{{ p.price }}</td>
        <td>{{ p.quantity }}</td>
        <td>{{ p.image }}</td>
        <td>{{ p.description }}</td>
        <td>{{ p.category_id }}</td>
        <td>
        <RouterLink :to="`/products/${p.id}/edit`">Edit</RouterLink>
        <button @click="deleteProduct(p.id)">Delete</button></td>
      </tr>

    </tbody>
  </table>
</template>