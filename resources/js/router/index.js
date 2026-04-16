import { createRouter, createWebHistory } from "vue-router";
import Home from "../pages/Home.vue";
import Login from "../pages/Login.vue";
import Register from "../pages/Register.vue";
import AdminPanel from "../pages/AdminPanel.vue";
import MemberProfile from "../pages/admin/MemberProfile.vue";
import ListProduct from "../pages/admin/ListProduct.vue";
import { AuthStore } from "../store/auth";
import ProductManagement from "../pages/admin/ProductManagement.vue";
import ProductDetails from "../pages/ProductDetails.vue";
import ShopProfile from "../pages/admin/ShopProfile.vue";
import Cart from "../pages/admin/Cart.vue";
import Order from "../pages/admin/Order.vue";
import OrderList from "../pages/admin/OrderList.vue";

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
            { path: "orders", component: OrderList },
            { path: "order/:id", component: Order },
        ],
    },
    { path: "/product/details/:id", component: ProductDetails },
];

const router = createRouter({
    history: createWebHistory(), // 讓網址看起來像 /register 而不是 /#/register
    routes,
});

// Auth check middleware
router.beforeEach(async (to, from) => {
    const auth = AuthStore();
    try {
        if (to.meta.requiresAuth) await auth.FetchUser();
    } catch (err) {
        console.log("router beforeach err:" + err);
    }

    return true;
});

export default router;
