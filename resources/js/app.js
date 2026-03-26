import "./bootstrap";
import { createApp } from "vue";
import router from "./router";
import { createPinia } from "pinia";
import piniaPluginPersistedstate from "pinia-plugin-persistedstate";
import Header from "./components/Header.vue";
// import { AuthStore } from "./store/auth";

const app = createApp({
    data() {
        return {
            searchKey: "",
        };
    },
});
const pinia = createPinia();
pinia.use(piniaPluginPersistedstate);

app.use(pinia);
app.use(router);

app.component("navbar-header", Header);

app.config.globalProperties.$siteName = import.meta.env.VITE_APP_NAME; // 將網站名稱設定全域變數

// // 這裡要傳入 pinia，因為此時 app 還沒 mount
// const authStore = AuthStore(pinia);
// // 只要token存在就去抓user資料
// if (authStore.token) {
//     authStore.FetchUser();
// }

app.mount("#app");
