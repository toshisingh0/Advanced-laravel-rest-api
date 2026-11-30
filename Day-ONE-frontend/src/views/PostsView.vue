<script setup>
import { ref, onMounted } from "vue";

const API = "http://localhost:8000/api/posts";
const posts = ref([]);
const loading = ref(true);
const error = ref("");

async function fetchPosts() {
  try {
    const res = await fetch(API, { headers: { Accept: "application/json" } });
    if (!res.ok) throw new Error("Server Error");
    const json = await res.json();
    posts.value = json.post;
  } catch (e) {
    error.value = "Posts load nhi hue";
  } finally {
    loading.value = false;
  }
}

async function deletePost(id){
if(!confirm("Are you sure"));
    try{
       const res = await fetch(API + "/" + id,{
       method: "DELETE",
       header: {Accept: "application/json"}
       });
       if(!res.ok) throw new Error("Delete Failed");
       posts.value = posts.value.filter(p=>p.id !== id);
    } catch (e){
      alert("Not Delete");
    }
}

onMounted(fetchPosts);
</script>

<template>
<h2>Posts</h2>
<p v-if="loading">Loading..</p>
<p v-else-if="error">{{error}}</p>
<p v-else-if="posts.length === 0">Not Found</p>
<table v-else>
<tr v-for="p in posts" :key="p.id">
<td>{{p.title}}</td>
<td>{{p.description}}</td>
<td>
        <RouterLink :to="'/posts/' + p.id + '/edit'">Edit</RouterLink>

<button @click="deletePost(p.id)">Delete</button></td>
</tr>
</table>
</template>