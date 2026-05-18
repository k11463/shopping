import { defineStore } from "pinia";
import axios from "axios";
import { CartStore } from "./cart";
import { faL } from "@fortawesome/free-solid-svg-icons";
import { th } from "element-plus/es/locale/index.mjs";

export const AuthStore = defineStore("auth", {
    state: () => ({
        user: null,
        token: "",
        token_type: "",
        is_admin: false,
    }),

    actions: {
        Login(user, token, token_type, is_admin = false) {
            this.token = token;
            this.user = user;
            this.token_type = token_type;
            this.is_admin = is_admin;
        },
        Logout() {
            const cartStore = CartStore();
            cartStore.selectedItemsInCart = [];
            this.user = null;
            this.token = "";
            this.token_type = "";
            this.is_admin = false;
            localStorage.removeItem("menuKey");
        },
        async FetchUser() {
            try {
                if (!this.token) return;
                const res = await axios.get("/api/user", {
                    headers: {
                        Authorization: `${this.token_type} ${this.token}`,
                    },
                });
                this.user = res.data;
            } catch (err) {
                localStorage.removeItem("menuKey");
                // console.log("AuthStore錯誤" + err.response);
            }
        },
        async FetchSupervisor() {
            try {
                if (!this.token) return;
                const res = await axios.get("/api/supervisor", {
                    headers: {
                        Authorization: `${this.token_type} ${this.token}`,
                    },
                });
                console.log(`抓取成功\n`, res.data);
                this.user = res.data;
            } catch (err) {
                localStorage.removeItem("menuKey");
                // console.log("AuthStore錯誤" + err.response);
            }
        },
        UpdateUser(user) {
            this.user = user;
        },
        AddSelectedItem(productID) {
            const item = this.selectedItemsInCart.find(
                (p) => p.id === productID,
            );
            if (!item) {
                this.selectedItemsInCart.push(productID);
            }
        },
        RemoveSelectedItem(productID) {
            const item = this.selectedItemsInCart.find(
                (p) => p.id === productID,
            );
            if (item) {
                this.selectedItemsInCart = this.selectedItemsInCart.filter(
                    (id) => id !== productID,
                );
            }
        },
    },
    persist: {
        key: "auth_token",
        storage: localStorage,
        // 只允許存入以下資料 (重整後資料還在)
        pick: ["token", "token_type", "carts", "is_admin"],
    },
});
