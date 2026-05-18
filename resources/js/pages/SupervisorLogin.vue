<template>
    <div
        class="min-h-screen bg-white flex flex-col items-center pt-20 px-4 font-sans relative"
    >
        <div class="text-center mb-10">
            <site-name></site-name>
            <h2 class="text-lg font-bold text-gray-900 mt-6">管理員登入</h2>
        </div>

        <div class="w-full max-w-[400px]">
            <div class="space-y-4">
                <input
                    v-model="form.account"
                    type="text"
                    placeholder="帳號"
                    class="block w-full px-4 py-3 border border-gray-300 rounded-sm shadow-sm focus:outline-none focus:ring-1 focus:ring-[#bf0000] focus:border-[#bf0000] text-sm placeholder-gray-400"
                />
                <input
                    v-model="form.password"
                    type="password"
                    placeholder="密碼"
                    class="mt-10 block w-full px-4 py-3 border border-gray-300 rounded-sm shadow-sm focus:outline-none focus:ring-1 focus:ring-[#bf0000] focus:border-[#bf0000] text-sm placeholder-gray-400"
                />

                <button
                    @click="HandleSubmit"
                    class="mt-10 w-full flex justify-center py-3 rounded-sm shadow-sm text-lg font-bold text-white bg-[#bf0000] hover:bg-red-700 transition-colors active:scale-[0.98] cursor-pointer"
                >
                    登入
                </button>
            </div>
        </div>
        <Toast ref="toast" />
    </div>
</template>

<script setup>
import { ref, reactive, onMounted } from "vue";
import SiteName from "../components/SiteName.vue";
import { AuthStore } from "../store/auth";
import axios from "axios";
import router from "../router";
import Toast from "../components/Toast.vue";

const auth = AuthStore();
const toast = ref(null);
const form = ref({
    account: "",
    password: "",
});

const HandleSubmit = async () => {
    try {
        const res = await axios.post("/api/supervisor/login", form.value);
        auth.Login(
            res.data.supervisor,
            res.data.token,
            res.data.token_type,
            true,
        );
        router.push("/supervisor/dashboard");
    } catch (err) {
        if (err.response && err.response.status === 422) {
            toast.value.Show(err.response.data.message.split("。")[0], true);
        } else {
            console.log(err);
        }
    }
};
</script>

<style scoped>
/* 進入（Enter）與 離開（Leave）的過程時間設定 */
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.4s ease;
}

/* 進入前（From）與 離開後（To）的狀態：完全透明 */
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>
