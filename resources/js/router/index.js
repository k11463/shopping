import { createRouter, createWebHistory } from "vue-router";
import Home from "../pages/Home.vue";
import Login from "../pages/Login.vue";
import Register from "../pages/Register.vue";
import AdminPanel from "../pages/AdminPanel.vue";
import MemberProfile from "../components/MemberProfile.vue";
import ListProduct from "../components/ListProduct.vue";
import { AuthStore } from "../store/auth";
import ProductManagement from "../components/ProductManagement.vue";
import ProductDetails from "../pages/ProductDetails.vue";
import ShopProfile from "../components/ShopProfile.vue";
import Cart from "../components/Cart.vue";

const routes = [
    { path: "/", component: Home },
    { path: "/login", component: Login },
    { path: "/register", component: Register },
    {
        path: "/admin",
        component: AdminPanel,
        meta: { requiresAuth: true }, // 檢查是否有登入
        children: [
            { path: "profile", component: MemberProfile },
            { path: "shop/profile", component: ShopProfile },
            { path: "product/create", component: ListProduct },
            { path: "product/edit/:id", component: ListProduct },
            { path: "product/management", component: ProductManagement },
            { path: "user/cart", component: Cart },
        ],
    },
    { path: "/product/details/:id", component: ProductDetails },
];

const router = createRouter({
    history: createWebHistory(), // 讓網址看起來像 /register 而不是 /#/register
    routes,
});

// Auth check middleware
router.beforeEach((to, from) => {
    const auth = AuthStore();
    const isAuthRequired = to.matched.some(
        (record) => record.meta.requiresAuth,
    );
    const isAuthenticated = !!auth.token;

    if (isAuthRequired && !isAuthenticated) {
        return { path: "/login" }; // 沒登入踢回登入頁面
    }

    return true;
});

export default router;
