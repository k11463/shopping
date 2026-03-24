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
                    v-model="email"
                    type="text"
                    placeholder="手機門號或EMAIL"
                    class="block w-full px-4 py-3 border border-gray-300 rounded-sm shadow-sm focus:outline-none focus:ring-1 focus:ring-[#bf0000] focus:border-[#bf0000] text-sm placeholder-gray-400"
                />

                <p v-if="errorMessage" class="text-[#bf0000] text-xs mt-1">
                    {{ errorMessage }}
                </p>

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
import { ref, onMounted } from "vue";
import SiteName from "../components/SiteName.vue";

const email = ref("");
const errorMessage = ref("");

const HandleSubmit = () => {
    // 你的驗證邏輯與 API 送出點
    console.log("提交內容:", email.value);
};
</script>
