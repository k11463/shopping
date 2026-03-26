<template>
    <div
        class="min-h-screen bg-white flex flex-col items-center pt-20 px-4 font-sans relative"
    >
        <div class="text-center mb-10">
            <site-name></site-name>
            <h2 class="text-lg font-bold text-gray-900 mt-6">登入</h2>
        </div>

        <div class="w-full max-w-[400px]">
            <div class="space-y-4">
                <input
                    v-model="field.email"
                    type="text"
                    placeholder="手機門號或EMAIL"
                    class="block w-full px-4 py-3 border border-gray-300 rounded-sm shadow-sm focus:outline-none focus:ring-1 focus:ring-[#bf0000] focus:border-[#bf0000] text-sm placeholder-gray-400"
                />
                <input
                    v-model="field.password"
                    type="password"
                    placeholder="密碼"
                    class="block w-full px-4 py-3 border border-gray-300 rounded-sm shadow-sm focus:outline-none focus:ring-1 focus:ring-[#bf0000] focus:border-[#bf0000] text-sm placeholder-gray-400"
                />

                <div class="h-6 flex items-center justify-center">
                    <Transition name="fade">
                        <p
                            v-if="errorMessage"
                            class="text-[#bf0000] text-xs font-medium text-center w-full"
                        >
                            {{ errorMessage }}
                        </p>
                    </Transition>
                </div>

                <button
                    @click="HandleSubmit"
                    class="w-full flex justify-center py-3 px-4 rounded-sm shadow-sm text-lg font-bold text-white bg-[#bf0000] hover:bg-red-700 transition-colors active:scale-[0.98] cursor-pointer"
                >
                    登入
                </button>

                <router-link to="/register">
                    <button
                        class="w-full flex justify-center py-3 px-4 border border-gray-300 rounded-sm text-lg font-bold text-gray-700 bg-white hover:bg-gray-50 transition-colors cursor-pointer"
                    >
                        新會員註冊
                    </button>
                </router-link>

                <div class="text-xs text-gray-400 text-center space-y-1 pt-2">
                    <p>每次登入都需要OTP驗證</p>
                    <p class="text-[12px] scale-90">
                        (手機門號者請收簡訊、EMAIL者請收EMAIL)
                    </p>
                </div>
            </div>

            <div class="relative my-10">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-100"></div>
                </div>
                <div class="relative flex justify-center text-xs">
                    <span class="bg-white px-4 text-gray-400"
                        >其他方式登入</span
                    >
                </div>
            </div>

            <div class="space-y-3">
                <button
                    class="w-full flex items-center justify-center py-3 px-4 border border-gray-200 rounded-sm bg-white text-sm text-gray-700 hover:bg-gray-50 transition-colors shadow-sm cursor-pointer"
                >
                    <img
                        src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c1/Google_%22G%22_logo.svg/500px-Google_%22G%22_logo.svg.png"
                        alt="Google"
                        class="w-5 h-5 mr-3"
                    />
                    使用 Google 登入
                </button>
                <button
                    class="w-full flex items-center justify-center py-3 px-4 border border-gray-200 rounded-sm bg-white text-sm text-gray-700 hover:bg-gray-50 transition-colors shadow-sm cursor-pointer"
                >
                    <img
                        src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b8/2021_Facebook_icon.svg/960px-2021_Facebook_icon.svg.png"
                        alt="Facebook"
                        class="w-5 h-5 mr-3"
                    />
                    使用 Facebook 登入
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, onMounted } from "vue";
import SiteName from "../components/SiteName.vue";
import { AuthStore } from "../store/auth";
import axios from "axios";
import router from "../router";

const auth = AuthStore();

const field = reactive({
    email: "",
    password: "",
});
const errorMessage = ref("");

const HandleSubmit = async () => {
    try {
        if (!NullCheck()) return;
        const res = await axios.post("api/login", field);
        auth.Login(res.data.user, res.data.access_token);
        console.log("登入成功");
        router.push("/");
    } catch (err) {
        if (err.response && err.response.status === 422) {
            errorMessage.value = Object.values(err.response.data.errors)
                .flat()
                .join(" ");
        } else {
            console.log(err);
            errorMessage.value = "系統錯誤，請稍後再試";
        }
    }
};

const NullCheck = () => {
    if (field.email.trim() === "" || field.password.trim() === "") {
        errorMessage.value = "Email或密碼為空";
        return false;
    }

    return true;
};

onMounted(() => {
    if (auth.token !== null) {
        router.push("/");
    }
});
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
