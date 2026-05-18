import axios from "axios";
import { AuthStore } from "./store/auth";
import router from "./router";
window.axios = axios;

// 全域攔截，主要是用來確保token過期時不會觸發以及直接跳轉login
axios.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response && error.response.status === 401) {
            // 關鍵檢查：Sanctum 預設的錯誤訊息通常是 "Unauthenticated."
            const errorMessage = error.response.data.message;
            if (errorMessage === "Unauthenticated.") {
                const auth = AuthStore();
                auth.Logout();
                router.push("/login");
            }
        }
        return Promise.reject(error);
    },
);

window.axios.defaults.headers.common["X-Requested-With"] = "XMLHttpRequest";
