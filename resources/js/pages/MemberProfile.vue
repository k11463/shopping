<template>
    <div
        class="min-h-screen bg-[#F9F9F9] p-6 md:p-12 flex justify-center items-start"
    >
        <div
            class="w-full max-w-6xl grid grid-cols-12 bg-white shadow-lg rounded-lg border border-gray-200 overflow-hidden"
        >
            <aside
                class="col-span-3 border-r border-gray-100 bg-white flex flex-col"
            >
                <div
                    class="p-6 border-b border-gray-50 flex items-center gap-2"
                >
                    <span class="text-lg font-bold text-[#333]">會員中心</span>
                </div>

                <nav class="p-4 space-y-1">
                    <a
                        href="#"
                        class="block px-4 py-3 rounded-md bg-[#FDE8E8] text-[#BF0000] font-bold text-sm"
                    >
                        個人資料
                    </a>
                    <a
                        href="#"
                        class="block px-4 py-3 rounded-md text-gray-600 hover:bg-gray-50 text-sm transition"
                    >
                        我的訂單
                    </a>
                    <a
                        v-if="
                            auth?.user?.roles &&
                            Array.isArray(auth.user.roles) &&
                            auth.user.roles.some((r) => r.name === 'seller')
                        "
                        href="#"
                        class="block px-4 py-3 rounded-md text-gray-600 hover:bg-gray-50 text-sm transition"
                    >
                        賣家中心
                    </a>
                </nav>

                <div class="mt-auto p-4 border-t border-gray-50">
                    <button
                        @click="handleLogout"
                        class="w-full text-left px-4 py-3 text-gray-400 hover:text-[#BF0000] text-sm transition"
                    >
                        登出
                    </button>
                </div>
            </aside>

            <main class="col-span-9 p-10 md:p-16" v-if="auth.user">
                <header
                    class="mb-10 border-b border-gray-100 pb-6 flex justify-between items-end"
                >
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">
                            基本資料設定
                        </h1>
                    </div>
                    <div class="flex gap-2">
                        <span
                            v-for="role in auth.user.roles"
                            :key="role.id"
                            class="px-2 py-1 rounded border border-gray-200 text-gray-400 text-[10px] uppercase font-bold"
                        >
                            {{ auth.user.roles.display_name }}
                        </span>
                    </div>
                </header>

                <div class="max-w-2xl space-y-8">
                    <div class="flex items-center gap-8">
                        <label class="w-24 text-sm font-bold text-gray-500"
                            >暱稱</label
                        >
                        <input
                            type="text"
                            v-model="auth.user.name"
                            class="flex-1 border-b border-gray-200 focus:border-[#BF0000] outline-none py-2 transition"
                        />
                    </div>

                    <div class="flex items-center gap-8">
                        <label class="w-24 text-sm font-bold text-gray-500"
                            >電子信箱</label
                        >
                        <div
                            class="flex-1 flex justify-between items-center py-2 text-gray-400"
                        >
                            <span>{{ auth.user.email }}</span>
                            <div class="flex items-center gap-2">
                                <a
                                    @click="OpenModal"
                                    class="text-sm text-blue-500 hover:underline cursor-pointer"
                                    >更改</a
                                >
                            </div>
                        </div>
                    </div>

                    <div class="pt-10">
                        <button
                            class="bg-[#BF0000] text-white px-8 py-3 rounded-sm font-bold hover:bg-[#990000] transition-all shadow-md active:scale-95 cursor-pointer"
                        >
                            儲存變更
                        </button>
                    </div>
                </div>

                <!--更改EMAIL視窗 Modal-->
                <Transition name="fade">
                    <div
                        v-if="isEmailModalOpen"
                        class="fixed inset-0 z-[150] flex items-center justify-center p-4"
                    >
                        <div
                            class="absolute inset-0 bg-black/60 backdrop-blur-sm"
                            @click="isEmailModalOpen = false"
                        ></div>

                        <div
                            class="relative w-full max-w-md bg-white rounded-lg shadow-2xl p-8"
                        >
                            <div v-if="step === 1">
                                <h3
                                    class="text-xl font-bold text-gray-800 mb-2"
                                >
                                    修改電子信箱
                                </h3>
                                <p class="text-sm text-gray-400 mb-6">
                                    我們會發送 6 位數驗證碼至您的新信箱。
                                </p>

                                <input
                                    type="email"
                                    v-model="newEmail"
                                    placeholder="example@mail.com"
                                    class="w-full border-b-2 border-gray-100 focus:border-[#BF0000] outline-none py-3 transition text-lg"
                                />

                                <div class="flex gap-3 pt-8">
                                    <button
                                        @click="isEmailModalOpen = false"
                                        class="flex-1 py-3 text-gray-400 font-bold hover:bg-gray-50 transition cursor-pointer"
                                    >
                                        取消
                                    </button>
                                    <button
                                        @click="HandleSendEmail"
                                        :disabled="isLoading"
                                        class="flex-1 py-3 bg-[#BF0000] text-white rounded-sm font-bold shadow-lg hover:bg-[#990000] active:scale-95 disabled:opacity-50 cursor-pointer"
                                    >
                                        {{
                                            isLoading
                                                ? "發送中..."
                                                : "獲取驗證碼"
                                        }}
                                    </button>
                                </div>
                            </div>

                            <div v-if="step === 2">
                                <button
                                    @click="step = 1"
                                    class="text-gray-400 hover:text-[#BF0000] text-sm mb-4 flex items-center gap-1 cursor-pointer"
                                >
                                    ← 返回修改信箱
                                </button>
                                <h3
                                    class="text-xl font-bold text-gray-800 mb-2"
                                >
                                    輸入驗證碼
                                </h3>
                                <p class="text-sm text-gray-400 mb-6">
                                    驗證碼已寄至
                                    <span class="text-gray-800 font-medium">{{
                                        newEmail
                                    }}</span>
                                </p>

                                <input
                                    type="text"
                                    v-model="verificationCode"
                                    maxlength="6"
                                    placeholder="000000"
                                    class="w-full text-center tracking-[1em] text-2xl font-mono border-2 border-gray-100 rounded-md py-4 focus:border-[#BF0000] outline-none transition"
                                />

                                <div class="mt-4 text-center">
                                    <button
                                        @click="HandleSendEmail"
                                        class="text-xs text-blue-500 hover:underline cursor-pointer"
                                    >
                                        沒收到信？重新發送
                                    </button>
                                </div>

                                <div class="pt-8">
                                    <button
                                        @click="HandleVerifyCode"
                                        :disabled="
                                            isLoading ||
                                            verificationCode.length < 6
                                        "
                                        class="w-full py-4 bg-gray-800 text-white rounded-sm font-bold shadow-xl hover:bg-black active:scale-95 disabled:bg-gray-300 cursor-pointer"
                                    >
                                        {{
                                            isLoading ? "驗證中..." : "立即驗證"
                                        }}
                                    </button>
                                </div>
                            </div>

                            <div
                                v-if="step === 3"
                                class="text-center py-6 animate-in fade-in zoom-in duration-300"
                            >
                                <div
                                    class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6"
                                >
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="h-10 w-10"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="3"
                                            d="M5 13l4 4L19 7"
                                        />
                                    </svg>
                                </div>

                                <h3
                                    class="text-2xl font-bold text-gray-800 mb-2"
                                >
                                    信箱更新成功
                                </h3>
                                <p class="text-gray-400 mb-8">
                                    您的帳號已成功連結至新信箱：<br />
                                    <span class="text-gray-800 font-medium">{{
                                        newEmail
                                    }}</span>
                                </p>

                                <button
                                    @click="HandleFinish"
                                    class="w-full py-4 bg-[#BF0000] text-white rounded-sm font-bold shadow-xl hover:bg-[#990000] active:scale-95 transition-all cursor-pointer"
                                >
                                    我知道了
                                </button>
                            </div>
                        </div>
                    </div>
                </Transition>
            </main>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, toRaw } from "vue";
import { AuthStore } from "../store/auth";
import router from "../router";
import axios from "axios";

const auth = AuthStore();

// --- Modal 控制邏輯 ---
const isEmailModalOpen = ref(false);
const newEmail = ref("");
const step = ref(1); // 1: 輸入新信箱, 2:輸入驗證碼 3:修改成功
const isLoading = ref(false);
const verificationCode = ref("");
const OpenModal = () => {
    newEmail.value = auth.user?.email || ""; // 預設填入目前的 Email
    step.value = 1;
    isEmailModalOpen.value = true;
};

const HandleSendEmail = async () => {
    isLoading.value = true;
    try {
        await axios.post("api/send-code", { email: newEmail.value });
        step.value = 2; // 發送成功，跳轉到輸入驗證碼
    } catch (err) {
        console.log(Object.values(err.response.data.errors).flat().join(" "));
        alert(Object.values(err.response.data.errors).flat().join(" "));
    } finally {
        isLoading.value = false;
    }
};

const HandleVerifyCode = async () => {
    isLoading.value = true;
    try {
        await axios.post(
            "api/update_email",
            {
                code: verificationCode.value,
                email: newEmail.value,
            },
            {
                headers: { Authorization: `Bearer ${auth.token}` },
            },
        );
        step.value = 3;
    } catch (err) {
        console.log(err);
        // alert("驗證碼錯誤或已過期");
    } finally {
        isLoading.value = false;
    }
};

const HandleFinish = () => {
    isEmailModalOpen.value = false;
    // 設定初始化
    step.value = 1;
    newEmail.value = "";
    verificationCode.value = "";
};

onMounted(() => {
    if (auth.token === null) {
        router.push("/login");
    }
});
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>
