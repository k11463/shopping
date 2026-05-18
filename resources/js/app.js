import "./bootstrap";
import { createApp } from "vue";
import router from "./router";
import { createPinia } from "pinia";
import piniaPluginPersistedstate from "pinia-plugin-persistedstate";
import Header from "./components/Header.vue";
import ElementPlus from "element-plus";
import "element-plus/dist/index.css";

// FontAwsome
import { library } from "@fortawesome/fontawesome-svg-core";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
// 引入星星圖標
import { faStar as fasStar } from "@fortawesome/free-solid-svg-icons";
import { faStar as farStar } from "@fortawesome/free-regular-svg-icons";
// 將圖標加入圖庫
library.add(fasStar, farStar);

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
app.use(ElementPlus);

// 註冊全域組件
app.component("navbar-header", Header);
app.component("font-awesome-icon", FontAwesomeIcon);

app.config.globalProperties.$siteName = import.meta.env.VITE_APP_NAME; // 將網站名稱設定全域變數

app.mount("#app");
