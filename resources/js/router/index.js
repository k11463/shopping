import { createRouter, createWebHistory } from "vue-router";
import Home from "../pages/Home.vue";
import SupervisorLogin from "../pages/SupervisorLogin.vue";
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
import ShippingAddress from "../pages/admin/ShippingAddress.vue";
import NotFound from "../pages/NotFound.vue";
import Comment from "../pages/admin/Comment.vue";
import SupervisorDashboard from "../pages/SupervisorDashboard.vue";
import CategoryMenegement from "../pages/supervisor/tag/CategoryMenegement.vue";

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
            { path: "buyer/shipping_address", component: ShippingAddress },
            { path: "product/create", component: ListProduct },
            { path: "product/edit/:id", component: ListProduct },
            { path: "product/management", component: ProductManagement },
            { path: "user/cart", component: Cart },
            { path: "orders/:role/:statusIndex?", component: OrderList },
            { path: "order/:id/:role", component: Order },
            { path: "order/:id/comment", component: Comment },
        ],
    },
    { path: "/supervisor/login", component: SupervisorLogin },
    {
        path: "/supervisor/dashboard",
        meta: { requiresSupervisorAuth: true },
        component: SupervisorDashboard,
        children: [
            { path: "category_management", component: CategoryMenegement },
        ],
    },
    { path: "/product/details/:id", component: ProductDetails },
    { path: "/:pathMatch(.*)*", component: NotFound },
];

const router = createRouter({
    history: createWebHistory(), // 讓網址看起來像 /register 而不是 /#/register
    routes,
});

// Auth check middleware
router.beforeEach(async (to, from) => {
    const auth = AuthStore();
    try {
        if (to.meta.requiresSupervisorAuth) await auth.FetchSupervisor();
        if (to.meta.requiresAuth) await auth.FetchUser();
    } catch (err) {
        console.log("router beforeach err:" + err);
    }

    return true;
});

export default router;
