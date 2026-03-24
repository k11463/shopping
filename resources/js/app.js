import "./bootstrap";
import { createApp } from "vue";
import router from "./router";
import { createPinia } from "pinia";
// import App from './App.vue';
import ProductList from "./pages/Home.vue";
import Header from "./components/Header.vue";
import Register from "./pages/Login.vue";

const app = createApp({
    data() {
        return {
            searchKey: "",
        };
    },
});
const pinia = createPinia();

app.use(pinia);
app.use(router);

app.component("navbar-header", Header);
// app.component('product-list', ProductList);
// app.component('register', Register);

app.config.globalProperties.$siteName = import.meta.env.VITE_APP_NAME; // 將網站名稱設定全域變數

app.mount("#app");
