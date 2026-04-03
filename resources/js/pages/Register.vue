<template>
    <div
        class="min-h-screen bg-white flex flex-col items-center pt-20 px-4 font-sans relative"
    >
        <div class="text-center mb-10">
            <SiteName></SiteName>
            <h2 class="text-lg font-bold text-gray-900 mt-6">新會員註冊</h2>
            <p class="text-gray-500 text-sm mt-2">
                只需一分鐘，立即開啟您的購物之旅
            </p>
        </div>

        <div class="w-full max-w-[400px]">
            <div class="space-y-4">
                <div class="group">
                    <input
                        v-model="form.email"
                        type="text"
                        placeholder="電子郵件地址 (Email)"
                        class="block w-full px-4 py-3 border border-gray-300 rounded-sm shadow-sm focus:outline-none focus:ring-1 focus:ring-[#bf0000] focus:border-[#bf0000] text-sm placeholder-gray-400 transition-all"
                    />
                </div>

                <div class="group flex gap-2">
                    <input
                        v-model="form.code"
                        type="text"
                        placeholder="驗證碼"
                        class="block w-2/3 px-4 py-3 border border-gray-300 rounded-sm shadow-sm focus:outline-none focus:ring-1 focus:ring-[#bf0000] focus:border-[#bf0000] text-sm placeholder-gray-400 transition-all"
                    />
                    <button
                        @click="SendVerificationCode"
                        :disabled="isCounting"
                        class="w-1/3 text-xs font-bold rounded-sm border border-[#bf0000] transition-all"
                        :class="
                            isCounting
                                ? 'bg-gray-100 text-gray-400 border-gray-300 cursor-not-allowed'
                                : 'text-[#bf0000] hover:bg-red-50 cursor-pointer'
                        "
                    >
                        {{ isCounting ? `${counter}s 後重發` : "發送驗證碼" }}
                    </button>
                </div>

                <div class="group">
                    <input
                        v-model="form.password"
                        type="password"
                        placeholder="設定密碼 (至少 8 位數，需包含一個符號、英文大小寫)"
                        class="block w-full px-4 py-3 border border-gray-300 rounded-sm shadow-sm focus:outline-none focus:ring-1 focus:ring-[#bf0000] focus:border-[#bf0000] text-sm placeholder-gray-400 transition-all"
                    />
                </div>

                <div class="group">
                    <input
                        v-model="form.password_confirmation"
                        type="password"
                        placeholder="再次輸入密碼"
                        class="block w-full px-4 py-3 border border-gray-300 rounded-sm shadow-sm focus:outline-none focus:ring-1 focus:ring-[#bf0000] focus:border-[#bf0000] text-sm placeholder-gray-400 transition-all"
                    />
                </div>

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
                    @click="HandleRegister"
                    class="w-full flex justify-center py-3 px-4 rounded-sm shadow-sm text-lg font-bold text-white bg-[#bf0000] hover:bg-red-700 transition-colors active:scale-[0.98] cursor-pointer mt-4"
                >
                    同意條款並註冊
                </button>

                <div
                    class="text-[11px] text-gray-400 text-center px-4 leading-relaxed"
                >
                    點擊註冊即表示您同意{{ $siteName }}的
                    <a href="#" class="underline hover:text-gray-600"
                        >服務條款</a
                    >
                    與
                    <a href="#" class="underline hover:text-gray-600"
                        >隱私權政策</a
                    >
                </div>
            </div>

            <div class="relative my-10">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-100"></div>
                </div>
                <div class="relative flex justify-center text-xs">
                    <span class="bg-white px-4 text-gray-400">快速註冊</span>
                </div>
            </div>

            <div class="space-y-3">
                <button
                    class="w-full flex items-center justify-center py-3 px-4 border border-gray-200 rounded-sm bg-white text-sm text-gray-700 hover:bg-gray-50 transition-colors shadow-sm cursor-pointer font-medium"
                >
                    <img
                        src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c1/Google_%22G%22_logo.svg/500px-Google_%22G%22_logo.svg.png"
                        alt="Google"
                        class="w-4 h-4 mr-3 text-gray-300"
                    />
                    使用 Google 帳號註冊
                </button>
            </div>

            <div
                class="mt-20 text-center text-[10px] text-gray-300 space-y-1 pb-10 tracking-[0.2em]"
            >
                <p>RAKUTEN DIGITAL TECHNOLOGY CO., LTD.</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { reactive, ref } from "vue";
import SiteName from "../components/SiteName.vue";
import axios from "axios";
import router from "../router/index";
import { AuthStore } from "../store/auth";

const auth = AuthStore();

const form = reactive({
    email: "",
    password: "",
    password_confirmation: "",
    code: "",
});

const errorMessage = ref("");
const counter = ref(0);
const isCounting = ref(false);

const SendVerificationCode = async () => {
    if (!EmailHandle()) return;
    try {
        await axios.post("/api/send-code", {
            type: "email",
            key: form.email,
        });
        StartCounting();
        ClearErrMsg();
    } catch (err) {
        errorMessage.value =
            Object.values(err.response?.data?.errors || {})
                .flat()
                .join(" ") || "發送失敗";
    }
};

const StartCounting = () => {
    isCounting.value = true;
    counter.value = 60;
    const timer = setInterval(() => {
        counter.value--;
        if (counter.value <= 0) {
            clearInterval(timer);
            isCounting.value = false;
        }
    }, 1000);
};

const HandleRegister = async () => {
    try {
        if (!AuthLogic()) return;
        console.log(form);
        const res = await axios.post("/api/register", form);
        auth.Login(res.data.user, res.data.access_token, res.data.token_type);
        ClearErrMsg();
        router.push("/");
    } catch (err) {
        if (err.response && err.response.status === 422) {
            errorMessage.value = Object.values(err.response.data.errors)
                .flat()
                .join(" ");
        } else {
            errorMessage.value = "系統錯誤，請稍後再試";
        }
    }
};

const AuthLogic = () => {
    form.email = form.email.trim(); // 清除多餘空格

    if (!EmailHandle()) return false;
    if (!NullCheck(form.password, "密碼")) return false;
    if (!NullCheck(form.password_confirmation, "確認密碼")) return false;

    if (!form.email.includes("@")) {
        errorMessage.value = "請輸入有效的電子郵件地址 ";
        return false;
    }
    if (form.password.length < 8) {
        errorMessage.value = "密碼長度不足 ";
        return false;
    }
    if (form.password !== form.password_confirmation) {
        errorMessage.value = "兩次輸入的密碼不一致 ";
        return false;
    }

    return true;
};

const NullCheck = (val, fieldName) => {
    if (val === "") {
        errorMessage.value += fieldName + "欄位不可為空 ";
        return false;
    }
    return true;
};

const EmailHandle = () => {
    if (!NullCheck(form.email, "Email")) return false;
    if (!form.email.includes("@")) {
        errorMessage.value = "請輸入有效的電子郵件地址 ";
        return false;
    }
    return true;
};

const ClearErrMsg = () => {
    errorMessage.value = "";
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
