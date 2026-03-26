import { createRouter, createWebHistory } from "vue-router";

// 1. 引入你的組件
import Home from "../pages/Home.vue";
import Login from "../pages/Login.vue";
import Register from "../pages/Register.vue";
import MemberProfile from "../pages/MemberProfile.vue";

const routes = [
    { path: "/", component: Home },
    { path: "/login", component: Login },
    { path: "/register", component: Register },
    { path: "/profile", component: MemberProfile },
];

const router = createRouter({
    history: createWebHistory(), // 讓網址看起來像 /register 而不是 /#/register
    routes,
});

export default router;
