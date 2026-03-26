import { defineStore } from "pinia";
import axios from "axios";

export const AuthStore = defineStore("auth", {
    state: () => ({
        user: null,
        token: null,
    }),

    actions: {
        Login(user, token) {
            this.token = token;
            this.user = user;
        },
        GetUser() {
            return this.user;
        },
        Logout() {
            this.user = null;
            this.token = null;
        },
        async FetchUser() {
            try {
                if (!this.token) return;
                const res = await axios.get("api/user", {
                    headers: {
                        Authorization: `Bearer ${this.token}`,
                    },
                });
                this.user = res.data;
            } catch (err) {
                console.log(err.response);
                this.Logout();
            }
        },
        SetUser(user) {
            this.user = user;
        },
    },
    persist: {
        key: "auth_token",
        storage: localStorage,
        // 只准存 token，不准存 user
        pick: ["token"],
    },
});
