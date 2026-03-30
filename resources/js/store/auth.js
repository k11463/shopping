import { defineStore } from "pinia";
import axios from "axios";

export const AuthStore = defineStore("auth", {
    state: () => ({
        user: null,
        token: null,
        token_type: null,
    }),

    actions: {
        Login(user, token, token_type) {
            this.token = token;
            this.user = user;
            this.token_type = token_type;
        },
        GetUser() {
            return this.user;
        },
        Logout() {
            this.user = null;
            this.token = null;
            this.token_type = null;
        },
        async FetchUser() {
            try {
                if (!this.token) return;
                const res = await axios.get("api/user", {
                    headers: {
                        Authorization: `${this.token_type} ${this.token}`,
                    },
                });
                this.user = res.data;
            } catch (err) {
                console.log(err.response);
                this.Logout();
            }
        },
        UpdateUser(user) {
            this.user = user;
        },
    },
    persist: {
        key: "auth_token",
        storage: localStorage,
        // 只允許存 token，不允許存 user
        pick: ["token", "token_type"],
    },
});
