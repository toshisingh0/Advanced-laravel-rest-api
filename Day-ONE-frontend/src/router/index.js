import { createRouter, createWebHistory } from "vue-router";
import PostsView from "../views/PostsView.vue";
import PostCreateView from "../views/PostCreateView.vue";
import PostEditView from "../views/PostEditView.vue";
import ProductsView from "../views/ProductsView.vue";
import ProductCreateView from "../views/ProductCreateView.vue";
import ProductEditView from "../views/ProductEditView.vue";
import RegisterView from "../views/RegisterView.vue";
import LoginView from "../views/LoginView.vue";



const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: "/posts", component: PostsView },
    { path: "/posts/create", component: PostCreateView },
    { path: "/posts/:id/edit", component: PostEditView },
    { path: "/products", component: ProductsView },
    { path: "/products/create", component: ProductCreateView },
    { path: "/products/:id/edit", component: ProductEditView },
    { path: "/register", component: RegisterView },
     { path: "/login", component: LoginView },

  ]
});

export default router;